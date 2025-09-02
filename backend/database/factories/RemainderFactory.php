<?php

namespace Database\Factories;

use App\Models\Remainder;
use App\Models\AutoEcole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Remainder>
 */
class RemainderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Remainder::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['task', 'meeting', 'deadline', 'reminder', 'other'];
        $statuses = ['pending', 'in_progress', 'completed', 'cancelled'];
        $priorities = ['low', 'medium', 'high', 'urgent'];
        
        $date = $this->faker->dateTimeBetween('now', '+2 months');
        $reminderDate = $this->faker->optional(0.7)->dateTimeBetween('now', $date);
        
        return [
            'auto_ecole_id' => AutoEcole::factory(),
            'name' => $this->faker->sentence(3, 6),
            'date' => $date->format('Y-m-d'),
            'type' => $this->faker->randomElement($types),
            'description' => $this->faker->optional(0.8)->paragraph(2, 4),
            'status' => $this->faker->randomElement($statuses),
            'priority' => $this->faker->randomElement($priorities),
            'reminder_date' => $reminderDate ? $reminderDate->format('Y-m-d') : null,
            'created_by' => User::factory(),
        ];
    }

    /**
     * Indicate that the remainder is urgent.
     */
    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority' => 'urgent',
        ]);
    }

    /**
     * Indicate that the remainder is high priority.
     */
    public function highPriority(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority' => 'high',
        ]);
    }

    /**
     * Indicate that the remainder is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
        ]);
    }

    /**
     * Indicate that the remainder is overdue.
     */
    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'date' => $this->faker->dateTimeBetween('-2 months', '-1 day')->format('Y-m-d'),
            'status' => $this->faker->randomElement(['pending', 'in_progress']),
        ]);
    }

    /**
     * Indicate that the remainder is a task.
     */
    public function task(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'task',
        ]);
    }

    /**
     * Indicate that the remainder is a meeting.
     */
    public function meeting(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'meeting',
        ]);
    }

    /**
     * Indicate that the remainder is a deadline.
     */
    public function deadline(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'deadline',
        ]);
    }
}
