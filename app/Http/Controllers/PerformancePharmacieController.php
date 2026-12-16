<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerformancePharmacieController extends Controller
{
    public function index()
    {
        // DEBUG : Afficher les données brutes du mois en cours
        /*
        $debug_medicservis = DB::table('medicservis')
            ->whereMonth('Dateservi', date('m'))
            ->whereYear('Dateservi', date('Y'))
            ->get();
        $debug_prescriptions = DB::table('prescriptions')
            ->whereIn('numbon', $debug_medicservis->pluck('numbon'))
            ->get();
        dd([
            'medicservis' => $debug_medicservis,
            'prescriptions' => $debug_prescriptions
        ]);
        */

        // Chiffre d'affaires total du mois en cours (somme des montants délivrés)
        $ca_pharmacie = DB::table('medicservis')
            ->whereMonth('Dateservi', date('m'))
            ->whereYear('Dateservi', date('Y'))
            ->sum('mtbon');

        // Médicaments les plus délivrés (top 3) via prescriptions
        $top_meds = DB::table('prescriptions')
            ->select('pr_code', DB::raw('SUM(qte) as total'))
            ->whereIn('numbon', function($q) {
                $q->select('numbon')->from('medicservis')
                    ->whereMonth('Dateservi', date('m'))
                    ->whereYear('Dateservi', date('Y'));
            })
            ->groupBy('pr_code')
            ->orderByDesc('total')
            ->limit(3)
            ->pluck('pr_code')
            ->implode(', ');

        // Marge par "catégorie" (exemple, ici on n'a pas la catégorie, donc on affiche la marge globale)
        $marge_categorie = DB::table('medicservis')
            ->select(DB::raw('SUM(mtbon) as total_montant'))
            ->whereMonth('Dateservi', date('m'))
            ->whereYear('Dateservi', date('Y'))
            ->first();
        $marge_categorie = $marge_categorie ? 'Total délivré : ' . number_format($marge_categorie->total_montant, 0, ',', ' ') . ' F' : 'N/A';

        // CA du mois précédent
        $ca_mois_prec = DB::table('medicservis')
            ->whereMonth('Dateservi', date('m', strtotime('-1 month')))
            ->whereYear('Dateservi', date('Y', strtotime('-1 month')))
            ->sum('mtbon');

        // Comparaison avec le mois précédent
        $evolution_mois = $ca_mois_prec > 0
            ? round((($ca_pharmacie - $ca_mois_prec) / $ca_mois_prec) * 100, 1) . '%'
            : 'N/A';

        // Labels et données pour le graphique (6 derniers mois)
        $stats = DB::table('medicservis')
            ->selectRaw('DATE_FORMAT(Dateservi, "%b %Y") as mois, SUM(mtbon) as ca')
            ->where('Dateservi', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy(DB::raw('YEAR(Dateservi), MONTH(Dateservi)'))
            ->orderBy('Dateservi')
            ->get();

        $perf_labels = $stats->pluck('mois');
        $perf_data = $stats->pluck('ca');

        return view('dashboard', compact(
            'ca_pharmacie',
            'top_meds',
            'marge_categorie',
            'evolution_mois',
            'perf_labels',
            'perf_data'
        ));
    }
}
