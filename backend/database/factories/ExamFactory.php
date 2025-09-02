<?php

namespace Database\Factories;

use App\Models\Dossier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Exam>
 */
class ExamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['Code de la route', 'Conduite', 'Manœuvre', 'Théorique'];
        $results = ['Réussi', 'Échoué', 'En attente', null];
        
        return [
            'date_exam' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'type_exam' => $this->faker->randomElement($types),
            'n_serie' => $this->faker->optional(0.7)->bothify('EXAM-####'),
            'resultat' => $this->faker->randomElement($results),
            'dossier_id' => Dossier::factory(),
            'insert_user' => $this->faker->name(),
        ];
    }
}
