<style>
    .modern-card-tarif {
        container: tarif-page / inline-size;

        border-radius: 18px;
        background: #fff;
        box-shadow: 0 14px 36px rgba(27, 55, 79, 0.09);
        margin-bottom: 1.5rem;
    }
    .modern-card-tarif > .card-body {
        padding: clamp(1rem, 2.2vw, 2rem);
    }
    .tarif-page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .tarif-page-heading__title {
        display: flex;
        align-items: center;
        gap: 0.9rem;
    }
    .tarif-page-heading__icon,
    .tarif-section__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        color: #087e8b;
        background: #e8f7f8;
        border-radius: 12px;
    }
    .tarif-page-heading__icon {
        width: 48px;
        height: 48px;
        font-size: 1.4rem;
    }
    .tarif-page-heading h1 {
        margin: 0;
        color: #17324d;
        font-size: clamp(1.2rem, 2vw, 1.55rem);
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    .tarif-page-heading p {
        margin: 0.25rem 0 0;
        color: #718096;
        font-size: 0.9rem;
    }
    .modern-btn-tarif-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-height: 44px;
        padding: 0.65rem 1rem;
        color: #fff;
        background: #087e8b;
        border: 1px solid #087e8b;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 650;
        line-height: 1.2;
        text-decoration: none;
        box-shadow: 0 5px 12px rgba(8, 126, 139, 0.16);
        transition: background-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }
    .modern-btn-tarif-action:hover {
        color: #fff;
        background: #066a75;
        border-color: #066a75;
        box-shadow: 0 7px 16px rgba(8, 126, 139, 0.2);
        transform: translateY(-1px);
    }
    .tarif-section {
        padding: 1.15rem;
        border: 1px solid #e7edf3;
        border-radius: 14px;
        background: linear-gradient(135deg, #fff 0%, #fbfdfe 100%);
    }
    .tarif-section__heading {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .tarif-section__icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        font-size: 1.1rem;
    }
    .tarif-section__heading h2 {
        margin: 0;
        color: #233d56;
        font-size: 1rem;
        font-weight: 700;
    }
    .tarif-section__heading p {
        margin: 0.15rem 0 0;
        color: #8391a1;
        font-size: 0.82rem;
    }
    .tarif-fields.row {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
        margin: 0;
    }
    .tarif-fields.row > [class*="col-"] {
        width: auto;
        max-width: none;
        padding: 0;
        margin: 0 !important;
    }
    .modern-card-tarif .form-label {
        display: block;
        margin-bottom: 0.4rem;
        color: #40566d;
        font-size: 0.83rem;
        font-weight: 650;
    }
    .modern-card-tarif input.form-control {
        min-height: 44px;
        border: 1px solid #d7e1e9;
        border-radius: 9px;
        background: #fbfcfd;
        color: #243b53;
        font-size: 0.9rem;
        box-shadow: none;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }
    .modern-card-tarif input.form-control:focus {
        border-color: #58b8e5;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(88, 184, 229, 0.16);
    }
    .modern-card-tarif .select2-container {
        width: 100% !important;
    }
    .modern-card-tarif .select2-container--default .select2-selection--single {
        height: 44px;
        border: 1px solid #d7e1e9;
        border-radius: 9px;
        background: #fbfcfd;
    }
    .modern-card-tarif .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        color: #243b53;
        line-height: 42px;
        font-size: 0.9rem;
    }
    .modern-card-tarif .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 42px;
        right: 4px;
    }
    #div_btn_recherche_produit_tarif_client {
        margin-top: 1rem;
        padding: 1rem;
        border: 1px solid #e7edf3;
        border-radius: 12px;
        background: #f8fafc;
        text-align: right;
    }
    #div_btn_recherche_produit_tarif_client .modern-btn-tarif-action {
        min-width: 240px;
    }
    #div_retour_produits_tarification,
    #div_retour_recherche_des_garanties_du_type_de_garantie_selectionne {
        margin-top: 1rem;
    }
    .tarif-result-launcher {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-top: 1rem;
        padding: 0.9rem 1rem;
        border: 1px solid #dce8ee;
        border-radius: 12px;
        background: #f7fbfc;
        color: #40566d;
    }
    .tarif-modal .modal-content {
        overflow: hidden;
        border: 0;
        border-radius: 16px;
        box-shadow: 0 18px 48px rgba(27, 55, 79, 0.22);
    }
    #modalProduitsTarification .modal-dialog {
        max-width: 900px;
    }
    .tarif-modal .modal-header,
    .tarif-modal .modal-footer {
        border-color: #e7edf3;
        background: #f8fbfc;
    }
    .tarif-modal .modal-title {
        color: #17324d;
        font-weight: 700;
    }
    .tarif-modal #div_retour_produits_tarification,
    .tarif-modal #div_retour_recherche_des_garanties_du_type_de_garantie_selectionne {
        margin-top: 0;
    }
    @container tarif-page (max-width: 900px) {
        .tarif-fields.row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @container tarif-page (max-width: 560px) {
        .tarif-page-heading {
            align-items: flex-start;
            flex-direction: column;
        }
        #div_btn_afficher_tarif,
        #div_btn_afficher_tarif .modern-btn-tarif-action,
        #div_btn_recherche_produit_tarif_client .modern-btn-tarif-action {
            width: 100%;
        }
        .tarif-result-launcher {
            align-items: stretch;
            flex-direction: column;
        }
        .tarif-result-launcher .modern-btn-tarif-action {
            width: 100%;
        }
        .tarif-section {
            padding: 0.9rem;
        }
        .tarif-fields.row {
            grid-template-columns: minmax(0, 1fr);
        }
        #div_btn_recherche_produit_tarif_client {
            text-align: stretch;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .modern-btn-tarif-action,
        .modern-card-tarif input.form-control {
            transition: none;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    {{-- <div class="modern-breadcrumb-tarif">
        <a onclick="appelle_page('accueil')">Accueil</a> /
        <a onclick="appelle_page('parametrages_divers')"><strong>Paramétrages divers</strong></a> /
        <span style="color:#2563eb;"><i class='menu-icon tf-icons ti ti-plus'></i> {{@$bandeau}}</span>
    </div> --}}
    <div class="col-12">
        <div class="modern-card-tarif">
            <div class="card-body">
                <header class="tarif-page-heading">
                    <div class="tarif-page-heading__title">
                        <span class="tarif-page-heading__icon" aria-hidden="true"><i class="ti ti-adjustments-dollar"></i></span>
                        <div>
                            <h1>Gestion de la tarification</h1>
                            <p>Recherchez les tarifs applicables aux clients et aux prestataires.</p>
                        </div>
                    </div>
                    <div id="div_btn_afficher_tarif">
                        <button onclick="afficher_les_tarifs_prestataire();" type="button" class="modern-btn-tarif-action">
                            <i class="ti ti-list" aria-hidden="true"></i> Afficher les tarifs de ce prestataire
                        </button>
                    </div>
                </header>
                <section class="tarif-section" aria-labelledby="tarif-search-heading">
                    <div class="tarif-section__heading">
                        <span class="tarif-section__icon" aria-hidden="true"><i class="ti ti-filter"></i></span>
                        <div>
                            <h2 id="tarif-search-heading">Critères de recherche</h2>
                            <p>Choisissez le type de tarification et la personne concernée.</p>
                        </div>
                    </div>
                    <div class="row g-3 tarif-fields">
                        <div class="col-md-3">
                            <label for="tarif_prestataire_client" class="form-label">Type de tarification</label>
                            <select onchange="recherche_prestataire_client_select();" id="tarif_prestataire_client" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez</option>
                                <option value="prestataire">Prestataire</option>
                                <option value="client">Client</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="type_tarif" class="form-label">Tarif appliqué</label>
                            <select id="type_tarif" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez</option>
                                @foreach($type_tarification as $value)
                                <option value="{{$value->codetype}}">{{$value->libtype}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="client_prestataire" class="form-label">Client ou prestataire</label>
                            <select onchange="recherche_produit_tarification();" id="client_prestataire" class="select2 form-select form-select-lg"></select>
                        </div>
                        <div class="col-md-3 select_garanties">
                            <label for="type_garantie" class="form-label">Type de garantie</label>
                            <select onchange="recherche_des_garanties_du_type_de_garantie_selectionne();" id="type_garantie" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez</option>
                                @foreach($typgarantie as $value)
                                <option value="{{$value->codtypgar}}">{{$value->codtypgar}} - {{$value->libtypgar}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 select_produit_du_client">
                            <label for="produit_du_client" class="form-label">Produit</label>
                            <select id="produit_du_client" class="select2 form-select form-select-lg"></select>
                        </div>
                        <div class="col-md-3 input_matricule">
                            <label for="matricule" class="form-label">Saisir un matricule</label>
                            <input class="form-control" type="text" id="matricule" placeholder="Matricule" autocomplete="off">
                        </div>
                    </div>
                    <div id="div_btn_recherche_produit_tarif_client">
                        <button onclick="recherche_produits_meme_niveau();" type="button" class="modern-btn-tarif-action">
                            <i class="ti ti-search" aria-hidden="true"></i> Rechercher des produits de même niveau
                        </button>
                    </div>
                    <div id="productSelectionLauncher" class="tarif-result-launcher" style="display:none;">
                        <span><i class="ti ti-info-circle me-1" aria-hidden="true"></i> La sélection des produits est conservée pour la tarification.</span>
                        <button onclick="ouvrir_modal_selection_produits();" type="button" class="modern-btn-tarif-action">
                            <i class="ti ti-list-check" aria-hidden="true"></i> Modifier les produits
                        </button>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
<div class="modal fade tarif-modal" id="modalProduitsTarification" tabindex="-1" aria-labelledby="modalProduitsTarificationLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalProduitsTarificationLabel"><i class="ti ti-package me-2" aria-hidden="true"></i>Sélection des produits</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div id="div_retour_produits_tarification" class="col-12"><input type="hidden" id="autorisation_aux_garanties" value="non"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="modern-btn-tarif-action" data-bs-dismiss="modal">
                    <i class="ti ti-check me-1" aria-hidden="true"></i>Terminer la sélection
                </button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade tarif-modal" id="modalGarantiesTarification" tabindex="-1" aria-labelledby="modalGarantiesTarificationLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalGarantiesTarificationLabel"><i class="ti ti-shield-check me-2" aria-hidden="true"></i>Tarifs des garanties</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div id="div_retour_recherche_des_garanties_du_type_de_garantie_selectionne" class="col-12"></div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_recherche_prestataire_client_select" value="{{('recherche_prestataire_client_select')}}">
<input type="hidden" id="action_recherche_produit_tarification" value="{{('recherche_produit_tarification')}}">
<input type="hidden" id="action_recherche_des_garanties_du_type_de_garantie_selectionne" value="{{('recherche_des_garanties_du_type_de_garantie_selectionne')}}">
<input type="hidden" id="action_recherche_produits_meme_niveau" value="{{('recherche_produits_meme_niveau')}}">
<input type="hidden" id="action_affiche_tarif_prestataire" value="{{('affiche_tarif_prestataire')}}">

<script>
    $(".input_matricule").hide();
    $("#div_btn_recherche_produit_tarif_client").hide();
    $(".select_produit_du_client").hide();
    $('#div_btn_afficher_tarif').hide();

    function ouvrir_modal_selection_produits()
    {
        $('#modalProduitsTarification').modal('show');
    }

    $('#modalProduitsTarification').on('shown.bs.modal', function() {
        if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tableau_produits')) {
            $('#tableau_produits').DataTable().columns.adjust().draw(false);
        }
    });

    $('#modalGarantiesTarification').on('shown.bs.modal', function() {
        if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tableau_garanties')) {
            $('#tableau_garanties').DataTable().columns.adjust().draw(false);
        }
    });

    function recherche_prestataire_client_select()
    {
        $('#div_btn_afficher_tarif').hide(80);
        param = $('#tarif_prestataire_client').val();
        tous_les_produits_selectionnes = [];
        $("#div_retour_produits_tarification").html('<input type="hidden" id="autorisation_aux_garanties" value="non">');
        $("#div_retour_recherche_des_garanties_du_type_de_garantie_selectionne").html('');
        $("#productSelectionLauncher").hide();
        $("#client_prestataire").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_recherche_prestataire_client_select").val(),
            data: {'param': param},
            type: 'post',
            success: function(response) {
                $("#client_prestataire").html(response);
                $("#div_retour").html('');

                if(param == 'client')
                {
                    $(".select_garanties").hide(80);
                    $(".input_matricule").show(80);
                    $("#div_btn_recherche_produit_tarif_client").show(80);
                }else
                {
                    $(".select_garanties").show(80);
                    $(".input_matricule").hide(80);
                    $("#matricule").val('');
                    $("#div_btn_recherche_produit_tarif_client").hide(80);
                    $(".select_produit_du_client").hide();
                }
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

    function recherche_produit_tarification()
    {
        type_tarif = "";
        prestataire_ou_client = "";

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

        if(param == 'client')
        {
            type_tarif = "tarif_client";
            prestataire_ou_client = $('#client_prestataire').val();

            // if (prestataire_ou_client.replace(/\s+/g, '') == '0')
            // {
            //     $("#div_retour_produits_tarification").html('');
            //     $("#div_retour_recherche_des_garanties_du_type_de_garantie_selectionne").html('');
            //     $("#prestataire_ou_client").focus();
            //     $("#div_retour_produits_tarification").html('<input type="hidden" id="autorisation_aux_garanties" value="non">');

            //     Toast.fire({
            //         icon: 'error',
            //         title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le client svp.</font>'
            //     })
            //     return;
            // }
        }

        if(param == 'prestataire')
        {
            type_tarif = "tarif_prestataire";
            prestataire_ou_client = $('#client_prestataire').val();
            $('#div_btn_afficher_tarif').show(80);
            tous_les_produits_selectionnes = [];
            $("#div_retour_recherche_des_garanties_du_type_de_garantie_selectionne").html('');
            $("#productSelectionLauncher").hide();

            if (prestataire_ou_client.replace(/\s+/g, '') == '0')
            {
                $("#div_retour_produits_tarification").html('');
                $("#div_retour_recherche_des_garanties_du_type_de_garantie_selectionne").html('');
                $("#prestataire_ou_client").focus();
                $("#div_retour_produits_tarification").html('<input type="hidden" id="autorisation_aux_garanties" value="non">');
                $('#div_btn_afficher_tarif').hide(80);

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le prestataire svp.</font>'
                })
                return;
            }
        }

        $("#div_retour_produits_tarification").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_recherche_produit_tarification").val(),
            data: {'type_tarif': type_tarif, 'prestataire_ou_client': prestataire_ou_client},
            type: 'post',
            success: function(response) {
                if(param == 'client')
                {
                    $("#div_retour_produits_tarification").html('');
                    if(prestataire_ou_client == ' ')
                    {
                        $(".select_produit_du_client").hide(80);
                        $(".input_matricule").show(80);
                        $(".input_matricule").show(80);
                    }else
                    {
                        $(".select_produit_du_client").show(80);
                        $(".input_matricule").hide(80);
                        $("#matricule").val('');
                    }
                    $("#produit_du_client").html(response);
                }else
                {
                    $("#div_retour_produits_tarification").html(response);
                    $("#productSelectionLauncher").css('display', 'flex');
                    $("#modalProduitsTarification").modal('show');
                }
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

    function recherche_des_garanties_du_type_de_garantie_selectionne()
    {
        var type_garantie = $('#type_garantie').val();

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

        if($('#autorisation_aux_garanties').val() !== 'oui')
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Aucun produit à tarifer.<br>Sélectionnez le prestataire ou le client svp.</font>'
                })
            return;
        }

        if(type_garantie == '0')
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la garantie svp.</font>'
                })
            return;
        }

        $("#div_retour_recherche_des_garanties_du_type_de_garantie_selectionne").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_recherche_des_garanties_du_type_de_garantie_selectionne").val(),
            data: {'type_garantie': type_garantie},
            type: 'post',
            success: function(response) {
                $("#div_retour_recherche_des_garanties_du_type_de_garantie_selectionne").html(response);
                $("#modalGarantiesTarification").modal('show');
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

    function recherche_produits_meme_niveau()
    {
        var produit_du_client = $('#produit_du_client').val();
        var matricule = $('#matricule').val();
        var client_prestataire = $('#client_prestataire').val();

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

        if ((client_prestataire.replace(/\s+/g, '') == '')&&(matricule.replace(/\s+/g, '') == ''))
        {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez un matricule svp.</font>'
            })
            $('#matricule').focus();
            return;
        }

        if ((client_prestataire.replace(/\s+/g, '') != '')&&(produit_du_client.replace(/\s+/g, '') == ''))
        {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez un produit svp.</font>'
            })
            $('#produit_du_client').focus();
            return;
        }

        $("#div_btn_recherche_produit_tarif_client").hide(80);
        $("#div_retour_recherche_des_garanties_du_type_de_garantie_selectionne").html('');
        $("#div_retour_produits_tarification").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_recherche_produits_meme_niveau").val(),
            data: {'produit_du_client': produit_du_client, 'matricule': matricule, 'client_prestataire': client_prestataire},
            type: 'post',
            success: function(response) {
                $("#div_retour_produits_tarification").html(response);
                $("#productSelectionLauncher").css('display', 'flex');
                $("#modalProduitsTarification").modal('show');
                $("#div_btn_recherche_produit_tarif_client").show(80);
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

    function afficher_les_tarifs_prestataire()
    {
        var type_tarif = $('#type_tarif').val();
        var client_prestataire = $('#client_prestataire').val();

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

        if(type_tarif.replace(/\s+/g, '') == '0')
        {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le type de tarif dans la zone "<strong>Tarif appliqué</strong>" svp.</font>'
            })
            $('#type_tarif').focus();
            return;
        }

        // LANCEMENT DU LIEN
        window.open($('#action_affiche_tarif_prestataire').val() + '/' + client_prestataire + '/' + type_tarif, "_blank");
    }
</script>

<!-- Modal de création de garantie -->
<div class="modal fade" id="modalCreationGarantie" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content p-3 p-md-5" style="border-bottom: 10px solid #58b8e5; border-top: 10px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; border-radius:5px;">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center mb-4">
                    <h3 class="mb-2">Création d'une nouvelle garantie</h3>
                    <p class="text-muted">Renseignez les informations de la garantie</p>
                </div>

                <!-- Formulaire de création de garantie -->
                <form id="formCreationGarantie" class="row g-3">
                    <div class="col-md-6">
                        <label for="libgaran" class="form-label"><strong>Libellé de garantie :</strong></label>
                        <input type="text" id="libgaran" name="libgaran" class="form-control" placeholder="Ex: Consultation, Hospitalisation..." required>
                    </div>
                    <div class="col-md-6">
                        <label for="codgaran" class="form-label"><strong>Code de garantie :</strong></label>
                        <div class="input-group">
                            <input type="text" id="codgaran" name="codgaran" class="form-control" placeholder="Ex: CONS, HOS, DENT..." required>
                            <button type="button" class="btn btn-outline-primary" onclick="genererCodeGarantie()">
                                <i class="ti ti-wand"></i> Générer
                            </button>
                        </div>
                        <small class="form-text text-muted">Le code sera généré automatiquement à partir du libellé</small>
                    </div>
                    <div class="col-md-6">
                        <label for="codtypgar" class="form-label"><strong>Type de garantie :</strong></label>
                        <select id="codtypgar" name="codtypgar" class="form-select" required>
                            <option value="">Sélectionnez un type</option>
                            @foreach($typgarantie as $value)
                            <option value="{{$value->codtypgar}}">{{$value->codtypgar}} - {{$value->libtypgar}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="pratique" class="form-label"><strong>Pratique :</strong></label>
                        <select id="pratique" name="pratique" class="form-select" required>
                            <option value="">Sélectionnez</option>
                            <option value="1">Oui</option>
                            <option value="0">Non</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="agemin" class="form-label"><strong>Âge minimum :</strong></label>
                        <input type="number" id="agemin" name="agemin" class="form-control" placeholder="0" min="0" max="120">
                    </div>
                    <div class="col-md-6">
                        <label for="agemax" class="form-label"><strong>Âge maximum :</strong></label>
                        <input type="number" id="agemax" name="agemax" class="form-control" placeholder="120" min="0" max="120">
                    </div>

                    <div class="col-12">
                        <hr>
                        <h5>Paramètres de tarification</h5>
                    </div>

                    <div class="col-md-4">
                        <label for="tauxpol" class="form-label"><strong>Taux privé (%) :</strong></label>
                        <input type="number" id="tauxpol" name="tauxpol" class="form-control" placeholder="0" min="0" max="100" step="0.01">
                    </div>
                    <div class="col-md-4">
                        <label for="tauxpub" class="form-label"><strong>Taux public (%) :</strong></label>
                        <input type="number" id="tauxpub" name="tauxpub" class="form-control" placeholder="0" min="0" max="100" step="0.01">
                    </div>
                    <div class="col-md-4">
                        <label for="tauxcomp" class="form-label"><strong>Taux complémentaire (%) :</strong></label>
                        <input type="number" id="tauxcomp" name="tauxcomp" class="form-control" placeholder="0" min="0" max="100" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label for="carence" class="form-label"><strong>Délai de carence (mois) :</strong></label>
                        <input type="number" id="carence" name="carence" class="form-control" placeholder="0" min="0" max="60">
                    </div>
                    <div class="col-md-6">
                        <label for="plafond" class="form-label"><strong>Plafond (F.CFA) :</strong></label>
                        <input type="number" id="plafond" name="plafond" class="form-control" placeholder="0" min="0" step="100">
                    </div>

                    <div class="col-12 text-center mt-4">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">
                            <i class="ti ti-x me-1"></i> Annuler
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="ti ti-check me-1"></i> Créer la garantie
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Fonction pour générer automatiquement le code de garantie
    function genererCodeGarantie() {
        const libgaran = $('#libgaran').val().trim();

        if (!libgaran) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 5000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'warning',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez d\'abord saisir le libellé de garantie.</font>'
            });
            return;
        }

        // Règles de génération de code basées sur le libellé
        let codeGenere = '';
        const libgaranLower = libgaran.toLowerCase();

        // Mots-clés pour la génération de codes (plus complet)
        const motsCles = {
            // Consultations
            'consultation': 'CONS',
            'consultations': 'CONS',
            'consultation générale': 'CONSG',
            'consultation spécialisée': 'CONSSP',
            'consultation spécialiste': 'CONSSP',

            // Hospitalisation
            'hospitalisation': 'HOS',
            'hospitalisations': 'HOS',
            'hospitalisation de jour': 'HOSJ',
            'hospitalisation complète': 'HOSC',

            // Chirurgie
            'chirurgie': 'CHIR',
            'chirurgies': 'CHIR',
            'chirurgie ambulatoire': 'CHIRA',
            'chirurgie cardiaque': 'CHIRC',
            'chirurgie orthopédique': 'CHIRO',

            // Maternité
            'maternité': 'MAT',
            'maternites': 'MAT',
            'accouchement': 'ACCO',
            'accouchements': 'ACCO',
            'césarienne': 'CESA',
            'cesarienne': 'CESA',

            // Soins
            'soins': 'SOIN',
            'soin': 'SOIN',
            'soins infirmiers': 'SOIN',
            'soins de suite': 'SOIN',

            // Dentaire
            'dentaire': 'DENT',
            'dentaires': 'DENT',
            'prothèse dentaire': 'PROTD',
            'prothese dentaire': 'PROTD',
            'implant dentaire': 'IMPLD',
            'couronne': 'COUR',
            'couronnes': 'COUR',
            'bridge': 'BRID',
            'extraction': 'EXT',
            'extractions': 'EXT',

            // Optique
            'optique': 'OPTIQ',
            'optiques': 'OPTIQ',
            'lunettes': 'LUN',
            'verres': 'VERR',
            'monture': 'MONT',
            'lentilles': 'LENT',

            // Analyses et laboratoire
            'analyse': 'ANAL',
            'analyses': 'ANAL',
            'laboratoire': 'LABO',
            'labo': 'LABO',
            'prélèvement': 'PRELEV',
            'prelevement': 'PRELEV',
            'sang': 'SANG',
            'urine': 'URINE',

            // Imagerie
            'radio': 'RADIO',
            'radiologie': 'RADIO',
            'radiographie': 'RADIO',
            'échographie': 'ECHO',
            'echographie': 'ECHO',
            'scanner': 'SCAN',
            'irm': 'IRM',
            'tomodensitométrie': 'TDM',
            'tomodensitometrie': 'TDM',
            'mammographie': 'MAMMO',
            'mammographie': 'MAMMO',

            // Pharmacie
            'pharmacie': 'PHA',
            'pharmaceutique': 'PHA',
            'médicament': 'MED',
            'médicaments': 'MED',
            'ordonnance': 'ORD',
            'prescription': 'PRESC',

            // Rééducation et kinésithérapie
            'rééducation': 'REEDUC',
            'reeducation': 'REEDUC',
            'kinésithérapie': 'KINE',
            'kinesitherapie': 'KINE',
            'physiothérapie': 'PHYSIO',
            'physiotherapie': 'PHYSIO',
            'ostéopathie': 'OSTEO',
            'osteopathie': 'OSTEO',

            // Prothèses et implants
            'prothèse': 'PROTH',
            'prothese': 'PROTH',
            'implant': 'IMPL',
            'implants': 'IMPL',
            'orthèse': 'ORTH',
            'orthese': 'ORTH',

            // Examens
            'examen': 'EXAM',
            'examens': 'EXAM',
            'bilan': 'BILAN',
            'contrôle': 'CONT',
            'controle': 'CONT',

            // Spécialités médicales
            'cardiologie': 'CARD',
            'dermatologie': 'DERM',
            'gastroentérologie': 'GASTRO',
            'gastroenterologie': 'GASTRO',
            'gynécologie': 'GYNECO',
            'gynecologie': 'GYNECO',
            'neurologie': 'NEURO',
            'ophtalmologie': 'OPHTA',
            'orthopédie': 'ORTHO',
            'orthopedie': 'ORTHO',
            'pédiatrie': 'PEDIA',
            'pediatrie': 'PEDIA',
            'pneumologie': 'PNEUMO',
            'psychiatrie': 'PSYCH',
            'rhumatologie': 'RHUM',
            'urologie': 'URO',

            // Urgences
            'urgence': 'URG',
            'urgences': 'URG',
            'sos': 'SOS',
            'ambulance': 'AMB',

            // Prévention
            'prévention': 'PREV',
            'prevention': 'PREV',
            'vaccination': 'VACC',
            'dépistage': 'DEPIST',
            'depistage': 'DEPIST'
        };

        // Recherche de correspondance exacte
        for (const [mot, code] of Object.entries(motsCles)) {
            if (libgaranLower.includes(mot)) {
                codeGenere = code;
                break;
            }
        }

        // Si aucune correspondance trouvée, générer un code basé sur les premières lettres
        if (!codeGenere) {
            // Prendre les premières lettres de chaque mot (max 4 caractères)
            const mots = libgaran.split(' ').filter(mot => mot.length > 0);
            if (mots.length === 1) {
                // Un seul mot : prendre les 4 premières lettres
                codeGenere = mots[0].substring(0, 4).toUpperCase();
            } else {
                // Plusieurs mots : prendre la première lettre de chaque mot
                codeGenere = mots.map(mot => mot.charAt(0)).join('').toUpperCase();
                // Limiter à 4 caractères
                codeGenere = codeGenere.substring(0, 4);
            }
        }

        // Vérifier si le code généré existe déjà
        verifierCodeExistant(codeGenere, libgaran);
    }

    // Fonction pour vérifier si le code existe déjà et proposer des alternatives
    function verifierCodeExistant(codeGenere, libgaran) {
        $.ajax({
            url: '{{ route("verifier_code_garantie") }}',
            type: 'POST',
            data: {
                code: codeGenere,
                libelle: libgaran
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.exists) {
                    // Le code existe déjà, proposer des alternatives
                    proposerAlternatives(codeGenere, response.suggestions, libgaran);
                } else {
                    // Le code est disponible
                    $('#codgaran').val(codeGenere);

                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'center-center',
                        showConfirmButton: true,
                        timer: 3000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    });

                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Code généré : ' + codeGenere + '</font>'
                    });
                }
            },
            error: function() {
                // En cas d'erreur, utiliser directement le code généré
                $('#codgaran').val(codeGenere);
            }
        });
    }

    // Fonction pour proposer des alternatives si le code existe déjà
    function proposerAlternatives(codeOriginal, suggestions, libgaran) {
        // Générer des codes intelligents basés sur le libellé
        const codesIntelligents = proposerCodesIntelligents(libgaran);

        // Combiner les suggestions du serveur avec les codes intelligents
        let alternatives = [...codesIntelligents];

        // Ajouter les suggestions du serveur si elles ne sont pas déjà présentes
        if (suggestions && suggestions.length > 0) {
            suggestions.forEach(suggestion => {
                if (!alternatives.includes(suggestion)) {
                    alternatives.push(suggestion);
                }
            });
        }

        // Ajouter des variations du code original
        const variations = [
            codeOriginal + '1',
            codeOriginal + '2',
            codeOriginal + 'A',
            codeOriginal + 'B',
            codeOriginal + 'X',
            codeOriginal + 'N'
        ];

        variations.forEach(variation => {
            if (!alternatives.includes(variation)) {
                alternatives.push(variation);
            }
        });

        // Limiter à 8 suggestions maximum
        alternatives = alternatives.slice(0, 8);

        const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 0,
            timerProgressBar: false,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        Toast.fire({
            icon: 'warning',
            title: '<font style="font-size: 10pt; color: #073460">Le code ' + codeOriginal + ' existe déjà. Choisissez une alternative :</font>',
            html: '<div class="mt-3">' +
                  alternatives.map(code =>
                      '<button class="btn btn-sm btn-outline-primary me-2 mb-2" onclick="choisirCode(\'' + code + '\')">' + code + '</button>'
                  ).join('') +
                  '</div>',
            showConfirmButton: false,
            showCloseButton: true
        });
    }

    // Fonction pour choisir un code alternatif
    function choisirCode(code) {
        $('#codgaran').val(code);
        Swal.close();

        const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        Toast.fire({
            icon: 'success',
            title: '<font style="font-size: 10pt; color: #073460">Code sélectionné : ' + code + '</font>'
        });
    }

    // Génération automatique lors de la saisie du libellé
    $('#libgaran').on('input', function() {
        const libgaran = $(this).val().trim();
        if (libgaran.length > 3) {
            // Générer automatiquement le code après 3 caractères
            setTimeout(function() {
                if ($('#codgaran').val() === '') {
                    genererCodeGarantie();
                }
            }, 1000);
        }
    });

    // Génération de code basée sur le type de garantie sélectionné
    $('#codtypgar').on('change', function() {
        const typeGarantie = $(this).val();
        const libgaran = $('#libgaran').val().trim();

        if (typeGarantie && libgaran && $('#codgaran').val() === '') {
            genererCodeParType(typeGarantie, libgaran);
        }
    });

    // Fonction pour générer un code basé sur le type de garantie
    function genererCodeParType(typeGarantie, libgaran) {
        const libgaranLower = libgaran.toLowerCase();
        let codeGenere = '';

        // Codes par type de garantie
        const codesParType = {
            'CONS': {
                prefix: 'CONS',
                mots: ['consultation', 'générale', 'spécialisée', 'spécialiste', 'médecin', 'docteur']
            },
            'HOS': {
                prefix: 'HOS',
                mots: ['hospitalisation', 'hospitaliser', 'séjour', 'jour', 'nuit', 'chambre']
            },
            'CHIR': {
                prefix: 'CHIR',
                mots: ['chirurgie', 'opération', 'intervention', 'ambulatoire', 'cardiaque', 'orthopédique']
            },
            'MAT': {
                prefix: 'MAT',
                mots: ['maternité', 'accouchement', 'césarienne', 'grossesse', 'naissance', 'bébé']
            },
            'SOIN': {
                prefix: 'SOIN',
                mots: ['soins', 'soin', 'infirmier', 'infirmiers', 'suite', 'réanimation']
            },
            'DENT': {
                prefix: 'DENT',
                mots: ['dentaire', 'dent', 'prothèse', 'implant', 'couronne', 'extraction']
            },
            'OPTIQ': {
                prefix: 'OPTIQ',
                mots: ['optique', 'lunettes', 'verres', 'monture', 'lentilles', 'vue']
            },
            'PHA': {
                prefix: 'PHA',
                mots: ['pharmacie', 'médicament', 'ordonnance', 'prescription', 'traitement']
            },
            'EXAM': {
                prefix: 'EXAM',
                mots: ['examen', 'bilan', 'contrôle', 'test', 'dépistage', 'prévention']
            },
            'LABO': {
                prefix: 'LABO',
                mots: ['laboratoire', 'analyse', 'prélèvement', 'sang', 'urine', 'biologie']
            },
            'RADIO': {
                prefix: 'RADIO',
                mots: ['radio', 'radiologie', 'radiographie', 'imagerie', 'échographie', 'scanner']
            }
        };

        if (codesParType[typeGarantie]) {
            const config = codesParType[typeGarantie];
            codeGenere = config.prefix;

            // Ajouter un suffixe basé sur le libellé
            for (const mot of config.mots) {
                if (libgaranLower.includes(mot)) {
                    // Prendre les 2 premières lettres du mot trouvé
                    const suffixe = mot.substring(0, 2).toUpperCase();
                    codeGenere += suffixe;
                    break;
                }
            }

            // Si aucun suffixe trouvé, ajouter un suffixe générique
            if (codeGenere === config.prefix) {
                codeGenere += 'G';
            }
        }

        if (codeGenere) {
            verifierCodeExistant(codeGenere, libgaran);
        }
    }

    // Fonction pour proposer des codes intelligents
    function proposerCodesIntelligents(libgaran) {
        const libgaranLower = libgaran.toLowerCase();
        const suggestions = [];

        // Analyser le libellé pour proposer des codes pertinents
        if (libgaranLower.includes('consultation')) {
            if (libgaranLower.includes('générale')) suggestions.push('CONSG');
            else if (libgaranLower.includes('spécialisée')) suggestions.push('CONSSP');
            else suggestions.push('CONS');
        }

        if (libgaranLower.includes('hospitalisation')) {
            if (libgaranLower.includes('jour')) suggestions.push('HOSJ');
            else if (libgaranLower.includes('complète')) suggestions.push('HOSC');
            else suggestions.push('HOS');
        }

        if (libgaranLower.includes('chirurgie')) {
            if (libgaranLower.includes('ambulatoire')) suggestions.push('CHIRA');
            else if (libgaranLower.includes('cardiaque')) suggestions.push('CHIRC');
            else suggestions.push('CHIR');
        }

        if (libgaranLower.includes('dentaire')) {
            if (libgaranLower.includes('prothèse')) suggestions.push('PROTD');
            else if (libgaranLower.includes('implant')) suggestions.push('IMPLD');
            else suggestions.push('DENT');
        }

        if (libgaranLower.includes('optique')) {
            if (libgaranLower.includes('lunettes')) suggestions.push('LUN');
            else if (libgaranLower.includes('lentilles')) suggestions.push('LENT');
            else suggestions.push('OPTIQ');
        }

        return suggestions;
    }

    // Gestion du formulaire de création de garantie
    $('#formCreationGarantie').on('submit', function(e) {
        e.preventDefault();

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

        // Validation des champs obligatoires
        const codgaran = $('#codgaran').val().trim();
        const libgaran = $('#libgaran').val().trim();
        const codtypgar = $('#codtypgar').val();
        const pratique = $('#pratique').val();

        if (!codgaran || !libgaran || !codtypgar || pratique === '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez remplir tous les champs obligatoires.</font>'
            });
            return;
        }

        // Préparation des données
        const formData = {
            codgaran: codgaran,
            libgaran: libgaran,
            codtypgar: codtypgar,
            pratique: pratique,
            agemin: $('#agemin').val() || 0,
            agemax: $('#agemax').val() || 120,
            tauxpol: $('#tauxpol').val() || 0,
            tauxpub: $('#tauxpub').val() || 0,
            tauxcomp: $('#tauxcomp').val() || 0,
            carence: $('#carence').val() || 0,
            plafond: $('#plafond').val() || 0
        };

        // Envoi AJAX
        $.ajax({
            url: '{{ route("creer_garantie") }}',
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Garantie créée avec succès !</font>'
                    });

                    // Fermer le modal
                    $('#modalCreationGarantie').modal('hide');

                    // Réinitialiser le formulaire
                    $('#formCreationGarantie')[0].reset();

                    // Mettre à jour les listes de garanties disponibles
                    setTimeout(function() {
                        // Recharger les listes de garanties si elles sont affichées
                        if ($('#type_garantie').val() !== '0') {
                            recherche_des_garanties_du_type_de_garantie_selectionne();
                        }

                        // Mettre à jour la liste des types de garanties
                        if ($('#codtypgar').length > 0) {
                            // Recharger la liste des types de garanties dans le modal
                            $.ajax({
                                url: '{{ route("recharger_types_garantie") }}',
                                type: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(data) {
                                    $('#codtypgar').html(data);
                                }
                            });
                        }
                    }, 500);
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + (response.message || 'Erreur lors de la création de la garantie.') + '</font>'
                    });

                    // Fermer le modal après affichage du toast d'erreur
                    setTimeout(function() {
                        $('#modalCreationGarantie').modal('hide');
                    }, 2000);
                }
            },
            error: function(xhr, status, error) {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Erreur serveur, veuillez réessayer.</font>'
                });

                // Fermer le modal après affichage du toast d'erreur
                setTimeout(function() {
                    $('#modalCreationGarantie').modal('hide');
                }, 2000);
            }
        });
    });

    // Réinitialisation du formulaire à la fermeture du modal
    $('#modalCreationGarantie').on('hidden.bs.modal', function() {
        $('#formCreationGarantie')[0].reset();
    });

    // ------------------ Création Examen ------------------
    function genererCodeExamenAuto() {
        const libelle = $('#denomination_examen').val().trim();
        const famille = $('#codfamexam').val();
        if (!libelle || !famille) return;

        const prefix = famille.toUpperCase();
        let suffix = '';
        const lib = libelle.toLowerCase();
        const mapMots = {
            b: ['hemogramme','glycemie','uree','creatinine','bilan','sang','urine','biochimie','serologie'],
            y: ['echo','echographie','irm','scanner','tdm','mammographie','radio','radiographie'],
            z: ['echo','echographie','irm','scanner','tdm','mammographie','radio','radiographie']
        };
        const liste = mapMots[prefix.toLowerCase()] || [];
        for (const mot of liste) {
            if (lib.includes(mot)) { suffix = mot.substring(0, 2).toUpperCase(); break; }
        }
        if (!suffix) {
            const mots = libelle.split(' ').filter(m=>m.length>0);
            if (mots.length === 1) suffix = mots[0].substring(0, 2).toUpperCase();
            else suffix = mots.map(m=>m[0]).join('').substring(0,2).toUpperCase();
        }
        $('#numexam').val(prefix + suffix);
        // Déduire garantie proposée
        if (prefix === 'B') $('#codgaran_examen').val('B');
        else $('#codgaran_examen').val('Z');
    }

    $(document).on('input', '#denomination_examen', function(){
        if (!$('#numexam').val()) setTimeout(genererCodeExamenAuto, 500);
    });
    $(document).on('change', '#codfamexam', function(){
        if (!$('#numexam').val()) genererCodeExamenAuto();
    });
    $(document).on('click', '#btnGenererCodeExamen', genererCodeExamenAuto);

    $(document).on('submit', '#formCreationExamen', function(e){
        e.preventDefault();
        const Toast = Swal.mixin({ toast:true, position:'center-center', showConfirmButton:true, timer:12000, timerProgressBar:true });

        const payload = {
            numexam: $('#numexam').val().trim(),
            denomination: $('#denomination_examen').val().trim(),
            codfamexam: $('#codfamexam').val(),
            codgaran: $('#codgaran_examen').val(),
            cot: $('#cot').val() || 0
        };

        if (!payload.numexam || !payload.denomination || !payload.codfamexam || !payload.codgaran) {
            Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>Veuillez remplir tous les champs obligatoires.</font>" });
            return;
        }

        $.ajax({
            url: '{{ route("creer_examen") }}',
            type: 'POST',
            data: payload,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                if (response.success) {
                    Toast.fire({ icon:'success', title:"<font style='font-size:10pt;color:#073460'>Examen créé avec succès !</font>" });
                    $('#modalCreationExamen').modal('hide');
                    $('#formCreationExamen')[0].reset();
                } else {
                    Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>" + (response.message || 'Erreur lors de la création de l\'examen.') + "</font>" });
                }
            },
            error: function(){
                Toast.fire({ icon:'error', title:"<font style='font-size:10pt;color:#073460'>Erreur serveur, veuillez réessayer.</font>" });
            }
        });
    });

    $(document).on('hidden.bs.modal', '#modalCreationExamen', function(){ $('#formCreationExamen')[0].reset(); });
</script>

<!-- Modal de création d'examen -->
<div class="modal fade" id="modalCreationExamen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content p-3 p-md-5" style="border-bottom: 10px solid #58b8e5; border-top: 10px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; border-radius:5px;">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center mb-4">
                    <h3 class="mb-2">Création d'un nouvel examen</h3>
                    <p class="text-muted">Renseignez les informations de l'examen</p>
                </div>

                <form id="formCreationExamen" class="row g-3">
                    <div class="col-md-6">
                        <label for="denomination_examen" class="form-label"><strong>Libellé de l'examen :</strong></label>
                        <input type="text" id="denomination_examen" name="denomination" class="form-control" placeholder="Ex: Hémogramme, Échographie abdominale..." required>
                    </div>
                    <div class="col-md-3">
                        <label for="codfamexam" class="form-label"><strong>Famille :</strong></label>
                        <select id="codfamexam" name="codfamexam" class="form-select" required>
                            <option value="">Sélectionnez</option>
                            <option value="B">Biologie (B)</option>
                            <option value="Y">Imagerie (Y)</option>
                            <option value="Z">Imagerie (Z)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="codgaran_examen" class="form-label"><strong>Garantie liée :</strong></label>
                        <select id="codgaran_examen" name="codgaran" class="form-select" required>
                            <option value="">Sélectionnez</option>
                            <option value="B">Biologie (B)</option>
                            <option value="Z">Imagerie (Z)</option>
                            <option value="RADIO">Imagerie (RADIO)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="numexam" class="form-label"><strong>Code examen :</strong></label>
                        <div class="input-group">
                            <input type="text" id="numexam" name="numexam" class="form-control" placeholder="Ex: B001, ZE, YUS..." required>
                            <button type="button" class="btn btn-outline-primary" id="btnGenererCodeExamen">
                                <i class="ti ti-wand"></i> Générer
                            </button>
                        </div>
                        <small class="form-text text-muted">Sera généré à partir du libellé et de la famille</small>
                    </div>
                    <div class="col-md-4">
                        <label for="cot" class="form-label"><strong>Cotation (B/Z) :</strong></label>
                        <input type="number" id="cot" name="cot" class="form-control" placeholder="0" min="0" step="0.01">
                    </div>

                    <div class="col-12 text-center mt-4">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">
                            <i class="ti ti-x me-1"></i> Annuler
                        </button>
                        <button type="submit" class="btn btn-info">
                            <i class="ti ti-check me-1"></i> Créer l'examen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
