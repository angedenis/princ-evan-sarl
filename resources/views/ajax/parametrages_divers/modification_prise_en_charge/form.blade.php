<style>
    .modern-card-modifpec {
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.2em;
        border-top: 4px solid #10b981;
        border-bottom: 2px solid #10b981;
        border-left: 2px solid #10b981;
        border-right: 2px solid #10b981;
    }
        .modern-breadcrumb-restabon {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1.1em 1.5em 1.1em 1.2em;
        margin-bottom: 1.2em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        display: flex;
        align-items: center;
        gap: 0.7em;
        font-size: 1.08em;
    }
    .modern-breadcrumb-restabon a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-restabon a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    @media (max-width: 700px) {
        .modern-breadcrumb-restabon {
            font-size: 0.98em;
            padding: 0.7em 0.7em 0.7em 0.7em;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="modern-breadcrumb-restabon">
        <a onclick="appelle_page('accueil')">Accueil</a> /
        <a onclick="appelle_page('parametrages_divers')"><strong>Parametrages divers</strong></a> /
        <span style="color:#2f1c9c;"><i class="menu-icon tf-icons ti ti-edit"></i> Modifier une prise en charge</span>
    </div>
    <div class="modern-card-modifpec">
        <div class="card-body">
            <form id="form_modif_pec" onsubmit="event.preventDefault(); rechercher_pec(); return false;">
                <div class="mb-3 position-relative">
                    <label for="numero_pec" class="form-label" style="font-weight:600; color:#334155; font-size:1.13em; letter-spacing:0.5px;">Numéro de prise en charge <span style="color:#ef4444">*</span></label>
                    <div class="input-group shadow-sm" style="box-shadow:0 2px 8px #10b98122;">
                        <span class="input-group-text bg-white" style="border-radius:8px 0 0 8px; border-right:0; color:#10b981; font-size:1.3em;"><i class="ti ti-search"></i></span>
                        <input class="form-control" style="border-radius:0; font-size:1.13em;" type="text" id="numero_pec" placeholder="Saisir le numéro ici (ex: HO/00032242)" autocomplete="off">
                        <button type="submit" class="btn btn-success" style="border-radius:0 8px 8px 0; font-weight:600; font-size:1.08em; letter-spacing:0.5px;">Rechercher</button>
                    </div>
                    <div id="pec_result" style="margin-top:1em;"></div>
                </div>
            </form>
            <div id="pec_inputs" style="margin-top:2em;"></div>
        </div>
    </div>
</div>
<script>
function rechercher_pec() {
    var numero = $('#numero_pec').val();
    if (!numero.trim()) {
        Swal.fire({icon:'error',title:'Veuillez saisir le numéro.'});
        return;
    }
    $('#pec_result').html('<div class="text-center text-secondary py-2 animate__animated animate__fadeIn"><span class="spinner-border spinner-border-sm text-success"></span> Recherche en cours...</div>');
    $('#pec_inputs').html('');
    $.post('modification_prise_en_charge', {numero:numero}, function(response) {
        if(response.status === 'error') {
            $('#pec_result').html('<div class="alert alert-danger mb-2 animate__animated animate__fadeInDown"><i class="ti ti-alert-triangle"></i> '+response.message+'</div>');
            return;
        }
        if(response.status === 'found') {
            var resume = '<div class="card shadow-sm mb-3 animate__animated animate__fadeIn" style="border-radius:12px; border:2px solid #10b981; background:linear-gradient(90deg,#f8fafc 60%,#e0f7ef 100%);">';
            resume += '<div class="card-body py-2 px-3">';
            resume += '<div class="d-flex align-items-center mb-2"><span class="badge bg-label-success me-2" style="font-size:1.2em;"><i class="ti ti-id-badge"></i></span><span style="font-weight:700; color:#10b981; font-size:1.15em;">Résumé de la prise en charge</span></div>';
            resume += '<div class="row align-items-center">';
            // Dictionnaire de labels lisibles
            var labels = {
                numpch: 'Numéro prise en charge',
                datepch: 'Date prise en charge',
                taux: 'Taux',
                sejour: 'Séjour',
                montsoin: 'Montant soin',
                motifhosp: 'Motif hospitalisation',
                heuretraite: 'Heure traitement',
                observation: 'Observation',
                annule: 'Annulé',
                natpch: 'Nature prise en charge',
                codgaran: 'Code garantie',
                debsej: 'Début séjour',
                codetrace: 'Code trace',
                montremb: 'Montant remboursé',
                plafmembre1: 'Plafond membre',
                codcomp: 'Code complémentaire',
                typepch: 'Type prise en charge',
                codpresta: 'Code prestataire',
                finsej: 'Fin séjour',
                tickmod: 'Ticket modérateur',
                matricule: 'Matricule',
                datetraite: 'Date traitement',
                login: 'Utilisateur',
                contactpatient: 'Contact patient',
                montant_ami: 'Montant ami'
            };
            // Valeurs lisibles pour natpch et typepch
            var natpchLabels = {
                1: 'Hospitalisation',
                2: 'Maternité',
                4: 'Chirurgie',
                5: 'Mise en observation',
                6: 'Soins infirmiers',
                7: 'Rééducation'
            };
            var typepchLabels = {
                1: 'Initiale',
                2: 'Prolongation'
            };
            for(var champ in response.data) {
                if(response.data[champ] !== null && response.data[champ] !== undefined && response.data[champ] !== '' && champ!=='numero') {
                    var label = labels[champ] || champ;
                    var value = response.data[champ];
                    if(champ === 'natpch' && natpchLabels[value]) value = natpchLabels[value];
                    if(champ === 'typepch' && typepchLabels[value]) value = typepchLabels[value];
                    resume += '<div class="col-md-4 col-12 mb-1"><span class="badge me-1" style="font-size:0.98em; min-width:90px; color: blue;">'+label+'</span> <span style="font-weight:600; color:#073460;">'+value+'</span></div>';
                }
            }
            resume += '</div></div></div>';
            $('#pec_result').html(resume);
            afficher_inputs_modif(response.data);
        }
    }, 'json');
}
function afficher_inputs_modif(data) {
    var html = '<form id="form_modif_champs" onsubmit="event.preventDefault(); envoyer_modif_pec(); return false;">';
    var hasInput = false;
    html += '<div class="row">';
    for(var champ in data) {
        if(champ==='numero') continue;
        if(data[champ] !== null && data[champ] !== undefined && data[champ] !== '') {
            var label = champ;
            var readonly = '';
            var extraStyle = '';
            if(champ === 'numpch') {
                label = 'Numéro prise en charge';
                readonly = 'readonly disabled';
                extraStyle = 'background:#e5e7eb; color:#64748b; font-style:italic;';
            }
            html += '<div class="col-md-6 col-12 mb-3 animate__animated animate__fadeInUp"><label style="font-weight:500; color:#334155;">'+label+'</label><input class="form-control border border-info" style="border-radius:7px; font-size:1.08em; background:#f8fafc;'+extraStyle+'" name="'+champ+'" value="'+data[champ]+'" '+readonly+' ></div>';
            hasInput = true;
        }
    }
    html += '</div>';
    if(hasInput) {
        html += '<div class="text-end"><button type="submit" class="btn btn-primary px-4 py-2" style="border-radius:7px; font-weight:600; font-size:1.08em; letter-spacing:0.5px;"><i class="ti ti-device-floppy"></i> Enregistrer les modifications</button></div>';
    } else {
        html += '<div class="alert alert-info">Aucun champ modifiable trouvé.</div>';
    }
    html += '</form>';
    $('#pec_inputs').html(html);
}
function envoyer_modif_pec() {
    var numero = $('#numero_pec').val();
    var modifications = {};
    $('#form_modif_champs').find('input').each(function(){
        modifications[$(this).attr('name')] = $(this).val();
    });
    $.ajax({
        url: 'modification_prise_en_charge',
        type: 'POST',
        data: {
            numero: numero,
            modifications: JSON.stringify(modifications)
        },
        dataType: 'json',
        success: function(response) {
            if(response.status==='success') {
                Swal.fire({icon:'success',title:response.message});
            } else {
                Swal.fire({icon:'error',title:response.message});
            }
        }
    });
}
</script>
