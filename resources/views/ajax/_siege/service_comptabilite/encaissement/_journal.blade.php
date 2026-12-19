{{-- Journal de caisse d'une journée --}}
@php
    $aujourdhui = $date_journal === date('Y-m-d');
    $actives = $journal->where('annule', false);
@endphp
<input type="hidden" id="cs_nb_aujourdhui" value="{{ $aujourdhui ? $totaux->nb : '' }}">

@if($journal->isEmpty())
    <div class="rg-vide">
        <i class="ti ti-receipt-off"></i>
        <strong>Aucune opération le {{ date('d/m/Y', strtotime($date_journal)) }}</strong>
        <span>{{ $aujourdhui ? 'Les opérations enregistrées aujourd\'hui apparaîtront ici.' : 'Choisissez une autre date.' }}</span>
    </div>
@else
    <div class="rg-table-zone" style="max-height: 620px;">
        <table class="table rg-table">
            <thead>
                <tr>
                    <th>Heure</th>
                    <th>Opération</th>
                    <th>Tiers</th>
                    <th>Règlement</th>
                    <th class="rg-num">Entrée</th>
                    <th class="rg-num">Sortie</th>
                    <th>Agent</th>
                    <th class="rg-num">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($journal as $l)
                    <tr class="{{ $l->annule ? 'cs-annule' : '' }} {{ $l->auto ? 'cs-auto' : '' }}">
                        <td>
                            {{ date('H:i', strtotime($l->datetirage)) }}
                            <span class="rg-sous">{{ $l->numenreg }}</span>
                        </td>
                        <td>
                            @if($l->auto)
                                <i class="ti ti-corner-down-right"></i> Sortie automatique ({{ mb_strtolower($l->libtypencais ?? 'chèque') }})
                            @else
                                <strong>{{ $l->libel }}</strong>
                                <span class="rg-sous">{{ $l->liboper ?: '—' }}@if($l->num_facture_societe_privee && !in_array($l->num_facture_societe_privee, ['', '0'], true)) · facture {{ $l->num_facture_societe_privee }}@endif</span>
                            @endif
                        </td>
                        <td>
                            {{ trim((string) $l->ndest) ?: '—' }}
                            @if($l->matricule)<span class="rg-sous">{{ $l->matricule }}</span>@endif
                        </td>
                        <td>
                            {{ ucfirst(mb_strtolower($l->libtypencais ?? '—')) }}
                            @if($l->ncpte)<span class="rg-sous">{{ $l->ncpte }}@if(in_array((int) $l->typencais, [3, 4], true) && $l->libbanq) · {{ trim($l->libbanq) }}@endif</span>@endif
                        </td>
                        <td class="rg-num {{ $l->action === 'enc' ? 'rg-montant-paye' : '' }}">{{ $l->action === 'enc' ? '+ '.number_format($l->mtpreleve, 0, ',', '.') : '' }}</td>
                        <td class="rg-num {{ $l->action === 'sortie' ? 'rg-montant-rejet' : '' }}">{{ $l->action === 'sortie' ? '− '.number_format($l->mtpreleve, 0, ',', '.') : '' }}</td>
                        <td>{{ $l->login }}</td>
                        <td class="rg-num">
                            @if($l->annule)
                                <span class="rg-tag" style="background: var(--rg-red-soft); color: var(--rg-red-dark);" title="{{ $l->motif_annulation }}">Annulé</span>
                            @elseif(!$l->auto)
                                <div class="cs-actions">
                                    @if(\App\Services\Caisse::a_un_recu($l->codoper))
                                        <a class="cs-icone-btn" target="_blank" href="{{ url('impression_recu_caisse/'.$l->numenreg) }}" title="Imprimer le reçu"><i class="ti ti-printer"></i></a>
                                    @endif
                                    @if($aujourdhui && ($profil_caisse || $l->login === $login))
                                        <button type="button" class="cs-icone-btn danger" title="Annuler le reçu"
                                            onclick="cs_annuler('{{ $l->numenreg }}', {{ json_encode($l->libel.' — '.number_format($l->mtpreleve, 0, ',', '.').' F CFA') }})"><i class="ti ti-ban"></i></button>
                                    @endif
                                </div>
                            @endif
                        </td>
                    </tr>
                    @if($l->annule && $l->motif_annulation && !$l->auto)
                        <tr class="cs-annule">
                            <td></td>
                            <td colspan="7" class="cs-motif"><span class="rg-sous"><i class="ti ti-ban"></i> Annulé par {{ $l->annule_par }} le {{ date('d/m/Y à H:i', strtotime($l->date_annulation)) }} : {{ $l->motif_annulation }}</span></td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4">Total du {{ date('d/m/Y', strtotime($date_journal)) }} ({{ $actives->count() }} lignes actives)</td>
                    <td class="rg-num rg-montant-paye">+ {{ number_format($actives->where('action', 'enc')->sum('mtpreleve'), 0, ',', '.') }}</td>
                    <td class="rg-num rg-montant-rejet">− {{ number_format($actives->where('action', 'sortie')->sum('mtpreleve'), 0, ',', '.') }}</td>
                    <td colspan="2" class="rg-num">Net : {{ number_format($actives->where('action', 'enc')->sum('mtpreleve') - $actives->where('action', 'sortie')->sum('mtpreleve'), 0, ',', '.') }} F</td>
                </tr>
            </tfoot>
        </table>
    </div>
@endif
