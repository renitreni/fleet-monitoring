<?php

namespace Tests\Feature;

use App\Enums\MaintenanceType;
use App\Models\Car;
use App\Models\MaintenanceRecord;
use App\Models\User;
use App\Notifications\MaintenanceDueNotification;
use App\Services\MaintenanceStatuses;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class MaintenanceTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_compute_next_due_uses_type_defaults(): void
    {
        $record = new MaintenanceRecord([
            'type' => MaintenanceType::Tires,
            'performed_at' => '2026-01-15',
            'mileage' => 10000,
        ]);
        $record->computeNextDue();

        $this->assertSame('2029-01-15', $record->next_due_date->toDateString());
        $this->assertSame(60000, $record->next_due_mileage);
    }

    public function test_compute_next_due_prefers_custom_intervals_and_skips_mileage_for_date_only_types(): void
    {
        $custom = new MaintenanceRecord([
            'type' => MaintenanceType::Brakes,
            'performed_at' => '2026-01-15',
            'mileage' => 20000,
            'interval_months' => 6,
            'interval_mileage' => 1000,
        ]);
        $custom->computeNextDue();
        $this->assertSame('2026-07-15', $custom->next_due_date->toDateString());
        $this->assertSame(21000, $custom->next_due_mileage);

        $insurance = new MaintenanceRecord([
            'type' => MaintenanceType::Insurance,
            'performed_at' => '2026-01-15',
            'mileage' => 20000,
        ]);
        $insurance->computeNextDue();
        $this->assertSame('2027-01-15', $insurance->next_due_date->toDateString());
        $this->assertNull($insurance->next_due_mileage);
    }

    public function test_status_is_ok_due_soon_or_overdue(): void
    {
        $car = Car::factory()->create(['current_mileage' => 1000]);
        $statuses = app(MaintenanceStatuses::class);

        $ok = new MaintenanceRecord(['next_due_date' => now()->addMonths(3), 'next_due_mileage' => 50000]);
        $soon = new MaintenanceRecord(['next_due_date' => now()->addDays(5), 'next_due_mileage' => null]);
        $overdueDate = new MaintenanceRecord(['next_due_date' => now()->subDays(2), 'next_due_mileage' => null]);
        $overdueMileage = new MaintenanceRecord(['next_due_date' => now()->addYear(), 'next_due_mileage' => 900]);

        $this->assertSame('ok', $statuses->statusOf($car, $ok));
        $this->assertSame('due_soon', $statuses->statusOf($car, $soon));
        $this->assertSame('overdue', $statuses->statusOf($car, $overdueDate));
        $this->assertSame('overdue', $statuses->statusOf($car, $overdueMileage));
    }

    public function test_statuses_use_only_the_latest_record_per_type(): void
    {
        $car = Car::factory()->create(['current_mileage' => 1000]);
        MaintenanceRecord::factory()->for($car)->create([
            'type' => MaintenanceType::Battery,
            'performed_at' => now()->subYears(5),
            'next_due_date' => now()->subYear(),
            'next_due_mileage' => null,
        ]);
        MaintenanceRecord::factory()->for($car)->create([
            'type' => MaintenanceType::Battery,
            'performed_at' => now()->subDay(),
            'next_due_date' => now()->addYears(4),
            'next_due_mileage' => null,
        ]);

        $statuses = app(MaintenanceStatuses::class)->for($car);

        $this->assertSame(['battery'], array_keys($statuses));
        $this->assertSame('ok', $statuses['battery']['status']);
    }

    public function test_check_command_notifies_for_due_items_once_per_day(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create(['current_mileage' => 1000]);
        MaintenanceRecord::factory()->for($car)->create([
            'type' => MaintenanceType::Insurance,
            'next_due_date' => now()->subDay(),
            'next_due_mileage' => null,
        ]);
        MaintenanceRecord::factory()->for($car)->create([
            'type' => MaintenanceType::Filters,
            'next_due_date' => now()->addYear(),
            'next_due_mileage' => null,
        ]);

        $this->artisan('maintenance:check')->expectsOutput('1 maintenance notification(s) sent.')->assertSuccessful();
        $this->artisan('maintenance:check')->expectsOutput('0 maintenance notification(s) sent.')->assertSuccessful();

        Notification::assertSentToTimes($user, MaintenanceDueNotification::class, 1);
        Notification::assertSentTo($user, MaintenanceDueNotification::class, fn ($n) => $n->status === 'overdue'
            && $n->record->type === MaintenanceType::Insurance);
    }

    public function test_owner_can_record_and_delete_maintenance(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();

        $this->actingAs($user)->post(route('cars.maintenance-records.store', $car), [
            'type' => 'tires',
            'performed_at' => now()->subDay()->toDateString(),
            'mileage' => 5000,
            'cost' => 320.50,
        ])->assertRedirect(route('cars.show', $car));

        $record = $car->maintenanceRecords()->firstOrFail();
        $this->assertSame(55000, $record->next_due_mileage);
        $this->assertNotNull($record->next_due_date);

        $this->actingAs($user)->delete(route('cars.maintenance-records.destroy', [$car, $record]))
            ->assertRedirect(route('cars.show', $car));
        $this->assertModelMissing($record);
    }

    public function test_maintenance_validation_and_authorization(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();

        $this->actingAs($user)->post(route('cars.maintenance-records.store', $car), [
            'type' => 'wings',
            'performed_at' => now()->addDay()->toDateString(),
        ])->assertSessionHasErrors(['type', 'performed_at']);

        $this->actingAs(User::factory()->create())->post(route('cars.maintenance-records.store', $car), [
            'type' => 'tires',
            'performed_at' => now()->toDateString(),
        ])->assertForbidden();
    }
}
