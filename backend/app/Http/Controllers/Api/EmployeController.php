<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employe;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class EmployeController extends Controller
{
    /**
     * Display a listing of employees.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Employe::with(['ots', 'charges']);

        // Apply filters
        if ($request->has('status')) {
            $query->where('STATU', $request->status === 'actif');
        }

        if ($request->has('ressource')) {
            $query->where('RESSOURCE', $request->ressource);
        }

        if ($request->has('date_embauche')) {
            $query->whereDate('DATE_EMBAUCHE', $request->date_embauche);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('DESC_EMP', 'like', "%{$search}%")
                  ->orWhere('MATRICULE', 'like', "%{$search}%");
            });
        }

        $employees = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $employees
        ]);
    }

    /**
     * Store a newly created employee.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'MATRICULE' => 'required|string|max:50|unique:employes',
                'DESC_EMP' => 'required|string|max:100',
                'DATE_EMBAUCHE' => 'required|date',
                'DATE_FIN' => 'nullable|date|after:DATE_EMBAUCHE',
                'STATU' => 'required|boolean',
                'RESSOURCE' => 'required|string|max:100'
            ]);

            $employee = Employe::create($validated);

            $employee->load(['ots', 'charges']);

            return response()->json([
                'success' => true,
                'message' => 'Employé créé avec succès',
                'data' => $employee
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
                'message' => 'Erreur lors de la création de l\'employé',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified employee.
     */
    public function show(Employe $employe): JsonResponse
    {
        $employe->load(['ots', 'charges']);

        return response()->json([
            'success' => true,
            'data' => $employe
        ]);
    }

    /**
     * Update the specified employee.
     */
    public function update(Request $request, Employe $employe): JsonResponse
    {
        try {
            $validated = $request->validate([
                'matricule' => 'sometimes|string|max:50|unique:employes,matricule,' . $employe->id,
                'nom' => 'sometimes|string|max:100',
                'prenom' => 'sometimes|string|max:100',
                'email' => 'nullable|email|max:255|unique:employes,email,' . $employe->id,
                'telephone' => 'nullable|string|max:20',
                'date_embauche' => 'sometimes|date',
                'date_depart' => 'nullable|date|after:date_embauche',
                'status' => 'sometimes|in:actif,inactif,retraite',
                'ressource' => 'sometimes|in:interne,externe',
                'specialite' => 'nullable|string|max:255',
                'niveau_competence' => 'sometimes|in:debutant,intermediaire,expert',
                'cout_horaire' => 'nullable|numeric|min:0',
                'disponibilite' => 'sometimes|in:disponible,occupe,indisponible'
            ]);

            $employe->update($validated);

            $employe->load(['ots', 'charges']);

            return response()->json([
                'success' => true,
                'message' => 'Employé mis à jour avec succès',
                'data' => $employe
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
                'message' => 'Erreur lors de la mise à jour de l\'employé',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified employee.
     */
    public function destroy(Employe $employe): JsonResponse
    {
        try {
            $employe->delete();

            return response()->json([
                'success' => true,
                'message' => 'Employé supprimé avec succès avec suppression en cascade de tous les ordres de travail et charges associés'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de l\'employé',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get active employees.
     */
    public function getActive(): JsonResponse
    {
        $employees = Employe::where('STATU', true)
            ->where('RESSOURCE', 'disponible')
            ->with(['ots', 'charges'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $employees
        ]);
    }

    /**
     * Get employees by resource type.
     */
    public function getByResource(string $resource): JsonResponse
    {
        $employees = Employe::where('RESSOURCE', $resource)
            ->with(['ots', 'charges'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $employees
        ]);
    }

    /**
     * Get employees by hire date range.
     */
    public function getByHireDateRange(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date'
        ]);

        $employees = Employe::whereBetween('DATE_EMBAUCHE', [
                $request->start_date,
                $request->end_date
            ])
            ->with(['ots', 'charges'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $employees
        ]);
    }

    /**
     * Get employee statistics.
     */
    public function getStats(): JsonResponse
    {
        $stats = [
            'total' => Employe::count(),
            'active' => Employe::where('STATU', true)->count(),
            'inactive' => Employe::where('STATU', false)->count(),
            'internal' => Employe::where('RESSOURCE', 'interne')->count(),
            'external' => Employe::where('RESSOURCE', 'externe')->count(),
            'available' => Employe::where('RESSOURCE', 'disponible')->count(),
            'busy' => Employe::where('RESSOURCE', 'occupe')->count()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Upload employees from Excel/CSV file.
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
            \Log::error('Employe upload error: ' . $e->getMessage());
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
        \Log::info('Employe CSV Headers:', $headers);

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
                    \Log::info("Employe Row $rowNumber:", $row);
                }

                // Map CSV columns to database columns
                $employeeData = [
                    'MATRICULE' => trim($row[0] ?? ''), // Matricule
                    'MAT_RH' => trim($row[1] ?? '') ?: null, // Matricule RH
                    'DESC_EMP' => trim($row[2] ?? ''), // Description employé
                    'DATE_EMBAUCHE' => $this->mapDate($row[3] ?? ''), // Date d'embauche
                    'DATE_FIN' => $this->mapDate($row[4] ?? '') ?: null, // Date de fin
                    'RESSOURCE' => trim($row[5] ?? 'interne'), // Ressource (interne/externe/disponible/occupe)
                    'STATU' => $this->mapStatus($row[6] ?? 'true'), // Statut (actif/inactif)
                ];

                // Validate required fields
                if (empty($employeeData['MATRICULE']) || empty($employeeData['DESC_EMP']) || 
                    empty($employeeData['DATE_EMBAUCHE'])) {
                    $errors[] = "Ligne $rowNumber: Matricule, Description et Date d'embauche sont requis";
                    continue;
                }

                // Check if employee exists
                $existingEmployee = Employe::where('MATRICULE', $employeeData['MATRICULE'])->first();

                if ($existingEmployee) {
                    // Update existing employee
                    $existingEmployee->update($employeeData);
                    $updated++;
                } else {
                    // Create new employee
                    Employe::create($employeeData);
                    $imported++;
                }
            }

            fclose($handle);
            
            // Log summary for debugging
            \Log::info("Employe CSV import summary: imported=$imported, updated=$updated, errors=" . count($errors));
            
            // Check if any data was actually processed
            if ($imported === 0 && $updated === 0) {
                \Log::warning("Employe CSV import: No data was imported. All rows failed validation.");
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
            \Log::error('Employe CSV processing error: ' . $e->getMessage(), [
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
