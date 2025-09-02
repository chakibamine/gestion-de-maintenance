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
        // Drop existing foreign key constraints
        Schema::table('atelier', function (Blueprint $table) {
            $table->dropForeign(['CODE_ZONE']);
        });

        Schema::table('equipement', function (Blueprint $table) {
            $table->dropForeign(['CODE_A']);
            $table->dropForeign(['CODE_FAM']);
        });

        Schema::table('ot', function (Blueprint $table) {
            $table->dropForeign(['CODE_EQUI']);
            $table->dropForeign(['CODE_INTER']);
            $table->dropForeign(['CREATEUR']);
        });

        Schema::table('employe_charge', function (Blueprint $table) {
            $table->dropForeign(['MATRICULE']);
            $table->dropForeign(['CODE_INTER']);
        });

        // Re-add foreign key constraints with CASCADE DELETE
        Schema::table('atelier', function (Blueprint $table) {
            $table->foreign('CODE_ZONE')
                  ->references('CODE_ZONE')
                  ->on('zone')
                  ->onDelete('cascade');
        });

        Schema::table('equipement', function (Blueprint $table) {
            $table->foreign('CODE_A')
                  ->references('CODE_AT')
                  ->on('atelier')
                  ->onDelete('cascade');
            
            $table->foreign('CODE_FAM')
                  ->references('CODE_FAM')
                  ->on('famille')
                  ->onDelete('cascade');
        });

        Schema::table('ot', function (Blueprint $table) {
            $table->foreign('CODE_EQUI')
                  ->references('CODE_BAR')
                  ->on('equipement')
                  ->onDelete('cascade');
            
            $table->foreign('CODE_INTER')
                  ->references('CODE_INTER')
                  ->on('intervention')
                  ->onDelete('cascade');
            
            $table->foreign('CREATEUR')
                  ->references('MATRICULE')
                  ->on('employes')
                  ->onDelete('cascade');
        });

        Schema::table('employe_charge', function (Blueprint $table) {
            $table->foreign('MATRICULE')
                  ->references('MATRICULE')
                  ->on('employes')
                  ->onDelete('cascade');
            
            $table->foreign('CODE_INTER')
                  ->references('CODE_INTER')
                  ->on('intervention')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop cascade foreign key constraints
        Schema::table('atelier', function (Blueprint $table) {
            $table->dropForeign(['CODE_ZONE']);
        });

        Schema::table('equipement', function (Blueprint $table) {
            $table->dropForeign(['CODE_A']);
            $table->dropForeign(['CODE_FAM']);
        });

        Schema::table('ot', function (Blueprint $table) {
            $table->dropForeign(['CODE_EQUI']);
            $table->dropForeign(['CODE_INTER']);
            $table->dropForeign(['CREATEUR']);
        });

        Schema::table('employe_charge', function (Blueprint $table) {
            $table->dropForeign(['MATRICULE']);
            $table->dropForeign(['CODE_INTER']);
        });

        // Re-add original foreign key constraints without cascade
        Schema::table('atelier', function (Blueprint $table) {
            $table->foreign('CODE_ZONE')
                  ->references('CODE_ZONE')
                  ->on('zone');
        });

        Schema::table('equipement', function (Blueprint $table) {
            $table->foreign('CODE_A')
                  ->references('CODE_AT')
                  ->on('atelier');
            
            $table->foreign('CODE_FAM')
                  ->references('CODE_FAM')
                  ->on('famille');
        });

        Schema::table('ot', function (Blueprint $table) {
            $table->foreign('CODE_EQUI')
                  ->references('CODE_BAR')
                  ->on('equipement');
            
            $table->foreign('CODE_INTER')
                  ->references('CODE_INTER')
                  ->on('intervention');
            
            $table->foreign('CREATEUR')
                  ->references('MATRICULE')
                  ->on('employes');
        });

        Schema::table('employe_charge', function (Blueprint $table) {
            $table->foreign('MATRICULE')
                  ->references('MATRICULE')
                  ->on('employes');
            
            $table->foreign('CODE_INTER')
                  ->references('CODE_INTER')
                  ->on('intervention');
        });
    }
};
