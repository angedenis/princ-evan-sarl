<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FamilleSearchController extends Controller
{
    /**
     * Handle the incoming request for famille search (Select2 AJAX).
     * Recherche sur numfam ou nomassure, retourne max 20 résultats.
     */
    public function __invoke(Request $request)
    {
        $q = $request->input('q', '');
        if (strlen($q) < 2) {
            return response()->json([]);
        }
        $familles = DB::table('adherent')
            ->select('numfam', 'nomassure')
            ->where('codefiliation', '1')
            ->where(function($query) use ($q) {
                $query->where('numfam', 'like', "%$q%")
                      ->orWhere('nomassure', 'like', "%$q%")
                      ;
            })
            ->groupBy('numfam', 'nomassure')
            ->orderBy('numfam')
            ->limit(10)
            ->get();
        return response()->json($familles);
    }
}
