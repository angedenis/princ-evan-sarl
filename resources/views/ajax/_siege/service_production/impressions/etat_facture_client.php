<?php
    use App\Models\All_model; $all_model = new All_model();
    $tous_mois = "";
    // var_dump($donnees); exit;
    $mois_noms = [
        1 => "Janvier",
        2 => "Février",
        3 => "Mars",
        4 => "Avril",
        5 => "Mai",
        6 => "Juin",
        7 => "Juillet",
        8 => "Août",
        9 => "Septembre",
        10 => "Octobre",
        11 => "Novembre",
        12 => "Décembre"
    ];
    $mois = $mois_noms[$donnees[0]->pmois] ?? "";
    $force_preview = isset($_GET['preview']) && $_GET['preview'] === '1';
    if($force_preview){
        $donnees = [
            (object) [
                'pmois' => 1,
                'periode' => 1,
                'datefact' => '2026-01-12',
                'numfacture' => 'SO-001-2026',
                'assurecouvert' => 123,
                'tmontbase' => 1500000,
                'tmontmaj' => 250000,
                'tadhesion' => 50000,
                'nomcli' => 'Client Démo'
            ]
        ];
        $num_facture = $donnees[0]->numfacture;
    }
    $decoup_date_facture = explode('-', $donnees[0]->datefact);
    $decoup_date_fin = $decoup_date_facture[0]; // conserve uniquement l'année (format YYYY-MM-DD)
    $decoup_facture = explode('/', $donnees[0]->numfacture);

    if($donnees[0]->periode == 1)
    {
        $periode_display = $mois;
        $suite_message = "<strong>".$mois."</strong>";
    }
    else
    {
        $mois_debut = $mois_noms[$donnees[0]->pmois];
        $mois_fin_num = $donnees[0]->pmois + $donnees[0]->periode - 1;
        if($mois_fin_num > 12) $mois_fin_num -= 12; // in case of wrap around, but assuming not
        $mois_fin = $mois_noms[$mois_fin_num];
        $periode_display = $mois_debut . " à " . $mois_fin;

        for($i=$donnees[0]->pmois; $i<=$donnees[0]->periode+$donnees[0]->pmois-1; $i++)
        {
            $mois_num = $i;
            if($mois_num > 12) $mois_num -= 12;
            $mois = " " . $mois_noms[$mois_num];
            $tous_mois = $tous_mois.$mois;
        }

        $suite_message = "des mois de <strong>".$tous_mois."</strong>";
    }
    # var_dump($donnees); exit;
?>

<style>
    body {
        font-family: 'Segoe UI', 'Roboto', 'Open Sans', sans-serif;
        color: black;
        margin: 0;
        padding: 0;
        background: linear-gradient(135deg, #f0f4ff 0%, #f8faff 100%);
    }

    .invoice-wrapper {
        max-width: 950px;
        margin: 20px auto;
        padding: 0;
        background: white;
        min-height: 100vh;
        border-radius: 12px;
        overflow: hidden;
        /* border-top: 6px solid #0f3a7d; */
    }

    .header-section {
        background: linear-gradient(135deg, #0f3a7d 0%, #1e40af 100%);
        padding: 32px 28px;
        color: white;
        text-align: center;
        border-bottom: 2px solid #0f3a7d;
    }

    .header-date {
        font-size: 11pt;
        opacity: 0.9;
        margin-bottom: 8px;
        letter-spacing: 0.5px;
    }

    .header-title {
        font-size: 18pt;
        font-weight: 800;
        letter-spacing: 0.7px;
        margin: 0;
        text-transform: uppercase;
    }

    .content-section { padding: 32px 28px; }

    .section-spacer { margin: 18px 0; }

    .meta-table, .title-table { width: 100%; border-spacing: 0; }

    .meta-table td {
        text-align: right;
        font-size: 11pt;
        color: #666;
        padding: 6px 0;
        font-weight: 500;
    }

    .title-table td {
        text-align: center;
        font-size: 17pt;
        font-weight: 800;
        letter-spacing: 0.6px;
        color: black;
        padding: 16px 0;
        border-bottom: 4px solid black;
    }

    .period-banner {
        margin: 24px 0;
        padding: 18px 20px;
        border-left: 6px solid black;
        background: linear-gradient(135deg, #e3f2fd 0%, #f0f7ff 100%);
        border-radius: 8px;
        font-size: 15pt;
        font-weight: 800;
        text-transform: uppercase;
        text-align: center;
        color: #0f3a7d;
        letter-spacing: 1.2px;
        border: 2px solid #90caf9;
    }

    .summary-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 24px;
        font-size: 12pt;
        border: 2px solid #e0e7ff;
        border-radius: 8px;
        overflow: hidden;
    }

    .summary-table td {
        padding: 16px 14px;
        border-bottom: 1px solid #e0e7ff;
        color: #2d3748;
    }

    .summary-table tr:last-child td {
        border-bottom: none;
    }

    .summary-table td:first-child {
        font-weight: 700;
        color: #0f3a7d;
        width: 60%;
        text-align: left;
    }

    .summary-table td:nth-child(2) {
        /* text-align: right; */
        font-weight: 700;
        color: #0f3a7d;
        /* width: 1.01rem%; */
        padding: 1px 2px 1px 8px;
    }

    .summary-table td:last-child {
        text-align: left;
        font-weight: 700;
        color: #0f3a7d;
        width: 38%;
        padding: 16px 14px 16px 4px;
    }

    .summary-table tbody tr:nth-child(even) td {
        background-color: #f8f9ff;
    }

    .summary-table tbody tr:hover td {
        background-color: #eff6ff;
    }

    .summary-table .total-row td {
        font-size: 14pt;
        font-weight: 900;
        color: white;
        background: linear-gradient(135deg, #0f3a7d 0%, #1e40af 100%);
        padding: 18px 14px;
    }

        .summary-table .total-row1 td {
        font-size: 86pt;
        font-weight: 900;
        color: white;
        background: linear-gradient(135deg, #0f3a7d 0%, #1e40af 100%);
        padding: 18px 14px;
    }

    .paragraph {
        font-size: 13pt;
        line-height: 1.7;
        margin: 20px 0;
        color: #3f4757;
        text-align: justify;
    }

    .paragraph strong {
        color: #0f3a7d;
        font-weight: 800;
    }

    .note {
        font-size: 10pt;
        color: #757575;
        text-align: center;
        margin: 12px 0 20px;
        font-style: italic;
        letter-spacing: 0.3px;
    }

    .separator-line {
        height: 2px;
        background: linear-gradient(90deg, transparent, #1e40af, transparent);
        margin: 24px 0;
    }

    .signature-section {
        text-align: right;
        font-size: 12pt;
        font-weight: 700;
        margin-top: 36px;
        padding-top: 20px;
        border-top: 3px solid #e0e7ff;
        color: #0f3a7d;
    }

    .footer-section {
        background: #f8f9ff;
        padding: 20px 28px;
        border-top: 2px solid #e0e7ff;
        font-size: 10pt;
        color: #666;
        text-align: center;
        font-style: italic;
    }

    .brand-logo {
        width: 150px;
        height: 60px;
        border-radius: 8px;
        border: 2px solid #e0e7ff;
    }

    .no-data {
        text-align: center;
        padding: 60px 20px;
        color: #999;
        font-size: 14pt;
    }
</style>

<title>Facture N° : <?=$num_facture;?></title>
<div class="invoice-wrapper">
<?php if(((session()->get('userdata')['user_codpresta'] == 1)&&($num_facture)) || $force_preview){ ?>
    <div class="section-spacer"></div>
    <table class="meta-table" border="0" align="right">
        <tr>
            <td valign="top">
                Abidjan, le <?=date_fr_libelle($donnees[0]->datefact);?>
            </td>
            <td align="right"></td>
        </tr>
    </table>
    <div class="section-spacer"></div>
    <table class="title-table" border="0" align="right">
        <tr>
            <td valign="top">
             <u>FONDS ASSURANCE SANTÉ N° </u> : <?=$donnees[0]->numfacture ?? "";?>
            </td>
        </tr>
    </table>
        <table class="title-table" border="0" align="right">
        <tr>
            <td valign="top">
             PÉRIODE <?=$periode_display ?? "";?> <?=$decoup_date_fin ?? "";?>
            </td>
        </tr>
    </table>

    <div class="period-banner"><?=$donnees[0]->nomcli ?? $donnees[0]->nomsouscli;?></div>

    <table class="summary-table" border="0">
        <tr>
            <td>Effectif des adhérents</td>
            <td>=</td>
            <td><strong><?=$donnees[0]->assurecouvert ?? "";?></strong></td>
        </tr>
        <tr>
            <td>Montant total de la cotisation</td>
            <td>=</td>
            <td><strong><?=number_format($donnees[0]->tmontbase, 0, ',', '.');?> F.CFA</strong></td>
        </tr>
        <tr>
            <td>Surcotisation</td>
            <td>=</td>
            <td><strong><?=number_format($donnees[0]->tmontmaj, 0, ',', '.');?> F.CFA</strong></td>
        </tr>
        <tr>
            <td>Montant d'adhésion</td>
            <td>=</td>
            <td><strong><?=number_format($donnees[0]->tadhesion, 0, ',', '.');?> F.CFA</strong></td>
        </tr>
        <tr>
            <td class="total-row" style="font-size:16px;"><strong style="font-size:18pt;">Total Fonds du mois</strong></td>
            <td class="total-row">=</td>
            <td class="total-row"><strong style="font-size:18pt;"><?=number_format($donnees[0]->tmontbase + $donnees[0]->tmontmaj + $donnees[0]->tadhesion, 0, ',', '.');?> F.CFA</strong></td>
        </tr>
    </table>
    <p class="paragraph"> <i style="font-size: 10pt;"> En lettre: </i><strong style="font-size:17pt;"><?=chiffre_vers_lettre($donnees[0]->tmontbase + $donnees[0]->tmontmaj + $donnees[0]->tadhesion);?> FRANCS CFA</strong></p>
    <!-- <p class="note">Sauf erreur ou omission</p> -->
    <!-- SIGNATURE DU GESTIONNAIRE -->
    <table width="100%" border="0" align="center">
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td valign="top" style="text-align: right; font-size: 13pt;">
                <strong><u>Pour SOGEMAD - CA</u></strong>
            </td>
        </tr>
    </table>
    <br>
    <p class="paragraph"><u><strong>NB: Voir les détails en annexe</strong></u></p>
<?php }else{ ?>
    <table width="100%" border="0" align="center">
        <tr>
            <td valign="top">
                <img class="brand-logo" src="{{config('app.url')}}public/thm/img/logoweb.png">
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
</div>
