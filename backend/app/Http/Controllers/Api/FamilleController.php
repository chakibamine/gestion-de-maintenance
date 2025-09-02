<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Famille;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FamilleController extends Controller
{
    /**
     * Display a listing of equipment families.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Famille::with(['equipements']);

            // Apply filters
            if ($request->has('categorie')) {
                $query->where('CATEGORIE', $request->categorie);
            }

            if ($request->has('criticite')) {
                $query->where('CRITICITE', $request->criticite);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('DESC_FAM', 'like', "%{$search}%")
                      ->orWhere('CODE_FAM', 'like', "%{$search}%")
                      ->orWhere('CATEGORIE', 'like', "%{$search}%");
                });
            }

            $families = $query->orderBy('DESC_FAM')->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $families,
                'message' => 'Familles retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving families: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created equipment family.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'CODE_FAM' => 'required|string|max:10|unique:famille,CODE_FAM',
                'DESC_FAM' => 'required|string|max:255',
                'CATEGORIE' => 'required|string|max:100',
                'CRITICITE' => 'required|integer|between:1,5',
                'OBSERVATIONS' => 'nullable|string|max:500'
            ]);

            $family = Famille::create($validated);

            $family->load(['equipements']);

            return response()->json([
                'success' => true,
                'message' => 'Famille d\'équipement créée avec succès',
                'data' => $family
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la famille d\'équipement',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified equipment family.
     */
    public function show(Famille $famille): JsonResponse
    {
        $famille->load(['equipements']);

        return response()->json([
            'success' => true,
            'data' => $famille
        ]);
    }

    /**
     * Update the specified equipment family.
     */
    public function update(Request $request, Famille $famille): JsonResponse
    {
        try {
            $validated = $request->validate([
                'DESC_FAM' => 'sometimes|string|max:255',
                'CATEGORIE' => 'sometimes|string|max:100',
                'CRITICITE' => 'sometimes|integer|between:1,5',
                'OBSERVATIONS' => 'nullable|string|max:500'
            ]);

            $famille->update($validated);

            $famille->load(['equipements']);

            return response()->json([
                'success' => true,
                'message' => 'Famille d\'équipement mise à jour avec succès',
                'data' => $famille
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la famille d\'équipement',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified equipment family.
     */
    public function destroy(Famille $famille): JsonResponse
    {
        try {
            $famille->delete();

            return response()->json([
                'success' => true,
                'message' => 'Famille d\'équipement supprimée avec succès avec suppression en cascade de tous les équipements associés'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la famille d\'équipement',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get families by category.
     */
    public function getByCategory(string $category): JsonResponse
    {
        $families = Famille::where('CATEGORIE', $category)
            ->with(['equipements'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $families
        ]);
    }

    /**
     * Get families by criticality.
     */
    public function getByCriticality(string $criticality): JsonResponse
    {
        $families = Famille::where('CRITICITE', $criticality)
            ->with(['equipements'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $families
        ]);
    }

    /**
     * Get family statistics.
     */
    public function getStats(): JsonResponse
    {
        $stats = [
            'total' => Famille::count(),
            'by_criticite' => [
                'low' => Famille::where('CRITICITE', 1)->count(),
                'medium' => Famille::where('CRITICITE', 2)->count(),
                'high' => Famille::where('CRITICITE', 3)->count(),
                'critical' => Famille::where('CRITICITE', 4)->count(),
                'very_critical' => Famille::where('CRITICITE', 5)->count()
            ],
            'by_categorie' => Famille::select('CATEGORIE', DB::raw('count(*) as count'))
                ->groupBy('CATEGORIE')
                ->pluck('count', 'CATEGORIE')
                ->toArray()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get maintenance frequency for a family.
     */
    public function getMaintenanceFrequency(Famille $famille): JsonResponse
    {
        $frequency = $famille->getMaintenanceFrequency();

        return response()->json([
            'success' => true,
            'data' => $frequency
        ]);
    }

    /**
     * Get recommended maintenance interval for a family.
     */
    public function getRecommendedMaintenanceInterval(Famille $famille): JsonResponse
    {
        $interval = $famille->getRecommendedMaintenanceInterval();

        return response()->json([
            'success' => true,
            'data' => $interval
        ]);
    }

    /**
     * Upload familles from Excel/CSV file.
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
            Log::error('Famille upload error: ' . $e->getMessage());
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
        Log::info('Famille CSV Headers:', $headers);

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
                    Log::info("Famille Row $rowNumber:", $row);
                }

                // Map CSV columns to database columns
                $familleData = [
                    'CODE_FAM' => trim($row[0] ?? ''), // Code famille
                    'DESC_FAM' => trim($row[1] ?? ''), // Description famille
                    'CATEGORIE' => trim($row[2] ?? ''), // Catégorie
                    'CRITICITE' => $this->mapCriticite($row[3] ?? '1'), // Criticité
                    'OBSERVATIONS' => trim($row[4] ?? '') ?: null, // Observations
                ];

                // Validate required fields
                if (empty($familleData['CODE_FAM']) || empty($familleData['DESC_FAM']) || 
                    empty($familleData['CATEGORIE'])) {
                    $errors[] = "Ligne $rowNumber: Code famille, Description et Catégorie sont requis";
                    continue;
                }

                // Check if famille exists
                $existingFamille = Famille::where('CODE_FAM', $familleData['CODE_FAM'])->first();

                if ($existingFamille) {
                    // Update existing famille
                    $existingFamille->update($familleData);
                    $updated++;
                } else {
                    // Create new famille
                    Famille::create($familleData);
                    $imported++;
                }
            }

            fclose($handle);
            
            // Log summary for debugging
            Log::info("Famille CSV import summary: imported=$imported, updated=$updated, errors=" . count($errors));
            
            // Check if any data was actually processed
            if ($imported === 0 && $updated === 0) {
                Log::warning("Famille CSV import: No data was imported. All rows failed validation.");
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune donnée importée. Vérifiez le format du fichier CSV.',
                    'data' => [
                        'imported' => $imported,
                        'updated' => $updated,
                        'errors' => $errors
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
            Log::error('Famille CSV processing error: ' . $e->getMessage(), [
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
