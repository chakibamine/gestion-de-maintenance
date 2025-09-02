<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\AutoEcole;
use App\Models\User;

class StudentSeeder extends Seeder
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
            $this->command->info('No auto ecoles or users found. Please run AutoEcoleSeeder and UserSeeder first.');
            return;
        }

        // Create sample students
        $studentsData = [
            [
                'auto_ecole_id' => $autoEcoles->first()->id,
                'gender' => 'male',
                'cin' => 'AB12345678',
                'firstname' => 'Ahmed',
                'lastname' => 'Benali',
                'date_birth' => '1995-03-15',
                'place_birth' => 'Casablanca',
                'address' => '123 Rue Hassan II, Casablanca',
                'city' => 'Casablanca',
                'phone' => '0612345678',
                'a_firstname' => 'أحمد',
                'a_lastname' => 'بن علي',
                'a_place_birth' => 'الدار البيضاء',
                'a_address' => '123 شارع الحسن الثاني، الدار البيضاء',
                'reg_date' => now()->subMonths(2),
                'insert_user' => $users->first()->name, // Store user name instead of user ID
            ],
            [
                'auto_ecole_id' => $autoEcoles->first()->id,
                'gender' => 'female',
                'cin' => 'CD87654321',
                'firstname' => 'Fatima',
                'lastname' => 'Zahra',
                'date_birth' => '1998-07-22',
                'place_birth' => 'Rabat',
                'address' => '456 Avenue Mohammed V, Rabat',
                'city' => 'Rabat',
                'phone' => '0687654321',
                'a_firstname' => 'فاطمة',
                'a_lastname' => 'الزهراء',
                'a_place_birth' => 'الرباط',
                'a_address' => '456 شارع محمد الخامس، الرباط',
                'reg_date' => now()->subMonth(),
                'insert_user' => $users->first()->name, // Store user name instead of user ID
            ],
            [
                'auto_ecole_id' => $autoEcoles->first()->id,
                'gender' => 'male',
                'cin' => 'EF11223344',
                'firstname' => 'Youssef',
                'lastname' => 'Alaoui',
                'date_birth' => '1993-11-08',
                'place_birth' => 'Fes',
                'address' => '789 Rue Taza, Fes',
                'city' => 'Fes',
                'phone' => '0611223344',
                'a_firstname' => 'يوسف',
                'a_lastname' => 'العلوي',
                'a_place_birth' => 'فاس',
                'a_address' => '789 شارع تازة، فاس',
                'reg_date' => now()->subWeeks(2),
                'insert_user' => $users->first()->name, // Store user name instead of user ID
            ],
        ];

        foreach ($studentsData as $studentData) {
            Student::create($studentData);
        }

        // Create additional random students using factory
        if ($autoEcoles->count() > 1) {
            $secondAutoEcole = $autoEcoles->get(1);
            $secondUser = $users->count() > 1 ? $users->get(1) : $users->first();

            Student::factory(5)->create([
                'auto_ecole_id' => $secondAutoEcole->id,
                'insert_user' => $secondUser->name,
            ]);
        }

        $this->command->info('Students seeded successfully!');
    }
}
