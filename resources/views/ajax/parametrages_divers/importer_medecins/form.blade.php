<style>
    .modern-breadcrumb-import {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1.1em 1.5em 1.1em 1.2em;
        margin-bottom: 1.2em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        display: flex;
        align-items: center;
        gap: 0.7em;
        font-size: 1.08em;
    }
    .modern-breadcrumb-import a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-import a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-import {
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.5em 1.5em 1.5em 1.5em;
        border-top: 5px solid #5bccf6;
        border-bottom: 2px solid #5bccf6;
        border-left: 2px solid #5bccf6;
        border-right: 2px solid #5bccf6;
        transition: box-shadow 0.18s;
    }
    .modern-card-import:hover {
        box-shadow: 0 12px 36px 0 rgba(44, 62, 80, 0.18);
    }
    .modern-card-import .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 1em;
        margin-bottom: 0.2em;
    }
    .modern-card-import input.form-control, .modern-card-import select.form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 1.08em;
        box-shadow: none;
        transition: border-color 0.2s;
    }
    .modern-card-import input.form-control:focus, .modern-card-import select.form-select:focus {
        border-color: #5bccf6;
        box-shadow: 0 0 0 2px #5bccf633;
    }
    .modern-btn-import {
        background: linear-gradient(90deg, #38bdf8 0%, #6366f1 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.08em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.75em 2.2em;
        min-width: 220px;
        margin: 0.5em 0;
    }
    .modern-btn-import:hover {
        background: linear-gradient(90deg, #6366f1 0%, #38bdf8 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    #div_btn_charger_fichier {
        background: #f1f5f9;
        border-radius: 14px;
        width: 100%;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        margin-top: 1.2em;
        margin-bottom: 1.2em;
        padding: 1.2em 0;
    }
    @media (max-width: 700px) {
        .modern-breadcrumb-import {
            font-size: 0.98em;
            padding: 0.7em 0.7em 0.7em 0.7em;
        }
        .modern-card-import {
            padding: 0.5em 0.2em 0.5em 0.2em;
        }
        .modern-btn-import {
            min-width: 100%;
            width: 100%;
            padding: 0.75em 0.5em;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="modern-breadcrumb-import">
        <a onclick="appelle_page('parametrages_divers')">Paramétrages divers</a> /
        <span style="color:#2f1c9c;"><i class="menu-icon tf-icons ti ti-upload"></i> {{$bandeau}}</span>
    </div>
    <div class="col-12">
        <div class="modern-card-import">
            <div id="card_import_succes" class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-6 col-12 mb-2">
                        <label for="prestataire" class="form-label">Prestataire *</label>
                        <select id="prestataire" class="select2 form-select form-select-lg">
                            <option value="0">Sélectionnez un prestataire *</option>
                            @foreach($presta as $value)
                                <option value="{{$value->codpresta}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-12 mb-2">
                        <label for="fichier" class="form-label">Charger le fichier médecins *</label>
                        <input class="form-control" type="file" id="fichier" placeholder="Fichier médecins *" accept=".csv,.xlsx,.txt">
                        {{-- <small class="text-muted">Format CSV attendu : nom_medecin,specialite,numero_ordre,contact</small> --}}
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div id="div_btn_charger_fichier">
                            <center>
                                <button onclick="extrait_et_charge_donnees_medecins();" type="button" class="modern-btn-import">
                                    <i class="menu-icon tf-icons ti ti-list"></i> Extraire & lister les données
                                </button>
                            </center>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour"></div>
</div>
<input type="hidden" id="action_chargement_fichier_medecins" value="{{('chargement_fichier_medecins')}}">
<input type="hidden" id="action_enregistrement_donnees_medecins" value="{{('enregistrement_donnees_medecins')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    function extrait_et_charge_donnees_medecins()
    {
        var prestataire = $("#prestataire").val();
        var fichier = $("#fichier").val();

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

        if (prestataire.replace(/\s+/g, '') == '0')
        {
            $('#prestataire').focus();
            $('html, body').animate({ scrollTop: $('#prestataire').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le prestataire svp.</font>'
            })
            return;
        }

        if (fichier.replace(/\s+/g, '') == '')
        {
            $('#fichier').focus();
            $('html, body').animate({ scrollTop: $('#fichier').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Chargez le fichier médecins svp.</font>'
            })
            return;
        }

        // Créer un objet FormData
        var formData = new FormData();
        // Récupérer le fichier
        var fichier = $('#fichier')[0].files[0];
        // Ajouter le fichier au FormData
        formData.append('fichier', fichier);
        formData.append('prestataire', prestataire);

        $("#div_btn_charger_fichier").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_chargement_fichier_medecins").val(),
            data: formData,
            type: 'POST',
            contentType: false,
            cache: false,
            processData: false,
            success: function(response) {
                $("#div_retour").html(response);
                $("#div_btn_charger_fichier").show(150);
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

    function enregistrer_medecins()
    {
        var prestataire = $("#prestataire").val();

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

        if (prestataire.replace(/\s+/g, '') == '0')
        {
            $('#prestataire').focus();
            $('html, body').animate({ scrollTop: $('#prestataire').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le prestataire svp.</font>'
            })
            return;
        }

        // Créer un objet FormData
        var formData = new FormData();
        // Ajouter le prestataire au FormData
        formData.append('prestataire', prestataire);

        $("#div_btn_charger_fichier").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_enregistrement_donnees_medecins").val(),
            data: formData,
            type: 'POST',
            contentType: false,
            cache: false,
            processData: false,
            success: function(response) {
                $("#div_retour").html(response);
                $("#div_btn_charger_fichier").show(150);
                Toast.fire({
                        icon: 'success',
                        title: 'Opération effectuée avec succès !'
                    })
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
