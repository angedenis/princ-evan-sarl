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
	$codprod2=0;
	$tot="";
	$total="";
	$id=0;
	$montotal=0;
	$monttotal=0;
	$i=0;
	$l=0;
	$j=0;

    foreach($donnees as $key => $donnee){
            $codprod=$donnee->codprod;
            if($codprod!==$codprod2){

                $j++;
                echo $tot;
                echo "<div style=\"width:100%; text-align:left\"><font style=\"text-align:left\">".$j."_/ ".$donnee->codprod."---".$donnee->libprod."</font></div>
                        <table width=\"100%\" class=\"order table table-bordered table-condensed\" align=\"right\" >
                        <thead class=\"thead\">
                        <th class=\"td\">N° </th>
                        <th class=\"td\">ASSURE</th>
                        <th class=\"td\">CONSOMMATIONS</th>
                        </thead>
                    <tbody>";

                    $mont=0;
            }

            $l++;

            $consomation=$donnee->montant;

            echo "<tr>
                    <td>".$l."</td>
                    <td>".$donnee->adherant."</td>
                    <td>".number_format($consomation,0,',',' ')."</td>
                </tr>";

            $i++;

            $mont=$mont+$donnee->montant;
            $monttotal=$monttotal+$donnee->montant;

            $tot ="<tr bgcolor=\"#Cccccc\" style=\"font-weight: bold;\">
                        <td colspan=\"2\" style=\"text-align:right\">TOTAL ".$donnee->codprod."-".$donnee->libprod."</td>
                        <td >".number_format($mont,0,',',' ')." </td>
                    </tr></tbody></table>";
                                    $codprod2=$donnee->codprod;
        }

            echo $tot;
            echo "<div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
                                text-align:left\">Nombre de ligne : ".$i."</font></div>";
            echo "<div  style=\"width:100%; text-align:center; \"><font style=\"text-align:left\">TOTAL GENERALE DE LA REQUETTE :".number_format($monttotal,0,',',' ')."</font></div>";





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
