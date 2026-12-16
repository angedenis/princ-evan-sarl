<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class FamilleAdherentsController extends Controller
{
    public function listeAdherents($numcli)
    {
        $numcli = trim((string) $numcli);

        $adherentsAll = DB::table('adherent')
            ->leftJoin('filiation', 'adherent.codefiliation', '=', 'filiation.codefiliation')
            ->leftJoin('police', 'adherent.polrempl', '=', 'police.polrempl')
            ->select('adherent.matricule', 'adherent.numfam', 'adherent.nomassure', 'adherent.datenais', 'adherent.datret', 'adherent.codefiliation', 'adherent.codprod', 'filiation.libfiliation as filiation_libelle', 'adherent.codefiliation')
            ->where(function ($q) use ($numcli) {
                $q->where('police.numcli', $numcli)
                    ->orWhere('adherent.polrempl', 'like', $numcli . '%');
            })

            ->orderBy('adherent.numfam')
            ->orderBy('adherent.codefiliation', 'asc')
            ->get();

        // Regrouper par numfam
        $groupes = [];
        foreach ($adherentsAll as $item) {
            $numfam = $item->numfam;
            if (!isset($groupes[$numfam])) {
                $groupes[$numfam] = [
                    'adherents' => [],
                    'beneficiaires' => []
                ];
            }
            if ($item->codefiliation === 'A') {
                $groupes[$numfam]['adherents'][] = $item;
            } else {
                $groupes[$numfam]['beneficiaires'][] = $item;
            }
        }

        return response()->json($groupes);
    }
}
