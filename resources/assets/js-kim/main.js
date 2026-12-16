
function verif_num(champ){
  var chiffres = new RegExp('[0-9]');
  for(x = 0; x < champ.value.length; x++){
    verif = chiffres.test(champ.value.charAt(x));
    if(verif == false){
      champ.value = champ.value.substr(0,x) + champ.value.substr(x+1,champ.value.length-x+1); x--;
    }
  }
}
function verif_char(champ){
  var caracter = new RegExp("[a-zA-Z0-9 .'-]");
  for(x = 0; x < champ.value.length; x++){
    verif = caracter.test(champ.value.charAt(x));
    if(verif == false){
      champ.value = champ.value.substr(0,x) + champ.value.substr(x+1,champ.value.length-x+1); x--;
    }
  }
}
function resultat(hasError, msgError){
  if(!hasError){
    var type = 'success';
    var title = 'Félicitation !';
  }else{
    var type = 'error';
    var title = 'Erreur !';
  }
  swal(title, msgError, type);
}
// window resize
$(window).resize(function(){
  var scrollH = $(window).height();
  $('#right-sidebar .tab-content').slimScroll({
    height: scrollH - 45
  });
  $('.page-sidebar-fixed .page-sidebar-menu').slimScroll({
    height: scrollH - 45
  });
});
/*
$(document).ready(function(){
  $('.form_datetime').datetimepicker({
    language: 'fr',
    weekStart: 1,
    todayBtn: 1,
    autoclose: 1,
    todayHighlight: 1,
    startView: 2,
    forceParse: 0,
    showMeridian: 0
  });
  $('.form_date').datetimepicker({
    language: 'fr',
    weekStart: 1,
    todayBtn: 1,
    autoclose: 1,
    todayHighlight: 1,
    startView: 2,
    minView: 2,
    forceParse: 0
  });
  $('.form_time').datetimepicker({
    language: 'fr',
    weekStart: 1,
    todayBtn: 1,
    autoclose: 1,
    todayHighlight: 1,
    startView: 1,
    minView: 0,
    maxView: 1,
    forceParse: 0
  });
  var callbacks_list = $('.demo-callbacks ul');
  $('input.iCheck').on('ifCreated ifClicked ifChanged ifChecked ifUnchecked ifDisabled ifEnabled ifDestroyed', function(event){
    callbacks_list.prepend('<li><span>#' + this.id + '</span> is ' + event.type.replace('if', '').toLowerCase() + '</li>');
  }).iCheck({
    checkboxClass: 'icheckbox_square-blue',
    radioClass: 'iradio_square-blue',
    increaseArea: '20%'
  });
});*/
//Bouton Close
$(document).on('click', '.close', function(){
  location.reload();
});
//Bouton Confirme
$(document).on('click', '.confirm', function(){
  location.reload();
});
//Tous cocher
$('#checkAll').on('ifChecked', function(event){
  $(this).parents('.form-group').siblings().find('input:checkbox').each(function(){
    $(this).parent().addClass('checked').removeClass('disabled');
    $(this).attr('checked', 'checked').removeAttr('disabled');
  });
});
$('#checkAll').on('ifUnchecked', function(event){
  $(this).parents('.form-group').siblings().find('input:checkbox').each(function(){
    $('.show').parent().removeClass('checked');
    $('.show').removeAttr('checked');
    $('.check').parent().addClass('disabled').removeClass('checked');
    $('.check').removeAttr('checked').attr('disabled', 'disabled');
  });
});
$('#checkTout').click(function() 
{   // on cherche les checkbox à l'intérieur de l'id  'first'
      var first = $("#first").find(':checkbox'); 
      if(this.checked)
      { // si 'checkAll' est coché
          first.prop('checked', true); 
      }
      else
      { // si on décoche 'checkAll'
          first.prop('checked', false);          
      }  
    /*
    var n = $("#first input:checked").length; // Contrôle nombre checked
    var b = n*1;
    $('#nbre').val(b); */      
});
//Cocher afficher
$('.show').on('ifChecked', function(event){
  $(this).parents('.checkbox-inline').siblings().find('input:checkbox').each(function(){
    $(this).parent().addClass('checked').removeClass('disabled');
    $(this).attr('checked', 'checked').removeAttr('disabled');
  });
});
$('.show').on('ifUnchecked', function(event){
  $(this).parents('.checkbox-inline').siblings().find('input:checkbox').each(function(){
    $(this).parent().addClass('disabled').removeClass('checked');
    $(this).removeAttr('checked').attr('disabled', 'disabled');
    $('#checkAll').parent().removeClass('checked');
    $('#checkAll').removeAttr('checked');
  });
});
//Cocher un champ
$('.check').on('ifChecked', function(event){
  $(this).attr('checked', 'checked');
});
$('.check').on('ifUnchecked', function(event){
  $(this).removeAttr('checked');
  $('#checkAll').parent().removeClass('checked');
  $('#checkAll').removeAttr('checked');
});
//Show Password
$('#viewPass').on('ifChecked', function(event){
  $(this).parents('.form-group').siblings().find('input:password').each(function(){
    $(this).attr('type', 'text');
  });
});
$('#viewPass').on('ifUnchecked', function(event){
  $(this).parents('.form-group').siblings().find('input:text').each(function(){
    $(this).attr('type', 'password');
  });
});
//Cocher Homme
$('.homme').on('ifChecked', function(event){
  $(this).attr('checked', 'checked');
  $('.femme').removeAttr('checked');
});
//Cocher Femme
$('.femme').on('ifChecked', function(event){
  $(this).attr('checked', 'checked');
  $('.homme').removeAttr('checked');
});
//Bouton Entrée
$('.requiredField').keypress(function(e){
  if(e.which == 13){
    $(this).parent().siblings('#submit_log').trigger('click');
  }
});
//Show Password
$('.viewPass').on('click', function(){
  var pwd = $('.password');
  if(pwd.attr('type') === 'password'){
    pwd.attr('type', 'text');
    $(this).removeClass('fa-eye-slash').addClass('fa-eye');
  }else{
    pwd.attr('type', 'password');
    $(this).removeClass('fa-eye').addClass('fa-eye-slash');
  }
});

$('.frmpassword').hide();

$('.msgError').hide();
//Form Login
$('.frmlogin').on('click', function(e){
  e.preventDefault();
  $('#frmlogin').show();
  $('#msgError').html('');
  $('#frmnewpass').hide();
  $('#frmpassword').hide();
  $('#frmlogin')[0].reset();
  $('.requiredField').removeClass('fieldError');
});
//Form Login
$('.frmpassword').on('click', function(e){
  e.preventDefault();
  $('#frmlogin').hide();
  $('#msgError').html('');
  $('#frmpassword').show();
  $('#frmpassword')[0].reset();
  $('.requiredField').removeClass('fieldError');
});
$(document).on('change', '#idCat', function(e){
  e.stopImmediatePropagation();
  var idCat = $(this).val();
  if(idCat != 2){
    $('.activite').removeClass('requiredField fieldError');
  }else{
    $('.activite').addClass('requiredField');
  }
});
$('input[type="file"]').on('change', function(){
  $('#msgError').html('');
  $('.file').removeClass('not-active').addClass('btn-success').html(btn);
  var value = $(this).val();
  if(value != ''){
    var btn = $('#btn').val();
    var widthMin = $('#width').val();
    var heightMin = $('#height').val();
    var imgObj = $(this)[0].files[0];
    var iSize = imgObj.size;
    var file = value.toLowerCase();
    var iExt = file.substr((file.lastIndexOf('.')+1));
    var ValidImageTypes = ['jpg', 'jpeg', 'png'];
    $('.file').addClass('not-active').html(btn);
    var _URL = window.URL || window.webkitURL;
    var img = new Image();
    img.src = _URL.createObjectURL(imgObj);
    img.onload = function(){
      var imgwidth = this.width;
      var imgheight = this.height;
      if($.inArray(iExt, ValidImageTypes) < 0){
        $('#msgError').html('Le type de fichier joint n’est pas autorisé, utiliser le format recommandé.');
      }else if(iSize > 2000000){
        $('#msgError').html('La taille du fichier chargé doit être inférieure ou égale à 2Mo.');
      }else if(!((imgwidth > imgheight)&&(imgwidth >= widthMin)&&(imgheight >= heightMin))){
        $('#msgError').html('Les dimensions de l’image sont trop petites.');
      }else{
        $('.file').removeClass('not-active').addClass('btn-success').html(btn);
      }
    };
  }
});
//Image Profil
$('.imgprofil').on('click', function(e){
  e.preventDefault();
  var btn = $('#btn').val();
  var dataString = 'id='+ $(this).attr('data-h');
  $.ajax({
    type: 'POST',
    data: dataString,
    url: base_url +'ajax/Imgprofil',
    beforeSend: function(){
      $('.gifloader').show();
    },
    success:function(response){
      $('.gifloader').hide();
      $('#resultat').html(response);
    }
  });
});
$(document).on('change', '#idPup', function(e){
  e.stopImmediatePropagation();
  var btn = $('#btn').val();
  var dataString = 'idPup='+ $('#idPup').val();
  $.ajax({
    type: 'POST',
    data: dataString,
    url: base_url +'ajax/Pupitres',
    beforeSend: function(){
      $('#submit_btn').addClass('not-active').html('<i class="fa fa-spinner fa-pulse"></i> Veuillez patienter...');
    },
    success:function(response){
      $('#pupitre').val(response);
      $('#submit_btn').removeClass('not-active').addClass('btn-success').html(btn);
    }
  });
});

$(document).on('change', '#idAns', function(e){
  e.stopImmediatePropagation();
  var idAns = $('#idAns').val();
  var idRol = $('#idRol').val();
  var idUsr = $('#idUsr').val();
  var btn = $('#btn').val();
  Listans(idAns, idRol, idUsr, btn);
});
function Listans(idAns, idRol, idUsr, btn){
  var dataString = 'idAns='+ idAns +'&idRol='+ idRol +'&idUsr='+ idUsr;
  $.ajax({
    type: 'POST',
    data: dataString,
    url: base_url +'ajax/Listans',
    beforeSend: function(){
      $('#submit_btn').addClass('not-active').html('<i class="fa fa-spinner fa-pulse"></i> Veuillez patienter...');
    },
    success:function(response){
      var splitter = response.split('|');
      $('#ListRol').html(splitter[0]);
      $('#ListUsr').html(splitter[1]);
      $('#submit_btn').removeClass('not-active').addClass('btn-success').html(btn);
    }
  });
}

function Listselect(table,namePg){
  var dataString = 'id='+ table ;
  $.ajax({
    type: 'POST',
    data: dataString,
    url: base_url +'ajax/namePg',
    success:function(response){
      $('#search_liste').html(response);
    }
  });
}

$('#idAns').on('change', function(){
  Listinfos($('#idAns').val(), $('#namePg').val(), 1);
});

$('#sourcelist').on('change', function(){
    Listinfos($('#sourcelist').val(), $('#namePg').val(), 2);
});

$('#codeassurance').on('change', function(){
  Listinfos($('#codeassurance').val(), $('#namePg').val(), 2);
});

$('#patient_id').on('change', function(){

            var patient_id = $(this).val();

            if(patient_id == '')
            {
              alert('Veuillez choisir un patient avant de poursuivre.');
              return false;
            }

    $.ajax({
        url: base_url + 'facture_medicament/getTauxCouverture',
        type: 'post',
        data: {patient_id : patient_id},
        dataType: 'json',
        success:function(response) {
          
          $('#taux_couverture').val(response.valeurtaux);
          
          subAmount();
        }, // /success
        error: function (jqXHR, textStatus, errorThrown)
            {
              alert(jqXHR);
              alert(textStatus);
              alert(errorThrown);
                alert('Erreur survenue dans le processus');
            }
      }); // /ajax function to fetch the product data 

});


$(document).on('click', '.numPg', function(e){
  e.preventDefault();
  e.stopImmediatePropagation();
  Listinfos($('#idAns').val(), $('#namePg').val(), $(this).attr('data-h'));
});

function Listinfos_(idAns, namePg, numPg){
   
 
  if(idAns != 0){

    manageTable = $('#manageTable').DataTable({
                        'retrieve': true,
                        'ajax': base_url+'ajax/'+namePg+'/'+idAns+'/'+numPg,
                        'processing': true,
                        'language': {
                            'loadingRecords': '&nbsp;',
                            'processing': 'Chargement des données en cours...'
                        },
                        'order': []
                      });

    manageTable = $('#manageTable').DataTable({
                        'destroy': true,
                        'ajax': base_url+'ajax/'+namePg+'/'+idAns+'/'+numPg,
                        'processing': true,
                        'language': {
                          'loadingRecords': '&nbsp;',
                            'processing': 'Chargement des données en cours...'
                        },
                        'order': []
                      });
  }

}

function ListCons(table_1,namePg_1,option){
  if(table_1 != 0){

    manageTableCons = $('#manageTableCons').DataTable({
                        'retrieve': true,
                        'ajax': base_url+'ajax/'+namePg_1+'/'+table_1+'/'+option,
                        'processing': true,
                        'language': {
                            'loadingRecords': '&nbsp;',
                            'processing': 'Chargement des données en cours...'
                        },
                        'order': []
                      });

    manageTableCons = $('#manageTableCons').DataTable({
                        'destroy': true,
                        'ajax': base_url+'ajax/'+namePg_1+'/'+table_1+'/'+option,
                        'processing': true,
                        'language': {
                          'loadingRecords': '&nbsp;',
                            'processing': 'Chargement des données en cours...'
                        },
                        'order': []
                      });
  }

}

function ListRdv(table_2,namePg_2,option){
  if(table_1 != 0){

    manageTableRdv = $('#manageTableRdv').DataTable({
                        'retrieve': true,
                        'ajax': base_url+'ajax/'+namePg_2+'/'+table_2+'/'+option,
                        'processing': true,
                        'language': {
                            'loadingRecords': '&nbsp;',
                            'processing': 'Chargement des données en cours...'
                        },
                        'order': []
                      });

    manageTableRdv = $('#manageTableRdv').DataTable({
                        'destroy': true,
                        'ajax': base_url+'ajax/'+namePg_2+'/'+table_2+'/'+option,
                        'processing': true,
                        'language': {
                          'loadingRecords': '&nbsp;',
                            'processing': 'Chargement des données en cours...'
                        },
                        'order': []
                      });
  }

}

function ListBioImg(table_3,namePg_3,option){
  if(table_3 != 0){

    manageTableBioImg = $('#manageTableBioImg').DataTable({
                        'retrieve': true,
                        'ajax': base_url+'ajax/'+namePg_3+'/'+table_3+'/'+option,
                        'processing': true,
                        'language': {
                            'loadingRecords': '&nbsp;',
                            'processing': 'Chargement des données en cours...'
                        },
                        'order': []
                      });

    manageTableBioImg = $('#manageTableBioImg').DataTable({
                        'destroy': true,
                        'ajax': base_url+'ajax/'+namePg_3+'/'+table_3+'/'+option,
                        'processing': true,
                        'language': {
                          'loadingRecords': '&nbsp;',
                            'processing': 'Chargement des données en cours...'
                        },
                        'order': []
                      });
  }

}



/*function Listinfos(idAns, namePg, numPg){
  if(idAns != 0){

    $('#resultdata, .numPg').html('');
    var dataString = 'idAns='+ idAns +'&numPg='+ numPg;

    $.ajax({
      type: 'POST',
      data: dataString,
      url: base_url +'ajax/'+ namePg,
      beforeSend: function(){
        $('.Imgloader').addClass('ellipsis');
      },
      success:function(response){
        $('.Imgloader').removeClass('ellipsis');
        var splitter = response.split('*');

        
        $('#resultdata').html(splitter[0]);
        $('.numPg').html(splitter[1]);

      }
    });
  }
}*/
//Ajout/Modification de Pages
$(document).on('click', '.addmod', function(e){
  e.preventDefault();
  e.stopImmediatePropagation();

  var datasT = $(this).attr('data-h');
  var splitter = datasT.split('|');
  var dataString = 'id='+ splitter[0];
  
  $.ajax({
      type: 'POST',
      data: dataString,
      url: base_url +'ajax/'+ splitter[1],
      beforeSend: function(){
        $('.gifloader').show();
      },
      success:function(response){
        $('.gifloader').hide();
        
        $('#resultat').html(response);
      }
  });
});
//Exploitation
$(document).on('click', '.status', function(e){
  e.preventDefault();
  e.stopImmediatePropagation();
  var status = $(this);
  var datasT = status.attr('data-h'); 
  var splitter = datasT.split('|');
  var dataString = 'id='+ splitter[0] +'&typ='+ splitter[1] +'&val=0';
  $.ajax({
    type: 'POST',
    data: dataString,
    url: base_url +'ajax/Status',
    beforeSend: function(){
      status.children().removeClass('fa-check-square-o fa-ban').addClass('fa-spinner fa-pulse text-muted');
      status.parents().prev('.center').children().removeClass('text-danger text-success').addClass('default').html('En attente');
    },
    success:function(response){
      console.log(response);
      var splitter = response.split('|');
      if(splitter[0] == 0){
        var color = 'text-danger';
        var msg = 'Désactivé';
        var icone = 'fa-ban';
      }else{
        var color = 'text-success';
        var msg = 'Activé';
        var icone = 'fa-check';
      }
      status.children().removeClass('fa-spinner fa-pulse text-muted').addClass(icone);
      status.parents().prev('.center').children().removeClass('default').addClass(color).html(msg);
    }
  });
});
//Suppression de Pages
$(document).on('click', '.delete', function(e){
  e.preventDefault();
  e.stopImmediatePropagation();
  var datasT = $(this).attr('data-h');
  var splitter = datasT.split('|');
  $('#idData').val(splitter[0]);
  $('#typData').val(splitter[1]);
});
//Delete
$('#submit_status').on('click', function(e){
  e.preventDefault();
  var datasT = new FormData();
  $('.frmstatus').find('input').each(function(){
    datasT.append(this.name, $(this).val());
  });
  
  $.ajax({
    type: 'POST',
    data: datasT,
    contentType: false, 
    processData: false,
    url:base_url +'ajax/Status',
    beforeSend: function(){
      $('.popstat').hide();
      $('#submit_status').addClass('not-active').html('<i class="fa fa-spinner fa-pulse"></i> Veuillez Patienter...');
    },
    success:function(response){
      console.log(response);
      var splitter = response.split('|');
      if(splitter[0] != 0) hasError = false;
      else hasError = true;
      resultat(hasError, splitter[1]);
    }
  });
});
//Connexion
$('#submit_log').on('click', function(e){
  e.preventDefault();
  base_url = $('#base_url').val();
  var hasError = false;
  $('#msgError').html('');
  $('#msgError').hide();
  var dataString = new FormData();

  $('#frmlogin').find('input').each(function(){
    dataString.append(this.name, $(this).val());
  });
  $('.requiredField').parent().removeClass('fieldLog');
  $('#frmlogin .requiredField').each(function(){
    if(jQuery.trim($(this).val()) === ''){
      $(this).parent().addClass('fieldLog');
      $('.msgError').show();
      $('#msgError').html('Veuillez renseigner les champs obligatoires.'+'<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span class="fa fa-times"></span></button>');
      hasError = true;
    }
  });
  if(!hasError){

    $.ajax({
      type: 'POST',
      data: dataString,
      contentType: false, 
      processData: false,
      url: base_url +'ajax/Frmlogin',
      beforeSend: function(){
        $('#submit_log').addClass('not-active').html('<i class="fa fa-spinner fa-pulse"></i> Veuillez patienter...');
      },
      success:function(response){
        console.log(response);
        var splitter = response.split('|');
        if(splitter[0] == 1){
          $('#msgError').hide();
          location.href = splitter[2];
        }else{
          $('#submit_log').removeClass('not-active').addClass('red').html('Connexion');
          $('.requiredField').addClass('fieldError');
          $('.msgError').show();
          $('#msgError').html(splitter[1]+'<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>');
        }
      }
    });
  }
});
//Add/Mod
$(document).on('click', '#submit_btn', function(e){
  e.preventDefault();
  e.stopImmediatePropagation();
  var value = '';
  var check = false;
  var hasError = false;
  $('#msgError').html('');
  var btn = $('#btn').val();
  var datasT = new FormData();
  $('.formulaire').find('input, select, textarea').each(function(){
    if($(this).is(':input:file')){
      if($(this).val() !== ''){
        datasT.append(this.name, $(this)[0].files[0]);
      }
    }else if($(this).is(':checkbox')){
      if($(this).is(':checked')){
        datasT.append(this.name, $(this).val());
        check = true;
      }
    }else if($(this).is(':radio')){
      if($(this).is(':checked')){
        datasT.append(this.name, $(this).val());
        check = true;
      }
    }else{ 
      datasT.append(this.name, $(this).val()); 
    }

  });

  

  $('.requiredField').removeClass('fieldError');
  $('.formulaire .requiredField').each(function(){
    if(jQuery.trim($(this).val()) === ''){
      $('#msgError').html('Veuillez renseigner les champs obligatoires !');
      $(this).addClass('fieldError');
      hasError = true;
    }else if((!hasError)&&($(this).hasClass('iCheck'))){
      if(!check){
        $('#msgError').html('<strong>Veuillez cocher au moins une case !</strong>');
        hasError = true;
      }
    }
  });
  $('.formulaire .number').each(function(){
    if(!hasError){
      if((jQuery.trim($(this).val()) != '')&&($(this).val().length < 8)){
        $('#msgError').html('Numéro de téléphone non valide.');
        $(this).addClass('fieldError');
        hasError = true;
      }
    }
  });
  $('.formulaire .email').each(function(){
    if(!hasError){
      value = jQuery.trim($(this).val());
      var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
      if((value != '')&&(!emailReg.test(value))){
        $(this).addClass('fieldError');
        $('#msgError').html('Adresse Email non valide.');
        hasError = true;
      }
    }
  });
  $('.formulaire .password').each(function(){
    if(!hasError){
      if($('#new_password').val() !== $('#conf_password').val()){
        $('#msgError').html('Les mots de passe ne sont pas identiques.');
        $('#new_password, #conf_password').addClass('fieldError');
        hasError = true;
      }else if($(this).val().length < 5){
        $('#msgError').html('Le mot de passe doit être supérieur à 5 caractères.');
        $(this).addClass('fieldError');
        hasError = true;
      }
    }
  });
  $('.formulaire .hours').each(function(){
    if(!hasError){
      value = jQuery.trim($(this).val());
      var hoursReg = /^(2[0-3]|[01][0-9]):[0-5][0-9]$/;
      if((value != '')&&(!hoursReg.test(value))){
        $('#msgError').html('Heure saisi non valide.');
        $(this).addClass('fieldError');
        hasError = true;
      }
    }
  });

  if(!hasError){
    
    $.ajax({
      type: 'POST',
      data: datasT,
      contentType: false, 
      processData: false,
      url: base_url +'ajax/AddModData',
      beforeSend: function(){
        $('#submit_btn').addClass('not-active').html('<i class="fa fa-spinner fa-pulse"></i> Veuillez patienter...');
      },
      success:function(response){
        console.log(response);
        var splitter = response.split('|');
        if(splitter[0] == 1){
          $('.popresult').hide();
          swal('Félicitation !', splitter[1], 'success');
        }else{
          $('#msgError').html(splitter[1]);
          $(splitter[2]).addClass('fieldError');
          $('#submit_btn').removeClass('not-active').addClass('btn-success').html(btn);
        }
      },
      error:function(){alert("Erreur Serveur"); }
    });
  }
});

//Add/Mod
$(document).on('click', '#submit_btn_2', function(e){
  e.preventDefault();
  e.stopImmediatePropagation();
  var value = '';
  var check = false;
  var hasError = false;
  $('#msgError_2').html('');
  var btn = $('#btn_2').val();
  var datasT = new FormData();
  $('.formulaire_2').find('input, select, textarea').each(function(){
    if($(this).is(':input:file')){
      if($(this).val() !== ''){
        datasT.append(this.name, $(this)[0].files[0]);
      }
    }else if($(this).is(':checkbox')){
      if($(this).is(':checked')){
        datasT.append(this.name, $(this).val());
        check = true;
      }
    }else if($(this).is(':radio')){
      if($(this).is(':checked')){
        datasT.append(this.name, $(this).val());
        check = true;
      }
    }else{ 
      datasT.append(this.name, $(this).val()); 
    }
  });

  

  $('.requiredField2').removeClass('fieldError');
  $('.requiredField').removeClass('fieldError');
  $('.formulaire_2 .requiredField').each(function(){
    if(jQuery.trim($(this).val()) === ''){
      $('#msgError_2').html('Veuillez renseigner les champs obligatoires !');
      $(this).addClass('fieldError');
      hasError = true;
    }else if((!hasError)&&($(this).hasClass('iCheck'))){
      if(!check){
        $('#msgError_2').html('<strong>Veuillez cocher au moins une case !</strong>');
        hasError = true;
      }
    }
  });
  $('.formulaire_2 .requiredField2').each(function(){
    if(jQuery.trim($(this).val()) === ''){
      $('#msgError_2').html('Veuillez renseigner les champs obligatoires !');
      $(this).addClass('fieldError');
      hasError = true;
    }else if((!hasError)&&($(this).hasClass('iCheck'))){
      if(!check){
        $('#msgError_2').html('<strong>Veuillez cocher au moins une case !</strong>');
        hasError = true;
      }
    }
  });
  $('.formulaire_2 .number').each(function(){
    if(!hasError){
      if((jQuery.trim($(this).val()) != '')&&($(this).val().length < 8)){
        $('#msgError_2').html('Numéro de téléphone non valide.');
        $(this).addClass('fieldError');
        hasError = true;
      }
    }
  });
  $('.formulaire_2 .email').each(function(){
    if(!hasError){
      value = jQuery.trim($(this).val());
      var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
      if((value != '')&&(!emailReg.test(value))){
        $(this).addClass('fieldError');
        $('#msgError_2').html('Adresse Email non valide.');
        hasError = true;
      }
    }
  });
  $('.formulaire_2 .password').each(function(){
    if(!hasError){
      if($('#password2').val() !== $('#password3').val()){
        $('#msgError_2').html('Les mots de passe ne sont pas identiques.');
        $('#password2, #password3').addClass('fieldError');
        hasError = true;
      }else if($(this).val().length < 5){
        $('#msgError_2').html('Le mot de passe doit être supérieur à 5 caractères.');
        $(this).addClass('fieldError');
        hasError = true;
      }
    }
  });
  $('.formulaire_2 .hours').each(function(){
    if(!hasError){
      value = jQuery.trim($(this).val());
      var hoursReg = /^(2[0-3]|[01][0-9]):[0-5][0-9]$/;
      if((value != '')&&(!hoursReg.test(value))){
        $('#msgError_2').html('Heure saisi non valide.');
        $(this).addClass('fieldError');
        hasError = true;
      }
    }
  });
  if(!hasError){

    $.ajax({
      type: 'POST',
      data: datasT,
      contentType: false, 
      processData: false,
      url: base_url +'ajax/AddModData',
      beforeSend: function(){
        $('#submit_btn').addClass('not-active').html('<i class="fa fa-spinner fa-pulse"></i> Veuillez patienter...');
      },
      success:function(response){
        console.log(response);
        var splitter = response.split('|');
        if(splitter[0] == 1){
          $('.popresult').hide();
          swal('Félicitation !', splitter[1], 'success');
        }else{
          $('#msgError_2').html(splitter[1]);
          $(splitter[2]).addClass('fieldError');
          $('#submit_btn').removeClass('not-active').addClass('btn-success').html(btn);
        }
      }
    });
  }
});