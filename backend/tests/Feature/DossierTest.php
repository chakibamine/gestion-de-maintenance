<?php

namespace Tests\Feature;

use App\Models\Dossier;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DossierTest extends TestCase
{
    use RefreshDatabase;

    public function test_dossier_creation()
    {
        // Create a user and student
        $user = User::factory()->create();
        $student = Student::factory()->create();
        
        // Create a dossier
        $dossier = Dossier::factory()->create([
            'student_id' => $student->id,
            'insert_user' => $user->name,
        ]);
        
        // Assert the dossier was created
        $this->assertDatabaseHas('dossier', [
            'id' => $dossier->id,
            'student_id' => $student->id,
            'insert_user' => $user->name,
        ]);
        
        // Assert the relationship works
        $this->assertEquals($student->id, $dossier->student->id);
        $this->assertTrue($student->dossiers->contains($dossier));
    }

    public function test_student_has_many_dossiers()
    {
        $student = Student::factory()->create();
        $dossiers = Dossier::factory(3)->create([
            'student_id' => $student->id,
        ]);
        
        $this->assertEquals(3, $student->dossiers->count());
        $this->assertTrue($student->dossiers->contains($dossiers->first()));
    }
}
