<?php

namespace App\Http\Controllers;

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
use Illuminate\Support\Facades\Session;
use PDF;


class verifications_universelle extends Controller
{
    
    
    private function bonExisteDansMedicservis(All_model $all_model, $numbon)
    {
        // Certains bons pharmacie sont stockés avec suffixe (A/B) dans medicservis.
        $candidats = [$numbon, $numbon.'A', $numbon.'B'];

        foreach ($candidats as $numero) {
            $trouve = $all_model->get_field_by_id('medicservis', 'numbon', 'numbon', $numero);
            if ($trouve) {
                return true;
            }
        }

        return false;
    }
    
    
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


    public function verification_matricule(Request $req)
    {
        $all_model = new All_model();
        $page_data['bandeau'] = "Informations de l'assuré";
        $matricule = $page_data['matricule'] = $req->input('matricule') ?? "";
        $menu = $page_data['menu'] = $req->input('menu') ?? "";

        # VERIFICATION DU MATRICULE DE L'ASSURE
        $infos_check = check_assure($matricule, $menu);

        if(empty($infos_check['adherent_array'][0]) || empty($infos_check['presta_array'][0]))
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Impossible de retrouver les informations de cet assuré.">
            ';
            exit();
        }

        $infos_assure = $page_data['infos_assure'] = $infos_check['adherent_array'][0];
        $infos_presta = $page_data['infos_presta'] = $infos_check['presta_array'][0];
        $page_data['table_de_tarification'] = $infos_check['table_de_tarification'];
        $infos_adherent_principal = recherche_adherent_principal($infos_assure->numfam);
        if(empty($infos_adherent_principal[0]))
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Les informations du titulaire de cette famille sont introuvables.">
            ';
            exit();
        }
        $page_data['infos_adherent_principal'] = $infos_adherent_principal[0];
        $matricule = $infos_assure->matricule;
        # TARIFICATION REGIME MUTUELLE
        $tarif_AM = $page_data['infos_presta']->tarif_AM;
        # TARIFICATION REGIME ASSURANCE
		$tarif_AP = $page_data['infos_presta']->tarif_AP;

        # Tarif souscrit par l'assuré
        $type_tarif	= $infos_assure->type_tarif;

        # Tarifs pratiqués (Prestataire)
        $infos_tarification = type_tarification($tarif_AP, $tarif_AM, $type_tarif) ;

        # Tarif appliqué à l'assuré
        $page_data['tarificationA'] = $infos_tarification['tarificationA'];

        # Recherche des informations de l'assuré habilité pour la consultation
		$retourInfosAssureHabilite = $all_model->getInfosAssureHabilite($matricule);

        if(empty($retourInfosAssureHabilite[0]))
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Aucune garantie active n’est configurée pour cet assuré.">
            ';
            exit();
        }
        $page_data['infosAssureHabilite'] = $infosAssureHabilite = $retourInfosAssureHabilite[0];

        #Prestatations & tarisfs de consultation parametrés dans le centre pour l'assuré
        //$page_data['tarifs'] = $all_model->getInfosTarif($infos_tarification['table_de_tarification'], $infos_assure->codprod, $infos_presta->codpresta);

        # Recherche du taux à appliquer
        $taux = 0;
        $typeEtablissementPresta = 0 ;

        $typeEtablissementPresta = $infos_presta->codtypets ;

        switch ($typeEtablissementPresta) {
            case 1:
                $taux = $infosAssureHabilite->tauxpol;;
                break;
            case 2:
                $taux = $infosAssureHabilite->tauxpub;
                break;

            default:
                $taux = 0 ;
                break;
        }

        $page_data['tauxApplique'] = $taux;

        # PHOTO DE L'ASSURE
        $type = 'imagesogemad';
        $id = ucwords($matricule);
        # $page_data['image_link'] = $admin_model->get_image_url($type, $id);
        $page_data['image_link'] = photo_assure($matricule);

        # SI NOUS SOMMES DANS LA RUBRIQUE CONSULTATION CLINIQUE
        if($menu == 'consultation_clinique')
        {
            #Liste des garanties de consultations
            $page_data['prestations'] = $all_model->getInfosGarantie('CONS');

            $new_gestion = $infos_presta->new_gestion ;
            switch ($new_gestion) {
                case 0:
                    $table_1 = 'medecin';
                    $id_name = 'codpresta';
                    $id = $infos_presta->codpresta ;
                    $page_data['medecins'] = $all_model->get_table_where($table_1,$id_name, $id) ;

                    $table_2 = 'affection';
                    $page_data['affections'] = $all_model->get_table($table_2) ;

                    $table_3 = 'pharmaprod';
                    $page_data['medicaments'] = $all_model->get_table($table_3) ;

                    $page_data['numbon'] = '';

                    $page_data['disabled'] =  '';

                    break;

                case 1:

                    $page_data['disabled'] = 'disabled';

                    $gestion_par_service = $infos_presta->gestion_par_service;

                    $codeservice = 3;

                    $date_new_gestion = $infos_presta->date_new_gestion;

                    $retour_new_gestion_bon = bonChronologiqueDisponible($gestion_par_service,$codeservice,$date_new_gestion);

                    $status = $retour_new_gestion_bon['status'];

                    if($status == 'error')
                    {
                        $page_data['numbon'] = $retour_new_gestion_bon['bon_a_utilise'];

                        $flash_feedback = $retour_new_gestion_bon['message'];
                    }
                    else
                    {
                        $page_data['numbon'] = $retour_new_gestion_bon['bon_a_utilise'];

                        $flash_feedback = $retour_new_gestion_bon['message'];

                    }
                    break;

                default:
                    # code...
                    break;
            }
            return view('ajax/clinique/consultation_clinique/resultat_recherche_assure', $page_data);
        }

        # SI NOUS SOMMES DANS LA RUBRIQUE CONSULTATION CLINIQUE BON NUMERIQUE
        if($menu == 'consultation_clinique_numerique')
        {
            #Liste des garanties de consultations
            $page_data['prestations'] = $all_model->getInfosGarantie('CONS');
            $page_data['infos_presta'] = $infos_presta ;

            $page_data['disabled'] = 'disabled';

            $gestion_par_service = $infos_presta->gestion_par_service;

            $codeservice = 3;

            $date_new_gestion = $infos_presta->date_new_gestion;

            $retour_new_gestion_bon = bonChronologiqueDisponible($gestion_par_service,$codeservice,$date_new_gestion);

            // Wills :::: Mon bout de code  // Code déplacé lors de l'enregistrement
            # VERIFIONS SI LE CENTRE FAIT DU 0 BON ET EST EN RUPTURE DE STOCK, SI OUI ALORS ON SELECTIONNE OU GENERE UNE SORTIE AUTOMATIQUE // Wills
            // if(session()->get('userdata')['sans_bon'] == 1){
            //     if($retour_new_gestion_bon['resteStock'] <= 0){
            //         # ON DECLENCHE LE PROCESSUS D'APPROVISIONNEMENT AUTOMATIQUE
            //         distribution_automatique(session()->get('userdata')['user_codpresta']);
            //         //$retour_new_gestion_bon = bonChronologiqueDisponible($gestion_par_service,$codeservice,$date_new_gestion);
            //     }else{
            //         # ON LAISSE COULER LE PROCESSUS NORMAL
            //     }
            // }
            // Wills :::: Mon bout de code

            $table_1 = 'medecin';
            $id_name = 'codpresta';
            $id = $infos_presta->codpresta ;
            $page_data['medecins'] = $all_model->get_table_where($table_1,$id_name, $id) ;

            $table_2 = 'affection';
            $page_data['affections'] = $all_model->get_table($table_2) ;

            $table_3 = 'pharmaprod';
            $page_data['medicaments'] = $all_model->get_table($table_3) ;

            $page_data['numbon'] = '';

            $page_data['disabled'] =  '';

            return view('ajax/clinique/consultation_clinique/resultat_recherche_assure_bon_numerique', $page_data);
        }

        # SI NOUS SOMMES DANS LA RUBRIQUE HOSPIT MATERNITE
        if($menu == 'hospit_maternite')
        {
            $page_data['nature_prise_charge'] = $all_model->get_table('nature_prise_charge') ?? "";
            $page_data['type_prise_charge'] = $all_model->get_table('type_prise_charge') ?? "";
            return view('ajax/clinique/hospit_maternite/resultat_recherche_assure', $page_data);
        }

        # SI NOUS SOMMES DANS LA RUBRIQUE HOSPIT MATERNITE EN BUREAU DIRECT
        if($menu == 'hospit_maternite_bureau_direct')
        {
            $page_data['nature_prise_charge'] = $all_model->get_table('nature_prise_charge') ?? "";
            $page_data['type_prise_charge'] = $all_model->get_table('type_prise_charge') ?? "";
            $page_data['prestataires'] = $all_model->get_table_where('presta', 'actif', 1) ?? "";
            return view('ajax/traiter_demandes/page_traitement_hospit_maternite_soins_dentaires_en_bureau_direct', $page_data);
        }

        # SI NOUS SOMMES DANS LA RUBRIQUE ANALYSE & RADIO
        if($menu == 'analyse_radio')
        {
            $tableTarifPresta = $infos_check['table_de_tarification'] ;
            $tableTarifAssure = $infos_tarification['table_assure'] ;
            $codeProduit = $infos_assure->codprod ;
            $codePrestataire = $infos_presta->codpresta ;

            $page_data['codeProduit'] = $codeProduit ;
            $page_data['tableTarif'] = $tableTarifPresta ;
            $page_data['codePrestataire'] = $codePrestataire ;
            $page_data['typeTarif'] = $infos_assure->type_tarif ;

                $page_data['valeur_b'] = 0 ;

                $page_data['valeur_z'] = 0 ;

                # LA VALEUR DU "PSANG" POUR LE PRELEVEMENT VENANT DE LA TABLE DU CENTRE CONNECTE
                $codeGarantie = 'PSANG' ;
                switch ($infos_presta->tarifdouble) {
                    case '0':
                        $infosTarifsPresta = $all_model->getTarifs($tableTarifPresta, $codePrestataire, $codeGarantie) ;
                        $infosTarifsAssure = $all_model->getTarifs($tableTarifAssure, $codePrestataire, $codeGarantie) ;
                        break;
                    case '1':
                        $infosTarifsPresta = $all_model->getTarifs($tableTarifPresta, $codePrestataire, $codeGarantie, ['codeProduit' => $codeProduit]) ;
                        $infosTarifsAssure = $all_model->getTarifs($tableTarifAssure, $codePrestataire, $codeGarantie, ['codeProduit' => $codeProduit]) ;
                        break;

                    default:
                        $infosTarifsPresta = $all_model->getTarifs($tableTarifPresta, $codePrestataire, $codeGarantie) ;
                        $infosTarifsAssure = $all_model->getTarifs($tableTarifAssure, $codePrestataire, $codeGarantie) ;
                    break;
                }


                if(!empty(($infosTarifsPresta) && ($infosTarifsAssure))){
					$page_data['valeur_psang'] = $infosTarifsPresta[0]->mtjour;
                    $differencePrelevement = ($infosTarifsPresta[0]->mtjour) - ($infosTarifsAssure[0]->mtjour);
                    if($differencePrelevement >= 0){
                        $page_data['differencePrelevement'] = $differencePrelevement;
                    }else{
                        $page_data['differencePrelevement'] = 0;
                    }

				}else{
					$page_data['valeur_psang'] = 0 ;
                    $page_data['differencePrelevement'] = 0;
				}

            return view('ajax/clinique/analyse_radio/resultat_recherche_assure', $page_data);
        }

        # SI NOUS SOMMES DANS LA RUBRIQUE DEMANDE DE SOINS DENTAIRES
        if($menu == 'demande_soins_dentaires')
        {
            # VIDE LA TABLE TEMPORAIRE DES DENTS AJOUTEES
            supprime('denttemp', 'login', session()->get('userdata')['user_name']);

            $page_data['liste_soins_dentaire'] = $all_model->get_table('liste_soins_dentaire') ?? "";
            return view('ajax/soins_dentaires/demande_soins_dentaires/resultat_recherche_assure', $page_data);
        }

        # SI NOUS SOMMES DANS LA RUBRIQUE ANALYSE & RADIO EN BUREAU DIRECT
        if($menu == 'analyse_radio_bureau_direct')
        {
            $tableTarifPresta = $infos_check['table_de_tarification'] ;
            $tableTarifAssure = $infos_tarification['table_assure'] ;
            $codeProduit = $infos_assure->codprod ;

            $page_data['codeProduit'] = $codeProduit ;
            $page_data['tableTarif'] = $tableTarifPresta ;
            $page_data['typeTarif'] = $infos_assure->type_tarif ;

            $page_data['valeur_b'] = 0 ;

            $page_data['valeur_z'] = 0 ;
            $page_data['valeur_psang'] = 0 ;
            $page_data['differencePrelevement'] = 0;

            $page_data['prestataires'] = $all_model->get_liste_presta_sanitaire() ?? "";
            return view('ajax/traiter_demandes/page_traitement_analyse_radio_en_bureau_direct', $page_data);
        }
    }

    public function previsualiser_demande(Request $req)
    {
        $validated = $req->validate([
            'num_demande' => ['required', 'string', 'max:100'],
        ]);

        $all_model = new All_model();
        $donnees = $all_model->info_de_la_demande_analyse_radio($validated['num_demande']);

        if (empty($donnees)) {
            abort(404, 'Cette demande est introuvable.');
        }

        return view('ajax/traiter_demandes/apercu_analyse_radio', [
            'donnees' => $donnees,
            'examens_demandes' => $all_model->get_table_where('examendemande', 'numdemande', $validated['num_demande']),
            'num_demande' => $validated['num_demande'],
        ]);
    }

    public function traiter_demande(Request $req)
    {
        $all_model = new All_model();
        $page_data['type_demande'] = $type_demande = $page_data['type_demande'] = $req->input('type_demande') ?? "";
        $num_demande = $page_data['num_demande'] = $req->input('num_demande') ?? "";

        # AFFICHAGE DE LA PAGE DE TRAITEMENT DES ANALYSES ET RADIOS
        if($type_demande == 'analyse_radio')
        {
            $page_data['bandeau'] = "Traitement des prises en charge d'analyse et radio";
            # RECUPERATION DES DONNEES
            $donnees_demande = $page_data['donnees'] = $all_model->info_de_la_demande_analyse_radio($num_demande);
            $page_data['examens_demandes'] = $all_model->get_table_where('examendemande', 'numdemande', $num_demande);
            $page_data['type_historique'] = 'analyse_radio';
            // var_dump($donnees_demande); exit;

            # SIGNALER QU'UN UTILISATEUR EST EN TRAIN DE TRAITER LA DEMANDE
            if(!$donnees_demande[0]->login_traitement_en_cours)
            {
                $donnees = array('login_traitement_en_cours' => session()->get('userdata')['user_name']);
                $all_model->update_ligne('demandeprischar', $donnees, 'numdemande', $num_demande);
            }

            return view('ajax/traiter_demandes/page_traitement_analyse_radio', $page_data);
        }

        # AFFICHAGE DE LA PAGE DE TRAITEMENT DES HOSPIT & MATERNITE
        if($type_demande == 'hospit_maternite')
        {
            $page_data['bandeau'] = "Traitement des prises en charge d'hospitalisation, maternité, rééducation, chirugie, mise en observation et soins infirmiers";
            # RECUPERATION DES DONNEES
            $donnees_demande = $page_data['donnees'] = $all_model->info_de_la_demande_hospit_maternite($num_demande);
            $page_data['type_historique'] = 'hospit_maternite';

            # SIGNALER QU'UN UTILISATEUR EST EN TRAIN DE TRAITER LA DEMANDE
            if(!$donnees_demande[0]->login_traitement_en_cours)
            {
                $donnees = array('login_traitement_en_cours' => session()->get('userdata')['user_name']);
                $all_model->update_ligne('demandeprischar', $donnees, 'numdemande', $num_demande);
            }
            return view('ajax/traiter_demandes/page_traitement_hospit_maternite_soins_dentaires', $page_data);
        }

        # AFFICHAGE DE LA PAGE DE TRAITEMENT DES SOINS DENTAIRES
        if($type_demande == 'dentaire')
        {
            $page_data['bandeau'] = "Traitement de la prise en charge de soins dentaires";
            # RECUPERATION DES DONNEES
            $donnees_demande = $page_data['donnees'] = $all_model->info_de_la_demande_dentaire($num_demande);
            $page_data['type_historique'] = 'dentaire';

            # SIGNALER QU'UN UTILISATEUR EST EN TRAIN DE TRAITER LA DEMANDE
            if(!$donnees_demande[0]->login_traitement_en_cours)
            {
                $donnees = array('login_traitement_en_cours' => session()->get('userdata')['user_name']);
                $all_model->update_ligne('dentaire', $donnees, 'numdemandedent', $num_demande);
            }
            return view('ajax/traiter_demandes/page_traitement_hospit_maternite_soins_dentaires', $page_data);
        }
    }

    public function supprime(Request $req)
    {
        $all_model = new All_model();
        $table = $req->input('table') ?? "";
        $id = $req->input('id') ?? "";
        $valeur_id  = $req->input('valeur_id') ?? "";

        if($table == 'client')
        {
            $verification = $all_model->verifions_si_un_assure_du_client_a_consomme($valeur_id);
            if(count($verification) > 0)
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Au moins un assuré de cette société a été créé.<br> Il est donc impossible de supprimer ce client.">
                ';
                exit();
            }else
            {
                # RECUPERATION DE LA POLICE
                $polices = $all_model->get_table_where('police', 'numcli', $valeur_id);
                $produits = $all_model->get_table_where('produit', 'numcli', $valeur_id);

                supprime('client', 'numcli', $valeur_id);
                supprime('police', 'numcli', $valeur_id);
                supprime('produit', 'numcli', $valeur_id);

                # SUPPRESSION DES AVENANTS DU CLIENT
                if(count($polices) > 0){supprime('avenant', 'polrempl', $polices[0]->polrempl);}

                # SUPPRESSION DES GARANTIES DES PRODUITS DU CLIENT
                foreach($produits as $value)
                {
                    supprime('garantieproduit', 'codprod', $value->codprod);
                }
                Session::forget('infos_client_en_memoire');
                exit();
            }
        }

        if($table == 'garantieproduit')
        {
            $verification = $all_model->verifions_si_un_assure_cree_pour_ce_produit($valeur_id);
            if(count($verification) > 0)
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Au moins un assuré a été créé avec ce produit.<br> Il est donc impossible d\'effectuer cette suppression.">
                ';
                exit();
            }else
            {
                supprime('garantieproduit', 'codprod', $valeur_id);
                exit();
            }
        }

        # SUPPRESSION
        // Special handling for detaildentaire: recalcule et met à jour le montant dans dentaire
        if($table == 'detaildentaire')
        {
            $ligne = $all_model->get_table_where('detaildentaire', 'iddent', $valeur_id);
            if(count($ligne) === 0)
            {
                return response()->json(['status' => 'error', 'message' => 'Traitement introuvable']);
            }

            $numDemande = $ligne[0]->numdemandedent;

            // Supprimer la ligne
            supprime('detaildentaire', 'iddent', $valeur_id);

            // Recalculer le total restant pour la demande
            $lignes_restantes = $all_model->get_table_where('detaildentaire', 'numdemandedent', $numDemande);
            $nouveau_total = 0;
            foreach($lignes_restantes as $lr)
            {
                $nouveau_total += ($lr->valeur_d_z * $lr->cotation);
            }

            // Mettre à jour le montant dans la table dentaire
            $all_model->update_ligne('dentaire', ['montant' => $nouveau_total], 'numdemandedent', $numDemande);

            return response()->json(['status' => 'success', 'montant' => $nouveau_total]);
        }
        supprime($table, $id, $valeur_id);

        # AFFICHAGE DES DONNEES TEMPORAIRES DES DENTS
        if($table == 'denttemp')
        {
            $page_data['valeur_z'] = 0;
            $page_data['valeur_d'] = 0;
            $page_data['donnees'] = $all_model->get_table_where('denttemp', 'login', session()->get('userdata')['user_name']);
            return view('ajax/soins_dentaires/demande_soins_dentaires/dents_ajoutees_temp', $page_data);
        }
    }

    /**
     * Vérifie si un traitement dentaire est déjà présent pour le même assuré (doublon)
     * Reçoit: matricule, nomdent, traitementdent, numdemandedent (optionnel à exclure)
     */
    public function check_traitement_dentaire(Request $req)
    {
        $all_model = new All_model();
        $matricule = $req->input('matricule') ?? '';
        $nomdent = $req->input('nomdent') ?? '';
        $traitement = $req->input('traitement') ?? '';
        $datedemande = $req->input('datedemande') ?? '';
        $exclude_num = $req->input('exclude_num') ?? '';

        if(empty($matricule) || empty($nomdent) || empty($traitement))
        {
            return response()->json(['exists' => false]);
        }

        // Cherche dans detaildentaire les lignes pour ce matricule, même dent et même traitement
        // Normaliser la comparaison sur nomdent pour être insensible à la casse et aux espaces
        $params = ['matricule' => $matricule, 'nomdent' => trim(mb_strtolower($nomdent)), 'traitement' => $traitement];
        $sql = "SELECT * FROM detaildentaire WHERE matricule = :matricule AND traitementdent = :traitement AND TRIM(LOWER(nomdent)) = :nomdent";
        $bindings = $params;

        // Si une date est fournie, ne considérer que les traitements à la même date
        if(!empty($datedemande)) {
            $sql .= " AND datedemande = :datedemande";
            $bindings['datedemande'] = $datedemande;
        }

        if(!empty($exclude_num))
        {
            $sql .= " AND numdemandedent != :exclude_num";
            $bindings['exclude_num'] = $exclude_num;
        }

        $result = \DB::select($sql, $bindings);

        $exists = count($result) > 0;

        if ($exists) {
            // detaildentaire ne contient pas forcément la colonne datedemande ;
            // récupérer la date sur la table parente `dentaire` via numdemandedent
            $dateFound = null;
            $numDemande = $result[0]->numdemandedent ?? null;
            if (!empty($numDemande)) {
                $parent = $all_model->get_table_where('dentaire', 'numdemandedent', $numDemande);
                if (!empty($parent[0]) && isset($parent[0]->datedemande)) {
                    $dateFound = $parent[0]->datedemande;
                }
            }

            // Formatage robuste : utiliser date_fr si disponible, sinon fallback sur date('d/m/Y')
            $dateFormatted = null;
            if ($dateFound) {
                if (function_exists('date_fr')) {
                    $dateFormatted = date_fr($dateFound);
                } else {
                    $ts = strtotime($dateFound);
                    if ($ts !== false) {
                        $dateFormatted = date('d/m/Y', $ts);
                    } else {
                        $dateFormatted = $dateFound;
                    }
                }
            }

            return response()->json([
                'exists' => true,
                'datedemande' => $dateFound,
                'datedemande_fr' => $dateFormatted
            ]);
        }

        return response()->json(['exists' => false]);
    }
    
    public function annule_prise_en_charge(Request $req)
    {
        $all_model = new All_model();
        $num_prise_en_charge = $req->input('num_prise_en_charge') ?? "";
        $motif_annule = $req->input('motif_annule') ?? "";

        # ANNULATION
        annule($num_prise_en_charge, $motif_annule);
    }

    public function offcanvas_universel(Request $req)
    {
        $all_model = new All_model();

        $page_data['parametre'] = $parametre = $req->input('parametre') ?? "";
        $page_data['table'] = $table = $req->input('table') ?? "";
        $page_data['champ_bd'] = $champ_bd = $req->input('champ_bd') ?? "";
        $page_data['numbon'] = $numbon = $req->input('numbon') ?? "";
        $page_data['matricule'] = $matricule = $req->input('matricule') ?? "";
        $page_data['nomassure'] = $nomassure = $req->input('nomassure') ?? "";

        if($parametre == "verdict")
        {
            $page_data['examens_demandes'] = $all_model->get_table_where('examendemande', 'numdemande', $numbon);
            return view('ajax/formulaires_universels/offcanvas/verdict', $page_data);
        }

        if($parametre == "envoi_code_validation")
        {
            $infos_code_validation = $all_model->get_table_where($table, 'numdemande', $numbon);
            if(count($infos_code_validation) === 0){echo "<br><br><br><center><strong>Cette prise en charge a été traitée en bureau direct.</center></strong>"; exit();}
            $page_data['contact'] = $champ_bd;
            $page_data['message'] = "Prise en charge No ".$numbon." accordée. Code: ".$infos_code_validation[0]->codevalidation;
            return view('ajax/formulaires_universels/offcanvas/envoi_code_validation', $page_data);
        }

        if($parametre == "renvoi_message_refus")
        {
            $page_data['contact'] = $champ_bd;
            $page_data['message'] = "Prise en charge No ".$numbon." refusée. Motif : ".$table;
            $page_data['matricule'] = $matricule;
            $page_data['nomassure'] = $nomassure;
            $page_data['numbon'] = $numbon;
            return view('ajax/formulaires_universels/offcanvas/envoi_code_validation', $page_data);
        }

        if($parametre == "details_analyses_radios_validees_refusees")
        {
            $numbon = $table;
            $page_data['examens_demandes'] = $all_model->get_table_where('examendemande', 'numdemande', $numbon);
            $page_data['examens_accordes'] = $all_model->get_table_where('detailanal', 'numbonanal', $numbon);
            return view('ajax/formulaires_universels/offcanvas/details_analyse_radios_valides', $page_data);
        }

        if($parametre == "details_analyses_radios_validees_montants")
        {
            $numbon = $table;
            $page_data['examens_demandes'] = $all_model->get_table_where('examendemande', 'numdemande', $numbon);
            $page_data['examens_accordes'] = $all_model->get_table_where('detailanal', 'numbonanal', $numbon);
            return view('ajax/formulaires_universels/offcanvas/details_analyse_radios_valides_montants', $page_data);
        }


        if($parametre == "details_refus")
        {
            $numbon = $table;
            $sql = "SELECT demandeprischar.matricule, demandeprischar.numdemande, nomassure, nompresta,
                    demandeprischar.date, demandeprischar.heure, nomcli, demandeprischar.tel as contact_patient,
                    motifrefus, daterefus, heurerefus, user_refus, demandeprischar.observation,
                    demandeprischar.renseigclini, demandeprischar.motifhospit
                    FROM demandeprischar
                    LEFT JOIN adherent ON demandeprischar.matricule = adherent.matricule
                    LEFT JOIN presta ON demandeprischar.codpresta = presta.codpresta
                    LEFT JOIN police ON adherent.polrempl = police.polrempl
                    LEFT JOIN client ON police.numcli = client.numcli
                    WHERE demandeprischar.numdemande = ?";
            $result = \DB::select($sql, [$numbon]);
            if(count($result) > 0) {
                $page_data['demande'] = $result[0];
                $page_data['numdemande'] = $numbon;
                $page_data['all_model'] = $all_model;

                // Détermination du type de demande (ANA/RAD ou autre)
                $is_ana_rad = (strpos($numbon, 'ANA') === 0 || strpos($numbon, 'RAD') === 0);
                $page_data['is_ana_rad'] = $is_ana_rad;
                if($is_ana_rad) {
                    $result_details = "SELECT * FROM examendemande where numdemande = ?";
                    $page_data['details_anals'] = $results_tests = \DB::select($result_details, [$numbon]);
                }
            } else {
                // Si non trouvé dans demandeprischar, essayer la table dentaire (soins dentaires)
                $sql2 = "SELECT dentaire.matricule, dentaire.numdemandedent as numdemande, nomassure, nompresta,
                        dentaire.datedemande as date, dentaire.heuredemande as heure, nomcli, dentaire.contactpatient as contact_patient,
                        motifrefus, dentaire.daterefus as daterefus, dentaire.heurerefus as heurerefus, dentaire.user_refus as user_refus,
                         '' as renseigclini, '' as motifhospit
                        FROM dentaire
                        LEFT JOIN adherent ON dentaire.matricule = adherent.matricule
                        LEFT JOIN presta ON dentaire.prestataire = presta.codpresta
                        LEFT JOIN police ON adherent.polrempl = police.polrempl
                        LEFT JOIN client ON police.numcli = client.numcli
                        WHERE dentaire.numdemandedent = ?";
                $result2 = \DB::select($sql2, [$numbon]);
                if(count($result2) > 0) {
                    $page_data['demande'] = $result2[0];
                    $page_data['numdemande'] = $numbon;
                    $page_data['all_model'] = $all_model;
                    $page_data['is_ana_rad'] = false;
                    $page_data['is_dentaire'] = true;
                } else {
                    echo "<br><br><br><center><strong>Demande refusée non trouvée.</strong></center>";
                    exit();
                }
            }
            return view('ajax/formulaires_universels/offcanvas/details_refus', $page_data);
        }
            
        
        if($parametre == "annuler_prise_en_charge")
        {
            $numbon = $table;
            $page_data['examens_demandes'] = $all_model->get_table_where('examendemande', 'numdemande', $numbon);
            $page_data['examens_accordes'] = $all_model->get_table_where('detailanal', 'numbonanal', $numbon);
            return view('ajax/formulaires_universels/offcanvas/form_annuler_prise_en_charge', $page_data);
        }

        if($parametre == "facturation_interne")
        {
            $page_data['examens_demandes'] = $all_model->get_table_where('examendemande', 'numdemande', $numbon);
            return view('ajax/formulaires_universels/offcanvas/facturation_interne', $page_data);
        }

        if($parametre == "ouverture_de_caisse")
        {
            $page_data['donnees_derniere_ouverture_fermeture_caisse'] = $all_model->derniere_ouverture_fermeture_caisse();
            $page_data['page_retour'] = $table;
            // var_dump($page_data['donnees_derniere_ouverture_fermeture_caisse']); exit;
            return view('ajax/_siege/service_comptabilite/encaissement/form_ouverture_caisse', $page_data);
        }

        if($parametre == "fermeture_de_caisse")
        {
            $page_data['total_entree'] = $total_entree = $all_model->bilan_du_jour(dateheure(3), 'enc');
            $page_data['total_sortie'] = $total_sortie = $all_model->bilan_du_jour(dateheure(3), 'sortie');
            // var_dump($total_sortie); exit;
            return view('ajax/_siege/service_comptabilite/encaissement/form_fermeture_caisse', $page_data);
        }

        if($parametre == "ajouter_sinistre_prestataire")
        {
            $page_data['codpresta'] = $codpresta = $table;
            $page_data['numeros_reglement'] = $all_model->liste_reglement_ajout_possible($codpresta);
            $page_data['typefacture'] = $all_model->get_typefacture();
            $page_data['clients'] = $all_model->get_table_where('client', 'portefeuil', '1');
            $page_data['medecins'] = $all_model->get_table_where('medecin', 'codpresta', '1');

            # CHARGEMENT DE LA VUE
            return view('ajax/_siege/service_sinistre/saisir_bon/form_ajout_sinistre', $page_data);
        }

        if($parametre == "rechercher_sinistre")
        {
            $numrecep = $champ_bd;
            $codpresta = $table;
            $page_data['donnees'] = $donnees = $all_model->recuperation_sinistre_de_recherche($numrecep);

            if(count($donnees) === 0)
            {
                echo '
                        <br><br><br><br><br><br>
                        <span style="font-size: 13pt; color: red; font-weight: bold;">
                            Numéro de sinistre incorrect, veuillez vérifier et essayer à nouveau.
                        </span>
                    ';
                exit();
            }

            if($donnees[0]->typfact == 4)
            {
                echo '
                        <br><br><br><br><br><br>
                        <span style="font-size: 13pt; color: red; font-weight: bold;">
                            Facture générée, impossible de saisir des bons
                        </span>
                    ';
                exit();
            }

            if($donnees[0]->codpresta != $codpresta)
            {
                echo '
                    <br><br><br><br><br><br>
                    <span style="font-size: 13pt; color: red; font-weight: bold;">
                        Ce numéro de sinistre n\'appartient pas au prestataire sélectionné ci-dessus.<br> Impossible donc de traitrer cette facture en ce moment.
                    </span>
                ';
                exit();
            }

            if(($donnees[0]->archive == 1)||($donnees[0]->remise == 1)||($donnees[0]->regler == 1)||($donnees[0]->valide == 1))
            {
                echo '
                    <br><br><br><br><br><br>
                    <span style="font-size: 13pt; color: red; font-weight: bold;">
                        Facture déjà validée, impossible d\'apporter des modifications.
                    </span>
                ';
                exit();
            }

            if(($donnees[0]->typfact != 4)&&($donnees[0]->traite == 1))
            {
                echo '
                        <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        <br><br><br><br><br><br>
                        <span style="font-size: 13pt; color: red; font-weight: bold;">
                            Factures déjà traitée, impossible d\'apporter des modifications
                        </span>
                    ';
                exit();
            }

            $conversion_objet_en_tableau = (array) $donnees[0];
            echo '
                    <button style="display: none;" id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    <button style="display: none;" id="montrer_les_details_du_sinitre_recherche" onclick="montrer_les_details_du_sinitre_a_saisir('.htmlspecialchars(json_encode($conversion_objet_en_tableau)).');" type="button"></button>
                ';
        }

        if($parametre == "rechercher_facture_existante")
        {
            $page_data['codpresta'] = $table;
            return view('ajax/_siege/service_sinistre/factures_manuelles/form_rechercher_factures_existantes', $page_data);
        }

        if($parametre == "stock_bon_assure_presta")
        {
            echo '<div class="offcanvas-header">
                        <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>';

            echo '<div style="overflow:auto; height:100%;">
                        <div id="div_body_offcanvas" class="offcanvas-body my-auto mx-0 flex-grow-0">';

                    if($table == 'prestataire')
                    {
                        # VERIFICATION DU STOCK DU PRESTATAIRE
                        $donnee_stock = $all_model->stock_prestataire($champ_bd);

                        $nombre_utilise = 0;
                        $total_restant = 0;
                        foreach($donnee_stock as $value)
                        {
                            # AFFICHAGE PREMIER CODE SORTIE
                            echo '<button style="width: 100%;" type="button" class="btn btn-dark waves-effect waves-light mb-1">'.$value->codesortie.'</button>';
                            echo '<span style="font-size: 13pt; width: 100%;" class="badge bg-label-dark mb-1"><strong>Date de sortie : '.date_fr($value->dateremise).'</strong></span>';
                            echo '<span style="font-size: 13pt; width: 100%;" class="badge bg-label-dark mb-1"><strong>Quantité sortie : '.$value->qtitesortie.'</strong></span>';

                            # LES BONS SORTIS
                            $detail_sortie = $all_model->get_table_where('tdetailbon', 'codesortie', $value->codesortie);

                            $consultation = '';
                            $pharmacie = '';
                            foreach($detail_sortie as $value_sortie)
                            {
                                # VERIFICATION CONSULTATION
                                $numbon_trouve = $all_model->get_field_by_id('bon', 'numbon', 'numbon', $value_sortie->numbon);
                                if($numbon_trouve){ $nombre_utilise++; $consultation = 'oui'; }

                                # VERIFICATION PHARMACIE
                                if($consultation == '')
                                {
                                    $numbon_trouve = $this->bonExisteDansMedicservis($all_model, $value_sortie->numbon);
                                    if($numbon_trouve){ $nombre_utilise++; $pharmacie = 'oui'; }
                                }

                                # VERIFICATION DECOMPT
                                if($pharmacie == '')
                                {
                                    $numbon_trouve = $all_model->verifie_sortie_decompt($value_sortie->numbon);
                                    if(count($numbon_trouve) > 0){ $nombre_utilise++; }
                                }
                            }

                            $restant = $value->qtitesortie - $nombre_utilise;
                            echo '<span style="font-size: 13pt; width: 100%;" class="badge bg-label-dark mb-1"><strong>Quantité utilisée : '.$nombre_utilise.'</strong></span>';
                            echo '<button style="width: 100%;" type="button" class="btn btn-success waves-effect waves-light">Quantité restante : '.$restant.'</button>';
                            $nombre_utilise = 0;
                            $total_restant += $restant;
                            echo '<hr>';
                        }
                        echo '<hr><span style="font-size: 13pt; width: 100%; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8)" class="badge bg-label-danger mb-1"><strong>Quantité totale restante : '.$total_restant.'</strong></span>';
                    }

                    if($table == 'assure')
                    {
                        # VERIFICATION DU STOCK DU PRESTATAIRE
                        $donnee_stock = $all_model->stock_assure($champ_bd);

                        $nombre_utilise = 0;
                        $total_restant = 0;
                        foreach($donnee_stock as $value)
                        {
                            # AFFICHAGE PREMIER CODE SORTIE
                            echo '<button style="width: 100%;" type="button" class="btn btn-dark waves-effect waves-light mb-1">'.$value->codesortie.'</button>';
                            echo '<span style="font-size: 13pt; width: 100%;" class="badge bg-label-dark mb-1"><strong>Date de sortie : '.date_fr($value->dateremise).'</strong></span>';
                            echo '<span style="font-size: 13pt; width: 100%;" class="badge bg-label-dark mb-1"><strong>Quantité sortie : '.$value->qtitesortie.'</strong></span>';

                            # LES BONS SORTIS
                            $detail_sortie = $all_model->get_table_where('tdetailbon', 'codesortie', $value->codesortie);

                            $consultation = '';
                            $pharmacie = '';
                            foreach($detail_sortie as $value_sortie)
                            {
                                # VERIFICATION CONSULTATION
                                $numbon_trouve = $all_model->get_field_by_id('bon', 'numbon', 'numbon', $value_sortie->numbon);
                                if($numbon_trouve){ $nombre_utilise++; $consultation = 'oui'; }

                                # VERIFICATION PHARMACIE
                                if($consultation == '')
                                {
                                    $numbon_trouve = $this->bonExisteDansMedicservis($all_model, $value_sortie->numbon);
                                    if($numbon_trouve){ $nombre_utilise++; $pharmacie = 'oui'; }
                                }

                                # VERIFICATION DECOMPT
                                if($pharmacie == '')
                                {
                                    $numbon_trouve = $all_model->verifie_sortie_decompt($value_sortie->numbon);
                                    if(count($numbon_trouve) > 0){ $nombre_utilise++; }
                                }
                            }

                            $restant = $value->qtitesortie - $nombre_utilise;
                            echo '<span style="font-size: 13pt; width: 100%;" class="badge bg-label-dark mb-1"><strong>Quantité utilisée : '.$nombre_utilise.'</strong></span>';
                            echo '<button style="width: 100%;" type="button" class="btn btn-success waves-effect waves-light">Quantité restante : '.$restant.'</button>';
                            $nombre_utilise = 0;
                            $total_restant += $restant;
                            echo '<hr>';
                        }
                        echo '<hr><span style="font-size: 13pt; width: 100%; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8)" class="badge bg-label-danger mb-1"><strong>Quantité totale restante : '.$total_restant.'</strong></span>';
                    }

            echo '  </div>
                </div>';
        }

        if($parametre == "details_dentaires")
        {
            $numbon = $table;
            $page_data['numbon'] = $numbon;
            $page_data['details'] = $all_model->details_sd_valides($numbon);
            return view('ajax/formulaires_universels/modal/details_dentaires', $page_data);
        }

        if($parametre == "renouvellement_medicament")
        {
            $page_data['matricule'] = $matricule = $table;
            $page_data['pr_code'] = $pr_code = $champ_bd;
            $page_data['nom_medicament'] = $all_model->get_field_by_id('pharmaprod', 'pr_nom', 'pr_code', $pr_code);

            // Vérification patho_chronique pour les pharmacies
            // On suppose que ce contrôle ne s'applique que si on est dans le contexte pharmacie (à adapter si besoin)
            // $adherent = $all_model->get_table_where('adherent', 'matricule', $matricule);
            // $adherent = !empty($adherent[0]) ? $adherent[0] : null;
            // $patho_chronique = $adherent && isset($adherent->patho_chronique) ? $adherent->patho_chronique : 0;
            // if ($patho_chronique == 0) {
            //     echo '<script>
            //     if(window.Swal){
            //         Swal.fire({
            //             icon: "info",
            //             title: "L\'assuré n\'a pas déclaré de pathologie chronique. Il est donc impossible de servir ce médicament.",
            //             timer: 7000,
            //             showConfirmButton: false
            //         });
            //     }
            //     setTimeout(function(){
            //         fermerOffcanvasEtResetMedicament(window.lastMedicamentSelectId);
            //     }, 300);
            // </script>';
            //     exit();
            // }

            return view('ajax/formulaires_universels/offcanvas/renouvellement_medicament', $page_data);
        }

        if($parametre == "details_renouvellement_prescriptions")
        {
            $page_data['matricule'] = $matricule = $table;
            $page_data['date'] = $date = $champ_bd;
            $page_data['donnees'] = $all_model->donnees_renouvellement_prescriptions($matricule, $date);

            return view('ajax/formulaires_universels/offcanvas/prescriptions_renouvellement_medicament', $page_data);
        }
    }



    // public function envoyer_sms(Request $req, BrevoSmsService $smsService)
    // {
    //     $sms = $req->input('sms') ?? "";
    //     $contact_patient = $req->input('contact_patient') ?? "";
    //     $type = $req->input('type') ?? "";

    //     $username = "SOGEMAD";
    //     $password = "102030SO";
    //     $sender = "SOGEMADCA";
    //     $to = $contact_patient;
    //     $text = $sms;
    //     $url = "http://africasmshub.mondialsms.net/api/api_http.php";

    //     methode_mondial_sms($username, $password, $sender, $text, $url, $to);
    //     exit;
    // }
    
    public function envoyer_sms(Request $req)
    {
        // Envoi SMS temporairement désactivé.
        return response()->json([
            'success' => false,
            'message' => 'L’envoi des SMS est temporairement désactivé.',
        ], 503);
    }

    public function afficher_solde_orange()
    {
        $token = $this->getAccessToken();

        if (!$token) {
            return response()->json(['error' => 'Impossible d’obtenir le token'], 500);
        }

        $response = Http::withToken($token)
            ->get('https://api.orange.com/sms/admin/v1/contracts');

        if ($response->successful())
        {
            return response()->json([
                'status' => 'Solde récupéré',
                'data' => $response->json()
            ]);
        }

        return response()->json([
            'error' => 'Impossible de récupérer le solde',
            'details' => $response->json()
        ], $response->status());
    }


    public function verification_droit_hospitalisation(Request $req)
    {
        $all_model = new All_model();
        $matricule = $req->input('matricule') ?? "";
        $type_prise_en_charge_selectionnee = $req->input('type_prise_en_charge_selectionnee') ?? "";

        verification_droit_hospitalisation($matricule, session()->get('userdata')['user_codpresta'], $type_prise_en_charge_selectionnee);
    }

    public function verifie_droit_type_prise_en_charge(Request $req)
    {
        $all_model = new All_model();
        $matricule = $req->input('matricule') ?? "";
        $radical = $req->input('radical') ?? "";
        $codpresta = $req->input('codpresta') ?? "";
        $type_pch = $req->input('type_pch') ?? "";
        $sexe = $req->input('sexe') ?? "";

        verifie_droit_type_prise_en_charge($matricule, $radical, $codpresta, $type_pch, $sexe);
    }

    public function verificationBonPrescription(Request $request)
    {
        $request_data = $request->all();
        $all_model = new All_model();
        Session::put('donnees_renouvellement', []);

        $numeroBon = $request_data['numeroBon'] ?? null;
        $codpresta = session()->get('userdata')['user_codpresta'] ?? null;
        $page_data = [];

        $infos_bon = $numeroBon
            ? $all_model->get_table_where('bon', 'numbon', $numeroBon)
            : [];
        if (!$codpresta || empty($infos_bon[0]) || (string)$infos_bon[0]->codpresta !== (string)$codpresta) {
            return response(
                '<input type="hidden" value="Ce bon est introuvable ou ne relève pas de votre prestataire." id="message">
                <input type="hidden" value="erreur" id="status">'
            );
        }

        // Vérification de la présence du bon
        $retour_in_table = verifBonInTable('bon', $numeroBon);
        $status = $retour_in_table['status'] ?? 'erreur';

        // Par défaut
        $page_data['taux_couverture'] = 80;

        // Optimisation : récupération unique des infos du bon et de l'adhérent
        if (!empty($infos_bon[0])) {
            $infos_adherent = $all_model->get_table_where('adherent', 'matricule', $infos_bon[0]->matricule);
            if (!empty($infos_adherent[0])) {
                $infos_garantie_produit = $all_model->get_garantieproduit_infos($infos_adherent[0]->codprod, 'PHA');
                if (!empty($infos_garantie_produit[0]) && isset($infos_garantie_produit[0]->tauxpol)) {
                    $page_data['taux_couverture'] = $infos_garantie_produit[0]->tauxpol;
                }
            }
        }

        if ($status === 'success' && isset($retour_in_table['infosBon'])) {
            $infosBon = $retour_in_table['infosBon'];
            // Préparation des données pour la vue
            $page_data['medecins'] = $all_model->get_table_where('medecin', 'codpresta', $codpresta);
            $page_data['affections'] = $all_model->get_table('affection');
            $page_data['medicaments'] = $all_model->get_table('pharmaprod');
            $page_data['infosGarantie'] = $all_model->get_table_where('garantie', 'codgaran', $infosBon->codgaran);
            $page_data['matricule'] = $infosBon->matricule;
            $page_data['codgaran'] = $infosBon->codgaran;

            $infos_prescription = $all_model->get_table_where('prescriptions', 'numbon', $numeroBon);
            $infos_soin = $all_model->get_table_where('soin', 'numbon', $numeroBon);
            $soins_array = is_array($infos_soin)
                ? $infos_soin
                : (method_exists($infos_soin, 'all') ? $infos_soin->all() : (array)$infos_soin);
            $affection_saisie = array_map(function ($soin) {
                return $soin->codeaff;
            }, $soins_array);

            $page_data['ticket_moderateur'] = $infosBon->ticket_moderateur ?? 0;
            $page_data['infosDuBon'] = $infosBon;
            $page_data['infosAffection'] = $affection_saisie;
            $page_data['infosPrescription'] = $infos_prescription;
            $page_data['medicament_prescrit'] = empty($infos_prescription) ? 1 : 0;

            if (!empty($infos_soin)) {
                return view('ajax/prescriptions_en_ligne/upd_prescription', $page_data);
            } else {
                return view('ajax/prescriptions_en_ligne/add_prescription', $page_data);
            }
        } else {
            $message = $retour_in_table['message'] ?? 'Erreur lors de la vérification du bon.';
            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                <input class="form-control" type="hidden" value="erreur" id="status" >';
            exit();
        }
    }
}
