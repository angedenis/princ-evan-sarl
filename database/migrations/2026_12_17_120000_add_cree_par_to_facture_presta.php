<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Utilisateur qui a enregistré la facture (prestataire sur le portail ou agent). */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('facture_presta', 'cree_par')) {
            Schema::table('facture_presta', function (Blueprint $table) {
                $table->string('cree_par', 50)->nullable()->after('date_depot');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('facture_presta', 'cree_par')) {
            Schema::table('facture_presta', fn (Blueprint $table) => $table->dropColumn('cree_par'));
        }
    }
};
