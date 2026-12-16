<style>

:root {
    --primary: #3b82f6; /* Bleu principal moderne */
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
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.04);
    --shadow-md: 0 4px 12px 0 rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.12);
}

@keyframes slideInLeft {
    from { opacity: 0; transform: translateX(20px); }
    to { opacity: 1; transform: translateX(0); }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.offcanvas-header {
    background: #fff;
    border-bottom: 2px solid var(--primary);
    padding: 1.5rem;
}

.offcanvas-body {
    background: #fff;
    padding: 1.5rem;
}

.badge-header {
    background: var(--primary);

    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: var(--radius);
    font-weight: 700;
    box-shadow: var(--shadow-md);
    animation: slideInLeft 0.4s ease-out;
}

.section-card {
    background: white;
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    margin-bottom: 1rem;
    box-shadow: var(--shadow-sm);
    border-left: 4px solid var(--primary);
    animation: slideInLeft 0.4s ease-out;
    transition: var(--transition);
}

.section-card:hover {
    box-shadow: var(--shadow-md);
    transform: translateY(-2px);
}

.section-title {
    font-weight: 700;
    color: #000000;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px dashed var(--primary-light);
}

.patient-photo {
    width: 110px;
    height: 100px;


    box-shadow: var(--shadow-sm);
    border: 2px solid var(--primary-light);
    margin: 0 auto 1rem;
    background: var(--gray-100);
}

.patient-info-text {
    text-align: center;
}

.patient-matricule {
    color: var(--danger);
    font-weight: 700;
    font-size: 14px;
    margin-bottom: 0.5rem;
}

.patient-name {
    color: var(--dark);
    font-weight: 700;
    font-size: 15px;
    margin: 0;
}

.exam-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: #c1f3ff;
    color: black;
    border-radius: var(--radius);
    font-weight: 600;
    font-size: 15px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 0.5rem;
    animation: fadeIn 0.3s ease-out;
}

.form-label-custom {
    font-weight: 700;
    color: #000000;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-control-custom {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid var(--gray-300);
    border-radius: var(--radius);
    font-size: 13px;
    font-weight: 600;
    color: #000000;
    transition: var(--transition);
    background: white;
}

.form-control-custom:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.select-custom {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid var(--gray-300);
    border-radius: var(--radius);
    font-size: 13px;
    font-weight: 600;
    color: #000000;
    transition: var(--transition);
    background: white;
}

.select-custom:focus {
    outline: none;
    border-color: #000000;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.switch-modern {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: var(--gray-50);
    border-radius: var(--radius);
    border: 1px solid var(--gray-200);
}

.switch-label-text {
    font-weight: 600;
    color: var(--dark);
    font-size: 13px;
    flex: 1;
}

.checkbox-toggle {
    width: 50px;
    height: 28px;
    background: var(--gray-300);
    border-radius: 14px;
    position: relative;
    cursor: pointer;
    transition: var(--transition);
    border: none;
    padding: 0;
    display: flex;
    align-items: center;
    box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
}

.checkbox-toggle.checked {
    background: #16a34a;
}

.checkbox-toggle input {
    display: none;
}

.checkbox-toggle::after {
    content: '';
    position: absolute;
    width: 24px;
    height: 24px;
    background: white;
    border-radius: 50%;
    top: 2px;
    left: 2px;
    transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.checkbox-toggle.checked::after {
    left: 24px;
}

.btn-primary-custom {
    width: 100%;
    padding: 0.9rem 1.5rem;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: var(--radius);
    font-weight: 700;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    cursor: pointer;
    transition: var(--transition);
    box-shadow: var(--shadow-md);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.btn-secondary-custom {
    width: 100%;
    padding: 0.75rem 1rem;
    background: var(--gray-100);
    color: var(--primary);
    border: 2px solid var(--primary);
    border-radius: var(--radius);
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    transition: var(--transition);
}

.btn-secondary-custom:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-2px);
}

.hidden-section {
    display: none;
    animation: fadeIn 0.3s ease-out;
}

.visible-section {
    display: block;
    animation: fadeIn 0.3s ease-out;
}

.error-text {
    color: var(--danger);
    font-size: 11px;
    font-weight: 600;
    margin-top: 0.25rem;
    display: block;
}

.exam-list {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group-custom {
    margin-bottom: 1rem;
}

@media (max-width: 768px) {
    .offcanvas {
        width: 100% !important;
    }
    .patient-photo {
        width: 70px;
        height: 70px;
    }
}
</style>

<div class="offcanvas-header">
    <span class="badge-header">
        <i class="ti ti-clipboard-check"></i> Prise en charge: {{$numbon ?? ''}}
    </span>
    <button id="btn_ferme_offcanvas" style="color: black; border: none; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: var(--transition);" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
        <i class="ti ti-x" style="font-size: 18px;"></i>
    </button>
</div>

<div id="div_body_offcanvas" class="offcanvas-body my-auto mx-0 flex-grow-0">
    <!-- Section Patient -->
    <div class="section-card">
        <div class="section-title">
            <i class="ti ti-user-check"></i> Informations du Patient
        </div>
        <div style="text-align: center;">
            <img class="patient-photo" src="{{photo_assure($matricule)}}" alt="Photo patient" />
            <div class="patient-info-text">
                <div class="patient-matricule">
                    <i class="ti ti-id-badge"></i> {{$matricule ?? ''}}
                </div>
                <h5 class="patient-name">{{$nomassure ?? ''}}</h5>
            </div>
        </div>
    </div>

    <!-- Section Examens -->
    <div class="section-card">
        <div class="section-title">
            <i class="ti ti-microscope"></i> Examens Demandés
        </div>
        <div class="exam-list">
            @foreach($examens_demandes as $value)
            <span class="exam-badge">
                <i class="ti ti-check"></i> {{$value->denomination}}
            </span>
            @endforeach
        </div>
    </div>

    <!-- Section Historique -->
    <div class="section-card">
        <div class="section-title">
            <i class="ti ti-history"></i> Vérification de l'Historique
        </div>
        <div class="switch-modern">
            <span class="switch-label-text">Historique du patient (facultatif)</span>
            <input id="chekbox_historique" type="checkbox" class="checkbox-toggle-input" style="display: none;">
            <label for="chekbox_historique" class="checkbox-toggle"></label>
        </div>

        <div id="div_form_historique" class="hidden-section" style="margin-top: 1rem;">
            <div class="form-group-custom">
                <label class="form-label-custom">
                    <i class="ti ti-calendar-start"></i> Date de Début
                </label>
                <input class="form-control-custom" type="date" id="date_debut">
            </div>
            <div class="form-group-custom">
                <label class="form-label-custom">
                    <i class="ti ti-calendar-end"></i> Date de Fin
                </label>
                <input class="form-control-custom" type="date" id="date_fin" value="{{date('Y-m-d')}}">
            </div>
            <button style="width: 100%; padding: 0.75rem; background: linear-gradient(135deg, var(--info) 0%, #0891b2 100%); color: white; border: none; border-radius: var(--radius); font-weight: 700; font-size: 12px; cursor: pointer; transition: var(--transition); display: flex; align-items: center; justify-content: center; gap: 0.5rem;" onclick="verifier_historique('analyse_radio', '{{$matricule}}');" type="button" data-bs-toggle="modal" data-bs-target="#exLargeModal">
                <i class="ti ti-history"></i> Vérifier l'Historique
            </button>
        </div>
    </div>

    <!-- Section Verdict -->
    <div class="section-card">
        <div class="section-title">
            <i class="ti ti-gavel"></i> Sélectionnez le Verdict
        </div>
        <div class="form-group-custom">
            <label class="form-label-custom">
                <i class="ti ti-alert-circle"></i> Verdict *
            </label>
            <select onchange="selectionne_verdict();" id="verdict" class="select-custom">
                <option value="">--- Choisir un verdict ---</option>
                <option value="Contact joignable">
                    <i class="ti ti-phone"></i> Contact Joignable
                </option>
                <option value="Contact injoignable">
                    <i class="ti ti-phone-off"></i> Contact Injoignable
                </option>
                <option value="Refus direct">
                    <i class="ti ti-x"></i> Refus Direct
                </option>
            </select>
        </div>
    </div>

    <!-- Section Observation (masquée par défaut) -->
    <div id="row_observation" class="section-card hidden-section">
        <div class="section-title">
            <i class="ti ti-notes"></i> Observation
        </div>
        <div class="form-group-custom">
            <label class="form-label-custom">
                <i class="ti ti-message-circle"></i> Observation *
            </label>
            <select onchange="selectionne_observation();" id="observation_verdict" class="select-custom">
                <option value="">--- Choisir une observation ---</option>
                <option value="R.A.S">✓ R.A.S (Rien À Signaler)</option>
                <option value="Le contact saisi est celui de la clinique">📞 Le contact saisi est celui de la clinique</option>
                <option value="L'assuré ne reconnait pas les faits liés à la demande">⚠️ L'assuré ne reconnait pas les faits liés à la demande</option>
                <option value="Saisir une autre raison">📝 Autre observation à préciser</option>
            </select>
        </div>
    </div>

    <!-- Section Observation Personnalisée (masquée par défaut) -->
    <div id="div_autre_observation" class="section-card hidden-section">
        <div class="form-group-custom">
            <label class="form-label-custom">
                <i class="ti ti-edit"></i> Observation à Préciser *
            </label>
            <input class="form-control-custom" type="text" id="autre_a_preciser" placeholder="Saisissez votre observation...">
            <span id="erreur_autre_obs" class="error-text"></span>
        </div>
    </div>

    <!-- Section Motif de Refus (masquée par défaut) -->
    <div id="div_motif_refus_direct" class="section-card hidden-section">
        <div class="form-group-custom">
            <label class="form-label-custom">
                <i class="ti ti-alert-triangle"></i> Motif du Refus *
            </label>
            <input class="form-control-custom" type="text" id="motif_refus_direct" placeholder="Saisissez le motif du refus...">
            <span id="erreur_motif_refus_direct" class="error-text"></span>
        </div>
    </div>

    <!-- Bouton Enregistrement (masqué par défaut) -->
    <div id="div_btn_enreg_verdict" class="hidden-section" style="margin-top: 1.5rem;">
        <button onclick="enregistre_verdict();" type="button" class="btn-primary-custom">
            <i class="ti ti-check"></i> Enregistrer le Verdict
        </button>
    </div>

    <br>
</div>

<input type="hidden" value="{{$table ?? ''}}" id="table">
<input type="hidden" value="{{$champ_bd ?? ''}}" id="champ_bd">
<input type="hidden" value="{{$numbon ?? ''}}" id="numbon">

<script>
    let verdict = '';
    let observation_predefinie = '';

    // Initialisation complète au chargement du contenu du offcanvas
    function initializeToggle() {
        $('#row_observation').addClass('hidden-section');
        $('#div_autre_observation').addClass('hidden-section');
        $('#div_btn_enreg_verdict').addClass('hidden-section');
        $('#div_form_historique').addClass('hidden-section');
        $('#div_motif_refus_direct').addClass('hidden-section');

        // Réinitialiser le checkbox et le label
        $('#chekbox_historique').prop('checked', false);
        $('label[for="chekbox_historique"]').removeClass('checked');

        // Réinitialiser le verdict
        $('#verdict').val('');
        $('#observation_verdict').val('');
    }

    // Délégation d'événements sur le document pour les toggles
    $(document).on('change', '#chekbox_historique', function() {
        const label = $('label[for="chekbox_historique"]');

        if ($(this).is(':checked')) {
            label.addClass('checked');
            $("#div_form_historique").removeClass('hidden-section').addClass('visible-section');
        } else {
            label.removeClass('checked');
            $("#div_form_historique").removeClass('visible-section').addClass('hidden-section');
        }
    });

    // Clickable label pour le toggle avec délégation
    $(document).on('click', 'label[for="chekbox_historique"]', function(e) {
        e.preventDefault();
        const checkbox = $('#chekbox_historique');
        checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
    });

    // Initialisation au chargement de la page
    $(document).ready(function() {
        initializeToggle();

        // Réinitialiser quand le contenu du offcanvas change
        if (typeof MutationObserver !== 'undefined') {
            const targetNode = $('#div_body_offcanvas')[0];
            if (targetNode) {
                const config = { childList: true, subtree: true };
                const callback = function(mutationsList, observer) {
                    initializeToggle();
                };
                const observer = new MutationObserver(callback);
                observer.observe(targetNode, config);
            }
        }
    });

    function selectionne_verdict() {
        const verdictValue = $('#verdict').val();

        if (verdictValue === '') {
            $('#row_observation').removeClass('visible-section').addClass('hidden-section');
            $('#div_autre_observation').removeClass('visible-section').addClass('hidden-section');
            $('#div_motif_refus_direct').removeClass('visible-section').addClass('hidden-section');
            $('#div_btn_enreg_verdict').removeClass('visible-section').addClass('hidden-section');
        } else if (verdictValue === 'Contact injoignable') {
            $('#row_observation').removeClass('visible-section').addClass('hidden-section');
            $('#div_autre_observation').removeClass('visible-section').addClass('hidden-section');
            $('#div_motif_refus_direct').removeClass('visible-section').addClass('hidden-section');
            $('#div_btn_enreg_verdict').removeClass('hidden-section').addClass('visible-section');
            verdict = '2';
        } else if (verdictValue === 'Contact joignable') {
            $('#row_observation').removeClass('hidden-section').addClass('visible-section');
            $('#div_autre_observation').removeClass('visible-section').addClass('hidden-section');
            $('#div_motif_refus_direct').removeClass('visible-section').addClass('hidden-section');
            $('#div_btn_enreg_verdict').removeClass('visible-section').addClass('hidden-section');
            verdict = '1';
        } else if (verdictValue === 'Refus direct') {
            $('#row_observation').removeClass('visible-section').addClass('hidden-section');
            $('#div_autre_observation').removeClass('visible-section').addClass('hidden-section');
            $('#div_motif_refus_direct').removeClass('hidden-section').addClass('visible-section');
            $('#div_btn_enreg_verdict').removeClass('hidden-section').addClass('visible-section');
            verdict = '3';
        }
    }

    function selectionne_observation() {
        const obsValue = $('#observation_verdict').val();

        if (obsValue === '') {
            $('#row_observation').removeClass('hidden-section').addClass('visible-section');
            $('#div_autre_observation').removeClass('visible-section').addClass('hidden-section');
            $('#div_btn_enreg_verdict').removeClass('visible-section').addClass('hidden-section');
            observation_predefinie = '';
        } else if (obsValue === 'Saisir une autre raison') {
            $('#row_observation').removeClass('hidden-section').addClass('visible-section');
            $('#div_autre_observation').removeClass('hidden-section').addClass('visible-section');
            $('#div_btn_enreg_verdict').removeClass('hidden-section').addClass('visible-section');
            observation_predefinie = 'non';
        } else {
            $('#row_observation').removeClass('hidden-section').addClass('visible-section');
            $('#div_autre_observation').removeClass('visible-section').addClass('hidden-section');
            $('#div_btn_enreg_verdict').removeClass('hidden-section').addClass('visible-section');
            observation_predefinie = 'oui';
        }
    }
</script>
