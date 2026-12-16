@php
    if (!($encaissements instanceof \Illuminate\Pagination\AbstractPaginator)) {
        $lignes = collect($encaissements);
        $parPage = 10;
        $total = $lignes->count();
        $dernierePage = max(1, (int) ceil($total / $parPage));
        $pageCourante = min(max(1, (int) request()->input('page', 1)), $dernierePage);

        $encaissements = new \Illuminate\Pagination\LengthAwarePaginator(
            $lignes->forPage($pageCourante, $parPage)->values(),
            $total,
            $parPage,
            $pageCourante,
            [
                'path' => request()->url(),
                'pageName' => 'page',
            ]
        );
    }

    $lignesEncaissements = $encaissements->getCollection();
    $paginationComplete = $encaissements instanceof \Illuminate\Pagination\LengthAwarePaginator;
    $totalEncaissements = $paginationComplete ? $encaissements->total() : null;
    $totalPage = $lignesEncaissements->sum('mtpreleve');
    $pageCourante = $encaissements->currentPage();
    $dernierePage = $paginationComplete ? $encaissements->lastPage() : null;
    $debutPages = $paginationComplete ? max(2, $pageCourante - 2) : null;
    $finPages = $paginationComplete ? min($dernierePage - 1, $pageCourante + 2) : null;
    $pagesVisibles = [];

    if ($paginationComplete && $dernierePage > 1) {
        $pagesVisibles[] = 1;

        if ($debutPages > 2) {
            $pagesVisibles[] = '...';
        }

        for ($numeroPage = $debutPages; $numeroPage <= $finPages; $numeroPage++) {
            $pagesVisibles[] = $numeroPage;
        }

        if ($finPages < $dernierePage - 1) {
            $pagesVisibles[] = '...';
        }

        $pagesVisibles[] = $dernierePage;
    }
@endphp

<div class="resultat-banque">
    <div class="resultat-banque-entete">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="resultat-banque-icone"><i class="ti ti-building-bank"></i></span>
                <div>
                    <h5 class="mb-1">Encaissements — {{ $banque->libbanq }}</h5>
                    <div class="small text-muted">
                        Banque {{ $banque->codbanq }}
                        <span class="mx-1">·</span>
                        Du {{ date_fr($date_debut) }} au {{ date_fr($date_fin) }}
                    </div>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge bg-label-primary rounded-pill px-3 py-2">
                    <i class="ti ti-receipt me-1"></i>
                    @if($totalEncaissements !== null)
                        {{ number_format($totalEncaissements, 0, ',', ' ') }} encaissement(s)
                    @else
                        {{ $lignesEncaissements->count() }} encaissement(s) sur cette page
                    @endif
                </span>
                <button type="button"
                        class="btn btn-primary btn-sm rounded-pill px-3 btn-envoyer-sms-groupe"
                        disabled>
                    <i class="ti ti-message-2-share me-1"></i>
                    Envoyer les messages (<span class="nombre-sms-selectionnes">0</span>)
                </button>
                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 btn-imprimer-encaissements-banque">
                    <i class="ti ti-printer me-1"></i>Imprimer
                </button>
            </div>
        </div>
    </div>

    <div class="resultat-banque-resume px-3 px-md-4 pt-3">
        <div class="row g-3">
            <div class="col-sm-6 col-lg-4">
                <div class="resultat-banque-indicateur">
                    <span class="small text-muted"><i class="ti ti-list-numbers me-1"></i>Nombre d'encaissements</span>
                    <span class="valeur">
                        @if($totalEncaissements !== null)
                            {{ number_format($totalEncaissements, 0, ',', ' ') }}
                        @else
                            {{ $lignesEncaissements->count() }}+
                        @endif
                    </span>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="resultat-banque-indicateur">
                    <span class="small text-muted"><i class="ti ti-layout-list me-1"></i>Lignes affichées</span>
                    <span class="valeur">{{ $encaissements->firstItem() ?? 0 }}–{{ $encaissements->lastItem() ?? 0 }}</span>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="resultat-banque-indicateur">
                    <span class="small text-muted"><i class="ti ti-cash me-1"></i>Montant de cette page</span>
                    <span class="valeur">{{ number_format((float) $totalPage, 0, ',', ' ') }} <small class="text-muted fs-6">F.CFA</small></span>
                </div>
            </div>
        </div>
    </div>

    <div class="px-3 px-md-4 pt-3">
        <div class="alert d-none mb-0" role="status" aria-live="polite" data-resultat-sms-groupe></div>
    </div>

    <div class="resultat-banque-table mx-3 mx-md-4 mt-3">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th class="text-center" style="width:44px">
                        <input type="checkbox"
                               class="form-check-input selectionner-tous-sms-encaissements"
                               aria-label="Sélectionner tous les impayés avec téléphone de cette page">
                    </th>
                    <th>Date</th>
                    <th>Police</th>
                    <th>N° Famille</th>
                    <th>Matricule</th>
                    <th>Nom de l'assuré</th>
                    <th class="text-end">Montant (F.CFA)</th>
                    <th>État</th>
                    <th>Message</th>
                </tr>
            </thead>
            <tbody>
                @forelse($encaissements as $encaissement)
                    @if(is_object($encaissement) || is_array($encaissement))
                        @php $encaissement = (object) $encaissement; @endphp
                        @php
                            $estImpaye = trim((string) ($encaissement->codetraite ?? '')) !== '00';
                            $telephoneValide = !empty($encaissement->tel) &&
                                preg_match('/^\+?[0-9][0-9\s().-]{7,19}$/', trim((string) $encaissement->tel));
                        @endphp
                        <tr>
                            <td class="text-center">
                                @if($estImpaye && $telephoneValide)
                                    <input type="checkbox"
                                           class="form-check-input selectionner-sms-encaissement"
                                           value="{{ $encaissement->numencais }}"
                                           aria-label="Sélectionner {{ $encaissement->nomassure ?? 'cet assuré' }}">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ !empty($encaissement->datexe) ? date_fr($encaissement->datexe) : '—' }}</td>
                            <td><span class="resultat-banque-reference">{{ $encaissement->polrempl ?? '—' }}</span></td>
                            <td><span class="resultat-banque-matricule">{{ $encaissement->numfam ?? '—' }}</span></td>
                            <td><span class="resultat-banque-matricule">{{ $encaissement->matricule ?? '—' }}</span></td>
                            <td class="fw-semibold">{{ $encaissement->nomassure ?? 'Assuré non trouvé' }}</td>
                            <td class="text-end"><span class="resultat-banque-montant">{{ number_format((float) ($encaissement->mtpreleve ?? 0), 0, ',', ' ') }}</span></td>
                            <td>
                                @if(trim((string) ($encaissement->codetraite ?? '')) === '00')
                                    <span class="badge bg-label-success rounded-pill px-3">Payé</span>
                                @else
                                    <span class="badge bg-label-danger rounded-pill px-3">Impayé</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @if(trim((string) ($encaissement->codetraite ?? '')) !== '00')
                                    @if(!empty($encaissement->tel))
                                        <button type="button"
                                                class="btn btn-sm btn-primary rounded-pill px-3 d-inline-flex align-items-center gap-2 btn-envoyer-sms-encaissement"
                                                data-numencais="{{ $encaissement->numencais }}"
                                                data-nomassure="{{ $encaissement->nomassure ?? '' }}"
                                                data-sexe="{{ $encaissement->sexe ?? '' }}"
                                                data-datexe="{{ $encaissement->datexe ?? '' }}"
                                                aria-label="Envoyer un SMS à {{ $encaissement->nomassure ?? 'l’assuré' }}">
                                            <i class="ti ti-message-2"></i><span>Envoyer message</span>
                                        </button>
                                        <div class="small mt-1 sms-encaissement-resultat" aria-live="polite"></div>
                                    @else
                                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" disabled
                                                title="Aucun téléphone renseigné pour cet assuré">
                                            <i class="ti ti-phone-off me-1"></i>Sans téléphone
                                        </button>
                                    @endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="9" class="text-center text-danger py-3">
                                Une ligne d'encaissement reçue par la page est invalide et ne peut pas être affichée.
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="ti ti-inbox mb-2 d-block" style="font-size:2rem;"></i>
                            <span class="fw-semibold">Aucun encaissement trouvé</span>
                            <div class="small">Essayez une autre banque ou une autre période.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if($encaissements->isNotEmpty())
                <tfoot class="resultat-banque-total">
                    <tr>
                        <th></th>
                        <th colspan="5" class="text-end">Total des {{ $encaissements->count() }} ligne(s) affichée(s)</th>
                        <th class="text-end">{{ number_format((float) $totalPage, 0, ',', ' ') }} F.CFA</th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>

    @if(($paginationComplete && $dernierePage > 1) || (!$paginationComplete && ($pageCourante > 1 || $encaissements->hasMorePages())))
        <div class="resultat-banque-pagination d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3">
            @if($totalEncaissements !== null)
                <span class="text-muted">
                    Affichage de {{ $encaissements->firstItem() }} à {{ $encaissements->lastItem() }}
                    sur {{ number_format($totalEncaissements, 0, ',', ' ') }} encaissements
                </span>
            @else
                <span class="text-muted">Page {{ $pageCourante }} — {{ $lignesEncaissements->count() }} ligne(s) affichée(s)</span>
            @endif
            <nav aria-label="Pagination des encaissements">
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item {{ $pageCourante <= 1 ? 'disabled' : '' }}">
                        @if($pageCourante > 1)
                            <button type="button" class="page-link encaissements-banque-page" data-page="{{ $pageCourante - 1 }}" aria-label="Page précédente">&laquo;</button>
                        @else
                            <span class="page-link" aria-hidden="true">&laquo;</span>
                        @endif
                    </li>
                    @if($paginationComplete)
                        @foreach($pagesVisibles as $numeroPage)
                            @if($numeroPage === '...')
                                <li class="page-item disabled" aria-hidden="true"><span class="page-link">…</span></li>
                            @else
                                <li class="page-item {{ $numeroPage === $pageCourante ? 'active' : '' }}">
                                    @if($numeroPage === $pageCourante)
                                        <span class="page-link" aria-current="page">{{ $numeroPage }}</span>
                                    @else
                                        <button type="button" class="page-link encaissements-banque-page" data-page="{{ $numeroPage }}" aria-label="Page {{ $numeroPage }}">{{ $numeroPage }}</button>
                                    @endif
                                </li>
                            @endif
                        @endforeach
                    @endif
                    <li class="page-item {{ !$encaissements->hasMorePages() ? 'disabled' : '' }}">
                        @if($encaissements->hasMorePages())
                            <button type="button" class="page-link encaissements-banque-page" data-page="{{ $pageCourante + 1 }}" aria-label="Page suivante">&raquo;</button>
                        @else
                            <span class="page-link" aria-hidden="true">&raquo;</span>
                        @endif
                    </li>
                </ul>
            </nav>
        </div>
    @endif
</div>
