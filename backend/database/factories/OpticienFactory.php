<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Opticien>
 */
class OpticienFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company() . ' Optique',
            'isVip' => fake()->boolean(20), // 20% chance of being VIP
            'DateFinAbonnement' => fake()->optional(0.7)->dateTimeBetween('now', '+2 years')->format('Y-m-d'),
            'phone' => fake()->optional(0.8)->phoneNumber(),
            'fax' => fake()->optional(0.3)->phoneNumber(),
            'city' => fake()->optional(0.9)->city(),
            'address' => fake()->optional(0.9)->address(),
            'patente' => fake()->optional(0.7)->regexify('[A-Z]{2}[0-9]{6}'),
            'CNSS' => fake()->optional(0.6)->regexify('[0-9]{10}'),
            'ICE' => fake()->optional(0.6)->regexify('[0-9]{15}'),
            'RC' => fake()->optional(0.6)->regexify('[0-9]{8}'),
            'INPE' => fake()->optional(0.6)->regexify('[0-9]{10}'),
        ];
    }
}
