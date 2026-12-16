@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<style>
    /* Modern UI & Impression */
    @media print {
        #modalListeFamille .modal-footer, #modalListeFamille .btn-close, .btn, .modal-backdrop, .modal-header button { display: none !important; }
        #modalListeFamille .modal-content { box-shadow: none !important; border: none !important; }
        #etat-imprimable { font-size: 12pt; }
        #etat-imprimable table { width: 100%; border-collapse: collapse; }
        #etat-imprimable th, #etat-imprimable td { border: 1px solid #333; padding: 6px; }
        body { background: #fff !important; }
    }
    #etat-imprimable th { background: #58b8e5; color: #fff; }

    /* Modern Card & Table */
    .modern-card {
        background: linear-gradient(120deg, #e3f2fd 0%, #f8fafc 100%);
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(88,184,229,0.10), 0 1.5px 6px rgba(0,0,0,0.07);
        padding: 24px 18px 18px 18px;
        margin-bottom: 32px;
        border: 1.5px solid #58b8e5;
    }
    .modern-badge {
        background: #58b8e5;
        color: #fff;
        border-radius: 8px;
        font-size: 12pt;
        padding: 6px 14px;
        margin-right: 6px;
        font-weight: 600;
        box-shadow: 0 2px 6px rgba(88,184,229,0.10);
    }
    .modern-btn {
        border-radius: 20px;
        font-weight: 600;
        font-size: 11pt;
        padding: 7px 18px;
        margin: 2px 4px;
        box-shadow: 0 2px 8px rgba(88,184,229,0.13);
        transition: background 0.2s, color 0.2s;
    }
    .modern-btn-success {
        background: #2f8a4f;
        color: #fff;
        border: none;
    }
    .modern-btn-info {
        background: #58b8e5;
        color: #fff;
        border: none;
    }
    .modern-btn-success:hover, .modern-btn-info:hover {
        filter: brightness(0.95);
        color: #fff;
    }
    .modern-table thead th {
        background: #58b8e5;
        color: #fff;
        font-size: 12pt;
        border-top-left-radius: 6px;
        border-top-right-radius: 6px;
    }
    .modern-table tbody td, .modern-table tbody th {
        background: #f8fafc;
        font-size: 11pt;
        vertical-align: middle;
    }
    .modern-table tr {
        border-bottom: 1px solid #e3f2fd;
    }
    .modern-divider {
        border-left: 2px dashed #58b8e5;
        height: 100%;
        margin: 0 10px;
    }
    .modern-search-box {
        background: #f1f8fb;
        border-radius: 10px;
        padding: 18px 12px 8px 12px;
        margin-bottom: 10px;
        box-shadow: 0 2px 8px rgba(88,184,229,0.07);
    }
    .modern-label {
        font-size: 13px;
        font-weight: 600;
        color: #58b8e5;
    }
    .modern-section-title {
        font-size: 18pt;
        font-weight: 700;
        color: #58b8e5;
        margin-bottom: 18px;
    }

    .page-familles .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        border-radius: 14px;
        background: #0ea5e9;
        color: #fff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.18);
        margin-bottom: 1.5rem;
    }

    .page-familles .page-header .title {
        font-size: 1.1rem;
        font-weight: 800;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }

    .page-familles .modern-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 16px 32px rgba(15, 23, 42, 0.12);
        border: 1px solid #e2e8f0;
    }

    .page-familles .nav-tabs .nav-link {
        font-weight: 700;
        border-radius: 10px;
        color: #0f172a;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        margin: 0 4px;
    }

    .page-familles .nav-tabs .nav-link.active {
        color: #1d4ed8;
        background: #eef2ff;
        border-color: #c7d2fe;
        box-shadow: 0 8px 16px rgba(37, 99, 235, 0.18);
    }

    .vue-modal .modal-content {
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #dbeafe;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18);
    }

    .vue-modal .modal-header {
        background: #0ea5e9;
        color: #fff;
        border-bottom: none;
    }

    .vue-modal .modal-title {
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .vue-modal .modal-body {
        background: #f8fafc;
    }

    .vue-pill {
        background: #e0f2fe;
        color: #1e3a8a;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .vue-table {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    .vue-table thead th {
        background: #1d4ed8;
        color: #fff;
        font-size: 12pt;
    }

    .vue-table tbody td,
    .vue-table tbody th {
        background: #fff;
        font-size: 11pt;
    }

    .vue-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 10px 12px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 12px 12px;
    }

    .vue-btn {
        border-radius: 999px;
        font-weight: 600;
        padding: 6px 14px;
    }

    .vue-btn-primary {
        background: #2563eb;
        color: #fff;
        border: none;
    }

    .vue-btn-muted {
        background: #e2e8f0;
        color: #0f172a;
        border: none;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y page-familles">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="title">
                    <i class='menu-icon tf-icons ti ti-plus'></i> {{$bandeau}}
                </div>
                <div class="text-white-50">
                    <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #e0f2fe;">Accueil</a> /
                    <span>Gestion des familles</span>
                </div>
            </div>
        </div>
    </div>


    <div class="col-xl-12">
        <div class="modern-card">
            <div class="nav nav-tabs nav-fill mb-4" id="familleTabs" role="tablist" style="border-bottom: 2px solid #58b8e5;">
                <button class="nav-link active" id="tab-familles-existantes" data-bs-toggle="tab" data-bs-target="#familles_existantes" type="button" role="tab" aria-controls="familles_existantes" aria-selected="false" onclick="affiche_div_famille_existante();">
                    <span class="modern-badge"><i class="tf-icons ti ti-user ti-xs me-1"></i></span> Archiver les documents des familles
                </button>
            </div>
            <div class="tab-content">

                <div class="tab-pane fade show active" id="familles_existantes" role="tabpanel">
                    <div class="modern-section-title mb-3"><i class="tf-icons ti ti-user"></i> Recherche de familles existantes</div>
                    <div class="modern-search-box mb-3">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="numfam_recherche" class="modern-label">Numéro de famille</label>
                                <input autocomplete="off" class="form-control champ_positif" type="text" id="numfam_recherche" placeholder="Saisir un numéro de famille">
                            </div>
                            <div class="col-md-1 d-flex justify-content-center align-items-center">
                                <span class="modern-divider"></span>
                                <span class="fw-bold text-secondary">OU</span>
                            </div>
                            <div class="col-md-3">
                                <label for="nom" class="modern-label">Nom</label>
                                <input autocomplete="off" class="form-control" type="text" id="nom" placeholder="Saisir un nom">
                            </div>
                            <div class="col-md-1 d-flex justify-content-center align-items-center">
                                <span class="modern-divider"></span>
                                <span class="fw-bold text-secondary">OU</span>
                            </div>
                            <div class="col-md-3">
                                <label for="matricule" class="modern-label">Matricule</label>
                                <input autocomplete="off" class="form-control" type="text" id="matricule" placeholder="Saisir un matricule">
                            </div>
                        </div>
                    </div>
                    <div class="text-center mb-3">
                        <button class="modern-btn modern-btn-success" onclick="recherche_assure('{{$page}}', 'recherche_famille')">
                            <i class='menu-icon tf-icons ti ti-search'></i> Rechercher
                        </button>
                    </div>
                    <span id="slide_famille"></span>
                </div>
            </div>
        </div>
    </div>


<div id="div_retour" class="col-12"></div>
</div>


<a id="ouvre_canvas_recherche" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<input type="hidden" id="action_autocomplete_assure" value="{{('autocomplete_famille_assure')}}">
<input type="hidden" id="mode_gestion_electronique" value="1">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
function formatDateFR(isoDate){
    if(!isoDate) return '';
    const parts = isoDate.split('-');
    if(parts.length !== 3) return isoDate;
    return parts[2] + '-' + parts[1] + '-' + parts[0];
}

function printHtml(elementId, titre, overrideHtml){
    var content = document.getElementById(elementId);
    if(!content){ return; }
    // Impression via iframe pour éviter le blocage des popups
    var iframe = document.createElement('iframe');
    iframe.style.position = 'fixed';
    iframe.style.right = '0';
    iframe.style.bottom = '0';
    iframe.style.width = '0';
    iframe.style.height = '0';
    iframe.style.border = '0';
    document.body.appendChild(iframe);
    var doc = iframe.contentWindow || iframe.contentDocument;
    if (doc.document) doc = doc.document;
    doc.open();
    doc.write('<html><head><title>' + (titre || '') + '</title>');
    doc.write('<style>@media print { body { background:#fff; } table { width:100%; border-collapse:collapse; } th, td { border:1px solid #333; padding:6px; } th { background:#58b8e5; color:#fff; } .print-break { page-break-after: always; height: 0; } }</style>');
    doc.write('</head><body>');
    doc.write(overrideHtml || content.innerHTML);
    doc.write('</body></html>');
    doc.close();
    setTimeout(function(){
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
        setTimeout(function(){ document.body.removeChild(iframe); }, 250);
    }, 100);
}

let listeFamilleGroups = [];
let listeFamilleFilteredGroups = [];
let listeFamillePages = [];
let listeFamilleCurrentPage = 1;
let listeFamilleFilter = '';
const listeFamillePageSize = 10;

function resetListeFamillePagination(){
    listeFamilleGroups = [];
    listeFamilleFilteredGroups = [];
    listeFamillePages = [];
    listeFamilleCurrentPage = 1;
    $('#liste-famille-page-info').text('1 / 1');
    $('#liste-famille-count').text('0');
    $('#liste-famille-prev').prop('disabled', true);
    $('#liste-famille-next').prop('disabled', true);
    $('#liste-famille-polices-pill').text('Polices: 0');
    $('#liste-famille-familles-pill').text('Familles: 0');
    $('#liste-famille-search').val('');
    listeFamilleFilter = '';
}

function buildListeFamillePages(groups){
    const pages = [];
    let current = [];
    let count = 0;
    groups.forEach(function(group){
        const size = group.rows.length;
        if (count > 0 && (count + size) > listeFamillePageSize) {
            pages.push(current);
            current = [];
            count = 0;
        }
        current = current.concat(group.rows);
        count += size;
        if (count >= listeFamillePageSize) {
            pages.push(current);
            current = [];
            count = 0;
        }
    });
    if (current.length > 0) pages.push(current);
    return pages;
}

function buildListeFamilleAllRowsHtml(withBreaks){
    if (!listeFamilleGroups || listeFamilleGroups.length === 0) return '';
    const rows = [];
    listeFamilleGroups.forEach(function(group, index){
        rows.push.apply(rows, group.rows);
        if (withBreaks && index < (listeFamilleGroups.length - 1)) {
            rows.push('<tr class="print-break"><td colspan="7"></td></tr>');
        }
    });
    return rows.join('');
}

function applyListeFamilleFilter(){
    if (!listeFamilleFilter) {
        listeFamilleFilteredGroups = listeFamilleGroups.slice();
    } else {
        const needle = listeFamilleFilter;
        listeFamilleFilteredGroups = listeFamilleGroups.filter(function(group){
            return group.text.indexOf(needle) !== -1;
        });
    }
    listeFamillePages = buildListeFamillePages(listeFamilleFilteredGroups);
    renderListeFamillePage(1);
}

function renderListeFamillePage(page){
    const totalPages = Math.max(1, listeFamillePages.length || 0);
    listeFamilleCurrentPage = Math.min(Math.max(1, page), totalPages);
    const pageRows = (listeFamillePages[listeFamilleCurrentPage - 1] || []).join('');
    const totalRows = listeFamillePages.reduce(function(acc, p){ return acc + p.length; }, 0);
    $('#tableListeFamille tbody').html(pageRows || '<tr><td colspan="7">Aucun adhérent trouvé.</td></tr>');
    $('#liste-famille-page-info').text(listeFamilleCurrentPage + ' / ' + totalPages);
    $('#liste-famille-count').text(String(totalRows));
    $('#liste-famille-prev').prop('disabled', listeFamilleCurrentPage <= 1);
    $('#liste-famille-next').prop('disabled', listeFamilleCurrentPage >= totalPages);
}
    $(document).ready(function() {
        $('#div_tableau_affichage').DataTable();
        $('#liste-famille-search').on('input', function(){
            listeFamilleFilter = String($(this).val() || '').trim().toLowerCase();
            applyListeFamilleFilter();
        });
    });

    function cache_div_famille_existante(){$('#div_famille_existante').hide();}
    function affiche_div_famille_existante(){$('#div_famille_existante').show();}
</script>

<script>
    $(function () {
        $('#nom').autocomplete({
            source: $('#action_autocomplete_assure').val(),
            minLength: 2,  // MINIMUM CARACTERE : 2
        });
    });
</script>

<script>
    $(document).ready(function(){
        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });
    });
</script>
<script>
function ouvrirModalListeFamille(numcli) {
    // Ouvre le modal
    $('#modalListeFamille').modal('show');
    // Vide le tableau
    $('#tableListeFamille tbody').html('<tr><td colspan="7">Chargement...</td></tr>');
    resetListeFamillePagination();
    // Récupérer le nom du client depuis le tableau (pour l'affichage)
    let nomClient = '';
    $("#div_tableau_affichage tr").each(function() {
        if($(this).find('button[onclick*="'+numcli+'"]').length > 0) {
            nomClient = $(this).find('span.badge.bg-label-primary').eq(1).text();
        }
    });
    // Appel AJAX pour récupérer la liste
    $.ajax({
        url: 'famille-adherents/' + numcli,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if (!data || Object.keys(data).length === 0) {
                $('#tableListeFamille tbody').html('<tr><td colspan="7">Aucun adhérent trouvé.</td></tr>');
                $("#etat-nom-client").text('');
                $("#etat-nb-polices").text('');
                $("#etat-nb-familles").text('');
                $("#etat-nom-client-print").text('');
                resetListeFamillePagination();
                return;
            }
            let groups = [];
            let nbPolices = new Set();
            let nbFamilles = Object.keys(data).length;
            Object.keys(data).forEach(function(numfam) {
                let groupe = data[numfam];
                const groupRows = [];
                const groupText = [];
                groupRows.push('<tr style="background:#e3f2fd;"><td colspan="7"><b>Famille n° ' + numfam + '</b></td></tr>');
                groupText.push('famille ' + numfam);
                // Adhérents principaux
                if (groupe.adherents && groupe.adherents.length > 0) {
                    groupe.adherents.forEach(function(item) {
                        nbPolices.add(item.codprod);
                        groupRows.push('<tr>' +
                            '<td>' + (item.matricule ?? '') + '</td>' +
                            '<td>' + (item.numfam ?? '') + '</td>' +
                            '<td>' + (item.nomassure ?? '') + '</td>' +
                            '<td>' + (item.datenais ?? '') + '</td>' +
                            '<td>' + (item.datadh ?? '') + '</td>' +
                            '<td>' + (item.filiation_libelle ?? item.codefiliation ?? '') + ' <span class="badge bg-primary">Adhérent</span></td>' +
                            '<td>' + (item.codprod ?? '') + '</td>' +
                        '</tr>');
                        groupText.push(String(item.matricule || ''), String(item.numfam || ''), String(item.nomassure || ''), String(item.datenais || ''), String(item.datadh || ''), String(item.filiation_libelle || item.codefiliation || ''), String(item.codprod || ''));
                    });
                }
                // Bénéficiaires
                if (groupe.beneficiaires && groupe.beneficiaires.length > 0) {
                    groupe.beneficiaires.forEach(function(item) {
                        nbPolices.add(item.codprod);
                        groupRows.push('<tr>' +
                            '<td>' + (item.matricule ?? '') + '</td>' +
                            '<td>' + (item.numfam ?? '') + '</td>' +
                            '<td>' + (item.nomassure ?? '') + '</td>' +
                            '<td>' + (item.datenais ?? '') + '</td>' +
                            '<td>' + (item.datadh ?? '') + '</td>' +
                            '<td>' + (item.filiation_libelle ?? item.codefiliation ?? '') + '</td>' +
                            '<td>' + (item.codprod ?? '') + '</td>' +
                        '</tr>');
                        groupText.push(String(item.matricule || ''), String(item.numfam || ''), String(item.nomassure || ''), String(item.datenais || ''), String(item.datadh || ''), String(item.filiation_libelle || item.codefiliation || ''), String(item.codprod || ''));
                    });
                }
                groups.push({
                    rows: groupRows,
                    text: groupText.join(' ').toLowerCase()
                });
            });
            listeFamilleGroups = groups;
            applyListeFamilleFilter();
            // Affichage de l'entête état
            $("#etat-nom-client").text(nomClient ? 'Client : ' + nomClient : '');
            $("#etat-nom-client-print").text(nomClient ? 'Client : ' + nomClient : '');
            $("#etat-nb-polices").text('Nombre de polices : ' + nbPolices.size + ' | ');
            $("#etat-nb-familles").text('Nombre de familles : ' + nbFamilles);
            $('#liste-famille-polices-pill').text('Polices: ' + nbPolices.size);
            $('#liste-famille-familles-pill').text('Familles: ' + nbFamilles);
        },
        error: function() {
            $('#tableListeFamille tbody').html('<tr><td colspan="7">Erreur lors du chargement.</td></tr>');
            $("#etat-nom-client").text('');
            $("#etat-nom-client-print").text('');
            $("#etat-nb-polices").text('');
            $("#etat-nb-familles").text('');
            resetListeFamillePagination();
        }
    });
}

function ouvrirModalConsommationsPeriode(numcli, nomcli) {
    $('#modalConsosPeriode').data('numcli', numcli);
    $('#modalConsosPeriode').data('nomcli', nomcli);
    $('#periode-client').text(numcli + ' - ' + (nomcli || ''));
    const now = new Date();
    const first = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().slice(0,10);
    const last = new Date(now.getFullYear(), now.getMonth()+1, 0).toISOString().slice(0,10);
    $('#periode-date-debut').val(first);
    $('#periode-date-fin').val(last);
    $('#modalConsosPeriode').modal('show');
}

function validerPeriodeConsos(){
    const numcli = $('#modalConsosPeriode').data('numcli');
    const nomcli = $('#modalConsosPeriode').data('nomcli');
    const dateDebut = $('#periode-date-debut').val();
    const dateFin = $('#periode-date-fin').val();
    if (!dateDebut || !dateFin) {
        alert('Veuillez renseigner la période.');
        return;
    }
    // Activer le loader et verrouiller le modal (désactiver boutons & fermeture)
    $('#loader-consos').show();
    $('#btn-periode-valider').prop('disabled', true);
    $('#btn-periode-annuler').prop('disabled', true);
    $('#modalConsosPeriode .btn-close').prop('disabled', true).hide();
    // Préparer l'affichage du 2e modal
    $('#modalConsommations').data('numcli', numcli);
    $('#consos-client').text(numcli + ' - ' + (nomcli || ''));
    $('#etat-consos-client').text(nomcli || numcli);
    $('#consos-periode').text(formatDateFR(dateDebut) + ' au ' + formatDateFR(dateFin));
    $('#tableConsommations tbody').html('<tr><td colspan="8">Chargement...</td></tr>');
    $('#etat-consos-soustitle').text('Rapport détaillé des actes et montants');
    $('#etat-consos-periode').text(formatDateFR(dateDebut) + ' au ' + formatDateFR(dateFin));
    // Charger, puis fermer le modal période et ouvrir l'état
    chargerConsommations(dateDebut, dateFin, function(){
        $('#modalConsosPeriode').modal('hide');
        // Réinitialiser controls
        $('#loader-consos').hide();
        $('#btn-periode-valider').prop('disabled', false);
        $('#btn-periode-annuler').prop('disabled', false);
        $('#modalConsosPeriode .btn-close').prop('disabled', false).show();
    }, function(){
        // En cas d'erreur, réactiver pour permettre une nouvelle tentative
        $('#loader-consos').hide();
        $('#btn-periode-valider').prop('disabled', false);
        $('#btn-periode-annuler').prop('disabled', false);
        $('#modalConsosPeriode .btn-close').prop('disabled', false).show();
    });
}

function chargerConsommations(dateDebut, dateFin, cbDone, cbFail) {
    const numcli = $('#modalConsommations').data('numcli');
    $('#tableConsommations tbody').html('<tr><td colspan="4">Chargement...</td></tr>');
    $.ajax({
        url: 'etat-client/consommations-famille-adherent-acte',
        type: 'POST',
        dataType: 'json',
        data: {
            client_id: numcli,
            date_debut: dateDebut,
            date_fin: dateFin,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(resp){
            if(!resp || !resp.success || !resp.data || resp.data.length === 0){
                $('#tableConsommations tbody').html('<tr><td colspan="4">Aucune consommation sur la période.</td></tr>');
                $('#modalConsommations').modal('show');
                if (typeof cbDone === 'function') cbDone();
                return;
            }
            let rows = '';
            let grandTotal = 0;
            resp.data.forEach(function(it){
                const montant = Number(it.montant_total_famille || 0);
                grandTotal += montant;
                rows += '<tr>'+
                    '<td>'+ (it.numfam ?? '') +'</td>'+
                    // '<td>'+ (it.matricule ?? '') +'</td>'+
                    '<td>'+ (it.nomassure ?? '') + '</td>'+
                    '<td class="text-end">'+ montant.toLocaleString() +'</td>'+
                '</tr>';
            });
            rows += '<tr style="background:#dfe7fd;"><td colspan="2" class="text-end"><b>Total général</b></td><td class="text-end"><b>'+ grandTotal.toLocaleString() +'</b></td></tr>';
            $('#tableConsommations tbody').html(rows);
            $('#modalConsommations').modal('show');
            if (typeof cbDone === 'function') cbDone();
        },
        error: function(){
            $('#tableConsommations tbody').html('<tr><td colspan="9">Erreur lors du chargement.</td></tr>');
            $('#modalConsommations').modal('show');
            if (typeof cbFail === 'function') cbFail();
        }
    });
}

function imprimerEtatConsommations(){
    printHtml('etat-consos-imprimable', 'État des consommations');
}
function ouvrirModalConsosQuotidiennes(numcli, nomcli){
    $('#modalConsosQuotidiennes').data('numcli', numcli);
    $('#quot-client').text(numcli + ' - ' + (nomcli || ''));
    $('#etat-quot-client').text(nomcli || numcli);
    const today = new Date().toISOString().slice(0,10);
    $('#quot-date').val(today);
    $('#tableConsosQuotidiennes tbody').html('<tr><td colspan="8">Sélectionnez une date puis cliquez sur Rafraîchir.</td></tr>');
    $('#etat-quot-soustitle').text('Synthèse quotidienne');
    $('#etat-quot-date').text(today);
    $('#modalConsosQuotidiennes').modal('show');
}

function chargerConsosQuotidiennes(){
    const numcli = $('#modalConsosQuotidiennes').data('numcli');
    const dateJour = $('#quot-date').val();
    if(!dateJour){
        alert('Veuillez sélectionner une date.');
        return;
    }
    $('#tableConsosQuotidiennes tbody').html('<tr><td colspan="8">Chargement...</td></tr>');
    $('#etat-quot-soustitle').text('Synthèse quotidienne');
    $('#etat-quot-date').text(dateJour);
    $.ajax({
        url: 'etat-client/consommations-quotidiennes',
        type: 'GET',
        dataType: 'json',
        data: { client_id: numcli, date_jour: dateJour },
        success: function(resp){
            if(!resp || !resp.success || !resp.data || resp.data.length === 0){
                $('#tableConsosQuotidiennes tbody').html('<tr><td colspan="8">Aucune consommation pour cette date.</td></tr>');
                return;
            }
            const byFamille = {};
            resp.data.forEach(function(it){
                const fam = it.numfam || 'Inconnu';
                if(!byFamille[fam]) byFamille[fam] = [];
                byFamille[fam].push(it);
            });
            let rows = '';
            Object.keys(byFamille).sort().forEach(function(fam){
                const group = byFamille[fam];
                rows += '<tr style="background:#e3f2fd;"><td colspan="8"><b>Famille n° '+ fam +'</b></td></tr>';
                // adhérent d'abord
                const adherents = group.filter(x => String(x.libfiliation||'').toUpperCase() === 'TITULAIRE' || String(x.codefiliation_membre||'') === '1');
                const beneficiaires = group.filter(x => adherents.indexOf(x) === -1);
                const ordered = adherents.concat(beneficiaires);
                ordered.forEach(function(it){
                    rows += '<tr>'+
                        '<td>'+ (it.numfam ?? '') +'</td>'+
                        '<td>'+ (it.matricule ?? '') +'</td>'+
                        '<td>'+ ((it.nomassure ?? '') + ' ' + (it.prenoms ?? '')) +'</td>'+
                        '<td>'+ (it.libfiliation ?? '') +'</td>'+
                        '<td>'+ (it.libprod ?? '') +'</td>'+
                        '<td>'+ ((it.codgaran ?? '') + ' - ' + (it.libgaran ?? '')) +'</td>'+
                        '<td class="text-end">'+ (it.nombre_consommations ?? 0) +'</td>'+
                        '<td class="text-end">'+ Number(it.montant_total ?? 0).toLocaleString() +'</td>'+
                    '</tr>';
                });
                const totalFam = group.reduce((acc, it) => acc + Number(it.montant_total || 0), 0);
                rows += '<tr style="background:#f1f1f1;"><td colspan="6" class="text-end"><b>Total famille</b></td><td colspan="2" class="text-end"><b>'+ totalFam.toLocaleString() +'</b></td></tr>';
            });
            $('#tableConsosQuotidiennes tbody').html(rows);
        },
        error: function(){
            $('#tableConsosQuotidiennes tbody').html('<tr><td colspan="8">Erreur lors du chargement.</td></tr>');
        }
    });
}

function imprimerEtatConsosQuotidiennes(){
    printHtml('etat-quot-imprimable', 'État des consommations journalières');
}
function imprimerEtatFamille() {
    $('#liste-famille-print-status').show();
    $('#btn-imprimer-famille').prop('disabled', true);
    const printable = document.getElementById('etat-imprimable');
    if (!printable) return;
    const clone = printable.cloneNode(true);
    const body = clone.querySelector('#tableListeFamille tbody');
    if (body) {
        const allRows = buildListeFamilleAllRowsHtml(true);
        if (allRows) body.innerHTML = allRows;
    }
    printHtml('etat-imprimable', 'État des adhérents et bénéficiaires', clone.innerHTML);
    setTimeout(function(){
        $('#liste-famille-print-status').hide();
        $('#btn-imprimer-famille').prop('disabled', false);
    }, 800);
}
</script>
