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

    public function resetUserPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update(['password' => Hash::make($validated['password'])]);
        
        ActivityLog::log('reset_password', "Reset password for user: {$user->name}", 'User', $user->id);
        
        return back()->with('success', 'Password reset successfully.');
    }

    public function updateUserRole(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'role' => 'required|in:admin,sub_admin,alumni',
            'organization_id' => 'required_if:role,sub_admin|nullable|exists:organizations,id',
        ]);

        $oldRole = $user->role;
        $user->update($validated);
        
        ActivityLog::log('update_role', "Changed user role from {$oldRole} to {$validated['role']}: {$user->name}", 'User', $user->id);
        
        return back()->with('success', 'User role updated successfully.');
    }

    public function activateUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'active']);
        
        ActivityLog::log('activate_user', "Activated user: {$user->name}", 'User', $user->id);
        
        return back()->with('success', 'User activated successfully.');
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

    public function editSubAdmin(Request $request, $id)
    {
        $subAdmin = User::where('role', 'sub_admin')->findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'organization_id' => 'required|exists:organizations,id',
        ]);

        $subAdmin->update($validated);
        
        ActivityLog::log('edit_subadmin', "Updated sub-admin: {$subAdmin->name}", 'User', $subAdmin->id);
        
        return back()->with('success', 'Sub-admin updated successfully.');
    }

    public function deleteSubAdmin($id)
    {
        $subAdmin = User::where('role', 'sub_admin')->findOrFail($id);
        $subAdminName = $subAdmin->name;
        $subAdmin->delete();
        
        ActivityLog::log('delete_subadmin', "Deleted sub-admin: {$subAdminName}", 'User', $id);
        
        return back()->with('success', 'Sub-admin deleted successfully.');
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

    public function editOrganization(Request $request, $id)
    {
        $org = Organization::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('organization_logos', 'public');
            $validated['logo'] = $path;
        }

        $org->update($validated);
        
        ActivityLog::log('edit_organization', "Updated organization: {$org->name}", 'Organization', $org->id);
        
        return back()->with('success', 'Organization updated successfully.');
    }

    public function deactivateOrganization($id)
    {
        $org = Organization::findOrFail($id);
        $org->update(['status' => 'inactive']);
        
        ActivityLog::log('deactivate_organization', "Deactivated organization: {$org->name}", 'Organization', $org->id);
        
        return back()->with('success', 'Organization deactivated successfully.');
    }

    public function rejectOrganization($id)
    {
        $org = Organization::findOrFail($id);
        $org->update(['status' => 'rejected']);
        
        ActivityLog::log('reject_organization', "Rejected organization: {$org->name}", 'Organization', $org->id);
        
        return back()->with('success', 'Organization rejected.');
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

    public function editEvent(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'target_audience' => 'nullable|string',
            'max_participants' => 'nullable|integer|min:1',
        ]);

        $event->update($validated);
        
        ActivityLog::log('edit_event', "Updated event: {$event->title}", 'Event', $event->id);
        
        return back()->with('success', 'Event updated successfully.');
    }

    public function deleteEvent($id)
    {
        $event = Event::findOrFail($id);
        $eventTitle = $event->title;
        $event->delete();
        
        ActivityLog::log('delete_event', "Deleted event: {$eventTitle}", 'Event', $id);
        
        return back()->with('success', 'Event deleted successfully.');
    }

    public function viewEventParticipants($id)
    {
        $event = Event::with(['participants.user', 'organization'])->findOrFail($id);
        
        return view('admin.event_participants', compact('event'));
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
            'target_audience' => 'nullable|in:all,alumni,sub_admins,specific_organization',
            'organization_id' => 'nullable|exists:organizations,id',
        ]);

        $validated['type'] = 'global';
        $validated['status'] = 'active';
        $validated['created_by'] = Auth::id();
        $validated['published_at'] = now();

        $announcement = Announcement::create($validated);
        
        ActivityLog::log('create_announcement', "Created announcement: {$announcement->title}", 'Announcement', $announcement->id);
        
        return back()->with('success', 'Announcement published successfully.');
    }

    public function editAnnouncement(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);
        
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
        $announcement = Announcement::findOrFail($id);
        $announcementTitle = $announcement->title;
        $announcement->delete();
        
        ActivityLog::log('delete_announcement', "Deleted announcement: {$announcementTitle}", 'Announcement', $id);
        
        return back()->with('success', 'Announcement deleted successfully.');
    }

    // Reports
    public function reports()
    {
        $alumniStats = [
            'total' => User::where('role', 'alumni')->count(),
            'by_course' => User::where('role', 'alumni')
                ->selectRaw('course, count(*) as count')
                ->groupBy('course')
                ->get(),
            'by_batch' => User::where('role', 'alumni')
                ->selectRaw('batch_year, count(*) as count')
                ->groupBy('batch_year')
                ->orderBy('batch_year', 'desc')
                ->get(),
            'by_employment' => User::where('role', 'alumni')
                ->selectRaw('employment_status, count(*) as count')
                ->groupBy('employment_status')
                ->get(),
        ];

        $eventStats = [
            'total' => Event::count(),
            'upcoming' => Event::where('event_date', '>', now())->count(),
            'completed' => Event::where('event_date', '<', now())->count(),
            'total_participants' => EventParticipant::count(),
            'by_type' => Event::selectRaw('type, count(*) as count')
                ->groupBy('type')
                ->get(),
        ];

        $organizationStats = [
            'total' => Organization::count(),
            'active' => Organization::where('status', 'active')->count(),
            'performance' => Organization::withCount(['members', 'events', 'announcements'])->get(),
        ];

        return view('admin.reports', compact('alumniStats', 'eventStats', 'organizationStats'));
    }

    public function exportReport(Request $request)
    {
        $type = $request->input('type', 'alumni');
        $format = $request->input('format', 'csv');

        ActivityLog::log('export_report', "Exported {$type} report in {$format} format");

        // Implement export logic based on type and format
        // This is a basic implementation - you can enhance with libraries like Laravel Excel
        
        if ($format === 'csv') {
            return $this->exportCSV($type);
        }
        
        return back()->with('error', 'Export format not supported yet.');
    }

    private function exportCSV($type)
    {
        $filename = $type . '_report_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() use ($type) {
            $file = fopen('php://output', 'w');
            
            if ($type === 'alumni') {
                fputcsv($file, ['Name', 'Email', 'Course', 'Batch Year', 'Employment Status', 'Status']);
                $users = User::where('role', 'alumni')->get();
                foreach ($users as $user) {
                    fputcsv($file, [
                        $user->name,
                        $user->email,
                        $user->course,
                        $user->batch_year,
                        $user->employment_status,
                        $user->status,
                    ]);
                }
            } elseif ($type === 'events') {
                fputcsv($file, ['Title', 'Type', 'Date', 'Venue', 'Status', 'Participants']);
                $events = Event::withCount('participants')->get();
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

    // Activity Logs
    public function activityLogs()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(50);
        
        return view('admin.activity_logs', compact('logs'));
    }

    // System Settings
    public function settings()
    {
        return view('admin.settings');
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
