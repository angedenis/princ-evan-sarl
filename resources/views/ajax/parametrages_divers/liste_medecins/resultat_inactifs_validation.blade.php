<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénoms</th>
                <th>Spécialité</th>
                <th>Téléphone</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($medecins as $medecin)
                <tr>
                    <td>{{ $medecin->nom }}</td>
                    <td>{{ $medecin->prenoms }}</td>
                    <td>{{ $medecin->specialite }}</td>
                    <td>{{ $medecin->tel }}</td>
                    <td>
                        <button class="btn btn-success btn-sm" onclick="validerMedecin({{ $medecin->id }})">Valider</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Aucun médecin inactif pour ce prestataire.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
