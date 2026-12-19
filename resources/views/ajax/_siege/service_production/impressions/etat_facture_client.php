<?php
    /*
     * Facture d'une société privée (fonds assurance santé), PDF dompdf.
     * Total = cotisations + surcotisations + adhésions enregistrées sur la facture.
     */
    $f = $donnees[0] ?? null;
    $autorise = (session()->get('userdata')['user_codpresta'] ?? '') == 1 && $f;
    $mois_noms = [1 => 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    $fr = fn ($n) => number_format((float) $n, 0, ',', '.');

    if ($autorise) {
        // Période couverte : du premier mois au dernier ; l'année avance si la période dépasse décembre
        $annee = (int) substr((string) $f->datefact, 0, 4);
        $premier = (int) $f->pmois;
        $duree = max(1, (int) $f->periode);
        $dernier = $premier + $duree - 1;
        $periode = '';
        if (isset($mois_noms[$premier])) {
            $periode = $mois_noms[$premier].' '.$annee;
            if ($duree > 1) {
                $annee_fin = $dernier > 12 ? $annee + 1 : $annee;
                $periode = $mois_noms[$premier].($annee_fin !== $annee ? ' '.$annee : '').' à '.$mois_noms[($dernier - 1) % 12 + 1].' '.$annee_fin;
            }
        }
        $client = $f->nomcli ?? $f->nomsouscli ?? '';
        $total = (int) $f->tmontbase + (int) $f->tmontmaj + (int) $f->tadhesion;
        $lignes = [
            ['Cotisations', $f->assurecouvert !== null ? $fr($f->assurecouvert).' adhérent(s) couvert(s)' : '', $f->tmontbase],
            ['Surcotisations', '', $f->tmontmaj],
            ["Droits d'adhésion", '', $f->tadhesion],
        ];
        // Une facture créée par la caisse n'a pas de liste d'assurés
        $avec_annexe = \Illuminate\Support\Facades\DB::table('factureclient_detail')->where('numfacture', $f->numfacture)->exists();
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>Facture N° <?= e($num_facture) ?></title></head>
<body>
<?php if ($autorise) { ?>
<?= view('ajax._siege.service_production.impressions._charte_facture', ['titre' => 'FACTURE', 'numero' => $f->numfacture])->render() ?>
<style>
    .cadre td { width: 50%; }
    .cadre .nom { font-size: 13pt; font-weight: bold; line-height: 1.25; }
    .infos td { width: auto; padding: 2px 0; }
    .objet { margin: 22px 0 8px; font-size: 10.5pt; font-weight: bold; }
    .lignes th { padding: 7px 10px; border-bottom: 1.5px solid #20232a; font-size: 8pt; text-align: left; }
    .lignes th.num { text-align: right; }
    .lignes td { padding: 10px; border-bottom: 1px solid #e5e7eb; font-size: 10pt; }
    .lignes .total td { padding: 12px 10px; border: none; background: #20232a; color: #ffffff; font-size: 13pt; font-weight: bold; vertical-align: middle; }
    .lettres { margin-top: 14px; padding: 2px 10px; font-size: 9.5pt; }
    .signature { margin-top: 34px; }
    .signature td { height: 95px; }
</style>

<table class="cadre">
    <tr>
        <td>
            <div class="discret">Facturé à</div>
            <div class="nom"><?= e($client) ?></div>
            <?php if (!empty($f->adresse)) { ?><div><?= e($f->adresse) ?></div><?php } ?>
            <?php if (!empty($f->telcli)) { ?><div>Tél. : <?= e($f->telcli) ?></div><?php } ?>
        </td>
        <td>
            <table class="infos">
                <tr><td class="discret">Date de la facture</td><td class="num">Abidjan, le <?= e(date_fr_libelle($f->datefact)) ?></td></tr>
                <?php if ($periode !== '') { ?><tr><td class="discret">Période couverte</td><td class="num"><strong><?= e($periode) ?></strong></td></tr><?php } ?>
                <?php if ($f->assurecouvert !== null) { ?><tr><td class="discret">Adhérents couverts</td><td class="num"><strong><?= $fr($f->assurecouvert) ?></strong></td></tr><?php } ?>
            </table>
        </td>
    </tr>
</table>

<div class="objet">Fonds assurance santé</div>
<table class="lignes">
    <thead><tr><th>Désignation</th><th class="num">Montant (F CFA)</th></tr></thead>
    <tbody>
    <?php foreach ($lignes as [$libelle, $precision, $montant]) { ?>
        <tr>
            <td><?= e($libelle) ?><?php if ($precision !== '') { ?><br><span class="discret"><?= e($precision) ?></span><?php } ?></td>
            <td class="num"><?= $fr($montant) ?></td>
        </tr>
    <?php } ?>
        <tr class="total"><td>Total à payer</td><td class="num"><?= $fr($total) ?> F CFA</td></tr>
    </tbody>
</table>

<div class="lettres">Arrêtée la présente facture à la somme de <strong><?= e(trim((string) chiffre_vers_lettre($total))) ?> francs CFA</strong>.</div>

<table class="signature">
    <tr>
        <td class="discret"><?= $avec_annexe ? 'Annexe : liste des assurés couverts.' : '' ?></td>
        <td class="num" style="width: 45%;"><strong>Pour <?= e(config('app.societe_nom', "PRINC'EVAN SARL")) ?></strong></td>
    </tr>
</table>
<?php } else { ?>
<p>Aucune facture trouvée.</p>
<?php } ?>
</body>
</html>
