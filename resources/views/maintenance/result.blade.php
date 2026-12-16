<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6 mb-4">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <span class="text-muted fw-light">
                <a onclick="appelle_page('maintenance')" style="cursor: pointer; color: #2f1c9c;">
                    <strong>Maintenance système</strong>
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-clipboard-check'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="mb-2">
                    <span class="badge rounded-pill bg-label-facebook" style="font-size: 11pt;">
                        <center>
                            <strong>Résultat de la maintenance <i class="ti ti-check me-2 ti-sm"></i></strong>
                        </center>
                    </span>
                </div>
                <div class="mb-3"></div>

                <!-- Résumé des opérations -->
                <div class="mb-3 row">
                    <div style="border-bottom: 1px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                        <div class="row">
                            <div class="mb-1"></div>
                            <div class="col-12">
                                @if(!empty($results))
                                    <div class="alert alert-success d-flex align-items-center" role="alert">
                                        <i class="ti ti-check-circle me-2"></i>
                                        <div>
                                            <strong>Maintenance terminée !</strong>
                                            @if(isset($killed) && $killed > 0)
                                                {{ $killed }} connexion(s) MySQL ont été nettoyées.
                                            @else
                                                Toutes les opérations de maintenance ont été exécutées.
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                                        <i class="ti ti-alert-triangle me-2"></i>
                                        <div>Aucun résultat de maintenance disponible.</div>
                                    </div>
                                @endif
                            </div>
                            <div class="mb-1"></div>
                        </div>
                    </div>
                </div>

                <!-- Détail des opérations -->
                @if(!empty($results))
                <div class="mb-3 row">
                    <div style="border-bottom: 1px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                        <div class="row">
                            <div class="mb-1"></div>
                            <div class="col-12">
                                <h6 class="mb-3">
                                    <i class="ti ti-list me-2 text-primary"></i>
                                    Détail des opérations
                                </h6>
                                <div class="list-group mb-3">
                                    @foreach($results as $line)
                                        <div class="list-group-item d-flex align-items-center"
                                            style="border-left: 4px solid
                                            @if(str_contains($line, 'OK')) #28c76f
                                            @elseif(str_contains($line, 'ERROR')) #ea5455
                                            @else #7367f0
                                            @endif;">
                                            @if(str_contains($line, 'OK'))
                                                <i class="ti ti-check-circle me-2 text-success"></i>
                                                <span class="text-success">{{ $line }}</span>
                                            @elseif(str_contains($line, 'ERROR'))
                                                <i class="ti ti-x-circle me-2 text-danger"></i>
                                                <span class="text-danger">{{ $line }}</span>
                                            @else
                                                <i class="ti ti-info-circle me-2 text-info"></i>
                                                <span>{{ $line }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mb-1"></div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Boutons d'action -->
                <div class="btn_afficher" id="div_btn_resultat" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                    <br>
                    <center>
                        <button onclick="appelle_page('maintenance')" class="btn btn-secondary waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            <i class="ti ti-arrow-left me-2"></i>Retour à la maintenance
                        </button>
                        <button onclick="appelle_page('accueil')" class="btn btn-primary waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            <i class="ti ti-home me-2"></i>Accueil
                        </button>
                    </center>
                    <br>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>


