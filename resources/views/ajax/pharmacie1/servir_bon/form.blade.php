
<style>
    .modern-alert {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        border-radius: 16px;
        padding: 1.5em 2em;
        box-shadow: 0 8px 30px rgba(255, 107, 107, 0.25);
        border: none;
        margin-bottom: 2em;
        position: relative;
        overflow: hidden;
    }
    .modern-alert::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #fff 0%, rgba(255,255,255,0.6) 100%);
    }
    .alert-title {
        color: white;
        font-size: 1.1em;
        font-weight: 700;
        margin-bottom: 0.8em;
        display: flex;
        align-items: center;
        gap: 0.5em;
    }
    .alert-content {
        color: white;
        font-size: 1em;
        line-height: 1.6;
        background: rgba(255, 255, 255, 0.1);
        padding: 1em 1.5em;
        border-radius: 10px;
        backdrop-filter: blur(10px);
    }
    .modern-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        border: 2px solid rgba(91, 204, 246, 0.2);
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .modern-card:hover {
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }
    .modern-card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 1.5em 2em;
        border-bottom: none;
    }
    .modern-card-title {
        color: white;
        font-size: 1.3em;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.6em;
    }
    .form-group-modern {
        margin-bottom: 1.5em;
    }
    .form-label-modern {
        font-size: 0.95em;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.6em;
        display: flex;
        align-items: center;
        gap: 0.4em;
    }
    .form-label-modern i {
        color: #667eea;
        font-size: 1.1em;
    }
    .form-control-modern {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.85em 1.2em;
        font-size: 1em;
        transition: all 0.3s ease;
        background: #f8fafc;
    }
    .form-control-modern:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        background: white;
        outline: none;
    }
    .btn-modern {
        padding: 0.85em 2em;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95em;
        border: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        display: inline-flex;
        align-items: center;
        gap: 0.5em;
    }
    .btn-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }
    .btn-modern:active {
        transform: translateY(0);
    }
    .btn-success-modern {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }
    .btn-success-modern:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
    }
    .breadcrumb-modern {
        font-size: 1.1em;
        color: #64748b;
        margin-bottom: 1.5em;
    }
    .breadcrumb-modern a {
        color: #667eea;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .breadcrumb-modern a:hover {
        color: #764ba2;
    }
    .breadcrumb-modern i {
        font-size: 1.2em;
        vertical-align: middle;
        margin-right: 0.3em;
    }
    .input-highlight {
        color: #dc2626 !important;
        text-align: center;
        font-weight: 700 !important;
        font-size: 1.1em !important;
    }
    .select2-modern .select2-container--default .select2-selection--single {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        height: 44px;
        padding: 0.65em 1em;
        background: #f8fafc;
        font-size: 1em;
        width: 100% !important;
        min-width: 180px;
        box-sizing: border-box;
        display: flex;
        align-items: center;
    }
    /*.select2-dropdown {*/
    /*    z-index: 99999;*/
    /*}*/
    /*.select2-container {*/
    /*    z-index: 99999;*/
    /*}*/
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <!--<div class="modern-alert">-->
    <!--    <div class="alert-title">-->
    <!--        <i class="ti ti-alert-triangle" style="font-size: 1.3em;"></i>-->
    <!--        <span>NOTE RELATIVE AUX CODES AFFECTIONS COMPORTANT LA MENTION "à preciser"</span>-->
    <!--    </div>-->
    <!--    <div class="alert-content">-->
    <!--        <marquee onmouseover="this.stop();" onmouseout="this.start();">-->
    <!--            ⚠️ Seul le code d'affection suffit pour servir le bon. Ne pas exiger la mention "à preciser".-->
    <!--        </marquee>-->
    <!--    </div>-->
    <!--</div>-->
    <div class="breadcrumb-modern">
        <a onclick="appelle_page('accueil')" style="cursor: pointer;">
            <i class="ti ti-home"></i> Accueil
        </a>
        <span style="margin: 0 0.5em;">/</span>
        <i class='ti ti-shopping-cart'></i> {{@$bandeau}}
    </div>

    <div class="col-12">
        <div class="modern-card">
            <div class="modern-card-header">
                <h3 class="modern-card-title">
                    <i class="ti ti-file-search"></i>
                    Vérification du bon de prescription
                </h3>
            </div>
            <div class="card-body" style="padding: 2.5em;">
                <div class="row">
                    <div class="form-group-modern col-md-6">
                        <label for="numbon" class="form-label-modern">
                            <i class="ti ti-barcode"></i>
                            <strong>Numéro du bon *</strong>
                        </label>
                        <input class="form-control form-control-modern input-highlight" type="text" value="" id="numbon" placeholder="Saisissez le numéro du bon">
                                <b>⚠️ Seul le code d'affection suffit pour servir le bon. Ne pas exiger la mention "à preciser</b>
                    </div>


                    <div id="div_matricule" class="form-group-modern col-md-6">
                        <label for="matriculeSaisi" class="form-label-modern">
                            <i class="ti ti-user-check"></i>
                            <strong>Matricule du malade</strong>
                        </label>
                        <input class="form-control form-control-modern" type="text" value="" id="matriculeSaisi" placeholder="Saisir le matricule du malade">
                    </div>

                    <div id="div_codpresta" class="form-group-modern col-md-6">
                        <label for="codePrestaSaisi" class="form-label-modern">
                            <i class="ti ti-building-hospital"></i>
                            <strong>Centre de santé</strong>
                        </label>
                        <select id="codePrestaSaisi" class="select2 select2-modern form-control-modern" data-allow-clear="true">
                            <option value="">Cliquez ici pour rechercher un centre</option>
                            @foreach($donnees_presta as $value)
                                <option value="{{$value->codpresta}}">{{$value->nompresta}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group-modern col-md-6">
                        <label class="form-label-modern" style="visibility: hidden;">
                            <strong>Action</strong>
                        </label>
                        <div id="boutons" style="width: 50%;">
                            <button type="button" onclick="verification_bon_pharmacie();" class="btn btn-modern btn-success-modern w-100">
                                <i class='ti ti-search'></i> Vérifier le bon
                            </button>
                        </div>

                        <div id="boutons_2" style="width: 100%; display: none;">
                            <button type="button" onclick="verification_bon_manuel();" class="btn btn-modern btn-success-modern w-100">
                                <i class='ti ti-search'></i> Vérifier le bon
                            </button>
                        </div>

                    </div>

                    <input type="hidden" id="codeTypeBon" class="form-control" value="" disabled>
                    <input type="hidden" id="rattrapageDeBon" class="form-control" value="{{ $rattrapageDeBon }}" disabled>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="div_retour" class="col-12" style="margin-top: 2em;"></div>


<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $('#numbon').focus();
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
    $('#div_confort').hide();
    $('#boutons_2').hide();

    // Configuration du select2 pour sortir du div parent
    $(document).ready(function(){
        $('#codePrestaSaisi').select2({
            allowClear: true,
            dropdownAutoWidth: false,
            dropdownParent: $('body'),
            width: 'resolve'
        });

        // // Ajout du 'P' à la fin du numéro de bon lors du blur
        // $('#numbon').on('blur', function() {
        //     var texte = $(this).val();
        //     if (texte !== '' && !texte.endsWith('P')) {
        //         $(this).val(texte.toUpperCase() + 'P');
        //     } else {
        //         $(this).val(texte.toUpperCase());
        //     }
        // });
    });
</script>

<script>
    // Wills
    $(document).ready(function(){
        $('#matriculeSaisi').on('input', function() {
            var texte = $(this).val();
            $(this).val(texte.toUpperCase());
        });

        // Permettre la saisie en minuscules dans le champ numéro de bon
        $('#numbon').on('input', function() {
            // Permettre la saisie de lettres (majuscules et minuscules) et de chiffres
            var texte = $(this).val();
            // Filtrer pour ne garder que les lettres et chiffres
            var texteFiltre = texte.replace(/[^a-zA-Z0-9]/g, '');
            $(this).val(texteFiltre);
        });

        // Convertir en majuscules avant l'envoi du formulaire
        $('#numbon').on('blur', function() {
            var texte = $(this).val();
            $(this).val(texte.toUpperCase());
        });

        // Convertir en majuscules avant la vérification du bon
        $('#numbon').on('change', function() {
            var texte = $(this).val();
            $(this).val(texte.toUpperCase());
        });
    });
</script>
