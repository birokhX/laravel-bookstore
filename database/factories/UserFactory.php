<?php

namespace Database\Factories;

use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fullname' => fake()->name() . " " . fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phoneNumber' => fake()->phoneNumber(),
            'status' => UserStatus::Active->value,
            'password' => Hash::make('122344')
        ];
    }
}
