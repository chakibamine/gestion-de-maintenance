<?php

namespace Database\Factories;

use App\Models\Dossier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reg>
 */
class RegFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $motifs = ['Inscription', 'Paiement partiel', 'Paiement final', 'Frais supplémentaires', 'Remboursement'];
        
        return [
            'date_reg' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'price' => $this->faker->randomFloat(2, 100, 2000),
            'motif' => $this->faker->randomElement($motifs),
            'nom_du_payeur' => $this->faker->name(),
            'dossier_id' => Dossier::factory(),
            'date_insertion' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'insert_user' => $this->faker->name(),
        ];
    }
}
