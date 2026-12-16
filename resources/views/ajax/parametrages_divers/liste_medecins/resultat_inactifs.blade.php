<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénoms</th>
                <th>Spécialité</th>
                <th>Téléphone</th>
                <th>État</th>
            </tr>
        </thead>
        <tbody>
            @forelse($medecins as $medecin)
                <tr>
                    <td>{{ $medecin->nom }}</td>
                    <td>{{ $medecin->prenoms }}</td>
                    <td>{{ $medecin->specialite }}</td>
                    <td>{{ $medecin->tel }}</td>
                    <td><span class="badge bg-danger">Inactif</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Aucun médecin inactif pour ce prestataire.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
