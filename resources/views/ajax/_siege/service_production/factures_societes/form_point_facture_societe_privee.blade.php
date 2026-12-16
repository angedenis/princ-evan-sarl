
<style>
    .modern-breadcrumb {
        font-size: 1.1rem;
        color: #073460;
        background: #f8fafc;
        border-radius: 8px;
        padding: 0.7em 1.2em;
        margin-bottom: 1.2em;
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
        font-weight: 500;
    }
    .modern-card-point {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(91,204,246,0.10), 0 1.5px 6px rgba(0,0,0,0.08);
        border: 2px solid #5bccf6;
        padding: 2rem 1rem 1.5rem 1rem;
        margin-bottom: 1.5rem;
    }
    .modern-label-point {
        font-size: 1rem;
        color: #073460;
        font-weight: 500;
        margin-bottom: 0.3em;
    }
    .modern-input-point {
        font-weight: 500;
        border-radius: 8px;
        border: 1.5px solid #5bccf6;
        background: #f8fafc;
        transition: border-color 0.2s;
    }
    .modern-input-point:focus {
        border-color: #073460;
        box-shadow: 0 0 0 2px #5bccf6;
    }
    .modern-btn-point {
        font-size: 1.1rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
        transition: background 0.2s, color 0.2s;
    }
    .modern-btn-point:hover {
        background: #073460 !important;
        color: #fff !important;
    }
    .modern-switch {
        display: flex;
        gap: 1em;
        justify-content: space-between;
        margin-bottom: 1.5em;
        flex-wrap: wrap;
    }
    .modern-switch label {
        display: flex;
        align-items: center;
        gap: 0.5em;
        font-weight: 600;
        font-size: 1rem;
        background: #f8fafc;
        border-radius: 8px;
        padding: 0.7em 1.2em;
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
        cursor: pointer;
        border: 1.5px solid #5bccf6;
        margin-bottom: 0.5em;
    }
    .modern-switch input[type="radio"] {
        accent-color: #5bccf6;
        width: 1.2em;
        height: 1.2em;
    }
    @media (max-width: 768px) {
        .modern-card-point {
            padding: 0.5rem 0.2rem;
            border-radius: 6px;
        }
        .modern-label-point {
            font-size: 0.95rem;
        }
        .modern-btn-point {
            font-size: 1rem;
        }
        .modern-switch label {
            font-size: 0.95rem;
            padding: 0.5em 0.7em;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8 mb-4 modern-breadcrumb">
            <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #073460; text-decoration: none;">
                <i class="tf-icons ti ti-home"></i> Accueil
            </a>
            <span style="color: #5bccf6; font-weight: bold;"> / </span>
            <i class='menu-icon tf-icons ti ti-barcode'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-point">
            <div class="card-body">
                <div class="modern-switch">
                    <label for="factures_reglees">
                        <input type="radio" class="factures_a_afficher" name="factures_a_afficher" id="factures_reglees" value="factures_reglees" onclick="etape_suivante();">
                        <span>REGLÉES</span>
                    </label>
                    <label for="factures_non_reglees">
                        <input type="radio" class="factures_a_afficher" name="factures_a_afficher" id="factures_non_reglees" value="factures_non_reglees" onclick="etape_suivante();">
                        <span>NON REGLÉES</span>
                    </label>
                    <label for="reglees_partiellement">
                        <input type="radio" class="factures_a_afficher" name="factures_a_afficher" id="reglees_partiellement" value="reglees_partiellement" onclick="etape_suivante();">
                        <span>REGLÉES PARTIELLEMENT</span>
                    </label>
                    <label for="toutes_factures">
                        <input type="radio" class="factures_a_afficher" name="factures_a_afficher" id="toutes_factures" value="toutes_factures" onclick="etape_suivante();">
                        <span>TOUTES LES FACTURES</span>
                    </label>
                </div>
                <div class="mb-3 class_etape_suivante"></div>
                <div class="class_etape_suivante modern-card-point">
                    <div class="mb-3 row g-3">
                        <div class="col-md-6 col-12">
                            <label for="societe" class="form-label modern-label-point"><strong>Société privée <span style="font-size: 9pt; font-weight:400;">(Facultatif)</span> :</strong></label>
                            <select onchange="cache_le_tableau();" id="societe" class="select2 form-select form-select-lg modern-input-point">
                                <option value="0">Sélectionnez une société</option>
                                @foreach($client_portefeuille as $value)
                                    <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
                                @endforeach
                                @foreach($sousclients as $value)
                                    <option value="{{$value->numsouscli}}">{{$value->nomsouscli}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="annee" class="form-label modern-label-point"><strong>Période de facture <span style="font-size: 9pt; font-weight:400;">(Facultatif)</span> :</strong></label>
                            <select onchange="cache_le_tableau();" id="annee" class="select2 form-select form-select-lg modern-input-point">
                                <option value="0">Sélectionnez une année</option>
                                @for($i=0; $i<=4; $i++)
                                @php $annee = date('Y')-$i; @endphp
                                <option value="{{$annee}}">{{$annee}}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>
                <div class="mb-3 class_etape_suivante"></div>
                <div class="class_etape_suivante" id="div_btn_recherche">
                    <div class="d-flex justify-content-center gap-3 mt-3">
                        <button type="button" onclick="rechercher_les_factures();" class="btn btn-success px-4 py-2 shadow-sm modern-btn-point"><i class="ti ti-search me-1"></i> Rechercher les factures</button>
                        <button type="button" onclick="appelle_page('point_factures_societes_privees');" class="btn btn-youtube px-4 py-2 shadow-sm modern-btn-point"><i class="ti ti-x me-1"></i> Annuler l'opération</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour" class="row"></div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_recherche_point_facture" value="{{('recherche_point_facture')}}">
<script>
    $('.class_etape_suivante').hide();
    function etape_suivante()
    {
        $('.class_etape_suivante').show(80);
    }
    function cache_le_tableau()
    {
        $('#div_retour').html("");
    }
    function rechercher_les_factures()
    {
        var societe = $("#societe").val();
        var annee = $("#annee").val();
        var factures_a_afficher = $('.factures_a_afficher');
        var type_selectionne = "";
        factures_a_afficher.each(function() {
            if ($(this).is(':checked')) {
                type_selectionne = $(this).val();
            }
        });
        $('.class_etape_suivante').hide(80);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_recherche_point_facture").val(),
            data: { 'societe': societe, 'annee': annee, 'type_selectionne': type_selectionne },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $('.class_etape_suivante').show(80);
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
