/**************************************************************************************************************************/
/******************************************        DEBUT JAVASCRIPT RESEAU          ***************************************/
/**************************************************************************************************************************/
$(document).ready(function () {


  $("#abbrev").focus();
  $("#numbon").focus();
  $("#numbon_codeaff").focus();
  $("#contact_patient").focus();

  $("#garanties").hide('slow');

  $("#baremes").hide('slow');

  $("#bloc_garantie").hide('slow');


  $('#type_parametrage').change(function(){

  	var type = $('#type_parametrage').val();

  	if(type == 'garanties')
  	{
  		$("#garanties").show('slow');
  		$("#baremes").hide('slow');

  		$("#bloc_garantie").show('slow');
  	}

  	if(type == 'baremes')
  	{
  		$("#baremes").show('slow');
  		$("#garanties").hide('slow')
  	}

  	if(type == '')
  	{
  		$("#garanties").hide('slow');
  		$("#baremes").hide('slow');

  		$("#bloc_garantie").hide('slow');
  	}

});

  

/////// Pour les recherches par autocomplete ////////////// DEBUT

    var url = $("#url").val() ;

    var codprestataire = $("#codprestataire").val() ;

	/////////////////////////

	$("#medecin").focusin(function(){
		
		$("#medecin").autocomplete({
              source: url+'/'+'medecin'+'/'+codprestataire,
            });

    });

    /////////////////////////

    var urllib = $("#urllib").val() ;

$("#nomassurefam").focusin(function(){

     $("#nomassurefam").autocomplete({
		
              source: urllib+'/'+'adherent',
    });

});

$("#libprod").focusin(function(){

     $("#libprod").autocomplete({
              source: urllib+'/'+'produit',
    });

});
 $("#libprod").focusout(function(){
    var nomVariable = $("#libprod").val();
    var decoup = nomVariable.split('|');
    var codprod = decoup[1];
    var libprod = decoup[0];
    $("#codprod").val(codprod);
    $("#libprod").val(libprod);

    }); 
    /////////////////////////

    var libpharmaprod = $("#pharmaprod").val() ;

	$("#pharmaprod").focusin(function(){
		
		$("#pharmaprod").autocomplete({
              source: url+'/'+'pharmaprod'+'/'+libpharmaprod,
            });

    });

	//////////////////////////////

	$("#medecin").focusout(function(){
    var nomVariable = $('#medecin').val();
    var decoup = nomVariable.split('|');
    var code = decoup[1];
    var libelle = decoup[0];
    $('#code').val(code);
    $('#libelle').val(libelle);

    });

	$("#nomcom").focusout(function(){
    var nomVariable = $('#nomcom').val();
    var decoup = nomVariable.split('|');
    var code = decoup[1];
    var libelle = decoup[0];
	$('#codecom').val(code);
	$('#nomcom').val(libelle);
    
    });

/////// Pour les recherches par autocomplete ////////////// FIN


function autoSearch(input1,input2,table) {
	
	 $("#"+input1).focusin(function(){
		$("#"+input1).autocomplete({
			source: url+'/'+table+'/'+input1+'/'+input2,
		});
    });

  //////////////////////////////

  $("#"+input1).focusout(function(){
    var nomVariable = $("#"+input1).val();
    var decoup = nomVariable.split('|');
    var code = decoup[0];
    var libelle = decoup[1];
    $("#"+input1).val(code);
    $("#"+input2).val(libelle);

    });
	
}
	
//autosearch pour un champ en retour sur une seule table
function autoSearchTable(input,table){
    
	 $("#"+input).focusin(function(){ 
    	$("#"+input).autocomplete({
              source: url+'/'+table,
      });
  	});	
}
	

	
//AUTOCOMPLETION POUR PRESTATAIRE///////////////////////
	// 1 par codpresta
autoSearch('codpresta','nompresta','presta');	
	// 1 par nompresta
autoSearch('nompresta','codpresta','presta');	
///FIN/////////////////////////////////////////////////////
	
//AUTOCOMPLETION POUR ADHERENT///////////////////////
	// 1 par matricule 
autoSearch('matricule','nomassure','adherent');	
	// 1 par nomassure
autoSearch('nomassure','matricule','adherent');	
	// 1 par nomassure
autoSearch('nomcom','codcom','commerciaux');
	// 1 par nomassure
autoSearch('nomcli','numcli','client');
///FIN/////////////////////////////////////////////////////
autoSearch('libgaran','codgaran','garantie');	
///FIN/////////////////////////////////////////////////////
autoSearchTable('table1','structure_bd');	
///FIN/////////////////////////////////////////////////////
autoSearchTable('table2','structure_bd');
///FIN///////////////////////////////////////////////////// 
	// 1 par matricule 
autoSearch('pr_nom','pr_code','pharmaprod');	
	
autoSearch('libaff','codeaff','affection');	
	
	
////////////////////////
    $("#valide_montant").click(function(event){
    
           event.preventDefault();

           if($('#montant').val() == 0)
           {
           	 $.alert("Nous vous informons que le présent bon ne sera pas facturé. Veuillez contacter SOGEMAD si vous contestez se fait avant d'enregistrer ce bon.")
           }

           $('#etape_valide_bon').hide('slow');

           $('#etape_valide_bon').show('slow');
    });

    ////////////////////////
    $("#confirme_bon").click(function(event){
    
           event.preventDefault();

           $('#etape_infos_assure').hide('slow');

           $('#etape_renseignement_bon').hide('slow');

           $('#etape_renseignement_bon').show('slow');
    });


	
	
	
	
//** ACTIONS JQUERY DANS LE PROCESSUS DE FACTURATION *****//
	
	


//$('.consulter').hide();	/
$('#chargement').hide();
$('#choixpresta').hide();
$('#typebons').hide();

	
var codpresta = $('#connecte').val();
if (codpresta == 1)
{
	$('#choixpresta').show();
	
}
var coupe = $('#coupe').val();
if ((coupe == 'p')||(coupe == 'P'))
{
	$('#typebons').show();
	
}

$("#nompresta").focusout(function() { 
	
	var codpresta = $("#codpresta").val();
	var part = codpresta.split('|');
	var coupe = part[0].substr(-1);
	if(coupe=='P'){
		$('#typebons').show(400);
	}else{
		$('#typebons').hide(400);
	}
	$('#divdetails').hide(400);
});
	
$("#codpresta").focusout(function() {
	
	var codpresta = $(this).val();
	var part = codpresta.split('|');
	var coupe = part[0].substr(-1);
	if(coupe=='P'){
		$('#typebons').show(400);
	}else{
		$('#typebons').hide(400);
	}
	$('#divdetails').hide(400);
});
	
		
$("#btnval").click(function() {
	
		$('#divdetails').hide();
		window.location.href = "#page-header";	
});


	
//****   // /  /  *** * FIN  *** **** ** ** ** ***  */ // / 
	
	function activate(e)
	{
		if( 47 < e.which && e.which< 58 || e.which ==8 || e.which ==0) 
		{
		 e.alert('0k');
		 return false;
		}
		else
		{
			e.preventDefault();
			return false;
		} 
	}
	////////////////////////////////////////
	$('#autre_assure').hide();

	$('#meme_assure').hide();

	$("#autre_assure").click(function() {

		var action   = $('#_autre').val();
		
			$('#autre_assure').hide();

			$('#meme_assure').hide();

			window.location.href = action;	
	});

	$("#meme_assure").click(function() {

			$('#form_envoi_demande')[0].reset();
			
			$('#autre_assure').hide();

			$('#meme_assure').hide();

			$('#etape_renseignement').show('slow');

			$('#etape_medecin').show('slow');

			$('#etape_choix').show('slow');

			$('#contact_patient').val($('#contact').val());
	});


////// JS DE ENVOI DINFORMATION	
$('.indexer').hide();	
$('#indexer').click(function(){
	$('.indexer').show(400);
});	
$('.nonindexer').click(function(){
	$('.indexer').hide(400);
});	
var indexeshow = $("#indexeshow").val();
	if(indexeshow=='oui'){
		alert(indexeshow);
		$('.indexer').show(400);
}
function blink_text() {
    $('.newinfo').fadeOut(800);
    $('.newinfo').fadeIn(800);
}
setInterval(blink_text, 1000);
	
});
/**************************************************************************************************************************/
/******************************************        FIN JAVASCRIPT RESEAU          *****************************************/
/**************************************************************************************************************************/



/**************************************************************************************************************************/
/******************************************        DEBUT JAVASCRIPT SIEGE         *****************************************/
/**************************************************************************************************************************/
//AUTOCOMPLETE PERSONNEL OU COMMERCIAUX
$("#nomBeneficiaire").focusin(function(){
		$("#nomBeneficiaire").autocomplete({
              source: url+'/'+'medecin'+'/'+codprestataire,
        });
    });


/**************************************************************************************************************************/
/******************************************        FIN JAVASCRIPT SIEGE          ******************************************/
/**************************************************************************************************************************/