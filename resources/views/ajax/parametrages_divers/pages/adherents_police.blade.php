<div class="container-xxl flex-grow-1 container-p-y">
    <!-- En-tête moderne -->
    <div class="modern-header">
        <div class="modern-header__row">
            <div class="modern-header__left">
                <div class="header-icon-badge">
                    <i class="ti ti-file-certificate" style="font-size: 1.9em;"></i>
                </div>
                <div>
                    <h3>Adhérents par Police</h3>
                    <div class="modern-breadcrumb">
                        <a href="javascript:void(0);" onclick="appelle_page('parametrages_generales')" class="breadcrumb-link">Paramétrages</a>
                        <span>/</span>
                        <span>Adhérents police</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres Section -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-4">
            <h6 class="card-title mb-4 d-flex align-items-center" style="color: #f5576c; font-weight: 600;">
                <i class="ti ti-filter me-2"></i> Sélection des polices
            </h6>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold" style="color: #495057;">
                        <i class="ti ti-file-certificate me-1"></i> Police(s)
                        <span class="text-danger">*</span>
                    </label>
                    <select id="polrempl_police_page" class="form-select select2" multiple style="width: 100%; border-radius: 8px; border: 2px solid #e9ecef;">
                        @if(isset($polices) && count($polices) > 0)
                            @foreach($polices as $police)
                                <option value="{{ $police->polrempl }}">{{ $police->polrempl }} - {{ $police->nomcli ?? 'Client inconnu' }} ({{ $police->numcli ?? 'N° inconnu' }})</option>
                            @endforeach
                        @endif
                    </select>
                    <small class="text-muted mt-2 d-block">
                        <i class="ti ti-info-circle me-1"></i> Recherchez par nom du client ou numcli, puis sélectionnez une ou plusieurs polices
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Résultats Section -->
    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h6 class="card-title mb-0 d-flex align-items-center" style="color: #f5576c; font-weight: 600;">
                    <i class="ti ti-users me-2"></i> Liste des adhérents
                </h6>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success btn-sm d-flex align-items-center" onclick="exporterAdherentsPoliceCsvPage()" style="border-radius: 8px; padding: 0.5rem 1rem; font-weight: 600;">
                        <i class="ti ti-file-type-csv me-2"></i> Exporter CSV
                    </button>
                    <button type="button" class="btn btn-primary btn-sm d-flex align-items-center" onclick="imprimer_adherents_police()" style="border-radius: 8px; padding: 0.5rem 1rem; font-weight: 600; box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);">
                        <i class="ti ti-printer me-2"></i> Imprimer l'état
                    </button>
                </div>
            </div>

            <div id="adherents_police_print_area">
                <div class="table-responsive" style="border-radius: 8px; overflow: hidden;">
                    <table class="table table-hover table-sm mb-0" id="tableau_adherents_police" style="font-size: 13px;">
                        <thead style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                            <tr>
                                <th style="border: none; padding: 12px; font-weight: 600;">
                                    <i class="ti ti-id me-1"></i> Matricule
                                </th>
                                <th style="border: none; padding: 12px; font-weight: 600;">
                                    <i class="ti ti-user-circle me-1"></i> Nom
                                </th>
                                <th style="border: none; padding: 12px; font-weight: 600;">
                                    <i class="ti ti-phone me-1"></i> Téléphone
                                </th>
                                <th style="border: none; padding: 12px; font-weight: 600;">
                                    <i class="ti ti-cash me-1"></i> Prime
                                </th>
                            </tr>
                        </thead>
                        <tbody id="tbody_adherents_police" style="background: white;">
                            <tr>
                                <td colspan="4" class="text-center text-muted" style="padding: 3rem;">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="ti ti-search" style="font-size: 48px; opacity: 0.3; margin-bottom: 1rem;"></i>
                                        <span style="font-size: 14px;">Sélectionnez une police pour afficher les adhérents</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="pagination_adherents" class="mt-3"></div>
        </div>
    </div>
</div>

<style>
    .modern-header {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border-radius: 20px;
        width: 96%;
        margin: 0 auto 2em auto;
        padding: 2em;
        box-shadow: 0 8px 32px rgba(245, 87, 108, 0.25);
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

    .btn-primary:hover {
        box-shadow: 0 6px 16px rgba(13, 110, 253, 0.4);
    }

    #tableau_adherents_police tbody tr {
        transition: all 0.2s ease;
    }

    #tableau_adherents_police tbody tr:hover:not(:first-child) {
        background: linear-gradient(135deg, #f093fb10 0%, #f5576c10 100%) !important;
        transform: scale(1.01);
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }

    .form-select:focus {
        border-color: #f5576c;
        box-shadow: 0 0 0 0.25rem rgba(245, 87, 108, 0.15);
    }

    #tableau_adherents_police tbody tr:nth-child(even):not(:first-child) {
        background-color: #f8f9fa;
    }

    #tableau_adherents_police tbody tr:nth-child(odd):not(:first-child) {
        background-color: white;
    }

</style>

<script>
var adherentsPoliceCourants = [];
var numeroRequeteAdherentsPolice = 0;

$(function(){
    // Initialiser Select2 pour les polices
    chargerPolices();

    // Écouter les changements de sélection
    $('#polrempl_police_page').on('change', function(){
        chargerAdherentsParPolice();
    });
});

function chargerPolices(){
    const select = $('#polrempl_police_page');

    if($.fn.select2){
        if(select.hasClass('select2-hidden-accessible')){
            select.select2('destroy');
        }
        select.select2({
            width:'100%',
            placeholder: 'Sélectionner une ou plusieurs polices',
            closeOnSelect: false,
            allowClear: true
        });
    }
}

function chargerAdherentsParPolice(){
    const requeteCourante = ++numeroRequeteAdherentsPolice;
    const polices = $('#polrempl_police_page').val();

    if(!polices || polices.length === 0){
        adherentsPoliceCourants = [];
        $('#tbody_adherents_police').html('<tr><td colspan="4" class="text-center text-muted" style="padding: 3rem;"><div class="d-flex flex-column align-items-center"><i class="ti ti-search" style="font-size: 48px; opacity: 0.3; margin-bottom: 1rem;"></i><span style="font-size: 14px;">Sélectionnez une police pour afficher les adhérents</span></div></td></tr>');
        return;
    }

    adherentsPoliceCourants = [];
    // Afficher un loader
    $('#tbody_adherents_police').html('<tr><td colspan="4" class="text-center"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Chargement des adhérents...</p></td></tr>');

    // Appel AJAX
    $.post('adherents_par_police', {
        polices: polices,
        _token: $('meta[name="csrf-token"]').attr('content')
    }, function(resp){
        if(requeteCourante !== numeroRequeteAdherentsPolice) return;
        if(resp.success){
            afficherAdherentsPolice(resp.adherents || []);
        } else {
            $('#tbody_adherents_police').html('<tr><td colspan="4" class="text-center text-danger">Erreur lors du chargement</td></tr>');
        }
    }).fail(function(){
        if(requeteCourante !== numeroRequeteAdherentsPolice) return;
        $('#tbody_adherents_police').html('<tr><td colspan="4" class="text-center text-danger">Erreur de connexion</td></tr>');
    });
}

function afficherAdherentsPolice(adherents){
    if(!adherents || adherents.length === 0){
        adherentsPoliceCourants = [];
        $('#tbody_adherents_police').html('<tr><td colspan="4" class="text-center text-muted">Aucun adhérent trouvé</td></tr>');
        return;
    }

    adherentsPoliceCourants = adherents;
    var html = '';
    adherents.forEach(function(adh){
        html += '<tr>';
        html += '<td>'+echapperHtmlPolice(adh.matricule)+'</td>';
        html += '<td>'+echapperHtmlPolice(adh.nomassure)+'</td>';
        html += '<td>'+echapperHtmlPolice(adh.tel)+'</td>';
        html += '<td class="text-end">'+echapperHtmlPolice(adh.primeprelve)+'</td>';
        html += '</tr>';
    });
    $('#tbody_adherents_police').html(html);
}

function echapperHtmlPolice(valeur){
    return $('<div>').text(valeur == null ? '' : String(valeur)).html();
}

function exporterAdherentsPoliceCsvPage(){
    if(adherentsPoliceCourants.length === 0){
        alert('Aucun adhérent à exporter.');
        return;
    }

    const lignes = [['Matricule', 'Nom', 'Téléphone', 'Prime']].concat(
        adherentsPoliceCourants.map(function(adherent){
            return [adherent.matricule, adherent.nomassure, adherent.tel, adherent.primeprelve];
        })
    );
    const csv = '\uFEFF' + lignes.map(function(ligne){
        return ligne.map(function(valeur){
            const texte = String(valeur == null ? '' : valeur);
            const securise = /^[=+\-@\t\r]/.test(texte) ? "'" + texte : texte;
            return '"' + securise.replace(/"/g, '""') + '"';
        }).join(';');
    }).join('\r\n');
    const lien = document.createElement('a');
    const urlCsv = URL.createObjectURL(new Blob([csv], {type: 'text/csv;charset=utf-8;'}));
    lien.href = urlCsv;
    lien.download = 'adherents-par-police-' + new Date().toISOString().slice(0, 10) + '.csv';
    document.body.appendChild(lien);
    lien.click();
    lien.remove();
    setTimeout(function(){ URL.revokeObjectURL(urlCsv); }, 1000);
}

function imprimer_adherents_police(){
    if(adherentsPoliceCourants.length === 0){
        alert('Aucun adhérent à imprimer.');
        return;
    }

    const policesSelectionnees = $('#polrempl_police_page option:selected')
        .map(function(){ return $(this).text().trim(); })
        .get();
    const maintenant = new Date();
    const dateImpression = maintenant.toLocaleString('fr-FR');
    const groupes = new Map();
    let numero = 0;

    adherentsPoliceCourants.forEach(function(adherent){
        const police = String(adherent.polrempl || 'Non renseignée');
        if(!groupes.has(police)){
            groupes.set(police, []);
        }
        groupes.get(police).push(adherent);
    });

    let lignes = '';
    Array.from(groupes.keys()).sort(function(a, b){
        return a.localeCompare(b, 'fr', {numeric: true});
    }).forEach(function(police){
        const adherents = groupes.get(police);
        const libellePolice = $('#polrempl_police_page option').filter(function(){
            return this.value === String(police);
        }).text().trim() || police;

        lignes += '<tr class="group-heading"><th colspan="4">' +
            echapperHtmlPolice(libellePolice) + ' — ' + adherents.length +
            ' adhérent' + (adherents.length > 1 ? 's' : '') + '</th></tr>';

        adherents.forEach(function(adherent){
            numero++;
            lignes += '<tr>' +
                '<td>' + echapperHtmlPolice(adherent.matricule) + '</td>' +
                '<td class="name">' + echapperHtmlPolice(adherent.nomassure) + '</td>' +
                '<td>' + echapperHtmlPolice(adherent.tel) + '</td>' +
                '<td class="amount">' + echapperHtmlPolice(adherent.primeprelve) + '</td>' +
                '</tr>';
        });
    });

    const fenetre = window.open('', '_blank', 'width=1100,height=800');
    if(!fenetre){
        alert('Autorisez les fenêtres contextuelles pour imprimer cet état.');
        return;
    }

    const contenu = `
        <!doctype html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>État des adhérents par police</title>
            <style>
                @page { size: A4 portrait; margin: 14mm 12mm 18mm; }
                * { box-sizing: border-box; }
                body { margin: 0; color: #243247; font: 10pt/1.4 Arial, Helvetica, sans-serif; }
                header { display: flex; align-items: center; justify-content: space-between; gap: 20px; padding-bottom: 14px; border-bottom: 3px solid #17365d; }
                header img { width: 145px; max-height: 58px; object-fit: contain; }
                header div { flex: 1; text-align: right; }
                h1 { margin: 0; color: #17365d; font-size: 19pt; }
                header p { margin: 4px 0 0; color: #66758a; }
                .summary { margin: 16px 0; padding: 12px 14px; border: 1px solid #d5deea; border-left: 4px solid #17365d; background: #f5f8fc; }
                .summary p { margin: 4px 0; }
                .summary strong { color: #17365d; }
                table { width: 100%; border-collapse: collapse; table-layout: fixed; }
                thead { display: table-header-group; }
                th, td { padding: 7px 6px; border: 1px solid #cbd4df; text-align: left; overflow-wrap: anywhere; }
                thead th { background: #17365d; color: #fff; }
                tbody tr:nth-child(even):not(.group-heading) { background: #f7f9fc; }
                .group-heading th { background: #e8eef6; color: #17365d; break-after: avoid; }
                th:nth-child(1) { width: 25%; }
                th:nth-child(2) { width: 35%; }
                th:nth-child(3) { width: 20%; }
                th:nth-child(4) { width: 20%; text-align: right; }
                .amount { text-align: right; }
                .name { font-weight: 600; }
                tbody tr { break-inside: avoid; }
                .signatures { display: flex; justify-content: space-between; gap: 30px; margin-top: 34px; }
                .signature { width: 42%; min-height: 65px; padding-top: 8px; border-top: 1px solid #8794a5; text-align: center; color: #52647a; }
                footer { margin-top: 18px; padding-top: 8px; border-top: 1px solid #d5deea; color: #748196; font-size: 8pt; text-align: center; }
                @media print { body { print-color-adjust: exact; -webkit-print-color-adjust: exact; } }
            </style>
        </head>
        <body>
            <header>
                <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo SOGEMAD" onerror="this.style.display='none'">
                <div><h1>ÉTAT DES ADHÉRENTS</h1><p>Liste des adhérents principaux par police</p></div>
            </header>
            <section class="summary">
                <p><strong>Date d’édition :</strong> ${echapperHtmlPolice(dateImpression)}</p>
                <p><strong>Police(s) sélectionnée(s) :</strong> ${echapperHtmlPolice(policesSelectionnees.join(', '))}</p>
                <p><strong>Total :</strong> ${numero} adhérent${numero > 1 ? 's' : ''}</p>
            </section>
            <table>
                <thead><tr><th>Matricule</th><th>Nom</th><th>Téléphone</th><th>Prime</th></tr></thead>
                <tbody>${lignes}</tbody>
            </table>
            <section class="signatures"><div class="signature">Visa / Signature</div><div class="signature">Cachet</div></section>
            <footer>Document généré le ${echapperHtmlPolice(dateImpression)} — SOGEMAD</footer>
        </body>
        </html>
    `;

    fenetre.addEventListener('load', function(){
        fenetre.focus();
        fenetre.print();
    }, {once: true});
    fenetre.document.open();
    fenetre.document.write(contenu);
    fenetre.document.close();
}
</script>
