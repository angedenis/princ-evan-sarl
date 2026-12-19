<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Colonnes et index ajoutés aux tables reprises de l'existant : recepsin, decompt, reglement.
 * Ces tables doivent exister avant cette migration (structure importée de l'existant).
 * Chaque colonne n'est ajoutée que si elle n'existe pas déjà ; chaque index n'est créé que si
 * aucun index existant ne couvre déjà les mêmes colonnes. La migration peut donc être relancée.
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

        $this->indexer('recepsin', [
            ['uq_recepsin_numrecep',        ['numrecep'],                true],
            ['idx_recepsin_numregle',       ['numregle'],                false],
            ['idx_recepsin_presta_periode', ['codpresta', 'periodconso'], false],
            ['idx_recepsin_facture',        ['id_facture'],              false],
            ['idx_recepsin_statut',         ['statut'],                  false],
            ['idx_recepsin_codmed',         ['codmed'],                  false],
            ['idx_recepsin_refact',         ['refact'],                  false],
        ]);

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

        $this->indexer('decompt', [
            ['uq_decompt_recep_bon',    ['numrecep', 'numbon'],  true],   // inutile si numbon est déjà unique seul
            ['idx_decompt_assure_date', ['matricule', 'datsoin'], false], // détection des doublons
        ]);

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

        $this->indexer('reglement', [
            ['uq_reglement_numregle', ['numregle'], true],
        ]);
    }

    public function down(): void
    {
        $this->supprimer_index('reglement', ['uq_reglement_numregle']);
        $this->retirer('reglement', ['type_beneficiaire', 'id_beneficiaire', 'mode_paiement', 'statut', 'cree_par', 'valide_par', 'date_validation']);

        $this->supprimer_index('decompt', ['uq_decompt_recep_bon', 'idx_decompt_assure_date']);
        $this->retirer('decompt', ['type_bon', 'montant_reclame', 'montant_ticket', 'montant_rejete', 'decision', 'commentaire', 'liquide_par', 'date_liquidation', 'updated_at']);

        $this->supprimer_index('recepsin', ['uq_recepsin_numrecep', 'idx_recepsin_numregle', 'idx_recepsin_presta_periode', 'idx_recepsin_facture', 'idx_recepsin_statut', 'idx_recepsin_codmed', 'idx_recepsin_refact']);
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

    /**
     * Crée chaque index [nom, colonnes, unique] sauf s'il est déjà couvert :
     *  - index simple : un index existant commence déjà par ces colonnes ;
     *  - index unique : un index unique existant porte sur un sous-ensemble de ces colonnes
     *    (ex. numbon déjà unique seul rend (numrecep, numbon) unique de fait).
     */
    private function indexer(string $table, array $index): void
    {
        $existants = $this->index_de($table);

        foreach ($index as [$nom, $colonnes, $unique]) {
            if (isset($existants[$nom]) || $this->deja_couvert($existants, $colonnes, $unique)) {
                continue;
            }

            Schema::table($table, fn (Blueprint $t) => $unique ? $t->unique($colonnes, $nom) : $t->index($colonnes, $nom));
            $existants[$nom] = ['colonnes' => $colonnes, 'unique' => $unique];
        }
    }

    private function deja_couvert(array $existants, array $colonnes, bool $unique): bool
    {
        foreach ($existants as $existant) {
            if ($unique) {
                if ($existant['unique'] && !array_diff($existant['colonnes'], $colonnes)) {
                    return true;
                }
            } elseif (array_slice($existant['colonnes'], 0, count($colonnes)) === $colonnes) {
                return true;
            }
        }

        return false;
    }

    /** @return array<string, array{colonnes: string[], unique: bool}> */
    private function index_de(string $table): array
    {
        $lignes = DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->orderBy('INDEX_NAME')->orderBy('SEQ_IN_INDEX')
            ->get(['INDEX_NAME', 'COLUMN_NAME', 'NON_UNIQUE']);

        $index = [];
        foreach ($lignes as $ligne) {
            $index[$ligne->INDEX_NAME]['colonnes'][] = $ligne->COLUMN_NAME;
            $index[$ligne->INDEX_NAME]['unique'] = (int) $ligne->NON_UNIQUE === 0;
        }

        return $index;
    }

    /** Supprime les index nommés qui existent (ceux sautés à la création n'existent pas). */
    private function supprimer_index(string $table, array $noms): void
    {
        $existants = $this->index_de($table);

        foreach ($noms as $nom) {
            if (isset($existants[$nom])) {
                Schema::table($table, fn (Blueprint $t) => $t->dropIndex($nom));
            }
        }
    }
};
