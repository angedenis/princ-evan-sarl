<style>
    .card {
        border-radius: 1.5rem;
        box-shadow: 0 4px 24px rgba(7,52,96,0.08), 0 1.5px 6px rgba(91,204,246,0.10);
        border: none !important;
    }
    .alert-info {
        background: linear-gradient(90deg, #e3f7fd 0%, #f8fdff 100%);
        color: #073460;
        border-radius: 1rem;
        border: 1px solid #5bccf6;
        font-size: 1.08rem;
        font-weight: 500;
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
    }
    .badge.bg-dark {
        background: #073460 !important;
        font-weight: 600;
        letter-spacing: 0.5px;
        font-size: 1.08rem;
        padding: 0.7em 1.2em;
    }
    .btn-success, .btn-linkedin, .btn-youtube {
        border-radius: 2rem !important;
        font-weight: 600;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(91,204,246,0.15);
        border: none;
        transition: background 0.2s, box-shadow 0.2s;
        font-size: 1.08rem;
        padding: 0.7em 2em;
    }
    .btn-success {
        background: linear-gradient(90deg, #5bccf6 0%, #0bb07b 100%) !important;
    }
    .btn-success:hover, .btn-success:focus {
        background: linear-gradient(90deg, #0bb07b 0%, #5bccf6 100%) !important;
        box-shadow: 0 4px 16px rgba(7,52,96,0.18);
    }
    .btn-linkedin {
        background: linear-gradient(90deg, #5bccf6 0%, #073460 100%) !important;
        color: #fff !important;
    }
    .btn-linkedin:hover, .btn-linkedin:focus {
        background: linear-gradient(90deg, #073460 0%, #5bccf6 100%) !important;
        color: #fff !important;
    }
    .btn-youtube {
        background: linear-gradient(90deg, #f85032 0%, #e73827 100%) !important;
        color: #fff !important;
    }
    .btn-youtube:hover, .btn-youtube:focus {
        background: linear-gradient(90deg, #e73827 0%, #f85032 100%) !important;
        color: #fff !important;
    }
    .form-select, .form-control, textarea {
        border-radius: 0.75rem;
        font-size: 1.08rem;
        box-shadow: none;
        border: 1px solid #e9ecef;
        padding: 0.7em 1em;
    }
    .form-select:focus, .form-control:focus, textarea:focus {
        border-color: #5bccf6;
        box-shadow: 0 0 0 0.15rem rgba(91,204,246,.15);
    }
    .divider.divider-dashed .divider-text {
        background: #fff;
        padding: 0 1.2rem;
        border-radius: 1rem;
        font-size: 1.08rem;
        font-weight: 600;
        color: #073460;
    }
    .form-label {
        font-weight: 600;
        color: #073460;
        font-size: 1.08rem;
    }
    .switch-label, .switch-toggle-slider {
        font-weight: 500;
        color: #073460;
        font-size: 1.05rem;
    }
    .buy-now .btn-buy-now {
        border-radius: 2rem;
        font-weight: 600;
        background: linear-gradient(90deg, #5bccf6 0%, #0bb07b 100%) !important;
        color: #fff !important;
        box-shadow: 0 2px 8px rgba(91,204,246,0.15);
        transition: background 0.2s, box-shadow 0.2s;
        font-size: 1.08rem;
        padding: 0.7em 2em;
    }
    .buy-now .btn-buy-now:hover, .buy-now .btn-buy-now:focus {
        background: linear-gradient(90deg, #0bb07b 0%, #5bccf6 100%) !important;
        color: #fff !important;
        box-shadow: 0 4px 16px rgba(7,52,96,0.18);
    }
    @media (max-width: 991.98px) {
        .col-md-12, .col-12 { max-width: 100% !important; }
        .btn-success, .btn-linkedin, .btn-youtube, .buy-now .btn-buy-now { padding: 0.7em 1em; font-size: 1rem; }
        .form-select, .form-control, textarea { font-size: 1rem; }
    }
</style>

@if(count($infos_ouverture_fermeture_caisse) === 2)
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div class="col-md-12">
                            <div class="alert alert-info d-flex align-items-center" role="alert">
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
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12 mb-4" style="font-size: 16pt;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-file'></i> {{@$bandeau}}
            @if(count($infos_ouverture_fermeture_caisse) > 0)
            <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="offcanvas_universel('fermeture_de_caisse');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn btn-youtube waves-effect waves-light">
                <i class="tf-icons ti ti-x ti-xs me-1"></i> Fermer la caisse <i class="tf-icons ti ti-arrow-right ti-xs me-1"></i>
            </button>
            @endif
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    @if(count($infos_ouverture_fermeture_caisse) === 0)
                    <div class="mb-3 row">
                        <div class="col-md-12">
                            <div class="alert alert-info d-flex align-items-center" role="alert">
                                <span class="alert-icon text-info me-2">
                                <i class="ti ti-barcode ti-xs"></i>
                                </span>
                                La caisse n'est pas encore ouverte aujourd'hui, veuillez procéder à son ouverture avant de débuter le paiement des commissions.
                            </div>
                        </div>
                        <div class="col-md-12">
                            <center>
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="offcanvas_universel('ouverture_de_caisse', 'paiement_commissions');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn rounded-pill btn-success waves-effect">
                                    Procéder à l'ouverture de caisse
                                    <i class="tf-icons ti ti-arrow-right ti-xs me-1"></i>
                                </button>
                            </center>
                        </div>
                    </div>
                    @else
                    <div class="card p-3 mb-3">
                        <div class="mb-3"></div>
                        <div class="mb-3 row">
                            <div style="margin-bottom: 5px; font-weight: bold;" class="col-md-3">
                                SELECTIONNEZ LE COMMERCIAL :
                            </div>
                            <div style="margin-bottom: 5px;" class="col-md-5">
                                <select onchange="cache_anciennes_donnees_commissions();" id="commercial" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez un commercial</option>
                                    @foreach($commerciaux as $value)
                                        <option value="{{$value->codcom}}|{{$value->nomcom}}">{{$value->codcom}} - {{$value->nomcom}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="div_btn_afficher_resultats" style="margin-bottom: 5px;" class="col-md-4">
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="afficher_resultat_paiement_commissions();" type="button" class="btn btn-linkedin waves-effect waves-light">
                                    <i class='menu-icon tf-icons ti ti-list'></i> Afficher ses commissions
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3"></div>
                    <div class="divider divider-dashed commissions_du_commercial">
                        <div class="divider-text">
                            <strong>
                                <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge rounded-pill bg-dark">Les commissions du commercial</span>
                            </strong>
                        </div>
                    </div>
                    <div class="commissions_du_commercial card p-3 mb-3" id="commissions_du_commercial"></div>
                    <div class="mb-3 formulaire_paiement_commissions"></div>
                    <div class="formulaire_paiement_commissions card p-3 mb-3" id="formulaire_paiement_commissions">
                        <div class="mb-3"></div>
                        <div class="card p-3 mb-3">
                            <div class="mb-3"></div>
                            <div class="mb-3 row">
                                <div style="margin-bottom: 5px; margin-left: 5px; font-weight: bold;" class="col-md-5">
                                    <label class="switch">
                                        <input type="radio" onclick="active_cheque();" class="switch-input mode_paiement" name="mode_paiement" id="espece" value="1" checked="">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Paiement en espèce</strong></span>
                                    </label>
                                </div>
                                <div style="margin-bottom: 5px; margin-left: 5px; font-weight: bold;" class="col-md-5">
                                    <label class="switch">
                                        <input type="radio" onclick="active_cheque();" class="switch-input mode_paiement" name="mode_paiement" id="cheque" value="3">
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                        <span class="switch-label"><strong>Paiement par chèque</strong></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3"></div>
                        <div class="mb-3 row">
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <label for="code_commission" class="form-label" style="font-size: 12pt;"><strong>Code commission * :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="code_commission" placeholder="Code de la commission" title="Code de la commission" disabled>
                            </div>
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <label for="montant_commission" class="form-label" style="font-size: 12pt;"><strong>Montant commission (F.CFA) * :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control champ_positif" type="text" id="montant_commission" placeholder="Montant de la commission" title="Montant de la commission" disabled>
                            </div>
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <label for="operation" class="form-label" style="font-size: 12pt;"><strong>Opération * :</strong></label>
                                <select id="operation" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez l'opération</option>
                                    @foreach($operations_commissions as $value)
                                    <option value="{{$value->codoper}}">{{$value->codoper}} - {{$value->liboper}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <label for="montant_a_deduire" class="form-label" style="font-size: 12pt;"><strong>Montant à déduire (F.CFA) :</strong></label>
                                <input oninput="calcul_nap();" autocomplete="off" style="font-weight: bold; color: red;" class="form-control champ_positif" type="text" id="montant_a_deduire" placeholder="A déduire" title="Montant à déduire" value="0">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <label for="date_reglement" class="form-label" style="font-size: 12pt;"><strong>Date de règlement * :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_reglement" title="Date de règlement" value="{{date('Y-m-d')}}">
                            </div>
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <label for="nap" class="form-label" style="font-size: 12pt;"><strong>Net à payer (F.CFA) * :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control champ_positif" type="text" id="nap" placeholder="Net à payer" title="Net à payer" disabled>
                            </div>
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <label for="banque" class="form-label" style="font-size: 12pt;"><strong>Banque :</strong></label>
                                <select id="banque" class="select2 form-select form-select-lg" disabled>
                                    <option value="0">Sélectionnez la banque</option>
                                    @foreach($banques as $value)
                                    <option value="{{$value->codbanq}}">{{$value->codbanq}} - {{$value->libcourt}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div style="margin-bottom: 5px;" class="col-md-3">
                                <label for="numero_cheque" class="form-label" style="font-size: 12pt;"><strong>N° chèque :</strong></label>
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="text" id="numero_cheque" placeholder="N° chèque" title="N° chèque" disabled>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div style="margin-bottom: 5px;" class="col-md-12">
                                <label for="motif" class="form-label" style="font-size: 12pt;"><strong>Motif * :</strong></label>
                                <textarea style="font-weight: bold;" autocomplete="off" class="form-control" id="motif" rows="2" placeholder="Motif">REGLEMENT DE SA COMMISSION SUR AFFAIRE</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 formulaire_paiement_commissions"></div>
                    <div class="formulaire_paiement_commissions card bg-light p-3 mb-3">
                        <div class="mb-3 row">
                            <div class="mb-3"></div>
                            <center>
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="enregistrer_paiement_commissions();" type="button" class="btn rounded-pill btn-success waves-effect waves-light">
                                    <i class="tf-icons ti ti-check ti-xs me-1"></i> Enregistrer l'opération
                                </button>
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="appelle_page('paiement_commissions');" type="button" class="btn rounded-pill btn-youtube waves-effect waves-light">
                                    <i class="tf-icons ti ti-x ti-xs me-1"></i> Annuler
                                </button>
                            </center>
                            <br>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour"></div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_afficher_resultat_paiement_commissions" value="{{('afficher_resultat_paiement_commissions')}}">
<input type="hidden" id="action_enregistrer_paiement_commissions" value="{{('enregistrer_paiement_commissions')}}">
<input type="hidden" id="pub" value="0">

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
    $('.commissions_du_commercial').hide();
    $('.formulaire_paiement_commissions').hide();

    function cache_anciennes_donnees_commissions()
    {
        $(".commissions_du_commercial").hide(150);
        $(".formulaire_paiement_commissions").hide(150);
        $('#formulaire_paiement_commissions').hide(150);
        return;
    }

    function active_cheque()
    {
        if($('#cheque').is(':checked'))
        {
            $('#banque').prop('disabled', false);
            $('#numero_cheque').prop('disabled', false);
            paiement_par_cheque = "oui";
        }else
        {
            $('#banque').prop('disabled', true);
            $('#numero_cheque').prop('disabled', true);
            $('#banque').val('0');
            $('#numero_cheque').val('');
            paiement_par_cheque = "non";
        }
    }

    function calcul_nap()
    {
        var montant_commission = $('#montant_commission').val()*1;
        var montant_a_deduire = $('#montant_a_deduire').val()*1;
        var nap = montant_commission - montant_a_deduire;
        if(nap < 0){$('#montant_a_deduire').val(0); $('#nap').val(montant_commission); return;}
        $('#nap').val(nap);
    }

    function afficher_resultat_paiement_commissions()
    {
        var commercial = $("#commercial").val();
        var decoup_commercial = commercial.split('|');

        const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 15000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        if (commercial.replace(/\s+/g, '') == '0')
        {
            $('#commercial').focus();
            $('html, body').animate({ scrollTop: $('#commercial').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le commercial svp.</font>'
            })
            return;
        }

        $("#div_btn_afficher_resultats").hide(150);
        $(".formulaire_paiement_commissions").hide(150);
        $("#commissions_du_commercial").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $("#commissions_du_commercial").show(150);

        $.ajax({
            url: $("#action_afficher_resultat_paiement_commissions").val(),
            data: { 'commercial': decoup_commercial[0] },
            type: 'post',
            success: function(response) {
                $("#commissions_du_commercial").html(response);
                $("#div_btn_afficher_resultats").show(150);
                $('html, body').animate({ scrollTop: $('#tableau_commissions_paie').position().top }, 250);
            },
            statusCode: {
                404: function() {
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }

    function enregistrer_paiement_commissions()
    {
        var commercial = $("#commercial").val();
        var code_commission = $("#code_commission").val();
        var montant_commission = $("#montant_commission").val();
        var operation = $("#operation").val();
        var montant_a_deduire = $("#montant_a_deduire").val();
        var date_reglement = $("#date_reglement").val();
        var nap = $("#nap").val();
        var pub = $("#pub").val();
        var banque = $("#banque").val();
        var numero_cheque = $("#numero_cheque").val();
        var motif = $("#motif").val();
        var mode_paiement = "1";

        if($('#espece').is(':checked')){mode_paiement = "1";}
        if($('#cheque').is(':checked')){mode_paiement = "3";}

        const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 15000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        if (commercial.replace(/\s+/g, '') == '0')
        {
            $('#commercial').focus();
            $('html, body').animate({ scrollTop: $('#commercial').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le commercial svp.</font>'
            })
            return;
        }

        if (code_commission.replace(/\s+/g, '') == '')
        {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une commission à payer svp.</font>'
            })
            return;
        }

        if ((montant_commission.replace(/\s+/g, '') == '0')||(montant_commission.replace(/\s+/g, '') == ''))
        {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une commission à payer svp.</font>'
            })
            return;
        }

        if (operation.replace(/\s+/g, '') == '0')
        {
            $('#operation').focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une opération svp.</font>'
            })
            return;
        }

        if (date_reglement.replace(/\s+/g, '') == '')
        {
            $('#date_reglement').focus();
            $('html, body').animate({ scrollTop: $('#date_reglement').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de règlement svp.</font>'
            })
            return;
        }

        if ((nap.replace(/\s+/g, '') == '0')||(nap.replace(/\s+/g, '') == ''))
        {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de règlement svp.</font>'
            })
            return;
        }

        if (mode_paiement.replace(/\s+/g, '') == '3')
        {
            if (banque.replace(/\s+/g, '') == '0')
            {
                $('#banque').focus();
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une banque svp.</font>'
                })
                return;
            }

            if (numero_cheque.replace(/\s+/g, '') == '')
            {
                $('#numero_cheque').focus();
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de chèque svp.</font>'
                })
                return;
            }
        }

        if (motif.replace(/\s+/g, '') == '0')
        {
            $('#motif').focus();
            $('html, body').animate({ scrollTop: $('#motif').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le motif svp.</font>'
            })
            return;
        }

        $(".formulaire_paiement_commissions").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_enregistrer_paiement_commissions").val(),
            data: {
                    'commercial': commercial,
                    'code_commission': code_commission,
                    'montant_commission': montant_commission,
                    'operation': operation,
                    'montant_a_deduire': montant_a_deduire,
                    'date_reglement': date_reglement,
                    'nap': nap,
                    'banque': banque,
                    'numero_cheque': numero_cheque,
                    'motif': motif,
                    'pub': pub,
                    'mode_paiement': mode_paiement
                  },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);

                Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Opération effectué avec succès.</font>'
                    })

                appelle_page('paiement_commissions', '', '', response);
            },
            statusCode: {
                404: function() {
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }
</script>
@endif
