<?php

namespace App\Http\Controllers;

use App\Models\Medicament;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\All_model;
use App\Models\admin_model;
use App\Models\User;
use App\Http\Controllers\Createurs;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cookie;
use Notification;
use GuzzleHttp\Client;
use PDF;
use Illuminate\Support\Facades\Session;

class pharmacie extends Controller
{
    private function getAccessToken()
    {
        $response = Http::withBasicAuth(env('ORANGE_CLIENT_ID'), env('ORANGE_CLIENT_SECRET'))
            ->asForm()
            ->post('https://api.orange.com/oauth/v3/token', [
                'grant_type' => 'client_credentials'
            ]);

        if ($response->successful()) {
            return $response->json()['access_token'];
        }

        return null;
    }


 public function rechercheMedicament(Request $request)
{
    $query = $request->input('q');
    $limit = $request->input('limit', 20);

        $medicaments = Medicament::where('pr_nom', 'like', "%$query%")
            ->limit($limit)
            ->get(['pr_code as id', 'pr_nom as text']);

    return response()->json(['items' => $medicaments]);
}
    public function historique_bons_pharmacie(Request $request)
    {
        // Vérifier que l'utilisateur est un pharmacien (profil_id = 12)
        $userProfil = session()->get('userdata')['user_profil'] ?? null;
        if ($userProfil != 12) {
            \Log::warning('Historique pharmacie - Accès refusé: profil non autorisé', [
                'user_profil' => $userProfil,
                'expected' => 12
            ]);
            return redirect()->back()->with('error', 'Accès non autorisé - Cette page est réservée aux pharmaciens');
        }

        $codpresta = session()->get('userdata')['user_codpresta'] ?? null;

        \Log::info('Historique pharmacie - Session userdata', ['userdata' => session()->get('userdata')]);
        \Log::info('Historique pharmacie - Codpresta récupéré', ['codpresta' => $codpresta]);

        if (empty($codpresta)) {
            \Log::warning('Historique pharmacie - Accès refusé: codpresta manquant');
            return redirect()->back()->with('error', 'Accès non autorisé - Code prestataire manquant');
        }

        $nomPresta = '';
        $presta = \DB::table('presta')
            ->select('nompresta')
            ->where('codpresta', $codpresta)
            ->first();

        if (!empty($presta) && !empty($presta->nompresta)) {
            $nomPresta = $presta->nompresta;
        }

        \Log::info('Historique pharmacie - Nom presta trouvé', ['nomPresta' => $nomPresta]);

        try {
            $bons_enregistres = \DB::table('medicservis')
                ->leftJoin('presta', 'medicservis.codpresta', '=', 'presta.codpresta')
                ->select(
                    'medicservis.numbon as numero',
                    'medicservis.Dateservi as date_servi',
                    'medicservis.heurservi',
                    'medicservis.mtbon',
                    'medicservis.partsogemad',
                    'medicservis.matricule',
                    'medicservis.login',
                    'medicservis.complementaire',
                    'medicservis.annule',
                    'presta.nompresta'
                )
                ->where('medicservis.codpresta', $codpresta)
                ->orderByDesc('medicservis.Dateservi')
                ->limit(200)
                ->get();

            $bons_supprimes = \DB::table('medicservis_supprime')
                ->leftJoin('presta', 'medicservis_supprime.codpresta', '=', 'presta.codpresta')
                ->select(
                    'medicservis_supprime.numbon as numero',
                    'medicservis_supprime.Dateservi as date_servi',
                    'medicservis_supprime.heurservi',
                    'medicservis_supprime.mtbon',
                    'medicservis_supprime.partsogemad',
                    'medicservis_supprime.matricule',
                    'medicservis_supprime.login',
                    'medicservis_supprime.userannule',
                    'medicservis_supprime.Dateannule as date_annule',
                    'medicservis_supprime.complementaire',
                    'presta.nompresta'
                )
                ->where('medicservis_supprime.codpresta', $codpresta)
                ->orderByDesc('medicservis_supprime.Dateannule')
                ->limit(200)
                ->get();

            \Log::info('Historique pharmacie - Données récupérées', [
                'bons_enregistres_count' => $bons_enregistres->count(),
                'bons_supprimes_count' => $bons_supprimes->count()
            ]);

        } catch (\Exception $e) {
            \Log::error('Erreur lors de la récupération de l\'historique pharmacie', [
                'codpresta' => $codpresta,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $bons_enregistres = collect();
            $bons_supprimes = collect();
        }

        return view('ajax.pharmacie.historique.historique_pharmacie', [
            'bons_enregistres' => $bons_enregistres,
            'bons_supprimes' => $bons_supprimes,
            'nomPresta' => $nomPresta
        ]);
    }

        public function verifier_seuil_pharmacie(Request $request)
    {
        $all_model = new All_model();

        $matricule = $request->input('matricule');

        // Vérifier si l'assuré est dans le seuil pharmacie
        $nombre_ligne = $all_model->nombre_ligne_non_validee_assure_plafond_atteint($matricule);

        if(count($nombre_ligne) > 0) {
            return response()->json([
                'status' => 'error',
                'message' => "On ne peut pas servir ce bon pour cet assuré. Veuillez contacter SOGEMAD aux numéros suivants : 27 20 22 09 71 / 01 72 59 53 18."
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Assuré autorisé'
        ]);
    }

    public function verification_medicament(Request $request)
    {
        $all_model = new All_model();

    $pr_code = $request->input('pr_code');
    $matricule = $request->input('matricule');
    $numero_bon = $request->input('numero_bon');
    $codePresta = $request->input('codePresta');
    $type_bon = $request->input('type_bon');
    $affection_bm = $request->input('affection_bm', []);
    $affection_bi = $request->input('affection_bi', []);
    $taux_couverture = $request->input('taux_couverture');
    $bon_complementaire = $request->input('bon_complementaire');
    $verification_en_pharmacie = $request->input('verification_en_pharmacie', 'oui');
    $matricule_confort = $request->input('matriculeConfort');
    $carte_confort = $request->input('carte_confort');
    $infos_medicament = $all_model->get_fullrow('pharmaprod','pr_code',$pr_code);
    $nom_medicament = $infos_medicament->pr_nom ;

    // Vérification des données requises
    if (empty($pr_code)) {
        return response()->json(['status' => 'error', 'message' => 'Code produit requis']);
    }

    // 1. Vérification du nombre de délivrances mensuelles
    $nbre_total = $all_model->getNbreDePriseDeProduitMensuel($matricule, $pr_code);
    if (!empty($nbre_total) && isset($nbre_total[0]->total) && $nbre_total[0]->total > 3) {
        $infos_medicament = $all_model->get_fullrow('pharmaprod','pr_code',$pr_code);
        $nom_medicament = $infos_medicament ? $infos_medicament->pr_nom : '';
        $message = "$nom_medicament a déjà été servi pour ce matricule plus de trois (3) fois dans ce mois. Il est donc impossible de le saisir pour le présent bon.";
        return response()->json(['status' => 'error', 'message' => $message]);
    }

    // 2. Vérification d'interdiction du médicament
    $infos_interdiction = $all_model->verifInterdictionMedicament($pr_code, $matricule);
    if (!empty($infos_interdiction)) {
        $infos_medicament = $all_model->get_fullrow('pharmaprod','pr_code',$pr_code);
        $nom_medicament = $infos_medicament ? $infos_medicament->pr_nom : '';
        $motif = $infos_interdiction[0]->motif_interdiction ?? '';
        $message = "$nom_medicament ne pourra pas être servi à cet assuré pour le motif suivant : $motif";
        return response()->json(['status' => 'error', 'message' => $message]);
    }

    // if(!empty($infos_medicament)){
    //     $info_rembourse = $infos_medicament->rembourse_en_comp ;
    //     $code_non_conforme = $infos_medicament->code_non_conforme ;
    //     $tableau_code = explode("|", $code_non_conforme) ;

    //     $matricules_autorises_1 = array('1255002160901','1061001945201');

    //     if(($pr_code == '2020/002964') && in_array($matricule, $matricules_autorises_1)){
    //         $info_rembourse = 0 ;
    //     }

    //     $matricules_autorises_2 = array('1235001949901','1215002413601');

    //     if(($pr_code == '2022/003546') && in_array($matricule, $matricules_autorises_2)){
    //         $info_rembourse = 0 ;
    //     }

    //     if($verification_en_pharmacie == 'oui'){
    //         if((!empty($affection_bm)) || (empty($affection_bi))){

    //             $yes_in = 0 ;
    //             $cpt = 0 ;
    //             foreach ($affection_bm as $key => $affection) {
    //                 if(in_array($affection,$tableau_code)){
    //                     $yes_in ++ ;
    //                 }else{
    //                     $yes_in -- ;
    //                 }
    //                 $cpt ++ ;
    //             }

    //             if($yes_in == $cpt){
    //                 if($cpt > 1){
    //                     $nbre_codes = 'Il n\'existe aucune correspondance entre les codes affections renseignés et le médicament choisi. Veuillez informer le medecin qui a fait la prescription.' ;
    //                 }else{
    //                     $nbre_codes = 'Il n\'existe aucune correspondance entre le code affection renseigné et le médicament choisi. Veuillez informer le medecin qui a fait la prescription.' ;
    //                 }

    //                 $status = 'error';
    //                 $message = "".$nom_medicament." ne pourra pas être servi en pharmacie pour ce bon. ".$nbre_codes."";
    //                 echo "<input type='hidden' id='status' value='".$status."'>
    //                         <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
    //                         <textarea id='message_retourne'>".$message."</textarea>" ;

    //                     exit();
    //             }
    //         }

    //         $infos_affection_soin = $all_model->get_table_where('soin','numbon',$numero_bon);
    //         $infos_affection_soin_pharma = $all_model->get_table_where('soin_pharma','numbon',$numero_bon);

    //         $infos_affection = [] ;

    //         if(!empty($infos_affection_soin[0])){
    //             $infos_affection = $infos_affection_soin ;
    //         }elseif (!empty($infos_affection_soin_pharma[0])) {
    //             $infos_affection = $infos_affection_soin_pharma ;
    //         }

    //         if((!empty($affection_bi)) && (!empty($infos_affection))){
    //             $yes_in = 0 ;
    //             $cpt = 0 ;
    //             foreach ($infos_affection as $key => $affection) {
    //                 if(in_array($affection->codeaff,$tableau_code)){
    //                     $yes_in ++ ;
    //                 }else{
    //                     $yes_in -- ;
    //                 }
    //                 $cpt ++ ;
    //             }

    //             if($yes_in == $cpt){
    //                 if($cpt > 1){
    //                     $nbre_codes = 'Il n\'existe aucune correspondance entre les codes affections du bon et le médicament choisi.' ;
    //                 }else{
    //                     $nbre_codes = 'Il n\'existe aucune correspondance entre le code affection du bon et le médicament choisi.' ;
    //                 }
    //                 $status = 'error';
    //                 $message = "".$nom_medicament." ne peut pas être servi pour ce bon. ".$nbre_codes."";
    //                 echo "<input type='hidden' id='status' value=".$status.">
    //                     <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
    //                     <textarea id='message_retourne'>".$message."</textarea>" ;
    //                 exit();
    //             }
    //         }
    //     }
    // }
    // // 3. Vérification si déjà servi sur la souche A ou B
    // // Vérification que numero_bon n'est pas null avant de le formater
    // if (empty($numero_bon)) {
    //     return response()->json(['status' => 'error', 'message' => 'Numéro de bon requis pour la vérification']);
    // }
    // $numero_bon_formate = formaterUnNumeroDeBon($numero_bon);
    // $infos_medicament_servis_A = $all_model->verifMedicamentDejaServis($matricule, $pr_code, $numero_bon_formate.'A', $codePresta);
    // if (!empty($infos_medicament_servis_A[0])) {
    //     $infos_medicament = $all_model->get_fullrow('pharmaprod','pr_code',$pr_code);
    //     $nom_medicament = $infos_medicament ? $infos_medicament->pr_nom : '';
    //     $message = "$nom_medicament a déjà été servi pour ce matricule ($matricule) sur la souche A de ce même numéro de bon ($numero_bon_formate). Il est donc impossible de le saisir pour la souche B.";
    //     return response()->json(['status' => 'error', 'message' => $message]);
    // }
    // $infos_medicament_servis_B = $all_model->verifMedicamentDejaServis($matricule, $pr_code, $numero_bon_formate.'B', $codePresta);
    // if (!empty($infos_medicament_servis_B[0])) {
    //     $infos_medicament = $all_model->get_fullrow('pharmaprod','pr_code',$pr_code);
    //     $nom_medicament = $infos_medicament ? $infos_medicament->pr_nom : '';
    //     $message = "$nom_medicament a déjà été servi pour ce matricule ($matricule) sur la souche B de ce même numéro de bon ($numero_bon_formate). Il est donc impossible de le saisir pour la souche A.";
    //     return response()->json(['status' => 'error', 'message' => $message]);
    // }

    // 4. Vérification pathologie chronique/code affection lors du choix du médicament
    // $adherent = $all_model->get_table_where('adherent', 'matricule', $matricule);
    // $adherent = !empty($adherent[0]) ? $adherent[0] : null;
    // $patho_chronique =  1;

    // if ((($type_bon == 2) || ($type_bon == 5)) && !empty($affection_bm)) {
    //     if ($patho_chronique == 1) {
    //         $message = "L'assuré n'a pas déclaré de pathologie chronique. Il est donc impossible de délivrer ce médicament.";
    //         return response()->json(['status' => 'error', 'message' => $message]);
    //     }

    //     foreach ((array)$affection_bm as $code_aff) {
    //         $patho = $all_model->verifie_si_code_pathologie_declare($matricule, $code_aff);
    //         if (empty($patho)) {
    //             $message = "L'assuré n'a pas déclaré la pathologie liée au code affection $code_aff.";
    //             return response()->json(['status' => 'error', 'message' => $message]);
    //         }
    //     }
    // }

    // 5. Vérification patho_chronique/code affection obligatoire, y compris pour les assurés confort
    // $matricule_a_verifier = $matricule;
    // if (!empty($matricule_confort)) {
    //     $matricule_a_verifier = strtoupper($matricule_confort);
    // }
    // $adherent = $all_model->get_table_where('adherent', 'matricule', $matricule_a_verifier);
    // $adherent = !empty($adherent[0]) ? $adherent[0] : null;
    // $patho_chronique = $adherent && isset($adherent->patho_chronique) ? $adherent->patho_chronique : 0;

    // if ((($type_bon == 2) || ($type_bon == 5) || !empty($matricule_confort)) && !empty($affection_bm)) {
    //     if ($patho_chronique == 0) {
    //         $message = "L'assuré n'a pas déclaré de pathologie chronique. Il est donc impossible de délivrer ce médicament.";
    //         return response()->json(['status' => 'error', 'message' => $message]);
    //     }
    //     foreach ((array)$affection_bm as $code_aff) {
    //         $patho = $all_model->verifie_si_code_pathologie_declare($matricule_a_verifier, $code_aff);
    //         if (empty($patho)) {
    //             $message = "L'assuré n'a pas déclaré la pathologie liée au code affection $code_aff.";
    //             return response()->json(['status' => 'error', 'message' => $message]);
    //         }
    //     }
    // }

    // 6. Vérification stricte de la déclaration de pathologie pour tous les types de bons
    $resVerif = $all_model->getPathoSoigne($pr_code);
    if (!empty($resVerif)) {
        $concatenation = '';
        foreach($resVerif as $key => $value) {
            $codpatho = $value->codpat;
            $concatenation .= "','".$codpatho;
        }
        $codpatho = ltrim($concatenation, "','");
        if(isset($codpatho) && $codpatho != '' && !empty($codpatho)){
            $idpathodeclare = $all_model->getPathoDeclare($codpatho, $matricule);
            $resMedic = $all_model->getUniquePharmaProd($pr_code);
            $nomMedic = $resMedic[0]->pr_nom ?? '';
            if(empty($idpathodeclare)){
                $message = "$nomMedic ne pourra pas être servi pour cet assuré. La pathologie est non déclarée à l'assurance. L'assuré doit donc se rendre à SOGEMAD ou joindre l'assurance pour changer ou activer sa carte.<br> Contact : 01 52 10 81 12.";
                return response()->json(['status' => 'error', 'message' => $message]);
            }
        }
    }

    // 7. Vérification du remboursement SOGEMAD (sauf pour MUGEFCI et CMU)
    if ($type_bon != 1 && $type_bon != 3) {
        $infos_medicament = $all_model->get_fullrow('pharmaprod','pr_code',$pr_code);
        $nom_medicament = $infos_medicament ? $infos_medicament->pr_nom : '';
        $info_rembourse = $infos_medicament ? $infos_medicament->rembourse_en_comp : 0;

               // Autorisation via table d'exceptions quand rembourse_en_comp = 1
        $autorisation_speciale = false;
        if ($info_rembourse == 1) {
            $autorisation_speciale = !empty($all_model->isMedicamentAutorisePourMatricule($pr_code, $matricule));
        }

        if(($taux_couverture != 30) && ($info_rembourse == 1) && ($nom_medicament != '') && !$autorisation_speciale){
            $message = "Le produit $nom_medicament que vous avez saisi n'est pas remboursé par SOGEMAD.";
            return response()->json(['status' => 'error', 'message' => $message]);
        }
    }

    // Si tout est OK
    return response()->json(['status' => 'success']);
}
    public function verifier_bon(Request $req)
    {
        try {
            // Vérification de la session
            if (!session()->has('userdata')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Session utilisateur non trouvée. Veuillez vous reconnecter.'
                ], 401);
            }

            $all_model = new All_model();
            $admin_model = new admin_model();

            $rattrapageDeBon = 'non';

            $numbon = strtoupper($req->input('numbon'));
            $rattrapageDeBon = $req->input('rattrapageDeBon');

            $page_data['codePresta'] = session()->get('userdata')['user_codpresta'] ;

            // Vérification que numbon n'est pas null avant de le formater
            if (empty($numbon)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Le numéro de bon est requis.'
                ], 400);
            }

            //FORMATER NUMBON
            $numbon = $this->_formater_numero_bon($numbon);

            $existence_bon_A = $all_model->get_table_where('medicservis', 'numbon', $numbon.'A');

            if(!empty($existence_bon_A[0])){

                if($existence_bon_A[0]->codpresta == session()->get('userdata')['user_codpresta']){
                    echo '<input type="hidden" id="status" value="erreur">
                          <input type="hidden" id="blocage" value="oui">
                          <input type="hidden" id="message" value="La souche A du présent bon a déjà été enregistrée par votre pharmacie. Il est donc impossible de vouloir l\'enregistrer de nouveau.">
                        ';
                    exit();
                }

                $infos_presta_precedent_A = $all_model->get_table_where('presta', 'codpresta', $existence_bon_A[0]->codpresta);

                    if(!empty($infos_presta_precedent_A[0])){
                        $nom_pharmacie_A =$infos_presta_precedent_A[0]->nompresta ;
                    }else{
                        $nom_pharmacie_A = "" ;
                    }

                $existence_bon_B = $all_model->get_table_where('medicservis', 'numbon', $numbon.'B');

                if(!empty($existence_bon_B[0])){

                    $infos_presta_precedent_B = $all_model->get_table_where('presta', 'codpresta', $existence_bon_B[0]->codpresta);

                    if(!empty($infos_presta_precedent_B[0])){
                        $nom_pharmacie_B =$infos_presta_precedent_B[0]->nompresta ;
                    }else{
                        $nom_pharmacie_B = "" ;
                    }

                    echo '<input type="hidden" id="status" value="erreur">
                          <input type="hidden" id="blocage" value="oui">
                          <input type="hidden" id="message" value="Le bon que vous voulez servir a déjà été enregistré par deux pharmacies : D\'abord par la pharmacie <strong>'.$nom_pharmacie_A.'</strong> et ensuite par la pharmacie <strong>'.$nom_pharmacie_B.'</strong>.">
                        ';
                    exit();
                }else{

                    $nombre_medicaments_servis = $all_model->getNbreDeMedicamentSaved($numbon.'A', 'detailmedics');

                    $nombre_medicaments_prescrits = $all_model->getNbreDeMedicamentSaved($numbon, 'prescriptions');

                    if(($nombre_medicaments_prescrits[0]->total_lignes > 0) && ($nombre_medicaments_prescrits[0]->total_lignes == $nombre_medicaments_servis[0]->total_lignes)){
                        echo '<input type="hidden" id="status" value="erreur">
                          <input type="hidden" id="blocage" value="oui">
                          <input type="hidden" id="message" value="Impossible de procéder à l\'enrégistrement du bon B. Tous les médicaments ont déjà été servis par la pharmacie '.$nom_pharmacie_A.'.">
                        ';
                        exit();
                    }elseif($nombre_medicaments_servis[0]->total_lignes == 3){
                        echo '<input type="hidden" id="status" value="erreur">
                          <input type="hidden" id="blocage" value="oui">
                          <input type="hidden" id="message" value="Impossible de procéder à l\'enrégistrement du bon B. Tous les médicaments ont déjà été servis par la pharmacie '.$nom_pharmacie_A.'.">
                        ';
                        exit();
                    }
                }
            }else{
                $existence_bon_B = $all_model->get_table_where('medicservis', 'numbon', $numbon.'B');

                if(!empty($existence_bon_B[0])){

                    if($existence_bon_B[0]->codpresta == session()->get('userdata')['user_codpresta']){
                        echo '<input type="hidden" id="status" value="erreur">
                              <input type="hidden" id="blocage" value="oui">
                              <input type="hidden" id="message" value="La souche B du présent bon a déjà été enrégistrée par votre pharmacie. Il est donc impossible de vouloir l\'enrégistrer de nouveau.">
                            ';
                        exit();
                    }

                    $infos_presta_precedent_B = $all_model->get_table_where('presta', 'codpresta', $existence_bon_B[0]->codpresta);

                    if(!empty($infos_presta_precedent_B[0])){
                        $nom_pharmacie_B =$infos_presta_precedent_B[0]->nompresta ;
                    }else{
                        $nom_pharmacie_B = "" ;
                    }

                    $existence_bon_A = $all_model->get_table_where('medicservis', 'numbon', $numbon.'A');

                    if(!empty($existence_bon_A[0])){

                        $infos_presta_precedent_A = $all_model->get_table_where('presta', 'codpresta', $existence_bon_A[0]->codpresta);

                        if(!empty($infos_presta_precedent_A[0])){
                            $nom_pharmacie_A =$infos_presta_precedent_A[0]->nompresta ;
                        }else{
                            $nom_pharmacie_A = "" ;
                        }

                        echo '<input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="blocage" value="oui">
                            <input type="hidden" id="message" value="Le bon que vous voulez servir a déjà été enregistré par deux pharmacies : D\'abord par la pharmacie <strong>'.$nom_pharmacie_B.'</strong> et ensuite par la pharmacie <strong>'.$nom_pharmacie_A.'</strong>.">
                            ';
                        exit();
                    }else{

                        $nombre_medicaments_servis = $all_model->getNbreDeMedicamentSaved($numbon.'B', 'detailmedics');

                        $nombre_medicaments_prescrits = $all_model->getNbreDeMedicamentSaved($numbon, 'prescriptions');

                        if(($nombre_medicaments_prescrits[0]->total_lignes > 0) && ($nombre_medicaments_prescrits[0]->total_lignes == $nombre_medicaments_servis[0]->total_lignes)){
                            echo '<input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="blocage" value="oui">
                            <input type="hidden" id="message" value="Impossible de procéder à l\'enrégistrement du bon A. Tous les médicaments ont déjà été servis par la pharmacie '.$nom_pharmacie_B.'.">
                            ';
                            exit();
                        }elseif($nombre_medicaments_servis[0]->total_lignes == 3){
                            echo '<input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="blocage" value="oui">
                            <input type="hidden" id="message" value="Impossible de procéder à l\'enrégistrement du bon B. Tous les médicaments ont déjà été servis par la pharmacie '.$nom_pharmacie_B.'.">
                            ';
                            exit();
                        }
                    }
                }
            }

            /**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE MEDICSERVIS **/
            $retour_in_table_medicservis = $this->_in_table_medicservis($numbon);

            /**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE MEDICSERVIS **/
            if($rattrapageDeBon == 'oui'){

                $date_caisse = $req->input('date_caisse');

                if(strtotime($date_caisse) >= strtotime(date('Y-m-d'))){
                    echo '<input type="hidden" id="status" value="erreur">
                          <input type="hidden" id="blocage" value="oui">
                          <input type="hidden" id="message" value="La date du ticket de caisse ne doit pas être supérieure ou égale à la date du jour.">
                        ';
                    exit();
                }

                $infos_bon = $all_model->get_table_where('bon', 'numbon', @$numbon);

                if(!empty($infos_bon[0])){

                    if($infos_bon[0]->annule == 1){
                        echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="blocage" value="oui">
                        <input type="hidden" id="message" value="Le bon que vous voulez rattrapper a été annulé soit par le centre qui l\'a enrégistré et imprimé. Il est donc impossible de le servir.">
                      ';
                        exit();
                    }

                    $dateEditionBon = date_time_to_date_anglais($infos_bon[0]->datebon);

                    if(strtotime($date_caisse) < strtotime($dateEditionBon)){

                        echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="blocage" value="oui">
                        <input type="hidden" id="message" value="La date du ticket de caisse ne peut pas être inférieure à la date d\'édition du bon en clinique. Il est donc impossible de servir ce bon.">
                      ';
                        exit();
                    }

                    $differenceDeJours = nombreDeJourEntreDeuxDates($dateEditionBon,$date_caisse) ;

                    if($differenceDeJours > 7){
                        echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="blocage" value="oui">
                        <input type="hidden" id="message" value="Le délai requis pour servir le bon en pharmacie après la prescription du medecin ne doit pas exceder 7 jours. Il est donc impossible de servir ce bon.">
                      ';
                        exit();
                    }
                }else{
                    $differenceDeJours = nombreDeJourEntreDeuxDates(date('Y-m-d'),$date_caisse) ;

                    if($differenceDeJours > 40){
                        echo '<input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="blocage" value="oui">
                            <input type="hidden" id="message" value="Impossible de rattraper ce bon car vous avez excedé le délai requis pour le faire.">
                        ';
                        exit();
                    }
                }

                $req->session()->put('date_caisse', $req->input('date_caisse'));
                $req->session()->put('rattrapageDeBon', $rattrapageDeBon);
            }

            $resultatbon = $admin_model->get_trace_gestionbon($numbon);

            if(isset($resultatbon[0]->numbon)) // SI LE BON EST TRACE DANS LE SYSTEME PAR LA GESTION DES BONS
            {
                $numerobon = 0;

                /**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE BON **/
                $retour_in_table_bon = $this->_in_table_bon($numbon);

                /**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE BON **/
                if($retour_in_table_bon['error'] == true){
                    if($resultatbon[0]->matricule != ''){
                        if($resultatbon[0]->cotypbon == 5){
                            echo '
                                <input type="hidden" id="status" value="erreur">
                                <input type="hidden" id="bon_manuel" value="oui">
                                <input type="hidden" id="typeBon" value="'.$resultatbon[0]->cotypbon.'">
                                <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi est un bon CONFORT qui n\'a pas été imprimé en clinique.<br>Veuillez donc renseigner le numéro de la carte CONFORT du patient.">
                            ';
                            exit();
                        }else{
                            echo '
                                <input type="hidden" id="status" value="erreur">
                                <input type="hidden" id="bon_manuel" value="oui">
                                <input type="hidden" id="typeBon" value="'.$resultatbon[0]->cotypbon.'">
                                <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi n\'a pas été imprimé en clinique.<br>Veuillez donc renseigner le matricule du bénéficiaire.">
                            ';
                            exit();
                        }
                    }elseif ($resultatbon[0]->codpresta != ''){
                        echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="bon_manuel_presta" value="oui">
                            <input type="hidden" id="typeBon" value="'.$resultatbon[0]->cotypbon.'">
                            <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi n\'a pas été imprimé en clinique.<br>Veuillez donc renseigner le matricule de l\'assuré ansi que le centre qui a fait la prescription.">
                        ';
                        exit();
                    }elseif ($resultatbon[0]->codsit != ''){
                        echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="bon_manuel_site" value="oui">
                            <input type="hidden" id="typeBon" value="'.$resultatbon[0]->cotypbon.'">
                            <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi n\'a pas été imprimé en clinique.Veuillez donc renseigner le matricule du bénéficiaire.">
                        ';
                        exit();
                    }
                }else{
                    // --- INTERDICTION DE LA PHARMACIE POUR LE SERVICE DU CLIENT ******
                    $infos_bon = $all_model->get_table_where('bon', 'numbon', @$numbon);


                    if(@$infos_bon[0]){
                        $matricule_patient = ucwords(@$infos_bon[0]->matricule);
                        $infos_patient = $all_model->get_table_where('adherent', 'matricule', @$matricule_patient);
                    }


                    // --- FIN INTERDICTION DE LA PHARMACIE POUR LE SERVICE DU CLIENT ****** /***/

                    if($retour_in_table_bon['annule'] == 1){
                        echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="blocage" value="oui">
                            <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi a été annulé par la clinque après l\'impression.<br>Veuillez demander à l\'assuré de s\'y rendre pour en savoir plus sur cette annulation.">
                        ';
                        exit();
                    }else{
                        /**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE MEDICSERVIS **/
                        $retour_in_table_medicservis = $this->_in_table_medicservis($numbon);
                        /**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE MEDICSERVIS **/

                        /** VERIFIER SI LA DIFFERENCE DE JOUR ENTRE LA DATE D'EDITION DU BON ET LA DATE DE PRESENTATION EN PHARMACIE N'EXCEDE PAS 7 JOURS*****/
                        $nbre_jour = $admin_model->get_nbre_jour($numbon);
                        if(($nbre_jour[0]->jour > 7)&&($rattrapageDeBon == 'non')){
                            echo '
                                <input type="hidden" id="status" value="erreur">
                                <input type="hidden" id="blocage" value="oui">
                                <input type="hidden" id="message" value="Le d&eacute;lai requis pour servir le bon en pharmacie a ex&eacute;d&eacute; 7 jours.
                                Nous vous prions de ne pas servir les produit si vous venez de recevoir le bon de la part du patient.
                                Sinon, veuillez passer par le menu de rattrapage de bon pour le saisir.">
                            ';
                            exit();
                        }else{
                            $page_data['membres'] = [];
                            $page_data['confort_externe'] = '';
                            $page_data['matriculeConfort'] = '';

                            $presta_array = $all_model->get_table_where('presta', 'codpresta', session()->get('userdata')['user_codpresta']);
                            $infos_assure_pharm = $admin_model->get_infos_assure_pharm($numbon);

                            $page_data['codtypets'] = 1;
                            if(@$infos_assure_pharm[0]){
                                $page_data['centre'] = $centre = $infos_assure_pharm[0]->nompresta;
                                $page_data['nomedecin'] = $nomedecin = $infos_assure_pharm[0]->nomedecin;
                                $page_data['matric'] = $matricule = ucwords($infos_assure_pharm[0]->matricule);
                                $page_data['souscr'] = $souscr = $infos_assure_pharm[0]->nomcli;
                                $page_data['nomPat'] = $nomPat = $infos_assure_pharm[0]->nomassure;
                                $page_data['produi'] = $nomPat = $infos_assure_pharm[0]->libprod;
                                $page_data['codprodui'] = $codprodui = $infos_assure_pharm[0]->codprod;
                                $page_data['numfamille'] = $numfamille = $infos_assure_pharm[0]->numfam;
                                $page_data['codcomp'] = $codcomp = $infos_assure_pharm[0]->codcomp;
                                $page_data['polrempl'] = $polrempl = $infos_assure_pharm[0]->polrempl;
                                $page_data['codtypets'] = $infos_assure_pharm[0]->codtypets;

                                if(($polrempl != '1122') && ($polrempl != '1262')){
                                    $page_data['sans_affection'] = 'non' ;
                                }else{
                                    $page_data['sans_affection'] = 'oui' ;
                                }
                            }else{
                                $page_data['sans_affection'] = 'non' ;
                            }

                            $assure_principal = $all_model->get_assure_principal($numfamille);
                            $page_data['assuP'] = $assure_principal[0]->nomassure; // NOM ET PRENOMS DE L'ASSURE PRINCIPAL

                            $page_data['code_affection'] = $admin_model->get_affection_soin(@$numbon);
                            $page_data['affection'] = $admin_model->get_infos_affection();

                            if(@$matricule_patient <> @$infos_assure_pharm[0]->matricule){
                                $codprodui = $infos_patient[0]->codprod;
                                $produit = $all_model->get_table_where('produit', 'codprod', $codprodui);
                                $page_data['produi'] = $produi = $produit[0]->libprod;
                            }

                            $taux_assure = $admin_model->get_taux_assure(@$codprodui);
                            if(@$presta_array[0]->codtypets == 1){
                                $page_data['taux_complementaire'] = $taux_assure[0]->tauxcomp; // TAUX DE PHARMACIE
                                $page_data['taux_preferentiel'] = $taux_preferentiel = $taux_assure[0]->tauxpol; // TAUX DE PHARMACIE
                            }else{
                                $page_data['taux_complementaire'] = $taux_assure[0]->tauxcomp; // TAUX DE PHARMACIE
                                $page_data['taux_preferentiel'] = $taux_preferentiel = $taux_assure[0]->tauxpub; // TAUX DE PHARMACIE
                            }

                            # PHOTO DE L'ASSURE
                            $type = 'imagesogemad';
                            $id = ucwords($matricule);
                            $page_data['image_link'] = photo_assure($matricule);
                            $page_data['bon_manuel'] = 'non';
                            $page_data['numero_bon'] = $numbon;
                            $page_data['matricule'] = $matricule;
                            $page_data['bonManuel'] = 0;
                            $infos_bon_autorise = $all_model->get_bon_autorise($numbon,$id);
                            if(@$infos_bon_autorise[0]){$page_data['bon_autorise'] = 1;}else{$page_data['bon_autorise'] = 0;}

                            $table_3 = 'pharmaprod';
                            $page_data['medicaments'] = $all_model->get_table($table_3) ;

                            $infos_prescription = $all_model->get_table_where('prescriptions', 'numbon', $numbon);

                            if(@$infos_prescription[0]){
                                $page_data['code_affection'] = $admin_model->get_affection_soin($numbon);
                                $page_data['taux'] = $taux_preferentiel;
                                $page_data['prescription_en_ligne'] = 'oui';
                                $page_data['infos_detailmedics'] = $infos_prescription = $all_model->medicaments_non_servis($numbon);
                            }else{
                                $page_data['prescription_en_ligne'] = 'non';
                            }

                            return view('ajax/pharmacie/servir_bon/prescription', $page_data);
                        }
                    }
                }
            }else{
                echo '<input type="hidden" id="status" value="erreur">
                      <input type="hidden" id="message" value="Ce bon que vous voulez utiliser est inexistant.<br>">
                      ';
                exit();
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Une erreur s\'est produite lors de la vérification du bon : ' . $e->getMessage()
            ], 500);
        }
    }

    private function _formater_numero_bon($numero_bon)
    {
        // Vérification que le paramètre n'est pas null ou vide
        if (empty($numero_bon)) {
            return '';
        }

        return formaterUnNumeroDeBon(trim((string) $numero_bon));
    }

    private function _in_table_medicservis($numbon)
    {
        $all_model = new All_model();

        $codpresta = session()->get('userdata')['user_codpresta'];


        if($numbon){
            # Recherche du bon dans la table medicservis
            //$in_medicservis = $all_model->get_table_where('medicservis', 'numbon', $numbon);
            $in_medicservis = $all_model->verifier_bon_pharmacie($numbon, ['codpresta' => $codpresta]);
            if(!empty(@$in_medicservis[0]->numbon)){
                //$codpresta = session()->get('userdata')['user_codpresta'];

                if($codpresta == $in_medicservis[0]->codpresta){
                    echo '<input type="hidden" id="status" value="erreur">
                          <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi a été déjà servi à la date du '.date_fr($in_medicservis[0]->Dateservi).' dans par votre pharmacie. ">
                        ';
                        exit();
                }else{
                    echo '<input type="hidden" id="status" value="erreur">
                          <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi a été déjà servi à la date du '.date_fr($in_medicservis[0]->Dateservi).'  par une autre pharmacie portant le nom : '.$all_model->get_field_by_id('presta', 'nompresta', 'codpresta', $in_medicservis[0]->codpresta).'.">
                        ';
                    exit();
                }
            }
        }
    }

    private function _in_table_bon($numbon)
    {
        $all_model = new All_model();
        if($numbon)
        {
            # Recherche du bon dans la table bon
            $numbon = $this->_formater_numero_bon($numbon);
            $in_bon = @$all_model->get_table_where('bon', 'numbon', @$numbon);

            if(!isset($in_bon[0]->numbon)){
                $output['error'] = true;
                $output['message'] = "Le numéro de bon que vous avez saisi n'a pas encore été imprimé en clinique. Veuillez donc renseigner le matricule du bénéficiaire ainsi que le centre de provenance du bon.";
                return $output;
            }
            else{
                if(@$in_bon[0]->annule == 1){
                    $output['error'] = false;
                    $output['annule'] = 1;
                    $output['message'] = "Le numéro de bon que vous avez saisi a été annulé par la clinque après l'impression. Veuillez demander à l'assuré de s'y rendre pour en savoir plus sur cette annulation.";
                    return $output;
                }else{
                    $output['error'] = false;
                    $output['annule'] = 0;
                    return $output;
                }
            }
        }
    }

    public function save_vente_pharmacie(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $numeroBon = strtoupper($req->input('numeroBon') ?? "");
        $matricule = ucwords($req->input('matricule')) ?? "";
        $codeCompagine = $req->input('codeCompagine') ?? "";
        $taux_couverture = $req->input('taux_couverture') ?? "";
        $choix = $req->input('choix') ?? "";
        $part_assure = $req->input('part_assure') ?? "";
        $montant_total = $req->input('montant_total') ?? "";
        $part_sogemad = $req->input('part_sogemad') ?? "";
        $part_confort = $req->input('part_confort') ?? "";
        $type_bon = $req->input('type_bon') ?? "";
        $codePresta = $req->input('codePresta') ?? "";
        $infosDuTableau = $req->input('infosDuTableau') ?? "";
        $numfamille = $req->input('numeroDeFamille') ?? "";
        $code_affection_bm = $req->input('code_affection_bm') ?? "";# Code affection(s) saisi(s) par la pharmacie.
        $code_affection_bi = $req->input('code_affection_bi') ?? "";# Code affection(s) saisi(s) par le centre de médical.
        $numbon_confort = strtoupper($req->input('numbon_confort') ?? "");
        $carte_confort = $req->input('carte_confort') ?? "";
        $bonManuel = $req->input('bonManuel') ?? "";
        $sans_affection = $req->input('sans_affection') ?? "";
        $taux_confort = $req->input('taux_confort') ?? "";
        $codeTypeBon = $req->input('codeTypeBon') ?? "";
        $dateServBon = dateheure(3);
        $timeServBon = dateheure(5);
        $rattrapageDeBon = $req->input('rattrapageDeBon') ?? "";
        $date_caisse = $req->input('date_caisse') ?? "";
        $bon_complementaire = $req->input('bon_complementaire') ?? "";

        $login = session()->get('userdata')['user_name'] ;

        if($rattrapageDeBon == 'oui'){
            $dateServBon = $date_caisse ?? session()->get('date_caisse');
        }

        //CONSOMMATION MENSUELLE EFFECTUEE PAR FAMILLE
        $conso_mensuelle_famille = $admin_model->get_conso_mensuelle_famille($numfamille);
        //CONSOMMATION ANNUELLE EFFECTUEE PAR FAMILLE
        $conso_annuelle_famille = $admin_model->get_conso_annuelle_famille($numfamille);
        // RECHERCHE DE LA CONSOMMATION ANNUELLE DE L'ASSURE
        $result_conso_annuelle = $admin_model->get_conso_annuelle($matricule);
        $consommation_indiv_annuel = $result_conso_annuelle[0]->PARTSOGEMAD;

        // CONSOMMATION MENSUELLE DE L'ASSURE EN PHARMACIE
        $result_conso_mensuelle = $admin_model->get_conso_mensuelle($matricule);
        $consommation_indiv_mensuel = $result_conso_mensuelle[0]->PARTSOGEMAD;
        $consoMensuelleAssure = $part_sogemad + $consommation_indiv_mensuel ; // CONSOMMATION MENSUELLE DE L'ASSURE + LA CONSOMMATION DU JOUR
        $consoAnnuelleAssure = $part_sogemad + $consommation_indiv_annuel ; // CONSOMMATION ANNUELLE DE L'ASSURE + LA CONSOMMATION DU JOUR
        $consoMensuelleFamille = $part_sogemad + $conso_mensuelle_famille ; // CONSOMMATION MENSUELLE DE LA FAMILLE + LA CONSOMMATION DU JOUR

        $result_plafond_pharmacie = $all_model->get_fullrow('adherent','matricule',$matricule);

        // VERIFIER SI L'ASSURE A UNE PATHOLOGIE CHRONIQUE
        //$result_pathologie = $all_model->get_fullrow('patho_declare','matricule',$matricule);

        #PLAFOND INDIVIDUEL MENSUEL DE CONSOMMATION EN PHARMACIE
        #$result_plafond_pharmacie = $admin_model->get_plafond_pharmacie($matricule);
        $plafond_indiv_mensuel = $result_plafond_pharmacie->plafpharmacie;
        $plafond_indiv_annuel = $result_plafond_pharmacie->plafannuelpharm;
        $numpoliceAssure = substr($matricule, 0, 4);
        #PLAFOND PHARMACIE PAR GARANTIE PRODUIT
        $codprod = $result_plafond_pharmacie->codprod ;
        $plafond_famille_annuel = $result_plafond_pharmacie->plafond_annuel_fam ;
        $plafond_famille_mensuel = $result_plafond_pharmacie->plafond_mensuel_fam ;
        $ajoutSeuilPlafond = 'non';
        // VERIFIONS S'IL Y A EU UNE LIGNE NON VALIDEE DANS LA TABLE DES PLAFONDS PHARMACIE ATTEINTS
        $nombre_ligne = $all_model->nombre_ligne_non_validee_assure_plafond_atteint($matricule);

        switch ($numpoliceAssure) {
            case '1262':
                        if(($part_sogemad + $conso_mensuelle_famille) > $plafond_famille_mensuel){
                            $status = 'error';
                            $message = "La consommation de cet assuré additionnée à celle de sa famille est supérieure à la consommation requise en pharmacie pour le mois en cours. Veuillez contacter SOGEMAD aux numéros suivants : 27 20 22 09 71 / 01 53 43 44 45 / 07 57 35 95 19.";
                            echo "<input type='hidden' id='status' value=".$status.">\n<textarea rows='2' id='message'>".$message."</textarea>" ;
                            exit();
                        }

                        if(($part_sogemad + $conso_annuelle_famille) > $plafond_famille_annuel){
                            $status = 'error';
                            $message = "La consommation de cet assuré additionnée à celle de sa famille est supérieure à la consommation requise en pharmacie pour l'année en cours. Veuillez contacter SOGEMAD aux numéros suivants : 27 20 22 09 71 / 01 53 43 44 45 / 07 57 35 95 19.";
                            echo "<input type='hidden' id='error' value=".$status.">
                                  <textarea rows='2' id='message_retour'>".$message."</textarea>" ;
                            exit();
                        }
                break;
            case '1122':
                      if(($part_sogemad + $conso_mensuelle_famille) > $plafond_famille_mensuel){
                            $status = 'error';
                            $message = "La consommation de cet assuré additionnée à celle de sa famille est supérieure à la consommation requise en pharmacie pour le mois en cours. Veuillez contacter SOGEMAD aux numéros suivants : 27 20 22 09 71 / 01 53 43 44 45 / 07 57 35 95 19.";
                            echo "<input type='hidden' id='status' value=".$status.">
                                  <textarea rows='2' id='message'>".$message."</textarea>" ;
                            exit();
                        }

                        if(($part_sogemad + $conso_annuelle_famille) > $plafond_famille_annuel){
                            $status = 'error';
                            $message = "La consommation de cet assuré additionnée à celle de sa famille est supérieure à la consommation requise en pharmacie pour l'année en cours. Veuillez contacter SOGEMAD aux numéros suivants : 27 20 22 09 71 / 01 53 43 44 45 / 07 57 35 95 19.";
                            echo "<input type='hidden' id='status' value=".$status.">
                                  <textarea rows='2' id='message'>".$message."</textarea>" ;
                            exit();
                        }
                break;
            default:
            // Tant que l'assuré n'est pas dans la table des plafonds atteints, aucun message d'erreur n'est affiché pour le plafond mensuel individuel
                    if((($part_sogemad + $consommation_indiv_mensuel) > $plafond_indiv_mensuel) && ($numpoliceAssure != '1244'))
                        {
                            if(count($nombre_ligne))
                            {
                                $mois_bloquage = explode("-", $nombre_ligne[0]->date)[1];
                                if($mois_bloquage == date('m'))
                                {
                                    $status = 'error';
                                    $message = "Désolé l'opération ne peut se poursuivre car une autorisation doit être donnée par SOGEMAD. Veuillez contacter SOGEMAD aux numéros suivants : 27 20 22 09 71 / 01 72 59 53 18.";
                                    echo "<input type='hidden' id='status' value=".$status.">
                                          <textarea rows='2' id='message'>".$message."</textarea>";
                                        exit();
                                }else
                                {
                                $donnees = [
                                                'traite' => 1,
                                                'date_traite' => dateheure(3),
                                                'heure_traite' => dateheure(5),
                                                'obs' => "AUTORISATION CAR LE MOIS A CHANGE"
                                            ];
                                $all_model->update_ligne('seuils_pharmacie', $donnees, 'matricule', $matricule);
                                }
                            }

                            #ENREGISTREMENT POUR AFFICHER UNE ALERTE
                             $annee = date('Y');
                            $nbre_bons0 = $all_model->nombre_total_bon($matricule, $annee);
                            $nbre_bons = $nbre_bons0[0]->nbre;
                            $table = 'seuils_pharmacie';
                            if ($consoMensuelleAssure > $plafond_indiv_mensuel) {
                                $donnees = array(
                                    'nbre_bon' => $nbre_bons,
                                    'montant_conso' => $consoMensuelleAssure,
                                    'matricule' => $matricule,
                                    'ancien_plafond_mensuel' => $plafond_indiv_mensuel,
                                    'ancien_plafond_annuel' => $plafond_indiv_annuel,
                                    'date' => $dateServBon
                                );
                                #INSERTION DANS LA TABLE TEMPORAIRE
                                $all_model->add_ligne($table, $donnees);
                                $ajoutSeuilPlafond = 'oui';
                            }
                            #MAJ DES PLAFONDS DANS ADHERENT
                        }

                        if(($part_sogemad + $consommation_indiv_annuel) > $plafond_indiv_annuel)
                        {

                            if((count($nombre_ligne) > 0) && ($numpoliceAssure != '1244'))
                            {

                                $mois_bloquage = explode("-", $nombre_ligne[0]->date)[1];
                                if($mois_bloquage == date('m'))
                                {
                                    $status = 'error';
                                    $message = "Désolé l'opération ne peut se poursuivre car une autorisation doit être donnée par SOGEMAD. Veuillez contacter SOGEMAD aux numéros suivants : 27 20 22 09 71 / 01 72 59 53 18.";
                                    echo "<input type='hidden' id='status' value=".$status.">
                                          <textarea rows='2' id='message'>".$message."</textarea>";
                                        exit();
                                }else
                                {
                                    $donnees = [
                                                    'traite' => 1,
                                                    'date_traite' => dateheure(3),
                                                    'heure_traite' => dateheure(5),
                                                    'obs' => "AUTORISATION CAR LE MOIS A CHANGE"
                                                ];
                                    $all_model->update_ligne('seuils_pharmacie', $donnees, 'matricule', $matricule);
                                }
                            }

                            //ENREGISTREMENT POUR AFFICHER UNE ALERTE
                            $annee = date('Y');
                            $nbre_bons0 = $all_model->nombre_total_bon($matricule, $annee);
                            $nbre_bons = $nbre_bons0[0]->nbre;
                            $table = 'seuils_pharmacie';
                            if ($consoAnnuelleAssure > $plafond_indiv_annuel) {
                                $donnees = array(
                                    'nbre_bon' => $nbre_bons,
                                    'montant_conso' => $consoMensuelleAssure,
                                    'matricule' => $matricule,
                                    'ancien_plafond_mensuel' => $plafond_indiv_mensuel,
                                    'ancien_plafond_annuel' => $plafond_indiv_annuel,
                                    'date' => $dateServBon
                                );
                                #INSERTION DANS LA TABLE TEMPORAIRE
                                $all_model->add_ligne($table, $donnees);
                                $ajoutSeuilPlafond = 'oui';
                            }
                            #MAJ DES PLAFONDS DANS ADHERENT
                        }

                        if(($part_sogemad + $conso_annuelle_famille) > $plafond_famille_annuel)
                        {
                            if(count($nombre_ligne) > 0)
                            {
                                $mois_bloquage = explode("-", $nombre_ligne[0]->date)[1];
                                if($mois_bloquage == date('m'))
                                {
                                    $status = 'error';
                                    $message = "Désolé l'opération ne peut se poursuivre car une autorisation doit être donnée par SOGEMAD. Veuillez contacter SOGEMAD aux numéros suivants : 27 20 22 09 71 / 01 72 59 53 18.";
                                    echo "<input type='hidden' id='status' value=".$status.">
                                          <textarea rows='2' id='message'>".$message."</textarea>";
                                        exit();
                                }else
                                {
                                    $donnees = [
                                                    'traite' => 1,
                                                    'date_traite' => dateheure(3),
                                                    'heure_traite' => dateheure(5),
                                                    'obs' => "AUTORISATION CAR LE MOIS A CHANGE"
                                                ];
                                    $all_model->update_ligne('seuils_pharmacie', $donnees, 'matricule', $matricule);
                                }
                            }

                            //ENREGISTREMENT POUR AFFICHER UNE ALERTE
                            $annee = date('Y');
                            $nbre_bons0 = $all_model->nombre_total_bon($matricule, $annee);
                            $nbre_bons = $nbre_bons0[0]->nbre;
                            $table = 'seuils_pharmacie';
                            if ($consoMensuelleFamille > $plafond_famille_mensuel || $conso_annuelle_famille > $plafond_famille_annuel) {
                                $donnees = array(
                                    'nbre_bon' => $nbre_bons,
                                    'montant_conso' => $consoMensuelleAssure,
                                    'matricule' => $matricule,
                                    'ancien_plafond_mensuel' => $plafond_indiv_mensuel,
                                    'ancien_plafond_annuel' => $plafond_indiv_annuel,
                                    'date' => $dateServBon
                                );
                                #INSERTION DANS LA TABLE TEMPORAIRE
                                $all_model->add_ligne($table, $donnees);
                                $ajoutSeuilPlafond = 'oui';
                            }
                            #MAJ DES PLAFONDS DANS ADHERENT
                        }
                break;
        }



        switch ($choix)
        {
            case "save_vente":
            // Contrôle : si l'assuré est dans seuils_pharmacie, blocage de l'enregistrement
            if(count($nombre_ligne) > 0) {
                $status = 'error';
                $message = "Désolé, l'opération ne peut se poursuivre pour l'assuré. Veuillez contacter SOGEMAD aux numéros suivants : 27 20 22 09 71 / 01 72 59 53 18.";
                echo "<input type='hidden' id='status' value=".$status.">\n<textarea rows='2' id='message'>".$message."</textarea>";
                exit();
            }

            $numeroBon = formaterUnNumeroDeBon($numeroBon);

            if($type_bon == 2){
                @$numbon_confort = formaterUnNumeroDeBon($numbon_confort);
            }

            $codpresta = session()->get('userdata')['user_codpresta'];

            $numeroDeBon = $numeroBon ;
            $numbon_de_confort = $numbon_confort ;

            // Nouvelle gestion stricte de la souche A/B pour empêcher le même prestataire de servir les deux
            $existence_bon_A = $all_model->get_table_where('medicservis', 'numbon', $numeroBon.'A');

            if(!empty($existence_bon_A[0])){
                // Vérifier si le même prestataire a déjà servi le bon A
                if($existence_bon_A[0]->codpresta == $codpresta){
                    echo '<input type="hidden" id="status" value="erreur">
                          <input type="hidden" id="blocage" value="oui">
                          <input type="hidden" id="message" value="Vous avez déjà servi la souche A de ce bon. Il est interdit pour un même prestataire de servir la souche A et B du même bon.">';
                    exit();
                }
                $existence_bon_B = $all_model->get_table_where('medicservis', 'numbon', $numeroBon.'B');
                if(!empty($existence_bon_B[0])){
                    echo '<input type="hidden" id="status" value="erreur">
                          <input type="hidden" id="blocage" value="oui">
                          <input type="hidden" id="message" value="Le bon que vous voulez servir a déjà été enregistré.">';
                    exit();
                }else{
                    $numeroBon = $numeroBon.'B';
                }
            }else{
                $existence_bon_A_Supprime = $all_model->get_table_where('medicservis_supprime', 'numbon', $numeroBon.'A');
                if(!empty($existence_bon_A_Supprime[0])){
                    if($codpresta == $existence_bon_A_Supprime[0]->codpresta){
                        $numeroBon = $numeroBon.'A';
                    }else{
                        $numeroBon = $numeroBon.'B';
                    }
                }else{
                    $numeroBon = $numeroBon.'A';
                }
            }


            if(isset($numbon_confort)){

                $existence_bon_A = $all_model->get_table_where('medicservis', 'numbon', $numbon_confort.'A');

                if(!empty($existence_bon_A[0])){
                    $existence_bon_B = $all_model->get_table_where('medicservis', 'numbon', $numbon_confort.'B');

                    if(!empty($existence_bon_B[0])){
                        echo '<input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="blocage" value="oui">
                            <input type="hidden" id="message" value="Le bon confort que vous voulez servir a déjà été enregistré.">
                            ';
                        exit();
                    }else{
                        $numbon_confort = $numbon_confort.'B';
                    }
                }else{
                    $existence_bon_A_Supprime = $all_model->get_table_where('medicservis_supprime', 'numbon', $numbon_confort.'A');

                    if(!empty($existence_bon_A_Supprime[0])){
                        if($codpresta == $existence_bon_A_Supprime[0]->codpresta){
                            $numbon_confort = $numbon_confort.'A';
                        }else{
                            $numbon_confort = $numbon_confort.'B';
                        }
                    }else{
                        $numbon_confort = $numbon_confort.'A';
                    }
                }

            }

                    $table_1 = 'medicservis';
                    $table_2 = 'detailmedics';
                    $table_3 = 'pharmaprod';

                    $numeroBon = trim($numeroBon) ;
                    $complementaire_confort = 0 ;
                    $complementaire_cmu = 0 ;

                    if($codeTypeBon == 5){
                        $complementaire_confort = 1 ;
                    }

                        switch ($type_bon) {
                            case 0 :
                                $complementaire = 0 ;
                                $associe_a_confort = 0 ;
                            break;
                            case 1 :
                                $complementaire = 1 ;
                                $associe_a_confort = 0 ;
                            break;
                            case 2 :
                                    $complementaire = 0 ;
                                    $associe_a_confort = 1 ;
                                break;
                            case 3 :
                                    $complementaire = 1 ;
                                    $associe_a_confort = 0 ;
                                    $complementaire_cmu = 1 ;
                                break;
                            default:
                                    $associe_a_confort = 0 ;
                            break;
                        }

                        // Utiliser le bon_complementaire reçu du frontend pour les bons de confort simple
                        if ($bon_complementaire == '2' && $type_bon == 2) {
                            $complementaire = 1;
                        }

                        // Si complementaire_confort est à 1, alors complementaire doit aussi être à 1
                        if($complementaire_confort == 1){
                            $complementaire = 1;
                        }

                        $data_1 = array('codpresta' => $codePresta,
                                    'matricule' => $matricule,
                                    'numbon' => $numeroBon,
                                    'mtbon' => $montant_total,
                                    'partsogemad' => $part_sogemad,
                                    'taux' => $taux_couverture,
                                    'Dateservi' => $dateServBon,
                                    'login' => $login,
                                    'annule' => 0,
                                    'heurservi' => $timeServBon,
                                    'codcomp' => $codeCompagine,
                                    'complementaire' => $complementaire,
                                    'manuel' => $bonManuel,
                                    'associe_a_confort' => $associe_a_confort,
                                    'complementaire_confort' => $complementaire_confort,
                                    'complementaire_cmu' => $complementaire_cmu
                                    );

                        $query_1 = $all_model->add_ligne_with_return_id($table_1, $data_1);

                        if($query_1 > 0){

                            $nb_taux = 1;
                            foreach($infosDuTableau as $value)
                            {
                                $infosTableau = explode("|", $value);
                                //$numeroDeBon = $infosTableau[0] ;
                                $pr_code = $infosTableau[1] ;
                                $pu = $infosTableau[2] ;
                                $qte = $infosTableau[3] ;
                                $taux_ligne = $infosTableau[4] ;

                                // --- CONTRÔLE PATHOLOGIE DÉCLARÉE ---
                                $pathos_soignees = $all_model->getPathoSoigne($pr_code);
                                if (!empty($pathos_soignees)) {
                                    $patho_trouvee = false;
                                    foreach ($pathos_soignees as $patho) {
                                        $codpat = $patho->codpat;
                                        $patho_declaree = $all_model->getPathoDeclare($codpat, $matricule);
                                        if (!empty($patho_declaree)) {
                                            $patho_trouvee = true;
                                            break;
                                        }
                                    }
                                    if (!$patho_trouvee) {
                                        echo '<input type="hidden" id="status" value="erreur">';
                                        echo '<input type="hidden" id="blocage" value="oui">';
                                        echo '<input type="hidden" id="message" value="Ce médicament est lié à une pathologie que l\'assuré n\'a pas déclarée. Délivrance refusée." />';
                                        exit();
                                    }
                                }
                                // --- FIN CONTRÔLE PATHOLOGIE DÉCLARÉE ---

                                $data_2 = array('numbon' => $numeroBon,
                                                'qteserv' => $qte,
                                                'prixuni' => $pu,
                                                'pr_code' => $pr_code,
                                                'taux' => $taux_ligne
                                                );

                                if(($pu > 0)&&(trim($pu) != '')&&($qte > 0))
                                {
                                    $query_2 = $all_model->add_ligne_with_return_id($table_2, $data_2);
                                    # MENTIONNER QUE LE PRODUIT A ETE SERVI
                                    $all_model->mention_medicament_servi(preg_replace('/[AB]$/i', '', $numeroBon), $pr_code);
                                }


                                if($type_bon == 2){
                                    $numbon_confort = trim($numbon_confort) ;
                                    $data_2 = array('numbon' => $numbon_confort,
                                                'qteserv' => $qte,
                                                'prixuni' => $pu,
                                                'pr_code' => $pr_code,
                                                );

                                    // --- CONTRÔLE PATHOLOGIE DÉCLARÉE POUR BON CONFORT ---
                                    $pathos_soignees = $all_model->getPathoSoigne($pr_code);
                                    if (!empty($pathos_soignees)) {
                                        $patho_trouvee = false;
                                        foreach ($pathos_soignees as $patho) {
                                            $codpat = $patho->codpat;
                                            $patho_declaree = $all_model->getPathoDeclare($codpat, $matricule);
                                            if (!empty($patho_declaree)) {
                                                $patho_trouvee = true;
                                                break;
                                            }
                                        }
                                        if (!$patho_trouvee) {
                                            echo '<input type="hidden" id="status" value="erreur">';
                                            echo '<input type="hidden" id="blocage" value="oui">';
                                            echo '<input type="hidden" id="message" value="Ce médicament (bon confort) est lié à une pathologie que l\'assuré n\'a pas déclarée. Délivrance refusée." />';
                                            exit();
                                        }
                                    }
                                    // --- FIN CONTRÔLE PATHOLOGIE DÉCLARÉE POUR BON CONFORT ---

                                    if(($pu > 0)&&(trim($pu) != '')&&($qte > 0))
                                    {
                                        $query_confort_1 = $all_model->add_ligne($table_2, $data_2);
                                        # MENTIONNER QUE LE PRODUIT A ETE SERVI
                                        $all_model->mention_medicament_servi(preg_replace('/[AB]$/i', '', $numbon_confort), $pr_code);
                                    }

                                }

                                if(($pu > 0)&&(trim($pu) != '')&&($qte > 0))
                                {
                                    $data_3 = array('pu' => $pu);
                                    $query_3 = $all_model->update_ligne($table_3, $data_3, 'pr_code', $pr_code);
                                }
                            }
                        }

                        if($type_bon == 2){

                            $numbon_confort = trim($numbon_confort) ;
                            $complementaire_confort = 1 ;
                            $complementaire = 1 ;
                            $associe_a_confort = 0 ;
                            $infos_adherent = $all_model->get_fullrow('adherent', 'matricule', $matricule);

                            // if(!empty($infos_adherent)){
                            if(!empty($infos_adherent) && !empty($infos_adherent->matricule_confort)){
                              $matricule_confort = $infos_adherent->matricule_confort ;
                            }else{
                            //   $matricule_confort = '' ;
                                $matricule_confort = $matricule ;

                            }

                            $data_1 = array('codpresta' => $codePresta,
                                    'matricule' => $matricule_confort,
                                    'numbon' => $numbon_confort,
                                    'mtbon' => $montant_total,
                                    'partsogemad' => $part_confort,
                                    'taux' => $taux_confort,
                                    'Dateservi' => $dateServBon,
                                    'login' => $login,
                                    'annule' => 0,
                                    'heurservi' => $timeServBon,
                                    'codcomp' => $codeCompagine,
                                    'complementaire' => $complementaire,
                                    'manuel' => $bonManuel,
                                    'associe_a_confort' => $associe_a_confort,
                                    'complementaire_confort' => $complementaire_confort,
                                    'complementaire_cmu' => $complementaire_cmu
                                    );

                            $query_confort = $all_model->add_ligne($table_1, $data_1);

                            $data_medics = array('numbon_confort' => $numbon_confort);


                            $affected_rows = $all_model->update_ligne($table_1, $data_medics, 'numbon', $numeroBon);


                            if($bonManuel == 1){
                                if($sans_affection == 'non'){
                                    # Si le bon a été rempli à la main par le centre médical ou imprimé mais celui-ci n'a pas saisi les codes affections.
                                    if(!empty($code_affection_bm)){# Code affection(s) saisi(s) par la pharmacie.

                                        # Rechercher le numero bon dans la table bon pour récupérer le code de l'acte.
                                        $infos_bon = $all_model->get_table_where('bon', 'numbon', $numeroDeBon);

                                        if(!empty($infos_bon[0])){
                                            $codeacte = $infos_bon[0]->codgaran ;
                                        }else{
                                            $codeacte = 'NR' ;
                                        }

                                        foreach ($code_affection_bm as $value)
                                        {
                                            $data_soin_pharma = array('numbon' => $numeroBon,
                                                    'codeacte' => $codeacte,
                                                    'codeaff' => $value,
                                                    'matricule' => $matricule,
                                                    'datesoin' => $dateServBon
                                                    );
                                            $query_soin_pharma = $all_model->add_ligne('soin_pharma', $data_soin_pharma);
                                        }
                                    }
                                }
                            }
                        }

                    if($bonManuel == 1){

                        if($sans_affection == 'non'){

                            # Si le bon a été rempli à la main par le centre médical ou imprimé mais celui-ci n'a pas saisi les codes affections.
                            if(!empty($code_affection_bm)){# Code affection(s) saisi(s) par la pharmacie.

                                # Rechercher le numero bon dans la table bon pour récupérer le code de l'acte.
                                $infos_bon = $all_model->get_table_where('bon', 'numbon', $numeroDeBon);

                                if(!empty($infos_bon[0])){
                                    $codeacte = $infos_bon[0]->codgaran ;
                                }else{
                                    $codeacte = 'NR' ;
                                }

                                foreach ($code_affection_bm as $value)
                                {
                                    $data_soin_pharma = array('numbon' => $numeroBon,
                                            'codeacte' => $codeacte,
                                            'codeaff' => $value,
                                            'matricule' => $matricule,
                                            'datesoin' => $dateServBon
                                            );
                                    $query_soin_pharma = $all_model->add_ligne('soin_pharma', $data_soin_pharma);
                                }
                            }
                        }
                    }else{

                        $infos_soin = $all_model->get_table_where('soin', 'numbon', $numeroDeBon);

                        if(empty($infos_soin[0])){

                            # Si le bon a été rempli à la main par le centre médical ou imprimé mais celui-ci n'a pas saisi les codes affections.
                            if(!empty($code_affection_bm)){# Code affection(s) saisi(s) par la pharmacie.

                                # Rechercher le numero bon dans la table bon pour récupérer le code de l'acte.
                                $infos_bon = $all_model->get_table_where('bon', 'numbon', $numeroDeBon);

                                if(!empty($infos_bon[0])){
                                    $codeacte = $infos_bon[0]->codgaran ;
                                }else{
                                    $codeacte = 'NR' ;
                                }

                                foreach ($code_affection_bm as $value)
                                {
                                    $data_soin_pharma = array('numbon' => $numeroDeBon,
                                            'codeacte' => $codeacte,
                                            'codeaff' => $value,
                                            'matricule' => $matricule,
                                            'datesoin' => $dateServBon
                                            );
                                    $query_soin_pharma = $all_model->add_ligne('soin_pharma', $data_soin_pharma);
                                }
                            }
                        }
                    }

                    if($query_1 > 0){
                            //MESSAGE ENVOYE A L ASSURE QUAND LE BON EST ENREGISTRE
                       /*  $infos_bon = $all_model->get_fullrow('medicservis', 'numbon', $numeroBon);

                        $date_consultation = $infos_bon->Dateservi ;

                        $heure_consultation = $infos_bon->heurservi ;

                        $montant_total = $infos_bon->mtbon ;

                        $part_assure = ($infos_bon->mtbon) - ($infos_bon->partsogemad) ;

                        $numero_membre = substr($matricule,-1) ;

                        $numfamPatient = ltrim(substr($matricule, 4, -2),'0');

                        $infos_adherent = $all_model->assure_principal_famille($numfamPatient);

                       $infos_presta = $all_model->get_fullrow('presta', 'codpresta', $codpresta);

                        if($numero_membre == 1)
                        {
                            $message = "Cher assuré, votre matricule ".$matricule." a été utilisé le ".date_fr($date_consultation)." à ".$heure_consultation." pour servir les médicaments du bon N° ".$numeroBon." au sein de : ".trim($infos_presta->nompresta).". Montant Total : ".$montant_total." - Montant Assuré : ".$part_assure.". Si vous ne reconnaissez pas cette action, veuillez cliquer sur le lien suivant : ".base_url()."api/opposition/pha/".$numeroBon."/".$matricule." ou nous joindre au 07 57 35 95 19 pour actualiser votre stock de bon.";
                        }else{
                            $message = "Cher assuré, le matricule ".$matricule.", appartenant à un membre de votre famille, a été utilisé le ".$this->fdateheuregmt->date_fr($date_consultation)." à ".$heure_consultation." pour servir les médicaments du bon N° ".$numeroBon." au sein de : ".trim($infos_presta->nompresta).". Montant Total : ".$montant_total." - Montant Assuré : ".$part_assure.". Si vous ne reconnaissez pas cette action, veuillez cliquer sur le lien suivant : ".base_url()."api/opposition/pha/".$numeroBon."/".$matricule." ou nous joindre au 07 57 35 95 19 pour actualiser votre stock de bon.";
                        }

                        //$tel = "+225".$infos_adherent['tel'];

                        $sms = $message ;


                        //$this->sms_internet->envoyer_sms($tel,$sms,'2');*/
                        // $numfamPatient = ltrim(substr($matricule, 4, -2),'0');
                        // $info_adherent_p = $all_model->recherche_adherent_principal($numfamPatient);
                        // $message = "Cher assuré, une des cartes santé a été utilisée le ".date_fr($dateServBon)." à ".$timeServBon." : ".session()->get('userdata')['nompresta'].". Si vous ne reconnaissez pas cette opération, contactez le 0757359519 / 0152108112.";
                        // $tel = "+225".$info_adherent_p[0]->tel;
                        // $token = $this->getAccessToken();
                        // if (!$token)
                        // {
                        //     return response()->json(['error' => 'Failed to get access token'], 500);
                        // }

                        // $response = Http::withToken($token)
                        //     ->post('https://api.orange.com/smsmessaging/v1/outbound/' . urlencode(env('ORANGE_SENDER_ADDRESS')) . '/requests', [
                        //         'outboundSMSMessageRequest' => [
                        //             'address' => 'tel:' . $tel,
                        //             'senderAddress' => env('ORANGE_SENDER_ADDRESS'),
                        //             'senderName' => env('ORANGE_SENDER_NAME'),
                        //             'outboundSMSTextMessage' => [
                        //                 'message' => $message
                        //             ]
                        //         ]
                        //     ]);
                        //FIN MESSAGE ENVOYE A L ASSURE QUAND LE BON EST ENREGISTRE

                        $status = 'success' ;
                        $message = "La transaction de ce bon a été enregistrée avec succès dans la base de données. Vous pouvez maintenant servir les produits à l'assuré.";

                        echo "<input type='hidden' id='status' value=".$status.">
                              <textarea rows='2' id='message'>".$message."</textarea>" ;
                            exit();
                        exit();
                    }else{
                        $status = 'error';
                        $message = "Le bon que vous essayez de servir a été déjà enregistré dans notre système.";

                        echo "<input type='hidden' id='status' value=".$status.">
                              <textarea rows='2' id='message'>".$message."</textarea>" ;
                            exit();
                    }

            break; // ARRET DU SCRIPT

            case "update_vente":

            @$numeroBon = formaterUnNumeroDeBon($numeroBon);
            if($type_bon == 2){
                @$numbon_confort = formaterUnNumeroDeBon($numbon_confort);
            }

            $table_1 = 'medicservis';
            $table_2 = 'detailmedics';
            $table_3 = 'pharmaprod';

            $complementaire_confort = 0 ;
            $complementaire_cmu = 0 ;

            if($codeTypeBon == 5){
                $complementaire_confort = 1 ;
                $associe_a_confort = 0 ;
            }

            // Si complementaire_confort est à 1, alors complementaire doit aussi être à 1
            if($complementaire_confort == 1){
                $complementaire = 1;
            }

            switch ($type_bon) {
                case 0 :
                    $complementaire = 0 ;
                    $associe_a_confort = 0 ;
                break;
                case 1 :
                    $complementaire = 1 ;
                    $associe_a_confort = 0 ;
                break;
                case 2 :
                    $complementaire = 0 ;
                    $associe_a_confort = 1 ;
                break;
                case 3 :
                    $complementaire = 1 ;
                    $associe_a_confort = 0 ;
                    $complementaire_cmu = 1 ;
                break;
                case 5 :
                    $complementaire_confort = 1 ;
                    $complementaire = 1 ;
                    $associe_a_confort = 0 ;
                break;
                default:
                    $associe_a_confort = 0 ;
                break;
            }

            // Si complementaire_confort est à 1, alors complementaire doit aussi être à 1
            if($complementaire_confort == 1){
                $complementaire = 1;
            }

            $codpresta = session()->get('userdata')['user_codpresta'];
            $bon_medicservis = $all_model->verifier_bon_pharmacie($numeroBon, ['codpresta' => $codpresta]);

            if(!empty($bon_medicservis)){
                $numeroBon = $bon_medicservis[0]->numbon ;
            }

            // Correction : Vérification de infosDuTableau
            if (empty($infosDuTableau) || !is_array($infosDuTableau)) {
                $status = 'error';
                $message = "Aucune donnée de médicament à modifier n'a été reçue.";
                echo "<input type='hidden' id='status' value='".$status."'>\n"
                    ."<input type='hidden' id='message' value='".$message."'>" ;
                exit();
            }

            $id_name_2 = 'numbon';
            $id_2 = $numeroBon;
            $query_4 = $all_model->delete_lignes($table_2, $id_name_2, $id_2) ;

            $auMoinsUneLigne = false;
            foreach($infosDuTableau as $value){
                $infosTableau = explode("|", $value);
                //$numeroBon = $infosTableau[0] ;
                $pr_code = $infosTableau[1] ;
                $prix_unitaire = $infosTableau[2] ;
                $quantite = $infosTableau[3] ;
                $taux_ligne = $infosTableau[4] ;

                $data_2 = array('numbon' => $numeroBon,
                                'qteserv' => $quantite,
                                'prixuni' => $prix_unitaire,
                                'pr_code' => $pr_code,
                                'taux' => $taux_ligne
                                );

                if(($prix_unitaire > 0)&&(trim($prix_unitaire) != '')&&($quantite > 0))
                {
                    $query_2 = $all_model->add_ligne_with_return_id($table_2, $data_2);
                    if ($query_2 > 0) $auMoinsUneLigne = true;
                    $data_3 = array('pu' => $prix_unitaire);
                    $query_3 = $all_model->update_ligne($table_3, $data_3, 'pr_code', $pr_code);
                    # MENTIONNER QUE LE PRODUIT A ETE SERVI
                    $all_model->mention_medicament_servi(preg_replace('/[AB]$/i', '', $numeroBon), $pr_code);
                }
            }

            $data_1 = array('matricule' => $matricule,
                            'mtbon' => $montant_total,
                            'partsogemad' => $part_sogemad,
                            'taux' => $taux_couverture,
                            'annule' => 0,
                            'userannule' => null,
                            'Dateannule' => null,
                            'Dateservi' => !empty($bon_medicservis[0]) ? $bon_medicservis[0]->Dateservi : $dateServBon,
                            'complementaire' => $complementaire,
                            'manuel' => $bonManuel,
                            'associe_a_confort' => $associe_a_confort,
                            'complementaire_cmu' => $complementaire_cmu
                        );

            $affected_rows = $all_model->update_ligne($table_1, $data_1, 'numbon', $numeroBon);

            if($type_bon == 2){# Si le bon à modifier est un bon associé à un bon confort.

                $complementaire_confort = 1 ;

                // Si complementaire_confort est à 1, alors complementaire doit aussi être à 1
                if($complementaire_confort == 1){
                    $complementaire = 1;
                }
                //$infos_bon_confort = $all_model->get_table_where('medicservis', 'numbon', $numbon_confort);

                $infos_bon_confort = $all_model->verifier_bon_pharmacie($numbon_confort, ['codpresta' => $codpresta]);

                if(!empty($infos_bon_confort)){
                    $numbon_confort = $infos_bon_confort[0]->numbon ;
                }

                if($taux_confort == ''){
                    $taux_confort = 100 - $taux_couverture ;
                }

                # Rechercher le numero matricule confort du patient en faisant une correspondance avec le matricule normal.
                $infos_adherent = $all_model->get_table_where('adherent', 'matricule', $matricule);

                if(!empty($infos_adherent[0])){
                    $matricule_confort = $infos_adherent[0]->matricule_confort ;
                }else{
                    $matricule_confort = '' ;
                }

                if(empty($infos_bon_confort[0])){
                    # Si le bon confort n'existe pas dans la table medicservis, créer une nouvelle ligne avec ses informations
                    $complementaire = 1 ;
                    $associe_a_confort = 0 ;

                    $data_1 = array('codpresta' => $codePresta,
                                'matricule' => $matricule_confort,
                                'numbon' => $numbon_confort,
                                'mtbon' => $montant_total,
                                'partsogemad' => $part_confort,
                                'taux' => $taux_confort,
                                'Dateservi' => $dateServBon,
                                'login' => $login,
                                'annule' => 0,
                                'heurservi' => $timeServBon,
                                'codcomp' => $codeCompagine,
                                'complementaire' => $complementaire,
                                'manuel' => $bonManuel,
                                'associe_a_confort' => $associe_a_confort,
                                'complementaire_confort' => $complementaire_confort,
                                'complementaire_cmu' => $complementaire_cmu
                                );

                $query_confort = $all_model->add_ligne($table_1, $data_1);
                }else{
                    # Si le bon confort existe dans la table medicservis, Mettre à jour ses informations
                    $data_1 = array('codpresta' => $codePresta,
                                    'matricule' => $matricule_confort,
                                    'mtbon' => $montant_total,
                                    'partsogemad' => $part_confort,
                                    'taux' => $taux_confort,
                                    'annule' => 0,
                                    'codcomp' => $codeCompagine,
                                    'userannule' => null,
                                    'Dateannule' => null,
                                    'Dateservi' => $infos_bon_confort[0]->Dateservi,
                                    'complementaire' => $complementaire,
                                    'manuel' => $bonManuel,
                                    'complementaire_cmu' => $complementaire_cmu
                                    );

                    $affected_rows = $all_model->update_ligne($table_1, $data_1, 'numbon', $numbon_confort);
                }

                # Supprimer & Mettre à jour les informations du bon confort dans la table detailmedics
                $id_name_2 = 'numbon';
                $id_2 = $numbon_confort;
                $query_4 = $all_model->delete_lignes($table_2, $id_name_2, $id_2) ;

                foreach($infosDuTableau as $value){
                    $infosTableau = explode("|", $value);

                    $numeroBon = $infosTableau[0] ;
                    $pr_code = $infosTableau[1] ;
                    $prix_unitaire = $infosTableau[2] ;
                    $quantite = $infosTableau[3] ;
                    $taux_ligne = $infosTableau[4] ;

                    $data_2 = array('numbon' => $numbon_confort,
                                    'qteserv' => $quantite,
                                    'prixuni' => $prix_unitaire,
                                    'pr_code' => $pr_code,
                                    'taux' => $taux_ligne
                                    );

                    if(($prix_unitaire > 0)&&(trim($prix_unitaire) != '')&&($quantite > 0))
                    {
                        $query_2 = $all_model->add_ligne_with_return_id($table_2, $data_2);
                        $data_3 = array('pu' => $prix_unitaire);
                        $query_3 = $all_model->update_ligne($table_3, $data_3, 'pr_code', $pr_code);
                        # MENTIONNER QUE LE PRODUIT A ETE SERVI
                        $all_model->mention_medicament_servi(preg_replace('/[AB]$/i', '', $numeroBon), $pr_code);
                    }
                }

                # Mettre à jour le champs numbon_confort dans la table medicservis puisque nous avons un bon normal associé à un bon confort
                $data_4 = array('associe_a_confort' => 1,'numbon_confort' => $numbon_confort);
                $query_4 = $all_model->update_ligne($table_1, $data_4, 'numbon', $numeroBon);

            }else{# Si le bon confort à modifier était un bon simple associé à un bon confort avant la modification et n'est plus associé à un bon confort après la modification.
                $data_1 = array('mtbon' => $montant_total,
                                'partsogemad' => $part_sogemad,
                                'taux' => $taux_couverture,
                                'annule' => 0,
                                'userannule' => null,
                                'Dateannule' => null,
                            'Dateservi' => !empty($bon_medicservis[0]) ? $bon_medicservis[0]->Dateservi : $dateServBon,

                                'complementaire' => $complementaire,
                                'manuel' => $bonManuel,
                                'complementaire_cmu' => $complementaire_cmu
                                );

                $affected_rows = $all_model->update_ligne($table_1, $data_1, 'numbon', $numeroBon);


                $id_name_2 = 'numbon';

                $id_2 = $numbon_confort;

                $all_model->delete_lignes($table_2, $id_name_2, $id_2) ;
                $all_model->delete_ligne($table_1, $id_name_2, $id_2) ;
                $infos_bon = $all_model->get_table_where($table_1, $id_name_2,$numeroBon);

                if(!empty($infos_bon[0])){
                    $data_medics = array('associe_a_confort' => 0, 'numbon_confort' => '');
                    $affected_rows_medics = $all_model->update_ligne($table_1, $data_medics, 'numbon', $numeroBon);
                }
            }

            # Si le bon a été rempli à la main par le centre médical ou imprimé mais celui-ci n'a pas saisi les codes affections.
            if(!empty($code_affection_bm)){# Code affection(s) saisi(s) par la pharmacie.

                # Rechercher le numero bon dans la table bon pour récupérer le code de l'acte.
                $infos_bon = $all_model->get_table_where('bon', 'numbon', $numeroBon);

                if(!empty($infos_bon[0])){
                    $codeacte = $infos_bon[0]->codgaran ;
                }else{
                    $codeacte = 'NR' ;
                }

                foreach ($code_affection_bm as $value)
                {
                    $data_soin_pharma = array('numbon' => $numeroBon,
                            'codeacte' => $codeacte,
                            'codeaff' => $value,
                            'matricule' => $matricule,
                            'datesoin' => $dateServBon
                            );
                    $query_soin_pharma = $all_model->add_ligne('soin_pharma', $data_soin_pharma);
                }
            }

            if($auMoinsUneLigne){
                $status = 'success';
                $message = "La modification de ce bon a été effectuée avec succès. Vous pouvez également vérifier cela au niveau du tableau de bord.";
                echo "<input type='hidden' id='status' value='".$status."'>\n"
                    ."<input type='hidden' id='message' value='".$message."'>" ;
                exit();
            } else {
                $status = 'error';
                $message = "La modification a échoué : aucun médicament n'a été modifié.";
                echo "<input type='hidden' id='status' value='".$status."'>\n"
                    ."<input type='hidden' id='message' value='".$message."'>" ;
                exit();
            }

            break; // ARRET DU SCRIPT
        }

        // CONTRÔLE : Vérifier que l'assuré a bien déclaré la pathologie pour chaque code d'affection renseigné (SOGEMAD CONFORT)
        if (!empty($code_affection_bm)) {
            // Récupérer l'assuré
            $adherent = $all_model->get_table_where('adherent', 'matricule', $matricule);
            $adherent = !empty($adherent[0]) ? $adherent[0] : null;
            $patho_chronique = $adherent && isset($adherent->patho_chronique) ? $adherent->patho_chronique : 0;

            if ($patho_chronique == 0) {
                $status = 'error';
                $message = "L'assuré n'a pas déclaré de pathologie chronique. Il est donc impossible de servir ce médicament.";
                echo "<input type='hidden' id='status' value=".$status.">\n"
                    ."<textarea rows='2' id='message'>".$message."</textarea>";
                exit();
            }

            // Vérifier chaque code d'affection renseigné
            foreach ((array)$code_affection_bm as $code_aff) {
                $patho = $all_model->verifie_si_code_pathologie_declare($matricule, $code_aff);
                if (empty($patho)) {
                    $status = 'error';
                    $message = "L'assuré n'a pas déclaré la pathologie liée au code affection $code_aff.";
                    echo "<input type='hidden' id='status' value=".$status.">\n"
                        ."<textarea rows='2' id='message'>".$message."</textarea>";
                    exit();
                }
            }
        }

        // AJOUT : Vérification du plafond confort si type_bon == 2
        if ($type_bon == 2) {
            // Récupérer le matricule confort
            $infos_adherent = $all_model->get_fullrow('adherent', 'matricule', $matricule);
            $matricule_confort = isset($infos_adherent->matricule_confort) ? $infos_adherent->matricule_confort : '';
            if ($matricule_confort) {
                $result_conso_mensuelle_confort = $admin_model->get_conso_mensuelle($matricule_confort);
                $consommation_confort_mensuel = $result_conso_mensuelle_confort[0]->PARTSOGEMAD;
                $result_plafond_confort = $all_model->get_fullrow('adherent', 'matricule', $matricule_confort);
                $plafond_confort_mensuel = isset($result_plafond_confort->plafpharmacie) ? $result_plafond_confort->plafpharmacie : 0;
                if ((float)$part_confort + (float)$consommation_confort_mensuel >= (float)$plafond_confort_mensuel) {
                    $status = 'error';
                    $message = "Impossible d'enregistrer ce bon  CONFORT, veuillez contacter SOGEMAD";
                    echo "<input type='hidden' id='status' value=".$status.">\n<textarea rows='2' id='message'>".$message."</textarea>";
                    exit();
                }
            }
        }
    }

    public function verifier_bon_manuel(Request $request)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $numeroBon = strtoupper($request->input('numbon') ?? "");
        $matricule = ucwords($request->input('matriculeSaisi')) ?? "";
        $codePrestaSaisi = $request->input('codePrestaSaisi') ?? "";
        $typeBon = $request->input('typeBon') ?? "";
        $bon_manuel_presta = $request->input('bon_manuel_presta') ?? "";
        $bon_manuel_site = $request->input('bon_manuel_site') ?? "";
        $bon_manuel = $request->input('bon_manuel') ?? "";

        $centre = '' ;
        $page_data['membres'] = [];
        $page_data['confort_externe'] = '';
        $page_data['matriculeConfort'] = '';

        $numbon = formaterUnNumeroDeBon($numeroBon);

        $menu = 'servir_bon';
        # VERIFICATION DU MATRICULE DE L'ASSURE
        if($typeBon != 5){
            /*$adherent_array = $all_model->get_fullrow('equival', 'ancmatricule', $matricule);

            if(!empty($adherent_array)){
                $matricule = $adherent_array->matricule;
            }*/

            $infos_check = check_assure($matricule, $menu);

            $infos_assure_verifie = $infos_check['adherent_array'][0];

            $matricule = $infos_assure_verifie->matricule;
        }

        $page_data['numero_bon'] = $numbon;
        $page_data['matricule'] = $matricule;

        if($bon_manuel == 'oui'){

            $infos_assure_pharm = $admin_model->get_infos_pharma_matricule($numbon);

            if(@$infos_assure_pharm[0]){
                $numfamille = $infos_assure_pharm[0]->numfam;
            }else{
                $numfamille = 0;
            }

            if($typeBon != 5){
                $numfamPatient = ltrim(substr($matricule, 4, -2),'0');

                if($numfamille != $numfamPatient){
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="bon_manuel" value="oui">
                        <input type="hidden" id="message" value="Le matricule que vous avez entré pour le malade n\'appartient pas aux matricules qui doivent utiliser ce bon. L\'assuré a certainement emprunté ce bon.">
                        ';
                    exit();
                }
            }else{

                if($numfamille != $matricule){
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="bon_manuel" value="oui">
                        <input type="hidden" id="message" value="Le numéro de carte CONFORT que vous avez entré est différent de celui qui a été utilisé à l\'enrégistrement du bon. L\'assuré a certainement emprunté ce bon. Il est donc impossible de poursuivre l\'opération.">
                        ';
                    exit();
                }

                $matricule = ucwords($infos_assure_pharm[0]->matricule);

                $numfamille = ltrim(substr($matricule, 4, -2),'0');
                $page_data['membres'] = $all_model->get_membre_actif($numfamille);

                $page_data['confort_externe'] = 'oui';
            }


            $page_data['bon_manuel'] = 'oui';
            $page_data['bonManuel'] = 1;

            $page_data['infos_detailmedics'] = $infos_prescription = $all_model->get_table_where('prescriptions', 'numbon', $numbon);

            if(@$infos_prescription[0]){
                $page_data['code_affection'] = $admin_model->get_affection_soin($numbon);
                $page_data['taux'] = $taux_preferentiel ?? "";
                $page_data['prescription_en_ligne'] = 'oui';
            }else{
                $page_data['prescription_en_ligne'] = 'non';
            }

            $centre = 'Non renseigné' ;

            echo '<input type="hidden" id="bon_manuel" value="oui">';

        }elseif($bon_manuel_presta == 'oui'){

            $infos_assure_pharm = $admin_model->get_infos_pharma_presta($numbon,$matricule);

            if(@$infos_assure_pharm[0]){
                $prestaHabiliteARemplirLeBon = $infos_assure_pharm[0]->codpresta;

                $infosPrestaSaisi = $all_model->get_fullrow('presta', 'codpresta', $prestaHabiliteARemplirLeBon);

                if(!empty($infosPrestaSaisi)){
                    $centre = $infosPrestaSaisi->nompresta;
                }
            }

            if($codePrestaSaisi != $prestaHabiliteARemplirLeBon){
                echo '<input type="hidden" id="status" value="erreur">
                      <input type="hidden" id="bon_manuel_presta" value="oui">
                      <input type="hidden" id="message" value="Le prestataire que vous avez choisi n\'est pas celui à qui le bon a été attribué lors de son enrégistrement dans notre système. Il n\'a donc pas le droit de remplir ce bon.">
                    ';
                exit();
            }

            $page_data['bon_manuel'] = 'oui';
            $page_data['bonManuel'] = 1;
            $page_data['prescription_en_ligne'] = 'non';

            echo '<input type="hidden" id="bon_manuel_presta" value="oui">';

        }elseif($bon_manuel_site == 'oui'){
            $infos_assure_pharm = $admin_model->get_infos_pharma_site($numbon,$matricule) ;

            $page_data['bon_manuel'] = 'oui';
            $page_data['bonManuel'] = 1;
            $page_data['prescription_en_ligne'] = 'non';

            $centre = 'Non renseigné' ;

            echo '<input type="hidden" id="bon_manuel_site" value="oui">';
        }


        $infos_patient = $all_model->get_table_where('adherent', 'matricule', @$matricule);
        $numfamille = $infos_patient[0]->numfam ?? ltrim(substr($matricule, 4, -2), '0');
        $presta_array = $all_model->get_table_where('presta', 'codpresta', session()->get('userdata')['user_codpresta']);


        $page_data['code_affection'] = $admin_model->get_affection_soin(@$numbon);
        $page_data['affection'] = $admin_model->get_infos_affection();

        if(@$infos_assure_pharm[0]){
            $page_data['centre'] = $centre ;
            $page_data['matric'] = ucwords($infos_assure_pharm[0]->matricule);
            $page_data['souscr'] = $souscr = $infos_assure_pharm[0]->nomcli;
            $page_data['nomPat'] = $nomPat = $infos_patient[0]->nomassure;
            $page_data['produi'] = $nomPat = $infos_assure_pharm[0]->libprod;
            $page_data['codprodui'] = $codprodui = $infos_assure_pharm[0]->codprod;
            $page_data['numfamille'] = $numfamille = $infos_assure_pharm[0]->numfam;
            $page_data['codcomp'] = $codcomp = $infos_assure_pharm[0]->codcomp;
            $page_data['polrempl'] = $polrempl = $infos_assure_pharm[0]->polrempl;

            $taux_assure = $admin_model->get_taux_assure(@$codprodui);

            if(@$presta_array[0]->codtypets == 1){
                $page_data['taux_complementaire'] = $taux_assure[0]->tauxcomp; // TAUX DE PHARMACIE
                $page_data['taux_preferentiel'] = $taux_preferentiel = $taux_assure[0]->tauxpol; // TAUX DE PHARMACIE
            }else{
                $page_data['taux_complementaire'] = $taux_assure[0]->tauxcomp; // TAUX DE PHARMACIE
                $page_data['taux_preferentiel'] = $taux_preferentiel = $taux_assure[0]->tauxpub; // TAUX DE PHARMACIE
            }

            if(($polrempl != '1122') && ($polrempl != '1262')){
                $page_data['sans_affection'] = 'non' ;
            }else{
                $page_data['sans_affection'] = 'oui' ;
            }
        }else{
            $page_data['sans_affection'] = 'non' ;

            $page_data['taux_complementaire'] = 0 ; // TAUX DE PHARMACIE
            $page_data['taux_preferentiel'] = 0 ;
        }

        $assure_principal = $all_model->get_assure_principal($numfamille);
        $page_data['assuP'] = $assure_principal[0]->nomassure ?? ''; // NOM ET PRENOMS DE L'ASSURE PRINCIPAL

        $table_3 = 'pharmaprod';
        $page_data['medicaments'] = $all_model->get_table($table_3) ;

        $infos_bon_autorise = $all_model->get_bon_autorise($numbon,$matricule);

        if(@$infos_bon_autorise[0]){$page_data['bon_autorise'] = 1;}else{$page_data['bon_autorise'] = 0;}

        // Recherche de l'image de l'assuré
        $type = 'imagesogemad';
        $matricule = ucwords($infos_patient[0]->matricule);
        $page_data['image_link'] = photo_assure($matricule);

        $page_data['codePresta'] = session()->get('userdata')['user_codpresta'] ;


        $page_data['infos_detailmedics'] = $infos_prescription = $all_model->get_table_where('prescriptions', 'numbon', $numbon);

        if(@$infos_prescription[0]){
            $page_data['prescription_en_ligne'] = 'oui';
        }else{
            $page_data['prescription_en_ligne'] = 'non';
        }

        return view('ajax/pharmacie/servir_bon/prescription', $page_data);
    }

    public function recherche_liste_medicaments(Request $request)
    {
        $all_model = new All_model();
        $q = trim($request->input('q') ?? '');

        // Recherche filtrée et limitée pour de meilleures performances côté réseau
        if ($q !== '') {
            $qLike = '%'.$q.'%';
            $sql = "SELECT pr_code, pr_nom FROM pharmaprod WHERE pr_code LIKE ? OR pr_nom LIKE ? ORDER BY pr_nom LIMIT 50";
            $rows = \DB::select($sql, [$qLike, $qLike]);
        } else {
            // Liste courte en absence de terme pour éviter de charger toute la table
            $rows = $all_model->listePharmaprodPourSelect(50);
        }

        $data = [];
        foreach ($rows as $medicament) {
            $data[] = [
                'pr_code' => $medicament->pr_code,
                'pr_nom'  => $medicament->pr_nom,
            ];
        }

        return response()->json($data);
    }

    public function recherche_infos_assure_confort(Request $request)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $matriculeConfort = ucwords($request->input('matriculeConfort')) ?? "";
        $numeroBon = strtoupper($request->input('numbon') ?? "");

        $centre = '' ;

        $numfamille = ltrim(substr($matriculeConfort, 4, -2),'0');
        $page_data['membres'] = $all_model->get_membre_actif($numfamille);
        $page_data['matriculeConfort'] = $matriculeConfort;

        $page_data['confort_externe'] = 'oui';

        $numbon = formaterUnNumeroDeBon($numeroBon);

        $page_data['numero_bon'] = $numbon;
        $page_data['matricule'] = $matriculeConfort;

        $infos_assure_pharm = $admin_model->get_infos_pharma($matriculeConfort);

        if(@$infos_assure_pharm[0]){
            $numfamille = $infos_assure_pharm[0]->numfam;
        }else{
            $numfamille = 0;
        }

        $page_data['bon_manuel'] = 'oui';
        $page_data['bonManuel'] = 1;

        $infos_prescription = $all_model->get_table_where('prescriptions', 'numbon', $numbon);

        if(@$infos_prescription[0]){
            $page_data['taux'] = $taux_preferentiel ?? "";
            $page_data['prescription_en_ligne'] = 'oui';
            $page_data['infos_detailmedics'] = $infos_prescription ;
        }else{
            $page_data['prescription_en_ligne'] = 'non';
            $page_data['infos_detailmedics'] = [];
        }

        $centre = 'Non renseigné' ;

        $presta_array = $all_model->get_table_where('presta', 'codpresta', session()->get('userdata')['user_codpresta']);

        $page_data['affection'] = $admin_model->get_infos_affection();

        $code_affection = $admin_model->get_affection_soin($numbon);

        $tableauAffections = [];

        if(!empty($code_affection[0])){

            foreach ($code_affection as $affection) {
                $tableauAffections[] = $affection->codeaff;
            }

        }else{
            $code_affection_pharma = $admin_model->get_affection_soinpharma($numbon);

            if(!empty($code_affection_pharma[0])){

                foreach ($code_affection_pharma as $affection) {
                    $tableauAffections[] = $affection->codeaff;
                }
            }
        }

        $page_data['code_affection'] = $tableauAffections ;

        if(@$infos_assure_pharm[0]){
            $page_data['centre'] = $centre ;
            $page_data['matric'] = $matricule = ucwords($infos_assure_pharm[0]->matricule);
            $page_data['souscr'] = $souscr = $infos_assure_pharm[0]->nomcli;
            $page_data['nomPat'] = $nomPat = $infos_assure_pharm[0]->nomassure;
            $page_data['produi'] = $nomPat = $infos_assure_pharm[0]->libprod;
            $page_data['codprodui'] = $codprodui = $infos_assure_pharm[0]->codprod;
            $page_data['numfamille'] = $numfamille = $infos_assure_pharm[0]->numfam;
            $page_data['codcomp'] = $codcomp = $infos_assure_pharm[0]->codcomp;
            $page_data['polrempl'] = $polrempl = $infos_assure_pharm[0]->polrempl;

            $taux_assure = $admin_model->get_taux_assure(@$codprodui);

            if(@$presta_array[0]->codtypets == 1){
                $page_data['taux_complementaire'] = $taux_assure[0]->tauxcomp; // TAUX DE PHARMACIE
                $page_data['taux_preferentiel'] = $taux_preferentiel = $taux_assure[0]->tauxpol; // TAUX DE PHARMACIE
            }else{
                $page_data['taux_complementaire'] = $taux_assure[0]->tauxcomp; // TAUX DE PHARMACIE
                $page_data['taux_preferentiel'] = $taux_preferentiel = $taux_assure[0]->tauxpub; // TAUX DE PHARMACIE
            }

            $page_data['sans_affection'] = 'oui' ;

        }else{
            $page_data['sans_affection'] = 'non' ;

            $page_data['taux_complementaire'] = 0 ;
            $page_data['taux_preferentiel'] = 0 ;
        }

        $assure_principal = $all_model->get_assure_principal($numfamille);
        $page_data['assuP'] = $assure_principal[0]->nomassure; // NOM ET PRENOMS DE L'ASSURE PRINCIPAL

        $table_3 = 'pharmaprod';
        $page_data['medicaments'] = $all_model->get_table($table_3) ;

        $infos_bon_autorise = $all_model->get_bon_autorise($numbon,$matricule);

        if(@$infos_bon_autorise[0]){$page_data['bon_autorise'] = 1;}else{$page_data['bon_autorise'] = 0;}

        // Recherche de l'image de l'assuré
        $type = 'imagesogemad';
        $id = ucwords($matricule);
        $page_data['image_link'] = photo_assure($matricule);

        $page_data['codePresta'] = session()->get('userdata')['user_codpresta'] ;

        # Recherche du bon dans la table medicservis
        $table_1   = 'medicservis';
        $table_2   = 'detailmedics';
        $id_name = 'numbon';
        $id      = $numbon ;
        $infos_medicservis = $all_model->get_table_where($table_1, $id_name, $id);

        if(!empty($infos_medicservis[0])){
            $page_data['membres'] = [];
            $page_data['confort_externe'] = '';
            $page_data['matriculeConfort'] = '';
            $page_data['carte_confort'] = '' ;
            $page_data['codeTypeBon'] = 0 ;
            $page_data['type_bon'] = '' ;

            $page_data['infos_medicservis'] = $bon_medicservis = $infos_medicservis[0] ;

            $page_data['infos_detailmedics'] = $all_model->get_table_where($table_2, $id_name, $id);

            $table_3 = 'pharmaprod';
            $page_data['medicaments'] = $all_model->get_table($table_3) ;
            $page_data['taux'] = $infos_medicservis[0]->taux;
            $page_data['mtbon'] = $infos_medicservis[0]->mtbon;
            $page_data['partsogemad'] = $infos_medicservis[0]->partsogemad;
            $page_data['complementaire'] = $infos_medicservis[0]->complementaire;
            $page_data['bonManuel'] = $infos_medicservis[0]->manuel;
            $page_data['codePresta'] = session()->get('userdata')['user_codpresta'] ;
            $page_data['numero_bon'] = $bon_medicservis->numbon ;

            $infos_bon_autorise = $all_model->get_bon_autorise($numbon,$id) ;

            if(!empty($infos_bon_autorise)){
                $page_data['bon_autorise'] = 1 ;
            }else{
                $page_data['bon_autorise'] = 0 ;
            }

            # Un bon normal qui est associé à un bon confort
            if(($bon_medicservis->complementaire == 0) && ($bon_medicservis->associe_a_confort == 1)){
                $id = $infos_medicservis[0]->numbon_confort ;
                $infos_medicservis_confort = $all_model->get_fullrow($table_1, $id_name, $id);
                if(!empty($infos_medicservis_confort)){
                    $page_data['carte_confort'] = ltrim(substr($infos_medicservis_confort->matricule, 4, -2),'0');
                }
                $page_data['type_bon'] = 2 ;
            }

            # Un bon confort
            if(($bon_medicservis->complementaire == 1) && ($bon_medicservis->complementaire_confort == 1)){
                $matricule = ucwords($infos_assure_pharm[0]->matricule);
                $numfamille = ltrim(substr($matricule, 4, -2),'0');
                $page_data['membres'] = $all_model->get_membre_actif($numfamille);
                $page_data['confort_externe'] = 'oui';
                $page_data['matriculeConfort'] = $matricule;
                $page_data['codeTypeBon'] = 5 ;
                $page_data['type_bon'] = 5 ;
            }

            # Un bon normal qui est associé à un bon cmu
            if(($bon_medicservis->complementaire == 1) && ($bon_medicservis->associe_a_confort == 0) && ($bon_medicservis->complementaire_confort == 0) && ($bon_medicservis->complementaire_cmu == 1)){
                $page_data['type_bon'] = 3 ;
            }

            # Un bon normal qui est associé à un bon mugefci
            if(($bon_medicservis->complementaire == 1) && ($bon_medicservis->associe_a_confort == 0) && ($bon_medicservis->complementaire_confort == 0) && ($bon_medicservis->complementaire_cmu == 0)){
                $page_data['type_bon'] = 1 ;
            }

            # Un bon normal non complémentaire (bon qui n'est associé à aucun autre bon)
            if(($bon_medicservis->complementaire == 0) && ($bon_medicservis->associe_a_confort == 0) && ($bon_medicservis->complementaire_confort == 0) && ($bon_medicservis->complementaire_cmu == 0)){
                $page_data['type_bon'] = 0 ;
            }

            return view('ajax/pharmacie/modifier_bon/prescription', $page_data);
        }

        return view('ajax/pharmacie/servir_bon/prescription', $page_data);
    }

    public function verifier_bon_modification(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $numbon = strtoupper($req->input('numbon'));
        $codpresta = session()->get('userdata')['user_codpresta'] ;

        $numbon = $this->_formater_numero_bon($numbon);

        $resultatbon = $admin_model->get_trace_gestionbon($numbon);

        if(isset($resultatbon[0]->numbon)) // SI LE BON EST TRACE DANS LE SYSTEME PAR LA GESTION DES BONS
        {
            //$bon_medicservis = $all_model->get_table_where('medicservis', 'numbon', $numbon);
            $bon_medicservis = $all_model->verifier_bon_pharmacie($numbon);

            // Fallbacks: certains historiques de saisie alternent entre ...A/B, ...P, ...PA/PB.
            if(empty($bon_medicservis)){
                $numbonSansPAvantSouche = preg_replace('/P([AB])$/i', '$1', $numbon);
                if($numbonSansPAvantSouche !== $numbon){
                    $bon_medicservis = $all_model->verifier_bon_pharmacie($numbonSansPAvantSouche);
                }
            }

            if(empty($bon_medicservis) && preg_match('/P$/i', $numbon)){
                $numbonSansP = substr($numbon, 0, -1);
                $bon_medicservis = $all_model->verifier_bon_pharmacie($numbonSansP);
            }

            if(empty($bon_medicservis) && preg_match('/[AB]$/i', $numbon)){
                $numbonAvecPAvantSouche = substr($numbon, 0, -1).'P'.substr($numbon, -1);
                $bon_medicservis = $all_model->verifier_bon_pharmacie($numbonAvecPAvantSouche);
            }

            $bon_medicservis = is_array($bon_medicservis) ? ($bon_medicservis[0] ?? null) : $bon_medicservis;

            if(!empty($bon_medicservis)){

                # Vérifier si le bon que l'on veut modifier est un bon confort rattaché à un bon normal dans la table medicservis
                //$bon_confort_medicservis = $all_model->get_table_where('medicservis', 'numbon_confort', $numbon);
                $bon_confort_medicservis = $all_model->verifier_bon_pharmacie($numbon, ['bon_confort' => 'oui']);
                $bon_confort_medicservis = is_array($bon_confort_medicservis) ? ($bon_confort_medicservis[0] ?? null) : $bon_confort_medicservis;

                if(empty($bon_confort_medicservis)){# Si le bon n'est pas un bon confort ou est un bon confort mais il n'est pas rattaché à un bon normal

                    $date_servis = $bon_medicservis->Dateservi;
                    $date_du_jour = date('Y-m-d');
                    # Période (Année et mois) à laquelle le bon à été enregistré en pharmacie.
                    $annee_mois_servis = substr($date_servis, 0, 7);
                    # Période (Année et mois) à laquelle l'on veut modifier la bon en pharmacie.
                    $annee_mois_du_jour = substr($date_du_jour, 0, 7);

                    # Rechercher la reception de bon (box) de la période à laquelle le bon a été servis.
                    $infos_reception_facture_box = $all_model->getReceptionFactures('reception_facture_box', $codpresta, 'periode_fact', $annee_mois_servis);
                    # Rechercher la reception de bon (secrétariat) de la période à laquelle le bon a été servis.
                    $infos_recepsin = $all_model->getReceptionFactures('recepsin', $codpresta, 'periodconso', $annee_mois_servis);

                    if(!empty($infos_reception_facture_box[0])) {
                        echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="message" value="Ce bon ne peut pas être modifié car il appartient à un lot de facture déjà réceptionné à SOGEMAD.">
                        ';
                        exit();

                    }elseif (!empty($infos_reception_facture_box[0])) {
                        echo '
                            <input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="message" value="Ce bon ne peut pas être modifié car il appartient à un lot de facture déjà validé par votre officine.">
                        ';
                        exit();
                    }else{
                            $presta_servis = $bon_medicservis->codpresta ;


                            if($presta_servis != $codpresta){
                                echo '<input type="hidden" id="status" value="erreur">
                                    <input type="hidden" id="message" value="Ce bon ne peut pas être modifié car il n\'a pas été enregistré par votre pharmacie.">
                                    ';
                                    exit();
                            }else{
                                $page_data['membres'] = [];
                                $page_data['confort_externe'] = '';
                                $page_data['matriculeConfort'] = '';
                                $page_data['carte_confort'] = '' ;
                                $page_data['codeTypeBon'] = 0 ;
                                $page_data['type_bon'] = '' ;


                                $presta_array = $all_model->get_fullrow('presta', 'codpresta', $codpresta);
                                $infos_assure_pharm = $admin_model->get_infos_assure_pharm_modif($bon_medicservis->numbon);
                                $page_data['centre']      = $centre     = $infos_assure_pharm[0]->nompresta;
                                $page_data['matricule']      = $matricule  = ucwords($infos_assure_pharm[0]->matricule);
                                $page_data['souscr']      = $souscr     = $infos_assure_pharm[0]->nomcli;
                                $page_data['nomPat']      = $nomPat     = $infos_assure_pharm[0]->nomassure;
                                $page_data['nomedecin']   = $infos_assure_pharm[0]->nomedecin ?? '';
                                $page_data['produi']      = $nomPat     = $infos_assure_pharm[0]->libprod;
                                $page_data['codprodui']   = $codprodui  = $infos_assure_pharm[0]->codprod;
                                $page_data['numfamille']  = $numfamille = $infos_assure_pharm[0]->numfam;
                                $page_data['codcomp']     = $codcomp    = $infos_assure_pharm[0]->codcomp;
                                $assure_principal = $all_model->get_assure_principal($numfamille);
                                $page_data['polrempl']     = $polrempl = $infos_assure_pharm[0]->polrempl;
                                $page_data['assuP']  = $assure_principal[0]->nomassure;// NOM ET PRENOMS DE L'ASSURE PRINCIPAL

                                $taux_assure = $admin_model->get_taux_assure($codprodui);
                                $code_affection = $admin_model->get_affection_soin($numbon);

                                $tableauAffections = [];

                                if(!empty($code_affection[0])){

                                    foreach ($code_affection as $affection) {
                                        $tableauAffections[] = $affection->codeaff;
                                    }

                                }else{
                                    $numbon = $bon_medicservis->numbon ;
                                    $code_affection_pharma = $admin_model->get_affection_soinpharma($numbon);

                                    if(!empty($code_affection_pharma[0])){
                                        foreach ($code_affection_pharma as $affection) {
                                            $tableauAffections[] = $affection->codeaff;
                                        }
                                    }
                                }

                                $page_data['code_affection'] = $tableauAffections ;

                                if($presta_array->codtypets == 1){
                                    $page_data['taux_complementaire'] = $taux_assure[0]->tauxcomp; // TAUX DE PHARMACIE
                                    $page_data['taux_preferentiel'] = $taux_assure[0]->tauxpol; // TAUX DE PHARMACIE
                                }else{
                                    $page_data['taux_complementaire'] = $taux_assure[0]->tauxcomp; // TAUX DE PHARMACIE
                                    $page_data['taux_preferentiel'] = $taux_assure[0]->tauxpub; // TAUX DE PHARMACIE
                                }

                                if(($polrempl != '1122') && ($polrempl != '1262')){
                                    $page_data['sans_affection'] = 'non' ;
                                }else{
                                    $page_data['sans_affection'] = 'oui' ;
                                }

                                # Recherche du bon dans la table medicservis
                                $table_1   = 'medicservis';
                                $table_2   = 'detailmedics';
                                $id_name = 'numbon';
                                //$id      = $numbon ;
                                $id      = $bon_medicservis->numbon ;

                                $page_data['infos_medicservis'] = $infos_medicservis = $all_model->get_fullrow($table_1, $id_name, $id);
                                $page_data['infos_detailmedics'] = $all_model->get_table_where($table_2, $id_name, $id);

                                $codes_medicaments = collect($page_data['infos_detailmedics'])
                                    ->pluck('pr_code')
                                    ->filter()
                                    ->unique()
                                    ->values()
                                    ->all();
                                $page_data['medicaments'] = empty($codes_medicaments)
                                    ? collect()
                                    : Medicament::whereIn('pr_code', $codes_medicaments)
                                        ->get(['pr_code', 'pr_nom']);
                                $page_data['taux'] = $infos_medicservis->taux;
                                $page_data['mtbon'] = $infos_medicservis->mtbon;
                                $page_data['partsogemad'] = $infos_medicservis->partsogemad;
                                $page_data['complementaire'] = $infos_medicservis->complementaire;
                                $page_data['bonManuel'] = $infos_medicservis->manuel;
                                $page_data['affection'] = $admin_model->get_infos_affection();
                                $page_data['codePresta'] = session()->get('userdata')['user_codpresta'] ;

                                # Recherche de l'image de l'assuré
                                $type = 'imagesogemad';
                                $id = ucwords($matricule);
                                $page_data['image_link'] = photo_assure($matricule);
                                $page_data['numero_bon'] = $numbon ;
                                $infos_bon_autorise = $all_model->get_bon_autorise($numbon,$id) ;

                                if(!empty($infos_bon_autorise)){
                                    $page_data['bon_autorise'] = 1 ;
                                }else{
                                    $page_data['bon_autorise'] = 0 ;
                                }

                                $infos_prescription = $all_model->get_table_where('prescriptions', 'numbon', $numbon);

                                if(!empty($infos_prescription[0])){
                                    $page_data['prescription_en_ligne'] = 'oui';
                                }else{
                                    $page_data['prescription_en_ligne'] = 'non';
                                }

                                # Un bon normal qui est associé à un bon confort
                                if(($bon_medicservis->complementaire == 0) && ($bon_medicservis->associe_a_confort == 1)){
                                    $id = $infos_medicservis->numbon_confort ;
                                    $infos_medicservis_confort = $all_model->get_table_where($table_1, $id_name, $id);
                                    if(!empty($infos_medicservis_confort[0])){
                                        $page_data['carte_confort'] = ltrim(substr($infos_medicservis_confort[0]->matricule, 4, -2),'0');
                                    }else{
                                        $page_data['carte_confort'] = '';
                                    }
                                    $page_data['type_bon'] = 2 ;
                                }

                                # Un bon confort
                                if(($bon_medicservis->complementaire == 1) && ($bon_medicservis->complementaire_confort == 1)){
                                    $matricule = ucwords($infos_assure_pharm[0]->matricule);
                                    $numfamille = ltrim(substr($matricule, 4, -2),'0');
                                    $page_data['membres'] = $all_model->get_membre_actif($numfamille);
                                    $page_data['confort_externe'] = 'oui';
                                    $page_data['matriculeConfort'] = $matricule;
                                    $page_data['codeTypeBon'] = 5 ;
                                    $page_data['type_bon'] = 5 ;
                                }

                                # Un bon normal qui est associé à un bon cmu
                                if(($bon_medicservis->complementaire == 1) && ($bon_medicservis->associe_a_confort == 0) && ($bon_medicservis->complementaire_confort == 0) && ($bon_medicservis->complementaire_cmu == 1)){
                                    $page_data['type_bon'] = 3 ;
                                }

                                # Un bon normal qui est associé à un bon mugefci
                                if(($bon_medicservis->complementaire == 1) && ($bon_medicservis->associe_a_confort == 0) && ($bon_medicservis->complementaire_confort == 0) && ($bon_medicservis->complementaire_cmu == 0)){
                                    $page_data['type_bon'] = 1 ;
                                }

                                # Un bon normal non complémentaire (bon qui n'est associé à aucun autre bon)
                                if(($bon_medicservis->complementaire == 0) && ($bon_medicservis->associe_a_confort == 0) && ($bon_medicservis->complementaire_confort == 0) && ($bon_medicservis->complementaire_cmu == 0)){
                                    $page_data['type_bon'] = 0 ;
                                }

                                return view('ajax/pharmacie/modifier_bon/prescription', $page_data);
                            }
                    }

                }else{# Si le bon est un bon confort qui est rattaché à un bon normal dans la table medicservis

                    echo '<input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Ce bon que vous voulez modifier a été enregistré comme un bon confort associé à un bon normal. Pour toute modification, veuillez passer par le bon normal auquel il est rattaché.">
                    ';
                    exit();
                }

            }else{
                echo '<input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Ce bon que vous voulez utiliser n\'a pas encore été enregistré en pharmacie. Il est donc impossible de vouloir le modifier.">
                    ';
                exit();
            }
        }else{
            echo '<input type="hidden" id="status" value="erreur">
                  <input type="hidden" id="message" value="Ce bon que vous voulez utiliser est inexistant.<br>">
                ';
            exit();
        }
    }

    public function verification_bon_confort(Request $request)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $numbon_confort = strtoupper($request->input('numbon_confort') ?? "");
        $numero_carte_confort = $request->input('carte_confort') ?? "";
        $choix = $request->input('choix') ?? "";
        $numbon_normal = strtoupper($request->input('numbon_normal') ?? "");

        $nom_presta = '' ;
        $codpresta = session()->get('userdata')['user_codpresta'];

        $numero_bon_confort = $this->_formater_numero_bon($numbon_confort);

        $infos_medicservis = $all_model->get_table_where('medicservis', 'numbon', $numero_bon_confort);

        if(!empty($infos_medicservis[0])){

            if($choix == 'save_vente'){
                if($codpresta == $infos_medicservis[0]->codpresta){
                    echo '<input type="hidden" id="status" value="erreur">
                          <input type="hidden" id="message" value="Le numéro de bon confort que vous avez saisi a été déjà enregistré à la date du '.date_fr($infos_medicservis[0]->Dateservi).' par votre pharmacie. ">
                        ';
                    exit();
                }else{

                    $infos_presta = $all_model->get_table_where('presta', 'codpresta', $infos_medicservis[0]->codpresta);
                    if(!empty($infos_presta[0])){
                        $nom_presta = $infos_presta[0]->nompresta ;
                    }
                    echo '<input type="hidden" id="status" value="erreur">
                          <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi a été déjà enregistré à la date du '.date_fr($infos_medicservis[0]->Dateservi).' par une autre pharmacie portant le nom : '.$nom_presta.'.">
                            ';
                    exit();
                }
            }else{

                if($codpresta != $infos_medicservis[0]->codpresta){
                    $infos_presta = $all_model->get_table_where('presta', 'codpresta', $infos_medicservis[0]->codpresta);
                    if(!empty($infos_presta[0])){
                        $nom_presta = $infos_presta[0]->nompresta ;
                    }
                    echo '<input type="hidden" id="status" value="erreur">
                          <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi a été déjà enregistré à la date du '.date_fr($infos_medicservis[0]->Dateservi).' par une autre pharmacie portant le nom : '.$nom_presta.'.">
                            ';
                    exit();
                }

            }
        }

        $infos_confort = $all_model->get_table_where('medicservis', 'numbon_confort', $numero_bon_confort);

        if(!empty($infos_confort[0])){
            if($choix == 'save_vente'){
                if($codpresta == $infos_confort[0]->codpresta){
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Le numéro de bon confort que vous avez saisi a été déjà enregistré à la date du '.date_fr($infos_confort[0]->Dateservi).' en tant que bon associé au bon normal '.$infos_confort[0]->numbon.' par votre pharmacie. ">
                        ';
                    exit();
                }else{
                    $infos_presta = $all_model->get_table_where('presta', 'codpresta', $infos_confort[0]->codpresta);
                    if(!empty($infos_presta[0])){
                        $nom_presta = $infos_presta[0]->nompresta ;
                    }
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Le numéro de bon confort que vous avez saisi a été déjà enregistré à la date du '.date_fr($infos_confort[0]->Dateservi).' en tant que bon associé au bon normal '.$infos_confort[0]->numbon.' par une autre pharmacie portant le nom : '.$nom_presta.'.">
                            ';
                    exit();
                }
            }else{

                if(($codpresta == $infos_confort[0]->codpresta) && ($numbon_normal != $infos_confort[0]->numbon)){
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Le numéro de bon confort que vous avez saisi a été déjà enregistré à la date du '.date_fr($infos_confort[0]->Dateservi).' en tant que bon associé au bon normal '.$infos_confort[0]->numbon.' par votre pharmacie. ">
                        ';
                    exit();
                }

                if(($codpresta != $infos_confort[0]->codpresta) && ($numbon_normal == $infos_confort[0]->numbon)){
                    $infos_presta = $all_model->get_table_where('presta', 'codpresta', $infos_confort[0]->codpresta);
                    if(!empty($infos_presta[0])){
                        $nom_presta = $infos_presta[0]->nompresta ;
                    }
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Le numéro de bon confort que vous avez saisi a été déjà enregistré à la date du '.date_fr($infos_confort[0]->Dateservi).' en tant que bon associé au bon normal '.$infos_confort[0]->numbon.' par une autre pharmacie portant le nom : '.$nom_presta.'.">
                            ';
                    exit();
                }

                if(($codpresta != $infos_confort[0]->codpresta) && ($numbon_normal != $infos_confort[0]->numbon)){
                    $infos_presta = $all_model->get_table_where('presta', 'codpresta', $infos_confort[0]->codpresta);
                    if(!empty($infos_presta[0])){
                        $nom_presta = $infos_presta[0]->nompresta ;
                    }
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Le numéro de bon confort que vous avez saisi a été déjà enregistré à la date du '.date_fr($infos_confort[0]->Dateservi).' en tant que bon associé au bon normal '.$infos_confort[0]->numbon.' par une autre pharmacie portant le nom : '.$nom_presta.'.">
                            ';
                    exit();
                }

            }
        }

        $resultatbon = $admin_model->get_trace_gestionbon($numero_bon_confort);

            if(!empty($resultatbon[0]))
            {
                if($resultatbon[0]->matricule != '') // SI LE BON EST TRACE DANS LE SYSTEME PAR LA GESTION DES BONS
                {
                    $numfamMembrePrincipal = ltrim(substr($resultatbon[0]->matricule, 4, -2),'0');

                    /*****SI LE MATRICULE SAISI APPARTIENT A LA FAMILLE DU MATRICULE TROUVE DANS LA TABLE DE GESTION DES BONS*****/

                    if($numfamMembrePrincipal == $numero_carte_confort)
                    {
                        echo '<input type="hidden" id="status" value="success">';
                            exit();
                    }else{
                        echo '<input type="hidden" id="status" value="erreur">
                              <input type="hidden" id="message" value="Le numéro de carte confort que vous avez entré pour le malade n\'est pas conforme au numéro de carte qui doit utiliser ce bon. Veuillez bien saisir les informations en votre possession. Si l\'erreur persiste, contacter SOGEMAD pour plus d\'informations.">
                                ';
                            exit();
                    }
                }else{
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi n\'a pas été attribué à un assuré ayant souscrit au produit confort. Veuillez contacter SOGEMAD pour plus d\'informations.">
                        ';
                    exit();
                }
            }else{
                echo '<input type="hidden" id="status" value="erreur">
                     <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi est inexistant dans le système. Veuillez contacter SOGEMAD pour l\'enrégistrement.">
                    ';
                exit();
            }
    }

    public function suppression_bon_pharmacie(Request $request)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $numbon = strtoupper($request->input('numbon') ?? "");

        $codpresta = session()->get('userdata')['user_codpresta'];

        $numbon = $this->_formater_numero_bon($numbon);

        $bon_medicservis = $all_model->verifier_bon_pharmacie($numbon, ['codpresta' => $codpresta]);

        if(!empty($bon_medicservis)){
            $numbon = $bon_medicservis[0]->numbon ;

        }

        $infos_medicservis = $all_model->get_table_where('medicservis', 'numbon', $numbon);

        if(!empty($infos_medicservis[0])){
            if(($codpresta != $infos_medicservis[0]->codpresta) && ($codpresta != 1)){
                echo '<input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le numéro de bon que vous voulez supprimer n\'a pas été enregistré par votre officine, il vous est donc impossible de le supprimer.">
                    ';
                exit();
            }else{
                $bon_medicservis = $infos_medicservis[0] ;

                $date_servis = $bon_medicservis->Dateservi ;
                # Période (Année et mois) à laquelle le bon à été enregistré en pharmacie.
                $annee_mois_servis = substr($date_servis, 0, 7);

                # Rechercher la reception de bon (box) de la période à laquelle le bon a été servis.
                $infos_reception_facture_box = $all_model->getReceptionFactures('reception_facture_box', $codpresta, 'periode_fact', $annee_mois_servis);
                # Rechercher la reception de bon (secrétariat) de la période à laquelle le bon a été servis.
                $infos_recepsin = $all_model->getReceptionFactures('recepsin', $codpresta, 'periodconso', $annee_mois_servis);

                if(!empty($infos_reception_facture_box[0])) {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Impossible de supprimer ce bon car il appartient à un lot de facture déjà réceptionné à SOGEMAD.">
                    ';
                    exit();

                }elseif (!empty($infos_recepsin[0])) {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Impossible de supprimer ce bon car il appartient à un lot de facture déjà validé par votre officine pour le dépôt à SOGEMAD.">
                    ';
                    exit();
                }else{

                    $table_1 = 'medicservis';
                    $table_2 = 'medicservis_supprime';
                    $table_3 = 'detailmedics';
                    $table_4 = 'detailmedics_supprime';
                    $id_name = 'numbon';
                    $id = $numbon;

                    $infos_medicservis_supprime = $all_model->get_table_where($table_2, $id_name, $id);

                    $data_1 = array('codpresta' => $infos_medicservis[0]->codpresta,
                                    'matricule' => $infos_medicservis[0]->matricule,
                                    'numbon' => $infos_medicservis[0]->numbon,
                                    'mtbon' => $infos_medicservis[0]->mtbon,
                                    'partsogemad' => $infos_medicservis[0]->partsogemad,
                                    'taux' => $infos_medicservis[0]->taux,
                                    'Dateservi' => $infos_medicservis[0]->Dateservi,
                                    'login' => $infos_medicservis[0]->login,
                                    'annule' => $infos_medicservis[0]->annule,
                                    'userannule' => $infos_medicservis[0]->userannule,
                                    'Dateannule' => $infos_medicservis[0]->Dateannule,
                                    'heurservi' => $infos_medicservis[0]->heurservi,
                                    'codcomp' => $infos_medicservis[0]->codcomp,
                                    'complementaire' => $infos_medicservis[0]->complementaire,
                                    'manuel' => $infos_medicservis[0]->manuel,
                                    'associe_a_confort' => $infos_medicservis[0]->associe_a_confort,
                                    'complementaire_confort' => $infos_medicservis[0]->complementaire_confort,
                                    'complementaire_cmu' => $infos_medicservis[0]->complementaire_cmu
                                );

                    if(empty($infos_medicservis_supprime[0])){

                        $query_1 = $all_model->add_ligne_with_return_id($table_2, $data_1);

                        $all_model->delete_ligne($table_1, $id_name, $id) ;



                        $infos_detailmedics = $all_model->get_table_where($table_3, $id_name, $id);

                        if(!empty($infos_detailmedics)){
                            foreach ($infos_detailmedics as $value) {
                                $data_detailmedics = array('numbon' => $value->numbon,
                                                'qteserv' => $value->qteserv,
                                                'prixuni' => $value->prixuni,
                                                'pr_code' => $value->pr_code
                                                );

                                if(($value->prixuni > 0)&&(trim($value->prixuni) != '')&&($value->qteserv > 0))
                                {
                                    $all_model->add_ligne($table_4, $data_detailmedics);
                                    # MENTIONNER QUE LE PRODUIT A ETE SERVI
                                    $all_model->mention_medicament_servi(preg_replace('/[AB]$/i', '', $value->numbon), $value->pr_code);
                                }
                            }
                        }

                        $all_model->delete_lignes($table_3, $id_name, $id) ;
                        $numbon_consultation = substr($id, 0, -1);
                        $donnees = ['servi' => 0];
                        $all_model->update_ligne('prescriptions', ['servi' => 0], 'numbon', $numbon_consultation);

                        echo '<input type="hidden" id="status" value="success">
                        <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi a été supprimé avec succès.">
                        ';
                        exit();
                    }else{
                        # Vider la table medicservis_supprime et la table detailmedics_supprime.
                        $all_model->delete_ligne($table_2, $id_name, $id) ;
                        $all_model->delete_lignes($table_4, $id_name, $id) ;

                        # Renseigner la table medicservis_supprime avec les nouvelles données qui doivent être supprimées de la table medicservis.
                        $query_1 = $all_model->add_ligne_with_return_id($table_2, $data_1);

                        # Vider la table medicservis de son contenu après l'avoir sauvegardé dans la table medicservis_supprime.
                        $all_model->delete_ligne($table_1, $id_name, $id) ;
                        $numbon_consultation = substr($id, 0, -1);
                        $donnees = ['servi' => 0];
                        $all_model->update_ligne('prescriptions', ['servi' => 0], 'numbon', $numbon_consultation);

                        $infos_detailmedics = $all_model->get_table_where($table_3, $id_name, $id);

                        if(!empty($infos_detailmedics)){
                            foreach ($infos_detailmedics as $value) {
                                $data_detailmedics = array(
                                                            'numbon' => $value->numbon,
                                                            'qteserv' => $value->qteserv,
                                                            'prixuni' => $value->prixuni,
                                                            'pr_code' => $value->pr_code
                                                          );
                                if(($value->prixuni > 0)&&(trim($value->prixuni) != '')&&($value->qteserv > 0))
                                {
                                    $all_model->add_ligne($table_4, $data_detailmedics);
                                    # MENTIONNER QUE LE PRODUIT A ETE SERVI
                                    $all_model->mention_medicament_servi(preg_replace('/[AB]$/i', '', $value->numbon), $value->pr_code);
                                }
                            }
                        }

                        # Vider la table detailmedics de son contenu après l'avoir sauvegardé dans la table detailmedics_supprime.
                        $all_model->delete_lignes($table_3, $id_name, $id) ;
                        # REMISE DE SERVI A 0
                        $numbon_consultation = substr($id, 0, -1);
                        $donnees = ['servi' => 0];
                        $all_model->update_ligne('prescriptions', ['servi' => 0], 'numbon', $numbon_consultation);

                        echo '<input type="hidden" id="status" value="success">
                        <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi a été supprimé avec succès.">
                        ';
                        exit();
                    }
                }
            }
        }else{
            echo '<input type="hidden" id="status" value="erreur">
                 <input type="hidden" id="message" value="Le numéro de bon que vous avez saisi n\'a pas encore été enregistré. Il ne peut donc pas être supprimer.">
                ';
            exit();
        }
    }

    public function restauration_bon_pharmacie(Request $request)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $numbon = strtoupper($request->input('numbon') ?? "");

        $codpresta = session()->get('userdata')['user_codpresta'];

        $numbon = $this->_formater_numero_bon($numbon);

        $infos_medicservis_supprime = $all_model->get_table_where('medicservis_supprime', 'numbon', $numbon);

        if(!empty($infos_medicservis_supprime[0])){
            if($codpresta != $infos_medicservis_supprime[0]->codpresta){
                echo '<input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le numéro de bon que vous voulez restaurer n\'a pas été supprimé par votre officine, il vous est donc impossible de le restaurer.">
                    ';
                exit();
            }else{
                $bon_medicservis = $infos_medicservis_supprime[0] ;

                $date_servis = $bon_medicservis->Dateservi ;
                # Période (Année et mois) à laquelle le bon à été enregistré en pharmacie.
                $annee_mois_servis = substr($date_servis, 0, 7);

                # Rechercher la reception de bon (box) de la période à laquelle le bon a été servis.
                $infos_reception_facture_box = $all_model->getReceptionFactures('reception_facture_box', $codpresta, 'periode_fact', $annee_mois_servis);
                # Rechercher la reception de bon (secrétariat) de la période à laquelle le bon a été servis.
                $infos_recepsin = $all_model->getReceptionFactures('recepsin', $codpresta, 'periodconso', $annee_mois_servis);

                if(!empty($infos_reception_facture_box[0])) {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Impossible de restaurer ce bon car il appartient à un lot de facture déjà réceptionné à SOGEMAD.">
                    ';
                    exit();

                }elseif (!empty($infos_recepsin[0])) {
                    echo '
                        <input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Impossible de restaurer ce bon car il appartient à un lot de facture déjà validé par votre officine pour le dépôt à SOGEMAD.">
                    ';
                    exit();
                }else{

                    $table_1 = 'medicservis';
                    $table_2 = 'medicservis_supprime';
                    $table_3 = 'detailmedics';
                    $table_4 = 'detailmedics_supprime';
                    $id_name = 'numbon';
                    $id = $numbon;

                    $infos_medicservis = $all_model->get_table_where($table_1, $id_name, $id);

                    if(empty($infos_medicservis[0])){
                        $data_1 = array('codpresta' => $infos_medicservis_supprime[0]->codpresta,
                                    'matricule' => $infos_medicservis_supprime[0]->matricule,
                                    'numbon' => $infos_medicservis_supprime[0]->numbon,
                                    'mtbon' => $infos_medicservis_supprime[0]->mtbon,
                                    'partsogemad' => $infos_medicservis_supprime[0]->partsogemad,
                                    'taux' => $infos_medicservis_supprime[0]->taux,
                                    'Dateservi' => $infos_medicservis_supprime[0]->Dateservi,
                                    'login' => $infos_medicservis_supprime[0]->login,
                                    'annule' => $infos_medicservis_supprime[0]->annule,
                                    'userannule' => $infos_medicservis_supprime[0]->userannule,
                                    'Dateannule' => $infos_medicservis_supprime[0]->Dateannule,
                                    'heurservi' => $infos_medicservis_supprime[0]->heurservi,
                                    'codcomp' => $infos_medicservis_supprime[0]->codcomp,
                                    'complementaire' => $infos_medicservis_supprime[0]->complementaire,
                                    'manuel' => $infos_medicservis_supprime[0]->manuel,
                                    'associe_a_confort' => $infos_medicservis_supprime[0]->associe_a_confort,
                                    'complementaire_confort' => $infos_medicservis_supprime[0]->complementaire_confort,
                                    'complementaire_cmu' => $infos_medicservis_supprime[0]->complementaire_cmu
                                );

                        $query_1 = $all_model->add_ligne_with_return_id($table_1, $data_1);

                        $all_model->delete_ligne($table_2, $id_name, $id) ;

                        $infos_detailmedics = $all_model->get_table_where($table_4, $id_name, $id);

                        if(!empty($infos_detailmedics)){
                            foreach ($infos_detailmedics as $value) {
                                $data_detailmedics = array('numbon' => $value->numbon,
                                                'qteserv' => $value->qteserv,
                                                'prixuni' => $value->prixuni,
                                                'pr_code' => $value->pr_code
                                                );

                                if(($value->prixuni > 0)&&(trim($value->prixuni) != '')&&($value->qteserv > 0))
                                {
                                    $all_model->add_ligne($table_3, $data_detailmedics);
                                    # MENTIONNER QUE LE PRODUIT A ETE SERVI
                                    $all_model->mention_medicament_servi(preg_replace('/[AB]$/i', '', $value->numbon), $value->pr_code);
                                }
                            }
                        }

                        $all_model->delete_lignes($table_4, $id_name, $id) ;

                        # REMETTRE SERVI A 1 POUR TOUTES LES PRESCRIPTIONS DU BON RESTAURÉ
                        $numbon_consultation = substr($id, 0, -1);
                        $all_model->update_ligne('prescriptions', ['servi' => 1], 'numbon', $numbon_consultation);

                        echo '<input type="hidden" id="status" value="success">
                        <input type="hidden" id="message" value="Le numéro de bon a été restauré avec succès.">
                        ';
                        exit();
                    }else{
                        echo '<input type="hidden" id="status" value="erreur">
                            <input type="hidden" id="message" value="Les informations que vous voulez restaurer se trouve déjà dans la table des bons servis.">
                            ';
                        exit();
                    }
                }
            }
        }else{
            echo '<input type="hidden" id="status" value="erreur">
                 <input type="hidden" id="message" value="Il n\'existe aucune information neccessaire pour restaurer ce bon.">
                ';
            exit();
        }
    }

    /**
     * Version optimisée de verifier_bon avec moins de requêtes
     */
    public function verifier_bon_optimise(Request $req)
    {
        try {
            // Vérification de la session
            if (!session()->has('userdata')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Session utilisateur non trouvée. Veuillez vous reconnecter.'
                ], 401);
            }

            $all_model = new All_model();
            $admin_model = new admin_model();

            $numbon = strtoupper($req->input('numbon'));
            $rattrapageDeBon = $req->input('rattrapageDeBon', 'non');
            $codpresta = session()->get('userdata')['user_codpresta'];

            // Vérification que numbon n'est pas null
            if (empty($numbon)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Le numéro de bon est requis.'
                ], 400);
            }

            // Formater le numéro de bon
            $numbon = $this->_formater_numero_bon($numbon);

            // Récupérer toutes les informations en une seule requête
            $bon_info = $all_model->get_bon_complete_info($numbon, $codpresta);

            if (empty($bon_info)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Ce bon que vous voulez utiliser est inexistant dans le réseau.'
                ], 404);
            }

            $bon_data = $bon_info[0];

            // Vérifier les souches A et B en une seule requête
            $souches = $all_model->check_bon_souches($numbon);
            $soucheA = null;
            $soucheB = null;

            foreach ($souches as $souche) {
                if (str_ends_with($souche->numbon, 'A')) {
                    $soucheA = $souche;
                } elseif (str_ends_with($souche->numbon, 'B')) {
                    $soucheB = $souche;
                }
            }

            // Vérifications des souches
            if ($soucheA && $soucheA->codpresta == $codpresta) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'La souche A du présent bon a déjà été enregistrée par votre pharmacie.'
                ], 400);
            }

            if ($soucheA && $soucheB) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Le bon a déjà été enregistré par deux pharmacies : {$soucheA->nompresta} et {$soucheB->nompresta}."
                ], 400);
            }

            // Vérifier si le bon est annulé
            if ($bon_data->annule == 1) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Le bon a été annulé par la clinique après l\'impression.'
                ], 400);
            }

            // Vérifier le délai de 7 jours
            if ($rattrapageDeBon == 'non') {
                $date_bon = new \DateTime($bon_data->datebon);
                $date_actuelle = new \DateTime();
                $interval = $date_actuelle->diff($date_bon);

                if ($interval->days > 7) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Le délai requis pour servir le bon en pharmacie a dépassé 7 jours.'
                    ], 400);
                }
            }

            // Préparer les données pour la vue
            $page_data = [
                'codePresta' => $codpresta,
                'numero_bon' => $numbon,
                'matricule' => $bon_data->matricule,
                'nomassure' => $bon_data->nomassure,
                'nomcli' => $bon_data->nomcli,
                'libprod' => $bon_data->libprod,
                'numfam' => $bon_data->numfam,
                'codprod' => $bon_data->codprod,
                'polrempl' => $bon_data->polrempl,
                'codcomp' => $bon_data->numcli,
                'nompresta' => $bon_data->nompresta,
                'codtypets' => $bon_data->codtypets,
                'taux_preferentiel' => $bon_data->tauxpol,
                'taux_complementaire' => $bon_data->tauxcomp,
                'bon_manuel' => 'non',
                'bonManuel' => 0,
                'prescription_en_ligne' => 'non',
                'sans_affection' => ($bon_data->polrempl != '1122' && $bon_data->polrempl != '1262') ? 'non' : 'oui'
            ];

            // Récupérer les prescriptions si elles existent
            $prescriptions = $all_model->medicaments_non_servis($numbon);
            if (!empty($prescriptions)) {
                $page_data['prescription_en_ligne'] = 'oui';
                $page_data['infos_detailmedics'] = $prescriptions;
                $page_data['code_affection'] = $admin_model->get_affection_soin($numbon);
            }

            // Récupérer les médicaments disponibles
            $page_data['medicaments'] = $all_model->get_table('pharmaprod');

            return view('ajax/pharmacie/servir_bon/prescription', $page_data);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Une erreur s\'est produite lors de la vérification du bon : ' . $e->getMessage()
            ], 500);
        }
    }
}
