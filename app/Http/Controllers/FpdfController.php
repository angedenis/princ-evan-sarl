<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\All_model;
use App\Models\admin_model;
use Notification;
use GuzzleHttp\Client;
use PDF;

class FpdfController extends Controller
{
    public function verification_bon_impression(Request $request)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $numbon = $request->input('numbon') ?? "";

        if($numbon){
			/**APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE BON  **/

        	$retour_in_table_bon = $this->_in_table_bon($numbon);

        	/**FIN APPEL DE LA FONCTION DE VERIFICATION DE LA PRESENCE DU BON DANS LA TABLE BON **/

        	$error = $retour_in_table_bon['error'];

			if($error == false){

                $bon_annule = $retour_in_table_bon['bon_annule'];

                if($bon_annule == 1){
                    $flash_feedback = 'Impossible de reimprimer ce bon car il a été annulé après l\'enrégistrement.';
                    echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="'.$flash_feedback.'"">
                    ';
                exit();
                }else{
                $prescriptions = $all_model->medicaments_prescrits_en_ligne($numbon);
                $medicaments = [];
                foreach ($prescriptions as $prescription) {
                    $produit = $all_model->get_fullrow('pharmaprod', 'pr_code', $prescription->pr_code);
                    $medicaments[] = [
                        'nom' => $produit->pr_nom ?? $prescription->pr_code,
                        'quantite' => $prescription->qte ?? '',
                    ];
                }

                $medicamentsJson = htmlspecialchars(
                    json_encode($medicaments, JSON_UNESCAPED_UNICODE),
                    ENT_QUOTES,
                    'UTF-8'
                );
                echo '<input type="hidden" id="status" value="success">
                    <input type="hidden" id="medicaments_bon" value="'.$medicamentsJson.'">
                ';
                exit();
                }
			}else{
				$flash_feedback = $retour_in_table_bon['message'];
                echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="'.$flash_feedback.'"">
                    ';
                exit();
			}
		}else{
            $flash_feedback = 'Veuillez renseigner le numéro du bon à imprimer.';
                echo '<input type="hidden" id="status" value="erreur">
                        <input type="hidden" id="message" value="'.$flash_feedback.'"">
                    ';
            exit();
        }
    }

    private function _in_table_bon($numbon)
	{
        $all_model = new All_model();
        $admin_model = new admin_model();

	     $output = array('error' => false);

		if($numbon)
		{
			// Recherche du bon dans la table bon

			$table   = 'bon';

			$id_name = 'numbon';

			$id      = $numbon ;

			$in_bon = $all_model->get_table_where($table, $id_name, $id);

			if(empty($in_bon[0]))
		    {
		    	$output['error'] = true;

				$output['message'] = "Le numéro de bon que vous avez saisi n'a pas encore été utilisé pour une consultation clinique. Veuillez donc l'imprimer avant de poursuivre.";

			    return $output;
		    }
		    else
		    {
		    	$save_prestabon = $admin_model->get_save_prestabon($numbon);

		    	if(empty($save_prestabon[0]))
			    {

			    	$output['error'] = true;

					$output['message'] = "Le numéro de bon que vous avez saisi n'a pas été enregistré par votre centre au cours de la consultation clinique.";

				    return $output;
			    }
			    else
			    {
			    	if(($save_prestabon[0]->annule) == 1)
				    {
				    	$output['bon_annule'] = 1;
				    }
				    else
				    {
				    	$output['bon_annule'] = 0;
				    }

			    	$output['error'] = false;

					$output['message'] = "Le numéro de bon est valide. Vous pouvez maintenant poursuivre l'opération entammée.";

				    return $output;
			    }


		    }
		}
	}

    public function impression_bon_consultation($numbon)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();
        $dateDuJour = date('Y-m-d');

        if($numbon){

            $in_bon = $all_model->get_table_where('bon', 'numbon', $numbon);

            if(!empty($in_bon[0])){

    			$codpresta = session()->get('userdata')['user_codpresta'];

    			$bon = $numbon;

    			$tabletarif = 'tarifpresta';

    			if(($codpresta != 'S008C')&&($codpresta != 'S177M')){
    					//$row_print_bon = $this->admin_model->get_info_print_bon($numbon);
    				$row_print_bon = $admin_model->get_info_print_bon_new_gestion($numbon);

    				if(!empty($row_print_bon[0])){
    						$matricule = $row_print_bon[0]->matricule;
    						$montantTTC = $row_print_bon[0]->montant;
    						$datebon = $row_print_bon[0]->datebon;
    						$partsog	= $row_print_bon[0]->partsog;
    						$acte   	= $row_print_bon[0]->codgaran;
    						$nomMedecin = '';
    						$nomPresta  = $row_print_bon[0]->nompresta;
    						$login  = $login = $row_print_bon[0]->login;

    						$datebon 	= date_time_fr($datebon);
    				}


    			}

    			if(($codpresta == 'S008C')||($codpresta == 'S177M')){
    				$row_print_bon = $admin_model->get_info_print_bon_new_gestion($numbon);

    				if(!empty($row_print_bon[0])){
    					$matricule = $row_print_bon[0]->matricule;
    					$montantTTC = $row_print_bon[0]->montant;
    					$datebon 	 = $datebon = $row_print_bon[0]->datebon;
    					$partsog	 = $row_print_bon[0]->partsog;
    					$acte   				 = $row_print_bon[0]->codgaran;
    					$nomMedecin = '';
    					$nomPresta  = $row_print_bon[0]->nompresta;
    					$login = $row_print_bon[0]->login;

    					$datebon 	= date_time_fr($datebon);
    				}
    			}

    			if($login){
    				$user_print_bon = $admin_model->get_user_print_bon($login);
    				$nomutilisateur 	= ucwords($user_print_bon[0]->user_first_name).' '.ucwords($user_print_bon[0]->user_last_name);
    				$edition = 'Edite par : '.$nomutilisateur ;
    			}

    			$edition = ($nomutilisateur != '') ? $edition : "";

    			if($matricule){
    				$infos_assure_bon = $admin_model->get_infos_assure_bon($matricule);
    				$nomadhe   	= $infos_assure_bon[0]->nomassure;
    				$datnaiss 	= date_fr($infos_assure_bon[0]->datenais);
    				$souscrip   = $infos_assure_bon[0]->nomcli;
    				$numfamille = $infos_assure_bon[0]->numfam;
    				$produi 	= $infos_assure_bon[0]->codprod;
    				$option 	= $infos_assure_bon[0]->libprod;
    				$taux   	= $infos_assure_bon[0]->tauxpol;
    				$sexe = $infos_assure_bon[0]->sexe;

    				$sexe = ($sexe == 1) ? "M" : "F";

    				$assure_principal = $all_model->get_assure_principal($numfamille);
                    # NOM ET PRENOMS DE L'ASSURE PRINCIPAL
    				$assuP  = $assure_principal[0]->nomassure;
                    $assuPMatricule = $assure_principal[0]->matricule ?? '';

    				$taux_assure = $admin_model->get_taux_assure($produi);
                    #TAUX DE PHARMACIE
    				$tauxpol = $taux_assure[0]->tauxpol;

    				#Infos sur les regimes
    				$infos_presta_array = $all_model->get_niveau_presta(session()->get('userdata')['user_codpresta']);
    				$tarif_AM = $infos_presta_array[0]->tarif_AM;
    				$tarif_AP = $infos_presta_array[0]->tarif_AP;

    				if($tarif_AP==1){ $tarificationP ='Tarification Regime Assurance'; }else
    				if($tarif_AM==1){ $tarificationP ='Tarification Regime Mutuelle'; } else
    				{ $tarificationP ='Tarification SOGEMAD'; }

    				$page_data['tarificationP'] = $tarificationP;

    				#Recherche des informations de l'assuré habilité pour la consultation
    				$assure_habilite = $admin_model->get_infos_assure_habilite($matricule);
    				$type_tarif		= $assure_habilite[0]->type_tarif;

    				if($type_tarif=='N'){ $tarificationC ='Tarification SOGEMAD'; }
    				if($type_tarif=='AM'){ $tarificationC ='Tarification Regime Mutuelle'; }
    				if($type_tarif=='AP'){ $tarificationC ='Tarification Regime Assurance'; }

    				#CONTROLE POUR LE CHOIX DE LA TABLE DE TARIFICATION

    				if($type_tarif){
    					if($type_tarif=='N'){ #si la tarification de l'assuré est TARIF NORMAL
    						$surfixe = '';
    						$tarificationA = "Tarification SOGEMAD";
    					}else{#si la tarification de l'assuré n'est pas TARIF NORMAL
    						if($type_tarif=='AM'){
    							$acpci = 'Mutuelle';
    						}else{
    							$acpci = 'Assurance';
    						}

    						$tarif_='tarif_'; #prefixe de variable
    						$nomvariable = $tarif_.$type_tarif; //nom de variable (qui sera tarif_AM si type_tarif=AM / ou tarif_AP si type_tarif = AP)
    						$$nomvariable; #une indirection (le nom de la variable est une variable (donnera $tarif_AM ou $tarif_AP))

    						#en fonction de la tarification choisie par l'assuré, on verifie si la colonne correspondante dans la table prestataire est à 1; si oui alors le prestataire pratique la tarification choisi pas l'assuré, on ciblera donc la table de tarification terminant pas le code du type de tarification choisi par l'assuré. si non, alors le prestataire ne pratique pas la tarification choisie par l'assuré, on ciblera donc la table de tarification par defaut( celle sans surfixe)
    						if($$nomvariable==1){
    							$surfixe = '_'.strtolower($type_tarif);
    							$tarificationA="Tarification Regime ".$acpci;
    						}else{
    							$surfixe = '';
    							$tarificationA ="Tarification SOGEMAD";
    						}
    					}
    					$tabletarif = $tabletarif.$surfixe;
    				}

    				$tarificationA = 'Tarif applique : '.$tarificationA;

    				$tarificationC = $tarificationC;
    			}

    			#Recherche de la nature de l'acte de consultation
    			$table   = 'garantie';
    			$id_name = 'codgaran';
    			$id      = $acte ;
    			$nature_acte = $all_model->get_table_where($table, $id_name, $id);
    			$natureacte = $nature_acte[0]->libgaran;

                if((session()->get('userdata')['sans_bon'] == 0)&&(substr(session()->get('userdata')['user_codpresta'], -1) != 'P'))
                {
    			    $codemedecin = $in_bon[0]->codmed ?? 0;
    			    if ($codemedecin > 0) {
    			        $infos_medecin = $all_model->get_table_where('medecin', 'codmed', $codemedecin);
    			        if (!empty($infos_medecin[0])) {
    			            $nomMedecin = $infos_medecin[0]->nomedecin;
    			            $specialiteMedecin = $infos_medecin[0]->specialitemed;
    			        }
    			    }

    			    $infos_prescription = $all_model->get_table_where('prescriptions', 'numbon', $numbon);
    			    $page_data = [
    			        'infos_bon' => $row_print_bon[0],
    			        'tarificationA' => $tarificationA ?? '',
    			        'tarificationC' => $tarificationC ?? '',
    			        'tarificationP' => $tarificationP ?? '',
    			        'user_connecte' => $nomutilisateur ?? '',
    			        'assuPrincipal' => $assuP ?? '',
    			        'assuPrincipalMatricule' => $assuPMatricule ?? '',
    			        'infos_assure_bon' => $infos_assure_bon ?? [],
    			        'natureacte' => $natureacte ?? '',
    			        'datebon' => $datebon ?? '',
    			        'nomMedecin' => $nomMedecin ?? '',
    			        'specialiteMedecin' => $specialiteMedecin ?? '',
    			        'tauxConsultation' => $taux ?? null,
    			        'tauxPharmacie' => $tauxpol ?? null,
    			        'signature' => '',
    			    ];

    			    if (!empty($infos_prescription[0])) {
    			        $page_data['code_affection'] = $admin_model->get_affection_soin($numbon);
    			        $page_data['prescription_en_ligne'] = 'oui';
    			        $page_data['infos_detailmedics'] = $all_model->medicaments_prescrits_en_ligne($numbon);
    			    } else {
    			        $page_data['code_affection'] = [];
    			        $page_data['prescription_en_ligne'] = 'non';
    			        $page_data['infos_detailmedics'] = [];
    			    }

    			    $pdf = PDF::loadView('ajax/clinique/impressions/etat_bon_numerique', $page_data)->setPaper('a4', 'P');
    			    return $pdf->stream('Feuille de prise en charge.pdf');
                }

                if((substr(session()->get('userdata')['user_codpresta'], -1) == 'P')||(substr(session()->get('userdata')['user_codpresta'], -1) == 'p')||(session()->get('userdata')['sans_bon'] == 1))
                {
                    $codemedecin = $in_bon[0]->codmed ;
                    if($codemedecin > 0 ){
                        $infos_medecin = $all_model->get_table_where('medecin', 'codmed', $codemedecin);
                        if(!empty($infos_medecin)){
                            $page_data['nomMedecin'] = $infos_medecin[0]->nomedecin ;
                            $page_data['specialiteMedecin'] = $infos_medecin[0]->specialitemed ;
                        }else{
                            $page_data['nomMedecin'] = '' ;
                            $page_data['specialiteMedecin'] = "";
                        }
                    }

                    $page_data['signature'] = '' ;

                    $page_data['infos_bon'] = $row_print_bon[0] ;
                    $page_data['tarificationA'] = $tarificationA ;
                    $page_data['tarificationC'] = $tarificationC ;
                    $page_data['tarificationP'] = $tarificationP ;
                    $page_data['user_connecte'] = $nomutilisateur ;
                    $page_data['assuPrincipal'] = $assuP ;
                    $page_data['assuPrincipalMatricule'] = $assuPMatricule ?? '';
                    $page_data['infos_assure_bon'] = $infos_assure_bon ;
                    $page_data['natureacte'] = $natureacte ;
                    $page_data['datebon'] =  $datebon ;
                    $page_data['tauxConsultation'] = $taux ?? null;
                    $page_data['tauxPharmacie'] = $tauxpol ?? null;

                    $infos_prescription = $all_model->get_table_where('prescriptions', 'numbon', $numbon);

                        if(@$infos_prescription[0]){
                            $page_data['code_affection'] = $admin_model->get_affection_soin($numbon);
                            $page_data['prescription_en_ligne'] = 'oui';
                            $page_data['infos_detailmedics'] = $infos_prescription = $all_model->medicaments_prescrits_en_ligne($numbon);
                        }else{
                            $page_data['code_affection'] = [];
                            $page_data['prescription_en_ligne'] = 'non';
                            $page_data['infos_detailmedics'] = [];
                        }

                        # GENERATION DU PDF
                    $pdf = PDF::loadView('ajax/clinique/impressions/etat_bon_numerique', $page_data)->setPaper('a4', 'P');
                    return $pdf->stream('Etat bon numerique.pdf');
                }
    		}else{
                $page_data['infos_bon'] = [] ;
                # GENERATION DU PDF
                $pdf = PDF::loadView('ajax/clinique/impressions/etat_bon_numerique', $page_data)->setPaper('a4', 'P');
                return $pdf->stream('Etat bon numerique.pdf');
            }
        }
    }

    public function impression_bon_consultation_public($numbon, $token)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $expectedToken = hash_hmac('sha256', $numbon, config('app.key'));
        if (!$numbon || !hash_equals($expectedToken, $token)) {
            abort(403);
        }

        $page_data = [
            'infos_bon' => [],
            'tarificationA' => '',
            'tarificationC' => '',
            'tarificationP' => '',
            'user_connecte' => '',
            'assuPrincipal' => '',
            'assuPrincipalMatricule' => '',
            'infos_assure_bon' => [(object) ['nomassure' => '', 'datenais' => '0000-00-00', 'nomcli' => '']],
            'natureacte' => '',
            'datebon' => '',
            'code_affection' => [],
            'prescription_en_ligne' => 'non',
            'infos_detailmedics' => [],
            'nomMedecin' => '',
            'specialiteMedecin' => '',
            'signature' => '',
        ];

        $in_bon = $all_model->get_table_where('bon', 'numbon', $numbon);
        if (empty($in_bon[0])) {
            $pdf = PDF::loadView('ajax/clinique/impressions/etat_bon_numerique', $page_data)->setPaper('a4', 'P');
            return $pdf->download('Etat bon numerique.pdf');
        }

        $row_print_bon = $admin_model->get_info_print_bon_new_gestion($numbon);
        if (!empty($row_print_bon[0])) {
            $matricule = $row_print_bon[0]->matricule ?? '';
            $datebon = $row_print_bon[0]->datebon ?? '';
            $acte = $row_print_bon[0]->codgaran ?? '';
            $login = $row_print_bon[0]->login ?? '';
            $page_data['infos_bon'] = $row_print_bon[0];
            $page_data['datebon'] = $datebon ? date_time_fr($datebon) : '';

            if ($login) {
                $user_print_bon = $admin_model->get_user_print_bon($login);
                if (!empty($user_print_bon[0])) {
                    $page_data['user_connecte'] = ucwords($user_print_bon[0]->user_first_name).' '.ucwords($user_print_bon[0]->user_last_name);
                }
            }

            if ($matricule) {
                $infos_assure_bon = $admin_model->get_infos_assure_bon($matricule);
                if (!empty($infos_assure_bon[0])) {
                    $page_data['infos_assure_bon'] = $infos_assure_bon;
                    $numfamille = $infos_assure_bon[0]->numfam ?? '';
                    if ($numfamille) {
                        $assure_principal = $all_model->get_assure_principal($numfamille);
                        if (!empty($assure_principal[0])) {
                            $page_data['assuPrincipal'] = $assure_principal[0]->nomassure;
                            $page_data['assuPrincipalMatricule'] = $assure_principal[0]->matricule ?? '';
                        }
                    }
                    $page_data['tauxConsultation'] = $infos_assure_bon[0]->tauxpol ?? null;
                    $codprod = $infos_assure_bon[0]->codprod ?? '';
                    if ($codprod) {
                        $taux_assure = $admin_model->get_taux_assure($codprod);
                        if (!empty($taux_assure[0])) {
                            $page_data['tauxPharmacie'] = $taux_assure[0]->tauxpol;
                        }
                    }
                }
            }

            if ($acte) {
                $nature_acte = $all_model->get_table_where('garantie', 'codgaran', $acte);
                if (!empty($nature_acte[0])) {
                    $page_data['natureacte'] = $nature_acte[0]->libgaran;
                }
            }

            $infos_prescription = $all_model->get_table_where('prescriptions', 'numbon', $numbon);
            if (!empty($infos_prescription[0])) {
                $page_data['code_affection'] = $admin_model->get_affection_soin($numbon);
                $page_data['prescription_en_ligne'] = 'oui';
                $page_data['infos_detailmedics'] = $all_model->medicaments_prescrits_en_ligne($numbon);
            }
        }

        $pdf = PDF::loadView('ajax/clinique/impressions/etat_bon_numerique', $page_data)->setPaper('a4', 'P');
        return $pdf->download('Etat bon numerique.pdf');
    }

    public function impression_bon_consultation_sans_p($numbon)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $numbon = formaterUnNumeroDeBon($numbon);

        $page_data = [
            'infos_bon' => [],
            'tarificationA' => '',
            'tarificationC' => '',
            'tarificationP' => '',
            'user_connecte' => '',
            'assuPrincipal' => '',
            'infos_assure_bon' => [(object) ['nomassure' => '', 'datenais' => '0000-00-00', 'nomcli' => '']],
            'natureacte' => 'PHARMACIE',
            'datebon' => '',
            'code_affection' => [],
            'prescription_en_ligne' => 'non',
            'infos_detailmedics' => [],
            'nomMedecin' => '',
            'specialiteMedecin' => '',
            'signature' => '',
        ];

        $bon = $all_model->get_fullrow('medicservis', 'numbon', $numbon);
        if (empty($bon)) {
            $pdf = PDF::loadView('ajax/clinique/impressions/etat_bon_numerique_pharmacie', $page_data)->setPaper('a4', 'P');
            return $pdf->stream('Etat bon pharmacie numerique.pdf');
        }

        $presta = $all_model->get_fullrow('presta', 'codpresta', $bon->codpresta ?? '');
        $assure = $all_model->get_fullrow('adherent', 'matricule', $bon->matricule ?? '');

        $page_data['infos_bon'] = (object) [
            'numbon' => $bon->numbon ?? $numbon,
            'matricule' => $bon->matricule ?? '',
            'nompresta' => $presta->nompresta ?? '',
            'montant' => $bon->mtbon ?? 0,
            'partsog' => $bon->partsogemad ?? 0,
        ];
        $page_data['datebon'] = $bon->Dateservi ?? $bon->dateservi ?? '';

        if (!empty($bon->login)) {
            $user_print_bon = $admin_model->get_user_print_bon($bon->login);
            if (!empty($user_print_bon[0])) {
                $page_data['user_connecte'] = ucwords($user_print_bon[0]->user_first_name).' '.ucwords($user_print_bon[0]->user_last_name);
            }
        }

        if (!empty($assure)) {
            $page_data['infos_assure_bon'] = [$assure];
            $numfamille = $assure->numfam ?? '';
            if ($numfamille) {
                $assure_principal = $all_model->get_assure_principal($numfamille);
                if (!empty($assure_principal[0])) {
                    $page_data['assuPrincipal'] = $assure_principal[0]->nomassure;
                }
            }
        }

        $details = $all_model->get_table_where('detailmedics', 'numbon', $numbon);
        if (!empty($details)) {
            $produits = $all_model->get_table('pharmaprod');
            $produitMap = [];
            if (!empty($produits)) {
                foreach ($produits as $prod) {
                    $produitMap[$prod->pr_code] = $prod->pr_nom;
                }
            }

            foreach ($details as $detail) {
                $detail->pr_nom = $produitMap[$detail->pr_code] ?? $detail->pr_code;
                $detail->qte = $detail->qteserv ?? $detail->qte ?? 0;
                $detail->servi = 1;
            }

            $page_data['prescription_en_ligne'] = 'oui';
            $page_data['infos_detailmedics'] = $details;
        }

        $pdf = PDF::loadView('ajax/clinique/impressions/etat_bon_numerique_pharmacie', $page_data)->setPaper('a4', 'P');
        return $pdf->stream('Etat bon pharmacie numerique.pdf');
    }
}
