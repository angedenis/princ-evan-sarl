<style>
    /* Modernisation zone critères consommation client actes */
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
        background: #5bccf6;
        border: none;
        font-weight: 700;
        border-radius: 8px;
        padding: 0.7rem 2.2rem;
        font-size: 1.1rem;
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
        color: #fff;
    }
    .btn-primary:hover, .btn-warning:hover {
        background: #5bccf6;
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
    #consos-overlay-loader {
        position: fixed; inset: 0; z-index: 2000; display: none;
        background: rgba(255, 255, 255, 0.8);
    }
    #consos-overlay-loader .centered {
        position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
        text-align: center;
    }
    #consos-overlay-loader .label { margin-top: 8px; color: #073460; font-weight: 600; }
    @media print { #consos-overlay-loader { display: none !important; } }
</style>
    <div class="criteres-divider"></div>
    <div class="criteres-section-title">Précisez les différents critères de recherche *</div>
<div class="mb-3 row">
    <div class="col-md-2 col-form-label">
        <div class="col-md-12 mb-4">
            <label for="date_debut" class="form-label" style="font-size: 12pt;"><strong>Du * :</strong></label>
            <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_debut" placeholder="Date de début">
        </div>
    </div>
    <div class="col-md-2 col-form-label">
        <div class="col-md-12 mb-4">
            <label for="date_fin" class="form-label" style="font-size: 12pt;"><strong>Au * :</strong></label>
            <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_fin" placeholder="Date de fin" value="{{dateheure(3)}}">
        </div>
    </div>

    <div class="col-md-4 col-form-label" id="div_client">
        <div class="col-md-12 mb-4">
            <label for="client" class="form-label" style="font-size: 12pt;"><strong>Client * :</strong></label>
            <select id="client" class="select2 form-select" data-allow-clear="true">
                <option value="">Choix</option>
                @foreach($clients as $client)
                    <option value="{{$client->numcli}}">{{$client->nomcli}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4 col-form-label d-flex align-items-end" id="div_client" style="margin-top: 28px;">
        <div class="col-md-12 mb-4">
            <button type="button" id="btn-lancer-consos-actes-client" class="btn btn-warning waves-effect waves-light" style="margin-left:8px;" onclick="window.lancerConsosActesClient(this)">
                <span class="btn-content"><i class="tf-icons ti ti-chart-bar ti-xs me-1"></i> Consommations par actes</span>
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            </button>
        </div>
    </div>
    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="hidden" id="prestaConnecte" value="{{ session()->get('userdata')['user_codpresta'] }}" disabled>
    <input autocomplete="off" style="font-weight: bold;" class="form-control" type="hidden" id="grouperParClient" value="0" disabled>
    <div class="col-md-12 col-form-label">
    </div>
</div>
</div>
<!-- Page JS -->
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
// Déclarer les fonctions en premier avant de les appeler
window.lancerConsosActesClient = function(btn){
    // Gestion du bouton : griser et afficher le spinner
    if (btn) {
        btn.disabled = true;
        btn.classList.add('disabled');
        btn.querySelector('.btn-content').classList.add('d-none');
        btn.querySelector('.spinner-border').classList.remove('d-none');
    }
    const numcli = document.getElementById('client') ? document.getElementById('client').value : '';
    const dateDebut = document.getElementById('date_debut') ? document.getElementById('date_debut').value : '';
    const dateFin = document.getElementById('date_fin') ? document.getElementById('date_fin').value : '';
    if(!numcli){
        Swal.fire({
            position: 'top-center', icon: 'error',
            title: '<font style="font-size: 12pt;">Veuillez sélectionner un client.</font>',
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
    // Enrichir avec libellé client (numcli - nomcli) si disponible
    var clientSelect = document.getElementById('client');
    var clientLabel = '';
    if (clientSelect && clientSelect.options && clientSelect.selectedIndex >= 0) {
        clientLabel = clientSelect.options[clientSelect.selectedIndex].text || '';
    }
    document.getElementById('consos-client-ref').textContent = clientLabel ? (numcli + ' - ' + clientLabel) : numcli;
    document.getElementById('consos-periode-ref').textContent = formatDateFR_ZC(dateDebut) + ' au ' + formatDateFR_ZC(dateFin);
    const tbody = document.querySelector('#tableConsosActesClient tbody');
    tbody.innerHTML = '';
    // Afficher le loader plein écran immédiatement (avant affichage du modal)
    document.getElementById('consos-overlay-loader').style.display = '';
    // S'assurer que le modal est fermé pendant le chargement
    try { $('#modalConsosActesClient').modal('hide'); } catch(e){}
    // Aussi afficher le petit loader interne du tableau si le modal est déjà ouvert
    document.getElementById('loader-consos-actes').style.display = '';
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
            // Réactiver le bouton et masquer le spinner
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('disabled');
                btn.querySelector('.btn-content').classList.remove('d-none');
                btn.querySelector('.spinner-border').classList.add('d-none');
            }
            document.getElementById('loader-consos-actes').style.display = 'none';
            document.getElementById('consos-overlay-loader').style.display = 'none';
            if(!resp || !resp.success || !resp.data || resp.data.length === 0){
                tbody.innerHTML = '<tr><td colspan="3">Aucune consommation sur la période.</td></tr>';
                $('#modalConsosActesClient').modal('show');
                return;
            }
            let rows = '';
            let total = 0;
            resp.data.forEach(function(it){
                const montant = Number(it.montant_total_famille || 0);
                total += montant;
                rows += '<tr>'+
                    '<td>'+ (it.numfam ?? '') +'</td>'+
                    '<td>'+ (it.nomassure ?? '') +'</td>'+
                    '<td class="text-end">'+ montant.toLocaleString() +'</td>'+
                '</tr>';
            });
            rows += '<tr style="background:#dfe7fd;"><td colspan="2" class="text-end"><b>Total général</b></td><td class="text-end"><b>'+ total.toLocaleString() +'</b></td></tr>';
            tbody.innerHTML = rows;

            // Construire la version imprimable professionnelle
            const clientRef = document.getElementById('consos-client-ref').textContent || '';
            const periodeRef = document.getElementById('consos-periode-ref').textContent || '';
            const dateImpr = new Date().toLocaleDateString('fr-FR');
            let printRows = '';
            resp.data.forEach(function(it){
                const montant = Number(it.montant_total_famille || 0);
                printRows += '<tr>'+
                    '<td>'+ (it.numfam ?? '') +'</td>'+
                    '<td>'+ (it.nomassure ?? '') +'</td>'+
                    '<td style="text-align:right">'+ montant.toLocaleString('fr-FR') +'</td>'+
                '</tr>';
            });
            printRows += '<tr style="background:#f1f1f1;"><td colspan="2" style="text-align:right"><b>Total général</b></td><td style="text-align:right"><b>'+ total.toLocaleString('fr-FR') +'</b></td></tr>';
            const nbFamilles = Array.isArray(resp.data) ? resp.data.length : 0;
            const printableHtml = `
                <div style="font-family: Arial, sans-serif; font-size: 11pt; color:#000;">
                    <style>
                        @page { size: A4; margin: 16mm; }
                        h1 { font-size: 18pt; margin: 0; color:#073460; }
                        .muted { color:#555; }
                        .meta { font-size: 12pt; }
                        .summary { background:#f6f9fc; border:1px solid #cfd8dc; border-radius:8px; padding:8px 12px; margin:10px 0 14px; }
                        .summary b { color:#073460; }
                        table { width:100%; border-collapse:collapse; }
                        thead th { background:#58b8e5; color:#fff; text-align:left; border:1px solid #333; padding:6px; }
                        tbody td { border:1px solid #333; padding:6px; }
                        tbody tr:nth-child(even) { background:#fafafa; }
                        tfoot td { border:1px solid #333; padding:6px; background:#eef3ff; font-weight:700; }
                        .text-end { text-align:right; }
                    </style>
                    <div style="margin-bottom:16px; overflow:hidden;">
                        <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo" style="height:60px; float:left; margin-right:16px;">
                        <div style="float:left; line-height:1.35;">
                            <h1>État des consommations par actes</h1>
                            <div class="meta"><span class="muted">Client:</span> <b>${clientRef}</b></div>
                            <div class="meta"><span class="muted">Période:</span> <b>${periodeRef}</b> &nbsp;&nbsp; <span class="muted">Édité le:</span> ${dateImpr}</div>
                        </div>
                    </div>
                    <div class="summary">
                        <span class="muted">Nombre de familles:</span> <b>${nbFamilles}</b> &nbsp;&nbsp; | &nbsp;&nbsp;
                        <span class="muted">Total général:</span> <b>${total.toLocaleString('fr-FR')} FCFA</b>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Famille</th>
                                <th>Assuré principal</th>
                                <th class="text-end">Montant total (FCFA)</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${printRows}
                        </tbody>

                    </table>
                </div>`;
            document.getElementById('etat-consos-actes-imprimable').innerHTML = printableHtml;
            $('#modalConsosActesClient').modal('show');
        },
        error: function(){
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('disabled');
                btn.querySelector('.btn-content').classList.remove('d-none');
                btn.querySelector('.spinner-border').classList.add('d-none');
            }
            document.getElementById('loader-consos-actes').style.display = 'none';
            document.getElementById('consos-overlay-loader').style.display = 'none';
            tbody.innerHTML = '<tr><td colspan="3">Erreur lors du chargement.</td></tr>';
            $('#modalConsosActesClient').modal('show');
            Swal.fire({
                position: 'top-center', icon: 'error',
                title: '<font style="font-size: 12pt;">Erreur lors du chargement des consommations.</font>',
                showConfirmButton: true, timer: 12000
            });
        }
    });
}

function formatDateFR_ZC(d){
    if(!d) return '';
    const parts = d.split('-');
    if(parts.length !== 3) return d;
    return parts[2]+'/'+parts[1]+'/'+parts[0];
}

// Impression locale forcée pour utiliser le rendu professionnel préparé
window.imprimerConsosActesClient = function(){
    var section = document.getElementById('etat-consos-actes-imprimable');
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
<!-- Loader overlay (plein écran) -->
<div id="consos-overlay-loader">
    <div class="centered">
        <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div>
        <div class="label">Préparation des données...</div>
    </div>
    </div>
<div class="modal fade" id="modalConsosActesClient" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xxl" style="max-width:95%">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Consommations par actes des familles</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-12">
                        <span class="badge bg-label-primary" id="consos-client-ref"></span>
                        <span class="badge bg-label-info" id="consos-periode-ref"></span>
                    </div>
                </div>
                <div class="table-responsive">
                    <div id="loader-consos-actes" class="text-center my-2" style="display:none;">
                        <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div>
                    </div>
                    <table class="table table-striped" id="tableConsosActesClient">
                        <thead>
                            <tr>
                                <th>Famille</th>
                                <th>Assuré principal</th>
                                <th class="text-end">Montant total (FCFA)</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div id="etat-consos-actes-imprimable" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-danger" onclick="imprimerConsosActesClient()"><i class="ti ti-printer me-1"></i> Imprimer</button>
            </div>
        </div>
    </div>
    </div>
<script>
window.lancerConsosActesClient = function(){

