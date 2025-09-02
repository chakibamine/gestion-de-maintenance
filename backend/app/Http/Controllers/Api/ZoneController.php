<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// CSV handling without external packages

class ZoneController extends Controller
{
    /**
     * Display a listing of zones.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Zone::select('CODE_ZONE', 'DESC_ZONE', 'RESPONSABLE', 'LOCALISATION', 'CRITICITE', 'OBSERVATIONS');

        // Apply filters
        if ($request->has('criticite')) {
            $query->where('CRITICITE', $request->criticite);
        }

        if ($request->has('responsable')) {
            $query->where('RESPONSABLE', 'like', '%' . $request->responsable . '%');
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('CODE_ZONE', 'like', "%{$search}%")
                  ->orWhere('DESC_ZONE', 'like', "%{$search}%");
            });
        }

        $zones = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $zones
        ]);
    }

    /**
     * Store a newly created zone.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'CODE_ZONE' => 'required|string|max:10|unique:zone',
                'DESC_ZONE' => 'required|string|max:100',
                'RESPONSABLE' => 'nullable|string|max:100',
                'LOCALISATION' => 'nullable|string|max:200',
                'CRITICITE' => 'required|integer|min:1|max:4',
                'OBSERVATIONS' => 'nullable|string|max:1000'
            ]);

            $zone = Zone::create($validated);

            $zone->load(['ateliers', 'equipements', 'ots']);

            return response()->json([
                'success' => true,
                'message' => 'Zone créée avec succès',
                'data' => $zone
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
                'message' => 'Erreur lors de la création de la zone',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified zone.
     */
    public function show(Zone $zone): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $zone
        ]);
    }

    /**
     * Update the specified zone.
     */
    public function update(Request $request, Zone $zone): JsonResponse
    {
        try {
            $validated = $request->validate([
                'CODE_ZONE' => 'sometimes|string|max:10|unique:zone,CODE_ZONE,' . $zone->CODE_ZONE . ',CODE_ZONE',
                'DESC_ZONE' => 'sometimes|string|max:100',
                'RESPONSABLE' => 'nullable|string|max:100',
                'LOCALISATION' => 'nullable|string|max:200',
                'CRITICITE' => 'sometimes|integer|min:1|max:4',
                'OBSERVATIONS' => 'nullable|string|max:1000'
            ]);

            $zone->update($validated);

            $zone->load(['ateliers', 'equipements', 'ots']);

            return response()->json([
                'success' => true,
                'message' => 'Zone mise à jour avec succès',
                'data' => $zone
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
                'message' => 'Erreur lors de la mise à jour de la zone',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified zone.
     */
    public function destroy(Zone $zone): JsonResponse
    {
        try {
            $zone->delete();

            return response()->json([
                'success' => true,
                'message' => 'Zone supprimée avec succès avec suppression en cascade de tous les éléments associés'
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting zone: ' . $e->getMessage(), [
                'zone_id' => $zone->CODE_ZONE,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la zone',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get zones by criticality.
     */
    public function getByCriticality(string $criticality): JsonResponse
    {
        $zones = Zone::where('CRITICITE', $criticality)
            ->with(['ateliers', 'equipements', 'ots'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $zones
        ]);
    }

    /**
     * Get zones by responsible person.
     */
    public function getByResponsible(string $responsible): JsonResponse
    {
        $zones = Zone::where('RESPONSABLE', 'like', '%' . $responsible . '%')
            ->with(['ateliers', 'equipements', 'ots'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $zones
        ]);
    }

    /**
     * Get zone statistics.
     */
    public function getStats(): JsonResponse
    {
        $stats = [
            'total' => Zone::count(),
            'critical' => Zone::where('CRITICITE', 4)->count(),
            'high' => Zone::where('CRITICITE', 3)->count(),
            'medium' => Zone::where('CRITICITE', 2)->count(),
            'low' => Zone::where('CRITICITE', 1)->count()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get zone maintenance schedule.
     */
    public function getMaintenanceSchedule(Zone $zone): JsonResponse
    {
        $schedule = $zone->getMaintenanceSchedule();

        return response()->json([
            'success' => true,
            'data' => $schedule
        ]);
    }

    /**
     * Get equipements for a zone.
     */
    public function equipements(Zone $zone): JsonResponse
    {
        $equipements = $zone->equipements()->get();

        return response()->json([
            'success' => true,
            'data' => $equipements
        ]);
    }

    /**
     * Get performance metrics for a zone.
     */
    public function performance(Zone $zone): JsonResponse
    {
        $performance = [
            'mttr' => $zone->calculateMTTR(),
            'availability' => $zone->calculateAvailability(),
            'equipement_count' => $zone->equipement_count,
            'maintenance_count' => $zone->maintenance_count,
            'active_maintenance_count' => $zone->active_maintenance_count
        ];

        return response()->json([
            'success' => true,
            'data' => $performance
        ]);
    }

    /**
     * Upload zones from Excel file.
     */
    public function uploadExcel(Request $request): JsonResponse
    {
        try {
            // Validate the uploaded file - now accepts Excel and CSV files
            $request->validate([
                'excel_file' => 'required|file|mimes:csv,xlsx,xls|max:10240' // 10MB max, supports Excel and CSV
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
            Log::error('Zone upload error: ' . $e->getMessage());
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
        Log::info('CSV Headers:', $headers);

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
                    Log::info("Row $rowNumber:", $row);
                }

                // Map CSV columns to database columns (only existing columns)
                $zoneData = [
                    'CODE_ZONE' => trim($row[0] ?? ''), // Code zone
                    'DESC_ZONE' => trim($row[1] ?? ''), // Description de la zone
                    'RESPONSABLE' => trim($row[2] ?? '') ?: null, // Responsable
                    'LOCALISATION' => trim($row[3] ?? '') ?: null, // Localisation
                    'CRITICITE' => $this->mapCriticality($row[4] ?? ''), // Criticité
                    'OBSERVATIONS' => trim($row[5] ?? '') ?: null, // Observations
                    // Note: ENTITE, GROUPE_ZONE, ZONE_PARENTE columns don't exist in the database
                    // These values are stored in OBSERVATIONS if needed
                ];

                // Validate required fields
                if (empty($zoneData['CODE_ZONE']) || empty($zoneData['DESC_ZONE'])) {
                    $errors[] = "Ligne $rowNumber: Code zone et Description de la zone sont requis";
                    continue;
                }

                // Check if zone exists
                $existingZone = Zone::where('CODE_ZONE', $zoneData['CODE_ZONE'])->first();

                if ($existingZone) {
                    // Update existing zone
                    $existingZone->update($zoneData);
                    $updated++;
                } else {
                    // Create new zone
                    Zone::create($zoneData);
                    $imported++;
                }
            }

            fclose($handle);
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
            Log::error('CSV processing error: ' . $e->getMessage(), [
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
    private function mapCriticality(string $criticality): int
    {
        $criticality = strtolower(trim($criticality));
        
        switch ($criticality) {
            case 'critique':
            case '4':
                return 4;
            case 'élevée':
            case '3':
                return 3;
            case 'moyenne':
            case '2':
                return 2;
            case 'faible':
            case '1':
                return 1;
            default:
                return 2; // Default to medium
        }
    }
}
