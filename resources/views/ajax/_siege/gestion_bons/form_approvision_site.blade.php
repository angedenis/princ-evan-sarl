
<?php
    use App\Models\All_model; $all_model = new All_model();
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8 mx-auto" style="width:100%;">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white px-2 py-2 rounded shadow-sm">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">Accueil</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="menu-icon tf-icons ti ti-shopping-cart"></i> {{@$bandeau}}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-10" style="width:100%;">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <form class="form-horizontal" method="post">
                        <div class="row g-3 align-items-center mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Veuillez choisir le site à approvisionner</label>
                                <?php $infos_site  = $all_model->get_table('site') ;  ?>
                                <select id="codsite" name="codsite" autocomplete="off" class="select2 form-select form-select-lg" data-allow-clear="true">
                                    <option value="">Choisir</option>
                                    @foreach($infos_site as $value)
                                        <option value="{{ trim($value->codsite) }}">{{ trim(strtoupper($value->libelle)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Date d'approvisionnement</label>
                                <input type="date" id="date_approvision" value="<?php echo date('Y-m-d') ?>" class="form-control">
                            </div>
                        </div>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered align-middle text-center table-hover shadow-sm" id="bons-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Cocher</th>
                                        <th>Type de bon</th>
                                        <th>Début de liasse</th>
                                        <th>Quantité</th>
                                        <th>Fin de liasse</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $i=0;
                                        foreach ($type_bons as $value)
                                        {
                                            $color1 = 'black';
                                            if($value->CODTYPBON==1){$color1='green';}
                                            if($value->CODTYPBON==2){$color1='#FF007E';}
                                            if($value->CODTYPBON==3){$color1='blue';}
                                            if($value->CODTYPBON==4){$color1='red';}
                                            if($value->CODTYPBON==5){$color1='blue';}
                                            if($value->CODTYPBON==6){$color1='#ff8800';}
                                            if($value->CODTYPBON==7){$color1='purple';}
                                    ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input checkbox" id="codtypbon_{{ $i }}" value="{{ $value->CODTYPBON }}">
                                        </td>
                                        <td style="color:{{ $color1 }};font-weight:bold; font-size:1.1rem;">
                                            {{ $value->LIBTYPBON }}
                                            <input type="hidden" disabled id="codtypbon_{{ $i }}" value="{{ $value->CODTYPBON }}">
                                        </td>
                                        <td>
                                            <input type="text" name="pliasse_{{ $i }}" id="pliasse_{{ $i }}" autocomplete="off" class="form-control text-center fw-bold text-danger fs-5" value="" maxlength="7" onkeypress="return activate_number(event);" disabled>
                                        </td>
                                        <td>
                                            <input type="text" name="qtecmde_{{ $i }}" id="qtecmde_{{ $i }}" onkeypress="return activate_number(event);" autocomplete="off" class="form-control text-center fw-bold text-danger fs-5" value="" disabled>
                                        </td>
                                        <td>
                                            <input type="text" disabled name="dliasse_{{ $i }}" id="dliasse_{{ $i }}" maxlength="7" onkeypress="return activate_number(event);" autocomplete="off" class="form-control text-center fw-bold text-success fs-5">
                                        </td>
                                    </tr>
                                    <?php $i++; } ?>
                                    <tr>
                                        <td colspan="5" class="bg-light text-center">
                                            <span class="fw-bold">Qté totale de bons</span>
                                            <input type="number" disabled name="qtetotale" id="qtetotale" autocomplete="off" class="form-control d-inline-block w-auto ms-2 text-center fw-bold text-danger fs-5" style="max-width: 180px;">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <input type="hidden" id="nbre" name="nbre" value="0" />
                        <input type="hidden" id="bon_vert" name="bon_vert" value="" />
                        <input type="hidden" id="bon_rose" name="bon_rose" value="" />
                        <input type="hidden" id="bon_sidoux" name="bon_sidoux" value="" />
                        <input type="hidden" id="bon_anarad" name="bon_anarad" value="" />
                        <input type="hidden" id="bon_confort" name="bon_confort" value="" />
                    </form>
                </div>
            </div>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center">
                    <button onclick="saveApprovisionSite()" class="btn btn-lg btn-primary px-5">
                        <i class="ti ti-device-floppy"></i> Enregistrer
                    </button>
                </div>
            </div>
            <div id="div_retour_save" class="col-12"></div>
            <div id="div_retour" class="col-12"></div>
            <div id="div_retour_sup" class="col-12"></div>
        </div>
    </div>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<style>
    .breadcrumb {
        background: #f8f9fa;
        font-size: 1.1rem;
    }
    .card {
        border-radius: 10px;
    }
    .table thead th {
        background: #eaf6fb;
        color: #222;
        font-weight: 600;
        border-top: none;
        border-bottom: 2px solid #5bccf6;
    }
    .table-bordered th, .table-bordered td {
        border: 1px solid #5bccf6 !important;
        vertical-align: middle;
    }
    .table-hover tbody tr:hover {
        background: #f1f8ff;
    }
    .form-label {
        font-size: 1.05rem;
    }
    .btn-primary {
        background: #5bccf6;
        border: none;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(91,204,246,0.08);
        transition: background 0.2s;
    }
    .btn-primary:hover, .btn-primary:focus {
        background: #3bb3d6;
    }
    .form-control:disabled, .form-control[readonly] {
        background: #f8f9fa;
        color: #aaa;
    }
    @media (max-width: 991.98px) {
        .card { margin-bottom: 1.5rem; }
        .table-responsive { font-size: 0.97rem; }
    }
</style>
<script type="text/javascript">
$(document).ready(function(){
    var totalTypes = $('.checkbox').length;

    function recomputeTotal() {
        var qteTotal = 0;
        for (var i = 0; i < totalTypes; i++) {
            var val = $('#qtecmde_' + i).val()*1;
            if(!isNaN(val)) { qteTotal += val; }
        }
        $('#qtetotale').val(qteTotal);
    }

    for (var i = 0; i < totalTypes; i++) {
        $('#pliasse_' + i).prop('disabled', true);
        $('#qtecmde_' + i).prop('disabled', true);

        (function(index){
            $('#codtypbon_' + index).on('click', function(){
                if($(this).is(':checked')){
                    $('#pliasse_' + index).prop('disabled', false);
                    $('#qtecmde_' + index).prop('disabled', false);
                    $('#pliasse_' + index).focus();
                    $('#nbre').val(parseInt($('#nbre').val())+1);
                }else{
                    $('#nbre').val(parseInt($('#nbre').val())-1);
                    $('#pliasse_' + index).val('');
                    $('#qtecmde_' + index).val('');
                    $('#dliasse_' + index).val('');
                    $('#pliasse_' + index).prop('disabled', true);
                    $('#qtecmde_' + index).prop('disabled', true);
                    recomputeTotal();
                }
            });

            $('#pliasse_' + index).on('change paste keyup', function(){
                var pliasse = $('#pliasse_' + index).val()*1;
                var qtecmde = $('#qtecmde_' + index).val()*1;
                var dliasse = pliasse + qtecmde - 1;
                var last = '0000000' + dliasse;
                var ln = last.length;
                var lm = ln - 7;
                var dernier = last.substring(lm);
                $('#dliasse_' + index).val(dernier);
            });

            $('#qtecmde_' + index).on('change paste keyup', function(){
                var pliasse = $('#pliasse_' + index).val()*1;
                var qtecmde = $('#qtecmde_' + index).val()*1;
                var dliasse = pliasse + qtecmde - 1;
                var last = '0000000' + dliasse;
                var ln = last.length;
                var lm = ln - 7;
                var dernier = last.substring(lm);
                $('#dliasse_' + index).val(dernier);
                recomputeTotal();
            });
        })(i);
    }
});
</script>
