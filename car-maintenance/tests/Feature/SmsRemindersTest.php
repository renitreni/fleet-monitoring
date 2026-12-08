<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\MaintenanceRecord;
use App\Models\OilChange;
use App\Models\User;
use App\Notifications\Channels\SmsChannel;
use App\Notifications\MaintenanceDueNotification;
use App\Notifications\OilChangeDueNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SmsRemindersTest extends TestCase
{
    use RefreshDatabase;

    public function test_premium_users_can_save_a_phone_number_and_enable_sms_reminders(): void
    {
        $user = User::factory()->premium()->create();

        $this->actingAs($user)
            ->from(route('account.show'))
            ->put(route('account.notifications.update'), [
                'phone' => '+63 917 123 4567',
                'sms_reminders' => true,
            ])
            ->assertRedirect(route('account.show'))
            ->assertSessionHas('success', 'Notification preferences saved.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'phone' => '+63 917 123 4567',
            'sms_reminders' => true,
        ]);
    }

    public function test_sms_reminders_require_a_phone_number(): void
    {
        $user = User::factory()->premium()->create();

        $this->actingAs($user)
            ->from(route('account.show'))
            ->put(route('account.notifications.update'), [
                'phone' => '',
                'sms_reminders' => true,
            ])
            ->assertSessionHasErrors('phone');

        $this->assertFalse($user->fresh()->sms_reminders);
    }

    public function test_phone_numbers_reject_invalid_characters(): void
    {
        $user = User::factory()->premium()->create();

        $this->actingAs($user)->put(route('account.notifications.update'), [
            'phone' => '+63-invalid',
            'sms_reminders' => false,
        ])->assertSessionHasErrors('phone');

        $this->assertNull($user->fresh()->phone);
    }

    public function test_free_users_cannot_enable_sms_reminders(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('account.show'))
            ->put(route('account.notifications.update'), [
                'phone' => '+639171234567',
                'sms_reminders' => true,
            ])
            ->assertRedirect(route('account.show'))
            ->assertSessionHas('error', 'SMS reminders are a Premium feature.');

        $this->assertFalse($user->fresh()->sms_reminders);
    }

    public function test_oil_change_notifications_include_sms_only_for_opted_in_premium_users(): void
    {
        $premium = User::factory()->premium()->create(['phone' => '+639171234567', 'sms_reminders' => true]);
        $free = User::factory()->create(['phone' => '+639171234567', 'sms_reminders' => true]);
        $car = Car::factory()->for($premium)->create();
        $oilChange = OilChange::factory()->for($car)->create(['next_due_date' => now()->addWeek()]);
        $notification = new OilChangeDueNotification($car, $oilChange);

        $this->assertSame(['mail', SmsChannel::class], $notification->via($premium));
        $this->assertSame(['mail'], $notification->via($free));
        $this->assertSame(['mail'], $notification->via($premium->fresh()->forceFill(['sms_reminders' => false])));
    }

    public function test_maintenance_notifications_include_sms_for_opted_in_premium_users(): void
    {
        $user = User::factory()->premium()->create(['phone' => '+639171234567', 'sms_reminders' => true]);
        $car = Car::factory()->for($user)->create();
        $record = MaintenanceRecord::factory()->for($car)->create(['next_due_date' => now()->addWeek()]);
        $notification = new MaintenanceDueNotification($car, $record, 'due_soon');

        $this->assertSame(['mail', SmsChannel::class], $notification->via($user));
        $this->assertStringContainsString($car->make, $notification->toSms($user));
    }

    public function test_sms_channel_posts_the_recipient_and_message_to_the_configured_webhook(): void
    {
        config()->set('services.sms.webhook_url', 'https://sms.example.test/reminders');
        Http::preventStrayRequests();
        Http::fake(['https://sms.example.test/reminders' => Http::response([], 202)]);

        $user = User::factory()->premium()->create(['phone' => '+639171234567', 'sms_reminders' => true]);
        $car = Car::factory()->for($user)->create(['make' => 'Honda', 'model' => 'Civic']);
        $oilChange = OilChange::factory()->for($car)->create(['next_due_date' => '2026-12-14']);

        (new SmsChannel)->send($user, new OilChangeDueNotification($car, $oilChange));

        Http::assertSent(fn ($request): bool => $request->url() === 'https://sms.example.test/reminders'
            && $request['to'] === '+639171234567'
            && str_contains($request['message'], 'Honda Civic'));
    }

    public function test_sms_channel_does_not_make_requests_without_a_webhook(): void
    {
        config()->set('services.sms.webhook_url', null);
        Http::preventStrayRequests();

        $user = User::factory()->premium()->create(['phone' => '+639171234567']);
        $car = Car::factory()->for($user)->create();
        $oilChange = OilChange::factory()->for($car)->create();

        (new SmsChannel)->send($user, new OilChangeDueNotification($car, $oilChange));

        Http::assertNothingSent();
    }
}
