<?php

namespace Tests\Feature;

use App\Enums\MaintenanceType;
use App\Models\Car;
use App\Models\MaintenanceRecord;
use App\Models\OilChange;
use App\Services\CarHealthScore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarHealthScoreTest extends TestCase
{
    use RefreshDatabase;

    private function healthyCar(): Car
    {
        $car = Car::factory()->create(['current_mileage' => 1000, 'mileage_updated_at' => now()]);
        OilChange::factory()->for($car)->create([
            'last_changed_at' => now()->subMonth(),
            'last_changed_mileage' => 500,
            'next_due_date' => now()->addMonths(5),
            'next_due_mileage' => 6000,
        ]);

        return $car;
    }

    public function test_well_maintained_car_scores_100(): void
    {
        $result = app(CarHealthScore::class)->for($this->healthyCar());

        $this->assertSame(100, $result['score']);
        $this->assertSame('good', $result['label']);
        $this->assertSame([], $result['factors']);
    }

    public function test_new_car_without_logs_is_penalised(): void
    {
        $car = Car::factory()->create(['mileage_updated_at' => null]);

        $result = app(CarHealthScore::class)->for($car);

        $this->assertSame(75, $result['score']);
        $this->assertEqualsCanonicalizing(
            ['no_oil_change_logged', 'stale_mileage'],
            array_column($result['factors'], 'key'),
        );
    }

    public function test_overdue_items_reduce_the_score_and_it_never_goes_below_zero(): void
    {
        $car = $this->healthyCar();
        $car->oilChanges()->update(['next_due_date' => now()->subDay()]);
        foreach (MaintenanceType::cases() as $type) {
            MaintenanceRecord::factory()->for($car)->create([
                'type' => $type,
                'next_due_date' => now()->subDay(),
                'next_due_mileage' => null,
            ]);
        }

        $result = app(CarHealthScore::class)->for($car->fresh());

        $this->assertSame(5, $result['score']);
        $this->assertSame('poor', $result['label']);

        $extra = Car::factory()->create(['current_mileage' => 999999, 'mileage_updated_at' => null]);
        OilChange::factory()->for($extra)->create(['next_due_date' => now()->subYear(), 'next_due_mileage' => 1]);
        foreach (MaintenanceType::cases() as $type) {
            MaintenanceRecord::factory()->for($extra)->create(['type' => $type, 'next_due_date' => now()->subDay(), 'next_due_mileage' => 1]);
        }

        $this->assertSame(0, app(CarHealthScore::class)->for($extra->fresh())['score']);
    }

    public function test_due_soon_items_apply_smaller_penalties_and_stale_mileage_counts(): void
    {
        $car = $this->healthyCar();
        $car->update(['mileage_updated_at' => now()->subDays(90)]);
        MaintenanceRecord::factory()->for($car)->create([
            'type' => MaintenanceType::Inspection,
            'next_due_date' => now()->addDays(3),
            'next_due_mileage' => null,
        ]);

        $result = app(CarHealthScore::class)->for($car->fresh());

        $this->assertSame(86, $result['score']);
        $this->assertSame('good', $result['label']);
    }
}
