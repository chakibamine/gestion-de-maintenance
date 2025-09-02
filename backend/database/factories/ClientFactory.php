<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Opticien;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'opticien_id' => Opticien::factory(),
            'tel' => $this->faker->phoneNumber(),
            'mituel' => $this->faker->email(),
        ];
    }
}
