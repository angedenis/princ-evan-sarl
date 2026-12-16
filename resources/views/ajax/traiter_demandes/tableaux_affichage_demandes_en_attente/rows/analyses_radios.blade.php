@php use App\Models\All_model; $all_model = new All_model(); @endphp
@foreach($donnees as $value)
    <tr>
        <td>
            @if($value->login_traitement_en_cours)
                <div class="btn-group" id="dropdown-icon-demo">
                    <button type="button" class="btn btn-dark dropdown-toggle waves-effect waves-light" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="ti ti-menu-2 ti-xs me-1"></i>
                        <strong>{{$all_model->get_field_by_id('user', 'user_first_name', 'user_username', $value->login_traitement_en_cours)}}</strong>
                        <i style="color: orange;" class="tf-icons ti ti-arrow-right"></i>
                        <strong>{{$value->numbon}}</strong>
                    </button>
                    @if(session()->get('userdata')['user_profil'] == '7')
                    <ul class="dropdown-menu" style="">
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a onclick="liberer_demande('demandeprischar', 'numdemande', '{{$value->numbon}}');" href="javascript:void(0);" class="dropdown-item d-flex align-items-center">
                                <i style="color: red;" class="ti ti-x scaleX-n1-rtl"></i>
                                <strong>Libérer la demande de prise en charge</strong>
                            </a>
                        </li>
                    </ul>
                    @endif
                </div>
            @else
                @if($value->login_marquage)
                    @if(($value->verdict == 0)&&($value->surveillance_examen == 0))<button onclick="offcanvas_universel('verdict', 'demandeprischar', 'numdemande', '{{$value->numbon}}', '{{$value->matricule}}', '{{addslashes($value->nomassure)}}');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" style="width: 100%;" type="button" class="btn rounded-pill btn-outline-danger waves-effect btn-sm"><i class="tf-icons ti ti-phone ti-xs me-1"></i> {{$value->telphone_patient}} | {{$all_model->recherche_adherent_principal($value->numfam)[0]->tel}} : {{$value->numbon}}</button>@endif
                    @if(($value->verdict == 0)&&($value->surveillance_examen == 1))<button title="{{$all_model->get_field_by_id('user', 'user_first_name', 'user_username', $value->login_marquage)}} : {{addslashes($value->obs_marquage)}}" style="width: 100%;" @if($value->login_marquage == session()->get('userdata')['user_name']) onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" @endif type="button" class="btn rounded-pill btn-warning waves-effect btn-sm"><i class="ti ti-flag"></i> {{$value->numbon}}</button>@endif
                    @if($value->verdict != 0)<button title="{{$all_model->get_field_by_id('user', 'user_first_name', 'user_username', $value->login_marquage)}} : {{addslashes($value->obs_marquage)}}" style="width: 100%;" @if($value->login_marquage == session()->get('userdata')['user_name']) onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" @endif type="button" class="btn rounded-pill btn-warning waves-effect btn-sm"><i class="ti ti-flag"></i> {{$value->numbon}}</button>@endif
                @else
                    @if(($value->verdict == 0)&&($value->surveillance_examen == 0))<button onclick="offcanvas_universel('verdict', 'demandeprischar', 'numdemande', '{{$value->numbon}}', '{{$value->matricule}}', '{{addslashes($value->nomassure)}}');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" style="width: 100%;" type="button" class="btn rounded-pill btn-danger waves-effect btn-sm"><i class="tf-icons ti ti-phone ti-xs me-1"></i> {{$value->telphone_patient}} | {{$all_model->recherche_adherent_principal($value->numfam)[0]->tel}} : {{$value->numbon}}</button>@endif
                    @if(($value->verdict == 0)&&($value->surveillance_examen == 1))<button style="width: 100%;" onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" type="button" class="btn rounded-pill btn-success waves-effect btn-sm"><i class="tf-icons ti ti-edit ti-xs me-1"></i> {{$value->numbon}}</button>@endif
                    @if($value->verdict != 0)<button style="width: 100%;" onclick="traiter_demande('analyse_radio', '{{$value->numbon}}');" type="button" class="btn rounded-pill btn-success waves-effect btn-sm"><i class="tf-icons ti ti-edit ti-xs me-1"></i> {{$value->numbon}}</button>@endif
                @endif
        @endif
        </td>
        <td>{{$value->nompresta}}</td>
        <td><span class="badge rounded-pill bg-label-primary"><span style="color: red; font-size: 11pt; font-weight: bold;">{{$value->matricule}}</span></span><br> {{$value->nomassure}}</td>
        <td>{{$value->nomcli}}</td>
        <td>{{$value->motif}}</td>
        <td>{{date_fr($value->date)}} {{$value->heure}}</td>
    </tr>
@endforeach
