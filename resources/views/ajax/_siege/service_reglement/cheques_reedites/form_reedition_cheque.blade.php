<?php
    use App\Models\All_model;
    $all_model = new All_model();
?>
<div class="card" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
    <div class="card-datatable text-nowrap">
        <div class="col-xl-12">
            <div class="nav-align-top mb-4">
                <div class="row">
                    <div class="col-md-12 col-form-label">
                        <span style="width: 100%; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="badge bg-warning"><strong>{{$donnees_presta[0]->codpresta}} - {{$donnees_presta[0]->nompresta}}</strong></span>
                    </div>
                </div>
                <div style="border-bottom: 1px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 1px solid #5bccf6; border-right: 1px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                    <div class="row">
                        <div class="col-md-4 col-form-label">
                            <label for="date_cheque" class="form-label" style="font-size: 12pt;"><strong>Ancien chèque :</strong></label><br>
                            <span style="width: 100%; font-size: 12pt;" class="badge bg-label-primary me-1"><strong>{{$donnees[0]->numcheq}}</strong></span>
                            <input type="hidden" class="form-control" id="banque_ancien_cheque" value="{{$donnees[0]->codbanq}}">
                        </div>
                        <div class="col-md-4 col-form-label">
                            <label for="montant_cheque" class="form-label" style="font-size: 12pt;"><strong>Montant du chèque (F. CFA) :</strong></label><br>
                            <span style="width: 100%; font-size: 12pt;" class="badge bg-label-primary me-1"><strong><span style="color: red;">{{number_format($donnees[0]->montregle, 0, ',', '.')}} F.CFA</span></strong></span>
                        </div>
                        <div class="col-md-4 col-form-label">
                            <label for="num_cheque" class="form-label" style="font-size: 12pt;"><strong>Date de remise :</strong></label><br>
                            <span style="width: 100%; font-size: 12pt;" class="badge bg-label-primary me-1"><strong>{{date_fr($donnees[0]->dateremise)}}</strong></span>
                        </div>
                        <div class="col-md-4 col-form-label">
                            <label for="banque" class="form-label" style="font-size: 12pt;"><strong>Banque :</strong></label><br>
                            <span style="width: 100%; font-size: 12pt;" class="badge bg-label-primary me-1"><strong>{{$donnees[0]->libbanq}}</strong></span>
                        </div>
                        <div class="col-md-4 col-form-label">
                            <label for="numero_nouveau_cheque" class="form-label" style="font-size: 12pt;"><strong>Numéro du nouveau chèque :</strong></label>
                            <input style="font-weight: bold;" type="text" class="form-control" id="numero_nouveau_cheque" placeholder="Saisir le numéro du nouveau chèque" value="">
                        </div>
                        <div class="col-md-4 col-form-label">
                            <label for="montant_nouveau_cheque" class="form-label" style="font-size: 12pt;"><strong>Montant du nouveau chèque :</strong></label>
                            <input style="font-weight: bold; color: red;" type="number" class="form-control" id="montant_nouveau_cheque" placeholder="Saisir le montant du nouveau chèque" value="">
                        </div>
                        <div class="col-md-4 col-form-label">
                            <label for="date_edition_nouveau_cheque" class="form-label" style="font-size: 12pt;"><strong>Date édition du nouveau chèque :</strong></label>
                            <input max="{{date('Y-m-d')}}" style="font-weight: bold;" type="date" class="form-control" id="date_edition_nouveau_cheque" placeholder="Date édition du nouveau chèque" value="{{dateheure(3)}}">
                        </div>
                        <div class="col-md-4 col-form-label">
                            <label for="date_remise_nouveau_cheque" class="form-label" style="font-size: 12pt;"><strong>Date de remise du nouveau chèque :</strong></label>
                            <input max="{{date('Y-m-d')}}" style="font-weight: bold;" type="date" class="form-control" id="date_remise_nouveau_cheque" placeholder="Date de remise du nouveau chèque" value="{{dateheure(3)}}">
                        </div>
                        <div class="col-md-4 col-form-label">
                            <label for="banque_nouveau_cheque" class="form-label" style="font-size: 12pt;"><strong>Banque du nouveau chèque :</strong></label>
                            <select id="banque_nouveau_cheque" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez un mandaté</option>
                                @foreach($banques as $value)
                                <option value="{{$value->codbanq}}">{{$value->codbanq}} - {{$value->libbanq}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 col-form-label">
                            <label for="mandate_nouveau_cheque" class="form-label" style="font-size: 12pt;"><strong>Mandaté du nouveau chèque :</strong></label>
                            <select id="mandate_nouveau_cheque" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez un mandaté</option>
                                @foreach($procuration as $value)
                                <option value="{{$value->cni}}">{{$value->cni}} - {{$value->nomproc}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8 col-form-label">
                            <label for="motif_reprise_cheque" class="form-label" style="font-size: 12pt;"><strong>Motif :</strong></label>
                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="motif_reprise_cheque" placeholder="Saisir le motif de reprise du chèque" aria-describedby="floatingInputHelp">
                                    <label for="motif_reprise_cheque">Motif de reprise du chèque</label>
                                    <div id="floatingInputHelp" class="form-text">Précisez ce pourquoi le chèque est réédité.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-2"></div>
                <div id="" class="btn_afficher" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                    <br>
                        <center>
                            <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="enregistrer_reedition_cheque('{{$donnees[0]->numcheq}}', '{{$donnees[0]->montregle}}', '{{$donnees_presta[0]->codpresta}}');" type="button" class="btn btn-success waves-effect waves-light">
                                <i class='menu-icon tf-icons ti ti-check'></i>
                                Enregistrer
                            </button>
                            <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="appelle_page('cheques_reedites');" type="button" class="btn btn-youtube waves-effect waves-light">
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
<div id="div_retour_verif"></div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
</script>
