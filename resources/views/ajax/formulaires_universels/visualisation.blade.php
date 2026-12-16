@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
    .visualisation-page {
        --visu-ink: #14213d;
        --visu-muted: #65748b;
        --visu-line: #dfe7f3;
        --visu-paper: #fff;
        --visu-ground: #f5f8ff;
        --visu-red: #1264e9;
        --visu-red-dark: #0b2454;
        --visu-red-deep: #081b42;
        color: var(--visu-ink);
        padding: 12px 0 30px;
        border-radius: 22px;
        background: linear-gradient(180deg,#f3f6fc 0%,#fff 46%);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    }

    .visu-topline {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 18px;
        color: var(--visu-muted);
        font-size: 0.82rem;
    }

    .visu-topline a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--visu-red-dark);
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .visu-topline__current {
        overflow: hidden;
        max-width: 60%;
        color: var(--visu-ink);
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .visu-workspace {
        display: grid;
        grid-template-columns: minmax(230px, 260px) minmax(0, 1fr);
        gap: 20px;
        margin-top: 0;
        align-items: stretch;
    }

    .visu-nav-panel {
        padding: 17px 12px;
        border: 1px solid var(--visu-line);
        border-radius: 18px;
        background: var(--visu-paper);
        box-shadow: 0 8px 24px rgba(19,43,82,.06);
    }

    .visu-nav-panel__title {
        margin: 2px 10px 12px;
        color: #71809a;
        font-size: 0.67rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .visu-nav {
        display: flex;
        flex-direction: column;
        gap: 5px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .visu-nav .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 12px 11px;
        border: 1px solid transparent;
        border-radius: 12px;
        background: #fff;
        color: #273853;
        text-align: left;
        box-shadow: 0 4px 11px rgba(17,42,82,.06);
        transition: background .18s ease, color .18s ease, border-color .18s ease, box-shadow .18s ease, transform .18s ease;
    }

    .visu-nav .nav-link:hover {
        border-color: #c9d9f4;
        background: #f7faff;
        color: #0b2454;
        transform: translateY(-1px);
    }

    .visu-nav .nav-link.active {
        border-color: #c9d9f4;
        background: #f2f6ff;
        color: #0b2454;
        box-shadow: 0 5px 14px rgba(18,65,139,.11);
    }

    .visu-nav .nav-link:focus-visible,
    .visu-submit:focus-visible,
    .visu-print-link .btn:focus-visible {
        outline: 3px solid rgba(18,100,233,.22);
        outline-offset: 2px;
    }

    .visu-nav__icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 50%;
        background: #eaf1ff;
        color: #1264e9;
        font-size: 1.15rem;
    }

    .visu-nav li:nth-child(1) .visu-nav__icon {
        background: #aee7cf;
        color: #17a66a;
    }

    .visu-nav li:nth-child(2) .visu-nav__icon {
        background: #d9a1a9;
        color: #e5485d;
    }

    .visu-nav li:nth-child(3) .visu-nav__icon {
        background: #cfbeec;
        color: #8146e8;
    }

    .visu-nav li:nth-child(4) .visu-nav__icon {
        background: #f0e9ff;
        color: #8146e8;
    }

    .visu-nav__text {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 3px;
    }

    .visu-nav__label {
        color: inherit;
        font-size: 0.82rem;
        font-weight: 750;
        line-height: 1.2;
    }

    .visu-nav__hint {
        color: #71809a;
        font-size: 0.7rem;
        line-height: 1.2;
    }

    .visu-nav__arrow {
        flex: 0 0 auto;
        margin-left: auto;
        color: #0b2454;
        font-size: 1rem;
    }

    .visu-content-panel {
        min-height: 0;
        overflow: hidden;
        border: 1px solid var(--visu-line);
        border-radius: 18px;
        background: var(--visu-paper);
        box-shadow: 0 8px 24px rgba(19,43,82,.06);
    }

    .visu-content-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 11px 16px;
        border-bottom: 0;
        background: linear-gradient(110deg,#0b2454,#1264e9);
        color: #fff;
    }

    .visu-content-heading__eyebrow {
        display: grid;
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        place-items: center;
        margin: 0;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 8px;
        background: rgba(255,255,255,.1);
        color: #e1ebff;
        font-size: 1rem;
    }

    .visu-content-heading h2 {
        margin: 0;
        color: #fff;
        font-size: 0.92rem;
        font-weight: 750;
    }

    .visu-pane-body {
        padding: 16px;
    }

    .visu-instructions {
        display: flex;
        gap: 12px;
        padding: 10px 12px;
        border: 1px solid #c9d9f4;
        border-radius: 12px;
        background: #edf4ff;
        color: #273d64;
        font-size: 0.76rem;
        line-height: 1.55;
    }

    .visu-instructions i {
        margin-top: 1px;
        color: #1264e9;
        font-size: 1.1rem;
    }

    .visu-form {
        margin-top: 14px;
    }

    .visu-form__title {
        margin-bottom: 11px;
        color: var(--visu-ink);
        font-size: 0.9rem;
        font-weight: 750;
    }

    .visu-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        align-items: end;
        padding: 0;
    }

    .visu-form-grid > #div_boutons {
        grid-column: 1 / -1;
        display: flex;
        justify-content: flex-end;
    }

    .visu-field label {
        display: block;
        margin-bottom: 7px;
        color: #20365e;
        font-size: 0.76rem;
        font-weight: 750;
    }

    .visu-required {
        color: var(--visu-red-dark);
    }

    .visu-field .input-group-text {
        border-color: #d5def0;
        border-radius: 9px 0 0 9px;
        background: #fff;
        color: #48628d;
    }

    .visu-field .form-control {
        min-height: 44px;
        border-color: #d5def0;
        border-radius: 0 9px 9px 0;
        background: #fff;
        color: var(--visu-ink);
        font-size: 0.86rem;
        box-shadow: none;
    }

    .visu-field .form-control:focus {
        border-color: #5284d4;
        box-shadow: 0 0 0 3px rgba(18,100,233,.12);
    }

    .visu-submit {
        min-height: 44px;
        padding: 0 18px;
        border: 0;
        border-radius: 9px;
        background: linear-gradient(135deg,#1264e9,#0845b8);
        color: #fff;
        font-size: 0.83rem;
        font-weight: 750;
        white-space: nowrap;
        transition: background .18s ease, transform .18s ease;
    }

    .visu-submit:hover {
        background: linear-gradient(135deg,#0c53c7,#073992);
        color: #fff;
        transform: translateY(-1px);
    }

    .visu-submit:disabled {
        cursor: not-allowed;
        opacity: .7;
        transform: none;
    }

    .visu-print-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 16px;
        padding: 13px 15px;
        border: 1px dashed #bfd0ec;
        border-radius: 12px;
        background: #f3f7ff;
        color: #435673;
        font-size: 0.79rem;
    }

    .visu-print-link__copy {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .visu-print-link__copy i {
        color: #1264e9;
        font-size: 1.15rem;
    }

    .visu-print-link .btn {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-color: #c4d4ef;
        border-radius: 10px;
        color: #0b2454;
    }

    #div_retour:empty {
        display: none;
    }

    @media (max-width: 900px) {
        .visu-workspace {
            grid-template-columns: 1fr;
        }

        .visu-nav {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(195px, 1fr));
        }

        .visu-nav-panel {
            padding: 17px 18px 12px;
        }

    }

    @media (max-width: 600px) {
        .visu-form-grid {
            grid-template-columns: 1fr;
            padding: 14px;
        }

        .visu-form-grid > #div_boutons {
            grid-column: auto;
        }

        .visu-submit {
            width: 100%;
        }

        .visu-content-heading,
        .visu-pane-body {
            padding-right: 17px;
            padding-left: 17px;
        }

        .visu-print-link {
            align-items: flex-start;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <main class="visualisation-page">
        {{-- <div class="visu-topline">
            <a onclick="appelle_page('accueil')" title="Retourner à l'accueil">
                <i class="ti ti-home"></i> Accueil
            </a>
            <i class="ti ti-chevron-right"></i>
            <span class="visu-topline__current">{{$bandeau}}</span>
        </div> --}}

        <div class="visu-workspace">
            <aside class="visu-nav-panel" aria-label="Rubriques de visualisation">
                <div class="visu-nav-panel__title">Choisir une rubrique</div>
                <ul class="nav visu-nav" role="tablist">
                    {{-- <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#imprimer_prise_en_charge" aria-controls="imprimer_prise_en_charge" aria-selected="false" tabindex="-1">
                            <span class="visu-nav__icon"><i class="ti ti-printer"></i></span>
                            <span class="visu-nav__text">
                                <span class="visu-nav__label">Imprimer un document</span>
                                <span class="visu-nav__hint">Numéro et code requis</span>
                            </span>
                            <span class="visu-nav__arrow"><i class="ti ti-chevron-right" aria-hidden="true"></i></span>
                        </button>
                    </li> --}}
                    <li class="nav-item" role="presentation">
                        <button onclick="visualisation('accordees');" type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#accordees" aria-controls="accordees" aria-selected="true" tabindex="0">
                            <span class="visu-nav__icon"><i class="ti ti-circle-check"></i></span>
                            <span class="visu-nav__text">
                                <span class="visu-nav__label">Demandes accordées</span>
                                <span class="visu-nav__hint">Prises en charge validées</span>
                            </span>
                            <span class="visu-nav__arrow"><i class="ti ti-chevron-right" aria-hidden="true"></i></span>
                        </button>
                    </li>
                    {{-- <li class="nav-item" role="presentation">
                        <button onclick="visualisation('en_attente');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#en_attente" aria-controls="en_attente" aria-selected="false" tabindex="-1">
                            <span class="visu-nav__icon"><i class="ti ti-clock-hour-4"></i></span>
                            <span class="visu-nav__text">
                                <span class="visu-nav__label">Demandes en attente</span>
                                <span class="visu-nav__hint">À traiter ou compléter</span>
                            </span>
                            <span class="visu-nav__arrow"><i class="ti ti-chevron-right" aria-hidden="true"></i></span>
                        </button>
                    </li> --}}
                    <li class="nav-item" role="presentation">
                        <button onclick="visualisation('refusees');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#refusees" aria-controls="refusees" aria-selected="false" tabindex="-1">
                            <span class="visu-nav__icon"><i class="ti ti-circle-x"></i></span>
                            <span class="visu-nav__text">
                                <span class="visu-nav__label">Demandes refusées</span>
                                <span class="visu-nav__hint">Décisions communiquées</span>
                            </span>
                            <span class="visu-nav__arrow"><i class="ti ti-chevron-right" aria-hidden="true"></i></span>
                        </button>
                    </li>
                    @if((session()->get('userdata')['user_profil'] == '1')||(session()->get('userdata')['user_profil'] == '3')||(session()->get('userdata')['user_profil'] == '7')||(session()->get('userdata')['user_profil'] == '10'))
                    {{-- <li class="nav-item" role="presentation">
                        <button onclick="visualisation('bons_analyse');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#bons_analyse" aria-controls="bons_analyse" aria-selected="false" tabindex="-1">
                            <span class="visu-nav__icon"><i class="ti ti-microscope"></i></span>
                            <span class="visu-nav__text">
                                <span class="visu-nav__label">Analyses et radiologie</span>
                                <span class="visu-nav__hint">Bons d’examens</span>
                            </span>
                            <span class="visu-nav__arrow"><i class="ti ti-chevron-right" aria-hidden="true"></i></span>
                        </button>
                    </li> --}}
                    @endif
                </ul>
            </aside>

            <section class="visu-content-panel">
                <div class="tab-content">
                    <div class="tab-pane fade" id="imprimer_prise_en_charge" role="tabpanel">
                        {{-- <div class="visu-content-heading">
                            <div class="visu-content-heading__eyebrow" aria-hidden="true"><i class="ti ti-edit"></i></div>
                            <h2>Accès aux documents</h2>
                        </div> --}}

                        <div class="visu-pane-body">
                            <div class="visu-instructions">
                                <i class="ti ti-info-circle"></i>
                                <span>Le numéro de prise en charge et le code de validation figurent dans le message reçu par le patient.</span>
                            </div>

                            <div class="visu-form">
                                <div class="visu-form__title">Informations de vérification</div>
                                <div class="visu-form-grid">
                                    <div class="visu-field">
                                        <label for="numpch">Numéro de prise en charge <span class="visu-required">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="ti ti-hash"></i></span>
                                            <input autocomplete="off" class="form-control" type="text" id="numpch" placeholder="Ex. : 2026001234" aria-label="Numéro de prise en charge" aria-required="true">
                                        </div>
                                    </div>
                                    <div class="visu-field">
                                        <label for="code_validation">Code de validation <span class="visu-required">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="ti ti-key"></i></span>
                                            <input autocomplete="off" class="form-control" type="text" id="code_validation" placeholder="Saisir le code reçu" aria-label="Code de validation" aria-required="true">
                                        </div>
                                    </div>
                                    <div id="div_boutons">
                                        <button onclick="imprimer_prise_en_charge_avec_code_validation();" type="button" class="btn visu-submit" aria-label="Vérifier le code et imprimer">
                                            <i class="ti ti-shield-check me-1"></i> Vérifier et imprimer
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div id="div_lien_imprime" class="visu-print-link" style="display: none;" role="status">
                                <div class="visu-print-link__copy">
                                    <i class="ti ti-external-link"></i>
                                    <span>Si le document ne s’ouvre pas automatiquement, utilisez ce lien.</span>
                                </div>
                                <a id="lien_imprime" target="_blank" href="{{URL('imprimer/')}}" type="button" class="btn btn-outline-danger" aria-label="Ouvrir la prise en charge">
                                    <i class="ti ti-printer"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade active show" id="accordees" role="tabpanel"></div>
                    <div class="tab-pane fade" id="en_attente" role="tabpanel"></div>
                    <div class="tab-pane fade" id="refusees" role="tabpanel"></div>
                    <div class="tab-pane fade" id="bons_analyse" role="tabpanel"></div>
                </div>
            </section>
        </div>
    </main>
    <div id="div_retour" class="col-12" role="region" aria-live="polite" aria-label="Contenu dynamique des onglets"></div>
</div>
<script>$("#div_lien_imprime").hide();</script>
