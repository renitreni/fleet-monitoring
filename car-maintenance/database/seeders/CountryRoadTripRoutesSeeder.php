<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** Seeds 30 road-trip routes for each supported country (210 total). */
class CountryRoadTripRoutesSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UsaRoadTripRouteSeeder::class,
            SingaporeRoadTripRouteSeeder::class,
            BrazilRoadTripRouteSeeder::class,
            UnitedKingdomRoadTripRouteSeeder::class,
            IsraelRoadTripRouteSeeder::class,
            MexicoRoadTripRouteSeeder::class,
            SwedenRoadTripRouteSeeder::class,
            IndiaRoadTripRouteSeeder::class,
        ]);
    }
}
