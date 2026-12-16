<div class="container-fluid px-0">
    <div class="row g-3">
        <div class="col-md-6">
            <strong>Numéro de demande</strong>
            <div>{{ $num_demande }}</div>
        </div>
        <div class="col-md-6">
            <strong>Date de la demande</strong>
            <div>{{ $donnees[0]->date_demande ?? '-' }}</div>
        </div>
        <div class="col-md-6">
            <strong>Assuré</strong>
            <div>{{ $donnees[0]->nomassure ?? '-' }}</div>
        </div>
        <div class="col-md-6">
            <strong>Matricule</strong>
            <div>{{ $donnees[0]->matricule ?? '-' }}</div>
        </div>
        <div class="col-md-6">
            <strong>Prestataire</strong>
            <div>{{ $donnees[0]->nompresta ?? '-' }}</div>
        </div>
        <div class="col-md-6">
            <strong>Contact du patient</strong>
            <div>{{ $donnees[0]->contact_patient ?? '-' }}</div>
        </div>
        <div class="col-12">
            <strong>Renseignement clinique</strong>
            <div class="border rounded p-2 mt-1">{{ $donnees[0]->renseigclini ?: 'Aucun renseignement clinique.' }}</div>
        </div>
        <div class="col-md-6">
            <strong>Médecin traitant</strong>
            <div>{{ $donnees[0]->medecin ?: '-' }}</div>
        </div>
        <div class="col-md-6">
            <strong>Spécialité</strong>
            <div>{{ $donnees[0]->specialitemed ?: '-' }}</div>
        </div>
        <div class="col-12">
            <strong>Examens demandés</strong>
            @if(count($examens_demandes))
                <ul class="list-group mt-1">
                    @foreach($examens_demandes as $examen)
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                            <span>{{ $examen->denomination }}</span>
                            <span class="badge bg-label-primary">{{ number_format((float) $examen->valeur_b_z_montant_applique, 0, ',', ' ') }} F.CFA</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="text-muted mt-1">Aucun examen associé à cette demande.</div>
            @endif
        </div>
    </div>
</div>
