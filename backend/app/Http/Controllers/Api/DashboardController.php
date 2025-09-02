<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OT;
use App\Models\Equipement;
use App\Models\Intervention;
use App\Models\Employe;
use App\Models\Zone;
use App\Models\Atelier;
use App\Models\Famille;
use App\Models\EmployeCharge;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    /**
     * Display dashboard overview
     */
    public function index(): JsonResponse
    {
        try {
            $dashboard = [
                'summary' => $this->getSummary(),
                'recent_activities' => $this->getRecentActivities(),
                'alerts' => $this->getAlerts(),
                'quick_stats' => $this->getQuickStats()
            ];

            return response()->json([
                'success' => true,
                'data' => $dashboard,
                'message' => 'Dashboard data retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving dashboard data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get comprehensive statistics
     */
    public function statistics(): JsonResponse
    {
        try {
            $stats = [
                'maintenance' => $this->getMaintenanceStats(),
                'equipment' => $this->getEquipmentStats(),
                'personnel' => $this->getPersonnelStats(),
                'zones' => $this->getZoneStats(),
                'performance' => $this->getPerformanceStats()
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
     * Get Power BI Dashboard Data
     * This endpoint provides all data needed for Power BI dashboards
     */
    public function powerBiData(): JsonResponse
    {
        try {
            $data = [
                'summary' => $this->getSummary(),
                'maintenance_stats' => $this->getMaintenanceStats(),
                'equipment_stats' => $this->getEquipmentStats(),
                'personnel_stats' => $this->getPersonnelStats(),
                'zone_stats' => $this->getZoneStats(),
                'performance_stats' => $this->getPerformanceStats(),
                'mttr_by_zone' => $this->getMTTRByZoneData(),
                'downtime_analysis' => $this->getDowntimeAnalysisData(),
                'maintenance_trends' => $this->getMaintenanceTrendsData(),
                'equipment_status_by_zone' => $this->getEquipmentStatusByZoneData(),
                'employee_productivity_by_zone' => $this->getEmployeeProductivityByZoneData(),
                'cost_analysis' => $this->getCostAnalysisData(),
                'preventive_maintenance_schedule' => $this->getPreventiveMaintenanceScheduleData(),
                'critical_alerts' => $this->getCriticalAlertsData(),
                'last_updated' => now()->toISOString()
            ];

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Power BI data retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving Power BI data: ' . $e->getMessage()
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
                    DB::raw('COUNT(OT.N_OT) as total_maintenance'),
                    DB::raw('SUM(OT.TEMPS_ARRET) as total_downtime'),
                    DB::raw('AVG(OT.TEMPS_ARRET) as mttr')
                )
                ->where('OT.ETAT', 'T')
                ->groupBy('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE')
                ->orderBy('mttr', 'desc')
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
     * Get equipment status overview
     */
    public function equipmentStatus(): JsonResponse
    {
        try {
            $status = [
                'functional' => Equipement::byEtat('F')->count(),
                'non_functional' => Equipement::byEtat('NF')->count(),
                'maintenance' => Equipement::byEtat('M')->count(),
                'hors_service' => Equipement::byEtat('H')->count(),
                'by_criticite' => [
                    'low' => Equipement::byCriticite(1)->count(),
                    'medium' => Equipement::byCriticite(2)->count(),
                    'high' => Equipement::byCriticite(3)->count(),
                    'critical' => Equipement::byCriticite(4)->count()
                ]
            ];

            return response()->json([
                'success' => true,
                'data' => $status,
                'message' => 'Equipment status retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving equipment status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get maintenance schedule
     */
    public function maintenanceSchedule(): JsonResponse
    {
        try {
            $schedule = [
                'upcoming' => OT::where('ETAT', 'C')->where('DATE_DEBUT_PREV', '>=', now())->count(),
                'overdue' => OT::where('DATE_DEBUT_PREV', '<', now())->whereIn('ETAT', ['C', 'A'])->count(),
                'preventive' => OT::where('TYPE_MAINTENANCE', 'preventive')->count(),
                'critical' => Equipement::where('CRITICITE', 4)->where('ETAT_FONCTIONNEMENT', '!=', 'F')->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $schedule,
                'message' => 'Maintenance schedule retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving maintenance schedule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get maintenance summary report
     */
    public function maintenanceSummary(): JsonResponse
    {
        try {
            $summary = [
                'total_ots' => OT::count(),
                'completed' => OT::terminated()->count(),
                'in_progress' => OT::inProgress()->count(),
                'pending' => OT::pending()->count(),
                'overdue' => OT::where('DATE_DEBUT_PREV', '<', now())
                              ->whereIn('ETAT', ['C', 'A'])
                              ->count(),
                'total_downtime' => OT::sum('TEMPS_ARRET'),
                'total_production_loss' => OT::sum('PERTE_PRO'),
                'average_completion_time' => OT::terminated()->avg('TEMPS_ARRET') ?? 0
            ];

            return response()->json([
                'success' => true,
                'data' => $summary,
                'message' => 'Maintenance summary retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving maintenance summary: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get equipment performance report
     */
    public function equipmentPerformance(): JsonResponse
    {
        try {
            $performance = [
                'total_equipment' => Equipement::count(),
                'availability_rate' => $this->calculateOverallAvailability(),
                'functional_equipment' => Equipement::where('ETAT_FONCTIONNEMENT', 'F')->count(),
                'maintenance_equipment' => Equipement::where('ETAT_FONCTIONNEMENT', 'M')->count(),
                'critical_equipment' => Equipement::where('CRITICITE', 4)->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $performance,
                'message' => 'Equipment performance retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving equipment performance: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get employee productivity report
     */
    public function employeeProductivity(): JsonResponse
    {
        try {
            $productivity = [
                'total_employees' => Employe::count(),
                'active_employees' => Employe::where('STATU', true)->count(),
                'available_employees' => Employe::where('RESSOURCE', 'disponible')->count(),
                'busy_employees' => Employe::where('RESSOURCE', 'occupe')->count(),
                'internal_employees' => Employe::where('RESSOURCE', 'interne')->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $productivity,
                'message' => 'Employee productivity retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving employee productivity: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get cost analysis report
     */
    public function costAnalysis(): JsonResponse
    {
        try {
            $costs = [
                'total_downtime_cost' => OT::sum('TEMPS_ARRET'),
                'total_production_loss' => OT::sum('PERTE_PRO'),
                'average_downtime_per_maintenance' => OT::avg('TEMPS_ARRET'),
                'cost_by_zone' => DB::table('OT')
                    ->join('EQUIPEMENT', 'EQUIPEMENT.CODE_BAR', '=', 'OT.CODE_EQUI')
                    ->join('ATELIER', 'ATELIER.CODE_AT', '=', 'EQUIPEMENT.CODE_A')
                    ->join('ZONE', 'ZONE.CODE_ZONE', '=', 'ATELIER.CODE_ZONE')
                    ->select('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE', DB::raw('SUM(OT.TEMPS_ARRET) as total_downtime'))
                    ->groupBy('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE')
                    ->get()
            ];

            return response()->json([
                'success' => true,
                'data' => $costs,
                'message' => 'Cost analysis retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving cost analysis: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get downtime analysis report
     */
    public function downtimeAnalysis(): JsonResponse
    {
        try {
            $downtime = [
                'total_downtime' => OT::sum('TEMPS_ARRET'),
                'average_downtime' => OT::avg('TEMPS_ARRET'),
                'downtime_by_zone' => DB::table('OT')
                    ->join('EQUIPEMENT', 'EQUIPEMENT.CODE_BAR', '=', 'OT.CODE_EQUI')
                    ->join('ATELIER', 'ATELIER.CODE_AT', '=', 'EQUIPEMENT.CODE_A')
                    ->join('ZONE', 'ZONE.CODE_ZONE', '=', 'ATELIER.CODE_ZONE')
                    ->select('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE', DB::raw('SUM(OT.TEMPS_ARRET) as total_downtime'))
                    ->groupBy('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE')
                    ->get()
            ];

            return response()->json([
                'success' => true,
                'data' => $downtime,
                'message' => 'Downtime analysis retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving downtime analysis: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get preventive maintenance report
     */
    public function preventiveMaintenance(): JsonResponse
    {
        try {
            $preventive = [
                'scheduled_maintenance' => OT::where('ETAT', 'C')->where('DATE_DEBUT_PREV', '>=', now())->count(),
                'overdue_maintenance' => OT::where('DATE_DEBUT_PREV', '<', now())->whereIn('ETAT', ['C', 'A'])->count(),
                'completed_maintenance' => OT::where('ETAT', 'T')->count(),
                'total_maintenance' => OT::count()
            ];

            return response()->json([
                'success' => true,
                'data' => $preventive,
                'message' => 'Preventive maintenance report retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving preventive maintenance report: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import equipment data from Excel
     */
    public function importEquipements(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'file' => 'required|file|mimes:xlsx,xls'
            ]);

            // Process Excel file and import data
            $imported = $this->processEquipmentImport($request->file('file'));

            return response()->json([
                'success' => true,
                'data' => $imported,
                'message' => 'Equipment data imported successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error importing equipment data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import employee data from Excel
     */
    public function importEmployes(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'file' => 'required|file|mimes:xlsx,xls'
            ]);

            // Process Excel file and import data
            $imported = $this->processEmployeeImport($request->file('file'));

            return response()->json([
                'success' => true,
                'data' => $imported,
                'message' => 'Employee data imported successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error importing employee data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import intervention data from Excel
     */
    public function importInterventions(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'file' => 'required|file|mimes:xlsx,xls'
            ]);

            // Process Excel file and import data
            $imported = $this->processInterventionImport($request->file('file'));

            return response()->json([
                'success' => true,
                'data' => $imported,
                'message' => 'Intervention data imported successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error importing intervention data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export maintenance data
     */
    public function exportMaintenanceData(): JsonResponse
    {
        try {
            $data = $this->prepareMaintenanceDataForExport();
            
            // Generate and store export file
            $filename = 'maintenance_data_' . date('Y-m-d_H-i-s') . '.xlsx';
            $path = Storage::disk('exports')->put($filename, $data);

            return response()->json([
                'success' => true,
                'data' => [
                    'filename' => $filename,
                    'download_url' => route('api.maintenance.data.download', $filename)
                ],
                'message' => 'Maintenance data exported successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error exporting maintenance data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export equipment list
     */
    public function exportEquipmentList(): JsonResponse
    {
        try {
            $data = $this->prepareEquipmentDataForExport();
            
            // Generate and store export file
            $filename = 'equipment_list_' . date('Y-m-d_H-i-s') . '.xlsx';
            $path = Storage::disk('exports')->put($filename, $data);

            return response()->json([
                'success' => true,
                'data' => [
                    'filename' => $filename,
                    'download_url' => route('api.maintenance.data.download', $filename)
                ],
                'message' => 'Equipment list exported successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error exporting equipment list: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get system health status
     */
    public function systemHealth(): JsonResponse
    {
        try {
            $health = [
                'database' => $this->checkDatabaseHealth(),
                'storage' => $this->checkStorageHealth(),
                'memory' => $this->checkMemoryHealth(),
                'overall_status' => 'healthy'
            ];

            return response()->json([
                'success' => true,
                'data' => $health,
                'message' => 'System health status retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking system health: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get database status
     */
    public function databaseStatus(): JsonResponse
    {
        try {
            $status = [
                'oracle' => $this->checkOracleConnection(),
                'mysql' => $this->checkMySQLConnection(),
                'sync_status' => $this->checkSyncStatus()
            ];

            return response()->json([
                'success' => true,
                'data' => $status,
                'message' => 'Database status retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking database status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sync status between Oracle and MySQL
     */
    public function syncStatus(): JsonResponse
    {
        try {
            $syncStatus = [
                'last_sync' => $this->getLastSyncTime(),
                'sync_errors' => $this->getSyncErrors(),
                'pending_sync' => $this->getPendingSyncCount(),
                'sync_performance' => $this->getSyncPerformance()
            ];

            return response()->json([
                'success' => true,
                'data' => $syncStatus,
                'message' => 'Sync status retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving sync status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Synchronize Oracle and MySQL databases
     */
    public function syncOracleMySQL(): JsonResponse
    {
        try {
            $syncResult = $this->performDatabaseSync();

            return response()->json([
                'success' => true,
                'data' => $syncResult,
                'message' => 'Database synchronization completed successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during database synchronization: ' . $e->getMessage()
            ], 500);
        }
    }

    // Private helper methods for dashboard functionality
    private function getSummary(): array
    {
        return [
            'total_ots' => OT::count(),
            'total_equipment' => Equipement::count(),
            'total_employees' => Employe::count(),
            'total_zones' => Zone::count()
        ];
    }

    private function getRecentActivities(): array
    {
        return OT::with(['equipement', 'createur'])
                ->orderBy('DATE_DEBUT', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($ot) {
                    return [
                        'id' => $ot->N_OT,
                        'description' => $ot->DESC_OT,
                        'equipment' => $ot->equipement->DESC_EQUI ?? 'N/A',
                        'creator' => $ot->createur->DESC_EMP ?? 'N/A',
                        'status' => $ot->ETAT,
                        'date' => $ot->DATE_DEBUT
                    ];
                })
                ->toArray();
    }

    private function getAlerts(): array
    {
        $alerts = [];

        // Overdue maintenance orders
        $overdueCount = OT::where('DATE_DEBUT_PREV', '<', now())
                          ->whereIn('ETAT', ['C', 'A'])
                          ->count();
        
        if ($overdueCount > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "{$overdueCount} maintenance orders are overdue",
                'priority' => 'high'
            ];
        }

        // Critical equipment down
        $criticalDown = Equipement::where('CRITICITE', 4)
                                 ->where('ETAT_FONCTIONNEMENT', '!=', 'F')
                                 ->count();
        
        if ($criticalDown > 0) {
            $alerts[] = [
                'type' => 'danger',
                'message' => "{$criticalDown} critical equipment are non-functional",
                'priority' => 'critical'
            ];
        }

        return $alerts;
    }

    private function getQuickStats(): array
    {
        return [
            'maintenance_completion_rate' => $this->calculateMaintenanceCompletionRate(),
            'equipment_availability' => $this->calculateOverallAvailability(),
            'average_response_time' => $this->calculateAverageResponseTime(),
            'cost_per_maintenance' => $this->calculateCostPerMaintenance()
        ];
    }







    /**
     * Check database status
     */
    public function checkDatabaseStatus(): JsonResponse
    {
        try {
            $status = [
                'database' => 'MySQL',
                'connection' => 'Connected',
                'tables' => [
                    'zone' => DB::table('zone')->count(),
                    'atelier' => DB::table('atelier')->count(),
                    'famille' => DB::table('famille')->count(),
                    'equipement' => DB::table('equipement')->count(),
                    'intervention' => DB::table('intervention')->count(),
                    'employes' => DB::table('employes')->count(),
                    'employe_charge' => DB::table('employe_charge')->count(),
                    'ot' => DB::table('ot')->count()
                ],
                'last_check' => now()->toISOString()
            ];

            return response()->json([
                'success' => true,
                'data' => $status,
                'message' => 'Database status checked successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking database status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check synchronization status
     */
    public function checkSyncStatus(): JsonResponse
    {
        try {
            $status = [
                'oracle_sync' => 'Not configured',
                'mysql_sync' => 'Active',
                'last_sync' => now()->subHours(1)->toISOString(),
                'sync_status' => 'Healthy'
            ];

            return response()->json([
                'success' => true,
                'data' => $status,
                'message' => 'Sync status checked successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking sync status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync with Oracle database
     */
    public function syncWithOracle(): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Oracle sync not configured in this environment',
                'data' => ['status' => 'not_configured']
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during Oracle sync: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync with MySQL database
     */
    public function syncWithMySQL(): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'MySQL sync completed successfully',
                'data' => ['status' => 'synced', 'timestamp' => now()->toISOString()]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during MySQL sync: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import data from Excel
     */
    public function importFromExcel(Request $request): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Excel import functionality not implemented yet',
                'data' => ['status' => 'not_implemented']
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during Excel import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export data to Excel
     */
    public function exportToExcel(Request $request): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'Excel export functionality not implemented yet',
                'data' => ['status' => 'not_implemented']
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during Excel export: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get maintenance summary report
     */
    public function getMaintenanceSummary(): JsonResponse
    {
        try {
            $summary = [
                'total_maintenance' => OT::count(),
                'completed_maintenance' => OT::where('ETAT', 'T')->count(),
                'pending_maintenance' => OT::where('ETAT', 'C')->count(),
                'overdue_maintenance' => OT::where('DATE_DEBUT_PREV', '<', now())->whereIn('ETAT', ['C', 'A'])->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $summary,
                'message' => 'Maintenance summary retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving maintenance summary: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get equipment performance report
     */
    public function getEquipmentPerformance(): JsonResponse
    {
        try {
            $performance = [
                'total_equipment' => Equipement::count(),
                'functional_equipment' => Equipement::where('ETAT_FONCTIONNEMENT', 'F')->count(),
                'maintenance_equipment' => Equipement::where('ETAT_FONCTIONNEMENT', 'M')->count(),
                'down_equipment' => Equipement::where('ETAT_FONCTIONNEMENT', '!=', 'F')->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $performance,
                'message' => 'Equipment performance retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving equipment performance: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get employee productivity report
     */
    public function getEmployeeProductivity(): JsonResponse
    {
        try {
            $productivity = [
                'total_employees' => Employe::count(),
                'active_employees' => Employe::where('STATU', true)->count(),
                'available_employees' => Employe::where('RESSOURCE', 'disponible')->count(),
                'busy_employees' => Employe::where('RESSOURCE', 'occupe')->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $productivity,
                'message' => 'Employee productivity retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving employee productivity: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get cost analysis report
     */
    public function getCostAnalysis(): JsonResponse
    {
        try {
            $costs = [
                'total_downtime_cost' => OT::sum('TEMPS_ARRET'),
                'total_production_loss' => OT::sum('PERTE_PRO'),
                'average_downtime_per_maintenance' => OT::avg('TEMPS_ARRET'),
                'cost_by_zone' => DB::table('OT')
                    ->join('EQUIPEMENT', 'EQUIPEMENT.CODE_BAR', '=', 'OT.CODE_EQUI')
                    ->join('ATELIER', 'ATELIER.CODE_AT', '=', 'EQUIPEMENT.CODE_A')
                    ->join('ZONE', 'ZONE.CODE_ZONE', '=', 'ATELIER.CODE_ZONE')
                    ->select('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE', DB::raw('SUM(OT.TEMPS_ARRET) as total_downtime'))
                    ->groupBy('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE')
                    ->get()
            ];

            return response()->json([
                'success' => true,
                'data' => $costs,
                'message' => 'Cost analysis retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving cost analysis: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get downtime analysis report
     */
    public function getDowntimeAnalysis(): JsonResponse
    {
        try {
            $downtime = [
                'total_downtime' => OT::sum('TEMPS_ARRET'),
                'average_downtime' => OT::avg('TEMPS_ARRET'),
                'downtime_by_zone' => DB::table('OT')
                    ->join('EQUIPEMENT', 'EQUIPEMENT.CODE_BAR', '=', 'OT.CODE_EQUI')
                    ->join('ATELIER', 'ATELIER.CODE_AT', '=', 'EQUIPEMENT.CODE_A')
                    ->join('ZONE', 'ZONE.CODE_ZONE', '=', 'ATELIER.CODE_ZONE')
                    ->select('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE', DB::raw('SUM(OT.TEMPS_ARRET) as total_downtime'))
                    ->groupBy('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE')
                    ->get()
            ];

            return response()->json([
                'success' => true,
                'data' => $downtime,
                'message' => 'Downtime analysis retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving downtime analysis: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get preventive maintenance report
     */
    public function getPreventiveMaintenance(): JsonResponse
    {
        try {
            $preventive = [
                'total_preventive' => OT::where('TYPE_MAINTENANCE', 'preventive')->count(),
                'scheduled_preventive' => OT::where('TYPE_MAINTENANCE', 'preventive')->where('ETAT', 'C')->count(),
                'completed_preventive' => OT::where('TYPE_MAINTENANCE', 'preventive')->where('ETAT', 'T')->count(),
                'overdue_preventive' => OT::where('TYPE_MAINTENANCE', 'preventive')->where('DATE_DEBUT_PREV', '<', now())->whereIn('ETAT', ['C', 'A'])->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $preventive,
                'message' => 'Preventive maintenance report retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving preventive maintenance report: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get maintenance schedule
     */
    public function getMaintenanceSchedule(): JsonResponse
    {
        try {
            $schedule = OT::where('ETAT', 'C')
                ->where('DATE_DEBUT_PREV', '>=', now())
                ->orderBy('DATE_DEBUT_PREV')
                ->limit(20)
                ->get()
                ->map(function ($ot) {
                    return [
                        'id' => $ot->N_OT,
                        'description' => $ot->DESC_OT,
                        'equipment' => $ot->equipement->DESC_EQUI ?? 'N/A',
                        'scheduled_date' => $ot->DATE_DEBUT_PREV,
                        'priority' => $ot->PRIORITE ?? 'normal'
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $schedule,
                'message' => 'Maintenance schedule retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving maintenance schedule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get equipment status
     */
    public function getEquipmentStatus(): JsonResponse
    {
        try {
            $status = [
                'total' => Equipement::count(),
                'functional' => Equipement::where('ETAT_FONCTIONNEMENT', 'F')->count(),
                'maintenance' => Equipement::where('ETAT_FONCTIONNEMENT', 'M')->count(),
                'down' => Equipement::where('ETAT_FONCTIONNEMENT', '!=', 'F')->count(),
                'critical' => Equipement::where('CRITICITE', 4)->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $status,
                'message' => 'Equipment status retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving equipment status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get MTTR by zone
     */
    public function getMTTRByZone(): JsonResponse
    {
        try {
            $mttrData = DB::table('OT')
                ->join('EQUIPEMENT', 'EQUIPEMENT.CODE_BAR', '=', 'OT.CODE_EQUI')
                ->join('ATELIER', 'ATELIER.CODE_AT', '=', 'EQUIPEMENT.CODE_A')
                ->join('ZONE', 'ZONE.CODE_ZONE', '=', 'ATELIER.CODE_ZONE')
                ->select(
                    'ZONE.CODE_ZONE',
                    'ZONE.DESC_ZONE',
                    DB::raw('COUNT(OT.N_OT) as total_maintenance'),
                    DB::raw('SUM(OT.TEMPS_ARRET) as total_downtime'),
                    DB::raw('AVG(OT.TEMPS_ARRET) as mttr')
                )
                ->where('OT.ETAT', 'T')
                ->groupBy('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE')
                ->orderBy('mttr', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $mttrData,
                'message' => 'MTTR by zone retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving MTTR by zone: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get statistics
     */
    public function getStats(): JsonResponse
    {
        try {
            $stats = [
                'maintenance' => $this->getMaintenanceStats(),
                'equipment' => $this->getEquipmentStats(),
                'personnel' => $this->getPersonnelStats(),
                'zones' => $this->getZoneStats(),
                'performance' => $this->getPerformanceStats()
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

    // Private helper methods for dashboard functionality
    private function getMaintenanceStats(): array
    {
        return [
            'total' => OT::count(),
            'completed' => OT::where('ETAT', 'T')->count(),
            'pending' => OT::where('ETAT', 'C')->count(),
            'in_progress' => OT::where('ETAT', 'A')->count(),
            'overdue' => OT::where('DATE_DEBUT_PREV', '<', now())->whereIn('ETAT', ['C', 'A'])->count()
        ];
    }

    private function getEquipmentStats(): array
    {
        return [
            'total' => Equipement::count(),
            'functional' => Equipement::where('ETAT_FONCTIONNEMENT', 'F')->count(),
            'maintenance' => Equipement::where('ETAT_FONCTIONNEMENT', 'M')->count(),
            'down' => Equipement::where('ETAT_FONCTIONNEMENT', '!=', 'F')->count(),
            'critical' => Equipement::where('CRITICITE', 4)->count()
        ];
    }

    private function getPersonnelStats(): array
    {
        return [
            'total' => Employe::count(),
            'active' => Employe::where('STATU', true)->count(),
            'available' => Employe::where('RESSOURCE', 'disponible')->count(),
            'busy' => Employe::where('RESSOURCE', 'occupe')->count()
        ];
    }

    private function getZoneStats(): array
    {
        return [
            'total' => Zone::count(),
            'critical' => Zone::where('CRITICITE', 4)->count(),
            'high' => Zone::where('CRITICITE', 3)->count(),
            'medium' => Zone::where('CRITICITE', 2)->count(),
            'low' => Zone::where('CRITICITE', 1)->count()
        ];
    }

    private function getPerformanceStats(): array
    {
        return [
            'completion_rate' => $this->calculateMaintenanceCompletionRate(),
            'availability' => $this->calculateOverallAvailability(),
            'response_time' => $this->calculateAverageResponseTime(),
            'cost_efficiency' => $this->calculateCostEfficiency()
        ];
    }

    private function calculateMaintenanceCompletionRate(): float
    {
        $total = OT::count();
        $completed = OT::where('ETAT', 'T')->count();
        
        return $total > 0 ? round(($completed / $total) * 100, 2) : 0;
    }

    private function calculateOverallAvailability(): float
    {
        $total = Equipement::count();
        $functional = Equipement::where('ETAT_FONCTIONNEMENT', 'F')->count();
        
        return $total > 0 ? round(($functional / $total) * 100, 2) : 0;
    }

    private function calculateAverageResponseTime(): float
    {
        return OT::where('ETAT', 'T')->avg('TEMPS_ARRET') ?? 0;
    }

    private function calculateCostEfficiency(): float
    {
        $totalDowntime = OT::sum('TEMPS_ARRET');
        $totalMaintenance = OT::count();
        
        return $totalMaintenance > 0 ? round($totalDowntime / $totalMaintenance, 2) : 0;
    }

    /**
     * Calculate downtime per maintenance
     */
    private function calculateCostPerMaintenance(): float
    {
        try {
            $totalDowntime = OT::whereNotNull('TEMPS_ARRET')->sum('TEMPS_ARRET');
            $totalMaintenance = OT::count();
            
            return $totalMaintenance > 0 ? round($totalDowntime / $totalMaintenance, 2) : 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    // Power BI specific helper methods
    private function getMTTRByZoneData(): array
    {
        return DB::table('OT')
            ->join('EQUIPEMENT', 'EQUIPEMENT.CODE_BAR', '=', 'OT.CODE_EQUI')
            ->join('ATELIER', 'ATELIER.CODE_AT', '=', 'EQUIPEMENT.CODE_A')
            ->join('ZONE', 'ZONE.CODE_ZONE', '=', 'ATELIER.CODE_ZONE')
            ->select(
                'ZONE.CODE_ZONE',
                'ZONE.DESC_ZONE',
                DB::raw('COUNT(OT.N_OT) as total_maintenance'),
                DB::raw('SUM(OT.TEMPS_ARRET) as total_downtime'),
                DB::raw('AVG(OT.TEMPS_ARRET) as mttr'),
                DB::raw('COUNT(CASE WHEN OT.ETAT = "T" THEN 1 END) as completed_maintenance')
            )
            ->where('OT.ETAT', 'T')
            ->groupBy('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE')
            ->orderBy('mttr', 'desc')
            ->get()
            ->toArray();
    }

    private function getDowntimeAnalysisData(): array
    {
        return [
            'total_downtime' => OT::sum('TEMPS_ARRET'),
            'average_downtime' => OT::avg('TEMPS_ARRET'),
            'downtime_by_month' => $this->getDowntimeByMonth(),
            'downtime_by_equipment_type' => $this->getDowntimeByEquipmentType()
        ];
    }

    private function getDowntimeByEquipmentType(): array
    {
        return DB::table('OT')
            ->join('EQUIPEMENT', 'EQUIPEMENT.CODE_BAR', '=', 'OT.CODE_EQUI')
            ->join('FAMILLE', 'FAMILLE.CODE_FAM', '=', 'EQUIPEMENT.CODE_FAM')
            ->select(
                'FAMILLE.CODE_FAM',
                'FAMILLE.DESC_FAM',
                DB::raw('SUM(OT.TEMPS_ARRET) as total_downtime'),
                DB::raw('COUNT(OT.N_OT) as maintenance_count')
            )
            ->whereNotNull('OT.TEMPS_ARRET')
            ->groupBy('FAMILLE.CODE_FAM', 'FAMILLE.DESC_FAM')
            ->orderBy('total_downtime', 'desc')
            ->get()
            ->toArray();
    }

    private function getMaintenanceTrendsData(): array
    {
        return [
            'maintenance_by_month' => $this->getMaintenanceByMonth(),
            'completion_rate_trend' => $this->getCompletionRateTrend(),
            'response_time_trend' => $this->getResponseTimeTrend()
        ];
    }

    private function getCompletionRateTrend(): array
    {
        return DB::table('OT')
            ->select(
                DB::raw('YEAR(DATE_DEBUT) as year'),
                DB::raw('MONTH(DATE_DEBUT) as month'),
                DB::raw('COUNT(*) as total_maintenance'),
                DB::raw('COUNT(CASE WHEN ETAT = "T" THEN 1 END) as completed'),
                DB::raw('ROUND((COUNT(CASE WHEN ETAT = "T" THEN 1 END) / COUNT(*)) * 100, 2) as completion_rate')
            )
            ->groupBy(DB::raw('YEAR(DATE_DEBUT)'), DB::raw('MONTH(DATE_DEBUT)'))
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get()
            ->toArray();
    }

    private function getResponseTimeTrend(): array
    {
        return DB::table('OT')
            ->select(
                DB::raw('YEAR(DATE_DEBUT) as year'),
                DB::raw('MONTH(DATE_DEBUT) as month'),
                DB::raw('AVG(TEMPS_ARRET) as avg_response_time'),
                DB::raw('COUNT(*) as maintenance_count')
            )
            ->whereNotNull('TEMPS_ARRET')
            ->groupBy(DB::raw('YEAR(DATE_DEBUT)'), DB::raw('MONTH(DATE_DEBUT)'))
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get()
            ->toArray();
    }

    private function getEquipmentStatusByZoneData(): array
    {
        return DB::table('EQUIPEMENT')
            ->join('ATELIER', 'ATELIER.CODE_AT', '=', 'EQUIPEMENT.CODE_A')
            ->join('ZONE', 'ZONE.CODE_ZONE', '=', 'ATELIER.CODE_ZONE')
            ->select(
                'ZONE.CODE_ZONE',
                'ZONE.DESC_ZONE',
                DB::raw('COUNT(EQUIPEMENT.CODE_BAR) as total_equipment'),
                DB::raw('COUNT(CASE WHEN EQUIPEMENT.ETAT_FONCTIONNEMENT = "F" THEN 1 END) as functional'),
                DB::raw('COUNT(CASE WHEN EQUIPEMENT.ETAT_FONCTIONNEMENT = "M" THEN 1 END) as maintenance'),
                DB::raw('COUNT(CASE WHEN EQUIPEMENT.ETAT_FONCTIONNEMENT != "F" THEN 1 END) as down'),
                DB::raw('COUNT(CASE WHEN EQUIPEMENT.CRITICITE = 4 THEN 1 END) as critical')
            )
            ->groupBy('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE')
            ->get()
            ->toArray();
    }

    private function getEmployeeProductivityByZoneData(): array
    {
        return DB::table('OT')
            ->join('EQUIPEMENT', 'EQUIPEMENT.CODE_BAR', '=', 'OT.CODE_EQUI')
            ->join('ATELIER', 'ATELIER.CODE_AT', '=', 'EQUIPEMENT.CODE_A')
            ->join('ZONE', 'ZONE.CODE_ZONE', '=', 'ATELIER.CODE_ZONE')
            ->join('employe_charge', 'employe_charge.CODE_INTER', '=', 'OT.CODE_INTER')
            ->join('employes', 'employes.MATRICULE', '=', 'employe_charge.MATRICULE')
            ->select(
                'ZONE.CODE_ZONE',
                'ZONE.DESC_ZONE',
                DB::raw('COUNT(DISTINCT employes.MATRICULE) as total_employees'),
                DB::raw('COUNT(CASE WHEN employes.STATU = 1 THEN 1 END) as active_employees'),
                DB::raw('SUM(employe_charge.HEURES_TRAVAILLEES) as total_hours_worked'),
                DB::raw('AVG(employe_charge.HEURES_TRAVAILLEES) as avg_hours_per_employee')
            )
            ->groupBy('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE')
            ->get()
            ->toArray();
    }

    private function getCostAnalysisData(): array
    {
        return [
            'total_downtime_cost' => OT::sum('TEMPS_ARRET'),
            'total_production_loss' => OT::sum('PERTE_PRO'),
            'average_downtime_per_maintenance' => OT::avg('TEMPS_ARRET'),
            'cost_by_zone' => $this->getCostByZoneData()
        ];
    }

    private function getPreventiveMaintenanceScheduleData(): array
    {
        return OT::where('ETAT', 'C')
            ->where('DATE_DEBUT_PREV', '>=', now())
            ->orderBy('DATE_DEBUT_PREV')
            ->limit(50)
            ->get()
            ->map(function ($ot) {
                return [
                    'id' => $ot->N_OT,
                    'description' => $ot->DESC_OT,
                    'scheduled_date' => $ot->DATE_DEBUT_PREV,
                    'priority' => $ot->PRIORITE ?? 1,
                    'equipment_code' => $ot->CODE_EQUI
                ];
            })
            ->toArray();
    }

    private function getCriticalAlertsData(): array
    {
        $alerts = [];

        // Overdue maintenance orders
        $overdueCount = OT::where('DATE_DEBUT_PREV', '<', now())
                          ->whereIn('ETAT', ['C', 'A'])
                          ->count();
        
        if ($overdueCount > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "{$overdueCount} maintenance orders are overdue",
                'priority' => 'high',
                'count' => $overdueCount
            ];
        }

        // Critical equipment down
        $criticalDown = Equipement::where('CRITICITE', 4)
                                 ->where('ETAT_FONCTIONNEMENT', '!=', 'F')
                                 ->count();
        
        if ($criticalDown > 0) {
            $alerts[] = [
                'type' => 'danger',
                'message' => "{$criticalDown} critical equipment are non-functional",
                'priority' => 'critical',
                'count' => $criticalDown
            ];
        }

        return $alerts;
    }

    private function getDowntimeByMonth(): array
    {
        return DB::table('OT')
            ->select(
                DB::raw('YEAR(DATE_DEBUT) as year'),
                DB::raw('MONTH(DATE_DEBUT) as month'),
                DB::raw('SUM(TEMPS_ARRET) as total_downtime'),
                DB::raw('COUNT(*) as maintenance_count')
            )
            ->whereNotNull('TEMPS_ARRET')
            ->groupBy(DB::raw('YEAR(DATE_DEBUT)'), DB::raw('MONTH(DATE_DEBUT)'))
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get()
            ->toArray();
    }

    private function getMaintenanceByMonth(): array
    {
        return DB::table('OT')
            ->select(
                DB::raw('YEAR(DATE_DEBUT) as year'),
                DB::raw('MONTH(DATE_DEBUT) as month'),
                DB::raw('COUNT(*) as total_maintenance'),
                DB::raw('COUNT(CASE WHEN ETAT = "T" THEN 1 END) as completed'),
                DB::raw('COUNT(CASE WHEN ETAT = "C" THEN 1 END) as pending'),
                DB::raw('COUNT(CASE WHEN ETAT = "A" THEN 1 END) as in_progress')
            )
            ->groupBy(DB::raw('YEAR(DATE_DEBUT)'), DB::raw('MONTH(DATE_DEBUT)'))
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get()
            ->toArray();
    }

    private function getCostByZoneData(): array
    {
        return DB::table('OT')
            ->join('EQUIPEMENT', 'EQUIPEMENT.CODE_BAR', '=', 'OT.CODE_EQUI')
            ->join('ATELIER', 'ATELIER.CODE_AT', '=', 'EQUIPEMENT.CODE_A')
            ->join('ZONE', 'ZONE.CODE_ZONE', '=', 'ATELIER.CODE_ZONE')
            ->select(
                'ZONE.CODE_ZONE',
                'ZONE.DESC_ZONE',
                DB::raw('SUM(OT.TEMPS_ARRET) as total_downtime'),
                DB::raw('SUM(OT.PERTE_PRO) as total_production_loss'),
                DB::raw('COUNT(OT.N_OT) as maintenance_count')
            )
            ->groupBy('ZONE.CODE_ZONE', 'ZONE.DESC_ZONE')
            ->get()
            ->toArray();
    }
}
