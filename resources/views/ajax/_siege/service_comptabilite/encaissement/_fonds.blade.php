{{-- Situation du fonds maladie de chaque société sur la période --}}
@if($fonds->isEmpty())
    <div class="rg-vide">
        <i class="ti ti-building-community"></i>
        <strong>Aucun dépôt de fonds maladie</strong>
        <span>Aucune société n'a déposé de fonds entre le {{ date('d/m/Y', strtotime($du)) }} et le {{ date('d/m/Y', strtotime($au)) }}, ni dans les 12 mois précédents.</span>
    </div>
@else
    @php
        $depose = $fonds->sum('depose');
        $consomme = $fonds->sum('consomme');
        $epuises = $fonds->where('solde', '<', 0)->count();
    @endphp
    <div class="rg-kpis">
        <div class="rg-kpi cs-kpi-entree"><small>Versé aux fonds (net)</small><strong>{{ number_format($depose, 0, ',', '.') }} F</strong><span>primes {{ number_format($fonds->sum('primes'), 0, ',', '.') }} F − gestion {{ number_format($fonds->sum('frais'), 0, ',', '.') }} F</span></div>
        <div class="rg-kpi cs-kpi-sortie"><small>Sinistres validés</small><strong>{{ number_format($consomme, 0, ',', '.') }} F</strong><span>{{ number_format($fonds->sum('nb_sinistres'), 0, ',', '.') }} sinistres</span></div>
        <div class="rg-kpi {{ $depose - $consomme < 0 ? 'rg-kpi--rejet' : 'rg-kpi--net' }}"><small>Solde global</small><strong>{{ number_format($depose - $consomme, 0, ',', '.') }} F</strong><span>du {{ date('d/m/Y', strtotime($du)) }} au {{ date('d/m/Y', strtotime($au)) }}</span></div>
        <div class="rg-kpi {{ $epuises ? 'rg-kpi--rejet' : '' }}"><small>Fonds épuisés</small><strong>{{ $epuises }}</strong><span>sociétés dont les sinistres dépassent les dépôts</span></div>
    </div>

    <div class="rg-table-zone" style="max-height: 560px;">
        <table class="table rg-table">
            <thead>
                <tr>
                    <th>Société</th>
                    <th class="rg-num">Primes réglées</th>
                    <th class="rg-num">Gestion</th>
                    <th class="rg-num">Versé au fonds</th>
                    <th class="rg-num">Sinistres validés</th>
                    <th class="rg-num">Solde</th>
                    <th style="min-width: 150px;">Consommation</th>
                    <th>Dernier dépôt</th>
                    <th class="rg-num">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fonds as $f)
                    @php $classe = $f->taux === null ? '' : ($f->taux > 100 ? 'depasse' : ($f->taux >= 80 ? 'alerte' : '')); @endphp
                    <tr>
                        <td><strong>{{ $f->nomcli }}</strong><span class="rg-sous">{{ $f->nb_depots }} dépôt(s) sur la période</span></td>
                        <td class="rg-num">{{ number_format($f->primes, 0, ',', '.') }}</td>
                        <td class="rg-num">{{ number_format($f->frais, 0, ',', '.') }}<span class="rg-sous">{{ rtrim(rtrim(number_format((float) $f->taux_gestion, 2, ',', ''), '0'), ',') }} %</span></td>
                        <td class="rg-num">{{ number_format($f->depose, 0, ',', '.') }}</td>
                        <td class="rg-num">{{ number_format($f->consomme, 0, ',', '.') }}<span class="rg-sous">{{ number_format($f->nb_sinistres, 0, ',', '.') }} sinistres</span></td>
                        <td class="rg-num"><strong class="{{ $f->solde < 0 ? 'cs-negatif' : 'cs-positif' }}">{{ number_format($f->solde, 0, ',', '.') }}</strong></td>
                        <td>
                            @if($f->taux === null)
                                <span class="rg-sous">Aucun dépôt sur la période</span>
                            @else
                                <strong>{{ $f->taux }} %</strong>
                                <div class="cs-jauge"><i class="{{ $classe }}" style="width: {{ min(100, $f->taux) }}%"></i></div>
                            @endif
                        </td>
                        <td>{{ date('d/m/Y', strtotime($f->dernier_depot)) }}</td>
                        <td class="rg-num">
                            <div class="cs-actions">
                                <button type="button" class="cs-icone-btn" title="Relevé mois par mois" onclick="cs_releve({{ $f->numcli }})"><i class="ti ti-report-analytics"></i></button>
                                <button type="button" class="cs-icone-btn" title="Régler une facture" onclick="cs_deposer({{ $f->numcli }})"><i class="ti ti-plus"></i></button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
