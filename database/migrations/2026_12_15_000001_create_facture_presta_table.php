<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * En-tête d'une facture déposée par un prestataire (une ligne par facture).
 * Le détail par société est dans recepsin (recepsin.id_facture),
 * le détail par bon dans facture_presta_bons.
 *
 * Fichier recréé le 2026-12-17 d'après la table en base (la migration avait déjà été exécutée).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('facture_presta')) {
            return;
        }

        Schema::create('facture_presta', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->bigIncrements('id');
            $table->string('codpresta', 20);
            $table->string('refact', 60)->nullable();                     // n° de facture du prestataire
            $table->date('datfact')->nullable();
            $table->char('periodconso', 7);                               // AAAA-MM
            $table->string('type_facture', 40)->default('standard');
            $table->string('canal', 20)->default('saisie');               // saisie | portail
            $table->bigInteger('montant_reclame')->nullable();
            $table->string('fichier_facture', 191)->nullable();
            $table->string('statut', 30)->default('depose');              // depose | pieces_manquantes | recu | valide | paye | archive
            $table->dateTime('date_depot')->nullable();
            $table->string('recu_par', 50)->nullable();
            $table->text('observation_reception')->nullable();
            $table->timestamps();

            $table->index(['codpresta', 'periodconso'], 'idx_fp_presta_periode');
            $table->index(['codpresta', 'refact'], 'idx_fp_refact');
            $table->index('statut', 'idx_fp_statut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facture_presta');
    }
};
