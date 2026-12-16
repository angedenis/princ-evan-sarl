<?php use App\Models\All_model; $all_model = new All_model(); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- Customer-detail Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-0 order-md-0">
            <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 2px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px">
                <div class="card-body">
                    <div class="info-container">
                        <table class="table table-bordered table-striped table-condensed" >
                            <thead>
                                <tr>
                                    <th><input type="radio" id="cocher"> Tout cocher</th>
                                    <th><input type="radio" id="decocher"> Tout décocher</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="info-container" style="height:260px; overflow: auto">
                        <table class="table table-bordered table-striped table-condensed" >
                            <thead>
                                <tr>
                                    <th style="width:45%">N° Règlement</th>
                                    <th style="width:50%">Montant à payer</th>
                                    <th style="width:5%" id='libtoutcoche'></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $i=0;
                                    $mont=0;
                                    $montexclu=0;
                                    $monttotal1=0;
                                    $montdepototal=0;
                                    $montsointotal=0;
                                    $numregle_all = '';
                                    foreach( $results as $value ) {
                                        echo "<tr>
                                                <td>".$value->numregle."</td>
                                                <td>".$value->montpaye."</td>
                                                <td><input type=\"hidden\" id=\"numregle\" value=".$value->numregle." >
                                                    <input type='checkbox' name='reglement[]' id='reglement'  class='checkbox' value='".$value->numregle."|".$value->montpaye."|".$value->montsoin."|".$value->montrejet."|".$value->montdepot."' >
                                                </td>
                                            </tr>";
                                        $mont=$mont+$value->montpaye;
                                        $montexclu=$montexclu+$value->montsoin;
                                        $monttotal1=$monttotal1+$value->montpaye;
                                        $montdepototal=$montdepototal+$value->montdepot;
                                        $montsointotal=$montsointotal+$value->montsoin;
                                        $numregle = $value->numregle;
                                        $numregle_all = $numregle_all.','.$value->numregle;
                                    }
                                    $numregle_all = rtrim(ltrim(trim($numregle_all),','),',') ;
                                ?>
                            </tbody>
                        </table>
                        <input type='hidden' name='' id='reglement_total' value="<?php echo $numregle."|".$montsointotal."|".$montexclu."|".$monttotal1."|".$montdepototal ?>" >
                        <input type='hidden' name='' id='reglement_total_2' value="<?php echo $numregle_all ?>" >
                    </div>
                </div>
            </div>
        </div>
        <!--/ Customer Sidebar -->
        <!-- Customer Content -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-1 order-md-1">
            <div class="card mb-4" id="">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="hide-columns"  id="affiche"  style="height:260px; width:100%; overflow: auto" >

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!--/ Customer Content -->
    </div>
        <div class="card mb-3">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-2 col-form-label">
                        <div class="mb-3">
                            <label for="date_cheque" class="form-label" style="font-size: 12pt;"><strong>Montant Depôt total</strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control vid resume" type="text" id="montdepototal" onkeypress="return activate_number(event);" disabled>
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="mb-3">
                            <label for="" class="form-label" style="font-size: 12pt;"><strong>Montant soin total</strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control vid resume" type="text" id="montsointotal" onkeypress="return activate_number(event);" disabled>
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="mb-3">
                            <label for="" class="form-label" style="font-size: 12pt;"><strong>Montant Depôt</strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control vid resume" type="text" id="montdepot" onkeypress="return activate_number(event);" disabled>
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="mb-3">
                            <label for="" class="form-label" style="font-size: 12pt;"><strong>Montant soin</strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control vid resume" type="text" id="monttotal" onkeypress="return activate_number(event);" disabled>
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="mb-3">
                            <label for="" class="form-label" style="font-size: 12pt;"><strong>Montant à payer</strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control vid resume" type="text" id="montpaye" onkeypress="return activate_number(event);" disabled>
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="mb-3">
                            <label for="" class="form-label" style="font-size: 12pt;"><strong>Montant Exclu</strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control vid resume" type="text" id="montexclu" onkeypress="return activate_number(event);" disabled>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-5 col-form-label">
                        <div class="mb-3">
                            <label for="date_cheque" class="form-label" style="font-size: 12pt;"><strong>Destinataire</strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control vid resume2" type="text" id="destinataire" value="{{ $infopresta[0]->libelcheq }}" disabled>
                        </div>
                    </div>
                    <div class="col-md-3 col-form-label">
                        <div class="mb-3">
                            <label for="" class="form-label" style="font-size: 12pt;"><strong>Adresse</strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control vid resume2" type="text" id="adresse" value="{{ $infopresta[0]->adresse }}" disabled>
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="mb-3">
                            <label for="" class="form-label" style="font-size: 12pt;"><strong>Net à payer </strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control vid resume2" type="text" id="mtsoin" onkeypress="return activate_number(event);" disabled>
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="mb-3">
                            <label for="" class="form-label" style="font-size: 12pt;"><strong>Total exclu</strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control vid resume2" type="text" id="mtexclu" onkeypress="return activate_number(event);" disabled>
                        </div>
                    </div>

                    <div class="col-md-5 col-form-label">
                        <div class="mb-3">
                            <label for="codbanq" class="form-label" style="font-size: 12pt;"><strong>Banque</strong></label>
                            <select id="codbanq" class="select2 form-select" data-allow-clear="true">
                                <option value="">Cliquez ici pour rechercher la banque</option>
                                @foreach($banques as $banque)
                                    <option value="{{$banque->codbanq}}">{{$banque->libbanq}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 col-form-label">
                        <div class="mb-3">
                            <label for="cni" class="form-label" style="font-size: 12pt;"><strong>Mandaté</strong></label>
                            <select id="cni" class="select2 form-select" data-allow-clear="true">
                                <option value=""></option>
                                @foreach($mandataires as $mandataire)
                                    <option value="{{$mandataire->cni}}">{{$mandataire->nomproc}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="mb-3">
                            <label for="" class="form-label" style="font-size: 12pt;"><strong>Date remboursement </strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control vid resume2" type="date" id="dateremb" >
                        </div>
                    </div>
                    <div class="col-md-2 col-form-label">
                        <div class="mb-3">
                            <label for="" class="form-label" style="font-size: 12pt;"><strong>Date chèque</strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control vid resume2" type="date" id="datecheque" value="{{ date('Y-m-d') }}" disabled>
                        </div>
                    </div>
                </div>
                <div class="divider">
                    <div class="divider-text">Règlement</div>
                </div>
                <div class="row">
                    <div class="col-md-4 col-form-label">
                        <div class="row mb-3">
                            <label class="col-sm-5 col-form-label" for="client"><strong>N° du chèque * :</strong></label>
                            <div class="col-sm-7">
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="numcheq">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-form-label">
                        <div class="row mb-3">
                            <label class="col-sm-5 col-form-label" for="client"><strong>Montant payé * :</strong></label>
                            <div class="col-sm-7">
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="mtcheq" onkeypress="return activate_number(event);" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-form-label">
                        <div class="row mb-3">
                            <label class="col-sm-5 col-form-label" for="client"><strong>Reliquat :</strong></label>
                            <div class="col-sm-7">
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="relicat" onkeypress="return activate_number(event);" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <div class="card mb-3">
        <div class="card-body">
            <div style="text-align: center;">
                <button onclick="save_reglement()"   type="button" class="btn btn-primary waves-effect waves-light"> Valider le règlement <i class="ti ti-check me-1"></i></button>
            </div>
        </div>
    </div>
    <input type="hidden" id="choix" value="">
</div>
<div id="retour_save" class="col-12"></div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script type="text/javascript">
	$('.hid').hide();
	$('#libtoutcoche').html('');

$('.checkbox').click (function(){
	var valeurs1 = [];
	var valeur = $(this).val();
	var res = valeur.split("|");
	$('#monttotal').val(res[2]);
	var afficher='oui';
	$('#montexclu').val(res[3]);
	$('#montpaye').val(res[1]);
	$('#montdepot').val(res[4]);
	var num =res[0];
	$('#libtoutcoche').html('');

  if($('.checkbox').is(':checked') ) //si cest cocher
  {
	var mont=0;
	var montexclu=0;
	var monttotal1=0;
	var montdepototal=0;
	var montsointotal=0;
	$('input:checked').each(function(){
		var valeur = $(this).val();
		var res = valeur.split("|");
		mont = mont*1 + res[1]*1;
		$('#mtsoin').val(mont);
		montexclu = montexclu*1 + res[2]*1;
		$('#mtexclu').val(montexclu);
		montdepototal=montdepototal*1 + res[4]*1;
		$('#montdepototal').val(montdepototal);

		montsointotal=montsointotal*1 + res[2]*1;
		$('#montsointotal').val(montsointotal);


		valeurs1.push(res[0]);
		$('#choix').val(valeurs1);
	});

  }
  else if($('.checkbox').is(':not(:checked)') ) //si cest decocher
  {
	$(":radio#cocher").prop('checked', false);
	    afficher='non';
		$('#mtsoin').val(0);
		$('#affiche').html('');
		$('#choix').val('');
		$('#montexclu').val(0);
		$('#monttotal').val(0);
		$('#mtexclu').val(0);
		$('#monttotal1').val(0);
  }

  //
//*****************AFFICHER LE TABLEAU DE DROITE/*********////
	if(afficher=='oui'){
        $("#affiche").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        var action = $("#action_recherche_detail_facture").val();
        var taille_tableau = valeurs1.length;

		 $.ajax({
			type: 'POST',
			url: action,
			data: {'numregle': num,'taille_tableau': taille_tableau},
			success: function(msg){
				$('#affiche').html(msg);
			   },
			error: function(){ alert("Erreur Serveur"); }
		  });
}else{
		$('#affiche').html('');
	}


//***********************************************************///


	$('#numcheq').focus(function()
	{
		$('#mtcheq').val($('#mtsoin').val());
		$('#relicat').val(0);
	});

$('#mtcheq').on("change paste keyup", function() {
   var mt = $('#mtsoin').val()*1;
   var mts = $('#mtcheq').val()*1;
   var res = mt - mts;
   $('#relicat').val(res);

});

});


// TOUT COCHER
$(":radio#cocher").click(function(){
$('#libtoutcoche').html('Tout est coché');
$(':checkbox.checkbox').prop('checked', true);
$(":radio#decocher").prop('checked', false);
	var mont=0;
	var montexclu=0;
	var monttotal1=0;
	var montdepototal=0;
	var montsointotal=0;

		var valeur = $('#reglement_total').val();
		var res = valeur.split("|");

		mont = res[3]*1;
		$('#mtsoin').val(mont);

		montexclu = res[2]*1;
		$('#mtexclu').val(montexclu);

		montdepototal=res[4]*1;
		$('#montdepototal').val(montdepototal);

		montsointotal=res[1]*1;
		$('#montsointotal').val(montsointotal);

		$('#monttotal').val(res[1]*1);

		var afficher='oui';
		$('#montexclu').val(res[2]*1);
		$('#montpaye').val(res[3]*1);
		$('#montdepot').val(res[4]*1);
		var num =res[0]*1;


		$('#choix').val($('#reglement_total_2').val());

		if(afficher=='oui'){
		    var codpresta =  $("#prestataire").val();
			var compagnie =  $("#compagnie").val();
			var mois =  $("#mois").val();
			var annee =  $("#annee").val();

			if((mois != '') && (annee != ''))
			{
				var periode_conso = annee+'-'+mois ;
			}else{
				var periode_conso = '' ;
			}

            $("#affiche").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

            var action = $("#action_recherche_detail_factures").val();

			 $.ajax({
				type: 'POST',
				url: action,
				data: { 'codpresta': codpresta, 'periode_conso': periode_conso, 'compagnie': compagnie},
				success: function(msg){

					$('#affiche').html(msg);
				   },
				error: function(){ alert("Erreur Serveur"); }

			  });
	}else{
	$('#affiche').html('');
}

	$('#numcheq').focus(function()
		{
			$('#mtcheq').val($('#mtsoin').val());
			$('#relicat').val(0);
		});

	$('#mtcheq').on("change paste keyup", function() {
	var mt = $('#mtsoin').val()*1;
	var mts = $('#mtcheq').val()*1;
	var res = mt - mts;
	$('#relicat').val(res);

	});
});
// TOUT DE-COCHER
$(":radio#decocher").click(function(){
		$(':checkbox.checkbox').prop('checked', false);
		$(":radio#cocher").prop('checked', false);
        $(":radio#decocher").prop('checked', false);
		afficher='non';
		$('#mtsoin').val(0);
		$('#affiche').html('');
		$('#choix').val('');
		$('#montexclu').val(0);
		$('#monttotal').val(0);
		$('#mtexclu').val(0);
		$('#monttotal1').val(0);
		/*$('#montpaye').val(0);
		$('#montdepot').val(0);
		$('#montdepototal').val(0);
		$('#montsointotal').val(0);*/

		$('#libtoutcoche').html('Tout est décoché');

});
// UNCHECK SI UNE CHECKBOX EST SELECTIONNEE
$(':checkbox.checkbox').click(function(){
$(":radio#cocher").prop('checked', false);
$(":radio#decocher").prop('checked', false);
});

</script>
