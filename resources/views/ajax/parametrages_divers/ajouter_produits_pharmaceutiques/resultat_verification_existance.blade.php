@php use App\Models\All_model; use Illuminate\Support\Facades\DB; $all_model = new All_model(); @endphp

@if(count($donnees) > 0)
<style>
    .modern-card-verif-pharma {
        background: #fff;
        border: 1px solid #e3eaf2;
        border-radius: 18px;
        box-shadow: 0 8px 26px rgba(32, 54, 83, 0.06);
        padding: 20px;
        margin: 0;
        position: relative;
    }

    .pharma-results-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
        padding: 14px 16px;
        border: 1px solid #dfeaf3;
        border-radius: 14px;
        background: linear-gradient(110deg, #f3f9ff, #f3fbf7);
    }

    .pharma-results-summary__main {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 12px;
    }

    .pharma-results-summary__icon {
        display: inline-flex;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #e4f1ff;
        color: #176bc0;
        font-size: 21px;
    }

    .pharma-results-summary h6 {
        margin: 0;
        color: #203653;
        font-size: 0.98rem;
        font-weight: 750;
    }

    .pharma-results-summary p {
        margin: 3px 0 0;
        color: #71809a;
        font-size: 0.82rem;
    }

    .pharma-results-count {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border: 1px solid #ccebdd;
        border-radius: 999px;
        background: #e9f8f0;
        color: #13734d;
        font-size: 0.8rem;
        font-weight: 650;
        white-space: nowrap;
    }

    .pharma-results-count strong {
        font-size: 1rem;
    }

    .pharma-results-table-wrap {
        max-height: 440px;
        overflow: auto;
        border: 1px solid #e5ebf2;
        border-radius: 13px;
        background: #fff;
        scrollbar-color: #b8c8d8 #f0f4f8;
        scrollbar-width: thin;
    }

    .modern-card-verif-pharma table.pharma-results-table {
        min-width: 940px;
        margin: 0;
        background: #fff;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.9rem;
    }

    .modern-card-verif-pharma .pharma-results-table th {
        position: sticky;
        z-index: 1;
        top: 0;
        padding: 13px 14px;
        background: #f1f5f9;
        color: #52647a;
        border-bottom: 1px solid #e3eaf2;
        font-size: 0.72rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .modern-card-verif-pharma .pharma-results-table td {
        padding: 12px 14px;
        background: #fff;
        color: #34465d;
        border-bottom: 1px solid #edf1f5;
        vertical-align: middle;
        line-height: 1.45;
    }

    .modern-card-verif-pharma .pharma-results-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .modern-card-verif-pharma .pharma-results-table tbody tr:hover td {
        background: #f7fbff;
    }

    .modern-card-verif-pharma .pharma-results-table td:nth-child(3) {
        color: #71809a;
        font-size: 0.82rem;
    }

    .modern-card-verif-pharma .form-control-sm {
        min-width: 180px;
        min-height: 38px;
        border-radius: 9px;
        border: 1px solid #d7e1eb;
        font-size: 0.9rem;
        background: #fff;
        color: #203653;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .modern-card-verif-pharma .form-control-sm:focus {
        border-color: #57a5db;
        box-shadow: 0 0 0 3px rgba(23, 107, 192, 0.12);
        background: #fff;
        color: #203653;
    }

    .modern-card-verif-pharma .btn-group {
        display: inline-flex;
        flex-wrap: nowrap;
        gap: 6px;
    }

    .modern-card-verif-pharma .btn-group .btn {
        display: inline-flex;
        width: 36px;
        height: 36px;
        align-items: center;
        justify-content: center;
        padding: 0;
        margin: 0 !important;
        border: 1px solid transparent;
        border-radius: 10px !important;
        box-shadow: none;
        font-size: 1rem;
        transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .modern-card-verif-pharma .btn-group .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(32, 54, 83, 0.13);
    }

    .modern-card-verif-pharma .btn-info {
        background: #176bc0;
        color: #fff;
    }

    .modern-card-verif-pharma .btn-info:hover {
        background: #125aa4;
        color: #fff;
    }

    .modern-card-verif-pharma .btn-warning {
        border-color: #f4dfb4;
        background: #fff7e7;
        color: #9a5a08;
    }

    .modern-card-verif-pharma .btn-warning:hover {
        background: #ffedc7;
        color: #804900;
    }

    .modern-card-verif-pharma .btn-success {
        background: #16835d;
        color: #fff;
    }

    .modern-card-verif-pharma .btn-success:hover {
        background: #116c4c;
        color: #fff;
    }

    .modern-card-verif-pharma .btn-danger {
        background: #fff0ef;
        border-color: #f4d0cd;
        color: #c33b35;
    }

    .modern-card-verif-pharma .btn-danger:hover {
        background: #ffe2df;
        color: #a92c27;
    }

    .modern-card-verif-pharma .badge-remb {
        display: inline-block;
        padding: 6px 9px;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.01em;
        white-space: nowrap;
    }

    .modern-card-verif-pharma .badge-remb.bg-success {
        border-color: #ccebdd;
        background: #e9f8f0 !important;
        color: #13734d;
    }

    .modern-card-verif-pharma .badge-remb.bg-danger {
        border-color: #f4d0cd;
        background: #fff0ef !important;
        color: #b63731;
    }

    .modern-card-verif-pharma .btn-group .btn:focus-visible {
        outline: 3px solid rgba(23, 107, 192, 0.22);
        outline-offset: 2px;
    }

    @media (max-width: 767.98px) {
        .modern-card-verif-pharma {
            padding: 14px;
            border-radius: 15px;
        }

        .pharma-results-summary {
            align-items: flex-start;
            flex-direction: column;
        }

        .pharma-results-count {
            margin-left: 54px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .modern-card-verif-pharma *,
        .modern-card-verif-pharma *::before,
        .modern-card-verif-pharma *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
    }

    /* Styles pour le modal des pathologies */
    .modal-backdrop.show {
        backdrop-filter: blur(8px);
        background-color: rgba(0, 0, 0, 0.6);
    }

    #modalPathologies .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        animation: slideInModal 0.4s ease-out;
    }

    @keyframes slideInModal {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    #modalPathologies .modal-header {
        border-bottom: 2px solid rgba(255, 255, 255, 0.15);
        padding: 1.5rem;
        border-radius: 16px 16px 0 0;
    }

    #modalPathologies .modal-body {
        padding: 2rem;
    }

    #modalPathologies .list-group-item {
        border: 1.5px solid #e8e8f0;
        margin-bottom: 0.6rem;
        background: #fff;
        transition: all 0.3s ease;
        border-radius: 10px;
        padding: 1rem;
    }

    #modalPathologies .list-group-item:hover {
        background: #f8faff;
        border-color: #667eea;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        transform: translateX(4px);
    }

    #modalPathologies .list-group-item input[type="checkbox"]:checked + div {
        color: #667eea;
        font-weight: 600;
    }

    #modalPathologies .form-control {
        border-radius: 10px;
        border: 2px solid #e0e0e0;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background: #f9fafb;
    }

    #modalPathologies .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.3rem rgba(102, 126, 234, 0.15);
        background: #fff;
    }

    #modalPathologies .modal-footer {
        border-top: 2px solid rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
        background: #f9fafb;
        border-radius: 0 0 16px 16px;
    }

    #modalPathologies #pathologies-list {
        background: #fafbfc;
        border-radius: 10px;
        padding: 0.5rem;
    }

</style>
<div class="modern-card-verif-pharma">
    <div class="pharma-results-summary" role="status">
        <div class="pharma-results-summary__main">
            <span class="pharma-results-summary__icon"><i class="ti ti-clipboard-check" aria-hidden="true"></i></span>
            <div>
                <h6>Correspondances trouvées</h6>
                <p>Vérifiez les informations avant de modifier ou lier un médicament.</p>
            </div>
        </div>
        <span class="pharma-results-count">
            <strong>{{ count($donnees) }}</strong>
            résultat{{ count($donnees) > 1 ? 's' : '' }}
        </span>
    </div>
    <div class="pharma-results-table-wrap" role="region" aria-label="Résultats de médicaments" tabindex="0">
        <table class="table table-sm align-middle pharma-results-table" aria-label="Correspondances des médicaments">
            <thead>
                <tr>
                    <th scope="col" style="width:48%;">Nom</th>
                    <th scope="col" style="width:22%;">Pathologie</th>
                    <th scope="col" style="width:10%;">Code</th>
                    <th scope="col" style="width:8%;">Remb.</th>
                    <th scope="col" style="width:12%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                    @foreach($donnees as $value)
                        @php $code_produit = $all_model->verifie_si_un_medicament_a_ete_servi_au_moins_une_fois($value->pr_code); @endphp
                        <tr class="med-row" data-prcode="{{$value->pr_code}}" data-remb="{{$value->rembourse_en_comp ?? 0}}">
                            <td>
                                <input type="text" class="form-control form-control-sm pr-nom-input" data-prcode="{{$value->pr_code}}" value="{{$value->pr_nom}}" autocomplete="off">
                            </td>
                            @php
                                $pr = trim($value->pr_code ?? '');
                                $rows = DB::table('patho_soigne as ps')
                                        ->join('pathologie as pa', 'pa.codpat', '=', 'ps.codpat')
                                        ->select('ps.codpat', 'pa.libelle')
                                        ->where('ps.pr_code', $pr)
                                        ->get();
                                $codpats = $rows->pluck('codpat')->unique()->values()->toArray();
                                $libelles = $rows->pluck('libelle')->unique()->values()->toArray();
                                if(empty($codpats)){
                                        // Fallback via model method
                                        $aff = $all_model->infos_affections_liees($pr) ?? [];
                                        $codpats = collect($aff)->map(function($r){ return is_object($r) ? ($r->codpat ?? null) : ($r['codpat'] ?? null); })->filter()->unique()->values()->toArray();
                                        if(!empty($codpats)){
                                                $libelles = DB::table('pathologie')->whereIn('codpat', $codpats)->pluck('libelle')->unique()->values()->toArray();
                                        }
                                }
                            @endphp
                            <td>{{ empty($libelles) ? 'PAS DE PATHOLOGIE DÉCLARÉE' : implode(', ', $libelles) }}</td>
                            <td>{{ empty($codpats) ? 'PAS DE PATHOLOGIE DÉCLARÉE' : implode(', ', $codpats) }}</td>
                            @php $rembourseEnComp = (int)($value->rembourse_en_comp ?? 0); @endphp
                            <td>
                                @if($rembourseEnComp === 1)
                                    <span class="badge bg-danger badge-remb">Non remboursé</span>
                                @else
                                    <span class="badge bg-success badge-remb">Remboursé</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group" style="gap:6px;">
                                    <button type="button" class="btn btn-info me-1 mb-1 btn-mod" data-prcode="{{$value->pr_code}}" onclick="modifier_medicament('{{$value->pr_code}}')" title="Modifier le médicament" aria-label="Modifier le médicament"><i class="ti ti-edit ti-md" aria-hidden="true"></i></button>
                                    <button type="button" class="btn btn-warning me-1 mb-1 btn-path" data-prcode="{{$value->pr_code}}" data-codpats='@json($codpats)' onclick="gerer_pathologies('{{$value->pr_code}}')" title="Gérer les pathologies" aria-label="Gérer les pathologies"><i class="ti ti-link ti-md" aria-hidden="true"></i></button>
                                    @if(count($code_produit) === 0)
                                    <button type="button" class="btn btn-danger me-1 mb-1" onclick="supprime_la_ligne('pharmaprod', 'pr_code' , '{{$value->pr_code}}', 'refresh_verif_produit');" title="Supprimer le médicament" aria-label="Supprimer le médicament"><i class="ti ti-trash ti-md" aria-hidden="true"></i></button>
                                    @endif
                                    @php $next = (($value->rembourse_en_comp ?? 0) == 1) ? 0 : 1; @endphp
                                    <button type="button"
                                        class="btn mb-1 btn-tog {{ ($value->rembourse_en_comp ?? 0)==1 ? 'btn-danger' : 'btn-success' }}"
                                        data-prcode="{{$value->pr_code}}"
                                        onclick="toggle_remboursement_from_result('{{$value->pr_code}}')"
                                        title="{{ ($value->rembourse_en_comp ?? 0)==1 ? 'Bloqué' : 'Débloqué' }}">
                                        <i class="ti {{ ($value->rembourse_en_comp ?? 0)==1 ? 'ti-lock' : 'ti-lock-open' }} ti-md"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modale pour gérer les pathologies -->
<div class="modal fade" id="modalPathologies" tabindex="-1" aria-labelledby="modalPathologiesLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #58b8e5 100%); color: #fff;">
                <div>
                    <h5 class="modal-title" id="modalPathologiesLabel" style="margin-bottom: 0.3rem; color:#fff;">
                        <i class="bi bi-heart-pulse me-2"></i>Gestion des pathologies
                    </h5>
                    <small style="opacity: 0.9; font-weight: 400;">Associez les pathologies à ce médicament</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.8;"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color: #2d2d44;">Médicament sélectionné :</label>
                    <div id="medicament-info" class="text-muted p-3" style="background: #f0f5ff; border-left: 4px solid #667eea; border-radius: 8px; font-weight: 500;"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color: #2d2d44;">Rechercher une pathologie :</label>
                    <input type="text" id="search-pathologie" class="form-control" placeholder="Tapez le code ou le nom...">
                </div>
                <div class="mb-2">
                    <small class="text-muted">Cliquez sur les pathologies pour les sélectionner</small>
                </div>
                <div id="pathologies-list" style="max-height: 400px; overflow-y: auto;">
                    <div class="text-center p-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted">Chargement des pathologies...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 8px;">
                    <i class="bi bi-x-circle me-2"></i>Annuler
                </button>
                <button type="button" class="btn btn-primary" onclick="sauvegarder_pathologies()" style="background: linear-gradient(135deg, #667eea 0%, #58b8e5 100%); border: none; border-radius: 8px; padding: 0.6rem 1.5rem;">
                    <i class="bi bi-check-circle me-2"></i>Enregistrer les modifications
                </button>
            </div>
        </div>
    </div>
</div>

<script>
var currentPrCode = null;
var allPathologies = [];
var selectedPathologies = [];

function gerer_pathologies(pr_code) {
    currentPrCode = pr_code;
    const $row = $('.med-row[data-prcode="'+pr_code+'"]');
    const prNom = $('.pr-nom-input[data-prcode="'+pr_code+'"]').val();
    const $btn = $('.btn-path[data-prcode="'+pr_code+'"]');
    const currentCodpats = $btn.attr('data-codpats');

    try {
        selectedPathologies = currentCodpats ? JSON.parse(currentCodpats) : [];
    } catch(e) {
        selectedPathologies = [];
    }

    $('#medicament-info').html('<strong>'+pr_code+'</strong> - '+prNom);

    // Ouvrir la modale
    const modal = new bootstrap.Modal(document.getElementById('modalPathologies'));
    modal.show();

    // Charger les pathologies
    charger_pathologies();
}

function charger_pathologies() {
    const path = $("#action_liste_pathologies").val() || 'liste_pathologies';

    $.get(path, function(resp) {
        if(resp && resp.success && resp.data) {
            allPathologies = resp.data;
            afficher_pathologies(allPathologies);
        } else {
            $('#pathologies-list').html('<div class="alert alert-warning">Aucune pathologie disponible</div>');
        }
    }).fail(function() {
        $('#pathologies-list').html('<div class="alert alert-danger">Erreur de chargement des pathologies</div>');
    });
}

function afficher_pathologies(pathologies) {
    // On récupère l'état courant des cases cochées avant de réafficher
    const checkedMap = {};
    $('.patho-checkbox').each(function() {
        if ($(this).is(':checked')) {
            checkedMap[$(this).val()] = true;
        }
    });

    let html = '<div class="list-group">';

    if(pathologies.length === 0) {
        html += '<div class="alert alert-info">Aucune pathologie trouvée</div>';
    } else {
        pathologies.forEach(function(patho) {
            // On conserve l'état coché même après recherche
            const isChecked = checkedMap[patho.codpat] || selectedPathologies.includes(String(patho.codpat));
            html += `
                <label class="list-group-item d-flex align-items-center" style="cursor: pointer;">
                    <input type="checkbox" class="form-check-input me-3 patho-checkbox"
                           value="${patho.codpat}"
                           ${isChecked ? 'checked' : ''}
                           style="cursor: pointer;">
                    <div>
                        <strong>${patho.codpat}</strong> - ${patho.libelle || 'Sans nom'}
                    </div>
                </label>
            `;
        });
    }

    html += '</div>';
    $('#pathologies-list').html(html);

    // Gestion de la recherche
    $('#search-pathologie').off('input').on('input', function() {
        const search = $(this).val().toLowerCase();
        const filtered = allPathologies.filter(function(p) {
            return (p.codpat && p.codpat.toLowerCase().includes(search)) ||
                   (p.libelle && p.libelle.toLowerCase().includes(search));
        });
        afficher_pathologies(filtered);
    });
}

function sauvegarder_pathologies() {
    const selected = [];
    $('.patho-checkbox:checked').each(function() {
        selected.push($(this).val());
    });

    // On convertit tout en string pour éviter les soucis de comparaison
    const oldSelection = selectedPathologies.map(String);
    const newSelection = selected.map(String);

    // Pathologies à ajouter : cochées maintenant mais pas avant
    const toAdd = newSelection.filter(x => !oldSelection.includes(x));
    // Pathologies à retirer : étaient cochées avant mais plus maintenant
    const toRemove = oldSelection.filter(x => !newSelection.includes(x));

    if (toAdd.length === 0 && toRemove.length === 0) {
        Swal.fire({
            icon: 'info',
            title: 'Aucune modification à enregistrer',
            timer: 1500,
            toast: true,
            position: 'top-center',
            showConfirmButton: false
        });
        return;
    }

    const path = $("#action_associer_pathologies").val() || 'associer_pathologies_medicament';

    // Désactiver le bouton
    const $btnSave = $('#modalPathologies .btn-primary');
    $btnSave.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Enregistrement...');

    // Envoyer la liste complète des pathologies sélectionnées (route attend `codpats`)
    $.post(path, {
        pr_code: currentPrCode,
        codpats: selected,
        _token: '{{ csrf_token() }}'
    }, function(resp) {
            if(resp && resp.success) {
                // Mettre à jour l'état local et la ligne correspondante immédiatement
                selectedPathologies = newSelection.slice();
                // Mettre à jour l'attribut data-codpats du bouton lié
                const $btnPath = $('.btn-path[data-prcode="'+currentPrCode+'"]');
                if ($btnPath.length) {
                    $btnPath.attr('data-codpats', JSON.stringify(selectedPathologies));
                }

                // Construire la liste des libellés à partir de `allPathologies`
                const libelles = selectedPathologies.map(function(code) {
                    const found = allPathologies.find(function(p) { return String(p.codpat) === String(code); });
                    return found ? (found.libelle || code) : code;
                }).filter(Boolean);

                const $row = $('.med-row[data-prcode="'+currentPrCode+'"]');
                if ($row.length) {
                    $row.find('td').eq(1).text(libelles.length ? libelles.join(', ') : 'PAS DE PATHOLOGIE DÉCLARÉE');
                    $row.find('td').eq(2).text(selectedPathologies.length ? selectedPathologies.join(', ') : 'PAS DE PATHOLOGIE DÉCLARÉE');
                }

                // Optionnel: rafraîchir le tableau complet si vous préférez
                // actualiser_tableau_resultat(currentPrCode);

                Swal.fire({
                    icon:'success',
                    title:'Modifications enregistrées',
                    timer:1500,
                    toast:true,
                    position:'top-center',
                    showConfirmButton:false
                }).then(() => {
                    bootstrap.Modal.getInstance(document.getElementById('modalPathologies')).hide();
                    $btnSave.prop('disabled', false).html('<i class="fa fa-save me-2"></i>Enregistrer');
                });
        } else {
            Swal.fire({
                icon:'error',
                title: resp.message || 'Erreur lors de l\'enregistrement',
                timer:2000,
                toast:true,
                position:'top-center',
                showConfirmButton:false
            });
            $btnSave.prop('disabled', false).html('<i class="fa fa-save me-2"></i>Enregistrer');
        }
    }).fail(function() {
        Swal.fire({
            icon:'error',
            title:'Erreur serveur',
            timer:2000,
            toast:true,
            position:'top-center',
            showConfirmButton:false
        });
        $btnSave.prop('disabled', false).html('<i class="fa fa-save me-2"></i>Enregistrer');
    });
}

function actualiser_tableau_resultat() {
    // Appel AJAX pour récupérer le contenu mis à jour de la div
    const formData = new FormData(document.querySelector('form'));

    $.ajax({
        url: 'verification_existance_produit_pharmaceutique',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(html) {
            // Remplacer la div modern-card-verif-pharma
            const newContent = $(html).find('.modern-card-verif-pharma');
            if(newContent.length > 0) {
                $('.modern-card-verif-pharma').replaceWith(newContent);
            }
        },
        error: function() {
            console.log('Erreur lors de la mise à jour du tableau');
        }
    });
}

function modifier_medicament(pr_code){
    try{
        const path = $("#action_modifier_produit_pharmaceutique").val() || 'modifier_produit_pharmaceutique';
        const url = path;
        const pr_nom = ($('.pr-nom-input[data-prcode="'+pr_code+'"]').val() || '').trim();
        if(pr_nom === ''){
            Swal.fire({ icon:'error', title:'Nom requis', timer:2000, toast:true, position:'top-center', showConfirmButton:false });
            return;
        }
        const $input = $('.pr-nom-input[data-prcode="'+pr_code+'"]');
        const $btn = $('.btn-mod[data-prcode="'+pr_code+'"]');
        $input.prop('disabled', true);
        $btn.prop('disabled', true).addClass('disabled');
        $.post(url, {pr_code: pr_code, pr_nom: pr_nom, _token: '{{ csrf_token() }}'}, function(resp){
            if(resp && resp.success){
                Swal.fire({ icon:'success', title:'Modifié', timer:1200, toast:true, position:'top-center', showConfirmButton:false }).then(()=>{
                    $input.prop('disabled', false);
                    $btn.prop('disabled', false).removeClass('disabled');
                });
            }else{
                Swal.fire({ icon:'error', title:(resp.message||'Erreur'), timer:2000, toast:true, position:'top-center', showConfirmButton:false });
                $input.prop('disabled', false);
                $btn.prop('disabled', false).removeClass('disabled');
            }
        }).fail(function(){
            Swal.fire({ icon:'error', title:'Erreur serveur', timer:2000, toast:true, position:'top-center', showConfirmButton:false });
            $input.prop('disabled', false);
            $btn.prop('disabled', false).removeClass('disabled');
        });
    }catch(e){ console.error(e); }
}
function toggle_remboursement_from_result(pr_code){
    const path = $("#action_toggle_remboursement_medicament").val() || 'toggle_remboursement_medicament';
    const url = path;
    const $row = $('.med-row[data-prcode="'+pr_code+'"]');
    const $btn = $('.btn-tog[data-prcode="'+pr_code+'"]');
    const $badge = $row.find('td').eq(3).find('.badge-remb');
    const current = parseInt($row.attr('data-remb') || '0', 10);
    const next = current === 1 ? 0 : 1;
    $btn.prop('disabled', true).addClass('disabled');
    $.post(url, {pr_code: pr_code, etat: next, _token: '{{ csrf_token() }}'}, function(resp){
        if(resp && resp.success){
            $row.attr('data-remb', String(next));
            // Met à jour l'icône, la couleur et le titre du bouton sans recharger la ligne
            if(next === 1) {
                $btn.removeClass('btn-success').addClass('btn-danger');
                $btn.attr('title', 'Bloqué');
                $btn.find('i').removeClass('ti-lock-open').addClass('ti-lock');
                // Badge Non remboursé
                $badge.removeClass('bg-success').addClass('bg-danger').text('Non remboursé');
            } else {
                $btn.removeClass('btn-danger').addClass('btn-success');
                $btn.attr('title', 'Débloqué');
                $btn.find('i').removeClass('ti-lock').addClass('ti-lock-open');
                // Badge Remboursé
                $badge.removeClass('bg-danger').addClass('bg-success').text('Remboursé');
            }
            $btn.contents().filter(function(){ return this.nodeType === 3; }).remove();
            Swal.fire({ icon:'success', title:'Action effectuée', timer:1200, toast:true, position:'top-center', showConfirmButton:false }).then(()=>{
                $btn.prop('disabled', false).removeClass('disabled');
                // Rafraîchir le tableau pour garantir la cohérence
                actualiser_tableau_resultat();
            });
        }else{
            Swal.fire({ icon:'error', title:'Action non effectuée', timer:1500, toast:true, position:'top-center', showConfirmButton:false });
            $btn.prop('disabled', false).removeClass('disabled');
        }
    }).fail(function(){
        Swal.fire({ icon:'error', title:'Erreur serveur',    timer:2000, toast:true, position:'top-center', showConfirmButton:false });
        $btn.prop('disabled', false).removeClass('disabled');
    });
}
</script>
@else
<div class="modern-card-verif-pharma">
    <div class="pharma-no-results" role="status">
        <span class="pharma-no-results__icon"><i class="ti ti-search" aria-hidden="true"></i></span>
        <strong>Aucune correspondance trouvée</strong>
        <p>Aucun médicament similaire n’a été repéré dans le catalogue. Vous pouvez vérifier l’orthographe ou poursuivre l’ajout.</p>
    </div>
</div>
@endif
