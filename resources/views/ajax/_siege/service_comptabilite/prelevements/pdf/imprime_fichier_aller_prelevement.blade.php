<!-- ORIENTATION DE LA PAGE EN PAYSAGE -->
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<style>
    @page { size: landscape; }
</style>
<table width="100%" border="0">
    <tr>
        <td align="left" valign="top">
            <img style="width: 200px; height: 80px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
            <br>
            <span style="font-size: 11pt;">
                Organisme : <strong>00652 SOGEMAD-CA</strong><br>
                Date D'execution : <strong>{{date_fr($dateExecution)}}</strong><br>
                Date de Remise : <strong>{{date_fr($dateRemise)}}</strong><br>
                Montant : <strong>{{number_format($montantTotal, 0, ',', '.')}}</strong><br>
            </span>

        </td>
        <td align="center" valign="top">
            <span style="font-size: 14pt; font-weight: bold;"><br><br>AVIS DE PRELEVEMENT BANCAIRE</span>
        </td>
    </tr>
</table><br>
<table width="100%" border="1" style="border-collapse: separate; border: 0px solid black; border-spacing: 0; border-radius: 5px;">
    <thead>
        <tr style="font-size: 11pt;">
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
            <th>Libéllé de l'Opération</th>
            <th>Matricule</th>
            <th>Montant</th>
        </tr>
    </thead>
    <tbody>

    <?php 
    $nombre_lignes = 0;
    $nombre_lignes_total = 0;
    $page = 0;
    $total_page = 0;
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
            <tr style="font-size: 9.5pt;">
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
                <td><?=number_format($montant, 0, ',', '.');?></td>
            </tr>
            @php
                $total_page += $montant;
                $i++;
                $montantTotal = $montantTotal + $montant;
                $nombre_lignes_total++;
                $nombre_lignes++;
            @endphp
            @if($nombre_lignes == 18)
                @php $page++; @endphp
                <tr style="font-size: 11pt; background: #eeeeee; font-weight: bold;">
                    <td colspan="12">TOTAL PAGE {{$page}} :</td>
                    <td>{{number_format($total_page, 0, ',', '.')}}</td>
                </tr>
                @php $nombre_lignes = 0; $total_page = 0; @endphp
            @endif
            <?php
        }
    ?>
    <tr style="font-size: 11pt; background: #eeeeee; font-weight: bold;">
        <td colspan="12">TOTAL PAGE {{$page+1}} :</td>
        <td>{{number_format($total_page, 0, ',', '.')}}</td>
    </tr>
    <tr style="font-size: 11pt; background: #eeeeee; font-weight: bold;">
        <td colspan="12">MONTANT TOTAL A PRELEVER :</td>
        <td>{{number_format($montantTotal, 0, ',', '.')}}</td>
    </tr>
    <tr style="font-size: 11pt; background: #fff; font-weight: bold;">
        <td colspan="13">Nombre de lignes : {{number_format($nombre_lignes_total, 0, ',', '.')}}</td>
    </tr>
    </tbody>
</table>