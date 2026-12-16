<style>
    .modern-card-prime {
        border: none;
        border-radius: 18px;
        background: linear-gradient(120deg, #f8fbff 80%, #e3f0fa 100%);
        box-shadow: 0 4px 24px 0 rgba(88,184,229,0.13), 0 1.5px 8px 0 rgba(40,40,40,0.08);
        padding: 2.2rem 2.2rem 1.5rem 2.2rem;
        margin-bottom: 2rem;
        transition: box-shadow 0.2s;
    }
    .modern-card-prime:hover {
        box-shadow: 0 8px 32px 0 rgba(88,184,229,0.18), 0 2px 12px 0 rgba(40,40,40,0.12);
    }
    .modern-badge-prime {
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
    .modern-label-prime {
        font-size: 1.08rem;
        font-weight: 600;
        color: #2f1c9c;
        margin-bottom: 0.2rem;
    }
    .modern-btn-row-prime {
        display: flex;
        gap: 1.2rem;
        justify-content: flex-end;
        margin-top: 1.2rem;
        margin-bottom: 0.5rem;
    }
    .modern-btn-prime {
        min-width: 120px;
        font-size: 1.08rem;
        font-weight: 600;
        border-radius: 8px;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.13);
        padding: 0.7rem 1.2rem;
        transition: background 0.18s, color 0.18s;
        border: none;
    }
    .modern-btn-prime-info {
        background: linear-gradient(90deg, #58b8e5 60%, #4ed19c 100%);
        color: #fff;
    }
    .modern-btn-prime-info:hover {
        background: linear-gradient(90deg, #4ed19c 60%, #58b8e5 100%);
        color: #fff;
    }
    .modern-btn-prime-outline {
        background: #fff;
        color: #58b8e5;
        border: 2px solid #58b8e5;
    }
    .modern-btn-prime-outline:hover {
        background: #58b8e5;
        color: #fff;
    }
    @media (max-width: 900px) {
        .modern-card-prime { padding: 1.2rem 0.5rem; }
        .modern-btn-prime { min-width: 100px; font-size: 0.98rem; }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-12" style="font-size: 1.15rem;">
            <span class="modern-badge-prime">
                <i class='menu-icon tf-icons ti ti-cash'></i> {{@$bandeau}}
            </span>
            <span class="text-muted fw-light ms-2">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">Accueil</a>
            </span>
        </div>
    </div>
    <div class="modern-card-prime">
        <form onsubmit="event.preventDefault(); $('#pa_rechercher').click();">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="modern-label-prime">Client</label>
                    <select id="pa_client" class="form-select select2">
                        <option value="">-- Tous les clients --</option>
                        @foreach(($clients ?? []) as $c)
                            <option value="{{$c->numcli}}">{{$c->numcli}} - {{$c->nomcli}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="modern-label-prime">Commercial</label>
                    <select id="pa_commercial" class="form-select select2">
                        <option value="">-- Tous les commerciaux --</option>
                        @foreach(($commerciaux ?? []) as $com)
                            <option value="{{$com->codcom}}">{{$com->codcom}} - {{$com->nomcom}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="modern-label-prime">Année</label>
                    <select id="pa_annee" class="form-select">
                        <option value="">Toutes les dates</option>
                        @for($y = 2000; $y <= date('Y'); $y++)
                        <option value="{{$y}}" @if($y == date('Y')) selected @endif>{{$y}}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <button id="pa_rechercher" class="modern-btn-prime modern-btn-prime-info" style="margin-top:6px;">Rechercher</button>
                </div>
            </div>
        </form>
    </div>
    <div class="modern-card-prime">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <label class="modern-label-prime mb-0">Afficher</label>
                <select id="pa_page_size" class="form-select d-inline-block" style="width: auto;">
                    <option value="10">10</option>
                    <option value="20" selected>20</option>
                    <option value="50">50</option>
                </select>
            </div>
            <div>
                <button id="pa_print" class="modern-btn-prime modern-btn-prime-outline">Imprimer</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>NumFam</th>
                        <th>Nom assuré</th>
                        <th>Prime base</th>
                        <th>Année (datadh)</th>
                    </tr>
                </thead>
                <tbody id="pa_tbody">
                    <tr><td colspan="5" class="text-center text-muted">Aucune recherche effectuée.</td></tr>
                </tbody>
            </table>
        </div>
        <div id="pa_pagination" class="mt-2 text-center"></div>
    </div>
</div>

<script>
    setTimeout(function(){
        try{
            if($.fn.select2){
                // determine dropdown parent (modal if present) to avoid dropdown behind modal
                var $modal = ($('#modal_prime_adherents').length ? $('#modal_prime_adherents') : null);
                var parentOpt = $modal ? { dropdownParent: $modal } : {};
                $('#pa_client').each(function(){
                    var $s = $(this);
                    if($s.hasClass('select2-hidden-accessible')){ try{ $s.select2('destroy'); }catch(e){}
                    }
                    $s.select2($.extend({ width: '100%', placeholder: 'Sélectionner un client', allowClear: true, minimumInputLength: 0 }, parentOpt));
                });
                $('#pa_commercial').each(function(){
                    var $s = $(this);
                    if($s.hasClass('select2-hidden-accessible')){ try{ $s.select2('destroy'); }catch(e){}
                    }
                    $s.select2($.extend({ width: '100%', placeholder: 'Sélectionner un commercial', allowClear: true, minimumInputLength: 0 }, parentOpt));
                });
            }
        }catch(e){ console.error('init select2 prime_adherents', e); }
    },200);

    // Pagination state
    var pa_rows = [];
    var pa_currentPage = 1;
    var pa_pageSize = 10;

    function renderPrimeAdherents(rows){
        pa_rows = rows || [];
        pa_currentPage = 1;
        pa_pageSize = parseInt($('#pa_page_size').val()||20, 10);
        renderTablePage(pa_currentPage);
    }

    function renderTablePage(page){
        if(!pa_rows || pa_rows.length === 0){
            $('#pa_tbody').html('<tr><td colspan="5" class="text-center">Aucun adhérent trouvé.</td></tr>');
            $('#pa_pagination').html('');
            return;
        }
        pa_pageSize = parseInt($('#pa_page_size').val()||20, 10);
        var total = pa_rows.length;
        var totalPages = Math.max(1, Math.ceil(total / pa_pageSize));
        if(page < 1) page = 1; if(page > totalPages) page = totalPages;
        pa_currentPage = page;
        var start = (page - 1) * pa_pageSize;
        var end = start + pa_pageSize;
        var pageRows = pa_rows.slice(start, end);

        const html = pageRows.map(r => {
            const annee = r.datadh ? (r.datadh.substring(0,4)) : '';
            const clientLabel = (r.client_numcli ? r.client_numcli + ' - ' : '') + (r.client_nomcli || '');
            return `<tr>
                        <td>${clientLabel}</td>
                        <td>${r.numfam || ''}</td>
                        <td>${r.nomassure || ''}</td>
                        <td>${r.primbase || ''}</td>
                        <td>${annee}</td>
                    </tr>`;
        }).join('');
        $('#pa_tbody').html(html);

        // render pagination
        var pager = [];
        pager.push(`<button class="btn btn-sm btn-outline-primary me-1" ${page<=1?'disabled':''} onclick="renderTablePage(${page-1})">Préc</button>`);
        // show pages near current
        var startP = Math.max(1, page-2);
        var endP = Math.min(totalPages, page+2);
        if(startP > 1) pager.push('<span class="mx-1">...</span>');
        for(var p = startP; p<=endP; p++){
            pager.push(`<button class="btn btn-sm ${p===page?'btn-primary':'btn-outline-primary'} me-1" onclick="renderTablePage(${p})">${p}</button>`);
        }
        if(endP < totalPages) pager.push('<span class="mx-1">...</span>');
        pager.push(`<button class="btn btn-sm btn-outline-primary ms-1" ${page>=totalPages?'disabled':''} onclick="renderTablePage(${page+1})">Suiv</button>`);
        $('#pa_pagination').html(pager.join(''));
    }

    $('#pa_rechercher').on('click', function(){
        const client = $('#pa_client').val() || '';
        const commercial = $('#pa_commercial').val() || '';
        const year = $('#pa_annee').val() || '';
        const url = $('#action_appelle_page').val() || '';
        if(!url){ Swal.fire({icon:'error', title:'URL introuvable'}); return; }
        $('#pa_tbody').html('<tr><td colspan="5" class="text-center">Chargement...</td></tr>');
        $.post(url, { page: 'prime_adherents_list', client_id: client, commercial_id: commercial, year: year, _token: '{{ csrf_token() }}' }, function(resp){
            if(!resp || !resp.success){
                    Swal.fire({icon:'error', title:'Erreur lors de la récupération'});
                    $('#pa_tbody').html('<tr><td colspan="5" class="text-center">Erreur lors de la récupération des données.</td></tr>');
                    return;
                }
                                    // Filtrer les résultats selon l'année contenue dans datadh
                    try {
                        const selYear = (year || '').toString();
                        let list = resp.adherents || [];

                        // Filtrer uniquement si une année est sélectionnée
                        if (selYear !== '') {
                            list = list.filter(function (r) {
                                return r.datadh && r.datadh.substring(0, 4) === selYear;
                            });
                        }

                        renderPrimeAdherents(list);
                    } catch (e) {
                        console.error(e);
                        renderPrimeAdherents(resp.adherents || []);
                    }

        }).fail(function(){
            $('#pa_tbody').html('<tr><td colspan="5" class="text-center">Erreur réseau.</td></tr>');
        });
    });

    // pagination page size change
    $(document).on('change', '#pa_page_size', function(){ renderTablePage(1); });

    // print handler: prints all filtered rows (not just current page) with logo
    $('#pa_print').on('click', function(){
        var rows = pa_rows || [];
        var logo = '{{ config('app.url') }}public/thm/img/image_pdf.jpg';
        var title = 'État - Prime des adhérents';
        var html = '<html><head><title>'+title+'</title>'+
            '<link rel="stylesheet" href="{{ config('app.url') }}public/thm/assets/css/bootstrap.min.css"/>'+
            '<style>\n'
            + 'body { font-family: Segoe UI, Arial, sans-serif; background: #f8fbff; color: #222; margin: 0; padding: 0; }\n'
            + '.etat-header { text-align: center; margin-bottom: 18px; padding-top: 18px; }\n'
            + '.etat-header img { max-height: 70px; margin-bottom: 8px; }\n'
            + '.etat-title { font-size: 1.7rem; font-weight: 700; color: #2f1c9c; margin-bottom: 0.5rem; letter-spacing: 1px; }\n'
            + '.etat-table { width: 98%; margin: 0 auto 18px auto; border-radius: 12px; overflow: hidden; border-collapse: separate; border-spacing: 0; background: #fff; box-shadow: 0 2px 12px 0 rgba(88,184,229,0.10); }\n'
            + '.etat-table th { background: linear-gradient(90deg, #58b8e5 60%, #4ed19c 100%); color: #fff; font-size: 1.08rem; font-weight: 600; border: none; padding: 10px 8px; }\n'
            + '.etat-table td { border: none; border-bottom: 1px solid #e3f0fa; font-size: 1.04rem; padding: 8px 8px; }\n'
            + '.etat-table tr:last-child td { border-bottom: none; }\n'
            + '.etat-table th, .etat-table td { text-align: center; }\n'
            + '.etat-table td:first-child, .etat-table th:first-child { text-align: left; }\n'
            + '.etat-footer { text-align: right; font-size: 0.98rem; color: #888; margin-top: 18px; margin-right: 2%; }\n'
            + '@media print { body { background: #fff; } .etat-card, .etat-header, .etat-footer { box-shadow: none !important; } }\n'
            + '</style></head><body>'+
            '<div class="etat-header">'
                +'<img src="'+logo+'" alt="Logo SOGEMAD" />'
                +'<div class="etat-title">'+title+'</div>'
            +'</div>'+
            '<table class="etat-table">'
                +'<thead><tr><th>Client</th><th>NumFam</th><th>Nom assuré</th><th>Prime base</th><th>Date adhésion</th></tr></thead><tbody>';
        rows.forEach(function(r){
            var annee = r.datadh ? r.datadh.substring(0,10) : '';
            var clientLabel = (r.client_numcli ? r.client_numcli + ' - ' : '') + (r.client_nomcli || '');
            html += '<tr><td>'+clientLabel+'</td><td>'+(r.numfam||'')+'</td><td>'+(r.nomassure||'')+'</td><td>'+(r.primbase||'')+'</td><td>'+annee+'</td></tr>';
        });
        html += '</tbody></table>';
        html += '<div class="etat-footer">Imprimé le : '+(new Date()).toLocaleDateString('fr-FR')+'</div>';
        html += '</body></html>';
        var w = window.open('', '_blank');
        w.document.write(html);
        w.document.close();
        setTimeout(function(){ w.print(); }, 500);
    });
</script>
<!-- scripts / actions similaires à ajouter_medecin -->
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_prime_adherents_list" value="{{('prime_adherents_list')}}">
