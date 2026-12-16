<?php
    use App\Models\All_model; $all_model = new All_model();
    // var_dump($donnees); exit;
?>

<title>Liste des agences optiques</title>
<!-- ORIENTATION DE LA PAGE EN PAYSAGE -->
<style>
    /* @page { size: landscape; } */
</style>
<table width="100%" border="0" align="center">
    <tr>
        <td valign="top">
            <img style="width: 130px; height: 50px; border-radius: 5px;" src="<?=config('app.url');?>public{{config('app.url')}}public/{{config('app.url')}}public/thm/img/logoweb.png">
            <font size="+1" color="#0000CC"><center></center></font>
        </td>
        <td>
            <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #e1f4fb;">
                <tr>
                    <td>
                        <span style="font-size: 13pt;">
                            <strong><center>LISTE DES AGENCES D'OPTIQUE</center></strong>
                        </span>
                    </td>
                </tr>
            </table>
        </td>
        <td align="right">
            <font style="font-size: 10pt;"><?=date_fr(dateheure(3));?> </font>
        </td>
    </tr>
</table>
<br>
<br>
<table width="100%" border="1" style="border-collapse: separate; border: 0px solid black; border-spacing: 0;">
    <tr style="background: #e1f4fb; font-weight: bold; font-size: 11pt;">
        <td>PRESTATAIRE</td>
        <td>QUARTIER</td>
        <td>PLAFOND</td>
        <td>CONTACT</td>
    </tr>
<?php
    foreach($donnees as $value)
    {
?>
        <tr>
            <td>
                <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 10pt; font-weight: bold;"><?=$value->nompresta;?> (<?=$value->nomcommune;?>)</span>
            </td>
            <td>
                <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 10pt;"><?=$value->quartier;?></span>
            </td>
            <td>
                <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 10pt;"><?=number_format($value->plafond, 0, ',', '.') ?? "0";?></span>
            </td>
            <td>
                <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 10pt;"><?=$value->tel;?></span>
            </td>
        </tr>
<?php 
        
    }
?>
</table>
<span style="font-size: 10pt;"><i>Nombre de bon(s) : .</i></span>