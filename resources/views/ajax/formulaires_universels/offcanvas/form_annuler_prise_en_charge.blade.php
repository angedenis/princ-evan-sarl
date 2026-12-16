<div class="offcanvas-header">
    <span class="badge rounded-pill bg-youtube" style="font-size: 11pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">Prise en charge : <strong>{{$numbon ?? ''}}</strong></span>
    <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div id="div_retour_envoi_code" style="overflow:auto; width:100%;">
    <div id="div_body_offcanvas" class="offcanvas-body my-auto mx-0 flex-grow-0">
        <div class="divider divider-dashed">
            <div class="divider-text" style="font-size: 14pt;">
                <strong>
                    Informations du patient
                </strong>
            </div>
        </div>
        <div class="customer-avatar-section">
            <div class="d-flex align-items-center flex-column">
                <img class="img-fluid rounded my-3" src="{{photo_assure($matricule)}}" height="130px" width="180px" alt="Photo assuré" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); border-bottom: 1px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5;" />
                <div class="customer-info text-center">
                    <h4 class="mb-1">
                        <strong>
                            <span style="color: red;">
                                {{$matricule ?? ''}}
                            </span><br>
                            {{$nomassure ?? ''}}
                        </strong>
                    </h4>
                </div>
            </div>
        </div>
        <div class="divider divider-dashed">
            <div class="divider-text" style="font-size: 14pt;">
                <strong>
                    Motif de l'annulation
                </strong>
            </div>
        </div>
        <div id="" class="fw-medium col-md-12">
            <textarea class="form-control" id="motif_annule" rows="4" placeholder="Motif de l'annulation"></textarea>
            <br>
            <div id="" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                <br>
                <center>
                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="annule_prise_en_charge('{{$numbon}}');" type="button" class="btn rounded-pill btn-youtube waves-effect">
                        <i class="ti ti-x me-1"></i>
                        Annuler la prise en charge
                    </button>
                </center>
                <br>
            </div>
        </div>
    </div>
</div>

<input type="hidden" value="{{$table ?? ''}}" id="table">
<input type="hidden" value="{{$champ_bd ?? ''}}" id="champ_bd">
<input type="hidden" value="{{$numbon ?? ''}}" id="numbon">