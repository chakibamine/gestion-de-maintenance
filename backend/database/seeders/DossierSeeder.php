<?php

namespace Database\Seeders;

use App\Models\Dossier;
use App\Models\Client;
use App\Models\Opticien;
use Illuminate\Database\Seeder;

class DossierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing opticien IDs
        $opticienIds = Opticien::pluck('id')->toArray();
        
        if (empty($opticienIds)) {
            $this->command->info('No opticien found. Please run OpticienSeeder first.');
            return;
        }

        // Get existing client IDs
        $clientIds = Client::pluck('id')->toArray();
        
        if (empty($clientIds)) {
            $this->command->info('No clients found. Please run ClientSeeder first.');
            return;
        }

        // Create dossiers for each client
        foreach ($clientIds as $clientId) {
            // Get the client to find their opticien_id
            $client = Client::find($clientId);
            if (!$client) continue;

            // Create 1-3 dossiers per client
            $numDossiers = rand(1, 3);
            
            for ($i = 0; $i < $numDossiers; $i++) {
                Dossier::factory()->create([
                    'client_id' => $clientId,
                    'opticien_id' => $client->opticien_id,
                ]);
            }
        }

        $this->command->info('Dossiers seeded successfully!');
    }
}
