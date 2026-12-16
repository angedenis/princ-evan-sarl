<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\All_model;
use Illuminate\Support\Facades\DB;

class PrestataireController extends Controller
{
    public function search(Request $request)
    {
        $search = $request->input('search');
        $all_model = new All_model();

        // Recherche dans la table des prestataires
        $prestataire = $all_model->get_table_where_like('presta', 'nompresta', $search);

        if (!empty($prestataire)) {
            return response()->json([
                'success' => true,
                'codpresta' => $prestataire[0]->codpresta,
                'nompresta' => $prestataire[0]->nompresta
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Aucun prestataire trouvé'
        ]);
    }

    public function index(Request $request)
    {
        $ville = trim((string) $request->input('ville'));
        $commune = trim((string) $request->input('commune'));
        $type = strtolower(trim((string) $request->input('type')));
        $search = trim((string) $request->input('search'));
        $informatise = $request->input('informatise', null);

        // Les libellés ville/commune sont désormais récupérés via les tables de référence.
        $query = DB::table('presta')
            ->leftJoin('ville as v', 'presta.idville', '=', 'v.idville')
            ->leftJoin('commune as c', 'presta.idcommune', '=', 'c.idcommune')
            ->leftJoin('user as u', function ($join) {
                $join->on(DB::raw('TRIM(UPPER(u.user_codpresta))'), '=', DB::raw('TRIM(UPPER(presta.codpresta))'));
            })
            ->select(
                'presta.codpresta',
                'presta.nompresta',
                'presta.idville',
                'presta.idcommune',
                DB::raw('COALESCE(v.nomville, presta.ville) AS ville'),
                DB::raw('COALESCE(c.nomcommune, presta.commune) AS commune'),
                DB::raw("CASE
                    WHEN RIGHT(TRIM(UPPER(presta.codpresta)), 1) = 'P' THEN 'Pharmacie'
                    WHEN presta.codtypets = 1 THEN 'Clinique'
                    ELSE 'Autre'
                END AS type_prestataire"),
                'presta.codecateg',
                'presta.actif',
                'presta.codtypets',
                'presta.numniv',
                'presta.email',
                'presta.tel as contact',
                'presta.libelcheq',
                DB::raw('CASE WHEN COUNT(u.user_id) > 0 THEN 1 ELSE 0 END AS informatise')
            );

        if ($ville !== '') {
            $query->where(function ($q) use ($ville) {
                $q->where('v.nomville', $ville)
                  ->orWhere('presta.ville', $ville);

                if (is_numeric($ville)) {
                    $q->orWhere('presta.idville', (int) $ville);
                }
            });
        }

        if ($commune !== '') {
            $query->where(function ($q) use ($commune) {
                $q->where('c.nomcommune', $commune)
                  ->orWhere('presta.commune', $commune);

                if (is_numeric($commune)) {
                    $q->orWhere('presta.idcommune', (int) $commune);
                }
            });
        }

        if ($type === 'pharmacie') {
            $query->where(function ($q) {
                $q->whereRaw("RIGHT(TRIM(UPPER(presta.codpresta)), 1) = 'P'")
                  ->orWhere('presta.nompresta', 'like', '%PHARMACIE%');
            });
        }

        if ($type === 'clinique') {
            $query->whereRaw("RIGHT(TRIM(UPPER(presta.codpresta)), 1) <> 'P'")
                ->where(function ($q) {
                    $q->where('presta.codtypets', 1)
                      ->orWhere('presta.nompresta', 'like', '%CLINIQUE%')
                      ->orWhere('presta.nompresta', 'like', '%POLYCLINIQUE%');
                });
        }

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('presta.nompresta', 'like', $like)
                  ->orWhere('presta.libelcheq', 'like', $like)
                  ->orWhere('v.nomville', 'like', $like)
                  ->orWhere('c.nomcommune', 'like', $like)
                  ->orWhere('presta.ville', 'like', $like)
                  ->orWhere('presta.commune', 'like', $like)
                  ->orWhere('presta.tel', 'like', $like)
                  ->orWhere('presta.email', 'like', $like);
            });
        }

        $prestataires = $query
            ->groupBy(
                'presta.codpresta',
                'presta.nompresta',
                'presta.idville',
                'presta.idcommune',
                'presta.ville',
                'presta.commune',
                'v.nomville',
                'c.nomcommune',
                'presta.codecateg',
                'presta.actif',
                'presta.codtypets',
                'presta.numniv',
                'presta.email',
                'presta.tel',
                'presta.libelcheq'
            )
            ->when($informatise !== null && $informatise !== '', function ($q) use ($informatise) {
                $q->having(DB::raw('CASE WHEN COUNT(u.user_id) > 0 THEN 1 ELSE 0 END'), '=', (int) $informatise);
            })
            ->orderBy('presta.nompresta')
            ->get();

        $villes = DB::table('ville')
            ->select('nomville')
            ->whereNotNull('nomville')
            ->where('nomville', '!=', '')
            ->distinct()
            ->orderBy('nomville')
            ->pluck('nomville');

        $communes = DB::table('commune')
            ->select('nomcommune')
            ->whereNotNull('nomcommune')
            ->where('nomcommune', '!=', '')
            ->distinct()
            ->orderBy('nomcommune')
            ->pluck('nomcommune');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'prestataires' => $prestataires,
                'communes' => $communes,
            ]);
        }

        return view('prestataires.liste', [
            'prestataires' => $prestataires,
            'villes' => $villes,
            'communes' => $communes,
            'selectedVille' => $ville,
            'selectedCommune' => $commune,
            'selectedType' => $type,
            'search' => $search,
        ]);
    }

    public function store(Request $request)
    {
        $all_model = new All_model();
        $data = $request->validate([
            'nompresta' => 'required|string|max:255',
            'libelcheq' => 'nullable|string|max:255',
            'adresse' => 'nullable|string|max:500',
            'idville' => 'nullable|integer',
            'idcommune' => 'nullable|integer',
            'ville' => 'nullable|string|max:255',
            'commune' => 'nullable|string|max:255',
            'tel' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
        ]);

        try {
            $idville = $data['idville'] ?? null;
            $idcommune = $data['idcommune'] ?? null;

            $nomVille = !empty($idville)
                ? DB::table('ville')->where('idville', $idville)->value('nomville')
                : ($data['ville'] ?? null);

            $nomCommune = !empty($idcommune)
                ? DB::table('commune')->where('idcommune', $idcommune)->value('nomcommune')
                : ($data['commune'] ?? null);

            // Génération de codpresta minimaliste si méthode standard non souhaitée ici
            $max = DB::table('presta')->max('codpresta');
            $new = 'S' . ((int) preg_replace('/\D+/', '', (string) $max) + 1) . 'X';

            $donnees = array_merge($data, [
                'codpresta' => $new,
                'idville' => $idville,
                'idcommune' => $idcommune,
                'ville' => $nomVille,
                'commune' => $nomCommune,
                'actif' => 1,
                'sans_bon' => 1,
                'date_sans_bon' => date('Y-m-d'),
            ]);
            $all_model->insert_ligne('presta', $donnees);

            return response()->json(['success' => true, 'message' => 'Prestataire créé', 'codpresta' => $new]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
