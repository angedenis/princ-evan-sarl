<?php

namespace App\Http\Controllers;

use App\Services\ErreurFacturation;
use App\Services\RetraitBonSinistre;
use Illuminate\Http\Request;

/** Retrait d'un bon du décompte d'un sinistre (écran « Valider facture »). */
class RetraitBonSinistreController extends Controller
{
    public function __invoke(Request $req, RetraitBonSinistre $service)
    {
        $numrecep = trim((string) $req->input('numrecep'));
        $id = (int) $req->input('id');
        if ($numrecep === '' || $id <= 0) {
            return response()->json(['message' => 'Bon ou sinistre manquant.'], 422);
        }

        try {
            $r = $service->retirer($numrecep, $id, session()->get('userdata')['user_acces'] ?? null);
        } catch (ErreurFacturation $e) {
            return response()->json(['message' => $e->getMessage()], $e->statut());
        }

        $message = 'Le bon '.$r->numbon.' a été retiré du sinistre.';
        if ($r->detache_de_la_facture && $r->montant_retire > 0) {
            $message .= ' Il est aussi retiré de la facture du prestataire ('.number_format($r->montant_retire, 0, ',', '.').' F.CFA) et pourra être refacturé.';
        }

        return response()->json(['message' => $message] + (array) $r);
    }
}
