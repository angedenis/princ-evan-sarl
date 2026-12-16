
<style>
    .modern-page-connexion {
        padding: 0.5rem 0 1.2rem;
    }
    .modern-page-header-connexion {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        margin-bottom: 1.2rem;
        padding: 0.7rem 0.2rem;
    }
    .modern-page-header-connexion .badge-connexion {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 50%, #dcfce7 100%);
        color: #14532d;
        box-shadow: 0 10px 18px rgba(20, 83, 45, 0.10);
        font-size: 1.25rem;
    }
    .modern-page-header-connexion .title-connexion {
        margin: 0;
        font-size: 1.4rem;
        font-weight: 700;
        color: #1e293b;
        letter-spacing: 0.01em;
    }
    .modern-page-header-connexion .subtitle-connexion {
        display: block;
        color: #64748b;
        font-size: 0.88rem;
        margin-top: 0.15rem;
    }
    .modern-card-connexion {
        background: linear-gradient(180deg, rgba(255,255,255,0.96) 0%, rgba(248,250,252,0.98) 100%);
        border-radius: 22px;
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.10);
        border: 1px solid rgba(148, 163, 184, 0.18);
        padding: 1.4rem 1.3rem 1.2rem;
        margin-bottom: 1.2rem;
        position: relative;
        overflow: hidden;
    }
    .modern-card-connexion::before {
        content: "";
        position: absolute;
        inset: 0 auto auto 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #16a34a 0%, #84cc16 42%, #22c55e 100%);
    }
    .modern-card-connexion .field-wrap {
        position: relative;
    }
    .modern-card-connexion .field-wrap .field-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 1.05rem;
        pointer-events: none;
    }
    .modern-card-connexion .select2-container {
        width: 100% !important;
    }
    .modern-card-connexion .form-select,
    .modern-card-connexion .select2-container--default .select2-selection--single {
        border-radius: 12px !important;
        border: 1px solid #dbe5f4 !important;
        font-size: 1rem;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        background: #fff;
        color: #1f2937;
        transition: border 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        min-height: 52px;
    }
    .modern-card-connexion .field-wrap .select2-container--default .select2-selection--single {
        padding-left: 2.7rem !important;
    }
    .modern-card-connexion .form-select:focus,
    .modern-card-connexion .select2-container--default.select2-container--focus .select2-selection--single,
    .modern-card-connexion .select2-container--default .select2-selection--single:focus {
        border-color: #60a5fa !important;
        box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.15);
        background: #fff;
    }
    .modern-card-connexion .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 50px;
        padding-left: 0.8rem;
        color: #0f172a;
        font-size: 1rem;
    }
    .modern-card-connexion .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 50px;
        width: 42px;
        border-left: 1px solid #e2e8f0;
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 0 12px 12px 0;
    }
    .modern-card-connexion .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #475569 transparent transparent transparent;
        border-width: 6px 5px 0 5px;
        margin-left: -4px;
        margin-top: -2px;
    }
    .modern-card-connexion .select2-dropdown {
        border-radius: 12px !important;
        border: 1px solid #dbe5f4 !important;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.12);
        overflow: hidden;
    }
    .modern-card-connexion .select2-results__option {
        padding: 0.8rem 1rem;
        font-size: 0.98rem;
    }
    .modern-card-connexion .select2-results__option--highlighted {
        background-color: #ecfeff;
        color: #0f172a;
    }
    .modern-card-connexion .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.5rem;
    }
    .modern-card-connexion .helper-text {
        color: #64748b;
        font-size: 0.8rem;
        margin-top: 0.4rem;
    }
    .modern-card-connexion .modern-btn-connexion {
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.02rem;
        box-shadow: 0 10px 18px rgba(34, 197, 94, 0.18);
        background: linear-gradient(90deg, #16a34a 0%, #65a30d 100%);
        color: #fff;
        border: none;
        padding: 0.78rem 1.2rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        letter-spacing: 0.1px;
        width: 100%;
        min-height: 52px;
    }
    .modern-card-connexion .modern-btn-connexion:hover {
        background: linear-gradient(90deg, #22c55e 0%, #4d7c0f 100%);
        color: #fff;
        box-shadow: 0 14px 22px rgba(22, 163, 74, 0.22);
        transform: translateY(-1px);
    }
    @media (max-width: 900px) {
        .modern-page-header-connexion {
            flex-direction: column;
            align-items: flex-start;
        }
        .modern-card-connexion {
            padding: 1rem 0.8rem 0.9rem;
        }
        .modern-card-connexion .modern-btn-connexion {
            padding: 0.78rem 0.8rem;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y modern-page-connexion">
    <div class="row">
        <div class="col-md-12 mb-3">
            <div class="modern-page-header-connexion">
                <span class="badge-connexion"><i class='menu-icon tf-icons ti ti-building'></i></span>
                <div>
                    <h4 class="title-connexion">{{$bandeau}}</h4>
                    <span class="subtitle-connexion">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: 600; color: #475569; text-decoration: none;">
                            Accueil
                        </a>
                        <span class="mx-1">/</span>
                        Connexion prestataire
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-connexion">
            <div id="card_retour_succes" class="card-body p-0">
                <form onsubmit="event.preventDefault(); se_connecter_en_tant_que_prestataire();">
                    <div class="row align-items-end g-3">
                        <div class="mb-2 col-md-7">
                            <label for="codpresta" class="form-label">Prestataire</label>
                            <div class="field-wrap">
                                <span class="field-icon"><i class='menu-icon tf-icons ti ti-user-check'></i></span>
                                <select id="codpresta" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez un prestataire *</option>
                                    @foreach($presta as $value)
                                        <option value="{{$value->codpresta}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="helper-text">Choisissez le prestataire avec lequel vous souhaitez vous connecter.</div>
                        </div>
                        <div class="mb-2 col-md-5" id="div_se_connecter_en_tant_que_prestataire">
                            <button type="submit" class="modern-btn-connexion">
                                Se connecter <i class='menu-icon tf-icons ti ti-arrow-right'></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="div_retour"></div>
</div>
<input type="hidden" id="action_se_connecter_en_tant_que_prestataire" value="{{('se_connecter_en_tant_que_prestataire')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    function se_connecter_en_tant_que_prestataire()
    {
        var codpresta = $("#codpresta").val();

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

        if (codpresta.replace(/\s+/g, '') == '0')
        {
            $("#codpresta").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner un prestataire svp.</font>'
            })
            return;
        }

        $("#div_se_connecter_en_tant_que_prestataire").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_se_connecter_en_tant_que_prestataire").val(),
            data: { 'codpresta': codpresta },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $("#div_se_connecter_en_tant_que_prestataire").show(150);

                if ($("#status").val() == 'erreur')
                {
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })
                    return;
                }
                $("#div_retour").hide();
                $("#card_retour_succes").html(response);
                location.href = "";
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
