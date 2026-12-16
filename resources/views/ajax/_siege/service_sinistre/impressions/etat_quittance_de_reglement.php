<?php
    use App\Models\All_model; $all_model = new All_model();
?>

<title>Etat de la quittance de règlement n° <?=$numregle ?? "";?></title>
 
<style>
    .etat-header {
        display: flex;
        /*align-items: center;*/
        /*justify-content: space-between;*/
        border-bottom: 2px solid #0056b3;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    .etat-logo {
        width: 130px;
        height: 50px;
        border-radius: 5px;
        background: #fff;
    }
    .etat-title {
        font-size: 22pt;
        color: #0056b3;
        font-weight: bold;
        text-align: right;
    }
</style>
<?php $user_codpresta_safe = isset($user_codpresta) ? $user_codpresta : null; ?>
<?php if(($user_codpresta_safe == 1) && (is_countable($result) && count($result) > 0)){ ?>
    <div class="etat-header">
	<img class="etat-logo" src="<?= url('public/thm/img/logoweb.png') ?>" alt="Logo">
    <div class="etat-title">
        QUITTANCE DE REGLEMENT N° <span style="font-size: 18pt; font-weight: bold; color: #222;"><?=$numregle ?? "";?></span>
        <div style="font-size: 10pt; color: #0056b3; margin-top: 8px;">
            Editée par <?=$nomuser;?> | Validée par <?=$validateur;?> | Editée le <?=date_fr(dateheure(3));?>
        </div>
    </div>
</div>
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top" align="">
                <font style="font-size: 9pt;">Editée par <?=$nomuser;?> </font><br>
                <font style="font-size: 9pt;">Validée par <?=$validateur;?> </font><br>
                <font style="font-size: 9pt; text-align: center;">Editée le <?=date_fr(dateheure(3));?> </font>
            </td>
            <td></td>
            <td align="right">
                <span style="font-size: 12pt;">QUITTANCE DE REGLEMENT N°</span> <strong><span style="font-size: 13pt; font-weight: bold;"><?=$numregle ?? "";?></span></strong>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="0" align="center">
        <tr>
            <td>
                <center><span style="font-size: 14pt; font-weight: bold;"><?=$nom_affiche;?></span></center>
            </td>
        </tr>
    </table>
    <div style="">
        <div style="font-weight: bold; color: #0056b3; font-size: 15pt; margin-bottom: 10px;">Attestation de règlement</div>
        <div style="line-height: 1.7;">
            Je/nous soussigné(s), <span style="font-weight:bold; color:#0056b3;"><?=$nom_affiche;?></span>,<br>
            reconnais/reconnaissons avoir reçu de <span style="font-weight:bold; color:#0056b3;">SOGEMAD-CA</span>,<br>
            payant au nom et en l'acquit de <span style="font-weight:bold; color:#0056b3;"><?=$nom_affiche;?></span>,<br>
            la somme de <span style="font-weight:bold; color:#b38f00; font-size: 15pt;"><?=number_format($som_montremb, 0, ',', '.');?></span> FCFA<br>
            <span style="font-style: italic; color: #0056b3; font-size: 12pt;">(<?=chiffre_vers_lettre($som_montremb);?>)</span><br>
            pour solde de frais relatifs aux prestations correspondant aux factures ci-dessous.
        </div>
    </div>
    <style>
        .etat-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 11pt;
        }
        .etat-table th {
            background: #e1f4fb;
            color: #0056b3;
            font-weight: bold;
            border-bottom: 2px solid #0056b3;
            padding: 8px;
        }
        .etat-table td {
            background: #f8fafd;
            border-bottom: 1px solid #dbeaf5;
            padding: 8px;
        }
        .etat-total {
            background: #e1f4fb;
            color: #0056b3;
            font-weight: bold;
            font-size: 12pt;
            text-align: center;
            border-top: 2px solid #0056b3;
        }
        .etat-footer {
            margin-top: 40px;
            font-size: 10pt;
            color: #888;
            border-top: 1px solid #dbeaf5;
            padding-top: 10px;
        }
    </style>
    <table class="etat-table">
        <tr>
            <th>N° SINISTRE</th>
            <th>REFERENCE FACTURE</th>
            <th>DATE DEPOT</th>
            <th>MONTANT PAYE</th>
            <th>MONTANT EXCLU</th>
            <th>CLIENT</th>
        </tr>
        <?php
            $total_paye = 0;
            $total_exclu = 0;
            $i = 0;
            foreach($result as $value)
            {
        ?>
            <tr>
                <td><?=$value->numrecep;?></td>
                <td><?=$value->refact;?></td>
                <td><?=date_fr($value->datdep);?></td>
                <td style="color:#0056b3; font-weight:bold; text-align:center;"><?=number_format($value->montsoin, 0, ',', '.');?></td>
                <td style="color:#b38f00; font-weight:bold; text-align:center;"><?=number_format($value->montexcl, 0, ',', '.');?></td>
                <td><?=$value->nomcli;?></td>
            </tr>
        <?php
                $total_paye += $value->montsoin;
                $total_exclu += $value->montexcl;
                $i++;
            }
        ?>
        <tr class="etat-total">
            <td colspan="3"><center>MONTANT TOTAL DU REGLEMENT N° <?=$numregle ?? "";?></center></td>
            <td><?=number_format($total_paye, 0, ',', '.') ?? "0";?></td>
            <td><?=number_format($total_exclu, 0, ',', '.') ?? "0";?></td>
            <td></td>
        </tr>
        </table>
    <div class="etat-footer">
        <div style="text-align:right; color:#0056b3; font-size:11pt;">FAIT A ABIDJAN LE <?=date_fr(dateheure(3));?></div>
        <div style="margin-top:10px;">
            <span style="font-weight: bold; color:#0056b3; font-size: 11pt;"><u>NB</u> :</span>
            <span style="font-weight: bold; color:#0056b3; font-size: 11pt;">
                Dès réception du chèque, le prestataire dispose de quinze (15) jours pour formuler une réclamation.<br>
                Passé ce délai, toute réclamation concernant ledit règlement sera irrecevable.
            </span>
        </div>
    </div>
<?php }else{ ?>
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
				<img style="width: 130px; height: 50px; border-radius: 5px;" src="file://<?= public_path('thm/img/logoweb.png') ?>">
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
