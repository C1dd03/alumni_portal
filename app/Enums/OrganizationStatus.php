<?php

namespace App\Enums;

enum OrganizationStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case SUSPENDED = 'suspended';
    case REJECTED = 'rejected';
    case INACTIVE = 'inactive';

    /**
     * Get all status values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get human-readable label
     */
    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pending Approval',
            self::ACTIVE => 'Active',
            self::SUSPENDED => 'Suspended',
            self::REJECTED => 'Rejected',
            self::INACTIVE => 'Inactive',
        };
    }

    /**
     * Get badge color class for UI
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::PENDING => 'badge-warning',
            self::ACTIVE => 'badge-success',
            self::SUSPENDED => 'badge-danger',
            self::REJECTED => 'badge-dark',
            self::INACTIVE => 'badge-secondary',
        };
    }

    /**
     * Check if organization can be activated
     */
    public function canBeActivated(): bool
    {
        return in_array($this, [self::PENDING, self::SUSPENDED, self::INACTIVE]);
    }
}
