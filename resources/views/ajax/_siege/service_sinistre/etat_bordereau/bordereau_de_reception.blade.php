@php
    $all_model = new \App\Models\All_model();

    // Identité de la société (nom modifiable dans config/app.php : 'societe_nom')
    $societe = config('app.societe_nom', 'PRINC-EVAN SARL');
    $logo    = public_path('thm/img/logope.png');

    $numfacture = $all_model->infos_num_reglement_bordereau($numero_reglement);
    $donnee_reglement = count($numfacture) > 0 ? $all_model->details_du_reglement($numero_reglement) : [];

    $entete = $numfacture[0] ?? null;
    $lignes = collect($donnee_reglement);

    // Date vide ou 0000-00-00 : on affiche un tiret au lieu d'une date fausse
    $date_ou_tiret = function ($date) {
        return (empty($date) || strpos((string) $date, '0000-00-00') === 0) ? '—' : date_fr(substr($date, 0, 10));
    };

    // Montant d'une ligne : montant du sinistre (factures système, typfact 4) ou montant déposé
    $montant_ligne = function ($ligne) {
        return (float) (($ligne->typfact ?? null) == 4 ? ($ligne->montantsin ?? 0) : ($ligne->montdepot ?? 0));
    };

    if ($entete) {
        $periode_facture = libelle_periode($entete->periodconso);

        // Référence complète : l'ancienne coupe aux deux premiers segments transformait FACTURE-11-2026 en FACTURE-11
        $refact_affiche = trim((string) $entete->refact);

        $type_facture = substr($entete->codpresta, -1) == 'P'
            ? ($entete->complement == 0 ? 'Bons non complémentaires' : 'Bons complémentaires')
            : ($entete->type == 2 ? "Facture d'actes internes" : "Facture d'actes externes");

        $nom_medecin = $entete->codmed
            ? $all_model->get_field_by_id('medecin', 'nomedecin', 'codmed', $entete->codmed)
            : null;

        $total = $lignes->sum($montant_ligne);
        $nb_societes = $lignes->pluck('nomcli')->unique()->count();
    }
@endphp

<title>Bordereau récapitulatif {{ $numero_reglement }}</title>
<style>
    @page { margin: 10mm 10mm; }

    /* Largeur limitée : A4 portrait en PDF, et pas étiré sur un grand écran */
    .bdr {
        max-width: 190mm;
        margin: 0 auto;
        color: #20232a;
        font-family: "DejaVu Sans", Arial, Helvetica, sans-serif;
        font-size: 8.5pt;
    }

    .bdr table { width: 100%; border-collapse: collapse; }
    .bdr td, .bdr th { vertical-align: top; }

    /* En-tête compact */
    .bdr .bdr-entete td { padding: 0; vertical-align: middle; }
    .bdr .bdr-logo { width: 95px; height: 36px; }
    .bdr .bdr-titre {
        padding: 6px 10px;
        border-left: 3px solid #d71920;
        background: #20232a;
        color: #ffffff;
        text-align: right;
    }
    .bdr .bdr-titre strong { display: block; font-size: 10.5pt; letter-spacing: 0.03em; }
    .bdr .bdr-titre span { display: block; margin-top: 1px; color: #c2c6ce; font-size: 7pt; }

    /* Tampon « factures saisies » */
    .bdr .bdr-tampon {
        margin-top: 6px;
        padding: 3px;
        border: 1.5px solid #d71920;
        color: #d71920;
        font-size: 10pt;
        font-weight: bold;
        letter-spacing: 0.1em;
        text-align: center;
    }

    /* Bloc d'informations : 4 colonnes sur 2 lignes */
    .bdr .bdr-infos { margin-top: 8px; border: 1px solid #e5e7eb; }
    .bdr .bdr-infos td { width: 25%; padding: 4px 7px; border-bottom: 1px solid #e5e7eb; }
    .bdr .bdr-infos tr.bdr-derniere td { border-bottom: none; }
    .bdr .bdr-libelle {
        display: block;
        color: #a90f16;
        font-size: 6.5pt;
        font-weight: bold;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }
    .bdr .bdr-valeur { font-size: 8.5pt; font-weight: bold; }
    .bdr .bdr-valeur--rouge { color: #d71920; }

    /* Tableau des sinistres */
    .bdr .bdr-sinistres { margin-top: 8px; }
    .bdr .bdr-sinistres th {
        padding: 4px 6px;
        background: #20232a;
        color: #ffffff;
        font-size: 7pt;
        text-align: left;
        text-transform: uppercase;
    }
    .bdr .bdr-sinistres td { padding: 3px 6px; border-bottom: 1px solid #eceef1; font-size: 8pt; }
    .bdr .bdr-sinistres tbody tr:nth-child(even) td { background: #fafafb; }
    .bdr .bdr-sinistres .num { text-align: right; white-space: nowrap; }
    .bdr .bdr-sinistres .nowrap { white-space: nowrap; }
    .bdr .bdr-sinistres tfoot td {
        padding: 5px 6px;
        border-top: 1.5px solid #d71920;
        border-bottom: none;
        background: #fff2f2;
        color: #a90f16;
        font-size: 8.5pt;
        font-weight: bold;
    }

    .bdr .bdr-pied { margin-top: 4px; }
    .bdr .bdr-pied td { padding: 0; vertical-align: middle; }
    .bdr .bdr-compte { color: #707783; font-size: 7pt; font-style: italic; }
    .bdr .bdr-total {
        padding: 5px 10px;
        background: #d71920;
        color: #ffffff;
        font-size: 9.5pt;
        font-weight: bold;
        text-align: right;
        white-space: nowrap;
    }

    .bdr .bdr-mention { margin: 6px 0 0; color: #707783; font-size: 7pt; line-height: 1.35; }

    /* Signatures */
    .bdr .bdr-signatures { margin-top: 10px; page-break-inside: avoid; }
    .bdr .bdr-signatures td { width: 50%; padding: 0 5px 0 0; }
    .bdr .bdr-signatures td.bdr-droite { padding: 0 0 0 5px; }
    .bdr .bdr-case { height: 62px; padding: 5px 7px; border: 1px solid #c9ccd2; }
    .bdr .bdr-case strong { display: block; color: #a90f16; font-size: 7pt; text-transform: uppercase; }
    .bdr .bdr-case span { display: block; margin-top: 1px; color: #707783; font-size: 6.5pt; }

    .bdr .bdr-erreur {
        margin: 16px 0;
        padding: 10px;
        border: 1px solid #f0c5c7;
        background: #fff2f2;
        color: #a90f16;
        font-size: 9pt;
        text-align: center;
    }
</style>

<div class="bdr">
    <table class="bdr-entete">
        <tr>
            <td style="width: 110px;">
                <img class="bdr-logo" src="{{ $logo }}" alt="{{ $societe }}">
            </td>
            <td>
                <div class="bdr-titre">
                    <strong>BORDEREAU RÉCAPITULATIF DES FACTURES</strong>
                    <span>{{ $societe }} · édité le {{ date('d/m/Y à H:i') }}</span>
                </div>
            </td>
        </tr>
    </table>

    @if(!$entete)
        <div class="bdr-erreur">
            Aucun dossier trouvé pour le règlement <strong>{{ $numero_reglement }}</strong>.
            Vérifiez le numéro puis relancez l'impression.
        </div>
    @else
        @if($entete->traite == 1)
            <div class="bdr-tampon">FACTURES SAISIES</div>
        @endif

        <table class="bdr-infos">
            <tr>
                <td colspan="2">
                    <span class="bdr-libelle">Prestataire</span>
                    <span class="bdr-valeur">{{ $entete->codpresta }} — {{ $entete->nompresta }}</span>
                </td>
                <td>
                    <span class="bdr-libelle">N° de règlement</span>
                    <span class="bdr-valeur bdr-valeur--rouge">{{ $numero_reglement }}</span>
                </td>
                <td>
                    <span class="bdr-libelle">N° de facture</span>
                    <span class="bdr-valeur bdr-valeur--rouge">{{ $refact_affiche ?: '—' }}</span>
                </td>
            </tr>
            <tr class="bdr-derniere">
                <td>
                    <span class="bdr-libelle">Type</span>
                    <span class="bdr-valeur">{{ $type_facture }}</span>
                </td>
                <td>
                    <span class="bdr-libelle">Période · Dépôt</span>
                    <span class="bdr-valeur">{{ $periode_facture }} · {{ $date_ou_tiret($entete->datdep) }}</span>
                </td>
                <td>
                    <span class="bdr-libelle">Médecin en charge</span>
                    <span class="bdr-valeur">{{ $nom_medecin ?: '—' }}</span>
                </td>
                <td>
                    <span class="bdr-libelle">Montant déposé</span>
                    <span class="bdr-valeur bdr-valeur--rouge">{{ number_format($total, 0, ',', '.') }} F CFA</span>
                </td>
            </tr>
        </table>

        <table class="bdr-sinistres">
            <thead>
                <tr>
                    <th>N° sinistre</th>
                    <th>Type</th>
                    <th>Réf. facture</th>
                    <th>Date fact.</th>
                    <th>Société</th>
                    <th class="num">Montant F CFA</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lignes as $value)
                    <tr>
                        <td><strong>{{ $value->numrecep }}</strong></td>
                        <td class="nowrap">{{ $value->type == 2 ? 'Interne' : 'Externe' }}</td>
                        <td>{{ $value->refact }}</td>
                        <td class="nowrap">{{ $date_ou_tiret($value->datfact) }}</td>
                        <td>{{ $value->nomcli }}</td>
                        <td class="num">{{ number_format($montant_ligne($value), 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5">Total du règlement N° {{ $numero_reglement }}</td>
                    <td class="num">{{ number_format($total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <table class="bdr-pied">
            <tr>
                <td class="bdr-compte">
                    {{ $lignes->count() }} ligne{{ $lignes->count() > 1 ? 's' : '' }}
                    · {{ $nb_societes }} société{{ $nb_societes > 1 ? 's' : '' }}
                </td>
                <td style="width: 60%;">
                    <div class="bdr-total">TOTAL {{ $entete->codpresta }} : {{ number_format($total, 0, ',', '.') }} F CFA</div>
                </td>
            </tr>
        </table>

        <p class="bdr-mention">
            Ce bordereau atteste la réception du dossier, pas l'acceptation des montants,
            qui seront déterminés après contrôle et liquidation.
        </p>

        <table class="bdr-signatures">
            <tr>
                <td>
                    <div class="bdr-case">
                        <strong>Pour {{ $societe }} (réception)</strong>
                        <span>Nom, date et signature</span>
                    </div>
                </td>
                <td class="bdr-droite">
                    <div class="bdr-case">
                        <strong>Pour le prestataire</strong>
                        <span>Nom, date, signature et cachet</span>
                    </div>
                </td>
            </tr>
        </table>
    @endif
</div>