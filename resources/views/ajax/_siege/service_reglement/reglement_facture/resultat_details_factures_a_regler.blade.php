<?php
    use App\Models\All_model;
    use Illuminate\Support\Facades\Session;
    $all_model = new All_model();
?>
<div class="mb-2"></div>
<div style="border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
    <div class="mb-3 div_a_cacher_apres_validation" style="overflow:auto; width:100%; border-radius:5px">
        <table id="tableau_reglement" class="table table-striped">
            <thead>
                <tr>
                    <th>Montant</th>
                    <th>N° Sinistre</th>
                    <th>N° Règlement</th>
                    <th>Client</th>
                    <th>N° Facture</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $total_montdepot = 0;
                    $total_montsoin = 0;
                    $total_paye = 0;
                    $total_rejet = 0;
                @endphp
                @foreach($tableau_fusionne_des_donnees as $value0)
                    @foreach($value0 as $value1)
                    @php //var_dump($value0); exit; @endphp
                        <tr>
                            <td>
                                <span class="badge bg-label-primary me-1" style="width: 100%; font-weight: bold; font-size: 12pt;">
                                    <span style="color: green;">{{number_format($value1->montpaye, 0, ',', '.')}} F.CFA</span>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-label-primary me-1" style="width: 100%; font-weight: bold;">{{$value1->numrecep}}</span>
                            </td>
                            <td>
                                <span class="badge bg-label-primary me-1" style="width: 100%; font-weight: bold;">{{$value1->numregle}}</span>
                            </td>
                            <td>
                                <span class="badge bg-label-primary me-1" style="width: 100%; font-weight: bold;">{{$value1->nomcli}}</span>
                            </td>
                            <td>
                                <span class="badge bg-label-primary me-1" style="width: 100%; font-weight: bold;">{{$value1->refact}}</span>
                            </td>
                        </tr>
                        @php
                            $total_montdepot += $value1->montdepot;
                            $total_montsoin += $value1->montantsin;
                            $total_paye += $value1->montpaye;
                            $total_rejet += $value1->montrejet;
                        @endphp
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mb-4"></div>
<div class="mb-3 row div_a_cacher_apres_validation">
    <div style="margin-bottom: 5px;" class="col-md-12">
        <div class="mb-3 row">
            <!-- <div style="margin-bottom: 5px;" class="col-md-3">
                <strong>Total soins (Brut) :</strong><br>
                <span style="width: 100%; font-weight: bold; font-size: 12pt;" class="badge bg-dark">{{number_format($total_montsoin, 0, ',', '.')}} F.CFA</span>
            </div> -->
            <div style="margin-bottom: 5px;" class="col-md-4">
                <strong>Total déposé :</strong><br>
                <span style="width: 100%; font-weight: bold; font-size: 12pt;" class="badge bg-dark">{{number_format($total_montdepot, 0, ',', '.')}} F.CFA</span>
            </div>
            <!-- <div style="margin-bottom: 5px;" class="col-md-2">
                <strong>Montant déposé :</strong><br>
                <span style="width: 100%; font-weight: bold; font-size: 12pt;" class="badge bg-dark">{{number_format($total_paye, 0, ',', '.')}} F.CFA</span>
            </div>
            <div style="margin-bottom: 5px;" class="col-md-2">
                <strong>Montant soins :</strong><br>
                <span style="width: 100%; font-weight: bold; font-size: 12pt;" class="badge bg-dark">{{number_format($total_paye, 0, ',', '.')}} F.CFA</span>
            </div> -->
            <div style="margin-bottom: 5px;" class="col-md-4">
                <strong>Net à payer :</strong><br>
                <span style="width: 100%; font-weight: bold; font-size: 12pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="badge bg-success">{{number_format($total_paye, 0, ',', '.')}} F.CFA</span>
            </div>
            <div style="margin-bottom: 5px;" class="col-md-4">
                <strong>Exclu :</strong><br>
                <span style="width: 100%; font-weight: bold; font-size: 12pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="badge bg-youtube">{{number_format($total_rejet, 0, ',', '.')}} F.CFA</span>
            </div>
        </div>
    </div>
    <div style="margin-bottom: 5px;" class="col-md-6">
        <div class="mb-3 row">
            <div style="margin-bottom: 5px;" class="col-md-3">
                <strong>Destinataire :</strong>
            </div>
            <div class="col-md-9">
                <span style="width: 100%; font-weight: bold; font-size: 12pt;" class="badge bg-label-primary me-1">{{$libelcheq}}</span>
            </div>
        </div>
    </div>
    <div style="margin-bottom: 5px;" class="col-md-6">
        <div class="mb-3 row">
            <div style="margin-bottom: 5px;" class="col-md-3">
                <strong>Adresse :</strong>
            </div>
            <div class="col-md-9">
                <span style="width: 100%; font-weight: bold; font-size: 12pt;" class="badge bg-label-primary me-1">{{$adresse}}</span>
            </div>
        </div>
    </div>
    <div style="margin-bottom: 5px;" class="col-md-6">
        <div class="mb-3 row">
            <div style="margin-bottom: 5px;" class="col-md-3">
                <strong>Banque :</strong>
            </div>
            <div class="col-md-9">
                <select id="banque" class="select2 form-select form-select-lg">
                    <option value="0">Sélectionnez une banque</option>
                    @foreach($banque as $value)
                        <option value="{{$value->codbanq}}">{{$value->codbanq}} - {{$value->libbanq}}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div style="margin-bottom: 5px;" class="col-md-6">
        <div class="mb-3 row">
            <div style="margin-bottom: 5px;" class="col-md-3">
                <strong>Mandaté :</strong>
            </div>
            <div class="col-md-9">
                <select id="mandate" class="select2 form-select form-select-lg">
                    <option value="0">Sélectionnez le mandaté</option>
                    @foreach($procuration as $value)
                        <option value="{{$value->cni}}">{{$value->cni}} - {{$value->nomproc}}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div style="margin-bottom: 5px;" class="col-md-6">
        <div class="mb-3 row">
            <div style="margin-bottom: 5px;" class="col-md-3">
                <strong>N° du chèque :</strong>
            </div>
            <div class="col-md-9">
                <input class="form-control" type="text" id="numero_cheque" placeholder="Saisir le numéro du chèque">
            </div>
        </div>
    </div>
    <div style="margin-bottom: 5px;" class="col-md-6">
        <div class="mb-3 row">
            <div style="margin-bottom: 5px;" class="col-md-3">
                <strong>Remboursement :</strong>
            </div>
            <div class="col-md-9">
                <input class="form-control" type="date" id="date_remboursement" placeholder="Date de remboursement" @if(unserialize(Session::get('codpresta')) == 'SINDIV') value="{{date('Y-m-d')}}" @else value="" disabled @endif>
            </div>
        </div>
    </div>
</div>
<div id="div_valider_reglement" class="divider divider-dashed div_a_cacher_apres_validation">
    <div style="background: #d9d9d9; border-radius: 10px; width: 100%;">
        <br>
            <center>
                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="valider_reglement();" type="button" class="btn btn-primary waves-effect waves-light">
                    <i class='menu-icon tf-icons ti ti-check'></i> Valider le règlement
                </button>
                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="appelle_page('reglement_facture');" type="button" class="btn btn-youtube waves-effect waves-light">
                    <i class="ti ti-x me-1"></i>
                    Annuler l'opération
                </button>
            </center>
        <br>
    </div>
</div>

<div id="div_lien_imprime_cheque" class="col-md-12 col-form-label" style="font-weight: bold;">
    Si l'état d'impression du chèque n'est pas affiché, cliquez ici 
    <a style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" id="lien_imprime_cheque" target="_blank" href="" type="button" class="btn btn-icon rounded-pill btn-info waves-effect">
        <i class="tf-icons ti ti-printer"></i>
    </a>
    pour l'afficher.
    <br>
    Si l'état d'impression du bordereau de règlement de facture n'est pas affiché, cliquez ici 
    <a style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" id="lien_imprime_bordereau_reglement" target="_blank" href="" type="button" class="btn btn-icon rounded-pill btn-info waves-effect">
        <i class="tf-icons ti ti-printer"></i>
    </a>
    pour l'afficher.
</div>

<div id="retour_validation_reglement" class="divider divider-dashed"></div>

<input class="form-control" type="hidden" id="codpresta_reglement" value="{{unserialize(Session::get('codpresta_reglement')) ?? ''}}">
<input class="form-control" type="hidden" id="nap" value="{{$total_paye}}">
<input class="form-control" type="hidden" id="libelcheq" value="{{$libelcheq}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $('#numero_cheque').focus();
    $("#div_lien_imprime_cheque").hide();

    $(document).ready(function() {
        $('#tableau_factures').DataTable();
    });
</script>
