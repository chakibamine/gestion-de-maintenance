<?php

namespace Database\Factories;

use App\Models\Dossier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DossierElement>
 */
class DossierElementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['Lunettes', 'Lentilles', 'Verres de contact', 'Monture simple'];
        $montures = ['Plastique', 'Métal', 'Mixte', 'Titan', 'Acétate'];
        $verres = ['Minéral', 'Organique', 'Polycarbonate', 'Trivex'];
        $traitements = ['Anti-reflet', 'Photochromique', 'Polarisé', 'Anti-rayures', 'Anti-UV'];
        
        return [
            'dossier_id' => Dossier::factory(),
            'type' => fake()->randomElement($types),
            'monture' => fake()->optional(0.8)->randomElement($montures),
            'verre_d' => fake()->optional(0.9)->randomElement($verres),
            'verre_g' => fake()->optional(0.9)->randomElement($verres),
            'traitement' => fake()->optional(0.7)->randomElement($traitements),
            
            // Right Eye (OD) specifications
            'od_sph' => fake()->optional(0.9)->randomFloat(2, -8.00, 6.00),
            'od_cyl' => fake()->optional(0.7)->randomFloat(2, -4.00, 4.00),
            'od_axe' => fake()->optional(0.8)->randomFloat(2, 0, 180),
            'od_phi' => fake()->optional(0.8)->randomFloat(2, 52, 78),
            'od_add' => fake()->optional(0.6)->randomFloat(2, 0.75, 3.25),
            
            // Left Eye (OG) specifications
            'og_sph' => fake()->optional(0.9)->randomFloat(2, -8.00, 6.00),
            'og_cyl' => fake()->optional(0.7)->randomFloat(2, -4.00, 4.00),
            'og_axe' => fake()->optional(0.8)->randomFloat(2, 0, 180),
            'og_phi' => fake()->optional(0.8)->randomFloat(2, 52, 78),
            'og_add' => fake()->optional(0.6)->randomFloat(2, 0.75, 3.25),
        ];
    }
}
