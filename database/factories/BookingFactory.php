<?php

namespace Database\Factories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('now', '+1 month');
        return [
            'property_id' => \App\Models\Property::factory(),
            'ical_uid' => $this->faker->uuid(),
            'start_date' => $start,
            'end_date' => (clone $start)->modify('+3 days'),
            'summary' => 'Réservé par ' . $this->faker->name(),
        ];
    }
}
