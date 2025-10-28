<?php

namespace Database\Factories;

use App\Models\Guide;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HuntingBooking>
 */
class HuntingBookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tour_name' => fake()->streetName,
            'hunter_name' => fake()->name,
            'guide_id' => function () {
                return Guide::isActive()->inRandomOrder()->first()?->id ?? Guide::factory()->create()->id;
            },
            'date' => fake()->unique()->dateTimeThisMonth()->format('Y-m-d'),
            'participants_count' => fake()->numberBetween(1, 11),
        ];
    }
}
