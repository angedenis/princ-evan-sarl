<style>
    .sms-card {
        border: 1px solid #5bccf6;
        border-top-width: 4px;
        border-radius: 12px;
        box-shadow: 0 14px 30px rgba(0, 0, 0, 0.18);
        background: linear-gradient(180deg, #f7fbff 0%, #ffffff 40%);
        overflow: hidden;
        font-family: "Poppins", "Segoe UI", sans-serif;
    }
    .sms-card-header {
        background: linear-gradient(90deg, #0ea5e9 0%, #22d3ee 100%);
        color: #053342;
        text-align: center;
        padding: 0.9rem 1rem;
    }
    .sms-badge {
        font-size: 0.95rem;
        padding: 0.55rem 1.4rem;
        border-radius: 999px;
        box-shadow: 0 10px 18px rgba(0, 0, 0, 0.25);
        letter-spacing: 0.3px;
    }
    .sms-section-title {
        font-size: 1.1rem;
        letter-spacing: 0.4px;
        color: #0f3340;
    }
    .sms-section {
        border: 1px solid rgba(88, 184, 229, 0.6);
        border-radius: 10px;
        background: #f9fdff;
        padding: 0.9rem 1rem;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.8);
    }
    .sms-label {
        font-weight: 700;
        color: #0f3340;
    }
    .sms-input {
        border: 1px solid #d6ecf7;
        border-radius: 8px;
        background: #ffffff;
    }
    .sms-contact {
        color: #c1121f;
        font-weight: 700;
        font-size: 1rem;
        letter-spacing: 0.3px;
    }
    .sms-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        justify-content: center;
        align-items: stretch;
        padding: 0.25rem 0 0.5rem;
    }
    .sms-action {
        min-width: 220px;
    }
    .sms-btn {
        width: 100%;
        margin-bottom: 0.25rem;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }
    @media (max-width: 767px) {
        .sms-action {
            min-width: 100%;
        }
    }
</style>

<div class="col-xl-12">
    <div class="card mb-4 sms-card">
        <div class="sms-card-header">
            <span class="badge rounded-pill bg-{{$class}} sms-badge">
                {{$bandeau}}
            </span>
        </div>
        @if($message != '')
        <div class="divider divider-dashed">
            <div class="divider-text sms-section-title">
                <strong>
                    Contact & message
                </strong>
            </div>
        </div>
        <div class="sms-section">
            <div class="row">
                <div class="fw-medium col-md-6">
                    <label for="contact_patient" class="form-label col-form-label sms-label">Contact du patient</label>
                    <input class="form-control form-control-sm sms-input sms-contact" type="text" id="contact_patient" value="+225{{$contact_patient}}">
                </div>
                <div class="fw-medium col-md-6">
                    <label for="sms" class="form-label col-form-label sms-label">Message a envoyer</label>
                    <textarea class="form-control sms-input" id="sms" rows="2" placeholder="Message a envoyer">{{$message}}</textarea>
                </div>
            </div>
        </div>
        <div class="divider divider-dashed">
            <div class="divider-text sms-section-title">
                <strong>
                    Envoyer le message
                </strong>
            </div>
        </div>
        @endif
        <div class="row card-header sms-actions">
            @if($message != '')
            <div class="fw-medium col-md-4 sms-action">
                <button onclick="envoi_sms('2');" type="button" class="btn btn-success waves-effect sms-btn">Envoyer le message <i class="ti ti-send me-1"></i></button>
            </div>
            <div class="fw-medium col-md-4 sms-action">
                <button onclick="appelle_page('traiter_demandes');" type="button" class="btn btn-youtube waves-effect sms-btn">Ne pas envoyer <i class="ti ti-x me-1"></i></button>
            </div>
            @endif

            @if($class == 'success')
                @if($natpch ?? '0' == '3')
                <div class="fw-medium col-md-4 sms-action">
                    <a target="_blank" href="{{URL('code/'.$num_demande)}}">
                        <button type="button" class="btn btn-warning waves-effect sms-btn">Code de validation <i class="ti ti-printer me-1"></i></button>
                    </a>
                </div>
                @endif
                <div class="fw-medium col-md-4 sms-action">
                    <a target="_blank" href="{{URL($controller_impression.'/'.$num_demande)}}">
                        <button type="button" class="btn btn-primary waves-effect sms-btn">Imprimer <i class="ti ti-printer me-1"></i></button>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
