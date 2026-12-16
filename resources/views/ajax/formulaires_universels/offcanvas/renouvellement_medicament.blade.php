<button id="btn_ferme_offcanvas" style="color: red; display: none;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
<div id="div_retour_renouv" style="overflow:auto; width:100%;">
    <div id="div_body_offcanvas" class="offcanvas-body my-auto mx-0 flex-grow-0">
        <div class="divider divider-dashed">
            <div class="divider-text" style="font-size: 12pt;">
                <strong>
                    Médicament prescrit
                </strong>
            </div>
        </div>
        <div class="fw-medium col-md-12">
            <span style="width: 100%; margin-bottom: 5px; font-size: 13pt;" class="badge bg-label-success">
                {{$nom_medicament ?? ''}}
            </span>
        </div>
        <div class="divider divider-dashed">
            <div class="divider-text" style="font-size: 12pt;">
                <strong>
                    Le médicament est-il à renouveler ?
                </strong>
            </div>
        </div>
        <div class="row">
            <div class="form-check col-md-4 col-form-label">
                <label class="switch switch-info">
                    <span class="switch-label"><strong>OUI</strong></span>
                    <input id="renouvelable" type="radio" name="renouvelabilite" class="switch-input">
                    <span class="switch-toggle-slider">
                        <span class="switch-on">
                            <i class="ti ti-check"></i>
                        </span>
                        <span class="switch-off">
                            <i class="ti ti-x"></i>
                        </span>
                    </span>
                </label>
            </div>
            <div class="form-check col-md-4 col-form-label">
                <label class="switch switch-info">
                    <span class="switch-label"><strong>NON</strong></span>
                    <input id="non_renouvelable" type="radio" name="renouvelabilite" class="switch-input">
                    <span class="switch-toggle-slider">
                        <span class="switch-on">
                            <i class="ti ti-check"></i>
                        </span>
                        <span class="switch-off">
                            <i class="ti ti-x"></i>
                        </span>
                    </span>
                </label>
            </div>
        </div>
        <div class="divider divider-dashed a_cacher">
            <div class="divider-text" style="font-size: 12pt;">
                <strong>
                    Période de traitement
                </strong>
            </div>
        </div>
        <div class="row a_cacher">
            <div class="fw-medium col-md-12">
                <label for="periode" class="form-label" style="font-size: 12pt;"><strong>Période * :</strong></label><br>
                <select id="periode" class="select2 form-select form-select-md">
                    @for($i=1; $i<=12; $i++)
                        <option value="{{$i}}">{{$i}} mois</option>
                    @endfor
                    <option value="a_vie">A vie</option>
                </select>
            </div>
        </div>
        <br>
        <div class="fw-medium col-md-12 bouton">
            <div id="boutons" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                <br>
                <center>
                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="valide_renouvellement();" type="button" class="btn rounded-pill btn-success waves-effect">
                        Valider
                        <i class="ti ti-check me-1"></i>
                    </button>
                </center>
                <br>
            </div>
        </div>
    </div>
</div>

<div id="div_retour_renouv_data" style="overflow:auto; width:100%;"></div>

<input type="hidden" value="{{$matricule ?? ''}}" id="matricule">
<input type="hidden" value="{{$pr_code ?? ''}}" id="pr_code">
<input type="hidden" id="action_preparation_renouvellement" value="{{('preparation_renouvellement')}}">

<script>
    $('.a_cacher').hide();
    $('.bouton').hide();
    renouvellement = "non";

    $('#renouvelable').click (function(){
        if($('#renouvelable').is(':checked'))
        {
            $(".a_cacher").show(250);
            $(".bouton").show(250);
            renouvellement = "oui";
        }
    });

    $('#non_renouvelable').click (function(){
        if($('#non_renouvelable').is(':checked'))
        {
            $(".a_cacher").hide(250);
            $(".bouton").show(250);
            renouvellement = "non";
        }
    });

    function valide_renouvellement()
    {
        var matricule = $("#matricule").val();
        var pr_code = $("#pr_code").val();
        var periode = $("#periode").val();

        $(".bouton").hide(80);
        $("#div_retour_renouv_data").html('<br><br><br><center>Veuillez patienter...</center>');

        var url = $("#action_preparation_renouvellement").val();
        $.ajax({
            url: url,
            data: {
                'matricule': matricule,
                'pr_code': pr_code,
                'periode': periode,
                'renouvellement': renouvellement
            },
            type: 'post',
            success: function(response){
                $("#div_retour_renouv_data").html(response);
                // $(".bouton").show(80);
                $("#btn_ferme_offcanvas")[0].click();
            },
            statusCode: {
                404: function() {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                        showConfirmButton: true,
                        timer: 15000,
                    })
                    return;
                }
            },
            error: function(x, xs, xt) {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        });
    }
</script>
