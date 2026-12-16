@php
    $bons_enregistres = $bons_enregistres ?? collect();
    $bons_supprimes = $bons_supprimes ?? collect();
    $nomPresta = $nomPresta ?? 'N/A';
@endphp

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                    <div>
                        <h4 class="card-title mb-1">Historique des bons servis en pharmacie</h4>
                        <p class="text-muted mb-0">Aperçu des bons enregistrés et des suppressions pour votre officine.</p>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-primary me-2">Pharmacie : {{ $nomPresta ?? 'N/A' }}</span>
                        <span class="badge bg-success">Bons enregistrés : {{ $bons_enregistres->count() ?? 0 }}</span>
                        <span class="badge bg-danger ms-1">Bons supprimés : {{ $bons_supprimes->count() ?? 0 }}</span>
                    </div>
                </div>

                <ul class="nav nav-tabs mb-4" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-bons-enregistres" data-bs-toggle="tab" data-bs-target="#bons-enregistres" type="button" role="tab" aria-controls="bons-enregistres" aria-selected="true">Bons enregistrés</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-bons-supprimes" data-bs-toggle="tab" data-bs-target="#bons-supprimes" type="button" role="tab" aria-controls="bons-supprimes" aria-selected="false">Bons supprimés</button>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="bons-enregistres" role="tabpanel" aria-labelledby="tab-bons-enregistres">
                        @if(empty($bons_enregistres) || $bons_enregistres->isEmpty())
                            <div class="alert alert-secondary">Aucun bon enregistré trouvé pour cette pharmacie.</div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Numéro de bon</th>
                                            <th>Date service</th>
                                            <th>Heure</th>
                                            <th>Matricule</th>
                                            <th>Montant total</th>
                                            <th>Part SOGEMAD</th>
                                            <th>Enregistré par</th>
                                            <th>Type</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($bons_enregistres as $index => $bon)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>{{ $bon->numero }}</td>
                                                <td>{{ $bon->date_servi ? \Carbon\Carbon::parse($bon->date_servi)->format('d/m/Y') : '' }}</td>
                                                <td>{{ $bon->heurservi ?? '-' }}</td>
                                                <td>{{ $bon->matricule }}</td>
                                                <td>{{ number_format($bon->mtbon, 0, ',', ' ') }}</td>
                                                <td>{{ number_format($bon->partsogemad, 0, ',', ' ') }}</td>
                                                <td>{{ $bon->login ?? '-' }}</td>
                                                <td>{{ $bon->complementaire ? 'Complémentaire' : 'Normal' }}</td>
                                                <td>
                                                    @if($bon->annule)
                                                        <span class="badge bg-warning">Annulé</span>
                                                    @else
                                                        <span class="badge bg-success">Enregistré</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    <div class="tab-pane fade" id="bons-supprimes" role="tabpanel" aria-labelledby="tab-bons-supprimes">
                        @if(empty($bons_supprimes) || $bons_supprimes->isEmpty())
                            <div class="alert alert-secondary">Aucun bon supprimé trouvé pour cette pharmacie.</div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Numéro de bon</th>
                                            <th>Date service</th>
                                            <th>Date suppression</th>
                                            <th>Heure</th>
                                            <th>Matricule</th>
                                            <th>Montant total</th>
                                            <th>Part SOGEMAD</th>
                                            <th>Supprimé par</th>
                                            <th>Type</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($bons_supprimes as $index => $bon)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>{{ $bon->numero }}</td>
                                                <td>{{ $bon->date_servi ? \Carbon\Carbon::parse($bon->date_servi)->format('d/m/Y') : '' }}</td>
                                                <td>{{ $bon->date_annule ? \Carbon\Carbon::parse($bon->date_annule)->format('d/m/Y H:i') : '-' }}</td>
                                                <td>{{ $bon->heurservi ?? '-' }}</td>
                                                <td>{{ $bon->matricule }}</td>
                                                <td>{{ number_format($bon->mtbon, 0, ',', ' ') }}</td>
                                                <td>{{ number_format($bon->partsogemad, 0, ',', ' ') }}</td>
                                                <td>{{ $bon->userannule ?? $bon->login ?? '-' }}</td>
                                                <td>{{ $bon->complementaire ? 'Complémentaire' : 'Normal' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-4 alert alert-info">
                    <h5 class="mb-2">Note</h5>
                    <p class="mb-0">La section « Bons enregistrés » présente les bons actuellement servis par votre pharmacie. La section « Bons supprimés » affiche les suppressions enregistrées dans le système.</p>
                </div>
            </div>
        </div>
    </div>
</div>