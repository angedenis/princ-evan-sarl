
<style>
    .modern-breadcrumb-plafond {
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
    .modern-breadcrumb-plafond a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-plafond a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-plafond {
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
    .modern-card-plafond:hover {
        box-shadow: 0 12px 36px 0 rgba(44, 62, 80, 0.18);
    }
    .modern-card-plafond .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 1em;
        margin-bottom: 0.2em;
    }
    .modern-card-plafond input.form-control {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 1.08em;
        box-shadow: none;
        transition: border-color 0.2s;
    }
    .modern-card-plafond input.form-control:focus {
        border-color: #58b8e5;
        box-shadow: 0 0 0 2px #58b8e533;
    }
    .modern-badge-plafond {
        background: linear-gradient(90deg, #38bdf8 0%, #2563eb 100%);
        color: #fff;
        font-size: 1.08em;
        font-weight: 600;
        border-radius: 20px;
        padding: 0.5em 1.2em;
        margin-top: 0.2em;
        display: inline-block;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        letter-spacing: 0.01em;
    }
    .modern-card-plafond .modern-btn-plafond-success {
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
    .modern-card-plafond .modern-btn-plafond-success:hover {
        background: linear-gradient(90deg, #2563eb 0%, #22c55e 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    .modern-card-plafond .modern-btn-plafond-cancel {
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
    .modern-card-plafond .modern-btn-plafond-cancel:hover {
        background: linear-gradient(90deg, #fbbf24 0%, #e11d48 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    @media (max-width: 700px) {
        .modern-breadcrumb-plafond {
            font-size: 0.98em;
            padding: 0.7em 0.7em 0.7em 0.7em;
        }
        .modern-card-plafond {
            padding: 0.5em 0.2em 0.5em 0.2em;
        }
        .modern-badge-plafond {
            font-size: 0.98em;
            padding: 0.4em 0.7em;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="modern-breadcrumb-plafond">
                <a onclick="appelle_page('accueil')">Accueil</a> /
                <a onclick="appelle_page('parametrages_divers')"><strong>Paramétrages divers</strong></a> /
                <span style="color:#2f1c9c;"><i class="menu-icon tf-icons ti ti-pills"></i> {{@$bandeau}}</span>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-plafond">
            <div class="card-body">
                <form onsubmit="event.preventDefault(); return false;">
                    <div class="row g-2 mb-2">
                        <div class="col-md-3 col-12 mb-2">
                            <label for="numero_bon" class="form-label">Numéro de bon *</label>
                            <input autocomplete="off" class="form-control" type="text" maxlength="7" id="numero_bon" placeholder="Numéro de bon">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="matricule" class="form-label">Matricule de l'assuré *</label>
                            <input autocomplete="off" class="form-control" type="text" id="matricule" placeholder="Matricule de l'assuré">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label for="date_execution" class="form-label">Date d'exécution *</label>
                            <input autocomplete="off" class="form-control" type="date" id="date_execution" placeholder="Date d'exécution">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label class="form-label">L'assuré aura pour ce bon :</label>
                            <span class="modern-badge-plafond">+30.000 F de plafond</span>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6 col-12 mb-2">
                            <button onclick="autorise_plafond_en_pharmacie();" type="button" class="modern-btn-plafond-success">
                                Autoriser <i class="ti ti-check me-1"></i>
                            </button>
                        </div>
                        <div class="col-md-6 col-12 mb-2">
                            <button onclick="appelle_page('parametrages_divers');" type="button" class="modern-btn-plafond-cancel">
                                Annuler <i class="ti ti-x me-1"></i>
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
<input type="hidden" id="action_autorise_plafond_en_pharmacie" value="{{('autorise_plafond_en_pharmacie')}}">
<script>
    // ...existing code...
</script>

<script>
    function autorise_plafond_en_pharmacie()
    {
        var numero_bon = $("#numero_bon").val();
        var matricule = $("#matricule").val();
        var date_execution = $("#date_execution").val();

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

        if (numero_bon.replace(/\s+/g, '') == '0') {
            $("#numero_bon").focus();
            $('html, body').animate({ scrollTop: $('#numero_bon').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le numéro du bon concerné svp.</font>'
            })
            return;
        }

        if (matricule.replace(/\s+/g, '') == '') {
            $("#matricule").focus();
            $('html, body').animate({ scrollTop: $('#matricule').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez le matricule de l\'assuré concerné svp.</font>'
            })
            return;
        }

        if (date_execution.replace(/\s+/g, '') == '') {
            $("#date_execution").focus();
            $('html, body').animate({ scrollTop: $('#date_execution').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez la date d\'exécution du service du bon svp.</font>'
            })
            return;
        }

        $(".btn_afficher").hide(100);
        var url = $("#action_autorise_plafond_en_pharmacie").val();
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: url,
            data: {
                    'numero_bon': numero_bon,
                    'matricule': matricule,
                    'date_execution': date_execution
                  },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $(".btn_afficher").show(100);

                if ($("#status").val() == 'erreur')
                {
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    });
                    return;
                }

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">L\'autorisation de plafond a été donnée avec succès pour le matricule saisi sur le bon saisi.</font>'
                })
                appelle_page('autoriser_plafond_pharmacie');
            },
            statusCode: {
                404: function() {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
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
                    title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        });
    }
</script>
