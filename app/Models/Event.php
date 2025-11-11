<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'venue',
        'capacity',
        'organizer_name',
        'organizer_contact',
        'organization_id',
        'created_by',
        'status',
        'banner_image',
        'rejection_reason',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now());
    }

    public function isUpcoming()
    {
        return $this->start_date > now();
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function registeredUsers()
    {
        return $this->belongsToMany(User::class, 'event_registrations')
                    ->withPivot('status', 'registered_at')
                    ->withTimestamps();
    }

    public function getRegisteredCountAttribute()
    {
        // Use withCount if available, otherwise count manually
        if (isset($this->attributes['registrations_count'])) {
            return $this->attributes['registrations_count'];
        }
        return $this->registrations()->where('status', 'registered')->count();
    }

    public function isFull()
    {
        if (!$this->capacity) {
            return false;
        }
        return $this->registered_count >= $this->capacity;
    }
}