<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PlafondPharmacie;

class PlafondPharmacieController extends Controller
{
    /**
     * Affiche la liste des plafonds pharmacies
     */
    public function index()
    {
        $plafonds = PlafondPharmacie::all();

        // Si c'est une requête AJAX, retourner du JSON
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'plafonds' => $plafonds
            ]);
        }

        return view('plafond_pharmacie.index', compact('plafonds'));
    }

    /**
     * Liste des plafonds en JSON (pour API)
     */
    public function list()
    {
        $plafonds = PlafondPharmacie::all();

        // Récupérer tous les prestataires pour éviter les problèmes de type
        $allPrestataires = \Illuminate\Support\Facades\DB::table('presta')
            ->select('codpresta', 'nompresta', 'libelcheq')
            ->get();

        // Créer un tableau indexé par code (string et int)
        $prestatairesMap = [];
        foreach ($allPrestataires as $presta) {
            $prestatairesMap[(string)$presta->codpresta] = $presta;
            $prestatairesMap[(int)$presta->codpresta] = $presta;
        }

        // Joindre les données
        $plafonds = $plafonds->map(function($plafond) use ($prestatairesMap) {
            $codpresta = $plafond->code_pharmacie;
            $presta = $prestatairesMap[$codpresta] ?? $prestatairesMap[(string)$codpresta] ?? $prestatairesMap[(int)$codpresta] ?? null;

            if ($presta) {
                $plafond->nompresta = $presta->nompresta;
                $plafond->libelcheq = $presta->libelcheq;
            }
            return $plafond;
        });

        return response()->json([
            'success' => true,
            'plafonds' => $plafonds
        ]);
    }

    /**
     * Liste des prestataires avec profil 13 (pharmacies)
     */
    public function prestatairesPharmacie()
    {
        $prestataires = \Illuminate\Support\Facades\DB::table('user')
            ->join('presta', 'user.user_codpresta', '=', 'presta.codpresta')
            ->where('user.user_profil_id', '12')
            ->where('user.user_actif', '0')
            ->select('presta.codpresta', 'presta.nompresta', 'presta.libelcheq')
            ->distinct()
            ->orderBy('presta.nompresta')
            ->get();

        return response()->json([
            'success' => true,
            'prestataires' => $prestataires
        ]);
    }

    /**
     * Enregistre ou met à jour un plafond pharmacie
     */
    public function save(Request $request)
    {
        $request->validate([
            'code_pharmacie' => 'required|string',
            'plafond' => 'required|numeric|min:0',
        ]);

        PlafondPharmacie::updateOrCreate(
            ['code_pharmacie' => $request->code_pharmacie],
            ['plafond' => $request->plafond]
        );

        // Si c'est une requête AJAX, retourner du JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Plafond enregistré avec succès !'
            ]);
        }

        return redirect()->back()->with('success', 'Plafond enregistré avec succès !');
    }

    /**
     * Supprimer le plafond d'une pharmacie
     */
    public function delete($id)
    {
        PlafondPharmacie::findOrFail($id)->delete();

        // Si c'est une requête AJAX, retourner du JSON
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Plafond supprimé avec succès !'
            ]);
        }

        return redirect()->back()->with('success', 'Plafond supprimé !');
    }
}
