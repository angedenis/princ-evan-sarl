<div class="container-xxl flex-grow-1 container-p-y">
    <!-- En-tête moderne -->
    <div class="modern-header">
        <div class="modern-header__row">
            <div class="modern-header__left">
                <div class="header-icon-badge">
                    <i class="ti ti-users" style="font-size: 1.9em;"></i>
                </div>
                <div>
                    <h3>Adhérents par Commerciaux</h3>
                    <div class="modern-breadcrumb">
                        <a href="javascript:void(0);" onclick="appelle_page('parametrages_generales')" class="breadcrumb-link">Paramétrages</a>
                        <span>/</span>
                        <span>Adhérents commerciaux</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres Section -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-4">
            <h6 class="card-title mb-4 d-flex align-items-center" style="color: #667eea; font-weight: 600;">
                <i class="ti ti-filter me-2"></i> Filtres de recherche
            </h6>

            <!-- Sélection des clients -->
            <div class="mb-4">
                <label class="form-label fw-semibold" style="color: #495057;">
                    <i class="ti ti-building-store me-1"></i> Client(s)
                    <span class="text-danger">*</span>
                </label>
                <div class="d-flex gap-2 mb-3">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectionnerTousLesClients()" style="border-radius: 8px; transition: all 0.3s;">
                        <i class="ti ti-check-all me-1"></i> Tout sélectionner
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectionnerTousLesClients()" style="border-radius: 8px; transition: all 0.3s;">
                        <i class="ti ti-x me-1"></i> Tout désélectionner
                    </button>
                </div>
                <select id="numcli_commerciaux_modal" class="form-select select2" multiple style="width: 100%; border-radius: 8px; border: 2px solid #e9ecef;">
                </select>
                <small class="text-muted mt-2 d-block">
                    <i class="ti ti-info-circle me-1"></i> Sélectionnez un ou plusieurs clients publiés
                </small>
            </div>

            <!-- Période -->
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-semibold" style="color: #495057;">
                        <i class="ti ti-calendar me-1"></i> Date début
                        <span class="text-danger">*</span>
                    </label>
                    <input type="date" id="date_debut_commerciaux" class="form-control" style="border-radius: 8px; border: 2px solid #e9ecef; padding: 0.625rem;" />
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold" style="color: #495057;">
                        <i class="ti ti-calendar me-1"></i> Date fin
                        <span class="text-danger">*</span>
                    </label>
                    <input type="date" id="date_fin_commerciaux" class="form-control" style="border-radius: 8px; border: 2px solid #e9ecef; padding: 0.625rem;" />
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-success w-100" onclick="chargerAdherentsCommerciaux()" style="border-radius: 8px; padding: 0.625rem; font-weight: 600; box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3); transition: all 0.3s;">
                        <i class="ti ti-search me-1"></i> Rechercher
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Résultats Section -->
    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h6 class="card-title mb-0 d-flex align-items-center" style="color: #667eea; font-weight: 600;">
                    <i class="ti ti-table me-2"></i> Résultats
                </h6>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success btn-sm d-flex align-items-center" onclick="exporter_excel_adherents_commerciaux()" style="border-radius: 8px; font-weight: 600;">
                        <i class="ti ti-file-spreadsheet me-2"></i> Exporter Excel
                    </button>
                    <button type="button" class="btn btn-primary btn-sm d-flex align-items-center" onclick="imprimer_adherents_commerciaux()" style="border-radius: 8px; font-weight: 600;">
                        <i class="ti ti-printer me-2"></i> Imprimer
                    </button>
                </div>
            </div>
            <div class="table-responsive" style="border-radius: 8px; overflow: hidden;">
                <table class="table table-hover table-sm mb-0" id="tableau_adherents_commerciaux" style="font-size: 12px;">
                    <thead style="background: #667eea; color: white;" id="thead_adherents_commerciaux">
                        <tr>
                            <th style="border: none; padding: 12px; font-weight: 600; color:#fff;">Commercial</th>
                            <th style="border: none; padding: 12px; font-weight: 600; color:#fff;">Code</th>
                            <th colspan="12" style="text-align: center; border: none; padding: 12px; font-weight: 600; color:#fff;">Mois</th>
                            <th style="border: none; padding: 12px; font-weight: 600; color:#fff;">Total</th>
                        </tr>
                    </thead>
                    <tbody id="tbody_adherents_commerciaux" style="background: white;">
                        <tr>
                            <td colspan="15" class="text-center text-muted" style="padding: 3rem;">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="ti ti-search" style="font-size: 48px; opacity: 0.3; margin-bottom: 1rem;"></i>
                                    <span style="font-size: 14px;">Sélectionnez un client et une période pour afficher les résultats</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .modern-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .btn-success:hover {
        box-shadow: 0 6px 16px rgba(40, 167, 69, 0.4);
    }

    .btn-primary:hover {
        box-shadow: 0 6px 16px rgba(13, 110, 253, 0.4);
    }

    .btn-outline-primary:hover,
    .btn-outline-secondary:hover {
        transform: scale(1.05);
    }

    #tableau_adherents_commerciaux tbody tr {
        transition: all 0.2s ease;
    }

    #tableau_adherents_commerciaux tbody tr:hover {
        background-color: #f8f9fa !important;
        transform: scale(1.01);
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
    }
</style>

<script>
$(function(){
    // Initialiser Select2 pour les clients
    chargerClientsPubliesCommerciaux();
});

function chargerClientsPubliesCommerciaux(){
    $.get('clients_pub', function(resp){
        if(resp.success){
            const select = $('#numcli_commerciaux_modal');
            select.html('<option value="">-- Sélectionner --</option>');
            (resp.clients||[]).forEach(function(c){
                select.append('<option value="'+(c.numcli||'')+'">'+
                    (c.nomcli||'')+' ('+(c.numcli||'')+')</option>');
            });
            if($.fn.select2){
                if(select.hasClass('select2-hidden-accessible')){
                    select.select2('destroy');
                }
                select.select2({
                    width:'100%',
                    placeholder: 'Sélectionner un ou plusieurs clients',
                    closeOnSelect: false,
                    allowClear: true
                });
            }
        }
    });
}

function selectionnerTousLesClients(){
    const select = $('#numcli_commerciaux_modal');
    select.find('option').prop('selected', true);
    select.trigger('change');
}

function deselectionnerTousLesClients(){
    const select = $('#numcli_commerciaux_modal');
    select.val(null);
    select.trigger('change');
}

function chargerAdherentsCommerciaux(){
    const clients = $('#numcli_commerciaux_modal').val();
    const dateDebut = $('#date_debut_commerciaux').val();
    const dateFin = $('#date_fin_commerciaux').val();

    if(!clients || clients.length === 0){
        Swal.fire('Attention', 'Veuillez sélectionner au moins un client', 'warning');
        return;
    }
    if(!dateDebut || !dateFin){
        Swal.fire('Attention', 'Veuillez renseigner les dates', 'warning');
        return;
    }

    // Afficher un loader
    $('#tbody_adherents_commerciaux').html('<tr><td colspan="15" class="text-center"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Chargement...</p></td></tr>');

    // Appel AJAX pour charger les données
    $.post('adherents_par_commerciaux', {
        numcli: clients,
        date_debut: dateDebut,
        date_fin: dateFin,
        _token: $('meta[name="csrf-token"]').attr('content')
    }, function(resp){
        if(resp.success){
            // Stocker les données pour l'export dans des variables avec noms uniques à cette page
            window.pageAdherentsCommerciauxData = resp.commerciaux || [];
            window.pageAdherentsCommerciauxMoisListe = resp.mois_liste || [];
            afficherResultatsAdherentsCommerciaux(window.pageAdherentsCommerciauxData, window.pageAdherentsCommerciauxMoisListe);
        } else {
            $('#tbody_adherents_commerciaux').html('<tr><td colspan="15" class="text-center text-danger">' + (resp.message || 'Erreur lors du chargement') + '</td></tr>');
        }
    }).fail(function(){
        $('#tbody_adherents_commerciaux').html('<tr><td colspan="15" class="text-center text-danger">Erreur de connexion</td></tr>');
    });
}

function afficherResultatsAdherentsCommerciaux(commerciaux, moisListe){
    if(!commerciaux || commerciaux.length === 0){
        $('#tbody_adherents_commerciaux').html('<tr><td colspan="15" class="text-center text-muted">Aucun résultat trouvé</td></tr>');
        return;
    }

    // Mettre à jour l'en-tête du tableau avec les noms de mois
    var moisNoms = ['JAN', 'FÉV', 'MAR', 'AVR', 'MAI', 'JUN', 'JUL', 'AOÛ', 'SEP', 'OCT', 'NOV', 'DÉC'];
    var theadHtml = '<tr>';
    theadHtml += '<th style="border: none; padding: 12px; font-weight: 600; color:#fff;">Commercial</th>';
    theadHtml += '<th style="border: none; padding: 12px; font-weight: 600; color:#fff;">Code</th>';

    if(moisListe && moisListe.length > 0){
        // Afficher les mois de la période
        moisListe.forEach(function(mois){
            var parts = mois.split('-');
            var moisNum = parseInt(parts[1]) - 1;
            var annee = parts[0].substring(2);
            theadHtml += '<th style="border: none; padding: 8px; font-weight: 600; color:#fff; text-align:center;">' +
                         moisNoms[moisNum] + ' ' + annee + '</th>';
        });
        // Ajouter des colonnes vides si moins de 12 mois
        for(var i = moisListe.length; i < 12; i++){
            theadHtml += '<th style="border: none; padding: 8px; font-weight: 600; color:#fff; text-align:center;">-</th>';
        }
    } else {
        // Afficher les 12 mois standards
        for(var i=0; i<12; i++){
            theadHtml += '<th style="border: none; padding: 8px; font-weight: 600; color:#fff; text-align:center;">' +
                         moisNoms[i] + '</th>';
        }
    }

    theadHtml += '<th style="border: none; padding: 12px; font-weight: 600; color:#fff; text-align:center;">TOTAL</th>';
    theadHtml += '</tr>';
    $('#thead_adherents_commerciaux').html(theadHtml);

    // Calculer le total pour chaque commercial et trier
    var commerciauxAvecTotal = commerciaux.map(function(commercial){
        var total = 0;
        if(moisListe && moisListe.length > 0){
            moisListe.forEach(function(mois){
                var valeur = commercial.adherents_par_mois ? (commercial.adherents_par_mois[mois] || 0) : 0;
                total += parseInt(valeur);
            });
        } else {
            for(var i=1; i<=12; i++){
                var key = 'mois_'+i;
                var valeur = commercial[key] || 0;
                total += parseInt(valeur);
            }
        }
        commercial._total = total;
        return commercial;
    });
    commerciauxAvecTotal.sort(function(a, b){ return b._total - a._total; });

    // Afficher les données
    var html = '';
    commerciauxAvecTotal.forEach(function(commercial){
        html += '<tr>';
        html += '<td>'+(commercial.nomcom||'Non défini')+'</td>';
        html += '<td>'+(commercial.codcom||'')+'</td>';

        if(moisListe && moisListe.length > 0){
            moisListe.forEach(function(mois){
                var valeur = commercial.adherents_par_mois ? (commercial.adherents_par_mois[mois] || 0) : 0;
                html += '<td class="text-center">' + valeur + '</td>';
            });
            for(var i = moisListe.length; i < 12; i++){
                html += '<td class="text-center">-</td>';
            }
        } else {
            for(var i=1; i<=12; i++){
                var key = 'mois_'+i;
                var valeur = commercial[key] || 0;
                html += '<td class="text-center">' + valeur + '</td>';
            }
        }
        html += '<td class="text-center"><strong>' + commercial._total + '</strong></td>';
        html += '</tr>';
    });

    // Ajouter la ligne de totaux en bas
    html += '<tr style="background: #e8eef5; font-weight: 600; border-top: 2px solid #667eea;">';
    html += '<td style="font-weight: 600; padding: 12px;">TOTAL</td>';
    html += '<td></td>';
    
    // Calculer les totaux par mois
    var totalGlobal = 0;
    if(moisListe && moisListe.length > 0){
        moisListe.forEach(function(mois){
            var total = 0;
            commerciauxAvecTotal.forEach(function(commercial){
                var valeur = commercial.adherents_par_mois ? (commercial.adherents_par_mois[mois] || 0) : 0;
                total += parseInt(valeur);
            });
            totalGlobal += total;
            html += '<td class="text-center" style="font-weight: 600; padding: 12px;"><strong>' + total + '</strong></td>';
        });
        // Ajouter des cellules vides si moins de 12 mois
        for(var i = moisListe.length; i < 12; i++){
            html += '<td class="text-center">-</td>';
        }
    } else {
        for(var i=1; i<=12; i++){
            var total = 0;
            var key = 'mois_'+i;
            commerciauxAvecTotal.forEach(function(commercial){
                var valeur = commercial[key] || 0;
                total += parseInt(valeur);
            });
            totalGlobal += total;
            html += '<td class="text-center" style="font-weight: 600; padding: 12px;"><strong>' + total + '</strong></td>';
        }
    }
    html += '<td class="text-center" style="font-weight: 600; padding: 12px;"><strong>' + totalGlobal + '</strong></td>';
    html += '</tr>';

    $('#tbody_adherents_commerciaux').html(html);
}

function exporter_excel_adherents_commerciaux(){
    const clients = $('#numcli_commerciaux_modal').val();
    const dateDebut = $('#date_debut_commerciaux').val();
    const dateFin = $('#date_fin_commerciaux').val();

    if(!window.pageAdherentsCommerciauxData || window.pageAdherentsCommerciauxData.length === 0){
        Swal.fire('Attention', 'Veuillez d\'abord effectuer une recherche', 'warning');
        return;
    }

    const form = $('<form method="POST" action="export_adherents_commerciaux_excel"></form>');
    form.append('<input type="hidden" name="_token" value="' + $('meta[name="csrf-token"]').attr('content') + '">');
    form.append('<input type="hidden" name="data" value=\'' + JSON.stringify(window.pageAdherentsCommerciauxData) + '\'>');
    form.append('<input type="hidden" name="mois_liste" value=\'' + JSON.stringify(window.pageAdherentsCommerciauxMoisListe) + '\'>');
    form.append('<input type="hidden" name="numcli" value=\'' + JSON.stringify(clients) + '\'>');
    form.append('<input type="hidden" name="date_debut" value="' + dateDebut + '">');
    form.append('<input type="hidden" name="date_fin" value="' + dateFin + '">');
    $('body').append(form);
    form.submit();
    form.remove();
}

function imprimer_adherents_commerciaux(){
    // Récupérer le tableau à imprimer
    var tableHtml = $('#tableau_adherents_commerciaux').parent().html();
    var win = window.open('', 'Impression', 'height=700,width=1100');
    win.document.write('<html><head><title>Impression Adhérents Commerciaux</title>');
    win.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">');
    win.document.write('<style>body{padding:2em;} table{font-size:13px;} th,td{padding:8px;} .table-hover tbody tr:hover{background:#f8f9fa;}</style>');
    win.document.write('</head><body>');
    win.document.write('<h3 style="color:#667eea; font-weight:700; margin-bottom:1em;">Adhérents par Commerciaux</h3>');
    win.document.write(tableHtml);
    win.document.write('</body></html>');
    win.document.close();
    win.focus();
    setTimeout(function(){ win.print(); win.close(); }, 500);
}
</script>
