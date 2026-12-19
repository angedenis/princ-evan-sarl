<style>
    /* Panneau « Retrouver une facture » : design noir et rouge de la réception */
    .search-offcanvas-header {
        display: flex; align-items: center; gap: 12px; padding: 18px 20px;
        background: radial-gradient(circle at 100% 0%, rgba(215, 25, 32, .24), transparent 42%), #20232a; color: #fff;
    }
    .search-offcanvas-title { color: #fff; font-size: .95rem; font-weight: 800; }
    .search-offcanvas-title small { display: block; color: #a7acb5; font-size: .66rem; font-weight: 800; letter-spacing: .12em; }
    .search-close-btn { margin-left: auto; filter: invert(1); opacity: .8; }
    .search-content-wrap { overflow: visible; width: 100%; }
    #div_body_offcanvas { overflow: visible; padding: 18px 20px; background: #f3f4f6; }
    .search-section-card { padding: 16px; border: 1px solid #e5e7eb; border-radius: 13px; background: #fff; box-shadow: 0 5px 16px rgba(25, 28, 34, .045); }
    .search-label { display: block; margin-bottom: 6px; padding: 0 !important; color: #20232a; font-size: .74rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; }
    .search-section-card .form-control { min-height: 44px; border-radius: 9px; font-weight: 700; }
    .search-section-card .form-control:focus { border-color: #d71920; box-shadow: 0 0 0 3px rgba(215, 25, 32, .11); }
    .search-action-panel { margin-top: 12px; padding: 0; border: 0; background: none; }
    .search-action-panel br { display: none; }
    .search-action-btn {
        width: 100%; min-height: 44px; border: 0 !important; border-radius: 10px !important;
        background: #d71920 !important; color: #fff !important; font-weight: 750; box-shadow: none !important;
    }
    .search-action-btn:hover { background: #a90f16 !important; }
    .search-divider-text { color: #707783; font-size: .78rem; }
    .search-loading { margin-top: 1.2rem; text-align: center; color: #707783; font-weight: 700; }
    #div_body_offcanvas .select2-container { width: 100% !important; }
    .select2-container--open { z-index: 2500; }
</style>

<div class="offcanvas-header search-offcanvas-header">
    <span class="search-offcanvas-title"><small>FACTURES MANUELLES</small>Retrouver une facture existante</span>
    <button id="btn_ferme_offcanvas" type="button" class="btn-close text-reset search-close-btn" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div id="div_retour_recherche" class="search-content-wrap">
    <div id="div_body_offcanvas" class="offcanvas-body my-auto mx-0 grow-0">
        <div class="fw-medium col-md-12 search-section-card">
            <label for="numero_reglement_recherche" class="form-label col-form-label search-label">Par numéro de règlement :</label>
            <input class="form-control" type="text" id="numero_reglement_recherche" value="" placeholder="Numéro de règlement">
            <div id="div_retour_recherche_numregle"></div>
            <br>
            <div class="search-action-panel">
                <center>
                    <button onclick="rechercher_facture('par_numero_reglement');" type="button" class="btn rounded-pill btn-success waves-effect search-action-btn">
                        <i class="ti ti-search me-1"></i>
                        Rechercher
                    </button>
                </center>
            </div>
        </div>
        <div class="divider divider-dashed">
            <div class="divider-text search-divider-text">
                <strong>
                    OU
                </strong>
            </div>
        </div>
        <div class="fw-medium col-md-12 search-section-card">
            <label for="numero_reglement" class="form-label col-form-label search-label">Par période :</label>
            <div class="row">
                <div class="col-md-6">
                    <select id="mois_recherche" class="select2 form-select form-select-lg">
                        <option value="0">Mois</option>
                        <option value="01">01 - Janvier</option>
                        <option value="02">02 - Février</option>
                        <option value="03">03 - Mars</option>
                        <option value="04">04 - Avril</option>
                        <option value="05">05 - Mai</option>
                        <option value="06">06 - Juin</option>
                        <option value="07">07 - Juillet</option>
                        <option value="08">08 - Août</option>
                        <option value="09">09 - Septembre</option>
                        <option value="10">10 - Octobre</option>
                        <option value="11">11 - Novembre</option>
                        <option value="12">12 - Décembre</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <select id="annee_recherche" class="select2 form-select form-select-lg">
                        <option value="0">Année</option>
                        @for($i=0; $i<=4; $i++)
                        @php $annee = date('Y')-$i; @endphp
                        <option value="{{$annee}}">{{$annee}}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div id="div_retour_recherche_periode"></div>
            <br>
            <div class="search-action-panel">
                <center>
                    <button onclick="rechercher_facture('par_periode');" type="button" class="btn rounded-pill btn-success waves-effect search-action-btn">
                        <i class="ti ti-search me-1"></i>
                        Rechercher
                    </button>
                </center>
            </div>
        </div>
    </div>
</div>
<div id="div_resultat_retour_recherche"></div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="codpresta_facture_existante" value="{{$codpresta}}">
<input type="hidden" id="action_recherche_facture_existante" value="{{('recherche_facture_existante')}}">
<button style="display: none;" type="button" id="btn_declenche_modal_universel_resultat_facture_existante" data-bs-toggle="modal" data-bs-target="#modal_universel_historique"></button>
<script>
    $(document).ready(function() {
        var $dropdownParent = $('#div_body_offcanvas');
        ['#mois_recherche', '#annee_recherche'].forEach(function(selector) {
            if ($(selector).hasClass('select2-hidden-accessible')) {
                $(selector).select2('destroy');
            }

            $(selector).select2({
                dropdownParent: $dropdownParent,
                width: '100%',
                minimumResultsForSearch: Infinity
            });
        });
    });

    function rechercher_facture(comment)
    {
        if(comment == 'par_numero_reglement')
        {
            var valeur_recherchee = $('#numero_reglement_recherche').val();
            if(valeur_recherchee.replace(/\s+/g, '') == '')
            {
                $('#div_retour_recherche_numregle').html('<span style="color: red; font-size: 12pt;">Saisissez le numéro de règlement svp.</span>');
                $('#numero_reglement_recherche').focus();
                return;
            }
        }

        if(comment == 'par_periode')
        {
            var mois_recherche = $('#mois_recherche').val();
            var annee_recherche = $('#annee_recherche').val();
            if((mois_recherche.replace(/\s+/g, '') == '0')||(annee_recherche.replace(/\s+/g, '') == '0'))
            {
                $('#div_retour_recherche_periode').html('<span style="color: red; font-size: 12pt;">Renseignez la période svp.</span>');
                return;
            }
            var valeur_recherchee = annee_recherche + '-' + mois_recherche;
        }

        var codpresta_facture_existante = $('#codpresta_facture_existante').val();
        $("#div_retour_recherche").hide(80);
        $("#div_resultat_retour_recherche").html('<div class="search-loading">Recherche en cours...</div>');
        $.ajax({
        url: $('#action_recherche_facture_existante').val(),
        data: { 'comment': comment, 'valeur_recherchee': valeur_recherchee, 'codpresta_facture_existante': codpresta_facture_existante },
        type: 'post',
        success: function(response) {
            $("#div_retour_recherche").show(80);
            $("#div_resultat_retour_recherche").html(response);
            if ($('#status').val() == 'erreur')
            {
                $("#div_resultat_retour_recherche").html($('#message').val());
                return;
            }

            $("#btn_declenche_modal_universel_resultat_facture_existante")[0].click();
            $("#btn_ferme_offcanvas")[0].click();
            $("#body_modal_historique").html(response);
            $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> RESULTAT DE RECHERCHE DE FACTURE EXISTANTE</div>');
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
