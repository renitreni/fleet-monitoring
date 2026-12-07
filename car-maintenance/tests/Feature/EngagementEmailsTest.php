<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\NotificationLog;
use App\Models\OilChange;
use App\Models\User;
use App\Notifications\EngagementNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EngagementEmailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_a_single_welcome_email(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'country' => 'US',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect('/dashboard');

        $user = User::where('email', 'test@example.com')->firstOrFail();

        Notification::assertSentToTimes($user, EngagementNotification::class, 1);
        Notification::assertSentTo($user, EngagementNotification::class, fn ($n) => $n->type === EngagementNotification::WELCOME);
        $this->assertDatabaseHas('notification_logs', ['notifiable_id' => $user->id, 'notification_type' => 'welcome']);
    }

    public function test_setup_reminder_targets_users_two_to_seven_days_old_without_a_logged_oil_change(): void
    {
        Notification::fake();

        $noCar = User::factory()->create(['created_at' => now()->subDays(3)]);
        $carNoOil = User::factory()->create(['created_at' => now()->subDays(3)]);
        Car::factory()->for($carNoOil)->create();
        $done = User::factory()->create(['created_at' => now()->subDays(3)]);
        OilChange::factory()->for(Car::factory()->for($done))->create();
        $tooNew = User::factory()->create(['created_at' => now()->subDay()]);
        $tooOld = User::factory()->create(['created_at' => now()->subDays(10)]);

        $this->artisan('engagement:send')->assertSuccessful();

        Notification::assertSentTo($noCar, EngagementNotification::class, fn ($n) => $n->type === EngagementNotification::SETUP_REMINDER);
        Notification::assertSentTo($carNoOil, EngagementNotification::class, fn ($n) => $n->type === EngagementNotification::SETUP_REMINDER);
        Notification::assertNotSentTo($done, EngagementNotification::class);
        Notification::assertNotSentTo($tooNew, EngagementNotification::class);
        Notification::assertNotSentTo($tooOld, EngagementNotification::class);
    }

    public function test_inactivity_nudge_is_sent_once_for_users_inactive_over_30_days(): void
    {
        Notification::fake();

        $inactive = User::factory()->create(['created_at' => now()->subYear(), 'last_active_at' => now()->subDays(31)]);
        $active = User::factory()->create(['created_at' => now()->subYear(), 'last_active_at' => now()->subDays(5)]);
        $untracked = User::factory()->create(['created_at' => now()->subYear(), 'last_active_at' => null]);

        $this->artisan('engagement:send')->assertSuccessful();
        $this->artisan('engagement:send')->assertSuccessful();

        Notification::assertSentToTimes($inactive, EngagementNotification::class, 1);
        Notification::assertNotSentTo($active, EngagementNotification::class);
        Notification::assertNotSentTo($untracked, EngagementNotification::class);
    }

    public function test_mileage_nudge_targets_stale_cars_and_respects_the_cooldown(): void
    {
        Notification::fake();

        $user = User::factory()->create(['created_at' => now()->subYear(), 'last_active_at' => now()]);
        $stale = Car::factory()->for($user)->create(['created_at' => now()->subMonths(3), 'mileage_updated_at' => now()->subDays(31)]);
        $fresh = Car::factory()->for($user)->create(['created_at' => now()->subMonths(3), 'mileage_updated_at' => now()->subDays(5)]);
        OilChange::factory()->for($stale)->create();
        OilChange::factory()->for($fresh)->create();

        $this->artisan('engagement:send')->assertSuccessful();
        $this->artisan('engagement:send')->assertSuccessful();

        Notification::assertSentToTimes($user, EngagementNotification::class, 1);
        Notification::assertSentTo($user, EngagementNotification::class, fn ($n) => $n->type === EngagementNotification::MILEAGE_UPDATE_NUDGE && $n->car->is($stale));

        NotificationLog::query()->update(['sent_at' => now()->subDays(31)]);
        $this->artisan('engagement:send')->assertSuccessful();

        Notification::assertSentToTimes($user, EngagementNotification::class, 2);
    }

    public function test_cars_without_an_oil_change_get_a_reminder_after_a_week(): void
    {
        Notification::fake();

        $user = User::factory()->create(['created_at' => now()->subYear(), 'last_active_at' => now()]);
        $old = Car::factory()->for($user)->create(['created_at' => now()->subDays(8), 'mileage_updated_at' => now()]);
        Car::factory()->for($user)->create(['created_at' => now()->subDays(2), 'mileage_updated_at' => now()]);

        $this->artisan('engagement:send')->assertSuccessful();

        Notification::assertSentToTimes($user, EngagementNotification::class, 1);
        Notification::assertSentTo($user, EngagementNotification::class, fn ($n) => $n->type === EngagementNotification::NO_OIL_CHANGE_REMINDER && $n->car->is($old));
    }

    public function test_authenticated_requests_record_activity_at_most_daily(): void
    {
        $user = User::factory()->create(['last_active_at' => null]);

        $this->actingAs($user)->get('/dashboard');
        $first = $user->fresh()->last_active_at;
        $this->assertNotNull($first);

        $this->travel(2)->hours();
        $this->actingAs($user->fresh())->get('/dashboard');
        $this->assertTrue($first->equalTo($user->fresh()->last_active_at));

        $this->travel(2)->days();
        $this->actingAs($user->fresh())->get('/dashboard');
        $this->assertTrue($user->fresh()->last_active_at->gt($first));
    }
}
