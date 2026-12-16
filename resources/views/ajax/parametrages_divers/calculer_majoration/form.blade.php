
<style>
    :root {
        --primary-color: #2563eb;
        --primary-dark: #1e40af;
        --secondary-color: #58b8e5;
        --secondary-dark: #0284c7;
        --danger-color: #ef4444;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --bg-lighter: #f8fafc;
        --border-color: #e5e7eb;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .modern-breadcrumb-majoration {
        background: linear-gradient(135deg, var(--bg-lighter) 0%, #ffffff 100%);
        border-radius: 12px;
        padding: 1.25rem 1.75rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-sm);
        border-left: 4px solid var(--secondary-color);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
        font-weight: 500;
    }

    .modern-breadcrumb-majoration a {
        color: var(--primary-color);
        font-weight: 500;
        text-decoration: none;
        transition: var(--transition);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    .modern-breadcrumb-majoration a:hover {
        color: var(--primary-dark);
        text-decoration: underline;
        transform: translateX(2px);
    }

    .modern-breadcrumb-majoration span {
        color: var(--text-primary);
        font-weight: 600;
    }

    .breadcrumb-separator {
        color: var(--text-secondary);
        margin: 0 0.3rem;
        opacity: 0.6;
    }

    .modern-card-majoration {
        border-radius: 16px;
        background: #ffffff;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-color);
        margin-bottom: 2.5rem;
        padding: 2rem;
        border-top: 4px solid var(--secondary-color);
        transition: var(--transition);
        animation: slideInUp 0.4s ease-out;
    }

    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .modern-card-majoration:hover {
        box-shadow: var(--shadow-xl);
        transform: translateY(-2px);
    }

    .modern-card-majoration .form-label {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.95rem;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .form-label-required {
        color: var(--danger-color);
        font-weight: 700;
    }

    .modern-card-majoration input.form-control {
        border-radius: 10px;
        border: 2px solid var(--border-color);
        background: var(--bg-lighter);
        font-size: 1rem;
        box-shadow: none;
        transition: var(--transition);
        padding: 0.75rem 1rem;
        color: var(--text-primary);
        font-weight: 500;
    }

    .modern-card-majoration input.form-control::placeholder {
        color: var(--text-secondary);
        opacity: 0.7;
    }

    .modern-card-majoration input.form-control:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 3px rgba(88, 184, 229, 0.1);
        background: #ffffff;
    }

    .modern-card-majoration input.form-control:hover {
        border-color: var(--secondary-color);
    }

    .form-error {
        color: var(--danger-color);
        font-size: 0.85rem;
        font-weight: 500;
        margin-top: 0.35rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .form-section {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        align-items: flex-end;
    }
    .form-row > .col-12.col-md-7, .form-row > .col-12.col-md-5 {
        flex: 1 1 0;
        min-width: 250px;
        max-width: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
    }
    /* Hauteur du select2 alignée à l'input */
    .select2-container--default .select2-selection--multiple {
        min-height: 48px;
        padding-top: 6px;
        padding-bottom: 6px;
        border-radius: 10px;
        border: 2px solid var(--border-color);
        background: var(--bg-lighter);
        font-size: 1rem;
        transition: var(--transition);
    }
    .select2-container--default .select2-selection--multiple:focus,
    .select2-container--default .select2-selection--multiple.select2-selection--focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 3px rgba(88, 184, 229, 0.1);
        background: #fff;
    }
    .select2-container--default .select2-selection--multiple .select2-search__field {
        min-height: 32px;
        font-size: 1rem;
    }
    /* Pour que le select2 prenne toute la largeur */
    .select2-container {
        width: 100% !important;
    }

    .nb-prise-grid {
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
        margin-bottom: 0.5rem;
    }

    .nb-prise-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: var(--bg-lighter);
        border-radius: 8px;
        padding: 0.6rem 0.8rem;
        box-shadow: var(--shadow-sm);
    }

    .nb-prise-label {
        font-weight: 600;
        color: var(--primary-color);
        flex: 1;
        font-size: 1rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .nb-prise-fields {
        display: flex;
        gap: 0.6rem;
        align-items: flex-end;
        flex-wrap: wrap;
    }

    .nb-prise-field {
        display: flex;
        flex-direction: column;
        min-width: 140px;
    }

    .nb-prise-field-label {
        font-size: 0.78rem;
        color: var(--text-secondary);
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .nb-prise-input {
        width: 140px;
        margin-left: 0;
        font-size: 0.95rem;
        text-align: center;
        padding: 0.55rem 0.65rem !important;
    }

    .modern-result-majoration {
        display: block;
        width: 100%;
        font-size: 1.1rem;
        font-weight: 600;
        color: #ffffff;
        background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
        border-radius: 10px;
        padding: 1rem 1.25rem;
        margin-top: 0.5rem;
        letter-spacing: 0.02em;
        box-shadow: var(--shadow-md);
        border: 1px solid rgba(239, 68, 68, 0.3);
        transition: var(--transition);
        animation: slideInUp 0.4s ease-out;
    }

    .modern-result-majoration:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-2px);
    }

    .result-value {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.25rem;
    }

    .result-currency {
        font-size: 1rem;
        opacity: 0.9;
    }

    #boutons {
        display: none;
    }

    #boutons.show {
        display: block;
        animation: slideInUp 0.4s ease-out;
    }

    @media (max-width: 768px) {
        .modern-breadcrumb-majoration {
            font-size: 0.85rem;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
        }

        .modern-card-majoration {
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-row {
            flex-direction: column;
        }

        .nb-prise-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .nb-prise-fields {
            width: 100%;
        }

        .nb-prise-field,
        .nb-prise-input {
            width: 100%;
            min-width: 0;
            text-align: left;
        }
    }

    @media (max-width: 480px) {
        .modern-breadcrumb-majoration {
            font-size: 0.75rem;
            padding: 0.75rem 1rem;
            gap: 0.25rem;
        }

        .modern-card-majoration {
            padding: 1rem;
            border-radius: 12px;
        }

        .modern-card-majoration .form-label {
            font-size: 0.85rem;
        }

        .modern-result-majoration {
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
        }
    }
</style>
<div class="container-xxl grow container-p-y">
    <div class="modern-breadcrumb-majoration">
        <a onclick="appelle_page('accueil')" title="Retourner à l'accueil">
            <i class="menu-icon tf-icons ti ti-home"></i> Accueil
        </a>
        <span class="breadcrumb-separator">/</span>
        <a onclick="appelle_page('parametrages_divers')" title="Aller aux paramétrages">
            <i class="menu-icon tf-icons ti ti-adjustments"></i> <strong>Paramétrages divers</strong>
        </a>
        <span class="breadcrumb-separator">/</span>
        <span title="Page actuelle">
            <i class="menu-icon tf-icons ti ti-calculator"></i> <strong>{{@$bandeau}}</strong>
        </span>
    </div>

    <div class="col-12">
        <div class="modern-card-majoration">
            <div class="card-body">
                <form onsubmit="event.preventDefault(); return false;" aria-label="Formulaire de calcul de majoration">
                    <div class="form-section">
                        <div class="form-row">
                            <div class="col-12 col-md-7">
                                <label for="medicaments" class="form-label">
                                    <i class="menu-icon tf-icons ti ti-pill"></i>
                                    Sélectionner les médicaments
                                    <span class="form-label-required">*</span>
                                </label>
                                <select id="medicaments" class="form-control" multiple style="width:100%"></select>
                                <small style="color:#888;font-size:0.92em;">Saisir au moins 2 caractères pour rechercher un médicament</small>
                                <small id="erreur_medicaments" class="form-error" style="display:none;">
                                    <i class="menu-icon tf-icons ti ti-alert-circle"></i>
                                    <span></span>
                                </small>
                                <div class="mt-2" id="total_medicaments" style="font-weight:600;color:var(--primary-color);display:none;"></div>
                            </div>
                            <div class="col-12 col-md-5" id="nb_prise_container"></div>
                            <div class="col-12 col-md-5">
                                <label for="taux" class="form-label">
                                    <i class="menu-icon tf-icons ti ti-percentage"></i>
                                    Taux de majoration (%)
                                    <span class="form-label-required">*</span>
                                </label>
                                <input
                                    oninput="calcul_majoration();"
                                    class="form-control"
                                    type="number"
                                    id="taux"
                                    placeholder="Saisir le taux (ex: 10)"
                                    autocomplete="off"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    aria-label="Taux de majoration"
                                    aria-required="true">
                                <small id="erreur_taux" class="form-error" style="display:none;">
                                    <i class="menu-icon tf-icons ti ti-alert-circle"></i>
                                    <span></span>
                                </small>
                            </div>
                        </div>

                        <div class="form-row" id="boutons">
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="menu-icon tf-icons ti ti-calculator"></i>
                                    Résultat du calcul
                                </label>
                                <span id="resultat_calcul" class="modern-result-majoration" role="status" aria-live="polite"></span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>

    // Initialisation du select2 AJAX pour médicaments
    $(document).ready(function() {
        $('#medicaments').select2({
            placeholder: 'Rechercher un médicament...',
            minimumInputLength: 2,
            ajax: {
                url: '/sogemadsante/ajax/recherche-medicaments',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;
                    return {
                        results: data.items,
                        pagination: { more: data.more }
                    };
                },
                cache: true
            },
            templateResult: function (item) {
                if (item.loading) return item.text;
                return '<span>' + item.libelle + ' <span style="color:#2563eb;font-weight:600;">' + item.pu.toLocaleString('fr-FR') + ' F</span></span>';
            },
            templateSelection: function (item) {
                return item.libelle || item.text;
            },
            escapeMarkup: function (m) { return m; }
        });
        $('#medicaments').on('change', calcul_majoration);
    });

    function calcul_majoration() {
        function safeSelector(id) {
            return id.replace(/([:.\[\],/])/g, "\\$1");
        }

        function normalizeNumber(value) {
            return parseFloat(String(value).replace(',', '.'));
        }

        var selected = $('#medicaments').select2('data');
        var taux = $("#taux").val();
        var erreur = false;

        // Réinitialise les messages
        $("#erreur_medicaments").hide().find('span').text("");
        $("#erreur_taux").hide().find('span').text("");

        // Générer les champs seulement si la sélection a changé (évite la perte de focus pendant la saisie)
        var selectionSignature = selected.map(function(item){ return item.id; }).join('|');
        var currentSignature = $("#nb_prise_container").data('selection-signature') || '';
        if(selectionSignature !== currentSignature) {
            var nbPriseHtml = '';
            if(selected.length > 0) {
                nbPriseHtml += '<label class="form-label" style="margin-bottom:0.7rem"><i class="menu-icon tf-icons ti ti-adjustments"></i> Paramètres par médicament <span class="form-label-required">*</span></label>';
                nbPriseHtml += '<div class="nb-prise-grid">';
                selected.forEach(function(item){
                    var id = 'nb_prise_' + item.id;
                    var prixId = 'prix_medicament_' + item.id;
                    var libelle = item.libelle || item.text;
                    var safeId = safeSelector(id);
                    var safePrixId = safeSelector(prixId);
                    var value = $("#"+safeId).val() || 1;
                    var valeurPrix = $("#"+safePrixId).val();
                    if(valeurPrix === undefined || valeurPrix === '') {
                        var prixParDefaut = normalizeNumber(item.pu);
                        valeurPrix = isNaN(prixParDefaut) ? '' : prixParDefaut;
                    }
                    nbPriseHtml += '<div class="nb-prise-row">';
                    nbPriseHtml += '<span class="nb-prise-label">'+libelle+'</span>';
                    nbPriseHtml += '<div class="nb-prise-fields">';
                    nbPriseHtml += '<div class="nb-prise-field">';
                    nbPriseHtml += '<span class="nb-prise-field-label">Nombre de prises</span>';
                    nbPriseHtml += '<input type="number" min="1" step="1" value="'+value+'" id="'+id+'" class="form-control nb-prise-input" oninput="calcul_majoration();">';
                    nbPriseHtml += '</div>';
                    nbPriseHtml += '<div class="nb-prise-field">';
                    nbPriseHtml += '<span class="nb-prise-field-label">Prix unitaire (F.CFA)</span>';
                    nbPriseHtml += '<input type="number" min="0" step="0.01" value="'+valeurPrix+'" id="'+prixId+'" class="form-control nb-prise-input" oninput="calcul_majoration();">';
                    nbPriseHtml += '</div>';
                    nbPriseHtml += '</div>';
                    nbPriseHtml += '</div>';
                });
                nbPriseHtml += '</div>';
            }
            $("#nb_prise_container").html(nbPriseHtml);
            $("#nb_prise_container").data('selection-signature', selectionSignature);
        }

        // Calcul du total
        var total = 0;
        var nbPriseValide = true;
        var prixValide = true;
        selected.forEach(function(item){
            var prix = normalizeNumber(item.pu);
            var id = 'nb_prise_' + item.id;
            var prixId = 'prix_medicament_' + item.id;
            var safeId = safeSelector(id);
            var safePrixId = safeSelector(prixId);
            var nb_prise = $("#"+safeId).val();
            var prix_saisi = $("#"+safePrixId).val();

            if(prix_saisi !== undefined && prix_saisi !== '') {
                prix = normalizeNumber(prix_saisi);
            }

            if(nb_prise === undefined || nb_prise === '' || isNaN(nb_prise) || Number(nb_prise) < 1) nbPriseValide = false;
            if(prix_saisi === undefined || prix_saisi === '' || isNaN(prix) || Number(prix) <= 0) prixValide = false;
            if(!isNaN(prix) && Number(prix) > 0 && nbPriseValide) total += prix * Number(nb_prise);
        });
        if(selected.length === 0) {
            $("#erreur_medicaments").show().find('span').text("Veuillez sélectionner au moins un médicament.");
            erreur = true;
        }
        if(!nbPriseValide) {
            $("#erreur_medicaments").show().find('span').text("Veuillez saisir un nombre de prises valide (minimum 1) pour chaque médicament.");
            erreur = true;
        }
        if(!prixValide) {
            $("#erreur_medicaments").show().find('span').text("Veuillez saisir un prix unitaire strictement positif pour chaque médicament.");
            erreur = true;
        }
        if(total > 0) {
            var detail = selected.map(function(item){
                var id = 'nb_prise_' + item.id;
                var prixId = 'prix_medicament_' + item.id;
                var safeId = safeSelector(id);
                var safePrixId = safeSelector(prixId);
                var nb_prise = $("#"+safeId).val();
                var prix_saisi = normalizeNumber($("#"+safePrixId).val());
                var libelle = item.libelle || item.text;
                var prixFormate = isNaN(prix_saisi) ? '-' : prix_saisi.toLocaleString('fr-FR');
                return libelle+" ("+nb_prise+" prises, "+prixFormate+" F)";
            }).join(', ');
            $('#total_medicaments').show().text('Total médicaments sélectionnés : ' + total.toLocaleString('fr-FR') + ' F.CFA ['+detail+']');
        } else {
            $('#total_medicaments').hide();
        }

        // Validation taux
        if(taux === '' || isNaN(taux) || Number(taux) <= 0) {
            $("#erreur_taux").show().find('span').text("Veuillez saisir un taux strictement positif.");
            erreur = true;
        } else if(Number(taux) > 100) {
            $("#erreur_taux").show().find('span').text("Le taux ne peut pas dépasser 100%.");
            erreur = true;
        }

        if(!erreur) {
            // var mt_majoration = total * Number(taux) / 100;
            var mt_majoration = total * Number(taux) / 100 * 2 / 3;
            var mt_majoration_arrondi = Math.round(mt_majoration * 100) / 100;
            var montantFormate = mt_majoration_arrondi.toLocaleString('fr-FR');

            $("#boutons").addClass('show');
            $("#resultat_calcul").html(
                '<span class="result-value">' +
                    '<i class="menu-icon tf-icons ti ti-coin"></i>' +
                    '<span>' + montantFormate + '</span>' +
                    '<span class="result-currency">F.CFA</span>' +
                '</span>'
            );
        } else {
            $("#boutons").removeClass('show');
            $("#resultat_calcul").html('');
        }
    }

    // Permettre le calcul avec la touche Entrée
    $("#taux").on('keypress', function(e) {
        if(e.which == 13) {
            calcul_majoration();
            return false;
        }
    });

    // Charger select2 si pas déjà inclus
    if (typeof $.fn.select2 === 'undefined') {
        var link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css';
        document.head.appendChild(link);
        var script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
        document.body.appendChild(script);
    }
</script>
