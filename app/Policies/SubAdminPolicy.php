<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Organization;
use App\Models\Event;
use App\Models\Announcement;

class SubAdminPolicy
{
    /**
     * Determine if the user can manage the organization.
     */
    public function manageOrganization(User $user, Organization $organization): bool
    {
        return $user->isSubAdmin() && $user->organization_id === $organization->id;
    }

    /**
     * Determine if the user can view organization members.
     */
    public function viewMembers(User $user, User $member): bool
    {
        if (!($user->isSubAdmin() && $member->isAlumni())) {
            return false;
        }

        return $member->eventParticipations()
            ->whereHas('event', function($q) use ($user) {
                $q->where('organization_id', $user->organization_id);
            })
            ->exists();
    }

    /**
     * Determine if the user can manage events.
     */
    public function manageEvent(User $user, Event $event): bool
    {
        return $user->isSubAdmin() && $user->organization_id === $event->organization_id;
    }

    /**
     * Determine if the user can edit a pending university event.
     */
    public function editUniversityEvent(User $user, Event $event): bool
    {
        return $user->isSubAdmin() && 
               $user->organization_id === $event->organization_id &&
               $event->type === 'university' &&
               $event->status === 'pending';
    }

    /**
     * Determine if the user can manage announcements.
     */
    public function manageAnnouncement(User $user, Announcement $announcement): bool
    {
        return $user->isSubAdmin() && $user->organization_id === $announcement->organization_id;
    }

    /**
     * Prevent Sub-Admin from accessing other organizations' data.
     */
    public function accessOrganizationData(User $user, $organizationId): bool
    {
        return $user->isSubAdmin() && $user->organization_id === $organizationId;
    }

    /**
     * Prevent Sub-Admin from managing other Sub-Admins.
     */
    public function manageSubAdmins(User $user): bool
    {
        return false; // Sub-Admins cannot manage other Sub-Admins
    }

    /**
     * Prevent Sub-Admin from accessing admin-level features.
     */
    public function accessAdminFeatures(User $user): bool
    {
        return false; // Sub-Admins cannot access admin-only features
    }

    /**
     * Prevent Sub-Admin from modifying user credentials.
     */
    public function modifyUserCredentials(User $user, User $targetUser): bool
    {
        return false; // Sub-Admins cannot modify passwords or roles of other users
    }
}
