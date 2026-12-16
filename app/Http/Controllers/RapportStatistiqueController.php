<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\All_model;
use PDF;

class RapportStatistiqueController extends Controller
{
    public function rapport_statistique_tab(Request $req)
    {
        $all_model = new All_model();
        $page_data['status'] = $status = $req->input('status') ?? "";

        if($status == 'point_facture'){
            $page_data['class'] = "success";
            $page_data['bandeau'] = "Point des factures";
            $table = 'presta';
            $page_data['prestataires'] = $all_model->get_table($table) ;
            $page_data['compagnies'] = $all_model->get_table('compagnie') ;
            $page_data['banques'] = $all_model->get_table('banque') ;

            return view('ajax/rapports_statistiques/zone_criteres', $page_data);
        }

        if($status == 'accordees'){
            $page_data['class'] = "success"; $page_data['bandeau'] = "Affichage des demandes de prise en charge accordées";
        }

        if($status == 'suivi_consommation'){
            $page_data['class'] = "success";
            $page_data['bandeau'] = "Suivi des consommations en clinique ou en pharmacie";
            $table = 'client';
            $page_data['clients'] = $all_model->get_table($table) ;
            $page_data['compagnies'] = $all_model->get_table('compagnie') ;
            $page_data['banques'] = $all_model->get_table('banque') ;

            return view('ajax/rapports_statistiques/zone_criteres_suivi_conso', $page_data);
        }

        if($status == 'pathologie_chronique_client'){
            $page_data['class'] = "success";
            $page_data['bandeau'] = "Etat des assurés à pathologies chroniques par client";
            $table = 'client';
            $page_data['clients'] = $all_model->get_table($table) ;
            $page_data['compagnies'] = $all_model->get_table('compagnie') ;
            $page_data['banques'] = $all_model->get_table('banque') ;

            return view('ajax/rapports_statistiques/zone_criteres_pathologie_chronique_client', $page_data);
        }

        if($status == 'detail_consommation_famille'){
            $page_data['class'] = "success";
            $page_data['bandeau'] = "Détail des consommations de famille en clinique ou en pharmacie";
            $table = 'client';
            $page_data['clients'] = $all_model->get_table($table) ;
            $page_data['compagnies'] = $all_model->get_table('compagnie') ;
            $page_data['banques'] = $all_model->get_table('banque') ;

            return view('ajax/rapports_statistiques/zone_criteres_detail_consommation_famille', $page_data);
        }

        if($status == 'consommation_client'){
            $page_data['class'] = "success";
            $page_data['bandeau'] = "Consommations des assurés d'un client en pharmacie";
            $table = 'client';
            $page_data['clients'] = $all_model->get_table($table) ;
            $page_data['prestataires'] = $all_model->get_liste_presta_pharmacie() ;

            return view('ajax/rapports_statistiques/zone_criteres_consommation_client', $page_data);
        }

        if($status == 'consommation_client_actes'){
            $page_data['class'] = "success";
            $page_data['bandeau'] = "Consommations par actes (client)";
            $table = 'client';
            $page_data['clients'] = $all_model->get_table($table) ;
            $page_data['prestataires'] = $all_model->get_table('presta') ;

            return view('ajax/rapports_statistiques/zone_criteres_consommation_client_actes', $page_data);
        }

        if($status == 'consommations_par_famille_acte'){
            $page_data['class'] = "success";
            $page_data['bandeau'] = "Consommations par actes (Famille)";
            // Optimisation : ne plus charger toutes les familles, mais seulement les 100 premiers (pour compatibilité éventuelle)
            $familles = \DB::select("SELECT a.numfam, a.nomassure FROM adherent a WHERE a.codefiliation = '1' GROUP BY a.numfam, a.nomassure ORDER BY a.numfam");
            $page_data['familles'] = $familles;
            // Idéalement, le select famille doit être alimenté en AJAX (voir Select2), donc cette variable ne sert plus sauf fallback
            return view('ajax/rapports_statistiques/zone_criteres_consommations_par_famille_acte', $page_data);
        }


    }

    public function afficher_resultat_stats(Request $req)
    {
        $all_model = new All_model();
        $date_debut = $req->input('date_debut') ?? "";
        $date_fin = $req->input('date_fin') ?? "";
        $status = $req->input('status') ?? "";
        $imprime = $req->input('imprime') ?? "";
        $prestaConnecte = $req->input('prestaConnecte') ?? "";

        switch ($status) {
            case 'point_facture':
                $compagnie = $req->input('compagnie') ?? "";
                $prestataire = $req->input('prestataire') ?? "";
                $type_selectionnee = $req->input('type_selectionnee') ?? "";
                $criteres_factures_reglees = $req->input('criteres_factures_reglees') ?? "";
                $criteres_factures_non_reglees = $req->input('criteres_factures_non_reglees') ?? "";
                $criteres_factures_payees = $req->input('criteres_factures_payees') ?? "";
                $numero_cheque = $req->input('numero_cheque') ?? "";
                $banque = $req->input('banque') ?? "";
                $criteres_factures_recues = $req->input('criteres_factures_recues') ?? "";

                if($prestaConnecte != 1){
                    $prestataire = $prestaConnecte ;
                }

                switch ($type_selectionnee) {
                    case 'factures_reglees':
                        if($criteres_factures_reglees=='cheque_remis'){$criteres_factures_reglees= 1 ; $titre='(CHEQUES REMIS)'; }
                        if($criteres_factures_reglees=='cheque_non_remis'){$criteres_factures_reglees= 2 ; $titre='(CHEQUES NON REMIS)'; }
                        if($criteres_factures_reglees=='cheque_remis_et_non_remis'){ $criteres_factures_reglees= 3; $titre=''; }
                    $page_data['title'] = "LISTE DES FACTURES REGLEES ".$titre;
                    $page_data['result'] = $all_model->rapport_factures_reglees($date_debut,$date_fin,$prestataire,$compagnie,$criteres_factures_reglees);

                    //affichage de la vue
                    return view('ajax/rapports_statistiques/tableaux/resultat_factures_reglees', $page_data);

                    break;
                    case 'factures_non_reglees':
                        if($criteres_factures_non_reglees=='deja_valide'){$criteres_factures_non_reglees= 1 ; $titre='(VALIDEES)'; }
                        if($criteres_factures_non_reglees=='non_valide'){$criteres_factures_non_reglees= 2 ; $titre='(NON VALIDEES)'; }
                        if($criteres_factures_non_reglees=='valide_et_non_valide'){$criteres_factures_non_reglees= 3 ; $titre=''; }
                        $page_data['title'] = "LISTE DES FACTURES NON REGLEES ".$titre;
                        $page_data['result'] = $all_model->rapport_factures_non_reglees($date_debut,$date_fin,$prestataire,$compagnie,$criteres_factures_non_reglees);

                        //affichage de la vue
                        return view('ajax/rapports_statistiques/tableaux/resultat_factures_non_reglees', $page_data);
                    break;
                    case 'factures_payees':
                            if($criteres_factures_payees=='par_client'){$criteres_factures_payees= 1 ; $titre='(PAR CLIENT)'; }
                            if($criteres_factures_payees=='par_cheque'){$criteres_factures_payees= 2 ; $titre='(PAR CHEQUE)'; }
                            if($criteres_factures_payees=='par_prestataire'){$criteres_factures_payees= 3 ; $titre='(PAR PRESTATAIRE)'; }
                        $page_data['detail'] =$criteres_factures_payees;
                        $page_data['title'] = "LISTE DES FACTURES PAYEES ".$titre;
                        $page_data['result'] = $all_model->rapport_factures_remises($date_debut,$date_fin,$prestataire,$compagnie,$criteres_factures_payees);

                        //affichage de la vue
                        return view('ajax/rapports_statistiques/tableaux/resultat_factures_payees', $page_data);
                    break;
                    case 'cheques':

                        $page_data['title'] = "POINT DES CHEQUES EDITES";
                        $page_data['result'] = $all_model->rapport_factures_point_des_cheques($date_debut,$date_fin,$prestataire,$compagnie,$numero_cheque,$banque);

                        //affichage de la vue
                        return view('ajax/rapports_statistiques/tableaux/resultat_cheques', $page_data);
                    break;
                    case 'factures_recues':
                            if($criteres_factures_recues=='pharmacie'){$criteres_factures_recues= 1 ;$categorie='PHARMACIES'; $titre='('.$categorie.')'; }
                            if($criteres_factures_recues=='clinique'){$criteres_factures_recues= 2 ;$categorie='CLINIQUES'; $titre='('.$categorie.')'; }
                            if($criteres_factures_recues=='remboursement_individuel'){$criteres_factures_recues= 3 ;$categorie='REMBOURSEMENT INDIV.'; $titre='('.$categorie.')'; }
                            if($criteres_factures_recues=='tout_confondu'){$criteres_factures_recues= 4 ;$categorie='TOUTES LES FACTURES RECUES'; $titre=''; }

                        $page_data['categorie'] =$categorie;
                        $page_data['title'] = "LISTE DES FACTURES RECUES ".$titre;
                        $page_data['result'] = $all_model->rapport_factures_point_factures_recues($date_debut,$date_fin,$prestataire,$compagnie,$criteres_factures_recues);

                        //affichage de la vue
                        return view('ajax/rapports_statistiques/tableaux/resultat_factures_recues', $page_data);
                    break;
                }
                break;
            case 'suivi_consommation':
                $typePrestataire = $req->input('typePrestataire') ?? "";
                $client = $req->input('client') ?? "";
                $grouperParClient = $req->input('grouperParClient') ?? "";
                $titre = '';
                $result = [];

                if($typePrestataire == 'clinique'){
                    $titre = 'ETAT DES CONSOMMATIONS CLIENT EN CLINIQUE';
                    $page_data['date_debut'] = $date_debut;
                    $page_data['date_fin'] = $date_fin;

                    switch ($grouperParClient) {
                        case '0':
                            $nomClient =$all_model->get_field_by_id('client','nomcli','numcli',$client);
                            $page_data['title'] = $titre;
                            $page_data['numcli'] = $client;
                            $page_data['nomcli'] = $nomClient ?? '';
                            $page_data['result'] = $all_model->get_consommation_periodique($date_debut,$date_fin,$typePrestataire,['client' => $client]);

                            return view('ajax/rapports_statistiques/tableaux/resultat_consommation_client_clinque', $page_data);
                            break;
                        case '1':
                            $page_data['title'] = $titre;
                            $page_data['result'] = $all_model->get_consommation_periodique($date_debut,$date_fin,$typePrestataire);
                            return view('ajax/rapports_statistiques/tableaux/resultat_consommation_client_groupe_clinque', $page_data);
                            break;
                        default:
                            # code...
                            break;
                    }
                }

                if($typePrestataire == 'pharmacie'){
                    $titre = 'ETAT DES CONSOMMATIONS CLIENT EN PHARMACIE';
                    $page_data['date_debut'] = $date_debut;
                    $page_data['date_fin'] = $date_fin;

                    switch ($grouperParClient) {
                        case '0':
                            $nomClient =$all_model->get_field_by_id('client','nomcli','numcli',$client);
                            $page_data['title'] = $titre;
                            $page_data['numcli'] = $client;
                            $page_data['nomcli'] = $nomClient ?? '';
                            $page_data['result'] = $all_model->get_consommation_periodique($date_debut,$date_fin,$typePrestataire,['client' => $client]);

                            return view('ajax/rapports_statistiques/tableaux/resultat_consommation_client_pharmacie', $page_data);
                            break;
                        case '1':
                            $page_data['title'] = $titre;
                            $page_data['result'] = $all_model->get_consommation_periodique($date_debut,$date_fin,$typePrestataire);
                            return view('ajax/rapports_statistiques/tableaux/resultat_consommation_client_groupe_pharmacie', $page_data);
                            break;
                        default:
                            # code...
                            break;
                    }
                }

                break;
            case 'pathologie_chronique_client':
                $client = $req->input('client') ?? "";
                $titre = 'ETAT PATHOLOGIE LOURDE PAR CLIENT';
                $page_data['title'] = $titre;
                $page_data['police'] = $police = $all_model->police_du_client($client);
                if (isset($police[0]) && isset($police[0]->polrempl)) {
                    $page_data['resultat'] = $all_model->donnees_etat_patho_par_client($police[0]->polrempl);
                } else {
                    $page_data['resultat'] = [];
                }
                return view('ajax/rapports_statistiques/tableaux/resultat_pathologie_chronique_client', $page_data);
                break;
            case 'detail_consommation_famille':
                    $typePrestataire = $req->input('typePrestataire') ?? "";
                    $matricule = $req->input('matricule') ?? "";
                    $numfam=substr($matricule, 4, -2);
                    $page_data['info_assure'] = $all_model->info_assure($matricule);
                    $titre = '';
                    $page_data['numfam'] = $numfam;

                    if($typePrestataire == 'clinique'){
                        $titre = 'DETAIL DES CONSOMMATIONS DE LA FAMILLE EN CLINIQUE';
                        $page_data['date_debut'] = $date_debut;
                        $page_data['date_fin'] = $date_fin;

                        $page_data['title'] = $titre;
                        $page_data['results'] = $all_model->get_consodetail_clinique($date_debut,$date_fin,$numfam);

                        return view('ajax/rapports_statistiques/tableaux/resultat_detail_consommation_famille_clinique', $page_data);

                        break;
                    }

                    if($typePrestataire == 'pharmacie'){
                        $titre = 'DETAIL DES CONSOMMATIONS DE LA FAMILLE EN PHARMACIE';
                        $page_data['date_debut'] = $date_debut;
                        $page_data['date_fin'] = $date_fin;

                        $page_data['title'] = $titre;
                        $page_data['results']= $all_model->get_consodetail_pharmacie($date_debut,$date_fin,$numfam);

                        return view('ajax/rapports_statistiques/tableaux/resultat_detail_consommation_famille_pharmacie', $page_data);

                        break;
                    }
                break;
            case 'consommation_client':
                    $prestataire = $req->input('prestataire') ?? "";
                    $client = $req->input('client') ?? "";

                    $titre = 'CONSOMMATIONS DES ASSURES D\'UN CLIENT EN PHARMACIE';
                    $page_data['date_debut'] = $date_debut;
                    $page_data['date_fin'] = $date_fin;

                    $page_data['title'] = $titre;
                    $page_data['codpresta'] = $prestataire ;
                    $page_data['police'] = $police = $all_model->police_du_client($client);
                    $page_data['nompresta'] = $all_model->get_field_by_id('presta','nompresta','codpresta',$prestataire);
                    $page_data['results'] = $all_model->get_consommation_client($police[0]->polrempl, $prestataire, $date_debut, $date_fin);

                    return view('ajax/rapports_statistiques/tableaux/resultat_consommation_client', $page_data);

                break;
            default:
                # code...
                break;
        }
    }

    public function impression_etats_stats($date_debut,$date_fin,$compagnie,$prestataire,$type_selectionnee,$criteres_factures_reglees)
    {
        $all_model = new All_model();
        // Variables optionnelles utilisées dans certains cas
        $numero_cheque = $numero_cheque ?? '';
        $banque = $banque ?? '';

        switch ($type_selectionnee) {
            case 'factures_reglees':
                if($criteres_factures_reglees=='cheque_remis'){$criteres_factures_reglees= 1 ; $titre='(CHEQUES REMIS)'; }
                if($criteres_factures_reglees=='cheque_non_remis'){$criteres_factures_reglees= 2 ; $titre='(CHEQUES NON REMIS)'; }
                if($criteres_factures_reglees=='cheque_remis_et_non_remis'){ $criteres_factures_reglees= 3; $titre=''; }
                $page_data['title'] = "LISTE DES FACTURES REGLEES ".$titre;
                $page_data['result'] = $all_model->rapport_factures_reglees($date_debut,$date_fin,$prestataire,$compagnie,$criteres_factures_reglees);
                //return view('ajax/rapports_statistiques/tableaux/resultat_factures_reglees', $page_data);
                # GENERATION DU PDF
               $pdf = PDF::loadView('ajax/rapports_statistiques/tableaux/resultat_factures_reglees', $page_data)->setPaper('a4', 'landscape');
               return $pdf->stream('Etats statistiques.pdf');
            break;
            case 'factures_non_reglees':
                if($criteres_factures_reglees=='deja_valide'){$criteres_factures_non_reglees= 1 ; $titre='(VALIDEES)'; }
                if($criteres_factures_reglees=='non_valide'){$criteres_factures_non_reglees= 2 ; $titre='(NON VALIDEES)'; }
                if($criteres_factures_reglees=='valide_et_non_valide'){$criteres_factures_non_reglees= 3 ; $titre=''; }
                $page_data['title'] = "LISTE DES FACTURES NON REGLEES ".$titre;
                $page_data['result'] = $all_model->rapport_factures_non_reglees($date_debut,$date_fin,$prestataire,$compagnie,$criteres_factures_non_reglees);

                //affichage de la vue
                //return view('ajax/rapports_statistiques/tableaux/resultat_factures_non_reglees', $page_data);
                # GENERATION DU PDF
               $pdf = PDF::loadView('ajax/rapports_statistiques/tableaux/resultat_factures_non_reglees', $page_data)->setPaper('a4', 'landscape');
               return $pdf->stream('Etats statistiques.pdf');
            break;
            case 'factures_payees':
                    if($criteres_factures_reglees=='par_client'){$criteres_factures_payees= 1 ; $titre='(PAR CLIENT)'; }
                    if($criteres_factures_reglees=='par_cheque'){$criteres_factures_payees= 2 ; $titre='(PAR CHEQUE)'; }
                    if($criteres_factures_reglees=='par_prestataire'){$criteres_factures_payees= 3 ; $titre='(PAR PRESTATAIRE)'; }
                $page_data['detail'] =$criteres_factures_payees;
                $page_data['title'] = "LISTE DES FACTURES PAYEES ".$titre;
                $page_data['result'] = $all_model->rapport_factures_remises($date_debut,$date_fin,$prestataire,$compagnie,$criteres_factures_payees);

                //affichage de la vue
                //return view('ajax/rapports_statistiques/tableaux/resultat_factures_payees', $page_data);
                # GENERATION DU PDF
               $pdf = PDF::loadView('ajax/rapports_statistiques/tableaux/resultat_factures_payees', $page_data)->setPaper('a4', 'landscape');
               return $pdf->stream('Etats statistiques.pdf');
            break;
            case 'cheques':

                $page_data['title'] = "POINT DES CHEQUES EDITES";
                $page_data['result'] = $all_model->rapport_factures_point_des_cheques($date_debut,$date_fin,$prestataire,$compagnie,$numero_cheque,$banque);

                //affichage de la vue
                //return view('ajax/rapports_statistiques/tableaux/resultat_cheques', $page_data);
                # GENERATION DU PDF
               $pdf = PDF::loadView('ajax/rapports_statistiques/tableaux/resultat_cheques', $page_data)->setPaper('a4', 'landscape');
               return $pdf->stream('Etats statistiques.pdf');
            break;
            case 'factures_recues':
                    if($criteres_factures_reglees=='pharmacie'){$criteres_factures_recues= 1 ;$categorie='PHARMACIES'; $titre='('.$categorie.')'; }
                    if($criteres_factures_reglees=='clinique'){$criteres_factures_recues= 2 ;$categorie='CLINIQUES'; $titre='('.$categorie.')'; }
                    if($criteres_factures_reglees=='remboursement_individuel'){$criteres_factures_recues= 3 ;$categorie='REMBOURSEMENT INDIV.'; $titre='('.$categorie.')'; }
                    if($criteres_factures_reglees=='tout_confondu'){$criteres_factures_recues= 4 ;$categorie='TOUTES LES FACTURES RECUES'; $titre=''; }

                $page_data['categorie'] =$categorie;
                $page_data['title'] = "LISTE DES FACTURES RECUES ".$titre;
                $page_data['result'] = $all_model->rapport_factures_point_factures_recues($date_debut,$date_fin,$prestataire,$compagnie,$criteres_factures_recues);

                //affichage de la vue
                //return view('ajax/rapports_statistiques/tableaux/resultat_factures_recues', $page_data);
                $pdf = PDF::loadView('ajax/rapports_statistiques/tableaux/resultat_factures_recues', $page_data)->setPaper('a4', 'landscape');
               return $pdf->stream('Etats statistiques.pdf');
            break;
        }
    }
}
