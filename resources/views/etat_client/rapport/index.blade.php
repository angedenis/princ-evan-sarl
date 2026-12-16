@extends('layouts.app')

@section('content')
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-1">
                            <i class="ti ti-file-report me-2"></i>
                            Rapport de consommation
                        </h4>
                        <p class="card-subtitle mb-0">
                            Générer un rapport structuré avec des graphiques
                        </p>
                    </div>
                    <div>
                        <button type="button" class="btn btn-primary" id="showModal">
                            <i class="ti ti-settings me-1"></i> Rapport
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-0">
                        <h6 class="alert-heading">
                            <i class="ti ti-info-circle me-2"></i>
                            Ce rapport contiendra :
                        </h6>
                        <ul class="mb-0">
                            <li>Nombre de bénéficiaires par filiation par produit</li>
                            <li>Nombre de bénéficiaires par filiation par produit ayant consommé</li>
                            <li>Cumul des factures reçues</li>
                            <li>État des factures reçues mois/mois</li>
                            <li>État global des consommations par famille par produit</li>
                            <li>État global des consommations par famille par produit en pharmacie</li>
                            <li>État nombre de pathologies des assurés principaux</li>
                            <li>État nombre de pathologies des bénéficiaires</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalParametres" tabindex="-1" aria-labelledby="modalParametresLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 3px solid #e74c3c;">
                <h5 class="modal-title" id="modalParametresLabel">
                    <i class="ti ti-settings me-2"></i>
                    Paramètres du rapport
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="param_client_id" class="form-label"><strong>Client</strong></label>
                    <select class="form-select select-search" id="param_client_id" required style="width: 100%;">
                        <option value="">Sélectionner un client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->numcli }}"
                                @if ($client->numcli === 155) selected @endif>
                                {{ $client->nomcli }}
                                ({{ $client->numcli }})
                            </option>
                        @endforeach
                    </select>
                </div>
                @php
                    $anneeCourante = date('Y');
                    $dateDebut = '2025' . '-01-01';
                    $dateFin   = '2025' . '-12-31';
                @endphp
                <div class="mb-3">
                    <label for="date_debut" class="form-label"><strong>Date de début</strong></label>
                    <input
                        type="date"
                        class="form-control"
                        id="date_debut"
                        name="date_debut"
                        value="{{ $dateDebut }}"
                        required
                    >
                </div>
                <div class="mb-3">
                    <label for="date_fin" class="form-label"><strong>Date de fin</strong></label>
                    <input
                        type="date"
                        class="form-control"
                        id="date_fin"
                        name="date_fin"
                        value="{{ $dateFin }}"
                        required
                    >
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        <strong>Données à inclure dans le rapport</strong>
                    </label>

                    <div id="param_api_tasks" class="row">
                        <!-- Checkbox générées en JS -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Annuler
                </button>

                <button type="button" id="btnVoirRapport" class="btn btn-primary">
                    <i class="ti ti-eye me-1"></i> Voir le rapport
                </button>

                <button type="button" id="btnImprimerRapport" class="btn btn-success">
                    <i class="ti ti-printer me-1"></i> Imprimer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Select2 CDN CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 Bootstrap 5 Theme -->
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    /* Z-index pour Select2 dans le modal */
    .select2-container {
        z-index: 1060 !important;
    }

    .select2-dropdown {
        z-index: 1060 !important;
    }

    /* Assurer que le dropdown s'affiche correctement */
    .modal {
        overflow-y: auto;
    }

    .modal-body {
        overflow-y: auto;
    }
</style>

@endsection

<!-- jQuery depuis CDN -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Select2 CDN JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Plotly -->
<script src="https://cdn.plot.ly/plotly-3.1.0.min.js"></script>
<!-- Chart.js v4 -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<!-- QR Code -->
<script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>
<!-- Axios -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<!-- jsPDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<!-- jsPDF AutoTable -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<script>
$(document).ready(function() {
    // Initialiser Select2 avec recherche
    function initSelect2() {
        // Détruire l'instance existante si elle existe
        if ($('#param_client_id').hasClass('select2-hidden-accessible')) {
            $('#param_client_id').select2('destroy');
        }

        $('#param_client_id').select2({
            theme: "bootstrap-5",
            placeholder: "Sélectionner un client",
            allowClear: true,
            width: '100%',
            dropdownParent: $('#modalParametres').length ? $('#modalParametres') : $('body'),
            language: {
                searching: function() {
                    return 'Recherche en cours...';
                },
                noResults: function() {
                    return 'Aucun résultat';
                }
            }
        });
    }

    // Initialiser au chargement
    initSelect2();

    // Quand le modal s'ouvre
    $('#modalParametres').on('shown.bs.modal', function() {
        // Détruire et réinitialiser Select2
        if ($('#param_client_id').hasClass('select2-hidden-accessible')) {
            $('#param_client_id').select2('destroy');
        }

        $('#param_client_id').select2({
            theme: "bootstrap-5",
            placeholder: "Sélectionner un client",
            allowClear: true,
            width: '100%',
            dropdownParent: $('#modalParametres'),
            language: {
                searching: function() {
                    return 'Recherche en cours...';
                },
                noResults: function() {
                    return 'Aucun résultat';
                }
            }
        });

        // Focus sur le select pour une meilleure UX
        $('#param_client_id').select2('open');
    });

    // Quand le modal se ferme
    $('#modalParametres').on('hide.bs.modal', function() {
        // Détruire Select2
        if ($('#param_client_id').hasClass('select2-hidden-accessible')) {
            $('#param_client_id').select2('destroy');
        }
    });

    // Quand le modal est complètement fermé
    $('#modalParametres').on('hidden.bs.modal', function() {
        // Supprimer tous les backdrops résiduels
        $('.modal-backdrop').remove();

        // Supprimer la classe modal-open du body
        $('body').removeClass('modal-open');

        // Rétablir le scroll
        $('body').css('overflow', 'auto');
        $('body').css('padding-right', '0');

        // S'assurer que la page est cliquable
        $('body').css('pointer-events', 'auto');
    });

    // Bouton pour afficher le modal
    $('#showModal').click(function() {
        var modal = new bootstrap.Modal(document.getElementById('modalParametres'));
        modal.show();
    });

    // Empêcher le modal de se fermer quand on interagit avec Select2
    $(document).on('select2:open', function() {
        try {
            document.querySelector('.select2-search__field').focus();
        } catch(e) {}
    });
});
</script>

<script src="{{asset('pdf/rapport_script.js')}}"></script>
<script src="{{asset('pdf/rapport_etat.js')}}"></script>
