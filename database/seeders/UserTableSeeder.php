<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 30; $i++) {
            User::create([
                'fullname' => 'علی',
                'email' => 'ali@gmail.com',
                'phoneNumber' => '0999448433',
                'password' => Hash::make('12334556')
            ]);
        }

    }
}
