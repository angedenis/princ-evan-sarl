@php
    use App\Models\All_model; $all_model = new All_model();
    $i = 0;

    $donnees_taux = $all_model->get_garantieproduit_infos($infos_adherent_principal->codprod, 'CONS');
    if(count($donnees_taux) > 0){$taux = $donnees_taux[0]->tauxpol;}else{$taux = 0;}

    # VERIFICATION DU PLAFOND SD ATTEINT
    $annee = date('Y');
    $donnees_plafond_dent = $all_model->check_plafond_dentaire($infos_assure->codprod);
    if(count($donnees_plafond_dent) > 0){$plafond_dentaire = $donnees_plafond_dent[0]->plafond;}else{$plafond_dentaire = 0;}

    $donnees_conso_dent = $all_model->check_conso_dentaire($infos_assure->matricule, $annee);
    if(count($donnees_conso_dent) > 0){$conso_dentaire = $donnees_conso_dent[0]->conso_dentaire;}else{$conso_dentaire = 0;}
@endphp


<style>
.direct-modern {
    --red: #d71920;
    --red-dark: #a90f16;
    --red-deep: #702b33;
    --red-soft: #fff1f1;
    --ink: #262224;
    --muted: #746a69;
    --line: #e8dfdd;
    --canvas: #f6f7f8;
    --surface: #ffffff;
    --success: #16834a;
    --warning: #c98212;
    --danger: #c62828;
    --radius: 18px;
    --shadow: 0 8px 24px rgba(32,38,48,.045);
    background: var(--canvas);
    color: var(--ink);
    font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;
}

.direct-modern .modern-topbar {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 1.15rem;
    padding: 1.45rem 1.65rem;
    border: 0;
    border-radius: 18px;
    background: linear-gradient(115deg,#252932 0%,#3b292d 62%,#751d23 100%);
    box-shadow: 0 14px 32px rgba(106,20,26,.16);
    color: #fff;
}

.direct-modern .modern-topbar::after {
    position: absolute;
    z-index: -1;
    top: -105px;
    right: 20%;
    width: 230px;
    height: 230px;
    border: 1px solid rgba(255,255,255,.13);
    border-radius: 50%;
    box-shadow: 0 0 0 22px rgba(255,255,255,.035),0 0 0 48px rgba(255,255,255,.025);
    content: "";
    pointer-events: none;
}

.direct-modern .modern-topbar > * {
    position: relative;
    z-index: 1;
}

.direct-modern .modern-topbar__eyebrow {
    display: block;
    margin-bottom: .35rem;
    color: #ffd5d7;
    font-size: .68rem;
    font-weight: 800;
    letter-spacing: .12em;
    text-transform: uppercase;
}

.direct-modern .modern-topbar h1 {
    margin: 0;
    color: #fff;
    font-size: clamp(1.35rem,2.5vw,1.8rem);
    font-weight: 780;
}

.direct-modern .modern-topbar__provider {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    max-width: 360px;
    padding: .65rem .9rem;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 10px;
    background: rgba(255,255,255,.12);
    color: #fff;
    font-size: .78rem;
    font-weight: 750;
}

.direct-modern #div_envoi_sms_demande_traitee {
    display: grid;
    grid-template-columns: minmax(0,2fr) minmax(280px,1fr);
    gap: 18px;
    margin: 0;
    --bs-gutter-x: 0;
    --bs-gutter-y: 0;
}

.direct-modern #div_envoi_sms_demande_traitee > .col-xl-8,
.direct-modern #div_envoi_sms_demande_traitee > .col-xl-4 {
    width: 100%;
    max-width: none;
    padding: 0;
}

.direct-modern #div_envoi_sms_demande_traitee > .col-xl-4 {
    display: grid;
    align-content: start;
    gap: 16px;
}

.direct-modern #div_envoi_sms_demande_traitee > .col-xl-8 {
    min-width: 0;
}

.direct-modern .main-work-card,
.direct-modern .patient-banner,
.direct-modern .coverage-card {
    border: 1px solid var(--line);
    border-radius: var(--radius);
    background: var(--surface);
    box-shadow: var(--shadow);
}

.direct-modern .main-work-card {
    overflow: visible;
    padding: clamp(18px,2.4vw,28px);
    counter-reset: direct-form-step;
}

.direct-modern .main-work-card > .card-header {
    display: flex;
    min-height: 54px;
    align-items: center;
    justify-content: space-between;
    margin: 0 0 1.1rem;
    padding: 0 0 .85rem;
    border: 0;
    border-bottom: 1px solid var(--line);
    background: transparent;
}

.direct-modern .main-work-card > .card-header::after {
    content: "FORMULAIRE DE TRAITEMENT";
    color: var(--red);
    font-size: .65rem;
    font-weight: 850;
    letter-spacing: .09em;
}

.direct-modern .main-work-card .page-title-badge {
    color: var(--ink);
    font-size: .88rem;
    font-weight: 780;
}

.direct-modern .patient-banner {
    display: block;
    overflow: hidden;
    margin-bottom: 0;
}

.direct-modern .patient-banner .card-body {
    display: block;
    padding: 0;
}

.direct-modern .patient-banner .customer-avatar-section {
    padding: 1.2rem;
    border-bottom: 1px solid #f0d7d8;
    background: linear-gradient(145deg,#fff7f7,#ffeded);
}

.direct-modern .patient-banner .customer-avatar-section > div {
    display: grid;
    grid-template-columns: 68px minmax(0,1fr);
    align-items: center;
    gap: .9rem;
}

.direct-modern .patient-banner .patient-photo {
    flex-basis: 68px;
    width: 68px;
    height: 68px;
    margin: 0 !important;
    border: 3px solid #fff;
    border-radius: 50%;
    background: #ffe2e3;
    box-shadow: 0 4px 12px rgba(169,15,22,.12);
    object-fit: cover;
}

.direct-modern .patient-banner .customer-info {
    min-width: 0;
    text-align: left !important;
}

.direct-modern .patient-banner .customer-info h4 {
    margin: 0;
    color: #292d35;
    font-size: .9rem;
    line-height: 1.55;
}

.direct-modern .patient-banner .customer-info h4 span {
    color: var(--red-dark) !important;
    font-size: .72rem;
    letter-spacing: .05em;
}

.direct-modern .patient-banner .info-container {
    display: block;
    padding: 1rem 1.15rem;
}

.direct-modern .patient-banner .info-container small {
    padding-top: 0 !important;
    border-top: 0 !important;
    color: var(--red-dark) !important;
    font-size: .66rem;
    font-weight: 800 !important;
    letter-spacing: .1em;
}

.direct-modern .patient-banner .info-container li {
    margin-bottom: .7rem !important;
    color: var(--muted);
    font-size: .75rem;
}

.direct-modern .patient-banner .info-container li:last-child {
    margin-bottom: 0 !important;
}

.direct-modern .patient-banner .info-container li .row {
    align-items: baseline;
    row-gap: .2rem;
}

.direct-modern .patient-banner .info-container li strong {
    color: #303844;
}

.direct-modern .coverage-card {
    margin: 0;
}

.direct-modern .coverage-card .info-container {
    padding: 1rem 1.15rem;
}

.direct-modern .coverage-card .row.card-header {
    display: grid;
    grid-template-columns: minmax(88px,.7fr) minmax(0,1.3fr);
    gap: .55rem .75rem;
    margin: 0;
    padding: 0;
}

.direct-modern .coverage-card [class*="col-md-4"],
.direct-modern .coverage-card [class*="col-md-8"] {
    width: auto;
    max-width: none;
}

.direct-modern .coverage-card .badge.bg-label-primary {
    display: block;
    min-height: 34px;
    padding: .45rem .6rem;
    border: 1px solid var(--line);
    border-radius: 9px;
    background: #fff !important;
    color: var(--ink) !important;
    font-size: .72rem;
    line-height: 1.5;
    white-space: normal;
}

.direct-modern .coverage-card [class*="col-md-4"] {
    color: var(--muted);
    font-size: .68rem;
    font-weight: 800;
    text-transform: uppercase;
    align-self: center;
}

.direct-modern .direct-guide {
    padding: 1.25rem 1.3rem;
    border: 1px solid #f0d4d5;
    border-radius: var(--radius);
    background: linear-gradient(145deg,#fffafa,#fff 68%);
    box-shadow: var(--shadow);
}

.direct-modern .direct-guide__heading {
    display: flex;
    align-items: center;
    gap: .75rem;
    margin-bottom: 1.1rem;
}

.direct-modern .direct-guide__icon {
    display: grid;
    flex: 0 0 42px;
    width: 42px;
    height: 42px;
    place-items: center;
    border-radius: 12px;
    background: #ffe8e9;
    color: var(--red);
    font-size: 1.2rem;
}

.direct-modern .direct-guide__eyebrow {
    display: block;
    margin-bottom: .2rem;
    color: var(--red-dark);
    font-size: .65rem;
    font-weight: 800;
    letter-spacing: .12em;
    text-transform: uppercase;
}

.direct-modern .direct-guide__title {
    margin: 0;
    color: #292d35;
    font-size: .95rem;
    font-weight: 800;
}

.direct-modern .direct-guide__steps {
    display: grid;
    gap: 0;
    margin: 0;
    padding: 0;
    list-style: none;
}

.direct-modern .direct-guide__step {
    position: relative;
    display: grid;
    grid-template-columns: 29px minmax(0,1fr);
    gap: .65rem;
    padding-bottom: .9rem;
}

.direct-modern .direct-guide__step:last-child {
    padding-bottom: 0;
}

.direct-modern .direct-guide__step:not(:last-child)::after {
    position: absolute;
    top: 30px;
    bottom: 2px;
    left: 14px;
    width: 1px;
    background: #f0d4d5;
    content: "";
}

.direct-modern .direct-guide__number {
    position: relative;
    z-index: 1;
    display: grid;
    width: 29px;
    height: 29px;
    place-items: center;
    border: 1px solid #f0c5c7;
    border-radius: 50%;
    background: #fff;
    color: var(--red-dark);
    font-size: .68rem;
    font-weight: 800;
}

.direct-modern .direct-guide__step strong {
    display: block;
    margin: .1rem 0 .2rem;
    color: #303844;
    font-size: .77rem;
}

.direct-modern .direct-guide__step p {
    margin: 0;
    color: var(--muted);
    font-size: .72rem;
    line-height: 1.5;
}

.direct-modern .direct-guide__note {
    display: flex;
    align-items: flex-start;
    gap: .45rem;
    margin: 1rem 0 0;
    padding: .65rem .7rem;
    border-radius: 10px;
    background: #fff0f0;
    color: #842d32;
    font-size: .72rem;
    line-height: 1.5;
}

.direct-modern .direct-guide__note i {
    flex: 0 0 auto;
    margin-top: .08rem;
    color: var(--red);
}

.direct-modern .main-work-card .section-card.allow-overflow,
.direct-modern .main-work-card .section-card {
    margin: 0 0 1rem;
    border: 1px solid var(--line) !important;
    border-left: 3px solid var(--red) !important;
    border-radius: 12px !important;
    background: #fff !important;
    box-shadow: none !important;
}

.direct-modern .main-work-card .section-card.allow-overflow {
    margin-top: 0;
}

.direct-modern .main-work-card .section-card > .row.card-header,
.direct-modern .main-work-card .section-card .row.card-header {
    margin: 0;
    padding: 1rem;
    row-gap: .7rem;
}

.direct-modern .main-work-card .divider,
.direct-modern .main-work-card .divider-dashed {
    margin: 1.5rem 0 .8rem;
    border: 0;
}

.direct-modern .main-work-card .divider-text {
    display: flex;
    align-items: center;
    gap: .65rem;
    width: 100%;
    padding: .7rem .8rem;
    border: 1px solid #f1d8d9;
    border-radius: 12px;
    background: #fff8f8;
    color: #303844;
    font-size: .82rem !important;
    counter-increment: direct-form-step;
}

.direct-modern .main-work-card .divider-text::before {
    display: grid;
    flex: 0 0 30px;
    width: 30px;
    height: 30px;
    place-items: center;
    border-radius: 50%;
    background: linear-gradient(135deg,#d71920,#a90f16);
    box-shadow: 0 4px 10px rgba(169,15,22,.15);
    color: #fff;
    content: counter(direct-form-step,decimal-leading-zero);
    font-size: .68rem;
    font-weight: 850;
}

.direct-modern .form-control,
.direct-modern .form-select {
    min-height: 42px;
    border: 1px solid #dfe3e9;
    border-radius: 11px;
    background: #fff;
    box-shadow: none;
    color: var(--ink);
}

.direct-modern .form-control:focus,
.direct-modern .form-select:focus {
    border-color: var(--red);
    box-shadow: 0 0 0 3px rgba(215,25,32,.1);
}

.direct-modern .form-label,
.direct-modern .col-form-label {
    color: #303844;
    font-size: .76rem;
}

.direct-modern .history-check-field {
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
}

.direct-modern .history-check-btn {
    display: inline-flex;
    width: 100%;
    min-height: 42px;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    padding: .6rem .8rem;
    border: 1px solid #d71920;
    border-radius: 10px;
    background: linear-gradient(135deg,#d71920,#a90f16);
    box-shadow: 0 5px 13px rgba(169,15,22,.14);
    color: #fff;
    font-size: .78rem;
    font-weight: 800;
    line-height: 1.3;
    transition: background .2s ease, box-shadow .2s ease, transform .2s ease;
}

.direct-modern .history-check-btn:hover {
    transform: translateY(-1px);
    border-color: #8f0d13;
    background: linear-gradient(135deg,#bd111a,#8f0d13);
    box-shadow: 0 7px 17px rgba(169,15,22,.2);
    color: #fff;
}

.direct-modern .history-check-btn:focus-visible {
    outline: 3px solid rgba(215,25,32,.22);
    outline-offset: 2px;
}

.direct-modern .history-check-btn i {
    font-size: 1rem;
}

.direct-modern .switch {
    width: 100%;
}

.direct-modern .switch-label {
    color: var(--ink);
}

.direct-modern .switch-input:checked ~ .switch-toggle-slider {
    background: var(--red);
}

.direct-modern #montant_soin,
.direct-modern #montant_rembourse,
.direct-modern #ticket_moderateur,
.direct-modern #montant_chambre,
.direct-modern #montant_ami,
.direct-modern #nombre_seance,
.direct-modern #prix_seance,
.direct-modern #nombre_jour {
    color: var(--danger) !important;
    font-size: 1rem !important;
    font-weight: 800 !important;
}

.direct-modern #span_bouton_valider_demande_hospit_matern {
    margin: 1rem 0 0;
    padding: 0;
    border: 0;
    background: transparent;
    box-shadow: none;
    text-align: right;
}

.direct-modern #span_bouton_valider_demande_hospit_matern .btn-primary {
    min-height: 46px;
    padding: .75rem 1.2rem;
    border: 0;
    border-radius: 10px;
    background: linear-gradient(135deg,#d71920,#a90f16);
    box-shadow: 0 6px 16px rgba(169,15,22,.15);
    color: #fff;
    font-weight: 800;
}

.direct-modern #span_bouton_valider_demande_hospit_matern .btn-primary:hover {
    background: linear-gradient(135deg,#bd111a,#8f0d13);
    box-shadow: 0 8px 18px rgba(169,15,22,.2);
}

.direct-dental-modal {
    --dental-red: #d71920;
    --dental-red-dark: #a90f16;
    --dental-ink: #292d35;
    --dental-muted: #747d89;
    --dental-line: #eceef1;
    --dental-soft: #fff5f5;
}

.direct-dental-modal .direct-dental-dialog {
    max-width: 540px;
}

.direct-dental-modal .modal-content {
    overflow: hidden;
    padding: 1.65rem;
    border: 1px solid #f0d4d5;
    border-radius: 20px;
    background: #fff;
    box-shadow: 0 22px 60px rgba(32,38,48,.2);
}

.direct-dental-modal .dental-heading {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.direct-dental-modal .dental-heading-icon {
    display: grid;
    flex: 0 0 48px;
    width: 48px;
    height: 48px;
    place-items: center;
    border-radius: 14px;
    background: #ffe8e9;
    color: var(--dental-red);
    font-size: 1.45rem;
}

.direct-dental-modal .dental-heading-copy {
    min-width: 0;
}

.direct-dental-modal .dental-eyebrow {
    display: block;
    margin: 0 0 .25rem;
    color: var(--dental-red-dark);
    font-size: .66rem;
    font-weight: 800;
    letter-spacing: .12em;
    text-transform: uppercase;
}

.direct-dental-modal .dental-title {
    margin: 0;
    color: var(--dental-ink);
    font-size: 1.18rem;
    font-weight: 800;
    line-height: 1.3;
}

.direct-dental-modal .dental-intro {
    margin: .4rem 0 0;
    color: var(--dental-muted);
    font-size: .82rem;
    line-height: 1.55;
}

.direct-dental-modal .dental-stats {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: .75rem;
}

.direct-dental-modal .dental-stat {
    min-width: 0;
    min-height: 142px;
    margin: 0;
    padding: 1rem;
    border: 1px solid var(--dental-line);
    border-radius: 14px;
    background: #fbfbfc;
}

.direct-dental-modal .dental-stat--consumption {
    border-color: #f0d4d5;
    background: linear-gradient(145deg,#fff7f7,#fff);
}

.direct-dental-modal .dental-stat-icon {
    display: grid;
    width: 34px;
    height: 34px;
    margin-bottom: .8rem;
    place-items: center;
    border-radius: 10px;
    background: #fff0f0;
    color: var(--dental-red);
    font-size: 1rem;
}

.direct-dental-modal .dental-stat-label {
    display: block;
    color: var(--dental-muted);
    font-size: .7rem;
    font-weight: 750;
    line-height: 1.4;
    text-transform: uppercase;
}

.direct-dental-modal .dental-stat-value {
    display: block;
    margin-top: .35rem;
    color: var(--dental-red-dark);
    font-size: clamp(1.05rem,3vw,1.35rem);
    font-weight: 850;
    line-height: 1.2;
    overflow-wrap: anywhere;
}

.direct-dental-modal .dental-stat-caption {
    display: block;
    margin-top: .35rem;
    color: var(--dental-muted);
    font-size: .7rem;
    line-height: 1.4;
}

.direct-dental-modal .dental-note {
    display: flex;
    align-items: flex-start;
    gap: .55rem;
    margin: 1rem 0 1.1rem;
    padding: .75rem .85rem;
    border-radius: 11px;
    background: var(--dental-soft);
    color: #842d32;
    font-size: .75rem;
    line-height: 1.5;
}

.direct-dental-modal .dental-note i {
    flex: 0 0 auto;
    margin-top: .08rem;
    color: var(--dental-red);
}

.direct-dental-modal .dental-continue {
    display: inline-flex;
    width: 100%;
    min-height: 48px;
    align-items: center;
    justify-content: center;
    gap: .55rem;
    border: 0;
    border-radius: 11px;
    background: linear-gradient(135deg,#d71920,#a90f16);
    box-shadow: 0 6px 16px rgba(169,15,22,.15);
    color: #fff;
    font-size: .84rem;
    font-weight: 800;
    transition: background .2s ease, box-shadow .2s ease, transform .2s ease;
}

.direct-dental-modal .dental-continue:hover {
    transform: translateY(-1px);
    background: linear-gradient(135deg,#bd111a,#8f0d13);
    box-shadow: 0 8px 18px rgba(169,15,22,.2);
}

.direct-dental-modal .dental-continue:focus-visible {
    outline: 3px solid rgba(215,25,32,.25);
    outline-offset: 3px;
}

@media (max-width: 575.98px) {
    .direct-dental-modal .modal-content {
        padding: 1.15rem;
    }

    .direct-dental-modal .dental-stats {
        grid-template-columns: minmax(0,1fr);
    }

    .direct-dental-modal .dental-stat {
        min-height: 0;
    }
}

@media (max-width: 991.98px) {
    .direct-modern #div_envoi_sms_demande_traitee {
        grid-template-columns: minmax(0,1fr);
    }

    .direct-modern #div_envoi_sms_demande_traitee > .col-xl-4 {
        grid-row: 1;
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .direct-modern .patient-banner {
        grid-column: 1 / -1;
    }

    .direct-modern #div_envoi_sms_demande_traitee > .col-xl-8 {
        grid-row: 2;
    }

    .direct-modern .coverage-card .row.card-header {
        grid-template-columns: minmax(88px,.7fr) minmax(0,1.3fr);
    }
}

@media (max-width: 767.98px) {
    .direct-modern .modern-topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .direct-modern .patient-banner .customer-avatar-section > div {
        grid-template-columns: 60px minmax(0,1fr);
    }

    .direct-modern .patient-banner .patient-photo {
        width: 60px;
        height: 60px;
    }

    .direct-modern #div_envoi_sms_demande_traitee > .col-xl-4 {
        grid-template-columns: minmax(0,1fr);
    }

    .direct-modern .main-work-card > .card-header::after {
        display: none;
    }

    .direct-modern #span_bouton_valider_demande_hospit_matern {
        text-align: center;
    }

    .direct-modern .main-work-card {
        padding: 16px;
    }
}
</style>
<div class="container-xxl flex-grow-1 container-p-y direct-modern">
    <header class="modern-topbar">
        <div>
            <span class="modern-topbar__eyebrow">Traitement direct</span>
            <h1>Hospitalisation, maternité & soins dentaires</h1>
        </div>
        <span class="modern-topbar__provider">
            <i class="ti ti-building-hospital"></i>
            {{$infos_presta->nompresta}}
        </span>
    </header>
    <div id="div_envoi_sms_demande_traitee" class="row">
        <!-- Customer Content -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-1 order-md-0">
            <div class="col-xl-12">
                <div class="card mb-4 section-card main-work-card">
                    <h5 class="card-header">
                        <center>
                            <span class="page-title-badge">
                                {{$infos_presta->nompresta}}
                            </span>
                        </center>
                    </h5>
                    <div class="divider divider-dashed">
                        <div class="divider-text">
                            <strong>
                                Contact du patient et prestataire *
                            </strong>
                        </div>
                    </div>
                    <div class="section-card allow-overflow">
                        <div class="row card-header">
                            <label for="contact_patient" class="form-check col-md-4 col-form-label"><strong>Contact du patient * :</strong></label>
                            <div class="col-md-8">
                                <input autocomplete="off" class="form-control" type="text" id="contact_patient" placeholder="Saisir le contact du patient">
                            </div>
                            <label for="codpresta" class="form-check col-md-4 col-form-label"><strong>Sélectionnez le prestataire * :</strong></label>
                            <div class="col-md-8">
                                <select onchange="verification_opticien();" id="codpresta" class="select2 form-select form-select-lg select2-hidden-accessible" data-select2-id="codpresta" tabindex="-1" aria-hidden="true">
                                    <option value="0">Aucun prestataire sélectionné</option>
                                    @foreach($prestataires as $value)
                                    <option value="{{$value->codpresta}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <label for="agence" class="form-check col-md-4 col-form-label select_agence"><strong>Sélectionnez l'agence * :</strong></label>
                            <div class="col-md-8 select_agence">
                                <select onchange="recherche_plafond();" id="agence" class="select2 form-select form-select-lg select2-hidden-accessible" data-select2-id="agence" tabindex="-1" aria-hidden="true"></select>
                            </div>
                        </div>
                        <div class="row mb-2" id="retour_affiche_plafond"></div>
                    </div>
                    <div class="divider divider-dashed">
                        <div class="divider-text" style="font-size: 14pt;">
                            <strong>
                                Cochez la nature de la prise en charge *
                            </strong>
                        </div>
                    </div>
                    <div class="section-card">
                        <div class="row card-header">
                            @foreach($nature_prise_charge as $value)
                            <div class="form-check col-md-4 col-form-label">
                                <label for="{{$value->id}}" class="switch">
                                    <input onclick="verifie_droit_type_prise_en_charge('{{$infos_assure->matricule}}', '{{$value->radical}}', '{{$value->id}}');" type="radio" class="switch-input nature_prise_en_charge" name="nature_prise_en_charge" id="{{$value->id}}" value="{{$value->id}}|{{$value->radical}}|{{$value->natpch}}">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>{{$value->libelle}}</strong></span>
                                </label>
                            </div>
                            @endforeach

                            <div class="form-check col-md-4 col-form-label">
                                <label for="optique" class="switch">
                                    <input onclick="verifie_droit_type_prise_en_charge('{{$infos_assure->matricule}}', 'OP', 'optique');" type="radio" class="switch-input nature_prise_en_charge" name="nature_prise_en_charge" id="optique" value="optique|OP|3">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>Optique</strong></span>
                                </label>
                            </div>
                            <div class="form-check col-md-4 col-form-label">
                                <label for="soins_dentaires" class="switch">
                                    <input onclick="verifie_droit_type_prise_en_charge('{{$infos_assure->matricule}}', 'SD', 'soins dentaires');" type="radio" class="switch-input nature_prise_en_charge" name="nature_prise_en_charge" id="soins_dentaires" value="soins_dentaires|SD|8">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label"><strong>Soins dentaires</strong></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="affiche_pour_hospitalisation">
                        <div class="divider divider-dashed">
                            <div class="divider-text" style="font-size: 14pt;">
                                <strong>
                                    Cochez le type de prise en charge *
                                </strong>
                            </div>
                        </div>
                        <div class="section-card">
                            <div class="row card-header">
                                @foreach($type_prise_charge as $value)
                                <div class="form-check col-md-4 col-form-label">
                                    <label for="{{$value->id}}" class="switch">
                                        <input type="radio" class="switch-input type_prise_en_charge" name="type_prise_en_charge" id="{{$value->id}}" value="{{$value->id}}">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>{{$value->libelle}}</strong></span>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="divider divider-dashed">
                        <div class="divider divider-dashed">
                            <div class="divider-text" style="font-size: 14pt;">
                                <strong>
                                    Vérification de l'historique du patient *
                                </strong>
                            </div>
                        </div>
                    </div>
                    <div class="section-card">
                        <div class="row card-header">
                            <div class="fw-medium col-md-4">
                                <label for="date_debut" class="form-label col-form-label"><strong>Date de début * :</strong></label>
                                <input autocomplete="off" class="form-control form-control-sm" type="date" id="date_debut">
                            </div>
                            <div class="fw-medium col-md-4">
                                <label for="date_fin" class="form-label col-form-label"><strong>Date de fin * :</strong></label>
                                <input autocomplete="off" class="form-control form-control-sm" type="date" id="date_fin" value="{{date('Y-m-d')}}">
                            </div>
                            <div class="fw-medium col-md-4 history-check-field">
                                <button onclick="verifier_historique('hospit_maternite', '{{$infos_assure->matricule}}');" type="button" class="btn history-check-btn" data-bs-toggle="modal" data-bs-target="#exLargeModal">
                                    <i class="ti ti-history" aria-hidden="true"></i>
                                    <span>Vérifier l’historique</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="affiche_pour_soins_infirmiers affiche_pour_hospitalisation">
                        <div class="divider divider-dashed">
                            <div class="divider-text" style="font-size: 14pt;">
                                <strong>
                                    Dates & nombre de jours
                                </strong>
                            </div>
                        </div>
                        <div class="section-card">
                            <div class="row card-header">
                                <div class="fw-medium col-md-3 affiche_pour_hospitalisation affiche_pour_autres">
                                    <label for="nombre_jour" class="form-label col-form-label"><strong>Nombre de jour :</strong></label>
                                    <input autocomplete="off" oninput="calcul_date_sortie();" style="color: red; font-weight: bold;" class="form-control" type="number" id="nombre_jour" value="0">
                                </div>
                                <div class="fw-medium col-md-3 affiche_pour_hospitalisation affiche_pour_autres">
                                    <label for="debut_sejour" class="form-label col-form-label"><strong>Début de séjour :</strong></label>
                                    <input autocomplete="off" oninput="calcul_date_sortie();" style="font-weight: bold;" class="form-control" type="date" id="debut_sejour" value="">
                                </div>
                                <div class="fw-medium col-md-3 affiche_pour_hospitalisation affiche_pour_autres">
                                    <label for="fin_sejour" class="form-label col-form-label"><strong>Fin de séjour :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="fin_sejour" value="">
                                </div>
                                <div class="fw-medium col-md-3 affiche_pour_hospitalisation">
                                    <label for="date_prolongation" class="form-label col-form-label"><strong>Date de prolongation :</strong></label>
                                    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_prolongation" value="">
                                </div>
                                <div class="fw-medium col-md-6 affiche_pour_hospitalisation affiche_pour_autres affiche_pour_soins_infirmiers">
                                    <label for="motif_hospitalisation" class="form-label col-form-label"><strong>Motif :</strong></label>
                                    <textarea autocomplete="off" style="text-align: left; font-weight: bold;" class="form-control" id="motif_hospitalisation" rows="4" placeholder="Renseignez le motif ici"></textarea>
                                </div>
                                <div class="fw-medium col-md-6 affiche_pour_hospitalisation affiche_pour_autres affiche_pour_soins_infirmiers">
                                    <label for="observation" class="form-label col-form-label"><strong>Observations :</strong></label>
                                    <textarea autocomplete="off" class="form-control" id="observation" rows="4" placeholder="Renseignez l'observation ici (facultatif)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="divider divider-dashed">
                        <div class="divider-text" style="font-size: 14pt;">
                            <strong>
                                Tarification
                            </strong>
                        </div>
                    </div>

                    <div class="section-card">
                        <div class="row card-header">
                            <div class="row card-header" id="div_retour_garantie">

                            </div>

                            <div class="col-md-2 affiche_pour_hospitalisation"><strong>Chambre</strong></div>
                            <div style="margin-bottom: 5px;" class="col-md-4 affiche_pour_hospitalisation">
                                <input autocomplete="off" style="color: red; font-weight: bold; font-size: 14pt;" class="form-control form-control-sm" type="number" id="montant_chambre" placeholder="Montant de la chambre" value="0">
                            </div>
                            <div class="col-md-2 affiche_pour_hospitalisation"><strong>AMI</strong></div>
                            <div class="col-md-4 affiche_pour_hospitalisation">
                                <input autocomplete="off" style="color: red; font-weight: bold; font-size: 14pt;" class="form-control form-control-sm" type="number" id="montant_ami" placeholder="Montant de l'AMI" value="0">
                            </div>

                            <div class="col-md-2 affiche_pour_reeducation"><strong>Nombre de séance</strong></div>
                            <div style="margin-bottom: 5px;" class="col-md-4 affiche_pour_reeducation">
                                <input autocomplete="off" style="color: red; font-weight: bold; font-size: 14pt;" class="form-control form-control-sm" type="number" id="nombre_seance" placeholder="Nombre de séances" value="0">
                            </div>
                            <div class="col-md-2 affiche_pour_reeducation"><strong>Prix de la séance</strong></div>
                            <div class="col-md-4 affiche_pour_reeducation">
                                <input autocomplete="off" style="color: red; font-weight: bold; font-size: 14pt;" class="form-control form-control-sm" type="number" id="prix_seance" placeholder="Prix de la séance" value="0">
                            </div>
                        </div>
                    </div>

                    <div class="divider divider-dashed affiche_pour_autres">
                        <div class="divider-text" style="font-size: 14pt;">
                            <strong>
                                Montants accordés
                            </strong>
                        </div>
                    </div>
                    <div class="section-card">
                        <div class="row card-header affiche_pour_autres">
                            <div class="fw-medium col-md-4">
                                <label for="montant_soin" class="form-label col-form-label"><strong>Montant Soin :</strong></label>
                                <input autocomplete="off" oninput="calcul_ticket_moderateur();" style="color: red; font-weight: bold; font-size: 16pt;" class="form-control form-control-sm" type="number" id="montant_soin" value="0">
                            </div>
                            <div class="fw-medium col-md-4">
                                <label for="montant_rembourse" class="form-label col-form-label"><strong>Montant Remboursé :</strong></label>
                                <input autocomplete="off" oninput="calcul_ticket_moderateur();" style="color: red; font-weight: bold; font-size: 16pt;" class="form-control form-control-sm" type="number" id="montant_rembourse" value="0">
                            </div>
                            <div class="fw-medium col-md-4">
                                <label for="ticket_moderateur" class="form-label col-form-label"><strong>Ticket Modérateur :</strong></label>
                                <input autocomplete="off" oninput="calcul_ticket_moderateur();" style="color: red; font-weight: bold; font-size: 16pt;" class="form-control form-control-sm" type="number" id="ticket_moderateur" value="0">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="span_bouton_valider_demande_hospit_matern" style="text-align: right;">
                <button onclick="valider_demande_hospit_maternite_soins_dentaires_bureau_direct();" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn btn-primary waves-effect waves-light">Valider et imprimer la prise en charge <i class="ti ti-printer me-1"></i></button>
            </div>
        </div>
        <!--/ Customer Content -->

        <!-- Customer-detail Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-0 order-md-1">
            <!-- Customer-detail Card -->
            <div class="card mb-4 section-card patient-banner">
                <div class="card-body">
                    <div class="customer-avatar-section">
                        <div class="d-flex align-items-center flex-column">
                            <img class="img-fluid rounded my-3 patient-photo" src="{{photo_assure($infos_assure->matricule)}}" alt="Photo assuré" />

                            <div class="customer-info text-center">
                                <h4 class="mb-1">
                                    <strong>
                                        <span style="color: red;">
                                            {{$infos_assure->matricule}}
                                        </span><br>
                                        {{$infos_assure->nomassure}}<br>
                                        Naissance : {{date_fr($infos_assure->datenais)}}
                                    </strong>
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="info-container">
                        <small class="d-block pt-4 border-top fw-normal text-uppercase text-muted my-3">AUTRES INFORMATIONS</small>
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <div class="row">
                                    <div class="fw-medium col-md-6">Assuré(e) principale :</div>
                                    <div class="col-md-6"><strong>{{$infos_adherent_principal->nomassure}}</strong></div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="row">
                                    <div class="fw-medium col-md-6">Souscripteur :</div>
                                    <div class="col-md-6"><strong>{{$infos_adherent_principal->nomcli}}</strong></div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="row">
                                    <div class="fw-medium col-md-6">Produit :</div>
                                    <div class="col-md-6"><strong>{{$infos_assure->codprod}}</strong></div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- /Customer-detail Card -->
            <!-- Plan Card -->
            <div class="card mb-4 section-card coverage-card">
                <div class="info-container">
                        <div class="row card-header">
                        <div style="margin-bottom: 5px;" class="col-md-4">Famille :</div>
                        <div class="col-md-8">
                            <span style="width: 100%;" class="badge bg-label-primary">{{$infos_assure->numfam ?? ''}}</span>
                        </div>
                        <div style="margin-bottom: 5px;" class="col-md-4">Membre : </div>
                        <div class="col-md-8">
                            <span style="width: 100%;" class="badge bg-label-primary">{{$infos_assure->numembr ?? ''}}</span>
                        </div>
                        <div style="margin-bottom: 5px;" class="col-md-4">Police : </div>
                        <div class="col-md-8">
                            <span style="width: 100%;" class="badge bg-label-primary">{{$infos_assure->polrempl ?? ''}}</span>
                        </div>
                        <div style="margin-bottom: 5px;" class="col-md-4">Produit : </div>
                        <div class="col-md-8">
                            <span style="width: 100%;" class="badge bg-label-primary">{{$infos_adherent_principal->libprod ?? ''}}</span>
                        </div>
                        <div style="margin-bottom: 5px;" class="col-md-4">Public : </div>
                        <div class="col-md-8">
                            <span style="width: 100%;" class="badge bg-label-primary">{{$donnees_taux[0]->tauxpub ?? ''}}%</span>
                        </div>
                        <div style="margin-bottom: 5px;" class="col-md-4">Privé : </div>
                        <div class="col-md-8">
                            <span style="width: 100%;" class="badge bg-label-primary">{{$donnees_taux[0]->tauxpol ?? ''}}%</span>
                        </div>
                        <div style="margin-bottom: 5px;" class="col-md-4">Adhésion : </div>
                        <div class="col-md-8">
                            <span style="width: 100%;" class="badge bg-label-primary">{{date_fr($infos_assure->datadh) ?? ''}}</span>
                        </div>
                        <div style="margin-bottom: 5px;" class="col-md-4">Incorporation : </div>
                        <div class="col-md-8">
                            <span style="width: 100%;" class="badge bg-label-primary">{{date_fr($infos_assure->dateincorp) ?? ''}}</span>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="direct-guide" aria-labelledby="direct-guide-title">
                <div class="direct-guide__heading">
                    <span class="direct-guide__icon" aria-hidden="true"><i class="ti ti-list-check"></i></span>
                    <div>
                        <span class="direct-guide__eyebrow">Guide rapide</span>
                        <h2 class="direct-guide__title" id="direct-guide-title">Traiter la demande</h2>
                    </div>
                </div>
                <ol class="direct-guide__steps">
                    <li class="direct-guide__step">
                        <span class="direct-guide__number">01</span>
                        <div>
                            <strong>Confirmer le patient</strong>
                            <p>Vérifiez ses coordonnées et sélectionnez le prestataire.</p>
                        </div>
                    </li>
                    <li class="direct-guide__step">
                        <span class="direct-guide__number">02</span>
                        <div>
                            <strong>Choisir la prise en charge</strong>
                            <p>Sélectionnez la nature et, si demandé, le type de prise en charge.</p>
                        </div>
                    </li>
                    <li class="direct-guide__step">
                        <span class="direct-guide__number">03</span>
                        <div>
                            <strong>Vérifier l’historique</strong>
                            <p>Contrôlez les dates et renseignez les informations du séjour ou des soins.</p>
                        </div>
                    </li>
                    <li class="direct-guide__step">
                        <span class="direct-guide__number">04</span>
                        <div>
                            <strong>Contrôler les montants</strong>
                            <p>Vérifiez la garantie et les montants avant validation.</p>
                        </div>
                    </li>
                    <li class="direct-guide__step">
                        <span class="direct-guide__number">05</span>
                        <div>
                            <strong>Valider et imprimer</strong>
                            <p>Lancez la validation pour éditer la prise en charge.</p>
                        </div>
                    </li>
                </ol>
                <p class="direct-guide__note"><i class="ti ti-info-circle" aria-hidden="true"></i><span>La nature choisie détermine les rubriques affichées dans le formulaire.</span></p>
            </aside>

            <!-- <div class="card mb-4 bg-gradient-primary order-0 order-md-1">
                <div class="card-body">
                    <div class="row justify-content-between mb-3">
                    <div class="col-md-12 col-lg-7 col-xl-12 col-xxl-7 text-center text-lg-start text-xl-center text-xxl-start order-1  order-lg-0 order-xl-1 order-xxl-0">
                        <h4 class="card-title text-white text-nowrap">Besoin d'aide ?</h4>
                        <p class="card-text text-white">Si vous avez besoin d'aide, veuillez nous contacter.</p>
                    </div>
                    <span class="col-md-12 col-lg-5 col-xl-12 col-xxl-5 text-center mx-auto mx-md-0 mb-2"><img src="{{config('app.url')}}public/thm/img/img_telephone.png" class="w-px-75 m-2" alt="3dRocket"></span>
                    </div>
                    <button class="btn btn-white text-primary w-100 fw-medium shadow-md" data-bs-target="#enableOTP" data-bs-toggle="modal">Nous contacter</button>
                </div>
            </div> -->
            <!-- /Plan Card -->
        </div>
        <!--/ Customer Sidebar -->
    </div>
</div>

<div id="div_retour_envoi"></div>
<div id="retour_agence"></div>

<input type="hidden" id="matricule" value="{{$infos_assure->matricule}}">
<input type="hidden" id="codcomp" value="{{$infos_adherent_principal->codcomp}}">
<input type="hidden" id="taux" value="{{$taux}}">
<input type="hidden" id="codprod" value="{{$infos_assure->codprod}}">
<input type="hidden" id="sexe" value="{{$infos_assure->sexe}}">

<input type="hidden" id="action_recherche_agence" value="{{URL('recherche_agence')}}">
<input type="hidden" id="action_recherche_plafond" value="{{URL('recherche_plafond')}}">

<button style="display: none;" id="btn_modal_conso_dentaire" data-bs-target="#modal_conso_dentaire" data-bs-toggle="modal"></button>
<script>
    $("#btn_modal_conso_dentaire")[0].click();
</script>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $('#div_retour_envoi').hide();
    $('#span_bouton_valider_demande_hospit_matern').hide();
    $('.select_agence').hide();
    $('#retour_affiche_plafond').hide();

    $('.nature_prise_en_charge').click (function(){
        if($('.nature_prise_en_charge').is(':checked'))
        {
            if(($('#hospitalisation').is(':checked'))||($('#mise_en_observation').is(':checked')))
            {
                $('.affiche_pour_hospitalisation').show();
                $('.affiche_pour_autres').show();
                $('.affiche_pour_reeducation').hide();
            }else if($('#reeducation').is(':checked'))
            {
                $('.affiche_pour_hospitalisation').hide();
                $('.affiche_pour_autres').show();
                $('.affiche_pour_reeducation').show();
                $('.affiche_pour_soins_infirmiers').show();
            }else if($('#soin_infimier').is(':checked'))
            {
                $('.affiche_pour_hospitalisation').hide();
                $('.affiche_pour_soins_infirmiers').show();
                $('.affiche_pour_autres').hide();
                $('.affiche_pour_reeducation').hide();
            }else
            {
                $('.affiche_pour_hospitalisation').hide();
                $('.affiche_pour_autres').show();
                $('.affiche_pour_soins_infirmiers').show();
                $('.affiche_pour_reeducation').hide();
            }

            var nature_prise_en_charge = $('.nature_prise_en_charge');
            nature_prise_en_charge.each(function() {
                    if ($(this).is(':checked')) {
                        nature_prise_en_charge_selectionnee = $(this).val();
                    }
                });
            recherche_info_garantie(nature_prise_en_charge_selectionnee);
        }
    });

    $('.type_prise_en_charge').click (function(){
        if($('.type_prise_en_charge').is(':checked'))
        {
            if($('#hospitalisation').is(':checked'))
            {
                verification_droit_hospitalisation();
            }

        }
    });
</script>

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });

    function calcul_ticket_moderateur()
    {
        var montant_soin = $('#montant_soin').val();
        var montant_rembourse = $('#montant_rembourse').val();
        var ticket_moderateur = montant_soin - montant_rembourse;
        if(ticket_moderateur < 0){ticket_moderateur = 0;}
        $('#ticket_moderateur').val(ticket_moderateur);
    }

    function calcul_date_sortie()
    {
        var nombre_jour = $('#nombre_jour').val();
        var debut_sejour = $('#debut_sejour').val();

        var fin_sejour = debut_sejour.setDate(debut_sejour.getDate() + nombre_jour);
        $('#fin_sejour').val(fin_sejour);
    }

    function verification_opticien()
    {
        var codpresta = $('#codpresta').val();
        var dernier_caractere = codpresta.charAt(codpresta.length - 1); // Obtenir le dernier caractère

        if(dernier_caractere == 'O')
        {
            $('.select_agence').show(80);

            var formData = new FormData();
            formData.append('codpresta', codpresta);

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

            $("#retour_agence").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

            $.ajax({
            url: $("#action_recherche_agence").val(),
            data: formData,
            type: 'POST',
            contentType: false,
            cache: false,
            processData: false,
            success: function(response) {
                    $("#retour_agence").html('');
                    $("#agence").html(response);
                },
                statusCode: {
                    404: function() {
                        Swal.fire({
                            position: 'top-center',
                            icon: 'error',
                            title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                            showConfirmButton: true,
                            timer: 15000,
                        })
                        return;
                    }
                },
                error: function(x, xs, xt) {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                        showConfirmButton: true,
                        timer: 15000,
                    })
                    return;
                }
            });

        }else
        {
            $('.select_agence').hide(80);
        }
    }

    function recherche_plafond()
    {
        var agence = $('#agence').val();

        if(agence == '0')
        {
            $('#retour_affiche_plafond').hide(80);
            return;
        }

        var formData = new FormData();
        formData.append('agence', agence);

        $("#retour_agence").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
        url: $("#action_recherche_plafond").val(),
        data: formData,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
                $("#retour_agence").html('');
                $('#retour_affiche_plafond').show(80);
                $('#retour_affiche_plafond').html(response);
            },
            statusCode: {
                404: function() {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                        showConfirmButton: true,
                        timer: 15000,
                    })
                    return;
                }
            },
            error: function(x, xs, xt) {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        });

    }
</script>

<!--Modal Conso dentaire -->
<div class="modal fade direct-dental-modal" id="modal_conso_dentaire" tabindex="-1" aria-labelledby="modal_conso_dentaire_title" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered direct-dental-dialog">
        <div class="modal-content">
            <span id="dent_selectionnee" class="badge rounded-pill bg-primary"></span>
            <div id="body_modal_marquage">
                <header class="dental-heading">
                    <span class="dental-heading-icon" aria-hidden="true"><i class="ti ti-dental"></i></span>
                    <div class="dental-heading-copy">
                        <span class="dental-eyebrow">Suivi de la couverture</span>
                        <h2 class="dental-title" id="modal_conso_dentaire_title">Consommation dentaire</h2>
                        <p class="dental-intro">Consultez les montants disponibles avant de poursuivre le traitement.</p>
                    </div>
                </header>
                <div class="dental-stats">
                    <div class="dental-stat dental-stat--consumption">
                        <span class="dental-stat-icon" aria-hidden="true"><i class="ti ti-receipt"></i></span>
                        <span class="dental-stat-label">Consommation en {{date('Y')}}</span>
                        <strong class="dental-stat-value">{{number_format($conso_dentaire, 0, ',', '.')}} F</strong>
                        <span class="dental-stat-caption">Montant déjà consommé</span>
                    </div>
                    <div class="dental-stat">
                        <span class="dental-stat-icon" aria-hidden="true"><i class="ti ti-shield-check"></i></span>
                        <span class="dental-stat-label">Plafond individuel</span>
                        <strong class="dental-stat-value">{{number_format($plafond_dentaire, 0, ',', '.')}} F</strong>
                        <span class="dental-stat-caption">Limite prévue pour les soins dentaires</span>
                    </div>
                </div>
                <p class="dental-note">
                    <i class="ti ti-info-circle" aria-hidden="true"></i>
                    <span>Vérifiez ces informations avant de continuer la prise en charge.</span>
                </p>
                <button data-bs-dismiss="modal" aria-label="J'ai compris, continuer le traitement" class="dental-continue" type="button">
                        J’ai compris, continuer le traitement <i class="ti ti-arrow-right" aria-hidden="true"></i>
                    </button>
            </div>
        </div>
    </div>
</div>
<!--/ Modal Conso dentaire -->
