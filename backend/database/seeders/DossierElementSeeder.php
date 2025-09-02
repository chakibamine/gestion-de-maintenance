<?php

namespace Database\Seeders;

use App\Models\DossierElement;
use App\Models\Dossier;
use Illuminate\Database\Seeder;

class DossierElementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing dossier IDs
        $dossierIds = Dossier::pluck('id')->toArray();
        
        if (empty($dossierIds)) {
            $this->command->info('No dossiers found. Please run DossierSeeder first.');
            return;
        }

        // Create elements for each dossier
        foreach ($dossierIds as $dossierId) {
            // Create 1-3 elements per dossier
            $numElements = rand(1, 3);
            
            for ($i = 0; $i < $numElements; $i++) {
                DossierElement::factory()->create([
                    'dossier_id' => $dossierId,
                ]);
            }
        }

        $this->command->info('Dossier elements seeded successfully!');
    }
}
