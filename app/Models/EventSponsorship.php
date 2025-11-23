<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSponsorship extends Model
{
    protected $fillable = [
        'event_id',
        'user_id',
        'sponsor_name',
        'sponsor_email',
        'sponsor_phone',
        'amount',
        'type',
        'status',
        'notes',
        'reference_number',
        'donated_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'donated_at' => 'datetime',
    ];

    // Relationships
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function isQRDonation()
    {
        return $this->type === 'qr_code';
    }

    public function isConfirmed()
    {
        return $this->status === 'confirmed';
    }
}
