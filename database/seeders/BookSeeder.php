<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Shelf;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'code' => 'BK-001',
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'category' => 'Novel',
                'shelf' => 'RAK-001',
            ],
            [
                'code' => 'BK-002',
                'title' => 'Matematika Dasar',
                'author' => 'Tim Pendidikan',
                'category' => 'Pendidikan',
                'shelf' => 'RAK-002',
            ],
            [
                'code' => 'BK-003',
                'title' => 'Dasar Pemrograman',
                'author' => 'Abdul Kadir',
                'category' => 'Teknologi',
                'shelf' => 'RAK-003',
            ],
            [
                'code' => 'BK-004',
                'title' => 'Sejarah Indonesia',
                'author' => 'Tim Sejarah',
                'category' => 'Sejarah',
                'shelf' => 'RAK-004',
            ],
            [
                'code' => 'BK-005',
                'title' => 'Ilmu Pengetahuan Alam',
                'author' => 'Tim Sains',
                'category' => 'Sains',
                'shelf' => 'RAK-005',
            ],
            [
                'code' => 'BK-006',
                'title' => 'Pendidikan Agama',
                'author' => 'Tim Agama',
                'category' => 'Agama',
                'shelf' => 'RAK-006',
            ],
        ];

        foreach ($books as $book) {
            $category = Category::where(
                'name',
                $book['category']
            )->firstOrFail();

            $shelf = Shelf::where(
                'code',
                $book['shelf']
            )->firstOrFail();

            Book::firstOrCreate(
                ['code' => $book['code']],
                [
                    'category_id' => $category->id,
                    'shelf_id' => $shelf->id,
                    'title' => $book['title'],
                    'author' => $book['author'],
                    'publisher' => 'Penerbit Demo',
                    'publication_year' => 2024,
                    'stock_total' => 10,
                    'stock_available' => 10,
                ]
            );
        }
    }
}
