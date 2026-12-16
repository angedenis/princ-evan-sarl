<style>
    .reception-factures {
        --recep-red: #d71920;
        --recep-red-dark: #a90f16;
        --recep-ink: #20232a;
        --recep-muted: #707783;
        --recep-line: #e5e7eb;
        --recep-surface: #ffffff;
        --recep-canvas: #f3f4f6;
        color: var(--recep-ink);
    }

    /* ---------- Bandeau : dégradé noir et rouge, comme la facturation mensuelle ---------- */
    .reception-factures .recep-bandeau {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 22px;
        padding: 1.2rem 1.5rem;
        border: 1px solid var(--recep-ink);
        border-radius: 18px;
        background:
            radial-gradient(circle at 100% 0%, rgba(215, 25, 32, 0.24), transparent 42%),
            var(--recep-ink);
        color: #ffffff;
        box-shadow: 0 12px 34px rgba(25, 28, 34, 0.12);
    }

    .reception-factures .recep-bandeau-heading {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        min-width: 0;
    }

    .reception-factures .recep-bandeau-icon {
        display: grid;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 12px;
        background: rgba(215, 25, 32, 0.22);
        color: #ff8e93;
        font-size: 1.35rem;
    }

    .reception-factures .recep-bandeau-eyebrow {
        margin: 0 0 0.2rem;
        color: #a7acb5;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.12em;
    }

    .reception-factures .recep-bandeau-title {
        margin: 0;
        color: #ffffff;
        font-size: 1.22rem;
        font-weight: 750;
        line-height: 1.2;
    }

    .reception-factures .recep-bandeau-period {
        display: inline-flex;
        margin: 0.45rem 0 0;
        padding: 0.25rem 0.55rem;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.08);
        color: #e3e5e8;
        font-size: 0.76rem;
        font-weight: 650;
    }

    .reception-factures .recep-bandeau-retour {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 0.9rem;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 7px;
        background: transparent;
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .reception-factures .recep-bandeau-retour:hover {
        border-color: var(--recep-red);
        background: var(--recep-red);
        color: #ffffff;
    }

    /* ---------- Carte de recherche ---------- */
    .reception-factures .recep-card {
        overflow: visible;
        margin-bottom: 22px;
        border: 1px solid var(--recep-line);
        border-radius: 18px;
        background: var(--recep-surface);
        box-shadow: 0 12px 34px rgba(25, 28, 34, 0.08);
    }

    .reception-factures .recep-card-head {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 22px;
        border-radius: 18px 18px 0 0;
        background:
            radial-gradient(circle at 100% 0%, rgba(215, 25, 32, 0.24), transparent 42%),
            var(--recep-ink);
        color: #ffffff;
    }

    .reception-factures .recep-card-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 11px;
        background: rgba(215, 25, 32, 0.22);
        color: #ff8e93;
        font-size: 1.25rem;
    }

    .reception-factures .recep-card-head h2 {
        margin: 0;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 800;
        letter-spacing: 0.02em;
    }

    .reception-factures .recep-card-head span {
        display: block;
        margin-top: 2px;
        color: #c2c6ce;
        font-size: 0.74rem;
    }

    .reception-factures .recep-card-body {
        padding: 22px;
        border-radius: 0 0 18px 18px;
        background: var(--recep-canvas);
    }

    .reception-factures .recep-panel {
        padding: 18px;
        border: 1px solid var(--recep-line);
        border-radius: 13px;
        background: #ffffff;
        box-shadow: 0 5px 16px rgba(25, 28, 34, 0.045);
    }

    .reception-factures .recep-grid {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        align-items: end;
        gap: 14px 12px;
    }

    .reception-factures .recep-field { min-width: 0; }
    .reception-factures .recep-field--presta { grid-column: span 5; }
    .reception-factures .recep-field--mois { grid-column: span 3; }
    .reception-factures .recep-field--annee { grid-column: span 2; }
    .reception-factures .recep-field--action { grid-column: span 2; }

    /* ---------- Champs ---------- */
    .reception-factures .form-label {
        display: block;
        margin-bottom: 6px;
        color: #666d78;
        font-size: 0.72rem;
        font-weight: 700;
        line-height: 1.35;
    }

    .reception-factures .form-label .required {
        color: var(--recep-red);
    }

    .reception-factures .form-select,
    .reception-factures .select2-container--default .select2-selection--single {
        min-height: 44px;
        border: 1px solid #dfe1e5 !important;
        border-radius: 9px !important;
        background-color: #ffffff;
        color: var(--recep-ink);
        font-size: 0.82rem;
        font-weight: 600;
        box-shadow: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .reception-factures .form-select:focus,
    .reception-factures .select2-container--default.select2-container--focus .select2-selection--single,
    .reception-factures .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--recep-red) !important;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.11);
    }

    .reception-factures .select2-container {
        width: 100% !important;
    }

    .reception-factures .select2-container--default .select2-selection--single {
        display: flex;
        align-items: center;
    }

    .reception-factures .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: var(--recep-ink);
        line-height: normal;
    }

    .reception-factures .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 42px;
        right: 6px;
    }

    .reception-factures .select2-container--open {
        z-index: 30;
    }

    .reception-factures .select2-dropdown {
        overflow: hidden;
        border: 1px solid #dfe1e5;
        border-radius: 10px;
        background: #ffffff;
        box-shadow: 0 12px 28px rgba(25, 28, 34, 0.15);
    }

    .reception-factures .select2-search--dropdown {
        padding: 8px;
        border-bottom: 1px solid #ececef;
        background: #fafafb;
    }

    .reception-factures .select2-search--dropdown .select2-search__field {
        min-height: 36px;
        padding: 7px 10px;
        border: 1px solid #dfe1e5;
        border-radius: 7px;
        background: #ffffff;
        color: var(--recep-ink);
        font-size: 0.76rem;
        outline: none;
    }

    .reception-factures .select2-search--dropdown .select2-search__field:focus {
        border-color: var(--recep-red);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
    }

    .reception-factures .select2-container--default .select2-results__option {
        padding: 8px 11px;
        color: #3a4049;
        font-size: 0.78rem;
    }

    .reception-factures .select2-results__options {
        max-height: 220px;
        overflow-y: auto;
    }

    .reception-factures .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: var(--recep-red) !important;
        color: #ffffff !important;
    }

    .reception-factures .select2-container--default .select2-results__option[aria-selected="true"] {
        background: #fff0f0;
        color: var(--recep-red-dark);
    }

    /* ---------- Bouton ---------- */
    .reception-factures .recep-btn {
        display: inline-flex;
        width: 100%;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border: 1px solid var(--recep-red);
        border-radius: 10px;
        background: var(--recep-red);
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 750;
        letter-spacing: 0.01em;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    }

    .reception-factures .recep-btn:hover,
    .reception-factures .recep-btn:focus {
        border-color: var(--recep-red-dark);
        background: var(--recep-red-dark);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(215, 25, 32, 0.22);
        transform: translateY(-1px);
        outline: none;
    }

    .reception-factures .recep-btn i {
        font-size: 1.05rem;
    }

    /* ---------- Titre de section (identique page famille) ---------- */
    .reception-factures .section-title {
        display: flex;
        width: 100%;
        min-height: 48px;
        align-items: center;
        gap: 11px;
        margin: 0 0 14px;
        padding: 12px 16px;
        border-left: 4px solid var(--recep-red);
        border-radius: 10px;
        background: var(--recep-ink);
        color: #ffffff;
        font-size: 0.79rem;
        font-weight: 800;
        letter-spacing: 0.07em;
        line-height: 1.4;
    }

    .reception-factures .section-title::before {
        display: grid;
        width: 24px;
        height: 24px;
        flex: 0 0 24px;
        place-items: center;
        border-radius: 7px;
        background: rgba(215, 25, 32, 0.22);
        color: #ff8e93;
        content: "•";
        font-size: 1.15rem;
        line-height: 1;
    }

    /* ---------- Zone de résultats ---------- */
    .reception-factures #div_retour {
        padding: 0;
    }

    .reception-factures .recep-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 38px 20px;
        border: 1px dashed #d6d8dd;
        border-radius: 14px;
        background: #ffffff;
        color: var(--recep-muted);
        text-align: center;
    }

    .reception-factures .recep-empty i {
        display: grid;
        width: 52px;
        height: 52px;
        place-items: center;
        border-radius: 14px;
        background: #fff2f2;
        color: var(--recep-red);
        font-size: 1.5rem;
    }

    .reception-factures .recep-empty strong {
        color: var(--recep-ink);
        font-size: 0.9rem;
    }

    .reception-factures .recep-empty span {
        font-size: 0.78rem;
    }

    /* Habillage des contenus renvoyés en AJAX */
    .reception-factures #div_retour .card {
        overflow: hidden;
        border: 1px solid var(--recep-line);
        border-radius: 16px;
        box-shadow: 0 12px 34px rgba(25, 28, 34, 0.08);
    }

    .reception-factures #div_retour .table {
        margin-bottom: 0;
        font-size: 0.8rem;
    }

    .reception-factures #div_retour .table thead th {
        border-bottom: 0;
        background: var(--recep-ink);
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .reception-factures #div_retour .table tbody tr {
        transition: background-color 0.12s ease;
    }

    .reception-factures #div_retour .table tbody tr:hover {
        background: #fff6f6;
    }

    .reception-factures #div_retour .table td {
        border-color: #eef0f2;
        color: #3a4049;
        vertical-align: middle;
    }

    .reception-factures #div_retour .badge.bg-label-primary {
        border: 1px solid #f0c5c7;
        background: #fff2f2 !important;
        color: var(--recep-red-dark) !important;
    }

    .reception-factures #div_retour .dataTables_wrapper .dataTables_filter input,
    .reception-factures #div_retour .dataTables_wrapper .dataTables_length select {
        border: 1px solid #dfe1e5;
        border-radius: 8px;
    }

    .reception-factures #div_retour .dataTables_wrapper .dataTables_filter input:focus {
        border-color: var(--recep-red);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
        outline: none;
    }

    .reception-factures #div_retour .page-item.active .page-link,
    .reception-factures #div_retour .dataTables_paginate .paginate_button.current {
        border-color: var(--recep-red) !important;
        background: var(--recep-red) !important;
        color: #ffffff !important;
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .reception-factures .recep-field--presta { grid-column: span 12; }
        .reception-factures .recep-field--mois { grid-column: span 5; }
        .reception-factures .recep-field--annee { grid-column: span 3; }
        .reception-factures .recep-field--action { grid-column: span 4; }
    }

    @media (max-width: 767.98px) {
        .reception-factures .recep-bandeau {
            align-items: flex-start;
            flex-direction: column;
            padding: 0.9rem;
            border-radius: 14px;
        }

        .reception-factures .recep-bandeau-icon {
            width: 40px;
            height: 40px;
            flex-basis: 40px;
        }

        .reception-factures .recep-bandeau-title {
            font-size: 1rem;
        }

        .reception-factures .recep-card-head,
        .reception-factures .recep-card-body {
            padding: 14px;
        }

        .reception-factures .recep-panel {
            padding: 12px;
        }
    }

    @media (max-width: 575.98px) {
        .reception-factures .recep-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .reception-factures .recep-grid > .recep-field {
            grid-column: 1 / -1;
        }
    }

    /* ---------- Réception : champs, statuts, actions ---------- */
    .reception-factures .form-control {
        min-height: 44px;
        border: 1px solid #dfe1e5;
        border-radius: 9px;
        background-color: #ffffff;
        color: var(--recep-ink);
        font-size: 0.82rem;
        font-weight: 600;
        box-shadow: none;
    }

    .reception-factures .form-control:focus {
        border-color: var(--recep-red);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.11);
    }

    /* ---------- Recherche par numéro de règlement ---------- */
    .reception-factures .recep-field--numregle { grid-column: span 8; }
    .reception-factures .recep-field--action-large { grid-column: span 4; }

    .reception-factures .recep-input-numregle {
        height: 48px;
        border: 1px solid #f0c5c7 !important;
        background-color: #ffffff !important;
        font-size: 1rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--recep-red-dark) !important;
        caret-color: var(--recep-red);
        outline: none;
    }

    .reception-factures .recep-input-numregle:hover {
        border-color: #e8a3a6 !important;
    }

    /* Le thème impose sa couleur principale (bleu/violet) au focus : on la remplace par le rouge */
    .reception-factures .recep-input-numregle:focus,
    .reception-factures .recep-input-numregle:focus-visible {
        border-color: var(--recep-red) !important;
        background-color: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.12) !important;
        outline: none !important;
    }

    .reception-factures .recep-input-numregle::selection {
        background: rgba(215, 25, 32, 0.18);
        color: var(--recep-red-dark);
    }

    /* Saisie automatique du navigateur : pas de fond bleu ou jaune */
    .reception-factures .recep-input-numregle:-webkit-autofill,
    .reception-factures .recep-input-numregle:-webkit-autofill:hover,
    .reception-factures .recep-input-numregle:-webkit-autofill:focus {
        -webkit-text-fill-color: var(--recep-red-dark);
        box-shadow: 0 0 0 1000px #ffffff inset, 0 0 0 3px rgba(215, 25, 32, 0.12) !important;
        transition: background-color 9999s ease-out 0s;
    }

    .reception-factures .recep-input-numregle::placeholder {
        color: #a7acb5;
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 0;
        text-transform: none;
    }

    .reception-factures .recep-aide {
        display: block;
        margin-top: 6px;
        color: var(--recep-muted);
        font-size: 0.72rem;
    }

    .reception-factures .recep-field--action-large {
        align-self: start;
        padding-top: 22px; /* hauteur du libellé : le bouton s'aligne sur le champ */
    }

    .reception-factures .recep-field--action-large .recep-btn {
        min-height: 48px;
    }

    .reception-factures .recep-impression {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 14px;
        padding: 12px 14px;
        border: 1px solid #f0c5c7;
        border-radius: 10px;
        background: #fff2f2;
        color: var(--recep-red-dark);
        font-size: 0.8rem;
        font-weight: 650;
    }

    .reception-factures .recep-impression a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border: 1px solid var(--recep-red);
        border-radius: 8px;
        background: var(--recep-red);
        color: #ffffff;
        font-size: 0.76rem;
        font-weight: 750;
        text-decoration: none;
    }

    .reception-factures .recep-impression a:hover {
        background: var(--recep-red-dark);
        color: #ffffff;
    }

    @media (max-width: 767.98px) {
        .reception-factures .recep-field--numregle,
        .reception-factures .recep-field--action-large { grid-column: span 12; }
        .reception-factures .recep-field--action-large { padding-top: 0; }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y reception-factures">
    <!-- Bandeau -->
    <div class="recep-bandeau">
        <div class="recep-bandeau-heading">
            <span class="recep-bandeau-icon" aria-hidden="true"><i class="ti ti-file-invoice"></i></span>
            <div>
                <p class="recep-bandeau-eyebrow">GESTION DES FACTURES</p>
                <h1 class="recep-bandeau-title">{{ $bandeau ?? 'Réception des factures' }}</h1>
                <p class="recep-bandeau-period">Recherche par numéro de règlement</p>
            </div>
        </div>
        <a class="recep-bandeau-retour" onclick="appelle_page('accueil')">
            <i class="ti ti-home" aria-hidden="true"></i> Accueil
        </a>
    </div>

    <!-- Critère de recherche -->
    <div class="recep-card">
        <div class="recep-card-head">
            <div class="recep-card-icon"><i class="ti ti-search"></i></div>
            <div>
                <h2>Recherche par numéro de règlement</h2>
                <span>Le champ marqué d'un <strong>*</strong> est obligatoire.</span>
            </div>
        </div>
        <div class="recep-card-body">
            <div class="recep-panel">
                <form onsubmit="event.preventDefault(); recherche_factures_systeme();">
                    <div class="recep-grid">
                        <div class="recep-field recep-field--numregle">
                            <label for="numregle" class="form-label">Numéro de règlement <span class="required">*</span></label>
                            <input id="numregle" type="text" maxlength="10" autocomplete="off"
                                   class="form-control recep-input-numregle"
                                   placeholder="Ex. : COYWAQUL26">
                            <span class="recep-aide">Le numéro figure sur le bordereau imprimé par le prestataire.</span>
                        </div>
                        <div class="recep-field recep-field--action-large">
                            <button type="submit" class="recep-btn">
                                <i class="ti ti-search"></i> Rechercher
                            </button>
                        </div>
                    </div>
                </form>

                <div id="div_lien_imprime" class="recep-impression">
                    <i class="ti ti-printer" aria-hidden="true"></i>
                    <span>Si le bordereau ne s'est pas affiché, ouvrez-le ici :</span>
                    <a id="lien_imprime" onclick="rwt(this)" target="_blank"
                       href="{{ URL('imprimer_bordereau_reception') }}"
                       data-wpurl="{{ URL('imprimer_bordereau_reception') }}">
                        <i class="ti ti-printer" aria-hidden="true"></i> Afficher le bordereau
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Résultats -->
    <div class="section-title">RÉSULTATS DE LA RECHERCHE</div>
    <div id="div_retour" class="col-12">
        <div class="recep-empty">
            <i class="ti ti-file-search"></i>
            <strong>Aucune recherche lancée</strong>
            <span>Saisissez un numéro de règlement, puis cliquez sur « Rechercher ».</span>
        </div>
    </div>
</div>

<input type="hidden" id="numero_reglement_cache" value="{{ URL('') }}">
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>

<script src="{{ config('app.url') }}public/thm/assets/js/forms-selects.js"></script>
<script>
    $('#div_lien_imprime').hide();
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
    $('#numregle').focus();
</script>