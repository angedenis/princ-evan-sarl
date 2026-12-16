@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<style>
    /* Modernisation du design */
    .custom-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(7,52,96,0.08), 0 1.5px 4px rgba(91,204,246,0.08);
        padding: 2.5rem 2.2rem 2.2rem 2.2rem;
        margin-bottom: 2.5rem;
        border: 1px solid #e3eafc;
    }
    .custom-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .custom-header .custom-title {
        font-size: 1.7rem;
        font-weight: 700;
        color: #073460;
        margin-bottom: 0;
    }
    .custom-header .custom-breadcrumb {
        font-size: 1rem;
        color: #5bccf6;
        font-weight: 600;
        margin-right: 1.2rem;
    }
    .nav-tabs .nav-link {
        border-radius: 12px 12px 0 0;
        font-weight: 600;
        color: #073460;
        background: #f6f9fc;
        margin: 0 2px;
        transition: background 0.2s, color 0.2s;
    }
    .nav-tabs .nav-link.active, .nav-tabs .nav-link:hover {
        background: #c7e1fc;
        color: #fff;
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
    }
    .tab-content {
        background: #fafdff;
        border-radius: 0 0 12px 12px;
        border: 1px solid #e3eafc;
        border-top: none;
        padding: 2rem 1.5rem;
        min-height: 220px;
    }
    @media (max-width: 768px) {
        .custom-card { padding: 1.2rem 0.7rem; }
        .tab-content { padding: 1rem 0.3rem; }
        .custom-header .custom-title { font-size: 1.2rem; }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="custom-card">
        <div class="custom-header">
            <span class="custom-breadcrumb">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #0d6efd; text-decoration: underline;">
                    Accueil
                </a> /
            </span>
            <span class="custom-title"><i class='menu-icon tf-icons ti ti-eye'></i> {{$bandeau}}</span>
        </div>
        <div class="nav-align-top nav-tabs-shadow mb-4" style="width: 100%;">
            <ul class="nav nav-tabs nav-fill" role="tablist">
            <li class="nav-item" role="presentation">
            <button onclick="affiche_zone_critere('point_facture');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#point_facture" aria-controls="point_facture" aria-selected="true"><span class="badge badge-center bg-info">&nbsp;<i class="tf-icons ti ti-list ti-xs me-1"></i></span>&nbsp; POINT DES FACTURES</button>
            </li>
            @if (session()->get('userdata')['user_codpresta'] < 11)
            <li class="nav-item" role="presentation">
            <button onclick="affiche_zone_critere('suivi_consommation');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#suivi_consommation" aria-controls="suivi_consommation" aria-selected="false" tabindex="-1"><span class="badge badge-center bg-warning">&nbsp;<i class="tf-icons ti ti-user ti-xs me-1"></i></span>&nbsp; SUIVI DE CONSOMMATION</button>
            </li>
            <li class="nav-item" role="presentation">
                <button onclick="affiche_zone_critere('pathologie_chronique_client');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#pathologie_chronique_client" aria-controls="pathologie_chronique_client" aria-selected="false" tabindex="-1"><span class="badge badge-center bg-success">&nbsp;<i class="tf-icons ti ti-heart ti-xs me-1"></i></span>&nbsp; PATHO. CHRONIQUE CLIENT</button>
            </li>
            <li class="nav-item" role="presentation">
                <button onclick="affiche_zone_critere('detail_consommation_famille');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#detail_consommation_famille" aria-controls="detail_consommation_famille" aria-selected="false" tabindex="-1"><span class="badge badge-center bg-success">&nbsp;<i class="tf-icons ti ti-users ti-xs me-1"></i></span>&nbsp; DETAIL CONSO. FAMILLE</button>
            </li>
            <li class="nav-item" role="presentation">
                <button onclick="affiche_zone_critere('consommation_client_actes');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#consommation_client_actes" aria-controls="consommation_client_actes" aria-selected="false" tabindex="-1"><span class="badge badge-center bg-success">&nbsp;<i class="tf-icons ti ti-chart-bar ti-xs me-1"></i></span>&nbsp; CONSO. CLIENT (ACTES)</button>
            </li>
            <li class="nav-item" role="presentation">
                <button onclick="affiche_zone_critere('consommations_par_famille_acte');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#consommations_par_famille_acte" aria-controls="consommations_par_famille_acte" aria-selected="false" tabindex="-1"><span class="badge badge-center bg-primary">&nbsp;<i class="tf-icons ti ti-users ti-xs me-1"></i></span>&nbsp; CONSOS. PAR FAMILLE (ACTES)</button>
            </li>
            <li class="nav-item" role="presentation">
                <button onclick="affiche_zone_critere('consommation_client');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#consommation_client" aria-controls="consommation_client" aria-selected="false" tabindex="-1"><span class="badge badge-center bg-success">&nbsp;<i class="tf-icons ti ti-user ti-xs me-1"></i></span>&nbsp; CONSO. CLIENT</button>
            </li>
            @endif
        </ul>
        <div class="tab-content">
            <div id="tab-info-message" class="text-center text-muted py-4" style="font-size:1.1rem;">
                <i class="ti ti-info-circle" style="font-size:1.7rem;color:#5bccf6;"></i><br>
                Veuillez sélectionner un onglet pour afficher les critères du rapport.
            </div>
            <div class="tab-pane fade" id="point_facture" role="tabpanel"></div>
            @if (session()->get('userdata')['user_codpresta'] < 11)
            <div class="tab-pane fade" id="suivi_consommation" role="tabpanel"></div>
            <div class="tab-pane fade" id="pathologie_chronique_client" role="tabpanel"></div>
            <div class="tab-pane fade" id="detail_consommation_famille" role="tabpanel"></div>
            <div class="tab-pane fade" id="consommation_client_actes" role="tabpanel"></div>
            <div class="tab-pane fade" id="consommations_par_famille_acte" role="tabpanel"></div>
            <div class="tab-pane fade" id="consommation_client" role="tabpanel"></div>
            @endif
        </div>
        <div id="div_retour" class="col-12"></div>
    </div>
</div>
<script>
$("#div_lien_imprime").hide();
// Masquer le message d'info dès qu'un tab est sélectionné
$(document).on('shown.bs.tab', '.nav-tabs .nav-link', function() {
    $('#tab-info-message').hide();
});
// Réafficher le message si aucun tab n'est actif (ex : au chargement)
$(function(){
    var anyActive = $('.nav-tabs .nav-link.active').length > 0;
    if(anyActive) {
        $('#tab-info-message').hide();
    } else {
        $('#tab-info-message').show();
    }
});
// Expose global handler so dynamically injected partials can call it via onclick
if (typeof window.lancerConsosActesClient !== 'function') {
    window.lancerConsosActesClient = function(){
        var numcliEl = document.getElementById('client');
        var ddEl = document.getElementById('date_debut');
        var dfEl = document.getElementById('date_fin');
        var numcli = numcliEl ? numcliEl.value : '';
        var dateDebut = ddEl ? ddEl.value : '';
        var dateFin = dfEl ? dfEl.value : '';
        if(!numcli){
            Swal && Swal.fire({ position:'top-center', icon:'error', title:'<font style="font-size: 12pt;">Veuillez sélectionner un client.</font>', showConfirmButton:true, timer:10000 });
            return;
        }
        if(!dateDebut || !dateFin){
            Swal && Swal.fire({ position:'top-center', icon:'error', title:'<font style="font-size: 12pt;">Veuillez renseigner la période.</font>', showConfirmButton:true, timer:10000 });
            return;
        }
        var overlay = document.getElementById('consos-overlay-loader');
        var smallLoader = document.getElementById('loader-consos-actes');
        var tbody = document.querySelector('#tableConsosActesClient tbody');
        if (tbody) tbody.innerHTML = '';
        if (overlay) overlay.style.display = '';
        try { $('#modalConsosActesClient').modal('hide'); } catch(e){}
        if (smallLoader) smallLoader.style.display = '';
        $.ajax({
            url: 'etat-client/consommations-famille-adherent-acte',
            type: 'POST', dataType: 'json',
            data: { client_id: numcli, date_debut: dateDebut, date_fin: dateFin, _token: $('meta[name="csrf-token"]').attr('content') },
            success: function(resp){
                if (smallLoader) smallLoader.style.display = 'none';
                if (overlay) overlay.style.display = 'none';
                if(!resp || !resp.success || !resp.data || resp.data.length === 0){
                    if (tbody) tbody.innerHTML = '<tr><td colspan="3">Aucune consommation sur la période.</td></tr>';
                    $('#modalConsosActesClient').modal('show');
                    return;
                }
                var total = 0; var rows = '';
                resp.data.forEach(function(it){
                    var montant = Number(it.montant_total_famille || 0); total += montant;
                    rows += '<tr>'+
                        '<td>'+ (it.numfam || '') +'</td>'+
                        '<td>'+ ((it.nomassure || '') + ' ' + (it.prenoms || '')) +'</td>'+
                        '<td class="text-end">'+ montant.toLocaleString('fr-FR') +'</td>'+
                    '</tr>';
                });
                rows += '<tr style="background:#dfe7fd;"><td colspan="2" class="text-end"><b>Total général</b></td><td class="text-end"><b>'+ total.toLocaleString('fr-FR') +'</b></td></tr>';
                if (tbody) tbody.innerHTML = rows;
                // Enrich printable section if present in DOM
                var clientRefEl = document.getElementById('consos-client-ref');
                var periodeRefEl = document.getElementById('consos-periode-ref');
                if (clientRefEl) clientRefEl.textContent = numcli;
                if (periodeRefEl) {
                    var formatFR = function(d){ if(!d) return ''; var p=d.split('-'); return p.length===3 ? (p[2]+'/'+p[1]+'/'+p[0]) : d; };
                    periodeRefEl.textContent = formatFR(dateDebut) + ' au ' + formatFR(dateFin);
                }
                var printHost = document.getElementById('etat-consos-actes-imprimable');
                if (printHost) {
                    var printable = document.querySelector('#tableConsosActesClient').outerHTML;
                    printHost.innerHTML = printable; // already styled in partial
                }
                $('#modalConsosActesClient').modal('show');
            },
            error: function(){
                if (smallLoader) smallLoader.style.display = 'none';
                if (overlay) overlay.style.display = 'none';
                if (tbody) tbody.innerHTML = '<tr><td colspan="3">Erreur lors du chargement.</td></tr>';
                $('#modalConsosActesClient').modal('show');
                Swal && Swal.fire({ position:'top-center', icon:'error', title:'<font style="font-size: 12pt;">Erreur lors du chargement des consommations.</font>', showConfirmButton:true, timer:12000 });
            }
        });
    }
}

// Fallback global pour l'impression de l'état Consos Actes (si la zone charge sans son script)
if (typeof window.imprimerConsosActesClient !== 'function') {
    window.imprimerConsosActesClient = function(){
        var host = document.getElementById('etat-consos-actes-imprimable');
        if(!host){
            try { Swal && Swal.fire({ position:'top-center', icon:'error', title:'<font style="font-size: 12pt;">Rien à imprimer. Lancez d\'abord la recherche.</font>', showConfirmButton:true, timer:10000 }); } catch(e){}
            return;
        }
        var htmlContent = host.innerHTML;
        // Injecter styles pro si absents
        if (htmlContent.indexOf('@page') === -1) {
            htmlContent = '<style>\n                @page { size: A4; margin: 16mm; }\n                h1 { font-size: 18pt; margin: 0; color:#073460; }\n                .muted { color:#555; }\n                .meta { font-size: 12pt; }\n                .summary { background:#f6f9fc; border:1px solid #cfd8dc; border-radius:8px; padding:8px 12px; margin:10px 0 14px; }\n                .summary b { color:#073460; }\n                table { width:100%; border-collapse:collapse; }\n                thead th { background:#58b8e5; color:#fff; text-align:left; border:1px solid #333; padding:6px; }\n                tbody td { border:1px solid #333; padding:6px; }\n                tbody tr:nth-child(even) { background:#fafafa; }\n                tfoot td { border:1px solid #333; padding:6px; background:#eef3ff; font-weight:700; }\n                .text-end { text-align:right; }\n            </style>' + htmlContent;
        }
        var w = window.open('', '_blank');
        if(!w){ return; }
        var html = '<!doctype html><html><head><title>État des consommations</title>'+
            '<meta charset="utf-8">'+
            '<meta name="viewport" content="width=device-width, initial-scale=1">'+
            '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">'+
            '<style>@media print{ .btn, .modal-header, .modal-footer{ display:none!important; } }</style>'+
            '</head><body>'+ htmlContent +'</body></html>';
        w.document.open();
        w.document.write(html);
        w.document.close();
        setTimeout(function(){ try{ w.focus(); w.print(); w.close(); }catch(e){} }, 400);
    }
}

// Fallback global pour lancerConsosFamilleActe si la zone charge sans son script
if (typeof window.lancerConsosFamilleActe !== 'function') {
    window.lancerConsosFamilleActe = function(){
        var numfamEl = document.getElementById('famille');
        var ddEl = document.getElementById('date_debut_fam');
        var dfEl = document.getElementById('date_fin_fam');
        var numfam = numfamEl ? numfamEl.value : '';
        var dateDebut = ddEl ? ddEl.value : '';
        var dateFin = dfEl ? dfEl.value : '';
        if(!numfam){
            Swal && Swal.fire({ position:'top-center', icon:'error', title:'<font style="font-size: 12pt;">Veuillez sélectionner une famille.</font>', showConfirmButton:true, timer:10000 });
            return;
        }
        if(!dateDebut || !dateFin){
            Swal && Swal.fire({ position:'top-center', icon:'error', title:'<font style="font-size: 12pt;">Veuillez renseigner la période.</font>', showConfirmButton:true, timer:10000 });
            return;
        }
        var overlay = document.getElementById('consos-fam-overlay-loader');
        var smallLoader = document.getElementById('loader-consos-fam-actes');
        var tbody = document.querySelector('#tableConsosFamilleActe tbody');
        if (tbody) tbody.innerHTML = '';
        if (overlay) overlay.style.display = '';
        try { $('#modalConsosFamilleActe').modal('hide'); } catch(e){}
        if (smallLoader) smallLoader.style.display = '';
        $.ajax({
            url: 'etat-client/consommations-par-famille-acte',
            type: 'POST', dataType: 'json',
            data: { numfam: numfam, date_debut: dateDebut, date_fin: dateFin, _token: $('meta[name="csrf-token"]').attr('content') },
            success: function(resp){
                if (smallLoader) smallLoader.style.display = 'none';
                if (overlay) overlay.style.display = 'none';
                if(!resp || !resp.success || !resp.data || resp.data.length === 0){
                    if (tbody) tbody.innerHTML = '<tr><td colspan="3">Aucune consommation sur la période.</td></tr>';
                    $('#modalConsosFamilleActe').modal('show');
                    return;
                }
                var total = 0; var rows = '';
                resp.data.forEach(function(it){
                    var montant = Number(it.montant_total || 0); total += montant;
                    rows += '<tr>'+
                        '<td>'+ (it.matricule || '') +'</td>'+
                        '<td>'+ ((it.nomassure || '') + ' ' + (it.prenoms || '')) +'</td>'+
                        '<td class="text-end">'+ montant.toLocaleString('fr-FR') +'</td>'+
                    '</tr>';
                });
                rows += '<tr style="background:#dfe7fd;"><td colspan="2" class="text-end"><b>Total général</b></td><td class="text-end"><b>'+ total.toLocaleString('fr-FR') +'</b></td></tr>';
                if (tbody) tbody.innerHTML = rows;
                // Enrich printable section with professional styling
                var famRefEl = document.getElementById('consos-fam-ref');
                var periodeRefEl = document.getElementById('consos-periode-fam-ref');
                var numfamDisplay = numfam;
                if (famRefEl) famRefEl.textContent = numfam;
                if (periodeRefEl) {
                    var formatFR = function(d){ if(!d) return ''; var p=d.split('-'); return p.length===3 ? (p[2]+'/'+p[1]+'/'+p[0]) : d; };
                    periodeRefEl.textContent = formatFR(dateDebut) + ' au ' + formatFR(dateFin);
                }
                var printHost = document.getElementById('etat-consos-fam-actes-imprimable');
                if (printHost) {
                    var dateImpr = new Date().toLocaleDateString('fr-FR');
                    var heureImpr = new Date().toLocaleTimeString('fr-FR');
                    var printRows = '';
                    resp.data.forEach(function(it){
                        var montant = Number(it.montant_total || 0);
                        printRows += '<tr>'+
                            '<td style="padding:8px; border:1px solid #ddd;">'+ (it.matricule || '') +'</td>'+
                            '<td style="padding:8px; border:1px solid #ddd;">'+ ((it.nomassure || '') + ' ' + (it.prenoms || '')) +'</td>'+
                            '<td style="padding:8px; border:1px solid #ddd; text-align:right;">'+ montant.toLocaleString('fr-FR') +'</td>'+
                        '</tr>';
                    });
                    var nbAdherents = Array.isArray(resp.data) ? resp.data.length : 0;
                    var familleRefDisplay = numfamDisplay + ' - ' + (resp.data.length > 0 ? (resp.data[0].nomassure || '') : '');
                    var periodeDisplay = formatFR(dateDebut) + ' au ' + formatFR(dateFin);
                    var printableHtml = '
                        <div style="font-family: \'Segoe UI\', Arial, sans-serif; font-size: 11pt; color:#333; line-height: 1.6;">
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
                                    <div class="meta-row"><strong>Famille:</strong> '+ familleRefDisplay +'</div>
                                    <div class="meta-row"><strong>Période:</strong> '+ periodeDisplay +'</div>
                                    <div class="meta-row"><strong>Édité le:</strong> '+ dateImpr +' à '+ heureImpr +'</div>
                                </div>
                            </div>

                            <div class="summary">
                                <div class="summary-item">
                                    <span class="summary-label">Nombre d\'adhérents:</span><br>
                                    <span class="summary-value">'+ nbAdherents +'</span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label">Total général:</span><br>
                                    <span class="summary-value">'+ total.toLocaleString('fr-FR') +' FCFA</span>
                                </div>
                            </div>

                            <div class="table-container">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Matricule</th>
                                            <th>Nom et Prénom de l\'Assuré</th>
                                            <th class="text-right">Montant Total (FCFA)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        '+ printRows +'
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="2" class="text-right"><strong>TOTAL GÉNÉRAL:</strong></td>
                                            <td class="text-right"><strong>'+ total.toLocaleString('fr-FR') +' FCFA</strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="footer">
                                <p>Document généré automatiquement par le système de gestion des consommations<br>
                                Confidentiel - Usage interne uniquement</p>
                            </div>
                        </div>';
                    printHost.innerHTML = printableHtml;
                }
                $('#modalConsosFamilleActe').modal('show');
            },
            error: function(){
                if (smallLoader) smallLoader.style.display = 'none';
                if (overlay) overlay.style.display = 'none';
                if (tbody) tbody.innerHTML = '<tr><td colspan="3">Erreur lors du chargement.</td></tr>';
                $('#modalConsosFamilleActe').modal('show');
                Swal && Swal.fire({ position:'top-center', icon:'error', title:'<font style="font-size: 12pt;">Erreur lors du chargement des consommations.</font>', showConfirmButton:true, timer:12000 });
            }
        });
    }
}

// Fallback global pour l'impression de l'état Consos Famille Actes (si la zone charge sans son script)
if (typeof window.imprimerConsosFamilleActe !== 'function') {
    window.imprimerConsosFamilleActe = function(){
        var host = document.getElementById('etat-consos-fam-actes-imprimable');
        if(!host){
            try { Swal && Swal.fire({ position:'top-center', icon:'error', title:'<font style="font-size: 12pt;">Rien à imprimer. Lancez d\'abord la recherche.</font>', showConfirmButton:true, timer:10000 }); } catch(e){}
            return;
        }
        var htmlContent = host.innerHTML;
        // Injecter styles pro si absents
        if (htmlContent.indexOf('@page') === -1) {
            htmlContent = '<style>\n                @page { size: A4; margin: 16mm; }\n                h1 { font-size: 18pt; margin: 0; color:#073460; }\n                .muted { color:#555; }\n                .meta { font-size: 12pt; }\n                .summary { background:#f6f9fc; border:1px solid #cfd8dc; border-radius:8px; padding:8px 12px; margin:10px 0 14px; }\n                .summary b { color:#073460; }\n                table { width:100%; border-collapse:collapse; }\n                thead th { background:#58b8e5; color:#fff; text-align:left; border:1px solid #333; padding:6px; }\n                tbody td { border:1px solid #333; padding:6px; }\n                tbody tr:nth-child(even) { background:#fafafa; }\n                tfoot td { border:1px solid #333; padding:6px; background:#eef3ff; font-weight:700; }\n                .text-end { text-align:right; }\n            </style>' + htmlContent;
        }
        var w = window.open('', '_blank');
        if(!w){ return; }
        var html = '<!doctype html><html><head><title>État des consommations</title>'+
            '<meta charset="utf-8">'+
            '<meta name="viewport" content="width=device-width, initial-scale=1">'+
            '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">'+
            '<style>@media print{ .btn, .modal-header, .modal-footer{ display:none!important; } }</style>'+
            '</head><body>'+ htmlContent +'</body></html>';
        w.document.open();
        w.document.write(html);
        w.document.close();
        setTimeout(function(){ try{ w.focus(); w.print(); w.close(); }catch(e){} }, 400);
    }
}
</script>
