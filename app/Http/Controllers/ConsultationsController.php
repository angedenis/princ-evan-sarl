<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\All_model;
use App\Models\admin_model;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;

class ConsultationsController extends Controller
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

    public function verification_prestation(Request $request)
    {
       $request_data = $request->all();

        $all_model = new All_model();

        $matricule = strtoupper($request_data['matricule']);
        // $codegaran = $request_data['codeActe'];
        $codegaran = isset($request_data['codeActe']) && $request_data['codeActe'] !== null ? (string)$request_data['codeActe'] : '';


        $codpresta = session()->get('userdata')['user_codpresta'];

        $presta_connecte = $all_model->get_fullrow('presta', 'codpresta', $codpresta);

		$dateDuJour = dateheure(3);

		$type_bon = 'CONS' ;

		$date_autorisation = $dateDuJour ;

		$message_controle = '';

		$message_traite = '';

        $status = 'success';

        $blocage = 'non';

		$idville = '';

        $control_medicale = 'non' ;

		$group_data = array();

		$forfait = 0 ;

		$blocage_prescription = 'oui';

        if($presta_connecte->new_gestion == 0){
            $blocage_prescription = 'non';
        }

        #Infos sur les regimes

        $assure_habilite = $all_model->get_fullrow('adherent', 'matricule', $matricule);

        if(empty($assure_habilite)){
            # S'IL NE TROUVE RIEN, ON VERIFIE DANS LA TABLE equival
            $equival_array = $all_model->get_fullrow('equival', 'ancmatricule', $matricule);
            if(!empty($equival_array))
            {
                $matricule = $equival_array->matricule ;

                $assure_habilite = $all_model->get_fullrow('adherent', 'matricule', $matricule);
            }


        }




        # Recherche des eventuelles autorisations en consultation clinique de l'assuré
		$infos_autorisation  = $all_model->getAutorisationsDiverses($type_bon, $matricule, $codpresta, $codegaran, $date_autorisation) ;

        $tabletarif = 'tarifpresta';

        // Sécurité : $presta_connecte peut être vide ou ne pas contenir les propriétés attendues
        if(!empty($presta_connecte) && isset($presta_connecte->tarif_AM)){
            $tarif_AM = $presta_connecte->tarif_AM;
        }else{
            $tarif_AM = 0;
        }

        if(!empty($presta_connecte) && isset($presta_connecte->tarif_AP)){
            $tarif_AP = $presta_connecte->tarif_AP;
        }else{
            $tarif_AP = 0;
        }

		$tarif_PB = 1 ;

		//$page_data['tarificationC'] = $tarificationC;
		$codproduit = $assure_habilite->codprod;

		$infos_presta = $all_model->get_fullrow('presta','codpresta',$codpresta) ;

		$montant_base_jour = "" ;
		$montant_base_jnf = "";
		$montant_base_prof = "";

		if(!empty($infos_presta)){
			$type_etablissement = $infos_presta->codtypets ;
		}

	/*	if(empty($infos_tarification['table_de_tarification'])){
		    $infos_tarification['table_de_tarification'] = 'tarifpresta' ;
		}*/


		/*if($type_etablissement == 1){*/

            $infos_tarification = type_tarification($tarif_AP, $tarif_AM,$assure_habilite->type_tarif);

            $tabletarif_assure = $infos_tarification['table_assure'] ;
			$niveau_assure = $infos_tarification['niveau_assure'] ;
            $niveau_presta = $infos_tarification['niveau_presta'] ;
            $tarificationP = $infos_tarification['tarificationP'] ;
            $tarificationA = $infos_tarification['tarificationA'] ;

            $codproduit = $assure_habilite->codprod;

			//if($niveau_presta > $niveau_assure){
				$tarif_base = $all_model->getMyTarif($tabletarif_assure,$codegaran,$codproduit,$codpresta);

				if(!empty($tarif_base)){
					$montant_base_jour = $tarif_base[0]->mtjour;
			        $montant_base_jnf = $tarif_base[0]->mtnjnf;
			        $montant_base_prof = $tarif_base[0]->mtprof;
                    $forfait = $tarif_base[0]->forfait;
				}else{
				    $infos_produit = $all_model->get_fullrow('produit','codprod',$codproduit) ;

                    if(!empty($infos_produit)){
                        $niveau_produit = $infos_produit->numniv ;
                        //$tarif_base_bis = $all_model->getTarifProduitIdem($tabletarif_assure,$codegaran,$codpresta,$niveau_produit);
                        $tarif_base_bis = $all_model->getTarifsDeMemeNiveau($tabletarif_assure,$codpresta,$codegaran,$niveau_produit);

                        if(!empty($tarif_base_bis[0])){
                            $montant_base_jour = $tarif_base_bis[0]->mtjour;
        					$montant_base_jnf = $tarif_base_bis[0]->mtnjnf;
        					$montant_base_prof = $tarif_base_bis[0]->mtprof;
                        }else{
                            $montant_base_jour = 0 ;
        			        $montant_base_jnf = 0 ;
        			        $montant_base_prof = 0;
                        }
                    }else{
                        $montant_base_jour = 0 ;
        			    $montant_base_jnf = 0 ;
        			    $montant_base_prof = 0;
                    }
				}
			//}
		//}

		$my_tarifpresta = $infos_tarification['table_de_tarification'] ;



		$tarif_centre = $all_model->getMyTarif($my_tarifpresta,$codegaran,$codproduit,$codpresta);

		if(!empty($tarif_centre[0])){
            $forfait = $tarif_centre[0]->forfait;
			if(($montant_base_jour) > ($tarif_centre[0]->mtjour)){
				$montant_jour = $tarif_centre[0]->mtjour;
				$montant_jnf =$tarif_centre[0]->mtnjnf;
				$montant_prof = $tarif_centre[0]->mtprof;

				$montant_base_jour = "" ;
				$montant_base_jnf = "";
				$montant_base_prof = "";
			}else{
				// verifier si le le centre est dans le reseau dedié de G4S
				$codproduit = $assure_habilite->codprod;

				if($codproduit == 'P2V3MUS'){
					$infos_reseaudedie = $all_model->get_reseau_dedie($codpresta,$codproduit);

					if(!empty($infos_reseaudedie)){

						if(!empty($tarif_base)){
							$montant_base_jour = $tarif_base[0]->mtjour;
							$montant_base_jnf = $tarif_base[0]->mtprof;
							$montant_base_prof = $tarif_base[0]->mtprof;

                            $montant_jour = "" ;
				            $montant_jnf = "";
				            $montant_prof = "";
                        }else{
							$montant_jour = $tarif_centre[0]->mtjour;
							$montant_jnf = $tarif_centre[0]->mtnjnf;
							$montant_prof = $tarif_centre[0]->mtprof;
						}
					}else{
						$montant_jour = $tarif_centre[0]->mtjour;
						$montant_jnf = $tarif_centre[0]->mtnjnf;
						$montant_prof = $tarif_centre[0]->mtprof;
					}
				}else{
					$montant_jour = $tarif_centre[0]->mtjour;
					$montant_jnf = $tarif_centre[0]->mtnjnf;
					$montant_prof = $tarif_centre[0]->mtprof;
				}
			}

		}else{
			$infos_produit = $all_model->get_fullrow('produit','codprod',$codproduit) ;

            if(!empty($infos_produit)){
                $niveau_produit = $infos_produit->numniv ;
                //$tarif_centre_bis = $all_model->getTarifProduitIdem($my_tarifpresta,$codegaran,$codpresta,$niveau_produit);
                $tarif_centre_bis = $all_model->getTarifsDeMemeNiveau($my_tarifpresta,$codpresta,$codegaran,$niveau_produit);

                if(!empty($tarif_centre_bis[0])){

                    if(($montant_base_jour) > ($tarif_centre_bis[0]->mtjour)){
        				$montant_jour = $tarif_centre_bis[0]->mtjour;
					    $montant_jnf = $tarif_centre_bis[0]->mtnjnf;
					    $montant_prof = $tarif_centre_bis[0]->mtprof;

        				$montant_base_jour = "" ;
        				$montant_base_jnf = "";
        				$montant_base_prof = "";
        			}else{
        			    $montant_jour = $tarif_centre_bis[0]->mtjour;
					    $montant_jnf = $tarif_centre_bis[0]->mtnjnf;
					    $montant_prof = $tarif_centre_bis[0]->mtprof;
        			}

                }else{
                    $montant_jour = 0 ;
			        $montant_jnf = 0 ;
			        $montant_prof = 0;
                }
            }else{
                $montant_jour = 0 ;
			    $montant_jnf = 0 ;
			    $montant_prof = 0;
            }
		}

        # Recherche des eventuelles villes dans lesquelles l'assuré aurait fait au moins une consultation facturées
        $parametre = 0;
		$resultRechVille = $all_model->getVilleCons($matricule,$parametre);

		if(!empty($resultRechVille)){
			$idville = trim($resultRechVille[0]->idville);
			if(empty($idville)){
                $parametre = 1;
		        $resultRechVille = $all_model->getVilleCons($matricule,$parametre);
				$idville = trim($resultRechVille[0]->idville);
			}
		}

        if(!empty($idville) || ($idville != ''))
		{
			if(trim($presta_connecte->idville) == trim($idville)){
				# Recherche des bons facturés il y a moins de 15 jours
				if($codegaran != 'CONT'){
					$resultMaxBonFac = $all_model->getMaxBbonFacture($matricule,$codegaran);
				}

				if(!empty($resultMaxBonFac) || isset($resultMaxBonFac[0]->codgaran)){
					$centre = trim($resultMaxBonFac[0]->codpresta);
                    $acte   = trim($resultMaxBonFac[0]->codgaran);

					if($centre == $codpresta){
						$resultGarantie = $all_model->get_fullrow('garantie', 'codgaran', $codegaran);
                        $libelle_garantie = $resultGarantie->libgaran ;

						if($acte == $codegaran){

							$resultBonPrescritMoinsDe4Jr = $all_model->getBonPrintMoinsDe4Jrs($matricule,$codegaran);

							$nbreDeBonPrescritMoinsDe4Jr = (!empty($resultBonPrescritMoinsDe4Jr) && isset($resultBonPrescritMoinsDe4Jr[0]->nbreDeBonJour)) ? $resultBonPrescritMoinsDe4Jr[0]->nbreDeBonJour : 0;

							if($nbreDeBonPrescritMoinsDe4Jr > 1){
								if(empty($infos_autorisation)){
									$message_traite = "L'acte de ".$libelle_garantie." a d&eacute;j&agrave; &eacute;t&eacute; éffectu&eacute; il y a moins de 4 jours. Veuillez attendre les résultats du premier traitement avant de revenir pour un contrôle dans le delai requis. Pour plus d'informations, veuillez contacter SOGEMAD aux numéros suivants : 20 22 09 71 / 53 43 44 45 / 52 10 81012 / 57 35 95 19.";
                                    $status = 'error';
                                    $blocage = 'oui';
                                    echo '<input class="form-control" type="hidden" value="'.$message_traite.'" id="message" >
                                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                                        <input class="form-control" type="hidden" value="'.$blocage.'" id="blocage" >
                                        <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
                                        <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
                                        <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
                                        <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
                                        <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
                                        <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
                                        <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
                                        <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">';
                                        exit();
                                }
							}

                            $message_controle = "L'acte de ".$libelle_garantie." a d&eacute;j&agrave; &eacute;t&eacute; éffectu&eacute; il y a moins de 15 jours. Celui-ci est donc considéré comme un bon de contrôle et ne sera pas facturé. Pour cette raison, veuillez sélectionner la prestation <strong>CONTROLE MEDICALE</strong>.";
                            $montant_jour = 0;
                            $montant_jnf = 0;
                            $montant_prof = 0;
                            $montant_base_jour = 0;
                            $montant_base_jnf = 0;
                            $montant_base_prof = 0;
                            $control_medicale = 'oui' ;
                            $status = 'error';
                            $blocage = 'oui';

                            echo '<input class="form-control" type="hidden" value="'.$message_controle.'" id="message" >
                                  <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                                  <input class="form-control" type="hidden" value="'.$blocage.'" id="blocage" >
                                  <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
                                <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
                                <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
                                <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
                                <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
                                <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
                                <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
                                <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">';
                                        exit();
						}
					}elseif($centre != $codpresta){

						if($acte == $codegaran){
							$presta_print_bon = $all_model->get_fullrow('presta', 'codpresta', $centre);

							$presta_connecte = $all_model->get_fullrow('presta', 'codpresta', $codpresta);

							$resultGarantie = $all_model->get_fullrow('garantie', 'codgaran', $codegaran);

							$libelle_garantie = $resultGarantie->libgaran ;

							$centreConsult = $presta_print_bon->nompresta;

                            # APPLIQUE A TOUS LES PRESTATAIRES AYANT UN CODE DIFFERENT DE CELUI DE SOGEMAD
							if($codpresta != 1){
                                # Si le bon imprimé il y a moins de 15 jours a été fait dans un centre autre qu'une infirmerie ou bien si le centre qui est connecté est différent d'une infirmerie.
								if(($presta_print_bon->codecateg != 15) && ($presta_connecte->codecateg != 15)){

									$centreConsult = $presta_print_bon->nompresta;

									if(empty($infos_autorisation)){
										$message_controle = "L'acte de ".$libelle_garantie." a d&eacute;j&agrave; &eacute;t&eacute; éffectu&eacute; il y a moins de 15 jours dans le centre de santé suivant : ".$centreConsult.". Prière demander à l'assuré de se rendre à nouveau dans ce centre pour un contrôle. Dans le cas contraire, aucune ".$libelle_garantie." ne sera possible dans votre centre. Tout bon de ".$libelle_garantie." pour cet assuré dans votre centre à cette date sera considéré comme un bon frauduleux et ne sera donc pas remboursé.";

                                        $status = 'error';
                                        $blocage = 'oui';

                                        echo '<input class="form-control" type="hidden" value="'.$message_controle.'" id="message" >
                                              <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                                              <input class="form-control" type="hidden" value="'.$blocage.'" id="blocage" >
                                              <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
                                            <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
                                            <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
                                            <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
                                            <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
                                            <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
                                            <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
                                            <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">';
                                            exit();
                                    }
								}

								$resultBonPrescritMoinsDe4Jr = $all_model->getBonPrintMoinsDe4Jrs($matricule,$codegaran);

								$nbreDeBonPrescritMoinsDe4Jr = (!empty($resultBonPrescritMoinsDe4Jr) && isset($resultBonPrescritMoinsDe4Jr[0]->nbreDeBonJour)) ? $resultBonPrescritMoinsDe4Jr[0]->nbreDeBonJour : 0;

								if($nbreDeBonPrescritMoinsDe4Jr >= 1){
									if(empty($infos_autorisation)){
										$message_traite = "L'acte de ".$libelle_garantie." a d&eacute;j&agrave; &eacute;t&eacute; éffectu&eacute; il y a moins de 4 jours dans le centre de santé suivant : ".$centreConsult.". Veuillez attendre les résultats du premier traitement avant de revenir pour un contrôle dans le delai requis. Pour plus d'informations, veuillez contacter SOGEMAD aux numéros suivants : 20 22 09 71 / 53 43 44 45 / 52 10 81012 / 57 35 95 19.";

                                        $status = 'error';
                                        $blocage = 'oui';

                                        echo '<input class="form-control" type="hidden" value="'.$message_traite.'" id="message" >
                                              <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                                              <input class="form-control" type="hidden" value="'.$blocage.'" id="blocage" >
                                              <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
                                              <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
                                              <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
                                              <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
                                              <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
                                              <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
                                              <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
                                              <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">';
                                            exit();
                                    }
								}
							}

						}
					}
				}

			}
		}



        $codefiliation = $assure_habilite->codefiliation;

		$datenais = $assure_habilite->datenais;

        $filiation = $assure_habilite->codefiliation;

        $sexeAssure = $assure_habilite->sexe;

        if(!empty($datenais)){
            $anneNaissance = substr($datenais, 0,4);
            $ageAssure = date('Y') - $anneNaissance ;
        }else{
            $ageAssure = 0 ;
        }



        $age_sup = 'non' ;

        $second_bon = 'non' ;

        if($codegaran != 'CONT'){
			$consultation_idem = $all_model->getConsultationIdem($matricule,$codegaran);
		}

		if(($ageAssure > 15) && ($codegaran == 'CONSPED')){
			$age_sup = 'oui' ;
			$message_sup = "L'assuré pour lequel vous souhaitez enregistrer le bon de consultation a dépassé l'age maximum requis pour les consultations en pédiatrie. Il est donc impossible d'enregistrer un bon de consultation dans cette spécialité !";
            $status = 'error';
            $blocage = 'oui';

            echo '<input class="form-control" type="hidden" value="'.$message_sup.'" id="message" >
                 <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                 <input class="form-control" type="hidden" value="'.$blocage.'" id="blocage" >
                 <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
                <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
                <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
                <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
                <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
                <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
                <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
                <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">';
                exit();
        }

        $filiations_autorisees = array(1, 2, 6);

		if(((!in_array($codefiliation, $filiations_autorisees)) && ($codegaran == 'CP')) || ((!in_array($codefiliation, $filiations_autorisees)) && ($codegaran == 'CCPNSFAM'))){
			$message_filiation = "L'assuré pour lequel vous souhaitez enregistrer le bon de consultation n'a pas le droit de faire une consultation dans cette spécialité.";

            $status = 'error';
            $blocage = 'oui';

            echo '<input class="form-control" type="hidden" value="'.$message_filiation.'" id="message" >
                 <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                 <input class="form-control" type="hidden" value="'.$blocage.'" id="blocage" >
                 <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
                <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
                <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
                <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
                <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
                <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
                <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
                <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">';
                exit();
        }

		if(isset($consultation_idem->numbon)){
			$second_bon = 'oui';
			$code_garantie = $consultation_idem->codgaran ?? "";
            $codpresta_consult = $consultation_idem->codpresta ?? "";

			if($codpresta == $codpresta_consult){
				$message_controle = "Un bon de consultation a déjà été facturé aujourd'hui pour ce patient. Celui-ci est donc considéré comme un sécond bon et ne sera pas facturé. Pour cette raison,Pour cette raison, veuillez sélectionner la prestation <strong>CONTROLE MEDICALE</strong>";

                $montant_jour = 0;
                $montant_jnf = 0;
                $montant_prof = 0;
                $montant_base_jour = 0;
                $montant_base_jnf = 0;
                $montant_base_prof = 0;

                $status = 'error';
                $blocage = 'oui';

                echo '<input class="form-control" type="hidden" value="'.$message_controle.'" id="message" >
                    <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                    <input class="form-control" type="hidden" value="'.$blocage.'" id="blocage" >
                    <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
                    <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
                    <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
                    <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
                    <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
                    <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
                    <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
                    <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">';
                    exit();

            }else{
				$resultCentre = $all_model->get_fullrow('presta', 'codpresta', $consultation_idem->codpresta ?? "");
				$centreConsult = $resultCentre->nompresta;
				$message_controle = "Un bon de consultation a déjà été facturé aujourd'hui pour ce patient dans le centre de santé suivant : ".$centreConsult.". Celui-ci est donc considéré comme un sécond bon dans ce centre et ne sera pas facturé. Pour cette raison, veuillez sélectionner la prestation <strong>CONTROLE MEDICALE</strong>";

                $montant_jour = 0;
                $montant_jnf = 0;
                $montant_prof = 0;
                $montant_base_jour = 0;
                $montant_base_jnf = 0;
                $montant_base_prof = 0;

                $status = 'error';
                $blocage = 'oui';

                echo '<input class="form-control" type="hidden" value="'.$message_controle.'" id="message" >
                    <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                    <input class="form-control" type="hidden" value="'.$blocage.'" id="blocage" >
                    <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
                    <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
                    <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
                    <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
                    <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
                    <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
                    <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
                    <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">';
                    exit();

            }
		}

	if($codegaran != 'CONT'){
		$consultation_idem = $all_model->getConsultationIdem($matricule,$codegaran);
	}

	if(isset($consultation_idem->numbon)){

		$code_garantie = $consultation_idem->codgaran ?? "";
        $codpresta_consult = $consultation_idem->codpresta ?? "";

		if($codpresta == $codpresta_consult){
			$message_controle = 'Un bon de consultation a déjà été facturé aujourd\'hui pour ce patient. Celui-ci est donc considéré comme un sécond bon et ne sera pas facturé. Pour cette raison,Pour cette raison, veuillez sélectionner la prestation <strong>CONTROLE MEDICALE</strong>';

            $montant_jour = 0;
            $montant_jnf = 0;
            $montant_prof = 0;
            $montant_base_jour = 0;
            $montant_base_jnf = 0;
            $montant_base_prof = 0;

            $status = 'error';
            $blocage = 'oui';

            echo '<input class="form-control" type="hidden" value="'.$message_controle.'" id="message" >
                <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                <input class="form-control" type="hidden" value="'.$blocage.'" id="blocage" >
                <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
                <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
                <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
                <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
                <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
                <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
                <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
                <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">';
                exit();
		}
	}


      if(($filiation != 1) && ($filiation != 2))
      {
          if(($codegaran == 'CP') || ($codegaran == 'CCPNSFAM')){
            $message = "La consultation prénatale est réservée seulement à l'adhérente et à la conjointe. Il est donc impossible d'enregistrer un bon de consultation dans cette spécialité pour cet assuré !";
            $status = 'error';
            $blocage = 'oui';

                echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                    <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                    <input class="form-control" type="hidden" value="'.$blocage.'" id="blocage" >
                    <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
                    <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
                    <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
                    <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
                    <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
                    <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
                    <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
                    <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">';
                    exit();
          }
    }

    if($sexeAssure == 1){
        if(($codegaran == 'CONSGYNE') || ($codegaran == 'CP') || ($codegaran == 'CCPNSFAM') || ($codegaran == 'CONSOBST') || ($codegaran == 'OBST')){
          $message = "La consultation que vous avez choisie est réservée seulement aux femmes. Il est donc impossible d'enregistrer un bon de consultation dans cette spécialité pour cet assuré !";
          $status = 'error';
          $blocage = 'oui';

              echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                  <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                  <input class="form-control" type="hidden" value="'.$blocage.'" id="blocage" >
                  <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
                  <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
                  <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
                  <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
                  <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
                  <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
                  <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
                  <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">';
                  exit();
        }
    }

     # APPEL CONTROLE DE CONSULTATIONS EFFECTUES AVANT L'ENREGISTREMENT
    $type_bon = 'CONS' ;

    $retour_control_particulier = controlParticulierAvantEnregistrementDuBon($matricule,$codegaran,$type_bon);

    # FIN APPEL CONTROLE DE CONSULTATIONS EFFECTUES AVANT L'ENREGISTREMENT

    $status_particulier = $retour_control_particulier['status'];

    if($status_particulier == 'error'){

        $message = $retour_control_particulier['message'];
          $status = 'error';
          $blocage = 'oui';

              echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                  <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                  <input class="form-control" type="hidden" value="'.$blocage.'" id="blocage" >
                  <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
                  <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
                  <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
                  <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
                  <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
                  <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
                  <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
                  <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">';
                  exit();

    }

        echo '<input class="form-control" type="hidden" value="" id="message">
              <input class="form-control" type="hidden" value="'.$montant_jour.'" id="montant_jour" >
              <input class="form-control" type="hidden" value="'.$montant_jnf.'" id="montant_jnf" >
              <input class="form-control" type="hidden" value="'.$montant_prof.'" id="montant_prof" >
              <input class="form-control" type="hidden" value="'.$montant_base_jour.'" id="montant_base_jour" >
              <input class="form-control" type="hidden" value="'.$montant_base_jnf.'" id="montant_base_jnf" >
              <input class="form-control" type="hidden" value="'.$montant_base_prof.'" id="montant_base_prof" >
              <input class="form-control" type="hidden" value="'.$niveau_assure.'" id="niveau_assure" >
              <input class="form-control" type="hidden" value="'.$niveau_presta.'" id="niveau_presta" >
              <input class="form-control" type="hidden" value="'.$forfait.'" id="forfait" >
             <input class="form-control" type="hidden" value="'.$blocage_prescription.'" id="blocage_prescription">' ;

        exit();
    }

    public function verification_bon(Request $request)
    {
		$request_data = $request->all();

        $all_model = new All_model();

        $numerobon = $request_data['numeroBon'];
        $matricule = strtoupper($request_data['matricule']);

        # Formater le numéro de bon sur le nombre de chiffre autorisés /* Fichier helpers */
        $numerobon = formaterUnNumeroDeBon($numerobon);

        $status = "";

        $message = "";

		$resultatbon = $all_model->getTraceGestionBon($numerobon);

            # SI LE BON EST TRACE DANS LE SYSTEME PAR LA GESTION DES BONS
			if(!empty($resultatbon[0])){
				/***********CONDITION 1**************/
                # SI LE BON A ETE DELIVRE AU PRESTATAIRE QUI RECOIT L'ASSURE
				if(!empty($resultatbon[0]->codpresta)){
					$codpresta = session()->get('userdata')['user_codpresta'];

                    $infosPrestataire = $all_model->get_fullrow('presta', 'codpresta', $codpresta);

					if(trim($resultatbon[0]->codpresta) != trim($codpresta)){
						$status = 'error';
						$message = "Le bon n'a pas été attribué à votre centre lors de son enrégistrement dans le système.";

                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                              <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                              <input class="form-control" type="hidden" value="'.$numerobon.'" id="numeroDeBon" >';
                              exit();
					}else{
                        if(!empty($infosPrestataire)){
                            $gestionParService = $infosPrestataire->gestion_par_service ;

                            if($gestionParService == 1){
                                $codeservice = session()->get('userdata')['user_codeservice'];

                                $resultatbon_service = $all_model->getTraceGestionBonService($numerobon,$codpresta,$codeservice);

                                if(empty($resultatbon_service[0])){
                                    $status = 'error';
                                    $message = "Le bon n'a pas été attribué à votre service lors de son enrégistrement dans le système.";

                                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                                        <input class="form-control" type="hidden" value="'.$numerobon.'" id="numeroDeBon" >';
                                        exit();
                                }else{
                                    $numerobon = $resultatbon_service[0]->numbon ;
                                }
                            }else{
                                $numerobon = $resultatbon[0]->numbon ;
                            }
                        }else{
                            $status = 'error';
                            $message = "Nous parvenons pas à récupérer les informations consernant le prestataire connecté. Veuillez reprendre le processus et si cela persiste, contactez le service informatique de SOGEMAD.";

                            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                                  <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                                  <input class="form-control" type="hidden" value="'.$numerobon.'" id="numeroDeBon" >';
                                  exit();
                        }
					}
				}
				/***********CONDITION 2**************/
                # SI LE BON A ETE DELIVRE A UNE FAMILLE BIEN PRECISE
				elseif(!empty($resultatbon[0]->matricule)){
					$matriculeFirstMembre = strtoupper($resultatbon[0]->matricule) ;

					$familleAssure = ltrim(substr($matriculeFirstMembre, 4, -2),'0') ;

					$familleMatcons = ltrim(substr($matricule, 4, -2),'0') ;

					if($familleAssure != $familleMatcons){
						$status = 'error';
						$message = "Le bon n'a pas été attribué à la famille de cet assuré lors de son enrégistrement dans le système.";
                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                              <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                              <input class="form-control" type="hidden" value="'.$numerobon.'" id="numeroDeBon" >';
                              exit();
                    }else{
						$numerobon = $resultatbon[0]->numbon ;
					}
				}
				/***********CONDITION 3**************/
                # SI LE BON A ETE DELIVRE A UN SYNDICAT DONT L'ASSURE VEUT FAIRE LA CONSULTATION
				elseif(!empty($resultatbon[0]->codsit)){
					$numerobon = $resultatbon[0]->numbon ;
				}

				/**SI L'UNE DE CES TROIS CONDITIONS EST REMPLIE, ON VERIFIE SI LE BON N'A PAS ENCORE ETE UTILISE **/
				if(!empty($numerobon)){
					$resultatSituationBon = $all_model->getSituationBon($numerobon);
                    # SI LE BON N'A PAS ETE UTILISE
					if(empty($resultatSituationBon[0])){
                        if(empty($message)){
                            $status = 'success';
                            $message = "Le bon est valide, vous pouvez donc poursuivre l'opération.";
                            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                                  <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                                  <input class="form-control" type="hidden" value="'.$numerobon.'" id="numeroDeBon" >';
                                  exit();
                        }
					}else{// SI LE BON A ETE UTILISE
						if($resultatSituationBon[0]->annule == 1){
							$status = 'error';
            				$message = 'Ce bon que vous voulez utiliser a déjà été enregistré pour une autre consultation et a été annulé par la suite. Veuillez en utiliser un autre.';
                            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                                  <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                                  <input class="form-control" type="hidden" value="'.$numerobon.'" id="numeroDeBon" >';
                                  exit();
                        }elseif($resultatSituationBon[0]->annule == 0){
							$status = 'error';
            				$message = 'Ce bon que vous voulez utiliser a déjà été enregistré pour une autre consultation. Veuillez en utiliser un autre.';
                            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                                  <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                                  <input class="form-control" type="hidden" value="'.$numerobon.'" id="numeroDeBon" >';
                                    exit();
                        }
					}
				}
			}else{
				$status = 'error';
            	$message = 'Ce bon que vous voulez utiliser est inexistant dans le réseau.';

                echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                <input class="form-control" type="hidden" value="'.$numerobon.'" id="numeroDeBon" >';
                exit();
            }

            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                  <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                  <input class="form-control" type="hidden" value="'.$numerobon.'" id="numeroDeBon" >';

            exit();
	}

    public function save_bon_consultation(Request $request)
	{
        $request_data = $request->all();

        $all_model = new All_model();
        $bon_numerique = $request_data['bon_numerique'];
        $new_gestion = $request_data['new_gestion'];
        $codpresta = $request_data['prestataire'];
        if($bon_numerique == 0)
        {
            $numbon = $request_data['numero_bon'];
        }else
        {
            # GENERATION DE BON(S) POUR LE PRESTATAIRE
            // if(session()->get('userdata')['sans_bon'] == 1)
            // {
            //     distribution_automatique(session()->get('userdata')['user_codpresta']);
            // }

            $presta_array = $all_model->get_table_where('presta','codpresta',$codpresta);
            $gestion_par_service = $presta_array[0]->gestion_par_service;
            $codeservice = 3;
            $date_new_gestion = $presta_array[0]->date_new_gestion;
            $retour_new_gestion_bon = bonChronologiqueDisponible($gestion_par_service,$codeservice,$date_new_gestion);
            $numbon = $retour_new_gestion_bon['bon_a_utilise'];

            if ($retour_new_gestion_bon['status'] === 'error' && $retour_new_gestion_bon['resteStock'] > 0) {
                echo '<input type="hidden" value="erreur" id="status">
                      <input type="hidden" value="' . htmlspecialchars($retour_new_gestion_bon['message'], ENT_QUOTES, 'UTF-8') . '" id="message">';
                exit();
            }

            if($retour_new_gestion_bon['resteStock'] <= 0)
            {
                # ON DECLENCHE LE PROCESSUS D'APPROVISIONNEMENT AUTOMATIQUE
                // $ret = distribution_automatique(session()->get('userdata')['user_codpresta']);
                // $donnees_derniere_distribution_auto = $all_model->get_derniere_distribution_auto();
                // var_dump($donnees_derniere_distribution_auto);
                // exit;

                // $date_new_gestion = $presta_array[0]->date_new_gestion;
                // $retour_new_gestion_bon = bonChronologiqueDisponible($gestion_par_service,$codeservice,$date_new_gestion);
                // $numbon = $retour_new_gestion_bon['bon_a_utilise'];
                // echo 'eeee';
                // echo $numbon; exit;
                //$retour_new_gestion_bon = bonChronologiqueDisponible($gestion_par_service,$codeservice,$date_new_gestion);

                # GENERATION DU NUMERO DE BON AUTO
                $qte_bon_a_approvisionner = (int) session()->get('userdata')['qte_bon_a_approvisionner'];
                $dliasse_numerique = $all_model->getDernierNumeroBonBC();
                if ($dliasse_numerique + $qte_bon_a_approvisionner > 9999) {
                    echo '<input type="hidden" value="erreur" id="status">
                          <input type="hidden" value="La numérotation des bons BC a atteint sa limite." id="message">';
                    exit();
                }

                $nvlle_pliasse_numerique = $dliasse_numerique + 1;
                $nvlle_dliasse_numerique = $dliasse_numerique + $qte_bon_a_approvisionner;

                # GENERATION DES NOUVEAUX NUMERO DE PLIASSE ET DLIASSE
                $nvlle_pliasse = formater_numero_bon_bc($nvlle_pliasse_numerique);
                $nvlle_dliasse = formater_numero_bon_bc($nvlle_dliasse_numerique);

                $codesortie = generer_code_sortie_bon('gestionbon', 'codesortie', 'D', 7) ;
                $donnees = [
                            'codesortie' => $codesortie,
                            'dateremise' => dateheure(3),
                            'codpresta' => $codpresta,
                            'bonutilise' => 0,
                            'bonannuler' => 0,
                            'cotypbon' => 1,
                            'qtitesortie' => $qte_bon_a_approvisionner,
                            'nomporteur' => session()->get('userdata')['nompresta'],
                            'cible' => 0,
                            'pliasse' => $nvlle_pliasse,
                            'dliasse' => $nvlle_dliasse,
                            'codeservice' => 0
                        ];
                $all_model->add_ligne('gestionbon', $donnees);

                for($b = $nvlle_pliasse_numerique; $b <= $nvlle_dliasse_numerique; $b++)
                {
                    $numbon = formater_numero_bon_bc($b);
                    $donnees = ['codesortie' => $codesortie, 'numbon' => $numbon, 'dateremise' => dateheure(3)];
                    $all_model->add_ligne('tdetailbon', $donnees);
                }
                $numbon = $nvlle_pliasse;
                # FIN DE GENERATION DU NUMERO DE BON AUTO
            }else
            {
                # ON LAISSE COULER LE PROCESSUS NORMAL
            }
        }

        $matricule = strtoupper($request_data['matricule']);

        $adherent_array = $all_model->get_table_where('adherent','matricule',$matricule);

        if(empty($adherent_array[0])){
            $equival_array = $all_model->get_table_where('equival', 'ancmatricule', $matricule);

            if(!empty($equival_array[0])){
                $matricule = $equival_array[0]->matricule ;
            }
        }

        $codmed = '';

         if($bon_numerique == 0){

            if($new_gestion == 0){
                $code_affection = $request_data['code_affection'] ?? [];
                $codmed = $request_data['medecin'] ?? "";
                $numrecu = $request_data['numrecu'] ?? "";
                $qte_1 = $request_data['qte_1'] ?? "";
                $qte_2 = $request_data['qte_2'] ?? "";
                $qte_3 = $request_data['qte_3'] ?? "";
                $pr_code_1 = $request_data['pr_code_1'] ?? "";
                $pr_code_2 = $request_data['pr_code_2'] ?? "";
                $pr_code_3 = $request_data['pr_code_3'] ?? "";
                $medicament_prescrit = $request_data['medicament_prescrit'] ?? "";
            }
        }else{
            $code_affection = $request_data['code_affection'] ?? [];
            $codmed = $request_data['medecin'] ?? "";
            $numrecu = $request_data['numrecu'] ?? "";
            $qte_1 = $request_data['qte_1'] ?? "";
            $qte_2 = $request_data['qte_2'] ?? "";
            $qte_3 = $request_data['qte_3'] ?? "";
            $qte_4 = $request_data['qte_4'] ?? "";
            $qte_5 = $request_data['qte_5'] ?? "";
            $qte_6 = $request_data['qte_6'] ?? "";
            $pr_code_1 = $request_data['pr_code_1'] ?? "";
            $pr_code_2 = $request_data['pr_code_2'] ?? "";
            $pr_code_3 = $request_data['pr_code_3'] ?? "";
            $pr_code_4 = $request_data['pr_code_4'] ?? "";
            $pr_code_5 = $request_data['pr_code_5'] ?? "";
            $pr_code_6 = $request_data['pr_code_6'] ?? "";
            $medicament_prescrit = $request_data['medicament_prescrit'] ?? "";
        }

        $codgaran = $request_data['codeActe'];
        $taux = $request_data['taux'];
        $categoriePresta = $request_data['categoriePresta'];
        $mtt_prest = $request_data['montant_prestation'];
        $part_soge = $request_data['part_sogemad'];
        $ticketmoderateur = (float)$mtt_prest - (float)$part_soge;
        $codcomp = $request_data['compagnie'];
        $login = session()->get('userdata')['user_name'];

        # APPEL CONTROLE DE CONSULTATIONS EFFECTUES AVANT L'ENREGISTREMENT
        /*$type_bon = 'CONS' ;

        $retour_control_particulier = controlParticulierAvantEnregistrementDuBon($matricule,$codgaran,$type_bon);*/

        # FIN APPEL CONTROLE DE CONSULTATIONS EFFECTUES AVANT L'ENREGISTREMENT

        //$status = $retour_control_particulier['status'];

        //if($status == 'success'){
        	$dateDuJour = dateheure(1);
			$table_1 = 'bon';
			$table_2 = 'soin';
			$id_name_3 = 'codesortie';
			$table_4 = 'affection';
			$id_name_4 = 'codeaff';

			$data_1 = array('numbon' => $numbon,
								'datebon' => $dateDuJour,
								'montant' => $mtt_prest,
								'partsog' => $part_soge,
								'login' => $login,
								'matricule' => $matricule,
								'codgaran' => $codgaran,
							    'codmed' => $codmed,
								'annule' => 0,
								'codpresta' => $codpresta,
								'facture' => 0,
							    'codcomp' => $codcomp,
                                'ticket_moderateur' => $ticketmoderateur
								);

             if(($new_gestion == 0) || ($bon_numerique == 1)){

                $data_1 = array('numbon' => $numbon,
								'datebon' => $dateDuJour,
								'montant' => $mtt_prest,
								'partsog' => $part_soge,
								'login' => $login,
								'matricule' => $matricule,
								'codgaran' => $codgaran,
							    'codmed' => $codmed,
								'annule' => 0,
								'codpresta' => $codpresta,
								'facture' => 0,
								'codcomp' => $codcomp,
                                'ticket_moderateur' => $ticketmoderateur ?? 0,
                                'recu_caisse' => $numrecu
								);
             }

			$query_1 = $all_model->add_ligne_with_return_id($table_1, $data_1);

			$rowdliasse = $all_model->getInfosUseBon($codpresta,$numbon);

			if(!empty($rowdliasse) || isset($rowdliasse['dliasse'])){
				$table_3 = 'gestionbon';
				$data_3 = array('bonutilise' => '1');
				$id_name_3 = 'codesortie';
				$id_3 = $rowdliasse[0]->codesortie ;
				$query_3 = $all_model->update_ligne($table_3, $data_3, $id_name_3, $id_3);
			}

			if(($new_gestion == 0) || ($bon_numerique == 1)){

				foreach ($code_affection as $value){
					//Recherche du libelle de l'affection
					$resultat = $all_model->get_fullrow($table_4, $id_name_4, $value);
					$data_2 = array('numbon' => $numbon,
									'codeacte' => $codgaran,
									'codeaff' => $value,
									'matricule' => $matricule,
									'libaff' => '',
									'datesoin' => $dateDuJour
									);

				    $query_2 = $all_model->add_ligne($table_2, $data_2);
			    }

                if($medicament_prescrit == 'oui'){

                    $table_5 = 'prescriptions';
                    $id_name_1 = 'numbon';
                    $id_1 = $numbon;

                    $i = 1 ;
                    $nb = 6 ;

                    $all_model->delete_lignes($table_5, $id_name_1, $id_1);

                    for($i=1; $i<= $nb; $i++)
                    {
                        $qte[$i] = $request_data['qte_'.$i] ;
                        $pr_code[$i] = $request_data['pr_code_'.$i] ;
                        if ((!empty($qte[$i])) && (!empty($pr_code[$i]))){

                            $numbon = ltrim($numbon,' ') ;

                            $numbon = rtrim($numbon,' ') ;

                            $pr_code[$i] = ltrim($pr_code[$i],' ') ;

                            $pr_code[$i] = rtrim($pr_code[$i],' ') ;

                            $data_5 = array('numbon' => $numbon,
                                                'pr_code' => $pr_code[$i],
                                                'qte' => $qte[$i]
                                                );

                            $query_3 = $all_model->add_ligne_with_return_id($table_5, $data_5);
                        }

                    }
                }
			}

		    if($query_1 == 0){
                $status = 'success';
		        $message = 'Le bon a été enregistré avec succès dans la base de données.';
                echo '<input class="form-control" type="hidden" value="'.$message.'" id="message">
                  <input class="form-control" type="hidden" value="'.$status.'" id="status">
                  <input class="form-control" type="hidden" value="'.$numbon.'" id="numbon" >';

				   # MESSAGE ENVOYE A L ASSURE QUAND LE BON EST ENREGISTRE
				   $infos_bon = $all_model->get_fullrow('bon', 'numbon', $numbon);

					list($dateANG, $heure) = explode(" ", $infos_bon->datebon);

					$date_consultation = $dateANG ;

					$heure_consultation = $heure ;

					$part_assure = ($mtt_prest) - ($part_soge) ;

					$numero_membre = substr($matricule,-1) ;

					$numfamPatient = ltrim(substr($matricule, 4, -2),'0');

					$infos_adherent = $all_model->recherche_adherent_principal($numfamPatient);

					$infos_presta = $all_model->get_fullrow('presta', 'codpresta', $codpresta);

					// if($numero_membre == 1)
					// {

					// 	// $message = "Cher assuré, votre matricule ".$matricule." a été utilisé le ".date_fr($date_consultation)." à ".$heure_consultation."
                    //     // pour imprimer le bon de consultation N° ".$numbon." au sein de : ".trim($infos_presta->nompresta).".
                    //     // Montant Total : ".$mtt_prest." - Montant Assuré : ".$part_assure.".
                    //     // Si vous ne la reconnaissez pas, contactez les numéros suivants pour avoir une récompense : 0757359519 / 0152108112";

                    //     $message = "Cher assuré, une des cartes santé a été utilisée le ".date_fr($date_consultation)." à ".$heure_consultation." pour une consultation : ".trim($infos_presta->nompresta).". Montant ".$mtt_prest." Assuré ".$part_assure.". Si vous ne la reconnaissez pas, contactez le 0757359519 / 0152108112.";

                    //     /*
                    //             Cher assuré, une des cartes santé a été utilisée le 26/06/2025 à 13 : 07 :02 pour une consultation : CLINIQUE MEDICALE LE GRAND CENTRE.
                    //             Montant 12 000 Assuré 4 000 Si vous ne la reconnaissez pas, contactez le 0757359519 / 0152108112 pour une récompense.
                    //     */

					// }else{

					// 	// $message = "Cher assuré, votre matricule ".$matricule." a été utilisé le ".date_fr($date_consultation)." à ".$heure_consultation."
                    //     // pour imprimer le bon de consultation N° ".$numbon." au sein de : ".trim($infos_presta->nompresta).".
                    //     // Montant Total : ".$mtt_prest." - Montant Assuré : ".$part_assure.".
                    //     // Si vous ne la reconnaissez pas, contactez les numéros suivants pour avoir une récompense : 0757359519 / 0152108112";

                    //     $message = "Cher assuré, une des cartes santé a été utilisée le ".date_fr($date_consultation)." à ".$heure_consultation." pour une consultation : ".trim($infos_presta->nompresta).". Montant ".$mtt_prest." Assuré ".$part_assure.". Si vous ne la reconnaissez pas, contactez le 0757359519 / 0152108112.";

					// }

					// $tel = "+225".$infos_adherent[0]->tel;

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

                    // //$tel = "+2250707105714";
					// // $sms = $message ;

					// // $this->sms_internet->envoyer_sms($tel,$sms,'2');
					// # FIN MESSAGE ENVOYE A L ASSURE QUAND LE BON EST ENREGISTRE

		    }else{
		        $status = 'error';
		        $message = 'Cet enrégistrement existe déjà dans la base de données.';
                echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                  <input class="form-control" type="hidden" value="'.$status.'" id="status">
                  <input class="form-control" type="hidden" value="'.$numbon.'" id="numbon" >';

            exit();
		    }
        /*}else{
            $status = 'error';
            echo '<input class="form-control" type="hidden" value="'.$retour_control_particulier['message'].'" id="message" >
                  <input class="form-control" type="hidden" value="'.$status.'" id="status" >';

            exit();
        }*/
	}

    public function liste_medicaments(Request $request)
    {
        $all_model = new All_model();
        $medicaments = $all_model->get_table('pharmaprod');
        echo json_encode($medicaments);
    }

    public function verification_medicament(Request $request)
    {
        $request_data = $request->all();

        $all_model = new All_model();
        $admin_model = new admin_model();

        $affection_bm = $request->input('code_affection_bm') ?? "";
        $affection_bi = $request->input('code_affection_bi') ?? "";
        $type_bon = $request->input('type_bon') ?? "";
        $numero_bon = $request->input('numero_bon') ?? "";
        $matricule = strtoupper($request->input('matricule')) ?? "";
        $pr_code = $request->input('pr_code') ?? "";
        $taux_couverture = $request->input('taux_couverture') ?? "";
        $bon_complementaire = $request->input('bon_complementaire') ?? "";

        $codePresta = session()->get('userdata')['user_codpresta'] ;

        if(!empty($bon_complementaire)){

            switch ($bon_complementaire) {
                case 1:
                    $taux_couverture = 20 ;
                    break;
                case 0:
                    $infos_assure = $all_model->get_fullrow('adherent','matricule',$matricule);
                    $produit = $infos_assure->codprod ;
                    $taux_assure = $admin_model->get_taux_assure(@$produit);
                    $taux_couverture = $taux_assure[0]->tauxpol; // TAUX DE PHARMACIE
                    break;
                default:
                    $taux_couverture = 0 ;
                    break;
            }
        }


        $verification_en_pharmacie = 'oui' ;

        $resVerif = $all_model->getPathoSoigne($pr_code);
        $infos_interdiction = $all_model->verifInterdictionMedicament($pr_code,$matricule);
        $infos_medicament = $all_model->get_fullrow('pharmaprod','pr_code',$pr_code);
        $nom_medicament = $infos_medicament->pr_nom ;
        $info_rembourse = 0;

        $nbre_total = $all_model->getNbreDePriseDeProduitMensuel($matricule, $pr_code);

        if($nbre_total[0]->total > 3)
        {
            $status = 'error';
            $message = "".$nom_medicament." a déjà été servi pour ce matricule plus de trois (3) fois dans ce mois. Il est donc impossible de le saisir pour le présent bon.";

            echo "<input type='hidden' id='status' value='".$status."'>
                <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                <textarea id='message_retourne'>".$message."</textarea>" ;
                exit();
        }

        # SI LE PRODUIT SOIGNE UNE PATHOLOGIE CHRONIQUE, ON PREPARE LE LANCEMENT DU OFFCANVAS
        if(count($resVerif) > 0)
        {
            echo "<input type='text' id='medicament_pathologie' value='oui'>";
        }

        $numero_bon = formaterUnNumeroDeBon($numero_bon);

        $infos_medicament_servis_A = $all_model->verifMedicamentDejaServis($matricule,$pr_code,$numero_bon.'A',$codePresta);

        if(!empty($infos_medicament_servis_A[0])){
            $status = 'error';
            $message = "".$nom_medicament." a déjà été servi pour ce matricule (".$matricule.") sur la souche A de ce même numéro de bon (".$numero_bon."). Il est donc impossible de le saisir pour la souche B.";

            echo "<input type='hidden' id='status' value='".$status."'>
                <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                <textarea id='message_retourne'>".$message."</textarea>" ;
            exit();
        }else{
            $infos_medicament_servis_B = $all_model->verifMedicamentDejaServis($matricule,$pr_code,$numero_bon.'B',$codePresta);

            if(!empty($infos_medicament_servis_B[0])){
                $status = 'error';
                $message = "".$nom_medicament." a déjà été servi pour ce matricule (".$matricule.") sur la souche B de ce même numéro de bon (".$numero_bon."). Il est donc impossible de le saisir pour la souche A.";

                echo "<input type='hidden' id='status' value='".$status."'>
                    <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                    <textarea id='message_retourne'>".$message."</textarea>" ;
                exit();
            }
        }

        if(!empty($infos_interdiction)){
            $status = 'error';
            $message = "".$nom_medicament." ne pourra pas être servi à cet assuré pour le motif suivant : ".$infos_interdiction[0]->motif_interdiction."";

            echo "<input type='hidden' id='status' value='".$status."'>
                <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                <textarea id='message_retourne'>".$message."</textarea>" ;
                exit();
        }else{
            // 0 : Bons non complementaire & 2 : Bon complementaire à confort
            if(($type_bon == 0) || ($type_bon == 2)){

                if(($affection_bm == '') && ($affection_bi == '')){
                    $status = 'error';
                    $message = "Veuillez renseigner le où les codes affections avant de poursuivre. Cliquer à nouveau sur le bouton VERIFIER situé en haut.";
                    echo "<input type='hidden' id='status' value=".$status.">
                        <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                        <textarea id='message_retourne'>".$message."</textarea>" ;
                    exit();
                }

                if(!empty($infos_medicament)){
                    $info_rembourse = $infos_medicament->rembourse_en_comp ;
                    $code_non_conforme = $infos_medicament->code_non_conforme ;
                    $tableau_code = explode("|", $code_non_conforme) ;

                    // Autorisation via table d'exceptions: si présent, on considère remboursé
                    if ($all_model->isMedicamentAutorisePourMatricule($pr_code, $matricule)) {
                        $info_rembourse = 0;
                    }

                    if($verification_en_pharmacie == 'oui'){
                        if((!empty($affection_bm)) || (empty($affection_bi))){

                            $yes_in = 0 ;
                            $cpt = 0 ;
                            foreach ($affection_bm as $key => $affection) {
                                if(in_array($affection,$tableau_code)){
                                    $yes_in ++ ;
                                }else{
                                    $yes_in -- ;
                                }
                                $cpt ++ ;
                            }

                            if($yes_in == $cpt){
                                if($cpt > 1){
                                    $nbre_codes = 'Il n\'existe aucune correspondance entre les codes affections renseignés et le médicament choisi. Veuillez informer le medecin qui a fait la prescription.' ;
                                }else{
                                    $nbre_codes = 'Il n\'existe aucune correspondance entre le code affection renseigné et le médicament choisi. Veuillez informer le medecin qui a fait la prescription.' ;
                                }

                                $status = 'error';
                                $message = "".$nom_medicament." ne pourra pas être servi en pharmacie pour ce bon. ".$nbre_codes."";
                                echo "<input type='hidden' id='status' value='".$status."'>
                                        <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                                        <textarea id='message_retourne'>".$message."</textarea>" ;

                                    exit();
                            }
                        }

                        $infos_affection_soin = $all_model->get_table_where('soin','numbon',$numero_bon);
                        $infos_affection_soin_pharma = $all_model->get_table_where('soin_pharma','numbon',$numero_bon);

                        $infos_affection = [] ;

                        if(!empty($infos_affection_soin[0])){
                            $infos_affection = $infos_affection_soin ;
                        }elseif (!empty($infos_affection_soin_pharma[0])) {
                            $infos_affection = $infos_affection_soin_pharma ;
                        }

                        if((!empty($affection_bi)) && (!empty($infos_affection))){
                            $yes_in = 0 ;
                            $cpt = 0 ;
                            foreach ($infos_affection as $key => $affection) {
                                if(in_array($affection->codeaff,$tableau_code)){
                                    $yes_in ++ ;
                                }else{
                                    $yes_in -- ;
                                }
                                $cpt ++ ;
                            }

                            if($yes_in == $cpt){
                                if($cpt > 1){
                                    $nbre_codes = 'Il n\'existe aucune correspondance entre les codes affections du bon et le médicament choisi.' ;
                                }else{
                                    $nbre_codes = 'Il n\'existe aucune correspondance entre le code affection du bon et le médicament choisi.' ;
                                }
                                $status = 'error';
                                $message = "".$nom_medicament." ne peut pas être servi pour ce bon. ".$nbre_codes."";
                                echo "<input type='hidden' id='status' value=".$status.">
                                    <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                                    <textarea id='message_retourne'>".$message."</textarea>" ;
                                exit();
                            }
                        }
                    }
                }

            }

            if(!empty($resVerif)){

                $concatenation = '';

                foreach($resVerif as $key => $value)
                {
                    $codpatho = $value->codpat;

                    $concatenation .= "','".$codpatho;
                }

                $codpatho = ltrim($concatenation,"','");

                if(isset($codpatho) || ($codpatho != '') || (!empty($codpatho))){

                    $idpathodeclare = $all_model->getPathoDeclare($codpatho,$matricule);

                    $resMedic = $all_model->getUniquePharmaProd($pr_code);

                    $nomMedic = $resMedic[0]->pr_nom;

                    if(empty($idpathodeclare)){
                        if($nomMedic){

                            $status = 'error';

                            $message = "".$nomMedic." ne pourra pas être servi pour cet assuré. La pathologie est non déclarée à l'assurance. L'assuré doit donc se rendre à SOGEMAD ou joindre l'assurance pour changer ou activer sa carte.</br> Contact : 01 52 10 81 12.";

                            echo "<input type='hidden' id='status' value='".$status."'>
                                <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                                <textarea id='message_retourne'>".$message."</textarea>" ;
                                exit();
                        }
                    }else{
                        $resultatAdherent = $all_model->get_table_where('adherent','matricule',$matricule);
                        $patho_chronique = $resultatAdherent[0]->patho_chronique;
                        $taux_majoration = $resultatAdherent[0]->taux_majoration;
                        $type_accord = $resultatAdherent[0]->accord_patho;
                        $date_debut_patho = $resultatAdherent[0]->date_debut_patho;

                        $date_fin_patho = $resultatAdherent[0]->date_fin_patho;

                        if(empty($taux_majoration)){
                            $taux_majoration = 0 ;
                        }

                        switch ($type_accord) {
                            case 1: //1 : Majoration acceptée
                                # code...
                                break;
                            case 2: // 2 : Majoration refusée
                                $status = 'error';
                                $message = "".$nomMedic." ne pourra pas être servi pour cet assuré. L'asssuré n'a pas accepté la majoration liée à la pathologie. Il doit donc se rendre à SOGEMAD ou contacter l'assurance pour regulariser cette situation.";

                                echo "<input type='hidden' id='status' value='".$status."'>
                                    <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                                    <textarea id='message_retourne'>".$message."</textarea>" ;

                                    exit();
                                break;
                            case 3: // 3 : Majoration Annulée
                                $status = 'error';
                                $message = "".$nomMedic." ne pourra pas être servi pour cet assuré. L'asssuré a signifié à l'assurance qu'il n'est plus sous ce traitement. Il doit donc se rendre à SOGEMAD ou contacter l'assurance pour regulariser cette situation.";

                                echo "<input type='hidden' id='status' value='".$status."'>
                                    <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                                    <textarea id='message_retourne'>".$message."</textarea>" ;

                                    exit();
                                break;
                            case 4: // 4 : Accord de 24h
                                if(date('Y-m-d') > $date_debut_patho){
                                    $status = 'error';

                                    $message = "".$nomMedic." ne pourra pas être servi pour cet assuré. L'asssuré avait bénéficié d'un accord de 24H pour se faire servir ce médicament. Il doit donc se rendre à SOGEMAD ou contacter l'assurance pour regulariser cette situation.";

                                    echo "<input type='hidden' id='status' value='".$status."'>
                                        <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                                        <textarea id='message_retourne'>".$message."</textarea>" ;
                                    exit();
                                }
                            break;
                            default:
                                    # code...
                            break;
                        }

                        if(($patho_chronique == 1)&&($taux_majoration != $taux_couverture)){

                            if(($taux_couverture > $taux_majoration)&&($bon_complementaire != 1))
                            {
                                $status = 'error';
                                $message= "Le taux à utiliser pour servir le bon doit être obligatoirement ".$taux_majoration.". Veuillez donc verifier si le bon est complémentaire à la MUGEFCI ou à la CMU.";

                                if($taux_majoration == 0){
                                    $message= "Problème de paramétrage du taux de majoration. Veuillez contacter SOGEMAD pour parametrer ce taux avant de poursuivre.";
                                }

                                if($taux_couverture == 0){
                                    $message= "Problème de paramétrage du taux de couverture en pharmacie. Veuillez contacter SOGEMAD pour parametrer ce taux avant de poursuivre.";
                                }

                                echo "<input type='hidden' id='status' value='".$status."'>
                                    <input type='hidden' id='taux_majoration' value='".$taux_majoration."'>
                                    <textarea id='message_retourne'>".$message."</textarea>" ;
                                    exit();
                            }

                        }else{
                            if(($taux_couverture != 30)&&($info_rembourse == 1)&&($nom_medicament != '')){
                                $status = 'error';
                                $message = "Le produit ".$infos_medicament->pr_nom." que vous avez saisi n'est pas remboursé par SOGEMAD.";

                                echo "<input type='hidden' id='status' value='".$status."'>
                                        <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                                        <textarea id='message_retourne'>".$message."</textarea>" ;
                                        exit();
                            }
                        }
                    }
                }else{
                    if(($taux_couverture != 30)&&($info_rembourse == 1)&&($nom_medicament != '')){
                        $status = 'error';

                        $message = "Le produit ".$infos_medicament->pr_nom." que vous avez saisi n'est pas remboursé par SOGEMAD.";

                                echo "<input type='hidden' id='status' value='".$status."'>
                                    <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                                    <textarea id='message_retourne'>".$message."</textarea>" ;

                                exit();
                    }
                }
            }

            if(($taux_couverture != 30)&&($info_rembourse == 1)&&($nom_medicament != '')){
                $status = 'error';

                $message = "Le produit ".$infos_medicament->pr_nom." que vous avez saisi n'est pas remboursé par SOGEMAD.";

                echo "<input type='hidden' id='status' value='".$status."'>
                        <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                        <textarea id='message_retourne'>".$message."</textarea>" ;
                exit();
            }
        }

        // AJOUT : Vérification stricte de la déclaration de pathologie pour tous les types de bons
        if(!empty($resVerif)){
            $concatenation = '';
            foreach($resVerif as $key => $value) {
                $codpatho = $value->codpat;
                $concatenation .= "','".$codpatho;
            }
            $codpatho = ltrim($concatenation, "','");
            if(isset($codpatho) && $codpatho != '' && !empty($codpatho)){
                $idpathodeclare = $all_model->getPathoDeclare($codpatho,$matricule);
                $resMedic = $all_model->getUniquePharmaProd($pr_code);
                $nomMedic = $resMedic[0]->pr_nom ?? $nom_medicament;
                if(empty($idpathodeclare)){
                    $status = 'error';
                    $message = "$nomMedic ne pourra pas être servi pour cet assuré. La pathologie est non déclarée à l'assurance. L'assuré doit donc se rendre à SOGEMAD ou joindre l'assurance pour changer ou activer sa carte.<br> Contact : 01 52 10 81 12.";
                    echo "<input type='hidden' id='status' value='".$status."'>
                        <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
                        <textarea id='message_retourne'>".$message."</textarea>" ;
                    exit();
                }
            }
        }

        // Vérification patho_chronique/code affection lors du choix du médicament
        $adherent = $all_model->get_table_where('adherent', 'matricule', $matricule);
        $adherent = !empty($adherent[0]) ? $adherent[0] : null;
        $patho_chronique = $adherent && isset($adherent->patho_chronique) ? $adherent->patho_chronique : 0;

        if ((($type_bon == 2) || ($type_bon == 5)) && !empty($affection_bm)) {
            if ($patho_chronique == 0) {
                $status = 'error';
                $message = "L'assuré n'a pas déclaré de pathologie chronique. Il est donc impossible de délivrer ce médicament.";
                echo "<input type='hidden' id='status' value=".$status.">\n"
                    ."<textarea rows='2' id='message_retourne'>".$message."</textarea>";
                exit();
            }
            foreach ((array)$affection_bm as $code_aff) {
                $patho = $all_model->verifie_si_code_pathologie_declare($matricule, $code_aff);
                if (empty($patho)) {
                    $status = 'error';
                    $message = "L'assuré n'a pas déclaré la pathologie liée au code affection $code_aff.";
                    echo "<input type='hidden' id='status' value=".$status.">\n"
                        ."<textarea rows='2' id='message_retourne'>".$message."</textarea>";
                    exit();
                }
            }
        }

        // Vérification patho_chronique/code affection obligatoire, y compris pour les assurés confort
        $matricule_confort = $request->input('matriculeConfort') ?? $request->input('carte_confort') ?? null;
        $matricule_a_verifier = $matricule;
        if (!empty($matricule_confort)) {
            $matricule_a_verifier = strtoupper($matricule_confort);
        }
        $adherent = $all_model->get_table_where('adherent', 'matricule', $matricule_a_verifier);
        $adherent = !empty($adherent[0]) ? $adherent[0] : null;
        $patho_chronique = $adherent && isset($adherent->patho_chronique) ? $adherent->patho_chronique : 0;

        if ((($type_bon == 2) || ($type_bon == 5) || !empty($matricule_confort)) && !empty($affection_bm)) {
            if ($patho_chronique == 0) {
                $status = 'error';
                $message = "L'assuré n'a pas déclaré de pathologie chronique. Il est donc impossible de délivrer ce médicament.";
                echo "<input type='hidden' id='status' value=".$status.">\n"
                    ."<textarea rows='2' id='message_retourne'>".$message."</textarea>";
                exit();
            }
            foreach ((array)$affection_bm as $code_aff) {
                $patho = $all_model->verifie_si_code_pathologie_declare($matricule_a_verifier, $code_aff);
                if (empty($patho)) {
                    $status = 'error';
                    $message = "L'assuré n'a pas déclaré la pathologie liée au code affection $code_aff.";
                    echo "<input type='hidden' id='status' value=".$status.">\n"
                        ."<textarea rows='2' id='message_retourne'>".$message."</textarea>";
                    exit();
                }
            }
        }

        // Si toutes les vérifications sont passées avec succès
        echo "<input type='hidden' id='status' value='success'>
            <input type='hidden' id='taux_majoration' value='".$taux_couverture."'>
            <textarea id='message_retourne'>Médicament vérifié avec succès</textarea>" ;
        exit();
    }

    public function save_code_affection(Request $request)
    {
        $all_model = new All_model();

        $numbon = $request->input('numero_bon') ?? "";
        $matricule = strtoupper($request->input('matricule')) ?? "";
        $codgaran = $request->input('codgaran') ?? "";
        $code_affection = $request->input('code_affection') ?? "";
        $codmed = $request->input('medecin') ?? "";
        $ticketmoderateur = $request->input('ticketmoderateur') ?? "";
        $numrecu = $request->input('numrecu') ?? "";
        $medicament_prescrit = $request->input('medicament_prescrit') ?? "";
        $infosDuTableau = $request->input('infosDuTableau') ?? "";
        $choix = $request->input('choix') ?? "";

        $codpresta = session()->get('userdata')['user_codpresta'] ?? null;
        $infosBon = $numbon !== ''
            ? $all_model->get_table_where('bon', 'numbon', $numbon)
            : [];
        if (!$codpresta || empty($infosBon[0]) || (string)$infosBon[0]->codpresta !== (string)$codpresta) {
            echo '<input class="form-control" type="hidden" value="Ce bon est introuvable ou ne relève pas de votre prestataire." id="message">
                <input class="form-control" type="hidden" value="erreur" id="status">';
            return;
        }
        $ticketmoderateur = $infosBon[0]->ticket_moderateur ?? 0;

        $hasAffections = is_array($code_affection)
            && count(array_filter($code_affection, function ($code) {
                return trim((string)$code) !== '';
            })) > 0;
        $hasMedication = false;
        if (is_array($infosDuTableau)) {
            foreach ($infosDuTableau as $medication) {
                $parts = explode('|', (string)$medication);
                if (count($parts) >= 3 && trim($parts[1]) !== '' && (int)$parts[2] > 0) {
                    $hasMedication = true;
                    break;
                }
            }
        }

        if (
            trim((string)$codmed) === ''
            || !$hasAffections
            || !is_numeric($ticketmoderateur)
            || (float)$ticketmoderateur < 0
            || (float)$ticketmoderateur > 10000
            || trim((string)$numrecu) === ''
            || $medicament_prescrit !== 'oui'
            || !$hasMedication
        ) {
            $message = 'Renseignez le médecin, les codes affection, le montant payé, le numéro du reçu et au moins un médicament.';
            return response('<input type="hidden" value="'.e($message).'" id="message">
                <input type="hidden" value="erreur" id="status">');
        }

        # ENREGISTREMENT DES MEDICAMENTS A RENOUVELLER
        $medicaments_a_renouveller = Session::get('donnees_renouvellement');
        foreach ($medicaments_a_renouveller as $value)
        {
            # VERIFIONS SI LE MEDICAMENT EST DEJA PRESCRIT POUR CE MATRICULE
            $verification = $all_model->verif_si_produit_renouvelle_deja($value['matricule'], $value['pr_code']);
            if(count($verification) > 0)
            {
                $req_update = "UPDATE renouvellement_medicament
                               SET periode = '".$value['periode']."',
                                    reste_periode = '".$value['periode']."',
                                    date = '".dateheure(3)."',
                                    heure = '".dateheure(5)."'
                               WHERE matricule = '".$value['matricule']."'
                                    AND pr_code = '".$value['pr_code']."'";
                $all_model->applique_maj($req_update);
            }else
            {
                $donnees_renouv = [
                                    'matricule' => $value['matricule'],
                                    'pr_code' => $value['pr_code'],
                                    'periode' => $value['periode'],
                                    'reste_periode' => $value['periode'],
                                    'date' => dateheure(3),
                                    'heure' => dateheure(5)
                                ];
                $all_model->add_ligne('renouvellement_medicament', $donnees_renouv);
            }
        }
        Session::put('donnees_renouvellement', []);
        # FIN ENREGISTREMENT DES MEDICAMENTS A RENOUVELLER

        $dateDuJour = dateheure(1);
        $table_1 = 'bon';
        $id_name_1 = 'numbon';
        $id_1 = $numbon ;
        $table_2 = 'soin';
        $id_name_3 = 'codesortie';
        $table_4 = 'affection';
        $id_name_4 = 'codeaff';

        if($medicament_prescrit == 'non'){
                $ticketmoderateur = 0 ;
                $numrecu = '';
        }

        if($ticketmoderateur == ''){
                $ticketmoderateur = 0 ;
                $numrecu = '';
        }

        $data_1 = array('codmed' => $codmed,'ticket_moderateur' => $ticketmoderateur ?? 0,'recu_caisse' => $numrecu);

        $all_model->update_ligne($table_1, $data_1, $id_name_1, $id_1);

        $all_model->delete_lignes($table_2, $id_name_1, $id_1);

        foreach ($code_affection as $value){
            #Recherche du libelle de l'affection
            $resultat = $all_model->get_fullrow($table_4, $id_name_4, $value);
            $data_2 = array('numbon' => $numbon,
                            'codeacte' => $codgaran,
                            'codeaff' => $value,
                            'matricule' => $matricule,
                            'libaff' => '',
                            'datesoin' => $dateDuJour
                            );
            $query_2 = $all_model->add_ligne_with_return_id($table_2, $data_2);
        }

        if($medicament_prescrit == 'oui'){
            $table_5 = 'prescriptions';
            $id_name_1 = 'numbon';
            $id_1 = $numbon;

            $all_model->delete_lignes($table_5, $id_name_1, $id_1);

            foreach($infosDuTableau as $value){
                $infosTableau = explode("|", $value);
                $numeroDeBon = $infosTableau[0] ;
                $pr_code = $infosTableau[1] ;
                $qte = $infosTableau[2] ;

                $data_5 = array('numbon' => $numbon,
                                'pr_code' => $pr_code,
                                'qte' => $qte
                                );

                $query_3 = $all_model->add_ligne_with_return_id($table_5, $data_5);
            }
        }else{
            $table_5 = 'prescriptions';
            $id_name_1 = 'numbon';
            $id_1 = $numbon;

            $all_model->delete_lignes($table_5, $id_name_1, $id_1);
        }

        switch ($choix) {
            case 'save':
                if($query_2 >= 1){
                    $status = 'success';
                    $message = 'Le bon a été enrégistré avec succès dans la base de données.';
                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                    }else{
                        $status = 'error';
                        $message = 'Cet enrégistrement existe déjà dans la base de données.';
                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                    <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                    exit();
                }
                break;
            case 'update':

                if($query_2 >= 1){
                    $status = 'success';
                    $message = 'Le bon a été modifié avec succès dans la base de données.';
                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >';

                    }else{
                        $status = 'error';
                        $message = 'Cet enrégistrement existe déjà dans la base de données.';
                        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                        exit();
                    }
                break;

            default:
                # code...
            break;
        }
    }

    public function preparation_renouvellement(Request $request)
    {
        $all_model = new All_model();
        $matricule = $request->input('matricule') ?? "";
        $pr_code = $request->input('pr_code') ?? "";
        $periode = $request->input('periode') ?? "";
        $renouvellement = $request->input('renouvellement') ?? "";
        $donnees = [];

        $donnees = [
                        'matricule' => $matricule,
                        'pr_code' => $pr_code,
                        'periode' => $periode
                    ];

        # DONNEES DEJA MISES EN TABLEAU
        $anc_donnees = Session::get('donnees_renouvellement');

        if($renouvellement == 'non')
        {
            foreach ($anc_donnees as $key => $ligne)
            {
                if ($ligne['pr_code'] === $pr_code)
                {
                    unset($anc_donnees[$key]);
                }
            }
            $anc_donnees = array_values($anc_donnees);
        }else
        {
            $anc_donnees[] = $donnees;
        }

        # MISE EN TABLEAU
        Session::put('donnees_renouvellement', $anc_donnees);
        // $donnees = array_merge($donnees, $nouv_donnees);
        $anc_donnees = Session::get('donnees_renouvellement');
        // var_dump($anc_donnees);
        // var_dump($anc_donnees); exit;
    }
}
