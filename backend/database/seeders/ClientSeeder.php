<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Opticien;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all opticien IDs
        $opticienIds = Opticien::pluck('id')->toArray();

        if (empty($opticienIds)) {
            // If no opticien exists, create one first
            $opticien = Opticien::factory()->create();
            $opticienIds = [$opticien->id];
        }

        // Create 20 sample clients
        for ($i = 0; $i < 20; $i++) {
            Client::factory()->create([
                'opticien_id' => $opticienIds[array_rand($opticienIds)]
            ]);
        }
    }
}
