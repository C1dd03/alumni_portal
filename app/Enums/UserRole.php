<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case SUB_ADMIN = 'sub_admin';
    case ALUMNI = 'alumni';

    /**
     * Get all role values as array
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
            self::ADMIN => 'Administrator',
            self::SUB_ADMIN => 'Sub-Administrator',
            self::ALUMNI => 'Alumni',
        };
    }

    /**
     * Get badge color class for UI
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::ADMIN => 'badge-danger',
            self::SUB_ADMIN => 'badge-primary',
            self::ALUMNI => 'badge-info',
        };
    }
}
