<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Règlement des factures par chèque, virement ou mobile money.
 *  - lot        : identifiant commun aux lignes d'une même opération (un paiement couvre souvent plusieurs règlements)
 *  - operateur  : opérateur mobile money (orange_money | mtn_momo | moov_money | wave)
 *  - telephone  : numéro du bénéficiaire mobile money
 * Index (mode_paiement, reference_paiement) : contrôle rapide des références déjà utilisées.
 */
return new class extends Migration
{
    public function up(): void
    {
        $colonnes = [
            'lot'       => fn (Blueprint $t) => $t->string('lot', 40)->nullable()->after('numregle'),
            'operateur' => fn (Blueprint $t) => $t->string('operateur', 30)->nullable()->after('codbanq'),
            'telephone' => fn (Blueprint $t) => $t->string('telephone', 20)->nullable()->after('operateur'),
        ];

        foreach ($colonnes as $nom => $definition) {
            if (!Schema::hasColumn('paiements', $nom)) {
                Schema::table('paiements', fn (Blueprint $t) => $definition($t));
            }
        }

        foreach (['idx_pai_lot' => ['lot'], 'idx_pai_reference' => ['mode_paiement', 'reference_paiement']] as $nom => $cols) {
            $existe = DB::table('information_schema.STATISTICS')
                ->where('TABLE_SCHEMA', DB::getDatabaseName())->where('TABLE_NAME', 'paiements')->where('INDEX_NAME', $nom)->exists();
            if (!$existe) {
                Schema::table('paiements', fn (Blueprint $t) => $t->index($cols, $nom));
            }
        }
    }

    public function down(): void
    {
        foreach (['idx_pai_lot', 'idx_pai_reference'] as $nom) {
            $existe = DB::table('information_schema.STATISTICS')
                ->where('TABLE_SCHEMA', DB::getDatabaseName())->where('TABLE_NAME', 'paiements')->where('INDEX_NAME', $nom)->exists();
            if ($existe) {
                Schema::table('paiements', fn (Blueprint $t) => $t->dropIndex($nom));
            }
        }

        $existantes = array_values(array_filter(['lot', 'operateur', 'telephone'], fn ($c) => Schema::hasColumn('paiements', $c)));
        if ($existantes) {
            Schema::table('paiements', fn (Blueprint $t) => $t->dropColumn($existantes));
        }
    }
};
