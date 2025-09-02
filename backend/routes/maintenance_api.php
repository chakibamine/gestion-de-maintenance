<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OTController;
use App\Http\Controllers\Api\EquipementController;
use App\Http\Controllers\Api\InterventionController;
use App\Http\Controllers\Api\EmployeController;
use App\Http\Controllers\Api\ZoneController;
use App\Http\Controllers\Api\AtelierController;
use App\Http\Controllers\Api\FamilleController;
use App\Http\Controllers\Api\EmployeChargeController;
use App\Http\Controllers\Api\DashboardController;

/*
|--------------------------------------------------------------------------
| Maintenance Management API Routes
|--------------------------------------------------------------------------
|
| Here are the API routes for the maintenance management system.
| All routes are prefixed with 'api/maintenance'.
|
*/

Route::prefix('maintenance')->group(function () {

    // Dashboard & Analytics
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/statistics', [DashboardController::class, 'statistics']);
    Route::get('/dashboard/mttr-by-zone', [DashboardController::class, 'mttrByZone']);
    Route::get('/dashboard/equipment-status', [DashboardController::class, 'equipmentStatus']);
    Route::get('/dashboard/maintenance-schedule', [DashboardController::class, 'maintenanceSchedule']);

    // Maintenance Orders (OT)
    Route::prefix('ots')->group(function () {
        Route::get('/', [OTController::class, 'index']);
        Route::post('/', [OTController::class, 'store']);
        Route::get('/{id}', [OTController::class, 'show']);
        Route::put('/{id}', [OTController::class, 'update']);
        Route::delete('/{id}', [OTController::class, 'destroy']);
        Route::get('/{id}/complete', [OTController::class, 'complete']);
        Route::get('/statistics/overview', [OTController::class, 'statistics']);
        Route::get('/statistics/mttr-by-zone', [OTController::class, 'mttrByZone']);
        Route::get('/overdue', [OTController::class, 'overdue']);
    });

    // Equipment Management
    Route::prefix('equipements')->group(function () {
        Route::get('/', [EquipementController::class, 'index']);
        Route::post('/', [EquipementController::class, 'store']);
        Route::get('/{id}', [EquipementController::class, 'show']);
        Route::put('/{id}', [EquipementController::class, 'update']);
        Route::delete('/{id}', [EquipementController::class, 'destroy']);
        Route::get('/{id}/maintenance-history', [EquipementController::class, 'maintenanceHistory']);
        Route::get('/{id}/availability', [EquipementController::class, 'availability']);
        Route::patch('/{id}/status', [EquipementController::class, 'updateStatus']);
        Route::get('/zone/{zoneCode}', [EquipementController::class, 'byZone']);
        Route::get('/statistics/overview', [EquipementController::class, 'statistics']);
        Route::post('/upload-excel', [EquipementController::class, 'uploadExcel']); // Excel/CSV upload route
    });

    // Intervention Management
    Route::prefix('interventions')->group(function () {
        Route::get('/', [InterventionController::class, 'index']);
        Route::post('/', [InterventionController::class, 'store']);
        Route::get('/{id}', [InterventionController::class, 'show']);
        Route::put('/{id}', [InterventionController::class, 'update']);
        Route::delete('/{id}', [InterventionController::class, 'destroy']);
        Route::get('/{id}/cost-analysis', [InterventionController::class, 'costAnalysis']);
        Route::get('/by-type/{type}', [InterventionController::class, 'byType']);
        Route::get('/statistics/overview', [InterventionController::class, 'statistics']);
    });

    // Employee Management
    Route::prefix('employes')->group(function () {
        Route::get('/', [EmployeController::class, 'index']);
        Route::post('/', [EmployeController::class, 'store']);
        Route::get('/{id}', [EmployeController::class, 'show']);
        Route::put('/{id}', [EmployeController::class, 'update']);
        Route::delete('/{id}', [EmployeController::class, 'destroy']);
        Route::get('/{id}/maintenance-history', [EmployeController::class, 'maintenanceHistory']);
        Route::get('/{id}/efficiency', [EmployeController::class, 'efficiency']);
        Route::get('/active', [EmployeController::class, 'active']);
        Route::get('/statistics/overview', [EmployeController::class, 'statistics']);
    });

    // Zone Management
    Route::prefix('zones')->group(function () {
        Route::get('/', [ZoneController::class, 'index']);
        Route::post('/', [ZoneController::class, 'store']);
        Route::get('/{id}', [ZoneController::class, 'show']);
        Route::put('/{id}', [ZoneController::class, 'update']);
        Route::delete('/{id}', [ZoneController::class, 'destroy']);
        Route::get('/{id}/equipements', [ZoneController::class, 'equipements']);
        Route::get('/{id}/maintenance-schedule', [ZoneController::class, 'maintenanceSchedule']);
        Route::get('/{id}/performance', [ZoneController::class, 'performance']);
        Route::get('/statistics/overview', [ZoneController::class, 'statistics']);
        Route::post('/upload-excel', [ZoneController::class, 'uploadExcel']); // Excel upload route
    });

    // Workshop Management
    Route::prefix('ateliers')->group(function () {
        Route::get('/', [AtelierController::class, 'index']);
        Route::post('/', [AtelierController::class, 'store']);
        Route::get('/{id}', [AtelierController::class, 'show']);
        Route::put('/{id}', [AtelierController::class, 'update']);
        Route::delete('/{id}', [AtelierController::class, 'destroy']);
        Route::get('/{id}/equipements', [AtelierController::class, 'equipements']);
        Route::get('/{id}/capacity', [AtelierController::class, 'capacity']);
        Route::get('/by-zone/{zoneCode}', [AtelierController::class, 'byZone']);
        Route::get('/statistics/overview', [AtelierController::class, 'statistics']);
        Route::post('/upload-excel', [AtelierController::class, 'uploadExcel']); // Excel/CSV upload route
    });

    // Equipment Family Management
    Route::prefix('familles')->group(function () {
        Route::get('/', [FamilleController::class, 'index']);
        Route::post('/', [FamilleController::class, 'store']);
        Route::get('/{id}', [FamilleController::class, 'show']);
        Route::put('/{id}', [FamilleController::class, 'update']);
        Route::delete('/{id}', [FamilleController::class, 'destroy']);
        Route::get('/{id}/equipements', [FamilleController::class, 'equipements']);
        Route::get('/{id}/maintenance-frequency', [FamilleController::class, 'maintenanceFrequency']);
        Route::get('/by-categorie/{categorie}', [FamilleController::class, 'byCategorie']);
        Route::get('/statistics/overview', [FamilleController::class, 'statistics']);
    });

    // Employee Assignment Management
    Route::prefix('employe-charges')->group(function () {
        Route::get('/', [EmployeChargeController::class, 'index']);
        Route::post('/', [EmployeChargeController::class, 'store']);
        Route::get('/{id}', [EmployeChargeController::class, 'show']);
        Route::put('/{id}', [EmployeChargeController::class, 'update']);
        Route::delete('/{id}', [EmployeChargeController::class, 'destroy']);
        Route::get('/by-employe/{matricule}', [EmployeChargeController::class, 'byEmploye']);
        Route::get('/by-intervention/{codeInter}', [EmployeChargeController::class, 'byIntervention']);
        Route::get('/active', [EmployeChargeController::class, 'active']);
        Route::get('/statistics/overview', [EmployeChargeController::class, 'statistics']);
    });

    // Reporting & Analytics
    Route::prefix('reports')->group(function () {
        Route::get('/maintenance-summary', [DashboardController::class, 'maintenanceSummary']);
        Route::get('/equipment-performance', [DashboardController::class, 'equipmentPerformance']);
        Route::get('/employee-productivity', [DashboardController::class, 'employeeProductivity']);
        Route::get('/cost-analysis', [DashboardController::class, 'costAnalysis']);
        Route::get('/downtime-analysis', [DashboardController::class, 'downtimeAnalysis']);
        Route::get('/preventive-maintenance', [DashboardController::class, 'preventiveMaintenance']);
    });

    // Data Import/Export
    Route::prefix('data')->group(function () {
        Route::post('/import/equipements', [DashboardController::class, 'importEquipements']);
        Route::post('/import/employes', [DashboardController::class, 'importEmployes']);
        Route::post('/import/interventions', [DashboardController::class, 'importInterventions']);
        Route::get('/export/maintenance-data', [DashboardController::class, 'exportMaintenanceData']);
        Route::get('/export/equipment-list', [DashboardController::class, 'exportEquipmentList']);
    });

    // System Health & Monitoring
    Route::prefix('system')->group(function () {
        Route::get('/health', [DashboardController::class, 'systemHealth']);
        Route::get('/database-status', [DashboardController::class, 'databaseStatus']);
        Route::get('/sync-status', [DashboardController::class, 'syncStatus']);
        Route::post('/sync-oracle-mysql', [DashboardController::class, 'syncOracleMySQL']);
    });
});
