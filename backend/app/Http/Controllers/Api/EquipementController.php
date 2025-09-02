<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipement;
use App\Models\Atelier;
use App\Models\Famille;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EquipementController extends Controller
{
    /**
     * Display a listing of equipment
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Equipement::select('CODE_BAR', 'DESC_EQUI', 'CODE_A', 'CODE_FAM', 'DATE_ACQUISITION', 'DATE_MISE_SERVICE', 'PRIX_ACQUISITION', 'ETAT_FONCTIONNEMENT', 'CRITICITE', 'FABRICANT', 'MODELE', 'NUMERO_SERIE');

            // Apply filters
            if ($request->has('atelier')) {
                $query->byAtelier($request->atelier);
            }

            if ($request->has('famille')) {
                $query->byFamille($request->famille);
            }

            if ($request->has('criticite')) {
                $query->byCriticite($request->criticite);
            }

            if ($request->has('etat')) {
                $query->byEtat($request->etat);
            }

            if ($request->has('fabricant')) {
                $query->byFabricant($request->fabricant);
            }

            // Apply search
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('DESC_EQUI', 'like', "%{$search}%")
                      ->orWhere('CODE_BAR', 'like', "%{$search}%")
                      ->orWhere('FABRICANT', 'like', "%{$search}%")
                      ->orWhere('MODELE', 'like', "%{$search}%");
                });
            }

            $equipements = $query->orderBy('DESC_EQUI')->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $equipements,
                'message' => 'Equipment retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving equipment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created equipment
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'CODE_BAR' => 'required|string|unique:equipement,CODE_BAR',
                'DESC_EQUI' => 'required|string|max:255',
                'CODE_A' => 'required|string|exists:atelier,CODE_AT',
                'CODE_FAM' => 'required|string|exists:famille,CODE_FAM',
                'DATE_ACQUISITION' => 'required|date',
                'DATE_MISE_SERVICE' => 'required|date|after_or_equal:DATE_ACQUISITION',
                'PRIX_ACQUISITION' => 'required|numeric|min:0',
                'ETAT_FONCTIONNEMENT' => 'required|in:F,NF,M,H',
                'CRITICITE' => 'required|integer|between:1,4',
                'FABRICANT' => 'required|string|max:100',
                'MODELE' => 'required|string|max:100',
                'NUMERO_SERIE' => 'nullable|string|max:100'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $equipement = Equipement::create($request->all());

            return response()->json([
                'success' => true,
                'data' => $equipement->load(['atelier', 'famille', 'zone']),
                'message' => 'Equipment created successfully'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating equipment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified equipment
     */
    public function show(string $id): JsonResponse
    {
        try {
            $equipement = Equipement::with(['atelier', 'famille', 'zone', 'ots', 'interventions'])
                    ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $equipement,
                'message' => 'Equipment retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Equipment not found'
            ], 404);
        }
    }

    /**
     * Update the specified equipment
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $equipement = Equipement::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'DESC_EQUI' => 'sometimes|string|max:255',
                'CODE_A' => 'sometimes|string|exists:atelier,CODE_AT',
                'CODE_FAM' => 'sometimes|string|exists:famille,CODE_FAM',
                'DATE_ACQUISITION' => 'sometimes|date',
                'DATE_MISE_SERVICE' => 'sometimes|date',
                'PRIX_ACQUISITION' => 'sometimes|numeric|min:0',
                'ETAT_FONCTIONNEMENT' => 'sometimes|in:F,NF,M,H',
                'CRITICITE' => 'sometimes|integer|between:1,4',
                'FABRICANT' => 'sometimes|string|max:100',
                'MODELE' => 'sometimes|string|max:100',
                'NUMERO_SERIE' => 'nullable|string|max:100'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $equipement->update($request->all());

            return response()->json([
                'success' => true,
                'data' => $equipement->load(['atelier', 'famille', 'zone']),
                'message' => 'Equipment updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating equipment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified equipment
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $equipement = Equipement::findOrFail($id);

            // Check if equipment has active maintenance orders (only pending orders can be deleted)
            if ($equipement->ots()->whereIn('ETAT', ['C'])->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete equipment with maintenance orders in progress. Only pending orders can be deleted.'
                ], 400);
            }

            $equipement->delete();

            return response()->json([
                'success' => true,
                'message' => 'Equipment deleted successfully with cascade deletion of all related maintenance orders'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting equipment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get equipment statistics
     */
    public function statistics(): JsonResponse
    {
        try {
            $stats = [
                'total' => Equipement::count(),
                'functional' => Equipement::byEtat('F')->count(),
                'non_functional' => Equipement::byEtat('NF')->count(),
                'maintenance' => Equipement::byEtat('M')->count(),
                'hors_service' => Equipement::byEtat('H')->count(),
                'by_criticite' => [
                    'low' => Equipement::byCriticite(1)->count(),
                    'medium' => Equipement::byCriticite(2)->count(),
                    'high' => Equipement::byCriticite(3)->count(),
                    'critical' => Equipement::byCriticite(4)->count()
                ],
                'average_age' => Equipement::avg(DB::raw('EXTRACT(YEAR FROM SYSDATE) - EXTRACT(YEAR FROM DATE_ACQUISITION)')) ?? 0,
                'total_value' => Equipement::sum('PRIX_ACQUISITION')
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Equipment statistics retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving equipment statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get equipment by zone
     */
    public function byZone(string $zoneCode): JsonResponse
    {
        try {
            $equipements = Equipement::with(['atelier', 'famille'])
                    ->whereHas('atelier', function ($query) use ($zoneCode) {
                        $query->where('CODE_ZONE', $zoneCode);
                    })
                    ->get();

            return response()->json([
                'success' => true,
                'data' => $equipements,
                'message' => 'Equipment by zone retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving equipment by zone: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get equipment maintenance history
     */
    public function maintenanceHistory(string $id): JsonResponse
    {
        try {
            $equipement = Equipement::with(['ots' => function ($query) {
                $query->orderBy('DATE_DEBUT', 'desc');
            }])->findOrFail($id);

            $history = $equipement->ots->map(function ($ot) {
                return [
                    'n_ot' => $ot->N_OT,
                    'description' => $ot->DESC_OT,
                    'status' => $ot->status_text,
                    'priority' => $ot->priority_text,
                    'start_date' => $ot->DATE_DEBUT,
                    'end_date' => $ot->OT->DATE_FIN,
                    'downtime' => $ot->TEMPS_ARRET,
                    'production_loss' => $ot->PERTE_PRO
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'equipement' => $equipement->DESC_EQUI,
                    'history' => $history
                ],
                'message' => 'Maintenance history retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving maintenance history: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get equipment availability
     */
    public function availability(string $id): JsonResponse
    {
        try {
            $equipement = Equipement::findOrFail($id);

            $availability = $equipement->calculateAvailability();
            $nextMaintenance = $equipement->getNextMaintenanceDate();

            return response()->json([
                'success' => true,
                'data' => [
                    'equipement' => $equipement->DESC_EQUI,
                    'availability' => round($availability, 2),
                    'next_maintenance' => $nextMaintenance,
                    'is_functional' => $equipement->isFunctional(),
                    'is_critical' => $equipement->isCritical(),
                    'maintenance_count' => $equipement->maintenance_count
                ],
                'message' => 'Equipment availability retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving equipment availability: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update equipment status
     */
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        try {
            $equipement = Equipement::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'ETAT_FONCTIONNEMENT' => 'required|in:F,NF,M,H'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $equipement->update(['ETAT_FONCTIONNEMENT' => $request->ETAT_FONCTIONNEMENT]);

            return response()->json([
                'success' => true,
                'data' => $equipement->load(['atelier', 'famille', 'zone']),
                'message' => 'Equipment status updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating equipment status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload equipments from Excel/CSV file.
     */
    public function uploadExcel(Request $request): JsonResponse
    {
        try {
            // Validate the uploaded file - accepts Excel and CSV files
            $request->validate([
                'excel_file' => 'required|file|mimes:csv,xlsx,xls|max:10240' // 10MB max
            ]);

            $file = $request->file('excel_file');
            $fileExtension = strtolower($file->getClientOriginalExtension());
            
            // Handle different file types
            if ($fileExtension === 'csv') {
                return $this->processCSVFile($file);
            } else {
                return $this->processExcelFile($file);
            }
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation: ' . implode(', ', $e->errors()['excel_file'] ?? []),
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Equipment upload error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du traitement du fichier: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process CSV file
     */
    private function processCSVFile($file): JsonResponse
    {
        // Read CSV file directly
        $handle = fopen($file->getPathname(), 'r');
        if (!$handle) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible d\'ouvrir le fichier CSV'
            ], 400);
        }

        // Read headers
        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            return response()->json([
                'success' => false,
                'message' => 'Le fichier CSV est vide ou ne contient pas d\'en-têtes'
            ], 400);
        }
        
        // Log headers for debugging
        Log::info('Equipment CSV Headers:', $headers);

        $imported = 0;
        $updated = 0;
        $errors = [];
        $rowNumber = 1;

        DB::beginTransaction();

        try {
            while (($row = fgetcsv($handle)) !== false) {
                $rowNumber++;
                
                // Skip empty rows
                if (empty($row[0]) && empty($row[1])) {
                    continue;
                }
                
                // Log first few rows for debugging
                if ($rowNumber <= 3) {
                    Log::info("Equipment Row $rowNumber:", $row);
                }

                // Map CSV columns to database columns
                $equipmentData = [
                    'CODE_BAR' => trim($row[0] ?? ''), // Code barre
                    'DESC_EQUI' => trim($row[1] ?? ''), // Description équipement
                    'CODE_A' => trim($row[2] ?? ''), // Code atelier
                    'CODE_FAM' => trim($row[3] ?? ''), // Code famille
                    'DATE_ACQUISITION' => trim($row[4] ?? ''), // Date acquisition
                    'DATE_MISE_SERVICE' => trim($row[5] ?? ''), // Date mise en service
                    'PRIX_ACQUISITION' => $this->mapPrixAcquisition($row[6] ?? ''), // Prix acquisition
                    'ETAT_FONCTIONNEMENT' => trim($row[7] ?? 'F'), // État fonctionnement
                    'CRITICITE' => $this->mapCriticite($row[8] ?? '1'), // Criticité
                    'FABRICANT' => trim($row[9] ?? ''), // Fabricant
                    'MODELE' => trim($row[10] ?? ''), // Modèle
                    'NUMERO_SERIE' => trim($row[11] ?? '') ?: null, // Numéro série
                ];

                // Validate required fields
                if (empty($equipmentData['CODE_BAR']) || empty($equipmentData['DESC_EQUI']) || 
                    empty($equipmentData['CODE_A']) || empty($equipmentData['CODE_FAM'])) {
                    $errors[] = "Ligne $rowNumber: Code barre, Description, Code atelier et Code famille sont requis";
                    continue;
                }

                // Check if atelier exists
                $atelierExists = DB::table('atelier')->where('CODE_AT', $equipmentData['CODE_A'])->exists();
                if (!$atelierExists) {
                    $errors[] = "Ligne $rowNumber: Atelier '{$equipmentData['CODE_A']}' n'existe pas";
                    Log::warning("Equipment import: Atelier '{$equipmentData['CODE_A']}' not found for row $rowNumber");
                    continue;
                }

                // Check if famille exists
                $familleExists = DB::table('famille')->where('CODE_FAM', $equipmentData['CODE_FAM'])->exists();
                if (!$familleExists) {
                    $errors[] = "Ligne $rowNumber: Famille '{$equipmentData['CODE_FAM']}' n'existe pas";
                    Log::warning("Equipment import: Famille '{$equipmentData['CODE_FAM']}' not found for row $rowNumber");
                    continue;
                }

                // Check if equipment exists
                $existingEquipment = Equipement::where('CODE_BAR', $equipmentData['CODE_BAR'])->first();

                if ($existingEquipment) {
                    // Update existing equipment
                    $existingEquipment->update($equipmentData);
                    $updated++;
                } else {
                    // Create new equipment
                    Equipement::create($equipmentData);
                    $imported++;
                }
            }

            fclose($handle);
            
            // Log summary for debugging
            Log::info("Equipment CSV import summary: imported=$imported, updated=$updated, errors=" . count($errors));
            
            // Check if any data was actually processed
            if ($imported === 0 && $updated === 0) {
                Log::warning("Equipment CSV import: No data was imported. All rows failed validation.");
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune donnée importée. Vérifiez que les ateliers et familles référencés existent dans la base de données.',
                    'data' => [
                        'imported' => $imported,
                        'updated' => $updated,
                        'errors' => $errors,
                        'suggestion' => 'Importez d\'abord les ateliers et familles, puis réessayez l\'import des équipements.'
                    ]
                ], 400);
            }
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Import CSV réussi',
                'data' => [
                    'imported' => $imported,
                    'updated' => $updated,
                    'errors' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            fclose($handle);
            DB::rollBack();
            Log::error('Equipment CSV processing error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du traitement CSV: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process Excel file (XLSX/XLS)
     */
    private function processExcelFile($file): JsonResponse
    {
        // For now, provide helpful guidance for Excel files
        return response()->json([
            'success' => false,
            'message' => 'Fichier Excel détecté. Pour l\'instant, veuillez sauvegarder votre fichier Excel au format CSV (Fichier → Enregistrer sous → Type: CSV UTF-8) et réessayer.',
            'file_type' => 'excel',
            'suggestion' => 'Sauvegardez en CSV depuis Excel'
        ], 400);
    }

    /**
     * Map price acquisition text to numeric value.
     */
    private function mapPrixAcquisition(string $prix): float
    {
        $prix = strtolower(trim($prix));
        
        // Handle empty or invalid price
        if (empty($prix) || $prix === '0') {
            return 0.0;
        }
        
        // Extract numeric value from price strings like "150000.00" or "150000"
        if (preg_match('/(\d+(?:\.\d+)?)/', $prix, $matches)) {
            return (float) $matches[1];
        }
        
        return 0.0; // Default to 0 if no numeric value found
    }

    /**
     * Map criticality text to numeric value.
     */
    private function mapCriticite(string $criticite): int
    {
        $criticite = strtolower(trim($criticite));
        
        // Handle empty or invalid criticality
        if (empty($criticite) || $criticite === '0') {
            return 1;
        }
        
        // Extract numeric value from criticality strings like "3" or "3"
        if (preg_match('/(\d+)/', $criticite, $matches)) {
            $value = (int) $matches[1];
            // Ensure criticality is between 1 and 5
            return max(1, min(5, $value));
        }
        
        return 1; // Default to 1 if no numeric value found
    }
}
