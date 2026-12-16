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
	$presta2=0;
	$matr2=0;
	$tot="";
	$total="";
	$id=0;
	$montotal=0;
	$monttotal=0;
	$i=0;
	$j=0;

    foreach ($donnees as $key => $donnee) {

        $matr=$donnee->matricule;
					if($matr!==$matr2){
						$j++;

						echo $tot;
					$presta=$donnee->codpresta;
					if($presta!==$presta2 ){
                        $infos_presta = $all_model->get_table_where('presta','codpresta',trim($donnee->codpresta));

                        if(!empty($infos_presta[0])){
                            $nompres=$infos_presta[0]->nompresta;
                        }else{
                            $nompres='';
                        }


						echo "<div  style=\"width:100%; text-align:center\"><font style=\"font-size:17px;
				  text-align:left\"><strong> PRESTATAIRE : ".$donnee->codpresta."---".$nompres."</strong></font></div>";

				  $presta2=$donnee->codpresta;
				  $montotal=0;
						}

				  echo "<div l style=\"width:100%; text-align:left\"><font style=\"font-size:15px;
				  text-align:left\">".$j."_/ ".$donnee->matricule."--".$donnee->nomassure."</font></div>
				  <table width=\"100%\" class=\"order table table-bordered table-condensed\" align=\"right\" >
            	<thead class=\"thead\">
                <th class=\"td\">GARANTIE</th>
                     <th class=\"td\">N° PRISE EN CHARGE</th>
                     <th class=\"td\">MONT REMB</th>
                     <th class=\"td\">DATE PRICHAR</th>
                     <th class=\"td\">DATE PROLONGATION</th>
                     <th class=\"td\">NB JOUR</th>
                     <th class=\"td\">MOTIF</th>
                </thead>
                <tbody>";

				  $mont=0;
					}

                    /*$infos_presta = $all_model->get_table_where('presta','codpresta',trim($donnee->codpresta));
                    $nompres=$infos_presta[0]->nompresta;
						$rec1=$connexion->prepare("SELECT nompresta FROM presta WHERE codpresta = '$row[3]'");
						$rec1->execute();
						$res1 = $rec1->fetch();
						$nompres=$res1[0];
						$rec11=$connexion->prepare("SELECT libelle FROM pathologie WHERE codpat = '$row[5]'");
						$rec11->execute();
						$res11 = $rec11->fetch();
						$libpat=$res11[0];*/
								echo "<tr>
										<td>".$donnee->codgaran."</td>
										<td>".$donnee->numpch."</td>
										<td>".number_format($donnee->montremb,0,',',' ')."</td>
										<td>".date_fr($donnee->datepch)."</td>
										<td>".date_fr($donnee->dateprol)."</td>
										<td>".$donnee->sejour."</td>
										<td>".$donnee->motifhosp."</td>
									  </tr>";
								  $i++;

				  $mont=$mont+$donnee->montremb;
				  $montotal=$montotal+$donnee->montremb;
				  $monttotal=$monttotal+$donnee->montremb;


					$tot ="</tbody></table>";
					$matr2=$donnee->matricule;
    }



    echo $tot;
	echo "<div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
				  text-align:left\">Nombre de ligne :".$i."</font></div>"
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
