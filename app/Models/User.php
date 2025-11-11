<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Fillable fields must match your migration
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'password',
        'role',
        'is_approved',
        'organization_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Alumni profile relationship
    public function alumniProfile()
    {
        return $this->hasOne(AlumniProfile::class);
    }

    // Organization relationship
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function getFullNameAttribute()
    {
        $middleName = $this->middle_name ? " {$this->middle_name} " : ' ';
        return "{$this->first_name}{$middleName}{$this->last_name}";
    }

    public function eventRegistrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function registeredEvents()
    {
        return $this->belongsToMany(Event::class, 'event_registrations')
                    ->withPivot('status', 'registered_at')
                    ->withTimestamps();
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class, 'posted_by');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
