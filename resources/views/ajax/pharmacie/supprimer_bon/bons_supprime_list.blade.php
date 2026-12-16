
<link rel="stylesheet" href="{{config('app.url')}}public/{{config('app.url')}}public/thm/assets/vendor/libs/sweetalert2/sweetalert2.css" />

<style>
    .deleted-bons-page {
        --db-brand: #8f1d2c;
        --db-brand-dark: #61141e;
        --db-ink: #28252a;
        --db-muted: #77727a;
        --db-line: #eee5e6;
        color: var(--db-ink);
    }

    .deleted-bons-page .deleted-bons-breadcrumb {
        margin-bottom: 1rem;
    }

    .deleted-bons-page .breadcrumb {
        margin: 0;
        padding: 0;
        background: transparent;
        color: var(--db-muted);
        font-size: 0.85rem;
    }

    .deleted-bons-page .breadcrumb a {
        color: var(--db-brand);
        font-weight: 650;
        text-decoration: none;
    }

    .deleted-bons-page .breadcrumb a:hover {
        text-decoration: underline;
    }

    .deleted-bons-page .breadcrumb-item.active {
        color: var(--db-muted);
    }

    .deleted-bons-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.15rem;
        padding: 1.35rem 1.5rem;
        border-radius: 17px;
        background: linear-gradient(115deg, #302529, #64151f 58%, #9a2938);
        box-shadow: 0 12px 28px rgba(80, 19, 28, 0.15);
        color: #fff;
    }

    .deleted-bons-hero__main {
        display: flex;
        align-items: center;
        gap: 1rem;
        min-width: 0;
    }

    .deleted-bons-hero__icon {
        display: grid;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 15px;
        background: rgba(255,255,255,.1);
        color: #ffe2e5;
        font-size: 1.45rem;
    }

    .deleted-bons-hero__eyebrow {
        display: block;
        margin-bottom: .2rem;
        color: #ffd5d9;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .deleted-bons-hero h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.35rem, 2.4vw, 1.8rem);
        font-weight: 750;
        letter-spacing: -.025em;
    }

    .deleted-bons-hero p {
        margin: .25rem 0 0;
        color: rgba(255,255,255,.76);
        font-size: .9rem;
    }

    .deleted-bons-state {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .6rem .8rem;
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 999px;
        background: rgba(255,255,255,.09);
        color: #fff;
        font-size: .8rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .deleted-bons-notice {
        display: flex;
        align-items: flex-start;
        gap: .8rem;
        margin-bottom: 1.15rem;
        padding: .9rem 1rem;
        border: 1px solid #f0dfc0;
        border-left: 4px solid #c58a27;
        border-radius: 12px;
        background: #fffaf0;
        color: #72531d;
    }

    .deleted-bons-notice > i {
        margin-top: .1rem;
        color: #b17a1d;
        font-size: 1.2rem;
    }

    .deleted-bons-notice strong {
        display: block;
        margin-bottom: .15rem;
        color: #584116;
        font-size: .9rem;
    }

    .deleted-bons-notice p {
        margin: 0;
        font-size: .84rem;
        line-height: 1.45;
    }

    .deleted-bons-guide {
        margin-bottom: 1.15rem;
        padding: 1rem 1.1rem;
        border: 1px solid var(--db-line);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 6px 20px rgba(48, 16, 20, .045);
    }

    .deleted-bons-guide__heading {
        display: flex;
        align-items: center;
        gap: .65rem;
    }

    .deleted-bons-guide__icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 11px;
        background: #fff0f1;
        color: var(--db-brand);
        font-size: 1.05rem;
    }

    .deleted-bons-guide__heading h2 {
        margin: 0;
        color: var(--db-ink);
        font-size: .98rem;
        font-weight: 750;
    }

    .deleted-bons-guide__heading p {
        margin: .15rem 0 0;
        color: var(--db-muted);
        font-size: .8rem;
    }

    .deleted-bons-guide__steps {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .65rem;
        margin: .85rem 0 0;
        padding: 0;
        list-style: none;
    }

    .deleted-bons-guide__step {
        display: flex;
        align-items: flex-start;
        gap: .65rem;
        min-width: 0;
        padding: .75rem;
        border: 1px solid #f0e9e9;
        border-radius: 11px;
        background: #fffafa;
    }

    .deleted-bons-guide__number {
        display: grid;
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        place-items: center;
        border-radius: 9px;
        background: var(--db-brand);
        color: #fff;
        font-size: .72rem;
        font-weight: 800;
    }

    .deleted-bons-guide__step h3 {
        margin: .05rem 0 .2rem;
        color: var(--db-ink);
        font-size: .82rem;
        font-weight: 750;
    }

    .deleted-bons-guide__step p {
        margin: 0;
        color: var(--db-muted);
        font-size: .76rem;
        line-height: 1.45;
    }

    .deleted-bons-card {
        overflow: hidden;
        border: 1px solid var(--db-line);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 26px rgba(48, 16, 20, .06);
    }

    .deleted-bons-card__heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.15rem;
        border-bottom: 1px solid var(--db-line);
        background: linear-gradient(100deg, #fff8f8, #fff);
    }

    .deleted-bons-card__title {
        display: flex;
        align-items: center;
        gap: .65rem;
    }

    .deleted-bons-card__icon {
        display: grid;
        width: 38px;
        height: 38px;
        place-items: center;
        border-radius: 11px;
        background: #fff0f1;
        color: var(--db-brand);
        font-size: 1.05rem;
    }

    .deleted-bons-card__heading h2 {
        margin: 0;
        color: var(--db-ink);
        font-size: .98rem;
        font-weight: 750;
    }

    .deleted-bons-card__heading p {
        margin: .15rem 0 0;
        color: var(--db-muted);
        font-size: .78rem;
    }

    .deleted-bons-card__tag {
        padding: .4rem .65rem;
        border: 1px solid #f0d7d9;
        border-radius: 999px;
        background: #fff5f5;
        color: var(--db-brand-dark);
        font-size: .72rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .deleted-bons-page .card-datatable {
        padding: .25rem 1rem 1rem;
    }

    .deleted-bons-table {
        margin: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0;
    }

    .deleted-bons-page .deleted-bons-table thead th {
        padding: .85rem .75rem;
        border-bottom: 1px solid #e9dfe0;
        background: #faf6f6;
        color: #6b5559;
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .deleted-bons-page .deleted-bons-table tbody td {
        padding: .8rem .75rem;
        border-bottom: 1px solid #f1eeee;
        color: #403b41;
        font-size: .86rem;
        vertical-align: middle;
    }

    .deleted-bons-page .deleted-bons-table tbody tr {
        transition: background-color .16s ease;
    }

    .deleted-bons-page .deleted-bons-table tbody tr:hover {
        background: #fff9f9 !important;
    }

    .deleted-bons-page .deleted-bons-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .deleted-bon-number {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .4rem .6rem;
        border: 1px solid #f0d3d6;
        border-radius: 8px;
        background: #fff5f5;
        color: var(--db-brand-dark);
        font-weight: 800;
        white-space: nowrap;
    }

    .deleted-bon-matricule {
        color: #4b4650;
        font-weight: 650;
        white-space: nowrap;
    }

    .deleted-bon-amount,
    .deleted-bon-sogemad {
        font-weight: 750;
        white-space: nowrap;
    }

    .deleted-bon-amount {
        color: var(--db-brand-dark);
    }

    .deleted-bon-sogemad {
        color: #236a47;
    }

    .deleted-bon-rate {
        display: inline-block;
        min-width: 48px;
        padding: .32rem .5rem;
        border-radius: 7px;
        background: #f3f1f2;
        color: #55505a;
        font-size: .78rem;
        font-weight: 750;
        text-align: center;
    }

    .deleted-bon-date {
        color: #635d65;
        white-space: nowrap;
    }

    .deleted-bon-restore {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .4rem;
        min-height: 36px;
        padding: .45rem .7rem;
        border: 1px solid #d5e9dd;
        border-radius: 9px;
        background: #f0faf4;
        color: #236a47;
        font-size: .78rem;
        font-weight: 750;
        transition: background .16s ease, color .16s ease, transform .16s ease;
    }

    .deleted-bon-restore:hover {
        transform: translateY(-1px);
        border-color: #236a47;
        background: #236a47;
        color: #fff;
    }

    .deleted-bons-page .dataTables_wrapper {
        padding: 1rem;
        color: var(--db-muted);
        font-size: .84rem;
    }

    .deleted-bons-page .dataTables_wrapper .dataTables_length select,
    .deleted-bons-page .dataTables_wrapper .dataTables_filter input {
        min-height: 37px;
        border: 1px solid #e6dcdd;
        border-radius: 8px;
        background: #fff;
    }

    .deleted-bons-page .dataTables_wrapper .dataTables_filter input:focus {
        border-color: var(--db-brand);
        box-shadow: 0 0 0 3px rgba(143, 29, 44, .1);
        outline: 0;
    }

    .deleted-bons-page .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        border: 1px solid var(--db-brand) !important;
        border-radius: 7px;
        background: var(--db-brand) !important;
        color: #fff !important;
    }

    .deleted-bons-page .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        border-color: var(--db-brand) !important;
        border-radius: 7px;
        background: #fff1f2 !important;
        color: var(--db-brand-dark) !important;
    }

    @media (max-width: 767.98px) {
        .deleted-bons-hero {
            align-items: flex-start;
            flex-direction: column;
            padding: 1.1rem;
        }

        .deleted-bons-state {
            margin-left: 3.25rem;
        }

        .deleted-bons-card__heading {
            align-items: flex-start;
            flex-direction: column;
            padding: .85rem;
        }

        .deleted-bons-page .card-datatable {
            padding: .25rem .4rem .75rem;
        }

        .deleted-bons-page .dataTables_wrapper {
            padding: .75rem .4rem;
        }

        .deleted-bons-page .deleted-bons-table {
            min-width: 860px;
        }

        .deleted-bons-guide__steps {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y deleted-bons-page">
    {{-- <nav class="deleted-bons-breadcrumb" aria-label="Fil d’Ariane">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a onclick="appelle_page('accueil')" style="cursor: pointer;">
                    <i class="tf-icons ti ti-home" aria-hidden="true"></i> Accueil
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                <i class="menu-icon tf-icons ti ti-list" aria-hidden="true"></i> {{@$bandeau}}
            </li>
        </ol>
    </nav> --}}

    <header class="deleted-bons-hero">
        <div class="deleted-bons-hero__main">
            <div class="deleted-bons-hero__icon" aria-hidden="true">
                <i class="ti ti-archive"></i>
            </div>
            <div>
                <span class="deleted-bons-hero__eyebrow">Pharmacie · Archives</span>
                <h1>Bons supprimés</h1>
                <p>Consultez les bons archivés et restaurez ceux qui doivent être réactivés.</p>
            </div>
        </div>
        <span class="deleted-bons-state"><i class="ti ti-reload" aria-hidden="true"></i> Restauration disponible</span>
    </header>

    <section class="deleted-bons-guide" aria-labelledby="deleted-bons-guide-title">
        <div class="deleted-bons-guide__heading">
            <span class="deleted-bons-guide__icon" aria-hidden="true"><i class="ti ti-book-2"></i></span>
            <div>
                <h2 id="deleted-bons-guide-title">Guide de restauration</h2>
                <p>Suivez ces trois étapes pour rétablir un bon supprimé.</p>
            </div>
        </div>
        <ol class="deleted-bons-guide__steps">
            <li class="deleted-bons-guide__step">
                <span class="deleted-bons-guide__number">01</span>
                <div>
                    <h3>Rechercher le bon</h3>
                    <p>Saisissez son numéro ou le matricule dans le champ de recherche du tableau.</p>
                </div>
            </li>
            <li class="deleted-bons-guide__step">
                <span class="deleted-bons-guide__number">02</span>
                <div>
                    <h3>Vérifier les informations</h3>
                    <p>Contrôlez le matricule, le montant, la part PRINC'EVAN et la date de service.</p>
                </div>
            </li>
            <li class="deleted-bons-guide__step">
                <span class="deleted-bons-guide__number">03</span>
                <div>
                    <h3>Confirmer la restauration</h3>
                    <p>Cliquez sur « Restaurer le bon », puis choisissez « Oui ». La liste s’actualise après succès.</p>
                </div>
            </li>
        </ol>
    </section>

    {{-- <aside class="deleted-bons-notice" role="note">
        <i class="ti ti-info-circle" aria-hidden="true"></i>
        <div>
            <strong>Un bon peut être restauré depuis cette liste.</strong>
            <p>Utilisez l’action « Restaurer le bon » pour le rétablir dans la gestion des bons.</p>
        </div>
    </aside> --}}

    <section class="deleted-bons-card" aria-labelledby="deleted-bons-list-title">
        <div class="deleted-bons-card__heading">
            <div class="deleted-bons-card__title">
                <span class="deleted-bons-card__icon" aria-hidden="true"><i class="ti ti-trash"></i></span>
                <div>
                    <h2 id="deleted-bons-list-title">Liste des bons supprimés</h2>
                    <p>Montants, taux et dates de service</p>
                </div>
            </div>
            <span class="deleted-bons-card__tag">Archive pharmacie</span>
        </div>
        <div class="card-datatable table-responsive">
            <table id="example" class="table deleted-bons-table" style="width:100%;">
                <thead>
                    <tr>
                        <th scope="col">Action</th>
                        <th scope="col">Numéro du bon</th>
                        <th scope="col">Matricule</th>
                        <th scope="col">Montant total (F.CFA)</th>
                        <th scope="col">Part PRINC'EVAN (F.CFA)</th>
                        <th scope="col">Taux</th>
                        <th scope="col">Date de service</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bons as $bon)
                    <tr>
                        <td>
                            <button type="button"
                                    onclick="restauration_bon_pharmacie('{{ $bon->numbon }}')"
                                    class="deleted-bon-restore"
                                    aria-label="Restaurer le bon {{ $bon->numbon }}">
                                <i class="ti ti-reload" aria-hidden="true"></i>
                                Restaurer le bon
                            </button>
                        </td>
                        <td>
                            <span class="deleted-bon-number"><i class="ti ti-file-text" aria-hidden="true"></i> {{$bon->numbon}}</span>
                        </td>
                        <td><span class="deleted-bon-matricule">{{$bon->matricule}}</span></td>
                        <td><span class="deleted-bon-amount">{{number_format($bon->mtbon, 0, ',', '.')}}</span></td>
                        <td><span class="deleted-bon-sogemad">{{number_format($bon->partsogemad, 0, ',', '.')}}</span></td>
                        <td><span class="deleted-bon-rate">{{$bon->taux}}%</span></td>
                        <td><span class="deleted-bon-date">{{date_fr($bon->Dateservi)}}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>

<div id="div_retour" class="col-12 mt-4"></div>

<!-- Page JS -->
<script src="{{config('app.url')}}public/thm/assets/js/app-access-roles.js"></script>

<script>
    $(document).ready(function() {
        $('#example').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
            },
            pageLength: 25,
            order: [[6, 'desc']], // Tri par date décroissante
            responsive: true
        });
    });
</script>



