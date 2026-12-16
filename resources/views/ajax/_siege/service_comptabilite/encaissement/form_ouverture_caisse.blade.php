@if($donnees_derniere_ouverture_fermeture_caisse[0]->action == 2)
<div class="offcanvas-header">
    <span class="badge rounded-pill bg-danger fs-6 px-4 py-2 shadow-sm">
        <i class="ti ti-calendar-event me-2"></i> Dernière activité : {{date_fr($donnees_derniere_ouverture_fermeture_caisse[0]->datecaisse)}}
    </span>
    <button id="btn_ferme_offcanvas" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div id="div_body_offcanvas" class="offcanvas-body my-auto mx-0 flex-grow-0">
    <div class="mb-3">
        <div class="divider divider-dashed">
            <div class="divider-text fs-5 fw-bold">
                Montant du report à nouveau
            </div>
        </div>
        <span class="badge bg-label-success fs-2 w-100 shadow-sm py-3 mb-3">
            <span class="fw-bold">{{number_format($donnees_derniere_ouverture_fermeture_caisse[0]->mtcaisse, 0, ',', '.')}} F.CFA</span>
        </span>
    </div>
    <div class="bg-light rounded-3 p-3">
        <div class="text-center">
            <button onclick="ouvrir_la_caisse('{{$page_retour}}');" type="button" class="btn rounded-pill btn-success btn-lg px-4 shadow">
                <i class="tf-icons ti ti-check ti-xs me-1"></i> Ouvrir la caisse
            </button>
        </div>
    </div>
</div>
<input type="hidden" id="montant_report" value="{{$donnees_derniere_ouverture_fermeture_caisse[0]->mtcaisse}}">
@else
<div class="alert alert-dark d-flex align-items-center" role="alert">
    <span class="alert-icon text-dark me-2">
        <i class="ti ti-barcode ti-xs"></i>
    </span>
    La dernière fermeture de caisse n'a pas été effectuée.
</div>
@endif
<script>
    $('#row_observation').hide();
    $('#div_autre_observation').hide();
    $('#div_btn_enreg_verdict').hide();
    $('#div_form_historique').hide();

    verdict = '';
    observation_predefinie = '';

    function selectionne_verdict()
    {
        if($('#verdict').val() == '')
        {
            $('#row_observation').hide(250);
            $('#div_autre_observation').hide(250);
            $('#div_btn_enreg_verdict').hide(250);
        }

        if($('#verdict').val() == 'Contact injoignable')
        {
            $('#row_observation').hide(250);
            $('#div_autre_observation').hide(250);
            $('#div_btn_enreg_verdict').show(250);
            verdict = '2';
        }

        if($('#verdict').val() == 'Contact joignable')
        {
            $('#row_observation').show(250);
            $('#div_autre_observation').hide(250);
            $('#div_btn_enreg_verdict').hide(250);
            verdict = '1';
        }
    }

    function selectionne_observation()
    {
        if($('#observation_verdict').val() == '')
        {
            $('#row_observation').show(250);
            $('#div_autre_observation').hide(250);
            $('#div_btn_enreg_verdict').hide(250);
            observation_predefinie = '';
        }else if($('#observation_verdict').val() == 'Saisir une autre raison')
        {
            $('#row_observation').show(250);
            $('#div_autre_observation').show(250);
            $('#div_btn_enreg_verdict').show(250);
            observation_predefinie = 'non';
        }else
        {
            $('#row_observation').show(250);
            $('#div_autre_observation').hide(250);
            $('#div_btn_enreg_verdict').show(250);
            observation_predefinie = 'oui';
        }
    }

    $('#chekbox_historique').click (function(){
        if($('#chekbox_historique').is(':checked')){$("#div_form_historique").show(250);}else{$("#div_form_historique").hide(250);}
    });
</script>
