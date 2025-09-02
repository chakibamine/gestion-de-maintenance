<?php

namespace App\Services;

use App\Models\OT;
use App\Models\Equipement;
use App\Models\Intervention;
use App\Models\Employe;
use App\Models\Zone;
use App\Models\Atelier;
use App\Models\Famille;
use App\Models\EmployeCharge;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PowerBiExportService
{
    /**
     * Export all data from MySQL to Power BI optimized tables
     */
    public function exportToMySQL(): array
    {
        try {
            $results = [
                'ot_data' => $this->exportOTData(),
                'equipment_data' => $this->exportEquipmentData(),
                'intervention_data' => $this->exportInterventionData(),
                'employee_data' => $this->exportEmployeeData(),
                'zone_data' => $this->exportZoneData(),
                'employee_charge_data' => $this->exportEmployeeChargeData(),
                'maintenance_metrics' => $this->exportMaintenanceMetrics(),
                'downtime_analysis' => $this->exportDowntimeAnalysis(),
                'zone_performance' => $this->exportZonePerformance(),
                'equipment_performance' => $this->exportEquipmentPerformance(),
                'employee_productivity' => $this->exportEmployeeProductivity(),
                'cost_analysis' => $this->exportCostAnalysis(),
                'preventive_maintenance' => $this->exportPreventiveMaintenance(),
                'critical_alerts' => $this->exportCriticalAlerts()
            ];

            Log::info('Power BI data export completed successfully', [
                'exported_at' => now(),
                'results' => array_map(fn($r) => count($r), $results)
            ]);

            return $results;

        } catch (\Exception $e) {
            Log::error('Power BI data export failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Export OT data to Power BI table
     */
    private function exportOTData(): array
    {
        $ots = OT::with(['equipement', 'intervention', 'createur', 'atelier', 'zone'])
            ->orderBy('DATE_DEBUT', 'desc')
            ->get();

        // Clear existing data
        DB::table('ot_powerbi')->truncate();

        $exportedData = [];
        foreach ($ots as $ot) {
            $data = [
                'N_OT' => $ot->N_OT,
                'ETAT' => $ot->ETAT,
                'DESC_OT' => $ot->DESC_OT,
                'CODE_EQUI' => $ot->CODE_EQUI,
                'CODE_INTER' => $ot->CODE_INTER,
                'DATE_DEBUT' => $ot->DATE_DEBUT?->toISOString(),
                'DATE_DEBUT_PREV' => $ot->DATE_DEBUT_PREV?->toISOString(),
                'TEMPS_ARRET' => $ot->TEMPS_ARRET,
                'PERTE_PRO' => $ot->PERTE_PRO,
                'CREATEUR' => $ot->CREATEUR,
                'DATE_FIN' => $ot->DATE_FIN?->toISOString(),
                'PRIORITE' => $ot->PRIORITE,
                'DATE_RAPPORT' => $ot->DATE_RAPPORT?->toISOString(),
                'DESC_EQUI' => $ot->equipement?->DESC_EQUI,
                'CODE_ZONE' => $ot->zone?->CODE_ZONE,
                'DESC_ZONE' => $ot->zone?->DESC_ZONE,
                'CODE_AT' => $ot->atelier?->CODE_AT,
                'DESC_AT' => $ot->atelier?->DESC_AT,
                'DESC_EMP' => $ot->createur?->DESC_EMP,
                'DESC_INTER' => $ot->intervention?->DESC_INTER,
                'CODE_TYPE' => $ot->intervention?->CODE_TYPE,
                'CODE_CLASSE' => $ot->intervention?->CODE_CLASSE,
                'STATUS_TEXT' => $ot->status_text,
                'PRIORITY_TEXT' => $ot->priority_text,
                'DURATION' => $ot->duration,
                'IS_OVERDUE' => $ot->is_overdue,
                'exported_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ];

            DB::table('ot_powerbi')->insert($data);
            $exportedData[] = $data;
        }

        return $exportedData;
    }

    /**
     * Export Equipment data to Power BI table
     */
    private function exportEquipmentData(): array
    {
        $equipments = Equipement::with(['atelier', 'famille', 'zone', 'ots'])
            ->orderBy('CODE_BAR')
            ->get();

        // Clear existing data
        DB::table('equipment_powerbi')->truncate();

        $exportedData = [];
        foreach ($equipments as $equipment) {
            $data = [
                'CODE_BAR' => $equipment->CODE_BAR,
                'DESC_EQUI' => $equipment->DESC_EQUI,
                'CODE_A' => $equipment->CODE_A,
                'CODE_FAM' => $equipment->CODE_FAM,
                'DATE_ACQUISITION' => $equipment->DATE_ACQUISITION?->toISOString(),
                'DATE_MISE_SERVICE' => $equipment->DATE_MISE_SERVICE?->toISOString(),
                'PRIX_ACQUISITION' => $equipment->PRIX_ACQUISITION,
                'ETAT_FONCTIONNEMENT' => $equipment->ETAT_FONCTIONNEMENT,
                'CRITICITE' => $equipment->CRITICITE,
                'FABRICANT' => $equipment->FABRICANT,
                'MODELE' => $equipment->MODELE,
                'NUMERO_SERIE' => $equipment->NUMERO_SERIE,
                'DESC_AT' => $equipment->atelier?->DESC_AT,
                'CODE_ZONE' => $equipment->zone?->CODE_ZONE,
                'DESC_ZONE' => $equipment->zone?->DESC_ZONE,
                'DESC_FAM' => $equipment->famille?->DESC_FAM,
                'CRITICITE_TEXT' => $equipment->criticite_text,
                'ETAT_TEXT' => $equipment->etat_text,
                'AGE' => $equipment->age,
                'MAINTENANCE_COUNT' => $equipment->maintenance_count,
                'AVAILABILITY' => $equipment->calculateAvailability(),
                'IS_CRITICAL' => $equipment->isCritical(),
                'IS_FUNCTIONAL' => $equipment->isFunctional(),
                'exported_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ];

            DB::table('equipment_powerbi')->insert($data);
            $exportedData[] = $data;
        }

        return $exportedData;
    }

    /**
     * Export Intervention data to Power BI table
     */
    private function exportInterventionData(): array
    {
        $interventions = Intervention::orderBy('CODE_INTER')->get();

        // Clear existing data
        DB::table('intervention_powerbi')->truncate();

        $exportedData = [];
        foreach ($interventions as $intervention) {
            $data = [
                'CODE_INTER' => $intervention->CODE_INTER,
                'DESC_INTER' => $intervention->DESC_INTER,
                'CODE_TYPE' => $intervention->CODE_TYPE,
                'CODE_CLASSE' => $intervention->CODE_CLASSE,
                'NIVEAU_DIFFICULTE' => $intervention->NIVEAU_DIFFICULTE,
                'DUREE_ESTIMEE' => $intervention->DUREE_ESTIMEE,
                'DUREE_REALISEE' => $intervention->DUREE_REALISEE,
                'COUT_ESTIME' => $intervention->COUT_ESTIME,
                'COUT_REEL' => $intervention->COUT_REEL,
                'STATU' => $intervention->STATU,
                'exported_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ];

            DB::table('intervention_powerbi')->insert($data);
            $exportedData[] = $data;
        }

        return $exportedData;
    }

    /**
     * Export Employee data to Power BI table
     */
    private function exportEmployeeData(): array
    {
        $employees = Employe::with(['atelier.zone'])->orderBy('MATRICULE')->get();

        // Clear existing data
        DB::table('employee_powerbi')->truncate();

        $exportedData = [];
        foreach ($employees as $employee) {
            $data = [
                'MATRICULE' => $employee->MATRICULE,
                'DESC_EMP' => $employee->DESC_EMP,
                'NOM' => $employee->NOM,
                'PRENOM' => $employee->PRENOM,
                'DATE_EMBAUCHE' => $employee->DATE_EMBAUCHE?->toISOString(),
                'STATU' => $employee->STATU,
                'RESSOURCE' => $employee->RESSOURCE,
                'CODE_AT' => $employee->CODE_AT,
                'DESC_AT' => $employee->atelier?->DESC_AT,
                'CODE_ZONE' => $employee->atelier?->zone?->CODE_ZONE,
                'DESC_ZONE' => $employee->atelier?->zone?->DESC_ZONE,
                'exported_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ];

            DB::table('employee_powerbi')->insert($data);
            $exportedData[] = $data;
        }

        return $exportedData;
    }

    /**
     * Export Zone data to Power BI table
     */
    private function exportZoneData(): array
    {
        $zones = Zone::with(['ateliers', 'equipements'])->orderBy('CODE_ZONE')->get();

        // Clear existing data
        DB::table('zone_powerbi')->truncate();

        $exportedData = [];
        foreach ($zones as $zone) {
            $data = [
                'CODE_ZONE' => $zone->CODE_ZONE,
                'DESC_ZONE' => $zone->DESC_ZONE,
                'RESPONSABLE' => $zone->RESPONSABLE,
                'LOCALISATION' => $zone->LOCALISATION,
                'CRITICITE' => $zone->CRITICITE,
                'ATELIER_COUNT' => $zone->ateliers->count(),
                'EQUIPMENT_COUNT' => $zone->equipements->count(),
                'CRITICITE_TEXT' => $this->getCriticiteText($zone->CRITICITE),
                'exported_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ];

            DB::table('zone_powerbi')->insert($data);
            $exportedData[] = $data;
        }

        return $exportedData;
    }

    /**
     * Export Employee Charge data to Power BI table
     */
    private function exportEmployeeChargeData(): array
    {
        $charges = EmployeCharge::with(['employe', 'atelier.zone'])->orderBy('DATE_CHARGE')->get();

        // Clear existing data
        DB::table('employee_charge_powerbi')->truncate();

        $exportedData = [];
        foreach ($charges as $charge) {
            $data = [
                'ID' => $charge->ID,
                'MATRICULE' => $charge->MATRICULE,
                'CODE_AT' => $charge->CODE_AT,
                'DATE_CHARGE' => $charge->DATE_CHARGE?->toISOString(),
                'HEURES_TRAVAILLEES' => $charge->HEURES_TRAVAILLEES,
                'TYPE_CHARGE' => $charge->TYPE_CHARGE,
                'DESC_EMP' => $charge->employe?->DESC_EMP,
                'DESC_AT' => $charge->atelier?->DESC_AT,
                'CODE_ZONE' => $charge->atelier?->zone?->CODE_ZONE,
                'DESC_ZONE' => $charge->atelier?->zone?->DESC_ZONE,
                'exported_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ];

            DB::table('employee_charge_powerbi')->insert($data);
            $exportedData[] = $data;
        }

        return $exportedData;
    }

    /**
     * Export Maintenance Metrics to Power BI table
     */
    private function exportMaintenanceMetrics(): array
    {
        $currentMonth = now()->startOfMonth();
        $lastMonth = now()->subMonth()->startOfMonth();

        $currentMonthOTs = OT::whereMonth('DATE_DEBUT', $currentMonth->month)
            ->whereYear('DATE_DEBUT', $currentMonth->year)
            ->count();

        $lastMonthOTs = OT::whereMonth('DATE_DEBUT', $lastMonth->month)
            ->whereYear('DATE_DEBUT', $lastMonth->year)
            ->count();

        $completedOTs = OT::where('ETAT', 'T')->count();
        $pendingOTs = OT::where('ETAT', 'A')->count();
        $inProgressOTs = OT::where('ETAT', 'C')->count();
        $totalOTs = OT::count();

        $data = [
            'total_ots' => $totalOTs,
            'completed_ots' => $completedOTs,
            'pending_ots' => $pendingOTs,
            'in_progress_ots' => $inProgressOTs,
            'current_month_ots' => $currentMonthOTs,
            'last_month_ots' => $lastMonthOTs,
            'completion_rate' => $totalOTs > 0 ? round(($completedOTs / $totalOTs) * 100, 2) : 0,
            'avg_priority' => OT::avg('PRIORITE'),
            'critical_equipment_count' => Equipement::where('CRITICITE', 4)->count(),
            'functional_equipment_count' => Equipement::where('ETAT_FONCTIONNEMENT', 'F')->count(),
            'exported_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ];

        // Clear existing data
        DB::table('maintenance_metrics_powerbi')->truncate();
        DB::table('maintenance_metrics_powerbi')->insert($data);

        return [$data];
    }

    /**
     * Export Downtime Analysis to Power BI table
     */
    private function exportDowntimeAnalysis(): array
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

        $monthlyTrend = $this->getMonthlyDowntimeTrend();

        $data = [
            'total_downtime_hours' => OT::sum('TEMPS_ARRET'),
            'avg_downtime_per_ot' => OT::avg('TEMPS_ARRET'),
            'downtime_by_zone' => json_encode($downtimeByZone),
            'downtime_by_equipment' => json_encode($downtimeByEquipment),
            'monthly_downtime_trend' => json_encode($monthlyTrend),
            'exported_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ];

        // Clear existing data
        DB::table('downtime_analysis_powerbi')->truncate();
        DB::table('downtime_analysis_powerbi')->insert($data);

        return [$data];
    }

    /**
     * Export Zone Performance to Power BI table
     */
    private function exportZonePerformance(): array
    {
        $zones = Zone::with(['ateliers.equipements.ots'])->get();

        // Clear existing data
        DB::table('zone_performance_powerbi')->truncate();

        $exportedData = [];
        foreach ($zones as $zone) {
            $totalEquipment = $zone->ateliers->sum(function ($atelier) {
                return $atelier->equipements->count();
            });

            $totalOTs = $zone->ateliers->sum(function ($atelier) {
                return $atelier->equipements->sum(function ($equipment) {
                    return $equipment->ots->count();
                });
            });

            $completedOTs = $zone->ateliers->sum(function ($atelier) {
                return $atelier->equipements->sum(function ($equipment) {
                    return $equipment->ots->where('ETAT', 'T')->count();
                });
            });

            $data = [
                'CODE_ZONE' => $zone->CODE_ZONE,
                'DESC_ZONE' => $zone->DESC_ZONE,
                'TOTAL_EQUIPMENT' => $totalEquipment,
                'TOTAL_OTS' => $totalOTs,
                'COMPLETED_OTS' => $completedOTs,
                'PERFORMANCE_RATE' => $totalOTs > 0 ? round(($completedOTs / $totalOTs) * 100, 2) : 0,
                'CRITICITE' => $zone->CRITICITE,
                'exported_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ];

            DB::table('zone_performance_powerbi')->insert($data);
            $exportedData[] = $data;
        }

        return $exportedData;
    }

    /**
     * Export Equipment Performance to Power BI table
     */
    private function exportEquipmentPerformance(): array
    {
        $equipments = Equipement::with(['ots', 'atelier.zone'])->get();

        // Clear existing data
        DB::table('equipment_performance_powerbi')->truncate();

        $exportedData = [];
        foreach ($equipments as $equipment) {
            $totalOTs = $equipment->ots->count();
            $completedOTs = $equipment->ots->where('ETAT', 'T')->count();
            $totalDowntime = $equipment->ots->sum('TEMPS_ARRET');

            $data = [
                'CODE_BAR' => $equipment->CODE_BAR,
                'DESC_EQUI' => $equipment->DESC_EQUI,
                'CODE_AT' => $equipment->CODE_A,
                'DESC_AT' => $equipment->atelier?->DESC_AT,
                'CODE_ZONE' => $equipment->zone?->CODE_ZONE,
                'DESC_ZONE' => $equipment->zone?->DESC_ZONE,
                'TOTAL_OTS' => $totalOTs,
                'COMPLETED_OTS' => $completedOTs,
                'PERFORMANCE_RATE' => $totalOTs > 0 ? round(($completedOTs / $totalOTs) * 100, 2) : 0,
                'TOTAL_DOWNTIME' => $totalDowntime,
                'AVG_DOWNTIME' => $totalOTs > 0 ? round($totalDowntime / $totalOTs, 2) : 0,
                'CRITICITE' => $equipment->CRITICITE,
                'ETAT_FONCTIONNEMENT' => $equipment->ETAT_FONCTIONNEMENT,
                'AVAILABILITY' => $equipment->calculateAvailability(),
                'exported_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ];

            DB::table('equipment_performance_powerbi')->insert($data);
            $exportedData[] = $data;
        }

        return $exportedData;
    }

    /**
     * Export Employee Productivity to Power BI table
     */
    private function exportEmployeeProductivity(): array
    {
        $employees = Employe::with(['ots', 'atelier.zone'])->get();

        // Clear existing data
        DB::table('employee_productivity_powerbi')->truncate();

        $exportedData = [];
        foreach ($employees as $employee) {
            $totalOTs = $employee->ots->count();
            $completedOTs = $employee->ots->where('ETAT', 'T')->count();
            $totalHours = $employee->ots->sum('TEMPS_ARRET');

            $data = [
                'MATRICULE' => $employee->MATRICULE,
                'DESC_EMP' => $employee->DESC_EMP,
                'CODE_AT' => $employee->CODE_AT,
                'DESC_AT' => $employee->atelier?->DESC_AT,
                'CODE_ZONE' => $employee->atelier?->zone?->CODE_ZONE,
                'DESC_ZONE' => $employee->atelier?->zone?->DESC_ZONE,
                'TOTAL_OTS' => $totalOTs,
                'COMPLETED_OTS' => $completedOTs,
                'PRODUCTIVITY_RATE' => $totalOTs > 0 ? round(($completedOTs / $totalOTs) * 100, 2) : 0,
                'TOTAL_HOURS' => $totalHours,
                'AVG_HOURS_PER_OT' => $totalOTs > 0 ? round($totalHours / $totalOTs, 2) : 0,
                'STATU' => $employee->STATU,
                'RESSOURCE' => $employee->RESSOURCE,
                'exported_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ];

            DB::table('employee_productivity_powerbi')->insert($data);
            $exportedData[] = $data;
        }

        return $exportedData;
    }

    /**
     * Export Cost Analysis to Power BI table
     */
    private function exportCostAnalysis(): array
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

        $data = [
            'total_downtime_cost' => OT::sum('TEMPS_ARRET'),
            'total_production_loss' => OT::sum('PERTE_PRO'),
            'avg_downtime_cost_per_ot' => OT::avg('TEMPS_ARRET'),
            'avg_production_loss_per_ot' => OT::avg('PERTE_PRO'),
            'cost_by_zone' => json_encode($costByZone),
            'cost_by_equipment' => json_encode($costByEquipment),
            'exported_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ];

        // Clear existing data
        DB::table('cost_analysis_powerbi')->truncate();
        DB::table('cost_analysis_powerbi')->insert($data);

        return [$data];
    }

    /**
     * Export Preventive Maintenance to Power BI table
     */
    private function exportPreventiveMaintenance(): array
    {
        $upcomingMaintenance = Equipement::with(['atelier.zone'])
            ->where('CRITICITE', '>=', 3)
            ->get()
            ->map(function ($equipment) {
                $lastMaintenance = $equipment->ots()->latest('DATE_DEBUT')->first();
                $nextMaintenance = $lastMaintenance ? 
                    $lastMaintenance->DATE_DEBUT->addMonths($equipment->isCritical() ? 6 : 12) : 
                    now()->addMonths(6);

                return [
                    'CODE_BAR' => $equipment->CODE_BAR,
                    'DESC_EQUI' => $equipment->DESC_EQUI,
                    'CODE_AT' => $equipment->CODE_A,
                    'DESC_AT' => $equipment->atelier?->DESC_AT,
                    'CODE_ZONE' => $equipment->zone?->CODE_ZONE,
                    'DESC_ZONE' => $equipment->zone?->DESC_ZONE,
                    'CRITICITE' => $equipment->CRITICITE,
                    'LAST_MAINTENANCE' => $lastMaintenance?->DATE_DEBUT?->toISOString(),
                    'NEXT_MAINTENANCE' => $nextMaintenance->toISOString(),
                    'DAYS_UNTIL_MAINTENANCE' => now()->diffInDays($nextMaintenance),
                    'IS_OVERDUE' => $nextMaintenance->isPast()
                ];
            })
            ->sortBy('DAYS_UNTIL_MAINTENANCE')
            ->values()
            ->toArray();

        // Clear existing data
        DB::table('preventive_maintenance_powerbi')->truncate();

        $exportedData = [];
        foreach ($upcomingMaintenance as $maintenance) {
            $data = array_merge($maintenance, [
                'exported_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::table('preventive_maintenance_powerbi')->insert($data);
            $exportedData[] = $data;
        }

        return $exportedData;
    }

    /**
     * Export Critical Alerts to Power BI table
     */
    private function exportCriticalAlerts(): array
    {
        $criticalEquipment = Equipement::where('CRITICITE', 4)
            ->orWhere('ETAT_FONCTIONNEMENT', 'NF')
            ->with(['atelier.zone', 'ots' => function ($query) {
                $query->where('ETAT', '!=', 'T')->orderBy('DATE_DEBUT', 'desc');
            }])
            ->get();

        $overdueOTs = OT::where('ETAT', '!=', 'T')
            ->where('DATE_DEBUT_PREV', '<', now())
            ->with(['equipement.atelier.zone'])
            ->get();

        $alerts = [];

        // Critical equipment alerts
        foreach ($criticalEquipment as $equipment) {
            $alerts[] = [
                'type' => 'CRITICAL_EQUIPMENT',
                'severity' => 'HIGH',
                'message' => "Équipement critique: {$equipment->DESC_EQUI}",
                'equipment_code' => $equipment->CODE_BAR,
                'zone' => $equipment->zone?->DESC_ZONE,
                'atelier' => $equipment->atelier?->DESC_AT,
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
                'equipment' => $ot->equipement?->DESC_EQUI,
                'zone' => $ot->zone?->DESC_ZONE,
                'days_overdue' => now()->diffInDays($ot->DATE_DEBUT_PREV),
                'created_at' => now()->toISOString()
            ];
        }

        $data = [
            'total_alerts' => count($alerts),
            'critical_alerts' => count(array_filter($alerts, fn($a) => $a['severity'] === 'HIGH')),
            'medium_alerts' => count(array_filter($alerts, fn($a) => $a['severity'] === 'MEDIUM')),
            'alerts' => json_encode($alerts),
            'exported_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ];

        // Clear existing data
        DB::table('critical_alerts_powerbi')->truncate();
        DB::table('critical_alerts_powerbi')->insert($data);

        return [$data];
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
     * Get criticity text
     */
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
}
