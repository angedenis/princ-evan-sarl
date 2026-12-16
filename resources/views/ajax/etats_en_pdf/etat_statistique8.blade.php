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
    $mont=0;
	$numfa2=0;
	$matr2=0;
	$tot="";
	$total="";
	$id=0;
	$montotal=0;
	$monttotal=0;
	$i=0;
	$j=0;

    foreach ($donnees as $key => $donnee) {

        if($id!==$donnee->id){
					$id=$donnee->id;

					$matr=$donnee->matricule;
					if($matr!==$matr2 ){
						$j++;

						echo $tot;
					$numfa=$donnee->numfam;
					if($numfa!==$numfa2 ){

						echo $total;
						echo "<div  style=\"width:100%; text-align:center\"><font style=\"font-size:17px;
				  text-align:left\"><strong> NUMERO FAMILLE : ".$numfa."</strong></font></div>";

				  $numfa2=$donnee->numfam;
				  $montotal=0;
						}

				  echo "<div l style=\"width:100%; text-align:left\"><font style=\"font-size:15px;
				  text-align:left\">".$j."_/ ".$donnee->matricule."---".$donnee->nomassure."</font></div>
				  <table width=\"100%\" class=\"order table table-bordered table-condensed\" align=\"right\" >
            	<thead class=\"thead\">
                <th class=\"td\">DATE SOINS</th>
                <th class=\"td\">N° BON</th>
                     <th class=\"td\">GARANTIE</th>
                     <th class=\"td\">PRESTATAIRE</th>
                     <th class=\"td\">MONTANT</th>
                     <th class=\"td\">PATHOLOGIE</th>
					 <th class=\"td\">CODPAT</th>
                </thead>
                <tbody>";

				  $mont=0;
					}

                    $infos_garantie = $all_model->get_table_where('garantie','codgaran',trim($donnee->codgaran));

                    if(!empty($infos_garantie[0])){
                        $libgaran=$infos_garantie[0]->libgaran;
                    }else{
                        $libgaran='';
                    }

                    $infos_presta = $all_model->get_table_where('presta','codpresta',trim($donnee->codpresta));

                    if(!empty($infos_presta[0])){
                        $nompres=$infos_presta[0]->nompresta;
                    }else{
                        $nompres='';
                    }

                        $infos_pathologie = $all_model->get_table_where('pathologie','codpat',trim($donnee->codpat));

                        if(!empty($infos_pathologie[0])){
                            $libpat=$infos_pathologie[0]->libelle;
                        }else{
                            $libpat='';
                        }


								echo "<tr>
										<td>".date_fr($donnee->datsoin)."</td>
										<td>".$donnee->numbon."</td>
										<td>".$libgaran."</td>
										<td>".$nompres."</td>
										<td>".number_format($donnee->montremb,0,',',' ')."</td>
										<td>".$libpat."</td>
										<td>".$donnee->codpat."</td>
									  </tr>";
								  $i++;

				  $mont=$mont+$donnee->montremb;
				  $montotal=$montotal+$donnee->montremb;
				  $monttotal=$monttotal+$donnee->montremb;

					$total="<table width=\"100%\" class=\"order table table-bordered table-condensed\" align=\"right\" ><tr bgcolor=\"#CCCCCC\" style=\"font-size: 16px; font-weight: bold;\">
						<td colspan=\"4\" style=\"text-align:right\">TOTAL FAMILLE ".$numfa2." : </td>
						<td >".number_format($montotal,0,',',' ')." </td>
						<td ></td><td ></td>
					  </tr></table>";
					$tot ="<tr bgcolor=\"#Cfffff\" style=\"font-size: 14px; font-weight: bold;\">
						<td colspan=\"4\" style=\"text-align:right\">Total Assuré : </td>
						<td >".number_format($mont,0,',',' ')." </td>
						<td ></td><td ></td>
					  </tr></tbody></table>";
					$matr2=$donnee->matricule;
					}
    }



    echo $tot;
	echo $total;
	echo "<div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
				  text-align:left\">Nombre de ligne :".$i."</font></div>";
	echo "<div  style=\"width:100%; text-align:center; \"><font style=\"font-size:24px;
				  text-align:left\">TOTAL GENERALE DE LA REQUETTE : ".number_format($monttotal,0,',',' ')."</font></div>";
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
