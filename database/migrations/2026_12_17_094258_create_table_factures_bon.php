<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Bons inclus dans chaque facture de prestataire.
 *
 * - Un bon ne peut appartenir qu'à une seule facture : index unique (source, numbon).
 *   C'est la base elle-même qui empêche de facturer deux fois le même bon.
 * - Les listes de bons à facturer excluent les bons présents ici.
 * - source = table d'origine du bon : bon | prischar | bondanalyse | medicservis
 * - numrecep = ligne recepsin (société) à laquelle le bon est rattaché :
 *   la saisie à la réception peut repartir de cette liste exacte.
 *
 * Migration sans risque si la table existe déjà : elle ajoute seulement ce qui manque.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('facture_presta_bons')) {
            Schema::create('facture_presta_bons', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';

                $table->bigIncrements('id');
                $table->unsignedBigInteger('id_facture');
                $table->string('source', 20);
                $table->string('numbon', 30);
                $table->string('numrecep', 20)->nullable();
                $table->integer('numcli')->nullable();
                $table->string('matricule', 30)->nullable();
                $table->date('date_bon')->nullable();
                $table->bigInteger('montant');
                $table->timestamp('created_at')->useCurrent();

                $table->unique(['source', 'numbon'], 'uq_fpb_bon');
                $table->index('id_facture', 'idx_fpb_facture');
                $table->index('numrecep', 'idx_fpb_numrecep');
                $table->foreign('id_facture', 'fk_fpb_facture')
                      ->references('id')->on('facture_presta')
                      ->cascadeOnDelete();
            });

            return;
        }

        // ---- La table existe déjà : on la complète ----
        $moteur = DB::table('information_schema.TABLES')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'facture_presta_bons')
            ->value('ENGINE');

        if ($moteur !== null && strtoupper($moteur) !== 'INNODB') {
            DB::statement('ALTER TABLE `facture_presta_bons` ENGINE=InnoDB');
        }

        foreach ([
            'uq_fpb_bon'       => fn (Blueprint $t) => $t->unique(['source', 'numbon'], 'uq_fpb_bon'),
            'idx_fpb_facture'  => fn (Blueprint $t) => $t->index('id_facture', 'idx_fpb_facture'),
            'idx_fpb_numrecep' => fn (Blueprint $t) => $t->index('numrecep', 'idx_fpb_numrecep'),
        ] as $nom => $definition) {
            if (!$this->index_existe('facture_presta_bons', $nom)) {
                Schema::table('facture_presta_bons', fn (Blueprint $t) => $definition($t));
            }
        }

        // Clé étrangère vers facture_presta (sous n'importe quel nom)
        $cle_existe = DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'facture_presta_bons')
            ->where('COLUMN_NAME', 'id_facture')
            ->where('REFERENCED_TABLE_NAME', 'facture_presta')
            ->exists();

        if (!$cle_existe) {
            Schema::table('facture_presta_bons', function (Blueprint $t) {
                $t->foreign('id_facture', 'fk_fpb_facture')->references('id')->on('facture_presta')->cascadeOnDelete();
            });
        }
    }

    /** ATTENTION : supprime la liste des bons facturés (les bons redeviennent facturables). */
    public function down(): void
    {
        Schema::dropIfExists('facture_presta_bons');
    }

    private function index_existe(string $table, string $nom): bool
    {
        return DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('INDEX_NAME', $nom)
            ->exists();
    }
};