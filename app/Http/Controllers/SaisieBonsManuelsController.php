<?php

namespace App\Http\Controllers;

use App\Services\RetraitBonSinistre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Saisie des bons manuels : liste des bons déjà saisis sur une facture (sinistre),
 * affichée en continu sous le formulaire de saisie avec le total par rapport au montant déposé.
 */
class SaisieBonsManuelsController extends Controller
{
    public function __invoke(Request $req)
    {
        $numrecep = trim((string) $req->input('numrecep'));
        $sinistre = $numrecep === '' ? null : DB::table('recepsin')->where('numrecep', $numrecep)->first();

        $bons = $sinistre
            ? DB::table('decompt')
                ->leftJoin('adherent', 'adherent.matricule', '=', 'decompt.matricule')
                ->leftJoin('garantie', 'garantie.codgaran', '=', 'decompt.codgaran')
                ->where('decompt.numrecep', $numrecep)
                ->orderByDesc('decompt.id')
                ->get(['decompt.id', 'decompt.numbon', 'decompt.matricule', 'decompt.datsoin', 'decompt.codgaran',
                       'decompt.montsoin', 'decompt.montexcl', 'decompt.montremb', 'decompt.motif',
                       'adherent.nomassure', 'garantie.libgaran'])
            : collect();

        $acces = session()->get('userdata')['user_acces'] ?? null;

        return view('ajax/_siege/service_sinistre/saisir_bon/_bons_saisis', [
            'sinistre' => $sinistre,
            'bons' => $bons,
            'peut_retirer' => $sinistre && (int) $sinistre->valide !== 1
                && in_array((int) $acces, RetraitBonSinistre::PROFILS_AUTORISES, true),
        ]);
    }
}
