<?php

namespace App\Http\Controllers;

use Codedge\Fpdf\Fpdf\Fpdf;
use Illuminate\Http\Request;
use App\Models\All_model;
use App\Models\admin_model;
use Illuminate\Support\Facades\Log;

class GestionCartesModerneController extends Controller
{

    
    private function filtrerCartesSelectionnees(Request $request, array $donnees)
    {
        $selectedNumfam = collect(explode(',', (string) $request->query('selected_numfam', '')))
            ->map(function ($value) {
                return trim((string) $value);
            })
            ->filter(function ($value) {
                return $value !== '';
            })
            ->unique()
            ->values()
            ->all();

        if (empty($selectedNumfam)) {
            return $donnees;
        }

        return array_values(array_filter($donnees, function ($donnee) use ($selectedNumfam) {
            return in_array(trim((string) ($donnee->numfam ?? '')), $selectedNumfam, true);
        }));
    }
    
    public function impression_cartes($critere_affichage,$choix_type_de_carte,$choix_type_affichage,$option_debut,$option_fin,$critere_validite,$afficher_taux,$option_validite_debut,$option_validite_fin)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        # Validation des données transmises dans l'url
        $tableau_critere_affichage = ['par_matricule', 'par_police', 'par_produit', 'par_famille', 'par_carte'] ;
        $tableau_choix_type_affichage = ['impression_recto', 'impression_verso', 'visualisation'] ;
        $tableau_critere_validite = ['fin_contrat', 'forcer_date'] ;
        $tableau_choix_type_de_carte = ['base', 'comp'] ;

        if(in_array($critere_affichage, $tableau_critere_affichage)){
           $critere_affichage =  $critere_affichage;
        }else{
           $critere_affichage =  '';
        }

        if(in_array($critere_validite, $tableau_critere_validite)){
            $critere_validite =  $critere_validite;
        }else{
            $critere_validite =  '';
            $critere_affichage =  '';
        }

        if(in_array($choix_type_affichage, $tableau_choix_type_affichage)){
            $choix_type_affichage =  $choix_type_affichage;
        }else{
            $choix_type_affichage =  '';
            $critere_affichage =  '';
        }

        if(in_array($choix_type_de_carte, $tableau_choix_type_de_carte)){
            $choix_type_de_carte =  $choix_type_de_carte;
        }else{
            $choix_type_de_carte =  '';
            $critere_affichage =  '';
        }

        if($critere_validite == 'forcer_date'){
            if(($option_validite_debut != 'vide') && (validateDate($option_validite_debut, 'Y-m-d'))){
                $option_validite_debut = $option_validite_debut ;
            }else{
                $critere_affichage =  '';
            }

            if(($option_validite_fin != 'vide') && (validateDate($option_validite_fin, 'Y-m-d'))){
                $option_validite_fin = $option_validite_fin ;
            }
            else{
                $critere_affichage =  '';
            }

        }else{
            if(($option_validite_debut != 'vide') && ($option_validite_fin != 'vide')){
               $critere_affichage =  '';
            }

            if(($option_validite_fin != 'vide') || ($option_validite_fin != 'vide')){
                $critere_affichage =  '';
            }
        }

        if(($afficher_taux == 0) || ($afficher_taux == 1)){
            $afficher_taux = $afficher_taux ;
        }else{
            $critere_affichage =  '';
        }

        switch ($critere_affichage) {
            case 'par_matricule':
                if((substr($option_debut, 0, 1) == 'S') && (substr($option_debut, 0, 1) == 'S')){
                    $matricule_debut = strtoupper($option_debut) ;
                    $matricule_fin = strtoupper($option_fin) ;

                    $donnees = $all_model->get_infos_cartes($critere_affichage,$choix_type_affichage,['matricule_debut' => $matricule_debut,'matricule_fin' => $matricule_fin],$choix_type_de_carte);
                }else{
                    $donnees = [];
                }
                break;
            case 'par_police':
                if((substr($option_debut, 0, 1) == 'S') && ($option_fin == 'vide')){
                    $police = $option_debut ;
                    $donnees = $all_model->get_infos_cartes($critere_affichage,$choix_type_affichage,['police' => $police],$choix_type_de_carte);
                }else{
                    $donnees = [];
                }
                break;
            case 'par_produit':
                if(($option_fin == 'vide')){
                    $produit = $option_debut ;
                    $donnees = $all_model->get_infos_cartes($critere_affichage,$choix_type_affichage,['produit' => $produit],$choix_type_de_carte);
                }else{
                    $donnees = [];
                }
                break;
            case 'par_famille':

                if((is_numeric($option_debut)) && (is_numeric($option_fin))){
                    $famille_debut = $option_debut ;
                    $famille_fin = $option_fin ;

                    $donnees = $all_model->get_infos_cartes($critere_affichage,$choix_type_affichage,['famille_debut' => $famille_debut,'famille_fin' => $famille_fin],$choix_type_de_carte);
                }else{
                    $donnees = [];
                }
                break;
            case 'par_carte':
                if((is_numeric($option_debut)) && (is_numeric($option_fin))){
                    $carte_debut = $option_debut ;
                    $carte_fin = $option_fin ;

                    $donnees = $all_model->get_infos_cartes($critere_affichage,$choix_type_affichage,['carte_debut' => $carte_debut,'carte_fin' => $carte_fin],$choix_type_de_carte);
                }else{
                    $donnees = [];
                }
                break;
            default:
                $donnees = [];
                break;
        }

        // Masquer les cartes deja editees uniquement lors de l'impression du recto.
        if ($choix_type_affichage === 'impression_recto' && !empty($donnees) && is_array($donnees)) {
            $donnees = array_values(array_filter($donnees, function ($donnee) {
                return (int) ($donnee->carte ?? 0) !== 1;
            }));
        }

        // Trier les cartes: non éditées (carte = 0) en premier, éditées (carte = 1) en bas
        if (!empty($donnees) && is_array($donnees)) {
            usort($donnees, function($a, $b) { return ($a->carte ?? 0) <=> ($b->carte ?? 0); });
        }

        if(!empty($donnees)){
            $tailpol = 8;
            $orientation = 'L';
            $unit = 'mm';
            $dimensions = array(88, 57);
            $margin = 0 ;

            $whatermark = '';
            $upval ='';
            $taux='';
            $valid ='';
            $sqal ='';
            $sqal1='';
            $date = date('Y-m-d');
            $dateDuJour = date('Y-m-d');
            $headers='';

            if(($choix_type_affichage == 'impression_recto') || ($choix_type_affichage == 'visualisation')){
                switch ($choix_type_de_carte) {
                    case 'base':
                        foreach ($donnees as $donnee)
                        {
                            $matricule = strtoupper($donnee->matricule);
                            $polrempl = $donnee->polrempl;
                                $dateincorp = date_fr($donnee->dateincorp);
                                $sexe = $donnee->sexe;
                                $datenais = date_fr($donnee->datenais);
                                $numcart = $donnee->numcart;
                                $nomassure = $donnee->nomassure;
                                $numfam= $donnee->numfam;
                                $codprod = $donnee->codprod;
                                $nomcli = $donnee->nomcli;
                                $upval=$donnee->carte;
                                $nom=$donnee->nom;
                                $prenoms=$donnee->prenoms;
                                $numcli=$donnee->numcli;

                                # MARQUER DANS LA BD QUE LA CARTE A ETE IMPRIMEE (carte = 1 et dateditioncarte = date du jour)
                                $dataCarteImprimee = array('dateditioncarte'=>$dateDuJour, 'carte'=>1);
                                Log::info('Mise à jour adherent avant update_ligne', ['matricule' => $matricule, 'data' => $dataCarteImprimee]);
                                $result = $all_model->update_ligne('adherent', $dataCarteImprimee, 'matricule', $matricule);
                                Log::info('Mise à jour adherent resultat update_ligne', ['matricule' => $matricule, 'result' => $result]);

                                # RECHERCHE DE LA COMPAGNIE
                                $reqcompagnie = $all_model->get_compagnies_infos($matricule);
                                $codcomp = data_get($reqcompagnie[0] ?? null, 'codcomp', '');

                                # Recherche de l'image de l'assuré
                                $photo = image_assure($matricule);

                                if($critere_validite == "fin_contrat"){
                                    $sqldatef = $all_model->get_contrat_infos($codprod,$matricule);
                                    $dateEffet = data_get($sqldatef[0] ?? null, 'dateff', '');
                                    $datev= date_fr($dateEffet);
                                    $datef='Fin Contrat';
                                }elseif($critere_validite == 'forcer_date'){
                                    $datev = date_fr($option_validite_debut);
                                    $datef = date_fr($option_validite_fin);
                                }else{
                                    $sqldate = $all_model->get_avenant_infos($codprod,$matricule);
                                    $dateEffet = data_get($sqldate[0] ?? null, 'dateff', '');
                                    $dateEcheance = data_get($sqldate[0] ?? null, 'datech', '');
                                    $datev= date_fr($dateEffet);
                                    $datef= date_fr($dateEcheance);
                                }

                                if($sexe ==1){
                                    $sexe = 'M';
                                }else{
                                    $sexe = 'F';
                                }

                                $sqlniv = $all_model->get_niveau_infos($codprod);

                                $libprod = $sqlniv[0]->libniv;

                                $codtypgar = 'PHA';

                                $sqlgaran = $all_model->get_garantieproduit_infos($codprod,$codtypgar);

                                $tauxpol= $sqlgaran[0]->tauxpol ?? 0;
                                $tauxcomp= $sqlgaran[0]->tauxcomp ?? 0;
                                $phapub=$sqlgaran[0]->tauxpub ?? 0;


                                $sqladher = $all_model->get_adherent_infos($numfam);
                                $nomadher= $sqladher[0]->nomassure;

                                $codtypgar = 'CONS';

                                $sqlgarantie = $all_model->get_garantieproduit_infos($codprod,$codtypgar);

                                if(!empty($sqlgarantie[0])){
                                    $consprive=$sqlgarantie[0]->tauxpol;

                                    $conspub=$sqlgarantie[0]->tauxpub;

                                    $conscomp=$sqlgarantie[0]->tauxcomp;
                                }else{
                                    $consprive=0;

                                    $conspub=0;

                                    $conscomp=0;
                                }



                                if(((($consprive)==0) or $consprive==null ) and ((($conspub)==0) or $conspub==null )){
                                    $taux =$phapub;
                                    $tauxpol= $phapub;
                                }elseif(((($consprive)==0) or $consprive==null ) and ((($conspub)<>0))){
                                    $taux = $conspub;
                                }else{$taux = $consprive;}


                                if($afficher_taux == 0){
                                    $pharmacie='';
                                    $tauxcomp='';
                                    $tauxpol='';
                                    $slash='';
                                }

                                //PATHOLOGIE LOURDE
                                if($critere_affichage == 'par_matricule'){
                                    $sqlpatho = $all_model->get_patho_matricule($option_debut,$option_fin);
                                }else{
                                    $sqlpatho = $all_model->get_patho_famille($option_debut,$option_fin);
                                }

                                if(!empty($sqlpatho)){
                                    $patholourde=$sqlpatho[0]->matricule;
                                }

                                $poids = getimagesize($photo);

                                $police = substr($matricule, 0, 4) ;

                                if((in_array($numcli, array(99,170,173,191))) && ($libprod == 'MOYENNE')){
                                    $libprod = 'PRESTIGE' ;
                                }

                                #DEBUT DE MATERIALISATION DU CONTENU PDF
                                $pdf->AddPage();///ouverture de page

                                $logo_1 = config('app.url').'public/imagesogemad/LOGOCARTE.gif' ;
                                $logo_2 = config('app.url').'public/imagesogemad/LOGOFEDAS.png' ;
                                $logo_3 = config('app.url').'public/imagesogemad/TAMPSIGN.gif' ;

                                if($codcomp =="2"){ #cartes fedas
                                    $pdf->Image($logo_1,1,1,24,12);
                                    $pdf->SetFont('Arial','',$tailpol-2);
                                    $pdf->SetXY(1,15);
                                    $pdf->SetTextColor(0,0,0);
                                    $pdf->Cell(0,0,"TEL : 27 20 22 09 71/48 Fax : 27 20 22 09 56",0,1);

                                    $pdf->SetXY(12.5,21);
                                    $pdf->Cell(0,0,"_____________________________",0,1,'');
                                }else{#autres que fedas
                                    $pdf->Image($logo_1,1,3,30,12);
                                    $pdf->SetFont('Arial','',$tailpol-2);
                                    $pdf->SetXY(1,17);
                                    $pdf->SetTextColor(0,0,0);
                                    $pdf->Cell(0,0,"TEL : 27 20 22 09 71/48 Fax : 27 20 22 09 56",0,1);

                                    $pdf->SetXY(12.5,20);
                                    $pdf->Cell(0,0,"_____________________________",0,1,'');
                                }


                                $pdf->SetXY(25,2);
                                $pdf->SetFont('Arial','B',9);
                                $pdf->SetTextColor(0,0,249);
                                $pdf->Cell(0,5,$pharmacie,0,0);

                                $pdf->SetXY(45,2);
                                $pdf->SetFont('Arial','B',9);
                                $pdf->SetTextColor(0,0,249);
                                $pdf->Cell(0,5,$tauxpol,0,0);

                                $pdf->SetXY(50,2);
                                $pdf->SetFont('Arial','B',9);
                                $pdf->SetTextColor(0,0,249);
                                $pdf->Cell(0,5,$slash,0,0);

                                $pdf->SetXY(55,2);
                                $pdf->SetFont('Arial','B',9);
                                $pdf->SetTextColor(0,0,249);
                                $pdf->Cell(0,5,$tauxcomp,0,1);

                                if($codcomp ==2){
                                    $pdf->Image($logo_2,60,0,22,11);
                                }

                                $poids = $poids[0];

                                if($poids == 100){
                                    $pdf->Image($photo,59,10,29,29);
                                }

                                if($poids > 100){
                                    $pdf->Image($photo,60,13,26,24);
                                }

                                if($poids < 100){
                                    $pdf->Image($photo,60,13,26,24);
                                }

                                $pdf->SetXY(68,40);
                                $pdf->SetFont('Arial','B',4);
                                $pdf->SetTextColor(0,0,0);
                                $pdf->Cell(0,10,"Signature et Cachet",0,1);

                                if($choix_type_affichage == 'visualisation'){
                                    $whatermark ="VISUALISATION";
                                    $pdf->SetXY(2,28);
                                    $pdf->SetFont('Arial','B',30);
                                    $pdf->SetTextColor(200,200,200);
                                    $pdf->Write(5,$whatermark);
                                }

                                $pdf->SetXY(1,20);
                                $pdf->Cell(0,10,"",0,0,'',0,$pdf->Image($logo_3,68.5,33,25,25));

                                if($codcomp ==2){
                                    $pdf->SetXY(7,17);
                                    $pdf->SetFont('Arial','B',$tailpol+1);
                                    $pdf->SetTextColor(0,0,0);
                                    $pdf ->Cell(0,5,"CARTE D'ACCES AUX SOINS");
                                }

                                $pdf->SetXY(1,23);
                                $pdf->SetFont('Arial','',10);
                                $pdf->SetTextColor(0,0,0);
                                $pdf->SetFontSize($tailpol);
                                $pdf ->Cell(0,5,"SOCIETE :");

                                $pdf->SetXY(16,23);
                                $pdf->SetFont('Arial','B',9);
                                $pdf->SetTextColor(0,0,0);
                                $pdf->SetFontSize($tailpol);
                                $pdf->Cell(0,5,$nomcli,0,1);

                                $pdf->SetXY(1,25);
                                $pdf->SetFont('Arial','B',10);
                                $pdf->SetTextColor(255,0,0);
                                $pdf->SetFontSize($tailpol);
                                $pdf->Cell(0,10,$libprod.' '.$taux.' %',0,0);

                                $pdf->SetXY(29,25);
                                $pdf->SetFont('Arial','',10.5);
                                $pdf->SetTextColor(0,0,0);
                                $pdf->SetFontSize($tailpol);
                                $pdf->Cell(0,10,'Adhesion : ');

                                $pdf->SetXY(43,25);
                                $pdf->SetFont('Arial','B',10.5);
                                $pdf->SetTextColor(0,0,0);
                                $pdf->SetFontSize($tailpol);
                                $pdf->Cell(0,10,$dateincorp,0,0);


                                $pdf->SetXY(1,30);
                                $pdf->SetTextColor(0,0,0);
                                $pdf->SetFont('Arial','',10.5);
                                $pdf->SetFontSize($tailpol);
                                $pdf->Cell(0,10,'MATRICULE : ',0,0);

                                $pdf->SetXY(20,30);
                                $pdf->SetFont('Arial','B',9);
                                $pdf->SetTextColor(0,0,0);
                                $pdf->SetFontSize($tailpol+2);
                                $pdf->Cell(0,10,$matricule,0,1);

                                $pdf->SetXY(1,35);
                                $pdf->SetFont('Arial','',9);
                                $pdf->SetTextColor(0,0,0);
                                $pdf->SetFontSize($tailpol);
                                $pdf->Cell(0,10,'ADHERENT :',0,0);


                                $pdf->SetXY(19,35);
                                $pdf->SetFont('Arial','B',9);
                                $pdf->SetTextColor(0,0,0);
                                $pdf->SetFontSize($tailpol);
                                $pdf->Cell(0,10,$nomadher,0,1);


                                $pdf->SetXY(1,40);
                                $pdf->SetFont('Arial','',9);
                                $pdf->SetTextColor(0,0,0);
                                $pdf->SetFontSize($tailpol);
                                $pdf->Cell(0,10,'BENEFICIAIRE : ',0,0);

                                $pdf->SetXY(23,40);
                                $pdf->SetFont('Arial','B',9);
                                $pdf->SetTextColor(255,0,0);
                                $pdf->SetFontSize($tailpol);
                                $pdf->Cell(0,10,$nomassure,0,1);

                                $pdf->SetXY(1,45);
                                $pdf->SetFont('Arial','',9);
                                $pdf->SetTextColor(0,0,0);
                                $pdf->SetFontSize($tailpol);
                                $pdf->Cell(0,10,"DATE DE NAISSANCE : ",0,1);

                                $pdf->SetXY(33,45);
                                $pdf->SetFont('Arial','B',9);
                                $pdf->SetTextColor(0,0,0);
                                $pdf->SetFontSize($tailpol);
                                $pdf->Cell(0,10,$datenais,0,1);

                                if($codcomp !=2){
                                    $pdf->SetFont('Arial','',8.5);
                                    $pdf->SetTextColor(0,0,0);
                                    $pdf->SetXY(1,49);
                                    $pdf->SetFontSize($tailpol);
                                    $pdf->Cell(0,10,"VALIDITE DU : ",0,0);

                                    $pdf->SetFont('Arial','B',8.5);
                                    $pdf->SetTextColor(255,0,0);
                                    $pdf->SetXY(21,49);
                                    $pdf->SetFontSize($tailpol);
                                    $pdf->Cell(0,10,$datev,0,0);

                                    $pdf->SetFont('Arial','',9);
                                    $pdf->SetTextColor(0,0,0);
                                    $pdf->SetXY(40,49);
                                    $pdf->SetFontSize($tailpol);
                                    $pdf->Cell(0,10,"AU : ");

                                    $pdf->SetFont('Arial','B',8.5);
                                    $pdf->SetTextColor(255,0,0);
                                    $pdf->SetXY(46,49);
                                    $pdf->SetFontSize($tailpol);
                                    $pdf->Cell(0,10,$datef,0,1);
                                }

                                #FIN DE MATERIALISATION DU CONTENU PDF
                            }
                        break;
                    case 'comp':

                        $pdf->SetFont('Arial','',$tailpol);//Type de police

                        foreach ($donnees as $donnee)
                        {
                            $pdf->AddPage();///ouverture de page
                            $matricule = strtoupper(trim($donnee->matricule));
                            $numfam = trim($donnee->numfam ?? '');
                            $numcart = trim($donnee->numcart ?? '');
                            $codprod = $donnee->codprod;
                            $nom = $donnee->nom;
                            $prenoms = $donnee->prenoms;

                            # MARQUER DANS LA BD QUE LA CARTE A ETE IMPRIMEE (carte = 1 et dateditioncarte = date du jour)
                            $dataCarteImprimee = array('dateditioncarte'=>$dateDuJour, 'carte'=>1);
                            Log::info('Mise à jour adherent avant update_ligne', ['matricule' => $matricule, 'numfam' => $numfam, 'numcart' => $numcart, 'data' => $dataCarteImprimee]);
                            $adherent = $all_model->get_fullrow('adherent', 'matricule', $matricule);
                            if ($adherent) {
                                $result = $all_model->update_ligne('adherent', $dataCarteImprimee, 'matricule', $matricule);
                            } elseif (!empty($numfam) && $all_model->get_fullrow('adherent', 'numfam', $numfam)) {
                                $result = $all_model->update_ligne('adherent', $dataCarteImprimee, 'numfam', $numfam);
                            } elseif (!empty($numcart) && $all_model->get_fullrow('adherent', 'numcart', $numcart)) {
                                $result = $all_model->update_ligne('adherent', $dataCarteImprimee, 'numcart', $numcart);
                            } else {
                                $result = 0;
                            }
                            Log::info('Mise à jour adherent resultat update_ligne', ['matricule' => $matricule, 'numfam' => $numfam, 'numcart' => $numcart, 'result' => $result]);

                            # Recherche de l'image de l'assuré
                            $photo = image_assure($matricule);

                            $codtypgar = 'PHA';

                            $sqlgaran = $all_model->get_garantieproduit_infos($codprod,$codtypgar);

                            $tauxpol= $sqlgaran[0]->tauxpol;
                            $tauxcomp= $sqlgaran[0]->tauxcomp;

                            if($tauxcomp == 0){
                                $tauxcomp= $tauxpol ;
                            }

                            $logo_1 = config('app.url').'public/imagesogemad/LOGOCARTE.gif' ;
                            $logo_3 = config('app.url').'public/imagesogemad/TAMPSIGN.gif' ;


                            $pdf->Image($logo_1,1,3,30,12);
                            $pdf->SetFont('Arial','',$tailpol-2);
                            $pdf->SetXY(1,17);
                            $pdf->SetTextColor(0,0,0);
                            $pdf->Cell(0,0,"TEL : 27 20 22 09 71/48 Fax : 27 20 22 09 56",0,1);

                            $pdf->SetXY(12.5,20);
                            $pdf->Cell(0,0,"_____________________________",0,1,'');



                            # BANDE BLEUE
                            $pdf->SetFillColor(33, 12, 154);
                            $pdf->Rect(0,48, 100, 2.5, 'DF');


                            $pdf->Image($photo,60,13,26,24);

                            $pdf->SetXY(68,40);
                            $pdf->SetFont('Arial','B',4);
                            $pdf->SetTextColor(0,0,0);
                            $pdf->Cell(0,10,"Signature et Cachet",0,1);


                            $pdf->SetXY(1,20);
                            $pdf->Cell(0,10,"",0,0,'',0,$pdf->Image($logo_3,65,33,25,15));


                            $pdf->SetXY(1,24);
                            $pdf->SetTextColor(0,0,0);
                            $pdf->SetFont('Arial','',10.5);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,'No DE CARTE : ',0,0);

                            $pdf->SetXY(22,24);
                            $pdf->SetFont('Arial','B',9);
                            $pdf->SetTextColor(254,0,0);
                            $pdf->SetFontSize($tailpol+2);
                            $pdf->Cell(0,10,$numfam,0,1);

                            $pdf->SetXY(1,30);
                            $pdf->SetFont('Arial','',9);
                            $pdf->SetTextColor(0,0,0);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,'NOM :',0,0);


                            $pdf->SetXY(10,30);
                            $pdf->SetFont('Arial','B',9);
                            $pdf->SetTextColor(254,0,0);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$nom,0,1);


                            $pdf->SetXY(1,35);
                            $pdf->SetFont('Arial','',9);
                            $pdf->SetTextColor(0,0,0);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,'PRENOMS :',0,0);

                            $pdf->SetXY(18,38);
                            $pdf->SetFont('Arial','B',9);
                            $pdf->SetTextColor(254,0,0);
                            $pdf->SetFontSize($tailpol);
                            $pdf->multiCell(35,4,$prenoms,0,'L',0,0);

                            $pdf->SetFont('Arial','B',8.5);
                            $pdf->SetTextColor(33,12,154);
                            $pdf->SetXY(1,49);
                            $pdf->SetFontSize(13);
                            $pdf->Cell(0,10,"PHARMACIE COMPLEMENTAIRE : ",0,0);

                            $pdf->SetFont('Arial','B',8.5);
                            $pdf->SetTextColor(254,0,0);
                            $pdf->SetXY(77,49);
                            $pdf->SetFontSize(13);
                            $pdf->Cell(0,10,$tauxcomp.'%',0,1);
                        }
                        break;
                    default:
                        # code...
                        break;
                }
            }else if(($choix_type_affichage == 'impression_verso')){

                switch ($choix_type_de_carte) {
                    case 'base':
                        $pharmacie = "PHARMACIE";
                        $slash="/";

                        $pdf = new Fpdf($orientation,$unit,$dimensions,$margin);//on instancie un nouveau PDF

                        $pdf->SetTopMargin($margin);
                        $pdf->SetLeftMargin($margin);
                        $pdf->SetRightMargin($margin);
                        $pdf->SetAutoPageBreak(false, $margin);

                        $pdf->posXlocale = 0;
                        $pdf->posYlocale = 0;
                        // on y ajoute une première page
                        $pdf->SetFont('Arial','',10);//Type de police

                        foreach ($donnees as $donnee)
                        {
                            $matricule = strtoupper($donnee->matricule);
                            $matricule1 = $donnee->matricule;
                            $numcart = $donnee->numcart;
                            $numcart1 = $donnee->numcart;
                            $codprod = $donnee->codprod;

                            # MARQUER DANS LA BD QUE LA CARTE A ETE IMPRIMEE (carte = 1 et dateditioncarte = date du jour)
                            $dataCarteImprimee = array('dateditioncarte'=>$dateDuJour, 'carte'=>1);
                            Log::info('Mise à jour adherent avant update_ligne', ['matricule' => $matricule, 'data' => $dataCarteImprimee]);
                            $result = $all_model->update_ligne('adherent', $dataCarteImprimee, 'matricule', $matricule);
                            Log::info('Mise à jour adherent resultat update_ligne', ['matricule' => $matricule, 'result' => $result]);

                            $codtypgar = 'PHA';
                            $sqlgaran = $all_model->get_garantieproduit_infos($codprod,$codtypgar);

                            if(!empty($sqlgaran[0])){
                                $phaprive= $sqlgaran[0]->tauxpol;
                                $phapub= $sqlgaran[0]->tauxpub;
                                $phacomp=$sqlgaran[0]->tauxcomp;
                            }else{
                                $phaprive= 0;
                                $phapub= 0;
                                $phacomp=0;
                            }


                            $codtypgar = 'CONS';

                            $sqlgarantie = $all_model->get_garantieproduit_infos($codprod,$codtypgar);

                            if(!empty($sqlgarantie[0])){
                                $consprive=$sqlgarantie[0]->tauxpol;
                                $conspub=$sqlgarantie[0]->tauxpub;
                                $conscomp=$sqlgarantie[0]->tauxcomp;
                            }else{
                                $consprive=0;
                                $conspub=0;
                                $conscomp=0;
                            }


                            $codtypgar = 'EXAM';

                            $sqlgarexam = $all_model->get_garantieproduit_infos($codprod,$codtypgar);

                            if(!empty($sqlgarexam[0])){
                                $examprive=$sqlgarexam[0]->tauxpol;
                                $exampub=$sqlgarexam[0]->tauxpub;
                                $examcomp=$sqlgarexam[0]->tauxcomp;
                            }else{
                                $examprive=0;
                                $exampub=0;
                                $examcomp=0;
                            }

                            $codtypgar = 'DENT';

                            $sqlgardent = $all_model->get_garantieproduit_infos($codprod,$codtypgar);

                            if(!empty($sqlgardent[0])){
                                $dentprive=$sqlgardent[0]->tauxpol;
                                $dentpub=$sqlgardent[0]->tauxpub;
                                $dentcomp=$sqlgardent[0]->tauxcomp;
                            }else{
                                $dentprive=0;
                                $dentpub=0;
                                $dentcomp=0;
                            }


                            $codtypgar = 'OPTIQ';

                            $sqlgaroptiq = $all_model->get_garantieproduit_infos($codprod,$codtypgar);

                            if(!empty($sqlgaroptiq[0])){
                                $optiqprive=$sqlgaroptiq[0]->tauxpol;
                                $optiqpub=$sqlgaroptiq[0]->tauxpub;
                                $optiqcomp=$sqlgaroptiq[0]->tauxcomp;
                            }else{
                                $optiqprive=0;
                                $optiqpub=0;
                                $optiqcomp=0;
                            }


                            $codtypgar = 'HOS';

                            $sqlgarhos = $all_model->get_garantieproduit_infos($codprod,$codtypgar);

                            if(!empty($sqlgarhos[0])){
                                $hosprive=$sqlgarhos[0]->tauxpol;
                                $hospub=$sqlgarhos[0]->tauxpub;
                                $hoscomp=$sqlgarhos[0]->tauxcomp;
                            }else{
                                $hosprive=0;
                                $hospub=0;
                                $hoscomp=0;
                            }


                            $codtypgar = 'CHIR';

                            $sqlgarchir = $all_model->get_garantieproduit_infos($codprod,$codtypgar);

                            if(!empty($sqlgarchir[0])){
                                $chirprive=$sqlgarchir[0]->tauxpol;
                                $chirpub=$sqlgarchir[0]->tauxpub;
                                $chircomp=$sqlgarchir[0]->tauxcomp;
                            }else{
                                $chirprive=0;
                                $chirpub=0;
                                $chircomp=0;
                            }


                            $codtypgar = 'MAT';

                            $sqlgarmat = $all_model->get_garantieproduit_infos($codprod,$codtypgar);

                            if(!empty($sqlgarmat[0])){
                                $matprive=$sqlgarmat[0]->tauxpol;
                                $matpub=$sqlgarmat[0]->tauxpub;
                                $matcomp=$sqlgarmat[0]->tauxcomp;
                            }else{
                                $matprive=0;
                                $matpub=0;
                                $matcomp=0;
                            }


                            if(strlen($optiqprive)<=2){
                                $optiqprive=$optiqprive.'%';
                            }

                            if(strlen($optiqpub)<=2){
                                $optiqpub=$optiqpub.'%';
                            }

                            if(strlen($optiqcomp)<=2){
                                $optiqcomp=$optiqcomp.'%';
                            }

                            #DEBUT DE MATERIALISATION DU CONTENU PDF
                            $pdf->AddPage();///ouverture de page

                            #TAUX PRIVE
                            $pdf->SetXY(33,4);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$consprive.' %',0,1);

                            $pdf->SetXY(33,9);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$phaprive.' %',0,1);

                            $pdf->SetXY(33,14.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$examprive.' %',0,1);

                            $pdf->SetXY(33,19.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$dentprive.' %',0,1);

                            $pdf->SetXY(33,25.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol-2);
                            $pdf->Cell(0,10,'PLAFOND',0,1);

                            $pdf->SetXY(33,31.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$hosprive.' %',0,1);

                            $pdf->SetXY(33,37.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$chirprive.' %',0,1);

                            $pdf->SetXY(33,43.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$matprive.' %',0,1);

                            #TAUX PUBLIC
                            $pdf->SetXY(50,4);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$conspub.' %',0,1);

                            $pdf->SetXY(50,9);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$phapub.' %',0,1);

                            $pdf->SetXY(50,14.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$exampub.' %',0,1);

                            $pdf->SetXY(50,19.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$dentpub.' %',0,1);

                            $pdf->SetXY(50,25.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol-2);
                            $pdf->Cell(0,10,'PLAFOND',0,1);

                            $pdf->SetXY(50,31.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$hospub.' %',0,1);

                            $pdf->SetXY(50,37.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$chirpub.' %',0,1);

                            $pdf->SetXY(50,43.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$matpub.' %',0,1);

                            #TAUX COMPLEMENTAIRES
                            $pdf->SetXY(72,4);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$conscomp.' %',0,1);

                            $pdf->SetXY(72,9);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$phacomp.' %',0,1);

                            $pdf->SetXY(72,14.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$examcomp.' %',0,1);

                            $pdf->SetXY(72,19.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$dentcomp.' %',0,1);

                            $pdf->SetXY(72,25.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$optiqcomp,0,1);

                            $pdf->SetXY(72,31.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$hoscomp.' %',0,1);

                            $pdf->SetXY(72,37.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$chircomp.' %',0,1);

                            $pdf->SetXY(72,43.5);
                            $pdf->SetFont('Arial','',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,$matcomp.' %',0,1);

                            $pdf->SetXY(0,2);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->Cell(0,5,'________________________________________________________________________',0,1);

                            #ENTETES
                            $pdf->SetXY(5,1);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,5,'ACTES',0,0);

                            $pdf->SetXY(33,1);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,5,'PRIVE',0,1);

                            $pdf->SetXY(50,1);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,5,'PUBLIC',0,0);

                            $pdf->SetXY(72,1);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,5,'COMPL.',0,0);

                            #LIBELLES ACTES
                            $pdf->SetXY(1,4);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,'CONSULTATION',0,1);

                            $pdf->SetXY(1,9);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,'PHARMACIE',0,1);

                            $pdf->SetXY(1,14.5);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,'EXAMEN',0,1);

                            $pdf->SetXY(1,19.5);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,'DENTISTE',0,1);

                            $pdf->SetXY(1,25.5);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,'OPTIQUE',0,1);

                            $pdf->SetXY(1,31.5);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,'HOSPITALISATION',0,1);

                            $pdf->SetXY(1,37.5);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,'CHIRURGIE',0,1);

                            $pdf->SetXY(1,43.5);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->SetFontSize($tailpol);
                            $pdf->Cell(0,10,'MATERNITE',0,1);

                            $pdf->SetXY(0,44.5);
                            $pdf->SetFont('Arial','B',7);
                            $pdf->Cell(0,10,'________________________________________________________________________',0,1);

                            $pdf->SetY(49);
                            $pdf->SetFont('Arial','B',$tailpol-3);
                            $pdf->Cell(0,10,'Toute utilisation frauduleuse de cette carte sera passible de sanction!',0,1,'C');

                            #FIN DE MATERIALISATION DU CONTENU PDF
                        }
                        break;
                    case 'comp':
                        $pdf = new Fpdf($orientation,$unit,$dimensions,$margin);//on instancie un nouveau PDF

                        $pdf->SetTopMargin($margin);
                        $pdf->SetLeftMargin($margin);
                        $pdf->SetRightMargin($margin);
                        $pdf->SetAutoPageBreak(false, $margin);

                        $pdf->SetFont('Arial','',$tailpol);//Type de police

                        foreach ($donnees as $donnee)
                        {
                            $pdf->AddPage();///ouverture de page
                            $matricule = strtoupper($donnee->matricule);

                            # MARQUER DANS LA BD QUE LA CARTE A ETE IMPRIMEE (carte = 1 et dateditioncarte = date du jour)
                            $dataCarteImprimee = array('dateditioncarte'=>$dateDuJour, 'carte'=>1);
                            Log::info('Mise à jour adherent avant update_ligne', ['matricule' => $matricule, 'data' => $dataCarteImprimee]);
                            $adherent = $all_model->get_fullrow('adherent', 'matricule', $matricule);
                            if ($adherent) {
                                $result = $all_model->update_ligne('adherent', $dataCarteImprimee, 'matricule', $matricule);
                            } elseif (!empty($donnee->numfam) && $all_model->get_fullrow('adherent', 'numfam', $donnee->numfam)) {
                                $result = $all_model->update_ligne('adherent', $dataCarteImprimee, 'numfam', $donnee->numfam);
                            } else {
                                $result = 0;
                            }
                            Log::info('Mise à jour adherent resultat update_ligne', ['matricule' => $matricule, 'numfam' => $donnee->numfam, 'result' => $result]);

                            //$logo_1 = base_url().'resources/assets/images/QR_code.png' ;
                            $logo_1 = config('app.url').'public/imagesogemad/QR_code.png' ;

                            $text_affiche = "Votre carte est utilisable uniquement en pharmacie pour vous et les membres de votre famille bénéficiant de l'assurance. Elle ne doit en aucun cas être prêtée. Pour toutes informations, appelez au +225 01 52 10 81 12." ;

                            setlocale(LC_CTYPE, 'fr_FR.UTF-8');
                            $text_affiche = iconv('UTF-8', 'ISO-8859-1', $text_affiche);

                            $pdf->SetXY(10,30);
                            $pdf->Cell(50,50,"",0,0,'',0,$pdf->Image($logo_1,28,5,32,25));

                            $pdf->SetXY(20,32);
                            $pdf->Cell(0,0,"_____________________________",0,1,'');

                            $pdf->SetFont('Arial','B',9);
                            $pdf->SetXY(1,35);
                            $pdf->SetFontSize(9);
                            $pdf->multiCell(88,5,$text_affiche,0,'L',0,0);

                           /**FIN MATERIALISATION DU CONTENU PDF**/
                        }
                        break;
                    default:
                        # code...
                        break;
                }
            }

            $pdf->Output();
            exit();

        }else{

            $tailpol = 8;
            $orientation = 'L';
            $unit = 'mm';
            $dimensions = array(88, 57);
            $margin = 0 ;
            $pharmacie = "PHARMACIE";
            $slash="/";

            $pdf = new Fpdf($orientation,$unit,$dimensions,$margin);//on instancie un nouveau PDF

            $pdf->SetTopMargin($margin);
            $pdf->SetLeftMargin($margin);
            $pdf->SetRightMargin($margin);
            $pdf->SetAutoPageBreak(false, $margin);

            $pdf->AddPage();///ouverture de page

            $whatermark ="PAS DE DONNEES";
            $pdf->SetXY(2,28);
            $pdf->SetFont('Arial','B',20);
            $pdf->SetTextColor(200,200,200);
            $pdf->Write(5,$whatermark);

            $pdf->Output();
            exit();

        }
    }

    public function impression_badges($critere_affichage,$valeur)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        # Validation des données transmises dans l'url
        $tableau_critere_affichage = ['sogemad', 'commerciaux', 'medecin', 'stagiaire', 'pyramide','joboptique'] ;


        if(in_array($critere_affichage, $tableau_critere_affichage)){
           $critere_affichage =  $critere_affichage;
        }else{
           $critere_affichage =  '';
        }

        $tailpol = 8;
        $orientation = 'P';
        $unit = 'mm';
        $dimensions = array(88, 57);
        $margin = 0 ;
        $whatermark = '';

        $pdf = new Fpdf($orientation,$unit,$dimensions,$margin);//on instancie un nouveau PDF

        $pdf->SetTopMargin($margin);
        $pdf->SetLeftMargin($margin);
        $pdf->SetRightMargin($margin);
        $pdf->SetAutoPageBreak(false, $margin);

        $pdf->AddPage();///ouverture de page

        $logo_1 = config('app.url').'public/imagesogemad/LOGOCARTE.gif' ;
        $logo_3 = config('app.url').'public/imagesogemad/TAMPSIGN.gif' ;

        $requette = 'oui' ;

        switch ($critere_affichage) {
            case 'sogemad':
                if((substr($valeur, 0, 1) == 'S')){
                    $donnees = $all_model->get_table_where('adherent','matricule',$valeur);

                    if(!empty($donnees[0])){
                        $datadh = date_fr($donnees[0]->datadh);
                        $nom=$donnees[0]->nom;
                        $prenoms=$donnees[0]->prenoms;
                        $profes=$donnees[0]->profession;
                        $matprel=$donnees[0]->matprel;

                        # Recherche de l'image de l'assuré
                        $photo = image_assure($donnees[0]->matricule);

                        $whatermark ="S";

                        $posy=25;

                        $hligne=4;

                        $pdf->Image($logo_1,10,1,35,15);
                        $pdf->SetFont('Arial','',$tailpol);
                        $pdf->SetXY(0,19);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->Cell(0,0,"TEL : 27 20 22 09 71 Fax : 27 20 22 09 56",0,1);

                        $pdf->SetXY(1,20);
                        $pdf->Cell(0,0,"__________________________________",0,1,'');

                        $pdf->SetXY(68,40);
                        $pdf->SetFont('Arial','B',4);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->Cell(0,10,"Signature et Cachet de",0,1);

                        $pdf->SetXY(4,57);
                        $pdf->SetFont('Arial','B',200);
                        $pdf->SetTextColor(188,226,239);
                        $pdf->Write(5,$whatermark);

                        $pdf->SetXY(3,23);
                        $pdf->SetFont('Arial','B',10);
                        $pdf->SetTextColor(255,0,0);
                        $pdf->Cell(0,5,'CARTE PROFESSIONNELLE','U',1);

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'NOM :',0,1);

                        $pdf->SetXY(10,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(10,0,100);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$nom,0,1);
                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'PRENOMS :',0,1);

                        $pdf->SetXY(18,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(10,0,100);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$prenoms,0,1);

                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'NATIONALITE :',0,1);

                        $pdf->SetXY(23,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(10,0,100);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'IVOIRIENNE',0,1);

                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'FONCTION :',0,1);

                        $pdf->SetXY(18,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(10,0,100);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$profes,0,1);

                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'MATRICULE :',0,1);

                        $pdf->SetXY(23,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(255,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$matprel,0,1);

                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',6);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->Cell(0,10,'DATE EMBAUCHE : ');

                        $pdf->SetXY(23,$posy);
                        $pdf->SetFont('Arial','B',10.5);
                        $pdf->SetTextColor(255,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$datadh,0,0);

                        $posy+=$hligne;
                        $posy+=$hligne;

                        $pdf->Image($photo,10,$posy,32,30);

                        $posy+=$hligne;
                        $posy+=$hligne;
                        $posy+=$hligne;
                        $pdf->SetXY(20,$posy);

                        $pdf->Cell(0,10,"",0,0,'',0,$pdf->Image($logo_3,30,$posy,25,25));


                    }else{
                        $donnees = [];
                    }
                }else{
                    $donnees = [];
                }

                break;
            case 'commerciaux':
                $donnees = $all_model->get_table_where('commerciaux','codcom',$valeur);

                if(!empty($donnees[0])){
                    $datadh = date_fr($donnees[0]->datecrea);
                    $nom=$donnees[0]->nomcom;
                    $profes= 'AGENT COMMERCIAL';
                    $matprel=$donnees[0]->codcom;
                    $fonction=$donnees[0]->fonction;


                    # Recherche de l'image de l'assuré
                    $photo = image_assure($matprel);

                    $whatermark ="S";

                    $tailpolnom=12;
                    $tailpoltel=8;
                    $posy=25;
                    $hligne=4;

                    $longnom = strlen($nom);

                    $titre = $fonction ;

                    $pdf->Image($logo_1,10,1,35,15);
                    $pdf->SetFont('Arial','',$tailpoltel);
                    $pdf->SetXY(2,19);
                    $pdf->SetTextColor(0,0,0);
                    $pdf->Cell(0,0,"TEL : 27 20 22 09 71/48 Fax : 27 20 22 09 56",0,1);

                    $pdf->SetXY(1,20);
                    $pdf->Cell(0,0,"__________________________________",0,1,'');

                    $pdf->SetXY(68,40);
                    $pdf->SetFont('Arial','B',4);
                    $pdf->SetTextColor(0,0,0);
                    $pdf->Cell(0,10,"Signature et Cachet de",0,1);

                    $pdf->SetXY(4,57);
                    $pdf->SetFont('Arial','B',200);
                    $pdf->SetTextColor(188,226,239);
                    $pdf->Write(5,$whatermark);


                    $pdf->SetXY(2,24);
                    $pdf->SetFont('Arial','B',10);
                    $pdf->SetTextColor(255,0,0);


                    $pdf->Cell(0,5,$titre,'U',1);

                    if($longnom >= 24)
                    {
                        $pdf->SetXY(1,30);
                    }
                    if($longnom <= 18)
                    {
                        $pdf->SetXY(9,30);
                    }
                    if(($longnom > 18)&&($longnom < 24))
                    {
                        $pdf->SetXY(9,30);
                    }


                    $pdf->SetFont('Arial','B',9);
                    $pdf->SetTextColor(10,0,100);
                    if($longnom >= 24)
                    {
                        $pdf->SetFontSize(9);
                    }
                    if($longnom <= 18)
                    {
                        $pdf->SetFontSize(10);
                    }
                    if(($longnom > 18)&&($longnom < 24))
                    {
                        $pdf->SetFontSize(12);
                    }

                    $pdf->Cell(0,10,$nom,0,1);
                    $posy+=$hligne;

                    $posy+=$hligne;
                    $posy+=$hligne;
                    $posy+=$hligne;

                    $pdf->SetXY(5,38);
                    $pdf->SetFont('Arial','B',9);
                    $pdf->SetTextColor(0,0,0);
                    $pdf->SetFontSize($tailpol);
                    $pdf->Cell(0,10,'REFERENCE :',0,1);

                    $pdf->SetXY(30,38);
                    $pdf->SetFont('Arial','B',9);
                    $pdf->SetTextColor(255,0,0);
                    $pdf->SetFontSize($tailpol);
                    $pdf->Cell(0,10,$matprel,0,1);

                    $posy+=$hligne;

                    $pdf->SetXY(5,45);
                    $pdf->SetFont('Arial','B',6);
                    $pdf->SetTextColor(0,0,0);
                    $pdf->SetFontSize($tailpol);
                    $pdf->Cell(0,10,'DATE ENTREE : ');

                    $pdf->SetXY(32,45);
                    $pdf->SetFont('Arial','B',10.5);
                    $pdf->SetTextColor(255,0,0);
                    $pdf->SetFontSize($tailpol);
                    $pdf->Cell(0,10,$datadh,0,0);

                    $posy+=$hligne;
                    $posy+=$hligne;

                    $pdf->Image($photo,10,$posy,32,30);

                    $posy+=$hligne;
                    $posy+=$hligne;
                    $posy+=$hligne;
                    $pdf->SetXY(20,$posy);


                }else{
                    $donnees = [];
                }
                break;
            case 'medecin':
                $posy=25;
                $hligne=4;

                $pdf->Image($logo_1,10,1,35,15);
                $pdf->SetFont('Arial','',$tailpol);
                $pdf->SetXY(1,19);
                $pdf->SetTextColor(0,0,0);
                $pdf->Cell(0,0,"TEL : 27 20 22 09 71/48 Fax : 27 20 22 09 56",0,1);

                $pdf->SetXY(3,20);
                $pdf->Cell(0,0,"__________________________________________",0,1,'');

                $pdf->SetXY(68,40);
                $pdf->SetFont('Arial','B',4);
                $pdf->SetTextColor(0,0,0);
                $pdf->Cell(0,10,"Signature et Cachet de",0,1);

                $pdf->SetXY(4,57);
                $pdf->SetFont('Arial','B',200);
                $pdf->SetTextColor(188,226,239);
                $pdf->Write(5,$whatermark);

                $pdf->SetXY(3,23);
                $pdf->SetFont('Arial','B',10);
                $pdf->SetTextColor(255,0,0);
                $pdf->Cell(0,5,'CARTE PROFESSIONNELLE','U',1);


                $pdf->SetXY(3,35);
                $pdf->SetFont('Arial','B',14);
                $pdf->SetTextColor(0,0,0);
                $pdf->SetFont('Arial','B',14);
                $pdf->Cell(0,10,'MEDECIN SOGEMAD',0,1,2);
                $pdf->SetXY(17,45);
                $pdf->SetFont('Arial','I',12);
                $pdf->Cell(0,4,'---------------',0,1);
                $pdf->SetFont('Arial','I',9.5);
                $pdf->SetXY(0,50);
                $pdf->Cell(0,15,$valeur,0,1);

                $requette = 'non' ;

                break;
            case 'stagiaire':

                if((is_numeric($valeur))){
                    $posy=25;
                    $hligne=4;

                    $pdf->Image($logo_1,10,1,35,15);
                    $pdf->SetFont('Arial','',$tailpol);
                    $pdf->SetXY(1,19);
                    $pdf->SetTextColor(0,0,0);
                    $pdf->Cell(0,0,"TEL : 27 20 22 09 71/48 Fax : 27 20 22 09 56",0,1);

                    $pdf->SetXY(3,20);
                    $pdf->Cell(0,0,"__________________________________________",0,1,'');

                    $pdf->SetXY(68,40);
                    $pdf->SetFont('Arial','B',4);
                    $pdf->SetTextColor(0,0,0);
                    $pdf->Cell(0,10,"Signature et Cachet de",0,1);

                    $pdf->SetXY(4,57);
                    $pdf->SetFont('Arial','B',200);
                    $pdf->SetTextColor(188,226,239);
                    $pdf->Write(5,$whatermark);


                    $pdf->SetXY(3,45);
                    $pdf->SetFont('Arial','B',15);
                    $pdf->SetTextColor(0,0,0);

                    $pdf->Cell(0,10,'AGENT SOGEMAD',0,1);
                    $pdf->SetXY(15,55);
                    $pdf->SetFont('Arial','B',20);
                    $pdf->SetTextColor(0,0,0);
                    $pdf->Cell(0,10,'00'.$valeur,0,1);

                    $requette = 'non' ;

                }else{
                    $donnees = [];
                }
                break;
            case 'pyramide':
                if((substr($valeur, 0, 1) == 'S')){
                    $donnees = $all_model->get_table_where('adherent','matricule',$valeur);

                    $logo_1 = config('app.url').'public/uploads/imagesogemad/asmp.png' ;
                    $logo_3 = config('app.url').'public/uploads/imagesogemad/signature_pyramide.png' ;

                    if(!empty($donnees[0])){
                        $datadh = date_fr($donnees[0]->datadh);
                        $nom=$donnees[0]->nom;
                        $prenoms=$donnees[0]->prenoms;
                        $profes=$donnees[0]->profession;
                        $matprel=$donnees[0]->matprel;

                        # Recherche de l'image de l'assuré
                        $photo = image_assure($donnees[0]->matricule);

                        $whatermark ="P";

                        $posy=25;

                        $hligne=4;

                        $pdf->Image($logo_1,10,1,35,15);
                        $pdf->SetFont('Arial','',$tailpol);
                        $pdf->SetXY(2,19);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->Cell(0,0,"CEL : 01 01 01 63 43 / 01 72 97 25 03",0,1);

                        $pdf->SetXY(1,20);
                        $pdf->Cell(0,0,"__________________________________",0,1,'');

                        $pdf->SetXY(68,40);
                        $pdf->SetFont('Arial','B',4);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->Cell(0,10,"Signature et Cachet de",0,1);

                        $pdf->SetXY(4,57);
                        $pdf->SetFont('Arial','B',200);
                        $pdf->SetTextColor(188,226,239);
                        $pdf->Write(5,$whatermark);



                        $pdf->SetXY(3,23);
                        $pdf->SetFont('Arial','B',10);
                        $pdf->SetTextColor(255,0,0);
                        $pdf->Cell(0,5,'CARTE PROFESSIONNELLE','U',1);



                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'NOM :',0,1);

                        $pdf->SetXY(10,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(10,0,100);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$nom,0,1);
                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'PRENOMS :',0,1);

                        $pdf->SetXY(18,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(10,0,100);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$prenoms,0,1);

                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'NATIONALITE :',0,1);

                        $pdf->SetXY(23,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(10,0,100);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'IVOIRIENNE',0,1);

                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'FONCTION :',0,1);

                        $pdf->SetXY(18,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(10,0,100);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$profes,0,1);

                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'MATRICULE :',0,1);

                        $pdf->SetXY(23,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(255,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$matprel,0,1);

                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',6);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->Cell(0,10,'DATE EMBAUCHE : ');

                        $pdf->SetXY(23,$posy);
                        $pdf->SetFont('Arial','B',10.5);
                        $pdf->SetTextColor(255,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$datadh,0,0);

                        $posy+=$hligne;
                        $posy+=$hligne;

                        $pdf->Image($photo,10,$posy,32,30);

                        $posy+=$hligne;
                        $posy+=$hligne;
                        $posy+=$hligne;
                        $pdf->SetXY(20,$posy);

                        $pdf->Cell(0,10,"",0,0,'',0,$pdf->Image($logo_3,30,$posy,25,25));
                    }else{
                        $donnees = [];
                    }

                }else{
                    $donnees = [];
                }

                break;
            case 'joboptique':
                if((substr($valeur, 0, 1) == 'S')){
                    $donnees = $all_model->get_table_where('adherent','matricule',$valeur);

                    $logo_1 = config('app.url').'public/uploads/imagesogemad/joboptique.png' ;
                    $logo_3 = config('app.url').'public/uploads/imagesogemad/signature_job.png' ;

                    if(!empty($donnees[0])){
                        $datadh = date_fr($donnees[0]->datadh);
                        $nom=$donnees[0]->nom;
                        $prenoms=$donnees[0]->prenoms;
                        $profes=$donnees[0]->profession;
                        $matprel=$donnees[0]->matprel;

                        # Recherche de l'image de l'assuré
                        $photo = image_assure($donnees[0]->matricule);

                        $whatermark ="P";

                        $posy=25;

                        $hligne=4;

                        $pdf->Image($logo_1,10,1,35,15);
                        $pdf->SetFont('Arial','',$tailpol);
                        $pdf->SetXY(2,19);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->Cell(0,0,"CEL : 01 01 01 63 43 / 27 20 23 05 58",0,1);

                        $pdf->SetXY(1,20);
                        $pdf->Cell(0,0,"__________________________________",0,1,'');

                        $pdf->SetXY(68,40);
                        $pdf->SetFont('Arial','B',4);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->Cell(0,10,"Signature et Cachet de",0,1);

                        $pdf->SetXY(4,57);
                        $pdf->SetFont('Arial','B',200);
                        $pdf->SetTextColor(188,226,239);
                        $pdf->Write(5,$whatermark);

                        $pdf->SetXY(3,23);
                        $pdf->SetFont('Arial','B',10);
                        $pdf->SetTextColor(255,0,0);
                        $pdf->Cell(0,5,'CARTE PROFESSIONNELLE','U',1);

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'NOM :',0,1);

                        $pdf->SetXY(10,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(10,0,100);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$nom,0,1);
                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'PRENOMS :',0,1);

                        $pdf->SetXY(18,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(10,0,100);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$prenoms,0,1);

                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'NATIONALITE :',0,1);

                        $pdf->SetXY(23,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(10,0,100);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'IVOIRIENNE',0,1);

                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'FONCTION :',0,1);

                        $pdf->SetXY(18,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(10,0,100);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$profes,0,1);

                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,'MATRICULE :',0,1);

                        $pdf->SetXY(23,$posy);
                        $pdf->SetFont('Arial','B',9);
                        $pdf->SetTextColor(255,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$matprel,0,1);

                        $posy+=$hligne;

                        $pdf->SetXY(1,$posy);
                        $pdf->SetFont('Arial','B',6);
                        $pdf->SetTextColor(0,0,0);
                        $pdf->Cell(0,10,'DATE EMBAUCHE : ');

                        $pdf->SetXY(23,$posy);
                        $pdf->SetFont('Arial','B',10.5);
                        $pdf->SetTextColor(255,0,0);
                        $pdf->SetFontSize($tailpol);
                        $pdf->Cell(0,10,$datadh,0,0);

                        $posy+=$hligne;
                        $posy+=$hligne;

                        $pdf->Image($photo,10,$posy,32,30);

                        $posy+=$hligne;
                        $posy+=$hligne;
                        $posy+=$hligne;
                        $pdf->SetXY(20,$posy);

                        $pdf->Cell(0,10,"",0,0,'',0,$pdf->Image($logo_3,30,$posy,25,25));

                    }else{
                        $donnees = [];
                    }

                }else{
                    $donnees = [];
                }
                break;
            default:
                $donnees = [];
                break;
        }

        if((empty($donnees)) && ($requette == 'oui')){
            $whatermark ="PAS DE DONNEES";
            $pdf->SetXY(2,28);
            $pdf->SetFont('Arial','B',16);
            $pdf->SetTextColor(200,200,200);
            $pdf->Write(5,$whatermark);
        }

        $pdf->Output();
        exit();
    }

    public function impression_cartes_moderne(Request $request, $critere_affichage, $choix_type_de_carte, $choix_type_affichage, $option_debut, $option_fin, $critere_validite, $afficher_taux, $option_validite_debut, $option_validite_fin)
    {
        $all_model = new All_model();

        # Validation identique à impression_cartes
        $tableau_critere_affichage = ['par_matricule', 'par_police', 'par_produit', 'par_famille', 'par_carte'];
        $tableau_critere_validite  = ['fin_contrat', 'forcer_date'];
        $tableau_choix_type_de_carte = ['base', 'comp'];

        if (!in_array($critere_affichage, $tableau_critere_affichage))  { $critere_affichage = ''; }
        if (!in_array($critere_validite,  $tableau_critere_validite))   { $critere_affichage = ''; }
        if (!in_array($choix_type_de_carte, $tableau_choix_type_de_carte)) { $critere_affichage = ''; }

        if ($critere_validite == 'forcer_date') {
            if (!($option_validite_debut != 'vide' && validateDate($option_validite_debut, 'Y-m-d'))) { $critere_affichage = ''; }
            if (!($option_validite_fin   != 'vide' && validateDate($option_validite_fin,   'Y-m-d'))) { $critere_affichage = ''; }
        }

        if (!in_array((int)$afficher_taux, [0, 1])) { $critere_affichage = ''; }

        # Récupération des données selon le critère
        $donnees = [];
        switch ($critere_affichage) {
            case 'par_matricule':
                if (substr($option_debut, 0, 1) == 'S' && substr($option_fin, 0, 1) == 'S') {
                    $donnees = $all_model->get_infos_cartes($critere_affichage, $choix_type_affichage, ['matricule_debut' => strtoupper($option_debut), 'matricule_fin' => strtoupper($option_fin)], $choix_type_de_carte);
                }
                break;
            case 'par_police':
                if (substr($option_debut, 0, 1) == 'S' && $option_fin == 'vide') {
                    $donnees = $all_model->get_infos_cartes($critere_affichage, $choix_type_affichage, ['police' => $option_debut], $choix_type_de_carte);
                }
                break;
            case 'par_produit':
                if ($option_fin == 'vide') {
                    $donnees = $all_model->get_infos_cartes($critere_affichage, $choix_type_affichage, ['produit' => $option_debut], $choix_type_de_carte);
                }
                break;
            case 'par_famille':
                if (is_numeric($option_debut) && is_numeric($option_fin)) {
                    $donnees = $all_model->get_infos_cartes($critere_affichage, $choix_type_affichage, ['famille_debut' => $option_debut, 'famille_fin' => $option_fin], $choix_type_de_carte);
                }
                break;
            case 'par_carte':
                if (is_numeric($option_debut) && is_numeric($option_fin)) {
                    $donnees = $all_model->get_infos_cartes($critere_affichage, $choix_type_affichage, ['carte_debut' => $option_debut, 'carte_fin' => $option_fin], $choix_type_de_carte);
                }
                break;
        }
        
        $donnees = $this->filtrerCartesSelectionnees($request, $donnees);

        if ($critere_affichage === 'par_famille' && $choix_type_de_carte === 'comp' && $choix_type_affichage === 'impression_recto') {
            $donnees = array_values(array_filter($donnees, function ($donnee) {
                return in_array((int) ($donnee->codefiliation ?? 0), [1, 2], true);
            }));
        }

        // Masquer les cartes deja editees uniquement lors de l'impression du recto.
        if ($choix_type_affichage === 'impression_recto' && !empty($donnees) && is_array($donnees)) {
            $donnees = array_values(array_filter($donnees, function ($donnee) {
                return (int) ($donnee->carte ?? 0) !== 1;
            }));
        }

        # Construction du tableau de cartes pour la vue
        $cartes = [];
        foreach ($donnees as $donnee) {
            $matricule = strtoupper(trim($donnee->matricule));
            $numfam = trim($donnee->numfam ?? '');
            $numcart = trim($donnee->numcart ?? '');
            $codprod   = $donnee->codprod;


            # Capturer l'état original de 'carte' avant la mise à jour
            $carteAlreadyPrinted = (int) ($donnee->carte ?? 0);
            $datEditionAnterieure = $donnee->dateditioncarte ?? null;

            # Marquer la carte imprimée / visualisée
            $dataCarteImprimee = ['dateditioncarte' => date('Y-m-d'), 'carte' => 1, 'aediter' => 0];
            $adherent = $all_model->get_fullrow('adherent', 'matricule', $matricule);
            if ($adherent) {
                $all_model->update_ligne('adherent', $dataCarteImprimee, 'matricule', $matricule);
            } elseif (!empty($numfam) && $all_model->get_fullrow('adherent', 'numfam', $numfam)) {
                $all_model->update_ligne('adherent', $dataCarteImprimee, 'numfam', $numfam);
            } elseif (!empty($numcart) && $all_model->get_fullrow('adherent', 'numcart', $numcart)) {
                $all_model->update_ligne('adherent', $dataCarteImprimee, 'numcart', $numcart);
            }

            # Validité
            if ($critere_validite == 'fin_contrat') {
                $validite_debut = date_fr($donnee->dateincorp ?? date('Y-m-d'));
                $validite_fin   = 'Fin Contrat';
            } elseif ($critere_validite == 'forcer_date') {
                $validite_debut = date_fr($option_validite_debut);
                $validite_fin   = date_fr($option_validite_fin);
            } else {
                $validite_debut = '';
                $validite_fin   = '';
            }

            # Produit de couverture (meme logique que l'impression PDF historique)
            $sqlniv = $all_model->get_niveau_infos($codprod);
            $libprod = $sqlniv[0]->libniv ?? 'MOYENNE';
            $libprod = strtoupper(trim((string) $libprod));

            # Taux (meme logique que impression_cartes: PHA puis CONS)
            $taux = 0;
            $codtypgar = 'PHA';
            $sqlgaran = $all_model->get_garantieproduit_infos($codprod, $codtypgar);
            $phapub = $sqlgaran[0]->tauxpub ?? 0;
            $phapol = $sqlgaran[0]->tauxpol ?? 0;
            $phaComp = $sqlgaran[0]->tauxcomp ?? 0;

            // Sur la carte complementaire historique, si tauxcomp = 0 on reprend tauxpol.
            if ((float) $phaComp === 0.0) {
                $phaComp = $phapol;
            }

            $codtypgar = 'CONS';
            $sqlgarantie = $all_model->get_garantieproduit_infos($codprod, $codtypgar);
            if (!empty($sqlgarantie[0])) {
                $consprive = $sqlgarantie[0]->tauxpol ?? 0;
                $conspub = $sqlgarantie[0]->tauxpub ?? 0;
            } else {
                $consprive = 0;
                $conspub = 0;
            }

            if ((($consprive == 0) || $consprive === null) && ((($conspub) == 0) || $conspub === null)) {
                $taux = $phapub;
            } elseif ((($consprive == 0) || $consprive === null) && ($conspub != 0)) {
                $taux = $conspub;
            } else {
                $taux = $consprive;
            }

            $numcli = (int) ($donnee->numcli ?? 0);
            if (in_array($numcli, [99, 170, 173, 191], true) && $libprod === 'MOYENNE') {
                $libprod = 'PRESTIGE';
            }

            $tauxAffiche = $taux;
            if ($afficher_taux == 0) {
                $tauxAffiche = '';
            }

            $couvertureBadge = $libprod;
            if ($taux !== '' && $taux !== null) {
                $tauxValeur = is_numeric($taux)
                    ? (float) $taux
                    : (float) str_replace(',', '.', preg_replace('/[^0-9,.-]/', '', (string) $taux));

                if ($tauxValeur > 0) {
                    $tauxTexte = rtrim(rtrim(number_format($tauxValeur, 2, '.', ''), '0'), '.');
                    $couvertureBadge = $libprod . ' : ' . $tauxTexte . '%';
                }
            }

            # Adhérent principal
            $sqladher = $all_model->get_adherent_infos($donnee->numfam);
            $nomadher = $sqladher[0]->nomassure ?? '';

            $cartes[] = [
                'matricule'      => $matricule,
                'num_carte'      => $donnee->numfam ?? '',
                'nom'            => $donnee->nom ?? '',
                'prenoms'        => $donnee->prenoms ?? '',
                'societe'        => $donnee->nomcli ?? '',
                'beneficiaire'   => $donnee->nomassure ?? '',
                'adherent'       => $nomadher,
                'adhesion'       => date_fr($donnee->dateincorp),
                'validite_debut' => $validite_debut,
                'validite_fin'   => $validite_fin,
                'date_naissance' => date_fr($donnee->datenais),
                'taux'           => $tauxAffiche,
                'taux_comp'      => $phaComp,
                'produit'        => $libprod,
                'couverture_badge' => $couvertureBadge,
                'photo'          => photo_assure($matricule),
                'carte_already_printed' => $carteAlreadyPrinted,
                'date_edition_anterieure' => $datEditionAnterieure ? date_fr($datEditionAnterieure) : null,
            ];
        }

        return view('ajax._siege.gestion_cartes.carte_moderne_recto', compact('cartes', 'choix_type_de_carte'));
    }

    public function impression_cartes_moderne_verso(Request $request, $critere_affichage, $choix_type_de_carte, $option_debut, $option_fin, $critere_validite, $option_validite_debut, $option_validite_fin)
    {
        $all_model = new All_model();

        # Validation des entrées
        $tableau_critere_affichage   = ['par_matricule', 'par_police', 'par_produit', 'par_famille', 'par_carte'];
        $tableau_critere_validite    = ['fin_contrat', 'forcer_date'];
        $tableau_choix_type_de_carte = ['base', 'comp'];

        if (!in_array($critere_affichage,    $tableau_critere_affichage))   { $critere_affichage = ''; }
        if (!in_array($critere_validite,     $tableau_critere_validite))    { $critere_affichage = ''; }
        if (!in_array($choix_type_de_carte,  $tableau_choix_type_de_carte)) { $critere_affichage = ''; }

        if ($critere_validite == 'forcer_date') {
            if (!($option_validite_debut != 'vide' && validateDate($option_validite_debut, 'Y-m-d'))) { $critere_affichage = ''; }
            if (!($option_validite_fin   != 'vide' && validateDate($option_validite_fin,   'Y-m-d'))) { $critere_affichage = ''; }
        }

        $choix_type_affichage = 'impression_verso';

        # Récupération des données
        $donnees = [];
        switch ($critere_affichage) {
            case 'par_matricule':
                if (substr($option_debut, 0, 1) == 'S' && substr($option_fin, 0, 1) == 'S') {
                    $donnees = $all_model->get_infos_cartes($critere_affichage, $choix_type_affichage, ['matricule_debut' => strtoupper($option_debut), 'matricule_fin' => strtoupper($option_fin)], $choix_type_de_carte);
                }
                break;
            case 'par_police':
                if (substr($option_debut, 0, 1) == 'S' && $option_fin == 'vide') {
                    $donnees = $all_model->get_infos_cartes($critere_affichage, $choix_type_affichage, ['police' => $option_debut], $choix_type_de_carte);
                }
                break;
            case 'par_produit':
                if ($option_fin == 'vide') {
                    $donnees = $all_model->get_infos_cartes($critere_affichage, $choix_type_affichage, ['produit' => $option_debut], $choix_type_de_carte);
                }
                break;
            case 'par_famille':
                if (is_numeric($option_debut) && is_numeric($option_fin)) {
                    $donnees = $all_model->get_infos_cartes($critere_affichage, $choix_type_affichage, ['famille_debut' => $option_debut, 'famille_fin' => $option_fin], $choix_type_de_carte);
                }
                break;
            case 'par_carte':
                if (is_numeric($option_debut) && is_numeric($option_fin)) {
                    $donnees = $all_model->get_infos_cartes($critere_affichage, $choix_type_affichage, ['carte_debut' => $option_debut, 'carte_fin' => $option_fin], $choix_type_de_carte);
                }
                break;
        }
            $donnees = $this->filtrerCartesSelectionnees($request, $donnees);


        # Construction du tableau de cartes avec garanties
        $cartes = [];
        foreach ($donnees as $donnee) {
            $matricule = strtoupper(trim($donnee->matricule));
            $numfam = trim($donnee->numfam ?? '');
            $numcart = trim($donnee->numcart ?? '');
            $codprod   = $donnee->codprod;

            # Marquer la carte imprimée / visualisée
            $dataCarteImprimee = ['dateditioncarte' => date('Y-m-d'), 'carte' => 1, 'aediter' => 0];
            $adherent = $all_model->get_fullrow('adherent', 'matricule', $matricule);
            if ($adherent) {
                $all_model->update_ligne('adherent', $dataCarteImprimee, 'matricule', $matricule);
            } elseif (!empty($numfam) && $all_model->get_fullrow('adherent', 'numfam', $numfam)) {
                $all_model->update_ligne('adherent', $dataCarteImprimee, 'numfam', $numfam);
            } elseif (!empty($numcart) && $all_model->get_fullrow('adherent', 'numcart', $numcart)) {
                $all_model->update_ligne('adherent', $dataCarteImprimee, 'numcart', $numcart);
            }

            # Récupération de tous les taux par type de garantie
            $typesGarantie = ['CONS', 'PHA', 'EXAM', 'DENT', 'OPTIQ', 'HOS', 'CHIR', 'MAT'];
            $garanties = [];
            foreach ($typesGarantie as $type) {
                $sqlgar = $all_model->get_garantieproduit_infos($codprod, $type);
                $garanties[$type] = [
                    'prive' => $sqlgar[0]->tauxpol  ?? 0,
                    'pub'   => $sqlgar[0]->tauxpub  ?? 0,
                    'comp'  => $sqlgar[0]->tauxcomp ?? 0,
                ];
            }

            $cartes[] = [
                'matricule' => $matricule,
                'garanties' => $garanties,
            ];
        }

        return view('ajax._siege.gestion_cartes.carte_moderne_verso', compact('cartes', 'choix_type_de_carte'));
    }

    public function afficher_cartes_a_remettre(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $option = $req->input('option');
        $valeur_debut = $req->input('valeur_debut');
        $valeur_fin = $req->input('valeur_fin');
        $page_data['bandeau'] = "Remise de cartes";
        $page_data['donnees'] = [];
        $donnees = [];

        switch ($option) {
            case 'par_famille':
                $critere_affichage = 'par_famille';
                $famille_debut = $valeur_debut;
                $famille_fin = $valeur_fin;
                $donnees = $all_model->get_infos_cartes_a_remettre($critere_affichage,['famille_debut' => $famille_debut,'famille_fin' => $famille_fin]);
                break;
            case 'par_police':
                $critere_affichage = 'par_police';
                $police = $valeur_debut;
                $donnees = $all_model->get_infos_cartes_a_remettre($critere_affichage,['police' => $police]);
                break;
            case 'par_produit':
                $critere_affichage = 'par_produit';
                $produit = $valeur_debut;
                $donnees = $all_model->get_infos_cartes_a_remettre($critere_affichage,['produit' => $produit]);
                break;
            case 'par_carte':
                $critere_affichage = 'par_carte';
                $carte_debut = $valeur_debut;
                $carte_fin = $valeur_fin;
                $donnees = $all_model->get_infos_cartes_a_remettre($critere_affichage,['carte_debut' => $carte_debut,'carte_fin' => $carte_fin]);
                break;
            case 'par_matricule':
                $critere_affichage = 'par_matricule';
                $matricule_debut = $valeur_debut;
                $matricule_fin = $valeur_fin;
                $donnees = $all_model->get_infos_cartes_a_remettre($critere_affichage,['matricule_debut' => $matricule_debut,'matricule_fin' => $matricule_fin]);
                break;
            default:
                # code...
                break;
        }

        // Masquer les cartes deja editees (carte = 1)
        if (!empty($donnees) && is_array($donnees)) {
            $donnees = array_values(array_filter($donnees, function ($donnee) {
                return (int) ($donnee->carte ?? 0) !== 1;
            }));
        }

        $page_data['donnees'] = $donnees;

        return view('ajax/_siege/gestion_cartes/liste_cartes_a_remettre', $page_data);
    }

    public function valider_remise_cartes(Request $req)
    {
        $all_model = new All_model();
        $admin_model = new admin_model();

        $table = "adherent";


        $matriculesSelectionnes = explode(",", $req->input('matriculesSelectionnes'));
        $data = array('dateremisecarte' => date('Y-m-d'));

        for($i=0; $i < count($matriculesSelectionnes); $i++){
            $matricule = $matriculesSelectionnes[$i];

            $all_model->update_ligne($table, $data, 'matricule', $matricule);
        }



        $status = 'success';
        if($i > 1){
            $message = "La remise des cartes sélectionnées a été effectuée avec succès.";
        }else{
            $message = "La remise de la carte sélectionnée a été effectuée avec succès.";
        }

        echo '<input class="form-control" type="hidden" value="'.$message.'" id="message" >
             <input class="form-control" type="hidden" value="'.$status.'" id="status" >';
            exit();

    }

    /**
     * Affiche l'état des cartes des adhérents dans un tableau.
     */
    public function etatCartesAdherents()
    {
        $all_model = new \App\Models\All_model();
        // On suppose que le champ 'prenoms' existe, sinon à adapter
        $adherents = $all_model->get_table('adherent');
        return view('ajax._siege.gestion_cartes.etat_cartes_adherents', compact('adherents'));
    }

    /**
     * Récupère les cartes éditées du jour actuel
     */
    public function getCartesEditeesDuJour()
    {
        $all_model = new All_model();
        $cartes_du_jour = $all_model->get_cartes_editees_du_jour();

        return response()->json([
            'success' => true,
            'data' => $cartes_du_jour,
            'count' => count($cartes_du_jour),
            'date_aujourd_hui' => date('Y-m-d')
        ]);
    }
}
