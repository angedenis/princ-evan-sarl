<?php
    /* Annexe de la facture société : liste des assurés couverts (PDF dompdf, A4 paysage, en-tête de tableau répété). */
    $autorise = (session()->get('userdata')['user_codpresta'] ?? '') == 1 && count($donnees) > 0;
    $fr = fn ($n) => number_format((float) $n, 0, ',', '.');
    $t_cotisation = $t_surcotise = $t_adhesion = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>Assurés couverts, facture N° <?= e($num_facture) ?></title></head>
<body>
<?php if ($autorise) { ?>
<?= view('ajax._siege.service_production.impressions._charte_facture', ['titre' => 'ASSURÉS COUVERTS', 'numero' => $donnees[0]->numfacture, 'paysage' => true])->render() ?>
<style>
    .resume { margin-bottom: 10px; }
    .resume td { vertical-align: bottom; }
    .resume .nom { font-size: 12pt; font-weight: bold; }
    .liste th { padding: 6px 7px; border-bottom: 1.5px solid #20232a; font-size: 7.5pt; text-align: left; }
    .liste th.num { text-align: right; }
    .liste td { padding: 4px 7px; border-bottom: 1px solid #eceef1; font-size: 8pt; }
    .liste tr { page-break-inside: avoid; }
    .liste .rang { width: 28px; color: #666d78; }
    .liste tr.total td { padding: 8px 7px; border: none; background: #20232a; color: #ffffff; font-size: 9pt; font-weight: bold; }
</style>

<table class="resume">
    <tr>
        <td><span class="discret">Société</span><br><span class="nom"><?= e($donnees[0]->nomcli ?? $donnees[0]->nomsouscli ?? '') ?></span></td>
        <td class="num"><span class="discret">Fonds assurance santé · annexe de la facture</span><br><strong><?= $fr(count($donnees)) ?> assuré(s) couvert(s)</strong></td>
    </tr>
</table>

<table class="liste">
    <thead>
        <tr>
            <th class="rang">N°</th>
            <th>Matricule</th>
            <th>Nom et prénoms</th>
            <th>Option et taux</th>
            <th class="num">Cotisation</th>
            <th class="num">Surcotisation</th>
            <th class="num">Adhésion</th>
            <th class="num">Total (F CFA)</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($donnees as $i => $v) {
        $t_cotisation += $v->cotisation;
        $t_surcotise += $v->surcotise;
        $t_adhesion += $v->adhesion;
    ?>
        <tr>
            <td class="rang"><?= $i + 1 ?></td>
            <td><?= e($v->matprel ?: '0000') ?></td>
            <td><?= e($v->nomassure) ?></td>
            <td><?= e($v->libprod) ?></td>
            <td class="num"><?= $fr($v->cotisation) ?></td>
            <td class="num"><?= $fr($v->surcotise) ?></td>
            <td class="num"><?= $fr($v->adhesion) ?></td>
            <td class="num"><strong><?= $fr($v->cotisation + $v->surcotise + $v->adhesion) ?></strong></td>
        </tr>
    <?php } ?>
        <tr class="total">
            <td colspan="4">Total</td>
            <td class="num"><?= $fr($t_cotisation) ?></td>
            <td class="num"><?= $fr($t_surcotise) ?></td>
            <td class="num"><?= $fr($t_adhesion) ?></td>
            <td class="num"><?= $fr($t_cotisation + $t_surcotise + $t_adhesion) ?></td>
        </tr>
    </tbody>
</table>
<?php } else { ?>
<p>Aucune facture trouvée.</p>
<?php } ?>
</body>
</html>
