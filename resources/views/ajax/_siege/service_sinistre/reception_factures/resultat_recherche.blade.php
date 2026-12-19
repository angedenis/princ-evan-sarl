<style>
    /* Résultat de la recherche d'un règlement ; les couleurs viennent de la page (.reception-factures) */
    .recep-resultat { --recep-gris: #5f6672; --recep-filet: #eceef1; }
    .recep-resultat .recep-bloc { padding: 24px 26px; }
    .recep-resultat .recep-bloc + .recep-bloc { border-top: 1px solid var(--recep-filet); }
    .recep-resultat .recep-titre { margin: 0 0 4px; color: var(--recep-ink); font-size: 1.02rem; font-weight: 800; }
    .recep-resultat .recep-intro { max-width: 75ch; margin: 0 0 16px; color: var(--recep-gris); font-size: .84rem; line-height: 1.5; }

    .recep-resultat .recep-entete { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 14px 32px; }
    .recep-resultat .recep-entete h2 { margin: 0; color: var(--recep-ink); font-size: 1.3rem; font-weight: 800; line-height: 1.3; }
    .recep-resultat .recep-entete p { margin: 5px 0 0; color: var(--recep-gris); font-size: .86rem; line-height: 1.5; }
    .recep-resultat .recep-total { text-align: right; }
    .recep-resultat .recep-total small { display: block; color: var(--recep-gris); font-size: .82rem; font-weight: 700; }
    .recep-resultat .recep-total strong { color: var(--recep-ink); font-size: 2rem; font-weight: 800; line-height: 1.15; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .recep-resultat .recep-total strong span { font-size: 1rem; }

    .recep-resultat .recep-faits { display: flex; flex-wrap: wrap; align-items: flex-start; gap: 12px 34px; margin: 18px 0 0; }
    .recep-resultat .recep-faits dt { color: var(--recep-gris); font-size: .78rem; font-weight: 600; }
    .recep-resultat .recep-faits dd { margin: 2px 0 0; color: var(--recep-ink); font-size: .9rem; font-weight: 700; }
    .recep-resultat .recep-faits .recep-fait-large { flex-basis: 100%; }

    .recep-resultat .recep-avertissement { display: flex; align-items: flex-start; gap: 10px; margin-top: 18px; padding: 12px 16px; border-radius: 10px; background: #fff7e6; color: #6f4500; font-size: .84rem; line-height: 1.5; }
    .recep-resultat .recep-avertissement i { margin-top: 2px; font-size: 1.1rem; }

    /* Tableau : en-tête fixe, les lignes défilent pour garder la réception à portée */
    .recep-resultat .recep-outils { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px 20px; margin-bottom: 14px; }
    .recep-resultat .recep-outils .recep-titre { margin: 0; }
    .recep-resultat .recep-outils .form-control { flex: 0 1 300px; width: auto; }
    .recep-resultat .recep-table-zone { max-height: 440px; overflow: auto; border: 1px solid var(--recep-filet); border-radius: 12px; }
    .reception-factures #div_retour .recep-resultat .table { width: 100%; font-size: .84rem; }
    .reception-factures #div_retour .recep-resultat .table thead th { position: sticky; top: 0; z-index: 2; padding: 12px 14px; border: 0; background: var(--recep-red); color: #fff; font-size: .78rem; font-weight: 700; letter-spacing: 0; text-transform: none; }
    .reception-factures #div_retour .recep-resultat .table td { padding: 12px 14px; border-color: var(--recep-filet); }
    .reception-factures #div_retour .recep-resultat .table tbody strong { color: var(--recep-ink); }
    .reception-factures #div_retour .recep-resultat .table tfoot td { position: sticky; bottom: 0; border-top: 1px solid #cfd3d9; background: #f6f7f9; color: var(--recep-ink); font-weight: 800; }
    .recep-resultat .recep-table-zone { scroll-padding: 48px 0; }
    .recep-resultat .recep-table-zone:focus-visible { outline: 2px solid var(--recep-red); outline-offset: 2px; }
    .recep-resultat #recep_titre:focus { outline: none; }
    .recep-resultat .recep-tri { display: inline-flex; align-items: center; gap: 5px; min-height: 28px; padding: 0; border: 0; background: transparent; color: inherit; font: inherit; white-space: nowrap; cursor: pointer; }
    .recep-resultat .recep-tri i { font-size: .95rem; opacity: .7; }
    .recep-resultat .recep-tri:hover, .recep-resultat [aria-sort] .recep-tri { text-decoration: underline; text-underline-offset: 4px; }
    .recep-resultat [aria-sort] .recep-tri i { opacity: 1; }
    .recep-resultat .recep-tri:focus-visible { outline: 2px solid #fff; outline-offset: 3px; border-radius: 3px; }
    .recep-resultat [aria-invalid="true"] { border-color: var(--recep-red) !important; }
    .recep-resultat .recep-nombre { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .recep-resultat .recep-type { display: inline-block; padding: 4px 10px; border-radius: 999px; background: #eef0f2; color: #3a4049; font-size: .76rem; font-weight: 700; white-space: nowrap; }
    .recep-resultat .recep-type--interne { background: #fff2f2; color: var(--recep-red-dark); }
    .recep-resultat .recep-aucun { margin: 0; padding: 24px; color: var(--recep-gris); font-size: .84rem; text-align: center; }
    .recep-resultat [hidden] { display: none !important; }

    .recep-resultat .recep-statut { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; background: #eef0f2; color: #3a4049; font-size: .76rem; font-weight: 700; white-space: nowrap; }
    .recep-resultat .recep-statut::before { width: 7px; height: 7px; border-radius: 50%; background: currentColor; content: ""; }
    .recep-resultat .recep-statut--pieces_manquantes { background: #fff1d6; color: #7a4d00; }
    .recep-resultat .recep-statut--recu, .recep-resultat .recep-statut--valide { background: #e9f7f1; color: #0c6648; }

    /* Réception */
    .recep-resultat .recep-grid--reception { align-items: start; gap: 16px; }
    .recep-resultat .recep-field--date { grid-column: span 4; }
    .recep-resultat .recep-field--medecin { grid-column: span 8; }
    .recep-resultat .recep-field--observation { grid-column: span 12; }
    .recep-resultat .recep-erreur { display: block; margin-top: 5px; color: #b3141a; font-size: .78rem; font-weight: 700; }
    /* Date de dépôt : le rouge remplace la couleur du thème dans tous les états */
    .reception-factures .recep-resultat #datedep {
        height: 48px;
        border: 1px solid #f0c5c7 !important;
        background-color: #ffffff !important;
        color: var(--recep-ink);
        font-weight: 700;
        caret-color: var(--recep-red);
        accent-color: var(--recep-red);
        color-scheme: light;
    }

    .reception-factures .recep-resultat #datedep:hover {
        border-color: #e8a3a6 !important;
    }

    .reception-factures .recep-resultat #datedep:focus,
    .reception-factures .recep-resultat #datedep:focus-visible {
        border-color: var(--recep-red) !important;
        background-color: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.12) !important;
        outline: none !important;
    }

    /* Partie de la date sélectionnée (jour, mois, année) : rouge au lieu du bleu du navigateur */
    /* :focus pour les anciens Chrome/Edge, :focus-within pour les versions récentes (règles séparées :
       un sélecteur non reconnu dans une liste annulerait toute la règle) */
    .reception-factures .recep-resultat #datedep::-webkit-datetime-edit-day-field:focus,
    .reception-factures .recep-resultat #datedep::-webkit-datetime-edit-month-field:focus,
    .reception-factures .recep-resultat #datedep::-webkit-datetime-edit-year-field:focus {
        border-radius: 3px;
        background-color: var(--recep-red) !important;
        color: #ffffff !important;
    }

    .reception-factures .recep-resultat #datedep::-webkit-datetime-edit-day-field:focus-within,
    .reception-factures .recep-resultat #datedep::-webkit-datetime-edit-month-field:focus-within,
    .reception-factures .recep-resultat #datedep::-webkit-datetime-edit-year-field:focus-within {
        border-radius: 3px;
        background-color: var(--recep-red) !important;
        color: #ffffff !important;
    }

    .reception-factures .recep-resultat #datedep::selection {
        background: rgba(215, 25, 32, 0.18);
        color: var(--recep-red-dark);
    }

    /* Icône du calendrier teintée en rouge */
    .reception-factures .recep-resultat #datedep::-webkit-calendar-picker-indicator {
        cursor: pointer;
        filter: invert(17%) sepia(94%) saturate(4600%) hue-rotate(352deg) brightness(88%) contrast(97%);
    }

    /* Médecin (select2) : même bordure rouge au focus */
    .reception-factures .recep-resultat .recep-field--medecin .select2-selection {
        min-height: 48px;
        border-color: #f0c5c7 !important;
    }

    .reception-factures .recep-resultat .recep-field--medecin .select2-container--focus .select2-selection,
    .reception-factures .recep-resultat .recep-field--medecin .select2-container--open .select2-selection {
        border-color: var(--recep-red) !important;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.12) !important;
    }

    /* Liste du médecin : option survolée en rouge, uniquement quand ce résultat est affiché */
    body:has(.recep-resultat) .select2-results__option--highlighted,
    body:has(.recep-resultat) .select2-results__option[aria-selected="true"] {
        background-color: var(--recep-red, #d71920) !important;
        color: #ffffff !important;
    }

    body:has(.recep-resultat) .select2-search__field:focus {
        border-color: #d71920 !important;
        outline: none !important;
    }

    .recep-resultat .recep-aide { color: var(--recep-gris); font-size: .76rem; }
    .recep-resultat .recep-field--medecin .select2-selection { position: relative; }
    .recep-resultat .recep-field--medecin .select2-selection__rendered { padding-right: 38px !important; padding-left: 14px !important; }
    .recep-resultat .recep-field--medecin .select2-selection__arrow { display: none; }
    .recep-resultat .recep-field--medecin .select2-selection::after { position: absolute; top: 50%; right: 16px; width: 8px; height: 8px; margin-top: -6px; border-right: 2px solid #707783; border-bottom: 2px solid #707783; transform: rotate(45deg); content: ""; pointer-events: none; }

    .recep-resultat .recep-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 10px; margin-top: 22px; }
    .recep-resultat .recep-actions .recep-btn { width: auto; min-height: 46px; padding: 10px 20px; }
    .recep-resultat .recep-btn:disabled { opacity: .55; cursor: wait; transform: none; box-shadow: none; }
    .recep-resultat .recep-btn:focus-visible { outline: 2px solid var(--recep-red); outline-offset: 2px; }
    .recep-resultat .recep-btn--ghost { border-color: transparent; background: #f1f2f4; color: var(--recep-ink); }
    .recep-resultat .recep-btn--ghost:hover, .recep-resultat .recep-btn--ghost:focus { border-color: transparent; background: #e6e8ec; color: var(--recep-ink); box-shadow: none; }
    .recep-resultat .recep-btn--alerte { background: #fff1d6; color: #7a4d00; }
    .recep-resultat .recep-btn--alerte:hover, .recep-resultat .recep-btn--alerte:focus { background: #ffe6b8; color: #7a4d00; }

    @media (max-width: 767.98px) {
        .recep-resultat .recep-bloc { padding: 18px 16px; }
        .recep-resultat .recep-total { text-align: left; }
        .recep-resultat .recep-field--date, .recep-resultat .recep-field--medecin { grid-column: 1 / -1; }
        .recep-resultat .recep-outils .form-control, .recep-resultat .recep-actions .recep-btn { flex: 1 1 100%; width: 100%; }
        .recep-resultat .recep-table-zone { max-height: none; border: 0; }
        .recep-resultat #tableau thead { display: none; }
        .recep-resultat #tableau, .recep-resultat #tableau tbody, .recep-resultat #tableau tfoot, .recep-resultat #tableau tr { display: block; width: 100%; }
        .recep-resultat #tableau tr { padding: 12px 0; border-top: 1px solid #dcdfe4; }
        .reception-factures #div_retour .recep-resultat #tableau td { position: static; display: flex; justify-content: space-between; gap: 16px; padding: 4px 0; border: 0; background: transparent; text-align: right; }
        .recep-resultat #tableau td[data-label]::before { color: var(--recep-gris); font-weight: 600; text-align: left; content: attr(data-label); }
        .recep-resultat #tableau td:empty { display: none !important; }
    }
</style>

@php
    $liste = collect($sinistres ?? []);
    $total_reglement = $liste->sum(fn ($s) => (float) ($s->montantsin ?? 0));
    $nb_societes = $liste->pluck('nomcli')->unique()->count();
    $periodes = $liste->pluck('periodconso')->filter()->unique();
    $types = $liste->pluck('type')->unique();

    $montant_ = fn ($n) => number_format((float) $n, 0, ',', '.');
    $type_ = fn ($t) => $t == 2 ? 'Actes internes' : 'Actes externes';

    // Le serveur refuse une date de dépôt antérieure à la facture : la limite est annoncée avant l'envoi
    $date_facture = substr((string) $liste->pluck('datfact')->filter()->max(), 0, 10);
    $date_min = preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_facture) && $date_facture >= '1900-01-01' ? $date_facture : '';

    // Même valeur qu'avant (type de la dernière ligne), lue par traiter_reception_facture_systeme()
    $typefact = optional($liste->last())->type;

    // Factures déposées sur le portail : en-tête de facture et bons réellement facturés
    $nouveau_circuit = $nouveau_circuit ?? false;
    $lignes_portail = $lignes_portail ?? collect();
    $factures_portail = $lignes_portail->pluck('facture')->filter()->unique('id');
    // Statut par ligne : utile seulement s'il varie (sinon il est déjà donné avec la facture)
    $statut_par_ligne = $nouveau_circuit && ($lignes_portail->count() < $liste->count() || $lignes_portail->pluck('statut')->unique()->count() > 1);
    $libelles_statut = ['depose' => 'Déposée', 'pieces_manquantes' => 'Pièces manquantes', 'recu' => 'Réceptionnée', 'valide' => 'Validée'];
@endphp

@if($liste->isNotEmpty())
<form id="recep_form" method="POST" class="recep-resultat" onsubmit="return false;">
    <div class="recep-card">
        <div class="recep-bloc">
            <div class="recep-entete">
                <div>
                    <h2 id="recep_titre" tabindex="-1">Règlement {{ $numregle ?? '' }}</h2>
                    <p>
                        {{ $liste->count() }} sinistre{{ $liste->count() > 1 ? 's' : '' }}
                        · {{ $nb_societes }} société{{ $nb_societes > 1 ? 's' : '' }}
                        @foreach($periodes as $periode) · {{ mb_strtolower(libelle_periode($periode)) }} @endforeach
                        @if($types->count() === 1) · {{ mb_strtolower($type_($types->first())) }} @endif
                    </p>
                </div>
                <div class="recep-total">
                    <small>Montant déposé</small>
                    <strong>{{ $montant_($total_reglement) }} <span>F CFA</span></strong>
                </div>
            </div>

            @foreach($factures_portail as $facture_portail)
                <dl class="recep-faits">
                    <div><dt>Facture du portail</dt><dd>{{ $facture_portail->refact }}</dd></div>
                    <div><dt>Réf. interne</dt><dd>F-{{ str_pad((string) $facture_portail->id, 6, '0', STR_PAD_LEFT) }}</dd></div>
                    <div><dt>Déposée le</dt><dd>{{ date_fr(substr((string) ($facture_portail->date_depot ?? $facture_portail->datfact), 0, 10)) }}{{ $facture_portail->cree_par ? ' par '.$facture_portail->cree_par : '' }}</dd></div>
                    <div><dt>Montant réclamé</dt><dd>{{ $montant_($facture_portail->montant_reclame) }} F CFA</dd></div>
                    <div><dt>Statut</dt><dd><span class="recep-statut recep-statut--{{ $facture_portail->statut }}">{{ $libelles_statut[$facture_portail->statut] ?? $facture_portail->statut }}</span></dd></div>
                    @if($facture_portail->statut === 'pieces_manquantes' && $facture_portail->observation_reception)
                        <div class="recep-fait-large"><dt>Pièces manquantes</dt><dd>{{ $facture_portail->observation_reception }}</dd></div>
                    @endif
                </dl>
            @endforeach

            @if($types->count() > 1)
                <div class="recep-avertissement" role="alert">
                    <i class="ti ti-alert-triangle" aria-hidden="true"></i>
                    <span>Ce règlement mélange des actes internes et externes. Vérifiez le type de facture avant de valider la réception.</span>
                </div>
            @endif
        </div>

        <!-- Sinistres du règlement -->
        <div class="recep-bloc">
            <div class="recep-outils">
                <h3 class="recep-titre" id="recep_titre_sinistres">Sinistres à vérifier</h3>
                @if($liste->count() > 8)
                    <input type="search" id="recep_filtre" class="form-control" autocomplete="off" placeholder="Société, référence ou n° sinistre" aria-label="Filtrer les sinistres">
                @endif
            </div>
            @if($nouveau_circuit)
                <p class="recep-intro">Seuls les bons listés sur ces factures seront repris dans le décompte (les bons détachés par le prestataire restent en attente d'une facture ultérieure).</p>
            @endif
            <div class="recep-table-zone" tabindex="0" role="region" aria-labelledby="recep_titre_sinistres">
                <table id="tableau" class="table">
                    <thead>
                        <tr>
                            <th scope="col"><button type="button" class="recep-tri" data-tri="texte">Société<i class="ti ti-selector" aria-hidden="true"></i></button></th>
                            <th scope="col"><button type="button" class="recep-tri" data-tri="texte">Réf. facture<i class="ti ti-selector" aria-hidden="true"></i></button></th>
                            <th scope="col"><button type="button" class="recep-tri" data-tri="texte">N° sinistre<i class="ti ti-selector" aria-hidden="true"></i></button></th>
                            @if($types->count() > 1)<th scope="col"><button type="button" class="recep-tri" data-tri="texte">Type<i class="ti ti-selector" aria-hidden="true"></i></button></th>@endif
                            @if($periodes->count() > 1)<th scope="col"><button type="button" class="recep-tri" data-tri="texte">Période<i class="ti ti-selector" aria-hidden="true"></i></button></th>@endif
                            @if($statut_par_ligne)<th scope="col"><button type="button" class="recep-tri" data-tri="texte">Statut<i class="ti ti-selector" aria-hidden="true"></i></button></th>@endif
                            @if($nouveau_circuit)<th scope="col" class="recep-nombre"><button type="button" class="recep-tri" data-tri="nombre">Bons facturés<i class="ti ti-selector" aria-hidden="true"></i></button></th>@endif
                            <th scope="col" class="recep-nombre"><button type="button" class="recep-tri" data-tri="nombre">Montant (F CFA)<i class="ti ti-selector" aria-hidden="true"></i></button></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($liste as $sinistre)
                            <tr>
                                <td data-label="Société"><strong>{{ $sinistre->nomcli }}</strong></td>
                                <td data-label="Réf. facture"><span>{{ $sinistre->refact }}</span><input type="hidden" class="sinistres" id="refact_{{ $sinistre->numrecep }}" name="refact_{{ $sinistre->numrecep }}" value="{{ $sinistre->refact }}"></td>
                                <td data-label="N° sinistre">{{ $sinistre->numrecep }}</td>
                                @if($types->count() > 1)
                                    <td data-label="Type"><span class="recep-type {{ $sinistre->type == 2 ? 'recep-type--interne' : '' }}">{{ $type_($sinistre->type) }}</span></td>
                                @endif
                                @if($periodes->count() > 1)
                                    <td data-label="Période" data-valeur="{{ $sinistre->periodconso }}">{{ libelle_periode($sinistre->periodconso) }}</td>
                                @endif
                                @if($nouveau_circuit)
                                    @php $ligne_portail = $lignes_portail[$sinistre->numrecep] ?? null; @endphp
                                    @if($statut_par_ligne)<td data-label="Statut"><span class="recep-statut {{ $ligne_portail ? 'recep-statut--'.$ligne_portail->statut : '' }}">{{ $ligne_portail ? ($libelles_statut[$ligne_portail->statut] ?? 'Ancien circuit') : 'Ancien circuit' }}</span></td>@endif
                                    <td class="recep-nombre" data-label="Bons facturés" data-valeur="{{ $ligne_portail->nb_bons ?? -1 }}">{{ $ligne_portail->nb_bons ?? '—' }}</td>
                                @endif
                                <td class="recep-nombre" data-label="Montant" data-valeur="{{ (float) ($sinistre->montantsin ?? 0) }}"><strong>{{ $montant_($sinistre->montantsin ?? 0) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="{{ 3 + ($types->count() > 1 ? 1 : 0) + ($periodes->count() > 1 ? 1 : 0) + ($statut_par_ligne ? 1 : 0) }}">Total du règlement</td>
                            @if($nouveau_circuit)
                            <td class="recep-nombre" data-label="Bons facturés">{{ $lignes_portail->sum('nb_bons') }}</td>
                            @endif
                            <td class="recep-nombre" data-label="Montant">{{ $montant_($total_reglement) }}</td>
                        </tr>
                    </tfoot>
                </table>
                <p class="recep-aucun" id="recep_aucun" role="status" hidden>Aucun sinistre ne correspond à ce filtre.</p>
            </div>
        </div>

        <!-- Réception -->
        <div class="recep-bloc">
            <h3 class="recep-titre">Réception du dossier</h3>
            <p class="recep-intro">Vérifiez les sinistres avec le dossier papier avant de valider.</p>

            <div class="recep-grid recep-grid--reception">
                <div class="recep-field recep-field--date">
                    <label for="datedep" class="form-label">Date de dépôt <span class="required">*</span></label>
                    <input id="datedep" type="date" class="form-control" autocomplete="off"
                           value="{{ date('Y-m-d') }}" min="{{ $date_min }}" max="{{ date('Y-m-d') }}" aria-describedby="datedep_aide">
                    <span class="recep-aide" id="datedep_aide">Arrivée du dossier papier{{ $date_min ? ', au plus tôt le '.date('d/m/Y', strtotime($date_min)).' (date de facture)' : '' }}.</span>
                </div>
                <div class="recep-field recep-field--medecin">
                    <label for="codmed" class="form-label">Médecin en charge du dossier @if($typefact == 2)<span class="required">*</span>@else<span>(facultatif)</span>@endif</label>
                    <select id="codmed" class="form-select">
                        <option value="0">Sélectionnez un médecin</option>
                        @foreach($medecins as $value)
                            <option value="{{ $value->codmed }}">{{ $value->nomedecin }}</option>
                        @endforeach
                    </select>
                </div>
                @if($nouveau_circuit)
                <div class="recep-field recep-field--observation">
                    <label for="observation_reception" class="form-label">Observation / pièces manquantes</label>
                    <textarea id="observation_reception" class="form-control" rows="2" maxlength="1000" aria-describedby="observation_reception_aide"
                              placeholder="Ex. : ordonnance manquante pour le bon 12345, feuille de soins illisible…">{{ optional($factures_portail->first())->observation_reception }}</textarea>
                    <span class="recep-aide" id="observation_reception_aide">Obligatoire pour signaler des pièces manquantes ; facultatif pour une réception normale.</span>
                </div>
                @endif
            </div>

            <div class="recep-actions">
                <button type="button" class="recep-btn recep-btn--ghost" onclick="appelle_page('reception_factures_systeme');">
                    <i class="ti ti-x" aria-hidden="true"></i> Annuler
                </button>
                @if($nouveau_circuit)
                <button type="button" class="recep-btn recep-btn--ghost recep-btn--alerte" onclick="signaler_pieces_manquantes_reception();">
                    <i class="ti ti-file-alert" aria-hidden="true"></i> Pièces manquantes
                </button>
                @endif
                <button type="button" class="recep-btn" id="recep_valider" onclick="traiter_reception_facture_systeme();">
                    <i class="ti ti-check" aria-hidden="true"></i> <span>Valider la réception</span>
                </button>
            </div>
        </div>
    </div>
</form>
@else
<div class="recep-empty">
    <i class="ti ti-file-off" aria-hidden="true"></i>
    <strong>Aucune facture trouvée</strong>
    <span>Vérifiez le numéro de règlement inscrit sur le bordereau, puis relancez la recherche.</span>
</div>
@endif

<input type="hidden" id="numregle" value="{{ $numregle ?? '' }}">
<input type="hidden" id="typefact" value="{{ $typefact ?? '' }}">
<input type="hidden" id="codpresta" value="{{ $codpresta ?? '' }}">
<input type="hidden" id="action_signaler_pieces_manquantes_reception" value="{{ url('signaler_pieces_manquantes_reception') }}">

<script>
    // Select2 initialisé ici : pas de dépendance au fichier forms-selects.js, absent selon l'adresse du serveur
    (function () {
        var $codmed = $('#codmed');
        if ($codmed.length && $.fn.select2) {
            $codmed.wrap('<div class="position-relative"></div>').select2({
                width: '100%', dropdownParent: $codmed.parent(),
                minimumResultsForSearch: $codmed.find('option').length > 13 ? 0 : Infinity,
                language: { noResults: function () { return 'Aucun médecin trouvé'; } }
            });
        }

        // Le règlement trouvé est amené en haut de l'écran (après le retour en haut fait par la recherche)
        setTimeout(function () {
            var $titre = $('#recep_titre');
            if (!$titre.length) { return; }
            $titre[0].focus({ preventScroll: true });
            $('html, body').animate({ scrollTop: Math.max(0, $('#recep_form').offset().top - 100) }, 200);
        }, 300);

        // Tri au clic sur un en-tête : croissant, puis décroissant
        $('#tableau .recep-tri').on('click', function () {
            var $th = $(this).closest('th'), col = $th.index(), nombre = $(this).data('tri') === 'nombre';
            var sens = $th.attr('aria-sort') === 'ascending' ? -1 : 1;
            $('#tableau th').removeAttr('aria-sort').find('.recep-tri i').attr('class', 'ti ti-selector');
            $th.attr('aria-sort', sens === 1 ? 'ascending' : 'descending').find('.recep-tri i').attr('class', 'ti ti-chevron-' + (sens === 1 ? 'up' : 'down'));
            var valeur = function (tr) { var $td = $(tr).children().eq(col), v = $td.attr('data-valeur'); return v !== undefined ? v : $td.text().trim(); };
            var lignes = $('#tableau tbody tr').get().sort(function (a, b) {
                return sens * (nombre ? valeur(a) - valeur(b) : valeur(a).localeCompare(valeur(b), 'fr', { numeric: true }));
            });
            $('#tableau tbody').append(lignes);
        });

        $('#recep_filtre').on('input', function () {
            var t = this.value.trim().toLowerCase(), n = 0;
            $('#tableau tbody tr').each(function () {
                var ok = $(this).text().toLowerCase().indexOf(t) !== -1;
                this.hidden = !ok; n += ok ? 1 : 0;
            });
            $('#recep_aucun')[0].hidden = n > 0;
        });
    })();

    // Message sous le champ concerné, retiré dès qu'il change
    function recep_signaler(selecteur, message) {
        var $c = $(selecteur), $champ = $c.closest('.recep-field'), id = $c.attr('id') + '_erreur', aide = $c.attr('id') + '_aide';
        var $vise = $c.data('select2') ? $c.next('.select2-container').find('.select2-selection') : $c;
        $champ.find('.recep-erreur').remove();
        $('<span class="recep-erreur" role="alert"></span>').attr('id', id).text(message).appendTo($champ);
        $vise.attr({ 'aria-invalid': 'true', 'aria-describedby': id });
        $c.off('.recep').one('input.recep change.recep', function () {
            $vise.removeAttr('aria-invalid aria-describedby');
            if (document.getElementById(aide)) { $vise.attr('aria-describedby', aide); }
            $champ.find('.recep-erreur').remove();
        });
        $vise.trigger('focus');
    }

    // Numéro du règlement affiché (et non celui du champ de recherche, qui a pu être modifié depuis)
    function recep_numregle() { return $('#div_retour input[type="hidden"]#numregle').val(); }

    // Facture du portail dont le dossier papier est incomplet : elle reste en attente, rien n'est saisi
    function signaler_pieces_manquantes_reception() {
        var observation = $.trim($('#observation_reception').val() || '');
        if (observation === '') {
            recep_signaler('#observation_reception', 'Précisez les pièces manquantes.');
            return;
        }

        Swal.fire({
            title: 'Signaler des pièces manquantes ?',
            text: 'La facture restera en attente : aucun bon ne sera saisi tant que le dossier n\'est pas complet.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui, signaler',
            cancelButtonText: 'Non'
        }).then(function (result) {
            if (!result.isConfirmed) { return; }
            $.ajax({
                url: $('#action_signaler_pieces_manquantes_reception').val(),
                type: 'post',
                dataType: 'json',
                data: { numregle: recep_numregle(), observation: observation },
                success: function (response) {
                    Swal.fire({ icon: 'success', title: 'Pièces manquantes signalées', text: response.message });
                    appelle_page('reception_factures_systeme');
                },
                error: function (x) {
                    Swal.fire({ icon: 'error', title: 'Action impossible', text: (x.responseJSON && x.responseJSON.message) || 'Erreur serveur, actualisez la page svp.' });
                }
            });
        });
    }
</script>

<script>
// Propre à cette page : remplace la version du JS global (dashboard_scripts_du_dashboard_3.min.js)
function traiter_reception_facture_systeme() {

    var numregle = recep_numregle();
    var codpresta = $("#codpresta").val();
    var codmed = $("#codmed").val();
    var datedep = $("#datedep").val();
    var typefact = $("#typefact").val();
    var recep_form = $("#recep_form").serialize();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })


    if (datedep == '') { recep_signaler('#datedep', 'Renseignez la date de dépôt.'); return; }
    var champ_date = document.getElementById('datedep');
    if (champ_date.max && datedep > champ_date.max) { recep_signaler('#datedep', 'La date de dépôt ne peut pas être dans le futur.'); return; }
    if (champ_date.min && datedep < champ_date.min) { recep_signaler('#datedep', 'La date de dépôt ne peut pas précéder la date de facture (' + champ_date.min.split('-').reverse().join('/') + ').'); return; }
    if (typefact == 2 && codmed == 0) { recep_signaler('#codmed', 'Indiquez le médecin en charge du dossier.'); return; }

    Swal.fire({
        icon: 'question',
        title: 'Valider la réception de ' + $('<i>').text(numregle).html() + ' ?',
        html: '{{ $liste->count() }} sinistre(s) · <strong>{{ $montant_($total_reglement) }} F CFA</strong><br>Dossier déposé le ' + datedep.split('-').reverse().join('/')
            + (codmed != 0 ? '<br>Médecin : ' + $('<i>').text($('#codmed option:selected').text()).html() : '')
            + '<br><br>Les bons seront repris dans le décompte.',
        showCancelButton: true, confirmButtonText: 'Valider la réception', cancelButtonText: 'Revenir au dossier',
        confirmButtonColor: '#d71920', reverseButtons: true
    }).then(function (choix) { if (choix.isConfirmed) { envoyer(); } });

    function envoyer() {
        // La fiche reste affichée pendant l'envoi : en cas de refus, rien n'est à ressaisir
        var $boutons = $('#recep_form .recep-actions .recep-btn').prop('disabled', true);
        $('#recep_valider span').text('Enregistrement…');
        function liberer() {
            $boutons.prop('disabled', false);
            $('#recep_valider span').text('Valider la réception');
            $('.boutons').show();
        }

        var url = $("#action_traiter_reception_facture_systeme").val();
        $('.boutons').hide();

        $.ajax({
            url: url,
            data: recep_form + "&numregle=" + encodeURIComponent(numregle) + "&codpresta=" + encodeURIComponent(codpresta) + "&codmed=" + encodeURIComponent(codmed) + "&datedep=" + encodeURIComponent(datedep)
                + "&observation=" + encodeURIComponent($("#observation_reception").val() || ''),
            type: 'post',
            success: function(response) {
                if (response != 'ok') {
                    liberer();
                    Swal.fire({ icon: 'error', title: 'Réception non enregistrée', text: 'Réponse inattendue du serveur. Relancez la recherche pour vérifier l\'état du règlement.' });
                    return;
                }
                $("#div_retour").html('');

                if (response == 'ok') {
                    $("#numregle").focus();
                    $("#numero_reglement_cache").val(numregle);
                    $("#numregle").val('');
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Facture receptionée et traitée avec succès.</font>'
                    });

                    // OUVERTURE DU LIEN D'IMPRESSION
                    $("#div_lien_imprime").show();
                    window.open($("#url_de_base").val() + 'imprimer_bordereau_reception/' + numregle, '_blank');
                }

                $('.boutons').show();
                $('html, body').animate({ scrollTop: '0px' }, 250);
            },
            error: function(x, xs, xt) {
                liberer();

                // Erreur métier (date de dépôt, bons déjà sur un autre sinistre, déjà réceptionnée...) : message du serveur
                var message = (x.responseJSON && x.responseJSON.message) ? x.responseJSON.message : 'Erreur serveur, actualisez la page svp.';
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: 'Réception non enregistrée',
                    text: message,
                    showConfirmButton: true,
                    timer: 15000
                })
                return;
            }
        });
    }
}
</script>
