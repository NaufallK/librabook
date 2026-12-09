<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Novel', 'description' => 'Buku cerita fiksi'],
            ['name' => 'Pendidikan', 'description' => 'Buku pembelajaran'],
            ['name' => 'Teknologi', 'description' => 'Buku teknologi dan komputer'],
            ['name' => 'Sejarah', 'description' => 'Buku sejarah'],
            ['name' => 'Sains', 'description' => 'Buku ilmu pengetahuan'],
            ['name' => 'Agama', 'description' => 'Buku keagamaan'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
