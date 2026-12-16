@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6 mb-4">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <span class="text-muted fw-light">
                <a onclick="appelle_page('parametrages_divers')" style="cursor: pointer; color: #2f1c9c;">
                    <strong>Paramétrages divers</strong>
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-microscope'></i> Création d'un nouvel examen
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="mb-3"></div>
                <div class="mb-3 row">
                    <div style="border-bottom: 1px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                        <div class="row">
                            <div class="mb-1"></div>
                            <div class="col-md-6">
                                <label for="denomination_examen" style="font-size: 12pt;" class="form-label"><strong>Libellé de l'examen * :</strong></label>
                                <input autocomplete="off" class="form-control" type="text" id="denomination_examen" placeholder="Ex: Hémogramme, Échographie abdominale...">
                            </div>
                            <div class="col-md-3">
                                <label for="codfamexam" style="font-size: 12pt;" class="form-label"><strong>Famille * :</strong></label>
                                <select id="codfamexam" class="select2 form-select form-select-lg">
                                    <option value="">Sélectionnez</option>
                                    <option value="B">Biologie (B)</option>
                                    <option value="Y">Imagerie (Y)</option>
                                    <option value="Z">Imagerie (Z)</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="codgaran_examen" style="font-size: 12pt;" class="form-label"><strong>Type de garantie * :</strong></label>
                                <select id="codgaran_examen" class="select2 form-select form-select-lg">
                                    <option value="">Chargement des garanties...</option>
                                </select>
                            </div>
                            <div class="mb-1"></div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <label for="numexam" style="font-size: 12pt;" class="form-label"><strong>Code examen * :</strong></label>
                                <div class="input-group">
                                    <input autocomplete="off" class="form-control" type="text" id="numexam" placeholder="Ex: B001, ZE, YUS...">
                                    <button type="button" class="btn btn-outline-primary" id="btnGenererCodeExamen">
                                        <i class="ti ti-wand"></i> Générer
                                    </button>
                                </div>
                                <small class="form-text text-muted">Généré à partir du libellé et de la famille</small>
                            </div>
                            <div class="col-md-4">
                                <label for="codgaran_exam" style="font-size: 12pt;" class="form-label"><strong>Garantie liée * :</strong></label>
                                <select id="codgaran_exam" class="select2 form-select form-select-lg">
                                    <option value="">Rechercher une garantie...</option>
                                </select>
                                <small class="form-text text-muted">Tapez pour rechercher une garantie</small>
                            </div>
                            <div class="col-md-4">
                                <label for="cot" style="font-size: 12pt;" class="form-label"><strong>Cotation (B/Z) :</strong></label>
                                <input autocomplete="off" class="form-control" type="number" id="cot" placeholder="0" min="0" step="0.01">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <label for="codgaran_affichage" style="font-size: 12pt;" class="form-label"><strong>Code garantie :</strong></label>
                                <input autocomplete="off" class="form-control" type="text" id="codgaran_affichage" readonly placeholder="Code garantie sélectionnée">
                                <small class="form-text text-muted">Code garantie qui sera enregistré</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-3"></div>
                <div class="btn_afficher" id="div_btn_recherche" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                    <br>
                    <center>
                        <button onclick="creer_examen();" type="button" class="btn btn-info waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            Créer l'examen <i class="ti ti-check me-1"></i>
                        </button>
                        <button onclick="appelle_page('parametrages_divers');" type="button" class="btn btn-youtube waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            Annuler
                            <i class="ti ti-x  me-1"></i>
                        </button>
                    </center>
                    <br>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_creer_examen" value="{{('creer_examen')}}">

<script>
    $(document).ready(function() {
        // Charger les types de garanties pour le select "Type de garantie"
        $.ajax({
            url: '{{ route("recharger_types_garantie") }}',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(html){
                $('#codgaran_examen').html(html);
                // Transformer les options pour afficher libgaran et utiliser codgaran comme valeur
                $('#codgaran_examen option').each(function(){
                    const txt = $(this).text();
                    const parts = txt.split(' - ');
                    if (parts.length > 1) {
                        // Garder codtypgar comme valeur, afficher libtypgar
                        $(this).text(parts[1]); // libtypgar
                        $(this).val(parts[0]); // codtypgar
                    }
                });
            },
            error: function(){
                $('#codgaran_examen').html('<option value="">Erreur de chargement</option>');
            }
        });

        // Initialiser Select2 pour le select des garanties
        $('#codgaran_exam').select2({
            placeholder: 'Rechercher une garantie...',
            allowClear: true,
            width: '100%',
            language: 'fr'
        });

        // Charger les garanties pour le select "Garantie liée"
        $.ajax({
            url: '{{ route("get_garanties_list") }}',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                if (response.success) {
                    let options = '<option value="">Rechercher une garantie...</option>';
                    response.garanties.forEach(function(garantie) {
                        options += '<option value="' + garantie.codgaran + '">' + garantie.libgaran + ' (' + garantie.codgaran + ')</option>';
                    });
                    $('#codgaran_exam').html(options);
                    // Rafraîchir Select2 après le chargement des options
                    $('#codgaran_exam').trigger('change');

                    // Ajouter un événement pour mettre à jour l'affichage du codgaran
                    $('#codgaran_exam').off('change.codgaran').on('change.codgaran', function() {
                        const selectedValue = $(this).val();
                        $('#codgaran_affichage').val(selectedValue || '');
                    });
                } else {
                    $('#codgaran_exam').html('<option value="">Erreur de chargement</option>');
                }
            },
            error: function(){
                $('#codgaran_exam').html('<option value="">Erreur de chargement</option>');
            }
        });
    });

    // Examen: génération et enregistrement
    function genererCodeExamenAutoParam() {
    const libelle = ($('#denomination_examen').val() || '').trim();
    const famille = $('#codfamexam').val();
    if (!libelle || !famille) return;

    const prefix = famille.toUpperCase();
    let suffix = '';
    const lib = libelle.toLowerCase();
    const mapMots = {
        b: ['hemogramme', 'glycemie', 'uree', 'bilan', 'sang', 'urine'],
        y: ['echo', 'echographie', 'irm', 'scanner', 'tdm', 'radio'],
        z: ['echo', 'echographie', 'irm', 'scanner', 'tdm', 'radio']
    };

    const liste = mapMots[prefix.toLowerCase()] || [];
    for (const mot of liste) {
        if (lib.includes(mot)) {
            suffix = mot.substring(0, 2).toUpperCase();
            break;
        }
    }

    if (!suffix) {
        const mots = libelle.split(' ').filter(m => m.length > 0);
        suffix = (mots.length === 1
            ? mots[0].substring(0, 2)
            : mots.map(m => m[0]).join('').substring(0, 2)
        ).toUpperCase();
    }

    // Génération d'un identifiant unique : 2 chiffres + 1 lettre
    const chiffres = Math.floor(Math.random() * 90 + 10); // 10–99
    const lettres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    const lettre = lettres[Math.floor(Math.random() * lettres.length)];
    const uniqueSuffix = chiffres + lettre;

    $('#numexam').val(prefix + suffix + uniqueSuffix);

    if (prefix === 'B') $('#codgaran_examen').val('B');
    else $('#codgaran_examen').val('Z');
}
    $(document).on('input', '#denomination_examen', function(){ if (!$('#numexam').val()) setTimeout(genererCodeExamenAutoParam, 400); });
    $(document).on('change', '#codfamexam', function(){ if (!$('#numexam').val()) genererCodeExamenAutoParam(); });
    $(document).on('click', '#btnGenererCodeExamen', genererCodeExamenAutoParam);

    function creer_examen(){
        const Toast = Swal.mixin({ toast:true, position:'center-center', showConfirmButton:true, timer:12000, timerProgressBar:true });
        const payload = {
            numexam: $('#numexam').val().trim(),
            denomination: $('#denomination_examen').val().trim(),
            codfamexam: $('#codfamexam').val(),
            codgaran: $('#codgaran_affichage').val().trim(),
            codgaran_exam: $('#codgaran_exam').val(),
            cot: $('#cot').val() || 0
        };

        // Récupérer le codtypgar depuis le select "Type de garantie"
        const typeGarantieOption = $('#codgaran_examen option:selected');
        if (typeGarantieOption.length > 0) {
            payload.codtypgar = typeGarantieOption.val(); // codtypgar
        }

        if (!payload.numexam || !payload.denomination || !payload.codfamexam || !payload.codtypgar || !payload.codgaran) {
            Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>Veuillez remplir tous les champs obligatoires.</font>" });
            return;
        }

        $.ajax({
            url: '{{ route("creer_examen") }}',
            type: 'POST',
            data: payload,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                if (response.success) {
                    Toast.fire({ icon:'success', title:"<font style='font-size:10pt;color:#073460'>Examen créé avec succès !</font>" });
                    // Rediriger vers la page des paramétrages divers
                    setTimeout(function() {
                        appelle_page('parametrages_divers');
                    }, 1500);
                } else {
                    Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>" + (response.message || 'Erreur lors de la création de l\'examen.') + "</font>" });
                }
            },
            error: function(){
                Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>Erreur serveur, veuillez réessayer.</font>" });
            }
        });
    }
</script>
@endsection
