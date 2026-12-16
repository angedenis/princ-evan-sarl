<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\All_model;
use App\Models\admin_model;
use PDF;

class ImagerieBiologieController extends Controller
{
    public function recherche_facture_examen(Request $request)
	{
        $request_data = $request->all();

        $all_model = new All_model();

        $choix = $request_data['choix'];
        $examen_id = $request_data['examen_id'];
        $examen_data = $all_model->get_table_where('examen', 'numexam', $examen_id)[0];
        $cotation = $examen_data->cot ;
        $familleExamen = $examen_data->codfamexam ;

        $codePresta = $request_data['codePresta'];
        $typeTarifAssure = $request_data['typeTarifAssure'];
        $codeProduit = $request_data['codeProduit'];

        $infosPresta = $all_model->get_fullrow('presta', 'codpresta', $codePresta);

        $tarifDouble = $infosPresta->tarifdouble ;
        $tarif_AM = $infosPresta->tarif_AM;
        $tarif_AP = $infosPresta->tarif_AP;
        $tarif_PB = 1 ;

        $infos_tarification = type_tarification($tarif_AP, $tarif_AM,$typeTarifAssure);

        $tabletarif_assure = $infos_tarification['table_assure'] ;
        $niveau_assure = $infos_tarification['niveau_assure'] ;
        $niveau_presta = $infos_tarification['niveau_presta'] ;
        $tabletarif_prestataire = $infos_tarification['table_de_tarification'] ;

        if($niveau_presta > $niveau_assure){
            $payerDifference = 'oui';
        }else{
            $payerDifference = 'non';
        }

        $niveauProduit = 1 ;
        $infosNiveauProduit = $all_model->get_niveau_infos($codeProduit);

        if(!empty($infosNiveauProduit)){
            $niveauProduit = $infosNiveauProduit[0]->numniv ;
        }

        switch ($choix) {
            case 'save_biologie':

                    switch ($tarifDouble) {
                        case '0':
                            # LA VALEUR DU "B" POUR LA BIOLOGIE
                            $codeGarantie = 'B' ;
                            $b_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie) ;
                            $b_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie) ;
                            break;
                        case '1':
                            # LA VALEUR DU "B" POUR LA BIOLOGIE
                            $codeGarantie = 'B' ;
                            $b_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie, ['codeProduit' => $codeProduit]) ;
                            $b_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie, ['codeProduit' => $codeProduit]) ;
                            break;

                        default:
                            # LA VALEUR DU "B" POUR LA BIOLOGIE
                            $codeGarantie = 'B' ;
                            $b_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie) ;
                            $b_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie) ;
                        break;
                    }

                    if(empty(($b_presta))){
                        $b_presta = $all_model->getTarifsDeMemeNiveau($tabletarif_prestataire, $codePresta, $codeGarantie,$niveauProduit) ;
                    }

                    if(empty(($b_assure))){
                        $b_assure = $all_model->getTarifsDeMemeNiveau($tabletarif_assure, $codePresta, $codeGarantie,$niveauProduit) ;
                    }

                    if(!empty(($b_assure) && ($b_presta))){
                        $montantBAssure = $b_assure[0]->mtjour;
                        $montantBPresta = $b_presta[0]->mtjour;
                        $differenceMontantB = $montantBPresta - $montantBAssure ;

                        if($differenceMontantB < 0){
                            $differenceMontantB = 0 ;
                        }

                        $data = ["differenceMontantB" => $differenceMontantB,"cotation" => $cotation,"valeurB" => $montantBPresta,"montantBAssure" => $montantBAssure,"payerDifference" => $payerDifference] ;
                        echo json_encode($data);
                        exit();
                    }else{
                        if(!empty(($b_presta))){
                            $montantBPresta = $b_presta[0]->mtjour;
                        }else{
                            $montantBPresta = 0;
                        }

                        if(!empty(($b_assure))){
                            $montantBAssure = $b_assure[0]->mtjour;
                        }else{
                            $montantBAssure = 0;
                        }

                        $differenceMontantB = $montantBPresta - $montantBAssure ;

                        $data = ["differenceMontantB" => $differenceMontantB,"cotation" => $cotation,"valeurB" => $montantBPresta,"montantBAssure" => $montantBAssure,"payerDifference" => $payerDifference] ;
                        echo json_encode($data);
                        exit();
                    }
            break;
            case 'save_imagerie':

                    if(strtoupper($familleExamen) == 'Z'){
                        $codeGarantie = 'Z' ;
                    }else{
                        $codeGarantie = $examen_data->codgaran ;
                    }

                    switch ($tarifDouble) {
                        case '0':
                            $tarif_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie) ;
                            $tarif_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie) ;
                            break;
                        case '1':
                            $tarif_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie, ['codeProduit' => $codeProduit]) ;
                            $tarif_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie, ['codeProduit' => $codeProduit]) ;
                            break;

                        default:
                            $tarif_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie) ;
                            $tarif_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie) ;
                            break;
                    }

                    if(empty(($tarif_presta))){
                        $tarif_presta = $all_model->getTarifsDeMemeNiveau($tabletarif_prestataire, $codePresta, $codeGarantie,$niveauProduit) ;
                    }

                    if(empty(($tarif_assure))){
                        $tarif_assure = $all_model->getTarifsDeMemeNiveau($tabletarif_assure, $codePresta, $codeGarantie,$niveauProduit) ;
                    }

                    if(!empty(($tarif_presta) && ($tarif_assure))){
                        $montantAssure = $tarif_assure[0]->mtjour;
                        $montantPresta = $tarif_presta[0]->mtjour;
                        $differenceMontant = $montantPresta - $montantAssure ;

                        if($differenceMontant < 0){
                            $differenceMontant = 0 ;
                        }

                        $data = ["cotation" => $cotation,"differenceMontant" => $differenceMontant,"montantPresta" => $montantPresta,"montantAssure" => $montantAssure,"payerDifference" => $payerDifference, "familleExamen" => strtoupper($familleExamen)] ;
                        echo json_encode($data);
                        exit();
                    }else{
                        if(!empty(($tarif_presta))){
                            $montantPresta = $tarif_presta[0]->mtjour;
                        }else{
                            $montantPresta = 0;
                        }

                        if(!empty(($tarif_assure))){
                            $montantAssure = $tarif_assure[0]->mtjour;
                        }else{
                            $montantAssure = 0;
                        }

                        $differenceMontant = $montantPresta - $montantAssure ;
                        $data = ["cotation" => $cotation,"differenceMontant" => $differenceMontant,"montantPresta" => $montantPresta,"montantAssure" => $montantAssure,"payerDifference" => $payerDifference, "familleExamen" => strtoupper($familleExamen)] ;
                        echo json_encode($data);
                        exit();
                    }
            break;

            default:
                # code...
            break;
        }
	}

    public function recherche_liste_examen(Request $request)
	{
        $request_data = $request->all();
        $all_model = new All_model();

        $choix = $request_data['choix'];

        switch ($choix) {
            case 'save_biologie':
                $typeExamen = 'biologie' ;
                break;
            case 'save_imagerie':
                $typeExamen = 'imagerie' ;
                break;

            default:
                # code...
                break;
        }

        $examens_biologiques = $all_model->getListeExamens(['typeExamen' => $typeExamen]);

        foreach ($examens_biologiques as $value) {
            $data[] = ['numexam'=>$value->numexam,'denomination'=>$value->denomination,];
        }

		echo json_encode($data);
	}

    public function recherche_tarifs_imagerie($numexam){

		$patient_id = $this->input->post('patient_id');

		$mode_patient = $this->input->post('mode_patient');

		/****************************************/
		if($patient_id != '')
		{
			$infos_patient = $this->all_model->get_fullrow('patient', 'idenregistremetpatient',$patient_id);

        	if(!empty($infos_patient))
			{
			   	if($infos_patient['codeproduit'] != '')
			   	{
			   		$codeproduit = $infos_patient['codeproduit'] ;
			   	}
			   	else
			   	{
			   		$codeproduit = "" ;
			   	}
			}
			else
			{
				$codeproduit = "" ;
			}

			$infos_examen = $this->all_model->get_fullrow('examen','numexam',$numexam);

			$codgaran = $infos_examen['codgaran'];

			if($mode_patient == 0)
			{
				$codeassurance = $infos_patient['codeassurance'] ;
				$this->db->select('*');
				$this->db->from('patient');
				$this->db->join('tarifs', 'patient.codeassurance = tarifs.codeassurance');
				$this->db->where('patient.idenregistremetpatient', $patient_id);
				$this->db->where('tarifs.codgaran', $codgaran);
				$this->db->where('tarifs.codeproduit', $codeproduit);
				$this->db->where('patient.codeassurance', $codeassurance);
				$query = $this->db->get();
			}else{
				$codeassurance = 'NONAS' ;

				$this->db->select('*');
				$this->db->from('patient');
				$this->db->join('tarifs', 'patient.codeassurance = tarifs.codeassurance');
				$this->db->where('tarifs.codgaran', $codgaran);
				$this->db->where('patient.codeassurance', $codeassurance);
				$query = $this->db->get();
			}



			$resRechval = $query->row_array();

			echo json_encode($resRechval);
		}
	}

    public function save_demande_biologie_imagerie(Request $req)
    {
        $all_model = new All_model();

        $contact_patient = $req->input('contact_patient') ?? "";
        $renseignement_clinique = $req->input('renseignement_clinique') ?? "";
        $medecin = $req->input('medecin') ?? "";
        $specialite_medecin = $req->input('specialite_medecin') ?? "";
        $matricule = strtoupper($req->input('matricule')) ?? "";
        $choix = $req->input('choix') ?? "";
        $montant_total = $req->input('montant_total') ?? "";
        $part_assurance = $req->input('part_assurance') ?? "";
        $ticket_moderateur = $req->input('ticket_moderateur') ?? "";
        $montant_prelevement = $req->input('montant_prelevement') ?? "";
        $valeur_b = $req->input('valeur_b') ?? "";
        $valeur_z = $req->input('valeur_z') ?? "";
        $valeur_psang = $req->input('valeur_psang') ?? "";
        $numExamen = $req->input('numExamen') ?? "";
        $codePresta = $req->input('codePresta') ?? "";
        $typeExamen = $req->input('typeExamen') ?? "";
        $montantPsangSouscrit = $req->input('montantPsangSouscrit') ?? "";
        $montantPsangApplique = $req->input('montantPsangApplique') ?? "";

        $adherent_array = $all_model->get_table_where('adherent','matricule',$matricule);

        if(empty($adherent_array[0])){
            $equival_array = $all_model->get_table_where('equival', 'ancmatricule', $matricule);

            if(!empty($equival_array[0])){
                $matricule = $equival_array[0]->matricule ;
            }
        }


        $dateDuJour = dateheure(3);

        $heurDuJour = dateheure(5);

        $typedemande = $typeExamen ;

        $periode = 'mois';

        /**CONTROLE DES DEMANDES DE BIOLOGIE SOUMISES A ENTENTE PREALABLE **/

        	$resultBonFacture = $all_model->getNbreDeBonValide($matricule,$typedemande,$periode);

			$nbreDeBon = $resultBonFacture[0]->nbreDeBon;

			$dateMax = $resultBonFacture[0]->dateMax;

		/**SI LE NOMBRE DE BONS DE BIOLOGIE ACCORDES A DEJE ATTEINT 3 POUR LE MOIS EN COURS **/

        /*if($nbreDeBon > 3){
			$date_autorisation = dateheure(3);

			if($typedemande == 'biologie'){
				$type_bon = 'ANA' ;
				$codgaran = 'ANA' ;
			}

			if($typedemande == 'imagerie'){
				$type_bon = 'RAD' ;
				$codgaran = 'RAD' ;
			}

			$infos_autorisation  = $all_model->get_autorisations_diverses($type_bon, $matricule, $codePresta, $codgaran, $date_autorisation) ;

			if(empty($infos_autorisation[0])){

                $status = 'erreur';
                $message = "<center>
                                <font color='#FF0000' style='font-size:24px'> ATTENTION VEUILLEZ INFORMER L'ASSURE ! ! ! </font><br><br>
                                <font color='#FF0000' style='font-size:20px'>
                                    <p>
                                        Vous avez épuisé votre stock de bons en ".$typedemande." pour ce mois.<br>
                                        Veuillez contacter l'assurance SOGEMAD aux numéros suivants : <br>
                                        20 22 09 71 / 53 43 44 45 / 52 10 81012 / 57 35 95 19. <br>
                                        Sinon, aucune demande de prise en charge en biologie ne sera possible.<br><br>
                                    </p>
                                </font><br>
                            </center>";

                echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                      <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                exit();
			}else{
				$nbre_bon_autorise = $infos_autorisation[0]->nbre_bon_autorise;
				$nbre_bon_imprime = $infos_autorisation[0]->nbre_bon_imprime;

				if($nbre_bon_imprime == $nbre_bon_autorise){

                    $status = 'erreur';
                    $message = "<center>
                                    <font color='#FF0000' style='font-size:24px'> ATTENTION VEUILLEZ INFORMER L'ASSURE ! ! ! </font><br><br>
                                    <font color='#FF0000' style='font-size:20px'>
                                        <p>
                                            Le nombre de bon en ".$typedemande." autorisé aujourd'hui pour cet assuré a été atteint.
                                            Vous n'êtes donc pas autorisé à enregistrer celui-ci.
                                            Pour plus d'informations, veuillez contacter SOGEMAD aux numéros suivants :
                                            27 20 22 09 71 / 01 53 43 44 45 / 01 52 10 81012 / 07 57 35 95 19.
                                        </p>
                                    </font><br>
                                </center>";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                    exit();

				}else{
					$nbre_bon_imprime = $nbre_bon_imprime + 1 ;
					$data = array('nbre_bon_imprime' => $nbre_bon_imprime);
					$all_model->update_ligne('autorisations_diverses', $data, 'id', $infos_autorisation[0]->id);
				}
			}
		}else{*/

			if(empty($numExamen)){
                $status = 'erreur';
                $message = "Aucun examen n'a été sélectioné pour cette demande. Veuillez donc sélectionner les examens demandés par le médecin au niveau de la zone prévue à cet effet.";

                echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                      <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                exit();
			}else{
				$table_1 = 'demandeprischar';
				$table_2 = 'examendemande';
				$table_3 = 'examen';
				$id_name_3 = 'numexam';
				$table_demande_attente = 'demandeprischar';
				$id_name = $champ_demande_attente = 'numdemande';
                $table_demande_accordee = 'bondanalyse';
                $champ_demande_accordee = 'numbonanal' ;

				if($typedemande == 'biologie'){
					$radical = 'ANA';
				}elseif($typedemande == 'imagerie'){
					$radical = 'RAD' ;
				}

                $numero = genere_numero_prise_en_charge($table_demande_attente, $champ_demande_attente, $table_demande_accordee, $champ_demande_accordee, $radical) ;

                # VERIFIER SI LE NUMERO N'EXISTE PAS
                $donnees_verif = $all_model->get_table_where($table_demande_attente, $champ_demande_attente, $numero);
                if(count($donnees_verif) != 0)
                {
                    $numero = genere_numero_prise_en_charge($table_demande_attente, $champ_demande_attente, $table_demande_accordee, $champ_demande_accordee, $radical) ;
                }

                    $type_exam = 'analyse';

					$data_1 = array('numdemande' => $numero,
									'typedemande' => $type_exam,
									'matricule' => $matricule,
									'codpresta' => $codePresta,
									'medecin' => $medecin,
									'date' => $dateDuJour,
									'heure' => $heurDuJour,
									'service' => '',
									'renseigclini' => $renseignement_clinique,
									'motifhospit' => '',
									'avis' => '',
									'nbrejour' => NULL,
									'etatdemande' => '',
									'motifrefus' => '',
									'daterefus' => NULL,
									'heurerefus' => NULL,
									'tel' => $contact_patient,
									'specialitemed' => $specialite_medecin,
									'tel_agent' => NULL,
                                    'montant_brut_analyse_radio' => $montant_total,
                                    'part_sogemad_analyse_radio' => $part_assurance,
                                    'montant_psang_souscrit' => $montantPsangSouscrit,
                                    'montant_psang_applique' => $montantPsangApplique
									);

					$query_1 = $all_model->add_ligne_with_return_id($table_1, $data_1);


				    foreach($numExamen as $value){
                        $infosTableau = explode("|", $value);

                        $numeroExamen = $infosTableau[0] ;
                        $montantApplique = $infosTableau[1] ;
                        $montantSouscrit = $infosTableau[2] ;

                        $resultat = $all_model->get_fullrow($table_3, $id_name_3, $numeroExamen);

                        $data_2 = array('numdemande' => $numero,
                                        'numexam' => $numeroExamen,
                                        'denomination' => $resultat->denomination,
                                        'cot' => $resultat->cot,
                                        'valeur_b_z_montant_souscrit' => $montantSouscrit,
                                        'valeur_b_z_montant_applique' => $montantApplique
                                        );

                        $query_2 = $all_model->add_ligne_with_return_id($table_2, $data_2);
                    }



				if($query_1 == 0){
                    $status = 'success';
					$message = 'La demande a été envoyée avec succès à PRINC\'EVAN sous le numréro '.$numero.'. Elle sera traitée dans les meilleurs délais. Veuillez bien noter le numéro pour le suivi de la demande.';
					# MESSAGE ENVOYE A L ASSURE QUAND LA DEMANDE EST ENVOYEE #
					$tel = "+225".$contact_patient;
					$sms = "Le no (".$numero.") est transmis. Après 15mn sans suite (les jours ouvrables de 7h45 à 17h, Samedi jusqu'à 14h), contactez le no 0152108112.";
					// envoyer_sms_indice($contact_patient, $sms, 2); // Envoi SMS temporairement désactivé.
					# FIN MESSAGE ENVOYE A L ASSURE QUAND LA DEMANDE EST ENVOYEE #

					if(!empty($contact_agent)){
						$tel_agent = "+225".$contact_agent;
						$sms = "Le no (".$numero.") est transmis. Après 15mn sans suite (les jours ouvrables de 7h45 à 17h, Samedi jusqu'à 14h), contactez le no 0152108112.";
						// envoyer_sms_indice($contact_patient, $sms, 2); // Envoi SMS temporairement désactivé.
					}

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                    exit();

				}else{
                    $status = 'erreur';
                    $message = "cet enrégistrement existe déjà dans la base de données.";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                    exit();
				}
			}
		/*}*/
    }

    public function recherche_reference_biologie(Request $request)
	{
        $all_model = new All_model();

        $codePrestataire = $request->input('codprestataire');
        $type_tarif = $request->input('typeTarifAssure');
        $codeProduit = $request->input('codeProduit');
        $table = 'presta';
        $id_name = 'codpresta';
        $id = $codePrestataire;

        $infos_presta = $all_model->get_table_where($table,$id_name, $id) ;
        $codePrestaResponse = !empty($infos_presta[0]) ? $infos_presta[0]->codpresta : null;

        $valeur_b = 0 ;
        $valeur_z = 0 ;
        $valeur_psang = 0 ;
        $differencePrelevement = 0;
        $message = '';
        $status = 'erreur';

        if((!empty($infos_presta[0])) && ($infos_presta[0]->actif == 1)){
            $status = 'success';
            $tarif_AP = $infos_presta[0]->tarif_AP;
            $tarif_AM = $infos_presta[0]->tarif_AM;

            # Tarifs pratiqués (Prestataire)
            $infos_tarification = type_tarification($tarif_AP, $tarif_AM, $type_tarif) ;

            $tableTarifPresta = $infos_tarification['table_de_tarification'];
            $tableTarifAssure = $infos_tarification['table_assure'];

            # LA VALEUR DU "PSANG" POUR LE PRELEVEMENT VENANT DE LA TABLE DU CENTRE CONNECTE
            $codeGarantie = 'PSANG' ;

            $niveauProduit = 1 ;
            $infosNiveauProduit = $all_model->get_niveau_infos($codeProduit);

            if(!empty($infosNiveauProduit)){
                $niveauProduit = $infosNiveauProduit[0]->numniv ;
            }

            switch ($infos_presta[0]->tarifdouble) {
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

            if(empty(($infosTarifsPresta))){
                $infosTarifsPresta = $all_model->getTarifsDeMemeNiveau($tableTarifPresta, $codePrestataire, $codeGarantie,$niveauProduit) ;
            }

            if(empty(($infosTarifsAssure))){
                $infosTarifsAssure = $all_model->getTarifsDeMemeNiveau($tableTarifAssure, $codePrestataire, $codeGarantie,$niveauProduit) ;
            }

            if(!empty(($infosTarifsPresta) && ($infosTarifsAssure))){
                $valeur_psang = $infosTarifsPresta[0]->mtjour;
                $differencePrelevement = ($infosTarifsPresta[0]->mtjour) - ($infosTarifsAssure[0]->mtjour);
                if($differencePrelevement >= 0){
                    $differencePrelevement = $differencePrelevement;
                }else{
                    $differencePrelevement = 0;
                }
            }else{

                if(!empty(($infosTarifsPresta))){
                    $valeur_psang_presta = $infosTarifsPresta[0]->mtjour;
                }else{
                    $valeur_psang_presta = 0;
                }

                if(!empty(($infosTarifsAssure))){
                    $valeur_psang_assure = $infosTarifsAssure[0]->mtjour;
                }else{
                    $valeur_psang_assure = 0;
                }

                $differencePrelevement = $valeur_psang_presta - $valeur_psang_assure ;

                $valeur_psang = $valeur_psang_presta ;
            }
        }else{
            $message = 'Le prestataire que vous avez choisi est inactif, impossible de faire une prise en charge.';
            $status = 'erreur';
        }

        $data = ["status" => $status,"message" => $message,"valeur_b" => $valeur_b,"valeur_z" => $valeur_z,"valeur_psang" => $valeur_psang,"differencePrelevement" => $differencePrelevement,"codePresta" => $codePrestaResponse] ;

		echo json_encode($data);
        exit();
	}

    public function save_demande_biologie_imagerie_bureau_direct(Request $req)
    {
        $all_model = new All_model();

        $renseignement_clinique = $req->input('renseignement_clinique') ?? "";
        $medecin = $req->input('medecin') ?? "";
        $specialite_medecin = $req->input('specialite_medecin') ?? "";
        $matricule = strtoupper($req->input('matricule')) ?? "";
        $choix = $req->input('choix') ?? "";
        $montant_total = $req->input('montant_total') ?? "";
        $part_assurance = $req->input('part_assurance') ?? "";
        $ticket_moderateur = $req->input('ticket_moderateur') ?? "";
        $montant_prelevement = $req->input('montant_prelevement') ?? "";
        $valeur_b = $req->input('valeur_b') ?? "";
        $valeur_z = $req->input('valeur_z') ?? "";
        $valeur_psang = $req->input('valeur_psang') ?? "";
        $numExamen = $req->input('numExamen') ?? "";
        $codePresta = $req->input('codePresta') ?? "";
        $typeExamen = $req->input('typeExamen') ?? "";
        $montantPsangSouscrit = $req->input('montantPsangSouscrit') ?? "";
        $montantPsangApplique = $req->input('montantPsangApplique') ?? "";
        $prestataire_accueil = $req->input('codePresta') ?? "";
        $compagnie = $req->input('compagnie') ?? "";

        $adherent_array = $all_model->get_table_where('adherent','matricule',$matricule);

        if(empty($adherent_array[0])){
            $equival_array = $all_model->get_table_where('equival', 'ancmatricule', $matricule);

            if(!empty($equival_array[0])){
                $matricule = $equival_array[0]->matricule ;
            }
        }

        $dateDuJour = dateheure(3);

        $heurDuJour = dateheure(5);

        $userdata = session()->get('userdata');
        $login = $userdata['user_name'] ?? null;

        $typedemande = $typeExamen ;

        $periode = 'mois';

        /**CONTROLE DES DEMANDES DE BIOLOGIE SOUMISES A ENTENTE PREALABLE **/

        	$resultBonFacture = $all_model->getNbreDeBonValide($matricule,$typedemande,$periode);

			$nbreDeBon = $resultBonFacture[0]->nbreDeBon;

			$dateMax = $resultBonFacture[0]->dateMax;

		/**SI LE NOMBRE DE BONS DE BIOLOGIE ACCORDES A DEJE ATTEINT 3 POUR LE MOIS EN COURS **/

        /*if($nbreDeBon > 3){
			$date_autorisation = dateheure(3);

			if($typedemande == 'biologie'){
				$type_bon = 'ANA' ;
				$codgaran = 'ANA' ;
			}

			if($typedemande == 'imagerie'){
				$type_bon = 'RAD' ;
				$codgaran = 'RAD' ;
			}

			$infos_autorisation  = $all_model->get_autorisations_diverses($type_bon, $matricule, $codePresta, $codgaran, $date_autorisation) ;

			if(empty($infos_autorisation[0])){

                $status = 'erreur';
                $message = "<center>
                                <font color='#FF0000' style='font-size:24px'> ATTENTION VEUILLEZ INFORMER L'ASSURE ! ! ! </font><br><br>
                                <font color='#FF0000' style='font-size:20px'>
                                    <p>
                                        Vous avez épuisé votre stock de bons en ".$typedemande." pour ce mois.<br>
                                        Veuillez contacter l'assurance SOGEMAD aux numéros suivants : <br>
                                        20 22 09 71 / 53 43 44 45 / 52 10 81012 / 57 35 95 19. <br>
                                        Sinon, aucune demande de prise en charge en biologie ne sera possible.<br><br>
                                    </p>
                                </font><br>
                            </center>";

                echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                      <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                exit();
			}else{
				$nbre_bon_autorise = $infos_autorisation[0]->nbre_bon_autorise;
				$nbre_bon_imprime = $infos_autorisation[0]->nbre_bon_imprime;

				if($nbre_bon_imprime == $nbre_bon_autorise){

                    $status = 'erreur';
                    $message = "<center>
                                    <font color='#FF0000' style='font-size:24px'> ATTENTION VEUILLEZ INFORMER L'ASSURE ! ! ! </font><br><br>
                                    <font color='#FF0000' style='font-size:20px'>
                                        <p>
                                            Le nombre de bon en ".$typedemande." autorisé aujourd'hui pour cet assuré a été atteint.
                                            Vous n'êtes donc pas autorisé à enregistrer celui-ci.
                                            Pour plus d'informations, veuillez contacter SOGEMAD aux numéros suivants :
                                            27 20 22 09 71 / 01 53 43 44 45 / 01 52 10 81012 / 07 57 35 95 19.
                                        </p>
                                    </font><br>
                                </center>";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                    exit();

				}else{
					$nbre_bon_imprime = $nbre_bon_imprime + 1 ;
					$data = array('nbre_bon_imprime' => $nbre_bon_imprime);
					$all_model->update_ligne('autorisations_diverses', $data, 'id', $infos_autorisation['id']);
				}
			}
		}else{*/

			if(empty($numExamen)){
                $status = 'erreur';
                $message = "Aucun examen n'a été sélectioné pour cette demande. Veuillez donc sélectionner les examens demandés par le médecin au niveau de la zone prévue à cet effet.";

                echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                      <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                exit();
			}else{
				$table_1 = 'bondanalyse';
				$table_2 = 'detailanal';
				$table_3 = 'examen';
				$id_name_3 = 'numexam';
				$table_demande_attente = 'demandeprischar';
				$id_name = $champ_demande_attente = 'numdemande';
                $table_demande_accordee = 'bondanalyse';
                $champ_demande_accordee = 'numbonanal' ;

				if($typedemande == 'biologie'){
					$radical = 'ANA';
				}elseif($typedemande == 'imagerie'){
					$radical = 'RAD' ;
				}

                $numero = genere_numero_prise_en_charge($table_demande_attente, $champ_demande_attente, $table_demande_accordee, $champ_demande_accordee, $radical) ;

                # VERIFIER SI LE NUMERO N'EXISTE PAS
                $donnees_verif = $all_model->get_table_where($table_demande_attente, $champ_demande_attente, $numero);
                if(count($donnees_verif) != 0)
                {
                    $numero = genere_numero_prise_en_charge($table_demande_attente, $champ_demande_attente, $table_demande_accordee, $champ_demande_accordee, $radical) ;
                }

                    $type_exam = 'analyse';

					$data_1 = array('numbonanal' => $numero,
                                    'matricule' => $matricule,
                                    'datebon' => $dateDuJour,
                                    'libaffection' => $renseignement_clinique,
                                    'medtraitrant' => $medecin,
                                    'datetraite' => $dateDuJour,
                                    'heuretraite' => $heurDuJour,
                                    'codpresta' => $prestataire_accueil,
                                    'codcomp' => $compagnie,
                                    'login' => $login,
                                    'specialitemed' => $specialite_medecin,
                                    'montant_brut' => $montant_total,
                                    'part_sogemad' => $part_assurance,
                                    'ticket_moderateur' => $ticket_moderateur,
                                    'montant_psang_souscrit' => $montantPsangSouscrit,
                                    'montant_psang_applique' => $montantPsangApplique
									);

					$query_1 = $all_model->add_ligne_with_return_id($table_1, $data_1);


				    foreach($numExamen as $value){
                        $infosTableau = explode("|", $value);

                        $numeroExamen = $infosTableau[0] ;
                        $montantApplique = $infosTableau[1] ;
                        $montantSouscrit = $infosTableau[2] ;

                        $resultat = $all_model->get_table_where($table_3, $id_name_3, $numeroExamen);

                        $data_2 = array('denomination' => $resultat[0]->denomination,
										'cot' => $resultat[0]->cot,
										'numbonanal' => $numero,
										'numexam' => $numeroExamen,
                                        'valeur_b_z_montant_souscrit'=> $montantSouscrit,
                                        'valeur_b_z_montant_applique'=> $montantApplique,
                                        );

                        $query_2 = $all_model->add_ligne_with_return_id($table_2, $data_2);
                    }

				if($query_1 == 0){
                    $status = 'success';
					$message = 'La prise en charge a été enrégistrée avec succès. Veuillez trouver la prise en charge dans l\'onglet suivant.';

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                        <input class="form-control" type="hidden" value="'.$numero.'" id="numbonanal" >';
                    exit();

				}else{
                    $status = 'erreur';
                    $message = "cet enrégistrement existe déjà dans la base de données.";

                    echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                        <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
                    exit();
				}
			}
		/*}*/
    }

    public function impression_bon_biologie_imagerie($radical, $numero = null)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $numbon = \App\Support\RequestNumber::fromRouteParts($radical, $numero);

        $infos_bondanalyse = $all_model->get_table_where('bondanalyse', 'numbonanal', $numbon);
        $infos_bon = [];

        if(!empty($infos_bondanalyse[0])){

            if($infos_bondanalyse[0]->datebon < '2024-03-21'){

                $infosAdherent = $all_model->get_fullrow('adherent', 'matricule', $infos_bondanalyse[0]->matricule);

                $codePresta = $infos_bondanalyse[0]->codpresta;
                $typeTarifAssure = $infosAdherent->type_tarif;
                $codeProduit = $infosAdherent->codprod;

                $infosPresta = $all_model->get_fullrow('presta', 'codpresta', $codePresta);

                $tarifDouble = $infosPresta->tarifdouble ;
                $tarif_AM = $infosPresta->tarif_AM;
                $tarif_AP = $infosPresta->tarif_AP;
                $tarif_PB = 1 ;

                $infos_tarification = type_tarification($tarif_AP, $tarif_AM,$typeTarifAssure);

                $tabletarif_assure = $infos_tarification['table_assure'] ;
                $niveau_assure = $infos_tarification['niveau_assure'] ;
                $niveau_presta = $infos_tarification['niveau_presta'] ;
                $tabletarif_prestataire = $infos_tarification['table_de_tarification'] ;

                if($niveau_presta > $niveau_assure){
                    $payerDifference = 'oui';
                }else{
                    $payerDifference = 'non';
                }

                $niveauProduit = 1 ;
                $infosNiveauProduit = $all_model->get_niveau_infos($codeProduit);

                if(!empty($infosNiveauProduit)){
                    $niveauProduit = $infosNiveauProduit[0]->numniv ;
                }

                switch ($radical) {
                    case 'ANA':

                            switch ($tarifDouble) {
                                case '0':
                                    # LA VALEUR DU "B" POUR LA BIOLOGIE
                                    $codeGarantie = 'B' ;
                                    $b_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie) ;
                                    $b_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie) ;

                                    # LA VALEUR DU "PSANG" POUR LA BIOLOGIE
                                    $codeGarantie = 'PSANG' ;
                                    $psang_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie) ;
                                    $psang_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie) ;
                                    break;
                                case '1':
                                    # LA VALEUR DU "B" POUR LA BIOLOGIE
                                    $codeGarantie = 'B' ;
                                    $b_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie, ['codeProduit' => $codeProduit]) ;
                                    $b_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie, ['codeProduit' => $codeProduit]) ;

                                    # LA VALEUR DU "PSANG" POUR LA BIOLOGIE
                                    $codeGarantie = 'PSANG' ;
                                    $psang_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie, ['codeProduit' => $codeProduit]) ;
                                    $psang_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie, ['codeProduit' => $codeProduit]) ;
                                    break;

                                default:
                                    # LA VALEUR DU "B" POUR LA BIOLOGIE
                                    $codeGarantie = 'B' ;
                                    $b_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie) ;
                                    $b_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie) ;

                                    # LA VALEUR DU "PSANG" POUR LA BIOLOGIE
                                    $codeGarantie = 'PSANG' ;
                                    $psang_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie) ;
                                    $psang_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie) ;
                                break;
                            }

                            if(empty(($b_presta))){
                                $codeGarantie = 'B' ;
                                $b_presta = $all_model->getTarifsDeMemeNiveau($tabletarif_prestataire, $codePresta, $codeGarantie,$niveauProduit) ;
                            }

                            if(empty(($b_assure))){
                                $codeGarantie = 'B' ;
                                $b_assure = $all_model->getTarifsDeMemeNiveau($tabletarif_assure, $codePresta, $codeGarantie,$niveauProduit) ;
                            }

                            if(empty(($psang_presta))){
                                $codeGarantie = 'PSANG' ;
                                $psang_presta = $all_model->getTarifsDeMemeNiveau($tabletarif_prestataire, $codePresta, $codeGarantie,$niveauProduit) ;
                            }

                            if(empty(($psang_assure))){
                                $codeGarantie = 'PSANG' ;
                                $psang_assure = $all_model->getTarifsDeMemeNiveau($tabletarif_assure, $codePresta, $codeGarantie,$niveauProduit) ;
                            }

                            if(!empty(($b_assure) && ($b_presta))){
                                $montantBAssure = $b_assure[0]->mtjour;
                                $montantBPresta = $b_presta[0]->mtjour;
                                $differenceMontantB = $montantBPresta - $montantBAssure ;

                                if($differenceMontantB < 0){
                                    $differenceMontantB = 0 ;
                                }

                                $data = ["differenceMontantB" => $differenceMontantB,"valeurB" => $montantBPresta,"montantBAssure" => $montantBAssure,"payerDifference" => $payerDifference] ;
                                //echo json_encode($data);
                                //exit();
                            }else{
                                if(!empty(($b_presta))){
                                    $montantBPresta = $b_presta[0]->mtjour;
                                }else{
                                    $montantBPresta = 0;
                                }

                                if(!empty(($b_assure))){
                                    $montantBAssure = $b_assure[0]->mtjour;
                                }else{
                                    $montantBAssure = 0;
                                }

                                $differenceMontantB = $montantBPresta - $montantBAssure ;

                                $data = ["differenceMontantB" => $differenceMontantB,"valeurB" => $montantBPresta,"montantBAssure" => $montantBAssure,"payerDifference" => $payerDifference] ;
                               // echo json_encode($data);
                                //exit();
                            }

                            if(!empty(($psang_assure) && ($psang_presta))){
                                $montantPsangAssure = $psang_assure[0]->mtjour;
                                $montantPsangPresta = $psang_presta[0]->mtjour;
                                $differenceMontantPsang = $montantPsangPresta - $montantPsangAssure ;

                                if($differenceMontantPsang < 0){
                                    $differenceMontantPsang = 0 ;
                                }

                                $data = ["differenceMontantPsang" => $differenceMontantPsang,"valeurPsangPresta" => $montantPsangPresta,"montantPsangAssure" => $montantPsangAssure,"payerDifference" => $payerDifference] ;
                                //echo json_encode($data);
                                //exit();
                            }else{
                                if(!empty(($psang_presta))){
                                    $montantPsangPresta = $psang_presta[0]->mtjour;
                                }else{
                                    $montantPsangPresta = 0;
                                }

                                if(!empty(($psang_assure))){
                                    $montantPsangAssure = $psang_assure[0]->mtjour;
                                }else{
                                    $montantPsangAssure = 0;
                                }

                                $differenceMontantPsang = $montantPsangPresta - $montantPsangAssure ;

                                $data = ["differenceMontantPsang" => $differenceMontantPsang,"valeurPsangPresta" => $montantPsangPresta,"montantPsangAssure" => $montantPsangAssure,"payerDifference" => $payerDifference] ;
                                //echo json_encode($data);
                                //exit();
                            }



                            $infos_detailanalyse = $all_model->get_table_where('detailanal', 'numbonanal', $numbon);

                            $montant_brut = 0 ;

                            foreach ($infos_detailanalyse as $detailanalyse) {
                                $examen_id = $detailanalyse->numexam ;
                                $examen_data = $all_model->get_table_where('examen', 'numexam', $examen_id)[0];
                                $cotation = $examen_data->cot ;
                                $familleExamen = $examen_data->codfamexam ;

                                $data_maj = array('valeur_b_z_montant_souscrit'=> $montantBAssure,
                                                'valeur_b_z_montant_applique'=> $montantBPresta);

                                $all_model->update_ligne('examendemande', $data_maj, 'numdemande', $numbon);

                                $all_model->update_ligne('detailanal', $data_maj, 'numbonanal', $numbon);

                                $montant_brut = $montant_brut + ($cotation * $montantBPresta) ;

                            }

                            $data_maj_bondanalyse = array('montant_brut'=> $montant_brut,
                                                          'montant_psang_souscrit'=> $montantPsangAssure,
                                                          'montant_psang_applique'=> $montantPsangPresta );

                            $data_maj_demandeprischar = array('montant_brut_analyse_radio'=> $montant_brut,
                                                              'montant_psang_souscrit'=> $montantPsangAssure,
                                                              'montant_psang_applique'=> $montantPsangPresta);

                            $all_model->update_ligne('demandeprischar', $data_maj_demandeprischar, 'numdemande', $numbon);

                            $all_model->update_ligne('bondanalyse', $data_maj_bondanalyse, 'numbonanal', $numbon);

                    break;
                    case 'RAD':

                        $infos_detailanalyse = $all_model->get_table_where('detailanal', 'numbonanal', $numbon);

                        $montant_brut = 0 ;

                        foreach ($infos_detailanalyse as $detailanalyse){

                            $examen_id = $detailanalyse->numexam ;
                            $examen_data = $all_model->get_table_where('examen', 'numexam', $examen_id)[0];
                            $familleExamen = $examen_data->codfamexam ;
                            $cotation = $examen_data->cot ;

                            if(strtoupper($familleExamen) == 'Z'){
                                $codeGarantie = 'Z' ;
                            }else{
                                $codeGarantie = $examen_data->codgaran ;
                            }

                            switch ($tarifDouble) {
                                case '0':
                                    $tarif_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie) ;
                                    $tarif_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie) ;
                                    break;
                                case '1':
                                    $tarif_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie, ['codeProduit' => $codeProduit]) ;
                                    $tarif_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie, ['codeProduit' => $codeProduit]) ;
                                    break;

                                default:
                                    $tarif_assure = $all_model->getTarifs($tabletarif_assure, $codePresta, $codeGarantie) ;
                                    $tarif_presta = $all_model->getTarifs($tabletarif_prestataire, $codePresta, $codeGarantie) ;
                                    break;
                            }

                            if(empty(($tarif_presta))){
                                $tarif_presta = $all_model->getTarifsDeMemeNiveau($tabletarif_prestataire, $codePresta, $codeGarantie,$niveauProduit) ;
                            }

                            if(empty(($tarif_assure))){
                                $tarif_assure = $all_model->getTarifsDeMemeNiveau($tabletarif_assure, $codePresta, $codeGarantie,$niveauProduit) ;
                            }

                            if(!empty(($tarif_presta) && ($tarif_assure))){
                                $montantAssure = $tarif_assure[0]->mtjour;
                                $montantPresta = $tarif_presta[0]->mtjour;
                                $differenceMontant = $montantPresta - $montantAssure ;

                                if($differenceMontant < 0){
                                    $differenceMontant = 0 ;
                                }

                                $data = ["cotation" => $cotation,"differenceMontant" => $differenceMontant,"montantPresta" => $montantPresta,"montantAssure" => $montantAssure,"payerDifference" => $payerDifference, "familleExamen" => strtoupper($familleExamen)] ;
                                //echo json_encode($data);
                                //exit();
                            }else{
                                if(!empty(($tarif_presta))){
                                    $montantPresta = $tarif_presta[0]->mtjour;
                                }else{
                                    $montantPresta = 0;
                                }

                                if(!empty(($tarif_assure))){
                                    $montantAssure = $tarif_assure[0]->mtjour;
                                }else{
                                    $montantAssure = 0;
                                }

                                $differenceMontant = $montantPresta - $montantAssure ;
                                $data = ["cotation" => $cotation,"differenceMontant" => $differenceMontant,"montantPresta" => $montantPresta,"montantAssure" => $montantAssure,"payerDifference" => $payerDifference, "familleExamen" => strtoupper($familleExamen)] ;
                                //echo json_encode($data);
                                //exit();
                            }

                            $data_maj = array('valeur_b_z_montant_souscrit'=> $montantAssure,
                                                'valeur_b_z_montant_applique'=> $montantPresta);

                            $all_model->update_ligne('examendemande', $data_maj, 'numdemande', $numbon);

                            $all_model->update_ligne('detailanal', $data_maj, 'numbonanal', $numbon);

                            if(strtoupper($familleExamen) == 'Z'){
                                $montant_brut = $montant_brut + ($cotation * $montantPresta) ;
                            }else{
                                $montant_brut = $montant_brut + $montantPresta ;
                            }

                        }

                        $data_maj_bondanalyse = array('montant_brut'=> $montant_brut);

                        $data_maj_demandeprischar = array('montant_brut_analyse_radio'=> $montant_brut);

                        $all_model->update_ligne('demandeprischar', $data_maj_demandeprischar, 'numdemande', $numbon);

                        $all_model->update_ligne('bondanalyse', $data_maj_bondanalyse, 'numbonanal', $numbon);

                    break;

                    default:
                        # code...
                    break;


                    }

            }// Fin du code de prise en compte des montants des Prises en charge effectuées avant le 21/03/2024

            if($radical == 'ANA'){
                $infos_demande = $all_model->get_table_where('demandeprischar', 'numdemande', $numbon);

                if(!empty($infos_demande[0])){
                    $donnees_maj = array('montant_psang_souscrit' => $infos_demande[0]->montant_psang_souscrit,
                                     'montant_psang_applique' => $infos_demande[0]->montant_psang_applique,
                                     'montant_brut' => $infos_demande[0]->montant_brut_analyse_radio,
                                     'part_sogemad' => $infos_demande[0]->part_sogemad_analyse_radio,
                                     'ticket_moderateur' => ($infos_demande[0]->montant_brut_analyse_radio - $infos_demande[0]->part_sogemad_analyse_radio));
                $all_model->update_ligne('bondanalyse', $donnees_maj, 'numbonanal', $numbon);
                }

            }

            $userdata = session()->get('userdata');
            $login = $userdata['user_name'] ?? null;

            $infos_user = $login ? $all_model->get_table_where('user','user_username',$login) : [] ;

            if(!empty($infos_user[0])){
                $page_data['user_connecte'] = ucwords($infos_user[0]->user_first_name).' '.ucwords($infos_user[0]->user_last_name) ;
            }

            $infos_bon = $all_model->get_infos_bondanalyse($numbon);

            $page_data['infos_bon'] = null;

            $page_data['radical'] = $radical ;

            $page_data['imprime'] = 1 ;

            $page_data['assuPrincipal'] = '';

            $page_data['examensValides'] = [];

            $page_data['libelle2'] = '';

            $page_data['libelle3'] = '';

            $page_data['libelleNb'] = '';

            $page_data['afficheMontantPrelevement'] = 'non';

            $page_data['afficherNb'] = 'non';

            $page_data['taupolrecup'] = 0;

            $page_data['taupubrecup'] = 0;

            $page_data['tarificationA'] = '';

            $page_data['tarificationP'] = '';

            $page_data['tarificationC'] = '';

            $page_data['signature'] = '';

            $page_data['image_link'] = '';

            if(!empty($infos_bon)){
                $assure_principal = $admin_model->get_assure_principal($infos_bon[0]->numfam,$infos_bon[0]->codprod);
                # NOM ET PRENOMS DE L'ASSURE PRINCIPAL
                if(!empty($assure_principal[0])){
                    $page_data['assuPrincipal'] = $assure_principal[0]->nomassure;
                }

                $page_data['infos_bon'] = $infos_bon[0] ;

                $page_data['afficheMontantPrelevement'] = 'oui';
                $page_data['afficherNb'] = 'non' ;

                $tarif_AP = $infos_bon[0]->tarif_AP ;
                $tarif_AM = $infos_bon[0]->tarif_AM ;
                $type_tarif = $infos_bon[0]->type_tarif ;

                # Tarifs pratiqués (Prestataire)
                $infos_tarification = type_tarification($tarif_AP, $tarif_AM, $type_tarif) ;

                # Tarif appliqué à l'assuré
                $page_data['tarificationA'] = $infos_tarification['tarificationA'];
                # Tarif pratiqué (prestataire)
                $page_data['tarificationP'] = $infos_tarification['tarificationP'];
                $page_data['tarificationC'] = '';

                $signature = $infos_bon[0]->login ;
                $page_data['signature'] = config('app.url').'public/uploads/signature/'.$signature.'.jpg';

                $matricule = strtoupper($infos_bon[0]->matricule) ;
                # PHOTO DE L'ASSURE
                $type = 'imagesogemad';
                $id = ucwords($matricule);
                # $page_data['image_link'] = $admin_model->get_image_url($type, $id);
                $page_data['image_link'] = photo_assure($matricule);

                $page_data['examensValides'] = $rechrad = $admin_model->get_detailanal($numbon);

                if($radical == 'RAD'){
                    $page_data['afficheMontantPrelevement'] = 'non';
    				$a='';
    				$b='';
                    $montantSouscritY = 0;
                    $montantAppliqueY = 0;
                    $montantSouscritZ = 0;
                    $montantAppliqueZ = 0;
    				foreach($rechrad as $value)
    				{
    					$debExam = substr($value->numexam,0,1) ;
    					if($debExam=='Y'){
    						$page_data['a'] = $a ='Y';
                            $montantSouscritY = $montantSouscritY + $value->valeur_b_z_montant_souscrit;
                            $montantAppliqueY = $montantAppliqueY + $value->valeur_b_z_montant_applique;
    					}elseif($debExam=='Z'){
    						$page_data['b'] = $b ='Z';
                            $montantSouscritZ = $value->valeur_b_z_montant_souscrit;
                            $montantAppliqueZ = $value->valeur_b_z_montant_applique;
    					}
    				}

                    $page_data['montantSouscritY'] = $montantSouscritY ;
                    $page_data['montantSouscritZ'] = $montantSouscritZ ;

                    if(($montantAppliqueY > $montantSouscritY) || ($montantAppliqueZ > $montantSouscritZ)){
                        $page_data['afficherNb'] = 'oui' ;
                    }

    				if(($a != '')&&($b == '')){
    					$page_data['affichRad'] = $affichRad = 'OK' ;
    					$page_data['libelle2'] = $libelle2 = 'Montant Forfait';
    					$page_data['libelle3'] = $libelle3 = 'Valeur du Z';
                        $page_data['libelleNb'] = 'Forfait';
    				}

    				if(($b != '')&&($a == '')){
    					$page_data['affichRad'] = $affichRad = 'KO' ;
    					$page_data['libelle2'] = $libelle2 = 'Cotation du Z';
    					$page_data['libelle3'] =$page_data['libelle3'] = $libelle3 = 'Valeur du Z';
                        $page_data['libelleNb'] = 'Z';
    				}

    				if(($b != '')&&($a != '')){
    					$page_data['affichRad'] = $affichRad = 'OKO' ;
    					$page_data['libelle2'] = $libelle2 = 'Cotation du Z / Forfait';
    					$page_data['libelle3'] = $libelle3 = 'Valeur du Z';
                        $page_data['libelleNb'] = 'Z / Forfait';
    				}
    			}elseif($radical == 'ANA'){
    				$page_data['libelle2'] = $libelle2 = 'Cotation du B';
    				$page_data['libelle3'] = $libelle3 = 'Valeur du B';
                    $page_data['afficheMontantPrelevement'] = 'oui';
                    $page_data['libelleNb'] = 'B / Prélèvement';

                    $montantSouscritB = 0;
                    $montantAppliqueB = 0;
    				foreach($rechrad as $value)
    				{
    					$debExam = substr($value->numexam,0,1) ;
    					if($debExam=='B'){
                            $montantSouscritB = $value->valeur_b_z_montant_souscrit;
                            $montantAppliqueB = $value->valeur_b_z_montant_applique;
    					}
    				}

                    $page_data['montantSouscritB'] = $montantSouscritB ;
                    $page_data['montantAppliqueB'] = $montantAppliqueB ;

                    if($montantAppliqueB > $montantSouscritB){
                        $page_data['afficherNb'] = 'oui' ;
                    }
    			}

                if($infos_bon[0]->codtypets == 2){
    				$page_data['taupolrecup'] = $taupolrecup = 100-$infos_bon[0]->tauxpub;
    				$page_data['taupubrecup'] = $taupubrecup = $infos_bon[0]->tauxpub;
    			}else{
    				if($infos_bon[0]->tauxpol==0){
    					$page_data['taupolrecup'] = $taupolrecup = 100-$infos_bon[0]->tauxpub;
                        $page_data['taupubrecup'] = $taupubrecup = $infos_bon[0]->tauxpub;
    				}else{
    					$page_data['taupolrecup'] = $taupolrecup = 100-$infos_bon[0]->tauxpol;
                        $page_data['taupubrecup'] = $taupubrecup = $infos_bon[0]->tauxpol;
    			    }
    			}

                $page_data['partPsangAssurance'] = 0;
                $page_data['partPsangAssure'] = 0;


                if((($infos_bon[0]->prelevement == 1) && ($radical == 'ANA'))){

                    if($infos_bon[0]->montant_psang_applique > $infos_bon[0]->montant_psang_souscrit){
                        # Différence entre le montant de prélèvement pratiqué par le centre et le montant auquel l'assuré a souscrit.
                        $differencePsang = $infos_bon[0]->montant_psang_applique - $infos_bon[0]->montant_psang_souscrit ;
                        # Part supportée par l'assurance sur le montant du prélèvement
                        $partPsangAssurance = ($taupubrecup * $infos_bon[0]->montant_psang_souscrit) / 100 ;
                        # Part supportée par l'assuré sur le montant du prélèvement
                        $partPsangAssure = ($infos_bon[0]->montant_psang_souscrit - $partPsangAssurance) + $differencePsang ;
                    }else{
                        $partPsangAssurance = 0 ;
                        $partPsangAssure = 0 ;
                    }

                    $page_data['partPsangAssurance'] = $partPsangAssurance;
                    $page_data['partPsangAssure'] = $partPsangAssure;
                    $page_data['afficheMontantPrelevement'] = 'non';
                }

                $last_hospit = $all_model->get_last_hospit($matricule,$infos_bon[0]->codpresta);

    			if(!empty($last_hospit[0]) && $last_hospit[0]->date != NULL){
    				$date_analyse = $infos_bon[0]->datetraite ;
    				$date_debut = $last_hospit[0]->date ;
    				$ts = strtotime($date_debut);
                    $unJour = 3600 * 24; // nombre de secondes dans une journée
                    $ts += $last_hospit[0]->nbrejours*$unJour;
                    $date_fin = date('Y-m-d', $ts); // remise au format

    				if(($date_analyse >= $date_debut) && ($date_fin >= $date_analyse)){
    					$page_data['montantprelev'] = 0;
                        $page_data['afficheMontantPrelevement'] = 'non';
    				}
    			}else{
    				$date_fin = date('Y-m-d');
    			}


                switch ($infos_bon[0]->type_tarif) {
                    case 'N':
                        $page_data['tarificationC'] = 'TARIFICATION NORMALE';
                        break;
                    case 'AM':
                        $page_data['tarificationC'] = 'TARIFICATION ACPCI MUTUELLE';
                        break;
                    case 'AP':
                        $page_data['tarificationC'] = 'TARIFICATION ASSURANCE';
                        break;
                    default:
                        $page_data['tarificationC'] = 'TARIFICATION PRIME BASSE';
                    break;
                }
            }

            $page_data['donnees_code'] = $all_model->get_table_where('codevaldemande', 'numdemande', $numbon);
        }

        # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/clinique/impressions/etat_prise_charge_biologie_imagerie', $page_data);
        return $pdf->stream('Attestation de prise en charge.pdf');
    }

    public function impression_bon_biologie_imagerie_public($radical, $numero, $token)
    {
        $numbon = \App\Support\RequestNumber::fromRouteParts($radical, $numero);
        $expectedToken = hash_hmac('sha256', $numbon, config('app.key'));
        if (!$numbon || !hash_equals($expectedToken, $token)) {
            abort(403);
        }

        return $this->impression_bon_biologie_imagerie($radical, $numero);
    }

}
