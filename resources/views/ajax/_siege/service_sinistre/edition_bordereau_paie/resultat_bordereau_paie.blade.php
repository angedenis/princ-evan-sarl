@php
    use App\Services\BordereauPaie;
    $f = fn ($n) => number_format((float) $n, 0, ',', '.');
    $total = $reglements->sum('montpaye');
    $url = url('bordereau_paie/imprimer').'?'.$requete;
@endphp

<div class="rg-card">
    <div class="rg-card-head">
        <div class="rg-icone"><i class="ti ti-file-dollar"></i></div>
        <div>
            <h2>Consommation {{ mb_strtolower($periode) }}</h2>
            <span>
                Règlements payés
                · {{ BordereauPaie::TYPES[$filtres['type']] }}
                · {{ $filtres['prestataires'] ? count($filtres['prestataires']).' prestataire(s) choisi(s)' : 'Tous les prestataires' }}
            </span>
        </div>
        <div class="rg-head-fin">
            <span>{{ $recap->count() }} prestataire(s) · {{ $reglements->count() }} règlement(s)</span>
            <h2>{{ $f($total) }} F CFA</h2>
        </div>
    </div>
    <div class="rg-card-body">
        @if($reglements->isEmpty())
            <div class="rg-vide">
                <i class="ti ti-circle-check"></i>
                <strong>Aucun règlement payé sur cette période</strong>
                <span>Aucun règlement payé ne correspond à ces filtres.</span>
            </div>
        @else
            <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: flex-end; margin-bottom: 14px;">
                <a class="rg-btn rg-btn--clair" target="_blank" href="{{ $url }}&format=detail"><i class="ti ti-list-details"></i> Imprimer le détail</a>
                <a class="rg-btn" target="_blank" href="{{ $url }}&format=recap"><i class="ti ti-printer"></i> Imprimer le bordereau</a>
            </div>

            <div class="rg-table-zone">
                <table class="rg-table">
                    <thead>
                        <tr>
                            <th style="width: 44px;">#</th>
                            <th>Prestataire</th>
                            <th class="rg-num">Règlements</th>
                            <th class="rg-num">Montant (F CFA)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recap as $i => $p)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><strong>{{ $p->codpresta }}</strong> - {{ $p->nompresta }}</td>
                                <td class="rg-num">{{ $p->nb_reglements }}</td>
                                <td class="rg-num"><strong>{{ $f($p->montpaye) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2">Total du bordereau</td>
                            <td class="rg-num">{{ $reglements->count() }}</td>
                            <td class="rg-num">{{ $f($total) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>
</div>
