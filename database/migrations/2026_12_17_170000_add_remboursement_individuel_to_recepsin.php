<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Remboursement individuel (assuré qui a payé ses soins et se fait rembourser) :
 *  - remboursement_individuel : marque le sinistre, indépendamment du code prestataire (SINDIV) ;
 *  - numfam : famille de l'assuré, un dossier par famille et par mois de consommation ;
 *  - saisi_par : agent qui a créé le dossier.
 * Les sinistres SINDIV existants sont marqués.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recepsin', function (Blueprint $table) {
            if (!Schema::hasColumn('recepsin', 'remboursement_individuel')) {
                $table->tinyInteger('remboursement_individuel')->default(0);
            }
            if (!Schema::hasColumn('recepsin', 'numfam')) {
                $table->integer('numfam')->nullable();
            }
            if (!Schema::hasColumn('recepsin', 'saisi_par')) {
                $table->string('saisi_par', 50)->nullable();
            }
        });

        $index = collect(DB::select('SHOW INDEX FROM recepsin'))->pluck('Key_name')->unique();
        Schema::table('recepsin', function (Blueprint $table) use ($index) {
            if (!$index->contains('idx_recepsin_rbi_periode')) {
                $table->index(['remboursement_individuel', 'periodconso'], 'idx_recepsin_rbi_periode');
            }
            if (!$index->contains('idx_recepsin_rbi_famille')) {
                $table->index(['numfam', 'periodconso'], 'idx_recepsin_rbi_famille');
            }
        });

        DB::table('recepsin')->where('codpresta', 'SINDIV')->where('remboursement_individuel', 0)
            ->update(['remboursement_individuel' => 1]);

        // Famille des anciens dossiers, déduite du premier bon saisi
        DB::statement("UPDATE recepsin r
            JOIN (SELECT d.numrecep, MIN(a.numfam) AS numfam
                  FROM decompt d JOIN adherent a ON a.matricule = d.matricule
                  JOIN recepsin s ON s.numrecep = d.numrecep AND s.codpresta = 'SINDIV'
                  GROUP BY d.numrecep) f ON f.numrecep = r.numrecep
            SET r.numfam = f.numfam
            WHERE r.codpresta = 'SINDIV' AND r.numfam IS NULL");
    }

    public function down(): void
    {
        Schema::table('recepsin', function (Blueprint $table) {
            $table->dropIndex('idx_recepsin_rbi_periode');
            $table->dropIndex('idx_recepsin_rbi_famille');
            $table->dropColumn(['remboursement_individuel', 'numfam', 'saisi_par']);
        });
    }
};
