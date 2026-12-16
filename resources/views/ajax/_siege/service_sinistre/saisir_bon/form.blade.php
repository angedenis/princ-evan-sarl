<?php
    use App\Models\All_model;
    $all_model = new All_model();
?>
<style>
    .sb-page {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef2ff 35%, #ffffff 100%);
        border-radius: 18px;
        padding: 12px;
    }
    .sb-breadcrumb {
        font-size: 15pt;
        color: #0f172a;
        font-weight: 700;
    }
    .sb-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .sb-title {
        font-size: 12.5pt;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 0.2px;
    }
    .sb-btn {
        width: 100%;
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .sb-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(2, 8, 23, 0.18);
    }
    .sb-print {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 999px;
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.10);
    }
    .sb-print:hover {
        background: #bae6fd;
        color: #0c4a6e;
    }
    .sb-loader {
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 8px 16px;
        box-shadow: 0 10px 24px rgba(2, 8, 23, 0.12);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row sb-page">
        <div class="col-md-12 mb-4 sb-breadcrumb">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-plus'></i> {{$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4 sb-card">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div class="col-md-5" style="margin-bottom: 6px;">
                            <label for="numregle" class="form-label sb-title">
                                <strong>VEUILLEZ SELECTIONNER LE PRESTATAIRE :</strong>
                            </label>
                        </div>
                        <div class="col-md-4" style="margin-bottom: 8px;">
                            <select onchange="vide_ancien_resultat();" id="prestataire" class="select2 form-select form-select-lg">
                                <option value="0">Prestataire</option>
                                @foreach($presta as $value)
                                <option value="{{$value->codpresta}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 boutons" style="margin-bottom: 8px;">
                            <center>
                                <button type="button" onclick="liste_des_sinistres_du_prestataire();" class="btn btn-success waves-effect waves-light sb-btn">
                                    <i class='menu-icon tf-icons ti ti-search'></i> Rechercher les sinistres
                                </button>
                            </center>
                        </div>
                        <div id="div_lien_imprime" class="col-md-12 col-form-label">
                            Si le bordereau n'est pas affiché, cliquez ici
                            <a id="lien_imprime" onclick="rwt(this)" target="_blank" href="{{URL('imprimer_bordereau_reception')}}" data-wpurl="{{URL('imprimer_bordereau_reception')}}" type="button" class="btn btn-icon rounded-pill waves-effect sb-print">
                                <i class="tf-icons ti ti-printer"></i>
                            </a>
                            pour l'afficher.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
    <div id="loader_fin_de_saisie" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);">
        <div class="sb-loader"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>
    </div>
</div>

<input type="hidden" id="numero_reglement_cache" value="{{URL('')}}">
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">

    <!--ALERT STYLE 2-->
<script src="{{config('app.url')}}public/thm/assets/js/js_telecharges/sweet_alert_2.js"></script>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
            // Initialisation de SweetAlert2 (style Vue login)
            const Toast = Swal.mixin({
                toast: true,
                position: 'top',
                showConfirmButton: true,
                confirmButtonText: 'Compris',
                timer: 120000,
                timerProgressBar: true,
                background: '#ffffff',
                color: '#0f172a',
                iconColor: '#3b82f6',
                customClass: {
                    popup: 'shadow-lg rounded-4 p-3',
                    title: 'fw-bold',
                    confirmButton: 'btn btn-primary btn-sm rounded-pill px-3'
                },
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            // INFORMATION SUR LES BON D'ANALYSES & RADIOS MANUELLES (ARM)
            var message = "Pour la saisie des analyses et radios manuelles (Bons d'Analyse/Radio édités par l'imprimeur et remis généralement aux centres publics), vous devez désormais sélectionner le type de bon suivant : <br><strong>ANALYSE - RADIO MANUELLE [ ARM/ ]</strong>.<br><br>Cette sélection se fait uniquement lors de la saisie des bons manuels.";
            Toast.fire({
                icon: 'info',
                html: '<div style="font-size: 12.5pt; line-height: 1.35;">' + message + '</div>'
            })
        });
</script>

<script>
    $("#div_lien_imprime").hide();
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
    $('#loader_fin_de_saisie').hide();

    function vide_ancien_resultat()
    {
        $("#div_retour").html('');
    }
</script>
