<?php

namespace Database\Factories;

use App\Models\Entrer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Entrer>
 */
class EntrerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date_entrer' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'motif' => $this->faker->sentence(3),
            'montant' => $this->faker->randomFloat(2, 10, 1000),
            'date_entry' => now(),
            'insert_user' => $this->faker->name(),
        ];
    }

    /**
     * Indicate that the entry is from today.
     */
    public function today(): static
    {
        return $this->state(fn (array $attributes) => [
            'date_entrer' => now(),
            'date_entry' => now(),
        ]);
    }

    /**
     * Indicate that the entry is from a specific month.
     */
    public function forMonth(int $month, int $year = null): static
    {
        $year = $year ?? date('Y');
        return $this->state(fn (array $attributes) => [
            'date_entrer' => \Carbon\Carbon::createFromDate($year, $month, $this->faker->numberBetween(1, 28)),
            'date_entry' => now(),
        ]);
    }

    /**
     * Indicate that the entry has a specific amount range.
     */
    public function amountRange(float $min, float $max): static
    {
        return $this->state(fn (array $attributes) => [
            'montant' => $this->faker->randomFloat(2, $min, $max),
        ]);
    }
}
