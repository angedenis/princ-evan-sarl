<div class="container-xxl flex-grow-1 container-p-y">
    <!-- En-tête moderne -->
    <div class="modern-header">
        <div class="modern-header__row">
            <div class="modern-header__left">
                <div class="header-icon-badge">
                    <i class="ti ti-building-store" style="font-size: 1.9em;"></i>
                </div>
                <div>
                    <h3>Gestion des plafonds pharmacies</h3>
                    <div class="modern-breadcrumb">
                        <a href="javascript:void(0);" onclick="appelle_page('parametrages_generales')" class="breadcrumb-link">Paramétrages</a>
                        <span>/</span>
                        <span>Plafonds pharmacies</span>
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
                    <div class="mb-3">
                        <button class="btn btn-warning px-4 py-2" onclick="ouvrir_formulaire_plafond()" style="border-radius: 8px; font-weight: 600;">
                            <i class="ti ti-pill"></i> Ajouter un plafond
                        </button>
                    </div>
                    <div class="table-responsive" style="border-radius: 8px; overflow: hidden;">
                        <table class="table table-striped table-hover mb-0">
                            <thead style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                                <tr>
                                    <th style="border: none; padding: 12px;">#</th>
                                    <th style="border: none; padding: 12px;">Code Pharmacie</th>
                                    <th style="border: none; padding: 12px;">Plafond (F CFA)</th>
                                    <th style="border: none; padding: 12px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="plafonds_pharmacies_tbody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Formulaire Plafond -->
<div class="modal fade" id="modalFormPlafondPharmacie" tabindex="-1" aria-labelledby="modalFormPlafondPharmacieLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formPlafondPharmacie">
            @csrf
            <div class="modal-content" style="border-radius: 18px;">
                <div class="modal-header" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: #fff; border-top-left-radius: 18px; border-top-right-radius: 18px;">
                    <h5 class="modal-title" id="modalFormPlafondPharmacieLabel">
                        <i class="ti ti-building"></i> Définir le plafond d'une pharmacie
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="code_pharmacie_modal" class="form-label fw-semibold">Pharmacie</label>
                        <select class="select2 form-select form-select-lg" name="code_pharmacie" id="code_pharmacie_modal" required style="border-radius: 8px;">
                            <option value="">-- Sélectionner une pharmacie --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="plafond_modal" class="form-label fw-semibold">Montant Plafond (F CFA)</label>
                        <input type="number" class="form-control" name="plafond" id="plafond_modal" min="0" required style="border-radius: 8px;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning px-4" style="border-radius: 8px; font-weight: 600;">Enregistrer</button>
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Fermer</button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .modern-header {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border-radius: 20px;
        width: 96%;
        margin: 0 auto 2em auto;
        padding: 2em;
        box-shadow: 0 8px 32px rgba(245, 158, 11, 0.25);
        color: white;
    }

    .modern-header__row {
        display: flex;
        align-items: center;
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

    .btn-warning {
        background: linear-gradient(90deg, #f59e0b 0%, #d97706 100%);
        border: none;
        color: #fff;
        transition: all 0.3s;
    }

    .btn-warning:hover {
        background: linear-gradient(90deg, #d97706 0%, #f59e0b 100%);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(245, 158, 11, 0.4);
    }
</style>

<script>
$(function(){
    charger_plafonds_pharmacies();
});

function charger_plafonds_pharmacies(){
    $.get('{{ route("plafond-pharmacie.list") }}', function(resp){
        let plafonds = resp;

        if(resp?.plafonds){
            plafonds = resp.plafonds;
        } else if(resp?.data){
            plafonds = resp.data;
        }

        if(plafonds?.data){
            plafonds = plafonds.data;
        }

        if(!Array.isArray(plafonds) && plafonds && typeof plafonds === 'object'){
            plafonds = Object.values(plafonds);
        }

        afficher_plafonds(Array.isArray(plafonds) ? plafonds : []);
    }).fail(function(){
        console.error('Erreur lors du chargement des plafonds');
        afficher_plafonds([]);
    });
}

function afficher_plafonds(plafonds){
    if(!plafonds || plafonds.length === 0){
        $('#plafonds_pharmacies_tbody').html('<tr><td colspan="4" class="text-center text-muted">Aucun plafond défini.</td></tr>');
        return;
    }
    const rows = plafonds.map((p, index) => {
        const nomPharma = p.nompresta || p.code_pharmacie || '';
        const libelcheq = p.libelcheq ? ' (' + p.libelcheq + ')' : '';
        return `
        <tr>
            <td>${index + 1}</td>
            <td>${p.code_pharmacie}${libelcheq ? ' - ' + nomPharma : ''}</td>
            <td>${parseInt(p.plafond || 0).toLocaleString('fr-FR')} F</td>
            <td>
                <button class="btn btn-sm btn-danger" onclick="supprimer_plafond('${p.code_pharmacie}')">
                    <i class="ti ti-trash"></i> Supprimer
                </button>
            </td>
        </tr>`;
    }).join('');
    $('#plafonds_pharmacies_tbody').html(rows);
}

function ouvrir_formulaire_plafond(){
    $('#modalFormPlafondPharmacie').modal('show');
    // Charger la liste des pharmacies si nécessaire
    // Initialiser Select2 pour le select des pharmacies
    setTimeout(function(){
        if($.fn.select2 && !$('#code_pharmacie_modal').hasClass('select2-hidden-accessible')){
            $('#code_pharmacie_modal').select2({
                width: '100%',
                dropdownParent: $('#modalFormPlafondPharmacie'),
                placeholder: 'Sélectionner une pharmacie'
            });
        }
    }, 200);
}

// Les autres fonctions (submit form, supprimer plafond) seront dans le fichier d'origine
</script>
