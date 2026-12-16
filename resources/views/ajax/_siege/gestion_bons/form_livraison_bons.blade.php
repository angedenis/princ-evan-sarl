
<?php
    use App\Models\All_model; $all_model = new All_model();
?>
<style>
    .card {
        border-radius: 1.5rem;
        box-shadow: 0 4px 24px rgba(7,52,96,0.08), 0 1.5px 6px rgba(91,204,246,0.10);
        border: none !important;
    }
    .form-label, label {
        font-weight: 600;
        color: #073460;
        font-size: 1.05rem;
    }
    .form-select, .form-control {
        border-radius: 0.75rem;
        font-size: 1.08rem;
        box-shadow: none;
        border: 1px solid #e9ecef;
        padding: 0.7em 1em;
    }
    .form-select:focus, .form-control:focus {
        border-color: #5bccf6;
        box-shadow: 0 0 0 0.15rem rgba(91,204,246,.15);
    }
    .btn-primary {
        border-radius: 2rem !important;
        font-weight: 600;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(91,204,246,0.15);
        border: none;
        transition: background 0.2s, box-shadow 0.2s;
        font-size: 1.08rem;
        padding: 0.7em 2em;
        background: linear-gradient(90deg, #5bccf6 0%, #073460 100%) !important;
        color: #fff !important;
    }
    .btn-primary:hover, .btn-primary:focus {
        background: linear-gradient(90deg, #073460 0%, #5bccf6 100%) !important;
        color: #fff !important;
        box-shadow: 0 4px 16px rgba(7,52,96,0.18);
    }
    .table-responsive {
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        margin-bottom: 0;
    }
    th, td {
        padding: 8px 10px;
        text-align: left;
        font-size: 1.01rem;
    }
    th {
        background-color: #f2f2f2;
        color: #073460;
        font-weight: 700;
        border-bottom: 2px solid #5bccf6;
    }
    table, caption, th, td {
        border: 1px solid #5bccf6;
        border-collapse: collapse;
        border-radius: 0.5rem;
    }
    @media (max-width: 991.98px) {
        .col-md-6, .col-md-12, .col-12 { max-width: 100% !important; }
        .btn-primary { padding: 0.7em 1em; font-size: 1rem; }
        .form-select, .form-control { font-size: 1rem; }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-4">
        <div class="col-12 col-lg-8 mx-auto" style="width:100%;">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent px-0 mb-2">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">Accueil</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class='menu-icon tf-icons ti ti-shopping-cart'></i> {{@$bandeau}}
                    </li>
                </ol>
            </nav>
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-body">
                    <form class="form-horizontal" method="post" autocomplete="off">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-12">
                                <label for="commandebon" class="form-label">Veuillez choisir la commande à livrer</label>
                                <?php $infos_commande  = $all_model->get_table_where('commandebon','etat','0') ;  ?>
                                <select id="commandebon" name="commandebon" onchange="appelle_page('livraison_bons', $(this).val(), 'oui');" autocomplete="off" class="select2 form-select form-select-lg" data-allow-clear="true">
                                    <option value="">Choisir</option>
                                    <?php foreach($infos_commande as $value) { ?>
                                    <option value="<?php echo trim($value->codecmde) ?>" <?php if($value->codecmde == $numero_commande)echo 'selected';?>><?php echo trim(strtoupper($value->codecmde)).'|'.date_fr($value->datecmde) ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        @if($numero_commande != 1)
                        <div class="row g-3 align-items-end mt-3">
                            <div class="col-md-6">
                                <label for="date_livraison" class="form-label">Date de livraison</label>
                                <input type="date" name="date_livraison" id="date_livraison" value="<?php echo date('Y-m-d') ?>" class="form-control">
                            </div>
                        </div>
                        <div class="table-responsive mt-4">
                            <table id="first" class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th>Cocher</th>
                                        <th>Code type</th>
                                        <th>Type de bon</th>
                                        <th>Qté commandée</th>
                                        <th>Qté déjà livrée</th>
                                        <th>Qté livrée</th>
                                        <th>Reste à livrer</th>
                                        <th>1er Numéro de liasse</th>
                                        <th>Dernier Numéro de liasse</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $i=1;
                                        foreach ($detail_commande as $value)
                                        {
                                            $infos_typebon = $all_model->get_fullrow('typebon', 'CODTYPBON', $value->codtypbon);
                                            $lib_tmp = strtoupper(trim($infos_typebon->LIBTYPBON));
                                            $lib_tmp = str_replace(["’", "`"], "'", $lib_tmp);
                                            $blockedLibs = ["FICHE D'ADHESION", "ENVELOPPE A4", "ENVELOPPE A6"];
                                            $nbreChiffres = isset($infos_typebon->nbre_de_chiffre) ? (int)$infos_typebon->nbre_de_chiffre : 0;
                                            $isBlocked = ($nbreChiffres < 0) || in_array($lib_tmp, $blockedLibs);
                                    ?>
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input checkbox" id="codtypbon_<?php echo $value->codtypbon ?>" value="<?php echo $value->codtypbon ?>">
                                            <input type="hidden" readonly name="codtypbon_{{ $value->codtypbon }}" value="{{ $value->codtypbon }}">
                                        </td>
                                        <td class="text-center">{{ $value->codtypbon }}</td>
                                        <td>{{ $infos_typebon->LIBTYPBON }}</td>
                                        <td><input type="text" readonly name="qtecmde_{{ $value->codtypbon }}" id="qtecmde_{{ $value->codtypbon }}" autocomplete="off" class="form-control text-center text-danger fw-bold" value="{{ $value->qtetypbon  }}"></td>
                                        <td><input type="text" readonly name="qtedejalivre_{{ $value->codtypbon  }}" id="qtedejalivre_{{ $value->codtypbon }}" autocomplete="off" class="form-control text-center text-danger fw-bold" value="{{ $value->qtetypbon - $value->qterestant  }}"></td>
                                        <td><input type="text" name="qtelivre_{{ $value->codtypbon }}" id="qtelivre_{{ $value->codtypbon }}" autocomplete="off" onkeypress="return activate_number(event);" class="form-control text-center text-success fw-bold" disabled></td>
                                        <td><input type="text" readonly name="qtereste_{{ $value->codtypbon }}" id="qtereste_{{ $value->codtypbon }}" autocomplete="off" class="form-control text-center text-danger fw-bold" value="{{ $value->qterestant  }}"></td>
                                        <td><input type="text" name="pliasse_{{ $value->codtypbon }}" id="pliasse_{{ $value->codtypbon }}" autocomplete="off" onkeypress="return activate_number(event);" class="form-control text-center text-danger fw-bold" <?php if($isBlocked) { echo 'readonly data-block-liasse="1" title="Saisie bloquée: ' . htmlspecialchars($lib_tmp, ENT_QUOTES, 'UTF-8') . '"'; } ?> disabled></td>
                                        <td><input type="text" name="dliasse_{{ $value->codtypbon }}" id="dliasse_{{ $value->codtypbon }}" autocomplete="off" onkeypress="return activate_number(event);" class="form-control text-center text-danger fw-bold" <?php if($isBlocked) { echo 'readonly data-block-liasse="1" title="Saisie bloquée: ' . htmlspecialchars($lib_tmp, ENT_QUOTES, 'UTF-8') . '"'; } ?> disabled></td>
                                    </tr>
                                    <?php
                                            $i++;
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        @endif
                        <input type="hidden" id="nbre" name ="nbre" value="0" />
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4" id="bouton_verification">
                            @if ($choix == 'MODIFICATION')
                                <button type="button" onclick="saveLivraisonBons('edite')" class="btn btn-primary">Modifier</button>
                            @else
                                <button type="button" onclick="saveLivraisonBons('save')" class="btn btn-primary">Enregistrer</button>
                            @endif
                        </div>
                        <input type="hidden" id="choix" value="{{ $choix }}" >
                        <input type="hidden" id="tableau_visible" value="0" />
                        <input type="hidden" id="type_de_bon" value="<?php if(isset($value->codtypbon)) echo $value->codtypbon  ?>" />
                    </form>
                </div>
            </div>
            <div id="div_retour_save" class="col-12"></div>
            <div id="div_retour" class="col-12"></div>
            <div id="div_retour_sup" class="col-12"></div>
        </div>
    </div>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<!-- Le CSS est intégré en haut pour unifier le style -->
<script type="text/javascript">



$(document).ready(function(){

    // Gestion générique des cases à cocher pour activer/désactiver les champs liés
    $(document).on('change', '.checkbox', function() {
        var checkbox = $(this);
        var id = checkbox.attr('id');
        var code = id.split('_')[1];

        var qteField = $('#qtelivre_' + code);
        var pLiasseField = $('#pliasse_' + code);
        var dLiasseField = $('#dliasse_' + code);

        if (checkbox.is(':checked')) {
            qteField.prop('disabled', false);
            pLiasseField.prop('disabled', false);
            dLiasseField.prop('disabled', false);
            qteField.focus();
            $("#nbre").val(parseInt($("#nbre").val()) + 1);
        } else {
            qteField.val('');
            dLiasseField.val('');
            pLiasseField.val('');
            qteField.prop('disabled', true);
            pLiasseField.prop('disabled', true);
            dLiasseField.prop('disabled', true);
            $("#nbre").val(parseInt($("#nbre").val()) - 1);
        }
    });

});

// Calcul dynamique du "Reste à livrer" en fonction de la "Qté livrée"
$(function() {
    function enforceBlockLiasse() {
        $("input[data-block-liasse='1']").each(function(){
            $(this).prop('disabled', true);
        });
    }

    enforceBlockLiasse();
    function parseInteger(value) {
        var parsed = parseInt(value, 10);
        return isNaN(parsed) ? 0 : parsed;
    }

    function updateRemainingFor(code) {
        var qteCommandee = parseInteger($('#qtecmde_' + code).val());
        var qteDejaLivree = parseInteger($('#qtedejalivre_' + code).val());
        var qteLivree = parseInteger($('#qtelivre_' + code).val());

        var restantPossible = Math.max(0, qteCommandee - qteDejaLivree);

        // Empêche les valeurs négatives et supérieures au restantPossible
        if (qteLivree < 0) {
            qteLivree = 0;
            $('#qtelivre_' + code).val(qteLivree);
        }
        if (qteLivree > restantPossible) {
            qteLivree = restantPossible;
            $('#qtelivre_' + code).val(qteLivree);
        }

        var reste = Math.max(0, restantPossible - qteLivree);
        // $('#qtereste_' + code).val(reste);
    }

    // Mettre à jour au fil de la saisie
    $('input[id^="qtelivre_"]').on('input keyup change paste', function() {
        var id = $(this).attr('id');
        var code = id.split('_')[1];
        updateRemainingFor(code);
    });

    // Quand on (dé)coche, on remet le reste par défaut (commandé - déjà livré)
    $('input[id^="codtypbon_"]').on('change', function() {
        var code = $(this).attr('id').split('_')[1];
        var qteCommandee = parseInteger($('#qtecmde_' + code).val());
        var qteDejaLivree = parseInteger($('#qtedejalivre_' + code).val());
        var resteDefaut = Math.max(0, qteCommandee - qteDejaLivree);
        $('#qtereste_' + code).val(resteDefaut);

        enforceBlockLiasse();
    });
});


    </script>
