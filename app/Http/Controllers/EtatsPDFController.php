<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\All_model;
use App\Models\admin_model;
use PDF;

class EtatsPDFController extends Controller
{
    public function visu_etat_cartes_editees(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $date_debut = $req->input('date_debut');
        $date_fin = $req->input('date_fin');

        if(strtotime($date_debut) > strtotime(date('Y-m-d'))){
            echo '<input type="hidden" id="status" value="erreur">
                  <input type="hidden" id="message" value="La date de début ne doit pas être supérieure à celle du jour.">
                ';
            exit();
        }

        if(strtotime($date_fin) > strtotime(date('Y-m-d'))){
            echo '<input type="hidden" id="status" value="erreur">
                  <input type="hidden" id="message" value="La date de fin ne doit pas être supérieure à celle du jour.">
                ';
            exit();
        }

        if(strtotime($date_debut) > strtotime($date_fin)){
            echo '<input type="hidden" id="status" value="erreur">
                  <input type="hidden" id="message" value="La date de début ne doit pas être supérieure à la date de fin.">
                ';
            exit();
        }

        $cartes_editees = $all_model->get_carte_edite_nombre($date_debut, $date_fin);

        if(empty($cartes_editees)){
            echo '<input type="hidden" id="status" value="erreur">
                  <input type="hidden" id="message" value="Aucune carte n\'a été imprimée durant la période renseignée.">
                ';
            exit();
        }else{
            echo '<input type="hidden" id="status" value="success">
                ';
            exit();

        }
    }

    public function impression_etat_cartes_editees($date_debut, $date_fin)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $page_data['cartes_editees'] = $all_model->get_carte_edite_nombre($date_debut, $date_fin);
        $page_data['date_debut']=$date_debut;
        $page_data['date_fin']=$date_fin;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/etats_en_pdf/etat_des_cartes_editees', $page_data);
        return $pdf->stream('Etat des cartes éditées.pdf');
    }

    public function visu_etat_detail_cartes_editees(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $date_debut = $req->input('date_debut');
        $date_fin = $req->input('date_fin');

        if(strtotime($date_debut) > strtotime(date('Y-m-d'))){
            echo '<input type="hidden" id="status" value="erreur">
                  <input type="hidden" id="message" value="La date de début ne doit pas être supérieure à celle du jour.">
                ';
            exit();
        }

        if(strtotime($date_fin) > strtotime(date('Y-m-d'))){
            echo '<input type="hidden" id="status" value="erreur">
                  <input type="hidden" id="message" value="La date de fin ne doit pas être supérieure à celle du jour.">
                ';
            exit();
        }

        if(strtotime($date_debut) > strtotime($date_fin)){
            echo '<input type="hidden" id="status" value="erreur">
                  <input type="hidden" id="message" value="La date de début ne doit pas être supérieure à la date de fin.">
                ';
            exit();
        }

        $cartes_editees = $all_model->get_carte_edite_nombre($date_debut, $date_fin);

        if(empty($cartes_editees)){
            echo '<input type="hidden" id="status" value="erreur">
                  <input type="hidden" id="message" value="Aucune carte n\'a été imprimée durant la période renseignée.">
                ';
            exit();
        }else{
            echo '<input type="hidden" id="status" value="success">
                ';
            exit();

        }
    }

    public function impression_etat_detail_cartes_editees($date_debut, $date_fin)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $page_data['cartes_editees'] = $all_model->get_carte_edite($date_debut, $date_fin);
        $page_data['date_debut']=$date_debut;
        $page_data['date_fin']=$date_fin;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/etats_en_pdf/etat_detail_des_cartes_editees', $page_data);
        return $pdf->stream('Etat détaillé des cartes éditées.pdf');
    }

    public function afficher_bordereau_edition_cartes(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $option = $req->input('option');
        $valeur_debut = $req->input('valeur_debut');
        $valeur_fin = $req->input('valeur_fin');

        $page_data['donnees'] = [];

        switch ($option) {
            case 'par_famille':
                $critere_affichage = 'par_famille';
                $famille_debut = $valeur_debut;
                $famille_fin = $valeur_fin;
                $donnees = $all_model->get_infos_cartes_a_imprimer($critere_affichage,['famille_debut' => $famille_debut,'famille_fin' => $famille_fin]);
                break;
            case 'par_police':
                $critere_affichage = 'par_police';
                $police = $valeur_debut;
                $donnees = $all_model->get_infos_cartes_a_imprimer($critere_affichage,['police' => $police]);
                break;
            case 'par_produit':
                $critere_affichage = 'par_produit';
                $produit = $valeur_debut;
                $donnees = $all_model->get_infos_cartes_a_imprimer($critere_affichage,['produit' => $produit]);
                break;
            case 'par_carte':
                $critere_affichage = 'par_carte';
                $carte_debut = $valeur_debut;
                $carte_fin = $valeur_fin;
                $donnees = $all_model->get_infos_cartes_a_imprimer($critere_affichage,['carte_debut' => $carte_debut,'carte_fin' => $carte_fin]);
                break;
            case 'par_matricule':
                $critere_affichage = 'par_matricule';
                $matricule_debut = $valeur_debut;
                $matricule_fin = $valeur_fin;
                $donnees = $all_model->get_infos_cartes_a_imprimer($critere_affichage,['matricule_debut' => $matricule_debut,'matricule_fin' => $matricule_fin]);
                break;
            default:
                # code...
                break;
        }

        if(empty($donnees)){
            echo '<input type="hidden" id="status" value="erreur">
                  <input type="hidden" id="message" value="Aucune carte à imprimer pour les critères renseignés.">
                ';
            exit();
        }else{
            echo '<input type="hidden" id="status" value="success">
                ';
            exit();
        }
    }

    public function impression_bordereau_edition_cartes($option, $valeur_debut, $valeur_fin)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $page_data['donnees'] = [];

        switch ($option) {
            case 'par_famille':
                $critere_affichage = 'par_famille';
                $famille_debut = $valeur_debut;
                $famille_fin = $valeur_fin;
                $donnees = $all_model->get_infos_cartes_a_imprimer($critere_affichage,['famille_debut' => $famille_debut,'famille_fin' => $famille_fin]);
                break;
            case 'par_police':
                $critere_affichage = 'par_police';
                $police = $valeur_debut;
                $donnees = $all_model->get_infos_cartes_a_imprimer($critere_affichage,['police' => $police]);
                break;
            case 'par_produit':
                $critere_affichage = 'par_produit';
                $produit = $valeur_debut;
                $donnees = $all_model->get_infos_cartes_a_imprimer($critere_affichage,['produit' => $produit]);
                break;
            case 'par_carte':
                $critere_affichage = 'par_carte';
                $carte_debut = $valeur_debut;
                $carte_fin = $valeur_fin;
                $donnees = $all_model->get_infos_cartes_a_imprimer($critere_affichage,['carte_debut' => $carte_debut,'carte_fin' => $carte_fin]);
                break;
            case 'par_matricule':
                $critere_affichage = 'par_matricule';
                $matricule_debut = $valeur_debut;
                $matricule_fin = $valeur_fin;
                $donnees = $all_model->get_infos_cartes_a_imprimer($critere_affichage,['matricule_debut' => $matricule_debut,'matricule_fin' => $matricule_fin]);
                break;
            default:
                # code...
                break;
        }

        $page_data['donnees'] = $donnees;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/etats_en_pdf/bordereau_edition_cartes', $page_data)->setPaper('a4', 'landscape');
        return $pdf->stream('Bordereau d\'édition des cartes.pdf');
    }
    
    public function afficher_liste_globale_assure(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $compagnie = $req->input('compagnie');
        $client = $req->input('client');
        $population = $req->input('population');

        $page_data['donnees'] = [];

        $donnees = $all_model->get_liste_globale_assure($compagnie,$client,$population);

        if(empty($donnees)){
            echo '<input type="hidden" id="status" value="erreur">
                  <input type="hidden" id="message" value="Aucune liste pour les critères renseignés.">
                ';
            exit();
        }else{
            echo '<input type="hidden" id="status" value="success">
                ';
            exit();
        }
    }

    public function impression_liste_globale_assure($compagnie, $client, $population)
    {
        ini_set('memory_limit', '2048M');
        $all_model = new All_model();
        $admin_model = new admin_model();

        $donnees = $all_model->get_liste_globale_assure($compagnie,$client,$population);

        $infos_compagnie = $all_model->get_table_where('compagnie','codcomp',$compagnie);
        $infos_client = $all_model->get_table_where('client','numcli',$client);

        $page_data['donnees'] = $donnees;
        $page_data['infos_compagnie'] = $infos_compagnie;
        $page_data['infos_client'] = $infos_client;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/etats_en_pdf/liste_globale_assures', $page_data)->setPaper('a4', 'landscape');
        return $pdf->stream('Liste globale des assurés.pdf');
    }
    
    public function afficher_etats_statistiques(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();
        $compagnie = 1 ;
        $critere_requette = $req->input('critere_requette');
        $client = $req->input('client');
        $numfam = $req->input('numfam');
        $presta = $req->input('presta');
        $codtypgar = $req->input('codtypgar');
        $codgaran = $req->input('codgaran');
        $codpat = $req->input('codpat');


        if($critere_requette != 22){
            $date_debut = $req->input('datedebut');
            $date_fin = $req->input('datefin');

            if(strtotime($date_debut) > strtotime(date('Y-m-d'))){
                echo '<input type="hidden" id="status" value="erreur">
                      <input type="hidden" id="message" value="La date de début ne doit pas être supérieure à celle du jour.">
                    ';
                exit();
            }

           /* if(strtotime($date_debut) > strtotime($date_fin)){
                echo '<input type="hidden" id="status" value="erreur">
                      <input type="hidden" id="message" value="La date de début ne doit pas être supérieure à la date de fin.">
                    ';
                exit();
            }*/

            $date_debut = str_replace('/', '-', $date_debut);
            $date_fin = str_replace('/', '-', $date_fin);
        }else{
            $date_debut = $req->input('datedebut');
            $date_fin = $req->input('datefin');

            if($date_debut > $date_fin){
                echo '<input type="hidden" id="status" value="erreur">
                      <input type="hidden" id="message" value="L\'année de début ne doit pas être supérieure à celle de fin.">
                    ';
                exit();
            }
        }

        echo '<input type="hidden" id="status" value="success">
            <input type="hidden" id="date_debut" value="'.$date_debut.'">
            <input type="hidden" id="date_fin" value="'.$date_fin.'">';
        exit();
    }

   public function impression_etats_statistiques($datedebut, $datefin, $codcomp, $client, $critere_requette, $matricule, $numfam, $presta, $codgaran, $codtypgar, $codpat)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();
        
        if($matricule){
            $numfam = ltrim(substr($matricule, 4, -2),'0');
        }

        $compagnie = 1 ;
        
       if($critere_requette != 22){
            $datedebut = str_replace('-', '/', $datedebut);
            $datefin = str_replace('-', '/', $datefin);
            $dated = $datedebut;
            $datef = $datefin;

            $datedebut  = date_en($dated);
            $datefin  = date_en($datef);
            $part=explode('/',$dated);
            $an = $part[2];
            $an1 = $part[2];
            $anf  = date("Y");

            $periodDeb1=substr($dated, -7);//periode de debut sous la forme MM/AAAA
            $periodDeb2=substr($datedebut,0, 7);//periode de debut sous la forme AAAA-MM
            $periodFin1=substr($datef, -7);//periode de fin sous la forme MM/AAAA
            $periodFin2=substr($datefin,0, 7);//periode de fin sous la forme AAAA-MM
        }else{
            $anneed = $datedebut ;
            $anneef = $datefin ;
            if($anneed!='' && $anneef!=''){ $nbreannee=$anneef-$anneed+1;} ;
        }

        $numcli = $client;

        if($codpat != 0){
            $infos_pathologie = $all_model->get_table_where('pathologie','codpat',$codpat);
            $libelle=$infos_pathologie[0]->libelle;
	    }else{
            $libelle="";
        }

	   if($codtypgar != 0){
        $infos_typegarantie = $all_model->get_table_where('typgarantie','codtypgar',$codtypgar);
        $libtypgar=$infos_typegarantie[0]->libtypgar;
	   }else{
        $libtypgar="";
        }

	   if($codgaran != 0){
        $infos_garantie = $all_model->get_table_where('garantie','codgaran',$codgaran);
        $libgaran=$infos_garantie[0]->libgaran;
	   }else{
        $libgaran="";
    }

	   if($client != 0){
        $infos_client = $all_model->get_table_where('client','numcli',$client);
        $nomcli=$infos_client[0]->nomcli;
	   }else{
        $nomcli="";
    }

	   if($presta != 0){
        $infos_presta = $all_model->get_table_where('presta','codpresta',$presta);
        $nompres=$infos_presta[0]->nompresta;
	   }else{
        $nompres="";
    }

	   if($compagnie != 0){
        $infos_compagnie = $all_model->get_table_where('compagnie','codcomp',$compagnie);
        $libcomp=$infos_compagnie[0]->libcomp;
	   }else{
        $libcomp="";
    }
    
    if($matricule){
        $numfam = ltrim(substr($matricule, 4, -2),'0');
    }

    $page_data['libcomp'] =$libcomp;
    $page_data['nompres'] =$nompres;
    $page_data['nomcli'] =$nomcli;
    $page_data['libgaran'] =$libgaran;
    $page_data['libtypgar'] =$libtypgar;
    $page_data['libelle'] =$libelle;
    $page_data['codcomp'] =$compagnie;
    if($critere_requette != 22){
        $page_data['periodDeb2'] =$periodDeb2;
        $page_data['periodFin2'] =$periodFin2;
    }
    $separateur="<br/><br/><center>---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</center><br/><br/>";
    $page_data['separateur'] =$separateur;

    $codpresta = $presta ;

        switch ($critere_requette){
            case "1" :
                //nombre total de population  pour un client
                $infos_poptotal= $all_model->get_population($numcli);
                $page_data['poptotal'] = $infos_poptotal[0]->nombre ;
                //consommation total de la population une une periode pour un client
                $infos_consototal = $all_model->get_consommation_population($numcli);
                $page_data['consototal'] = $infos_consototal[0]->somme ;
                $page_data['anpresent'] = $anpresent = date('Y');
                $page_data['date'] = $date = date('m-d');
                $page_data['entete'] = $entete = "RECAPITULATIF DES DEPENSES PAR TRANCHE D'AGE";
			    $page_data['titre'] = $titre='CLIENT : '.$nomcli;
                $page_data['donnees'] =$infos_poptotal;
                $page_data['numcli'] =$numcli;
                $page_data['datedebut'] =$datedebut;
                $page_data['datefin'] =$datefin;
                # GENERATION DU PDF
                $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique1', $page_data)->setPaper('a4', 'landscape');
                return $pdf->stream('Etats statistiques 1.pdf');
            break;

            case '2' :
            case '3' :
            case '4' :
            case '23' :
            case '24' :
              //include("../../ETATS/etat_statistique2.php");
             switch ($critere_requette){
                case '2':
                case '23':
                     if($codcomp){
                       $entete = "DETAIL DES CONSOMMATIONS PAR FAMILLE D'UNE COMPAGNIE";
                       $titre='COMPAGNIE : '.$libcomp;
                       }
                   if($numfam){
                       $entete = "DETAIL DES CONSOMMATIONS POUR LA FAMILLE ".$numfam;
                       $titre='';
                       }
                   if($numcli){
                       $entete = "DETAIL DES CONSOMMATIONS PAR FAMILLE D'UN CLIENT";
                       $titre='CLIENT : '.$nomcli;
                   }

                   if($codcomp && $numcli == 0 && $numfam == 0){
                        if($codpresta){
                            if($codtypgar){
                                if($codgaran){
                                    if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                    }else{//codcomp+codpresta+codtypgar+codgaran
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                    }
                                }else{
                                    if($codpat){//codcomp+codpresta+codtypgar+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                    }else{//codcomp+codpresta+codtypgar
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                    }
                                }
                            }else{
                                if($codgaran){
                                    if($codpat){//codcomp+codpresta+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                    }else{//codcomp+codpresta+codgaran
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                    }
                                }else{
                                    if($codpat){//codcomp+codpresta+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta]);
                                    }else{//codcomp+codpresta
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta]);
                                    }
                                }
                            }
                        }else{
                            if($codtypgar){
                                if($codgaran){
                                    if($codpat){//codcomp+codtypgar+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                    }else{//codcomp+codtypgar+codgaran
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                    }
                                }else{
                                    if($codpat){//codcomp+codtypgar+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                    }else{//codcomp+codtypgar
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codtypgar' => $codtypgar]);
                                    }
                                }
                            }else{
                                if($codgaran){
                                    if($codpat){//codcomp+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran]);
                                    }else{//codcomp+codgaran
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran]);
                                    }
                                }else{
                                    if($codpat){//codcomp+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat]);
                                    }else{//codcomp
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp]);
                                    }
                                }
                            }
                        }
                    }

                    if($codcomp && $numcli == 0 && $numfam != 0){
                        if($codpresta){
                            if($codtypgar){
                                if($codgaran){
                                    if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                    }else{//codcomp+codpresta+codtypgar+codgaran
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                    }
                                }else{
                                    if($codpat){//codcomp+codpresta+codtypgar+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                    }else{//codcomp+codpresta+codtypgar
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                    }
                                }
                            }else{
                                if($codgaran){
                                    if($codpat){//codcomp+codpresta+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                    }else{//codcomp+codpresta+codgaran
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                    }
                                }else{
                                    if($codpat){//codcomp+codpresta+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta]);
                                    }else{//codcomp+codpresta
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta]);
                                    }
                                }
                            }
                        }else{
                            if($codtypgar){
                                if($codgaran){
                                    if($codpat){//codcomp+codtypgar+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                    }else{//codcomp+codtypgar+codgaran
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                    }
                                }else{
                                    if($codpat){//codcomp+codtypgar+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                    }else{//codcomp+codtypgar
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codtypgar' => $codtypgar]);
                                    }
                                }
                            }else{
                                if($codgaran){
                                    if($codpat){//codcomp+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codgaran' => $codgaran]);
                                    }else{//codcomp+codgaran
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codgaran' => $codgaran]);
                                    }
                                }else{
                                    if($codpat){//codcomp+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat]);
                                    }else{//codcomp

                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['numfam' => $numfam]);
                                    }
                                }
                            }
                        }
                    }

                    // CLIENT
                    if($numcli != 0){
                        if($codpresta){
                            if($codtypgar){
                                if($codgaran){
                                    if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                    }else{//codcomp+codpresta+codtypgar+codgaran
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                    }
                                }else{
                                    if($codpat){//codcomp+codpresta+codtypgar+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                    }else{//codcomp+codpresta+codtypgar
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                    }
                                }
                            }else{
                                if($codgaran){
                                    if($codpat){//codcomp+codpresta+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                    }else{//codcomp+codpresta+codgaran
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                    }
                                }else{
                                    if($codpat){//codcomp+codpresta+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta]);
                                    }else{//codcomp+codpresta
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta]);
                                    }
                                }
                            }
                        }else{
                            if($codtypgar){
                                if($codgaran){
                                    if($codpat){//codcomp+codtypgar+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                    }else{//codcomp+codtypgar+codgaran
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);;
                                    }
                                }else{
                                    if($codpat){//codcomp+codtypgar+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                    }else{//codcomp+codtypgar
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codtypgar' => $codtypgar]);
                                    }
                                }
                            }else{
                                if($codgaran){
                                    if($codpat){//codcomp+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codgaran' => $codgaran]);
                                    }else{//codcomp+codgaran
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codgaran' => $codgaran]);
                                    }
                                }else{
                                    if($codpat){//codcomp+codpat
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat]);
                                    }else{//codcomp
                                        $donnees = $all_model->get_etat_statistiques_2($codcomp,$datedebut,$datefin, ['client' => $numcli]);
                                    }
                                }
                            }
                        }
                    }

                break;

                case '3':
                case '24':
                    if($codcomp){
                       $entete = "DETAIL DES CONSOMMATIONS PAR PRESTATAIRE D'UNE COMPAGNIE";
                       $titre='COMPAGNIE : '.$libcomp;
                       }
                   if($numfam){
                       $entete = "DETAIL DES CONSOMMATIONS PAR PRESTATAIRE FAMILLE ".$numfam;
                       $titre='';
                       }
                   if($numcli){
                       $entete = "DETAIL DES CONSOMMATIONS PAR PRESTATAIRE D'UN CLIENT";
                       $titre='CLIENT : '.$nomcli;
                   }

                   if($codcomp && $numcli == 0 && $numfam == 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat]);
                                }else{//codcomp

                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp]);
                                }
                            }
                        }
                    }
                }

                if($codcomp && $numcli == 0 && $numfam != 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codgaran' => $codgaran]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat]);
                                }else{//codcomp

                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['numfam' => $numfam]);
                                }
                            }
                        }
                    }
                }

                // CLIENT
                if($numcli != 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);;
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codgaran' => $codgaran]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat]);
                                }else{//codcomp
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_presta($codcomp,$datedebut,$datefin, ['client' => $numcli]);
                                }
                            }
                        }
                    }
                }

                break;

                case '4':
                   if($codcomp){
                       $entete = "DETAIL DES CONSOMMATIONS PAR AFFECTION D'UNE COMPAGNIE";
                       $titre='COMPAGNIE : '.$libcomp;
                       }
                   if($numfam){
                       $entete = "DETAIL DES CONSOMMATIONS PAR AFFECTION FAMILLE ".$numfam;
                       $titre='';
                       }
                   if($numcli){
                       $entete = "DETAIL DES CONSOMMATIONS PAR AFFECTION D'UN CLIENT";
                       $titre='CLIENT : '.$nomcli;
                   }

                   if($codcomp && $numcli == 0 && $numfam == 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat]);
                                }else{//codcomp

                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp]);
                                }
                            }
                        }
                    }
                }

                if($codcomp && $numcli == 0 && $numfam != 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codgaran' => $codgaran]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat]);
                                }else{//codcomp

                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['numfam' => $numfam]);
                                }
                            }
                        }
                    }
                }

                // CLIENT
                if($numcli != 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);;
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codgaran' => $codgaran]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat]);
                                }else{//codcomp
                                    $donnees = $all_model->get_etat_statistiques_2_sinitre_patho($codcomp,$datedebut,$datefin, ['client' => $numcli]);
                                }
                            }
                        }
                    }
                }
                break;
            }
                    $page_data['requette'] = $critere_requette ;
                    $page_data['donnees'] = $donnees ;
                    $page_data['entete'] = $entete ;
                    $page_data['titre'] = $titre ;
                    $page_data['numcli'] =$numcli;
                    $page_data['datedebut'] =$datedebut;
                    $page_data['datefin'] =$datefin;
                    //exit();
                    # GENERATION DU PDF
                    $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique2', $page_data)->setPaper('a4', 'landscape');
                    return $pdf->stream('Etats statistiques 2.pdf');


            break;

            case '5' :
              //include("../../ETATS/etat_statistique3.php");
                if ($codcomp){
                $entete = "HIT PARADE DES CONSOMMATIONS PAR TYPE DE GARANTIE";
                $titre='COMPAGNIE : '.$libcomp;

                }
                if ($numfam){
                    $entete = "HIT PARADE DES CONSOMMATIONS PAR TYPE DE GARANTIE ";
                    $titre='FAMILLE : '.$numfam;

                    }
                if ($numcli){
                    $entete = "HIT PARADE DES CONSOMMATIONS PAR TYPE DE GARANTIE";
                    $titre='CLIENT : '.$nomcli;

                }

                if($codcomp && $numcli == 0 && $numfam == 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat]);
                                }else{//codcomp
                                    //echo $codcomp ;
                                    //exit();
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin,['codcomp' => $codcomp]);
                                }
                            }
                        }

                    }
                }


                //FAMILLE

                if($codcomp && $numcli == 0 && $numfam != 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codpresta' => $codpresta]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat,'codgaran' => $codgaran]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat]);
                                }else{//codcomp
                                    //echo $codcomp ;
                                    //exit();
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin,['numfam' => $numfam,]);
                                }
                            }
                        }

                    }
                }
                //
                if($numcli != 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codpresta' => $codpresta]);
                                }else{//codcomp+codpresta

                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat,'codgaran' => $codgaran]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat]);
                                }else{//codcomp
                                    //echo $codcomp ;
                                    //exit();
                                    $donnees = $all_model->get_etat_statistiques_3($codcomp,$datedebut,$datefin, ['client' => $numcli]);
                                }
                            }
                        }
                    }
                }

                $page_data['donnees'] = $donnees ;
                $page_data['entete'] = $entete ;
			    $page_data['titre'] = $titre ;
                $page_data['numcli'] =$numcli;
                $page_data['datedebut'] =$datedebut;
                $page_data['datefin'] =$datefin;
                //exit();
                # GENERATION DU PDF
                $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique3', $page_data)->setPaper('a4', 'landscape');
                return $pdf->stream('Etats statistiques 3.pdf');

            break;

            case '6'  :
            case '9'  :
            case '11' :
            case '27' :
              //include("../../ETATS/etat_statistique4.php");

              $an = substr($dated, -4);
              $an1 = substr($dated, -4);

             switch ($critere_requette) {
                  case '6':
                  case '27':
                       if($codcomp){
                         $entete = "CONSOMMATIONS DES CLIENTS MOIS PAR MOIS";
                         $titre='COMPAGNIE : '.$libcomp;
                        }

                        if($codpresta){
                            $AndCodpresta="AND recepsin.codpresta='$codpresta'" ;
                            $TableRecepsin=",recepsin" ;
                            $JoinRecepsinDecompt="AND decompt.numrecep=recepsin.numrecep";
                        }else{
                            $AndCodpresta="" ;
                            $TableRecepsin="" ;
                            $JoinRecepsinDecompt="";
                        }

                        if($codtypgar || $codgaran){
                            $TableGarantie=",garantie" ;
                            $JoinGarantieDecompt="AND decompt.codgaran=garantie.codgaran";
                            if($codgaran){
                                $AndCodTypGar="AND garantie.codgaran='$codgaran'" ;
                            }else if($codtypgar){
                                $AndCodTypGar="AND garantie.codtypgar='$codtypgar'" ;
                            }
                        }else{
                            $TableGarantie="" ;
                            $AndCodTypGar="" ;
                            $JoinGarantieDecompt="";
                        }

                        if($numcli){
                            $donnees = $all_model->get_sinistres_par_client(['client' => $numcli],$datedebut,$datefin);
                        }else{
                            $donnees = $all_model->get_sinistres_par_client([],$datedebut,$datefin);
                        }
                  break;
                  case '9':
                      if ($codcomp){
                         $entete = "COTISATIONS DES CLIENTS MOIS PAR MOIS";
                         $titre='COMPAGNIE : '.$libcomp;
                         }

                         if($numcli){
                            $infos_client = $all_model->get_table_where('client', 'numcli', $numcli);

                            if($infos_client[0]->pub==1){
                                $ANDcodetraite="AND codetraite = '00'";
                                $ANDtypeprel="AND typeprel = '1'";

                                $donnees = $all_model->get_sinistres_par_client_2(['client' => $numcli,'pub' => $pub],$datedebut,$datefin, $ANDcodetraite,$ANDtypeprel);

                            }else{
                                $ANDcodetraite='';
                                $ANDtypeprel="AND typeprel = '2'";

                                $donnees = $all_model->get_sinistres_par_client_2(['client' => $numcli],$datedebut,$datefin, $ANDcodetraite,$ANDtypeprel);
                            }

                        }else{

                            $donnees = $all_model->get_table('client');
                        }
                  break;
                  case '11':
                        if($codcomp){
                         $entete = "ETAT DES RECEPTIONS MOIS PAR MOIS PAR CLIENT";
                         $titre='COMPAGNIE : '.$libcomp;
                        }

                        if($codpresta){ $AndCodpresta="AND recepsin.codpresta='$codpresta'" ;}else{ $AndCodpresta='';}

                        if($numcli){

                            $donnees = $all_model->get_reception_par_client(['client' => $numcli,'codpresta' => $codpresta,'AndCodpresta' => $AndCodpresta],$periodDeb2,$periodFin2);

                        }else{

                            $donnees = $all_model->get_reception_par_client(['codpresta' => $codpresta,'AndCodpresta' => $AndCodpresta],$periodDeb2,$periodFin2);
                        }
                    break;
                }

                $page_data['donnees'] = $donnees ;
                $page_data['entete'] = $entete ;
			    $page_data['titre'] = $titre ;
                $page_data['numcli'] =$numcli;
                $page_data['datedebut'] =$datedebut;
                $page_data['datefin'] =$datefin;
                $page_data['requette'] = $critere_requette;
                //exit();
                # GENERATION DU PDF
                $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique4', $page_data)->setPaper('a4', 'landscape');
                return $pdf->stream('Etats statistiques 4.pdf');

             break;
            case '7' :
             //include("../../ETATS/etat_statistique5.php");

             if ($codcomp){
                $entete = "DETAILS DES CONSOMMATIONS PAR BENEFICIAIRE";
                $titre='COMPAGNIE : '.$libcomp;

                }
            if ($numfam){
                $entete = "DETAILS DES CONSOMMATIONS PAR BENEFICIAIRE";
                $titre='FAMILLE : '.$numfam;

                }
            if ($numcli){
                $entete = "DETAILS DES CONSOMMATIONS PAR BENEFICIAIRE";
                $titre='CLIENT : '.$nomcli;

            }

             if($codcomp && $numcli == 0 && $numfam == 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta,'codpat' => $codpat]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat,'codgaran' => $codgaran]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp,'codpat' => $codpat]);
                                }else{//codcomp
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['codcomp' => $codcomp]);
                                }
                            }
                        }
                    }
                }
                // FAMILLE
                if($codcomp && $numcli == 0 && $numfam != 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                            $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar,'codpat' => $codpat]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran,'codtypgar' => $codtypgar]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codpat' => $codpat,'codtypgar' => $codtypgar]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta,'codpat' => $codpat]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codtypgar' => $codtypgar,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codtypgar' => $codtypgar,'codpat' => $codpat]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                                if($codgaran){
                                    if($codpat){//codcomp+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codgaran' => $codgaran,'codpat' => $codpat]);
                                    }else{//codcomp+codgaran
                                        $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codgaran' => $codgaran]);
                                    }
                                }else{
                                    if($codpat){//codcomp+codpat
                                        $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam,'codpat' => $codpat]);
                                    }else{//codcomp
                                        $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['numfam' => $numfam]);
                                    }
                                }
                            }
                    }
                }
                // CLIENT
                if($numcli != 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codtypgar' => $codtypgar,'codgaran' => $codgaran]);
                                }
                            }else{
                                    if($codpat){//codcomp+codpresta+codtypgar+codpat
                                        $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codtypgar' => $codtypgar,'codpat' => $codpat]);
                                    }else{//codcomp+codpresta+codtypgar
                                        $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                    }
                                }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                    if($codpat){//codcomp+codpresta+codpat
                                        $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codpat' => $codpat]);
                                    }else{//codcomp+codpresta
                                        $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta]);
                                    }
                                }
                        }
                    }else{

                            if($codtypgar){
                                if($codgaran){
                                    if($codpat){//codcomp+codtypgar+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpat' => $codpat]);
                                    }else{//codcomp+codtypgar+codgaran
                                        $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codtypgar' => $codtypgar,'codgaran' => $codgaran]);
                                    }
                                }else{
                                        if($codpat){//codcomp+codtypgar+codpat
                                            $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codtypgar' => $codtypgar,'codpat' => $codpat]);
                                        }else{//codcomp+codtypgar
                                            $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codtypgar' => $codtypgar]);
                                        }
                                }
                            }else{
                                    if($codgaran){
                                        if($codpat){//codcomp+codgaran+codpat
                                            $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran,'codpat' => $codpat]);
                                        }else{//codcomp+codgaran
                                            $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codgaran' => $codgaran]);
                                        }
                                    }else{
                                            if($codpat){//codcomp+codpat
                                                $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli,'codpat' => $codpat]);
                                            }else{//codcomp
                                            
                                                $donnees = $all_model->get_etat_statistiques_5($codcomp,$datedebut,$datefin, ['client' => $numcli]);
                                            }
                                    }
                            }
                        }
                }

                $page_data['donnees'] = $donnees ;
                $page_data['entete'] = $entete ;
			    $page_data['titre'] = $titre ;
                $page_data['numcli'] =$numcli;
                $page_data['datedebut'] =$datedebut;
                $page_data['datefin'] =$datefin;
                //exit();
                # GENERATION DU PDF
                $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique5', $page_data)->setPaper('a4', 'landscape');
                return $pdf->stream('Etats statistiques 5.pdf');
            break;

            case '8' :
            case '28' :
              //include("../../ETATS/etat_statistique6.php");
                if($codcomp && $numcli == 0 && $numfam != 0){
                    $entete = "HIT PARADE DES FAMILLES / PRODUIT";
                    $titre='FAMILLE : '.$numfam;
                }else if($numcli != 0){
                    $entete = "HIT PARADE DES FAMILLES / PRODUIT";
                    $titre='CLIENT : '.$nomcli;
                }else if($codcomp && $numcli == 0 && $numfam == 0){
                    $entete = "HIT PARADE DES FAMILLES / PRODUIT";
                    $titre='COMPAGNIE : '.$libcomp;
                }

                if($codpresta){
                    $AndCodpresta="AND recepsin.codpresta='$codpresta'" ;
                    $TableRecepsin=",recepsin" ;
                    $JoinRecepsinDecompt="AND decompt.numrecep=recepsin.numrecep";
                }else{
                    $AndCodpresta="" ;
                    $TableRecepsin="" ;
                    $JoinRecepsinDecompt="";
                }

                if($codtypgar || $codgaran){
                    $TableGarantie=",garantie" ;
                    $JoinGarantieDecompt="AND decompt.codgaran=garantie.codgaran";
                    if($codgaran){
                        $AndCodTypGar="AND garantie.codgaran='$codgaran'" ;
                    }else if($codtypgar){
                        $AndCodTypGar="AND garantie.codtypgar='$codtypgar'" ;
                    }
                }else{
                    $TableGarantie="" ;
                    $AndCodTypGar="" ;
                    $JoinGarantieDecompt="";
                }

                if($codcomp && $numcli == 0 && $numfam != 0){
                    $donnees = $all_model->get_etat_statistiques_6($codcomp,$datedebut,$datefin,$TableRecepsin, $TableGarantie,$JoinRecepsinDecompt, $JoinGarantieDecompt, $AndCodpresta, $AndCodTypGar, ['numfam' => $numfam]);
                }else if($numcli != 0){
                    $donnees = $all_model->get_etat_statistiques_6($codcomp,$datedebut,$datefin,$TableRecepsin, $TableGarantie,$JoinRecepsinDecompt, $JoinGarantieDecompt, $AndCodpresta, $AndCodTypGar, ['client' => $numcli]);
                }else if($codcomp && $numcli == 0 && $numfam == 0){
                    $donnees = $all_model->get_etat_statistiques_6($codcomp,$datedebut,$datefin,$TableRecepsin, $TableGarantie,$JoinRecepsinDecompt, $JoinGarantieDecompt, $AndCodpresta, $AndCodTypGar, ['compagnie' => $codcomp]);
                }

                $page_data['donnees'] = $donnees ;
                $page_data['entete'] = $entete ;
			    $page_data['titre'] = $titre ;
                $page_data['numcli'] =$numcli;
                $page_data['datedebut'] =$datedebut;
                $page_data['datefin'] =$datefin;
                //exit();
                # GENERATION DU PDF
                $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique6', $page_data)->setPaper('a4', 'landscape');
                return $pdf->stream('Etats statistiques 6.pdf');
            break;

            case '17' :
              //include("../../ETATS/etat_statistique7.php");
              $entete = "ETAT DES CLIENTS EN PORTEFEUILLE";
              $titre='';
              if($codcomp){
                $donnees = $all_model->get_client_en_porteuille($codcomp);
              }
                $page_data['donnees'] = $donnees ;
                $page_data['entete'] = $entete ;
			    $page_data['titre'] = $titre ;
                //exit();
                # GENERATION DU PDF
                $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique7', $page_data)->setPaper('a4', 'landscape');
                return $pdf->stream('Etats statistiques 7.pdf');
            break;

            case '18' :
             //include("../../ETATS/etat_statistique8.php");
                if($codcomp){
                    $entete = "SUIVI DES CONSOMMATIONS PAR FAMILLE";
                    $titre='COMPAGNIE : '.$libcomp;
                    }
                if($numfam){
                    $entete = "SUIVI DES CONSOMMATIONS PAR FAMILLE";
                    $titre='FAMILLE : '.$numfam;
                    }
                if($numcli){
                    $entete = "SUIVI DES CONSOMMATIONS PAR FAMILLE";
                    $titre='CLIENT : '.$nomcli;
                }

                if($codcomp){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codpresta' => $codpresta,'codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codpresta' => $codpresta,'codtypgar' => $codtypgar,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codpresta' => $codpresta,'codtypgar' => $codtypgar,'codpat' => $codpat]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                    if($codpat){//codcomp+codpresta+codgaran+codpat
                                        $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codpresta' => $codpresta,'codgaran' => $codgaran,'codpat' => $codpat]);
                                    }else{//codcomp+codpresta+codgaran
                                        $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                    }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codpresta' => $codpresta,'codpat' => $codpat]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codtypgar' => $codtypgar,'codgaran' => $codgaran,]);
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codtypgar' => $codtypgar,'codpat' => $codpat]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'codpat' => $codpat]);
                                }else{//codcomp
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['codcomp' => $codcomp,'datedebut' => $datedebut,'datefin' => $datefin]);
                                }
                            }
                        }
                    }
                }

                if($numfam != 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codpresta' => $codpresta,'codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codpresta' => $codpresta,'codtypgar' => $codtypgar,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codpresta' => $codpresta,'codtypgar' => $codtypgar,'codpat' => $codpat]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codpresta' => $codpresta,'codpat' => $codpat]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codtypgar' => $codtypgar,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codtypgar' => $codtypgar,'codpat' => $codpat]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam,'codpat' => $codpat]);
                                }else{//codcomp
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numfam' => $numfam]);
                                }
                            }
                        }
                    }
                }

                if($numcli != 0){
                    if($codpresta){
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codpresta' => $codpresta,'codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codpresta+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codpresta' => $codpresta,'codtypgar' => $codtypgar,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codpresta' => $codpresta,'codtypgar' => $codtypgar,'codpat' => $codpat]);
                                }else{//codcomp+codpresta+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['numcli' => $numcli,'codpresta' => $codpresta,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codpresta+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codpresta+codgaran
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codpresta' => $codpresta,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpresta+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codpresta' => $codpresta,'codpat' => $codpat]);
                                }else{//codcomp+codpresta
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codpresta' => $codpresta]);
                                }
                            }
                        }
                    }else{
                        if($codtypgar){
                            if($codgaran){
                                if($codpat){//codcomp+codtypgar+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codtypgar+codgaran
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codtypgar' => $codtypgar,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codtypgar+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codtypgar' => $codtypgar,'codpat' => $codpat]);
                                }else{//codcomp+codtypgar
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codtypgar' => $codtypgar]);
                                }
                            }
                        }else{
                            if($codgaran){
                                if($codpat){//codcomp+codgaran+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codgaran' => $codgaran,'codpat' => $codpat]);
                                }else{//codcomp+codgaran
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codgaran' => $codgaran]);
                                }
                            }else{
                                if($codpat){//codcomp+codpat
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'codpat' => $codpat]);
                                }else{//codcomp
                                    $donnees = $all_model->get_etat_statistiques_8($codcomp,['client' => $numcli,'datedebut' => $datedebut,'datefin' => $datefin]);
                                }
                            }
                        }
                    }
                }

                $page_data['donnees'] = $donnees ;
                $page_data['entete'] = $entete ;
			    $page_data['titre'] = $titre ;
                $page_data['numcli'] =$numcli;
                $page_data['datedebut'] =$datedebut;
                $page_data['datefin'] =$datefin;
                $page_data['codcomp'] =$codcomp;
                //exit();
                # GENERATION DU PDF
                $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique8', $page_data)->setPaper('a4', 'landscape');
                return $pdf->stream('Etats statistiques 8.pdf');
            break;

            case '19' :
              //include("../../ETATS/etat_statistique9.php");
              if ($codcomp){
                $entete = "DETAILS DES CONSOMMATIONS PAR BENEFICIAIRE";
                $titre='COMPAGNIE : '.$libcomp;

                }
            if ($numfam){
                $entete = "DETAILS DES CONSOMMATIONS PAR BENEFICIAIRE";
                $titre='FAMILLE : '.$numfam;

                }
            if ($numcli){
                $entete = "DETAILS DES CONSOMMATIONS PAR BENEFICIAIRE";
                $titre='CLIENT : '.$nomcli;

            }
            // COMPAGNIE
             if($codcomp && $numcli == 0 && $numfam == 0){
                if($codpresta){//codcomp+codpresta
                    $donnees = $all_model->get_etat_statistiques_9($codcomp,['codpresta' => $codpresta]);
                }else{
                    $donnees = $all_model->get_etat_statistiques_9($codcomp,['codcomp' => $codcomp]);
                }
            }
            // FAMILLE
            if($codcomp && $numcli == 0 && $numfam != 0){
                if($codpresta){
                    $donnees = $all_model->get_etat_statistiques_9($codcomp,['codpresta' => $codpresta,'numfam' => $numfam]);
                }else{
                    $donnees = $all_model->get_etat_statistiques_9($codcomp,['numfam' => $numfam]);
                }
            }
            // CLIENT
            if($numcli != 0){
                if($codpresta){
                    $donnees = $all_model->get_etat_statistiques_9($codcomp,['codpresta' => $codpresta,'numcli' => $numcli]);
                }else{
                    $donnees = $all_model->get_etat_statistiques_9($codcomp,['numcli' => $numcli]);
                }
            }

                $page_data['donnees'] = $donnees ;
                $page_data['entete'] = $entete ;
			    $page_data['titre'] = $titre ;
                $page_data['numcli'] =$numcli;
                $page_data['datedebut'] =$datedebut;
                $page_data['datefin'] =$datefin;
                $page_data['codcomp'] =$codcomp;
                //exit();
                # GENERATION DU PDF
                $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique9', $page_data)->setPaper('a4', 'landscape');
                return $pdf->stream('Etats statistiques 9.pdf');
            break;

            case '20' :
            case '21':
              //include("../../ETATS/etat_statistique10.php");
              if ($codcomp){
                $entete = "SUIVI DES PRISES EN CHARGES PAR PRESTATAIRE";
                $titre='COMPAGNIE : '.$libcomp;
                }else
              if($numfam){
                $entete = "SUIVI DES PRISES EN CHARGES PAR PRESTATAIRE";
                $titre='FAMILLE : '.$numfam;
                }else
              if($numcli){
                $entete = "SUIVI DES PRISES EN CHARGES PAR PRESTATAIRE";
                $titre='CLIENT : '.$nomcli;
              }else{
                $entete = "SUIVI DES PRISES EN CHARGES PAR PRESTATAIRE";
                $titre='';
                }

            if($codcomp && $numcli == 0 && $numfam == 0){
                if($codpresta){
                    if($codtypgar){
                        if($codgaran){//codcomp+codpresta+codtypgar+codgaran
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['codcomp' => $codcomp,'codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpresta' => $codpresta]);
                        }else{//codcomp+codpresta+codtypgar
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['codcomp' => $codcomp,'codtypgar' => $codtypgar,'codpresta' => $codpresta]);
                        }
                    }else{
                        if($codgaran){//codcomp+codpresta+codgaran
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['codcomp' => $codcomp,'codgaran' => $codgaran,'codpresta' => $codpresta]);
                        }else{//codcomp+codpresta
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['codcomp' => $codcomp,'codpresta' => $codpresta]);
                        }
                    }
                }else{
                    if($codtypgar){
                        if($codgaran){//codcomp+codtypgar+codgaran
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['codcomp' => $codcomp,'codtypgar' => $codtypgar,'codgaran' => $codgaran]);
                        }else{//codcomp+codtypgar
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['codcomp' => $codcomp,'codtypgar' => $codtypgar]);
                        }
                    }else{
                        if($codgaran){//codcomp+codgaran
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['codcomp' => $codcomp,'codgaran' => $codgaran]);
                        }else{//codcomp
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['codcomp' => $codcomp]);
                        }
                    }
                }
            }
            // CLIENT
            if($numcli != 0){
                if($codpresta){

                    if($codtypgar){
                        if($codgaran){//codcomp+codpresta+codtypgar+codgaran
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['client' => $numcli,'codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpresta' => $codpresta]);
                        }else{//codcomp+codpresta+codtypgar
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['client' => $numcli,'codtypgar' => $codtypgar,'codpresta' => $codpresta]);
                        }
                    }else{
                        if($codgaran){//codcomp+codpresta+codgaran
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['client' => $numcli,'codgaran' => $codgaran,'codpresta' => $codpresta]);
                        }else{//codcomp+codpresta

                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['client' => $numcli,'codpresta' => $codpresta]);

                        }
                    }
                }else{
                    if($codtypgar){
                        if($codgaran){//codcomp+codtypgar+codgaran
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['client' => $numcli,'codtypgar' => $codtypgar,'codgaran' => $codgaran]);
                        }else{//codcomp+codtypgar
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['client' => $numcli,'codtypgar' => $codtypgar]);
                        }
                    }else{
                            if($codgaran){//codcomp+codgaran
                                $donnees = $all_model->get_etat_statistiques_10($codcomp,['client' => $numcli,'codgaran' => $codgaran]);
                            }else{//codcomp
                                $donnees = $all_model->get_etat_statistiques_10($codcomp,['client' => $numcli]);
                            }
                        }
                }
            }
// FAMILLE
            if($numfam != 0){
                if($codpresta){
                    if($codtypgar){
                        if($codgaran){//codcomp+codpresta+codtypgar+codgaran
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['numfam' => $numfam,'codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpresta' => $codpresta]);
                        }else{//codcomp+codpresta+codtypgar
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['numfam' => $numfam,'codtypgar' => $codtypgar,'codpresta' => $codpresta]);
                        }
                    }else{
                        if($codgaran){//codcomp+codpresta+codgaran
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['numfam' => $numfam,'codgaran' => $codgaran,'codpresta' => $codpresta]);
                        }else{//codcomp+codpresta
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['numfam' => $numfam,'codpresta' => $codpresta]);
                        }
                    }
                }else{
                    if($codtypgar){
                        if($codgaran){//codcomp+codtypgar+codgaran
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['numfam' => $numfam,'codtypgar' => $codtypgar,'codgaran' => $codgaran]);
                        }else{//codcomp+codtypgar
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,['numfam' => $numfam,'codtypgar' => $codtypgar]);
                        }
                    }else{
                            if($codgaran){//codcomp+codgaran
                                $donnees = $all_model->get_etat_statistiques_10($codcomp,['numfam' => $numfam,'codgaran' => $codgaran]);
                            }else{//codcomp
                                $donnees = $all_model->get_etat_statistiques_10($codcomp,['numfam' => $numfam]);
                            }
                        }
                }
            }/*else{
                if($codtypgar)
                {
                        if ($codgaran)
                        {//codpresta+codtypgar+codgaran
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,$datedebut,$datefin, ['codtypgar' => $codtypgar,'codgaran' => $codgaran,'codpresta' => $codpresta]);
                        $sql=$connexion->prepare("SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                        motifhosp,prischar.matricule,codpresta,nomassure,sejour
                        FROM prischar ,adherent, garantie
                        WHERE  adherent.matricule= prischar.matricule
                        AND codpresta = '$codpresta'
                        AND garantie.codgaran= prischar.codgaran
                        AND prischar.codgaran='$codgaran'
                        AND codtypgar ='$codtypgar'
                        AND  LEFT(prischar.matricule, 4) in
                        (SELECT polrempl FROM police,client
                        WHERE police.numcli = client.numcli )
                        ORDER BY codpresta,prischar.matricule");
                        $sql->execute();
                        }
                        else
                        {//codpresta+codtypgar
                            $donnees = $all_model->get_etat_statistiques_10($codcomp,$datedebut,$datefin, ['codtypgar' => $codtypgar,'codpresta' => $codpresta]);
                        $sql=$connexion->prepare("SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                        motifhosp,prischar.matricule,codpresta,nomassure,sejour
                        FROM prischar ,adherent, garantie
                        WHERE  adherent.matricule= prischar.matricule
                        AND codpresta = '$codpresta'
                        AND garantie.codgaran= prischar.codgaran
                        AND codtypgar ='$codtypgar'
                        AND  LEFT(prischar.matricule, 4) in
                        (SELECT polrempl FROM police,client
                        WHERE police.numcli = client.numcli )
                        ORDER BY codpresta,prischar.matricule");
                        $sql->execute();

                        }
                }
                else
                {
                        if($codgaran)
                        {//codpresta+codgaran
                            $donnees = $all_model->get_etat_statistiques_10($datedebut,$datefin, ['codgaran' => $codgaran,'codpresta' => $codpresta]);
                        $sql=$connexion->prepare("SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                        motifhosp,prischar.matricule,codpresta,nomassure,sejour
                        FROM prischar ,adherent, garantie
                        WHERE  adherent.matricule= prischar.matricule
                        AND codpresta = '$codpresta'
                        AND garantie.codgaran= prischar.codgaran
                        AND prischar.codgaran='$codgaran'
                        AND  LEFT(prischar.matricule, 4) in
                        (SELECT polrempl FROM police,client
                        WHERE police.numcli = client.numcli )
                        ORDER BY codpresta,prischar.matricule");
                        $sql->execute();
                        }
                        else
                        {//codpresta
                        $sql=$connexion->prepare("SELECT  prischar.codgaran,numpch,montremb,datepch,dateprol,
                        motifhosp,prischar.matricule,codpresta,nomassure,sejour
                        FROM prischar ,adherent
                        WHERE  adherent.matricule= prischar.matricule
                        AND codpresta = '$codpresta'
                        AND  LEFT(prischar.matricule, 4) in
                        (SELECT polrempl FROM police,client
                        WHERE police.numcli = client.numcli)
                        ORDER BY codpresta,prischar.matricule");
                        $sql->execute();
                        }
                }


            }*/

                $page_data['donnees'] = $donnees ;
                $page_data['entete'] = $entete ;
			    $page_data['titre'] = $titre ;
                $page_data['numcli'] =$numcli;
                $page_data['datedebut'] =$datedebut;
                $page_data['datefin'] =$datefin;
                //exit();
                # GENERATION DU PDF
                $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique10', $page_data)->setPaper('a4', 'landscape');
                return $pdf->stream('Etats statistiques 10.pdf');
            break;

            case '10' :
            case '12' :
            case '13' :
            case '25' :

            //include("../../ETATS/etat_statistique11.php");

                $an = substr($dated, -4);
                $an1 = substr($dated, -4);

                switch ($critere_requette) {
                    case '13':
                    case '25':
                        if($codcomp){
                            $entete = "ETAT DES RECEPTIONS GLOBALE MOIS PAR MOIS";
                            $titre='COMPAGNIE : '.$libcomp;
                        }
                    break;
                    case '12':
                        if($codcomp){
                            $entete = "ETAT DES RECEPTIONS DES REMB. INDIV. MOIS PAR MOIS";
                            $titre='COMPAGNIE : '.$libcomp;
                        }
                        if($numcli){
                            $entete = "ETAT DES RECEPTIONS DES REMB. INDIV. MOIS PAR MOIS";
                            $titre='CLIENT : '.$nomcli;
                        }
                    break;
                    case '10':
                        if($codcomp){
                            $entete = "ETAT DES RECEPTIONS MOIS PAR MOIS PAR PRESTATAIRE";
                            $titre='COMPAGNIE : '.$libcomp;
                            }
                        if($numcli){
                            $entete = "ETAT DES RECEPTIONS MOIS PAR MOIS PAR PRESTATAIRE";
                            $titre='CLIENT : '.$nomcli;
                        }
                    break;
                }

                $page_data['requette'] = $critere_requette ;
                $page_data['an'] = $an ;
                $page_data['an1'] = $an1 ;
                $page_data['entete'] = $entete ;
			    $page_data['titre'] = $titre ;
                $page_data['numcli'] =$numcli;
                $page_data['codpresta'] =$codpresta;
                $page_data['datedebut'] =$datedebut;
                $page_data['datefin'] =$datefin;
                //exit();
                # GENERATION DU PDF
                $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique11', $page_data)->setPaper('a4', 'landscape');
                return $pdf->stream('Etats statistiques 11.pdf');

            break;

            case '14' :
            case '15' :
            case '16' :
            case '26' :
            //include("../../ETATS/etat_statistique12.php");
                $an = substr($dated, -4);
                $an1 = substr($dated, -4);

                switch ($critere_requette) {
                    case '14':
                        if($numcli != 0){
                            $entete = "ETAT DES RECEPTIONS PHARMACIE MOIS PAR MOIS";
                            $titre='CLIENT : '.$nomcli;
                        }else{
                            $entete = "ETAT DES RECEPTIONS PHARMACIE MOIS PAR MOIS";
                            $titre='';
                        }
                    break;
                    case '15':
                        if($numcli != 0){
                            $entete = "ETAT DES RECEPTIONS CLINIQUE MOIS PAR MOIS";
                            $titre='CLIENT : '.$nomcli;
                        }else{
                            $entete = "ETAT DES RECEPTIONS CLINIQUE MOIS PAR MOIS";
                            $titre='';
                        }

                    break;
                    case '16':
                    case '26' :
                        if($numcli != 0){
                            $entete = "ETAT DES RECEPTIONS DES CLIENTS PAR PRESTATAIRE";
                            $titre='CLIENT : '.$nomcli;
                        }else{
                            $entete = "ETAT DES RECEPTIONS DES CLIENTS PAR PRESTATAIRE";
                            $titre='';
                        }
                    break;
                }


                $page_data['requette'] = $critere_requette ;
                $page_data['an'] = $an ;
                $page_data['an1'] = $an1 ;
                $page_data['entete'] = $entete ;
			    $page_data['titre'] = $titre ;
                $page_data['numcli'] =$numcli;
                $page_data['codpresta'] =$codpresta;
                $page_data['datedebut'] =$datedebut;
                $page_data['datefin'] =$datefin;
                //exit();
                # GENERATION DU PDF
                $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique12', $page_data)->setPaper('a4', 'landscape');
                return $pdf->stream('Etats statistiques 12.pdf');


            break;

            case '22' :

                $entete = "ETAT COMPARATIF / AN DES CONSO / FAMILLE";
                $titre='CLIENT : '.$nomcli;

                $anf  = date("Y");

                if($anneed<=$anf && $anneef<=$anf){
                    if($nbreannee>0){

                        $donnees = $all_model->get_etat_statistiques_13($numcli);


                        $page_data['entete'] = $entete ;
                        $page_data['titre'] = $titre ;
                        $page_data['numcli'] =$numcli;
                        $page_data['codpresta'] =$codpresta;
                        $page_data['datedebut'] =$datedebut;
                        $page_data['datefin'] =$datefin;
                        $page_data['nbreannee'] =$nbreannee;
                        $page_data['donnees'] = $donnees ;
                        $page_data['anneed'] = $anneed ;
                        //exit();
                        # GENERATION DU PDF
                        $pdf = PDF::loadView('ajax/etats_en_pdf/etat_statistique13', $page_data)->setPaper('a4', 'landscape');
                        return $pdf->stream('Etats statistiques 13.pdf');
                    }
                }


            break;
            default: //pour les etats du comité scientifiques

                   $separateur="<br/><br/><center>---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</center><br/><br/>";

                   $requette='10';

                    include("../../ETATS/etat_statistique11.php");
                   $requette='11';
                    include("../../ETATS/etat_statistique4.php");
                   $requette='12';
                    include("../../ETATS/etat_statistique11.php");
                   $requette='13';
                    include("../../ETATS/etat_statistique11.php");
                       echo $separateur;
                   $requette='9';
                    include("../../ETATS/etat_statistique4.php");
            break;
        }

        /*$page_data['donnees'] = [];

        $donnees = $all_model->get_liste_globale_assure($compagnie,$client);

        $infos_compagnie = $all_model->get_table_where('compagnie','codcomp',$compagnie);
        $infos_client = $all_model->get_table_where('client','numcli',$client);

        $page_data['donnees'] = $donnees;
        $page_data['infos_compagnie'] = $infos_compagnie;
        $page_data['infos_client'] = $infos_client;

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/etats_en_pdf/liste_globale_assures', $page_data)->setPaper('a4', 'landscape');
        return $pdf->stream('Liste globale des assurés.pdf');*/
    }
}
