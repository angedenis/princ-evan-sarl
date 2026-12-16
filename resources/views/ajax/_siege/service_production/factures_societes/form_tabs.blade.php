<?php use App\Models\All_model; $all_model = new All_model();?>
<div class="col-xl-12">
    <div class="nav-align-top mb-4">
        <ul class="nav nav-pills mb-3 nav-fill modern-tabs" role="tablist" style="background: #f8fafc; border-radius: 10px; box-shadow: 0 2px 8px rgba(91,204,246,0.10);">
            <li class="nav-item">
                <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#tab_frais_supplementaire" aria-controls="tab_frais_supplementaire" aria-selected="true"><i class="tf-icons ti ti-plus ti-xs me-1"></i> <strong>Frais supplémentaires</strong></button>
            </li>
            <li class="nav-item">
                <button onclick="charge_donnees_validation_facture_societes_privees();" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_validation_facture" aria-controls="tab_validation_facture" aria-selected="false"><i class="tf-icons ti ti-file ti-xs me-1"></i> <strong>Validation de la facture</strong></button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_factures_externes" aria-controls="tab_factures_externes" aria-selected="false"><i class="tf-icons ti ti-file ti-xs me-1"></i> <strong>Enregistrer facture externe</strong></button>
            </li>
            <li class="nav-item">
                <button id="" onclick="affiche_la_tarification_base('{{$numcli}}');" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab_tarification" aria-controls="tab_tarification" aria-selected="false"><i class="tf-icons ti ti-barcode ti-xs me-1"></i> <strong>Tarification de base</strong></button>
            </li>
        </ul>
        <div class="tab-content modern-card" style="background: #fff; border: 2px solid #5bccf6; border-radius: 12px; box-shadow: 0 4px 24px rgba(91,204,246,0.10), 0 1.5px 6px rgba(0,0,0,0.08); width:100%;">
            <div class="tab-pane fade show active" id="tab_frais_supplementaire" role="tabpanel">
                <div class="row g-3 p-4 modern-card" style="background: #f8fafc; border-radius: 10px; box-shadow: 0 2px 8px rgba(91,204,246,0.10);">
                    <div class="col-md-6">
                        <label for="matricule_prelevement" class="form-label modern-label"><strong>Matricule de prélèvement de l'assuré :</strong></label>
                        <input autocomplete="off" class="form-control modern-input" type="text" id="matricule_prelevement" placeholder="Saisir le matricule de prélèvement de l'assuré">
                    </div>
                    <div class="col-md-6">
                        <label for="nom_prenoms_assure" class="form-label modern-label"><strong>Nom & prénoms de l'assuré * :</strong></label>
                        <input autocomplete="off" class="form-control modern-input" type="text" id="nom_prenoms_assure" placeholder="Nom & prénoms de l'assuré">
                    </div>
                    <div class="col-md-6">
                        <label for="surcotisation" class="form-label modern-label"><strong>Surcotisation :</strong></label>
                        <input autocomplete="off" class="form-control champ_positif modern-input" type="number" id="surcotisation" placeholder="Surcotisation">
                    </div>
                    <div class="col-md-6">
                        <label for="droit_adhesion" class="form-label modern-label"><strong>Droit d'adhésion :</strong></label>
                        <input autocomplete="off" class="form-control champ_positif modern-input" type="number" id="droit_adhesion" placeholder="Droit d'adhésion">
                    </div>
                    <div class="col-md-12">
                        <label for="produit" class="form-label modern-label"><strong>Produit souscrit * :</strong></label>
                        <select id="produit" class="select2 form-select form-select-lg modern-input">
                            <option value="0">Sélectionnez le produit</option>
                            @foreach($produits as $value)
                            <option value="{{$value->codprod}}|{{$value->mtprod}}">{{$value->libprod}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="d-flex justify-content-center">
                            <button onclick="enregistre_surcotisation();" type="button" class="btn rounded-pill btn-success px-4 py-2 shadow-sm modern-btn">
                                <i class="tf-icons ti ti-plus ti-xs me-1"></i> Enregistrer
                            </button>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <center><span class="badge bg-label-primary shadow-sm" style="font-size: 1.1rem; padding: 0.7em 2em; letter-spacing: 1px;">LISTE DES SURCOTISATIONS</span></center>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="table-responsive modern-card p-2" style="background: #f8fafc; border-radius: 10px;">
                            <table id="tableau" class="table table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th></th>
                                        <th>Assuré</th>
                                        <th>Option</th>
                                        <th>Surcotisation</th>
                                        <th>Droit d'adhésion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($frais_supplementaires as $value)
                                    <tr>
                                        <td>
                                            <button onclick="supprime_la_ligne('tdetailfactures', 'id', '{{$value->id}}', 'facture_client')" title="Voulez-vous supprimer {{$value->nom}} ?" type="button" class="btn btn-icon rounded-pill btn-outline-danger shadow-sm">
                                                <i class="tf-icons ti ti-trash"></i>
                                            </button>
                                        </td>
                                        <td>{{$value->mat}} <span class="badge bg-label-primary ms-1">{{$value->nom}}</span></td>
                                        <td>{{$value->codprod}} <span class="badge bg-label-primary ms-1">{{$value->libprod}}</span></td>
                                        <td><span class="badge bg-label-primary ms-1">{{$value->surcotise}}</span></td>
                                        <td><span class="badge bg-label-primary ms-1">{{$value->droit_adhesion}}</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th></th>
                                        <th>Assuré</th>
                                        <th>Option</th>
                                        <th>Surcotisation</th>
                                        <th>Droit d'adhésion</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="tab_validation_facture" role="tabpanel"></div>
            <div class="tab-pane fade" id="tab_factures_externes" role="tabpanel">
                <div class="row g-3 p-4 modern-card" style="background: #f8fafc; border-radius: 10px; box-shadow: 0 2px 8px rgba(91,204,246,0.10);">
                    <div class="col-md-3">
                        <label for="numfacture_externe" class="form-label modern-label"><strong>Numéro de la facture * :</strong></label>
                        <input autocomplete="off" class="form-control modern-input" type="text" id="numfacture_externe" placeholder="Saisir le numéro de la facture externe">
                    </div>
                    <div class="col-md-3">
                        <label for="date_facture_externe" class="form-label modern-label"><strong>Date de la facture * :</strong></label>
                        <input autocomplete="off" class="form-control modern-input" type="date" id="date_facture_externe" placeholder="Date de la facture">
                    </div>
                    <div class="col-md-3">
                        <label for="nombre_assure_externe" class="form-label modern-label"><strong>Nombre d'assurés couverts * :</strong></label>
                        <input autocomplete="off" class="form-control champ_positif modern-input" type="number" id="nombre_assure_externe" placeholder="Nombre d'assurés couverts">
                    </div>
                    <div class="col-md-3">
                        <label for="cotisation_base_externe" class="form-label modern-label"><strong>Total cotisations de base * :</strong></label>
                        <input autocomplete="off" oninput="calcule_montant_total();" class="form-control champ_positif modern-input" type="number" id="cotisation_base_externe" placeholder="Cotisation de base">
                    </div>
                    <div class="col-md-3">
                        <label for="total_majoration_externe" class="form-label modern-label"><strong>Total majorations * :</strong></label>
                        <input autocomplete="off" oninput="calcule_montant_total();" class="form-control champ_positif modern-input" type="number" id="total_majoration_externe" placeholder="Total majoration">
                    </div>
                    <div class="col-md-3">
                        <label for="droit_adhesion_externe" class="form-label modern-label"><strong>Total droits d'adhésion * :</strong></label>
                        <input autocomplete="off" oninput="calcule_montant_total();" class="form-control champ_positif modern-input" type="number" id="droit_adhesion_externe" placeholder="Droit d'adhésion">
                    </div>
                    <div class="col-md-3">
                        <label for="total_facture_externe" class="form-label modern-label"><strong>Montant total de la facture * :</strong></label>
                        <input autocomplete="off" style="color: #e74c3c; font-size: 1.1rem; font-weight: bold;" class="form-control champ_positif modern-input" type="number" id="total_facture_externe" placeholder="Total Facture">
                    </div>
                    <div class="col-md-3">
                        <label for="mois_facture_externe" class="form-label modern-label"><strong>Mois * :</strong></label>
                        <select id="mois_facture_externe" class="select2 form-select form-select-lg modern-input">
                            <option value="0">Sélectionnez le mois de la facture</option>
                            <option value="1">Janvier</option>
                            <option value="2">Février</option>
                            <option value="3">Mars</option>
                            <option value="4">Avril</option>
                            <option value="5">Mai</option>
                            <option value="6">Juin</option>
                            <option value="7">Juillet</option>
                            <option value="8">Août</option>
                            <option value="9">Septembre</option>
                            <option value="10">Octobre</option>
                            <option value="11">Novembre</option>
                            <option value="12">Décembre</option>
                        </select>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="d-flex justify-content-center">
                            <button onclick="enregistre_facture_externe();" type="button" class="btn rounded-pill btn-success px-4 py-2 shadow-sm modern-btn">
                                <i class="tf-icons ti ti-plus ti-xs me-1"></i> Enregistrer la facture externe
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="tab_tarification" role="tabpanel"></div>
        </div>
    </div>
</div>

<div id="div_retour_facture_externe"></div>
<input type="hidden" id="numcli" value="{{$numcli}}">
<input type="hidden" id="numsouscli" value="{{$numsouscli}}">
<input type="hidden" id="action_affiche_la_tarification_base" value="{{('affiche_la_tarification_base')}}">

<style>
    .modern-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(91,204,246,0.10), 0 1.5px 6px rgba(0,0,0,0.08);
        border: 2px solid #5bccf6;
    }
    .modern-label {
        font-size: 1rem;
        color: #073460;
        font-weight: 500;
        margin-bottom: 0.3em;
    }
    .modern-input {
        font-weight: 500;
        border-radius: 8px;
        border: 1.5px solid #5bccf6;
        background: #f8fafc;
        transition: border-color 0.2s;
    }
    .modern-input:focus {
        border-color: #073460;
        box-shadow: 0 0 0 2px #5bccf6;
    }
    .modern-btn {
        font-size: 1.1rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
        transition: background 0.2s, color 0.2s;
    }
    .modern-btn:hover {
        background: #073460 !important;
        color: #fff !important;
    }
    .modern-tabs .nav-link.active {
        background: #5bccf6 !important;
        color: #073460 !important;
        font-weight: 700;
        border-radius: 10px 10px 0 0;
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
    }
    .modern-tabs .nav-link {
        color: #073460;
        font-weight: 500;
        border-radius: 10px 10px 0 0;
        margin: 0 2px;
    }
    @media (max-width: 768px) {
        .modern-card, .modern-tabs {
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(91,204,246,0.10);
        }
        .modern-label {
            font-size: 0.95rem;
        }
        .modern-btn {
            font-size: 1rem;
        }
    }
</style>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });
    });

    function calcule_montant_total()
    {
        var total = $('#cotisation_base_externe').val()*1 + $('#total_majoration_externe').val()*1 + $('#droit_adhesion_externe').val()*1;
        $('#total_facture_externe').val(total);
    }

    function affiche_la_tarification_base(numcli)
    {
        $("#tab_tarification").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_affiche_la_tarification_base").val(),
            data: { 'numcli': numcli },
            type: 'post',
            success: function(response) {
                $("#tab_tarification").html(response);
                $('#div_btn_enregistre').show(80);
                $('html, body').animate({ scrollTop: '0px' }, 250);

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Les tarifs ont été enregistrés avec succès.</font>'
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
