<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6 mb-4" style="width: 100%;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <span class="text-muted fw-light">
                <a onclick="appelle_page('parametrages_divers')" style="cursor: pointer; color: #2f1c9c;">
                    <strong>Administration</strong>
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-tools'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12" style="width: 100%;">
        <div class="card mb-4" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div class="card-body">
                <div class="mb-2">
                    <span class="badge rounded-pill bg-label-facebook" style="font-size: 11pt;">
                        <center>
                            <strong>Outils de maintenance <i class="ti ti-settings me-2 ti-sm"></i></strong>
                        </center>
                    </span>
                </div>
                <div class="mb-3"></div>

                <!-- Description -->
                <div class="mb-3 row">
                    <div style="border-bottom: 1px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                        <div class="row">
                            <div class="mb-1"></div>
                            <div class="col-12">
                                <div class="alert alert-info d-flex align-items-center" role="alert">
                                    <i class="ti ti-info-circle me-2"></i>
                                    <div>
                                        Cette page permet de vider les caches Laravel et de nettoyer les connexions MySQL bloquantes.
                                        <strong>Attention :</strong> Ces opérations peuvent temporairement ralentir l'application.
                                    </div>
                                </div>
                            </div>
                            <div class="mb-1"></div>
                        </div>
                    </div>
                </div>

                <!-- Opérations de maintenance -->
                <div class="mb-3 row">
                    <div style="border-bottom: 1px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                        <div class="row">
                            <div class="mb-1"></div>
                            <div class="col-md-6">
                                <h6 class="mb-3">
                                    <i class="ti ti-check-circle me-2 text-success"></i>
                                    Nettoyage des caches
                                </h6>
                                <div class="list-group mb-3">
                                    <div class="list-group-item d-flex align-items-center justify-content-between" style="border-left: 4px solid #28c76f;">
                                        <span>
                                            <i class="ti ti-refresh me-2 text-success"></i>Vider les caches de l'application
                                        </span>
                                        <span class="badge bg-label-success">Cache de l'application</span>
                                    </div>
                                    <div class="list-group-item d-flex align-items-center justify-content-between" style="border-left: 4px solid #28c76f;">
                                        <span>
                                            <i class="ti ti-route me-2 text-success"></i>Vider le cache des routes de l'application
                                        </span>
                                        <span class="badge bg-label-success">Cache des routes</span>
                                    </div>
                                    <div class="list-group-item d-flex align-items-center justify-content-between" style="border-left: 4px solid #28c76f;">
                                        <span>
                                            <i class="ti ti-eye-off me-2 text-success"></i>Vider le caches des vues de l'application
                                        </span>
                                        <span class="badge bg-label-success">Cache des vues</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="mb-3">
                                    <i class="ti ti-settings me-2 text-primary"></i>
                                    Optimisation système
                                </h6>
                                <div class="list-group mb-3">
                                    <div class="list-group-item d-flex align-items-center justify-content-between" style="border-left: 4px solid #ea5455;">
                                        <span>
                                            <i class="ti ti-database me-2 text-danger"></i>Tuer le processlist MySQL
                                        </span>
                                        <span class="badge bg-label-danger">Connexions bloquantes</span>
                                    </div>
                                    <div class="list-group-item d-flex align-items-center justify-content-between" style="border-left: 4px solid #ff9f43;">
                                        <span>
                                            <i class="ti ti-refresh me-2 text-warning"></i>Vider le cache de configuration de l'application
                                        </span>
                                        <span class="badge bg-label-warning">Cache de configuration</span>
                                    </div>
                                    <div class="list-group-item d-flex align-items-center justify-content-between" style="border-left: 4px solid #7367f0;">
                                        <span>
                                            <i class="ti ti-package me-2 text-primary"></i>Optimiser l'application
                                        </span>
                                        <span class="badge bg-label-primary">Optimisation complète</span>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-1"></div>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="btn_afficher" id="div_btn_maintenance" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                    <br>
                    <center>
                        <form method="POST" action="{{ route('maintenance.run') }}" class="d-inline" id="maintenanceForm">
                            @csrf
                            <button type="submit" class="btn btn-success waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" id="btnMaintenance">
                                <i class="ti ti-play me-2"></i>Exécuter la maintenance
                            </button>
                        </form>
                        <button onclick="closeMaintenanceModal();" type="button" class="btn btn-youtube waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                            Annuler
                            <i class="ti ti-x me-1"></i>
                        </button>
                    </center>
                    <br>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<script>
    // Gestion du formulaire de maintenance (AJAX + SweetAlert)
    document.getElementById('maintenanceForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnMaintenance');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="ti ti-loader me-2"></i>Exécution en cours...';

        $.ajax({
            url: this.action,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
            success: function(resp) {
                // Close the modal immediately if opened inside the universal modal
                if (document.getElementById('btn_ferme_modal_historique')) {
                    document.getElementById('btn_ferme_modal_historique').click();
                } else if (typeof $ !== 'undefined' && $('#modal_universel_historique').length) {
                    try { $('#modal_universel_historique').modal('hide'); } catch(e) {}
                }

                // Build a compact HTML summary
                let html = '';
                if (resp && Array.isArray(resp.results)) {
                    html += '<div style="max-height:300px;overflow:auto;text-align:left">';
                    resp.results.forEach(function(line){
                        const isOk = line.indexOf('OK') !== -1;
                        const isErr = line.indexOf('ERROR') !== -1;
                        const color = isOk ? '#28c76f' : (isErr ? '#ea5455' : '#7367f0');
                        html += '<div style="border-left:4px solid '+color+';padding:6px 10px;margin:4px 0;">'+$('<div>').text(line).html()+'</div>';
                    });
                    html += '</div>';
                }
                const killed = (resp && typeof resp.killed !== 'undefined') ? resp.killed : 0;

                Swal.fire({
                    icon: 'success',
                    title: 'Maintenance terminée',
                    html: '<div style="text-align:left">Connexions MySQL tuées: <strong>'+killed+'</strong></div>' + html,
                    width: 700,
                    confirmButtonText: 'Fermer'
                });
            },
            error: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                });
            },
            complete: function(){
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });
    });

    function closeMaintenanceModal() {
        if (document.getElementById('btn_ferme_modal_historique')) {
            document.getElementById('btn_ferme_modal_historique').click();
            return;
        }
        if (typeof $ !== 'undefined' && $('#modal_universel_historique').length) {
            try { $('#modal_universel_historique').modal('hide'); } catch(e) {}
        }
    }
</script>


