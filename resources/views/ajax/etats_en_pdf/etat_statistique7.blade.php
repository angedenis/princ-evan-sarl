<?php use App\Models\All_model; $all_model = new All_model(); ?>
@if(!empty($donnees))
<title>Etats statistiques</title>
<table width="100%">
    <tr>
        <td>
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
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
    <thead class="thead">
        <th>CLIENT</th>
        <th>POP GLOBALE ADHERENT</th>
        <th>POP GLOBALE BENEFICIAIRE</th>
        <th>POP GLOBALE/CLIENT</th>
        <th>MTPRIME</th>
        <th>TAUXCOM</th>
        <th>CODCOM</th>
    </thead>
    <tbody>
<?php
    $popglobale='';
    $popbenef='';
    $popglobaleclient='';
    $i=0;

    foreach($donnees as $key => $donnee){

        $infos_nombre_adherent = $all_model->get_nombre_adherent($donnee->numcli);
        $popglobale=$infos_nombre_adherent[0]->nombre_adherent;


        $infos_nombre_beneficiaire = $all_model->get_nombre_beneficiaire($donnee->numcli);
        $popbenef=$infos_nombre_beneficiaire[0]->nombre_beneficiaire;

		$popglobaleclient=$popglobale+$popbenef;

			echo "<tr>
					<td>".$donnee->nomcli."</td>
					<td style=\"text-align:center\">".$popglobale."</td>
					<td style=\"text-align:center\">".$popbenef."</td>
					<td style=\"text-align:center\">".$popglobaleclient."</td>
					<td style=\"text-align:right\">".number_format($donnee->mtprime,0,',',' ')."</td>
					<td style=\"text-align:center\">".$donnee->tauxcom."</td>
					<td>".$donnee->nomcom."</td>
				</tr>";
		$i++;
	}


 echo "</tbody> </table><div  style=\"width:100%; text-align:left\"><font style=\"text-align:left\">Nombre de ligne :".$i."</font></div>";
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
