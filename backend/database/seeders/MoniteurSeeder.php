<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Moniteur;

class MoniteurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first auto_ecole id or create one if none exists
        $autoEcoleId = \App\Models\AutoEcole::first()?->id ?? \App\Models\AutoEcole::factory()->create()->id;
        
        $moniteurs = [
            [
                'name' => 'Ahmed Benali',
                'cin' => 'AB12345678',
                'n_permit' => 'PERMIT-0001',
                'categorie_permit' => 'B',
                'n_carte_moniteur' => 'MON-0001',
                'categorie_carte_moniteur' => 'B',
                'autoecole_id' => $autoEcoleId
            ],
            [
                'name' => 'Fatima Zahra',
                'cin' => 'AB87654321',
                'n_permit' => 'PERMIT-0002',
                'categorie_permit' => 'B',
                'n_carte_moniteur' => 'MON-0002',
                'categorie_carte_moniteur' => 'B',
                'autoecole_id' => $autoEcoleId
            ],
            [
                'name' => 'Mohammed Alami',
                'cin' => 'AB11223344',
                'n_permit' => 'PERMIT-0003',
                'categorie_permit' => 'C',
                'n_carte_moniteur' => 'MON-0003',
                'categorie_carte_moniteur' => 'C',
                'autoecole_id' => $autoEcoleId
            ],
            [
                'name' => 'Amina Tazi',
                'cin' => 'AB55667788',
                'n_permit' => 'PERMIT-0004',
                'categorie_permit' => 'B',
                'n_carte_moniteur' => 'MON-0004',
                'categorie_carte_moniteur' => 'B',
                'autoecole_id' => $autoEcoleId
            ],
            [
                'name' => 'Hassan El Fassi',
                'cin' => 'AB99887766',
                'n_permit' => 'PERMIT-0005',
                'categorie_permit' => 'D',
                'n_carte_moniteur' => 'MON-0005',
                'categorie_carte_moniteur' => 'D',
                'autoecole_id' => $autoEcoleId
            ]
        ];

        foreach ($moniteurs as $moniteur) {
            Moniteur::create($moniteur);
        }
    }
}
