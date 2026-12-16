<style>
    .encaissements-banque {
        --banque-primary: #3457d5;
        --banque-ink: #17223b;
        color: var(--banque-ink);
    }

    .encaissements-banque .banque-entete {
        padding: 1.5rem 1.75rem;
        border: 0;
        border-radius: 1rem;
        background: linear-gradient(120deg, #263d88 0%, #4266db 58%, #6384f0 100%);
        color: #fff;
        box-shadow: 0 12px 30px rgba(45, 75, 170, .18);
    }

    .encaissements-banque .banque-entete .text-muted {
        color: rgba(255, 255, 255, .78) !important;
    }

    .encaissements-banque .banque-carte {
        border: 1px solid #e7ebf3;
        border-radius: .9rem;
        box-shadow: 0 5px 18px rgba(27, 42, 76, .05);
    }

    .encaissements-banque .banque-carte .card-body {
        padding: 1.5rem;
    }

    .encaissements-banque .banque-etape {
        display: inline-flex;
        width: 2rem;
        height: 2rem;
        align-items: center;
        justify-content: center;
        margin-right: .55rem;
        border-radius: 50%;
        background: #edf1ff;
        color: var(--banque-primary);
        font-weight: 700;
    }

    .encaissements-banque .select2-container {
        width: 100% !important;
    }

    .encaissements-banque .select2-container--default .select2-selection--single {
        min-height: 48px;
        border: 1px solid #d9dee8;
        border-radius: .5rem;
        background: #fff;
    }

    .encaissements-banque .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 46px;
        padding-left: .9rem;
        color: var(--banque-ink);
    }

    .encaissements-banque .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 46px;
        right: .45rem;
    }

    .encaissements-banque .select2-container--default.select2-container--focus .select2-selection--single,
    .encaissements-banque .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--banque-primary);
        box-shadow: 0 0 0 .2rem rgba(52, 87, 213, .12);
    }

    .encaissements-banque .banque-resultats-vide {
        padding: 2.5rem 1rem;
        border: 1px dashed #d9dee8;
        border-radius: .75rem;
        background: #fafbfe;
        text-align: center;
    }

    .encaissements-banque .banque-resultats-vide i {
        color: #9aa7bd;
    }

    .encaissements-banque .banque-action {
        min-height: 48px;
        white-space: nowrap;
    }

    .encaissements-banque .filtres-encaissements-banque {
        padding: 1rem 1.25rem;
        border: 1px solid #e7ebf3;
        border-radius: .85rem;
        background: #fff;
        box-shadow: 0 5px 18px rgba(27, 42, 76, .04);
    }

    .encaissements-banque .resultats-chargement {
        position: relative;
        min-height: 5rem;
        opacity: .55;
        pointer-events: none;
        transition: opacity .15s ease;
    }

    .encaissements-banque .resultats-indicateur-chargement {
        position: absolute;
        z-index: 2;
        top: 1rem;
        right: 1rem;
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .55rem .85rem;
        border: 1px solid #e7ebf3;
        border-radius: 2rem;
        background: #fff;
        color: #3457d5;
        font-size: .85rem;
        box-shadow: 0 4px 12px rgba(27, 42, 76, .08);
    }

    .encaissements-banque .btn-envoyer-sms-encaissement {
        min-width: 142px;
        justify-content: center;
        box-shadow: 0 3px 8px rgba(52, 87, 213, .16);
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .encaissements-banque .btn-envoyer-sms-encaissement:not(:disabled):hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(52, 87, 213, .24);
    }

    .confirmation-sms-modal[hidden] {
        display: none !important;
    }

    .confirmation-sms-modal {
        position: fixed;
        z-index: 1090;
        inset: 0;
        display: grid;
        place-items: center;
        padding: 1rem;
    }

    .confirmation-sms-modal-fond {
        position: absolute;
        inset: 0;
        background: rgba(20, 31, 58, .58);
        backdrop-filter: blur(3px);
    }

    .confirmation-sms-modal-carte {
        position: relative;
        z-index: 1;
        width: min(100%, 440px);
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, .65);
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 24px 70px rgba(20, 31, 58, .28);
        animation: apparition-confirmation-sms .18s ease-out;
    }

    .confirmation-sms-modal-entete {
        padding: 1.4rem 1.5rem 1rem;
        text-align: center;
    }

    .confirmation-sms-modal-icone {
        display: inline-grid;
        width: 3.5rem;
        height: 3.5rem;
        margin-bottom: .85rem;
        place-items: center;
        border-radius: 1.1rem;
        background: #edf1ff;
        color: #3457d5;
        font-size: 1.6rem;
    }

    .confirmation-sms-modal-entete h5 {
        margin: 0;
        color: #17223b;
        font-weight: 700;
    }

    .confirmation-sms-modal-corps {
        padding: 0 1.5rem 1.25rem;
        color: #65728a;
        text-align: center;
        line-height: 1.6;
    }

    .confirmation-sms-modal-nombre {
        display: inline-flex;
        min-width: 2rem;
        height: 2rem;
        align-items: center;
        justify-content: center;
        margin: 0 .15rem;
        padding: 0 .55rem;
        border-radius: 2rem;
        background: #edf1ff;
        color: #263d88;
        font-weight: 700;
    }

    .confirmation-sms-apercus {
        max-height: 240px;
        overflow-y: auto;
        margin-top: 1rem;
        text-align: left;
    }

    .confirmation-sms-apercu {
        padding: .8rem;
        border: 1px solid #e7ebf3;
        border-radius: .65rem;
        background: #fafbff;
        color: #17223b;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .confirmation-sms-modal-actions {
        display: flex;
        justify-content: center;
        gap: .65rem;
        padding: 1rem 1.5rem 1.35rem;
        border-top: 1px solid #edf0f5;
        background: #fafbff;
    }

    @keyframes apparition-confirmation-sms {
        from { opacity: 0; transform: translateY(8px) scale(.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .encaissements-banque .resultat-banque {
        overflow: hidden;
        border: 1px solid #e7ebf3;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 8px 24px rgba(27, 42, 76, .06);
    }

    .encaissements-banque .resultat-banque-entete {
        position: relative;
        padding: 1.35rem 1.5rem;
        border-bottom: 1px solid #edf0f5;
        background: linear-gradient(180deg, #fff 0%, #fafbff 100%);
    }

    .encaissements-banque .resultat-banque-entete::before {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 4px;
        background: linear-gradient(180deg, #4266db, #6384f0);
        content: "";
    }

    .encaissements-banque .resultat-banque-entete h5 {
        color: var(--banque-ink);
        font-weight: 700;
    }

    .encaissements-banque .resultat-banque-icone {
        display: inline-flex;
        width: 2.75rem;
        height: 2.75rem;
        flex: 0 0 2.75rem;
        align-items: center;
        justify-content: center;
        border-radius: .8rem;
        background: #edf1ff;
        color: var(--banque-primary);
        font-size: 1.35rem;
    }

    .encaissements-banque .resultat-banque-indicateur {
        display: flex;
        flex-direction: column;
        justify-content: center;
        height: 100%;
        min-height: 88px;
        padding: 1rem 1.1rem;
        border: 1px solid #e7ebf3;
        border-radius: .75rem;
        background: linear-gradient(135deg, #fff 0%, #fbfcff 100%);
        transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .encaissements-banque .resultat-banque-indicateur:hover {
        transform: translateY(-2px);
        border-color: #d5ddf5;
        box-shadow: 0 5px 14px rgba(27, 42, 76, .05);
    }

    .encaissements-banque .resultat-banque-indicateur > .small i {
        color: var(--banque-primary);
    }

    .encaissements-banque .resultat-banque-indicateur .valeur {
        display: block;
        margin-top: .2rem;
        color: var(--banque-ink);
        font-size: 1.15rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .encaissements-banque .resultat-banque-table {
        max-height: 620px;
        overflow: auto;
        border: 1px solid #e7ebf3;
        border-radius: .75rem;
    }

    .encaissements-banque .resultat-banque-table table {
        min-width: 900px;
        margin-bottom: 0;
    }

    .encaissements-banque .resultat-banque-table thead th {
        position: sticky;
        top: 0;
        z-index: 1;
        padding-top: .85rem;
        padding-bottom: .85rem;
        border-bottom: 1px solid #e7ebf3;
        background: #f5f7fc;
        color: #58647a;
        font-size: .72rem;
        letter-spacing: .04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .encaissements-banque .resultat-banque-table td {
        padding-top: .8rem;
        padding-bottom: .8rem;
        vertical-align: middle;
    }

    .encaissements-banque .resultat-banque-table tbody tr:hover {
        background: #f8faff;
    }

    .encaissements-banque .resultat-banque-table tbody tr {
        transition: background-color .15s ease;
    }

    .encaissements-banque .resultat-banque-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .encaissements-banque .resultat-banque-reference {
        color: var(--banque-primary);
        font-weight: 700;
        white-space: nowrap;
    }

    .encaissements-banque .resultat-banque-matricule {
        display: inline-block;
        padding: .25rem .5rem;
        border-radius: .4rem;
        background: #f0f2f7;
        color: #46536b;
        font-size: .8rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .encaissements-banque .resultat-banque-montant {
        display: inline-block;
        padding: .3rem .55rem;
        border-radius: .45rem;
        background: #f4f6fc;
        color: var(--banque-ink);
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .encaissements-banque .resultat-banque-operation {
        display: inline-flex;
        min-width: 2rem;
        justify-content: center;
        padding: .25rem .5rem;
        border: 1px solid #e7ebf3;
        border-radius: .4rem;
        background: #fafbfe;
        color: #58647a;
        font-size: .8rem;
        font-weight: 600;
    }

    .encaissements-banque .resultat-banque-pagination {
        padding: 1rem 1.5rem;
        border-top: 1px solid #edf0f5;
        background: #fafbfe;
    }

    .encaissements-banque .resultat-banque-pagination > span {
        font-size: .875rem;
        font-weight: 600;
    }

    .encaissements-banque .resultat-banque-pagination .page-link {
        min-width: 2.25rem;
        border-color: #e1e6ef;
        background: #fff;
        text-align: center;
    }

    .encaissements-banque .resultat-banque-pagination .page-item.active .page-link {
        border-color: var(--banque-primary);
        background: var(--banque-primary);
        color: #fff;
    }

    .encaissements-banque .resultat-banque-pagination button.page-link {
        color: var(--banque-primary);
    }

    .encaissements-banque .resultat-banque-pagination button.page-link:hover:not(:disabled) {
        background: #edf1ff;
    }

    .encaissements-banque .resultat-banque-total {
        padding: .9rem 1rem;
        border-top: 1px solid #e7ebf3;
        background: #f7f8fc;
    }

    .encaissements-banque .resultat-banque-total th {
        padding-top: .9rem;
        padding-bottom: .9rem;
        color: var(--banque-ink);
    }

    .encaissements-banque .resultat-banque-pagination .pagination {
        gap: .2rem;
    }

    .encaissements-banque .resultat-banque-pagination .page-link {
        border-radius: .45rem;
    }

    @media (max-width: 767.98px) {
        .encaissements-banque .banque-entete {
            padding: 1.2rem;
        }

        .encaissements-banque .banque-carte .card-body {
            padding: 1.15rem;
        }

        .encaissements-banque .resultat-banque-entete,
        .encaissements-banque .resultat-banque-pagination {
            padding: 1rem;
        }

        .encaissements-banque .resultat-banque-table {
            margin-right: .75rem !important;
            margin-left: .75rem !important;
        }

        .encaissements-banque .banque-action {
            white-space: normal;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y encaissements-banque">
    <div class="row mb-3">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white px-2 py-2 rounded shadow-sm mb-1">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                            <i class="ti ti-home"></i> Accueil
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="menu-icon tf-icons ti ti-building-bank"></i> {{ $bandeau }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card banque-entete mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="small text-uppercase fw-semibold mb-2">Service comptabilité</div>
                <h4 class="text-white mb-2">Consulter les encaissements</h4>
                <p class="text-muted mb-0">Filtrez les encaissements par banque et par période.</p>
            </div>
            <div class="d-none d-md-flex align-items-center justify-content-center rounded-circle"
                 style="width:64px;height:64px;background:rgba(255,255,255,.14);font-size:1.8rem;">
                <i class="ti ti-building-bank"></i>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card banque-carte mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="banque-etape">1</span>
                        <div>
                            <h5 class="mb-0">Sélection de la banque</h5>
                            <small class="text-muted">Recherchez la banque et choisissez la période des encaissements.</small>
                        </div>
                    </div>
                    <form id="form_encaissements_banque">
                        <div class="row g-3 align-items-end">
                            <div class="col-xl-4 col-lg-12">
                                <label for="codbanq_encaissements" class="form-label fw-semibold">Banque <span class="text-danger">*</span></label>
                                <select id="codbanq_encaissements" name="codbanq" class="select2 form-select" data-placeholder="Rechercher une banque…" required>
                                    <option value=""></option>
                                    @foreach($banques as $banque)
                                        <option value="{{ $banque->codbanq }}">{{ $banque->codbanq }} — {{ $banque->libbanq }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <label for="date_debut_encaissements" class="form-label fw-semibold">Date de début <span class="text-danger">*</span></label>
                                <input type="date" id="date_debut_encaissements" name="date_debut" class="form-control form-control-lg" required>
                            </div>
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <label for="date_fin_encaissements" class="form-label fw-semibold">Date de fin <span class="text-danger">*</span></label>
                                <input type="date" id="date_fin_encaissements" name="date_fin" class="form-control form-control-lg" required>
                            </div>
                            <div class="col-xl-2 col-lg-4 col-md-12 d-grid">
                                <button id="valider_encaissements_banque" type="submit" class="btn btn-primary btn-lg banque-action">
                                    <i class="ti ti-search me-1"></i> Afficher
                                </button>
                            </div>
                        </div>
                    </form>
                    <div id="erreur_encaissements_banque" class="alert alert-danger mt-3 mb-0 d-none" role="alert" aria-live="assertive"></div>
                </div>
            </div>
        </div>
    </div>

    <form id="filtres_encaissements_banque" class="filtres-encaissements-banque mb-3 d-none" aria-label="Filtres des encaissements">
        <div class="row g-3 align-items-end">
            <div class="col-lg-6">
                <label for="recherche_encaissements_banque" class="form-label fw-semibold">Recherche</label>
                <input type="search"
                       id="recherche_encaissements_banque"
                       class="form-control"
                       placeholder="Matricule, assuré, police ou n° famille">
            </div>
            <div class="col-sm-6 col-lg-3">
                <label for="etat_encaissements_banque" class="form-label fw-semibold">État</label>
                <select id="etat_encaissements_banque" class="form-select">
                    <option value="tous">Tous les états</option>
                    <option value="paye">Payé</option>
                    <option value="impaye">Impayé</option>
                </select>
            </div>
            <div class="col-sm-6 col-lg-3 d-flex gap-2">
                <button type="submit" id="appliquer_filtres_encaissements_banque" class="btn btn-primary flex-grow-1">
                    <i class="ti ti-filter me-1"></i>Filtrer
                </button>
                <button type="button" id="effacer_filtres_encaissements_banque" class="btn btn-outline-secondary" title="Effacer les filtres" aria-label="Effacer les filtres">
                    <i class="ti ti-x"></i>
                </button>
            </div>
        </div>
    </form>

    <div id="resultat_encaissements_banque" class="mt-4" aria-live="polite">
        <div class="banque-resultats-vide text-muted">
            <i class="ti ti-search mb-2" style="font-size:2rem;"></i>
            <div class="fw-semibold">Aucune banque sélectionnée</div>
            <div class="small">Sélectionnez une banque puis validez pour consulter ses encaissements.</div>
        </div>
    </div>

    <div id="confirmation_sms_groupe" class="confirmation-sms-modal" hidden>
        <div class="confirmation-sms-modal-fond" data-fermer-confirmation-sms></div>
        <section class="confirmation-sms-modal-carte"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="titre_confirmation_sms"
                 aria-describedby="texte_confirmation_sms">
            <div class="confirmation-sms-modal-entete">
                <span class="confirmation-sms-modal-icone"><i class="ti ti-message-2-share"></i></span>
                <h5 id="titre_confirmation_sms">Confirmer l’envoi</h5>
            </div>
            <div class="confirmation-sms-modal-corps">
                <p id="texte_confirmation_sms" class="mb-0">
                    Vous êtes sur le point d’envoyer un SMS à
                    <span id="nombre_destinataires_confirmation_sms" class="confirmation-sms-modal-nombre">0</span>
                    <span id="libelle_destinataires_confirmation_sms">assuré</span>.
                </p>
                <div id="apercu_messages_confirmation_sms" class="confirmation-sms-apercus"></div>
            </div>
            <div class="confirmation-sms-modal-actions">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-fermer-confirmation-sms>
                    Annuler
                </button>
                <button type="button" id="confirmer_envoi_sms_groupe" class="btn btn-primary rounded-pill px-4">
                    <i class="ti ti-send me-1"></i>Confirmer l’envoi
                </button>
            </div>
        </section>
    </div>
</div>

<script>
    (function () {
        const form = document.getElementById('form_encaissements_banque');
        const formFiltres = document.getElementById('filtres_encaissements_banque');
        const resultats = document.getElementById('resultat_encaissements_banque');
        const erreur = document.getElementById('erreur_encaissements_banque');
        const bouton = document.getElementById('valider_encaissements_banque');
        const urlRecherche = '{{ url('rechercher_encaissements_banque') }}';
        const urlImpression = '{{ url('imprimer_encaissements_banque') }}';
        const urlEnvoiSms = '{{ url('envoyer_sms_impaye_encaissement_banque') }}';
        const urlEnvoiSmsGroupe = '{{ url('envoyer_sms_groupes_impayes_encaissements_banque') }}';
        const jetonCsrf = '{{ csrf_token() }}';
        const confirmationSms = document.getElementById('confirmation_sms_groupe');
        let selectionsSmsEnAttente = [];
        let actionSmsEnAttente = null;
        let declencheurConfirmationSms = null;
        let requeteRechercheEnCours = null;

        $('#codbanq_encaissements').select2({
            placeholder: $('#codbanq_encaissements').data('placeholder'),
            allowClear: true,
            width: '100%'
        });

        async function rechercherEncaissements(page) {
            const codbanq = document.getElementById('codbanq_encaissements').value;
            const dateDebut = document.getElementById('date_debut_encaissements').value;
            const dateFin = document.getElementById('date_fin_encaissements').value;

            if (!codbanq) {
                erreur.textContent = 'Veuillez sélectionner une banque dans la liste de recherche.';
                erreur.classList.remove('d-none');
                document.getElementById('codbanq_encaissements').focus();
                return;
            }

            if (!dateDebut || !dateFin) {
                erreur.textContent = 'Veuillez renseigner les dates de début et de fin.';
                erreur.classList.remove('d-none');
                (!dateDebut ? document.getElementById('date_debut_encaissements') : document.getElementById('date_fin_encaissements')).focus();
                return;
            }

            if (dateDebut > dateFin) {
                erreur.textContent = 'La date de début doit être antérieure ou égale à la date de fin.';
                erreur.classList.remove('d-none');
                document.getElementById('date_fin_encaissements').focus();
                return;
            }

            erreur.classList.add('d-none');
            bouton.disabled = true;
            bouton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Chargement…';
            if (requeteRechercheEnCours) {
                requeteRechercheEnCours.abort();
            }
            requeteRechercheEnCours = new AbortController();
            const requeteActive = requeteRechercheEnCours;
            resultats.classList.add('resultats-chargement');
            resultats.setAttribute('aria-busy', 'true');
            let indicateurChargement = resultats.querySelector('.resultats-indicateur-chargement');
            if (!indicateurChargement) {
                indicateurChargement = document.createElement('div');
                indicateurChargement.className = 'resultats-indicateur-chargement';
                indicateurChargement.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mise à jour…';
                resultats.appendChild(indicateurChargement);
            }

            try {
                const reponse = await fetch(urlRecherche, {
                    method: 'POST',
                    signal: requeteRechercheEnCours.signal,
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                        'X-CSRF-TOKEN': jetonCsrf,
                        'Accept': 'text/html'
                    },
                    body: new URLSearchParams({
                        codbanq: codbanq,
                        date_debut: dateDebut,
                        date_fin: dateFin,
                        recherche: document.getElementById('recherche_encaissements_banque')?.value || '',
                        etat: document.getElementById('etat_encaissements_banque')?.value || 'tous',
                        page: String(page || 1)
                    })
                });

                if (!reponse.ok) {
                    let message = 'La recherche des encaissements a échoué (HTTP ' + reponse.status + ').';
                    if (reponse.status === 422) {
                        message = 'La banque sélectionnée est invalide. Veuillez en choisir une autre.';
                    }
                    throw new Error(message);
                }

                const nouveauResultat = await reponse.text();
                resultats.innerHTML = nouveauResultat;
                formFiltres.classList.remove('d-none');
            } catch (exception) {
                if (exception.name !== 'AbortError') {
                    erreur.textContent = exception.message || 'Une erreur est survenue lors de la recherche.';
                    erreur.classList.remove('d-none');
                }
            } finally {
                if (requeteRechercheEnCours !== requeteActive) {
                    return;
                }
                requeteRechercheEnCours = null;
                resultats.classList.remove('resultats-chargement');
                resultats.removeAttribute('aria-busy');
                resultats.querySelector('.resultats-indicateur-chargement')?.remove();
                bouton.disabled = false;
                bouton.innerHTML = '<i class="ti ti-search me-1"></i> Afficher';
            }
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            rechercherEncaissements(1);
        });

        formFiltres.addEventListener('submit', function (event) {
            event.preventDefault();
            rechercherEncaissements(1);
        });

        formFiltres.addEventListener('keydown', function (event) {
            if (event.target.id === 'recherche_encaissements_banque' && event.key === 'Enter') {
                event.preventDefault();
                rechercherEncaissements(1);
            }
        });

        formFiltres.addEventListener('click', function (event) {
            const boutonEffacer = event.target.closest('#effacer_filtres_encaissements_banque');
            if (!boutonEffacer) {
                return;
            }

            document.getElementById('recherche_encaissements_banque').value = '';
            document.getElementById('etat_encaissements_banque').value = 'tous';
            rechercherEncaissements(1);
        });

        resultats.addEventListener('click', function (event) {
            const boutonGroupe = event.target.closest('.btn-envoyer-sms-groupe');
            if (boutonGroupe) {
                ouvrirConfirmationSmsGroupe();
                return;
            }

            const boutonImprimer = event.target.closest('.btn-imprimer-encaissements-banque');
            if (boutonImprimer) {
                imprimerEncaissements();
                return;
            }

            const boutonPage = event.target.closest('.encaissements-banque-page');
            if (boutonPage) {
                rechercherEncaissements(boutonPage.dataset.page);
                return;
            }

            const boutonSms = event.target.closest('.btn-envoyer-sms-encaissement');
            if (boutonSms) {
                ouvrirConfirmationSmsIndividuelle(boutonSms);
            }
        });

        confirmationSms.addEventListener('click', function (event) {
            if (event.target.closest('[data-fermer-confirmation-sms]')) {
                fermerConfirmationSmsGroupe();
                return;
            }
            if (event.target.closest('#confirmer_envoi_sms_groupe')) {
                const action = actionSmsEnAttente;
                fermerConfirmationSmsGroupe();
                if (action) {
                    action();
                }
            }
        });

        document.addEventListener('keydown', function (event) {
            if (!confirmationSms.hidden && event.key === 'Escape') {
                fermerConfirmationSmsGroupe();
            }
        });

        resultats.addEventListener('change', function (event) {
            if (event.target.matches('.selectionner-tous-sms-encaissements')) {
                resultats.querySelectorAll('.selectionner-sms-encaissement:not(:disabled)').forEach(function (caseSms) {
                    caseSms.checked = event.target.checked;
                });
                actualiserSelectionSms();
                return;
            }

            if (event.target.matches('.selectionner-sms-encaissement')) {
                actualiserSelectionSms();
            }
        });

        function actualiserSelectionSms() {
            const selections = resultats.querySelectorAll('.selectionner-sms-encaissement:checked');
            const cases = resultats.querySelectorAll('.selectionner-sms-encaissement:not(:disabled)');
            const selectTout = resultats.querySelector('.selectionner-tous-sms-encaissements');
            const boutonGroupe = resultats.querySelector('.btn-envoyer-sms-groupe');
            if (!boutonGroupe) {
                return;
            }

            boutonGroupe.disabled = selections.length === 0;
            boutonGroupe.querySelector('.nombre-sms-selectionnes').textContent = String(selections.length);
            if (selectTout) {
                selectTout.checked = cases.length > 0 && selections.length === cases.length;
                selectTout.indeterminate = selections.length > 0 && selections.length < cases.length;
            }
        }

        function ouvrirConfirmationSmsGroupe() {
            selectionsSmsEnAttente = Array.from(
                resultats.querySelectorAll('.selectionner-sms-encaissement:checked')
            );
            if (!selectionsSmsEnAttente.length) {
                return;
            }

            const selectionConfirmee = selectionsSmsEnAttente.slice();
            const apercus = selectionConfirmee.map(function (caseSms) {
                const boutonSms = caseSms.closest('tr').querySelector('.btn-envoyer-sms-encaissement');
                return {
                    destinataire: boutonSms ? boutonSms.dataset.nomassure : '',
                    message: boutonSms ? creerMessageSms(boutonSms) : ''
                };
            }).filter(function (apercu) {
                return apercu.message !== '';
            });
            ouvrirConfirmationSms(apercus, function () {
                confirmerEnvoiSmsGroupe(selectionConfirmee);
            });
        }

        function ouvrirConfirmationSmsIndividuelle(boutonSms) {
            ouvrirConfirmationSms([{
                destinataire: boutonSms.dataset.nomassure,
                message: creerMessageSms(boutonSms)
            }], function () {
                envoyerSmsEncaissement(boutonSms);
            });
        }

        function ouvrirConfirmationSms(apercus, action) {
            const nombreDestinataires = apercus.length;
            document.getElementById('nombre_destinataires_confirmation_sms').textContent = String(nombreDestinataires);
            document.getElementById('libelle_destinataires_confirmation_sms').textContent =
                nombreDestinataires > 1 ? 'assurés' : 'assuré';
            const listeApercus = document.getElementById('apercu_messages_confirmation_sms');
            listeApercus.replaceChildren();
            apercus.forEach(function (apercu) {
                const carte = document.createElement('div');
                carte.className = 'confirmation-sms-apercu small mb-2';
                if (nombreDestinataires > 1 && apercu.destinataire) {
                    const destinataire = document.createElement('div');
                    destinataire.className = 'fw-semibold mb-1';
                    destinataire.textContent = apercu.destinataire;
                    carte.appendChild(destinataire);
                }
                const message = document.createElement('div');
                message.textContent = apercu.message;
                carte.appendChild(message);
                listeApercus.appendChild(carte);
            });
            actionSmsEnAttente = action;
            declencheurConfirmationSms = document.activeElement;
            confirmationSms.hidden = false;
            document.body.classList.add('overflow-hidden');
            document.getElementById('confirmer_envoi_sms_groupe').focus();
        }

        function creerMessageSms(boutonSms) {
            const mois = [
                'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
                'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'
            ];
            const date = String(boutonSms.dataset.datexe || '');
            const numeroMois = Number(date.slice(5, 7));
            if (!/^\d{4}-\d{2}-\d{2}/.test(date) || numeroMois < 1 || numeroMois > 12) {
                return '';
            }

            const nom = String(boutonSms.dataset.nomassure || '').trim();
            const sexe = Number(boutonSms.dataset.sexe);
            const civilite = sexe === 1 ? 'Monsieur' : (sexe === 2 ? 'Madame' : '');
            let salutation = 'Bonjour' + (civilite ? ' ' + civilite : '') + (nom ? ' ' + nom : '');
            if (salutation === 'Bonjour') {
                salutation = 'Bonjour Madame, Monsieur';
            }

            return salutation + ', votre prélèvement du mois de ' + mois[numeroMois - 1] +
                ' est revenu impayé. Prière joindre le 0757359519 pour plus d’informations. Merci';
        }

        function fermerConfirmationSmsGroupe() {
            confirmationSms.hidden = true;
            document.body.classList.remove('overflow-hidden');
            selectionsSmsEnAttente = [];
            actionSmsEnAttente = null;
            if (declencheurConfirmationSms && declencheurConfirmationSms.isConnected) {
                declencheurConfirmationSms.focus();
            }
            declencheurConfirmationSms = null;
        }

        async function confirmerEnvoiSmsGroupe(selectionConfirmee) {
            const casesSelectionnees = selectionConfirmee.filter(function (caseSms) {
                return caseSms.isConnected && caseSms.checked && !caseSms.disabled;
            });
            const numencais = casesSelectionnees.map(function (caseSms) {
                return caseSms.value;
            });
            const boutonGroupe = resultats.querySelector('.btn-envoyer-sms-groupe');
            if (!numencais.length || !boutonGroupe) {
                actualiserSelectionSms();
                return;
            }

            const libelleInitial = boutonGroupe.innerHTML;
            boutonGroupe.disabled = true;
            boutonGroupe.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span>Envoi en cours…';
            casesSelectionnees.forEach(function (caseSms) {
                caseSms.disabled = true;
            });

            try {
                const reponse = await fetch(urlEnvoiSmsGroupe, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': jetonCsrf
                    },
                    body: JSON.stringify({ numencais: numencais })
                });
                const payload = await reponse.json();
                if (!reponse.ok) {
                    throw new Error(payload.message || 'Impossible d’envoyer les messages sélectionnés.');
                }

                payload.results.forEach(function (resultatSms) {
                    const caseSms = casesSelectionnees.find(function (element) {
                        return element.value === resultatSms.numencais;
                    });
                    if (!caseSms) {
                        return;
                    }

                    const ligne = caseSms.closest('tr');
                    const statutSms = ligne.querySelector('.sms-encaissement-resultat');
                    if (resultatSms.success) {
                        caseSms.checked = false;
                        caseSms.disabled = true;
                        const boutonIndividuel = ligne.querySelector('.btn-envoyer-sms-encaissement');
                        if (boutonIndividuel) {
                            boutonIndividuel.disabled = true;
                            boutonIndividuel.innerHTML = '<i class="ti ti-check me-1"></i>SMS envoyé';
                            boutonIndividuel.classList.remove('btn-primary');
                            boutonIndividuel.classList.add('btn-success');
                        }
                        statutSms.textContent = resultatSms.message;
                        statutSms.classList.add('text-success');
                    } else {
                        caseSms.disabled = false;
                        statutSms.textContent = resultatSms.message;
                        statutSms.classList.add('text-danger');
                    }
                });

                const resultatGroupe = resultats.querySelector('[data-resultat-sms-groupe]');
                resultatGroupe.textContent = payload.message;
                resultatGroupe.className = 'alert ' +
                    (payload.sent === payload.total ? 'alert-success' : 'alert-warning') + ' mb-0';
            } catch (erreurEnvoi) {
                casesSelectionnees.forEach(function (caseSms) {
                    caseSms.disabled = false;
                });
                const resultatGroupe = resultats.querySelector('[data-resultat-sms-groupe]');
                resultatGroupe.textContent = erreurEnvoi.message || 'Une erreur est survenue lors de l’envoi.';
                resultatGroupe.className = 'alert alert-danger mb-0';
            } finally {
                selectionsSmsEnAttente = [];
                boutonGroupe.innerHTML = libelleInitial;
                actualiserSelectionSms();
            }
        }

        function imprimerEncaissements() {
            const parametres = new URLSearchParams({
                codbanq: document.getElementById('codbanq_encaissements').value,
                date_debut: document.getElementById('date_debut_encaissements').value,
                date_fin: document.getElementById('date_fin_encaissements').value,
                recherche: document.getElementById('recherche_encaissements_banque').value,
                etat: document.getElementById('etat_encaissements_banque').value
            });
            window.open(urlImpression + '?' + parametres.toString(), '_blank');
        }

        async function envoyerSmsEncaissement(boutonSms) {
            const resultat = boutonSms.parentElement.querySelector('.sms-encaissement-resultat');
            const libelleInitial = boutonSms.innerHTML;
            boutonSms.disabled = true;
            boutonSms.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span>Envoi…';
            resultat.textContent = '';
            resultat.classList.remove('text-success', 'text-danger');

            try {
                const reponse = await fetch(urlEnvoiSms, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': jetonCsrf
                    },
                    body: JSON.stringify({ numencais: boutonSms.dataset.numencais })
                });
                const payload = await reponse.json();
                if (!reponse.ok) {
                    throw new Error(payload.message || 'Impossible d’envoyer le SMS.');
                }

                boutonSms.innerHTML = '<i class="ti ti-check me-1"></i>SMS envoyé';
                boutonSms.classList.remove('btn-primary');
                boutonSms.classList.add('btn-success');
                resultat.textContent = payload.message || 'SMS envoyé.';
                resultat.classList.add('text-success');
                const caseSms = boutonSms.closest('tr').querySelector('.selectionner-sms-encaissement');
                if (caseSms) {
                    caseSms.checked = false;
                    caseSms.disabled = true;
                    actualiserSelectionSms();
                }
            } catch (erreurEnvoi) {
                boutonSms.disabled = false;
                boutonSms.innerHTML = libelleInitial;
                resultat.textContent = erreurEnvoi.message || 'Une erreur est survenue lors de l’envoi.';
                resultat.classList.add('text-danger');
            }
        }
    })();
</script>
