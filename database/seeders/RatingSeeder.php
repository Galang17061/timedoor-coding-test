<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Rating;
use Illuminate\Database\Seeder;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Seeding 500,000 ratings...');
        
        $bookIds = Book::pluck('id')->toArray();
        $totalRatings = 1000;
        $batchSize = 50;
        
        for ($i = 0; $i < $totalRatings; $i += $batchSize) {
            $this->command->info("Seeding ratings " . ($i + 1) . " to " . min($i + $batchSize, $totalRatings));
            
            $ratings = [];
            for ($j = 0; $j < $batchSize && ($i + $j) < $totalRatings; $j++) {
                $ratings[] = [
                    'book_id' => $bookIds[array_rand($bookIds)],
                    'value' => fake()->numberBetween(1, 10),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            Rating::insert($ratings);
        }
        
        $this->command->info('Ratings seeding completed.');
    }
}
