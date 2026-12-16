@php
    $total = 0;
    $nombreImpayes = $retours->getCollection()->where('est_impaye', 1)->count();
    $nombrePayes = $retours->getCollection()->where('est_impaye', 0)->count();
@endphp

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0">
                Retours du {{ date_fr($date_debut) }} au {{ date_fr($date_fin) }}
                @if($statut === 'payes')
                    — Payés uniquement
                @elseif($statut === 'impayes')
                    — Impayés uniquement
                @endif
            </h5>
            <div class="d-flex gap-2">
                <span class="badge bg-label-primary">{{ $retours->count() }} résultat(s) sur cette page</span>
                <span class="badge bg-label-success">{{ $nombrePayes }} payé(s) sur cette page</span>
                <span class="badge bg-label-danger">{{ $nombreImpayes }} impayé(s) sur cette page</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Référence</th>
                        <th>Date d'encaissement</th>
                        <th>Matricule</th>
                        <th>Nom de l'assuré</th>
                        <th>Matricule prélèvement</th>
                        <th>Montant (F.CFA)</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($retours as $retour)
                        @php
                            $impaye = (bool) $retour->est_impaye;
                            $montant = (float) ($retour->montant ?? 0);
                            $total += $montant;
                        @endphp
                        <tr>
                            <td>{{ $retour->numencais ?: '—' }}</td>
                            <td>{{ $retour->datexe ? date_fr($retour->datexe) : '—' }}</td>
                            <td>{{ $retour->matricule ?: '—' }}</td>
                            <td>{{ $retour->nomassure ?: '—' }}</td>
                            <td>{{ $retour->matprel ?: '—' }}</td>
                            <td class="text-end">{{ number_format($montant, 0, ',', '.') }}</td>
                            <td>
                                @if($impaye)
                                    <span class="badge bg-danger">Impayé (absent des encaissements)</span>
                                @else
                                    <span class="badge bg-success">Retour enregistré</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Aucun résultat pour les critères sélectionnés.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($retours->isNotEmpty())
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="5">Total des prélèvements (encaissés et attendus)</th>
                            <th class="text-end">{{ number_format($total, 0, ',', '.') }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        @if($retours->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="text-muted">Page {{ $retours->currentPage() }}</span>
                <div class="d-flex gap-2">
                    @if($retours->onFirstPage())
                        <button type="button" class="btn btn-outline-secondary" disabled>Précédent</button>
                    @else
                        <button type="button" class="btn btn-outline-primary retours-solde-page" data-statut="{{ $statut }}" data-page="{{ $retours->currentPage() - 1 }}">Précédent</button>
                    @endif
                    @if($retours->hasMorePages())
                        <button type="button" class="btn btn-outline-primary retours-solde-page" data-statut="{{ $statut }}" data-page="{{ $retours->currentPage() + 1 }}">Suivant</button>
                    @else
                        <button type="button" class="btn btn-outline-secondary" disabled>Suivant</button>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
