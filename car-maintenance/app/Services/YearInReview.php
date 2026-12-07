<?php

namespace App\Services;

use App\Models\FuelLog;
use App\Models\MaintenanceRecord;
use App\Models\OilChange;
use App\Models\TripParticipant;
use App\Models\User;

class YearInReview
{
    public function __construct(private CostAnalytics $costAnalytics) {}

    /**
     * Aggregate a user's maintenance, cost, and trip highlights for a year.
     *
     * @return array{year: int, name: string, cars: int, distance_km: int, maintenance_total: float, fuel_total: float, total_spent: float, oil_changes: int, maintenance_records: int, fuel_logs: int, trips_joined: int, trips_completed: int, badges_earned: int}
     */
    public function for(User $user, int $year): array
    {
        $cars = $user->cars()->get();

        $distance = 0;
        $maintenanceTotal = 0.0;
        $fuelTotal = 0.0;
        foreach ($cars as $car) {
            $summary = $this->costAnalytics->forYear($car, $year);
            $distance += $summary['distance_km'];
            $maintenanceTotal += $summary['maintenance_total'];
            $fuelTotal += $summary['fuel_total'];
        }

        $carIds = $cars->pluck('id');
        $withinYear = fn ($query, string $column) => $query->whereIn('car_id', $carIds)
            ->whereBetween($column, ["{$year}-01-01", "{$year}-12-31"]);

        $participations = TripParticipant::where('user_id', $user->id)
            ->whereYear('created_at', $year);

        return [
            'year' => $year,
            'name' => $user->name,
            'cars' => $cars->count(),
            'distance_km' => $distance,
            'maintenance_total' => round($maintenanceTotal, 2),
            'fuel_total' => round($fuelTotal, 2),
            'total_spent' => round($maintenanceTotal + $fuelTotal, 2),
            'oil_changes' => $withinYear(OilChange::query(), 'last_changed_at')->count(),
            'maintenance_records' => $withinYear(MaintenanceRecord::query(), 'performed_at')->count(),
            'fuel_logs' => $withinYear(FuelLog::query(), 'filled_at')->count(),
            'trips_joined' => (clone $participations)->count(),
            'trips_completed' => (clone $participations)->whereNotNull('completed_at')->count(),
            'badges_earned' => $user->userBadges()->whereYear('awarded_at', $year)->count(),
        ];
    }
}
