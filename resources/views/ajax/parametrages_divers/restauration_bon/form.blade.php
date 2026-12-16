<style>
    .modern-breadcrumb-restabon {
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
    .modern-breadcrumb-restabon a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-restabon a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-restabon {
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.2em 1.2em 1.2em 1.2em;
        border-top: 4px solid #10b981;
        border-bottom: 2px solid #10b981;
        border-left: 2px solid #10b981;
        border-right: 2px solid #10b981;
        transition: box-shadow 0.18s;
    }
    .modern-card-restabon:hover {
        box-shadow: 0 12px 36px 0 rgba(44, 62, 80, 0.18);
    }
    .modern-card-restabon .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 1em;
        margin-bottom: 0.2em;
    }
    .modern-card-restabon input.form-control {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 1.08em;
        box-shadow: none;
        transition: border-color 0.2s;
    }
    .modern-card-restabon input.form-control:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 2px #10b98133;
    }
    .modern-card-restabon .modern-btn-restaure {
        width: 100%;
        background: linear-gradient(90deg, #10b981 0%, #16a34a 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.08em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.65em 0;
    }
    .modern-card-restabon .modern-btn-restaure:hover {
        background: linear-gradient(90deg, #16a34a 0%, #10b981 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    .modern-toggle-restabon {
        display: flex;
        flex-wrap: wrap;
        gap: 1.1em 0.5em;
        margin-bottom: 1.2em;
        justify-content: space-between;
    }
    .modern-toggle-restabon .form-check {
        flex: 1 1 260px;
        min-width: 220px;
        margin-bottom: 0.5em;
        background: #f1f5f9;
        border-radius: 10px;
        padding: 0.7em 1em;
        box-shadow: 0 1px 4px 0 rgba(44, 62, 80, 0.06);
        display: flex;
        align-items: center;
        border: 1.5px solid #e0e7ef;
        transition: border-color 0.18s, box-shadow 0.18s;
    }
    .modern-toggle-restabon .form-check:hover {
        border-color: #10b981;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
    }
    .modern-toggle-restabon .switch-label {
        font-weight: 600;
        color: #1e293b;
        margin-left: 0.7em;
        font-size: 1.01em;
    }
    @media (max-width: 700px) {
        .modern-breadcrumb-restabon {
            font-size: 0.98em;
            padding: 0.7em 0.7em 0.7em 0.7em;
        }
        .modern-card-restabon {
            padding: 0.5em 0.2em 0.5em 0.2em;
        }
        .modern-toggle-restabon .form-check {
            min-width: 140px;
            padding: 0.5em 0.5em;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="modern-breadcrumb-restabon">
        <a onclick="appelle_page('accueil')">Accueil</a> /
        <a onclick="appelle_page('parametrages_divers')"><strong>Parametrages divers</strong></a> /
        <span style="color:#2f1c9c;"><i class="menu-icon tf-icons ti ti-refresh"></i> {{@$bandeau}}</span>
    </div>
    <div class="col-12">
        <div class="modern-card-restabon">
            <div class="card-body">
                <form onsubmit="event.preventDefault(); executer_restauration_bon(); return false;">
                    <div class="modern-toggle-restabon">
                        <div class="form-check">
                            <label for="restaurer_consultation" class="switch">
                                <input onclick="donne_focus_restaure();" type="radio" class="switch-input restaurer_bon" name="restaurer_bon" id="restaurer_consultation" value="bon">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="switch-label">Restaurer un bon de consultation</span>
                            </label>
                        </div>
                        <div class="form-check">
                            <label for="restaurer_analyse" class="switch">
                                <input onclick="donne_focus_restaure();" type="radio" class="switch-input restaurer_bon" name="restaurer_bon" id="restaurer_analyse" value="bondanalyse">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="switch-label">Restaurer un bon d'analyse & radio</span>
                            </label>
                        </div>
                        <div class="form-check">
                            <label for="restaurer_prischar" class="switch">
                                <input onclick="donne_focus_restaure();" type="radio" class="switch-input restaurer_bon" name="restaurer_bon" id="restaurer_prischar" value="prischar">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="switch-label">Restaurer une prise en charge</span>
                            </label>
                        </div>
                    </div>
                    <div class="row align-items-end g-2 mb-2">
                        <div class="col-md-4 col-12 mb-2">
                            <label for="numbon" class="form-label">Numero du bon <span style="color:#ef4444">*</span></label>
                            <input class="form-control" type="text" id="numbon" placeholder="Saisir le numero du bon ici" autocomplete="off">
                        </div>
                        <div class="col-md-4 col-12 mb-2" id="boutons">
                            <button type="submit" class="modern-btn-restaure">
                                <i class="menu-icon tf-icons ti ti-check"></i> Restaurer le bon
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>

<input type="hidden" id="action_restaurer_bon_annule" value="{{('restaurer_bon_annule')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    function donne_focus_restaure() {
        $('#numbon').focus();
    }

    function executer_restauration_bon() {
        var numbon = $('#numbon').val();
        var table = $('input[name="restaurer_bon"]:checked').val();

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
        });

        if (!table) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Selectionnez un type de bon svp.</font>'
            });
            return;
        }

        if (numbon.replace(/\s+/g, '') === '') {
            $('#numbon').focus();
            $('html, body').animate({ scrollTop: $('#numbon').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le numero du bon svp.</font>'
            });
            return;
        }

        Swal.fire({
            title: 'Confirmation',
            text: "Voulez-vous restaurer ce bon ?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui restaurer',
            cancelButtonText: 'Non',
        }).then((result) => {
            if (!result.isConfirmed) {
                return;
            }
            $.ajax({
                url: $('#action_restaurer_bon_annule').val(),
                type: 'post',
                dataType: 'json',
                data: { numbon: numbon, table: table },
                success: function(response) {
                    if (response && response.status === 'success') {
                        Toast.fire({
                            icon: 'success',
                            title: '<font style="font-size: 10pt; color: #073460">Bon restaure avec succes.</font>'
                        });
                        $('#numbon').val('');
                        $('input[name="restaurer_bon"]').prop('checked', false);
                        return;
                    }
                    var message = (response && response.message) ? response.message : 'Bon introuvable.';
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + message + '</font>'
                    });
                },
                error: function(x) {
                    if (x && x.responseJSON && x.responseJSON.message) {
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">' + x.responseJSON.message + '</font>'
                        });
                        return;
                    }
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                        showConfirmButton: true,
                        timer: 15000,
                    });
                }
            });
        });
    }
</script>
