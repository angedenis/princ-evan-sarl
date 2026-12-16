<?php use App\Models\All_model; $all_model = new All_model(); ?>
@if(!empty($donnees))
<title>Etats statistiques</title>
<table width="100%">
    <tr>
        <td>
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
        </td>
        <td>
            Période de recherche concernée : De l'an {{ $datedebut }} A l'an {{ $datefin }}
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
<table width="100%" class="order table table-bordered table-condensed" align="right">
    <thead class="thead">
    <?php
    if($numcli){
        echo "<th class=\"td\">NUMFAMILLE</th>
            <th class=\"td\">ASSURE PRINCIPAL</th>";

        for($j=0;$j<$nbreannee; $j++){$annee=$anneed+$j;
            echo "<th class=\"td\">".$annee."</th>";
            $tannuel[$j]=0;
        }

        echo "<th class=\"td\">TOTAL </th>
    </thead>
    <tbody>";

    $i=0;

    foreach ($donnees as $key => $donnee) {

        echo "<tr>
                <td>".$donnee->numfam."</td>
                <td>".$donnee->matricule."----".$donnee->nomassure."</td>";

                $tconso=0;

                for($j=0;$j<$nbreannee; $j++){//AND decompt.datsoin LIKE '$annee%'
                    $annee=$anneed+$j;

                    $donnee_bis = $all_model->get_etat_statistiques_13_bis($annee,$donnee->numfam);
                    $conso = $donnee_bis[0]->montremb;

                    echo "<td>".number_format($conso,0,',',' ')."</td>";
                    $tconso=$tconso+$conso;
                    $tannuel[$j]=$tannuel[$j]+$conso;
                }

                echo "<td>".number_format($tconso,0,',',' ')."</td>
                        </tr>";
                $i++;
    }

    echo "<tr >
    <td colspan=\"2\" style=\"text-align:right\">TOTAL  ANNUEL ".$nomcli.": </td>";
    $tconsoannuel=0;
    for($j=0;$j<$nbreannee; $j++)
    {
    echo "<td>".number_format($tannuel[$j],0,',',' ')."</td>";
    $tconsoannuel=$tconsoannuel+$tannuel[$j];
    }
    echo "<td>".number_format($tconsoannuel,0,',',' ')."</td>
    </tr>";

    echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"font-size:14px;
        text-align:left\">Nombre de ligne :".$i."</font></div>";

    }
    ?>
    </tbody>
</table>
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
