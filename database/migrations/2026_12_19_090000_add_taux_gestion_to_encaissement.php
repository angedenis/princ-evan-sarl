<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Taux de gestion (%) de la société au moment du règlement de la prime : figé sur l'encaissement,
 * il ne bouge plus si client.tauxgest change. NULL (anciens encaissements) : taux actuel de la société.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('encaissement', 'taux_gestion')) {
            Schema::table('encaissement', fn (Blueprint $t) => $t->decimal('taux_gestion', 5, 2)->nullable());
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('encaissement', 'taux_gestion')) {
            Schema::table('encaissement', fn (Blueprint $t) => $t->dropColumn('taux_gestion'));
        }
    }
};
