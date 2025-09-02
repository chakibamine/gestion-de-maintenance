<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // OT (Maintenance Orders) table for Power BI
        Schema::create('ot_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('N_OT', 50)->unique();
            $table->string('ETAT', 10);
            $table->text('DESC_OT');
            $table->string('CODE_EQUI', 50);
            $table->string('CODE_INTER', 50);
            $table->datetime('DATE_DEBUT');
            $table->datetime('DATE_DEBUT_PREV')->nullable();
            $table->decimal('TEMPS_ARRET', 10, 2)->nullable();
            $table->decimal('PERTE_PRO', 10, 2)->nullable();
            $table->string('CREATEUR', 50);
            $table->datetime('DATE_FIN')->nullable();
            $table->integer('PRIORITE')->nullable();
            $table->datetime('DATE_RAPPORT')->nullable();
            $table->string('DESC_EQUI')->nullable();
            $table->string('CODE_ZONE', 50)->nullable();
            $table->string('DESC_ZONE')->nullable();
            $table->string('CODE_AT', 50)->nullable();
            $table->string('DESC_AT')->nullable();
            $table->string('DESC_EMP')->nullable();
            $table->string('DESC_INTER')->nullable();
            $table->string('CODE_TYPE', 50)->nullable();
            $table->string('CODE_CLASSE', 50)->nullable();
            $table->timestamp('exported_at');
            $table->timestamps();
            
            $table->index(['ETAT', 'DATE_DEBUT']);
            $table->index(['CODE_ZONE', 'CODE_AT']);
        });

        // Equipment table for Power BI
        Schema::create('equipment_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('CODE_BAR', 50)->unique();
            $table->string('CODE_EQUI', 50);
            $table->text('DESC_EQUI');
            $table->string('ETAT', 10);
            $table->integer('NIVEAU');
            $table->string('CODE_FAM', 50)->nullable();
            $table->string('CODE_A', 50)->nullable();
            $table->datetime('DATE_DERN_MARJ')->nullable();
            $table->string('REPERE')->nullable();
            $table->string('TY_EQUI')->nullable();
            $table->string('DESC_FAM')->nullable();
            $table->string('DESC_AT')->nullable();
            $table->string('CODE_ZONE', 50)->nullable();
            $table->string('DESC_ZONE')->nullable();
            $table->timestamp('exported_at');
            $table->timestamps();
            
            $table->index(['ETAT', 'NIVEAU']);
            $table->index(['CODE_ZONE', 'CODE_A']);
        });

        // Zone table for Power BI
        Schema::create('zone_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('CODE_ZONE', 50)->unique();
            $table->string('DESC_ZONE');
            $table->string('CODE_ENTITE', 50)->nullable();
            $table->string('ENTITE_NOM')->nullable();
            $table->integer('EQUIPMENT_COUNT')->default(0);
            $table->integer('FUNCTIONAL_EQUIPMENT')->default(0);
            $table->integer('NON_FUNCTIONAL_EQUIPMENT')->default(0);
            $table->timestamp('exported_at');
            $table->timestamps();
        });

        // Maintenance Metrics table for Power BI
        Schema::create('maintenance_metrics_powerbi', function (Blueprint $table) {
            $table->id();
            $table->integer('TOTAL_OT')->default(0);
            $table->integer('COMPLETED_OT')->default(0);
            $table->integer('PENDING_OT')->default(0);
            $table->integer('IN_PROGRESS_OT')->default(0);
            $table->integer('OVERDUE_OT')->default(0);
            $table->decimal('AVG_DOWNTIME', 10, 2)->nullable();
            $table->decimal('TOTAL_DOWNTIME', 10, 2)->nullable();
            $table->decimal('TOTAL_PRODUCTION_LOSS', 10, 2)->nullable();
            $table->decimal('AVG_PRODUCTION_LOSS', 10, 2)->nullable();
            $table->timestamp('exported_at');
            $table->timestamps();
        });

        // Downtime Analysis table for Power BI
        Schema::create('downtime_analysis_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('MONTH_YEAR', 7);
            $table->integer('MAINTENANCE_COUNT')->default(0);
            $table->decimal('TOTAL_DOWNTIME', 10, 2)->nullable();
            $table->decimal('AVG_DOWNTIME', 10, 2)->nullable();
            $table->decimal('TOTAL_PRODUCTION_LOSS', 10, 2)->nullable();
            $table->timestamp('exported_at');
            $table->timestamps();
            
            $table->index('MONTH_YEAR');
        });

        // Zone Performance table for Power BI
        Schema::create('zone_performance_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('CODE_ZONE', 50);
            $table->string('DESC_ZONE');
            $table->integer('TOTAL_MAINTENANCE')->default(0);
            $table->integer('COMPLETED_MAINTENANCE')->default(0);
            $table->decimal('TOTAL_DOWNTIME', 10, 2)->nullable();
            $table->decimal('AVG_DOWNTIME', 10, 2)->nullable();
            $table->decimal('TOTAL_PRODUCTION_LOSS', 10, 2)->nullable();
            $table->integer('TOTAL_EQUIPMENT')->default(0);
            $table->integer('FUNCTIONAL_EQUIPMENT')->default(0);
            $table->timestamp('exported_at');
            $table->timestamps();
            
            $table->index('CODE_ZONE');
        });

        // Equipment Performance table for Power BI
        Schema::create('equipment_performance_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('CODE_BAR', 50);
            $table->string('CODE_EQUI', 50);
            $table->text('DESC_EQUI');
            $table->string('ETAT', 10);
            $table->string('DESC_FAM')->nullable();
            $table->string('DESC_ZONE')->nullable();
            $table->integer('MAINTENANCE_COUNT')->default(0);
            $table->decimal('TOTAL_DOWNTIME', 10, 2)->nullable();
            $table->decimal('AVG_DOWNTIME', 10, 2)->nullable();
            $table->decimal('TOTAL_PRODUCTION_LOSS', 10, 2)->nullable();
            $table->datetime('LAST_MAINTENANCE_DATE')->nullable();
            $table->timestamp('exported_at');
            $table->timestamps();
            
            $table->index(['CODE_BAR', 'ETAT']);
        });

        // Employee Productivity table for Power BI
        Schema::create('employee_productivity_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('MATRICULE', 50);
            $table->string('DESC_EMP');
            $table->string('RESSOURCE', 50);
            $table->string('DESC_ZONE')->nullable();
            $table->integer('INTERVENTION_COUNT')->default(0);
            $table->decimal('TOTAL_HOURS', 10, 2)->nullable();
            $table->decimal('AVG_HOURS_PER_INTERVENTION', 10, 2)->nullable();
            $table->decimal('TOTAL_COST', 10, 2)->nullable();
            $table->integer('UNIQUE_MAINTENANCE_ORDERS')->default(0);
            $table->timestamp('exported_at');
            $table->timestamps();
            
            $table->index(['MATRICULE', 'RESSOURCE']);
        });

        // Cost Analysis table for Power BI
        Schema::create('cost_analysis_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('CODE_ZONE', 50);
            $table->string('DESC_ZONE');
            $table->integer('MAINTENANCE_COUNT')->default(0);
            $table->decimal('TOTAL_DOWNTIME_COST', 10, 2)->nullable();
            $table->decimal('TOTAL_PRODUCTION_LOSS', 10, 2)->nullable();
            $table->decimal('TOTAL_LABOR_COST', 10, 2)->nullable();
            $table->decimal('AVG_DOWNTIME_PER_MAINTENANCE', 10, 2)->nullable();
            $table->timestamp('exported_at');
            $table->timestamps();
            
            $table->index('CODE_ZONE');
        });

        // Preventive Maintenance table for Power BI
        Schema::create('preventive_maintenance_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('N_OT', 50);
            $table->text('DESC_OT');
            $table->datetime('DATE_DEBUT_PREV');
            $table->integer('PRIORITE')->nullable();
            $table->string('CODE_EQUI', 50)->nullable();
            $table->string('DESC_EQUI')->nullable();
            $table->string('DESC_ZONE')->nullable();
            $table->string('STATUS', 50);
            $table->timestamp('exported_at');
            $table->timestamps();
            
            $table->index(['DATE_DEBUT_PREV', 'STATUS']);
        });

        // Critical Alerts table for Power BI
        Schema::create('critical_alerts_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('type', 50);
            $table->text('message');
            $table->string('priority', 50);
            $table->integer('count')->default(0);
            $table->timestamp('exported_at');
            $table->timestamps();
        });

        // Intervention table for Power BI
        Schema::create('intervention_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('CODE_INTER', 50)->unique();
            $table->text('DESC_INTER');
            $table->string('CODE_TYPE', 50)->nullable();
            $table->string('CODE_CLASSE', 50)->nullable();
            $table->string('GAMME')->nullable();
            $table->string('LIEN_VERS_DEVI')->nullable();
            $table->string('DESC_TYPE')->nullable();
            $table->string('DESC_CLASSE')->nullable();
            $table->timestamp('exported_at');
            $table->timestamps();
            
            $table->index(['CODE_TYPE', 'CODE_CLASSE']);
        });

        // Employee table for Power BI
        Schema::create('employee_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('MATRICULE', 50)->unique();
            $table->string('MATR_RH', 50)->nullable();
            $table->text('DESC_EMP');
            $table->string('RESSOURCE', 50);
            $table->datetime('DATE_ENT')->nullable();
            $table->datetime('DATE_FIN_CONTRAT')->nullable();
            $table->string('RESSOURCE_TEXT', 50);
            $table->timestamp('exported_at');
            $table->timestamps();
            
            $table->index(['RESSOURCE', 'DATE_ENT']);
        });

        // Employee Charge table for Power BI
        Schema::create('employee_charge_powerbi', function (Blueprint $table) {
            $table->id();
            $table->string('ID_EMPC', 50)->unique();
            $table->string('MATRICULE_EMP', 50);
            $table->datetime('DATE_E');
            $table->string('USINE')->nullable();
            $table->string('N_OT', 50)->nullable();
            $table->decimal('TS', 10, 2)->nullable();
            $table->decimal('COUT_INTER', 10, 2)->nullable();
            $table->decimal('TS_COU_INTER', 10, 2)->nullable();
            $table->string('DESC_EMP')->nullable();
            $table->string('CODE_EQUI', 50)->nullable();
            $table->string('DESC_EQUI')->nullable();
            $table->string('DESC_INTER')->nullable();
            $table->string('CODE_TYPE', 50)->nullable();
            $table->string('CODE_CLASSE', 50)->nullable();
            $table->string('OT_ETAT', 10)->nullable();
            $table->string('CODE_ZONE', 50)->nullable();
            $table->string('DESC_ZONE')->nullable();
            $table->timestamp('exported_at');
            $table->timestamps();
            
            $table->index(['MATRICULE_EMP', 'DATE_E']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ot_powerbi');
        Schema::dropIfExists('equipment_powerbi');
        Schema::dropIfExists('zone_powerbi');
        Schema::dropIfExists('maintenance_metrics_powerbi');
        Schema::dropIfExists('downtime_analysis_powerbi');
        Schema::dropIfExists('zone_performance_powerbi');
        Schema::dropIfExists('equipment_performance_powerbi');
        Schema::dropIfExists('employee_productivity_powerbi');
        Schema::dropIfExists('cost_analysis_powerbi');
        Schema::dropIfExists('preventive_maintenance_powerbi');
        Schema::dropIfExists('critical_alerts_powerbi');
        Schema::dropIfExists('intervention_powerbi');
        Schema::dropIfExists('employee_powerbi');
        Schema::dropIfExists('employee_charge_powerbi');
    }
};
