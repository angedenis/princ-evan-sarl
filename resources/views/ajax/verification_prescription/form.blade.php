<style>
    .verification-page-shell {
        --verify-red: #b32231;
        --verify-red-dark: #781a25;
        --verify-red-soft: #fff1f2;
        --verify-red-line: #f0d6d9;
        --verify-ink: #1b191a;
        --verify-muted: #6d6667;
        --verify-line: #e7e0e1;
        max-width: 1280px;
        margin: 0 auto;
        padding-top: clamp(1.25rem, 3vw, 2.25rem);
    }

    .verification-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        margin-bottom: 1.1rem;
        color: var(--verify-muted);
        font-size: 0.8rem;
    }

    .verification-breadcrumb__home {
        padding: 0;
        border: 0;
        background: transparent;
        color: var(--verify-red);
        font: inherit;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .verification-breadcrumb__home:hover {
        text-decoration: underline;
    }

    .verification-breadcrumb__home:focus-visible {
        border-radius: 3px;
        outline: 2px solid var(--verify-red);
        outline-offset: 3px;
    }

    .verification-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        margin-bottom: 1.2rem;
        padding: 1.6rem 1.8rem;
        border: 1px solid var(--verify-red-line);
        border-radius: 20px;
        background:
            radial-gradient(circle at 92% 18%, rgba(179, 34, 49, 0.1), transparent 28%),
            linear-gradient(115deg, #fff 0%, #fbf5f5 100%);
        box-shadow: 0 10px 28px rgba(32, 20, 21, 0.06);
    }

    .verification-hero__copy {
        min-width: 0;
    }

    .verification-hero__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        margin-bottom: 0.55rem;
        color: var(--verify-red-dark);
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .verification-title {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        margin: 0;
        color: var(--verify-ink);
        font-weight: 800;
        font-size: clamp(1.35rem, 2vw, 2rem);
        line-height: 1.2;
    }

    .verification-title-badge {
        display: inline-flex;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.55);
        border-radius: 14px;
        background: linear-gradient(135deg, var(--verify-red) 0%, var(--verify-red-dark) 100%);
        color: #fff;
        box-shadow: 0 9px 18px rgba(179, 34, 49, 0.2);
    }

    .verification-hero__description {
        max-width: 650px;
        margin: 0.65rem 0 0 3.35rem;
        color: #625a5b;
        font-size: 0.86rem;
        line-height: 1.55;
    }

    .verification-hero__status {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        flex: 0 0 auto;
        padding: 0.65rem 0.85rem;
        border: 1px solid var(--verify-red-line);
        border-radius: 999px;
        background: rgba(255,255,255,.78);
        color: var(--verify-red-dark);
        font-size: 0.76rem;
        font-weight: 750;
    }

    .verification-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(260px, 0.75fr);
        gap: 1.1rem;
        align-items: stretch;
    }

    .modern-card-verif,
    .verification-guide {
        min-width: 0;
        border: 1px solid var(--verify-line);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(30, 22, 23, 0.065);
    }

    .modern-card-verif {
        overflow: hidden;
    }

    .verification-card-heading {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 1.15rem 1.35rem;
        border-bottom: 1px solid var(--verify-line);
        background: linear-gradient(180deg, #fff 0%, #faf7f7 100%);
    }

    .verification-card-heading__icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border-radius: 12px;
        background: var(--verify-red-soft);
        color: var(--verify-red);
        font-size: 1.1rem;
    }

    .verification-card-heading h2 {
        margin: 0;
        color: var(--verify-ink);
        font-size: 0.98rem;
        font-weight: 800;
    }

    .verification-card-heading p {
        margin: 0.25rem 0 0;
        color: var(--verify-muted);
        font-size: 0.76rem;
    }

    .verification-form {
        width: 100%;
        padding: 1.45rem 1.35rem 1.3rem;
    }

    .verification-field {
        width: 100%;
    }

    .verification-field label {
        display: block;
        margin-bottom: 0.55rem;
        color: #302a2b;
        font-size: 0.82rem;
        font-weight: 700;
    }

    .verification-input-row {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        width: 100%;
    }

    .verification-input-control {
        display: flex;
        min-width: 0;
        flex: 1 1 auto;
        align-items: center;
        border: 1px solid #d9d0d1;
        border-radius: 12px;
        background: #fff;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .verification-input-control:focus-within {
        border-color: var(--verify-red);
        box-shadow: 0 0 0 3px rgba(179, 34, 49, 0.12);
    }

    .verification-input-control__icon {
        display: grid;
        width: 46px;
        flex: 0 0 46px;
        place-items: center;
        color: #786f70;
        font-size: 1.1rem;
    }

    .verification-field .form-control {
        flex: 1 1 auto;
        min-width: 0;
        min-height: 50px;
        border: 0;
        border-radius: 0 12px 12px 0;
        background: transparent;
        color: var(--verify-ink);
        font-size: 0.92rem;
        padding: 0.75rem 0.8rem 0.75rem 0;
        box-shadow: none;
    }

    .verification-field .form-control:focus {
        border: 0;
        box-shadow: none;
        outline: none;
        background: transparent;
    }

    .verification-help {
        display: flex;
        align-items: flex-start;
        gap: 0.4rem;
        margin-top: 0.65rem;
        color: var(--verify-muted);
        font-size: 0.75rem;
        line-height: 1.45;
    }

    .verification-help i {
        margin-top: 1px;
        color: var(--verify-red);
    }

    .verification-btn-wrap {
        flex: 0 0 190px;
        display: flex;
        align-items: center;
    }

    .modern-btn-verif {
        width: 100%;
        min-height: 50px;
        border: none;
        border-radius: 12px;
        font-weight: 800;
        font-size: 0.86rem;
        letter-spacing: 0.1px;
        background: linear-gradient(135deg, var(--verify-red) 0%, var(--verify-red-dark) 100%);
        color: #fff;
        box-shadow: 0 8px 17px rgba(179, 34, 49, 0.2);
        transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        cursor: pointer;
    }

    .modern-btn-verif:hover {
        transform: translateY(-1px);
        box-shadow: 0 11px 22px rgba(179, 34, 49, 0.27);
        filter: brightness(1.02);
    }

    .modern-btn-verif:focus-visible {
        outline: 3px solid rgba(179, 34, 49, 0.22);
        outline-offset: 3px;
    }

    .modern-btn-verif.is-loading {
        opacity: 0.85;
        cursor: wait;
        pointer-events: none;
    }

    .modern-btn-verif .btn-spinner {
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255,255,255,0.4);
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        display: none;
    }

    .modern-btn-verif.is-loading .btn-spinner {
        display: inline-block;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .verification-guide {
        padding: 1.3rem 1.35rem;
        background: linear-gradient(160deg, #fff 0%, #faf7f7 100%);
    }

    .verification-guide__heading {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        margin-bottom: 1.1rem;
    }

    .verification-guide__icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 11px;
        background: var(--verify-red-soft);
        color: var(--verify-red);
        font-size: 1.1rem;
    }

    .verification-guide h2 {
        margin: 0;
        color: var(--verify-ink);
        font-size: 0.93rem;
        font-weight: 800;
    }

    .verification-guide__step {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.78rem 0;
        border-top: 1px solid var(--verify-line);
    }

    .verification-guide__number {
        display: grid;
        width: 27px;
        height: 27px;
        flex: 0 0 27px;
        place-items: center;
        border-radius: 9px;
        background: var(--verify-red-soft);
        color: var(--verify-red-dark);
        font-size: 0.72rem;
        font-weight: 800;
    }

    .verification-guide__step strong {
        display: block;
        margin: 0.05rem 0 0.2rem;
        color: #302a2b;
        font-size: 0.78rem;
    }

    .verification-guide__step p {
        margin: 0;
        color: var(--verify-muted);
        font-size: 0.73rem;
        line-height: 1.45;
    }

    .verification-results:not(:empty) {
        margin-top: 0;
    }

    .verification-details-modal .modal-content {
        overflow: hidden;
        border: 1px solid var(--verify-red-line);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 24px 70px rgba(24, 16, 17, 0.28);
    }

    .verification-details-modal .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.1rem 1.35rem;
        border-bottom: 1px solid rgba(255,255,255,.12);
        background: linear-gradient(115deg, #1b191a 0%, #332326 62%, #781a25 100%);
        color: #fff;
    }

    .verification-details-modal__heading {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        min-width: 0;
    }

    .verification-details-modal__icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 13px;
        background: rgba(179,34,49,.28);
        color: #fff;
        font-size: 1.15rem;
    }

    .verification-details-modal .modal-title {
        margin: 0;
        color: #fff;
        font-size: 1rem;
        font-weight: 800;
    }

    .verification-details-modal__subtitle {
        margin: 0.25rem 0 0;
        color: rgba(255,255,255,.74);
        font-size: 0.76rem;
    }

    .verification-details-modal .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
        opacity: .8;
    }

    .verification-details-modal .btn-close:hover {
        opacity: 1;
    }

    .verification-details-modal .modal-body {
        max-height: min(72vh, 760px);
        overflow-y: auto;
        padding: 1.1rem;
        background: #f8f6f6;
    }

    @media (max-width: 900px) {
        .verification-layout {
            grid-template-columns: 1fr;
        }

        .verification-input-row {
            flex-direction: column;
            align-items: stretch;
        }

        .verification-btn-wrap {
            width: 100%;
            flex-basis: auto;
        }
    }

    @media (max-width: 600px) {
        .verification-hero {
            align-items: flex-start;
            padding: 1.2rem;
        }

        .verification-hero__status {
            display: none;
        }

        .verification-hero__description {
            margin-left: 0;
        }

        .verification-form {
            padding: 1.1rem;
        }

        .verification-card-heading,
        .verification-guide {
            padding: 1rem 1.1rem;
        }

        .verification-details-modal .modal-dialog {
            margin: 0.5rem;
        }

        .verification-details-modal .modal-body {
            padding: 0.75rem;
        }
    }
</style>
<main class="container-xxl flex-grow-1 container-p-y verification-page-shell">
    <nav class="verification-breadcrumb" aria-label="Fil d’Ariane">
        <button type="button" class="verification-breadcrumb__home" onclick="appelle_page('accueil')">Accueil</button>
        <i class="ti ti-chevron-right" aria-hidden="true"></i>
        <span>{{$bandeau}}</span>
    </nav>

    <section class="verification-hero" aria-labelledby="verification-page-title">
        <div class="verification-hero__copy">
            <div class="verification-hero__eyebrow">
                <i class="ti ti-shield-check" aria-hidden="true"></i>
                Contrôle des prescriptions
            </div>
            <h1 class="verification-title" id="verification-page-title">
                <span class="verification-title-badge" aria-hidden="true">
                    <i class="ti ti-search"></i>
                </span>
                Vérification de prescription
            </h1>
            <p class="verification-hero__description">
                Retrouvez les médicaments prescrits à partir du numéro inscrit sur le bon de consultation.
            </p>
        </div>
        <div class="verification-hero__status">
            <i class="ti ti-circle-check" aria-hidden="true"></i>
            Vérification sécurisée
        </div>
    </section>

    <div class="verification-layout">
        <section class="modern-card-verif" aria-labelledby="verification-search-title">
            <div class="verification-card-heading">
                <span class="verification-card-heading__icon" aria-hidden="true">
                    <i class="ti ti-file-search"></i>
                </span>
                <div>
                    <h2 id="verification-search-title">Rechercher un bon</h2>
                    <p>Indiquez sa référence pour consulter la prescription associée.</p>
                </div>
            </div>

            <form class="verification-form" onsubmit="event.preventDefault(); recherche_medicament_prescrits();">
                <div class="verification-field">
                    <label for="numbon_recherche">Numéro du bon <span class="text-danger">*</span></label>
                    <div class="verification-input-row">
                        <div class="verification-input-control">
                            <span class="verification-input-control__icon" aria-hidden="true">
                                <i class="ti ti-hash"></i>
                            </span>
                            <input
                                class="form-control"
                                type="text"
                                id="numbon_recherche"
                                autocomplete="off"
                                inputmode="numeric"
                                maxlength="50"
                                placeholder="Saisir le numéro du bon"
                                aria-required="true"
                            >
                        </div>

                        <div class="verification-btn-wrap" id="div_btn_recherche">
                            <button type="submit" class="modern-btn-verif" id="btn_recherche_prescription">
                                <i class="ti ti-search" aria-hidden="true"></i>
                                <span>Rechercher</span>
                                <span class="btn-spinner" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>
                    <div class="verification-help">
                        <i class="ti ti-info-circle" aria-hidden="true"></i>
                        <span>Saisissez le numéro figurant sur le bon de consultation.</span>
                    </div>
                </div>
            </form>
        </section>

        <aside class="verification-guide" aria-labelledby="verification-guide-title">
            <div class="verification-guide__heading">
                <span class="verification-guide__icon" aria-hidden="true">
                    <i class="ti ti-list-check"></i>
                </span>
                <h2 id="verification-guide-title">Comment procéder ?</h2>
            </div>
            <div class="verification-guide__step">
                <span class="verification-guide__number">1</span>
                <div>
                    <strong>Repérez le numéro</strong>
                    <p>Utilisez la référence indiquée sur le bon de consultation.</p>
                </div>
            </div>
            <div class="verification-guide__step">
                <span class="verification-guide__number">2</span>
                <div>
                    <strong>Lancez la recherche</strong>
                    <p>Les informations de prescription s’afficheront sous le formulaire.</p>
                </div>
            </div>
        </aside>
    </div>

    <div class="modal fade verification-details-modal" id="prescriptionDetailsModal" tabindex="-1" aria-labelledby="prescriptionDetailsModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="verification-details-modal__heading">
                        <span class="verification-details-modal__icon" aria-hidden="true">
                            <i class="ti ti-prescription" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 class="modal-title" id="prescriptionDetailsModalTitle">Résultat de la vérification</h2>
                            <p class="verification-details-modal__subtitle">Détails de la prescription associée au bon.</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div id="div_retour" class="verification-results" aria-live="polite"></div>
                </div>
            </div>
        </div>
    </div>
</main>
<input type="hidden" id="action_recherche_prescription" value="{{('recherche_prescription')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $("#numbon_recherche").focus();
    function recherche_medicament_prescrits()
    {
        var numbon_recherche = $("#numbon_recherche").val();
        var $btn = $("#btn_recherche_prescription");
        var setLoading = function(isLoading) {
            if (isLoading) {
                $btn.addClass('is-loading').prop('disabled', true);
            } else {
                $btn.removeClass('is-loading').prop('disabled', false);
            }
        };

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

        if (numbon_recherche.replace(/\s+/g, '') == '')
        {
            $("#numbon_recherche").focus();
            Toast.fire({
                icon: 'error',
                title: 'Veuillez saisir le numéro du bon.'
            })
            return;
        }

        $("#div_rechercher_valeur").hide(150);
        $("#div_retour").html('');
        setLoading(true);

        $.ajax({
            url: $("#action_recherche_prescription").val(),
            data: { 'numbon_recherche': numbon_recherche },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $("#div_rechercher_valeur").show(150);
                setLoading(false);
                var modalElement = document.getElementById('prescriptionDetailsModal');
                var detailsModal = bootstrap.Modal.getInstance(modalElement);
                if (!detailsModal) {
                    detailsModal = new bootstrap.Modal(modalElement);
                }
                detailsModal.show();
            },
            statusCode: {
                404: function() {
                    setLoading(false);
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                setLoading(false);
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }
</script>
