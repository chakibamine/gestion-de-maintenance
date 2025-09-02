<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MaintenanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedZones();
        $this->seedAteliers();
        $this->seedFamilles();
        $this->seedEquipements();
        $this->seedInterventions();
        $this->seedEmployes();
        $this->seedEmployeCharges();
        $this->seedOTs();
    }

    private function seedZones(): void
    {
        $zones = [
            [
                'CODE_ZONE' => 'ZONE1',
                'DESC_ZONE' => 'Zone Production Principale',
                'RESPONSABLE' => 'Ahmed Benali',
                'LOCALISATION' => 'Bâtiment A - Niveau 1',
                'CRITICITE' => 4,
                'OBSERVATIONS' => 'Zone critique pour la production'
            ],
            [
                'CODE_ZONE' => 'ZONE2',
                'DESC_ZONE' => 'Zone Maintenance',
                'RESPONSABLE' => 'Fatima Zahra',
                'LOCALISATION' => 'Bâtiment B - Niveau 0',
                'CRITICITE' => 3,
                'OBSERVATIONS' => 'Zone dédiée aux activités de maintenance'
            ],
            [
                'CODE_ZONE' => 'ZONE3',
                'DESC_ZONE' => 'Zone Stockage',
                'RESPONSABLE' => 'Mohammed Tazi',
                'LOCALISATION' => 'Bâtiment C - Niveau -1',
                'CRITICITE' => 2,
                'OBSERVATIONS' => 'Zone de stockage des pièces et équipements'
            ]
        ];

        foreach ($zones as $zone) {
            DB::table('zone')->insert(array_merge($zone, [
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]));
        }
    }

    private function seedAteliers(): void
    {
        $ateliers = [
            [
                'CODE_AT' => 'AT1',
                'DESC_AT' => 'Atelier Mécanique',
                'CODE_ZONE' => 'ZONE1',
                'RESPONSABLE' => 'Karim El Amrani',
                'CAPACITE' => 15,
                'OBSERVATIONS' => 'Atelier principal pour la maintenance mécanique'
            ],
            [
                'CODE_AT' => 'AT2',
                'DESC_AT' => 'Atelier Électrique',
                'CODE_ZONE' => 'ZONE1',
                'RESPONSABLE' => 'Amina Benslimane',
                'CAPACITE' => 12,
                'OBSERVATIONS' => 'Atelier spécialisé en électricité industrielle'
            ],
            [
                'CODE_AT' => 'AT3',
                'DESC_AT' => 'Atelier Hydraulique',
                'CODE_ZONE' => 'ZONE2',
                'RESPONSABLE' => 'Hassan El Fassi',
                'CAPACITE' => 8,
                'OBSERVATIONS' => 'Atelier pour systèmes hydrauliques et pneumatiques'
            ]
        ];

        foreach ($ateliers as $atelier) {
            DB::table('atelier')->insert(array_merge($atelier, [
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]));
        }
    }

    private function seedFamilles(): void
    {
        $familles = [
            [
                'CODE_FAM' => 'FAM1',
                'DESC_FAM' => 'Machines de Production',
                'CATEGORIE' => 'Production',
                'CRITICITE' => 4,
                'OBSERVATIONS' => 'Équipements critiques pour la production'
            ],
            [
                'CODE_FAM' => 'FAM2',
                'DESC_FAM' => 'Systèmes de Transport',
                'CATEGORIE' => 'Logistique',
                'CRITICITE' => 3,
                'OBSERVATIONS' => 'Convoyeurs et systèmes de transport'
            ],
            [
                'CODE_FAM' => 'FAM3',
                'DESC_FAM' => 'Équipements de Contrôle',
                'CATEGORIE' => 'Qualité',
                'CRITICITE' => 2,
                'OBSERVATIONS' => 'Instruments de mesure et contrôle qualité'
            ]
        ];

        foreach ($familles as $famille) {
            DB::table('famille')->insert(array_merge($famille, [
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]));
        }
    }

    private function seedEquipements(): void
    {
        $equipements = [
            [
                'CODE_BAR' => 'EQ001',
                'DESC_EQUI' => 'Presse Hydraulique 500T',
                'CODE_A' => 'AT1',
                'CODE_FAM' => 'FAM1',
                'DATE_ACQUISITION' => '2020-03-15',
                'DATE_MISE_SERVICE' => '2020-04-01',
                'PRIX_ACQUISITION' => 250000.00,
                'ETAT_FONCTIONNEMENT' => 'F',
                'CRITICITE' => 4,
                'FABRICANT' => 'Schuler',
                'MODELE' => 'PHS-500',
                'NUMERO_SERIE' => 'SH2020-001'
            ],
            [
                'CODE_BAR' => 'EQ002',
                'DESC_EQUI' => 'Convoyeur Principal',
                'CODE_A' => 'AT2',
                'CODE_FAM' => 'FAM2',
                'DATE_ACQUISITION' => '2019-08-20',
                'DATE_MISE_SERVICE' => '2019-09-10',
                'PRIX_ACQUISITION' => 45000.00,
                'ETAT_FONCTIONNEMENT' => 'F',
                'CRITICITE' => 3,
                'FABRICANT' => 'Siemens',
                'MODELE' => 'CV-2000',
                'NUMERO_SERIE' => 'SI2019-045'
            ],
            [
                'CODE_BAR' => 'EQ003',
                'DESC_EQUI' => 'Système de Contrôle Qualité',
                'CODE_A' => 'AT3',
                'CODE_FAM' => 'FAM3',
                'DATE_ACQUISITION' => '2021-01-10',
                'DATE_MISE_SERVICE' => '2021-02-01',
                'PRIX_ACQUISITION' => 75000.00,
                'ETAT_FONCTIONNEMENT' => 'F',
                'CRITICITE' => 2,
                'FABRICANT' => 'Mitutoyo',
                'MODELE' => 'QC-1000',
                'NUMERO_SERIE' => 'MI2021-012'
            ]
        ];

        foreach ($equipements as $equipement) {
            DB::table('equipement')->insert(array_merge($equipement, [
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]));
        }
    }

    private function seedInterventions(): void
    {
        $interventions = [
            [
                'CODE_INTER' => 'INT001',
                'DESC_INTER' => 'Maintenance Préventive Presse Hydraulique',
                'TYPE_INTER' => 'P',
                'DUREE_PREVUE' => 240, // 4 hours
                'COUT_PREVU' => 1500.00,
                'NIVEAU_DIFFICULTE' => 2,
                'PROCEDURE' => 'Vérification des joints, changement d\'huile, calibration',
                'PIECES_NECESSAIRES' => 'Joints hydrauliques, huile ISO 46, filtres',
                'OBSERVATIONS' => 'Maintenance trimestrielle standard'
            ],
            [
                'CODE_INTER' => 'INT002',
                'DESC_INTER' => 'Réparation Convoyeur',
                'TYPE_INTER' => 'C',
                'DUREE_PREVUE' => 180, // 3 hours
                'COUT_PREVU' => 800.00,
                'NIVEAU_DIFFICULTE' => 3,
                'PROCEDURE' => 'Remplacement du moteur, vérification des roulements',
                'PIECES_NECESSAIRES' => 'Moteur électrique 5.5kW, roulements 6205',
                'OBSERVATIONS' => 'Réparation suite à panne moteur'
            ],
            [
                'CODE_INTER' => 'INT003',
                'DESC_INTER' => 'Calibration Système Contrôle',
                'TYPE_INTER' => 'P',
                'DUREE_PREVUE' => 120, // 2 hours
                'COUT_PREVU' => 300.00,
                'NIVEAU_DIFFICULTE' => 1,
                'PROCEDURE' => 'Calibration avec étalons de référence',
                'PIECES_NECESSAIRES' => 'Étalons de calibration, logiciel de calibration',
                'OBSERVATIONS' => 'Calibration mensuelle requise'
            ]
        ];

        foreach ($interventions as $intervention) {
            DB::table('intervention')->insert(array_merge($intervention, [
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]));
        }
    }

    private function seedEmployes(): void
    {
        $employes = [
            [
                'MATRICULE' => 'EMP001',
                'MAT_RH' => 'RH001',
                'DESC_EMP' => 'Karim El Amrani',
                'DATE_EMBAUCHE' => '2018-06-01',
                'DATE_FIN' => null,
                'RESSOURCE' => 'Technicien Mécanique',
                'STATU' => true
            ],
            [
                'MATRICULE' => 'EMP002',
                'MAT_RH' => 'RH002',
                'DESC_EMP' => 'Amina Benslimane',
                'DATE_EMBAUCHE' => '2019-03-15',
                'DATE_FIN' => null,
                'RESSOURCE' => 'Technicien Électrique',
                'STATU' => true
            ],
            [
                'MATRICULE' => 'EMP003',
                'MAT_RH' => 'RH003',
                'DESC_EMP' => 'Hassan El Fassi',
                'DATE_EMBAUCHE' => '2020-01-10',
                'DATE_FIN' => null,
                'RESSOURCE' => 'Technicien Hydraulique',
                'STATU' => true
            ]
        ];

        foreach ($employes as $employe) {
            DB::table('employes')->insert(array_merge($employe, [
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]));
        }
    }

    private function seedEmployeCharges(): void
    {
        $charges = [
            [
                'MATRICULE' => 'EMP001',
                'CODE_INTER' => 'INT001',
                'DATE_DEBUT' => Carbon::now()->subDays(5),
                'DATE_FIN' => Carbon::now()->subDays(5)->addHours(4),
                'HEURES_TRAVAILLEES' => 4.0,
                'COUT_HORAIRE' => 25.00,
                'OBSERVATIONS' => 'Maintenance préventive réalisée avec succès',
                'STATU' => true
            ],
            [
                'MATRICULE' => 'EMP002',
                'CODE_INTER' => 'INT002',
                'DATE_DEBUT' => Carbon::now()->subDays(2),
                'DATE_FIN' => Carbon::now()->subDays(2)->addHours(3),
                'HEURES_TRAVAILLEES' => 3.0,
                'COUT_HORAIRE' => 28.00,
                'OBSERVATIONS' => 'Réparation convoyeur terminée',
                'STATU' => true
            ]
        ];

        foreach ($charges as $charge) {
            DB::table('employe_charge')->insert(array_merge($charge, [
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]));
        }
    }

    private function seedOTs(): void
    {
        $ots = [
            [
                'N_OT' => 'OT2024001',
                'ETAT' => 'T',
                'DESC_OT' => 'Maintenance Préventive Presse Hydraulique EQ001',
                'CODE_EQUI' => 'EQ001',
                'CODE_INTER' => 'INT001',
                'DATE_DEBUT' => Carbon::now()->subDays(5),
                'DATE_DEBUT_PREV' => Carbon::now()->subDays(5),
                'TEMPS_ARRET' => 4.0,
                'PERTE_PRO' => 0.00,
                'CREATEUR' => 'EMP001',
                'DATE_FIN' => Carbon::now()->subDays(5)->addHours(4),
                'PRIORITE' => 2,
                'DATE_RAPPORT' => Carbon::now()->subDays(5)->addHours(4),
                'STATU' => true
            ],
            [
                'N_OT' => 'OT2024002',
                'ETAT' => 'T',
                'DESC_OT' => 'Réparation Convoyeur Principal EQ002',
                'CODE_EQUI' => 'EQ002',
                'CODE_INTER' => 'INT002',
                'DATE_DEBUT' => Carbon::now()->subDays(2),
                'DATE_DEBUT_PREV' => Carbon::now()->subDays(2),
                'TEMPS_ARRET' => 3.0,
                'PERTE_PRO' => 1500.00,
                'CREATEUR' => 'EMP002',
                'DATE_FIN' => Carbon::now()->subDays(2)->addHours(3),
                'PRIORITE' => 3,
                'DATE_RAPPORT' => Carbon::now()->subDays(2)->addHours(3),
                'STATU' => true
            ],
            [
                'N_OT' => 'OT2024003',
                'ETAT' => 'A',
                'DESC_OT' => 'Calibration Système Contrôle Qualité EQ003',
                'CODE_EQUI' => 'EQ003',
                'CODE_INTER' => 'INT003',
                'DATE_DEBUT' => null,
                'DATE_DEBUT_PREV' => Carbon::now()->addDays(7),
                'TEMPS_ARRET' => 0.0,
                'PERTE_PRO' => 0.00,
                'CREATEUR' => 'EMP003',
                'DATE_FIN' => null,
                'PRIORITE' => 1,
                'DATE_RAPPORT' => null,
                'STATU' => false
            ]
        ];

        foreach ($ots as $ot) {
            DB::table('ot')->insert(array_merge($ot, [
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]));
        }
    }
}
