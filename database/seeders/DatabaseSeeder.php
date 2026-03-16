<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crée 6 gîtes, chacun ayant 2 canaux de réservation et quelques réservations
        Property::factory(6)
            ->has(\App\Models\Channel::factory()->count(2))
            ->has(\App\Models\Booking::factory()->count(5))
            ->create();
    }
}
