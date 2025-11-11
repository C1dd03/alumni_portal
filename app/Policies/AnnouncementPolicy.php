<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Announcement;

class AnnouncementPolicy
{
    public function create(User $user)
    {
        return in_array($user->role, ['admin', 'sub_admin']);
    }

    public function update(User $user, Announcement $announcement)
    {
        // Admin can update any, sub-admin can only update their own
        if ($user->role === 'admin') {
            return true;
        }
        
        return $user->role === 'sub_admin' && $announcement->posted_by === $user->id;
    }

    public function delete(User $user, Announcement $announcement)
    {
        // Admin can delete any, sub-admin can only delete their own
        if ($user->role === 'admin') {
            return true;
        }
        
        return $user->role === 'sub_admin' && $announcement->posted_by === $user->id;
    }
}

