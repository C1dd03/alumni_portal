<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\EventSponsorship;
use App\Models\Announcement;
use App\Models\ActivityLog;
use App\Services\OrganizationSubAdminService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use Dompdf\Options;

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
            'active' => User::where('role', 'alumni')->where('status', 'active')->count(),
            'deactivated' => User::where('role', 'alumni')->where('status', 'deactivated')->count(),
            'password_resets' => ActivityLog::where('action', 'reset_password')->count(),
        ];

        return view('admin.users', compact('users', 'stats'));
    }

    public function approveUser($id)
    {
        $user = User::findOrFail($id);
        
        // Policy enforcement
        $this->authorize('approveUser', $user);
        
        // Admin limitation: Cannot approve users that are already active
        if ($user->status === 'active') {
            return back()->with('error', 'User is already active.');
        }
        
        $user->update(['status' => 'active']);
        
        ActivityLog::log('approve_user', "Approved user: {$user->name}", 'User', $user->id);
        
        return back()->with('success', 'User approved successfully.');
    }

    public function deactivateUser($id)
    {
        $user = User::findOrFail($id);
        
        // Policy enforcement - prevent self-deactivation
        $this->authorize('deactivateUser', $user);
        
        $user->update(['status' => 'deactivated']);
        
        ActivityLog::log('deactivate_user', "Deactivated user: {$user->name}", 'User', $user->id);
        
        return back()->with('success', 'User deactivated successfully.');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        // Policy enforcement - prevent self-deletion
        $this->authorize('deleteUser', $user);
        
        $userName = $user->name;
        $user->delete();
        
        ActivityLog::log('delete_user', "Deleted user: {$userName}", 'User', $id);
        
        return back()->with('success', 'User deleted successfully.');
    }

    public function resetUserPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Policy enforcement
        $this->authorize('resetUserPassword', $user);
        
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

        // Admin limitation: Cannot change role of pending users without approval
        if ($user->status === 'pending' && $validated['role'] !== 'alumni') {
            return back()->with('error', 'Cannot change role of pending users. Please approve the user first.');
        }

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
        $organizations = Organization::where('status', 'active')->get();
        $stats = [
            'total' => User::where('role', 'sub_admin')->count(),
            'active' => User::where('role', 'sub_admin')->where('status', 'active')->count(),
        ];
        
        return view('admin.subadmins', compact('subAdmins', 'organizations', 'stats'));
    }

    public function createSubAdmin(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'organization_id' => 'required|exists:organizations,id',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Verify organization is active before assigning sub-admin
        $organization = Organization::findOrFail($validated['organization_id']);
        if ($organization->status !== 'active') {
            return back()->with('error', 'Cannot assign sub-admin to inactive organization.');
        }

        // Check if organization already has a sub-admin assigned
        if ($organization->admin_id) {
            return back()->with('error', 'This organization already has a sub-admin assigned.');
        }

        // Generate full name from first and last name
        $validated['name'] = trim($validated['first_name'] . ' ' . $validated['last_name']);
        $validated['role'] = 'sub_admin';
        $validated['status'] = 'active';
        $validated['password'] = Hash::make($validated['password']);

        $subAdmin = User::create($validated);
        
        // Update organization to reflect the sub-admin assignment
        $organization->update(['admin_id' => $subAdmin->id]);
        
        ActivityLog::log('create_subadmin', "Created sub-admin: {$subAdmin->name} for organization: {$organization->name}", 'User', $subAdmin->id);
        
        return back()->with('success', 'Sub-admin created and assigned to organization successfully.');
    }

    public function editSubAdmin(Request $request, $id)
    {
        $subAdmin = User::where('role', 'sub_admin')->findOrFail($id);
        $oldOrganizationId = $subAdmin->organization_id;
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'organization_id' => 'required|exists:organizations,id',
        ]);

        $newOrganizationId = $validated['organization_id'];
        
        // Verify new organization is active
        $newOrganization = Organization::findOrFail($newOrganizationId);
        if ($newOrganization->status !== 'active') {
            return back()->with('error', 'Cannot assign sub-admin to inactive organization.');
        }
        
        // If organization changed, update both old and new organizations
        if ($oldOrganizationId != $newOrganizationId) {
            // Check if new organization already has a different sub-admin
            if ($newOrganization->admin_id && $newOrganization->admin_id != $id) {
                return back()->with('error', 'The selected organization already has a sub-admin assigned.');
            }
            
            // Remove from old organization
            if ($oldOrganizationId) {
                $oldOrganization = Organization::find($oldOrganizationId);
                if ($oldOrganization && $oldOrganization->admin_id == $id) {
                    $oldOrganization->update(['admin_id' => null]);
                }
            }
            
            // Assign to new organization
            $newOrganization->update(['admin_id' => $id]);
        }

        // Generate full name from first and last name
        $validated['name'] = trim($validated['first_name'] . ' ' . $validated['last_name']);

        $subAdmin->update($validated);
        
        ActivityLog::log('edit_subadmin', "Updated sub-admin: {$subAdmin->name}", 'User', $subAdmin->id);
        
        return back()->with('success', 'Sub-admin updated successfully.');
    }

    public function deleteSubAdmin($id)
    {
        $subAdmin = User::where('role', 'sub_admin')->findOrFail($id);
        $subAdminName = $subAdmin->name;
        
        // Remove sub-admin assignment from organization if exists
        if ($subAdmin->organization_id) {
            $organization = Organization::find($subAdmin->organization_id);
            if ($organization && $organization->admin_id == $id) {
                $organization->update(['admin_id' => null]);
            }
        }
        
        $subAdmin->delete();
        
        ActivityLog::log('delete_subadmin', "Deleted sub-admin: {$subAdminName}", 'User', $id);
        
        return back()->with('success', 'Sub-admin deleted successfully.');
    }

    // Organization Management
    public function organizations()
    {
        $organizations = Organization::withCount(['members', 'events', 'announcements'])
            ->with('admin')
            ->latest()
            ->paginate(15);
        $stats = [
            'total' => Organization::count(),
            'active' => Organization::where('status', 'active')->count(),
            'pending' => Organization::where('status', 'pending')->count(),
            'suspended' => Organization::where('status', 'suspended')->count(),
        ];

        // Get available sub-admins (those not assigned to any organization)
        $availableSubAdmins = User::where('role', 'sub_admin')
            ->where('status', 'active')
            ->whereNull('organization_id')
            ->get();

        return view('admin.organizations', compact('organizations', 'stats', 'availableSubAdmins'));
    }

    public function createOrganization(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:organizations,name',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'nullable|in:pending,active',
        ]);

        // Set default status to active when admin creates organization
        $validated['status'] = $validated['status'] ?? 'active';

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('organization_logos', 'public');
            $validated['logo'] = $path;
        }

        $organization = Organization::create($validated);
        
        ActivityLog::log('create_organization', "Created organization: {$organization->name}", 'Organization', $organization->id);
        
        return back()->with('success', 'Organization created successfully.');
    }

    public function approveOrganization($id)
    {
        $org = Organization::findOrFail($id);
        
        // Admin limitation: Cannot approve already active organizations
        if ($org->status === 'active') {
            return back()->with('error', 'Organization is already active.');
        }
        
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
            'name' => 'required|string|max:255|unique:organizations,name,' . $id,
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

    public function deleteOrganization($id)
    {
        $org = Organization::findOrFail($id);
        $orgName = $org->name;
        
        // Check if organization has members
        if ($org->members()->count() > 0) {
            return back()->with('error', 'Cannot delete organization with active members. Please remove all members first.');
        }
        
        // Remove sub-admin assignment if exists
        if ($org->admin_id) {
            $subAdmin = User::find($org->admin_id);
            if ($subAdmin) {
                $subAdmin->update(['organization_id' => null]);
            }
        }
        
        $org->delete();
        
        ActivityLog::log('delete_organization', "Deleted organization: {$orgName}", 'Organization', $id);
        
        return back()->with('success', 'Organization deleted successfully.');
    }

    public function assignSubAdmin(Request $request, $id)
    {
        $org = Organization::findOrFail($id);
        
        $validated = $request->validate([
            'sub_admin_id' => 'required|exists:users,id',
        ]);

        $subAdmin = User::findOrFail($validated['sub_admin_id']);
        
        // Verify user is a sub-admin
        if ($subAdmin->role !== 'sub_admin') {
            return back()->with('error', 'Selected user is not a sub-admin.');
        }
        
        // Verify sub-admin is not already assigned to another organization
        if ($subAdmin->organization_id && $subAdmin->organization_id != $id) {
            return back()->with('error', 'Sub-admin is already assigned to another organization.');
        }
        
        // Verify organization is active
        if ($org->status !== 'active') {
            return back()->with('error', 'Cannot assign sub-admin to inactive organization.');
        }
        
        // Use service to handle assignment with proper sync
        $service = new OrganizationSubAdminService();
        
        if ($org->admin_id && $org->admin_id != $validated['sub_admin_id']) {
            // Replace existing sub-admin
            $service->replaceSubAdmin($org, $subAdmin);
        } else {
            // Assign new sub-admin
            $service->assignSubAdmin($org, $subAdmin);
        }
        
        return back()->with('success', 'Sub-admin assigned successfully.');
    }

    public function unassignSubAdmin($id)
    {
        $org = Organization::findOrFail($id);
        
        if (!$org->admin_id) {
            return back()->with('error', 'No sub-admin assigned to this organization.');
        }
        
        // Use service to handle unassignment with proper sync
        $service = new OrganizationSubAdminService();
        $success = $service->unassignSubAdmin($org);
        
        if ($success) {
            return back()->with('success', 'Sub-admin unassigned successfully.');
        } else {
            return back()->with('error', 'Failed to unassign sub-admin.');
        }
    }

    public function viewOrganizationActivity($id)
    {
        $organization = Organization::with(['admin', 'members', 'events', 'announcements'])->findOrFail($id);
        
        // Get organization activity logs
        $activityLogs = ActivityLog::where('model_type', 'Organization')
            ->where('model_id', $id)
            ->orWhere(function($query) use ($organization) {
                // Include activities by the organization's sub-admin
                if ($organization->admin_id) {
                    $query->where('user_id', $organization->admin_id);
                }
            })
            ->latest()
            ->paginate(20);
        
        $stats = [
            'total_members' => $organization->members()->count(),
            'total_events' => $organization->events()->count(),
            'upcoming_events' => $organization->events()->where('event_date', '>', now())->count(),
            'total_announcements' => $organization->announcements()->count(),
            'recent_activity' => ActivityLog::where('model_type', 'Organization')
                ->where('model_id', $id)
                ->where('created_at', '>=', now()->subDays(30))
                ->count(),
        ];
        
        return view('admin.organization_activity', compact('organization', 'activityLogs', 'stats'));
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
            'event_date' => 'required|date|after:today',
            'event_end_date' => 'nullable|date|after_or_equal:event_date',
            'target_audience' => 'nullable|string',
            'max_participants' => 'nullable|integer|min:1',
        ]);

        // University-wide events created by admin are auto-approved
        $validated['type'] = 'university';
        $validated['status'] = 'approved';
        $validated['created_by'] = Auth::id();

        $event = Event::create($validated);
        
        ActivityLog::log('create_event', "Created university-wide event: {$event->title}", 'Event', $event->id);
        
        return back()->with('success', 'University event created and published successfully.');
    }

    public function approveEvent($id)
    {
        $event = Event::findOrFail($id);
        
        // Policy enforcement
        $this->authorize('approveEvent', $event);
        
        // Admin limitation: Cannot bypass event approval workflow
        if ($event->status === 'approved') {
            return back()->with('error', 'Event is already approved.');
        }
        
        if ($event->status !== 'pending') {
            return back()->with('error', 'Only pending events can be approved.');
        }
        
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
        $event = Event::with(['participants.user', 'organization', 'creator', 'sponsorships.user'])->findOrFail($id);
        $stats = [
            'total_registered' => $event->participants()->count(),
            'attended' => $event->participants()->whereNotNull('attended_at')->count(),
            'pending' => $event->participants()->whereNull('attended_at')->count(),
            'total_sponsorships' => $event->sponsorships()->where('status', 'confirmed')->count(),
            'total_funding' => $event->sponsorships()->where('status', 'confirmed')->sum('amount'),
            'qr_donations' => $event->sponsorships()->where('type', 'qr_code')->where('status', 'confirmed')->sum('amount'),
        ];
        
        return view('admin.event_participants', compact('event', 'stats'));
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

        $sponsorshipStats = [
            'total_sponsorships' => EventSponsorship::where('status', 'confirmed')->count(),
            'total_funding' => EventSponsorship::where('status', 'confirmed')->sum('amount'),
            'qr_donations' => EventSponsorship::where('type', 'qr_code')->where('status', 'confirmed')->sum('amount'),
            'cash_donations' => EventSponsorship::where('type', 'cash')->where('status', 'confirmed')->sum('amount'),
            'by_type' => EventSponsorship::where('status', 'confirmed')
                ->selectRaw('type, count(*) as count, sum(amount) as total')
                ->groupBy('type')
                ->get(),
            'recent_sponsorships' => EventSponsorship::with(['event', 'user'])
                ->where('status', 'confirmed')
                ->latest()
                ->take(10)
                ->get(),
        ];

        return view('admin.reports', compact('alumniStats', 'eventStats', 'organizationStats', 'sponsorshipStats'));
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
                fputcsv($file, ['Event', 'Date', 'Registered', 'Attended', 'Absent', 'Late', 'Attendance Rate']);
                $events = Event::with('participants')->get();
                foreach ($events as $event) {
                    $registered = $event->participants->count();
                    $attended = $event->participants->where('status', 'attended')->count();
                    $absent = $event->participants->where('status', 'absent')->count();
                    $late = $event->participants->where('status', 'late')->count();
                    $rate = $registered > 0 ? round(($attended / $registered) * 100, 2) : 0;

                    fputcsv($file, [
                        $event->title,
                        optional($event->event_date)->format('Y-m-d'),
                        $registered,
                        $attended,
                        $absent,
                        $late,
                        $rate . '%',
                    ]);
                }
            } elseif ($type === 'activity_logs') {
                fputcsv($file, ['Timestamp', 'User', 'Action', 'Model Type', 'Model ID', 'Description', 'IP Address', 'User Agent']);
                $logs = ActivityLog::with('user')->orderByDesc('created_at')->get();
                foreach ($logs as $log) {
                    fputcsv($file, [
                        $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : null,
                        $log->user->name ?? 'System',
                        $log->action,
                        $log->model_type,
                        $log->model_id,
                        $log->description,
                        $log->ip_address,
                        $log->user_agent,
                    ]);
                }
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Activity Logs - Full Audit Trail
    public function activityLogs(Request $request)
    {
        $query = ActivityLog::with('user');
        
        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        
        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Filter by model type
        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }
        
        // Show more logs per page and preserve current filters across pagination links
        $logs = $query->latest()->paginate(50)->withQueryString();
        
        // Get unique actions and model types for filter dropdowns
        $actions = ActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');
        $modelTypes = ActivityLog::select('model_type')->whereNotNull('model_type')->distinct()->orderBy('model_type')->pluck('model_type');
        
        return view('admin.activity_logs', compact('logs', 'actions', 'modelTypes'));
    }
    
    // View detailed user activity
    public function viewUserActivity($id)
    {
        $user = User::findOrFail($id);
        $logs = ActivityLog::where('user_id', $id)
            ->latest()
            ->paginate(30);
        
        $stats = [
            'total_actions' => ActivityLog::where('user_id', $id)->count(),
            'logins' => ActivityLog::where('user_id', $id)->where('action', 'login')->count(),
            'last_login' => $user->last_login_at,
            'events_registered' => EventParticipant::where('user_id', $id)->count(),
        ];
        
        return view('admin.user_activity', compact('user', 'logs', 'stats'));
    }

    // System Settings
    public function settings()
    {
        $stats = [
            'total_users' => User::count(),
            'total_alumni' => User::where('role', 'alumni')->count(),
            'total_subadmins' => User::where('role', 'sub_admin')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_organizations' => Organization::count(),
            'total_events' => Event::count(),
            'total_activity_logs' => ActivityLog::count(),
            'database_size' => $this->getDatabaseSize(),
        ];
        
        return view('admin.settings', compact('stats'));
    }
    
    // Helper method to get database size
    private function getDatabaseSize()
    {
        try {
            $dbName = config('database.connections.mysql.database');
            $result = \DB::select("SELECT 
                ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb 
                FROM information_schema.TABLES 
                WHERE table_schema = ?", [$dbName]);
            return $result[0]->size_mb ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }
    
    // Backup system data
    public function backupSystem()
    {
        // Admin permission: Can perform backups
        ActivityLog::log('backup_system', 'Initiated system backup');
        
        // This is a placeholder - implement actual backup logic
        return back()->with('success', 'System backup initiated. You will be notified when complete.');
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

    // Analytics Dashboard
    public function analytics()
    {
        // Event Engagement Overview
        $totalEvents = Event::count();
        $totalAttendees = EventParticipant::where('status', 'attended')->count();
        $avgAttendeesPerEvent = $totalEvents > 0 ? round($totalAttendees / $totalEvents, 2) : 0;
        
        // Most and Least Active Organizations
        $organizationEngagement = Organization::withCount([
            'events',
            'members'
        ])->get();
        
        $mostActiveOrg = $organizationEngagement->sortByDesc('events_count')->first();
        $leastActiveOrg = $organizationEngagement->sortBy('events_count')->first();
        
        // Peak Engagement by Month
        $monthlyEngagement = EventParticipant::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();
        
        // Fill missing months with 0
        $peakEngagementByMonth = [];
        for ($i = 1; $i <= 12; $i++) {
            $peakEngagementByMonth[] = $monthlyEngagement[$i] ?? 0;
        }
        
        // Participation Trends - Monthly Attendance
        $participationTrends = EventParticipant::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Engagement by Event Type
        $engagementByType = Event::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->get();
        
        // Organization Engagement Levels
        $orgEngagementLevels = Organization::withCount('events')
            ->orderByDesc('events_count')
            ->take(10)
            ->get();
        
        // User Segment Engagement
        $userSegmentEngagement = EventParticipant::join('users', 'event_participants.user_id', '=', 'users.id')
            ->selectRaw('users.role, COUNT(*) as count')
            ->groupBy('users.role')
            ->get();
        
        $totalParticipations = $userSegmentEngagement->sum('count');
        $userSegmentPercentages = $userSegmentEngagement->mapWithKeys(function ($item) use ($totalParticipations) {
            $percentage = $totalParticipations > 0 ? round(($item->count / $totalParticipations) * 100, 2) : 0;
            return [$item->role => ['count' => $item->count, 'percentage' => $percentage]];
        });
        
        // Top Performing Events
        $topEvents = Event::withCount([
            'participants' => function ($query) {
                $query->where('status', 'attended');
            }
        ])
        ->with(['organization', 'sponsorships'])
        ->orderByDesc('participants_count')
        ->take(10)
        ->get()
        ->map(function ($event) {
            return [
                'id' => $event->id,
                'name' => $event->title,
                'organization' => $event->organization->name ?? 'N/A',
                'attendees' => $event->participants_count,
                'sponsors' => $event->sponsorships->count(),
                'status' => $event->status,
            ];
        });
        
        // Low Engagement Events
        $lowEngagementEvents = Event::withCount([
            'participants' => function ($query) {
                $query->where('status', 'attended');
            }
        ])
        ->having('participants_count', '<', 10)
        ->orderBy('participants_count')
        ->take(10)
        ->get();
        
        // Sponsorship Engagement Analytics
        $totalSponsorship = EventSponsorship::where('status', 'confirmed')->sum('amount');
        $mostSponsoredEvent = Event::withSum('sponsorships', 'amount')
            ->orderByDesc('sponsorships_sum_amount')
            ->first();
        
        $topSponsors = EventSponsorship::selectRaw('sponsor_name, COUNT(*) as count, SUM(amount) as total')
            ->where('status', 'confirmed')
            ->groupBy('sponsor_name')
            ->orderByDesc('total')
            ->take(5)
            ->get();
        
        $qrVsCashSponsorship = [
            'qr' => EventSponsorship::where('type', 'qr_code')->where('status', 'confirmed')->sum('amount'),
            'cash' => EventSponsorship::where('type', 'cash')->where('status', 'confirmed')->sum('amount'),
        ];
        
        // Sponsorship Trend per Month
        $sponsorshipTrend = EventSponsorship::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(amount) as total')
            ->where('status', 'confirmed')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Activity Heatmap - Events by Day of Week and Hour
        $activityHeatmap = Event::selectRaw('DAYOFWEEK(event_date) as day, HOUR(event_time) as hour, COUNT(*) as count')
            ->whereNotNull('event_time')
            ->groupBy('day', 'hour')
            ->get()
            ->groupBy('day')
            ->map(function ($dayData) {
                return $dayData->pluck('count', 'hour')->toArray();
            });
        
        return view('admin.analytics', compact(
            'totalEvents',
            'totalAttendees',
            'avgAttendeesPerEvent',
            'mostActiveOrg',
            'leastActiveOrg',
            'peakEngagementByMonth',
            'participationTrends',
            'engagementByType',
            'orgEngagementLevels',
            'userSegmentPercentages',
            'topEvents',
            'lowEngagementEvents',
            'totalSponsorship',
            'mostSponsoredEvent',
            'topSponsors',
            'qrVsCashSponsorship',
            'sponsorshipTrend',
            'activityHeatmap'
        ));
    }

    public function exportAnalytics(Request $request)
    {
        $format = $request->input('format', 'csv');
        
        ActivityLog::log('export_analytics', "Exported analytics in {$format} format");
        
        if ($format === 'csv') {
            return $this->exportAnalyticsCSV();
        } elseif ($format === 'pdf') {
            return $this->exportAnalyticsPDF();
        }
        
        return back()->with('error', 'Export format not supported.');
    }

    private function exportAnalyticsCSV()
    {
        $filename = 'engagement_analytics_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // Event Engagement Overview
            fputcsv($file, ['Event Engagement Overview']);
            fputcsv($file, ['Metric', 'Value']);
            fputcsv($file, ['Total Events', Event::count()]);
            fputcsv($file, ['Total Attendees', EventParticipant::where('status', 'attended')->count()]);
            fputcsv($file, ['Average Attendees per Event', Event::count() > 0 ? round(EventParticipant::where('status', 'attended')->count() / Event::count(), 2) : 0]);
            fputcsv($file, []);
            
            // Top Performing Events
            fputcsv($file, ['Top Performing Events']);
            fputcsv($file, ['Event Name', 'Organization', 'Total Attendees', 'Sponsors', 'Status']);
            $topEvents = Event::withCount(['participants' => function ($query) {
                $query->where('status', 'attended');
            }])
            ->with(['organization', 'sponsorships'])
            ->orderByDesc('participants_count')
            ->take(10)
            ->get();
            
            foreach ($topEvents as $event) {
                fputcsv($file, [
                    $event->title,
                    $event->organization->name ?? 'N/A',
                    $event->participants_count,
                    $event->sponsorships->count(),
                    $event->status,
                ]);
            }
            fputcsv($file, []);
            
            // Sponsorship Analytics
            fputcsv($file, ['Sponsorship Analytics']);
            fputcsv($file, ['Total Sponsorship Amount', EventSponsorship::where('status', 'confirmed')->sum('amount')]);
            fputcsv($file, ['QR-based Sponsorship', EventSponsorship::where('type', 'qr_code')->where('status', 'confirmed')->sum('amount')]);
            fputcsv($file, ['Cash Sponsorship', EventSponsorship::where('type', 'cash')->where('status', 'confirmed')->sum('amount')]);
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportAnalyticsPDF()
    {
        if (!class_exists(\Dompdf\Dompdf::class)) {
            return back()->with('error', 'PDF export library is not installed. Please run "composer require dompdf/dompdf" and try again.');
        }

        // Event Engagement Overview
        $totalEvents = Event::count();
        $totalAttendees = EventParticipant::where('status', 'attended')->count();
        $avgAttendeesPerEvent = $totalEvents > 0 ? round($totalAttendees / $totalEvents, 2) : 0;

        // Most and Least Active Organizations
        $organizationEngagement = Organization::withCount(['events', 'members'])->get();
        $mostActiveOrg = $organizationEngagement->sortByDesc('events_count')->first();
        $leastActiveOrg = $organizationEngagement->sortBy('events_count')->first();

        // Peak Engagement by Month
        $monthlyEngagement = EventParticipant::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        $peakEngagementByMonth = [];
        for ($i = 1; $i <= 12; $i++) {
            $peakEngagementByMonth[] = $monthlyEngagement[$i] ?? 0;
        }

        // Participation Trends - Monthly Attendance (last 12 months)
        $participationTrendsCollection = EventParticipant::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $participationTrends = $participationTrendsCollection->map(function ($row) {
            return ['month' => $row->month, 'count' => $row->count];
        })->toArray();

        // Engagement by Event Type
        $engagementByType = Event::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->get();

        // Organization Engagement Levels
        $orgEngagementLevels = Organization::withCount('events')
            ->orderByDesc('events_count')
            ->take(10)
            ->get();

        // User Segment Engagement
        $userSegmentEngagement = EventParticipant::join('users', 'event_participants.user_id', '=', 'users.id')
            ->selectRaw('users.role, COUNT(*) as count')
            ->groupBy('users.role')
            ->get();

        $totalParticipations = $userSegmentEngagement->sum('count');
        $userSegmentPercentages = $userSegmentEngagement->mapWithKeys(function ($item) use ($totalParticipations) {
            $percentage = $totalParticipations > 0 ? round(($item->count / $totalParticipations) * 100, 2) : 0;
            return [$item->role => ['count' => $item->count, 'percentage' => $percentage]];
        })->toArray();

        // Top Performing Events
        $topEventsCollection = Event::withCount([
            'participants' => function ($query) {
                $query->where('status', 'attended');
            }
        ])
        ->with(['organization', 'sponsorships'])
        ->orderByDesc('participants_count')
        ->take(10)
        ->get();

        $topEvents = $topEventsCollection->map(function ($event) {
            return [
                'id' => $event->id,
                'name' => $event->title,
                'organization' => $event->organization->name ?? 'N/A',
                'attendees' => $event->participants_count,
                'sponsors' => $event->sponsorships->count(),
                'status' => $event->status,
            ];
        })->toArray();

        // Low Engagement Events
        $lowEngagementEvents = Event::withCount([
            'participants' => function ($query) {
                $query->where('status', 'attended');
            }
        ])
        ->having('participants_count', '<', 10)
        ->orderBy('participants_count')
        ->take(10)
        ->get();

        // Sponsorship Engagement Analytics
        $totalSponsorship = EventSponsorship::where('status', 'confirmed')->sum('amount');
        $mostSponsoredEvent = Event::withSum('sponsorships', 'amount')
            ->orderByDesc('sponsorships_sum_amount')
            ->first();

        $topSponsors = EventSponsorship::selectRaw('sponsor_name, COUNT(*) as count, SUM(amount) as total')
            ->where('status', 'confirmed')
            ->groupBy('sponsor_name')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $qrVsCashSponsorship = [
            'qr' => EventSponsorship::where('type', 'qr_code')->where('status', 'confirmed')->sum('amount'),
            'cash' => EventSponsorship::where('type', 'cash')->where('status', 'confirmed')->sum('amount'),
        ];

        // Sponsorship Trend per Month (last 12 months)
        $sponsorshipTrendCollection = EventSponsorship::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(amount) as total')
            ->where('status', 'confirmed')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $sponsorshipTrend = $sponsorshipTrendCollection->map(function ($row) {
            return ['month' => $row->month, 'total' => $row->total];
        })->toArray();

        // Activity Heatmap - Events by Day of Week and Hour
        $activityHeatmap = Event::selectRaw('DAYOFWEEK(event_date) as day, HOUR(event_time) as hour, COUNT(*) as count')
            ->whereNotNull('event_time')
            ->groupBy('day', 'hour')
            ->get()
            ->groupBy('day')
            ->map(function ($dayData) {
                return $dayData->pluck('count', 'hour')->toArray();
            });

        $html = view('admin.analytics-pdf', compact(
            'totalEvents',
            'totalAttendees',
            'avgAttendeesPerEvent',
            'mostActiveOrg',
            'leastActiveOrg',
            'peakEngagementByMonth',
            'participationTrends',
            'engagementByType',
            'orgEngagementLevels',
            'userSegmentPercentages',
            'topEvents',
            'lowEngagementEvents',
            'totalSponsorship',
            'mostSponsoredEvent',
            'topSponsors',
            'qrVsCashSponsorship',
            'sponsorshipTrend',
            'activityHeatmap'
        ))->render();

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = 'engagement_analytics_' . date('Y-m-d') . '.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    // Organization Performance Reports
    public function organizationReports(Request $request)
    {
        $query = Organization::withCount(['members', 'events'])
            ->with('admin');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_range')) {
            $dateRange = $request->date_range;
            $query->whereHas('events', function($q) use ($dateRange) {
                switch($dateRange) {
                    case 'today':
                        $q->whereDate('event_date', today());
                        break;
                    case 'week':
                        $q->whereBetween('event_date', [now()->startOfWeek(), now()->endOfWeek()]);
                        break;
                    case 'month':
                        $q->whereMonth('event_date', now()->month)
                          ->whereYear('event_date', now()->year);
                        break;
                    case 'year':
                        $q->whereYear('event_date', now()->year);
                        break;
                }
            });
        }

        $organizations = $query->get()->map(function($org) use ($request) {
            // Calculate total attendance
            $totalAttendance = EventParticipant::whereHas('event', function($q) use ($org) {
                $q->where('organization_id', $org->id);
            })->where('status', 'attended')->count();

            // Calculate total funds
            $sponsorshipsQuery = EventSponsorship::whereHas('event', function($q) use ($org) {
                $q->where('organization_id', $org->id);
            })->where('status', 'confirmed');

            if ($request->filled('funding_type')) {
                $sponsorshipsQuery->where('type', $request->funding_type);
            }

            $totalFunds = $sponsorshipsQuery->sum('amount');
            $qrFunds = EventSponsorship::whereHas('event', function($q) use ($org) {
                $q->where('organization_id', $org->id);
            })->where('status', 'confirmed')->where('type', 'qr_code')->sum('amount');
            
            $cashFunds = EventSponsorship::whereHas('event', function($q) use ($org) {
                $q->where('organization_id', $org->id);
            })->where('status', 'confirmed')->where('type', 'cash')->sum('amount');

            // Calculate performance score
            $eventsScore = min(($org->events_count / 10) * 30, 30); // Max 30 points
            $attendanceScore = min(($totalAttendance / 100) * 30, 30); // Max 30 points
            $membersScore = min(($org->members_count / 50) * 20, 20); // Max 20 points
            $fundsScore = min(($totalFunds / 10000) * 20, 20); // Max 20 points
            $performanceScore = $eventsScore + $attendanceScore + $membersScore + $fundsScore;

            // Apply attendance level filter
            if ($request->filled('attendance_level')) {
                $level = $request->attendance_level;
                if (($level === 'high' && $totalAttendance <= 50) ||
                    ($level === 'medium' && ($totalAttendance < 20 || $totalAttendance > 50)) ||
                    ($level === 'low' && $totalAttendance >= 20)) {
                    return null;
                }
            }

            $org->total_attendance = $totalAttendance;
            $org->total_funds = $totalFunds;
            $org->qr_funds = $qrFunds;
            $org->cash_funds = $cashFunds;
            $org->performance_score = $performanceScore;

            return $org;
        })->filter();

        // Calculate summary statistics
        $totalOrganizations = $organizations->count();
        $totalEvents = $organizations->sum('events_count');
        $totalAttendance = $organizations->sum('total_attendance');
        $totalFunds = $organizations->sum('total_funds');

        ActivityLog::log('view_organization_reports', 'Viewed organization performance reports');

        return view('admin.organization-reports', compact(
            'organizations',
            'totalOrganizations',
            'totalEvents',
            'totalAttendance',
            'totalFunds'
        ));
    }

    public function organizationReportDetail($id)
    {
        $organization = Organization::with(['admin', 'members', 'events'])->findOrFail($id);

        // Activity Summary
        $totalEvents = $organization->events()->count();
        $totalAttendance = EventParticipant::whereHas('event', function($q) use ($organization) {
            $q->where('organization_id', $organization->id);
        })->where('status', 'attended')->count();
        
        $totalDonations = EventSponsorship::whereHas('event', function($q) use ($organization) {
            $q->where('organization_id', $organization->id);
        })->where('status', 'confirmed')->sum('amount');
        
        $totalMembers = $organization->members()->count();

        $activitySummary = [
            'total_events' => $totalEvents,
            'total_attendance' => $totalAttendance,
            'total_donations' => $totalDonations,
            'total_members' => $totalMembers,
        ];

        // Engagement Rating
        $activeMembers = $organization->members()
            ->whereHas('eventParticipations', function($q) {
                $q->where('status', 'attended')
                  ->where('created_at', '>=', now()->subMonths(3));
            })->count();
        
        $activeMembersPercentage = $totalMembers > 0 ? round(($activeMembers / $totalMembers) * 100, 1) : 0;
        
        $avgAttendanceRate = 0;
        if ($totalEvents > 0) {
            $totalRegistrations = EventParticipant::whereHas('event', function($q) use ($organization) {
                $q->where('organization_id', $organization->id);
            })->count();
            $avgAttendanceRate = $totalRegistrations > 0 ? round(($totalAttendance / $totalRegistrations) * 100, 1) : 0;
        }

        // Calculate trend (compare last 3 months vs previous 3 months)
        $recentAttendance = EventParticipant::whereHas('event', function($q) use ($organization) {
            $q->where('organization_id', $organization->id)
              ->where('event_date', '>=', now()->subMonths(3));
        })->where('status', 'attended')->count();

        $previousAttendance = EventParticipant::whereHas('event', function($q) use ($organization) {
            $q->where('organization_id', $organization->id)
              ->whereBetween('event_date', [now()->subMonths(6), now()->subMonths(3)]);
        })->where('status', 'attended')->count();

        $trend = 'stable';
        if ($recentAttendance > $previousAttendance * 1.1) {
            $trend = 'growth';
        } elseif ($recentAttendance < $previousAttendance * 0.9) {
            $trend = 'decline';
        }

        $engagementScore = ($activeMembersPercentage * 0.4) + ($avgAttendanceRate * 0.6);

        $engagementRating = [
            'score' => $engagementScore,
            'active_members_percentage' => $activeMembersPercentage,
            'avg_attendance_rate' => $avgAttendanceRate,
            'trend' => $trend,
        ];

        // Event Breakdown
        $events = Event::where('organization_id', $organization->id)
            ->withCount([
                'participants',
                'participants as attended_count' => function($q) {
                    $q->where('status', 'attended');
                }
            ])
            ->with(['sponsorships' => function($q) {
                $q->where('status', 'confirmed');
            }])
            ->latest('event_date')
            ->get()
            ->map(function($event) {
                $event->total_donations = $event->sponsorships->sum('amount');
                return $event;
            });

        // Funding Summary
        $sponsorships = EventSponsorship::whereHas('event', function($q) use ($organization) {
            $q->where('organization_id', $organization->id);
        })
        ->where('status', 'confirmed')
        ->with('event')
        ->latest('donated_at')
        ->get();

        $fundingSummary = [
            'total_qr' => $sponsorships->where('type', 'qr_code')->sum('amount'),
            'total_cash' => $sponsorships->where('type', 'cash')->sum('amount'),
        ];

        // Engagement Metrics
        $engagementMetrics = [
            'active_members' => $activeMembers,
            'inactive_members' => $totalMembers - $activeMembers,
            'active_percentage' => $activeMembersPercentage,
            'inactive_percentage' => 100 - $activeMembersPercentage,
        ];

        // Engagement Trend (Last 6 months)
        $engagementTrend = [
            'months' => [],
            'attendance' => [],
        ];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $engagementTrend['months'][] = $month->format('M Y');
            
            $monthAttendance = EventParticipant::whereHas('event', function($q) use ($organization, $month) {
                $q->where('organization_id', $organization->id)
                  ->whereMonth('event_date', $month->month)
                  ->whereYear('event_date', $month->year);
            })->where('status', 'attended')->count();
            
            $engagementTrend['attendance'][] = $monthAttendance;
        }

        ActivityLog::log('view_organization_detail_report', "Viewed detailed report for organization: {$organization->name}", 'Organization', $organization->id);

        return view('admin.organization-report-detail', compact(
            'organization',
            'activitySummary',
            'engagementRating',
            'events',
            'fundingSummary',
            'sponsorships',
            'engagementMetrics',
            'engagementTrend'
        ));
    }

    public function exportOrganizationReports(Request $request)
    {
        $format = $request->input('format', 'csv');
        
        ActivityLog::log('export_organization_reports', "Exported organization reports in {$format} format");
        
        if ($format === 'csv') {
            return $this->exportOrganizationReportsCSV($request);
        } elseif ($format === 'pdf') {
            return $this->exportOrganizationReportsPDF($request);
        }
        
        return back()->with('error', 'Export format not supported.');
    }

    private function exportOrganizationReportsCSV(Request $request)
    {
        $filename = 'organization_reports_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() use ($request) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Organization Performance Reports']);
            fputcsv($file, ['Generated on: ' . now()->format('F d, Y H:i:s')]);
            fputcsv($file, []);
            
            fputcsv($file, ['Organization Name', 'Status', 'Total Members', 'Total Events', 'Total Attendance', 'QR Funds', 'Cash Funds', 'Total Funds', 'Performance Score']);
            
            $organizations = Organization::withCount(['members', 'events'])->get();
            
            foreach ($organizations as $org) {
                $totalAttendance = EventParticipant::whereHas('event', function($q) use ($org) {
                    $q->where('organization_id', $org->id);
                })->where('status', 'attended')->count();

                $qrFunds = EventSponsorship::whereHas('event', function($q) use ($org) {
                    $q->where('organization_id', $org->id);
                })->where('status', 'confirmed')->where('type', 'qr_code')->sum('amount');
                
                $cashFunds = EventSponsorship::whereHas('event', function($q) use ($org) {
                    $q->where('organization_id', $org->id);
                })->where('status', 'confirmed')->where('type', 'cash')->sum('amount');

                $totalFunds = $qrFunds + $cashFunds;

                $eventsScore = min(($org->events_count / 10) * 30, 30);
                $attendanceScore = min(($totalAttendance / 100) * 30, 30);
                $membersScore = min(($org->members_count / 50) * 20, 20);
                $fundsScore = min(($totalFunds / 10000) * 20, 20);
                $performanceScore = $eventsScore + $attendanceScore + $membersScore + $fundsScore;

                fputcsv($file, [
                    $org->name,
                    ucfirst($org->status),
                    $org->members_count,
                    $org->events_count,
                    $totalAttendance,
                    number_format($qrFunds, 2),
                    number_format($cashFunds, 2),
                    number_format($totalFunds, 2),
                    number_format($performanceScore, 1) . '%',
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportOrganizationReportsPDF(Request $request)
    {
        if (!class_exists(\Dompdf\Dompdf::class)) {
            return back()->with('error', 'PDF export library is not installed. Please run "composer require dompdf/dompdf" and try again.');
        }

        $query = Organization::withCount(['members', 'events'])
            ->with('admin');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_range')) {
            $dateRange = $request->date_range;
            $query->whereHas('events', function($q) use ($dateRange) {
                switch($dateRange) {
                    case 'today':
                        $q->whereDate('event_date', today());
                        break;
                    case 'week':
                        $q->whereBetween('event_date', [now()->startOfWeek(), now()->endOfWeek()]);
                        break;
                    case 'month':
                        $q->whereMonth('event_date', now()->month)
                          ->whereYear('event_date', now()->year);
                        break;
                    case 'year':
                        $q->whereYear('event_date', now()->year);
                        break;
                }
            });
        }

        $organizations = $query->get()->map(function($org) use ($request) {
            $totalAttendance = EventParticipant::whereHas('event', function($q) use ($org) {
                $q->where('organization_id', $org->id);
            })->where('status', 'attended')->count();

            $sponsorshipsQuery = EventSponsorship::whereHas('event', function($q) use ($org) {
                $q->where('organization_id', $org->id);
            })->where('status', 'confirmed');

            if ($request->filled('funding_type')) {
                $sponsorshipsQuery->where('type', $request->funding_type);
            }

            $totalFunds = $sponsorshipsQuery->sum('amount');

            $qrFunds = EventSponsorship::whereHas('event', function($q) use ($org) {
                $q->where('organization_id', $org->id);
            })->where('status', 'confirmed')->where('type', 'qr_code')->sum('amount');
            
            $cashFunds = EventSponsorship::whereHas('event', function($q) use ($org) {
                $q->where('organization_id', $org->id);
            })->where('status', 'confirmed')->where('type', 'cash')->sum('amount');

            $eventsScore = min(($org->events_count / 10) * 30, 30);
            $attendanceScore = min(($totalAttendance / 100) * 30, 30);
            $membersScore = min(($org->members_count / 50) * 20, 20);
            $fundsScore = min(($totalFunds / 10000) * 20, 20);
            $performanceScore = $eventsScore + $attendanceScore + $membersScore + $fundsScore;

            if ($request->filled('attendance_level')) {
                $level = $request->attendance_level;
                if (($level === 'high' && $totalAttendance <= 50) ||
                    ($level === 'medium' && ($totalAttendance < 20 || $totalAttendance > 50)) ||
                    ($level === 'low' && $totalAttendance >= 20)) {
                    return null;
                }
            }

            $org->total_attendance = $totalAttendance;
            $org->total_funds = $totalFunds;
            $org->qr_funds = $qrFunds;
            $org->cash_funds = $cashFunds;
            $org->performance_score = $performanceScore;

            return $org;
        })->filter();

        $totalOrganizations = $organizations->count();
        $totalEvents = $organizations->sum('events_count');
        $totalAttendance = $organizations->sum('total_attendance');
        $totalFunds = $organizations->sum('total_funds');

        $filters = $request->only(['status', 'date_range', 'event_category', 'funding_type', 'attendance_level']);

        $html = view('admin.organization-reports-pdf', compact(
            'organizations',
            'totalOrganizations',
            'totalEvents',
            'totalAttendance',
            'totalFunds',
            'filters'
        ))->render();

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = 'organization_reports_' . date('Y-m-d') . '.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function exportOrganizationDetailReport(Request $request, $id)
    {
        $format = $request->input('format', 'csv');
        $organization = Organization::findOrFail($id);
        
        ActivityLog::log('export_organization_detail_report', "Exported detailed report for organization: {$organization->name}", 'Organization', $organization->id);
        
        if ($format === 'csv') {
            return $this->exportOrganizationDetailCSV($organization);
        } elseif ($format === 'pdf') {
            return $this->exportOrganizationDetailPDF($organization);
        }
        
        return back()->with('error', 'Export format not supported.');
    }

    private function exportOrganizationDetailCSV($organization)
    {
        $filename = 'organization_detail_' . str_replace(' ', '_', strtolower($organization->name)) . '_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() use ($organization) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Organization Detailed Report: ' . $organization->name]);
            fputcsv($file, ['Generated on: ' . now()->format('F d, Y H:i:s')]);
            fputcsv($file, []);
            
            fputcsv($file, ['Organization Profile']);
            fputcsv($file, ['Name', $organization->name]);
            fputcsv($file, ['Status', ucfirst($organization->status)]);
            fputcsv($file, ['Category', ucfirst($organization->category ?? 'N/A')]);
            fputcsv($file, ['Contact Email', $organization->contact_email ?? 'N/A']);
            fputcsv($file, ['Contact Phone', $organization->contact_phone ?? 'N/A']);
            fputcsv($file, []);
            
            fputcsv($file, ['Event Breakdown']);
            fputcsv($file, ['Event Title', 'Date', 'Registered Alumni', 'Actual Attendance', 'Donations Received', 'Status']);
            
            $events = Event::where('organization_id', $organization->id)
                ->withCount([
                    'participants',
                    'participants as attended_count' => function($q) {
                        $q->where('status', 'attended');
                    }
                ])
                ->with(['sponsorships' => function($q) {
                    $q->where('status', 'confirmed');
                }])
                ->latest('event_date')
                ->get();
            
            foreach ($events as $event) {
                fputcsv($file, [
                    $event->title,
                    \Carbon\Carbon::parse($event->event_date)->format('M d, Y'),
                    $event->participants_count,
                    $event->attended_count,
                    number_format($event->sponsorships->sum('amount'), 2),
                    ucfirst($event->status),
                ]);
            }
            fputcsv($file, []);
            
            fputcsv($file, ['Sponsorship Details']);
            fputcsv($file, ['Sponsor Name', 'Event', 'Type', 'Amount', 'Date']);
            
            $sponsorships = EventSponsorship::whereHas('event', function($q) use ($organization) {
                $q->where('organization_id', $organization->id);
            })
            ->where('status', 'confirmed')
            ->with('event')
            ->latest('donated_at')
            ->get();
            
            foreach ($sponsorships as $sponsorship) {
                fputcsv($file, [
                    $sponsorship->sponsor_name ?: 'Anonymous',
                    $sponsorship->event->title ?? 'N/A',
                    $sponsorship->type === 'qr_code' ? 'QR Code' : 'Cash',
                    number_format($sponsorship->amount, 2),
                    $sponsorship->donated_at ? $sponsorship->donated_at->format('M d, Y') : $sponsorship->created_at->format('M d, Y'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportOrganizationDetailPDF($organization)
    {
        return back()->with('info', 'PDF export functionality requires additional setup. Please use CSV export for now.');
    }

    // Sponsorship Management
    public function sponsorships(Request $request)
    {
        $query = EventSponsorship::with(['event', 'event.organization', 'user', 'reviewer']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by organization
        if ($request->filled('organization_id')) {
            $query->whereHas('event', function($q) use ($request) {
                $q->where('organization_id', $request->organization_id);
            });
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('donated_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('donated_at', '<=', $request->end_date);
        }

        $sponsorships = $query->latest()->paginate(20);

        $stats = [
            'total_amount' => EventSponsorship::where('status', 'confirmed')->sum('amount'),
            'pending_amount' => EventSponsorship::where('status', 'pending')->sum('amount'),
            'total_count' => EventSponsorship::where('status', 'confirmed')->count(),
            'pending_count' => EventSponsorship::where('status', 'pending')->count(),
            'rejected_count' => EventSponsorship::where('status', 'rejected')->count(),
            'qr_amount' => EventSponsorship::where('status', 'confirmed')->where('type', 'qr_code')->sum('amount'),
            'cash_amount' => EventSponsorship::where('status', 'confirmed')->where('type', 'cash')->sum('amount'),
        ];

        $organizations = Organization::orderBy('name')->get();

        return view('admin.sponsorships', compact('sponsorships', 'stats', 'organizations'));
    }

    public function viewSponsorship($id)
    {
        $sponsorship = EventSponsorship::with(['event', 'event.organization', 'user', 'reviewer'])->findOrFail($id);
        return view('admin.sponsorship_detail', compact('sponsorship'));
    }

    // Trash Management - Soft Deleted Records
    
    public function trashedUsers()
    {
        $users = User::onlyTrashed()
            ->with('organization')
            ->latest('deleted_at')
            ->paginate(20);
        
        $stats = [
            'total_trashed' => User::onlyTrashed()->count(),
            'trashed_alumni' => User::onlyTrashed()->where('role', 'alumni')->count(),
            'trashed_subadmins' => User::onlyTrashed()->where('role', 'sub_admin')->count(),
        ];
        
        return view('admin.trash.users', compact('users', 'stats'));
    }

    public function restoreUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $userName = $user->name;
        
        $user->restore();
        
        ActivityLog::log('restore_user', "Restored deleted user: {$userName}", 'User', $user->id);
        
        return back()->with('success', 'User restored successfully.');
    }

    public function forceDeleteUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $userName = $user->name;
        
        // Delete associated files
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }
        
        // Permanently delete
        $user->forceDelete();
        
        ActivityLog::log('force_delete_user', "Permanently deleted user: {$userName}", 'User', $id);
        
        return back()->with('success', 'User permanently deleted.');
    }

    public function trashedOrganizations()
    {
        $organizations = Organization::onlyTrashed()
            ->withCount(['events', 'announcements'])
            ->with('admin')
            ->latest('deleted_at')
            ->paginate(20);
        
        $stats = [
            'total_trashed' => Organization::onlyTrashed()->count(),
            'total_events' => Event::whereHas('organization', function($q) {
                $q->onlyTrashed();
            })->count(),
        ];
        
        return view('admin.trash.organizations', compact('organizations', 'stats'));
    }

    public function restoreOrganization($id)
    {
        $organization = Organization::onlyTrashed()->findOrFail($id);
        $orgName = $organization->name;
        
        $organization->restore();
        
        ActivityLog::log('restore_organization', "Restored deleted organization: {$orgName}", 'Organization', $organization->id);
        
        return back()->with('success', 'Organization restored successfully.');
    }

    public function forceDeleteOrganization($id)
    {
        $organization = Organization::onlyTrashed()->findOrFail($id);
        $orgName = $organization->name;
        
        // Delete associated files
        if ($organization->logo) {
            Storage::disk('public')->delete($organization->logo);
        }
        if ($organization->gcash_qr_code) {
            Storage::disk('public')->delete($organization->gcash_qr_code);
        }
        
        // Soft delete associated records (events, announcements)
        Event::where('organization_id', $id)->delete();
        Announcement::where('organization_id', $id)->delete();
        
        // Permanently delete organization
        $organization->forceDelete();
        
        ActivityLog::log('force_delete_organization', "Permanently deleted organization: {$orgName}", 'Organization', $id);
        
        return back()->with('success', 'Organization permanently deleted.');
    }

    public function trashedEvents()
    {
        $events = Event::onlyTrashed()
            ->with(['organization', 'creator'])
            ->withCount(['participants', 'sponsorships'])
            ->latest('deleted_at')
            ->paginate(20);
        
        $stats = [
            'total_trashed' => Event::onlyTrashed()->count(),
            'total_participants' => EventParticipant::whereHas('event', function($q) {
                $q->onlyTrashed();
            })->count(),
            'total_sponsorships' => EventSponsorship::whereHas('event', function($q) {
                $q->onlyTrashed();
            })->sum('amount'),
        ];
        
        return view('admin.trash.events', compact('events', 'stats'));
    }

    public function restoreEvent($id)
    {
        $event = Event::onlyTrashed()->findOrFail($id);
        $eventTitle = $event->title;
        
        $event->restore();
        
        ActivityLog::log('restore_event', "Restored deleted event: {$eventTitle}", 'Event', $event->id);
        
        return back()->with('success', 'Event restored successfully.');
    }

    public function forceDeleteEvent($id)
    {
        $event = Event::onlyTrashed()->findOrFail($id);
        $eventTitle = $event->title;
        
        // Delete associated files
        if ($event->gcash_qr_code) {
            Storage::disk('public')->delete($event->gcash_qr_code);
        }
        
        // Soft delete associated records
        EventParticipant::where('event_id', $id)->delete();
        
        // Handle sponsorships - delete proof files
        $sponsorships = EventSponsorship::where('event_id', $id)->get();
        foreach ($sponsorships as $sponsorship) {
            if ($sponsorship->proof_of_payment) {
                Storage::disk('public')->delete($sponsorship->proof_of_payment);
            }
        }
        EventSponsorship::where('event_id', $id)->delete();
        
        // Permanently delete event
        $event->forceDelete();
        
        ActivityLog::log('force_delete_event', "Permanently deleted event: {$eventTitle}", 'Event', $id);
        
        return back()->with('success', 'Event permanently deleted.');
    }
}
