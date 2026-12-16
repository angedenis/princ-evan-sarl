

<style>
    /* Variables de couleur */
    :root {
        --primary-color: #2563eb;
        --primary-dark: #1e40af;
        --secondary-color: #58b8e5;
        --accent-color: #f59e0b;
        --accent-dark: #d97706;
        --success-color: #10b981;
        --danger-color: #ef4444;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --bg-light: #f3f4f6;
        --bg-lighter: #f8fafc;
        --border-color: #e5e7eb;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .modern-breadcrumb-pharma {
        background: linear-gradient(135deg, var(--bg-lighter) 0%, #ffffff 100%);
        border-radius: 12px;
        padding: 1.25rem 1.75rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-sm);
        border-left: 4px solid var(--secondary-color);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
        font-weight: 500;
    }

    .modern-breadcrumb-pharma a {
        color: var(--primary-color);
        font-weight: 500;
        text-decoration: none;
        transition: var(--transition);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    .modern-breadcrumb-pharma a:hover {
        color: var(--primary-dark);
        text-decoration: underline;
        transform: translateX(2px);
    }

    .modern-breadcrumb-pharma span {
        color: var(--text-primary);
        font-weight: 600;
    }

    .breadcrumb-separator {
        color: var(--text-secondary);
        margin: 0 0.3rem;
        opacity: 0.6;
    }

    .modern-card-pharma {
        border-radius: 16px;
        background: #ffffff;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-color);
        margin-bottom: 2.5rem;
        padding: 2rem;
        border-top: 4px solid var(--secondary-color);
        transition: var(--transition);
        animation: slideInUp 0.4s ease-out;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modern-card-pharma:hover {
        box-shadow: var(--shadow-xl);
        transform: translateY(-2px);
    }

    .modern-card-pharma .form-label {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.95rem;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .form-label-required {
        color: var(--danger-color);
        font-weight: 700;
    }

    .modern-card-pharma input.form-control {
        border-radius: 10px;
        border: 2px solid var(--border-color);
        background: var(--bg-lighter);
        font-size: 1rem;
        box-shadow: none;
        transition: var(--transition);
        padding: 0.75rem 1rem;
        color: var(--text-primary);
        font-weight: 500;
    }

    .modern-card-pharma input.form-control::placeholder {
        color: var(--text-secondary);
        opacity: 0.7;
    }

    .modern-card-pharma input.form-control:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 3px rgba(88, 184, 229, 0.1);
        background: #ffffff;
    }

    .modern-card-pharma input.form-control:hover {
        border-color: var(--secondary-color);
    }

    .modern-card-pharma .modern-btn-search {
        width: 100%;
        background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-dark) 100%);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 1rem;
        box-shadow: var(--shadow-md);
        transition: var(--transition);
        padding: 0.85rem 1.5rem;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .modern-card-pharma .modern-btn-search::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.2);
        transition: var(--transition);
    }

    .modern-card-pharma .modern-btn-search:hover::before {
        left: 100%;
    }

    .modern-card-pharma .modern-btn-search:hover {
        background: linear-gradient(135deg, var(--accent-dark) 0%, var(--accent-color) 100%);
        box-shadow: var(--shadow-lg);
        transform: translateY(-2px);
    }

    .modern-card-pharma .modern-btn-search:active {
        transform: translateY(0);
    }

    .modern-card-pharma .modern-btn-search:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    /* État de chargement */
    .loading-card {
        border-bottom: 2px solid var(--secondary-color);
        border-top: 4px solid var(--secondary-color);
        border-left: 2px solid var(--secondary-color);
        border-right: 2px solid var(--secondary-color);
        overflow: auto;
        width: 100%;
        border-radius: 12px;
        background: white;
        box-shadow: var(--shadow-lg);
    }

    .loading-text {
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid var(--border-color);
        border-top-color: var(--secondary-color);
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .progress {
        height: 6px;
        background-color: var(--border-color);
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-bar-striped {
        background: linear-gradient(90deg, var(--secondary-color) 0%, var(--accent-color) 100%);
        animation: progress-animation 0.6s ease-in-out infinite;
    }

    @keyframes progress-animation {
        0% { opacity: 0.8; }
        50% { opacity: 1; }
        100% { opacity: 0.8; }
    }

    .progress-text {
        text-align: center;
        margin-top: 0.75rem;
        font-weight: 600;
        color: var(--secondary-color);
        font-size: 0.9rem;
    }

    /* États des résultats */
    .alert-success-pharma {
        background: rgba(16, 185, 129, 0.1);
        border-left: 4px solid var(--success-color);
        border-radius: 10px;
        padding: 1rem;
        color: var(--success-color);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-danger-pharma {
        background: rgba(239, 68, 68, 0.1);
        border-left: 4px solid var(--danger-color);
        border-radius: 10px;
        padding: 1rem;
        color: var(--danger-color);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .form-section {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        align-items: flex-end;
    }

    @media (max-width: 768px) {
        .modern-breadcrumb-pharma {
            font-size: 0.85rem;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
        }

        .modern-card-pharma {
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .modern-breadcrumb-pharma a,
        .modern-breadcrumb-pharma span {
            flex-wrap: wrap;
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .modern-breadcrumb-pharma {
            font-size: 0.75rem;
            padding: 0.75rem 1rem;
            gap: 0.25rem;
        }

        .modern-card-pharma {
            padding: 1rem;
            border-radius: 12px;
        }

        .modern-card-pharma .form-label {
            font-size: 0.85rem;
        }

        .modern-card-pharma .modern-btn-search {
            font-size: 0.9rem;
            padding: 0.7rem 1rem;
        }
    }

    .prix-pharma-page {
        --primary-color: #176bc0;
        --primary-dark: #125aa4;
        --secondary-color: #16835d;
        --accent-color: #16835d;
        --accent-dark: #116c4c;
        --success-color: #13734d;
        --danger-color: #b63731;
        --text-primary: #203653;
        --text-secondary: #71809a;
        --bg-light: #f4f7fb;
        --bg-lighter: #f8fafc;
        --border-color: #e3eaf2;
        max-width: 1120px;
        margin: 0 auto;
        padding: 12px 8px 28px;
        color: var(--text-primary);
        container-type: inline-size;
    }

    .prix-pharma-page .modern-breadcrumb-pharma {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 0;
        margin: 0 0 18px;
        border: 0;
        background: transparent;
        box-shadow: none;
        font-size: 0.82rem;
    }

    .prix-pharma-page .modern-breadcrumb-pharma a {
        color: #64758b;
        font-weight: 600;
    }

    .prix-pharma-page .modern-breadcrumb-pharma a:hover {
        color: var(--primary-color);
        transform: none;
    }

    .prix-pharma-page .modern-breadcrumb-pharma > span:last-child {
        color: var(--primary-color);
        font-weight: 700;
    }

    .prix-page-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .prix-page-heading__icon {
        display: inline-flex;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        align-items: center;
        justify-content: center;
        border: 1px solid #d8eee2;
        border-radius: 16px;
        background: #eaf6ef;
        color: #16835d;
        font-size: 24px;
    }

    .prix-page-heading h2 {
        margin: 0;
        color: #203653;
        font-size: 1.4rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .prix-page-heading p {
        margin: 4px 0 0;
        color: #71809a;
        font-size: 0.88rem;
    }

    .prix-page-heading__tag {
        margin-left: auto;
        padding: 7px 11px;
        border: 1px solid #e3eaf2;
        border-radius: 999px;
        background: #fff;
        color: #5f7085;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .prix-pharma-page .modern-card-pharma {
        padding: 25px;
        margin-bottom: 0;
        border: 1px solid #e3eaf2;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 10px 28px rgba(32, 54, 83, 0.06);
        animation: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .prix-pharma-page .modern-card-pharma:hover {
        border-color: #d7e3ee;
        box-shadow: 0 13px 32px rgba(32, 54, 83, 0.09);
        transform: translateY(-2px);
    }

    .prix-search-card__heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: -2px 0 22px;
        padding-bottom: 17px;
        border-bottom: 1px solid #edf1f5;
    }

    .prix-search-card__icon {
        display: inline-flex;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eaf3ff;
        color: #176bc0;
        font-size: 19px;
    }

    .prix-search-card__heading strong {
        display: block;
        color: #203653;
        font-size: 0.98rem;
        font-weight: 750;
    }

    .prix-search-card__heading p {
        margin: 3px 0 0;
        color: #71809a;
        font-size: 0.82rem;
    }

    .prix-search-form {
        display: block;
    }

    .prix-search-field {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 190px;
        grid-template-rows: auto 48px auto;
        align-items: center;
        gap: 14px;
    }

    .prix-search-field > .form-label {
        grid-column: 1;
        grid-row: 1;
        align-self: end;
    }

    .prix-search-input {
        grid-column: 1;
        grid-row: 2;
    }

    .prix-search-field > .form-text {
        grid-column: 1;
        grid-row: 3;
    }

    .prix-search-field #boutons {
        grid-column: 2;
        grid-row: 2;
    }

    .prix-pharma-page .modern-card-pharma .form-label {
        margin-bottom: 8px;
        color: #34465d;
        font-size: 0.86rem;
        font-weight: 700;
    }

    .prix-search-input {
        display: flex;
        min-height: 48px;
        align-items: stretch;
        gap: 0;
        padding: 0;
        border: 1px solid #dce3eb;
        border-radius: 10px;
        background: #fbfcfe;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .prix-search-input:focus-within {
        border-color: #74aee0;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(23, 107, 192, 0.12);
    }

    .prix-search-input > i {
        display: grid;
        width: 48px;
        flex: 0 0 48px;
        place-items: center;
        border-right: 1px solid #e8edf2;
        color: #7f8ea0;
        font-size: 19px;
    }

    .prix-pharma-page .modern-card-pharma .prix-search-input input.form-control {
        min-width: 0;
        min-height: 46px;
        padding: 8px 13px;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
        color: #203653;
        font-size: 0.96rem;
        font-weight: 500;
        text-transform: uppercase;
    }

    .prix-pharma-page .modern-card-pharma .prix-search-input input.form-control:hover,
    .prix-pharma-page .modern-card-pharma .prix-search-input input.form-control:focus {
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .prix-pharma-page .modern-card-pharma .form-text {
        display: block;
        margin-top: 7px;
        color: #7a899d;
        font-size: 0.78rem;
    }

    .prix-pharma-page .modern-card-pharma .modern-btn-search {
        display: inline-flex;
        width: 100%;
        min-width: 0;
        min-height: 48px;
        padding: 0 18px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 10px;
        background: #176bc0;
        box-shadow: none;
        font-size: 0.88rem;
        font-weight: 750;
        letter-spacing: 0;
        white-space: nowrap;
    }

    .prix-pharma-page .modern-card-pharma .modern-btn-search::before {
        content: none;
    }

    .prix-pharma-page .modern-card-pharma .modern-btn-search:hover {
        background: #125aa4;
        box-shadow: 0 5px 12px rgba(23, 107, 192, 0.16);
        transform: translateY(-1px);
    }

    .prix-pharma-page .modern-card-pharma .modern-btn-search:focus-visible {
        outline: 3px solid rgba(23, 107, 192, 0.2);
        outline-offset: 3px;
    }

    .prix-results-modal .modal-content {
        overflow: hidden;
        border: 0;
        border-radius: 18px;
        box-shadow: 0 24px 70px rgba(19, 39, 64, 0.24);
    }

    .prix-results-modal .modal-header {
        gap: 16px;
        padding: 18px 22px;
        border-bottom: 1px solid #e8edf2;
        background: #fff;
    }

    .prix-results-modal__heading {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 12px;
    }

    .prix-results-modal__icon {
        display: inline-flex;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #eaf3ff;
        color: #176bc0;
        font-size: 20px;
    }

    .prix-results-modal .modal-title {
        color: #203653;
        font-size: 1rem;
        font-weight: 750;
    }

    .prix-results-modal__subtitle {
        margin: 3px 0 0;
        color: #71809a;
        font-size: 0.82rem;
    }

    .prix-results-modal .modal-body {
        max-height: min(72vh, 760px);
        overflow-y: auto;
        padding: 20px 22px;
        background: #f7f9fc;
    }

    .prix-results-modal #div_retour:empty {
        display: none;
    }

    .prix-results-modal .loading-card {
        margin: 0;
    }

    .prix-pharma-page .loading-card {
        overflow: hidden;
        border: 1px solid #e3eaf2;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(32, 54, 83, 0.07);
    }

    .prix-pharma-page .loading-text {
        color: #34465d;
        font-size: 0.94rem;
    }

    .prix-pharma-page .progress {
        height: 7px;
        background: #eaf0f6;
    }

    .prix-pharma-page .progress-bar-striped {
        background: linear-gradient(90deg, #176bc0, #16835d);
    }

    .prix-pharma-page .progress-text {
        color: #176bc0;
        font-size: 0.82rem;
    }

    .prix-pharma-page .alert-success-pharma,
    .prix-pharma-page .alert-danger-pharma {
        padding: 16px 18px;
        border: 1px solid transparent;
        border-left-width: 4px;
        border-radius: 13px;
        box-shadow: 0 6px 18px rgba(32, 54, 83, 0.05);
    }

    .prix-pharma-page .alert-success-pharma {
        border-color: #ccebdd;
        border-left-color: #16835d;
        background: #f0faf4;
        color: #13734d;
    }

    .prix-pharma-page .alert-danger-pharma {
        border-color: #f4d0cd;
        border-left-color: #c23a34;
        background: #fff5f4;
        color: #b63731;
    }

    @media (max-width: 767.98px) {
        .prix-page-heading__tag {
            display: none;
        }

        .prix-pharma-page .modern-card-pharma {
            padding: 20px;
        }
    }

    @media (max-width: 575.98px) {
        .prix-page-heading {
            align-items: flex-start;
            gap: 12px;
        }

        .prix-page-heading__icon {
            width: 46px;
            height: 46px;
            flex-basis: 46px;
            border-radius: 14px;
            font-size: 22px;
        }

        .prix-page-heading h2 {
            font-size: 1.12rem;
        }

        .prix-page-heading p {
            font-size: 0.8rem;
        }

        .prix-pharma-page .modern-card-pharma {
            padding: 17px;
        }
    }

    @container (max-width: 560px) {
        .prix-search-field {
            grid-template-columns: minmax(0, 1fr) 150px;
            column-gap: 9px;
        }

        .prix-pharma-page .modern-card-pharma .modern-btn-search {
            padding: 0 9px;
            font-size: 0.78rem;
        }

        .prix-results-modal .modal-header,
        .prix-results-modal .modal-body {
            padding-right: 16px;
            padding-left: 16px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .prix-pharma-page *,
        .prix-pharma-page *::before,
        .prix-pharma-page *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="prix-pharma-page">


        <header class="prix-page-heading">
            <span class="prix-page-heading__icon"><i class="ti ti-pill" aria-hidden="true"></i></span>
            <div>
                <h2>{{ @$bandeau }}</h2>
                <p>Consultez et comparez les prix des médicaments du catalogue.</p>
            </div>
            <span class="prix-page-heading__tag">Catalogue pharmaceutique</span>
        </header>

        <section class="modern-card-pharma prix-search-card" aria-label="Recherche de prix">
            <div class="prix-search-card__heading">
                <span class="prix-search-card__icon"><i class="ti ti-search" aria-hidden="true"></i></span>
                <div>
                    <strong>Rechercher un médicament</strong>
                    <p>Saisissez son nom commercial ou générique pour consulter ses prix.</p>
                </div>
            </div>
            <form onsubmit="event.preventDefault(); recherche_prix_produit_pharmaceutique(); return false;" aria-label="Formulaire de recherche de prix pharmaceutiques">
                <div class="prix-search-form">
                    <div class="prix-search-field">
                        <label for="medicament" class="form-label">
                            Nom du médicament
                            <span class="form-label-required">*</span>
                        </label>
                        <div class="prix-search-input">
                            <i class="ti ti-pill" aria-hidden="true"></i>
                            <input
                                class="form-control"
                                type="text"
                                id="medicament"
                                placeholder="Ex. : nom commercial ou générique"
                                autocomplete="off"
                                aria-label="Champ de recherche pour le nom du médicament"
                                aria-required="true">
                        </div>
                        <small class="form-text">Appuyez sur Entrée ou sélectionnez Rechercher.</small>
                        <div id="boutons">
                            <button type="submit" class="modern-btn-search" id="btnSearch" aria-label="Lancer la recherche de prix">
                                <i class="ti ti-search" aria-hidden="true"></i>
                                <span>Rechercher les prix</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <div class="modal fade prix-results-modal" id="prixResultsModal" tabindex="-1" aria-labelledby="prixResultsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="prix-results-modal__heading">
                            <span class="prix-results-modal__icon"><i class="ti ti-pill" aria-hidden="true"></i></span>
                            <div>
                                <h5 class="modal-title" id="prixResultsModalLabel">Résultats des prix</h5>
                                <p class="prix-results-modal__subtitle" id="prixResultsSubtitle">Résultats de la recherche pharmaceutique</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <div id="div_retour" role="region" aria-live="polite" aria-label="Résultats de recherche"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">

<script>
    $('#div_matricule').hide();
    $('#div_codpresta').hide();

    function recherche_prix_produit_pharmaceutique() {
        var medicament = $("#medicament").val();
        var btnSearch = $('#btnSearch');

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

        if ((medicament || '').replace(/\s+/g, '') == '') {
            $("#medicament").focus();
            $('html, body').animate({ scrollTop: $('#medicament').position().top - 50 }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 11pt; color: #1f2937;">Veuillez saisir le nom du médicament.</font>'
            })
            return;
        }

        var url = $("#action_prix_produit_pharmaceutique").val() || 'prix_produit_pharmaceutique';

        // Désactiver le bouton pendant la recherche
        btnSearch.prop('disabled', true);

        $('#prixResultsSubtitle').text('Recherche pour « ' + medicament + ' »');
        $('#div_retour').html(
            '<div class="loading-card">' +
                '<div class="card-body text-center" style="padding: 2rem;">' +
                    '<div class="loading-text">' +
                        '<span class="spinner"></span>' +
                        '<span>Recherche en cours...</span>' +
                    '</div>' +
                    '<div style="margin-top: 1.5rem;">' +
                        '<div class="progress">' +
                            '<div id="verify_progress_bar" class="progress-bar progress-bar-striped" role="progressbar" aria-valuemin="0" aria-valuemax="100" style="width: 0%"></div>' +
                        '</div>' +
                        '<div class="progress-text">' +
                            '<span id="verify_progress_pct">0%</span>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
            '</div>'
        );

        var resultsModalElement = document.getElementById('prixResultsModal');
        var resultsModal = bootstrap.Modal.getInstance(resultsModalElement);
        if (!resultsModal) {
            resultsModal = new bootstrap.Modal(resultsModalElement);
        }
        resultsModal.show();

        var verifyPct = 0;
        var verifyTimer = setInterval(function(){
            verifyPct = (verifyPct + 7);
            if(verifyPct >= 100){ verifyPct = 99; }
            $('#verify_progress_bar').css('width', verifyPct+'%');
            $('#verify_progress_pct').text(verifyPct+'%');
        }, 300);

        $.ajax({
            url: url,
            data: { 'medicament': medicament, _token: '{{ csrf_token() }}' },
            type: 'post',
            success: function(response) {
                clearInterval(verifyTimer);
                $('#div_retour').html(response);
                btnSearch.prop('disabled', false);
            },
            error: function(xhr) {
                clearInterval(verifyTimer);
                var isNotFound = xhr.status === 404;
                var errorTitle = isNotFound ? 'Erreur serveur (404)' : 'Erreur de recherche';
                var errorMessage = isNotFound
                    ? 'Actualisez la page et réessayez.'
                    : 'Veuillez réessayer dans quelques instants.';
                $('#div_retour').html(
                    '<div class="col-12">' +
                        '<div class="alert-danger-pharma">' +
                            '<i class="menu-icon tf-icons ti ti-alert-circle"></i>' +
                            '<div>' +
                                '<strong>' + errorTitle + '</strong>' +
                                '<p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">' + errorMessage + '</p>' +
                            '</div>' +
                        '</div>' +
                    '</div>'
                );
                btnSearch.prop('disabled', false);
            }
        });
    }

    // Permettre la recherche avec la touche Entrée
    $('#medicament').on('keypress', function(e) {
        if(e.which == 13) {
            recherche_prix_produit_pharmaceutique();
            return false;
        }
    });
</script>
