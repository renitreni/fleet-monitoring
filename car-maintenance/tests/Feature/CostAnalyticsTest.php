<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\FuelLog;
use App\Models\MaintenanceRecord;
use App\Services\CostAnalytics;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CostAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_year_summary_totals_cost_per_km_and_monthly_breakdown(): void
    {
        $car = Car::factory()->create();
        MaintenanceRecord::factory()->for($car)->create(['performed_at' => '2026-02-10', 'mileage' => 10000, 'cost' => 100]);
        FuelLog::factory()->for($car)->create(['filled_at' => '2026-02-20', 'mileage' => 10500, 'cost' => 50.5]);
        FuelLog::factory()->for($car)->create(['filled_at' => '2026-05-01', 'mileage' => 11000, 'cost' => 49.5]);
        FuelLog::factory()->for($car)->create(['filled_at' => '2025-05-01', 'mileage' => 1, 'cost' => 999]);

        $summary = app(CostAnalytics::class)->forYear($car, 2026);

        $this->assertSame(100.0, $summary['maintenance_total']);
        $this->assertSame(100.0, $summary['fuel_total']);
        $this->assertSame(200.0, $summary['total']);
        $this->assertSame(1000, $summary['distance_km']);
        $this->assertSame(0.2, $summary['cost_per_km']);
        $this->assertCount(12, $summary['monthly']);
        $this->assertSame(150.5, $summary['monthly'][1]['total']);
        $this->assertSame(49.5, $summary['monthly'][4]['fuel']);
        $this->assertSame(0.0, $summary['monthly'][0]['total']);
    }

    public function test_cost_per_km_is_null_without_distance_data(): void
    {
        $car = Car::factory()->create();
        FuelLog::factory()->for($car)->create(['filled_at' => '2026-03-01', 'mileage' => 500, 'cost' => 40]);

        $summary = app(CostAnalytics::class)->forYear($car, 2026);

        $this->assertNull($summary['cost_per_km']);
        $this->assertSame(0, $summary['distance_km']);
    }

    public function test_yearly_totals_are_sorted_and_scoped_to_the_car(): void
    {
        $car = Car::factory()->create();
        MaintenanceRecord::factory()->for($car)->create(['performed_at' => '2026-02-10', 'cost' => 100]);
        FuelLog::factory()->for($car)->create(['filled_at' => '2025-02-10', 'cost' => 30]);
        FuelLog::factory()->create(['filled_at' => '2025-02-10', 'cost' => 500]);

        $this->assertSame([
            ['year' => 2025, 'maintenance' => 0.0, 'fuel' => 30.0, 'total' => 30.0],
            ['year' => 2026, 'maintenance' => 100.0, 'fuel' => 0.0, 'total' => 100.0],
        ], app(CostAnalytics::class)->yearly($car));
    }
}
