<?php
    /**
     * Reçu de caisse (PDF dompdf) : bon d'entrée ou de sortie, en deux exemplaires (souche + reçu).
     * Charte PRINC'EVAN SARL (noir #20232a / rouge #d71920), comme la quittance de règlement.
     * Logo lu en chemin local : pas de requête HTTP vers APP_URL (le serveur de dev ne peut pas se répondre à lui-même).
     */
    use App\Models\All_model;
    $all_model = new All_model();

    $societe = config('app.societe_nom', "PRINC'EVAN SARL");
    // Adresse fictive, à remplacer par la vraie (ou à définir dans config/app.php : 'societe_adresse')
    $adresse = config('app.societe_adresse', "(Adresse à préciser : Rue 00, Quartier, Abidjan · 00 BP 000 Abidjan 00 · Tél. : (225) 00 00 00 00 00)");
    $chemin_logo = public_path('logope.png');
    $logo = is_file($chemin_logo) ? str_replace('\\', '/', $chemin_logo) : '';

    $libelle_entete = '';
    $num_simple = '';
    $beneficiaire = '';
    $montant_recu = 0;
    $libelle_recu = '';

    // Reçu uniquement pour le règlement prime société : les autres opérations n'en ont pas
    $sans_recu = isset($donnees[0]) && !\App\Services\Caisse::a_un_recu($donnees[0]->codoper);

    if (isset($donnees[0]) && !$sans_recu) {
        $op = $donnees[0];
        $libelle_entete = ($op->action == 'enc') ? "BON D'ENTRÉE DE CAISSE" : 'BON DE SORTIE DE CAISSE';
        $num_simple = str_pad((string) ($op->numrecu ?? ''), 7, '0', STR_PAD_LEFT);

        // Bénéficiaire : pour une opération société (codoper 4) sur une sous-société, « société mère / sous-société »
        $beneficiaire = $op->ndest;
        if ($op->codoper == 4 && count($all_model->get_table_where('client', 'numcli', $op->numcli)) === 0) {
            $sous = $all_model->get_table_where('sousclients', 'numsouscli', $op->numcli);
            if (count($sous) > 0) {
                $beneficiaire = $all_model->get_field_by_id('client', 'nomcli', 'numcli', $sous[0]->numcli).'/'.$sous[0]->nomsouscli;
            }
        }

        if (isset($donnees_montant_recu[0])) {
            $montant_recu = $donnees_montant_recu[0]->montant;
            $libelle_recu = $donnees_montant_recu[0]->libelle;
        } else {
            $montant_recu = $op->mtpreleve;
            $libelle_recu = $op->libel;
        }
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Reçu de l'opération N° {{ $numenreg }}</title>
<style>
    @page { size: A4 portrait; margin: 12mm 12mm 12mm 12mm; }
    body { margin: 0; color: #20232a; font-family: "DejaVu Sans", Arial, Helvetica, sans-serif; font-size: 9pt; }
    table { width: 100%; border-collapse: collapse; }
    td { vertical-align: top; }

    .exemplaire { page-break-inside: avoid; }
    .entete td { padding: 0; vertical-align: middle; }
    .logo { width: 70px; height: 52px; }
    .titre { padding: 7px 10px; border-left: 3px solid #d71920; background: #20232a; color: #ffffff; text-align: right; }
    .titre strong { display: block; font-size: 11pt; letter-spacing: 0.03em; }
    .titre span { display: block; margin-top: 2px; color: #c2c6ce; font-size: 7pt; }
    .titre em { display: block; margin-top: 1px; color: #9aa0a8; font-size: 6.5pt; font-style: italic; }

    .bandeau { margin-top: 8px; border: 1px solid #e5e7eb; }
    .bandeau td { padding: 6px 9px; }
    .libelle { display: block; color: #a90f16; font-size: 6.5pt; font-weight: bold; letter-spacing: 0.05em; text-transform: uppercase; }
    .valeur { font-size: 10pt; font-weight: bold; }
    .numero { color: #d71920; font-size: 12pt; font-weight: bold; letter-spacing: 0.08em; text-align: right; }

    .montant { margin-top: 8px; padding: 9px 11px; border-left: 3px solid #d71920; background: #fafafb; }
    .montant .chiffre { color: #d71920; font-size: 15pt; font-weight: bold; }
    .montant .lettres { margin-top: 2px; color: #3a4049; font-size: 8.5pt; font-style: italic; }

    .details { margin-top: 8px; }
    .details td { padding: 5px 9px; border-bottom: 1px solid #eceef1; }
    .details td.cle { width: 28%; color: #707783; font-size: 8pt; font-weight: bold; text-transform: uppercase; }
    .details td.val { font-size: 9.5pt; font-weight: bold; }

    .visas { margin-top: 10px; }
    .visas td { width: 50%; padding: 0 4px; }
    .bloc-visa { height: 62px; padding: 5px 7px; border: 1px solid #c9ccd2; }
    .bloc-visa strong { display: block; color: #a90f16; font-size: 7pt; text-transform: uppercase; }
    .bloc-visa span { display: block; margin-top: 3px; font-size: 8.5pt; font-weight: bold; }

    .annule { margin-bottom: 8px; padding: 7px 10px; border: 1.5px solid #d71920; background: #fff2f2; color: #d71920; font-size: 10pt; font-weight: bold; text-align: center; }
    .decoupe { margin: 16px 0; border-top: 1px dashed #b5b9c0; text-align: center; }
    .decoupe span { position: relative; top: -7px; padding: 0 8px; background: #ffffff; color: #9aa0a8; font-size: 7pt; }
    .vide { margin-top: 20px; padding: 10px; border: 1px solid #f0c5c7; background: #fff2f2; color: #a90f16; }
</style>
</head>
<body>

@if(isset($donnees[0]) && !$sans_recu)
    @foreach(['SOUCHE', 'REÇU'] as $exemplaire)
        @if(!$loop->first)<div class="decoupe"><span>✂ découper ici</span></div>@endif
        <div class="exemplaire">
            @if((int) ($op->etatanul ?? 0) === 1)
                <div class="annule">
                    OPÉRATION ANNULÉE{{ !empty($op->date_annulation) ? ' LE '.date('d/m/Y', strtotime($op->date_annulation)) : '' }}{{ !empty($op->motif_annulation) ? ' — '.$op->motif_annulation : '' }}
                </div>
            @endif

            <table class="entete">
                <tr>
                    <td style="width: 85px;">@if($logo)<img class="logo" src="{{ $logo }}" alt="{{ $societe }}">@endif</td>
                    <td>
                        <div class="titre">
                            <strong>{{ $libelle_entete }}</strong>
                            <span>{{ $societe }} · Caisse · {{ $exemplaire }}</span>
                            <em>{{ $adresse }}</em>
                        </div>
                    </td>
                </tr>
            </table>

            <table class="bandeau">
                <tr>
                    <td><span class="libelle">Date</span><span class="valeur">{{ date_fr($op->datenregistre) }}</span></td>
                    <td><span class="libelle">N° de l'opération</span><span class="valeur">{{ $numenreg }}</span></td>
                    <td class="numero">N° {{ $num_simple }}</td>
                </tr>
            </table>

            <div class="montant">
                <span class="libelle">Montant</span>
                <div class="chiffre">{{ number_format((float) $montant_recu, 0, ',', '.') }} F CFA</div>
                <div class="lettres">{{ chiffre_vers_lettre($montant_recu) }} francs CFA</div>
            </div>

            <table class="details">
                <tr><td class="cle">Motif</td><td class="val">{{ $libelle_recu }}</td></tr>
                <tr><td class="cle">Mode de paiement</td><td class="val">{{ $op->libtypencais }}@if($op->typencais == 3) · N° {{ $op->ncpte }}@endif</td></tr>
            </table>

            <table class="visas">
                <tr>
                    {{-- Visa comptabilité masqué à la demande --}}
                    <td><div class="bloc-visa"><strong>Visa bénéficiaire</strong><span>{{ $beneficiaire }}</span></div></td>
                    <td><div class="bloc-visa"><strong>Cachet {{ $societe }}</strong></div></td>
                </tr>
            </table>
        </div>
    @endforeach
@else
    <table class="entete">
        <tr>
            <td style="width: 85px;">@if($logo)<img class="logo" src="{{ $logo }}" alt="{{ $societe }}">@endif</td>
            <td><div class="titre"><strong>REÇU DE CAISSE</strong><span>{{ $societe }}</span><em>{{ $adresse }}</em></div></td>
        </tr>
    </table>
    <div class="vide">
        @if($sans_recu)
            Pas de reçu pour l'opération N° {{ $numenreg }} : le reçu de caisse est réservé au règlement prime société.
        @else
            Aucune correspondance trouvée pour l'opération N° {{ $numenreg }}.
        @endif
    </div>
@endif

</body>
</html>
