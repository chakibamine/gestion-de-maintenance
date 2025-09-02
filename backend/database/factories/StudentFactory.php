<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\AutoEcole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Student::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $genders = ['male', 'female', 'other'];
        $cities = ['Casablanca', 'Rabat', 'Fes', 'Marrakech', 'Agadir', 'Tangier', 'Oujda', 'Kenitra'];
        
        return [
            'auto_ecole_id' => AutoEcole::factory(),
            'gender' => $this->faker->randomElement($genders),
            'cin' => $this->faker->unique()->numerify('AB########'),
            'firstname' => $this->faker->firstName(),
            'lastname' => $this->faker->lastName(),
            'date_birth' => $this->faker->dateTimeBetween('-50 years', '-18 years'),
            'place_birth' => $this->faker->city(),
            'address' => $this->faker->address(),
            'city' => $this->faker->randomElement($cities),
            'phone' => $this->faker->numerify('06########'),
            'a_firstname' => $this->faker->optional(0.7)->firstName(),
            'a_lastname' => $this->faker->optional(0.7)->lastName(),
            'a_place_birth' => $this->faker->optional(0.7)->city(),
            'a_address' => $this->faker->optional(0.7)->address(),
            'reg_date' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'insert_user' => $this->faker->name(), // Generate random user name instead of User factory
            'image_url' => $this->faker->optional(0.3)->imageUrl(300, 300, 'people'),
        ];
    }

    /**
     * Indicate that the student is male.
     */
    public function male(): static
    {
        return $this->state(fn (array $attributes) => [
            'gender' => 'male',
        ]);
    }

    /**
     * Indicate that the student is female.
     */
    public function female(): static
    {
        return $this->state(fn (array $attributes) => [
            'gender' => 'female',
        ]);
    }

    /**
     * Indicate that the student is from a specific city.
     */
    public function fromCity(string $city): static
    {
        return $this->state(fn (array $attributes) => [
            'city' => $city,
        ]);
    }

    /**
     * Indicate that the student has Arabic names.
     */
    public function withArabicNames(): static
    {
        return $this->state(fn (array $attributes) => [
            'a_firstname' => $this->faker->firstName(),
            'a_lastname' => $this->faker->lastName(),
        ]);
    }
}
