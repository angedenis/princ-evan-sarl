<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Colonnes et index ajoutés aux tables reprises de l'existant : recepsin, decompt, reglement.
 * Ces tables doivent exister avant cette migration (structure importée de l'existant).
 * Chaque colonne n'est ajoutée que si elle n'existe pas déjà.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---------------------------------------------------------------
        // recepsin : une ligne par société dans une facture
        // ---------------------------------------------------------------
        $this->ajouter('recepsin', [
            'id_facture'        => fn (Blueprint $t) => $t->unsignedBigInteger('id_facture')->nullable(),
            'montant_reclame'   => fn (Blueprint $t) => $t->bigInteger('montant_reclame')->nullable(),   // ne change plus après le dépôt
            'montant_soins'     => fn (Blueprint $t) => $t->bigInteger('montant_soins')->nullable(),
            'montant_liquide'   => fn (Blueprint $t) => $t->bigInteger('montant_liquide')->nullable(),   // part prise en charge retenue
            'montant_ticket'    => fn (Blueprint $t) => $t->bigInteger('montant_ticket')->nullable(),    // part assuré
            'montant_rejete'    => fn (Blueprint $t) => $t->bigInteger('montant_rejete')->nullable(),    // réclamé - liquidé
            'montant_paye_reel' => fn (Blueprint $t) => $t->bigInteger('montant_paye_reel')->nullable(), // effectivement versé
            'type_facture'      => fn (Blueprint $t) => $t->string('type_facture', 40)->nullable(),
            'canal'             => fn (Blueprint $t) => $t->string('canal', 20)->nullable(),
            'statut'            => fn (Blueprint $t) => $t->string('statut', 30)->nullable(),            // depose | pieces_manquantes | recu | valide | paye | archive
            'liquide_par'       => fn (Blueprint $t) => $t->string('liquide_par', 50)->nullable(),
            'date_liquidation'  => fn (Blueprint $t) => $t->dateTime('date_liquidation')->nullable(),
            'created_at'        => fn (Blueprint $t) => $t->timestamp('created_at')->nullable(),
            'updated_at'        => fn (Blueprint $t) => $t->timestamp('updated_at')->nullable(),
        ]);

        Schema::table('recepsin', function (Blueprint $table) {
            $table->unique('numrecep', 'uq_recepsin_numrecep');
            $table->index('numregle', 'idx_recepsin_numregle');
            $table->index(['codpresta', 'periodconso'], 'idx_recepsin_presta_periode');
            $table->index('id_facture', 'idx_recepsin_facture');
            $table->index('statut', 'idx_recepsin_statut');
            $table->index('codmed', 'idx_recepsin_codmed');
            $table->index('refact', 'idx_recepsin_refact');
        });

        // ---------------------------------------------------------------
        // decompt : une ligne par bon liquidé
        // ---------------------------------------------------------------
        $this->ajouter('decompt', [
            'type_bon'         => fn (Blueprint $t) => $t->string('type_bon', 30)->nullable(),
            'montant_reclame'  => fn (Blueprint $t) => $t->bigInteger('montant_reclame')->nullable(),   // ce que le prestataire réclamait pour ce bon
            'montant_ticket'   => fn (Blueprint $t) => $t->bigInteger('montant_ticket')->nullable(),
            'montant_rejete'   => fn (Blueprint $t) => $t->bigInteger('montant_rejete')->nullable(),
            'decision'         => fn (Blueprint $t) => $t->string('decision', 20)->nullable(),          // acceptee | partielle | rejetee
            'commentaire'      => fn (Blueprint $t) => $t->text('commentaire')->nullable(),
            'liquide_par'      => fn (Blueprint $t) => $t->string('liquide_par', 50)->nullable(),
            'date_liquidation' => fn (Blueprint $t) => $t->dateTime('date_liquidation')->nullable(),
            'updated_at'       => fn (Blueprint $t) => $t->timestamp('updated_at')->nullable(),
        ]);

        Schema::table('decompt', function (Blueprint $table) {
            $table->unique(['numrecep', 'numbon'], 'uq_decompt_recep_bon');
            $table->index(['matricule', 'datsoin'], 'idx_decompt_assure_date'); // détection des doublons
        });

        // ---------------------------------------------------------------
        // reglement : un paiement à un bénéficiaire
        // (le détail des chèques et virements émis est dans la table paiements)
        // ---------------------------------------------------------------
        $this->ajouter('reglement', [
            'type_beneficiaire' => fn (Blueprint $t) => $t->string('type_beneficiaire', 20)->nullable(), // prestataire | assure
            'id_beneficiaire'   => fn (Blueprint $t) => $t->string('id_beneficiaire', 30)->nullable(),   // codpresta ou matricule
            'mode_paiement'     => fn (Blueprint $t) => $t->string('mode_paiement', 20)->nullable(),     // cheque | virement | mobile_money
            'statut'            => fn (Blueprint $t) => $t->string('statut', 30)->nullable(),            // a_payer | paye | remis
            'cree_par'          => fn (Blueprint $t) => $t->string('cree_par', 50)->nullable(),
            'valide_par'        => fn (Blueprint $t) => $t->string('valide_par', 50)->nullable(),
            'date_validation'   => fn (Blueprint $t) => $t->dateTime('date_validation')->nullable(),
        ]);

        Schema::table('reglement', function (Blueprint $table) {
            $table->unique('numregle', 'uq_reglement_numregle');
        });
    }

    public function down(): void
    {
        Schema::table('reglement', function (Blueprint $table) {
            $table->dropUnique('uq_reglement_numregle');
        });
        $this->retirer('reglement', ['type_beneficiaire', 'id_beneficiaire', 'mode_paiement', 'statut', 'cree_par', 'valide_par', 'date_validation']);

        Schema::table('decompt', function (Blueprint $table) {
            $table->dropUnique('uq_decompt_recep_bon');
            $table->dropIndex('idx_decompt_assure_date');
        });
        $this->retirer('decompt', ['type_bon', 'montant_reclame', 'montant_ticket', 'montant_rejete', 'decision', 'commentaire', 'liquide_par', 'date_liquidation', 'updated_at']);

        Schema::table('recepsin', function (Blueprint $table) {
            $table->dropUnique('uq_recepsin_numrecep');
            $table->dropIndex('idx_recepsin_numregle');
            $table->dropIndex('idx_recepsin_presta_periode');
            $table->dropIndex('idx_recepsin_facture');
            $table->dropIndex('idx_recepsin_statut');
            $table->dropIndex('idx_recepsin_codmed');
            $table->dropIndex('idx_recepsin_refact');
        });
        $this->retirer('recepsin', ['id_facture', 'montant_reclame', 'montant_soins', 'montant_liquide', 'montant_ticket', 'montant_rejete', 'montant_paye_reel', 'type_facture', 'canal', 'statut', 'liquide_par', 'date_liquidation', 'created_at', 'updated_at']);
    }

    /** Ajoute chaque colonne seulement si elle n'existe pas encore */
    private function ajouter(string $table, array $colonnes): void
    {
        foreach ($colonnes as $nom => $definition) {
            if (!Schema::hasColumn($table, $nom)) {
                Schema::table($table, fn (Blueprint $t) => $definition($t));
            }
        }
    }

    private function retirer(string $table, array $colonnes): void
    {
        $existantes = array_values(array_filter($colonnes, fn ($c) => Schema::hasColumn($table, $c)));
        if ($existantes) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn($existantes));
        }
    }
};
