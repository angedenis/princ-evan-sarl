
<style>
    .modern-breadcrumb-presta {
        background: #fff;
        border: 1px solid #e6edf4;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        color: #64748b;
        font-size: 0.875rem;
    }
    .modern-breadcrumb-presta a {
        color: #087e8b;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s ease;
        cursor: pointer;
    }
    .modern-breadcrumb-presta a:hover {
        color: #075e68;
    }
    .modern-card-presta {
        container: prestataire / inline-size;
        border-radius: 18px;
        background: #fff;
        /* border: 1px solid #e2eaf1;
        border-top: 4px solid #58b8e5; */
        box-shadow: 0 14px 36px rgba(27, 55, 79, 0.09);
        margin-bottom: 1.5rem;
    }
    .modern-card-presta > .card-body {
        padding: clamp(1rem, 2.2vw, 2rem);
    }
    .presta-page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .presta-page-heading__title {
        display: flex;
        align-items: center;
        gap: 0.9rem;
    }
    .presta-page-heading__icon,
    .presta-section__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        color: #087e8b;
        background: #e8f7f8;
        border-radius: 12px;
    }
    .presta-page-heading__icon {
        width: 48px;
        height: 48px;
        font-size: 1.4rem;
    }
    .presta-page-heading h1 {
        margin: 0;
        color: #17324d;
        font-size: clamp(1.2rem, 2vw, 1.55rem);
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    .presta-page-heading p {
        margin: 0.25rem 0 0;
        color: #718096;
        font-size: 0.9rem;
    }
    .modern-btn-presta-edit,
    .modern-card-presta .modern-btn-presta-success,
    .modern-card-presta .modern-btn-presta-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-height: 44px;
        padding: 0.65rem 1rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 650;
        line-height: 1.2;
        text-decoration: none;
        transition: background-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }
    .modern-btn-presta-edit {
        flex: 0 0 auto;
        color: #fff;
        background: #173f60;
        border: 1px solid #173f60;
        box-shadow: 0 5px 12px rgba(23, 63, 96, 0.16);
    }
    .modern-btn-presta-edit:hover {
        color: #fff;
        background: #0e304d;
        transform: translateY(-1px);
    }
    .modern-card-presta .modern-btn-presta-success {
        color: #fff;
        background: #087e8b;
        border: 1px solid #087e8b;
        box-shadow: 0 5px 12px rgba(8, 126, 139, 0.16);
    }
    .modern-card-presta .modern-btn-presta-success:hover {
        color: #fff;
        background: #066a75;
        transform: translateY(-1px);
    }
    .modern-card-presta .modern-btn-presta-cancel {
        color: #475569;
        background: #fff;
        border: 1px solid #d7e0e8;
    }
    .modern-card-presta .modern-btn-presta-cancel:hover {
        color: #17324d;
        background: #f5f8fa;
        box-shadow: 0 4px 12px rgba(27, 55, 79, 0.08);
    }
    .presta-section {
        margin-bottom: 1.25rem;
        padding: 1.15rem;
        border: 1px solid #e7edf3;
        border-radius: 14px;
        background: linear-gradient(135deg, #fff 0%, #fbfdfe 100%);
    }
    .presta-section__heading {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .presta-section__icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        font-size: 1.1rem;
    }
    .presta-section__heading h2 {
        margin: 0;
        color: #233d56;
        font-size: 1rem;
        font-weight: 700;
    }
    .presta-section__heading p {
        margin: 0.15rem 0 0;
        color: #8391a1;
        font-size: 0.82rem;
    }
    .presta-fields.row {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
        margin: 0;
    }
    .presta-fields.row > [class*="col-"] {
        width: auto;
        max-width: none;
        padding: 0;
        margin: 0 !important;
    }
    .modern-card-presta .form-label {
        display: block;
        margin-bottom: 0.4rem;
        color: #40566d;
        font-size: 0.82rem;
        font-weight: 650;
    }
    .modern-card-presta input.form-control {
        min-height: 44px;
        border: 1px solid #d7e1e9;
        border-radius: 9px;
        background: #fbfcfd;
        color: #243b53;
        font-size: 0.9rem;
        box-shadow: none;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }
    .modern-card-presta input.form-control:focus {
        border-color: #58b8e5;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(88, 184, 229, 0.16);
    }
    .modern-card-presta .select2-container {
        width: 100% !important;
    }
    .modern-card-presta .select2-container--default .select2-selection--single {
        height: 44px;
        border: 1px solid #d7e1e9;
        border-radius: 9px;
        background: #fbfcfd;
    }
    .modern-card-presta .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        color: #243b53;
        line-height: 42px;
        font-size: 0.9rem;
    }
    .modern-card-presta .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 42px;
        right: 4px;
    }
    .presta-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin: 0;
    }
    .presta-actions > [class*="col-"] {
        flex: 0 0 auto;
        width: auto;
        padding: 0;
        margin: 0 !important;
    }
    .presta-actions .modern-btn-presta-success,
    .presta-actions .modern-btn-presta-cancel {
        min-width: 180px;
    }
    @container prestataire (max-width: 900px) {
        .presta-fields.row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @container prestataire (max-width: 560px) {
        .modern-breadcrumb-presta {
            padding: 0.65rem 0.75rem;
        }
        .modern-card-presta {
            border-radius: 14px;
        }
        .presta-page-heading {
            align-items: flex-start;
            flex-direction: column;
        }
        .presta-btn-edit {
            width: 100%;
        }
        .presta-section {
            padding: 0.9rem;
        }
        .presta-fields.row {
            grid-template-columns: minmax(0, 1fr);
            gap: 0.85rem;
        }
        .presta-page-heading {
            align-items: flex-start;
            flex-direction: column;
        }
        .presta-btn-edit {
            width: 100%;
        }
        .presta-actions {
            flex-direction: column-reverse;
        }
        .presta-actions > [class*="col-"],
        .presta-actions .modern-btn-presta-success,
        .presta-actions .modern-btn-presta-cancel {
            width: 100%;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .modern-btn-presta-edit,
        .modern-card-presta .modern-btn-presta-success,
        .modern-card-presta .modern-btn-presta-cancel,
        .modern-card-presta input.form-control {
            transition: none;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="col-12">
        <div class="modern-card-presta">
            <div class="card-body">
                <header class="presta-page-heading">
                    <div class="presta-page-heading__title">
                        <span class="presta-page-heading__icon" aria-hidden="true"><i class="ti ti-building-hospital"></i></span>
                        <div>
                            <h1>Créer un prestataire</h1>
                            <p>Renseignez les informations administratives et les paramètres de gestion.</p>
                        </div>
                    </div>
                    <button type="button" class="modern-btn-presta-edit presta-btn-edit" data-bs-toggle="modal" data-bs-target="#modalSelectPresta">
                        <i class="ti ti-edit" aria-hidden="true"></i> Modifier un prestataire
                    </button>
                </header>
                <form onsubmit="event.preventDefault(); return false;">
                    <input type="hidden" id="edit_mode_presta" value="0">
                    <input type="hidden" id="edit_codpresta" value="">
                    <section class="presta-section" aria-labelledby="presta-section-general">
                        <div class="presta-section__heading">
                            <span class="presta-section__icon" aria-hidden="true"><i class="ti ti-id-badge-2"></i></span>
                            <div>
                                <h2 id="presta-section-general">Informations générales</h2>
                                <p>Identité, libellé et statut du prestataire.</p>
                            </div>
                        </div>
                    <div class="row g-2 mb-2 presta-fields">
                        <div class="col-md-3 col-12 mb-2">
                            <label for="nompresta" class="form-label">Nom du prestataire *</label>
                            <input autocomplete="off" class="form-control" type="text" id="nompresta" placeholder="Nom du prestataire" value="">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="libelle_cheque" class="form-label">Libellé du chèque *</label>
                            <input autocomplete="off" class="form-control" type="text" id="libelle_cheque" placeholder="Libellé du chèque" value="">
                        </div>
                        {{-- <div class="col-md-3 col-12 mb-2">
                            <label for="actif" class="form-label">Actif *</label>
                            <select id="actif" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option selected value="1">Actif</option>
                                <option value="0">Inactif</option>
                            </select>
                        </div> --}}
                        <div class="col-md-3 col-12 mb-2">
                            <label for="prefinance" class="form-label">Préfinacé *</label>
                            <select id="prefinance" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option selected value="1">Non</option>
                                <option value="0">Oui</option>
                            </select>
                        </div>
                    </div>
                    </section>
                    <section class="presta-section" aria-labelledby="presta-section-contact">
                        <div class="presta-section__heading">
                            <span class="presta-section__icon" aria-hidden="true"><i class="ti ti-map-pin"></i></span>
                            <div>
                                <h2 id="presta-section-contact">Localisation et contacts</h2>
                                <p>Coordonnées du site et de ses principaux interlocuteurs.</p>
                            </div>
                        </div>
                    <div class="row g-2 mb-2 presta-fields">
                        <div class="col-md-3 col-12 mb-2">
                            <label for="ville" class="form-label">Ville *</label>
                            <select id="ville" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option value="0">Choisir une ville</option>
                                @foreach($ville as $value)
                                    <option value="{{$value->idville}}|{{$value->nomville}}">{{$value->nomville}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="commune" class="form-label">Commune *</label>
                            <select id="commune" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option value="0">Choisir une commune</option>
                                @foreach($commune as $value)
                                    <option value="{{$value->idcommune}}|{{$value->nomcommune}}">{{$value->nomcommune}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="email" class="form-label">E-mail *</label>
                            <input autocomplete="off" class="form-control" type="text" id="email" placeholder="E-mail du prestataire" value="">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="localisation" class="form-label">Localisation *</label>
                            <input autocomplete="off" class="form-control" type="text" id="localisation" placeholder="Situation géographique" value="">
                        </div>
                    </div>
                    <div class="row g-2 mb-2 presta-fields">
                        <div class="col-md-3 col-12 mb-2">
                            <label for="representant" class="form-label">Représentant *</label>
                            <input autocomplete="off" class="form-control" type="text" id="representant" placeholder="Nom du représentant" value="">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="contact" class="form-label">Contacts *</label>
                            <input autocomplete="off" class="form-control" type="text" id="contact" placeholder="Contact du prestataire" value="">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="fax" class="form-label">Fax</label>
                            <input autocomplete="off" class="form-control" type="text" id="fax" placeholder="Fax du prestataire" value="">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="adresse" class="form-label">Adresse</label>
                            <input autocomplete="off" class="form-control" type="text" id="adresse" placeholder="Adresse du prestataire" value="">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="contact_directeur" class="form-label">Cel. Directeur *</label>
                            <input autocomplete="off" class="form-control" type="text" id="contact_directeur" placeholder="Cellualaire du directeur" value="">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="contact_gestionnaire" class="form-label">Cel. Gestionnaire *</label>
                            <input autocomplete="off" class="form-control" type="text" id="contact_gestionnaire" placeholder="Cellulaire gestionnaire" value="">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="contact_accueil" class="form-label">Cel. Accueil *</label>
                            <input autocomplete="off" class="form-control" type="text" id="contact_accueil" placeholder="Cellulaire accueil" value="">
                        </div>
                        {{-- <div class="col-md-3 col-12 mb-2">
                            <label for="surveillance" class="form-label">Surveiller le centre *</label>
                            <select id="surveillance" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option selected value="0">Non</option>
                                <option value="1">Oui</option>
                            </select>
                        </div> --}}
                        {{-- <div class="col-md-3 col-12 mb-2">
                            <label for="sans_bon" class="form-label">Sans bon *</label>
                            <select id="sans_bon" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option value="0">Non</option>
                                <option selected value="1">Oui</option>
                            </select>
                        </div> --}}
                    </div>
                    </section>
                    <section class="presta-section" aria-labelledby="presta-section-management">
                        <div class="presta-section__heading">
                            <span class="presta-section__icon" aria-hidden="true"><i class="ti ti-settings"></i></span>
                            <div>
                                <h2 id="presta-section-management">Organisation et conventions</h2>
                                <p>Catégorie, organisation des bons et régimes applicables.</p>
                            </div>
                        </div>
                    <div class="row g-2 mb-2 presta-fields">
                        <div class="col-md-3 col-12 mb-2">
                            <label for="codtypets" class="form-label">Type établissement *</label>
                            <select id="codtypets" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option value="0">Choisir un type</option>
                                <option value="1">PRIVE</option>
                                <option value="2">PUBLIC</option>
                                <option value="3">AUTRE</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="numniv" class="form-label">Niveau *</label>
                            <select id="numniv" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option value="0">Choisir un niveau</option>
                                <option value="1">ECONOMIQUE</option>
                                <option value="2">ECO-MOYENNE</option>
                                <option value="3">MOYENNE</option>
                                <option value="4">MOYENNE-PRESTIGE</option>
                                <option value="5">PRESTIGE</option>
                                <option value="6">VIP</option>
                                <option value="7">TRES VIP</option>
                                <option value="8">PUBLIC</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="codecateg" class="form-label">Type etablissement *</label>
                            <select id="codecateg" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option value="0">Choisir un type</option>
                                <option value="1">CABINET D'OPHTAMOLOGIE</option>
                                <option value="2">CENTRE MEDICAL</option>
                                <option value="3">CENTRE DE SANTE</option>
                                <option value="4">CENTRE DE KYNESITHERAPIE</option>
                                <option value="5">CABINET DENTAIRE</option>
                                <option value="6">PHARMACIE</option>
                                <option value="7">CENTRE OPTIQUE</option>
                                <option value="8">CENTRE OPTIQUE</option>
                                <option value="9">REMBOURSEMENT</option>
                                <option value="10">HOPITAL GENERAL</option>
                                <option value="11">CENTRE HOSPITALIER UNIVERSITAIRE</option>
                                <option value="12">CLINIQUE</option>
                                <option value="13">POLYCLIQUE</option>
                                <option value="14">CENTRE HOSPITALIER REGIONAL</option>
                                <option value="15">INFIRMERIE DE SOCIETE</option>
                            </select>
                        </div>
                        {{-- <div class="col-md-3 col-12 mb-2">
                            <label for="new_gestion" class="form-label">Nouvelle gestion *</label>
                            <select id="new_gestion" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option selected value="0">Non</option>
                                <option value="1">Oui</option>
                            </select>
                        </div> --}}
                        {{-- <div class="col-md-3 col-12 mb-2">
                            <label for="gestion_par_service" class="form-label">Gérer les bons par service *</label>
                            <select id="gestion_par_service" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option selected value="0">Non</option>
                                <option value="1">Oui</option>
                            </select>
                        </div> --}}
                        <div class="col-md-3 col-12 mb-2">
                            <label for="date_new_gestion" class="form-label">Date début nouvelle gestion *</label>
                            <input autocomplete="off" class="form-control" type="date" id="date_new_gestion" placeholder="Date début nouvelle gestion" value="">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="tarif_AM" class="form-label">Régime autofinancé *</label>
                            <select id="tarif_AM" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option selected value="0">Non</option>
                                <option value="1">Oui</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="tarif_AP" class="form-label">Régime Assurance *</label>
                            <select id="tarif_AP" class="select2 form-select form-select-lg select2-hidden-accessible">
                                <option selected value="0">Non</option>
                                <option value="1">Oui</option>
                            </select>
                        </div>
                    </div>
                    </section>
                    <div class="row g-2 mb-2 presta-actions">
                        <div class="col-md-6 col-12 mb-2">
                            <button id="btnSubmitPresta" type="button" class="modern-btn-presta-success">
                                <i class="ti ti-plus me-1"></i> Créer le prestataire
                            </button>
                        </div>
                        <div class="col-md-6 col-12 mb-2">
                            <button onclick="appelle_page('parametrages_divers');" type="button" class="modern-btn-presta-cancel">
                                <i class="ti ti-x me-1"></i> Annuler
                            </button>
                        </div>
                    </div>
                    <!-- Modal sélection prestataire à modifier -->
                    <div class="modal fade" id="modalSelectPresta" tabindex="-1" aria-labelledby="modalSelectPrestaLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content p-3">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalSelectPrestaLabel">Modifier un prestataire</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="select_presta_modif" class="form-label">Sélectionnez un prestataire</label>
                                        <select id="select_presta_modif" class="form-select select2">
                                            <option value="">-- Choisir --</option>
                                            @foreach($presta ?? [] as $p)
                                                <option value="{{$p->codpresta}}">{{$p->nompresta}}@if($p->ville) ({{$p->ville}})@endif</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="button" class="modern-btn-presta-success w-100" id="btnLoadPrestaModif"><i class="ti ti-edit me-1"></i> Modifier</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_creer_prestataire" value="{{('creer_prestataire')}}">

<script>
    // Modal Liste des prestataires
    $(function(){
        // Initialiser select2 sur le select de recherche prestataire (modal)
        if ($.fn.select2) {
            $('#select_presta_modif').select2({
                dropdownParent: $('#modalSelectPresta'),
                width: '100%',
                placeholder: '-- Choisir --',
                allowClear: true,
                language: 'fr'
            });
        }
        // Effet de flou lors de l'ouverture d'un modal Bootstrap
        $(document).on('show.bs.modal', '.modal', function () {
            setTimeout(function(){ document.body.classList.add('modal-blur'); }, 10);
        });
        $(document).on('hidden.bs.modal', '.modal', function () {
            document.body.classList.remove('modal-blur');
        });
        // Gestion du bouton "Modifier un prestataire" (modal select)
        $('#btnLoadPrestaModif').on('click', function() {
            var codpresta = $('#select_presta_modif').val();
            if (!codpresta) {
                Swal.fire({ icon:'warning', title:'Veuillez choisir un prestataire à modifier.' });
                return;
            }
            // Appel AJAX pour récupérer les infos du prestataire
            $.ajax({
                url: $('#route_get_prestataire').val(),
                type: 'POST',
                dataType: 'json',
                data: { codpresta: codpresta },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (!response || !response.success || !response.prestataire) {
                        Swal.fire({ icon:'error', title:'Prestataire introuvable.' });
                        return;
                    }
                    const p = response.prestataire;
                    $('#nompresta').val(p.nompresta||'');
                    $('#libelle_cheque').val(p.libelcheq||'');
                    $('#prefinance').val(String(p.cprefinance ?? '1')).trigger('change');
                    $('#email').val(p.email||'');
                    $('#localisation').val(p.sitgeo||'');
                    $('#representant').val(p.represent||'');
                    $('#contact').val(p.tel||'');
                    $('#fax').val(p.fax||'');
                    $('#adresse').val(p.adresse||'');
                    // Ville/commune
                    var villeVal = (p.idville && p.ville) ? (p.idville+'|'+p.ville) : (p.ville ? ('|'+p.ville) : '0');
                    var $ville = $('#ville');
                    if ($ville.find('option[value="'+villeVal+'"]').length === 0 && p.ville) {
                        $ville.append(new Option(p.ville, villeVal, true, true));
                    } else {
                        $ville.val(villeVal);
                    }
                    $ville.trigger('change');
                    var communeVal = (p.idcommune && p.commune) ? (p.idcommune+'|'+p.commune) : (p.commune ? ('|'+p.commune) : '0');
                    var $commune = $('#commune');
                    if ($commune.find('option[value="'+communeVal+'"]').length === 0 && p.commune) {
                        $commune.append(new Option(p.commune, communeVal, true, true));
                    } else {
                        $commune.val(communeVal);
                    }
                    $commune.trigger('change');
                    $('#contact_directeur').val(p.cel_directeur||'');
                    $('#contact_gestionnaire').val(p.cel_gestionnaire||'');
                    $('#contact_accueil').val(p.cel_accueil||'');
                    $('#codtypets').val(String(p.codtypets ?? '0')).trigger('change');
                    $('#numniv').val(String(p.numniv ?? '0')).trigger('change');
                    $('#codecateg').val(String(p.codecateg ?? '0')).trigger('change');
                    $('#date_new_gestion').val(p.date_new_gestion||'');
                    $('#tarif_AM').val(String(p.tarif_AM ?? '0')).trigger('change');
                    $('#tarif_AP').val(String(p.tarif_AP ?? '0')).trigger('change');
                    // Mode édition
                    $('#edit_mode_presta').val('1');
                    $('#edit_codpresta').val(p.codpresta||'');
                    var $btn = $('#btnSubmitPresta');
                    $btn.removeClass('modern-btn-presta-success').addClass('modern-btn-presta-cancel');
                    $btn.html('<i class="ti ti-edit me-1"></i> Modifier le prestataire');
                    $btn.off('click').on('click', modifier_prestataire);
                    // Fermer le modal
                    $('#modalSelectPresta').modal('hide');
                    setTimeout(function(){ $('#nompresta').focus(); window.scrollTo({ top: 0, behavior: 'smooth' }); }, 100);
                },
                error: function(){ Swal.fire({ icon:'error', title:'Erreur lors du chargement du prestataire.' }); }
            });
        });
        // Binder par défaut le bouton principal sur la création
        var $btnInit = $('#btnSubmitPresta');
        if ($btnInit.length) {
            $btnInit.off('click').on('click', function(){
                if ($('#edit_mode_presta').val() === '1') {
                    modifier_prestataire();
                } else {
                    creer_prestataire();
                }
            });
        }
        $('#modalListePrestataires').on('shown.bs.modal', function(){
            const url = $('#route_liste_prestataires').val();
            const tbody = $('#tableListePrestataires tbody');
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tableListePrestataires')) {
                $('#tableListePrestataires').DataTable().destroy();
            }
            tbody.html('<tr><td colspan="8" class="text-center">Chargement...</td></tr>');
            $.ajax({
                url: url,
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response){
                    if (!response.success) { tbody.html('<tr><td colspan="8" class="text-center text-danger">Erreur de chargement</td></tr>'); return; }
                    const liste = response.prestataires || [];
                    if (liste.length === 0) { tbody.html('<tr><td colspan="8" class="text-center text-muted">Aucun prestataire</td></tr>'); return; }

                    // Générer dynamiquement les colonnes depuis les clés de l'objet
                    const keys = Object.keys(liste[0] || {});
                    const thead = $('#tableListePrestataires thead');
                    thead.empty();
                    let headHtml = '<tr>';
                    keys.forEach(function(k){ headHtml += '<th>'+ k +'</th>'; });
                    headHtml += '<th>Action</th>';
                    headHtml += '</tr>';
                    thead.html(headHtml);

                    // Remplir le corps du tableau
                    tbody.empty();
                    liste.forEach(function(p){
                        let row = '<tr>';
                        keys.forEach(function(k){ row += '<td>'+ (p[k] != null ? p[k] : '') +'</td>'; });
                        row += '<td><button type="button" class="btn btn-sm btn-warning btn-edit-presta" data-codpresta="'+ (p.codpresta||'') +'">Modifier</button></td>';
                        row += '</tr>';
                        tbody.append(row);
                    });

                    // Initialiser DataTable avec défilement horizontal
                    if ($.fn.DataTable) {
                        $('#tableListePrestataires').DataTable({
                            autoWidth: false,
                            scrollX: true,
                            language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json' },
                            pageLength: 10,
                            lengthMenu: [[5,10,25,50,-1],[5,10,25,50,'Tous']],
                            order: [],
                            columnDefs: [
                                { orderable: false, targets: -1 }
                            ],
                            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                                 '<"row"<"col-sm-12"tr>>' +
                                 '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                            drawCallback: function() {
                                const $paginate = $(this.api().table().container()).find('.paginate_button');
                                $paginate.addClass('btn btn-sm btn-outline-primary');
                                $paginate.filter('.current').removeClass('btn-outline-primary').addClass('btn-primary');
                            }
                        });
                    }
                },
                error: function(){ tbody.html('<tr><td colspan="8" class="text-center text-danger">Erreur serveur</td></tr>'); }
            });
        });

        $(document).on('click', '.btn-edit-presta', function(){
            const $btnClick = $(this);
            const codpresta = $btnClick.data('codpresta');
            const url = $('#route_get_prestataire').val();
            var Toast = (window.Swal && Swal.mixin) ? Swal.mixin({ toast:true, position:'center-center', showConfirmButton:true, timer:12000, timerProgressBar:true }) : { fire: function(){} };

            if (!url || !codpresta) {
                Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:# 073460'>Impossible de récupérer le prestataire.</font>" });
                return;
            }

            $.ajax({
                url: url,
                type: 'POST',
                dataType: 'json',
                data: { codpresta: codpresta },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                beforeSend: function(){ $btnClick.prop('disabled', true).addClass('disabled'); },
                success: function(response){
                    if (!response || !response.success || !response.prestataire) {
                        Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>Prestataire introuvable.</font>" });
                        return;
                    }
                    const p = response.prestataire;
                    $('#nompresta').val(p.nompresta||'');
                    $('#libelle_cheque').val(p.libelcheq||'');
                    $('#prefinance').val(String(p.cprefinance ?? '1')).trigger('change');
                    $('#email').val(p.email||'');
                    $('#localisation').val(p.sitgeo||'');
                    $('#representant').val(p.represent||'');
                    $('#contact').val(p.tel||'');
                    $('#fax').val(p.fax||'');
                    $('#adresse').val(p.adresse||'');
                    // Renseigner ville/commune (format attendu: id|nom)
                    var villeVal = (p.idville && p.ville) ? (p.idville+'|'+p.ville) : (p.ville ? ('|'+p.ville) : '0');
                    var $ville = $('#ville');
                    if ($ville.find('option[value="'+villeVal+'"]').length === 0 && p.ville) {
                        $ville.append(new Option(p.ville, villeVal, true, true));
                    } else {
                        $ville.val(villeVal);
                    }
                    $ville.trigger('change');

                    var communeVal = (p.idcommune && p.commune) ? (p.idcommune+'|'+p.commune) : (p.commune ? ('|'+p.commune) : '0');
                    var $commune = $('#commune');
                    if ($commune.find('option[value="'+communeVal+'"]').length === 0 && p.commune) {
                        $commune.append(new Option(p.commune, communeVal, true, true));
                    } else {
                        $commune.val(communeVal);
                    }
                    $commune.trigger('change');
                    $('#contact_directeur').val(p.cel_directeur||'');
                    $('#contact_gestionnaire').val(p.cel_gestionnaire||'');
                    $('#contact_accueil').val(p.cel_accueil||'');
                    $('#codtypets').val(String(p.codtypets ?? '0')).trigger('change');
                    $('#numniv').val(String(p.numniv ?? '0')).trigger('change');
                    $('#codecateg').val(String(p.codecateg ?? '0')).trigger('change');
                    $('#date_new_gestion').val(p.date_new_gestion||'');
                    $('#tarif_AM').val(String(p.tarif_AM ?? '0')).trigger('change');
                    $('#tarif_AP').val(String(p.tarif_AP ?? '0')).trigger('change');

                    // Mode édition
                    $('#edit_mode_presta').val('1');
                    $('#edit_codpresta').val(p.codpresta||'');
                    var $btn = $('#btnSubmitPresta');
                    $btn.removeClass('btn-success').addClass('btn-warning');
                    $btn.html('<i class="ti ti-edit me-1"></i> Modifier le prestataire');
                    $btn.off('click').on('click', modifier_prestataire);
                    // Bootstrap 5: fermer correctement le modal
                    var modalEl = document.getElementById('modalListePrestataires');
                    if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                    } else {
                        // Fallback: cacher le modal et nettoyer le backdrop
                        $('#modalListePrestataires').hide();
                        $('.modal-backdrop').remove();
                        $('body').removeClass('modal-open').css('padding-right','');
                    }
                    // Ramener le focus vers le formulaire
                    setTimeout(function(){
                        $('#nompresta').focus();
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }, 50);
                },
                error: function(){
                    Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>Erreur lors du chargement du prestataire.</font>" });
                },
                complete: function(){ $btnClick.prop('disabled', false).removeClass('disabled'); }
            });
        });

        // Empêcher la propagation sur la pagination dans le modal
        $('#modalListePrestataires').on('click', '.dataTables_paginate a, .paginate_button a, .paginate_button', function(e){
            e.stopPropagation();
        });

        // À la fermeture du modal: détruire DataTable et fermer l'offcanvas universel s'il est ouvert
        $('#modalListePrestataires').on('hidden.bs.modal', function(){
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tableListePrestataires')) {
                $('#tableListePrestataires').DataTable().destroy();
            }
            var offcanvasEl = document.getElementById('offcanvas_universel');
            if (offcanvasEl && typeof bootstrap !== 'undefined' && bootstrap.Offcanvas) {
                var off = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
                off.hide();
            }
        });
    });

    function modifier_prestataire(){
        const Toast = Swal.mixin({ toast:true, position:'center-center', showConfirmButton:true, timer:15000, timerProgressBar:true });
        const payload = {
            codpresta: $('#edit_codpresta').val().trim(),
            nompresta: $('#nompresta').val().trim(),
            libelle_cheque: $('#libelle_cheque').val().trim(),
            actif: '1',
            prefinance: $('#prefinance').val(),
            ville: $('#ville').val(),
            commune: $('#commune').val(),
            email: $('#email').val().trim(),
            localisation: $('#localisation').val().trim(),
            representant: $('#representant').val().trim(),
            contact: $('#contact').val().trim(),
            fax: $('#fax').val().trim(),
            adresse: $('#adresse').val().trim(),
            contact_directeur: $('#contact_directeur').val().trim(),
            contact_gestionnaire: $('#contact_gestionnaire').val().trim(),
            contact_accueil: $('#contact_accueil').val().trim(),
            surveillance: '0',
            sans_bon: '0',
            codtypets: $('#codtypets').val(),
            numniv: $('#numniv').val(),
            codecateg: $('#codecateg').val(),
            new_gestion: '0',
            gestion_par_service: '0',
            date_new_gestion: $('#date_new_gestion').val(),
            tarif_AM: $('#tarif_AM').val(),
            tarif_AP: $('#tarif_AP').val()
        };
        if (!payload.codpresta || !payload.nompresta || !payload.libelle_cheque){
            Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>Champs manquants.</font>" });
            return;
        }
        $.ajax({
            url: $('#route_modifier_prestataire').val(),
            type: 'POST',
            data: payload,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                if (response.success){
                    Toast.fire({ icon:'success', title:"<font style='font-size:10pt;color:#073460'>"+(response.message||'Prestataire modifié')+"</font>" });
                    $('#edit_mode_presta').val('0');
                    $('#edit_codpresta').val('');
                    var $btn = $('#btnSubmitPresta');
                    $btn.removeClass('modern-btn-presta-cancel').addClass('modern-btn-presta-success');
                    $btn.html('<i class="ti ti-plus me-1"></i> Créer le prestataire');
                    $btn.off('click').on('click', creer_prestataire);
                } else {
                    Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>"+(response.message||'Erreur lors de la modification')+"</font>" });
                }
            },
            error: function(){
                Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>Erreur serveur</font>" });
            }
        });
    }
    function creer_prestataire()
    {
        var nompresta = $("#nompresta").val();
        var libelle_cheque = $("#libelle_cheque").val();
        var actif = '1';
        var prefinance = $("#prefinance").val();
        var ville = $("#ville").val();
        var commune = $("#commune").val();
        var email = $("#email").val();
        var localisation = $("#localisation").val();
        var contact = $("#contact").val();
        var fax = $("#fax").val();
        var adresse = $("#adresse").val();
        var contact_directeur = $("#contact_directeur").val();
        var contact_gestionnaire = $("#contact_gestionnaire").val();
        var surveillance = '0';
        var codtypets = $("#codtypets").val();
        var numniv = $("#numniv").val();
        var codecateg = $("#codecateg").val();
        var new_gestion = '0';
        var gestion_par_service = '0';
        var date_new_gestion = $("#date_new_gestion").val();
        var tarif_AM = $("#tarif_AM").val();
        var tarif_AP = $("#tarif_AP").val();
        var representant = $("#representant").val();
        var contact_accueil = $("#contact_accueil").val();
        var sans_bon = '0';

        const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 30000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

        if (nompresta.replace(/\s+/g, '') == '')
        {
            $("#nompresta").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom du prestataire svp.</font>'
            })
            return;
        }

        if (libelle_cheque.replace(/\s+/g, '') == '')
        {
            $("#libelle_cheque").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le libellé du chèque du prestataire svp.</font>'
            })
            return;
        }

        if (ville.replace(/\s+/g, '') == '0')
        {
            $("#ville").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la ville du prestataire svp.</font>'
            })
            return;
        }

        if (commune.replace(/\s+/g, '') == '0')
        {
            $("#commune").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la commune du prestataire svp.</font>'
            })
            return;
        }

        if (email.replace(/\s+/g, '') == '')
        {
            $("#email").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez l\'email du prestataire svp.</font>'
            })
            return;
        }

        if (localisation.replace(/\s+/g, '') == '')
        {
            $("#localisation").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la localisation du prestataire svp.</font>'
            })
            return;
        }

        if (representant.replace(/\s+/g, '') == '')
        {
            $("#representant").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le representant du prestataire svp.</font>'
            })
            return;
        }

        if (contact.replace(/\s+/g, '') == '')
        {
            $("#contact").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le contact du prestataire svp.</font>'
            })
            return;
        }

        if (contact_directeur.replace(/\s+/g, '') == '')
        {
            $("#contact_directeur").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le contact du directeur svp.</font>'
            })
            return;
        }

        if (contact_gestionnaire.replace(/\s+/g, '') == '')
        {
            $("#contact_gestionnaire").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le contact du gestionnaire svp.</font>'
            })
            return;
        }

        if (contact_accueil.replace(/\s+/g, '') == '')
        {
            $("#contact_accueil").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le contact de l\'accueil svp.</font>'
            })
            return;
        }

        if (codtypets.replace(/\s+/g, '') == '0')
        {
            $("#codtypets").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le type d\'établissement svp.</font>'
            })
            return;
        }

        if (numniv.replace(/\s+/g, '') == '0')
        {
            $("#numniv").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le niveau du prestataire svp.</font>'
            })
            return;
        }

        if (codecateg.replace(/\s+/g, '') == '0')
        {
            $("#codecateg").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la catégorie du prestataire svp.</font>'
            })
            return;
        }

        if (codecateg.replace(/\s+/g, '') == '0')
        {
            $("#codecateg").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la catégorie du prestataire svp.</font>'
            })
            return;
        }

        $(".btn_afficher").hide(80);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_creer_prestataire").val(),
            data: {
                    'nompresta': nompresta,
                    'libelle_cheque': libelle_cheque,
                    'actif': actif,
                    'prefinance': prefinance,
                    'ville': ville,
                    'commune': commune,
                    'localisation': localisation,
                    'representant': representant,
                    'contact': contact,
                    'fax': fax,
                    'adresse': adresse,
                    'contact_directeur': contact_directeur,
                    'contact_gestionnaire': contact_gestionnaire,
                    'contact_accueil': contact_accueil,
                    'surveillance': surveillance,
                    'sans_bon': sans_bon,
                    'codtypets': codtypets,
                    'numniv': numniv,
                    'codecateg': codecateg,
                    'new_gestion': new_gestion,
                    'gestion_par_service': gestion_par_service,
                    'date_new_gestion': date_new_gestion,
                    'tarif_AM': tarif_AM,
                    'tarif_AP': tarif_AP
                 },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">' + response + '</font>'
                })
                // Réinitialiser le bouton si on était en mode édition
                $('#edit_mode_presta').val('0');
                $('#edit_codpresta').val('');
                var $btn = $('#btnSubmitPresta');
                $btn.removeClass('btn-warning').addClass('btn-success');
                $btn.html('<i class="ti ti-plus me-1"></i> Créer le prestataire');
                $btn.off('click').on('click', creer_prestataire);
                appelle_page('creer_prestataire');
                return;
            },
            statusCode: {
                404: function() {
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }
</script>

<script>
    // Désactiver totalement l'ouverture de l'offcanvas universel sur cette page
    $(function(){
        var $declenche = $('#declenche_offcanvas_universel');
        if ($declenche.length) {
            $declenche.removeAttr('data-bs-toggle').removeAttr('data-bs-target');
            $declenche.on('click', function(e){ e.preventDefault(); e.stopImmediatePropagation(); return false; });
        }
        var offcanvasEl = document.getElementById('offcanvas_universel');
        if (offcanvasEl) {
            offcanvasEl.addEventListener('show.bs.offcanvas', function (e) { e.preventDefault(); });
            offcanvasEl.addEventListener('shown.bs.offcanvas', function () {
                if (typeof bootstrap !== 'undefined' && bootstrap.Offcanvas) {
                    bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl).hide();
                }
            });
        }
    });
</script>

<div class="modal fade" id="modalListePrestataires" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content p-3 p-md-4" style="border-bottom: 10px solid #58b8e5; border-top: 10px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; border-radius:5px;">
      <div class="modal-header">
        <h5 class="modal-title">Liste des prestataires</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
        <div class="table-responsive">
          <table class="table table-hover" id="tableListePrestataires" style="border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <thead class="table-dark" style="background: #58b8e5 !important; color: white;">
              <tr>
                <th>Code</th>
                <th>Prestataire</th>
                <th>Ville</th>
                <th>Commune</th>
                <th>Catégorie</th>
                <th>Etat</th>
                <th>Email</th>
                <th style="width:120px;">Action</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
        <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
  <input type="hidden" id="edit_mode_presta" value="0">
  <input type="hidden" id="edit_codpresta" value="">
  <input type="hidden" id="route_liste_prestataires" value="{{ route('liste_prestataires') }}">
  <input type="hidden" id="route_get_prestataire" value="{{ route('get_prestataire') }}">
  <input type="hidden" id="route_modifier_prestataire" value="{{ route('modifier_prestataire') }}">
</div>
