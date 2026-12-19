<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Caisse sans ouverture ni fermeture :
 *  - annulation d'une opération le jour même (motif, auteur, date) ;
 *  - numenreg_origine : relie la sortie automatique d'un chèque ou d'un virement à son entrée ;
 *  - cree_par : agent qui a saisi l'opération ;
 *  - index sur numenreg des deux côtés de la jointure encaissement / ordre_recu_compta,
 *    utilisée par le journal, le solde et les états (plusieurs minutes sans index).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('encaissement', function (Blueprint $table) {
            if (!Schema::hasColumn('encaissement', 'motif_annulation')) {
                $table->string('motif_annulation', 255)->nullable();
            }
            if (!Schema::hasColumn('encaissement', 'annule_par')) {
                $table->string('annule_par', 50)->nullable();
            }
            if (!Schema::hasColumn('encaissement', 'date_annulation')) {
                $table->dateTime('date_annulation')->nullable();
            }
            if (!Schema::hasColumn('encaissement', 'numenreg_origine')) {
                $table->string('numenreg_origine', 12)->nullable();
            }
            if (!Schema::hasColumn('encaissement', 'cree_par')) {
                $table->string('cree_par', 50)->nullable();
            }
        });

        $this->index('encaissement', 'idx_encaissement_numenreg', ['numenreg']);
        $this->index('encaissement', 'idx_encaissement_codoper_date', ['codoper', 'datenregistre', 'numcli']);
        $this->index('ordre_recu_compta', 'idx_ordre_recu_numenreg', ['numenreg']);
        $this->index('recepsin', 'idx_recepsin_numcli_valide', ['numcli', 'valide', 'datevalide', 'montpaye']);
    }

    public function down(): void
    {
        foreach ([
            ['encaissement', 'idx_encaissement_numenreg'],
            ['encaissement', 'idx_encaissement_codoper_date'],
            ['ordre_recu_compta', 'idx_ordre_recu_numenreg'],
            ['recepsin', 'idx_recepsin_numcli_valide'],
        ] as [$table, $nom]) {
            if ($this->a_index($table, $nom)) {
                Schema::table($table, fn (Blueprint $t) => $t->dropIndex($nom));
            }
        }
        Schema::table('encaissement', function (Blueprint $table) {
            foreach (['motif_annulation', 'annule_par', 'date_annulation', 'numenreg_origine', 'cree_par'] as $col) {
                if (Schema::hasColumn('encaissement', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }

    private function index(string $table, string $nom, array $colonnes): void
    {
        if (!$this->a_index($table, $nom)) {
            Schema::table($table, fn (Blueprint $t) => $t->index($colonnes, $nom));
        }
    }

    private function a_index(string $table, string $nom): bool
    {
        return collect(DB::select("SHOW INDEX FROM `{$table}`"))->pluck('Key_name')->contains($nom);
    }
};
