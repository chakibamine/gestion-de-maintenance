<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Opticien;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dossier>
 */
class DossierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $visionTypes = ['VL', 'VP', 'Progressif', 'Bifocal', 'Trifocal', 'Contact'];
        
        return [
            'ref' => null, // Will be auto-generated
            'client_id' => Client::factory(),
            'nom_medecin' => fake()->name('Dr.'),
            'date' => fake()->dateTimeBetween('-1 year', 'now'),
            'type_vision' => fake()->randomElement($visionTypes),
            'notes' => fake()->optional(0.7)->sentence(),
            'scanner_ordonnance' => fake()->optional(0.6)->filePath(),
            'eip' => fake()->optional(0.2)->numerify('##'), // 20% chance of having a numeric value
            'hp' => fake()->optional(0.15)->numerify('##'), // 15% chance of having a numeric value
            'opticien_id' => Opticien::factory(),
        ];
    }
}
