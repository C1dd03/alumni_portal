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

    // Reports
    public function reports()
    {
        $organization = Auth::user()->organization;
        
        return view('subadmin.reports', compact('organization'));
    }
}
