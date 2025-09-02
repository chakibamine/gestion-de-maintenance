<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PowerBiDataController extends Controller
{
    /**
     * Generate comprehensive Power BI dataset from MySQL
     */
    public function generateDataset(): JsonResponse
    {
        try {
            $data = [];
            
            // Test 1: Basic OT data
            try {
                $data['ot_data'] = $this->generateOTData();
            } catch (\Exception $e) {
                $data['ot_data_error'] = 'OT Data Error: ' . $e->getMessage();
            }
            
            // Test 2: Basic Equipment data
            try {
                $data['equipment_data'] = $this->generateEquipmentData();
            } catch (\Exception $e) {
                $data['equipment_data_error'] = 'Equipment Data Error: ' . $e->getMessage();
            }
            
            // Test 3: Basic Zone data
            try {
                $data['zone_data'] = $this->generateZoneData();
            } catch (\Exception $e) {
                $data['zone_data_error'] = 'Zone Data Error: ' . $e->getMessage();
            }
            
            // Test 4: Basic Employee data
            try {
                $data['employee_data'] = $this->generateEmployeeData();
            } catch (\Exception $e) {
                $data['employee_data_error'] = 'Employee Data Error: ' . $e->getMessage();
            }
            
            // Test 5: Basic Intervention data
            try {
                $data['intervention_data'] = $this->generateInterventionData();
            } catch (\Exception $e) {
                $data['intervention_data_error'] = 'Intervention Data Error: ' . $e->getMessage();
            }
            
            // Test 6: Basic Employee Charge data
            try {
                $data['employee_charge_data'] = $this->generateEmployeeChargeData();
            } catch (\Exception $e) {
                $data['employee_charge_data_error'] = 'Employee Charge Data Error: ' . $e->getMessage();
            }
            
            // Test 7: Maintenance Metrics
            try {
                $data['maintenance_metrics'] = $this->generateMaintenanceMetrics();
            } catch (\Exception $e) {
                $data['maintenance_metrics_error'] = 'Maintenance Metrics Error: ' . $e->getMessage();
            }
            
            // Test 8: Downtime Analysis
            try {
                $data['downtime_analysis'] = $this->generateDowntimeAnalysis();
            } catch (\Exception $e) {
                $data['downtime_analysis_error'] = 'Downtime Analysis Error: ' . $e->getMessage();
            }
            
            // Test 9: Zone Performance
            try {
                $data['zone_performance'] = $this->generateZonePerformance();
            } catch (\Exception $e) {
                $data['zone_performance_error'] = 'Zone Performance Error: ' . $e->getMessage();
            }
            
            // Test 10: Equipment Performance
            try {
                $data['equipment_performance'] = $this->generateEquipmentPerformance();
            } catch (\Exception $e) {
                $data['equipment_performance_error'] = 'Equipment Performance Error: ' . $e->getMessage();
            }
            
            // Test 11: Employee Productivity
            try {
                $data['employee_productivity'] = $this->generateEmployeeProductivity();
            } catch (\Exception $e) {
                $data['employee_productivity_error'] = 'Employee Productivity Error: ' . $e->getMessage();
            }
            
            // Test 12: Cost Analysis
            try {
                $data['cost_analysis'] = $this->generateCostAnalysis();
            } catch (\Exception $e) {
                $data['cost_analysis_error'] = 'Cost Analysis Error: ' . $e->getMessage();
            }
            
            // Test 13: Preventive Maintenance
            try {
                $data['preventive_maintenance'] = $this->generatePreventiveMaintenance();
            } catch (\Exception $e) {
                $data['preventive_maintenance_error'] = 'Preventive Maintenance Error: ' . $e->getMessage();
            }
            
            // Test 14: Critical Alerts
            try {
                $data['critical_alerts'] = $this->generateCriticalAlerts();
            } catch (\Exception $e) {
                $data['critical_alerts_error'] = 'Critical Alerts Error: ' . $e->getMessage();
            }
            
            $data['exported_at'] = now()->toISOString();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Power BI dataset generated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating dataset: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    /**
     * Generate OT data with relationships
     */
    private function generateOTData(): array
    {
        $ots = DB::table('ot')
            ->leftJoin('equipement', 'ot.CODE_EQUI', '=', 'equipement.CODE_BAR')
            ->leftJoin('atelier', 'equipement.CODE_A', '=', 'atelier.CODE_AT')
            ->leftJoin('zone', 'atelier.CODE_ZONE', '=', 'zone.CODE_ZONE')
            ->leftJoin('employes', 'ot.CREATEUR', '=', 'employes.MATRICULE')
            ->leftJoin('intervention', 'ot.CODE_INTER', '=', 'intervention.CODE_INTER')
            ->select(
                'ot.*',
                'equipement.DESC_EQUI',
                'zone.CODE_ZONE',
                'zone.DESC_ZONE',
                'atelier.CODE_AT',
                'atelier.DESC_AT',
                'employes.DESC_EMP',
                'intervention.DESC_INTER',
                'intervention.TYPE_INTER',
                'intervention.DUREE_PREVUE'
            )
            ->orderBy('ot.DATE_DEBUT', 'desc')
            ->get();

        return $ots->map(function ($ot) {
            return [
                'N_OT' => $ot->N_OT,
                'ETAT' => $ot->ETAT,
                'DESC_OT' => $ot->DESC_OT,
                'CODE_EQUI' => $ot->CODE_EQUI,
                'CODE_INTER' => $ot->CODE_INTER,
                'DATE_DEBUT' => $ot->DATE_DEBUT,
                'DATE_DEBUT_PREV' => $ot->DATE_DEBUT_PREV,
                'TEMPS_ARRET' => $ot->TEMPS_ARRET,
                'PERTE_PRO' => $ot->PERTE_PRO,
                'CREATEUR' => $ot->CREATEUR,
                'DATE_FIN' => $ot->DATE_FIN,
                'PRIORITE' => $ot->PRIORITE,
                'DATE_RAPPORT' => $ot->DATE_RAPPORT,
                'DESC_EQUI' => $ot->DESC_EQUI,
                'CODE_ZONE' => $ot->CODE_ZONE,
                'DESC_ZONE' => $ot->DESC_ZONE,
                'CODE_AT' => $ot->CODE_AT,
                'DESC_AT' => $ot->DESC_AT,
                'DESC_EMP' => $ot->DESC_EMP,
                'DESC_INTER' => $ot->DESC_INTER,
                'TYPE_INTER' => $ot->TYPE_INTER,
                'DUREE_PREVUE' => $ot->DUREE_PREVUE,
                'STATUS_TEXT' => $this->getStatusText($ot->ETAT),
                'PRIORITY_TEXT' => $this->getPriorityText($ot->PRIORITE),
                'DURATION' => $this->calculateDuration($ot->DATE_DEBUT, $ot->DATE_FIN),
                'IS_OVERDUE' => $this->isOverdue($ot->DATE_DEBUT_PREV, $ot->ETAT)
            ];
        })->toArray();
    }

    /**
     * Generate Equipment data with relationships
     */
    private function generateEquipmentData(): array
    {
        $equipments = DB::table('equipement')
            ->leftJoin('atelier', 'equipement.CODE_A', '=', 'atelier.CODE_AT')
            ->leftJoin('zone', 'atelier.CODE_ZONE', '=', 'zone.CODE_ZONE')
            ->leftJoin('famille', 'equipement.CODE_FAM', '=', 'famille.CODE_FAM')
            ->select(
                'equipement.*',
                'atelier.DESC_AT',
                'zone.CODE_ZONE',
                'zone.DESC_ZONE',
                'famille.DESC_FAM'
            )
            ->orderBy('equipement.CODE_BAR')
            ->get();

        return $equipments->map(function ($equipment) {
            return [
                'CODE_BAR' => $equipment->CODE_BAR,
                'DESC_EQUI' => $equipment->DESC_EQUI,
                'CODE_A' => $equipment->CODE_A,
                'CODE_FAM' => $equipment->CODE_FAM,
                'DATE_ACQUISITION' => $equipment->DATE_ACQUISITION,
                'DATE_MISE_SERVICE' => $equipment->DATE_MISE_SERVICE,
                'PRIX_ACQUISITION' => $equipment->PRIX_ACQUISITION,
                'ETAT_FONCTIONNEMENT' => $equipment->ETAT_FONCTIONNEMENT,
                'CRITICITE' => $equipment->CRITICITE,
                'FABRICANT' => $equipment->FABRICANT,
                'MODELE' => $equipment->MODELE,
                'NUMERO_SERIE' => $equipment->NUMERO_SERIE,
                'DESC_AT' => $equipment->DESC_AT,
                'CODE_ZONE' => $equipment->CODE_ZONE,
                'DESC_ZONE' => $equipment->DESC_ZONE,
                'DESC_FAM' => $equipment->DESC_FAM,
                'CRITICITE_TEXT' => $this->getCriticiteText($equipment->CRITICITE),
                'ETAT_TEXT' => $this->getEtatText($equipment->ETAT_FONCTIONNEMENT),
                'AGE' => $this->calculateAge($equipment->DATE_ACQUISITION),
                'MAINTENANCE_COUNT' => $this->getMaintenanceCount($equipment->CODE_BAR),
                'AVAILABILITY' => $this->calculateAvailability($equipment->CODE_BAR),
                'IS_CRITICAL' => $equipment->CRITICITE >= 4,
                'IS_FUNCTIONAL' => $equipment->ETAT_FONCTIONNEMENT === 'F'
            ];
        })->toArray();
    }

    /**
     * Generate Intervention data
     */
    private function generateInterventionData(): array
    {
        $interventions = DB::table('intervention')->orderBy('CODE_INTER')->get();

        return $interventions->map(function ($intervention) {
            return [
                'CODE_INTER' => $intervention->CODE_INTER,
                'DESC_INTER' => $intervention->DESC_INTER,
                'TYPE_INTER' => $intervention->TYPE_INTER,
                'DUREE_PREVUE' => $intervention->DUREE_PREVUE,
                'NIVEAU_DIFFICULTE' => $intervention->NIVEAU_DIFFICULTE,
                'COUT_PREVU' => $intervention->COUT_PREVU,
                'PROCEDURE' => $intervention->PROCEDURE,
                'PIECES_NECESSAIRES' => $intervention->PIECES_NECESSAIRES
            ];
        })->toArray();
    }

    /**
     * Generate Employee data
     */
    private function generateEmployeeData(): array
    {
        $employees = DB::table('employes')->orderBy('MATRICULE')->get();

        return $employees->map(function ($employee) {
            return [
                'MATRICULE' => $employee->MATRICULE,
                'MAT_RH' => $employee->MAT_RH,
                'DESC_EMP' => $employee->DESC_EMP,
                'DATE_EMBAUCHE' => $employee->DATE_EMBAUCHE,
                'DATE_FIN' => $employee->DATE_FIN,
                'RESSOURCE' => $employee->RESSOURCE,
                'STATU' => $employee->STATU
            ];
        })->toArray();
    }

    /**
     * Generate Zone data
     */
    private function generateZoneData(): array
    {
        $zones = DB::table('zone')->orderBy('CODE_ZONE')->get();

        return $zones->map(function ($zone) {
            return [
                'CODE_ZONE' => $zone->CODE_ZONE,
                'DESC_ZONE' => $zone->DESC_ZONE,
                'RESPONSABLE' => $zone->RESPONSABLE,
                'LOCALISATION' => $zone->LOCALISATION,
                'CRITICITE' => $zone->CRITICITE,
                'CRITICITE_TEXT' => $this->getCriticiteText($zone->CRITICITE)
            ];
        })->toArray();
    }

    /**
     * Generate Employee Charge data
     */
    private function generateEmployeeChargeData(): array
    {
        $charges = DB::table('employe_charge')->orderBy('DATE_DEBUT')->get();

        return $charges->map(function ($charge) {
            return [
                'ID' => $charge->id,
                'MATRICULE' => $charge->MATRICULE,
                'CODE_INTER' => $charge->CODE_INTER,
                'DATE_DEBUT' => $charge->DATE_DEBUT,
                'DATE_FIN' => $charge->DATE_FIN,
                'HEURES_TRAVAILLEES' => $charge->HEURES_TRAVAILLEES,
                'COUT_HORAIRE' => $charge->COUT_HORAIRE,
                'OBSERVATIONS' => $charge->OBSERVATIONS,
                'STATU' => $charge->STATU
            ];
        })->toArray();
    }

    /**
     * Generate Maintenance Metrics
     */
    private function generateMaintenanceMetrics(): array
    {
        $currentMonth = now()->startOfMonth();
        $lastMonth = now()->subMonth()->startOfMonth();

        $currentMonthOTs = DB::table('ot')
            ->whereMonth('DATE_DEBUT', $currentMonth->month)
            ->whereYear('DATE_DEBUT', $currentMonth->year)
            ->count();

        $lastMonthOTs = DB::table('ot')
            ->whereMonth('DATE_DEBUT', $lastMonth->month)
            ->whereYear('DATE_DEBUT', $lastMonth->year)
            ->count();

        $completedOTs = DB::table('ot')->where('ETAT', 'T')->count();
        $pendingOTs = DB::table('ot')->where('ETAT', 'A')->count();
        $inProgressOTs = DB::table('ot')->where('ETAT', 'C')->count();
        $totalOTs = DB::table('ot')->count();

        return [
            'total_ots' => $totalOTs,
            'completed_ots' => $completedOTs,
            'pending_ots' => $pendingOTs,
            'in_progress_ots' => $inProgressOTs,
            'current_month_ots' => $currentMonthOTs,
            'last_month_ots' => $lastMonthOTs,
            'completion_rate' => $totalOTs > 0 ? round(($completedOTs / $totalOTs) * 100, 2) : 0,
            'avg_priority' => DB::table('ot')->avg('PRIORITE'),
            'critical_equipment_count' => DB::table('equipement')->where('CRITICITE', 4)->count(),
            'functional_equipment_count' => DB::table('equipement')->where('ETAT_FONCTIONNEMENT', 'F')->count()
        ];
    }

    /**
     * Generate Downtime Analysis
     */
    private function generateDowntimeAnalysis(): array
    {
        $downtimeByZone = DB::table('ot')
            ->join('equipement', 'ot.CODE_EQUI', '=', 'equipement.CODE_BAR')
            ->join('atelier', 'equipement.CODE_A', '=', 'atelier.CODE_AT')
            ->join('zone', 'atelier.CODE_ZONE', '=', 'zone.CODE_ZONE')
            ->select('zone.CODE_ZONE', 'zone.DESC_ZONE', DB::raw('SUM(ot.TEMPS_ARRET) as total_downtime'))
            ->whereNotNull('ot.TEMPS_ARRET')
            ->groupBy('zone.CODE_ZONE', 'zone.DESC_ZONE')
            ->orderBy('total_downtime', 'desc')
            ->get();

        $downtimeByEquipment = DB::table('ot')
            ->join('equipement', 'ot.CODE_EQUI', '=', 'equipement.CODE_BAR')
            ->select('equipement.CODE_BAR', 'equipement.DESC_EQUI', DB::raw('SUM(ot.TEMPS_ARRET) as total_downtime'))
            ->whereNotNull('ot.TEMPS_ARRET')
            ->groupBy('equipement.CODE_BAR', 'equipement.DESC_EQUI')
            ->orderBy('total_downtime', 'desc')
            ->limit(10)
            ->get();

        return [
            'total_downtime_hours' => DB::table('ot')->sum('TEMPS_ARRET'),
            'avg_downtime_per_ot' => DB::table('ot')->avg('TEMPS_ARRET'),
            'downtime_by_zone' => $downtimeByZone,
            'downtime_by_equipment' => $downtimeByEquipment,
            'monthly_downtime_trend' => $this->getMonthlyDowntimeTrend()
        ];
    }

    /**
     * Generate Zone Performance
     */
    private function generateZonePerformance(): array
    {
        $zones = DB::table('zone')->get();

        return $zones->map(function ($zone) {
            $totalEquipment = DB::table('equipement')
                ->join('atelier', 'equipement.CODE_A', '=', 'atelier.CODE_AT')
                ->where('atelier.CODE_ZONE', $zone->CODE_ZONE)
                ->count();

            $totalOTs = DB::table('ot')
                ->join('equipement', 'ot.CODE_EQUI', '=', 'equipement.CODE_BAR')
                ->join('atelier', 'equipement.CODE_A', '=', 'atelier.CODE_AT')
                ->where('atelier.CODE_ZONE', $zone->CODE_ZONE)
                ->count();

            $completedOTs = DB::table('ot')
                ->join('equipement', 'ot.CODE_EQUI', '=', 'equipement.CODE_BAR')
                ->join('atelier', 'equipement.CODE_A', '=', 'atelier.CODE_AT')
                ->where('atelier.CODE_ZONE', $zone->CODE_ZONE)
                ->where('ot.ETAT', 'T')
                ->count();

            return [
                'CODE_ZONE' => $zone->CODE_ZONE,
                'DESC_ZONE' => $zone->DESC_ZONE,
                'TOTAL_EQUIPMENT' => $totalEquipment,
                'TOTAL_OTS' => $totalOTs,
                'COMPLETED_OTS' => $completedOTs,
                'PERFORMANCE_RATE' => $totalOTs > 0 ? round(($completedOTs / $totalOTs) * 100, 2) : 0,
                'CRITICITE' => $zone->CRITICITE
            ];
        })->toArray();
    }

    /**
     * Generate Equipment Performance
     */
    private function generateEquipmentPerformance(): array
    {
        $equipments = DB::table('equipement')
            ->leftJoin('atelier', 'equipement.CODE_A', '=', 'atelier.CODE_AT')
            ->leftJoin('zone', 'atelier.CODE_ZONE', '=', 'zone.CODE_ZONE')
            ->select('equipement.*', 'atelier.DESC_AT', 'zone.CODE_ZONE', 'zone.DESC_ZONE')
            ->get();

        return $equipments->map(function ($equipment) {
            $totalOTs = DB::table('ot')->where('CODE_EQUI', $equipment->CODE_BAR)->count();
            $completedOTs = DB::table('ot')->where('CODE_EQUI', $equipment->CODE_BAR)->where('ETAT', 'T')->count();
            $totalDowntime = DB::table('ot')->where('CODE_EQUI', $equipment->CODE_BAR)->sum('TEMPS_ARRET');

            return [
                'CODE_BAR' => $equipment->CODE_BAR,
                'DESC_EQUI' => $equipment->DESC_EQUI,
                'CODE_AT' => $equipment->CODE_A,
                'DESC_AT' => $equipment->DESC_AT,
                'CODE_ZONE' => $equipment->CODE_ZONE,
                'DESC_ZONE' => $equipment->DESC_ZONE,
                'TOTAL_OTS' => $totalOTs,
                'COMPLETED_OTS' => $completedOTs,
                'PERFORMANCE_RATE' => $totalOTs > 0 ? round(($completedOTs / $totalOTs) * 100, 2) : 0,
                'TOTAL_DOWNTIME' => $totalDowntime,
                'AVG_DOWNTIME' => $totalOTs > 0 ? round($totalDowntime / $totalOTs, 2) : 0,
                'CRITICITE' => $equipment->CRITICITE,
                'ETAT_FONCTIONNEMENT' => $equipment->ETAT_FONCTIONNEMENT,
                'AVAILABILITY' => $this->calculateAvailability($equipment->CODE_BAR)
            ];
        })->toArray();
    }

    /**
     * Generate Employee Productivity
     */
    private function generateEmployeeProductivity(): array
    {
        $employees = DB::table('employes')->get();

        return $employees->map(function ($employee) {
            $totalOTs = DB::table('ot')->where('CREATEUR', $employee->MATRICULE)->count();
            $completedOTs = DB::table('ot')->where('CREATEUR', $employee->MATRICULE)->where('ETAT', 'T')->count();
            $totalHours = DB::table('ot')->where('CREATEUR', $employee->MATRICULE)->sum('TEMPS_ARRET');

            return [
                'MATRICULE' => $employee->MATRICULE,
                'DESC_EMP' => $employee->DESC_EMP,
                'TOTAL_OTS' => $totalOTs,
                'COMPLETED_OTS' => $completedOTs,
                'PRODUCTIVITY_RATE' => $totalOTs > 0 ? round(($completedOTs / $totalOTs) * 100, 2) : 0,
                'TOTAL_HOURS' => $totalHours,
                'AVG_HOURS_PER_OT' => $totalOTs > 0 ? round($totalHours / $totalOTs, 2) : 0,
                'STATU' => $employee->STATU,
                'RESSOURCE' => $employee->RESSOURCE
            ];
        })->toArray();
    }

    /**
     * Generate Cost Analysis
     */
    private function generateCostAnalysis(): array
    {
        $costByZone = DB::table('ot')
            ->join('equipement', 'ot.CODE_EQUI', '=', 'equipement.CODE_BAR')
            ->join('atelier', 'equipement.CODE_A', '=', 'atelier.CODE_AT')
            ->join('zone', 'atelier.CODE_ZONE', '=', 'zone.CODE_ZONE')
            ->select('zone.CODE_ZONE', 'zone.DESC_ZONE', 
                    DB::raw('SUM(ot.TEMPS_ARRET) as total_downtime_cost'),
                    DB::raw('SUM(ot.PERTE_PRO) as total_production_loss'))
            ->groupBy('zone.CODE_ZONE', 'zone.DESC_ZONE')
            ->get();

        $costByEquipment = DB::table('ot')
            ->join('equipement', 'ot.CODE_EQUI', '=', 'equipement.CODE_BAR')
            ->select('equipement.CODE_BAR', 'equipement.DESC_EQUI',
                    DB::raw('SUM(ot.TEMPS_ARRET) as total_downtime_cost'),
                    DB::raw('SUM(ot.PERTE_PRO) as total_production_loss'))
            ->groupBy('equipement.CODE_BAR', 'equipement.DESC_EQUI')
            ->orderBy('total_downtime_cost', 'desc')
            ->limit(10)
            ->get();

        return [
            'total_downtime_cost' => DB::table('ot')->sum('TEMPS_ARRET'),
            'total_production_loss' => DB::table('ot')->sum('PERTE_PRO'),
            'avg_downtime_cost_per_ot' => DB::table('ot')->avg('TEMPS_ARRET'),
            'avg_production_loss_per_ot' => DB::table('ot')->avg('PERTE_PRO'),
            'cost_by_zone' => $costByZone,
            'cost_by_equipment' => $costByEquipment
        ];
    }

    /**
     * Generate Preventive Maintenance
     */
    private function generatePreventiveMaintenance(): array
    {
        $criticalEquipment = DB::table('equipement')
            ->where('equipement.CRITICITE', '>=', 3)
            ->leftJoin('atelier', 'equipement.CODE_A', '=', 'atelier.CODE_AT')
            ->leftJoin('zone', 'atelier.CODE_ZONE', '=', 'zone.CODE_ZONE')
            ->select('equipement.*', 'atelier.DESC_AT', 'zone.CODE_ZONE', 'zone.DESC_ZONE')
            ->get();

        $upcomingMaintenance = $criticalEquipment->map(function ($equipment) {
            $lastMaintenance = DB::table('ot')
                ->where('CODE_EQUI', $equipment->CODE_BAR)
                ->orderBy('DATE_DEBUT', 'desc')
                ->first();

            $nextMaintenance = $lastMaintenance ? 
                \Carbon\Carbon::parse($lastMaintenance->DATE_DEBUT)->addMonths($equipment->CRITICITE >= 4 ? 6 : 12) : 
                now()->addMonths(6);

            return [
                'CODE_BAR' => $equipment->CODE_BAR,
                'DESC_EQUI' => $equipment->DESC_EQUI,
                'CODE_AT' => $equipment->CODE_A,
                'DESC_AT' => $equipment->DESC_AT,
                'CODE_ZONE' => $equipment->CODE_ZONE,
                'DESC_ZONE' => $equipment->DESC_ZONE,
                'CRITICITE' => $equipment->CRITICITE,
                'LAST_MAINTENANCE' => $lastMaintenance?->DATE_DEBUT,
                'NEXT_MAINTENANCE' => $nextMaintenance->toISOString(),
                'DAYS_UNTIL_MAINTENANCE' => now()->diffInDays($nextMaintenance),
                'IS_OVERDUE' => $nextMaintenance->isPast()
            ];
        })
        ->sortBy('DAYS_UNTIL_MAINTENANCE')
        ->values()
        ->toArray();

        return [
            'upcoming_maintenance' => $upcomingMaintenance,
            'overdue_maintenance' => collect($upcomingMaintenance)->where('IS_OVERDUE', true)->count(),
            'critical_equipment_count' => DB::table('equipement')->where('CRITICITE', 4)->count(),
            'high_priority_equipment_count' => DB::table('equipement')->where('CRITICITE', 3)->count()
        ];
    }

    /**
     * Generate Critical Alerts
     */
    private function generateCriticalAlerts(): array
    {
        $criticalEquipment = DB::table('equipement')
            ->where('equipement.CRITICITE', 4)
            ->orWhere('equipement.ETAT_FONCTIONNEMENT', 'NF')
            ->leftJoin('atelier', 'equipement.CODE_A', '=', 'atelier.CODE_AT')
            ->leftJoin('zone', 'atelier.CODE_ZONE', '=', 'zone.CODE_ZONE')
            ->select('equipement.*', 'atelier.DESC_AT', 'zone.CODE_ZONE', 'zone.DESC_ZONE')
            ->get();

        $overdueOTs = DB::table('ot')
            ->where('ETAT', '!=', 'T')
            ->where('DATE_DEBUT_PREV', '<', now())
            ->leftJoin('equipement', 'ot.CODE_EQUI', '=', 'equipement.CODE_BAR')
            ->leftJoin('atelier', 'equipement.CODE_A', '=', 'atelier.CODE_AT')
            ->leftJoin('zone', 'atelier.CODE_ZONE', '=', 'zone.CODE_ZONE')
            ->select('ot.*', 'equipement.DESC_EQUI', 'zone.DESC_ZONE')
            ->get();

        $alerts = [];

        // Critical equipment alerts
        foreach ($criticalEquipment as $equipment) {
            $alerts[] = [
                'type' => 'CRITICAL_EQUIPMENT',
                'severity' => 'HIGH',
                'message' => "Équipement critique: {$equipment->DESC_EQUI}",
                'equipment_code' => $equipment->CODE_BAR,
                'zone' => $equipment->DESC_ZONE,
                'atelier' => $equipment->DESC_AT,
                'created_at' => now()->toISOString()
            ];
        }

        // Overdue OT alerts
        foreach ($overdueOTs as $ot) {
            $alerts[] = [
                'type' => 'OVERDUE_OT',
                'severity' => 'MEDIUM',
                'message' => "OT en retard: {$ot->DESC_OT}",
                'ot_code' => $ot->N_OT,
                'equipment' => $ot->DESC_EQUI,
                'zone' => $ot->DESC_ZONE,
                'days_overdue' => now()->diffInDays($ot->DATE_DEBUT_PREV),
                'created_at' => now()->toISOString()
            ];
        }

        return [
            'total_alerts' => count($alerts),
            'critical_alerts' => count(array_filter($alerts, fn($a) => $a['severity'] === 'HIGH')),
            'medium_alerts' => count(array_filter($alerts, fn($a) => $a['severity'] === 'MEDIUM')),
            'alerts' => $alerts
        ];
    }

    /**
     * Get monthly downtime trend
     */
    private function getMonthlyDowntimeTrend(): array
    {
        $trend = DB::table('ot')
            ->select(
                DB::raw('YEAR(DATE_DEBUT) as year'),
                DB::raw('MONTH(DATE_DEBUT) as month'),
                DB::raw('SUM(TEMPS_ARRET) as total_downtime'),
                DB::raw('COUNT(*) as ot_count')
            )
            ->whereNotNull('TEMPS_ARRET')
            ->where('DATE_DEBUT', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return $trend->map(function ($item) {
            return [
                'period' => "{$item->year}-" . str_pad($item->month, 2, '0', STR_PAD_LEFT),
                'total_downtime' => $item->total_downtime,
                'ot_count' => $item->ot_count,
                'avg_downtime_per_ot' => $item->ot_count > 0 ? round($item->total_downtime / $item->ot_count, 2) : 0
            ];
        })->toArray();
    }

    /**
     * Helper methods
     */
    private function getStatusText($status): string
    {
        return match($status) {
            'T' => 'Terminé',
            'C' => 'En cours',
            'A' => 'En attente',
            default => 'Inconnu'
        };
    }

    private function getPriorityText($priority): string
    {
        return match($priority) {
            1 => 'Basse',
            2 => 'Moyenne',
            3 => 'Haute',
            4 => 'Critique',
            default => 'Non définie'
        };
    }

    private function calculateDuration($startDate, $endDate): float
    {
        if ($startDate && $endDate) {
            return \Carbon\Carbon::parse($startDate)->diffInHours(\Carbon\Carbon::parse($endDate));
        }
        return 0;
    }

    private function isOverdue($plannedDate, $status): bool
    {
        if ($plannedDate && $status !== 'T') {
            return now()->isAfter(\Carbon\Carbon::parse($plannedDate));
        }
        return false;
    }

    private function getCriticiteText($criticite): string
    {
        return match($criticite) {
            1 => 'Faible',
            2 => 'Moyenne',
            3 => 'Élevée',
            4 => 'Critique',
            default => 'Non définie'
        };
    }

    private function getEtatText($etat): string
    {
        return match($etat) {
            'F' => 'Fonctionnel',
            'NF' => 'Non fonctionnel',
            'M' => 'En maintenance',
            'H' => 'Hors service',
            default => 'Inconnu'
        };
    }

    private function calculateAge($acquisitionDate): int
    {
        if ($acquisitionDate) {
            return \Carbon\Carbon::parse($acquisitionDate)->diffInYears(now());
        }
        return 0;
    }

    private function getMaintenanceCount($equipmentCode): int
    {
        return DB::table('ot')->where('CODE_EQUI', $equipmentCode)->count();
    }

    private function calculateAvailability($equipmentCode): float
    {
        $equipment = DB::table('equipement')->where('CODE_BAR', $equipmentCode)->first();
        if (!$equipment || !$equipment->DATE_MISE_SERVICE) {
            return 0;
        }

        $totalTime = now()->diffInHours(\Carbon\Carbon::parse($equipment->DATE_MISE_SERVICE));
        $maintenanceTime = DB::table('ot')->where('CODE_EQUI', $equipmentCode)->sum('TEMPS_ARRET');
        
        if ($totalTime > 0) {
            return (($totalTime - $maintenanceTime) / $totalTime) * 100;
        }
        
        return 0;
    }
}
