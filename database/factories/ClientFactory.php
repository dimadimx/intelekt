<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Client> */
class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'user_id' => 1,
            'api_uid' => $this->faker->randomNumber(),
            'api_gid' => $this->faker->randomNumber(),
            'api_belong_uid' => $this->faker->randomNumber(),
            'login' => $this->faker->userName(),
            'phone' => $this->faker->phoneNumber(),
            'registration' => $this->faker->dateTime(),
            'warning' => false,
        ];
    }
}
