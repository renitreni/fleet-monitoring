<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\OilChange;
use App\Models\TripParticipant;
use App\Models\User;
use App\Services\OnboardingChecklist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class OnboardingChecklistTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_user_has_no_completed_steps(): void
    {
        $checklist = app(OnboardingChecklist::class)->for(User::factory()->create());

        $this->assertSame(0, $checklist['completed']);
        $this->assertSame(4, $checklist['total']);
        $this->assertSame(0, $checklist['percent']);
        $this->assertFalse($checklist['is_complete']);
        $this->assertSame(route('cars.create'), $checklist['steps'][0]['href']);
    }

    public function test_steps_complete_as_the_user_progresses(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();

        $checklist = app(OnboardingChecklist::class)->for($user);
        $this->assertSame(['add_car'], $this->doneKeys($checklist));
        $this->assertSame(25, $checklist['percent']);
        $this->assertSame(route('cars.show', $car), $checklist['steps'][1]['href']);

        OilChange::factory()->for($car)->create();
        $this->assertSame(['add_car', 'log_oil_change'], $this->doneKeys(app(OnboardingChecklist::class)->for($user)));

        $car->update(['mileage_updated_at' => now()]);
        $this->assertSame(['add_car', 'log_oil_change', 'set_mileage'], $this->doneKeys(app(OnboardingChecklist::class)->for($user)));

        TripParticipant::factory()->create(['user_id' => $user->id]);
        $checklist = app(OnboardingChecklist::class)->for($user);
        $this->assertTrue($checklist['is_complete']);
        $this->assertSame(100, $checklist['percent']);
    }

    public function test_every_car_must_satisfy_the_car_steps(): void
    {
        $user = User::factory()->create();
        $logged = Car::factory()->for($user)->create(['mileage_updated_at' => now()]);
        OilChange::factory()->for($logged)->create();
        $pending = Car::factory()->for($user)->create();

        $checklist = app(OnboardingChecklist::class)->for($user);

        $this->assertSame(['add_car'], $this->doneKeys($checklist));
        $this->assertSame(route('cars.show', $pending), $checklist['steps'][1]['href']);
    }

    public function test_dashboard_exposes_the_checklist(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('onboarding.completed', 0)
            ->where('onboarding.is_complete', false)
            ->has('onboarding.steps', 4));
    }

    public function test_updating_mileage_marks_the_mileage_step(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create(['current_mileage' => 1000]);

        $this->actingAs($user)->put("/cars/{$car->id}/mileage", ['current_mileage' => 1500])->assertRedirect();

        $this->assertNotNull($car->fresh()->mileage_updated_at);
    }

    /**
     * @param  array{steps: array<int, array{key: string, done: bool}>}  $checklist
     * @return array<int, string>
     */
    private function doneKeys(array $checklist): array
    {
        return array_values(array_map(
            fn (array $step): string => $step['key'],
            array_filter($checklist['steps'], fn (array $step): bool => $step['done']),
        ));
    }
}
