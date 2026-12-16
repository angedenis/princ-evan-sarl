

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white px-2 py-2 rounded shadow-sm mb-1">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                            <i class="ti ti-home"></i> Accueil
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class='menu-icon tf-icons ti ti-file'></i> {{$bandeau}}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div id="card_retour_succes" class="card-body">
                    <form>
                        <div class="row g-4 align-items-end">
                            <div class="col-md-3">
                                <label for="banque" class="form-label fw-semibold">Banque <span class="text-danger">*</span></label>
                                <select id="banque" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez une table *</option>
                                    @foreach($banque as $value)
                                        <option value="{{$value->codbanq}}">{{$value->libcourt}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="mois_prelevement" class="form-label fw-semibold">Mois de prélèvement <span class="text-danger">*</span></label>
                                <input class="form-control fw-bold" type="date" id="mois_prelevement" placeholder="Mois de prélèvement *">
                            </div>
                            <div class="col-md-3">
                                <label for="date_execution" class="form-label fw-semibold">Date d'exécution <span class="text-danger">*</span></label>
                                <input class="form-control fw-bold" type="date" id="date_execution" placeholder="Date d'exécution *">
                            </div>
                            <div class="col-md-3">
                                <label for="mois_remise" class="form-label fw-semibold">Date de remise <span class="text-danger">*</span></label>
                                <input class="form-control fw-bold" type="date" id="mois_remise" placeholder="Date de remise *" min="{{date('Y-m-d')}}">
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <button onclick="affiche_genere_fichier_prelevement(); return false;" type="button" class="btn btn-success btn-lg rounded-pill px-4 shadow">
                                    <i class='menu-icon tf-icons ti ti-search'></i> Afficher et générer le fichier
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour"></div>
</div>
<input type="hidden" id="action_affiche_genere_fichier_prelevement" value="{{('affiche_genere_fichier_prelevement')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    function affiche_genere_fichier_prelevement()
    {
        var banque = $("#banque").val();
        var mois_prelevement = $("#mois_prelevement").val();
        var date_execution = $("#date_execution").val();
        var mois_remise = $("#mois_remise").val();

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

        if (banque.replace(/\s+/g, '') == '0')
        {
            $('#banque').focus();
            $('html, body').animate({ scrollTop: $('#banque').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la banque svp.</font>'
            })
            return;
        }

        if (mois_prelevement.replace(/\s+/g, '') == '')
        {
            $('#mois_prelevement').focus();
            $('html, body').animate({ scrollTop: $('#mois_prelevement').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez une date du mois de prélèvement svp.</font>'
            })
            return;
        }

        if (date_execution.replace(/\s+/g, '') == '')
        {
            $('#date_execution').focus();
            $('html, body').animate({ scrollTop: $('#date_execution').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date d\'exécution svp.</font>'
            })
            return;
        }

        if (mois_remise.replace(/\s+/g, '') == '')
        {
            $('#mois_remise').focus();
            $('html, body').animate({ scrollTop: $('#mois_remise').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de remise svp.</font>'
            })
            return;
        }

        $("#div_btn_generer_fichier").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_affiche_genere_fichier_prelevement").val(),
            data: { 'banque': banque, 'mois_prelevement': mois_prelevement, 'date_execution': date_execution, 'mois_remise': mois_remise },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $("#div_btn_generer_fichier").show(150);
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
