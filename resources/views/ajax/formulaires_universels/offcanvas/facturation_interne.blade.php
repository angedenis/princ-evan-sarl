@php
    $decoup_infos = explode('|', $nomassure ?? '');
@endphp
<style>
    .offcanvas-facturation .header-badge {
        background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
        color: #fff;
        padding: 0.4rem 0.9rem;
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(37, 99, 235, 0.35);
    }

    .offcanvas-facturation .section-title {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.45rem 1rem;
        color: #334155;
        font-weight: 700;
        text-align: center;
    }

    .offcanvas-facturation .avatar-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1rem;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
    }

    .offcanvas-facturation .avatar-card img {
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
    }

    .offcanvas-facturation .info-name {
        font-weight: 800;
        color: #0f172a;
        font-size: 1rem;
    }

    .offcanvas-facturation .info-pill {
        display: inline-block;
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
        background: #eef2ff;
        color: #1d4ed8;
        font-weight: 700;
        letter-spacing: 0.03em;
        margin-bottom: 0.5rem;
    }

    .offcanvas-facturation .form-control {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .offcanvas-facturation .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
    }

    .offcanvas-facturation .btn {
        border-radius: 10px;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(59, 130, 246, 0.25);
    }

    .offcanvas-facturation .cta-box {
        background: #f1f5f9;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
</style>
<div class="offcanvas-header offcanvas-facturation">
    <span class="header-badge">Prise en charge : <strong>{{$numbon ?? ''}}</strong></span>
    <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div id="div_body_offcanvas" class="offcanvas-body my-auto mx-0 flex-grow-0 offcanvas-facturation">
    <div class="section-title mb-3">Informations du patient</div>
    <div class="avatar-card mb-4">
        <div class="d-flex align-items-center flex-column">
            <img class="img-fluid my-3" src="{{photo_assure($matricule)}}" height="130px" width="180px" alt="Photo assuré" />
            <div class="customer-info text-center">
                <div class="info-pill">{{$matricule ?? ''}}</div>
                <div class="info-name">{{$decoup_infos[0] ?? ''}}</div>
                <div class="text-danger fw-bold">{{$decoup_infos[1] ?? ''}}</div>
                <div class="text-muted">Date du bon : {{date_fr($decoup_infos[2]) ?? ''}}</div>
            </div>
        </div>
    </div>
    <div class="section-title mb-3">Montant</div>
    <div class="fw-medium col-md-12">
        <label for="montant_facture" class="form-label" style="font-size: 12pt; font-weight: bold;">Part SOGEMAD (F.CFA) *</label>
        <input style="font-size: 14pt; font-weight: bold; color: red;" class="form-control champ_positif" type="number" id="montant_facture" placeholder="Saisir le montant ici" autocomplete="off" value="{{$decoup_infos[3] ?? '0'}}">
        <span id="erreur_montant"></span>
    </div>
    <br>
    <div id="" class="cta-box" style="width: 100%;">
        <br>
        <center>
            <button onclick="enregistrer_facturation_interne();" type="button" class="btn btn-success waves-effect">
                Valider le montant
                <i class="ti ti-check me-1"></i>
            </button>
        </center>
        <br>
    </div>
</div>

<input type="hidden" value="{{$table ?? ''}}" id="table">
<input type="hidden" value="{{$champ_bd ?? ''}}" id="champ_bd">
<input type="hidden" value="{{$numbon ?? ''}}" id="numbon">
<input type="hidden" value="{{$decoup_infos[4] ?? '0'}}" id="page_retour">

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
