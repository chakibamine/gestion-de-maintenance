<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\AutoEcole;
use App\Models\User;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing auto ecoles and users
        $autoEcoles = AutoEcole::all();
        $users = User::all();

        if ($autoEcoles->isEmpty() || $users->isEmpty()) {
            $this->command->warn('No auto ecoles or users found. Please run AutoEcoleSeeder and UserSeeder first.');
            return;
        }

        // Create sample quizzes for each auto ecole
        foreach ($autoEcoles as $autoEcole) {
            // Get users associated with this auto ecole
            $autoEcoleUsers = $autoEcole->users;

            if ($autoEcoleUsers->isEmpty()) {
                continue;
            }

            // Create 10-20 quizzes per auto ecole
            $quizCount = rand(10, 20);

            for ($i = 0; $i < $quizCount; $i++) {
                $user = $autoEcoleUsers->random();

                Quiz::factory()->create([
                    'auto_ecole_id' => $autoEcole->id,
                    'created_by' => $user->id,
                ]);
            }
        }

        $this->command->info('QuizSeeder completed successfully!');
    }
}
