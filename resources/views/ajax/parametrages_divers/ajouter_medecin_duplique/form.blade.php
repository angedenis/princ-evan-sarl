<style>
    .modern-card-garantie {
        border: none;
        border-radius: 18px;
        background: linear-gradient(120deg, #f8fbff 80%, #e3f0fa 100%);
        box-shadow: 0 4px 24px 0 rgba(88,184,229,0.13), 0 1.5px 8px 0 rgba(40,40,40,0.08);
        padding: 2.2rem 2.2rem 1.5rem 2.2rem;
        margin-bottom: 2rem;
        transition: box-shadow 0.2s;
    }
    .modern-card-garantie:hover {
        box-shadow: 0 8px 32px 0 rgba(88,184,229,0.18), 0 2px 12px 0 rgba(40,40,40,0.12);
    }
    .modern-badge-garantie {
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
    .modern-label-garantie {
        font-size: 1.08rem;
        font-weight: 600;
        color: #2f1c9c;
        margin-bottom: 0.2rem;
    }
    .modern-btn-row-garantie {
        display: flex;
        gap: 1.2rem;
        justify-content: center;
        margin-top: 1.2rem;
        margin-bottom: 0.5rem;
    }
    .modern-btn-garantie {
        min-width: 140px;
        font-size: 1.08rem;
        font-weight: 600;
        border-radius: 8px;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.13);
        padding: 0.7rem 1.2rem;
        transition: background 0.18s, color 0.18s;
        border: none;
    }
    .modern-btn-garantie-success {
        background-color: #58b8e5;
        color: #fff;
    }
    .modern-btn-garantie-success:hover {
        background: #58b8e5;
        color: #fff;
    }
    .modern-btn-garantie-cancel {
        background: #e55a58;
        color: #fff;
    }
    .modern-btn-garantie-cancel:hover {
        background: #e55a58;
        color: #fff;
    }
    @media (max-width: 900px) {
        .modern-card-garantie { padding: 1.2rem 0.5rem; }
        .modern-btn-garantie { min-width: 100px; font-size: 0.98rem; }
    }

    /* Styles pour le modal Liste des garanties */
    .modern-modal-garantie {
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
        .modern-modal-garantie {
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
    .modern-modal-header-garantie {
        background-color: #58b8e5;
        color: #fff;
        border-top-left-radius: 18px;
        border-top-right-radius: 18px;
        padding: 1.2rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .modern-modal-title-garantie {
        font-size: 1.35rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }
    .modern-modal-close-garantie {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: #fff;
        opacity: 0.8;
        transition: opacity 0.2s;
    }
    .modern-modal-close-garantie:hover {
        opacity: 1;
    }
    .modern-table-garantie thead {
        background: #58b8e5 !important;
        color: #fff;
    }
    .modern-table-garantie tbody tr:hover {
        background: #e3f0fa;
        transition: background 0.2s;
    }
    .modern-modal-footer-garantie {
        border-top: 1px solid #58b8e5;
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: flex-end;
        background: #f8fbff;
        border-bottom-left-radius: 18px;
        border-bottom-right-radius: 18px;
    }
    #modalListeGaranties .modal-body {
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 1.5rem 1.5rem;
        max-height: 60vh;
        min-height: 300px;
        box-sizing: border-box;
    }
    #modalListeGaranties .table-responsive {
        max-height: 48vh;
        overflow-y: auto;
        margin-bottom: 1rem;
    }
    @media (max-width: 1000px) {
        .modern-modal-garantie {
            width: 98vw;
            min-height: 400px;
            height: 90vh;
        }
        #modalListeGaranties .modal-body {
            max-height: 65vh;
            padding: 0.5rem 0.5rem;
        }
        #modalListeGaranties .table-responsive {
            max-height: 40vh;
        }
    }

    /* Overlay flou pour modal */
    #modal-blur-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
        z-index: 1040;
        display: none;
        pointer-events: none;
    }

    /* Overlay flou pour modal */
    #modal-blur-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        z-index: 1040;
        display: none;
        pointer-events: none;
    }
</style>
<div id="modal-blur-overlay"></div>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        {{-- <div class="col-12">
            <span class="modern-badge-garantie">
                <i class='menu-icon tf-icons ti ti-shield-plus'></i> Création d'une nouvelle garantie
            </span>
        </div> --}}
        <div class="col-12 mb-2">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">Accueil</a> /
            </span>
            <span class="text-muted fw-light">
                <a onclick="appelle_page('parametrages_divers')" style="cursor: pointer; color: #2f1c9c;"><strong>Paramétrages divers</strong></a> /
            </span>
            <span class="fw-bold" style="color: #2f1c9c;">Nouvelle garantie</span>
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-garantie">
            <div class="d-flex justify-content-end mb-3">
                <button type="button" class="modern-btn-garantie modern-btn-garantie-success" id="btnListeGaranties" data-bs-toggle="modal" data-bs-target="#modalListeGaranties">
                    <i class='ti ti-list'></i> Liste des garanties
                </button>
            </div>
            <form onsubmit="event.preventDefault(); creer_garantie();">
                <div class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label for="libgaran_param" class="modern-label-garantie">Libellé de la garantie *</label>
                        <input autocomplete="off" class="form-control" type="text" id="libgaran_param" placeholder="Ex: Consultation, Hospitalisation...">
                    </div>
                    <div class="col-md-3">
                        <label for="codgaran_param" class="modern-label-garantie">Code garantie *</label>
                        <div class="input-group">
                            <input autocomplete="on" class="form-control" type="text" id="codgaran_param" placeholder="Ex: CONS, HOS..." disabled>
                            <button type="button" class="btn btn-outline-primary" id="btnGenererCodeGarantieParam">
                                <i class="ti ti-wand"></i> Générer
                            </button>
                        </div>
                        <small class="form-text text-muted">Généré à partir du libellé</small>
                    </div>
                    <div class="col-md-3">
                        <label for="codtypgar_param" class="modern-label-garantie">Type de garantie *</label>
                        <select id="codtypgar_param" class="select2 form-select form-select-lg">
                            <option value="">Chargement des types...</option>
                        </select>
                    </div>
                </div>
                <div class="row g-3 align-items-end mt-2">
                    <div class="col-md-4">
                        <label for="pratique_param" class="modern-label-garantie">Pratique *</label>
                        <select id="pratique_param" class="select2 form-select form-select-lg">
                            <option value="">Sélectionnez</option>
                            <option value="1">OUI</option>
                            <option value="0">NON</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="agemin_param" class="modern-label-garantie">Âge minimum</label>
                        <input autocomplete="off" class="form-control" type="number" id="agemin_param" placeholder="0" min="0" max="120" value="0">
                    </div>
                    <div class="col-md-4">
                        <label for="agemax_param" class="modern-label-garantie">Âge maximum</label>
                        <input autocomplete="off" class="form-control" type="number" id="agemax_param" placeholder="120" min="0" max="120" value="120">
                    </div>
                </div>
                <div class="modern-btn-row-garantie mt-4">
                    <button id="btnSubmitGarantie" onclick="creer_garantie();" type="button" class="modern-btn-garantie modern-btn-garantie-success">
                        Créer la garantie <i class="ti ti-check me-1"></i>
                    </button>
                    <button onclick="appelle_page('parametrages_divers');" type="button" class="modern-btn-garantie modern-btn-garantie-cancel">
                        Annuler <i class="ti ti-x  me-1"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<!-- Suppression de l'offcanvas qui s'ouvrait automatiquement -->
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_creer_garantie" value="{{('creer_garantie')}}">
<input type="hidden" id="route_liste_garanties" value="{{ route('liste_garanties') }}">
<input type="hidden" id="route_get_garantie" value="{{ route('get_garantie') }}">
<input type="hidden" id="route_modifier_garantie" value="{{ route('modifier_garantie') }}">

<!-- Modal: Liste des garanties -->
<div class="modal fade" id="modalListeGaranties" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content modern-modal-garantie p-0">
      <div class="modern-modal-header-garantie">
        <span class="modern-modal-title-garantie">
          <i class="ti ti-list"></i> Liste des garanties
        </span>
        <button type="button" class="modern-modal-close-garantie" data-bs-dismiss="modal" aria-label="Fermer">&times;</button>
      </div>
      <div class="modal-body p-3 p-md-4">
        <!-- CSS DataTables -->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

        <div class="table-responsive">
          <table class="table table-hover modern-table-garantie" id="tableListeGaranties" style="border-radius:8px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.08);">
            <thead>
              <tr>
                <th style="border: none; padding: 12px; color:#fff;">Code</th>
                <th style="border: none; padding: 12px; color:#fff;">Libellé</th>
                <th style="border: none; padding: 12px; color:#fff;">Type</th>
                <th style="border: none; padding: 12px; color:#fff;">Pratique</th>
                <th style="border: none; padding: 12px; color:#fff;">Âge min</th>
                <th style="border: none; padding: 12px; color:#fff;">Âge max</th>
                <th style="border: none; padding: 12px; width: 120px; color:#fff;">Action</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>

        <!-- JS DataTables -->
        <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
      </div>
      <div class="modern-modal-footer-garantie">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

<script>
    $(document).ready(function() {
        // Charger les types de garanties quand la page se charge
        $.ajax({
            url: '{{ route("recharger_types_garantie") }}',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(html){
                $('#codtypgar_param').html(html);
            },
            error: function(){
                $('#codtypgar_param').html('<option value="">Erreur de chargement</option>');
            }
        });

        // Effet flou lors de l'ouverture du modal
        $('#modalListeGaranties').on('show.bs.modal', function() {
            $('#modal-blur-overlay').fadeIn(200);
        });

        // Masquer l'overlay lors de la fermeture du modal
        $('#modalListeGaranties').on('hidden.bs.modal', function() {
            $('#modal-blur-overlay').fadeOut(200);
        });
    });

    function genererCodeGarantieParam(){
        const lib = ($('#libgaran_param').val()||'').trim();
        if(!lib) return;
        let code = '';
        const lower = lib.toLowerCase();
        const map = {
            consultation:'CONS', hospitalisation:'HOS', chirurgie:'CHIR', dentaire:'DENT',
            optique:'OPTIQ', pharmacie:'PHA', examen:'EXAM', biologie:'B',
            imagerie:'RADIO', soin:'SOIN'
        };
        for(const k in map){
            if(lower.includes(k)){
                code = map[k];
                break;
            }
        }
        if(!code){
            const mots = lib.split(' ').filter(m=>m.length>0);
            code = (mots.length===1? mots[0].substring(0,4) : mots.map(m=>m[0]).join('').substring(0,4)).toUpperCase();
        }
        $('#codgaran_param').val(code);
    }
    $(document).on('click', '#btnGenererCodeGarantieParam', genererCodeGarantieParam);

    function creer_garantie(){
        const Toast = Swal.mixin({ toast:true, position:'center-center', showConfirmButton:true, timer:12000, timerProgressBar:true });
        const data = {
            libgaran: $('#libgaran_param').val().trim(),
            codgaran: $('#codgaran_param').val().trim(),
            codtypgar: $('#codtypgar_param').val(),
            pratique: $('#pratique_param').val(),
            agemin: $('#agemin_param').val()||0,
            agemax: $('#agemax_param').val()||120
        };
        if(!data.libgaran || !data.codgaran || !data.codtypgar || data.pratique==='' || data.pratique===null){
            Toast.fire({icon:'error', title:"<font style='font-size:10pt;color:#073460'>Veuillez remplir tous les champs obligatoires.</font>"});
            return;
        }
        $.ajax({
            url: '{{ route("creer_garantie") }}',
            type: 'POST',
            data: data,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(resp){
                if(resp.success){
                    Toast.fire({icon:'success', title:"<font style='font-size:10pt;color:#073460'>Garantie créée avec succès !</font>"});
                    setTimeout(function() { appelle_page('parametrages_divers'); }, 1500);
                }else{
                    Toast.fire({icon:'error', title:"<font style='font-size:10pt;color:#073460'>"+(resp.message||'Erreur lors de la création de la garantie.')+"</font>"});
                }
            },
            error: function(){
                Toast.fire({icon:'error', title:"<font style='font-size:10pt;color:#073460'>Erreur serveur, veuillez réessayer.</font>"});
            }
        });
    }

    // Chargement de la liste des garanties au moment de l'ouverture du modal
    $('#modalListeGaranties').on('shown.bs.modal', function(){
        const url = $('#route_liste_garanties').val();
        const tbody = $('#tableListeGaranties tbody');

        if ($.fn.DataTable.isDataTable('#tableListeGaranties')) {
            $('#tableListeGaranties').DataTable().destroy();
        }
        tbody.html('<tr><td colspan="7" class="text-center">Chargement...</td></tr>');

        $.ajax({
            url: url,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                if (!response.success) { tbody.html('<tr><td colspan="7" class="text-center text-danger">Erreur de chargement</td></tr>'); return; }
                const liste = response.garanties || [];
                if (liste.length === 0) { tbody.html('<tr><td colspan="7" class="text-center text-muted">Aucune garantie trouvée</td></tr>'); return; }

                tbody.empty();
                liste.forEach(function(g){
                    tbody.append(
                        '<tr>'+
                          '<td>'+ (g.codgaran||'') +'</td>'+
                          '<td>'+ (g.libgaran||'') +'</td>'+
                          '<td>'+ (g.codtypgar||'') +'</td>'+
                          '<td>'+ ((g.pratique==1?'OUI':(g.pratique==0?'NON':''))) +'</td>'+
                          '<td>'+ (g.agemin!=null? g.agemin : '') +'</td>'+
                          '<td>'+ (g.agemax!=null? g.agemax : '') +'</td>'+
                          '<td><button type="button" class="btn btn-sm btn-warning btn-edit-garantie" data-codgaran="'+g.codgaran+'" style="box-shadow: 3px 3px 6px rgba(0,0,0,.6); border-radius:20px;">Modifier</button></td>'+
                        '</tr>'
                    );
                });

                $('#tableListeGaranties').DataTable({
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
                         '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    drawCallback: function(){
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
    $('#modalListeGaranties').on('click', '.dataTables_paginate a, .paginate_button a, .paginate_button', function(e){ e.stopPropagation(); });

    // Action: Modifier une garantie depuis la liste
    $(document).on('click', '.btn-edit-garantie', function(){
        const codgaran = $(this).data('codgaran');
        const url = $('#route_get_garantie').val();
        $.ajax({
            url: url,
            type: 'POST',
            data: { codgaran: codgaran },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(resp){
                if (!resp.success || !resp.garantie) return;
                const g = resp.garantie;
                $('#libgaran_param').val(g.libgaran||'');
                $('#codgaran_param').val(g.codgaran||'').prop('readonly', true);
                $('#codtypgar_param').val(g.codtypgar||'').trigger('change');
                $('#pratique_param').val(g.pratique!=null? String(g.pratique):'').trigger('change');
                $('#agemin_param').val(g.agemin!=null? g.agemin: '');
                $('#agemax_param').val(g.agemax!=null? g.agemax: '');

                $('#btnSubmitGarantie').removeClass('btn-success').addClass('btn-warning')
                    .html("Modifier la garantie <i class=\"ti ti-check me-1\"></i>")
                    .off('click').on('click', modifier_garantie);

                $('#modalListeGaranties').modal('hide');
            }
        });
    });

    function modifier_garantie(){
        const Toast = Swal.mixin({ toast:true, position:'center-center', showConfirmButton:true, timer:12000, timerProgressBar:true });
        const data = {
            libgaran: $('#libgaran_param').val().trim(),
            codgaran: $('#codgaran_param').val().trim(),
            codtypgar: $('#codtypgar_param').val(),
            pratique: $('#pratique_param').val(),
            agemin: $('#agemin_param').val()||0,
            agemax: $('#agemax_param').val()||120
        };
        if(!data.libgaran || !data.codgaran || !data.codtypgar || data.pratique==='' || data.pratique===null){
            Toast.fire({icon:'error', title:"<font style='font-size:10pt;color:#073460'>Veuillez remplir tous les champs obligatoires.</font>"});
            return;
        }
        $.ajax({
            url: $('#route_modifier_garantie').val(),
            type: 'POST',
            data: data,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(resp){
                if(resp.success){
                    Toast.fire({icon:'success', title:"<font style='font-size:10pt;color:#073460'>Garantie modifiée avec succès !</font>"});
                    $('#btnSubmitGarantie').removeClass('btn-warning').addClass('btn-success')
                        .html("Créer la garantie <i class=\"ti ti-check me-1\"></i>")
                        .off('click').on('click', creer_garantie);
                    setTimeout(function(){ appelle_page('parametrages_divers'); }, 1200);
                }else{
                    Toast.fire({icon:'error', title:"<font style='font-size:10pt;color:#073460'>"+(resp.message||'Erreur lors de la modification de la garantie.')+"</font>"});
                }
            },
            error: function(){
                Toast.fire({icon:'error', title:"<font style='font-size:10pt;color:#073460'>Erreur serveur, veuillez réessayer.</font>"});
            }
        });
    }
</script>

