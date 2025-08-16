<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Seeding 10 book categories...');
        
        Category::factory()->count(10)->create();
        
        $this->command->info('Categories seeding completed.');
    }
}
