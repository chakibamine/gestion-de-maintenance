<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\AutoEcole;
use App\Models\Student;
use App\Models\Dossier;
use App\Models\Cour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;

class CourTest extends TestCase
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

    public function test_it_can_list_courses()
    {
        // Create some courses
        Cour::factory()->count(3)->create([
            'dossier_id' => $this->dossier->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->get('/api/courses');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'data' => [
                        '*' => [
                            'id',
                            'date_cours',
                            'type_cours',
                            'dossier_id',
                            'date_insertion',
                            'insert_user'
                        ]
                    ],
                    'current_page',
                    'per_page',
                    'total'
                ],
                'message'
            ]);
    }

    public function test_it_can_create_course()
    {
        $courseData = [
            'date_cours' => now()->addDays(1)->toDateTimeString(),
            'type_cours' => 'Pratique',
            'dossier_id' => $this->dossier->id
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->post('/api/courses', $courseData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'id',
                    'date_cours',
                    'type_cours',
                    'dossier_id',
                    'date_insertion',
                    'insert_user'
                ],
                'message'
            ]);

        $this->assertDatabaseHas('cours', [
            'type_cours' => 'Pratique',
            'dossier_id' => $this->dossier->id,
            'insert_user' => $this->user->name
        ]);
    }

    public function test_it_can_show_course()
    {
        $course = Cour::factory()->create([
            'dossier_id' => $this->dossier->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->get("/api/courses/{$course->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'id',
                    'date_cours',
                    'type_cours',
                    'dossier_id',
                    'date_insertion',
                    'insert_user'
                ],
                'message'
            ]);
    }

    public function test_it_can_update_course()
    {
        $course = Cour::factory()->create([
            'dossier_id' => $this->dossier->id
        ]);

        $updateData = [
            'type_cours' => 'Théorique',
            'date_cours' => now()->addDays(2)->toDateTimeString()
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->put("/api/courses/{$course->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Course updated successfully'
            ]);

        $this->assertDatabaseHas('cours', [
            'id' => $course->id,
            'type_cours' => 'Théorique'
        ]);
    }

    public function test_it_can_delete_course()
    {
        $course = Cour::factory()->create([
            'dossier_id' => $this->dossier->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->delete("/api/courses/{$course->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Course deleted successfully'
            ]);

        $this->assertDatabaseMissing('cours', ['id' => $course->id]);
    }

    public function test_it_can_get_courses_by_dossier()
    {
        // Create courses for this dossier
        Cour::factory()->count(3)->create([
            'dossier_id' => $this->dossier->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->get("/api/dossiers/{$this->dossier->id}/courses");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => [
                        'id',
                        'date_cours',
                        'type_cours',
                        'dossier_id',
                        'date_insertion',
                        'insert_user'
                    ]
                ],
                'message'
            ]);

        $response->assertJsonCount(3, 'data');
    }

    public function test_it_can_get_course_statistics()
    {
        // Create courses of different types
        Cour::factory()->count(2)->create([
            'dossier_id' => $this->dossier->id,
            'type_cours' => 'Pratique'
        ]);

        Cour::factory()->count(3)->create([
            'dossier_id' => $this->dossier->id,
            'type_cours' => 'Théorique'
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->get("/api/dossiers/{$this->dossier->id}/course-stats");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'total_courses',
                    'courses_by_type',
                    'last_course'
                ],
                'message'
            ]);

        $response->assertJson([
            'data' => [
                'total_courses' => 5
            ]
        ]);
    }

    public function test_it_can_get_course_types()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->get('/api/course-types');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data',
                'message'
            ]);

        $response->assertJson([
            'data' => [
                'Théorique' => 'Théorique',
                'Pratique' => 'Pratique',
                'Code de la route' => 'Code de la route',
                'Manœuvre' => 'Manœuvre',
                'Circulation' => 'Circulation'
            ]
        ]);
    }

    public function test_it_can_bulk_create_courses()
    {
        $coursesData = [
            'dossier_id' => $this->dossier->id,
            'courses' => [
                [
                    'date_cours' => now()->addDays(1)->toDateTimeString(),
                    'type_cours' => 'Pratique'
                ],
                [
                    'date_cours' => now()->addDays(2)->toDateTimeString(),
                    'type_cours' => 'Théorique'
                ]
            ]
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->post('/api/courses-bulk', $coursesData);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => '2 courses created successfully'
            ]);

        $this->assertDatabaseCount('cours', 2);
    }

    public function test_it_validates_required_fields()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->post('/api/courses', []);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'success',
                'message',
                'errors' => [
                    'date_cours',
                    'type_cours',
                    'dossier_id'
                ]
            ]);
    }

    public function test_it_validates_course_type()
    {
        $courseData = [
            'date_cours' => now()->addDays(1)->toDateTimeString(),
            'type_cours' => 'Invalid Type',
            'dossier_id' => $this->dossier->id
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->post('/api/courses', $courseData);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'success',
                'message',
                'errors' => [
                    'type_cours'
                ]
            ]);
    }

    public function test_it_filters_courses_by_dossier_id()
    {
        // Create courses for different dossiers
        $dossier2 = Dossier::factory()->create([
            'student_id' => Student::factory()->create([
                'auto_ecole_id' => $this->autoEcole->id
            ])->id
        ]);

        Cour::factory()->create(['dossier_id' => $this->dossier->id]);
        Cour::factory()->create(['dossier_id' => $dossier2->id]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->get('/api/courses?dossier_id=' . $this->dossier->id);

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data.data');
    }

    public function test_it_filters_courses_by_type()
    {
        Cour::factory()->create([
            'dossier_id' => $this->dossier->id,
            'type_cours' => 'Pratique'
        ]);

        Cour::factory()->create([
            'dossier_id' => $this->dossier->id,
            'type_cours' => 'Théorique'
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->get('/api/courses?type_cours=Pratique');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data.data');
    }

    public function test_it_filters_courses_by_date_range()
    {
        $yesterday = now()->subDay();
        $tomorrow = now()->addDay();

        Cour::factory()->create([
            'dossier_id' => $this->dossier->id,
            'date_cours' => $yesterday
        ]);

        Cour::factory()->create([
            'dossier_id' => $this->dossier->id,
            'date_cours' => $tomorrow
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->get('/api/courses?date_from=' . now()->toDateString());

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data.data');
    }

    public function test_it_prevents_unauthorized_access()
    {
        // Create a course for a different auto ecole
        $otherAutoEcole = AutoEcole::factory()->create();
        $otherStudent = Student::factory()->create([
            'auto_ecole_id' => $otherAutoEcole->id
        ]);
        $otherDossier = Dossier::factory()->create([
            'student_id' => $otherStudent->id
        ]);
        $course = Cour::factory()->create([
            'dossier_id' => $otherDossier->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->get("/api/courses/{$course->id}");

        $response->assertStatus(403);
    }

    public function test_it_prevents_unauthorized_creation()
    {
        // Create a dossier for a different auto ecole
        $otherAutoEcole = AutoEcole::factory()->create();
        $otherStudent = Student::factory()->create([
            'auto_ecole_id' => $otherAutoEcole->id
        ]);
        $otherDossier = Dossier::factory()->create([
            'student_id' => $otherStudent->id
        ]);

        $courseData = [
            'date_cours' => now()->addDays(1)->toDateTimeString(),
            'type_cours' => 'Pratique',
            'dossier_id' => $otherDossier->id
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->post('/api/courses', $courseData);

        $response->assertStatus(403);
    }

    public function test_it_prevents_unauthorized_update()
    {
        // Create a course for a different auto ecole
        $otherAutoEcole = AutoEcole::factory()->create();
        $otherStudent = Student::factory()->create([
            'auto_ecole_id' => $otherAutoEcole->id
        ]);
        $otherDossier = Dossier::factory()->create([
            'student_id' => $otherStudent->id
        ]);
        $course = Cour::factory()->create([
            'dossier_id' => $otherDossier->id
        ]);

        $updateData = [
            'type_cours' => 'Théorique'
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->put("/api/courses/{$course->id}", $updateData);

        $response->assertStatus(403);
    }

    public function test_it_prevents_unauthorized_deletion()
    {
        // Create a course for a different auto ecole
        $otherAutoEcole = AutoEcole::factory()->create();
        $otherStudent = Student::factory()->create([
            'auto_ecole_id' => $otherAutoEcole->id
        ]);
        $otherDossier = Dossier::factory()->create([
            'student_id' => $otherStudent->id
        ]);
        $course = Cour::factory()->create([
            'dossier_id' => $otherDossier->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->delete("/api/courses/{$course->id}");

        $response->assertStatus(403);
    }
}
