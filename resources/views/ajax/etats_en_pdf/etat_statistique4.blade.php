<?php use App\Models\All_model; $all_model = new All_model(); ?>
@if(!empty($donnees))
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
       <td>{{ $titre }}</td>
       @if($nompres)
       <td>Prestataire : {{ $nompres }}</td>
       @endif
    </tr>
    <!--
    <tr>
        <td>@if($libgaran) Garantie  : {{ $libgaran }}@endif</td>
        <td>@if($libtypgar) Type garantie  : {{ $libtypgar }}@endif</td>
        <td>@if($libelle) Pathologie  : {{ $libelle }}@endif</td>
     </tr>
    -->
</table>
<br/>
<table width="100%">
    <thead>
        <th>CLIENT</th>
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

        switch($requette){
            case '6':
            case '27':
                    if($numcli){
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

                        foreach ($donnees as $donnee) {
                            $numcli1=$donnee->nomcli;

                            if($numcli1==$numcli2){
                                $part=explode('-',$donnee->datsoin);
                               $mois=$part[1];
                                switch($mois){
                                    case "01" : $janvier=$donnee->montremb; 	$tjanvier=$tjanvier+$janvier; 		break;
                                    case "02" : $fevrier=$donnee->montremb; 	$tfevrier=$tfevrier+$fevrier;		break;
                                    case "03" : $mars=$donnee->montremb; 		$tmars=$tmars+$mars; 				break;
                                    case "04" : $avril=$donnee->montremb; 	$tavril=$tavril+$avril; 			break;
                                    case "05" : $mai=$donnee->montremb; 		$tmai=$tmai+$mai; 					break;
                                    case "06" : $juin=$donnee->montremb; 		$tjuin=$tjuin+$juin; 				break;
                                    case "07" : $juillet=$donnee->montremb; 	$tjuillet=$tjuillet+$juillet; 		break;
                                    case "08" : $aout=$donnee->montremb; 		$taout=$taout+$aout; 				break;
                                    case "09" : $septembre=$donnee->montremb; $tseptembre=$tseptembre+$septembre; break;
                                    case "10" : $octobre=$donnee->montremb; 	$toctobre=$toctobre+$octobre; 		break;
                                    case "11" : $novembre=$donnee->montremb; 	$tnovembre=$tnovembre+$novembre; 	break;
                                    case "12" : $decembre=$donnee->montremb; 	$tdecembre=$tdecembre+$decembre; 	break;
                                }
                                $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;

                                $tab="<tr>
                                        <td>".$donnee->nomcli."</td>
                                        <td style=\"text-align:right\">".@number_format($janvier,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($fevrier,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($mars,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($avril,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($mai,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($juin,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($juillet,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($aout,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($septembre,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($octobre,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($novembre,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($decembre,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($som,0,',',' ')."</td>
                                    </tr>";
                            }else{

						        echo $tab;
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


								$part=explode('-',$donnee->datsoin);
								@$mois=$part[1];

								switch($mois){

								case "01" : $janvier=$donnee->montremb; 	$tjanvier=$tjanvier+$janvier; 		break;
								case "02" : $fevrier=$donnee->montremb; 	$tfevrier=$tfevrier+$fevrier;		break;
								case "03" : $mars=$donnee->montremb; 		$tmars=$tmars+$mars; 				break;
								case "04" : $avril=$donnee->montremb; 	$tavril=$tavril+$avril; 			break;
								case "05" : $mai=$donnee->montremb; 		$tmai=$tmai+$mai; 					break;
								case "06" : $juin=$donnee->montremb; 		$tjuin=$tjuin+$juin; 				break;
								case "07" : $juillet=$donnee->montremb; 	$tjuillet=$tjuillet+$juillet; 		break;
								case "08" : $aout=$donnee->montremb; 		$taout=$taout+$aout; 				break;
								case "09" : $septembre=$donnee->montremb; $tseptembre=$tseptembre+$septembre; break;
								case "10" : $octobre=$donnee->montremb; 	$toctobre=$toctobre+$octobre; 		break;
								case "11" : $novembre=$donnee->montremb; 	$tnovembre=$tnovembre+$novembre; 	break;
								case "12" : $decembre=$donnee->montremb; 	$tdecembre=$tdecembre+$decembre; 	break;
								}
								$som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;
								$tab="<tr>
										<td>".$donnee->nomcli."</td>
										<td style=\"text-align:right\">".@number_format($janvier,0,',',' ')."</td>
										<td style=\"text-align:right\">".@number_format($fevrier,0,',',' ')."</td>
										<td style=\"text-align:right\">".@number_format($mars,0,',',' ')."</td>
										<td style=\"text-align:right\">".@number_format($avril,0,',',' ')."</td>
										<td style=\"text-align:right\">".@number_format($mai,0,',',' ')."</td>
										<td style=\"text-align:right\">".@number_format($juin,0,',',' ')."</td>
										<td style=\"text-align:right\">".@number_format($juillet,0,',',' ')."</td>
										<td style=\"text-align:right\">".@number_format($aout,0,',',' ')."</td>
										<td style=\"text-align:right\">".@number_format($septembre,0,',',' ')."</td>
										<td style=\"text-align:right\">".@number_format($octobre,0,',',' ')."</td>
										<td style=\"text-align:right\">".@number_format($novembre,0,',',' ')."</td>
										<td style=\"text-align:right\">".@number_format($decembre,0,',',' ')."</td>
										<td style=\"text-align:right\">".@number_format($som,0,',',' ')."</td>
									  </tr>";
						        $i++;
                            }

                            $numcli2=$donnee->nomcli;
                        }

                        echo $tab;//derniere ligne du tableau

                        /*if ($tjanvier==0){$tjanvier='';}
                        if ($tfevrier==0){$tfevrier='';}
                        if ($tmars==0){$tmars='';}
                        if ($tavril==0){$tavril='';}
                        if ($tmai==0){$tmai='';}
                        if ($tjuin==0){$tjuin='';}
                        if ($tjuillet==0){$tjuillet='';}
                        if ($taout==0){$taout='';}
                        if ($tseptembre==0){$tseptembre='';}
                        if ($toctobre==0){$toctobre='';}
                        if ($tnovembre==0){$tnovembre='';}
                        if ($tdecembre==0){$tdecembre='';}*/

                        $tsom=$tjanvier+$tfevrier+$tmai+$tavril+$tmars+$tjuin+$tjuillet+$taout+$tseptembre+$toctobre+$tnovembre+$tdecembre;

                        echo "<tr >
                                <td style=\"text-align:right\">TOTAL : </td>
                                <td style=\"text-align:right\">".@number_format($tjanvier,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tfevrier,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tmars,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tavril,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tmai,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tjuin,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tjuillet,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($taout,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tseptembre,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($toctobre,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tnovembre,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tdecembre,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tsom,0,',',' ')."</td>
                            </tr>";

                        echo "</tbody></table><div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
                                        text-align:left\">Nombre de ligne : ".$i."</font></div>";

                    }else{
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


                        foreach ($donnees as $donnee) {

                            $numcli1=$donnee->nomcli;
                            if($numcli1==$numcli2){
                                $part=explode('-',$donnee->datsoin);
                                $mois=$part[1];
                                switch($mois){
                                    case "01" : $janvier=$donnee->montremb; 	$tjanvier=$tjanvier+$janvier; 		break;
                                    case "02" : $fevrier=$donnee->montremb; 	$tfevrier=$tfevrier+$fevrier;		break;
                                    case "03" : $mars=$donnee->montremb; 		$tmars=$tmars+$mars; 				break;
                                    case "04" : $avril=$donnee->montremb; 	$tavril=$tavril+$avril; 			break;
                                    case "05" : $mai=$donnee->montremb; 		$tmai=$tmai+$mai; 					break;
                                    case "06" : $juin=$donnee->montremb; 		$tjuin=$tjuin+$juin; 				break;
                                    case "07" : $juillet=$donnee->montremb; 	$tjuillet=$tjuillet+$juillet; 		break;
                                    case "08" : $aout=$donnee->montremb; 		$taout=$taout+$aout; 				break;
                                    case "09" : $septembre=$donnee->montremb; $tseptembre=$tseptembre+$septembre; break;
                                    case "10" : $octobre=$donnee->montremb; 	$toctobre=$toctobre+$octobre; 		break;
                                    case "11" : $novembre=$donnee->montremb; 	$tnovembre=$tnovembre+$novembre; 	break;
                                    case "12" : $decembre=$donnee->montremb; 	$tdecembre=$tdecembre+$decembre; 	break;
                                }

                                $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;

                                $tab="<tr>
                                        <td>".$donnee->nomcli."</td>
                                        <td style=\"text-align:right\">".@number_format($janvier,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($fevrier,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($mars,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($avril,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($mai,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($juin,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($juillet,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($aout,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($septembre,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($octobre,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($novembre,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($decembre,0,',',' ')."</td>
                                        <td style=\"text-align:right\">".@number_format($som,0,',',' ')."</td>
                                    </tr>";
                            }else{
                                    echo $tab;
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

                                        $part=explode('-',$donnee->datsoin);
                                        @$mois=$part[1];
                                        switch($mois){
                                            case "01" : $janvier=$donnee->montremb; 	$tjanvier=$tjanvier+$janvier; 		break;
                                            case "02" : $fevrier=$donnee->montremb; 	$tfevrier=$tfevrier+$fevrier;		break;
                                            case "03" : $mars=$donnee->montremb; 		$tmars=$tmars+$mars; 				break;
                                            case "04" : $avril=$donnee->montremb; 	$tavril=$tavril+$avril; 			break;
                                            case "05" : $mai=$donnee->montremb; 		$tmai=$tmai+$mai; 					break;
                                            case "06" : $juin=$donnee->montremb; 		$tjuin=$tjuin+$juin; 				break;
                                            case "07" : $juillet=$donnee->montremb; 	$tjuillet=$tjuillet+$juillet; 		break;
                                            case "08" : $aout=$donnee->montremb; 		$taout=$taout+$aout; 				break;
                                            case "09" : $septembre=$donnee->montremb; $tseptembre=$tseptembre+$septembre; break;
                                            case "10" : $octobre=$donnee->montremb; 	$toctobre=$toctobre+$octobre; 		break;
                                            case "11" : $novembre=$donnee->montremb; 	$tnovembre=$tnovembre+$novembre; 	break;
                                            case "12" : $decembre=$donnee->montremb; 	$tdecembre=$tdecembre+$decembre; 	break;
                                        }

                                        $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;

                                        $tab="<tr>
                                                <td>".$donnee->nomcli."</td>
                                                <td style=\"text-align:right\">".@number_format($janvier,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($fevrier,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($mars,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($avril,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($mai,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($juin,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($juillet,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($aout,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($septembre,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($octobre,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($novembre,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($decembre,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($som,0,',',' ')."</td>
                                            </tr>";

                                            $i++;
                                        }

                                        $numcli2=$donnee->nomcli;
                                    }

                                        echo $tab;//derniere ligne du tableau

                            /*if ($tjanvier==0){$tjanvier='';}
                            if ($tfevrier==0){$tfevrier='';}
                            if ($tmars==0){$tmars='';}
                            if ($tavril==0){$tavril='';}
                            if ($tmai==0){$tmai='';}
                            if ($tjuin==0){$tjuin='';}
                            if ($tjuillet==0){$tjuillet='';}
                            if ($taout==0){$taout='';}
                            if ($tseptembre==0){$tseptembre='';}
                            if ($toctobre==0){$toctobre='';}
                            if ($tnovembre==0){$tnovembre='';}
                            if ($tdecembre==0){$tdecembre='';}*/

                            $tsom=$tjanvier+$tfevrier+$tmai+$tavril+$tmars+$tjuin+$tjuillet+$taout+$tseptembre+$toctobre+$tnovembre+$tdecembre;

                        echo "<tr>
                                <td style=\"text-align:right\">TOTAL : </td>
                                <td style=\"text-align:right\">".@number_format($tjanvier,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tfevrier,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tmars,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tavril,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tmai,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tjuin,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tjuillet,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($taout,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tseptembre,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($toctobre,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tnovembre,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tdecembre,0,',',' ')."</td>
                                <td style=\"text-align:right\">".@number_format($tsom,0,',',' ')."</td>
                            </tr>";

                        echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
                                        text-align:left\">Nombre de ligne : ".$i."</font></div>";
                    }
                  break;
                  case '9':

                         if($numcli){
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


                            foreach($donnees as $donnee){

                                $numcli1=$donnee->nomcli;

                                if($numcli1==$numcli2){
                                    $part=explode('-',$donnee->datexe);
                                    $mois=$part[1];
                                    switch($mois){
                                        case "01" : $janvier=$donnee->mtpreleve; 	$tjanvier=$tjanvier+$janvier; 		break;
                                        case "02" : $fevrier=$donnee->mtpreleve; 	$tfevrier=$tfevrier+$fevrier;		break;
                                        case "03" : $mars=$donnee->mtpreleve; 		$tmars=$tmars+$mars; 				break;
                                        case "04" : $avril=$donnee->mtpreleve; 	$tavril=$tavril+$avril; 			break;
                                        case "05" : $mai=$donnee->mtpreleve; 		$tmai=$tmai+$mai; 					break;
                                        case "06" : $juin=$donnee->mtpreleve; 		$tjuin=$tjuin+$juin; 				break;
                                        case "07" : $juillet=$donnee->mtpreleve; 	$tjuillet=$tjuillet+$juillet; 		break;
                                        case "08" : $aout=$donnee->mtpreleve; 		$taout=$taout+$aout; 				break;
                                        case "09" : $septembre=$donnee->mtpreleve; $tseptembre=$tseptembre+$septembre; break;
                                        case "10" : $octobre=$donnee->mtpreleve; 	$toctobre=$toctobre+$octobre; 		break;
                                        case "11" : $novembre=$donnee->mtpreleve; 	$tnovembre=$tnovembre+$novembre; 	break;
                                        case "12" : $decembre=$donnee->mtpreleve; 	$tdecembre=$tdecembre+$decembre; 	break;
                                    }

                                    $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;

                                    $tab="<tr>
                                            <td>".$donnee->nomcli."</td>
                                            <td style=\"text-align:right\">".@number_format($janvier,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($fevrier,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($mars,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($avril,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($mai,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($juin,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($juillet,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($aout,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($septembre,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($octobre,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($novembre,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($decembre,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($som,0,',',' ')."</td>
                                        </tr>";
                                }else{

                                    echo $tab;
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

                                            $part=explode('-',$donnee->datexe);
                                            @$mois=$part[1];

                                            switch($mois){
                                                case "01" : $janvier=$donnee->mtpreleve; 	$tjanvier=$tjanvier+$janvier; 		break;
                                                case "02" : $fevrier=$donnee->mtpreleve; 	$tfevrier=$tfevrier+$fevrier;		break;
                                                case "03" : $mars=$donnee->mtpreleve; 		$tmars=$tmars+$mars; 				break;
                                                case "04" : $avril=$donnee->mtpreleve; 	$tavril=$tavril+$avril; 			break;
                                                case "05" : $mai=$donnee->mtpreleve; 		$tmai=$tmai+$mai; 					break;
                                                case "06" : $juin=$donnee->mtpreleve; 		$tjuin=$tjuin+$juin; 				break;
                                                case "07" : $juillet=$donnee->mtpreleve; 	$tjuillet=$tjuillet+$juillet; 		break;
                                                case "08" : $aout=$donnee->mtpreleve; 		$taout=$taout+$aout; 				break;
                                                case "09" : $septembre=$donnee->mtpreleve; $tseptembre=$tseptembre+$septembre; break;
                                                case "10" : $octobre=$donnee->mtpreleve; 	$toctobre=$toctobre+$octobre; 		break;
                                                case "11" : $novembre=$donnee->mtpreleve; 	$tnovembre=$tnovembre+$novembre; 	break;
                                                case "12" : $decembre=$donnee->mtpreleve; 	$tdecembre=$tdecembre+$decembre; 	break;
                                            }

                                            $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;

                                            $tab="<tr>
                                                    <td>".$donnee->nomcli."</td>
                                                    <td style=\"text-align:right\">".@number_format($janvier,0,',',' ')."</td>
                                                    <td style=\"text-align:right\">".@number_format($fevrier,0,',',' ')."</td>
                                                    <td style=\"text-align:right\">".@number_format($mars,0,',',' ')."</td>
                                                    <td style=\"text-align:right\">".@number_format($avril,0,',',' ')."</td>
                                                    <td style=\"text-align:right\">".@number_format($mai,0,',',' ')."</td>
                                                    <td style=\"text-align:right\">".@number_format($juin,0,',',' ')."</td>
                                                    <td style=\"text-align:right\">".@number_format($juillet,0,',',' ')."</td>
                                                    <td style=\"text-align:right\">".@number_format($aout,0,',',' ')."</td>
                                                    <td style=\"text-align:right\">".@number_format($septembre,0,',',' ')."</td>
                                                    <td style=\"text-align:right\">".@number_format($octobre,0,',',' ')."</td>
                                                    <td style=\"text-align:right\">".@number_format($novembre,0,',',' ')."</td>
                                                    <td style=\"text-align:right\">".@number_format($decembre,0,',',' ')."</td>
                                                    <td style=\"text-align:right\">".@number_format($som,0,',',' ')."</td>
                                                </tr>";

                                                    $i++;
                                                }

                                                $numcli2=$donnee->nomcli;

                                            }

                                            echo $tab;//derniere ligne du tableau

                                /*if ($tjanvier==0){$tjanvier='';}
                                if ($tfevrier==0){$tfevrier='';}
                                if ($tmars==0){$tmars='';}
                                if ($tavril==0){$tavril='';}
                                if ($tmai==0){$tmai='';}
                                if ($tjuin==0){$tjuin='';}
                                if ($tjuillet==0){$tjuillet='';}
                                if ($taout==0){$taout='';}
                                if ($tseptembre==0){$tseptembre='';}
                                if ($toctobre==0){$toctobre='';}
                                if ($tnovembre==0){$tnovembre='';}
                                if ($tdecembre==0){$tdecembre='';}*/

                                $tsom=$tjanvier+$tfevrier+$tmai+$tavril+$tmars+$tjuin+$tjuillet+$taout+$tseptembre+$toctobre+$tnovembre+$tdecembre;

                            echo "<tr >
                                    <td style=\"text-align:right\">TOTAL : </td>
                                    <td style=\"text-align:right\">".@number_format($tjanvier,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tfevrier,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tmars,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tavril,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tmai,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tjuin,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tjuillet,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($taout,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tseptembre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($toctobre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tnovembre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tdecembre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tsom,0,',',' ')."</td>
                                </tr>";

                            echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
                                            text-align:left\">Nombre de ligne : ".$i."</font></div>";
                        }else{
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

                            foreach($donnees as $donnee){

                                if($donnee->pub==1){ /////////si societe public
                                    $ANDcodetraite="AND codetraite = '00'";
                                    //$ANDtypeprel="AND typeprel = '1'";
                                    $ANDtypeprel="";

                                    $inter_donnees = $all_model->get_sinistres_par_client_2(['client' => $donnee->numcli,'pub' => $donnee->pub],$datedebut,$datefin,$ANDcodetraite,$ANDtypeprel);

                                }else{      //////////// si societe privé
                                    $ANDcodetraite='';
                                    $ANDtypeprel="AND typeprel = '2'";

                                    $inter_donnees = $all_model->get_sinistres_par_client_2(['client' => $donnee->numcli],$datedebut,$datefin,$ANDcodetraite,$ANDtypeprel);
                                }

                                    foreach($inter_donnees as $inter_donnee){

                                            $numcli1=$inter_donnee->nomcli;
                                            if($numcli1==$numcli2){
                                                $part=explode('-',$inter_donnee->datexe);
                                                $mois=$part[1];
                                                switch($mois){
                                                    case "01" : $janvier=$inter_donnee->mtpreleve; 	$tjanvier=$tjanvier+$janvier; 		break;
                                                    case "02" : $fevrier=$inter_donnee->mtpreleve; 	$tfevrier=$tfevrier+$fevrier;		break;
                                                    case "03" : $mars=$inter_donnee->mtpreleve; 		$tmars=$tmars+$mars; 				break;
                                                    case "04" : $avril=$inter_donnee->mtpreleve; 	$tavril=$tavril+$avril; 			break;
                                                    case "05" : $mai=$inter_donnee->mtpreleve; 		$tmai=$tmai+$mai; 					break;
                                                    case "06" : $juin=$inter_donnee->mtpreleve; 		$tjuin=$tjuin+$juin; 				break;
                                                    case "07" : $juillet=$inter_donnee->mtpreleve; 	$tjuillet=$tjuillet+$juillet; 		break;
                                                    case "08" : $aout=$inter_donnee->mtpreleve; 		$taout=$taout+$aout; 				break;
                                                    case "09" : $septembre=$inter_donnee->mtpreleve; $tseptembre=$tseptembre+$septembre; break;
                                                    case "10" : $octobre=$inter_donnee->mtpreleve; 	$toctobre=$toctobre+$octobre; 		break;
                                                    case "11" : $novembre=$inter_donnee->mtpreleve; 	$tnovembre=$tnovembre+$novembre; 	break;
                                                    case "12" : $decembre=$inter_donnee->mtpreleve; 	$tdecembre=$tdecembre+$decembre; 	break;
                                                }

                                                $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;

                                                $tab="<tr>
                                                        <td>".$inter_donnee->nomcli."</td>
                                                        <td style=\"text-align:right\">".@number_format($janvier,0,',',' ')."</td>
                                                        <td style=\"text-align:right\">".@number_format($fevrier,0,',',' ')."</td>
                                                        <td style=\"text-align:right\">".@number_format($mars,0,',',' ')."</td>
                                                        <td style=\"text-align:right\">".@number_format($avril,0,',',' ')."</td>
                                                        <td style=\"text-align:right\">".@number_format($mai,0,',',' ')."</td>
                                                        <td style=\"text-align:right\">".@number_format($juin,0,',',' ')."</td>
                                                        <td style=\"text-align:right\">".@number_format($juillet,0,',',' ')."</td>
                                                        <td style=\"text-align:right\">".@number_format($aout,0,',',' ')."</td>
                                                        <td style=\"text-align:right\">".@number_format($septembre,0,',',' ')."</td>
                                                        <td style=\"text-align:right\">".@number_format($octobre,0,',',' ')."</td>
                                                        <td style=\"text-align:right\">".@number_format($novembre,0,',',' ')."</td>
                                                        <td style=\"text-align:right\">".@number_format($decembre,0,',',' ')."</td>
                                                        <td style=\"text-align:right\">".@number_format($som,0,',',' ')."</td>
                                                    </tr>";
                                            }else{
                                                echo $tab;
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

                                                    $part=explode('-',$inter_donnee->datexe);
                                                    @$mois=$part[1];
                                                    switch($mois){
                                                        case "01" : $janvier=$inter_donnee->mtpreleve; 	$tjanvier=$tjanvier+$janvier; 		break;
                                                        case "02" : $fevrier=$inter_donnee->mtpreleve; 	$tfevrier=$tfevrier+$fevrier;		break;
                                                        case "03" : $mars=$inter_donnee->mtpreleve; 		$tmars=$tmars+$mars; 				break;
                                                        case "04" : $avril=$inter_donnee->mtpreleve; 	$tavril=$tavril+$avril; 			break;
                                                        case "05" : $mai=$inter_donnee->mtpreleve; 		$tmai=$tmai+$mai; 					break;
                                                        case "06" : $juin=$inter_donnee->mtpreleve; 		$tjuin=$tjuin+$juin; 				break;
                                                        case "07" : $juillet=$inter_donnee->mtpreleve; 	$tjuillet=$tjuillet+$juillet; 		break;
                                                        case "08" : $aout=$inter_donnee->mtpreleve; 		$taout=$taout+$aout; 				break;
                                                        case "09" : $septembre=$inter_donnee->mtpreleve; $tseptembre=$tseptembre+$septembre; break;
                                                        case "10" : $octobre=$inter_donnee->mtpreleve; 	$toctobre=$toctobre+$octobre; 		break;
                                                        case "11" : $novembre=$inter_donnee->mtpreleve; 	$tnovembre=$tnovembre+$novembre; 	break;
                                                        case "12" : $decembre=$inter_donnee->mtpreleve; 	$tdecembre=$tdecembre+$decembre; 	break;
                                                    }

                                                    $som=$janvier+$fevrier+$mai+$avril+$mars+$juin+$juillet+$aout+$septembre+$octobre+$novembre+$decembre;


                                                    $tab="<tr>
                                                            <td>".$inter_donnee->nomcli."</td>
                                                            <td style=\"text-align:right\">".@number_format($janvier,0,',',' ')."</td>
                                                            <td style=\"text-align:right\">".@number_format($fevrier,0,',',' ')."</td>
                                                            <td style=\"text-align:right\">".@number_format($mars,0,',',' ')."</td>
                                                            <td style=\"text-align:right\">".@number_format($avril,0,',',' ')."</td>
                                                            <td style=\"text-align:right\">".@number_format($mai,0,',',' ')."</td>
                                                            <td style=\"text-align:right\">".@number_format($juin,0,',',' ')."</td>
                                                            <td style=\"text-align:right\">".@number_format($juillet,0,',',' ')."</td>
                                                            <td style=\"text-align:right\">".@number_format($aout,0,',',' ')."</td>
                                                            <td style=\"text-align:right\">".@number_format($septembre,0,',',' ')."</td>
                                                            <td style=\"text-align:right\">".@number_format($octobre,0,',',' ')."</td>
                                                            <td style=\"text-align:right\">".@number_format($novembre,0,',',' ')."</td>
                                                            <td style=\"text-align:right\">".@number_format($decembre,0,',',' ')."</td>
                                                            <td style=\"text-align:right\">".@number_format($som,0,',',' ')."</td>
                                                        </tr>";

                                                    $i++;
                                            }

                                            $numcli2=$inter_donnee->nomcli;

                                        }
                                }

                                    echo $tab;//derniere ligne du tableau



                                /*if ($tjanvier==0){$tjanvier='';}
                                if ($tfevrier==0){$tfevrier='';}
                                if ($tmars==0){$tmars='';}
                                if ($tavril==0){$tavril='';}
                                if ($tmai==0){$tmai='';}
                                if ($tjuin==0){$tjuin='';}
                                if ($tjuillet==0){$tjuillet='';}
                                if ($taout==0){$taout='';}
                                if ($tseptembre==0){$tseptembre='';}
                                if ($toctobre==0){$toctobre='';}
                                if ($tnovembre==0){$tnovembre='';}
                                if ($tdecembre==0){$tdecembre='';}*/

                                $tsom=$tjanvier+$tfevrier+$tmai+$tavril+$tmars+$tjuin+$tjuillet+$taout+$tseptembre+$toctobre+$tnovembre+$tdecembre;

                            echo "<tr >
                                    <td style=\"text-align:right\">TOTAL : </td>
                                    <td style=\"text-align:right\">".@number_format($tjanvier,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tfevrier,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tmars,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tavril,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tmai,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tjuin,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tjuillet,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($taout,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tseptembre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($toctobre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tnovembre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tdecembre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tsom,0,',',' ')."</td>
                                </tr>";

                            echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
                                            text-align:left\">Nombre de ligne : ".$i."</font></div>";
                        }
                  break;
                  case '11':
                        if($numcli){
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


                            foreach($donnees as $donnee){

                                $numcli1=$donnee->nomcli;
                                if($numcli1==$numcli2){
                                    $part=explode('-',$donnee->periodconso);
                                    $mois=$part[1];
                                    switch($mois){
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
                                            <td style=\"text-align:right\">".@number_format($janvier,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($fevrier,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($mars,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($avril,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($mai,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($juin,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($juillet,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($aout,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($septembre,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($octobre,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($novembre,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($decembre,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($som,0,',',' ')."</td>
                                        </tr>";

                                }else{

                                    echo $tab;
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
                                        switch($mois){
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
                                                <td style=\"text-align:right\">".@number_format($janvier,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($fevrier,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($mars,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($avril,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($mai,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($juin,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($juillet,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($aout,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($septembre,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($octobre,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($novembre,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($decembre,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($som,0,',',' ')."</td>
                                            </tr>";

                                            $i++;
                                        }
                                        $numcli2=$donnee->nomcli;

                                    }

                                    echo $tab;//derniere ligne du tableau

                                /*if ($tjanvier==0){$tjanvier='';}
                                if ($tfevrier==0){$tfevrier='';}
                                if ($tmars==0){$tmars='';}
                                if ($tavril==0){$tavril='';}
                                if ($tmai==0){$tmai='';}
                                if ($tjuin==0){$tjuin='';}
                                if ($tjuillet==0){$tjuillet='';}
                                if ($taout==0){$taout='';}
                                if ($tseptembre==0){$tseptembre='';}
                                if ($toctobre==0){$toctobre='';}
                                if ($tnovembre==0){$tnovembre='';}
                                if ($tdecembre==0){$tdecembre='';}*/

                                $tsom=$tjanvier+$tfevrier+$tmai+$tavril+$tmars+$tjuin+$tjuillet+$taout+$tseptembre+$toctobre+$tnovembre+$tdecembre;

                            echo "<tr >
                                    <td style=\"text-align:right\">TOTAL : </td>
                                    <td style=\"text-align:right\">".@number_format($tjanvier,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tfevrier,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tmars,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tavril,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tmai,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tjuin,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tjuillet,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($taout,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tseptembre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($toctobre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tnovembre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tdecembre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tsom,0,',',' ')."</td>
                                </tr>";

                            echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
                                            text-align:left\">Nombre de ligne : ".$i."</font></div>";
                        }else{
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


                            foreach($donnees as $donnee){

                                $numcli1=$donnee->nomcli;

                                if($numcli1==$numcli2){
                                    $part=explode('-',$donnee->periodconso);
                                    $mois=$part[1];

                                    switch($mois){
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
                                            <td style=\"text-align:right\">".@number_format($janvier,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($fevrier,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($mars,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($avril,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($mai,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($juin,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($juillet,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($aout,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($septembre,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($octobre,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($novembre,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($decembre,0,',',' ')."</td>
                                            <td style=\"text-align:right\">".@number_format($som,0,',',' ')."</td>
                                        </tr>";
                                }else{

                                    echo $tab;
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
                                        switch($mois){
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
                                                <td style=\"text-align:right\">".@number_format($janvier,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($fevrier,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($mars,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($avril,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($mai,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($juin,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($juillet,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($aout,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($septembre,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($octobre,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($novembre,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($decembre,0,',',' ')."</td>
                                                <td style=\"text-align:right\">".@number_format($som,0,',',' ')."</td>
                                            </tr>";

                                                    $i++;
                                            }
                                            $numcli2=$donnee->nomcli;
                            }
                                echo $tab;//derniere ligne du tableau

                                /*if ($tjanvier==0){$tjanvier='';}
                                if ($tfevrier==0){$tfevrier='';}
                                if ($tmars==0){$tmars='';}
                                if ($tavril==0){$tavril='';}
                                if ($tmai==0){$tmai='';}
                                if ($tjuin==0){$tjuin='';}
                                if ($tjuillet==0){$tjuillet='';}
                                if ($taout==0){$taout='';}
                                if ($tseptembre==0){$tseptembre='';}
                                if ($toctobre==0){$toctobre='';}
                                if ($tnovembre==0){$tnovembre='';}
                                if ($tdecembre==0){$tdecembre='';}*/

                                $tsom=$tjanvier+$tfevrier+$tmai+$tavril+$tmars+$tjuin+$tjuillet+$taout+$tseptembre+$toctobre+$tnovembre+$tdecembre;

                            echo "<tr >
                                    <td style=\"text-align:right\">TOTAL : </td>
                                    <td style=\"text-align:right\">".@number_format($tjanvier,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tfevrier,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tmars,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tavril,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tmai,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tjuin,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tjuillet,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($taout,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tseptembre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($toctobre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tnovembre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tdecembre,0,',',' ')."</td>
                                    <td style=\"text-align:right\">".@number_format($tsom,0,',',' ')."</td>
                                </tr>";

                            echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
                                            text-align:left\">Nombre de ligne : ".$i."</font></div>";
                        }

                        //echo $separateur;
                    break;
                }
        ?>
</br>
@else
    <table width="100%">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
        </tr>
        <tr>
            <td>
                <br>
                <strong>Aucune liste disponible pour les critères que vous avez renseigné.</strong><br>
            </td>
        </tr>
    </table>
@endif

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
