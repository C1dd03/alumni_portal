<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use App\Models\Event;
use App\Models\Announcement;
use App\Models\EventParticipant;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_alumni' => User::where('role', 'alumni')->count(),
            'total_organizations' => Organization::count(),
            'pending_verifications' => User::where('status', 'pending')->count(),
            'engagement_rate' => 87.5, // Calculate based on event participation
        ];

        $pendingAlumni = User::where('status', 'pending')->latest()->take(5)->get();
        $pendingOrganizations = Organization::where('status', 'pending')->latest()->take(3)->get();

        return view('admin.dashboard', compact('stats', 'pendingAlumni', 'pendingOrganizations'));
    }

    // User Management
    public function users()
    {
        $users = User::where('role', 'alumni')->latest()->paginate(15);
        $stats = [
            'pending' => User::where('status', 'pending')->count(),
            'flagged' => 0, // Implement flagging logic
            'password_resets' => 0, // Track in activity logs
        ];

        return view('admin.users', compact('users', 'stats'));
    }

    public function approveUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'active']);
        
        ActivityLog::log('approve_user', "Approved user: {$user->name}", 'User', $user->id);
        
        return back()->with('success', 'User approved successfully.');
    }

    public function deactivateUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'deactivated']);
        
        ActivityLog::log('deactivate_user', "Deactivated user: {$user->name}", 'User', $user->id);
        
        return back()->with('success', 'User deactivated successfully.');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $userName = $user->name;
        $user->delete();
        
        ActivityLog::log('delete_user', "Deleted user: {$userName}", 'User', $id);
        
        return back()->with('success', 'User deleted successfully.');
    }

    // Sub-Admin Management
    public function subAdmins()
    {
        $subAdmins = User::where('role', 'sub_admin')->with('organization')->latest()->paginate(15);
        
        return view('admin.subadmins', compact('subAdmins'));
    }

    public function createSubAdmin(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'organization_id' => 'required|exists:organizations,id',
            'password' => 'required|string|min:8',
        ]);

        $validated['role'] = 'sub_admin';
        $validated['status'] = 'active';
        $validated['password'] = Hash::make($validated['password']);

        $subAdmin = User::create($validated);
        
        ActivityLog::log('create_subadmin', "Created sub-admin: {$subAdmin->name}", 'User', $subAdmin->id);
        
        return back()->with('success', 'Sub-admin created successfully.');
    }

    // Organization Management
    public function organizations()
    {
        $organizations = Organization::latest()->paginate(15);
        $stats = [
            'total' => Organization::count(),
            'pending' => Organization::where('status', 'pending')->count(),
            'suspended' => Organization::where('status', 'suspended')->count(),
        ];

        return view('admin.organizations', compact('organizations', 'stats'));
    }

    public function approveOrganization($id)
    {
        $org = Organization::findOrFail($id);
        $org->update(['status' => 'active']);
        
        ActivityLog::log('approve_organization', "Approved organization: {$org->name}", 'Organization', $org->id);
        
        return back()->with('success', 'Organization approved successfully.');
    }

    public function suspendOrganization($id)
    {
        $org = Organization::findOrFail($id);
        $org->update(['status' => 'suspended']);
        
        ActivityLog::log('suspend_organization', "Suspended organization: {$org->name}", 'Organization', $org->id);
        
        return back()->with('success', 'Organization suspended successfully.');
    }

    // Event Management
    public function events()
    {
        $events = Event::with('organization', 'creator')->latest()->paginate(15);
        $stats = [
            'upcoming' => Event::where('event_date', '>', now())->count(),
            'pending' => Event::where('status', 'pending')->count(),
            'total_attendees' => EventParticipant::count(),
        ];

        return view('admin.events', compact('events', 'stats'));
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

        $validated['type'] = 'university';
        $validated['status'] = 'approved';
        $validated['created_by'] = Auth::id();

        $event = Event::create($validated);
        
        ActivityLog::log('create_event', "Created university event: {$event->title}", 'Event', $event->id);
        
        return back()->with('success', 'Event created successfully.');
    }

    public function approveEvent($id)
    {
        $event = Event::findOrFail($id);
        $event->update(['status' => 'approved']);
        
        ActivityLog::log('approve_event', "Approved event: {$event->title}", 'Event', $event->id);
        
        return back()->with('success', 'Event approved successfully.');
    }

    public function rejectEvent($id)
    {
        $event = Event::findOrFail($id);
        $event->update(['status' => 'rejected']);
        
        ActivityLog::log('reject_event', "Rejected event: {$event->title}", 'Event', $event->id);
        
        return back()->with('success', 'Event rejected.');
    }

    // Announcements
    public function announcements()
    {
        $announcements = Announcement::where('type', 'global')
            ->orWhereNull('organization_id')
            ->latest()
            ->paginate(15);

        return view('admin.announcements', compact('announcements'));
    }

    public function createAnnouncement(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'send_notification' => 'boolean',
        ]);

        $validated['type'] = 'global';
        $validated['status'] = 'active';
        $validated['created_by'] = Auth::id();
        $validated['published_at'] = now();

        $announcement = Announcement::create($validated);
        
        ActivityLog::log('create_announcement', "Created announcement: {$announcement->title}", 'Announcement', $announcement->id);
        
        return back()->with('success', 'Announcement published successfully.');
    }

    // Reports
    public function reports()
    {
        return view('admin.reports');
    }

    // Activity Logs
    public function activityLogs()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(50);
        
        return view('admin.activity_logs', compact('logs'));
    }
}
