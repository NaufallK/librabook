<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ShelfFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('RAK-##?')),
            'location' => fake()->randomElement([
                'Lantai 1',
                'Lantai 2',
                'Lantai 3',
            ]),
            'capacity' => fake()->numberBetween(20, 100),
            'status' => true,
        ];
    }
}
