<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roomNumber = 'Room '. fake()->unique()->numberBetween(100, 999);

        return [
            'name' => $roomNumber,
            'room_number' => $roomNumber,
            'type' => fake()->randomElement(['single', 'double', 'suite']),
            'price' => fake()->randomFloat(2, 50, 500),
            'is_available' => true
        ];
    }
}
