<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MaintenanceUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a superuser for testing
        $superuser = User::create([
            'name' => 'Maintenance Admin',
            'email' => 'admin@maintenance.com',
            'password' => Hash::make('password123'),
            'is_superuser' => true,
        ]);

        // Create a maintenance manager
        $manager = User::create([
            'name' => 'Maintenance Manager',
            'email' => 'manager@maintenance.com',
            'password' => Hash::make('password123'),
            'is_superuser' => false,
        ]);

        // Create a maintenance technician
        $technician = User::create([
            'name' => 'Maintenance Technician',
            'email' => 'tech@maintenance.com',
            'password' => Hash::make('password123'),
            'is_superuser' => false,
        ]);

        // Create a maintenance viewer
        $viewer = User::create([
            'name' => 'Maintenance Viewer',
            'email' => 'viewer@maintenance.com',
            'password' => Hash::make('password123'),
            'is_superuser' => false,
        ]);

        $this->command->info('Maintenance test users created successfully!');
        $this->command->info('Superuser: admin@maintenance.com / password123');
        $this->command->info('Manager: manager@maintenance.com / password123');
        $this->command->info('Technician: tech@maintenance.com / password123');
        $this->command->info('Viewer: viewer@maintenance.com / password123');
    }
}
