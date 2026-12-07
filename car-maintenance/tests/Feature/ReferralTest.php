<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CarCreationQuota;
use App\Services\ReferralService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferralTest extends TestCase
{
    use RefreshDatabase;

    private function registerPayload(array $overrides = []): array
    {
        return [
            'name' => 'Referred User',
            'email' => 'referred@example.com',
            'country' => 'US',
            'password' => 'password',
            'password_confirmation' => 'password',
            ...$overrides,
        ];
    }

    public function test_the_register_page_stores_the_referral_code_in_the_session(): void
    {
        $this->get('/register?ref=abc123')->assertSessionHas('referral_code', 'abc123');
    }

    public function test_registration_attributes_the_user_to_the_referrer(): void
    {
        $referrer = User::factory()->create(['referral_code' => 'code123']);

        $this->get('/register?ref=code123');
        $this->post('/register', $this->registerPayload());

        $this->assertDatabaseHas('users', [
            'email' => 'referred@example.com',
            'referred_by_id' => $referrer->id,
        ]);
    }

    public function test_registration_without_a_known_code_has_no_referrer(): void
    {
        $this->get('/register?ref=unknown');
        $this->post('/register', $this->registerPayload());

        $this->assertDatabaseHas('users', [
            'email' => 'referred@example.com',
            'referred_by_id' => null,
        ]);
    }

    public function test_users_cannot_refer_themselves(): void
    {
        $user = User::factory()->create(['referral_code' => 'selfcode']);

        $this->assertNull(app(ReferralService::class)->referrerFor('selfcode', $user->email));
    }

    public function test_referral_codes_are_generated_once_and_reused(): void
    {
        $user = User::factory()->create(['referral_code' => null]);
        $service = app(ReferralService::class);

        $code = $service->codeFor($user);

        $this->assertSame(8, strlen($code));
        $this->assertSame($code, $service->codeFor($user->fresh()));
    }

    public function test_adding_a_first_car_qualifies_the_referral_once(): void
    {
        $referrer = User::factory()->create(['referral_code' => 'code123']);
        $referred = User::factory()->create(['referred_by_id' => $referrer->id]);

        $this->freezeTime();
        $this->actingAs($referred)->post('/cars', [
            'make' => 'Honda',
            'model' => 'Civic',
            'year' => 2020,
            'current_mileage' => 45000,
            'country' => 'US',
        ])->assertRedirect(route('cars.index'));

        $qualifiedAt = $referred->fresh()->referral_qualified_at;
        $this->assertNotNull($qualifiedAt);

        $this->travel(1)->days();
        $this->actingAs($referred)->post('/cars', [
            'make' => 'Toyota',
            'model' => 'Corolla',
            'year' => 2021,
            'current_mileage' => 30000,
            'country' => 'US',
        ]);

        $this->assertEquals($qualifiedAt, $referred->fresh()->referral_qualified_at);
    }

    public function test_qualified_referrals_increase_the_weekly_car_limit(): void
    {
        $referrer = User::factory()->create();
        User::factory()->count(2)->create(['referred_by_id' => $referrer->id, 'referral_qualified_at' => now()]);
        User::factory()->create(['referred_by_id' => $referrer->id]);

        $quota = app(CarCreationQuota::class);
        $base = (int) config('plans.free_weekly_car_limit');

        $this->assertSame($base + 2, $quota->limit($referrer));
        $this->assertSame($base, $quota->limit(User::factory()->create()));
        $this->assertNull($quota->limit(User::factory()->premium()->create()));
    }

    public function test_dashboard_referral_stats_report_qualified_referrals(): void
    {
        $referrer = User::factory()->create(['referral_code' => 'code123']);
        User::factory()->create(['referred_by_id' => $referrer->id, 'referral_qualified_at' => now()]);
        User::factory()->create(['referred_by_id' => $referrer->id]);

        $stats = app(ReferralService::class)->statsFor($referrer);

        $this->assertSame(route('register', ['ref' => 'code123']), $stats['url']);
        $this->assertSame(2, $stats['referred_count']);
        $this->assertSame(1, $stats['qualified_count']);
        $this->assertSame(1, $stats['bonus_slots']);
    }
}
