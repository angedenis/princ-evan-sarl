@php use Illuminate\Support\Facades\Session; @endphp
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive" style="max-height: 500px;">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Type Enre</th>
                        <th>Num Seq</th>
                        <th>Date Exe</th>
                        <th>Code Banque</th>
                        <th>Code Guichet</th>
                        <th>N. Compte</th>
                        <th>Clé</th>
                        <th>Destinataire/Opération</th>
                        <th>Banque</th>
                        <th>Libellé de l'Opération</th>
                        <th>Matricule</th>
                        <th>Montant</th>
                    </tr>
                </thead>
                <tbody>

                <?php

                $date = $dateExecution;
                $d = $date;
                $dateremise = $dateRemise;

                $codbanq = $infos_banque[0]->codbanq;
                $libbanq = $infos_banque[0]->libbanq;
                $codguich = $infos_banque[0]->codguich;
                $compte = $infos_banque[0]->compte;
                $cle = $infos_banque[0]->cle;
                $refbanq = $infos_banque[0]->refbanq;
                $libcourt = $infos_banque[0]->libcourt;

                $partiedate = explode("-", $date);
                $annee = $partiedate[0];
                $mois = $partiedate[1];
                $jour = $partiedate[2];
                $finannee = str_split($annee, 2);
                $datex=$jour.$mois.$finannee[1];// date sous forme JJMMAA

                $partiedate = explode("-", $dateremise);
                $annee = $partiedate[0];
                $mois = $partiedate[1];
                $jour = $partiedate[2];
                $finannee = str_split($annee, 2);
                $datrem=$jour.$mois.$finannee[1];// date sous forme JJMMAA

                #var_dump($finannee);exit;

                $variable ="";
                $tableau="";

                $var ="";
                $somcptes=0.0;
                $somontants=0;
                $i=0;
                $montantTotal = 0;

                switch($codbanq)
                {
                    case 7:
                            $variable ="03100001".$datrem.$refbanq.$codguich.$compte.$cle." ".str_pad("0",7,"0",STR_PAD_RIGHT).str_pad("SOGEMAD-CA",24," ",STR_PAD_RIGHT)."00652  \t\n";
                    break;
                    default :
                    $variable ="03100001".$datrem.$refbanq.$codguich.$compte.$cle.str_pad("SOGEMAD-CA",24," ",STR_PAD_RIGHT)."00652  ".$datex."\t\n";
                }

                foreach($donnees_prelevement_aller as $value){
                $g=$i+2;

                if ($g  <=  9)
                {
                    $var="0000".$g;
                }
                else
                if ($g <= 99 )
                {
                    $var="000".$g;
                }
                else
                if ($g <= 999 )
                {
                    $var="00".$g;
                }
                else
                if ($g <= 9999)
                {
                    $var="0".$g;
                }
                else
                if ($g <= 99999 )
                {
                    $var=$g;
                }

                switch ($codbanq) {
                                /*POUR AFFICHER LES PRELEVEMENTS DE BACI*/
                            case 3:
                            $arr2 = str_split($value->codbanq, 1);
                                $debut=$arr2[0];
                            $codbanq1='00'.$debut;
                                $matric=$value->matricule;
                                $nomcli=$value->nomassure;
                                $codguich=$value->codguich;
                                $numcompt=substr($value->numcptbanq,0,10).$value->clerib;
                                $cle=$value->clerib;
                                $montant=$value->primeprelve;
                                $libcourt=$value->libcourt;

                                //variable contient les element du tableau qui seront dans le fichier txt

                                $variable .= "03";
                                $variable .= "2";
                                $variable .= $var;
                                $variable .= $datex;
                                $variable .= $refbanq;
                                $variable .= str_pad(substr($codguich, 0, 5), 5, " ", STR_PAD_RIGHT);
                                //$variable .= str_pad(substr($numcompt, 0, 3), 5, "0", STR_PAD_LEFT);
                                $variable .= substr($numcompt, 0, 10);
                                //$variable .= str_pad(substr($cle, 0, 2), 2, "0", STR_PAD_LEFT);
                                $variable .= $cle;
                                //$variable .= str_pad("", 1, " ", STR_PAD_LEFT);
                                $variable .= str_pad(substr($nomcli, 0, 24), 24, " ", STR_PAD_RIGHT);
                                $variable .= str_pad(substr($libcourt, 0, 16), 17, " ", STR_PAD_RIGHT);
                                $variable .= str_pad("PREL SOGEMAD",14," ",STR_PAD_RIGHT);
                                $variable .= str_pad($matric,16," ",STR_PAD_RIGHT);
                                $variable .= str_pad($montant, 12, "0", STR_PAD_LEFT)."\n";
                                $somcptes=$somcptes+$numcompt;
                                //echo substr($numcompt.$cle,0,11) ;
                                //exit;
                                $somontants=$somontants+intval($montant);
                            break;




                            case 4: /*POUR AFFICHER LES PRELEVEMENTS DE SGBCI*/

                                $arr2 = str_split($value->codbanq, 1);
                                $debut=$arr2[0];
                                $arr3 = str_split($value->codguich, 3);
                                $debut1=$arr3[0];
                                $codbanq1='00'.$debut;
                                $codguich='00'.$debut1;
                                $matric=$value->matricule;
                                $nomcli=$value->nomassure;
                                $numcompt=substr($value->numcptbanq,0,11);
                                $cle=$value->clerib;
                                $montant=$value->primeprelve;
                                $libcourt=$value->libcourt;

                                //variable contient les element du tableau qui seront dans le fichier txt
                                $variable .= "03";
                                $variable .= "2";
                                $variable .= $var;
                                $variable .= $datex;
                                $variable .= $refbanq;
                                //$variable .= str_pad(substr($codguich, 0, 5), 5, " ", STR_PAD_RIGHT);
                                $variable .= str_pad(substr($numcompt, 0, 3), 5, "0", STR_PAD_LEFT);
                                $variable .= str_pad($numcompt, 11, " ", STR_PAD_RIGHT);
                                //$variable .= str_pad(substr($cle,0,1),1, " ", STR_PAD_RIGHT);
                                //$variable .= str_pad("", 1, " ", STR_PAD_LEFT);
                                $variable .= str_pad(substr($nomcli, 0, 24), 24, " ", STR_PAD_RIGHT);
                                $variable .= str_pad(substr($libcourt, 0, 16), 17, " ", STR_PAD_RIGHT);
                                $variable .= str_pad("PREL SOGEMAD",14," ",STR_PAD_RIGHT);
                                $variable .= str_pad($matric,16," ",STR_PAD_RIGHT);
                                $variable .= str_pad($montant, 12, "0", STR_PAD_LEFT)."\n";
                                $somcptes=$somcptes+ substr($numcompt,0,11);
                                $somontants=$somontants+intval($montant);


                            break;
                                /*POUR AFFICHER LES PRELEVEMENTS DE ECOBANK*/
                            case 7:

                                $arr2 = str_split($value->codbanq, 1);
                                $debut=$arr2[0];
                                $codbanq1='00'.$debut;
                                $numcompt=$value->numcptbanq.$value->clerib;
                                $cle=$value->clerib;
                                $montant=$value->primeprelve;
                                $matric=$value->matricule;
                                $nomcli=$value->nomassure;
                                $codguich=$value->codguich;
                                $libcourt=$value->libcourt;

                                //variable contient les element du tableau qui seront dans le fichier txt

                                $variable .= "03";
                                $variable .= "2";
                                $variable .= $var;
                                $variable .= $datex;
                                $variable .= $refbanq;
                                $variable .= str_pad(substr($codguich, 0, 5), 5, " ", STR_PAD_RIGHT);
                                //$variable .= str_pad(substr($numcompt, 0, 3), 5, "0", STR_PAD_LEFT);
                                $variable .= str_pad(substr($numcompt, 0, 12), 12, " ", STR_PAD_RIGHT);
                                $variable .= str_pad(substr($cle, 0, 2), 2, "0", STR_PAD_LEFT);
                                $variable .= str_pad("0", 7, "0", STR_PAD_RIGHT);
                                $variable .= str_pad(substr($nomcli, 0, 24), 24, " ", STR_PAD_RIGHT);
                                $variable .= str_pad(substr($libcourt, 0, 16), 17, " ", STR_PAD_RIGHT);
                                $variable .= str_pad("PREL SOGEMAD",13," ",STR_PAD_RIGHT);
                                $variable .= str_pad($matric,16," ",STR_PAD_RIGHT);
                                $variable .= str_pad($montant, 12, "0", STR_PAD_LEFT)."\n";
                                $somcptes=$somcptes+$numcompt;
                                $somontants=$somontants+intval($montant);
                            break;

                            /*FICHIER PRELEVEMENT BNI*/
                            case 15:

                            $compt=$value->numcptbanq.$value->clerib;
                            $arr2 = str_split($compt, 11);
                            $numcompt=$arr2[0];
                            $codbanq1='092';
                            $cle=$value->clerib;
                            $montant=$value->primeprelve;
                            $matric=$value->matricule;
                            $nomcli=$value->nomassure;
                            $codguich=$value->codguich;
                            $libcourt=$value->libcourt;

                            //variable contient les element du tableau qui seront dans le fichier txt

                                $variable .= "03";
                                $variable .= "2";
                                $variable .= $var;
                                $variable .= $datex;
                                $variable .= $refbanq;
                                $variable .= str_pad(substr($codguich, 0, 5), 5, " ", STR_PAD_RIGHT);
                                //$variable .= str_pad(substr($numcompt, 0, 3), 5, "0", STR_PAD_LEFT);
                                $variable .= str_pad(substr($numcompt, 0, 11), 11, " ", STR_PAD_RIGHT);
                                //$variable .= $cle;
                                //$variable .= str_pad("", 1, " ", STR_PAD_LEFT);
                                $variable .= str_pad(substr($nomcli, 0, 24), 24, " ", STR_PAD_RIGHT);
                                $variable .= str_pad(substr($libcourt, 0, 16), 17, " ", STR_PAD_RIGHT);
                                $variable .= str_pad("PREL SOGEMAD",14," ",STR_PAD_RIGHT);
                                $variable .= str_pad($matric,16," ",STR_PAD_RIGHT);
                                $variable .= str_pad($montant, 12, "0", STR_PAD_LEFT)."\n";
                                $somcptes=$somcptes+$numcompt;
                                $somontants=$somontants+intval($montant);
                            break;

                            /*FICHIER PRELEVEMENT NSIA (BIAO) */
                            case 5 :

                            /*$arr2 = str_split($row[4],1);
                            if($arr2[0]==0)
                            {
                            $numcompt = substr($row[4], -1, 0);
                            }else
                            {
                            $numcompt = $row[4];
                            }*/
                            $codguich=$value->codguich;
                            $numcompt = $value->numcptbanq;
                            $codbanq1 = '042';

                            $cle=$value->clerib;
                            $montant=$value->primeprelve;
                            $matric=$value->matricule;
                            $nomcli=$value->nomassure;
                            $codguich=$value->codguich;
                            $libcourt=$value->libcourt;

                            //variable contient les element du tableau qui seront dans le fichier txt

                                $variable .= "03";
                                $variable .= "2";
                                $variable .= $var;
                                $variable .= $datex;
                                $variable .= $refbanq;
                                $variable .= str_pad(substr($codguich, 0, 5), 5, " ", STR_PAD_RIGHT);
                                // $variable .= str_pad(substr($numcompt, 0, 3), 5, "0", STR_PAD_LEFT);
                                $variable .= str_pad(substr($numcompt, 0, 11), 11, " ", STR_PAD_RIGHT);
                                //$variable .= str_pad(substr($cle, 0, 2), 2, " ", STR_PAD_LEFT);
                                //$variable .= str_pad("", 1, " ", STR_PAD_LEFT);
                                $variable .= str_pad(substr($nomcli, 0, 24), 24, " ", STR_PAD_RIGHT);
                                $variable .= str_pad(substr($libcourt, 0, 16), 17, " ", STR_PAD_RIGHT);
                                $variable .= str_pad("PREL SOGEMAD",14," ",STR_PAD_RIGHT);
                                $variable .= str_pad($matric,16," ",STR_PAD_RIGHT);
                                $variable .= str_pad($montant, 12, "0", STR_PAD_LEFT)."\n";
                                $somcptes=$somcptes+$numcompt;
                                $somontants=$somontants+intval($montant);
                            break;

                            /*FICHIER PRELEVEMENT  BHCI*/
                            case 20:

                            $arr2 = str_split($value->numcptbanq,1);
                            if($arr2[0]==0)
                            {
                                $numcompt = substr($value->numcptbanq, -1, 0);
                            }else
                            {
                                $numcompt = $value->numcptbanq;
                            }

                            $codbanq1 = '068';

                            $cle=$value->clerib;
                            $montant=$value->primeprelve;
                            $matric=$value->matricule;
                            $nomcli=$value->nomassure;
                            $codguich=$value->codguich;
                            $libcourt=$value->libcourt;

                            //variable contient les element du tableau qui seront dans le fichier txt

                                $variable .= "03";
                                $variable .= "2";
                                $variable .= $var;
                                $variable .= $datex;
                                $variable .= $refbanq;
                                $variable .= str_pad(substr($codguich, 0, 5), 5, " ", STR_PAD_RIGHT);
                                //$variable .= str_pad(substr($numcompt, 0, 3), 5, "0", STR_PAD_LEFT);
                                $variable .= str_pad(substr($numcompt, 0, 11), 11, " ", STR_PAD_RIGHT);
                                //$variable .= $cle;
                                //$variable .= str_pad("", 1, " ", STR_PAD_LEFT);
                                $variable .= str_pad(substr($nomcli, 0, 24), 24, " ", STR_PAD_RIGHT);
                                $variable .= str_pad(substr($libcourt, 0, 16), 17, " ", STR_PAD_RIGHT);
                                $variable .= str_pad("PREL SOGEMAD",14," ",STR_PAD_RIGHT);
                                $variable .= str_pad($matric,16," ",STR_PAD_RIGHT);
                                $variable .= str_pad($montant, 12, "0", STR_PAD_LEFT)."\n";
                                $somcptes=$somcptes+$numcompt;
                                $somontants=$somontants+intval($montant);
                            break;

                            default :  //////////LES AUTRES BANQUES
                            $arr2 = str_split($value->codbanq, 1);
                            $debut=$arr2[0];
                            $codbanq1='00'.$debut;
                            $matric=$value->matricule;
                            $nomcli=$value->nomassure;
                            $codguich=$value->codguich;
                            $numcompt=substr($value->numcptbanq,0,10).$value->clerib;
                            $cle=$value->clerib;
                            $montant=$value->primeprelve;
                            $libcourt=$value->libcourt;

                                //variable contient les element du tableau qui seront dans le fichier txt

                                $variable .= "03";
                                $variable .= "2";
                                $variable .= $var;
                                $variable .= $datex;
                                $variable .= $refbanq;
                                $variable .= str_pad(substr($codguich, 0, 5), 5, " ", STR_PAD_RIGHT);
                                //$variable .= str_pad(substr($numcompt, 0, 3), 5, "0", STR_PAD_LEFT);
                                $variable .= substr($numcompt, 0, 10);
                                //$variable .= str_pad(substr($cle, 0, 2), 2, "0", STR_PAD_LEFT);
                                $variable .= $cle;
                                //$variable .= str_pad("", 1, " ", STR_PAD_LEFT);
                                $variable .= str_pad(substr($nomcli, 0, 24), 24, " ", STR_PAD_RIGHT);
                                $variable .= str_pad(substr($libcourt, 0, 16), 17, " ", STR_PAD_RIGHT);
                                $variable .= str_pad("PREL SOGEMAD",14," ",STR_PAD_RIGHT);
                                $variable .= str_pad($matric,16," ",STR_PAD_RIGHT);
                                $variable .= str_pad($montant, 12, "0", STR_PAD_LEFT)."\n";
                                $somcptes=$somcptes+$numcompt;
                                //echo substr($numcompt.$cle,0,11) ;
                                //exit;
                                $somontants=$somontants+intval($montant);
                            break;
                            }
                        #$nombank = $this->all_model->get_field_by_id("banque","libcourt","codbanq",$cbank);?>
                        <tr style="font-size: 10pt;">
                            <td>03</td>
                            <td>2</td>
                            <td><?=$var;?></td>
                            <td><?=$datex;?></td>
                            <td><?=$codbanq1;?></td>
                            <td><?=$codguich;?></td>
                            <td><?=$numcompt;?></td>
                            <td><?=$cle;?></td>
                            <td><?=$nomcli;?></td>
                            <td><?=$libcourt;?></td>
                            <td>PREL SOGEMADCA</td>
                            <td><?=$matric;?></td>
                            <td><span class="badge bg-primary fs-6 px-3 py-2">{{number_format($montant, 0, ',', '.')}}</span></td>
                        </tr>
                        <?php
                        $i++;
                        $montantTotal = $montantTotal + $montant;
                    }

                $g=$i+2;
                if ($g  <=  9)
                {
                    $var="0000".$g;
                }
                else
                if ($g <= 99 )
                {
                    $var="000".$g;
                }
                else
                if ($g <= 999 )
                {
                    $var="00".$g;
                }
                else
                if ($g <= 9999)
                {
                    $var="0".$g;
                }
                else
                if ($g <= 99999 )
                {
                    $var=$g;
                }

                ///////ECRITURE DE FIN DE FICHIER
                switch ($codbanq)
                {
                case 7:
                $variable .="039".$var.$datrem.str_pad(strval($somontants), 12, "0", STR_PAD_LEFT)."\n";

                break;
                case 3:
                case 15:
                case 6:
                $variable .="039".$var.$datrem.str_pad(" ",8," ",STR_PAD_RIGHT).substr(strval($somcptes),-10).str_pad(" ",72," ",STR_PAD_RIGHT).str_pad(strval($somontants), 12, "0", STR_PAD_LEFT)."\n";
                break;
                default ://///LES AUTRES BANQUES
                $variable .="039".$var.$datrem.$refbanq.str_pad(" ",5," ",STR_PAD_RIGHT).substr(strval($somcptes),-10).str_pad(" ",72," ",STR_PAD_RIGHT).str_pad(strval($somontants), 12, "0", STR_PAD_LEFT)."\n";
                /*FIN ECRITUR FIN FICHIER*/
                }

                /*CREATION DU FICHIER TXT */
                $mo= date('m');
                $annee= date('y');
                if($codbanq!=5)
                {
                    $name= "".$libcourt."_PR".$mo.$annee.".txt";
                    #$filename= "fichier_banque/".$libcourt."_PR".$mo.$annee.".txt";
                    # FICHIER EN LOCAL
                    // $filename= "./uploads/fichier_banque/".$libcourt."_PR".$mo.$annee.".txt";
                    # FICHIER EN LIGNE
                    $filename= "public/uploads/fichier_banque/".$libcourt."_PR".$mo.$annee.".txt";
                }else{ ////exception NSIA(biao)
                    $name= "AVP00652001.rec";
                    # FICHIER EN LOCAL
                    // $filename= "./uploads/fichier_banque/AVP00652001.rec";
                    # FICHIER EN LIGNE
                    $filename= "public/uploads/fichier_banque/AVP00652001.rec";
                }

                file_put_contents($filename, $variable);

                ?>

                </tbody>
            </table>
        </div>
    </div>
</div>
<br>
<?php if($i > 0){ ?>
    <div class="row justify-content-center mb-4">
        <div class="col-12 col-lg-10">
            <span class="badge bg-success fs-5 px-4 py-3 w-100 mb-3">Montant total des prélèvements : {{number_format($montantTotal, 0, ',', '.')}} F.CFA</span>
            <div class="card bg-light border-0 rounded-4 shadow-sm">
                <div class="card-body text-center py-4">
                    <a target="_blank" href="<?=$filename;?>" download class="btn btn-danger btn-lg rounded-pill px-4 shadow me-2">
                        <i class="ti ti-download me-1"></i> Télécharger le fichier
                    </a>
                    <a target="_blank" href="{{('imprime_fichier_aller_prelevement')}}" class="btn btn-warning btn-lg rounded-pill px-4 shadow">
                        <i class="ti ti-printer me-1"></i> Imprimer le fichier
                    </a>
                </div>
            </div>
        </div>
    </div>
    @php
        Session::put('codbanq', $codbanq);
        Session::put('moisPrelevement', $moisPrelevement);
        Session::put('dateExecution', $dateExecution);
        Session::put('dateRemise', $dateRemise);
        Session::put('montantTotal', $montantTotal);
    @endphp
<?php } ?>
<input type="hidden" id="nomBanq" value="<?=$libcourt;?>">

<script>
    $(document).ready(function() {
        // $('#tableau').DataTable();
    });
</script>
