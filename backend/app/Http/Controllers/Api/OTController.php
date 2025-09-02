<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OT;
use App\Models\Equipement;
use App\Models\Intervention;
use App\Models\Employe;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class OTController extends Controller
{
    /**
     * Display a listing of maintenance orders
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = OT::with(['equipement', 'intervention', 'createur']);

            // Apply filters
            if ($request->has('status')) {
                $query->byStatus($request->status);
            }

            if ($request->has('priority')) {
                $query->byPriority($request->priority);
            }

            if ($request->has('equipement')) {
                $query->where('CODE_EQUI', $request->equipement);
            }

            if ($request->has('date_from') && $request->has('date_to')) {
                $query->byDateRange($request->date_from, $request->date_to);
            }

            // Apply search
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('DESC_OT', 'like', "%{$search}%")
                      ->orWhere('N_OT', 'like', "%{$search}%");
                });
            }

            $ots = $query->orderBy('DATE_DEBUT', 'desc')->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $ots,
                'message' => 'Maintenance orders retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving maintenance orders: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created maintenance order
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'DESC_OT' => 'required|string|max:500',
                'CODE_EQUI' => 'required|string|exists:equipement,CODE_BAR',
                'CODE_INTER' => 'required|string|exists:intervention,CODE_INTER',
                'ETAT' => 'required|in:T,C,A',
                'DATE_DEBUT' => 'required|date',
                'DATE_DEBUT_PREV' => 'required|date|after_or_equal:DATE_DEBUT',
                'PRIORITE' => 'required|integer|between:1,4',
                'CREATEUR' => 'required|string|exists:employes,MATRICULE'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Generate OT number
            $otNumber = 'OT' . date('Y') . str_pad(OT::count() + 1, 4, '0', STR_PAD_LEFT);

            $ot = OT::create([
                'N_OT' => $otNumber,
                'DESC_OT' => $request->DESC_OT,
                'CODE_EQUI' => $request->CODE_EQUI,
                'CODE_INTER' => $request->CODE_INTER,
                'ETAT' => $request->ETAT,
                'DATE_DEBUT' => $request->DATE_DEBUT,
                'DATE_DEBUT_PREV' => $request->DATE_DEBUT_PREV,
                'PRIORITE' => $request->PRIORITE,
                'CREATEUR' => $request->CREATEUR,
                'TEMPS_ARRET' => 0,
                'PERTE_PRO' => 0,
                'STATU' => 0
            ]);

            // Update equipment status to maintenance
            Equipement::where('CODE_BAR', $request->CODE_EQUI)
                     ->update(['ETAT_FONCTIONNEMENT' => 'M']);

            return response()->json([
                'success' => true,
                'data' => $ot->load(['equipement', 'intervention', 'createur']),
                'message' => 'Maintenance order created successfully'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating maintenance order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified maintenance order
     */
    public function show(string $id): JsonResponse
    {
        try {
            $ot = OT::with(['equipement', 'intervention', 'createur', 'zone', 'atelier'])
                    ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $ot,
                'message' => 'Maintenance order retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Maintenance order not found'
            ], 404);
        }
    }

    /**
     * Update the specified maintenance order
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $ot = OT::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'DESC_OT' => 'sometimes|string|max:500',
                'ETAT' => 'sometimes|in:T,C,A',
                'DATE_DEBUT' => 'sometimes|date',
                'DATE_DEBUT_PREV' => 'sometimes|date',
                'DATE_FIN' => 'sometimes|date|after_or_equal:DATE_DEBUT',
                'PRIORITE' => 'sometimes|integer|between:1,4',
                'TEMPS_ARRET' => 'sometimes|numeric|min:0',
                'PERTE_PRO' => 'sometimes|numeric|min:0'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $ot->update($request->only([
                'DESC_OT', 'ETAT', 'DATE_DEBUT', 'DATE_DEBUT_PREV',
                'DATE_FIN', 'PRIORITE', 'TEMPS_ARRET', 'PERTE_PRO'
            ]));

            // Update equipment status based on OT status
            if ($request->has('ETAT')) {
                $equipementStatus = match($request->ETAT) {
                    'T' => 'F', // Terminated -> Functional
                    'C' => 'M', // In Progress -> Maintenance
                    'A' => 'F', // Pending -> Functional
                    default => 'F'
                };

                Equipement::where('CODE_BAR', $ot->CODE_EQUI)
                         ->update(['ETAT_FONCTIONNEMENT' => $equipementStatus]);
            }

            return response()->json([
                'success' => true,
                'data' => $ot->load(['equipement', 'intervention', 'createur']),
                'message' => 'Maintenance order updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating maintenance order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified maintenance order
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $ot = OT::findOrFail($id);

            // Only allow deletion of pending orders
            if ($ot->ETAT !== 'A') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only pending maintenance orders can be deleted'
                ], 400);
            }

            $ot->delete();

            return response()->json([
                'success' => true,
                'message' => 'Maintenance order deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting maintenance order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get maintenance order statistics
     */
    public function statistics(): JsonResponse
    {
        try {
            $stats = [
                'total' => OT::count(),
                'terminated' => OT::terminated()->count(),
                'in_progress' => OT::inProgress()->count(),
                'pending' => OT::pending()->count(),
                'by_priority' => [
                    'low' => OT::byPriority(1)->count(),
                    'medium' => OT::byPriority(2)->count(),
                    'high' => OT::byPriority(3)->count(),
                    'critical' => OT::byPriority(4)->count()
                ],
                'average_completion_time' => OT::terminated()->avg('TEMPS_ARRET') ?? 0,
                'total_downtime' => OT::sum('TEMPS_ARRET'),
                'total_production_loss' => OT::sum('PERTE_PRO')
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Statistics retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get MTTR by zone
     */
    public function mttrByZone(): JsonResponse
    {
        try {
            $mttrData = DB::table('OT')
                ->join('EQUIPEMENT', 'EQUIPEMENT.CODE_BAR', '=', 'OT.CODE_EQUI')
                ->join('ATELIER', 'ATELIER.CODE_AT', '=', 'EQUIPEMENT.CODE_A')
                ->join('ZONE', 'ZONE.CODE_ZONE', '=', 'ATELIER.CODE_ZONE')
                ->select(
                    'ZONE.CODE_ZONE',
                    'ZONE.DESC_ZONE',
                    DB::raw('SUM(OT.TEMPS_ARRET) / COUNT(OT.N_OT) as MTTR')
                )
                ->where('OT.ETAT', 'T')
                ->groupBy('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $mttrData,
                'message' => 'MTTR by zone retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving MTTR data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark maintenance order as completed
     */
    public function complete(string $id): JsonResponse
    {
        try {
            $ot = OT::findOrFail($id);

            if ($ot->ETAT === 'T') {
                return response()->json([
                    'success' => false,
                    'message' => 'Maintenance order is already completed'
                ], 400);
            }

            $ot->markAsCompleted();

            return response()->json([
                'success' => true,
                'data' => $ot->load(['equipement', 'intervention', 'createur']),
                'message' => 'Maintenance order marked as completed'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error completing maintenance order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get overdue maintenance orders
     */
    public function overdue(): JsonResponse
    {
        try {
            $overdueOTs = OT::where('DATE_DEBUT_PREV', '<', now())
                           ->whereIn('ETAT', ['C', 'A'])
                           ->with(['equipement', 'intervention', 'createur'])
                           ->get();

            return response()->json([
                'success' => true,
                'data' => $overdueOTs,
                'message' => 'Overdue maintenance orders retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving overdue orders: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload OTs from Excel/CSV file.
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
            \Log::error('OT upload error: ' . $e->getMessage());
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
        \Log::info('OT CSV Headers:', $headers);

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
                    \Log::info("OT Row $rowNumber:", $row);
                }

                // Map CSV columns to database columns
                $otData = [
                    'N_OT' => trim($row[0] ?? ''), // Numéro OT
                    'DESC_OT' => trim($row[1] ?? ''), // Description OT
                    'CODE_EQUI' => trim($row[2] ?? ''), // Code équipement
                    'CODE_INTER' => trim($row[3] ?? ''), // Code intervention
                    'ETAT' => trim($row[4] ?? 'A'), // État (A=Attente, P=Planifié, C=En cours, T=Terminé, X=Annulé)
                    'DATE_DEBUT' => $this->mapDate($row[5] ?? ''), // Date de début
                    'DATE_DEBUT_PREV' => $this->mapDate($row[6] ?? ''), // Date de début prévue
                    'DATE_FIN' => $this->mapDate($row[7] ?? '') ?: null, // Date de fin
                    'PRIORITE' => $this->mapPriorite($row[8] ?? '2'), // Priorité (1=Critique, 2=Haute, 3=Moyenne, 4=Basse)
                    'CREATEUR' => trim($row[9] ?? ''), // Créateur
                    'TEMPS_ARRET' => $this->mapTempsArret($row[10] ?? '0'), // Temps d'arrêt en heures
                    'PERTE_PRO' => $this->mapPertePro($row[11] ?? '0'), // Perte de production en euros
                    'STATU' => trim($row[12] ?? 'A'), // Statut (A=Attente, P=Planifié, C=En cours, T=Terminé, X=Annulé)
                    'DATE_RAPPORT' => $this->mapDate($row[13] ?? '') ?: null, // Date rapport
                ];

                // Validate required fields
                if (empty($otData['N_OT']) || empty($otData['DESC_OT']) || 
                    empty($otData['CODE_EQUI']) || empty($otData['CODE_INTER'])) {
                    $errors[] = "Ligne $rowNumber: N° OT, Description, Code Équipement et Code Intervention sont requis";
                    continue;
                }

                // Check if equipment exists
                $equipment = Equipement::where('CODE_BAR', $otData['CODE_EQUI'])->first();
                if (!$equipment) {
                    $errors[] = "Ligne $rowNumber: Équipement avec le code {$otData['CODE_EQUI']} n'existe pas";
                    continue;
                }

                // Check if intervention exists
                $intervention = Intervention::where('CODE_INTER', $otData['CODE_INTER'])->first();
                if (!$intervention) {
                    $errors[] = "Ligne $rowNumber: Intervention avec le code {$otData['CODE_INTER']} n'existe pas";
                    continue;
                }

                // Check if creator exists
                if (!empty($otData['CREATEUR'])) {
                    $creator = Employe::where('MATRICULE', $otData['CREATEUR'])->first();
                    if (!$creator) {
                        $errors[] = "Ligne $rowNumber: Employé créateur avec le matricule {$otData['CREATEUR']} n'existe pas";
                        continue;
                    }
                }

                // Check if OT exists
                $existingOT = OT::where('N_OT', $otData['N_OT'])->first();

                if ($existingOT) {
                    // Update existing OT
                    $existingOT->update($otData);
                    $updated++;
                } else {
                    // Create new OT
                    OT::create($otData);
                    $imported++;
                }
            }

            fclose($handle);
            
            // Log summary for debugging
            \Log::info("OT CSV import summary: imported=$imported, updated=$updated, errors=" . count($errors));
            
            // Check if any data was actually processed
            if ($imported === 0 && $updated === 0) {
                \Log::warning("OT CSV import: No data was imported. All rows failed validation.");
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
            \Log::error('OT CSV processing error: ' . $e->getMessage(), [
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
     * Map priority text to numeric value.
     */
    private function mapPriorite(string $priorite): int
    {
        $priorite = strtolower(trim($priorite));
        
        // Handle empty or invalid priority
        if (empty($priorite) || $priorite === '0') {
            return 2;
        }
        
        // Extract numeric value from priority strings
        if (preg_match('/(\d+)/', $priorite, $matches)) {
            $value = (int) $matches[1];
            // Ensure priority is between 1 and 4
            return max(1, min(4, $value));
        }
        
        return 2; // Default to 2 if no numeric value found
    }

    /**
     * Map downtime text to numeric value (hours).
     */
    private function mapTempsArret(string $temps): float
    {
        $temps = trim($temps);
        
        // Handle empty downtime
        if (empty($temps) || $temps === '0') {
            return 0.0;
        }
        
        // Extract numeric value
        if (preg_match('/(\d+(?:[.,]\d+)?)/', $temps, $matches)) {
            $value = str_replace(',', '.', $matches[1]);
            return (float) $value;
        }
        
        return 0.0; // Default to 0 if no numeric value found
    }

    /**
     * Map production loss text to numeric value.
     */
    private function mapPertePro(string $perte): float
    {
        $perte = trim($perte);
        
        // Handle empty production loss
        if (empty($perte) || $perte === '0') {
            return 0.0;
        }
        
        // Extract numeric value
        if (preg_match('/(\d+(?:[.,]\d+)?)/', $perte, $matches)) {
            $value = str_replace(',', '.', $matches[1]);
            return (float) $value;
        }
        
        return 0.0; // Default to 0 if no numeric value found
    }
}
