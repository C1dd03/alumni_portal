<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'venue',
        'event_date',
        'event_end_date',
        'event_time',
        'type',
        'status',
        'rejection_reason',
        'organization_id',
        'created_by',
        'target_audience',
        'max_participants',
        'gcash_qr_code',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'event_end_date' => 'datetime',
    ];

    // Relationships
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participants()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function attendees()
    {
        return $this->belongsToMany(User::class, 'event_participants')
            ->withPivot('status', 'registered_at', 'attended_at')
            ->withTimestamps();
    }

    public function sponsorships()
    {
        return $this->hasMany(EventSponsorship::class);
    }

    // Helper methods
    public function isUniversityEvent()
    {
        return $this->type === 'university';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }
}
