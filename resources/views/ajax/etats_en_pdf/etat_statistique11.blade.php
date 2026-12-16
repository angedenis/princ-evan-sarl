<?php use App\Models\All_model; $all_model = new All_model(); ?>

<title>Etats statistiques</title>
<table width="100%">
    <tr>
        <td>
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
        </td>
        <td>
            Période de recherche concernée : Du {{ date_fr($datedebut) }} Au {{ date_fr($datefin) }}
        </td>
        <td>
            Etat généré le : {{ date('d/m/Y') }}
        </td>
    </tr>
</table>
<br/>
<caption>{{ $entete }}</caption>
<br/>

<table width="100%">
    <tr>
       <td>COMPAGNIE : {{ $libcomp }}</td>
       <td>{{ $titre }}</td>
       <td>@if($nompres) Prestataire : {{ $nompres }}@endif</td>
    </tr>
    <tr>
        <td>@if($libgaran) Garantie  : {{ $libgaran }}@endif</td>
        <td>@if($libtypgar) Type garantie  : {{ $libtypgar }}@endif</td>
        <td>@if($libelle) Pathologie  : {{ $libelle }}@endif</td>
     </tr>
</table>
<br/>
<table width="100%">
    <thead class="thead">
    <th><?php if ($requette=='10'){echo "PRESTATAIRE"; }else {echo "CLIENT";}?></th>
         <th>JANVIER</th>
         <th>FEVRIER</th>
         <th>MARS</th>
         <th>AVRIL</th>
         <th>MAI</th>
         <th>JUIN</th>
         <th>JUILLET</th>
         <th>AOUT</th>
         <th>SEPTEMBRE</th>
         <th>OCTOBRE</th>
         <th>NOVEMBRE</th>
         <th>DECEMBRE</th>
         <th>TOTAL ANNUEL</th>
    </thead>
    <tbody>
        <?php

        //WHERE datcrea like '$datefin%'
       switch ($requette) {
            case '13':
            case '25':

       $rowt[1]='PHARMACIE';
       $rowt[2]='CLINIQUE';
       $rowt[3]='REMB INDIVIDUEL';

       $typEtabl[1]="AND recepsin.codpresta LIKE '%P'";
       $typEtabl[2]="AND recepsin.codpresta NOT LIKE'%P' AND recepsin.codpresta !='SINDIV'";
       $typEtabl[3]="AND recepsin.codpresta ='SINDIV'";


       if ($codpresta){ $AndCodpresta="AND recepsin.codpresta='$codpresta'" ;}else{ $AndCodpresta='';}

       if($numcli != 0){

       $tjanvier=0;
       $tfevrier=0;
       $tmars=0;
       $tavril=0;
       $tmai=0;
       $tjuin=0;
       $tjuillet=0;
       $taout=0;
       $tseptembre=0;
       $toctobre=0;
       $tnovembre=0;
       $tdecembre=0;
       $tsom=0;
       $d=0;


       for($i=1; $i<4; $i++){

        $donnees = $all_model->get_etat_statistiques_11($periodDeb2,$periodFin2,$AndCodpresta, $requette, ['numcli' => $numcli,'typEtabl' => $typEtabl[$i]]);

       $janvier=0;
       $fevrier=0;
       $mars=0;
       $avril=0;
       $mai=0;
       $juin=0;
       $juillet=0;
       $aout=0;
       $septembre=0;
       $octobre=0;
       $novembre=0;
       $decembre=0;
       $som=0;

       $tab='';
       $numcli1='';
       $color ='';
       $numcli2=0;


       foreach ($donnees as $key => $donnee) {

                                       $part=explode('-',$donnee->periodconso);
                                       $mois=$part[1];
                                       switch ($mois)
                                       {
                                       case "01" : $janvier=$donnee->montdepot; 	$tjanvier=$tjanvier+$janvier; 		break;
                                       case "02" : $fevrier=$donnee->montdepot; 	$tfevrier=$tfevrier+$fevrier;		break;
                                       case "03" : $mars=$donnee->montdepot; 		$tmars=$tmars+$mars; 				break;
                                       case "04" : $avril=$donnee->montdepot; 	$tavril=$tavril+$avril; 			break;
                                       case "05" : $mai=$donnee->montdepot; 		$tmai=$tmai+$mai; 					break;
                                       case "06" : $juin=$donnee->montdepot; 		$tjuin=$tjuin+$juin; 				break;
                                       case "07" : $juillet=$donnee->montdepot; 	$tjuillet=$tjuillet+$juillet; 		break;
                                       case "08" : $aout=$donnee->montdepot; 		$taout=$taout+$aout; 				break;
                                       case "09" : $septembre=$donnee->montdepot; $tseptembre=$tseptembre+$septembre; break;
                                       case "10" : $octobre=$donnee->montdepot; 	$toctobre=$toctobre+$octobre; 		break;
                                       case "11" : $novembre=$donnee->montdepot; 	$tnovembre=$tnovembre+$novembre; 	break;
                                       case "12" : $decembre=$donnee->montdepot; 	$tdecembre=$tdecembre+$decembre; 	break;
                                       }
                                       $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;



                                       $tab="<tr>
                                               <td>".$rowt[$i]."</td>
                                               <td>".@number_format($janvier,0,',',' ')."</td>
                                               <td>".@number_format($fevrier,0,',',' ')."</td>
                                               <td>".@number_format($mars,0,',',' ')."</td>
                                               <td>".@number_format($avril,0,',',' ')."</td>
                                               <td>".@number_format($mai,0,',',' ')."</td>
                                               <td>".@number_format($juin,0,',',' ')."</td>
                                               <td>".@number_format($juillet,0,',',' ')."</td>
                                               <td>".@number_format($aout,0,',',' ')."</td>
                                               <td>".@number_format($septembre,0,',',' ')."</td>
                                               <td>".@number_format($octobre,0,',',' ')."</td>
                                               <td>".@number_format($novembre,0,',',' ')."</td>
                                               <td>".@number_format($decembre,0,',',' ')."</td>
                                               <td>".@number_format($som,0,',',' ')."</td>
                                             </tr>";




           if ($tjanvier==0){$tjanvier=0;}
           if ($tfevrier==0){$tfevrier=0;}
           if ($tmars==0){$tmars=0;}
           if ($tavril==0){$tavril=0;}
           if ($tmai==0){$tmai=0;}
           if ($tjuin==0){$tjuin=0;}
           if ($tjuillet==0){$tjuillet=0;}
           if ($taout==0){$taout=0;}
           if ($tseptembre==0){$tseptembre=0;}
           if ($toctobre==0){$toctobre=0;}
           if ($tnovembre==0){$tnovembre=0;}
           if ($tdecembre==0){$tdecembre=0;}

       $tsom=$tjanvier+$tfevrier+$tmai+$tavril+$tmars+$tjuin+$tjuillet+$taout+$tseptembre+$toctobre+$tnovembre+$tdecembre;
                   }
           echo $tab;
       $d++;
    }
       echo "<tr >
               <td style=\"text-align:right\">TOTAL : </td>
               <td>".@number_format($tjanvier,0,',',' ')."</td>
               <td>".@number_format($tfevrier,0,',',' ')."</td>
               <td>".@number_format($tmars,0,',',' ')."</td>
               <td>".@number_format($tavril,0,',',' ')."</td>
               <td>".@number_format($tmai,0,',',' ')."</td>
               <td>".@number_format($tjuin,0,',',' ')."</td>
               <td>".@number_format($tjuillet,0,',',' ')."</td>
               <td>".@number_format($taout,0,',',' ')."</td>
               <td>".@number_format($tseptembre,0,',',' ')."</td>
               <td>".@number_format($toctobre,0,',',' ')."</td>
               <td>".@number_format($tnovembre,0,',',' ')."</td>
               <td>".@number_format($tdecembre,0,',',' ')."</td>
               <td>".@number_format($tsom,0,',',' ')."</td>
             </tr>";

       echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"
                         text-align:left\">Nombre de ligne : ".$i."</font></div>";

       }else{


       $tjanvier=0;
       $tfevrier=0;
       $tmars=0;
       $tavril=0;
       $tmai=0;
       $tjuin=0;
       $tjuillet=0;
       $taout=0;
       $tseptembre=0;
       $toctobre=0;
       $tnovembre=0;
       $tdecembre=0;
       $tsom=0;
       $d = 0 ;

       for($i=1; $i<4; $i++){
           /*AND client.codcomp='$codcomp'*/

           $donnees = $all_model->get_etat_statistiques_11($periodDeb2,$periodFin2,$AndCodpresta, $requette, ['codcomp' => $codcomp,'typEtabl' => $typEtabl[$i]]);


       $janvier=0;
       $fevrier=0;
       $mars=0;
       $avril=0;
       $mai=0;
       $juin=0;
       $juillet=0;
       $aout=0;
       $septembre=0;
       $octobre=0;
       $novembre=0;
       $decembre=0;
       $som=0;

       $tab='';
       $numcli1='';
       $color ='';
       $numcli2=0;


       foreach ($donnees as $key => $donnee) {

                                       $part=explode('-',$donnee->periodconso);
                                       $mois=$part[1];
                                       switch ($mois)
                                       {
                                       case "01" : $janvier=$donnee->montdepot; 	$tjanvier=$tjanvier+$janvier; 		break;
                                       case "02" : $fevrier=$donnee->montdepot; 	$tfevrier=$tfevrier+$fevrier;		break;
                                       case "03" : $mars=$donnee->montdepot; 		$tmars=$tmars+$mars; 				break;
                                       case "04" : $avril=$donnee->montdepot; 	$tavril=$tavril+$avril; 			break;
                                       case "05" : $mai=$donnee->montdepot; 		$tmai=$tmai+$mai; 					break;
                                       case "06" : $juin=$donnee->montdepot; 		$tjuin=$tjuin+$juin; 				break;
                                       case "07" : $juillet=$donnee->montdepot; 	$tjuillet=$tjuillet+$juillet; 		break;
                                       case "08" : $aout=$donnee->montdepot; 		$taout=$taout+$aout; 				break;
                                       case "09" : $septembre=$donnee->montdepot; $tseptembre=$tseptembre+$septembre; break;
                                       case "10" : $octobre=$donnee->montdepot; 	$toctobre=$toctobre+$octobre; 		break;
                                       case "11" : $novembre=$donnee->montdepot; 	$tnovembre=$tnovembre+$novembre; 	break;
                                       case "12" : $decembre=$donnee->montdepot; 	$tdecembre=$tdecembre+$decembre; 	break;
                                       }
                                       $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;



                                       $tab="<tr>
                                               <td>".$rowt[$i]."</td>
                                               <td>".@number_format($janvier,0,',',' ')."</td>
                                               <td>".@number_format($fevrier,0,',',' ')."</td>
                                               <td>".@number_format($mars,0,',',' ')."</td>
                                               <td>".@number_format($avril,0,',',' ')."</td>
                                               <td>".@number_format($mai,0,',',' ')."</td>
                                               <td>".@number_format($juin,0,',',' ')."</td>
                                               <td>".@number_format($juillet,0,',',' ')."</td>
                                               <td>".@number_format($aout,0,',',' ')."</td>
                                               <td>".@number_format($septembre,0,',',' ')."</td>
                                               <td>".@number_format($octobre,0,',',' ')."</td>
                                               <td>".@number_format($novembre,0,',',' ')."</td>
                                               <td>".@number_format($decembre,0,',',' ')."</td>
                                               <td>".@number_format($som,0,',',' ')."</td>
                                             </tr>";




           if ($tjanvier==0){$tjanvier=0;}
           if ($tfevrier==0){$tfevrier=0;}
           if ($tmars==0){$tmars=0;}
           if ($tavril==0){$tavril=0;}
           if ($tmai==0){$tmai=0;}
           if ($tjuin==0){$tjuin=0;}
           if ($tjuillet==0){$tjuillet=0;}
           if ($taout==0){$taout=0;}
           if ($tseptembre==0){$tseptembre=0;}
           if ($toctobre==0){$toctobre=0;}
           if ($tnovembre==0){$tnovembre=0;}
           if ($tdecembre==0){$tdecembre=0;}

       $tsom=$tjanvier+$tfevrier+$tmai+$tavril+$tmars+$tjuin+$tjuillet+$taout+$tseptembre+$toctobre+$tnovembre+$tdecembre;
                   }
           echo $tab;
       $d++;
    }

       echo "<tr >
               <td style=\"text-align:right\">TOTAL : </td>
               <td>".@number_format($tjanvier,0,',',' ')."</td>
               <td>".@number_format($tfevrier,0,',',' ')."</td>
               <td>".@number_format($tmars,0,',',' ')."</td>
               <td>".@number_format($tavril,0,',',' ')."</td>
               <td>".@number_format($tmai,0,',',' ')."</td>
               <td>".@number_format($tjuin,0,',',' ')."</td>
               <td>".@number_format($tjuillet,0,',',' ')."</td>
               <td>".@number_format($taout,0,',',' ')."</td>
               <td>".@number_format($tseptembre,0,',',' ')."</td>
               <td>".@number_format($toctobre,0,',',' ')."</td>
               <td>".@number_format($tnovembre,0,',',' ')."</td>
               <td>".@number_format($tdecembre,0,',',' ')."</td>
               <td>".@number_format($tsom,0,',',' ')."</td>
             </tr>";


       echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"
                         text-align:left\">Nombre de ligne : ".$i."</font></div>";

       }

       //echo $separateur;

        break;

            case '12':

       if($codpresta){ $AndCodpresta="AND recepsin.codpresta='$codpresta'" ;}else{ $AndCodpresta='';}

       if($numcli != 0){

        $donnees = $all_model->get_etat_statistiques_11($periodDeb2,$periodFin2,$AndCodpresta, $requette, ['numcli' => $numcli]);


       $janvier=0;
       $fevrier=0;
       $mars=0;
       $avril=0;
       $mai=0;
       $juin=0;
       $juillet=0;
       $aout=0;
       $septembre=0;
       $octobre=0;
       $novembre=0;
       $decembre=0;
       $som=0;

       $tjanvier=0;
       $tfevrier=0;
       $tmars=0;
       $tavril=0;
       $tmai=0;
       $tjuin=0;
       $tjuillet=0;
       $taout=0;
       $tseptembre=0;
       $toctobre=0;
       $tnovembre=0;
       $tdecembre=0;
       $tsom=0;
       $i=0;
       $tab='';
       $numcli1='';
       $numcli2=0;


       foreach ($donnees as $key => $donnee) {

                       $numcli1=$donnee->nomcli;
                       if($numcli1==$numcli2){
                                       $part=explode('-',$donnee->periodconso);
                                       $mois=$part[1];
                                       switch ($mois)
                                       {
                                       case "01" : $janvier=$donnee->montdepot; 	$tjanvier=$tjanvier+$janvier; 		break;
                                       case "02" : $fevrier=$donnee->montdepot; 	$tfevrier=$tfevrier+$fevrier;		break;
                                       case "03" : $mars=$donnee->montdepot; 		$tmars=$tmars+$mars; 				break;
                                       case "04" : $avril=$donnee->montdepot; 	$tavril=$tavril+$avril; 			break;
                                       case "05" : $mai=$donnee->montdepot; 		$tmai=$tmai+$mai; 					break;
                                       case "06" : $juin=$donnee->montdepot; 		$tjuin=$tjuin+$juin; 				break;
                                       case "07" : $juillet=$donnee->montdepot; 	$tjuillet=$tjuillet+$juillet; 		break;
                                       case "08" : $aout=$donnee->montdepot; 		$taout=$taout+$aout; 				break;
                                       case "09" : $septembre=$donnee->montdepot; $tseptembre=$tseptembre+$septembre; break;
                                       case "10" : $octobre=$donnee->montdepot; 	$toctobre=$toctobre+$octobre; 		break;
                                       case "11" : $novembre=$donnee->montdepot; 	$tnovembre=$tnovembre+$novembre; 	break;
                                       case "12" : $decembre=$donnee->montdepot; 	$tdecembre=$tdecembre+$decembre; 	break;
                                       }
                                       $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;



                                       $tab="<tr>
                                               <td>".$donnee->nomcli."</td>
                                               <td>".@number_format($janvier,0,',',' ')."</td>
                                               <td>".@number_format($fevrier,0,',',' ')."</td>
                                               <td>".@number_format($mars,0,',',' ')."</td>
                                               <td>".@number_format($avril,0,',',' ')."</td>
                                               <td>".@number_format($mai,0,',',' ')."</td>
                                               <td>".@number_format($juin,0,',',' ')."</td>
                                               <td>".@number_format($juillet,0,',',' ')."</td>
                                               <td>".@number_format($aout,0,',',' ')."</td>
                                               <td>".@number_format($septembre,0,',',' ')."</td>
                                               <td>".@number_format($octobre,0,',',' ')."</td>
                                               <td>".@number_format($novembre,0,',',' ')."</td>
                                               <td>".@number_format($decembre,0,',',' ')."</td>
                                               <td>".@number_format($som,0,',',' ')."</td>
                                             </tr>";
                               }else{
                               echo $tab;
                               //if ($tab!=='' && $i==3){exit;}
                                               $janvier=0;
                                               $fevrier=0;
                                               $mars=0;
                                               $avril=0;
                                               $mai=0;
                                               $juin=0;
                                               $juillet=0;
                                               $aout=0;
                                               $septembre=0;
                                               $octobre=0;
                                               $novembre=0;
                                               $decembre=0;
                                               $som=0;



                                       $part=explode('-',$donnee->periodconso);
                                       @$mois=$part[1];
                                       switch ($mois)
                                       {
                                       case "01" : $janvier=$donnee->montdepot; 	$tjanvier=$tjanvier+$janvier; 		break;
                                       case "02" : $fevrier=$donnee->montdepot; 	$tfevrier=$tfevrier+$fevrier;		break;
                                       case "03" : $mars=$donnee->montdepot; 		$tmars=$tmars+$mars; 				break;
                                       case "04" : $avril=$donnee->montdepot; 	$tavril=$tavril+$avril; 			break;
                                       case "05" : $mai=$donnee->montdepot; 		$tmai=$tmai+$mai; 					break;
                                       case "06" : $juin=$donnee->montdepot; 		$tjuin=$tjuin+$juin; 				break;
                                       case "07" : $juillet=$donnee->montdepot; 	$tjuillet=$tjuillet+$juillet; 		break;
                                       case "08" : $aout=$donnee->montdepot; 		$taout=$taout+$aout; 				break;
                                       case "09" : $septembre=$donnee->montdepot; $tseptembre=$tseptembre+$septembre; break;
                                       case "10" : $octobre=$donnee->montdepot; 	$toctobre=$toctobre+$octobre; 		break;
                                       case "11" : $novembre=$donnee->montdepot; 	$tnovembre=$tnovembre+$novembre; 	break;
                                       case "12" : $decembre=$donnee->montdepot; 	$tdecembre=$tdecembre+$decembre; 	break;
                                       }
                                       $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;


                                               $tab="<tr>
                                               <td>".$donnee->nomcli."</td>
                                               <td>".@number_format($janvier,0,',',' ')."</td>
                                               <td>".@number_format($fevrier,0,',',' ')."</td>
                                               <td>".@number_format($mars,0,',',' ')."</td>
                                               <td>".@number_format($avril,0,',',' ')."</td>
                                               <td>".@number_format($mai,0,',',' ')."</td>
                                               <td>".@number_format($juin,0,',',' ')."</td>
                                               <td>".@number_format($juillet,0,',',' ')."</td>
                                               <td>".@number_format($aout,0,',',' ')."</td>
                                               <td>".@number_format($septembre,0,',',' ')."</td>
                                               <td>".@number_format($octobre,0,',',' ')."</td>
                                               <td>".@number_format($novembre,0,',',' ')."</td>
                                               <td>".@number_format($decembre,0,',',' ')."</td>
                                               <td>".@number_format($som,0,',',' ')."</td>
                                             </tr>";

                               $i++;}$numcli2=$donnee->nomcli;





                       }
                       echo $tab;//derniere ligne du tableau



           if ($tjanvier==0){$tjanvier=0;}
           if ($tfevrier==0){$tfevrier=0;}
           if ($tmars==0){$tmars=0;}
           if ($tavril==0){$tavril=0;}
           if ($tmai==0){$tmai=0;}
           if ($tjuin==0){$tjuin=0;}
           if ($tjuillet==0){$tjuillet=0;}
           if ($taout==0){$taout=0;}
           if ($tseptembre==0){$tseptembre=0;}
           if ($toctobre==0){$toctobre=0;}
           if ($tnovembre==0){$tnovembre=0;}
           if ($tdecembre==0){$tdecembre=0;}

           $tsom=$tjanvier+$tfevrier+$tmai+$tavril+$tmars+$tjuin+$tjuillet+$taout+$tseptembre+$toctobre+$tnovembre+$tdecembre;

       echo "<tr >
               <td style=\"text-align:right\">TOTAL : </td>
               <td>".@number_format($tjanvier,0,',',' ')."</td>
               <td>".@number_format($tfevrier,0,',',' ')."</td>
               <td>".@number_format($tmars,0,',',' ')."</td>
               <td>".@number_format($tavril,0,',',' ')."</td>
               <td>".@number_format($tmai,0,',',' ')."</td>
               <td>".@number_format($tjuin,0,',',' ')."</td>
               <td>".@number_format($tjuillet,0,',',' ')."</td>
               <td>".@number_format($taout,0,',',' ')."</td>
               <td>".@number_format($tseptembre,0,',',' ')."</td>
               <td>".@number_format($toctobre,0,',',' ')."</td>
               <td>".@number_format($tnovembre,0,',',' ')."</td>
               <td>".@number_format($tdecembre,0,',',' ')."</td>
               <td>".@number_format($tsom,0,',',' ')."</td>
             </tr>";

       echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"
                         text-align:left\">Nombre de ligne : ".$i."</font></div>";

       }else{
        $donnees = $all_model->get_etat_statistiques_11($periodDeb2,$periodFin2,$AndCodpresta, $requette, ['codcomp' => $codcomp]);


       $janvier=0;
       $fevrier=0;
       $mars=0;
       $avril=0;
       $mai=0;
       $juin=0;
       $juillet=0;
       $aout=0;
       $septembre=0;
       $octobre=0;
       $novembre=0;
       $decembre=0;
       $som=0;

       $tjanvier=0;
       $tfevrier=0;
       $tmars=0;
       $tavril=0;
       $tmai=0;
       $tjuin=0;
       $tjuillet=0;
       $taout=0;
       $tseptembre=0;
       $toctobre=0;
       $tnovembre=0;
       $tdecembre=0;
       $tsom=0;
       $i=0;
       $tab='';
       $numcli1='';
       $numcli2=0;


       foreach ($donnees as $key => $donnee) {

                       $numcli1=$donnee->nomcli;
                       if($numcli1==$numcli2){
                                       $part=explode('-',$donnee->periodconso);
                                       $mois=$part[1];
                                       switch ($mois)
                                       {
                                       case "01" : $janvier=$donnee->montdepot; 	$tjanvier=$tjanvier+$janvier; 		break;
                                       case "02" : $fevrier=$donnee->montdepot; 	$tfevrier=$tfevrier+$fevrier;		break;
                                       case "03" : $mars=$donnee->montdepot; 		$tmars=$tmars+$mars; 				break;
                                       case "04" : $avril=$donnee->montdepot; 	$tavril=$tavril+$avril; 			break;
                                       case "05" : $mai=$donnee->montdepot; 		$tmai=$tmai+$mai; 					break;
                                       case "06" : $juin=$donnee->montdepot; 		$tjuin=$tjuin+$juin; 				break;
                                       case "07" : $juillet=$donnee->montdepot; 	$tjuillet=$tjuillet+$juillet; 		break;
                                       case "08" : $aout=$donnee->montdepot; 		$taout=$taout+$aout; 				break;
                                       case "09" : $septembre=$donnee->montdepot; $tseptembre=$tseptembre+$septembre; break;
                                       case "10" : $octobre=$donnee->montdepot; 	$toctobre=$toctobre+$octobre; 		break;
                                       case "11" : $novembre=$donnee->montdepot; 	$tnovembre=$tnovembre+$novembre; 	break;
                                       case "12" : $decembre=$donnee->montdepot; 	$tdecembre=$tdecembre+$decembre; 	break;
                                       }
                                       $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;



                                           $tab="<tr>
                                               <td>".$donnee->nomcli."</td>
                                               <td>".@number_format($janvier,0,',',' ')."</td>
                                               <td>".@number_format($fevrier,0,',',' ')."</td>
                                               <td>".@number_format($mars,0,',',' ')."</td>
                                               <td>".@number_format($avril,0,',',' ')."</td>
                                               <td>".@number_format($mai,0,',',' ')."</td>
                                               <td>".@number_format($juin,0,',',' ')."</td>
                                               <td>".@number_format($juillet,0,',',' ')."</td>
                                               <td>".@number_format($aout,0,',',' ')."</td>
                                               <td>".@number_format($septembre,0,',',' ')."</td>
                                               <td>".@number_format($octobre,0,',',' ')."</td>
                                               <td>".@number_format($novembre,0,',',' ')."</td>
                                               <td>".@number_format($decembre,0,',',' ')."</td>
                                               <td>".@number_format($som,0,',',' ')."</td>
                                             </tr>";
                               }else{

                               echo $tab;
                               //if ($tab!=='' && $i==3){exit;}
                                               $janvier=0;
                                               $fevrier=0;
                                               $mars=0;
                                               $avril=0;
                                               $mai=0;
                                               $juin=0;
                                               $juillet=0;
                                               $aout=0;
                                               $septembre=0;
                                               $octobre=0;
                                               $novembre=0;
                                               $decembre=0;
                                               $som=0;



                                       $part=explode('-',$donnee->periodconso);
                                       @$mois=$part[1];
                                       switch ($mois)
                                       {
                                       case "01" : $janvier=$donnee->montdepot; 	$tjanvier=$tjanvier+$janvier; 		break;
                                       case "02" : $fevrier=$donnee->montdepot; 	$tfevrier=$tfevrier+$fevrier;		break;
                                       case "03" : $mars=$donnee->montdepot; 		$tmars=$tmars+$mars; 				break;
                                       case "04" : $avril=$donnee->montdepot; 	$tavril=$tavril+$avril; 			break;
                                       case "05" : $mai=$donnee->montdepot; 		$tmai=$tmai+$mai; 					break;
                                       case "06" : $juin=$donnee->montdepot; 		$tjuin=$tjuin+$juin; 				break;
                                       case "07" : $juillet=$donnee->montdepot; 	$tjuillet=$tjuillet+$juillet; 		break;
                                       case "08" : $aout=$donnee->montdepot; 		$taout=$taout+$aout; 				break;
                                       case "09" : $septembre=$donnee->montdepot; $tseptembre=$tseptembre+$septembre; break;
                                       case "10" : $octobre=$donnee->montdepot; 	$toctobre=$toctobre+$octobre; 		break;
                                       case "11" : $novembre=$donnee->montdepot; 	$tnovembre=$tnovembre+$novembre; 	break;
                                       case "12" : $decembre=$donnee->montdepot; 	$tdecembre=$tdecembre+$decembre; 	break;
                                       }
                                       $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;


                                               $tab="<tr>
                                               <td>".$donnee->nomcli."</td>
                                               <td>".@number_format($janvier,0,',',' ')."</td>
                                               <td>".@number_format($fevrier,0,',',' ')."</td>
                                               <td>".@number_format($mars,0,',',' ')."</td>
                                               <td>".@number_format($avril,0,',',' ')."</td>
                                               <td>".@number_format($mai,0,',',' ')."</td>
                                               <td>".@number_format($juin,0,',',' ')."</td>
                                               <td>".@number_format($juillet,0,',',' ')."</td>
                                               <td>".@number_format($aout,0,',',' ')."</td>
                                               <td>".@number_format($septembre,0,',',' ')."</td>
                                               <td>".@number_format($octobre,0,',',' ')."</td>
                                               <td>".@number_format($novembre,0,',',' ')."</td>
                                               <td>".@number_format($decembre,0,',',' ')."</td>
                                               <td>".@number_format($som,0,',',' ')."</td>
                                             </tr>";

                               $i++;}$numcli2=$donnee->nomcli;

                       }
                       echo $tab;//derniere ligne du tableau



           if ($tjanvier==0){$tjanvier=0;}
           if ($tfevrier==0){$tfevrier=0;}
           if ($tmars==0){$tmars=0;}
           if ($tavril==0){$tavril=0;}
           if ($tmai==0){$tmai=0;}
           if ($tjuin==0){$tjuin=0;}
           if ($tjuillet==0){$tjuillet=0;}
           if ($taout==0){$taout=0;}
           if ($tseptembre==0){$tseptembre=0;}
           if ($toctobre==0){$toctobre=0;}
           if ($tnovembre==0){$tnovembre=0;}
           if ($tdecembre==0){$tdecembre=0;}

           $tsom=$tjanvier+$tfevrier+$tmai+$tavril+$tmars+$tjuin+$tjuillet+$taout+$tseptembre+$toctobre+$tnovembre+$tdecembre;

       echo "<tr>
               <td style=\"text-align:right\">TOTAL : </td>
               <td>".@number_format($tjanvier,0,',',' ')."</td>
               <td>".@number_format($tfevrier,0,',',' ')."</td>
               <td>".@number_format($tmars,0,',',' ')."</td>
               <td>".@number_format($tavril,0,',',' ')."</td>
               <td>".@number_format($tmai,0,',',' ')."</td>
               <td>".@number_format($tjuin,0,',',' ')."</td>
               <td>".@number_format($tjuillet,0,',',' ')."</td>
               <td>".@number_format($taout,0,',',' ')."</td>
               <td>".@number_format($tseptembre,0,',',' ')."</td>
               <td>".@number_format($toctobre,0,',',' ')."</td>
               <td>".@number_format($tnovembre,0,',',' ')."</td>
               <td>".@number_format($tdecembre,0,',',' ')."</td>
               <td>".@number_format($tsom,0,',',' ')."</td>
             </tr>";
       echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"
                         text-align:left\">Nombre de ligne : ".$i."</font></div>";



       }



       //echo $separateur;

         break;


       case '10' :

       if ($codpresta){ $AndCodpresta="AND recepsin.codpresta='$codpresta'" ;}else{ $AndCodpresta='';}

       if($numcli != 0){
        $donnees = $all_model->get_etat_statistiques_11($periodDeb2,$periodFin2,$AndCodpresta, $requette, ['numcli' => $numcli]);

           /*echo "SELECT concat(presta.codpresta,'-',nompresta) as nompresta,sum(montdepot),periodconso
                                       FROM recepsin,presta,client
                                       WHERE recepsin.codpresta=presta.codpresta
                                       and recepsin.numcli=client.numcli
                                       AND datdep is not null
                                       AND recepsin.numcli='$numcli'
                                       ".$AndCodpresta."
                                       and periodconso BETWEEN '$periodDeb2' AND '$periodFin2'
                                       Group by recepsin.codpresta,periodconso
                                       order by recepsin.codpresta,periodconso ASC"; exit;*/
       $janvier=0;
       $fevrier=0;
       $mars=0;
       $avril=0;
       $mai=0;
       $juin=0;
       $juillet=0;
       $aout=0;
       $septembre=0;
       $octobre=0;
       $novembre=0;
       $decembre=0;
       $som=0;

       $tjanvier=0;
       $tfevrier=0;
       $tmars=0;
       $tavril=0;
       $tmai=0;
       $tjuin=0;
       $tjuillet=0;
       $taout=0;
       $tseptembre=0;
       $toctobre=0;
       $tnovembre=0;
       $tdecembre=0;
       $tsom=0;
       $i=0;
       $tab='';
       $numcli1='';
       $color ='';
       $numcli2=0;


       foreach ($donnees as $key => $donnee) {

                       $numcli1=$donnee->nompresta;
                       if($numcli1==$numcli2){
                                       $part=explode('-',$donnee->periodconso);
                                       $mois=$part[1];
                                       switch ($mois)
                                       {
                                       case "01" : $janvier=$donnee->montdepot; 	$tjanvier=$tjanvier+$janvier; 		break;
                                       case "02" : $fevrier=$donnee->montdepot; 	$tfevrier=$tfevrier+$fevrier;		break;
                                       case "03" : $mars=$donnee->montdepot; 		$tmars=$tmars+$mars; 				break;
                                       case "04" : $avril=$donnee->montdepot; 	$tavril=$tavril+$avril; 			break;
                                       case "05" : $mai=$donnee->montdepot; 		$tmai=$tmai+$mai; 					break;
                                       case "06" : $juin=$donnee->montdepot; 		$tjuin=$tjuin+$juin; 				break;
                                       case "07" : $juillet=$donnee->montdepot; 	$tjuillet=$tjuillet+$juillet; 		break;
                                       case "08" : $aout=$donnee->montdepot; 		$taout=$taout+$aout; 				break;
                                       case "09" : $septembre=$donnee->montdepot; $tseptembre=$tseptembre+$septembre; break;
                                       case "10" : $octobre=$donnee->montdepot; 	$toctobre=$toctobre+$octobre; 		break;
                                       case "11" : $novembre=$donnee->montdepot; 	$tnovembre=$tnovembre+$novembre; 	break;
                                       case "12" : $decembre=$donnee->montdepot; 	$tdecembre=$tdecembre+$decembre; 	break;
                                       }
                                       $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;



                                       $tab="<tr>
                                               <td>".$donnee->nompresta."</td>
                                               <td>".@number_format($janvier,0,',',' ')."</td>
                                               <td>".@number_format($fevrier,0,',',' ')."</td>
                                               <td>".@number_format($mars,0,',',' ')."</td>
                                               <td>".@number_format($avril,0,',',' ')."</td>
                                               <td>".@number_format($mai,0,',',' ')."</td>
                                               <td>".@number_format($juin,0,',',' ')."</td>
                                               <td>".@number_format($juillet,0,',',' ')."</td>
                                               <td>".@number_format($aout,0,',',' ')."</td>
                                               <td>".@number_format($septembre,0,',',' ')."</td>
                                               <td>".@number_format($octobre,0,',',' ')."</td>
                                               <td>".@number_format($novembre,0,',',' ')."</td>
                                               <td>".@number_format($decembre,0,',',' ')."</td>
                                               <td>".@number_format($som,0,',',' ')."</td>
                                             </tr>";
                               }
                               else
                               {

                               echo $tab;
                               //if ($tab!=='' && $i==3){exit;}
                                               $janvier=0;
                                               $fevrier=0;
                                               $mars=0;
                                               $avril=0;
                                               $mai=0;
                                               $juin=0;
                                               $juillet=0;
                                               $aout=0;
                                               $septembre=0;
                                               $octobre=0;
                                               $novembre=0;
                                               $decembre=0;
                                               $som=0;



                                       $part=explode('-',$donnee->periodconso);
                                       @$mois=$part[1];
                                       switch ($mois)
                                       {
                                       case "01" : $janvier=$donnee->montdepot; 	$tjanvier=$tjanvier+$janvier; 		break;
                                       case "02" : $fevrier=$donnee->montdepot; 	$tfevrier=$tfevrier+$fevrier;		break;
                                       case "03" : $mars=$donnee->montdepot; 		$tmars=$tmars+$mars; 				break;
                                       case "04" : $avril=$donnee->montdepot; 	$tavril=$tavril+$avril; 			break;
                                       case "05" : $mai=$donnee->montdepot; 		$tmai=$tmai+$mai; 					break;
                                       case "06" : $juin=$donnee->montdepot; 		$tjuin=$tjuin+$juin; 				break;
                                       case "07" : $juillet=$donnee->montdepot; 	$tjuillet=$tjuillet+$juillet; 		break;
                                       case "08" : $aout=$donnee->montdepot; 		$taout=$taout+$aout; 				break;
                                       case "09" : $septembre=$donnee->montdepot; $tseptembre=$tseptembre+$septembre; break;
                                       case "10" : $octobre=$donnee->montdepot; 	$toctobre=$toctobre+$octobre; 		break;
                                       case "11" : $novembre=$donnee->montdepot; 	$tnovembre=$tnovembre+$novembre; 	break;
                                       case "12" : $decembre=$donnee->montdepot; 	$tdecembre=$tdecembre+$decembre; 	break;
                                       }
                                       $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;


                                               $tab="<tr>
                                               <td>".$donnee->nompresta."</td>
                                               <td>".@number_format($janvier,0,',',' ')."</td>
                                               <td>".@number_format($fevrier,0,',',' ')."</td>
                                               <td>".@number_format($mars,0,',',' ')."</td>
                                               <td>".@number_format($avril,0,',',' ')."</td>
                                               <td>".@number_format($mai,0,',',' ')."</td>
                                               <td>".@number_format($juin,0,',',' ')."</td>
                                               <td>".@number_format($juillet,0,',',' ')."</td>
                                               <td>".@number_format($aout,0,',',' ')."</td>
                                               <td>".@number_format($septembre,0,',',' ')."</td>
                                               <td>".@number_format($octobre,0,',',' ')."</td>
                                               <td>".@number_format($novembre,0,',',' ')."</td>
                                               <td>".@number_format($decembre,0,',',' ')."</td>
                                               <td>".@number_format($som,0,',',' ')."</td>
                                             </tr>";

                               $i++;}$numcli2=$donnee->nompresta;





                       }
                       echo $tab;//derniere ligne du tableau



           if ($tjanvier==0){$tjanvier=0;}
           if ($tfevrier==0){$tfevrier=0;}
           if ($tmars==0){$tmars=0;}
           if ($tavril==0){$tavril=0;}
           if ($tmai==0){$tmai=0;}
           if ($tjuin==0){$tjuin=0;}
           if ($tjuillet==0){$tjuillet=0;}
           if ($taout==0){$taout=0;}
           if ($tseptembre==0){$tseptembre=0;}
           if ($toctobre==0){$toctobre=0;}
           if ($tnovembre==0){$tnovembre=0;}
           if ($tdecembre==0){$tdecembre=0;}

           $tsom=$tjanvier+$tfevrier+$tmai+$tavril+$tmars+$tjuin+$tjuillet+$taout+$tseptembre+$toctobre+$tnovembre+$tdecembre;

       echo "<tr >
               <td style=\"text-align:right\">TOTAL : </td>
               <td>".@number_format($tjanvier,0,',',' ')."</td>
               <td>".@number_format($tfevrier,0,',',' ')."</td>
               <td>".@number_format($tmars,0,',',' ')."</td>
               <td>".@number_format($tavril,0,',',' ')."</td>
               <td>".@number_format($tmai,0,',',' ')."</td>
               <td>".@number_format($tjuin,0,',',' ')."</td>
               <td>".@number_format($tjuillet,0,',',' ')."</td>
               <td>".@number_format($taout,0,',',' ')."</td>
               <td>".@number_format($tseptembre,0,',',' ')."</td>
               <td>".@number_format($toctobre,0,',',' ')."</td>
               <td>".@number_format($tnovembre,0,',',' ')."</td>
               <td>".@number_format($tdecembre,0,',',' ')."</td>
               <td>".@number_format($tsom,0,',',' ')."</td>
             </tr>";

       echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"
                         text-align:left\">Nombre de ligne : ".$i."</font></div>";



       }else{
           /*AND codcomp='$codcomp'*/
           $donnees = $all_model->get_etat_statistiques_11($periodDeb2,$periodFin2,$AndCodpresta, $requette, ['codcomp' => $codcomp]);

       $janvier=0;
       $fevrier=0;
       $mars=0;
       $avril=0;
       $mai=0;
       $juin=0;
       $juillet=0;
       $aout=0;
       $septembre=0;
       $octobre=0;
       $novembre=0;
       $decembre=0;
       $som=0;
       $color ='';
       $tjanvier=0;
       $tfevrier=0;
       $tmars=0;
       $tavril=0;
       $tmai=0;
       $tjuin=0;
       $tjuillet=0;
       $taout=0;
       $tseptembre=0;
       $toctobre=0;
       $tnovembre=0;
       $tdecembre=0;
       $tsom=0;
       $i=0;
       $tab='';
       $numcli1='';
       $numcli2=0;


       foreach ($donnees as $key => $donnee) {

                       $numcli1=$donnee->nompresta;
                       if($numcli1==$numcli2){
                                       $part=explode('-',$donnee->periodconso);
                                       $mois=$part[1];
                                       switch ($mois)
                                       {
                                       case "01" : $janvier=$donnee->montdepot; 	$tjanvier=$tjanvier+$janvier; 		break;
                                       case "02" : $fevrier=$donnee->montdepot; 	$tfevrier=$tfevrier+$fevrier;		break;
                                       case "03" : $mars=$donnee->montdepot; 		$tmars=$tmars+$mars; 				break;
                                       case "04" : $avril=$donnee->montdepot; 	$tavril=$tavril+$avril; 			break;
                                       case "05" : $mai=$donnee->montdepot; 		$tmai=$tmai+$mai; 					break;
                                       case "06" : $juin=$donnee->montdepot; 		$tjuin=$tjuin+$juin; 				break;
                                       case "07" : $juillet=$donnee->montdepot; 	$tjuillet=$tjuillet+$juillet; 		break;
                                       case "08" : $aout=$donnee->montdepot; 		$taout=$taout+$aout; 				break;
                                       case "09" : $septembre=$donnee->montdepot; $tseptembre=$tseptembre+$septembre; break;
                                       case "10" : $octobre=$donnee->montdepot; 	$toctobre=$toctobre+$octobre; 		break;
                                       case "11" : $novembre=$donnee->montdepot; 	$tnovembre=$tnovembre+$novembre; 	break;
                                       case "12" : $decembre=$donnee->montdepot; 	$tdecembre=$tdecembre+$decembre; 	break;
                                       }
                                       $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;



                                           $tab="<tr>
                                               <td>".$donnee->nompresta."</td>
                                               <td>".@number_format($janvier,0,',',' ')."</td>
                                               <td>".@number_format($fevrier,0,',',' ')."</td>
                                               <td>".@number_format($mars,0,',',' ')."</td>
                                               <td>".@number_format($avril,0,',',' ')."</td>
                                               <td>".@number_format($mai,0,',',' ')."</td>
                                               <td>".@number_format($juin,0,',',' ')."</td>
                                               <td>".@number_format($juillet,0,',',' ')."</td>
                                               <td>".@number_format($aout,0,',',' ')."</td>
                                               <td>".@number_format($septembre,0,',',' ')."</td>
                                               <td>".@number_format($octobre,0,',',' ')."</td>
                                               <td>".@number_format($novembre,0,',',' ')."</td>
                                               <td>".@number_format($decembre,0,',',' ')."</td>
                                               <td>".@number_format($som,0,',',' ')."</td>
                                             </tr>";
                               }else{

                               echo $tab;
                               //if ($tab!=='' && $i==3){exit;}
                                               $janvier=0;
                                               $fevrier=0;
                                               $mars=0;
                                               $avril=0;
                                               $mai=0;
                                               $juin=0;
                                               $juillet=0;
                                               $aout=0;
                                               $septembre=0;
                                               $octobre=0;
                                               $novembre=0;
                                               $decembre=0;
                                               $som=0;



                                       $part=explode('-',$donnee->periodconso);
                                       @$mois=$part[1];
                                       switch ($mois)
                                       {
                                       case "01" : $janvier=$donnee->montdepot; 	$tjanvier=$tjanvier+$janvier; 		break;
                                       case "02" : $fevrier=$donnee->montdepot; 	$tfevrier=$tfevrier+$fevrier;		break;
                                       case "03" : $mars=$donnee->montdepot; 		$tmars=$tmars+$mars; 				break;
                                       case "04" : $avril=$donnee->montdepot; 	$tavril=$tavril+$avril; 			break;
                                       case "05" : $mai=$donnee->montdepot; 		$tmai=$tmai+$mai; 					break;
                                       case "06" : $juin=$donnee->montdepot; 		$tjuin=$tjuin+$juin; 				break;
                                       case "07" : $juillet=$donnee->montdepot; 	$tjuillet=$tjuillet+$juillet; 		break;
                                       case "08" : $aout=$donnee->montdepot; 		$taout=$taout+$aout; 				break;
                                       case "09" : $septembre=$donnee->montdepot; $tseptembre=$tseptembre+$septembre; break;
                                       case "10" : $octobre=$donnee->montdepot; 	$toctobre=$toctobre+$octobre; 		break;
                                       case "11" : $novembre=$donnee->montdepot; 	$tnovembre=$tnovembre+$novembre; 	break;
                                       case "12" : $decembre=$donnee->montdepot; 	$tdecembre=$tdecembre+$decembre; 	break;
                                       }
                                       $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;


                                               $tab="<tr>
                                               <td>".$donnee->nompresta."</td>
                                               <td>".@number_format($janvier,0,',',' ')."</td>
                                               <td>".@number_format($fevrier,0,',',' ')."</td>
                                               <td>".@number_format($mars,0,',',' ')."</td>
                                               <td>".@number_format($avril,0,',',' ')."</td>
                                               <td>".@number_format($mai,0,',',' ')."</td>
                                               <td>".@number_format($juin,0,',',' ')."</td>
                                               <td>".@number_format($juillet,0,',',' ')."</td>
                                               <td>".@number_format($aout,0,',',' ')."</td>
                                               <td>".@number_format($septembre,0,',',' ')."</td>
                                               <td>".@number_format($octobre,0,',',' ')."</td>
                                               <td>".@number_format($novembre,0,',',' ')."</td>
                                               <td>".@number_format($decembre,0,',',' ')."</td>
                                               <td>".@number_format($som,0,',',' ')."</td>
                                             </tr>";

                               $i++;}$numcli2=$donnee->nompresta;

                       }
                       echo $tab;//derniere ligne du tableau

           if ($tjanvier==0){$tjanvier=0;}
           if ($tfevrier==0){$tfevrier=0;}
           if ($tmars==0){$tmars=0;}
           if ($tavril==0){$tavril=0;}
           if ($tmai==0){$tmai=0;}
           if ($tjuin==0){$tjuin=0;}
           if ($tjuillet==0){$tjuillet=0;}
           if ($taout==0){$taout=0;}
           if ($tseptembre==0){$tseptembre=0;}
           if ($toctobre==0){$toctobre=0;}
           if ($tnovembre==0){$tnovembre=0;}
           if ($tdecembre==0){$tdecembre=0;}

           $tsom=$tjanvier+$tfevrier+$tmai+$tavril+$tmars+$tjuin+$tjuillet+$taout+$tseptembre+$toctobre+$tnovembre+$tdecembre;

       echo "<tr >
               <td style=\"text-align:right\">TOTAL : </td>
               <td>".@number_format($tjanvier,0,',',' ')."</td>
               <td>".@number_format($tfevrier,0,',',' ')."</td>
               <td>".@number_format($tmars,0,',',' ')."</td>
               <td>".@number_format($tavril,0,',',' ')."</td>
               <td>".@number_format($tmai,0,',',' ')."</td>
               <td>".@number_format($tjuin,0,',',' ')."</td>
               <td>".@number_format($tjuillet,0,',',' ')."</td>
               <td>".@number_format($taout,0,',',' ')."</td>
               <td>".@number_format($tseptembre,0,',',' ')."</td>
               <td>".@number_format($toctobre,0,',',' ')."</td>
               <td>".@number_format($tnovembre,0,',',' ')."</td>
               <td>".@number_format($tdecembre,0,',',' ')."</td>
               <td>".@number_format($tsom,0,',',' ')."</td>
             </tr>";
       echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"
                         text-align:left\">Nombre de ligne : ".$i."</font></div>";

       }

       //echo $separateur;

            break;
    }

?>
</br>

<style type="text/css">
    table, caption, th, td {
        border: 1px solid rgb(121, 121, 122);
        border-collapse: collapse;
        font-size: 10px;
    }
    caption, th, td {
        padding: 3px;
    }

    caption {
        background-color: lightgrey;
    }

    th {
        background-color: lightgrey;
    }
</style>
