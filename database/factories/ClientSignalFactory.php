<?php

namespace Database\Factories;

use App\Models\ClientSignal;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ClientSignal> */
class ClientSignalFactory extends Factory
{
    protected $model = ClientSignal::class;

    public function definition(): array
    {
        return [
            'client_id' => 1,
            'date' => $this->faker->dateTime(),
            'value' => $this->faker->randomFloat(2, 0, 100),
        ];
    }
}
