<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use App\Models\Event;
use App\Models\Announcement;
use App\Models\EventParticipant;
use App\Models\EventSponsorship;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SubAdminController extends Controller
{
    public function dashboard()
    {
        $organization = Auth::user()->organization;
        
        $participantUserIds = EventParticipant::whereHas('event', function($q) use ($organization) {
                $q->where('organization_id', $organization->id);
            })
            ->distinct('user_id')
            ->pluck('user_id');

        $totalParticipants = $participantUserIds->count();

        $recentWindowStart = now()->subDays(30);
        $recentParticipants = EventParticipant::whereIn('user_id', $participantUserIds)
            ->whereHas('event', function($q) use ($organization, $recentWindowStart) {
                $q->where('organization_id', $organization->id)
                  ->where('event_date', '>=', $recentWindowStart);
            })
            ->distinct('user_id')
            ->count('user_id');

        $engagementRate = $totalParticipants > 0
            ? round(($recentParticipants / $totalParticipants) * 100, 2)
            : 0;

        $stats = [
            'total_members' => $totalParticipants,
            'upcoming_events' => $organization->events()->where('event_date', '>', now())->count(),
            'pending_proposals' => $organization->events()->where('status', 'pending')->count(),
            'engagement_rate' => $engagementRate, // Calculate based on member participation
        ];

        $recentActivities = ActivityLog::where('user_id', Auth::id())
            ->latest()
            ->take(5)
            ->get();

        return view('subadmin.dashboard', compact('stats', 'organization', 'recentActivities'));
    }

    // Organization Profile
    public function profile()
    {
        $organization = Auth::user()->organization;
        
        return view('subadmin.profile', compact('organization'));
    }

    public function updateProfile(Request $request)
    {
        $organization = Auth::user()->organization;
        
        // Authorization check - verify sub-admin belongs to this organization
        if (Auth::user()->organization_id !== $organization->id) {
            abort(403, 'Unauthorized to manage this organization.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:organizations,name,' . $organization->id,
            'description' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string',
            'website' => 'nullable|url',
            'facebook' => 'nullable|string',
            'twitter' => 'nullable|string',
            'instagram' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($organization->logo) {
                Storage::disk('public')->delete($organization->logo);
            }
            $path = $request->file('logo')->store('organization_logos', 'public');
            $validated['logo'] = $path;
        }

        $organization->update($validated);
        
        ActivityLog::log('update_organization', "Updated organization profile", 'Organization', $organization->id);
        
        return back()->with('success', 'Organization profile updated successfully.');
    }

    // Members
    public function members(Request $request)
    {
        $organization = Auth::user()->organization;
        
        $participantUserIds = EventParticipant::whereHas('event', function($q) use ($organization) {
                $q->where('organization_id', $organization->id);
            })
            ->distinct('user_id')
            ->pluck('user_id');

        // Build query with filters based on alumni who participated in organization events
        $query = User::where('role', 'alumni')
            ->whereIn('id', $participantUserIds);
        
        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('student_number', 'like', "%{$search}%");
            });
        }
        
        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Course filter
        if ($request->filled('course')) {
            $query->where('course', $request->course);
        }
        
        // Batch year filter
        if ($request->filled('batch_year')) {
            $query->where('batch_year', $request->batch_year);
        }
        
        // Employment status filter
        if ($request->filled('employment_status')) {
            $query->where('employment_status', $request->employment_status);
        }
        
        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        
        $members = $query->paginate(20)->withQueryString();
        
        // Get filter options and stats based on participating alumni
        $baseAlumniQuery = User::where('role', 'alumni')
            ->whereIn('id', $participantUserIds);

        $courses = (clone $baseAlumniQuery)
            ->distinct()
            ->pluck('course')
            ->filter();

        $batchYears = (clone $baseAlumniQuery)
            ->distinct()
            ->pluck('batch_year')
            ->filter()
            ->sort()
            ->values();
        
        $stats = [
            'total' => (clone $baseAlumniQuery)->count(),
            'active' => (clone $baseAlumniQuery)->where('status', 'active')->count(),
            'inactive' => (clone $baseAlumniQuery)->where('status', '!=', 'active')->count(),
        ];

        return view('subadmin.members', compact('members', 'organization', 'courses', 'batchYears', 'stats'));
    }

    // Events
    public function events()
    {
        $organization = Auth::user()->organization;
        $events = $organization->events()->latest()->paginate(15);

        return view('subadmin.events', compact('events', 'organization'));
    }

    public function createEvent(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'event_end_date' => 'nullable|date|after_or_equal:event_date',
            'event_time' => 'nullable|date_format:H:i',
            'target_audience' => 'nullable|string',
            'max_participants' => 'nullable|integer|min:1',
            'gcash_qr_code' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload GCash QR code if provided
        if ($request->hasFile('gcash_qr_code')) {
            $path = $request->file('gcash_qr_code')->store('gcash_qr_codes', 'public');
            $validated['gcash_qr_code'] = $path;
        }

        $validated['type'] = 'organization';
        $validated['status'] = 'approved'; // Organization events don't need admin approval
        $validated['organization_id'] = Auth::user()->organization_id;
        $validated['created_by'] = Auth::id();

        $event = Event::create($validated);
        
        ActivityLog::log('create_event', "Created organization event: {$event->title}", 'Event', $event->id);
        
        return back()->with('success', 'Event created successfully.');
    }

    public function editEvent(Request $request, $id)
    {
        $organization = Auth::user()->organization;
        $event = Event::where('organization_id', $organization->id)->findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'event_end_date' => 'nullable|date|after_or_equal:event_date',
            'event_time' => 'nullable|date_format:H:i',
            'target_audience' => 'nullable|string',
            'max_participants' => 'nullable|integer|min:1',
            'gcash_qr_code' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload new GCash QR code if provided
        if ($request->hasFile('gcash_qr_code')) {
            // Delete old QR code if exists
            if ($event->gcash_qr_code) {
                Storage::disk('public')->delete($event->gcash_qr_code);
            }
            $path = $request->file('gcash_qr_code')->store('gcash_qr_codes', 'public');
            $validated['gcash_qr_code'] = $path;
        }

        $event->update($validated);
        
        ActivityLog::log('edit_event', "Updated event: {$event->title}", 'Event', $event->id);
        
        return back()->with('success', 'Event updated successfully.');
    }
    
    public function updateOrganizationEventQr(Request $request, $id)
    {
        $organization = Auth::user()->organization;
        $event = Event::where('organization_id', $organization->id)
            ->where('type', 'organization')
            ->findOrFail($id);

        $validated = $request->validate([
            'gcash_qr_code' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($event->gcash_qr_code) {
            Storage::disk('public')->delete($event->gcash_qr_code);
        }

        $path = $request->file('gcash_qr_code')->store('gcash_qr_codes', 'public');
        $event->update(['gcash_qr_code' => $path]);

        ActivityLog::log('update_organization_qr', "Updated GCash QR for organization event: {$event->title}", 'Event', $event->id);

        return back()->with('success', 'GCash QR code updated successfully.');
    }

    public function deleteEvent($id)
    {
        $organization = Auth::user()->organization;
        $event = Event::where('organization_id', $organization->id)->findOrFail($id);
        $eventTitle = $event->title;
        $event->delete();
        
        ActivityLog::log('delete_event', "Deleted event: {$eventTitle}", 'Event', $id);
        
        return back()->with('success', 'Event deleted successfully.');
    }

    public function viewEventRegistrants($id)
    {
        $organization = Auth::user()->organization;
        $event = Event::where('organization_id', $organization->id)
            ->with(['participants.user'])
            ->findOrFail($id);
        
        return view('subadmin.event_registrants', compact('event', 'organization'));
    }

    // University Event Proposals
    public function universityEvents()
    {
        $organization = Auth::user()->organization;
        
        // Sub-Admin's own proposals
        $proposals = Event::where('organization_id', $organization->id)
            ->where('type', 'university')
            ->latest()
            ->paginate(15);
        
        // Approved university-wide events (for viewing only)
        $approvedUniversityEvents = Event::where('type', 'university')
            ->where('status', 'approved')
            ->where(function($query) use ($organization) {
                $query->where('organization_id', '!=', $organization->id)
                      ->orWhereNull('organization_id');
            })
            ->latest()
            ->take(10)
            ->get();

        return view('subadmin.university_events', compact('proposals', 'approvedUniversityEvents', 'organization'));
    }

    public function submitUniversityEvent(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'event_end_date' => 'nullable|date|after_or_equal:event_date',
            'event_time' => 'nullable|date_format:H:i',
            'target_audience' => 'nullable|string',
            'max_participants' => 'nullable|integer|min:1',
            'gcash_qr_code' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload GCash QR code if provided
        if ($request->hasFile('gcash_qr_code')) {
            $path = $request->file('gcash_qr_code')->store('gcash_qr_codes', 'public');
            $validated['gcash_qr_code'] = $path;
        }

        $validated['type'] = 'university';
        $validated['status'] = 'pending'; // Requires admin approval
        $validated['organization_id'] = Auth::user()->organization_id;
        $validated['created_by'] = Auth::id();

        $event = Event::create($validated);
        
        ActivityLog::log('submit_university_event', "Submitted university event proposal: {$event->title}", 'Event', $event->id);
        
        return back()->with('success', 'Event proposal submitted for admin approval.');
    }

    public function editUniversityEvent(Request $request, $id)
    {
        $organization = Auth::user()->organization;
        $event = Event::where('organization_id', $organization->id)
            ->where('type', 'university')
            ->where('status', 'pending')
            ->findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'event_end_date' => 'nullable|date|after_or_equal:event_date',
            'event_time' => 'nullable|date_format:H:i',
            'target_audience' => 'nullable|string',
            'max_participants' => 'nullable|integer|min:1',
            'gcash_qr_code' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload new GCash QR code if provided
        if ($request->hasFile('gcash_qr_code')) {
            // Delete old QR code if exists
            if ($event->gcash_qr_code) {
                Storage::disk('public')->delete($event->gcash_qr_code);
            }
            $path = $request->file('gcash_qr_code')->store('gcash_qr_codes', 'public');
            $validated['gcash_qr_code'] = $path;
        }

        $event->update($validated);
        
        ActivityLog::log('edit_university_event', "Updated pending university event proposal: {$event->title}", 'Event', $event->id);
        
        return back()->with('success', 'Event proposal updated successfully.');
    }
    
    public function updateUniversityEventQr(Request $request, $id)
    {
        $organization = Auth::user()->organization;
        $event = Event::where('organization_id', $organization->id)
            ->where('type', 'university')
            ->findOrFail($id);

        $validated = $request->validate([
            'gcash_qr_code' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($event->gcash_qr_code) {
            Storage::disk('public')->delete($event->gcash_qr_code);
        }

        $path = $request->file('gcash_qr_code')->store('gcash_qr_codes', 'public');
        $event->update(['gcash_qr_code' => $path]);

        ActivityLog::log('update_university_qr', "Updated GCash QR for university event: {$event->title}", 'Event', $event->id);

        return back()->with('success', 'GCash QR code updated successfully.');
    }

    // Attendance Tracking
    public function attendance()
    {
        $organization = Auth::user()->organization;
        $events = $organization->events()->with('participants')->latest()->paginate(15);

        return view('subadmin.attendance', compact('events', 'organization'));
    }

    public function markAttendance(Request $request, $eventId, $participantId)
    {
        $organization = Auth::user()->organization;
        
        $participant = EventParticipant::where('event_id', $eventId)
            ->where('id', $participantId)
            ->firstOrFail();
        
        // Verify event belongs to sub-admin's organization
        $event = Event::where('id', $eventId)
            ->where('organization_id', $organization->id)
            ->firstOrFail();
        
        // Verify event has already occurred or is happening today
        if ($event->event_date->startOfDay() > now()->startOfDay()) {
            return back()->with('error', 'Cannot mark attendance for future events.');
        }

        $participant->markAsAttended();
        
        ActivityLog::log('mark_attendance', "Marked attendance for event participant", 'EventParticipant', $participant->id);
        
        return back()->with('success', 'Attendance marked successfully.');
    }

    // Announcements
    public function announcements()
    {
        $organization = Auth::user()->organization;
        
        // Organization announcements (can manage)
        $announcements = $organization->announcements()->latest()->paginate(15);
        
        // Global announcements from Admin (view only)
        $globalAnnouncements = Announcement::where('type', 'global')
            ->where('status', 'active')
            ->latest()
            ->take(5)
            ->get();

        return view('subadmin.announcements', compact('announcements', 'globalAnnouncements', 'organization'));
    }

    public function createAnnouncement(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'send_notification' => 'boolean',
            'target_audience' => 'nullable|in:all_members,event_participants,registered_only',
        ]);

        $validated['type'] = 'organization';
        $validated['status'] = 'active';
        $validated['organization_id'] = Auth::user()->organization_id;
        $validated['created_by'] = Auth::id();
        $validated['published_at'] = now();

        $announcement = Announcement::create($validated);
        
        // Send notifications if requested
        if ($request->input('send_notification', false)) {
            $this->sendAnnouncementNotifications($announcement, $request->input('target_audience', 'all_members'));
        }
        
        ActivityLog::log('create_announcement', "Created organization announcement: {$announcement->title}", 'Announcement', $announcement->id);
        
        return back()->with('success', 'Announcement published successfully.');
    }
    
    /**
     * Send notifications for announcements to targeted audience
     */
    private function sendAnnouncementNotifications(Announcement $announcement, string $targetAudience)
    {
        $organization = Auth::user()->organization;
        $recipients = collect();
        
        switch ($targetAudience) {
            case 'all_members':
                // All active alumni who have participated in organization events
                $recipients = User::where('role', 'alumni')
                    ->where('status', 'active')
                    ->whereHas('eventParticipations', function($q) use ($organization) {
                        $q->whereHas('event', function($eq) use ($organization) {
                            $eq->where('organization_id', $organization->id);
                        });
                    })
                    ->distinct()
                    ->get();
                break;
                
            case 'event_participants':
                // Alumni who have attended organization events
                $recipients = User::where('role', 'alumni')
                    ->where('status', 'active')
                    ->whereHas('eventParticipations', function($q) use ($organization) {
                        $q->where('status', 'attended')
                          ->whereHas('event', function($eq) use ($organization) {
                              $eq->where('organization_id', $organization->id);
                          });
                    })
                    ->distinct()
                    ->get();
                break;
                
            case 'registered_only':
                // Only active/verified alumni who have participated in organization events
                $recipients = User::where('role', 'alumni')
                    ->where('status', 'active')
                    ->whereNotNull('email_verified_at')
                    ->whereHas('eventParticipations', function($q) use ($organization) {
                        $q->whereHas('event', function($eq) use ($organization) {
                            $eq->where('organization_id', $organization->id);
                        });
                    })
                    ->distinct()
                    ->get();
                break;
        }
        
        // Send notifications (using Laravel's notification system)
        // This is a placeholder - you can implement email, SMS, or in-app notifications
        foreach ($recipients as $recipient) {
            // Example: $recipient->notify(new AnnouncementNotification($announcement));
            // For now, we'll just log it
            ActivityLog::create([
                'user_id' => $recipient->id,
                'action' => 'notification_sent',
                'description' => "Received announcement: {$announcement->title}",
                'model_type' => 'Announcement',
                'model_id' => $announcement->id,
            ]);
        }
        
        ActivityLog::log('send_notifications', "Sent announcement notifications to {$recipients->count()} recipients", 'Announcement', $announcement->id);
    }

    public function editAnnouncement(Request $request, $id)
    {
        $organization = Auth::user()->organization;
        $announcement = Announcement::where('organization_id', $organization->id)->findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $announcement->update($validated);
        
        ActivityLog::log('edit_announcement', "Updated announcement: {$announcement->title}", 'Announcement', $announcement->id);
        
        return back()->with('success', 'Announcement updated successfully.');
    }

    public function deleteAnnouncement($id)
    {
        $organization = Auth::user()->organization;
        $announcement = Announcement::where('organization_id', $organization->id)->findOrFail($id);
        $announcementTitle = $announcement->title;
        $announcement->delete();
        
        ActivityLog::log('delete_announcement', "Deleted announcement: {$announcementTitle}", 'Announcement', $id);
        
        return back()->with('success', 'Announcement deleted successfully.');
    }

    // Reports & Analytics Module
    public function reports()
    {
        $organization = Auth::user()->organization;
        
        return view('subadmin.reports.index', compact('organization'));
    }

    // Event Attendance Reports
    public function attendanceReports(Request $request)
    {
        $organization = Auth::user()->organization;
        
        // Build query with filters
        $query = $organization->events()->with(['participants.user']);
        
        // Date range filter
        if ($request->filled('start_date')) {
            $query->where('event_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('event_date', '<=', $request->end_date);
        }
        
        // Event type filter
        if ($request->filled('event_type')) {
            $query->where('type', $request->event_type);
        }
        
        // Event filter
        if ($request->filled('event_id')) {
            $query->where('id', $request->event_id);
        }
        
        $events = $query->latest('event_date')->get();
        
        // Calculate attendance statistics
        $totalRegistered = 0;
        $totalAttended = 0;
        $totalAbsent = 0;
        $totalLate = 0;
        
        $attendanceData = [];
        foreach ($events as $event) {
            $registered = $event->participants->count();
            $attended = $event->participants->where('status', 'attended')->count();
            $absent = $event->participants->where('status', 'absent')->count();
            $late = $event->participants->where('status', 'late')->count();
            
            $totalRegistered += $registered;
            $totalAttended += $attended;
            $totalAbsent += $absent;
            $totalLate += $late;
            
            $attendanceData[] = [
                'event' => $event,
                'registered' => $registered,
                'attended' => $attended,
                'absent' => $absent,
                'late' => $late,
                'rate' => $registered > 0 ? round(($attended / $registered) * 100, 2) : 0,
            ];
        }
        
        $summary = [
            'total_events' => $events->count(),
            'total_registered' => $totalRegistered,
            'total_attended' => $totalAttended,
            'total_absent' => $totalAbsent,
            'total_late' => $totalLate,
            'average_attendance_rate' => $totalRegistered > 0 ? round(($totalAttended / $totalRegistered) * 100, 2) : 0,
        ];
        
        // Chart data for pie chart
        $chartData = [
            'labels' => ['Attended', 'Absent', 'Late'],
            'data' => [$totalAttended, $totalAbsent, $totalLate],
        ];
        
        // Get all events for filter dropdown
        $allEvents = $organization->events()->orderBy('event_date', 'desc')->get();
        
        return view('subadmin.reports.attendance', compact(
            'organization', 'attendanceData', 'summary', 'chartData', 'allEvents'
        ));
    }

    // Participation Analytics
    public function participationAnalytics(Request $request)
    {
        $organization = Auth::user()->organization;
        
        // Date range filter (default: last 6 months)
        $startDate = $request->filled('start_date') ? $request->start_date : now()->subMonths(6)->format('Y-m-d');
        $endDate = $request->filled('end_date') ? $request->end_date : now()->format('Y-m-d');
        
        // Get events within date range
        $events = $organization->events()
            ->whereBetween('event_date', [$startDate, $endDate])
            ->with('participants')
            ->get();
        
        // Overall participation rate (based on all active alumni in the system)
        $totalAlumni = User::where('role', 'alumni')->where('status', 'active')->count();
        $activeParticipants = EventParticipant::whereHas('event', function($q) use ($organization, $startDate, $endDate) {
            $q->where('organization_id', $organization->id)
              ->whereBetween('event_date', [$startDate, $endDate]);
        })->distinct('user_id')->count('user_id');
        
        $participationRate = $totalAlumni > 0 ? round(($activeParticipants / $totalAlumni) * 100, 2) : 0;
        
        // Event comparison data
        $eventComparison = [];
        foreach ($events->take(10) as $event) {
            $eventComparison[] = [
                'name' => $event->title,
                'registered' => $event->participants->count(),
                'attended' => $event->participants->where('status', 'attended')->count(),
            ];
        }
        
        // Monthly trends
        $monthlyTrends = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();
            
            $monthEvents = $organization->events()
                ->whereBetween('event_date', [$monthStart, $monthEnd])
                ->count();
            
            $monthParticipants = EventParticipant::whereHas('event', function($q) use ($organization, $monthStart, $monthEnd) {
                $q->where('organization_id', $organization->id)
                  ->whereBetween('event_date', [$monthStart, $monthEnd]);
            })->count();
            
            $monthlyTrends[] = [
                'month' => $month->format('M Y'),
                'events' => $monthEvents,
                'participants' => $monthParticipants,
            ];
        }
        
        // Batch-level participation (based on all alumni in each batch)
        $batchParticipation = [];
        $batches = User::where('role', 'alumni')
            ->distinct()
            ->pluck('batch_year')
            ->filter()
            ->sort()
            ->values();
        
        foreach ($batches as $batch) {
            $batchMembers = User::where('role', 'alumni')
                ->where('batch_year', $batch)
                ->pluck('id');

            $batchParticipants = EventParticipant::whereHas('event', function($q) use ($organization, $startDate, $endDate) {
                    $q->where('organization_id', $organization->id)
                      ->whereBetween('event_date', [$startDate, $endDate]);
                })
                ->whereIn('user_id', $batchMembers)
                ->distinct('user_id')
                ->count('user_id');
            
            $batchParticipation[] = [
                'batch' => $batch,
                'total' => $batchMembers->count(),
                'active' => $batchParticipants,
                'rate' => $batchMembers->count() > 0 ? round(($batchParticipants / $batchMembers->count()) * 100, 2) : 0,
            ];
        }
        
        // Auto-generated insights
        $insights = $this->generateParticipationInsights(
            $participationRate, 
            $eventComparison, 
            $monthlyTrends, 
            $batchParticipation
        );
        
        $summary = [
            'total_members' => $totalAlumni,
            'active_participants' => $activeParticipants,
            'participation_rate' => $participationRate,
            'total_events' => $events->count(),
        ];
        
        return view('subadmin.reports.participation', compact(
            'organization', 'summary', 'eventComparison', 'monthlyTrends', 
            'batchParticipation', 'insights', 'startDate', 'endDate'
        ));
    }

    private function generateParticipationInsights($participationRate, $eventComparison, $monthlyTrends, $batchParticipation)
    {
        $insights = [];
        
        // Overall participation insight
        if ($participationRate >= 75) {
            $insights[] = ['type' => 'success', 'message' => 'Excellent participation rate! Your organization has strong member engagement.'];
        } elseif ($participationRate >= 50) {
            $insights[] = ['type' => 'info', 'message' => 'Good participation rate. Consider targeted campaigns to increase engagement further.'];
        } else {
            $insights[] = ['type' => 'warning', 'message' => 'Participation rate needs improvement. Consider more engaging events or better promotion.'];
        }
        
        // Event comparison insight
        if (!empty($eventComparison)) {
            $bestEvent = collect($eventComparison)->sortByDesc('attended')->first();
            if ($bestEvent && $bestEvent['attended'] > 0) {
                $insights[] = ['type' => 'info', 'message' => "Most successful event: '{$bestEvent['name']}' with {$bestEvent['attended']} attendees."];
            }
        }
        
        // Monthly trend insight
        if (count($monthlyTrends) >= 2) {
            $lastMonth = $monthlyTrends[count($monthlyTrends) - 1];
            $prevMonth = $monthlyTrends[count($monthlyTrends) - 2];
            
            if ($lastMonth['participants'] > $prevMonth['participants']) {
                $increase = $lastMonth['participants'] - $prevMonth['participants'];
                $insights[] = ['type' => 'success', 'message' => "Participation increased by {$increase} in the last month!"];
            } elseif ($lastMonth['participants'] < $prevMonth['participants']) {
                $insights[] = ['type' => 'warning', 'message' => 'Participation declined in the last month. Consider reviewing event strategies.'];
            }
        }
        
        // Batch participation insight
        if (!empty($batchParticipation)) {
            $topBatch = collect($batchParticipation)->sortByDesc('rate')->first();
            if ($topBatch && $topBatch['rate'] > 0) {
                $insights[] = ['type' => 'info', 'message' => "Batch {$topBatch['batch']} shows the highest engagement at {$topBatch['rate']}%."];
            }
        }
        
        return $insights;
    }

    // Sponsorship/Donation Reports
    public function sponsorshipReports(Request $request)
    {
        $organization = Auth::user()->organization;
        
        // Date range filter
        $query = EventSponsorship::whereHas('event', function($q) use ($organization) {
            $q->where('organization_id', $organization->id);
        })->with(['event', 'user']);
        
        if ($request->filled('start_date')) {
            $query->whereHas('event', function($q) use ($request) {
                $q->where('event_date', '>=', $request->start_date);
            });
        }
        if ($request->filled('end_date')) {
            $query->whereHas('event', function($q) use ($request) {
                $q->where('event_date', '<=', $request->end_date);
            });
        }
        
        // Event filter
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }
        
        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $sponsorships = $query->latest()->get();
        
        // Calculate statistics
        $totalAmount = $sponsorships->where('status', 'confirmed')->sum('amount');
        $totalSponsors = $sponsorships->where('status', 'confirmed')->count();
        $pendingAmount = $sponsorships->where('status', 'pending')->sum('amount');
        $qrDonations = $sponsorships->where('type', 'qr_code')->where('status', 'confirmed')->sum('amount');
        $cashDonations = $sponsorships->where('type', 'cash')->where('status', 'confirmed')->sum('amount');
        
        $summary = [
            'total_amount' => $totalAmount,
            'total_sponsors' => $totalSponsors,
            'pending_amount' => $pendingAmount,
            'qr_donations' => $qrDonations,
            'cash_donations' => $cashDonations,
            'average_donation' => $totalSponsors > 0 ? round($totalAmount / $totalSponsors, 2) : 0,
        ];
        
        // Chart data
        $chartData = [
            'donation_types' => [
                'labels' => ['QR Code', 'Cash'],
                'data' => [$qrDonations, $cashDonations],
            ],
            'status_breakdown' => [
                'labels' => ['Confirmed', 'Pending', 'Cancelled'],
                'data' => [
                    $sponsorships->where('status', 'confirmed')->count(),
                    $sponsorships->where('status', 'pending')->count(),
                    $sponsorships->where('status', 'cancelled')->count(),
                ],
            ],
        ];
        
        // Monthly trends
        $monthlyTrends = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();
            
            $monthAmount = EventSponsorship::whereHas('event', function($q) use ($organization, $monthStart, $monthEnd) {
                $q->where('organization_id', $organization->id)
                  ->whereBetween('event_date', [$monthStart, $monthEnd]);
            })->where('status', 'confirmed')->sum('amount');
            
            $monthlyTrends[] = [
                'month' => $month->format('M Y'),
                'amount' => $monthAmount,
            ];
        }
        
        // Get all events for filter dropdown
        $allEvents = $organization->events()->orderBy('event_date', 'desc')->get();
        
        return view('subadmin.reports.sponsorships', compact(
            'organization', 'sponsorships', 'summary', 'chartData', 'monthlyTrends', 'allEvents'
        ));
    }

    public function exportReport(Request $request)
    {
        $organization = Auth::user()->organization;
        $type = $request->input('type', 'members');
        $format = $request->input('format', 'csv');

        ActivityLog::log('export_report', "Exported {$type} report in {$format} format");

        if ($format === 'csv') {
            return $this->exportCSV($type, $organization, $request);
        } elseif ($format === 'pdf') {
            return $this->exportPDF($type, $organization, $request);
        }
        
        return back()->with('error', 'Export format not supported yet.');
    }

    private function exportCSV($type, $organization, $request)
    {
        $filename = str_replace(' ', '_', $organization->name) . "_{$type}_report_" . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() use ($type, $organization, $request) {
            $file = fopen('php://output', 'w');
            
            if ($type === 'members') {
                fputcsv($file, ['Name', 'Email', 'Course', 'Batch Year', 'Status']);

                $participantUserIds = EventParticipant::whereHas('event', function($q) use ($organization) {
                        $q->where('organization_id', $organization->id);
                    })
                    ->distinct('user_id')
                    ->pluck('user_id');

                $members = User::where('role', 'alumni')
                    ->whereIn('id', $participantUserIds)
                    ->get();

                foreach ($members as $member) {
                    fputcsv($file, [
                        $member->name,
                        $member->email,
                        $member->course,
                        $member->batch_year,
                        $member->status,
                    ]);
                }
            } elseif ($type === 'events') {
                fputcsv($file, ['Title', 'Type', 'Date', 'Venue', 'Status', 'Participants']);
                $events = $organization->events()->withCount('participants')->get();
                foreach ($events as $event) {
                    fputcsv($file, [
                        $event->title,
                        $event->type,
                        $event->event_date,
                        $event->venue,
                        $event->status,
                        $event->participants_count,
                    ]);
                }
            } elseif ($type === 'attendance') {
                fputcsv($file, ['Event', 'Date', 'Registered', 'Attended', 'Absent', 'Late', 'Attendance Rate']);
                $events = $organization->events()->with('participants')->get();
                foreach ($events as $event) {
                    $registered = $event->participants->count();
                    $attended = $event->participants->where('status', 'attended')->count();
                    $absent = $event->participants->where('status', 'absent')->count();
                    $late = $event->participants->where('status', 'late')->count();
                    $rate = $registered > 0 ? round(($attended / $registered) * 100, 2) : 0;
                    
                    fputcsv($file, [
                        $event->title,
                        $event->event_date->format('Y-m-d'),
                        $registered,
                        $attended,
                        $absent,
                        $late,
                        $rate . '%',
                    ]);
                }
            } elseif ($type === 'sponsorships') {
                fputcsv($file, ['Event', 'Sponsor', 'Amount', 'Type', 'Status', 'Date']);
                $sponsorships = EventSponsorship::whereHas('event', function($q) use ($organization) {
                    $q->where('organization_id', $organization->id);
                })->with(['event', 'user'])->get();
                
                foreach ($sponsorships as $sponsorship) {
                    fputcsv($file, [
                        $sponsorship->event->title,
                        $sponsorship->user->name ?? 'Anonymous',
                        $sponsorship->amount,
                        ucfirst($sponsorship->type),
                        ucfirst($sponsorship->status),
                        $sponsorship->created_at->format('Y-m-d'),
                    ]);
                }
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportPDF($type, $organization, $request)
    {
        $filename = str_replace(' ', '_', $organization->name) . "_{$type}_report_" . date('Y-m-d') . '.pdf';
        
        if ($type === 'members') {
            $participantUserIds = EventParticipant::whereHas('event', function($q) use ($organization) {
                    $q->where('organization_id', $organization->id);
                })
                ->distinct('user_id')
                ->pluck('user_id');

            $members = User::where('role', 'alumni')
                ->whereIn('id', $participantUserIds)
                ->get();

            $html = view('subadmin.reports.members_pdf', compact('members', 'organization'))->render();
        } elseif ($type === 'events') {
            $events = $organization->events()->withCount('participants')->get();
            $html = view('subadmin.reports.events_pdf', compact('events', 'organization'))->render();
        } elseif ($type === 'attendance') {
            // Get attendance data
            $events = $organization->events()->with('participants')->get();
            $attendanceData = [];
            $totalRegistered = 0;
            $totalAttended = 0;
            
            foreach ($events as $event) {
                $registered = $event->participants->count();
                $attended = $event->participants->where('status', 'attended')->count();
                $absent = $event->participants->where('status', 'absent')->count();
                $late = $event->participants->where('status', 'late')->count();
                
                $totalRegistered += $registered;
                $totalAttended += $attended;
                
                $attendanceData[] = [
                    'event' => $event,
                    'registered' => $registered,
                    'attended' => $attended,
                    'absent' => $absent,
                    'late' => $late,
                    'rate' => $registered > 0 ? round(($attended / $registered) * 100, 2) : 0,
                ];
            }
            
            $summary = [
                'total_events' => $events->count(),
                'total_registered' => $totalRegistered,
                'total_attended' => $totalAttended,
                'average_rate' => $totalRegistered > 0 ? round(($totalAttended / $totalRegistered) * 100, 2) : 0,
            ];
            
            $filters = $request->only(['start_date', 'end_date', 'event_type']);
            $html = view('subadmin.reports.attendance_pdf', compact('attendanceData', 'summary', 'organization', 'filters'))->render();
        } elseif ($type === 'sponsorships') {
            $sponsorships = EventSponsorship::whereHas('event', function($q) use ($organization) {
                $q->where('organization_id', $organization->id);
            })->with(['event', 'user'])->get();
            
            $stats = [
                'total_amount' => $sponsorships->where('status', 'confirmed')->sum('amount'),
                'total_sponsors' => $sponsorships->where('status', 'confirmed')->count(),
                'qr_donations' => $sponsorships->where('type', 'qr_code')->where('status', 'confirmed')->sum('amount'),
                'cash_donations' => $sponsorships->where('type', 'cash')->where('status', 'confirmed')->sum('amount'),
            ];
            
            $filters = $request->only(['start_date', 'end_date', 'status']);
            $html = view('subadmin.reports.sponsorships_pdf', compact('sponsorships', 'stats', 'organization', 'filters'))->render();
        } else {
            return back()->with('error', 'Invalid report type.');
        }
        
        // Simple HTML to PDF conversion using DomPDF-like approach
        // For now, we'll return HTML with print-friendly CSS
        return response($html)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }

    // Sponsorship Tracking
    public function sponsorships()
    {
        $organization = Auth::user()->organization;
        
        // Get all sponsorships for organization events
        $sponsorships = EventSponsorship::whereHas('event', function($q) use ($organization) {
            $q->where('organization_id', $organization->id);
        })
        ->with(['event', 'user'])
        ->latest()
        ->paginate(20);

        // Calculate statistics
        $stats = [
            'total_amount' => EventSponsorship::whereHas('event', function($q) use ($organization) {
                $q->where('organization_id', $organization->id);
            })->where('status', 'confirmed')->sum('amount'),
            
            'total_sponsors' => EventSponsorship::whereHas('event', function($q) use ($organization) {
                $q->where('organization_id', $organization->id);
            })->where('status', 'confirmed')->count(),
            
            'pending_amount' => EventSponsorship::whereHas('event', function($q) use ($organization) {
                $q->where('organization_id', $organization->id);
            })->where('status', 'pending')->sum('amount'),
            
            'qr_donations' => EventSponsorship::whereHas('event', function($q) use ($organization) {
                $q->where('organization_id', $organization->id);
            })->where('type', 'qr_code')->where('status', 'confirmed')->sum('amount'),
            
            'cash_donations' => EventSponsorship::whereHas('event', function($q) use ($organization) {
                $q->where('organization_id', $organization->id);
            })->where('type', 'cash')->where('status', 'confirmed')->sum('amount'),
        ];

        return view('subadmin.sponsorships', compact('sponsorships', 'stats', 'organization'));
    }

    public function viewEventSponsorships($eventId)
    {
        $organization = Auth::user()->organization;
        $event = Event::where('organization_id', $organization->id)
            ->with(['sponsorships' => function($q) {
                $q->latest();
            }])
            ->findOrFail($eventId);

        $stats = [
            'total_amount' => $event->sponsorships()->where('status', 'confirmed')->sum('amount'),
            'total_sponsors' => $event->sponsorships()->where('status', 'confirmed')->count(),
            'pending_amount' => $event->sponsorships()->where('status', 'pending')->sum('amount'),
            'qr_donations' => $event->sponsorships()->where('type', 'qr_code')->where('status', 'confirmed')->sum('amount'),
            'cash_donations' => $event->sponsorships()->where('type', 'cash')->where('status', 'confirmed')->sum('amount'),
        ];

        return view('subadmin.event_sponsorships', compact('event', 'stats', 'organization'));
    }

    public function confirmSponsorship(Request $request, $id)
    {
        $organization = Auth::user()->organization;
        
        $sponsorship = EventSponsorship::whereHas('event', function($q) use ($organization) {
            $q->where('organization_id', $organization->id);
        })->findOrFail($id);

        $sponsorship->update([
            'status' => 'confirmed',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'review_notes' => $request->input('review_notes'),
        ]);
        
        ActivityLog::log('confirm_sponsorship', "Confirmed sponsorship of ₱{$sponsorship->amount} for event: {$sponsorship->event->title}", 'EventSponsorship', $sponsorship->id);
        
        return back()->with('success', 'Sponsorship approved successfully.');
    }

    public function rejectSponsorship(Request $request, $id)
    {
        $request->validate([
            'review_notes' => 'required|string|max:500',
        ]);

        $organization = Auth::user()->organization;
        
        $sponsorship = EventSponsorship::whereHas('event', function($q) use ($organization) {
            $q->where('organization_id', $organization->id);
        })->findOrFail($id);

        $sponsorship->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'review_notes' => $request->input('review_notes'),
        ]);
        
        ActivityLog::log('reject_sponsorship', "Rejected sponsorship for event: {$sponsorship->event->title}. Reason: {$request->input('review_notes')}", 'EventSponsorship', $sponsorship->id);
        
        return back()->with('success', 'Sponsorship rejected.');
    }

    public function cancelSponsorship($id)
    {
        $organization = Auth::user()->organization;
        
        $sponsorship = EventSponsorship::whereHas('event', function($q) use ($organization) {
            $q->where('organization_id', $organization->id);
        })->findOrFail($id);

        $sponsorship->update(['status' => 'cancelled']);
        
        ActivityLog::log('cancel_sponsorship', "Cancelled sponsorship for event: {$sponsorship->event->title}", 'EventSponsorship', $sponsorship->id);
        
        return back()->with('success', 'Sponsorship cancelled successfully.');
    }

    // Change Password
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $user->update(['password' => Hash::make($validated['password'])]);
        
        ActivityLog::log('change_password', 'Changed own password');
        
        return back()->with('success', 'Password changed successfully.');
    }
}
