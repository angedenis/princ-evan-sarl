{{-- Saisie des bons manuels : bons déjà saisis sur la facture + avancement par rapport au montant déposé --}}
@php
    $f = fn ($m) => number_format((float) ($m ?? 0), 0, ',', '.');
    $depose = (float) ($sinistre->montdepot ?? 0);
    $saisi = (float) $bons->sum(fn ($b) => (float) $b->montremb);
    $reste = $depose - $saisi;
    $pourcent = $depose > 0 ? max(0, min(100, round($saisi * 100 / $depose))) : 0;
@endphp

<div class="sb-suivi" data-depose="{{ $depose }}" data-saisi="{{ $saisi }}" data-nombre="{{ $bons->count() }}">
    <div class="rg-kpis">
        <div class="rg-kpi"><small>Montant déposé</small><strong>{{ $f($depose) }} F</strong></div>
        <div class="rg-kpi"><small>Total saisi</small><strong>{{ $f($saisi) }} F</strong></div>
        <div class="rg-kpi {{ $reste < 0 ? 'rg-kpi--rejet' : ($reste == 0 && $depose > 0 ? 'rg-kpi--net' : '') }}">
            <small>Reste à saisir</small><strong>{{ $f($reste) }} F</strong>
        </div>
        <div class="rg-kpi"><small>Bons saisis</small><strong>{{ $bons->count() }}</strong></div>
    </div>
    @if($depose > 0)
        <div class="sb-progression" role="progressbar" aria-valuenow="{{ $pourcent }}" aria-valuemin="0" aria-valuemax="100"
             aria-label="Avancement de la saisie">
            <span style="width: {{ $pourcent }}%;" class="{{ $pourcent >= 100 ? 'sb-progression--pleine' : '' }}"></span>
        </div>
        <p class="sb-progression-texte">
            @if($reste == 0)
                <i class="ti ti-circle-check"></i> Le total saisi correspond au montant déposé : vous pouvez terminer la saisie.
            @elseif($reste > 0)
                {{ $pourcent }} % du montant déposé est saisi.
            @else
                <i class="ti ti-alert-triangle"></i> Le total saisi dépasse le montant déposé de {{ $f(-$reste) }} F.
            @endif
        </p>
    @endif

    @if($bons->isEmpty())
        <div class="rg-vide">
            <i class="ti ti-file-plus"></i>
            <strong>Aucun bon saisi sur cette facture</strong>
            <span>Les bons enregistrés s'affichent ici au fur et à mesure.</span>
        </div>
    @else
        <div class="rg-table-zone">
            <table class="table rg-table">
                <thead>
                    <tr>
                        <th>N° bon</th>
                        <th>Assuré</th>
                        <th>Date soin</th>
                        <th>Garantie</th>
                        <th class="rg-num">Soin</th>
                        <th class="rg-num">Exclu</th>
                        <th class="rg-num">Remboursé</th>
                        @if($peut_retirer)<th></th>@endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($bons as $b)
                        <tr>
                            <td><span class="rg-code">{{ $b->numbon }}</span></td>
                            <td>{{ $b->matricule }}<span class="rg-sous">{{ $b->nomassure }}</span></td>
                            <td>{{ $b->datsoin ? date('d/m/Y', strtotime($b->datsoin)) : '—' }}</td>
                            <td>{{ $b->codgaran }}<span class="rg-sous">{{ $b->libgaran }}</span></td>
                            <td class="rg-num">{{ $f($b->montsoin) }}</td>
                            <td class="rg-num {{ (float) $b->montexcl > 0 ? 'rg-montant-rejet' : '' }}">
                                {{ $f($b->montexcl) }}
                                @if((float) $b->montexcl > 0 && $b->motif)<span class="rg-sous">{{ $b->motif }}</span>@endif
                            </td>
                            <td class="rg-num rg-montant-paye">{{ $f($b->montremb) }}</td>
                            @if($peut_retirer)
                                <td class="text-end">
                                    <button type="button" class="sb-icone-btn" title="Retirer le bon {{ $b->numbon }}"
                                            aria-label="Retirer le bon {{ $b->numbon }}"
                                            onclick="sb_retirer_bon({{ (int) $b->id }}, @js((string) $b->numbon));">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4">Total</td>
                        <td class="rg-num">{{ $f($bons->sum(fn ($b) => (float) $b->montsoin)) }}</td>
                        <td class="rg-num">{{ $f($bons->sum(fn ($b) => (float) $b->montexcl)) }}</td>
                        <td class="rg-num rg-montant-paye">{{ $f($saisi) }}</td>
                        @if($peut_retirer)<td></td>@endif
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif
</div>
