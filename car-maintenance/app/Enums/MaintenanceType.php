<?php

namespace App\Enums;

enum MaintenanceType: string
{
    case Tires = 'tires';
    case Brakes = 'brakes';
    case Battery = 'battery';
    case Registration = 'registration';
    case Insurance = 'insurance';
    case Inspection = 'inspection';
    case Filters = 'filters';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function defaultIntervalMonths(): int
    {
        return match ($this) {
            self::Tires => 36,
            self::Brakes => 24,
            self::Battery => 48,
            self::Registration, self::Insurance, self::Inspection => 12,
            self::Filters => 12,
        };
    }

    /**
     * Mileage interval, or null for purely date-based items.
     */
    public function defaultIntervalMileage(): ?int
    {
        return match ($this) {
            self::Tires => 50000,
            self::Brakes => 40000,
            self::Filters => 15000,
            default => null,
        };
    }
}
