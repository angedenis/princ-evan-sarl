<style>
    .annule-page {
        --annule-ink: #303844;
        --annule-muted: #727d89;
        --annule-line: #f0d7d8;
        --annule-primary: #d71920;
        --annule-primary-dark: #a90f16;
        --annule-soft: #fff1f1;
        --annule-danger: #d71920;
        color: var(--annule-ink);
        padding-bottom: 2rem;
    }

    .annule-breadcrumb {
        display: flex;
        align-items: center;
        gap: .55rem;
        margin-bottom: 1.5rem;
        color: var(--annule-muted);
        font-size: .88rem;
    }

    .annule-breadcrumb a {
        color: var(--annule-primary-dark);
        font-weight: 700;
        text-decoration: none;
    }

    .annule-breadcrumb a:hover {
        text-decoration: underline;
    }

    .annule-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        gap: 1rem;
        margin-bottom: 1.6rem;
        padding: 26px clamp(18px, 3vw, 32px);
        border: 0;
        border-radius: 20px;
        background: linear-gradient(118deg, #242831 0%, #3b292d 62%, #751d23 100%);
        box-shadow: 0 18px 42px rgba(106, 20, 26, .16);
        color: #fff;
    }

    .annule-hero-main {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .annule-hero-icon {
        display: grid;
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 18px;
        background: rgba(255, 255, 255, .1);
        color: #fff;
        font-size: 1.55rem;
        box-shadow: 0 8px 20px rgba(21, 65, 87, .07);
    }

    .annule-eyebrow {
        display: block;
        margin-bottom: .2rem;
        color: #ffd5d7;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .annule-hero h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.45rem, 3vw, 1.9rem);
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .annule-hero p {
        margin: .4rem 0 0;
        color: rgba(255, 255, 255, .76);
        line-height: 1.5;
    }

    .annule-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .6rem .85rem;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 999px;
        background: rgba(255, 255, 255, .1);
        color: #fff;
        font-size: .8rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .annule-workspace {
        display: grid;
        grid-template-columns: minmax(0, 7fr) minmax(260px, 5fr);
        gap: 1.5rem;
        align-items: stretch;
    }

    .annule-card {
        height: 100%;
        padding: clamp(1.2rem, 2.5vw, 1.8rem);
        border: 1px solid var(--annule-line);
        border-top: 3px solid var(--annule-primary);
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 16px 45px rgba(106, 20, 26, .07);
    }

    .annule-card-heading {
        display: flex;
        align-items: flex-start;
        gap: .8rem;
        margin-bottom: 1.35rem;
    }

    .annule-step {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        margin-bottom: .8rem;
        color: var(--annule-primary);
        font-size: .74rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .annule-step-number {
        display: grid;
        width: 25px;
        height: 25px;
        place-items: center;
        border-radius: 50%;
        background: var(--annule-soft);
        font-size: .72rem;
    }

    .annule-card-heading-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 13px;
        background: var(--annule-soft);
        color: var(--annule-primary);
        font-size: 1.2rem;
    }

    .annule-card-heading h2 {
        margin: 0;
        color: var(--annule-ink);
        font-size: 1.12rem;
        font-weight: 750;
    }

    .annule-card-heading p {
        margin: .25rem 0 0;
        color: var(--annule-muted);
        font-size: .84rem;
        line-height: 1.45;
    }

    .annule-field-label {
        display: block;
        margin-bottom: .5rem;
        color: var(--annule-ink);
        font-size: .88rem;
        font-weight: 700;
    }

    .annule-control {
        display: block;
        width: 100%;
        min-height: 49px;
        padding: .75rem .9rem;
        border: 1px solid var(--annule-line);
        border-radius: 11px;
        background-color: #fffafa;
        color: var(--annule-ink);
        font-size: .93rem;
        transition: border-color .2s, box-shadow .2s, background-color .2s;
    }

    .annule-control:focus {
        border-color: var(--annule-primary);
        outline: 0;
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(215, 25, 32, .12);
    }

    .annule-page .select2-container {
        width: 100% !important;
    }

    .annule-page .select2-container--default .select2-selection--single {
        height: 49px;
        border: 1px solid var(--annule-line) !important;
        border-radius: 11px;
        background: #fffafa !important;
    }

    .annule-page .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: .9rem;
        color: var(--annule-ink) !important;
        line-height: 47px;
    }

    .annule-page .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #727d89 !important;
    }

    .annule-page .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 11px;
        right: 8px;
    }

    .annule-page .select2-container--default.select2-container--focus .select2-selection--single,
    .annule-page .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--annule-primary) !important;
        box-shadow: 0 0 0 4px rgba(215, 25, 32, .12) !important;
    }

    .annule-select-dropdown {
        --annule-ink: #303844;
        --annule-primary: #d71920;
        --annule-primary-dark: #a90f16;
        --annule-soft: #fff1f1;
    }

    .annule-select-dropdown.select2-dropdown {
        overflow: hidden;
        border-color: #cfdee5 !important;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(21, 65, 87, .12);
    }

    .annule-select-dropdown .select2-results__options {
        max-height: 260px !important;
        overflow-x: hidden;
        overflow-y: auto !important;
        overscroll-behavior-y: contain;
    }

    .annule-select-dropdown .select2-search--dropdown {
        padding: .5rem;
    }

    .annule-select-dropdown .select2-search--dropdown .select2-search__field {
        min-height: 38px;
        padding: .45rem .65rem;
        border: 1px solid #cfdee5;
        border-radius: 8px;
        outline: 0;
    }

    .annule-select-dropdown .select2-search--dropdown .select2-search__field:focus {
        border-color: var(--annule-primary) !important;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, .12) !important;
    }

    .annule-select-dropdown .select2-results__option--highlighted[aria-selected] {
        background: var(--annule-primary) !important;
        color: #fff !important;
    }

    .annule-select-dropdown .select2-results__option[aria-selected="true"] {
        background: var(--annule-soft) !important;
        color: var(--annule-primary-dark) !important;
    }

    select.annule-control {
        padding-right: 2.5rem;
        cursor: pointer;
    }

    .annule-form-help {
        display: flex;
        align-items: flex-start;
        gap: .45rem;
        margin: .65rem 0 0;
        color: var(--annule-muted);
        font-size: .8rem;
        line-height: 1.45;
    }

    .annule-form-help i {
        margin-top: .05rem;
        color: var(--annule-primary);
    }

    .annule-form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 1.35rem;
    }

    .annule-submit {
        display: inline-flex;
        min-height: 48px;
        align-items: center;
        justify-content: center;
        gap: .55rem;
        padding: .75rem 1.25rem;
        border: 0;
        border-radius: 11px;
        background: linear-gradient(115deg, #b9434b, #d25c60);
        box-shadow: 0 9px 20px rgba(201, 77, 82, .18);
        color: #fff;
        font-size: .92rem;
        font-weight: 750;
        transition: transform .18s, box-shadow .18s;
    }

    .annule-submit:hover {
        box-shadow: 0 12px 24px rgba(201, 77, 82, .25);
        color: #fff;
        transform: translateY(-1px);
    }

    .annule-submit:focus-visible {
        outline: 3px solid rgba(201, 77, 82, .28);
        outline-offset: 3px;
    }

    .annule-guidance {
        position: relative;
        overflow: hidden;
        height: 100%;
        padding: 1.45rem;
        border-radius: 20px;
        background: linear-gradient(145deg, #242831 0%, #3b292d 58%, #751d23 100%);
        color: #fff;
    }

    .annule-guidance::after {
        position: absolute;
        right: -72px;
        bottom: -96px;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 50%;
        box-shadow: 0 0 0 24px rgba(255,255,255,.035), 0 0 0 50px rgba(255,255,255,.025);
        content: "";
    }

    .annule-guidance-icon {
        display: grid;
        width: 44px;
        height: 44px;
        margin-bottom: 1rem;
        place-items: center;
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 14px;
        background: rgba(255,255,255,.12);
        font-size: 1.25rem;
    }

    .annule-guidance h2 {
        position: relative;
        z-index: 1;
        margin: 0 0 .45rem;
        font-size: 1.05rem;
        font-weight: 750;
    }

    .annule-guidance > p {
        position: relative;
        z-index: 1;
        margin: 0 0 1.1rem;
        color: rgba(255,255,255,.78);
        font-size: .86rem;
        line-height: 1.55;
    }

    .annule-guidance-list {
        position: relative;
        z-index: 1;
        display: grid;
        gap: .8rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .annule-guidance-list li {
        display: flex;
        align-items: flex-start;
        gap: .6rem;
        color: rgba(255,255,255,.95);
        font-size: .83rem;
        line-height: 1.45;
    }

    .annule-guidance-list i {
        margin-top: .05rem;
        color: #b9dff1;
    }

    .annule-list-card {
        margin-top: 1.25rem;
        padding: clamp(1.1rem, 2.5vw, 1.6rem);
        border: 1px solid var(--annule-line);
        border-top: 3px solid var(--annule-primary);
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 14px 36px rgba(21, 65, 87, .05);
    }

    .annule-list-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .annule-list-heading-main {
        display: flex;
        align-items: center;
        gap: .75rem;
    }

    .annule-list-heading-icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border: 1px solid #d5e9ed;
        border-radius: 13px;
        background: #f3fafb;
        color: var(--annule-primary);
        font-size: 1.1rem;
    }

    .annule-list-heading h2 {
        margin: 0;
        color: var(--annule-ink);
        font-size: 1.05rem;
        font-weight: 750;
    }

    .annule-list-heading p {
        margin: .2rem 0 0;
        color: var(--annule-muted);
        font-size: .81rem;
    }

    .annule-list-badge {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .5rem .7rem;
        border: 1px solid #d7e8eb;
        border-radius: 999px;
        background: #f5fafb;
        color: var(--annule-primary-dark);
        font-size: .77rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .annule-list-loading {
        display: flex;
        min-height: 110px;
        align-items: center;
        justify-content: center;
        gap: .7rem;
        color: var(--annule-muted);
        font-size: .86rem;
    }

    .annule-list-spinner {
        width: 20px;
        height: 20px;
        border: 2px solid #d9e8ec;
        border-top-color: var(--annule-primary);
        border-radius: 50%;
        animation: annule-spin .7s linear infinite;
    }

    @keyframes annule-spin {
        to { transform: rotate(360deg); }
    }

    .annule-list-error {
        padding: .9rem 1rem;
        border: 1px solid #f0c9cb;
        border-radius: 10px;
        background: #fff7f7;
        color: #a73d43;
        font-size: .86rem;
    }

    .annule-list-card .table-responsive {
        border: 1px solid #e3edf0;
        border-radius: 12px;
    }

    .annule-list-card .annule-empty-state {
        display: flex;
        min-height: 110px;
        align-items: center;
        justify-content: center;
        gap: .65rem;
        border: 1px dashed #d5e4e9;
        border-radius: 12px;
        background: #f8fbfc;
        color: var(--annule-muted);
        font-size: .88rem;
    }

    .annule-list-card .annule-empty-state i {
        color: var(--annule-primary);
        font-size: 1.15rem;
    }

    .annule-list-card #tableau_bons_annules thead th {
        border-bottom: 1px solid #f0d7d8;
        background: #f2f8fa;
        color: #303844;
        font-size: .78rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .annule-list-card #tableau_bons_annules tbody td {
        color: #303844;
        font-size: .84rem;
        vertical-align: middle;
    }

    .annule-list-card #tableau_bons_annules .btn-success {
        border: 0 !important;
        border-radius: 8px;
        background: var(--annule-primary) !important;
        color: #fff !important;
        font-weight: 700;
    }

    .annule-list-card #tableau_bons_annules .badge.bg-label-primary {
        background: #e7f4f6 !important;
        color: var(--annule-primary-dark) !important;
    }

    .annule-list-card .dataTables_wrapper .page-item.active .page-link {
        border-color: var(--annule-primary) !important;
        background: var(--annule-primary) !important;
        color: #fff !important;
        box-shadow: 0 2px 6px rgba(215, 25, 32, .18) !important;
    }

    .annule-list-card .dataTables_wrapper .page-link:focus {
        border-color: var(--annule-primary) !important;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, .12) !important;
    }

    .annule-list-card .dataTables_filter input:focus,
    .annule-list-card .dataTables_length select:focus {
        border-color: var(--annule-primary) !important;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, .12) !important;
        outline: 0;
    }

    .annule-list-card .dataTables_filter input,
    .annule-list-card .dataTables_length select {
        min-height: 36px;
        border: 1px solid #cfdee5;
        border-radius: 8px;
        background: #fff;
    }

    @media (max-width: 991.98px) {
        .annule-workspace {
            grid-template-columns: 1fr;
        }

        .annule-guidance {
            min-height: 0;
        }
    }

    @media (max-width: 767.98px) {
        .annule-hero {
            align-items: flex-start;
        }

        .annule-hero-main {
            align-items: flex-start;
        }

        .annule-hero-icon {
            width: 48px;
            height: 48px;
            flex-basis: 48px;
            border-radius: 14px;
        }

        .annule-hero-badge {
            display: none;
        }

        .annule-form-actions {
            justify-content: stretch;
        }

        .annule-submit {
            width: 100%;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="annule-page">
        {{-- <nav class="annule-breadcrumb" aria-label="Fil d'Ariane">
            <a href="{{ url('/') }}">Accueil</a>
            <span aria-hidden="true">/</span>
            <span>{{ $bandeau ?? 'Gestion des bons' }}</span>
        </nav> --}}

        <header class="annule-hero">
            <div class="annule-hero-main">
                <div class="annule-hero-icon" aria-hidden="true">
                    <i class="ti ti-receipt-refund"></i>
                </div>
                <div>
                    <span class="annule-eyebrow">Gestion des prestations</span>
                    <h1>Annulation et restauration</h1>
                    <p>Annulez un bon avec son motif ou restaurez un bon annulé récemment.</p>
                </div>
            </div>
            <span class="annule-hero-badge"><i class="ti ti-shield-check" aria-hidden="true"></i> Opération contrôlée</span>
        </header>

        <div class="annule-workspace">
            <section class="annule-card">
                <span class="annule-step">
                    <span class="annule-step-number">01</span>
                    Recherche du bon
                </span>
                <div class="annule-card-heading">
                    <div class="annule-card-heading-icon" aria-hidden="true"><i class="ti ti-file-x"></i></div>
                    <div>
                        <h2>Annuler un bon</h2>
                        <p>Indiquez le type, le numéro et le motif de l’annulation.</p>
                    </div>
                </div>

                <form onsubmit="annulation_bon(); return false;">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="type_bon" class="annule-field-label">Type de bon <span aria-hidden="true">*</span></label>
                            <select id="type_bon" class="annule-control" required>
                                @if(session()->get('userdata')['user_profil'] == 17)
                                    <optgroup label="Bons du cabinet dentaire">
                                        <option value="">Sélectionner un type de bon</option>
                                        <option value="CONS">Bon de consultation</option>
                                        <option value="SD">Prise en charge de soins dentaires</option>
                                    </optgroup>
                                @else
                                    <optgroup label="Bons de la clinique">
                                        <option value="">Sélectionner un type de bon</option>
                                        <option value="CONS">Consultation</option>
                                        <option value="RAD">Imagerie</option>
                                        <option value="ANA">Biologie</option>
                                        <option value="HO">Hospitalisation</option>
                                        <option value="MA">Maternité</option>
                                        <option value="MO">Mise en observation</option>
                                        <option value="CH">Chirurgie</option>
                                        <option value="SD">Soins dentaires</option>
                                        <option value="RE">Rééducation</option>
                                        <option value="SI">Soins infirmiers</option>
                                    </optgroup>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label for="numbon" class="annule-field-label">Numéro du bon <span aria-hidden="true">*</span></label>
                            <input class="annule-control" type="text" id="numbon" placeholder="Saisir le numéro du bon" autocomplete="off" required>
                        </div>
                        <div class="col-md-7">
                            <label for="motif_annulation" class="annule-field-label">Motif de l’annulation <span aria-hidden="true">*</span></label>
                            <input class="annule-control" type="text" id="motif_annulation" placeholder="Expliquer brièvement le motif" autocomplete="off" required>
                        </div>
                    </div>
                    <p class="annule-form-help">
                        <i class="ti ti-info-circle" aria-hidden="true"></i>
                        <span>Le motif sera conservé avec le bon annulé et visible dans l’historique ci-dessous.</span>
                    </p>
                    <div class="annule-form-actions">
                        <button type="submit" class="annule-submit buton_annule">
                            <i class="ti ti-ban" aria-hidden="true"></i>
                            Annuler le bon
                        </button>
                    </div>
                </form>
            </section>

            <aside class="annule-guidance">
                <div class="annule-guidance-icon" aria-hidden="true"><i class="ti ti-clipboard-check"></i></div>
                <h2>Avant de confirmer</h2>
                <p>Vérifiez les informations du bon et saisissez un motif clair pour assurer la traçabilité de l’opération.</p>
                <ul class="annule-guidance-list">
                    <li><i class="ti ti-circle-check" aria-hidden="true"></i><span>Choisissez la catégorie correspondant au bon.</span></li>
                    <li><i class="ti ti-circle-check" aria-hidden="true"></i><span>Vérifiez soigneusement son numéro.</span></li>
                    <li><i class="ti ti-refresh" aria-hidden="true"></i><span>Les bons annulés affichés ci-dessous peuvent être restaurés.</span></li>
                </ul>
            </aside>
        </div>

        <section class="annule-list-card">
            <div class="annule-list-heading">
                <div class="annule-list-heading-main">
                    <div class="annule-list-heading-icon" aria-hidden="true"><i class="ti ti-history"></i></div>
                    <div>
                        <h2>Bons annulés récemment</h2>
                        <p>Consultez l’historique et restaurez un bon si nécessaire.</p>
                    </div>
                </div>
                <span class="annule-list-badge"><i class="ti ti-refresh" aria-hidden="true"></i> Restauration disponible</span>
            </div>
            <div id="div_liste_bons_annules" aria-live="polite"></div>
        </section>

        <div id="div_retour" class="col-12" aria-live="polite"></div>
    </div>
</div>

<input type="hidden" id="action_liste_bons_annules" value="{{ ('liste_bons_annules_prestataire') }}">
<input type="hidden" id="action_restaurer_bon_annule" value="{{ ('restaurer_bon_annule') }}">

<script>
    $(document).ready(function() {
        var $typeBon = $('#type_bon');
        if ($typeBon.hasClass('select2-hidden-accessible')) {
            $typeBon.select2('destroy');
        }
        $typeBon.select2({
            width: '100%',
            placeholder: 'Sélectionner un type de bon',
            allowClear: true,
            minimumResultsForSearch: 0,
            dropdownParent: $(document.body),
            dropdownCssClass: 'annule-select-dropdown'
        });

        charger_bons_annules();
    });

    function charger_bons_annules() {
        var url = $('#action_liste_bons_annules').val();
        $('#div_liste_bons_annules').html('<div class="annule-list-loading"><span class="annule-list-spinner"></span><span>Chargement des bons annulés…</span></div>');
        $.ajax({
            url: url,
            type: 'post',
            success: function(response) {
                $('#div_liste_bons_annules').html(response);
            },
            error: function() {
                $('#div_liste_bons_annules').html('<div class="annule-list-error" role="alert">Impossible de charger la liste des bons annulés.</div>');
            }
        });
    }

    function restaurer_bon_annule(numbon, table) {
        Swal.fire({
            title: 'Restaurer ce bon ?',
            text: numbon,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Restaurer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (!result.isConfirmed) { return; }
            $.ajax({
                url: $('#action_restaurer_bon_annule').val(),
                type: 'post',
                dataType: 'json',
                data: { numbon: numbon, table: table },
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({ icon: 'success', title: response.message });
                        charger_bons_annules();
                    } else {
                        Swal.fire({ icon: 'error', title: response.message });
                    }
                },
                error: function() {
                    Swal.fire({ icon: 'error', title: 'Erreur serveur.' });
                }
            });
        });
    }
</script>
