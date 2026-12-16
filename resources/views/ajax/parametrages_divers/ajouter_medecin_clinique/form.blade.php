<style>
    .modern-card-exam {
        border: none;
        border-radius: 18px;
        background: linear-gradient(120deg, #f8fbff 80%, #e3f0fa 100%);
        box-shadow: 0 4px 24px 0 rgba(88,184,229,0.13), 0 1.5px 8px 0 rgba(40,40,40,0.08);
        padding: 2.2rem 2.2rem 1.5rem 2.2rem;
        margin-bottom: 2rem;
        transition: box-shadow 0.2s;
    }
    .modern-card-exam:hover {
        box-shadow: 0 8px 32px 0 rgba(88,184,229,0.18), 0 2px 12px 0 rgba(40,40,40,0.12);
    }
    .modern-badge-exam {
        display: inline-block;
        background: linear-gradient(90deg, #58b8e5 60%, #4ed19c 100%);
        color: #fff;
        font-size: 1.12rem;
        font-weight: 700;
        border-radius: 18px;
        padding: 0.7rem 1.5rem;
        margin-bottom: 1.2rem;
        text-align: center;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.13);
    }
    .modern-label-exam {
        font-size: 1.08rem;
        font-weight: 600;
        color: #2f1c9c;
        margin-bottom: 0.2rem;
    }
    .modern-btn-row-exam {
        display: flex;
        gap: 1.2rem;
        justify-content: center;
        margin-top: 1.2rem;
        margin-bottom: 0.5rem;
    }
    .modern-btn-exam {
        min-width: 140px;
        font-size: 1.08rem;
        font-weight: 600;
        border-radius: 8px;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.13);
        padding: 0.7rem 1.2rem;
        transition: background 0.18s, color 0.18s;
        border: none;
    }
    .modern-btn-exam-info {
        background-color:  #58b8e5;
        color: #fff;
    }
    .modern-btn-exam-info:hover {
        background-color:  #58b8e5;
        color: #fff;
    }
    .modern-btn-exam-cancel {
        background-color: #e55a58;
        color: #fff;
    }
    .modern-btn-exam-cancel:hover {
        background-color: #e55a58;
        color: #fff;
    }
    @media (max-width: 900px) {
        .modern-card-exam { padding: 1.2rem 0.5rem; }
        .modern-btn-exam { min-width: 100px; font-size: 0.98rem; }
    }
</style>
<style>
    #modal-blur-overlay {
        position: fixed;
        z-index: 1040;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(255,255,255,0.5);
        backdrop-filter: blur(2px);
        transition: all 0.3s;
        display: none;
    }
    .spinner-loader {
        min-height: 120px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
<div id="modal-blur-overlay"></div>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        {{-- <div class="col-12">
            <span class="modern-badge-exam">
                <i class='menu-icon tf-icons ti ti-microscope'></i> Création d'un nouvel examen
            </span>
        </div> --}}
        <div class="col-12 mb-2">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">Accueil</a> /
            </span>
            <span class="text-muted fw-light">
                <a onclick="appelle_page('parametrages_divers')" style="cursor: pointer; color: #2f1c9c;"><strong>Paramétrages divers</strong></a> /
            </span>
            <span class="fw-bold" style="color: #2f1c9c;">Nouvel examen</span>
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-exam">
            <div class="d-flex justify-content-end mb-3">
                <button type="button" class="modern-btn-exam modern-btn-exam-info" id="btnListeExamens" data-bs-toggle="modal" data-bs-target="#modalListeExamens">
                    <i class='ti ti-list'></i> Liste des examens
                </button>
            </div>
            <form onsubmit="event.preventDefault(); creer_examen();">
                <div class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label for="denomination_examen" class="modern-label-exam">Libellé de l'examen *</label>
                        <input autocomplete="off" class="form-control" type="text" id="denomination_examen" placeholder="Ex: Hémogramme, Échographie abdominale...">
                    </div>
                    <div class="col-md-3">
                        <label for="codfamexam" class="modern-label-exam">Famille *</label>
                        <select id="codfamexam" class="select2 form-select form-select-lg">
                            <option value="">Sélectionnez</option>
                            <option value="B">Biologie (B)</option>
                            <option value="Y">Imagerie (Y)</option>
                            <option value="Z">Imagerie (Z)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="codgaran_examen" class="modern-label-exam">Type de garantie *</label>
                        <select id="codgaran_examen" class="select2 form-select form-select-lg">
                            <option value="">Chargement des garanties...</option>
                        </select>
                    </div>
                </div>
                <div class="row g-3 align-items-end mt-2">
                    <div class="col-md-4">
                        <label for="numexam" class="modern-label-exam">Code examen *</label>
                        <div class="input-group">
                            <input autocomplete="on" class="form-control" type="text" id="numexam" placeholder="Ex: B001, ZE, YUS..." disabled>
                        </div>
                        <small class="form-text text-muted">Généré à partir du libellé et de la famille</small>
                    </div>
                    <div class="col-md-4">
                        <label for="codgaran_exam" class="modern-label-exam">Garantie liée *</label>
                        <select id="codgaran_exam" class="select2 form-select form-select-lg">
                            <option value="">Rechercher une garantie...</option>
                        </select>
                        <small class="form-text text-muted">Tapez pour rechercher une garantie</small>
                    </div>
                    <div class="col-md-4">
                        <label for="cot" class="modern-label-exam">Cotation (B/Z)</label>
                        <input autocomplete="off" class="form-control" type="number" id="cot" placeholder="0" min="0" step="0.01">
                    </div>
                </div>
                <input autocomplete="off" class="form-control" type="hidden" id="codgaran_affichage" readonly placeholder="Code garantie sélectionnée">
                <div class="modern-btn-row-exam mt-4">
                    <button id="btnSubmitExamen" onclick="creer_examen();" type="button" class="modern-btn-exam modern-btn-exam-info">
                        Créer l'examen <i class="ti ti-check me-1"></i>
                    </button>
                    <button onclick="appelle_page('parametrages_divers');" type="button" class="modern-btn-exam modern-btn-exam-cancel">
                        Annuler <i class="ti ti-x  me-1"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<!-- Suppression de l'offcanvas qui s'ouvre automatiquement -->
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_creer_examen" value="{{('creer_examen')}}">

<script>
    // Effet flou à l'ouverture et retrait à la fermeture
    $('#modalListeExamens').on('show.bs.modal', function(){
        $('#modal-blur-overlay').fadeIn(200);
    });
    $(document).ready(function() {
        // Charger les types de garanties pour le select "Type de garantie"
        $.ajax({
            url: '{{ route("recharger_types_garantie") }}',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(html){
                $('#codgaran_examen').html(html);
                // Transformer les options pour afficher libgaran et utiliser codgaran comme valeur
                $('#codgaran_examen option').each(function(){
                    const txt = $(this).text();
                    const parts = txt.split(' - ');
                    if (parts.length > 1) {
                        // Garder codtypgar comme valeur, afficher libtypgar
                        $(this).text(parts[1]); // libtypgar
                        $(this).val(parts[0]); // codtypgar
                    }
                });
            },
            error: function(){
                $('#codgaran_examen').html('<option value="">Erreur de chargement</option>');
            }
        });

        // Initialiser Select2 pour le select des garanties
        $('#codgaran_exam').select2({
            placeholder: 'Rechercher une garantie...',
            allowClear: true,
            width: '100%',
            language: 'fr'
        });

        // Charger les garanties pour le select "Garantie liée"
        $.ajax({
            url: '{{ route("get_garanties_list") }}',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                if (response.success) {
                    let options = '<option value="">Rechercher une garantie...</option>';
                    response.garanties.forEach(function(garantie) {
                        options += '<option value="' + garantie.codgaran + '">' + garantie.libgaran + ' (' + garantie.codgaran + ')</option>';
                    });
                    $('#codgaran_exam').html(options);
                    // Rafraîchir Select2 après le chargement des options
                    $('#codgaran_exam').trigger('change');

                    // Ajouter un événement pour mettre à jour l'affichage du codgaran
                    $('#codgaran_exam').off('change.codgaran').on('change.codgaran', function() {
                        const selectedValue = $(this).val();
                        $('#codgaran_affichage').val(selectedValue || '');
                    });
                } else {
                    $('#codgaran_exam').html('<option value="">Erreur de chargement</option>');
                }
            },
            error: function(){
                $('#codgaran_exam').html('<option value="">Erreur de chargement</option>');
            }
        });
    });

    // Examen: génération et enregistrement
    function genererCodeExamenAutoParam() {
    const libelle = ($('#denomination_examen').val() || '').trim();
    const famille = $('#codfamexam').val();
    if (!libelle || !famille) return;

    const prefix = famille.toUpperCase();
    let suffix = '';
    const lib = libelle.toLowerCase();
    const mapMots = {
        b: ['hemogramme', 'glycemie', 'uree', 'bilan', 'sang', 'urine'],
        y: ['echo', 'echographie', 'irm', 'scanner', 'tdm', 'radio'],
        z: ['echo', 'echographie', 'irm', 'scanner', 'tdm', 'radio']
    };

    const liste = mapMots[prefix.toLowerCase()] || [];
    for (const mot of liste) {
        if (lib.includes(mot)) {
            suffix = mot.substring(0, 2).toUpperCase();
            break;
        }
    }

    if (!suffix) {
        const mots = libelle.split(' ').filter(m => m.length > 0);
        suffix = (mots.length === 1
            ? mots[0].substring(0, 2)
            : mots.map(m => m[0]).join('').substring(0, 2)
        ).toUpperCase();
    }

    // Génération d'un identifiant unique : 2 chiffres + 1 lettre
    const chiffres = Math.floor(Math.random() * 90 + 10); // 10–99
    const lettres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    const lettre = lettres[Math.floor(Math.random() * lettres.length)];
    const uniqueSuffix = chiffres + lettre;

    $('#numexam').val(prefix + suffix + uniqueSuffix);

    if (prefix === 'B') $('#codgaran_examen').val('B');
    else $('#codgaran_examen').val('Z');
}
    $(document).on('input', '#denomination_examen', function(){
        // Régénérer le code après un délai pour éviter trop de calculs
        setTimeout(genererCodeExamenAutoParam, 400);
    });
    $(document).on('change', '#codfamexam', function(){
        // Régénérer automatiquement le code quand la famille change
        genererCodeExamenAutoParam();
    });
    $(document).on('click', '#btnGenererCodeExamen', genererCodeExamenAutoParam);

    function creer_examen(){
        const Toast = Swal.mixin({ toast:true, position:'center-center', showConfirmButton:true, timer:12000, timerProgressBar:true });
        const payload = {
            numexam: $('#numexam').val().trim(),
            denomination: $('#denomination_examen').val().trim(),
            codfamexam: $('#codfamexam').val(),
            codgaran: $('#codgaran_affichage').val().trim(),
            codgaran_exam: $('#codgaran_exam').val(),
            cot: $('#cot').val() || 0
        };

        // Récupérer le codtypgar depuis le select "Type de garantie"
        const typeGarantieOption = $('#codgaran_examen option:selected');
        if (typeGarantieOption.length > 0) {
            payload.codtypgar = typeGarantieOption.val(); // codtypgar
        }

        if (!payload.numexam || !payload.denomination || !payload.codfamexam || !payload.codtypgar || !payload.codgaran) {
            Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>Veuillez remplir tous les champs obligatoires.</font>" });
            return;
        }

        $.ajax({
            url: '{{ route("creer_examen") }}',
            type: 'POST',
            data: payload,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                if (response.success) {
                    Toast.fire({ icon:'success', title:"<font style='font-size:10pt;color:#073460'>Examen créé avec succès !</font>" });
                    // Rediriger vers la page des paramétrages divers
                    setTimeout(function() {
                        appelle_page('parametrages_divers');
                    }, 1500);
                } else {
                    Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>" + (response.message || 'Erreur lors de la création de l\'examen.') + "</font>" });
                }
            },
            error: function(){
                Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>Erreur serveur, veuillez réessayer.</font>" });
            }
        });
    }
</script>

<!-- Modal: Liste des examens -->

</style>
<style>
    .modern-modal-exam {
        border-radius: 18px;
        box-shadow: 0 8px 32px 0 rgba(88,184,229,0.18), 0 2px 12px 0 rgba(40,40,40,0.12);
        background: linear-gradient(120deg, #f8fbff 80%, #e3f0fa 100%);
        animation: modalFadeIn 0.5s;
        width: 900px;
        max-width: 98vw;
        min-height: 600px;
        height: 80vh;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        margin: auto;
    }
    @media (max-width: 1000px) {
        .modern-modal-exam {
            width: 98vw;
            min-height: 400px;
            height: 90vh;
        }
    }
    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(40px);}
        to { opacity: 1; transform: translateY(0);}
    }
    .modal-xl {
        display: flex !important;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
    }
    .modern-modal-header {
        background-color: #58b8e5;
        color: #fff;
        border-top-left-radius: 18px;
        border-top-right-radius: 18px;
        padding: 1.2rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .modern-modal-title {
        font-size: 1.35rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }
    .modern-modal-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: #fff;
        opacity: 0.8;
        transition: opacity 0.2s;
    }
    .modern-modal-close:hover {
        opacity: 1;
    }
    .modern-table-exam thead {
        background: #58b8e5 !important;
        color: #fff;
    }
    .modern-table-exam tbody tr:hover {
        background: #e3f0fa;
        transition: background 0.2s;
    }
    .modern-modal-footer {
        border-top: 1px solid #58b8e5;
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: flex-end;
        background: #f8fbff;
        border-bottom-left-radius: 18px;
        border-bottom-right-radius: 18px;
    }

        .modal-body {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 1.5rem 1.5rem;
            max-height: 60vh;
            min-height: 300px;
            box-sizing: border-box;
        }
        .table-responsive {
            max-height: 48vh;
            overflow-y: auto;
            margin-bottom: 1rem;
        }

        @media (max-width: 1000px) {
            .modern-modal-exam {
                width: 98vw;
                min-height: 400px;
                height: 90vh;
            }
            .modal-body {
                max-height: 65vh;
                padding: 0.5rem 0.5rem;
            }
            .table-responsive {
                max-height: 40vh;
            }
        }
</style>
</style>

<div class="modal fade" id="modalListeExamens" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content modern-modal-exam p-0">
            <div class="modern-modal-header">
                <span class="modern-modal-title">
                    <i class="ti ti-list"></i> Liste des examens
                </span>
                <button type="button" class="modern-modal-close" data-bs-dismiss="modal" aria-label="Fermer">&times;</button>
            </div>
            <div class="modal-body p-3 p-md-4">
                <!-- CSS DataTables -->
                <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
                <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

                <div class="table-responsive">
                    <table class="table table-hover modern-table-exam" id="tableListeExamens" style="border-radius:8px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.08);">
                        <thead>
                            <tr>
                                <th style="border: none; padding: 12px; color:#fff;">Code</th>
                                <th style="border: none; padding: 12px; color:#fff;">Libellé</th>
                                <th style="border: none; padding: 12px; color:#fff;">Famille</th>
                                <th style="border: none; padding: 12px; color:#fff;">Type garantie</th>
                                <th style="border: none; padding: 12px; color:#fff;">Garantie</th>
                                <th style="border: none; padding: 12px; color:#fff;">Cotation</th>
                                <th style="border: none; padding: 12px; width: 120px; color:#fff;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>

                <!-- JS DataTables -->
                <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
                <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
                <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
                <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
            </div>
            <div class="modern-modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
    <input type="hidden" id="edit_mode" value="0">
    <input type="hidden" id="edit_numexam" value="">
    <input type="hidden" id="route_liste_examens" value="{{ route('liste_examens') }}">
    <input type="hidden" id="route_modifier_examen" value="{{ route('modifier_examen') }}">
    <input type="hidden" id="route_get_examen" value="{{ route('get_examen') }}">
</div>

<script>
    // Chargement de la liste des examens au moment de l'ouverture du modal
    $('#modalListeExamens').on('shown.bs.modal', function(){
        const url = $('#route_liste_examens').val();
        const tbody = $('#tableListeExamens tbody');

        // Vérifier si DataTable est déjà initialisé
        if ($.fn.DataTable.isDataTable('#tableListeExamens')) {
            $('#tableListeExamens').DataTable().destroy();
        }

        tbody.html('<tr><td colspan="7" class="text-center">Chargement...</td></tr>');

        $.ajax({
            url: url,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                if (!response.success) {
                    tbody.html('<tr><td colspan="7" class="text-center text-danger">Erreur de chargement</td></tr>');
                    return;
                }

                const liste = response.examens || [];
                if (liste.length === 0) {
                    tbody.html('<tr><td colspan="7" class="text-center text-muted">Aucun examen trouvé</td></tr>');
                    return;
                }

                // Vider le tbody avant d'ajouter les données
                tbody.empty();

                // Ajouter les données ligne par ligne
                liste.forEach(function(x){
                    const row = tbody.append(
                        '<tr>'+
                            '<td>'+ (x.numexam||'') +'</td>'+
                            '<td>'+ (x.denomination||'') +'</td>'+
                            '<td>'+ (x.codfamexam||'') +'</td>'+
                            '<td>'+ (x.codtypgar||'') +'</td>'+
                            '<td>'+ (x.codgaran||'') +'</td>'+
                            '<td>'+ (x.cot||0) +'</td>'+
                            '<td><button type="button" class="btn btn-sm btn-warning btn-edit-examen" data-numexam="'+x.numexam+'" style="box-shadow: 3px 3px 6px rgba(0, 0, 0, 0.6);">Modifier</button></td>'+
                        '</tr>'
                    );
                });

                // Initialiser DataTables après avoir ajouté les données
                $('#tableListeExamens').DataTable({
                    responsive: true,
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
                    },
                    pageLength: 10,
                    lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Tous"]],
                    order: [[1, 'asc'], [0, 'asc']], // Trier par libellé puis par code
                    columnDefs: [
                        { orderable: false, targets: 6 }, // Désactiver le tri sur la colonne Action
                        { className: 'text-center', targets: [0, 2, 3, 4, 5, 6] }, // Centrer certaines colonnes
                        { className: 'text-start', targets: 1 } // Aligner à gauche le libellé
                    ],
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                         '<"row"<"col-sm-12"tr>>' +
                         '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    initComplete: function() {
                        // Personnaliser le style des éléments DataTables
                        $('.dataTables_length select').addClass('form-select form-select-sm');
                        $('.dataTables_filter input').addClass('form-control form-control-sm');
                        $('.dataTables_info').addClass('text-muted small');
                    },
                    drawCallback: function() {
                        // Appliquer le style aux boutons de pagination après chaque redraw
                        const $paginate = $(this.api().table().container()).find('.paginate_button');
                        $paginate.addClass('btn btn-sm btn-outline-primary');
                        $paginate.filter('.current').removeClass('btn-outline-primary').addClass('btn-primary');
                    }
                });
            },
            error: function(){
                tbody.html('<tr><td colspan="7" class="text-center text-danger">Erreur de chargement</td></tr>');
            }
        });
    });

    // Éviter les interférences globales sur les liens à l'intérieur du modal (ex: pagination DataTables)
    $('#modalListeExamens').on('click', '.dataTables_paginate a, .paginate_button a, .paginate_button', function(e){
        e.stopPropagation();
    });

    // Détruire le DataTable lors de la fermeture du modal pour éviter les conflits
    $('#modalListeExamens').on('hidden.bs.modal', function(){
        if ($.fn.DataTable.isDataTable('#tableListeExamens')) {
            $('#tableListeExamens').DataTable().destroy();
        }
        $('#modal-blur-overlay').fadeOut(200);
    });

    // Action: Modifier depuis la liste
    $(document).on('click', '.btn-edit-examen', function(){
        const numexam = $(this).data('numexam');
        const url = $('#route_get_examen').val();
        $.ajax({
            url: url,
            type: 'POST',
            data: { numexam: numexam },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                if (!response.success || !response.examen) { return; }
                const e = response.examen;
                // Remplir le formulaire
                $('#denomination_examen').val(e.denomination||'');
                $('#codfamexam').val(e.codfamexam||'').trigger('change');
                $('#codgaran_examen').val(e.codtypgar||'').trigger('change');
                $('#codgaran_exam').val(e.codgaran||'').trigger('change');
                $('#cot').val(e.cot||'');
                $('#numexam').val(e.numexam||'').prop('readonly', true);
                $('#codgaran_affichage').val(e.codgaran||'');

                // Basculer en mode édition
                $('#edit_mode').val('1');
                $('#edit_numexam').val(e.numexam||'');
                $('#btnSubmitExamen').removeClass('btn-info').addClass('btn-warning')
                    .html("Modifier l'examen <i class=\"ti ti-check me-1\"></i>")
                    .off('click').on('click', modifier_examen);

                // Fermer le modal
                $('#modalListeExamens').modal('hide');
            }
        });
    });

    function modifier_examen(){
        const Toast = Swal.mixin({ toast:true, position:'center-center', showConfirmButton:true, timer:12000, timerProgressBar:true });
        const payload = {
            numexam: $('#numexam').val().trim(),
            denomination: $('#denomination_examen').val().trim(),
            codfamexam: $('#codfamexam').val(),
            codgaran: $('#codgaran_affichage').val().trim(),
            cot: $('#cot').val() || 0
        };
        const typeGarantieOption = $('#codgaran_examen option:selected');
        if (typeGarantieOption.length > 0) payload.codtypgar = typeGarantieOption.val();

        if (!payload.numexam || !payload.denomination || !payload.codfamexam || !payload.codtypgar || !payload.codgaran) {
            Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>Veuillez remplir tous les champs obligatoires.</font>" });
            return;
        }

        $.ajax({
            url: $('#route_modifier_examen').val(),
            type: 'POST',
            data: payload,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                if (response.success) {
                    Toast.fire({ icon:'success', title:"<font style='font-size:10pt;color:#073460'>Examen modifié avec succès !</font>" });
                    // Sortir du mode édition et réinitialiser
                    $('#edit_mode').val('0');
                    $('#edit_numexam').val('');
                    $('#btnSubmitExamen').removeClass('btn-warning').addClass('btn-info')
                        .html("Créer l'examen <i class=\"ti ti-check me-1\"></i>")
                        .off('click').on('click', creer_examen);
                    setTimeout(function(){ appelle_page('parametrages_divers'); }, 1200);
                } else {
                    Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>" + (response.message || 'Erreur lors de la modification.') + "</font>" });
                }
            },
            error: function(){
                Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>Erreur serveur, veuillez réessayer.</font>" });
            }
        });
    }
</script>

