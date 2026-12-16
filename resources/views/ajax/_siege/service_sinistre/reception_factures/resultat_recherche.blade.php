<style>
    /* Styles propres au résultat ; les couleurs viennent de la page (.reception-factures) */
    .reception-factures .recep-resultat .recep-card-head .recep-total {
        margin-left: auto;
        padding: 10px 18px;
        border-radius: 10px;
        background: var(--recep-red, #d71920);
        box-shadow: 0 8px 18px rgba(215, 25, 32, 0.35);
        color: #ffffff;
        text-align: right;
    }

    .reception-factures .recep-resultat .recep-total-libelle {
        display: block;
        color: #ffffff;
        opacity: 0.9;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.08em;
    }

    .reception-factures .recep-resultat .recep-total-valeur {
        display: block;
        margin-top: 4px;
        color: #ffffff;
        font-size: 1.3rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        white-space: nowrap;
    }

    .reception-factures .recep-resultat .recep-resume {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }

    .reception-factures .recep-resultat .recep-resume-item {
        padding: 6px 11px;
        border: 1px solid var(--recep-line);
        border-radius: 999px;
        background: #ffffff;
        color: #3a4049;
        font-size: 0.74rem;
        font-weight: 700;
    }

    .reception-factures .recep-resultat .recep-resume-item strong {
        color: var(--recep-red-dark);
    }

    .reception-factures .recep-resultat .recep-panel + .recep-panel {
        margin-top: 16px;
    }

    .reception-factures .recep-resultat .recep-panel-titre {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 14px;
        color: var(--recep-ink);
        font-size: 0.86rem;
        font-weight: 800;
    }

    .reception-factures .recep-resultat .recep-panel-titre i {
        color: var(--recep-red);
        font-size: 1.05rem;
    }

    .reception-factures .recep-resultat .recep-num {
        color: var(--recep-ink);
        font-weight: 800;
        letter-spacing: 0.02em;
    }

    .reception-factures .recep-resultat .recep-ref {
        display: inline-flex;
        padding: 4px 9px;
        border: 1px solid #f0c5c7;
        border-radius: 6px;
        background: #fff2f2;
        color: var(--recep-red-dark);
        font-size: 0.74rem;
        font-weight: 750;
    }

    .reception-factures .recep-resultat .recep-type {
        display: inline-flex;
        padding: 4px 9px;
        border-radius: 999px;
        background: #f3f4f6;
        color: #3a4049;
        font-size: 0.7rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .reception-factures .recep-resultat .recep-type--interne {
        background: #20232a;
        color: #ffffff;
    }

    .reception-factures .recep-resultat .recep-montant-cellule {
        color: var(--recep-ink);
        font-weight: 800;
        white-space: nowrap;
    }

    .reception-factures .recep-resultat .table tfoot td {
        border-top: 1px solid var(--recep-line);
        background: #fafafb;
        color: var(--recep-ink);
        font-size: 0.8rem;
        font-weight: 800;
    }

    .reception-factures .recep-resultat .recep-avertissement {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 14px;
        padding: 12px 14px;
        border: 1px solid #f5d08a;
        border-radius: 10px;
        background: #fff8e6;
        color: #7a4700;
        font-size: 0.8rem;
        line-height: 1.5;
    }

    .reception-factures .recep-resultat .recep-grid--reception {
        align-items: start;
    }

    .reception-factures .recep-resultat .recep-field--date    { grid-column: span 4; }
    .reception-factures .recep-resultat .recep-field--medecin { grid-column: span 8; }

    /* Libellés de la date et du médecin en rouge */
    .reception-factures .recep-resultat .recep-grid--reception .form-label {
        color: var(--recep-red) !important;
        font-weight: 800;
    }

    .reception-factures .recep-resultat .recep-grid--reception .form-label .required {
        color: var(--recep-red-dark) !important;
    }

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

    .reception-factures .recep-resultat .recep-aide {
        display: block;
        margin-top: 6px;
        color: var(--recep-muted);
        font-size: 0.72rem;
    }

    .reception-factures .recep-resultat .recep-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid var(--recep-line);
    }

    .reception-factures .recep-resultat .recep-actions .recep-btn {
        width: auto;
        min-width: 210px;
    }

    /* Bouton Annuler : même dégradé noir-rouge que le bandeau, texte blanc */
    .reception-factures .recep-resultat .recep-btn--ghost {
        border: 1px solid rgba(215, 25, 32, 0.55) !important;
        background:
            radial-gradient(circle at 100% 0%, rgba(215, 25, 32, 0.55), transparent 62%),
            var(--recep-ink) !important;
        color: #ffffff !important;
    }

    .reception-factures .recep-resultat .recep-btn--ghost i {
        color: #ffffff;
    }

    .reception-factures .recep-resultat .recep-btn--ghost:hover,
    .reception-factures .recep-resultat .recep-btn--ghost:focus {
        border-color: var(--recep-red) !important;
        background:
            radial-gradient(circle at 100% 0%, rgba(215, 25, 32, 0.8), transparent 70%),
            var(--recep-ink) !important;
        color: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.15) !important;
    }

    @media (max-width: 767.98px) {
        .reception-factures .recep-resultat .recep-field--date,
        .reception-factures .recep-resultat .recep-field--medecin { grid-column: span 12; }
        .reception-factures .recep-resultat .recep-card-head { flex-wrap: wrap; }
        .reception-factures .recep-resultat .recep-card-head .recep-total { margin-left: 0; text-align: left; }
        .reception-factures .recep-resultat .recep-actions .recep-btn { width: 100%; }
    }
</style>

@php
    $liste = collect($sinistres ?? []);
    $total_reglement = $liste->sum(fn ($s) => (float) ($s->montantsin ?? 0));
    $nb_societes = $liste->pluck('nomcli')->unique()->count();
    $periodes = $liste->pluck('periodconso')->filter()->unique();
    $types = $liste->pluck('type')->unique();

    // Même valeur qu'avant (type de la dernière ligne), lue par traiter_reception_facture_systeme()
    $typefact = optional($liste->last())->type;
@endphp

@if($liste->isNotEmpty())
<form id="recep_form" method="POST" class="recep-resultat" onsubmit="return false;">
    <div class="recep-card">
        <div class="recep-card-head">
            <div class="recep-card-icon"><i class="ti ti-receipt"></i></div>
            <div>
                <h2>Règlement {{ $numregle ?? '' }}</h2>
                <span>
                    {{ $liste->count() }} sinistre{{ $liste->count() > 1 ? 's' : '' }}
                    · {{ $nb_societes }} société{{ $nb_societes > 1 ? 's' : '' }}
                    @foreach($periodes as $periode) · {{ libelle_periode($periode) }} @endforeach
                </span>
            </div>
            <div class="recep-total">
                <div class="recep-total-libelle">MONTANT DÉPOSÉ</div>
                <strong class="recep-total-valeur">{{ number_format($total_reglement, 0, ',', '.') }} F.CFA</strong>
            </div>
        </div>

        <div class="recep-card-body">
            <!-- Sinistres du règlement -->
            <div class="recep-panel">
                <p class="recep-panel-titre"><i class="ti ti-list-details" aria-hidden="true"></i> Sinistres liés à ce numéro de règlement</p>

                @if($types->count() > 1)
                    <div class="recep-avertissement" role="alert">
                        <i class="ti ti-alert-triangle" aria-hidden="true"></i>
                        <span>Ce règlement mélange des actes internes et externes. Vérifiez le type de facture avant de valider la réception.</span>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="tableau" class="table" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Réf. facture</th>
                                <th>N° sinistre</th>
                                <th>Type</th>
                                <th>Société</th>
                                <th class="text-end">Montant</th>
                                <th>Période</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($liste as $sinistre)
                                <tr>
                                    <td>
                                        <span class="recep-ref">{{ $sinistre->refact }}</span>
                                        <input type="hidden" class="sinistres" id="refact_{{ $sinistre->numrecep }}" name="refact_{{ $sinistre->numrecep }}" value="{{ $sinistre->refact }}">
                                    </td>
                                    <td><span class="recep-num">{{ $sinistre->numrecep }}</span></td>
                                    <td>
                                        @if($sinistre->type == 2)
                                            <span class="recep-type recep-type--interne">Actes internes</span>
                                        @else
                                            <span class="recep-type">Actes externes</span>
                                        @endif
                                    </td>
                                    <td>{{ $sinistre->nomcli }}</td>
                                    <td class="text-end"><span class="recep-montant-cellule">{{ number_format((float) ($sinistre->montantsin ?? 0), 0, ',', '.') }} F.CFA</span></td>
                                    <td>{{ libelle_periode($sinistre->periodconso) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4">Total · {{ $liste->count() }} sinistre{{ $liste->count() > 1 ? 's' : '' }}</td>
                                <td class="text-end">{{ number_format($total_reglement, 0, ',', '.') }} F.CFA</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Réception -->
            <div class="recep-panel">
                <p class="recep-panel-titre"><i class="ti ti-clipboard-check" aria-hidden="true"></i> Réception du dossier</p>

                <div class="recep-grid recep-grid--reception">
                    <div class="recep-field recep-field--date">
                        <label for="datedep" class="form-label">Date de dépôt <span class="required">*</span></label>
                        <input id="datedep" type="date" class="form-control" autocomplete="off"
                               value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}">
                        <span class="recep-aide">Date à laquelle le dossier papier est arrivé.</span>
                    </div>
                    <div class="recep-field recep-field--medecin">
                        <label for="codmed" class="form-label">Médecin en charge du dossier <span class="required">*</span></label>
                        <select id="codmed" class="select2 form-select form-select-lg">
                            <option value="0">Sélectionnez un médecin</option>
                            @foreach($medecins as $value)
                                <option value="{{ $value->codmed }}">{{ $value->nomedecin }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="recep-actions">
                    <button type="button" class="recep-btn recep-btn--ghost" onclick="appelle_page('reception_factures_systeme');">
                        <i class="ti ti-x"></i> Annuler
                    </button>
                    <button type="button" class="recep-btn" onclick="traiter_reception_facture_systeme();">
                        <i class="ti ti-check"></i> Valider la réception
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@else
<div class="offcanvas-header">
    <span></span>
    <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset"
        data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="recep-empty">
    <i class="ti ti-file-off"></i>
    <strong>Aucune facture trouvée</strong>
    <span>Vérifiez le numéro de règlement inscrit sur le bordereau, puis relancez la recherche.</span>
</div>
@endif

<input type="hidden" id="numregle" value="{{ $numregle ?? '' }}">
<input type="hidden" id="typefact" value="{{ $typefact ?? '' }}">
<input type="hidden" id="codpresta" value="{{ $codpresta ?? '' }}">

<script src="{{ config('app.url') }}public/thm/assets/js/forms-selects.js"></script>
<script>
    if (typeof window.initializeFormSelects === 'function') {
        window.initializeFormSelects($('#div_retour'));
    }

    $('#datedep').focus();

    $(document).ready(function () {
        if ($.fn.DataTable) {
            if ($.fn.DataTable.isDataTable('#tableau')) {
                $('#tableau').DataTable().destroy();
            }
            $('#tableau').DataTable({
                paging: false,
                info: false,
                order: [],
                language: { search: 'Rechercher :', zeroRecords: 'Aucun sinistre ne correspond.' }
            });
        }
    });
</script>