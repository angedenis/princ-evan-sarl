<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Chaque chèque, virement ou transfert mobile money émis pour un règlement,
 * rééditions comprises : un chèque réédité ne remplace plus l'ancien numéro,
 * il crée une nouvelle ligne qui pointe vers celle qu'elle remplace.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('numregle', 20);
            $table->string('mode_paiement', 20);                      // cheque | virement | mobile_money
            $table->string('reference_paiement', 50)->nullable();     // n° de chèque, de virement, ID de transaction
            $table->integer('codbanq')->nullable();
            $table->bigInteger('montant');
            $table->date('date_emission')->nullable();
            $table->date('date_remise')->nullable();
            $table->string('nom_retrait', 100)->nullable();           // personne qui a retiré le chèque
            $table->string('piece_retrait', 40)->nullable();          // n° de sa pièce d'identité (accès restreint)
            $table->string('statut', 20)->default('emis');            // emis | remis | annule | reedite
            $table->unsignedBigInteger('remplace_id')->nullable();    // paiement annulé que celui-ci remplace
            $table->string('cree_par', 50)->nullable();
            $table->timestamps();

            $table->index('numregle', 'idx_pai_numregle');
            $table->foreign('remplace_id')->references('id')->on('paiements')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
