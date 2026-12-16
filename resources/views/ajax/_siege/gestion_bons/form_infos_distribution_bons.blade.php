<style>
    .bons-grid {
        display: grid;
        grid-template-columns: repeat({{ count($type_bons ?? []) }}, 1fr);
        gap: 0;
        border: 1.5px solid #5bccf6;
        border-radius: 8px 8px 0 0;
        margin-bottom: 0;
        overflow: hidden;
        background: #fff;
        min-height: 48px;
    }
    .bons-grid-header {
        grid-column: 1 / span {{ count($type_bons ?? []) }};
        background: #fff;
        color: #3586ff;
        font-weight: 700;
        font-size: 1.05rem;
        padding: 6px 0 2px 8px;
        text-align: left;
        border-bottom: 1.5px solid #5bccf6;
        min-height: 36px;
        display: flex;
        align-items: center;
    }
    .bons-grid-value, .bons-grid-label {
        text-align: center;
        border-right: 1px solid #5bccf6;
        padding: 4px 0 2px 0;
        background: #f8fbfd;
        min-height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .bons-grid-value:last-child, .bons-grid-label:last-child {
        border-right: none;
    }
    .bons-grid-value {
        font-weight: bold;
        color: #e53935;
        font-size: 1.15rem;
    }
    .bons-grid-label {
        font-size: 0.98rem;
        color: #222;
        font-weight: 500;
        background: #f8fbfd;
        border-bottom: 1.5px solid #5bccf6;
    }
    .bons-grid-type {
        background: #fff;
        font-weight: 500;
        font-size: 0.97rem;
        padding: 2px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-right: 1px solid #5bccf6;
        min-height: 38px;
    }
    .bons-grid-type:last-child {
        border-right: none;
    }
    .bons-grid-date {
        background: #fff;
        font-size: 0.97rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        border-top: 1.5px solid #5bccf6;
        border-right: 1px solid #5bccf6;
        padding: 0 2px;
        min-height: 38px;
    }
    .bons-grid-date:last-child {
        border-right: none;
    }
    .bons-grid-type.is-disabled {
        opacity: 0.45;
    }
    .bons-form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 18px;
        align-items: center;
    }
    .bons-form-row label {
        min-width: 120px;
        font-size: 1rem;
        font-weight: 600;
        color: #3586ff;
    }
    .bons-form-row input[type="text"],
    .bons-form-row input[type="date"] {
        font-size: 1.1rem;
        font-weight: bold;
        border-radius: 8px;
        border: 1px solid #e0e7ef;
        padding: 8px 14px;
        /*min-width: 180px;*/
    }
    .bons-form-row input[disabled] {
        background: #f8fbfd;
        color: #e53935;
    }
</style>
<div class="card mb-4" id="infos_distribution_bon" style="border: 2px solid #5bccf6; width:100%; border-radius:8px;">
    <div class="card-body">
        <!-- Stocks grid -->
        <div class="bons-grid-header">Vous avez actuellement en stocks</div>
        <div class="bons-grid">
            @foreach(($type_bons ?? []) as $tb)
                <?php $cod = trim($tb->CODTYPBON); ?>
                <div class="bons-grid-value">
                    <input type="text" id="infos_{{ $cod }}" value="{{ $stocks[$cod] ?? 0 }}" class="form-control" disabled style="background:transparent; border:none; color:#e53935; font-weight:bold; font-size:1.08rem; text-align:center; box-shadow:none; padding:0; height:28px; min-width:60px; max-width:90px; margin:0 auto;"/>
                </div>
            @endforeach
        </div>
        <div class="bons-grid">
            @foreach(($type_bons ?? []) as $tb)
                <?php $lib = trim($tb->LIBTYPBON); ?>
                <div class="bons-grid-label">Bons {{ strtolower($lib) }}.</div>
            @endforeach
        </div>
        <!-- Choix type de bon + date -->
        <div class="bons-grid" style="border-top:none;">
            @foreach(($type_bons ?? []) as $tb)
                <?php $cod = trim($tb->CODTYPBON); $lib = trim($tb->LIBTYPBON); ?>
                <div class="bons-grid-type">
                    <label for="codtypbon_{{ $cod }}" class="switch" style="margin-bottom:0; min-width:0;">
                        <input type="radio" class="switch-input choix_type_bon" name="choix_type_bon" id="codtypbon_{{ $cod }}" value="{{ $cod }}" data-libelle="{{ strtolower($lib) }}" data-code="{{ $cod }}">
                        <span class="switch-toggle-slider">
                            <span class="switch-on"></span>
                            <span class="switch-off"></span>
                        </span>
                        <!--<span class="switch-label" style="font-size:0.97rem;">{{ $lib }}</span>-->
                    </label>
                </div>
            @endforeach
        </div>
        <div class="bons-grid" style="border-top:none;">
            @php $nb = count($type_bons ?? []); @endphp
            @if($nb > 1)
                @for($i=0; $i<$nb-2; $i++)
                    <div class="bons-grid-date"></div>
                @endfor
                <div class="bons-grid-date" style="grid-column: {{ $nb-1 }} / span 1; justify-content:flex-end; font-weight:600; padding-right:6px;">Date de remise</div>
                <div class="bons-grid-date"><input type="date" name="dateremise" id="dateremise" value="{{ date('Y-m-d') }}" class="form-control" style="min-width:90px; max-width:120px; height:28px; font-size:0.97rem; padding:2px 6px;"/></div>
            @elseif($nb == 1)
                <div class="bons-grid-date" style="justify-content:flex-end; font-weight:600;">Date de remise</div>
                <div class="bons-grid-date"><input type="date" name="dateremise" id="dateremise" value="{{ date('Y-m-d') }}" class="form-control" style="min-width:120px;"/></div>
            @endif
        </div>
        <!-- Formulaire infos bénéficiaire -->
        <div class="bons-form-row" style="margin-top:18px;">
            <label for="nomporteur">Nom et prénoms</label>
            <input type="text" name="nomporteur" id="nomporteur" value="{{ $data_5 ?? '' }}" class="form-control" autocomplete="off" style="color:black; font-weight:bold; font-size:20px; text-align:left; flex:1; min-width:250px;" />
        </div>
        <div class="bons-form-row">
            <label for="pliasse">Premier N° de liasse</label>
            <input type="text"  name="pliasse" value="" id="pliasse" class="form-control" maxlength="7" onkeypress="return activate_number(event);" autocomplete="off" style="color:red; font-weight:bold; font-size:20px; text-align:center;" />
            <label for="qte">Quantité de bon</label>
            <input type="text" name="qte" value="0" id="qte" class="form-control" onkeypress="return activate_number(event);"  autocomplete="off" style="color:red; font-weight:bold; font-size:20px; text-align:center;" />
            <label for="dliasse">Dernier N° de liasse</label>
            <input type="text" disabled name="dliasse" id="dliasse" value="" class="form-control" maxlength="7" onkeypress="return activate_number(event);" autocomplete="off" style="color:red; font-weight:bold; font-size:20px; text-align:center;" />
        </div>
    </div>
</div>
<div class="card mb-4" id="save_distribution_bon" style="border-bottom: 2px solid #5bccf6; border-top: 2px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px">
    <div class="col-md-12 col-form-label" style="text-align: center;">
        <button onclick="saveDistributionBon();" type="button" class="btn btn-primary waves-effect waves-light">Enrégistrer la sortie <i class="ti ti-file me-1"></i></button>
    </div>
</div>
<input type="hidden" id="police_patient" value="{{ $police_patient ?? '' }}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<div id='retour_save'></div>
<div id='div_retour_save'></div>
<!-- Les styles sont intégrés dans la section grid ci-dessus -->
<script type="text/javascript">
 // calcul du dernier numero de liasse
 $('#qte').on("change paste keyup", function(){
    var qte = $(this).val()*1;
    var pliasse = $('#pliasse').val()*1;
    var dliasse = (qte + pliasse) - 1 ;
    var last = '0000000'+dliasse;
    var  ln = last.length;
    var lm = ln - 7 ;
    var dernier = last.substring(lm);
    $('#dliasse').val(dernier);
});

$('#pliasse').on("change paste keyup", function(){
    var pliasse = $(this).val()*1;
    var qte = $('#qte').val()*1;
    var dliasse = (qte + pliasse) - 1 ;
    var last = '0000000'+dliasse;
    var  ln = last.length;
    var lm = ln - 7 ;
    var dernier = last.substring(lm);
    $('#dliasse').val(dernier);
});


    $('#codtypbon_1').click(function(){

          if($('#codtypbon_1').is(':checked') )
          {
             $('#choix_typebon').val('vert');
          }

    });

    $('#codtypbon_2').click(function(){

          if($('#codtypbon_2').is(':checked') )
          {
             $('#choix_typebon').val('rose');
          }

    });

    $('#codtypbon_3').click(function(){

          if($('#codtypbon_3').is(':checked') )
          {
             $('#choix_typebon').val('sidoux');
          }

    });

    $('#codtypbon_4').click(function(){

          if($('#codtypbon_4').is(':checked') )
          {
             $('#choix_typebon').val('anarad');
          }

    });

    $('#codtypbon_5').click(function(){

          if($('#codtypbon_5').is(':checked') )
          {
             $('#choix_typebon').val('confort');
          }

    });

    function normalizeBonLabel(value) {
        return (value || '')
            .toString()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    }

    function normalizeBonCode(value) {
        var numericCode = parseInt((value || '').toString().trim(), 10);
        return Number.isNaN(numericCode) ? '' : numericCode.toString();
    }

    function normalizeMatricule(value) {
        return (value || '')
            .toString()
            .toUpperCase()
            .replace(/[^A-Z0-9]/g, '')
            .trim();
    }

    function normalizePoliceCode(value) {
        return (value || '')
            .toString()
            .toUpperCase()
            .replace(/[^A-Z0-9]/g, '')
            .trim();
    }

    function isBonAllowedForPrestataire($input) {
        var libelle = normalizeBonLabel($input.data('libelle'));
        var code = normalizeBonCode($input.data('code'));
        var allowedCodes = ['1', '2', '4'];
        var allowedKeywords = ['vert', 'rose', 'radio'];

        if (allowedCodes.indexOf(code) !== -1) {
            return true;
        }

        if (allowedKeywords.some(function(keyword) {
            return libelle.indexOf(keyword) !== -1;
        })) {
            return true;
        }

        return false;
    }

    function startsWithAnyPrefix(value, prefixes) {
        return prefixes.some(function(prefix) {
            return value.indexOf(prefix) === 0;
        });
    }

    function updateChoixTypeBonFromCode(code) {
        var normalizedCode = normalizeBonCode(code);

        switch (normalizedCode) {
            case '1':
                $('#choix_typebon').val('vert');
                break;
            case '2':
                $('#choix_typebon').val('rose');
                break;
            case '3':
                $('#choix_typebon').val('sidoux');
                break;
            case '4':
                $('#choix_typebon').val('anarad');
                break;
            case '5':
                $('#choix_typebon').val('confort');
                break;
            default:
                $('#choix_typebon').val('');
                break;
        }
    }

    function isBonAllowedForAssure($input, matriculeAssure) {
        var code = normalizeBonCode($input.data('code'));
        var matricule = normalizeMatricule(matriculeAssure);
        var policePatient = normalizePoliceCode($('#police_patient').val());
        var roseAllowedPolices = [
            '1270', '1204', '1161', '1273', '1154', '1061',
            '1277', '1173', '1274', '1058', '1227', '1059'
        ];
        var sidouxAllowedPolices = ['1254'];

        // Sécurité d'usage: en mode assuré, on limite globalement aux types 2, 3 et 5.
        if (['2', '3', '5'].indexOf(code) === -1) {
            return false;
        }

        if (policePatient === '') {
            // Fallback transitoire si la police n'est pas fournie: garde la compatibilité prefixe matricule.
            policePatient = matricule.substring(0, 6);
        }

        // Règle métier: si la police est dans la liste rose, seul le bon rose (2) est autorisé.
        if (roseAllowedPolices.indexOf(policePatient) !== -1) {
            return code === '2';
        }

        if (sidouxAllowedPolices.indexOf(policePatient) !== -1) {
            return code === '2' || code === '3';
        }

        if (policePatient === '1262') {
            return code === '5';
        }

        if (policePatient === '1122') {
            return code === '3';
        }


        return true;
    }

    function applyBonTypeRestrictionByDestinataire() {
        var isPrestataire = $('#distribution_prestataire').is(':checked');
        var isAssure = $('#distribution_assure').is(':checked');
        var matriculeAssure = $('#matricule').val();

        $('.choix_type_bon').each(function() {
            var $input = $(this);
            var $container = $input.closest('.bons-grid-type');
            var allowed = true;

            if (isPrestataire) {
                allowed = isBonAllowedForPrestataire($input);
            } else if (isAssure) {
                allowed = isBonAllowedForAssure($input, matriculeAssure);
            }

            $input.prop('disabled', !allowed);
            $container.toggleClass('is-disabled', !allowed);

            if (!allowed && $input.is(':checked')) {
                $input.prop('checked', false);
                $('#choix_typebon').val('');
            }
        });

        var $enabledChoices = $('.choix_type_bon').filter(function() {
            return !$(this).is(':disabled');
        });

        if ($enabledChoices.length === 1) {
            var $onlyChoice = $enabledChoices.first();
            $onlyChoice.prop('checked', true);
            updateChoixTypeBonFromCode($onlyChoice.val());
        }
    }

    applyBonTypeRestrictionByDestinataire();

    $(document)
        .off('change.bonRestriction click.bonRestriction', '#distribution_prestataire, #distribution_assure')
        .on('change.bonRestriction click.bonRestriction', '#distribution_prestataire, #distribution_assure', applyBonTypeRestrictionByDestinataire);

    $(document)
        .off('change.bonRestriction keyup.bonRestriction input.bonRestriction paste.bonRestriction', '#matricule')
        .on('change.bonRestriction keyup.bonRestriction input.bonRestriction paste.bonRestriction', '#matricule', applyBonTypeRestrictionByDestinataire);

    $(document)
        .off('click.bonRestriction', '.choix_type_bon')
        .on('click.bonRestriction', '.choix_type_bon', function(event) {
            applyBonTypeRestrictionByDestinataire();
            if ($(this).is(':disabled')) {
                event.preventDefault();
                return false;
            }
        });

    $(document)
        .off('ajaxComplete.bonRestriction')
        .on('ajaxComplete.bonRestriction', function() {
            applyBonTypeRestrictionByDestinataire();
        });

</script>
