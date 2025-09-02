<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmployeCharge;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class EmployeChargeController extends Controller
{
    /**
     * Display a listing of employee assignments.
     */
    public function index(Request $request): JsonResponse
    {
        $query = EmployeCharge::with(['employe', 'intervention']);

        // Apply filters
        if ($request->has('employe_id')) {
            $query->where('employe_id', $request->employe_id);
        }

        if ($request->has('intervention_id')) {
            $query->where('intervention_id', $request->intervention_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_debut')) {
            $query->whereDate('date_debut', $request->date_debut);
        }

        if ($request->has('date_fin')) {
            $query->whereDate('date_fin', $request->date_fin);
        }

        $assignments = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $assignments
        ]);
    }

    /**
     * Store a newly created employee assignment.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'employe_id' => 'required|exists:employes,id',
                'intervention_id' => 'required|exists:intervention,id',
                'date_debut' => 'required|date',
                'date_fin' => 'nullable|date|after:date_debut',
                'duree_prevue' => 'required|integer|min:1',
                'duree_reelle' => 'nullable|integer|min:0',
                'cout_horaire' => 'nullable|numeric|min:0',
                'cout_materiel' => 'nullable|numeric|min:0',
                'status' => 'required|in:planifiee,en_cours,terminee,annulee',
                'commentaires' => 'nullable|string|max:1000',
                'efficacite' => 'nullable|integer|min:1|max:10'
            ]);

            $assignment = EmployeCharge::create($validated);

            $assignment->load(['employe', 'intervention']);

            return response()->json([
                'success' => true,
                'message' => 'Affectation d\'employé créée avec succès',
                'data' => $assignment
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
                'message' => 'Erreur lors de la création de l\'affectation d\'employé',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified employee assignment.
     */
    public function show(EmployeCharge $employeCharge): JsonResponse
    {
        $employeCharge->load(['employe', 'intervention']);

        return response()->json([
            'success' => true,
            'data' => $employeCharge
        ]);
    }

    /**
     * Update the specified employee assignment.
     */
    public function update(Request $request, EmployeCharge $employeCharge): JsonResponse
    {
        try {
            $validated = $request->validate([
                'employe_id' => 'sometimes|exists:employes,id',
                'intervention_id' => 'sometimes|exists:intervention,id',
                'date_debut' => 'sometimes|date',
                'date_fin' => 'nullable|date|after:date_debut',
                'duree_prevue' => 'sometimes|integer|min:1',
                'duree_reelle' => 'nullable|integer|min:0',
                'cout_horaire' => 'nullable|numeric|min:0',
                'cout_materiel' => 'nullable|numeric|min:0',
                'status' => 'sometimes|in:planifiee,en_cours,terminee,annulee',
                'commentaires' => 'nullable|string|max:1000',
                'efficacite' => 'nullable|integer|min:1|max:10'
            ]);

            $employeCharge->update($validated);

            $employeCharge->load(['employe', 'intervention']);

            return response()->json([
                'success' => true,
                'message' => 'Affectation d\'employé mise à jour avec succès',
                'data' => $employeCharge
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
                'message' => 'Erreur lors de la mise à jour de l\'affectation d\'employé',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified employee assignment.
     */
    public function destroy(EmployeCharge $employeCharge): JsonResponse
    {
        try {
            $employeCharge->delete();

            return response()->json([
                'success' => true,
                'message' => 'Affectation d\'employé supprimée avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de l\'affectation d\'employé',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get active assignments.
     */
    public function getActive(): JsonResponse
    {
        $assignments = EmployeCharge::where('status', 'en_cours')
            ->with(['employe', 'intervention'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $assignments
        ]);
    }

    /**
     * Get assignments by employee.
     */
    public function getByEmployee(int $employeeId): JsonResponse
    {
        $assignments = EmployeCharge::where('employe_id', $employeeId)
            ->with(['employe', 'intervention'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $assignments
        ]);
    }

    /**
     * Get assignments by intervention.
     */
    public function getByIntervention(int $interventionId): JsonResponse
    {
        $assignments = EmployeCharge::where('intervention_id', $interventionId)
            ->with(['employe', 'intervention'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $assignments
        ]);
    }

    /**
     * Get assignments by date range.
     */
    public function getByDateRange(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date'
        ]);

        $assignments = EmployeCharge::whereBetween('date_debut', [
                $request->start_date,
                $request->end_date
            ])
            ->with(['employe', 'intervention'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $assignments
        ]);
    }

    /**
     * Get assignment statistics.
     */
    public function getStats(): JsonResponse
    {
        $stats = [
            'total' => EmployeCharge::count(),
            'planned' => EmployeCharge::where('status', 'planifiee')->count(),
            'in_progress' => EmployeCharge::where('status', 'en_cours')->count(),
            'completed' => EmployeCharge::where('status', 'terminee')->count(),
            'cancelled' => EmployeCharge::where('status', 'annulee')->count(),
            'total_duration' => EmployeCharge::sum('duree_reelle'),
            'average_duration' => EmployeCharge::avg('duree_reelle'),
            'total_cost' => EmployeCharge::sum('cout_total')
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Calculate efficiency for an assignment.
     */
    public function calculateEfficiency(EmployeCharge $employeCharge): JsonResponse
    {
        $efficiency = $employeCharge->calculateEfficiency();

        return response()->json([
            'success' => true,
            'data' => [
                'assignment_id' => $employeCharge->id,
                'efficiency_score' => $efficiency
            ]
        ]);
    }

    /**
     * Get productivity score for an assignment.
     */
    public function getProductivityScore(EmployeCharge $employeCharge): JsonResponse
    {
        $productivity = $employeCharge->getProductivityScore();

        return response()->json([
            'success' => true,
            'data' => [
                'assignment_id' => $employeCharge->id,
                'productivity_score' => $productivity
            ]
        ]);
    }

    /**
     * Upload employe charges from Excel/CSV file.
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
        } catch (\Exception $e) {
            \Log::error('EmployeCharge upload error: ' . $e->getMessage());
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
        \Log::info('EmployeCharge CSV Headers:', $headers);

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
                    \Log::info("EmployeCharge Row $rowNumber:", $row);
                }

                // Map CSV columns to database columns
                $chargeData = [
                    'MATRICULE' => trim($row[0] ?? ''), // Matricule employé
                    'CODE_INTER' => trim($row[1] ?? ''), // Code intervention
                    'DATE_DEBUT' => $this->mapDate($row[2] ?? ''), // Date de début
                    'DATE_FIN' => $this->mapDate($row[3] ?? '') ?: null, // Date de fin
                    'HEURES_TRAVAILLEES' => $this->mapHeures($row[4] ?? '0'), // Heures travaillées
                    'COUT_HORAIRE' => $this->mapCout($row[5] ?? '0'), // Coût horaire
                    'OBSERVATIONS' => trim($row[6] ?? ''), // Observations
                    'STATU' => $this->mapStatus($row[7] ?? 'true'), // Statut (actif/inactif)
                ];

                // Validate required fields
                if (empty($chargeData['MATRICULE']) || empty($chargeData['CODE_INTER']) || 
                    empty($chargeData['DATE_DEBUT'])) {
                    $errors[] = "Ligne $rowNumber: Matricule, Code Intervention et Date de début sont requis";
                    continue;
                }

                // Check if employee exists
                $employee = \App\Models\Employe::where('MATRICULE', $chargeData['MATRICULE'])->first();
                if (!$employee) {
                    $errors[] = "Ligne $rowNumber: Employé avec le matricule {$chargeData['MATRICULE']} n'existe pas";
                    continue;
                }

                // Check if intervention exists
                $intervention = \App\Models\Intervention::where('CODE_INTER', $chargeData['CODE_INTER'])->first();
                if (!$intervention) {
                    $errors[] = "Ligne $rowNumber: Intervention avec le code {$chargeData['CODE_INTER']} n'existe pas";
                    continue;
                }

                // Check if charge exists (based on matricule + code_inter + date_debut combination)
                $existingCharge = EmployeCharge::where('MATRICULE', $chargeData['MATRICULE'])
                    ->where('CODE_INTER', $chargeData['CODE_INTER'])
                    ->where('DATE_DEBUT', $chargeData['DATE_DEBUT'])
                    ->first();

                if ($existingCharge) {
                    // Update existing charge
                    $existingCharge->update($chargeData);
                    $updated++;
                } else {
                    // Create new charge
                    EmployeCharge::create($chargeData);
                    $imported++;
                }
            }

            fclose($handle);
            
            // Log summary for debugging
            \Log::info("EmployeCharge CSV import summary: imported=$imported, updated=$updated, errors=" . count($errors));
            
            // Check if any data was actually processed
            if ($imported === 0 && $updated === 0) {
                \Log::warning("EmployeCharge CSV import: No data was imported. All rows failed validation.");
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
            \Log::error('EmployeCharge CSV processing error: ' . $e->getMessage(), [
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
     * Map date text to proper date format.
     */
    private function mapDate(string $date): ?string
    {
        $date = trim($date);
        
        // Handle empty date
        if (empty($date) || $date === '0' || $date === 'null') {
            return null;
        }
        
        // Try to parse various date formats
        $parsedDate = \DateTime::createFromFormat('d/m/Y', $date);
        if ($parsedDate) {
            return $parsedDate->format('Y-m-d');
        }
        
        $parsedDate = \DateTime::createFromFormat('Y-m-d', $date);
        if ($parsedDate) {
            return $parsedDate->format('Y-m-d');
        }
        
        $parsedDate = \DateTime::createFromFormat('d-m-Y', $date);
        if ($parsedDate) {
            return $parsedDate->format('Y-m-d');
        }
        
        // If no format matches, try to create from string
        try {
            $parsedDate = new \DateTime($date);
            return $parsedDate->format('Y-m-d');
        } catch (\Exception $e) {
            \Log::warning("Could not parse date: $date");
            return null;
        }
    }

    /**
     * Map hours text to numeric value.
     */
    private function mapHeures(string $heures): float
    {
        $heures = trim($heures);
        
        // Handle empty hours
        if (empty($heures) || $heures === '0') {
            return 0.0;
        }
        
        // Extract numeric value
        if (preg_match('/(\d+(?:[.,]\d+)?)/', $heures, $matches)) {
            $value = str_replace(',', '.', $matches[1]);
            return (float) $value;
        }
        
        return 0.0; // Default to 0 if no numeric value found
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

    /**
     * Map status text to boolean value.
     */
    private function mapStatus(string $status): bool
    {
        $status = strtolower(trim($status));
        
        // Handle empty or invalid status
        if (empty($status) || $status === '0' || $status === 'false' || $status === 'inactif') {
            return false;
        }
        
        // Default to true for any other value
        return true;
    }
}
