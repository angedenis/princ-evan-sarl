<?php

namespace App\Http\Controllers;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\All_model;
use App\Models\User;
use App\Models\Autocomplete;
use App\Http\Controllers\Createurs;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Cache;
use GuzzleHttp\Client;
use PDF;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use DateTime;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use App\Services\EtatClient;
use App\Services\ErreurFacturation;
use App\Services\FacturationPrestataire;
use App\Services\TraitementFacturesSinistre;
use App\Services\ReglementFactures;
use App\Services\QuittanceReglement;
use App\Services\RemboursementIndividuel;
use Mockery\Generator\StringManipulation\Pass\Pass;
use Spatie\Browsershot\Browsershot;

class dashboard extends Controller
{

    private function getDashboardRequestOverview(?string $providerCode = null): array
    {
        $sources = [
            [
                'table' => 'demandeprischar',
                'reference' => 'numdemande',
                'date' => 'date',
                'time' => 'heure',
                'nature' => null,
                'provider' => 'codpresta',
            ],
            [
                'table' => 'dentaire',
                'reference' => 'numdemandedent',
                'date' => 'datedemande',
                'time' => 'heuredemande',
                'nature' => 'Soins dentaires',
                'provider' => 'prestataire',
            ],
        ];
        $statuses = [
            'pending' => null,
            'approved' => 'traite',
            'rejected' => 'refuse',
        ];
        $dateLimit = now()->subDays(30)->toDateString();
        $overview = [];

        foreach ($statuses as $key => $status) {
            $count = 0;
            $requests = collect();

            foreach ($sources as $source) {
                if ($providerCode !== null && trim($providerCode) === '') {
                    continue;
                }

                $baseQuery = DB::table($source['table'])
                    ->whereDate($source['date'], '>=', $dateLimit);

                if ($providerCode !== null) {
                    $baseQuery->where($source['provider'], $providerCode);
                }

                if ($status === null) {
                    $baseQuery->where(function ($query) {
                        $query->whereNull('etatdemande')
                            ->orWhere('etatdemande', '');
                    });
                } else {
                    $baseQuery->where('etatdemande', $status);
                }

                $count += (clone $baseQuery)->count();

                $rows = (clone $baseQuery)
                    ->select([
                        $source['reference'] . ' as reference',
                        $source['date'] . ' as date_demande',
                        $source['time'] . ' as heure_demande',
                    ])
                    ->orderByDesc($source['date'])
                    ->orderByDesc($source['time'])
                    ->limit(5)
                    ->when(
                        $source['nature'] !== null,
                        fn ($query) => $query->selectRaw('? as nature', [$source['nature']]),
                        fn ($query) => $query->addSelect('typedemande as nature')
                    )
                    ->get()
                    ->map(function ($request) use ($source, $key) {
                        $request->status_key = $key;

                        return $request;
                    });

                $requests = $requests->concat($rows);
            }

            $overview[$key] = [
                'count' => $count,
                'requests' => $requests
                    ->sortByDesc(fn ($request) => ($request->date_demande ?? '') . ' ' . ($request->heure_demande ?? ''))
                    ->take(5)
                    ->values(),
            ];
        }

        return $overview;
    }

    private function getDashboardTreatedBons(string $profile, string $providerCode): array
    {
        if (trim($providerCode) === '') {
            return ['count' => 0, 'items' => collect()];
        }

        $sources = $profile === '12'
            ? [[
                'table' => 'medicservis',
                'reference' => 'numbon',
                'date' => 'Dateservi',
                'amount' => 'partsogemad',
                'type' => 'Pharmacie',
                'grouped' => true,
            ]]
            : [
                [
                    'table' => 'prischar',
                    'reference' => 'numpch',
                    'date' => 'datepch',
                    'amount' => 'montsoin',
                    'type' => 'Prise en charge',
                    'grouped' => false,
                ],
                [
                    'table' => 'bon',
                    'reference' => 'numbon',
                    'date' => 'datebon',
                    'amount' => 'montant',
                    'type' => 'Consultation',
                    'grouped' => false,
                ],
                [
                    'table' => 'bondanalyse',
                    'reference' => 'numbonanal',
                    'date' => 'datebon',
                    'amount' => 'montant_brut',
                    'type' => 'Analyse / radio',
                    'grouped' => false,
                ],
            ];

        $items = collect();
        $dateLimit = now()->subDays(30)->toDateString();

        foreach ($sources as $source) {
            $query = DB::table($source['table'])
                ->where('codpresta', $providerCode)
                ->whereDate($source['date'], '>=', $dateLimit);

            if ($source['table'] !== 'medicservis') {
                $query->where(function ($builder) {
                    $builder->where('annule', 0)->orWhereNull('annule');
                });
            }

            if ($source['grouped']) {
                $rows = $query
                    ->select($source['reference'] . ' as reference')
                    ->selectRaw('MAX(' . $source['date'] . ') as date_bon')
                    ->selectRaw('SUM(' . $source['amount'] . ') as montant')
                    ->groupBy($source['reference'])
                    ->orderByDesc('date_bon')
                    ->limit(5)
                    ->get();
            } else {
                $rows = $query
                    ->select([
                        $source['reference'] . ' as reference',
                        $source['date'] . ' as date_bon',
                        $source['amount'] . ' as montant',
                    ])
                    ->orderByDesc($source['date'])
                    ->limit(5)
                    ->get();
            }

            $items = $items->concat($rows->map(function ($item) use ($source) {
                $item->type_bon = $source['type'];

                return $item;
            }));
        }

        $items = $items
            ->sortByDesc('date_bon')
            ->take(5)
            ->values();

        return [
            'count' => $items->count(),
            'items' => $items,
        ];
    }

    private function getDashboardActivityHistory(int $profile, ?string $providerCode = null): array
    {
        $lastDay = now()->startOfDay();
        $dates = collect(range(4, 0))
            ->map(fn (int $daysAgo) => $lastDay->copy()->subDays($daysAgo)->toDateString())
            ->values();
        $startDate = $dates->first();
        $endDate = $dates->last();
        $cacheKey = 'dashboard:activity-history:' . $profile . ':' . ($providerCode ?? 'all') . ':' . $endDate;

        return Cache::remember($cacheKey, 60, function () use ($profile, $providerCode, $dates, $startDate, $endDate) {
            if (in_array($profile, [1, 3, 7, 10], true)) {
                $series = [
                    [
                        'label' => 'Prises en charge',
                        'color' => '#2878f0',
                        'background' => 'rgba(40, 120, 240, 0.12)',
                        'sources' => [['table' => 'prischar', 'date' => 'datepch', 'annule' => 'zero_or_null']],
                    ],
                    [
                        'label' => 'Analyses et radios',
                        'color' => '#8b5cf6',
                        'background' => 'rgba(139, 92, 246, 0.12)',
                        'sources' => [['table' => 'bondanalyse', 'date' => 'datebon', 'annule' => 'zero_or_null']],
                    ],
                    [
                        'label' => 'Consultations',
                        'color' => '#198754',
                        'background' => 'rgba(25, 135, 84, 0.12)',
                        'sources' => [['table' => 'bon', 'date' => 'datebon', 'annule' => 'zero']],
                    ],
                    [
                        'label' => 'Services pharmacie',
                        'color' => '#e58a00',
                        'background' => 'rgba(229, 138, 0, 0.12)',
                        'sources' => [['table' => 'medicservis', 'date' => 'Dateservi']],
                    ],
                ];
            } elseif ($profile === 12) {
                $series = [[
                    'label' => 'Services pharmacie',
                    'color' => '#e58a00',
                    'background' => 'rgba(229, 138, 0, 0.12)',
                    'sources' => [[
                        'table' => 'medicservis',
                        'date' => 'Dateservi',
                        'provider' => 'codpresta',
                    ]],
                ]];
            } else {
                $series = [
                    [
                        'label' => 'Demandes reçues',
                        'color' => '#8b5cf6',
                        'background' => 'rgba(139, 92, 246, 0.12)',
                        'sources' => [
                            ['table' => 'demandeprischar', 'date' => 'date', 'provider' => 'codpresta'],
                            ['table' => 'dentaire', 'date' => 'datedemande', 'provider' => 'prestataire'],
                        ],
                    ],
                    [
                        'label' => 'Bons traités',
                        'color' => '#2878f0',
                        'background' => 'rgba(40, 120, 240, 0.12)',
                        'sources' => [
                            ['table' => 'prischar', 'date' => 'datepch', 'provider' => 'codpresta', 'annule' => 'zero_or_null'],
                            ['table' => 'bon', 'date' => 'datebon', 'provider' => 'codpresta', 'annule' => 'zero_or_null'],
                            ['table' => 'bondanalyse', 'date' => 'datebon', 'provider' => 'codpresta', 'annule' => 'zero_or_null'],
                        ],
                    ],
                ];
            }

            $datasets = [];

            foreach ($series as $item) {
                $countsByDate = array_fill_keys($dates->all(), 0);

                foreach ($item['sources'] as $source) {
                    $query = DB::table($source['table'])
                        ->selectRaw('DATE(' . $source['date'] . ') as activity_date, COUNT(*) as total')
                        ->whereDate($source['date'], '>=', $startDate)
                        ->whereDate($source['date'], '<=', $endDate);

                    if (isset($source['provider'])) {
                        if (trim((string) $providerCode) === '') {
                            continue;
                        }

                        $query->where($source['provider'], $providerCode);
                    }

                    if (($source['annule'] ?? null) === 'zero_or_null') {
                        $query->where(function ($builder) {
                            $builder->where('annule', 0)->orWhereNull('annule');
                        });
                    } elseif (($source['annule'] ?? null) === 'zero') {
                        $query->where('annule', 0);
                    }

                    $rows = $query
                        ->groupByRaw('DATE(' . $source['date'] . ')')
                        ->get();

                    foreach ($rows as $row) {
                        if (array_key_exists($row->activity_date, $countsByDate)) {
                            $countsByDate[$row->activity_date] += (int) $row->total;
                        }
                    }
                }

                $datasets[] = [
                    'label' => $item['label'],
                    'data' => array_values($countsByDate),
                    'borderColor' => $item['color'],
                    'backgroundColor' => $item['background'],
                ];
            }

            return [
                'labels' => $dates
                    ->map(fn (string $date) => \Carbon\Carbon::parse($date)->locale('fr')->isoFormat('D MMM'))
                    ->all(),
                'datasets' => $datasets,
            ];
        });
    }



    private function getAccessToken()
    {
        try {
            $response = Http::withOptions([
            'verify' => false,  // Permet de supprimer la vérification SSL - Metrre à true en production : true
        ])->withBasicAuth(env('ORANGE_CLIENT_ID'), env('ORANGE_CLIENT_SECRET'))
            ->asForm()
            ->post('https://api.orange.com/oauth/v3/token', [
                'grant_type' => 'client_credentials'
            ]);

        return $response->json()['access_token'];

        } catch (\Throwable $th) {
            return null;
        }

    }

    public function accueil(Request $req)
    {
        $all_model = new All_model();

        $today = date('Y-m-d');

        $page_data['bandeau'] = "";
        $nombre_examens = $page_data['nombre_examens'] = $all_model->nombre_examens();
        $nombre_hospit = $page_data['nombre_hospit'] = $all_model->nombre_prischar('HO');
        $nombre_chirurg = $page_data['nombre_chirurg'] = $all_model->nombre_prischar('CH');
        $nombre_matern = $page_data['nombre_matern'] = $all_model->nombre_prischar('MA');
        $nombre_soin_infir = $page_data['nombre_soin_infir'] = $all_model->nombre_prischar('SI');
        $nombre_reeduc = $page_data['nombre_reeduc'] = $all_model->nombre_prischar('RE');
        $nombre_mise_obs = $page_data['nombre_mise_obs'] = $all_model->nombre_prischar('MO');
        $nombre_soins_dentaires = $page_data['nombre_soins_dentaires'] = $all_model->nombre_soins_dentaires();
        $nombre_renouvellement_prescription = $page_data['nombre_renouvellement_prescription'] = $all_model->nombre_renouvellement_prescription()[0]->nbre_renouv;
        $dashboardProfile = (string) (session()->get('userdata')['user_profil'] ?? '');
        $dashboardProviderCode = (string) (session()->get('userdata')['user_codpresta'] ?? '');
        if (in_array((int) $dashboardProfile, [1, 3, 7, 10], true)) {
            $page_data['dashboardRequests'] = $this->getDashboardRequestOverview();
            $page_data['dashboardActivityHistory'] = $this->getDashboardActivityHistory((int) $dashboardProfile);
        } elseif (in_array($dashboardProfile, ['12', '13', '14'], true)) {
            $page_data['dashboardRequests'] = $this->getDashboardRequestOverview($dashboardProviderCode);
            $page_data['dashboardTreatedBons'] = $this->getDashboardTreatedBons($dashboardProfile, $dashboardProviderCode);
            $page_data['dashboardActivityHistory'] = $this->getDashboardActivityHistory((int) $dashboardProfile, $dashboardProviderCode);
        }


// Nombre de consultations et pharmacies du jour
            $page_data['nombre_consultations'] = \Illuminate\Support\Facades\Cache::remember('accueil:nombre_consultations:' . $today, 60, function () use ($today) {
                return DB::table('bon')
                    ->whereDate('datebon', $today)
                    ->where('annule', 0)
                    ->count('numbon');
            });
            $page_data['nombre_pharmacies'] = \Illuminate\Support\Facades\Cache::remember('accueil:nombre_pharmacies:' . $today, 60, function () use ($today) {
                return DB::table('medicservis')
                    ->whereDate('Dateservi', $today)
                    ->count();
            });
            // $page_data['nombre_optiques'] = DB::table('prischar')
            //     ->whereDate('datepch', date('Y-m-d'))
            //     ->where('numpch', 'like', 'OP/%')
            //     ->count();

        // Prises en charge du jour (bon, bondanalyse)
            $page_data['nombre_bons_jour'] = \Illuminate\Support\Facades\Cache::remember('accueil:nombre_bons_jour:' . $today, 60, function () use ($today) {
                return DB::table('prischar')
                    ->whereDate('datepch', $today)
                    ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                    ->count('numpch');
            });
            $page_data['nombre_analyses_jour'] = \Illuminate\Support\Facades\Cache::remember('accueil:nombre_analyses_jour:' . $today, 60, function () use ($today) {
                return DB::table('bondanalyse')
                    ->whereDate('datebon', $today)
                    ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                    ->count('numbonanal');
            });

        // Groupes du jour par codegaran pour le chart (prischar et bondanalyse)
            // prischar: group by codgaran
            $prischarParCodgaran = \Illuminate\Support\Facades\Cache::remember('accueil:prischar_codgaran:' . $today, 60, function () use ($today) {
                return DB::table('prischar')
                    ->select(['codgaran', DB::raw('COUNT(*) as nombre')])
                    ->whereDate('datepch', $today)
                    ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                    ->groupBy('codgaran')
                    ->get();
            });

            // bondanalyse: if column codgaran exists, group by it; else split by prefix (ANA/ vs RAD/)
            $analysesParCodgaran = collect();
            try {
                if (\Illuminate\Support\Facades\Schema::hasColumn('bondanalyse', 'codgaran')) {
                    $analysesParCodgaran = DB::table('bondanalyse')
                        ->select(['codgaran', DB::raw('COUNT(*) as nombre')])
                        ->whereDate('datebon', date('Y-m-d'))
                        ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                        ->groupBy('codgaran')
                        ->get();
                } else {
                    $nbANA = DB::table('bondanalyse')
                        ->whereDate('datebon', date('Y-m-d'))
                        ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                        ->where('numbonanal', 'like', 'ANA%')
                        ->count('numbonanal');
                    $nbRAD = DB::table('bondanalyse')
                        ->whereDate('datebon', date('Y-m-d'))
                        ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                        ->where('numbonanal', 'like', 'RAD%')
                        ->count('numbonanal');
                    $analysesParCodgaran = collect([
                        (object)['codgaran' => 'ANA', 'nombre' => $nbANA],
                        (object)['codgaran' => 'RAD', 'nombre' => $nbRAD],
                    ]);
                }
            } catch (\Throwable $e) {
                $nbANA = 0; $nbRAD = 0;
                try {
                    $nbANA = DB::table('bondanalyse')
                        ->whereDate('datebon', date('Y-m-d'))
                        ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                        ->where('numbonanal', 'like', 'ANA%')
                        ->count('numbonanal');
                } catch (\Throwable $e1) {}
                try {
                    $nbRAD = DB::table('bondanalyse')
                        ->whereDate('datebon', date('Y-m-d'))
                        ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                        ->where('numbonanal', 'like', 'RAD%')
                        ->count('numbonanal');
                } catch (\Throwable $e2) {}
                $analysesParCodgaran = collect([
                    (object)['codgaran' => 'ANA', 'nombre' => $nbANA],
                    (object)['codgaran' => 'RAD', 'nombre' => $nbRAD],
                ]);
            }

            $page_data['prischar_par_codgaran'] = $prischarParCodgaran;
            $page_data['analyses_par_codgaran'] = $analysesParCodgaran;


        # CONSO MENSUELLE C.H.C
        $mois = date('Y-m');
        $conso_mensuelle = $page_data['conso_mensuelle'] = $all_model->stat_graph('1200', $mois, '');
        if($conso_mensuelle <= 1800000)
        {
            $page_data['class'] = 'primary';
        }else
        {
            $page_data['class'] = 'youtube';
        }

//         # PERFORMANCE PHARMACIE (pour profil pharmacie = 12)
//         if(session()->get('userdata')['user_profil'] == 12)
//         {
//             $codpresta = session()->get('userdata')['user_codpresta'];
//             $mois_actuel = date('Y-m');

//             // Chiffre d'affaires mensuel (part SOGEMAD)
//             $ca_pharmacie = DB::table('medicservis')
//                 ->whereDate('Dateservi', '>=', $mois_actuel . '-01')
//                 ->whereDate('Dateservi', '<', date('Y-m-d', strtotime($mois_actuel . '-01 +1 month')))
//                 ->where('codpresta', $codpresta)
//                 ->sum('partsogemad');

//             if(!$ca_pharmacie)
//             {
//                 $ca_pharmacie = 0;
//             }

//             $page_data['ca_pharmacie'] = number_format($ca_pharmacie, 0, ',', ' ') . ' F';

//             // Top 5 médicaments les plus vendus
//             $top_meds = DB::table('medicservis as ms')
//                 ->select('pp.pr_nom', DB::raw('COUNT(DISTINCT ms.numbon) as nombre_ventes'), DB::raw('SUM(ms.partsogemad) as ca_total'))
//                 ->join('detailmedics as dm', 'ms.numbon', '=', 'dm.numbon')
//                 ->join('pharmaprod as pp', 'dm.pr_code', '=', 'pp.pr_code')
//                 ->whereDate('ms.Dateservi', '>=', $mois_actuel . '-01')
//                 ->whereDate('ms.Dateservi', '<', date('Y-m-d', strtotime($mois_actuel . '-01 +1 month')))
//                 ->where('ms.codpresta', $codpresta)
//                 ->groupBy('dm.pr_code', 'pp.pr_nom')
//                 ->orderByDesc('nombre_ventes')
//                 ->take(5)
//                 ->get();

//             $top_meds_str = $top_meds->map(function($item) {
//                 return $item->pr_nom . ' (' . $item->nombre_ventes . ' ventes)';
//             })->implode(', ');

//             $page_data['top_meds'] = $top_meds_str ?: 'Aucune donnée';

// // Total ventes par produit (top 3)
//             $produit_data = DB::table('medicservis as ms')
//                 ->select('pp.pr_nom', DB::raw('COUNT(DISTINCT ms.numbon) as nombre_bons'), DB::raw('SUM(ms.partsogemad) as total_ca'))
//                 ->join('detailmedics as dm', 'ms.numbon', '=', 'dm.numbon')
//                 ->join('pharmaprod as pp', 'dm.pr_code', '=', 'pp.pr_code')
//                 ->whereDate('ms.Dateservi', '>=', $mois_actuel . '-01')
//                 ->whereDate('ms.Dateservi', '<', date('Y-m-d', strtotime($mois_actuel . '-01 +1 month')))
//                 ->where('ms.codpresta', $codpresta)
//                 ->groupBy('dm.pr_code', 'pp.pr_nom')
//                 ->orderByDesc('total_ca')
//                 ->take(3)
//                 ->get();

//             $produit_str = $produit_data->map(function($item) {
//                 return $item->pr_nom . ': ' . number_format($item->total_ca, 0, ',', ' ') . ' F';
//             })->implode(' | ');

//             $page_data['marge_categorie'] = $produit_str ?: 'Aucune donnée';

//             // Comparaison avec le mois précédent
//             $mois_precedent = date('Y-m', strtotime('first day of previous month'));
//             $ca_mois_prec = DB::table('medicservis')
//                 ->whereDate('Dateservi', '>=', $mois_precedent . '-01')
//                 ->whereDate('Dateservi', '<', date('Y-m-d', strtotime($mois_precedent . '-01 +1 month')))
//                 ->where('codpresta', $codpresta)
//                 ->sum('partsogemad');

//             if($ca_mois_prec > 0)
//             {
//                 $pourcentage = round((($ca_pharmacie - $ca_mois_prec) / $ca_mois_prec) * 100, 2);
//                 $signe = $pourcentage >= 0 ? '+' : '';
//                 $page_data['evolution_mois'] = $signe . $pourcentage . '% par rapport à ' . $mois_precedent;
//             }
//             else
//             {
//                 $page_data['evolution_mois'] = 'Pas de données le mois précédent';
//             }

//             // Données pour le graphique (CA par jour du mois)
//             $perf_labels = [];
//             $perf_data = [];

//             $debut_mois = $mois_actuel . '-01';
//             $fin_mois = date('Y-m-d', strtotime($mois_actuel . '-01 +1 month -1 day'));

//             $cas_par_jour = DB::table('medicservis')
//                 ->select(DB::raw('DATE(Dateservi) as jour'), DB::raw('SUM(partsogemad) as ca_jour'))
//                 ->whereDate('Dateservi', '>=', $debut_mois)
//                 ->whereDate('Dateservi', '<=', $fin_mois)
//                 ->where('codpresta', $codpresta)
//                 ->groupBy('jour')
//                 ->orderBy('jour')
//                 ->get();

//             foreach($cas_par_jour as $ca)
//             {
//                 $perf_labels[] = date_fr($ca->jour, 'j');
//                 $perf_data[] = $ca->ca_jour;
//             }

//             $page_data['perf_labels'] = empty($perf_labels) ? [] : $perf_labels;
//             $page_data['perf_data'] = empty($perf_data) ? [] : $perf_data;
//         }
//         else
//         {
//             // Initialiser avec des valeurs vides pour non-pharmaciens
//             $page_data['ca_pharmacie'] = 'N/A';
//             $page_data['top_meds'] = 'N/A';
//             $page_data['marge_categorie'] = 'N/A';
//             $page_data['evolution_mois'] = 'N/A';
//             $page_data['perf_labels'] = [];
//             $page_data['perf_data'] = [];
//         }

        # SOLDE SMS ORANGE
        $page_data['solde_orange'] = 0;
        $solde_orange = 0;
        $token = $this->getAccessToken();
        // $token = null;
        $date_exp = null;
        if ($token)
        {
            $response = Http::withOptions([
            'verify' => true,  // Permet de supprimer la vérification SSL - Metrre à true en production : true
            ])->withToken($token)
                ->get('https://api.orange.com/sms/admin/v1/contracts');

            if ($response->successful())
            {
                $data = $response->json();
                $solde_orange = $data[0]['availableUnits'] ?? 0;
                $date_exp = $data[0]['expirationDate'] ?? 0;
            }
        }

        Session::put('solde_orange', $solde_orange);
        Session::put('date_exp', $date_exp);
        # FIN SOLDE SMS ORANGE
        $login = 'SOGEMAD';
        $pqwd = '102030SO';
        $url = "https://smpp1.valorisetelecom.com/api/api_balance.php?username=".urlencode($login)."&password=".urlencode($pqwd);

        // $response = Http::get('https://smpp1.valorisetelecom.com/api/api_balance.php', [
        // 'username' => 'SOGEMAD',
        // 'password' => '102030SO',
        // ]);

        // if ($response->failed()) {
        //   return response()->json([
        //       'error' => true,
        //       'message' => 'Impossible de récupérer le solde SMS',
        //       'status' => $response->status(),
        //   ], 500);
        // }

        try {
        $response = Http::timeout(5)
            ->retry(1, 100) // 1 seule retentative après 100ms, pas 3 par défaut
            ->get('https://smpp1.valorisetelecom.com/api/api_balance.php', [
                'username' => 'SOGEMAD',
                'password' => '102030SO',
            ]);

        if ($response->failed()) {
            return response()->json([
                'error' => true,
                'message' => 'Impossible de récupérer le solde SMS',
                'status' => $response->status(),
            ], 500);
        }

    // ... traitement normal de la réponse ici

        } catch (\Exception $e) {
            \Log::error('Erreur inattendue lors de la récupération du solde SMS', ['error' => $e->getMessage()]);


        }

        // return $response->body();
        // Méthode 1 : avec file_get_contents (simple)
        // $response = @file_get_contents($url);
        // var_dump($response);
        // exit;

        return view('dashboard', $page_data);
    }




    public function appelle_page(Request $req)
    {
        $all_model = new All_model();
        $page_data['bandeau'] = "";
        $page = trim($req->input('page') ?? "");
        $id = $page_data['id'] =  trim((string)($req->input('id') ?? ""));
        $background = $req->input('background') ?? "";
        // Log the requested page for debugging AJAX page loads
        Log::info('🔍 [appelle_page] DEBUT', ['page' => $page, 'id' => $id, 'background' => $background, 'ip' => $req->ip()]);
        $codpresta = session()->get('userdata')['user_codpresta'];
        Session::put('total_sinistre_valide', 0);

        // parametre
        switch ($page)
        {
            case "accueil":
                $page_data['bandeau'] = "Accueil";

                $nombre_examens = $page_data['nombre_examens'] = $all_model->nombre_examens();
                $nombre_hospit = $page_data['nombre_hospit'] = $all_model->nombre_prischar('HO');
                $nombre_chirurg = $page_data['nombre_chirurg'] = $all_model->nombre_prischar('CH');
                $nombre_matern = $page_data['nombre_matern'] = $all_model->nombre_prischar('MA');
                $nombre_soin_infir = $page_data['nombre_soin_infir'] = $all_model->nombre_prischar('SI');
                $nombre_reeduc = $page_data['nombre_reeduc'] = $all_model->nombre_prischar('RE');
                $nombre_mise_obs = $page_data['nombre_mise_obs'] = $all_model->nombre_prischar('MO');
                $nombre_soins_dentaires = $page_data['nombre_soins_dentaires'] = $all_model->nombre_soins_dentaires();
                $nombre_renouvellement_prescription = $page_data['nombre_renouvellement_prescription'] = $all_model->nombre_renouvellement_prescription()[0]->nbre_renouv;
                $dashboardProfile = (string) (session()->get('userdata')['user_profil'] ?? '');
                $dashboardProviderCode = (string) (session()->get('userdata')['user_codpresta'] ?? '');
                if (in_array((int) $dashboardProfile, [1, 3, 7, 10], true)) {
                    $page_data['dashboardRequests'] = $this->getDashboardRequestOverview();
                } elseif (in_array($dashboardProfile, ['12', '13', '14'], true)) {
                    $page_data['dashboardRequests'] = $this->getDashboardRequestOverview($dashboardProviderCode);
                    $page_data['dashboardTreatedBons'] = $this->getDashboardTreatedBons($dashboardProfile, $dashboardProviderCode);
                }

           // Nombre de consultations et pharmacies du jour
            $page_data['nombre_consultations'] = DB::table('bon')
                ->whereDate('datebon', date('Y-m-d'))
                ->where('annule', 0)
                ->count('numbon');
            $page_data['nombre_pharmacies'] = DB::table('medicservis')
                ->whereDate('Dateservi', date('Y-m-d'))
                ->count();
            // $page_data['nombre_optiques'] = DB::table('prischar')
            //     ->whereDate('datepch', date('Y-m-d'))
            //     ->where('numpch', 'like', 'OP/%')
            //     ->count();

        // Prises en charge du jour (bon, bondanalyse)
            $page_data['nombre_bons_jour'] = DB::table('prischar')
                ->whereDate('datepch', date('Y-m-d'))
                ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                ->count('numpch');
            $page_data['nombre_analyses_jour'] = DB::table('bondanalyse')
                ->whereDate('datebon', date('Y-m-d'))
                ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                ->count('numbonanal');

        // Groupes du jour par codegaran pour le chart (prischar et bondanalyse)
            // prischar: group by codgaran
            $prischarParCodgaran = DB::table('prischar')
                ->select(['codgaran', DB::raw('COUNT(*) as nombre')])
                ->whereDate('datepch', date('Y-m-d'))
                ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                ->groupBy('codgaran')
                ->get();

            // bondanalyse: if column codgaran exists, group by it; else split by prefix (ANA/ vs RAD/)
            $analysesParCodgaran = collect();
            try {
                if (\Illuminate\Support\Facades\Schema::hasColumn('bondanalyse', 'codgaran')) {
                    $analysesParCodgaran = DB::table('bondanalyse')
                        ->select(['codgaran', DB::raw('COUNT(*) as nombre')])
                        ->whereDate('datebon', date('Y-m-d'))
                        ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                        ->groupBy('codgaran')
                        ->get();
                } else {
                    $nbANA = DB::table('bondanalyse')
                        ->whereDate('datebon', date('Y-m-d'))
                        ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                        ->where('numbonanal', 'like', 'ANA%')
                        ->count('numbonanal');
                    $nbRAD = DB::table('bondanalyse')
                        ->whereDate('datebon', date('Y-m-d'))
                        ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                        ->where('numbonanal', 'like', 'RAD%')
                        ->count('numbonanal');
                    $analysesParCodgaran = collect([
                        (object)['codgaran' => 'ANA', 'nombre' => $nbANA],
                        (object)['codgaran' => 'RAD', 'nombre' => $nbRAD],
                    ]);
                }
            } catch (\Throwable $e) {
                $nbANA = 0; $nbRAD = 0;
                try {
                    $nbANA = DB::table('bondanalyse')
                        ->whereDate('datebon', date('Y-m-d'))
                        ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                        ->where('numbonanal', 'like', 'ANA%')
                        ->count('numbonanal');
                } catch (\Throwable $e1) {}
                try {
                    $nbRAD = DB::table('bondanalyse')
                        ->whereDate('datebon', date('Y-m-d'))
                        ->where(function($q){ $q->where('annule', 0)->orWhereNull('annule'); })
                        ->where('numbonanal', 'like', 'RAD%')
                        ->count('numbonanal');
                } catch (\Throwable $e2) {}
                $analysesParCodgaran = collect([
                    (object)['codgaran' => 'ANA', 'nombre' => $nbANA],
                    (object)['codgaran' => 'RAD', 'nombre' => $nbRAD],
                ]);
            }

            $page_data['prischar_par_codgaran'] = $prischarParCodgaran;
            $page_data['analyses_par_codgaran'] = $analysesParCodgaran;


                // CONSO MENSUELLE C.H.C (pour le rendu AJAX aussi)
                $mois = date('Y-m');
                $conso_mensuelle = $page_data['conso_mensuelle'] = $all_model->stat_graph('1200', $mois, '');
                if($conso_mensuelle <= 1800000)
                {
                    $page_data['class'] = 'primary';
                }else
                {
                    $page_data['class'] = 'youtube';
                }

                $cacheKey = "appelle_page:accueil:".$codpresta.":".date('Y-m-d');
                $html = Cache::remember($cacheKey, 30, function() use ($page_data) {
                    return view('dashboard_ajax', $page_data)->render();
                });
                return response($html);
            break;
            case "servir_bon":
                $page_data['bandeau'] = "Servir un bon";
                $page_data['donnees_presta'] = $all_model->get_table('presta');
                $page_data['rattrapageDeBon'] = 'non';
                return view('ajax/pharmacie/servir_bon/form', $page_data);
            break;
            case "historique_pharmacie":
                $page_data['bandeau'] = "Historique de la pharmacie";
                $page_data['menu'] = "historique_pharmacie" ?? "";
                return view('ajax/pharmacie/historique/historique_pharmacie', $page_data);
            break;
            case "soins_dentaire":
                $page_data['bandeau'] = "Demande de soins dentaires" ?? "";
                $page_data['menu'] = "demande_soins_dentaires" ?? "";
                return view('ajax/formulaires_universels/verification_matricule', $page_data);
            break;
            case "consultation_clinique":
                $page_data['bandeau'] = "Editer un bon de consultation" ?? "";
                $page_data['menu'] = "consultation_clinique" ?? "";
                return view('ajax/formulaires_universels/verification_matricule', $page_data);
            break;
            case "consultation_clinique_numerique":
                $page_data['bandeau'] = "Editer un bon de consultation" ?? "";
                $page_data['menu'] = "consultation_clinique_numerique" ?? "";
                return view('ajax/formulaires_universels/verification_matricule', $page_data);
            break;
            case "hospit_maternite":
                $page_data['bandeau'] = "Soumettre une demande d'hospitalisation, maternité, soins infirmiers, chirugie, rééducation et de mise en observation." ?? "";
                $page_data['menu'] = "hospit_maternite" ?? "";
                return view('ajax/formulaires_universels/verification_matricule', $page_data);
            break;
            case "hospit_maternite_bureau_direct":
                $page_data['bandeau'] = "Valider une demande d'hospitalisation, maternité, soins infirmiers, chirurgie, rééducation et de mise en observation <strong><span class='badge rounded-pill bg-danger'>en bureau direct</span></strong>" ?? "";
                $page_data['menu'] = "hospit_maternite_bureau_direct" ?? "";
                return view('ajax/formulaires_universels/verification_matricule', $page_data);
            break;
            case "analyse_radio":
                $page_data['bandeau'] = "Soumettre une demande d'analyse et de radio." ?? "";
                $page_data['menu'] = "analyse_radio" ?? "";
                return view('ajax/formulaires_universels/verification_matricule', $page_data);
            break;
            case "traiter_demandes":
                $page_data['bandeau'] = "Traitement des demandes en attente";
                # NOMBRE DES PRISES EN CHARGE
                $page_data['nombre_autres_prischar'] = $nombre_autres_prischar = $all_model->nombre_autres_prischar();
                                $page_data['nombre_hospit'] = $nombre_hospit = $all_model->nombre_prischar('HO');

                $page_data['nombre_examens'] = $nombre_examens = $all_model->nombre_examens();
                $page_data['nombre_soins_dentaires'] = $nombre_soins_dentaires = $all_model->nombre_soins_dentaires();
                libere_demandes();

                # DONNEES DES PRISES EN CHARGE D'ANALYSE ET RADIOS EN ATTENTE
                $limit = 20;
                $donnees_ana_rad_brut = $all_model->analyses_radios_en_attente($limit + 1, 0);
                $page_data['donnees_ana_rad_has_more'] = count($donnees_ana_rad_brut) > $limit;
                $page_data['donnees_ana_rad_attente'] = array_slice($donnees_ana_rad_brut, 0, $limit);
                $page_data['donnees_ana_rad_offset'] = count($page_data['donnees_ana_rad_attente']);
                $page_data['donnees_ana_rad_limit'] = $limit;

                $prioritySources = [
                    [
                        'type' => 'hospit_maternite',
                        'label' => 'Hospitalisation',
                        'requests' => $all_model->hospit_maternite_en_attente(3, 0, true),
                    ],
                    [
                        'type' => 'analyses_radios',
                        'label' => 'Analyses & radios',
                        'requests' => $all_model->analyses_radios_en_attente(3, 0, true),
                    ],
                    [
                        'type' => 'soins_dentaires',
                        'label' => 'Soins dentaires',
                        'requests' => $all_model->soins_dentaires_en_attente(3, 0, true),
                    ],
                ];
                $priorityRequests = [];
                foreach ($prioritySources as $source) {
                    foreach ($source['requests'] as $request) {
                        $request->request_type = $source['type'];
                        $request->category_label = $source['label'];
                        $requestDate = \Carbon\Carbon::parse($request->date . ' ' . ($request->heure ?? '00:00:00'));
                        $request->priority_timestamp = $requestDate->getTimestamp();
                        $request->waiting_days = max(0, (int) $requestDate->copy()->startOfDay()->diffInDays(now()->startOfDay()));
                        $priorityRequests[] = $request;
                    }
                }
                usort($priorityRequests, function ($left, $right) {
                    return $left->priority_timestamp <=> $right->priority_timestamp;
                });
                $page_data['priorityRequests'] = array_slice($priorityRequests, 0, 3);

                return view('ajax/traiter_demandes/form', $page_data);

            break;
            case "visualisation":
                $page_data['bandeau'] = "Visualisation des demandes";
                $page_data['status'] = "toutes_demandes";
                $page_data['class'] = "primary";
                return view('ajax/visualisation/form', $page_data);
            break;
            case "information_bon":
                Log::info('📋 [appelle_page] CASE information_bon exécuté');
                $page_data['bandeau'] = "Information sur un bon";
                Log::info('📋 [appelle_page] Retour de la vue', ['view' => 'ajax/formulaires_universels/information_bon']);
                return view('ajax/formulaires_universels/information_bon', $page_data);
            break;
            case "tableau_bord":
                $page_data['bandeau'] = "Tableau de bord";
                $dashboardProfile = (string) (session()->get('userdata')['user_profil'] ?? '');
                $dashboardProviderCode = (string) ($codpresta ?? '');
                if (in_array($dashboardProfile, ['12', '13', '14', '16', '17'], true)) {
                    $page_data['dashboardRequests'] = $this->getDashboardRequestOverview($dashboardProviderCode);
                }
                $cacheKey = "appelle_page:tableau_bord:".$dashboardProfile.":".$dashboardProviderCode;
                $html = Cache::remember($cacheKey, 30, function() use ($page_data) {
                    return view('ajax/formulaires_universels/tableau_bord', $page_data)->render();
                });
                return response($html);
            break;
            case "facturation_mensuelle":
                $page_data['bandeau'] = "Facturation mensuelle";
                return view('ajax/formulaires_universels/facturation_mensuelle', $page_data);
            break;
            case "facturation_interne":
                $page_data['bandeau'] = "Page de facturation des hospitalisations, mises en observation et soins infirmiers";
                $page_data['recherche_bon'] = "non";
                $mois = date('Y-m');
                $page_data['donnees_facturation'] = $all_model->prise_en_charge_a_facturer(session()->get('userdata')['user_codpresta'], $mois);
                $cacheKey = "appelle_page:facturation_interne:".$codpresta.":".$mois;
                $html = Cache::remember($cacheKey, 30, function() use ($page_data) {
                    return view('ajax/formulaires_universels/facturation_interne', $page_data)->render();
                });
                return response($html);
            break;
            case "annuler_bon":
                $page_data['bandeau'] = "Annuler un bon";
                return view('ajax/formulaires_universels/annuler_bon', $page_data);
            break;
            case "pharmacies_garde_form":
                // Affiche la page d'import/consultation pharmacie de garde (ancienne version)
                return view('ajax.parametrages_divers.pharmacie_gardes.form');
            break;
            case "facturation_prestataire":
                $page_data['bandeau'] = "Bordereau prestataire";
                // Fournir la liste des prestataires pour le select
                $page_data['prestataires'] = $all_model->get_table('presta');
                return view('facturation_prestataire', $page_data);
            break;
            case "maintenance":
                $page_data['bandeau'] = "Maintenance système";
                return view('maintenance/page', $page_data);
            break;
            case "imprimer_bon":
                $page_data['bandeau'] = "Imprimer un bon déjà enregistré";
                return view('ajax/formulaires_universels/imprimer_bon', $page_data);
            break;
            case "code_affection":
                $page_data['bandeau'] = "Renseigner les codes d'affection d'un bon";
                $page_data['bons_sans_prescription'] = DB::table('bon')
                    ->leftJoin('adherent', 'bon.matricule', '=', 'adherent.matricule')
                    ->where('bon.codpresta', $codpresta)
                    ->whereDate('bon.datebon', date('Y-m-d'))
                    ->where(function ($query) {
                        $query->where('bon.annule', 0)->orWhereNull('bon.annule');
                    })
                    ->whereNotExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('prescriptions')
                            ->whereColumn('prescriptions.numbon', 'bon.numbon');
                    })
                    ->orderByDesc('bon.datebon')
                    ->get([
                        'bon.numbon',
                        'bon.datebon',
                        'bon.matricule',
                        'adherent.nomassure',
                    ]);
                Session::put('donnees_renouvellement', []);
                return view('ajax/formulaires_universels/code_affection', $page_data);
            break;
            case "permissions":
                $page_data['bandeau'] = "Gestion des permissions";
                $page_data['permissions'] = $all_model->get_table('permissions');
                $cacheKey = "appelle_page:permissions:".$codpresta;
                $html = Cache::remember($cacheKey, 30, function() use ($page_data) {
                    return view('ajax/settings/permissions/permissions_list', $page_data)->render();
                });
                return response($html);
            break;
            case "roles":
                $page_data['bandeau'] = "Gestion des rôles";
                $roles_users = $all_model->get_table('role_user');
                if (!empty($roles_users)) {
                    $data = [];

                    if ($roles_users) {
                        foreach ($roles_users as $role_user) {

                            $data[] = $role_user->user_id;
                        }
                    }
                }else{
                    $data = [];
                }
                $page_data['roles'] = $all_model->get_table('roles');
                $cacheKey = "appelle_page:roles:".$codpresta;
                $html = Cache::remember($cacheKey, 30, function() use ($page_data) {
                    return view('ajax/settings/roles/roles_list', $page_data)->render();
                });
                return response($html);
            break;
            case "details_dentaires":
                $page_data['bandeau'] = "Détails de la demande de soins dentaires";
                # DETAILS DES SOINS DENTAIRES
                $page_data['donnees'] = $all_model->details_dentaires($id);
                return view('ajax/soins_dentaires/traiter_demande/details_dentaires', $page_data);
            break;
            case "parametrages_divers":
                $page_data['bandeau'] = "Faire un paramétrage divers ou donner une quelconque autorisation.";
                return view('ajax/parametrages_divers/form', $page_data);
            break;

            case "certificat_expiration":
                $page_data['bandeau'] = "Surveillance des certificats";
                // Si la table n'existe pas, renvoyer la vue avec un avertissement
                try {
                    if (!\Illuminate\Support\Facades\Schema::hasTable('certificate_monitors')) {
                        $page_data['monitors'] = collect();
                        return view('ajax.parametrages_divers.certificat_expiration.form', $page_data)->with('warning', 'La table certificate_monitors est absente. Exécutez php artisan migrate.');
                    }
                } catch (\Throwable $e) {
                    // En cas d'erreur de Schema, on continue et on essaye d'afficher la vue vide
                    $page_data['monitors'] = collect();
                    return view('ajax.parametrages_divers.certificat_expiration.form', $page_data)->with('warning', 'Erreur vérification base de données.');
                }

                // Récupérer les monitors
                try {
                    $page_data['monitors'] = \App\Models\CertificateMonitor::orderBy('expiry_date')->get();
                } catch (\Throwable $e) {
                    $page_data['monitors'] = collect();
                }
                return view('ajax.parametrages_divers.certificat_expiration.form', $page_data);
            break;
            case "autoriser_remboursement_medicament":
                $page_data['bandeau'] = "Autoriser un médicament non remboursé pour un assuré";
                $page_data['medicaments'] = $all_model->listePharmaprodPourSelect;
                $page_data['exceptions'] = $all_model->listeMedicamentsAutorisesPourMatricule();
                return view('ajax/parametrages_divers/autoriser_remboursement_medicament/form', $page_data);
            break;
            case "ajouter_produit_pharmaceutique":
                $page_data['bandeau'] = "Ajouter un produit pharmaceutique";
                // Chargement initial allégé: la page n'a pas besoin de toute la liste
                return view('ajax/parametrages_divers/ajouter_produits_pharmaceutiques/form', $page_data);
            break;

            case "prix_produits_pharmaceutiques":
                $page_data['bandeau'] = "Rechercher le prix d'un produit pharmaceutique";
                return view('ajax/parametrages_divers/prix_produits_pharmaceutiques/form', $page_data);
            break;
            case "supprimer_bon":
                $page_data['bandeau'] = "Supprimer un bon quelconque ou renvoyer une prise en charge en attente.";
                return view('ajax/parametrages_divers/supprimer_bon/form', $page_data);
            break;
            case "restauration_bon":
                $page_data['bandeau'] = "Restaurer un bon annule.";
                return view('ajax/parametrages_divers/restauration_bon/form', $page_data);
            break;
            case "annulation_facture_optique":
                $page_data['bandeau'] = "Annulation facture optique";
                return view('ajax/parametrages_divers/annulation_facture_optique/form', $page_data);
            break;
            case "modification_prise_en_charge":
                $page_data['bandeau'] = "Modifier une prise en charge.";
                return view('ajax/parametrages_divers/modification_prise_en_charge/form', $page_data);
            break;
            case "calculer_majoration":
                $page_data['bandeau'] = "Calculer la majoration d'un assuré.";
                // Récupérer tous les médicaments avec PU
                $page_data['medicaments'] = \DB::table('pharmaprod')->select('pr_code as id', 'pr_nom as libelle', 'pu')->orderBy('pr_nom')->get();
                return view('ajax/parametrages_divers/calculer_majoration/form', $page_data);
            break;
            case "creer_utilisateurs":
                $page_data['bandeau'] = "Créer et gérer les utilisateurs.";
                $page_data['presta'] = $all_model->get_table('presta');
                $page_data['profil'] = $all_model->get_table('profile');
                return view('ajax/parametrages_divers/utilisateurs/form', $page_data);
            break;
            case "enregistrer_tarif_prestataire":
                $page_data['bandeau'] = "Enregistrer les tarifs d'un prestataire.";
                $page_data['presta'] = $all_model->get_table('presta');
                $page_data['type_tarification'] = $all_model->get_table('type_tarification');
                $page_data['profil'] = $all_model->get_table('profile');
                $page_data['typgarantie'] = $all_model->get_table('typgarantie');
                return view('ajax/parametrages_divers/tarif_prestataire/form', $page_data);
            break;
            case "rechercher_prestataire":
                $page_data['bandeau'] = "Rechercher des prestataires dans une localité.";
                $page_data['ville'] = $all_model->get_table('ville');
                return view('ajax/_siege/service_sinistre/rechercher_prestataire/form', $page_data);
            break;
            case "edition_de_convetion":
                $page_data['bandeau'] = "Créer une nouvelle convention prestataire.";
                return view('ajax/parametrages_divers/edition_convention/form', $page_data);
            break;
             case "gestion_electronique_familles":
                $page_data['bandeau'] = "Gestion électronique des documents";
                $page_data['page'] = "rechercher_assure";
                $page_data['client_portefeuille'] = $all_model->get_table_where('client', 'portefeuil', 1);
                return view('ajax/_siege/service_production/gestion_familles/form_gestion_electronique', $page_data);
            break;
            case "reseau_dedie":
                $page_data['bandeau'] = "Paramétrer un réseau dédié ou un réseau non dédié.";
                $page_data['client_portefeuille'] = $all_model->get_table_where('client', 'portefeuil', 1);
                $page_data['presta'] = $all_model->get_table('presta');
                return view('ajax/parametrages_divers/reseau_dedie_non_dedie/form', $page_data);
            break;
            case "liaison_medicament_pathologie":
                $page_data['bandeau'] = "Lier un médicament à une pathologie.";
                $page_data['medicaments'] = $all_model->get_table('pharmaprod');
                return view('ajax/parametrages_divers/lier_medicament_pathologie/form', $page_data);
            break;
            case "ajouter_medecin":
                $page_data['bandeau'] = "Ajouter un médecin.";
                $page_data['presta'] = $all_model->get_table('presta');
                $page_data['profil'] = $all_model->get_table('profile');
                return view('ajax/parametrages_divers/ajouter_medecin/form', $page_data);
            break;
            case "ajouter_medecin_duplique":
                $page_data['bandeau'] = "Ajouter un médecin (Page dupliquée).";
                $page_data['presta'] = $all_model->get_table('presta');
                $page_data['profil'] = $all_model->get_table('profile');
                return view('ajax/parametrages_divers/ajouter_medecin_duplique/form', $page_data);
            break;
            case "prime_adherents":
                $page_data['bandeau'] = "Prime des adhérents";
                // Fournir la liste des clients et commerciaux pour les selects
                $page_data['clients'] = $all_model->get_table('client');
                $page_data['commerciaux'] = $all_model->get_table('commerciaux');
                return view('ajax/parametrages_divers/prime_adherents/form', $page_data);
            break;
            case "prime_adherents_list":

                $request = request();
                $client_id = $request->input('client_id');
                $commercial_id = $request->input('commercial_id'); // a.codcom
                $year = $request->input('year');

                // Requête de base
                $sql = "
                    SELECT
                        a.numfam,
                        a.primbase,
                        a.datadh,
                        a.matricule,
                        a.nomassure,
                        a.suspendu,
                        a.retire,
                        a.datesuspend,
                        c.numcli AS client_numcli,
                        c.nomcli AS client_nomcli
                    FROM adherent a
                    INNER JOIN police p ON a.polrempl = p.polrempl
                    INNER JOIN client c ON p.numcli = c.numcli
                    WHERE a.suspendu = 0
                    AND a.retire = 0

                ";

                $bindings = [];

                // Filtre client
                if (!empty($client_id)) {
                    $sql .= " AND c.numcli = ?";
                    $bindings[] = $client_id;
                }

                // Filtre commercial
                if (!empty($commercial_id)) {
                    $sql .= " AND a.codcom = ?";
                    $bindings[] = $commercial_id;
                }

                // Filtre année
                if (!empty($year)) {
                    $sql .= " AND YEAR(a.datadh) = ?";
                    $bindings[] = $year;
                }

                // Tri
                $sql .= " ORDER BY a.numfam ASC";

                // Exécution
                $adherents = DB::select($sql, $bindings);

                return response()->json([
                    'success' => true,
                    'adherents' => $adherents
                ]);

            break;

            case "autoriser_medicament_page":
                $page_data['bandeau'] = "Autoriser médicament non remboursé";
                return view('ajax.parametrages_divers.pages.autoriser_medicament', $page_data);
            break;

            case "adherents_commerciaux_page":
                $page_data['bandeau'] = "Adhérents par Commerciaux";
                $page_data['clients'] = $all_model->get_table('client');
                return view('ajax.parametrages_divers.pages.adherents_commerciaux', $page_data);
            break;

            case "plafonds_pharmacies_page":
                $page_data['bandeau'] = "Gestion des plafonds pharmacies";
                return view('ajax.parametrages_divers.pages.plafonds_pharmacies', $page_data);
            break;

            case "adherents_police_page":
                $page_data['bandeau'] = "Adhérents par Police";
                $page_data['polices'] = DB::table('police as p')
                    ->leftJoin('client as c', 'c.numcli', '=', 'p.numcli')
                    ->select('p.polrempl', 'p.numcli', 'c.nomcli')
                    ->orderBy('p.polrempl')
                    ->get();
                return view('ajax.parametrages_divers.pages.adherents_police', $page_data);
            break;

            case "distributeur_sms_page":
                $page_data['bandeau'] = "Gestion des Distributeurs SMS";
                return view('ajax.parametrages_divers.pages.distributeur_sms', $page_data);
            break;

            case "ajouter_medecin_clinique":
                $page_data['bandeau'] = "Ajouter un médecin.";
                $page_data['presta'] = $all_model->get_table('presta');
                $page_data['profil'] = $all_model->get_table('profile');
                return view('ajax/parametrages_divers/ajouter_medecin_clinique/form', $page_data);
            break;
            case "importer_medecins":
                $page_data['bandeau'] = "Importer des médecins.";
                $page_data['presta'] = $all_model->get_table('presta');
                return view('ajax/parametrages_divers/importer_medecins/form', $page_data);
            break;
            case "import_pharmacies_garde":
                $page_data['bandeau'] = "Import des pharmacies de garde (nouvelle page)";
                return view('pharmacies_garde.import2', $page_data);
            break;

            case "pharmacie_garde":
                // Afficher la page moderne d'import pharmacies de garde
                return view('pharmacies_garde.import');
            break;
            case "liste_medecins":
                $page_data['bandeau'] = "Listes des médecins.";
                $page_data['presta'] = $all_model->get_table('presta');
                $page_data['profil'] = $all_model->get_table('profile');
                return view('ajax/parametrages_divers/listes_medecins/form', $page_data);
            break;
            case "liste_medecins_simple":
                $page_data['bandeau'] = "Liste simple des médecins par prestataire.";
                $page_data['presta'] = $all_model->get_table('presta');
                return view('ajax/parametrages_divers/liste_medecins/form_simple', $page_data);
            break;
            case "annule_facturation_mensuelle":
                $page_data['bandeau'] = "Annulation de facturation mensuelle.";
                $page_data['presta'] = $all_model->get_table('presta');
                return view('ajax/parametrages_divers/annule_facturation_mensuelle/form', $page_data);
            break;
            case "autoriser_plafond_pharmacie":
                $page_data['bandeau'] = "Autoriser +30.000 F en pharmacie";
                $page_data['presta'] = $all_model->get_table('presta');
                $page_data['profil'] = $all_model->get_table('profile');
                return view('ajax/parametrages_divers/autoriser_plafond_pharmacie/form', $page_data);
            break;
            case "reinitiliser_mdp":
                $page_data['bandeau'] = "Réinitialiser un compte d'utilisateur.";
                $page_data['presta'] = $all_model->get_table('presta');
                // Liste des utilisateurs pour l'affichage dans le tableau de réinitialisation
                $page_data['utilisateurs'] = $all_model->get_table('user');
                // Mapping codpresta -> nompresta pour affichage dans le tableau
                $page_data['presta_map'] = $page_data['presta']->pluck('nompresta', 'codpresta');
                return view('ajax/parametrages_divers/utilisateurs/form_reinitialise_mdp', $page_data);
            break;
            case "ajouter_montants_radios":
                $page_data['bandeau'] = "Ajouter des montants de radios.";
                return view('ajax/parametrages_divers/ajouter_montants_radios/form', $page_data);
            break;
            case "autoriser_des_bons":
                $page_data['bandeau'] = "Autoriser des bons.";
                $page_data['presta'] = $all_model->get_table('presta');
                $page_data['garanties'] = $all_model->get_table_where('garantie', 'pratique', 1) ;
                return view('ajax/parametrages_divers/autoriser_bons/form', $page_data);
            break;
            case "creer_prestataire":
                $page_data['bandeau'] = "Créer un prestataire.";
                $page_data['presta'] = $all_model->get_table('presta');
                $page_data['ville'] = $all_model->get_table('ville');
                $page_data['commune'] = $all_model->get_table('commune');
                return view('ajax/parametrages_divers/creer_prestataire/form', $page_data);
            break;
            case "configuration_taux_remboursement":
                $page_data['bandeau'] = "Configuration des taux de remboursement.";
                return view('ajax/parametrages_divers/configuration_taux_remboursement/form', $page_data);
            break;
            case "configuration_alertes_seuils":
                $page_data['bandeau'] = "Configuration des alertes et seuils.";
                return view('ajax/parametrages_divers/configuration_alertes_seuils/form', $page_data);
            break;
            case "gestion_periodes_carence":
                $page_data['bandeau'] = "Gestion des périodes de carence.";
                return view('ajax/parametrages_divers/gestion_periodes_carence/form', $page_data);
            break;
            case "logs_audit_trail":
                $page_data['bandeau'] = "Logs et audit trail.";
                return view('ajax/parametrages_divers/logs_audit_trail/form', $page_data);
            break;
            case "verification_optique":
                $page_data['bandeau'] = "Vérifier la dernière prise de lunettes / Vérifier si un opticien est actif / Imprimer le code de validation optique d'un assuré.";
                $page_data['presta'] = $all_model->get_table('presta');
                return view('ajax/parametrages_divers/verification_optique/form', $page_data);
            break;
            case "modifier_bon":
                $page_data['bandeau'] = "Modifier un bon";
                $page_data['donnees_presta'] = $all_model->get_table('presta');
                $page_data['rattrapageDeBon'] = 'non';
                $page_data['numero_bon_modification'] = $id;
                return view('ajax/pharmacie/modifier_bon/form', $page_data);
            break;
            case "rattrapage_bon":
                $page_data['bandeau'] = "Rattraper un bon";
                $page_data['donnees_presta'] = $all_model->get_table('presta');
                $page_data['rattrapageDeBon'] = 'oui';
                return view('ajax/pharmacie/rattraper_bon/form', $page_data);
            break;
            case "supprimer_bon_pharmacie":
                $page_data['bandeau'] = "Supprimer un bon";
                $page_data['donnees_presta'] = $all_model->get_table('presta');
                return view('ajax/pharmacie/supprimer_bon/form', $page_data);
            break;
            case "voir_bon_supprime_pharmacie":
                $table = 'medicservis_supprime';
                $id_name = 'codpresta';
                $id = $codpresta;
                $page_data['bandeau'] = "Liste des bons supprimés";
                $page_data['donnees_presta'] = $all_model->get_table('presta');
                $page_data['bons'] = $all_model->get_table_where($table, $id_name, $id);
                $cacheKey = "appelle_page:voir_bon_supprime_pharmacie:".$codpresta;
                $html = Cache::remember($cacheKey, 30, function() use ($page_data) {
                    return view('ajax/pharmacie/supprimer_bon/bons_supprime_list', $page_data)->render();
                });
                return response($html);
            break;

            # LES ACTIONS DU SIEGE
            case "reception_factures_box":
                $page_data['bandeau'] = "Réceptionner les factures au rez-de-chaussée";
                $page_data['presta'] = $all_model->get_table('presta');
                return view('ajax/_siege/reception_factures_box/form', $page_data);
            break;
            case "procedure_souscription":
                $page_data['bandeau'] = "Créer un nouveau client, créer une police, créer un produit, faire des incorporations familiales";
                $page_data['compagnie'] = $all_model->get_table('compagnie');
                $page_data['commerciaux'] = $all_model->get_table('commerciaux');
                Session::forget('infos_client_en_memoire');
                Session::forget('infos_police_en_memoire');
                return view('ajax/_siege/service_production/procedure_souscription/form', $page_data);
            break;
            case "gestion_familles":
                $page_data['bandeau'] = "Créer de nouvelles familles, rechercher des membres d'une famille existante";
                $page_data['page'] = "rechercher_assure";
                $page_data['client_portefeuille'] = $all_model->get_table_where('client', 'portefeuil', 1);
                return view('ajax/_siege/service_production/gestion_familles/form', $page_data);
            break;
            case "form_creation_nouvelle_famille":
                $page_data['bandeau'] = "Créer une nouvelle famille";
                $page_data['infos_du_client'] = $all_model->infos_du_client($id);
                $page_data['commerciaux'] = $all_model->get_table('commerciaux');
                $page_data['villes'] = DB::table('ville')->orderBy('nomville')->get();
                $page_data['banques'] = $all_model->get_table('banque');
                $page_data['pathologie'] = $all_model->get_table('pathologie');
                $page_data['produits'] = $all_model->get_table_where('produit', 'numcli', $id);
                $page_data['produits_confort'] = $all_model->les_produits_confort('produits_confort');
                return view('ajax/_siege/service_production/gestion_familles/form_creation_nouvelle_famille', $page_data);
            break;
            case "rechercher_assure":
                $page_data['bandeau'] = "Rechercher un assuré";
                $page_data['page'] = "rechercher_assure";
                return view('ajax/_siege/service_production/gestion_familles/form_recherche_assure', $page_data);
            break;
            case "collage_photo":
                $page_data['bandeau'] = "Coller ou remplacer la photo d'un assuré";
                $page_data['page'] = "collage_photo";
                return view('ajax/_siege/service_production/gestion_familles/form_recherche_assure', $page_data);
            break;
            /************** ************************/
            case "analyse_radio_bureau_direct":
                $page_data['bandeau'] = "Valider une demande d'analyse ou de radio <strong><span class='badge rounded-pill bg-danger'>en bureau direct</span></strong>" ?? "";
                $page_data['menu'] = "analyse_radio_bureau_direct" ?? "";
                return view('ajax/formulaires_universels/verification_matricule', $page_data);
            break;
            case "rapports_et_statistiques":
                $page_data['bandeau'] = "Imprimer les rapports et les états statistiques.";
                return view('ajax/rapports_statistiques/form', $page_data);
            break;
            case "etat_client":
                $page_data['bandeau'] = "Rapport d'État Client";
                $page_data['clients'] = $all_model->get_table('client');
                return view('ajax/etat_client/form', $page_data);
            break;
            case "etat_client_generer":
                $request = request();
                $request->validate([
                    'client_id' => 'required|exists:client,numcli',
                    'date_debut' => 'required|date',
                    'date_fin' => 'required|date'
                ]);

                $client_id = $request->client_id;
                $date_debut = $request->date_debut;
                $date_fin = $request->date_fin;

                // Récupérer les informations du client
                $client = $all_model->get_fullrow('client', 'numcli', $client_id);

                // Récupérer toutes les données pour le r   apport
                $donnees = $this->recupererDonneesRapport($all_model, $client_id, $date_debut, $date_fin);

                // Retourner la vue d'aperçu
                return view('etat_client.apercu', compact('client', 'donnees', 'date_debut', 'date_fin'));
            break;
            case "etat_client_apercu":
                $request = request();
                $request->validate([
                    'client_id' => 'required|exists:client,numcli',
                    'date_debut' => 'required|date',
                    'date_fin' => 'required|date'
                ]);

                $client_id = $request->client_id;
                $date_debut = $request->date_debut;
                $date_fin = $request->date_fin;

                // Récupérer les informations du client
                $client = $all_model->get_fullrow('client', 'numcli', $client_id);

                // Récupérer toutes les données pour le rapport
                $donnees = $this->recupererDonneesRapport($all_model, $client_id, $date_debut, $date_fin);

                // Retourner la vue d'aperçu
                return view('etat_client.apercu', compact('client', 'donnees', 'date_debut', 'date_fin'));
            break;
            case "gestion_bons_analyse":
                $request = request();
                $date_debut = $request->input('date_debut');
                $date_fin = $request->input('date_fin');
                $prelevement = $request->input('prelevement');
                $page = $request->input('page', 1);
                $items_per_page = $request->input('items_per_page', 20);
                $offset = ($page - 1) * $items_per_page;

                // Construction de la requête de base
                $query = DB::table('bondanalyse')
                    ->leftJoin('adherent', 'bondanalyse.matricule', '=', 'adherent.matricule')
                    ->leftJoin('presta', 'bondanalyse.codpresta', '=', 'presta.codpresta')
                    ->select([
                        'bondanalyse.numbonanal',
                        'bondanalyse.datebon',
                        'bondanalyse.matricule',
                        'bondanalyse.libaffection',
                        'bondanalyse.prelevement',
                        'bondanalyse.montant_brut',
                        'adherent.nomassure',
                        'presta.nompresta'
                    ])
                    ->where('bondanalyse.annule', 0)
                    ->whereBetween('bondanalyse.datebon', [$date_debut, $date_fin]);

                // Filtre par statut de prélèvement si spécifié
                if ($prelevement !== null && $prelevement !== '') {
                    $query->where('bondanalyse.prelevement', $prelevement);
                }

                // Compter le total
                $total = $query->count();

                // Récupérer les bons avec pagination
                $bons = $query->orderBy('bondanalyse.datebon', 'desc')
                    ->orderBy('bondanalyse.numbonanal', 'desc')
                    ->offset($offset)
                    ->limit($items_per_page)
                    ->get();

                return response()->json([
                    'success' => true,
                    'bons' => $bons,
                    'total' => $total,
                    'page' => $page,
                    'items_per_page' => $items_per_page,
                    'total_pages' => ceil($total / $items_per_page)
                ]);
            break;
            case "mise_a_jour_prelevement":
                $request = request();
                $numbonanal = $request->input('numbonanal');
                $prelevement = $request->input('prelevement');

                if ($prelevement === null || $prelevement === '') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Statut de prélèvement invalide'
                    ], 400);
                }

                // Vérifier que le bon existe
                $bon = DB::table('bondanalyse')
                    ->where('numbonanal', $numbonanal)
                    ->where('annule', 0)
                    ->first();

                if (!$bon) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bon d\'analyse non trouvé'
                    ], 404);
                }

                if ((string) ($bon->prelevement ?? '') === (string) $prelevement) {
                    $action = $prelevement == 1 ? 'activé' : 'désactivé';
                    return response()->json([
                        'success' => true,
                        'message' => "Le prélèvement est déjà {$action} pour le bon {$numbonanal}",
                        'numbonanal' => $numbonanal,
                        'prelevement' => $prelevement
                    ]);
                }

                // Mettre à jour le prélèvement
                $updated = DB::table('bondanalyse')
                    ->where('numbonanal', $numbonanal)
                    ->update([
                        'prelevement' => $prelevement
                    ]);

                if ($updated) {
                    $action = $prelevement == 1 ? 'activé' : 'désactivé';
                    return response()->json([
                        'success' => true,
                        'message' => "Le prélèvement a été {$action} avec succès pour le bon {$numbonanal}",
                        'numbonanal' => $numbonanal,
                        'prelevement' => $prelevement
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Aucune modification effectuée'
                    ], 400);
                }
            break;
            case "modifier_b_z_montant":
                $request = request();
                $numdetailanal = $request->input('numdetailanal');
                $nouveau_montant = $request->input('nouveau_montant');
                $type_montant = $request->input('type_montant'); // 'souscrit' ou 'applique'

                // Vérifier que le détail existe
                $detail = DB::table('detailanal')
                    ->where('numdetailanal', $numdetailanal)
                    ->first();

                if (!$detail) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Détail d\'analyse non trouvé'
                    ], 404);
                }

                // Valider le montant
                if (!is_numeric($nouveau_montant) || $nouveau_montant < 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Le montant doit être un nombre positif'
                    ], 400);
                }

                // Déterminer le champ à mettre à jour
                $champ = $type_montant === 'souscrit' ? 'valeur_b_z_montant_souscrit' : 'valeur_b_z_montant_applique';

                // Si aucune modification effective, retourner un succès explicite
                if ((string) $detail->$champ === (string) $nouveau_montant) {
                    $type_texte = $type_montant === 'souscrit' ? 'souscrit' : 'appliqué';
                    return response()->json([
                        'success' => true,
                        'message' => "Le montant {$type_texte} est inchangé pour le détail {$numdetailanal}",
                        'numdetailanal' => $numdetailanal,
                        'nouveau_montant' => $nouveau_montant,
                        'type_montant' => $type_montant
                    ]);
                }

                // Mettre à jour le montant
                $updated = DB::table('detailanal')
                    ->where('numdetailanal', $numdetailanal)
                    ->update([
                        $champ => $nouveau_montant
                    ]);

                if ($updated) {
                    $type_texte = $type_montant === 'souscrit' ? 'souscrit' : 'appliqué';
                    return response()->json([
                        'success' => true,
                        'message' => "Le montant {$type_texte} a été modifié avec succès pour le détail {$numdetailanal}",
                        'numdetailanal' => $numdetailanal,
                        'nouveau_montant' => $nouveau_montant,
                        'type_montant' => $type_montant
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Aucune modification effectuée'
                    ], 400);
                }
            break;
            case "edition_cartes":
                $page_data['bandeau'] = "Impression des cartes d'assurance";
                return view('ajax/_siege/gestion_cartes/form_edition_cartes', $page_data);
            break;
            case "edition_cartes_moderne":
                $page_data['bandeau'] = "Impression des nouvelles cartes d'assurance";
                return view('ajax/_siege/gestion_cartes/form_edition_cartes_moderne', $page_data);
            break;
            case "edition_cheque":
                $page_data['prestataires'] = $all_model->get_table('presta');
                $page_data['banques'] = $all_model->get_table('banque');
                $page_data['bandeau'] = "Impression de chèque";
                return view('ajax/_siege/gestion_des_cheques/form_edition_cheques', $page_data);
            break;
            case "reglement_factures":
                $page_data['prestataires'] = $all_model->get_table('presta');
                $page_data['compagnies'] = $all_model->get_table('compagnie');
                $page_data['mois'] = '';
                $page_data['annee'] = '';
                $page_data['bandeau'] = "Règlement des factures";
                return view('ajax/_siege/gestion_des_cheques/form_reglement_factures', $page_data);
            break;
            case "edition_badges":
                $page_data['bandeau'] = "Impression des badges";
                return view('ajax/_siege/gestion_cartes/form_edition_badges', $page_data);
            break;
            /**************FIN  ************************/
            case "facture_societe_privee":
                $page_data['bandeau'] = "Etablir la facture d'une société privée";
                $page_data['page'] = "rechercher_assure";
                $page_data['client_portefeuille'] = $all_model->get_table_where('client', 'portefeuil', 1);
                $page_data['sousclients'] = $all_model->get_table('sousclients');
                return view('ajax/_siege/service_production/factures_societes/form', $page_data);
            break;
            case "recherche_facture":
                $page_data['bandeau'] = "Rechercher une facture";
                $page_data['page'] = "recherche_facture";
                $page_data['client_portefeuille'] = $all_model->get_table_where('client', 'portefeuil', 1);
                $page_data['sousclients'] = $all_model->get_table('sousclients');
                return view('ajax/_siege/service_production/factures_societes/form_recherche_facture', $page_data);
            break;
            case "liste_sous_societes":
                $page_data['bandeau'] = "Gérer les sous-sociétés";
                $page_data['page'] = "liste_sous_societes";
                $page_data['client_portefeuille'] = $all_model->get_table_where('client', 'portefeuil', 1);
                return view('ajax/_siege/service_production/factures_societes/form_gestion_sous_societes', $page_data);
            break;
            case "point_factures_societes_privees":
                $page_data['bandeau'] = "Point des factures";
                $page_data['page'] = "recherche_facture";
                $page_data['client_portefeuille'] = $all_model->get_table_where('client', 'portefeuil', 1);
                $page_data['sousclients'] = $all_model->get_table('sousclients');
                return view('ajax/_siege/service_production/factures_societes/form_point_facture_societe_privee', $page_data);
            break;
            case "encaissements":
                // Caisse sans ouverture ni fermeture : entrées, sorties, journal, fonds maladie
                return app(\App\Http\Controllers\CaisseController::class)->page('Gestion Caisse', (string) $background);
            break;
            case "edition_etats_comptabilite":
                $page_data['bandeau'] = "Editer des états de la comptabilité";
                $page_data['client'] = $all_model->get_table('client');
                $page_data['sousclients'] = $all_model->get_table('sousclients');
                return view('ajax/_siege/service_comptabilite/etats/_form', $page_data);
            break;
            case "archiver_document":
                $page_data['bandeau'] = "Effectuer un archivage électronique";
                $page_data['banque'] = $all_model->get_table('banque');
                return view('ajax/_siege/archivage/archiver_document/form', $page_data);
            break;
            case "emprunter_document":
                $page_data['bandeau'] = "Emprunter un document";
                $page_data['utilisateurs_siege'] = $all_model->get_users_siege();
                return view('ajax/_siege/archivage/emprunter_document/form', $page_data);
            break;
            case "lot_rangement":
                $page_data['bandeau'] = "Lot de rangement";
                $page_data['type_rangement'] = $all_model->get_table('typerangement');
                return view('ajax/_siege/archivage/lot_rangement/form', $page_data);
            break;
            case "afficher_liste_emprunts_documents":
                $page_data['bandeau'] = "Afficher la liste des documents empruntés";
                $page_data['documents_empruntes'] = $all_model->get_table('emprunt_doc');
                return view('ajax/_siege/archivage/emprunter_document/tableau_documents_empruntes', $page_data);
            break;
            case "validation_commissions":
                $page_data['bandeau'] = "Validation des commissions";
                $page_data['commerciaux'] = $all_model->get_table('commerciaux');
                $page_data['branches'] = $all_model->get_table('branche');
                $page_data['client'] = $all_model->get_table('client');
                return view('ajax/_siege/service_comptabilite/commissions/form', $page_data);
            break;
            case "paiement_commissions":
                $page_data['bandeau'] = "Paiement des commissions";
                $page_data['commerciaux'] = $all_model->get_table('commerciaux');
                $page_data['infos_ouverture_fermeture_caisse'] = $all_model->get_table_where('caisse', 'datecaisse', date('Y-m-d'));
                $page_data['operations_commissions'] = $all_model->recherche_operations_commissions();
                $page_data['banques'] = $all_model->get_table('banque');
                $page_data['numero_operation'] = $background;
                return view('ajax/_siege/service_comptabilite/commissions/form_paiement_commissions', $page_data);
            break;
            case "reglement_facture":
                $page_data['bandeau'] = "Effectuer un règlement de factures d'un prestataire";
                $page_data['presta'] = DB::table('presta')->where('codpresta', '!=', RemboursementIndividuel::CODPRESTA)->get() /* SINDIV : page Remboursement individuel */;
                $page_data['compagnie'] = $all_model->get_table('compagnie');
                return view('ajax/_siege/service_reglement/reglement_facture/form', $page_data);
            break;
            case "remise_cheque":
                $page_data['bandeau'] = "Effectuer ou modifier une remise de chèque";
                $page_data['banque'] = $all_model->get_table('banque');
                return view('ajax/_siege/service_reglement/remise_cheque/form', $page_data);
            break;
            case "cheques_en_instance":
                $page_data['bandeau'] = "Rechercher les chèques en instance pour un prestataire";
                $page_data['presta'] = $all_model->get_table('presta');
                return view('ajax/_siege/service_reglement/cheques_en_instance/form', $page_data);
            break;
            case "alerter_prestataire_cheque_disponible":
                $page_data['bandeau'] = "Alerter un prestataire pour la disponibilité d'un chèque";
                $page_data['presta'] = $all_model->get_table('presta');
                return view('ajax/_siege/service_reglement/alerter_prestataire_cheque_disponible/form', $page_data);
            break;
            case "procuration":
                $page_data['bandeau'] = "Gestion des procurations.";
                $page_data['presta'] = $all_model->get_table('presta');
                return view('ajax/_siege/service_reglement/procuration/form', $page_data);
            break;
            case "points_global_des_cheques":
                $page_data['bandeau'] = "Point global des chèques";
                return view('ajax/_siege/service_reglement/point_global_cheques/form', $page_data);
            break;
            case "reception_factures_systeme":
                $page_data['bandeau'] = "Réception des factures systèmes";
                // $page_data['banque'] = $all_model->get_table('banque');
                // $page_data['presta'] = $all_model->get_table('presta');
                return view('ajax/_siege/service_sinistre/reception_factures/form', $page_data);
            break;
            case "saisie_des_factures_manuelles":
                $page_data['bandeau'] = "Réception et saisie des factures manuelles";
                $page_data['presta'] = DB::table('presta')->where('codpresta', '!=', RemboursementIndividuel::CODPRESTA)->get() /* SINDIV : page Remboursement individuel */;
                return view('ajax/_siege/service_sinistre/factures_manuelles/form', $page_data);
            break;
            case "remboursement_individuel":
                return (new RemboursementIndividuelController())->page("Remboursement individuel");
            break;
            case "saisie_des_bons":
                $page_data['bandeau'] = "Saisie et modification des bons";
                $page_data['presta'] = DB::table('presta')->where('codpresta', '!=', RemboursementIndividuel::CODPRESTA)->get() /* SINDIV : page Remboursement individuel */;
                return view('ajax/_siege/service_sinistre/saisir_bon/form', $page_data);
            break;
            case "cheques_reedites":
                $page_data['bandeau'] = "Rechercher un chèque qui a été réédité ou rééditer un chèque";
                $page_data['banque'] = $all_model->get_table('banque');
                return view('ajax/_siege/service_reglement/cheques_reedites/form', $page_data);
            break;
            case "validation_factures":
                $page_data['bandeau'] = "Validation ou modification des factures déjà saisies";
                return view('ajax/_siege/service_sinistre/valider_facture/form', $page_data);
            break;
            case "annuler_validation_facture":
                $page_data['bandeau'] = "Annuler des factures déjà validées";
                return view('ajax/_siege/service_sinistre/annuler_factures_validees/form', $page_data);
            break;
            case "edition_quittance":
                $page_data['bandeau'] = "Edition de quittance pour règlement";
                return view('ajax/_siege/service_sinistre/edition_quittance_reglement/form', $page_data);
            break;
            case "bordereau_de_paie":
                $page_data['bandeau'] = "Imprimer le bordeareau de paie";
                $page_data['presta'] = DB::table('presta')->where('codpresta', '!=', RemboursementIndividuel::CODPRESTA)->orderBy('nompresta')->get(['codpresta', 'nompresta']);
                return view('ajax/_siege/service_sinistre/edition_bordereau_paie/form', $page_data);
            break;
            case "remise_cartes":
                $page_data['bandeau'] = "Remise de cartes";
                return view('ajax/_siege/gestion_cartes/form_remise_cartes', $page_data);
            break;
            case "factures_deposes":
                $page_data['bandeau'] = "Voir les factures deposes";
                // $page_data['utilisateurs'] = $all_model->get_table_where('user', 'user_codpresta', 1);
                $page_data['utilisateurs'] = $all_model->get_user_sinistre();
                return view('ajax/factures_deposes/form', $page_data);
            break;
            case "registre_remise_cartes":
                $page_data['bandeau'] = "Registre de remise de cartes";

                $items_per_page = 20;
                $current_page   = max(1, (int)$req->input('page_num', 1));
                $search         = trim($req->input('search', ''));
                $date_filter    = trim($req->input('date', ''));
                $famille_filter = trim($req->input('famille', ''));
                $numcart_filter = trim($req->input('numcart', ''));

                // WHERE dynamique
                $where      = "WHERE a.dateremisecarte IS NOT NULL AND a.dateremisecarte != ''";
                $bindings   = [];

                if (!empty($search)) {
                    $where .= " AND (
                        LOWER(a.nomassure) LIKE :search1
                        OR LOWER(a.matricule) LIKE :search2
                        OR LOWER(a.numfam)    LIKE :search3
                        OR LOWER(a.numcart)   LIKE :search4
                    )";
                    $s = '%' . strtolower($search) . '%';
                    $bindings['search1'] = $s;
                    $bindings['search2'] = $s;
                    $bindings['search3'] = $s;
                    $bindings['search4'] = $s;
                }

                if (!empty($date_filter)) {
                    $where .= " AND a.dateremisecarte = :date";
                    $bindings['date'] = $date_filter;
                }

                if (!empty($famille_filter)) {
                    $where .= " AND a.numfam LIKE :famille";
                    $bindings['famille'] = '%' . $famille_filter . '%';
                }

                if (!empty($numcart_filter)) {
                    $where .= " AND a.numcart LIKE :numcart";
                    $bindings['numcart'] = '%' . $numcart_filter . '%';
                }

                // Total pour la pagination
                $total = DB::selectOne("SELECT COUNT(*) as total FROM adherent a $where", $bindings)->total;

                // Données paginées
                $offset  = ($current_page - 1) * $items_per_page;
                $sql     = "
                    SELECT a.dateremisecarte, a.numfam, a.matricule, a.numcart, a.nomassure
                    FROM adherent a
                    $where
                    ORDER BY a.dateremisecarte DESC, a.numfam ASC
                    LIMIT :limit OFFSET :offset
                ";
                $bindings['limit']  = $items_per_page;
                $bindings['offset'] = $offset;

                $remises     = DB::select($sql, $bindings);
                $total_pages = max(1, (int)ceil($total / $items_per_page));

                $page_data['remises']        = $remises;
                $page_data['current_page']   = $current_page;
                $page_data['total_pages']    = $total_pages;
                $page_data['total']          = $total;
                $page_data['items_per_page'] = $items_per_page;
                $page_data['search']         = $search;
                $page_data['date_filter']    = $date_filter;
                $page_data['famille_filter'] = $famille_filter;
                $page_data['numcart_filter'] = $numcart_filter;

                return view('ajax/_siege/gestion_cartes/form_registre_remise_cartes', $page_data);
            break;
            case "etat_cartes_editees":
                $page_data['bandeau'] = "Etat des cartes éditées";
                return view('ajax/_siege/gestion_cartes/form_critere_etat_cartes_editees', $page_data);
            break;
            case "detail_cartes_editees":
                $page_data['bandeau'] = "Etat du detail des cartes éditées";
                return view('ajax/_siege/gestion_cartes/form_critere_etat_detail_cartes_editees', $page_data);
            break;
            case "cartes_editees_du_jour":
                $page_data['bandeau'] = "Cartes éditées du jour";
                return view('ajax/_siege/gestion_cartes/cartes_editees_du_jour', $page_data);
            break;
            case "distribution_bon":
                $page_data['bandeau'] = "Distribution des bons";
                $page_data['donnees_site'] = $all_model->get_table('site');
                $page_data['donnees_presta'] = $all_model->get_liste_presta_sanitaire();
                return view('ajax/_siege/gestion_bons/form_distribution_bons', $page_data);
            break;
            case "connexion_prestataire":
                $page_data['bandeau'] = "Se connecter en tant qu'un prestataire";
                $page_data['presta'] = $all_model->get_table('presta');
                return view('ajax/connexion_prestataire/form', $page_data);
            break;
            case "php_my_admin":
                $page_data['bandeau'] = "Rechercher une valeur dans la base de données";
                $page_data['tables'] = $all_model->rechercher_toutes_les_tables_de_la_bd();
                return view('ajax/php_my_admin/form', $page_data);
            break;
            case "aller_prelevement":
                $page_data['bandeau'] = "Fichier aller prélèvement";
                $page_data['banque'] = $all_model->get_table('banque');
                return view('ajax/_siege/service_comptabilite/prelevements/_aller/form', $page_data);
            break;
            case "retour_prelevement":
                $page_data['bandeau'] = "Fichier retour prélèvement";
                $page_data['banque'] = $all_model->get_table('banque');
                return view('ajax/_siege/service_comptabilite/prelevements/_retour/form', $page_data);
            break;
            case "retours_prelevements_solde":
                $page_data['bandeau'] = "Retours prélèvements à la solde";
                return view('ajax/_siege/service_comptabilite/prelevements/retours_solde/form', $page_data);
            break;
            case "retours_banque":
                $page_data['bandeau'] = "Encaissements par banque";
                $page_data['banques'] = DB::table('banque')->orderBy('libbanq')->get();
                return view('ajax/_siege/service_comptabilite/prelevements/retours_banque/form', $page_data);
            break;
            case "commande_bons":
                $page_data['bandeau'] = "Commande de bons";
                $page_data['fournisseurs'] = $all_model->get_table('fournisseurbon');
                $page_data['type_bons'] = $all_model->get_table('typebon');

                if(empty($id)) {
                    $max_code = $all_model->get_max_id('commandebon', 'codecmde');
                    //recuperation du prefixe CO
                    $coupe='CO';
                    //recuperation des 3 chiffres
                    $chaine = $max_code;
                    //recuperation des 3 chiffres
                    preg_match_all('#[0-9]+#',$chaine,$extract);

                    $nombre = @$extract[0][0];
                    //dernier numero +1
                    $m1=$nombre +1 ;
                    $code=sprintf("%05d",$m1) ;
                    $numero=$coupe.$code;
                    $page_data['choix'] = 'INSERTION';
                    $page_data['m'] = date('Y-m-d');
                    $page_data['numero'] = $numero;
                    $page_data['numfrs'] = '';
                }else{
                    $commande_bon = $all_model->get_table_where('commandebon', 'codecmde', $id);
                    $page_data['choix'] = 'MODIFICATION';
                    $page_data['numfrs'] = $commande_bon[0]->numfrs;
                    $page_data['datecmde'] = $commande_bon[0]->datecmde;
                    $page_data['codecmde'] = $commande_bon[0]->codecmde;
                    $detail_commande = $all_model->get_table_where('detail_commande_bon', 'codecmde', $id);
                    $qtecmde = 0 ;
                    foreach ($detail_commande as $value) {
                        $qtecmde = $qtecmde + $value->qtetypbon ;
                    }

                    $page_data['qtecmde'] = $qtecmde;
                }


                $page_data['compteur'] = 0;
                return view('ajax/_siege/gestion_bons/form_commande_bons', $page_data);
            break;
            case "rechercher_factures":
                $page_data['bandeau'] = "Rechercher une facture déposée par un prestataire";
                return view('ajax/_siege/service_sinistre/rechercher_factures/form', $page_data);
            break;
            case "situation_prelevements":
                $page_data['bandeau'] = "Situation des prélèvement d'un assuré";
                $page_data['page'] = "situation_prelevements";
                return view('ajax/_siege/service_production/gestion_familles/form_recherche_assure', $page_data);
            break;
            case "livraison_bons":
                $page_data['bandeau'] = "Livraison de bons";
                $page_data['fournisseurs'] = $all_model->get_table('fournisseurbon');
                $page_data['type_bons'] = $all_model->get_table('typebon');

                $page_data['choix'] = '';


                if(!empty($id))
                {
                 $page_data['detail_commande'] = $all_model->get_commande_encours($id);

                 $page_data['numero_commande'] = $id;
                }
                else
                {
                    $page_data['numero_commande'] = 1;

                    $codcommande="";

                    $max_code = $all_model->get_max_id('commandebon', 'codecmde');

                    //recuperation du prefixe CO
                    $coupe='CO';

                    //recuperation des 3 chiffres
                    $chaine = $max_code;

                    //recuperation des 3 chiffres
                    preg_match_all('#[0-9]+#',$chaine,$extract);

                    $nombre = @$extract[0][0];

                    //dernier numero +1
                    $m1=$nombre +1 ;

                    $code=sprintf("%05d",$m1) ;

                    $numero=$coupe.$code;

                    $page_data['i'] = 1;

                    $page_data['numero'] = $numero;

                    $page_data['m'] = date('Y-m-d');

                    $page_data['codcommande'] = $max_code;

                    $page_data['typebon'] = $all_model->get_table('typebon');
                }

                return view('ajax/_siege/gestion_bons/form_livraison_bons', $page_data);
            break;
            case "approvisionner_site":
                $page_data['bandeau'] = "Approvisioner un site";
                $page_data['type_bons'] = $all_model->get_table('typebon');

                return view('ajax/_siege/gestion_bons/form_approvision_site', $page_data);
            break;
            case "bordereau_edition_cartes":
                $page_data['bandeau'] = "Borderau édition de cartes";
                return view('ajax/_siege/gestion_cartes/form_bordereau_edition_cartes', $page_data);
            break;
            case "visualiser_stocks":
                $page_data['bandeau'] = "Visualiser les stocks de bon";
                $page_data['sites'] = $all_model->get_table('site');

                if(!empty($id))
                {
                    $page_data['mvt_stk_bons'] = $all_model->get_stock_bon_site($id);

                    $page_data['code_site'] = $id ;

                    $page_data['visu_date'] = 1 ;

                }else{

                    $page_data['mvt_stk_bons'] = $all_model->get_table('mvt_stk_bons');

                    $page_data['visu_date'] = 2 ;

                    $page_data['code_site'] = '' ;
                }

                return view('ajax/_siege/gestion_bons/form_visualiser_stocks', $page_data);
            break;
            case "historique_consommation_assure":
                $page_data['bandeau'] = "Historique de consommation des assurés";
                return view('ajax/rapports_statistiques/formulaires/form_historique_conso_assure', $page_data);
            break;
            case "visualisation_sortie":
                $page_data['bandeau'] = "Visualisation des sorties de bons";
                $page_data['donnees_presta'] = $all_model->get_liste_presta_sanitaire();
                return view('ajax/_siege/gestion_bons/form_visualisation_sortie_bon', $page_data);
            break;
            case "liste_globale_assure":
                $page_data['bandeau'] = "Imprimer la liste globale des assurés.";
                $page_data['compagnies'] = $all_model->get_table('compagnie');
                $page_data['clients'] = $all_model->get_table_where('client', 'portefeuil', '1');
                return view('ajax/liste_globale_assure/form', $page_data);
            break;
            case "liste_reseau_de_soins":
                $page_data['bandeau'] = "Imprimer la liste du réseau de soins des assurés.";
                $page_data['compagnies'] = $all_model->get_table('compagnie');
                $page_data['clients'] = $all_model->get_table_where('client', 'portefeuil', '1');
                return view('ajax/liste_reseau_de_soins/form', $page_data);
            break;
            case "etats_statistiques":
                $page_data['bandeau'] = "Imprimer les états statistiques.";
                $page_data['garanties'] = $all_model->get_table('garantie');
                $page_data['typgaranties'] = $all_model->get_table('typgarantie');
                $page_data['pathologies'] = $all_model->get_table('pathologie');
                $page_data['compagnies'] = $all_model->get_table('compagnie');
                $page_data['clients'] = $all_model->get_table_where('client', 'portefeuil', '1');
                $page_data['prestataires'] = $all_model->get_table('presta');
                $page_data['compagnie'] = 1;
                return view('ajax/etats_statistiques/form', $page_data);
            break;
            case "edition_reseau_soins":
                $page_data['bandeau'] = "Imprimer le réseau de soins.";
                $page_data['client'] = $all_model->get_table('client');
                return view('ajax/parametrages_divers/imprimer_reseau_de_soins/form', $page_data);
            break;
            case "parametres_archivage":
                $page_data['bandeau'] = "Pramétrages de l'archivage.";
                return view('ajax/_siege/archivage/parametrages_archivage/form', $page_data);
            break;
            case "creation_agence_optique":
                $page_data['bandeau'] = "Imprimer le réseau de soins.";
                $page_data['client'] = $all_model->get_table('client');
                return view('ajax/parametrages_divers/imprimer_reseau_de_soins/form', $page_data);
            break;
            case "seuil_stock":
                $page_data['bandeau'] = "Vérifier un stock par seuil.";
                return view('ajax/_siege/service_production/seuil_stock/form', $page_data);
            break;
            case "assures_pathologie":
                $page_data['bandeau'] = "Tirer l'état des assurés ayant une pathologie chronique.";
                $page_data['client'] = $all_model->get_table('client');
                return view('ajax/_siege/service_production/assures_pathologies/form', $page_data);
            break;
            case "videos_tutoriels":
                $page_data['bandeau'] = "Vidéos de formation.";
                return view('ajax/videos_tuto/form', $page_data);
            break;
            case "lance_video":
                $page_data['bandeau'] = "Vidéos de formation.";
                return view('ajax/videos_tuto/frame_videos', $page_data);
            break;
            case "verifier_prescription":
                $page_data['bandeau'] = "Vérifier les médicaments prescrits sur un bon de consultation.";
                return view('ajax/verification_prescription/form', $page_data);
            break;
            case "ordonnances_a_renouveller":
                $page_data['bandeau'] = "Ordonnances à renouveller.";
                $donnees_renouvellement_prescription = $page_data['donnees_renouvellement_prescription'] = $all_model->donnees_renouvellement_prescription();
                // var_dump($donnees_renouvellement_prescription); exit;
                return view('ajax/renouvellement_prescriptions/form', $page_data);
            break;
            case "sessions_utilisateurs":
                $page_data['bandeau'] = "Liste des sessions des utilisateurs.";
                $page_data['donnees_sessions'] = $all_model->donnees_sessions_utilisateurs();
                return view('ajax/parametrages_divers/sessions_utilisateurs/form', $page_data);
            break;
            case "liste_medecins":
                $page_data['bandeau'] = "Liste des medecins.";

                $page_data['listes_medecins'] = $all_model->listes_medecins();
                return view('ajax/parametrages_divers/liste_medecins/form', $page_data);
            break;
            case "user_validation_sinistre":
                $page_data['bandeau'] = "Voir les validations effectuées par les agents du sinistre";
                // $page_data['utilisateurs'] = $all_model->get_table_where('user', 'user_codpresta', 1);
                $page_data['utilisateurs'] = $all_model->get_user_sinistre();
                return view('ajax/user_valide_sinistre/form', $page_data);
            break;
            case "etat_cartes_adherents":
                $page_data['bandeau'] = "Etat des cartes des adhérents.";
                // Test avec des données statiques pour diagnostiquer
                $page_data['adherents'] = collect([
                    (object)['matricule' => 'TEST001', 'nomassure' => 'Test Nom', 'prenoms' => 'Test Prénom', 'carte' => 1, 'dateditioncarte' => '2024-01-01']
                ]);
                return view('ajax._siege.gestion_cartes.etat_cartes_adherents', $page_data);
            break;
            case "nombre_beneficiaires_par_filiation_par_produit":
                $all_model = new \App\Models\All_model();
                $resultats = $all_model->get_nombre_beneficiaires_par_filiation_par_produit();

                // Préparer les données pour l'affichage
                $donnees_groupes = [];
                foreach ($resultats as $resultat) {
                    $filiation = $resultat->libfiliation;
                    $produit = $resultat->libprod;
                    $nombre = $resultat->nombre_beneficiaires;

                    if (!isset($donnees_groupes[$filiation])) {
                        $donnees_groupes[$filiation] = [];
                    }

                    $donnees_groupes[$filiation][$produit] = $nombre;
                }

                $bandeau = "Nombre de bénéficiaires par filiation par produit";
                return view('ajax.rapports_statistiques.nombre_beneficiaires_par_filiation_par_produit', compact('donnees_groupes', 'resultats', 'bandeau'));
            break;
        }

    }
    public function imprimer_bordereau_reception(Request $req, $numregle)
    {
        $all_model = new All_model();
        $page_data['titre'] = "BORDEREAU RECAPUTILATIF DES FACTURES";
        $page_data['numero_reglement'] = $numregle;

        # DESERIALISATION DE L'OBJET RECUPERE
        $page_data['sinistres'] = unserialize(Session::get('sinistres'));

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_sinistre/etat_bordereau/bordereau_de_reception', $page_data)->setPaper('a4', 'landscape');
        return $pdf->stream('Bordereau de facturation mensuelle reçu.pdf');
    }

    public function affiche_recherche_factures_systeme(Request $req)
    {
        $all_model = new All_model();
        $page_data['numregle'] = $numregle = $req->input('numregle') ?? "";

        # CHARGEMENT DE LA VUE
        $page_data['sinistres'] = $sinistres = $all_model->get_reception_factures_systeme($numregle);

        # FACTURES DU PORTAIL : EN-TETE DE FACTURE, BONS FACTURES ET STATUT PAR LIGNE
        $traitement = new TraitementFacturesSinistre();
        $page_data['nouveau_circuit'] = $traitement->est_nouveau_circuit($numregle);
        $page_data['lignes_portail'] = $page_data['nouveau_circuit'] ? $traitement->lignes_du_reglement($numregle)->keyBy('numrecep') : collect();

        if(count($sinistres) > 0)
        {
            # SERIALISATION DES DONNEES DE SINISTRE ET MISE EN SESSION
            Session::put('sinistres', serialize($sinistres));

            $page_data['codpresta'] = $page_data['sinistres'][0]->codpresta;
            $page_data['medecins'] = $all_model->get_table_where('medecin','codpresta','1');
            $deja_traite = $page_data['nouveau_circuit']
                ? collect($sinistres)->every(fn ($s) => (int) $s->traite === 1)   // portail : toutes les lignes
                : $page_data['sinistres'][0]->traite == 1;                        // ancien circuit : inchangé
            if($deja_traite)
            {
                return 'traite';
            }else{
                return view('ajax/_siege/service_sinistre/reception_factures/resultat_recherche', $page_data);
            }
        }else{
            return 'erreur';
        }
    }

    public function commencer_saisie_factures_manuelles(Request $req)
    {
        $all_model = new All_model();
        if (trim((string) $req->input('codpresta')) === RemboursementIndividuel::CODPRESTA) {
            return '<input type="hidden" id="status" value="erreur"><input type="hidden" id="message" value="Les remboursements individuels se traitent dans la page « Remboursement individuel ».">';
        }
        $codpresta = $req->input('codpresta') ?? "";

        # CHARGEMENT DE LA VUE
        $page_data['codpresta'] = $codpresta;
        $page_data['presta'] = $all_model->get_table_where('presta','codpresta',$codpresta);
        $page_data['medecins'] = $all_model->get_table_where('medecin','codpresta','1');
        $page_data['clients'] = $all_model->get_table_where('client', 'portefeuil', '1');
        $page_data['typfact'] = $all_model->get_typfactures_saisie_manuelle();

        return view('ajax/_siege/service_sinistre/factures_manuelles/resultat_recherche', $page_data);
    }

    public function ajouter_une_ligne_saisie_factures_manuelles(Request $req)
    {
        $all_model = new All_model();
        $nombreligne = $req->input('nombreligne') ?? "";

        # CHARGEMENT DE LA VUE
        $page_data['nombreligne'] = $nombreligne;
        $page_data['clients'] = $all_model->get_table('client');

        return view('ajax/_siege/service_sinistre/factures_manuelles/ajouter_une_ligne', $page_data);


    }

    public function traiter_reception_facture_systeme(Request $req)
    {
        $all_model = new All_model();

        $numregle = $req->input('numregle');
        $codpresta = $req->input('codpresta');

        # FACTURES DU PORTAIL : SEULS LES BONS FACTURES SONT RECOPIES DANS LE DECOMPTE
        $traitement = new TraitementFacturesSinistre();
        if ($traitement->est_nouveau_circuit((string) $numregle)) {
            try {
                $traitement->receptionner(
                    (string) $numregle,
                    (string) $req->input('datedep', ''),
                    (int) $req->input('codmed', 0),
                    $req->input('observation'),
                    (string) (session()->get('userdata')['user_name'] ?? '')
                );
            } catch (ErreurFacturation $erreur) {
                return response()->json(['status' => 'error', 'message' => $erreur->getMessage()], $erreur->statut());
            }
            return "ok";
        }

        $coup = substr(trim($codpresta), -1);
		if (($coup=='P')||($coup=='p')){$centre='PHARMACIE';}else{$centre='AUTRES';}
        $datedep = ($req->input('datedep') ?? "2023-11-28");
        $codmed = $req->input('codmed') ?? 0;
        $result = $all_model->get_reception_factures_systeme($numregle);

                $dateDuJour = date('Y-m-d');

        foreach ($result as $value)
        {
            $dateFacture = $value->datfact ?? null;
            if (!All_model::validateFactureDates($datedep, $dateFacture, $dateDuJour)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'La date de dépôt doit être supérieure ou égale à la date de facture et ne pas dépasser la date du jour.'
                ], 422);
            }
        }

        switch ($centre)
        {
            case 'PHARMACIE':
                foreach ($result as $value)
                {
                    $numrecep = $value->numrecep;
                    $refact = $req->input('refact_'.$numrecep);
                    $complement = $value->complement;

                    //MIGRATION DES BONS DE PHARMACIE DANS LA TABLE DECOMPT
                    $all_model->saisie_des_bons_pharmacie($numrecep, $refact, $complement);

                    //MISE A JOUR DU SINITRE
                    $all_model->mise_a_jour_recepsin($numrecep, $refact, $datedep, $codmed);
                }
            break;
            case 'AUTRES':
                $new_gestion = $all_model->get_field_by_id('presta','new_gestion', 'codpresta', $codpresta);
                foreach ($result as $value)
                {
                    $numrecep =$value->numrecep;
                    $refact = $req->input('refact_'.$numrecep);

                    //MIGRATION DES BONS DE CONSULTATION DANS LA TABLE DECOMPT
                    $all_model->saisie_des_bons_consultation($numrecep, $refact, $new_gestion);

                    //MIGRATION DES BONS DE D'ANALYSE DANS LA TABLE DECOMPT
                    $all_model->saisie_des_bons_analyses($numrecep, $refact);

                    //MIGRATION DES BONS DE PRISE EN CHARGE NON HOSPIT DANS LA TABLE DECOMPT
                    $all_model->saisie_des_prise_en_charge_non_hospit($numrecep, $refact);

                    //MIGRATION DES BONS DE PRISE EN CHARGE HOSPIT DANS LA TABLE DECOMPT
                    $all_model->saisie_des_prise_en_charge_hospit($numrecep, $refact);

                    //MIGRATION DES AUTRES ACTES HOSPIT (SI,MO,RE,ETC.) DANS LA TABLE DECOMPT
                    $all_model->saisie_des_prise_en_charge_autres_hospit($numrecep, $refact);

                    //MISE A JOUR DU SINITRE
                    $all_model->mise_a_jour_recepsin($numrecep, $refact, $datedep, $codmed);
                }
            break;
        }
        return "ok";
    }

    /** Facture du portail dont le dossier papier est incomplet : elle reste en attente, rien n'est saisi. */
    public function signaler_pieces_manquantes_reception(Request $req)
    {
        try {
            $nb = (new TraitementFacturesSinistre())->signaler_pieces_manquantes(
                (string) $req->input('numregle', ''),
                (string) $req->input('observation', ''),
                (string) (session()->get('userdata')['user_name'] ?? '')
            );
        } catch (ErreurFacturation $erreur) {
            return response()->json(['success' => false, 'message' => $erreur->getMessage()], $erreur->statut());
        }

        return response()->json(['success' => true, 'message' => $nb.' ligne(s) marquée(s) « pièces manquantes ». La facture reste en attente de réception.']);
    }

    public function traiter_reception_factures_manuelles(Request $req)
    {
        $all_model = new All_model();
        if (trim((string) $req->input('codpresta')) === RemboursementIndividuel::CODPRESTA) {
            return '<input type="hidden" id="status" value="erreur"><input type="hidden" id="message" value="Les remboursements individuels se traitent dans la page « Remboursement individuel ».">';
        }
        $codpresta = $req->input('codpresta');
        $typfact = $req->input('typfact');
        $periode = $req->input('periodconso');
        $datfact = $req->input('datfact');
        $datdep = $req->input('datdep');
        $codmed = $req->input('codmed');
        $complementaire = $req->input('complementaire');
        $prefinancee = $req->input('prefinance');
        $nombreligne = $req->input('nombreligne');

        $part=explode('/',$periode);
        $mois=$part[0];
        $annee=$part[1];
        $periodconso = $annee.'-'.$mois;
		$numregle = generer_code('reglement','numregle', 'CO' );
        $d=0;
        $ligne_ajoutee = 0;

        for ($i=1; $i<=$nombreligne; $i++)
        {
            $numcli = $req->input('numcli_'.$i);
            $refact = $req->input('refact_'.$i);
            $montant = $req->input('montant_'.$i);

            if(($refact != '')&&($numcli != '0')&&($montant != ''))
            {
                $numrecep = generer_code('recepsin','numrecep', 'SI' );
                $data_group = array(
                        'numrecep' => $numrecep,
                        'datdep' => $datdep,
                        'datcrea' => dateheure(3),
                        'refact' => $refact,
                        'traite' => '0',
                        'archive' => '0',
                        'datfact' => $datfact,
                        'numcli' => $numcli,
                        'complement' => $complementaire,
                        'typfact' => $typfact,
                        'numregle' => $numregle,
                        'codmed' => $codmed,
                        'codpresta' => $codpresta,
                        'prefinance' => $prefinancee,
                        'periodconso' => $periodconso,
                        'montdepot' => $montant,
                        'annee' => $annee
                );
                $all_model->add_ligne('recepsin', $data_group);
                $ligne_ajoutee++;
            }else
            {
                /* RIEN A FAIRE */
            }
        }

        if($ligne_ajoutee > 0)
        {
            $data_group = [
                            'numregle' => $numregle,
                            'datecrea' => dateheure(3)
                          ];
            $all_model->add_ligne('reglement', $data_group);
            return $numregle;
        }else
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Il semble que les informations saisies soient incorrectes ou insuffisantes.<br> Vérifiez les informations que vous avez fournies svp.">
            ';
            exit();
        }

    }

    public function liste_des_sinistres_du_prestataire(Request $req)
    {
        $all_model = new All_model();
        if (trim((string) $req->input('codpresta')) === RemboursementIndividuel::CODPRESTA) {
            return '<input type="hidden" id="status" value="erreur"><input type="hidden" id="message" value="Les remboursements individuels se traitent dans la page « Remboursement individuel ».">';
        }
        $page_data['codpresta'] = $codpresta = $req->input('codpresta') ?? "";
        $page_data['mode'] = "INSERTION";
        $page_data['codgarans'] = '';
        $page_data['typebon'] = '';
        $coupee = $page_data['coupee'] = substr($codpresta, -1);

        if($coupee == 'P')
        {
			// $page_data['medicaments'] = $all_model->get_table('pharmaprod');
			$page_data['motifs'] = $all_model->get_table('motifs_rejet');
			$page_data['medecins'] = $all_model->get_table_where('medecin', 'codpresta', 1);
			$page_data['bon_pharmacie'] = 'oui';
		}
		$page_data['enreg'] = 0 ;
        $page_data['sujet_au_rejet'] = 'oui';

        # RECHERCHE DES SINISTRES
        $sinistres = $page_data['sinistres'] = $all_model->get_liste_sinistre_pour_saisie($codpresta);
        $page_data['affections'] = $all_model->get_table('affection');
        $page_data['motifs_rejet'] = $all_model->get_table('motifs_rejet');

        if(count($sinistres) === 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Aucune facture non traitée n\'a été trouvée pour ce prestataire.">
            ';
            exit();
        }

        $page_data['clients'] = $all_model->get_table('client');
        $page_data['medecins'] = $all_model->get_table_where('medecin', 'codpresta', 1);
        $page_data['typfact'] = $all_model->get_table('typfacture');

        # CHARGEMENT DE LA VUE
        //$page_data['codtypets'] = $all_model->get_field_by_id('presta','codtypets','codpresta',$codpresta) ;

        return view('ajax/_siege/service_sinistre/saisir_bon/resultat_recherche', $page_data);
    }

    public function affichage_du_sinistre(Request $req)
    {
        $all_model = new All_model();
        if (trim((string) $req->input('codpresta')) === RemboursementIndividuel::CODPRESTA) {
            return '<input type="hidden" id="status" value="erreur"><input type="hidden" id="message" value="Les remboursements individuels se traitent dans la page « Remboursement individuel ».">';
        }

        $page_data['codpresta'] = $codpresta = $req->input('codpresta') ?? "";
        $page_data['num_sinistre'] = $num_sinistre = $req->input('num_sinistre') ?? "";
        $total_sinistre = $req->input('total_sinistre') ?? "";
        Session::put('total_sinistre_valide', $total_sinistre);

        $page_data['mode'] = "INSERTION";
        $page_data['codgarans'] = '';
        $page_data['typebon'] = '';
        $coupee = $page_data['coupee'] = substr($codpresta, -1);

        if($coupee == 'P')
        {
			// $page_data['medicaments'] = $all_model->get_table('pharmaprod');
			$page_data['motifs'] = $all_model->get_table('motifs_rejet');
			$page_data['medecins'] = $all_model->get_table_where('medecin', 'codpresta', 1);
			$page_data['bon_pharmacie'] = 'oui';
		}
		$page_data['enreg'] = 0 ;
        $page_data['sujet_au_rejet'] = 'oui';

        # RECHERCHE DES SINISTRES
        $sinistres = $page_data['sinistres'] = $all_model->informations_du_sinistre($num_sinistre);
        $page_data['affections'] = $all_model->get_table('affection');
        $page_data['motifs_rejet'] = $all_model->get_table('motifs_rejet');

        if(count($sinistres) === 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Aucun résultat trouvé ou le sinistre est déjà validé pour le paiement.">
            ';
            exit();
        }

        $page_data['clients'] = $all_model->get_table('client');
        $page_data['medecins'] = $all_model->get_table_where('medecin', 'codpresta', 1);
        $page_data['typfact'] = $all_model->get_table('typfacture');

        # CHARGEMENT DE LA VUE
        //$page_data['codtypets'] = $all_model->get_field_by_id('presta','codtypets','codpresta',$codpresta) ;

        return view('ajax/_siege/service_sinistre/saisir_bon/resultat_recherche', $page_data);
    }



    public function recherche_matricule_saisi_de_bon(Request $req)
    {
        $all_model = new All_model();
        $matricule = $req->input('matricule');
        $numcli_sinistre = $req->input('numcli');


		$assure = $all_model->get_table_where('adherent', 'matricule', $matricule);
        if(count($assure) > 0)
        {
            $numcli = $all_model->get_field_by_id('produit', 'numcli', 'codprod', $assure[0]->codprod);
            if($numcli_sinistre != $numcli)
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="L\'assuré n\'appartient pas au client sur la facture, impossible de traiter ce bon.">
                ';
                exit();
            }else
            {
                echo '
                    <input type="hidden" id="status" value="success">
                    <input type="hidden" id="codprod" value="'.$assure[0]->codprod.'">
                    <input type="hidden" id="nom" value="'.$assure[0]->nomassure.'">
                ';
                exit();
            }
        }
        else
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Assuré inexistant dans la base de données, veuillez corriger le matricule puis reéssayez.">
            ';
            exit();
        }
    }

    public function afficher_liste_des_garanties(Request $req)
    {
        $typebon = $req->input('typebon');
		$codpresta = $req->input('codpresta');
		$codprod = $req->input('codprod');
		$codtypets = $req->input('codtypets');
		$typfact = $req->input('typfact');
		$codgaran = $req->input('codgaran');

        $page_data['codtypets'] = $codtypets;
        $page_data['codpresta1'] = $codpresta;
        $page_data['typebon'] = $typebon;
        $page_data['codprod'] = $codprod;
        $page_data['codgaran'] = $codgaran;
        $page_data['typfact'] = $typfact;

        return view('ajax/_siege/service_sinistre/saisir_bon/liste_garantie', $page_data);
    }

    public function enregistre_bon_manuel(Request $req)
    {
        $all_model = new All_model();
        if (trim((string) $req->input('codpresta')) === RemboursementIndividuel::CODPRESTA) {
            return '<input type="hidden" id="status_enreg_decompt" value="erreur"><input type="hidden" id="message" value="Les remboursements individuels se traitent dans la page « Remboursement individuel ».">';
        }
        $matricule = $req->input('matricule');
		$refact = $req->input('refact');
		$typebon = $req->input('typebon');
		$typfact = $req->input('typfact');
		$numbon = $req->input('numbon');
		$datesoin = $req->input('datesoin');
		$datefinsoin = $req->input('datefinsoin');
		$codgaran = $req->input('codgaran');
		$code_affection = $req->input('code_affection');
		$code_medecin = $req->input('codmed') ?? "";
		$code_motif = $req->input('code_motif') ?? 0;
		$numcli = $req->input('numcli');
		$lettre = $req->input('lettre');
		$taux = $req->input('taux');
		$codsin = $req->input('numrecep');
		$mtconv = $req->input('mtconv');
		$mtsoin = $req->input('mtsoin');
		$mtremb = $req->input('mtremb');
		$mtexclu = $req->input('mtexclu') ?? 0;
		$motif = $req->input('motif');
		$codpresta = $req->input('codpresta');
		$mode = $req->input('mode');
		$datcrea = trim(dateheure(3));

        $total_sinistre_valide = Session::get('total_sinistre_valide') ?? 0;
        # MONTANT TOTAL DES BONS SAISIS SUR LE SINISTRE
        $total_saisie = $all_model->montant_total_bons_saisis($codsin);

        if(($total_saisie + $mtremb > $total_sinistre_valide)&&($total_sinistre_valide > 0))
        {
            $message = "
                        <span style='font-size: 12pt;'>
                            Le montant total déposé est : <span style='color: green; font-weight: bold;'>".number_format($total_sinistre_valide,0,',','.')." FCFA</span>.<br>
                            Vous voulez effectuer une saisie qui donnera un montant total des bons saisis égal à : <span style='color: red; font-weight: bold;'>".number_format($total_saisie + $mtremb,0,',','.')." FCFA</span>.<br>
                            Le montant total des bons saisis ne doit pas excéder le montant déposé par le prestataire.<br>
                            Vérifiez donc le montant que vous voulez saisir.
                        </span>
                        ";
            echo '
                <input type="hidden" id="status_enreg_decompt" value="erreur">
                <input type="hidden" id="message" value="'.$message.'">
            ';
            exit();
        }
		if($mtexclu != 0){}else{$motif='';}

        switch($mode){
            case 'INSERTION':
                $vue = 0 ;
                $numbon_trim = trim($numbon, ' ');
                if ($typebon != 'CONS' && \App\Support\RequestNumber::isNewRequestNumber($numbon_trim))
                {
                    $numbon = $numbon_trim;
                    $verif = $all_model->verifier_saisie_existante($numbon, $numbon_trim);
                }
                elseif(($typfact!=5)&&($typfact!=2))
                {
                    if($typebon=='CONS')
                    {
                        $coup = substr($codpresta, -1);
                        if(($coup == 'p')||($coup == 'P')){}else{$lettre = 'C';}
                        $numbon_trim = trim($numbon,' ');
                        $numbon_trim = $numbon_trim.$lettre;
                        $numbon12 = '000000000000'.$numbon_trim;
                        $numbon = substr($numbon12, -12);

                        if(($coup == 'p')||($coup == 'P')){$verif = [];}else{$verif = $all_model->verifier_saisie_existante($numbon, $numbon_trim);}
                        $vue = 1;
                    }else
                    {
                        $numbon_trim=trim($numbon,' ');
                        $numbon12='000000000000'.$numbon_trim;
                        $numbon=substr($numbon12, -12);
                        $verif = $all_model->verifier_saisie_existante($numbon, $numbon_trim);
                    }
                }else
                {
                    $numbon_trim=trim($numbon,' ');
                    $numbon12='000000000000'.$numbon_trim;
                    $numbon=substr($numbon12, -14);
                    $verif = $all_model->verifier_saisie_existante($numbon, $numbon_trim);
                }

                if(($typebon=='CONS')&&($vue==0))
                {
                    $coup=substr($codpresta, -1);
                    if(($coup == 'p')||($coup == 'P')){}else{$lettre = 'C';}
                    $numbon_trim =trim($numbon, ' ');
                    $numbon_trim = $numbon_trim.$lettre;
                    $numbon12 = '000000000000'.$numbon_trim;
                    $numbon = substr($numbon12, -12);
                    if(($coup == 'p')||($coup == 'P')){$verif = [];}else{$verif = $all_model->verifier_saisie_existante($numbon, $numbon_trim);}
                }

                if(!$verif)
                {
                    if(($code_motif > 0) || ($motif != ''))
                    {
                        $donnees = [
                                        'matricule' => $matricule,
                                        'datsoin' => $datesoin,
                                        'datfsoin' => $datefinsoin,
                                        'datcrea' => $datcrea,
                                        'numbon' => $numbon,
                                        'numcli' => $numcli,
                                        'tauxpol' => $taux,
                                        'numrecep' => $codsin,
                                        'codgaran' => $codgaran,
                                        'montbase' => $mtconv,
                                        'montsoin' => $mtsoin,
                                        'montremb' => $mtremb,
                                        'montexcl' => $mtexclu,
                                        'motif' => $motif,
                                        'codpresta' => $codpresta,
                                        'idbon' => $refact,
                                        'medecin_auteur_rejet' => $code_medecin,
                                        'code_motif' => $code_motif
                                    ];
                    }else{
                        $donnees = [
                                        'matricule' => $matricule,
                                        'datsoin' => $datesoin,
                                        'datfsoin' => $datefinsoin,
                                        'datcrea' => $datcrea,
                                        'numbon' => $numbon,
                                        'numcli' => $numcli,
                                        'tauxpol' => $taux,
                                        'numrecep' => $codsin,
                                        'codgaran' => $codgaran,
                                        'montbase' => $mtconv,
                                        'montsoin' => $mtsoin,
                                        'montremb' => $mtremb,
                                        'montexcl' => $mtexclu,
                                        'motif' => $motif,
                                        'codpresta' => $codpresta,
                                        'idbon' => $refact
                                    ];
                    }

                    $all_model->add_ligne('decompt', $donnees);

                    # ENREGISTREMENT DES CODES D'AFFECTION
                    if(!empty($code_affection))
                    {
                        foreach($code_affection as $value)
                        {
                            $data = [
                                        'codpat' => $value,
                                        'numbon' => $numbon
                                    ];
                            $all_model->add_ligne('detailpath', $data);
                        }
                    }
                }
                else
                {
                    echo '
                        <input type="hidden" id="status_enreg_decompt" value="erreur">
                        <input type="hidden" id="message" value="Cet enregistrement existe déjà dans la base de données.">
                    ';
                    exit();
                }
        }
    }


    public function ajout_dent_temp(Request $req)
    {
        $all_model = new All_model();

        $traitement = $req->input('traitement');
        $matricule = $req->input('matricule');
        $dent_selectionnee = $req->input('dent_selectionnee');
        $table_de_tarification = $req->input('table_de_tarification');
        $decoup = explode(' | ', $traitement);
        $id_traitement = $decoup[0];
        $cotation = $decoup[1];
        $page_data['valeur_z'] = 0;
        $page_data['valeur_d'] = 0;

        if(($id_traitement == 1)||($id_traitement == 33))
        {
            # RADIO DENTAIRE
            $page_data['valeur_z'] = $valeur_d_z = $all_model->montant_garantie_presta($table_de_tarification, session()->get('userdata')['user_codpresta'],'Z')->mtjour ?? 0;
            $montant = $valeur_d_z*$cotation;
        }else
        {
            # AUTRES SOINS
            $page_data['valeur_d'] = $valeur_d_z = $all_model->montant_garantie_presta($table_de_tarification, session()->get('userdata')['user_codpresta'],'D')->mtjour ?? 0;
            $montant = $valeur_d_z*$cotation;
        }

        # AJOUT DANS LA TABLE TEMPORAIRE
        $data = array(
            'nomdent' => $dent_selectionnee,
            'traitementdent' => $id_traitement,
            'cotation' => $cotation,
            'valeur_d_z' => $valeur_d_z,
            'montant' => $montant,
            'matricule' => $matricule,
            'codpresta' => session()->get('userdata')['user_codpresta'],
            'login' => session()->get('userdata')['user_name']
        );
        $all_model->add_ligne('denttemp', $data);

        # LISTE DES DENTS AJOUTEES
        $page_data['donnees'] = $all_model->get_table_where('denttemp', 'login', session()->get('userdata')['user_name']);
        return view('ajax/soins_dentaires/demande_soins_dentaires/dents_ajoutees_temp', $page_data);
    }

    public function envoyer_demande_dentaire(Request $req)
    {
        $all_model = new All_model();

        $contact_assure = $req->input('contact_assure');
        $matricule = $req->input('matricule');
        $nom_medecin = $req->input('nom_medecin');
        $total_ajout = $req->input('total_ajout');

        # RECUPERATION DES DONNEES TEMPORAIREMENT AJOUTEES
        $donnees_temp = $all_model->get_table_where('denttemp', 'login', session()->get('userdata')['user_name']);

        if(count($donnees_temp) === 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Vous n\'avez ajouté aucune dent et aucun traitement.<br>Veuillez en ajouter svp avant d\'envoyer la demande.">
            ';
            exit();
        }

        # GENERATION DU NUMERO DE LA PRISE EN CHARGE
        $table_demande_attente = "dentaire";
        $champ_demande_attente = "numdemandedent";
        $table_demande_accordee = "prischar";
        $champ_demande_accordee = "numpch";
        $radical = "SD";
        $num_demande = genere_numero_prise_en_charge($table_demande_attente, $champ_demande_attente, $table_demande_accordee, $champ_demande_accordee, $radical);

        # AJOUT DANS LA TABLE DES DETAILS
        foreach($donnees_temp as $value)
        {
            $donnees = array('nomdent' => $value->nomdent,
                            'traitementdent' => $value->traitementdent,
                            'cotation' => $value->cotation,
                            'valeur_d_z' => $value->valeur_d_z,
                            'matricule' => $value->matricule,
                            'numdemandedent' => $num_demande
                            );
            $all_model->add_ligne('detaildentaire', $donnees);
        }

        # AJOUT DES DONNEES DANS LA TABLE DENTAIRE
        $donnees = array(
                        'numdemandedent' => $num_demande,
                        'matricule' => $matricule,
                        'prestataire' => session()->get('userdata')['user_codpresta'],
                        'dentiste' => $nom_medecin,
                        'contactpatient' => $contact_assure,
                        'montant' => $total_ajout,
                        'datedemande' => dateheure(3),
                        'heuredemande' => dateheure(5),
                        'login' => session()->get('userdata')['user_name']
                        );
        $all_model->add_ligne('dentaire', $donnees);

        # VIDE LA TABLE TEMPORAIRE DES DENTS AJOUTEES
        supprime('denttemp', 'login', session()->get('userdata')['user_name']);

        # MESSAGE RETOUR A AFFICHER A L'ECRAN
        Cache::flush();
        $message_retour = $sms = "Le no (".$num_demande.") est transmis. Après 15mn sans suite (les jours ouvrables de 7h45 à 17h, Samedi jusqu'à 14h), contactez le no 0152108112.";
        echo $message_retour;

        # ENVOI DU MESSAGE D'ATTENTE
        // envoyer_sms_indice($contact_assure, $sms, 2); // Envoi SMS temporairement désactivé.
    }

    public function envoyer_demande_hospit_maternite(Request $req)
    {
        $all_model = new All_model();

        $contact_patient = $req->input('contact_patient') ?? "";
        $service_accueil = $req->input('service_accueil') ?? "";
        $renseignement_clinique = $req->input('renseignement_clinique') ?? "";
        $duree = $req->input('duree') ?? "0";
        $medecin = $req->input('medecin') ?? "";
        $specialite_medecin = $req->input('specialite_medecin') ?? "";
        $nature_prise_en_charge_selectionnee = $req->input('nature_prise_en_charge_selectionnee') ?? "";
        $type_prise_en_charge_selectionnee = $req->input('type_prise_en_charge_selectionnee') ?? "";
        $sexe = $req->input('sexe') ?? "";
        $matricule = $req->input('matricule') ?? "";
        $type_demande = "hospitalisation" ?? "";
        $numdemande_modif = '';

        $adherent_array = $all_model->get_table_where('adherent','matricule',$matricule);

        if(empty($adherent_array[0])){
            $equival_array = $all_model->get_table_where('equival', 'ancmatricule', $matricule);

            if(!empty($equival_array[0])){
                $matricule = $equival_array[0]->matricule ;
            }
        }

        $decoup_type_pch = explode('|', $nature_prise_en_charge_selectionnee);
        $type_pch = $decoup_type_pch[0] ?? "";
        $radical = $decoup_type_pch[1] ?? "";
        $natpch = $decoup_type_pch[2] ?? "";

        verifie_droit_type_prise_en_charge($matricule, $radical, session()->get('userdata')['user_codpresta'], $type_pch, $sexe);

        # S'IL S'AGIT D'UNE HOSPITALISATION
        if($type_pch == 'hospitalisation')
		{
            $numdemande_modif = verification_droit_hospitalisation($matricule, session()->get('userdata')['user_codpresta'], $type_prise_en_charge_selectionnee);
        }

        if($numdemande_modif == '')
        {
            $numero_prise_en_charge = genere_numero_prise_en_charge('demandeprischar', 'numdemande', 'prischar', 'numpch', $radical);
            $donnees = array('numdemande' => $numero_prise_en_charge,
                            'typedemande' => $type_demande,
                            'matricule' => $matricule,
                            'codpresta' => session()->get('userdata')['user_codpresta'],
                            'medecin' => $medecin,
                            'date' => dateheure(3),
                            'heure' => dateheure(5),
                            'service' => $service_accueil,
                            'motifhospit' => $renseignement_clinique,
                            'avis' => $type_prise_en_charge_selectionnee,
                            'nbrejour' => $duree,
                            'natpch' =>$natpch ,
                            'tel' => $contact_patient,
                            'specialitemed' => $specialite_medecin
                            );
            $all_model->add_ligne('demandeprischar', $donnees);

            $message = 'La demande a été envoyée avec succès à PRINC\'EVAN sous le numréro '.$numero_prise_en_charge.'.
                        Elle sera traitée dans les meilleurs délais. Veuillez bien noter le numéro pour le suivi de la demande.';
            Cache::flush();
            echo $message;
            exit();
        }else
        {
            // DE LA LIGNE DANS DEMANDEPRISCHAR
            $donnees = array(
                            'codpresta' => session()->get('userdata')['user_codpresta'],
                            'medecin' => $medecin,
                            'service' => $service_accueil,
                            'motifhospit' => $renseignement_clinique,
                            'avis' => 'prolongation',
                            'nbrejour' => $duree,
                            'etatdemande' => '',
                            'natpch' =>$natpch,
                            'tel' => $contact_patient,
                            'specialitemed' => $specialite_medecin
                            );
            $all_model->update_ligne('demandeprischar', $donnees, 'numdemande', $numdemande_modif);

            $message = 'La demande de prolongation a été envoyée avec succès à SOGEMAD sous le numréro '.$numdemande_modif.'.
                        Elle sera traitée dans les meilleurs délais. Veuillez bien noter le numéro pour le suivi de la demande.';
            Cache::flush();
            echo $message;
            exit();
        }

        # ENVOI DU MESSAGE D'ATTENTE
        $sms = "";
        // envoyer_sms_indice($contact_patient, $sms, 2);
    }

    public function enregistre_verdict(Request $req)
    {
        $all_model = new All_model();

        $verdict = $req->input('verdict') ?? "";
        $observation_verdict = $req->input('observation_verdict') ?? "";
        $motif_refus_direct = $req->input('motif_refus_direct') ?? "";
        $table = $req->input('table') ?? "";
        $champ_bd = $req->input('champ_bd') ?? "";
        $numbon = $req->input('numbon') ?? "";

        if($verdict == '3')
        {
            $observation_verdict = "Refus direct";
            $donnees_refus = [
                        'etatdemande' => 'refuse',
                        'motifrefus' => $motif_refus_direct,
                        'daterefus' => dateheure(3),
                        'heurerefus' => dateheure(5),
                        'user_refus' => session()->get('userdata')['user_name']
                       ];
            $all_model->update_ligne('demandeprischar', $donnees_refus, 'numdemande', $numbon);
        }

        $donnees = [
                    'date_appel' => dateheure(3),
                    'heure_appel' => dateheure(5),
                    'verdict' => $verdict,
                    'auteur_appel' => session()->get('userdata')['user_name'],
                    'observation' => $observation_verdict
                   ];
        $all_model->update_ligne($table, $donnees, $champ_bd, $numbon);
        Cache::flush();
    }

    public function affiche_demandes_en_attente(Request $req)
    {
        $type = $req->input('type');
        $limit = (int) ($req->input('limit') ?? 20);
        $offset = (int) ($req->input('offset') ?? 0);
        $partial = (int) ($req->input('partial') ?? 0);

        # AFFICHER LES DEMANDES D'OPTIQUE
        if ($type === 'optique') {
            return response('<div class="alert alert-info d-flex align-items-center gap-2 rounded-3 shadow-sm" role="alert" style="background:#eef6ff;border:1px solid #d6e9ff;">
            <span class="alert-icon text-info me-2"><i class="ti ti-info-circle ti-xs"></i></span>
            <span class="badge bg-info text-white px-3 py-2">Info</span>
            <span>Les demandes d\'optique ne s\'envoient plus en ligne. Elles sont traitées en bureau direct.</span>
        </div>');
        }

        $handlers = [
            'hospit_maternite' => 'hospit_maternite_en_attente',
            'analyses_radios' => 'analyses_radios_en_attente',
            'soins_dentaires' => 'soins_dentaires_en_attente',
        ];

        if (!isset($handlers[$type])) {
            return response()->json(['error' => 'Type invalide'], 400);
        }

        $all_model = new All_model();
        $donnees_brut = $all_model->{$handlers[$type]}($limit + 1, $offset);
        $has_more = count($donnees_brut) > $limit;
        $page_data['donnees'] = array_slice($donnees_brut, 0, $limit);

        if ($partial === 1) {
            return response()->json([
                'html' => view('ajax/traiter_demandes/tableaux_affichage_demandes_en_attente/rows/' . $type, $page_data)->render(),
                'has_more' => $has_more,
                'next_offset' => $offset + count($page_data['donnees']),
            ]);
        }

        $page_data['has_more'] = $has_more;
        $page_data['offset'] = $offset + count($page_data['donnees']);
        $page_data['limit'] = $limit;

        return view('ajax/traiter_demandes/tableaux_affichage_demandes_en_attente/' . $type, $page_data);
    }

    public function modal_universel_historique(Request $req)
    {
        $all_model = new All_model();

        $type_historique = $req->input('type_historique');
        $matricule = $req->input('matricule');
        $page_data['date_debut'] = $date_debut = $req->input('date_debut');
        $page_data['date_fin'] = $date_fin = $req->input('date_fin');

        # AFFICHER LES HOSPIT & MATERNITE
        if($type_historique == 'hospit_maternite')
        {
            $page_data['donnees_historique'] = $all_model->historique_prise_en_charge_hospit_maternite($matricule, $date_debut, $date_fin);
            $page_data['donnees_refusees'] = $all_model->historique_hospit_maternite_refusees($matricule, $date_debut, $date_fin);
            $page_data['patient_historique'] = $page_data['donnees_historique'][0]
                ?? $page_data['donnees_refusees'][0]
                ?? null;
            return view('ajax/traiter_demandes/historiques_des_assures/hospit_maternite', $page_data);
        }

        # AFFICHER LES ANALYSES ET RADIOS
        if($type_historique == 'analyse_radio')
        {
            $page_data['donnees_historique'] = $all_model->historique_prise_en_charge_analyses_radios($matricule, $date_debut, $date_fin);
            $page_data['donnees_refusees'] = $all_model->historique_examens_radios_refuses($matricule, $date_debut, $date_fin);
            $page_data['patient_historique'] = $page_data['donnees_historique'][0]
                ?? $page_data['donnees_refusees'][0]
                ?? null;
            // var_dump($page_data['donnees_historique']); exit;
            return view('ajax/traiter_demandes/historiques_des_assures/analyses_radios', $page_data);
        }

        # AFFICHER LES SOINS DENTAIRES
        if($type_historique == 'dentaire')
        {
            $page_data['donnees_historique'] = $all_model->historique_prise_en_charge_dentaire($matricule, $date_debut, $date_fin);
            $page_data['donnees_refusees'] = $all_model->historique_soins_dentaires_refuses($matricule, $date_debut, $date_fin);
            $page_data['patient_historique'] = $page_data['donnees_historique'][0]
                ?? $page_data['donnees_refusees'][0]
                ?? null;
            return view('ajax/traiter_demandes/historiques_des_assures/soins_dentaires', $page_data);
        }
    }

    public function refuser_demande(Request $req)
    {
        $all_model = new All_model();

        $motif_refus = $req->input('motif_refus') ?? "";
        $page_data['num_demande'] = $num_demande = $req->input('num_demande') ?? "";
        $page_data['contact_patient'] = $req->input('contact_patient') ?? "";
        $type_prise_en_charge = $req->input('type_prise_en_charge') ?? "";
        $page_data['message'] = "Prise en charge No ".$num_demande." refusée. Motif: ".$motif_refus;
        $page_data['class'] = "youtube";
        $page_data['bandeau'] = "DEMANDE REFUSEE : ".$num_demande;

        # VERIFIONS QUE LE NUMERO DE LA PRISE EN CHARGE N'EXISTE PAS
        $donnees_verif = $all_model->get_table_where('bondanalyse', 'numbonanal', $num_demande);
        if(count($donnees_verif) != 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Cette prise en charge est déjà validée.">
            ';
            exit();
        }

        # REFUSER LES SOINS DENTAIRES
        if($type_prise_en_charge == 'dentaire')
        {
            $donnees = array(
                        'etatdemande' => 'refuse',
                        'motifrefus' => $motif_refus,
                        'daterefus' => dateheure(3),
                        'heurerefus' => dateheure(5),
                        'user_refus' => session()->get('userdata')['user_name']
                        );
            $all_model->update_ligne('dentaire', $donnees, 'numdemandedent', $num_demande);
        }

        # REFUSER LES HOSPIT MATERNITE ET ANALYSE RADIO
        if(($type_prise_en_charge == 'hospit_maternite')||($type_prise_en_charge == 'analyse_radio'))
        {
            $donnees = array(
                        'etatdemande' => 'refuse',
                        'motifrefus' => $motif_refus,
                        'daterefus' => dateheure(3),
                        'heurerefus' => dateheure(5),
                        'user_refus' => session()->get('userdata')['user_name']
                        );
            $all_model->update_ligne('demandeprischar', $donnees, 'numdemande', $num_demande);
        }

        # AFFICHE LE FORMULAIRE D'ENVOI DE SMS
        Cache::flush();
        return view('ajax/traiter_demandes/form_envoi_sms', $page_data);
    }

    public function marquage_demande(Request $req)
    {
        $all_model = new All_model();

        $obs_marquage = $req->input('obs_marquage') ?? "";
        $num_demande = $req->input('num_demande') ?? "";
        $type_prise_en_charge = $req->input('type_prise_en_charge') ?? "";

        if($obs_marquage == ""){$obs_marquage = "Ne pas traiter la prise en charge pour l'instant";}

        # AFFICHER LES SOINS DENTAIRES
        if($type_prise_en_charge == 'dentaire')
        {
            $donnees = array(
                            'login_marquage' => session()->get('userdata')['user_name'],
                            'obs_marquage' => $obs_marquage
                            );
            $all_model->update_ligne('dentaire', $donnees, 'numdemandedent', $num_demande);
        }

        # REFUSER LES HOSPIT MATERNITE ET ANALYSE RADIO
        if(($type_prise_en_charge == 'hospit_maternite')||($type_prise_en_charge == 'analyse_radio'))
        {
            $donnees = array(
                            'login_marquage' => session()->get('userdata')['user_name'],
                            'obs_marquage' => $obs_marquage
                            );
            $all_model->update_ligne('demandeprischar', $donnees, 'numdemande', $num_demande);
        }
        Cache::flush();
    }
    public function valider_demande_hospit_maternite_soins_dentaires(Request $req)
    {
        $all_model = new All_model();

        # RECUPERATION DE TOUTES LES DONNEES
        $page_data['codgaran'] = $codgaran = $req->input('codgaran') ?? NULL;
        $type_prise_en_charge = $req->input('type_prise_en_charge') ?? NULL;
        $page_data['num_demande'] = $num_demande = $req->input('num_demande') ?? NULL;
        $page_data['contact_patient'] = $contact_patient = $req->input('contact_patient') ?? NULL;
        $page_data['natpch'] = $natpch = $req->input('natpch') ?? NULL;
        $typepch = $req->input('typepch') ?? NULL;
        $taux = $req->input('taux') ?? 0;
        $matricule = $req->input('matricule') ?? NULL;
        $codcomp = $req->input('codcomp') ?? NULL;
        $codpresta = $req->input('codpresta') ?? NULL;
        $nombre_jour = $req->input('nombre_jour') ?? NULL;
        $montant_chambre = $req->input('montant_chambre') ?? NULL;
        $montant_ami = $req->input('montant_ami') ?? 0;
        $debut_sejour = $req->input('debut_sejour') ?? dateheure(3);
        $fin_sejour = $req->input('fin_sejour') ?? dateheure(3);
        $date_prolongation = $req->input('date_prolongation') ?? NULL;
        $motif_hospitalisation = $req->input('motif_hospitalisation') ?? NULL;
        $observation = $req->input('observation') ?? NULL;
        $montant_soin = $req->input('montant_soin') ?? 0;
        $montant_rembourse = $req->input('montant_rembourse') ?? 0;
        $ticket_moderateur = $req->input('ticket_moderateur') ?? 0;

        $adherent_array = $all_model->get_table_where('adherent','matricule',$matricule);

        if(empty($adherent_array[0])){
            $equival_array = $all_model->get_table_where('equival', 'ancmatricule', $matricule);

            if(!empty($equival_array[0])){
                $matricule = $equival_array[0]->matricule ;
            }
        }

        # VERIFIONS QUE LE NUMERO DE LA PRISE EN CHARGE N'EXISTE PAS
        $donnees_verif = $all_model->get_table_where('prischar', 'numpch', $num_demande);
        if((count($donnees_verif) > 0)&&($typepch == 1))
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Cette prise en charge est déjà validée.">
            ';
            exit();
        }

        // PCH HOSPIT
        if($natpch == 1)
        {
            if($typepch == 1)
            {
                # ENREGISTREMENT DANS PRISCHAR
                $donnees = array(
                                'numpch' => $num_demande,
                                'natpch' => $natpch,
                                'typepch' => $typepch,
                                'datepch' => dateheure(3),
                                'codgaran' => $codgaran,
                                'codpresta' => $codpresta,
                                'taux' => $taux,
                                'debsej' => $debut_sejour,
                                'finsej' => $fin_sejour,
                                'sejour' => $nombre_jour,
                                'dateprol' => $date_prolongation,
                                'codetrace' => 0,
                                'tickmod' => $ticket_moderateur,
                                'montsoin' => $montant_soin,
                                'montremb' => $montant_rembourse,
                                'matricule' => $matricule,
                                'motifhosp' => $motif_hospitalisation,
                                'plafmembre1' => $montant_chambre,
                                'datetraite' => dateheure(3),
                                'heuretraite' => dateheure(5),
                                'codcomp' => $codcomp,
                                'login' => session()->get('userdata')['user_name'],
                                'observation' => $observation,
                                'contactpatient' => $contact_patient,
                                'montant_ami' => $montant_ami
                                );
                $all_model->add_ligne('prischar', $donnees);

                # ENREGISTREMENT DU CODE DE VALIDATION
                $code = code_validation_demande();
                $donnees_code = array(
                                'codevalidation' => $code,
                                'matricule' => $matricule,
                                'codpresta' => $codpresta,
                                'numdemande' => $num_demande,
                                'compris' => 1
                                );
                $all_model->add_ligne('codevaldemande', $donnees_code);

                # MAJ DE LA TABLE DE DEMANDE DE PRISE EN CHARGE
                if($codgaran == 'DENT')
                {
                    $donnees_traite = array('etatdemande' => 'traite');
                    $all_model->update_ligne('dentaire', $donnees_traite, 'numdemandedent', $num_demande);
                }else
                {
                    $donnees_traite = array('etatdemande' => 'traite');
                    $all_model->update_ligne('demandeprischar', $donnees_traite, 'numdemande', $num_demande);
                }
            }else
            {
                # MAJ DANS PRISCHAR (PROLONGATION)
                $donnees = array(
                    'natpch' => $natpch,
                    'typepch' => $typepch,
                    'datepch' => dateheure(3),
                    'codgaran' => $codgaran,
                    'codpresta' => $codpresta,
                    'taux' => $taux,
                    'debsej' => $debut_sejour,
                    'finsej' => $fin_sejour,
                    'sejour' => $nombre_jour,
                    'dateprol' => $date_prolongation,
                    'codetrace' => 0,
                    'tickmod' => $ticket_moderateur,
                    'montsoin' => $montant_soin,
                    'montremb' => $montant_rembourse,
                    'matricule' => $matricule,
                    'motifhosp' => $motif_hospitalisation,
                    'plafmembre1' => $montant_chambre,
                    'datetraite' => dateheure(3),
                    'heuretraite' => dateheure(5),
                    'codcomp' => $codcomp,
                    'login' => session()->get('userdata')['user_name'],
                    'observation' => $observation,
                    'contactpatient' => $contact_patient,
                    'montant_ami' => $montant_ami
                    );
                $all_model->update_ligne('prischar', $donnees, 'numpch', $num_demande);

                # MAJ DEMANDEPRISCHAR
                $donnees_traite = array('etatdemande' => 'traite');
                $all_model->update_ligne('demandeprischar', $donnees_traite, 'numdemande', $num_demande);

                # ENREGISTREMENT DU CODE DE VALIDATION
                $code = code_validation_demande();
                $donnees_code = ['codevalidation' => $code];
                $all_model->update_ligne('codevaldemande', $donnees_code, 'numdemande', $num_demande);
            }
        }else
        {
            # ENREGISTREMENT DANS PRISCHAR
            $donnees = array(
                'numpch' => $num_demande,
                'natpch' => $natpch,
                'typepch' => $typepch,
                'datepch' => dateheure(3),
                'codgaran' => $codgaran,
                'codpresta' => $codpresta,
                'taux' => $taux,
                'debsej' => $debut_sejour,
                'finsej' => $fin_sejour,
                'sejour' => $nombre_jour,
                'dateprol' => $date_prolongation,
                'codetrace' => 0,
                'tickmod' => $ticket_moderateur,
                'montsoin' => $montant_soin,
                'montremb' => $montant_rembourse,
                'matricule' => $matricule,
                'motifhosp' => $motif_hospitalisation,
                'plafmembre1' => $montant_chambre,
                'datetraite' => dateheure(3),
                'heuretraite' => dateheure(5),
                'codcomp' => $codcomp,
                'login' => session()->get('userdata')['user_name'],
                'observation' => $observation,
                'contactpatient' => $contact_patient,
                'montant_ami' => $montant_ami
                );
            $all_model->add_ligne('prischar', $donnees);

            # ENREGISTREMENT DU CODE DE VALIDATION
            $code = code_validation_demande();
            $donnees_code = array(
                            'codevalidation' => $code,
                            'matricule' => $matricule,
                            'codpresta' => $codpresta,
                            'numdemande' => $num_demande,
                            'compris' => 1
                            );
            $all_model->add_ligne('codevaldemande', $donnees_code);

            # MAJ DE LA TABLE DE DEMANDE DE PRISE EN CHARGE
            if($codgaran == 'DENT')
            {
                $donnees_traite = array('etatdemande' => 'traite');
                $all_model->update_ligne('dentaire', $donnees_traite, 'numdemandedent', $num_demande);
            }else
            {
                $donnees_traite = array('etatdemande' => 'traite');
                $all_model->update_ligne('demandeprischar', $donnees_traite, 'numdemande', $num_demande);
            }
        }

        $page_data['message'] = "Prise en charge No ".$num_demande." accordée. Code: ".$code;
        $page_data['class'] = "success";
        $page_data['bandeau'] = "DEMANDE ACCORDEE : ".$num_demande;
        $page_data['controller_impression'] = "imprimer";

        # FORMULAIRE D'ENVOI DE SMS
        Cache::flush();
        return view('ajax/traiter_demandes/form_envoi_sms', $page_data);
    }

    public function valider_demande_hospit_maternite_soins_dentaires_bureau_direct(Request $req)
    {
        $all_model = new All_model();

        # RECUPERATION DE TOUTES LES DONNEES
        $nature_prise_en_charge_selectionnee = $req->input('nature_prise_en_charge_selectionnee') ?? NULL;
        $type_prise_en_charge_selectionnee = $req->input('type_prise_en_charge_selectionnee') ?? NULL;
        $page_data['num_demande'] = $num_demande = $req->input('num_demande') ?? NULL;
        $contact_patient = $req->input('contact_patient') ?? NULL;
        $taux = $req->input('taux') ?? 0;
        $matricule = $req->input('matricule') ?? NULL;
        $codcomp = $req->input('codcomp') ?? NULL;
        $codpresta = $req->input('codpresta') ?? NULL;
        $nombre_jour = $req->input('nombre_jour') ?? NULL;
        $montant_chambre = $req->input('montant_chambre') ?? NULL;
        $montant_ami = $req->input('montant_ami') ?? 0;
        $debut_sejour = $req->input('debut_sejour') ?? dateheure(3);
        $fin_sejour = $req->input('fin_sejour') ?? dateheure(3);
        $date_prolongation = $req->input('date_prolongation') ?? NULL;
        $motif_hospitalisation = $req->input('motif_hospitalisation') ?? NULL;
        $observation = $req->input('observation') ?? NULL;
        $montant_soin = $req->input('montant_soin') ?? 0;
        $sexe = $req->input('sexe') ?? "";
        $montant_rembourse = $req->input('montant_rembourse') ?? 0;
        $ticket_moderateur = $req->input('ticket_moderateur') ?? 0;
        $agence = $req->input('agence') ?? 0;

        $adherent_array = $all_model->get_table_where('adherent','matricule',$matricule);

        if(empty($adherent_array[0])){
            $equival_array = $all_model->get_table_where('equival', 'ancmatricule', $matricule);

            if(!empty($equival_array[0])){
                $matricule = $equival_array[0]->matricule ;
            }
        }



        $decoup = explode('|', $nature_prise_en_charge_selectionnee);
        $type_pch = $decoup[0];
        $page_data['radical'] = $radical = $decoup[1];
        $page_data['natpch'] = $natpch = $decoup[2];
        verifie_droit_type_prise_en_charge($matricule, $radical, $codpresta, $type_pch, $sexe);

        $page_data['codgaran'] = $codgaran = codgaran_natpch_prischar($radical)['garantie'];
        if($type_prise_en_charge_selectionnee == 'prolongation'){$typepch = 2;}else{$typepch = 1;}

        # VERIFIONS SI L'OPTICIEN A ATTEINT SON PLAFOND MENSUEL : 500.000F. OPTICIEN DIFFERENT DE JOB OPTIQUE
        if(($radical == 'OP')&&($codpresta != 'S1271O'))
        {
            $mois = date('Y-m');
            $donnees_verif_plafond = $all_model->prises_en_charge_mensuel_opticien($codpresta, $agence, $mois);

            if(count($donnees_verif_plafond) > 0)
            {
                $plafond_agence = $all_model->get_field_by_id('presta_sous_presta_optique', 'plafond', 'id', $agence);
                if($donnees_verif_plafond[0]->montant_total_mensuel + $montant_rembourse > $plafond_agence)
                {
                    $total = $donnees_verif_plafond[0]->montant_total_mensuel ?? 0;
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="<span style=\'font-size: 14pt;\'>Le montant des prises en charge d\'optique validées pour cette agence ce mois est de '.number_format($total, 0, ',', '.').' F.CFA. <br><strong>Cette prise en charge ne peut être validée sinon le montant de l\'agence sera de '.number_format($donnees_verif_plafond[0]->montant_total_mensuel+$montant_rembourse, 0, ',', '.').' F.CFA, alors que le plafond mensuel pour cette agence est de '.number_format($plafond_agence, 0, ',', '.').' F.CFA.</strong></span>">
                    ';
                    exit();
                }
            }
        }

        # VERIFICATION PRISE EN CHARGE OPTIQUE PRISE AVANT 2 ANS
        if($radical == 'OP')
        {
            $verif_deux_ans = $all_model->verifie_la_derniere_prise_de_lunettes_de_l_assure($matricule);

            if(count($verif_deux_ans) > 0)
            {
                if($verif_deux_ans[0]->derniere_pch != NULL)
                {
                    $date1 = new DateTime($verif_deux_ans[0]->derniere_pch);
                    $date2 = new DateTime(dateheure(3));

                    // Calculer la différence entre les deux dates
                    $interval = $date1->diff($date2);

                    // Vérifier si la différence est de 2 ans ou plus
                    if ($interval->y > 2 || ($interval->y == 2 && $interval->m >= 0 && $interval->d >= 0)){}
                    else
                    {
                        echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="message" value="La dernière prise en charge d\'optique a été prise le <strong>'.date_fr($verif_deux_ans[0]->derniere_pch).'</strong>.<br>L\'assuré devra attendre 2 ans après cette date pour bénéficier d\'une prise en charge d\'optique.">
                        ';
                        exit();
                    }
                }
            }
        }

        if($radical == 'SD')
        {
            $numero_prise_en_charge = genere_numero_prise_en_charge('dentaire', 'numdemandedent', 'prischar', 'numpch', $radical);
        }else
        {
            $numero_prise_en_charge = genere_numero_prise_en_charge('demandeprischar', 'numdemande', 'prischar', 'numpch', $radical);
        }

        # VERIFIONS QUE LE NUMERO DE LA PRISE EN CHARGE N'EXISTE PAS
        $donnees_verif = $all_model->get_table_where('prischar', 'numpch', $numero_prise_en_charge);
        if(count($donnees_verif) != 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Cette prise en charge est déjà validée.">
            ';
            exit();
        }

        # ENREGISTREMENT DANS PRISCHAR
        $donnees = array(
                        'numpch' => $numero_prise_en_charge,
                        'natpch' => $natpch,
                        'typepch' => $typepch,
                        'datepch' => dateheure(3),
                        'codgaran' => $codgaran,
                        'codpresta' => $codpresta,
                        'taux' => $taux,
                        'debsej' => $debut_sejour,
                        'finsej' => $fin_sejour,
                        'sejour' => $nombre_jour,
                        'dateprol' => $date_prolongation,
                        'codetrace' => 0,
                        'tickmod' => $ticket_moderateur,
                        'montsoin' => $montant_soin,
                        'montremb' => $montant_rembourse,
                        'matricule' => $matricule,
                        'motifhosp' => $motif_hospitalisation,
                        'plafmembre1' => $montant_chambre,
                        'datetraite' => dateheure(3),
                        'heuretraite' => dateheure(5),
                        'codcomp' => $codcomp,
                        'login' => session()->get('userdata')['user_name'],
                        'observation' => $observation,
                        'contactpatient' => $contact_patient,
                        'montant_ami' => $montant_ami,
                        'agence_optique' => $agence
                        );
        $all_model->add_ligne('prischar', $donnees);

        # ENREGISTREMENT DU CODE DE VALIDATION POUR LES DEMANDE D'OPTIQUE
        if($radical == 'OP')
        {
            $code = code_validation_demande();
            $donnees_code = array('codevalidation' => $code,
                                'matricule' => $matricule,
                                'codpresta' => $codpresta,
                                'numdemande' => $numero_prise_en_charge,
                                'compris' => 1
                                );
            $all_model->add_ligne('codevaldemande', $donnees_code);
        }

        $page_data['contact_patient'] = "";
        $page_data['message'] = "";
        $page_data['num_demande'] = $numero_prise_en_charge;
        $page_data['class'] = "success";
        $page_data['bandeau'] = "DEMANDE VALIDEE : ".$numero_prise_en_charge;
        $page_data['controller_impression'] = "imprimer";

        # FORMULAIRE D'ENVOI DE SMS
        Cache::flush();
        return view('ajax/traiter_demandes/form_envoi_sms', $page_data);
    }

    public function valider_demande_analyse_radio(Request $req)
    {
        $all_model = new All_model();

        # RECUPERATION DE TOUTES LES DONNEES
        $examens_valides = $req->input('examens_valides') ?? NULL;
        $page_data['taux'] = $taux = $req->input('taux') ?? NULL;
        $type_prise_en_charge = $req->input('type_prise_en_charge') ?? NULL;
        $page_data['num_demande'] = $num_demande = $req->input('num_demande') ?? NULL;
        $page_data['contact_patient'] = $contact_patient = $req->input('contact_patient') ?? NULL;
        $matricule = $req->input('matricule') ?? NULL;
        $codcomp = $req->input('codcomp') ?? NULL;
        $codpresta = $req->input('codpresta') ?? NULL;
        $medecin = $req->input('medecin') ?? NULL;
        $specialitemed = $req->input('specialitemed') ?? NULL;
        $renseigclini = $req->input('renseigclini') ?? NULL;
        $montant_psang_souscrit = $req->input('montant_psang_souscrit') ?? NULL;
        $montant_psang_applique = $req->input('montant_psang_applique') ?? NULL;

        # VERIFIONS QUE LE NUMERO DE LA PRISE EN CHARGE N'EXISTE PAS
        $donnees_verif = $all_model->get_table_where('bondanalyse', 'numbonanal', $num_demande);
        if(count($donnees_verif) != 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Cette prise en charge est déjà validée.">
            ';
            exit();
        }

        # ENREGISTREMENT DANS LA TABLE DETAILANAL detailanal
        $montant_total = 0;
        $montant_total_applique = 0;
        $montant_total_souscrit = 0;
        foreach($examens_valides as $value)
        {
            $decoup_examen = explode('|', $value);
            $numbonanal = $decoup_examen[0];
            $numexam = $decoup_examen[1];
            $denomination = $decoup_examen[2];
            $cotation = $decoup_examen[3];
            $valeur_b_z_montant_souscrit = $decoup_examen[4];
            $valeur_b_z_montant_applique = $decoup_examen[5];

            $montant_applique = $valeur_b_z_montant_applique;
            $montant_souscrit = $valeur_b_z_montant_souscrit;

            $donnees_detailanal = array('denomination' => $denomination,
                                        'cot' => $cotation,
                                        'numbonanal' => $numbonanal,
                                        'numexam' => $numexam,
                                        'valeur_b_z_montant_souscrit' => $valeur_b_z_montant_souscrit,
                                        'valeur_b_z_montant_applique' => $valeur_b_z_montant_applique
            );
            $all_model->add_ligne('detailanal', $donnees_detailanal);

            $montant_total_applique += $montant_applique;
            $montant_total_souscrit += $montant_souscrit;
        }

        # CALCUL DES PARTS
        $part_sogemad = $montant_total_souscrit*$taux/100;
        $ticket_moderateur = $montant_total_applique - $part_sogemad;

        # ENREGISTREMENT DANS DANS LA TABLE BONDANALYSE
        $donnees_bondanalyse = array('numbonanal' => $num_demande,
                                    'matricule' => $matricule,
                                    'datebon' => dateheure(3),
                                    'libaffection' => $renseigclini,
                                    'medtraitrant' => $medecin,
                                    'datetraite' => dateheure(3),
                                    'heuretraite' => dateheure(5),
                                    'codpresta' => $codpresta,
                                    'codcomp' => $codcomp,
                                    'login' => session()->get('userdata')['user_name'],
                                    'specialitemed' => $specialitemed,
                                    'montant_brut' => $montant_total_applique,
                                    'part_sogemad' => $part_sogemad,
                                    'ticket_moderateur' => $ticket_moderateur,
                                    'montant_psang_souscrit' => $montant_psang_souscrit,
                                    'montant_psang_applique' => $montant_psang_applique
                                    );
        $all_model->add_ligne('bondanalyse', $donnees_bondanalyse);

        # ENREGISTREMENT DU CODE DE VALIDATION
        $code = code_validation_demande();
        $donnees_code = array('codevalidation' => $code,
                            'matricule' => $matricule,
                            'codpresta' => $codpresta,
                            'numdemande' => $num_demande,
                            'compris' => 1
                            );
        $all_model->add_ligne('codevaldemande', $donnees_code);

        # MISE A JOUR DU CHAMP etatdemande
        $donnees_traite = array('etatdemande' => 'traite');
        $all_model->update_ligne('demandeprischar', $donnees_traite, 'numdemande', $num_demande);

        # PREPARATION DU MESSAGE
        $page_data['message'] = "Prise en charge No ".$num_demande." accordée. Code: ".$code;
        $page_data['class'] = "success";
        $page_data['bandeau'] = "DEMANDE ACCORDEE : ".$num_demande;
        $page_data['controller_impression'] = "impression_bon_biologie_imagerie";

        # FORMULAIRE D'ENVOI DE SMS
        Cache::flush();
        return view('ajax/traiter_demandes/form_envoi_sms', $page_data);
    }

    public function recherche_info_garantie(Request $req)
    {
        $all_model = new All_model();
        $codprod = $req->input('codprod') ?? "";
        $nature_prise_en_charge = $req->input('nature_prise_en_charge') ?? "";
        $decoup = explode('|', $nature_prise_en_charge);
        $garantie_natpch = codgaran_natpch_prischar($decoup[1]);

        $page_data['infos_garantie'] = $all_model->get_garantieproduit_infos($codprod, $garantie_natpch['garantie']);
        return view('ajax/traiter_demandes/charge_infos_garantie', $page_data);
    }

    public function libere_demande_prischar(Request $req)
    {
        $all_model = new All_model();
        $table = $req->input('table') ?? "";
        $champ = $req->input('champ') ?? "";
        $numpch = $req->input('numpch') ?? "";
        $donnees_maj = ['login_traitement_en_cours' => null];
        $all_model->update_ligne($table, $donnees_maj, $champ, $numpch);
        Cache::flush();
    }

    public function imprimer(Request $req, $radical, $numero = null)
    {
        $all_model = new All_model();
        $page_data['numpch'] = $numpch = \App\Support\RequestNumber::fromRouteParts($radical, $numero);
        $page_data['donnees'] = $all_model->infos_de_la_prise_en_charge($numpch);
        $page_data['donnees_code'] = $all_model->get_table_where('codevaldemande', 'numdemande', $numpch);
        // var_dump($page_data['donnees_code']); exit;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/clinique/impressions/etat_prise_charge_hospit_maternite_soins_dentaire_optique_reeducation', $page_data);
        return $pdf->stream('Attestation de prise en charge.pdf');
    }

    public function imprimer_public(Request $req, $radical, $numero, $token)
    {
        $numpch = \App\Support\RequestNumber::fromRouteParts($radical, $numero);
        $expected = hash_hmac('sha256', $numpch, config('app.key'));
        if (!hash_equals($expected, $token)) {
            abort(403);
        }
        $all_model = new All_model();

        if ($req->isMethod('post')) {
            $code_validation = $req->input('code_validation') ?? "";
            $donnees_code = $all_model->infos_code_validation_verif_simple($numpch);

            if (count($donnees_code) === 0) {
                return view('ajax/clinique/impressions/verification_code_validation_public', [
                    'numpch' => $numpch,
                    'radical' => $radical,
                    'numero' => $numero,
                    'token' => $token,
                    'code_validation' => $code_validation,
                    'error' => "Le numéro de prise en charge saisi est incorrect ou ne nécessite pas d'être validé avant impression.",
                ]);
            }

            if ($donnees_code[0]->codevalidation != $code_validation) {
                return view('ajax/clinique/impressions/verification_code_validation_public', [
                    'numpch' => $numpch,
                    'radical' => $radical,
                    'numero' => $numero,
                    'token' => $token,
                    'code_validation' => $code_validation,
                    'error' => "Le code de validation saisi est incorrect.",
                ]);
            }

            $all_model->update_ligne('codevaldemande', ['imprime' => 1], 'numdemande', $numpch);

            $page_data['numpch'] = $numpch;
            $page_data['donnees'] = $all_model->infos_de_la_prise_en_charge($numpch);
            $page_data['donnees_code'] = $all_model->get_table_where('codevaldemande', 'numdemande', $numpch);
            $page_data['public_qr_validated'] = true;

            # GENERATION DU PDF
            $pdf = PDF::loadView('ajax/clinique/impressions/etat_prise_charge_hospit_maternite_soins_dentaire_optique_reeducation', $page_data);
            return $pdf->stream('Attestation de prise en charge.pdf');
        }

        return view('ajax/clinique/impressions/verification_code_validation_public', [
            'numpch' => $numpch,
            'radical' => $radical,
            'numero' => $numero,
            'token' => $token,
        ]);
    }

    public function statistique(Request $req){
        $chartConfig = [
        'type' => 'bar',
        'data' => [
            'labels' => ['Rouge', 'Bleu', 'Jaune', 'Vert', 'Violet'],
            'datasets' => [[
                'label' => 'Votes',
                'data' => [12, 19, 3, 5, 2],
                'backgroundColor' => [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(153, 102, 255, 0.2)'
                ],
                'borderColor' => [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                'borderWidth' => 1
            ]]
        ]
    ];

    // 1. Génération URL QuickChart
    $chartUrl = 'https://quickchart.io/chart?c=' . urlencode(json_encode($chartConfig));

    // 2. Télécharger l’image avec Guzzle
    $client = new Client();
    $response = $client->get($chartUrl);

    // 3. Convertir en Base64
    $imageData = base64_encode($response->getBody());
    $imageBase64 = 'data:image/png;base64,' . $imageData;

         # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/graphes_stats/resultat_recherche_graphes2', ["chart"=>$imageBase64])->setOptions(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);;
        return $pdf->stream('statistique.pdf');
    }

    public function code(Request $req, $radical, $numero = null)
    {
        $all_model = new All_model();
        $page_data['numpch'] = $numpch = \App\Support\RequestNumber::fromRouteParts($radical, $numero);
        $page_data['donnees_code'] = $all_model->infos_code_validation($numpch);

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/clinique/impressions/etat_code_validation_optique', $page_data);
        return $pdf->stream('Code de validation.pdf');
    }

    public function verifier_code_validation(Request $req)
    {
        $all_model = new All_model();
        $numpch = $page_data['numpch'] = $req->input('numpch') ?? "";
        $code_validation = $page_data['code_validation'] = $req->input('code_validation') ?? "";

        $donnees_code = $page_data['donnees_code'] = $all_model->infos_code_validation_verif_simple($numpch);
        if(count($donnees_code) === 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Le numéro de prise en charge saisi est incorrect ou ne nécessite pas d\'être validé avant impression.<br>Saisissez le numéro de la prise en charge et son code de validation svp.">
            ';
            exit();
        }else
        {
            if($donnees_code[0]->codpresta != session()->get('userdata')['user_codpresta'])
            {
                echo $donnees_code[0]->codpresta;
                echo session()->get('userdata')['user_codpresta'];
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Cette prise en charge n\'est pas adressée à votre centre.<br>Il est donc impossible de l\'imprimer.">
                ';
                exit();
            }

            if($donnees_code[0]->codevalidation != $code_validation)
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le code de validation saisi est incorrect.<br>Saisissez le code de validation correct svp.">
                ';
                exit();
            }

            $donnees = array('imprime' => 1);
            $all_model->update_ligne('codevaldemande', $donnees, 'numdemande', $numpch);

            # SUCCES
            echo '
                <input type="hidden" id="status" value="succes">
                <input type="hidden" id="numpch" value="{{$numpch}}">
                ';
        }
    }

    public function visualisation_tab(Request $req)
    {
        $page_data['status'] = $status = $req->input('status') ?? "";
        if($status == 'accordees'){$page_data['class'] = "success"; $page_data['bandeau'] = "Affichage des demandes de prise en charge accordées";}
        if($status == 'en_attente'){$page_data['class'] = "warning"; $page_data['bandeau'] = "Affichage des demandes de prise en charge en attente";}
        if($status == 'refusees'){$page_data['class'] = "danger"; $page_data['bandeau'] = "Affichage des demandes de prise en charge refusées";}
        if($status == 'bons_analyse'){$page_data['class'] = "primary"; $page_data['bandeau'] = "Gestion des Bons d'Analyse et Prélèvements";}
        return view('ajax/visualisation/form', $page_data);
    }

    public function gestion_bons_analyse(Request $req)
    {
        $date_debut = $req->input('date_debut');
        $date_fin = $req->input('date_fin');
        $prelevement = $req->input('prelevement');
        $numbon = trim($req->input('numbon') ?? '');
        $page = $req->input('page', 1);
        $items_per_page = $req->input('items_per_page', 20);
        $offset = ($page - 1) * $items_per_page;

        // Construction de la requête de base
        $query = DB::table('bondanalyse')
            ->leftJoin('adherent', 'bondanalyse.matricule', '=', 'adherent.matricule')
            ->leftJoin('presta', 'bondanalyse.codpresta', '=', 'presta.codpresta')
            ->select([
                'bondanalyse.numbonanal',
                'bondanalyse.datebon',
                'bondanalyse.matricule',
                'bondanalyse.libaffection',
                'bondanalyse.prelevement',
                'bondanalyse.montant_brut',
                'adherent.nomassure',
                'presta.nompresta'
            ])
            ->where('bondanalyse.annule', 0);

        if ($numbon !== '') {
            $query->where('bondanalyse.numbonanal', $numbon);
        } else {
            $query->whereBetween('bondanalyse.datebon', [$date_debut, $date_fin]);
        }

        // Filtre par statut de prélèvement si spécifié
        if ($prelevement !== null && $prelevement !== '') {
            $query->where('bondanalyse.prelevement', $prelevement);
        }

        // Compter le total
        $total = (clone $query)->count();

        // Récupérer les bons avec pagination
        $bons = $query->orderBy('bondanalyse.datebon', 'desc')
            ->orderBy('bondanalyse.numbonanal', 'desc')
            ->offset($offset)
            ->limit($items_per_page)
            ->get();

        // Charger les détails en une seule requête pour éviter le N+1
        $bonIds = $bons->pluck('numbonanal')->filter()->unique()->values();
        $detailsByBon = collect();

        if ($bonIds->isNotEmpty()) {
            $detailsByBon = DB::table('detailanal')
                ->select([
                    'numbonanal',
                    'numdetailanal',
                    'denomination',
                    'valeur_b_z_montant_souscrit',
                    'valeur_b_z_montant_applique'
                ])
                ->whereIn('numbonanal', $bonIds)
                ->get()
                ->groupBy('numbonanal');
        }

        foreach ($bons as $bon) {
            $bon->details = $detailsByBon->get($bon->numbonanal, collect());
        }

        return response()->json([
            'success' => true,
            'bons' => $bons,
            'total' => $total,
            'page' => $page,
            'items_per_page' => $items_per_page,
            'total_pages' => ceil($total / $items_per_page)
        ]);
    }

    public function mise_a_jour_prelevement(Request $req)
    {
        try {
            \Log::info('Appel mise_a_jour_prelevement', [
                'input' => $req->all(),
                'ip' => $req->ip(),
                'user_id' => auth()->id() ?? null,
            ]);

            $numbonanal = $req->input('numbonanal');
            $prelevement = $req->input('prelevement');

            if ($prelevement === null || $prelevement === '') {
                \Log::warning('Statut de prélèvement invalide', ['numbonanal' => $numbonanal, 'prelevement' => $prelevement]);
                return response()->json([
                    'success' => false,
                    'message' => 'Statut de prélèvement invalide'
                ], 400);
            }

            // Vérifier que le bon existe
            $bon = DB::table('bondanalyse')
                ->where('numbonanal', $numbonanal)
                ->where('annule', 0)
                ->first();

            if (!$bon) {
                \Log::warning('Bon d\'analyse non trouvé', ['numbonanal' => $numbonanal]);
                return response()->json([
                    'success' => false,
                    'message' => 'Bon d\'analyse non trouvé'
                ], 404);
            }

            if ((string) ($bon->prelevement ?? '') === (string) $prelevement) {
                $action = $prelevement == 1 ? 'activé' : 'désactivé';
                \Log::info('Aucune modification à faire, déjà à jour', ['numbonanal' => $numbonanal, 'prelevement' => $prelevement]);
                return response()->json([
                    'success' => true,
                    'message' => "Le prélèvement est déjà {$action} pour le bon {$numbonanal}",
                    'numbonanal' => $numbonanal,
                    'prelevement' => $prelevement
                ]);
            }

            // Mettre à jour le prélèvement
            $updated = DB::table('bondanalyse')
                ->where('numbonanal', $numbonanal)
                ->update([
                    'prelevement' => $prelevement
                ]);

            \Log::info('Résultat update bondanalyse', ['numbonanal' => $numbonanal, 'prelevement' => $prelevement, 'updated' => $updated]);

            if ($updated) {
                $action = $prelevement == 1 ? 'activé' : 'désactivé';
                return response()->json([
                    'success' => true,
                    'message' => "Le prélèvement a été {$action} avec succès pour le bon {$numbonanal}",
                    'numbonanal' => $numbonanal,
                    'prelevement' => $prelevement
                ]);
            } else {
                \Log::warning('Aucune modification effectuée sur bondanalyse', ['numbonanal' => $numbonanal, 'prelevement' => $prelevement]);
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune modification effectuée'
                ], 400);
            }
        } catch (\Throwable $e) {
            \Log::error('Exception mise_a_jour_prelevement', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'input' => $req->all()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur: ' . $e->getMessage()
            ], 500);
        }
    }

    public function modifier_b_z_montant(Request $req)
    {
        $numdetailanal = $req->input('numdetailanal');
        $nouveau_montant = $req->input('nouveau_montant');
        $type_montant = $req->input('type_montant'); // 'souscrit' ou 'applique'

        // Vérifier que le détail existe
        $detail = DB::table('detailanal')
            ->where('numdetailanal', $numdetailanal)
            ->first();

        if (!$detail) {
            return response()->json([
                'success' => false,
                'message' => 'Détail d\'analyse non trouvé'
            ], 404);
        }

        // Valider le montant
        if (!is_numeric($nouveau_montant) || $nouveau_montant < 0) {
            return response()->json([
                'success' => false,
                'message' => 'Le montant doit être un nombre positif'
            ], 400);
        }

        // Déterminer le champ à mettre à jour
        $champ = $type_montant === 'souscrit' ? 'valeur_b_z_montant_souscrit' : 'valeur_b_z_montant_applique';

        // Si aucune modification effective, retourner un succès explicite
        if ((string) $detail->$champ === (string) $nouveau_montant) {
            $type_texte = $type_montant === 'souscrit' ? 'souscrit' : 'appliqué';
            return response()->json([
                'success' => true,
                'message' => "Le montant {$type_texte} est inchangé pour le détail {$numdetailanal}",
                'numdetailanal' => $numdetailanal,
                'nouveau_montant' => $nouveau_montant,
                'type_montant' => $type_montant
            ]);
        }

        // Mettre à jour le montant
        $updated = DB::table('detailanal')
            ->where('numdetailanal', $numdetailanal)
            ->update([
                $champ => $nouveau_montant
            ]);

        if ($updated) {
            $type_texte = $type_montant === 'souscrit' ? 'souscrit' : 'appliqué';
            return response()->json([
                'success' => true,
                'message' => "Le montant {$type_texte} a été modifié avec succès pour le détail {$numdetailanal}",
                'numdetailanal' => $numdetailanal,
                'nouveau_montant' => $nouveau_montant,
                'type_montant' => $type_montant
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Aucune modification effectuée'
            ], 400);
        }
    }

    public function rechercher_information_bon(Request $req)
    {
        $all_model = new All_model();
        $numero_bon = strtoupper(trim($req->input('numero_bon') ?? ""));
        $matricule_assure = $req->input('matricule_assure') ?? "";

        $resultats = [];
        $info_assure = null;
        $historique = [];

        // Recherche dans les différentes tables de bons
        try {
            // 1. Recherche dans medicservis (bons de pharmacie)
            if ($numero_bon) {
                $bon_pharmacie = DB::table('medicservis')
                    ->leftJoin('adherent', 'medicservis.matricule', '=', 'adherent.matricule')
                    ->leftJoin('presta', 'medicservis.codpresta', '=', 'presta.codpresta')
                    ->select(
                        'medicservis.*',
                        'adherent.nomassure',
                        'adherent.prenoms',
                        'adherent.datenais',
                        'adherent.sexe',
                        'adherent.tel',
                        'presta.nompresta',
                        DB::raw("'Pharmacie' as type_bon")
                    )
                    ->where(function($q) use ($numero_bon) {
                        $q->where('medicservis.numbon', $numero_bon)
                          ->orWhere('medicservis.numbon', 'like', $numero_bon . '%')
                          ->orWhere('medicservis.numbon_confort', $numero_bon)
                          ->orWhere('medicservis.numbon_confort', 'like', $numero_bon . '%');
                    })
                    ->first();

                if ($bon_pharmacie) {
                    $resultats[] = $bon_pharmacie;
                    $matricule_assure = $bon_pharmacie->matricule;
                }
            }

            // 1b. Recherche dans bon (bons de consultation)
            if ($numero_bon) {
                $bon_consultation = DB::table('bon')
                    ->leftJoin('adherent', 'bon.matricule', '=', 'adherent.matricule')
                    ->leftJoin('presta', 'bon.codpresta', '=', 'presta.codpresta')
                    ->select(
                        'bon.*',
                        'adherent.nomassure',
                        'adherent.prenoms',
                        'adherent.datenais',
                        'adherent.sexe',
                        'adherent.tel',
                        'presta.nompresta',
                        DB::raw("'Consultation' as type_bon")
                    )
                    ->where(function($q) use ($numero_bon) {
                        $q->where('bon.numbon', $numero_bon)
                          ->orWhere('bon.numbon', 'like', $numero_bon . '%');
                    })
                    ->first();

                if ($bon_consultation) {
                    $resultats[] = $bon_consultation;
                    $matricule_assure = $bon_consultation->matricule;
                }
            }

            // 2. Recherche dans prischar (hospitalisations, consultations, etc.)
            if ($numero_bon) {
                $prise_en_charge = DB::table('prischar')
                    ->leftJoin('adherent', 'prischar.matricule', '=', 'adherent.matricule')
                    ->leftJoin('presta', 'prischar.codpresta', '=', 'presta.codpresta')
                    ->select(
                        'prischar.*',
                        'adherent.nomassure',
                        'adherent.prenoms',
                        'adherent.datenais',
                        'adherent.sexe',
                        'adherent.tel',
                        'presta.nompresta',
                        DB::raw("CASE
                            WHEN prischar.numpch LIKE 'DENT%' OR prischar.numpch LIKE 'SD/%' THEN 'Soins Dentaires'
                            WHEN prischar.numpch LIKE 'OPTIQ%' OR prischar.numpch LIKE 'OP/%' THEN 'Optique'
                            ELSE 'Hospitalisation/Maternité'
                        END as type_bon")
                    )
                    ->where('prischar.numpch', $numero_bon)
                    ->first();

                if ($prise_en_charge) {
                    $resultats[] = $prise_en_charge;
                    $matricule_assure = $prise_en_charge->matricule;
                }
            }

            // 3. Recherche dans bondanalyse (analyses et radios)
            if ($numero_bon) {
                $bon_analyse = DB::table('bondanalyse')
                    ->leftJoin('adherent', 'bondanalyse.matricule', '=', 'adherent.matricule')
                    ->leftJoin('presta', 'bondanalyse.codpresta', '=', 'presta.codpresta')
                    ->select(
                        'bondanalyse.*',
                        'adherent.nomassure',
                        'adherent.prenoms',
                        'adherent.datenais',
                        'adherent.sexe',
                        'adherent.tel',
                        'presta.nompresta',
                        DB::raw("'Analyse/Radio' as type_bon")
                    )
                    ->where('bondanalyse.numbonanal', $numero_bon)
                    ->first();

                if ($bon_analyse) {
                    $resultats[] = $bon_analyse;
                    $matricule_assure = $bon_analyse->matricule;
                }
            }

            // 4. Si recherche par matricule
            if ($matricule_assure) {
                // Récupérer les informations de l'assuré
                $info_assure = DB::table('adherent')
                    ->leftJoin('police', 'adherent.polrempl', '=', 'police.polrempl')
                    ->leftJoin('client', 'police.numcli', '=', 'client.numcli')
                    ->leftJoin('produit', 'adherent.codprod', '=', 'produit.codprod')
                    ->select(
                        'adherent.*',
                        'client.nomcli',
                        'produit.libprod'
                    )
                    ->where('adherent.matricule', $matricule_assure)
                    ->first();

                // Récupérer l'historique des bons
                $historique_pharmacie = DB::table('medicservis')
                    ->leftJoin('presta', 'medicservis.codpresta', '=', 'presta.codpresta')
                    ->select(
                        'medicservis.numbon as numero',
                        'medicservis.Dateservi as date',
                        'medicservis.partsogemad as montant',
                        'presta.nompresta',
                        DB::raw("'Pharmacie' as type")
                    )
                    ->where('medicservis.matricule', $matricule_assure)
                    ->orderBy('medicservis.Dateservi', 'desc')
                    ->limit(20);

                $historique_prise_en_charge = DB::table('prischar')
                    ->leftJoin('presta', 'prischar.codpresta', '=', 'presta.codpresta')
                    ->select(
                        'prischar.numpch as numero',
                        'prischar.datepch as date',
                        'prischar.montsoin as montant',
                        'presta.nompresta',
                        DB::raw("CASE
                            WHEN prischar.numpch LIKE 'DENT%' OR prischar.numpch LIKE 'SD/%' THEN 'Soins Dentaires'
                            WHEN prischar.numpch LIKE 'OPTIQ%' OR prischar.numpch LIKE 'OP/%' THEN 'Optique'
                            ELSE 'Hospitalisation'
                        END as type")
                    )
                    ->where('prischar.matricule', $matricule_assure)
                    ->where(function($query) {
                        $query->where('prischar.annule', 0)
                              ->orWhereNull('prischar.annule');
                    })
                    ->orderBy('prischar.datepch', 'desc')
                    ->limit(20);

                $historique_analyse = DB::table('bondanalyse')
                    ->leftJoin('presta', 'bondanalyse.codpresta', '=', 'presta.codpresta')
                    ->select(
                        'bondanalyse.numbonanal as numero',
                        'bondanalyse.datebon as date',
                        'bondanalyse.montant_brut as montant',
                        'presta.nompresta',
                        DB::raw("'Analyse/Radio' as type")
                    )
                    ->where('bondanalyse.matricule', $matricule_assure)
                    ->where(function($query) {
                        $query->where('bondanalyse.annule', 0)
                              ->orWhereNull('bondanalyse.annule');
                    })
                    ->orderBy('bondanalyse.datebon', 'desc')
                    ->limit(20);

                // Union des historiques
                $historique = $historique_pharmacie
                    ->union($historique_prise_en_charge)
                    ->union($historique_analyse)
                    ->orderBy('date', 'desc')
                    ->get();
            }

            // Préparer les données pour la vue
            $page_data = [
                'resultats' => $resultats,
                'info_assure' => $info_assure,
                'historique' => $historique,
                'numero_bon' => $numero_bon,
                'matricule_assure' => $matricule_assure
            ];

            if (empty($resultats) && !$info_assure) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun bon trouvé avec ces critères de recherche.'
                ], 404);
            }

            return view('ajax/information_bon/resultats', $page_data);

        } catch (\Exception $e) {
            Log::error('Erreur recherche information bon: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la recherche: ' . $e->getMessage()
            ], 500);
        }
    }

    public function affiche_donnees_visualisation(Request $req)
    {
        $all_model = new All_model();
        $status = $req->input('status') ?? "";
        $date_debut = $req->input('date_debut') ?? "";
        $date_fin = $req->input('date_fin') ?? "";
        $num_demande = $req->input('num_demande') ?? "";
        $affichage_par = $req->input('affichage_par') ?? "";
        $type_selectionnee = $req->input('type_selectionnee') ?? "";
        $decoup = explode('|', $type_selectionnee);
        $page_data['type_affichage'] = $type_affichage = $decoup[0] ?? '';
        $table = $decoup[1] ?? '';
        $userData = session()->get('userdata', []);
        $userCodpresta = $userData['user_codpresta'] ?? 1;

        if ($status === 'toutes_demandes') {
            $userProfile = isset($userData['user_profil']) ? (int) $userData['user_profil'] : null;
            $includeGeneral = $userProfile !== null && $userProfile < 16;
            $includeDental = $userProfile !== null && ($userProfile === 17 || $userProfile < 16);
            $includeOptique = $userProfile !== null && ($userProfile === 16 || $userCodpresta == 1);
            $validated = $req->validate([
                'date_debut' => ['required', 'date_format:Y-m-d'],
                'date_fin' => ['required', 'date_format:Y-m-d', 'after_or_equal:date_debut'],
            ]);

            $dateDebut = $validated['date_debut'];
            $dateFinExclusive = (new \DateTimeImmutable($validated['date_fin']))->modify('+1 day')->format('Y-m-d');
            $makeDateFilters = function (string $prestaColumn, string $dateColumn) use ($userCodpresta, $dateDebut, $dateFinExclusive) {
                $prestaFilter = '';
                $bindings = ['date_debut' => $dateDebut, 'date_fin' => $dateFinExclusive];
                if ($userCodpresta != 1) {
                    $prestaFilter = " AND {$prestaColumn} = :codpresta ";
                    $bindings['codpresta'] = $userCodpresta;
                }

                return [$prestaFilter, " AND {$dateColumn} >= :date_debut AND {$dateColumn} < :date_fin ", $bindings];
            };

            $statusLabels = [
                'accordee' => 'Accordée',
                'refusee' => 'Refusée',
                'en_attente' => 'En attente',
            ];
            $categoryLabels = [
                'hospit_maternite' => 'Hospitalisation / maternité',
                'analyse_radio' => 'Analyse / radiologie',
                'soins_dentaires' => 'Soins dentaires',
                'optique' => 'Optique',
            ];
            $allowedCategories = [];
            if ($includeGeneral) {
                $allowedCategories = array_merge($allowedCategories, ['hospit_maternite', 'analyse_radio']);
            }
            if ($includeDental) {
                $allowedCategories[] = 'soins_dentaires';
            }
            if ($includeOptique) {
                $allowedCategories[] = 'optique';
            }
            $results = collect();
            $appendResults = function ($rows, string $requestStatus, string $category) use (&$results, $all_model, $statusLabels, $categoryLabels, $allowedCategories) {
                if (!in_array($category, $allowedCategories, true)) {
                    return;
                }

                foreach ($rows as $row) {
                    $number = $row->numbon ?? '';
                    $requestDate = $row->datedemande ?? null;
                    $requestTime = $row->heuredemande ?? null;
                    $contact = $row->contact_patient ?? '';

                    if ($number && (!$requestDate || !$contact)) {
                        $submitted = $category === 'soins_dentaires'
                            ? $all_model->informations_de_la_demande_soumise_soins_dentaires($number)
                            : $all_model->informations_de_la_demande_soumise($number);
                        if (!empty($submitted)) {
                            $requestDate = $requestDate ?: ($submitted[0]->datedemande ?? null);
                            $requestTime = $requestTime ?: ($submitted[0]->heuredemande ?? null);
                            $contact = $contact ?: ($submitted[0]->contact_patient ?? '');
                        }
                    }

                    $results->push((object) [
                        'numbon' => $number,
                        'matricule' => $row->matricule ?? '',
                        'nomassure' => $row->nomassure ?? '',
                        'contact_patient' => $contact,
                        'nompresta' => $row->nompresta ?? '',
                        'nomcli' => $row->nomcli ?? '',
                        'datedemande' => $requestDate ?: ($row->datetraite ?? null),
                        'heuredemande' => $requestTime ?: ($row->heuretraite ?? null),
                        'datetraite' => $row->datetraite ?? null,
                        'heuretraite' => $row->heuretraite ?? null,
                        'motifrefus' => $row->motifrefus ?? '',
                        'statut' => $requestStatus,
                        'statut_libelle' => $statusLabels[$requestStatus],
                        'categorie' => $categoryLabels[$category],
                    ]);
                }
            };

            if ($includeGeneral) {
                [$prestaFilter, $dateFilter, $bindings] = $makeDateFilters('prischar.codpresta', 'prischar.datepch');
                $appendResults(
                    $all_model->visualisation_hospitalisation_maternite_accordee(
                        $prestaFilter,
                        $dateFilter,
                        " AND ((prischar.annule = 0) OR (prischar.annule IS NULL))
                          AND numpch NOT LIKE 'ANA%' AND numpch NOT LIKE 'RAD%'
                          AND numpch NOT LIKE 'DENT%' AND numpch NOT LIKE 'SD/%'
                          AND numpch NOT LIKE 'OPTIQ%' AND numpch NOT LIKE 'OP/%' ",
                        $bindings
                    ),
                    'accordee',
                    'hospit_maternite'
                );

                [$prestaFilter, $dateFilter, $bindings] = $makeDateFilters('bondanalyse.codpresta', 'bondanalyse.datebon');
                $appendResults(
                    $all_model->visualisation_analyse_radio_accordee(
                        $prestaFilter,
                        $dateFilter,
                        " AND ((bondanalyse.annule = 0) OR (bondanalyse.annule IS NULL)) ",
                        $bindings
                    ),
                    'accordee',
                    'analyse_radio'
                );
            }

            if ($includeDental) {
                [$prestaFilter, $dateFilter, $bindings] = $makeDateFilters('prischar.codpresta', 'prischar.datepch');
                $appendResults(
                    $all_model->visualisation_soins_dentaires_accordee(
                        $prestaFilter,
                        $dateFilter,
                        " AND ((prischar.annule = 0) OR (prischar.annule IS NULL))
                          AND (numpch LIKE 'DENT%' OR numpch LIKE 'SD/%') ",
                        $bindings
                    ),
                    'accordee',
                    'soins_dentaires'
                );
            }

            if ($includeOptique) {
                [$prestaFilter, $dateFilter, $bindings] = $makeDateFilters('prischar.codpresta', 'prischar.datepch');
                $appendResults(
                    $all_model->visualisation_optique_accordee(
                        $prestaFilter,
                        $dateFilter,
                        " AND ((prischar.annule = 0) OR (prischar.annule IS NULL))
                          AND (numpch LIKE 'OPTIQ%' OR numpch LIKE 'OP/%') ",
                        $bindings
                    ),
                    'accordee',
                    'optique'
                );
            }

            if ($includeGeneral || $includeOptique) {
                [$prestaFilter, $dateFilter, $bindings] = $makeDateFilters('demandeprischar.codpresta', 'demandeprischar.date');

                if ($includeGeneral) {
                    $appendResults(
                        $all_model->visualisation_hospitalisation_maternite_analyse_radio_attente(
                            $prestaFilter,
                            $dateFilter,
                            " AND numdemande NOT LIKE 'ANA%' AND numdemande NOT LIKE 'RAD%'
                              AND numdemande NOT LIKE 'DENT%' AND numdemande NOT LIKE 'SD/%'
                              AND numdemande NOT LIKE 'OP%' ",
                            $bindings
                        ),
                        'en_attente',
                        'hospit_maternite'
                    );
                    $appendResults(
                        $all_model->visualisation_hospitalisation_maternite_analyse_radio_attente(
                            $prestaFilter,
                            $dateFilter,
                            " AND (numdemande LIKE 'ANA%' OR numdemande LIKE 'RAD%') ",
                            $bindings
                        ),
                        'en_attente',
                        'analyse_radio'
                    );
                }

                if ($includeOptique) {
                    $appendResults(
                        $all_model->visualisation_hospitalisation_maternite_analyse_radio_attente(
                            $prestaFilter,
                            $dateFilter,
                            " AND numdemande LIKE 'OP%' ",
                            $bindings
                        ),
                        'en_attente',
                        'optique'
                    );
                }

                if ($includeGeneral) {
                    $appendResults(
                        $all_model->visualisation_hospitalisation_maternite_analyse_radio_refusees(
                            $prestaFilter,
                            $dateFilter,
                            " AND numdemande NOT LIKE 'ANA%' AND numdemande NOT LIKE 'RAD%'
                              AND numdemande NOT LIKE 'DENT%' AND numdemande NOT LIKE 'SD/%'
                              AND numdemande NOT LIKE 'OP%' ",
                            $bindings
                        ),
                        'refusee',
                        'hospit_maternite'
                    );
                    $appendResults(
                        $all_model->visualisation_hospitalisation_maternite_analyse_radio_refusees(
                            $prestaFilter,
                            $dateFilter,
                            " AND (numdemande LIKE 'ANA%' OR numdemande LIKE 'RAD%') ",
                            $bindings
                        ),
                        'refusee',
                        'analyse_radio'
                    );
                }

                if ($includeOptique) {
                    $appendResults(
                        $all_model->visualisation_hospitalisation_maternite_analyse_radio_refusees(
                            $prestaFilter,
                            $dateFilter,
                            " AND numdemande LIKE 'OP%' ",
                            $bindings
                        ),
                        'refusee',
                        'optique'
                    );
                }
            }

            if ($includeDental) {
                [$dentairePrestaFilter, $dentaireDateFilter, $dentaireBindings] = $makeDateFilters('dentaire.prestataire', 'dentaire.datedemande');
                $appendResults(
                    $all_model->visualisation_dentaire_attente($dentairePrestaFilter, $dentaireDateFilter, ' ', $dentaireBindings),
                    'en_attente',
                    'soins_dentaires'
                );
                $appendResults(
                    $all_model->visualisation_dentaire_refusees($dentairePrestaFilter, $dentaireDateFilter, ' ', $dentaireBindings),
                    'refusee',
                    'soins_dentaires'
                );
            }

            $results = $results->sortByDesc(function ($row) {
                return trim(($row->datedemande ?? '') . ' ' . ($row->heuredemande ?? ''));
            })->values();
            $page_data['donnees'] = $results;
            $page_data['date_debut'] = $validated['date_debut'];
            $page_data['date_fin'] = $validated['date_fin'];
            $page_data['nombre_par_statut'] = [
                'accordee' => $results->where('statut', 'accordee')->count(),
                'refusee' => $results->where('statut', 'refusee')->count(),
                'en_attente' => $results->where('statut', 'en_attente')->count(),
            ];

            return view('ajax/visualisation/resultat_recherche_centre', $page_data);
        }

        // Optimisation : early return pour le cas le plus fréquent
        if ($status === 'bons_analyse') {
            // Sélectionne uniquement les colonnes nécessaires et indexées
            $query = DB::table('bondanalyse')
                ->select('bondanalyse.numbonanal', 'bondanalyse.datebon', 'bondanalyse.matricule', 'bondanalyse.prelevement', 'adherent.nomassure', 'presta.nompresta')
                ->leftJoin('adherent', 'bondanalyse.matricule', '=', 'adherent.matricule')
                ->leftJoin('presta', 'bondanalyse.codpresta', '=', 'presta.codpresta')
                ->select([
                    'bondanalyse.numbonanal',
                    'bondanalyse.datebon',
                    'bondanalyse.matricule',
                    'bondanalyse.prelevement',
                    'adherent.nomassure',
                    'presta.nompresta'
                ])
                ->where('bondanalyse.annule', 0);

            // Utilisation d'index sur codpresta, datebon, numbonanal
            if ($userCodpresta != 1) {
                $query->where('bondanalyse.codpresta', $userCodpresta);
            }
            if ($affichage_par === 'num_demande' && $num_demande) {
                $query->where('bondanalyse.numbonanal', $num_demande);
            } else if ($date_debut && $date_fin) {
                $query->whereBetween('bondanalyse.datebon', [$date_debut, $date_fin]);
            }

            // Limite stricte pour éviter surcharge mémoire, lazy() pour pagination côté front si besoin
            $page_data['donnees'] = $query->orderByDesc('bondanalyse.datebon')
                ->orderByDesc('bondanalyse.numbonanal')
                ->limit(200)
                ->get();
            return view('ajax/visualisation/resultat_recherche_bons_analyse', $page_data);
        }

        // Factorisation du filtre commun
        $buildCommonFilters = function (string $prestaColumn, string $numColumn, string $dateColumn) use ($userCodpresta, $affichage_par, $num_demande, $date_debut, $date_fin) {
            $suite_req_presta = "";
            $suite_req_date_num_demande = "";
            $bindings = [];
            if ($userCodpresta != 1) {
                $suite_req_presta = " AND {$prestaColumn} = :codpresta ";
                $bindings['codpresta'] = $userCodpresta;
            }
            if ($affichage_par === 'num_demande') {
                $suite_req_date_num_demande = " AND {$numColumn} = :num_demande ";
                $bindings['num_demande'] = $num_demande;
            } else {
                $suite_req_date_num_demande = " AND {$dateColumn} BETWEEN :date_debut AND :date_fin ";
                $bindings['date_debut'] = $date_debut;
                $bindings['date_fin'] = $date_fin;
            }
            return [$suite_req_presta, $suite_req_date_num_demande, $bindings];
        };

        // Utilisation d'un switch pour améliorer la lisibilité et la rapidité de sortie
        switch ($status) {
            case 'accordees':
                switch ($type_affichage) {
                    case 'hospit_maternite':
                        [$suite_req_presta, $suite_req_date_num_demande, $bindings] = $buildCommonFilters('prischar.codpresta', 'prischar.numpch', 'prischar.datepch');
                        $suite_req = " AND ((prischar.annule = 0) OR (prischar.annule IS NULL)) AND numpch NOT LIKE 'DENT%' AND numpch NOT LIKE 'SD/%' AND numpch NOT LIKE 'OPTIQ%' AND numpch NOT LIKE 'OP/%' ";
                        $page_data['donnees'] = $all_model->visualisation_hospitalisation_maternite_accordee($suite_req_presta, $suite_req_date_num_demande, $suite_req, $bindings);
                        break;
                    case 'analyse_radio':
                        [$suite_req_presta, $suite_req_date_num_demande, $bindings] = $buildCommonFilters('bondanalyse.codpresta', 'bondanalyse.numbonanal', 'bondanalyse.datebon');
                        $suite_req = "  AND ((bondanalyse.annule = 0) OR (bondanalyse.annule IS NULL)) ";
                        $page_data['donnees'] = $all_model->visualisation_analyse_radio_accordee($suite_req_presta, $suite_req_date_num_demande, $suite_req, $bindings);
                        break;
                    case 'soins_dentaires':
                        [$suite_req_presta, $suite_req_date_num_demande, $bindings] = $buildCommonFilters('prischar.codpresta', 'prischar.numpch', 'prischar.datepch');
                        $suite_req = " AND ((prischar.annule = 0) OR (prischar.annule IS NULL)) AND (numpch LIKE 'DENT%' OR numpch LIKE 'SD/%') ";
                        $page_data['donnees'] = $all_model->visualisation_soins_dentaires_accordee($suite_req_presta, $suite_req_date_num_demande, $suite_req, $bindings);
                        break;
                    case 'optique':
                        [$suite_req_presta, $suite_req_date_num_demande, $bindings] = $buildCommonFilters('prischar.codpresta', 'prischar.numpch', 'prischar.datepch');
                        $suite_req = " AND ((prischar.annule = 0) OR (prischar.annule IS NULL)) AND (numpch LIKE 'OPTIQ%' OR numpch LIKE 'OP/%') ";
                        $page_data['donnees'] = $all_model->visualisation_optique_accordee($suite_req_presta, $suite_req_date_num_demande, $suite_req, $bindings);
                        break;
                }
                return view('ajax/visualisation/resultat_recherche_accordee', $page_data);
            case 'en_attente':
                switch ($type_affichage) {
                    case 'hospit_maternite':
                        [$suite_req_presta, $suite_req_date_num_demande, $bindings] = $buildCommonFilters('demandeprischar.codpresta', 'demandeprischar.numdemande', 'demandeprischar.date');
                        $suite_req = " AND numdemande NOT LIKE 'ANA%' AND numdemande NOT LIKE 'RAD%' ";
                        $page_data['donnees'] = $all_model->visualisation_hospitalisation_maternite_analyse_radio_attente($suite_req_presta, $suite_req_date_num_demande, $suite_req, $bindings);
                        break;
                    case 'analyse_radio':
                        [$suite_req_presta, $suite_req_date_num_demande, $bindings] = $buildCommonFilters('demandeprischar.codpresta', 'demandeprischar.numdemande', 'demandeprischar.date');
                        $suite_req = " AND ((numdemande LIKE 'ANA%') OR (numdemande LIKE 'RAD%'))";
                        $page_data['donnees'] = $all_model->visualisation_hospitalisation_maternite_analyse_radio_attente($suite_req_presta, $suite_req_date_num_demande, $suite_req, $bindings);
                        break;
                    case 'soins_dentaires':
                        [$suite_req_presta, $suite_req_date_num_demande, $bindings] = $buildCommonFilters('dentaire.prestataire', 'dentaire.numdemandedent', 'dentaire.datedemande');
                        $suite_req = " ";
                        $page_data['donnees'] = $all_model->visualisation_dentaire_attente($suite_req_presta, $suite_req_date_num_demande, $suite_req, $bindings);
                        break;
                    case 'optique':
                        [$suite_req_presta, $suite_req_date_num_demande, $bindings] = $buildCommonFilters('demandeprischar.codpresta', 'demandeprischar.numdemande', 'demandeprischar.date');
                        $suite_req = " AND ((numdemande LIKE 'OP%') OR (numdemande LIKE 'OP%')) ";
                        $page_data['donnees'] = $all_model->visualisation_hospitalisation_maternite_analyse_radio_attente($suite_req_presta, $suite_req_date_num_demande, $suite_req, $bindings);
                        break;
                }
                return view('ajax/visualisation/resultat_recherche_attente', $page_data);
            case 'refusees':
                switch ($type_affichage) {
                    case 'hospit_maternite':
                        [$suite_req_presta, $suite_req_date_num_demande, $bindings] = $buildCommonFilters('demandeprischar.codpresta', 'demandeprischar.numdemande', 'demandeprischar.date');
                        $suite_req = " AND numdemande NOT LIKE 'ANA%' AND numdemande NOT LIKE 'RAD%' ";
                        $page_data['donnees'] = $all_model->visualisation_hospitalisation_maternite_analyse_radio_refusees($suite_req_presta, $suite_req_date_num_demande, $suite_req, $bindings);
                        break;
                    case 'analyse_radio':
                        [$suite_req_presta, $suite_req_date_num_demande, $bindings] = $buildCommonFilters('demandeprischar.codpresta', 'demandeprischar.numdemande', 'demandeprischar.date');
                        $suite_req = " AND ((numdemande LIKE 'ANA%') OR (numdemande LIKE 'RAD%')) ";
                        $page_data['donnees'] = $all_model->visualisation_hospitalisation_maternite_analyse_radio_refusees($suite_req_presta, $suite_req_date_num_demande, $suite_req, $bindings);
                        break;
                    case 'soins_dentaires':
                        [$suite_req_presta, $suite_req_date_num_demande, $bindings] = $buildCommonFilters('dentaire.prestataire', 'dentaire.numdemandedent', 'dentaire.datedemande');
                        $suite_req = " ";
                        // Pour les demandes refusées en soins dentaires, utiliser la requête sur la table dentaire avec etatdemande = 'refuse'
                        $page_data['donnees'] = $all_model->visualisation_dentaire_refusees($suite_req_presta, $suite_req_date_num_demande, $suite_req, $bindings);                        break;
                    case 'optique':
                        [$suite_req_presta, $suite_req_date_num_demande, $bindings] = $buildCommonFilters('demandeprischar.codpresta', 'demandeprischar.numdemande', 'demandeprischar.date');
                        $suite_req = " AND ((numdemande LIKE 'OP%') OR (numdemande LIKE 'OP%')) ";
                        $page_data['donnees'] = $all_model->visualisation_hospitalisation_maternite_analyse_radio_attente($suite_req_presta, $suite_req_date_num_demande, $suite_req, $bindings);
                        break;
                }
                return view('ajax/visualisation/resultat_recherche_refuses', $page_data);
        }
    }

    public function affiche_donnees_tableau_bord(Request $req)
    {
        $all_model = new All_model();
        $date_debut = $req->input('date_debut') ?? "";
        $date_fin = $req->input('date_fin') ?? "";
        $type_de_bon = $req->input('type_de_bon') ?? "";
        $page_data = [
            'date_debut' => $date_debut,
            'date_fin' => $date_fin,
        ];

        # CONSULTATION
        if(($type_de_bon == 'consultations_clinique')||($type_de_bon == 'consultation_dentaires'))
        {
            $page_data['donnees'] = $all_model->tableau_de_bord_donnees_consultations($date_debut, $date_fin, session()->get('userdata')['user_codpresta']);
            return view('ajax/tableau_de_bord/resultat_recherche_consultations', $page_data);
        }

        # ANALYSE & RADIO
        if($type_de_bon == 'analyse_radio')
        {
            $page_data['donnees'] = $all_model->tableau_de_bord_donnees_analyse_radio($date_debut, $date_fin, session()->get('userdata')['user_codpresta']);
            return view('ajax/tableau_de_bord/resultat_recherche_analyse_radio', $page_data);
        }

        # HOSPIT MATERNITE (TOUT CE QUI SE TROUVE DANS LA TABLE PRISCHAR)
        if(($type_de_bon == 'hospit_maternite')||($type_de_bon == 'soins_dentaires')||($type_de_bon == 'optique'))
        {
            $page_data['donnees'] = $all_model->tableau_de_bord_donnees_hospit_maternite($date_debut, $date_fin, session()->get('userdata')['user_codpresta']);
            return view('ajax/tableau_de_bord/resultat_recherche_hospit_maternite_soins_dentaires_optiques', $page_data);
        }

        # PHARMACIE
        if(($type_de_bon == 'bon_non_complementaires')||($type_de_bon == 'bon_complementaires')||($type_de_bon == 'tout_bons_confondus'))
        {
            if($type_de_bon == 'bon_non_complementaires'){$suite_req_complementaire = " AND complementaire = 0 ";}
            if($type_de_bon == 'bon_complementaires'){$suite_req_complementaire = " AND complementaire = 1 ";}
            if($type_de_bon == 'tout_bons_confondus'){$suite_req_complementaire = "";}

            $page_data['donnees'] = $all_model->tableau_de_bord_donnees_pharmacie($date_debut, $date_fin, session()->get('userdata')['user_codpresta'], $suite_req_complementaire);
            return view('ajax/tableau_de_bord/resultat_recherche_pharmacie', $page_data);
        }
    }

    public function recherche_donnees_bon_a_facturer(Request $req)
    {
        $all_model = new All_model();
        $page_data['bandeau'] = "Page de facturation des hospitalisations, mises en observation et soins infirmiers";
        $page_data['recherche_bon'] = "oui";
        $page_data['numbon'] = $numbon = $req->input('numbon') ?? "";
        $page_data['donnees_facturation'] = $all_model->donnees_bon_a_facturer(session()->get('userdata')['user_codpresta'], $numbon);
        return view('ajax/formulaires_universels/facturation_interne', $page_data);
    }

    public function enregistrer_facturation_interne(Request $req)
    {
        $all_model = new All_model();

        $montant_facture = $req->input('montant_facture');
        $numbon = $req->input('numbon');
        $donnee_verif = $all_model->get_table_where('facturation_hospit', 'numpchr', $numbon);

        if(count($donnee_verif) > 0)
        {
            # MAJ DES MONTANT DANS LA TABLE facturation_hospit
            $donnees_montant = array('montgaran' => $montant_facture, 'montaccorde' => $montant_facture);
            $all_model->update_ligne('facturation_hospit', $donnees_montant, 'numpchr', $numbon);

            # MISE A JOUR DES CHAMPS montsoin, montremb ET tickmod DANS LA TABLE prischar
            $donnees_montant = array('montsoin' => $montant_facture, 'montremb' => $montant_facture, 'tickmod' => 0);
            $all_model->update_ligne('prischar', $donnees_montant, 'numpch', $numbon);

        }else
        {
            # AJOUT DANS LA TABLE facturation_hospit
            $donnees = array(
                'numpchr' => $numbon,
                'idgarhospit' => 13,
                'montgaran' => $montant_facture,
                'montaccorde' => $montant_facture,
                'montrefus' => 0,
                'traiter' => 0,
            );
            $all_model->add_ligne('facturation_hospit', $donnees);

            # MISE A JOUR DES CHAMPS montsoin, montremb ET tickmod DANS LA TABLE prischar
            $donnees_montant = array('montsoin' => $montant_facture, 'montremb' => $montant_facture, 'tickmod' => 0);
            $all_model->update_ligne('prischar', $donnees_montant, 'numpch', $numbon);
        }
    }

    public function appelle_formulaire_facturation_mensuelle(Request $req)
    {
        return view('ajax/formulaires_universels/formulaire_facturation_mensuelle');
    }


        /**
     * Affiche la page publique de sélection du prestataire pour visualiser
     * le bordereau mensuel (sans se connecter en tant que prestataire).
     */
    public function page_bordereau_prestataire(Request $req)
    {
        $prestataires = DB::table('presta')->select('codpresta','nompresta','codtypets')->orderBy('nompresta')->get();
        return view('facturation_prestataire', ['prestataires' => $prestataires]);
    }
        public function afficheDonneesFacturationMensuelle(Request $req)
    {
        return $this->affiche_donnees_facturation_mensuelle($req);
    }

    public function affiche_donnees_facturation_mensuelle(Request $req)
    {
        $service = new FacturationPrestataire();

        try {
            $contexte = $service->contexte(session()->get('userdata') ?? [], $req->input('codpresta'));
            $type = $service->type($contexte, $req->input('type_de_facturation'));
            $periode = $service->periode($req->input('annee'), $req->input('mois'));
        } catch (ErreurFacturation $erreur) {
            return response()->json(['success' => false, 'message' => $erreur->getMessage()], $erreur->statut());
        }

        $page_data = [
            'codpresta_facturation' => $contexte['codpresta'],
            'profil_facturation'    => $contexte['profil'],
            'mois'                  => $req->input('mois') ?? '',
            'annee'                 => $req->input('annee') ?? '',
            'type_de_facturation'   => $req->input('type_de_facturation') ?? '',
            'periode_facture'       => $periode,
            'libelle_facture'       => $type['libelle'],
            'acte_interne'          => $type['acte_interne'],
            'factures_deposees'     => $service->factures_deposees($contexte, $type, $periode),
        ];

        # OPTIQUE : l'opticien choisit ses bons ; la liste montre aussi ceux déjà facturés (réimpression)
        if ($type['cle'] === 'optique') {
            $page_data['donnees'] = collect((new All_model())->facture_prises_charge($contexte['codpresta'], $periode, ' AND natpch = 3 ', $contexte['profil']))
                ->sortBy('numcli')->values();
            return view('ajax/facturation_mensuelle/tableau_donnees_facturation_mensuelle_optique', $page_data);
        }

        # PERIODE DEJA FACTUREE DANS L'ANCIEN CIRCUIT
        $historique = $service->facture_historique($contexte, $type, $periode);
        if ($historique !== null) {
            $page_data['facture_validee'] = true;
            $page_data['id_facture'] = $historique->numrecep;
            $page_data['donnees'] = collect();
            return view('ajax/facturation_mensuelle/tableau_donnees_facturation_mensuelle', $page_data);
        }

        # BONS PAS ENCORE FACTURES (ceux déjà rattachés à une facture sont exclus)
        $page_data['donnees'] = $service->bons_a_facturer($contexte, $type, $periode);
        if ($page_data['donnees']->isEmpty() && $page_data['factures_deposees']->isNotEmpty()) {
            $page_data['facture_validee'] = true;
        }

        return view('ajax/facturation_mensuelle/tableau_donnees_facturation_mensuelle', $page_data);
    }

    // public function affiche_donnees_facturation_mensuelle(Request $req)
    // {
    //     $all_model = new All_model();

    //     #INITIALISATION DES RESULTATS DES REQUETES
    //     $bons_consultation = [];
    //     $bons_prischar = [];
    //     $bons_analyse_radio = [];
    //     $bons_complementaires = [];
    //     $bons_non_complementaires = [];
    //     $page_data['acte_interne'] = "";
    //     $page_data['libelle_facture'] = "";
    //     $bordereau_valide = "";

    //     #INITIALISATION DE LA FUSION DES RESULTATS DES REQUETES
    //     $fusion_des_donnees = collect([]);

    //     $page_data['mois'] = $mois = $req->input('mois') ?? "";
    //     $page_data['annee'] = $annee = $req->input('annee') ?? "";
    //     $page_data['type_de_facturation'] = $type_de_facturation = $req->input('type_de_facturation') ?? "";
    //     $page_data['periode_facture'] = $periode_facture = $annee.'-'.$mois;
    //     // $periode_facture = '2023-06';

    //     # CLINIQUE
    //     if((session()->get('userdata')['user_profil'] == '13')||(session()->get('userdata')['user_profil'] == '14'))
    //     {
    //         if($type_de_facturation == 'facturation_externe')
    //         {
    //             $type = " AND type = 1 ";
    //             $verif_bordereau_valide = $all_model->verif_bordereau_valide(session()->get('userdata')['user_codpresta'], $periode_facture, $type);
    //             if(count($verif_bordereau_valide) > 0)
    //             {
    //                 $page_data['facture_validee'] = true;
    //                 $page_data['id_facture'] = isset($verif_bordereau_valide[0]->numrecep) ? $verif_bordereau_valide[0]->numrecep : '';
    //                 $page_data['libelle_facture'] = " DES ACTES EXTERNES";
    //                 $page_data['donnees'] = collect([]);
    //                 $page_data['periode_facture'] = $periode_facture;
    //                 return view('ajax/facturation_mensuelle/tableau_donnees_facturation_mensuelle', $page_data);
    //             }

    //             # ACTES EXTERNES
    //             $page_data['libelle_facture'] = " DES ACTES EXTERNES";
    //             $suite_prischar = " AND natpch NOT IN (1, 2, 4) ";
    //             $bons_consultation = $all_model->facture_bons_consultation(session()->get('userdata')['user_codpresta'], $periode_facture);
    //             $bons_prischar = $all_model->facture_prises_charge(session()->get('userdata')['user_codpresta'], $periode_facture, $suite_prischar);
    //             $bons_analyse_radio = $all_model->facture_pch_analyse_radio(session()->get('userdata')['user_codpresta'], $periode_facture);
    //         }

    //         if($type_de_facturation == 'facturation_interne')
    //         {
    //             $type = " AND type = 2 ";
    //             $verif_bordereau_valide = $all_model->verif_bordereau_valide(session()->get('userdata')['user_codpresta'], $periode_facture, $type);
    //             if(count($verif_bordereau_valide) > 0)
    //             {
    //                 $page_data['facture_validee'] = true;
    //                 $page_data['id_facture'] = isset($verif_bordereau_valide[0]->numrecep) ? $verif_bordereau_valide[0]->numrecep : '';
    //                 $page_data['libelle_facture'] = " DES ACTES INTERNES";
    //                 $page_data['acte_interne'] = "oui";
    //                 $page_data['donnees'] = collect([]);
    //                 $page_data['periode_facture'] = $periode_facture;
    //                 return view('ajax/facturation_mensuelle/tableau_donnees_facturation_mensuelle', $page_data);
    //             }
    //             # ACTES INTERNES
    //             $page_data['libelle_facture'] = " DES ACTES INTERNES";
    //             $page_data['acte_interne'] = "oui";
    //             $suite_prischar = " AND natpch IN (1, 2, 4) ";
    //             $bons_prischar = $all_model->facture_prises_charge(session()->get('userdata')['user_codpresta'], $periode_facture, $suite_prischar);
    //         }
    //     }

    //     # OPTIQUE
    //     if(session()->get('userdata')['user_profil'] == '16')
    //     {
    //         $page_data['libelle_facture'] = "";
    //         $suite_prischar = " AND natpch = 3 ";
    //         $bons_prischar = $all_model->facture_prises_charge(session()->get('userdata')['user_codpresta'], $periode_facture, $suite_prischar);
    //     }

    //     # CABINET DENTAIRE
    //     if(session()->get('userdata')['user_profil'] == '17')
    //     {
    //         $type = "";
    //         $verif_bordereau_valide = $all_model->verif_bordereau_valide(session()->get('userdata')['user_codpresta'], $periode_facture, $type);
    //         if(count($verif_bordereau_valide) > 0)
    //         {
    //             $page_data['facture_validee'] = true;
    //             $page_data['id_facture'] = isset($verif_bordereau_valide[0]->numrecep) ? $verif_bordereau_valide[0]->numrecep : '';
    //             $page_data['libelle_facture'] = "";
    //             $page_data['donnees'] = collect([]);
    //             $page_data['periode_facture'] = $periode_facture;
    //             return view('ajax/facturation_mensuelle/tableau_donnees_facturation_mensuelle', $page_data);
    //         }
    //         $page_data['libelle_facture'] = "";
    //         $suite_prischar = " AND natpch = 8 ";
    //         $bons_prischar = $all_model->facture_prises_charge(session()->get('userdata')['user_codpresta'], $periode_facture, $suite_prischar);
    //         $bons_consultation = $all_model->facture_bons_consultation(session()->get('userdata')['user_codpresta'], $periode_facture);
    //     }

    //     # PHARMACIE
    //     if(session()->get('userdata')['user_profil'] == '12')
    //     {
    //         if($type_de_facturation == 'bon_complementaires')
    //         {
    //             $type = " AND complement = 1 ";
    //             $verif_bordereau_valide = $all_model->verif_bordereau_valide(session()->get('userdata')['user_codpresta'], $periode_facture, $type);
    //             if(count($verif_bordereau_valide) > 0)
    //             {
    //                 $page_data['facture_validee'] = true;
    //                 $page_data['id_facture'] = isset($verif_bordereau_valide[0]->numrecep) ? $verif_bordereau_valide[0]->numrecep : '';
    //                 $page_data['libelle_facture'] = " DES BONS COMPLEMENTAIRES";
    //                 $page_data['donnees'] = collect([]);
    //                 $page_data['periode_facture'] = $periode_facture;
    //                 return view('ajax/facturation_mensuelle/tableau_donnees_facturation_mensuelle', $page_data);
    //             }
    //             # PHARMACIE (BONS COMPLEMENTAIRES)
    //             $page_data['libelle_facture'] = " DES BONS COMPLEMENTAIRES";
    //             $suite_pharmacie = " AND complementaire = 1 ";
    //             $bons_complementaires = $all_model->facture_bons_pharmacie(session()->get('userdata')['user_codpresta'], $periode_facture, $suite_pharmacie);
    //         }

    //         if($type_de_facturation == 'bon_non_complementaires')
    //         {
    //             $type = " AND complement = 0 ";
    //             $verif_bordereau_valide = $all_model->verif_bordereau_valide(session()->get('userdata')['user_codpresta'], $periode_facture, $type);
    //             if(count($verif_bordereau_valide) > 0)
    //             {
    //                 $page_data['facture_validee'] = true;
    //                 $page_data['id_facture'] = isset($verif_bordereau_valide[0]->numrecep) ? $verif_bordereau_valide[0]->numrecep : '';
    //                 $page_data['libelle_facture'] = "DES BONS NON COMPLEMENTAIRES";
    //                 $page_data['donnees'] = collect([]);
    //                 $page_data['periode_facture'] = $periode_facture;
    //                 return view('ajax/facturation_mensuelle/tableau_donnees_facturation_mensuelle', $page_data);
    //             }
    //             # PHARMACIE (BON NON COMPLEMENTAIRES)
    //             $page_data['libelle_facture'] = "DES BONS NON COMPLEMENTAIRES";
    //             $suite_pharmacie = " AND complementaire = 0 ";
    //             $bons_non_complementaires = $all_model->facture_bons_pharmacie(session()->get('userdata')['user_codpresta'], $periode_facture, $suite_pharmacie);
    //         }
    //     }

    //     # FUSION ET TRI DE TOUS LES RESULTATS DES REQUETES
    //     $fusion_des_donnees = $fusion_des_donnees->concat($bons_consultation);
    //     $fusion_des_donnees = $fusion_des_donnees->concat($bons_prischar);
    //     $fusion_des_donnees = $fusion_des_donnees->concat($bons_analyse_radio);
    //     $fusion_des_donnees = $fusion_des_donnees->concat($bons_complementaires);
    //     $fusion_des_donnees = $fusion_des_donnees->concat($bons_non_complementaires);
    //     $resultat_trie_par_client = $fusion_des_donnees->sortBy('numcli')->values();
    //     $page_data['donnees'] = $resultat_trie_par_client;
    //     # SERIALISATION DE L'OBJET POUR LA VALIDATION
    //     Session::put('donnees_facturation', serialize($resultat_trie_par_client));
    //     Session::put('bordereau_deja_valide', $bordereau_valide);

    //     if(session()->get('userdata')['user_profil'] == '16')
    //     {
    //         return view('ajax/facturation_mensuelle/tableau_donnees_facturation_mensuelle_optique', $page_data);
    //     }else
    //     {
    //         return view('ajax/facturation_mensuelle/tableau_donnees_facturation_mensuelle', $page_data);
    //     }
    // }


    // public function affiche_donnees_facturation_mensuelle(Request $req)
    // {
    //     $all_model = new All_model();

    //     #INITIALISATION DES RESULTATS DES REQUETES
    //     $bons_consultation = [];
    //     $bons_prischar = [];
    //     $bons_analyse_radio = [];
    //     $bons_complementaires = [];
    //     $bons_non_complementaires = [];
    //     $page_data['acte_interne'] = "";
    //     $page_data['libelle_facture'] = "";
    //     $bordereau_valide = "";

    //     #INITIALISATION DE LA FUSION DES RESULTATS DES REQUETES
    //     $fusion_des_donnees = collect([]);

    //     $page_data['mois'] = $mois = $req->input('mois') ?? "";
    //     $page_data['annee'] = $annee = $req->input('annee') ?? "";
    //     $page_data['type_de_facturation'] = $type_de_facturation = $req->input('type_de_facturation') ?? "";
    //     $page_data['periode_facture'] = $periode_facture = $annee.'-'.$mois;
    //     // $periode_facture = '2023-06';

    //     # CLINIQUE
    //     if((session()->get('userdata')['user_profil'] == '13')||(session()->get('userdata')['user_profil'] == '14'))
    //     {
    //         if($type_de_facturation == 'facturation_externe')
    //         {
    //             $type = " AND type = 1 ";
    //             $verif_bordereau_valide = $all_model->verif_bordereau_valide(session()->get('userdata')['user_codpresta'], $periode_facture, $type);
    //             if(count($verif_bordereau_valide) > 0)
    //             {
    //                 echo '
    //                     <input type="hidden" id="status" value="erreur">
    //                     <input type="hidden" id="message" value="Le bordereau des actes externes pour cette période a déjà été validé.">
    //                 ';
    //                 exit();
    //                 $bordereau_valide = "oui";
    //             }

    //             # ACTES EXTERNES
    //             $page_data['libelle_facture'] = " DES ACTES EXTERNES";
    //             $suite_prischar = " AND natpch NOT IN (1, 2, 4) ";
    //             $bons_consultation = $all_model->facture_bons_consultation(session()->get('userdata')['user_codpresta'], $periode_facture);
    //             $bons_prischar = $all_model->facture_prises_charge(session()->get('userdata')['user_codpresta'], $periode_facture, $suite_prischar);
    //             $bons_analyse_radio = $all_model->facture_pch_analyse_radio(session()->get('userdata')['user_codpresta'], $periode_facture);
    //         }

    //         if($type_de_facturation == 'facturation_interne')
    //         {
    //             $type = " AND type = 2 ";
    //             $verif_bordereau_valide = $all_model->verif_bordereau_valide(session()->get('userdata')['user_codpresta'], $periode_facture, $type);
    //             if(count($verif_bordereau_valide) > 0)
    //             {
    //                 echo '
    //                     <input type="hidden" id="status" value="erreur">
    //                     <input type="hidden" id="message" value="Le bordereau des actes internes pour cette période a déjà été validé.">
    //                 ';
    //                 exit();
    //                 $bordereau_valide = "oui";
    //             }
    //             # ACTES INTERNES
    //             $page_data['libelle_facture'] = " DES ACTES INTERNES";
    //             $page_data['acte_interne'] = "oui";
    //             $suite_prischar = " AND natpch IN (1, 2, 4) ";
    //             $bons_prischar = $all_model->facture_prises_charge(session()->get('userdata')['user_codpresta'], $periode_facture, $suite_prischar);
    //         }
    //     }

    //     # OPTIQUE
    //     if(session()->get('userdata')['user_profil'] == '16')
    //     {
    //         $page_data['libelle_facture'] = "";
    //         $suite_prischar = " AND natpch = 3 ";
    //         $bons_prischar = $all_model->facture_prises_charge(session()->get('userdata')['user_codpresta'], $periode_facture, $suite_prischar);
    //     }

    //     # CABINET DENTAIRE
    //     if(session()->get('userdata')['user_profil'] == '17')
    //     {
    //         $type = "";
    //         $verif_bordereau_valide = $all_model->verif_bordereau_valide(session()->get('userdata')['user_codpresta'], $periode_facture, $type);
    //         if(count($verif_bordereau_valide) > 0)
    //         {
    //             echo '
    //                 <input type="hidden" id="status" value="erreur">
    //                 <input type="hidden" id="message" value="Le bordereau de cette période a déjà été validé.">
    //             ';
    //             exit();
    //             $bordereau_valide = "oui";
    //         }
    //         $page_data['libelle_facture'] = "";
    //         $suite_prischar = " AND natpch = 8 ";
    //         $bons_prischar = $all_model->facture_prises_charge(session()->get('userdata')['user_codpresta'], $periode_facture, $suite_prischar);
    //         $bons_consultation = $all_model->facture_bons_consultation(session()->get('userdata')['user_codpresta'], $periode_facture);
    //     }

    //     # PHARMACIE
    //     if(session()->get('userdata')['user_profil'] == '12')
    //     {
    //         if($type_de_facturation == 'bon_complementaires')
    //         {
    //             $type = " AND complement = 1 ";
    //             $verif_bordereau_valide = $all_model->verif_bordereau_valide(session()->get('userdata')['user_codpresta'], $periode_facture, $type);
    //             if(count($verif_bordereau_valide) > 0)
    //             {
    //                 echo '
    //                     <input type="hidden" id="status" value="erreur">
    //                     <input type="hidden" id="message" value="Le bordereau des bons complémentaires de cette période a déjà été validé.">
    //                 ';
    //                 exit();
    //                 $bordereau_valide = "oui";
    //             }
    //             # PHARMACIE (BONS COMPLEMENTAIRES)
    //             $page_data['libelle_facture'] = " DES BONS COMPLEMENTAIRES";
    //             $suite_pharmacie = " AND complementaire = 1 ";
    //             $bons_complementaires = $all_model->facture_bons_pharmacie(session()->get('userdata')['user_codpresta'], $periode_facture, $suite_pharmacie);
    //         }

    //         if($type_de_facturation == 'bon_non_complementaires')
    //         {
    //             $type = " AND complement = 0 ";
    //             $verif_bordereau_valide = $all_model->verif_bordereau_valide(session()->get('userdata')['user_codpresta'], $periode_facture, $type);
    //             if(count($verif_bordereau_valide) > 0)
    //             {
    //                 echo '
    //                     <input type="hidden" id="status" value="erreur">
    //                     <input type="hidden" id="message" value="Le bordereau des bons non complémentaires de cette période a déjà été validé.">
    //                 ';
    //                 exit();
    //                 $bordereau_valide = "oui";
    //             }
    //             # PHARMACIE (BON NON COMPLEMENTAIRES)
    //             $page_data['libelle_facture'] = "DES BONS NON COMPLEMENTAIRES";
    //             $suite_pharmacie = " AND complementaire = 0 ";
    //             $bons_non_complementaires = $all_model->facture_bons_pharmacie(session()->get('userdata')['user_codpresta'], $periode_facture, $suite_pharmacie);
    //         }
    //     }

    //     # FUSION ET TRI DE TOUS LES RESULTATS DES REQUETES
    //     $fusion_des_donnees = $fusion_des_donnees->concat($bons_consultation);
    //     $fusion_des_donnees = $fusion_des_donnees->concat($bons_prischar);
    //     $fusion_des_donnees = $fusion_des_donnees->concat($bons_analyse_radio);
    //     $fusion_des_donnees = $fusion_des_donnees->concat($bons_complementaires);
    //     $fusion_des_donnees = $fusion_des_donnees->concat($bons_non_complementaires);
    //     $resultat_trie_par_client = $fusion_des_donnees->sortBy('numcli')->values();
    //     $page_data['donnees'] = $resultat_trie_par_client;
    //     # SERIALISATION DE L'OBJET POUR LA VALIDATION
    //     Session::put('donnees_facturation', serialize($resultat_trie_par_client));
    //     Session::put('bordereau_deja_valide', $bordereau_valide);

    //     if(session()->get('userdata')['user_profil'] == '16')
    //     {
    //         return view('ajax/facturation_mensuelle/tableau_donnees_facturation_mensuelle_optique', $page_data);
    //     }else
    //     {
    //         return view('ajax/facturation_mensuelle/tableau_donnees_facturation_mensuelle', $page_data);
    //     }
    // }

    // public function reporter_bon_facturation_mensuelle(Request $req)
    // {
    //     $all_model = new All_model();

    //     $table = $req->input('table');
    //     $champ = $req->input('champ');
    //     $champ_daterattrapage = $req->input('champ_daterattrapage');
    //     $numbon = $req->input('numbon');

    //     # MISE A JOUR DE LA DATE DE RATTRAPAGE
    //     $donnees = array($champ_daterattrapage => dateheure(3));
    //     $all_model->update_ligne($table, $donnees, $champ, $numbon);
    // }

    public function reporter_bon_facturation_mensuelle(Request $req)
    {
        $all_model = new All_model();

        $table = $req->input('table');
        $champ = $req->input('champ');
        $champ_daterattrapage = $req->input('champ_daterattrapage');
        $numbon = $req->input('numbon');
        $periode_facture = $req->input('periode_facture') ?? '';

        // Reporter le bon sur le mois suivant de la période consultée.
        $date_rattrapage = dateheure(3);
        if(!empty($periode_facture))
        {
            $periode = \DateTime::createFromFormat('Y-m', $periode_facture);
            if($periode !== false)
            {
                $periode->modify('first day of next month');
                $date_rattrapage = $periode->format('Y-m-d');
            }
        }

        # MISE A JOUR DE LA DATE DE RATTRAPAGE
        $donnees = array($champ_daterattrapage => $date_rattrapage);
        $all_model->update_ligne($table, $donnees, $champ, $numbon);
    }

    public function supprime_bon_facturation_mensuelle(Request $req)
    {
        $all_model = new All_model();
        if(session()->get('userdata')['user_profil'] == '12')
        {
            $table = $req->input('table');
            $champ = $req->input('champ');
            $champ_annule = $req->input('champ_annule');
            $champ_date_annule = $req->input('champ_date_annule');
            $champ_user_annule = $req->input('champ_user_annule');
            $champ_motif_annule = $req->input('champ_motif_annule');
            $numbon = $req->input('numbon');

            # MISE A JOUR DY CHAMP ANNULE
            $donnees = array(
                                $champ_annule => 1,
                                $champ_date_annule => dateheure(3),
                                $champ_user_annule => session()->get('userdata')['user_name']
                            );
            $all_model->update_ligne($table, $donnees, $champ, $numbon);
        }else
        {
            $table = $req->input('table');
            $champ = $req->input('champ');
            $champ_annule = $req->input('champ_annule');
            $champ_date_annule = $req->input('champ_date_annule');
            $champ_user_annule = $req->input('champ_user_annule');
            $champ_motif_annule = $req->input('champ_motif_annule');
            $numbon = $req->input('numbon');

            # MISE A JOUR DY CHAMP ANNULE
            $donnees = array(
                                $champ_annule => 1,
                                $champ_date_annule => dateheure(3),
                                $champ_user_annule => session()->get('userdata')['user_name'],
                                $champ_motif_annule => "BON INTROUVABLE (FACTURATION MENSUELLE)"
                            );
            $all_model->update_ligne($table, $donnees, $champ, $numbon);
        }
    }

    public function ajout_bon_facturation_mensuelle_optique(Request $req)
    {
        $all_model = new All_model();
        $page_data['mois'] = $mois = $req->input('mois') ?? "";
        $page_data['annee'] = $annee = $req->input('annee') ?? "";
        $page_data['type_de_facturation'] = $type_de_facturation = $req->input('type_de_facturation') ?? "";
        $page_data['periode_facture'] = $req->input('periode_facture') ?? "";

        $page_data['numbons'] = $numbons = $req->input('numbons') ?? [];
        $tableau_de_stockage_de_l_objet_cree = [];
        if(count($numbons) === 0){exit();}

        foreach($numbons as $value)
        {
            $decoup_numbon = explode('|', $value);
            # CREATION D'UN OBJET AVEC LES INFORMATIONS DU BON
            $objet = new \stdClass;
            $objet->numbon = $decoup_numbon[0];
            $objet->datebon = $decoup_numbon[6];
            $objet->montant = $decoup_numbon[1];
            $objet->matricule = $decoup_numbon[4];
            $objet->nomassure = $decoup_numbon[5];
            $objet->codcomp = $decoup_numbon[7];
            $objet->facture = $decoup_numbon[8] ?? 0;
            $objet->numrecep = $decoup_numbon[9] ?? '';
            $objet->codpresta = session()->get('userdata')['user_codpresta'];
            $objet->nomcli = $decoup_numbon[3];
            $objet->numcli = $decoup_numbon[2];
            $tableau_de_stockage_de_l_objet_cree[] = $objet;
        }
        # CREATION D'UNE COLLECTION
        $collection = new Collection($tableau_de_stockage_de_l_objet_cree);
        # ORDONNER LE RESULTAT PAR LE CLIENT
        $resultat_trie_par_client = $collection->sortBy('numcli');
        # SERIALISATION DE L'OBJET POUR LA VALIDATION
        Session::put('donnees_facturation', serialize($resultat_trie_par_client));
        $page_data['donnees'] = unserialize(Session::get('donnees_facturation'));
        return view('ajax/facturation_mensuelle/tableau_bons_ajoutes_facturation_mensuelle_optique', $page_data);
    }

    public function valider_imprimer_facturation_mensuelle(Request $req)
    {
        $service = new FacturationPrestataire();
        $userdata = session()->get('userdata') ?? [];

        try {
            $contexte = $service->contexte($userdata, $req->input('codpresta'));
            $type = $service->type($contexte, $req->input('type_de_facturation'));
            $periode = $service->periode_texte($req->input('periode_facture'));

            // Bons affichés à l'écran (source + numbon) et total affiché : contrôlés contre la base
            // La liste est obligatoire : sans elle on facturerait tous les bons, y compris ceux que le prestataire a détachés
            $bons_vus = $req->input('bons');
            if (!is_array($bons_vus) || count($bons_vus) === 0) {
                throw new ErreurFacturation('Aucun bon sélectionné pour cette facture. Actualisez la liste avant de valider.', 422);
            }
            $bons_vus = array_values(array_filter($bons_vus, 'is_array'));
            $montant_vu = is_numeric($req->input('montant_total')) ? (int) round((float) $req->input('montant_total')) : null;

            $facture = $service->valider(
                $contexte,
                $type,
                $periode,
                (string) $req->input('numero_facture_presta', ''),
                $bons_vus,
                $montant_vu,
                (string) ($userdata['user_name'] ?? $contexte['codpresta'])
            );
        } catch (ErreurFacturation $erreur) {
            return response()->json(['success' => false, 'message' => $erreur->getMessage()], $erreur->statut());
        } catch (\Illuminate\Database\UniqueConstraintViolationException $erreur) {
            // Course entre deux validations : l'index unique (source, numbon) a refusé un bon déjà facturé
            return response()->json(['success' => false, 'message' => 'Un des bons vient d\'être facturé par ailleurs. Actualisez la liste avant de valider.'], 409);
        }

        # SI LE BORDEREAU DOIT ETRE ENVOYE PAR EMAIL
        if ($contexte['facture_email'] === '1') {
            $this->envoyer_bordereau_par_email($service->donnees_bordereau($facture->id, $contexte), $contexte);
        }

        return response()->json([
            'success'  => true,
            'message'  => 'La facture n° '.$facture->refact.' ('.$facture->nb_bons.' bon'.($facture->nb_bons > 1 ? 's' : '').', '
                          .number_format($facture->montant, 0, ',', '.').' F.CFA) a été enregistrée.',
            'id_facture' => $facture->id,
            'pdf_url'  => url('facturation/bordereau/pdf/facture/'.$facture->id),
        ]);
    }

    /** Bordereau d'une facture du nouveau circuit, réimprimable à tout moment à partir de son id. */
    public function imprimer_bordereau_facture(Request $req, $id_facture)
    {
        $service = new FacturationPrestataire();

        try {
            $contexte = $service->contexte(session()->get('userdata') ?? [], null);
        } catch (ErreurFacturation $erreur) {
            // Agent : pas de prestataire à choisir pour une réimpression, le contrôle porte sur la facture elle-même
            $contexte = ['est_agent' => trim((string) (session()->get('userdata')['user_codpresta'] ?? '')) === '1', 'codpresta' => ''];
            if (!$contexte['est_agent']) {
                abort($erreur->statut(), $erreur->getMessage());
            }
        }

        try {
            $page_data = $service->donnees_bordereau((int) $id_facture, $contexte);
        } catch (ErreurFacturation $erreur) {
            abort($erreur->statut(), $erreur->getMessage());
        }

        $pdf = PDF::loadView('ajax/facturation_mensuelle/etat_bordereau/bordereau_de_facturation_mensuelle', $page_data);
        return $pdf->stream('Bordereau de facturation mensuelle.pdf');
    }

    /** Ancien comportement conservé : PDF généré puis supprimé ; l'envoi reste désactivé comme avant. */
    private function envoyer_bordereau_par_email(array $page_data, array $contexte): void
    {
        $periode_facture = $page_data['periode_facture'];
        $chemin_stockage_bordereau = storage_path('app/public/bodereau_piece_jointe/bordereau_'.$contexte['codpresta'].'.pdf');

        if (!file_exists(dirname($chemin_stockage_bordereau))) {
            mkdir(dirname($chemin_stockage_bordereau), 0775, true);
        }

        PDF::loadView('ajax/facturation_mensuelle/etat_bordereau/bordereau_de_facturation_mensuelle', $page_data)
            ->save($chemin_stockage_bordereau);

        $_SESSION['objet'] = "TRANSMISSION DU BORDEREAU RECAPUTILATIF DES FACTURES DE ".libelle_periode($periode_facture)." ( ".$contexte['codpresta']." - ".$contexte['nompresta'].")";
        $contenu = [
                    'title' => '',
                    'body' => "
                    <br>
                    <span style='font-size: 12pt;'>
                        Bonjour,<br>
                        Veuillez trouver en pièce jointe le bordereau récapitulatif des bons de la période de <strong>".libelle_periode($periode_facture)."</strong>,
                        transmis par <strong>".$contexte['codpresta']." - ".$contexte['nompresta']."</strong> pour votre traitement.<br>
                        Merci d'en prendre connaissance et de nous faire part de toute observation si nécessaire.<br><br>
                        Cordialement,
                    </span>
                    <br>
                    -----
                    <br>

                    <div style='color: #073460; font-size: 8pt;'>
                        Cet e-mail est envoyé de manière automatique. Il n'est donc pas nécessaire d'y répondre en retour.</a>
                    </div>"
                    ];
        //\Mail::to("lobouebeugrewilliams55@gmail.com")->send(new ContactMail($contenu, $chemin_stockage_bordereau));

        unlink($chemin_stockage_bordereau);
    }

    public function imprimer_bordereau(Request $req, $refact = null)
    {
        $all_model = new All_model();
        $page_data['titre'] = "BORDEREAU RECAPUTILATIF DES FACTURES";
        # RECUPERATION DE L'OBJET SERIALISE
        $periode_facture = $page_data['periode_facture'] = Session::get('periode_facture');
        $page_data['libelle_type'] = Session::get('libelle_type');
        // Si $refact est fourni (par la route), on l'utilise, sinon on prend la session (compatibilité)
        $page_data['refact'] = $refact ?? Session::get('refact');
        $donnees_etat_bordereau = Session::get('donnees_etat_bordereau');
        # DESERIALISATION DE L'OBJET RECUPERE
        $page_data['numeros_reglement'] = unserialize($donnees_etat_bordereau);
        // var_dump($periode_facture); exit;

        if(!empty($periode_facture))
        {
            $mois = explode('-', $periode_facture)[1] ?? date('m');
        }else
        {
            $mois = date('m');
        }

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/facturation_mensuelle/etat_bordereau/bordereau_de_facturation_mensuelle', $page_data);
        return $pdf->stream('Bordereau de facturation mensuelle.pdf');
    }

    public function imprimer_bordereau_par_numrecep(Request $req, $numrecep)
    {
        // Reconstruction complète des données sans dépendre de la session
        // 1) Récupérer les infos de la réception pour ce numrecep
        $rows = \DB::select("SELECT numregle, refact, periodconso, complement FROM recepsin WHERE numrecep = :numrecep LIMIT 1", [
            'numrecep' => $numrecep,
        ]);

        if (!$rows || count($rows) === 0) {
            abort(404, 'Numrecep inconnu');
        }

        $info = $rows[0];

        // 2) Préparer les données attendues par la vue PDF
        $page_data = [];
        $page_data['titre'] = "BORDEREAU RECAPUTILATIF DES FACTURES";
        $page_data['periode_facture'] = $info->periodconso ?? '';
        $page_data['refact'] = $info->refact ?? '';
        // Libellé: si complement=1 alors facture des bons complémentaires, sinon valeur générique
        $page_data['libelle_type'] = (!empty($info->complement) && intval($info->complement) === 1)
            ? "FACTURE DES BONS COMPLEMENTAIRES"
            : "FACTURE MENSUELLE";

        // La vue s'attend à un tableau de numéros de règlement
        $page_data['numeros_reglement'] = [$info->numregle];

        // 3) Génération du PDF identique à la route historique
        $pdf = PDF::loadView('ajax/facturation_mensuelle/etat_bordereau/bordereau_de_facturation_mensuelle', $page_data);
        return $pdf->stream('Bordereau de facturation mensuelle.pdf');
    }

    public function imprimer_details_bordereau(Request $req)
    {
        $all_model = new All_model();
        $page_data['titre'] = "DETAILS DU BORDEREAU RECAPUTILATIF";
        # RECUPERATION DE L'OBJET SERIALISE
        $periode_facture = $page_data['periode_facture'] = Session::get('periode_facture');
        $page_data['libelle_type'] = Session::get('libelle_type');
        $page_data['refact'] = Session::get('refact');
        $donnees_details_bons = Session::get('donnees_details_bons');
        $page_data['donnees_etat_bordereau'] = $donnees_etat_bordereau = Session::get('donnees_etat_bordereau');

        # DESERIALISATION DS OBJETS RECUPERES
        $page_data['numeros_reglement'] = unserialize($donnees_etat_bordereau);
        $page_data['donnees_details_bons'] = unserialize($donnees_details_bons);
        // var_dump($page_data['titre']); exit;

        if(!empty($periode_facture))
        {
            $mois = explode('-', $periode_facture)[1] ?? date('m');
        }else
        {
            $mois = date('m');
        }

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/facturation_mensuelle/etat_bordereau/details_bordereau_de_facturation_mensuelle', $page_data);
        return $pdf->stream('Détails du bordereau de facturation mensuelle.pdf');
    }

    public function supprime_bon_pharmacie(Request $req)
    {
        $all_model = new All_model();
        $numbon = $req->input('numbon') ?? "";
        $all_model->delete_ligne('medicservis', 'numbon', $numbon);
        $all_model->delete_ligne('detailmedics', 'numbon', $numbon);

        # REMISE A DISPOSITION DES MEDICAMENTS
        $numbon_consultation = substr($numbon, 0, -1);
        $donnees = ['servi' => 0];
        $all_model->update_ligne('prescriptions', $donnees, 'numbon', $numbon_consultation);
    }

    public function verification_existance_produit_pharmaceutique(Request $req)
    {
        $all_model = new All_model();
        $page_data['medicament'] = $medicament = $req->input('medicament') ?? "";
        $page_data['donnees'] = $all_model->verification_existance_produit_pharmaceutique($medicament);
        return view('ajax/parametrages_divers/ajouter_produits_pharmaceutiques/resultat_verification_existance', $page_data);
    }

    public function prix_produit_pharmaceutique(Request $req)
    {
        $all_model = new All_model();
        $page_data['medicament'] = $medicament = $req->input('medicament') ?? "";
        $page_data['donnees'] = $all_model->verification_existance_produit_pharmaceutique($medicament);
        return view('ajax/parametrages_divers/prix_produits_pharmaceutiques/resultat_prix', $page_data);
    }

    public function enregistrer_produit_pharmaceutique(Request $req)
    {
        $all_model = new All_model();
        $medicament = $req->input('medicament') ?? "";

        $maxcode = $all_model->get_max_id('pharmaprod', 'pr_code');
        $partcode = explode('/', $maxcode);
        $last = $partcode[1]+1;
        while(strlen($last) < 6){$last = "0".$last;}
        $code = date('Y').'/'.$last;

        $donnees = array(
                        'pr_code' => $code,
                        'pr_nom' => $medicament,
                        'pu' => 0,
                        'rembourse_en_comp' => 0
                        );
        $all_model->add_ligne('pharmaprod', $donnees);
    }

    public function liste_medicaments_pharmaprod(Request $req)
    {
        $all_model = new All_model();
        $page_data['medicaments'] = $all_model->get_table('pharmaprod');
        return view('ajax/parametrages_divers/ajouter_produits_pharmaceutiques/liste', $page_data);
    }

    public function exceptions_rembourse_list(Request $req)
    {
        $all_model = new All_model();
        $term = trim($req->input('term') ?? '');
        $exceptions = $all_model->listeMedicamentsAutorisesPourMatricule($term ?: null);
        return response()->json(['success' => true, 'exceptions' => $exceptions]);
    }

    public function exceptions_rembourse_add(Request $req)
    {
        $all_model = new All_model();
        $pr_code = trim($req->input('pr_code') ?? '');
        $matricule = strtoupper(trim($req->input('matricule') ?? ''));
        if ($pr_code === '' || $matricule === '') {
            return response()->json(['success' => false, 'message' => 'Paramètres manquants']);
        }
        if ($all_model->isMedicamentAutorisePourMatricule($pr_code, $matricule)) {
            return response()->json(['success' => true]);
        }
        $cree_par = session()->get('userdata')['user_login'] ?? null;
        $ok = $all_model->ajouterMedicamentAutorisePourMatricule($pr_code, $matricule, $cree_par);
        return response()->json(['success' => $ok]);
    }

    public function exceptions_rembourse_delete(Request $req)
    {
        $all_model = new All_model();
        $id = (int)($req->input('id') ?? 0);
        if ($id <= 0) {
            return response()->json(['success' => false, 'message' => 'ID manquant']);
        }
        $all_model->supprimerMedicamentAutorisePourMatricule($id);
        return response()->json(['success' => true]);
    }



    public function adherents_par_police(Request $req)
    {
        $normalizeList = static function ($value) {
            $values = is_array($value) ? $value : [$value];
            $values = array_map(static function ($item) {
                return is_scalar($item) ? trim((string) $item) : '';
            }, $values);

            return array_values(array_unique(array_filter($values, static fn ($item) => $item !== '')));
        };

        $policesList = $normalizeList($req->input('polices', []));
        $numcliList = $normalizeList($req->input('numcli', []));

        if (empty($policesList) && empty($numcliList)) {
            return response()->json(['success' => false, 'message' => 'Sélectionnez au moins une police']);
        }

        $query = DB::table('adherent as a')
            ->join('police as p', 'p.polrempl', '=', 'a.polrempl')
            ->join('client as c', 'c.numcli', '=', 'p.numcli')
            ->select(
                'a.polrempl',
                'a.numfam',
                'a.numembr',
                'a.matricule',
                'a.nomassure',
                'a.tel',
                'a.primeprelve',
                'c.nomcli',
            );

        if (!empty($policesList)) {
            $query->whereIn('a.polrempl', $policesList);
        }

        if (!empty($numcliList)) {
            $query->whereIn('c.numcli', $numcliList);
        }

        $query
            ->where(function ($q) {
                $q->whereNull('a.suspendu')->orWhere('a.suspendu', '!=', 1);
            })
            ->where(function ($q) {
                $q->whereNull('a.retire')->orWhere('a.retire', '!=', 1);
            })
            ->where(function ($q) {
                $q->whereNull('a.datret')->orWhere('a.datret', '=', '');
            })
            ->where('c.pub', 1)
            ->where('a.numembr', 1);

        $adherents = $query
            ->orderBy('a.polrempl')
            ->orderBy('a.numfam')
            ->orderBy('a.nomassure')
            ->orderBy('a.matricule')
            ->get()
            ->map(static function ($adherent) {
                $telephoneOriginal = trim((string) ($adherent->tel ?? ''));
                $telephone = preg_replace('/[\s().-]+/', '', $telephoneOriginal);

                if (str_starts_with($telephone, '+225')) {
                    $telephone = substr($telephone, 4);
                } elseif (str_starts_with($telephone, '00225')) {
                    $telephone = substr($telephone, 5);
                } elseif (preg_match('/^225(?:\d{8}|\d{10})$/', $telephone)) {
                    $telephone = substr($telephone, 3);
                }

                if (!preg_match('/^\d{8}$/', $telephone)) {
                    return $adherent;
                }

                $prefixeHistorique = substr($telephone, 0, 2);
                $prefixesMobiles = [
                    '01' => ['01', '02', '03', '40', '41', '42', '43', '50', '51', '52', '53', '70', '71', '72', '73'],
                    '05' => ['04', '05', '06', '44', '45', '46', '54', '55', '56', '64', '65', '66', '74', '75', '76', '84', '85', '86', '94', '95', '96'],
                    '07' => ['07', '08', '09', '47', '48', '49', '57', '58', '59', '67', '68', '69', '77', '78', '79', '87', '88', '89', '97', '98'],
                ];

                foreach ($prefixesMobiles as $nouveauPrefixe => $anciensPrefixes) {
                    if (in_array($prefixeHistorique, $anciensPrefixes, true)) {
                        $adherent->tel = $nouveauPrefixe . $telephone;
                        return $adherent;
                    }
                }

                $prefixeFixeHistorique = substr($telephone, 0, 3);
                $prefixesFixes = [
                    '21' => ['208', '218', '228', '238'],
                    '25' => ['200', '210', '220', '230', '240', '300', '310', '320', '330', '340', '350', '360'],
                    '27' => ['202', '203', '212', '213', '215', '217', '224', '225', '234', '235', '243', '244', '245', '306', '316', '319', '327', '337', '347', '359', '368'],
                ];

                foreach ($prefixesFixes as $nouveauPrefixe => $anciensPrefixes) {
                    if (in_array($prefixeFixeHistorique, $anciensPrefixes, true)) {
                        $adherent->tel = $nouveauPrefixe . $telephone;
                        return $adherent;
                    }
                }

                return $adherent;
            });

        return response()->json([
            'success' => true,
            'count' => $adherents->count(),
            'adherents' => $adherents,
        ]);
    }
    public function liste_polices_actives(Request $req)
    {
        $numcliInput = $req->input('numcli');
        $numcliList = [];
        if (is_array($numcliInput)) {
            $numcliList = array_filter(array_map('trim', $numcliInput), fn ($v) => $v !== '');
        } elseif (is_string($numcliInput) && trim($numcliInput) !== '') {
            $numcliList = [trim($numcliInput)];
        }

        $query = DB::table('police as p')
            ->join('client as c', 'c.numcli', '=', 'p.numcli')
            ->select('p.polrempl', 'p.numcli', 'c.nomcli')
            ->where(function ($q) {
                $q->whereNull('p.suspendu')->orWhere('p.suspendu', '!=', 1);
            })
            ->where('c.pub', 1);

        if (!empty($numcliList)) {
            $query->whereIn('p.numcli', $numcliList);
        }

        $polices = $query->orderBy('p.polrempl')->limit(2000)->get();
        return response()->json(['success' => true, 'polices' => $polices]);
    }

    public function liste_clients_pub()
    {
        $clients = DB::table('client')
            ->select('numcli', 'nomcli')
            ->where('pub', 1)
            ->orderBy('nomcli')
            ->limit(1000)
            ->get();
        return response()->json(['success' => true, 'clients' => $clients]);
    }

    public function adherents_par_commerciaux(Request $req)
    {
        $numcli = $req->input('numcli');
        $dateDebut = $req->input('date_debut');
        $dateFin = $req->input('date_fin');

        // Gérer le cas où numcli est un tableau ou une valeur unique
        if (empty($numcli)) {
            return response()->json(['success' => false, 'message' => 'Veuillez sélectionner au moins un client']);
        }

        // Convertir en tableau si ce n'est pas déjà le cas
        $numcliArray = is_array($numcli) ? $numcli : [$numcli];

        if (empty($dateDebut) || empty($dateFin)) {
            return response()->json(['success' => false, 'message' => 'Veuillez renseigner les deux dates']);
        }

        try {
            // Récupérer tous les adhérents des clients avec leur commercial et date d'adhésion
            $adherents = DB::table('adherent as a')
                ->join('police as p', 'p.polrempl', '=', 'a.polrempl')
                ->leftJoin('commerciaux as com', 'com.codcom', '=', 'a.codcom')
                ->select(
                    'a.codcom',
                    'com.nomcom',
                    DB::raw('COUNT(DISTINCT a.matricule) as nombre_adherents'),
                    DB::raw('DATE_FORMAT(a.datadh, "%Y-%m") as mois')
                )
                ->whereIn('p.numcli', $numcliArray)
                ->whereBetween('a.datadh', [$dateDebut, $dateFin])
                ->where(function ($q) {
                    $q->whereNull('a.suspendu')->orWhere('a.suspendu', '!=', 1);
                })
                ->where(function ($q) {
                    $q->whereNull('a.retire')->orWhere('a.retire', '!=', 1);
                })
                ->where(function ($q) {
                    $q->whereNull('a.datret')->orWhere('a.datret', '=', '');
                })
                ->whereNotNull('a.datadh')
                ->whereNotNull('a.codcom')
                ->where('a.codcom', '!=', '')
                ->where('a.codcom', '!=', 'SANS_COMMERCIAL')
                ->where('a.codcom', '!=', 'N/A')
                ->groupBy('a.codcom', 'com.nomcom', DB::raw('DATE_FORMAT(a.datadh, "%Y-%m")'))
                ->orderBy('a.codcom')
                ->orderBy('mois')
                ->get();

            // Générer la liste des mois dans la période
            $debut = new \DateTime($dateDebut);
            $fin = new \DateTime($dateFin);
            $moisListe = [];

            while ($debut <= $fin) {
                $moisListe[] = $debut->format('Y-m');
                $debut->modify('+1 month');
            }

            // Regrouper par commercial
            $commerciaux = [];
            foreach ($adherents as $row) {
                $codcom = $row->codcom ?? 'SANS_COMMERCIAL';
                $nomcom = $row->nomcom ?? 'Non défini';

                if (!isset($commerciaux[$codcom])) {
                    $commerciaux[$codcom] = [
                        'codcom' => $codcom,
                        'nomcom' => $nomcom,
                        'adherents_par_mois' => []
                    ];

                    // Initialiser tous les mois à 0
                    foreach ($moisListe as $mois) {
                        $commerciaux[$codcom]['adherents_par_mois'][$mois] = 0;
                    }
                }

                $commerciaux[$codcom]['adherents_par_mois'][$row->mois] = (int)$row->nombre_adherents;
            }

            // Convertir en tableau indexé
            $result = array_values($commerciaux);

            return response()->json([
                'success' => true,
                'commerciaux' => $result,
                'mois_liste' => $moisListe,
                'count' => count($result)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des données: ' . $e->getMessage()
            ]);
        }
    }

    public function export_adherents_commerciaux_excel(Request $req)
    {
        try {
            $data = json_decode($req->input('data'), true);
            $moisListe = json_decode($req->input('mois_liste'), true);
            $clientsArray = json_decode($req->input('numcli'), true);
            $dateDebut = $req->input('date_debut');
            $dateFin = $req->input('date_fin');

            $moisNoms = ['JAN', 'FEV', 'MAR', 'AVR', 'MAI', 'JUN', 'JUL', 'AOU', 'SEP', 'OCT', 'NOV', 'DEC'];

            // Filtrer et trier les données
            $commerciauxAvecTotal = collect($data)
                ->filter(function($commercial) {
                    return !empty($commercial['codcom']) &&
                           $commercial['codcom'] !== 'SANS_COMMERCIAL' &&
                           $commercial['codcom'] !== 'N/A';
                })
                ->map(function($commercial) use ($moisListe) {
                    $total = 0;
                    foreach ($moisListe as $mois) {
                        $total += $commercial['adherents_par_mois'][$mois] ?? 0;
                    }
                    $commercial['total'] = $total;
                    return $commercial;
                })
                ->sortByDesc('total')
                ->values();

            // Créer le fichier Excel avec PhpSpreadsheet
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Adhérents par Commerciaux');

            // En-tête avec logo et titre
            $sheet->mergeCells('A1:' . $this->getColumnLetter(3 + count($moisListe)) . '1');
            $sheet->setCellValue('A1', 'ÉTAT DES ADHÉRENTS PAR COMMERCIAUX');
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16)->getColor()->setRGB('2f1c9c');
            $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Informations sur le rapport
            $row = 3;
            $sheet->setCellValue('A' . $row, 'Période:');
            $sheet->setCellValue('B' . $row, date('d/m/Y', strtotime($dateDebut)) . ' au ' . date('d/m/Y', strtotime($dateFin)));
            $sheet->getStyle('A' . $row)->getFont()->setBold(true);

            $row++;
            $sheet->setCellValue('A' . $row, 'Date d\'édition:');
            $sheet->setCellValue('B' . $row, date('d/m/Y H:i'));
            $sheet->getStyle('A' . $row)->getFont()->setBold(true);

            // En-têtes du tableau
            $row = $row + 2;
            $col = 1;
            $headerRow = $row;

            $headers = ['#', 'Commercial', 'Code'];
            foreach ($moisListe as $mois) {
                list($annee, $moisNum) = explode('-', $mois);
                $headers[] = $moisNoms[(int)$moisNum - 1] . ' ' . $annee;
            }
            $headers[] = 'TOTAL';

            foreach ($headers as $header) {
                $sheet->setCellValue($this->getColumnLetter($col) . $row, $header);
                $col++;
            }

            // Styles pour l'en-tête
            $headerRange = 'A' . $headerRow . ':' . $this->getColumnLetter(count($headers)) . $headerRow;
            $sheet->getStyle($headerRange)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '58b8e5']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
            ]);

            // Données avec couleurs alternées
            $row++;
            $couleurs = ['e3f2fd', 'f3e5f5', 'e8f5e9', 'fce4ec', 'fff3e0'];
            $totauxParMois = array_fill_keys($moisListe, 0);
            $totalGeneral = 0;

            foreach ($commerciauxAvecTotal as $index => $commercial) {
                $col = 1;
                $color = $couleurs[$index % count($couleurs)];

                // Numéro
                $sheet->setCellValue($this->getColumnLetter($col) . $row, $index + 1);
                $sheet->getStyle($this->getColumnLetter($col) . $row)->getFont()->setBold(true);
                $col++;

                // Commercial
                $sheet->setCellValue($this->getColumnLetter($col) . $row, $commercial['nomcom'] ?? 'Non défini');
                $col++;

                // Code
                $sheet->setCellValue($this->getColumnLetter($col) . $row, $commercial['codcom']);
                $col++;

                // Mois
                foreach ($moisListe as $mois) {
                    $nombre = $commercial['adherents_par_mois'][$mois] ?? 0;
                    $sheet->setCellValue($this->getColumnLetter($col) . $row, $nombre);
                    if ($nombre > 0) {
                        $sheet->getStyle($this->getColumnLetter($col) . $row)->getFont()->setBold(true);
                    }
                    $totauxParMois[$mois] += $nombre;
                    $col++;
                }

                // Total
                $sheet->setCellValue($this->getColumnLetter($col) . $row, $commercial['total']);
                $sheet->getStyle($this->getColumnLetter($col) . $row)->getFont()->setBold(true);
                $sheet->getStyle($this->getColumnLetter($col) . $row)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('d4edda');

                $totalGeneral += $commercial['total'];

                // Appliquer la couleur de fond à toute la ligne
                $rowRange = 'A' . $row . ':' . $this->getColumnLetter($col) . $row;
                $sheet->getStyle($rowRange)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB($color);

                // Centrer les valeurs numériques
                for ($i = 4; $i <= $col; $i++) {
                    $sheet->getStyle($this->getColumnLetter($i) . $row)
                        ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                }

                $row++;
            }

            // Ligne de total
            $col = 1;
            $sheet->setCellValue($this->getColumnLetter($col) . $row, 'TOTAL');
            $sheet->mergeCells($this->getColumnLetter($col) . $row . ':' . $this->getColumnLetter($col + 2) . $row);
            $col = 4;

            foreach ($moisListe as $mois) {
                $sheet->setCellValue($this->getColumnLetter($col) . $row, $totauxParMois[$mois]);
                $col++;
            }
            $sheet->setCellValue($this->getColumnLetter($col) . $row, $totalGeneral);

            // Style pour la ligne de total
            $totalRange = 'A' . $row . ':' . $this->getColumnLetter($col) . $row;
            $sheet->getStyle($totalRange)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '58b8e5']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
            ]);

            // Ajuster la largeur des colonnes
            $sheet->getColumnDimension('A')->setWidth(8);
            $sheet->getColumnDimension('B')->setWidth(25);
            $sheet->getColumnDimension('C')->setWidth(12);
            for ($i = 4; $i <= $col; $i++) {
                $sheet->getColumnDimension($this->getColumnLetter($i))->setWidth(12);
            }

            // Bordures pour tout le tableau
            $tableRange = 'A' . $headerRow . ':' . $this->getColumnLetter($col) . $row;
            $sheet->getStyle($tableRange)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['rgb' => 'DDDDDD']
                    ]
                ]
            ]);

            // Générer le fichier
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $filename = 'Adherents_Commerciaux_' . date('Ymd_His') . '.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'export: ' . $e->getMessage()
            ]);
        }
    }

    private function getColumnLetter($col)
    {
        $letter = '';
        while ($col > 0) {
            $temp = ($col - 1) % 26;
            $letter = chr($temp + 65) . $letter;
            $col = ($col - $temp - 1) / 26;
        }
        return $letter;
    }

       public function modifier_produit_pharmaceutique(Request $req)
    {
        $all_model = new All_model();
        $pr_code = $req->input('pr_code') ?? '';
        $pr_nom = trim($req->input('pr_nom') ?? '');
        if($pr_code === '' || $pr_nom === ''){
            return response()->json(['success' => false, 'message' => 'Paramètres manquants']);
        }
        $donnees = ['pr_nom' => $pr_nom];
        $all_model->update_ligne('pharmaprod', $donnees, 'pr_code', $pr_code);
        return response()->json(['success' => true]);
    }

    public function toggle_remboursement_medicament(Request $req)
    {
        $all_model = new All_model();
        $pr_code = $req->input('pr_code');
        $etat = (int)($req->input('etat') ?? 0);
        if(!$pr_code){
            return response()->json(['success' => false, 'message' => 'Code manquant']);
        }
        $donnees = ['rembourse_en_comp' => $etat === 1 ? 1 : 0];
        $all_model->update_ligne('pharmaprod', $donnees, 'pr_code', $pr_code);
        // Enregistrer l'action dans la table de logs
        try {
            $produit = $all_model->get_fullrow('pharmaprod', 'pr_code', $pr_code);
            $pr_nom = $produit->pr_nom ?? '';
            // Récupérer l'utilisateur connecté — fallback vers la session `userdata` utilisée par le login personnalisé
            $username = null;
            $fullname = null;
            $user = null;
            try {
                $user = auth()->user();
            } catch (\Throwable $ex) {
                $user = null;
            }
            if ($user) {
                $username = $user->user_username ?? $user->username ?? $user->id ?? null;
                $fullname = trim((($user->user_first_name ?? '') . ' ' . ($user->user_last_name ?? '')));
            } else {
                $sess = session()->get('userdata', []);
                $username = $sess['user_name'] ?? $sess['user_username'] ?? null;
                $fullname = trim((($sess['user_first_name'] ?? '') . ' ' . ($sess['user_last_name'] ?? '')));
            }
            $action = $etat === 1 ? 'Bloqué' : 'Débloqué';

            $log = [
                'pr_code' => $pr_code,
                'pr_nom' => $pr_nom,
                'etat' => $etat,
                'action' => $action,
                'user_username' => $username,
                'user_fullname' => $fullname,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $all_model->add_ligne('pharmaprod_action_logs', $log);
        } catch (\Throwable $e) {
            // Ne pas bloquer l'opération principale si le log échoue
            \Log::error('Erreur en enregistrant le log de remboursement: ' . $e->getMessage());
        }

        return response()->json(['success' => true]);
    }

    public function executer_suppression_bon(Request $req)
    {
        $all_model = new All_model();
        $supprimer_bon_selectionnee = trim($req->input('supprimer_bon_selectionnee') ?? "");
        $numbon = trim($req->input('numbon') ?? "");

        if ($supprimer_bon_selectionnee === '' || $numbon === '') {
            return response()->json(['success' => false, 'message' => 'Parametres manquants.']);
        }

        if($supprimer_bon_selectionnee == 'annuler_consultation')
        {
            $bon_existe = $all_model->get_fullrow('bon', 'numbon', $numbon);
            if(!$bon_existe) {
                return response()->json(['success' => false, 'message' => 'Bon introuvable.']);
            }
            if ((int) ($bon_existe->annule ?? 0) === 1) {
                return response()->json(['success' => false, 'message' => 'Ce bon est déjà annulé.']);
            }
            $donnees = array(
                'annule' => 1,
                'dateannule' => dateheure(3),
                'userannule' => session()->get('userdata')['user_name'],
                'motif_annulation' => 'Suppression au siège'
                );
            $all_model->update_ligne('bon', $donnees, 'numbon', $numbon);
            return response()->json(['success' => true]);
        }

        if($supprimer_bon_selectionnee == 'supprimer_consultation')
        {
            $existe = 0;
            $existe += $all_model->get_quantity('bon', 'numbon', 'numbon', $numbon);
            $existe += $all_model->get_quantity('soin', 'numbon', 'numbon', $numbon);
            $existe += $all_model->get_quantity('prescriptions', 'numbon', 'numbon', $numbon);
            if($existe === 0) {
                return response()->json(['success' => false, 'message' => 'Bon introuvable.']);
            }
            $all_model->delete_ligne('bon', 'numbon', $numbon);
            $all_model->delete_ligne('soin', 'numbon', $numbon);
            $all_model->delete_ligne('prescriptions', 'numbon', $numbon);
            return response()->json(['success' => true]);
        }

        if($supprimer_bon_selectionnee == 'supprimer_pharmacie')
        {
            $existe = 0;
            $existe += $all_model->get_quantity('medicservis', 'numbon', 'numbon', $numbon);
            $existe += $all_model->get_quantity('detailmedics', 'numbon', 'numbon', $numbon);

            $numbon_consultation = substr($numbon, 0, -1);
            $existe += $all_model->get_quantity('prescriptions', 'numbon', 'numbon', $numbon_consultation);

            if($existe === 0) {
                return response()->json(['success' => false, 'message' => 'Bon introuvable.']);
            }
            $all_model->delete_ligne('medicservis', 'numbon', $numbon);
            $all_model->delete_ligne('detailmedics', 'numbon', $numbon);

            # REMISE A DISPOSITION DES MEDICAMENTS
            $donnees = ['servi' => 0];
            $all_model->update_ligne('prescriptions', $donnees, 'numbon', $numbon_consultation);
            return response()->json(['success' => true]);
        }

        if($supprimer_bon_selectionnee == 'supprimer_analyse_radio')
        {
            $existe = 0;
            $existe += $all_model->get_quantity('bondanalyse', 'numbonanal', 'numbonanal', $numbon);
            $existe += $all_model->get_quantity('detailanal', 'numbonanal', 'numbonanal', $numbon);
            $existe += $all_model->get_quantity('demandeprischar', 'numdemande', 'numdemande', $numbon);
            $existe += $all_model->get_quantity('examendemande', 'numdemande', 'numdemande', $numbon);
            $existe += $all_model->get_quantity('codevaldemande', 'numdemande', 'numdemande', $numbon);
            if($existe === 0) {
                return response()->json(['success' => false, 'message' => 'Bon introuvable.']);
            }
            $all_model->delete_ligne('bondanalyse', 'numbonanal', $numbon);
            $all_model->delete_ligne('detailanal', 'numbonanal', $numbon);
            $all_model->delete_ligne('demandeprischar', 'numdemande', $numbon);
            $all_model->delete_ligne('examendemande', 'numdemande', $numbon);
            $all_model->delete_ligne('codevaldemande', 'numdemande', $numbon);
            return response()->json(['success' => true]);
        }

        if($supprimer_bon_selectionnee == 'autres_prischar')
        {
            $existe = 0;
            $existe += $all_model->get_quantity('demandeprischar', 'numdemande', 'numdemande', $numbon);
            $existe += $all_model->get_quantity('prischar', 'numpch', 'numpch', $numbon);
            $existe += $all_model->get_quantity('codevaldemande', 'numdemande', 'numdemande', $numbon);
            $existe += $all_model->get_quantity('dentaire', 'numdemandedent', 'numdemandedent', $numbon);
            $existe += $all_model->get_quantity('detaildentaire', 'numdemandedent', 'numdemandedent', $numbon);
            if($existe === 0) {
                return response()->json(['success' => false, 'message' => 'Bon introuvable.']);
            }
            $all_model->delete_ligne('demandeprischar', 'numdemande', $numbon);
            $all_model->delete_ligne('prischar', 'numpch', $numbon);
            $all_model->delete_ligne('codevaldemande', 'numdemande', $numbon);
            $all_model->delete_ligne('dentaire', 'numdemandedent', $numbon);
            $all_model->delete_ligne('detaildentaire', 'numdemandedent', $numbon);
            return response()->json(['success' => true]);
        }

        if($supprimer_bon_selectionnee == 'renvoyer_attente')
        {
            $existe = 0;
            $existe += $all_model->get_quantity('demandeprischar', 'numdemande', 'numdemande', $numbon);
            $existe += $all_model->get_quantity('dentaire', 'numdemandedent', 'numdemandedent', $numbon);
            $existe += $all_model->get_quantity('bondanalyse', 'numbonanal', 'numbonanal', $numbon);
            $existe += $all_model->get_quantity('prischar', 'numpch', 'numpch', $numbon);
            $existe += $all_model->get_quantity('detailanal', 'numbonanal', 'numbonanal', $numbon);
            if($existe === 0) {
                return response()->json(['success' => false, 'message' => 'Bon introuvable.']);
            }
            $donnees = array(
                            'etatdemande' => NULL,
                            'motifrefus' => '',
                            'daterefus' => NULL,
                            'heurerefus' => '00:00:00',
                            'user_refus' => NULL
                            );
            $all_model->update_ligne('demandeprischar', $donnees, 'numdemande', $numbon);

            $donnees = array(
                            'etatdemande' => '',
                            'motifrefus' => '',
                            'daterefus' => NULL,
                            'heurerefus' => '00:00:00',
                            'user_refus' => NULL
                            );
            $all_model->update_ligne('dentaire', $donnees, 'numdemandedent', $numbon);

            $all_model->delete_ligne('bondanalyse', 'numbonanal', $numbon);
            $all_model->delete_ligne('prischar', 'numpch', $numbon);
            $all_model->delete_ligne('detailanal', 'numbonanal', $numbon);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Action non reconnue.']);
    }

    public function rechercher_factures_prestataire(Request $req)
    {
        $all_model = new All_model();
        $page_data['prestataire'] = $prestataire = $req->input('prestataire') ?? "";
        $page_data['mois'] = $mois = $req->input('mois') ?? "";
        $page_data['annee'] = $annee = $req->input('annee') ?? "";
        $page_data['periode'] = $annee.'-'.$mois ?? "";

        $page_data['donnees'] = $all_model->infos_bordereau_prestataire($prestataire, $mois, $annee);
        return view('ajax/_siege/reception_factures_box/resultat_recherche', $page_data);
    }

    public function valider_depot_facture_box(Request $req)
    {
        $all_model = new All_model();
        $total_facture = $req->input('total_facture') ?? "";
        $periode = $req->input('periode') ?? "";
        $codpresta = $req->input('codpresta') ?? "";

        # ON VERIFIE SI LA FACTURE A DEJA ETE DEPOSEE POUR LA PERIODE RENSEIGNEE
        $verification = $all_model->verif_validation_depot($codpresta, $periode);
        if(count($verification) > 0)
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="La facture de cette période a déjà été déposée pour ce prestataire avec un montant de '.$verification[0]->montant_depot.' F.CFA.">
                ';
            exit();
        }

		$donnees = array('periode_fact' => $periode,
						'codpresta' => $codpresta,
						'montant_depot' => $total_facture,
						'date_depot' => dateheure(3),
						'heure_depot' => dateheure(5),
						'login' => session()->get('userdata')['user_name']
						);
        $all_model->add_ligne('reception_facture_box', $donnees);
    }

    public function verifier_prise_lunettes(Request $req)
    {
        $all_model = new All_model();
        $page_data['matricule'] = $matricule = $req->input('matricule') ?? "";
        $donnees = $page_data['donnees'] = $all_model->verifie_la_derniere_prise_de_lunettes_de_l_assure($matricule);
        if((count($donnees) > 0)&&($donnees[0]->derniere_pch))
        {
            $page_data['donnees_pch'] = "Le ".date_fr($donnees[0]->derniere_pch);
        }
        return view('ajax/parametrages_divers/verification_optique/resultat_derniere_prise_lunettes', $page_data);
    }

    public function enregistrer_autorisation_bon(Request $req)
    {
        $all_model = new All_model();

        $type_bon = $req->input('type_bon') ?? "";
        $codgaran = $req->input('acte_autorise') ?? "";
        $matricule = $req->input('matricule_autorise') ?? "";
        $nbre_bon = $req->input('qte_bon') ?? "";
        $codpresta = $req->input('prestataire') ?? "";
        $motif_autorisation = $req->input('motif') ?? "";

        # VERIFICATION
        $infos_autorisation = $all_model->get_autorisations_diverses($type_bon, $matricule, $codpresta, $codgaran, dateheure(3));
        if(count($infos_autorisation) > 0)
        {
            $nbre_bon_autorise = $infos_autorisation[0]->nbre_bon_autorise;
            $nbre_bon_autorise = $nbre_bon_autorise + 1 ;
            $donnees = ['nbre_bon_autorise' => $nbre_bon_autorise];
            $all_model->update_ligne('autorisations_diverses', $donnees, 'id', $infos_autorisation[0]->id);
            exit();
        }

        $donnees = [
                    'matricule' => $matricule,
                    'type_bon' => $type_bon,
                    'codgaran' => $codgaran,
                    'codpresta' => $codpresta,
                    'nbre_bon_autorise' => $nbre_bon,
                    'motif_autorisation' => $motif_autorisation,
                    'date_autorisation' => dateheure(3),
                    'user_autorisation' => session()->get('userdata')['user_name']
                ];
        $all_model->add_ligne('autorisations_diverses', $donnees);
    }

    public function imprimer_code_validation_optique_par_matricule(Request $req)
    {
        $all_model = new All_model();
        $page_data['matricule'] = $matricule = $req->input('matricule') ?? "";
        $donnees = $page_data['donnees'] = $all_model->rechercher_le_dernier_numero_de_prise_en_charge_optique($matricule);
        if((count($donnees) > 0)&&($donnees[0]->derniere_pch))
        {
            $page_data['donnees_pch'] = $donnees[0]->derniere_pch;
        }
        return view('ajax/parametrages_divers/verification_optique/resultat_derniere_prise_lunettes', $page_data);
    }

    public function liste_des_clients(Request $req)
    {
        $all_model = new All_model();
        $page_data['donnees'] = $all_model->liste_des_clients();
        return view('ajax/_siege/service_production/procedure_souscription/liste_des_clients', $page_data);
    }

    public function enregistrer_client(Request $req)
    {
        $all_model = new All_model();
        $compagnie = $req->input('compagnie') ?? "";
        $nomcli = $req->input('nomcli') ?? "";
        $raison_sociale = $req->input('raison_sociale') ?? "";
        $contact = $req->input('contact') ?? "";
        $commercial = $req->input('commercial') ?? "";
        $prime = $req->input('prime') ?? "";
        $taux_commission = $req->input('taux_commission') ?? "";
        $taux_gestion = $req->input('taux_gestion') ?? "";
        $adresse = $req->input('adresse') ?? "";
        $email_client = $req->input('email_client') ?? "";

        $decoup_comp = explode('|', $compagnie);
        $cod_comp = $decoup_comp[0] ?? $compagnie;
        $nom_compagnie = $decoup_comp[1] ?? ($req->input('libcomp') ?? "");
        $cod_comp = $decoup_comp[0] ?? $compagnie;
        $nom_compagnie = $decoup_comp[1] ?? ($req->input('libcomp') ?? "");

        # ON VERIFIE SI LE CLIENT SAISI EXISTE DEJA
        $verification = $all_model->get_table_where('client', 'nomcli', $nomcli);
        if(count($verification) > 0)
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le nom de client saisi existe déjà. Vous pouvez néanmoins créer une police pour lui en allant dans la tabulation police.">
                ';
            exit();
        }

		$donnees = array('nomcli' => $nomcli,
						'raisocial' => $raison_sociale,
						'adresse' => $adresse,
						'telcli' => $contact,
						'portefeuil' => 1,
						'mtprime' => $prime,
						'tauxcom' => $taux_commission,
						'tauxgest' => $taux_gestion,
						'email' => $email_client,
						'codcomp' => $decoup_comp[0],
						'codcom' => $commercial
						);
        $all_model->add_ligne('client', $donnees);

        # ON MET LES INFOS DU CLIENT EN SESSION
        $donnees['nom_compagnie'] = $decoup_comp[1];
        $donnees['numcli_modif'] = '';
        Session::put('infos_client_en_memoire', $donnees);
    }

    public function url_client_en_session(Request $req)
    {
        $all_model = new All_model();
        $compagnie = $req->input('codcomp') ?? "";
        $numcli_modif = $req->input('numcli_modif') ?? "";
        $nomcli = $req->input('nomcli') ?? "";
        $raison_sociale = $req->input('raisonsocial') ?? "";
        $contact = $req->input('telcli') ?? "";
        $commercial = $req->input('codcom') ?? "";
        $prime = $req->input('mtprime') ?? "";
        $taux_commission = $req->input('tauxcom') ?? "";
        $taux_gestion = $req->input('tauxgest') ?? "";
        $adresse = $req->input('adresse') ?? "";
        $email_client = $req->input('email') ?? "";
        $decoup_comp = explode('|', $compagnie);
        $cod_comp = $decoup_comp[0] ?? $compagnie;
        $nom_compagnie = $decoup_comp[1] ?? ($req->input('libcomp') ?? "");

		$donnees = [
                    'numcli_modif' => $numcli_modif,
                    'nomcli' => $nomcli,
                    'raisocial' => $raison_sociale,
                    'adresse' => $adresse,
                    'telcli' => $contact,
                    'portefeuil' => 1,
                    'mtprime' => $prime,
                    'tauxcom' => $taux_commission,
                    'tauxgest' => $taux_gestion,
                    'email' => $email_client,
                    'codcomp' => $cod_comp,
                    'codcom' => $commercial
                    ];

        # ON MET LES INFOS DU CLIENT EN SESSION
        $donnees['nom_compagnie'] = $nom_compagnie;
        Session::put('infos_client_en_memoire', $donnees);

        # ON MET LES INFOS DE LA POLICE EN SESSION
        $donnees_client_police['numcli'] = $numcli_modif;
        $numero_police = $donnees_client_police['polrempl'] = $all_model->get_field_by_id('police', 'polrempl', 'numcli', $numcli_modif) ?? '';
        Session::put('infos_police_en_memoire', $donnees_client_police);
        Session::put('numero_police', $numero_police);
    }

    public function modifier_client(Request $req)
    {
        $all_model = new All_model();
        $compagnie = $req->input('compagnie') ?? "";
        $nomcli = $req->input('nomcli') ?? "";
        $raison_sociale = $req->input('raison_sociale') ?? "";
        $contact = $req->input('contact') ?? "";
        $commercial = $req->input('commercial') ?? "";
        $prime = $req->input('prime') ?? "";
        $taux_commission = $req->input('taux_commission') ?? "";
        $taux_gestion = $req->input('taux_gestion') ?? "";
        $adresse = $req->input('adresse') ?? "";
        $email_client = $req->input('email_client') ?? "";
        $numcli_modif = $req->input('numcli_modif') ?? "";

        $decoup_comp = explode('|', $compagnie);
		$donnees = array('nomcli' => $nomcli,
						'raisocial' => $raison_sociale,
						'adresse' => $adresse,
						'telcli' => $contact,
						'portefeuil' => 1,
						'mtprime' => $prime,
						'tauxcom' => $taux_commission,
						'tauxgest' => $taux_gestion,
						'email' => $email_client,
						'codcomp' => $decoup_comp[0],
						'codcom' => $commercial
						);
        $all_model->update_ligne('client', $donnees, 'numcli', $numcli_modif);
    }

    public function modifier_police(Request $req)
    {
        $all_model = new All_model();
        $date_saisie = $req->input('date_saisie') ?? "";
        $date_adhesion = $req->input('date_adhesion') ?? "";
        $date_effet = $req->input('date_effet') ?? "";
        $date_echeance = $req->input('date_echeance') ?? "";
        $client = $req->input('client') ?? "";
        $police_modif = $req->input('police_modif') ?? "";
		$donnees = [
                    'datadh' => $date_adhesion,
                    'dateff' => $date_effet,
                    'datech' => $date_echeance,
                    'datesaisie' => $date_saisie
                    ];
        $all_model->update_ligne('police', $donnees, 'polrempl', $police_modif);
    }

    public function tab_process_client(Request $req)
    {
        $all_model = new All_model();
        $page_data['tab'] = $tab = $req->input('tab') ?? "";
        $page_data['nomcli'] = "";
        $page_data['nomcli_affiche'] = "";
        $page_data['codcomp'] = "";
        $page_data['nom_compagnie'] = "";
        $page_data['numcli'] = "";

        $page_data['date_saisie_modif'] = '';
        $page_data['datadh_modif'] = '';
        $page_data['dateff_modif'] = '';
        $page_data['datech_modif'] = '';
        // var_dump(Session::get('infos_client_en_memoire')); exit;
        if($tab == 'polices')
        {
            if((Session::get('infos_client_en_memoire'))&&(Session::get('infos_client_en_memoire')['numcli_modif']))
            {
                $page_data['nomcli'] = $nomcli = Session::get('infos_client_en_memoire')['nomcli'];
                $page_data['nomcli_affiche'] = Session::get('infos_client_en_memoire')['nomcli'];
                $page_data['codcomp'] = Session::get('infos_client_en_memoire')['codcomp'];
                $page_data['nom_compagnie'] = Session::get('infos_client_en_memoire')['nom_compagnie'];
                $numcli = $page_data['numcli_modif'] = Session::get('infos_client_en_memoire')['numcli_modif'];
                $infos_police = $all_model->get_table_where('police', 'numcli', $numcli);
                $page_data['police_modif'] = $infos_police[0]->polrempl ?? '';
                $page_data['police_interne_modif'] = $infos_police[0]->numpol ?? '';
                $page_data['date_saisie_modif'] = $infos_police[0]->datesaisie ?? '';
                $page_data['datadh_modif'] = $infos_police[0]->datadh ?? '';
                $page_data['dateff_modif'] = $infos_police[0]->dateff ?? '';
                $page_data['datech_modif'] = $infos_police[0]->datech ?? '';
            }

            if((Session::get('infos_client_en_memoire'))&&(!Session::get('infos_client_en_memoire')['numcli_modif'])&&(Session::get('infos_client_en_memoire')['nomcli']))
            {
                $page_data['nomcli'] = $nomcli = Session::get('infos_client_en_memoire')['nomcli'];
                $page_data['nomcli_affiche'] = Session::get('infos_client_en_memoire')['nomcli'];
                $page_data['codcomp'] = Session::get('infos_client_en_memoire')['codcomp'];
                $page_data['nom_compagnie'] = Session::get('infos_client_en_memoire')['nom_compagnie'];
                $page_data['numcli'] = $all_model->get_field_by_id('client', 'numcli', 'nomcli', $nomcli);
            }

            $page_data['clients'] = $all_model->get_table('client');
            return view('ajax/_siege/service_production/procedure_souscription/form_tabutations/polices', $page_data);
        }

        if($tab == 'produits')
        {
            $page_data['numcli'] = "";
            $page_data['polrempl'] = "";
            $page_data['nomcli_affiche'] = "";
            $page_data['produits'] = [];
            // var_dump(Session::get('infos_police_en_memoire')); exit;
            if(Session::get('infos_police_en_memoire'))
            {
                $page_data['numcli'] = $numcli = Session::get('infos_police_en_memoire')['numcli'];
                $page_data['polrempl'] = Session::get('infos_police_en_memoire')['polrempl'];
                $page_data['nomcli_affiche'] = $all_model->get_field_by_id('client', 'nomcli', 'numcli', $numcli);
                $page_data['produits'] = $all_model->get_table_where('produit', 'numcli', $numcli);
            }
            $page_data['clients'] = $all_model->get_table('client');
            $page_data['branches'] = $all_model->get_table('branche');
            $page_data['niveaux'] = $all_model->get_table('niveau');
            return view('ajax/_siege/service_production/procedure_souscription/form_tabutations/produits', $page_data);
        }
    }

    public function enregistrer_police(Request $req)
    {
        $all_model = new All_model();
        $date_saisie = $req->input('date_saisie') ?? "";
        $date_adhesion = $req->input('date_adhesion') ?? "";
        $date_effet = $req->input('date_effet') ?? "";
        $date_echeance = $req->input('date_echeance') ?? "";
        $client = $req->input('client') ?? "";

        # ON VERIFIE SI LE CLIENT A DEJA UNE POLICE
        $verification = $all_model->get_table_where('police', 'numcli', $client);
        if(count($verification) > 0)
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Une police a déjà été créée pour le client que vous avez sélectionné. Vous pouvez néanmoins créer des produits pour lui.">
                ';
            exit();
        }

        $annee = date('Y');
        $prefixe = $annee;

        $max_id = DB::table('police')
            ->where('polrempl', 'like', $prefixe . '%')
            ->whereRaw('CHAR_LENGTH(polrempl) = 10')
            ->max('polrempl');

        $sequence = 1;
        if(!empty($max_id) && ctype_digit((string) $max_id))
        {
            $sequence = intval(substr((string) $max_id, 4, 6)) + 1;
        }

        if($sequence > 999999)
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="La limite annuelle de 999999 polices est atteinte pour l’année '.$annee.'.">
                ';
            exit();
        }

        $numpol = str_pad((string) $sequence, 6, '0', STR_PAD_LEFT);
        $polrempl = $prefixe . $numpol;
        $numpol = $polrempl;

        $donnees = array('polrempl' => $polrempl,
                        'numpol' => $numpol,
                        'numcli' => $client,
                        'datadh' => $date_adhesion,
                        'dateff' => $date_effet,
                        'datech' => $date_echeance,
                        'datesaisie' => $date_saisie,
                        'replik' => 1,
                        'suspendu' => 0
                        );
        $all_model->add_ligne('police', $donnees);

        # ON MET LES INFOS DE LA POLICE EN SESSION
        Session::put('infos_police_en_memoire', $donnees);
    }

    public function enregistrer_produit(Request $req)
    {
        $all_model = new All_model();
        $libelle_produit = $req->input('libelle_produit') ?? "";
        $cotisation = $req->input('cotisation') ?? "";
        $cout_enfant_supplementaire = $req->input('cout_enfant_supplementaire') ?? "";
        $age_maxi = $req->input('age_maxi') ?? "";
        $plafond_famille = $req->input('plafond_famille') ?? "";
        $plafond_individuel = $req->input('plafond_individuel') ?? "";
        $branche = $req->input('branche') ?? "";
        $niveau = $req->input('niveau') ?? "";
        $client = $req->input('client') ?? "";
        $codprod = generer_code_produit('produit', 'codprod', 'P');

        $donnees = array('codprod' => $codprod,
                    'libprod' => $libelle_produit,
                    'mtprod' => $cotisation,
                    'enfsup' => $cout_enfant_supplementaire,
                    'plafamille' => $plafond_famille,
                    'plamembre' => $plafond_individuel,
                    'numniv' => $niveau,
                    'codbranche' => $branche,
                    'numcli' => $client,
                    'agemax' => $age_maxi
                    );
        $all_model->add_ligne('produit', $donnees);

        # CHARGEMENT DE LA VUE
        $page_data['produits'] = $all_model->get_table_where('produit', 'numcli', $client);
        $numero_police = $all_model->get_field_by_id('police', 'polrempl', 'numcli', $client);
        Session::put('numero_police', $numero_police);
        return view('ajax/_siege/service_production/procedure_souscription/form_tabutations/produits_ajoutes', $page_data);
    }

    public function modifier_produit(Request $req)
    {
        $all_model = new All_model();
        $libelle_produit = $req->input('libelle_produit') ?? "";
        $cotisation = $req->input('cotisation') ?? "";
        $cout_enfant_supplementaire = $req->input('cout_enfant_supplementaire') ?? "";
        $age_maxi = $req->input('age_maxi') ?? "";
        $plafond_famille = $req->input('plafond_famille') ?? "";
        $plafond_individuel = $req->input('plafond_individuel') ?? "";
        $branche = $req->input('branche') ?? "";
        $niveau = $req->input('niveau') ?? "";
        $client = $req->input('client') ?? "";
        $codprod_modif = $req->input('codprod_modif') ?? "";

        $donnees = [
                    'libprod' => $libelle_produit,
                    'mtprod' => $cotisation,
                    'enfsup' => $cout_enfant_supplementaire,
                    'plafamille' => $plafond_famille,
                    'plamembre' => $plafond_individuel,
                    'numniv' => $niveau,
                    'codbranche' => $branche,
                    'numcli' => $client,
                    'agemax' => $age_maxi
                    ];
        $all_model->update_ligne('produit', $donnees, 'codprod', $codprod_modif);
    }

    public function affiche_les_produits_du_client(Request $req)
    {
        $all_model = new All_model();
        $client_select = $req->input('client_select') ?? "";

        # CHARGEMENT DE LA VUE
        $page_data['produits'] = $all_model->get_table_where('produit', 'numcli', $client_select);
        $numero_police = $all_model->get_field_by_id('police', 'polrempl', 'numcli', $client_select);
        Session::put('numero_police', $numero_police);
        return view('ajax/_siege/service_production/procedure_souscription/form_tabutations/produits_ajoutes', $page_data);
    }

    public function parametrage_carte(Request $req)
    {
        $all_model = new All_model();
        $page_data['codprod'] = $codprod = $req->input('codprod') ?? "";
        $page_data['libprod'] = $libprod = $req->input('libprod') ?? "";
        $page_data['numniv'] = $numniv = $req->input('numniv') ?? "";
        $page_data['affiche_valeurs'] = "oui";

        # CHARGEMENT DE LA VUE
        $garanties_du_produit = $page_data['garanties_du_produit'] = $all_model->garanties_du_produit($codprod);
        // var_dump($page_data['garanties_du_produit']); exit;
        if(count($garanties_du_produit) === 0)
        {
            $page_data['garanties_du_produit'] = $all_model->garanties_du_produit('PDD4A15');
            $page_data['affiche_valeurs'] = "";
        }
        return view('ajax/_siege/service_production/procedure_souscription/form_tabutations/parametrages_cartes', $page_data);
    }

    public function gestion_avenant(Request $req)
    {
        $all_model = new All_model();
        $page_data['codprod'] = $codprod = $req->input('codprod') ?? "";
        $page_data['libprod'] = $libprod = $req->input('libprod') ?? "";
        $page_data['numniv'] = $numniv = $req->input('numniv') ?? "";

        # CHARGEMENT DE LA VUE
        $page_data['donnees_avenant'] = $all_model->get_table_where('avenant', 'codprod', $codprod);
        $page_data['type_avenant'] = $all_model->get_table('type_avenant');
        return view('ajax/_siege/service_production/procedure_souscription/form_tabutations/gestion_avenant', $page_data);
    }

    public function enregistrer_garanties_produit(Request $req)
    {
        $all_model = new All_model();
        $donnees_tableau = $req->input('donnees_tableau') ?? "";
        $nombre_lignes = $req->input('nombre_lignes') ?? "";
        $codprod = $req->input('codprod') ?? "";

        # VERIFIONS SI LE PRODUIT AVAIT DEJA ETE PARAMETRE
        $verif = $all_model->get_table_where('garantieproduit', 'codprod', $codprod);
        if(count($verif) > 0)
        {   # SI UN PARAMETRAGE EXISTE DEJA
            foreach($donnees_tableau as $value)
            {
                $codtypgar = $value['codtypgar'];
                $tauxpol = $value['tauxpol'];
                $tauxpub = $value['tauxpub'];
                $tauxcomp = $value['tauxcomp'];
                $carence = $value['carence'];
                $plafond = $value['plafond'];

                # MISE A JOUR DE LA TABLE GARANTIEPRODUIT
                $donnees = [
                            'tauxpol' => $tauxpol,
                            'tauxpub' => $tauxpub,
                            'tauxcomp' => $tauxcomp,
                            'carence' => $carence,
                            'plafond' => $plafond,
                            'codtypgar' => $codtypgar,
                            'codprod' => $codprod
                            ];
                $all_model->mise_a_jour_garantie_produit($donnees);
            }
            echo '<input type="hidden" id="message" value="Les garanties du produit ont été modifiées avec succès.">';
        }else
        {   # SI C'EST UN NOUVEAU PARAMETRAGE
            foreach($donnees_tableau as $value)
            {
                $codtypgar = $value['codtypgar'];
                $tauxpol = $value['tauxpol'];
                $tauxpub = $value['tauxpub'];
                $tauxcomp = $value['tauxcomp'];
                $carence = $value['carence'];
                $plafond = $value['plafond'];

                # AJOUT DANS LA TABLE GARANTIEPRODUIT
                $donnees = [
                            'tauxpol' => $tauxpol,
                            'tauxpub' => $tauxpub,
                            'tauxcomp' => $tauxcomp,
                            'carence' => $carence,
                            'codtypgar' => $codtypgar,
                            'codprod' => $codprod,
                            'plafond' => $plafond
                            ];
                $all_model->add_ligne('garantieproduit', $donnees);
            }
            echo '<input type="hidden" id="message" value="Les garanties du produit ont été enregistrées avec succès.">';
        }
    }

    public function enregistrer_avenant(Request $req)
    {
        $all_model = new All_model();
        $type_avenant = $req->input('type_avenant') ?? "";
        $actif = $req->input('actif') ?? "";
        $date_effet = $req->input('date_effet') ?? "";
        $date_echeance = $req->input('date_echeance') ?? "";
        $codprod = $req->input('codprod') ?? "";
        $numero_police = Session::get('numero_police');

        # DESACTIVATION DES AUTRES AVENANTS POUR CE PRODUIT
        $all_model->desactivation_des_autres_avenants($codprod, $type_avenant);

        # AJOUT DANS LA TABLE AVENANT
        $donnees = [
                    'codprod' => $codprod,
                    'numavt' => $type_avenant,
                    'dateff' => $date_effet,
                    'datech' => $date_echeance,
                    'polrempl' => $numero_police,
                    'actif' => $actif
                    ];
        $all_model->add_ligne('avenant', $donnees);

        # REINITIALISATION DES PLAFONDS ATTEINTS
        $all_model->reinitialisation_plafonds_atteints($numero_police);

        $page_data['donnees_avenant'] = $all_model->get_table_where('avenant', 'codprod', $codprod);
        return view('ajax/_siege/service_production/procedure_souscription/form_tabutations/avenants_ajoutes', $page_data);
    }

    public function modifie_avenant(Request $req)
    {
        $all_model = new All_model();
        $codprod = $req->input('codprod') ?? "";
        $type_avenant = $req->input('type_avenant') ?? "";
        $actif = $req->input('actif') ?? "0";
        $date_effet = $req->input('date_effet') ?? "";
        $date_echeance = $req->input('date_echeance') ?? "";
        $id_avenant_modif = $req->input('id_avenant_modif') ?? "";

        # AJOUT DANS LA TABLE AVENANT
        $donnees = [
                    'numavt' => $type_avenant,
                    'dateff' => $date_effet,
                    'datech' => $date_echeance,
                    'actif' => $actif
                    ];
        $all_model->update_ligne('avenant', $donnees, 'idenreg', $id_avenant_modif);
    }

    public function enregistrer_adherent(Request $req)
    {
        $all_model = new All_model();
        $nom = $req->input('nom');
        $prenoms = $req->input('prenoms');
        $status_adherent = $req->input('status_adherent');
        $apporteur = $req->input('apporteur');
        $profession = $req->input('profession');
        $residence = $req->input('residence');
        $tel = $req->input('tel');
        $email = $req->input('email') ?? NULL;
        $date_adhesion = $req->input('date_adhesion') ?? NULL;
        $date_incorporation = $req->input('date_incorporation') ?? NULL;
        $idville = $req->input('idville') ?: NULL;
        $codprod = $req->input('codprod');
        $sexe = $req->input('sexe') ?? 1;
        $datenais = $req->input('datenais') ?? NULL;
        $lieunaiss = $req->input('lieunaiss');
        $filiation = $req->input('filiation') ?? 1;
        $replik = $req->input('replik') ?? 0;
        $prime_a_prelever = $req->input('prime_a_prelever') ?? 0;
        $mode_prelevement = $req->input('mode_prelevement') ?? 0;
        $prime_acpci = $req->input('prime_acpci') ?? 0;
        $plafond_pharmacie = $req->input('plafond_pharmacie') ?? 0;
        $prime_individuel_accident = $req->input('prime_individuel_accident') ?? 0;
        $date_individuel_accident = $req->input('date_individuel_accident') ?? NULL;
        $type_tarification = $req->input('type_tarification') ?? 0;
        $matricule_solde = $req->input('matricule_solde');
        $code_guichet = $req->input('code_guichet') ?? 0;
        $num_compte = $req->input('num_compte') ?? 0;
        $cle_rib = $req->input('cle_rib') ?? 0;
        $banque = $req->input('banque') ?? 0;
        $taux_majoration = $req->input('taux_majoration');
        $pathologie_chronique = $req->input('pathologie_chronique') ?? [];
        $accord_majoration = $req->input('accord_majoration');
        $date_declaration = $req->input('date_declaration');
        $date_annulation = $req->input('date_annulation');
        $montant_pathologie = $req->input('montant_pathologie');
        $montant_autre = $req->input('montant_autre');
        $motif_majoration = $req->input('motif_majoration');
        $prime_de_base = $req->input('prime_de_base');
        $polrempl = $req->input('polrempl');
        $matricule_cnam = $req->input('matricule_cnam');
        $produit_souscrit_confort_genere = $req->input('produit_souscrit_confort_genere');
        // $numcarte = $all_model->get_max_id('adherent', 'numcart') + 1;
        $numcarte = $all_model->get_next_numcart();


        $matricule_numfam = generer_matricule_assure($polrempl);
        $matricule = $matricule_numfam['matricule'];
        $numfam = $matricule_numfam['numfam'];

        if(!empty($pathologie_chronique)){$patho_chronique = 1;}else{$patho_chronique = 0;}
        if($matricule_solde){$preleve = 1;}else{$preleve = 0;}
        if($num_compte){$prebanc = 1;}else{$prebanc = 0;}
        if($matricule_cnam){$enrolement_cnam = 1;}else{$enrolement_cnam = 0;}

        # AJOUT DANS LA TABLE ADHERENT
        $donnees = [
                    'matricule' => $matricule,
                    'codbanq' => $banque,
                    'codcom' => $apporteur,
                    'polrempl' => $polrempl,
                    'numfam' => $numfam,
                    'numembr' => 1,
                    'numcart' => $numcarte,
                    'nom' => $nom,
                    'prenoms' => $prenoms,
                    'nomassure' => $nom.' '.$prenoms,
                    'datenais' => $datenais,
                    'profession' => $profession,
                    'residence' => $residence,
                    'idville' => $idville,
                    'sexe' => $sexe,
                    'codefiliation' => $filiation,
                    'codguich' => $code_guichet,
                    'numcptbanq' => $num_compte,
                    'clerib' => $cle_rib,
                    'preleve' => $preleve,
                    'tel' => $tel,
                    'primbase' => $prime_de_base,
                    'primeprelve' => $prime_a_prelever,
                    'matprel' => $matricule_solde,
                    'dateincorp' => $date_incorporation,
                    'datecrea' => dateheure(3),
                    'prebanc' => $prebanc,
                    'replik' => $replik,
                    'email' => $email,
                    'datadh' => $date_adhesion,
                    'carte' => 0,
                    'certificat' => 0,
                    'tutelle' => 0,
                    'suspendu' => 0,
                    'lieunaiss' => $lieunaiss,
                    'codprod' => $codprod,
                    'montmaj' => $montant_pathologie,
                    'plafpharmacie' => $plafond_pharmacie,
                    'montmajautre' => $montant_autre,
                    'motifmajor' => $motif_majoration,
                    'indivaccid' => 0,
                    'primeindivaccid' => $prime_individuel_accident,
                    'dateincorpindivaccid' => $date_individuel_accident,
                    'cartedesactive' => 0,
                    'patho_chronique' => $patho_chronique,
                    'taux_majoration' => $taux_majoration,
                    'type_tarif' => $type_tarification,
                    'majoration_acpci' => $prime_acpci,
                    'status' => $status_adherent,
                    'mode_paiement' => $mode_prelevement,
                    'enrolement_cnam' => $enrolement_cnam,
                    'matricule_cnam' => $matricule_cnam,
                    'accord_patho' => $accord_majoration,
                    'date_debut_patho' => $date_declaration,
                    'date_fin_patho' => $date_annulation,
                    'user_liaison_patho' => session()->get('userdata')['user_name']
                    ];
        $all_model->add_ligne('adherent', $donnees);

        # AJOUT DES PATHOLOGIES
        foreach($pathologie_chronique as $value)
        {
            $donnees_pathologie = array('matricule' => $matricule, 'codpat' => $value);
            $all_model->add_ligne('patho_declare', $donnees_pathologie);
        }

        # CREATION DE LA FAMILLE CONFORT
        if($produit_souscrit_confort_genere != '0')
        {
            $polrempl = "1262";
            $matricule_numfam = generer_matricule_assure($polrempl);
            $matricule_confort = $matricule_numfam['matricule'];
            $numfam_confort = $matricule_numfam['numfam'];
            $decoup_produit = explode('|', $produit_souscrit_confort_genere);
            $numcarte = $all_model->get_next_numcart();

            $donnees = [
                        'matricule' => $matricule_confort,
                        'codbanq' => $banque,
                        'codcom' => $apporteur,
                        'polrempl' => $polrempl,
                        'numfam' => $numfam_confort,
                        'numembr' => 1,
                        'numcart' => $numcarte,
                        'nom' => $nom,
                        'prenoms' => $prenoms,
                        'nomassure' => $nom.' '.$prenoms,
                        'datenais' => $datenais,
                        'profession' => $profession,
                        'residence' => $residence,
                        'idville' => $idville,
                        'sexe' => $sexe,
                        'codefiliation' => $filiation,
                        'codguich' => $code_guichet,
                        'numcptbanq' => $num_compte,
                        'clerib' => $cle_rib,
                        'preleve' => $preleve,
                        'tel' => $tel,
                        'primbase' => $decoup_produit[1],
                        'primeprelve' => $decoup_produit[1],
                        'matprel' => $matricule_solde,
                        'dateincorp' => $date_incorporation,
                        'datecrea' => dateheure(3),
                        'prebanc' => $prebanc,
                        'replik' => $replik,
                        'email' => $email,
                        'datadh' => $date_adhesion,
                        'carte' => 0,
                        'certificat' => 0,
                        'tutelle' => 0,
                        'suspendu' => 0,
                        'lieunaiss' => $lieunaiss,
                        'codprod' => $decoup_produit[0],
                        'montmaj' => $montant_pathologie,
                        'plafpharmacie' => $plafond_pharmacie,
                        'montmajautre' => $montant_autre,
                        'motifmajor' => $motif_majoration,
                        'indivaccid' => 0,
                        'primeindivaccid' => $prime_individuel_accident,
                        'dateincorpindivaccid' => $date_individuel_accident,
                        'cartedesactive' => 0,
                        'patho_chronique' => $patho_chronique,
                        'taux_majoration' => $taux_majoration,
                        'type_tarif' => $type_tarification,
                        'majoration_acpci' => $prime_acpci,
                        'status' => $status_adherent,
                        'mode_paiement' => $mode_prelevement,
                        'enrolement_cnam' => $enrolement_cnam,
                        'matricule_cnam' => $matricule_cnam,
                        'accord_patho' => $accord_majoration,
                        'date_debut_patho' => $date_declaration,
                        'date_fin_patho' => $date_annulation,
                        'user_liaison_patho' => session()->get('userdata')['user_name']
                        ];
            $all_model->add_ligne('adherent', $donnees);

            # AJOUT DANS LA TABLE AVENANT
            $donnees = ['confort' => 1, 'matricule_confort' => $matricule_confort];
            $all_model->update_ligne('adherent', $donnees, 'matricule', $matricule);

            echo '
                <input type="hidden" id="numfam_confort_cree" value="'.$numfam_confort.'">
                <input type="hidden" id="matricule_confort_cree" value="'.$matricule_confort.'">
            ';
        }

        echo '
                <input type="hidden" id="numfam_cree" value="'.$numfam.'">
                <input type="hidden" id="matricule_cree" value="'.$matricule.'">
            ';
    }

    public function upload_image(Request $req)
    {
        $matricule = $req->input('matricule') ?? "";
        $dossier = "../imagesogemad/";
        $filename = $_FILES['photo_1']['name'];

        # ON RENOMME LE FICHIER
        $fichier_renomme = $matricule.'.png';
        $chemin_destionation = $dossier.$fichier_renomme;
        # MISE EN LIGNE DE LA PHOTO
        if(move_uploaded_file($_FILES['photo_1']['tmp_name'], $chemin_destionation))
        {
            echo "La photo a été renommée sous le nom : <font style='color: red;'>".$fichier_renomme."</font> et a été  mise en ligne avec succès.";
        }
    }

    public function upload_fiche_adhesion(Request $req)
    {
        $numfam = ltrim($req->input('numfam') ?? "", '0');
        $dossier = "../doc_archives/" . $numfam . "/";

        if ($numfam == "") {
            echo "Erreur : Numéro de famille manquant.";
            return;
        }

        if (!$req->hasFile('fiche_adhesion')) {
            echo "Erreur : Aucun fichier reçu. Vérifiez la taille max autorisée (upload_max_filesize: " . ini_get('upload_max_filesize') . ", post_max_size: " . ini_get('post_max_size') . ").";
            return;
        }

        $fichier = $req->file('fiche_adhesion');

        if (!$fichier->isValid()) {
            echo "Erreur : Fichier invalide (code " . $fichier->getError() . ").";
            return;
        }

        $extension = strtolower($fichier->getClientOriginalExtension());
        if ($extension !== 'pdf') {
            echo "Erreur : Le fichier doit être au format PDF.";
            return;
        }

        # Créer le dossier numfam s'il n'existe pas
        if (!is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }

        $fichier_renomme = "FI_ADH_" . $numfam . ".PDF";
        $chemin = $dossier . $fichier_renomme;

        if ($fichier->move($dossier, $fichier_renomme)) {
            echo "ok";
        } else {
            echo "Erreur : Impossible d'enregistrer le fichier.";
        }
    }

    public function upload_documents_creation_famille(Request $req)
    {
        $matricule = $req->input('matricule') ?? "";
        $numfam = ltrim($req->input('numfam') ?? "", '0');
        $type_doc = $req->input('type_doc') ?? "";
        $dossier = "../doc_archives/" . $numfam . "/";

        if ($matricule == "" || $numfam == "") {
            echo "Erreur : Matricule ou numéro de famille manquant.";
            return;
        }

        if (!$req->hasFile('fichier_document')) {
            echo "Erreur : Aucun fichier reçu.";
            return;
        }

        $fichier = $req->file('fichier_document');

        if (!$fichier->isValid()) {
            echo "Erreur : Fichier invalide (code " . $fichier->getError() . ").";
            return;
        }

        $extension = strtolower($fichier->getClientOriginalExtension());
        if ($extension !== 'pdf') {
            echo "Erreur : Le fichier doit être au format PDF.";
            return;
        }

        if (!is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }

        if ($type_doc == 'carte_ant_assur') {
            $fichier_renomme = "CARTE_ANT_ASSUR_" . $matricule . ".PDF";
        } elseif ($type_doc == 'prelevement') {
            $fichier_renomme = "PRELEVEMENT_" . $matricule . ".PDF";
        } else {
            echo "Erreur : Type de document inconnu.";
            return;
        }

        if ($fichier->move($dossier, $fichier_renomme)) {
            echo "ok";
        } else {
            echo "Erreur : Impossible d'enregistrer le fichier.";
        }
    }


    public function upload_documents_beneficiaire(Request $req)
    {
        $matricule = $req->input('matricule') ?? "";
        $filiation = $req->input('filiation') ?? "";
        $numfam = ltrim($req->input('numfam') ?? "", '0');
        $replace = (int)($req->input('replace') ?? 0) === 1;
        $dossier = "../doc_archives/" . $numfam . "/";
        $messages = [];

        $uploadDocument = function ($inputName, $messageErreur, $baseNom) use ($req, $dossier, $replace, &$messages) {
            if (!$req->hasFile($inputName)) {
                return;
            }

            $fichier = $req->file($inputName);
            if (!$fichier->isValid()) {
                echo "Erreur : Fichier invalide pour " . $inputName . ".";
                exit;
            }

            $extension = strtolower($fichier->getClientOriginalExtension());
            $extensionsAutorisees = ['pdf', 'jpg', 'jpeg', 'png'];
            if (!in_array($extension, $extensionsAutorisees)) {
                echo $messageErreur;
                exit;
            }

            if ($replace) {
                foreach ($extensionsAutorisees as $extExistante) {
                    $ancienFichier = $dossier . $baseNom . '.' . strtoupper($extExistante);
                    if (file_exists($ancienFichier)) {
                        @unlink($ancienFichier);
                    }
                }
            }

            $nomFichier = $baseNom . '.' . strtoupper($extension);
            if ($fichier->move($dossier, $nomFichier)) {
                $messages[] = "Document enregistré sous : <font style='color: red;'>" . $nomFichier . "</font>";
            }
        };

        # Créer le dossier numfam s'il n'existe pas
        if (!is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }

        # Adhérent (1), conjoint (2) et seconde épouse (6) : CNI + rapport médical
        if (in_array($filiation, ['1', '2', '6'])) {
            $uploadDocument('doc_cni', "Erreur : Le fichier CNI doit être au format PDF/JPG/JPEG/PNG.", 'CNI_' . $matricule);
            $uploadDocument('doc_rapport_medical', "Erreur : Le rapport médical doit être au format PDF/JPG/JPEG/PNG.", 'RAPMED_' . $matricule);
        }

        # Enfants : extrait + certificat de fréquentation + rapport médical
        if (in_array($filiation, ['3', '4', '5'])) {
            $uploadDocument('doc_extrait_naissance', "Erreur : L'extrait de naissance doit être au format PDF/JPG/JPEG/PNG.", 'CERFEXT_' . $matricule);
            $uploadDocument('doc_certificat_frequentation', "Erreur : Le certificat de fréquentation doit être au format PDF/JPG/JPEG/PNG.", 'CERTFREQ_' . $matricule);
            $uploadDocument('doc_rapport_medical', "Erreur : Le rapport médical doit être au format PDF/JPG/JPEG/PNG.", 'RAPMED_' . $matricule);
        }

        # Enfant hors famille : mêmes documents + certificat de tutelle
        if ($filiation == '5') {
            $uploadDocument('doc_certificat_tutelle', "Erreur : Le certificat de tutelle doit être au format PDF/JPG/JPEG/PNG.", 'CERTTUT_' . $matricule);
        }

        if (!empty($messages)) {
            echo implode('<br>', $messages);
        }
    }

public function upload_document_prise_en_charge(Request $req)
    {
        $numrecep = $req->input('numrecep') ?? "";
        $numbon = $req->input('numbon') ?? "";
        // Déterminer le dossier d'archivage attendu par le site public.
        // Priorité à DOCUMENT_ROOT/doc_archives (correspond à /home/.../public_html/doc_archives)
        $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', "\/\\");
        $candidate1 = $docRoot . DIRECTORY_SEPARATOR . 'doc_archives' . DIRECTORY_SEPARATOR;
        $candidate2 = public_path('doc_archives') . DIRECTORY_SEPARATOR;
        $candidate3 = base_path('doc_archives') . DIRECTORY_SEPARATOR;

        if (!empty($docRoot)) {
            $dossier = $candidate1;
        } elseif (is_dir(dirname($candidate2))) {
            $dossier = $candidate2;
        } else {
            $dossier = $candidate3;
        }
        
        if ($numrecep == "" || $numbon == "") {
            echo "Erreur : Numéro de sinistre ou numéro de bon manquant.";
            return;
        }
        
        if (!$req->hasFile('fichier_document')) {
            echo "Erreur : Aucun fichier reçu.";
            return;
        }
        
        $fichier = $req->file('fichier_document');

        if (!$fichier->isValid()) {
            echo "Erreur : Fichier invalide.";
            return;
        }

        $extension = strtolower($fichier->getClientOriginalExtension());
        if ($extension !== 'pdf') {
            echo "Erreur : Le fichier doit être au format PDF.";
            return;
        }

        if (!is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }

        // Normaliser numrecep et numbon pour éviter les slashs ou autres caractères problématiques
        $safe_numrecep = preg_replace('/[^A-Za-z0-9_-]/', '_', $numrecep);
        $safe_numbon = preg_replace('/[^A-Za-z0-9_-]/', '_', $numbon);
        $fichier_renomme = $safe_numrecep . '_' . $safe_numbon . '.PDF';

        // Diagnostics supplémentaires pour aider au débogage
        $dossier_existe = is_dir($dossier) ? 1 : 0;
        $dossier_writable = is_writable($dossier) ? 1 : 0;
        $tmp_path = method_exists($fichier, 'getRealPath') ? $fichier->getRealPath() : null;
        $file_size = method_exists($fichier, 'getSize') ? $fichier->getSize() : null;

        if (!$dossier_existe) {
            // Tentative de création
            if (!mkdir($dossier, 0755, true)) {
                echo "Erreur: impossible de créer le dossier: " . $dossier;
                return;
            }
        }

        if (!is_writable($dossier)) {
            echo "Erreur: dossier non inscriptible: " . $dossier;
            return;
        }
              
        try {
            if ($fichier->move($dossier, $fichier_renomme)) {
                // Retourner ok et le chemin complet pour vérification côté client/dev
                echo "ok|" . $dossier . $fichier_renomme;
            } else {
                echo "Erreur : Impossible d'enregistrer le fichier dans le dossier : " . $dossier . " | tmp=" . $tmp_path . " | size=" . $file_size;
            }
        } catch (\Exception $e) {
            echo "Exception lors de l'enregistrement : " . $e->getMessage() . " | dossier=" . $dossier . " | tmp=" . $tmp_path . " | size=" . $file_size;
        }
    }



    public function check_document_prise_en_charge(Request $req)
    {
        $numrecep = $req->input('numrecep') ?? "";
        $numbon = $req->input('numbon') ?? "";

        if ($numrecep == "" || $numbon == "") {
            return response()->json(['exists' => false, 'message' => 'Paramètres manquants']);
        }

        // Construire plusieurs variantes possibles du nom de fichier
        $safe_numrecep = preg_replace('/[^A-Za-z0-9_-]/', '_', $numrecep);
        $safe_numbon = preg_replace('/[^A-Za-z0-9_-]/', '_', $numbon);

        $variants = [];
        $variants[] = $safe_numrecep . '_' . $safe_numbon;
        $variants[] = str_replace(['/', '\\'], ['_', '_'], $numrecep) . '_' . $numbon;
        $variants[] = $numrecep . '_' . $numbon;
        $variants[] = $safe_numrecep . '_' . $numbon;
        $variants[] = str_replace([' ', "\t"], '_', $numrecep) . '_' . $numbon;

        // Déterminer le dossier de recherche (priorité public_path puis DOCUMENT_ROOT)
        $searchDir = public_path('doc_archives');
        if (!is_dir($searchDir)) {
            $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', "/\\");
            $candidate = $docRoot . DIRECTORY_SEPARATOR . 'doc_archives';
            if (is_dir($candidate)) {
                $searchDir = $candidate;
            }
        }

        // Base URL publique pour les documents (modifiable via .env)
        $public_base = env('SOGEMAD_PUBLIC_DOCS_URL', 'https://sogemad.com/doc_archives/');
        // s'assurer d'un slash terminal
        $public_base = rtrim($public_base, '/') . '/';

        Log::info('check_document_prise_en_charge: searching', ['numrecep' => $numrecep, 'numbon' => $numbon, 'variants' => $variants, 'searchDir' => $searchDir, 'public_base' => $public_base]);

        // Recherche récursive pour tolérer la présence dans des sous-dossiers
        if (is_dir($searchDir)) {
            try {
                $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($searchDir, \FilesystemIterator::SKIP_DOTS));
                foreach ($it as $file) {
                    if (!$file->isFile()) continue;
                    $basename = $file->getBasename('.' . $file->getExtension());
                    foreach ($variants as $cand) {
                        if (strcasecmp($basename, $cand) === 0) {
                            $ext = strtolower($file->getExtension());
                            if ($ext === 'pdf') {
                                $found = $file->getPathname();
                                $url = $public_base . basename($found);
                                Log::info('check_document_prise_en_charge: found', ['file' => $found, 'url' => $url]);
                                return response()->json(['exists' => true, 'url' => $url, 'path' => $found]);
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::error('check_document_prise_en_charge: exception during search: ' . $e->getMessage());
            }
        }

        // Dernier recours : recherche par motif contenant le numbon
        if (is_dir($searchDir)) {
            $pattern = $searchDir . DIRECTORY_SEPARATOR . '*' . $numbon . '*';
            $matches = glob($pattern);
            if ($matches) {
                foreach ($matches as $m) {
                    $ext = strtolower(pathinfo($m, PATHINFO_EXTENSION));
                    if ($ext === 'pdf') {
                        $url = $public_base . basename($m);
                        Log::info('check_document_prise_en_charge: found by fallback glob', ['file' => $m, 'url' => $url]);
                        return response()->json(['exists' => true, 'url' => $url, 'path' => $m]);
                    }
                }
            }
        }

        return response()->json(['exists' => false]);
    }

    public function upload_archivage(Request $req)
    {
        $all_model = new All_model();
        $num_facture = $req->input('num_facture') ?? "";

        $dossier = "../archivage/";
        $filename = $_FILES['photo_1']['name'];

        # ON RENOMME LE FICHIER
        $fichier_renomme = $num_facture.'.jpeg';
        $chemin_destionation = $dossier.$fichier_renomme;
        # MISE EN LIGNE DE LA PHOTO
        if(move_uploaded_file($_FILES['photo_1']['tmp_name'], $chemin_destionation))
        {
            # DESERIALISATION DES NUMEROS DE SINISTRE
            $numeros_reglement = unserialize(Session::get('numeros_reglement'));
            foreach($numeros_reglement as $value)
            {
                $donnees = ['archive' => 1];
                $all_model->update_ligne('recepsin', $donnees, 'numregle', $value);

                # REEDITION DE CHEQUE
                $reedition_cheq = unserialize(Session::get('reedition_cheq'));
                $cheq_reedition = unserialize(Session::get('cheq_reedition'));
                if($reedition_cheq == 'oui')
                {
                    $donnees_reed = ['cheque_archive' => 1, 'date_archivage' => dateheure(3), 'image_cheque' => $fichier_renomme];
		            $all_model->update_ligne('cheques_reedites', $donnees_reed, 'nouveau_cheque', $cheq_reedition);

                    Session::forget('reedition_cheq');
                    Session::forget('cheq_reedition');
                }
            }
            echo "La facture a été renommée sous le nom : <font style='color: red;'>".$fichier_renomme."</font> et a été archivée avec succès.";
        }
    }

    public function recherche_assure(Request $req)
    {
        $all_model = new All_model();
        $page_data['type_recherche'] = $type_recherche = $req->input('type_recherche') ?? "";
        $terme_recherche = $req->input('terme_recherche') ?? "";
        $page_data['page'] = $req->input('page') ?? "";
        $suite_req = "";

        if($type_recherche == 'numfam')
        {
            $suite_req = " AND adherent.numfam = '$terme_recherche' ";
            $page_data['resultat'] = $all_model->recherche_assure($suite_req);
        }

        if($type_recherche == 'matricule')
        {
            $suite_req = " AND adherent.matricule = '$terme_recherche' ";
            $page_data['resultat'] = $all_model->recherche_assure($suite_req);
        }

        if($type_recherche == 'nom')
        {
            $decoup = explode(' | ', $terme_recherche);
            if(!empty($decoup[1]))
            {
                $numfam = $decoup[1];
            }else
            {
                $numfam = "Aucune famille";
            }
            $suite_req = " AND adherent.numfam = '$numfam' ";
            $page_data['resultat'] = $all_model->recherche_assure($suite_req);
        }

        if($type_recherche == 'terme')
        {
            $terme_recherche = trim((string) $terme_recherche);
            $page_data['resultat'] = $terme_recherche === ''
                ? []
                : $all_model->recherche_assure_par_terme($terme_recherche);
        }

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/gestion_familles/resultat_recherche_assure', $page_data);
    }
    public function affiche_toutes_informations_famille_assure(Request $req)
    {
        $all_model = new All_model();
        $numfam = $req->input('numfam') ?? "";

        $suite_req = " AND adherent.numfam = '$numfam' ORDER BY codefiliation ASC, matricule DESC ";
        $resultat = $page_data['resultat'] = $all_model->recherche_assure($suite_req);
        $page_data['commerciaux'] = $all_model->get_table('commerciaux');
        $page_data['villes'] = DB::table('ville')->orderBy('nomville')->get();
        $page_data['banques'] = $all_model->get_table('banque');
        $page_data['filiations'] = $all_model->get_table('filiation');
        $page_data['pathologie'] = $all_model->get_table('pathologie');
        $page_data['produits'] = $all_model->get_table_where('produit', 'numcli', $resultat[0]->numcli);
        $page_data['produits_confort'] = $all_model->les_produits_confort('produits_confort');
        $page_data['bandeau'] = 'Informations de la famille';
        $page_data['client_portefeuille'] = $all_model->get_table_where('client', 'portefeuil', 1);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/gestion_familles/form_affiche_famille', $page_data);
    }
    public function affiche_toutes_informations_famille_assure_gestion_electronique(Request $req)
    {
        $all_model = new All_model();
        $numfam = $req->input('numfam') ?? "";

        $suite_req = " AND adherent.numfam = '$numfam' ORDER BY codefiliation ASC, matricule DESC ";
        $resultat = $page_data['resultat'] = $all_model->recherche_assure($suite_req);
        $page_data['commerciaux'] = $all_model->get_table('commerciaux');
        $page_data['banques'] = $all_model->get_table('banque');
        $page_data['filiations'] = $all_model->get_table('filiation');
        $page_data['pathologie'] = $all_model->get_table('pathologie');
        $page_data['produits'] = $all_model->get_table_where('produit', 'numcli', $resultat[0]->numcli);
        $page_data['produits_confort'] = $all_model->les_produits_confort('produits_confort');
        $page_data['champs_desactive'] = 'disabled'; // Pour la gestion électronique, désactiver les champs
        $page_data['bandeau'] = 'Informations de la famille';
        $page_data['client_portefeuille'] = $all_model->get_table_where('client', 'portefeuil', 1);

        # CHARGEMENT DE LA VUE POUR GESTION ELECTRONIQUE
        return view('ajax/_siege/service_production/gestion_familles/form_affiche_famille_gestion_electronique', $page_data);
    }

    public function afficher_les_prelements_assure(Request $req)
    {
        $all_model = new All_model();
        $numfam = $req->input('numfam') ?? "";

        $suite_req = " AND adherent.numfam = '$numfam' AND codefiliation = 1 ORDER BY matricule DESC ";
        $resultat = $page_data['resultat'] = $all_model->recherche_assure($suite_req);
        $page_data['commerciaux'] = $all_model->get_table('commerciaux');
        $page_data['banques'] = $all_model->get_table('banque');
        $page_data['pathologie'] = $all_model->get_table('pathologie');
        $page_data['produits'] = $all_model->get_table_where('produit', 'numcli', $resultat[0]->numcli);
        $page_data['produits_confort'] = $all_model->les_produits_confort('produits_confort');

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_comptabilite/situation_prelevement/form_resultat_recherche_assure', $page_data);
    }



    public function recherche_prelevement_date(Request $req)
    {
        $all_model = new All_model();
        $page_data['date_debut'] = $date_debut = $req->input('date_debut') ?? "";
        $page_data['date_fin'] = $date_fin = $req->input('date_fin') ?? "";
        $page_data['matricule'] = $matricule = $req->input('matricule') ?? "";
        $infos_prelevements = $page_data['infos_prelevements'] = $all_model->requete_situation_prelevement_adherent($matricule, $date_debut, $date_fin);

        Session::put('infos_prelevements', serialize($infos_prelevements));
        Session::put('date_debut', serialize($date_debut));
        Session::put('date_fin', serialize($date_fin));
        Session::put('prelevement_matricule', $matricule);
        Session::put('prelevement_numfam', $all_model->get_field_by_id('adherent', 'numfam', 'matricule', $matricule));
        Session::put('prelevement_nomassure', $all_model->get_field_by_id('adherent', 'nomassure', 'matricule', $matricule));

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_comptabilite/situation_prelevement/resultat_recherche_assure_date', $page_data);
    }

    public function rechercher_encaissements_banque(Request $request)
    {
        $validated = $request->validate([
            'codbanq' => ['required', 'integer', 'exists:banque,codbanq'],
            'date_debut' => ['required', 'date_format:Y-m-d'],
            'date_fin' => ['required', 'date_format:Y-m-d', 'after_or_equal:date_debut'],
            'recherche' => ['sometimes', 'nullable', 'string', 'max:100'],
            'etat' => ['sometimes', 'in:tous,paye,impaye'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);

        $banque = DB::table('banque')
            ->where('codbanq', $validated['codbanq'])
            ->first(['codbanq', 'libbanq']);

        $recherche = trim((string) ($validated['recherche'] ?? ''));
        $etat = $validated['etat'] ?? 'tous';
        $page = (int) ($validated['page'] ?? 1);
        $encaissements = $this->requeteEncaissementsBanque($validated)
            ->paginate(10, ['*'], 'page', $page);

        return view('ajax/_siege/service_comptabilite/prelevements/retours_banque/resultat', [
            'banque' => $banque,
            'encaissements' => $encaissements,
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'recherche' => $recherche,
            'etat' => $etat,
        ]);
    }

    public function imprimer_encaissements_banque(Request $request)
    {
        $validated = $request->validate([
            'codbanq' => ['required', 'integer', 'exists:banque,codbanq'],
            'date_debut' => ['required', 'date_format:Y-m-d'],
            'date_fin' => ['required', 'date_format:Y-m-d', 'after_or_equal:date_debut'],
            'recherche' => ['sometimes', 'nullable', 'string', 'max:100'],
            'etat' => ['sometimes', 'in:tous,paye,impaye'],
        ]);

        $banque = DB::table('banque')
            ->where('codbanq', $validated['codbanq'])
            ->first(['codbanq', 'libbanq']);
        $encaissements = $this->requeteEncaissementsBanque($validated)->get();

        return view('ajax/_siege/service_comptabilite/prelevements/retours_banque/impression', [
            'banque' => $banque,
            'encaissements' => $encaissements,
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'recherche' => trim((string) ($validated['recherche'] ?? '')),
            'etat' => $validated['etat'] ?? 'tous',
            'totalEncaissements' => $encaissements->count(),
            'totalMontant' => $encaissements->sum('mtpreleve'),
        ]);
    }

    private function requeteEncaissementsBanque(array $validated)
    {
        $dateFinExclusive = \Carbon\Carbon::createFromFormat('Y-m-d', $validated['date_fin'])
            ->addDay()
            ->toDateString();

        $requeteEncaissements = DB::table('encaissement')
            ->leftJoin('adherent', 'adherent.matricule', '=', 'encaissement.matricule')
            ->where('encaissement.codbanq', $validated['codbanq'])
            ->where('encaissement.datexe', '>=', $validated['date_debut'])
            ->where('encaissement.datexe', '<', $dateFinExclusive)
            ->whereNotNull('encaissement.matricule')
            ->whereRaw("TRIM(encaissement.matricule) <> ''");

        $recherche = trim((string) ($validated['recherche'] ?? ''));
        if ($recherche !== '') {
            $terme = '%' . $recherche . '%';
            $requeteEncaissements->where(function ($query) use ($terme) {
                $query->where('encaissement.matricule', 'like', $terme)
                    ->orWhere('adherent.polrempl', 'like', $terme)
                    ->orWhere('adherent.numfam', 'like', $terme)
                    ->orWhere('adherent.nomassure', 'like', $terme);
            });
        }

        $etat = $validated['etat'] ?? 'tous';
        if ($etat === 'paye') {
            $requeteEncaissements->whereRaw("TRIM(COALESCE(encaissement.codetraite, '')) = '00'");
        } elseif ($etat === 'impaye') {
            $requeteEncaissements->whereRaw("TRIM(COALESCE(encaissement.codetraite, '')) <> '00'");
        }

        return $requeteEncaissements->select([
                'encaissement.datexe',
                'adherent.polrempl',
                'adherent.numfam',
                'encaissement.matricule',
                'adherent.nomassure',
                'adherent.sexe',
                'adherent.tel',
                'encaissement.mtpreleve',
                'encaissement.numencais',
                'encaissement.codetraite',
            ])
            ->orderByDesc('encaissement.datexe')
            ->orderByDesc('encaissement.numencais');
    }

    public function envoyer_sms_impaye_encaissement_banque(Request $request)
    {
        $validated = $request->validate([
            'numencais' => ['required', 'string', 'max:100'],
        ]);

        $resultat = $this->envoyerSmsEncaissementImpaye($validated['numencais']);

        return response()->json(
            ['message' => $resultat['message']],
            $resultat['success'] ? 200 : $resultat['status']
        );
    }

    public function envoyer_sms_groupes_impayes_encaissements_banque(Request $request)
    {
        $validated = $request->validate([
            'numencais' => ['required', 'array', 'min:1', 'max:10'],
            'numencais.*' => ['required', 'string', 'max:100', 'distinct'],
        ]);

        $resultats = [];
        foreach ($validated['numencais'] as $numencais) {
            $resultat = $this->envoyerSmsEncaissementImpaye($numencais);
            $resultats[] = [
                'numencais' => $numencais,
                'success' => $resultat['success'],
                'message' => $resultat['message'],
            ];
        }

        $envoyes = count(array_filter($resultats, static function (array $resultat): bool {
            return $resultat['success'];
        }));

        return response()->json([
            'message' => $envoyes . ' SMS envoyé(s) sur ' . count($resultats) . '.',
            'sent' => $envoyes,
            'total' => count($resultats),
            'results' => $resultats,
        ]);
    }


private function envoyerSmsEncaissementImpaye(string $numencais): array
{
    $encaissement = DB::table('encaissement')
        ->where('numencais', $numencais)
        ->whereNotNull('matricule')
        ->whereRaw("TRIM(matricule) <> ''")
        ->whereRaw("TRIM(COALESCE(codetraite, '')) <> '00'")
        ->first(['matricule', 'mtpreleve', 'datexe']);

    if (!$encaissement) {
        return [
            'success' => false,
            'status' => 422,
            'message' => 'Cet encaissement n’est pas impayé ou n’est plus disponible.',
        ];
    }

    $adherent = DB::table('adherent')
        ->where('matricule', $encaissement->matricule)
        ->whereNotNull('tel')
        ->where('tel', '<>', '')
        ->orderBy('numfam')
        ->first(['tel', 'nomassure', 'matprel', 'sexe']);

    if (!$adherent) {
        return [
            'success' => false,
            'status' => 422,
            'message' => 'Aucun numéro de téléphone n’est renseigné pour cet assuré.',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Normalisation et identification de l'opérateur d'origine
    |--------------------------------------------------------------------------
    */

    $telephone = preg_replace(
        '/[\s().-]+/',
        '',
        trim((string) $adherent->tel)
    );

    // Suppression de l'indicatif ivoirien.
    if (str_starts_with($telephone, '+225')) {
        $telephone = substr($telephone, 4);
    } elseif (str_starts_with($telephone, '00225')) {
        $telephone = substr($telephone, 5);
    } elseif (preg_match('/^225\d{10}$/', $telephone)) {
        $telephone = substr($telephone, 3);
    }

    if (!preg_match('/^\d+$/', $telephone)) {
        return [
            'success' => false,
            'status' => 422,
            'message' => 'Le numéro de téléphone enregistré pour cet assuré n’est pas valide.',
        ];
    }

    $prefixesHistoriques = [
        'Moov' => [
            '01', '02', '03',
            '40', '41', '42', '43',
            '50', '51', '52', '53',
            '70', '71', '72', '73',
        ],
        'MTN' => [
            '04', '05', '06',
            '44', '45', '46',
            '54', '55', '56',
            '64', '65', '66',
            '74', '75', '76',
            '84', '85', '86',
            '94', '95', '96',
        ],
        'Orange' => [
            '07', '08', '09',
            '47', '48', '49',
            '57', '58', '59',
            '67', '68', '69',
            '77', '78', '79',
            '87', '88', '89',
            '97', '98',
        ],
    ];

    $operateurOrigine = null;

    if (strlen($telephone) === 8) {
        // Ancien numéro à 8 chiffres.
        $ancienPrefixe = substr($telephone, 0, 2);

        foreach ($prefixesHistoriques as $operateur => $prefixes) {
            if (in_array($ancienPrefixe, $prefixes, true)) {
                $operateurOrigine = $operateur;
                break;
            }
        }

        if ($operateurOrigine === null) {
            return [
                'success' => false,
                'status' => 422,
                'message' => 'Ancien préfixe ivoirien non reconnu. Vérifiez le numéro enregistré.',
            ];
        }

        // Conversion vers le nouveau format à 10 chiffres.
        $nouveauxPrefixes = [
            'Moov' => '01',
            'MTN' => '05',
            'Orange' => '07',
        ];

        $telephone = $nouveauxPrefixes[$operateurOrigine] . $telephone;

    } elseif (strlen($telephone) === 10) {
        // Numéro déjà au format actuel.
        $prefixesActuels = [
            '01' => 'Moov',
            '05' => 'MTN',
            '07' => 'Orange',
        ];

        $prefixeActuel = substr($telephone, 0, 2);

        if (!isset($prefixesActuels[$prefixeActuel])) {
            return [
                'success' => false,
                'status' => 422,
                'message' => 'Préfixe mobile ivoirien non reconnu. Vérifiez le numéro.',
            ];
        }

        $operateurOrigine = $prefixesActuels[$prefixeActuel];

    } else {
        return [
            'success' => false,
            'status' => 422,
            'message' => 'Le numéro doit contenir 8 ou 10 chiffres, avec éventuellement l’indicatif +225.',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Préparation du SMS
    |--------------------------------------------------------------------------
    */

    $montant = number_format(
        ((float) $encaissement->mtpreleve) / 100,
        0,
        ',',
        ' '
    );

    $nomAssure = trim((string) $adherent->nomassure);

    $civilite = (int) $adherent->sexe === 1
        ? 'Monsieur'
        : ((int) $adherent->sexe === 2 ? 'Madame' : '');

    $salutation = 'Bonjour'
        . ($civilite !== '' ? ' ' . $civilite : '')
        . ($nomAssure !== '' ? ' ' . $nomAssure : '');

    if ($salutation === 'Bonjour') {
        $salutation = 'Bonjour Madame, Monsieur';
    }

    $matricule = trim(
        (string) ($adherent->matprel ?: $encaissement->matricule)
    );

    $moisEncaissement = [
        1 => 'janvier',
        2 => 'février',
        3 => 'mars',
        4 => 'avril',
        5 => 'mai',
        6 => 'juin',
        7 => 'juillet',
        8 => 'août',
        9 => 'septembre',
        10 => 'octobre',
        11 => 'novembre',
        12 => 'décembre',
    ][(int) \Carbon\Carbon::parse($encaissement->datexe)->format('n')];

    $message = $salutation
        . ', votre prélèvement du mois de ' . $moisEncaissement
        . ' est revenu impayé. Prière joindre le 0757359519'
        . ' pour plus d’informations. Merci';

    /*
    |--------------------------------------------------------------------------
    | Envoi du SMS
    |--------------------------------------------------------------------------
    */

    // envoyer_sms_actif($telephone, $message); // Envoi SMS temporairement désactivé.
    return [
        'success' => false,
        'status' => 503,
        'message' => 'L’envoi des SMS est temporairement désactivé.',
    ];
}


    public function rechercher_retours_prelevements_solde(Request $request)
    {
        $validated = $request->validate([
            'date_debut' => ['required', 'date_format:Y-m-d'],
            'date_fin' => ['required', 'date_format:Y-m-d', 'after_or_equal:date_debut'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'statut' => ['sometimes', 'in:tous,payes,impayes'],
            'recherche' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);

        $dateFinExclusive = \Carbon\Carbon::createFromFormat('Y-m-d', $validated['date_fin'])
            ->addDay()
            ->toDateString();

        $encaissements = DB::table('encaissement')
            ->leftJoin('adherent', 'adherent.matricule', '=', 'encaissement.matricule')
            ->where('encaissement.codbanq', 17)
            ->where('encaissement.datexe', '>=', $validated['date_debut'])
            ->where('encaissement.datexe', '<', $dateFinExclusive)
            ->select([
                'encaissement.numencais',
                'encaissement.datexe',
                'encaissement.matricule',
                'adherent.nomassure',
                'adherent.matprel',
                'encaissement.mtpreleve AS montant',
                DB::raw('0 AS est_impaye'),
            ]);

        $impayes = DB::table('adherent')
            ->where('adherent.codfiliation', 1)
            ->whereNotNull('adherent.matprel')
            ->where('adherent.matprel', '<>', '')
            ->whereNotExists(function ($query) use ($validated, $dateFinExclusive) {
                $query->selectRaw('1')
                    ->from('encaissement')
                    ->whereColumn('encaissement.matricule', 'adherent.matricule')
                    ->where('encaissement.codbanq', 17)
                    ->where('encaissement.datexe', '>=', $validated['date_debut'])
                    ->where('encaissement.datexe', '<', $dateFinExclusive);
            })
            ->select([
                DB::raw('NULL AS numencais'),
                DB::raw('NULL AS datexe'),
                'adherent.matricule',
                'adherent.nomassure',
                'adherent.matprel',
                'adherent.primeprelve AS montant',
                DB::raw('1 AS est_impaye'),
            ]);

        $statut = $validated['statut'] ?? 'tous';
        $recherche = trim($validated['recherche'] ?? '');

        if ($recherche !== '') {
            $encaissements->where(function ($query) use ($recherche) {
                $query->where('encaissement.matricule', 'like', '%' . $recherche . '%')
                    ->orWhere('adherent.matprel', 'like', '%' . $recherche . '%')
                    ->orWhere('adherent.nomassure', 'like', '%' . $recherche . '%')
                    ->orWhere('encaissement.numencais', 'like', '%' . $recherche . '%');
            });
            $impayes->where(function ($query) use ($recherche) {
                $query->where('adherent.matricule', 'like', '%' . $recherche . '%')
                    ->orWhere('adherent.matprel', 'like', '%' . $recherche . '%')
                    ->orWhere('adherent.nomassure', 'like', '%' . $recherche . '%');
            });
        }

        $page = (int) ($validated['page'] ?? 1);
        $parPage = 50;

        if ($statut === 'payes') {
            $retours = $encaissements
                ->orderBy('encaissement.datexe')
                ->orderBy('encaissement.matricule')
                ->orderBy('encaissement.numencais')
                ->simplePaginate($parPage, ['*'], 'page', $page);
        } elseif ($statut === 'impayes') {
            $retours = $impayes
                ->orderBy('adherent.matricule')
                ->simplePaginate($parPage, ['*'], 'page', $page);
        } else {
            $offset = ($page - 1) * $parPage;
            $restantsALire = $parPage + 1;
            $lignes = collect();
            $nombrePayes = (clone $encaissements)->count();

            if ($offset < $nombrePayes) {
                $payesALire = min($restantsALire, $nombrePayes - $offset);
                $lignes = $lignes->concat(
                    (clone $encaissements)
                        ->orderBy('encaissement.datexe')
                        ->orderBy('encaissement.matricule')
                        ->orderBy('encaissement.numencais')
                        ->offset($offset)
                        ->limit($payesALire)
                        ->get()
                );
                $restantsALire -= $lignes->count();
                $offsetImpayes = 0;
            } else {
                $offsetImpayes = $offset - $nombrePayes;
            }

            if ($restantsALire > 0) {
                $lignes = $lignes->concat(
                    (clone $impayes)
                        ->orderBy('adherent.matricule')
                        ->offset($offsetImpayes)
                        ->limit($restantsALire)
                        ->get()
                );
            }

            $retours = new \Illuminate\Pagination\Paginator(
                $lignes,
                $parPage,
                $page,
                [
                    'path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(),
                    'pageName' => 'page',
                ]
            );
        }

        return view('ajax/_siege/service_comptabilite/prelevements/retours_solde/resultat', [
            'retours' => $retours,
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'statut' => $statut,
            'recherche' => $recherche,
        ]);
    }

    public function comparer_fichiers_retours_solde(Request $request)
    {
        $validated = $request->validate([
            'fichier_1' => ['required', 'file', 'mimes:csv,txt,xls,xlsx', 'max:20480'],
            'fichier_2' => ['required', 'file', 'mimes:csv,txt,xls,xlsx', 'max:20480'],
        ]);

        try {
            $fichierAller = $this->lireFichierComparaisonSolde($validated['fichier_1']);
            $fichierRetour = $this->lireFichierComparaisonSolde($validated['fichier_2']);
            $fichierRetour['periode'] = $this->extrairePeriodeDebutComparaisonSolde($fichierRetour)
                ?: $this->extrairePeriodeNomFichierComparaisonSolde(
                    $fichierRetour['name'],
                    $fichierAller['name']
                );
        } catch (\Throwable $exception) {
            Log::warning('Échec de lecture d’un fichier pour comparaison des retours solde.', [
                'fichier_1' => $validated['fichier_1']->getClientOriginalName(),
                'fichier_2' => $validated['fichier_2']->getClientOriginalName(),
                'exception' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Un fichier n’a pas pu être lu. Vérifiez son format et la présence des en-têtes sur la première ligne.',
            ], 422);
        }

        $matriculesAller = [];
        foreach ($fichierAller['rows'] as $row) {
            $matricule = trim((string) ($row[$fichierAller['key_index']] ?? ''));
            $cleMatricule = $this->normaliserMatriculeComparaisonSolde($matricule);
            if ($matricule !== '' && !isset($matriculesAller[$cleMatricule])) {
                $matriculesAller[$cleMatricule] = $matricule;
            }
        }

        $infosAdherents = [];
        foreach (array_chunk(array_values($matriculesAller), 500) as $matriculesChunk) {
            $adherents = DB::table('adherent')
                ->whereIn('matprel', $matriculesChunk)
                ->orderBy('matprel')
                ->orderBy('numfam')
                ->orderBy('polrempl')
                ->get(['matprel', 'nomassure', 'polrempl', 'numfam', 'tel', 'codefiliation']);
            foreach ($adherents as $adherent) {
                $cleMatprel = $this->normaliserMatriculeComparaisonSolde($adherent->matprel);
                if ($cleMatprel !== '') {
                    $estAssurePrincipal = (int) $adherent->codefiliation === 1;
                    if (!isset($infosAdherents[$cleMatprel])) {
                        $infosAdherents[$cleMatprel] = [
                            'nom' => $estAssurePrincipal ? $adherent->nomassure : null,
                            'polrempl' => $adherent->polrempl,
                            'numfam' => $adherent->numfam,
                            'telephoneDisponible' => !empty($adherent->tel),
                        ];
                    } elseif ($estAssurePrincipal && $adherent->nomassure) {
                        $infosAdherents[$cleMatprel]['nom'] = $adherent->nomassure;
                    }
                    if (empty($infosAdherents[$cleMatprel]['telephoneDisponible']) && !empty($adherent->tel)) {
                        $infosAdherents[$cleMatprel]['telephoneDisponible'] = true;
                    }
                }
            }
        }

        return response()->json([
            'fichier_1' => $fichierAller,
            'fichier_2' => $fichierRetour,
            'infos_adherents' => $infosAdherents,
        ]);
    }

    public function exporter_rapprochement_retours_solde(Request $request)
    {
        $validated = $request->validate([
            'rows' => ['required', 'array', 'max:50000'],
            'rows.*.matricule' => ['nullable', 'max:100'],
            'rows.*.nom' => ['nullable', 'max:255'],
            'rows.*.polrempl' => ['nullable', 'max:100'],
            'rows.*.numfam' => ['nullable', 'max:100'],
            'rows.*.primeBaseAller' => ['required', 'numeric', 'between:-999999999999,999999999999'],
            'rows.*.confortAller' => ['required', 'numeric', 'between:-999999999999,999999999999'],
            'rows.*.montantAller' => ['required', 'numeric', 'between:-999999999999,999999999999'],
            'rows.*.montantRetour' => ['required', 'numeric', 'between:-999999999999,999999999999'],
            'rows.*.ecart' => ['required', 'numeric', 'between:-999999999999,999999999999'],
            'rows.*.statut' => ['required', 'in:Payé,Payé partiellement,Impayé,Matricule manquant'],
            'rows.*.occurrencesRetour' => ['required', 'integer', 'min:0'],
        ]);

        $lignes = array_values($validated['rows']);
        $collateur = class_exists(\Collator::class) ? \Collator::create('fr_FR') : null;
        usort($lignes, static function (array $a, array $b) use ($collateur): int {
            $nomA = trim((string) ($a['nom'] ?? ''));
            $nomB = trim((string) ($b['nom'] ?? ''));

            if ($nomA === '' || $nomB === '') {
                if ($nomA === $nomB) {
                    return strnatcasecmp((string) ($a['matricule'] ?? ''), (string) ($b['matricule'] ?? ''));
                }

                return $nomA === '' ? 1 : -1;
            }

            if ($collateur) {
                $comparaison = $collateur->compare($nomA, $nomB);
            } else {
                $nomA = function_exists('mb_strtolower') ? mb_strtolower($nomA, 'UTF-8') : strtolower($nomA);
                $nomB = function_exists('mb_strtolower') ? mb_strtolower($nomB, 'UTF-8') : strtolower($nomB);
                $comparaison = strnatcasecmp($nomA, $nomB);
            }

            return $comparaison !== 0
                ? $comparaison
                : strnatcasecmp((string) ($a['matricule'] ?? ''), (string) ($b['matricule'] ?? ''));
        });

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rapprochement');

        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'RAPPROCHEMENT DES PRÉLÈVEMENTS');
        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '263D88'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(32);
        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue('A2', 'Généré le ' . now()->format('d/m/Y à H:i') . ' — ' . count($lignes) . ' matricule(s)');
        $sheet->getStyle('A2:K2')->applyFromArray([
            'font' => ['italic' => true, 'color' => ['rgb' => '68758D']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT],
        ]);
        $sheet->mergeCells('A3:K3');
        $sheet->setCellValue(
            'A3',
            'Statuts : ' .
            collect($lignes)->where('statut', 'Payé')->count() . ' payé(s) | ' .
            collect($lignes)->where('statut', 'Payé partiellement')->count() . ' payé(s) partiellement | ' .
            collect($lignes)->where('statut', 'Impayé')->count() . ' impayé(s)'
        );
        $sheet->getStyle('A3:K3')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '263D88']],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'EEF2FF'],
            ],
        ]);

        $headers = [
            'MATRICULE', 'NOM', 'POLREMPL', 'NUMFAM', 'PRIME DE BASE',
            'CONFORT', 'MONTANT ALLER', 'MONTANT REÇU', 'ÉCART (REÇU - ALLER)',
            'STATUT', 'LIGNES RETOUR',
        ];
        $headerRow = 5;
        foreach ($headers as $index => $header) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1) . $headerRow;
            $sheet->setCellValue($cell, $header);
        }

        $lastRow = $headerRow + count($lignes);
        $sheet->getStyle('A5:K5')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '3457D5'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(32);

        foreach ($lignes as $index => $ligne) {
            $row = $headerRow + $index + 1;
            $values = [
                $ligne['matricule'] ?? '',
                $ligne['nom'] ?? '',
                $ligne['polrempl'] ?? '',
                $ligne['numfam'] ?? '',
                ((float) $ligne['primeBaseAller']) / 100,
                ((float) $ligne['confortAller']) / 100,
                ((float) $ligne['montantAller']) / 100,
                ((float) $ligne['montantRetour']) / 100,
                ((float) $ligne['ecart']) / 100,
                $ligne['statut'],
                (int) $ligne['occurrencesRetour'],
            ];
            foreach ($values as $column => $value) {
                $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($column + 1) . $row;
                $sheet->setCellValue($cell, $value);
            }

            if ($index % 2 === 1) {
                $sheet->getStyle('A' . $row . ':K' . $row)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F5F7FC');
            }
            $statusStyle = [
                'Payé' => ['DFF3E4', '176B3A'],
                'Payé partiellement' => ['FFF1CC', '8A5A00'],
                'Impayé' => ['FCE4E4', 'A12626'],
                'Matricule manquant' => ['E9ECEF', '495057'],
            ][$ligne['statut']];
            $sheet->getStyle('J' . $row)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => $statusStyle[1]]],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $statusStyle[0]],
                ],
            ]);
        }

        if ($lastRow > $headerRow) {
            $sheet->getStyle('E6:I' . $lastRow)->getNumberFormat()
                ->setFormatCode('#,##0.00;[Red]-#,##0.00');
            $sheet->getStyle('A5:K' . $lastRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['rgb' => 'DCE2EF'],
                    ],
                ],
                'alignment' => ['vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
            ]);
        }

        foreach (['A' => 16, 'B' => 30, 'C' => 18, 'D' => 14, 'E' => 18, 'F' => 16, 'G' => 18, 'H' => 18, 'I' => 22, 'J' => 24, 'K' => 16] as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }
        $sheet->freezePane('A6');
        $sheet->setAutoFilter('A5:K' . max($headerRow, $lastRow));

        $writer = new Xlsx($spreadsheet);
        $filename = 'rapprochement_prelevements_' . now()->format('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function envoyer_sms_impaye_retours_solde(Request $request)
{
    $validated = $request->validate([
        'matricule' => ['required', 'string', 'max:100'],
        'montant'   => ['required', 'numeric', 'min:0', 'max:999999999999'],
        'periode'   => ['nullable', 'string', 'max:60'],
    ]);

    $periode = trim((string) ($validated['periode'] ?? ''));

    if ($periode === '') {
        return response()->json([
            'message' => 'La période du fichier retour est introuvable. Rechargez les fichiers avant l’envoi.',
        ], 422);
    }

    $matricule = trim($validated['matricule']);

    $adherent = DB::table('adherent')
        ->where('matprel', $matricule)
        ->whereNotNull('tel')
        ->where('tel', '<>', '')
        ->orderBy('numfam')
        ->first(['tel', 'nomassure', 'matprel', 'sexe']);

    if (!$adherent) {
        return response()->json([
            'message' => 'Aucun numéro de téléphone n’est renseigné pour ce matricule dans la base adhérent.',
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | 1. Normalisation du numéro ivoirien
    |--------------------------------------------------------------------------
    */

    $telephoneBrut = trim((string) $adherent->tel);

    // Accepte espaces, parenthèses, points et tirets.
    $telephone = preg_replace('/[\s().-]+/', '', $telephoneBrut);

    // Suppression de l'indicatif international ivoirien.
    if (str_starts_with($telephone, '+225')) {
        $telephone = substr($telephone, 4);
    } elseif (str_starts_with($telephone, '00225')) {
        $telephone = substr($telephone, 5);
    } elseif (
        preg_match('/^225\d{10}$/', $telephone)
    ) {
        $telephone = substr($telephone, 3);
    }

    // Le numéro doit être composé uniquement de chiffres
    // après suppression éventuelle de l'indicatif.
    if (!preg_match('/^\d+$/', $telephone)) {
        return response()->json([
            'message' => 'Le numéro contient des caractères non autorisés.',
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Préfixes historiques officiels : numéros à 8 chiffres
    |--------------------------------------------------------------------------
    */

    $prefixesHistoriques = [
        // MOOV
        '01' => 'Moov',
        '02' => 'Moov',
        '03' => 'Moov',
        '40' => 'Moov',
        '41' => 'Moov',
        '42' => 'Moov',
        '43' => 'Moov',
        '50' => 'Moov',
        '51' => 'Moov',
        '52' => 'Moov',
        '53' => 'Moov',
        '70' => 'Moov',
        '71' => 'Moov',
        '72' => 'Moov',
        '73' => 'Moov',

        // MTN
        '04' => 'MTN',
        '05' => 'MTN',
        '06' => 'MTN',
        '44' => 'MTN',
        '45' => 'MTN',
        '46' => 'MTN',
        '54' => 'MTN',
        '55' => 'MTN',
        '56' => 'MTN',
        '64' => 'MTN',
        '65' => 'MTN',
        '66' => 'MTN',
        '74' => 'MTN',
        '75' => 'MTN',
        '76' => 'MTN',
        '84' => 'MTN',
        '85' => 'MTN',
        '86' => 'MTN',
        '94' => 'MTN',
        '95' => 'MTN',
        '96' => 'MTN',

        // ORANGE
        '07' => 'Orange',
        '08' => 'Orange',
        '09' => 'Orange',
        '47' => 'Orange',
        '48' => 'Orange',
        '49' => 'Orange',
        '57' => 'Orange',
        '58' => 'Orange',
        '59' => 'Orange',
        '67' => 'Orange',
        '68' => 'Orange',
        '69' => 'Orange',
        '77' => 'Orange',
        '78' => 'Orange',
        '79' => 'Orange',
        '87' => 'Orange',
        '88' => 'Orange',
        '89' => 'Orange',
        '97' => 'Orange',
        '98' => 'Orange',
    ];

    $operateurOrigine = null;

    if (strlen($telephone) === 8) {
        $ancienPrefixe = substr($telephone, 0, 2);

        if (!isset($prefixesHistoriques[$ancienPrefixe])) {
            return response()->json([
                'message' => 'Ancien préfixe ivoirien non reconnu. Vérifiez le numéro enregistré.',
            ], 422);
        }

        $operateurOrigine = $prefixesHistoriques[$ancienPrefixe];

        // Conversion vers le format national à 10 chiffres.
        $nouveauxPrefixes = [
            'Moov'   => '01',
            'MTN'    => '05',
            'Orange' => '07',
        ];

        $telephone = $nouveauxPrefixes[$operateurOrigine] . $telephone;
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Identification des numéros déjà à 10 chiffres
    |--------------------------------------------------------------------------
    */

    if (strlen($telephone) === 10) {
        $prefixeActuel = substr($telephone, 0, 2);

        $operateursActuels = [
            '01' => 'Moov',
            '05' => 'MTN',
            '07' => 'Orange',
        ];

        if (!isset($operateursActuels[$prefixeActuel])) {
            return response()->json([
                'message' => 'Préfixe mobile ivoirien non reconnu. Vérifiez le numéro.',
            ], 422);
        }

        $operateurOrigine = $operateursActuels[$prefixeActuel];
    } else {
        return response()->json([
            'message' => 'Le numéro doit contenir 8 ou 10 chiffres, avec éventuellement l’indicatif +225.',
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | 4. Préparation du SMS
    |--------------------------------------------------------------------------
    */

    $nomAssure = trim((string) $adherent->nomassure);

    $civilite = (int) $adherent->sexe === 1
        ? 'Monsieur'
        : ((int) $adherent->sexe === 2 ? 'Madame' : '');

    $salutation = 'Bonjour'
        . ($civilite !== '' ? ' ' . $civilite : '')
        . ($nomAssure !== '' ? ' ' . $nomAssure : '');

    if ($salutation === 'Bonjour') {
        $salutation = 'Bonjour Madame, Monsieur';
    }

    $message = $salutation
        . ', votre prélèvement du mois de ' . $periode
        . ' est revenu impayé. Prière joindre le 0757359519'
        . ' pour plus d’informations. Merci';

    /*
    |--------------------------------------------------------------------------
    | 5. Envoi du SMS
    |--------------------------------------------------------------------------
    */

    // envoyer_sms_actif($telephone, $message); // Envoi SMS temporairement désactivé.
    return response()->json([
        'message' => 'L’envoi des SMS est temporairement désactivé.',
    ], 503);
}

    private function lireFichierComparaisonSolde(UploadedFile $file): array
    {
        $path = $file->getRealPath();
        $extension = strtolower($file->getClientOriginalExtension());
        $reader = in_array($extension, ['csv', 'txt'], true)
            ? new Csv()
            : IOFactory::createReaderForFile($path);

        if ($reader instanceof Csv) {
            $reader->setDelimiter($this->detecterSeparateurCsv($path));
            $reader->setInputEncoding($this->detecterEncodageCsv($path));
        }

        $reader->setReadDataOnly(true);
        $sheet = $reader->load($path)->getActiveSheet();
        $data = $sheet->toArray(null, true, true, false);
        $headerIndex = null;
        $keyIndex = null;

        foreach ($data as $rowIndex => $row) {
            foreach (array_values($row) as $columnIndex => $value) {
                $header = strtoupper(trim((string) $value));
                $header = preg_replace('/[^A-Z0-9]/', '', $header);
                if ($header === 'MATRICULE' || $header === 'MATRICU' || $header === 'MATRICUL') {
                    $headerIndex = $rowIndex;
                    $keyIndex = $columnIndex;
                    break 2;
                }
            }
        }

        if ($headerIndex === null) {
            throw new \RuntimeException('La colonne du matricule est introuvable dans le fichier.');
        }

        $headers = array_values($data[$headerIndex]);
        $columns = [];
        $columnKeys = [];
        $headerCounts = [];
        foreach ($headers as $index => $header) {
            $label = trim((string) $header);
            if ($label === '') {
                $label = 'Colonne ' . ($index + 1);
            }
            $headerCounts[$label] = ($headerCounts[$label] ?? 0) + 1;
            $columns[] = $headerCounts[$label] > 1
                ? $label . ' (' . $headerCounts[$label] . ')'
                : $label;
            $columnKeys[] = $this->normaliserEnteteComparaisonSolde($label);
        }

        $rows = [];
        $rowNumbers = [];
        foreach (array_slice($data, $headerIndex + 1, null, true) as $rowIndex => $row) {
            $row = array_slice(array_pad(array_values($row), count($columns), null), 0, count($columns));
            if (count(array_filter($row, static function ($value) {
                return $value !== null && trim((string) $value) !== '';
            })) === 0) {
                continue;
            }
            $matricule = trim((string) ($row[$keyIndex] ?? ''));
            if ($matricule !== '' && preg_match('/^[\-\s]+$/', $matricule)) {
                continue;
            }
            $rows[] = $row;
            $rowNumbers[] = $rowIndex + 1;
        }

        return [
            'name' => $file->getClientOriginalName(),
            'columns' => $columns,
            'column_keys' => $columnKeys,
            'rows' => $rows,
            'row_numbers' => $rowNumbers,
            'key_index' => $keyIndex,
        ];
    }

    private function extrairePeriodeNomFichierComparaisonSolde(string $nomFichierRetour, string $nomFichierAller): string
    {
        $nomsMois = [
            1 => 'JANVIER', 2 => 'FÉVRIER', 3 => 'MARS', 4 => 'AVRIL',
            5 => 'MAI', 6 => 'JUIN', 7 => 'JUILLET', 8 => 'AOÛT',
            9 => 'SEPTEMBRE', 10 => 'OCTOBRE', 11 => 'NOVEMBRE', 12 => 'DÉCEMBRE',
        ];

        foreach ([$nomFichierRetour, $nomFichierAller] as $nomFichier) {
            $nomNormalise = $this->normaliserEnteteComparaisonSolde($nomFichier);

            if (preg_match('/(20[0-9]{2})(0[1-9]|1[0-2]|[1-9])(?![0-9])/', $nomNormalise, $match)) {
                return $nomsMois[(int) $match[2]] . ' ' . $match[1];
            }

            $aliasMois = [
                'JANVIER' => ['JANVIER', 'JAN'],
                'FÉVRIER' => ['FEVRIER', 'FEV'],
                'MARS' => ['MARS', 'MAR'],
                'AVRIL' => ['AVRIL', 'AVR'],
                'MAI' => ['MAI'],
                'JUIN' => ['JUIN', 'JUN'],
                'JUILLET' => ['JUILLET', 'JUIL'],
                'AOÛT' => ['AOUT', 'AOU'],
                'SEPTEMBRE' => ['SEPTEMBRE', 'SEPT', 'SEP'],
                'OCTOBRE' => ['OCTOBRE', 'OCT'],
                'NOVEMBRE' => ['NOVEMBRE', 'NOV'],
                'DÉCEMBRE' => ['DECEMBRE', 'DEC'],
            ];
            foreach ($aliasMois as $nomComplet => $alias) {
                foreach ($alias as $nomMois) {
                    if (preg_match('/' . $nomMois . '(20[0-9]{2})/', $nomNormalise, $match)) {
                        return $nomComplet . ' ' . $match[1];
                    }
                }
            }
        }

        return '';
    }

    private function extrairePeriodeDebutComparaisonSolde(array $fichier): string
    {
        $indexDebut = array_search('DEBUT', $fichier['column_keys'], true);
        if ($indexDebut === false) {
            return '';
        }

        foreach ($fichier['rows'] as $row) {
            $valeur = $row[$indexDebut] ?? null;
            if ($valeur === null || trim((string) $valeur) === '') {
                continue;
            }

            try {
                if (is_numeric($valeur) && (float) $valeur > 0) {
                    $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float) $valeur);
                } else {
                    $dateTexte = trim((string) $valeur);
                    $date = null;
                    foreach (['!d/m/Y', '!d-m-Y', '!Y-m-d', '!Y/m/d', '!d.m.Y'] as $format) {
                        $candidate = \DateTimeImmutable::createFromFormat($format, $dateTexte);
                        $erreurs = \DateTimeImmutable::getLastErrors();
                        if ($candidate && (!$erreurs || ($erreurs['warning_count'] === 0 && $erreurs['error_count'] === 0))) {
                            $date = $candidate;
                            break;
                        }
                    }

                    if (!$date) {
                        continue;
                    }
                }
            } catch (\Throwable $exception) {
                continue;
            }

            $nomsMois = [
                1 => 'JANVIER', 2 => 'FÉVRIER', 3 => 'MARS', 4 => 'AVRIL',
                5 => 'MAI', 6 => 'JUIN', 7 => 'JUILLET', 8 => 'AOÛT',
                9 => 'SEPTEMBRE', 10 => 'OCTOBRE', 11 => 'NOVEMBRE', 12 => 'DÉCEMBRE',
            ];

            return $nomsMois[(int) $date->format('n')] . ' ' . $date->format('Y');
        }

        return '';
    }

    private function normaliserEnteteComparaisonSolde(string $header): string
    {
        $header = strtr(mb_strtoupper(trim($header), 'UTF-8'), [
            'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A',
            'Æ' => 'AE', 'Ç' => 'C',
            'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E',
            'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I',
            'Ñ' => 'N',
            'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O',
            'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U',
            'Ý' => 'Y', 'Ÿ' => 'Y', 'Œ' => 'OE',
        ]);

        return preg_replace('/[^A-Z0-9]/', '', $header);
    }

    private function normaliserMatriculeComparaisonSolde($matricule): string
    {
        return mb_strtoupper(preg_replace('/[\s\x{200B}-\x{200D}\x{FEFF}]/u', '', (string) $matricule), 'UTF-8');
    }

    private function detecterEncodageCsv(string $path): string
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new \RuntimeException('Le fichier CSV ne peut pas être lu.');
        }

        $sample = (string) fread($handle, 65536);
        fclose($handle);

        return mb_check_encoding($sample, 'UTF-8') ? 'UTF-8' : 'CP1252';
    }

    private function detecterSeparateurCsv(string $path): string
    {
        $line = '';
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new \RuntimeException('Le fichier CSV ne peut pas être lu.');
        }
        $line = (string) fgets($handle);
        fclose($handle);

        $separators = [';', ',', "\t", '|'];
        $separator = ',';
        $maxFields = 1;
        foreach ($separators as $candidate) {
            $fields = str_getcsv($line, $candidate, '"', '\\');
            if (count($fields) > $maxFields) {
                $separator = $candidate;
                $maxFields = count($fields);
            }
        }

        return $separator;
    }


    public function imprime_situation_prelevement(Request $req, $type_etat)
    {
        $all_model = new All_model();
        $validated = $req->validate([
            'matricule' => ['required', 'string'],
            'date_debut' => ['required', 'date_format:Y-m-d'],
            'date_fin' => ['required', 'date_format:Y-m-d', 'after_or_equal:date_debut'],
        ]);

        $matricule = $validated['matricule'];
        $date_debut = $page_data['date_debut'] = $validated['date_debut'];
        $date_fin = $page_data['date_fin'] = $validated['date_fin'];
        $infos_prelevements = $all_model->requete_situation_prelevement_adherent($matricule, $date_debut, $date_fin);
        $donnees_payes = [];
        $donnees_impayes = [];

        foreach ($infos_prelevements as $prelevement) {
            if ($prelevement->codetraite !== '00') {
                $donnees_impayes[] = $prelevement;
            } else {
                $donnees_payes[] = $prelevement;
            }
        }

        $page_data['prelevement_matricule'] = $matricule;
        $page_data['prelevement_numfam'] = $all_model->get_field_by_id('adherent', 'numfam', 'matricule', $matricule);
        $page_data['prelevement_nomassure'] = $all_model->get_field_by_id('adherent', 'nomassure', 'matricule', $matricule);
        $page_data['donnees_payes'] = $donnees_payes;
        $page_data['donnees_impayes'] = $donnees_impayes;
        $page_data['infos_prelevements'] = $infos_prelevements;

        if($type_etat == 'imprimer_payes')
        {
            $titre = $page_data['titre'] = "LISTE DES PRIMES PAYEES";
            $page_data['donnees'] = $donnees_payes;
            $pdf = PDF::loadView('ajax/_siege/service_comptabilite/situation_prelevement/impression/etat_payes_impayes', $page_data)->setPaper('a4', 'landscape');
            return $pdf->stream($titre.'.pdf');
        }

        if($type_etat == 'imprimer_impayes')
        {
            $titre = $page_data['titre'] = "LISTE DES IMPAYES";
            $page_data['donnees'] = $donnees_impayes;
            $pdf = PDF::loadView('ajax/_siege/service_comptabilite/situation_prelevement/impression/etat_payes_impayes', $page_data)->setPaper('a4', 'landscape');
            return $pdf->stream($titre.'.pdf');
        }

        if($type_etat == 'imprimer_tout_etat')
        {
            $titre = $page_data['titre'] = "LISTE DES PRIMES PAYEES ET IMPAYEES";
            $page_data['donnees'] = $infos_prelevements;
            # GENERATION DU PDF
            $pdf = PDF::loadView('ajax/_siege/service_comptabilite/situation_prelevement/impression/etat_toutes_donnees', $page_data)->setPaper('a4', 'landscape');
            return $pdf->stream($titre.'.pdf');
        }
    }

    // public function affiche_informations_beneficiaire(Request $req)
    // {
    //     $all_model = new All_model();
    //     $matricule = $req->input('matricule') ?? "";
    //     $page_data['confort'] = $req->input('confort') ?? "";
    //     $page_data['matricule_confort_adherent'] = $req->input('matricule_confort_adherent') ?? "";

    //     $suite_req = " AND adherent.matricule = '$matricule' ORDER BY codefiliation ASC ";
    //     $resultat = $page_data['resultat'] = $all_model->recherche_assure($suite_req);
    //     $page_data['commerciaux'] = $all_model->get_table('commerciaux');
    //     $page_data['banques'] = $all_model->get_table('banque');
    //     $page_data['filiations'] = $all_model->get_table('filiation');
    //     $page_data['pathologie'] = $all_model->get_table('pathologie');
    //     $page_data['pharmaprod'] = $all_model->get_table('pharmaprod');
    //     $page_data['produits'] = $all_model->get_table_where('produit', 'numcli', $resultat[0]->numcli);
    //     $page_data['medicaments_interdits'] = $all_model->medicaments_interdits_au_beneficiaire($matricule);
    //     $page_data['medicaments_declares'] = $all_model->medicaments_declares($matricule);

    //     # CHARGEMENT DE LA VUE
    //     return view('ajax/_siege/service_production/gestion_familles/form_affiche_beneficiaire', $page_data);
    // }
    public function affiche_informations_beneficiaire(Request $req)
    {
        $all_model = new All_model();
        $matricule = $req->input('matricule') ?? "";
        $page_data['confort'] = $req->input('confort') ?? "";
        $page_data['matricule_confort_adherent'] = $req->input('matricule_confort_adherent') ?? "";

        $suite_req = " AND adherent.matricule = '$matricule' ORDER BY codefiliation ASC ";
        $resultat = $page_data['resultat'] = $all_model->recherche_assure($suite_req);
        $page_data['commerciaux'] = $all_model->get_table('commerciaux');
        $page_data['banques'] = $all_model->get_table('banque');
        $page_data['filiations'] = $all_model->get_table('filiation');
        $page_data['pathologie'] = $all_model->get_table('pathologie');
        $page_data['pharmaprod'] = $all_model->get_table('pharmaprod');
        $page_data['produits'] = $all_model->get_table_where('produit', 'numcli', $resultat[0]->numcli);
        $page_data['medicaments_interdits'] = $all_model->medicaments_interdits_au_beneficiaire($matricule);
        $page_data['medicaments_declares'] = $all_model->medicaments_declares($matricule);
        $mode_gestion_electronique = $req->input('mode_gestion_electronique') == '1';

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/gestion_familles/' . ($mode_gestion_electronique ? 'form_affiche_beneficiaire_gestion_electronique' : 'form_affiche_beneficiaire'), $page_data);
    }

    public function fin_de_saisie_des_bons_du_sinistre(Request $req)
    {
        $all_model = new All_model();
        $numrecep = $req->input('numrecep') ?? "";
        $page_data['action'] = $action = $req->input('action') ?? "";
        $page_data['param'] = $param = $req->input('param') ?? "";
        $page_data['montant_sinistre'] = $montant_sinistre = $req->input('montant_sinistre') ?? "";

        # DONNEES DE DECOMPT
        $page_data['result'] = $result = $all_model->details_factures_sinistre($numrecep);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_sinistre/saisir_bon/tableau_affiche_bons_saisies_pour_fin_saisie', $page_data);
    }

    public function valider_terminer_saisie(Request $req)
    {
        $all_model = new All_model();
        $numrecep = $req->input('numrecep') ?? "";

        # MAJ DE RECEPSIN
        $all_model->saisie_sinistre_termine($numrecep);
    }

    public function detachement_facture(Request $req)
    {
        $all_model = new All_model();
        $numrecep = $req->input('numrecep') ?? "";

        # GENERAION DU NOUVEAU NUMERO DE REGLEMENT
        $numregle = generer_code('reglement', 'numregle', 'CO');

        $donnees_reglement = [
                                'numregle' => $numregle,
                                'datecrea' => dateheure(3)
                            ];
		$all_model->add_ligne('reglement', $donnees_reglement);

		$donnees_recepsin = ['numregle' => $numregle];
		$all_model->update_ligne('recepsin', $donnees_recepsin, 'numrecep', $numrecep);
    }

         public function marquer_beneficiaire_a_editer(Request $req)
    {
        $all_model = new All_model();
        $matricule = $req->input('matricule');

        if (empty($matricule)) {
            return response()->json([
                'success' => false,
                'message' => 'Matricule introuvable.',
            ]);
        }

        $result = $all_model->update_ligne('adherent', [
            'aediter' => 1,
            'dateheure_aediter' => now(),
        ], 'matricule', $matricule);

        $pushResult = ['attempted' => 0, 'sent' => 0, 'failed' => 0];
        if ($result) {
            try {
                $beneficiaire = DB::table('adherent')
                    ->where('matricule', $matricule)
                    ->first(['numfam', 'nomassure']);

                $pushResult = app(\App\Services\WebPushService::class)->sendToLogin(
                    (string) config('services.webpush.recipient_login', 'ML'),
                    [
                        'title' => 'Carte à éditer',
                        'body' => sprintf(
                            'Famille %s : %s (%s) est à éditer.',
                            $beneficiaire->numfam ?? '',
                            $beneficiaire->nomassure ?? 'Bénéficiaire',
                            $matricule
                        ),
                        'url' => config('app.url'),
                        'tag' => 'carte-a-editer-' . $matricule,
                    ]
                );
            } catch (\Throwable $exception) {
                Log::warning('Échec de la notification push carte à éditer.', [
                    'matricule' => $matricule,
                    'recipient' => config('services.webpush.recipient_login', 'ML'),
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        $message = $result
            ? 'Le bénéficiaire a bien été marqué comme carte à éditer.'
            : 'Impossible de marquer ce bénéficiaire. Il est déjà dans la liste des cartes à éditer.';
        if ($result && $pushResult['sent'] > 0) {
            $message .= ' Notification envoyée à ' . config('services.webpush.recipient_login', 'ML') . '.';
        } elseif ($result && $pushResult['attempted'] === 0) {
            $message .= ' Le compte destinataire ne dispose pas encore d’un abonnement push actif.';
        } elseif ($result) {
            $message .= ' La notification push n’a pas pu être délivrée.';
        }

        return response()->json([
            'success' => $result,
            'message' => $message,
            'push' => $pushResult,
        ]);
    }

    public function marquer_famille_a_editer(Request $req)
    {
        $all_model = new All_model();
        $numfam = $req->input('numfam');

        if (empty($numfam)) {
            return response()->json([
                'success' => false,
                'message' => 'Numéro de famille introuvable.',
            ]);
        }

        $result = $all_model->update_ligne('adherent', ['aediter' => 1], 'numfam', $numfam);

        return response()->json([
            'success' => $result,
            'message' => $result ? 'La famille a bien été marquée comme carte à éditer.' : 'Impossible de marquer cette famille.',
        ]);
    }



    public function decocher_cartes_famille(Request $req)
    {
        $all_model = new All_model();
        $matricules = $req->input('matricules', []);

        if (!is_array($matricules) || empty($matricules)) {
            return response()->json([
                'success' => false,
                'message' => 'Veuillez sélectionner au moins un membre.',
            ]);
        }

        $count = 0;
        foreach ($matricules as $matricule) {
            $matricule = trim((string) $matricule);
            if ($matricule === '') {
                continue;
            }

            $result = $all_model->update_ligne('adherent', [
                'carte' => 0,
                'dateditioncarte' => NULL,
            ], 'matricule', $matricule);

            if ($result) {
                $count++;
            }
        }

        return response()->json([
            'success' => $count > 0,
            'updated' => $count,
            'message' => $count > 0
                ? $count . ' carte(s) décochée(s) avec succès.'
                : 'Aucune carte n\'a pu être décochée.',
        ]);
    }

    public function modifie_beneficiaire(Request $req)
    {
        $all_model = new All_model();
        $nom = $req->input('nom');
        $prenoms = $req->input('prenoms');
        $datenais = $req->input('datenais') ?? NULL;
        $lieunaiss = $req->input('lieunaiss');
        $profession = $req->input('profession');
        $sexe = $req->input('sexe') ?? 1;
        $filiation = $req->input('filiation') ?? 1;
        $date_certificat_frequentataion = $req->input('date_certificat_frequentataion');
        $date_certificat_tutelle = $req->input('date_certificat_tutelle');
        $date_suspension = $req->input('date_suspension');
        $date_retrait = $req->input('date_retrait');
        $motif_suspension = $req->input('motif_suspension') ?? NULL;
        $motif_retrait = $req->input('motif_retrait') ?? NULL;
        $matricule_cnam = $req->input('matricule_cnam');
        $matricule_confort = $req->input('matricule_confort') ?? NULL;
        $plafond_mensuel_individuel = $req->input('plafond_mensuel_individuel') ?? 0;
        $plafond_annuel_individuel = $req->input('plafond_annuel_individuel') ?? 0;
        $plafond_annuel_famille = $req->input('plafond_annuel_famille') ?? 0;
        $plafond_mensuel_famille_beneficiaire = $req->input('plafond_mensuel_famille_beneficiaire') ?? 0;
        $type_tarification = $req->input('type_tarification');
        $taux_majoration = $req->input('taux_majoration') ?? 0;
        $accord_majoration = $req->input('accord_majoration');
        $date_declaration = $req->input('date_declaration');
        $date_annulation = $req->input('date_annulation');
        $motif_majoration_beneficiaire = $req->input('motif_majoration_beneficiaire');
        $pathologie_chronique = $req->input('pathologie_chronique') ?? [];
        $medicaments_delacres = $req->input('medicaments_delacres') ?? [];
        $medicaments_interdits = $req->input('medicaments_interdits') ?? [];
        $motif_interdiction = $req->input('motif_interdiction');
        $numfam = $req->input('numfam');
        $matricule = $req->input('matricule');
        $produit_souscrit_beneficiaire = $req->input('produit_souscrit_beneficiaire');
        $date_incorpor_modif_benef = $req->input('date_incorpor_modif_benef');
        $carte = $req->input('carte');
        $date_edition_carte = $req->input('date_edition_carte');
        $date_remise_carte = $req->input('date_remise_carte');
        $date_decoche_carte = $req->input('date_decoche_carte');

        $confort = $req->input('confort');


        if ($carte == 0 && empty($date_decoche_carte)) {
            $date_decoche_carte = date('Y-m-d');
        }

        $datedecochecarte = $date_decoche_carte;

        if(!empty($pathologie_chronique)){$patho_chronique = 1;}else{$patho_chronique = 0;}

        if(!$date_edition_carte)
        {
            $carte = 0;
            $dateditioncarte = NULL;
            $dateremisecarte = NULL;
        }else
        {
            if($carte == 0)
            {
                $dateditioncarte = NULL;
                $dateremisecarte = NULL;
            }else
            {
                $dateditioncarte = $date_edition_carte;
                $dateremisecarte = $date_remise_carte;
            }
        }

        # SUPPRESSION DES ANCIENNES INFOS
        $all_model->delete_ligne('patho_declare', 'matricule', $matricule);

        # SUPPRESSION DES ANCIENNES INFOS
        $all_model->delete_ligne('medic_pathologie_declares', 'matricule', $matricule);

        # SUPPRESSION DES ANCIENNES INFOS
        $all_model->delete_ligne('medicaments_interdits', 'matricule', $matricule);

        if($confort == 1){$confort = 1; $matricule_confort_final = $matricule_confort;}else{$confort = 0; $matricule_confort_final = NULL;}
        if($matricule_cnam){$enrolement_cnam = 1;}else{$enrolement_cnam = 0;}
        if($date_certificat_frequentataion){$certificat_frequentataion = 1;}else{$certificat_frequentataion = 0;}
        if($date_certificat_tutelle){$certificat_tutelle = 1;}else{$certificat_tutelle = 0;}
        if($date_suspension){$suspendu = 1;}else{$suspendu = 0;}
        if($date_retrait){$retrait = 1;}else{$retrait = 0;}

        # UPDATE DANS LA TABLE ADHERENT
        $donnees = [
                    'nom' => $nom,
                    'prenoms' => $prenoms,
                    'nomassure' => $nom.' '.$prenoms,
                    'datenais' => $datenais,
                    'profession' => $profession,
                    'sexe' => $sexe,
                    'codefiliation' => $filiation,
                    'dateincorp' => $date_incorpor_modif_benef,
                    'certificat' => $certificat_frequentataion,
                    'depotcertif' => $date_certificat_frequentataion,
                    'tutelle' => $certificat_tutelle,
                    'suspendu' => $suspendu,
                    'lieunaiss' => $lieunaiss,
                    'datesuspend' => $date_suspension,
                    'motif_suspension' => $motif_suspension,
                    'retire' => $retrait,
                    'datret' => $date_retrait,
                    'carte' => $carte,
                    'dateditioncarte' => $dateditioncarte,
                    'dateremisecarte' => $dateremisecarte,
                    'datedecochecarte' => $datedecochecarte,

                    'codprod' => $produit_souscrit_beneficiaire,
                    'motif_retrait' => $motif_retrait,
                    'enrolement_cnam' => $enrolement_cnam,
                    'matricule_cnam' => $matricule_cnam,
                    'confort' => $confort,
                    'matricule_confort' => $matricule_confort,
                    'patho_chronique' => $patho_chronique,
                    'taux_majoration' => $taux_majoration,
                    'type_tarif' => $type_tarification,
                    'accord_patho' => $accord_majoration,
                    'date_debut_patho' => $date_declaration,
                    'date_fin_patho' => $date_annulation,
                    'motifmajor' => $motif_majoration_beneficiaire,
                    'plafpharmacie' => $plafond_mensuel_individuel,
                    'plafannuelpharm' => $plafond_annuel_individuel,
                    'plafond_mensuel_fam' => $plafond_mensuel_famille_beneficiaire,
                    'plafond_annuel_fam' => $plafond_annuel_famille
                    ];
        $all_model->update_ligne('adherent', $donnees, 'matricule', $matricule);

        # UPDATE DANS LA TABLE ADHERENT POUR LE PLAFOND FAMILLE
        $donnees_famille = ['plafond_mensuel_fam' => $plafond_mensuel_famille_beneficiaire, 'plafond_annuel_fam' => $plafond_annuel_famille];
        $all_model->update_ligne('adherent', $donnees_famille, 'numfam', $numfam);

        # AJOUT DES PATHOLOGIES
        foreach($pathologie_chronique as $value)
        {
            $donnees_pathologie = array('matricule' => $matricule, 'codpat' => $value);
            $all_model->add_ligne('patho_declare', $donnees_pathologie);
        }

        # AJOUT DES MEDICAMENTS DECLARES
        foreach($medicaments_delacres as $value)
        {
            $donnees_medicaments = array('medicament' => $value, 'matricule' => $matricule, 'date_declare' => dateheure(3));
            $all_model->add_ligne('medic_pathologie_declares', $donnees_medicaments);
        }

        # AJOUT DES MEDICAMENTS INTERDITS
        foreach($medicaments_interdits as $value)
        {
            $donnees_interdits = array('pr_code' => $value, 'matricule' => $matricule, 'date_interdiction' => dateheure(3), 'motif_interdiction' => $motif_interdiction);
            $all_model->add_ligne('medicaments_interdits', $donnees_interdits);
        }
    }

    public function modifie_adherent_principal(Request $req)
    {
        $all_model = new All_model();
        $status_adherent = $req->input('status_adherent');
        $adherent_deja_assure = $req->input('adherent_deja_assure');
        $apporteur = $req->input('apporteur');
        $residence = $req->input('residence');
        $idville = $req->input('idville') ?: NULL;
        $tel = $req->input('tel');
        $email = $req->input('email');
        $sexe = $req->input('sexe');
        $datenais = $req->input('datenais');
        $lieunaiss = $req->input('lieunaiss');
        $produit_souscrit = $req->input('produit_souscrit');
        $matricule_solde = $req->input('matricule_solde');
        $code_guichet = $req->input('code_guichet');
        $num_compte = $req->input('num_compte');
        $cle_rib = $req->input('cle_rib');
        $banque = $req->input('banque');
        $montant_pathologie = $req->input('montant_pathologie');
        $montant_autre = $req->input('montant_autre');
        $taux_majoration = $req->input('taux_majoration');
        $accord_majoration = $req->input('accord_majoration');
        $date_declaration = $req->input('date_declaration');
        $date_annulation = $req->input('date_annulation');
        $motif_majoration = $req->input('motif_majoration');
        $mode_prelevement = $req->input('mode_prelevement');
        $type_tarification = $req->input('type_tarification');
        $prime_acpci = $req->input('prime_acpci');
        $plafond_mensuel_individuel = $req->input('plafond_mensuel_individuel');
        $plafond_mensuel_famille = $req->input('plafond_mensuel_famille');
        $plafond_annuel_individuel = $req->input('plafond_annuel_individuel');
        $plafond_annuel_famille = $req->input('plafond_annuel_famille');
        $prime_individuel_accident = $req->input('prime_individuel_accident');
        $date_individuel_accident = $req->input('date_individuel_accident');
        $matricule_cnam = $req->input('matricule_cnam');
        $numfam = $req->input('numfam');
        $matricule = $req->input('matricule');
        $prime_a_prelever = $req->input('prime_a_prelever');
        $prime_de_base = $req->input('prime_de_base');
        $coche_decoche_confort = $req->input('coche_decoche_confort');
        $matricule_confort_retrait = $req->input('matricule_confort_retrait');
        $preleve = $req->input('preleve');
        $prebanc = $req->input('prebanc');
        $decoup_prod = explode('|', $produit_souscrit);
        $pathologie_chronique = $req->input('pathologie_chronique') ?? [];

        # SUPPRESSION DES ANCIENNES INFOS
        $all_model->delete_ligne('patho_declare', 'matricule', $matricule);
        if(!empty($pathologie_chronique))
        {
            $patho_chronique = 1;
        }else{$patho_chronique = 0;}

        # UPDATE DANS LA TABLE ADHERENT
        $donnees = [
                    'status' => $status_adherent,
                    'codcom' => $apporteur,
                    'residence' => $residence,
                    'idville' => $idville,
                    'tel' => $tel,
                    'email' => $email,
                    'sexe' => $sexe,
                    'datenais' => $datenais,
                    'lieunaiss' => $lieunaiss,
                    'codprod' => $decoup_prod[0],
                    'codguich' => $code_guichet,
                    'numcptbanq' => $num_compte,
                    'clerib' => $cle_rib,
                    'codbanq' => $banque,
                    'montmaj' => $montant_pathologie,
                    'montmajautre' => $montant_autre,
                    'taux_majoration' => $taux_majoration,
                    'accord_patho' => $accord_majoration,
                    'patho_chronique' => $patho_chronique,
                    'date_debut_patho' => $date_declaration,
                    'date_fin_patho' => $date_annulation,
                    'motifmajor' => $motif_majoration,
                    'mode_paiement' => $mode_prelevement,
                    'type_tarif' => $type_tarification,
                    'majoration_acpci' => $prime_acpci,
                    'plafpharmacie' => $plafond_mensuel_individuel,
                    'plafond_mensuel_fam' => $plafond_mensuel_famille,
                    'plafannuelpharm' => $plafond_annuel_individuel,
                    'plafond_annuel_fam' => $plafond_annuel_famille,
                    'primeindivaccid' => $prime_individuel_accident,
                    'dateincorpindivaccid' => $date_individuel_accident,
                    'matricule_cnam' => $matricule_cnam,
                    'primbase' => $prime_de_base,
                    'primeprelve' => $prime_a_prelever,
                    'replik' => $adherent_deja_assure
                    ];
        $all_model->update_ligne('adherent', $donnees, 'matricule', $matricule);

        # MAJ PRIME
        $donnees_prime = ['preleve' => $preleve, 'primeprelve' => $prime_a_prelever, 'prebanc' => $prebanc];
        $all_model->update_ligne('adherent', $donnees_prime, 'numfam', $numfam);

        # RETRAIT DES CARTES CONFORT
        if($coche_decoche_confort == 0)
        {

            # UPDATE DANS LA TABLE ADHERENT POUR LE PLAFOND FAMILLE
            $donnees_famille = [
                                    'codprod' => $decoup_prod[0],
                                    'plafond_mensuel_fam' => $plafond_mensuel_famille,
                                    'plafond_annuel_fam' => $plafond_annuel_famille,
                                    'confort' => $coche_decoche_confort,
                                    'matricule_confort' => NULL
                                ];
            $all_model->update_ligne('adherent', $donnees_famille, 'numfam', $numfam);

            # RETRAIT DES CARTES CONFORT
            $num_famille_confort = $all_model->get_field_by_id('adherent', 'numfam', 'matricule', $matricule_confort_retrait) ?? "";
            if($num_famille_confort != "")
            {
                $donnees_maj = [
                    'retire' => 1,
                    'cartedesactive' => 1,
                    'datecartedesactive' => dateheure(3),
                    'suspendu' => 1,
                    'datesuspend' => dateheure(3),
                    'datret' => dateheure(3),
                    'motif_suspension' => 'RESILIATION DU PRODUIT CONFORT',
                    'motif_retrait' => 'RESILIATION DU PRODUIT CONFORT'
                    ];
                $all_model->update_ligne('adherent', $donnees_maj, 'numfam', $num_famille_confort);
            }
        }

        # AJOUT DES PATHOLOGIES
        // supprime('patho_declare', 'matricule', $matricule);
        foreach($pathologie_chronique as $value)
        {
            $donnees_pathologie = array('matricule' => $matricule, 'codpat' => $value);
            $all_model->add_ligne('patho_declare', $donnees_pathologie);
        }
    }

    public function nouveau_beneficiaire(Request $req)
    {
        $all_model = new All_model();
        $matricule = $req->input('matricule') ?? "";
        $page_data['num_membre'] = $req->input('num_membre') ?? "";

        $suite_req = " AND adherent.matricule = '$matricule' ORDER BY codefiliation ASC ";
        $page_data['resultat'] = $all_model->recherche_assure($suite_req);
        $page_data['commerciaux'] = $all_model->get_table('commerciaux');
        $page_data['banques'] = $all_model->get_table('banque');
        $page_data['filiations'] = $all_model->get_table('filiation');
        $page_data['pathologie'] = $all_model->get_table('pathologie');
        $page_data['pharmaprod'] = $all_model->get_table('pharmaprod');
        $page_data['medicaments_interdits'] = $all_model->medicaments_interdits_au_beneficiaire($matricule);
        $page_data['medicaments_declares'] = $all_model->medicaments_declares($matricule);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/gestion_familles/form_nouveau_beneficiaire', $page_data);
    }

    // public function enregistrer_beneficiaire(Request $req)
    // {
    //     $all_model = new All_model();
    //     $nom = $req->input('nom');
    //     $prenoms = $req->input('prenoms');
    //     $datenais = $req->input('datenais') ?? NULL;
    //     $lieunaiss = $req->input('lieunaiss');
    //     $profession = $req->input('profession');
    //     $sexe = $req->input('sexe') ?? 1;
    //     $filiation = $req->input('filiation') ?? 1;
    //     $date_incorporation = $req->input('date_incorporation') ?? NULL;
    //     $date_certificat_frequentataion = $req->input('date_certificat_frequentataion');
    //     $date_certificat_tutelle = $req->input('date_certificat_tutelle');
    //     $date_suspension = $req->input('date_suspension');
    //     $date_retrait = $req->input('date_retrait');
    //     $motif_suspension = $req->input('motif_suspension') ?? NULL;
    //     $motif_retrait = $req->input('motif_retrait') ?? NULL;
    //     $matricule_cnam = $req->input('matricule_cnam');
    //     $matricule_confort = $req->input('matricule_confort') ?? NULL;
    //     $plafond_mensuel_individuel = $req->input('plafond_mensuel_individuel') ?? 0;
    //     $plafond_annuel_individuel = $req->input('plafond_annuel_individuel') ?? 0;
    //     $plafond_annuel_famille = $req->input('plafond_annuel_famille') ?? 0;
    //     $plafond_mensuel_famille_beneficiaire = $req->input('plafond_mensuel_famille_beneficiaire') ?? 0;
    //     $type_tarification = $req->input('type_tarification');
    //     $taux_majoration = $req->input('taux_majoration') ?? 0;
    //     $accord_majoration = $req->input('accord_majoration');
    //     $date_declaration = $req->input('date_declaration');
    //     $date_annulation = $req->input('date_annulation');
    //     $motif_majoration_beneficiaire = $req->input('motif_majoration_beneficiaire');
    //     $pathologie_chronique = $req->input('pathologie_chronique') ?? [];
    //     $medicaments_delacres = $req->input('medicaments_delacres') ?? [];
    //     $medicaments_interdits = $req->input('medicaments_interdits') ?? [];
    //     $motif_interdiction = $req->input('motif_interdiction');
    //     $date_adhesion = $req->input('date_adhesion') ?? NULL;
    //     $police = $req->input('police');
    //     $codprod = $req->input('codprod') ?? "";
    //     $numfam = $req->input('numfam');
    //     $num_membre = $req->input('num_membre');
    //     $replik = $req->input('replik') ?? 0;

    //     # SUPPRESSION DES ANCIENNES INFOS
    //     if(!empty($pathologie_chronique))
    //     {
    //         $patho_chronique = 1;
    //     }else{$patho_chronique = 0;}

    //     if($matricule_confort){$confort = 1;}else{$confort = 0;}
    //     if($matricule_cnam){$enrolement_cnam = 1;}else{$enrolement_cnam = 0;}
    //     if($date_certificat_frequentataion){$certificat_frequentataion = 1;}else{$certificat_frequentataion = 0;}
    //     if($date_certificat_tutelle){$certificat_tutelle = 1;}else{$certificat_tutelle = 0;}
    //     if($date_suspension){$suspendu = 1;}else{$suspendu = 0;}
    //     if($date_retrait){$retrait = 1;}else{$retrait = 0;}

    //     $matricule_numfam = generer_matricule_assure_beneficiaire($police, $numfam, $num_membre);
    //     $matricule = $matricule_numfam['matricule'];

    //     if(!empty($medicaments_delacres))
    //     {
    //         # SUPPRESSION DES ANCIENNES INFOS
    //         $all_model->delete_ligne('medic_pathologie_declares', 'matricule', $matricule);
    //     }

    //     if(!empty($medicaments_interdits))
    //     {
    //         # SUPPRESSION DES ANCIENNES INFOS
    //         $all_model->delete_ligne('medicaments_interdits', 'matricule', $matricule);
    //     }

    //     # AJOUT DANS LA TABLE ADHERENT
    //     $donnees = [
    //                 'matricule' => $matricule,
    //                 'numembr' => $num_membre,
    //                 'dateincorp' => $date_incorporation,
    //                 'datadh' => $date_adhesion,
    //                 'datecrea' => dateheure(3),
    //                 'replik' => $replik,
    //                 'carte' => 0,
    //                 'certificat' => 0,
    //                 'tutelle' => 0,
    //                 'codprod' => $codprod,
    //                 'cartedesactive' => 0,
    //                 'nom' => $nom,
    //                 'polrempl' => $police,
    //                 'numfam' => $numfam,
    //                 'nom' => $nom,
    //                 'prenoms' => $prenoms,
    //                 'nomassure' => $nom.' '.$prenoms,
    //                 'datenais' => $datenais,
    //                 'profession' => $profession,
    //                 'sexe' => $sexe,
    //                 'codefiliation' => $filiation,
    //                 'certificat' => $certificat_frequentataion,
    //                 'tutelle' => $certificat_tutelle,
    //                 'suspendu' => $suspendu,
    //                 'lieunaiss' => $lieunaiss,
    //                 'datesuspend' => $date_suspension,
    //                 'motif_suspension' => $motif_suspension,
    //                 'retire' => $retrait,
    //                 'datret' => $date_retrait,
    //                 'motif_retrait' => $motif_retrait,
    //                 'enrolement_cnam' => $enrolement_cnam,
    //                 'matricule_cnam' => $matricule_cnam,
    //                 'confort' => $confort,
    //                 'matricule_confort' => $matricule_confort,
    //                 'patho_chronique' => $patho_chronique,
    //                 'taux_majoration' => $taux_majoration,
    //                 'type_tarif' => $type_tarification,
    //                 'accord_patho' => $accord_majoration,
    //                 'date_debut_patho' => $date_declaration,
    //                 'date_fin_patho' => $date_annulation,
    //                 'motifmajor' => $motif_majoration_beneficiaire,
    //                 'plafpharmacie' => $plafond_mensuel_individuel,
    //                 'plafannuelpharm' => $plafond_annuel_individuel,
    //                 'plafond_mensuel_fam' => $plafond_mensuel_famille_beneficiaire,
    //                 'plafond_annuel_fam' => $plafond_annuel_famille
    //                 ];
    //     $all_model->add_ligne('adherent', $donnees);

    //     # UPDATE DANS LA TABLE ADHERENT POUR LES PLAFONDS FAMILLE
    //     $donnees = ['plafond_mensuel_fam' => $plafond_mensuel_famille_beneficiaire, 'plafond_annuel_fam' => $plafond_annuel_famille];
    //     $all_model->update_ligne('adherent', $donnees, 'numfam', $numfam);

    //     # AJOUT DES PATHOLOGIES
    //     foreach($pathologie_chronique as $value)
    //     {
    //         $donnees_pathologie = array('matricule' => $matricule, 'codpat' => $value);
    //         $all_model->add_ligne('patho_declare', $donnees_pathologie);
    //     }

    //     # AJOUT DES MEDICAMENTS DECLARES
    //     foreach($medicaments_delacres as $value)
    //     {
    //         $donnees_medicaments = array('medicament' => $value, 'matricule' => $matricule, 'date_declare' => dateheure(3));
    //         $all_model->add_ligne('patho_declare', $donnees_medicaments);
    //     }

    //     # AJOUT DES MEDICAMENTS INTERDITS
    //     foreach($medicaments_interdits as $value)
    //     {
    //         $donnees_interdits = array('pr_code' => $value, 'matricule' => $matricule, 'date_interdiction' => dateheure(3), 'motif_interdiction' => $motif_interdiction);
    //         $all_model->add_ligne('medicaments_interdits', $donnees_interdits);
    //     }

    //     echo '
    //             <input type="hidden" id="nom_prenoms_nouveau_membre_cree" value="'.$nom.' '.$prenoms.'">
    //             <input type="hidden" id="matricule_nouveau_membre_cree" value="'.$matricule.'">
    //             <input type="hidden" id="numfam_nouveau_membre_cree" value="'.$numfam.'">
    //         ';
    // }

    public function enregistrer_beneficiaire(Request $req)
    {
        $all_model = new All_model();
        $nom = $req->input('nom');
        $prenoms = $req->input('prenoms');
        $datenais = $req->input('datenais') ?? NULL;
        $lieunaiss = $req->input('lieunaiss');
        $profession = $req->input('profession');
        $sexe = $req->input('sexe') ?? 1;
        $filiation = $req->input('filiation') ?? 1;
        $date_incorporation = $req->input('date_incorporation') ?? NULL;
        $date_certificat_frequentataion = $req->input('date_certificat_frequentataion');
        $date_certificat_tutelle = $req->input('date_certificat_tutelle');
        $date_suspension = $req->input('date_suspension');
        $date_retrait = $req->input('date_retrait');
        $motif_suspension = $req->input('motif_suspension') ?? NULL;
        $motif_retrait = $req->input('motif_retrait') ?? NULL;
        $matricule_cnam = $req->input('matricule_cnam');
        $matricule_confort = $req->input('matricule_confort') ?? NULL;
        $plafond_mensuel_individuel = $req->input('plafond_mensuel_individuel') ?? 0;
        $plafond_annuel_individuel = $req->input('plafond_annuel_individuel') ?? 0;
        $plafond_annuel_famille = $req->input('plafond_annuel_famille') ?? 0;
        $plafond_mensuel_famille_beneficiaire = $req->input('plafond_mensuel_famille_beneficiaire') ?? 0;
        $type_tarification = $req->input('type_tarification');
        $taux_majoration = $req->input('taux_majoration') ?? 0;
        $accord_majoration = $req->input('accord_majoration');
        $date_declaration = $req->input('date_declaration');
        $date_annulation = $req->input('date_annulation');
        $motif_majoration_beneficiaire = $req->input('motif_majoration_beneficiaire');
        $pathologie_chronique = $req->input('pathologie_chronique') ?? [];
        $medicaments_delacres = $req->input('medicaments_delacres') ?? [];
        $medicaments_interdits = $req->input('medicaments_interdits') ?? [];
        $motif_interdiction = $req->input('motif_interdiction');
        $date_adhesion = $req->input('date_adhesion') ?? NULL;
        $police = $req->input('police');
        $codprod = $req->input('codprod') ?? "";
        $numfam = $req->input('numfam');
        $num_membre = $req->input('num_membre');
        $replik = $req->input('replik') ?? 0;

        # SUPPRESSION DES ANCIENNES INFOS
        if(!empty($pathologie_chronique))
        {
            $patho_chronique = 1;
        }else{$patho_chronique = 0;}

        if($matricule_confort){$confort = 1;}else{$confort = 0;}
        if($matricule_cnam){$enrolement_cnam = 1;}else{$enrolement_cnam = 0;}
        if($date_certificat_frequentataion){$certificat_frequentataion = 1;}else{$certificat_frequentataion = 0;}
        if($date_certificat_tutelle){$certificat_tutelle = 1;}else{$certificat_tutelle = 0;}
        if($date_suspension){$suspendu = 1;}else{$suspendu = 0;}
        if($date_retrait){$retrait = 1;}else{$retrait = 0;}

        $matricule_numfam = generer_matricule_assure_beneficiaire($police, $numfam, $num_membre);
        $matricule = $matricule_numfam['matricule'];
                $numcart = $all_model->get_next_numcart();


        if(!empty($medicaments_delacres))
        {
            # SUPPRESSION DES ANCIENNES INFOS
            $all_model->delete_ligne('medic_pathologie_declares', 'matricule', $matricule);
        }

        if(!empty($medicaments_interdits))
        {
            # SUPPRESSION DES ANCIENNES INFOS
            $all_model->delete_ligne('medicaments_interdits', 'matricule', $matricule);
        }

        # AJOUT DANS LA TABLE ADHERENT
        $donnees = [
                    'matricule' => $matricule,
                    'numembr' => $num_membre,
                    'numcart' => $numcart,
                    'dateincorp' => $date_incorporation,
                    'datadh' => $date_adhesion,
                    'datecrea' => dateheure(3),
                    'replik' => $replik,
                    'carte' => 0,
                    'certificat' => 0,
                    'tutelle' => 0,
                    'codprod' => $codprod,
                    'cartedesactive' => 0,
                    'nom' => $nom,
                    'polrempl' => $police,
                    'numfam' => $numfam,
                    'nom' => $nom,
                    'prenoms' => $prenoms,
                    'nomassure' => $nom.' '.$prenoms,
                    'datenais' => $datenais,
                    'profession' => $profession,
                    'sexe' => $sexe,
                    'codefiliation' => $filiation,
                    'certificat' => $certificat_frequentataion,
                    'tutelle' => $certificat_tutelle,
                    'suspendu' => $suspendu,
                    'lieunaiss' => $lieunaiss,
                    'datesuspend' => $date_suspension,
                    'motif_suspension' => $motif_suspension,
                    'retire' => $retrait,
                    'datret' => $date_retrait,
                    'motif_retrait' => $motif_retrait,
                    'enrolement_cnam' => $enrolement_cnam,
                    'matricule_cnam' => $matricule_cnam,
                    'confort' => $confort,
                    'matricule_confort' => $matricule_confort,
                    'patho_chronique' => $patho_chronique,
                    'taux_majoration' => $taux_majoration,
                    'type_tarif' => $type_tarification,
                    'accord_patho' => $accord_majoration,
                    'date_debut_patho' => $date_declaration,
                    'date_fin_patho' => $date_annulation,
                    'motifmajor' => $motif_majoration_beneficiaire,
                    'plafpharmacie' => $plafond_mensuel_individuel,
                    'plafannuelpharm' => $plafond_annuel_individuel,
                    'plafond_mensuel_fam' => $plafond_mensuel_famille_beneficiaire,
                    'plafond_annuel_fam' => $plafond_annuel_famille
                    ];
        $all_model->add_ligne('adherent', $donnees);

        # UPDATE DANS LA TABLE ADHERENT POUR LES PLAFONDS FAMILLE
        $donnees = ['plafond_mensuel_fam' => $plafond_mensuel_famille_beneficiaire, 'plafond_annuel_fam' => $plafond_annuel_famille];
        $all_model->update_ligne('adherent', $donnees, 'numfam', $numfam);

        # AJOUT DES PATHOLOGIES
        foreach($pathologie_chronique as $value)
        {
            $donnees_pathologie = array('matricule' => $matricule, 'codpat' => $value);
            $all_model->add_ligne('patho_declare', $donnees_pathologie);
        }

        # AJOUT DES MEDICAMENTS DECLARES
        foreach($medicaments_delacres as $value)
        {
            $donnees_medicaments = array('medicament' => $value, 'matricule' => $matricule, 'date_declare' => dateheure(3));
            $all_model->add_ligne('patho_declare', $donnees_medicaments);
        }

        # AJOUT DES MEDICAMENTS INTERDITS
        foreach($medicaments_interdits as $value)
        {
            $donnees_interdits = array('pr_code' => $value, 'matricule' => $matricule, 'date_interdiction' => dateheure(3), 'motif_interdiction' => $motif_interdiction);
            $all_model->add_ligne('medicaments_interdits', $donnees_interdits);
        }

        echo '
                <input type="hidden" id="nom_prenoms_nouveau_membre_cree" value="'.$nom.' '.$prenoms.'">
                <input type="hidden" id="matricule_nouveau_membre_cree" value="'.$matricule.'">
                <input type="hidden" id="numfam_nouveau_membre_cree" value="'.$numfam.'">
            ';
    }


    public function carte_egaree_generation_autre_matricule(Request $req)
    {
        $all_model = new All_model();
        $matricule = $req->input('matricule') ?? "";
        $informations_membre = $all_model->get_table_where('adherent', 'matricule', $matricule);

        # NOUVEAU MATRICULE
        $taille = strlen($matricule);
        $long = $taille - 2 ;
        $partie = substr($matricule , 0 , $long);
        $memb = substr($matricule , - 2);
        $nouveau_membre = $memb + 20 ;
        $nouveau_matricule = $partie.$nouveau_membre;

        # VERIFICATION DU NOUVEAU MATRICULE
        $verif_nouveau_matricule = $all_model->get_table_where('adherent', 'matricule', $nouveau_matricule);
        if(count($verif_nouveau_matricule) > 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Désolé un duplicata a déjà été effectué pour ce matricule.">
            ';
            exit();
        }

        # NOUVEAU NUMERO DE CARTE
        $numcart = $all_model->get_next_numcart();


        $dateincorpindivaccid = $informations_membre[0]->dateincorpindivaccid;
        if($dateincorpindivaccid == '0000-00-00'){$dateincorpindivaccid == NULL;}

        # ENREGISTREMENT DU NOUVEAU MEMBRE
        $donnees_nouveau_matricule = [
                                    'matricule' => $nouveau_matricule,
                                    'codbanq' => $informations_membre[0]->codbanq,
                                    'codcom' => $informations_membre[0]->codcom,
                                    'polrempl' => $informations_membre[0]->polrempl,
                                    'numfam' => $informations_membre[0]->numfam,
                                    'numembr' => $nouveau_membre,
                                    'numcart' => $numcart,
                                    'nom' => $informations_membre[0]->nom,
                                    'prenoms' => $informations_membre[0]->prenoms,
                                    'nomassure' => $informations_membre[0]->nomassure,
                                    'datenais' => $informations_membre[0]->datenais,
                                    'profession' => $informations_membre[0]->profession,
                                    'residence' => $informations_membre[0]->residence,
                                    'sexe' => $informations_membre[0]->sexe,
                                    'codefiliation' => $informations_membre[0]->codefiliation,
                                    'codguich' => $informations_membre[0]->codguich,
                                    'numcptbanq' => $informations_membre[0]->numcptbanq,
                                    'clerib' => $informations_membre[0]->clerib,
                                    'preleve' => $informations_membre[0]->preleve,
                                    'tel' => $informations_membre[0]->tel,
                                    'primbase' => $informations_membre[0]->primbase,
                                    'primeprelve' => $informations_membre[0]->primeprelve,
                                    'matprel' => $informations_membre[0]->matprel,
                                    'dateincorp' => $informations_membre[0]->dateincorp,
                                    'datret' => $informations_membre[0]->datret,
                                    'datecrea' => $informations_membre[0]->datecrea,
                                    'prebanc' => $informations_membre[0]->prebanc,
                                    'replik' => $informations_membre[0]->replik,
                                    'email' => $informations_membre[0]->email,
                                    'datadh' => $informations_membre[0]->datadh,
                                    'carte' => 0,
                                    'certificat' => $informations_membre[0]->certificat,
                                    'depotcertif' => $informations_membre[0]->depotcertif,
                                    'tutelle' => $informations_membre[0]->tutelle,
                                    'depotutel' => $informations_membre[0]->depotutel,
                                    'suspendu' => $informations_membre[0]->suspendu,
                                    'lieunaiss' => $informations_membre[0]->lieunaiss,
                                    'codprod' => $informations_membre[0]->codprod,
                                    'dateditioncarte' => NULL,
                                    'montmaj' => $informations_membre[0]->montmaj,
                                    'dateremisecarte' => NULL,
                                    'datesuspend' => $informations_membre[0]->datesuspend,
                                    'plafpharmacie' => $informations_membre[0]->plafpharmacie,
                                    'montmajautre' => $informations_membre[0]->montmajautre,
                                    'motifmajor' => $informations_membre[0]->motifmajor,
                                    'indivaccid' => $informations_membre[0]->indivaccid,
                                    'primeindivaccid' => $informations_membre[0]->primeindivaccid,
                                    'dateincorpindivaccid' => $dateincorpindivaccid ?? NULL,
                                    'cartedesactive' => $informations_membre[0]->cartedesactive,
                                    'datecartedesactive' => $informations_membre[0]->datecartedesactive ?? NULL,
                                    'patho_chronique' => $informations_membre[0]->patho_chronique,
                                    'accord_patho' => $informations_membre[0]->accord_patho,
                                    'date_debut_patho' => $informations_membre[0]->date_debut_patho,
                                    'date_fin_patho' => $informations_membre[0]->date_fin_patho,
                                    'user_liaison_patho' => $informations_membre[0]->user_liaison_patho,
                                    'taux_majoration' => $informations_membre[0]->taux_majoration,
                                    'motif_suspension' => $informations_membre[0]->motif_suspension,
                                    'motif_retrait' => $informations_membre[0]->motif_retrait,
                                    'type_tarif' => $informations_membre[0]->type_tarif,
                                    'majoration_acpci' => $informations_membre[0]->majoration_acpci,
                                    'status' => $informations_membre[0]->status,
                                    'mode_paiement' => $informations_membre[0]->mode_paiement,
                                    'retire' => $informations_membre[0]->retire,
                                    'plafannuelpharm' => $informations_membre[0]->plafannuelpharm,
                                    'enrolement_cnam' => $informations_membre[0]->enrolement_cnam,
                                    'matricule_cnam' => $informations_membre[0]->matricule_cnam,
                                    'confort' => $informations_membre[0]->confort,
                                    'matricule_confort' => $informations_membre[0]->matricule_confort,
                                    'plafond_mensuel_fam' => $informations_membre[0]->plafond_mensuel_fam,
                                    'plafond_annuel_fam' => $informations_membre[0]->plafond_annuel_fam,
                                    'photo_transfere' => $informations_membre[0]->photo_transfere
                                    ];
        $all_model->add_ligne('adherent', $donnees_nouveau_matricule);

        # SUSPENSION ET RETRAIT DE L'ANCIEN MATRICULE
        $donnees_maj = [
                        'retire' => 1,
                        'cartedesactive' => 1,
                        'datecartedesactive' => dateheure(3),
                        'suspendu' => 1,
                        'datesuspend' => dateheure(3),
                        'datret' => dateheure(3),
                        'motif_suspension' => 'SUSPENSION POUR CARTE EGAREE',
                        'motif_retrait' => 'RETRAIT POUR CARTE EGAREE'
                        ];
        $all_model->update_ligne('adherent', $donnees_maj, 'matricule', $matricule);

        # CHANGEMENT DE L'ANCIEN MATRICULE DANS TOUTE LA BASE DE DONNEES
        $donnees_changement_matricule = array('matricule' => $nouveau_matricule);

        //Mise à jour du nouveau matricule dans toutes les tables qui comprtent l'ancien matricule
        if(($memb == '1')||($memb == '01'))
        {
            $all_model->update_ligne('sousclientsdetails', $donnees_changement_matricule, 'matricule', $matricule);
        }

        //remplacer l'ancien matricule par le nouveau dans   BON
        $all_model->update_ligne('bon', $donnees_changement_matricule, 'matricule', $matricule);

        //remplacer l'ancien matricule par le nouveau dans   BONDANALYSE
        $all_model->update_ligne('bondanalyse', $donnees_changement_matricule, 'matricule', $matricule);

       //remplacer l'ancien matricule par le nouveau dans   DEMANDEPRISCHAR
       $all_model->update_ligne('demandeprischar', $donnees_changement_matricule, 'matricule', $matricule);

       //remplacer l'ancien matricule par le nouveau dans   DECOMPT
       $all_model->update_ligne('decompt', $donnees_changement_matricule, 'matricule', $matricule);

       //remplacer l'ancien matricule par le nouveau dans   MEDICSERVIS
       $all_model->update_ligne('medicservis', $donnees_changement_matricule, 'matricule', $matricule);

       //remplacer l'ancien matricule par le nouveau dans   SOIN
       $all_model->update_ligne('soin', $donnees_changement_matricule, 'matricule', $matricule);

       //remplacer l'ancien matricule par le nouveau dans   SOIN_PHARMA
       $all_model->update_ligne('soin_pharma', $donnees_changement_matricule, 'matricule', $matricule);

       //remplacer l'ancien matricule par le nouveau dans   CODEVALDEMANDE
       $all_model->update_ligne('codevaldemande', $donnees_changement_matricule, 'matricule', $matricule);

       //remplacer l'ancien matricule par le nouveau dans   DENTAIRE
       $all_model->update_ligne('dentaire', $donnees_changement_matricule, 'matricule', $matricule);

        //remplacer l'ancien matricule par le nouveau dans   DETAIL_DENTAIRE
       $all_model->update_ligne('detaildentaire', $donnees_changement_matricule, 'matricule', $matricule);

        //remplacer l'ancien matricule par le nouveau dans   DEMANDE_OPTHAMO
       $all_model->update_ligne('demande_ophtamo', $donnees_changement_matricule, 'matricule', $matricule);

        //remplacer l'ancien matricule par le nouveau dans   GESTIONBON
       $all_model->update_ligne('gestionbon', $donnees_changement_matricule, 'matricule', $matricule);

        //remplacer l'ancien matricule par le nouveau dans   PRISCHAR
       $all_model->update_ligne('prischar', $donnees_changement_matricule, 'matricule', $matricule);

        //remplacer l'ancien matricule par le nouveau dans   DENTTEMP
       $all_model->update_ligne('denttemp', $donnees_changement_matricule, 'matricule', $matricule);

        //remplacer l'ancien matricule par le nouveau dans   EQUIVAL
       $all_model->update_ligne('equival', $donnees_changement_matricule, 'matricule', $matricule);

        //remplacer l'ancien matricule par le nouveau dans   MEMOIRETEMP4
       $all_model->update_ligne('memoiretemp4', $donnees_changement_matricule, 'matricule', $matricule);

        //remplacer l'ancien matricule par le nouveau dans   PATHO_DECLARE
       $all_model->update_ligne('patho_declare', $donnees_changement_matricule, 'matricule', $matricule);

        //remplacer l'ancien matricule par le nouveau dans   ENCAISSEMENT
       $all_model->update_ligne('encaissement', $donnees_changement_matricule, 'matricule', $matricule);

        //remplacer l'ancien matricule par le nouveau dans   BULLETIN
       $all_model->update_ligne('bulletin', $donnees_changement_matricule, 'matricule', $matricule);

        //creer une nouvelle photo avec le nouveau matricule
        $dossier = "../imagesogemad/";
        $ancienne_photo = $dossier.$matricule.".png";
        $nouvelle_photo = $dossier.$nouveau_matricule.".png";

        # DUPLIQUER LA PHOTO DE L'ASSURE
        if(copy($ancienne_photo, $nouvelle_photo)){}

    }

    public function resiliation_suspension_famille(Request $req)
    {
        $all_model = new All_model();
        $date_suspension_famille = $req->input('date_suspension_famille');
        $date_retrait_famille = $req->input('date_retrait_famille');
        $motif_suspension_famille = $req->input('motif_suspension_famille');
        $motif_retrait_famille = $req->input('motif_retrait_famille');
        $numfam = $req->input('numfam');

        if($date_suspension_famille){$suspendu = 1;}else{$suspendu = 0; $date_suspension_famille = NULL; $motif_suspension_famille = NULL;}
        if($date_retrait_famille){$retire = 1;}else{$retire = 0; $date_retrait_famille = NULL; $motif_retrait_famille = NULL;}

        $donnees_famille = $all_model->get_table_where('adherent', 'numfam', $numfam);
        foreach($donnees_famille as $value)
        {
            if($value->retire != 1)
            {
                $donnees = [
                            'retire' => $retire,
                            'datret' => $date_retrait_famille,
                            'motif_retrait' => $motif_retrait_famille
                            ];
                $all_model->update_ligne('adherent', $donnees, 'matricule', $value->matricule);
            }

            if($value->suspendu != 1)
            {
                $donnees = [
                            'suspendu' => $suspendu,
                            'datesuspend' => $date_suspension_famille,
                            'motif_suspension' => $motif_suspension_famille,
                            ];
                $all_model->update_ligne('adherent', $donnees, 'matricule', $value->matricule);
            }
        }
    }

    public function genere_famille_confort(Request $req)
    {
        $all_model = new All_model();
        $numfam = $req->input('numfam');
        $matricule = $req->input('matricule');
        $produit_souscrit_confort = $req->input('produit_souscrit_confort');

        $informations_membre = $all_model->get_table_where('adherent', 'numfam', $numfam);

        # SELECTION DU MATRICULE CONFORT DE L ADHERENT
        $un_matricule_confort_adherent = $all_model->un_matricule_confort_adherent($numfam);
        #

        $polrempl = "1262";

        if(count($un_matricule_confort_adherent) === 0)
        {
            # GENERATION DU NUMERO DE FAMILLE
            $matricule_numfam = generer_matricule_assure($polrempl);
            $numfam_confort = $matricule_numfam['numfam'];
        }else
        {
            $infos_adherent_confort = $all_model->get_table_where('adherent', 'matricule', $un_matricule_confort_adherent[0]->matricule_confort);

            # GARDER LE MEME NUMERO DE FAMILLE
            $matricule_numfam = generer_matricule_assure_beneficiaire($polrempl, $infos_adherent_confort[0]->numfam, $informations_membre[0]->numembr);
            $matricule_confort = $matricule_numfam['matricule'];
            $numfam_confort = $matricule_numfam['numfam'];

        }

        # echo $numfam_confort; exit;

        foreach($informations_membre as $value)
        {
            # GENERATION DU MATRICULE ET DU NUMERO DE FAMILLE
            $matricule_numfam = generer_matricule_assure_beneficiaire($polrempl, $numfam_confort, $value->numembr);
            $matricule_confort = $matricule_numfam['matricule'];
            # VERIFICATION MATRICULE CONFORT EXISTANT
            $verif_confort_existant = $all_model->get_table_where('adherent', 'matricule', $matricule_confort);
            // var_dump($matricule_numfam); exit;

            if((count($verif_confort_existant) === 0)&&($value->suspendu != 1)&&($value->retire != 1))
            {
                # RECALCUL DES PRIMES
                $decoup_produit = explode('|', $produit_souscrit_confort);
                # $primeprelve = ($informations_membre[0]->primeprelve - $informations_membre[0]->primbase) + $decoup_produit[1];

                # NOUVEAU NUMERO DE CARTE
                $result_carte = $all_model->get_max_id('adherent', 'numcart');
                $numcart = $result_carte + 1;

                #echo $matricule_confort.' '.$numfam_confort.'<br>';exit;
                # ENREGISTREMENT DE L'ADHERENT CONFORT
                $donnees_nouveau_matricule = [
                                            'matricule' => $matricule_confort,
                                            'codbanq' => $value->codbanq,
                                            'codcom' => $value->codcom,
                                            'polrempl' => $polrempl,
                                            'numfam' => $numfam_confort,
                                            'numembr' => $value->numembr,
                                            'numcart' => $numcart,
                                            'nom' => $value->nom,
                                            'prenoms' => $value->prenoms,
                                            'nomassure' => $value->nomassure,
                                            'datenais' => $value->datenais,
                                            'profession' => $value->profession,
                                            'residence' => $value->residence,
                                            'sexe' => $value->sexe,
                                            'codefiliation' => $value->codefiliation,
                                            'codguich' => $value->codguich,
                                            'numcptbanq' => $value->numcptbanq,
                                            'clerib' => $value->clerib,
                                            'preleve' => $value->preleve,
                                            'tel' => $value->tel,
                                            'primbase' => $decoup_produit[1],
                                            'primeprelve' => $decoup_produit[1],
                                            'matprel' => $value->matprel,
                                            'dateincorp' => $value->dateincorp,
                                            'datret' => $value->datret,
                                            'datecrea' => $value->datecrea,
                                            'prebanc' => $value->prebanc,
                                            'replik' => $value->replik,
                                            'email' => $value->email,
                                            'datadh' => $value->datadh,
                                            'carte' => 0,
                                            'certificat' => $value->certificat,
                                            'depotcertif' => $value->depotcertif,
                                            'tutelle' => $value->tutelle,
                                            'depotutel' => $value->depotutel,
                                            'suspendu' => $value->suspendu,
                                            'lieunaiss' => $value->lieunaiss,
                                            'codprod' => $decoup_produit[0],
                                            'dateditioncarte' => NULL,
                                            'montmaj' => $value->montmaj,
                                            'dateremisecarte' => NULL,
                                            'datesuspend' => $value->datesuspend,
                                            'plafpharmacie' => $value->plafpharmacie,
                                            'montmajautre' => $value->montmajautre,
                                            'motifmajor' => $value->motifmajor,
                                            'indivaccid' => $value->indivaccid,
                                            'primeindivaccid' => $value->primeindivaccid,
                                            'dateincorpindivaccid' => $value->dateincorpindivaccid ?? dateheure(3),
                                            'cartedesactive' => 0,
                                            'datecartedesactive' => NULL,
                                            'patho_chronique' => $value->patho_chronique,
                                            'accord_patho' => $value->accord_patho,
                                            'date_debut_patho' => $value->date_debut_patho,
                                            'date_fin_patho' => $value->date_fin_patho,
                                            'user_liaison_patho' => $value->user_liaison_patho,
                                            'taux_majoration' => $value->taux_majoration,
                                            'motif_suspension' => $value->motif_suspension,
                                            'motif_retrait' => $value->motif_retrait,
                                            'type_tarif' => $value->type_tarif,
                                            'majoration_acpci' => $value->majoration_acpci,
                                            'status' => $value->status,
                                            'mode_paiement' => $value->mode_paiement,
                                            'retire' => $value->retire,
                                            'plafannuelpharm' => $value->plafannuelpharm,
                                            'enrolement_cnam' => $value->enrolement_cnam,
                                            'matricule_cnam' => $value->matricule_cnam,
                                            'plafond_mensuel_fam' => $value->plafond_mensuel_fam,
                                            'plafond_annuel_fam' => $value->plafond_annuel_fam,
                                            'photo_transfere' => $value->photo_transfere
                                            ];
                $all_model->add_ligne('adherent', $donnees_nouveau_matricule);

                # LIAISON DE LA FAMILLE CONFORT CREE
                $donnees_liaison = ['confort' => 1, 'matricule_confort' => $matricule_confort];
                $all_model->update_ligne('adherent', $donnees_liaison, 'matricule', $value->matricule);

            }
        }
    }

    public function genere_beneficiaire_confort(Request $req)
    {
        $all_model = new All_model();
        $matricule_confort_adherent = $req->input('matricule_confort_adherent');
        $matricule_membre = $req->input('matricule_membre');
        $infos_adherent_confort = $all_model->get_table_where('adherent', 'matricule', $matricule_confort_adherent);
        $informations_membre = $all_model->get_table_where('adherent', 'matricule', $matricule_membre);

        if(count($informations_membre) > 0)
        {
            $polrempl = "1262";
            $matricule_numfam = generer_matricule_assure_beneficiaire($polrempl, $infos_adherent_confort[0]->numfam, $informations_membre[0]->numembr);
            $matricule_confort = $matricule_numfam['matricule'];
            $numfam_confort = $matricule_numfam['numfam'];

            foreach($informations_membre as $value)
            {
                # VERIFICATION NOUVEAU MATRICULE CONFORT
                $verif = $all_model->get_table_where('adherent', 'matricule', $matricule_confort);
                if(count($verif) > 0)
                {
                     echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="message" value="Désolé le matricule confort de ce membre existe déjà.">
                        ';
                    exit();
                }

                # NOUVEAU NUMERO DE CARTE
                $result_carte = $all_model->get_max_id('adherent', 'numcart');
                $numcart = $result_carte + 1;

                echo $matricule_confort.' '.$numfam_confort.'<br>';

                # ENREGISTREMENT DE L'ADHERENT CONFORT
                $donnees_nouveau_matricule = [
                                            'matricule' => $matricule_confort,
                                            'codbanq' => $value->codbanq,
                                            'codcom' => $value->codcom,
                                            'polrempl' => $polrempl,
                                            'numfam' => $numfam_confort,
                                            'numembr' => $value->numembr,
                                            'numcart' => $numcart,
                                            'nom' => $value->nom,
                                            'prenoms' => $value->prenoms,
                                            'nomassure' => $value->nomassure,
                                            'datenais' => $value->datenais,
                                            'profession' => $value->profession,
                                            'residence' => $value->residence,
                                            'sexe' => $value->sexe,
                                            'codefiliation' => $value->codefiliation,
                                            'codguich' => $value->codguich,
                                            'numcptbanq' => $value->numcptbanq,
                                            'clerib' => $value->clerib,
                                            'preleve' => $value->preleve,
                                            'tel' => $value->tel,
                                            'primbase' => 0,
                                            'primeprelve' => 0,
                                            'matprel' => $value->matprel,
                                            'dateincorp' => $value->dateincorp,
                                            'datret' => $value->datret,
                                            'datecrea' => dateheure(3),
                                            'prebanc' => $value->prebanc,
                                            'replik' => $value->replik,
                                            'email' => $value->email,
                                            'datadh' => $value->datadh,
                                            'carte' => 0,
                                            'certificat' => $value->certificat,
                                            'depotcertif' => $value->depotcertif,
                                            'tutelle' => $value->tutelle,
                                            'depotutel' => $value->depotutel,
                                            'suspendu' => $value->suspendu,
                                            'lieunaiss' => $value->lieunaiss,
                                            'codprod' => $infos_adherent_confort[0]->codprod,
                                            'dateditioncarte' => NULL,
                                            'montmaj' => $value->montmaj,
                                            'dateremisecarte' => NULL,
                                            'datesuspend' => $value->datesuspend,
                                            'plafpharmacie' => $infos_adherent_confort[0]->plafpharmacie,
                                            'montmajautre' => $value->montmajautre,
                                            'motifmajor' => $value->motifmajor,
                                            'indivaccid' => $value->indivaccid,
                                            'primeindivaccid' => $value->primeindivaccid,
                                            'dateincorpindivaccid' => $value->dateincorpindivaccid ?? dateheure(3),
                                            'cartedesactive' => 0,
                                            'datecartedesactive' => NULL,
                                            'patho_chronique' => $value->patho_chronique,
                                            'accord_patho' => $value->accord_patho,
                                            'date_debut_patho' => $value->date_debut_patho,
                                            'date_fin_patho' => $value->date_fin_patho,
                                            'user_liaison_patho' => $value->user_liaison_patho,
                                            'taux_majoration' => $value->taux_majoration,
                                            'motif_suspension' => $value->motif_suspension,
                                            'motif_retrait' => $value->motif_retrait,
                                            'type_tarif' => $value->type_tarif,
                                            'majoration_acpci' => $value->majoration_acpci,
                                            'status' => $value->status,
                                            'mode_paiement' => $value->mode_paiement,
                                            'retire' => $value->retire,
                                            'plafannuelpharm' => $value->plafannuelpharm,
                                            'enrolement_cnam' => $value->enrolement_cnam,
                                            'matricule_cnam' => $value->matricule_cnam,
                                            'plafond_mensuel_fam' => $value->plafond_mensuel_fam,
                                            'plafond_annuel_fam' => $value->plafond_annuel_fam,
                                            'photo_transfere' => $value->photo_transfere
                                            ];
                $all_model->add_ligne('adherent', $donnees_nouveau_matricule);

                # LIAISON DE LA FAMILLE CONFORT CREE
                $donnees_liaison = ['confort' => 1, 'matricule_confort' => $matricule_confort];
                $all_model->update_ligne('adherent', $donnees_liaison, 'matricule', $matricule_membre);

            }
        }

        exit;


    }

    public function debute_process_facture_societe(Request $req)
    {
        $all_model = new All_model();
        $societe = $req->input('societe');
        $periode = $req->input('periode');
        $decoup_numli = explode('/', $societe);
        if($decoup_numli[1] ?? "")
        {
            $decoup_numli = explode('S', $decoup_numli[0]);
            $numcli = $decoup_numli[1];
        }else{$numcli = $societe;}

        $page_data['numcli'] = $numcli;
        $page_data['numsouscli'] = $societe;
        $page_data['produits'] = $all_model->get_table_where('produit', 'numcli', $numcli);
        $page_data['frais_supplementaires'] = $all_model->get_table_frais_sup($societe);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/factures_societes/form_tabs', $page_data);
    }

    public function enregistre_surcotisation(Request $req)
    {
        $all_model = new All_model();
        $matricule_prelevement = $req->input('matricule_prelevement') ?? '0000';
        $nom_prenoms_assure = $req->input('nom_prenoms_assure');
        $surcotisation = $req->input('surcotisation') ?? 0;
        $droit_adhesion = $req->input('droit_adhesion') ?? 0;
        $produit = $req->input('produit');
        $numcli = $req->input('numcli');
        $numsouscli = $req->input('numsouscli');
        $decoup_produit = explode('|', $produit);

        $matricule = $all_model->get_matricule_next($numsouscli);

        $donnees = [
                    'matricule' => $matricule,
                    'nom' => $nom_prenoms_assure,
                    'surcotise' => $surcotisation,
                    'adhesion' => $droit_adhesion,
                    'codprod' => $decoup_produit[0],
                    'datefact' => dateheure(3),
                    'matprel' => $matricule_prelevement
                    ];
        $all_model->add_ligne('tdetailfactures', $donnees);
    }

    public function charge_donnees_validation_facture_societes_privees(Request $req)
    {
        $all_model = new All_model();

        $page_data['societe'] = $societe = $req->input('societe');
        $page_data['periode'] = $periode = $req->input('periode');
        $decoup_numli = explode('/', $societe);
        $donnees_frais_supplementaires = $page_data['donnees_frais_supplementaires'] = $all_model->get_table_frais_sup_facture($societe);

        if($decoup_numli[1] ?? "")
        {
            $donnees_facture_societes = $page_data['donnees_facture_societes'] = $all_model->get_souscli_liste_facture($societe);
        }else
        {
            $donnees_facture_societes = $page_data['donnees_facture_societes'] = $all_model->get_cli_liste_facture($societe);
        }

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/factures_societes/tableau_facture_a_valider', $page_data);
    }
    public function valider_facture_societe_privee(Request $req)
    {
        $all_model = new All_model();
        $mois_facture = $req->input('mois_facture');

        # RECUPERATION DE L'OBJET SERIALISE
        $donnees_frais_supplementaires = Session::get('donnees_frais_supplementaires');
        $donnees_facture_societes = Session::get('donnees_facture_societes');
        $numcli = Session::get('numcli');
        $periode = Session::get('periode');
        $assurecouvert = Session::get('assurecouvert');
        $tmontbase = Session::get('tmontbase');
        $tmontmaj = Session::get('tmontmaj');
        $tadhesion = Session::get('tadhesion');
        $montfacture = Session::get('montfacture');

        # DESERIALISATION DES L'OBJETS RECUPERES
        $donnees_frais_supplementaires = unserialize($donnees_frais_supplementaires);
        $donnees_facture_societes = unserialize($donnees_facture_societes);
        $numcli = unserialize($numcli);
        $periode = unserialize($periode);
        $assurecouvert = unserialize($assurecouvert);
        $tmontbase = unserialize($tmontbase);
        $tmontmaj = unserialize($tmontmaj);
        $tadhesion = unserialize($tadhesion);
        $montfacture = unserialize($montfacture);

        # NUMERO DE LA FACTURE
        $numfacture_numerique = $all_model->gerener_num_facture_client();
        # PREPARATION DU NUMERO DE FACTURE
        $numerique = "" .$numfacture_numerique;
        while(strlen($numerique) < 4)
        {
            $numerique = "0".$numerique;
        }
        # NUMERO DE FACTURE
        $page_data['numfacture'] = $numfacture = 'SO-'.$numerique.'/'.date('Y');

        # ENREGISTREMENT DE LA FACTURE
        $donnees = [
                    'numfacture' => $numfacture,
					'numcli' => $numcli,
					'datefact' => dateheure(3),
					'tmontbase' => $tmontbase,
					'tmontmaj' => $tmontmaj,
					'tadhesion' => $tadhesion,
					'montfacture' => $montfacture,
					'assurecouvert' => $assurecouvert,
					'periode' => $periode,
					'pmois' => $mois_facture,
					'id' => $numfacture_numerique
                    ];
        $all_model->add_ligne('factureclient', $donnees);

        # DETAILS DE LA FACTURE
        foreach($donnees_facture_societes as $value)
        {
            if(($value->datret == '0000-00-00')||($value->datret == '')||($value->datret == NULL)||($value->datret == null))
            {
                # COTISATION DE BASE (PRODUIT)
                $cotisation = $value->primbase * $periode;

                # ACPCI
                $majoration_acpci = $value->majoration_acpci * $periode;

                # SUCOTISATION
                $surcotise = ($value->montmaj + $value->montmajautre + $value->majoration_acpci) * $periode;

                # DROIT D'ADHESION
                $adhesion = $value->adhesion;

                # TOTAL COTISATION
                $primepreleve = $cotisation + $surcotise + $adhesion + $majoration_acpci;

                // $primepreleve = ($value->montmajautre + $value->primbase)*$periode + $value->adhesion ;
                $donnees = [
                        'numfacture' => $numfacture,
                        'numcli' => $numcli,
                        'matprel' => $value->mat ?? 0000,
                        'nomassure' => $value->nomassure,
                        'matricule' => '',
                        'primeprel' => $primepreleve,
                        'adhesion' => $adhesion,
                        'surcotise' => $surcotise ?? 0,
                        'cotisation' => $cotisation,
                        'libprod' => $value->libprod
                        ];
                $all_model->add_ligne('factureclient_detail', $donnees);
            }
        }

        foreach($donnees_frais_supplementaires as $value)
        {
            if(($value->datret == '0000-00-00')||($value->datret == '')||($value->datret == NULL)||($value->datret == null))
            {
                # COTISATION DE BASE (PRODUIT)
                $cotisation = $value->primbase * $periode;

                # SUCOTISATION
                $surcotise = ($value->montmaj + $value->montmajautre) * $periode;

                # DROIT D'ADHESION
                $adhesion = $value->adhesion;

                # TOTAL COTISATION
                $primepreleve = $cotisation + $surcotise + $adhesion;

                $donnees = [
                        'numfacture' => $numfacture,
                        'numcli' => $numcli,
                        'matprel' => $value->mat ?? 0000,
                        'nomassure' => $value->nomassure,
                        'matricule' => '',
                        'primeprel' => $primepreleve,
                        'adhesion' => $adhesion,
                        'surcotise' => $surcotise ?? 0,
                        'cotisation' => $cotisation,
                        'libprod' => $value->libprod
                        ];
                $all_model->add_ligne('factureclient_detail', $donnees);
            }
        }

        # DESTRUCTION DES SESSION SERIALISEE
        Session::forget('donnees_frais_supplementaires');
        Session::forget('donnees_facture_societes');
        Session::forget('numcli');
        Session::forget('periode');
        Session::forget('assurecouvert');
        Session::forget('tmontbase');
        Session::forget('tmontmaj');
        Session::forget('tadhesion');
        Session::forget('montfacture');

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/factures_societes/bouton_impression_facture_apres_validation', $page_data);
    }

    public function impression_facture_client_ancien(Request $req, $num_facture1, $num_facture2, $num_facture3)
    {
        $all_model = new All_model();
        $page_data['num_facture'] = $num_facture = $num_facture1.'/'.$num_facture2.'/'.$num_facture3;
        $page_data['donnees'] = $all_model->infos_de_la_facture_du_client($num_facture);
        // var_dump($page_data['donnees']); exit;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_production/impressions/etat_facture_client', $page_data);
        return $pdf->stream('Facture du client.pdf');
    }

    public function impression_facture_client(Request $req, $num_facture1, $num_facture2)
    {
        $all_model = new All_model();
        $page_data['num_facture'] = $num_facture = $num_facture1.'/'.$num_facture2;
        $page_data['donnees'] = $all_model->infos_de_la_facture_du_client($num_facture);
        // var_dump($page_data['donnees']); exit;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_production/impressions/etat_facture_client', $page_data);
        return $pdf->stream('Facture du client.pdf');
    }

    public function imprimer_avenant(Request $req, $num_avenant)
    {
        $all_model = new All_model();
        echo $num_avenant; exit;
        $page_data['num_facture'] = $num_facture = $num_facture1.'/'.$num_facture2.'/'.$num_facture3;
        $page_data['donnees'] = $all_model->infos_de_la_facture_du_client($num_facture);
        // var_dump($page_data['donnees']); exit;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_production/impressions/etat_facture_client', $page_data);
        return $pdf->stream('Facture du client.pdf');
    }

    public function impression_details_facture_client_ancien(Request $req, $num_facture1, $num_facture2, $num_facture3)
    {
        $all_model = new All_model();
        $page_data['num_facture'] = $num_facture = $num_facture1.'/'.$num_facture2.'/'.$num_facture3;
        $donnees = $page_data['donnees'] = $all_model->details_de_la_facture_du_client($num_facture);

        if(count($donnees) === 0)
        {
            echo "Aucun détail trouvé pour cette facture."; exit();
        }

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_production/impressions/etat_details_facture_client', $page_data);

        return $pdf->stream('Détails de la facture du client.pdf');
    }

    public function impression_details_facture_client(Request $req, $num_facture1, $num_facture2)
    {
        $all_model = new All_model();
        $page_data['num_facture'] = $num_facture = $num_facture1.'/'.$num_facture2;
        $donnees = $page_data['donnees'] = $all_model->details_de_la_facture_du_client($num_facture);

        if(count($donnees) === 0)
        {
            echo "Aucun détail trouvé pour cette facture."; exit();
        }

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_production/impressions/etat_details_facture_client', $page_data);

        return $pdf->stream('Détails de la facture du client.pdf');
    }

    public function recherche_facture_societe(Request $req)
    {
        $all_model = new All_model();
        $societe = $req->input('societe');
        $annee = $req->input('annee');

        $page_data['donnees_factures'] = $all_model->recherche_factures_de_la_societe($societe, $annee);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/factures_societes/resultat_recherche_facture', $page_data);
    }

    public function recherche_point_facture(Request $req)
    {
        $all_model = new All_model();
        $societe = $req->input('societe');
        $annee = $req->input('annee');
        $type_selectionne = $req->input('type_selectionne');

        $suite_req_societe = "";
        $suite_req_annee = "";
        $suite_req_type_facture = "";

        if($societe != 0){$suite_req_societe = " AND numcli = '$societe' ";}
        if($annee != 0){$suite_req_annee = " AND datefact LIKE '$annee%' ";}
        if($type_selectionne == 'factures_reglees'){$suite_req_type_facture = " AND regle = '1' ";}
        if($type_selectionne == 'factures_non_reglees'){$suite_req_type_facture = " AND ((regle = '0') OR (regle IS NULL)) AND ((montant_regle = 0) OR (montant_regle = '') OR (montant_regle IS NULL)) ";}
        if($type_selectionne == 'reglees_partiellement'){$suite_req_type_facture = " AND ((regle = '0') OR (regle IS NULL)) AND montant_regle > 0 ";}
        if($type_selectionne == 'toutes_factures'){$suite_req_type_facture = "";}

        $donnees_factures = $page_data['donnees_factures'] = $all_model->recherche_point_factures_societe($suite_req_societe, $suite_req_annee, $suite_req_type_facture);

        # SERIALISATION DES DONNEES ET MISE EN SESSION
        Session::put('donnees_factures', serialize($donnees_factures));

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/factures_societes/resultat_point_factures', $page_data);
    }

    public function details_versements_facture(Request $req)
    {
        $all_model = new All_model();
        $num_facture = $req->input('num_facture');
        $montfacture = $page_data['montfacture'] = $req->input('montfacture');
        $nomcli = $req->input('nomcli');
        $donnees = $page_data['donnees'] = $all_model->details_versement_facture($num_facture);

        # SERIALISATION DES DONNEES ET MISE EN SESSION
        Session::put('donnees_details_versements_facture', serialize($donnees));
        Session::put('num_facture', serialize($num_facture));
        Session::put('montfacture', serialize($montfacture));
        Session::put('nomcli', serialize($nomcli));

        return view('ajax/_siege/service_production/factures_societes/resultat_details_versements_factures', $page_data);
    }

    public function impression_donnees_details_versements_facture(Request $req)
    {
        $all_model = new All_model();
        $donnees_details_versements_facture = Session::get('donnees_details_versements_facture');
        $num_facture = Session::get('num_facture');
        $montfacture = Session::get('montfacture');
        $nomcli = Session::get('nomcli');

        # DESERIALISATION DE L'OBJET RECUPERE
        $page_data['donnees_details_versements_facture'] = unserialize($donnees_details_versements_facture);
        $num_facture = $page_data['num_facture'] = unserialize($num_facture);
        $page_data['montfacture'] = unserialize($montfacture);
        $nomcli = $page_data['nomcli'] = unserialize($nomcli);
        $page_data['titre'] = "VERSEMENTS DE LA FACTURE N° ".$num_facture."<br>".$nomcli;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_production/impressions/versements_facture_societe', $page_data);

        Session::forget('donnees_details_versements_facture');
        Session::forget('num_facture');
        Session::forget('montfacture');
        Session::forget('nomcli');

        return $pdf->stream('Versements de la facture N° '.$num_facture.'.pdf');
    }

    public function impression_donnees_point_factures_societes(Request $req)
    {
        $all_model = new All_model();
        $donnees_factures = Session::get('donnees_factures');

        # DESERIALISATION DE L'OBJET RECUPERE
        $page_data['donnees_factures'] = unserialize($donnees_factures);
        $page_data['titre'] = "POINT DES FACTURES DES SOCIETES PRIVEES";
        // var_dump($page_data['donnees_factures']); exit;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_production/impressions/point_factures_societe', $page_data)->setPaper('a4', 'landscape');

        Session::forget('donnees_factures');

        return $pdf->stream('Point des factures des sociétés privées.pdf');
    }

    public function recherche_les_sous_societes_de_la_societe(Request $req)
    {
        $all_model = new All_model();
        $page_data['numcli'] = $societe = $req->input('societe');
        $page_data['sousclients'] = $all_model->get_table_where('sousclients', 'numcli', $societe);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/factures_societes/form_tabs_sous_clients', $page_data);
    }

    public function enregistre_sous_societe(Request $req)
    {
        $all_model = new All_model();
        $nom_sous_societe = $req->input('nom_sous_societe');
        $numcli = $req->input('numcli');

        # NUMERO DE LA SOUS-SOCIETE
        $numero_sous_societe = $all_model->numero_sous_societe_suivant($numcli);

        $donnees = [
                    'numsouscli' => $numero_sous_societe,
                    'nomsouscli' => $nom_sous_societe,
                    'numcli' => $numcli
                    ];
        $all_model->add_ligne('sousclients', $donnees);
    }

    public function affecter_adherent_dans_sous_societe(Request $req)
    {
        $all_model = new All_model();
        $page_data['numcli'] = $societe = $req->input('societe');
        $page_data['sousclients'] = $all_model->get_table_where('sousclients', 'numcli', $societe);
        $page_data['assures'] = $all_model->les_assures_de_la_societe($societe);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/factures_societes/form_tab_affecter_adherent', $page_data);
    }

    public function affecter_dans_la_sous_societe(Request $req)
    {
        $all_model = new All_model();
        $sous_societe_affectation = $req->input('sous_societe_affectation');
        $les_matricules_selectionnes = $req->input('les_matricules_selectionnes');

        foreach($les_matricules_selectionnes as $value)
        {
            $donnees = [
                        'matricule' => $value,
                        'numsouscli' => $sous_societe_affectation
                        ];
            $all_model->add_ligne('sousclientsdetails', $donnees);
        }
    }

    public function listing_sous_societes(Request $req)
    {
        $all_model = new All_model();
        $page_data['numcli'] = $societe = $req->input('societe');
        $page_data['sousclients'] = $all_model->get_table_where('sousclients', 'numcli', $societe);
        $page_data['assures'] = $all_model->les_assures_de_la_societe_affectes($societe);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/factures_societes/form_tab_listing_sous_societes', $page_data);
    }

    public function enregistre_facture_externe(Request $req)
    {
        $all_model = new All_model();

        $societe = $req->input('societe');
        $periode = $req->input('periode');
        $numfacture_externe = $req->input('numfacture_externe') ?? 0;
        $date_facture_externe = $req->input('date_facture_externe') ?? "0000-00-00";
        $nombre_assure_externe = $req->input('nombre_assure_externe') ?? 0;
        $cotisation_base_externe = $req->input('cotisation_base_externe') ?? 0;
        $total_majoration_externe = $req->input('total_majoration_externe') ?? 0;
        $droit_adhesion_externe = $req->input('droit_adhesion_externe') ?? 0;
        $total_facture_externe = $req->input('total_facture_externe') ?? 0;
        $mois_facture_externe = $req->input('mois_facture_externe') ?? 0;

        $decoup = explode('-', $numfacture_externe);
        $decoup2 = explode('/', $decoup[1]);
        // $decoup3 = explode('-', $date_facture_externe);
        // $pmois = $decoup3[1]*1;

        # VERIFICATION DE L EXISTANCE DU NUMERO DE FACTURE
        $verif = $all_model->get_table_where('factureclient', 'numfacture', $numfacture_externe);
        if(count($verif) > 0)
        {
            $nomcli = $all_model->get_field_by_id('client', 'nomcli', 'numcli', $verif[0]->numcli);

            if($nomcli){}
            else
            {
                $nomcli = $all_model->get_field_by_id('sousclients', 'nomsouscli', 'numsouscli', $verif[0]->numcli);
            }

            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Désolé, le numéro de facture que vous avez saisi a été déjà généré le '.date_fr($verif[0]->datefact).' pour le client : '.$nomcli.'.">
            ';
            exit();
        }

        $donnees = [
            'numfacture' => $numfacture_externe,
            'numcli' => $societe,
            'datefact' => $date_facture_externe,
            'tmontbase' => $cotisation_base_externe,
            'tmontmaj' => $total_majoration_externe,
            'tadhesion' => $droit_adhesion_externe,
            'montfacture' => $total_facture_externe,
            'assurecouvert' => $nombre_assure_externe,
            'periode' => $periode,
            'pmois' => $mois_facture_externe,
            'id' => trim($decoup2[0])
            ];
        $all_model->add_ligne('factureclient', $donnees);
    }



    public function ouvrir_la_caisse(Request $req)
    {
        $all_model = new All_model();
        $montant_report = $req->input('montant_report') ?? 0;
        $numencais = generer_code_encaissement('encaissement', 'numencais', 'A', 7);
        $numenreg = generer_code_encaissement('encaissement', 'numenreg', 'E', 7);

        # ENREGISTREMENT DANS ENCAISSEMENT
        $donnees = [
                    'numencais' => $numencais,
                    'typencais' => 1,
                    'libel' => 'REPORT A NOUVEAU',
                    'mtpreleve' => $montant_report,
                    'datenregistre' => dateheure(3),
                    'datexe' => dateheure(3),
                    'etatanul' => 0,
                    'numenreg' => $numenreg,
                    'codoper' => 99
                    ];
        $all_model->add_ligne('encaissement', $donnees);

        # ENREGISTREMENT DANS ORDRE_RECU_COMPTA
        $donnees = [
                    'numenreg' => $numenreg,
                    'datetirage' => dateheure(3)." ".dateheure(5),
                    'action' => 'enc',
                    'login' => session()->get('userdata')['user_name']
                    ];
        $all_model->add_ligne('ordre_recu_compta', $donnees);

        # ENREGISTREMENT DANS CAISSE
        $donnees = [
                    'datecaisse' => dateheure(3),
                    'mtcaisse' => $montant_report,
                    'action' => 1
                    ];
        $all_model->add_ligne('caisse', $donnees);

        # ENVOI DU MESSAGE D'ATTENTE
        $sms = "OUVERTURE DE CAISSE : ".number_format($montant_report, 0, ',', '.')." F.CFA";
        #envoyer_sms_indice('0707696592', $sms, 2);

        # EMAIL
        $_SESSION['objet']=$objet = "SOGEMAD : OUVERTURE DE CAISSE";
        $contenu = [
                    'title' => '',
                    'body' => "
                    <br>
                    <span style='font-size: 12pt;'>
                        L'ouverture de la caisse de SOGEMAD a été effectuée aujourd'hui ".date_fr(dateheure(3))." à ".dateheure(5).".
                    </span><br>
                    <span style='font-size: 12pt;'>Ci-dessous les détails :</span> <hr>
                    <table border='0' style='font-size: 12pt;'>
                        <tr style='font-size: 12pt;'><td>Opération </td><td> : OUVERTURE DE CAISSE</td></tr>
                        <tr style='font-size: 12pt;'><td>Montant </td><td> : <span style='font-size: 14pt; color: red; font-weight: bold;'>".number_format($montant_report, 0, ',', '.')." F.CFA</span></td></tr>
                    </table>
                    <hr>
                    <br>
                    -----
                    <br>

                    <div style='color: #073460; font-size: 8pt;'>
                        Cet e-mail est envoyé de manière automatique. Il n'est donc pas possible d'y répondre en retour.</a>
                    </div>"
                    ];

        Mail::to([
            'lukdio@hotmail.fr',
            'lukdio@caresogemad.net',
            'lucien.kouadio@sogemad.com',
            'noreply@sogemadgestion.com',
            'kouamegerardphilippe@gmail.com'
        ])->send(new \App\Mail\ContactMail($contenu, '', $objet));

    }


    public function cloturer_la_caisse(Request $req)
    {
        $all_model = new All_model();
        $balance = $req->input('balance') ?? 0;

        # ENREGISTREMENT DANS CAISSE
        $donnees = [
                    'datecaisse' => dateheure(3),
                    'mtcaisse' => $balance,
                    'action' => 2
                    ];
        $all_model->add_ligne('caisse', $donnees);

        # ENVOI DU MESSAGE
        $sms = "FERMETURE DE LA CAISSE : ".number_format($balance, 0, ',', '.')." F.CFA";
        # envoyer_sms_indice('0707696592', $sms, 2);

        // envoyer_sms_indice('0707696592', $sms, 2);

        # LES OPERATIONS DE LA JOURNEE
        $lignes = "";
        $les_operations_encaissement_de_la_journee = $all_model->les_operations_encaissement_de_la_journee(dateheure(3));
        $total_entree = 0;
        $total_sortie = 0;
        foreach($les_operations_encaissement_de_la_journee as $value)
        {
            if($value->action == 'enc'){$montant_entree = number_format($value->mtpreleve, 0, ',', '.'); $total_entree = $total_entree + $value->mtpreleve; $montant_sortie = "";}
            if($value->action == 'sortie'){$montant_entree = ""; $montant_sortie = number_format($value->mtpreleve, 0, ',', '.'); $total_sortie = $total_sortie + $value->mtpreleve;;}
            if($montant_entree == ""){}else{$montant_entree = "+".$montant_entree;}
            if($montant_sortie == ""){}else{$montant_sortie = "-".$montant_sortie;}

            $lignes = $lignes. "<tr style='font-size: 10pt;'>
                                    <td>".$value->libel." / ".$value->ndest."</td>
                                    <td><span style='color: green;'><strong>".$montant_entree."</strong></span></td>
                                    <td><span style='color: red;'><strong>".$montant_sortie."</strong></span></td>
                                </tr>";
        }

        # EMAIL
        $_SESSION['objet'] = $objet = "SOGEMAD : FERMETURE DE CAISSE";
        $contenu = [
                    'title' => '',
                    'body' => "
                    <br>
                    <span style='font-size: 12pt;'>
                        <strong>FERMETURE DE LA CAISSE : ".number_format($balance, 0, ',', '.')." F.CFA</strong>, le ".date_fr(dateheure(3))." à ".dateheure(5).".
                    </span><br><br>
                    <span style='font-size: 12pt;'>Ci-dessous toutes les opérations de la journée :</span>
                    <table border='1' style='font-size: 12pt; width: 100%; border-collapse: collapse; border-radius: 5px;'>
                        <tr style='font-size: 12pt; background: #031a47; color: white;'>
                            <td>OPERATIONS</td>
                            <td>ENTREES (F.CFA)</td>
                            <td>SORTIES (F.CFA)</td>
                        </tr>
                        ".$lignes."
                        <tr style='font-size: 13pt;'>
                            <td><span style='font-weight: bold;'>TOTAUX</td>
                            <td><span style='color: green; font-weight: bold;'><strong>+".number_format($total_entree, 0, ',', '.')."</strong></span></td>
                            <td><span style='color: red; font-weight: bold;'><strong>-".number_format($total_sortie, 0, ',', '.')."</strong></span></td>
                        </tr>
                        <tr style='font-size: 13pt; background: #031a47; color: white;'>
                            <td>BILAN DES OPERATIONS</td>
                            <td colspan='2'><center>".number_format($total_entree - $total_sortie, 0, ',', '.')." F.CFA</center></td>
                        </tr>
                    </table>
                    <br>
                    -----
                    <br>
                    <div style='color: #073460; font-size: 8pt;'>
                        Cet e-mail est envoyé de manière automatique. Il n'est donc pas possible d'y répondre en retour.</a>
                    </div>"
                    ];
       Mail::to([
            'lukdio@hotmail.fr',
            'lukdio@caresogemad.net',
            'lucien.kouadio@sogemad.com',
            'noreply@sogemadgestion.com',
            'kouamegerardphilippe@gmail.com'
        ])->send(new \App\Mail\ContactMail($contenu, '', $objet));
    }

    public function autocomplete_assure(Request $req)
    {
        $term = trim((string) $req->input('term'));
        if ($term === '' || mb_strlen($term) < 2) {
            return response()->json([]);
        }

        $cacheKey = 'autocomplete_assure:' . mb_strtolower($term);

        $array = \Illuminate\Support\Facades\Cache::remember($cacheKey, 300, function () use ($term) {
            $all_model = new All_model();
            $donnees = $all_model->auto_recherche_adherent($term);

            $noms = [];
            foreach ($donnees as $value) {
                $noms[] = $value->nomassure;
            }

            $noms = array_values(array_unique($noms));
            return array_slice($noms, 0, 20);
        });

        return response()->json($array);
    }

    public function autocomplete_famille_assure(Request $req)
    {
        $term = trim((string) $req->input('term'));
        if ($term === '' || mb_strlen($term) < 2) {
            return response()->json([]);
        }

        if ($req->input('format') === 'identite') {
            $cacheKey = 'autocomplete_famille_identite:' . mb_strtolower($term);

            $suggestions = \Illuminate\Support\Facades\Cache::remember($cacheKey, 300, function () use ($term) {
                $all_model = new All_model();
                $donnees = $all_model->auto_recherche_famille_identite($term);
                $suggestions = [];

                foreach ($donnees as $value) {
                    $suggestions[] = [
                        'label' => $value->matricule . ' - ' . $value->nomassure,
                        'value' => (string) $value->matricule,
                    ];
                }

                return $suggestions;
            });

            return response()->json($suggestions);
        }

        $cacheKey = 'autocomplete_famille_assure:' . mb_strtolower($term);

        $array = \Illuminate\Support\Facades\Cache::remember($cacheKey, 300, function () use ($term) {
            $all_model = new All_model();
            $donnees = $all_model->auto_recherche_famille_adherent($term);

            $noms = [];
            foreach ($donnees as $value) {
                $noms[] = $value->nomassure;
            }

            $noms = array_values(array_unique($noms));
            return array_slice($noms, 0, 20);
        });

        return response()->json($array);
    }

    public function autocomplete_medicaments_delacres_beneficiaire(Request $req)
    {
        $term = trim((string) $req->input('term'));
        if ($term === '' || mb_strlen($term) < 2) {
            return response()->json([]);
        }

        $cacheKey = 'autocomplete_medicaments_delacres_beneficiaire:' . mb_strtolower($term);

        $array = \Illuminate\Support\Facades\Cache::remember($cacheKey, 300, function () use ($term) {
            $all_model = new All_model();
            $donnees = $all_model->auto_recherche_medicaments($term);

            $noms = [];
            foreach ($donnees as $value) {
                $noms[] = $value->medicament;
            }

            $noms = array_values(array_unique($noms));
            return array_slice($noms, 0, 20);
        });

        return response()->json($array);
    }

    public function autocomplete_medicaments_exclusion(Request $req)
    {
        $term = trim((string) $req->input('term'));
        if ($term === '' || mb_strlen($term) < 2) {
            return response()->json([]);
        }

        $cacheKey = 'autocomplete_medicaments_exclusion:' . mb_strtolower($term);

        $array = \Illuminate\Support\Facades\Cache::remember($cacheKey, 300, function () use ($term) {
            $all_model = new All_model();
            $donnees = $all_model->autocomplete_medicaments_exclusion($term);

            $noms = [];
            foreach ($donnees as $value) {
                $noms[] = $value->medicament;
            }

            $noms = array_values(array_unique($noms));
            return array_slice($noms, 0, 20);
        });

        return response()->json($array);
    }

    public function recherche_facture_societe_societe_privee(Request $req)
    {
        $all_model = new All_model();
        $societe_privee = $req->input('societe_privee');
        $page_data['donnees'] = $all_model->recherche_facture_societe_societe_privee($societe_privee);
        // var_dump($page_data['donnees']); exit;
        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_comptabilite/encaissement/tableau_affiche_factures_non_reglees_du_client', $page_data);
    }
    public function recherche_compte_operation(Request $req)
    {
        $all_model = new All_model();
        $operation = $req->input('operation');
        $donnees = $all_model->recherche_compte_operation($operation);

        if(count($donnees) > 0)
        {
            echo '
                    <input type="hidden" id="numcpt" value="'.$donnees[0]->numcpt.'">
                    <input type="hidden" id="libcpt" value="'.$donnees[0]->libcpt.'">
                    <input type="hidden" id="codemvt" value="'.$donnees[0]->codemvt.'">
                    <input type="hidden" id="libemvt" value="'.$donnees[0]->libemvt.'">
                ';
        }
    }

    public function ajoute_encaissement_temporaire(Request $req)
    {
        $operation = $req->input('operation');
        $mode_reglement = $req->input('mode_reglement');
        $montant = $req->input('montant');
        $mois = $req->input('mois') ?? [];
        $annee = $req->input('annee');
        $banque = $req->input('banque');
        $facture = $req->input('facture');
        $societe_privee = $req->input('societe_privee');
        $numero_cheque = $req->input('numero_cheque');
        $montant_regle = $req->input('montant_regle') ?? 0;
        $decoup_facture = explode('|', $facture);

        if($banque == 0){$banque = 23;}

        if(Session::get('encaissement_temp')){$encaissement_temp = unserialize(Session::get('encaissement_temp'));}else{$encaissement_temp = [];}
        if(count($mois) > 0){$montant_operation = $montant/count($mois) ?? 1;}else{$montant_operation = $montant;}
        foreach($mois as $value)
        {
            $donnees = [
                        'operation' => $operation,
                        'mode_reglement' => $mode_reglement,
                        'montant' => $montant_operation,
                        'mois' => $value,
                        'annee' => $annee,
                        'banque' => $banque,
                        'num_facture' => $decoup_facture[0] ?? 0,
                        'montant_facture' => $decoup_facture[1] ?? 0,
                        'societe_privee' => $societe_privee,
                        'montant_regle' => $montant_regle ?? 0,
                        'numero_cheque' => $numero_cheque
                        ];
            array_push($encaissement_temp, $donnees);
        }
        $page_data['encaissement_temp'] = $encaissement_temp;

        # SERIALISATION DES DONNEES DU TABLEAU ET MISE EN SESSION
        Session::put('encaissement_temp', serialize($encaissement_temp));

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_comptabilite/encaissement/tableau_affiche_encaissement_temporaire', $page_data);
    }

    public function supprime_ajout_temp_encaissement(Request $req)
    {
        $id = $req->input('id');
        # RECUPERATION DE L'OBJET SERIALISE
        $encaissement_temp = Session::get('encaissement_temp');
        # DESERIALISATION DE L'OBJET RECUPERE
        $encaissement_temp = unserialize($encaissement_temp);
        # SUPPRIMER L'ELEMENT INDEXE
        unset($encaissement_temp[$id]);
        # REINDEXER LE TABLEAU
        $page_data['encaissement_temp'] = $encaissement_temp = array_values($encaissement_temp);

        # SERIALISATION DES DONNEES DU TABLEAU ET MISE EN SESSION
        Session::put('encaissement_temp', serialize($encaissement_temp));

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_comptabilite/encaissement/tableau_affiche_encaissement_temporaire', $page_data);
    }

    public function enregistre_operation_caisse(Request $req)
    {
        $all_model = new All_model();
        $branche_assurance = $req->input('branche_assurance');
        $date_operation = $req->input('date_operation');
        $compte_operation = $req->input('compte_operation');
        $mouvement = $req->input('mouvement');
        $nom_assure = $req->input('nom_assure');
        $societe_privee = $req->input('societe_privee');
        $contact = $req->input('contact');
        $code_guichet = $req->input('code_guichet');
        $num_compte = $req->input('num_compte');
        $cle_rib = $req->input('cle_rib');
        $libelle_encaissement = $req->input('libelle_encaissement');
        $code_mouvement = $req->input('code_mouvement');

        $decoup = explode(' | ', $nom_assure);

        if($decoup[1] ?? ''){$matricule = $decoup[0]; $ndest = $decoup[1];}else{$matricule = ''; $ndest = $nom_assure;}
        if($code_mouvement == 1){$action = 'enc';}else{$action = 'sortie';}

        // var_dump($libelle_encaissement); exit;

        # RECUPERATION DE L'OBJET SERIALISE
        $encaissement_temp = Session::get('encaissement_temp');
        # DESERIALISATION DE L'OBJET RECUPERE
        $encaissement_temp = unserialize($encaissement_temp);
        // var_dump($encaissement_temp); exit;

        $montant_total = 0;
        $montant_total_regle = 0;
        $numoperation_groupe = "";
        foreach($encaissement_temp as $value)
        {
            $period = $value['annee'].'-'.$value['mois'];

            if($value['operation'] == 3)
            {
                $libel_periode_operation = libelle_periode($period);
                $libelle_encaissement = $libelle_encaissement.' POUR LE MOIS DE '.$libel_periode_operation;
            }

            if($value['operation'] == 4)
            {
                $typeprel = 2;
                $decoup_societe = explode('|', $societe_privee);
                // var_dump($decoup_societe); exit;
                $societe_privee = $decoup_societe[0];
                $ndest = $decoup_societe[1] ?? "";
                $libel_periode_operation = libelle_periode($period);
                $libelle_encaissement = $libelle_encaissement.' POUR LE MOIS DE '.$libel_periode_operation;
            }else
            {
                $typeprel = 0;
            }

            $numencais = generer_code_encaissement('encaissement', 'numencais', 'E0', 6);
            $numenreg = generer_code_encaissement('encaissement', 'numenreg', 'E', 7);
            // var_dump($value['mode_reglement']); exit;
            $numoperation_groupe .= $numenreg."|";

            # ENREGISTREMENT DANS ENCAISSEMENT
            $date_exe = $period.'-01';
            $donnees = [
                        'numencais' => $numencais,
                        'typencais' => $value['mode_reglement'] ?? '',
                        'codguich' => $code_guichet,
                        'ncpte' => $value['numero_cheque'],
                        'ndest' => $ndest,
                        'typeprel' => $typeprel,
                        'libel' => $libelle_encaissement,
                        'mtpreleve' => $value['montant'] ?? 0,
                        'codetraite' => '00',
                        'datenregistre' => dateheure(3),
                        'taux' => 0,
                        'datexe' => $date_exe,
                        'nmois' => $value['mois'] ?? '',
                        'nannee' => $value['annee'] ?? '',
                        'matricule' => $matricule,
                        'codbranche' => $branche_assurance,
                        'codbanq' => $value['banque'],
                        'numcli' => $value['societe_privee'],
                        'etatanul' => 0,
                        'codoper' => $value['operation'],
                        'numenreg' => $numenreg,
                        'num_facture_societe_privee' => $value['num_facture']
                        ];
            $all_model->add_ligne('encaissement', $donnees);

            if(($value['operation'] == 3)||($value['operation'] == 4))
            {
                $libelle_encaissement = $req->input('libelle_encaissement');
            }

            # ENREGISTREMENT DANS ORDRE_RECU_COMPTA
            $donnees = [
                        'numenreg' => $numenreg,
                        'datetirage' => dateheure(3)." ".dateheure(5),
                        'action' => $action,
                        'login' => session()->get('userdata')['user_name']
                        ];
            $all_model->add_ligne('ordre_recu_compta', $donnees);

            # MISE A JOUR DU MONTANT REGLE SUR LA FACTURE
            if(($value['operation'] == 4)&&($value['num_facture']))
            {
                $montant_total_regle += $value['montant_regle'] + $value['montant'];
                if($montant_total_regle == $value['montant_facture']){$facture_reglee = 1;}else{$facture_reglee = 0;}

                $donnees_maj = ['regle' => $facture_reglee, 'montant_regle' => $montant_total_regle];
                $all_model->update_ligne('factureclient', $donnees_maj, 'numfacture', $value['num_facture']);
            }

            if(($action == 'enc')&&(($value['mode_reglement'] == '3')||($value['mode_reglement'] == '4')))
            {
                $numencais_sortie = generer_code_encaissement('encaissement', 'numencais', 'E0', 6);
                $numenreg_sortie = generer_code_encaissement('encaissement', 'numenreg', 'E', 7);
                # ENREGISTREMENT DANS ENCAISSEMENT
                $donnees = [
                            'numencais' => $numencais_sortie,
                            'typencais' => $value['mode_reglement'] ?? '',
                            'codguich' => $code_guichet,
                            'ncpte' => $value['numero_cheque'],
                            'ndest' => $ndest,
                            'typeprel' => $typeprel,
                            'libel' => $libelle_encaissement,
                            'mtpreleve' => $value['montant'] ?? 0,
                            'codetraite' => '00',
                            'datenregistre' => dateheure(3),
                            'taux' => 0,
                            'datexe' => $date_operation,
                            'nmois' => $value['mois'] ?? '',
                            'nannee' => $value['annee'] ?? '',
                            'matricule' => $matricule,
                            'codbranche' => $branche_assurance,
                            'codbanq' => $value['banque'],
                            'numcli' => $value['societe_privee'],
                            'etatanul' => 0,
                            'codoper' => 7,
                            'numenreg' => $numenreg_sortie,
                            'num_facture_societe_privee' => $value['num_facture']
                            ];
                $all_model->add_ligne('encaissement', $donnees);

                # ENREGISTREMENT DANS ORDRE_RECU_COMPTA
                $donnees = [
                            'numenreg' => $numenreg_sortie,
                            'datetirage' => dateheure(3)." ".dateheure(5),
                            'action' => 'sortie',
                            'login' => session()->get('userdata')['user_name']
                            ];
                $all_model->add_ligne('ordre_recu_compta', $donnees);
            }
            $montant_total = $montant_total + $value['montant'];
        }

        
        # ENREGISTREMENT DANS recu_comptabilite (nouvelle table pour les reçus groupés)
        $donnees = [
                    'montant' => $montant_total,
                    'libelle' => $libelle_encaissement." / ".$ndest,
                    'numenreg' => $numoperation_groupe
                    ];
        $all_model->add_ligne('recu_comptabilite', $donnees);
    }

    public function rechercher_afficher_resultat_etat_comptabilite(Request $req)
    {
        $all_model = new All_model();
        $page_data['critere_etats_comptables_selectionnee'] = $critere_etats_comptables_selectionnee = $req->input('critere_etats_comptables_selectionnee');
        $date_debut = $req->input('date_debut');
        $date_fin = $req->input('date_fin');
        $numero_recu = $req->input('numero_recu');
        $societe = $req->input('societe');
        $decoup = explode('|', $societe);

        if($critere_etats_comptables_selectionnee == 'reglement_fonds_maladie')
		{
            $donnees = $all_model->rechercher_reglement_fonds_maladie($date_debut, $date_fin, $decoup[0]);
            if(count($donnees) > 0)
            {
                Session::put('date_debut', $date_debut);
                Session::put('date_fin', $date_fin);
                Session::put('num_societe_fonds_maladie', $decoup[0]);
                Session::put('nom_societe_fonds_maladie', $decoup[1]);
                Session::put('donnees_fonds_maladie', $donnees);
                Session::save();
            }else
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Aucun règlement trouvé selon les informations fournies.">
                ';
            }
            exit();
        }

        if($numero_recu)
        {
            $donnees = $page_data['donnees'] = $all_model->rechercher_afficher_resultat_etat_par_numero($numero_recu);
        }else
        {
            $donnees = $page_data['donnees'] = $all_model->rechercher_afficher_resultat_etat_comptabilite($date_debut, $date_fin, $critere_etats_comptables_selectionnee);
        }

        # SERIALISATION DES DONNEES DU TABLEAU ET MISE EN SESSION
        Session::put('date_debut', serialize($date_debut));
        Session::put('date_fin', serialize($date_fin));
        Session::put('donnees_resultat_etat_comptabilite', serialize($donnees));

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_comptabilite/etats/entrees_sorties_globales', $page_data);
    }

    public function etat_reglement_fonds_maladie_societe_privee(Request $req)
    {
        $all_model = new All_model();
        $page_data['date_debut'] = Session::get('date_debut');
        $page_data['date_fin'] = Session::get('date_fin');
        $page_data['num_societe_fonds_maladie'] = Session::get('num_societe_fonds_maladie');
        $page_data['nom_societe_fonds_maladie'] = Session::get('nom_societe_fonds_maladie');
        $page_data['donnees'] = Session::get('donnees_fonds_maladie');

        $pdf = PDF::loadView('ajax/_siege/service_comptabilite/etats/pdf/etat_fonds_maladies_verses', $page_data)->setPaper('a4', 'landscape');
        return $pdf->stream('FONDS MALADIES REGLES.pdf');
    }

    public function impression_etat_comptable(Request $req)
    {
        $all_model = new All_model();

        # DESERIALISATION DE L'OBJET RECUPERE
        $page_data['date_debut'] = $date_debut = unserialize(Session::get('date_debut'));
        $page_data['date_fin'] = $date_fin = unserialize(Session::get('date_fin'));
        $page_data['donnees'] = $donnees_resultat_etat_comptabilite = unserialize(Session::get('donnees_resultat_etat_comptabilite'));
        // var_dump($donnees_resultat_etat_comptabilite); exit;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_comptabilite/etats/pdf/entrees_sorties_globales', $page_data);
        return $pdf->stream('Entrées et sorties globales.pdf');
    }

    public function impression_recu_caisse(Request $req, $numenreg)
    {
        $all_model = new All_model();
        $page_data['numenreg'] = $numenreg;
        $page_data['donnees'] = $all_model->recherche_infos_recu_caisse($numenreg);
        $page_data['donnees_montant_recu'] = $all_model->recherche_infos_recu_groupe_caisse($numenreg);
        // var_dump($page_data['donnees_montant_recu']); exit;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_comptabilite/etats/pdf/recu_caisse', $page_data);
        return $pdf->stream('Reçu de caisse.pdf');
    }

    public function verifie_archivage_electronique(Request $req)
    {
        $all_model = new All_model();
        $page_data['numero_cheque'] = $numero_cheque = $req->input('numero_cheque');
        $page_data['banque'] = $banque = $req->input('banque');
        $page_data['reedition_cheq'] = $reedition_cheq = $req->input('reedition_cheq');
        $page_data['url_fichier'] = "";

        if($reedition_cheq == "oui")
        {
            # RECUPERATION DES DONNEES
            $donnees = $page_data['donnees'] = $all_model->verifie_archivage_electronique_reedition_cheq($numero_cheque);
            Session::put('reedition_cheq', serialize('oui'));
            Session::put('cheq_reedition', serialize($numero_cheque));
        }else
        {
            # RECUPERATION DES DONNEES
            $donnees = $page_data['donnees'] = $all_model->verifie_archivage_electronique($numero_cheque, $banque);
        }

        if(count($donnees) > 0)
        {
            $page_data['nom_fichier_archive'] = $nom_fichier_archive = $donnees[0]->libcourt.$numero_cheque;
            $page_data['url_fichier'] = get_archive_url($nom_fichier_archive);
        }else
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Aucune facture trouvée pour les informations fournies.">
            ';
            exit();
        }
        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/archivage/archiver_document/form_archivage_electronique', $page_data);
    }

    public function supprime_fichier_facture_archivee(Request $req)
    {
        $all_model = new All_model();
        $nom_fichier_archive = $req->input('nom_fichier_archive');
        $numero_cheque = $req->input('numero_cheque');
        $banque = $req->input('banque');

        # REPERTOIRE DES FICHIERS ARCHIVES (A calibrer pour attaquer les fichiers des archives en ligne)
        $fichier = "../archivage/".$nom_fichier_archive.'.jpeg';

        if(file_exists($fichier))
        {
            if (unlink($fichier))
            {
                # DESERIALISATION DES NUMEROS DE SINISTRE
                $numeros_reglement = unserialize(Session::get('numeros_reglement'));
                foreach($numeros_reglement as $value)
                {
                    $donnees = ['archive' => 0];
                    $all_model->update_ligne('recepsin', $donnees, 'numregle', $value);
                }
            }
        }
    }

    public function selectionne_client_du_commercial(Request $req)
    {
        $all_model = new All_model();
        $commercial = $req->input('commercial');
        $page_data['clients'] = $all_model->selectionne_client_du_commercial($commercial);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_comptabilite/commissions/client_du_commercial', $page_data);
    }

    public function enregistre_emprunt_document(Request $req)
    {
        $all_model = new All_model();
        $agent = $req->input('agent');
        $document_emprunte_selectionne = $req->input('document_emprunte_selectionne');
        $reference_document = $req->input('reference_document');
        $date_emprunt = $req->input('date_emprunt');
        $delai_emprunt = $req->input('delai_emprunt');
        $date_retour = $req->input('date_retour');

        $donnees = [
                    'iddocdemande' => $reference_document,
                    'type_doc_emp' => $document_emprunte_selectionne,
                    'agentdemandeur' => $agent,
                    'delai_emprunt' => $delai_emprunt,
                    'date_emprunt' => $date_emprunt,
                    'date_retour_prevu' => $date_retour
                    ];
        $all_model->add_ligne('emprunt_doc', $donnees);
    }

    public function genere_numero_liasse(Request $req)
    {
        $all_model = new All_model();
        $code_type = $req->input('code_type');
        $infos_liasse = $all_model->get_max_liasse($code_type);

        if(count($infos_liasse) === 0)
        {
            switch ($code_type)
            {
                case "1":
                        $debut = 'CLINIQ' ;
                break; // ARRET DU SCRIPT
                case "2":
                        $debut = 'PROD' ;
                break; // ARRET DU SCRIPT
                case "3":
                        $debut = 'PHARMA' ;
                break; // ARRET DU SCRIPT
                default:
                break; // ARRET DU SCRIPT
            }

            $numcotrech = $debut.'0000001';
            $page_data['libelle_affiche'] = "AUCUNE LIASSE PRECEDENTE ? N° : ";
            $page_data['vide'] = 0;
        }
        else
        {
            $numcotrech = $infos_liasse[0]->numcot;
            $page_data['libelle_affiche'] = "VOULEZ-VOUS PASSEZ A UNE AUTRE LIASSE ? LE DERNIER NUMERO EST : " ;
            $page_data['vide'] = 1 ;
            $infos_lotrang = $all_model->get_table_where('lotrangement', 'numcot', $numcotrech);

            if(count($infos_lotrang) > 0)
            {
                $infos_casier = $all_model->get_table_where('casier', 'numcasier', $infos_lotrang[0]->numcasier);
                if(count($infos_casier) > 0)
                {
                    $infos_salle = $all_model->get_table_where('sallearchiv', 'numsal', $infos_casier[0]->numsal);
                    $page_data['numero_casier'] = $infos_casier[0]->numcasier;
                    $page_data['nom_casier'] = $infos_casier[0]->nomcasier;
                    $page_data['numero_salle'] = $infos_salle[0]->numsal;
                    $page_data['nom_salle'] = $infos_salle[0]->nomsal;
                }
            }
        }

        $page_data['numero_liasse'] = $numcotrech;

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/archivage/lot_rangement/page_numero_liasse', $page_data);
        // var_dump($page_data);
    }

    public function form_parametre_archivage(Request $req)
    {
        $all_model = new All_model();
        $page_data['form'] = $req->input('form');

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/archivage/parametrages_archivage/formulaires/form', $page_data);
    }

    //public function recherche_factures_a_archiver(Request $req)
    //{
     //   $all_model = new All_model();
    //    $date_creation = $req->input('date_creation');
    //    $page_data['salles'] = $all_model->get_table('archive_sallearchiv');
    //    $page_data['donnees'] = $all_model->factures_a_acrchiver($date_creation);

        # CHARGEMENT DE LA VUE
    //    return view('ajax/_siege/archivage/lot_rangement/tableau_donnees', $page_data);
    //}

    public function recherche_factures_a_archiver(Request $req)
    {
    $all_model = new All_model();
    $date_debut = $req->input('date_debut');
    $date_fin = $req->input('date_fin');
    $prestataire = $req->input('prestataire');
    $page_data['salles'] = $all_model->get_table('archive_sallearchiv');
    $page_data['donnees'] = $all_model->factures_a_archiver_periode_presta($date_debut, $date_fin, $prestataire);

    # CHARGEMENT DE LA VUE
    return view('ajax/_siege/archivage/lot_rangement/tableau_donnees', $page_data);
    }

    public function recherche_param_archive(Request $req)
    {
        $all_model = new All_model();
        $param = $req->input('param');

        if($param == 'epi')
        {
            $salle_archive = $req->input('salle_archive');
            $epi = $all_model->get_table_where('archive_epis', 'salle', $salle_archive);
            echo '<option value="0">Sélectionnez</option>';
            foreach($epi as $value)
            {
                echo '<option value="'.$value->id.'">'.$value->libelle.'</option>';
            }
        }

        if($param == 'travee')
        {
            $epi_salle = $req->input('epi_salle');
            $epi = $all_model->get_table_where('archive_travees', 'epi', $epi_salle);
            echo '<option value="0">Sélectionnez</option>';
            foreach($epi as $value)
            {
                echo '<option value="'.$value->id.'">'.$value->libelle.'</option>';
            }
        }

        if($param == 'casier')
        {
            $travee_salle = $req->input('travee_salle');
            $epi = $all_model->get_table_where('archive_casier', 'travee', $travee_salle);
            echo '<option value="0">Sélectionnez</option>';
            foreach($epi as $value)
            {
                echo '<option value="'.$value->id.'">'.$value->libelle.'</option>';
            }
        }

        if($param == 'rayon')
        {
            $casier_salle = $req->input('casier_salle');
            $epi = $all_model->get_table_where('archive_rayon', 'casier', $casier_salle);
            echo '<option value="0">Sélectionnez</option>';
            foreach($epi as $value)
            {
                echo '<option value="'.$value->id.'">'.$value->libelle.'</option>';
            }
        }
    }

        public function enregistre_parametre_archive(Request $req)
    {
        $all_model = new All_model();
        $form = $req->input('form');

        if($form == 'gestion_salles_archives')
        {
            $libelle = $req->input('libelle');
            $localisation = $req->input('localisation');
            $idSalle = $req->input('id_salle');

            if($libelle == '')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le libellé est obligatoire.">
                ';
                exit();
            }

            if($localisation == '')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="La localisation est obligatoire.">
                ';
                exit();
            }

            $donnees = [
                        'nomsal' => $libelle,
                        'lieu' => $localisation
                        ];
            if($idSalle && $idSalle != ''){
                $all_model->update_ligne('archive_sallearchiv', $donnees, 'numsal', $idSalle);
            }else{
                $all_model->add_ligne('archive_sallearchiv', $donnees);
            }
        }

        if($form == 'gestion_epi')
        {
            $libelle = $req->input('libelle');
            $salle = $req->input('salle');
            $idEpi = $req->input('id_epi');

            if($libelle == '')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le libellé est obligatoire.">
                ';
                exit();
            }

            if($salle == '0')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="La salle est obligatoire.">
                ';
                exit();
            }

            $donnees = [
                        'libelle' => $libelle,
                        'salle' => $salle
                        ];
            if($idEpi && $idEpi != ''){
                $all_model->update_ligne('archive_epis', $donnees, 'id', $idEpi);
            }else{
                $all_model->add_ligne('archive_epis', $donnees);
            }
        }

        if($form == 'gestion_travees')
        {
            $libelle = $req->input('libelle');
            $epi = $req->input('epi');
            $idTravee = $req->input('id_travee');

            if($libelle == '')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le libellé est obligatoire.">
                ';
                exit();
            }

            if($epi == '0')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="L\'épi est obligatoire.">
                ';
                exit();
            }

            $donnees = [
                        'libelle' => $libelle,
                        'epi' => $epi
                        ];
            if($idTravee && $idTravee != ''){
                $all_model->update_ligne('archive_travees', $donnees, 'id', $idTravee);
            }else{
                $all_model->add_ligne('archive_travees', $donnees);
            }
        }

        if($form == 'gestion_casiers')
        {
            $libelle = $req->input('libelle');
            $travee = $req->input('travee');
            $idCasier = $req->input('id_casier');

            if($libelle == '')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le libellé est obligatoire.">
                ';
                exit();
            }

            if($travee == '0')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="La travée est obligatoire.">
                ';
                exit();
            }

            $donnees = [
                        'libelle' => $libelle,
                        'travee' => $travee
                        ];
            if($idCasier && $idCasier != ''){
                $all_model->update_ligne('archive_casier', $donnees, 'id', $idCasier);
            }else{
                $all_model->add_ligne('archive_casier', $donnees);
            }
        }

        if($form == 'gestion_rayons')
        {
            $libelle = $req->input('libelle');
            $casier = $req->input('casier');
            $idRayon = $req->input('id_rayon');

            if($libelle == '')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le libellé est obligatoire.">
                ';
                exit();
            }

            if($casier == '0')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le casier est obligatoire.">
                ';
                exit();
            }

            $donnees = [
                        'libelle' => $libelle,
                        'casier' => $casier
                        ];
            if($idRayon && $idRayon != ''){
                $all_model->update_ligne('archive_rayon', $donnees, 'id', $idRayon);
            }else{
                $all_model->add_ligne('archive_rayon', $donnees);
            }
        }


        if($form == 'recherche')
        {
            $numcheq_recherche = $req->input('numcheq_recherche');
            $date_remise_recherche = $req->input('date_remise_recherche');
            $page_data['nom_fichier_archive'] = '';

            if($numcheq_recherche != "")
            {
                // RECHERCHE AVEC LE NUMERO DE CHEQUE
                $page_data['donnees'] = $donnees = $all_model->recherche_salle_archive('numcheq', $numcheq_recherche);

                if(count($donnees) === 0)
                {
                    $page_data['nom_fichier_archive'] = "";
                }else
                {
                    $page_data['nom_fichier_archive'] = $donnees[0]->libcourt.$numcheq_recherche;
                }
            }

            if($date_remise_recherche != "")
            {
                // RECHERCHE AVEC LA DATE DE REMISE
                $page_data['nom_fichier_archive'] = '';
                $page_data['type_recherche'] = 'par_date_remise';
                $page_data['donnees'] = $all_model->recherche_salle_archive('date_remise', $date_remise_recherche);
            }

            # CHARGEMENT DE LA VUE
            return view('ajax/_siege/archivage/lot_rangement/resultat_recherche', $page_data);
        }

        if($form == 'creation_agence_optique')
        {
            $opticien = $req->input('opticien');
            $commune = $req->input('commune');
            $quartier = $req->input('quartier');

            if($opticien == '0')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="L\'opticien est obligatoire.">
                ';
                exit();
            }

            if($commune == '0')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="La commune est obligatoire.">
                ';
                exit();
            }

            if($quartier == '')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le quartier est obligatoire.">
                ';
                exit();
            }

            $donnees = [
                        'codpresta' => $opticien,
                        'commune' => $commune,
                        'quartier' => $quartier,
                        'plafond' => 500000
                        ];
            $all_model->add_ligne('presta_sous_presta_optique', $donnees);
        }
        if($form == 'annuler_duplicata')
        {
            $ancien_matricule = $req->input('ancien_matricule');
            if($ancien_matricule == '')
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Saisissez l\'ancien matricule svp.">
                ';
                exit();
            }

            // RECHERCHE DES INFOS
            $infos = $all_model->get_table_where('adherent', 'matricule', $ancien_matricule);
            if(count($infos) > 0)
            {
                if($infos[0]->retire == 1)
                {
                    $duplicatas = $all_model->duplicatas($infos[0]->numfam, $infos[0]->nomassure, $infos[0]->datenais, $infos[0]->matricule);
                    $nombre_duplicata = count($duplicatas);
                    if($nombre_duplicata > 0)
                    {
                        if($nombre_duplicata === 1)
                        {
                            // Annulation du retrait
                            $donnees = [
                                            'retire' => 0,
                                            'cartedesactive' => 0,
                                            'suspendu' => 0,
                                            'datret' => NULL,
                                            'motif_retrait' => NULL,
                                            'motif_suspension' => NULL,
                                            'datesuspend' => NULL,
                                            'datecartedesactive' => NULL
                                        ];
                            $all_model->update_ligne('adherent', $donnees, 'matricule', $infos[0]->matricule);

                            # UPDATE DANS TOUTES LES TABLES
                            $donnees_changement_matricule = ['matricule' => $infos[0]->matricule];

                            // Remplacer l'ancien matricule par le nouveau dans   BON
                            $all_model->update_ligne('bon', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   BONDANALYSE
                            $all_model->update_ligne('bondanalyse', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   DEMANDEPRISCHAR
                            $all_model->update_ligne('demandeprischar', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   DECOMPT
                            $all_model->update_ligne('decompt', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   MEDICSERVIS
                            $all_model->update_ligne('medicservis', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   SOIN
                            $all_model->update_ligne('soin', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   SOIN_PHARMA
                            $all_model->update_ligne('soin_pharma', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   CODEVALDEMANDE
                            $all_model->update_ligne('codevaldemande', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   DENTAIRE
                            $all_model->update_ligne('dentaire', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   DETAIL_DENTAIRE
                            $all_model->update_ligne('detaildentaire', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   DEMANDE_OPTHAMO
                            $all_model->update_ligne('demande_ophtamo', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   GESTIONBON
                            $all_model->update_ligne('gestionbon', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   PRISCHAR
                            $all_model->update_ligne('prischar', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   DENTTEMP
                            $all_model->update_ligne('denttemp', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   EQUIVAL
                            $all_model->update_ligne('equival', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   MEMOIRETEMP4
                            $all_model->update_ligne('memoiretemp4', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   PATHO_DECLARE
                            $all_model->update_ligne('patho_declare', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   ENCAISSEMENT
                            $all_model->update_ligne('encaissement', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Remplacer l'ancien matricule par le nouveau dans   BULLETIN
                            $all_model->update_ligne('bulletin', $donnees_changement_matricule, 'matricule', $duplicatas[0]->matricule);

                            // Suppression du dernier matricule dans la table adhérent
                            $all_model->delete_ligne('adherent', 'matricule', $duplicatas[0]->matricule);
                        }else
                        {
                            echo '
                                <input type="hidden" id="status" value="erreur">
                                <input type="hidden" id="message" value="Après le matricule que vous avez fourni, le nombre de duplicata(s) généré(s) est de '.$nombre_duplicata.'.<br>Impossible donc de revenir directemment au matricule fourni.<br>Nombre de saut en arrière autorisé : 1.">
                            ';
                            exit();
                        }
                    }else
                    {
                        echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="message" value="Il semble que le matricule fourni soit un duplicata.">
                        ';
                        exit();
                    }
                }else
                {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Le matricule que vous avez fourni n\'est pas rétiré.">
                    ';
                    exit();
                }
            }else
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Aucune correspondance trouvée.">
                ';
                exit();
            }
        }
    }

    public function enregistrer_rangement(Request $req)
    {
        $all_model = new All_model();

        $salle_archive = $req->input('salle_archive');
        $epi_salle = $req->input('epi_salle');
        $travee_salle = $req->input('travee_salle');
        $casier_salle = $req->input('casier_salle');
        $rayon_salle = $req->input('rayon_salle');
        $numero_rangement = $req->input('numero_rangement');
        $action = $req->input('action');

        if($action == 'modification')
        {
            $donnees_maj = $donnees = [
                                        'salle' => $salle_archive,
                                        'epi' => $epi_salle,
                                        'travee' => $travee_salle,
                                        'casier' => $casier_salle,
                                        'rayon' => $rayon_salle,
                                        'date_enregistrement' => dateheure(3)
                                        ];
            $all_model->update_ligne('archive_rangement_en_salle', $donnees_maj, 'id', $numero_rangement);
        }else
        {
            // enregistrer dans la table : archive_rangement_en_salle
            $donnees = [
                        'salle' => $salle_archive,
                        'epi' => $epi_salle,
                        'travee' => $travee_salle,
                        'casier' => $casier_salle,
                        'rayon' => $rayon_salle,
                        'date_remise_cheque' => Session::get('date_remise_cheque_archive'),
                        'date_enregistrement' => dateheure(3)
                        ];
            $id_rangement = $all_model->add_ligne_with_return_id('archive_rangement_en_salle', $donnees);

            // DONNES FACTURES
            $donnees_factures = Session::get('facture_a_ranger_en_salle');
            foreach($donnees_factures as $value)
            {
                $donnees_maj = ['rangement' => 1, 'numero_rangement' => $id_rangement];
                $all_model->update_ligne('reglement', $donnees_maj, 'numregle', $value->numregle);
            }
        }

        Session::forget('donnees_factures');
        Session::forget('date_remise_cheque_archive');
    }

    public function recherche_factures_a_regler(Request $req)
    {
        $all_model = new All_model();

        $decoup = explode('|', (string) $req->input('prestataire'));
        $codpresta = trim($decoup[0] ?? '');
        if ($codpresta === '' || $codpresta === '0') {
            return response()->json(['message' => 'Sélectionnez un prestataire.'], 422);
        }

        $presta = DB::table('presta')->where('codpresta', $codpresta)->first(['codpresta', 'nompresta', 'libelcheq', 'adresse']);
        if (!$presta) {
            return response()->json(['message' => 'Prestataire introuvable.'], 404);
        }

        if ($codpresta === RemboursementIndividuel::CODPRESTA) {
            return response()->json(['message' => 'Les remboursements individuels se paient dans la page « Remboursement individuel » (onglet Suivi, dossiers à payer).'], 422);
        }

        # (ancien contrôle de caisse SINDIV, conservé pour mémoire)
        if ($codpresta == 'SINDIV') {
            if (session()->get('userdata')['user_profil'] != '6') {
                return response()->json(['message' => 'Cette opération doit s\'effectuer avec un compte qui a le profil de la comptabilité.'], 403);
            }
            $dernieres_operations = $all_model->derniere_ouverture_fermeture_caisse();
            if ((count($dernieres_operations) > 0) && ($dernieres_operations[0]->datecaisse != date('Y-m-d'))) {
                return response()->json(['message' => 'La caisse n\'est pas encore ouverte pour aujourd\'hui. Veuillez procéder à son ouverture d\'abord.'], 409);
            }
        }

        $mois = (string) $req->input('mois_conso');
        $annee = (string) $req->input('annee_conso');
        $periode = (preg_match('/^\d{2}$/', $mois) && $mois !== '00' && preg_match('/^\d{4}$/', $annee)) ? $annee.'-'.$mois : null;
        $compagnie = (string) $req->input('compagnie');
        $compagnie = ($compagnie !== '' && $compagnie !== '0') ? $compagnie : null;

        # MISE EN SESSION (lu par le traitement historique SINDIV)
        Session::put('codpresta_reglement', serialize($codpresta));
        Session::put('nompresta', serialize($presta->nompresta));
        Session::forget(['numeros_reglement', 'tableau_fusionne_des_donnees']);

        $page_data['codpresta'] = $codpresta;
        $page_data['nompresta'] = $presta->nompresta;
        $page_data['libelcheq'] = $presta->libelcheq ?: $presta->nompresta;
        $page_data['adresse'] = $presta->adresse;
        $page_data['periode'] = $periode;
        $page_data['libelle_compagnie'] = $compagnie ? (DB::table('compagnie')->where('codcomp', $compagnie)->value('libcomp') ?: $compagnie) : null;
        $page_data['reglements'] = (new ReglementFactures())->reglements_a_payer($codpresta, $periode, $compagnie);

        return view('ajax/_siege/service_reglement/reglement_facture/resultat_recherche_factures_a_regler', $page_data);
    }

    public function ajoute_reglement_pour_paiement(Request $req)
    {
        $codpresta = unserialize(Session::get('codpresta_reglement', serialize('')));
        $numeros = array_values(array_unique(array_filter(array_map(
            fn ($v) => trim(explode('|', (string) $v)[0]),
            (array) $req->input('numeros_reglement', [])
        ))));

        if ($codpresta === '' || !$numeros) {
            return response()->json(['message' => 'Sélectionnez au moins un règlement à payer.'], 422);
        }

        $service = new ReglementFactures();
        $lignes = $service->lignes_des_reglements($numeros);
        if ($lignes->isEmpty() || $lignes->contains(fn ($l) => (string) $l->codpresta !== (string) $codpresta)) {
            return response()->json(['message' => 'Ces règlements n\'appartiennent pas au prestataire recherché. Relancez la recherche.'], 422);
        }

        $deja_payes = DB::table('reglement')->whereIn('numregle', $numeros)->where('regler', 1)->pluck('numregle');
        if ($deja_payes->isNotEmpty()) {
            return response()->json(['message' => 'Déjà payé : '.$deja_payes->implode(', ').'. Relancez la recherche.'], 409);
        }

        $presta = DB::table('presta')->where('codpresta', $codpresta)->first(['nompresta', 'libelcheq', 'adresse']);
        $groupes = $lignes->groupBy('numregle');

        # MISE EN SESSION (traitement historique SINDIV : valider_reglement)
        $numeros_reglement = $groupes->map(fn ($g, $numregle) => $numregle.'|'.(int) $g->sum('montpaye'))->values()->all();
        $tableau_fusionne_des_donnees = $groupes->map(fn ($g) => $g->all())->values()->all();
        Session::put('numeros_reglement', serialize($numeros_reglement));
        Session::put('tableau_fusionne_des_donnees', serialize($tableau_fusionne_des_donnees));

        $page_data['codpresta'] = $codpresta;
        $page_data['nompresta'] = $presta->nompresta ?? '';
        $page_data['libelcheq'] = ($presta->libelcheq ?? '') ?: ($presta->nompresta ?? '');
        $page_data['adresse'] = $presta->adresse ?? '';
        $page_data['groupes'] = $groupes;
        $page_data['numeros'] = $groupes->keys()->all();
        $page_data['total_depose'] = (int) $lignes->sum('montdepot');
        $page_data['total_paye'] = (int) $lignes->sum('montpaye');
        $page_data['total_rejet'] = (int) $lignes->sum('montrejet');
        $page_data['banques'] = DB::table('banque')->orderBy('libbanq')->get(['codbanq', 'libbanq']);
        $page_data['procurations'] = DB::table('procuration')->where('codpresta', $codpresta)->where('valide', '1')->get(['nomproc', 'cni']);
        $page_data['modes'] = ReglementFactures::MODES;
        $page_data['operateurs'] = ReglementFactures::OPERATEURS;
        $page_data['remboursement_individuel'] = $codpresta === 'SINDIV';

        return view('ajax/_siege/service_reglement/reglement_facture/resultat_details_factures_a_regler', $page_data);
    }

    /** Paiement des règlements choisis par chèque, virement ou mobile money (hors remboursement individuel). */
    public function enregistrer_paiement_reglement(Request $req)
    {
        $codpresta = unserialize(Session::get('codpresta_reglement', serialize('')));
        if ($codpresta === '') {
            return response()->json(['message' => 'Session expirée : relancez la recherche.'], 419);
        }
        if ($codpresta === 'SINDIV') {
            return response()->json(['message' => 'Le remboursement individuel passe par la caisse.'], 422);
        }

        try {
            $resultat = (new ReglementFactures())->payer(
                $codpresta,
                (array) $req->input('numeros', []),
                $req->only(['mode', 'reference', 'codbanq', 'operateur', 'telephone', 'mandate', 'date_paiement']),
                (string) (session()->get('userdata')['user_name'] ?? '')
            );
        } catch (ErreurFacturation $e) {
            return response()->json(['message' => $e->getMessage()], $e->statut());
        }

        Session::forget(['numeros_reglement', 'tableau_fusionne_des_donnees']);

        return response()->json([
            'message'       => 'Règlement enregistré.',
            'lot'           => $resultat->lot,
            'mode'          => $resultat->mode,
            'libelle_mode'  => ReglementFactures::MODES[$resultat->mode]['libelle'],
            'montant'       => $resultat->montant,
            'numeros'       => $resultat->numeros,
            'bordereau_url' => url('imprimer_bordereau_paiement/'.$resultat->lot),
            'cheque_url'    => $resultat->mode === 'cheque'
                ? url('impression_cheques/'.$codpresta.'/'.$resultat->codbanq.'/'.$resultat->date.'/'.$resultat->montant)
                : null,
        ]);
    }

    /** Bordereau de règlement d'une opération de paiement (chèque, virement ou mobile money). */
    public function imprimer_bordereau_paiement(Request $req, $lot)
    {
        try {
            $page_data = (new ReglementFactures())->donnees_bordereau((string) $lot);
        } catch (ErreurFacturation $e) {
            abort($e->statut(), $e->getMessage());
        }

        $pdf = PDF::loadView('ajax/_siege/service_reglement/impressions/etat_bordereau_reglement_facture', $page_data);
        return $pdf->stream('Etat du bordereau de reglement.pdf');
    }

    public function valider_reglement(Request $req)
    {
        $all_model = new All_model();
        $banque = $req->input('banque');
        $mandate = $req->input('mandate') ?? "";
        $numero_cheque = $req->input('numero_cheque');
        $date_remboursement = $req->input('date_remboursement');
        $nap = $req->input('nap');
        $libelcheq = $req->input('libelcheq');

        # DESERIALISATION DU CODPRESTA ET DES NUMEROS DE REGLEMENT
        $numeros_reglement = unserialize(Session::get('numeros_reglement'));
        $codpresta_reglement = unserialize(Session::get('codpresta_reglement'));
        $tableau_fusionne_des_donnees = unserialize(Session::get('tableau_fusionne_des_donnees'));

        # S'IL S'AGIT D'UN REMBOURSEMENT INDIVIDUEL
        if($codpresta_reglement == "SINDIV")
		{
            $numcheq = generer_numcheq();
            foreach($tableau_fusionne_des_donnees as $value0)
            {
                foreach($value0 as $value)
                {
                    $nomcli = $value->nomcli;
                    $numcli = $value->numcli;
                    $montpaye = $value->montpaye;

                    # ENREGISTREMENT DANS ENCAISSEMENT
                    $numencaiss = generer_code_encaissement('encaissement', 'numencais', 'RE', 6);
                    $numenreg = generer_code_encaissement('encaissement', 'numenreg', 'E', 7);
                    $donnees_encaissement = [
                                            'numencais' => $numencaiss,
                                            'typencais' => '1',
                                            'libel' => 'REMBOUSEMENT INDIVIDUEL',
                                            'mtpreleve' => $montpaye,
                                            'datenregistre' => dateheure(3),
                                            'datexe' => dateheure(3),
                                            'etatanul' => '0',
                                            'numenreg' => $numenreg,
                                            'ndest' => $nomcli,
                                            'codoper' => '32',
                                            'numcli' => $numcli,
                                            'codbanq' => $banque,
                                            'codbranche' => '1',
                                            'typeprel' => '2'
                                            ];
                    $all_model->add_ligne('encaissement', $donnees_encaissement);

                    # ENREGISTREMENT DANS ORDRE_RECU_COMPTA
                    $donnees = [
                                'numenreg' => $numenreg,
                                'datetirage' => dateheure(3)." ".dateheure(5),
                                'action' => 'sortie',
                                'login' => session()->get('userdata')['user_name']
                                ];
                    $all_model->add_ligne('ordre_recu_compta', $donnees);
                }
            }

            foreach($numeros_reglement as $value)
            {
                $numregle = explode('|', $value)[0];
                $montpaye = explode('|', $value)[1];

                # MAJ DANS REGLEMENT
                $donnees_reglement = [
                                        'montregle' => $montpaye,
                                        'datecheq' => dateheure(3),
                                        'numcheq' => $numero_cheque,
                                        'regler' => '1',
                                        'codbanq' => $banque,
                                        'cni' => $mandate
                                    ];
                $all_model->update_ligne('reglement', $donnees_reglement, 'numregle' , $numregle);
            }

            # ENVOI DU MESSAGE
            $sms = "REMBOURSEMENT INDIVIDUEL : ".number_format($nap, 0, ',', '.')." F.CFA.";
            #envoyer_sms_indice('0707696592', $sms, 2);

            # LES OPERATIONS DE LA JOURNEE
            $lignes = "";
            $les_operations_encaissement_de_la_journee = $all_model->les_operations_encaissement_de_la_journee(dateheure(3));
            $total_entree = 0;
            $total_sortie = 0;
            foreach($les_operations_encaissement_de_la_journee as $value)
            {
                if($value->action == 'enc'){$montant_entree = number_format($value->mtpreleve, 0, ',', '.'); $total_entree = $total_entree + $value->mtpreleve; $montant_sortie = "";}
                if($value->action == 'sortie'){$montant_entree = ""; $montant_sortie = number_format($value->mtpreleve, 0, ',', '.'); $total_sortie = $total_sortie + $value->mtpreleve;;}
                if($montant_entree == ""){}else{$montant_entree = "+".$montant_entree;}
                if($montant_sortie == ""){}else{$montant_sortie = "-".$montant_sortie;}

                $lignes = $lignes. "<tr style='font-size: 10pt;'>
                                        <td>".$value->libel." / ".$value->ndest."</td>
                                        <td><span style='color: green;'><strong>".$montant_entree."</strong></span></td>
                                        <td><span style='color: red;'><strong>".$montant_sortie."</strong></span></td>
                                    </tr>";
            }

            # EMAIL
            $_SESSION['objet'] = "SOGEMAD : NOUVELLE OPERATION DE CAISSE";
            $contenu = [
                        'title' => '',
                        'body' => "
                        <br>
                        <span style='font-size: 12pt;'>
                            <strong>REGLEMENT DE REMBOURSEMENT INDIVIDUEL : ".number_format($nap, 0, ',', '.')." F.CFA</strong>, le ".date_fr(dateheure(3))." à ".dateheure(5).".
                        </span><br><br>
                        <span style='font-size: 12pt;'>Ci-dessous toutes les opérations de la journée :</span>
                        <table border='1' style='font-size: 12pt; width: 100%; border-collapse: collapse; border-radius: 5px;'>
                            <tr style='font-size: 12pt; background: #031a47; color: white;'>
                                <td>OPERATIONS</td>
                                <td>ENTREES (F.CFA)</td>
                                <td>SORTIES (F.CFA)</td>
                            </tr>
                            ".$lignes."
                            <tr style='font-size: 13pt;'>
                                <td><span style='font-weight: bold;'>TOTAUX</td>
                                <td><span style='color: green; font-weight: bold;'><strong>+".number_format($total_entree, 0, ',', '.')."</strong></span></td>
                                <td><span style='color: red; font-weight: bold;'><strong>-".number_format($total_sortie, 0, ',', '.')."</strong></span></td>
                            </tr>
                            <tr style='font-size: 13pt; background: #031a47; color: white;'>
                                <td>BILAN DES OPERATIONS</td>
                                <td colspan='2'><center>".number_format($total_entree - $total_sortie, 0, ',', '.')." F.CFA</center></td>
                            </tr>
                        </table>
                        <br>
                        -----
                        <br>
                        <div style='color: #073460; font-size: 8pt;'>
                            Cet e-mail est envoyé de manière automatique. Il n'est donc pas possible d'y répondre en retour.</a>
                        </div>"
                        ];
            \Mail::to("lukdio@caresogemad.net")->send(new \App\Mail\ContactMail($contenu));
            \Mail::to("noreply@sogemadgestion.com")->send(new \App\Mail\ContactMail($contenu));
        }else
        {
            # VERIFICATION DU NUMERO DE CHEQUE
            $verif_numcheq = $all_model->verifie_existance_cheque_banque($numero_cheque, $banque);
            if(count($verif_numcheq) > 0)
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Désolé ce numéro de chèque existe déjà dans la base de données.<br>Veuillez y ajouter un surfixe pour permettre l\'enregistrement.">
                ';
                exit();
            }

            $total_paye = 0;
            foreach($numeros_reglement as $value)
            {
                $numregle = explode('|', $value)[0];
                $montpaye = explode('|', $value)[1];

                # MAJ DANS REGLEMENT
                $donnees_reglement = [
                                        'montregle' => $montpaye,
                                        'datecheq' => dateheure(3),
                                        'numcheq' => $numero_cheque,
                                        'regler' => '1',
                                        'codbanq' => $banque,
                                        'cni' => $mandate
                                    ];
                $all_model->update_ligne('reglement', $donnees_reglement, 'numregle' , $numregle);
                $total_paye += $montpaye;
            }
            echo '
                    <input type="hidden" id="numero_cheque" value="'.$numero_cheque.'">
                    <input type="hidden" id="codpresta_reglement" value="'.$codpresta_reglement.'">
                    <input type="hidden" id="banque_reglement" value="'.$banque.'">
                    <input type="hidden" id="date_reglement" value="'.dateheure(3).'">
                    <input type="hidden" id="montpaye_reglement" value="'.$total_paye.'">
                ';
        }
    }

    public function imprimer_bordereau_reglement(Request $req, $num_cheque, $codbanq)
    {
        $all_model = new All_model();
        $page_data['num_cheque'] = $num_cheque;
        // $nompresta = $page_data['nompresta'] = unserialize(Session::get('nompresta'));
        $page_data['nompresta'] = $all_model->recherche_nompresta_numcheq($num_cheque, $codbanq);

        // if(!$nompresta)
        // {
        //     $page_data['nompresta'] = $all_model->recherche_nompresta_numcheq($num_cheque);
        // }

        $tableau_fusionne_des_donnees = $page_data['tableau_fusionne_des_donnees'] = unserialize(Session::get('tableau_fusionne_des_donnees'));
        $tableau_fusionne_des_donnees = [];
        // var_dump($tableau_fusionne_des_donnees); exit;
        if(!$tableau_fusionne_des_donnees)
        {
            // $numeros_reglement = $all_model->get_table_where('reglement', 'numcheq', $num_cheque);
            $numeros_reglement = $all_model->verifie_existance_cheque_banque($num_cheque, $codbanq);
            if(count($numeros_reglement) > 0)
            {
                foreach($numeros_reglement as $value)
                {
                    $numregle = $value->numregle;
                    $tableau_fusionne_des_donnees[] = $all_model->les_factures_du_reglement($numregle);
                }
            }
        }
        $page_data['tableau_fusionne_des_donnees'] = $tableau_fusionne_des_donnees;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_reglement/impressions/etat_bordereau_reglement_facture', $page_data);
        return $pdf->stream('Etat du bordereau de reglement.pdf');
    }

    public function recherche_informations_remise_cheque(Request $req)
    {
        $all_model = new All_model();
        $page_data['numero_cheque'] = $numero_cheque = $req->input('numero_cheque');
        $page_data['ancienne_banque'] = $banque = $req->input('banque');

        # VERIFICATION DU NIVEAU DE TRAITEMENT
        $verif = $all_model->verif_niveau_traitement_facture_remise($numero_cheque, $banque);
        if(count($verif) > 0)
        {
            $page_data['banque'] = $all_model->get_table('banque');
            if($verif[0]->archive == 1)
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Factures déjà reglées, remises et archivées. Modifications non autorisées.">
                ';
                exit();
            }

            if($verif[0]->regler == 0)
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Cette factures n\'a pas encore été réglée, impossible d\'effectuer une remise de chèque.">
                ';
                exit();
            }

            $page_data['codpresta'] = $codpresta = $verif[0]->codpresta;
            $page_data['infos_remise_cheque'] = $infos_remise_cheque = $all_model->infos_remise_cheque($numero_cheque, $banque);

            $suite_req = " AND procuration.codpresta = '$codpresta' AND valide = '1' ";
            $page_data['procuration'] = $all_model->les_mandates_du_prestataire($suite_req);

            # CHARGEMENT DE LA VUE
            return view('ajax/_siege/service_reglement/remise_cheque/resultat_form_remise_cheque', $page_data);
        }else
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Ce numéro de chèque n\'appartient à aucun règlement sur cette banque dans le système.">
                ';
                exit();
        }
    }

    public function effectuer_remise_cheque(Request $req)
    {
        $all_model = new All_model();
        $num_cheque = $req->input('num_cheque');
        $num_cheque_modif = $req->input('num_cheque_modif');
        $mandate = $req->input('mandate');
        $codpresta = $req->input('codpresta');
        $date_remise = $req->input('date_remise');
        $date_cheque = $req->input('date_cheque');
        $ancienne_banque = $req->input('ancienne_banque');
        $banque = $req->input('banque');
        $modification_juste = $req->input('modification_juste');

        if($modification_juste == 'oui')
        {
            $suite_req_update = " SET datecheq = '$date_cheque', numcheq = '$num_cheque', codbanq = '$banque' ";
        }else
        {
            $trim_cni = trim($mandate);
            $suite_req_update = " SET remise = '1', datecheq = '$date_cheque', numcheq = '$num_cheque', codbanq = '$banque', dateremise = '$date_remise', cni = '$trim_cni' ";
        }

        # MAJ DE LA TABLE REGLEMENT
        $all_model->applique_remise_cheque($suite_req_update, $num_cheque_modif, $ancienne_banque);
        // $all_model->update_ligne('reglement', $donnees, 'numcheq' , $num_cheque_modif);

        # SUPRRIMER LE PRESTATAIRE DE CEUX QUI ONT ETE ALERTES
        $all_model->delete_ligne('cheq_presta_dispo', 'codpresta', $codpresta);
    }

    public function rechercher_cheques_en_instance(Request $req)
    {
        $all_model = new All_model();
        $page_data['prestataire'] = $prestataire = $req->input('prestataire');
        $codpresta = $page_data['codpresta'] = explode('|', $prestataire)[0];
        $nompresta = $page_data['nompresta'] = explode('|', $prestataire)[1];
        $page_data['libelle_cheque'] = explode('|', $prestataire)[1];

        # VERIFICATION DU NIVEAU DE TRAITEMENT
        $page_data['cheques_en_instance'] = $cheques_en_instance = $all_model->cheque_en_instance($codpresta);
        // var_dump($cheques_en_instance); exit;

        if(count($cheques_en_instance) > 0)
        {
            # CHARGEMENT DE LA VUE
            return view('ajax/_siege/service_reglement/cheques_en_instance/resultat_cheque_en_instance', $page_data);
        }else
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Aucun chèque disponible pour '.$nompresta.'.">
                ';
                exit();
        }
    }

    public function alerter_le_prestataire_cheque_disponible(Request $req)
    {
        $all_model = new All_model();
        $codpresta = $req->input('codpresta');

        # VERIFICATION
        $info_alerte_effectuee = $all_model->get_table_where('cheq_presta_dispo', 'codpresta', $codpresta);
        if(count($info_alerte_effectuee) === 0)
        {
            $donnees = [
                        'codpresta' => $codpresta,
                        'nbre_cheq_dispo' => 1
                        ];
            $all_model->add_ligne('cheq_presta_dispo', $donnees);
        }else
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Ce prestataire est déjà alerté pour des chèques disponible.">
                ';
                exit();
        }
    }

    public function prestataires_deja_alertes_cheque_disponible(Request $req)
    {
        $all_model = new All_model();
        $page_data['prestataires_alertes'] = $all_model->prestataires_deja_alertes_cheque_disponible();

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_reglement/alerter_prestataire_cheque_disponible/liste_prestataires_alertes', $page_data);
    }
    public function recherche_informations_de_reedition_de_cheque(Request $req)
    {
        $all_model = new All_model();
        $numero_cheque_a_remplacer = $req->input('numero_cheque_a_remplacer');
        $banque = $req->input('banque');
        $page_data['donnees'] = $donnees = $all_model->informations_de_reedition_de_cheque($numero_cheque_a_remplacer, $banque);

        if(count($donnees) === 0)
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le numéro de chèque que vous avez saisi n\'existe pas parmi les chèques qui ont été remis au prestataire.">
                ';
            exit();
        }

        // LES DONNEES DU PRESTATAIRE
        $page_data['donnees_presta'] = $donnees_presta = $all_model->infos_presta_cheque($numero_cheque_a_remplacer, $banque);

        if(count($donnees_presta) === 0)
        {
            echo "<strong>Aucune correspondance trouvée.</strong>"; exit;
        }

        $codpresta = $donnees_presta[0]->codpresta ?? '';
        $suite_req = " AND procuration.codpresta = '$codpresta' AND valide = '1' ";
        $page_data['procuration'] = $all_model->les_mandates_du_prestataire($suite_req);

        $page_data['banques'] = $all_model->get_table('banque');
        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_reglement/cheques_reedites/form_reedition_cheque', $page_data);
    }
    public function enregistrer_reedition_cheque(Request $req)
    {
        $all_model = new All_model();
        $numcheq = $req->input('numcheq');
        $ancien_montant = $req->input('ancien_montant');
        $codpresta = $req->input('codpresta');
        $numero_nouveau_cheque = $req->input('numero_nouveau_cheque');
        $montant_nouveau_cheque = $req->input('montant_nouveau_cheque');
        $date_edition_nouveau_cheque = $req->input('date_edition_nouveau_cheque');
        $date_remise_nouveau_cheque = $req->input('date_remise_nouveau_cheque');
        $banque_nouveau_cheque = $req->input('banque_nouveau_cheque');
        $banque_ancien_cheque = $req->input('banque_ancien_cheque');
        $mandate_nouveau_cheque = $req->input('mandate_nouveau_cheque');
        $motif_reprise_cheque = $req->input('motif_reprise_cheque');

        # ENREGISTREMENT DANS LA TABLE cheques_reedites
        $donnees = [
                    'nouveau_cheque' => $numero_nouveau_cheque,
                    'ancien_cheque' => $numcheq,
                    'date_reedition' => $date_edition_nouveau_cheque,
                    'montant_initial' => $ancien_montant,
                    'montant_reedition' => $montant_nouveau_cheque,
                    'motif_reedition' => $motif_reprise_cheque,
                    'codpresta' => $codpresta,
                    'cheque_remis' => 1,
                    'date_remise' => $date_remise_nouveau_cheque,
                    'codbanq' => $banque_nouveau_cheque,
                    'cni' => $mandate_nouveau_cheque
                ];
        $all_model->add_ligne('cheques_reedites', $donnees);

        # MAJ DE LA TABLE reglement
        $suite_req_update = " SET cheque_reedidite = '1' ";
        $all_model->maj_cheq_reedite($suite_req_update, $numcheq, $banque_ancien_cheque);
    }

    public function afficher_la_liste_des_cheques_reedites(Request $req)
    {
        $all_model = new All_model();
        # RECHERCHE DES CHEQUES REEDITES
        $page_data['cheques_reedites'] = $all_model->liste_des_cheques_reedites();

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_reglement/cheques_reedites/tableau_cheques_reedites', $page_data);
    }

    public function ajoute_sinistre(Request $req)
    {
        $all_model = new All_model();
        if (trim((string) $req->input('codpresta')) === RemboursementIndividuel::CODPRESTA) {
            return '<input type="hidden" id="status" value="erreur"><input type="hidden" id="message" value="Les remboursements individuels se traitent dans la page « Remboursement individuel ».">';
        }

        $numero_reglement = $req->input('numero_reglement');
        $facture_complementaire = $req->input('facture_complementaire');
        $facture_prefinancee = $req->input('facture_prefinancee');
        $societe = $req->input('societe');
        $montant = $req->input('montant');
        $reference_facture = $req->input('reference_facture');
        $type_facture = $req->input('type_facture');
        $date_depot = $req->input('date_depot');
        $date_facture = $req->input('date_facture');
        $periode_conso = $req->input('periode_conso');
        $num_regle = $req->input('num_regle');
        $codpresta = $req->input('codpresta');
        $medecin = $req->input('medecin');

        # VERIFICATION DE L'EXISTANCE DE LA FACTURE
        $donnees_verif = $all_model->verifier_reception_existe($codpresta, $societe, $periode_conso, $facture_complementaire, $reference_facture);
        if(count($donnees_verif) > 0)
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Facture existante, impossible d\'enregistrer.">
                ';
            exit();
        }else
        {
            # AJOUT DANS LA TABLE recepsin
            $numrecep = generer_code('recepsin', 'numrecep', 'SI');
            $donnees = [
                        'numrecep' => $numrecep,
                        'datdep' => $date_depot,
                        'datcrea' => dateheure(3),
                        'refact' => $reference_facture,
                        'traite' => '0',
                        'archive' => '0',
                        'datfact' => $date_facture,
                        'numcli' => $societe,
                        'complement' => $facture_complementaire,
                        'typfact' => $type_facture,
                        'numregle' => $num_regle,
                        'codmed' => $medecin,
                        'codpresta' => $codpresta,
                        'prefinance' => $facture_prefinancee,
                        'periodconso' => $periode_conso,
                        'montdepot' => $montant,
                        'annee' => explode('-', $periode_conso)[0]
                        ];
            $all_model->add_ligne('recepsin', $donnees);
        }
    }

    public function recherche_factures_a_valider(Request $req)
    {
        $all_model = new All_model();
        $page_data['numregle'] = $numregle = $req->input('numregle') ?? "";

        # RECHERCHE DES SINISTRES
        $verif = $all_model->verif_niveau_traitement_facture($numregle);

        if(count($verif) > 0)
        {
            if(($verif[0]->archive == 1)||($verif[0]->remise == 1)||($verif[0]->regler == 1))
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Factures déjà traitées, modifications non autorisées.">
                ';
                exit();
            }
            $page_data['donnees'] = $all_model->factures_a_valider($numregle);
            // var_dump($page_data['donnees']); exit;
            return view('ajax/_siege/service_sinistre/valider_facture/resultat_recherche_factures_a_valider', $page_data);
        }else
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Numéro de règlement incorrect. Aucune facture trouvée sur ce numéro.">
            ';
            exit();
        }
    }

    public function imprime_bons_saisis_sur_le_sinistre(Request $req, $numrecep)
    {
        $all_model = new All_model();
        $page_data['numrecep'] = $numrecep;
        $page_data['donnees_des_bons_saisis_sur_le_sinistre'] = unserialize(Session::get('donnees_des_bons_saisis_sur_le_sinistre'));

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_sinistre/impressions/etat_des_bons_saisis_sur_le_sinistre', $page_data);
        return $pdf->stream('Etat des bons saisis sur le sinistre '.$numrecep.'.pdf');
    }

    public function valider_la_facture(Request $req)
    {
        $all_model = new All_model();
        $numrecep = $req->input('numrecep') ?? "";

        # FACTURE DU PORTAIL (NOUVEAU CIRCUIT) : CONTROLES + LIQUIDATION PAR BON
        if (DB::table('recepsin')->where('numrecep', $numrecep)->whereNotNull('id_facture')->exists()) {
            try {
                (new TraitementFacturesSinistre())->valider($numrecep, (string) (session()->get('userdata')['user_name'] ?? ''));
            } catch (ErreurFacturation $erreur) {
                return response()->json(['success' => false, 'message' => $erreur->getMessage()], $erreur->statut());
            }
            return 'ok';
        }

        # MAJ DE RECEPSIN
        $all_model->valider_facture($numrecep);
    }

    public function recherche_informations_quittance(Request $req)
    {
        $service = new QuittanceReglement();
        try {
            $quittance = $service->donnees((string) $req->input('numregle'));
        } catch (ErreurFacturation $e) {
            return response()->json(['message' => $e->getMessage()], $e->statut());
        }

        $page_data['q'] = $quittance;
        $page_data['numregle'] = $quittance->numregle;
        $page_data['bons'] = $service->bons($quittance->numregle);
        $page_data['dans_bordereau_paie'] = DB::table('tmpbordereau')->where('numregle', $quittance->numregle)->exists();
        $page_data['periode_libelle'] = $quittance->periodes->map(fn ($p) => libelle_periode($p))->implode(', ');

        return view('ajax/_siege/service_sinistre/edition_quittance_reglement/resultat_recherche_donnees_quittance', $page_data);
    }

    public function imprime_quittance_reglement(Request $req, $numregle)
    {
        $userdata = session()->get('userdata');
        if (!is_array($userdata) || (string) ($userdata['user_codpresta'] ?? '') !== '1') {
            abort(403, 'Quittance réservée aux agents du siège.');
        }

        $service = new QuittanceReglement();
        try {
            $quittance = $service->donnees((string) $numregle);
        } catch (ErreurFacturation $e) {
            abort($e->statut(), $e->getMessage());
        }

        $page_data['q'] = $quittance;
        $page_data['numregle'] = $quittance->numregle;
        $page_data['nomuser'] = $userdata['user_first_name'] ?? '';
        $page_data['duplicata'] = $quittance->deja_imprimee;

        @ini_set('memory_limit', '1024M');
        try {
            $pdf = PDF::loadView('ajax/_siege/service_sinistre/impressions/etat_quittance_de_reglement', $page_data);
            $sortie = $pdf->stream('Quittance de règlement '.$quittance->numregle.'.pdf');
        } catch (\Throwable $e) {
            \Log::error('imprime_quittance_reglement error', ['numregle' => $quittance->numregle, 'message' => $e->getMessage()]);
            return response('Erreur génération PDF', 500);
        }

        # MARQUER COMME IMPRIMEE (seulement si le PDF a pu être produit)
        $service->marquer_imprimee($quittance->numregle);

        return $sortie;
    }

    public function ajoute_medicament_declare(Request $req)
    {
        $all_model = new All_model();
        $medicaments_declares_ajout = $req->input('medicaments_declares_ajout');
        $matricule_beneficiaire_medicament_ajout = $req->input('matricule_beneficiaire_medicament_ajout');
        $decoup = explode(' | ', $medicaments_declares_ajout);

        # VERIFICATION 1
        $donnees_verif1 = $all_model->verifions_si_medicament_declare_deja_ajoute($matricule_beneficiaire_medicament_ajout, $decoup[0]);
        if(count($donnees_verif1) > 0)
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le produit que vous avez renseigné a déjà été déclaré pour ce matricule.">
                ';
            exit();
        }

        # VERIFICATION 2
        $donnees_verif2 = $all_model->get_table_where('pharmaprod', 'pr_code', $decoup[0]);
        if(count($donnees_verif2) === 0)
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le produit que vous avez renseigné est incorrectement saisi.<br>Videz le champ, ressaisissez et resélectionnez le produit concerné svp.">
                ';
            exit();
        }else
        {
            # AJOUT DANS LA TABLE medic_pathologie_declares
            $donnees = [
                        'medicament' => $decoup[0],
                        'matricule' => $matricule_beneficiaire_medicament_ajout,
                        'date_declare' => dateheure(3)
                        ];
            $all_model->add_ligne('medic_pathologie_declares', $donnees);
        }
    }

    public function ajoute_medicaments_interdits(Request $req)
    {
        $all_model = new All_model();
        $medicaments_interdits_ajout = $req->input('medicaments_interdits_ajout');
        $motif_interdiction_medicament = $req->input('motif_interdiction_medicament');

        $matricule_beneficiaire_medicament_ajout = $req->input('matricule_beneficiaire_medicament_ajout');
        $decoup = explode(' | ', $medicaments_interdits_ajout);

        # VERIFICATION 1
        $donnees_verif1 = $all_model->verifions_si_medicament_interdit_deja_ajoute($matricule_beneficiaire_medicament_ajout, $decoup[0]);
        if(count($donnees_verif1) > 0)
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le produit que vous avez renseigné a déjà été interdit à ce matricule.">
                ';
            exit();
        }

        # VERIFICATION 2
        $donnees_verif2 = $all_model->get_table_where('pharmaprod', 'pr_code', $decoup[0]);
        if(count($donnees_verif2) === 0)
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le produit que vous avez renseigné est incorrectement saisi.<br>Videz le champ, ressaisissez et resélectionnez le produit concerné svp.">
                ';
            exit();
        }else
        {
            # AJOUT DANS LA TABLE medic_pathologie_declares
            $donnees = [
                        'pr_code' => $decoup[0],
                        'matricule' => $matricule_beneficiaire_medicament_ajout,
                        'date_interdiction' => dateheure(3),
                        'motif_interdiction' => $motif_interdiction_medicament
                        ];
            $all_model->add_ligne('medicaments_interdits', $donnees);
        }
    }

    public function recherche_les_colonnes(Request $req)
    {
        $all_model = new All_model();
        $table = $req->input('table');

        $colonnes = $all_model->recherche_colonnes_de_la_table($table);
        echo '<option value="0">Colonne (Facultatif)</option>';
        foreach($colonnes as $value)
        {
            echo '<option value="'.$value->Field.'">'.$value->Field.'</option>';
        }
    }

    public function rechercher_valeur_dans_la_bd(Request $req)
    {
        $all_model = new All_model();
        $table = $req->input('table');
        $colonne = $req->input('colonne') ?? '';
        $valeur_a_rechercher = $req->input('valeur_a_rechercher');

        if($colonne)
        {
            $donnees = $page_data['donnees'] = $all_model->recherche_valeur_dans_la_table($table, $colonne, $valeur_a_rechercher);
            if(count($donnees) === 0)
            {
                echo '
                        <div class="alert alert-warning d-flex align-items-center" role="alert">
                            <span class="alert-icon text-warning me-2"><i class="ti ti-x ti-xs"></i></span>
                            <strong>Aucune correspondance trouvée.</strong>
                        </div>
                    ';
                exit();
            }
        }else
        {
            echo "pas de colonne";
            exit();
        }
        return view('ajax/php_my_admin/resultat_recherche', $page_data);
        exit;
    }

    public function affiche_genere_fichier_prelevement(Request $req)
    {
        $all_model = new All_model();
        $banque = $req->input('banque');
        $moisPrelevement = $page_data['moisPrelevement'] = $req->input('mois_prelevement') ?? '';
        $dateExecution = $page_data['dateExecution'] = $req->input('date_execution');
        $dateRemise = $page_data['dateRemise'] = $req->input('mois_remise') ?? '';

        $infos_banque = $page_data['infos_banque'] = $all_model->get_table_where("banque","codbanq", $banque);
        $donnees_prelevement_aller = $page_data['donnees_prelevement_aller'] = $all_model->recherche_donnees_prelevement_aller($banque);

         # SERIALISATION DES DONNEES ET MISE EN SESSION
         Session::put('infos_banque', serialize($infos_banque));
         Session::put('donnees_prelevement_aller', serialize($donnees_prelevement_aller));

        return view('ajax/_siege/service_comptabilite/prelevements/_aller/resultat_recherche', $page_data);
    }

    public function imprime_fichier_aller_prelevement(Request $req)
    {
        # DESERIALISATION DES DONNEES
        $moisPrelevement = $page_data['moisPrelevement'] = Session::get('moisPrelevement');
        $dateExecution = $page_data['dateExecution'] = Session::get('dateExecution');
        $dateRemise = $page_data['dateRemise'] = Session::get('dateRemise');
        $montantTotal = $page_data['montantTotal'] = Session::get('montantTotal');

        $page_data['infos_banque'] = unserialize(Session::get('infos_banque'));
        $page_data['donnees_prelevement_aller'] = unserialize(Session::get('donnees_prelevement_aller'));
        // var_dump($page_data['donnees_prelevement_aller']); exit;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_comptabilite/prelevements/pdf/imprime_fichier_aller_prelevement', $page_data);
        return $pdf->stream('Fichier prélèvement aller.pdf');
    }



    // public function chargement_fichier_retour_prelevement(Request $req)
    // {
    //     $all_model = new All_model();
    //     $codbanq = $req->input('banque') ?? "";
    //     $tmpnomfic = $_FILES['fichier']['tmp_name'];
    //     $nomfic = $_FILES['fichier']['name'];

    //     if(!is_uploaded_file($tmpnomfic))
    //     {
    //         exit("Le fichier est introuvable");
    //     }
    //     // On vérifie maintenant l'extension
    //     $extensions_valides = array( 'emi','txt','csv','xlsx' );
    //     $extension_upload = strtolower(substr( strrchr($_FILES['fichier']['name'], '.'), 1));
    //     if (!in_array($extension_upload,$extensions_valides))
    //     {
    //         exit("Le fichier n'a pas une extension correcte");
    //     }
    //     else
    //     {
    //         echo '<span style="width: 100%; font-size: 14pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="badge bg-warning bg-glow">Nom du fichier : <strong>'.$nomfic.'</strong></span>
    //             <div class="mb-3"></div>
    //             <div style="border-bottom: 2px solid #58b8e5; border-top: 6px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
    //                 <div style="overflow:auto; width:100%; border-radius:5px" class="card">
    //                     <div class="card-datatable text-nowrap" style="border-radius:5px; overflow:auto; height: 500px; width:100%; border-radius:5px" >
    //                         <table id="" class="table ">
    //         ';
    //         $fp = fopen($tmpnomfic, "r");
    //         $tmpnomfic;
    //         $premiereLigne = true;
    //         $b = 0;
    //         if($codbanq != 17)// Si ce n'est pas la 1ere ligne ni la dernière
    //         {
    //             echo '
    //             <thead>
    //                 <th><strong>#</strong></th>
    //                 <th><strong>Code Op</strong></th>
    //                 <th><strong>Num Seq</strong></th>
    //                 <th><strong>Date Exe</strong></th>
    //                 <th><strong>Num Compte</strong></th>
    //                 <th><strong>Nom Assuré</strong></th>
    //                 <th><strong>Banque</strong></th>
    //                 <th><strong>Opération</strong></th>
    //                 <th><strong>Matricule</strong></th>
    //                 <th><strong>Mt Prélévé</strong></th>
    //                 <th><strong>Code Trait</strong></th>
    //             </thead>
    //             <tbody>';
    //             $nl = 0;
    //             while(!feof($fp) )
    //             {
    //                 $liste = fgets($fp, 8192);
    //                 if (!$premiereLigne && !feof($fp))// Si ce n'est pas la 1ere ligne ni la dernière
    //                 {
    //                     if ($codbanq==7) //ecobank est coche
    //                     {
    //                         $infos = explode(' ',$liste);
    //                         $codeop = trim(substr($liste, 0, 2));
    //                         $NumSeq = trim(substr($liste, 3, 5));
    //                         $DateExe = trim(substr($liste, 8, 6));
    //                         $NumCompte = trim(substr($liste, 14, 18)); //$infos[3];
    //                         $NomAssure = trim(substr($liste, 45, 24));
    //                         $Banque = trim(substr($liste, 69, 7));
    //                         $Opération = trim(substr($liste, 76, 23));
    //                         $Matricule = trim(substr($liste, 99, 15));
    //                         $MtPreleve = trim(substr($liste, 112, 16));
    //                         $CodeTrait = trim(substr($liste, 128, 2));
    //                         $i=0;
    //                         $nl++;
    //                         $jour = substr($DateExe, 0, 2);
    //                         $mm = substr($DateExe, 2, 2);
    //                         $a = substr($DateExe, 4, 2);
    //                         $color = $i % 2 == 0 ? "info" :"default";
    //                         echo "<tr class=$color>
    //                                 <td>".$nl."</td>
    //                                 <td>".$codeop."</td>
    //                                 <td>".$NumSeq."</td>
    //                                 <td>".$DateExe."</td>
    //                                 <td>".$NumCompte."</td>
    //                                 <td>".$NomAssure."</td>
    //                                 <td>".$Banque."</td>
    //                                 <td>".$Opération."</td>
    //                                 <td>".$Matricule."</td>
    //                                 <td><strong>".$MtPreleve."</strong></td>
    //                                 <td>".$CodeTrait."</td>
    //                             </tr>";
    //                             //fin ecobank coche //ecobank decoche
    //                     }else
    //                     {
    //                         // echo $liste;//echo '<br/>';
    //                         $infos = explode(' ',$liste);
    //                         /*Tant qu'on n'atteint pas la fin du fichier on lit une ligne*/
    //                         //$ligne = fgetcsv($fp,8192);
    //                         /*On récupère les champs séparés par , dans liste*/
    //                         //$liste = explode( ";",$ligne);
    //                         /*On assigne les variables*/
    //                         $codeop = trim(substr($liste, 0, 2)) ?? '';
    //                         $NumSeq = trim(substr($liste, 3, 5)) ?? '';
    //                         $DateExe = trim(substr($liste, 8, 6)) ?? '';
    //                         $NumCompte =trim(substr($liste, 20, 13)) ?? ''; //$infos[3];
    //                         $NomAssure = trim(substr($liste, 33, 24)) ?? '';
    //                         $Banque = trim(substr($liste, 57, 7)) ?? '';
    //                         $Opération = trim(substr($liste, 64, 24)) ?? '';
    //                         $Matricule = trim(substr($liste, 88, 16)) ?? '';
    //                         $MtPreleve = trim(substr($liste, 104, 12)) ?? '';
    //                         $CodeTrait = trim(substr($liste, 116, 2)) ?? '';

    //                         $i=0;
    //                         $nl++;
    //                         // echo $codbanq;
    //                         $color = $i % 2 == 0 ? "info" :"default";
    //                         echo "<tr class=$color>
    //                                 <td>".$nl."</td>
    //                                 <td>".$codeop."</td>
    //                                 <td>".$NumSeq."</td>
    //                                 <td>".$DateExe."</td>
    //                                 <td>".$NumCompte."</td>
    //                                 <td>".$NomAssure."</td>
    //                                 <td>".$Banque."</td>
    //                                 <td>".$Opération."</td>
    //                                 <td>".$Matricule."</td>
    //                                 <td><strong>".$MtPreleve."</strong></td>
    //                                 <td>".$CodeTrait."</td>
    //                             </tr>";
    //                     } //fin ecobank decoche
    //                 }else //fin $typrel=="bank"
    //                 { //Sinon, on indique qu'on a franchi la première ligne
    //                     $premiereLigne=false;$nbrligne=$b;
    //                 }
    //                 $b++;
    //             }
    //         }//fin bank

    //         if($codbanq == 17) //  $typrel=="sold"
    //         {
    //             echo '
    //                 <thead>
    //                     <th><strong>#</strong></th>
    //                     <th><strong>Matricule</strong></th>
    //                     <th><strong>Nom Assure</strong></th>
    //                     <th><strong>Montant</strong></th>
    //                     <th><strong>Debut</strong></th>
    //                 </thead>
    //                 <tbody>';
    //             $b = 0;
    //             $nl = 0;
    //             $nbrligne = 0;
    //             while(!feof($fp))
    //             {
    //                 $liste = fgetcsv($fp, 8192,';');
    //                 if(!$premiereLigne && !feof($fp)) // Si ce n'est pas la 1ere ligne ni la dernière
    //                 {
    //                     /*Tant qu'on n'atteint pas la fin du fichier on lit une ligne*/
    //                     //$ligne = fgetcsv($fp,8192);
    //                     /*On récupère les champs séparés par , dans liste*/
    //                     /*On assigne les variables*/
    //                     $poste = $liste[0];
    //                     $reference =  $liste[1];
    //                     $org =  $liste[2];
    //                     $matricule = $liste[3]; //$infos[3];
    //                     $NomAssure =  addslashes(htmlspecialchars($liste[4]));
    //                     $montant =  $liste[5];

    //                     $debut =  $liste[6];
    //                     $nbrligne = 0;
    //                     $i = 0;
    //                     $jour = substr($debut, 0, 2);
    //                     $mm = substr($debut, 3, 2);
    //                     $a = substr($debut, 6, 4);
    //                     $dateexe = $a.'-'.$mm.'-'.$jour;
    //                     $nl += 1;
    //                     $color = $i % 2 == 0 ? "info" :"default";
    //                     echo "<tr class=$color>
    //                             <td>".$nl."</td>
    //                             <td>".$matricule."</td>
    //                             <td>".$NomAssure."</td>
    //                             <td><strong>".$montant."</strong></td>
    //                             <td>".$dateexe."</td>
    //                         </tr>";
    //                 }else //fin $typrel=="bank"
    //                 { //Sinon, on indique qu'on a franchi la première ligne
    //                     $premiereLigne=false;$nbrligne=($b-1);
    //                 }
    //                 $b++;
    //             }
    //         } //fin $typrel=="sold"
    //     }//////LA DERNIERE FIN NE JAMAIS RETIRER
    //     // return view('ajax/_siege/service_comptabilite/prelevements/_aller/resultat_recherche', $page_data);
    //     echo '
    //                     </table>
    //                 </div>
    //             </div>
    //         </div>
    //         <div class="mb-3"></div>
    //         <strong>Nombre de ligne(s) : '.$nl.'.</strong>
    //         <div class="mb-3"></div>
    //         <div id="div_btn_charger_fichier" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
    //             <br>
    //             <center>
    //                 <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="enregistrer_retour_prelevement();" type="button" class="btn btn-success waves-effect waves-light">
    //                     <i class=\'menu-icon tf-icons ti ti-upload\'></i> Enregistrer les données
    //                 </button>
    //                 <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="appelle_page(\'retour_prelevement\');" type="button" class="btn btn-youtube waves-effect waves-light">
    //                     <i class=\'menu-icon tf-icons ti ti-x\'></i> Annuler l\'opération
    //                 </button>
    //             </center>
    //             <br>
    //         </div>
    //         ';
    // }

    // public function enregistrement_donnees_retour_prelevement(Request $req)
    // {
    //     $all_model = new All_model();

    //     $polrempl="" ;
    //     $matricule="";
    //     $b="";
    //     $recupdatexe="";
    //     $d="";
    //     $recupmtpreleve = 0;

    //     $codbanq = $req->input('banque') ?? "";
    //     $tmpnomfic = $_FILES['fichier']['tmp_name'];
    //     $nomfic = $_FILES['fichier']['name'];

    //     if(!is_uploaded_file($tmpnomfic))
    //     {
    //         exit("Le fichier est introuvable");
    //     }

    //     # On vérifie maintenant l'extension
    //     $extensions_valides = array( 'emi','txt','csv','xlsx' );
    //     //1. strrchr renvoie l'extension avec le point (« . »).
    //     //2. substr(chaine,1) ignore le premier caractère de chaine.
    //     //3. strtolower met l'extension en minuscules.
    //     $extension_upload = strtolower( substr( strrchr($_FILES['fichier']['name'], '.'), 1) );
    //     if (!in_array($extension_upload,$extensions_valides))
    //     {
    //         exit("Le fichier n'a pas une extension correcte");
    //     }
    //     else
    //     {
    //         $fp = fopen($tmpnomfic, "r");
    //         $tmpnomfic ;
    //         $nomfic;
    //         $premiereLigne = true;
    //         if($codbanq != 17)// Si ce n'est pas la 1ere ligne ni la dernière
    //         {
    //             while(!feof($fp))
    //             {
    //                 $liste = fgets($fp, 8192);
    //                 if(!$premiereLigne && !feof($fp))// Si ce n'est pas la 1ere ligne ni la dernière
    //                 {
    //                     if($codbanq!=7) //ecobank est coche
    //                     {
    //                         $infos = explode(' ',$liste);
    //                         /*Tant qu'on n'atteint pas la fin du fichier on lit une ligne*/
    //                         //$ligne = fgetcsv($fp,8192);
    //                         /*On récupère les champs séparés par , dans liste*/
    //                         //$liste = explode( ";",$ligne);
    //                         /*On assigne les variables*/
    //                         $codop = trim(substr($liste, 0, 2));
    //                         $sequence =  trim(substr($liste, 3, 5));
    //                         $recupdatexe = trim(substr($liste, 8, 6));
    //                         //RECUPERATION DU NUMERO DE CPTE BICICI
    //                         if($codbanq==2)
    //                         {
    //                             $ncpte = trim(substr($liste, 21, 11)); //$infos[3];
    //                             $codetraite =   trim(substr($liste, 116, 2));
    //                             $recupmtpreleve = trim(substr($liste, 105, 11));
    //                             $mtpreleve = ltrim($recupmtpreleve,'0');
    //                         }
    //                         else
    //                         {
    //                             $ncpte = trim(substr($liste, 14, 18)); //$infos[3];
    //                             $codetraite =   trim(substr($liste, 116, 2));
    //                             $mtpreleve = trim(substr($liste, 103, 13));
    //                         }
    //                         $ndest =  trim(addslashes(substr($liste, 33, 24)));
    //                         $banque =  trim(substr($liste, 58, 7));
    //                         $libel =   trim(addslashes(substr($liste, 74, 12)));
    //                         $matricule = trim(substr($liste, 88, 15));



    //                         //RECHERCHE DU CODE BRANCHE POUR L'ENREGISTREMENT
    //                         $rechbranche = $all_model->recherche_code_branche_pour_enregistrement($matricule);
    //                         if(count($rechbranche) > 0){$codbranche = $rechbranche[0]->codbranche;}

    //                         $datenregistre= trim(date('Y-m-d'));
    //                         $DateExecution=$datenregistre;

    //                         $i=0;
    //                         $jou=substr($recupdatexe, 0, 2);
    //                         $mm=substr($recupdatexe, 2, 2);
    //                         $a=substr($recupdatexe, 4, 2);
    //                         $datexe = '20'.$a.'-'.$mm.'-'.$jou.' ';
    //                         $annee='20'.$a;

    //                         //SCRIPT DE GENERATION DU CODE D'ENCAISSEMENT ******************************************
    //                         $nmois = $mm;
    //                         $numencaiss = generer_code_encaissement('encaissement', 'numencais', 'E0', 6);

    //                         /***********************INSERTION**************************/
    //                         $donnees = [
    //                             'numencais' => $numencaiss,
    //                             'codop' => $codop,
    //                             'typencais' => $typencais ?? NULL,
    //                             'sequence' => $sequence ?? NULL,
    //                             'codguich' => $codguich ?? NULL,
    //                             'ncpte' => $ncpte ?? NULL,
    //                             'ndest' => $ndest ?? NULL,
    //                             'typeprel' => $typeprel ?? NULL,
    //                             'libel' => $libel ?? NULL,
    //                             'mtpreleve' => $mtpreleve ?? NULL,
    //                             'codetraite' => $codetraite ?? NULL,
    //                             'datenregistre' => $datenregistre ?? NULL,
    //                             'taux' => $taux ?? NULL,
    //                             'datexe' => $datexe ?? NULL,
    //                             'comapport' => $comapport ?? NULL,
    //                             'comsyndic' => $comsyndic ?? NULL,
    //                             'nmois' => $nmois ?? NULL,
    //                             'nannee' => $nannee ?? NULL,
    //                             'matricule' => $matricule ?? NULL,
    //                             'codbranche' => $codbranche ?? NULL,
    //                             'codbanq' => $codbanq ?? NULL,
    //                             'numcli' => $numcli ?? NULL,
    //                             'etatanul' => $facture_complementaire ?? NULL,
    //                             'codoper' => 2,
    //                             'numcompaie' => $numcompaie ?? NULL
    //                             ];
    //                         $all_model->add_ligne('encaissement', $donnees);
    //                         /*****************************fin insertion****************************/
    //                     }else //fin ecobank coche
    //                     {
    //                         //ecobank decoche
    //                         // echo $liste;//echo '<br/>';
    //                         $infos = explode(' ',$liste);
    //                         /*Tant qu'on n'atteint pas la fin du fichier on lit une ligne*/
    //                         //$ligne = fgetcsv($fp,8192);
    //                         /*On récupère les champs séparés par , dans liste*/
    //                         //$liste = explode( ";",$ligne);
    //                         /*On assigne les variables*/
    //                         $codop =  trim(substr($liste, 0, 2));
    //                         $sequence =trim(substr($liste, 3, 5));
    //                         $recupdatexe= trim(substr($liste, 8, 6));
    //                         $ncpte =trim(substr($liste, 20, 13)); //$infos[3];
    //                         $ndest =trim(substr($liste, 45, 24));
    //                         $Banque = trim(substr($liste, 57, 7));
    //                         $libel = trim(substr($liste, 76, 23));
    //                         $Matricule = trim(substr($liste, 99, 16));

    //                         //RECHERCHE DU CODE BRANCHE POUR L'ENREGISTREMENT
    //                         $rechbranche = $all_model->recherche_code_branche_pour_enregistrement($Matricule);
    //                         $codbranche = $rechbranche[0]->codbranche;
    //                         $mtpreleve = trim(substr($liste, 116, 12));
    //                         $codetraite = trim(substr($liste, 118, 2));

    //                         $datenregistre = trim(date('Y-m-d'));
    //                         $DateExecution = $datenregistre;

    //                         $i=0;
    //                         $jou=substr($recupdatexe, 0, 2);
    //                         $mm=substr($recupdatexe, 2, 2);
    //                         $a=substr($recupdatexe, 4, 2);
    //                         $datexe = '20'.$a.'-'.$mm.'-'.$jou.' ';
    //                         //SCRIPT DE GENERATION DU CODE D'ENCAISSEMENT ******************************************

    //                         $annee = '20'.$a;//recuperation de l'année
    //                         $nmois = $mm;
    //                         $numencaiss = generer_code_encaissement('encaissement', 'numencais', 'E0', 6);

    //                         /***********************INSERTION**************************/
    //                         $donnees = [
    //                                     'numencais' => $numencaiss,
    //                                     'codop' => $codop ?? NULL,
    //                                     'typencais' => $typencais ?? NULL,
    //                                     'sequence' => $sequence ?? NULL,
    //                                     'codguich' => $codguich ?? NULL,
    //                                     'ncpte' => $ncpte ?? NULL,
    //                                     'ndest' => $ndest ?? NULL,
    //                                     'typeprel' => $typeprel ?? NULL,
    //                                     'libel' => $libel ?? NULL,
    //                                     'mtpreleve' => $mtpreleve ?? NULL,
    //                                     'codetraite' => $codetraite ?? NULL,
    //                                     'datenregistre' => $datenregistre ?? NULL,
    //                                     'taux' => $taux ?? NULL,
    //                                     'datexe' => $datexe ?? NULL,
    //                                     'comapport' => 0,
    //                                     'comsyndic' => 0,
    //                                     'nmois' => $nmois ?? NULL,
    //                                     'nannee' => $nannee ?? NULL,
    //                                     'matricule' => $Matricule ?? NULL,
    //                                     'codbranche' => $codbranche ?? NULL,
    //                                     'codbanq' => $codbanq ?? NULL,
    //                                     'numcli' => $numcli ?? NULL,
    //                                     'etatanul' => 0,
    //                                     'codoper' => 1,
    //                                     'numcompaie' => $numcompaie ?? NULL
    //                                     ];
    //                         $all_model->add_ligne('encaissement', $donnees);
    //                         /*****************************fin insertion****************************/
    //                     } //fin ecobank decoche

    //                 }else //fin $typrel=="bank"
    //                 {   //Sinon, on indique qu'on a franchi la première ligne
    //                     $premiereLigne = false ;
    //                 }
    //             }

    //             # LES REQUETES A EXECUTER
    //             $all_model->execute_cette_requete("UPDATE encaissement SET codbranche = 1 WHERE libel='PREL SOGEMAD'");
    //             $all_model->execute_cette_requete("UPDATE encaissement SET comapport = 111 WHERE mtpreleve IN (5500,7500) AND libel='PREL SOGEMAD'");
    //         }//fin bank

    //         if($codbanq== 17) //  $typrel=="sold"
    //         {
    //             while(!feof($fp))
    //             {
    //                 $liste = fgetcsv($fp,8192,';');
    //                 if(!$premiereLigne)// Si ce n'est pas la 1ere ligne
    //                 {
    //                     if(empty($liste)){exit();}

    //                     $poste = trim($liste[0]) ?? NULL;
    //                     $reference =  trim($liste[1]) ?? NULL;
    //                     $org =  trim($liste[2]) ?? NULL;
    //                     $matprel = trim($liste[3]) ?? NULL; //$infos[3]; $row = array_map('utf8_encode', $row);
    //                     // $ndest = NULL;
    //                     $ndest = addslashes(htmlspecialchars(utf8_encode($liste[4]))) ?? NULL;
    //                     $mtpreleve = $liste[5] ?? 0;

    //                     /// RECHERCHE DU MATRICULE DE L'ASSURE
    //                     $recupvar = $all_model->recherche_matricule_assure_preleve_pour_enregistrement($matprel);
    //                     if(count($recupvar) > 0)
    //                     {
    //                         $matricule = $recupvar[0]->matricule;
    //                         $numcli = $recupvar[0]->numcli;
    //                         $codbranche= $recupvar[0]->codbranche;
    //                     }else
    //                     {
    //                         $matricule = NULL;
    //                         $numcli = NULL;
    //                         $codbranche= NULL;
    //                     }

    //                     $debut = trim($liste[6]) ?? NULL;
    //                     $datexe = $debut;
    //                     $i=0;
    //                     $jour=substr($debut, 0, 2);
    //                     $mm=substr($debut, 3, 2);
    //                     $a=substr($debut, 6, 4);
    //                     $datexe =$a.'-'.$mm.'-'.$jour;
    //                     $datenregistre=date('Y-m-d');
    //                     $nmois=substr($debut, 3, 2);
    //                     $nannee=substr($debut, 6, 4);
    //                     $libel='PRELEVEMENT A LA SOLDE';
    //                     $codetraite='00';
    //                     // $variable[]=$matprel;
    //                     // $montantprelev[]=$mtpreleve;
    //                     // $nomassure[]=$ndest;
    //                     $b++;

    //                     /***********************INSERTION**************************/
    //                     // $numencaiss = 'AA';
    //                     $numencaiss = generer_code_encaissement('encaissement', 'numencais', 'E0', 6);
    //                     $donnees = [
    //                                 'numencais' => $numencaiss,
    //                                 'codop' => $codop ?? NULL,
    //                                 'typencais' => 2,
    //                                 'sequence' => $sequence ?? NULL,
    //                                 'codguich' => $codguich ?? NULL,
    //                                 'ncpte' => $ncpte ?? NULL,
    //                                 'ndest' => $ndest ?? NULL,
    //                                 'typeprel' => $typeprel ?? NULL,
    //                                 'libel' => $libel ?? NULL,
    //                                 'mtpreleve' => $mtpreleve ?? '0',
    //                                 'codetraite' => $codetraite ?? NULL,
    //                                 'datenregistre' => $datenregistre ?? NULL,
    //                                 'taux' => $taux ?? NULL,
    //                                 'datexe' => $datexe ?? NULL,
    //                                 'comapport' => 0,
    //                                 'comsyndic' => 0,
    //                                 'nmois' => $nmois ?? NULL,
    //                                 'nannee' => $nannee ?? NULL,
    //                                 'matricule' => $matricule ?? NULL,
    //                                 'codbranche' => $codbranche ?? NULL,
    //                                 'codbanq' => $codbanq ?? NULL,
    //                                 'numcli' => $numcli ?? NULL,
    //                                 'etatanul' => 0,
    //                                 'codoper' => 2,
    //                                 'numcompaie' => $numcompaie ?? NULL
    //                                 ];
    //                     $all_model->add_ligne('encaissement', $donnees);
    //                 }
    //                 else   //Sinon, on indique qu'on a franchi la première ligne
    //                 {
    //                     $premiereLigne = false;
    //                 }
    //                 //SCRIPT DE GENERATION DU CODE D'ENCAISSEMENT **********************************
    //             }

    //             # LES REQUETES A EXECUTER
    //             $all_model->execute_cette_requete("UPDATE encaissement SET codbranche = 1 WHERE libel='PRELEVEMENT A LA SOLDE'");
    //             $all_model->execute_cette_requete("UPDATE encaissement SET comapport = 111 WHERE mtpreleve IN (5500,7500) AND libel='PRELEVEMENT A LA SOLDE'");
    //         }
    //     }
	// /******************************************************************************************************************/
    // }

    public function chargement_fichier_retour_prelevement(Request $req)
    {
        $all_model = new All_model();
        $codbanq = $req->input('banque') ?? "";
        $tmpnomfic = $_FILES['fichier']['tmp_name'];
        $nomfic = $_FILES['fichier']['name'];

        if(!is_uploaded_file($tmpnomfic))
        {
            exit("Le fichier est introuvable");
        }
        // On vérifie maintenant l'extension
        $extensions_valides = array( 'emi','txt','csv','xlsx' );
        $extension_upload = strtolower(substr( strrchr($_FILES['fichier']['name'], '.'), 1));
        if (!in_array($extension_upload,$extensions_valides))
        {
            exit("Le fichier n'a pas une extension correcte");
        }
        else
        {
            echo '<span style="width: 100%; font-size: 14pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="badge bg-warning bg-glow">Nom du fichier : <strong>'.$nomfic.'</strong></span>
                <div class="mb-3"></div>
                <div style="border-bottom: 2px solid #58b8e5; border-top: 6px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                    <div style="overflow:auto; width:100%; border-radius:5px" class="card">
                        <div class="card-datatable text-nowrap" style="border-radius:5px; overflow:auto; height: 500px; width:100%; border-radius:5px" >
                            <table id="" class="table ">
            ';
            $fp = fopen($tmpnomfic, "r");
            $tmpnomfic;
            $premiereLigne = true;
            $b = 0;
            if($codbanq != 17)// Si ce n'est pas la 1ere ligne ni la dernière
            {
                echo '
                <thead>
                    <th><strong>#</strong></th>
                    <th><strong>Code Op</strong></th>
                    <th><strong>Num Seq</strong></th>
                    <th><strong>Date Exe</strong></th>
                    <th><strong>Num Compte</strong></th>
                    <th><strong>Nom Assuré</strong></th>
                    <th><strong>Banque</strong></th>
                    <th><strong>Opération</strong></th>
                    <th><strong>Matricule</strong></th>
                    <th><strong>Mt Prélévé</strong></th>
                    <th><strong>Code Trait</strong></th>
                </thead>
                <tbody>';
                $nl = 0;
                while(!feof($fp) )
                {
                    $liste = fgets($fp, 8192);
                    if (!$premiereLigne && !feof($fp))// Si ce n'est pas la 1ere ligne ni la dernière
                    {
                        if ($codbanq==7) //ecobank est coche
                        {
                            $infos = explode(' ',$liste);
                            $codeop = trim(substr($liste, 0, 2));
                            $NumSeq = trim(substr($liste, 3, 5));
                            $DateExe = trim(substr($liste, 8, 6));
                            $NumCompte = trim(substr($liste, 14, 18)); //$infos[3];
                            $NomAssure = trim(substr($liste, 45, 24));
                            $Banque = trim(substr($liste, 69, 7));
                            $Opération = trim(substr($liste, 76, 23));
                            $Matricule = trim(substr($liste, 99, 15));
                            $MtPreleve = trim(substr($liste, 112, 16));
                            $CodeTrait = trim(substr($liste, 128, 2));
                            $i=0;
                            $nl++;
                            $jour = substr($DateExe, 0, 2);
                            $mm = substr($DateExe, 2, 2);
                            $a = substr($DateExe, 4, 2);
                            $color = $i % 2 == 0 ? "info" :"default";
                            echo "<tr class=$color>
                                    <td>".$nl."</td>
                                    <td>".$codeop."</td>
                                    <td>".$NumSeq."</td>
                                    <td>".$DateExe."</td>
                                    <td>".$NumCompte."</td>
                                    <td>".$NomAssure."</td>
                                    <td>".$Banque."</td>
                                    <td>".$Opération."</td>
                                    <td>".$Matricule."</td>
                                    <td><strong>".$MtPreleve."</strong></td>
                                    <td>".$CodeTrait."</td>
                                </tr>";
                                //fin ecobank coche //ecobank decoche
                        }else
                        {
                            // echo $liste;//echo '<br/>';
                            $infos = explode(' ',$liste);
                            /*Tant qu'on n'atteint pas la fin du fichier on lit une ligne*/
                            //$ligne = fgetcsv($fp,8192);
                            /*On récupère les champs séparés par , dans liste*/
                            //$liste = explode( ";",$ligne);
                            /*On assigne les variables*/
                            $codeop = trim(substr($liste, 0, 2)) ?? '';
                            $NumSeq = trim(substr($liste, 3, 5)) ?? '';
                            $DateExe = trim(substr($liste, 8, 6)) ?? '';
                            $NumCompte =trim(substr($liste, 20, 13)) ?? ''; //$infos[3];
                            $NomAssure = trim(substr($liste, 33, 24)) ?? '';
                            $Banque = trim(substr($liste, 57, 7)) ?? '';
                            $Opération = trim(substr($liste, 64, 24)) ?? '';
                            $Matricule = trim(substr($liste, 88, 16)) ?? '';
                            $MtPreleve = trim(substr($liste, 104, 12)) ?? '';
                            $CodeTrait = trim(substr($liste, 116, 2)) ?? '';

                            $i=0;
                            $nl++;
                            // echo $codbanq;
                            $color = $i % 2 == 0 ? "info" :"default";
                            echo "<tr class=$color>
                                    <td>".$nl."</td>
                                    <td>".$codeop."</td>
                                    <td>".$NumSeq."</td>
                                    <td>".$DateExe."</td>
                                    <td>".$NumCompte."</td>
                                    <td>".$NomAssure."</td>
                                    <td>".$Banque."</td>
                                    <td>".$Opération."</td>
                                    <td>".$Matricule."</td>
                                    <td><strong>".$MtPreleve."</strong></td>
                                    <td>".$CodeTrait."</td>
                                </tr>";
                        } //fin ecobank decoche
                    }else //fin $typrel=="bank"
                    { //Sinon, on indique qu'on a franchi la première ligne
                        $premiereLigne=false;$nbrligne=$b;
                    }
                    $b++;
                }
            }//fin bank

            if($codbanq == 17) //  $typrel=="sold"
            {
                echo '
                    <thead>
                        <th><strong>#</strong></th>
                        <th><strong>Matricule</strong></th>
                        <th><strong>Nom Assure</strong></th>
                        <th><strong>Montant</strong></th>
                        <th><strong>Debut</strong></th>
                    </thead>
                    <tbody>';
                $b = 0;
                $nl = 0;
                $nbrligne = 0;
                while(!feof($fp))
                {
                    $liste = fgetcsv($fp, 8192,';');
                    if(!$premiereLigne && !feof($fp)) // Si ce n'est pas la 1ere ligne ni la dernière
                    {
                        /*Tant qu'on n'atteint pas la fin du fichier on lit une ligne*/
                        //$ligne = fgetcsv($fp,8192);
                        /*On récupère les champs séparés par , dans liste*/
                        /*On assigne les variables*/
                        $poste = $liste[0];
                        $reference =  $liste[1];
                        $org =  $liste[2];
                        $matricule = $liste[3]; //$infos[3];
                        $NomAssure =  addslashes(htmlspecialchars($liste[4]));
                        $montant =  $liste[5];

                        $debut =  $liste[6];
                        $nbrligne = 0;
                        $i = 0;
                        $jour = substr($debut, 0, 2);
                        $mm = substr($debut, 3, 2);
                        $a = substr($debut, 6, 4);
                        $dateexe = $a.'-'.$mm.'-'.$jour;
                        $nl += 1;
                        $color = $i % 2 == 0 ? "info" :"default";
                        echo "<tr class=$color>
                                <td>".$nl."</td>
                                <td>".$matricule."</td>
                                <td>".$NomAssure."</td>
                                <td><strong>".$montant."</strong></td>
                                <td>".$dateexe."</td>
                            </tr>";
                    }else //fin $typrel=="bank"
                    { //Sinon, on indique qu'on a franchi la première ligne
                        $premiereLigne=false;$nbrligne=($b-1);
                    }
                    $b++;
                }
            } //fin $typrel=="sold"
        }//////LA DERNIERE FIN NE JAMAIS RETIRER
        // return view('ajax/_siege/service_comptabilite/prelevements/_aller/resultat_recherche', $page_data);
        echo '
                        </table>
                    </div>
                </div>
            </div>
            <div class="mb-3"></div>
            <strong>Nombre de ligne(s) : '.$nl.'.</strong>
            <div class="mb-3"></div>
            <div id="div_btn_charger_fichier" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                <br>
                <center>
                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="enregistrer_retour_prelevement();" type="button" class="btn btn-success waves-effect waves-light">
                        <i class=\'menu-icon tf-icons ti ti-upload\'></i> Enregistrer les données
                    </button>
                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="appelle_page(\'retour_prelevement\');" type="button" class="btn btn-youtube waves-effect waves-light">
                        <i class=\'menu-icon tf-icons ti ti-x\'></i> Annuler l\'opération
                    </button>
                </center>
                <br>
            </div>
            ';
    }

    public function enregistrement_donnees_retour_prelevement(Request $req)
    {
        ini_set('max_execution_time', 44000);
        set_time_limit(44500);

        $all_model = new All_model();

        $polrempl="" ;
        $matricule="";
        $b="";
        $recupdatexe="";
        $d="";
        $recupmtpreleve = 0;

        $codbanq = $req->input('banque') ?? "";
        $tmpnomfic = $_FILES['fichier']['tmp_name'] ?? "";
        $nomfic = $_FILES['fichier']['name'] ?? "";

        if($codbanq == 17){
            $listes_data = json_decode($req->input('datas')) ?? [];
            $insert_datas = [];

            $datenregistre = date('Y-m-d'); // hors boucle
            $libel = $codbanq == 17 ? 'PRELEVEMENT A LA SOLDE' :'PRELEVEMENT A LA SOLDE MILI' ;
            $codetraite = '00';

            if(empty($listes_data)){
                return response()->json([
                    "error" => false,
                    "nombre" => $listes_data,
                ]);
            }

                foreach ($listes_data as $liste) {
                        $poste = trim($liste[0]) ?? NULL;
                        $reference = trim($liste[1]) ?? NULL;
                        $org = trim($liste[2]) ?? NULL;
                        $matprel = trim($liste[3]) ?? NULL;
                        $ndest = addslashes(htmlspecialchars(utf8_encode($liste[4]))) ?? NULL;
                        $mtpreleve = trim($liste[5]) ?? 0;
                        $debut = trim($liste[6]) ?? NULL;

                        // RECHERCHE EN CACHE DU MATRICULE




                        $recupvar = $all_model->recherche_matricule_assure_solde($matprel);
                        if(count($recupvar) > 0){
                            $matricule = $recupvar["matricule"];
                            $numcli = $recupvar["numcli"];
                            $codbranche= $recupvar["codbranche"];
                        }else{
                            $matricule = NULL;
                            $numcli = NULL;
                            $codbranche= NULL;
                        }

                        // Format date
                        $jour = substr($debut, 0, 2);
                        $mois = substr($debut, 3, 2);
                        $annee = substr($debut, 6, 4);
                        $datexe = "$annee-$mois-$jour";
                        $nmois = $mois;
                        $nannee = $annee;

                        $donnees = [
                            'numencais' => generer_code_encaissement('encaissement', 'numencais', 'E0', 6),
                            'codop' => $codop ?? NULL,
                            'typencais' => 2,
                            'sequence' => $sequence ?? NULL,
                            'codguich' => $codguich ?? NULL,
                            'ncpte' => $ncpte ?? NULL,
                            'ndest' => $ndest ?? NULL,
                            'typeprel' => $typeprel ?? NULL,
                            'libel' => $libel?? NULL,
                            'mtpreleve' => $mtpreleve ?? 0,
                            'codetraite' => $codetraite,
                            'datenregistre' => $datenregistre,
                            'taux' => $taux ?? NULL,
                            'datexe' => $datexe,
                            'comapport' => 0,
                            'comsyndic' => 0,
                            'nmois' => $nmois,
                            'nannee' => $nannee,
                            'matricule' => $matricule,
                            'codbranche' => $codbranche,
                            'codbanq' => $codbanq ?? NULL,
                            'numcli' => $numcli,
                            'etatanul' => 0,
                            'codoper' => 2,
                            'numcompaie' => $numcompaie ?? NULL,
                    ];
                    $insert_datas[] = $donnees;
                    // INSERT EN UNE SEULE FOIS

                }
                // $all_model->add_ligne('encaissement', $insert_datas);
            // Batch insert ici
            if (!empty($insert_datas)) {
                \DB::table('encaissement')->insert($insert_datas);
            }

            return response()->json([
                "error" => false,
                "nombre" => count($insert_datas),
            ]);
        }

        if(!is_uploaded_file($tmpnomfic) && $codbanq!= 17)
        {
            exit("Le fichier est introuvable");
        }

        # On vérifie maintenant l'extension
        $extensions_valides = array( 'emi','txt','csv','xlsx' );

        //1. strrchr renvoie l'extension avec le point (« . »).
        //2. substr(chaine,1) ignore le premier caractère de chaine.
        //3. strtolower met l'extension en minuscules.
        $extension_upload = strtolower( substr( strrchr($_FILES['fichier']['name'], '.'), 1) );
        if (!in_array($extension_upload,$extensions_valides))
        {
            exit("Le fichier n'a pas une extension correcte");
        }
        else
        {
            $fp = fopen($tmpnomfic, "r");
            $tmpnomfic ;
            $nomfic;
            $premiereLigne = true;
            if($codbanq != 17)// Si ce n'est pas la 1ere ligne ni la dernière
            {
                while(!feof($fp))
                {
                    $liste = fgets($fp, 8192);

                    if(!$premiereLigne && !feof($fp))// Si ce n'est pas la 1ere ligne ni la dernière
                    {

                        if($codbanq!=7) //ecobank est coche
                        {
                            $infos = explode(';',$liste);
                            /*Tant qu'on n'atteint pas la fin du fichier on lit une ligne*/
                            //$ligne = fgetcsv($fp,8192);
                            /*On récupère les champs séparés par , dans liste*/
                            //$liste = explode( ";",$ligne);
                            /*On assigne les variables*/
                            $codop = trim(substr($liste, 0, 2));
                            $sequence =  trim(substr($liste, 3, 5));
                            $recupdatexe = trim(substr($liste, 8, 6));
                            //RECUPERATION DU NUMERO DE CPTE BICICI
                            if($codbanq==2)
                            {
                                $ncpte = trim(substr($liste, 21, 11)); //$infos[3];
                                $codetraite =   trim(substr($liste, 116, 2));
                                $recupmtpreleve = trim(substr($liste, 105, 11));
                                $mtpreleve = ltrim($recupmtpreleve,'0');
                                $matricule = trim(substr($liste, 88, 15));
                            }
                            elseif($codbanq!=36)
                            {
                                $ncpte = trim(substr($liste, 14, 18)); //$infos[3];
                                $codetraite =   trim(substr($liste, 116, 2));
                                $mtpreleve = trim(substr($liste, 103, 13));
                                $ndest =  trim(addslashes(substr($liste, 33, 24)));
                                $banque =  trim(substr($liste, 58, 7));
                                $libel =   trim(addslashes(substr($liste, 74, 12)));
                                $matricule = trim(substr($liste, 88, 15));

                            } else{
                                $ncpte = trim(substr($liste, 14, 18)); //$infos[3];
                                $codetraite =   trim(substr($liste, 116, 2));
                                $mtpreleve = trim($infos[5]) ?? NULL;
                                $ndest =  trim(addslashes(substr($liste, 33, 24)));
                                $banque =  $codbanq ?? NULL;
                                $libel =   "RETOUR PRELEVEMENT SOLDE MILI";
                                $matprel = trim($infos[3]);
                                $recupdatexe = trim($infos[6]);
                            }


                            //RECHERCHE DU CODE BRANCHE POUR L'ENREGISTREMENT
                            $rechbranche = $all_model->recherche_code_branche_pour_enregistrement($matricule);
                            if(count($rechbranche) > 0){$codbranche = $rechbranche[0]->codbranche;}

                            $datenregistre= trim(date('Y-m-d'));
                            $DateExecution=$datenregistre;

                            $i=0;
                            $jou=substr($recupdatexe, 0, 2);
                            $mm=substr($recupdatexe, 2, 2);
                            $a=substr($recupdatexe, 4, 2);
                            $datexe = '20'.$a.'-'.$mm.'-'.$jou.' ';
                            $annee='20'.$a;

                            //SCRIPT DE GENERATION DU CODE D'ENCAISSEMENT ******************************************
                            $nmois = $mm;
                            $numencaiss = generer_code_encaissement('encaissement', 'numencais', 'E0', 6);
                            if($codbanq==36){
                                $date=DateTime::createFromFormat('d/m/Y', $recupdatexe);
                                $datexe = $date->format('Y-m-d');
                                $nmois = $mois = $date->format('m') ;
                                $annee = $date->format('Y') ;
                            }
                            /***********************INSERTION**************************/
                            $donnees = [
                                'numencais' => $numencaiss,
                                'codop' => $codop,
                                'typencais' => $typencais ?? NULL,
                                'sequence' => $sequence ?? NULL,
                                'codguich' => $codguich ?? NULL,
                                'ncpte' => $ncpte ?? NULL,
                                'ndest' => $ndest ?? NULL,
                                'typeprel' => $typeprel ?? NULL,
                                'libel' => $libel ?? NULL,
                                'mtpreleve' => $mtpreleve ?? NULL,
                                'codetraite' => $codetraite ?? NULL,
                                'datenregistre' => $datenregistre ?? NULL,
                                'taux' => $taux ?? NULL,
                                'datexe' => $datexe ?? NULL,
                                'comapport' => $comapport ?? NULL,
                                'comsyndic' => $comsyndic ?? NULL,
                                'nmois' => $nmois ?? NULL,
                                'nannee' => $nannee ?? NULL,
                                'matricule' => $matricule ?? NULL,
                                'codbranche' => $codbranche ?? NULL,
                                'codbanq' => $codbanq ?? NULL,
                                'numcli' => $numcli ?? NULL,
                                'etatanul' => $facture_complementaire ?? NULL,
                                'codoper' => 2,
                                'numcompaie' => $numcompaie ?? NULL
                                ];
                            $all_model->add_ligne('encaissement', $donnees);
                            /*****************************fin insertion****************************/
                        }else //fin ecobank coche
                        {
                            //ecobank decoche
                            // echo $liste;//echo '<br/>';
                            $infos = explode(' ',$liste);
                            /*Tant qu'on n'atteint pas la fin du fichier on lit une ligne*/
                            //$ligne = fgetcsv($fp,8192);
                            /*On récupère les champs séparés par , dans liste*/
                            //$liste = explode( ";",$ligne);
                            /*On assigne les variables*/
                            $codop =  trim(substr($liste, 0, 2));
                            $sequence =trim(substr($liste, 3, 5));
                            $recupdatexe= trim(substr($liste, 8, 6));
                            $ncpte =trim(substr($liste, 20, 13)); //$infos[3];
                            $ndest =trim(substr($liste, 45, 24));
                            $Banque = trim(substr($liste, 57, 7));
                            $libel = trim(substr($liste, 76, 23));
                            $Matricule = trim(substr($liste, 99, 16));

                            //RECHERCHE DU CODE BRANCHE POUR L'ENREGISTREMENT
                            $rechbranche = $all_model->recherche_code_branche_pour_enregistrement($Matricule);
                            $codbranche = $rechbranche[0]->codbranche;
                            $mtpreleve = trim(substr($liste, 116, 12));
                            $codetraite = trim(substr($liste, 118, 2));

                            $datenregistre = trim(date('Y-m-d'));
                            $DateExecution = $datenregistre;

                            $i=0;
                            $jou=substr($recupdatexe, 0, 2);
                            $mm=substr($recupdatexe, 2, 2);
                            $a=substr($recupdatexe, 4, 2);
                            $datexe = '20'.$a.'-'.$mm.'-'.$jou.' ';
                            //SCRIPT DE GENERATION DU CODE D'ENCAISSEMENT ******************************************

                            $annee = '20'.$a;//recuperation de l'année
                            $nmois = $mm;
                            $numencaiss = generer_code_encaissement('encaissement', 'numencais', 'E0', 6);

                            /***********************INSERTION**************************/
                            $donnees = [
                                        'numencais' => $numencaiss,
                                        'codop' => $codop ?? NULL,
                                        'typencais' => $typencais ?? NULL,
                                        'sequence' => $sequence ?? NULL,
                                        'codguich' => $codguich ?? NULL,
                                        'ncpte' => $ncpte ?? NULL,
                                        'ndest' => $ndest ?? NULL,
                                        'typeprel' => $typeprel ?? NULL,
                                        'libel' => $libel ?? NULL,
                                        'mtpreleve' => $mtpreleve ?? NULL,
                                        'codetraite' => $codetraite ?? NULL,
                                        'datenregistre' => $datenregistre ?? NULL,
                                        'taux' => $taux ?? NULL,
                                        'datexe' => $datexe ?? NULL,
                                        'comapport' => 0,
                                        'comsyndic' => 0,
                                        'nmois' => $nmois ?? NULL,
                                        'nannee' => $nannee ?? NULL,
                                        'matricule' => $Matricule ?? NULL,
                                        'codbranche' => $codbranche ?? NULL,
                                        'codbanq' => $codbanq ?? NULL,
                                        'numcli' => $numcli ?? NULL,
                                        'etatanul' => 0,
                                        'codoper' => 1,
                                        'numcompaie' => $numcompaie ?? NULL
                                        ];
                            $all_model->add_ligne('encaissement', $donnees);
                            /*****************************fin insertion****************************/
                        } //fin ecobank decoche

                    }else //fin $typrel=="bank"
                    {   //Sinon, on indique qu'on a franchi la première ligne
                        $premiereLigne = false ;
                    }
                }

                # LES REQUETES A EXECUTER
                $all_model->execute_cette_requete("UPDATE encaissement SET codbranche = 1 WHERE libel='PREL SOGEMAD'");
                $all_model->execute_cette_requete("UPDATE encaissement SET comapport = 111 WHERE mtpreleve IN (5500,7500) AND libel='PREL SOGEMAD'");
            }//fin bank

            if($codbanq== 17) //  $typrel=="sold"
            {
                while(!feof($fp))
                {
                    $liste = fgetcsv($fp,8192,';');
                    if(!$premiereLigne)// Si ce n'est pas la 1ere ligne
                    {
                        if(empty($liste)){exit();}

                        $poste = trim($liste[0]) ?? NULL;
                        $reference =  trim($liste[1]) ?? NULL;
                        $org =  trim($liste[2]) ?? NULL;
                        $matprel = trim($liste[3]) ?? NULL; //$infos[3]; $row = array_map('utf8_encode', $row);
                        // $ndest = NULL;
                        $ndest = addslashes(htmlspecialchars(utf8_encode($liste[4]))) ?? NULL;
                        $mtpreleve = $liste[5] ?? 0;

                        /// RECHERCHE DU MATRICULE DE L'ASSURE
                        $recupvar = $all_model->recherche_matricule_assure_preleve_pour_enregistrement($matprel);
                        if(count($recupvar) > 0)
                        {
                            $matricule = $recupvar[0]->matricule;
                            $numcli = $recupvar[0]->numcli;
                            $codbranche= $recupvar[0]->codbranche;
                        }else
                        {
                            $matricule = NULL;
                            $numcli = NULL;
                            $codbranche= NULL;
                        }

                        $debut = trim($liste[6]) ?? NULL;
                        $datexe = $debut;
                        $i=0;
                        $jour=substr($debut, 0, 2);
                        $mm=substr($debut, 3, 2);
                        $a=substr($debut, 6, 4);
                        $datexe =$a.'-'.$mm.'-'.$jour;
                        $datenregistre=date('Y-m-d');
                        $nmois=substr($debut, 3, 2);
                        $nannee=substr($debut, 6, 4);
                        $libel='PRELEVEMENT A LA SOLDE';
                        $codetraite='00';
                        // $variable[]=$matprel;
                        // $montantprelev[]=$mtpreleve;
                        // $nomassure[]=$ndest;
                        $b++;

                        /***********************INSERTION**************************/
                        // $numencaiss = 'AA';
                        $numencaiss = generer_code_encaissement('encaissement', 'numencais', 'E0', 6);
                        $donnees = [
                                    'numencais' => $numencaiss,
                                    'codop' => $codop ?? NULL,
                                    'typencais' => 2,
                                    'sequence' => $sequence ?? NULL,
                                    'codguich' => $codguich ?? NULL,
                                    'ncpte' => $ncpte ?? NULL,
                                    'ndest' => $ndest ?? NULL,
                                    'typeprel' => $typeprel ?? NULL,
                                    'libel' => $libel ?? NULL,
                                    'mtpreleve' => $mtpreleve ?? '0',
                                    'codetraite' => $codetraite ?? NULL,
                                    'datenregistre' => $datenregistre ?? NULL,
                                    'taux' => $taux ?? NULL,
                                    'datexe' => $datexe ?? NULL,
                                    'comapport' => 0,
                                    'comsyndic' => 0,
                                    'nmois' => $nmois ?? NULL,
                                    'nannee' => $nannee ?? NULL,
                                    'matricule' => $matricule ?? NULL,
                                    'codbranche' => $codbranche ?? NULL,
                                    'codbanq' => $codbanq ?? NULL,
                                    'numcli' => $numcli ?? NULL,
                                    'etatanul' => 0,
                                    'codoper' => 2,
                                    'numcompaie' => $numcompaie ?? NULL
                                    ];
                        $all_model->add_ligne('encaissement', $donnees);
                    }
                    else   //Sinon, on indique qu'on a franchi la première ligne
                    {
                        $premiereLigne = false;
                    }
                    //SCRIPT DE GENERATION DU CODE D'ENCAISSEMENT **********************************
                }

                # LES REQUETES A EXECUTER


            }
        }
	/******************************************************************************************************************/
    }
    public function afficher_resultat_commissions(Request $req)
    {
        $all_model = new All_model();

        $choisir = $req->input('commercial');
        $choisirbranche = $req->input('branche') ?? '';
        $datedebut = $req->input('date_debut') ?? '';
        $datefin = $req->input('date_fin') ?? '';
        $signe = $req->input('signe') ?? '';
        $typop = $req->input('typop') ?? '';
        $codclient = $req->input('societe') ?? '';
        $syndicat = $req->input('syndicat') ?? '';

        if(($datedebut)&&($datefin)){$filtrer = 1;}else{$filtrer = 0;}

        $recupmont = 0;
        $somtot = 0;
        $interpret = "";
        $lieu = "";
        $mtforfait = 0;
        $montapayer = 0;
        $netapyer = 0;
        $mtp = 0;

        if($syndicat == 0)
        {
            //////////////////////////////////////// CALCUL LES COMMISSIONS DES FOCNTIONNAIRES DU COMMERCIAL
            if($typop == 1)
            {
                if($filtrer == 1)
                {
                    $sql = $all_model->liste_commissions_fonctionnaire_par_date($choisirbranche, $choisir, $datedebut, $datefin);
                }
                else
                {
                    $sql = $all_model->liste_commissions_fonctionnaire_sans_date($choisirbranche, $choisir, $datedebut, $datefin);
                }
            }////fin if ($typop == 1)

            //////////////////////////////////////// CALCUL LES COMMISSIONS DES FOCNTIONNAIRES DU COMMERCIAL
            if($typop == 3)
            {
                $sql = $all_model->liste_commissions_confort($choisirbranche, $choisir, $datedebut, $datefin);
            } ////fin if ($typop == 3)

            /////////////////////////////////////////////CALCUL DE COMMISSIONS DES SOCIETES DU COMMERCIAL
            if($typop == 2)
            {
                //////////////////recherche entre 2 date
                if($filtrer == 1)
                {
                    if ($signe == 1)/// AFFICHER TOUTES LES SOCIETES DE L'APPORTEUR
                    {
                        $sql = $all_model->liste_commissions_toutes_societes_privees_commercial($choisirbranche, $choisir, $datedebut, $datefin);
                    }////fin   if ($signe == 1)  /// AFFICHER TOUTES LES SOCIETES DE L'APPORTEUR

                    if ($signe == 2)/// AFFICHER UNE SOCIETE DE L'APPORTEUR
                    {
                        $sql = $all_model->liste_commissions_une_societes_privees_commercial($choisirbranche, $choisir, $datedebut, $datefin, $codclient);
                    }/////fin  if ($signe == 2)/// AFFICHER UNE SOCIETE DE L'APPORTEUR

                    if ($signe == 3)/// AFFICHER TOUTE LES SOCIETES DE L'APPORTEUR SAUF CELUI CHOISIE
                    {
                        $sql = $all_model->liste_commissions_toutes_societes_privees_commercial_sauf_celle_choisie($choisirbranche, $choisir, $datedebut, $datefin, $codclient);
                    }/////fin  if ($signe == 3) /// AFFICHER TOUTE LES SOCIETES DE L'APPORTEUR SAUF CELUI CHOISIE
                }/////fin  if ($filtrer == 1)
                else
                {
                    ////////AFFICHER LES VERSEMENTS DES SOCIETES SANS PERIODES
                    if ($signe == 1)
                    {
                        $sql = $all_model->liste_versements_societes_sans_date($choisirbranche, $choisir);
                    }////fin   if ($signe == 1)

                    if ($signe == 2)
                    {
                        $sql = $all_model->liste_versements_societes_signe_2($choisirbranche, $choisir, $codclient);
                    }/////fin  if ($signe == 2)


                    if ($signe == 3)
                    {
                        $sql = $all_model->liste_versements_societes_signe_3($choisirbranche, $choisir, $codclient);
                    }/////fin  if ($signe == 3)
                }
            }//////fin if ($typop == 2)
        } /////////////////////////////////////////////////////////////////if ($syndicat == 0)
        else ///////////// CALCUL DES COMMISSION DES SYNDICATS Wills ici
        {
            if($typop == 1)
            {
                if($filtrer == 1)
                {
                    //////////////////recherche entre 2 date
                    $sql = $all_model->liste_commissions_syndicat_par_date($choisirbranche, $choisir, $datedebut, $datefin);
                }
                else
                {
                    $sql = $all_model->liste_commissions_syndicat_sans_date($choisirbranche, $choisir, $datedebut, $datefin);
                }
            }else////fin if ($typop == 1)
            {
                echo '
                        <span style="width:100%; font-size: 14pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="badge bg-warning bg-glow">
                            <i class="tf-icons ti ti-x ti-xs me-1"></i>Aucune correspondance trouvée pour les syndicats sociétés privées.
                        </span>
                    ';
                exit();
            } ///////////////////////////////// fin else if ($syndicat == 1)
        }

        $i = 0;
        $b = 1;
        $netapyer = 0;
        $donnees = $sql;

        # SERIALISATION DES DONNEES ET MISE EN SESSION
        Session::put('choisir', serialize($choisir));
        Session::put('syndicat', serialize($syndicat));
        Session::put('donnees_commissions', serialize($donnees));
        Session::put('typop', serialize($typop));
        Session::put('codclient', serialize($codclient));
        Session::put('date_debut', serialize($datedebut));
        Session::put('date_fin', serialize($datefin));
        Session::save();
        if(count($donnees) > 0)
        {
            if($typop==3){
                echo '
                <style>
                    .modern-table {
                        width: 100%;
                        border-collapse: separate;
                        border-spacing: 0;
                        background: #fff;
                        border-radius: 0.7rem;
                        overflow: hidden;
                        font-size: 1.04rem;
                        box-shadow: 0 1px 4px rgba(7,52,96,0.06);
                    }
                    .modern-table thead th {
                        position: sticky;
                        top: 0;
                        background: #073460;
                        color: #fff;
                        font-weight: 700;
                        padding: 0.85rem 0.5rem;
                        border-bottom: 2px solid #5bccf6;
                        z-index: 2;
                        text-align: center;
                        letter-spacing: 0.5px;
                        font-size: 1.08rem;
                    }
                    .modern-table tbody tr {
                        transition: background 0.18s, box-shadow 0.18s;
                    }
                    .modern-table tbody tr:nth-child(even) {
                        background-color: #eaf6fb;
                    }
                    .modern-table tbody tr:nth-child(odd) {
                        background-color: #fff;
                    }
                    .modern-table tbody tr:hover {
                        background: #d6f5ff;
                        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
                    }
                    .modern-table td {
                        padding: 0.7rem 0.5rem;
                        text-align: center;
                        border-bottom: 1px solid #e3eafc;
                        color: #073460;
                        font-size: 1.01rem;
                        vertical-align: middle;
                    }
                    .modern-table th, .modern-table td {
                        font-size: 1.01rem;
                    }
                    @media (max-width: 900px) {
                        .modern-table th, .modern-table td {
                            font-size: 0.95rem;
                        }
                    }
                </style>
                <span style="width: 100%; font-size: 14pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="badge bg-success bg-glow"><i class="tf-icons ti ti-list ti-xs me-1"></i> Affichage du résultat</span>
                    <div class="mb-3"></div>
                    <div style="border-bottom: 2px solid #58b8e5; border-top: 6px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                    <div style="overflow:auto; width:100%; border-radius:5px" class="card">
                        <div class="card-datatable text-nowrap" style="border-radius:5px; overflow:auto; height: 500px; width:100%; border-radius:5px" >
                            <table id="" class="modern-table ">
                            <thead>
                                <th><strong>N°</strong></th>
                                <th><strong>Matricule</strong></th>
                                <th><strong>Client</strong></th>
                                <th><strong>Lieu Prelev</strong></th>
                                <th><strong>Prime AD</strong></th>
                                <th><strong>NBR PREL</strong></th>
                                <th><strong>COM</strong></th>
                                <th><strong>NAP</strong></th>
                            </thead>
                        <tbody>
                ';
            } else{
                echo '
                <style>
                    /* Appliquer un style aux lignes paires */
                    tr:nth-child(even)
                    {
                        background-color: #d6f5ff;
                    }

                    /* Appliquer un style aux lignes impaires */
                    tr:nth-child(odd)
                    {
                        background-color: #fff;
                    }
                </style>
                <span style="width: 100%; font-size: 14pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="badge bg-success bg-glow"><i class="tf-icons ti ti-list ti-xs me-1"></i> Affichage du résultat</span>
                    <div class="mb-3"></div>
                    <div style="border-bottom: 2px solid #58b8e5; border-top: 6px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                    <div style="overflow:auto; width:100%; border-radius:5px" class="card">
                        <div class="card-datatable text-nowrap" style="border-radius:5px; overflow:auto; height: 500px; width:100%; border-radius:5px" >
                            <table id="" class="table ">
                            <thead>
                                <th><strong>Cochez</strong></th>
                                <th><strong>N°</strong></th>
                                <th><strong>Date</strong></th>
                                <th><strong>Matricule</strong></th>
                                <th><strong>Client</strong></th>
                                <th><strong>Lieu Prelev</strong></th>
                                <th><strong>Prime AD</strong></th>
                                <th><strong>Taux</strong></th>
                                <th><strong>Com HT</strong></th>
                                <th><strong>ComBrut</strong></th>
                                <th><strong>Taxe</strong></th>
                                <th><strong>NAP</strong></th>
                            </thead>
                        <tbody>
                ';
            }

            foreach($donnees as $row)
            {
                if ($syndicat == 0)
                {
                    if($typop == 1)
                    {
                        $mtforfait=$row->mtforfait;
                        $interpret=$row->designation;
                        $ndest=$row->nomassure;
                        $numenc = $row->numencais;
                        if ($interpret=="PAYE")
                        {
                            if ($mtforfait!=0)
                            {
                                $mt = $row->mtprod;
                                $comht=0;
                                $tauxc=0;
                                $combrut=0;
                                $taxe=0;
                                $comapaye=$mtforfait;
                                $primht=$mtforfait;
                            }
                            else
                            {
                                $recupmont = $row->mtprod;
                                if ($choisir=='CO005')
                                {
                                    if ($recupmont == 15800)
                                    {
                                        // $mt = 20000;
                                        $mt=$row->mtprod;
                                    }
                                    else
                                    {
                                        if($recupmont == 17850)
                                        {
                                            // $mt = 20000;
                                            $mt=$row->mtprod;
                                        }
                                        else
                                        {
                                            if($recupmont == 9825)
                                            {
                                                // $mt = 20000;
                                                $mt=$row->mtprod;
                                            }else
                                            {
                                                $mt = $row->mtprod;
                                            }
                                        }
                                    }
                                }
                                else //
                                {
                                    if ($choisir=='CO008')
                                    {
                                        if($recupmont==17850)
                                        {
                                            // $mt =40000;
                                            $mt=$row->mtprod;
                                        }else
                                        {
                                            if($recupmont==9825)
                                            {
                                                $mt=$row->mtprod;
                                                // $mt = 20000;
                                            }else if($recupmont==15800)
                                            {
                                                // $mt = 30665;
                                                $mt=$row->mtprod;
                                            }else
                                            {
                                                $mt = $row->mtprod;
                                            }
                                        }
                                    }
                                    else
                                    {
                                        $mt = $row->mtprod;
                                    }

                                }
                                $comht=round(($mt/1.145));//COMMISSION BRUTE
                                $tauxc= $row->tauxcom;
                                $combrut=round(($comht*$tauxc)/100);
                                $taxe=round(($combrut*7.5)/100);
                                $comapaye=$combrut-$taxe;
                                $primht=$mt-round(($mt*0.18));



                            }
                        }else
                        {

                            $mt =0;
                            $comht=round(($mt/1.145));//COMMISSION BRUTE
                            $tauxc= $row->tauxcom;
                            $combrut=round(($comht*$tauxc)/100);
                            $taxe=round(($combrut*7.5)/100);
                            $comapaye=$combrut-$taxe;
                            $primht=$mt-round(($mt*0.18));
                        }

                            // $netapyer  = $netapyer + $comapaye;
                            if($typop == 3){
                            $mt = $row->mtpreleve;
                            $netapyer = $netapyer + 500;
                            } else {
                                $netapyer  = $netapyer + $comapaye;
                            }
                            $somtot=$somtot + $comapaye;
                            $cbank= $row->codbanq;
                            $nombank = $all_model->get_field_by_id('banque', 'libcourt', 'codbanq', $cbank);
                            // $color = $i % 2 == 0 ? "info" :"default";
                            //print_r ($row);

                        echo "<tr>
                                <td>".$numenc."</td>
                                <td>".$b."</td>
                                <td>".date_fr($row->datexe)."</td>
                                <td>".$row->matricule."</td>
                                <td>".$row->nomassure."</td>
                                <td>".$nombank."</td>
                                <td>".$mt."</td>
                                <td>".$tauxc."</td>
                                <td>".$comht."</td>
                                <td>".$combrut."</td>
                                <td>".$taxe."</td>
                                <td>".$comapaye."</td>
                            </tr>";
                    }/////fin calcul commission fonctionnaire

                    if ($typop == 2)
                    {
                        $mt = $row->mtpreleve;
                        $numenc = $row->numencais;
                        if ($codclient == 68)
                        {$comht=round(($mt/1.03));}//COMMISSION BRUTE
                        else
                        {$comht=round(($mt/1.145));}//COMMISSION BRUTE
                        $tauxc= $row->tauxcom;
                        $combrut=round(($comht*$tauxc)/100);
                        $taxe=round(($combrut*7.5)/100);
                        $comapaye=$combrut-$taxe;
                        $netapyer=$netapyer+$comapaye;
                        $lieu="CAISSE";
                        $color = $i % 2 == 0 ? "info" :"default";
                                        //print_r ($row);

                        echo "<tr class=$color>
                            <td>".$numenc."</td>
                            <td>".$b."</td>
                            <td>".date_fr($row->datexe)."</td>
                            <td>".$row->numcli."</td>
                            <td>".$row->nomcli."</td>
                            <td>".$lieu."</td>
                            <td>".$mt."</td>
                            <td>".$tauxc."</td>
                            <td>".$comht."</td>
                            <td>".$combrut."</td>
                            <td>".$taxe."</td>
                            <td>".$comapaye."</td>
                        </tr>";

                    }/////fin calcul commission prive

                    if ($typop == 3)
                    {
                        $mt = $row->mtpreleve;
                        // $numenc = $row->numencais;
                        $cbank= $row->codbanq;
                        $nombank = $all_model->get_field_by_id('banque', 'libcourt', 'codbanq', $cbank);
                        if ($codclient == 68)
                        {$comht=round(($mt/1.03));}//COMMISSION BRUTE
                        else
                        {$comht=round(($mt/1.145));}//COMMISSION BRUTE

                        $comapaye=500 * $row->nbr;
                        $netapyer=$netapyer+$comapaye;
                        $lieu="CAISSE";
                        $color = $i % 2 == 0 ? "info" :"default";
                        //print_r ($row);
                        echo "<tr>
                                <td>".$b."</td>
                                <td>".$row->matricule."</td>
                                <td>".$row->nomassure."</td>
                                <td>".$nombank."</td>
                                <td>".$mt."</td>
                                <td>".$row->nbr."</td>
                                <td>500</td>
                                <td>".$comapaye."</td>
                            </tr>";
                    }/////fin calcul commission confort

                }///////////////if ($syndicat == 0)

                else
                {
                    $interpret = $row->libcourt;
                    if($interpret=="PAYE")
                    {
                        $mt=$row->libcourt;
                        $comapaye= $row->mtprod;
                    }
                    else
                    {
                        $mt =0;
                        $comapaye= $mt;
                    }
                    $tauxc= 0;
                    $primht= 0;
                    $comht= 0;
                    $combrut= 0;
                    $comht=0;
                    $taxe=0;
                    $numenc = $row->numencais;
                    $somtot=$somtot+$comapaye;
                    $cbank =  $row->codbanq;
                    $nombank = $all_model->get_field_by_id('banque', 'libcourt', 'codbanq', $cbank);
                    $netapyer=$netapyer + $comapaye;
                    $color = $i % 2 == 0 ? "info" :"default";
                                    //print_r ($row);

                    echo "<tr class=$color>
                            <td>".$numenc."</td>
                            <td>".$b."</td>
                            <td>".date_fr($row->datexe)."</td>
                            <td>".$row->matricule."</td>
                            <td>".$row->nomassure."</td>
                            <td>".$nombank."</td>
                            <td>".$mt."</td>
                            <td>".$tauxc."</td>
                            <td>".$comht."</td>
                            <td>".$combrut."</td>
                            <td>".$taxe."</td>
                            <td>".$comapaye."</td>
                        </tr>";
                }
                $i++;
                $b++;
            }

            echo '          </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <center style="">
                <div class="card" style="border-radius: 1.2rem;
        box-shadow: 0 4px 24px rgba(7,52,96,0.13), 0 1.5px 6px rgba(91,204,246,0.13);
        border: 2.5px solid #58b8e5;
        background: linear-gradient(120deg, #fafdff 80%, #eaf6fb 100%);
        font-weight: bold;
        font-size: 1.25rem;
        color: #073460;
        margin: 1.7rem auto 1.2rem auto;
        width: 370px;
        padding: 1.2rem 0.7rem;
        text-align: center;
        transition: box-shadow 0.2s;">
                    Net à payer : '.number_format($netapyer, 0, ',', '.').' F.CFA
                </div>
            </center>
            <div class="mb-3"></div>
            <div id="div_btn_charger_fichier" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                <br>
                <center>
                    <button style="background: #07c46c;
        color: #fff" onclick="enregistrer_donnees_commissions();" type="button" class="btn btn-success waves-effect waves-light">
                        <i class=\'menu-icon tf-icons ti ti-check\'></i> Enregistrer les données
                    </button>
                    <a target="_blank" href="'.config('app.url').'imprime_donnees_commissions" style=background: #073460;
        color: #fff;" class="btn btn-info waves-effect waves-light">
                        <i class=\'menu-icon tf-icons ti ti-printer\'></i> Imprimer fiche
                    </a>
                    <button style="background: #ff5e62;
        color: #fff;" onclick="appelle_page(\'validation_commissions\');" type="button" class="btn btn-youtube waves-effect waves-light">
                        <i class=\'menu-icon tf-icons ti ti-x\'></i> Annuler l\'opération
                    </button>
                </center>
                <br>
                <input type="hidden" name="somtot" id="somtot" value="'.$netapyer.'">
            </div>
            ';
            exit();
        }else
        {
            echo '
                    <span style="width:100%; font-size: 14pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="badge bg-warning bg-glow">
                        <i class="tf-icons ti ti-x ti-xs me-1"></i>Aucune donnée trouvée pour affichage
                    </span>
                 ';
        }
    }

    public function imprime_donnees_commissions(Request $req)
    {
        $all_model = new All_model();

        # DESERIALISATION DE L'OBJET RECUPERE
        $page_data['choisir'] = $choisir = unserialize(Session::get('choisir'));
        $page_data['syndicat'] = $syndicat = unserialize(Session::get('syndicat'));
        $page_data['typop'] = $typop = unserialize(Session::get('typop'));
        $page_data['donnees'] = $donnees = unserialize(Session::get('donnees_commissions'));
        $page_data['codclient'] = $codclient = unserialize(Session::get('codclient'));
        $page_data['date_debut'] = $date_debut = unserialize(Session::get('date_debut')) ?? "";
        $page_data['date_fin'] = $date_fin = unserialize(Session::get('date_fin')) ?? "";
        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_comptabilite/etats/pdf/etat_commissions', $page_data);
        return $pdf->stream('Etat des commissions.pdf');
    }



    public function enregistrer_donnees_commissions(Request $req)
    {
        $all_model = new All_model();
        $choisir = $req->input('commercial');
        $choisirbranche = $req->input('branche') ?? '';
        $datedebut = $req->input('date_debut') ?? '';
        $datefin = $req->input('date_fin') ?? '';
        $signe = $req->input('signe') ?? '';
        $typop = $req->input('typop') ?? '';
        $codclient = $req->input('societe') ?? '';
        $syndicat = $req->input('syndicat') ?? '';

        # RECUPERATION DU MONTANT TOTAL DES COMMISSIONS
        $somtota = $req->input('somtot') ?? '0';
        // var_dump($somtot); exit;

        if(($datedebut)&&($datefin)){$filtrer = 1;}else{$filtrer = 0;}

        $recupmont = 0;
        $somtot = 0;
        $interpret = "";
        $lieu = "";
        $mtforfait = 0;
        $montapayer = 0;
        $netapyer = 0;
        $mtp = 0;



        if($syndicat == 0)
        {
            if($typop == 1)
            {
                if($filtrer == 1)
                {
                    $sql = $all_model->liste_commissions_fonctionnaire_par_date($choisirbranche, $choisir, $datedebut, $datefin);
                }
                else
                {
                    $sql = $all_model->liste_commissions_fonctionnaire_sans_date($choisirbranche, $choisir, $datedebut, $datefin);
                }
            }////fin if ($typop == 1)

            if($typop == 3)
            {
                $sql = $all_model->liste_commissions_confort_pour_enregistrer($choisirbranche, $choisir, $datedebut, $datefin);

            } ////fin if ($typop == 3)

            ////////////societe prive   signe
            if($typop == 2)
            {
                //////////////////recherche entre 2 date
                if($filtrer == 1)
                {
                    if ($signe == 1)/// AFFICHER TOUTES LES SOCIETES DE L'APPORTEUR
                    {
                        $sql = $all_model->liste_commissions_toutes_societes_privees_commercial($choisirbranche, $choisir, $datedebut, $datefin);
                    }////fin   if ($signe == 1)  /// AFFICHER TOUTES LES SOCIETES DE L'APPORTEUR

                    if ($signe == 2)/// AFFICHER UNE SOCIETE DE L'APPORTEUR
                    {
                        $sql = $all_model->liste_commissions_une_societes_privees_commercial($choisirbranche, $choisir, $datedebut, $datefin, $codclient);
                    }/////fin  if ($signe == 2)/// AFFICHER UNE SOCIETE DE L'APPORTEUR

                    if ($signe == 3)/// AFFICHER TOUTE LES SOCIETES DE L'APPORTEUR SAUF CELUI CHOISIE
                    {
                        $sql = $all_model->liste_commissions_toutes_societes_privees_commercial_sauf_celle_choisie($choisirbranche, $choisir, $datedebut, $datefin, $codclient);
                    }/////fin  if ($signe == 3) /// AFFICHER TOUTE LES SOCIETES DE L'APPORTEUR SAUF CELUI CHOISIE
                }/////fin  if ($filtrer == 1)
                else
                {
                    ////////AFFICHER LES VERSEMENTS DES SOCIETES SANS PERIODES
                    if ($signe == 1)
                    {
                        $sql = $all_model->liste_versements_societes_sans_date($choisirbranche, $choisir);
                    }////fin   if ($signe == 1)

                    if ($signe == 2)
                    {
                        $sql = $all_model->liste_versements_societes_signe_2($choisirbranche, $choisir, $codclient);
                    }/////fin  if ($signe == 2)


                    if ($signe == 3)
                    {
                        $sql = $all_model->liste_versements_societes_signe_3($choisirbranche, $choisir, $codclient);
                    }/////fin  if ($signe == 3)
                }
            }//////fin if ($typop == 2)
        } /////////////////////////////////////////////////////////////////if ($syndicat == 0)
        else
        {

            if($typop == 1)
            {
                if($filtrer == 1)
                {
                    //////////////////recherche entre 2 date
                    $sql = $all_model->liste_commissions_syndicat_par_date($choisirbranche, $choisir, $datedebut, $datefin);
                }
                else
                {
                    $sql = $all_model->liste_commissions_syndicat_sans_date($choisirbranche, $choisir, $datedebut, $datefin);
                }
            }
        }	///////////////////////////////// fin else if ($syndicat == 1)

        ////////////////insertion commissionvalid/////////////////////////////////////
        $d = date("Y-m-d");
        $codvalidrech="";
        $vef = $all_model->max_commission_valid();
        $codvalidrech= $vef[0]->numcomvalid;

        //recuperation du prefixe CO
        //$coupe1=substr($codvalidrech, 0, 3);
        $coupe1="CV";

        //recuperation des 3 chiffres
        $chaine = $codvalidrech;
        preg_match_all('#[0-9]+#',$chaine,$extract);
        $nombre = $extract[0][0];
        //dernier matricule +1
        $m1=$nombre +1 ;
        $m1 = sprintf( "%07d", $m1 );
        $code1=$coupe1.$m1;
        $paye=0;
        $numpaie="";

        # INSERTION DANS LA TABLE commissionvalid Wills ici
        $donnees = [
                    'numcomvalid' => $code1,
                    'datevalid' => $d ?? NULL,
                    'montcom' => $somtota,
                    'codcom' => $choisir ?? NULL,
                    'paye' => $paye ?? NULL,
                    'numcompaie' => $numpaie ?? NULL,
                    'codbranche' => 0,
                    'codoper' => 0,
                    'pub' => 0
                    ];
        $all_model->add_ligne('commissionvalid', $donnees);
        /////////////////////////////////fin insertion////////////////////////////////////////////////////

        $donnees = $sql;

        $i=0;
        foreach($donnees as $row)
        {
            $vef_commission = $all_model->max_commission();
            $codcomrech= $vef_commission[0]->numcommi;

            //recuperation du prefixe CO
            $coupe=substr($codcomrech, 0, 3);

            //recuperation des 3 chiffres
            $chaine = $codcomrech;
            preg_match_all('#[0-9]+#',$chaine,$extract);
            $nombre = $extract[0][0];
            //dernier matricule +1
            $m1=$nombre +1 ;
            $m1 = sprintf( "%07d", $m1 );
            $code=$coupe.$m1;

            if ($syndicat == 0)
            {
                if ($typop == 1)
                {
                    $mt = $row->mtpreleve;
                    //COMMISSION HT
                    $comht=round(($mt/1.145));//COMMISSION BRUTE
                    //COMBRUT=Arrondi((COMHT*REQ_DATA.TAUXCOM)/100)
                    $tauxc= $row->tauxcom;
                    $combrut=round(($comht*($tauxc/100)));
                    $taxe=round(($combrut*7.5)/100);
                    $comapaye=$combrut-$taxe;
                    $primht=$mt-round(($mt*0.18));
                    $numencais=$row->numencais;
                }/////fin calcul commission fonctionnaire

                if($typop == 3){
                    $mt = $row->mtpreleve;
                    $numencais=$row->numencais;
                    $comapaye=500;
                }

                if ($typop == 2)
                {
                    $mt = $row->mtpreleve;
                    //COMMISSION HT
                    $comht=round(($mt/1.145));//COMMISSION BRUTE
                    //COMBRUT=Arrondi((COMHT*REQ_DATA.TAUXCOM)/100)
                    $tauxc= $row->tauxcom;
                    $combrut=round(($comht*($tauxc/100)));
                    $taxe=round(($combrut*7.5)/100);
                    $comapaye=$combrut-$taxe;
                    $primht=$mt-round(($mt*0.18));
                    $numencais=$row->numencais;
                }/////fin calcul commission prive
            }///////////////if ($syndicat == 0)
            else
            {
                $tauxc= 0;
                $primht= 0;
                $comht= 0;
                $combrut= 0;
                $tauxc= 0;
                $comapaye= $row->mtpreleve;
                $numencais=$row->numencais;
            }

            // $somtot=$somtot+$comapaye;
            // $cbank= $row->codbanq;
            // $nombank = $all_model->get_field_by_id('banque', 'libcourt', 'codbanq', $cbank);
            # $res1['libcourt'];

            $comapport=1;
            $comsyndic=1;
            $nbmois=12;
            $dat=$row->datexe;

            $donnees = [
                    'numcommi' => $code,
                    'primht' => $primht ?? NULL,
                    'nbmois' => $nbmois,
                    'primettc' => $primht ?? NULL,
                    'combrut' => $combrut ?? NULL,
                    'taxe' => $combrut ?? NULL,
                    'comht' => $comht ?? NULL,
                    'nap' => $comapaye ?? NULL,
                    'datpaie' => $d ?? NULL,
                    'dateop' => $dat ?? NULL,
                    'numencais' => $numencais ?? NULL,
                    'numcompaie' => $numcompaie ?? NULL,
                    'numcomvalid' => $code1 ?? NULL
                        ];
            $all_model->add_ligne('commission', $donnees);
            Session::forget('donnees_commissions');
            Session::save();
            if($syndicat == 0)
            {
                if($typop==3){
                    $data_group = ['comapport' => 112];
                    $all_model->update_ligne('encaissement', $data_group, 'numencais', $numencais);
                } else{
                    $data_group = ['comapport' => 1];
                    $all_model->update_ligne('encaissement', $data_group, 'numencais', $numencais);
                }

            }else
            {
                $data_group = ['comsyndic' => 1];
                $all_model->update_ligne('encaissement', $data_group, 'numencais', $numencais);
            }
        }

    }
    public function afficher_resultat_paiement_commissions(Request $req)
    {
        $all_model = new All_model();
        $commercial = $req->input('commercial');

        # RECUPERATION DES DONNEES
        $donnees = $page_data['donnees'] = $all_model->recherche_comissions_non_payes($commercial);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_comptabilite/commissions/resultat_commissions_non_payees', $page_data);
    }

    public function enregistrer_paiement_commissions(Request $req)
    {
        $all_model = new All_model();
        $choisir = $req->input('commercial');
        $numcomval = $req->input('code_commission');
        $montcom = $req->input('montant_commission');
        $liboper = $req->input('operation');
        $montant_a_deduire = $req->input('montant_a_deduire');
        $datregle = $req->input('date_reglement');
        $netpaye = $req->input('nap');
        $rechban = $req->input('banque');
        $numchek = $req->input('numero_cheque');
        $motifregle = $req->input('motif');
        // $typregle = $req->input('mode_paiement');
        $typregle = 1;
        $pub = $req->input('pub');
        $mois = date("m");
        $annee = date("Y");
        $codbranche = 1;

        $decoup_commercial = explode('|', $choisir);

        $vef = $all_model->dernier_numero_commission();
        $numpaierech = $vef[0]->numcompaie;

        //recuperation du prefixe CO
        $coupe="COP";

        //recuperation des 3 chiffres
        $chaine = $numpaierech;
        preg_match_all('#[0-9]+#',$chaine,$extract);
        $nombre = $extract[0][0];
        //dernier matricule +1
        $m1=$nombre + 1 ;
        $m1 = sprintf( "%07d", $m1 );
        $code=$coupe.$m1;

        $donnees = [
                    'numcompaie' => $code,
                    'dateop' => $datregle ?? NULL,
                    'libel' => $motifregle,
                    'mtpreleve' => $montcom ?? NULL,
                    'typencais' => $typregle ?? NULL,
                    'nchek' => $numchek ?? NULL,
                    'codbanq' => $rechban ?? NULL,
                    'datpaie' => $datregle ?? NULL,
                    'codcom' => $decoup_commercial[0] ?? NULL,
                    'mtcomi' => $netpaye ?? NULL,
                    'codbranche' => $codbranche ?? NULL,
                    'codoper' => $liboper ?? NULL,
                    'pub' => $pub ?? NULL
                    ];
        $all_model->add_ligne('paiecommission', $donnees);

        $data_group = ['paye' => 1, 'numcompaie' => $code, 'codoper' => $liboper];
        $all_model->update_ligne('commissionvalid', $data_group, 'numcomvalid', $numcomval);

        if($typregle == 1)
        {
	        //SCRIPT DE GENERATION DU CODE D'ENCAISSEMENT ******************************************
            $numencaiss = generer_code_encaissement('encaissement', 'numencais', 'E0', 6);
            $typencais = 1;
            ///FIN DU SCRIPT/************************************************************************

            $donnees_encaissement = [
                                    'numencais' => $numencaiss,
                                    'typencais' => $typencais ?? NULL,
                                    'ndest' => $decoup_commercial[1] ?? NULL,
                                    'libel' => $motifregle ?? NULL,
                                    'mtpreleve' => $netpaye ?? 0,
                                    'datenregistre' => $datregle ?? NULL,
                                    'datexe' => $datregle ?? NULL,
                                    'numenreg' => $code ?? NULL,
                                    'nmois' => $mois ?? NULL,
                                    'nannee' => $annee ?? NULL,
                                    'codbanq' => 23,
                                    'etatanul' => 0,
                                    'numcompaie' => $code ?? NULL,
                                    ];
            $all_model->add_ligne('encaissement', $donnees_encaissement);

            # ENREGISTREMENT DANS ORDRE_RECU_COMPTA
            $donnees = [
                'numenreg' => $code,
                'datetirage' => dateheure(3)." ".dateheure(5),
                'action' => 'sortie',
                'login' => session()->get('userdata')['user_name']
                ];
            $all_model->add_ligne('ordre_recu_compta', $donnees);

            # ENVOI SMS
            $sms = "PAIEMENT DE COMMISSION / ".$decoup_commercial[1]." : ".number_format($netpaye, 0, ',', '.')." F.CFA.";
            #envoyer_sms_indice('0707696592', $sms, 2);

            # EMAIL
            $_SESSION['objet'] = "SOGEMAD : NOUVELLE OPERATION DE CAISSE";
            $contenu = [
                        'title' => '',
                        'body' => "
                        <br>
                        <span style='font-size: 12pt;'>
                            <strong>PAIEMENT DE COMMISSION / ".$decoup_commercial[1]." : ".number_format($netpaye, 0, ',', '.')." F.CFA</strong>, le ".date_fr(dateheure(3))." à ".dateheure(5).".
                        </span><br><br>
                        <br>
                        -----
                        <br>
                        <div style='color: #073460; font-size: 8pt;'>
                            Cet e-mail est envoyé de manière automatique. Il n'est donc pas possible d'y répondre en retour.</a>
                        </div>"
                        ];
            \Mail::to("lukdio@caresogemad.net")->send(new \App\Mail\ContactMail($contenu));
            \Mail::to("noreply@caresogemad.net")->send(new \App\Mail\ContactMail($contenu));
            echo $code;
 		}
    }

    public function modification_sinistre(Request $req)
    {
        $all_model = new All_model();
        $complementaire = $req->input('complementaire') ?? "";
        $prefinancee = $req->input('prefinancee') ?? "";
        $client_modif_sinistre = $req->input('client_modif_sinistre') ?? "";
        $medecin_modif_sinistre = $req->input('medecin_modif_sinistre') ?? "";
        $typfact_modif_sinistre = $req->input('typfact_modif_sinistre') ?? "";
        $refact = $req->input('refact') ?? "";
        $datfact = $req->input('datfact') ?? "";
        $datcrea = $req->input('datcrea') ?? "";
        $montdepot = $req->input('montdepot') ?? "";
        $datdep = $req->input('datdep') ?? "";
        $mois = $req->input('mois') ?? "";
        $annee = $req->input('annee') ?? "";
        $num_sinistre_modif = $req->input('num_sinistre_modif') ?? "";
        $periode_conso = $annee."-".$mois;

		$donnees = [
                    'datdep' => $datdep,
                    'datcrea' => $datcrea,
                    'refact' => $refact,
                    'datfact' => $datfact,
                    'numcli' => $client_modif_sinistre,
                    'complement' => $complementaire,
                    'typfact' => $typfact_modif_sinistre,
                    'codmed' => $medecin_modif_sinistre,
                    'prefinance' => $prefinancee,
                    'periodconso' => $periode_conso,
                    'montdepot' => $montdepot,
                    'annee' => $annee
                    ];
        $all_model->update_ligne('recepsin', $donnees, 'numrecep', $num_sinistre_modif);
    }

    public function vide_code_affection(Request $req)
    {
        $all_model = new All_model();
        $page_data['affections'] = $all_model->get_table('affection');
        return view('ajax/_siege/service_sinistre/saisir_bon/recharge_codes_affection', $page_data);
    }

    public function recherche_numbon_decompt(Request $req)
    {
        $all_model = new All_model();
        $numbon_recherche = $req->input('numbon_recherche') ?? "";
        $page_data['option'] = $req->input('option') ?? "";
        $resultat = $page_data['resultat'] = $all_model->rechercher_bon_dans_decompt($numbon_recherche);
        return view('ajax/_siege/service_sinistre/valider_facture/resultat_recherche_numero_bon_decompt', $page_data);
    }

    public function modifier_le_bon_decompt(Request $req)
    {
        $all_model = new All_model();
        $details_bon = $req->input('details_bon') ?? "";
        $details_bon_info = $page_data['details_bon'] = (object) $details_bon;
        $page_data['typebon'] = '';
        $page_data['option'] = $req->input('option') ?? "";

        $codpresta = $details_bon_info->codpresta;
        $coupee = $page_data['coupee'] = substr($codpresta, -1);
        if($coupee == 'P')
        {
			// $page_data['medicaments'] = $all_model->get_table('pharmaprod');
			$page_data['motifs'] = $all_model->get_table('motifs_rejet');
			$page_data['medecins'] = $all_model->get_table_where('medecin', 'codpresta', 1);
			$page_data['bon_pharmacie'] = 'oui';
		}

        $page_data['affections'] = $all_model->get_table('affection');
        $page_data['motifs_rejet'] = $all_model->get_table('motifs_rejet');

        return view('ajax/_siege/service_sinistre/valider_facture/form_modifie_bon_decompt', $page_data);
    }

    public function modifier_le_bon_dans_decompt(Request $req)
    {
        $all_model = new All_model();

        $numsin = $req->input('numsin') ?? "";
        $numbon = $req->input('numbon') ?? "";
        $mtexclu = $req->input('mtexclu') ?? 0;
        $mtsoin = $req->input('mtsoin') ?? 0;
        $mtremb = $req->input('mtremb') ?? 0;
        $mtconv = $req->input('mtconv') ?? 0;
        $motif = $req->input('motif') ?? "";
        $taux = $req->input('taux') ?? "";
        $liste_codes_affection_saisie_bon = $req->input('liste_codes_affection_saisie_bon') ?? "";
        // var_dump($liste_codes_affection_saisie_bon); exit;

        if(!empty($liste_codes_affection_saisie_bon))
        {
            # SUPPRESSION DES ANCIENS CODES D'AFFECTION
            $all_model->delete_ligne('detailpath', 'numbon', $numbon);
            # ENREGISTREMENT DES CODES D'AFFECTION
            foreach($liste_codes_affection_saisie_bon as $value)
            {
                $data = [
                            'codpat' => $value,
                            'numbon' => $numbon
                        ];
                $all_model->add_ligne('detailpath', $data);
            }
        }

        # MODIFICATION DU BON
        $donnees = [
                    'numrecep' => $numsin,
                    'montbase' => $mtconv,
                    'montsoin' => $mtsoin,
                    'montremb' => $mtremb,
                    'montexcl' => $mtexclu,
                    'tauxpol' => $taux,
                    'motif' => $motif
                ];
        $all_model->update_ligne('decompt', $donnees, 'numbon', $numbon);
    }

    public function recherche_facture_existante(Request $req)
    {
        $all_model = new All_model();
        $comment = $req->input('comment') ?? "";
        $valeur_recherchee = $req->input('valeur_recherchee') ?? "";
        $codpresta_facture_existante = $req->input('codpresta_facture_existante') ?? "";

        if($comment == 'par_numero_reglement'){$suite_req = " AND numregle = '$valeur_recherchee' ";}
        if($comment == 'par_periode'){$suite_req = " AND periodconso = '$valeur_recherchee' ";}
        $resultat = $page_data['resultat'] = $all_model->rechrcher_facture_existante($codpresta_facture_existante, $suite_req);
        // var_dump($resultat); exit;
        if(count($resultat) > 0)
        {
            return view('ajax/_siege/service_sinistre/factures_manuelles/resultat_recherche_factures_existantes', $page_data);
        }else
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="<center><span style=\'font-size: 13pt;\' class=\'badge rounded-pill bg-warning bg-glow\'>Aucune correspondance trouvée.</span></center>">
                ';
        }
    }

    public function visuliser_resultat_recherche_facture(Request $req, $numero_reglement)
    {
        $all_model = new All_model();
        $page_data['numero_reglement'] = $numero_reglement;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_sinistre/etat_bordereau/resultat_recherche_reglement', $page_data)->setPaper('a4', 'landscape');
        return $pdf->stream('Détails de la facture N° '.$numero_reglement.'.pdf');
    }

    public function rechercher_facture(Request $req)
    {
        $all_model = new All_model();
        $critere = $req->input('critere') ?? "";
        $information_fournie = $req->input('information_fournie') ?? "";

        if($critere == 'numero_reception'){$suite_req = " AND recepsin.numrecep = '$information_fournie' ";}
        if($critere == 'numero_facture'){$suite_req = " AND recepsin.refact = '$information_fournie' ";}
        if($critere == 'numero_bon'){$suite_req = " AND decompt.numbon LIKE '%$information_fournie%' ";}
        if($critere == 'numero_reglement'){$suite_req = " AND recepsin.numregle = '$information_fournie' ";}

        $resultat = $page_data['resultat'] = $all_model->rechercher_bons_facture($suite_req);

        if(count($resultat) > 0)
        {
            # SERIALISATION DE L'OBJET POUR LA VALIDATION
            Session::put('donnees_recherche_bons_facture', serialize($resultat));
            Session::put('information_fournie', serialize($information_fournie));
        }else
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="<center><span style=\'font-size: 13pt;\' class=\'badge rounded-pill bg-warning bg-glow\'>Aucune correspondance trouvée.</span></center>">
                ';
            Session::forget('donnees_recherche_bons_facture');
            Session::forget('information_fournie');
        }
    }

    public function resultat_recherche_factures(Request $req)
    {
        $all_model = new All_model();

        # DESERIALISATION DE L'OBJET RECUPERE
        $donnees_recherche_bons_facture = $page_data['donnees_recherche_bons_facture'] = unserialize(Session::get('donnees_recherche_bons_facture'));
        $information_fournie = $page_data['information_fournie'] = unserialize(Session::get('information_fournie'));
        // var_dump($donnees_recherche_bons_facture); exit;
        if(!$donnees_recherche_bons_facture)
        {
            echo "Il semble que les informations fournies ne soient pas correctes ou aucune information n'a été fournie pour afficher un éventuel résultat.";
            exit();
        }

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_sinistre/etat_bordereau/resultat_recherche_factures', $page_data)->setPaper('a4', 'landscape');
        return $pdf->stream('BONS CONCERNES PAR '.$information_fournie.'.pdf');
    }

    public function imprime_liste_totale_des_bons(Request $req, $numregle)
    {
        $all_model = new All_model();
        $suite_req = "";

        $page_data['nomuser'] = session()->get('userdata')['user_first_name'];
        $page_data['today'] = dateheure(3);

        $page_data['donnees_recherche_bons_facture'] = $all_model->liste_totale_des_bons_du_reglement($numregle, $suite_req);
        $information_fournie = $page_data['information_fournie'] = $numregle;

        $title = $page_data['title'] = 'LISTE TOTALE DES BONS POUR LA QUITTANCE N° '.$numregle;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_sinistre/impressions/resultat_recherche_bons_sur_quittance', $page_data)->setPaper('a4', 'landscape');
        return $pdf->stream($title.'.pdf');
    }

    public function imprime_liste_des_bons_avec_exclusion(Request $req, $numregle)
    {
        $all_model = new All_model();
        $suite_req = " AND montexcl > 0 ";

        $page_data['nomuser'] = session()->get('userdata')['user_first_name'];
        $page_data['today'] = dateheure(3);

        $page_data['donnees_recherche_bons_facture'] = $all_model->liste_totale_des_bons_du_reglement($numregle, $suite_req);
        $information_fournie = $page_data['information_fournie'] = $numregle;

        $title = $page_data['title'] = 'LISTE DES BONS AVEC EXCLUSION POUR LA QUITTANCE N° '.$numregle;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_sinistre/impressions/resultat_recherche_bons_sur_quittance', $page_data)->setPaper('a4', 'landscape');
        return $pdf->stream($title.'.pdf');
    }

    public function restreindre_produits_pharmacie(Request $req)
    {
        $all_model = new All_model();
        $numbon = $req->input('numbon') ?? "";

        $resultat_medicaments = $page_data['resultat_medicaments'] = $all_model->recherche_des_produits_servis_sur_le_bon($numbon);

        $codaffection = $all_model->get_table_where('soin', 'numbon', $numbon);
        if(count($codaffection) === 0)
        {
            $codaffection = $all_model->get_table_where('soin_pharma', 'numbon', $numbon);
        }
        $page_data['codaffection'] = $codaffection;

        if(count($page_data['codaffection']) === 0)
        {
            $page_data['codaffection'] = $all_model->get_table('affection');
        }
        $page_data['medecins'] = $all_model->get_table_where('medecin','codpresta','1');
        // var_dump($page_data['codaffection']); exit;
        return view('ajax/_siege/service_sinistre/saisir_bon/form_restriction_produits_pharmacie', $page_data);

        // if(count($resultat) > 0)
        // {
        //     # SERIALISATION DE L'OBJET POUR LA VALIDATION
        //     Session::put('donnees_recherche_bons_facture', serialize($resultat));
        //     Session::put('information_fournie', serialize($information_fournie));
        // }else
        // {
        //     echo '
        //         <input type="hidden" id="status" value="erreur">
        //         <input type="hidden" id="message" value="<center><span style=\'font-size: 13pt;\' class=\'badge rounded-pill bg-warning bg-glow\'>Aucune correspondance trouvée.</span></center>">
        //         ';
        //     Session::forget('donnees_recherche_bons_facture');
        //     Session::forget('information_fournie');
        // }
    }

    public function enregistrer_restriction_medicament(Request $req)
    {
        $all_model = new All_model();

        $medicament_1 = $req->input('medicament_1') ?? "";
        $affections_exclues_1 = $req->input('affections_exclues_1') ?? "";
        $medicament_2 = $req->input('medicament_2') ?? "";
        $affections_exclues_2 = $req->input('affections_exclues_2') ?? "";
        $medicament_3 = $req->input('medicament_3') ?? "";
        $affections_exclues_3 = $req->input('affections_exclues_3') ?? "";
        $medicament_exclu_1 = $req->input('medicament_exclu_1') ?? "";
        $medicament_exclu_2 = $req->input('medicament_exclu_2') ?? "";
        $medicament_exclu_3 = $req->input('medicament_exclu_3') ?? "";

        if($medicament_1 != '')
        {
            $decoup_medicament_1 = explode(' .::. ', $medicament_1);
            // var_dump($decoup_medicament_1); exit;
            $codes_existants = $decoup_medicament_1[3] ?? "";

            $verif = $all_model->get_table_where('pharmaprod', 'pr_code', $decoup_medicament_1[1] ?? '');
            // var_dump($verif); exit;
            if(count($verif) === 0)
            {
                echo '
                        <div class="alert alert-warning d-flex align-items-center" role="alert">
                            <span class="alert-icon text-warning me-2"><i class="ti ti-x ti-xs"></i></span>
                            <strong>Le médicament 1 est incorrectement renseigné. Videz le champ, ressaisissez et sélectionnez le médicament simplement svp.</strong>
                        </div>
                    ';
                exit();
            }

            if($medicament_exclu_1 == 1)
            {
                $donnees = ['rembourse_en_comp' => 1];
                $all_model->update_ligne('pharmaprod', $donnees, 'pr_code', $decoup_medicament_1[1] ?? '');
            }

            if(!empty($affections_exclues_1))
            {
                $codes_affect = "";
                $n = 0;
                $decoup_codes_existants = [];
                if($codes_existants)
                {
                    $decoup_codes_existants = explode('|', $codes_existants);
                }

                foreach($affections_exclues_1 as $value_codes)
                {
                    if (in_array($value_codes, $decoup_codes_existants)){}
                    else
                    {
                        if($n == 0){$codes_affect = $value_codes;}else{$codes_affect .= '|'.$value_codes;}
                        $n++;
                    }
                }
                // echo $n; echo $codes_affect;
                if(($codes_existants)&&($codes_affect))
                {
                    $codes_affect_total = $codes_existants.'|'.$codes_affect;
                    $donnees = ['code_non_conforme' => $codes_affect_total];
                    $all_model->update_ligne('pharmaprod', $donnees, 'pr_code', $decoup_medicament_1[1] ?? '');
                }else
                {
                    $codes_affect_total = $codes_affect;
                    $donnees = ['code_non_conforme' => $codes_affect_total];
                    $all_model->update_ligne('pharmaprod', $donnees, 'pr_code', $decoup_medicament_1[1] ?? '');
                }

            }
        }

        if($medicament_2 != '')
        {
            $decoup_medicament_2 = explode(' .::. ', $medicament_2);
            // var_dump($decoup_medicament_2); exit;
            $codes_existants = $decoup_medicament_2[3] ?? "";

            $verif = $all_model->get_table_where('pharmaprod', 'pr_code', $decoup_medicament_2[1]);
            if(count($verif) === 0)
            {
                echo '
                        <div class="alert alert-warning d-flex align-items-center" role="alert">
                            <span class="alert-icon text-warning me-2"><i class="ti ti-x ti-xs"></i></span>
                            <strong>Le médicament 2 est incorrectement renseigné. Videz le champ, ressaisissez et sélectionnez le médicament simplement svp.</strong>
                        </div>
                    ';
                exit();
            }

            if($medicament_exclu_2 == 1)
            {
                $donnees = ['rembourse_en_comp' => 1];
                $all_model->update_ligne('pharmaprod', $donnees, 'pr_code', $decoup_medicament_2[1]);
            }

            if(!empty($affections_exclues_2))
            {
                $codes_affect = "";
                $n = 0;
                $decoup_codes_existants = [];
                if($codes_existants)
                {
                    $decoup_codes_existants = explode('|', $codes_existants);
                }

                foreach($affections_exclues_2 as $value_codes)
                {
                    if (in_array($value_codes, $decoup_codes_existants)){}
                    else
                    {
                        if($n == 0){$codes_affect = $value_codes;}else{$codes_affect .= '|'.$value_codes;}
                        $n++;
                    }
                }
                // echo $n; echo $codes_affect;
                if(($codes_existants)&&($codes_affect))
                {
                    $codes_affect_total = $codes_existants.'|'.$codes_affect;
                    $donnees = ['code_non_conforme' => $codes_affect_total];
                    $all_model->update_ligne('pharmaprod', $donnees, 'pr_code', $decoup_medicament_2[1]);
                }else
                {
                    $codes_affect_total = $codes_affect;
                }

            }
        }

        if($medicament_3 != '')
        {
            $decoup_medicament_3 = explode(' .::. ', $medicament_3);
            // var_dump($decoup_medicament_3); exit;
            $codes_existants = $decoup_medicament_3[3] ?? "";

            $verif = $all_model->get_table_where('pharmaprod', 'pr_code', $decoup_medicament_3[1]);
            if(count($verif) === 0)
            {
                echo '
                        <div class="alert alert-warning d-flex align-items-center" role="alert">
                            <span class="alert-icon text-warning me-2"><i class="ti ti-x ti-xs"></i></span>
                            <strong>Le médicament 3 est incorrectement renseigné. Videz le champ, ressaisissez et sélectionnez le médicament simplement svp.</strong>
                        </div>
                    ';
                exit();
            }

            if($medicament_exclu_3 == 1)
            {
                $donnees = ['rembourse_en_comp' => 1];
                $all_model->update_ligne('pharmaprod', $donnees, 'pr_code', $decoup_medicament_3[1]);
            }

            if(!empty($affections_exclues_3))
            {
                $codes_affect = "";
                $n = 0;
                $decoup_codes_existants = [];
                if($codes_existants)
                {
                    $decoup_codes_existants = explode('|', $codes_existants);
                }

                foreach($affections_exclues_3 as $value_codes)
                {
                    if (in_array($value_codes, $decoup_codes_existants)){}
                    else
                    {
                        if($n == 0){$codes_affect = $value_codes;}else{$codes_affect .= '|'.$value_codes;}
                        $n++;
                    }
                }
                // echo $n; echo $codes_affect;
                if(($codes_existants)&&($codes_affect))
                {
                    $codes_affect_total = $codes_existants.'|'.$codes_affect;
                    $donnees = ['code_non_conforme' => $codes_affect_total];
                    $all_model->update_ligne('pharmaprod', $donnees, 'pr_code', $decoup_medicament_3[1]);
                }else
                {
                    $codes_affect_total = $codes_affect;
                }

            }
        }
    }

    public function graphes_et_stats(Request $req)
    {
        $all_model = new All_model();
        $page_data['client'] = $all_model->get_table('client');

        # GENERATION DU PDF
        return view('ajax/graphes_stats/form', $page_data);
    }
    public function recherche_stats(Request $req)
    {
        $all_model = new All_model();
        $param = $page_data['param'] = $req->input('param');
        $statModel = new EtatClient();
        if($param == 'assure')
        {
            $annee_client = $page_data['annee'] = $req->input('annee_assure');
            $matricule = $page_data['matricule'] = $req->input('matricule');

            $mois_stat = "";
            $cumul = 0;
            for($m=1; $m<=12; $m++)
            {
                // $police = $all_model->get_field_by_id('police', 'polrempl', 'numcli', $client);
                $mois = $m;
                if(strlen($m) < 2)
                {
                    $mois = "0".$m;
                }
               $mois_stat = $annee_client.'-'.$mois;
               $page_data['donnees'.$m] = $donnees = $all_model->stat_graph_assure($matricule, $mois_stat);
               $cumul += $donnees;
            }
            $page_data['cumul'] = $cumul;
            // var_dump($page_data); exit;

            // return view('ajax/graphes_stats/resultat_recherche_graphes', $page_data);
            return view('ajax/graphes_stats/resultat_recherche_graphes2', $page_data);
        }

        if($param == 'famille')
        {
            $annee_client = $page_data['annee'] = $req->input('annee_famille');
            $matricule = $page_data['matricule'] = $req->input('matricule_famille');

            $mois_stat = "";
            $cumul = 0;
            for($m=1; $m<=12; $m++)
            {
                $numfam = $all_model->get_field_by_id('adherent', 'numfam', 'matricule', $matricule);
                $mois = $m;
                if(strlen($m) < 2)
                {
                    $mois = "0".$m;
                }
               $mois_stat = $annee_client.'-'.$mois;
               $page_data['donnees'.$m] = $donnees = $all_model->stat_graph_famille($numfam, $mois_stat);
               $cumul += $donnees;
            }
            $page_data['cumul'] = $cumul;
            // var_dump($page_data); exit;

            return view('ajax/graphes_stats/resultat_recherche_graphes', $page_data);
        }

        if($param == 'client')
        {
            $annee_client = $page_data['annee'] = $req->input('annee_client');
            $client_id = $page_data['client'] = $req->input('client');
            $client = DB::table("client")->where("numcli" , $client_id)->first();

            // $date_debut = $req->input('date_debut');
            // $date_fin = $req->input('date_fin');

        //     $donnees = [
        //     'beneficiaires_par_filiation_produit' =>  $statModel->getBeneficiairesParFiliationProduit($client_id, 100),
        //     'beneficiaires_ayant_consomme' => $this->getBeneficiairesAyantConsomme($all_model ?? null, $client_id, $date_debut, $date_fin),
        //     'cumul_factures_recues' =>  $statModel->getCumulFacturesRecues($client_id, $date_debut, $date_fin),
        //     'cumul_factures_par_prestataire' =>  $statModel->getCumulFacturesRecuesParPrestataire($client_id, $date_debut, $date_fin, 50),
        //     'etat_factures_mois_mois' =>  $statModel->getEtatFacturesMoisMois($client_id, $date_debut, $date_fin),
        //     'consommations_par_famille_produit' =>  $statModel->getConsommationsParFamilleProduit($client_id, $date_debut, $date_fin),
        //     'consommations_pharmacie' =>  $statModel->getConsommationsPharmacie($client_id, $date_debut, $date_fin),
        //     'pathologies_assures_principaux' =>  $statModel->getPathologiesAssuresPrincipaux($client_id),
        //     'pathologies_beneficiaires' =>  $statModel->getPathologiesBeneficiaires($client_id, 100),
        //     'garanties_par_produit' =>  $statModel->getGarantiesParProduit($client_id, 100),
        // ];

        // $data_graph = [
        //     "label_beneficiaire"=> collect($donnees["beneficiaires_par_filiation_produit"])->pluck('libprod'),
        // ];

        // $label = collect($donnees["beneficiaires_par_filiation_produit"])->pluck('libprod');
        // $values = collect($donnees["beneficiaires_par_filiation_produit"])->pluck('nombre_beneficiaires');

            // return view('etat_client/rapport', compact('donnees', 'client', 'date_debut', 'date_fin', 'label', 'values'));

            $mois_stat = "";
            $cumul = 0;
            for($m=1; $m<=12; $m++)
            {
                $police = $all_model->get_field_by_id('police', 'polrempl', 'numcli',  $client_id);
                $mois = $m;
                if(strlen($m) < 2)
                {
                    $mois = "0".$m;
                }
               $mois_stat = $annee_client.'-'.$mois;
               // $page_data['donnees'.$m] = $donnees = $all_model->stat_graph($police, $mois_stat);
               $page_data['donnees_cons'.$m] = $donnees_cons = $all_model->stat_graph($police, $mois_stat, 'cons');
               $page_data['donnees_ana_rad'.$m] = $donnees_ana_rad = $all_model->stat_graph($police, $mois_stat, 'ana_rad');
               $page_data['donnees_ho'.$m] = $donnees_ho = $all_model->stat_graph($police, $mois_stat, 'ho');
               $page_data['donnees_ma'.$m] = $donnees_ma = $all_model->stat_graph($police, $mois_stat, 'ma');
               $page_data['donnees_ch'.$m] = $donnees_ch = $all_model->stat_graph($police, $mois_stat, 'ch');
               $page_data['donnees_re'.$m] = $donnees_re = $all_model->stat_graph($police, $mois_stat, 're');
               $page_data['donnees_mo'.$m] = $donnees_mo = $all_model->stat_graph($police, $mois_stat, 'mo');
               $page_data['donnees_si'.$m] = $donnees_si = $all_model->stat_graph($police, $mois_stat, 'si');
               $page_data['donnees_sd'.$m] = $donnees_sd = $all_model->stat_graph($police, $mois_stat, 'sd');
               $page_data['donnees_op'.$m] = $donnees_op = $all_model->stat_graph($police, $mois_stat, 'op');
               $page_data['donnees_pharm'.$m] = $donnees_pharm = $all_model->stat_graph($police, $mois_stat, 'pharm');
               $page_data['donnees'.$m] = $donnees_cons + $donnees_ana_rad + $donnees_ho + $donnees_ma + $donnees_ch + $donnees_re + $donnees_mo + $donnees_si + $donnees_sd + $donnees_op + $donnees_pharm;
               $cumul += $donnees_cons + $donnees_ana_rad + $donnees_ho + $donnees_ma + $donnees_ch + $donnees_re + $donnees_mo + $donnees_si + $donnees_sd + $donnees_op + $donnees_pharm;
            }
            $page_data['cumul'] = $cumul;
            // var_dump($page_data); exit;

            return view('ajax/graphes_stats/resultat_recherche_graphes', $page_data);
        }
    }

    public function affiche_plafonds_atteints(Request $req)
    {
        $all_model = new All_model();
        $page_data['assures_plafond_pharm_atteint'] = $all_model->assures_plafond_pharm_atteint();
        return view('ajax/plafond_pharmacie_atteint/resultat_recherche', $page_data);
    }


    public function purger_seuils_pharmacie_mois_precedent(Request $req)
    {
        $mois_precedent = date('Y-m', strtotime('first day of last month'));
        $nb = DB::table('seuils_pharmacie')
            ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$mois_precedent])
            ->delete();

        return response()->json(['success' => true, 'message' => $nb . ' ligne(s) du mois précédent supprimée(s).']);
    }

    public function visualisation_conso_pharmacie_plafond_atteint(Request $req, $matricule)
    {
        $all_model = new All_model();
        $page_data['donnees_visualisation'] = $all_model->visualisation_conso_pharmacie_plafond_atteint($matricule);

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/plafond_pharmacie_atteint/etat', $page_data)->setPaper('a4', 'landscape');
        return $pdf->stream('Consommation en pharmacie.pdf');
    }

    public function traiter_autorisation_plafond_pharmacie(Request $req)
    {
        $all_model = new All_model();
        $page_data['matricule'] = $matricule = $req->input('matricule') ?? "";
        $page_data['nom_fam'] = $nom_fam = $req->input('nom_fam') ?? "";
        $page_data['prenoms'] = $prenoms = $req->input('prenoms') ?? "";
        $page_data['libprod'] = $libprod = $req->input('libprod') ?? "";
        $page_data['statut_patho'] = $statut_patho = $req->input('statut_patho') ?? "";
        $page_data['tel'] = $tel = $req->input('tel') ?? "";
        $page_data['montant_conso'] = $montant_conso = $req->input('montant_conso') ?? "";
        $page_data['nomcli'] = $all_model->societe_matricule($matricule)[0]->nomcli;
        $page_data['historique_autorisation'] = $all_model->historique_autorisation($matricule);

        if($statut_patho != ''){$page_data['statut_patho'] = "OUI";}else{$page_data['statut_patho'] = "NON";}

        return view('ajax/plafond_pharmacie_atteint/form_traitement', $page_data);
    }

    public function valider_autorisation(Request $req)
    {
        $all_model = new All_model();

        $obs = $req->input('obs') ?? "";
        $message = $req->input('message') ?? "";
        $contact = $req->input('contact') ?? "";
        $matricule = $req->input('matricule') ?? "";

		$donnees = [
                    'traite' => 1,
                    'date_traite' => dateheure(3),
                    'heure_traite' => dateheure(5),
                    'login_traite' => session()->get('userdata')['user_name'],
                    'obs' => $obs,
                    'contact_sms' => $contact
                    ];
        $all_model->update_ligne('seuils_pharmacie', $donnees, 'matricule', $matricule);

        if(($message)&&($contact))
        {
            $contact = "+225".$contact;
            # ENVOI DE SMS
            // envoyer_sms_indice($contact, $message, 2); // Envoi SMS temporairement désactivé.
        }
    }

    public function annuler_validation_facture(Request $req)
    {
        $all_model = new All_model();
        $option = $req->input('option');
        $valeur_option = $req->input('valeur_option');

        if($option == 'numero_sinistre')
        {
            # VERIFICATION
            $donnees_verif = $all_model->informations_factures_annul_validation('recepsin.numrecep', $valeur_option);
            // var_dump($donnees_verif); exit;
            if(count($donnees_verif) > 0)
            {
                if($donnees_verif[0]->archive == 1)
                {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Cette facture est déjà archivée. L\'annulation de la validation est donc impossible.">
                    ';
                    exit();
                }

                if($donnees_verif[0]->regler == 1)
                {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Cette facture est déjà réglée. L\'annulation de la validation est donc impossible.">
                    ';
                    exit();
                }

                if($donnees_verif[0]->remise == 1)
                {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Cette facture est déjà réglée et le chèque est déjà remis au prestataire. L\'annulation de la validation est donc impossible.">
                    ';
                    exit();
                }

                # ANNULATION DE LA VALIDATION
                $this->annuler_validation_sinistres(DB::table('recepsin')->where('numrecep', $valeur_option)->pluck('numrecep')->all());

                echo '
                    <input type="hidden" id="status" value="success">
                    <input type="hidden" id="message" value="Le sinistre n° '.$valeur_option.' a été annulé avec succès.">
                ';
            }else
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le numéro de sinistre saisi est incorrect.">
                ';
                exit();
            }
        }

        if($option == 'numregle')
        {
            # VERIFICATION
            $donnees_verif = $all_model->informations_factures_annul_validation('reglement.numregle', $valeur_option);
            if(count($donnees_verif) > 0)
            {
                if($donnees_verif[0]->archive == 1)
                {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Cette facture est déjà archivée. L\'annulation de la validation est donc impossible.">
                    ';
                    exit();
                }

                if($donnees_verif[0]->regler == 1)
                {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Cette facture est déjà réglée. L\'annulation de la validation est donc impossible.">
                    ';
                    exit();
                }

                if($donnees_verif[0]->remise == 1)
                {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Cette facture est déjà réglée et le chèque est déjà remis au prestataire. L\'annulation de la validation est donc impossible.">
                    ';
                    exit();
                }

                # ANNULATION DE LA VALIDATION
                $this->annuler_validation_sinistres(DB::table('recepsin')->where('numregle', $valeur_option)->pluck('numrecep')->all());

                echo '
                    <input type="hidden" id="status" value="success">
                    <input type="hidden" id="message" value="Tous les sinistres du règlement n° '.$valeur_option.' ont été annulés avec succès.">
                ';
            }else
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le numéro de règlement saisi est incorrect.">
                ';
                exit();
            }
        }
    }

    /**
     * Ancien circuit : la ligne repasse en saisie manuelle (typfact 3, non traitée), comme avant.
     * Nouveau circuit (facture du portail) : la ligne reste réceptionnée avec ses bons ; seule la validation
     * est retirée, pour corriger le décompte et revalider.
     */
    private function annuler_validation_sinistres(array $numreceps): void
    {
        if (!$numreceps) {
            return;
        }

        DB::transaction(function () use ($numreceps) {
            DB::table('recepsin')->whereIn('numrecep', $numreceps)->whereNull('id_facture')
                ->update(['traite' => 0, 'valide' => 0, 'typfact' => 3]);

            DB::table('recepsin')->whereIn('numrecep', $numreceps)->whereNotNull('id_facture')
                ->update(['valide' => 0]);

            (new TraitementFacturesSinistre())->apres_annulation_validation($numreceps);
        });
    }

    public function creer_prestataire(Request $req)
    {
        $all_model = new All_model();

        $nompresta = $req->input('nompresta');
        $libelle_cheque = $req->input('libelle_cheque');
        $actif = 1;
        $prefinance = $req->input('prefinance');
        $ville = $req->input('ville');
        $commune = $req->input('commune');
        $email = $req->input('email');
        $localisation = $req->input('localisation');
        $representant = $req->input('representant');
        $contact = $req->input('contact');
        $fax = $req->input('fax');
        $adresse = $req->input('adresse');
        $contact_directeur = $req->input('contact_directeur');
        $contact_gestionnaire = $req->input('contact_gestionnaire');
        $contact_accueil = $req->input('contact_accueil');
        $surveillance = 0;
        $codtypets = $req->input('codtypets');
        $numniv = $req->input('numniv');
        $codecateg = $req->input('codecateg');
        $new_gestion = 0;
        $gestion_par_service = 0;
        $date_new_gestion = $req->input('date_new_gestion');
        $tarif_AM = $req->input('tarif_AM');
        $tarif_AP = $req->input('tarif_AP');

        $decoup_ville = explode('|', $ville);
        $decoup_commune = explode('|', $commune);

        # CODE DU PRESTATAIRE
        $max_codpresta = $all_model->get_max_id1('tnumref', 'numref', 8);
        $nouveau_numero_presta = $max_codpresta[0]->cptnref + 1;
        $lettre_presta = $all_model->get_max_id1('categpresta', 'codecateg', $codecateg);
        $codpresta = 'S'.$nouveau_numero_presta.$lettre_presta[0]->lettrecle;

        $donnees = ['codpresta' => $codpresta,
                    'nompresta' => $nompresta,
                    'libelcheq' => $libelle_cheque,
                    'adresse' => $adresse,
                    'sitgeo' => $localisation,
                    'idville' => $decoup_ville[0],
                    'ville' => $decoup_ville[1],
                    'idcommune' => $decoup_commune[0],
                    'commune' => $decoup_commune[1],
                    'tel' => $contact,
                    'fax' => $fax,
                    'email' => $email,
                    'represent' => $representant,
                    'numniv' => $numniv,
                    'codtypets' => $codtypets,
                    'codecateg' => $codecateg,
                    'solde' => 0,
                    'actif' => $actif,
                    'tarifdouble' => NULL,
                    'gestion_par_service' => $gestion_par_service,
                    'new_gestion' => $new_gestion,
                    'date_new_gestion' => $date_new_gestion,
                    'tarif_AM' => $tarif_AM,
                    'tarif_AP' => $tarif_AP,
                    'cprefinance' => $prefinance,
                    'cel_directeur' => $contact_directeur,
                    'cel_gestionnaire' => $contact_gestionnaire,
                    'cel_accueil' => $contact_accueil,
                    'stockbon' => 0,
					'surveillance_examen' => $surveillance,
					'sans_bon' => 0,
					'date_sans_bon' => date('Y-m-d'),
                    'qte_bon_a_approvisionner' => 1,
                    'facture_email' => 1
                ];
                // var_dump($donnees); exit;
        $all_model->add_ligne('presta', $donnees);

        $data1 = ['cptnref' => $nouveau_numero_presta];
		$query1=$all_model->update_ligne('tnumref', $data1, 'numref', 8);

        echo 'Le prestataire a été créé avec succès. Son code est le suivant : <br><br><span style="font-size: 16pt; font-weight: bold; color: red;"><center>'.$codpresta.'</center></span>';
    }

    // public function ajoute_medecin(Request $req)
    // {
    //     $all_model = new All_model();
    //     $prestataire = $req->input('prestataire');
    //     $nom_medecin = $req->input('nom_medecin');
    //     $specialite = $req->input('specialite');
    //     $numero_ordre = $req->input('numero_ordre');
    //     // $contact = $req->input('contact');
    //     $actif = $req->input('actif');

    //     $donnees = ['codpresta' => $prestataire,
    //                 'nomedecin' => $nom_medecin,
    //                 'specialitemed' => $specialite,
    //                 'numordre' => $numero_ordre,
    //                 'etat' => $actif
    //             ];

    //     $all_model->add_ligne('medecin', $donnees);
    // }

        public function ajoute_medecin(Request $req)
    {
        $all_model = new All_model();
        $prestataire = trim((string) $req->input('prestataire', '0'));
        $medecins = $req->input('medecins', []);

        if (!is_array($medecins) || empty($medecins)) {
            $medecins = [[
                'codmed' => $req->input('codmed'),
                'nom_medecin' => $req->input('nom_medecin'),
                'specialite' => $req->input('specialite'),
                'numero_ordre' => $req->input('numero_ordre'),
                'actif' => $req->input('actif'),
            ]];
        }

        if ($prestataire === '' || $prestataire === '0') {
            return response()->json(['success' => false, 'message' => 'Sélectionnez le centre / prestataire.'], 422);
        }

        try {
            DB::beginTransaction();

            $crees = 0;
            $modifies = 0;

            foreach ($medecins as $index => $medecin) {
                $codmed = trim((string) ($medecin['codmed'] ?? ''));
                $nom_medecin = trim((string) ($medecin['nom_medecin'] ?? $medecin['nomedecin'] ?? ''));
                $specialite = trim((string) ($medecin['specialite'] ?? $medecin['specialitemed'] ?? ''));
                $numero_ordre = trim((string) ($medecin['numero_ordre'] ?? $medecin['numordre'] ?? ''));
                $actif = trim((string) ($medecin['actif'] ?? $medecin['etat'] ?? '1'));

                if ($nom_medecin === '' || $specialite === '') {
                    DB::rollBack();

                    return response()->json([
                        'success' => false,
                        'message' => 'Nom et spécialité sont obligatoires à la ligne '.($index + 1).'.'
                    ], 422);
                }

                $donnees = [
                    'codpresta' => $prestataire,
                    'nomedecin' => $nom_medecin,
                    'specialitemed' => $specialite,
                    'numordre' => $numero_ordre,
                    'etat' => $actif
                ];

                if ($codmed !== '') {
                    $all_model->update_ligne('medecin', $donnees, 'codmed', $codmed);
                    $modifies++;
                } else {
                    $all_model->add_ligne('medecin', $donnees);
                    $crees++;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Liste des médecins enregistrée avec succès.',
                'created' => $crees,
                'updated' => $modifies,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement des médecins.'
            ], 500);
        }
    }

    public function ajoute_medecin_duplique(Request $req)
    {
        $all_model = new All_model();
        $prestataire = $req->input('prestataire');
        $nom_medecin = $req->input('nom_medecin');
        $specialite = $req->input('specialite');
        $numero_ordre = $req->input('numero_ordre');
        $actif = $req->input('actif');

        $donnees = ['codpresta' => $prestataire,
                    'nomedecin' => $nom_medecin,
                    'specialitemed' => $specialite,
                    'numordre' => $numero_ordre,
                    'etat' => $actif
                ];
        $all_model->add_ligne('medecin', $donnees);
    }

    public function supprime_facturation_mensuelle(Request $req)
    {
        $all_model = new All_model();

        $prestataire = $req->input('prestataire');
        $mois = $req->input('mois');
        $annee = $req->input('annee');
        $periode = $annee.'-'.$mois;

        $donnees = $all_model->donnees_facturation_mensuelle($prestataire, $periode);
        foreach($donnees as $value)
        {
            $all_model->delete_ligne('recepsin', 'numregle', $value->numregle);
            $all_model->delete_ligne('reglement', 'numregle', $value->numregle);
            $all_model->delete_ligne('decompt', 'numrecep', $value->numregle);
        }
    }

    public function autorise_plafond_en_pharmacie(Request $req)
    {
        $all_model = new All_model();

        $numero_bon = $req->input('numero_bon');
        $matricule = $req->input('matricule');
        $date_execution = $req->input('date_execution');

        # VERIFICATION BON
        $verif = $all_model->get_table_where('autorisation_plafond_bon', 'numbon', $numero_bon);

        # VERIFICATION MATRICULE
        $verif_matricule = $all_model->get_table_where('adherent', 'matricule', $matricule);

        if(count($verif) > 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Désolé une autorisation a déjà été donnée pour ce numéro de bon à la date du '.date_fr($verif[0]->date).'.">
            ';
            exit();
        }

        if(count($verif_matricule) === 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Désolé Le matricule saisi est incorrect.">
            ';
            exit();
        }

        $donnees = ['numbon' => $numero_bon,
                    'matricule' => $matricule,
                    'date' => $date_execution,
                    'user' => session()->get('userdata')['user_name']
                ];
        $all_model->add_ligne('autorisation_plafond_bon', $donnees);
    }

    public function ajouter_mandate(Request $req)
    {
        $all_model = new All_model();

        $prestataire = $req->input('prestataire');
        $mandate = $req->input('mandate');
        $no_piece = $req->input('no_piece');

        # VERIFICATION MATRICULE
        $verif = $all_model->get_table_where('procuration', 'cni', $no_piece);
        if(count($verif) > 0)
        {
            if($verif[0]->codpresta == $prestataire)
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Désolé le numéro de pièce <strong>'.$no_piece.'</strong> que vous avez saisi existe déjà pour le mandaté portant le nom : <strong>'.$verif[0]->nomproc.'</strong>.">
                ';
                exit();
            }
        }
        $donnees = [
                    'cni' => $no_piece,
                    'nomproc' => $mandate,
                    'dateproc' => dateheure(3).' '.dateheure(5),
                    'valide' => 1,
                    'codpresta' => $prestataire
                    ];
        $all_model->add_ligne('procuration', $donnees);
    }

    public function affiche_mandates(Request $req)
    {
        $all_model = new All_model();

        $prestataire = $req->input('prestataire');
        $suite_req = " AND valide = '1' ";

        if($prestataire == '0')
        {
            $page_data['donnees'] = $all_model->les_mandates_du_prestataire($suite_req);
        }else
        {
            $suite_req = " AND procuration.codpresta = '$prestataire' AND valide = '1' ";
            $page_data['donnees'] = $all_model->les_mandates_du_prestataire($suite_req);
        }
        // var_dump($page_data['donnees']); exit;

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_reglement/procuration/resultat_affiche_mandates', $page_data);
    }

    public function supprime_la_photo(Request $req)
    {
        $all_model = new All_model();

        $matricule = $req->input('matricule');
        $fichier = "../imagesogemad/".$matricule.'.png';
        if (file_exists($fichier))
        {
            unlink($fichier);
        }else
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Aucune photo à supprimer pour ce membre.">
            ';
            exit();
        }
    }

    public function recherche_prestataire_client_select(Request $req)
    {
        $all_model = new All_model();
        $param = $req->input('param');

        if($param == 'prestataire')
        {
            $suite_requete_presta = " WHERE codpresta != 1 AND actif = 1 AND codpresta NOT LIKE '%O' AND codpresta NOT LIKE '%P' ";
            $donnees = $all_model->les_prestataires_a_tarifer($suite_requete_presta);
            echo '<option value="0">Sélectionnez un prestataire</option>';
            foreach($donnees as $value)
            {
                echo '<option value="'.$value->codpresta.'">'.$value->codpresta.' - '.$value->nompresta.'</option>';
            }
        }

        if($param == 'client')
        {
            $donnees = $all_model->get_table_where('client', 'portefeuil', 1);
            echo '<option value="0">Sélectionnez un client</option>';
            foreach($donnees as $value)
            {
                echo '<option value="'.$value->numcli.'">'.$value->numcli.' '.$value->nomcli.'</option>';
            }
        }
    }

    public function recherche_produit_tarification(Request $req)
    {
        $all_model = new All_model();

        $type_tarif = $req->input('type_tarif');
        $prestataire_ou_client = $req->input('prestataire_ou_client');

        if($type_tarif == 'tarif_prestataire')
        {
            $page_data['donnees_produits'] = $all_model->get_table('produit');
            # CHARGEMENT DE LA VUE
            return view('ajax/parametrages_divers/tarif_prestataire/resultat_recherche_produits', $page_data);
        }

        if($type_tarif == 'tarif_client')
        {
            $donnees_produits = $all_model->get_table_where('produit', 'numcli', $prestataire_ou_client);
            echo '<option value=" ">Sélectionnez un produit</option>';
            foreach($donnees_produits as $value)
            {
                echo '<option value="'.$value->codprod.'*##*'.$value->numniv.'*##*'.$value->libprod.'">'.$value->codprod.' - '.$value->libprod.' - '.$value->numniv.'</option>';
            }
        }
    }

    public function recherche_produits_meme_niveau(Request $req)
    {
        $all_model = new All_model();
        $produit_du_client = $req->input('produit_du_client');
        $matricule = $req->input('matricule');
        $client_prestataire = $req->input('client_prestataire');

        if($client_prestataire == '')
        {
            # RECHERCHE AVEC LES MATRICULE
            $niveau = $all_model->niveau_du_produit_de_ce_matricule($matricule);
            if(count($niveau) > 0)
            {
                $page_data['niv'] = $niv = $niveau[0]->numniv;
                $page_data['codprod'] = $niveau[0]->codprod;
                $page_data['libprod'] = $niveau[0]->libprod;
            }else
            {
                $page_data['niv'] = $niv = -1;
                $page_data['codprod'] = '';
                $page_data['libprod'] = '';
            }
            $page_data['donnees_produits'] = $all_model->produit_du_meme_niveau($niv);
        }else
        {
            # RECHERCHE AVEC LE PRODUIT
            $decoup_produit = explode('*##*', $produit_du_client);
            $page_data['niv'] = $niveau = $decoup_produit[1];
            $page_data['codprod'] = $decoup_produit[0];
            $page_data['libprod'] = $decoup_produit[2];
            $page_data['donnees_produits'] = $all_model->produit_du_meme_niveau($niveau);
        }

        # CHARGEMENT DE LA VUE
        return view('ajax/parametrages_divers/tarif_prestataire/resultat_recherche_produits_meme_niveau', $page_data);
    }

    public function enregistre_tarif_client(Request $req)
    {
        $all_model = new All_model();
        $type_tarif = $req->input('type_tarif');
        $codprod = $req->input('valeur_produit_selectionne');
        $codprod_new = $req->input('codprod_new');
        $table = $all_model->get_field_by_id('type_tarification','table_tarif','codetype', $type_tarif);

        $nbre_tarif = $all_model->verif_existance_tarif($table, $codprod);
        if($nbre_tarif == 0)
        {
            echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Aucun tarif trouvé pour le produit sélectionné dans le tableau.">
                ';
            exit();
        }
        $all_model->insert_select_tarif_client($table, $codprod, $codprod_new);
    }

    public function recherche_des_garanties_du_type_de_garantie_selectionne(Request $req)
    {
        $all_model = new All_model();

        $type_garantie = $req->input('type_garantie');
        $page_data['donnees_garantie'] = $all_model->recherche_les_garanties_de_ce_type($type_garantie);

        # CHARGEMENT DE LA VUE
        return view('ajax/parametrages_divers/tarif_prestataire/resultat_recherche_garanties', $page_data);
    }

        public function enregistrer_les_tarifs(Request $req)
    {
        $all_model = new All_model();
        $table = '';
        $suite_requete_presta = "";
        $tarif_presta_ou_client = $req->input('tarif_presta_ou_client');
        $type_tarif = $req->input('type_tarif');
        $prestataire_ou_client = $req->input('prestataire_ou_client');
        $tous_les_produits_selectionnes = $req->input('tous_les_produits_selectionnes');
        $codgaran_montant = $req->input('codgaran_montant');

        if($tarif_presta_ou_client == 'client'){$suite_requete_presta = " WHERE codpresta != 1 AND actif = 1 AND codpresta NOT LIKE '%O' AND codpresta NOT LIKE '%P' ";}
        if($tarif_presta_ou_client == 'prestataire'){$suite_requete_presta = " WHERE codpresta != 1 AND actif = 1 AND codpresta = '$prestataire_ou_client' AND codpresta NOT LIKE '%O' AND codpresta NOT LIKE '%P' ";}
        $codes_presta = $all_model->les_prestataires_a_tarifer($suite_requete_presta);
        // var_dump($tous_les_produits_selectionnes); exit;

        if($type_tarif == 'N'){$table = 'tarifpresta';}
        if($type_tarif == 'AM'){$table = 'tarifpresta_am';}
        if($type_tarif == 'AP'){$table = 'tarifpresta_ap';}
        if($type_tarif == 'PB'){$table = 'tarifpresta_pb';}

        foreach ($codgaran_montant as $value0)
        {
            $decoup_codgaran_montant = explode('|', $value0);
            $codgaran = $decoup_codgaran_montant[0];
            $montant = $decoup_codgaran_montant[1];
            if(($montant != 'undefined')&&($codgaran != 'undefined'))
            {
                foreach ($codes_presta as $value_presta)
                {
                    foreach ($tous_les_produits_selectionnes as $produit)
                    {
                        if((trim($montant) != '')&&($table != '')&&($produit != ''))
                        {
                            $donnees = [
                                        'codpresta' => $value_presta->codpresta,
                                        'codgaran' => $codgaran,
                                        'codcomp' => 1,
                                        'mtjour' => $montant,
                                        'forfait' => 0,
                                        'codprod' => $produit
                                        ];
                            $all_model->add_ligne($table, $donnees);
                        }
                    }
                }
            }
        }
    }

    public function affiche_la_tarification_base(Request $req)
    {
        $all_model = new All_model();
        $page_data['numcli'] = $numcli = $req->input('numcli');
        $page_data['donnees'] = $all_model->get_table_where('produit', 'numcli', $numcli);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/factures_societes/form_facturation_base', $page_data);
    }

    public function modifier_tarif_base(Request $req)
    {
        $all_model = new All_model();
        $nouveau_tarif_base = $req->input('nouveau_tarif_base') ?? "";

        foreach($nouveau_tarif_base as $value)
        {
            $decoup = explode('|', $value);
            $produit = $decoup[0];
            $nouveau_tarif = $decoup[1];

            if(($nouveau_tarif != 0)&&($nouveau_tarif != ''))
            {
                $donnees = ['mtprod' => $nouveau_tarif];
                $all_model->update_ligne('produit', $donnees, 'codprod', $produit);
            }
        }
    }

    public function edition_convention(Request $req)
    {
        $all_model = new All_model();
        $page_data['typeCentreSante'] = $typeCentreSante = $req->input('type_prestataire');
        $page_data['option'] = $niveauCentreSante = $req->input('option');
        $page_data['reglement'] = $reglement = $req->input('delai_reglement');
        $page_data['nomPresta'] = $nomPresta = $req->input('nompresta');
        $page_data['representant'] = $representant = $req->input('representant');
        $page_data['villePresta'] = $villePresta = $req->input('ville_commune');
        $page_data['adressPresta'] = $adressPresta = $req->input('adresse');
        $page_data['contact'] = $contact = $req->input('contacts');

        if($niveauCentreSante == 'prestige')
        {
            $page_data['accesAuPrestation'] ='PRESTIGE';
        }

        if($niveauCentreSante == 'moyenne')
        {
            $page_data['accesAuPrestation'] ='MOYENNE';
        }

        if($niveauCentreSante == 'prestMoy')
        {
            $page_data['accesAuPrestation'] ='PRESTIGE ET MOYENNE';
        }

        if($niveauCentreSante == 'eco')
        {
           $page_data['accesAuPrestation'] ='ECONOMIQUE';
        }

        if($niveauCentreSante == 'ecoMoyPrest')
        {
            $page_data['accesAuPrestation'] ='PRESTIGE, MOYENNE ET ECONOMIQUE';
        }

        if($reglement==60)
        {
            $page_data['affichageMomentDeReglt'] = 'soixante (60)';
        }
        if($reglement==30)
        {
            $page_data['affichageMomentDeReglt'] = 'trente (30)';
        }
        if($reglement==45)
        {
            $page_data['affichageMomentDeReglt'] = 'quarante-cinq (45)';
        }

        switch ($typeCentreSante)
        {
            case "classique":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_pharmacie', $page_data);
            break;
            case "prefinancement":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_pharmacie', $page_data);
            break;
            case "caution":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_pharmacie', $page_data);
            break;
            case "chu":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_chu', $page_data);
            break;
            case "clinique":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_clinique', $page_data);
            break;
            case "radiologie":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_radiologie', $page_data);
            break;
            case "polyclinique":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_polyclinique', $page_data);
            break;
            case "centreOptique":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_centre_optique', $page_data);
            break;
            case "centreMedical":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_centre_medical', $page_data);
            break;
            case "cabinetDentaire":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_cabinet_dentaire', $page_data);
            break;
            case "labo":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_laboratoire', $page_data);
            break;
            case "cabinetOphta":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_cabinet_ophta', $page_data);
            break;
            case "chr":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_chr', $page_data);
            break;
            case "hg":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_hg', $page_data);
            break;
            case "fsu":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_fsu', $page_data);
            break;
            case "espaceMedical":
                $pdf = PDF::loadView('ajax/parametrages_divers/edition_convention/textes_etats_convention/convention_espace_medical', $page_data);
            break;
        }

        # $page_data['imprime'] = $imprime ;

        # GENERATION DU PDF
        return $pdf->stream('CONVENTION'.'.pdf');
    }

    public function recherche_les_produits(Request $req)
    {
        $all_model = new All_model();
        $client = $req->input('client');

        $donnees = $all_model->get_table_where('produit', 'numcli', $client);
        foreach($donnees as $value)
        {
            echo '<option value="'.$value->codprod.'">'.$value->codprod.' - '.$value->libprod.'</option>';
        }
    }

    public function enregistrer_reseau_dedie(Request $req)

    {
        $all_model = new All_model();
        $prestataires_a_supprimer = $req->input('prestataires_a_supprimer');
        $prestataires = $req->input('prestataires');
        $produits = $req->input('produits');
        if (!is_array($prestataires) || empty($prestataires)) {
            $prestataires = [];
        }
        if (!is_array($produits) || empty($produits)) {
            $produits = [];
        }
        $type_reseau = $req->input('type_reseau');

        if($type_reseau == 'dedie'){$table = 'reseaudedie1';}
        if($type_reseau == 'non_dedie'){$table = 'reseaudedie';}

        foreach ($prestataires as $codpresta)
        {
            foreach ($produits as $produit)
            {
                $donnees = [
                            'codpresta' => $codpresta,
                            'codprod' => $produit
                            ];
                $all_model->add_ligne($table, $donnees);
            }
        }
        if (!is_array($prestataires_a_supprimer) || empty($prestataires_a_supprimer)) {
        $prestataires_a_supprimer = [];
            }

        // Suppression des prestataires décochés
        foreach ($prestataires_a_supprimer as $codpresta) {
            foreach ($produits as $produit) {
                // Suppression de la ligne correspondante
                DB::table($table)
                    ->where('codpresta', $codpresta)
                    ->where('codprod', $produit)
                    ->delete();
            }
        }
    }

        public function liste_prestataires_reseau(Request $req)
    {
        $typeReseau = $req->input('type_reseau');
        $client = $req->input('client'); // non utilisé pour le moment mais gardé pour extension
        $produits = $req->input('produits', []);

        if (!is_array($produits)) { $produits = [$produits]; }
        if (empty($produits)) {
            return response()->json(['success' => true, 'prestataires' => []]);
        }

        $tables = ['dedie' => 'reseaudedie1', 'non_dedie' => 'reseaudedie'];
        $table = $tables[$typeReseau] ?? null;
        if ($table === null) {
            return response()->json(['success' => false, 'message' => 'Type de réseau invalide'], 422);
        }

        // Récupérer les prestataires liés à l'ensemble des produits sélectionnés
        $list = DB::table($table)
            ->join('presta', $table.'.codpresta', '=', 'presta.codpresta')
            ->select('presta.codpresta','presta.nompresta','presta.numniv','presta.codecateg')
            ->whereIn($table.'.codprod', $produits)
            ->groupBy('presta.codpresta','presta.nompresta','presta.numniv','presta.codecateg')
            ->orderBy('presta.nompresta')
            ->get();

        // Récupérer les couples produit/prestataire pour afficher les codes produits associés
        $liens = DB::table($table)
            ->whereIn('codprod', $produits)
            ->get(['codpresta','codprod']);

        $codprestaToProduits = [];
        foreach ($liens as $l) {
            $codprestaToProduits[$l->codpresta][] = $l->codprod;
        }

        $data = [];
        foreach ($list as $p) {
            $data[] = [
                'codpresta' => $p->codpresta,
                'nompresta' => $p->nompresta,
                'numniv' => $p->numniv,
                'produits' => array_values(array_unique($codprestaToProduits[$p->codpresta] ?? []))
            ];
        }

        return response()->json(['success' => true, 'prestataires' => $data]);
    }

    public function etat_prestataires_reseau(Request $req)
    {
        $typeReseau = $req->query('type_reseau');
        $produits = $req->query('produits');
        $numcli = $req->query('client');
        if (!is_array($produits)) { $produits = $produits ? explode(',', $produits) : []; }

        // Si aucun produit n'est fourni mais un client est sélectionné,
        // charger tous les produits du client pour éviter une sélection fastidieuse
        if (empty($produits) && !empty($numcli)) {
            $produits = DB::table('produit')
                ->where('numcli', $numcli)
                ->pluck('codprod')
                ->toArray();
        }

        // Regrouper par produit: chaque produit -> sa liste de prestataires
        $tables = ['dedie' => 'reseaudedie1', 'non_dedie' => 'reseaudedie'];
        $table = $tables[$typeReseau] ?? null;

        $groupes = [];
        if ($table && !empty($produits)) {
            // Récupérer les libellés produits pour l'entête
            $produitsInfos = DB::table('produit')
                ->whereIn('codprod', $produits)
                ->get(['codprod','libprod'])
                ->keyBy('codprod');

            foreach ($produits as $codprod) {
                $list = DB::table($table)
                    ->join('presta', $table.'.codpresta', '=', 'presta.codpresta')
                    ->leftJoin('niveau', 'presta.numniv', '=', 'niveau.numniv')
                    ->select('presta.codpresta','presta.nompresta','niveau.libniv','presta.tel')
                    ->where($table.'.codprod', $codprod)
                    ->orderBy('presta.nompresta')
                    ->get();

                $groupes[] = [
                    'codprod' => $codprod,
                    'libprod' => optional($produitsInfos->get($codprod))->libprod,
                    'prestataires' => $list,
                ];
            }
        }

        // Infos client optionnelles
        $client = null;
        if (!empty($numcli)) {
            $client = DB::table('client')->where('numcli', $numcli)->select('numcli','nomcli')->first();
        }
        // Si pas de client passé, essayer de le déduire à partir des produits sélectionnés
        if (!$client && !empty($produits)) {
            $clientsDuProduit = DB::table('produit')
                ->leftJoin('client','client.numcli','=','produit.numcli')
                ->whereIn('codprod', $produits)
                ->distinct()
                ->get(['client.numcli','client.nomcli']);
            if (count($clientsDuProduit) === 1) {
                $client = $clientsDuProduit->first();
            } elseif (count($clientsDuProduit) > 1) {
                $client = (object)['numcli' => null, 'nomcli' => 'Multiples clients'];
            }
        }

        $page_data = [
            'bandeau' => "Etat des prestataires du réseau",
            'type_reseau' => $typeReseau,
            'produits' => $produits,
            'groupes' => $groupes,
            'client' => $client,
        ];
        return view('ajax/parametrages_divers/reseau_dedie_non_dedie/etat_prestataires', $page_data);
    }


    public function recherche_les_pathologies(Request $req)
    {
        $all_model = new All_model();
        $medicament = $req->input('medicament');

        $pathologies_liees = $all_model->infos_affections_liees($medicament);
        $donnees = $all_model->get_table('pathologie');
        foreach($donnees as $value)
        {
            $code_aff = "";
            $selected = "";
            if(count($pathologies_liees) > 0)
            {
                foreach($pathologies_liees as $value1)
                {
                    if($value1->codpat == $value->codpat)
                    {
                        $selected = "selected";
                    }
                }
            }

            echo '<option '.$selected.' value="'.$value->codpat.'">'.$value->codpat.' - '.$value->libelle.'</option>';
        }
    }

    //public function enregistrer_liaison_medicament_pathologie(Request $req)
    //{
     //   $all_model = new All_model();
//
  //      $medicament = $req->input('medicament') ?? 0;
    //    $pathologies = $req->input('pathologies') ?? 0;
      //  $all_model->delete_ligne('patho_soigne', 'pr_code', $medicament);
        //$status = "";
//
  //      if($pathologies !== 0)
    //    {
      //      foreach($pathologies as $value)
        //    {
          ///      $donnees = [
             //               'pr_code' => $medicament,
               //             'codpat' => $value
                 //           ];
            //    $all_model->add_ligne('patho_soigne', $donnees);
        //        $status = "liaison_succes";
          //  }
//        }
  //      echo $status;
    //}


    public function enregistrer_liaison_medicament_pathologie(Request $req)
    {
        $all_model = new All_model();

        $medicaments = $req->input('medicament');
        $pathologies = $req->input('pathologies') ?? [];

        if(!is_array($medicaments))
        {
            $medicaments = $medicaments ? [$medicaments] : [];
        }

        $status = "";

        foreach($medicaments as $medicament)
        {
            // Réinitialise les liaisons pour chaque médicament sélectionné
            $all_model->delete_ligne('patho_soigne', 'pr_code', $medicament);

            if(is_array($pathologies) && count($pathologies) > 0)
            {
                foreach($pathologies as $codePathologie)
                {
                    $donnees = [
                                'pr_code' => $medicament,
                                'codpat' => $codePathologie
                                ];
                    $all_model->add_ligne('patho_soigne', $donnees);
                    $status = "liaison_succes";
                }
            }
        }

        echo $status;
    }

    public function rechercher_prestataire_localite(Request $req)
    {
        $all_model = new All_model();
        $ville = $req->input('ville') ?? "";

        # RECHERCHE
        $page_data['donnees'] = $all_model->recherche_prestataires_localite($ville);

        return view('ajax/_siege/service_sinistre/rechercher_prestataire/resultat_recherche', $page_data);
    }

    public function ajoute_reglement_bordereau_paie(Request $req)
    {
        $all_model = new All_model();

        $numregle = $req->input('numregle') ?? 0;
        $action = $req->input('action') ?? 0;
        $infos_reglement = $all_model->infos_bordereau_paie($numregle);

        if(($action == 'ajouter') && count($infos_reglement) === 0)
        {
            return response()->json(['message' => 'Règlement introuvable.'], 404);
        }

        if(($action == 'ajouter') && !DB::table('tmpbordereau')->where('numregle', $numregle)->exists())
        {
            $donnees = [
                        'numregle' => $infos_reglement[0]->numregle,
                        'codpresta' => $infos_reglement[0]->codpresta,
                        'datesauve' => dateheure(3),
                        'montpaye' => $infos_reglement[0]->montpaye,
                        'login' => session()->get('userdata')['user_name']
                        ];
            $all_model->add_ligne('tmpbordereau', $donnees);
        }

        if($action == 'retirer')
        {
            $all_model->delete_ligne('tmpbordereau', 'numregle', $numregle);
        }
    }

    public function form_bordereau_paie(Request $req)
    {
        return view('ajax/_siege/service_sinistre/edition_bordereau_paie/form_modal_imprimer_bordereau_paie');
    }

    public function transfert_donnees_bordereau_paie(Request $req)
    {
        return view('ajax/_siege/service_sinistre/edition_bordereau_paie/form_modal_transfert_donnees_bordereau_paie');
    }

    public function supprime_donnees_bordereau_paie(Request $req)
    {
        return view('ajax/_siege/service_sinistre/edition_bordereau_paie/supprime_donnees_bordereau_paie');
    }
    public function recherche_donnees_bordereau_paie(Request $req)
    {
        $all_model = new All_model();
        $type_bordereau = $req->input('type_bordereau') ?? 0;
        $titre_document = $req->input('titre_document') ?? 0;

        if($type_bordereau == 'pharmacie')
        {
            $suite_req = " AND presta.codpresta LIKE '%P' ";
        }

        if($type_bordereau == 'clinique_privee')
        {
            $suite_req = " AND presta.codpresta NOT LIKE '%P' AND presta.codtypets = 1 ";
        }

        if($type_bordereau == 'centre_public')
        {
            $suite_req = " AND presta.codpresta NOT LIKE '%P' AND presta.codtypets != 1 ";
        }

        $donnees_bordereau_paie_login = $all_model->recherche_donnees_bordereau_paie_login(session()->get('userdata')['user_name'], $suite_req);

        if(count($donnees_bordereau_paie_login) > 0)
        {
            # SERIALISATION DES DONNEES DE SINISTRE ET MISE EN SESSION
            Session::put('titre_document', serialize($titre_document));
            Session::put('donnees_bordereau_paie_login', serialize($donnees_bordereau_paie_login));

            echo '<a href="/etat_bordereau_paie" target="_blank">
                    <span style="color: green; font-weight: 900;">Cliquez ici si les données ne sont pas affichées </span>
                    <span class="badge badge-center rounded-pill bg-info bg-glow">
                        <i class="ti ti-printer"></i>
                    </span>
                </a>
                ';
        }else
        {
            echo '<span style="color: red;">Aucune donnée trouvée.</span>';
        }



        # GENERATION DU FICHIER EXCEL
        if(count($donnees_bordereau_paie_login) > 0)
        {
            // Créer un nouvel objet PhpSpreadsheet
            $spreadsheet = new Spreadsheet();

            // Créer une feuille de calcul
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Données');

            // Définir les en-têtes
            $sheet->setCellValue('A1', 'PRESTATAIRE')
                ->setCellValue('B1', 'MONTANT');

            // Données à insérer (exemple)
            $data = [];
            foreach($donnees_bordereau_paie_login as $value)
            {
                # AJOUT DES LIGNES EXCEL
                $data[] = [$value->codpresta.' - '.$value->nompresta, $value->montpaye];
            }

            // Boucler sur les données et les insérer dans le fichier Excel
            $row = 2; // Commencer à partir de la deuxième ligne (après les en-têtes)
            foreach ($data as $item) {
                $col = 'A'; // Commencer depuis la colonne A
                foreach ($item as $value) {
                    $sheet->setCellValue($col.$row, $value);
                    $col++; // Passer à la colonne suivante
                }
                $row++; // Passer à la ligne suivante
            }

            // Ajuster la largeur des colonnes
            $sheet->getColumnDimension('A')->setWidth(80);
            $sheet->getColumnDimension('B')->setWidth(30);

            // Créer un objet Writer pour sauvegarder le fichier Excel
            $writer = new Xlsx($spreadsheet);

            // Sauvegarder le fichier Excel
            $writer->save('public/bordereau_paie_excel/bordereau_de_paie.xlsx');

        }
    }

    public function etat_bordereau_paie(Request $req)
    {
        $all_model = new All_model();

        # DESERIALISATION DE L'OBJET RECUPERE
        $page_data['donnees_bordereau_paie_login'] = unserialize(Session::get('donnees_bordereau_paie_login'));
        $titre_document = $page_data['titre_document'] = unserialize(Session::get('titre_document'));

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_sinistre/edition_bordereau_paie/etat_bordereau_paie', $page_data);
        return $pdf->stream($titre_document.'.pdf');
    }

    public function form_recap_paie(Request $req)
    {
        return view('ajax/_siege/service_sinistre/edition_bordereau_paie/form_recap_paie');
    }

    public function recherche_donnees_details_bordereau_paie(Request $req)
    {
        $all_model = new All_model();
        $type_bordereau = $req->input('type_bordereau') ?? 0;
        $titre_document = $req->input('titre_document') ?? 0;

        if($type_bordereau == 'pharmacie')
        {
            $suite_req = " AND presta.codpresta LIKE '%P' ";
        }

        if($type_bordereau == 'clinique_privee')
        {
            $suite_req = " AND presta.codpresta NOT LIKE '%P' AND presta.codtypets = 1 ";
        }

        if($type_bordereau == 'centre_public')
        {
            $suite_req = " AND presta.codpresta NOT LIKE '%P' AND presta.codtypets != 1 ";
        }

        $donnees_details_bordereau_paie_login = $all_model->recherche_donnees_details_bordereau_paie_login(session()->get('userdata')['user_name'], $suite_req);

        if(count($donnees_details_bordereau_paie_login) > 0)
        {
            # SERIALISATION DES DONNEES DE SINISTRE ET MISE EN SESSION
            Session::put('titre_document_detail_bp', serialize($titre_document));
            Session::put('donnees_details_bordereau_paie_login', serialize($donnees_details_bordereau_paie_login));

            echo '<a href="/etat_details_bordereau_paie" target="_blank">
                    <span style="color: green; font-weight: 900;">Cliquez ici si les données ne sont pas affichées </span>
                    <span class="badge badge-center rounded-pill bg-info bg-glow">
                        <i class="ti ti-printer"></i>
                    </span>
                </a>
                ';
        }else
        {
            echo '<span style="color: red;">Aucune donnée trouvée.</span>';
        }
    }

    public function etat_details_bordereau_paie(Request $req)
    {
        $all_model = new All_model();

        # DESERIALISATION DE L'OBJET RECUPERE
        $page_data['donnees_details_bordereau_paie_login'] = unserialize(Session::get('donnees_details_bordereau_paie_login'));
        $titre_document = $page_data['titre_document'] = unserialize(Session::get('titre_document_detail_bp')) ?? "AUCUN TITRE";

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/service_sinistre/edition_bordereau_paie/etat_details_bordereau_paie', $page_data);
        return $pdf->stream($titre_document.'.pdf');
    }

    public function transferer_donnees_bordereau_paie(Request $req)
    {
        $all_model = new All_model();
        $type_bordereau = $req->input('type_bordereau') ?? 0;

        if($type_bordereau == 'pharmacie')
        {
            $suite_req = " AND presta.codpresta LIKE '%P' ";
        }

        if($type_bordereau == 'clinique_privee')
        {
            $suite_req = " AND presta.codpresta NOT LIKE '%P' AND presta.codtypets = 1 ";
        }

        if($type_bordereau == 'centre_public')
        {
            $suite_req = " AND presta.codpresta NOT LIKE '%P' AND presta.codtypets != 1 ";
        }

        $donnees = $all_model->recherche_donnees_transfere_bordereau_paie($suite_req);

        if(count($donnees) > 0)
        {
            foreach($donnees as $value)
            {
                $donnees = ['login' => session()->get('userdata')['user_name']];
                $all_model->update_ligne('tmpbordereau', $donnees, 'numregle', $value->numregle);
            }
        }else
        {
            echo '<span style="color: red;">Aucune donnée trouvée.</span>';
        }
    }

    public function supprimer_donnees_bordereau_paie(Request $req)
    {
        $all_model = new All_model();
        $type_bordereau = $req->input('type_bordereau') ?? 0;

        if($type_bordereau == 'pharmacie')
        {
            $suite_req = " AND presta.codpresta LIKE '%P' ";
        }

        if($type_bordereau == 'clinique_privee')
        {
            $suite_req = " AND presta.codpresta NOT LIKE '%P' AND presta.codtypets = 1 ";
        }

        if($type_bordereau == 'centre_public')
        {
            $suite_req = " AND presta.codpresta NOT LIKE '%P' AND presta.codtypets != 1 ";
        }

        $donnees = $all_model->recherche_donnees_transfere_bordereau_paie($suite_req);

        if(count($donnees) > 0)
        {
            foreach($donnees as $value)
            {
                $all_model->delete_ligne('tmpbordereau', 'numregle', $value->numregle);
            }
        }else
        {
            echo '<span style="color: red;">Aucune donnée trouvée.</span>';
        }
    }

    public function supprime_facture_societe_privee(Request $req)
    {
        # SEUL LE PROFIL QUI GERE LES FACTURES DES SOCIETES PEUT SUPPRIMER
        if((string) (session()->get('userdata')['user_profil'] ?? '') !== '7')
        {
            return response()->json(['message' => "Vous n'êtes pas autorisé à supprimer une facture."], 403);
        }

        $numfacture = trim((string) $req->input('numfacture'));

        return DB::transaction(function () use ($numfacture) {
            $facture = $numfacture !== '' ? DB::table('factureclient')->where('numfacture', $numfacture)->lockForUpdate()->first() : null;
            if(!$facture)
            {
                return response()->json(['message' => 'Cette facture est introuvable ou déjà supprimée.'], 422);
            }

            # UNE FACTURE REGLEE, MEME EN PARTIE, NE SE SUPPRIME PAS
            $encaissee = DB::table('encaissement')->where('num_facture_societe_privee', $numfacture)
                ->where(fn ($q) => $q->whereNull('etatanul')->orWhere('etatanul', '<>', 1))->exists();
            if((int) $facture->regle === 1 || (int) $facture->montant_regle > 0 || $encaissee)
            {
                return response()->json(['message' => 'La facture '.$numfacture.' est réglée, en totalité ou en partie : elle ne peut pas être supprimée.'], 409);
            }

            # SUPPRESSION DE LA FACTURE ET SES DETAILS
            DB::table('factureclient_detail')->where('numfacture', $numfacture)->delete();
            DB::table('factureclient')->where('numfacture', $numfacture)->delete();

            return response()->json(['message' => 'Suppression effectuée avec succès.']);
        });
    }

    public function afficher_resultat_cheque_global(Request $req)
    {
        $all_model = new All_model();

        $date_debut = $req->input('date_debut');
        $date_fin = $req->input('date_fin') ?? '';
        $action_executee = $req->input('action_executee');

        $suite_req_pharmacie = " AND recepsin.codpresta LIKE '%P' ";
        $suite_req_clinique = " AND recepsin.codpresta NOT LIKE '%P' ";

        if($action_executee == "montant_global_cheq_instance"){$suite_req = " AND reglement.regler = 1 AND reglement.remise = 0 ";}
        if($action_executee == "montant_global_cheq_remis"){$suite_req = " AND reglement.regler = 1 AND reglement.remise = 1 ";}
        if($action_executee == "montant_global_cheq"){$suite_req = " AND reglement.regler = 1 ";}

        $page_data['montant_global_pharmacie'] = $all_model->cheque_global($date_debut, $date_fin, $suite_req, $suite_req_pharmacie);
        $page_data['montant_global_clinique'] = $all_model->cheque_global($date_debut, $date_fin, $suite_req, $suite_req_clinique);

        // var_dump($montant_global_pharmacie);
        // var_dump($montant_global_clinique);
        // exit();

        // if(($montant_global_pharmacie['montpaye'] != 0)||($montant_global_pharmacie['montpaye']))
        // {
        //     # SERIALISATION DES DONNEES ET MISE EN SESSION
        //     Session::put('date_debut_cheq_global', serialize($date_debut));
        //     Session::put('date_fin_cheq_global', serialize($date_fin));
        //     Session::put('donnees_cheq_global', serialize($donnees));
        // }
        return view('ajax/_siege/service_reglement/point_global_cheques/resultat_cheq_global', $page_data);
    }

    public function affiche_tarif_prestataire(Request $req, $codpresta, $type_tarif)
    {
        $all_model = new All_model();

        if($type_tarif == 'N'){$table = 'tarifpresta'; $page_data['type_tarif'] = 'REGIME NORMAL';}
        else if($type_tarif == 'AM'){$table = 'tarifpresta_am'; $page_data['type_tarif'] = 'REGIME AUTOFINACE';}
        else if($type_tarif == 'AP'){$table = 'tarifpresta_ap'; $page_data['type_tarif'] = 'REGIME ASSURANCE';}
        else if($type_tarif == 'PB'){$table = 'tarifpresta_pb'; $page_data['type_tarif'] = 'REGIME PRIME BASSE';}
        else {$table = ''; $page_data['type_tarif'] = '';}

        # RECHERCHE DES TARIFS
        $page_data['donnees_tarifs_du_prestataire'] = $donnees_tarifs_du_prestataire = $all_model->recherche_les_tarifs_du_prestataire($table, $codpresta);
        $page_data['codpresta'] = $codpresta;

        if(count($donnees_tarifs_du_prestataire) === 0)
        {
            echo "Aucun tarif trouvé."; exit;
        }

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/parametrages_divers/tarif_prestataire/etats/etat_tarif_presta', $page_data);
        return $pdf->stream('Liste des tarifs du prestataire.pdf');
    }

    public function reseau_soins(Request $req)
    {
        $all_model = new All_model();

        $client = $req->input('client');
        $produit = $req->input('produit');

        $codprod = explode('*##*', $produit)[0];
        $niveau = explode('*##*', $produit)[1];
        $page_data['libelle_produit'] = explode('*##*', $produit)[2];
        $page_data['nom_client'] = explode('|', $client)[1];

        # RECHERCHE DE RESEAU
        $page_data['donnees_reseau'] = $donnees_reseau = $all_model->reseau_de_soins($niveau);
        $page_data['reseau_dedie'] = $reseau_dedie = $all_model->reseau_dedie($codprod);

        if(count($donnees_reseau) === 0)
        {
            echo "Aucune donnée trouvée."; exit();
        }

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/parametrages_divers/imprimer_reseau_de_soins/etats/reseau_soins', $page_data);
        return $pdf->stream('Réseau de soins.pdf');
    }

    public function liste_des_agences_un_opticien(Request $req, $codpresta)
    {
        $all_model = new All_model();
        # RECHERCHE DE RESEAU
        $page_data['donnees'] = $donnees = $all_model->agences_un_opticien($codpresta);

        if(count($donnees) === 0)
        {
            echo "Aucune donnée trouvée."; exit();
        }

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/parametrages_divers/agences_optiques/etat', $page_data);
        return $pdf->stream('Liste des agences optiques.pdf');
    }

    public function liste_des_agences_tous_opticiens(Request $req)
    {
        $all_model = new All_model();
        # RECHERCHE DE RESEAU
        $page_data['donnees'] = $donnees = $all_model->agences_tous_opticiens();

        if(count($donnees) === 0)
        {
            echo "Aucune donnée trouvée."; exit();
        }

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/parametrages_divers/agences_optiques/etat', $page_data);
        return $pdf->stream('Liste des agences optiques.pdf');
    }

    public function recherche_agence(Request $req)
    {
        $all_model = new All_model();
        $codpresta = $req->input('codpresta');

        $agence = $all_model->agences_un_opticien($codpresta);
        echo '<option value="0">Sélectionnez l\'agence</option>';
        foreach($agence as $value)
        {
            echo '<option value="'.$value->id_agence.'">'.$value->nompresta.' '.$value->nomcommune.' ('.$value->quartier.')</option>';
        }
    }

    public function recherche_plafond(Request $req)
    {
        $all_model = new All_model();
        $agence = $req->input('agence');
        $mois = date('Y-m');

        $conso = $all_model->consommation_agence($agence, $mois);
        $plafond = $all_model->get_field_by_id('presta_sous_presta_optique', 'plafond', 'id', $agence);
        $conso_affiche = $conso[0]->total_conso ?? 0;

        echo '
            <div class="col-md-4">
                <span style="width: 100%; font-size: 12pt; font-weight: bold;" class="badge bg-label-primary">Plafond : '.number_format($plafond, 0, ',', '.').' F</span>
            </div>
            <div class="col-md-4">
                <span style="width: 100%; font-size: 12pt; font-weight: bold;" class="badge bg-label-danger">Consommé : '.number_format($conso_affiche, 0, ',', '.').' F</span>
            </div>
            <div class="col-md-4">
                <span style="width: 100%; font-size: 12pt; font-weight: bold;" class="badge bg-label-success">Restant : '.number_format($plafond - $conso_affiche, 0, ',', '.').' F</span>
            </div>
        ';
    }

    public function recherche_direct_num_cheque(Request $req)
    {
        $all_model = new All_model();

        $numcheq_recherche = $req->input('numcheq');

        // RECHERCHE AVEC LE NUMERO DE CHEQUE
        $page_data['donnees'] = $donnees = $all_model->recherche_salle_archive('numcheq', $numcheq_recherche);

        if(count($donnees) === 0)
        {
            $page_data['nom_fichier_archive'] = "";
        }else
        {
            $page_data['nom_fichier_archive'] = $donnees[0]->libcourt.$numcheq_recherche;
        }

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/archivage/lot_rangement/resultat_recherche', $page_data);
    }

    public function mise_a_jour_des_plafonds(Request $req)
    {
        $all_model = new All_model();
        // RECHERCHE AVEC LE NUMERO DE CHEQUE
        $donnees = $all_model->assures_patho_declares();
        foreach($donnees as $value)
        {
            # MAJ DU PLAFOND (TABLE ADHERENT)
            $donnees = ['plafannuelpharm' => 200000];
            $all_model->update_ligne('adherent', $donnees, 'matricule', $value->matricule);

            # MAJ DU PLAFOND ATTEINT
            $donnees1 = ['traite' => 1, 'obs' => "TRAITE AUTOMATIQUEMENT APRES MAJ DU PLAFOND"];
            $all_model->update_ligne('seuils_pharmacie', $donnees1, 'matricule', $value->matricule);
        }
        echo "Succès !";
    }

    public function recherche_seuil(Request $req)
    {
        $all_model = new All_model();

        $type_seuil = $req->input('type_seuil');
        $seuil = $req->input('seuil');

        if($type_seuil == 'prestataire')
        {
            $page_data['donnees'] = $donnees = $all_model->stock_prestataire_seuil($seuil);
        }

        if($type_seuil == 'assure')
        {
            $page_data['donnees'] = $donnees = $all_model->stock_assure_seuil($seuil);
        }

        // var_dump($donnees); exit;

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/service_production/seuil_stock/resultat_recherche_seuil', $page_data);
    }

    public function recherche_donnees_pathologie(Request $req)
    {
        $all_model = new All_model();
        $societe = $req->input('societe');
        if($societe == 'toutes_societes')
        {
            $suite_req = "";
        }else
        {
            $suite_req = " AND client.numcli = '".$societe."' ";
        }
        $donnees = $all_model->donnees_assures_pathologies_chroniques($suite_req);
        // var_dump($donnees); exit;

        if(count($donnees) > 0)
        {
            # SERIALISATION DES DONNEES DE SINISTRE ET MISE EN SESSION
            Session::put('titre_document', 'LISTE DES ASSURES AYANT DES PATHOLOGIES CHRONIQUES');
            Session::put('donnees', $donnees);

            echo '<br><a href="'.config('app.url').'assures_pathologies_chroniques" target="_blank">
                    <span style="color: green; font-weight: 900;">Cliquez ici si les données ne sont pas affichées</span>
                    <span class="badge badge-center rounded-pill bg-info bg-glow">
                        <i class="ti ti-printer"></i>
                    </span>
                </a>
                <input type="hidden" id="status" value="succes">
                ';
        }else
        {
            echo '<br><span style="color: red;">Aucune donnée trouvée.</span><input type="hidden" id="status" value="erreur">';
        }
    }

    public function assures_pathologies_chroniques(Request $req)
    {
        $all_model = new All_model();

        # DESERIALISATION DE L'OBJET RECUPERE
        $donnees = $page_data['donnees'] = Session::get('donnees');
        // var_dump($donnees); exit;
        return view('ajax/_siege/service_production/assures_pathologies/etat', $page_data);
    }

    public function courrier(Request $req, $document)
    {
        $all_model = new All_model();
        # RECHERCHE
        if($document == 'deux_possibilites')
        {
            # GENERATION DU PDF
            $pdf = PDF::loadView('ajax/courriers/deux_possibilites');
            return $pdf->stream('Courrier.pdf');
        }
    }

    public function maj_cofos(Request $req)
    {
        $all_model = new All_model();
        $donnees = $all_model->maj_cofos();
        foreach($donnees as $value)
        {
            $donnees = ['matricule' => $value->matricule];
            $all_model->update_ligne('encaissement', $donnees, 'matricule', $value->matricule_confort);
        }
        echo "<center>Opération effectuée avec succès !</center>";
    }

    public function test_email(Request $req)
    {

        # EMAIL
        $_SESSION['objet'] = "SOGEMAD : TEST EMAIL";
        $contenu = [
                    'title' => '',
                    'body' => "
                    <br>
                    <div style='color: #073460; font-size: 8pt;'>
                        Cet e-mail est envoyé de manière automatique. Il n'est donc pas possible d'y répondre en retour.</a>
                    </div>"
                    ];
        \Mail::to("angedeniskouakou197@gmail.com")->send(new \App\Mail\ContactMail($contenu, '', "SOGEMAD : TEST EMAIL"));

        return "Mail envoyé avec succès !";

    }

    public function envoyerSms()
    {
        // Envoi SMS temporairement désactivé.
        return response()->json([
            'success' => false,
            'message' => 'L’envoi des SMS est temporairement désactivé.',
        ], 503);
    }

    public function maj_zero_bon(Request $req)
    {
        $all_model = new All_model();
        $donnees_presta = $all_model->get_table('presta_maj_zero_bon');
        foreach($donnees_presta as $value)
        {
            # MAJ PRESTA
            $donnees = ['sans_bon' => 1, 'date_sans_bon' => '2025-05-01', 'qte_bon_a_approvisionner' => 1];
            $all_model->update_ligne('presta', $donnees, 'codpresta', trim($value->codpresta));

            # MAJ BONDANALYSE
            $donnees = ['bonutilise' => 1];
            $all_model->update_ligne('gestionbon', $donnees, 'codpresta', trim($value->codpresta));
        }
    }

    public function recherche_prescription(Request $req)
    {
        $all_model = new All_model();
        $numbon_recherche = trim((string) ($req->input('numbon_recherche') ?? ''));
        $donnees_prescriptions = $all_model->prescriptions_du_bon($numbon_recherche) ?? [];

        $total_medicaments = count($donnees_prescriptions);
        $detail_mapping = [
            'code' => ['label' => 'Code', 'value' => 'pr_code'],
            'qte' => ['label' => 'Qté', 'value' => 'qte'],
            'qtite' => ['label' => 'Qté', 'value' => 'qtite'],
            'qteserv' => ['label' => 'Qté servie', 'value' => 'qteserv'],
            'pu' => ['label' => 'PU', 'value' => 'pu'],
            'prix' => ['label' => 'Prix', 'value' => 'prix'],
            'prixuni' => ['label' => 'Prix unitaire', 'value' => 'prixuni'],
            'montant' => ['label' => 'Montant', 'value' => 'montant'],
            'servi' => ['label' => 'Servi', 'value' => 'servi'],
            'part_sogemad' => ['label' => 'Part Sogemad', 'value' => 'part_sogemad'],
            'partso' => ['label' => 'Part So', 'value' => 'partso'],
            'rembourse' => ['label' => 'Remboursé', 'value' => 'rembourse'],
        ];

        echo '<style>
            .prescription-result-card {
                max-width: none;
                margin: 0;
                background: #fff;
                border: 1px solid #e7e0e1;
                border-radius: 16px;
                box-shadow: 0 8px 24px rgba(30, 22, 23, 0.06);
                overflow: hidden;
            }
            .prescription-result-header {
                background: linear-gradient(110deg, #fff 0%, #fbf3f4 100%);
                padding: 1.15rem 1.25rem 1rem;
                border-bottom: 1px solid #eee4e5;
            }
            .prescription-result-header-top {
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                align-items: center;
                gap: 0.8rem;
            }
            .prescription-result-title {
                font-size: 1rem;
                font-weight: 700;
                color: #1b191a;
                letter-spacing: 0.2px;
                text-transform: uppercase;
            }
            .prescription-result-badge {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: #fff1f2;
                color: #781a25;
                border: 1px solid #f0d6d9;
                border-radius: 999px;
                padding: 0.45rem 0.85rem;
                font-size: 0.82rem;
                font-weight: 700;
            }
            .prescription-result-number {
                display: inline-block;
                margin-top: 0.9rem;
                font-size: clamp(1.2rem, 2.1vw, 1.8rem);
                font-weight: 800;
                color: #1b191a;
                background: #fff7f7;
                border: 1px solid #f0d6d9;
                padding: 0.6rem 1rem;
                border-radius: 12px;
                box-shadow: 0 5px 14px rgba(179, 34, 49, 0.06);
            }
            .prescription-list {
                padding: 1rem 1.1rem;
                display: grid;
                gap: 0.75rem;
            }
            .prescription-item {
                display: flex;
                gap: 0.8rem;
                background: linear-gradient(110deg, #fff 0%, #fcf9f9 100%);
                border-radius: 14px;
                border: 1px solid #eee4e5;
                padding: 0.85rem 0.9rem;
                box-shadow: 0 5px 14px rgba(30, 22, 23, 0.035);
            }
            .prescription-index {
                min-width: 38px;
                height: 38px;
                border-radius: 12px;
                background: linear-gradient(135deg, #b32231 0%, #781a25 100%);
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 800;
                font-size: 0.92rem;
                box-shadow: 0 7px 15px rgba(179, 34, 49, 0.18);
            }
            .prescription-content {
                flex: 1;
                min-width: 0;
            }
            .prescription-name {
                font-weight: 800;
                color: #1b191a;
                font-size: 0.98rem;
                margin-bottom: 0.45rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
                flex-wrap: wrap;
            }
            .prescription-code {
                display: inline-flex;
                align-items: center;
                padding: 0.16rem 0.55rem;
                border-radius: 999px;
                background: #fff1f2;
                color: #781a25;
                font-size: 0.72rem;
                font-weight: 700;
            }
            .prescription-metas {
                display: flex;
                flex-wrap: wrap;
                gap: 0.55rem 0.8rem;
            }
            .prescription-meta {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                background: #fff;
                border: 1px solid #e8e0e0;
                border-radius: 999px;
                padding: 0.25rem 0.65rem;
                font-size: 0.78rem;
                color: #6d6667;
                font-weight: 600;
            }
            .prescription-meta strong {
                color: #302a2b;
            }
            .prescription-status {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 999px;
                font-weight: 700;
                padding: 0.28rem 0.7rem;
                border: 1px solid transparent;
            }
            .prescription-status-success {
                background: #fff1f2;
                color: #781a25;
                border-color: #f0d6d9;
            }
            .prescription-status-danger {
                background: #f1eeee;
                color: #332d2e;
                border-color: #ded7d8;
            }
            .prescription-empty {
                padding: 1.2rem 1.4rem;
                text-align: center;
                color: #5e5657;
                font-weight: 600;
                background: #fbf8f8;
                border-radius: 14px;
                border: 1px dashed #d9c9cb;
            }
            @media (max-width: 600px) {
                .prescription-item { flex-direction: column; }
                .prescription-index { align-self: flex-start; }
            }
        </style>
        <div class="prescription-result-card">
            <div class="prescription-result-header">
                <div class="prescription-result-header-top">
                    <span class="prescription-result-title">Détails de la prescription</span>
                    <span class="prescription-result-badge">'.htmlspecialchars((string) $total_medicaments).' médicament'.($total_medicaments > 1 ? 's' : '').'</span>
                </div>
                <div class="prescription-result-number">Bon : '.htmlspecialchars($numbon_recherche).'</div>
            </div>';

        if ($total_medicaments > 0) {
            echo '<div class="prescription-list">';
            $n = 1;
            foreach ($donnees_prescriptions as $value) {
                $nom_medicament = htmlspecialchars((string) ($value->pr_nom ?? $value->nom_medicament ?? 'Médicament sans nom'));
                $code_medicament = $value->pr_code ?? $value->code_medication ?? null;
                $details = [];

                foreach ($detail_mapping as $key => $config) {
                    $field = $config['value'];
                    if (!isset($value->{$field})) {
                        continue;
                    }

                    $raw_value = $value->{$field};
                    if ($raw_value === null || $raw_value === '' || (is_numeric($raw_value) && (float) $raw_value == 0 && !in_array($key, ['servi'], true))) {
                        continue;
                    }

                    $details[] = ['label' => $config['label'], 'value' => $raw_value];
                }

                if (empty($details)) {
                    $details[] = ['label' => 'Info', 'value' => 'Aucun détail additionnel'];
                }

                echo '<div class="prescription-item">
                        <div class="prescription-index">'.$n.'</div>
                        <div class="prescription-content">
                            <div class="prescription-name">
                                '.$nom_medicament.'
                                '.($code_medicament !== null && $code_medicament !== '' ? '<span class="prescription-code">'.htmlspecialchars((string) $code_medicament).'</span>' : '').'
                            </div>
                            <div class="prescription-metas">';

                foreach ($details as $detail) {
                    $label = htmlspecialchars((string) $detail['label']);
                    $val = htmlspecialchars((string) $detail['value']);
                    echo '<span class="prescription-meta"><strong>'.$label.'</strong> '.$val.'</span>';
                }

                $servi = isset($value->servi) ? (string) $value->servi : '';
                $servi_label = ($servi === '1' || strtolower($servi) === 'oui' || strtolower($servi) === 'true' || strtolower($servi) === 'yes') ? 'Déjà servi' : 'Non servi';
                $servi_class = ($servi === '1' || strtolower($servi) === 'oui' || strtolower($servi) === 'true' || strtolower($servi) === 'yes') ? 'prescription-status-success' : 'prescription-status-danger';

                echo '<span class="prescription-status '.$servi_class.'">'.$servi_label.'</span>';

                echo '</div></div></div>';
                $n++;
            }
            echo '</div>';
        } else {
            echo '<div class="prescription-empty">Aucune prescription trouvée pour ce bon.</div>';
        }

        echo '</div>';
    }

    public function mise_en_session_montant_depose(Request $req)
    {
        $montant = $req->input('montant');
        Session::put('total_sinistre_valide', $montant);
    }

    public function rechercher_validation_sinistre_agent(Request $req)
    {
        $all_model = new All_model();
        $utilisateur = $req->input('utilisateur');
        $date_debut = $req->input('date_debut');
        $date_fin = $req->input('date_fin');

        # DECOUP
        $login = explode('|', $utilisateur)[0];
        $page_data['nom_user'] = explode('|', $utilisateur)[1];

        $page_data['donnees'] = $donnees = $all_model->validation_sinistre_agent($login, $date_debut, $date_fin);
        // var_dump($donnees); exit;


        # CHARGEMENT DE LA VUE
        return view('ajax/user_valide_sinistre/resultat_recherche', $page_data);
    }

    public function medecins_fichiers_upload(Request $req)
    {
        $codpresta = session()->get('userdata')['user_codpresta'] ?? null;
        if (!$codpresta) {
            return response()->json(['success' => false, 'message' => 'Prestataire introuvable.'], 422);
        }

        if (!$req->hasFile('fichier')) {
            return response()->json(['success' => false, 'message' => 'Fichier manquant.'], 422);
        }

        $file = $req->file('fichier');
        if (!$file->isValid()) {
            return response()->json(['success' => false, 'message' => 'Fichier invalide.'], 422);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?? '');
        if ($extension !== 'csv') {
            return response()->json(['success' => false, 'message' => 'Le fichier doit être au format CSV.'], 422);
        }

        try {
            $content = file_get_contents($file->getRealPath());
            $id = DB::table('medecins_fichiers')->insertGetId([
                'codpresta' => $codpresta,
                'nom_fichier' => $file->getClientOriginalName(),
                'extension' => $extension,
                'mime_type' => $file->getClientMimeType(),
                'taille' => $file->getSize(),
                'fichier' => $content,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['success' => true, 'id' => $id]);
        } catch (\Throwable $e) {
            Log::error('Erreur upload CSV médecins', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Erreur lors de l\'enregistrement.'], 500);
        }
    }

    public function medecins_fichiers_liste(Request $req)
    {
        if ((session()->get('userdata')['user_profil'] ?? null) != '7') {
            return response()->json(['success' => false, 'message' => 'Accès refusé.'], 403);
        }
        $fichiers = DB::table('medecins_fichiers')
            ->leftJoin('presta', 'presta.codpresta', '=', 'medecins_fichiers.codpresta')
            ->orderBy('medecins_fichiers.created_at', 'desc')
            ->get([
                'medecins_fichiers.id',
                'medecins_fichiers.codpresta',
                'presta.nompresta',
                'medecins_fichiers.nom_fichier',
                'medecins_fichiers.taille',
                'medecins_fichiers.created_at',
            ]);

        return response()->json(['success' => true, 'fichiers' => $fichiers]);
    }

    public function medecins_fichiers_telecharger($id)
    {
        if ((session()->get('userdata')['user_profil'] ?? null) != '7') {
            abort(403);
        }
        $fichier = DB::table('medecins_fichiers')
            ->where('id', $id)
            ->first();

        if (!$fichier) {
            abort(404);
        }

        $headers = [
            'Content-Type' => $fichier->mime_type ?: 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . ($fichier->nom_fichier ?: 'medecins.csv') . '"',
        ];

        return response()->make($fichier->fichier, 200, $headers);
    }

    public function chargement_fichier_medecins(Request $req)
    {
        $all_model = new All_model();
        $prestataire = $req->input('prestataire');
        $tmpnomfic = $_FILES['fichier']['tmp_name'];
        $nomfic = $_FILES['fichier']['name'];

        // Vérifier que le prestataire est sélectionné
        if(empty($prestataire) || $prestataire == '0')
        {
            exit("Veuillez sélectionner un prestataire");
        }

        // Vérifier que le prestataire existe
        $presta_existant = $all_model->get_table_where('presta', 'codpresta', $prestataire);
        if(count($presta_existant) == 0)
        {
            exit("Le prestataire sélectionné n'existe pas");
        }

        if(!is_uploaded_file($tmpnomfic))
        {
            exit("Le fichier est introuvable");
        }

        # On vérifie maintenant l'extension
        $extensions_valides = array( 'csv','xlsx','txt' );

        //1. strrchr renvoie l'extension avec le point (« . »).
        //2. substr(chaine,1) ignore le premier caractère de chaine.
        //3. strtolower met l'extension en minuscules.
        $extension_upload = strtolower( substr( strrchr($_FILES['fichier']['name'], '.'), 1) );
        if (!in_array($extension_upload,$extensions_valides))
        {
            exit("Le fichier n'a pas une extension correcte");
        }
        else
        {
            $fp = fopen($tmpnomfic, "r");
            $donnees_medecins = array();
            $ligne_num = 0;
            $premiereLigne = true;


            // Lire tout le contenu du fichier
            $contenu = file_get_contents($tmpnomfic);

            // Essayer de détecter l'encodage courant
            $encodages_possibles = ['UTF-8', 'ISO-8859-1', 'Windows-1252', 'ASCII', 'UTF-16', 'UTF-16LE', 'UTF-16BE'];
            $encodage_detecte = mb_detect_encoding($contenu, $encodages_possibles, true);

            // Si ce n'est pas de l'UTF-8, convertir
            if ($encodage_detecte !== 'UTF-8') {
                $contenu = mb_convert_encoding($contenu, 'UTF-8', $encodage_detecte ?: 'auto');
            }

            // Créer un flux temporaire en UTF-8

            $cheminTmp = $_SERVER['DOCUMENT_ROOT'] . "/tmp/upload_" . uniqid() . ".csv";

            $temp = fopen($cheminTmp, "w+");
            fwrite($temp, $contenu);
            rewind($temp);
            $fp = $temp;


            while (($ligne = fgets($fp)) !== false) {
                $ligne = trim($ligne);
                if ($premiereLigne) {
                    error_log("En-tête CSV : " . $ligne);
                    $delimiteur = (substr_count($ligne, ';') > substr_count($ligne, ',')) ? ';' : ',';
                    $premiereLigne = false;
                    continue;
                }
                if (!empty($ligne)) {
                    $infos = str_getcsv($ligne, $delimiteur);
                    if (count($infos) >= 4) {
                        $nomedecin = trim($infos[0]);
                        $specialitemed = trim($infos[1]);
                        $numordre = trim($infos[2]);
                        $contact = trim($infos[3]);

                        if (!empty($nomedecin) && !empty($specialitemed) && !empty($numordre) && !empty($contact)) {
                            $ligne_num++;
                            $donnees_medecins[] = [
                                'ligne' => $ligne_num,
                                'nomedecin' => $nomedecin,
                                'codpresta' => $prestataire,
                                'specialitemed' => $specialitemed,
                                'numordre' => $numordre,
                                'etat'=> 'Actif',
                                'contact' => $contact,

                            ];
                        }
                    }
                }
            }
            fclose($fp);

            error_log("Nombre total de médecins extraits: " . count($donnees_medecins));

            // Stocker les données en session pour l'enregistrement
            Session::put('donnees_medecins_import', $donnees_medecins);
            Session::put('prestataire_import', $prestataire);

            // Debug: afficher le nombre de données extraites
            echo '<div class="alert alert-info">
                    <strong>Résultats :</strong> Nombre de médecins extraits: ' . count($donnees_medecins) . '
                  </div>';

            // Afficher les données extraites
            echo '
            <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                <div class="card-body">
                    <h5 class="card-title">Données extraites du fichier</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Ligne</th>
                                    <th>Nom du médecin</th>
                                    <th>Prestataire</th>
                                    <th>Spécialité</th>
                                    <th>Numéro d\'ordre</th>
                                    <th>Etat</th>
                                    <th>Contact</th>


                                </tr>
                            </thead>
                            <tbody>';

            if(count($donnees_medecins) > 0)
            {
                foreach($donnees_medecins as $medecin)
                {
                    echo '<tr>
                            <td>'.$medecin['ligne'].'</td>
                            <td>'.$medecin['nomedecin'].'</td>
                            <td>'.$medecin['codpresta'].'</td>
                            <td>'.$medecin['specialitemed'].'</td>
                            <td>'.$medecin['numordre'].'</td>
                            <td>'.$medecin['etat'].'</td>
                            <td>'.$medecin['contact'].'</td>
                          </tr>';
                }
            }
            else
            {
                echo '<tr><td colspan="7" class="text-center">Aucune donnée valide trouvée dans le fichier</td></tr>';
            }

            echo '</tbody>
                        </table>
                    </div>
                </div>
            </div>';

            // Afficher les informations sur le format attendu
            echo '<div class="alert alert-warning">
                    <strong>Format attendu du fichier CSV:</strong>
                    <br><strong>Structure:</strong> nom_medecin,specialite,numero_ordre
                    <br><strong>Exemple:</strong> Dr. Jean Dupont,Cardiologie,12345,0123456789
                    <br><strong>Note:</strong> Chaque ligne doit contenir les informations suivantes:
                    <ul>
                         <li>Nom du médecin</li>
                        <li>Spécialité</li>
                        <li>Numéro d\'ordre</li>
                        <li>Contact</li>
                    </ul>
                    <br><strong>Note:</strong> La première ligne est considérée comme en-tête et ignorée
                  </div>';

            echo '</tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div id="div_btn_charger_fichier" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                <br>
                <center>
                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="enregistrer_medecins();" type="button" class="btn btn-success waves-effect waves-light">
                        <i class=\'menu-icon tf-icons ti ti-upload\'></i> Enregistrer les données
                    </button>
                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="appelle_page(\'importer_medecins\');" type="button" class="btn btn-youtube waves-effect waves-light">
                        <i class=\'menu-icon tf-icons ti ti-x\'></i> Annuler l\'opération
                    </button>
                </center>
                <br>
            </div>';
        }
    }

    public function enregistrement_donnees_medecins(Request $req)
    {
        $all_model = new All_model();

        // Récupérer les données de la session
        $donnees_medecins = Session::get('donnees_medecins_import');
        $prestataire = Session::get('prestataire_import');

        if(!$donnees_medecins || !$prestataire)
        {
            echo '<div class="alert alert-danger">Erreur: Données de session non trouvées.</div>';
            return;
        }

        $compteur_succes = 0;
        $compteur_erreur = 0;
        $erreurs = array();

        foreach($donnees_medecins as $medecin)
        {
            try
            {
                // Vérifier si le médecin existe déjà (par nom et prestataire)
                $medecin_existant = $all_model->get_table_where('medecin', 'codpresta', $medecin['codpresta']);

                // Vérifier aussi par numéro d'ordre si spécifié
                // $medecin_existant_ordre = null;
                // if(!empty($medecin['numordre'])) {
                //     $medecin_existant_ordre = $all_model->get_table_where('medecin', 'numordre', $medecin['numordre']);
                // }

                $medecin_existant = null;
                if(!empty($medecin['codpresta'])) {
                    $medecin_existant_ordre = $all_model->get_table_where('medecin', 'codpresta', $medecin['codpresta']);
                }

                // if($medecin_existante && count($medecin_existant) > 0)
                // {
                //     $compteur_erreur++;
                //     $erreurs[] = "Ligne ".$medecin['ligne'].": Ce medecin existe déjà dans ce centre '".$medecin['codpresta']."' existe déjà.";
                //     continue;
                // }

                // if($medecin_existant_ordre && count($medecin_existant_ordre) > 0)
                // {
                //     $compteur_erreur++;
                //     $erreurs[] = "Ligne ".$medecin['ligne'].": Le numéro d'ordre '".$medecin['numordre']."' est déjà utilisé.";
                //     continue;
                // }

                // Préparer les données pour l'insertion
                $donnees = [
                    'codpresta' => $prestataire,
                    'nomedecin' => $medecin['nomedecin'],
                    'specialitemed' => $medecin['specialitemed'],
                    'numordre' => $medecin['numordre'],
                    'etat' => 'Actif', // Actif par défaut
                    'contact' => isset($medecin['contact']) ? $medecin['contact'] : '',
                ];

                // Insérer le médecin
                $all_model->add_ligne('medecin', $donnees);
                $compteur_succes++;
            }
            catch(\Exception $e)
            {
                $compteur_erreur++;
                $erreurs[] = "Ligne ".$medecin['ligne'].": Erreur lors de l'insertion - ".$e->getMessage();
            }
        }

        // Nettoyer la session
        Session::forget('donnees_medecins_import');
        Session::forget('prestataire_import');

        // Afficher le résultat
        echo '<div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                <div class="card-body">
                    <h5 class="card-title">Résultat de l\'import</h5>
                    <div class="alert alert-success">
                        <strong>Succès:</strong> '.$compteur_succes.' médecins importés avec succès.
                    </div>';

        if($compteur_erreur > 0)
        {
            echo '<div class="alert alert-warning">
                    <strong>Erreurs:</strong> '.$compteur_erreur.' médecins n\'ont pas pu être importés.
                  </div>
                  <div class="alert alert-info">
                    <strong>Détails des erreurs:</strong><br>';
            foreach($erreurs as $erreur)
            {
                echo '- '.$erreur.'<br>';
            }
            echo '</div>';
        }

        echo '</div>
            </div>
            <div id="div_btn_charger_fichier" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                <br>
                <center>
                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="appelle_page(\'importer_medecins\');" type="button" class="btn btn-primary waves-effect waves-light">
                        <i class=\'menu-icon tf-icons ti ti-arrow-left\'></i> Retour à l\'import
                    </button>
                </center>
                <br>
            </div>';
    }
    public function liste_medecins(Request $request) {
        $all_model = new All_model();
        $bandeau = "Ajouter un médecin.";
        $codpresta = $request->input('codpresta');
        if ($codpresta && $codpresta != '0') {
            $page_data['donnees_medecins'] = $all_model->get_table_where('medecin', 'codpresta', $codpresta);
        } else {
            $page_data['donnees_medecins'] = $all_model->get_table('medecin');
        }
        $page_data['bandeau'] = $bandeau;
        $page_data['presta'] = $all_model->get_table('presta'); // <-- bien ici

        return view('ajax/parametrages_divers/liste_medecins/form', $page_data);
    }

    public function modifier_medecin(Request $request)
    {
        $all_model = new All_model();
        $codmed = $request->input('codmed');
        $nomedecin = trim($request->input('nomedecin'));
        $specialitemed = trim($request->input('specialitemed'));
        $numordre = trim($request->input('numordre'));
        $contact = trim($request->input('contact'));

        if ($nomedecin === '' || $specialitemed === '' || $numordre === '') {
            return response()->json([
                'success' => false,
                'message' => 'Le nom, la spécialité et le numéro d\'ordre sont obligatoires.'
            ], 422);
        }

        $data = [
            'nomedecin' => $nomedecin,
            'specialitemed' => $specialitemed,
            'numordre' => $numordre,
            'contact' => $contact,
        ];
        $all_model->update_ligne('medecin', $data, 'codmed', $codmed);
        return response()->json(['success' => true]);
    }

    public function supprimer_medecin(Request $request)
    {
        $all_model = new All_model();
        $codmed = $request->input('codmed');

        if (!$codmed) {
            return response()->json(['success' => false, 'message' => 'Code médecin manquant.'], 422);
        }

        try {
            $all_model->delete_ligne('medecin', 'codmed', $codmed);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Suppression impossible.'], 500);
        }
    }

    public function creer_garantie(Request $req)
    {
        $all_model = new All_model();

        // Récupération des données du formulaire
        $codgaran = trim($req->input('codgaran'));
        $libgaran = trim($req->input('libgaran'));
        $codtypgar = trim($req->input('codtypgar'));
        $pratique = $req->input('pratique');
        $agemin = $req->input('agemin') ?? 0;
        $agemax = $req->input('agemax') ?? 120;
        $tauxpol = $req->input('tauxpol') ?? 0;
        $tauxpub = $req->input('tauxpub') ?? 0;
        $tauxcomp = $req->input('tauxcomp') ?? 0;
        $carence = $req->input('carence') ?? 0;
        $plafond = $req->input('plafond') ?? 0;

        // Validation des champs obligatoires
        if (empty($codgaran) || empty($libgaran) || empty($codtypgar) || $pratique === '') {
            return response()->json([
                'success' => false,
                'message' => 'Veuillez remplir tous les champs obligatoires.'
            ]);
        }

        // Vérification si la garantie existe déjà
        $garantie_existante = $all_model->get_table_where('garantie', 'codgaran', $codgaran);
        if (count($garantie_existante) > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Une garantie avec ce code existe déjà.'
            ]);
        }

        try {
            // Insertion dans la table garantie
            $donnees_garantie = [
                'codgaran' => $codgaran,
                'libgaran' => $libgaran,
                'codtypgar' => $codtypgar,
                'pratique' => $pratique,
                'agemin' => $agemin,
                'agemax' => $agemax
            ];

            $all_model->add_ligne('garantie', $donnees_garantie);

            // Si des paramètres de tarification sont fournis, les ajouter dans garantieproduit
            if ($tauxpol > 0 || $tauxpub > 0 || $tauxcomp > 0 || $carence > 0 || $plafond > 0) {
                // Récupérer tous les produits pour créer les associations
                $produits = $all_model->get_table('produit');

                foreach ($produits as $produit) {
                    $donnees_garantieproduit = [
                        'codtypgar' => $codtypgar,
                        'codprod' => $produit->codprod,
                        'tauxpol' => $tauxpol,
                        'tauxpub' => $tauxpub,
                        'tauxcomp' => $tauxcomp,
                        'carence' => $carence,
                        'plafond' => $plafond
                    ];

                    $all_model->add_ligne('garantieproduit', $donnees_garantieproduit);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Garantie créée avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la garantie: ' . $e->getMessage()
            ]);
        }
    }

    public function verifier_code_garantie(Request $req)
    {
        $all_model = new All_model();

        $code = trim($req->input('code'));
        $libelle = trim($req->input('libelle'));

        if (empty($code)) {
            return response()->json([
                'exists' => false,
                'suggestions' => []
            ]);
        }

        // Vérifier si le code existe déjà
        $garantie_existante = $all_model->get_table_where('garantie', 'codgaran', $code);
        $exists = count($garantie_existante) > 0;

        // Générer des suggestions si le code existe
        $suggestions = [];
        if ($exists) {
            // Générer des variations du code
            $baseCode = substr($code, 0, 3); // Prendre les 3 premiers caractères
            $suggestions = [
                $baseCode . '1',
                $baseCode . '2',
                $baseCode . 'A',
                $baseCode . 'B',
                $code . 'X',
                $code . 'N'
            ];

            // Vérifier quelles suggestions sont disponibles
            $suggestions_disponibles = [];
            foreach ($suggestions as $suggestion) {
                $verif = $all_model->get_table_where('garantie', 'codgaran', $suggestion);
                if (count($verif) === 0) {
                    $suggestions_disponibles[] = $suggestion;
                }
            }

            $suggestions = $suggestions_disponibles;
        }

        return response()->json([
            'exists' => $exists,
            'suggestions' => $suggestions
        ]);
    }

    public function recharger_types_garantie(Request $req)
    {
        $all_model = new All_model();

        // Récupérer tous les types de garanties
        $typgarantie = $all_model->get_table('typgarantie');

        $html = '<option value="">Sélectionnez un type</option>';
        foreach($typgarantie as $value) {
            $html .= '<option value="'.$value->codtypgar.'">'.$value->codtypgar.' - '.$value->libtypgar.'</option>';
        }

        return $html;
    }

    public function get_codgaran_from_codtypgar(Request $req)
    {
        $all_model = new All_model();
        $codtypgar = trim($req->input('codtypgar'));

        if (empty($codtypgar)) {
            return response()->json(['success' => false, 'message' => 'Code type garantie requis']);
        }

        // Récupérer le codgaran correspondant au codtypgar
        $garantie = $all_model->get_table_where('garantie', 'codtypgar', $codtypgar);

        if (count($garantie) > 0) {
            return response()->json([
                'success' => true,
                'codgaran' => $garantie[0]->codgaran
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Aucune garantie trouvée pour ce type']);
    }

    public function get_garanties_list(Request $req)
    {
        $all_model = new All_model();

        try {
            // Récupérer toutes les garanties
            $garanties = $all_model->get_table('garantie');

            // Préparer la liste des garanties
            $garanties_list = [];
            foreach ($garanties as $garantie) {
                $garanties_list[] = [
                    'codgaran' => $garantie->codgaran,
                    'libgaran' => $garantie->libgaran
                ];
            }

            return response()->json([
                'success' => true,
                'garanties' => $garanties_list
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des garanties: ' . $e->getMessage()
            ]);
        }
    }

    // Liste des garanties (pour modal)
    public function liste_garanties(Request $request)
    {
        try {
            $garanties = DB::table('garantie')
                ->select('codgaran','libgaran','codtypgar','pratique','agemin','agemax')
                ->orderBy('libgaran')
                ->get();
            return response()->json(['success' => true, 'garanties' => $garanties]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // Récupération d'une garantie
    public function get_garantie(Request $request)
    {
        $codgaran = trim($request->input('codgaran'));
        if ($codgaran === '') {
            return response()->json(['success' => false, 'message' => 'Paramètre manquant']);
        }
        try {
            $garantie = DB::table('garantie')->where('codgaran', $codgaran)->first();
            return response()->json(['success' => (bool)$garantie, 'garantie' => $garantie]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // Modification d'une garantie
    public function modifier_garantie(Request $request)
    {
        $all_model = new All_model();
        $codgaran = trim($request->input('codgaran'));
        $libgaran = trim($request->input('libgaran'));
        $codtypgar = trim($request->input('codtypgar'));
        $pratique = $request->input('pratique');
        $agemin = $request->input('agemin');
        $agemax = $request->input('agemax');

        if ($codgaran === '' || $libgaran === '' || $codtypgar === '' || $pratique === '' || $pratique === null) {
            return response()->json(['success' => false, 'message' => 'Veuillez renseigner tous les champs obligatoires.']);
        }

        try {
            $donnees = [
                'libgaran' => $libgaran,
                'codtypgar' => strtoupper($codtypgar),
                'pratique' => (int)$pratique,
                'agemin' => $agemin !== '' ? (int)$agemin : null,
                'agemax' => $agemax !== '' ? (int)$agemax : null,
            ];
            $all_model->update_ligne('garantie', $donnees, 'codgaran', $codgaran);
            return response()->json(['success' => true, 'message' => 'Garantie modifiée avec succès.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function creer_examen(Request $request)
    {
        $all_model = new All_model();

        $numexam = trim($request->input('numexam'));
        $denomination = trim($request->input('denomination'));
        $codfamexam = trim($request->input('codfamexam'));
        $codgaran = trim($request->input('codgaran'));
        $codtypgar = trim($request->input('codtypgar')); // Ajout du codtypgar
        $cot = $request->input('cot') ?? 0;

        if ($numexam === '' || $denomination === '' || $codfamexam === '' || $codgaran === '' || $codtypgar === '') {
            return response()->json([
                'success' => false,
                'message' => "Veuillez renseigner tous les champs obligatoires."
            ]);
        }

        // Vérifier l'existence
        $existant = $all_model->get_table_where('examen', 'numexam', $numexam);
        if (count($existant) > 0) {
            return response()->json([
                'success' => false,
                'message' => "Un examen avec ce code existe déjà."
            ]);
        }

        try {
            $donnees = [
                'numexam' => $numexam,
                'denomination' => $denomination,
                'codfamexam' => strtoupper($codfamexam),
                'codgaran' => strtoupper($codgaran),
                'codtypgar' => strtoupper($codtypgar), // Ajout du codtypgar
                'cot' => $cot,
            ];

            $all_model->add_ligne('examen', $donnees);

            return response()->json([
                'success' => true,
                'message' => "Examen créé avec succès."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de l\'examen: ' . $e->getMessage()
            ]);
        }
    }

    public function liste_examens(Request $request)
    {
        $all_model = new All_model();
        try {
            $examens = DB::table('examen')->orderBy('denomination')->get();
            return response()->json([
                'success' => true,
                'examens' => $examens,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function get_examen(Request $request)
    {
        $numexam = trim($request->input('numexam'));
        if ($numexam === '') {
            return response()->json(['success' => false, 'message' => 'Paramètre manquant']);
        }
        try {
            $examen = DB::table('examen')->where('numexam', $numexam)->first();
            return response()->json([
                'success' => $examen ? true : false,
                'examen' => $examen,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function modifier_examen(Request $request)
    {
        $all_model = new All_model();
        $numexam = trim($request->input('numexam'));
        $denomination = trim($request->input('denomination'));
        $codfamexam = trim($request->input('codfamexam'));
        $codgaran = trim($request->input('codgaran'));
        $codtypgar = trim($request->input('codtypgar'));
        $cot = $request->input('cot') ?? 0;

        if ($numexam === '' || $denomination === '' || $codfamexam === '' || $codgaran === '' || $codtypgar === '') {
            return response()->json([
                'success' => false,
                'message' => "Veuillez renseigner tous les champs obligatoires."
            ]);
        }

        try {
            $donnees = [
                'denomination' => $denomination,
                'codfamexam' => strtoupper($codfamexam),
                'codgaran' => strtoupper($codgaran),
                'codtypgar' => strtoupper($codtypgar),
                'cot' => $cot,
            ];
            $all_model->update_ligne('examen', $donnees, 'numexam', $numexam);
            return response()->json(['success' => true, 'message' => "Examen modifié avec succès."]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // Prestataires: liste, détail, modification
        public function liste_prestataires(Request $request)
    {
        try {
            // Left join + groupBy pour compter les users liés en neutralisant casse/espaces
            $prestataires = DB::table('presta')
                ->leftJoin('user as u', function($join){
                    $join->on(DB::raw('TRIM(UPPER(u.user_codpresta))'), '=', DB::raw('TRIM(UPPER(presta.codpresta))'));
                })
                ->select(
                    'presta.codpresta',
                    'presta.nompresta',
                    'presta.ville',
                    'presta.commune',
                    'presta.codecateg',
                    'presta.actif',
                    'presta.codtypets',
                    'presta.numniv',
                    'presta.email',
                    'presta.tel as contact',
                    'presta.libelcheq',
                    DB::raw('CASE WHEN COUNT(u.user_id) > 0 THEN 1 ELSE 0 END AS informatise')
                )
                ->groupBy(
                    'presta.codpresta',
                    'presta.nompresta',
                    'presta.ville',
                    'presta.commune',
                    'presta.codecateg',
                    'presta.actif',
                    'presta.codtypets',
                    'presta.numniv',
                    'presta.email',
                    'presta.tel',
                    'presta.libelcheq'
                )
                ->orderBy('presta.nompresta')
                ->get();
            return response()->json(['success' => true, 'prestataires' => $prestataires]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }


    public function get_prestataire(Request $request)
    {
        $codpresta = trim($request->route('codpresta') ?? $request->input('codpresta') ?? '');
        if ($codpresta === '') {
            return response()->json(['success' => false, 'message' => 'Paramètre manquant']);
        }
        try {
            $presta = DB::table('presta')->where('codpresta', $codpresta)->first();
            return response()->json(['success' => (bool)$presta, 'prestataire' => $presta]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function modifier_prestataire(Request $req)
    {
        $all_model = new All_model();

        $codpresta = trim($req->input('codpresta'));
        $nompresta = $req->input('nompresta');
        $libelle_cheque = $req->input('libelle_cheque');
        $actif = 1;
        $prefinance = $req->input('prefinance');
        $ville = $req->input('ville');
        $commune = $req->input('commune');
        $email = $req->input('email');
        $localisation = $req->input('localisation');
        $representant = $req->input('representant');
        $contact = $req->input('contact');
        $fax = $req->input('fax');
        $adresse = $req->input('adresse');
        $contact_directeur = $req->input('contact_directeur');
        $contact_gestionnaire = $req->input('contact_gestionnaire');
        $contact_accueil = $req->input('contact_accueil');
        $surveillance = 0;
        $codtypets = $req->input('codtypets');
        $numniv = $req->input('numniv');
        $codecateg = $req->input('codecateg');
        $new_gestion = 0;
        $gestion_par_service = 0;
        $date_new_gestion = $req->input('date_new_gestion');
        $tarif_AM = $req->input('tarif_AM');
        $tarif_AP = $req->input('tarif_AP');

        if ($codpresta === '' || trim($nompresta) === '' || trim($libelle_cheque) === '') {
            return response()->json(['success' => false, 'message' => "Veuillez renseigner les champs obligatoires (code, nom, libellé chèque)."]);
        }

        $decoup_ville = explode('|', (string)$ville);
        $decoup_commune = explode('|', (string)$commune);

        try {
            $donnees = [
                'nompresta' => $nompresta,
                'libelcheq' => $libelle_cheque,
                'adresse' => $adresse,
                'sitgeo' => $localisation,
                'idville' => is_array($decoup_ville) && count($decoup_ville) > 1 ? $decoup_ville[0] : DB::raw('idville'),
                'ville' => is_array($decoup_ville) && count($decoup_ville) > 1 ? $decoup_ville[1] : DB::raw('ville'),
                'idcommune' => is_array($decoup_commune) && count($decoup_commune) > 1 ? $decoup_commune[0] : DB::raw('idcommune'),
                'commune' => is_array($decoup_commune) && count($decoup_commune) > 1 ? $decoup_commune[1] : DB::raw('commune'),
                'tel' => $contact,
                'fax' => $fax,
                'email' => $email,
                'represent' => $representant,
                'numniv' => $numniv,
                'codtypets' => $codtypets,
                'codecateg' => $codecateg,
                'actif' => $actif,
                'gestion_par_service' => $gestion_par_service,
                'new_gestion' => $new_gestion,
                'date_new_gestion' => $date_new_gestion,
                'tarif_AM' => $tarif_AM,
                'tarif_AP' => $tarif_AP,
                'cprefinance' => $prefinance,
                'cel_directeur' => $contact_directeur,
                'cel_gestionnaire' => $contact_gestionnaire,
                'cel_accueil' => $contact_accueil,
                'surveillance_examen' => $surveillance,
                'sans_bon' => 0,
            ];
            $all_model->update_ligne('presta', $donnees, 'codpresta', $codpresta);
            return response()->json(['success' => true, 'message' => 'Prestataire modifié avec succès.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function maj_photos_g4s_form()
    {
        return view('maj_photos_g4s_form');
    }

    public function maj_photos_g4s(Request $req)
    {
        $all_model = new All_model();
        $donnees = $all_model->maj_photos_g4s();

        $resultats = [];
        $succes = 0;
        $erreurs = 0;

        foreach($donnees as $value)
        {
            $anc_mtr = $value->anc_mtr;
            $nvo_mtr = $value->nvo_mtr;

            // Construire les chemins des photos
            $anc_photo = "https://www.caresogemad.net/imagesogemad/" . $anc_mtr . ".png";
            $nvo_photo = "https://www.caresogemad.net/imagesogemad/" . $nvo_mtr . ".png";

            $resultat = [
                'ancien_matricule' => $anc_mtr,
                'nouveau_matricule' => $nvo_mtr,
                'ancien_chemin' => $anc_photo,
                'nouveau_chemin' => $nvo_photo,
                'statut' => '',
                'message' => ''
            ];

            // Vérifier si le fichier existe
            if (file_exists($anc_photo))
            {
                // Tenter de renommer le fichier
                if (rename($anc_photo, $nvo_photo))
                {
                    $resultat['statut'] = 'succes';
                    $resultat['message'] = 'Fichier renommé avec succès !';
                    $succes++;
                }
                else
                {
                    $resultat['statut'] = 'erreur';
                    $resultat['message'] = 'Erreur lors du renommage.';
                    $erreurs++;
                }
            }
            else
            {
                $resultat['statut'] = 'warning';
                $resultat['message'] = 'Le fichier n\'existe pas.';
                $erreurs++;
            }

            $resultats[] = $resultat;
        }

        // Retourner la vue avec les résultats
        return view('maj_photos_g4s', compact('resultats', 'succes', 'erreurs'));
    }

    /**
     * Récupère toutes les données nécessaires pour le rapport d'état client
     */
    private function recupererDonneesRapport($all_model, $client_id, $date_debut, $date_fin)
    {
        return [
            'beneficiaires_par_filiation_produit' => $this->getBeneficiairesParFiliationProduit($all_model, $client_id),
            'beneficiaires_ayant_consomme' => $this->getBeneficiairesAyantConsomme($all_model, $client_id, $date_debut, $date_fin),
            'cumul_factures_recues' => $this->getCumulFacturesRecues($all_model, $client_id, $date_debut, $date_fin),
            'etat_factures_mois_mois' => $this->getEtatFacturesMoisMois($all_model, $client_id, $date_debut, $date_fin),
            'consommations_par_famille_produit' => $this->getConsommationsParFamilleProduit($all_model, $client_id, $date_debut, $date_fin),
            'consommations_pharmacie' => $this->getConsommationsPharmacie($all_model, $client_id, $date_debut, $date_fin),
            'pathologies_assures_principaux' => $this->getPathologiesAssuresPrincipaux($all_model, $client_id),
            'pathologies_beneficiaires' => $this->getPathologiesBeneficiaires($all_model, $client_id)
        ];
    }

    /**
     * Nombre de bénéficiaires par filiation par produit
     */
    private function getBeneficiairesParFiliationProduit($all_model, $client_id)
    {
        $sql = "SELECT
                    f.libfiliation,
                    p.libprod,
                    COUNT(a.matricule) as nombre_beneficiaires
                FROM adherent a
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN produit p ON a.codprod = p.codprod
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN client c ON pol.numcli = c.numcli
                WHERE c.numcli = :client_id
                AND a.datret IS NULL
                AND a.carte = 0
                GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
                ORDER BY f.libfiliation, p.libprod";

        return DB::select($sql, ['client_id' => $client_id]);
    }

    /**
     * Nombre de bénéficiaires par filiation par produit ayant consommé
     */
    private function getBeneficiairesAyantConsomme($all_model, $client_id, $date_debut, $date_fin)
    {
        $sql = "SELECT
                    f.libfiliation,
                    p.libprod,
                    COUNT(DISTINCT a.matricule) as nombre_beneficiaires
                FROM adherent a
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN produit p ON a.codprod = p.codprod
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN client c ON pol.numcli = c.numcli
                INNER JOIN recepsin r ON a.matricule = r.matricule
                WHERE c.numcli = :client_id
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                AND a.datret IS NULL
                AND a.carte = 0
                GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
                ORDER BY f.libfiliation, p.libprod";

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * Cumul des factures reçues
     */
    private function getCumulFacturesRecues($all_model, $client_id, $date_debut, $date_fin)
    {
        $sql = "SELECT
                    COUNT(r.numrecep) as nombre_factures,
                    SUM(r.montant) as montant_total,
                    AVG(r.montant) as montant_moyen
                FROM recepsin r
                INNER JOIN client c ON r.numcli = c.numcli
                WHERE c.numcli = :client_id
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                AND r.valide != 1
                AND r.archive != 1";

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * État des factures reçues mois/mois
     */
    private function getEtatFacturesMoisMois($all_model, $client_id, $date_debut, $date_fin)
    {
        $sql = "SELECT
                    DATE_FORMAT(r.datcrea, '%Y-%m') as mois,
                    COUNT(r.numrecep) as nombre_factures,
                    SUM(r.montant) as montant_total
                FROM recepsin r
                INNER JOIN client c ON r.numcli = c.numcli
                WHERE c.numcli = :client_id
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                AND r.valide != 1
                AND r.archive != 1
                GROUP BY DATE_FORMAT(r.datcrea, '%Y-%m')
                ORDER BY mois";

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * État global des consommations par famille par produit
     */
    private function getConsommationsParFamilleProduit($all_model, $client_id, $date_debut, $date_fin)
    {
        $sql = "SELECT
                    f.libfiliation,
                    p.libprod,
                    COUNT(DISTINCT r.numrecep) as nombre_consommations,
                    COUNT(DISTINCT a.matricule) as nombre_beneficiaires,
                    SUM(d.montremb) as montant_total
                FROM recepsin r
                INNER JOIN client c ON r.numcli = c.numcli
                INNER JOIN police pol ON c.numcli = pol.numcli
                INNER JOIN adherent a ON pol.polrempl = a.polrempl
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN produit p ON a.codprod = p.codprod
                INNER JOIN reglement reg ON r.numregle = reg.numregle
                INNER JOIN decompt d ON r.numrecep = d.numrecep
                WHERE c.numcli = :client_id
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                AND r.valide != 1
                AND reg.regler != 1
                AND reg.remise != 1
                AND r.archive != 1
                GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
                ORDER BY f.libfiliation, p.libprod";

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * État global des consommations par famille par produit en pharmacie
     */
    private function getConsommationsPharmacie($all_model, $client_id, $date_debut, $date_fin)
    {
        $sql = "SELECT
                    f.libfiliation,
                    p.libprod,
                    COUNT(DISTINCT r.numrecep) as nombre_consommations,
                    COUNT(DISTINCT a.matricule) as nombre_beneficiaires,
                    SUM(d.montremb) as montant_total
                FROM recepsin r
                INNER JOIN client c ON r.numcli = c.numcli
                INNER JOIN police pol ON c.numcli = pol.numcli
                INNER JOIN adherent a ON pol.polrempl = a.polrempl
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN produit p ON a.codprod = p.codprod
                INNER JOIN reglement reg ON r.numregle = reg.numregle
                INNER JOIN decompt d ON r.numrecep = d.numrecep
                INNER JOIN presta pr ON r.codpresta = pr.codpresta
                WHERE c.numcli = :client_id
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                AND pr.typepresta = 'PHARMACIE'
                AND r.valide != 1
                AND reg.regler != 1
                AND reg.remise != 1
                AND r.archive != 1
                GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
                ORDER BY f.libfiliation, p.libprod";

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * État nombre de pathologies des assurés principaux
     */
    private function getPathologiesAssuresPrincipaux($all_model, $client_id)
    {
        $sql = "SELECT
                    COUNT(DISTINCT a.matricule) as nombre_assures,
                    COUNT(p.codpatho) as nombre_pathologies
                FROM adherent a
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN client c ON pol.numcli = c.numcli
                LEFT JOIN pathologie p ON a.matricule = p.matricule
                WHERE c.numcli = :client_id
                AND a.codefiliation = 'TITULAIRE'
                AND a.datret IS NULL
                AND a.carte = 0";

        return DB::select($sql, ['client_id' => $client_id]);
    }

    /**
     * État nombre de pathologies des bénéficiaires
     */
    private function getPathologiesBeneficiaires($all_model, $client_id)
    {
        $sql = "SELECT
                    f.libfiliation,
                    COUNT(DISTINCT a.matricule) as nombre_beneficiaires,
                    COUNT(p.codpatho) as nombre_pathologies
                FROM adherent a
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN client c ON pol.numcli = c.numcli
                LEFT JOIN pathologie p ON a.matricule = p.matricule
                WHERE c.numcli = :client_id
                AND a.codefiliation != 'TITULAIRE'
                AND a.datret IS NULL
                AND a.carte = 0
                GROUP BY f.codefiliation, f.libfiliation
                ORDER BY f.libfiliation";

        return DB::select($sql, ['client_id' => $client_id]);
    }

    /**
     * Modifier les dates de séjour (debsej et finsej) d'une prise en charge
     */
    public function modifier_sejour_dates(Request $req)
    {
        $all_model = new All_model();

        $numbon = $req->input('numbon') ?? '';
        $debsej = $req->input('debsej') ?? '';
        $finsej = $req->input('finsej') ?? '';

        // Validation des données requises
        if (empty($numbon) || empty($debsej) || empty($finsej)) {
            return response()->json([
                'success' => false,
                'message' => 'Tous les champs sont requis.'
            ], 400);
        }

        // Validation du format des dates
        try {
            $dateDebut = \Carbon\Carbon::createFromFormat('Y-m-d', $debsej);
            $dateFin = \Carbon\Carbon::createFromFormat('Y-m-d', $finsej);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Format de date invalide. Utilisez YYYY-MM-DD.'
            ], 400);
        }

        // Validation: la date de fin doit être >= à la date de début
        if ($dateFin < $dateDebut) {
            return response()->json([
                'success' => false,
                'message' => 'La date de fin doit être ultérieure ou égale à la date de début.'
            ], 400);
        }

        try {
            // Déterminer la table en fonction du type de numéro de bon
            $table = 'bon';
            $condition_col = 'numbon';

            // Vérifier si c'est une prise en charge (hospitalisation)
            if (strpos($numbon, 'HOS') !== false || strpos($numbon, 'SH') !== false) {
                // Pour les hospitalisations, mettre à jour la table bon
                $donnees = [
                    'debsej' => $debsej,
                    'finsej' => $finsej,
                    'datemodif' => dateheure(3),
                    'usermodif' => session()->get('userdata')['user_name'] ?? 'Système'
                ];

                $all_model->update_ligne($table, $donnees, $condition_col, $numbon);

                return response()->json([
                    'success' => true,
                    'message' => 'Les dates de séjour ont été modifiées avec succès.'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce type de dossier ne supporte pas la modification de dates de séjour.'
                ], 400);
            }
        } catch (\Exception $e) {
            \Log::error('Erreur modification dates séjour: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification: ' . $e->getMessage()
            ], 500);
        }
    }
    public function modification_prise_en_charge(Request $request)
    {
        $numero = strtoupper($request->input('numpch') ?? $request->input('numero'));
        $all_model = new All_model();
        $prise_en_charge = $all_model->get_table_where('prischar', 'numpch', $numero);
        if (empty($prise_en_charge[0])) {
            return response()->json([
                'status' => 'error',
                'message' => "Prise en charge introuvable."
            ]);
        }
        // Si POST avec champs à modifier
        if ($request->has('modifications')) {
            $modifs = $request->input('modifications');
                        if (is_string($modifs)) {
                $modifs = json_decode($modifs, true);
            }
            if (!is_array($modifs)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Format des modifications invalide.'
                ], 400);
            }
            $all_model->update_ligne('prischar', $modifs, 'numpch', $numero);
            Cache::flush();
            return response()->json([
                'status' => 'success',
                'message' => "Prise en charge modifiée avec succès."
            ]);
        }
        // Sinon, renvoyer les infos pour affichage
        return response()->json([
            'status' => 'found',
            'data' => $prise_en_charge[0]
        ]);
    }


    public function annulerFactureOptique(Request $request)
    {
        $numfacture = trim($request->input('numfacture'));
        if ($numfacture === '') {
            return response()->json(['success' => false, 'message' => 'Numéro de facture manquant.'], 400);
        }
        if (\App\Support\RequestNumber::radicalFromNumber($numfacture) !== 'OP') {
            return response()->json(['success' => false, 'message' => 'Seuls les numéros optiques sont autorisés.'], 400);
        }
        try {
            $affected = \App\Models\Codevaldemande::where('numdemande', $numfacture)
                ->update(['facture' => 0]);
            if ($affected > 0) {
                return response()->json(['success' => true, 'message' => 'Facture optique annulée avec succès.']);
            } else {
                return response()->json(['success' => false, 'message' => 'Aucune facture optique trouvée avec ce numéro.'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur lors de l\'annulation : ' . $e->getMessage()], 500);
        }
    }
    /**
     * Recherche les informations d'un bon par son numéro
     * Retourne un JSON avec les détails du bon
     */
    public function information_bon($numero)
    {
        try {
            $numero = trim($numero);

            if (empty($numero)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez fournir un numéro de bon.'
                ], 400);
            }

            // 1. Recherche dans medicservis (bons de pharmacie)
            $bon_pharmacie = DB::table('medicservis')
                ->leftJoin('adherent', 'medicservis.matricule', '=', 'adherent.matricule')
                ->leftJoin('presta', 'medicservis.codpresta', '=', 'presta.codpresta')
                ->select(
                    'medicservis.numbon as numero',
                    DB::raw("CONCAT(adherent.nomassure, ' ', adherent.prenoms) as beneficiaire"),
                    'medicservis.matricule',
                    'medicservis.Dateservi as date_service',
                    'presta.nompresta as prestataire',
                    DB::raw("'Pharmacie' as type_service"),
                    'medicservis.mtbon as montant',
                    'medicservis.partsogemad as part_sogemad',
                    DB::raw("(medicservis.mtbon - medicservis.partsogemad) as part_assure"),
                    DB::raw("'Servi' as statut")
                )
                ->where('medicservis.numbon', $numero)
                ->first();

            if ($bon_pharmacie) {
                $bon_pharmacie->source_table = 'Pharmacie';
                return response()->json([
                    'success' => true,
                    'bon' => $bon_pharmacie
                ]);
            }

            // 2. Recherche dans prischar (prises en charge diverses)
            $prise_en_charge = DB::table('prischar')
                ->leftJoin('adherent', 'prischar.matricule', '=', 'adherent.matricule')
                ->leftJoin('presta', 'prischar.codpresta', '=', 'presta.codpresta')
                ->leftJoin('garantie', 'prischar.codgaran', '=', 'garantie.codgaran')
                ->select(
                    'prischar.numpch as numero',
                    DB::raw("CONCAT(adherent.nomassure, ' ', adherent.prenoms) as beneficiaire"),
                    'prischar.matricule',
                    'prischar.datepch as date_service',
                    'presta.nompresta as prestataire',
                    'garantie.libgaran as type_service',
                    'prischar.montsoin as montant',
                    'prischar.montremb as part_sogemad',
                    'prischar.tickmod as part_assure',
                    DB::raw("CASE
                        WHEN prischar.annule = 1 THEN 'Annulé'
                        ELSE 'Validé'
                    END as statut")
                )
                ->where('prischar.numpch', $numero)
                ->first();

            if ($prise_en_charge) {
                $prise_en_charge->source_table = 'Service Médical';
                return response()->json([
                    'success' => true,
                    'bon' => $prise_en_charge
                ]);
            }

            // 3. Recherche dans bondanalyse (analyses et radios)
            $bon_analyse = DB::table('bondanalyse')
                ->leftJoin('adherent', 'bondanalyse.matricule', '=', 'adherent.matricule')
                ->leftJoin('presta', 'bondanalyse.codpresta', '=', 'presta.codpresta')
                ->select(
                    'bondanalyse.numbonanal as numero',
                    DB::raw("CONCAT(adherent.nomassure, ' ', adherent.prenoms) as beneficiaire"),
                    'bondanalyse.matricule',
                    'bondanalyse.datebon as date_service',
                    'presta.nompresta as prestataire',
                    DB::raw("'Analyse/Radio' as type_service"),
                    'bondanalyse.montant_brut as montant',
                    'bondanalyse.part_sogemad as part_sogemad',
                    'bondanalyse.ticket_moderateur as part_assure',
                    DB::raw("CASE
                        WHEN bondanalyse.annule = 1 THEN 'Annulé'
                        ELSE 'Validé'
                    END as statut")
                )
                ->where('bondanalyse.numbonanal', $numero)
                ->first();

            if ($bon_analyse) {
                $bon_analyse->source_table = 'Analyse/Radio';
                return response()->json([
                    'success' => true,
                    'bon' => $bon_analyse
                ]);
            }

            // 4. Recherche dans bon (consultations cliniques)
            $bon_consultation = DB::table('bon')
                ->leftJoin('adherent', 'bon.matricule', '=', 'adherent.matricule')
                ->leftJoin('presta', 'bon.codpresta', '=', 'presta.codpresta')
                ->leftJoin('garantie', 'bon.codgaran', '=', 'garantie.codgaran')
                ->select(
                    'bon.numbon as numero',
                    DB::raw("CONCAT(adherent.nomassure, ' ', adherent.prenoms) as beneficiaire"),
                    'bon.matricule',
                    'bon.datebon as date_service',
                    'presta.nompresta as prestataire',
                    'garantie.libgaran as type_service',
                    'bon.montant as montant',
                    'bon.partsog as part_sogemad',
                    DB::raw("'0' as part_assure"),
                    DB::raw("CASE
                        WHEN bon.annule = 1 THEN 'Annulé'
                        ELSE 'Validé'
                    END as statut")
                )
                ->where('bon.numbon', $numero)
                ->first();

            if ($bon_consultation) {
                $bon_consultation->source_table = 'Consultation';
                return response()->json([
                    'success' => true,
                    'bon' => $bon_consultation
                ]);
            }

            // Aucun bon trouvé
            return response()->json([
                'success' => false,
                'message' => 'Aucun bon trouvé avec le numéro : ' . $numero
            ], 404);

        } catch (\Exception $e) {
            Log::error('Erreur recherche information bon: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la recherche.'
            ], 500);
        }
    }
}
