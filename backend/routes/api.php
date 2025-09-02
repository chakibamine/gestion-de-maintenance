<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
// use App\Http\Controllers\Api\OpticienController;
// use App\Http\Controllers\Api\OpticienUserController;
// use App\Http\Controllers\Api\CommandController;
// use App\Http\Controllers\Api\FournisseurController;
// use App\Http\Controllers\Api\ComptabiliteController;
// use App\Http\Controllers\Api\CommandeReglementController;
// use App\Http\Controllers\Api\ClientController;
// use App\Http\Controllers\Api\DossierController;
// use App\Http\Controllers\Api\DossierElementController;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::post('register', [AuthController::class, 'register'])->name('register');
Route::post('verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('resend-otp', [AuthController::class, 'resendOtp']);
Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('reset-password', [AuthController::class, 'resetPassword']);
Route::post('validate-reset-otp', [AuthController::class, 'validateResetOtp']);

// TEMPORARY: Public test endpoints for development (remove in production)
Route::get('test/zones', [App\Http\Controllers\Api\ZoneController::class, 'index']);
Route::get('test/ateliers', [App\Http\Controllers\Api\AtelierController::class, 'index']);
Route::get('test/equipements', [App\Http\Controllers\Api\EquipementController::class, 'index']);
Route::get('test/interventions', [App\Http\Controllers\Api\InterventionController::class, 'index']);
Route::get('test/employees', [App\Http\Controllers\Api\EmployeController::class, 'index']);
Route::get('test/ots', [App\Http\Controllers\Api\OTController::class, 'index']);
Route::get('test/familles', [App\Http\Controllers\Api\FamilleController::class, 'index']);
Route::get('test/employe-charges', [App\Http\Controllers\Api\EmployeChargeController::class, 'index']);

// Power BI Data Endpoint (Public for development)
Route::get('test/powerbi-data', [App\Http\Controllers\Api\DashboardController::class, 'powerBiData']);

// Power BI API Data Endpoints (Public for development)
Route::prefix('powerbi-api')->group(function () {
    Route::get('test-connection', [App\Http\Controllers\Api\PowerBiApiController::class, 'testConnection']);
    Route::get('classe-int', [App\Http\Controllers\Api\PowerBiApiController::class, 'getClasseInt']);
    Route::get('atelier', [App\Http\Controllers\Api\PowerBiApiController::class, 'getAtelier']);
    Route::get('employe', [App\Http\Controllers\Api\PowerBiApiController::class, 'getEmploye']);
    Route::get('equipement', [App\Http\Controllers\Api\PowerBiApiController::class, 'getEquipement']);
    Route::get('employe-charge', [App\Http\Controllers\Api\PowerBiApiController::class, 'getEmployeCharge']);
    Route::get('intervention', [App\Http\Controllers\Api\PowerBiApiController::class, 'getIntervention']);
    Route::get('ot', [App\Http\Controllers\Api\PowerBiApiController::class, 'getOT']);
    Route::get('type-inter', [App\Http\Controllers\Api\PowerBiApiController::class, 'getTypeInter']);
    Route::get('zone', [App\Http\Controllers\Api\PowerBiApiController::class, 'getZone']);
    Route::get('all-data', [App\Http\Controllers\Api\PowerBiApiController::class, 'getAllPowerBiData']);
});

// Statistics Endpoint (Public for development)
Route::get('test/statistics', [App\Http\Controllers\Api\DashboardController::class, 'statistics']);

// Public opticien registration
// Route::post('opticiens/register', [OpticienController::class, 'createWithUser']);

// Protected routes
Route::group(['middleware' => 'auth:api'], function () {
        // Auth routes
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('user-profile', [AuthController::class, 'userProfile']);
        
        // User management routes
        Route::get('users', [UserController::class, 'index']);
        Route::get('users/{id}', [UserController::class, 'show']);
        Route::put('profile', [UserController::class, 'updateProfile']);
        Route::put('change-password', [UserController::class, 'changePassword']);
        Route::delete('profile', [UserController::class, 'destroy']);
        
        
    });

    // Public route for report generation (authentication handled via URL parameter)
    // Route::get('comptabilite/bilan/html', [ComptabiliteController::class, 'renderMonthlyBilan']);

           

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Maintenance Management System Routes (PROTECTED WITH JWT AUTH + ROLE-BASED ACCESS)
Route::prefix('maintenance')->middleware(['auth:api', 'maintenance.access'])->group(function () {
    // Dashboard and Analytics
    Route::get('/dashboard', [App\Http\Controllers\Api\DashboardController::class, 'index']);
    Route::get('/dashboard/stats', [App\Http\Controllers\Api\DashboardController::class, 'getStats']);
    Route::get('/dashboard/mttr-by-zone', [App\Http\Controllers\Api\DashboardController::class, 'getMTTRByZone']);
    Route::get('/dashboard/equipment-status', [App\Http\Controllers\Api\DashboardController::class, 'getEquipmentStatus']);
    Route::get('/dashboard/maintenance-schedule', [App\Http\Controllers\Api\DashboardController::class, 'getMaintenanceSchedule']);
    
    // Reports
    Route::get('/reports/maintenance-summary', [App\Http\Controllers\Api\DashboardController::class, 'getMaintenanceSummary']);
    Route::get('/reports/equipment-performance', [App\Http\Controllers\Api\DashboardController::class, 'getEquipmentPerformance']);
    Route::get('/reports/employee-productivity', [App\Http\Controllers\Api\DashboardController::class, 'getEmployeeProductivity']);
    Route::get('/reports/cost-analysis', [App\Http\Controllers\Api\DashboardController::class, 'getCostAnalysis']);
    Route::get('/reports/downtime-analysis', [App\Http\Controllers\Api\DashboardController::class, 'getDowntimeAnalysis']);
    Route::get('/reports/preventive-maintenance', [App\Http\Controllers\Api\DashboardController::class, 'getPreventiveMaintenance']);
    
    // Data Import/Export (Admin only)
    Route::post('/import/excel', [App\Http\Controllers\Api\DashboardController::class, 'importFromExcel'])->middleware('maintenance.access:admin');
    Route::get('/export/excel', [App\Http\Controllers\Api\DashboardController::class, 'exportToExcel'])->middleware('maintenance.access:export');
    
    // System Health (Admin only)
    Route::get('/health/database', [App\Http\Controllers\Api\DashboardController::class, 'checkDatabaseStatus'])->middleware('maintenance.access:admin');
    Route::get('/health/sync', [App\Http\Controllers\Api\DashboardController::class, 'checkSyncStatus'])->middleware('maintenance.access:admin');
    Route::post('/health/sync-oracle', [App\Http\Controllers\Api\DashboardController::class, 'syncWithOracle'])->middleware('maintenance.access:admin');
    Route::post('/health/sync-mysql', [App\Http\Controllers\Api\DashboardController::class, 'syncWithMySQL'])->middleware('maintenance.access:admin');
    
    // OT (Maintenance Orders) Management
    Route::apiResource('ots', App\Http\Controllers\Api\OTController::class);
    Route::post('/ots/{ot}/complete', [App\Http\Controllers\Api\OTController::class, 'complete']);
    Route::get('/ots/stats/overdue', [App\Http\Controllers\Api\OTController::class, 'getOverdueStats']);
    Route::post('/ots/upload-excel', [App\Http\Controllers\Api\OTController::class, 'uploadExcel']); // Excel/CSV upload route
    
    // Equipment Management
    Route::apiResource('equipements', App\Http\Controllers\Api\EquipementController::class);
    Route::get('/equipements/by-zone/{zone}', [App\Http\Controllers\Api\EquipementController::class, 'getByZone']);
    Route::get('/equipements/{equipment}/maintenance-history', [App\Http\Controllers\Api\EquipementController::class, 'getMaintenanceHistory']);
    Route::get('/equipements/{equipment}/availability', [App\Http\Controllers\Api\EquipementController::class, 'getAvailability']);
    Route::put('/equipements/{equipment}/status', [App\Http\Controllers\Api\EquipementController::class, 'updateStatus']);
    Route::post('/equipements/upload-excel', [App\Http\Controllers\Api\EquipementController::class, 'uploadExcel']);

    // Famille Management
    Route::get('/familles', [App\Http\Controllers\Api\FamilleController::class, 'index']);
    Route::post('/familles', [App\Http\Controllers\Api\FamilleController::class, 'store']);
    Route::get('/familles/{famille}', [App\Http\Controllers\Api\FamilleController::class, 'show']);
    Route::put('/familles/{famille}', [App\Http\Controllers\Api\FamilleController::class, 'update']);
    Route::patch('/familles/{famille}', [App\Http\Controllers\Api\FamilleController::class, 'update']);
    Route::delete('/familles/{famille}', [App\Http\Controllers\Api\FamilleController::class, 'destroy']);
    Route::get('/familles/by-category/{category}', [App\Http\Controllers\Api\FamilleController::class, 'getByCategory']);
    Route::get('/familles/by-criticality/{criticality}', [App\Http\Controllers\Api\FamilleController::class, 'getByCriticality']);
    Route::get('/familles/stats', [App\Http\Controllers\Api\FamilleController::class, 'getStats']);
    Route::post('/familles/upload-excel', [App\Http\Controllers\Api\FamilleController::class, 'uploadExcel']); // Excel/CSV upload route
    
    // Intervention Management
    Route::apiResource('interventions', App\Http\Controllers\Api\InterventionController::class);
    Route::post('/interventions/upload-excel', [App\Http\Controllers\Api\InterventionController::class, 'uploadExcel']); // Excel/CSV upload route
    
    // Employee Management
    Route::apiResource('employees', App\Http\Controllers\Api\EmployeController::class);
    Route::post('/employees/upload-excel', [App\Http\Controllers\Api\EmployeController::class, 'uploadExcel']); // Excel/CSV upload route
    
    // Zone Management
    Route::apiResource('zones', App\Http\Controllers\Api\ZoneController::class);
    Route::post('/zones/upload-excel', [App\Http\Controllers\Api\ZoneController::class, 'uploadExcel']); // Excel upload route
    
    // Workshop (Atelier) Management
    Route::apiResource('ateliers', App\Http\Controllers\Api\AtelierController::class);
    Route::post('/ateliers/upload-excel', [App\Http\Controllers\Api\AtelierController::class, 'uploadExcel']); // Excel/CSV upload route
    
    // Equipment Family Management - Using 'familles' (French spelling) for consistency
    // Route::apiResource('families', App\Http\Controllers\Api\FamilleController::class); // Removed duplicate
    
    // Employee Assignment Management
    Route::apiResource('employee-charges', App\Http\Controllers\Api\EmployeChargeController::class);
    Route::post('/employee-charges/upload-excel', [App\Http\Controllers\Api\EmployeChargeController::class, 'uploadExcel']); // Excel/CSV upload route
});

// Power BI Export Endpoints (Public for development)
Route::get('powerbi/export-to-mysql', [App\Http\Controllers\Api\PowerBiExportController::class, 'exportToMySQL']);
Route::get('powerbi/mysql-data', [App\Http\Controllers\Api\PowerBiExportController::class, 'getMySQLData']);
Route::get('powerbi/available-tables', [App\Http\Controllers\Api\PowerBiExportController::class, 'getAvailableTables']);
Route::get('powerbi/table-schema', [App\Http\Controllers\Api\PowerBiExportController::class, 'getTableSchema']);
Route::get('powerbi/sample-data', [App\Http\Controllers\Api\PowerBiExportController::class, 'getSampleData']);

// Power BI Data Endpoints (Public for development)
Route::get('powerbi/test', function() {
    try {
        // Test basic database connection
        $otCount = \App\Models\OT::count();
        $equipmentCount = \App\Models\Equipement::count();
        $zoneCount = \App\Models\Zone::count();
        
        return response()->json([
            'success' => true,
            'message' => 'Database connection test successful',
            'data' => [
                'ot_count' => $otCount,
                'equipment_count' => $equipmentCount,
                'zone_count' => $zoneCount,
                'test_time' => now()->toISOString()
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Database connection test failed: ' . $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

Route::get('powerbi/generate-dataset', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateDataset']);
Route::get('powerbi/ot-data', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateOTData']);
Route::get('powerbi/equipment-data', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateEquipmentData']);
Route::get('powerbi/intervention-data', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateInterventionData']);
Route::get('powerbi/employee-data', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateEmployeeData']);
Route::get('powerbi/zone-data', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateZoneData']);
Route::get('powerbi/employee-charge-data', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateEmployeeChargeData']);
Route::get('powerbi/maintenance-metrics', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateMaintenanceMetrics']);
Route::get('powerbi/downtime-analysis', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateDowntimeAnalysis']);
Route::get('powerbi/zone-performance', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateZonePerformance']);
Route::get('powerbi/equipment-performance', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateEquipmentPerformance']);
Route::get('powerbi/employee-productivity', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateEmployeeProductivity']);
Route::get('powerbi/cost-analysis', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateCostAnalysis']);
Route::get('powerbi/preventive-maintenance', [App\Http\Controllers\Api\PowerBiDataController::class, 'generatePreventiveMaintenance']);
Route::get('powerbi/critical-alerts', [App\Http\Controllers\Api\PowerBiDataController::class, 'generateCriticalAlerts']);
