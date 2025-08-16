<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Seeding 5 authors...');

        Author::factory()->count(5)->create();

        $this->command->info('Authors seeding completed.');
    }
}
