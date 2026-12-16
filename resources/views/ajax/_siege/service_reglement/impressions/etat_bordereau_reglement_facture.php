<?php
    use App\Models\All_model; $all_model = new All_model();
?>

<title>Etat du bordereau de règlement</title>
<!-- ORIENTATION DE LA PAGE EN PAYSAGE -->
<style>
    @page { size: landscape; }
</style>
<?php if((session()->get('userdata')['user_codpresta'] == 1)&&($num_cheque)){ ?>
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="<?=config('app.url');?>/public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
            <td>
                <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #e1f4fb;">
                    <tr>
                        <td>
                            <span style="font-size: 13pt;">
                                <strong><center>BORDEREAU DE REGLEMENT DE FACTURE</center></strong>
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
    <table width="100%" border="0" align="center">
        <tr style="font-size: 11pt;">
            <td colspan="3" valign="top">
                N° DE CHEQUE : <strong><?=$num_cheque;?></strong>
            </td>
        </tr>
        <tr style="font-size: 11pt;">
            <td colspan="3" valign="top">
                PRESTATAIRE : <strong><?=$nompresta;?></strong>
            </td>
        </tr>
    </table>
    <br>
        <?php
            $i = 0;
            $total_cheque = 0;
            $total_regle = 0;
            foreach($tableau_fusionne_des_donnees as $value0)
            {
        ?>
        <table width="100%" border="1" style="border-collapse: separate; border: 0px solid black; border-spacing: 0;">
            <tr style="background: #e1f4fb; font-weight: bold; font-size: 11pt;">
                <td colspan="9"><center>N° DE REGLEMENT : <?=$value0[0]->numregle;?></center></td>
            </tr>
            <tr style="background: #e1f4fb; font-weight: bold; font-size: 11pt;">
                <td width="200px">Client</td>
                <td width="120px">Référence Facture</td>
                <td width="90px">N° Sinistre</td>
                <td width="100px">N° Règlement</td>
                <td width="80px">Date Dépôt</td>
                <td width="110px">Montant Sinistre</td>
                <td width="100px">Montant Payé</td>
                <td width="100px">Montant Rejet</td>
                <td width="90px">Date Chèque</td>
            </tr>
        <?php
                foreach($value0 as $value)
                {
                    $date_cheque = $all_model->get_field_by_id('reglement', 'datecheq', 'numregle', $value->numregle);
        ?>
                    <tr style="font-size:9pt;">
                        <td><?=$value->nomcli;?></td>
                        <td><?=$value->refact;?></td>
                        <td><?=$value->numrecep;?></td>
                        <td><?=$value->numregle;?></td>
                        <td><?=date_fr($value->datdep);?></td>
                        <td><?=number_format($value->montantsin, 0, ',', '.') ?? "0";?></td>
                        <td><?=number_format($value->montpaye, 0, ',', '.') ?? "0";?></td>
                        <td><?=number_format($value->montrejet, 0, ',', '.') ?? "0";?></td>
                        <td><?=date_fr($date_cheque);?></td>
                    </tr>
        <?php 
                    $total_regle += $value->montpaye;
                    $i++;
                }
        ?>
            <tr style="background: #e1f4fb; font-weight: bold; font-size: 11pt;">
                <td colspan="6"><center>MONTANT TOTAL DU REGLEMENT N° <?=$value->numregle;?></center></td>
                <td><?=number_format($total_regle, 0, ',', '.') ?? "0";?></td>
                <td colspan="2"></td>
            </tr>
        </table>
        <?php
            $total_cheque += $total_regle;
            $total_regle = 0;
        ?>
        <br>
        <?php
            } 
        ?>
        <span style="font-size: 10pt;"><i>Nombre de ligne(s) : <?=$i;?>.</i></span>
        <br>
        <br>
        <table width="100%" border="0" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #e1f4fb;">
            <tr>
                <td>
                    <span style="font-size: 13pt;">
                        <center>MONTANT TOTAL DU CHEQUE <?=$num_cheque;?> : <strong><?=number_format($total_cheque, 0, ',', '.') ?? "0";?> F.CFA</strong></center>
                    </span>
                </td>
            </tr>
        </table>
<?php }else{ ?>
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="<?=config('app.url');?>/public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
            <td align="right"></td>
        </tr>
        <tr>
            <td valign="top">
                <br>
                Aucun bordereau trouvé.
            </td>
        </tr>
    </table>
<?php } ?>