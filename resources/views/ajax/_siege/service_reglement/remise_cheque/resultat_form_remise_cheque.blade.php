<?php
    use App\Models\All_model;
    $all_model = new All_model();
?>
@if(count($infos_remise_cheque) > 0)
<div class="card" style="border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
    <div class="card-datatable text-nowrap">
        <div class="col-xl-12">
            <div class="nav-align-top mb-1">
                <div class="row p-sm-4 p-0">
                    <div class="row">
                        <div class="col-md-12 col-form-label">
                            <span style="width: 100%; font-size: 14pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="badge bg-dark"><strong>{{$codpresta}} - {{$all_model->get_field_by_id('presta','libelcheq', 'codpresta', $codpresta)}}</strong></span>
                        </div>
                    </div>
                    <div style="border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                        <div class="row">
                            <div class="col-md-4 col-form-label">
                                <label for="date_cheque" class="form-label" style="font-size: 12pt;"><strong>Date du chèque * :</strong></label><br>
                                <input max="{{date('Y-m-d')}}" style="font-weight: bold;" type="date" class="form-control" id="date_cheque" placeholder="Date du chèque" value="{{$infos_remise_cheque[0]->datecheq ?? dateheure(3)}}">
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="num_cheque" class="form-label" style="font-size: 12pt;"><strong>Numéro du chèque * :</strong></label><br>
                                <input style="font-weight: bold;" type="text" class="form-control" id="num_cheque" placeholder="Numéro du chèque" value="{{$infos_remise_cheque[0]->numcheq ?? ''}}">
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="banque" class="form-label" style="font-size: 12pt;"><strong>Banque * :</strong></label><br>
                                <select id="banque" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez une banque</option>
                                    @foreach($banque as $value)
                                        <option @if($infos_remise_cheque[0]->codbanq == $value->codbanq) selected @endif value="{{$value->codbanq}}">{{$value->codbanq}} - {{$value->libbanq}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="montant_cheque" class="form-label" style="font-size: 12pt;"><strong>Montant du chèque :</strong></label><br>
                                <span style="width: 100%; font-size: 14pt;" class="badge bg-label-primary me-1"><strong><span style="color: red;">{{number_format($infos_remise_cheque[0]->montant, 0, ',', '.')}} F.CFA</span></strong></span>
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="mandate" class="form-label" style="font-size: 12pt;"><strong>Mandaté :</strong></label>
                                <select id="mandate" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez un mandaté</option>
                                    @foreach($procuration as $value)
                                    <option value="{{$value->cni}}" @if($value->cni == $infos_remise_cheque[0]->cni) selected @endif>{{$value->cni}} - {{$value->nomproc}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="date_remise" class="form-label" style="font-size: 12pt;"><strong>Date de remise du chèque * :</strong></label>
                                <input max="{{date('Y-m-d')}}" style="font-weight: bold;" type="date" class="form-control" id="date_remise" placeholder="Date de remise du chèque" value="{{$infos_remise_cheque[0]->dateremise ?? ''}}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-check col-md-12 col-form-label">
                                <label for="modifie_juste_info" class="switch">
                                    <input type="checkbox" class="switch-input modifie_juste_info" name="modifie_juste_info" id="modifie_juste_info" value="oui">
                                    <span class="switch-label"><strong>Si vous souhaitez modifier juste les informations, veuillez cocher cette case </strong></span>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3"></div>
                    <div id="div_bouton_effectuer_remise" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                        <br>
                            <center>
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="effectuer_remise_cheque('{{$numero_cheque}}', '{{$codpresta}}');" type="button" class="btn btn-warning waves-effect waves-light">
                                    <i class='menu-icon tf-icons ti ti-check'></i> Modifier la remise de chèque 
                                </button>
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="reimprimer_bordereau('{{$infos_remise_cheque[0]->numcheq}}', '{{$codpresta}}', '{{$infos_remise_cheque[0]->codbanq}}', '{{$infos_remise_cheque[0]->datecheq}}', '{{$infos_remise_cheque[0]->montant}}');" type="button" class="btn btn-info waves-effect waves-light">
                                    <i class="ti ti-printer me-1"></i>
                                    Imprimer le bordereau
                                </button>
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="appelle_page('reglement_facture');" type="button" class="btn btn-youtube waves-effect waves-light">
                                    <i class="ti ti-x me-1"></i>
                                    Annuler l'opération
                                </button>
                            </center>
                        <br>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour"></div>
@else
Aucune correspondance trouvée.
@endif

<input type="hidden" id="ancienne_banque" value="{{$ancienne_banque}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
    
    function reimprimer_bordereau(numcheq, codpresta, codbanq, datecheq, montant)
    {
        window.open($("#url_de_base").val() + 'imprimer_bordereau_reglement/' + numcheq + '/'+ codbanq, '_blank');
        window.open($("#url_de_base").val() + 'impression_cheques/' + codpresta + '/'+ codbanq + '/'+ datecheq + '/' + montant, '_blank');
    }
</script>