<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ReseauController extends Controller
{
    // 1. Retourne la liste des codes prestataires déjà dans le réseau
    public function listePrestatairesReseau(Request $request)
    {
        $type_reseau = $request->input('type_reseau');
        $client = $request->input('client');
        $produits = $request->input('produits');
        if (!is_array($produits) || empty($produits)) {
            $produits = [];
        }

        // Choix de la table selon le type de réseau
        $table = ($type_reseau === 'dedie') ? 'reseaudedie' : 'reseaudedie1';

        $codes = [];
        if (!empty($produits)) {
            $query = DB::table($table)
                ->where('numcli', $client)
                ->whereIn('code_produit', $produits);
            $codes = $query->pluck('codpresta')->toArray();
        }

        return response()->json($codes);
    }

    // 2. Ajoute/supprime les prestataires du réseau selon l'action
    public function enregistrerReseauDedie(Request $request)
    {
        $type_reseau = $request->input('type_reseau');
        $client = $request->input('client');
        $produits = $request->input('produits');
        if (!is_array($produits) || empty($produits)) {
            $produits = [];
        }
        $prestataires = $request->input('prestataires', []);
        if (!is_array($prestataires)) {
            $prestataires = [];
        }
        $prestataires_a_supprimer = $request->input('prestataires_a_supprimer', []);
        if (!is_array($prestataires_a_supprimer)) {
            $prestataires_a_supprimer = [];
        }

        // Choix de la table selon le type de réseau
        $table = ($type_reseau === 'dedie') ? 'reseaudedie' : 'reseaudedie1';

        // Ajout des nouveaux prestataires
        if (!empty($produits) && !empty($prestataires)) {
            foreach ($prestataires as $codpresta) {
                foreach ($produits as $code_produit) {
                    $row = DB::table($table)
                        ->where('numcli', $client)
                        ->where('code_produit', $code_produit)
                        ->where('codpresta', $codpresta)
                        ->first();
                    if (!$row) {
                        DB::table($table)->insert([
                            'numcli' => $client,
                            'code_produit' => $code_produit,
                            'codpresta' => $codpresta,
                        ]);
                    }
                    // S'il existe déjà, rien à faire (pas d'update)
                }
            }
        }

        // Suppression des prestataires décochés
        if (!empty($produits)) {
            foreach ($produits as $code_produit) {
                if (!empty($prestataires_a_supprimer)) {
                    DB::table($table)
                        ->where('numcli', $client)
                        ->where('code_produit', $code_produit)
                        ->whereIn('codpresta', $prestataires_a_supprimer)
                        ->delete();
                }
            }
        }

        return response()->json(['success' => true, 'message' => 'Mise à jour effectuée.']);
    }

    // 3. Retourne le réseau de soins (prestataires) selon le matricule
    public function reseau_par_matricule(Request $request)
    {
        $matricule = $request->input('matricule');

        // Validation du matricule
        if (empty($matricule)) {
            return response()->json([
                'status' => 'erreur',
                'message' => 'Veuillez saisir un matricule.'
            ]);
        }

        // Vérifier que l'adhérent existe
        $adherent = DB::table('adherent')
            ->where('matricule', $matricule)
            ->first();

        if (!$adherent) {
            return response()->json([
                'status' => 'erreur',
                'message' => 'Aucun adhérent trouvé avec ce matricule.'
            ]);
        }

        // Récupérer le codprod et le libellé du produit associé à l'adhérent
        $produit = DB::table('adherent')
            ->join('produit', 'adherent.codprod', '=', 'produit.codprod')
            ->where('adherent.matricule', $matricule)
            ->select('produit.codprod', 'produit.libprod')
            ->first();

        if (!$produit) {
            return response()->json([
                'status' => 'erreur',
                'message' => 'Aucun produit associé trouvé pour cet adhérent.'
            ]);
        }

        // Récupérer les prestataires du réseau dédié pour ce produit
        $prestataires = DB::table('reseaudedie')
            ->join('presta', 'presta.codpresta', '=', 'reseaudedie.codpresta')
            ->leftJoin('commune', 'presta.idcommune', '=', 'commune.idcommune')
            ->leftJoin('ville', 'presta.idville', '=', 'ville.idville')
            ->where('reseaudedie.codprod', $produit->codprod)
            ->select(
                'presta.codpresta',
                'presta.nompresta',
                'presta.tel',
                'commune.nomcommune as commune',
                'ville.nomville as ville'
            )
            ->orderBy('presta.nompresta')
            ->get();

        // Récupérer aussi les prestataires du réseau dédié 1 pour ce produit
        $prestataires1 = DB::table('reseaudedie1')
            ->join('presta', 'presta.codpresta', '=', 'reseaudedie1.codpresta')
            ->leftJoin('commune', 'presta.idcommune', '=', 'commune.idcommune')
            ->leftJoin('ville', 'presta.idville', '=', 'ville.idville')
            ->where('reseaudedie1.codprod', $produit->codprod)
            ->select(
                'presta.codpresta',
                'presta.nompresta',
                'presta.tel',
                'commune.nomcommune as commune',
                'ville.nomville as ville'
            )
            ->orderBy('presta.nompresta')
            ->get();

        // Combiner les deux listes
        $tous_prestataires = $prestataires->merge($prestataires1)->unique('codpresta');

        if ($tous_prestataires->isEmpty()) {
            return response()->json([
                'status' => 'erreur',
                'message' => 'Aucun prestataire trouvé pour ce produit.'
            ]);
        }

        // Préparer les données pour le PDF
        $page_data = [
            'matricule' => $matricule,
            'adherent' => $adherent,
            'produit' => $produit,
            'prestataires' => $tous_prestataires
        ];

        // Générer le PDF
        $pdf = \PDF::loadView('ajax/liste_reseau_de_soins/prestataires_pdf', $page_data)->setPaper('a4', 'P');

        // Retourner le PDF en téléchargement ou en embedded
        $html = '<embed src="data:application/pdf;base64,' . base64_encode($pdf->output()) . '" type="application/pdf" width="100%" height="600" />';

        return response()->json([
            'status' => 'success',
            'html' => $html
        ]);
    }
}
