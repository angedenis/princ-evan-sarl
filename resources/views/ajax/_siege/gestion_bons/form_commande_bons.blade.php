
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
    .btn-primary, .btn-secondary {
        border-radius: 2rem !important;
        font-weight: 600;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(91,204,246,0.15);
        border: none;
        transition: background 0.2s, box-shadow 0.2s;
        font-size: 1.08rem;
        padding: 0.7em 2em;
    }
    .btn-primary {
        background: linear-gradient(90deg, #5bccf6 0%, #073460 100%) !important;
        color: #fff !important;
    }
    .btn-primary:hover, .btn-primary:focus {
        background: linear-gradient(90deg, #073460 0%, #5bccf6 100%) !important;
        color: #fff !important;
        box-shadow: 0 4px 16px rgba(7,52,96,0.18);
    }
    .btn-secondary {
        background: #e9ecef !important;
        color: #073460 !important;
    }
    .btn-secondary:hover, .btn-secondary:focus {
        background: #d0e7f7 !important;
        color: #073460 !important;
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
        .btn-primary, .btn-secondary { padding: 0.7em 1em; font-size: 1rem; }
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
                    <form class="form-horizontal" method="post" autocomplete="off" onsubmit="return false;">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-6">
                                <label for="fournisseurbon" class="form-label">Fournisseur de bons</label>
                                <select id="fournisseurbon" name="fournisseurbon" autocomplete="off" class="select2 form-select form-select-lg" data-allow-clear="true">
                                    <option value="">Choisir</option>
                                    <?php foreach($fournisseurs as $fournisseur) { ?>
                                    <option value="{{ trim($fournisseur->numfrs) }}" @if($fournisseur->numfrs == $numfrs) {{ 'selected' }} @endif>{{ trim(strtoupper($fournisseur->nomfrs)) }}</option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="codecmde" class="form-label">Code de commande</label>
                                <input type="text" disabled name="codecmde" id="codecmde" value="<?php if ($choix=="MODIFICATION"){ echo $codecmde ;}else {echo $numero ;}  ?>" class="form-control"/>
                            </div>
                        </div>
                        <div class="row g-3 align-items-end mt-3">
                            @if($choix=="MODIFICATION")
                            <div class="col-md-6">
                                <label for="qtecmde" class="form-label">Quantité commandée</label>
                                <input type="text" name="qtecmde" id="qtecmde" value="{{ number_format($qtecmde,0,',',' ') }}" placeholder="Quantité" class="form-control" disabled />
                            </div>
                            @endif
                            <div class="col-md-6">
                                <label for="datecmde" class="form-label">Date de commande</label>
                                <input type="date" name="datecmde" id="datecmde" value="<?php if($choix=="MODIFICATION"){echo $datecmde; }else {echo $m;} ?>" class="form-control"/>
                            </div>
                        </div>
                        <div class="table-responsive mt-4">
                            <table id="type_bon_info_table" class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th>Cocher</th>
                                        <th>Code type</th>
                                        <th>Type de bon</th>
                                        <th>Quantité à commander</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $i=1;
                                        foreach ($type_bons as $type_bon)
                                        {
                                            if($choix=="MODIFICATION"){
                                                $qte_boncommande = $all_model->qte_boncommande($codecmde,$type_bon->CODTYPBON);
                                                if(!empty($qte_boncommande)){
                                                    $qtecmde = $qte_boncommande[0]->qtetypbon ;
                                                }else{
                                                    $qtecmde = '' ;
                                                }
                                            }else{
                                                $qtecmde = '' ;
                                            }
                                    ?>
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input checkbox" id="codtypbon_<?php echo $i ?>" value="<?php echo $type_bon->CODTYPBON ?>" disabled>
                                        </td>
                                        <td class="text-center"><?php echo $type_bon->CODTYPBON ?></td>
                                        <input type="hidden" name="codtypbon_<?php echo $i ?>" value="<?php echo $type_bon->CODTYPBON ?>" autocomplete="off">
                                        <td><?php echo $type_bon->LIBTYPBON ?></td>
                                        <td><input type="text" disabled id="qtecmde_{{ $i }}" autocomplete="off" onkeypress="return activate_number(event);" class="form-control text-center text-danger fw-bold" value="<?php echo $qtecmde ?>"></td>
                                    </tr>
                                    <?php
                                        $i++;
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4" id="bouton_verification">
                            @if ($choix == 'INSERTION')
                                <button type="button" onclick="saveCommandeBons('save')" class="btn btn-primary">Enregistrer</button>
                            @else
                                <button type="button" onclick="saveCommandeBons('edite')" class="btn btn-primary">Modifier</button>
                            @endif
                            <button type="button" onclick="listeCommandeBons()" class="btn btn-secondary">Liste des commandes</button>
                        </div>
                        <input type="hidden" id="choix" value="{{ $choix }}" >
                        <input type="hidden" id="action_liste_commande_bons" value="{{('liste_commande_bons')}}">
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

    function initializeQuantities() {
        if($('#choix').val() == 'INSERTION') {
            $('input[id^="qtecmde_"]').prop('disabled', true);
        } else {
            $('input[id^="codtypbon_"]').prop('disabled', false);
            $('input[id^="qtecmde_"]').each(function() {
                var idx = this.id.split('_')[1];
                var raw = ($(this).val() || '').toString().replace(/\s/g, '');
                var val = parseInt(raw, 10);
                if (!isNaN(val) && val > 0) {
                    $('#codtypbon_' + idx).prop('checked', true);
                    $(this).prop('disabled', false);
                }
            });
        }
    }

    initializeQuantities();

    $('input[id^="codtypbon_"]').on('change', function() {
        var idx = this.id.split('_')[1];
        var $qte = $('#qtecmde_' + idx);
        if ($(this).is(':checked')) {
            $qte.prop('disabled', false).focus();
        } else {
            if($('#choix').val() != 'MODIFICATION') {
                $qte.val('');
            }
            $qte.prop('disabled', true);
        }
    });

    // Saisie dynamique: nettoie la valeur et coche/décoche automatiquement
    $('input[id^="qtecmde_"]').on('input keyup change paste', function() {
        var idx = this.id.split('_')[1];
        var raw = ($(this).val() || '').toString().replace(/\s/g, '');
        var val = parseInt(raw, 10);
        if (isNaN(val) || val < 0) { val = 0; }
        $(this).val(val === 0 ? '' : val);
        if (val > 0) {
            $('#codtypbon_' + idx).prop('checked', true);
        } else if ($('#choix').val() != 'MODIFICATION') {
            $('#codtypbon_' + idx).prop('checked', false);
        }
    });

    });

    $("#fournisseurbon").change(function(){
        var enabled = $("#fournisseurbon").val() !== '';
        $('input[id^="codtypbon_"]').prop('disabled', !enabled);
    });

    // Lorsqu'une case à cocher dans le corps du tableau est cochée/décochée
   /* $(".checkbox").change(function() {
        // Récupérez toutes les cases cochées du tableau
        var casesCochées = $(".checkbox:checked");

        // Initialisez un tableau pour stocker les valeurs des inputs de la première colonne
        var valeursPremiereColonne = [];

        // Parcourez chaque case cochée
        casesCochées.each(function() {
            // Récupérez la valeur de l'input de la première colonne
            var valeurInput = $(this).closest('tr').find('td:eq(3) input').val();

            // Ajoutez la valeur au tableau
            valeursPremiereColonne.push(valeurInput);
        });

        // Affichez les valeurs dans la console (à titre d'exemple)
        //console.log(valeursPremiereColonne);
        $("#matriculesSelectionnes").val(valeursPremiereColonne);
    });*/


    </script>
