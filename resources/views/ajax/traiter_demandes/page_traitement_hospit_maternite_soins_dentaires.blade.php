@php
    use App\Models\All_model;
    $all_model = new All_model();
    $radical_demande = \App\Support\RequestNumber::radicalFromNumber($num_demande);

    $typepch = "";
    $montant_ami = "0";

    if(in_array($radical_demande, ['HO', 'MO'], true))
    {
        $infos_presta = $all_model->get_table_where('presta', 'codpresta', $donnees[0]->codpresta);
        $type_tarif_assure = $all_model->get_field_by_id('adherent', 'type_tarif', 'matricule', $donnees[0]->matricule);
        # TYPE TARIFICATION
        $infos_type_tarif = type_tarification($infos_presta[0]->tarif_AP, $infos_presta[0]->tarif_AM, $type_tarif_assure);
        // var_dump($infos_type_tarif['table_de_tarification']); exit;

        # MONTANT AMI
        $donnees_ami = $all_model->montant_ami($donnees[0]->codpresta, $infos_type_tarif['table_de_tarification']);
        if(count($donnees_ami) > 0)
        {
            $montant_ami = $donnees_ami[0]->mtjour;
        }
    }

    if(count($all_model->get_garantieproduit_infos($donnees[0]->codprod, codgaran_natpch_prischar(explode('/', $num_demande)[0])['garantie'])) === 0)
    {
        $donnees_taux = $all_model->get_garantieproduit_direct($donnees[0]->codprod, 'SOIN');
        if($donnees[0]->codtypets == 1){$taux = $donnees_taux[0]->tauxpol;}else{$taux = $donnees_taux[0]->tauxpub;}
    }else
    {
        if($donnees[0]->codtypets == 1)
        {
            $taux = $all_model->get_garantieproduit_infos($donnees[0]->codprod, codgaran_natpch_prischar(explode('/', $num_demande)[0])['garantie'])[0]->tauxpol;
        }else{$taux = $all_model->get_garantieproduit_infos($donnees[0]->codprod, codgaran_natpch_prischar(explode('/', $num_demande)[0])['garantie'])[0]->tauxpub;}

    }

    if($type_historique == 'dentaire')
    {
        $montant_soin = $donnees[0]->montant;
        $montant_rembourse = $donnees[0]->montant*$taux/100;
        $ticket_moderateur = $montant_soin - $montant_rembourse;
    }else
    {
        $montant_soin = "0";
        $montant_rembourse = "0";
        $ticket_moderateur = "0";

        $type = "";
        if($donnees[0]->avis == 'initiale'){$type = 'INITIALE'; $typepch = 1;}
        if($donnees[0]->avis == 'prolongation'){$type = 'PROLONGATION'; $typepch = 2;}

        # Date de sortie
        $date_entree = new DateTime($donnees[0]->date_demande);
        $date_entree->add(new DateInterval("P{$donnees[0]->nbrejour}D"));
    }

    $info_garantie = codgaran_natpch_prischar(explode('/', $num_demande)[0]);
    $codgaran = $info_garantie['garantie'] ?? "";
    $natpch = $info_garantie['natpch'] ?? "";

    # VERIFICATION DU PLAFOND SD ATTEINT
    if($radical_demande == 'SD')
    {
        $annee = date('Y');
        $donnees_plafond_dent = $all_model->check_plafond_dentaire($donnees[0]->codprod);
        if(count($donnees_plafond_dent) > 0){$plafond_dentaire = $donnees_plafond_dent[0]->plafond;}else{$plafond_dentaire = 0;}

        $donnees_conso_dent = $all_model->check_conso_dentaire($donnees[0]->matricule, $annee);
        if(count($donnees_conso_dent) > 0){$conso_dentaire = $donnees_conso_dent[0]->conso_dentaire;}else{$conso_dentaire = 0;}
    }

    # TARIFS DU PRESTATAIRE
    # TARIF AM
    if($donnees[0]->tarif_AM == 1)
    {
        $button_affiche_tarif_am = '<button style="border-radius: 999px; font-weight: 700;" type="button" class="btn btn-outline-success waves-effect">
                                        Tarif Mutualiste &nbsp;
                                        <span class="badge badge-center bg-success bg-glow"><i class="ti ti-check"></i></span>
                                    </button>';
    }else
    {
        $button_affiche_tarif_am = '<button style="border-radius: 999px; font-weight: 700;" type="button" class="btn btn-outline-dark waves-effect">
                                        Tarif Mutualiste &nbsp;
                                        <span class="badge badge-center bg-dark bg-glow"><i class="ti ti-x"></i></span>
                                    </button>';
    }

    # TARIF AP
    if($donnees[0]->tarif_AP == 1)
    {
        $button_affiche_tarif_ap = '<button style="border-radius: 999px; font-weight: 700;" type="button" class="btn btn-outline-success waves-effect">
                                        Tarif Assurance &nbsp;
                                        <span class="badge badge-center bg-success bg-glow"><i class="ti ti-check"></i></span>
                                    </button>';
    }else
    {
        $button_affiche_tarif_ap = '<button style="border-radius: 999px; font-weight: 700;" type="button" class="btn btn-outline-dark waves-effect">
                                        Tarif Assurance &nbsp;
                                        <span class="badge badge-center bg-dark bg-glow"><i class="ti ti-x"></i></span>
                                    </button>';
    }

    // VERIFIER SI LA FAMIILLE ETAIT ASSUREE AVANT DE SOUSCRIRE A SOGEMAD
    $nbre_replik = $all_model->check_replik($donnees[0]->numfam);

@endphp






<style>
.treatment-page {
    --primary: #d71920;
    --primary-light: #fff1f1;
    --primary-dark: #a90f16;
    --secondary: #702b33;
    --success: #16834a;
    --danger: #c62828;
    --warning: #c98212;
    --info: #9c2730;
    --dark: #292323;
    --gray-50: #fbf8f8;
    --gray-100: #f6f1f1;
    --gray-200: #eee5e5;
    --gray-300: #d8cbcb;
    --gray-600: #716666;
    --gray-700: #574a4a;
    --gray-900: #292323;
    --radius: 10px;
    --radius-lg: 16px;
    --transition: .25s ease;
    --shadow-sm: 0 1px 3px rgba(48,34,36,.05);
    --shadow-md: 0 4px 14px rgba(48,34,36,.08);
    --shadow-lg: 0 14px 28px rgba(48,34,36,.12);
    --shadow-xl: 0 20px 46px rgba(48,34,36,.16);
    background: linear-gradient(135deg, #fff 0%, #fbf7f7 100%);
    color: var(--dark);
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    animation: fadeIn .4s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideInUp {
    from { opacity: 0; transform: translateY(14px); }
    to { opacity: 1; transform: translateY(0); }
}

.treatment-page .breadcrumb-section {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: .75rem;
    margin: 0 0 1rem;
    padding: .5rem 0;
    border: 0;
    border-radius: 0;
    background: transparent;
    box-shadow: none;
    font-size: .85rem;
}

.treatment-page .breadcrumb-section a {
    color: var(--primary);
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: var(--transition);
}

.treatment-page .breadcrumb-section a:hover {
    color: var(--primary-dark);
}

.treatment-page .breadcrumb-section .separator {
    color: var(--gray-300);
}

.treatment-page .breadcrumb-section strong {
    color: var(--dark);
    font-weight: 700;
}

.treatment-page .request-badge {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    margin-left: auto;
    padding: .55rem .9rem;
    border: 0;
    border-radius: var(--radius);
    background: var(--primary);
    box-shadow: var(--shadow-sm);
    color: #fff;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition);
}

.treatment-page .request-badge:hover {
    transform: translateY(-1px);
    background: var(--primary-dark);
    box-shadow: var(--shadow-md);
}

.treatment-layout {
    display: grid !important;
    grid-template-columns: minmax(0, 1.9fr) minmax(280px, .9fr);
    align-items: start;
    gap: 1.25rem;
    margin: 0 !important;
}

.treatment-layout > #div_envoi_sms_demande_traitee,
.treatment-layout > .col-xl-4 {
    width: auto;
    max-width: none;
    min-width: 0;
    padding: 0;
    flex: none;
}

.treatment-layout > .col-xl-4 {
    display: block;
    grid-row: 1;
    grid-column: 1 / -1;
}

.treatment-layout > #div_envoi_sms_demande_traitee {
    grid-row: 2;
    grid-column: 1;
}

.treatment-layout .main-card,
.treatment-layout .sidebar-card,
.treatment-guide {
    overflow: hidden;
    margin-bottom: 1rem;
    border: 1px solid var(--gray-200);
    border-radius: var(--radius-lg);
    background: #fff;
    box-shadow: var(--shadow-md);
    transition: var(--transition);
}

.treatment-layout .main-card:hover,
.treatment-layout .sidebar-card:hover,
.treatment-layout .treatment-guide:hover {
    box-shadow: var(--shadow-lg);
}

.treatment-layout .main-card {
    margin-bottom: 0;
}

.treatment-layout .card-header-custom {
    margin: 0;
    padding: 1.15rem 1.35rem;
    border: 0;
    border-bottom: 2px solid var(--primary-dark);
    background: var(--primary);
}

.treatment-layout .card-header-custom h3 {
    display: flex;
    align-items: center;
    gap: .75rem;
    margin: 0;
    color: #fff;
    font-size: 1rem;
    font-weight: 700;
}

.treatment-layout .card-header-custom i {
    display: inline-grid;
    width: 36px;
    height: 36px;
    place-items: center;
    border-radius: 10px;
    background: rgba(255,255,255,.16);
    color: #fff;
    font-size: 1.1rem;
}

.treatment-layout .provider-section {
    padding: 1.2rem 1.35rem;
    border-bottom: 1px solid var(--gray-200);
    background: #fff;
}

.treatment-layout .provider-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: .85rem;
}

.treatment-layout .provider-info {
    display: flex;
    min-height: 66px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: .75rem;
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--gray-50);
    text-align: center;
}

.treatment-layout .provider-name {
    margin: 0;
    color: var(--dark);
    font-size: 1rem;
    font-weight: 700;
}

.treatment-layout .provider-info .btn {
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
}

.treatment-layout .section-divider {
    margin-top: 1rem;
    padding: 1rem 1.35rem .25rem;
    border-top: 2px dashed var(--gray-300);
}

.treatment-layout .section-divider-title {
    display: flex;
    align-items: center;
    gap: .65rem;
    color: var(--gray-900);
    font-size: .9rem;
    font-weight: 700;
    letter-spacing: .025em;
}

.treatment-layout .section-divider-title i {
    color: var(--primary);
    font-size: 1.1rem;
}

.treatment-layout .section-content {
    margin: .65rem 1.35rem 0;
    padding: 1.15rem;
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--gray-50);
}

.treatment-layout .form-group-custom {
    display: flex;
    flex-direction: column;
    margin-bottom: .85rem;
}

.treatment-layout .form-label-custom {
    display: block;
    margin-bottom: .45rem;
    color: var(--gray-900);
    font-size: .8rem;
    font-weight: 700;
    line-height: 1.3;
}

.treatment-layout .form-control-custom,
.treatment-layout .textarea-custom {
    width: 100%;
    padding: .7rem .85rem;
    border: 1px solid var(--gray-300);
    border-radius: var(--radius);
    background: #fff;
    color: var(--gray-900);
    font-size: .9rem;
    font-weight: 500;
    transition: var(--transition);
}

.treatment-layout .form-control-custom:focus,
.treatment-layout .textarea-custom:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(215,25,32,.12);
}

.treatment-layout .textarea-custom {
    resize: vertical;
}

.treatment-layout .input-numeric {
    color: var(--danger) !important;
    font-size: .95rem !important;
    font-weight: 700 !important;
}

.treatment-layout .grid-2-cols {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1rem;
}

.treatment-layout .grid-3-cols {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    align-items: start;
    gap: 1rem;
}

.treatment-layout .tarif-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: .75rem;
}

.treatment-layout .tarif-row {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(100px, 1fr);
    align-items: center;
    gap: .75rem;
    padding: .8rem;
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    background: #fff;
}

.treatment-layout .tarif-label {
    color: var(--primary-dark);
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
}

.treatment-layout .tarif-value {
    padding: .5rem .65rem;
    border-radius: 8px;
    background: var(--primary-light);
    color: var(--danger);
    font-size: .9rem;
    font-weight: 700;
    text-align: center;
}

.treatment-layout .badge-info {
    display: inline-flex;
    min-height: 38px;
    align-items: center;
    justify-content: center;
    padding: .5rem .85rem;
    border-radius: var(--radius);
    background: var(--primary);
    box-shadow: var(--shadow-sm);
    color: #fff;
    font-size: .85rem;
    font-weight: 600;
    text-align: center;
}

.treatment-layout .info-button {
    display: flex;
    width: 100%;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    margin: 0;
    padding: .75rem 1rem;
    border: 0;
    border-radius: var(--radius);
    font-size: .85rem;
    font-weight: 600;
}

.treatment-layout .info-button.success {
    background: #e8f5ec;
    color: var(--success);
}

.treatment-layout .info-button.danger {
    background: var(--gray-100);
    color: var(--gray-700);
}

.treatment-layout .sidebar-card {
    display: grid;
    grid-template-columns: minmax(220px, .8fr) minmax(0, 2fr);
    align-items: center;
    gap: 0 1.25rem;
    height: auto;
    margin: 0;
    padding: 0 1.1rem 1.1rem;
}

.treatment-layout .sidebar-card > .card-header-custom {
    grid-column: 1 / -1;
    margin: 0 -1.1rem 1rem;
    padding: .9rem 1.1rem;
    border: 0;
    border-bottom: 2px solid var(--primary-dark);
    background: var(--primary);
}

.treatment-layout .sidebar-card > .card-header-custom h3 {
    font-size: .9rem;
}

.treatment-layout > .col-xl-4 > .sidebar-card > div:nth-child(2) {
    display: grid;
    grid-template-columns: 90px minmax(0, 1fr);
    align-items: center;
    gap: 1rem;
    padding: 0 !important;
    text-align: left !important;
}

.treatment-layout .patient-photo {
    width: 90px;
    height: 100px;
    margin: 0;
    border: 3px solid var(--primary-light);
    border-radius: var(--radius);
    background: var(--gray-100);
    box-shadow: var(--shadow-sm);
    object-fit: cover;
}

.treatment-layout .patient-info {
    padding: 0;
    background: transparent;
    text-align: left;
}

.treatment-layout .patient-matricule {
    display: inline-block;
    margin-bottom: .35rem;
    padding: .3rem .6rem;
    border-radius: 6px;
    background: var(--primary-light);
    color: var(--primary-dark);
    font-size: .78rem;
    font-weight: 700;
}

.treatment-layout .patient-name {
    margin: 0 0 .35rem;
    color: var(--dark);
    font-size: 1rem;
    font-weight: 700;
}

.treatment-layout .patient-birth {
    color: var(--gray-600);
    font-size: .78rem;
}

.treatment-layout > .col-xl-4 > .sidebar-card > div:nth-child(3) {
    padding: 0 !important;
}

.treatment-layout .info-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: .5rem;
    margin: 0;
    padding: 0;
    list-style: none;
}

.treatment-layout .info-list li {
    display: grid;
    grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr);
    gap: .5rem;
    min-width: 0;
    padding: .65rem .75rem;
    border: 1px solid var(--gray-200);
    border-radius: 8px;
    overflow-wrap: anywhere;
}

.treatment-layout .info-label {
    color: var(--dark);
    font-size: .75rem;
    font-weight: 700;
}

.treatment-layout .info-value {
    color: var(--gray-700);
    font-size: .78rem;
    font-weight: 600;
}

.treatment-layout .treatment-guide {
    position: sticky;
    top: 16px;
    grid-row: 2;
    grid-column: 2;
    padding-bottom: .2rem;
}

.treatment-layout .treatment-guide__heading {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: 1rem 1.1rem;
    border-bottom: 1px solid var(--gray-200);
    background: var(--primary-light);
}

.treatment-layout .treatment-guide__icon {
    display: grid;
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    place-items: center;
    border-radius: 10px;
    background: var(--primary);
    color: #fff;
}

.treatment-layout .treatment-guide__eyebrow {
    display: block;
    margin-bottom: .15rem;
    color: var(--primary-dark);
    font-size: .65rem;
    font-weight: 800;
    letter-spacing: .08em;
    text-transform: uppercase;
}

.treatment-layout .treatment-guide__title {
    margin: 0;
    color: var(--dark);
    font-size: .95rem;
    font-weight: 700;
}

.treatment-layout .treatment-guide__steps {
    display: grid;
    gap: 0;
    margin: 0;
    padding: 1rem 1rem .25rem;
    list-style: none;
}

.treatment-layout .treatment-guide__step {
    position: relative;
    display: grid;
    grid-template-columns: 30px minmax(0, 1fr);
    gap: .7rem;
    padding-bottom: .9rem;
}

.treatment-layout .treatment-guide__step:not(:last-child)::after {
    position: absolute;
    top: 30px;
    bottom: 2px;
    left: 14px;
    width: 1px;
    background: var(--gray-200);
    content: "";
}

.treatment-layout .treatment-guide__number {
    z-index: 1;
    display: grid;
    width: 30px;
    height: 30px;
    place-items: center;
    border-radius: 50%;
    background: var(--primary);
    color: #fff;
    font-size: .7rem;
    font-weight: 800;
}

.treatment-layout .treatment-guide__step strong {
    display: block;
    margin: .15rem 0 .25rem;
    color: var(--dark);
    font-size: .8rem;
}

.treatment-layout .treatment-guide__step p {
    margin: 0;
    color: var(--gray-600);
    font-size: .74rem;
    line-height: 1.5;
}

.treatment-layout .treatment-guide__note {
    margin: 0 1rem 1rem;
    padding: .75rem;
    border: 1px solid #f0d7d8;
    border-radius: var(--radius);
    background: var(--primary-light);
    color: var(--primary-dark);
    font-size: .75rem;
    line-height: 1.5;
}

.treatment-layout .treatment-guide__note i {
    margin-right: .25rem;
}

.treatment-layout .action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: .75rem;
    margin-top: 1rem;
    padding: 1rem;
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--gray-50);
    animation: slideInUp .35s ease-out;
}

.treatment-layout .btn-custom {
    display: flex;
    min-width: 140px;
    flex: 1;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    padding: .75rem 1rem;
    border: 0;
    border-radius: var(--radius);
    color: #fff;
    font-size: .85rem;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition);
    box-shadow: var(--shadow-sm);
}

.treatment-layout .btn-custom:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.treatment-layout .btn-success-custom {
    background: linear-gradient(135deg, var(--success), #11643a);
}

.treatment-layout .btn-danger-custom {
    background: linear-gradient(135deg, var(--danger), #a90f16);
}

.treatment-layout .btn-warning-custom {
    background: linear-gradient(135deg, var(--warning), #a56408);
}

.modal-custom {
    --primary: #d71920;
    --primary-light: #fff1f1;
    --primary-dark: #a90f16;
    --danger: #c62828;
    --success: #16834a;
    --warning: #c98212;
    --dark: #292323;
    --gray-200: #eee5e5;
    --gray-300: #d8cbcb;
    --gray-600: #716666;
    --radius: 10px;
    --radius-lg: 16px;
    --shadow-xl: 0 20px 46px rgba(48,34,36,.16);
    border: 0;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-xl);
}

.modal-custom .modal-header {
    border-bottom: 2px solid var(--primary);
    background: var(--primary-light);
}

.modal-custom .modal-title {
    color: var(--primary);
    font-weight: 700;
}

.modal-custom .textarea-custom {
    width: 100%;
    padding: .75rem 1rem;
    border: 1px solid var(--gray-300);
    border-radius: var(--radius);
    font: inherit;
    resize: vertical;
}

.modal-custom .btn-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    padding: .7rem 1rem;
    border: 0;
    border-radius: var(--radius);
    color: #fff;
    font-weight: 700;
}

.modal-custom .btn-danger-custom { background: var(--danger); }
.modal-custom .btn-warning-custom { background: var(--warning); }
.modal-custom .btn-success-custom { background: var(--success); }

@media (max-width: 1024px) {
    .treatment-layout .grid-2-cols {
        grid-template-columns: 1fr;
    }

    .treatment-layout .grid-3-cols {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 991.98px) {
    .treatment-layout {
        grid-template-columns: minmax(0, 1fr);
    }

    .treatment-layout > #div_envoi_sms_demande_traitee {
        grid-row: 2;
        grid-column: 1;
    }

    .treatment-layout .treatment-guide {
        position: static;
        grid-row: 3;
        grid-column: 1;
    }
}

@media (max-width: 767.98px) {
    .treatment-layout .sidebar-card {
        grid-template-columns: minmax(0, 1fr);
    }

    .treatment-layout .info-list {
        grid-template-columns: minmax(0, 1fr);
    }

    .treatment-layout .provider-grid,
    .treatment-layout .grid-3-cols,
    .treatment-layout .tarif-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .treatment-layout .action-buttons {
        flex-direction: column;
    }

    .treatment-layout .btn-custom {
        min-width: 0;
    }

    .treatment-page .breadcrumb-section {
        align-items: flex-start;
    }

    .treatment-page .request-badge {
        margin-left: 0;
    }
}
</style>
<div class="container-xxl flex-grow-1 container-p-y treatment-page">
    <div class="breadcrumb-section">
        <a onclick="appelle_page('accueil')" title="Retour à l'accueil">
            <i class="ti ti-home"></i> Accueil
        </a>
        <span class="separator">/</span>
        <a onclick="appelle_page('traiter_demandes')" title="Retour aux demandes">
            <i class="ti ti-clipboard-list"></i> Traiter les demandes
        </a>
        <span class="separator">/</span>
        <i class="ti ti-edit"></i>
        <strong>{{$bandeau}}</strong>
        <span class="request-badge" onclick="traiter_demande('{{$type_historique}}', '{{$num_demande}}');" title="Actualiser les données">
            {{$num_demande}}
            <i class='ti ti-refresh'></i>
        </span>
    </div>

    <div class="row treatment-layout">
        <div id="div_envoi_sms_demande_traitee" class="col-xl-8 col-lg-7 col-md-7 order-1 order-md-0">
              <div class="main-card">
                  <div class="card-header-custom">
                      <h3>
                          <i class="ti ti-building-hospital"></i>
                          Informations du Prestataire
                      </h3>
                  </div>

                  <div class="provider-section">
                      <div class="provider-grid">
                          <div class="provider-info">
                              <div class="provider-name">{{$donnees[0]->nompresta}}</div>
                          </div>
                          <div class="provider-info">
                              <?=$button_affiche_tarif_am;?>
                          </div>
                          <div class="provider-info">
                              <?=$button_affiche_tarif_ap;?>
                          </div>
                      </div>
                  </div>

                  <div class="section-divider">
                      <div class="section-divider-title">
                          <i class="ti ti-history"></i> Assurance antérieure
                      </div>
                  </div>

                  <div class="section-content">
                      @if($nbre_replik > 0)
                          <button class="info-button success" disabled>
                              <i class="ti ti-check"></i>
                              Cette famille était assurée avant de souscrire à SOGEMAD
                          </button>
                      @else
                          <button class="info-button danger" disabled>
                              <i class="ti ti-x"></i>
                              Cette famille n'était pas assurée avant de souscrire à SOGEMAD
                          </button>
                      @endif
                  </div>
                  <div class="section-divider">
                      <div class="section-divider-title">
                          <i class="ti ti-search"></i> Vérification de l'historique du patient
                      </div>
                  </div>

                  <div class="section-content">
                      <div class="grid-3-cols">
                          <div class="form-group-custom">
                              <label for="date_debut" class="form-label-custom">Date de début *</label>
                              <input class="form-control-custom" type="date" id="date_debut" max="{{date('Y-m-d')}}" aria-label="Date de début">
                          </div>
                          <div class="form-group-custom">
                              <label for="date_fin" class="form-label-custom">Date de fin *</label>
                              <input class="form-control-custom" type="date" id="date_fin" value="{{date('Y-m-d')}}" max="{{date('Y-m-d')}}" aria-label="Date de fin">
                          </div>
                          <div class="form-group-custom">
                              <label for="" class="form-label-custom">&nbsp;</label>
                              <button onclick="verifier_historique('{{$type_historique}}', '{{$donnees[0]->matricule}}');" type="button" class="btn-custom btn-success-custom" data-bs-toggle="modal" data-bs-target="#exLargeModal" aria-label="Vérifier l'historique du patient">
                                  <i class="ti ti-history"></i> Vérifier
                              </button>
                          </div>
                      </div>
                  </div>
                  @if($type_demande == 'hospit_maternite')
                  <div class="section-divider">
                      <div class="section-divider-title">
                          <i class="ti ti-medical-cross"></i> Nature & type de la prise en charge
                      </div>
                  </div>

                  <div class="section-content">
                      <div class="grid-3-cols">
                          <div>
                              <span class="badge-info">{{codgaran_natpch_prischar(explode('/', $num_demande)[0])['libelle_nature']}}</span>
                          </div>
                          @if($codgaran == 'HOS')
                          <div>
                              <span class="badge-info">{{$type}}</span>
                          </div>
                          @endif
                          <div>
                              <span class="badge-info">{{date_fr($donnees[0]->date_demande)}}</span>
                          </div>
                      </div>
                      @if(($codgaran == 'HOS')&&($type == 'PROLONGATION'))
                      <div style="margin-top: 1rem;">
                          <a target="_blank" href="{{URL('imprimer/'.$num_demande)}}">
                              <button type="button" class="btn-custom btn-success-custom" aria-label="Imprimer la prise en charge initiale">
                                  <i class="ti ti-printer"></i> Afficher ou imprimer la prise en charge initiale
                              </button>
                          </a>
                      </div>
                      @endif
                  </div>
                  @endif
                  <div class="section-divider">
                      <div class="section-divider-title">
                          <i class="ti ti-calculator"></i> Tarification
                      </div>
                  </div>

                  <div class="section-content">
                      <style>
                          .tarif-grid {
                              display: grid;
                              grid-template-columns: 1fr 1fr;
                              gap: 1rem;
                          }
                          .tarif-row {
                              display: grid;
                              grid-template-columns: 40% 1fr;
                              gap: 1rem;
                              align-items: center;
                              padding: 1rem;
                              background: white;
                              border-radius: var(--radius);
                              border: 1px solid var(--gray-200);
                          }
                          .tarif-row:hover {
                              box-shadow: var(--shadow-sm);
                              transition: var(--transition);
                          }
                          .tarif-label {
                              font-weight: 700;
                              color: var(--primary);
                              font-size: 13px;
                              text-transform: uppercase;
                              letter-spacing: 0.5px;
                          }
                          .tarif-value {
                              font-weight: 700;
                              color: var(--danger);
                              font-size: 15px;
                              padding: 0.5rem 1rem;
                              background: var(--primary-light);
                              border-radius: var(--radius);
                              text-align: center;
                          }
                      </style>
                      <div class="tarif-grid">
                          <div class="tarif-row">
                              <div class="tarif-label">Tarif Souscrit</div>
                              <div class="tarif-value">{{type_tarification($donnees[0]->tarif_AM, $donnees[0]->tarif_AP, $donnees[0]->type_tarif)['tarificationC']}}</div>
                          </div>
                          <div class="tarif-row">
                              <div class="tarif-label">Taux</div>
                              <div class="tarif-value">{{$taux ?? 0}}%</div>
                          </div>
                          <div class="tarif-row">
                              <div class="tarif-label">Plafond</div>
                              <div class="tarif-value">{{$all_model->get_garantieproduit_infos($donnees[0]->codprod, codgaran_natpch_prischar(explode('/', $num_demande)[0])['garantie'])[0]->plafond ?? 0}} F.CFA</div>
                          </div>
                          <div class="tarif-row">
                              <div class="tarif-label">Carence</div>
                              <div class="tarif-value">{{$all_model->get_garantieproduit_infos($donnees[0]->codprod, codgaran_natpch_prischar(explode('/', $num_demande)[0])['garantie'])[0]->carence ?? 0}} mois</div>
                          </div>
                          <div class="tarif-row">
                              <div class="tarif-label">Age min.</div>
                              <div class="tarif-value">{{$all_model->get_garantieproduit_infos($donnees[0]->codprod, codgaran_natpch_prischar(explode('/', $num_demande)[0])['garantie'])[0]->agemin ?? 0}}</div>
                          </div>
                          <div class="tarif-row">
                              <div class="tarif-label">Age max.</div>
                              <div class="tarif-value">{{$all_model->get_garantieproduit_infos($donnees[0]->codprod, codgaran_natpch_prischar(explode('/', $num_demande)[0])['garantie'])[0]->agemax ?? 0}}</div>
                          </div>
                      </div>

                      @if(($codgaran == 'HOS')||($codgaran == 'MEO'))
                      <div class="grid-2-cols" style="margin-top: 1rem;">
                          <div class="form-group-custom">
                              <label for="montant_chambre" class="form-label-custom">Montant de la chambre</label>
                              <input class="form-control-custom input-numeric" type="number" id="montant_chambre" placeholder="0" value="0" aria-label="Montant de la chambre">
                          </div>
                          <div class="form-group-custom">
                              <label for="montant_ami" class="form-label-custom">Montant de l'AMI</label>
                              <input class="form-control-custom input-numeric" type="number" id="montant_ami" placeholder="0" value="{{$montant_ami ?? '0'}}" aria-label="Montant de l'AMI">
                          </div>
                      </div>
                      @endif

                      @if($codgaran == 'REED')
                      <div class="grid-2-cols" style="margin-top: 1rem;">
                          <div class="form-group-custom">
                              <label for="nombre_seance" class="form-label-custom">Nombre de séances</label>
                              <input class="form-control-custom input-numeric" type="number" id="nombre_seance" placeholder="0" value="0" aria-label="Nombre de séances">
                          </div>
                          <div class="form-group-custom">
                              <label for="prix_seance" class="form-label-custom">Prix de la séance</label>
                              <input class="form-control-custom input-numeric" type="number" id="prix_seance" placeholder="0" value="0" aria-label="Prix de la séance">
                          </div>
                      </div>
                      @endif
                  </div>

                  @if(($codgaran == 'MAT')||($codgaran == 'REED')||($codgaran == 'CHIR')||($codgaran == 'DENT'))
                  <div class="section-divider">
                      <div class="section-divider-title">
                          <i class="ti ti-coin"></i> Montants accordés
                      </div>
                  </div>

                  <div class="section-content">
                      <div class="grid-3-cols">
                          <div class="form-group-custom">
                              <label for="montant_soin" class="form-label-custom">Montant Soin</label>
                              <input oninput="calcul_ticket_moderateur();" class="form-control-custom input-numeric" type="number" id="montant_soin" value="{{$montant_soin}}" aria-label="Montant soin">
                          </div>
                          <div class="form-group-custom">
                              <label for="montant_rembourse" class="form-label-custom">Montant Remboursé</label>
                              <input oninput="calcul_ticket_moderateur();" class="form-control-custom input-numeric" type="number" id="montant_rembourse" value="{{$montant_rembourse}}" aria-label="Montant remboursé">
                          </div>
                          <div class="form-group-custom">
                              <label for="ticket_moderateur" class="form-label-custom">Ticket Modérateur</label>
                              <input oninput="calcul_ticket_moderateur();" class="form-control-custom input-numeric" type="number" id="ticket_moderateur" value="{{$ticket_moderateur}}" aria-label="Ticket modérateur">
                          </div>
                      </div>
                  </div>
                  @endif

                  @if($type_demande == 'hospit_maternite')
                  <div class="section-divider">
                      <div class="section-divider-title">
                          <i class="ti ti-calendar"></i> Dates & nombre de jours
                      </div>
                  </div>

                  <div class="section-content">
                      @if(($codgaran == 'HOS')||($codgaran == 'MEO')||($codgaran == 'MAT')||($codgaran == 'CHIR'))
                      <div class="grid-3-cols" style="margin-bottom: 1rem;">
                          <div class="form-group-custom">
                              <label for="nombre_jour" class="form-label-custom">Nombre de jours *</label>
                              <input oninput="calcul_date_sortie();" class="form-control-custom input-numeric" type="number" id="nombre_jour" value="{{$donnees[0]->nbrejour}}" aria-label="Nombre de jours">
                          </div>
                          <div class="form-group-custom">
                              <label for="debut_sejour" class="form-label-custom">Début *</label>
                              <input oninput="calcul_date_sortie();" class="form-control-custom" type="date" id="debut_sejour" value="{{$donnees[0]->date_demande}}" aria-label="Début du séjour">
                          </div>
                          <div class="form-group-custom">
                              <label for="fin_sejour" class="form-label-custom">Fin</label>
                              <input class="form-control-custom" type="date" id="fin_sejour" value="{{$date_entree->format('Y-m-d')}}" aria-label="Fin du séjour">
                          </div>
                      </div>
                      @if($codgaran == 'HOS')
                      <div class="form-group-custom">
                          <label for="date_prolongation" class="form-label-custom">Prolongation</label>
                          <input class="form-control-custom" type="date" id="date_prolongation" value="" aria-label="Date de prolongation">
                      </div>
                      @endif
                      @endif

                      <div class="grid-2-cols" style="margin-top: 1rem;">
                          <div class="form-group-custom">
                              <label for="motif_hospitalisation" class="form-label-custom">Motif</label>
                              <textarea disabled class="form-control-custom" id="motif_hospitalisation" rows="4" aria-label="Motif de l'hospitalisation">{{$donnees[0]->motifhospit}}</textarea>
                          </div>
                          <div class="form-group-custom">
                              <label for="observation" class="form-label-custom">Observations</label>
                              <textarea class="form-control-custom" id="observation" rows="4" placeholder="Observations (facultatif)" aria-label="Observations"></textarea>
                          </div>
                      </div>
                  </div>
                  @endif
              </div>

              @if(($donnees[0]->etatdemande == 'traite')||($donnees[0]->etatdemande == 'refuse'))
                    <div style="padding: 1.5rem; background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%); color: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); text-align: center; font-weight: 700; animation: slideInUp 0.4s ease-out;">
                        <i class="ti ti-info-circle"></i> La demande a été déjà traitée
                    </div>
              @else
                    @if(($donnees[0]->login_traitement_en_cours)&&($donnees[0]->login_traitement_en_cours != session()->get('userdata')['user_name']))
                        <div style="padding: 1.5rem; background: linear-gradient(135deg, var(--info) 0%, #751d23 100%); color: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); text-align: center; font-weight: 700; animation: slideInUp 0.4s ease-out;">
                            <i class="ti ti-clock"></i> <strong>{{$donnees[0]->login_traitement_en_cours}}</strong> est en train de traiter la demande...
                        </div>
                    @else
                    <div class="action-buttons">
                            <span id="span_bouton_valider_demande_hospit_matern">
                                <button onclick="valider_demande_hospit_maternite_soins_dentaires();" type="button" class="btn-custom btn-success-custom" aria-label="Valider la demande">
                                    <i class="ti ti-check"></i> Valider
                                </button>
                            </span>
                            <button data-bs-target="#modal_motif_refus" data-bs-toggle="modal" type="button" class="btn-custom btn-danger-custom" aria-label="Refuser la demande">
                                <i class="ti ti-x"></i> Refuser
                            </button>
                            @if(!$donnees[0]->login_marquage)
                            <button title="Marquer cette prise en charge (À ne pas traiter pour l'instant)" type="button" class="btn-custom btn-warning-custom" data-bs-target="#modal_marquage_demande" data-bs-toggle="modal" aria-label="Marquer la demande">
                                <i class="ti ti-flag"></i> Marquer
                            </button>
                            @endif
                    </div>
                    @endif
                @endif
        </div>

      <aside class="treatment-guide" aria-labelledby="treatment-guide-title">
          <div class="treatment-guide__heading">
              <span class="treatment-guide__icon"><i class="ti ti-list-check" aria-hidden="true"></i></span>
              <div>
                  <span class="treatment-guide__eyebrow">Guide rapide</span>
                  <h2 class="treatment-guide__title" id="treatment-guide-title">Traiter la demande</h2>
              </div>
          </div>
          <ol class="treatment-guide__steps">
              <li class="treatment-guide__step">
                  <span class="treatment-guide__number">01</span>
                  <div>
                      <strong>Confirmer l’identité</strong>
                      <p>Vérifiez le matricule et les informations du patient affichées en haut.</p>
                  </div>
              </li>
              <li class="treatment-guide__step">
                  <span class="treatment-guide__number">02</span>
                  <div>
                      <strong>Consulter l’historique</strong>
                      <p>Définissez une période puis utilisez le bouton de vérification.</p>
                  </div>
              </li>
              <li class="treatment-guide__step">
                  <span class="treatment-guide__number">03</span>
                  <div>
                      <strong>Vérifier la couverture</strong>
                      <p>Consultez la garantie, le taux de remboursement et les plafonds.</p>
                  </div>
              </li>
              <li class="treatment-guide__step">
                  <span class="treatment-guide__number">04</span>
                  <div>
                      <strong>Compléter le traitement</strong>
                      <p>Renseignez les montants, dates et observations selon le type de demande.</p>
                  </div>
              </li>
              <li class="treatment-guide__step">
                  <span class="treatment-guide__number">05</span>
                  <div>
                      <strong>Prendre une décision</strong>
                      <p>Validez ou refusez la demande. Utilisez « Marquer » pour un suivi différé.</p>
                  </div>
              </li>
          </ol>
          <p class="treatment-guide__note"><i class="ti ti-info-circle" aria-hidden="true"></i>Sur petit écran, le guide passe sous le formulaire pour conserver sa largeur.</p>
      </aside>

      <div class="col-xl-4 col-lg-5 col-md-5 order-0 order-md-1">
          <div class="sidebar-card">
              <div class="card-header-custom">
                  <h3>
                      <i class="ti ti-user-check"></i>
                      Informations du Patient
                  </h3>
              </div>

              <div style="padding: 1.5rem; text-align: center;">
                  <img class="patient-photo" src="{{photo_assure($donnees[0]->matricule)}}" alt="Photo du patient {{$donnees[0]->nomassure}}" />

                  <div class="patient-info">
                      <div class="patient-matricule">{{$donnees[0]->matricule}}</div>
                      <div class="patient-name">{{$donnees[0]->nomassure}}</div>
                      <div class="patient-birth">
                          <i class="ti ti-calendar"></i> {{date_fr($donnees[0]->datenais)}}
                      </div>
                  </div>
              </div>

              <div style="padding: 0;">
                  <ul class="info-list">
                      <li>
                          <div class="info-label"><i class="ti ti-phone"></i> Contact</div>
                          <div class="info-value">{{$donnees[0]->contact_patient}}</div>
                      </li>
                      <li>
                          <div class="info-label"><i class="ti ti-users"></i> Adhérent</div>
                          <div class="info-value">{{$all_model->recherche_adherent_principal($donnees[0]->numfam)[0]->nomassure}}</div>
                      </li>
                      <li>
                          <div class="info-label"><i class="ti ti-phone"></i> Tél. Adhérent</div>
                          <div class="info-value">{{$all_model->recherche_adherent_principal($donnees[0]->numfam)[0]->tel}}</div>
                      </li>
                      <li>
                          <div class="info-label"><i class="ti ti-building"></i> Client</div>
                          <div class="info-value">{{$all_model->recherche_adherent_principal($donnees[0]->numfam)[0]->nomcli}}</div>
                      </li>
                  </ul>
              </div>
          </div>

      </div>
</div>
<div id="div_retour" class="col-12"></div>

<input type="hidden" id="type_prise_en_charge" value="{{$type_historique}}">
<input type="hidden" id="num_demande" value="{{$num_demande}}">
<input type="hidden" id="contact_patient" value="{{$donnees[0]->contact_patient}}">
<input type="hidden" id="codgaran" value="{{$codgaran}}">
<input type="hidden" id="natpch" value="{{$natpch}}">
<input type="hidden" id="typepch" value="{{$typepch}}">
<input type="hidden" id="taux" value="{{$taux}}">
<input type="hidden" id="matricule" value="{{$donnees[0]->matricule}}">
<input type="hidden" id="codcomp" value="{{$donnees[0]->codcomp}}">
<input type="hidden" id="codpresta" value="{{$donnees[0]->codpresta}}">

<button style="display: none;" id="btn_modal_conso_dentaire" data-bs-target="#modal_conso_dentaire" data-bs-toggle="modal"></button>
@if($radical_demande == 'SD')
    <script>
        $("#btn_modal_conso_dentaire")[0].click();
    </script>
@endif

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $('#span_bouton_valider_demande_hospit_matern').hide();
</script>

<script>
    $(document).ready(function(){
        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });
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
</script>

<!-- Modal refuser demande -->
<button style="display: none;" id="btn_modal_traitement" data-bs-target="#modal_motif_refus" data-bs-toggle="modal"></button>
<div class="modal fade" id="modal_motif_refus" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-custom">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    <i class="ti ti-x"></i> Refuser la demande
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="form-group-custom">
                    <label for="motif_refus" class="form-label-custom">Motif du refus *</label>
                    <textarea class="textarea-custom" id="motif_refus" rows="5" placeholder="Saisissez le motif du refus..." aria-label="Motif du refus"></textarea>
                    <span id="erreur_motif_refus" style="color: var(--danger); font-size: 12px; display: block; margin-top: 0.5rem;"></span>
                </div>
            </div>
            <div class="modal-footer" style="padding: 1rem; border-top: 1px solid var(--gray-200); gap: 0.75rem;">
                <button type="button" class="btn-custom btn-danger-custom" onclick="refuser_demande();" aria-label="Valider le refus">
                    <i class="ti ti-check"></i> Valider le refus
                </button>
                <button type="button" class="btn-custom" style="background: var(--gray-300); color: var(--dark);" data-bs-dismiss="modal" aria-label="Annuler">
                    <i class="ti ti-x"></i> Annuler
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal marquage -->
<div class="modal fade" id="modal_marquage_demande" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-custom">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ti ti-flag"></i> Marquer la demande
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="form-group-custom">
                    <label for="obs_marquage" class="form-label-custom">Observation (Facultatif)</label>
                    <textarea class="textarea-custom" id="obs_marquage" rows="5" placeholder="Saisissez une observation..." aria-label="Observation du marquage"></textarea>
                    <span id="erreur_obs_marquage" style="color: var(--danger); font-size: 12px; display: block; margin-top: 0.5rem;"></span>
                </div>
            </div>
            <div class="modal-footer" style="padding: 1rem; border-top: 1px solid var(--gray-200); gap: 0.75rem;">
                <button type="button" class="btn-custom btn-warning-custom" onclick="enregistre_marquage();" aria-label="Marquer la demande">
                    <i class="ti ti-flag"></i> Marquer
                </button>
                <button type="button" class="btn-custom" style="background: var(--gray-300); color: var(--dark);" data-bs-dismiss="modal" aria-label="Annuler">
                    <i class="ti ti-x"></i> Annuler
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Consommation dentaire -->
<div class="modal fade" id="modal_conso_dentaire" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-custom">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ti ti-alert-circle"></i> Informations Dentaires
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div style="padding: 1rem; background:#d97706; color: white; border-radius: var(--radius); text-align: center;">
                        <div style="font-size: 13px; opacity: 0.9; margin-bottom: 0.5rem;">CONSOMMATION DENTAIRE EN {{date('Y')}}</div>
                        <div style="font-size: 20px; font-weight: 700;">{{number_format(@$conso_dentaire, 0, ',', '.')}} F</div>
                    </div>

                    <div style="padding: 1rem; background: var(--primary); color: white; border-radius: var(--radius); text-align: center;">
                        <div style="font-size: 13px; opacity: 0.9; margin-bottom: 0.5rem;">PLAFOND DENTAIRE INDIVIDUEL</div>
                        <div style="font-size: 20px; font-weight: 700;">{{number_format(@$plafond_dentaire, 0, ',', '.')}} F</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="padding: 1rem; border-top: 1px solid var(--gray-200);">
                <button type="button" class="btn-custom btn-success-custom" data-bs-dismiss="modal" aria-label="Continuer le traitement">
                    <i class="ti ti-check"></i> Continuer
                </button>
            </div>
        </div>
    </div>
</div>
