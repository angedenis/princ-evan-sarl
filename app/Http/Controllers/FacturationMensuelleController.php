<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FacturationMensuelleController extends Controller
{
    // ... autres méthodes ...

    /**
     * Affiche les numdemande dont facture=1 dans codevaldemande
     */
    public function opFacture1(Request $request)
    {
        // Récupérer le centre et le codpresta de l'utilisateur connecté (exemple avec Auth)
        $centre = auth()->user()->centre ?? null;
        $codpresta = dd(auth()->user()->codpresta ?? null);


        // Récupérer mois et année depuis la requête (GET)
        $mois = $request->input('mois');
        $annee = $request->input('annee');

        $query = DB::table('codevaldemande')
            ->join('prischar', 'codevaldemande.numdemande', '=', 'prischar.numdemande')
            ->where('codevaldemande.facture', 1);

        if ($centre) {
            $query->where('codevaldemande.centre', $centre);
        }
        if ($codpresta) {
            $query->where('prischar.codpresta', $codpresta);
        }
        if ($mois && $annee) {
            $query->whereMonth('prischar.datepch', $mois)
                  ->whereYear('prischar.datepch', $annee);
        }

        $ops = $query->orderByDesc('codevaldemande.numdemande')
            ->select('codevaldemande.*', 'prischar.datepch')
            ->get();
        return view('ajax.facturation_mensuelle.liste_op_facture1', compact('ops', 'mois', 'annee'));
    }
}
