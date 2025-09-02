<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Remainder;
use App\Models\AutoEcole;
use App\Models\User;

class RemainderSeeder extends Seeder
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

        // Create sample remainders for each auto ecole
        foreach ($autoEcoles as $autoEcole) {
            // Get users associated with this auto ecole
            $autoEcoleUsers = $autoEcole->users;
            
            if ($autoEcoleUsers->isEmpty()) {
                continue;
            }

            // Create 5-15 remainders per auto ecole
            $remainderCount = rand(5, 15);
            
            for ($i = 0; $i < $remainderCount; $i++) {
                $user = $autoEcoleUsers->random();
                
                Remainder::factory()->create([
                    'auto_ecole_id' => $autoEcole->id,
                    'created_by' => $user->id,
                ]);
            }
        }

        $this->command->info('RemainderSeeder completed successfully!');
    }
}
