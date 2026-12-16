<?php
    use App\Models\All_model; $all_model = new All_model();
?>

@if($form == 'gestion_salles_archives')
        @php $salles = $all_model->get_table('archive_sallearchiv'); @endphp
        <style>
            body {
                background: linear-gradient(120deg, #f8fbff 80%, #e3f0fa 100%);
            }
            .modern-card-archivage {
                border: none;
                border-radius: 20px;
                background: #fff;
                box-shadow: 0 6px 32px 0 rgba(88,184,229,0.13), 0 2px 12px 0 rgba(40,40,40,0.08);
                padding: 2.2rem 2.2rem 1.5rem 2.2rem;
                margin-bottom: 2.2rem;
                transition: box-shadow 0.2s, transform 0.2s;
            }
            .modern-card-archivage:hover {
                box-shadow: 0 12px 40px 0 rgba(88,184,229,0.18), 0 4px 16px 0 rgba(40,40,40,0.12);
                transform: translateY(-2px) scale(1.01);
            }
            .modern-label-archivage {
                font-size: 1.12rem;
                font-weight: 600;
                color: #2f1c9c;
                margin-bottom: 0.2rem;
                letter-spacing: 0.01em;
            }
            .modern-badge-archivage {
                display: block;
                width: 100%;
                background: linear-gradient(90deg, #58b8e5 60%, #4ed19c 100%);
                color: #fff;
                font-size: 1.18rem;
                font-weight: 800;
                border-radius: 22px;
                padding: 0.9rem 0;
                margin-bottom: 1.5rem;
                text-align: center;
                box-shadow: 0 4px 16px 0 rgba(88,184,229,0.13);
                letter-spacing: 0.04em;
                text-shadow: 0 2px 8px rgba(88,184,229,0.10);
            }
            .modern-badge-archivage-danger {
                background: linear-gradient(90deg, #e55a58 60%, #e5b858 100%) !important;
            }
            .modern-badge-archivage-warning {
                background: linear-gradient(90deg, #e5b858 60%, #e58e58 100%) !important;
            }
            .modern-btn-row-archivage {
                display: flex;
                gap: 1.2rem;
                justify-content: flex-end;
                margin-top: 0.5rem;
                margin-bottom: 0.5rem;
            }
            .modern-btn-archivage {
                min-width: 140px;
                font-size: 1.08rem;
                font-weight: 700;
                border-radius: 10px;
                box-shadow: 0 2px 8px 0 rgba(88,184,229,0.13);
                padding: 0.7rem 1.2rem;
                transition: background 0.18s, color 0.18s, transform 0.15s;
                border: none;
                outline: none;
            }
            .modern-btn-archivage-info {
                background: linear-gradient(90deg, #58b8e5 60%, #4ed19c 100%);
                color: #fff;
            }
            .modern-btn-archivage-info:hover, .modern-btn-archivage-info:focus {
                background: linear-gradient(90deg, #4ed19c 60%, #58b8e5 100%);
                color: #fff;
                transform: scale(1.04);
            }
            .modern-btn-archivage-danger {
                background: linear-gradient(90deg, #e55a58 60%, #e5b858 100%);
                color: #fff;
            }
            .modern-btn-archivage-danger:hover, .modern-btn-archivage-danger:focus {
                background: linear-gradient(90deg, #e5b858 60%, #e55a58 100%);
                color: #fff;
                transform: scale(1.04);
            }
            .modern-btn-archivage-warning {
                background: linear-gradient(90deg, #e5b858 60%, #e58e58 100%);
                color: #fff;
            }
            .modern-btn-archivage-warning:hover, .modern-btn-archivage-warning:focus {
                background: linear-gradient(90deg, #e58e58 60%, #e5b858 100%);
                color: #fff;
                transform: scale(1.04);
            }
            /* Tableaux modernisés */
            .table-striped > tbody > tr:nth-of-type(odd) {
                background-color: #f6fafd;
            }
            .table-hover > tbody > tr:hover {
                background-color: #e3f0fa !important;
                transition: background 0.18s;
            }
            .table thead th {
                background: #f0f6fc;
                color: #2f1c9c;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                border-bottom: 2px solid #58b8e5;
                font-size: 1.04rem;
            }
            .table td, .table th {
                vertical-align: middle;
                font-size: 1.01rem;
            }
            .btn-primary, .btn-info {
                border-radius: 8px !important;
                font-weight: 600;
                box-shadow: 0 2px 8px 0 rgba(88,184,229,0.10);
                border: none;
                background: linear-gradient(90deg, #58b8e5 60%, #4ed19c 100%);
                color: #fff;
                transition: background 0.18s, color 0.18s, transform 0.15s;
            }
            .btn-primary:hover, .btn-info:hover, .btn-primary:focus, .btn-info:focus {
                background: linear-gradient(90deg, #4ed19c 60%, #58b8e5 100%);
                color: #fff;
                transform: scale(1.04);
            }
            /* Responsive */
            @media (max-width: 900px) {
                .modern-card-archivage { padding: 1.2rem 0.5rem; }
                .modern-btn-archivage { min-width: 100px; font-size: 0.98rem; }
                .modern-badge-archivage { font-size: 1rem; padding: 0.6rem 0; }
                .table thead th { font-size: 0.98rem; }
            }
        </style>
        <div id="main-content">
        <div class="col-12">
            <span class="modern-badge-archivage">Gestion des salles</span>
            <div class="modern-card-archivage">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="libelle" class="modern-label-archivage">Libellé *</label>
                        <input class="form-control" type="text" id="libelle" placeholder="Saisir le libellé de la salle" autocomplete="off">
                    </div>
                    <div class="col-md-5">
                        <label for="localisation" class="modern-label-archivage">Localisation *</label>
                        <input class="form-control" type="text" id="localisation" placeholder="Saisir la localisation de la salle" autocomplete="off">
                    </div>
                    <div id="btn_param_archive" class="col-md-2">
                        <div class="modern-btn-row-archivage">
                            <button id="btn_add_update_salle" onclick="enregistre_parametre_archive('{{$form}}');" type="submit" class="modern-btn-archivage modern-btn-archivage-info waves-effect waves-light">
                                Ajouter <i class='menu-icon tf-icons ti ti-plus'></i>
                            </button>
                        </div>
                    </div>
                    <input type="hidden" id="id_salle" value="">
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="modern-card-archivage">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Libellé</th>
                                <th>Localisation</th>
                                <th style="width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($salles as $s)
                                <tr>
                                    <td>{{$s->numsal}}</td>
                                    <td>{{$s->nomsal}}</td>
                                    <td>{{$s->lieu}}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary" onclick="editSalle({{$s->numsal}}, '{{$s->nomsal}}', '{{$s->lieu}}');">
                                            Modifier
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
@endif

@if($form == 'gestion_epi')
    @php
        $salles = $all_model->get_table('archive_sallearchiv');
        $liste_epis = $all_model->infos_archives_epi();
    @endphp
    <div class="col-12">
        <span class="modern-badge-archivage">Gestion des épis</span>
        <div class="modern-card-archivage">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="libelle" class="modern-label-archivage">Libellé *</label>
                    <input class="form-control" type="text" id="libelle" placeholder="Saisir le libellé de l'épi" autocomplete="off">
                </div>
                <div class="col-md-5">
                    <label for="salle" class="modern-label-archivage">Salle *</label>
                    <select id="salle" name="salle" class="select2 form-select form-select-lg">
                        <option value="0">Sélectionnez</option>
                        @foreach($salles as $value)
                            <option value="{{$value->numsal}}">{{$value->nomsal}} | {{$value->lieu}}</option>
                        @endforeach
                    </select>
                </div>
                <div id="btn_param_archive" class="col-md-2">
                    <div class="modern-btn-row-archivage">
                        <button id="btn_add_update_epi" onclick="enregistre_parametre_archive('{{$form}}');" type="submit" class="modern-btn-archivage modern-btn-archivage-info waves-effect waves-light">
                            Ajouter <i class='menu-icon tf-icons ti ti-plus'></i>
                        </button>
                    </div>
                </div>
                <input type="hidden" id="id_epi" value="">
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-archivage">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Libellé</th>
                            <th>Salle</th>
                            <th style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($liste_epis as $e)
                            <tr>
                                <td>{{$e->id}}</td>
                                <td>{{$e->libelle}}</td>
                                <td>{{$e->nomsal}}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary" onclick="editEpi({{$e->id}}, '{{$e->libelle}}', {{$e->salle}});">Modifier</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

@if($form == 'gestion_travees')
    @php
        $epis = $all_model->infos_archives_epi();
        $liste_travees = $all_model->infos_archive_travees();
    @endphp
    <div class="col-12">
        <span class="badge rounded-pill bg-label-info" style="font-size: 11pt;">
            <center>
                <strong>Gestion des travées</strong>
            </center>
        </span>
        <br>
        <br>
        <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div style="margin-bottom: 5px;" class="col-md-5">
                            <label for="libelle" style="font-size: 12pt;" class="form-label"><strong>Libellé * :</strong></label>
                            <input class="form-control" type="text" id="libelle" placeholder="Saisir le libellé de la travée" autocomplete="off">
                        </div>
                        <div style="margin-bottom: 5px;" class="col-md-5">
                            <label for="epi" style="font-size: 12pt;" class="form-label"><strong>Epi * :</strong></label>
                            <select id="epi" name="epi" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez</option>
                                @foreach($epis as $value)
                                    <option value="{{$value->id}}">{{$value->libelle}} | SALLE {{$value->nomsal}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="btn_param_archive" style="margin-bottom: 5px;" class="col-md-2">
                            <center>
                                <br>
                                <button id="btn_add_update_travee" onclick="enregistre_parametre_archive('{{$form}}');" style="width: 100%; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="submit" class="btn btn-info waves-effect waves-light">
                                    Ajouter <i class='menu-icon tf-icons ti ti-plus'></i>
                                </button>
                            </center>
                        </div>
                        <input type="hidden" id="id_travee" value="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Libellé</th>
                                <th>Epi</th>
                                <th>Salle</th>
                                <th style="width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($liste_travees as $t)
                                <tr>
                                    <td>{{$t->id}}</td>
                                    <td>{{$t->libelle}}</td>
                                    <td>{{$t->epi}}</td>
                                    <td>{{$t->salle}}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary" onclick="editTravee({{$t->id}}, '{{$t->libelle}}', {{$t->epi_id}});">Modifier</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif

@if($form == 'gestion_casiers')
    @php
        $travees = $all_model->infos_archive_travees();
        $liste_casiers = $all_model->infos_archive_casier();
    @endphp
    <div class="col-12">
        <span class="badge rounded-pill bg-label-info" style="font-size: 11pt;">
            <center>
                <strong>Gestion des casiers</strong>
            </center>
        </span>
        <br>
        <br>
        <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div style="margin-bottom: 5px;" class="col-md-5">
                            <label for="libelle" style="font-size: 12pt;" class="form-label"><strong>Libellé * :</strong></label>
                            <input class="form-control" type="text" id="libelle" placeholder="Saisir le libellé du casier" autocomplete="off">
                        </div>
                        <div style="margin-bottom: 5px;" class="col-md-5">
                            <label for="travee" style="font-size: 12pt;" class="form-label"><strong>Travée * :</strong></label>
                            <select id="travee" name="travee" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez</option>
                                @foreach($travees as $value)
                                    <option value="{{$value->id}}">{{$value->libelle}} | {{$value->epi}} | SALLE {{$value->salle}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="btn_param_archive" style="margin-bottom: 5px;" class="col-md-2">
                            <center>
                                <br>
                                <button id="btn_add_update_casier" onclick="enregistre_parametre_archive('{{$form}}');" style="width: 100%; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="submit" class="btn btn-info waves-effect waves-light">
                                    Ajouter <i class='menu-icon tf-icons ti ti-plus'></i>
                                </button>
                            </center>
                        </div>
                        <input type="hidden" id="id_casier" value="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Libellé</th>
                                <th>Travée</th>
                                <th>Epi</th>
                                <th>Salle</th>
                                <th style="width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($liste_casiers as $c)
                                <tr>
                                    <td>{{$c->id}}</td>
                                    <td>{{$c->libelle}}</td>
                                    <td>{{$c->travees}}</td>
                                    <td>{{$c->epi}}</td>
                                    <td>{{$c->salle}}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary" onclick="editCasier({{$c->id}}, '{{$c->libelle}}', {{$c->travee_id}});">Modifier</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif

@if($form == 'gestion_rayons')
    @php
        $casiers = $all_model->infos_archive_casier();
        $liste_rayons = $all_model->get_table('archive_rayon');
    @endphp
    <div class="col-12">
        <span class="badge rounded-pill bg-label-info" style="font-size: 11pt;">
            <center>
                <strong>Gestion des rayons</strong>
            </center>
        </span>
        <br>
        <br>
        <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div style="margin-bottom: 5px;" class="col-md-5">
                            <label for="libelle" style="font-size: 12pt;" class="form-label"><strong>Libellé * :</strong></label>
                            <input class="form-control" type="text" id="libelle" placeholder="Saisir le libellé du rayon" autocomplete="off">
                        </div>
                        <div style="margin-bottom: 5px;" class="col-md-5">
                            <label for="casier" style="font-size: 12pt;" class="form-label"><strong>Casier * :</strong></label>
                            <select id="casier" name="casier" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez</option>
                                @foreach($casiers as $value)
                                    <option value="{{$value->id}}">{{$value->libelle}} | {{$value->travees}} | {{$value->epi}} | SALLE {{$value->salle}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="btn_param_archive" style="margin-bottom: 5px;" class="col-md-2">
                            <center>
                                <br>
                                <button id="btn_add_update_rayon" onclick="enregistre_parametre_archive('{{$form}}');" style="width: 100%; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="submit" class="btn btn-info waves-effect waves-light">
                                    Ajouter <i class='menu-icon tf-icons ti ti-plus'></i>
                                </button>
                            </center>
                        </div>
                        <input type="hidden" id="id_rayon" value="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Libellé</th>
                                <th>Casier</th>
                                <th style="width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($liste_rayons as $r)
                                <tr>
                                    <td>{{$r->id}}</td>
                                    <td>{{$r->libelle}}</td>
                                    <td>{{$r->casier}}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary" onclick="editRayon({{$r->id}}, '{{$r->libelle}}', {{$r->casier}});">Modifier</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif

@if($form == 'recherche')
    <div class="col-12">
        <span class="modern-badge-archivage">
            <strong>Rechercher de l'emplacement de documents archivés</strong>
        </span>
        <div class="modern-card-archivage">
            <form class="form-horizontal" method="post" autocomplete="off">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="numcheq_recherche" class="modern-label-archivage">Numéro de chèque <span class="text-danger">*</span></label>
                        <input class="form-control" type="text" id="numcheq_recherche" placeholder="Numéro de chèque" autocomplete="off">
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12 d-flex flex-column align-items-center justify-content-center">
                        <div class="divider divider-vertical divider-dashed my-0 py-0" style="height: 38px;">
                            <div class="divider-text">
                                <strong>OU</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="date_remise_recherche" class="modern-label-archivage">Date de remise <span class="text-danger">*</span></label>
                        <input class="form-control" type="date" id="date_remise_recherche" placeholder="Date de remise" max="{{dateheure(3)}}" autocomplete="off">
                    </div>
                    <div id="btn_param_archive" class="col-md-2 d-grid">
                        <button onclick="enregistre_parametre_archive('{{$form}}');" type="button" class="modern-btn-archivage modern-btn-archivage-warning waves-effect waves-light">
                            Rechercher <i class="ti ti-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif

@if($form == 'creation_agence_optique')
@php
    $opticiens = $all_model->get_table_where('presta', 'actif', 1);
    $commune = $all_model->get_table('commune');
@endphp
    <div class="col-12" style="height: 450px;">
        <style>
            .modern-badge-agence {
                display: block;
                width: 100%;
                background: linear-gradient(90deg, #58b8e5 60%, #4ed19c 100%);
                color: #fff;
                font-size: 1.13rem;
                font-weight: 700;
                border-radius: 18px;
                padding: 0.7rem 0;
                margin-bottom: 1.2rem;
                text-align: center;
                box-shadow: 0 2px 8px 0 rgba(88,184,229,0.13);
                letter-spacing: 0.5px;
            }
            .modern-btn-agence {
                background: linear-gradient(90deg, #58b8e5 60%, #4ed19c 100%);
                color: #fff;
                font-weight: 600;
                border-radius: 8px;
                padding: 0.7rem 1.2rem;
                border: none;
                box-shadow: 0 2px 8px 0 rgba(88,184,229,0.13);
                transition: background 0.18s, color 0.18s;
            }
            .modern-btn-agence:hover, .modern-btn-agence:focus {
                background: linear-gradient(90deg, #4ed19c 60%, #58b8e5 100%);
                color: #fff;
            }
            .modern-btn-agence-list {
                background: linear-gradient(90deg, #e5b858 60%, #e58e58 100%);
                color: #fff;
                font-weight: 600;
                border-radius: 8px;
                padding: 0.7rem 1.2rem;
                border: none;
                box-shadow: 0 2px 8px 0 rgba(229,184,88,0.13);
                transition: background 0.18s, color 0.18s;
            }
            .modern-btn-agence-list:hover, .modern-btn-agence-list:focus {
                background: linear-gradient(90deg, #e58e58 60%, #e5b858 100%);
                color: #fff;
            }
            @media (max-width: 900px) {
                .modern-badge-agence { font-size: 1rem; padding: 0.5rem 0; }
                .modern-btn-agence, .modern-btn-agence-list { font-size: 0.98rem; padding: 0.6rem 0.8rem; }
            }
        </style>
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
            <span class="modern-badge-agence mb-0">Créer une nouvelle agence pour un opticien</span>
            <button onclick="liste_des_agences();" type="button" class="modern-btn-agence-list ms-auto mb-2 mb-md-0">
                <i class='menu-icon tf-icons ti ti-list'></i> Liste des agences
            </button>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <form onsubmit="event.preventDefault(); enregistre_parametre_archive('{{$form}}');">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label for="opticien" class="modern-label-archivage"><strong>Opticien *</strong></label>
                            <select id="opticien" name="opticien" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez</option>
                                @foreach($opticiens as $value)
                                    <option value="{{$value->codpresta}}">{{$value->nompresta}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="commune" class="modern-label-archivage"><strong>Commune *</strong></label>
                            <select id="commune" name="commune" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez</option>
                                @foreach($commune as $value)
                                    <option value="{{$value->idcommune}}">{{$value->nomcommune}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="quartier" class="modern-label-archivage"><strong>Quartier *</strong></label>
                            <div class="input-group">
                                <input class="form-control" type="text" id="quartier" placeholder="Quartier" autocomplete="off">
                                <button onclick="enregistre_parametre_archive('{{$form}}');" type="submit" class="modern-btn-agence waves-effect ms-2">
                                    Créer l'agence <i class='menu-icon tf-icons ti ti-plus'></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@if($form == 'annuler_duplicata')
    <div class="col-12">
        <span class="modern-badge-archivage modern-badge-archivage-danger">
            <i class='menu-icon tf-icons ti ti-alert-circle'></i> Annuler un duplicata
        </span>
        <div class="modern-card-archivage">
            <div class="row g-3 align-items-end">
                <style>
                    .modern-btn-archivage-input {
                        display: inline-flex;
                        align-items: center;
                        gap: 0.4rem;
                        height: 100%;
                        border-top-left-radius: 0;
                        border-bottom-left-radius: 0;
                        padding: 0 1rem;
                        box-shadow: 0 2px 8px 0 rgba(229,90,88,0.13);
                        white-space: nowrap;
                        background: #ff3c3c !important;
                        color: #fff !important;
                        border: none;
                        transition: background 0.18s, color 0.18s;
                    }
                    .modern-btn-archivage-input:hover, .modern-btn-archivage-input:focus {
                        background: linear-gradient(90deg, #ffb347 60%, #ff3c3c 100%) !important;
                        color: #fff !important;
                    }
                    @media (max-width: 900px) {
                        .modern-btn-archivage-input { padding: 0 0.8rem; gap: 0.3rem; }
                    }
                    .input-group .input-group-text.bg-transparent { background: transparent; }
                </style>
                <div class="col-md-9">
                    {{-- <label for="ancien_matricule" class="modern-label-archivage">Ancien matricule *</label> --}}
                    <div class="input-group">
                        <span class="input-group-text"><i class="ti ti-id"></i></span>
                        <input class="form-control" type="text" id="ancien_matricule" placeholder="Ex: ABC12345" autocomplete="off" aria-describedby="help_ancien_matricule" maxlength="20">
                        <span id="btn_param_archive" class="input-group-text bg-transparent p-0 border-0">
                            <button id="btn_annuler_duplicata" onclick="enregistre_parametre_archive('{{$form}}');" type="button" class="btn modern-btn-archivage-input waves-effect" disabled>
                                Annuler le duplicata <i class='menu-icon tf-icons ti ti-x'></i>
                            </button>
                        </span>
                    </div>
                    <small id="help_ancien_matricule" class="form-text text-muted">Saisissez l'ancien matricule à annuler.</small>
                </div>
            </div>
        </div>
    </div>
@endif
<div id="retour_param_archive"></div>
</div> <!-- /#main-content -->
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
// Effet flou sur le fond lors de l'ouverture d'une modal Bootstrap
document.addEventListener('DOMContentLoaded', function() {
    function toggleBlur(show) {
        const mainContent = document.getElementById('main-content');
        if (mainContent) {
            if (show) {
                mainContent.classList.add('modal-blur-bg');
            } else {
                mainContent.classList.remove('modal-blur-bg');
            }
        }
    }
    $(document).on('show.bs.modal', function() { toggleBlur(true); });
    $(document).on('hidden.bs.modal', function() { toggleBlur(false); });
});
</script>
<style>
.modal-blur-bg {
    filter: blur(5px) grayscale(10%);
    transition: filter 0.2s;
}
.modal-backdrop.show { opacity: 0.25 !important; }
</style>
<input type="hidden" id="action_enregistre_parametre_archive" value="{{('enregistre_parametre_archive')}}">
<input type="hidden" id="action_liste_des_agences_un_opticien" value="{{('liste_des_agences_un_opticien')}}">
<input type="hidden" id="action_liste_des_agences_tous_opticiens" value="{{('liste_des_agences_tous_opticiens')}}">

<script>
    $("#btn_loading").hide();
    function enregistre_parametre_archive(form)
    {
        var formData = new FormData();

        if(form == 'gestion_salles_archives')
        {
            formData.append('form', form);
            formData.append('libelle', $("#libelle").val());
            formData.append('localisation', $("#localisation").val());
            if($("#id_salle").val() !== ''){
                formData.append('id_salle', $("#id_salle").val());
            }
        }

        if(form == 'gestion_epi')
        {
            formData.append('form', form);
            formData.append('libelle', $("#libelle").val());
            formData.append('salle', $("#salle").val());
            if($("#id_epi").val() !== ''){
                formData.append('id_epi', $("#id_epi").val());
            }
        }

        if(form == 'gestion_travees')
        {
            formData.append('form', form);
            formData.append('libelle', $("#libelle").val());
            formData.append('epi', $("#epi").val());
            if($("#id_travee").val() !== ''){
                formData.append('id_travee', $("#id_travee").val());
            }
        }

        if(form == 'gestion_casiers')
        {
            formData.append('form', form);
            formData.append('libelle', $("#libelle").val());
            formData.append('travee', $("#travee").val());
            if($("#id_casier").val() !== ''){
                formData.append('id_casier', $("#id_casier").val());
            }
        }

        if(form == 'gestion_rayons')
        {
            formData.append('form', form);
            formData.append('libelle', $("#libelle").val());
            formData.append('casier', $("#casier").val());
            if($("#id_rayon").val() !== ''){
                formData.append('id_rayon', $("#id_rayon").val());
            }
        }

        if(form == 'recherche')
        {
            formData.append('form', form);
            formData.append('numcheq_recherche', $("#numcheq_recherche").val());
            formData.append('date_remise_recherche', $("#date_remise_recherche").val());
        }

        if(form == 'creation_agence_optique')
        {
            formData.append('form', form);
            formData.append('opticien', $("#opticien").val());
            formData.append('commune', $("#commune").val());
            formData.append('quartier', $("#quartier").val());
        }

        if(form == 'annuler_duplicata')
        {
            formData.append('form', form);
            formData.append('ancien_matricule', $("#ancien_matricule").val());
        }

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

        $("#btn_param_archive").hide(80);
        $("#retour_param_archive").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
        url: $("#action_enregistre_parametre_archive").val(),
        data: formData,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
                $("#retour_param_archive").html(response);
                $("#btn_param_archive").show(80);

                if($("#status").val() == 'erreur')
                {
                    $("#retour_param_archive").html('<span style="color: red;">' + $("#message").val() + '</span>');
                    return;
                }

                if(form != 'recherche')
                {
                    if(typeof $("#btn_ferme_modal_historique")[0] !== 'undefined'){
                        $("#btn_ferme_modal_historique")[0].click();
                    }
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
                    })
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

    // Validation et ergonomie pour "Annuler un duplicata"
    $(document).ready(function(){
        const $mat = $('#ancien_matricule');
        const $btn = $('#btn_annuler_duplicata');
        function toggleBtn(){
            const val = ($mat.val()||'').trim();
            $btn.prop('disabled', val.length === 0);
        }
        $mat.on('input', toggleBtn);
        $mat.on('keypress', function(e){
            if(e.key === 'Enter'){
                e.preventDefault();
                if(!$btn.prop('disabled')){ $btn.click(); }
            }
        });
        toggleBtn();
    });

    function editSalle(id, libelle, localisation)
    {
        $("#id_salle").val(id);
        $("#libelle").val(libelle);
        $("#localisation").val(localisation);
        $("#btn_add_update_salle").html("Mettre à jour <i class='menu-icon tf-icons ti ti-check'></i>");
    }

    function editEpi(id, libelle, salle)
    {
        $("#id_epi").val(id);
        $("#libelle").val(libelle);
        $("#salle").val(salle).trigger('change');
        $("#btn_add_update_epi").html("Mettre à jour <i class='menu-icon tf-icons ti ti-check'></i>");
    }

    function editTravee(id, libelle, epi)
    {
        $("#id_travee").val(id);
        $("#libelle").val(libelle);
        $("#epi").val(epi).trigger('change');
        $("#btn_add_update_travee").html("Mettre à jour <i class='menu-icon tf-icons ti ti-check'></i>");
    }

    function editCasier(id, libelle, travee)
    {
        $("#id_casier").val(id);
        $("#libelle").val(libelle);
        $("#travee").val(travee).trigger('change');
        $("#btn_add_update_casier").html("Mettre à jour <i class='menu-icon tf-icons ti ti-check'></i>");
    }

    function editRayon(id, libelle, casier)
    {
        $("#id_rayon").val(id);
        $("#libelle").val(libelle);
        $("#casier").val(casier).trigger('change');
        $("#btn_add_update_rayon").html("Mettre à jour <i class='menu-icon tf-icons ti ti-check'></i>");
    }

    function liste_des_agences()
    {
        var opticien = $('#opticien').val();
        var action_liste_des_agences_un_opticien = $('#action_liste_des_agences_un_opticien').val();
        var action_liste_des_agences_tous_opticiens = $('#action_liste_des_agences_tous_opticiens').val();

        if(opticien == '0')
        {
            window.open(action_liste_des_agences_tous_opticiens, "_blank");
        }else
        {
            window.open(action_liste_des_agences_un_opticien + '/' + opticien, "_blank");
        }
    }
</script>
