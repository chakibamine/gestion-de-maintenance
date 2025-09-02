<?php

namespace Database\Seeders;

use App\Models\CommandeReglement;
use App\Models\Command;
use Illuminate\Database\Seeder;

class CommandeReglementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing commands to associate with reglements
        $commands = Command::all();
        
        if ($commands->isEmpty()) {
            $this->command->warn('No commands found. Please run CommandSeeder first.');
            return;
        }

        // Create reglements for each command
        foreach ($commands as $command) {
            // Create 1-3 reglements per command
            $numReglements = rand(1, 3);
            
            for ($i = 0; $i < $numReglements; $i++) {
                CommandeReglement::factory()->create([
                    'commande_id' => $command->id,
                    'montant' => $command->total_amount / $numReglements, // Split the total
                ]);
            }
        }

        $this->command->info('CommandeReglement records created successfully!');
    }
}
