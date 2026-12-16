
<style>
    .modern-breadcrumb-bon {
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
    .modern-breadcrumb-bon a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-bon a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-bon {
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.2em 1.2em 1.2em 1.2em;
        border-top: 4px solid #58b8e5;
        border-bottom: 2px solid #58b8e5;
        border-left: 2px solid #58b8e5;
        border-right: 2px solid #58b8e5;
        transition: box-shadow 0.18s;
    }
    .modern-card-bon:hover {
        box-shadow: 0 12px 36px 0 rgba(44, 62, 80, 0.18);
    }
    .modern-card-bon .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 1em;
        margin-bottom: 0.2em;
    }
    .modern-card-bon input.form-control, .modern-card-bon select.form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 1.08em;
        box-shadow: none;
        transition: border-color 0.2s;
    }
    .modern-card-bon input.form-control:focus, .modern-card-bon select.form-select:focus {
        border-color: #58b8e5;
        box-shadow: 0 0 0 2px #58b8e533;
    }
    .modern-card-bon .modern-btn-bon-success {
        width: 100%;
        background: linear-gradient(90deg, #22c55e 0%, #2563eb 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.08em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.65em 0;
        margin-right: 0.5em;
    }
    .modern-card-bon .modern-btn-bon-success:hover {
        background: linear-gradient(90deg, #2563eb 0%, #22c55e 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    .modern-card-bon .modern-btn-bon-cancel {
        width: 100%;
        background: linear-gradient(90deg, #e11d48 0%, #fbbf24 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.08em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.65em 0;
    }
    .modern-card-bon .modern-btn-bon-cancel:hover {
        background: linear-gradient(90deg, #fbbf24 0%, #e11d48 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    @media (max-width: 700px) {
        .modern-breadcrumb-bon {
            font-size: 0.98em;
            padding: 0.7em 0.7em 0.7em 0.7em;
        }
        .modern-card-bon {
            padding: 0.5em 0.2em 0.5em 0.2em;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="modern-breadcrumb-bon">
        <a onclick="appelle_page('accueil')">Accueil</a> /
        <a onclick="appelle_page('parametrages_divers')"><strong>Paramétrages divers</strong></a> /
        <span style="color:#2f1c9c;"><i class="menu-icon tf-icons ti ti-plus"></i> {{@$bandeau}}</span>
    </div>
    <div class="col-12">
        <div class="modern-card-bon">
            <div class="card-body">
                <form onsubmit="event.preventDefault(); return false;">
                    <div class="row g-2 mb-2">
                        <div class="col-md-2 col-12 mb-2">
                            <label for="type_bon" class="form-label">Type de bon *</label>
                            <select id="type_bon" class="select2 form-select form-select-lg select2-hidden-accessible" data-select2-id="type_bon" tabindex="-1" aria-hidden="true">
                                <option value="0">Type de bon</option>
                                <option value="CONS">CONSULTATION</option>
                                <option value="ANA">BIOLOGIE</option>
                                <option value="RAD">IMAGERIE</option>
                                <option value="HO">HOSPITALISATION</option>
                                <option value="MA">MATERNITE</option>
                                <option value="MO">MISE EN OBSERVATION</option>
                                <option value="CH">CHIRURGIE</option>
                                <option value="SD">SOIN DENTAIRE</option>
                                <option value="RE">REEDUCATION</option>
                            </select>
                        </div>
                        <div class="col-md-2 col-12 mb-2 actes">
                            <label for="acte_autorise" class="form-label">Acte *</label>
                            <select id="acte_autorise" class="select2 form-select form-select-lg">
                                <option value="0">Choisir un acte</option>
                                @foreach($garanties as $value)
                                    <option value="{{$value->codgaran}}">{{$value->libgaran}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 col-12 mb-2">
                            <label for="matricule_autorise" class="form-label">Matricule *</label>
                            <input autocomplete="off" class="form-control" type="text" id="matricule_autorise" placeholder="Matricule autorisé" value="">
                        </div>
                        <div class="col-md-2 col-12 mb-2 pathologie_chronique">
                            <label for="qte_bon" class="form-label">Qté de bon</label>
                            <select id="qte_bon" class="select2 form-select form-select-lg">
                                <option value="0">Quantité</option>
                                <option value="1">1 bon</option>
                                @for($i=2; $i<=5; $i++)
                                    <option value="{{$i}}">{{$i}} bons</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2 col-12 mb-2">
                            <label for="prestataire" class="form-label">Prestataire *</label>
                            <select id="prestataire" class="select2 form-select form-select-lg">
                                <option value="0">Prestataire</option>
                                @foreach($presta as $value)
                                    <option value="{{$value->codpresta}}">{{$value->nompresta}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 col-12 mb-2">
                            <label for="motif" class="form-label">Motif *</label>
                            <input autocomplete="off" class="form-control" type="text" id="motif" placeholder="Motif de l'autorisation" value="">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6 col-12 mb-2">
                            <button onclick="enregistrer_autorisation_bon();" type="button" class="modern-btn-bon-success">
                                <i class="ti ti-check me-1"></i> Donner l'autorisation
                            </button>
                        </div>
                        <div class="col-md-6 col-12 mb-2">
                            <button onclick="appelle_page('parametrages_divers');" type="button" class="modern-btn-bon-cancel">
                                <i class="ti ti-x me-1"></i> Annuler
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_enregistrer_autorisation_bon" value="{{('enregistrer_autorisation_bon')}}">
<script>
    // ...existing code...
</script>

<script>
    consultation = 'non';
    $(".actes").hide();
    $("#type_bon").change(function(){
        var type_bon = $(this).val();
        if(type_bon == 'CONS')
        {
            $('.actes').show(110);
            consultation = 'oui';
        }else
        {
            $('.actes').hide(110);
            consultation = 'non';
        }
    });

    function enregistrer_autorisation_bon()
    {
        var type_bon = $("#type_bon").val();
        var acte_autorise = $("#acte_autorise").val();
        var matricule_autorise = $("#matricule_autorise").val();
        var qte_bon = $("#qte_bon").val();
        var prestataire = $("#prestataire").val();
        var motif = $("#motif").val();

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

        if (type_bon.replace(/\s+/g, '') == '0')
        {
            $("#type_bon").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le type de bon svp.</font>'
            })
            return;
        }

        if(consultation == 'oui')
        {
            if (acte_autorise.replace(/\s+/g, '') == '0')
            {
                $("#acte_autorise").focus();
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez un acte à autoriser svp.</font>'
                })
                return;
            }
        }else
        {
            acte_autorise = type_bon;
        }

        if (matricule_autorise.replace(/\s+/g, '') == '')
        {
            $("#matricule_autorise").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le matricule à autoriser svp.</font>'
            })
            return;
        }

        if (qte_bon.replace(/\s+/g, '') == '0')
        {
            $("#qte_bon").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la quantité de bon à autoriser svp.</font>'
            })
            return;
        }

        if (prestataire.replace(/\s+/g, '') == '0')
        {
            $("#prestataire").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le prestataire svp.</font>'
            })
            return;
        }

        if (motif.replace(/\s+/g, '') == '')
        {
            $("#motif").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le motif de l\'autorisation svp.</font>'
            })
            return;
        }

        var url = $("#action_enregistrer_autorisation_bon").val();
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: url,
            data: {
                    'type_bon': type_bon,
                    'acte_autorise': acte_autorise,
                    'matricule_autorise': matricule_autorise,
                    'qte_bon': qte_bon,
                    'prestataire': prestataire,
                    'motif': motif
                  },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
                })
                appelle_page('autoriser_des_bons');
            },
            statusCode: {
                404: function() {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                        showConfirmButton: true,
                        timer: 15000,
                    })
                    return;
                }
            },
            error: function(x, xs, xt) {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        });
    }
</script>
