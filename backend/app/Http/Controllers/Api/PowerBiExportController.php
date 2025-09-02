<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PowerBiExportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PowerBiExportController extends Controller
{
    protected $exportService;

    public function __construct(PowerBiExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    /**
     * Export all Power BI data to MySQL
     */
    public function exportToMySQL(): JsonResponse
    {
        try {
            $result = $this->exportService->exportToMySQL();
            
            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data exported to MySQL successfully',
                    'results' => $result['results']
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Export failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get data from MySQL for Power BI
     */
    public function getMySQLData(Request $request): JsonResponse
    {
        try {
            $table = $request->get('table', 'ot_powerbi');
            $limit = $request->get('limit', 1000);
            
            $data = \DB::connection('mysql')
                ->table($table)
                ->limit($limit)
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $data,
                'table' => $table,
                'count' => count($data)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available tables
     */
    public function getAvailableTables(): JsonResponse
    {
        try {
            $tables = [
                'ot_powerbi' => 'Maintenance Orders',
                'equipment_powerbi' => 'Equipment',
                'zone_powerbi' => 'Zones',
                'intervention_powerbi' => 'Interventions',
                'employee_powerbi' => 'Employees',
                'employee_charge_powerbi' => 'Employee Charges',
                'maintenance_metrics_powerbi' => 'Maintenance Metrics',
                'downtime_analysis_powerbi' => 'Downtime Analysis',
                'zone_performance_powerbi' => 'Zone Performance',
                'equipment_performance_powerbi' => 'Equipment Performance',
                'employee_productivity_powerbi' => 'Employee Productivity',
                'cost_analysis_powerbi' => 'Cost Analysis',
                'preventive_maintenance_powerbi' => 'Preventive Maintenance',
                'critical_alerts_powerbi' => 'Critical Alerts'
            ];
            
            return response()->json([
                'success' => true,
                'tables' => $tables
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving tables: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get table schema
     */
    public function getTableSchema(Request $request): JsonResponse
    {
        try {
            $table = $request->get('table');
            
            if (!$table) {
                return response()->json([
                    'success' => false,
                    'message' => 'Table name is required'
                ], 400);
            }
            
            $schema = \DB::connection('mysql')
                ->select("DESCRIBE {$table}");
            
            return response()->json([
                'success' => true,
                'table' => $table,
                'schema' => $schema
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving schema: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sample data from a table
     */
    public function getSampleData(Request $request): JsonResponse
    {
        try {
            $table = $request->get('table');
            $limit = $request->get('limit', 10);
            
            if (!$table) {
                return response()->json([
                    'success' => false,
                    'message' => 'Table name is required'
                ], 400);
            }
            
            $data = \DB::connection('mysql')
                ->table($table)
                ->limit($limit)
                ->get();
            
            return response()->json([
                'success' => true,
                'table' => $table,
                'data' => $data,
                'count' => count($data)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving sample data: ' . $e->getMessage()
            ], 500);
        }
    }
}
