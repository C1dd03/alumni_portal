<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use App\Models\Event;
use App\Models\Announcement;
use App\Models\EventParticipant;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SubAdminController extends Controller
{
    public function dashboard()
    {
        $organization = Auth::user()->organization;
        
        $stats = [
            'total_members' => $organization->members()->count(),
            'upcoming_events' => $organization->events()->where('event_date', '>', now())->count(),
            'pending_proposals' => $organization->events()->where('status', 'pending')->count(),
            'engagement_rate' => 78.5, // Calculate based on member participation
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
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('organization_logos', 'public');
            $validated['logo'] = $path;
        }

        $organization->update($validated);
        
        ActivityLog::log('update_organization', "Updated organization profile", 'Organization', $organization->id);
        
        return back()->with('success', 'Organization profile updated successfully.');
    }

    // Members
    public function members()
    {
        $organization = Auth::user()->organization;
        $members = $organization->members()->paginate(20);

        return view('subadmin.members', compact('members', 'organization'));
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
            'target_audience' => 'nullable|string',
        ]);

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
            'target_audience' => 'nullable|string',
        ]);

        $event->update($validated);
        
        ActivityLog::log('edit_event', "Updated event: {$event->title}", 'Event', $event->id);
        
        return back()->with('success', 'Event updated successfully.');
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
        $proposals = Event::where('organization_id', $organization->id)
            ->where('type', 'university')
            ->latest()
            ->paginate(15);

        return view('subadmin.university_events', compact('proposals', 'organization'));
    }

    public function submitUniversityEvent(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'target_audience' => 'nullable|string',
        ]);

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
            'target_audience' => 'nullable|string',
        ]);

        $event->update($validated);
        
        ActivityLog::log('edit_university_event', "Updated pending university event proposal: {$event->title}", 'Event', $event->id);
        
        return back()->with('success', 'Event proposal updated successfully.');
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
        $participant = EventParticipant::where('event_id', $eventId)
            ->where('id', $participantId)
            ->firstOrFail();

        $participant->markAsAttended();
        
        ActivityLog::log('mark_attendance', "Marked attendance for event participant", 'EventParticipant', $participant->id);
        
        return back()->with('success', 'Attendance marked successfully.');
    }

    // Announcements
    public function announcements()
    {
        $organization = Auth::user()->organization;
        $announcements = $organization->announcements()->latest()->paginate(15);

        return view('subadmin.announcements', compact('announcements', 'organization'));
    }

    public function createAnnouncement(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'send_notification' => 'boolean',
        ]);

        $validated['type'] = 'organization';
        $validated['status'] = 'active';
        $validated['organization_id'] = Auth::user()->organization_id;
        $validated['created_by'] = Auth::id();
        $validated['published_at'] = now();

        $announcement = Announcement::create($validated);
        
        ActivityLog::log('create_announcement', "Created organization announcement: {$announcement->title}", 'Announcement', $announcement->id);
        
        return back()->with('success', 'Announcement published successfully.');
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

    // Reports
    public function reports()
    {
        $organization = Auth::user()->organization;
        
        $memberStats = [
            'total' => $organization->members()->count(),
            'active' => $organization->members()->where('status', 'active')->count(),
            'by_course' => $organization->members()
                ->selectRaw('course, count(*) as count')
                ->groupBy('course')
                ->get(),
            'by_batch' => $organization->members()
                ->selectRaw('batch_year, count(*) as count')
                ->groupBy('batch_year')
                ->orderBy('batch_year', 'desc')
                ->get(),
        ];

        $eventStats = [
            'total' => $organization->events()->count(),
            'upcoming' => $organization->events()->where('event_date', '>', now())->count(),
            'completed' => $organization->events()->where('event_date', '<', now())->count(),
            'total_participants' => EventParticipant::whereHas('event', function($q) use ($organization) {
                $q->where('organization_id', $organization->id);
            })->count(),
        ];
        
        return view('subadmin.reports', compact('organization', 'memberStats', 'eventStats'));
    }

    public function exportReport(Request $request)
    {
        $organization = Auth::user()->organization;
        $type = $request->input('type', 'members');
        $format = $request->input('format', 'csv');

        ActivityLog::log('export_report', "Exported {$type} report in {$format} format");

        if ($format === 'csv') {
            return $this->exportCSV($type, $organization);
        }
        
        return back()->with('error', 'Export format not supported yet.');
    }

    private function exportCSV($type, $organization)
    {
        $filename = $organization->name . '_{$type}_report_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() use ($type, $organization) {
            $file = fopen('php://output', 'w');
            
            if ($type === 'members') {
                fputcsv($file, ['Name', 'Email', 'Course', 'Batch Year', 'Status']);
                $members = $organization->members()->get();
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
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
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
