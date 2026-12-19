<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * tarifpresta_am (ancien tarif, 15 millions de lignes) n'avait aucun index :
 * toute recherche par prestataire et garantie la parcourait entièrement.
 * (La table n'est plus utilisée par la recherche du montant conventionnel et doit disparaître à terme.)
 */
return new class extends Migration
{
    private const NOM = 'idx_tarifpresta_am_presta_garan';

    public function up(): void
    {
        if (!$this->existe()) {
            Schema::table('tarifpresta_am', fn (Blueprint $t) => $t->index(['codpresta', 'codgaran', 'codprod'], self::NOM));
        }
    }

    public function down(): void
    {
        if ($this->existe()) {
            Schema::table('tarifpresta_am', fn (Blueprint $t) => $t->dropIndex(self::NOM));
        }
    }

    private function existe(): bool
    {
        return collect(DB::select('SHOW INDEX FROM tarifpresta_am'))->pluck('Key_name')->contains(self::NOM);
    }
};
