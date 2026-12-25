<?php

namespace Database\Factories;

use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'api_user' => $this->faker->userName(),
            'api_password' => $this->faker->password(),
            'api_gid' => $this->faker->randomNumber(),
            'api_uid' => $this->faker->randomNumber(),
            'price' => $this->faker->randomFloat(2, 0, 100),
            'remember_token' => Str::random(10),
        ];
    }
}
