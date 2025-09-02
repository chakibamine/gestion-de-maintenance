<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Atelier;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AtelierController extends Controller
{
    /**
     * Display a listing of workshops.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Atelier::select('CODE_AT', 'DESC_AT', 'CODE_ZONE', 'RESPONSABLE', 'CAPACITE', 'OBSERVATIONS');

        // Apply filters
        if ($request->has('zone_id')) {
            $query->where('CODE_ZONE', $request->zone_id);
        }

        if ($request->has('responsable')) {
            $query->where('RESPONSABLE', 'like', '%' . $request->responsable . '%');
        }

        if ($request->has('capacite')) {
            $query->where('CAPACITE', '>=', $request->capacite);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('CODE_AT', 'like', "%{$search}%")
                  ->orWhere('DESC_AT', 'like', "%{$search}%");
            });
        }

        $ateliers = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $ateliers
        ]);
    }

    /**
     * Store a newly created workshop.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nom' => 'required|string|max:100|unique:atelier',
                'description' => 'nullable|string|max:500',
                'zone_id' => 'required|exists:zone,id',
                'responsable' => 'required|string|max:100',
                'telephone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'adresse' => 'nullable|string|max:255',
                'capacite' => 'required|integer|min:1',
                'equipements_disponibles' => 'nullable|text',
                'statut' => 'required|in:active,inactive,maintenance'
            ]);

            $workshop = Atelier::create($validated);

            $workshop->load(['zone', 'equipements', 'ots']);

            return response()->json([
                'success' => true,
                'message' => 'Atelier créé avec succès',
                'data' => $workshop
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
                'message' => 'Erreur lors de la création de l\'atelier',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified workshop.
     */
    public function show(Atelier $atelier): JsonResponse
    {
        $atelier->load(['zone', 'equipements', 'ots']);

        return response()->json([
            'success' => true,
            'data' => $atelier
        ]);
    }

    /**
     * Update the specified workshop.
     */
    public function update(Request $request, Atelier $atelier): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nom' => 'sometimes|string|max:100|unique:atelier,nom,' . $atelier->id,
                'description' => 'nullable|string|max:500',
                'zone_id' => 'sometimes|exists:zone,id',
                'responsable' => 'sometimes|string|max:100',
                'telephone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'adresse' => 'nullable|string|max:255',
                'capacite' => 'sometimes|integer|min:1',
                'equipements_disponibles' => 'nullable|text',
                'statut' => 'sometimes|in:active,inactive,maintenance'
            ]);

            $atelier->update($validated);

            $atelier->load(['zone', 'equipements', 'ots']);

            return response()->json([
                'success' => true,
                'message' => 'Atelier mis à jour avec succès',
                'data' => $atelier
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
                'message' => 'Erreur lors de la mise à jour de l\'atelier',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified workshop.
     */
    public function destroy(Atelier $atelier): JsonResponse
    {
        try {
            $atelier->delete();

            return response()->json([
                'success' => true,
                'message' => 'Atelier supprimé avec succès avec suppression en cascade de tous les éléments associés'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de l\'atelier',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get workshops by zone.
     */
    public function getByZone(int $zoneId): JsonResponse
    {
        $workshops = Atelier::where('zone_id', $zoneId)
            ->with(['zone', 'equipements', 'ots'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $workshops
        ]);
    }

    /**
     * Get workshops by responsible person.
     */
    public function getByResponsible(string $responsible): JsonResponse
    {
        $workshops = Atelier::where('responsable', 'like', '%' . $responsible . '%')
            ->with(['zone', 'equipements', 'ots'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $workshops
        ]);
    }

    /**
     * Get workshops by capacity.
     */
    public function getByCapacity(int $minCapacity): JsonResponse
    {
        $workshops = Atelier::where('capacite', '>=', $minCapacity)
            ->with(['zone', 'equipements', 'ots'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $workshops
        ]);
    }

    /**
     * Get workshop statistics.
     */
    public function getStats(): JsonResponse
    {
        $stats = [
            'total' => Atelier::count(),
            'active' => Atelier::where('statut', 'active')->count(),
            'inactive' => Atelier::where('statut', 'inactive')->count(),
            'maintenance' => Atelier::where('statut', 'maintenance')->count(),
            'total_capacity' => Atelier::sum('capacite'),
            'average_capacity' => Atelier::avg('capacite')
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get workshop maintenance schedule.
     */
    public function getMaintenanceSchedule(Atelier $atelier): JsonResponse
    {
        $schedule = $atelier->getMaintenanceSchedule();

        return response()->json([
            'success' => true,
            'data' => $schedule
        ]);
    }

    /**
     * Check if workshop has available capacity.
     */
    public function checkAvailability(Atelier $atelier): JsonResponse
    {
        $hasCapacity = $atelier->hasAvailableCapacity();

        return response()->json([
            'success' => true,
            'data' => [
                'atelier_id' => $atelier->id,
                'has_available_capacity' => $hasCapacity,
                'current_utilization' => $atelier->utilisation_rate
            ]
        ]);
    }

    /**
     * Get equipements for a specific atelier.
     */
    public function equipements(Atelier $atelier): JsonResponse
    {
        $equipements = $atelier->equipements;

        return response()->json([
            'success' => true,
            'data' => $equipements
        ]);
    }

    /**
     * Get capacity information for a specific atelier.
     */
    public function capacity(Atelier $atelier): JsonResponse
    {
        $capacity = [
            'total_capacity' => $atelier->CAPACITE,
            'current_utilization' => $atelier->getEquipementCountAttribute(),
            'available_capacity' => $atelier->CAPACITE - $atelier->getEquipementCountAttribute(),
            'utilization_rate' => $atelier->getUtilisationRateAttribute()
        ];

        return response()->json([
            'success' => true,
            'data' => $capacity
        ]);
    }

    /**
     * Get ateliers by zone code.
     */
    public function byZone(string $zoneCode): JsonResponse
    {
        $ateliers = Atelier::where('CODE_ZONE', $zoneCode)->get();

        return response()->json([
            'success' => true,
            'data' => $ateliers
        ]);
    }

    /**
     * Get atelier statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total' => Atelier::count(),
            'by_zone' => Atelier::selectRaw('CODE_ZONE, COUNT(*) as count')
                ->groupBy('CODE_ZONE')
                ->get(),
            'total_capacity' => Atelier::sum('CAPACITE'),
            'average_capacity' => Atelier::avg('CAPACITE')
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Upload ateliers from Excel/CSV file.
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
            Log::error('Atelier upload error: ' . $e->getMessage());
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
        Log::info('Atelier CSV Headers:', $headers);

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
                    Log::info("Atelier Row $rowNumber:", $row);
                }

                // Map CSV columns to database columns (only existing columns)
                $atelierData = [
                    'CODE_AT' => trim($row[0] ?? ''), // Code atelier
                    'DESC_AT' => trim($row[1] ?? ''), // Description atelier
                    'CODE_ZONE' => trim($row[2] ?? ''), // Code zone
                    'RESPONSABLE' => trim($row[3] ?? '') ?: null, // Responsable
                    'CAPACITE' => $this->mapCapacite($row[4] ?? ''), // Capacité
                    'OBSERVATIONS' => trim($row[5] ?? '') ?: null, // Observations
                ];

                // Validate required fields
                if (empty($atelierData['CODE_AT']) || empty($atelierData['DESC_AT']) || empty($atelierData['CODE_ZONE'])) {
                    $errors[] = "Ligne $rowNumber: Code atelier, Description et Code zone sont requis";
                    continue;
                }

                // Check if zone exists
                $zoneExists = DB::table('zone')->where('CODE_ZONE', $atelierData['CODE_ZONE'])->exists();
                if (!$zoneExists) {
                    $errors[] = "Ligne $rowNumber: Zone '{$atelierData['CODE_ZONE']}' n'existe pas";
                    continue;
                }

                // Check if atelier exists
                $existingAtelier = Atelier::where('CODE_AT', $atelierData['CODE_AT'])->first();

                if ($existingAtelier) {
                    // Update existing atelier
                    $existingAtelier->update($atelierData);
                    $updated++;
                } else {
                    // Create new atelier
                    Atelier::create($atelierData);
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
            Log::error('Atelier CSV processing error: ' . $e->getMessage(), [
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
     * Map capacity text to numeric value.
     */
    private function mapCapacite(string $capacite): int
    {
        $capacite = strtolower(trim($capacite));
        
        // Handle "0" or empty capacity for maintenance/control workshops
        if (empty($capacite) || $capacite === '0') {
            return 0;
        }
        
        // Extract numeric value from capacity strings like "1000 T/jour" or "1000 T"
        if (preg_match('/(\d+)/', $capacite, $matches)) {
            return (int) $matches[1];
        }
        
        return 0; // Default to 0 if no numeric value found
    }
}
