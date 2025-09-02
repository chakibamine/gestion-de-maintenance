<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Moniteur>
 */
class MoniteurFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $permitCategories = ['A', 'B', 'C', 'D', 'E'];
        $moniteurCardCategories = ['A', 'B', 'C', 'D', 'E'];
        
        return [
            'name' => $this->faker->name(),
            'cin' => $this->faker->numerify('AB########'),
            'n_permit' => $this->faker->numerify('PERMIT-####'),
            'categorie_permit' => $this->faker->randomElement($permitCategories),
            'n_carte_moniteur' => $this->faker->numerify('MON-####'),
            'categorie_carte_moniteur' => $this->faker->randomElement($moniteurCardCategories),
            'autoecole_id' => \App\Models\AutoEcole::inRandomOrder()->first()?->id,
        ];
    }
}
