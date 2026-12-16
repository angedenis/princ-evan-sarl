
<style>
    .presc-renouv-bg {
        background: #f4f8fb;
        min-height: 60vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5em 0;
    }
    .presc-renouv-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(32, 72, 112, 0.13);
        padding: 2.2em 2.5em 1.7em 2.5em;
        max-width: 480px;
        width: 100%;
        margin: 0 auto;
        border: 1.5px solid #5bccf6;
    }
    .presc-renouv-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.2em;
    }
    .presc-renouv-matricule {
        font-size: 1em;
        background: #ff4d4f;
        color: #fff;
        border-radius: 999px;
        padding: 0.5em 1.2em;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(255, 77, 79, 0.13);
    }
    .presc-renouv-title {
        font-size: 1.3em;
        font-weight: 700;
        color: #2563eb;
        text-align: center;
        margin-bottom: 1.5em;
        letter-spacing: 0.5px;
    }
    .presc-renouv-badge {
        display: block;
        width: 100%;
        margin-bottom: 10px;
        font-size: 1.1em;
        background: #e6f0fa;
        color: #204870;
        border-radius: 8px;
        padding: 0.7em 0;
        font-weight: 600;
        text-align: center;
    }
    @media (max-width: 600px) {
        .presc-renouv-card { padding: 1.2em 0.5em; }
        .presc-renouv-title { font-size: 1.1em; }
    }
</style>

<div class="presc-renouv-bg">
    <div class="presc-renouv-card">
        <div class="presc-renouv-header">
            <span class="presc-renouv-matricule">Matricule : <strong>{{$matricule ?? ''}}</strong></span>
            <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="presc-renouv-title">
            <i class="ti ti-refresh"></i> Prescriptions à renouveller
        </div>
        @foreach($donnees as $value)
            <span class="presc-renouv-badge">
                {{$value->pr_nom}}
            </span>
        @endforeach
    </div>
</div>

<script>
    $('#row_observation').hide();
    $('#div_autre_observation').hide();
    $('#div_btn_enreg_verdict').hide();
    $('#div_form_historique').hide();
    $('#div_motif_refus_direct').hide();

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
            $('#div_motif_refus_direct').hide(250);
            $('#div_btn_enreg_verdict').show(250);
            verdict = '2';
        }

        if($('#verdict').val() == 'Contact joignable')
        {
            $('#row_observation').show(250);
            $('#div_autre_observation').hide(250);
            $('#div_motif_refus_direct').hide(250);
            $('#div_btn_enreg_verdict').hide(250);
            verdict = '1';
        }

        if($('#verdict').val() == 'Refus direct')
        {
            $('#row_observation').hide(250);
            $('#div_autre_observation').hide(250);
            $('#div_motif_refus_direct').show(250);
            $('#div_btn_enreg_verdict').show(250);
            verdict = '3';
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
