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
<?php

switch ($requette) {
	case '2':
    case '23':

    $mont=0;
	$numfam2=0;
	$tot="";
	$id=0;
	$monttotal=0;
	$i=0;
	$j=0;

    foreach ($donnees as $key => $donnee) {

        if($id !== trim($donnee->id) ){
					$id=trim($donnee->id);

                    $numfam=$donnee->numfam;
					if($numfam!==$numfam2 ){
						$j++;
                        $infos_adherent = $all_model->recherche_adherent_principal($numfam);

                        if(!empty($infos_adherent[0])){
                            $ad_principal=$infos_adherent[0]->nomassure;
                        }else{
                            $ad_principal='';
                        }

					echo $tot;
				  echo "<div  style=\"width:100%; text-align:left\"><font style=\"text-align:left\">".$j."_/ NUMERO FAMILLE : ".$numfam." : ".$ad_principal."</font></div>
                    <table width=\"100%\" class=\"order table table-bordered table-condensed\" align=\"right\" >
                    <thead class=\"thead\">
                    <th class=\"td\">N° BON</th>
                        <th class=\"td\">DATE SOINS</th>
                        <th class=\"td\">ACTE</th>
                        <th class=\"td\">MONT SOINS</th>
                        <th class=\"td\">CONSOMMATIONS</th>
                    </thead>
                    <tbody>";
                    $tot ="";
                    $mont=0;
					}

                        $infos_garantie = $all_model->get_table_where('garantie','codgaran',trim($donnee->codgaran));

                        if(!empty($infos_garantie[0])){
                        $libgaran=$infos_garantie[0]->libgaran;
                        }else{
                            $libgaran='';
                        }

								echo "<tr>
										<td>".$donnee->numbon."</td>
										<td>".date_fr($donnee->datsoin)."</td>
										<td>".$libgaran."</td>
										<td>".number_format($donnee->montsoin,0,',',' ')."</td>
										<td>".number_format($donnee->montremb,0,',',' ')."</td>
									  </tr>";
								  $i++;

				  $mont=$mont+$donnee->montremb;
				  $monttotal=$monttotal+$donnee->montremb;

					$tot ="<tr bgcolor=\"#CCCCCC\" style=\"font-weight: bold;\">
						<td colspan=\"4\" style=\"text-align:right\">TOTAL FAMILLE ".$numfam." : </td>
						<td >".number_format($mont,0,',',' ')." </td>
					  </tr></tbody>
                    </table>";
					$numfam2=$donnee->numfam;
				}
			}


                echo $tot;
	echo "<div  style=\"width:100%; text-align:left\"><font style=\"text-align:left\">Nombre de ligne : ".$i."</font></div>";
	echo "<div  style=\"width:100%; text-align:center; \"><font style=\"text-align:left\">TOTAL GENERALE DE LA REQUETTE : ".number_format($monttotal,0,',',' ')."</font></div>";

    break;

    case '3':
    case '24':

        $mont=0;
        $codpres2=0;
        $tot="";
        $id=0;
        $monttotal=0;
        $i=0;
        $j=0;

        foreach ($donnees as $key => $donnee) {

				if($id!==$donnee->id){
					$id=$donnee->id;

					$codpres=$donnee->codpresta;

					if($codpres!==$codpres2 ){
						$j++;
                        $infos_presta = $all_model->get_table_where('presta','codpresta',trim($donnee->codpresta));
                        if(!empty($infos_presta[0])){
                            $nompres=$infos_presta[0]->nompresta;
                        }else{
                            $nompres='';
                        }


                        echo $tot;
                        echo "<div  style=\"width:100%; text-align:left\"><font style=\"
                        text-align:left\">".$j."_/ PRESTATAIRE : ".$codpres."---".$nompres."</font></div>
                        <table width=\"100%\" class=\"order table table-bordered table-condensed\" align=\"right\" >
                        <thead class=\"thead\">
                        <th class=\"td\">N° BON</th>
                            <th class=\"td\">NOM ASSURE</th>
                            <th class=\"td\">DATE SOINS</th>
                            <th class=\"td\">ACTE</th>
                            <th class=\"td\">MONT SOINS</th>
                            <th class=\"td\">CONSOMMATIONS</th>
                        </thead>
                        <tbody>";
                        $tot ="";
                        $mont=0;
					}

                    $infos_garantie = $all_model->get_table_where('garantie','codgaran',trim($donnee->codgaran));


                    if(!empty($infos_garantie[0])){
                        $libgaran=$infos_garantie[0]->libgaran;
                        }else{
                            $libgaran='';
                        }

								echo "<tr>
										<td>".$donnee->numbon."</td>
										<td>".$donnee->nomassure."</td>
										<td>".date_fr($donnee->datsoin)."</td>
										<td>".$libgaran."</td>
										<td>".number_format($donnee->montsoin,0,',',' ')."</td>
										<td>".number_format($donnee->montremb,0,',',' ')."</td>
									  </tr>";
								  $i++;

				  $mont=$mont+$donnee->montremb;
				  $monttotal=$monttotal+$donnee->montremb;

					$tot ="<tr bgcolor=\"#CCCCCC\" style=\"font-size: 16px; font-weight: bold;\">
						<td colspan=\"5\" style=\"text-align:right\">TOTAL ".$nompres." : </td>
						<td >".number_format($mont,0,',',' ')." </td>
					  </tr></tbody>
            </table>";
					$codpres2=$donnee->codpresta;
					}
			}

	echo $tot;
	echo "<div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
				  text-align:left\">Nombre de ligne : ".$i."</font></div>";
	echo "<div  style=\"width:100%; text-align:center; \"><font style=\"font-size:24px;
				  text-align:left\">TOTAL GENERALE DE LA REQUETTE : ".number_format($monttotal,0,',',' ')."</font></div>";


	 break;

     case '4':

            $mont=0;
			$typat2=0;
			$tot="";
			$id=0;
			$monttotal=0;
			$i=0;
			$j=0;

			foreach ($donnees as $key => $donnee) {

				if($id!==$donnee->id ){
					$id=$donnee->id;

					 $typat=$donnee->typat;
					if($typat!==$typat2 ){
						$j++;

                        $infos_typepatho = $all_model->get_table_where('typathologie','typat',trim($donnee->typat));

                        if(!empty($infos_typepatho[0])){
                            $libtypat=$infos_typepatho[0]->libtypat;
                        }else{
                            $libtypat='';
                        }

					echo $tot;
				  echo "<div  style=\"width:100%; text-align:left\"><font style=\"font-size:18px;
				  text-align:left\">".$j."_/ PATHOLIGIE : ".$libtypat."</font></div>
				  <table width=\"100%\" class=\"order table table-bordered table-condensed\" align=\"right\" >
            	<thead class=\"thead\">
                <th class=\"td\">N° BON</th>
                     <th class=\"td\">DATE SOINS</th>
                     <th class=\"td\">ACTE</th>
                     <th class=\"td\">MONT SOINS</th>
                     <th class=\"td\">CONSOMMATIONS</th>
                </thead>
                <tbody>";
				  $tot ="";
				  $mont=0;
					}

                    $infos_garantie = $all_model->get_table_where('garantie','codgaran',trim($donnee->codgaran));


                    if(!empty($infos_garantie[0])){
                        $libgaran=$infos_garantie[0]->libgaran;
                    }else{
                        $libgaran='';
                    }

								echo "<tr>
										<td>".$donnee->numbon."</td>
										<td>".date_fr($donnee->datsoin)."</td>
										<td>".$libgaran."</td>
										<td>".number_format($donnee->montsoin,0,',',' ')."</td>
										<td>".number_format($donnee->montremb,0,',',' ')."</td>
									  </tr>";
								  $i++;

				  $mont=$mont+$donnee->montremb;
				  $monttotal=$monttotal+$donnee->montremb;

					$tot ="<tr bgcolor=\"#CCCCCC\" style=\"font-size: 16px; font-weight: bold;\">
						<td colspan=\"4\" style=\"text-align:right\">TOTAL ".$libtypat." : </td>
						<td >".number_format($mont,0,',',' ')." </td>
					  </tr></tbody>
                </table>";
					$typat2=$donnee->typat;
				}
			}

	echo $tot;
	echo "<div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
				  text-align:left\">Nombre de ligne : ".$i."</font></div>";
	echo "<div  style=\"width:100%; text-align:center; \"><font style=\"font-size:24px;
				  text-align:left\">TOTAL GENERALE DE LA REQUETTE : ".number_format($monttotal,0,',',' ')."</font></div>";

	 break;
 }
?>
</br>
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
        font-size: 12px;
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
