<?php

namespace App\Services;

use App\Models\Car;
use Illuminate\Support\Collection;

class CostAnalytics
{
    /**
     * Spend summary for a car within a calendar year.
     *
     * @return array{year: int, maintenance_total: float, fuel_total: float, total: float, distance_km: int, cost_per_km: float|null, monthly: array<int, array{month: int, maintenance: float, fuel: float, total: float}>}
     */
    public function forYear(Car $car, int $year): array
    {
        $start = "{$year}-01-01";
        $end = "{$year}-12-31";

        $maintenance = $car->maintenanceRecords()->whereBetween('performed_at', [$start, $end])->get();
        $fuel = $car->fuelLogs()->whereBetween('filled_at', [$start, $end])->get();

        $monthly = [];
        for ($month = 1; $month <= 12; $month++) {
            $maintenanceCost = $this->sum($maintenance->filter(fn ($r) => $r->performed_at->month === $month));
            $fuelCost = $this->sum($fuel->filter(fn ($l) => $l->filled_at->month === $month));
            $monthly[] = [
                'month' => $month,
                'maintenance' => $maintenanceCost,
                'fuel' => $fuelCost,
                'total' => round($maintenanceCost + $fuelCost, 2),
            ];
        }

        $maintenanceTotal = $this->sum($maintenance);
        $fuelTotal = $this->sum($fuel);
        $total = round($maintenanceTotal + $fuelTotal, 2);

        $odometer = $maintenance->pluck('mileage')->merge($fuel->pluck('mileage'))->filter(fn ($m) => $m !== null);
        $distance = $odometer->count() >= 2 ? (int) ($odometer->max() - $odometer->min()) : 0;

        return [
            'year' => $year,
            'maintenance_total' => $maintenanceTotal,
            'fuel_total' => $fuelTotal,
            'total' => $total,
            'distance_km' => $distance,
            'cost_per_km' => $distance > 0 ? round($total / $distance, 4) : null,
            'monthly' => $monthly,
        ];
    }

    /**
     * Total spend per year, ascending.
     *
     * @return array<int, array{year: int, maintenance: float, fuel: float, total: float}>
     */
    public function yearly(Car $car): array
    {
        $maintenance = $car->maintenanceRecords()->get()->groupBy(fn ($r) => $r->performed_at->year);
        $fuel = $car->fuelLogs()->get()->groupBy(fn ($l) => $l->filled_at->year);

        return $maintenance->keys()->merge($fuel->keys())->unique()->sort()->values()
            ->map(function (int $year) use ($maintenance, $fuel): array {
                $m = $this->sum($maintenance->get($year, collect()));
                $f = $this->sum($fuel->get($year, collect()));

                return ['year' => $year, 'maintenance' => $m, 'fuel' => $f, 'total' => round($m + $f, 2)];
            })
            ->all();
    }

    private function sum(Collection $items): float
    {
        return round((float) $items->sum(fn ($item) => (float) $item->cost), 2);
    }
}
