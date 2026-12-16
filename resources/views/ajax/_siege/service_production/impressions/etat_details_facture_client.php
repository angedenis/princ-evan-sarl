<?php
    use App\Models\All_model; $all_model = new All_model();
?>

<title>Détails de la facture N° <?=$num_facture;?></title>
<!-- ORIENTATION DE LA PAGE EN PAYSAGE -->
<style>
    @page { size: landscape; }
    body{ font-family: "Segoe UI", Roboto, Arial, sans-serif; color:#0f172a; }
    .vue-wrap{ position: relative; padding: 0; }
    .vue-card{
        background: #fff;
        border-radius: 16px;
        /* box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08); */
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    .vue-header{
        display:flex;
        /* align-items:center; */
        /* justify-content: space-between; */
        padding: 4px 6px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color:#fff;
    }
    .vue-title{ font-weight: 700; font-size: 13pt; letter-spacing: .2px; }
    .vue-subtitle{ font-size: 9.5pt; opacity: .9; }
    .vue-badge{ background: rgba(255,255,255,.18); border:1px solid rgba(255,255,255,.35); padding:6px 10px; border-radius:999px; font-size:9pt; font-weight:600; }
    .vue-table{ width:100%; border-collapse: collapse; }
    .vue-table th{
        background:#eef2ff;
        color:#1e1b4b;
        text-transform: uppercase;
        font-size: 9pt;
        letter-spacing: .3px;
        padding:8px 6px;
        border-bottom: 1px solid #c7d2fe;
    }
    .vue-table td{
        font-size:9pt;
        padding:7px 6px;
        border-bottom: 1px solid #e2e8f0;
    }
    .vue-table tr:nth-child(even) td{ background:#f8fafc; }
    .vue-total td{ font-weight: 700; background:#e0f2fe; }
    .auth-sticker{
        position:absolute;
        top: 8px;
        right: 12px;
        width: 86px;
        height: 86px;
        border-radius: 50%;
        background: #fff;
        /* box-shadow: 0 6px 16px rgba(15, 23, 42, 0.18); */
        border: 2px solid #e2e8f0;
        display:flex;
        /* align-items:center; */
        /* justify-content:center; */
        /* flex-direction: column; */
        text-align:center;
    }
    .auth-sticker img{ width: 56px; height: 22px;  }
    .auth-sticker span{ font-size: 7.5pt; font-weight: 700; color:#1e40af; }
</style>
<?php if((session()->get('userdata')['user_codpresta'] == 1)&&($num_facture)){ ?>
    <div class="vue-wrap">
        <!-- <div class="auth-sticker">
            <img src="/public/thm/img/logoweb.png" alt="Logo">
            <span>Authentique</span>
        </div> -->
        <div class="vue-card">
            <div class="vue-header">
                <div>
                    <div class="vue-title"><?=$donnees[0]->nomcli ?? $donnees[0]->nomsouscli;?></div>
                    <div class="vue-subtitle">Détails de facture · N° <?=$donnees[0]->numfacture ?? "";?></div>
                </div>
                <div class="vue-badge">SOGEMAD • Officiel</div>
            </div>
            <div style="padding: 6px 10px;">
                <div style="text-align:center; font-weight:700; color:#1e293b; margin: 0 0 6px 0;">
                    LISTE DES ASSURÉS COUVERTS PAR LE FONDS ASSURANCE SANTÉ
                </div>
                <table class="vue-table">
                    <tr>
                        <th>#</th>
                        <th>Matricule</th>
                        <th>Nom et Prénoms</th>
                        <th>Option et Taux</th>
                        <th>Cotisation</th>
                        <th>Surcotisation</th>
                        <th>Adhésion</th>
                        <th>Total Cotisation</th>
                    </tr>
        <?php
            $i = 1;
            $total_cotisation = 0;
            $total_surcotise = 0;
            $total_adhesion = 0;
            $total_primeprel = 0;
            foreach($donnees as $value)
            {
        ?>
                <tr>
                    <td><?=$i++;?></td>
                    <td><?=$value->matprel ?? "0000";?></td>
                    <td><?=$value->nomassure ?? "";?></td>
                    <td><?=$value->libprod ?? "";?></td>
                    <td><?=number_format($value->cotisation, 0, ',', '.') ?? "0";?></td>
                    <td><?=number_format($value->surcotise, 0, ',', '.') ?? "0";?></td>
                    <td><?=number_format($value->adhesion, 0, ',', '.') ?? "0";?></td>
                    <td><?=number_format($value->surcotise + $value->cotisation + $value->adhesion, 0, ',', '.') ?? "0";?></td>
                </tr>
        <?php
                $total_cotisation = $total_cotisation + $value->cotisation;
                $total_surcotise = $total_surcotise + $value->surcotise;
                $total_adhesion = $total_adhesion + $value->adhesion;
                $total_primeprel = $total_primeprel + $value->surcotise + $value->cotisation + $value->adhesion;
            }
        ?>
                    <tr class="vue-total">
                        <td colspan="4">TOTAL</td>
                        <td><?=number_format($total_cotisation, 0, ',', '.') ?? "0";?></td>
                        <td><?=number_format($total_surcotise, 0, ',', '.') ?? "0";?></td>
                        <td><?=number_format($total_adhesion, 0, ',', '.') ?? "0";?></td>
                        <td><?=number_format($total_primeprel, 0, ',', '.') ?? "0";?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
<?php }else{ ?>
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img style="width: 130px; height: 50px; border-radius: 5px;" src="{{config('app.url')}}public/thm/img/logoweb.png">
                <font size="+1" color="#0000CC"><center></center></font>
            </td>
            <td align="right"></td>
        </tr>
        <tr>
            <td valign="top">
                <br>
                Aucune facture trouvée.
            </td>
        </tr>
    </table>
<?php } ?>
