<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Seeding 1000 books...');

        $authorIds = Author::pluck('id')->toArray();
        $categoryIds = Category::pluck('id')->toArray();

        // Process in batches to avoid memory issues
        $batchSize = 50;
        $totalBooks = 1000;
        
        for ($i = 0; $i < $totalBooks; $i += $batchSize) {
            $this->command->info("Seeding books " . ($i + 1) . " to " . min($i + $batchSize, $totalBooks));
            
            $books = [];
            for ($j = 0; $j < $batchSize && ($i + $j) < $totalBooks; $j++) {
                $books[] = [
                    'name' => fake()->sentence(3),
                    'author_id' => $authorIds[array_rand($authorIds)],
                    'category_id' => $categoryIds[array_rand($categoryIds)],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            Book::insert($books);
        }
        
        $this->command->info('Books seeding completed.');
    }
}
