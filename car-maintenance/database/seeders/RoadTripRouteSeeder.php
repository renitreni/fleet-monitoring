<?php

namespace Database\Seeders;

use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Base seeder for public, permanent road-trip routes.
 *
 * Route points are interpolated (≤ ~800 m apart) between real landmark waypoints,
 * so they approximate the corridor rather than tracing every road bend.
 */
abstract class RoadTripRouteSeeder extends Seeder
{
    private const SPACING_M = 800;

    public function run(): void
    {
        $owner = User::query()->where('is_trip_admin', true)->first()
            ?? User::query()->first()
            ?? User::factory()->create(['name' => 'Route Curator', 'email' => 'routes@example.com']);

        foreach ($this->routes() as [$name, $description, $waypoints]) {
            $points = [];
            $checkpoints = [];
            $distance = 0.0;

            foreach ($waypoints as $i => [$label, $lat, $lng]) {
                if ($i > 0) {
                    [, $pLat, $pLng] = $waypoints[$i - 1];
                    $leg = $this->haversine($pLat, $pLng, $lat, $lng);
                    $steps = max(1, (int) ceil($leg / self::SPACING_M));
                    for ($s = 1; $s <= $steps; $s++) {
                        $f = $s / $steps;
                        $points[] = ['latitude' => round($pLat + ($lat - $pLat) * $f, 6), 'longitude' => round($pLng + ($lng - $pLng) * $f, 6)];
                    }
                } else {
                    $points[] = ['latitude' => $lat, 'longitude' => $lng];
                }
                $checkpoints[] = ['name' => $label, 'point_index' => count($points) - 1];
            }

            for ($i = 1; $i < count($points); $i++) {
                $distance += $this->haversine($points[$i - 1]['latitude'], $points[$i - 1]['longitude'], $points[$i]['latitude'], $points[$i]['longitude']);
            }

            if ($distance < 100 || $distance > 500000 || count($points) > 2000) {
                throw new \RuntimeException("Route '{$name}' is outside the allowed limits ({$distance} m, ".count($points).' points).');
            }
            for ($i = 1; $i < count($checkpoints); $i++) {
                $a = $points[$checkpoints[$i - 1]['point_index']];
                $b = $points[$checkpoints[$i]['point_index']];
                if ($this->haversine($a['latitude'], $a['longitude'], $b['latitude'], $b['longitude']) < 100) {
                    throw new \RuntimeException("Route '{$name}' has checkpoints closer than 100 m.");
                }
            }

            Trip::updateOrCreate(
                ['name' => $name, 'is_route' => true],
                [
                    'user_id' => $owner->id,
                    'description' => $description,
                    'route_points' => $points,
                    'checkpoints' => $checkpoints,
                    'distance_m' => round($distance, 1),
                    'invite_token' => Str::random(48),
                    'is_public' => true,
                    'ends_at' => null,
                    'closed_at' => null,
                ],
            );
        }
    }

    private function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 6371000 * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    /** @return array<int, array{0: string, 1: string, 2: array<int, array{0: string, 1: float, 2: float}>}> */
    abstract protected function routes(): array;
}
