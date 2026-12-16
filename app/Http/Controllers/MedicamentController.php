<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicament;

class MedicamentController extends Controller
{
    public function search(Request $request)
    {
        $q = $request->input('q');
        $results = [];

        if (strlen($q) >= 2) {
            $results = Medicament::where('pr_nom', 'like', "%{$q}%")
                ->orWhere('pr_code', 'like', "%{$q}%")
                ->limit(20)
                ->get(['pr_code', 'pr_nom', 'rembourse_en_comp']);
            \Log::debug('Résultats recherche medicaments', ['q' => $q, 'count' => $results->count(), 'results' => $results]);
        } else {
            \Log::debug('Recherche medicaments ignorée, moins de 2 caractères', ['q' => $q]);
        }

        return response()->json(['results' => $results->values()]);
    }
}
