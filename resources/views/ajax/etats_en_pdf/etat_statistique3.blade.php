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
	$codtyp2=0;
	$tot="";
	$id=0;
	$monttotal=0;
	$i=0;
	$j=0;
//exit();
    foreach ($donnees as $key => $donnee) {



        if($id !== trim($donnee->id) ){
					$id=trim($donnee->id);

					 $codtyp=trim($donnee->codtypgar);

					if($codtyp!==$codtyp2){
						$j++;
                        $infos_typegarantie = $all_model->get_table_where('typgarantie','codtypgar',$codtyp);
                        $libtypgar=$infos_typegarantie[0]->libtypgar;
					echo $tot;
				  echo "<div  style=\"width:100%; text-align:left\"><font style=\"text-align:left\">".$j."_/ TYPE GARANTIE : ".$codtyp."----".$libtypgar."</font></div>
				  <table width=\"100%\" class=\"order table table-bordered table-condensed\" align=\"right\" >
            	<thead class=\"thead\">
                <th class=\"td\">N° BON</th>
                     <th class=\"td\">MATRICULE</th>
                     <th class=\"td\">ASSURE</th>
                     <th class=\"td\">CONSOMMATIONS</th>
                     <th class=\"td\">GARANTIES</th>
                     <th class=\"td\">TYPE DE GARANTIE</th>
                </thead>
                <tbody>";
				  $tot ="";
				  $mont=0;
					}

                        $infos_garantie = $all_model->get_table_where('garantie','codgaran',trim($donnee->codgaran));
                        $libgaran=$infos_garantie[0]->libgaran;

                        $infos_typegarantie = $all_model->get_table_where('typgarantie','codtypgar',trim($donnee->codtypgar));
                        $libtypgar=$infos_typegarantie[0]->libtypgar;

								echo "<tr>
										<td>".$donnee->numbon."</td>
										<td>".$donnee->matricule."</td>
										<td>".$donnee->nomassure."</td>
                                        <td style=\"text-align:right\">".number_format(intval($donnee->montremb),0,',',' ')."</td>
										<td>".$libgaran."</td>
										<td>".$libtypgar."</td>
									  </tr>";
								  $i++;

				  $mont=$mont+trim($donnee->montremb);
				  $monttotal=$monttotal+trim($donnee->montremb);

					$tot ="<tr>
						<td colspan=\"3\" style=\"text-align:right\">TOTAL ".$libtypgar." : </td>
						<td style=\"text-align:right\">".number_format($mont,0,',',' ')." </td>
						<td colspan=\"2\"></td>
					  </tr></tbody>
            </table>";
					$codtyp2=trim($donnee->codtypgar);
					}

                }



                echo $tot;
	echo "<div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
				  text-align:left\">Nombre de ligne : ".$i."</font></div>";
	echo "<div  style=\"width:100%; text-align:center; \"><font style=\"font-size:24px;
				  text-align:left\">TOTAL GENERALE DE LA REQUETTE : ".number_format($monttotal,0,',',' ')." F.CFA</font></div>";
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
