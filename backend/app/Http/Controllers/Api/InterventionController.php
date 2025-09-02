<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Intervention;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class InterventionController extends Controller
{
    /**
     * Display a listing of interventions.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Intervention::with(['ots.equipement', 'employes']);

        // Apply filters
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('difficulte')) {
            $query->where('difficulte', $request->difficulte);
        }

        if ($request->has('duree_min')) {
            $query->where('duree', '>=', $request->duree_min);
        }

        if ($request->has('duree_max')) {
            $query->where('duree', '<=', $request->duree_max);
        }

        $interventions = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $interventions
        ]);
    }

    /**
     * Store a newly created intervention.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'type' => 'required|in:preventive,corrective,urgente',
                'description' => 'required|string|max:1000',
                'difficulte' => 'required|in:facile,moyenne,difficile',
                'duree' => 'required|integer|min:1',
                'cout_materiel' => 'nullable|numeric|min:0',
                'cout_main_oeuvre' => 'nullable|numeric|min:0',
                'date_debut' => 'required|date',
                'date_fin' => 'nullable|date|after:date_debut',
                'statut' => 'required|in:planifiee,en_cours,terminee,annulee',
                'priorite' => 'required|in:basse,moyenne,haute,urgente',
                'equipement_ids' => 'nullable|array',
                'equipement_ids.*' => 'exists:equipement,id',
                'employe_ids' => 'nullable|array',
                'employe_ids.*' => 'exists:employes,id'
            ]);

            $intervention = Intervention::create($validated);

            // Note: Equipment is linked to interventions through OT (maintenance orders)
            // Equipment IDs should be handled when creating OT records
            if (isset($validated['employe_ids'])) {
                $intervention->employes()->attach($validated['employe_ids']);
            }

            $intervention->load(['ots', 'employes']);

            return response()->json([
                'success' => true,
                'message' => 'Intervention créée avec succès',
                'data' => $intervention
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
                'message' => 'Erreur lors de la création de l\'intervention',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified intervention.
     */
    public function show(Intervention $intervention): JsonResponse
    {
        $intervention->load(['ots.equipement', 'employes']);

        return response()->json([
            'success' => true,
            'data' => $intervention
        ]);
    }

    /**
     * Update the specified intervention.
     */
    public function update(Request $request, Intervention $intervention): JsonResponse
    {
        try {
            $validated = $request->validate([
                'type' => 'sometimes|in:preventive,corrective,urgente',
                'description' => 'sometimes|string|max:1000',
                'difficulte' => 'sometimes|in:facile,moyenne,difficile',
                'duree' => 'sometimes|integer|min:1',
                'cout_materiel' => 'nullable|numeric|min:0',
                'cout_main_oeuvre' => 'nullable|numeric|min:0',
                'date_debut' => 'sometimes|date',
                'date_fin' => 'nullable|date|after:date_debut',
                'statut' => 'sometimes|in:planifiee,en_cours,terminee,annulee',
                'priorite' => 'sometimes|in:basse,moyenne,haute,urgente',
                'equipement_ids' => 'nullable|array',
                'equipement_ids.*' => 'exists:equipement,id',
                'employe_ids' => 'nullable|array',
                'employe_ids.*' => 'exists:employes,id'
            ]);

            $intervention->update($validated);

            // Note: Equipment is linked to interventions through OT (maintenance orders)
            // Equipment IDs should be handled when updating OT records
            if (isset($validated['employe_ids'])) {
                $intervention->employes()->sync($validated['employe_ids']);
            }

            $intervention->load(['ots.equipement', 'employes']);

            return response()->json([
                'success' => true,
                'message' => 'Intervention mise à jour avec succès',
                'data' => $intervention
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
                'message' => 'Erreur lors de la mise à jour de l\'intervention',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified intervention.
     */
    public function destroy(Intervention $intervention): JsonResponse
    {
        try {
            $intervention->delete();

            return response()->json([
                'success' => true,
                'message' => 'Intervention supprimée avec succès avec suppression en cascade de tous les ordres de travail associés'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de l\'intervention',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get interventions by type.
     */
    public function getByType(string $type): JsonResponse
    {
        $interventions = Intervention::where('type', $type)
            ->with(['ots.equipement', 'employes'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $interventions
        ]);
    }

    /**
     * Get interventions by difficulty.
     */
    public function getByDifficulty(string $difficulty): JsonResponse
    {
        $interventions = Intervention::where('difficulte', $difficulty)
            ->with(['ots.equipement', 'employes'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $interventions
        ]);
    }

    /**
     * Get interventions by duration range.
     */
    public function getByDurationRange(Request $request): JsonResponse
    {
        $request->validate([
            'min_duration' => 'required|integer|min:1',
            'max_duration' => 'required|integer|min:1|gte:min_duration'
        ]);

        $interventions = Intervention::whereBetween('duree', [
                $request->min_duration,
                $request->max_duration
            ])
            ->with(['ots.equipement', 'employes'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $interventions
        ]);
    }

    /**
     * Upload interventions from Excel/CSV file.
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
            \Log::error('Intervention upload error: ' . $e->getMessage());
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
        \Log::info('Intervention CSV Headers:', $headers);

        $imported = 0;
        $updated = 0;
        $errors = [];
        $rowNumber = 1;

        \DB::beginTransaction();

        try {
            while (($row = fgetcsv($handle)) !== false) {
                $rowNumber++;
                
                // Skip empty rows
                if (empty($row[0]) && empty($row[1])) {
                    continue;
                }
                
                // Log first few rows for debugging
                if ($rowNumber <= 3) {
                    \Log::info("Intervention Row $rowNumber:", $row);
                }

                // Map CSV columns to database columns
                $interventionData = [
                    'CODE_INTER' => trim($row[0] ?? ''), // Code intervention
                    'DESC_INTER' => trim($row[1] ?? ''), // Description intervention
                    'TYPE_INTER' => trim($row[2] ?? 'C'), // Type (P=Préventive, C=Corrective, U=Urgente, M=Modification)
                    'NIVEAU_DIFFICULTE' => $this->mapDifficulte($row[3] ?? '2'), // Niveau de difficulté
                    'DUREE_PREVUE' => $this->mapDuree($row[4] ?? '60'), // Durée prévue en minutes
                    'COUT_PREVU' => $this->mapCout($row[5] ?? '0'), // Coût prévu
                    'PROCEDURE' => trim($row[6] ?? '') ?: null, // Procédure
                    'PIECES_NECESSAIRES' => trim($row[7] ?? '') ?: null, // Pièces nécessaires
                    'OBSERVATIONS' => trim($row[8] ?? '') ?: null, // Observations
                ];

                // Validate required fields
                if (empty($interventionData['CODE_INTER']) || empty($interventionData['DESC_INTER'])) {
                    $errors[] = "Ligne $rowNumber: Code intervention et Description sont requis";
                    continue;
                }

                // Check if intervention exists
                $existingIntervention = Intervention::where('CODE_INTER', $interventionData['CODE_INTER'])->first();

                if ($existingIntervention) {
                    // Update existing intervention
                    $existingIntervention->update($interventionData);
                    $updated++;
                } else {
                    // Create new intervention
                    Intervention::create($interventionData);
                    $imported++;
                }
            }

            fclose($handle);
            
            // Log summary for debugging
            \Log::info("Intervention CSV import summary: imported=$imported, updated=$updated, errors=" . count($errors));
            
            // Check if any data was actually processed
            if ($imported === 0 && $updated === 0) {
                \Log::warning("Intervention CSV import: No data was imported. All rows failed validation.");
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
            
            \DB::commit();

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
            \DB::rollBack();
            \Log::error('Intervention CSV processing error: ' . $e->getMessage(), [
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
     * Map difficulty text to numeric value.
     */
    private function mapDifficulte(string $difficulte): int
    {
        $difficulte = strtolower(trim($difficulte));
        
        // Handle empty or invalid difficulty
        if (empty($difficulte) || $difficulte === '0') {
            return 2;
        }
        
        // Extract numeric value from difficulty strings
        if (preg_match('/(\d+)/', $difficulte, $matches)) {
            $value = (int) $matches[1];
            // Ensure difficulty is between 1 and 4
            return max(1, min(4, $value));
        }
        
        return 2; // Default to 2 if no numeric value found
    }

    /**
     * Map duration text to numeric value (minutes).
     */
    private function mapDuree(string $duree): int
    {
        $duree = trim($duree);
        
        // Handle empty duration
        if (empty($duree) || $duree === '0') {
            return 60;
        }
        
        // Extract numeric value
        if (preg_match('/(\d+)/', $duree, $matches)) {
            $value = (int) $matches[1];
            // Ensure duration is reasonable (1 minute to 24 hours)
            return max(1, min(1440, $value));
        }
        
        return 60; // Default to 60 minutes if no numeric value found
    }

    /**
     * Map cost text to numeric value.
     */
    private function mapCout(string $cout): float
    {
        $cout = trim($cout);
        
        // Handle empty cost
        if (empty($cout) || $cout === '0') {
            return 0.0;
        }
        
        // Extract numeric value
        if (preg_match('/(\d+(?:[.,]\d+)?)/', $cout, $matches)) {
            $value = str_replace(',', '.', $matches[1]);
            return (float) $value;
        }
        
        return 0.0; // Default to 0 if no numeric value found
    }
}
