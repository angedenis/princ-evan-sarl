@php
    $date_actuelle = new DateTime();
    $date_hier = $date_actuelle->modify('-1 day');
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8" style="width:100%;">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white px-2 py-2 rounded shadow-sm mb-1">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                            <i class="ti ti-home"></i> Accueil
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class='menu-icon tf-icons ti ti-file'></i> {{@$bandeau}}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10" style="width:100%;">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom-0 pb-2">
                    <span class="badge rounded-pill bg-primary fs-6 px-4 py-2 shadow-sm">
                        <i class="ti ti-file me-2"></i> États comptables
                    </span>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="form-check">
                                <label for="entrees_sorties_globales" class="switch">
                                    <input onclick="affiche_champ_recu();" type="radio" class="switch-input critere_etats_comptables" name="critere_etats_comptables" id="entrees_sorties_globales" value="entrees_sorties_globales">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label fw-semibold">Entrées-Sorties globales</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <label for="recherche_recu_compta" class="switch">
                                    <input onclick="affiche_champ_recu();" type="radio" class="switch-input critere_etats_comptables" name="critere_etats_comptables" id="recherche_recu_compta" value="recherche_recu_compta">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label fw-semibold">Recherche de reçu</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <label for="reglement_fonds_maladie" class="switch">
                                    <input onclick="affiche_champ_recu();" type="radio" class="switch-input critere_etats_comptables" name="critere_etats_comptables" id="reglement_fonds_maladie" value="reglement_fonds_maladie">
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label fw-semibold">Règlements fonds maladies</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="my-4">
                        <span class="badge rounded-pill bg-primary fs-6 px-4 py-2 shadow-sm">
                            <i class="ti ti-calendar me-2"></i>Renseignez la période et d'autres critères
                        </span>
                    </div>
                    <div class="row g-3 mb-4 align-items-end">
                        <div class="col-md-2">
                            <label for="date_predefinie" class="form-label fw-semibold">Période prédéfinie</label>
                            <div class="select2-primary">
                                <div class="position-relative">
                                    <select onchange="date_predefinie();" id="date_predefinie" class="select2 form-select select2-hidden-accessible">
                                        <option value="">Sélectionnez une période</option>
                                        <option value="{{date('Y-m-d')}}">Aujourd'hui</option>
                                        <option value="{{$date_hier->format('Y-m-d')}}">Hier</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="date_debut" class="form-label fw-semibold">Date de début</label>
                            <input class="form-control fw-bold" type="date" id="date_debut" placeholder="Date de début">
                        </div>
                        <div class="col-md-3">
                            <label for="date_fin" class="form-label fw-semibold">Date de fin</label>
                            <input class="form-control fw-bold" type="date" id="date_fin" placeholder="Date de fin">
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12 recherche_recu_par_numero">
                            <div class="divider divider-vertical divider-dashed">
                                <div class="divider-text fw-bold">OU</div>
                            </div>
                        </div>
                        <div class="col-md-3 recherche_recu_par_numero">
                            <label for="numero_recu" class="form-label fw-semibold">Numéro de reçu</label>
                            <input class="form-control fw-bold" type="text" id="numero_recu" placeholder="Numéro de reçu" autocomplete="off">
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12 fonds_maladie">
                            <div class="divider divider-vertical divider-dashed">
                                <div class="divider-text fw-bold">ET</div>
                            </div>
                        </div>
                        <div class="col-md-3 fonds_maladie">
                            <label for="societe" class="form-label fw-semibold">Société <span class="text-danger">*</span></label>
                            <select id="societe" class="select2 form-select select2-hidden-accessible">
                                <option value="0">Sélectionnez une société</option>
                                @foreach($client as $value)
                                    <option value="{{$value->numcli}}|{{$value->nomcli}}">{{$value->nomcli}}</option>
                                @endforeach
                                @foreach($sousclients as $value)
                                    <option value="{{$value->numsouscli}}|{{$value->nomsouscli}}">{{$value->nomsouscli}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-12 text-center">
                            <button onclick="rechercher_afficher_resultat_etat_comptabilite();" type="button" class="btn btn-success btn-lg rounded-pill px-4 shadow">
                                <i class="ti ti-search me-1"></i>
                                Rechercher et afficher le résultat
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour_etat"></div>
</div>

<input type="hidden" id="action_recherche_compte_operation" value="{{('recherche_compte_operation')}}">
<input type="hidden" id="action_etat_reglement_fonds_maladie_societe_privee" value="{{('etat_reglement_fonds_maladie_societe_privee')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $('.recherche_recu_par_numero').hide();
    $('.fonds_maladie').hide();

    function affiche_champ_recu()
    {
        $("#div_retour_etat").html("");
        if($('#recherche_recu_compta').is(':checked'))
        {
            $('.recherche_recu_par_numero').show(150);
            $('.fonds_maladie').hide(150);
        }
        else if($('#reglement_fonds_maladie').is(':checked'))
        {
            $('.recherche_recu_par_numero').hide(150);
            $('.fonds_maladie').show(150);
        }else
        {
            $('#numero_recu').val('');
            $('.recherche_recu_par_numero').hide(150);
            $('.fonds_maladie').hide(150);
        }
    }


    function date_predefinie()
    {
        $('#date_debut').val($('#date_predefinie').val());
        $('#date_fin').val($('#date_predefinie').val());
    }

    function recherche_compte_operation()
    {
        var operation = $("#operation").val();
        var url = $("#action_recherche_compte_operation").val();
        $("#div_retour").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: url,
            data: { 'operation': operation },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);

                if($("#libcpt").val())
                {
                    $("#compte_operation").val($("#libcpt").val());
                    $("#mouvement").val($("#libemvt").val());
                    $("#numero_compte").val($("#numcpt").val());
                    $("#code_mouvement").val($("#codemvt").val());
                }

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

    function renseigne_contact_num_compte()
    {
        var nom_assure = $('#nom_assure').val();
        var decoup = nom_assure.split(' | ');
        $('#contact').val(decoup[2]);
        $('#code_guichet').val(decoup[3]);
        $('#num_compte').val(decoup[4]);
        $('#cle_rib').val(decoup[5]);
    }

    function modifie_libelle_bouton_ajout()
    {
        $('#btn_ajout_temp').html('Ajouter le montant de ' + $('#montant').val() + ' F.CFA');
    }
</script>
