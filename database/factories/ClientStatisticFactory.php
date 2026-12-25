<?php

namespace Database\Factories;

use App\Models\ClientStatistic;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ClientStatistic> */
class ClientStatisticFactory extends Factory
{
    protected $model = ClientStatistic::class;

    public function definition(): array
    {
        return [
            'client_id' => 1,
            'date' => $this->faker->dateTime(),
            'status' => false,
        ];
    }
}
