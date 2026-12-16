<div class="container-xxl flex-grow-1 container-p-y">
    <!-- En-tête moderne -->
    <div class="modern-header">
        <div class="modern-header__row">
            <div class="modern-header__left">
                <div class="header-icon-badge">
                    <i class="ti ti-circle-check" style="font-size: 1.9em;"></i>
                </div>
                <div>
                    <h3>Autoriser médicament non remboursé</h3>
                    <div class="modern-breadcrumb">
                        <a href="javascript:void(0);" onclick="appelle_page('parametrages_generales')" class="breadcrumb-link">Paramétrages</a>
                        <span>/</span>
                        <span>Autoriser médicament</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="row">
        <div class="col-12">
            <div class="card" style="border-radius: 16px; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);">
                <div class="card-body p-4">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Matricule</label>
                            <input type="text" id="ex_matricule" class="form-control" placeholder="SXXXXXXXXXXXXX" style="border-radius: 8px; border: 2px solid #e9ecef;" />
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Médicament (code)</label>
                            <select id="ex_pr_code" class="form-select select2" style="border-radius: 8px; border: 2px solid #e9ecef;">
                                <option value="">-- Rechercher un médicament --</option>
                            </select>
                            <small class="text-muted">Tapez pour rechercher un médicament.</small>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button class="btn btn-primary px-4 py-2" onclick="ajouter_exception_modal()" style="border-radius: 8px; font-weight: 600;">
                            <i class="ti ti-plus"></i> Ajouter
                        </button>
                    </div>
                    <hr class="my-4">
                    <div class="mb-3">
                        <input type="text" id="ex_search" class="form-control" placeholder="Filtrer (matricule / code / nom)" oninput="charger_exceptions_modal()" style="border-radius: 8px; border: 2px solid #e9ecef;" />
                    </div>
                    <div class="table-responsive" style="border-radius: 8px; overflow: hidden;">
                        <table class="table table-striped table-hover mb-0">
                            <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                <tr>
                                    <th style="border: none; padding: 12px;">Matricule</th>
                                    <th style="border: none; padding: 12px;">Code</th>
                                    <th style="border: none; padding: 12px;">Médicament</th>
                                    <th style="border: none; padding: 12px;">Date</th>
                                    <th style="border: none; padding: 12px;"></th>
                                </tr>
                            </thead>
                            <tbody id="exceptions_tbody_modal"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .modern-header {
        background: linear-gradient(135deg, #4169E1 0%, #4e576f 100%);
        border-radius: 20px;
        width: 96%;
        margin: 0 auto 2em auto;
        padding: 2em;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.25);
        color: white;
    }

    .modern-header__row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1.4em;
    }

    .modern-header__left {
        display: flex;
        align-items: center;
        gap: 1em;
    }

    .modern-header h3 {
        font-size: 1.9em;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
    }

    .modern-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5em;
        margin: 0.25em 0 0;
        font-size: 0.95em;
        color: rgba(255, 255, 255, 0.85);
    }

    .modern-breadcrumb span { opacity: 0.7; }

    .modern-header .breadcrumb-link {
        color: white;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }

    .modern-header .breadcrumb-link:hover {
        text-decoration: underline;
        opacity: 0.8;
    }

    .header-icon-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 0.8em;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
        color: #fff;
    }
</style>

<script>
$(function(){
    // Initialiser Select2
    setTimeout(function(){
        try{
            if ($.fn.select2) {
                $('#ex_pr_code').select2({
                    width: '100%',
                    placeholder: 'Rechercher un médicament…',
                    ajax: {
                        url: $('#action_recherche_liste_medicaments').val() || 'recherche_liste_medicaments',
                        type: 'POST',
                        delay: 250,
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        data: function (params) { return { q: params.term||'' }; },
                        processResults: function (data) {
                            let list = [];
                            try { list = (typeof data === 'string') ? JSON.parse(data) : data; } catch(e) { list = []; }
                            return { results: (list||[]).map(it => ({ id: it.pr_code, text: it.pr_code+' - '+it.pr_nom })) };
                        }
                    },
                    minimumInputLength: 0
                });
            }
        }catch(e){ console.error('init select2', e); }

        // Charger la liste
        charger_exceptions_modal();
    }, 200);
});

function charger_exceptions_modal(){
    const term = $('#ex_search').val()||'';
    $.post('exceptions_rembourse_list', { term: term, _token: '{{csrf_token()}}' }, function(resp){
        if(!resp.success){ return; }
        const rows = (resp.exceptions||[]).map(ex => `
            <tr>
                <td>${ex.matricule}</td>
                <td>${ex.pr_code}</td>
                <td>${ex.pr_nom||''}</td>
                <td>${(ex.created_at||'').replace('T',' ').substring(0,16)}</td>
                <td class="text-end"><button class="btn btn-sm btn-danger" onclick="supprimer_exception_modal(${ex.id})">Supprimer</button></td>
            </tr>`).join('');
        $('#exceptions_tbody_modal').html(rows || '<tr><td colspan="5" class="text-center text-muted">Aucun résultat</td></tr>');
    });
}

function ajouter_exception_modal(){
    const matricule = ($('#ex_matricule').val()||'').trim();
    const pr_code = ($('#ex_pr_code').val()||'').trim();
    if(!matricule || !pr_code){
        Swal.fire({icon:'error', title:'Renseignez matricule et médicament'});
        return;
    }
    $.post('exceptions_rembourse_add', { matricule, pr_code, _token: '{{csrf_token()}}' }, function(resp){
        if(resp.success){
            $('#ex_matricule').val('');
            $('#ex_pr_code').val(null).trigger('change');
            charger_exceptions_modal();
            Swal.fire({icon:'success', title:'Ajout effectué', timer: 1500, showConfirmButton: false});
        }else{
            Swal.fire({icon:'error', title: resp.message||'Erreur'});
        }
    });
}

function supprimer_exception_modal(id){
    if(!confirm('Supprimer cette exception ?')) return;
    $.post('exceptions_rembourse_delete', { id, _token: '{{csrf_token()}}' }, function(resp){
        if(resp.success){ charger_exceptions_modal(); }
    });
}
</script>
