<!-- Toast de succès Bootstrap (global, à placer une seule fois dans la page principale) -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="toastSucces" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastSuccesMessage">
                Succès !
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<script>
function afficherToastSucces(message) {
    $('#toastSuccesMessage').text(message);
    var toast = new bootstrap.Toast(document.getElementById('toastSucces'));
    toast.show();
}
</script>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8 mx-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white px-2 py-2 rounded shadow-sm">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">Accueil</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('emprunter_document')" style="cursor: pointer; font-weight: bold;">Emprunt de document</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="menu-icon tf-icons ti ti-list"></i> {{@$bandeau}}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tableau" class="table table-striped table-hover align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 110px;">Actions</th>
                                    <th>Référence</th>
                                    <th>Type document</th>
                                    <th>Nom & Prénoms</th>
                                    <th>Date emprunt</th>
                                    <th>Délai</th>
                                    <th>Date retour</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($documents_empruntes as $value)
                                <tr>
                                    <td>
                                        <button onclick="ouvre_modification_emprunt('{{$value->idemprunt}}')" title="Modifier cet emprunt" type="button" class="btn btn-sm btn-outline-primary rounded-circle me-1">
                                            <i class="ti ti-edit"></i>
                                        </button>
                                        <button onclick="supprime_la_ligne('emprunt_doc', 'idemprunt', '{{$value->idemprunt}}', 'liste_emprunt_document');" title="Voulez-vous supprimer cette ligne ?" type="button" class="btn btn-sm btn-outline-danger rounded-circle">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2">{{$value->iddocdemande}}</span></td>
                                    <td>{{$value->type_doc_emp}}</td>
                                    <td>{{$value->agentdemandeur}}</td>
                                    <td>{{date_fr($value->date_emprunt)}}</td>
                                    <td>{{$value->delai_emprunt}}</td>
                                    <td>{{date_fr($value->date_retour_prevu)}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .breadcrumb {
        background: #f8f9fa;
        font-size: 1.1rem;
    }
    .card {
        border-radius: 10px;
    }
    .table thead th {
        background: #eaf6fb;
        color: #222;
        font-weight: 600;
        border-top: none;
        border-bottom: 2px solid #5bccf6;
    }
    .table-bordered th, .table-bordered td {
        border: 1px solid #5bccf6 !important;
        vertical-align: middle;
    }
    .table-hover tbody tr:hover {
        background: #f1f8ff;
    }
    .badge.bg-primary.bg-opacity-10 {
        background: #eaf6fb !important;
        color: #3bb3d6 !important;
        font-size: 1.08rem;
        border-radius: 8px;
    }
    .btn-outline-primary {
        border-color: #5bccf6;
        color: #3bb3d6;
        background: #fff;
        font-weight: 600;
        transition: background 0.2s, color 0.2s;
    }
    .btn-outline-primary:hover, .btn-outline-primary:focus {
        background: #5bccf6;
        color: #fff;
    }
    .btn-outline-danger {
        border-color: #e55a58;
        color: #e55a58;
        background: #fff;
        font-weight: 600;
        transition: background 0.2s, color 0.2s;
    }
    .btn-outline-danger:hover, .btn-outline-danger:focus {
        background: #e55a58;
        color: #fff;
    }
    @media (max-width: 991.98px) {
        .card { margin-bottom: 1.5rem; }
        .table-responsive { font-size: 0.97rem; }
        .btn { font-size: 1rem; }
    }
</style>
<!-- Toast de succès Bootstrap -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="toastSucces" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastSuccesMessage">
                Succès !
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
</script>

<script>
    function ouvre_modification_emprunt(idemprunt) {
        // Appel AJAX pour charger le formulaire de modification
        $.ajax({
            url: "{{ url('emprunt_document/modifier') }}/" + idemprunt,
            type: 'GET',
            success: function(data) {
                $('#contenuModalModificationEmprunt').html(data);
                $('#modalModificationEmprunt').modal('show');
            },
            error: function() {
                alert('Erreur lors du chargement du formulaire de modification.');
            }
        });
    }
</script>

<script>
    function donne_focus()
    {
        $('#reference_document').focus();
    }

</script>

<script>
function soumettreModificationEmprunt() {
    var form = $('#formModificationEmprunt');
    var idemprunt = $('#idemprunt_hidden').val();
    var url = "{{ url('emprunt_document/modifier/__IDEMPRUNT__') }}".replace('__IDEMPRUNT__', idemprunt);
    console.log('ID:', idemprunt, 'URL:', url);
    $.ajax({
        url: url,
        type: 'POST',
        data: form.serialize(),
        success: function(response) {
            $('#modalModificationEmprunt').modal('hide');
            afficherToastSucces('Modification enregistrée avec succès !');
            // Rafraîchit la liste des emprunts pour refléter la modification
            if (typeof appelle_page === 'function') {
                appelle_page('afficher_liste_emprunts_documents', '', 'non');
            } else if ($.fn.DataTable && $('#tableau').length) {
                // Fallback: si DataTable est dispo, tenter un reload basique
                $('#tableau').DataTable().ajax ? $('#tableau').DataTable().ajax.reload(null, false) : location.reload();
            } else {
                location.reload();
            }
            // Pour debug :
            // alert('Réponse : ' + JSON.stringify(response));
        },
        error: function() {
            alert('Erreur lors de la modification.');
        }
    });
    return false;
}
</script>
<script>
function afficherToastSucces(message) {
    $('#toastSuccesMessage').text(message);
    var toast = new bootstrap.Toast(document.getElementById('toastSucces'));
    toast.show();
}
</script>
