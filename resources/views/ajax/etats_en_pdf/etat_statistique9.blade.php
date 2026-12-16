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
	$matr2=0;
	$nbon2=0;
	$tot="";
	$id=0;
	$monttotal=0;
	$i=0;
	$j=0;

    foreach($donnees as $key => $donnee) {

        $nbon=$donnee->numbonanal;
		if($nbon!==$nbon2 ){
			$j++;
			echo $tot;
			$matr=$donnee->matricule;
            
			if($matr!==$matr2 ){
						echo "<div  style=\"width:100%; text-align:center\"><font style=\"font-size:17px;
				  text-align:left\"><strong> ASSURE : ".$donnee->matricule."---".$donnee->nomassure."</strong></font></div>";
						$matr2=$donnee->matricule;
			}
				  echo "<div  style=\"width:100%; text-align:left\"><font style=\"font-size:15px;
				  text-align:left\">".$j."_/NUMBONANAL : ".$donnee->numbonanal."</font></div>
				  <table width=\"100%\" class=\"order table table-bordered table-condensed\" align=\"right\" >
            	<thead class=\"thead\">
                     <th class=\"td\">DATE BON</th>
                     <th class=\"td\">AFFECTION</th>
                     <th class=\"td\">MEDTRAITANT</th>
                     <th class=\"td\">EXAMENS</th>
                </thead>
                <tbody>";
				  $tot="</tbody></table>";
				  $mont=0;
		}

                    $infos_examen = $all_model->get_table_where('examen','numexam',trim($donnee->numexam));
                    if(!empty($infos_examen[0])){
                        $denomination=$infos_examen[0]->denomination;
                    }else{
                        $denomination='';
                    }


								echo "<tr>
										<td>".date_fr($donnee->datebon)."</td>
										<td>".$donnee->libaffection."</td>
										<td>".$donnee->medtraitrant."</td>
										<td>".$denomination."</td>
									  </tr>";
								  $i++;

					$nbon2=$donnee->numbonanal;
	}
?>
        </tbody> 
   </table>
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
