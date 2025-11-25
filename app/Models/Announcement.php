<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Announcement extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'content',
        'type',
        'status',
        'organization_id',
        'created_by',
        'send_notification',
        'published_at',
        'target_audience',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'send_notification' => 'boolean',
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

    // Helper methods
    public function isGlobal()
    {
        return $this->type === 'global';
    }

    public function isActive()
    {
        return $this->status === 'active';
    }
}
