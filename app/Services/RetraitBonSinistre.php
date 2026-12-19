<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Retrait d'un bon du décompte d'un sinistre pas encore validé (écran « Valider facture »).
 *
 * - Ancien circuit : la ligne decompt (et ses affections) est supprimée, les totaux du sinistre recalculés.
 * - Nouveau circuit (recepsin.id_facture) : le bon est aussi retiré de la facture du prestataire
 *   (facture_presta_bons) et les montants réclamés diminuent d'autant ; il redevient facturable.
 *   Sans cela, la validation le signalerait comme « bon facturé absent du décompte ».
 */
class RetraitBonSinistre
{
    public const PROFILS_AUTORISES = [4, 1];

    public function retirer(string $numrecep, int $id, $user_acces): object
    {
        if (!in_array((int) $user_acces, self::PROFILS_AUTORISES, true)) {
            throw new ErreurFacturation('Vous n\'avez pas le droit de retirer un bon d\'un sinistre.', 403);
        }

        $verrou = Cache::lock('retrait_bon_sinistre_'.$numrecep, 15);
        if (!$verrou->get()) {
            throw new ErreurFacturation('Une autre opération est en cours sur ce sinistre, réessayez.', 409);
        }

        try {
            return DB::transaction(function () use ($numrecep, $id) {
                $sinistre = DB::table('recepsin')->where('numrecep', $numrecep)->lockForUpdate()->first();
                if (!$sinistre) {
                    throw new ErreurFacturation('Sinistre introuvable.', 404);
                }
                if ((int) $sinistre->valide === 1) {
                    throw new ErreurFacturation('Ce sinistre est déjà validé : ses bons ne peuvent plus être retirés.', 409);
                }

                $bon = DB::table('decompt')->where('id', $id)->where('numrecep', $numrecep)->first(['id', 'numbon']);
                if (!$bon) {
                    throw new ErreurFacturation('Ce bon n\'est plus sur ce sinistre.', 404);
                }

                DB::table('decompt')->where('id', $bon->id)->delete();
                // Les affections suivent le bon, sauf si le même numéro reste ailleurs dans le décompte
                if (!DB::table('decompt')->where('numbon', $bon->numbon)->exists()) {
                    DB::table('detailpath')->where('numbon', $bon->numbon)->delete();
                }

                $retire_de_la_facture = $sinistre->id_facture !== null
                    ? $this->retirer_de_la_facture($sinistre, (string) $bon->numbon)
                    : 0;

                $t = DB::table('decompt')->where('numrecep', $numrecep)->selectRaw(
                    'COUNT(*) AS nb, COALESCE(SUM(montsoin),0) AS soins, COALESCE(SUM(montremb),0) AS remb, COALESCE(SUM(montexcl),0) AS excl'
                )->first();

                $maj = [
                    'montantsin' => (int) $t->soins,
                    'montpaye'   => (int) $t->remb,
                    'montrejet'  => (int) $t->excl,
                ];
                if ((int) ($sinistre->remboursement_individuel ?? 0) === 1) {
                    // Remboursement individuel : le dépôt suit les actes saisis
                    $maj['montdepot'] = (int) $t->soins;
                }
                DB::table('recepsin')->where('numrecep', $numrecep)->update($maj);

                return (object) [
                    'numbon'               => (string) $bon->numbon,
                    'nb_bons'              => (int) $t->nb,
                    'montant_retire'       => $retire_de_la_facture,
                    'detache_de_la_facture'=> $sinistre->id_facture !== null,
                    'montdepot'            => (int) DB::table('recepsin')->where('numrecep', $numrecep)->value('montdepot'),
                ];
            });
        } finally {
            $verrou->release();
        }
    }

    /** Nouveau circuit : retire le bon de facture_presta_bons ; renvoie le montant facturé retiré. */
    private function retirer_de_la_facture(object $sinistre, string $numbon_decompte): int
    {
        $ligne = DB::table('facture_presta_bons')->where('numrecep', $sinistre->numrecep)->get()
            ->first(fn ($b) => TraitementFacturesSinistre::numbon_decompte((string) $b->source, (string) $b->numbon) === $numbon_decompte);

        if (!$ligne) {
            return 0; // bon saisi en plus de ceux facturés : rien à détacher
        }

        $montant = (int) $ligne->montant;
        DB::table('facture_presta_bons')->where('id', $ligne->id)->delete();

        DB::table('recepsin')->where('numrecep', $sinistre->numrecep)->update([
            'montant_reclame' => DB::raw('GREATEST(COALESCE(montant_reclame, 0) - '.$montant.', 0)'),
            'montdepot'       => DB::raw('GREATEST(COALESCE(montdepot, 0) - '.$montant.', 0)'),
            'updated_at'      => now(),
        ]);
        DB::table('facture_presta')->where('id', $sinistre->id_facture)->update([
            'montant_reclame' => DB::raw('GREATEST(COALESCE(montant_reclame, 0) - '.$montant.', 0)'),
            'updated_at'      => now(),
        ]);

        // Optique : la demande redevient facturable
        if (DB::table('facture_presta')->where('id', $sinistre->id_facture)->value('type_facture') === 'optique') {
            DB::table('codevaldemande')->where('numdemande', $ligne->numbon)->where('numregle', $sinistre->numregle)
                ->update(['facture' => 0, 'numregle' => null]);
        }

        return $montant;
    }
}
