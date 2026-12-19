{{-- Relevé du fonds maladie d'une société : mois par mois, puis la liste des dépôts --}}
<div class="rg-panel">
    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 14px;">
        <p class="rg-panel-titre" style="margin: 0;"><i class="ti ti-report-analytics"></i> Relevé du fonds — {{ trim($r->client->nomcli) }}</p>
        <span class="rg-tag">du {{ date('d/m/Y', strtotime($r->du)) }} au {{ date('d/m/Y', strtotime($r->au)) }}</span>
        <button type="button" class="rg-btn rg-btn--clair" style="margin-left: auto; min-height: 36px;" onclick="$('#cs_zone_releve').html('');"><i class="ti ti-x"></i> Fermer</button>
    </div>

    <div class="cs-fonds" style="margin-bottom: 14px;">
        <div><small>Versé au fonds (net)</small><strong>{{ number_format($r->depose, 0, ',', '.') }} F</strong><span class="rg-sous">primes {{ number_format($r->primes, 0, ',', '.') }} F − gestion {{ number_format($r->frais, 0, ',', '.') }} F</span></div>
        <div><small>Sinistres validés</small><strong>{{ number_format($r->consomme, 0, ',', '.') }} F</strong></div>
        <div><small>Solde de la période</small><strong class="{{ $r->solde < 0 ? 'cs-negatif' : 'cs-positif' }}">{{ number_format($r->solde, 0, ',', '.') }} F</strong></div>
        <div><small>Contact</small><strong style="font-size: .8rem;">{{ trim((string) $r->client->telcli) ?: '—' }}</strong><span class="rg-sous">{{ $r->client->email }}</span></div>
    </div>

    <div class="rg-table-zone" style="max-height: 420px;">
        <table class="table rg-table">
            <thead><tr><th>Mois</th><th class="rg-num">Versé au fonds</th><th class="rg-num">Sinistres validés</th><th class="rg-num">Solde cumulé</th></tr></thead>
            <tbody>
                @foreach($r->mois as $m)
                    <tr>
                        <td>{{ libelle_periode($m->mois) }}</td>
                        <td class="rg-num rg-montant-paye">{{ $m->depose ? '+ '.number_format($m->depose, 0, ',', '.') : '' }}</td>
                        <td class="rg-num rg-montant-rejet">{{ $m->consomme ? '− '.number_format($m->consomme, 0, ',', '.') : '' }}@if($m->nb_sinistres)<span class="rg-sous">{{ $m->nb_sinistres }} sinistres</span>@endif</td>
                        <td class="rg-num"><strong class="{{ $m->solde < 0 ? 'cs-negatif' : '' }}">{{ number_format($m->solde, 0, ',', '.') }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td>Total</td>
                    <td class="rg-num rg-montant-paye">+ {{ number_format($r->depose, 0, ',', '.') }}</td>
                    <td class="rg-num rg-montant-rejet">− {{ number_format($r->consomme, 0, ',', '.') }}</td>
                    <td class="rg-num">{{ number_format($r->solde, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <p class="rg-panel-titre" style="margin-top: 18px;"><i class="ti ti-pig-money"></i> Primes réglées sur la période ({{ $r->depots->count() }})</p>
    @if($r->depots->isEmpty())
        <div class="rg-vide"><i class="ti ti-pig-money"></i><strong>Aucun dépôt sur la période</strong></div>
    @else
        <div class="rg-table-zone" style="max-height: 320px;">
            <table class="table rg-table">
                <thead><tr><th>Date</th><th>Libellé</th><th>Règlement</th><th class="rg-num">Prime</th><th class="rg-num">Gestion</th><th class="rg-num">Au fonds</th><th class="rg-num">Reçu</th></tr></thead>
                <tbody>
                    @foreach($r->depots as $d)
                        <tr>
                            <td>{{ date('d/m/Y', strtotime($d->datenregistre)) }}<span class="rg-sous">{{ $d->numenreg }}</span></td>
                            <td>{{ $d->libel }}</td>
                            <td>{{ ucfirst(mb_strtolower($d->libtypencais ?? '—')) }}@if($d->ncpte)<span class="rg-sous">{{ $d->ncpte }}</span>@endif</td>
                            <td class="rg-num">{{ number_format($d->mtpreleve, 0, ',', '.') }}</td>
                            <td class="rg-num">{{ number_format($d->frais, 0, ',', '.') }}<span class="rg-sous">{{ rtrim(rtrim(number_format((float) $d->taux, 2, ',', ''), '0'), ',') }} %</span></td>
                            <td class="rg-num rg-montant-paye">{{ number_format($d->net, 0, ',', '.') }}</td>
                            <td class="rg-num"><a class="cs-icone-btn" target="_blank" href="{{ url('impression_recu_caisse/'.$d->numenreg) }}" title="Imprimer le reçu"><i class="ti ti-printer"></i></a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
