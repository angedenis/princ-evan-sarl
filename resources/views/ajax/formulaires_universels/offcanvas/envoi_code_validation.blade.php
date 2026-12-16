<style>
    .modern-offcanvas-card {
        background: #fcfdff;
        border-radius: 18px;
        box-shadow: 0 4px 18px rgba(60, 72, 88, 0.10);
        padding: 2rem 1.2rem 1.2rem 1.2rem;
        margin-bottom: 1.2rem;
        margin-top: 0.5rem;
        transition: box-shadow 0.3s;
        position: relative;
    }
    .modern-offcanvas-card .modern-badge-numbon {
        font-size: 1.05rem;
        border-radius: 10px;
        padding: 0.25rem 1rem;
        font-weight: 600;
        background: #e3e8f7;
        color: #2d2d44;
        box-shadow: 0 1px 3px rgba(60, 72, 88, 0.08);
        margin-bottom: 0.7rem;
        display: inline-block;
        border: 1px solid #d0d8ee;
        letter-spacing: 0.5px;
    }
    .modern-offcanvas-card .modern-avatar {
        box-shadow: 0 2px 8px rgba(60, 72, 88, 0.10);
        border: 2px solid #e3e8f7;
        border-radius: 50%;
        width: 110px;
        height: 110px;
        object-fit: cover;
        margin-bottom: 0.7rem;
        background: #f4f7fd;
    }
    .modern-offcanvas-card .modern-patient-id {
        color: #4b4b6b;
        font-size: 1.02rem;
        font-weight: 600;
        margin-bottom: 0.1rem;
        letter-spacing: 0.2px;
    }
    .modern-offcanvas-card .modern-patient-name {
        color: #22223b;
        font-size: 1.13rem;
        font-weight: 700;
        margin-bottom: 0.2rem;
        letter-spacing: 0.2px;
    }
    .modern-offcanvas-card .modern-divider-title {
        font-size: 1.01rem;
        color: #5a5a7a;
        font-weight: 500;
        background: #f4f7fd;
        border-radius: 7px;
        padding: 0.18rem 0.7rem;
        margin: 0 0.5rem;
        display: inline-block;
        letter-spacing: 0.2px;
    }
    .modern-offcanvas-card .modern-input {
        border-radius: 8px;
        border: 1px solid #d0d8ee;
        font-weight: 500;
        font-size: 1.01rem;
        box-shadow: 0 1px 3px rgba(60, 72, 88, 0.06);
        margin-bottom: 0.5rem;
        background: #f8fafd;
        transition: border 0.2s, box-shadow 0.2s;
        color: #22223b;
    }
    .modern-offcanvas-card .modern-input:focus {
        border: 1.5px solid #58b8e5;
        box-shadow: 0 2px 8px rgba(88, 184, 229, 0.13);
        background: #fff;
        color: #22223b;
    }
    .modern-offcanvas-card .modern-btn-send {
        border-radius: 10px;
        font-weight: 600;
        font-size: 1.05rem;
        box-shadow: 0 2px 8px rgba(60, 72, 88, 0.10);
        background: linear-gradient(90deg, #56ab2f 0%, #a8e063 100%);
        color: #fff;
        border: none;
        padding: 0.6rem 2rem;
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        letter-spacing: 0.2px;
    }
    .modern-offcanvas-card .modern-btn-send:hover {
        background: linear-gradient(90deg, #a8e063 0%, #56ab2f 100%);
        color: #fff;
        box-shadow: 0 4px 16px rgba(60, 72, 88, 0.13);
    }
    @media (max-width: 900px) {
        .modern-offcanvas-card {
            padding: 1.1rem 0.5rem 1.1rem 0.5rem;
        }
        .modern-offcanvas-card .modern-btn-send {
            width: 100%;
            padding: 0.7rem 0;
        }
        .modern-offcanvas-card .modern-avatar {
            width: 80px;
            height: 80px;
        }
    }
</style>
<div class="offcanvas-header" style="background: #f7fafd; border-radius: 18px 18px 0 0; border-bottom: 1px solid #e3e8f7;">
        <span class="modern-badge-numbon">Prise en charge : <strong>{{$numbon ?? ''}}</strong></span>
        <button id="btn_ferme_offcanvas" style="color: #e74c3c;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div id="div_retour_envoi_code" style="overflow:auto; width:100%;">
        <div id="div_body_offcanvas" class="offcanvas-body my-auto mx-0 flex-grow-0 modern-offcanvas-card">
                <div class="text-center mb-3">
                        <img class="modern-avatar" src="{{photo_assure($matricule)}}" alt="Photo assuré" />
                        <div class="modern-patient-id">{{$matricule ?? ''}}</div>
                        <div class="modern-patient-name">{{$nomassure ?? ''}}</div>
                </div>
                <div class="divider divider-dashed text-center mb-3">
                        <span class="modern-divider-title">Informations du patient</span>
                </div>
                <div class="divider divider-dashed text-center mb-3">
                        <span class="modern-divider-title">Message à envoyer</span>
                </div>
                <div class="fw-medium col-md-12">
                        <label for="contact_patient" class="form-label col-form-label"><strong>Contact * :</strong></label>
                        <input class="form-control modern-input" type="text" id="contact_patient" value="+225{{$contact}}" placeholder="Numéro de téléphone"><br>
                        <label for="sms" class="form-label col-form-label"><strong>Message * :</strong></label>
                        <textarea class="form-control modern-input" id="sms" rows="4" placeholder="Message à envoyer">{{$message}}</textarea>
                        <br>
                        <div class="text-center">
                                <button onclick="envoi_sms('2', 'offcanvas');" type="button" class="modern-btn-send">
                                        <i class="ti ti-send me-1"></i> Envoyer le message
                                </button>
                        </div>
                </div>
        </div>
</div>

{{-- <div id="retour_div000"></div> --}}

<input type="hidden" value="{{$table ?? ''}}" id="table">
<input type="hidden" value="{{$champ_bd ?? ''}}" id="champ_bd">
<input type="hidden" value="{{$numbon ?? ''}}" id="numbon">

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
