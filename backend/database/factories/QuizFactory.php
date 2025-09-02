<?php

namespace Database\Factories;

use App\Models\Quiz;
use App\Models\AutoEcole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Quiz>
 */
class QuizFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['A', 'B', 'C', 'D', 'E'];
        $hasImage = $this->faker->boolean(70); // 70% chance of having an image
        $hasAudio = $this->faker->boolean(60); // 60% chance of having audio/video

        return [
            'auto_ecole_id' => AutoEcole::factory(),
            'image_url' => $hasImage ? 'quiz/images/sample_' . $this->faker->numberBetween(1, 10) . '.jpg' : null,
            'audio' => $hasAudio ? 'quiz/media/sample_' . $this->faker->numberBetween(1, 5) . '.mp3' : null,
            'result' => $this->faker->sentence(3, 6),
            'description' => $this->faker->paragraph(2, 4),
            'category' => $this->faker->randomElement($categories),
            'created_by' => User::factory(),
        ];
    }

    /**
     * Indicate that the quiz has an image.
     */
    public function withImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'image_url' => 'quiz/images/sample_' . $this->faker->numberBetween(1, 10) . '.jpg',
        ]);
    }

    /**
     * Indicate that the quiz has audio.
     */
    public function withAudio(): static
    {
        return $this->state(fn (array $attributes) => [
            'audio' => 'quiz/media/sample_' . $this->faker->numberBetween(1, 5) . '.mp3',
        ]);
    }

    /**
     * Indicate that the quiz has video.
     */
    public function withVideo(): static
    {
        return $this->state(fn (array $attributes) => [
            'audio' => 'quiz/media/sample_' . $this->faker->numberBetween(1, 5) . '.mp4',
        ]);
    }

    /**
     * Indicate that the quiz is for a specific category.
     */
    public function forCategory(string $category): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => $category,
        ]);
    }

    /**
     * Indicate that the quiz belongs to a specific auto ecole.
     */
    public function forAutoEcole(int $autoEcoleId): static
    {
        return $this->state(fn (array $attributes) => [
            'auto_ecole_id' => $autoEcoleId,
        ]);
    }

    /**
     * Indicate that the quiz was created by a specific user.
     */
    public function createdBy(int $userId): static
    {
        return $this->state(fn (array $attributes) => [
            'created_by' => $userId,
        ]);
    }
}
