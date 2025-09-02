<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['A', 'B', 'C', 'D', 'E'];
        
        return [
            'matricule' => strtoupper($this->faker->bothify('??-###-??')),
            'name' => $this->faker->randomElement(['Toyota', 'Honda', 'Ford', 'Nissan', 'Hyundai', 'Kia', 'Mazda', 'Subaru']),
            'model' => $this->faker->randomElement(['Corolla', 'Civic', 'Focus', 'Sentra', 'Elantra', 'Forte', '3', 'Impreza']),
            'category' => $this->faker->randomElement($categories),
            'autoecole_id' => \App\Models\AutoEcole::inRandomOrder()->first()?->id,
        ];
    }
}
