@php use App\Models\All_model; $all_model = new All_model(); @endphp
<style>
    .request-processing-page .analysis-radios-view {
        min-width: 0;
    }

    .request-processing-page .analysis-radios-heading {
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

    .request-processing-page .analysis-radios-heading__icon {
        display: grid;
        width: 48px;
        height: 48px;
        place-items: center;
        border-radius: 13px;
        background: #20232a;
        color: #ffffff;
        font-size: 1.25rem;
    }

    .request-processing-page .analysis-radios-heading__copy {
        min-width: 0;
    }

    .request-processing-page .analysis-radios-heading__eyebrow {
        display: block;
        margin-bottom: 3px;
        color: #d71920;
        font-size: 0.62rem;
        font-weight: 850;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .request-processing-page .analysis-radios-heading h2 {
        margin: 0;
        color: #20232a;
        font-size: 0.96rem;
        font-weight: 850;
        line-height: 1.3;
    }

    .request-processing-page .analysis-radios-heading p {
        margin: 3px 0 0;
        color: #727985;
        font-size: 0.73rem;
        line-height: 1.4;
    }

    .request-processing-page .analysis-radios-status {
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

    .request-processing-page .analysis-radios-status i {
        font-size: 0.85rem;
    }

    .request-processing-page .analysis-radios-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e6e8ec;
        border-radius: 12px;
        background: #ffffff;
    }

    .request-processing-page .analysis-radio-table {
        width: 100%;
        min-width: 1080px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        background: #ffffff;
        font-size: 0.76rem;
    }

    .request-processing-page .analysis-radio-table thead tr {
        background: #20232a;
        color: #ffffff;
    }

    .request-processing-page .analysis-radio-table th,
    .request-processing-page .analysis-radio-table td {
        padding: 12px 11px;
        border-bottom: 1px solid #eceef1;
        text-align: left;
        vertical-align: middle;
    }

    .request-processing-page .analysis-radio-table th {
        color: #ffffff;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .request-processing-page .analysis-radio-table th:first-child,
    .request-processing-page .analysis-radio-table td:first-child {
        width: 245px;
    }

    .request-processing-page .analysis-radio-table tbody tr {
        background: #ffffff;
        transition: background-color 0.15s ease;
    }

    .request-processing-page .analysis-radio-table tbody tr:hover {
        background: #fff8f8;
    }

    .request-processing-page .analysis-radio-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .request-processing-page .analysis-radio-table tfoot tr {
        background: #f6f7f9;
    }

    .request-processing-page .analysis-radio-table tfoot th {
        border-top: 1px solid #e6e8ec;
        border-bottom: 0;
        color: #59616d;
        font-size: 0.63rem;
        letter-spacing: 0.04em;
        text-transform: none;
    }

    .request-processing-page .analysis-radio-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .request-processing-page .analysis-radio-actions .custom-btn {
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

    .request-processing-page .analysis-radio-table .custom-badge-matricule {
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
        .request-processing-page .analysis-radios-heading {
            grid-template-columns: 42px minmax(0, 1fr);
            gap: 10px;
            padding: 12px;
        }

        .request-processing-page .analysis-radios-heading__icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            font-size: 1.1rem;
        }

        .request-processing-page .analysis-radios-heading h2 {
            font-size: 0.88rem;
        }

        .request-processing-page .analysis-radios-status {
            grid-column: 2;
            justify-self: start;
            margin-top: -3px;
        }
    }
</style>
<div class="analysis-radios-view">
    <div class="analysis-radios-heading">
        <span class="analysis-radios-heading__icon" aria-hidden="true"><i class="ti ti-activity-heartbeat"></i></span>
        <div class="analysis-radios-heading__copy">
            <span class="analysis-radios-heading__eyebrow">Dossiers médicaux</span>
            <h2>Analyses et examens d’imagerie</h2>
            <p>Consultez les informations et choisissez l’action à effectuer.</p>
        </div>
        <span class="analysis-radios-status"><i class="ti ti-clock-hour-4" aria-hidden="true"></i> En attente</span>
    </div>
    <div class="analysis-radios-table-wrap">
    <table id="tableau_analyse_radio" class="custom-table analysis-radio-table">
        <thead>
            <tr>
                <th>Action</th>
                <th>Prestataire</th>
                <th>Assuré</th>
                <th>Société</th>
                <th>Motif</th>
                <th>Horodatage</th>
            </tr>
        </thead>
        <tbody>
                @foreach($donnees as $value)
                    <tr>
                        <td class="analysis-radio-action-cell">
                            <div class="analysis-radio-actions">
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
                                            <a onclick="liberer_demande('demandeprischar', 'numdemande', '{{$value->numbon}}');" href="javascript:void(0);" class="dropdown-item d-flex align-items-center">
                                                <i style="color: red;" class="ti ti-lock-off"></i>
                                                <strong>Libérer la demande de prise en charge</strong>
                                            </a>
                                        </li>
                                    </ul>
                                    @endif
                                </div>
                            @else
                                @if($value->login_marquage)
                                    @if(($value->verdict == 0)&&($value->surveillance_examen == 0))
                                        <button onclick="offcanvas_universel('verdict', 'demandeprischar', 'numdemande', '{{$value->numbon}}', '{{$value->matricule}}', '{{addslashes($value->nomassure)}}');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn btn-outline-danger custom-btn"><i class="ti ti-phone-call ti-xs me-1"></i> {{$value->telphone_patient}} | {{$all_model->recherche_adherent_principal($value->numfam)[0]->tel}} : {{$value->numbon}}</button>
                                    @endif
                                    @if(($value->verdict == 0)&&($value->surveillance_examen == 1))
                                        <button title="{{$all_model->get_field_by_id('user', 'user_first_name', 'user_username', $value->login_marquage)}} : {{addslashes($value->obs_marquage)}}" @if($value->login_marquage == session()->get('userdata')['user_name']) onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" @endif type="button" class="btn btn-warning custom-btn"><i class="ti ti-flag-filled"></i> {{$value->numbon}}</button>
                                    @endif
                                    @if($value->verdict != 0)
                                        <button title="{{$all_model->get_field_by_id('user', 'user_first_name', 'user_username', $value->login_marquage)}} : {{addslashes($value->obs_marquage)}}" @if($value->login_marquage == session()->get('userdata')['user_name']) onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" @endif type="button" class="btn btn-warning custom-btn"><i class="ti ti-flag-filled"></i> {{$value->numbon}}</button>
                                    @endif
                                @else
                                    @if(($value->verdict == 0)&&($value->surveillance_examen == 0))
                                        <button onclick="offcanvas_universel('verdict', 'demandeprischar', 'numdemande', '{{$value->numbon}}', '{{$value->matricule}}', '{{addslashes($value->nomassure)}}');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn btn-danger custom-btn"><i class="ti ti-phone-call ti-xs me-1"></i> {{$value->telphone_patient}} | {{$all_model->recherche_adherent_principal($value->numfam)[0]->tel}} : {{$value->numbon}}</button>
                                    @endif
                                    @if(($value->verdict == 0)&&($value->surveillance_examen == 1))
                                        <button onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" type="button" class="btn btn-success custom-btn"><i class="ti ti-edit-circle ti-xs me-1"></i> {{$value->numbon}}</button>
                                    @endif
                                    @if($value->verdict != 0)
                                        <button onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" type="button" class="btn btn-success custom-btn"><i class="ti ti-edit-circle ti-xs me-1"></i> {{$value->numbon}}</button>
                                    @endif
                                @endif
                            @endif
                            <button type="button" class="btn btn-outline-primary custom-btn" onclick="previsualiser_demande('{{$value->numbon}}');" title="Afficher un aperçu sans ouvrir ni réserver la demande">
                                <i class="ti ti-eye me-1" aria-hidden="true"></i> Aperçu
                            </button>
                            </div>
                        </td>
                        <td>{{$value->nompresta}}</td>
                        <td><span class="custom-badge-matricule">{{$value->matricule}}</span><br> {{$value->nomassure}}</td>
                        <td>{{$value->nomcli}}</td>
                        <td>{{$value->motif}}</td>
                        <td>{{date_fr($value->date)}} {{$value->heure}}</td>
                    </tr>
                @endforeach
            </tbody>
		<tfoot>
			<tr>
				<th>Action</th>
				<th>Prestataire</th>
				<th>Assuré</th>
				<th>Société</th>
				<th>Motif</th>
				<th>Horodatage</th>
			</tr>
		</tfoot>
    </table>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#tableau_analyse_radio').DataTable({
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