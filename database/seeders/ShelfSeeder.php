<?php

namespace Database\Seeders;

use App\Models\Shelf;
use Illuminate\Database\Seeder;

class ShelfSeeder extends Seeder
{
    public function run(): void
    {
        $shelves = [
            ['code' => 'RAK-001', 'location' => 'Lantai 1 - A'],
            ['code' => 'RAK-002', 'location' => 'Lantai 1 - B'],
            ['code' => 'RAK-003', 'location' => 'Lantai 2 - A'],
            ['code' => 'RAK-004', 'location' => 'Lantai 2 - B'],
            ['code' => 'RAK-005', 'location' => 'Lantai 3 - A'],
            ['code' => 'RAK-006', 'location' => 'Lantai 3 - B'],
        ];

        foreach ($shelves as $shelf) {
            Shelf::firstOrCreate(
                ['code' => $shelf['code']],
                [
                    'location' => $shelf['location'],
                    'capacity' => 100,
                    'status' => true,
                ]
            );
        }
    }
}
