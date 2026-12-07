<?php

namespace App\Services;

use App\Models\Car;

class CarHealthScore
{
    public const STALE_MILEAGE_DAYS = 60;

    public function __construct(protected MaintenanceStatuses $maintenanceStatuses) {}

    /**
     * Health score from 0-100 with the penalties that produced it.
     *
     * @return array{score: int, label: string, factors: array<int, array{key: string, penalty: int}>}
     */
    public function for(Car $car): array
    {
        $factors = [];

        match ($car->oil_status) {
            null => $factors[] = ['key' => 'no_oil_change_logged', 'penalty' => 15],
            'overdue' => $factors[] = ['key' => 'oil_overdue', 'penalty' => 25],
            'due_soon' => $factors[] = ['key' => 'oil_due_soon', 'penalty' => 10],
            default => null,
        };

        foreach ($this->maintenanceStatuses->for($car) as $key => $entry) {
            $penalty = match ($entry['status']) {
                'overdue' => 10,
                'due_soon' => 4,
                default => 0,
            };

            if ($penalty > 0) {
                $factors[] = ['key' => "{$key}_{$entry['status']}", 'penalty' => $penalty];
            }
        }

        if ($car->mileage_updated_at === null || $car->mileage_updated_at->lt(now()->subDays(self::STALE_MILEAGE_DAYS))) {
            $factors[] = ['key' => 'stale_mileage', 'penalty' => 10];
        }

        $score = max(0, 100 - array_sum(array_column($factors, 'penalty')));

        return [
            'score' => $score,
            'label' => match (true) {
                $score >= 80 => 'good',
                $score >= 50 => 'fair',
                default => 'poor',
            },
            'factors' => $factors,
        ];
    }
}
