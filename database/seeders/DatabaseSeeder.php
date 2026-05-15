<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarDocument;
use App\Models\customer;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use SebastianBergmann\FileIterator\Factory;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::factory(10)->has(Post::factory(3), 'posts')->create();
    }
}
