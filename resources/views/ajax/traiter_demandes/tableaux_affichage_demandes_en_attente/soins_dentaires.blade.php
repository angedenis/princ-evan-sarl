@php use App\Models\All_model; $all_model = new All_model(); @endphp
<style>
    .request-processing-page .dental-view {
        min-width: 0;
    }

    .request-processing-page .dental-heading {
        display: grid;
        grid-template-columns: 48px minmax(0, 1fr) auto;
        align-items: center;
        gap: 13px;
        margin: 0 0 14px;
        padding: 14px 16px;
        border: 1px solid #e6e8ec;
        border-radius: 13px;
        background: linear-gradient(110deg, #f8f9fb, #ffffff);
    }

    .request-processing-page .dental-heading__icon {
        display: grid;
        width: 48px;
        height: 48px;
        place-items: center;
        border-radius: 13px;
        background: #20232a;
        color: #ffffff;
        font-size: 1.25rem;
    }

    .request-processing-page .dental-heading__copy {
        min-width: 0;
    }

    .request-processing-page .dental-heading__eyebrow {
        display: block;
        margin-bottom: 3px;
        color: #d71920;
        font-size: 0.62rem;
        font-weight: 850;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .request-processing-page .dental-heading h2 {
        margin: 0;
        color: #20232a;
        font-size: 0.96rem;
        font-weight: 850;
        line-height: 1.3;
    }

    .request-processing-page .dental-heading p {
        margin: 3px 0 0;
        color: #727985;
        font-size: 0.73rem;
        line-height: 1.4;
    }

    .request-processing-page .dental-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border: 1px solid #f0c5c7;
        border-radius: 999px;
        background: #fff6f6;
        color: #a90f16;
        font-size: 0.66rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .request-processing-page .dental-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e6e8ec;
        border-radius: 12px;
        background: #ffffff;
    }

    .request-processing-page .dental-table {
        width: 100%;
        min-width: 1080px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        background: #ffffff;
        font-size: 0.76rem;
    }

    .request-processing-page .dental-table thead tr {
        background: #20232a;
        color: #ffffff;
    }

    .request-processing-page .dental-table th,
    .request-processing-page .dental-table td {
        padding: 12px 11px;
        border-bottom: 1px solid #eceef1;
        text-align: left;
        vertical-align: middle;
    }

    .request-processing-page .dental-table th {
        color: #ffffff;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .request-processing-page .dental-table th:first-child,
    .request-processing-page .dental-table td:first-child {
        width: 220px;
    }

    .request-processing-page .dental-table tbody tr {
        background: #ffffff;
        transition: background-color 0.15s ease;
    }

    .request-processing-page .dental-table tbody tr:hover {
        background: #fff8f8;
    }

    .request-processing-page .dental-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .request-processing-page .dental-table tfoot tr {
        background: #f6f7f9;
    }

    .request-processing-page .dental-table tfoot th {
        border-top: 1px solid #e6e8ec;
        border-bottom: 0;
        color: #59616d;
        font-size: 0.63rem;
        letter-spacing: 0.04em;
        text-transform: none;
    }

    .request-processing-page .dental-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .request-processing-page .dental-actions .custom-btn {
        min-width: 0;
        margin: 0;
        padding: 7px 9px;
        border-radius: 9px !important;
        font-size: 0.68rem;
        font-weight: 750;
        line-height: 1.3;
        white-space: normal;
        box-shadow: none;
    }

    .request-processing-page .dental-actions .dental-details-button {
        display: inline-grid;
        width: 36px;
        height: 36px;
        flex: 0 0 auto;
        place-items: center;
        padding: 0;
        border-radius: 10px !important;
    }

    .request-processing-page .dental-table .custom-badge-matricule {
        display: inline-flex;
        margin: 0 0 4px;
        padding: 4px 8px;
        border: 1px solid #f0c5c7;
        border-radius: 7px;
        background: #fff2f2;
        color: #a90f16 !important;
        font-size: 0.66rem;
        font-weight: 850;
    }

    @media (max-width: 575.98px) {
        .request-processing-page .dental-heading {
            grid-template-columns: 42px minmax(0, 1fr);
            gap: 10px;
            padding: 12px;
        }

        .request-processing-page .dental-heading__icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            font-size: 1.1rem;
        }

        .request-processing-page .dental-heading h2 {
            font-size: 0.88rem;
        }

        .request-processing-page .dental-status {
            grid-column: 2;
            justify-self: start;
            margin-top: -3px;
        }
    }
</style>
<div class="dental-view">
    <div class="dental-heading">
        <span class="dental-heading__icon" aria-hidden="true"><i class="ti ti-dental"></i></span>
        <div class="dental-heading__copy">
            <span class="dental-heading__eyebrow">Dossiers médicaux</span>
            <h2>Soins dentaires</h2>
            <p>Consultez les demandes et choisissez l’action à effectuer.</p>
        </div>
        <span class="dental-status"><i class="ti ti-clock-hour-4" aria-hidden="true"></i> En attente</span>
    </div>
    <div class="dental-table-wrap">
    <table id="tableau_sd" class="custom-table dental-table">
        <thead>
            <tr>
                <th>Action</th>
                <th>Prestataire</th>
                <th>Assuré</th>
                <th>Téléphone</th>
                <th>Société</th>
                <th>Horodatage</th>
            </tr>
        </thead>
        <tbody>
                @foreach($donnees as $value)
                    <tr>
                        <td>
                            <div class="dental-actions">
                            @if($value->login_traitement_en_cours)
                                <div class="btn-group" id="dropdown-icon-demo">
                                    <button type="button" class="btn btn-dark dropdown-toggle custom-btn" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ti ti-user-check ti-xs me-1"></i>
                                        <strong>{{$all_model->get_field_by_id('user', 'user_first_name', 'user_username', $value->login_traitement_en_cours)}}</strong>
                                        <i style="color: orange;" class="ti ti-arrow-badge-right-filled"></i>
                                        <strong>{{$value->numbon}}</strong>
                                    </button>
                                    @if(session()->get('userdata')['user_profil'] == '7')
                                    <ul class="dropdown-menu">
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a onclick="liberer_demande('dentaire', 'numdemandedent', '{{$value->numbon}}');" href="javascript:void(0);" class="dropdown-item d-flex align-items-center">
                                                <i style="color: red;" class="ti ti-lock-off"></i>
                                                <strong>Libérer la demande de prise en charge</strong>
                                            </a>
                                        </li>
                                    </ul>
                                    @endif
                                </div>
                            @else
                                @if($value->login_marquage)
                                    <button @if($value->login_marquage == session()->get('userdata')['user_name']) onclick="traiter_demande('dentaire', '{{$value->numbon}}');" @endif title="{{$all_model->get_field_by_id('user', 'user_first_name', 'user_username', $value->login_marquage)}} : {{$value->obs_marquage}}" type="button" class="btn btn-warning custom-btn"><i class="ti ti-flag-filled"></i> {{$value->numbon}}</button>
                                @else
                                    <button onclick="traiter_demande('dentaire', '{{$value->numbon}}');" type="button" class="btn btn-success custom-btn"><i class="ti ti-edit-circle ti-xs me-1"></i> {{$value->numbon}}</button>
                                    <button title="Voir les détails de la demande" onclick="appelle_page('details_dentaires', '{{$value->numbon}}');" type="button" class="btn btn-icon rounded-pill btn-info waves-effect dental-details-button"><i class="ti ti-info-circle"></i></button>
                                @endif
                            @endif
                            </div>
                        </td>
                        <td>{{$value->nompresta}}</td>
                        <td><span class="custom-badge-matricule">{{$value->matricule}}</span><br> {{$value->nomassure}}</td>
                        <td>{{$value->telphone_patient}}</td>
                        <td>{{$value->nomcli}}</td>
                        <td>{{date_fr($value->date)}} {{$value->heure}}</td>
                    </tr>
                @endforeach
            </tbody>
        <tfoot>
            <tr>
                <th>Action</th>
                <th>Prestataire</th>
                <th>Assuré</th>
                <th>Téléphone</th>
                <th>Société</th>
                <th>Horodatage</th>
            </tr>
        </tfoot>
    </table>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#tableau_sd').DataTable({
            language: {
                search: 'Rechercher :',
                searchPlaceholder: 'N° demande, assuré ou prestataire',
                emptyTable: 'Aucune demande en attente',
                zeroRecords: 'Aucune prise en charge trouvée',
                paginate: {
                    previous: 'Précédent',
                    next: 'Suivant'
                }
            },
            pageLength: 3,
            lengthChange: false,
            searching: true,
            info: false,
            ordering: false,
            drawCallback: function() {
                var api = this.api();
                $(api.table().container()).find('.dataTables_paginate').toggle(api.page.info().pages > 1);
            }
        });
    });
</script>
