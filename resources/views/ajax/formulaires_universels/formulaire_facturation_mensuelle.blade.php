<style>
    .invoice-monthly-workspace {
        --im-ink: #30272a;
        --im-muted: #7c6e71;
        --im-line: #eee1e2;
        --im-primary: #d71920;
        --im-deep: #a90f16;
        --im-soft: #fff3f3;
        --im-accent: #f09a9e;
        --im-ring: rgba(215, 25, 32, .14);
        color: var(--im-ink);
    }

    .invoice-monthly-workspace.invoice-monthly-clinique {
        --im-primary: #c01820;
        --im-deep: #871018;
        --im-soft: #fff1f1;
        --im-accent: #d71920;
        --im-ring: rgba(192, 24, 32, .14);
    }

    .invoice-monthly-banner {
        position: relative;
        overflow: hidden;
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
        padding: 1.25rem 1.4rem;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 18px;
        background: linear-gradient(118deg, #282326 0%, #43272c 58%, #8f151d 100%);
        color: #fff;
        box-shadow: 0 16px 34px rgba(90,18,24,.15);
    }

    .invoice-monthly-banner::after {
        position: absolute;
        top: -90px;
        right: 12%;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 50%;
        box-shadow: 0 0 0 24px rgba(255,255,255,.035), 0 0 0 50px rgba(255,255,255,.025);
        content: "";
        pointer-events: none;
    }

    .invoice-banner-icon,
    .invoice-banner-copy,
    .invoice-banner-step {
        position: relative;
        z-index: 1;
    }

    .invoice-banner-icon {
        display: grid;
        width: 46px;
        height: 46px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 15px;
        background: rgba(255, 255, 255, .1);
        color: #ffe0e1;
        font-size: 1.35rem;
    }

    .invoice-banner-copy small {
        display: block;
        margin-bottom: .15rem;
        color: #ffd5d7;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .invoice-banner-copy h2 {
        margin: 0;
        color: #fff;
        font-size: 1.12rem;
        font-weight: 780;
    }

    .invoice-banner-copy p {
        margin: .25rem 0 0;
        color: rgba(255, 255, 255, .76);
        font-size: .82rem;
    }

    .invoice-banner-step {
        padding: .45rem .7rem;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 999px;
        background: rgba(65,0,5,.16);
        color: #fff;
        font-size: .72rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .invoice-monthly-card {
        padding: 1.4rem;
        border: 1px solid var(--im-line);
        border-top: 4px solid var(--im-primary);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(62,25,29,.07);
    }

    .invoice-monthly-fields {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(200px, .85fr);
        align-items: end;
        gap: 1rem;
        margin: 0;
    }

    .invoice-monthly-fields > .invoice-form-field {
        width: auto;
        max-width: none;
        padding: 0;
    }

    .invoice-form-field > .col-md-12 {
        margin: 0 !important;
        padding: 0;
    }

    .invoice-monthly-workspace .invoice-form-label {
        display: block;
        margin-bottom: .5rem;
        color: var(--im-ink);
        font-size: .86rem;
        font-weight: 700;
    }

    .invoice-monthly-workspace .form-select,
    .invoice-monthly-workspace .select2-container--default .select2-selection--single {
        min-height: 48px;
        border: 1px solid var(--im-line) !important;
        border-radius: 10px;
        background: #fff !important;
        color: var(--im-ink);
        font-size: .94rem;
        box-shadow: 0 2px 6px rgba(62,25,29,.025);
    }

    .invoice-monthly-workspace .form-select:focus {
        border-color: var(--im-primary) !important;
        box-shadow: 0 0 0 3px var(--im-ring) !important;
    }

    .invoice-monthly-workspace .position-relative,
    .invoice-monthly-workspace .select2-container {
        width: 100% !important;
    }

    .invoice-monthly-workspace .select2-container--default .select2-selection--single {
        height: 48px;
    }

    .invoice-monthly-workspace .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: .85rem;
        color: var(--im-ink) !important;
        line-height: 46px;
    }

    .invoice-monthly-workspace .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 10px;
        right: 8px;
    }

    .invoice-monthly-workspace .select2-container--default.select2-container--focus .select2-selection--single,
    .invoice-monthly-workspace .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--im-primary) !important;
        box-shadow: 0 0 0 3px var(--im-ring) !important;
    }

    .invoice-monthly-workspace .select2-dropdown {
        overflow: hidden;
        border-color: var(--im-line) !important;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(62,25,29,.14);
    }

    .invoice-monthly-workspace .select2-results__options {
        max-height: 240px;
        overflow-y: auto;
        overscroll-behavior-y: contain;
    }

    .invoice-monthly-workspace .select2-results__option--highlighted[aria-selected] {
        background: var(--im-primary) !important;
        color: #fff !important;
    }

    .invoice-monthly-workspace .select2-results__option[aria-selected="true"] {
        background: var(--im-soft) !important;
        color: var(--im-deep) !important;
    }

    .invoice-monthly-workspace .select2-search__field:focus {
        border-color: var(--im-primary) !important;
        box-shadow: 0 0 0 3px var(--im-ring) !important;
        outline: 0;
    }

    .invoice-monthly-fields .btn_afficher {
        display: block;
        align-self: end;
    }

    .invoice-action-btn {
        display: inline-flex;
        width: 100%;
        min-height: 48px;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        padding: .7rem 1rem;
        border: 0;
        border-bottom: 3px solid #780c12;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--im-primary), var(--im-deep));
        color: #fff;
        font-size: .86rem;
        font-weight: 750;
        box-shadow: 0 8px 18px rgba(169,15,22,.18);
        transition: background .18s, transform .18s, box-shadow .18s;
    }

    .invoice-action-btn:hover {
        transform: translateY(-1px);
        background: linear-gradient(135deg, var(--im-deep), #7d0d13);
        color: #fff;
        box-shadow: 0 11px 22px rgba(169,15,22,.24);
    }

    .invoice-action-btn:focus-visible {
        outline: 3px solid var(--im-ring);
        outline-offset: 3px;
    }

    .invoice-print-actions,
    .invoice-validation-state {
        grid-column: 1 / -1;
        margin: 0;
        padding: 1rem 0 0;
        border-top: 1px solid var(--im-line);
    }

    .invoice-print-actions {
        color: var(--im-muted);
        font-size: .84rem;
    }

    .invoice-print-link {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        margin: .65rem .55rem 0 0;
        padding: .55rem .75rem;
        border: 1px solid var(--im-line);
        border-radius: 10px;
        background: var(--im-soft);
        color: var(--im-deep);
        font-size: .82rem;
        font-weight: 700;
        text-decoration: none;
        transition: background .18s, border-color .18s;
    }

    .invoice-print-link:hover {
        border-color: var(--im-primary);
        background: #fff;
        color: var(--im-primary);
    }

    .invoice-validation-state {
        display: flex;
        align-items: center;
        gap: .75rem;
        margin-top: 1rem;
        padding: 1rem;
        border: 1px solid var(--im-line);
        border-radius: 12px;
        background: linear-gradient(110deg, var(--im-soft), #fffafa);
        color: var(--im-deep);
        font-size: .88rem;
        line-height: 1.5;
    }

    .invoice-validation-state-icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 10px;
        background: #fff;
        color: var(--im-primary);
        font-size: 1.15rem;
    }

    .invoice-validation-state strong {
        display: block;
        margin-bottom: .15rem;
        color: var(--im-ink);
    }

    .invoice-validation-state .invoice-action-btn {
        width: auto;
        min-width: 190px;
        margin-left: auto;
    }

    @media (max-width: 767.98px) {
        .invoice-monthly-banner {
            grid-template-columns: auto minmax(0, 1fr);
            padding: 1rem;
        }

        .invoice-banner-step {
            grid-column: 2;
            justify-self: start;
        }

        .invoice-monthly-card {
            padding: 1rem;
        }

        .invoice-monthly-fields {
            grid-template-columns: minmax(0, 1fr);
        }

        .invoice-monthly-fields .btn_afficher {
            grid-column: 1;
        }

        .invoice-validation-state {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .invoice-validation-state .invoice-action-btn {
            width: 100%;
            margin-left: 0;
        }
    }

    .invoice-monthly-workspace {
        --im-primary: #b66a2c;
        --im-deep: #8d4b1b;
        --im-soft: #f7efe3;
        --im-line: #ddd4c6;
        --im-ink: #2d2923;
        --im-muted: #766d61;
        width: 100%;
        max-width: none;
        margin: 0 auto;
    }

    .invoice-monthly-workspace .invoice-monthly-banner {
        grid-template-columns: minmax(0, 1fr) auto;
        min-height: 0;
        margin-bottom: 18px;
        padding: 16px 20px;
        border: 0;
        border-left: 4px solid var(--im-primary);
        border-radius: 0;
        background: #f3eadc;
        color: var(--im-ink);
        box-shadow: none;
    }

    .invoice-monthly-workspace .invoice-monthly-banner::after,
    .invoice-monthly-workspace .invoice-banner-icon {
        display: none;
    }

    .invoice-monthly-workspace .invoice-banner-copy small {
        margin-bottom: 4px;
        color: var(--im-deep);
        font-size: .65rem;
    }

    .invoice-monthly-workspace .invoice-banner-copy h2 {
        color: var(--im-ink);
        font-size: 1.15rem;
        font-weight: 750;
    }

    .invoice-monthly-workspace .invoice-banner-copy p {
        margin-top: 4px;
        color: var(--im-muted);
        font-size: .82rem;
    }

    .invoice-monthly-workspace .invoice-banner-step {
        padding: .35rem .55rem;
        border: 1px solid #d5c3a9;
        border-radius: 2px;
        background: #fffaf1;
        color: var(--im-deep);
        font-size: .68rem;
        letter-spacing: .06em;
    }

    .invoice-monthly-workspace .invoice-monthly-card {
        padding: 0;
        border: 0;
        border-top: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    .invoice-monthly-workspace .invoice-monthly-fields {
        grid-template-columns: minmax(0, 1.05fr) minmax(0, .75fr) minmax(220px, .85fr);
        gap: 16px;
        padding: 20px;
        border: 1px solid var(--im-line);
        border-top: 3px solid var(--im-primary);
        background: #fff;
    }

    .invoice-monthly-workspace .invoice-form-label {
        margin-bottom: 7px;
        color: var(--im-muted);
        font-size: .74rem;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .invoice-monthly-workspace .form-select,
    .invoice-monthly-workspace .select2-container--default .select2-selection--single {
        min-height: 48px;
        border: 1px solid var(--im-line) !important;
        border-radius: 3px;
        background: #fff !important;
    }

    .invoice-monthly-workspace .select2-container--default .select2-selection--single {
        height: 48px;
    }

    .invoice-monthly-workspace .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 46px;
        color: var(--im-ink) !important;
    }

    .invoice-monthly-workspace .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 10px;
    }

    .invoice-monthly-workspace .invoice-action-btn {
        min-height: 48px;
        border: 0;
        border-radius: 3px;
        background: var(--im-primary);
        box-shadow: none;
    }

    .invoice-monthly-workspace .invoice-print-actions {
        display: flex;
        grid-column: 1 / -1;
        align-items: center;
        gap: 8px;
        margin-top: 4px;
        padding: 12px 14px;
        border: 0;
        border-left: 3px solid #c9a677;
        border-radius: 0;
        background: #f7f2e9;
        color: var(--im-muted);
        font-size: .82rem;
    }

    .invoice-monthly-workspace .invoice-print-actions > span {
        margin-right: auto;
        font-weight: 700;
        color: var(--im-ink);
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .invoice-monthly-workspace .invoice-print-link {
        min-height: 38px;
        margin: 0;
        padding: 8px 11px;
        border: 1px solid #d8cbb8;
        border-radius: 2px;
        background: #fff;
        color: var(--im-deep);
    }

    .invoice-monthly-workspace .invoice-validation-state {
        grid-column: 1 / -1;
        border: 1px solid #d9e3ce;
        border-radius: 0;
        background: #f2f6ec;
    }

    .invoice-period-picker {
        padding: 20px;
        border: 1px solid var(--im-line);
        border-top: 3px solid var(--im-primary);
        background: #fff;
    }

    .invoice-period-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 16px;
    }

    .invoice-period-heading small {
        display: block;
        margin-bottom: 4px;
        color: var(--im-muted);
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .invoice-period-heading h3 {
        margin: 0;
        color: var(--im-ink);
        font-size: 1.15rem;
        font-weight: 750;
    }

    .invoice-year-control {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 5px;
        border: 1px solid var(--im-line);
        background: #faf8f3;
    }

    .invoice-year-control strong {
        min-width: 52px;
        color: var(--im-ink);
        text-align: center;
    }

    .invoice-year-control button {
        display: grid;
        width: 34px;
        height: 34px;
        place-items: center;
        border: 1px solid var(--im-line);
        background: #fff;
        color: var(--im-deep);
    }

    .invoice-year-control button:hover:not(:disabled) {
        border-color: var(--im-primary);
        color: var(--im-primary);
    }

    .invoice-year-control button:disabled {
        cursor: not-allowed;
        opacity: .4;
    }

    .invoice-month-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
    }

    .invoice-month-choice {
        display: flex;
        min-height: 64px;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        gap: 4px;
        padding: 10px 12px;
        border: 1px solid var(--im-line);
        background: #fff;
        color: var(--im-ink);
        text-align: left;
        transition: border-color .15s, background .15s, color .15s;
    }

    .invoice-month-choice span {
        color: var(--im-muted);
        font-size: .67rem;
        font-weight: 750;
        letter-spacing: .06em;
    }

    .invoice-month-choice strong {
        font-size: .84rem;
        font-weight: 750;
    }

    .invoice-month-choice:hover {
        border-color: var(--im-primary);
        background: #fbf7f0;
    }

    .invoice-month-choice[aria-pressed="true"] {
        border-color: var(--im-primary);
        background: var(--im-primary);
        color: #fff;
    }

    .invoice-month-choice[aria-pressed="true"] span {
        color: rgba(255,255,255,.78);
    }

    .invoice-period-hint {
        margin: 12px 0 0;
        color: var(--im-muted);
        font-size: .78rem;
    }

    @media (max-width: 767.98px) {
        .invoice-monthly-workspace .invoice-monthly-banner {
            grid-template-columns: minmax(0, 1fr);
            min-height: 0;
            border-radius: 0;
        }

        .invoice-monthly-workspace .invoice-banner-step {
            grid-column: 1;
            justify-self: start;
        }

        .invoice-monthly-workspace .invoice-monthly-fields {
            grid-template-columns: 1fr;
            padding: 14px;
        }

        .invoice-period-picker {
            padding: 14px;
        }

        .invoice-month-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .invoice-month-choice {
            min-height: 58px;
            padding: 8px;
        }

        .invoice-monthly-workspace .invoice-print-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .invoice-monthly-workspace .invoice-print-actions > span {
            margin: 0 0 2px;
        }

        .invoice-monthly-workspace .invoice-print-link {
            justify-content: center;
        }
    }
</style>
@php
    $mois_actuel = date('m');
    $annee_actuel = date('Y');
    $mois_factures = [
        '01' => 'JANVIER',
        '02' => 'FEVRIER',
        '03' => 'MARS',
        '04' => 'AVRIL',
        '05' => 'MAI',
        '06' => 'JUIN',
        '07' => 'JUILLET',
        '08' => 'AOÛT',
        '09' => 'SEPTEMBRE',
        '10' => 'OCTOBRE',
        '11' => 'NOVEMBRE',
        '12' => 'DECEMBRE',
    ];
    $mois_precedent = $mois_actuel == '01'
        ? '12'
        : sprintf('%02d', (int) $mois_actuel - 1);
    $profil_facturation = (string) session()->get('userdata')['user_profil'];
    $theme_clinique = in_array($profil_facturation, ['13', '14'], true);
    $annees_facturation = $mois_actuel == '01'
        ? [(string) ($annee_actuel - 1)]
        : [(string) $annee_actuel];
    if ($profil_facturation === '16' && $mois_actuel != '01') {
        $annees_facturation[] = (string) ($annee_actuel - 1);
    }
@endphp

<section class="invoice-monthly-workspace{{ $theme_clinique ? ' invoice-monthly-clinique' : '' }}">
    <header class="invoice-monthly-banner">
        <div class="invoice-banner-icon" aria-hidden="true"><i class="ti ti-calendar-stats"></i></div>
        <div class="invoice-banner-copy">
            <small>Facturation mensuelle</small>
            <h2>Consulter une période</h2>
            <p>Ouvrez directement le mois à consulter. L’état s’affiche dès votre sélection.</p>
        </div>
        <span class="invoice-banner-step">01&nbsp; / &nbsp;PÉRIODE</span>
    </header>

    <section class="invoice-monthly-card">
    <div id="retour_form_facturation_mensuelle">
        <div class="invoice-period-picker" aria-label="Périodes de facturation">
            <div class="invoice-period-heading">
                <div>
                    <small>Période sélectionnée</small>
                    <h3 id="invoice-selected-period">{{ $mois_factures[$mois_precedent] }} {{ $annees_facturation[0] }}</h3>
                </div>
                <div class="invoice-year-control" aria-label="Choisir l’année">
                    @if(count($annees_facturation) > 1)
                        <button class="invoice-year-previous" type="button" aria-label="Année précédente" onclick="changer_annee_facturation_mensuelle(-1)">
                            <i class="ti ti-chevron-left" aria-hidden="true"></i>
                        </button>
                    @endif
                    <strong id="invoice-year-display">{{ $annees_facturation[0] }}</strong>
                    @if(count($annees_facturation) > 1)
                        <button class="invoice-year-next" type="button" aria-label="Année suivante" onclick="changer_annee_facturation_mensuelle(1)">
                            <i class="ti ti-chevron-right" aria-hidden="true"></i>
                        </button>
                    @endif
                </div>
            </div>
            <div class="invoice-month-grid" role="group" aria-label="Choisir un mois">
                @foreach($mois_factures as $numero_mois => $nom_mois)
                    <button
                        type="button"
                        class="invoice-month-choice"
                        data-month-label="{{ $nom_mois }}"
                        aria-pressed="{{ $numero_mois == $mois_precedent ? 'true' : 'false' }}"
                        onclick="selectionner_mois_facturation_mensuelle('{{ $numero_mois }}', this)">
                        <span>PÉRIODE {{ $numero_mois }}</span>
                        <strong>{{ $nom_mois }}</strong>
                    </button>
                @endforeach
            </div>
            <p class="invoice-period-hint">Sélectionnez un mois pour afficher immédiatement ses documents de facturation.</p>
        </div>
        <select id="mois" aria-hidden="true" tabindex="-1" style="display:none">
            @foreach($mois_factures as $numero_mois => $nom_mois)
                <option value="{{ $numero_mois }}" @if($numero_mois == $mois_precedent) selected @endif>{{ $nom_mois }}</option>
            @endforeach
        </select>
        <select id="annee" aria-hidden="true" tabindex="-1" style="display:none">
            @foreach($annees_facturation as $annee_facturation)
                <option value="{{ $annee_facturation }}">{{ $annee_facturation }}</option>
            @endforeach
        </select>
        @if(isset($facture_validee) && $facture_validee == true)
            <div class="invoice-validation-state" role="status">
                <span class="invoice-validation-state-icon" aria-hidden="true">
                    <i class="ti ti-circle-check"></i>
                </span>
                <div>
                    <strong>Bordereau déjà validé</strong>
                    <span>Vous pouvez le réimprimer si nécessaire.</span>
                </div>
                <button onclick="reimprimer_bordereau_facture('{{ $id_facture ?? '' }}');" type="button" class="invoice-action-btn">
                    <i class="ti ti-printer" aria-hidden="true"></i>
                    Réimprimer le bordereau
                </button>
            </div>
        @endif
        <div id="div_lien_imprime" class="invoice-print-actions">
            <span>Documents de facturation</span>
            <a id="lien_imprime" target="_blank" href="{{URL('imprimer_bordereau')}}" class="invoice-print-link">
                <i class="tf-icons ti ti-printer" aria-hidden="true"></i>
                Bordereau
            </a>
            <a id="lien_imprime_details" target="_blank" href="{{URL('imprimer_details_bordereau')}}" class="invoice-print-link">
                <i class="tf-icons ti ti-list" aria-hidden="true"></i>
                Détails du bordereau
            </a>
        </div>
    </div>
    </section>
</section>
<script>
    $("#div_lien_imprime").hide();

    function selectionner_mois_facturation_mensuelle(mois, bouton) {
        $('#mois').val(mois);
        $('.invoice-month-choice').attr('aria-pressed', 'false');
        $(bouton).attr('aria-pressed', 'true');
        $('#invoice-selected-period').text($(bouton).data('month-label') + ' ' + $('#annee').val());
        recherche_affiche_donnees_facturation_mensuelle();
    }

    function changer_annee_facturation_mensuelle(direction) {
        var $annee = $('#annee');
        var indexSuivant = $annee.prop('selectedIndex') - direction;

        if (indexSuivant < 0 || indexSuivant >= $annee.find('option').length) {
            return;
        }

        $annee.prop('selectedIndex', indexSuivant);
        var annee = $annee.val();
        $('#invoice-year-display').text(annee);
        var moisSelectionne = $('.invoice-month-choice[aria-pressed="true"]');
        $('#invoice-selected-period').text(moisSelectionne.data('month-label') + ' ' + annee);
        $('.invoice-year-previous').prop('disabled', $annee.prop('selectedIndex') === $annee.find('option').length - 1);
        $('.invoice-year-next').prop('disabled', $annee.prop('selectedIndex') === 0);
        recherche_affiche_donnees_facturation_mensuelle();
    }

    $(function() {
        $('.invoice-year-previous').prop('disabled', $('#annee').prop('selectedIndex') === $('#annee option').length - 1);
        $('.invoice-year-next').prop('disabled', $('#annee').prop('selectedIndex') === 0);
    });

    // Fonction pour réimprimer le bordereau validé
    function reimprimer_bordereau_facture(id_facture) {
        if(!id_facture) {
            alert('Identifiant de facture manquant.');
            return;
        }
        // Ouvre le PDF du bordereau dans un nouvel onglet (adaptez l'URL selon votre route Laravel)
        var url = '/sogemadsante/facturation/bordereau/pdf/' + encodeURIComponent(id_facture);
        window.open(url, '_blank');
    }
</script>
