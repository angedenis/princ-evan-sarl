@php
    use App\Models\All_model;
    $all_model = new All_model();

    $typepch = "";
    if(count($all_model->get_garantieproduit_infos($donnees[0]->codprod, codgaran_natpch_prischar(explode('/', $num_demande)[0])['garantie'])) === 0)
    {
        $taux = 0;
        $taux_pub = 0;
        $taux_pol = 0;
    }else
    {
        if($donnees[0]->codtypets == 1)
        {
            $taux = $all_model->get_garantieproduit_infos($donnees[0]->codprod, codgaran_natpch_prischar(explode('/', $num_demande)[0])['garantie'])[0]->tauxpol;
        }else{$taux = $all_model->get_garantieproduit_infos($donnees[0]->codprod, codgaran_natpch_prischar(explode('/', $num_demande)[0])['garantie'])[0]->tauxpub;}

        $taux_pol = $all_model->get_garantieproduit_infos($donnees[0]->codprod, codgaran_natpch_prischar(explode('/', $num_demande)[0])['garantie'])[0]->tauxpol;
        $taux_pub = $all_model->get_garantieproduit_infos($donnees[0]->codprod, codgaran_natpch_prischar(explode('/', $num_demande)[0])['garantie'])[0]->tauxpub;
    }

    if($donnees[0]->verdict == 1){$verdict_appel = "Contact joignable";}
    if($donnees[0]->verdict == 2){$verdict_appel = "Contact injoignable";}

    $exiger_tarif = 'non';

    # SELECTION DES PATHOLOGIES
    $patho_chronique_declarees = $all_model->selectionne_les_pathologies_assure($donnees[0]->matricule);

    // VERIFIER SI LA FAMIILLE ETAIT ASSUREE AVANT DE SOUSCRIRE A SOGEMAD
    $nbre_replik = $all_model->check_replik($donnees[0]->numfam);

    # TARIFS DU PRESTATAIRE
    # TARIF AM
    if($donnees[0]->tarif_AM == 1)
    {
        $button_affiche_tarif_am = '<button type="button" class="btn btn-outline-success waves-effect" style="box-shadow: var(--shadow-sm); border-radius: var(--radius);">
                                        Tarif Mutualiste &nbsp;
                                        <span class="badge badge-center bg-success"><i class="ti ti-check"></i></span>
                                    </button>';
    }else
    {
        $button_affiche_tarif_am = '<button type="button" class="btn btn-outline-dark waves-effect" style="box-shadow: var(--shadow-sm); border-radius: var(--radius);">
                                        Tarif Mutualiste &nbsp;
                                        <span class="badge badge-center bg-dark"><i class="ti ti-x"></i></span>
                                    </button>';
    }

    # TARIF AP
    if($donnees[0]->tarif_AP == 1)
    {
        $button_affiche_tarif_ap = '<button type="button" class="btn btn-outline-success waves-effect" style="box-shadow: var(--shadow-sm); border-radius: var(--radius);">
                                        Tarif Assurance &nbsp;
                                        <span class="badge badge-center bg-success"><i class="ti ti-check"></i></span>
                                    </button>';
    }else
    {
        $button_affiche_tarif_ap = '<button type="button" class="btn btn-outline-dark waves-effect" style="box-shadow: var(--shadow-sm); border-radius: var(--radius);">
                                        Tarif Assurance &nbsp;
                                        <span class="badge badge-center bg-dark"><i class="ti ti-x"></i></span>
                                    </button>';
    }

@endphp

<style>

:root {
    --primary: #3b82f6; /* Bleu moderne */
    --primary-light: #e0e7ff; /* Bleu très clair */
    --primary-dark: #1e40af; /* Bleu foncé */
    --secondary: #f59e42; /* Orange doux */
    --success: #22c55e; /* Vert succès */
    --danger: #ef4444; /* Rouge erreur */
    --warning: #fbbf24; /* Jaune */
    --info: #38bdf8; /* Bleu info */
    --dark: #22223b; /* Gris foncé */
    --gray-50: #f8fafc;
    --gray-100: #f1f5f9;
    --gray-200: #e2e8f0;
    --gray-300: #cbd5e1;
    --gray-600: #64748b;
    --gray-700: #334155;
    --radius: 8px;
    --radius-lg: 12px;
    --transition: 0.3s cubic-bezier(0.4,0,0.2,1);
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.04);
    --shadow-md: 0 4px 12px 0 rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.12);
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

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

body {
    background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
}

.container-xxl {
    animation: fadeIn 0.5s ease-out;
}

.breadcrumb-section {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 0;
    font-size: 14px;
    animation: slideInUp 0.4s ease-out;
}

.breadcrumb-section a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    transition: var(--transition);
    cursor: pointer;
}

.breadcrumb-section a:hover {
    color: var(--primary-dark);
}

.breadcrumb-section .separator {
    color: var(--gray-300);
}

.request-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background:  #0891b2;
    color: white;
    border-radius: var(--radius);
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    box-shadow: var(--shadow-md);
}

.request-badge:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.main-card {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    border: none;
    overflow: hidden;
    animation: slideInUp 0.4s ease-out;
    margin-bottom: 1.5rem;
    transition: var(--transition);
}

.main-card:hover {
    box-shadow: var(--shadow-lg);
}

.card-header-custom {
    background: var(--primary);
    border-bottom: 2px solid var(--primary);
    padding: 1.5rem;
    margin: 0;
}

.card-header-custom h3 {
    color: #fff;
    margin: 0;
    font-weight: 700;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.section-divider {
    padding: 1.5rem;
    border-top: 2px dashed var(--gray-300);
    margin-top: 1.5rem;
}

.section-divider-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: var(--gray-900);
    font-weight: 700;
    font-size: 15px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.section-content {
    padding: 1.5rem;
    background: var(--gray-50);
    border-radius: var(--radius);
    margin-top: 1rem;
}

.info-button {
    width: 100%;
    padding: 0.75rem 1rem;
    border-radius: var(--radius);
    font-weight: 600;
    font-size: 14px;
    border: none;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    box-shadow: var(--shadow-sm);
    margin-bottom: 0.75rem;
}

.info-button.success {
    background:  #16a34a;
    color: white;
}

.info-button.danger {
    background: var(--gray-600);
    color: white;
}

.info-button:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.form-group-custom {
    margin-bottom: 1rem;
    display: flex;
    flex-direction: column;
}

.form-label-custom {
    display: block;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.75rem;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    line-height: 1.2;
}

.form-control-custom {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid var(--gray-300);
    border-radius: var(--radius);
    font-size: 14px;
    font-weight: 600;
    color: var(--gray-900);
    transition: var(--transition);
    background: white;
}

.form-control-custom:focus {
    outline: none;
    border-color: var(--gray-900);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.badge-info {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--primary);
    color: white;
    border-radius: var(--radius);
    font-weight: 600;
    font-size: 14px;
    box-shadow: var(--shadow-sm);
    min-height: 40px;
    min-width: 150px;
    text-align: center;
}

.grid-3-cols {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    align-items: start;
}

.sidebar-card {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    overflow: hidden;
    animation: slideInUp 0.4s ease-out 0.1s both;
    transition: var(--transition);
}

.sidebar-card:hover {
    box-shadow: var(--shadow-lg);
}

.patient-photo {
    width: 100%;
    height: auto;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    border: 3px solid var(--primary-light);
    transition: var(--transition);
    margin-bottom: 1rem;
}

.patient-photo:hover {
    transform: scale(1.05);
}

.patient-photo {
    width: 150px;
    height: 170px;
    
    object-fit: cover;
    box-shadow: var(--shadow-sm);
    border: 2px solid var(--primary-light);
    margin: 0 auto 1rem;
    background: var(--gray-100);
    display: block;
    transition: var(--transition);
}
.patient-photo:hover {
    transform: scale(1.05);
}

.patient-matricule {
    color: var(--danger);
    font-weight: 700;
    font-size: 16px;
    margin-bottom: 0.5rem;
}

.patient-birth {
    font-size: 13px;
    color: var(--gray-600);
}

.info-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.info-list li {
    padding: 1rem;
    border-bottom: 1px solid var(--gray-200);
    display: grid;
    grid-template-columns: 40% 1fr;
    gap: 1rem;
}

.info-list li:last-child {
    border-bottom: none;
}

.info-label {
    font-weight: 700;
    color: var(--dark);
    font-size: 13px;
}

.info-value {
    font-weight: 600;
    color: var(--gray-700);
}

.action-buttons {
    display: flex;
    gap: 0.75rem;
    padding: 1.5rem;
    background: var(--gray-50);
    border-radius: var(--radius);
    flex-wrap: wrap;
    margin-top: 1rem;
    animation: slideInUp 0.4s ease-out;
}

.btn-custom {
    flex: 1;
    min-width: 150px;
    padding: 0.75rem 1rem;
    border: none;
    border-radius: var(--radius);
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    box-shadow: var(--shadow-sm);
}

.btn-custom:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.btn-success-custom {
    background:  #16a34a;
    color: white;
}

.btn-danger-custom {
    background:  #dc2626;
    color: white;
}

.btn-warning-custom {
    background:  #d97706;
    color: white;
}

.modal-custom {
    border-radius: var(--radius-lg);
    border: none;
    box-shadow: var(--shadow-xl);
}

.modal-custom .modal-header {
    background:  rgba(118, 75, 162, 0.08);
    border-bottom: 2px solid var(--primary);
}

.modal-custom .modal-title {
    color: var(--primary);
    font-weight: 700;
}

.textarea-custom {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid var(--gray-300);
    border-radius: var(--radius);
    font-family: inherit;
    font-size: 14px;
    resize: vertical;
    transition: var(--transition);
}

.textarea-custom:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

@media (max-width: 1024px) {
    .grid-3-cols {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .action-buttons {
        flex-direction: column;
    }
    .btn-custom {
        min-width: unset;
    }
    .breadcrumb-section {
        flex-direction: column;
        align-items: flex-start;
    }
    .patient-photo {
        width: 70px;
        height: 70px;
    }
}


</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="breadcrumb-section">
        <a onclick="appelle_page('accueil')" title="Retour à l'accueil">
            <i class="ti ti-home"></i> Accueil
        </a>
        <span class="separator">/</span>
        <a onclick="appelle_page('traiter_demandes')" title="Retour aux demandes">
            <i class="ti ti-clipboard-list"></i> Traiter les demandes
        </a>
        <span class="separator">/</span>
        <i class='ti ti-edit'></i>
        <strong>{{$bandeau}}</strong>
        <span class="request-badge" onclick="traiter_demande('analyse_radio', '{{$num_demande}}');" title="Actualiser les données">
            {{$num_demande}}
            <i class='ti ti-refresh'></i>
        </span>
    </div>

    <div class="row">
        <div id="div_envoi_sms_demande_traitee" class="col-xl-8 col-lg-7 col-md-7 order-1 order-md-0">
            <div class="main-card">
                <div class="card-header-custom">
                    <h3>
                        <i class="ti ti-stethoscope"></i>
                        Informations du Prestataire
                    </h3>
                </div>

                <div style="padding: 1.5rem; text-align: center; border-bottom: 1px solid var(--gray-200);">
                    <div style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 0.5rem;">
                        {{$donnees[0]->nompresta ?? ""}}
                    </div>
                </div>

                <div class="section-divider">
                    <div class="section-divider-title">
                        <i class="ti ti-discount-2"></i> Tarifs du prestataire
                    </div>
                </div>

                <div class="section-content">
                    <div class="grid-3-cols" style="gap: 1.5rem;">
                        <div>
                            {!! $button_affiche_tarif_am !!}
                        </div>
                        <div>
                            {!! $button_affiche_tarif_ap !!}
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
                        <i class="ti ti-phone"></i> Verdict d'appel
                    </div>
                </div>

                <div class="section-content">
                    <div class="grid-3-cols">
                        <div>
                            <label class="form-label-custom">Verdict</label>
                            <span class="badge-info">{{$verdict_appel ?? ""}}</span>
                        </div>
                        <div>
                            <label class="form-label-custom">Date d'appel</label>
                            <span class="badge-info">{{date_fr($donnees[0]->date_appel) ?? ""}}</span>
                        </div>
                        <div>
                            <label class="form-label-custom">Heure appel</label>
                            <span class="badge-info">{{$donnees[0]->heure_appel ?? ""}}</span>
                        </div>
                        <div>
                            <label class="form-label-custom">Observation</label>
                            <span class="badge-info">{{$donnees[0]->observation ?? ""}}</span>
                        </div>
                    </div>
                </div>

                @if(count($patho_chronique_declarees) > 0)
                <div class="section-divider">
                    <div class="section-divider-title">
                        <i class="ti ti-alert-triangle"></i> Pathologies déclarées
                    </div>
                </div>

                <div class="section-content">
                    @foreach($patho_chronique_declarees as $value)
                    <div style="margin-bottom: 0.75rem;">
                        <span class="badge-info"><span style="color: #fff;">[{{$value->codpat ?? ""}}]</span> {{$value->libelle ?? ""}}</span>
                    </div>
                    @endforeach
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--gray-300);">
                        <div class="grid-3-cols">
                            <div>
                                <label class="form-label-custom">Accord patho</label>
                                @if($donnees[0]->accord_patho == 1)
                                <span class="badge-info">MAJORATION ACCORDÉE</span>
                                @elseif($donnees[0]->accord_patho == 2)
                                <span class="badge-info" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">MAJORATION REFUSÉE</span>
                                @elseif($donnees[0]->accord_patho == 3)
                                <span class="badge-info" style="background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);">MAJORATION ANNULÉE</span>
                                @elseif($donnees[0]->accord_patho == 4)
                                <span class="badge-info" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);">ACCORD 24H</span>
                                @endif
                            </div>
                            <div>
                                <label class="form-label-custom">Date début patho</label>
                                <span class="badge-info">{{$donnees[0]->date_debut_patho}}</span>
                            </div>
                            @if($donnees[0]->accord_patho == 2)
                            <div>
                                <label class="form-label-custom">Date fin patho</label>
                                <span class="badge-info">{{$donnees[0]->date_fin_patho}}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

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
                            <button onclick="verifier_historique('analyse_radio', '{{$donnees[0]->matricule}}');" type="button" class="btn-custom btn-success-custom" data-bs-toggle="modal" data-bs-target="#exLargeModal" aria-label="Vérifier l'historique du patient">
                                <i class="ti ti-history"></i> Vérifier
                            </button>
                        </div>
                    </div>
                </div>

                <div class="section-divider">
                    <div class="section-divider-title">
                        <i class="ti ti-user-md"></i> Médecin & renseignement clinique
                    </div>
                </div>

                <div class="section-content">
                    <div class="grid-3-cols">
                        <div class="form-group-custom">
                            <label class="form-label-custom">Médecin traitant</label>
                            <span class="badge-info">{{$donnees[0]->medecin ?? "-"}}</span>
                        </div>
                        <div class="form-group-custom">
                            <label class="form-label-custom">Spécialité du médecin</label>
                            <span class="badge-info">{{$donnees[0]->specialitemed ?? "-"}}</span>
                        </div>
                    </div>
                    <div class="form-group-custom">
                        <label for="renseigclini" class="form-label-custom">Renseignement clinique</label>
                        <textarea disabled class="form-control-custom" id="renseigclini" rows="4" aria-label="Renseignement clinique">{{$donnees[0]->renseigclini ?? ""}}</textarea>
                    </div>
                </div>

                <div class="section-divider">
                    <div class="section-divider-title">
                        <i class="ti ti-microscope"></i> Examens demandés
                    </div>
                </div>

                <div class="section-content">
                    <div style ="height: 250px;">
                        <select id="examens_valides" class="select2 form-select select2-hidden-accessible" multiple="" style='height: 50px;'>
                            @foreach($examens_demandes as $value)
                                @php $montant = $value->valeur_b_z_montant_applique; @endphp
                                <option value="{{$value->numdemande}}|{{$value->numexam}}|{{$value->denomination}}|{{$value->cot}}|{{$value->valeur_b_z_montant_souscrit}}|{{$value->valeur_b_z_montant_applique}}|{{$montant}}" data-select2-id="{{$value->idexamdemande}}" selected>{{$value->denomination}} : {{$montant}}F.CFA</option>
                                @php if($montant == 0){$exiger_tarif = 'oui';} @endphp
                            @endforeach
                        </select>
                        <script>
        $(document).ready(function() {
            $('#examens_valides').select2({
                dropdownParent: $('#examens_valides').parent()
            });
        });
    </script>
                    </div>
                </div>
            </div>

            @if(($donnees[0]->etatdemande == 'traite')||($donnees[0]->etatdemande == 'refuse'))
                <div style="padding: 1.5rem; background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%); color: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); text-align: center; font-weight: 700; animation: slideInUp 0.4s ease-out;">
                    <i class="ti ti-info-circle"></i> La demande a été déjà traitée
                </div>
            @else
                @if(($donnees[0]->login_traitement_en_cours)&&($donnees[0]->login_traitement_en_cours != session()->get('userdata')['user_name']))
                    <div style="padding: 1.5rem; background: linear-gradient(135deg, var(--info) 0%, #0891b2 100%); color: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); text-align: center; font-weight: 700; animation: slideInUp 0.4s ease-out;">
                        <i class="ti ti-clock"></i> <strong>{{$donnees[0]->login_traitement_en_cours}}</strong> est en train de traiter la demande...
                    </div>
                @else
                <div class="action-buttons">
                    <span id="span_bouton_valider_demande_hospit_matern">
                        <button onclick="valider_demande_analyse_radio();" type="button" class="btn-custom btn-success-custom" aria-label="Valider la demande">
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

            <div class="sidebar-card">
                <div class="card-header-custom">
                    <h3>
                        <i class="ti ti-document-text"></i>
                        Détails du Dossier
                    </h3>
                </div>

                <div style="padding: 0;">
                    <ul class="info-list">
                        <li>
                            <div class="info-label">Famille</div>
                            <div class="info-value">{{$donnees[0]->numfam}}</div>
                        </li>
                        <li>
                            <div class="info-label">Membre</div>
                            <div class="info-value">{{$donnees[0]->numembr}}</div>
                        </li>
                        <li>
                            <div class="info-label">Police</div>
                            <div class="info-value">{{$donnees[0]->polrempl}}</div>
                        </li>
                        <li>
                            <div class="info-label">Produit</div>
                            <div class="info-value">{{$donnees[0]->libprod ?? '-'}}</div>
                        </li>
                        <li>
                            <div class="info-label">Taux Public</div>
                            <div class="info-value">{{$taux_pub}}%</div>
                        </li>
                        <li>
                            <div class="info-label">Taux Privé</div>
                            <div class="info-value">{{$taux_pol}}%</div>
                        </li>
                        <li>
                            <div class="info-label">Adhésion</div>
                            <div class="info-value">{{date_fr($donnees[0]->datadh)}}</div>
                        </li>
                        <li>
                            <div class="info-label">Incorporation</div>
                            <div class="info-value">{{date_fr($donnees[0]->dateincorp)}}</div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="type_prise_en_charge" value="analyse_radio">
<input class="form-control" type="hidden" value="{{$taux ?? ''}}" id="taux">
<input class="form-control" type="hidden" value="{{$num_demande ?? ''}}" id="num_demande">
<input type="hidden" id="contact_patient" value="{{$donnees[0]->contact_patient ?? ''}}">
<input type="hidden" id="codpresta" value="{{$donnees[0]->codpresta ?? ''}}">
<input type="hidden" id="matricule" value="{{$donnees[0]->matricule ?? ''}}">
<input type="hidden" id="codcomp" value="{{$donnees[0]->codcomp ?? ''}}">
<input class="form-control" type="hidden" value="{{$donnees[0]->medecin ?? ''}}" id="medecin">
<input class="form-control" type="hidden" value="{{$donnees[0]->specialitemed ?? ''}}" id="specialitemed">
<input class="form-control" type="hidden" value="{{$donnees[0]->renseigclini ?? ''}}" id="renseigclini">
<input class="form-control" type="hidden" value="{{$exiger_tarif ?? ''}}" id="exiger_tarif">
<input type="hidden" id="montant_psang_souscrit" value="{{$donnees[0]->montant_psang_souscrit ?? ''}}">
<input type="hidden" id="montant_psang_applique" value="{{$donnees[0]->montant_psang_applique ?? ''}}">

<div id="div_retour" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $('#span_bouton_valider_demande_hospit_matern').hide();
</script>

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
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
