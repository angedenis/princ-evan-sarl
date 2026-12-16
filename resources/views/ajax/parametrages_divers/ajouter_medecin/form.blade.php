<style>
    /* Modernisation du formulaire principal */
    .modern-card-medecin {
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.5em 1.5em 1.5em 1.5em;
        border-top: 5px solid #58b8e5;
        border-bottom: 2px solid #58b8e5;
        border-left: 2px solid #58b8e5;
        border-right: 2px solid #58b8e5;
        transition: box-shadow 0.18s;
    }
    .modern-card-medecin:hover {
        box-shadow: 0 12px 36px 0 rgba(44, 62, 80, 0.18);
    }
    .modern-breadcrumb-medecin {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1.1em 1.5em 1.1em 1.2em;
        margin-bottom: 1.2em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        display: flex;
        align-items: center;
        gap: 0.7em;
        font-size: 1.08em;
    }
    .modern-breadcrumb-medecin a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-medecin a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-medecin .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 1em;
        margin-bottom: 0.2em;
    }
    .modern-card-medecin input.form-control, .modern-card-medecin select.form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 1.08em;
        box-shadow: none;
        transition: border-color 0.2s;
    }
    .modern-card-medecin input.form-control:focus, .modern-card-medecin select.form-select:focus {
        border-color: #58b8e5;
        box-shadow: 0 0 0 2px #58b8e533;
    }
    .modern-card-medecin .modern-btn-medecin-success {
        background: linear-gradient(90deg, #22c55e 0%, #2563eb 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.08em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.65em 1.5em;
        margin-right: 0.5em;
    }
    .modern-card-medecin .modern-btn-medecin-success:hover {
        background: linear-gradient(90deg, #2563eb 0%, #22c55e 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    .modern-card-medecin .modern-btn-medecin-cancel {
        background: linear-gradient(90deg, #e11d48 0%, #fbbf24 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.08em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.65em 1.5em;
        margin-right: 0.5em;
    }
    .modern-card-medecin .modern-btn-medecin-cancel:hover {
        background: linear-gradient(90deg, #fbbf24 0%, #e11d48 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    .modern-card-medecin .modern-btn-medecin-import {
        background: linear-gradient(90deg, #38bdf8 0%, #6366f1 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.08em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.65em 1.5em;
    }
    .modern-card-medecin .modern-btn-medecin-import:hover {
        background: linear-gradient(90deg, #6366f1 0%, #38bdf8 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    .medecin-batch-tools {
        background: #f8fafc;
        border: 1px solid #dbeafe;
        border-radius: 14px;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    .medecin-table-wrap {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    .medecin-table thead {
        background: linear-gradient(90deg, #58b8e5 0%, #38bdf8 100%);
        color: #fff;
    }
    .medecin-table th,
    .medecin-table td {
        vertical-align: middle;
    }
    .medecin-line-actions .btn {
        min-width: 44px;
    }
    @media (max-width: 700px) {
        .modern-breadcrumb-medecin {
            font-size: 0.98em;
            padding: 0.7em 0.7em 0.7em 0.7em;
        }
        .modern-card-medecin {
            padding: 0.5em 0.2em 0.5em 0.2em;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="modern-breadcrumb-medecin">
        <a onclick="appelle_page('accueil')">Accueil</a> /
        <a onclick="appelle_page('parametrages_divers')"><strong>Paramétrages divers</strong></a> /
        <span style="color:#2f1c9c;"><i class="menu-icon tf-icons ti ti-stethoscope"></i> {{@$bandeau}}</span>
    </div>
    <div class="col-12">
        <div class="modern-card-medecin">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-12 d-flex align-items-center justify-content-end">
                        <button type="button" class="modern-btn-medecin-import" id="btnListeMedecins" data-bs-toggle="modal" data-bs-target="#modalListeMedecins">
                            <i class="ti ti-list"></i> Liste des médecins
                        </button>
                    </div>
                </div>
                <div class="medecin-batch-tools">
                    <div class="row g-2 align-items-end">
                        <div class="col-lg-4 col-md-6 col-12">
                            <label for="prestataire" class="form-label">Centre / prestataire commun *</label>
                            <select id="prestataire" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez</option>
                                @foreach($presta as $value)
                                    <option value="{{$value->codpresta}}">{{$value->nompresta}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="appliquer_centre_toutes_lignes" checked>
                                <label class="form-check-label fw-semibold" for="appliquer_centre_toutes_lignes">Appliquer ce centre à toutes les lignes</label>
                            </div>
                            <div class="text-muted small">Quand vous changez le centre, on vous demande si toutes les lignes doivent garder le même.</div>
                        </div>
                        <div class="col-lg-5 col-12 text-lg-end">
                            <button type="button" id="btnAjouterLigneMedecin" class="modern-btn-medecin-import px-4 px-md-5 me-2 mb-2 mb-lg-0">
                                Ajouter une ligne <i class="ti ti-plus me-1"></i>
                            </button>
                            <button type="button" onclick="enregistrer_liste_medecins();" class="modern-btn-medecin-success px-4 px-md-5 mb-2 mb-lg-0">
                                Enregistrer la liste <i class="ti ti-device-floppy me-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <form onsubmit="event.preventDefault(); return false;">
                    <div class="table-responsive medecin-table-wrap">
                        <table class="table table-hover mb-0 medecin-table" id="tableSaisieMedecins">
                            <thead>
                                <tr>
                                    <th style="min-width: 240px;">Nom du médecin *</th>
                                    <th style="min-width: 220px;">Spécialité *</th>
                                    <th style="min-width: 160px;">Numéro d'ordre</th>
                                    <th style="width: 120px;">Actif *</th>
                                    <th style="width: 90px;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyMedecinsSaisie"></tbody>
                        </table>
                    </div>
                    <div class="row g-2 mt-3">
                        <div class="col-12 d-flex flex-wrap gap-1 justify-content-between align-items-center">
                            <button onclick="appelle_page('parametrages_divers');" type="button" class="modern-btn-medecin-cancel px-4 px-md-5 flex-grow-1 flex-md-grow-0 w-30 w-md-auto my-1">
                                Annuler <i class="ti ti-x me-1"></i>
                            </button>
                            <button onclick="appelle_page('importer_medecins');" type="button" class="modern-btn-medecin-import px-4 px-md-5 flex-grow-1 flex-md-grow-0 w-30 w-md-auto my-1">
                                Importer des médecins <i class="ti ti-upload me-1"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<!-- Suppression de l'offcanvas qui s'ouvrait automatiquement -->
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_ajoute_medecin" value="{{('ajoute_medecin')}}">
<input type="hidden" id="route_liste_medecins_json" value="{{ route('liste_medecins_json') }}">
<input type="hidden" id="route_get_medecin" value="{{ route('get_medecin') }}">
<input type="hidden" id="route_modifier_medecin" value="{{ route('modifier_medecin') }}">
<input type="hidden" id="route_supprimer_medecin" value="{{ route('supprimer_medecin') }}">

<!-- Modal: Liste des médecins -->
<style>
        .modern-modal-medecin .modal-content {
                border-radius: 18px;
                background: #f8fafc;
                border: 3px solid #58b8e5;
                box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
                padding: 0;
        }
        .modern-modal-medecin .modal-header {
                background: linear-gradient(90deg, #58b8e5 0%, #38bdf8 100%);
                color: #fff;
                border-top-left-radius: 15px;
                border-top-right-radius: 15px;
                border-bottom: 2px solid #58b8e5;
                padding: 1.2em 1.5em 1.2em 1.5em;
        }
        .modern-modal-medecin .modal-title {
                font-weight: 700;
                font-size: 1.3em;
                letter-spacing: 0.5px;
        }
        .modern-modal-medecin .btn-close {
                background: #fff;
                border-radius: 50%;
                opacity: 0.8;
                transition: opacity 0.2s;
        }
        .modern-modal-medecin .btn-close:hover {
                opacity: 1;
        }
        .modern-modal-medecin .modal-body {
                padding: 2em 1.5em 1.5em 1.5em;
        }
        .modern-modal-medecin .form-label {
                font-weight: 600;
                color: #334155;
                font-size: 1em;
                margin-bottom: 0.2em;
        }
        .modern-modal-medecin .form-select {
                border-radius: 8px;
                border: 1px solid #cbd5e1;
                background: #fff;
                font-size: 1.08em;
                box-shadow: none;
                transition: border-color 0.2s;
        }
        .modern-modal-medecin .form-select:focus {
                border-color: #58b8e5;
                box-shadow: 0 0 0 2px #58b8e533;
        }
        .modern-modal-medecin .modern-btn-modal-filter {
                background: linear-gradient(90deg, #38bdf8 0%, #6366f1 100%);
                color: #fff;
                border: none;
                border-radius: 8px;
                font-weight: 600;
                font-size: 1.08em;
                box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
                transition: background 0.2s, box-shadow 0.2s;
                padding: 0.65em 1.5em;
        }
        .modern-modal-medecin .modern-btn-modal-filter:hover {
                background: linear-gradient(90deg, #6366f1 0%, #38bdf8 100%);
                color: #fff;
                box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
        }
        .modern-modal-medecin .table {
                background: #fff;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        }
        .modern-modal-medecin .table thead {
                background: linear-gradient(90deg, #58b8e5 0%, #38bdf8 100%);
                color: #fff;
        }
        .modern-modal-medecin .table th, .modern-modal-medecin .table td {
                border: none;
                padding: 12px;
                font-size: 1em;
        }
        .modern-modal-medecin .modal-footer {
                border-top: 2px solid #58b8e5;
                background: #f8fafc;
                border-bottom-left-radius: 15px;
                border-bottom-right-radius: 15px;
                padding: 1em 1.5em;
        }
        .modern-modal-medecin .btn-danger {
                border-radius: 8px;
                font-weight: 600;
                font-size: 1.08em;
                padding: 0.65em 1.5em;
        }
        @media (max-width: 700px) {
                .modern-modal-medecin .modal-body {
                        padding: 1em 0.2em 1em 0.2em;
                }
                .modern-modal-medecin .modal-header, .modern-modal-medecin .modal-footer {
                        padding: 0.7em 0.7em;
                }
        }
</style>
<div class="modal fade modern-modal-medecin" id="modalListeMedecins" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Liste des médecins</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="modal_prestataire_filter" class="form-label"><strong>Prestataire :</strong></label>
                        <select id="modal_prestataire_filter" class="select2 form-select form-select-lg">
                            <option value="0">Tous les prestataires</option>
                            @foreach($presta as $value)
                            <option value="{{$value->codpresta}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" id="btn_filter_medecins" class="modern-btn-modal-filter">
                            <i class="ti ti-search"></i> Filtrer
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover" id="tableListeMedecins">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Médecin</th>
                                <th>Spécialité</th>
                                <th>N° ordre</th>
                                <th>Prestataire</th>
                                <th>Actif</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<script>
        var dtListeMedecins = null;
        var indexLigneMedecin = 0;
        var prestataireAvantChangement = null;
        var bloquerAlertePrestataire = false;

        function htmlEscape(value) {
            return String(value === undefined || value === null ? '' : value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function toastMedecin() {
            return Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
        }

        function ligneMedecinTemplate(data) {
            data = data || {};
            var ligneId = indexLigneMedecin++;
            return `
                <tr data-ligne-medecin="${ligneId}">
                    <td>
                        <input type="hidden" class="codmed-ligne-medecin" value="${htmlEscape(data.codmed || '')}">
                        <input autocomplete="off" class="form-control nom-medecin-ligne" type="text" value="${htmlEscape(data.nomedecin || '')}" placeholder="Nom du médecin">
                    </td>
                    <td>
                        <input autocomplete="off" class="form-control specialite-ligne-medecin" type="text" value="${htmlEscape(data.specialitemed || '')}" placeholder="Spécialité">
                    </td>
                    <td>
                        <input autocomplete="off" class="form-control numero-ordre-ligne-medecin" type="text" value="${htmlEscape(data.numordre || '')}" placeholder="Numéro d'ordre">
                    </td>
                    <td>
                        <select class="select2 form-select form-select-lg actif-ligne-medecin">
                            <option value="0" ${String(data.etat) === '0' ? 'selected' : ''}>Non</option>
                            <option value="1" ${(String(data.etat) === '1' || data.etat === undefined || data.etat === null || data.etat === '') ? 'selected' : ''}>Oui</option>
                        </select>
                    </td>
                    <td class="medecin-line-actions text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-ligne-medecin" title="Supprimer cette ligne">
                            <i class="ti ti-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        }

        function initialiserLignesMedecins() {
            var tbody = $('#tbodyMedecinsSaisie');
            if (!tbody.children().length) {
                tbody.append(ligneMedecinTemplate({ etat: '1' }));
            }
            if ($.fn.select2) {
                tbody.find('.select2').select2({ width: '100%' });
            }
        }

        function ajouterLigneMedecin(data) {
            var tbody = $('#tbodyMedecinsSaisie');
            tbody.append(ligneMedecinTemplate(data));
            if ($.fn.select2) {
                tbody.find('tr:last .select2').select2({ width: '100%' });
            }
        }

        function reinitialiserFormulaireMedecins() {
            indexLigneMedecin = 0;
            $('#prestataire').val('0').trigger('change.select2');
            $('#appliquer_centre_toutes_lignes').prop('checked', true);
            $('#tbodyMedecinsSaisie').empty();
            ajouterLigneMedecin({ etat: '1' });
        }

        function validerLigneMedecin($ligne, numeroLigne) {
            var codmed = ($ligne.find('.codmed-ligne-medecin').val() || '').trim();
            var nom_medecin = ($ligne.find('.nom-medecin-ligne').val() || '').trim();
            var specialite = ($ligne.find('.specialite-ligne-medecin').val() || '').trim();
            var numero_ordre = ($ligne.find('.numero-ordre-ligne-medecin').val() || '').trim();
            var actif = $ligne.find('.actif-ligne-medecin').val() || '1';

            if (nom_medecin === '' || specialite === '') {
                return { valid: false, message: 'Nom et spécialité sont obligatoires à la ligne ' + numeroLigne + '.' };
            }

            return {
                valid: true,
                data: {
                    codmed: codmed,
                    nom_medecin: nom_medecin,
                    specialite: specialite,
                    numero_ordre: numero_ordre,
                    actif: actif
                }
            };
        }

        function enregistrer_liste_medecins() {
            var prestataire = ($('#prestataire').val() || '').trim();
            var Toast = toastMedecin();

            if (prestataire === '' || prestataire === '0') {
                $('#prestataire').focus();
                Swal.fire({
                    icon: 'error',
                    title: '<font style="font-size: 11pt; color: #073460">Sélectionnez le centre / prestataire.</font>',
                    customClass: { popup: 'swal-high-zindex' }
                });
                return;
            }

            var medecins = [];
            var invalide = null;

            $('#tbodyMedecinsSaisie tr').each(function(index) {
                var resultat = validerLigneMedecin($(this), index + 1);
                if (!resultat.valid) {
                    invalide = resultat.message;
                    return false;
                }
                medecins.push(resultat.data);
            });

            if (invalide) {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + invalide + '</font>',
                    customClass: { popup: 'swal-high-zindex' }
                });
                return;
            }

            if (!medecins.length) {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Ajoutez au moins une ligne.</font>',
                    customClass: { popup: 'swal-high-zindex' }
                });
                return;
            }

            $('.btn_afficher').hide(100);
            $('#div_retour').html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

            $.ajax({
                url: $('#action_ajoute_medecin').val(),
                type: 'post',
                data: {
                    prestataire: prestataire,
                    medecins: medecins
                },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    $('#div_retour').empty();
                    $('.btn_afficher').show(100);

                    if (response && response.success) {
                        Toast.fire({
                            icon: 'success',
                            title: '<font style="font-size: 10pt; color: #073460">' + (response.message || 'La liste des médecins a été enregistrée.') + '</font>',
                            customClass: { popup: 'swal-high-zindex' }
                        });
                        reinitialiserFormulaireMedecins();
                        appelle_page('ajouter_medecin');
                        return;
                    }

                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + ((response && response.message) ? response.message : 'Erreur lors de l\'enregistrement.') + '</font>',
                        customClass: { popup: 'swal-high-zindex' }
                    });
                },
                statusCode: {
                    404: function() {
                        Swal.fire({
                            position: 'top-center',
                            icon: 'error',
                            title: '<font style="font-size: 13pt;"><center>Ce médecin existe déjà</center></font>',
                            showConfirmButton: true,
                            timer: 15000,
                            customClass: { popup: 'swal-high-zindex' }
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Erreur lors de l\'enregistrement</center></font>',
                        showConfirmButton: true,
                        timer: 15000,
                        customClass: { popup: 'swal-high-zindex' }
                    });
                }
            });
        }

        function chargerMedecinDansPremiereLigne(medecin) {
            $('#tbodyMedecinsSaisie').empty();
            ajouterLigneMedecin({
                codmed: medecin.codmed || '',
                nomedecin: medecin.nomedecin || '',
                specialitemed: medecin.specialitemed || '',
                numordre: medecin.numordre || '',
                etat: (medecin.etat == 1 || medecin.etat === '1' || medecin.etat === 'actif') ? '1' : '0'
            });
            bloquerAlertePrestataire = true;
            $('#prestataire').val(medecin.codpresta || '0').trigger('change.select2');
            prestataireAvantChangement = medecin.codpresta || '0';
        }

    // Préparer le modal: ne pas charger automatiquement
    $('#modalListeMedecins').on('shown.bs.modal', function(){
        const tbody = $('#tableListeMedecins tbody');
        tbody.html('<tr><td colspan="7" class="text-center text-muted">Sélectionnez un prestataire puis cliquez sur Filtrer</td></tr>');
    });

    function chargerListeMedecins(codpresta){
        const url = $('#route_liste_medecins_json').val();
        const tbody = $('#tableListeMedecins tbody');
        // Afficher un état de chargement
        if (dtListeMedecins) {
            dtListeMedecins.clear().draw();
        } else {
            tbody.html('<tr><td colspan="7" class="text-center">Chargement...</td></tr>');
        }
        $.ajax({
            url: url,
            type: 'POST',
            data: { codpresta: codpresta },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(resp){
                if (!resp.success) { tbody.html('<tr><td colspan="7" class="text-center text-danger">Erreur de chargement</td></tr>'); return; }
                const liste = resp.medecins || [];
                // Construire les lignes pour DataTables
                const rows = liste.map(function(m){
                    return [
                        (m.codmed||''),
                        (m.nomedecin||''),
                        (m.specialitemed||''),
                        (m.numordre||''),
                        (m.nompresta||m.codpresta||''),
                        (((m.etat==1 || m.etat==="1" || m.etat==="actif") ? 'Oui' : 'Non')),
                        '<button type="button" class="btn btn-sm btn-warning btn-edit-medecin me-1" data-codmed="'+(m.codmed||'')+'" style="box-shadow: 3px 3px 6px rgba(0,0,0,.6);"><i class="ti ti-edit  me-1"></i> Modifier</button>'+
                        '<button type="button" class="btn btn-sm btn-danger btn-delete-medecin" data-codmed="'+(m.codmed||'')+'" style="box-shadow: 3px 3px 6px rgba(0,0,0,.6);"><i class="ti ti-trash  me-1"></i> Supprimer</button>'
                    ];
                });

                if (!dtListeMedecins) {
                    tbody.empty();
                    dtListeMedecins = $('#tableListeMedecins').DataTable({
                        data: rows,
                        responsive: true,
                        language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json' },
                        pageLength: 10,
                        lengthMenu: [[5,10,25,50,-1],[5,10,25,50,'Tous']],
                        order: [[1, 'asc'], [0, 'asc']],
                        columnDefs: [
                            { orderable: false, targets: 6 },
                            { className: 'text-center', targets: [0,3,4,5,6] },
                            { className: 'text-start', targets: [1,2] }
                        ],
                        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                             '<"row"<"col-sm-12"tr>>' +
                             '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
                    });
                } else {
                    dtListeMedecins.clear();
                    if (rows.length === 0) {
                        // Afficher un message dans le tbody pour indiquer aucune donnée
                        tbody.html('<tr><td colspan="7" class="text-center text-muted">Aucun médecin trouvé</td></tr>');
                        dtListeMedecins.draw();
                    } else {
                        dtListeMedecins.rows.add(rows).draw();
                    }
                }
            },
            error: function(){
                tbody.html('<tr><td colspan="7" class="text-center text-danger">Erreur de chargement</td></tr>');
            }
        });
    }

    // Rafraîchir la liste quand on clique sur "Filtrer" (prestataire requis)
    $(document).on('click', '#btn_filter_medecins', function(){
        const codpresta = $('#modal_prestataire_filter').val();
        if (!codpresta || codpresta === '0'){
            Swal.fire({
                icon: 'warning',
                title: "<font style='font-size:11pt'>Sélectionnez un prestataire.</font>",
                customClass: { popup: 'swal-high-zindex' }
            });
            return;
        }
        chargerListeMedecins(codpresta);
    });

    $('#modalListeMedecins').on('hidden.bs.modal', function(){
        if (dtListeMedecins) {
            try { dtListeMedecins.clear().destroy(); } catch(e) { }
            dtListeMedecins = null;
        }
        $('#tableListeMedecins tbody').html('<tr><td colspan="7" class="text-center text-muted">Sélectionnez un prestataire puis cliquez sur Filtrer</td></tr>');
    });

    $(document).ready(function() {
        initialiserLignesMedecins();
        prestataireAvantChangement = $('#prestataire').val() || '0';
    });

    $(document).on('click', '#btnAjouterLigneMedecin', function() {
        ajouterLigneMedecin({ etat: '1' });
    });

    $(document).on('click', '.btn-remove-ligne-medecin', function() {
        var $tbody = $('#tbodyMedecinsSaisie');
        if ($tbody.find('tr').length <= 1) {
            $(this).closest('tr').find('input').val('');
            $(this).closest('tr').find('.actif-ligne-medecin').val('1').trigger('change.select2');
            return;
        }
        $(this).closest('tr').remove();
    });

    $(document).on('change', '#prestataire', function() {
        if (bloquerAlertePrestataire) {
            bloquerAlertePrestataire = false;
            prestataireAvantChangement = $(this).val() || '0';
            return;
        }

        var nouvelleValeur = $(this).val() || '0';
        if (nouvelleValeur === '0') {
            prestataireAvantChangement = nouvelleValeur;
            return;
        }

        var ancienPrestataire = prestataireAvantChangement || '0';
        if (ancienPrestataire === nouvelleValeur) {
            return;
        }

        if (!$('#tbodyMedecinsSaisie tr').length) {
            prestataireAvantChangement = nouvelleValeur;
            return;
        }

        Swal.fire({
            title: 'Appliquer ce centre à toutes les lignes ?',
            html: "<div style='font-size:11pt'>Toutes les lignes de la liste utiliseront le même centre.</div>",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Oui, appliquer',
            cancelButtonText: 'Non',
            customClass: { popup: 'swal-high-zindex' }
        }).then(function(result) {
            if (!result.isConfirmed) {
                bloquerAlertePrestataire = true;
                $('#prestataire').val(ancienPrestataire).trigger('change.select2');
                $('#appliquer_centre_toutes_lignes').prop('checked', false);
                return;
            }

            $('#appliquer_centre_toutes_lignes').prop('checked', true);
            prestataireAvantChangement = nouvelleValeur;
        });
    });

    // Éviter les interférences globales (pagination)
    $('#modalListeMedecins').on('click', '.dataTables_paginate a, .paginate_button a, .paginate_button', function(e){ e.stopPropagation(); });

    // Action: Modifier un médecin depuis la liste
    $(document).on('click', '.btn-edit-medecin', function(){
        const codmed = $(this).data('codmed');
        const url = $('#route_get_medecin').val();
        $.ajax({
            url: url,
            type: 'POST',
            data: { codmed: codmed },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(resp){
                if (!resp.success || !resp.medecin) return;
                chargerMedecinDansPremiereLigne(resp.medecin);
                $('#modalListeMedecins').modal('hide');
            }
        });
    });

    // Action: Supprimer un médecin
    $(document).on('click', '.btn-delete-medecin', function(){
        const codmed = $(this).data('codmed');
        const url = $('#route_supprimer_medecin').val();
        Swal.fire({
            title: 'Confirmation',
            html: "<div style='font-size:11pt'>Voulez-vous vraiment supprimer ce médecin ?</div>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler',
            customClass: {
                popup: 'swal-high-zindex'
            }
        }).then((result)=>{
            if(!result.isConfirmed) return;
            $.ajax({
                url: url,
                type: 'POST',
                data: { codmed: codmed },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(resp){
                    if(resp.success){
                        Swal.fire({
                            icon:'success',
                            title:'Médecin supprimé',
                            timer:1500,
                            showConfirmButton:false,
                            customClass: {
                                popup: 'swal-high-zindex'
                            }
                        });
                        $('#modalListeMedecins').modal('hide');
                        // rafraîchir la page principale pour refléter la suppression
                        appelle_page('ajouter_medecin');
                    }else{
                        Swal.fire({
                            icon:'error',
                            title: (resp.message||'Suppression impossible.'),
                            customClass: {
                                popup: 'swal-high-zindex'
                            }
                        });
                    }
                },
                error: function(){
                    Swal.fire({
                        icon:'error',
                        title:'Erreur serveur, réessayez.',
                        customClass: {
                            popup: 'swal-high-zindex'
                        }
                    });
                }
            });
        });
    });

</script>
