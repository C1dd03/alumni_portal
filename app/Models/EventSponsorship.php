<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventSponsorship extends Model
{
    use SoftDeletes;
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
        'proof_of_payment',
        'review_notes',
        'reviewed_by',
        'reviewed_at',
        'donated_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'donated_at' => 'datetime',
        'reviewed_at' => 'datetime',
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

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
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

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    public function hasProofOfPayment()
    {
        return !empty($this->proof_of_payment);
    }
}
