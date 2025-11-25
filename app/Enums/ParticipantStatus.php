<?php

namespace App\Enums;

enum ParticipantStatus: string
{
    case REGISTERED = 'registered';
    case ATTENDED = 'attended';
    case ABSENT = 'absent';
    case LATE = 'late';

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
            self::REGISTERED => 'Registered',
            self::ATTENDED => 'Attended',
            self::ABSENT => 'Absent',
            self::LATE => 'Late',
        };
    }

    /**
     * Get badge color class for UI
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::REGISTERED => 'badge-info',
            self::ATTENDED => 'badge-success',
            self::ABSENT => 'badge-danger',
            self::LATE => 'badge-warning',
        };
    }
}
