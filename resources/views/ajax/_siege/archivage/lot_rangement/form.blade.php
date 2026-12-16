<?php
    use App\Models\All_model;
    $all_model = new All_model();
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8 mx-auto" style="width:100%;">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white px-2 py-2 rounded shadow-sm">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">Accueil</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="menu-icon tf-icons ti ti-plus"></i> {{$bandeau}}
                    </li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end mb-3">
            <button onclick="appelle_formulaire('recherche');" type="button" class="btn btn-warning btn-lg shadow-sm">
                Faire une recherche <i class="ti ti-search"></i>
            </button>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-10" style="width:100%;">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body py-4">
                    <form class="form-horizontal" method="post" autocomplete="off">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label for="date_debut" class="form-label fw-bold">Période du :</label>
                                <input type="date" class="form-control fw-bold" id="date_debut" value="{{dateheure(3)}}" max="{{dateheure(3)}}">
                            </div>
                            <div class="col-md-3">
                                <label for="date_fin" class="form-label fw-bold">au :</label>
                                <input type="date" class="form-control fw-bold" id="date_fin" value="{{dateheure(3)}}" max="{{dateheure(3)}}">
                            </div>
                            <div class="col-md-3">
                                <label for="prestataire" class="form-label fw-bold">Prestataire :</label>
                                <select id="prestataire" class="select2 form-select form-select-lg">
                                    <option value="">-- Tous --</option>
                                    @foreach($all_model->getPrestataires() as $prest)
                                        <option value="{{$prest->id}}">{{$prest->nom}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="btn_recherche" class="col-md-3 d-grid">
                                <button onclick="recherche_factures_a_archiver();" type="button" class="btn btn-info btn-lg shadow-sm">
                                    Rechercher les factures à archiver <i class="ti ti-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div id="div_retour_factures_a_archiver"></div>
        </div>
    </div>
</div>

<input type="hidden" id="action_recherche_factures_a_archiver" value="{{('recherche_factures_a_archiver')}}">
<input type="hidden" id="action_form_parametre_archivage" value="{{('form_parametre_archivage')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    function recherche_factures_a_archiver() {
        var date_debut = $("#date_debut").val();
        var date_fin = $("#date_fin").val();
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
        if (date_debut.replace(/\s+/g, '') == '' || date_fin.replace(/\s+/g, '') == '') {
            if(date_debut.replace(/\s+/g, '') == '') { $("#date_debut").focus(); }
            else { $("#date_fin").focus(); }
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la période svp.</font>'
            })
            return;
        }
        $("#div_retour_factures_a_archiver").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $("#btn_recherche").hide(80);
        $.ajax({
            url: $("#action_recherche_factures_a_archiver").val(),
            data: {
                'date_debut': date_debut,
                'date_fin': date_fin,
                'prestataire': prestataire
            },
            type: 'post',
            success: function(response) {
                $("#div_retour_factures_a_archiver").html(response);
                $("#btn_recherche").show(80);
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
<style>
    .breadcrumb {
        background: #f8f9fa;
        font-size: 1.1rem;
    }
    .card {
        border-radius: 10px;
    }
    .form-label {
        font-size: 1.05rem;
    }
    .form-control, .form-select {
        font-size: 1.08rem;
    }
    .btn-warning {
        background: #ffd966;
        color: #222;
        border: none;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(255,217,102,0.08);
        transition: background 0.2s;
    }
    .btn-warning:hover, .btn-warning:focus {
        background: #ffb300;
        color: #fff;
    }
    .btn-info {
        background: #5bccf6;
        border: none;
        font-weight: 600;
        color: #222;
        box-shadow: 0 2px 8px rgba(91,204,246,0.08);
        transition: background 0.2s, color 0.2s;
    }
    .btn-info:hover, .btn-info:focus {
        background: #3bb3d6;
        color: #fff;
    }
    .select2-container .select2-selection--single {
        height: 48px !important;
        padding: 8px 12px;
        font-size: 1.1rem;
        border-radius: 6px;
    }
    @media (max-width: 991.98px) {
        .card { margin-bottom: 1.5rem; }
        .form-label { font-size: 1rem; }
    }
</style>
