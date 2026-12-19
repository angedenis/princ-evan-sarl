@php
    $dashboardProfile = (string) (session()->get('userdata')['user_profil'] ?? '');
    $dashboardProviderProfiles = ['12', '13', '14', '16', '17'];
    $dashboardIsProvider = in_array($dashboardProfile, $dashboardProviderProfiles, true);
    $dashboardRequests = $dashboardRequests ?? [];
    $dashboardPendingCount = (int) data_get($dashboardRequests, 'pending.count', 0);
    $dashboardApprovedCount = (int) data_get($dashboardRequests, 'approved.count', 0);
    $dashboardRejectedCount = (int) data_get($dashboardRequests, 'rejected.count', 0);
    $dashboardPendingRequests = collect(data_get($dashboardRequests, 'pending.requests', []));
    $dashboardShortcuts = [];

    if (in_array($dashboardProfile, ['13', '14'], true)) {
        $dashboardShortcuts = [
            ['type' => 'consultations_clinique', 'title' => 'Consultations', 'description' => 'Consulter les bons de consultation.', 'icon' => 'ti-user'],
            ['type' => 'analyse_radio', 'title' => 'Analyses et radios', 'description' => 'Retrouver les examens et imageries.', 'icon' => 'ti-flask'],
            ['type' => 'hospit_maternite', 'title' => 'Hospitalisations', 'description' => 'Suivre les séjours et maternités.', 'icon' => 'ti-stethoscope'],
        ];
    } elseif ($dashboardProfile === '12') {
        $dashboardShortcuts = [
            ['type' => 'bon_non_complementaires', 'title' => 'Journal pharmacie', 'description' => 'Rechercher les bons servis.', 'icon' => 'ti-shopping-cart'],
        ];
    } elseif ($dashboardProfile === '17') {
        $dashboardShortcuts = [
            ['type' => 'consultation_dentaires', 'title' => 'Consultations dentaires', 'description' => 'Consulter les consultations du centre.', 'icon' => 'ti-user'],
            ['type' => 'soins_dentaires', 'title' => 'Soins dentaires', 'description' => 'Retrouver les soins réalisés.', 'icon' => 'ti-plus'],
        ];
    } elseif ($dashboardProfile === '16') {
        $dashboardShortcuts = [
            ['type' => 'optique', 'title' => 'Prises en charge optique', 'description' => 'Consulter les prestations optiques.', 'icon' => 'ti-eye'],
        ];
    }

    $dashboardReportTargets = collect($dashboardShortcuts)->pluck('type');
@endphp

<style>
    .dashboard-pilotage {
        --pilotage-ink: #193247;
        --pilotage-muted: #667b88;
        --pilotage-line: #dce8ed;
        --pilotage-surface: #fff;
        --pilotage-teal: #087f82;
        --pilotage-teal-soft: #e5f5f3;
        max-width: 1540px;
        padding: 26px clamp(14px, 2.4vw, 36px) 48px !important;
        color: var(--pilotage-ink);
    }

    .pilotage-hero {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 22px;
        padding: clamp(24px, 4vw, 42px);
        overflow: hidden;
        border-radius: 22px;
        background:
            radial-gradient(circle at 88% 18%, rgba(128, 226, 214, .18), transparent 28%),
            linear-gradient(115deg, #173b56 0%, #12616c 100%);
        color: #fff;
    }

    .pilotage-hero__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        color: #b7e7e2;
        font-size: .73rem;
        font-weight: 800;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .pilotage-hero h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.7rem, 3vw, 2.5rem);
        font-weight: 750;
        letter-spacing: -.035em;
    }

    .pilotage-hero p {
        max-width: 620px;
        margin: 10px 0 0;
        color: #d4e8ec;
        font-size: .96rem;
    }

    .pilotage-date {
        display: grid;
        flex: 0 0 auto;
        gap: 6px;
        min-width: 150px;
        padding: 14px 17px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 14px;
        background: rgba(255,255,255,.09);
        text-align: right;
    }

    .pilotage-date span {
        color: #b7e7e2;
        font-size: .72rem;
        font-weight: 750;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .pilotage-date strong {
        color: #fff;
        font-size: 1.05rem;
    }

    .pilotage-metrics {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .pilotage-metric {
        display: flex;
        align-items: center;
        gap: 16px;
        min-height: 112px;
        padding: 19px 21px;
        border: 1px solid var(--pilotage-line);
        border-radius: 16px;
        background: var(--pilotage-surface);
        box-shadow: 0 7px 22px rgba(24, 58, 76, .045);
    }

    .pilotage-metric__icon {
        display: grid;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        place-items: center;
        border-radius: 15px;
        background: var(--pilotage-teal-soft);
        color: var(--pilotage-teal);
        font-size: 1.35rem;
    }

    .pilotage-metric--approved .pilotage-metric__icon {
        background: #e9f5eb;
        color: #26834a;
    }

    .pilotage-metric--rejected .pilotage-metric__icon {
        background: #fff0e8;
        color: #bd6338;
    }

    .pilotage-metric__label {
        display: block;
        color: var(--pilotage-muted);
        font-size: .81rem;
        font-weight: 700;
    }

    .pilotage-metric__value {
        display: block;
        margin-top: 2px;
        color: var(--pilotage-ink);
        font-size: 1.7rem;
        font-weight: 800;
        line-height: 1.1;
    }

    .pilotage-metric__note {
        display: block;
        margin-top: 4px;
        color: #82939c;
        font-size: .72rem;
    }

    .pilotage-content-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(300px, .85fr);
        align-items: start;
        gap: 18px;
    }

    .pilotage-panel {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--pilotage-line);
        border-radius: 18px;
        background: var(--pilotage-surface);
        box-shadow: 0 8px 26px rgba(24, 58, 76, .05);
    }

    .pilotage-panel__header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 21px 22px 16px;
    }

    .pilotage-panel__header h2 {
        margin: 0;
        color: var(--pilotage-ink);
        font-size: 1.08rem;
        font-weight: 760;
    }

    .pilotage-panel__header p {
        margin: 5px 0 0;
        color: var(--pilotage-muted);
        font-size: .8rem;
    }

    .pilotage-period {
        flex: 0 0 auto;
        padding: 6px 9px;
        border-radius: 999px;
        background: #f0f5f7;
        color: #607783;
        font-size: .68rem;
        font-weight: 750;
    }

    .pilotage-request-list {
        border-top: 1px solid #edf2f4;
    }

    .pilotage-request {
        display: grid;
        grid-template-columns: minmax(100px, .7fr) minmax(120px, 1fr) minmax(105px, .75fr) auto;
        align-items: center;
        gap: 12px;
        padding: 15px 22px;
        border-bottom: 1px solid #edf2f4;
    }

    .pilotage-request:last-child {
        border-bottom: 0;
    }

    .pilotage-request__reference {
        overflow: hidden;
        color: var(--pilotage-ink);
        font-size: .83rem;
        font-weight: 750;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .pilotage-request__nature,
    .pilotage-request__date {
        color: var(--pilotage-muted);
        font-size: .77rem;
    }

    .pilotage-status {
        justify-self: end;
        padding: 5px 9px;
        border-radius: 999px;
        background: #fff5df;
        color: #93640d;
        font-size: .68rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .pilotage-empty {
        display: grid;
        min-height: 190px;
        justify-items: center;
        align-content: center;
        gap: 8px;
        padding: 24px;
        color: var(--pilotage-muted);
        text-align: center;
    }

    .pilotage-empty i {
        color: var(--pilotage-teal);
        font-size: 1.7rem;
    }

    .pilotage-empty strong {
        color: var(--pilotage-ink);
        font-size: .88rem;
    }

    .pilotage-empty span {
        max-width: 330px;
        font-size: .77rem;
    }

    .pilotage-shortcuts {
        display: grid;
        gap: 10px;
        padding: 0 14px 16px;
    }

    .pilotage-shortcut {
        display: grid;
        grid-template-columns: 42px minmax(0, 1fr) 24px;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 13px 12px;
        border: 1px solid #e4edf0;
        border-radius: 13px;
        background: #fff;
        color: inherit;
        cursor: pointer;
        text-align: left;
        transition: border-color .16s ease, background .16s ease, transform .16s ease;
    }

    .pilotage-shortcut:hover,
    .pilotage-shortcut:focus-visible {
        transform: translateY(-1px);
        border-color: #9bd5d0;
        background: #f6fbfa;
        outline: none;
    }

    .pilotage-shortcut__icon {
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        border-radius: 12px;
        background: var(--pilotage-teal-soft);
        color: var(--pilotage-teal);
        font-size: 1.2rem;
    }

    .pilotage-shortcut__title {
        display: block;
        color: var(--pilotage-ink);
        font-size: .83rem;
        font-weight: 760;
    }

    .pilotage-shortcut__description {
        display: block;
        margin-top: 3px;
        color: var(--pilotage-muted);
        font-size: .72rem;
    }

    .pilotage-shortcut__arrow {
        color: #7d969f;
        font-size: 1rem;
    }

    .pilotage-restricted {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 22px;
        border: 1px solid #f0d7b6;
        border-radius: 16px;
        background: #fffaf3;
        color: #78552c;
    }

    .pilotage-restricted i {
        padding-top: 2px;
        font-size: 1.3rem;
    }

    .pilotage-workspace {
        margin-top: 20px;
        scroll-margin-top: 24px;
    }

    .pilotage-workspace__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--pilotage-line);
    }

    .pilotage-workspace__header h2 {
        margin: 0;
        color: var(--pilotage-ink);
        font-size: 1rem;
        font-weight: 760;
    }

    .pilotage-workspace__close {
        display: grid;
        width: 34px;
        height: 34px;
        place-items: center;
        border: 1px solid var(--pilotage-line);
        border-radius: 10px;
        background: #fff;
        color: var(--pilotage-muted);
        cursor: pointer;
    }

    .pilotage-workspace__body {
        padding: 18px;
    }

    .dashboard-pilotage .period-search-card {
        display: grid;
        grid-template-columns: minmax(210px, 250px) minmax(0, 1fr);
        overflow: hidden;
        border: 1px solid var(--pilotage-line);
        border-top: 4px solid var(--pilotage-teal);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 7px 22px rgba(24, 58, 76, .05);
    }

    .dashboard-pilotage .period-search-card__header {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 108px;
        padding: 18px;
        border-right: 1px solid #e5edef;
        background: #f5faf9;
    }

    .dashboard-pilotage .period-search-card__icon {
        display: grid;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        place-items: center;
        border-radius: 13px;
        background: var(--pilotage-teal-soft);
        color: var(--pilotage-teal);
        font-size: 1.25rem;
    }

    .dashboard-pilotage .period-search-card__copy {
        display: grid;
        gap: 4px;
    }

    .dashboard-pilotage .period-search-card__copy span {
        color: var(--pilotage-teal);
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .09em;
        text-transform: uppercase;
    }

    .dashboard-pilotage .period-search-card__copy strong {
        color: var(--pilotage-ink);
        font-size: .98rem;
        line-height: 1.35;
    }

    .dashboard-pilotage .period-search-card__form {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 20px;
        background: #fff;
    }

    .dashboard-pilotage .dashboard-date-fields {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(150px, 1fr)) minmax(170px, 200px);
        align-items: end;
        gap: 14px;
    }

    .dashboard-pilotage .dashboard-date-field,
    .dashboard-pilotage .dashboard-date-action {
        min-width: 0;
        width: auto;
    }

    .dashboard-pilotage .modern-label {
        display: block;
        margin-bottom: 7px;
        color: #526977;
        font-size: .82rem;
        font-weight: 700;
        line-height: 1.4;
    }

    .dashboard-pilotage .modern-date-input {
        width: 100%;
        min-height: 44px;
        padding: 9px 12px;
        border: 1px solid #cad9df !important;
        border-radius: 9px !important;
        background: #fff !important;
        color: var(--pilotage-ink);
        font-family: inherit;
        font-size: .88rem;
        font-weight: 550;
    }

    .dashboard-pilotage .modern-date-input:focus {
        border-color: #69bdb5 !important;
        box-shadow: 0 0 0 3px rgba(8, 127, 130, .13) !important;
        outline: none;
    }

    .dashboard-pilotage .modern-btn-search {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        border: 0;
        border-radius: 9px;
        background: var(--pilotage-teal);
        color: #fff;
        font-family: inherit;
        font-size: .84rem;
        font-weight: 750;
        line-height: 1.35;
        box-shadow: 0 5px 12px rgba(8, 127, 130, .17);
        transition: background .16s ease, transform .16s ease;
    }

    .dashboard-pilotage .modern-btn-search:hover,
    .dashboard-pilotage .modern-btn-search:focus-visible {
        transform: translateY(-1px);
        background: #06676a;
        color: #fff;
    }

    .pilotage-report-slot[hidden],
    .pilotage-workspace[hidden] {
        display: none !important;
    }

    .dashboard-report-modal {
        --pilotage-ink: #193247;
        --pilotage-line: #dce8ed;
        --pilotage-muted: #667b88;
    }

    .dashboard-report-modal .modal-header {
        border-bottom: 1px solid var(--pilotage-line);
    }

    .dashboard-report-modal .modal-title {
        color: var(--pilotage-ink);
        font-size: 1.1rem;
        font-weight: 750;
    }

    .dashboard-report-period {
        color: var(--pilotage-muted);
        font-size: .8rem;
    }

    .dashboard-report-content {
        min-height: 100%;
    }

    @media (max-width: 900px) {
        .pilotage-content-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 650px) {
        .pilotage-hero {
            align-items: flex-start;
            flex-direction: column;
        }

        .pilotage-date {
            min-width: 0;
            text-align: left;
        }

        .pilotage-metrics {
            grid-template-columns: minmax(0, 1fr);
        }

        .dashboard-pilotage .period-search-card {
            grid-template-columns: minmax(0, 1fr);
        }

        .dashboard-pilotage .period-search-card__header {
            min-height: auto;
            border-right: 0;
            border-bottom: 1px solid #e5edef;
        }

        .dashboard-pilotage .dashboard-date-fields {
            grid-template-columns: minmax(0, 1fr);
        }

        .dashboard-pilotage .dashboard-date-action {
            width: 100%;
        }

        .pilotage-metric {
            min-height: 92px;
        }

        .pilotage-request {
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 7px 10px;
            padding: 14px 16px;
        }

        .pilotage-request__nature {
            grid-column: 1;
        }

        .pilotage-request__date {
            grid-column: 1;
        }

        .pilotage-status {
            grid-column: 2;
            grid-row: 1 / span 3;
        }

        .pilotage-panel__header {
            padding: 18px 16px 14px;
        }

        .pilotage-period {
            font-size: .62rem;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y dashboard-page dashboard-pilotage">
    <header class="pilotage-hero">
        <div>
            <span class="pilotage-hero__eyebrow"><i class="ti ti-activity" aria-hidden="true"></i> Espace prestataire</span>
            <h1>Pilotage quotidien</h1>
            <p>Les demandes à suivre et vos rapports utiles, réunis dans un même espace.</p>
        </div>
        <div class="pilotage-date" aria-label="Date du jour">
            <span>Aujourd’hui</span>
            <strong>{{ now()->format('d/m/Y') }}</strong>
        </div>
    </header>

    @if($dashboardIsProvider)
        <section class="pilotage-metrics" aria-label="État des demandes sur les 30 derniers jours">
            <article class="pilotage-metric">
                <span class="pilotage-metric__icon" aria-hidden="true"><i class="ti ti-clock"></i></span>
                <div>
                    <span class="pilotage-metric__label">En attente</span>
                    <strong class="pilotage-metric__value">{{ number_format($dashboardPendingCount, 0, ',', ' ') }}</strong>
                    <span class="pilotage-metric__note">Demandes à suivre</span>
                </div>
            </article>
            <article class="pilotage-metric pilotage-metric--approved">
                <span class="pilotage-metric__icon" aria-hidden="true"><i class="ti ti-check"></i></span>
                <div>
                    <span class="pilotage-metric__label">Accordées</span>
                    <strong class="pilotage-metric__value">{{ number_format($dashboardApprovedCount, 0, ',', ' ') }}</strong>
                    <span class="pilotage-metric__note">Prises en charge validées</span>
                </div>
            </article>
            <article class="pilotage-metric pilotage-metric--rejected">
                <span class="pilotage-metric__icon" aria-hidden="true"><i class="ti ti-x"></i></span>
                <div>
                    <span class="pilotage-metric__label">Refusées</span>
                    <strong class="pilotage-metric__value">{{ number_format($dashboardRejectedCount, 0, ',', ' ') }}</strong>
                    <span class="pilotage-metric__note">Demandes non accordées</span>
                </div>
            </article>
        </section>

        <div class="pilotage-content-grid">
            <section class="pilotage-panel" aria-labelledby="pilotage-shortcuts-title">
                <div class="pilotage-panel__header">
                    <div>
                        <h2 id="pilotage-shortcuts-title">Rapports et outils</h2>
                        <p>Ouvrez directement l’activité de votre centre.</p>
                    </div>
                </div>
                <div class="pilotage-shortcuts">
                    @foreach($dashboardShortcuts as $shortcut)
                        <button
                            type="button"
                            class="pilotage-shortcut"
                            data-report-type="{{ $shortcut['type'] }}"
                            data-report-label="{{ $shortcut['title'] }}"
                            aria-controls="dashboard_report_workspace"
                        >
                            <span class="pilotage-shortcut__icon" aria-hidden="true"><i class="ti {{ $shortcut['icon'] }}"></i></span>
                            <span>
                                <span class="pilotage-shortcut__title">{{ $shortcut['title'] }}</span>
                                <span class="pilotage-shortcut__description">{{ $shortcut['description'] }}</span>
                            </span>
                            <i class="ti ti-arrow-up-right pilotage-shortcut__arrow" aria-hidden="true"></i>
                        </button>
                    @endforeach
                </div>
            </section>

            <section class="pilotage-panel" aria-labelledby="pilotage-priorities-title">
                <div class="pilotage-panel__header">
                    <div>
                        <h2 id="pilotage-priorities-title">Demandes prioritaires</h2>
                        <p>Les demandes en attente les plus récentes.</p>
                    </div>
                    <span class="pilotage-period">30 derniers jours</span>
                </div>
                @if($dashboardPendingRequests->isEmpty())
                    <div class="pilotage-empty" role="status">
                        <i class="ti ti-check" aria-hidden="true"></i>
                        <strong>Aucune demande en attente</strong>
                        <span>Les nouvelles demandes à suivre apparaîtront ici.</span>
                    </div>
                @else
                    <div class="pilotage-request-list">
                        @foreach($dashboardPendingRequests as $request)
                            <article class="pilotage-request">
                                <span class="pilotage-request__reference">{{ $request->reference ?? '—' }}</span>
                                <span class="pilotage-request__nature">{{ $request->nature ?: 'Demande de prise en charge' }}</span>
                                <time class="pilotage-request__date" datetime="{{ $request->date_demande ?? '' }}">
                                    {{ $request->date_demande ? \Carbon\Carbon::parse($request->date_demande)->format('d/m/Y') : 'Date non précisée' }}
                                    @if(!empty($request->heure_demande))
                                        · {{ $request->heure_demande }}
                                    @endif
                                </time>
                                <span class="pilotage-status">En attente</span>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <section class="pilotage-panel pilotage-workspace" id="dashboard_report_workspace" aria-labelledby="dashboard_report_workspace_title" hidden>
            <div class="pilotage-workspace__header">
                <h2 id="dashboard_report_workspace_title">Rapport d’activité</h2>
                <button class="pilotage-workspace__close" type="button" aria-label="Fermer le rapport" onclick="fermerEspaceRapportDashboard()">
                    <i class="ti ti-x" aria-hidden="true"></i>
                </button>
            </div>
            <div class="pilotage-workspace__body">
                @foreach($dashboardReportTargets as $reportTarget)
                    <div class="pilotage-report-slot" id="{{ $reportTarget }}" hidden></div>
                @endforeach
            </div>
        </section>
    @elseif((int) $dashboardProfile <= 10)
        <div class="pilotage-restricted" role="status">
            <i class="ti ti-lock" aria-hidden="true"></i>
            <span>Ce tableau de bord est réservé aux prestataires. Utilisez la rubrique <strong>Visualisation</strong> pour consulter les données.</span>
        </div>
    @else
        <div class="pilotage-restricted" role="status">
            <i class="ti ti-info-circle" aria-hidden="true"></i>
            <span>Aucun rapport n’est configuré pour ce profil.</span>
        </div>
    @endif
</div>

<div class="modal fade dashboard-report-modal" id="dashboard_results_modal" tabindex="-1" aria-labelledby="dashboard_results_title" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title" id="dashboard_results_title">Rapport d’activité</h2>
                    <span class="dashboard-report-period" id="dashboard_report_period"></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer le rapport"></button>
            </div>
            <div class="modal-body">
                <div class="dashboard-report-content" id="dashboard_report_content"></div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12 d-none"></div>

<script>
    $("#div_lien_imprime").hide();

    function fermerEspaceRapportDashboard() {
        var workspace = document.getElementById("dashboard_report_workspace");
        if (workspace) {
            workspace.hidden = true;
        }
    }

    function ouvrirEspaceRapportDashboard(type, label) {
        var workspace = document.getElementById("dashboard_report_workspace");
        var target = document.getElementById(type);
        if (!workspace || !target || typeof window.appelle_formulaire_tableau_de_bord !== "function") {
            console.error("Impossible d’ouvrir le rapport demandé.", { type: type });
            return;
        }

        document.querySelectorAll(".pilotage-report-slot").forEach(function (slot) {
            slot.hidden = slot !== target;
        });
        document.getElementById("dashboard_report_workspace_title").textContent = label;
        workspace.hidden = false;
        window.appelle_formulaire_tableau_de_bord(type);
        workspace.scrollIntoView({ behavior: "smooth", block: "start" });
    }

    document.querySelectorAll(".pilotage-shortcut").forEach(function (button) {
        button.addEventListener("click", function () {
            ouvrirEspaceRapportDashboard(button.dataset.reportType, button.dataset.reportLabel);
        });
    });
</script>
