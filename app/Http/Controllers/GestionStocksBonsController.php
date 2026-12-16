<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\All_model;
use App\Models\admin_model;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class GestionStocksBonsController extends Controller
{
    public function afficher_infos_distribution(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $resolveMatricule = function ($matriculeInput) use ($all_model) {
            $rawMatricule = trim((string) $matriculeInput);
            $normalizedMatricule = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $rawMatricule));

            if ($rawMatricule === '' && $normalizedMatricule === '') {
                return '';
            }

            // 1) Tentative directe
            $adherent = $all_model->get_table_where('adherent', 'matricule', $rawMatricule);
            if (!empty($adherent[0])) {
                return $adherent[0]->matricule;
            }

            // 2) Tentative sur matricule normalise
            if ($normalizedMatricule !== '') {
                $adherent = $all_model->get_table_where('adherent', 'matricule', $normalizedMatricule);
                if (!empty($adherent[0])) {
                    return $adherent[0]->matricule;
                }
            }

            // 3) Comparaison normalisee cote SQL (ignore espaces, apostrophes, tirets, slashs, points)
            if ($normalizedMatricule !== '') {
                $adherent = DB::table('adherent')
                    ->whereRaw(
                        "UPPER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(matricule, ' ', ''), '-', ''), '\\'', ''), '/', ''), '.', '')) = ?",
                        [$normalizedMatricule]
                    )
                    ->limit(1)
                    ->get();

                if (!empty($adherent[0])) {
                    return $adherent[0]->matricule;
                }
            }

            // 4) Fallback equival
            $equival = $all_model->get_table_where('equival', 'ancmatricule', $rawMatricule);
            if (empty($equival[0]) && $normalizedMatricule !== '') {
                $equival = $all_model->get_table_where('equival', 'ancmatricule', $normalizedMatricule);
            }

            if (empty($equival[0]) && $normalizedMatricule !== '') {
                $equival = DB::table('equival')
                    ->whereRaw(
                        "UPPER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(ancmatricule, ' ', ''), '-', ''), '\\'', ''), '/', ''), '.', '')) = ?",
                        [$normalizedMatricule]
                    )
                    ->limit(1)
                    ->get();
            }

            if (!empty($equival[0]) && !empty($equival[0]->matricule)) {
                return $equival[0]->matricule;
            }

            return $normalizedMatricule;
        };

        $profilConnecte = $req->input('profilConnecte');
        $codePrestataire = $req->input('codePrestataire');
        $matricule = $resolveMatricule($req->input('matricule'));
        $choix_effectue = $req->input('critere_affichage');

        $user_profil_id = session()->get('userdata')['user_profil'];

        $nom_prenoms = '' ;
        $police_patient = '';

        if($choix_effectue == 'distribution_prestataire'){
	        $infos_du_presta = $all_model->get_table_where('presta','codpresta',$codePrestataire);

            if(!empty($infos_du_presta[0])){
                // Verifier si le prestataire est actif
                if($infos_du_presta[0]->actif == 0){
                    echo '<input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Le prestataire que vous avez sélectionné est inactif. Aucune sortie de bon n\'est donc possible.">
                  ';
                    exit();
                }

                if($infos_du_presta[0]->new_gestion == 0){
                    if($infos_du_presta[0]->gestion_par_service != 1){
                        if($user_profil_id != 7){
                            if((!in_array($infos_du_presta[0]->codecateg, array(3,4,6,7,8,9,10,11,14,15)))&&(@$infos_du_presta[0]->prestataire_mode_standard != 1)){
                                echo '<input type="hidden" id="status" value="erreur">
                                    <input type="hidden" id="message" value="Le prestataire que vous avez sélectionné ne possède pas les dispositions de la gestion chronologique des bons de consultation. Veuillez lui demander de passer au service informatique pour régulariser cette situation.">
                                    ';
                                exit();
                            }
                        }
                    }
	            }
            }
	    }

        if($choix_effectue == 'distribution_assure'){
            // contrôle de l'assuré
            $infos_check = check_assure($matricule,'distribution_bon');

            $infos_adherent = $all_model->get_table_where('adherent','matricule',$matricule);

            if(empty($infos_adherent[0])){
                $equival_array = $all_model->get_table_where('equival', 'ancmatricule', $matricule);
                if(!empty($equival_array[0])){
                    $matricule = $equival_array[0]->matricule;
                    $infos_adherent = $all_model->get_table_where('adherent','matricule',$matricule);
                }
            }

            if(!empty($infos_adherent[0])){
                $nom_prenoms = $infos_adherent[0]->nomassure ;
                $police_patient = trim((string) $infos_adherent[0]->polrempl);
            }else{
                $nom_prenoms = '' ;
                $police_patient = '';
            }
	    }

        // Vérifier le stock du site qui veut faire la sortie
        $codeSite = session()->get('userdata')['user_codsite'];

        if(($user_profil_id == 7)||($user_profil_id == 1)){
            $codeSite = $req->input('codeSite');
        }

         $situation_bon = $all_model->get_situation_bon_bis($codeSite);

         if(!empty($situation_bon[0])){
            echo '<input type="hidden" id="status" value="success">
                 <input type="hidden" id="message" value="Vous pouvez procéder à la sortie des bons en prenant soin de bien regarder les différents stocks affichés en rouge.">
                ';

            // Construire un tableau de stocks par type dynamiquement
            $stocks = [];
            $type_bons = $all_model->get_table('typebon');
            if(!empty($type_bons)){
                foreach($type_bons as $tb){ $stocks[$tb->CODTYPBON] = 0; }
            }

            foreach ($situation_bon as $key => $variable) {
                if(!isset($stocks[$variable->codtypbon])){ $stocks[$variable->codtypbon] = 0; }
                $stocks[$variable->codtypbon] = $stocks[$variable->codtypbon] + $variable->qterestant;
            }

            $page_data['type_bons'] = $type_bons;
            $page_data['stocks'] = $stocks;
            $page_data['data_5'] = $nom_prenoms ;
            $page_data['data_controle'] = 1 ;
            $page_data['police_patient'] = $police_patient;

            return view('ajax/_siege/gestion_bons/form_infos_distribution_bons', $page_data);

         }else{
            if($choix_effectue == 'distribution_prestataire'){
                if(($user_profil_id == 7)||($user_profil_id == 1)){
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Désolé !!! Le site pour lequel vous souhaitez faire la distribution de bons n\'a plus de bon en stock. Il est donc impossible de faire une sortie de bon pour ce prestataire. Veuilez contacter le siege de SOGEMAD pour approvisionner le site de distribution.">
                        ';
                    exit();
                }else{
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Désolé !!! vous n\'avez plus de bon en stock. Il est donc impossible de faire une sortie de bon pour ce prestataire. Veuilez contacter le siege de SOGEMAD pour vous approvisionner.">
                        ';
                    exit();
                }
            }

            if($choix_effectue == 'distribution_assure'){

                if(($user_profil_id == 7)||($user_profil_id == 1)){
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Désolé !!! Le site pour lequel vous souhaitez faire la distribution de bons n\'a plus de bon en stock. Il est donc impossible de faire une sortie de bon pour cet assuré. Veuilez contacter le siege de SOGEMAD pour approvisionner le site de distribution.">
                        ';
                    exit();
                }else{
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="Désolé !!! vous n\'avez plus de bon en stock. Il est donc impossible de faire une sortie de bon pour cet assuré. Veuilez contacter le siege de SOGEMAD pour vous approvisionner.">
                        ';
                    exit();
                }
            }
        }
    }

    public function save_distribution_bon(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $resolveMatricule = function ($matriculeInput) use ($all_model) {
            $rawMatricule = trim((string) $matriculeInput);
            $normalizedMatricule = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $rawMatricule));

            if ($rawMatricule === '' && $normalizedMatricule === '') {
                return '';
            }

            $adherent = $all_model->get_table_where('adherent', 'matricule', $rawMatricule);
            if (!empty($adherent[0])) {
                return $adherent[0]->matricule;
            }

            if ($normalizedMatricule !== '') {
                $adherent = $all_model->get_table_where('adherent', 'matricule', $normalizedMatricule);
                if (!empty($adherent[0])) {
                    return $adherent[0]->matricule;
                }
            }

            if ($normalizedMatricule !== '') {
                $adherent = DB::table('adherent')
                    ->whereRaw(
                        "UPPER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(matricule, ' ', ''), '-', ''), '\\'', ''), '/', ''), '.', '')) = ?",
                        [$normalizedMatricule]
                    )
                    ->limit(1)
                    ->get();
                if (!empty($adherent[0])) {
                    return $adherent[0]->matricule;
                }
            }

            $equival = $all_model->get_table_where('equival', 'ancmatricule', $rawMatricule);
            if (empty($equival[0]) && $normalizedMatricule !== '') {
                $equival = $all_model->get_table_where('equival', 'ancmatricule', $normalizedMatricule);
            }

            if (empty($equival[0]) && $normalizedMatricule !== '') {
                $equival = DB::table('equival')
                    ->whereRaw(
                        "UPPER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(ancmatricule, ' ', ''), '-', ''), '\\'', ''), '/', ''), '.', '')) = ?",
                        [$normalizedMatricule]
                    )
                    ->limit(1)
                    ->get();
            }

            if (!empty($equival[0]) && !empty($equival[0]->matricule)) {
                return $equival[0]->matricule;
            }

            return $normalizedMatricule;
        };

        $profilConnecte = $req->input('profilConnecte');
        $codePrestataire = $req->input('codePrestataire');
        $matricule = $resolveMatricule($req->input('matricule'));
        $choix_effectue = $req->input('critere_affichage');
        $qte_bon_vert = $req->input('qte_bon_vert');
        $qte_bon_rose = $req->input('qte_bon_rose');
        $qte_bon_sidoux = $req->input('qte_bon_sidoux');
        $qte_bon_ana_rad = $req->input('qte_bon_ana_rad');
        $qte_bon_confort = $req->input('qte_bon_confort');
        $qte_bon_selected = $req->input('qte_bon_selected');
        $dateremise = $req->input('dateremise');
        $nomporteur = $req->input('nomporteur');
        $pliasse = $req->input('pliasse');
        $qte_sortie = $req->input('qte_sortie');
        $dliasse = $req->input('dliasse');
        $type_bon = (string) ((int) $req->input('type_bon'));
        $migration_newgestion = 'non';

        $user_profil_id = session()->get('userdata')['user_profil'];

        $nom_prenoms = '' ;
        $police_patient = '';

        if(strtotime($dateremise) > strtotime(date('Y-m-d'))){
            echo '<input type="hidden" id="status_save" value="erreur">
                    <input type="hidden" id="message_save" value="Veuillez vérifier la date de sortie. Elle ne doit jamais être supérieur à celle du jour.">
                  ';
            exit();
        }


        if($choix_effectue == 'distribution_prestataire'){
	        $infos_du_presta = $all_model->get_table_where('presta','codpresta',$codePrestataire);

            if(!empty($infos_du_presta[0])){
                // Verifier si le prestataire est actif
                if($infos_du_presta[0]->actif == 0){
                    echo '<input type="hidden" id="status_save" value="erreur">
                    <input type="hidden" id="message_save" value="Le prestataire que vous avez sélectionné est inactif. Aucune sortie de bon n\'est donc possible.">
                  ';
                    exit();
                }

                if($infos_du_presta[0]->new_gestion == 0){
                    if($infos_du_presta[0]->gestion_par_service != 1){
                        if($user_profil_id != 7){
                            if((!in_array($infos_du_presta[0]->codecateg, array(3,4,6,7,8,9,10,11,14,15)))&&(@$infos_du_presta[0]->prestataire_mode_standard != 1)){
                                echo '<input type="hidden" id="status_save" value="erreur">
                                    <input type="hidden" id="message_save" value="Le prestataire que vous avez sélectionné ne possède pas les dispositions de la gestion chronologique des bons de consultation. Veuillez lui demander de passer au service informatique pour régulariser cette situation.">
                                    ';
                                exit();
                            }
                        }

                        //AJOUT DE CE CODE PENDANT TES CONGES AOÛT 2023 (WILLIAMS)
                        //VERIFIONS SI LE PRESTATAIRE UTILISE LE MODE STANDARD PAR DEFAUT
                        if((!in_array($infos_du_presta[0]->codecateg, array(3,4,6,7,8,9,10,11,14,15)))&&(@$infos_du_presta[0]->prestataire_mode_standard != 1))
                        {
                            $migration_newgestion = 'oui' ;
                        }
                    }
	            }
            }

            if(!in_array($type_bon, array('1', '2', '4'))){
                echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Le type de bon que vous souhaitez enrégistrer n\'est pas destiné à être remis à un prestataire.">
                    ';
                exit();
            }
	    }

        if($choix_effectue == 'distribution_assure'){

            $infos_adherent = $all_model->get_table_where('adherent','matricule',$matricule);
            if(empty($infos_adherent[0])){
                $equival_array = $all_model->get_table_where('equival', 'ancmatricule', $matricule);
                if(!empty($equival_array[0])){
                    $matricule = $equival_array[0]->matricule;
                    $infos_adherent = $all_model->get_table_where('adherent','matricule',$matricule);
                }
            }

            if(!empty($infos_adherent[0])){
                $police_patient = trim((string) $infos_adherent[0]->polrempl);
            }

            $polices_rose_autorisees = array(
                '1270', '1204', '1161', '1273', '1154', '1061',
                '1277', '1173', '1274', '1058', '1227', '1059'
            );

            if($police_patient == '1254' && !in_array($type_bon, array('2', '3'))){
                echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Pour cette police, seuls les bons rose et sidoux sont autorisés.">
                    ';
                exit();
            }

            if(in_array($police_patient, $polices_rose_autorisees) && $type_bon != '2'){
                echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Pour cette police, seul le bon rose est autorisé.">
                    ';
                exit();
            }

            if($police_patient == '1262' && $type_bon != '5'){
                echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Pour cette police, seul le bon confort est autorisé.">
                    ';
                exit();
            }

            if($police_patient == '1122' && $type_bon != '3'){
                echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Pour cette police, seul le type de bon 3 est autorisé.">
                    ';
                exit();
            }

            if($type_bon == '2' && !in_array($police_patient, $polices_rose_autorisees) && $police_patient != '1254'){
                echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Cette police n\'est pas autorisée pour une sortie de bon rose.">
                    ';
                exit();
            }
	    }

        switch ($type_bon) {
            case '1' :
                if($qte_bon_vert <= 0) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Impossible de faire la sortie, vous n\'avez plus de bons vert disponible en stock.">
                    ';
                exit();
               }

                if($qte_sortie > $qte_bon_vert) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Veuillez revoir la quantité de bons à faire sortir. Elle ne doit par être plus élevée que la quantité de bons vert disponible en stock.">
                    ';
                exit();
               }
                break;
            case '2' :
                if($qte_bon_rose <= 0) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Impossible de faire la sortie, vous n\'avez plus de bons rose disponible en stock.">
                    ';
                exit();
               }

                if($qte_sortie > $qte_bon_rose) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Veuillez revoir la quantité de bons à faire sortir. Elle ne doit par être plus élevée que la quantité de bons rose disponible en stock.">
                    ';
                exit();
               }
                break;
            case '3' :
                if($qte_bon_sidoux <= 0) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Impossible de faire la sortie, vous n\'avez plus de sidoux vert disponible en stock.">
                    ';
                exit();
               }

                if($qte_sortie > $qte_bon_sidoux) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Veuillez revoir la quantité de bons à faire sortir. Elle ne doit par être plus élevée que la quantité de bons sidoux disponible en stock.">
                    ';
                exit();
               }

                             if($choix_effectue == 'distribution_assure' && !in_array($police_patient, array('1122', '1254'))) {
                echo '<input type="hidden" id="status_save" value="erreur">
                  <input type="hidden" id="message_save" value="Veuillez revoir le matricule utilisé pour faire la sortie de bons. Ce matricule doit obligatoirement être celui d\'un assuré du produit SIDOUX.">
                    ';
                exit();
                }
                break;
            case '4' :
                if($qte_bon_ana_rad <= 0) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Impossible de faire la sortie, vous n\'avez plus de bons d\'analyse et radio disponible en stock.">
                    ';
                exit();
               }

                if($qte_sortie > $qte_bon_ana_rad) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Veuillez revoir la quantité de bons à faire sortir. Elle ne doit par être plus élevée que la quantité de bons d\'analyse et radio disponible en stock.">
                    ';
                exit();
               }
                break;
            case '5' :
                if($qte_bon_confort <= 0) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Impossible de faire la sortie, vous n\'avez plus de bons confort disponible en stock.">
                    ';
                exit();
               }

                if($qte_sortie > $qte_bon_confort) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Veuillez revoir la quantité de bons à faire sortir. Elle ne doit par être plus élevée que la quantité de bons confort disponible en stock.">
                    ';
                exit();
                }

                                if($choix_effectue == 'distribution_assure' && $police_patient != '1262') {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Veuillez revoir le matricule utilisé pour faire la sortie de bons. Ce matricule doit obligatoirement être celui d\'un assuré du produit CONFORT.">
                    ';
                exit();
                }
            break;
            case '6' :
                if($qte_bon_selected <= 0) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Impossible de faire la sortie, vous n\'avez plus de bons disponibles en stock pour ce type.">
                    ';
                exit();
               }

                if($qte_sortie > $qte_bon_selected) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Veuillez revoir la quantité de bons à faire sortir. Elle ne doit pas être plus élevée que la quantité de bons disponibles en stock pour ce type.">
                    ';
                exit();
               }
                break;
            case '7' :
                if($qte_bon_selected <= 0) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Impossible de faire la sortie, vous n\'avez plus de bons disponibles en stock pour ce type.">
                    ';
                exit();
               }

                if($qte_sortie > $qte_bon_selected) {
                    echo '<input type="hidden" id="status_save" value="erreur">
                      <input type="hidden" id="message_save" value="Veuillez revoir la quantité de bons à faire sortir. Elle ne doit pas être plus élevée que la quantité de bons disponibles en stock pour ce type.">
                    ';
                exit();
               }
                break;
            default:
            break;
        }

        $detail = $all_model->get_approvision_bon($type_bon);

        foreach ($detail as $key => $value) {

             $intervalle = array();

            $c = 1;

            for($b=$value->pliasse;$b<=$value->dliasse;$b++) {
                $numbon = substr('0000000'.$b , -7 );
                $intervalle = $intervalle + array($c =>''.$numbon.'');
                $c++;
            }

            if(in_array(''.$pliasse.'',$intervalle)){

                $table_3 = 'approvisionnement_bon_detail';

                $id_name_3 = 'pliasse';

                $id_3 = $intervalle[1] ;

                $detail_appro_infos  = $all_model->get_table_where($table_3, $id_name_3, $id_3) ;

                if(!empty($detail_appro_infos)){

                    $new_qte_sortie = $detail_appro_infos[0]->qtesortie + $qte_sortie ;

                    $new_qte_restant = $detail_appro_infos[0]->qtetypbon - $new_qte_sortie ;

                    if($new_qte_restant < 0){
                        echo '<input type="hidden" id="status_save" value="erreur">
                            <input type="hidden" id="message_save" value="La quantité de bon '.$qte_sortie.' que vous voulez faire sortir est trop élévée. Aucune sortie de bon n\'est donc possible.">
                            ';
                        exit();
                    }
                }
            }
        }

        $codesortie = generer_code_sortie_bon('gestionbon', 'codesortie', 'D', 7) ;

        //$codesortie = 'D0214FVK';

        $intervalle = array();
        $c = 1;

        for($b=$pliasse;$b<=$dliasse;$b++) {
            $numbon = substr('0000000'.$b , -7 );
            $intervalle = $intervalle + array($c =>''.$numbon.'');
            $c++;
        }

        foreach ($intervalle as $key => $value) {
            $numbon = substr('0000000'.$value , -7 );
            $test_presence = $all_model->get_table_where('tdetailbon','numbon',$numbon);

            if(!empty($test_presence[0])){
                echo '<input type="hidden" id="status_save" value="erreur">
                     <input type="hidden" id="message_save" value="D&eacute;sol&eacute; ! Au moins un num&eacute;ro de bon dans l\'intervalle de bons '.$pliasse.' - '.$dliasse.' a &eacute;t&eacute; d&eacute;j&agrave; attribu&eacute;.">
                    ';
                exit();
            }
        }


        $table_1 = 'gestionbon';
        $table_2 = 'tdetailbon';

        $data_1 = array('codesortie' => $codesortie,
                        'matricule' => $matricule,
                        'dateremise' => $dateremise,
                        'codpresta' => $codePrestataire,
                        'bonutilise' => 0,
                        'bonannuler' => 0,
                        'cotypbon' => $type_bon,
                        'qtitesortie' => $qte_sortie,
                        'nomporteur' => $nomporteur,
                        'cible' => 0,
                        'pliasse' => $pliasse,
                        'dliasse' => $dliasse,
                        'codeservice' => 0
                    );

        $query_1 = $all_model->add_ligne_with_return_id($table_1, $data_1);
        $table_stock='presta';
        $id_stock='codpresta';
        $stock=$all_model->get_stockbon($codePrestataire);

        if(!empty($stock[0])){
            $stock=$stock[0]->stockbon;
        }else{
            $stock=0;
        }

        $stock=$stock+$qte_sortie;
        $data_stock = array('stockbon' => $stock);

        $query = $all_model->update_ligne($table_stock, $data_stock,$id_stock,$codePrestataire);

        for($b=$pliasse;$b<=$dliasse;$b++) {
            $numbon = substr('0000000'.$b , -7 );
            $data_2 = array('codesortie' => $codesortie,'numbon' => $numbon,'dateremise' => $dateremise);
            $query_2 = $all_model->add_ligne_with_return_id($table_2, $data_2);
        }

        foreach($detail as $key => $value) {
            $intervalle = array();
            $c = 1;

            for($b=$value->pliasse;$b<=$value->dliasse;$b++) {
                $numbon = substr('0000000'.$b , -7 );
                $intervalle = $intervalle + array($c =>''.$numbon.'');
                $c++;
            }

            if(in_array(''.$pliasse.'',$intervalle)){

                $table_3 = 'approvisionnement_bon_detail';

                $id_name_3 = 'pliasse';

                $id_3 = $intervalle[1] ;

                $detail_appro_infos  = $all_model->get_table_where($table_3, $id_name_3, $id_3) ;

                if(!empty($detail_appro_infos)){
                    $new_qte_sortie = $detail_appro_infos[0]->qtesortie + $qte_sortie ;
                    $new_qte_restant = $detail_appro_infos[0]->qtetypbon - $new_qte_sortie ;
                }

                $data_3 = array('qtesortie' => $new_qte_sortie,'qterestant' => $new_qte_restant);
                $query = $all_model->update_ligne($table_3, $data_3, $id_name_3, $id_3);
            }
        }

        // Migration du prestataire à la gestion chronologique des bons de consulation

        if($migration_newgestion == 'oui'){
            $id_name_4 = 'codpresta';
            $table_4 = 'presta';
            $id_4 = $codePrestataire;
            $date_jour = date('Y-m-d') ;

            $data_4 = array('new_gestion' => 1, 'date_new_gestion' => $date_jour);
            $query = $all_model->update_ligne($table_4, $data_4, $id_name_4, $id_4);
        }


        if($query_1 > 0){

            echo '<input type="hidden" id="status_save" value="success">
                <input type="hidden" id="message_save" value="La sortie a été effectuée avec succès.">
                <input type="hidden" id="code_sortie" value="'.$codesortie.'">
                ';
            exit();
        }

    }

    public function impression_quittance_distribution_bon($codesortie)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $page_data = [];
        $page_data['stk0'] = 0;

        $infos_gestionbon = $all_model->get_table_where('gestionbon','codesortie',$codesortie);
        if(empty($infos_gestionbon) || !isset($infos_gestionbon[0])){
            echo '<input type="hidden" id="status" value="erreur">
                 <input type="hidden" id="message" value="Aucune sortie de bon trouvée pour ce code.">
                ';
            exit();
        }

        $gestionbon = $infos_gestionbon[0];
        $infos_prestataire = $all_model->get_table_where('presta','codpresta',$gestionbon->codpresta);
        if(empty($infos_prestataire) || !isset($infos_prestataire[0])){
            echo '<input type="hidden" id="status" value="erreur">
                 <input type="hidden" id="message" value="Prestataire introuvable pour cette sortie de bon.">
                ';
            exit();
        }

        $prestataire = $infos_prestataire[0];
        $new_gestion = $prestataire->new_gestion ;
        $gestion_par_service = $prestataire->gestion_par_service ;
        $date_new_gestion = $prestataire->date_new_gestion ;

        $page_data['codesortie'] = $gestionbon->codesortie ;
        $page_data['nomcomp'] = $gestionbon->codesortie ;
        $page_data['dateRemise'] = $gestionbon->dateremise ;
        $page_data['nomprestataire'] = $prestataire->nompresta ;
        $page_data['pLiass'] = $gestionbon->pliasse ;
        $page_data['dLiass'] = $gestionbon->dliasse ;
        $page_data['nombrBon'] = $gestionbon->qtitesortie ;
        $page_data['nomcomp'] = session()->get('userdata')['user_name'];

        if($new_gestion == 1){

            $libelleservice = '';

            if($gestion_par_service  == 0){
                $retour_infos  = $admin_model->get_simple_gestion_bon($infos_gestionbon[0]->codpresta,$date_new_gestion);
                $i=0;
            }

                $qteStock = 0 ;

                $qteUtilise = 0 ;

                $qteAnnule = 0 ;

                $stock = '';

                $stock2 = '';

                foreach ($retour_infos as $value)
                {
                    $rowBonUtilise  = $admin_model->get_bon_utilise($value->pliasse,$value->dliasse);

                    $rowSeuilBon  = $admin_model->get_seuil_bon($value->cotypbon);

                    $qteBonRestant = $value->qtitesortie - $rowBonUtilise[0]->nbreDeBon ;

                    $qteStock = $qteStock + $qteBonRestant ;

                    $rowBNonannule  = $admin_model->get_bon_non_annule($value->pliasse,$value->dliasse);

                    $qteUtilise = $qteUtilise + $rowBNonannule[0]->nbrebon ;

                    $rowBannule  = $admin_model->get_bon_annule($value->pliasse,$value->dliasse);

                    $qteAnnule = $qteAnnule + $rowBannule[0]->nbrebon ;

                    $rowDernierBonUtilise  = $admin_model->get_dernier_bon($value->pliasse,$value->dliasse);

                    if(empty($rowDernierBonUtilise[0]) || ($rowDernierBonUtilise[0] == NULL) || (!isset($rowDernierBonUtilise[0]->maxbon)))
                    {
                        $NouveauBon = $value->pliasse ;
                    }
                    else
                    {
                        $lastMaxBon = $rowDernierBonUtilise[0]->maxbon;
                        if(!is_numeric($lastMaxBon)){
                            $NouveauBon = $value->pliasse ;
                        }else{
                            $NouveauBon = ((int)$lastMaxBon) + 1 ;
                        }
                    }

                    $i++;

                    $qteBonSortie = $value->qtitesortie;
                }

                    $nbreBonUtilise = $qteUtilise ;

                    $nbreBonAnnule = $qteAnnule ;

                    $page_data['stk0'] = $resteStock = $qteStock;

            }

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/impressions/etat_quittance_distribution_bon', $page_data);
        return $pdf->stream('Quittance de distribution des bons.pdf');
    }

    public function save_commande_bons(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $fournisseurbon = $req->input('fournisseurbon');
        $codecmde = $req->input('codecmde');
        $datecmde = $req->input('datecmde');
        $codeTypeBonEtQte = $req->input('codeTypeBonEtQte');
        $choix = $req->input('choix');

        if($choix == 'save'){

            $table_1 = 'commandebon';

            $data_1 = array('codecmde' => $codecmde,'datecmde' => $datecmde,'etat' => 0,'numfrs' => $fournisseurbon);

            $query_1 = $all_model->add_ligne_with_return_id($table_1, $data_1);

            foreach($codeTypeBonEtQte as $value) {
                $table_2 = 'detail_commande_bon';

                $codeTypeBonEtQte = explode("|", $value);
                $codtypbon = $codeTypeBonEtQte[0] ;
                $qtecmde = $codeTypeBonEtQte[1] ;

                $data_2 = array('codecmde' => $codecmde,'codtypbon' => $codtypbon,'qtetypbon' => $qtecmde,'qterestant' => $qtecmde);

                $query_2 = $all_model->add_ligne($table_2, $data_2);
            }

            if(($query_1 == 0) && ($query_2 == 0)){
                echo '<input type="hidden" id="status_save" value="success">
                    <input type="hidden" id="message_save" value="La commande a été enrégistrée avec succès.">
                    ';
                exit();
            }else{
                echo '<input type="hidden" id="status_save" value="erreur">
                    <input type="hidden" id="message_save" value="L\'enrégistrement a échoué, veuillez reprendre l\'enrégistrement SVP.">
                    ';
                exit();
            }
        }else{
            $table_1 = 'commandebon';
            $table_2 = 'detail_commande_bon';
            $id_name_1 = 'codecmde';
            $data_1 = array('codecmde' => $codecmde,'datecmde' => $datecmde,'etat' => 0,'numfrs' => $fournisseurbon);

            $query_1 = $all_model->update_ligne($table_1, $data_1, $id_name_1, $codecmde);

            $all_model->delete_lignes($table_2, $id_name_1, $codecmde);

            foreach($codeTypeBonEtQte as $value) {
                $table_2 = 'detail_commande_bon';

                $codeTypeBonEtQte = explode("|", $value);
                $codtypbon = $codeTypeBonEtQte[0] ;
                $qtecmde = $codeTypeBonEtQte[1] ;

                $data_2 = array('codecmde' => $codecmde,'codtypbon' => $codtypbon,'qtetypbon' => $qtecmde,'qterestant' => $qtecmde);

                $query_2 = $all_model->add_ligne($table_2, $data_2);
            }


            echo '<input type="hidden" id="status_save" value="success">
                    <input type="hidden" id="message_save" value="La commande a été modifiée avec succès.">
                    ';
            exit();

        }
    }

    public function liste_commande_bons(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $infos_commande = $all_model->get_table('commandebon');

        if(!empty($infos_commande)){
            $page_data['infos_commande'] = $infos_commande ;
        }else{
            $page_data['infos_commande'] = [] ;
        }

        return view('ajax/_siege/gestion_bons/liste_commande_bons', $page_data);

    }

    public function impression_bon_de_commande($codecmde)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();
        $page_data['nom_fournisseur'] = '' ;
        $page_data['infos_commande'] = [];
        $page_data['infos_detail_commande'] = [];

        $commande_bon = $all_model->get_table_where('commandebon', 'codecmde', $codecmde);

        if(!empty($commande_bon)){
            $nom_fournisseur = $all_model->get_field_by_id('fournisseurbon', 'nomfrs', 'numfrs', $commande_bon[0]->numfrs);
            $page_data['nom_fournisseur'] = $nom_fournisseur ;

            $page_data['infos_commande'] = $commande_bon ;

            $detail_commande = $all_model->get_table_where('detail_commande_bon', 'codecmde', $codecmde);

            if(!empty($detail_commande)){
                $page_data['infos_detail_commande'] = $detail_commande ;
            }
        }

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/impressions/etat_bon_de_commande', $page_data);
        return $pdf->stream('Bon de commande.pdf');
    }

    public function suppression_commande_bon(Request $request)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $codecmde = $request->input('codecmde') ?? "";

        $infos_commande_bon = $all_model->get_table_where('commandebon', 'codecmde', $codecmde);

        $table_1 = 'commandebon';
        $table_2 = 'detail_commande_bon';
        $id_name_1 = 'codecmde';

        if(!empty($infos_commande_bon[0])){

            $all_model->delete_lignes($table_1, $id_name_1, $codecmde) ;

            $all_model->delete_lignes($table_2, $id_name_1, $codecmde) ;

            echo '<input type="hidden" id="status" value="success">
                 <input type="hidden" id="message" value="La commande a été supprimée avec succès.">
                ';
            exit();
        }else{
            echo '<input type="hidden" id="status" value="erreur">
                 <input type="hidden" id="message" value="La commande que vous voulez supprimer n\'existe pas dans le système.">
                ';
            exit();
        }
    }

    public function save_livraison_bons(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $codecmde = $req->input('commandebon');
        $date_livraison = $req->input('date_livraison');
        $codeTypeBonEtQte = $req->input('codeTypeBonEtQte');
        $choix = $req->input('choix');

        if($choix == 'save'){

            $max_code = $all_model->get_max_id('livraisonbon', 'code');

            // Generation du code de livraison robuste même si la table est vide
            if(!empty($max_code)){
                $MaxCodeLivraison = $max_code;
                $decoupCod = substr($MaxCodeLivraison, 3, 5);
                $codeNumSuiv = ((int)$decoupCod) + 1;
                while(strlen($codeNumSuiv) < 5)
                {
                    $codeNumSuiv = '0'.$codeNumSuiv;
                }
                $codeLivraison = 'LIV'.$codeNumSuiv;
            }else{
                $codeLivraison = 'LIV00001';
            }

            $table_1 = 'livraisonbon';

            $user = session()->get('userdata')['user_name'];

            if(!empty($codeTypeBonEtQte)){
                // Validations serveur de base
                if(empty($codecmde) || empty($date_livraison)){
                    echo '<input type="hidden" id="status_save" value="erreur">
                        <input type="hidden" id="message_save" value="Veuillez sélectionner la commande et renseigner la date de livraison.">';
                    exit();
                }

                // Charger les détails de la commande pour contrôler le reste à livrer
                $details_commande = $all_model->get_table_where('detail_commande_bon', 'codecmde', $codecmde);

                // Validation par ligne (avec possibilité d'ajuster les quantités pour éviter les blocages)
                foreach($codeTypeBonEtQte as $k => $ligne) {
                    $parts = explode("|", $ligne);
                    if(count($parts) < 4){
                        echo '<input type="hidden" id="status_save" value="erreur">'
                            . '<input type="hidden" id="message_save" value="Une ligne de livraison est invalide. Veuillez la reprendre.">';
                        exit();
                    }

                    $codtypbon = $parts[0];
                    $qtelivre = (int)$parts[1];
                    $pliasse = trim($parts[2]);
                    $dliasse = trim($parts[3]);

                    $infos_typebon = $all_model->get_table_where('typebon','codtypbon',$codtypbon);
                    if(empty($infos_typebon[0])){
                        echo '<input type="hidden" id="status_save" value="erreur">'
                            . '<input type="hidden" id="message_save" value="Type de bon inconnu pour une ligne de livraison.">';
                        exit();
                    }
                    $libelleType = trim($infos_typebon[0]->LIBTYPBON);
                    $nbreChiffres = (int)($infos_typebon[0]->nbre_de_chiffre ?? 0);

                    if($qtelivre <= 0){
                        echo '<input type="hidden" id="status_save" value="erreur">'
                            . '<input type="hidden" id="message_save" value="Veuillez renseigner la quantité de bons ' . htmlspecialchars($libelleType, ENT_QUOTES, 'UTF-8') . ' livrés.">';
                        exit();
                    }

                    // Contrôle du reste à livrer si disponible: plafonner au reste au lieu de bloquer
                    if(!empty($details_commande)){
                        foreach($details_commande as $dc){
                            if((string)$dc->codtypbon === (string)$codtypbon){
                                $restePossible = (int)$dc->qterestant;
                                if($qtelivre > $restePossible){
                                    $qtelivre = $restePossible;
                                }
                                break;
                            }
                        }
                    }

                    // Règles liasses: obligatoires uniquement si le type est numéroté
                    // Exceptions d'exemption: front a envoyé '0|0', règle métier (nbre_de_chiffre < 0) ou libellé explicitement exempté
                    $frontIndiqueBloque = ($pliasse === '0' && $dliasse === '0');
                    $libTmp = strtoupper(str_replace(["’", "`"], "'", $libelleType));
                    $blockedLibs = ["FICHE D'ADHESION", "ENVELOPPE A4", "ENVELOPPE A6"];
                    $isBlockedByLib = in_array($libTmp, $blockedLibs, true);
                    // Nouvelle règle: on désactive/ignore les liasses uniquement si nbre_de_chiffre < 0, pas si = 0
                    $skipLiasse = $frontIndiqueBloque || $isBlockedByLib || ($nbreChiffres < 0);

                    if($skipLiasse){
                        // Normaliser à 0 pour stockage cohérent
                        $pliasse = '0';
                        $dliasse = '0';
                    }

                    if($nbreChiffres >= 0 && !$skipLiasse){
                        if($pliasse === '' || $dliasse === ''){
                            echo '<input type="hidden" id="status_save" value="erreur">'
                                . '<input type="hidden" id="message_save" value="Veuillez renseigner les numéros de liasse pour les bons ' . htmlspecialchars($libelleType, ENT_QUOTES, 'UTF-8') . '.">';
                            exit();
                        }
                        if(!(ctype_digit($pliasse) && ctype_digit($dliasse))){
                            echo '<input type="hidden" id="status_save" value="erreur">'
                                . '<input type="hidden" id="message_save" value="Les numéros de liasse pour les bons ' . htmlspecialchars($libelleType, ENT_QUOTES, 'UTF-8') . ' doivent être numériques.">';
                            exit();
                        }
                        $pli = (int)$pliasse; $dli = (int)$dliasse;
                        if($pli >= $dli){
                            echo '<input type="hidden" id="status_save" value="erreur">'
                                . '<input type="hidden" id="message_save" value="Le premier numéro de liasse des bons ' . htmlspecialchars($libelleType, ENT_QUOTES, 'UTF-8') . ' ne doit pas être supérieur ou égal au dernier.">';
                            exit();
                        }
                        if((($pli + $qtelivre) - 1) !== $dli){
                            // Ajuster automatiquement le dernier numéro de liasse pour correspondre à la quantité livrée plafonnée
                            $dli = ($pli + $qtelivre) - 1;
                            $dliasse = (string)$dli;
                        }
                    }

                    // Réécrire la ligne éventuellement ajustée pour qu'elle soit prise en compte plus loin dans le traitement
                    $parts[1] = (string)$qtelivre;
                    $parts[2] = $pliasse;
                    $parts[3] = $dliasse;
                    $codeTypeBonEtQte[$k] = implode('|', $parts);
                }

                $data_1 = array('code' => $codeLivraison,'datelivr' => $date_livraison,'codecmde' => $codecmde);

                $query_1 = $all_model->add_ligne($table_1, $data_1);

                $query_reste = 0 ;
                $n = 1 ;

                foreach($codeTypeBonEtQte as $value) {
                    $table_2 = 'detail_livraison_bon';

                    $table_3 = 'mvt_stk_bons';

                    $table_4 = 'detail_commande_bon';

                    $id = $value ;

                    $parts = explode("|", $value);
                    $codtypbon = $parts[0] ;

                    $qtelivre = $parts[1];

                    $pliasse = $parts[2];

                    $dliasse = $parts[3];

                    $data_2 = array('code' => $codeLivraison,'codtypbon' => $codtypbon,'pliasse' => $pliasse,'dliasse' => $dliasse,'qte_type_bon' => $qtelivre);

                    $query_2 = $all_model->add_ligne($table_2, $data_2);

                    $reserve = $all_model->get_table_where($table_3, 'codetypebon',$codtypbon);

                    // Mise à jour/initialisation du stock global de bons
                    if(!empty($reserve[0])){
                        $reserveavant = (int)$reserve[0]->reserveapres;
                        $reserveapres = $reserveavant + (int)$qtelivre;
                        $qte = (int)$reserve[0]->qte + (int)$qtelivre;

                        $id_name_3 = 'codetypebon';
                        $id_value = $codtypbon ;

                        $data_3 = array('codetypemvt' => 1,'qte' => $qte,'reserveavant' => $reserveavant,'reserveapres' => $reserveapres,'date_mvt' => date('Y-m-d'),'coduser' =>$user);
                        $query_3 = $all_model->update_ligne($table_3, $data_3, $id_name_3, $id_value);
                    }else{
                        // Si aucune ligne n'existe encore pour ce type de bon, on l'initialise
                        $data_3 = array(
                            'codetypebon' => $codtypbon,
                            'codetypemvt' => 1,
                            'qte' => (int)$qtelivre,
                            'reserveavant' => 0,
                            'reserveapres' => (int)$qtelivre,
                            'date_mvt' => date('Y-m-d'),
                            'coduser' => $user
                        );
                        $query_3 = $all_model->add_ligne($table_3, $data_3);
                    }

                    $query_qterestant = $all_model->maj_detail_commande($codecmde,$codtypbon,$qtelivre);

                    $query_reste = $query_reste + $query_qterestant ;

                    $n++;
                }


                if($query_reste == 0){
                    $all_model->maj_commandebon($codecmde,$date_livraison);
                }
                // Compatibilité: succès si les insertions n'ont pas échoué (true/null/int) et aucune erreur bloquante détectée
                $successInsert = ($query_1 !== false) && ($query_2 !== false);
                if($successInsert){
                    echo '<input type="hidden" id="status_save" value="success">
                        <input type="hidden" id="message_save" value="La livraison a été enrégistrée avec succès.">
                        ';
                    exit();
                }else{
                    echo '<input type="hidden" id="status_save" value="erreur">
                        <input type="hidden" id="message_save" value="L\'enrégistrement a échoué, veuillez le reprendre SVP.">
                        ';
                    exit();
                }
            }else{
                echo '<input type="hidden" id="status_save" value="erreur">
                        <input type="hidden" id="message_save" value="Veuillez renseigner les informations relatives à la livraison SVP.">
                        ';
                    exit();
            }


        }else{


        }
    }

    public function save_approvision_site(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $codsite = $req->input('codsite');
        $date_approvision = $req->input('date_approvision');
        $qtetotale = $req->input('qtetotale');
        $codeTypeBonEtQte = $req->input('codeTypeBonEtQte');

        // GENERER UN CODE DE SORTIE POUR LES SITES QUI N'ONT PAS L'APPLICATION DE DISTRIBUTION DES BONS

        if(($codsite != 1)&&($codsite != 2)&&($codsite != 3)){
            //SCRIPT DE GENERATION DU CODE DE SORTIE ***
                do {

                $annee=date("Y");//recuperation de l'année
                $arr2 = str_split($annee, 2);
                $fin=$arr2[1];//recuperation des 2 derniers caractere de l'année
                $random_chars="";
                $characters = array(
                                    "A","B","C","D","E","F","G","H","J","K","L","M",
                                    "N","P","Q","R","S","T","U","V","W","X","Y","Z",
                                    "1","2","3","4","5","6","7","8","9");
                $keys = array();
                while(count($keys) < 7) {
                    $x = mt_rand(0, count($characters)-1);
                    if(!in_array($x, $keys)) {
                        $keys[] = $x;
                    }
                }

                foreach($keys as $key){
                    $random_chars .= $characters[$key];
                }

                $codesortie = 'D'.$random_chars.$fin;

                $nbr_res = $all_model->get_table_where('gestionbon','codesortie',$codesortie);

                }while($nbr_res);
        }

        $max_code = $all_model->get_max_id('approvisionnement_bon', 'code_appro');

        if(!empty($max_code)){
            $MaxCodeApprovision = $max_code;
            //GENERATION DU CODE DE LIVRAISON
            $decoupCod = substr($MaxCodeApprovision, 3, 5);
            $codeNumSuiv = $decoupCod+1;
            while(strlen($codeNumSuiv) < 5){
                $codeNumSuiv = '0'.$codeNumSuiv;
            }
            $codeApprovision = 'APP'.$codeNumSuiv;
        }else{
            $codeApprovision = 'APP'.'00001';
        }

        // Verification des quantités

        foreach($codeTypeBonEtQte as $value)
        {
            $table_2 = 'approvisionnement_bon_detail';

            $id = $value ;

            $codeTypeBonEtQtes = explode("|", $value);
            $codtypbon = $codeTypeBonEtQtes[0] ;

            $qtecmde = $codeTypeBonEtQtes[1];

            $pliasse = $codeTypeBonEtQtes[2];

            $dliasse = $codeTypeBonEtQtes[3];

            $table_3 = 'mvt_stk_bons';

            $reserve_bon = $all_model->get_table_where($table_3, 'codetypebon',$codtypbon);

            if(!empty($reserve_bon[0])){

                if($reserve_bon[0]->reserveapres < $qtecmde){

                    $infos_typebon_label = $all_model->get_table_where('typebon','codtypbon',$codtypbon);
                    $libelle = !empty($infos_typebon_label[0]) ? strtolower(trim($infos_typebon_label[0]->LIBTYPBON)) : 'inconnu';

                    echo '<input type="hidden" id="status_save" value="erreur">
                        <input type="hidden" id="message_save" value="D&eacute;sol&eacute; ! La quantité de bons '.$libelle.' que vous voulez faire sortir est supérieur à la quantité actuelle du stock de bons '.$libelle.'.">
                        ';
                    exit();
                }
            }
        }

        $table_1 = 'approvisionnement_bon';

        $data_1 = array('code_appro' => $codeApprovision,'codsite' => $codsite,'qte_bon' => $qtetotale,'date_appro' => $date_approvision);

        $query_1 = $all_model->add_ligne($table_1, $data_1);

        $n = 0 ;

		foreach ($codeTypeBonEtQte as $produit_value)
        {
            $table_2 = 'approvisionnement_bon_detail';

			$id = $produit_value ;

            $codeTypeBonEtQteLiasse = explode("|", $produit_value);
            $codtypbon = $codeTypeBonEtQteLiasse[0] ;

            $qtecmde = $codeTypeBonEtQteLiasse[1];

            $pliasse = $codeTypeBonEtQteLiasse[2];

            $dliasse = $codeTypeBonEtQteLiasse[3];

            $infos_typebon = $all_model->get_table_where('typebon','codtypbon',$codtypbon);

            $pliasse_saisi = "" . $pliasse ;

            while(strlen($pliasse_saisi) < $infos_typebon[0]->nbre_de_chiffre)
            {
                $pliasse_saisi = "0" . $pliasse_saisi;
            }

            $pliasse = $pliasse_saisi ;

            $dliasse_saisi = "" . $dliasse ;

            while(strlen($dliasse_saisi) < $infos_typebon[0]->nbre_de_chiffre)
            {
                $dliasse_saisi = "0" . $dliasse_saisi;
            }

            $dliasse = $dliasse_saisi ;

            $approvision = $all_model->get_table('approvisionnement_bon_detail');

            if(!empty($approvision)){

				foreach ($approvision as $approvision_value)
                {
                    $intervalle = array();
                    $qte_c = 1;
					for ($b=$approvision_value->pliasse;$b<=$approvision_value->dliasse;$b++) {
                        $intervalle = $intervalle + array($qte_c =>''.$b.'');
                        $qte_c++;
                    }

                    for($a=$pliasse;$a<=$dliasse;$a++){

                        if(in_array(''.$a.'',$intervalle)){

                            $infos_typebon_label = $all_model->get_table_where('typebon','codtypbon',$codtypbon);
                            $libelle = !empty($infos_typebon_label[0]) ? strtolower(trim($infos_typebon_label[0]->LIBTYPBON)) : 'inconnu';

                            echo '<input type="hidden" id="status_save" value="erreur">
                                <input type="hidden" id="message_save" value="D&eacute;sol&eacute; ! Au moins un num&eacute;ro de bon dans l\'intervalle de bons '.$libelle.' a &eacute;t&eacute; d&eacute;j&agrave; attribu&eacute; à un site de distribution.">
                                ';
                            exit();
                        }
                    }
                }
            }

            $data_2 = array('code_appro' => $codeApprovision,'codtypbon' => $codtypbon,'qtetypbon' => $qtecmde,'qterestant' => $qtecmde,'pliasse' => $pliasse,'dliasse' => $dliasse);

            $query_2 = $all_model->add_ligne_with_return_id($table_2, $data_2);

            // Mise a jour de la table mvt_stk_bons

            $user = session()->get('userdata')['user_name'];

            $table_3 = 'mvt_stk_bons';

            $reserve = $all_model->get_table_where($table_3, 'codetypebon',$codtypbon);

            if(!empty($reserve[0])){

                $reserveapres = $reserve[0]->reserveapres - $qtecmde ;
                $reserveavant = $reserve[0]->reserveapres ;
                $qte = $reserve[0]->qte - $qtecmde ;
                $id_name_3 = 'codetypebon';

                $id_value = $codtypbon ;

                $data_3 = array('codetypemvt' => 2,'qte' => $qte,'reserveavant' => $reserveavant,'reserveapres' => $reserveapres,'date_mvt' => date('Y-m-d'),'coduser' =>$user);
                $query_3 = $all_model->update_ligne($table_3, $data_3, $id_name_3, $id_value);
            }

            // ENREGISTRER LES BONS DANS LES DEUX TABLES DE LA DISTRIBUTION DE BONS (gestionbon et tdetailbon) POUR LES SITES QUI N'ONT PAS L'APPLICATION DE DISTRIBUTION DES BONS.
            if(($codsite != 1)&&($codsite != 2)&&($codsite != 3)){

                $intervalle = array();
                $c = 1;

                for($b=$pliasse;$b<=$dliasse;$b++) {
                    $intervalle = $intervalle + array($c =>''.$b.'');
                    $c++;
                }

                foreach ($intervalle as $key => $value) {
                    $test_presence = $all_model->get_table_where('tdetailbon','numbon',$value);

                    if(!empty($test_presence[0])){
                        echo '<input type="hidden" id="status_save" value="erreur">
                                <input type="hidden" id="message_save" value="D&eacute;sol&eacute; ! Au moins un num&eacute;ro de bon dans l\'intervalle de bons '.$pliasse.' - '.$dliasse.' a &eacute;t&eacute; d&eacute;j&agrave; attribu&eacute;.">
                                ';
                        exit();
                    }
                }

                $table_1 = 'gestionbon';

                $table_2 = 'tdetailbon';

                $dateremise = date('Y-m-d');

                $infos_site = $all_model->get_table_where('site','codsite',$codsite);

                $data_1 = array('codesortie' => $codesortie,
                                'dateremise' => $dateremise,
                                'bonutilise' => 0,
                                'bonannuler' => 0,
                                'cotypbon' => $codtypbon,
                                'codsit' => $codsite,
                                'qtitesortie' => $c-1,
                                'nomporteur' => $infos_site['nomagent'],
                                'cible' => 0,
                                'pliasse' => $pliasse,
                                'dliasse' => $dliasse,
                                'codeservice' => 0
                            );

                $query_1 = $all_model->add_ligne_with_return_id($table_1, $data_1);

                for($b=$pliasse;$b<=$dliasse;$b++) {
                    //Mettre le numéro de bon sur 7 caractères

                    while(strlen($b) < 7)
                    {
                        $b = '0'.$b;
                    }

                    $data_2 = array('codesortie' => $codesortie,'numbon' => $b,'dateremise' => $dateremise);

                    $query_2 = $all_model->add_ligne_with_return_id($table_2, $data_2);
                }
            }

            $n++;
        }

        if($query_2 > 0){
            echo '<input type="hidden" id="status_save" value="success">
            <input type="hidden" id="message_save" value="Enrégistrement effectué avec succès.">
            ';
            exit();
        }
    }

    public function afficher_infos_visualisation_bon(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $profilConnecte = $req->input('profilConnecte');
        $codePrestataire = $req->input('codePrestataire');
        $matricule = $req->input('matricule');
        $choix_effectue = $req->input('critere_affichage');
        $numeroBon = $req->input('numeroBon');

        $user_profil_id = session()->get('userdata')['user_profil'];

        if($choix_effectue == 'distribution_prestataire'){
	        $infos_du_presta = $all_model->get_table_where('presta','codpresta',$codePrestataire);
            $situation_sortie = $admin_model->get_situation_sortie_presta($codePrestataire);

            $page_data['datas'] = $situation_sortie ;
	    }

        if($choix_effectue == 'distribution_assure'){
            // contrôle de l'assuré
            $infos_check = check_assure($matricule,'distribution_bon');
            $situation_sortie = $admin_model->get_situation_sortie_mat($matricule);

            $page_data['datas'] = $situation_sortie ;

	    }

        if($choix_effectue == 'visualisation_numero_bon'){

            $numeroBon = formaterUnNumeroDeBon($numeroBon);

            $situation_sortie = $admin_model->get_trace_gestionbon($numeroBon);

if(empty($situation_sortie) || !isset($situation_sortie[0]->numbon)) // SI LE BON N'EST PAS TRACE DANS LE SYSTEME PAR LA GESTION DES BONS
            {
                echo '<input type="hidden" id="status" value="erreur">
                 <input type="hidden" id="message" value="Ce bon que vous avez saisi est inexistant dans le réseau.">
                ';
            }else{
                $page_data['datas'] = $situation_sortie ;
            }
	    }

        if(empty($situation_sortie)){
            echo '<input type="hidden" id="status" value="erreur">
                 <input type="hidden" id="message" value="Il n\'existe aucune sortie pour le critère renseigné.">
                ';
        }else{
            $page_data['choix_effectue'] = $choix_effectue ;

            echo '<input type="hidden" id="status" value="success">
                <input type="hidden" id="message" value="Veuillez trouver dans le tableau ci-dessous les informations concernant la sortie.">
                    ';

            return view('ajax/_siege/gestion_bons/liste_des_sorties_bons', $page_data);
        }


    }

    public function suppression_sortie_bon(Request $request)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $codesortie = $request->input('codesortie') ?? "";

        $infos_sortie_bon = $all_model->get_table_where('gestionbon', 'codesortie', $codesortie);
        if(empty($infos_sortie_bon)){
            echo '<input type="hidden" id="status" value="erreur">
                 <input type="hidden" id="message" value="La sortie de bon demandée est introuvable.">
                ';
            exit();
        }

        $infos_utilisation_bon = $all_model->get_utilisation_bon($infos_sortie_bon[0]->pliasse, $infos_sortie_bon[0]->dliasse);

        $table_1 = 'gestionbon';
        $table_2 = 'tdetailbon';
        $id_name_1 = 'codesortie';

        if(empty($infos_utilisation_bon)){

            $all_model->delete_lignes($table_1, $id_name_1, $codesortie) ;

            $all_model->delete_lignes($table_2, $id_name_1, $codesortie) ;

            echo '<input type="hidden" id="status" value="success">
                 <input type="hidden" id="message" value="La sortie a été supprimée avec succès.">
                ';
            exit();
        }else{
            echo '<input type="hidden" id="status" value="erreur">
                 <input type="hidden" id="message" value="Impossible de supprimer cette sortie. Il y a au moins un bon de l\'intervalle qui a déjà été utilisé dans le réseau.">
                ';
            exit();
        }
    }
}
