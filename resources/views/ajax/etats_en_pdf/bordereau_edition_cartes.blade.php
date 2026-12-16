<?php use App\Models\All_model; $all_model = new All_model(); ?>
@if(!empty($donnees))
<title>Bordereau édition cartes</title>
<table width="100%" style="border:none; margin-bottom:0;">
    <tr>
        <td style="border:none;">
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
        </td>
        <td style="border:none; text-align:right; font-size:14px; color:#3586ff; font-weight:600;">
            {{ date('d/m/Y') }}<br/>
            <span style="font-size:13px; color:#888;">Bordereau d'édition des cartes</span>
        </td>
    </tr>
</table>
<div style="text-align:center; margin: 10px 0 18px 0;">
    <span style="font-size:18px; font-weight:700; color:#3586ff; letter-spacing:1px; border: 1px solid #3586ff; padding: 5px 10px;  ">BORDEREAU D'ÉDITION DES CARTES</span>
</div>
<?php
    $numfam1=0;
    $i=0;
    $j=0;
    foreach ($donnees as $key => $donnee) {
    $numfam2=$donnee->numfam;
    if($numfam1!==$numfam2){
        $j++;
        $numfam1=$donnee->numfam;
        echo "</tbody>
            </table>
            <br/>
            <div style=\"width:100%; text-align:left; margin:10px 0 6px 0;\"><span style=\"font-size:15px; color:#3586ff; font-weight:600;\">".$j.". NUMÉRO FAMILLE : ".$numfam2."</span></div>
            <table width=\"100%\" class=\"table-bordereau\">
                <thead>
                    <tr>
                        <th>MATRICULE</th>
                        <th>FAMILLE</th>
                        <th>ASSURÉ</th>
                        <th>DATE NAISSANCE</th>
                        <th>DATE ADHÉSION</th>
                        <th>FILIATION</th>
                        <th>DÉCHARGE</th>
                    </tr>
                </thead>
                <tbody>";
    }
                echo "<tr>
                        <td style=\"text-align:center;\">".$donnee->matricule."</td>
                        <td style=\"text-align:center;\">".$donnee->numfam."</td>
                        <td>".$donnee->nomassure."</td>
                        <td style=\"text-align:center;\">".date_fr($donnee->datenais)."</td>
                        <td style=\"text-align:center;\">".date_fr($donnee->datadh)."</td>
                        <td style=\"text-align:center;\">".$donnee->libfiliation."</td>
                        <td></td>
                    </tr>";
                $i++;

                }
        ?>
        </tbody>
    </table>
</br>
<div style="width:100%; text-align:left; margin-top:18px;">
    <?php $infos_compagnie = $all_model->get_table_where('compagnie','codcomp',$donnee->codcomp) ; ?>
    <span style="font-size:14px; color:#222; font-weight:600;">COMPAGNIE :</span> <span style="font-size:14px; color:#3586ff; font-weight:600;"> <?php echo $infos_compagnie[0]->libcomp ?> </span><br/>
    <span style="font-size:14px; color:#222; font-weight:600;">CLIENT :</span> <span style="font-size:14px; color:#3586ff; font-weight:600;"> <?php echo $donnee->nomcli ?></span><br/>
    <?php if($donnee->polrempl){echo "<span style=\"font-size:14px; color:#222; font-weight:600;\">Police</span> <strong style=\"color:#3586ff;\"> $donnee->polrempl :</strong> "; }?> <span style="font-size:14px; color:#222; font-weight:600;"> <?php echo $j ?> Famille(s) ; <?php echo $i ?> Membre(s)</span>
</div>
<br/>
<br/>
<br/>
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
                Aucune carte a imprimer pour les critères que vous avez renseigné.<br>
            </td>
        </tr>
    </table>
@endif

<style type="text/css">
    table, caption, th, td {
        border: 1px solid #b5d6f6;
        border-collapse: collapse;
        font-size: 13px;
        font-family: 'Segoe UI', Arial, sans-serif;
    }
    caption, th, td {
        padding: 6px 4px;
    }
    caption {
        background-color: #eaf6ff;
        color: #3586ff;
        font-size: 15px;
        font-weight: 600;
        letter-spacing: 1px;
    }
    th {
        background-color: #eaf6ff;
        color: #3586ff;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 1px;
    }
    .table-bordereau tr:nth-child(even) td {
        background: #f7fbff;
    }
    .table-bordereau tr:nth-child(odd) td {
        background: #fff;
    }
    .table-bordereau td {
        color: #222;
    }
</style>
