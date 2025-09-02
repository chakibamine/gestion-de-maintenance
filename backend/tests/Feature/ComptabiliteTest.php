<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\AutoEcole;
use App\Models\Entrer;
use App\Models\Sortie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tymon\JWTAuth\Facades\JWTAuth;
use Carbon\Carbon;

class ComptabiliteTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $autoEcole;
    protected $token;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a user
        $this->user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Create an auto ecole
        $this->autoEcole = AutoEcole::factory()->create([
            'nom' => 'Test Auto Ecole',
            'address' => 'Test Address',
            'tel' => '123456789',
            'email' => 'autoecole@test.com',
        ]);

        // Attach user to auto ecole with owner role
        $this->autoEcole->users()->attach($this->user->id, [
            'role' => 'owner',
            'assigned_at' => now(),
        ]);

        // Generate JWT token
        $this->token = JWTAuth::fromUser($this->user);
    }

    /** @test */
    public function it_can_list_financial_transactions()
    {
        // Create some test data
        Entrer::factory()->count(3)->create();
        Sortie::factory()->count(2)->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get('/api/comptabilite');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'type',
                            'date_transaction',
                            'motif',
                            'montant',
                            'insert_user'
                        ]
                    ],
                    'pagination' => [
                        'current_page',
                        'per_page',
                        'total',
                        'last_page'
                    ]
                ]);
    }

    /** @test */
    public function it_can_filter_transactions_by_type()
    {
        // Create test data
        Entrer::factory()->count(3)->create();
        Sortie::factory()->count(2)->create();

        // Test filtering by entrees only
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get('/api/comptabilite?type=entrees');

        $response->assertStatus(200);
        $this->assertEquals(3, count($response->json('data')));

        // Test filtering by sorties only
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get('/api/comptabilite?type=sorties');

        $response->assertStatus(200);
        $this->assertEquals(2, count($response->json('data')));
    }

    /** @test */
    public function it_can_filter_transactions_by_year_and_month()
    {
        $currentYear = date('Y');
        $currentMonth = date('n');

        // Create entries for current month
        Entrer::factory()->forMonth($currentMonth, $currentYear)->count(3)->create();
        // Create entries for different month
        Entrer::factory()->forMonth($currentMonth == 1 ? 12 : $currentMonth - 1, $currentYear)->count(2)->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get("/api/comptabilite?type=entrees&year={$currentYear}&month={$currentMonth}");

        $response->assertStatus(200);
        $this->assertEquals(3, count($response->json('data')));
    }

    /** @test */
    public function it_can_search_transactions()
    {
        // Create test data with specific motifs
        Entrer::factory()->create(['motif' => 'Payment for driving lessons']);
        Entrer::factory()->create(['motif' => 'Registration fee']);
        Entrer::factory()->create(['motif' => 'Other income']);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get('/api/comptabilite?search=driving');

        $response->assertStatus(200);
        $this->assertEquals(1, count($response->json('data')));
    }

    /** @test */
    public function it_can_create_financial_entry()
    {
        $entryData = [
            'date_entrer' => now()->format('Y-m-d H:i:s'),
            'motif' => 'Payment for driving lessons',
            'montant' => 150.00,
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->post('/api/comptabilite/entrees', $entryData);

        $response->assertStatus(201)
                ->assertJson([
                    'message' => 'Entrée ajoutée avec succès'
                ])
                ->assertJsonStructure([
                    'data' => [
                        'id',
                        'date_entrer',
                        'motif',
                        'montant',
                        'date_entry',
                        'insert_user'
                    ]
                ]);

        $this->assertDatabaseHas('entres', [
            'motif' => 'Payment for driving lessons',
            'montant' => 150.00,
            'insert_user' => 'Test User'
        ]);
    }

    /** @test */
    public function it_can_create_financial_exit()
    {
        $exitData = [
            'date_sortie' => now()->format('Y-m-d H:i:s'),
            'motif' => 'Fuel expenses',
            'montant' => 75.50,
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->post('/api/comptabilite/sorties', $exitData);

        $response->assertStatus(201)
                ->assertJson([
                    'message' => 'Sortie ajoutée avec succès'
                ])
                ->assertJsonStructure([
                    'data' => [
                        'id',
                        'date_sortie',
                        'motif',
                        'montant',
                        'date_entry',
                        'insert_user'
                    ]
                ]);

        $this->assertDatabaseHas('sorties', [
            'motif' => 'Fuel expenses',
            'montant' => 75.50,
            'insert_user' => 'Test User'
        ]);
    }

    /** @test */
    public function it_validates_required_fields_for_entry()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->post('/api/comptabilite/entrees', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['date_entrer', 'motif', 'montant']);
    }

    /** @test */
    public function it_validates_required_fields_for_exit()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->post('/api/comptabilite/sorties', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['date_sortie', 'motif', 'montant']);
    }

    /** @test */
    public function it_validates_montant_is_positive()
    {
        $entryData = [
            'date_entrer' => now()->format('Y-m-d H:i:s'),
            'motif' => 'Test entry',
            'montant' => -50.00,
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->post('/api/comptabilite/entrees', $entryData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['montant']);
    }

    /** @test */
    public function it_can_show_financial_entry()
    {
        $entry = Entrer::factory()->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get("/api/comptabilite/entrees/{$entry->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'data' => [
                        'id' => $entry->id,
                        'motif' => $entry->motif,
                        'montant' => $entry->montant
                    ]
                ]);
    }

    /** @test */
    public function it_can_show_financial_exit()
    {
        $exit = Sortie::factory()->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get("/api/comptabilite/sorties/{$exit->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'data' => [
                        'id' => $exit->id,
                        'motif' => $exit->motif,
                        'montant' => $exit->montant
                    ]
                ]);
    }

    /** @test */
    public function it_returns_404_for_nonexistent_entry()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get('/api/comptabilite/entrees/99999');

        $response->assertStatus(404);
    }

    /** @test */
    public function it_returns_404_for_nonexistent_exit()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get('/api/comptabilite/sorties/99999');

        $response->assertStatus(404);
    }

    /** @test */
    public function it_can_update_financial_entry()
    {
        $entry = Entrer::factory()->create();
        $updateData = [
            'motif' => 'Updated payment reason',
            'montant' => 200.00,
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->put("/api/comptabilite/entrees/{$entry->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Entrée mise à jour avec succès'
                ]);

        $this->assertDatabaseHas('entres', [
            'id' => $entry->id,
            'motif' => 'Updated payment reason',
            'montant' => 200.00,
        ]);
    }

    /** @test */
    public function it_can_update_financial_exit()
    {
        $exit = Sortie::factory()->create();
        $updateData = [
            'motif' => 'Updated expense reason',
            'montant' => 100.00,
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->put("/api/comptabilite/sorties/{$exit->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Sortie mise à jour avec succès'
                ]);

        $this->assertDatabaseHas('sorties', [
            'id' => $exit->id,
            'motif' => 'Updated expense reason',
            'montant' => 100.00,
        ]);
    }

    /** @test */
    public function it_can_delete_financial_entry()
    {
        $entry = Entrer::factory()->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->delete("/api/comptabilite/entrees/{$entry->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Entrée supprimée avec succès'
                ]);

        $this->assertDatabaseMissing('entres', ['id' => $entry->id]);
    }

    /** @test */
    public function it_can_delete_financial_exit()
    {
        $exit = Sortie::factory()->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->delete("/api/comptabilite/sorties/{$exit->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Sortie supprimée avec succès'
                ]);

        $this->assertDatabaseMissing('sorties', ['id' => $exit->id]);
    }

    /** @test */
    public function it_can_get_financial_summary()
    {
        $currentYear = date('Y');
        $currentMonth = date('n');

        // Create entries and exits for current month
        Entrer::factory()->forMonth($currentMonth, $currentYear)->count(3)->create(['montant' => 100.00]);
        Sortie::factory()->forMonth($currentMonth, $currentYear)->count(2)->create(['montant' => 50.00]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get("/api/comptabilite/summary?year={$currentYear}&month={$currentMonth}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'period' => ['year', 'month', 'month_name'],
                        'total_entrees',
                        'total_sorties',
                        'balance',
                        'is_positive'
                    ]
                ]);

        $data = $response->json('data');
        $this->assertEquals(300.00, $data['total_entrees']);
        $this->assertEquals(100.00, $data['total_sorties']);
        $this->assertEquals(200.00, $data['balance']);
        $this->assertTrue($data['is_positive']);
    }

    /** @test */
    public function it_can_get_monthly_report()
    {
        $year = 2024;

        // Create some test data for different months
        Entrer::factory()->forMonth(1, $year)->create(['montant' => 100.00]);
        Entrer::factory()->forMonth(2, $year)->create(['montant' => 200.00]);
        Sortie::factory()->forMonth(1, $year)->create(['montant' => 50.00]);
        Sortie::factory()->forMonth(2, $year)->create(['montant' => 75.00]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get("/api/comptabilite/monthly-report?year={$year}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'year',
                        'monthly_data' => [
                            '*' => [
                                'month',
                                'month_name',
                                'entrees',
                                'sorties',
                                'balance',
                                'is_positive'
                            ]
                        ],
                        'yearly_totals' => [
                            'total_entrees',
                            'total_sorties',
                            'total_balance'
                        ]
                    ]
                ]);

        $data = $response->json('data');
        $this->assertEquals(12, count($data['monthly_data']));
        $this->assertEquals(300.00, $data['yearly_totals']['total_entrees']);
        $this->assertEquals(125.00, $data['yearly_totals']['total_sorties']);
    }

    /** @test */
    public function it_can_get_recent_transactions()
    {
        // Create test data
        Entrer::factory()->count(5)->create();
        Sortie::factory()->count(5)->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get('/api/comptabilite/recent-transactions');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'type',
                            'date_transaction',
                            'motif',
                            'montant'
                        ]
                    ]
                ]);

        $data = $response->json('data');
        $this->assertLessThanOrEqual(10, count($data));
    }

    /** @test */
    public function it_can_generate_receipt_for_entry()
    {
        $entry = Entrer::factory()->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->post('/api/comptabilite/generate-receipt', [
            'type' => 'entree',
            'id' => $entry->id
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'receipt_number',
                        'type',
                        'date',
                        'motif',
                        'montant',
                        'montant_text',
                        'insert_user',
                        'generated_at'
                    ]
                ]);

        $data = $response->json('data');
        $this->assertEquals('Reçu d\'entrée', $data['type']);
        $this->assertStringContainsString('REC-ENTREE-', $data['receipt_number']);
    }

    /** @test */
    public function it_can_generate_receipt_for_exit()
    {
        $exit = Sortie::factory()->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->post('/api/comptabilite/generate-receipt', [
            'type' => 'sortie',
            'id' => $exit->id
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'receipt_number',
                        'type',
                        'date',
                        'motif',
                        'montant',
                        'montant_text',
                        'insert_user',
                        'generated_at'
                    ]
                ]);

        $data = $response->json('data');
        $this->assertEquals('Reçu de sortie', $data['type']);
        $this->assertStringContainsString('REC-SORTIE-', $data['receipt_number']);
    }

    /** @test */
    public function it_validates_receipt_generation_parameters()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->post('/api/comptabilite/generate-receipt', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['type', 'id']);
    }

    /** @test */
    public function it_returns_404_for_nonexistent_receipt_transaction()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->post('/api/comptabilite/generate-receipt', [
            'type' => 'entree',
            'id' => 99999
        ]);

        $response->assertStatus(404);
    }

    /** @test */
    public function it_requires_authentication()
    {
        $response = $this->withHeaders([
            'Accept' => 'application/json',
        ])->get('/api/comptabilite');

        $response->assertStatus(401);
    }

    /** @test */
    public function it_requires_auto_ecole_access()
    {
        // Create a user without auto ecole access
        $userWithoutAccess = User::factory()->create();
        $token = JWTAuth::fromUser($userWithoutAccess);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->get('/api/comptabilite');

        $response->assertStatus(403);
    }
}
