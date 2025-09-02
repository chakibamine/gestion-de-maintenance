<?php

namespace Database\Factories;

use App\Models\Dossier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cour>
 */
class CourFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['Théorique', 'Pratique', 'Code de la route', 'Manœuvre', 'Circulation'];
        
        return [
            'date_cours' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'type_cours' => $this->faker->randomElement($types),
            'dossier_id' => Dossier::factory(),
            'date_insertion' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'insert_user' => $this->faker->name(),
        ];
    }
}
