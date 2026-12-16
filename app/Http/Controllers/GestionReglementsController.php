<?php

namespace App\Http\Controllers;

use Codedge\Fpdf\Fpdf\Fpdf;
use Illuminate\Http\Request;
use App\Models\All_model;
use App\Models\admin_model;
use PDF;

class GestionReglementsController extends Controller
{
    public function recherche_factures(Request $req)
    {
        $all_model = new All_model();
        $codpresta = $req->input('prestataire') ?? "";
        $compagnie = $req->input('compagnie') ?? "";
        $mois = $req->input('mois') ?? "";
        $annee = $req->input('annee') ?? "";

        $page_data['nompresta'] = $all_model->get_field_by_id('presta','nompresta', 'codpresta',$codpresta);

		if(!empty($mois) && !empty($annee)){
			$periode = $annee.'-'.$mois ;
		}else{
			$periode = '' ;
		}

        $page_data['banques'] = $all_model->get_table('banque') ;
        $page_data['mandataires'] = $all_model->get_mandate($codpresta);

		$page_data['results'] = $all_model->factures_non_regler_bis($codpresta,$periode,$compagnie);

		if($page_data['results']){

			$page_data['infopresta'] = $all_model->get_table_where('presta', 'codpresta', $codpresta);

            # CHARGEMENT DE LA VUE
            return view('ajax/_siege/gestion_des_cheques/resultat_recherche_factures', $page_data);

		}else{
            echo '<input type="hidden" id="status" value="erreur">
                  <input type="hidden" id="message" value="Aucune facture, concernant les critères sélectionnés, n\'est disponible pour le règlement.">
                  ';
            exit();
		}
    }

    public function recherche_detail_factures(Request $request)
	{
        $all_model = new All_model();

        $codpresta = $request->input('codpresta') ?? "";
        $periode_conso = $request->input('periode_conso') ?? "";
        $compagnie = $request->input('compagnie') ?? "";

		$page_data['results'] = $all_model->reception_facture_imprime_bis($codpresta,$periode_conso,$compagnie);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/gestion_des_cheques/resultat_recherche_detail_factures', $page_data);
	}

    public function recherche_detail_facture(Request $request)
	{
        $all_model = new All_model();

        $numregle =  $request->input('numregle') ?? "";

		$page_data['results'] = $all_model->reception_facture_imprime($numregle);

        # CHARGEMENT DE LA VUE
        return view('ajax/_siege/gestion_des_cheques/resultat_recherche_detail_factures', $page_data);
	}

    public function recherche_libelle_cheque(Request $request)
	{
        $all_model = new All_model();
        $admin_model = new admin_model();

        $codpresta = $request->input('codpresta');
		$libcheq = $all_model->get_field_by_id('presta','libelcheq', 'codpresta',$codpresta);

        $data = ["libcheq" => $libcheq];

		 echo json_encode($data);
         exit();
	}

    public function save_reglement(Request $request)
	{
        $all_model = new All_model();
        $admin_model = new admin_model();

        $codpresta = $request->input('codpresta');
        $mtcheq = $request->input('mtcheq');
        $codbanq = $request->input('codbanq');
        $cni = $request->input('cni');
        $numcheq = $request->input('numcheq');
        $choix = $request->input('choix');

		$reglement = explode(',',$choix);

		$verif_numcheq = $all_model->get_table_where('reglement','numcheq', $numcheq);

		if(!empty($verif_numcheq)){

		    if($codpresta=="SINDIV"){

				$numcheq = _generer_numcheq();
				$numencaiss = generer_code('encaissement' , 'numencais' , 'RE');

				foreach($reglement as $checkoptions){
					$check = explode("|", $checkoptions);
					$numregle = $check[0];

					$entete = $all_model->sum_info_encaiss($numregle);
					$montpaye = $entete[0]->montpaye;
					$numcli = $entete[0]->numcli;
					$nomcli = $entete[0]->nomcli;

					$data_verif = array(
									'montregle' => $montpaye,
									'datecheq' => dateheure(3),
									'numcheq' => $numcheq,
									'regler' => '1',
									'codbanq' => $codbanq,
									'cni' => $cni
								);
					$all_model->update_ligne('reglement', $data_verif, 'numregle' , $numregle);
				}

					$data = array(
						'numencais' => $numencaiss,
						'typencais' => '1',
						'libel' => 'REMBOUSEMENT INDIVIDUEL',
						'mtpreleve' => $montregle,
						'datenregistre' => dateheure(3),
						'datexe' => dateheure(3),
						'etatanul' => '0',
						'ndest' => $nomcli,
						'codoper' => '32',
						'numcli' => $numcli,
						'codbanq' => $codbanq,
						'codbranche' => '1',
						'typeprel' => '2'
					);

					$all_model->add_ligne('encaissement', $data);
			}else{
						foreach($reglement as $checkoptions)
						{
							$check = explode("|", $checkoptions);
							$numregle = $check[0];

							$entete = $all_model->sum_info_encaiss($numregle);
							$montpaye = $entete[0]->montpaye;

							$data_verif = array(
								'montregle' => $montpaye,
								'datecheq' => dateheure(3),
								'numcheq' => $numcheq,
								'regler' => '1',
								'codbanq' => $codbanq,
								'cni' => $cni
							);

							$all_model->update_ligne('reglement', $data_verif, 'numregle' , $numregle);

						}
			}

        $status = 'success';
		$message = 'Enrégistrement effectué avec succès.';
            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                  <input class="form-control" type="hidden" value="'.$status.'" id="status" >
                  <input class="form-control" type="hidden" value="'.$numcheq.'" id="numero_cheque" >';
            exit();
		}
		else{

            $status = 'erreur';
		    $message = 'Ce numéro de chèque existe déjà dans la base de données, veuillez y rajouter un surfixe pour permettre l\'enregistrement.';
            echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
                  <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
            exit();
		}
	}

    public function impression_bordereau_reglement($numcheq,$codbanq)
	{
        $all_model = new All_model();

		$infopresta = $all_model->info_presta_numcheq($numcheq,$codbanq);
		$page_data['codpresta'] = $infopresta[0]->codpresta;
		$page_data['nompresta'] = $infopresta[0]->nompresta;
		$page_data['numcheq'] = $numcheq ;
	    $page_data['bank'] = $codbanq ;

		$page_data['result'] = $all_model->affiche_bordereau_reglement($numcheq,$codbanq);

            # GENERATION DU PDF
        $pdf = PDF::loadView('ajax/_siege/impressions/etat_bordereau_reglement', $page_data)->setPaper('a4', 'landscape');
        return $pdf->stream('Etat du bordereau de reglement.pdf');
	}

    public function _generer_numcheq()
	{

		do {	$annee=date("Y");//recuperation de l'année
				$arr2 = str_split($annee, 2);
				$fin=$arr2[1];
				$random_chars="";
				$characters = array("0","1","2","3","4","5","6","7","8","9");
				$keys = array();
				while(count($keys) < 6) {
					$x = mt_rand(0, count($characters)-1);
					if(!in_array($x, $keys)) {
					   $keys[] = $x;
					}
				}
				foreach($keys as $key){
				   $random_chars .= $characters[$key];
				}
				 $numcheq = $random_chars.$fin;

		$nbr_resnumcheq = $all_model->get_table_where('reglement','numcheq', $numcheq);
		} while ($nbr_resnumcheq);
		return $numcheq;
	}

    function multiCell($w, $h, $txt, $border = 0, $align = 'J', $fill = 0, $cursorPos = 1) {
        if( $cursorPos == 0 ) {
            $y = $this->GetY();
            $x = $this->GetX() + $w;
        }

        parent::MultiCell($w, $h, $txt, $border, 'L', $fill);
        if( $cursorPos == 0 ) {
            $this->SetY($y);
            $this->SetX($x);
        }
    }

    public function impression_cheques($prestataire,$banque,$date_cheque,$montant_cheque)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $cpt = 0 ;

        if(validateDate($date_cheque, 'Y-m-d')){
            $cpt++ ;
        }else{
            $cpt-- ;
        }

        if(is_numeric($montant_cheque)){
            $cpt++ ;
        }else{
            $cpt-- ;
        }

        if(is_numeric($banque)){
            $cpt++ ;
        }else{
            $cpt-- ;
        }

        if((substr($prestataire, 0, 1) == 'S')){
            $cpt++ ;
        }else{
            $cpt-- ;
        }

        $orientation = 'L';
        $unit = 'mm';
        $dimensions = array(80, 190);
        $margin = 0 ;

        $pdf = new Fpdf($orientation,$unit,$dimensions,$margin);//on instancie un nouveau PDF

        $pdf->SetTopMargin($margin);
        $pdf->SetLeftMargin($margin);
        $pdf->SetRightMargin($margin);
        $pdf->SetAutoPageBreak(false, $margin);

        $pdf->AddPage();///ouverture de page

        if($cpt == 4){


            $lettre = strtoupper(int2str($montant_cheque,0,',', ' '));
            $date = date_fr($date_cheque);
            $abj='Abidjan';
            $diese='#';
            $lib= ' F CFA';
            $montregle = number_format($montant_cheque,0,',',' ');
            $codbank = $banque;
            $montregle = $montant_cheque;
            $codpresta = $prestataire;

            $libcourt = $all_model->get_field_by_id('banque','libcourt', 'codbanq',$banque);
            $nompresta = $all_model->get_field_by_id('presta','libelcheq', 'codpresta',$codpresta);
            /*************ECHAPPE DU CARACTERE "&" DANS LE LIBELLE DU CHEQUE**************************////
            @$decoupNompresta = explode('&amp;', $nompresta);
            if(@$decoupNompresta[1]){$nomprestat = $decoupNompresta[0].' & '.$decoupNompresta[1];}else{ $nomprestat =$nompresta;}

            //GESTION DU CARACTERE "I" TREMA PHARMACIE EL SHADAÏ
            setlocale(LC_CTYPE, 'fr_FR.UTF-8');
            $nomprestat = iconv('UTF-8', 'ISO-8859-1', $nomprestat);



            if($codbank == 20){
                // Instanciation de la classe d�riv�e
                //POLICE
                $pdf->SetFont('Arial','B',10);
                //MONTANT EN LETTRE
                $pdf->SetY(11);
                $pdf->SetX(35);
                $pdf->multiCell(110,7,$lettre.$lib,0,'L',0,0);

                /*// EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(32);
                $pdf->SetX(28);
                $pdf->Cell(0,10,$nomprestat, 0, 1, '');*/



                // EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(32);
                $pdf->SetX(28);
                $pdf->multiCell(0,4,$nomprestat,0,'L',0,0);
                //$pdf->Cell(0,10,$nomprestat, 0, 1, '');

                // EMPLACEMENT DE LA DATE
                $pdf->SetY(40);
                $pdf->SetX(105);
                $pdf->Cell(0,10,$abj, 0, 1, '');

                $pdf->SetY(40);
                $pdf->SetX(148);
                $pdf->Cell(0,10,$date, 0, 1, '');

                // EMPLACEMENT DU MONTANT EN CHIFFRES
                /*$pdf->SetY(2);
                $pdf->SetX(146);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/

                $pdf->SetY(5);
                $pdf->SetX(148);
                $pdf->Cell(0,10,$diese.number_format($montregle ?? "0", 0, ',', ' ').$diese, 0, 1,'');

                /*$pdf->SetY(2);
                $pdf->SetX(160);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/


                }
                else


                //SGBCI
                if(($codbank == 4)){

                // Instanciation de la classe d�riv�e


                $pdf->SetFont('Arial','B',9);

                // EMPLACEMENT DU MONTANT EN LETTRES (ANCIENS CHEQUES)
                    /*$pdf->SetY(50);
                $pdf->SetX(4);
                $pdf->Cell(80,10,$lettre.$lib); */

                @$decLtr = explode(' ', $lettre);

                //var_dump($decLtr); exit;

                if(@$decLtr[5])
                {
                    $longueur_chaine = strlen($decLtr[5]);

                    if($longueur_chaine < 14)
                    {
                        @$deuxLignes = 'Oui';
                        @$ligne1 = @$decLtr[0].' '.@$decLtr[1].' '.@$decLtr[2].' '.@$decLtr[3].' '.@$decLtr[4].' '.@$decLtr[5];
                        @$ligne2 = @$decLtr[6].' '.@$decLtr[7].' '.@$decLtr[8].' '.@$decLtr[9].' '.@$decLtr[10].' '.@$decLtr[11].' '.@$decLtr[12].' '.@$decLtr[13].' '.@$decLtr[14].' '.@$decLtr[15].' '.@$decLtr[16];
                    }
                    else
                    {
                        @$deuxLignes = 'Oui';
                        @$ligne1 = @$decLtr[0].' '.@$decLtr[1].' '.@$decLtr[2].' '.@$decLtr[3].' '.@$decLtr[4];
                        if(@$decLtr[5])
                        {
                            @$ligne2 = @$decLtr[5].' ';
                        }

                        if(@$decLtr[6])
                        {
                            @$ligne2 = @$decLtr[5].' '.@$decLtr[6].' ';
                        }

                        if(@$decLtr[7])
                        {
                            @$ligne2 = @$decLtr[5].' '.@$decLtr[6].' '.@$decLtr[7].' ';
                        }

                        if(@$decLtr[8])
                        {
                            @$ligne2 = @$decLtr[5].' '.@$decLtr[6].' '.@$decLtr[7].' '.@$decLtr[8].' ';
                        }

                        if(@$decLtr[9])
                        {
                            @$ligne2 = @$decLtr[5].' '.@$decLtr[6].' '.@$decLtr[7].' '.@$decLtr[8].' '.@$decLtr[9].' ';
                        }

                        if(@$decLtr[10])
                        {
                            @$ligne2 = @$decLtr[5].' '.@$decLtr[6].' '.@$decLtr[7].' '.@$decLtr[8].' '.@$decLtr[9].' '.@$decLtr[10].' ';
                        }

                        /*@$ligne2 = @$decLtr[5].' '.@$decLtr[6].' '.@$decLtr[7].' '.@$decLtr[8].' '.@$decLtr[9].' '.@$decLtr[10].' '.@$decLtr[11].' '.@$decLtr[12].' '.@$decLtr[13].' '.@$decLtr[14].' '.@$decLtr[15].' '.@$decLtr[16];*/
                    }


                }
                else{$deuxLignes = 'Non';}


                if($deuxLignes == 'Oui')
                {
                    //EMPLACEMENT DU MONTANT EN LETTRES (LIGNE 1) (NOUVEAUX CHEQUES)
                    $pdf->SetY(10);
                    $pdf->SetX(79);
                    $pdf->Cell(80,10,$ligne1);

                    //EMPLACEMENT DU MONTANT EN LETTRES (LIGNE 2) (NOUVEAUX CHEQUES)
                    $pdf->SetY(16);
                    $pdf->SetX(20);
                    $pdf->Cell(0,10,$ligne2.$lib);
                }else
                {
                    // EMPLACEMENT DU MONTANT EN LETTRES (NOUVEAUX CHEQUES)
                    $pdf->SetY(10);
                    $pdf->SetX(79);
                    $pdf->Cell(80,10,$lettre.$lib);
                }


                // EMPLACEMENT DU F CFA
                /*$pdf->SetY(10);
                $pdf->SetX(30);
                $pdf->Cell(80,10,$lib, 0, 1, '');
                */

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(26);
                $pdf->SetX(30);
                $pdf->multiCell(0,4,$nomprestat,0,'L',0,0);
                //$pdf->Cell(0,10,$nomprestat, 0, 1, '');

                /*// EMPLACEMENT DU NOM DU PRESTATAIRE (NOUVEAUX CHEQUES)
                $pdf->SetY(23);
                $pdf->SetX(30);
                $pdf->Cell(0,10,$nomprestat, 0, 1, '');*/


                // EMPLACEMENT DE LA DATE  (NOUVEAUX CHEQUES)
                $pdf->SetY(35);
                $pdf->SetX(90);
                $pdf->Cell(0,10,$abj, 0, 1, '');

                $pdf->SetY(35);
                $pdf->SetX(145);
                $pdf->Cell(0,10,$date, 0, 1, '');

                // EMPLACEMENT DU MONTANT EN CHIFFRES (NOUVEAUX CHEQUES)
                /*$pdf->SetY(2);
                $pdf->SetX(144);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/
                 //(NOUVEAUX CHEQUES)
                 $pdf->SetY(2);
                 $pdf->SetX(160);
                 $pdf->Cell(0,10,$diese.number_format($montregle ?? "0", 0, ',', ' ').$diese, 0, 1, '');

                /*$pdf->SetY(2);$montregle
                $pdf->SetX(168);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/




                }
                else
                //baci
                if(($codbank == 3)){

                // Instanciation de la classe d�riv�e


                $pdf->SetFont('Arial','B',10);

                //MONTANT EN LETTRE
                $pdf->SetY(16);
                $pdf->SetX(52);
                $pdf->multiCell(110,7,$lettre.$lib,0,'L',0,0);

                /*// EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(26);
                $pdf->SetX(30);
                $pdf->Cell(0,10,$nomprestat, 0, 1, '');*/

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(30);
                $pdf->SetX(30);
                $pdf->multiCell(0,4,$nomprestat,0,'L',0,0);
                //$pdf->Cell(0,10,$nomprestat, 0, 1, '');


                // EMPLACEMENT DE LA DATE
                $pdf->SetY(33);
                $pdf->SetX(107);
                $pdf->Cell(0,10,$abj, 0, 1, '');

                $pdf->SetY(33);
                $pdf->SetX(150);
                $pdf->Cell(0,10,$date, 0, 1, '');

                // EMPLACEMENT DU MONTANT EN CHIFFRES
                /*$pdf->SetY(2);
                $pdf->SetX(144);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/

                $pdf->SetY(0);
                $pdf->SetX(120);
                $pdf->Cell(0,10,$diese.number_format($montregle ?? "0", 0, ',', ' ').$diese, 0, 1, '');

                /*$pdf->SetY(2);
                $pdf->SetX(168);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/

                }
                else


                //SIB
                if(($codbank == 6)){

                // Instanciation de la classe d�riv�e


                $pdf->SetFont('Arial','B',10);

                 //MONTANT EN LETTRE
                 $pdf->SetY(11);
                 $pdf->SetX(43);
                 $pdf->multiCell(110,10,$lettre.$lib,0,'L',0,0);

                /*// EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(28);
                $pdf->SetX(27);
                $pdf->multiCell(0,3,$nomprestat,0,'L',0,0);
                //$pdf->Cell(0,10,$nomprestat, 0, 1, '');*/

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(32);
                $pdf->SetX(27);
                $pdf->multiCell(0,4,$nomprestat,0,'L',0,0);
                //$pdf->Cell(0,10,$nomprestat, 0, 1, '');


                // EMPLACEMENT DE LA DATE
                $pdf->SetY(38);
                $pdf->SetX(114);
                $pdf->Cell(0,10,$abj, 0, 1, '');

                $pdf->SetY(38);
                $pdf->SetX(152);
                $pdf->Cell(0,10,$date, 0, 1, '');


                // EMPLACEMENT DU MONTANT EN CHIFFRES
                $pdf->SetY(0);
                $pdf->SetX(153);
                $pdf->Cell(0,10,$diese.number_format($montregle ?? "0", 0, ',', ' ').$diese, 0, 1, '');


                //FIN DU DOCUMENT


                }

                else


                //Orabank  OK OK//
                if($codbank == 22){

                // Instanciation de la classe d�riv�e


                //POLICE
                $pdf->SetFont('Arial','B',10);

                //MONTANT EN LETTRE
                $pdf->SetY(11);
                $pdf->SetX(40);
                $pdf->multiCell(110,7,$lettre.$lib,0,'L',0,0);

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                /*$pdf->SetY(22);
                $pdf->SetX(25);
                $pdf->Cell(0,10,$nomprestat, 0, 1, '');*/

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(22);
                $pdf->SetX(25);
                $pdf->multiCell(0,4,$nomprestat,0,'L',0,0);


                // EMPLACEMENT DE LA DATE
                $pdf->SetY(28);
                $pdf->SetX(90);
                $pdf->Cell(0,10,$abj, 0, 1, '');

                $pdf->SetY(28);
                $pdf->SetX(148);
                $pdf->Cell(0,10,$date, 0, 1, '');

                // EMPLACEMENT DU MONTANT EN CHIFFRES
                $pdf->SetY(0);
                $pdf->SetX(148);
                $pdf->Cell(0,10,$diese.number_format($montregle ?? "0", 0, ',', ' ').$diese, 0, 1, '');


                //FIN DU DOCUMENT


                }
                else

                //ECOBANK
                if(($codbank == 7)){

                // Instanciation de la classe d�riv�e


                $pdf->SetFont('Arial','B',10);

                //MONTANT EN LETTRE
                $pdf->SetY(14);
                $pdf->SetX(60);
                $pdf->multiCell(110,7,$lettre.$lib,0,'L',0,0);

                /*// EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(25);
                $pdf->SetX(22);
                $pdf->Cell(0,10,$nomprestat, 0, 1, '');*/

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(28);
                $pdf->SetX(22);
                $pdf->multiCell(0,4,$nomprestat,0,'L',0,0);


                // EMPLACEMENT DE LA DATE
                $pdf->SetY(34);
                $pdf->SetX(95);
                $pdf->Cell(0,10,$abj, 0, 1, '');

                $pdf->SetY(34);
                $pdf->SetX(148);
                $pdf->Cell(0,10,$date, 0, 1, '');

                // EMPLACEMENT DU MONTANT EN CHIFFRES
                $pdf->SetY(5);
                $pdf->SetX(148);
                $pdf->Cell(0,10,$diese.number_format($montregle ?? "0", 0, ',', ' ').$diese, 0, 1, '');

                //FIN DU DOCUMENT


                }
                else



                //BNI
                if(($codbank == 15)){

                // Instanciation de la classe d�riv�e


                $pdf->SetFont('Arial','B',10);

                //MONTANT EN LETTRE
                $pdf->SetY(11);
                $pdf->SetX(10);
                $pdf->multiCell(110,7,$lettre.$lib,0,'L',0,0);

                /*// EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(35);
                $pdf->SetX(40);
                $pdf->Cell(0,10,$nomprestat, 0, 1, '');*/

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(35);
                $pdf->SetX(40);
                $pdf->multiCell(0,4,$nomprestat,0,'L',0,0);


                // EMPLACEMENT DE LA DATE
                $pdf->SetY(49);
                $pdf->SetX(120);
                $pdf->Cell(0,10,$abj, 0, 1, '');

                $pdf->SetY(49);
                $pdf->SetX(148);
                $pdf->Cell(0,10,$date, 0, 1, '');

                // EMPLACEMENT DU MONTANT EN CHIFFRES
                /*$pdf->SetY(2);
                $pdf->SetX(144);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/

                $pdf->SetY(2);
                $pdf->SetX(148);
                $pdf->Cell(0,10,$diese.number_format($montregle ?? "0", 0, ',', ' ').$diese, 0, 1, '');

                /*$pdf->SetY(2);
                $pdf->SetX(168);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/




                }
                else



                //BICICI
                if(($codbank == 2)){

                // Instanciation de la classe d�riv�e


                $pdf->SetFont('Arial','B',10);

                //MONTANT EN LETTRE
                $pdf->SetY(11);
                $pdf->SetX(55);
                $pdf->multiCell(110,7,$lettre.$lib,0,'L',0,0);

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                /*$decoup_presta = explode('/', $nomprestat);
                $partie_nom_1 = $decoup_presta[0];
                $partie_nom_2 = " / ".$decoup_presta[1];

                $pdf->SetY(25);
                $pdf->SetX(25);
                $pdf->Cell(0,10,$partie_nom_1, 0, 1, '');

                $pdf->SetY(28);
                $pdf->SetX(73);
                $pdf->Cell(0,10,$partie_nom_2, 0, 1, '');*/

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(27);
                $pdf->SetX(25);
                $pdf->multiCell(0,4,$nomprestat,0,'L',0,0);


                /*$pdf->SetY(25);
                $pdf->SetX(25);
                $pdf->Cell(0,10,$nomprestat, 0, 1, '');*/

                // EMPLACEMENT DE LA DATE
                $pdf->SetY(28);
                $pdf->SetX(135);
                $pdf->Cell(0,10,$abj, 0, 1, '');

                $pdf->SetY(28);
                $pdf->SetX(163);
                $pdf->Cell(0,10,$date, 0, 1, '');

                // EMPLACEMENT DU MONTANT EN CHIFFRES
                /*$pdf->SetY(2);
                $pdf->SetX(144);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/

                $pdf->SetY(20);
                $pdf->SetX(148);
                $pdf->Cell(0,10,$diese.number_format($montregle ?? "0", 0, ',', ' ').$diese, 0, 1, '');

                //SORTIE DE LA PAGE


                }

                else

                //BIAO NSIA
                //if
                if(($codbank == 5))
                {
                // Instanciation de la classe d�riv�e


                $pdf->SetFont('Arial','B',10);

                // EMPLACEMENT DU MONTANT EN LETTRES (UNE SEULE LIGNE)
                // $texte = "      " ."     "."      " ."      " ."      " . $lettre.$lib; // espaces au début
                // $pdf->SetY(15);
                // $pdf->SetX(40);
                // $pdf->MultiCell(120, 7, $texte, 10, 'L', 0, 1);
                
                // $texte = $lettre.$lib;
                // // On coupe à 30 caractères par exemple (à ajuster)
                // $ligne1 = substr($texte, 0, 35);
                // $ligne2 = substr($texte, 35);

                // $pdf->SetY(12);

                // // Ligne 1 décalée
                // $pdf->SetX(65);
                // $pdf->Cell(120, 7, $ligne1, 0, 1, 'L');

                // // Ligne 2 à gauche
                // $pdf->SetX(10);
                // $pdf->MultiCell(120, 7, $ligne2, 0, 'L');
                
                // $texte = $lettre . $lib;

// // Définir la longueur maximale de la première ligne (en caractères)
// $maxCharsLigne1 = 36;

// // On coupe le texte
// $ligne1 = substr($texte, 0, $maxCharsLigne1);
// $ligne2 = substr($texte, $maxCharsLigne1);

// // Position verticale de départ
// $pdf->SetY(12);

// // --- Ligne 1 décalée ---
// $pdf->SetX(65);           // décale à droite
// $pdf->Cell(120, 7, $ligne1, 0, 1, 'L');

// // --- Ligne 2 à gauche ---
// $pdf->SetX(10);           // remet à gauche
// $pdf->MultiCell(120, 7, $ligne2, 0, 'L');


$texte = $lettre . $lib; // on ajoute F CFA à la fin

// Découpe le texte à 35 caractères max par ligne, sans couper les mots
$texteWrapped = wordwrap($texte, 35, "\n", false);
$lines = explode("\n", $texteWrapped);

// Ligne 1 décalée
$pdf->SetY(12);
$pdf->SetX(65);
$ligne1 = isset($lines[0]) ? $lines[0] : '';
$pdf->Cell(120, 7, $ligne1, 0, 1, 'L');

// Ligne 2 à gauche — on met toutes les lignes restantes
$pdf->SetX(10);
$ligne2 = implode(' ', array_slice($lines, 1)); // toutes les lignes restantes
$pdf->MultiCell(120, 7, $ligne2, 0, 'L');

// $texte = $lettre . $lib;

// // On découpe le texte à 35 caractères max par ligne, mais sans couper les mots
// $texteWrapped = wordwrap($texte, 35, "\n", false);
// $lines = explode("\n", $texteWrapped);

// // On récupère les deux premières lignes
// $ligne1 = isset($lines[0]) ? $lines[0] : '';
// $ligne2 = isset($lines[1]) ? $lines[1] : '';

// // Position verticale de départ
// $pdf->SetY(13);

// // --- Ligne 1 décalée ---
// $pdf->SetX(65);           // décalage à droite
// $pdf->Cell(120, 7, $ligne1, 0, 1, 'L');

// // --- Ligne 2 à gauche ---
// $pdf->SetX(10);           // alignement à gauche
// $pdf->MultiCell(100, 7, $ligne2, 0, 'L');

                //MONTANT EN LETTRE
                /*$pdf->SetY(10);
                $pdf->SetX(62);
                $pdf->multiCell(90,7,$lettre.$lib,0,'L',0,0);*/

                // EMPLACEMENT DU F CFA
                /*$pdf->SetY(10);
                $pdf->SetX(30);
                $pdf->Cell(80,10,$lib, 0, 1, '');*/

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                /*$pdf->SetY(25);
                $pdf->SetX(28);
                $pdf->multiCell(0,4,$nomprestat,0,'L',0,0);
                //$pdf->Cell(0,10,$nomprestat, 0, 1, '');*/

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(31);
                $pdf->SetX(22);
                $pdf->multiCell(0,4,$nomprestat,0,'L',0,0);

                /*// EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(25);
                $pdf->SetX(28);
                //$nomprestat=str_replace('&', '&', $nomprestat);
                $pdf->Cell(0,10, $nomprestat, 0, 1, '');//*/


                // EMPLACEMENT DE LA DATE
                $pdf->SetY(34);
                $pdf->SetX(105);
                $pdf->Cell(0,10,$abj, 0, 1, '');

                $pdf->SetY(34);
                $pdf->SetX(150);
                $pdf->Cell(0,10,$date, 0, 1, '');

                // EMPLACEMENT DU MONTANT EN CHIFFRES
                /*$pdf->SetY(2);
                $pdf->SetX(144);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/

                $pdf->SetY(11);
                $pdf->SetX(159);
                $pdf->Cell(0,10,$diese.number_format($montregle ?? "0", 0, ',', ' ').$diese, 0, 1, '');

                /*$pdf->SetY(2);
                $pdf->SetX(168);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/




                }

                //UBA
                if(($codbank == 35))
                {
                // Instanciation de la classe d�riv�e


                $pdf->SetFont('Arial','B',10);

                @$decLtr = explode(' ', $lettre);
                if(@$decLtr[5])
                {

                @$deuxLignes = 'Oui';
                @$ligne1 = @$decLtr[0].' '.@$decLtr[1].' '.@$decLtr[2].' '.@$decLtr[3].' '.@$decLtr[4];
                @$ligne2 = @$decLtr[5].' '.@$decLtr[6].' '.@$decLtr[7].' '.@$decLtr[8].' '.@$decLtr[9].' '.@$decLtr[10].' '.@$decLtr[11].' '.@$decLtr[12].' '.@$decLtr[13].' '.@$decLtr[14].' '.@$decLtr[15].' '.@$decLtr[16];

                }
                else{$deuxLignes = 'Non';}


                if($deuxLignes == 'Oui')
                {
                    //EMPLACEMENT DU MONTANT EN LETTRES (LIGNE 1) (NOUVEAUX CHEQUES)
                    /*$pdf->SetY(10);
                    $pdf->SetX(82);
                    $pdf->Cell(80,10,$ligne1);*/

                    $pdf->SetY(22);
                    $pdf->SetX(75);
                    $pdf->Cell(90,7,$ligne1);

                    //EMPLACEMENT DU MONTANT EN LETTRES (LIGNE 2) (NOUVEAUX CHEQUES)
                    $pdf->SetY(27);
                    $pdf->SetX(10);
                    $pdf->Cell(0,10,$ligne2.$lib);
                }else
                {
                    // EMPLACEMENT DU MONTANT EN LETTRES (NOUVEAUX CHEQUES)
                    $pdf->SetY(22);
                    $pdf->SetX(75);
                    $pdf->multiCell(90,7,$lettre.$lib,0,'L',0,0);
                }

                //MONTANT EN LETTRE
                /*$pdf->SetY(10);
                $pdf->SetX(62);
                $pdf->multiCell(90,7,$lettre.$lib,0,'L',0,0);*/

                // EMPLACEMENT DU F CFA
                /*$pdf->SetY(10);
                $pdf->SetX(30);
                $pdf->Cell(80,10,$lib, 0, 1, '');*/

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                /*$pdf->SetY(25);
                $pdf->SetX(28);
                $pdf->multiCell(0,4,$nomprestat,0,'L',0,0);
                //$pdf->Cell(0,10,$nomprestat, 0, 1, '');*/

                // EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(35);
                $pdf->SetX(30);
                $pdf->multiCell(0,4,$nomprestat,0,'L',0,0);

                /*// EMPLACEMENT DU NOM DU PRESTATAIRE
                $pdf->SetY(25);
                $pdf->SetX(28);
                //$nomprestat=str_replace('&', '&', $nomprestat);
                $pdf->Cell(0,10, $nomprestat, 0, 1, '');//*/


                // EMPLACEMENT DE LA DATE
                $pdf->SetY(37);
                $pdf->SetX(98);
                $pdf->Cell(0,10,$abj, 0, 1, '');

                $pdf->SetY(37);
                $pdf->SetX(133);
                $pdf->Cell(0,10,$date, 0, 1, '');

                // EMPLACEMENT DU MONTANT EN CHIFFRES
                /*$pdf->SetY(2);
                $pdf->SetX(144);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/

                $pdf->SetY(0);
                $pdf->SetX(130);
                $pdf->Cell(0,10,$diese.number_format($montregle ?? "0", 0, ',', ' ').$diese, 0, 1, '');

                /*$pdf->SetY(2);
                $pdf->SetX(168);
                $pdf->Cell(0,10,$diese, 0, 1, '');*/

            }



        }else{

            $pdf->SetFont('Arial','B',14);
			$pdf->SetY(60);
			$pdf->SetX(45);
			$pdf->multiCell(110,10,'',0,'L',0,0);
			$pdf->SetY(26);
			$pdf->SetX(28);
			$pdf->Cell(0,8, 'ERREUR DANS LA PARAMETTRES TRANSMIS', 0, 1, '');
			$pdf->SetY(34);
			$pdf->SetX(105);
			$pdf->Cell(0,10,'', 0, 1, '');
			$pdf->SetY(34);
			$pdf->SetX(150);
			$pdf->Cell(0,10,'', 0, 1, '');
			$pdf->SetY(11);
			$pdf->SetX(159);
			$pdf->Cell(0,10,'', 0, 1, '');

        }

        $pdf->Output();
            exit();
    }
}
