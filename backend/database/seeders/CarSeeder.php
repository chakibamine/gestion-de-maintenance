<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Car;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first auto_ecole id or create one if none exists
        $autoEcoleId = \App\Models\AutoEcole::first()?->id ?? \App\Models\AutoEcole::factory()->create()->id;
        
        $cars = [
            [
                'matricule' => 'AB-123-CD',
                'name' => 'Toyota',
                'model' => 'Corolla',
                'category' => 'B',
                'autoecole_id' => $autoEcoleId
            ],
            [
                'matricule' => 'EF-456-GH',
                'name' => 'Honda',
                'model' => 'Civic',
                'category' => 'B',
                'autoecole_id' => $autoEcoleId
            ],
            [
                'matricule' => 'IJ-789-KL',
                'name' => 'Ford',
                'model' => 'Focus',
                'category' => 'B',
                'autoecole_id' => $autoEcoleId
            ],
            [
                'matricule' => 'MN-012-OP',
                'name' => 'Nissan',
                'model' => 'Sentra',
                'category' => 'B',
                'autoecole_id' => $autoEcoleId
            ],
            [
                'matricule' => 'QR-345-ST',
                'name' => 'Hyundai',
                'model' => 'Elantra',
                'category' => 'B',
                'autoecole_id' => $autoEcoleId
            ]
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
