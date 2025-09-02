<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\AutoEcole;
use App\Models\Student;
use App\Models\Dossier;
use App\Models\Exam;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;

class ExamTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $autoEcole;
    protected $dossier;
    protected $token;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a user
        $this->user = User::factory()->create();
        
        // Create an auto ecole
        $this->autoEcole = AutoEcole::factory()->create();
        
        // Associate user with auto ecole as owner with full permissions
        $this->autoEcole->users()->attach($this->user->id, [
            'role' => 'owner',
            'can_edit' => true,
            'can_delete' => true,
            'can_view_reports' => true,
            'assigned_at' => now(),
        ]);
        
        // Create a student
        $student = Student::factory()->create([
            'auto_ecole_id' => $this->autoEcole->id
        ]);
        
        // Create a dossier
        $this->dossier = Dossier::factory()->create([
            'student_id' => $student->id,
            'category' => 'B'
        ]);
        
        // Generate JWT token for the user
        $this->token = JWTAuth::fromUser($this->user);
    }

    /** @test */
    public function it_can_list_exams_for_a_dossier()
    {
        // Create some exams for the dossier
        Exam::factory()->count(3)->create([
            'dossier_id' => $this->dossier->id,
            'insert_user' => $this->user->name
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson("/api/exams?dossier_id={$this->dossier->id}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'date_exam',
                            'type_exam',
                            'n_serie',
                            'resultat',
                            'dossier_id',
                            'insert_user'
                        ]
                    ]
                ]);
    }

    /** @test */
    public function it_can_create_an_exam()
    {
        $examData = [
            'date_exam' => now()->addDays(7)->format('Y-m-d H:i:s'),
            'type_exam' => 'Code',
            'dossier_id' => $this->dossier->id
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/exams', $examData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'data' => [
                        'id',
                        'date_exam',
                        'type_exam',
                        'resultat',
                        'dossier_id',
                        'insert_user'
                    ]
                ]);

        $this->assertDatabaseHas('exams', [
            'dossier_id' => $this->dossier->id,
            'type_exam' => 'Code',
            'insert_user' => $this->user->name
        ]);
    }

    /** @test */
    public function it_can_show_an_exam()
    {
        $exam = Exam::factory()->create([
            'dossier_id' => $this->dossier->id,
            'insert_user' => $this->user->name
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson("/api/exams/{$exam->id}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'id',
                        'date_exam',
                        'type_exam',
                        'n_serie',
                        'resultat',
                        'dossier_id',
                        'insert_user'
                    ]
                ]);
    }

    /** @test */
    public function it_can_update_exam_result()
    {
        $exam = Exam::factory()->create([
            'dossier_id' => $this->dossier->id,
            'insert_user' => $this->user->name,
            'resultat' => '0'
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->putJson("/api/exams/{$exam->id}/result", [
            'resultat' => '2'
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'id',
                        'resultat'
                    ]
                ]);

        $this->assertDatabaseHas('exams', [
            'id' => $exam->id,
            'resultat' => '2'
        ]);
    }

    /** @test */
    public function it_can_delete_an_exam()
    {
        $exam = Exam::factory()->create([
            'dossier_id' => $this->dossier->id,
            'insert_user' => $this->user->name
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->deleteJson("/api/exams/{$exam->id}");

        $response->assertStatus(200);

        $this->assertDatabaseMissing('exams', ['id' => $exam->id]);
    }

    /** @test */
    public function it_can_get_exam_modal_data()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson("/api/dossiers/{$this->dossier->id}/exam-modal-data");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'dossier',
                        'exams',
                        'quota_info'
                    ]
                ]);
    }

    /** @test */
    public function it_can_get_next_n_serie()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/exams-next-n-serie');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'next_n_serie'
                    ]
                ]);
    }

    /** @test */
    public function it_can_check_quota()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/exams-quota-check?category=B');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'cars_quota',
                        'moniteurs_quota'
                    ]
                ]);
    }

    /** @test */
    public function it_validates_required_fields_when_creating_exam()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/exams', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['date_exam', 'type_exam', 'dossier_id']);
    }

    /** @test */
    public function it_validates_result_when_updating_exam()
    {
        $exam = Exam::factory()->create([
            'dossier_id' => $this->dossier->id,
            'insert_user' => $this->user->name
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->putJson("/api/exams/{$exam->id}/result", [
            'resultat' => 'invalid_result'
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['resultat']);
    }
}
