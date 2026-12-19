<?php

namespace App\Http\Controllers;

use App\Services\BordereauPaie;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/**
 * Bordereau de paie : recherche des règlements payés par période de consommation
 * (tous les prestataires ou une sélection), puis impression du récapitulatif ou du détail.
 */
class BordereauPaieController extends Controller
{
    /** Aperçu affiché sous le formulaire de la page. */
    public function rechercher(Request $req)
    {
        $filtres = $this->filtres($req);
        if (is_string($filtres)) {
            return response()->json(['message' => $filtres], 422);
        }

        $service = new BordereauPaie();
        $reglements = $service->reglements(...array_values($filtres));

        return view('ajax/_siege/service_sinistre/edition_bordereau_paie/resultat_bordereau_paie', [
            'reglements'   => $reglements,
            'recap'        => $service->recapitulatif($reglements),
            'periode'      => $service->libelle_periode($filtres['annee'], $filtres['mois']),
            'filtres'      => $filtres,
            'requete'      => http_build_query($this->parametres($filtres)),
        ]);
    }

    /** PDF : ?format=recap (un total par prestataire) ou ?format=detail (un règlement par ligne). */
    public function imprimer(Request $req)
    {
        $userdata = session()->get('userdata');
        if (!is_array($userdata) || (string) ($userdata['user_codpresta'] ?? '') !== '1') {
            abort(403, 'Bordereau de paie réservé aux agents du siège.');
        }

        $filtres = $this->filtres($req);
        if (is_string($filtres)) {
            abort(422, $filtres);
        }

        $service = new BordereauPaie();
        $reglements = $service->reglements(...array_values($filtres));
        $titre = $this->titre($service, $filtres);

        @ini_set('memory_limit', '1024M');
        if ($req->input('format') === 'detail') {
            $pdf = Pdf::loadView('ajax/_siege/service_sinistre/edition_bordereau_paie/etat_details_bordereau_paie', [
                'donnees_details_bordereau_paie_login' => $reglements,
                'titre_document' => $titre,
            ]);
            return $pdf->stream('Detail bordereau de paie '.$service->libelle_periode($filtres['annee'], $filtres['mois']).'.pdf');
        }

        $pdf = Pdf::loadView('ajax/_siege/service_sinistre/edition_bordereau_paie/etat_bordereau_paie', [
            'donnees_bordereau_paie_login' => $service->recapitulatif($reglements),
            'titre_document' => $titre,
        ]);
        return $pdf->stream('Bordereau de paie '.$service->libelle_periode($filtres['annee'], $filtres['mois']).'.pdf');
    }

    /**
     * Filtres validés, dans l'ordre des paramètres de BordereauPaie::reglements(), ou un message d'erreur.
     * @return array{annee:string,mois:?string,prestataires:string[],statut:string,type:string}|string
     */
    private function filtres(Request $req): array|string
    {
        $annee = (string) $req->input('annee');
        if (!preg_match('/^(19|20)\d{2}$/', $annee)) {
            return 'Choisissez l\'année de consommation.';
        }

        $mois = (string) $req->input('mois');
        $mois = preg_match('/^(0[1-9]|1[0-2])$/', $mois) ? $mois : null;

        $prestataires = array_values(array_unique(array_filter(
            array_map(fn ($c) => trim((string) $c), (array) $req->input('prestataires', [])),
            fn ($c) => $c !== '' && preg_match('/^[A-Za-z0-9]{1,10}$/', $c)
        )));

        $type = (string) $req->input('type', 'tous');

        return [
            'annee'        => $annee,
            'mois'         => $mois,
            'prestataires' => $prestataires,
            'statut'       => 'payes', // le bordereau de paie ne reprend que les règlements payés
            'type'         => isset(BordereauPaie::TYPES[$type]) ? $type : 'tous',
        ];
    }

    private function parametres(array $filtres): array
    {
        return array_filter($filtres, fn ($v) => $v !== null && $v !== []);
    }

    private function titre(BordereauPaie $service, array $filtres): string
    {
        $morceaux = ['CONSOMMATION '.$service->libelle_periode($filtres['annee'], $filtres['mois'])];
        if ($filtres['type'] !== 'tous') {
            $morceaux[] = mb_strtoupper(BordereauPaie::TYPES[$filtres['type']]);
        }
        $morceaux[] = 'RÈGLEMENTS PAYÉS';
        $nb = count($filtres['prestataires']);
        $morceaux[] = $nb === 0 ? 'TOUS LES PRESTATAIRES' : $nb.' PRESTATAIRE(S) CHOISI(S)';

        return implode(' · ', $morceaux);
    }
}
