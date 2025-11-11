<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'posted_by',
        'role_visibility',
        'is_pinned',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
    ];

    public function poster()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function scopeForRole($query, $role)
    {
        return $query->where(function($q) use ($role) {
            $q->where('role_visibility', 'all')
              ->orWhere('role_visibility', $role);
        });
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }

    public function isVisibleTo($role)
    {
        return $this->role_visibility === 'all' || $this->role_visibility === $role;
    }
}

