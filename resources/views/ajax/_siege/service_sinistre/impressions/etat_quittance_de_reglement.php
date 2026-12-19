<?php
    /**
     * Quittance de règlement (PDF dompdf) : $q vient de App\Services\QuittanceReglement::donnees().
     * Charte PRINC-EVAN SARL (noir #20232a / rouge #d71920), identique au bordereau de réception.
     * Mise en page en tableaux uniquement (dompdf ne gère pas flex/grid).
     */
    $f = fn ($n) => number_format((int) $n, 0, ',', '.');
    $d = fn ($date) => ($date && strpos((string) $date, '0000-00-00') !== 0) ? date('d/m/Y', strtotime($date)) : '—';
    $e = fn ($t) => htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
    $p = $q->paiement;

    // Identité de la société (nom modifiable dans config/app.php : 'societe_nom')
    $societe = config('app.societe_nom', "PRINC'EVAN SARL");

    $logo = '';
    $chemin_logo = public_path('logope.png');
    if (is_file($chemin_logo)) {
        // Chemin local (dans le chroot dompdf) : pas de requête HTTP vers APP_URL, pas de data: (protocole non autorisé)
        $logo = str_replace('\\', '/', $chemin_logo);
    }

    $societes = $q->societes->implode(', ');
    $periodes = $q->periodes->map(fn ($x) => libelle_periode($x))->implode(', ');
    $nb_factures = $q->lignes->count();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Quittance de règlement n° <?=$e($numregle);?></title>
<style>
    @page { margin: 10mm 10mm 18mm 10mm; }
    body { margin: 0; color: #20232a; font-family: "DejaVu Sans", Arial, Helvetica, sans-serif; font-size: 8.5pt; }
    table { width: 100%; border-collapse: collapse; }
    td, th { vertical-align: top; }
    .rouge { color: #d71920; }
    .muted { color: #707783; }

    /* En-tête : logo + bandeau noir à liseré rouge */
    .entete td { padding: 0; vertical-align: middle; }
    .logo { width: 70px; height: 52px; }
    .titre { padding: 6px 10px; border-left: 3px solid #d71920; background: #20232a; color: #ffffff; text-align: right; }
    .titre strong { display: block; font-size: 10.5pt; letter-spacing: 0.03em; }
    .titre span { display: block; margin-top: 1px; color: #c2c6ce; font-size: 7pt; }

    /* Tampon du numéro */
    .tampon { margin-top: 6px; padding: 3px; border: 1.5px solid #d71920; color: #d71920; font-size: 10pt; font-weight: bold; letter-spacing: 0.1em; text-align: center; }

    /* Blocs d'informations */
    .infos { margin-top: 8px; border: 1px solid #e5e7eb; }
    .infos td { padding: 4px 7px; border-bottom: 1px solid #e5e7eb; }
    .infos tr.derniere td { border-bottom: none; }
    .libelle { display: block; color: #a90f16; font-size: 6.5pt; font-weight: bold; letter-spacing: 0.05em; text-transform: uppercase; }
    .valeur { font-size: 8.5pt; font-weight: bold; }
    .valeur--rouge { color: #d71920; }
    .sous { color: #707783; font-size: 7pt; }

    /* Attestation */
    .attestation { margin-top: 8px; padding: 8px 10px; border-left: 3px solid #d71920; background: #fafafb; font-size: 9pt; line-height: 1.6; }
    .montant { color: #d71920; font-size: 11pt; font-weight: bold; }
    .lettres { color: #3a4049; font-style: italic; }
    .case { display: inline-block; width: 8px; height: 8px; margin: 0 3px 0 9px; border: 1px solid #20232a; }

    /* Détail des factures */
    .detail { margin-top: 8px; }
    .detail th { padding: 4px 6px; background: #20232a; color: #ffffff; font-size: 7pt; text-align: left; text-transform: uppercase; }
    .detail td { padding: 3px 6px; border-bottom: 1px solid #eceef1; font-size: 8pt; }
    .detail tbody tr:nth-child(even) td { background: #fafafb; }
    .detail .num { text-align: right; white-space: nowrap; }
    .detail .nowrap { white-space: nowrap; }
    .detail tfoot td { padding: 5px 6px; border-top: 1.5px solid #d71920; border-bottom: none; background: #fff2f2; color: #a90f16; font-size: 8.5pt; font-weight: bold; }

    .pied-tab { margin-top: 4px; }
    .pied-tab td { padding: 0; vertical-align: middle; }
    .compte { color: #707783; font-size: 7pt; font-style: italic; }
    .total { padding: 5px 10px; background: #d71920; color: #ffffff; font-size: 9.5pt; font-weight: bold; text-align: right; white-space: nowrap; }

    .fin { page-break-inside: avoid; }
    .fait { margin: 8px 0 0; text-align: right; font-size: 8pt; }

    /* Signatures */
    .signatures { margin-top: 6px; }
    .signatures td { width: 50%; padding: 0 5px 0 0; }
    .signatures td.droite { padding: 0 0 0 5px; }
    .bloc-sig { height: 70px; padding: 5px 7px; border: 1px solid #c9ccd2; }
    .bloc-sig strong { display: block; color: #a90f16; font-size: 7pt; text-transform: uppercase; }
    .bloc-sig span { display: block; margin-top: 1px; color: #707783; font-size: 6.5pt; }

    .nb { margin-top: 8px; padding: 6px 8px; border: 1px solid #f0c5c7; background: #fff2f2; color: #5b2023; font-size: 7pt; line-height: 1.4; }
    .nb strong { color: #d71920; }

    .alerte { margin-top: 6px; padding: 5px 8px; border: 1px solid #f0c5c7; background: #fff2f2; color: #a90f16; font-size: 7.5pt; }

    .pied { position: fixed; bottom: -12mm; left: 0; right: 0; padding-top: 4px; border-top: 1.5px solid #d71920; color: #707783; font-size: 6.5pt; }
    .pied td { padding: 0; }
    .duplicata { position: fixed; top: 330px; left: 30px; width: 640px; color: #d71920; font-size: 80pt; font-weight: bold; letter-spacing: 8px; text-align: center; opacity: .10; transform: rotate(-30deg); }
</style>
</head>
<body>

<?php if ($duplicata) { ?><div class="duplicata">DUPLICATA</div><?php } ?>

<div class="pied">
    <table><tr>
        <td><strong><?=$e($societe);?></strong> · Quittance de règlement n° <?=$e($numregle);?><?= $duplicata ? ' · DUPLICATA' : '';?></td>
        <td style="text-align: right;">Éditée le <?=date('d/m/Y à H:i');?> par <?=$e($nomuser);?></td>
    </tr></table>
</div>

<!-- En-tête -->
<table class="entete">
    <tr>
        <td style="width: 85px;"><?php if ($logo) { ?><img class="logo" src="<?=$logo;?>" alt="<?=$e($societe);?>"><?php } ?></td>
        <td>
            <div class="titre">
                <strong>QUITTANCE DE RÈGLEMENT</strong>
                <span><?=$e($societe);?> · validée par <?=$e($q->validateur ?: '—');?><?= $q->date_validation ? ' le '.$d($q->date_validation) : '';?></span>
            </div>
        </td>
    </tr>
</table>
<div class="tampon">N° <?=$e($numregle);?><?= $duplicata ? ' · DUPLICATA' : '';?></div>

<?php if ($q->ecart !== 0) { ?>
    <div class="alerte">Contrôle : le détail des bons diffère de <?=$f(abs($q->ecart));?> F CFA du montant validé. Le montant porté sur la quittance est le montant validé.</div>
<?php } ?>

<!-- Bénéficiaire et période -->
<table class="infos">
    <tr>
        <td colspan="2" style="width: 50%;">
            <span class="libelle"><?= $q->individuel ? 'Assuré bénéficiaire' : 'Prestataire bénéficiaire';?></span>
            <span class="valeur"><?=$e($q->beneficiaire ?: '—');?></span>
            <span class="sous"><br><?=$e($q->individuel ? 'Remboursement individuel' : $q->codpresta);?><?= (!$q->individuel && $q->adresse) ? ' · '.$e($q->adresse) : '';?></span>
        </td>
        <td colspan="2" style="width: 50%;">
            <span class="libelle">Pour le compte de</span>
            <span class="valeur"><?=$e($societes ?: '—');?></span>
        </td>
    </tr>
    <tr class="derniere">
        <td style="width: 25%;">
            <span class="libelle">Période de consommation</span>
            <span class="valeur"><?=$e($periodes ?: '—');?></span>
        </td>
        <td style="width: 25%;">
            <span class="libelle">Factures · bons</span>
            <span class="valeur"><?=$nb_factures;?> · <?=$q->nb_bons;?></span>
        </td>
        <td style="width: 25%;">
            <span class="libelle">Montant déposé</span>
            <span class="valeur"><?=$f($q->total_depose);?> F CFA</span>
        </td>
        <td style="width: 25%;">
            <span class="libelle">Net payé</span>
            <span class="valeur valeur--rouge"><?=$f($q->total_paye);?> F CFA</span>
        </td>
    </tr>
</table>

<!-- Attestation -->
<div class="attestation">
    <?php if ($q->individuel) { ?>
        Je soussigné(e), <strong><?=$e($q->beneficiaire ?: '..............................................');?></strong>,
        reconnais avoir reçu de <strong><?=$e($societe);?></strong>, payant au nom et pour le compte de <strong><?=$e($societes);?></strong>,
        la somme de <span class="montant"><?=$f($q->total_paye);?> F CFA</span><br>
        <span class="lettres">(<?=$e(chiffre_vers_lettre($q->total_paye));?> FRANCS CFA)</span><br>
        en remboursement des frais médicaux correspondant aux factures ci-dessous.
    <?php } else { ?>
        Je soussigné(e), ................................................................, agissant pour le compte de
        <strong><?=$e($q->beneficiaire);?></strong>, reconnais avoir reçu de <strong><?=$e($societe);?></strong>,
        payant au nom et pour le compte de <strong><?=$e($societes);?></strong>,
        la somme de <span class="montant"><?=$f($q->total_paye);?> F CFA</span><br>
        <span class="lettres">(<?=$e(chiffre_vers_lettre($q->total_paye));?> FRANCS CFA)</span><br>
        pour solde des prestations correspondant aux factures ci-dessous.
    <?php } ?>
</div>

<!-- Mode de règlement -->
<table class="infos">
    <tr class="derniere">
        <?php if ($p) { ?>
            <td style="width: 25%;"><span class="libelle">Mode de règlement</span><span class="valeur"><?=$e($p->libelle);?></span></td>
            <td style="width: 30%;"><span class="libelle"><?=$e($p->reference_libelle);?></span><span class="valeur valeur--rouge"><?=$e($p->reference);?></span></td>
            <td style="width: 30%;"><span class="libelle"><?= $p->mode === 'mobile_money' ? 'Opérateur · téléphone' : 'Banque';?></span><span class="valeur"><?=$e($p->precision ?: '—');?></span></td>
            <td style="width: 15%;"><span class="libelle">Date</span><span class="valeur"><?=$e($d($p->date));?></span></td>
        <?php } else { ?>
            <td>
                <span class="libelle">Mode de règlement</span>
                <span class="case"></span>Chèque <span class="case"></span>Virement <span class="case"></span>Mobile money
                &nbsp;&nbsp; Référence : ............................................ &nbsp; du ...... / ...... / ............
            </td>
        <?php } ?>
    </tr>
</table>

<!-- Détail des factures -->
<table class="detail">
    <thead>
        <tr>
            <th>N° sinistre</th>
            <th>Société</th>
            <th>Réf. facture</th>
            <th>Dépôt</th>
            <th class="num">Bons</th>
            <th class="num">Déposé</th>
            <th class="num">Exclu</th>
            <th class="num">Net payé</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($q->lignes as $l) { ?>
            <tr>
                <td class="nowrap"><strong><?=$e($l->numrecep);?></strong></td>
                <td><?=$e($l->nomcli);?></td>
                <td><?=$e($l->refact);?></td>
                <td class="nowrap"><?=$e($d($l->datdep));?></td>
                <td class="num"><?=$l->nb_bons;?></td>
                <td class="num"><?=$f($l->montdepot);?></td>
                <td class="num"><?= $l->montexcl > 0 ? $f($l->montexcl) : '—';?></td>
                <td class="num"><strong><?=$f($l->montpaye);?></strong></td>
            </tr>
        <?php } ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4">Total du règlement N° <?=$e($numregle);?></td>
            <td class="num"><?=$q->nb_bons;?></td>
            <td class="num"><?=$f($q->total_depose);?></td>
            <td class="num"><?=$f($q->total_exclu);?></td>
            <td class="num"><?=$f($q->total_paye);?></td>
        </tr>
    </tfoot>
</table>

<table class="pied-tab">
    <tr>
        <td class="compte"><?=$nb_factures;?> facture<?= $nb_factures > 1 ? 's' : '';?> · <?=$q->nb_bons;?> bon<?= $q->nb_bons > 1 ? 's' : '';?></td>
        <td style="width: 60%;"><div class="total">NET PAYÉ : <?=$f($q->total_paye);?> F CFA</div></td>
    </tr>
</table>

<div class="fin">
    <p class="fait">Fait à Abidjan, le <?=date('d/m/Y');?></p>

    <table class="signatures">
        <tr>
            <td>
                <div class="bloc-sig">
                    <strong>Le bénéficiaire</strong>
                    <span>Nom, date, signature<?= $q->individuel ? '' : ' et cachet';?>, précédés de la mention « Pour acquit »</span>
                </div>
            </td>
            <td class="droite">
                <div class="bloc-sig">
                    <strong>Pour <?=$e($societe);?></strong>
                    <span>Éditée par <?=$e($nomuser);?></span>
                </div>
            </td>
        </tr>
    </table>

    <div class="nb">
        <strong>NB :</strong>
        dès réception du règlement, le bénéficiaire dispose de quinze (15) jours pour formuler une réclamation.
        Passé ce délai, toute réclamation concernant ledit règlement sera irrecevable.
        Le détail des bons et des exclusions est disponible sur demande (liste totale des bons, liste des bons avec exclusion).
    </div>
</div>

</body>
</html>
