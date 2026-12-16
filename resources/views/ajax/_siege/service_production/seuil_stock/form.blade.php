@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<style>
    .custom-card {
        border: none;
        border-radius: 18px;
        box-shadow: 0 6px 32px rgba(91, 204, 246, 0.18);
        background: #fafdff;
        margin-top: 28px;
        padding-bottom: 10px;
    }
    .custom-btn-primary {
        background: linear-gradient(90deg, #5bccf6 0%, #3586ff 100%);
        border: none;
        color: #fff;
        font-weight: 700;
        border-radius: 10px;
        padding: 12px 36px;
        font-size: 1.15rem;
        box-shadow: 0 2px 12px rgba(53, 134, 255, 0.13);
        transition: background 0.2s, transform 0.15s;
    }
    .custom-btn-primary:hover, .custom-btn-primary:focus {
        background: linear-gradient(90deg, #3586ff 0%, #5bccf6 100%);
        transform: translateY(-2px) scale(1.03);
    }
    .custom-form-control {
        border-radius: 10px;
        border: 1.5px solid #e0e7ef;
        font-size: 1.15rem;
        padding: 10px 16px;
        box-shadow: none;
        transition: border 0.2s, box-shadow 0.2s;
        background: #f7fbfd;
    }
    .custom-form-control:focus {
        border: 2px solid #5bccf6;
        outline: none;
        box-shadow: 0 0 0 2px #5bccf633;
    }
    .custom-radio {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .custom-radio input[type="radio"] {
        opacity: 0;
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
        z-index: 2;
        margin: 0;
    }
    .custom-radio .custom-radio-box {
        width: 28px;
        height: 28px;
        border: 2.5px solid #5bccf6;
        border-radius: 50%;
        background: #fff;
        margin-right: 12px;
        position: relative;
        transition: border-color 0.2s, box-shadow 0.2s;
        box-shadow: 0 2px 8px rgba(91,204,246,0.08);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .custom-radio input[type="radio"]:focus + .custom-radio-box {
        border-color: #3586ff;
        box-shadow: 0 0 0 3px #5bccf655;
    }
    .custom-radio input[type="radio"]:checked + .custom-radio-box {
        border-color: #3586ff;
        background: linear-gradient(90deg, #5bccf6 0%, #3586ff 100%);
        box-shadow: 0 0 0 3px #5bccf633;
    }
    .custom-radio .custom-radio-dot {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #fff;
        opacity: 0;
        transition: opacity 0.18s, background 0.18s;
    }
    .custom-radio input[type="radio"]:checked + .custom-radio-box .custom-radio-dot {
        opacity: 1;
        background: #fff;
        box-shadow: 0 0 6px #3586ff44;
    }
    .custom-radio .switch-label {
        font-size: 1.13rem;
        color: #3586ff;
        font-weight: 800;
        letter-spacing: 0.5px;
        transition: color 0.2s;
        margin-bottom: 0;
        user-select: none;
    }
    .custom-radio input[type="radio"]:checked ~ .switch-label {
        color: #0a3a5c;
        text-shadow: 0 1px 0 #b6eaff;
    }
    .custom-section-title {
        font-size: 1.35rem;
        color: #3586ff;
        font-weight: 800;
        margin-bottom: 22px;
        letter-spacing: 0.5px;
        text-shadow: 0 1px 0 #e6f7ff;
    }
    .custom-header-link {
        color: #3586ff;
        font-weight: bold;
        text-decoration: none;
        transition: color 0.2s;
    }
    .custom-header-link:hover {
        color: #5bccf6;
        text-decoration: underline;
    }
    @media (max-width: 768px) {
        .custom-card { padding: 10px 2px 18px 2px; }
        .custom-section-title { font-size: 1.1rem; }
        .custom-btn-primary { font-size: 1rem; padding: 10px 10px; }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row align-items-center mb-3">
        <div class="col-md-12 custom-section-title">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" class="custom-header-link">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-plus'></i> {{$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card custom-card">
            <div class="card-body">
                <div class="row align-items-center justify-content-center flex-wrap g-2" style="gap:0;">
                    <div class="col-lg-4 col-md-4 col-12 mb-2 custom-radio">
                        <label class="w-100 d-flex align-items-center" style="cursor: pointer;">
                            <input type="radio" name="type_seuil" id="prestataire" tabindex="0">
                            <span class="custom-radio-box">
                                <span class="custom-radio-dot"></span>
                            </span>
                            <span class="switch-label w-100">Seuil prestataire</span>
                        </label>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12 mb-2 custom-radio">
                        <label class="w-100 d-flex align-items-center" style="cursor: pointer;">
                            <input type="radio" name="type_seuil" id="assure" tabindex="0">
                            <span class="custom-radio-box">
                                <span class="custom-radio-dot"></span>
                            </span>
                            <span class="switch-label w-100">Seuil assuré</span>
                        </label>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12 d-flex align-items-center mb-2" style="gap:10px;">
                        <input style="font-size: 1.25rem; color: #e74c3c; font-weight: bold; background: #fff; max-width: 180px;" type="text" id="seuil" class="form-control custom-form-control champ_positif me-2" placeholder="Saisir un seuil *" />
                        <div id="div_btn_verif" style="min-width:120px;">
                            <button onclick="verifie_seuil();" type="button" class="custom-btn-primary w-100">Vérifier <i class="ti ti-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>

<input type="hidden" id="action_recherche_seuil" value="{{('recherche_seuil')}}">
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

    function verifie_seuil()
    {
        var seuil = $('#seuil').val();
        var type_seuil = "";

        if($($('#prestataire')).is(':checked'))
        {
            type_seuil = "prestataire";
        }

        if($($('#assure')).is(':checked'))
        {
            type_seuil = "assure";
        }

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

        if (type_seuil.replace(/\s+/g, '') == '')
        {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le seuil que vous voulez vérifier svp.</font>'
            })
            return;
        }

        if (seuil.replace(/\s+/g, '') == '')
        {
            $('#seuil').focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le seuil svp.</font>'
            })
            return;
        }

        $('#div_btn_verif').hide(80);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_recherche_seuil").val(),
            data: { 'type_seuil': type_seuil, 'seuil': seuil },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $('#div_btn_verif').show(80);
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
