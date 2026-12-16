<style>
    /* Modernisation zone critères consommations par famille acte */
    .criteres-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(7,52,96,0.08), 0 1.5px 4px rgba(91,204,246,0.08);
        padding: 2.2rem 2rem 1.5rem 2rem;
        margin-bottom: 2.5rem;
        border: 1px solid #e3eafc;
    }
    .criteres-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #073460;
        margin-bottom: 0.7rem;
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }
    .criteres-divider {
        border-top: 2px dashed #5bccf6;
        margin: 1.5rem 0 1.2rem 0;
    }
    .criteres-section-title {
        font-size: 1.1rem;
        color: #0d6efd;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #e3eafc;
        font-size: 1rem;
    }
    .btn-primary, .btn-warning {
        background: linear-gradient(90deg, #0d6efd 60%, #5bccf6 100%);
        border: none;
        font-weight: 700;
        border-radius: 8px;
        padding: 0.7rem 2.2rem;
        font-size: 1.1rem;
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
        color: #fff;
    }
    .btn-primary:hover, .btn-warning:hover {
        background: linear-gradient(90deg, #5bccf6 60%, #0d6efd 100%);
        color: #fff;
    }
    @media (max-width: 768px) {
        .criteres-card { padding: 1.2rem 0.7rem; }
        .criteres-title { font-size: 1.05rem; }
    }
</style>

<div class="criteres-card">
    <div class="criteres-title">
        <span class="alert-icon text-{{$class}} me-2"><i class="ti ti-check ti-xs"></i></span>
        {{$bandeau}}
    </div>
<style>
    /* Ombre nette pour les modals de cette page */
    .modal .modal-content { box-shadow: 0 1rem 3rem rgba(0,0,0,.35) !important; }
    /* Renforcer l'assombrissement de l'arrière-plan des modals */
    .modal-backdrop { background-color: #000 !important; }
    .modal-backdrop.show { opacity: .55 !important; }
    .modal.fade .modal-dialog { transition: transform .3s ease-out; }
    /* Overlay plein écran pour chargement avant ouverture du modal */
    #consos-fam-overlay-loader {
        position: fixed; inset: 0; z-index: 2000; display: none;
        background: rgba(255, 255, 255, 0.8);
    }
    #consos-fam-overlay-loader .centered {
        position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
        text-align: center;
    }
    #consos-fam-overlay-loader .label { margin-top: 8px; color: #073460; font-weight: 600; }
    @media print { #consos-fam-overlay-loader { display: none !important; } }
</style>
    <div class="criteres-divider"></div>
    <div class="criteres-section-title">Précisez les différents critères de recherche *</div>
<div class="mb-3 row">
    <div class="col-md-2 col-form-label">
        <div class="col-md-12 mb-4">
            <label for="date_debut_fam" class="form-label" style="font-size: 12pt;"><strong>Du * :</strong></label>
            <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_debut_fam" placeholder="Date de début">
        </div>
    </div>
    <div class="col-md-2 col-form-label">
        <div class="col-md-12 mb-4">
            <label for="date_fin_fam" class="form-label" style="font-size: 12pt;"><strong>Au * :</strong></label>
            <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_fin_fam" placeholder="Date de fin" value="{{dateheure(3)}}">
        </div>
    </div>

    <div class="col-md-4 col-form-label" id="div_famille">
        <div class="col-md-12 mb-4">
            <label for="famille" class="form-label" style="font-size: 12pt;"><strong>Famille * :</strong></label>
            <select id="famille" class="select2 form-select" data-allow-clear="true">
                <option value="">Choix</option>
            </select>
        </div>
    </div>
    <div class="col-md-4 col-form-label d-flex align-items-end" id="div_action_fam" style="margin-top: 28px;">
        <div class="col-md-12 mb-4">
            <button type="button" class="btn btn-warning waves-effect waves-light" style="margin-left:8px;" onclick="lancerConsosFamilleActe()">
                <i class="tf-icons ti ti-chart-bar ti-xs me-1"></i> Consommations par actes
            </button>
        </div>
    </div>

    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="hidden" id="prestaConnecte_fam" value="{{ session()->get('userdata')['user_codpresta'] }}" disabled>
    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="hidden" id="grouperParFamille" value="1" disabled>
    <div class="col-md-12 col-form-label">
    </div>
</div>
</div>
<!-- Loader overlay (plein écran) -->
<div id="consos-fam-overlay-loader">
    <div class="centered">
        <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div>
        <div class="label">Préparation des données...</div>
    </div>
</div>
<div class="modal fade" id="modalConsosFamilleActe" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xxl" style="max-width:95%">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Consommations par actes d'une famille</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-12">
                        <span class="badge bg-label-primary" id="consos-fam-ref"></span>
                        <span class="badge bg-label-info" id="consos-periode-fam-ref"></span>
                    </div>
                </div>
                <div class="table-responsive">
                    <div id="loader-consos-fam-actes" class="text-center my-2" style="display:none;">
                        <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div>
                    </div>
                    <table class="table table-striped" id="tableConsosFamilleActe">
                        <thead>
                            <tr>
                                <th>Matricule</th>
                                <th>Assuré</th>
                                <th class="text-end">Montant total (FCFA)</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div id="etat-consos-fam-actes-imprimable" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-danger" onclick="imprimerConsosFamilleActe()"><i class="ti ti-printer me-1"></i> Imprimer</button>
            </div>
        </div>
    </div>
</div>

<!-- Page JS -->
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
// Initialiser le select2 avec recherche AJAX après 2 caractères
$(document).ready(function(){
    $('#famille').select2({
        placeholder: 'Tapez au moins 2 caractères pour chercher une famille',
        allowClear: true,
        minimumInputLength: 2,
        width: '100%',
        ajax: {
            url: 'etat-client/recherche-familles',
            type: 'POST',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return {
                    q: params.term,
                    limit: 20,
                    _token: $('meta[name="csrf-token"]').attr('content')
                };
            },
            processResults: function(data) {
                return {
                    results: data.results || []
                };
            },
            cache: false
        }
    });
});

// Déclarer les fonctions en premier
window.lancerConsosFamilleActe = function(){
    const numfam = document.getElementById('famille') ? document.getElementById('famille').value : '';
    const dateDebut = document.getElementById('date_debut_fam') ? document.getElementById('date_debut_fam').value : '';
    const dateFin = document.getElementById('date_fin_fam') ? document.getElementById('date_fin_fam').value : '';
    if(!numfam){
        Swal.fire({
            position: 'top-center', icon: 'error',
            title: '<font style="font-size: 12pt;">Veuillez sélectionner une famille.</font>',
            showConfirmButton: true, timer: 10000
        });
        return;
    }
    if(!dateDebut || !dateFin){
        Swal.fire({
            position: 'top-center', icon: 'error',
            title: '<font style="font-size: 12pt;">Veuillez renseigner la période.</font>',
            showConfirmButton: true, timer: 10000
        });
        return;
    }
    // Enrichir avec libellé famille (numfam - nomassure) si disponible
    var familleSelect = document.getElementById('famille');
    var familleLabel = '';
    if (familleSelect && familleSelect.options && familleSelect.selectedIndex >= 0) {
        familleLabel = familleSelect.options[familleSelect.selectedIndex].text || '';
    }
    document.getElementById('consos-fam-ref').textContent = familleLabel ? (numfam + ' - ' + familleLabel) : numfam;
    document.getElementById('consos-periode-fam-ref').textContent = formatDateFR_Fam(dateDebut) + ' au ' + formatDateFR_Fam(dateFin);
    const tbody = document.querySelector('#tableConsosFamilleActe tbody');
    tbody.innerHTML = '';
    // Afficher le loader plein écran immédiatement (avant affichage du modal)
    document.getElementById('consos-fam-overlay-loader').style.display = '';
    // S'assurer que le modal est fermé pendant le chargement
    try { $('#modalConsosFamilleActe').modal('hide'); } catch(e){}
    // Aussi afficher le petit loader interne du tableau si le modal est déjà ouvert
    document.getElementById('loader-consos-fam-actes').style.display = '';
    $.ajax({
        url: 'etat-client/consommations-par-famille-acte',
        type: 'POST',
        dataType: 'json',
        data: {
            numfam: numfam,
            date_debut: dateDebut,
            date_fin: dateFin,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(resp){
            document.getElementById('loader-consos-fam-actes').style.display = 'none';
            document.getElementById('consos-fam-overlay-loader').style.display = 'none';
            if(!resp || !resp.success || !resp.data || resp.data.length === 0){
                tbody.innerHTML = '<tr><td colspan="3">Aucune consommation sur la période.</td></tr>';
                $('#modalConsosFamilleActe').modal('show');
                return;
            }
            let rows = '';
            let total = 0;
            resp.data.forEach(function(it){
                const montant = Number(it.montant_total || 0);
                total += montant;
                rows += '<tr>'+
                    '<td>'+ (it.matricule ?? '') +'</td>'+
                    '<td>'+ (it.nomassure ?? '') +'</td>'+
                    '<td class="text-end">'+ montant.toLocaleString() +'</td>'+
                '</tr>';
            });
            rows += '<tr style="background:#dfe7fd;"><td colspan="2" class="text-end"><b>Total</b></td><td class="text-end"><b>'+ total.toLocaleString() +'</b></td></tr>';
            tbody.innerHTML = rows;

            // Construire la version imprimable professionnelle avec logo et couleurs
            const familleRef = document.getElementById('consos-fam-ref').textContent || '';
            const periodeRef = document.getElementById('consos-periode-fam-ref').textContent || '';
            const dateImpr = new Date().toLocaleDateString('fr-FR');
            const heureImpr = new Date().toLocaleTimeString('fr-FR');
            let printRows = '';
            resp.data.forEach(function(it){
                const montant = Number(it.montant_total || 0);
                printRows += '<tr>'+
                    '<td style="padding:8px; border:1px solid #ddd;">'+ (it.matricule ?? '') +'</td>'+
                    '<td style="padding:8px; border:1px solid #ddd;">'+ (it.nomassure ?? '') +'</td>'+
                    '<td style="padding:8px; border:1px solid #ddd; text-align:right;">'+ montant.toLocaleString('fr-FR') +'</td>'+
                '</tr>';
            });
            const nbAdherents = Array.isArray(resp.data) ? resp.data.length : 0;
            const printableHtml = `
                <div style="font-family: 'Segoe UI', Arial, sans-serif; font-size: 11pt; color:#333; line-height: 1.6;">
                    <style>
                        @page { size: A4; margin: 15mm; }
                        body { margin: 0; padding: 0; }
                        .header { display: flex; align-items: center; margin-bottom: 24px; border-bottom: 3px solid #073460; padding-bottom: 12px; }
                        .logo { flex-shrink: 0; margin-right: 20px; }
                        .logo img { height: 70px; object-fit: contain; }
                        .header-info { flex: 1; }
                        .title { font-size: 20pt; font-weight: bold; color: #073460; margin: 0 0 8px 0; }
                        .subtitle { font-size: 11pt; color: #666; margin: 0; }
                        .meta-row { font-size: 10pt; color: #666; margin: 2px 0; }
                        .summary { background: linear-gradient(135deg, #f6f9fc 0%, #e3f2fd 100%); border-left: 4px solid #073460; padding: 12px 16px; margin: 20px 0; border-radius: 4px; }
                        .summary-item { display: inline-block; margin-right: 24px; font-size: 11pt; }
                        .summary-label { color: #666; font-weight: 500; }
                        .summary-value { color: #073460; font-weight: bold; font-size: 12pt; }
                        .table-container { margin: 20px 0; }
                        table { width: 100%; border-collapse: collapse; }
                        thead { background: #073460; color: white; }
                        thead th { padding: 12px 8px; text-align: left; font-weight: 600; font-size: 11pt; border: 1px solid #073460; }
                        tbody td { padding: 10px 8px; border: 1px solid #ddd; font-size: 10pt; }
                        tbody tr:nth-child(odd) { background-color: #f9f9f9; }
                        tbody tr:hover { background-color: #f0f5fb; }
                        tfoot { background: #f0f0f0; font-weight: bold; }
                        tfoot td { padding: 12px 8px; border: 1px solid #ddd; color: #073460; font-size: 11pt; }
                        .text-right { text-align: right; }
                        .footer { margin-top: 30px; padding-top: 12px; border-top: 1px solid #ddd; font-size: 9pt; color: #999; text-align: center; }
                        @media print {
                            .header { page-break-after: avoid; }
                            .table-container { page-break-inside: avoid; }
                        }
                    </style>

                    <div class="header">
                        <div class="logo">
                            <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo Entreprise">
                        </div>
                        <div class="header-info">
                            <h1 class="title">État des Consommations par Actes</h1>
                            <p class="subtitle">Rapport détaillé par adhérent</p>
                            <div class="meta-row"><strong>Famille:</strong> ${familleRef}</div>
                            <div class="meta-row"><strong>Période:</strong> ${periodeRef}</div>
                            <div class="meta-row"><strong>Édité le:</strong> ${dateImpr} à ${heureImpr}</div>
                        </div>
                    </div>

                    <div class="summary">
                        <div class="summary-item">
                            <span class="summary-label">Nombre d'adhérents:</span><br>
                            <span class="summary-value">${nbAdherents}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Total général:</span><br>
                            <span class="summary-value">${total.toLocaleString('fr-FR')} FCFA</span>
                        </div>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Matricule</th>
                                    <th>Nom et Prénom de l'Assuré</th>
                                    <th class="text-right">Montant Total (FCFA)</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${printRows}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="text-right"><strong>TOTAL GÉNÉRAL:</strong></td>
                                    <td class="text-right"><strong>${total.toLocaleString('fr-FR')} FCFA</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="footer">
                        <p>Document généré automatiquement par le système de gestion des consommations<br>
                        Confidentiel - Usage interne uniquement</p>
                    </div>
                </div>`;
            document.getElementById('etat-consos-fam-actes-imprimable').innerHTML = printableHtml;
            $('#modalConsosFamilleActe').modal('show');
        },
        error: function(){
            document.getElementById('loader-consos-fam-actes').style.display = 'none';
            document.getElementById('consos-fam-overlay-loader').style.display = 'none';
            tbody.innerHTML = '<tr><td colspan="3">Erreur lors du chargement.</td></tr>';
            $('#modalConsosFamilleActe').modal('show');
            Swal.fire({
                position: 'top-center', icon: 'error',
                title: '<font style="font-size: 12pt;">Erreur lors du chargement des consommations.</font>',
                showConfirmButton: true, timer: 12000
            });
        }
    });
}

function formatDateFR_Fam(d){
    if(!d) return '';
    const parts = d.split('-');
    if(parts.length !== 3) return d;
    return parts[2]+'/'+parts[1]+'/'+parts[0];
}

// Impression locale forcée pour utiliser le rendu professionnel préparé
window.imprimerConsosFamilleActe = function(){
    var section = document.getElementById('etat-consos-fam-actes-imprimable');
    if(!section || !section.innerHTML){
        Swal.fire({
            position: 'top-center',
            icon: 'warning',
            title: '<font style="font-size: 12pt;">Aucun contenu à imprimer.</font>',
            showConfirmButton: true,
            timer: 3000
        });
        return;
    }
    var htmlContent = section.innerHTML;
    var w = window.open('', '_blank');
    if(!w){
        Swal.fire({
            position: 'top-center',
            icon: 'error',
            title: '<font style="font-size: 12pt;">Impossible d\'ouvrir la fenêtre d\'impression. Vérifiez que les popups ne sont pas bloquées.</font>',
            showConfirmButton: true,
            timer: 5000
        });
        return;
    }
    var html = '<!doctype html><html><head><title>État des consommations</title>'+
        '<meta charset="utf-8">'+
        '<meta name="viewport" content="width=device-width, initial-scale=1">'+
        '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">'+
        '<style>@media print{ .btn, .modal-header, .modal-footer{ display:none!important; } }</style>'+
        '</head><body>'+ htmlContent +'</body></html>';
    w.document.open();
    w.document.write(html);
    w.document.close();
    w.addEventListener('afterprint', function(){
        setTimeout(function(){ w.close(); }, 100);
    });
    setTimeout(function(){
        try{
            w.focus();
            w.print();
        }catch(e){
            console.error('Erreur lors de l\'impression:', e);
        }
    }, 500);
}

// Fallback utilitaire d'impression si non présent globalement
if (typeof window.printHtml !== 'function') {
    window.printHtml = function(sectionId, title){
        var section = document.getElementById(sectionId);
        if(!section){ return; }
        var w = window.open('', '_blank');
        if(!w){ return; }
        var html = '<!doctype html><html><head><title>' + (title || 'Impression') + '</title>'+
            '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">'+
            '<style>@media print{ .btn, .modal-header, .modal-footer{ display:none!important; } table{ width:100%; border-collapse:collapse;} th,td{ border:1px solid #333; padding:6px;} }</style>'+
            '</head><body>' + section.innerHTML + '</body></html>';
        w.document.open();
        w.document.write(html);
        w.document.close();
        w.addEventListener('afterprint', function(){
            setTimeout(function(){ w.close(); }, 100);
        });
        setTimeout(function(){ try{ w.focus(); w.print(); }catch(e){} }, 400);
    }
}
</script>
