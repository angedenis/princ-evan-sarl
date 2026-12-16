<?php
    use App\Models\All_model; $all_model = new All_model();
?>

<title>Etat des bons saisis sur le sinistre <?=$numrecep ?? "";?></title>
<?php if((session()->get('userdata')['user_codpresta'] == 1)&&(count($donnees_des_bons_saisis_sur_le_sinistre) > 0)){ ?>
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="<?=config('app.url');?>public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
            <td>
                <table width="100%" border="1" align="center" style="border-collapse: collapse; border: 1px dashed black; background: #e1f4fb;">
                    <tr>
                        <td>
                            <span style="font-size: 13pt;">
                                <strong><center>LISTE DES BONS DU SINISTRE <?=$numrecep ?? "";?></center></strong>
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
                <td>Numero de bon</td>
                <td>Matricule</td>
                <td>Montant des soins</td>
                <td>Montant exclu</td>
                <td>Montant remboursé</td>
            </tr>
        <?php
            $total_montremb = 0;
            $i = 0;
            foreach($donnees_des_bons_saisis_sur_le_sinistre as $value)
            {
        ?>
                <tr>
                    <td>
                        <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 10pt; font-weight: bold;"><?=$value->numbon;?></span>
                    </td>
                    <td>
                        <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 10pt;"><?=$value->matricule;?></span>
                    </td>
                    <td>
                        <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 12pt;"><span style=""><?=number_format($value->montsoin, 0, ',', '.');?> F.CFA</span></span>
                    </td>
                    <td>
                        <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 12pt;"><span style=""><?=number_format($value->montexcl, 0, ',', '.');?> F.CFA</span></span>
                    </td>
                    <td>
                        <span class="badge bg-label-primary me-1" style="width: 100%; font-size: 12pt; font-weight: bold;"><span style="color:red;"><?=number_format($value->montremb, 0, ',', '.');?> F.CFA</span></span>
                    </td>
                </tr>
        <?php
                $total_montremb += $value->montremb;
                $i++;
            }
        ?>
            <tr style="background: #e1f4fb; font-weight: bold; font-size: 11pt;">
                <td colspan="4"><center>MONTANT TOTAL DE LA FACTURE N° <?=$numrecep ?? "";?></center></td>
                <td><span style="color:red; font-size: 13pt; font-weight: bold;"><?=number_format($total_montremb, 0, ',', '.') ?? "0";?> F.CFA</span></td>
            </tr>
        </table>
        <span style="font-size: 10pt;"><i>Nombre de bon(s) : <?=$i;?>.</i></span>
<?php }else{ ?>
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="<?=config('app.url');?>public/thm/img/logoweb.png">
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
