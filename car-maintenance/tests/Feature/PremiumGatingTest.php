<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\FuelLog;
use App\Models\OilSuggestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PremiumGatingTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_users_cannot_generate_ai_oil_suggestions(): void
    {
        $car = Car::factory()->for(User::factory())->create();

        $this->actingAs($car->user)
            ->post(route('cars.oil-suggestions.generate', $car))
            ->assertForbidden();

        $this->assertDatabaseCount('oil_suggestions', 0);
    }

    public function test_free_users_can_view_cached_suggestions_but_cannot_generate_new_ones(): void
    {
        $car = Car::factory()->for(User::factory())->create();
        OilSuggestion::factory()->for($car)->create([
            'source_hash' => OilSuggestion::sourceHashFor($car),
        ]);

        $this->actingAs($car->user)
            ->get(route('cars.oil-suggestions.index', $car))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('Cars/OilSuggestions')
                    ->where('canGenerate', false)
                    ->where('suggestion.id', $car->oilSuggestions()->first()->id)
            );
    }

    public function test_free_car_pages_hide_analytics_without_hiding_fuel_tracking(): void
    {
        $car = Car::factory()->for(User::factory())->create();
        $fuelLog = FuelLog::factory()->for($car)->create();

        $this->actingAs($car->user)
            ->get(route('cars.show', $car))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('Cars/Show')
                    ->where('canViewCostAnalytics', false)
                    ->where('costSummary', null)
                    ->where('yearlyCosts', [])
                    ->where('canStoreDocuments', false)
                    ->has('documentCategories', 5)
                    ->where('fuelLogs.0.id', $fuelLog->id)
            );
    }
}
