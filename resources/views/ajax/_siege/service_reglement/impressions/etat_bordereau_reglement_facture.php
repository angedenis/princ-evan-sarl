<?php
    /**
     * Bordereau de règlement de facture (PDF dompdf, paysage) : données de ReglementFactures::donnees_bordereau().
     * Charte PRINC'EVAN SARL (noir #20232a / rouge #d71920), comme la quittance de règlement.
     * Logo lu en chemin local : pas de requête HTTP vers APP_URL (le serveur de dev ne peut pas se répondre à lui-même).
     */
    use App\Models\All_model; $all_model = new All_model();
    $libelle_reference = $libelle_reference ?? 'N° DE CHEQUE';
    $libelle_mode = $libelle_mode ?? 'CHEQUE';
    $precision_mode = $precision_mode ?? '';

    $societe = config('app.societe_nom', "PRINC'EVAN SARL");
    $f = fn ($n) => number_format((float) ($n ?? 0), 0, ',', '.');
    $e = fn ($t) => htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
    $d = fn ($date) => ($date && strpos((string) $date, '0000-00-00') !== 0) ? date('d/m/Y', strtotime($date)) : '—';

    $chemin_logo = public_path('logope.png');
    $logo = is_file($chemin_logo) ? str_replace('\\', '/', $chemin_logo) : '';

    $autorise = (string) (session()->get('userdata')['user_codpresta'] ?? '') === '1' && !empty($num_cheque);
    $utilisateur = session()->get('userdata')['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Bordereau de règlement de facture</title>
<style>
    @page { size: landscape; margin: 10mm 10mm 16mm 10mm; }
    body { margin: 0; color: #20232a; font-family: "DejaVu Sans", Arial, Helvetica, sans-serif; font-size: 8.5pt; }
    table { width: 100%; border-collapse: collapse; }
    td, th { vertical-align: top; }

    .entete td { padding: 0; vertical-align: middle; }
    .logo { width: 70px; height: 52px; }
    .titre { padding: 6px 10px; border-left: 3px solid #d71920; background: #20232a; color: #ffffff; text-align: right; }
    .titre strong { display: block; font-size: 11pt; letter-spacing: 0.03em; }
    .titre span { display: block; margin-top: 1px; color: #c2c6ce; font-size: 7pt; }

    .infos { margin-top: 8px; border: 1px solid #e5e7eb; }
    .infos td { width: 25%; padding: 5px 8px; }
    .libelle { display: block; color: #a90f16; font-size: 6.5pt; font-weight: bold; letter-spacing: 0.05em; text-transform: uppercase; }
    .valeur { font-size: 9pt; font-weight: bold; }

    .reglement { margin-top: 10px; page-break-inside: auto; }
    .reglement .numero td { padding: 5px 6px; border-bottom: 1px solid #f0c5c7; background: #fff2f2; color: #a90f16; font-size: 8.5pt; font-weight: bold; }
    .reglement th { padding: 4px 6px; background: #20232a; color: #ffffff; font-size: 7pt; text-align: left; text-transform: uppercase; }
    .reglement td { padding: 3px 6px; border-bottom: 1px solid #eceef1; font-size: 8pt; }
    .reglement tr.pair td { background: #fafafb; }
    .reglement .num { text-align: right; white-space: nowrap; }
    .reglement tr.sous-total td { padding: 4px 6px; border-top: 1px solid #d71920; border-bottom: none; background: #fafafb; font-weight: bold; }

    .pied-tab { margin-top: 10px; }
    .pied-tab td { padding: 0; vertical-align: middle; }
    .compte { color: #707783; font-size: 7pt; font-style: italic; }
    .total { padding: 6px 12px; background: #d71920; color: #ffffff; font-size: 10pt; font-weight: bold; text-align: right; white-space: nowrap; }

    .vide { margin-top: 20px; padding: 10px; border: 1px solid #f0c5c7; background: #fff2f2; color: #a90f16; }

    .pied { position: fixed; bottom: -10mm; left: 0; right: 0; padding-top: 4px; border-top: 1.5px solid #d71920; color: #707783; font-size: 6.5pt; }
    .pied td { padding: 0; }
</style>
</head>
<body>

<div class="pied">
    <table><tr>
        <td><strong><?=$e($societe);?></strong> · Bordereau de règlement de facture<?= $autorise ? ' · '.$e($libelle_mode).' '.$e($num_cheque) : '';?></td>
        <td style="text-align: right;">Édité le <?=date('d/m/Y à H:i');?><?= $utilisateur ? ' par '.$e($utilisateur) : '';?></td>
    </tr></table>
</div>

<table class="entete">
    <tr>
        <td style="width: 85px;"><?php if ($logo) { ?><img class="logo" src="<?=$logo;?>" alt="<?=$e($societe);?>"><?php } ?></td>
        <td>
            <div class="titre">
                <strong>BORDEREAU DE RÈGLEMENT DE FACTURE</strong>
                <span><?=$e($societe);?> · Gestion des règlements prestataires</span>
            </div>
        </td>
    </tr>
</table>

<?php if ($autorise) { ?>
    <table class="infos">
        <tr>
            <td><span class="libelle">Prestataire</span><span class="valeur"><?=$e($nompresta);?></span></td>
            <td><span class="libelle">Mode de règlement</span><span class="valeur"><?=$e($libelle_mode);?></span></td>
            <td><span class="libelle"><?=$e($libelle_reference);?></span><span class="valeur"><?=$e($num_cheque);?></span></td>
            <td><span class="libelle"><?= $libelle_mode === 'MOBILE MONEY' ? 'Opérateur · téléphone' : 'Banque';?></span><span class="valeur"><?=$e($precision_mode ?: '—');?></span></td>
        </tr>
    </table>

    <?php
        $nb_lignes = 0;
        $total_general = 0;
        foreach ($tableau_fusionne_des_donnees as $lignes) {
            $total_reglement = 0;
            $numregle = $lignes[0]->numregle;
            $date_reglement = $all_model->get_field_by_id('reglement', 'datecheq', 'numregle', $numregle);
    ?>
    <table class="reglement">
        <thead>
            <tr class="numero"><td colspan="7">Règlement n° <?=$e($numregle);?> · réglé le <?=$d($date_reglement);?></td></tr>
            <tr>
                <th style="width: 26%;">Client</th>
                <th>Référence facture</th>
                <th>N° sinistre</th>
                <th>Date dépôt</th>
                <th class="num">Montant sinistre</th>
                <th class="num">Montant payé</th>
                <th class="num">Montant rejeté</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($lignes as $i => $l) {
                $total_reglement += $l->montpaye;
                $nb_lignes++;
        ?>
            <tr class="<?= $i % 2 ? 'pair' : '';?>">
                <td><?=$e($l->nomcli);?></td>
                <td><?=$e($l->refact);?></td>
                <td><?=$e($l->numrecep);?></td>
                <td><?=$d($l->datdep);?></td>
                <td class="num"><?=$f($l->montantsin);?></td>
                <td class="num"><strong><?=$f($l->montpaye);?></strong></td>
                <td class="num"><?=$f($l->montrejet);?></td>
            </tr>
        <?php } ?>
            <tr class="sous-total">
                <td colspan="5">Total du règlement n° <?=$e($numregle);?> (<?=count($lignes);?> ligne(s))</td>
                <td class="num"><?=$f($total_reglement);?></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <?php
            $total_general += $total_reglement;
        }
    ?>

    <table class="pied-tab">
        <tr>
            <td class="compte"><?=count($tableau_fusionne_des_donnees);?> règlement(s) · <?=$nb_lignes;?> ligne(s)</td>
            <td style="width: 55%;"><div class="total">MONTANT TOTAL RÉGLÉ (<?=$e($libelle_mode);?> <?=$e($num_cheque);?>) : <?=$f($total_general);?> F CFA</div></td>
        </tr>
    </table>
<?php } else { ?>
    <div class="vide">Aucun bordereau trouvé.</div>
<?php } ?>

</body>
</html>
