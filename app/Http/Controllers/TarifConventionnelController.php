<?php

namespace App\Http\Controllers;

use App\Services\TarifConventionnel;
use Illuminate\Http\Request;

/** Montant conventionnel d'une garantie (modification d'un bon à la validation des factures). */
class TarifConventionnelController extends Controller
{
    public function __invoke(Request $req)
    {
        $tarif = TarifConventionnel::pour(
            (string) $req->input('codpresta'),
            (string) $req->input('codgaran'),
            (string) $req->input('matricule')
        );

        return response()->json(['tarif' => $tarif]);
    }
}
