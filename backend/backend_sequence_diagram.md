# Diagramme de Séquence - Système de Gestion de Maintenance

## Vue d'ensemble du système

Le backend est un système de gestion de maintenance industrielle avec les composants suivants :

### Modèles principaux :
- **OT (Ordre de Travail)** : Ordres de maintenance
- **Equipement** : Équipements industriels
- **Intervention** : Types d'interventions
- **Employe** : Personnel de maintenance
- **Zone** : Zones géographiques/opérationnelles
- **Atelier** : Ateliers de maintenance
- **Famille** : Familles d'équipements
- **EmployeCharge** : Assignations d'employés aux interventions
- **User** : Utilisateurs du système

### Contrôleurs principaux :
- **AuthController** : Authentification JWT
- **OTController** : Gestion des ordres de travail
- **DashboardController** : Tableaux de bord et analytics
- **EquipementController** : Gestion des équipements
- **InterventionController** : Gestion des interventions
- **EmployeController** : Gestion du personnel
- **ZoneController** : Gestion des zones
- **AtelierController** : Gestion des ateliers
- **FamilleController** : Gestion des familles d'équipements
- **EmployeChargeController** : Gestion des assignations
- **PowerBiController** : Intégration Power BI

## Diagramme de Séquence - Création d'un Ordre de Travail (OT)

```mermaid
sequenceDiagram
    participant Client as Client (Frontend)
    participant Backend as Backend (API)
    participant DB as Base de Données

    Note over Client, DB: Authentification (Login)
    Client->>Backend: Saisir email + mot de passe
    Backend->>DB: Vérification des identifiants
    DB-->>Backend: Résultat (utilisateur trouvé ou non)

    alt Identifiants invalides
        Backend-->>Client: 401 Échec d'authentification
    else Identifiants valides
        Backend->>Backend: Génération JWT Token
        Backend-->>Client: 200 Succès + Token + Infos utilisateur
    end

```

## Diagramme de Séquence - Consultation du Dashboard

```mermaid
sequenceDiagram
    participant Client as Client Frontend
    participant Auth as AuthController
    participant Dashboard as DashboardController
    participant OT as OT Model
    participant Equip as Equipement Model
    participant Emp as Employe Model
    participant Zone as Zone Model
    participant DB as Database

    Note over Client, DB: Authentification
    Client->>Auth: POST /api/login (email, password)
    Auth->>DB: Vérifier credentials
    DB-->>Auth: User data
    Auth-->>Client: JWT token

    Note over Client, DB: Consultation Dashboard
    Client->>Dashboard: GET /api/maintenance/dashboard (JWT)
    Dashboard->>OT: Compter OT par statut
    OT->>DB: SELECT COUNT(*) FROM ot WHERE ETAT = 'T'
    DB-->>OT: Completed count
    OT->>DB: SELECT COUNT(*) FROM ot WHERE ETAT = 'C'
    DB-->>OT: In progress count
    OT->>DB: SELECT COUNT(*) FROM ot WHERE ETAT = 'A'
    DB-->>OT: Pending count
    OT-->>Dashboard: OT statistics
    
    Dashboard->>Equip: Compter équipements par statut
    Equip->>DB: SELECT COUNT(*) FROM equipement WHERE ETAT_FONCTIONNEMENT = 'F'
    DB-->>Equip: Functional count
    Equip->>DB: SELECT COUNT(*) FROM equipement WHERE ETAT_FONCTIONNEMENT = 'M'
    DB-->>Equip: Maintenance count
    Equip-->>Dashboard: Equipment statistics
    
    Dashboard->>Emp: Compter employés actifs
    Emp->>DB: SELECT COUNT(*) FROM employes WHERE STATU = 1
    DB-->>Emp: Active employees count
    Emp-->>Dashboard: Employee statistics
    
    Dashboard->>Zone: Compter zones
    Zone->>DB: SELECT COUNT(*) FROM zone
    DB-->>Zone: Zones count
    Zone-->>Dashboard: Zone statistics
    
    Dashboard->>Dashboard: Calculer métriques de performance
    Dashboard->>OT: Calculer taux de completion
    OT->>DB: SELECT AVG(TEMPS_ARRET) FROM ot WHERE ETAT = 'T'
    DB-->>OT: Average completion time
    OT-->>Dashboard: Performance metrics
    
    Dashboard->>Dashboard: Préparer données dashboard
    Dashboard-->>Client: 200 OK + Dashboard data (summary, stats, alerts, activities)
```

## Diagramme de Séquence - Import de données CSV/Excel

```mermaid
sequenceDiagram
    participant Client as Client Frontend
    participant OT as OTController
    participant Equip as Equipement Model
    participant Interv as Intervention Model
    participant Emp as Employe Model
    participant DB as Database

    Note over Client, DB: Import de données OT
    Client->>OT: POST /api/maintenance/ots/upload-excel (JWT + CSV file)
    OT->>OT: Valider fichier (type, taille)
    
    alt Fichier invalide
        OT-->>Client: 400 Bad Request
    else Fichier valide
        OT->>OT: Lire en-têtes CSV
        OT->>OT: Traiter chaque ligne
        
        loop Pour chaque ligne CSV
            OT->>OT: Mapper colonnes CSV vers champs DB
            OT->>Equip: Vérifier existence équipement
            Equip->>DB: SELECT * FROM equipement WHERE CODE_BAR = ?
            DB-->>Equip: Equipment exists
            Equip-->>OT: Validation OK
            
            OT->>Interv: Vérifier existence intervention
            Interv->>DB: SELECT * FROM intervention WHERE CODE_INTER = ?
            DB-->>Interv: Intervention exists
            Interv-->>OT: Validation OK
            
            OT->>Emp: Vérifier existence employé
            Emp->>DB: SELECT * FROM employes WHERE MATRICULE = ?
            DB-->>Emp: Employee exists
            Emp-->>OT: Validation OK
            
            alt OT existe déjà
                OT->>DB: UPDATE ot SET ... WHERE N_OT = ?
                DB-->>OT: OT updated
            else Nouvel OT
                OT->>DB: INSERT INTO ot (...)
                DB-->>OT: OT created
            end
        end
        
        OT->>OT: Compiler résultats (imported, updated, errors)
        OT-->>Client: 200 OK + Import results
    end
```

## Diagramme de Séquence - Power BI Data Export

```mermaid
sequenceDiagram
    participant PowerBI as Power BI
    participant Dashboard as DashboardController
    participant OT as OT Model
    participant Equip as Equipement Model
    participant Emp as Employe Model
    participant Zone as Zone Model
    participant DB as Database

    Note over PowerBI, DB: Export de données pour Power BI
    PowerBI->>Dashboard: GET /api/test/powerbi-data
    Dashboard->>OT: Récupérer statistiques maintenance
    OT->>DB: SELECT COUNT(*), AVG(TEMPS_ARRET), SUM(PERTE_PRO) FROM ot
    DB-->>OT: Maintenance statistics
    OT-->>Dashboard: Maintenance data
    
    Dashboard->>Equip: Récupérer statistiques équipements
    Equip->>DB: SELECT COUNT(*), ETAT_FONCTIONNEMENT, CRITICITE FROM equipement GROUP BY ETAT_FONCTIONNEMENT
    DB-->>Equip: Equipment statistics
    Equip-->>Dashboard: Equipment data
    
    Dashboard->>Emp: Récupérer statistiques employés
    Emp->>DB: SELECT COUNT(*), STATU, RESSOURCE FROM employes GROUP BY STATU
    DB-->>Emp: Employee statistics
    Emp-->>Dashboard: Employee data
    
    Dashboard->>Zone: Récupérer statistiques zones
    Zone->>DB: SELECT COUNT(*), CRITICITE FROM zone GROUP BY CRITICITE
    DB-->>Zone: Zone statistics
    Zone-->>Dashboard: Zone data
    
    Dashboard->>Dashboard: Calculer MTTR par zone
    Dashboard->>DB: SELECT ZONE.CODE_ZONE, AVG(OT.TEMPS_ARRET) FROM ot JOIN equipement ON ot.CODE_EQUI = equipement.CODE_BAR JOIN atelier ON equipement.CODE_A = atelier.CODE_AT JOIN zone ON atelier.CODE_ZONE = zone.CODE_ZONE WHERE ot.ETAT = 'T' GROUP BY ZONE.CODE_ZONE
    DB-->>Dashboard: MTTR by zone data
    
    Dashboard->>Dashboard: Calculer analyse des temps d'arrêt
    Dashboard->>DB: SELECT YEAR(DATE_DEBUT), MONTH(DATE_DEBUT), SUM(TEMPS_ARRET) FROM ot GROUP BY YEAR(DATE_DEBUT), MONTH(DATE_DEBUT)
    DB-->>Dashboard: Downtime analysis data
    
    Dashboard->>Dashboard: Préparer dataset Power BI
    Dashboard-->>PowerBI: 200 OK + Complete Power BI dataset
```

## Architecture des Relations

```mermaid
erDiagram
    ZONE ||--o{ ATELIER : contains
    ATELIER ||--o{ EQUIPEMENT : houses
    EQUIPEMENT ||--o{ OT : generates
    INTERVENTION ||--o{ OT : defines
    EMPLOYE ||--o{ OT : creates
    EMPLOYE ||--o{ EMPLOYE_CHARGE : assigned_to
    INTERVENTION ||--o{ EMPLOYE_CHARGE : requires
    FAMILLE ||--o{ EQUIPEMENT : categorizes
    
    ZONE {
        string CODE_ZONE PK
        string DESC_ZONE
        string RESPONSABLE
        string LOCALISATION
        int CRITICITE
    }
    
    ATELIER {
        string CODE_AT PK
        string DESC_AT
        string CODE_ZONE FK
        string RESPONSABLE
        int CAPACITE
    }
    
    EQUIPEMENT {
        string CODE_BAR PK
        string DESC_EQUI
        string CODE_A FK
        string CODE_FAM FK
        date DATE_ACQUISITION
        string ETAT_FONCTIONNEMENT
        int CRITICITE
    }
    
    OT {
        string N_OT PK
        string DESC_OT
        string CODE_EQUI FK
        string CODE_INTER FK
        string ETAT
        datetime DATE_DEBUT
        datetime DATE_DEBUT_PREV
        decimal TEMPS_ARRET
        decimal PERTE_PRO
        string CREATEUR FK
        int PRIORITE
    }
    
    INTERVENTION {
        string CODE_INTER PK
        string DESC_INTER
        string TYPE_INTER
        int DUREE_PREVUE
        decimal COUT_PREVU
        int NIVEAU_DIFFICULTE
    }
    
    EMPLOYE {
        string MATRICULE PK
        string DESC_EMP
        date DATE_EMBAUCHE
        string RESSOURCE
        boolean STATU
    }
    
    EMPLOYE_CHARGE {
        int ID PK
        string MATRICULE FK
        string CODE_INTER FK
        datetime DATE_DEBUT
        datetime DATE_FIN
        decimal HEURES_TRAVAILLEES
        decimal COUT_HORAIRE
    }
    
    FAMILLE {
        string CODE_FAM PK
        string DESC_FAM
        string CATEGORIE
        int CRITICITE
    }
```

## Flux de données principaux

1. **Authentification** : JWT avec vérification des permissions de maintenance
2. **Gestion des OT** : CRUD complet avec validation des relations
3. **Dashboard** : Agrégation de données en temps réel
4. **Import/Export** : Traitement de fichiers CSV/Excel
5. **Power BI** : Export de données structurées pour analytics
6. **Rapports** : Génération de rapports de performance et coûts

## Sécurité et Middleware

- **auth:api** : Authentification JWT obligatoire
- **maintenance.access** : Vérification des permissions de maintenance
- **Role-based access** : Contrôle d'accès basé sur les rôles
- **Data validation** : Validation stricte des données d'entrée
- **CSRF protection** : Protection contre les attaques CSRF
