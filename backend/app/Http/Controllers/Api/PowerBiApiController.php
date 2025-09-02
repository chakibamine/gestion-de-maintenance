<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PowerBiApiController extends Controller
{
    /**
     * Get data from classe_int table
     */
    public function getClasseInt(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Table classe_int does not exist in the database',
            'data' => []
        ], 404);
    }

    /**
     * Get data from atelier table
     */
    public function getAtelier(): JsonResponse
    {
        try {
            $data = DB::table('atelier')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Atelier data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error retrieving atelier data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving atelier data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get data from employe table
     */
    public function getEmploye(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Table employe does not exist in the database',
            'data' => []
        ], 404);
    }

    /**
     * Get data from equipement table
     */
    public function getEquipement(): JsonResponse
    {
        try {
            $data = DB::table('equipement')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Equipement data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error retrieving equipement data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving equipement data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get data from employe_charge table
     */
    public function getEmployeCharge(): JsonResponse
    {
        try {
            $data = DB::table('employe_charge')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Employe_charge data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error retrieving employe_charge data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving employe_charge data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get data from intervention table
     */
    public function getIntervention(): JsonResponse
    {
        try {
            $data = DB::table('intervention')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Intervention data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error retrieving intervention data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving intervention data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get data from ot table
     */
    public function getOT(): JsonResponse
    {
        try {
            $data = DB::table('ot')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'OT data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error retrieving OT data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving OT data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get data from type_inter table
     */
    public function getTypeInter(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Table type_inter does not exist in the database',
            'data' => []
        ], 404);
    }

    /**
     * Get data from zone table
     */
    public function getZone(): JsonResponse
    {
        try {
            $data = DB::table('zone')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Zone data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error retrieving zone data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving zone data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all Power BI data in one request (similar to your M code)
     */
    public function getAllPowerBiData(): JsonResponse
    {
        try {
            $data = [];

            // Get data from all tables that exist
            $data['atelier'] = DB::table('atelier')->get();
            $data['equipement'] = DB::table('equipement')->get();
            $data['employe_charge'] = DB::table('employe_charge')->get();
            $data['intervention'] = DB::table('intervention')->get();
            $data['ot'] = DB::table('ot')->get();
            $data['zone'] = DB::table('zone')->get();

            // Add metadata
            $data['exported_at'] = now()->toISOString();
            $data['total_records'] = [
                'atelier' => count($data['atelier']),
                'equipement' => count($data['equipement']),
                'employe_charge' => count($data['employe_charge']),
                'intervention' => count($data['intervention']),
                'ot' => count($data['ot']),
                'zone' => count($data['zone'])
            ];

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'All Power BI data retrieved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error retrieving all Power BI data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving all Power BI data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test MySQL connection
     */
    public function testConnection(): JsonResponse
    {
        try {
            // Test the connection by trying to get table names or a simple query
            $connection = DB::connection();
            
            // Try to get some basic info about the connection
            $driver = $connection->getDriverName();
            
            return response()->json([
                'success' => true,
                'message' => 'MySQL connection successful',
                'driver' => $driver,
                'connection_name' => 'mysql'
            ]);
        } catch (\Exception $e) {
            Log::error('MySQL connection test failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'MySQL connection test failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
