<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ShelfFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('RAK-##?')),
            'name' => 'Rak ' . fake()->word(),
            'location' => fake()->randomElement([
                'Lantai 1 - A',
                'Lantai 2 - B',
            ]),
            'capacity' => fake()->numberBetween(10, 50),
            'status' => true,
        ];
    }
}
