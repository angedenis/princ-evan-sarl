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
        @if($codcomp)
        <td>COMPAGNIE : {{ $libcomp }}</td>
        @endif
        @if($nomcli)
        <td>CLIENT : {{ $nomcli }}</td>
        @endif
    </tr>
</table>
<br/>
<table width="100%">
    <thead>
        <th>TRANCHE</th>
        <th>POPULATION GLOBALE</th>
        <th>TAUX POPULATION</th>
        <th>POPULATION TRANCHE</th>
        <th>CONSOMMATIONS</th>
        <th>TAUX CONSOMMATION</th>
        <th>COUT MOYEN</th>
    </thead>
    <tbody>
<?php

if($numcli)
{

    $debut[1]=0;$fin[1]=14;
    $debut[2]=15;$fin[2]=24;
    $debut[3]=25;$fin[3]=34;
    $debut[4]=35;$fin[4]=44;
    $debut[5]=45; $fin[5]=54;
    $debut[6]=55;$fin[6]=500;


	 $ttauxp=0;
	 $ttauxc=0;


	for ($i=1; $i<7; $i++)
	{

		$tranche="[".$debut[$i]."-".$fin[$i]."]";
		$an1=$anpresent-$debut[$i];
		$date1=$an1."-".$date;
		$an2=$anpresent-$fin[$i];
		$date2=$an2."-".$date;

		//nombre total de population par tranche pour un client
		$infos_poptranche = $all_model->get_population_par_tranche($numcli,$date1,$date2);
		$poptranche=$infos_poptranche[0]->nombre;

		//nombre de population par tranche ayant consommé sur une periode et leur conso
		$infos_poptrancheconso= $all_model->get_conso_population_par_tranche($numcli,$date1,$date2,$datedebut,$datefin);
		$poptrancheconso=$infos_poptrancheconso[0]->nombre;
		$consomation=$infos_poptrancheconso[0]->somme;

		$tauxpop= ($poptranche*100)/$poptotal;
		$tauxconso=($consomation*100)/$consototal;
		$ttauxp=$ttauxp+$tauxpop;
		$ttauxc=$ttauxc+$tauxconso;
		$coutmoyen=($consomation/$poptranche)*100;

				if ($i==6)
				{
					$tranche="[55 ans et plus]";
				}

					echo "<tr>
						<td>".$tranche."</td>
						<td style=\"text-align:center\">".$poptranche."</td>
						<td style=\"text-align:center\">".round($tauxpop, 2)."</td>
						<td style=\"text-align:center\">".$poptrancheconso."</td>
						<td style=\"text-align:right\">".number_format($consomation,0,',',' ')."</td>
						<td style=\"text-align:center\">".round($tauxconso, 2)."</td>
						<td style=\"text-align:right\">".number_format(round($coutmoyen, -2),0,',',' ')."</td>
					  </tr>";


	}

	echo "<tr>
						<td></td>
						<td style=\"text-align:center\">".$poptotal."</td>
						<td style=\"text-align:center\">".round($ttauxp, 2)."</td>
						<td></td>
						<td></td>
						<td style=\"text-align:center\">".round($ttauxc, 2)."</td>
						<td></td>
					  </tr>";


}else if($codcomp){

    $debut[1]=0;$fin[1]=14;
    $debut[2]=15;$fin[2]=24;
    $debut[3]=25;$fin[3]=34;
    $debut[4]=35;$fin[4]=44;
    $debut[5]=45; $fin[5]=54;
    $debut[6]=55;$fin[6]=500;

    //nombre total de population  pour un client
    $sqltotal = $all_model->get_all_population_par_tranche($codcomp);
	$poptotal=$sqltotal[0]->nombre;
    //consommation total de la population une une periode pour un client
    $resconso = $all_model->get_all_conso_population_par_tranche($codcomp,$datedebut,$datefin);
	$consototal=$resconso[0]->montant;

    $ttauxp=0;
    $ttauxc=0;


    for($i=1; $i<7; $i++){

            $tranche="[".$debut[$i]."-".$fin[$i]."]";

            $an1=$anpresent-$debut[$i];
            $date1=$an1."-".$date;
            $an2=$anpresent-$fin[$i];
            $date2=$an2."-".$date;

            //nombre total de population par tranche pour un client
            $res = $all_model->get_nbre_total_population_par_tranche($codcomp,$date2,$date1);
            $poptranche=$res[0]->nbre;

            //nombre de population par tranche ayant consommé sur une periode et leur conso
            $res1 = $all_model->get_nbre_population_par_tranche($codcomp,$date2,$date1,$datedebut,$datefin);
            $poptrancheconso=$res1[0]->nbre;
            $consomation=$res1[0]->montant;

            $tauxpop= ($poptranche*100)/$poptotal;
            $tauxconso=($consomation*100)/$consototal;
            $ttauxp=$ttauxp+$tauxpop;
            $ttauxc=$ttauxc+$tauxconso;
            $coutmoyen=($consomation/$poptranche)*100;

                    if ($i==6)
                    {
                        $tranche="[55 ans et plus]";
                    }

                        echo "<tr>
                            <td>".$tranche."</td>
                            <td style=\"text-align:right\">".$poptranche."</td>
                            <td style=\"text-align:right\">".round($tauxpop, 2)."</td>
                            <td style=\"text-align:right\">".$poptrancheconso."</td>
                            <td style=\"text-align:right\">".number_format($consomation,0,',',' ')."</td>
                            <td style=\"text-align:right\">".round($tauxconso, 2)."</td>
                            <td style=\"text-align:right\">".number_format(round($coutmoyen, -2),0,',',' ')."</td>
                        </tr>";


        }

        echo "<tr>
                <td></td>
                <td style=\"text-align:right\">".$poptotal."</td>
                <td style=\"text-align:right\">".round($ttauxp, 2)."</td>
                <td></td>
                <td></td>
                <td style=\"text-align:right\">".round($ttauxc, 2)."</td>
                <td></td>
            </tr>";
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
                Aucune liste disponible pour les critères que vous avez renseigné.<br>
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
