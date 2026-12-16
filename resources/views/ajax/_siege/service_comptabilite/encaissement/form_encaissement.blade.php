
<style>
    .ui-autocomplete{
        max-height: 300px !important;
        overflow-y: auto !important;
    }
</style>
@if(count($infos_ouverture_fermeture_caisse) === 2)
<div class="container-xxl flex-grow-1 container-p-y bg-light" style="min-height: 100vh;">
    <div class="col-12">
        <div class="card mb-4 shadow-lg border-0" style="background: #f8fbfd; border-radius: 12px;">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div class="col-md-12">
                            <div class="alert alert-info d-flex align-items-center shadow-sm" role="alert" style="font-size: 1.1rem;">
                                <span class="alert-icon text-info me-2">
                                <i class="ti ti-barcode ti-xs"></i>
                                </span>
                                La caisse a été clôturée aujourd'hui. Aucune autre opération ne peut être effectuée aujourd'hui.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<div class="container-xxl flex-grow-1 container-p-y bg-light" style="min-height: 100vh;">
    <div class="row">
        <div class="col-md-12 mb-4" style="font-size: 18pt; font-weight: 600; letter-spacing: 1px;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-barcode'></i>
            {{@$bandeau}}
            @if(count($infos_ouverture_fermeture_caisse) > 0)
            <button style="box-shadow: 0 4px 16px rgba(88,184,229,0.15); border-radius: 30px; transition: background 0.2s; font-weight: 600;" onclick="offcanvas_universel('fermeture_de_caisse');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn btn-danger waves-effect waves-light">
                <i class="tf-icons ti ti-x ti-xs me-1"></i> Fermer la caisse <i class="tf-icons ti ti-arrow-right ti-xs me-1"></i>
            </button>
            @endif
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 shadow-lg border-0" style="background: #f8fbfd; border-radius: 12px;">
            <div class="card-body">
                <div class="row">
                    @if(count($infos_ouverture_fermeture_caisse) === 0)
                    <div class="mb-3 row">
                        <div class="col-md-12">
                            <div class="alert alert-info d-flex align-items-center shadow-sm" role="alert" style="font-size: 1.1rem;">
                                <span class="alert-icon text-info me-2">
                                <i class="ti ti-barcode ti-xs"></i>
                                </span>
                                La caisse n'est pas encore ouverte aujourd'hui, veuillez procéder à son ouverture avant de débuter l'enregistrement des opérations.
                            </div>
                        </div>
                        <div class="col-md-12">
                            <center>
                                <button style="box-shadow: 0 4px 16px rgba(40,167,69,0.15); border-radius: 30px; font-weight: 600; transition: background 0.2s;" onclick="offcanvas_universel('ouverture_de_caisse', 'encaissements');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn rounded-pill btn-success waves-effect">
                                    Procéder à l'ouverture de caisse
                                    <i class="tf-icons ti ti-arrow-right ti-xs me-1"></i>
                                </button>
                            </center>
                        </div>
                    </div>
                    @else
                    <div style="border: 1.5px solid #58b8e5; background: #f4faff; width:100%; border-radius: 12px; box-shadow: 0 2px 8px rgba(88,184,229,0.10); padding: 18px 10px 10px 10px; margin-bottom: 18px;">
                        <div class="mb-3 row">
                            <div class="col-md-4 col-form-label">
                                <label for="operation" class="form-label" style="font-size: 12pt;"><strong>Opération * :</strong></label>
                                <select onchange="selectionne_operation();" id="operation" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez une opération</option>
                                    @foreach($operations as $value)
                                    <option value="{{$value->codoper}}">{{$value->codoper}} - {{$value->liboper}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="mode_reglement" class="form-label" style="font-size: 12pt;"><strong>Mode de règlement * :</strong></label>
                                <select id="mode_reglement" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez le mode de règlement</option>
                                    @foreach($typencais as $value)
                                    <option value="{{$value->typencais}}">{{$value->typencais}} - {{$value->libtypencais}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="branche_assurance" class="form-label" style="font-size: 12pt;"><strong>Branche d'assurance * :</strong></label>
                                <select id="branche_assurance" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez la branche d'assurance</option>
                                    @foreach($branche as $value)
                                    <option value="{{$value->codbranche}}">{{$value->codbranche}} - {{$value->libranche}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="date_operation" class="form-label" style="font-size: 12pt;"><strong>Date opération * :</strong></label>
                                <input disabled autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_operation" placeholder="Date de l'opération" value="{{date('Y-m-d')}}">
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="compte_operation" class="form-label" style="font-size: 12pt;"><strong>Compte opération * :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="compte_operation" placeholder="Compte d'opération" disabled>
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="mouvement" class="form-label" style="font-size: 12pt;"><strong>Mouvement * :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="mouvement" placeholder="Mouvement" disabled>
                            </div>
                            <!-- <div class="col-md-4 col-form-label">
                                <label for="taux_commission" class="form-label" style="font-size: 12pt;"><strong>Taux de commission :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="number" id="taux_commission" placeholder="Taux de commission">
                            </div> -->
                        </div>
                    </div>
                    <div class="mb-3"></div>
                    <div style="border: 1.5px solid #58b8e5; background: #f4faff; width:100%; border-radius: 12px; box-shadow: 0 2px 8px rgba(88,184,229,0.10); padding: 18px 10px 10px 10px; margin-bottom: 18px;">
                        <div class="mb-3 row">
                            <div id="div_adherent" class="col-md-4 col-form-label">
                                <label for="nom_assure" class="form-label" style="font-size: 12pt;"><strong>Adhérent * :</strong></label>
                                <input onfocusout="renseigne_contact_num_compte();" style="font-weight: bold;" class="form-control" type="text" id="nom_assure" placeholder="saisissez un nom ou un matricule">
                            </div>
                            <div id="div_societe_privee" class="col-md-4 col-form-label">
                                <label for="societe_privee" class="form-label" style="font-size: 12pt;"><strong>Société privée * :</strong></label>
                                <select onchange="recherche_factures_societe_privee();" id="societe_privee" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez la société privée</option>
                                    @foreach($client as $value)
                                    <option value="{{$value->numcli}}|{{$value->nomcli}}">{{$value->numcli}} - {{$value->nomcli}}</option>
                                    @endforeach
                                    @foreach($sousclients as $value)
                                    <option value="{{$value->numsouscli}}|{{$value->nomsouscli}}">{{$value->numsouscli}} - {{$value->nomsouscli}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-form-label">
                                <label for="contact" class="form-label" style="font-size: 12pt;"><strong>Contact :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="contact" placeholder="Contact" disabled>
                            </div>
                            <div class="col-md-2 col-form-label">
                                <label for="code_guichet" class="form-label" style="font-size: 12pt;"><strong>Code du guichet :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="code_guichet" placeholder="Code du guichet" disabled>
                            </div>
                            <div class="col-md-2 col-form-label">
                                <label for="num_compte" class="form-label" style="font-size: 12pt;"><strong>N° Compte :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="num_compte" placeholder="Numéro de compte" disabled>
                            </div>
                            <div class="col-md-2 col-form-label">
                                <label for="cle_rib" class="form-label" style="font-size: 12pt;"><strong>Clé RIB :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="cle_rib" placeholder="Clé RIB" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3"></div>
                    <div style="overflow:auto; border: 1.5px solid #58b8e5; background: #f4faff; width:100%; border-radius: 12px; box-shadow: 0 2px 8px rgba(88,184,229,0.10); padding: 10px; margin-bottom: 18px;" id="div_retour_recherche_factures_societe_privee"></div>
                    <div class="mb-3"></div>
                    <div id="div_montant_et_infos" style="border: 1.5px solid #58b8e5; background: #f4faff; width:100%; border-radius: 12px; box-shadow: 0 2px 8px rgba(88,184,229,0.10); padding: 18px 10px 10px 10px; margin-bottom: 18px;">
                        <div id="div_infos_facture_client" class="mb-3 row" style="background: #eaf6fb; border-radius: 8px; padding: 10px 0;">
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <strong>Numéro de la facture :</strong><br>
                                <span style="width: 100%; font-weight: bold; font-size: 13pt; box-shadow: 0 2px 8px rgba(88,184,229,0.10); border-radius: 8px;" class="badge bg-primary" id="span_numfacture"></span>
                            </div>
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <strong>Montant de la facture (F.CFA) :</strong><br>
                                <span style="width: 100%; font-weight: bold; font-size: 13pt; box-shadow: 0 2px 8px rgba(88,184,229,0.10); border-radius: 8px;" class="badge bg-primary" id="span_montant_facture"></span>
                            </div>
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <strong>Montant réglé (F.CFA) :</strong><br>
                                <span style="width: 100%; font-weight: bold; font-size: 13pt; box-shadow: 0 2px 8px rgba(88,184,229,0.10); border-radius: 8px;" class="badge bg-primary" id="span_montant_regle"></span>
                            </div>
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <strong>Montant restant (F.CFA) :</strong><br>
                                <span style="width: 100%; font-weight: bold; font-size: 13pt; box-shadow: 0 2px 8px rgba(40,167,69,0.10); border-radius: 8px;" class="badge bg-success" id="span_montant_restant"></span>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-md-4 col-form-label">
                                <label for="montant" class="form-label" style="font-size: 12pt;"><strong>Montant :</strong></label>
                                <input oninput="modifie_libelle_bouton_ajout();" style="font-weight: bold; color: red;" class="form-control champ_positif" type="text" id="montant" placeholder="Saisissez le montant">
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="mois" class="form-label" style="font-size: 12pt;"><strong>Mois :</strong></label>
                                <div class="select2-primary">
                                    <div class="position-relative">
                                        <select id="mois" class="select2 form-select select2-hidden-accessible" multiple="">
                                            <option value="1">1 - Janvier</option>
                                            <option value="2">2 - Février</option>
                                            <option value="3">3 - Mars</option>
                                            <option value="4">4 - Avril</option>
                                            <option value="5">5 - Mai</option>
                                            <option value="6">6 - Juin</option>
                                            <option value="7">7 - Juillet</option>
                                            <option value="8">8 - Août</option>
                                            <option value="9">9 - Septembre</option>
                                            <option value="10">10 - Octobre</option>
                                            <option value="11">11 - Novembre</option>
                                            <option value="12">12 - Décembre</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="annee" class="form-label" style="font-size: 12pt;"><strong>Année :</strong></label>
                                <select id="annee" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez une année</option>
                                    @for($i=0; $i<=4; $i++)
                                    @php $annee = date('Y')+1-$i; @endphp
                                    <option value="{{$annee}}">{{$annee}}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="banque" class="form-label" style="font-size: 12pt;"><strong>Banque :</strong></label>
                                <select id="banque" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez une banque</option>
                                    @foreach($banque as $value)
                                    <option value="{{$value->codbanq}}">{{$value->codbanq}} - {{$value->libbanq}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="numero_cheque" class="form-label" style="font-size: 12pt;"><strong>Numéro du chèque :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="numero_cheque" placeholder="Numéro du chèque">
                            </div>
                            <div class="col-md-4 col-form-label">
                                <label for="libelle_encaissement" class="form-label" style="font-size: 12pt;"><strong>Libellé de l'encaissement :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="libelle_encaissement" placeholder="Libellé de l'encaissement">
                            </div>
                        </div>
                        <div id="div_ajoute_encaissement_temporaire" style="background: #eaf6fb; border-radius: 12px; width: 100%; box-shadow: 0 2px 8px rgba(88,184,229,0.10);">
                            <br>
                            <center>
                                <button style="box-shadow: 0 4px 16px rgba(255,193,7,0.15); border-radius: 30px; font-weight: 600; transition: background 0.2s;" onclick="ajoute_encaissement_temporaire();" type="button" class="btn rounded-pill btn-warning waves-effect" id="btn_ajout_temp">
                                    Ajouter le montant <i class="tf-icons ti ti-arrow-down ti-xs me-1"></i>
                                </button>
                            </center>
                            <br>
                        </div>
                        <br>
                    </div>
                    <div class="mb-3"></div>
                    <div id="div_style_tableau_ajout_temp" style="overflow:auto; border: 1.5px solid #58b8e5; background: #f4faff; width:100%; border-radius: 12px; box-shadow: 0 2px 8px rgba(88,184,229,0.10); padding: 10px; margin-bottom: 18px;">
                        <div style="overflow:auto; width:100%; border-radius:8px" class="row card-header" id="div_retour_encaissement_temp"></div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>
@endif
<a id="ouvre_canvas_recherche" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<input type="hidden" id="numero_compte" value="">
<input type="hidden" id="code_mouvement" value="">

<input type="hidden" id="action_recherche_compte_operation" value="{{('recherche_compte_operation')}}">

@if($numero_operation != '')
<div class="buy-now">
    <!-- AFFICHAGE DU RECU DE L'OPERATION -->
    <a href="{{URL('impression_recu_caisse')}}/{{$numero_operation}}" target="_blank" class="btn btn-success btn-buy-now">
        <i class="tf-icons ti ti-printer ti-xs me-1"></i>
        Imprimer le reçu de l'opération
        <i class="tf-icons ti ti-arrow-right ti-xs me-1"></i>
    </a>
</div>
@endif
<!--  -->
<!-- jQuery UI -->
<!-- <link rel="stylesheet" href="{{config('app.url')}}public/thm/assets/css/css_telecharges/jquery_ui.css"> -->
<!-- <script src="{{config('app.url')}}public/thm/assets/js/js_telecharges/jquery_ui.js"></script> -->
<input type="hidden" id="facture_selectionnee" value="">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<style>
    .form-label {
        font-size: 1.08rem !important;
        color: #1a355b;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .form-control, .form-select {
        border-radius: 8px !important;
        border: 1.5px solid #b6e0f7 !important;
        box-shadow: none !important;
        font-size: 1.05rem;
        background: #fafdff;
        margin-bottom: 8px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #58b8e5 !important;
        box-shadow: 0 0 0 2px #b6e0f7 !important;
        background: #f4faff;
    }
    .btn {
        transition: box-shadow 0.2s, background 0.2s;
    }
    .btn:hover {
        box-shadow: 0 6px 24px rgba(88,184,229,0.18) !important;
        filter: brightness(1.05);
    }
    .card {
        border-radius: 12px !important;
    }
    .select2-container--default .select2-selection--single {
        border-radius: 8px !important;
        border: 1.5px solid #b6e0f7 !important;
        background: #fafdff;
        font-size: 1.05rem;
    }
    .select2-container--default .select2-selection--multiple {
        border-radius: 8px !important;
        border: 1.5px solid #b6e0f7 !important;
        background: #fafdff;
        font-size: 1.05rem;
    }
    .badge {
        padding: 8px 18px;
        font-size: 1.08rem;
        border-radius: 8px;
    }
    .alert-info {
        background: linear-gradient(90deg, #e3f6ff 0%, #fafdff 100%);
        color: #1a355b;
        border: 1.5px solid #b6e0f7;
    }
    .buy-now .btn {
        border-radius: 30px;
        font-weight: 600;
        box-shadow: 0 4px 16px rgba(40,167,69,0.15);
    }
    @media (max-width: 900px) {
        .card, #div_montant_et_infos, #div_style_tableau_ajout_temp, #div_retour_recherche_factures_societe_privee {
            width: 100% !important;
        }
    }
</style>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<input type="hidden" id="action_autocomplete_assure" value="{{('autocomplete_assure')}}">

<script>
    $('#div_societe_privee').hide();
    $('#div_retour_recherche_factures_societe_privee').hide();
    $('#div_style_tableau_ajout_temp').hide();
    $('#div_infos_facture_client').hide();
</script>

<script>
    $(document).ready(function(){
        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });
    });
</script>

<script>
    $(function () {
        $('#nom_assure').autocomplete({
            source: $('#action_autocomplete_assure').val(),
            minLength: 2,  // MINIMUM CARACTERE : 2
        });
    });

    function selectionne_operation()
    {
        recherche_compte_operation();
        $('#div_infos_facture_client').hide();

        if($('#operation').val() == 4)
        {
            $('#div_societe_privee').show(100);
            $('#div_adherent').hide(100);

            $('#nom_assure').val('');
            $('#contact').val('');
            $('#code_guichet').val('');
            $('#num_compte').val('');
            $('#cle_rib').val('');
        }else
        {
            $('#div_societe_privee').hide(100);
            $('#div_adherent').show(100);
            $('#div_retour_recherche_factures_societe_privee').hide(150);
        }
    }

    function recherche_compte_operation()
    {
        var operation = $("#operation").val();
        var url = $("#action_recherche_compte_operation").val();
        $("#div_retour").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: url,
            data: { 'operation': operation },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);

                if($("#libcpt").val())
                {
                    $("#compte_operation").val($("#libcpt").val());
                    $("#mouvement").val($("#libemvt").val());
                    $("#numero_compte").val($("#numcpt").val());
                    $("#code_mouvement").val($("#codemvt").val());
                    $("#libelle_encaissement").val($("#libcpt").val());
                }
            },
            statusCode: {
                404: function() {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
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
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        });
    }

    function renseigne_contact_num_compte()
    {
        var nom_assure = $('#nom_assure').val();
        var decoup = nom_assure.split(' | ');
        $('#contact').val(decoup[2]);
        $('#code_guichet').val(decoup[3]);
        $('#num_compte').val(decoup[4]);
        $('#cle_rib').val(decoup[5]);
    }

    function modifie_libelle_bouton_ajout()
    {
        var montant_btn = $('#montant').val();
        if(montant_btn ==''){montant_btn = 0;}
        $('#btn_ajout_temp').html('Ajouter le montant de ' + montant_btn + ' F.CFA <i class="tf-icons ti ti-arrow-down ti-xs me-1"></i>');
    }
</script>
