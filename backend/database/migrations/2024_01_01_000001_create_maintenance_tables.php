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
        // Create zones table
        Schema::create('zone', function (Blueprint $table) {
            $table->string('CODE_ZONE', 10)->primary();
            $table->string('DESC_ZONE', 100);
            $table->string('RESPONSABLE', 100)->nullable();
            $table->string('LOCALISATION', 200)->nullable();
            $table->integer('CRITICITE')->default(1);
            $table->text('OBSERVATIONS')->nullable();
            $table->timestamps();
        });

        // Create ateliers table
        Schema::create('atelier', function (Blueprint $table) {
            $table->string('CODE_AT', 10)->primary();
            $table->string('DESC_AT', 100);
            $table->string('CODE_ZONE', 10);
            $table->string('RESPONSABLE', 100)->nullable();
            $table->integer('CAPACITE')->default(0);
            $table->text('OBSERVATIONS')->nullable();
            $table->timestamps();

            $table->foreign('CODE_ZONE')->references('CODE_ZONE')->on('zone');
        });

        // Create familles table
        Schema::create('famille', function (Blueprint $table) {
            $table->string('CODE_FAM', 10)->primary();
            $table->string('DESC_FAM', 100);
            $table->string('CATEGORIE', 50)->nullable();
            $table->integer('CRITICITE')->default(1);
            $table->text('OBSERVATIONS')->nullable();
            $table->timestamps();
        });

        // Create equipements table
        Schema::create('equipement', function (Blueprint $table) {
            $table->string('CODE_BAR', 20)->primary();
            $table->string('DESC_EQUI', 200);
            $table->string('CODE_A', 10);
            $table->string('CODE_FAM', 10);
            $table->date('DATE_ACQUISITION')->nullable();
            $table->date('DATE_MISE_SERVICE')->nullable();
            $table->decimal('PRIX_ACQUISITION', 15, 2)->default(0);
            $table->enum('ETAT_FONCTIONNEMENT', ['F', 'NF', 'M', 'H'])->default('F');
            $table->integer('CRITICITE')->default(1);
            $table->string('FABRICANT', 100)->nullable();
            $table->string('MODELE', 100)->nullable();
            $table->string('NUMERO_SERIE', 100)->nullable();
            $table->timestamps();

            $table->foreign('CODE_A')->references('CODE_AT')->on('atelier');
            $table->foreign('CODE_FAM')->references('CODE_FAM')->on('famille');
        });

        // Create interventions table
        Schema::create('intervention', function (Blueprint $table) {
            $table->string('CODE_INTER', 20)->primary();
            $table->string('DESC_INTER', 500);
            $table->enum('TYPE_INTER', ['P', 'C', 'U', 'M'])->default('C');
            $table->integer('DUREE_PREVUE')->default(0); // in minutes
            $table->decimal('COUT_PREVU', 15, 2)->default(0);
            $table->integer('NIVEAU_DIFFICULTE')->default(1);
            $table->text('PROCEDURE')->nullable();
            $table->text('PIECES_NECESSAIRES')->nullable();
            $table->text('OBSERVATIONS')->nullable();
            $table->timestamps();
        });

        // Create employes table
        Schema::create('employes', function (Blueprint $table) {
            $table->string('MATRICULE', 20)->primary();
            $table->string('MAT_RH', 20)->nullable();
            $table->string('DESC_EMP', 200);
            $table->date('DATE_EMBAUCHE')->nullable();
            $table->date('DATE_FIN')->nullable();
            $table->string('RESSOURCE', 100)->nullable();
            $table->boolean('STATU')->default(true);
            $table->timestamps();
        });

        // Create employe_charge table
        Schema::create('employe_charge', function (Blueprint $table) {
            $table->id();
            $table->string('MATRICULE', 20);
            $table->string('CODE_INTER', 20);
            $table->datetime('DATE_DEBUT')->nullable();
            $table->datetime('DATE_FIN')->nullable();
            $table->decimal('HEURES_TRAVAILLEES', 8, 2)->default(0);
            $table->decimal('COUT_HORAIRE', 8, 2)->default(0);
            $table->text('OBSERVATIONS')->nullable();
            $table->boolean('STATU')->default(true);
            $table->timestamps();

            $table->foreign('MATRICULE')->references('MATRICULE')->on('employes');
            $table->foreign('CODE_INTER')->references('CODE_INTER')->on('intervention');
        });

        // Create OT (maintenance orders) table
        Schema::create('ot', function (Blueprint $table) {
            $table->string('N_OT', 20)->primary();
            $table->enum('ETAT', ['T', 'C', 'A'])->default('A'); // T=Terminé, C=En cours, A=En attente
            $table->string('DESC_OT', 500);
            $table->string('CODE_EQUI', 20);
            $table->string('CODE_INTER', 20);
            $table->datetime('DATE_DEBUT')->nullable();
            $table->datetime('DATE_DEBUT_PREV')->nullable();
            $table->decimal('TEMPS_ARRET', 8, 2)->default(0); // in hours
            $table->decimal('PERTE_PRO', 15, 2)->default(0);
            $table->string('CREATEUR', 20);
            $table->datetime('DATE_FIN')->nullable();
            $table->integer('PRIORITE')->default(1);
            $table->datetime('DATE_RAPPORT')->nullable();
            $table->boolean('STATU')->default(false); // sync status
            $table->timestamps();

            $table->foreign('CODE_EQUI')->references('CODE_BAR')->on('equipement');
            $table->foreign('CODE_INTER')->references('CODE_INTER')->on('intervention');
            $table->foreign('CREATEUR')->references('MATRICULE')->on('employes');
        });

        // Create indexes for better performance
        Schema::table('equipement', function (Blueprint $table) {
            $table->index(['CODE_A', 'CODE_FAM']);
            $table->index('ETAT_FONCTIONNEMENT');
            $table->index('CRITICITE');
        });

        Schema::table('ot', function (Blueprint $table) {
            $table->index(['ETAT', 'DATE_DEBUT']);
            $table->index(['CODE_EQUI', 'ETAT']);
            $table->index('PRIORITE');
        });

        Schema::table('employe_charge', function (Blueprint $table) {
            $table->index(['MATRICULE', 'CODE_INTER']);
            $table->index('DATE_DEBUT');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ot');
        Schema::dropIfExists('employe_charge');
        Schema::dropIfExists('employes');
        Schema::dropIfExists('intervention');
        Schema::dropIfExists('equipement');
        Schema::dropIfExists('famille');
        Schema::dropIfExists('atelier');
        Schema::dropIfExists('zone');
    }
};
