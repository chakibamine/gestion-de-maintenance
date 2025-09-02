<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AutoEcole;

class AutoEcoleUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing users and auto ecoles
        $users = User::all();
        $autoEcoles = AutoEcole::all();

        if ($users->isEmpty() || $autoEcoles->isEmpty()) {
            $this->command->info('No users or auto ecoles found. Please run UserSeeder and AutoEcoleSeeder first.');
            return;
        }

        // Create relationships
        foreach ($autoEcoles as $index => $autoEcole) {
            // Assign first user as owner with full permissions
            if ($users->count() > 0) {
                $user = $users->first();
                $autoEcole->users()->attach($user->id, [
                    'role' => 'owner',
                    'can_edit' => true,
                    'can_delete' => true,
                    'can_view_reports' => true,
                    'assigned_at' => now(),
                ]);
            }

            // Assign second user as manager if available
            if ($users->count() > 1) {
                $user = $users->get(1);
                $autoEcole->users()->attach($user->id, [
                    'role' => 'manager',
                    'can_edit' => true,
                    'can_delete' => false,
                    'can_view_reports' => true,
                    'assigned_at' => now(),
                ]);
            }

            // Assign third user as staff if available
            if ($users->count() > 2) {
                $user = $users->get(2);
                $autoEcole->users()->attach($user->id, [
                    'role' => 'staff',
                    'can_edit' => false,
                    'can_delete' => false,
                    'can_view_reports' => false,
                    'assigned_at' => now(),
                ]);
            }
        }

        $this->command->info('AutoEcole-User relationships seeded successfully!');
    }
}
