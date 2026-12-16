@php use App\Models\All_model; $all_model = new All_model(); @endphp
<style>
    .plafond-results {
        padding: 22px;
        margin-bottom: 28px;
        border: 1px solid #e3eaf2;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 12px 34px rgba(32, 54, 83, 0.08);
    }

    .plafond-results__toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 20px;
    }

    .plafond-results__title {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 14px;
    }

    .plafond-results__icon {
        display: inline-flex;
        width: 50px;
        height: 50px;
        flex: 0 0 50px;
        align-items: center;
        justify-content: center;
        border: 1px solid #d8e9f7;
        border-radius: 16px;
        background: linear-gradient(145deg, #e9f4ff, #e8f7f0);
        color: #176bc0;
        font-size: 24px;
    }

    .plafond-results__title h3 {
        margin: 0;
        color: #203653;
        font-size: 1.15rem;
        font-weight: 750;
        letter-spacing: -0.02em;
    }

    .plafond-results__title p {
        margin: 4px 0 0;
        color: #71809a;
        font-size: 0.86rem;
    }

    .plafond-purge-btn {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex: 0 0 auto;
        padding: 9px 15px;
        border: 1px solid #f1d0ce;
        border-radius: 11px;
        background: #fff4f3;
        color: #b63731;
        font-size: 0.84rem;
        font-weight: 700;
        box-shadow: none;
        transition: background 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }

    .plafond-purge-btn:hover {
        background: #ffe8e5;
        color: #a52e28;
        box-shadow: 0 5px 14px rgba(182, 55, 49, 0.12);
        transform: translateY(-1px);
    }

    .plafond-results__table-wrap {
        overflow: auto;
        width: 100%;
        border: 1px solid #e4ebf2;
        border-radius: 14px;
        background: #fff;
        scrollbar-color: #b8c8d8 #f0f4f8;
        scrollbar-width: thin;
    }

    #tableau.modern-table {
        min-width: 1000px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        color: #34465d;
        font-size: 0.9rem;
    }

    #tableau.modern-table thead th {
        position: sticky;
        z-index: 1;
        top: 0;
        padding: 13px 14px;
        border: 0;
        border-bottom: 1px solid #e3eaf2;
        background: #f1f5f9;
        color: #52647a;
        font-size: 0.7rem;
        font-weight: 750;
        letter-spacing: 0.06em;
        text-align: center;
        text-transform: uppercase;
        white-space: nowrap;
    }

    #tableau.modern-table thead th:first-child {
        border-top-left-radius: 13px;
    }

    #tableau.modern-table thead th:last-child {
        border-top-right-radius: 13px;
    }

    #tableau.modern-table tbody td {
        padding: 12px 14px;
        border: 0;
        border-bottom: 1px solid #edf1f5;
        background: #fff;
        color: #34465d;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }

    #tableau.modern-table tbody tr:last-child td {
        border-bottom: 0;
    }

    #tableau.modern-table tbody tr:hover td {
        background: #f7fbff;
    }

    .plafond-assure {
        display: flex;
        min-width: 190px;
        align-items: center;
        gap: 10px;
        text-align: left;
    }

    .plafond-assure__icon {
        display: inline-flex;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #edf5fc;
        color: #176bc0;
        font-size: 18px;
    }

    .plafond-assure__details {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 2px;
    }

    .plafond-assure__details strong {
        overflow: hidden;
        color: #203653;
        font-weight: 700;
        text-overflow: ellipsis;
    }

    .plafond-assure__details small {
        color: #7a899d;
        font-size: 0.76rem;
    }

    .modern-badge-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .modern-badge-status.declaree {
        border-color: #ccebdd;
        background: #e9f8f0;
        color: #13734d;
    }

    .modern-badge-status.nondeclaree {
        border-color: #f4d0cd;
        background: #fff0ef;
        color: #b63731;
    }

    .plafond-actions {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .plafond-action-btn {
        display: inline-flex;
        width: 36px;
        height: 36px;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid transparent;
        border-radius: 10px !important;
        box-shadow: none;
        transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .plafond-action-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(32, 54, 83, 0.14);
    }

    .plafond-action-btn--process {
        background: #e9f8f0;
        color: #13734d;
    }

    .plafond-action-btn--process:hover {
        background: #d7f0e3;
        color: #0e6140;
    }

    .plafond-action-btn--view {
        background: #fff5df;
        color: #94600b;
    }

    .plafond-action-btn--view:hover {
        background: #ffedc7;
        color: #7e4f00;
    }

    .cache_btn .btn {
        margin-bottom: 0;
    }

    #tableau_wrapper .dataTables_filter input,
    #tableau_wrapper .dataTables_length select {
        border: 1px solid #d7e1eb;
        border-radius: 9px;
        padding: 6px 10px;
        color: #34465d;
    }

    #tableau_wrapper .dataTables_filter input:focus,
    #tableau_wrapper .dataTables_length select:focus {
        border-color: #57a5db;
        outline: 0;
        box-shadow: 0 0 0 3px rgba(23, 107, 192, 0.12);
    }

    #tableau_wrapper .dataTables_info,
    #tableau_wrapper .dataTables_paginate {
        padding-top: 14px;
        color: #71809a;
        font-size: 0.82rem;
    }

    @media (max-width: 767.98px) {
        .plafond-results {
            padding: 16px;
            border-radius: 16px;
        }

        .plafond-results__toolbar {
            align-items: stretch;
            flex-direction: column;
        }

        .plafond-purge-btn {
            width: 100%;
        }

        #tableau_wrapper .dataTables_filter,
        #tableau_wrapper .dataTables_length {
            float: none;
            margin-bottom: 10px;
            text-align: left;
        }

        #tableau_wrapper .dataTables_filter input {
            max-width: 65%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .plafond-results *,
        .plafond-results *::before,
        .plafond-results *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
<div class="plafond-results">
    <div class="plafond-results__toolbar">
        <div class="plafond-results__title">
            <span class="plafond-results__icon"><i class="ti ti-pill" aria-hidden="true"></i></span>
            <div>
                <h3>Plafonds pharmacie atteints</h3>
                <p>Suivi des assurés, des pathologies et des consommations.</p>
            </div>
        </div>
        <button onclick="purger_seuils_mois_precedent();" type="button" class="plafond-purge-btn btn waves-effect">
            <i class="ti ti-trash" aria-hidden="true"></i>
            <span>Purger le mois précédent</span>
        </button>
    </div>
    <div class="plafond-results__table-wrap">
        <div class="card-datatable">
            <table id="tableau" class="table modern-table">
                <thead>
                    <tr>
                        <th scope="col">Actions</th>
                        <th scope="col">Assuré</th>
                        <th scope="col">Pathologie</th>
                        <th scope="col">Consommation</th>
                        <th scope="col">Plafond mensuel</th>
                        <th scope="col">Plafond annuel</th>
                        <th scope="col">Plafond annuel famille</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assures_plafond_pharm_atteint as $value)
                        @php
                            $statut_patho = $all_model->get_field_by_id("patho_declare", "matricule", "matricule", $value->matricule);
                        @endphp
                        <tr>
                            <td>
                                <div class="cache_btn plafond-actions">
                                    <button onclick="traiter_autorisation_plafond_pharmacie('{{$value->matricule}}', '{{addslashes($value->nom_fam)}}', '{{addslashes($value->prenoms)}}', '{{addslashes($value->libprod)}}', '{{$statut_patho}}', '{{$value->tel}}', '{{$value->montant_conso}}');" title="Traiter l'autorisation" aria-label="Traiter l'autorisation" type="button" class="plafond-action-btn plafond-action-btn--process btn waves-effect">
                                        <i class="ti ti-edit" aria-hidden="true"></i>
                                    </button>
                                    <a target="_blank" rel="noopener" href="{{URL('visualisation_conso_pharmacie_plafond_atteint/'.$value->matricule)}}" title="Visualiser la consommation" aria-label="Visualiser la consommation" class="plafond-action-btn plafond-action-btn--view btn waves-effect">
                                        <i class="ti ti-eye" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </td>
                            <td>
                                <div class="plafond-assure">
                                    <span class="plafond-assure__icon"><i class="ti ti-user" aria-hidden="true"></i></span>
                                    <span class="plafond-assure__details">
                                        <strong>{{$value->nom}}</strong>
                                        <small>Matricule {{$value->matricule}}</small>
                                    </span>
                                </div>
                            </td>
                            <td>
                                @if($statut_patho)
                                    <span class="modern-badge-status declaree"><i class="tf-icons ti ti-check ti-xs me-1"></i> Déclarée</span>
                                @else
                                    <span class="modern-badge-status nondeclaree"><i class="tf-icons ti ti-x ti-xs me-1"></i> Non déclarée</span>
                                @endif
                            </td>
                            <td><strong>{{number_format($value->montant_conso, 0, ',', '.')}}</strong></td>
                            <td><strong>{{number_format($value->ancien_plafond_mensuel, 0, ',', '.')}}</strong></td>
                            <td><strong>{{number_format($value->ancien_plafond_annuel, 0, ',', '.')}}</strong></td>
                            <td><strong>{{number_format($value->plafond_annuel_fam, 0, ',', '.')}}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<input type="hidden" id="action_traiter_autorisation_plafond_pharmacie" value="{{('traiter_autorisation_plafond_pharmacie')}}">
<input type="hidden" id="action_purger_seuils_pharmacie_mois_precedent" value="{{('purger_seuils_pharmacie_mois_precedent')}}">
<div id="div_loader"></div>
<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
    function purger_seuils_mois_precedent() {
        Swal.fire({
            title: 'Confirmation',
            text: 'Voulez-vous vraiment supprimer les lignes du mois précédent ?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d03838',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Oui, purger',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: $("#action_purger_seuils_pharmacie_mois_precedent").val(),
                    type: 'post',
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: true,
                            timer: 5000
                        });
                        affiche_plafonds_atteints('retour');
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur serveur, actualisez la page svp.',
                            showConfirmButton: true,
                            timer: 15000
                        });
                    }
                });
            }
        });
    }

    function traiter_autorisation_plafond_pharmacie(matricule, nom_fam, prenoms, libprod, statut_patho, tel, montant_conso)
    {
        var url = $("#action_traiter_autorisation_plafond_pharmacie").val();
        $(".cache_btn").hide();
        $("#titre_modal_historique").html('<div style="border-radius: 5px; box-shadow: 0 4px 16px rgba(88,184,229,0.10); text-align: center;" class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> TRAITEMENT DE L\'AUTORISATION </div>');
        $("#div_loader").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: url,
            data: {
                    'matricule': matricule,
                    'nom_fam': nom_fam,
                    'prenoms': prenoms,
                    'libprod': libprod,
                    'statut_patho': statut_patho,
                    'tel': tel,
                    'montant_conso': montant_conso
                  },
            type: 'post',
            success: function(response) {
                $("#body_modal_historique").html(response);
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
