@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12 mb-4">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-file-report'></i> {{$bandeau}}
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="ti ti-file-report me-2"></i>
                        Rapport d'État Client - VERSION SIMPLE
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <strong>Test réussi !</strong> La page se charge correctement.
                    </div>

                    <p>Cette version simplifiée permet de vérifier que le système fonctionne.</p>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label"><strong>Client :</strong></label>
                                <select class="form-select" id="client_id">
                                    <option value="">Sélectionner un client</option>
                                    @if(isset($clients) && !empty($clients))
                                        @foreach($clients as $client)
                                            <option value="{{ $client->numcli }}">
                                                {{ $client->nomcli }} ({{ $client->numcli }})
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label"><strong>Date début :</strong></label>
                                <input type="date" class="form-control" id="date_debut" value="{{ date('Y-m-01') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label"><strong>Date fin :</strong></label>
                                <input type="date" class="form-control" id="date_fin" value="{{ date('Y-m-t') }}">
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <button type="button" class="btn btn-primary" onclick="testFonction()">
                            <i class="ti ti-check me-1"></i>
                            Tester la fonction
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function testFonction() {
    const clientId = document.getElementById('client_id').value;
    const dateDebut = document.getElementById('date_debut').value;
    const dateFin = document.getElementById('date_fin').value;

    if (!clientId || !dateDebut || !dateFin) {
        alert('Veuillez remplir tous les champs');
        return;
    }

    alert('Fonction testée avec succès !\nClient: ' + clientId + '\nPériode: ' + dateDebut + ' à ' + dateFin);
}
</script>
