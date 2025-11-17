<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AdminPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can access admin features
     */
    public function accessAdmin(User $user)
    {
        return $user->role === 'admin' && $user->status === 'active';
    }

    /**
     * Determine if the user can approve users
     */
    public function approveUser(User $user, User $targetUser)
    {
        // Admin can only approve pending users
        return $user->isAdmin() && $targetUser->status === 'pending';
    }

    /**
     * Determine if the user can edit alumni profiles
     * Admin limitation: Cannot edit alumni profiles without verification
     */
    public function editAlumniProfile(User $user, User $alumni)
    {
        // Admin can only edit verified (active) alumni profiles
        return $user->isAdmin() && $alumni->status === 'active';
    }

    /**
     * Determine if the user can change user roles
     */
    public function changeUserRole(User $user, User $targetUser)
    {
        // Admin limitation: Cannot change role of pending users without approval
        if ($targetUser->status === 'pending') {
            return false;
        }
        return $user->isAdmin();
    }

    /**
     * Determine if the user can approve organizations
     */
    public function approveOrganization(User $user, $organization)
    {
        // Admin can only approve pending organizations
        return $user->isAdmin() && $organization->status === 'pending';
    }

    /**
     * Determine if the user can approve events
     */
    public function approveEvent(User $user, $event)
    {
        // Admin limitation: Cannot bypass event approval workflow
        // Can only approve pending events
        return $user->isAdmin() && $event->status === 'pending';
    }

    /**
     * Determine if the user can create university-wide events
     */
    public function createUniversityEvent(User $user)
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can delete events
     */
    public function deleteEvent(User $user, $event)
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can manage sub-admins
     */
    public function manageSubAdmins(User $user)
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can create sub-admins
     */
    public function createSubAdmin(User $user, $organization)
    {
        // Can only assign sub-admin to active organizations
        return $user->isAdmin() && $organization->status === 'active';
    }

    /**
     * Determine if the user can view activity logs
     */
    public function viewActivityLogs(User $user)
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can view user activity details
     */
    public function viewUserActivity(User $user)
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can perform system backups
     */
    public function performBackup(User $user)
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can access system settings
     */
    public function accessSettings(User $user)
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can export reports
     */
    public function exportReports(User $user)
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can publish system-wide announcements
     */
    public function publishSystemAnnouncement(User $user)
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can send targeted announcements
     */
    public function sendTargetedAnnouncement(User $user)
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can reset passwords for other users
     */
    public function resetUserPassword(User $user, User $targetUser)
    {
        return $user->isAdmin() && $user->id !== $targetUser->id;
    }

    /**
     * Determine if the user can deactivate users
     */
    public function deactivateUser(User $user, User $targetUser)
    {
        // Admin cannot deactivate themselves
        return $user->isAdmin() && $user->id !== $targetUser->id;
    }

    /**
     * Determine if the user can delete users
     */
    public function deleteUser(User $user, User $targetUser)
    {
        // Admin cannot delete themselves
        return $user->isAdmin() && $user->id !== $targetUser->id;
    }

    /**
     * Determine if the user can monitor organization activity
     */
    public function monitorOrganizationActivity(User $user)
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can view event participants
     */
    public function viewEventParticipants(User $user)
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can generate analytics reports
     */
    public function generateAnalytics(User $user)
    {
        return $user->isAdmin();
    }
}
