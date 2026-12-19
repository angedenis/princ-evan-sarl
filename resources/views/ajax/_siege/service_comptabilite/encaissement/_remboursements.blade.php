{{-- Règlements de remboursement individuel d'un assuré : un seul se paie à la fois --}}
@php
    $f_ = fn ($n) => number_format((int) $n, 0, ',', '.');
    $mois = fn ($d) => $d->periodconso ? libelle_periode($d->periodconso) : '—';
@endphp
<p class="rg-panel-titre" style="margin-top: 16px;"><i class="ti ti-receipt-refund"></i> Règlements de la famille {{ $r->principal }}@if($r->nomcli) · {{ trim($r->nomcli) }}@endif</p>

@if($r->a_payer->isEmpty())
    <div class="rg-alerte" style="margin: 8px 0 0;"><i class="ti ti-info-circle"></i><div>Aucun règlement à payer pour cet assuré.{{ $r->autres->contains(fn ($d) => $d->statut !== 'paye') ? ' Un règlement se paie après la fin de la saisie, puis la validation : utilisez le bouton de la ligne pour faire l\'étape manquante.' : '' }}</div></div>
@endif

@if($r->a_payer->isNotEmpty() || $r->autres->isNotEmpty())
    <div class="rg-table-zone" style="max-height: 300px; margin-top: 8px;">
        <table class="table rg-table">
            <thead><tr><th scope="col"><span class="visually-hidden">Choix</span></th><th scope="col">Règlement</th><th scope="col">Mois des soins</th><th scope="col">Validé le</th><th scope="col">État</th><th scope="col" class="rg-num">À rembourser</th></tr></thead>
            <tbody>
                @foreach($r->a_payer as $i => $d)
                    <tr style="cursor: pointer;" onclick="$(this).find('input').prop('checked', true).trigger('change');">
                        <td><input class="form-check-input" type="radio" name="num_reglement" id="cs_regl_{{ $i }}" value="{{ $d->numregle }}" data-montant="{{ (int) $d->montpaye }}"></td>
                        <td><label for="cs_regl_{{ $i }}" class="rg-code" style="cursor: pointer;">{{ $d->numregle }}</label><span class="rg-sous">Dossier {{ $d->numrecep }}</span></td>
                        <td>{{ $mois($d) }}</td>
                        <td>{{ $d->datevalide ? date('d/m/Y', strtotime($d->datevalide)) : '—' }}</td>
                        <td><strong>À payer</strong></td>
                        <td class="rg-num rg-montant-paye"><strong>{{ $f_($d->montpaye) }}</strong></td>
                    </tr>
                @endforeach
                @foreach($r->autres as $d)
                    <tr style="color: var(--rg-muted);">
                        <td></td>
                        <td>{{ $d->numregle }}<span class="rg-sous">Dossier {{ $d->numrecep }}</span></td>
                        <td>{{ $mois($d) }}</td>
                        <td>{{ $d->datevalide ? date('d/m/Y', strtotime($d->datevalide)) : '—' }}</td>
                        <td>{{ $d->obstacle }}@if($d->statut === 'paye' && $d->datecheq)<span class="rg-sous">le {{ date('d/m/Y', strtotime($d->datecheq)) }}</span>@endif
                            @if($d->statut === 'en_saisie')
                                <button type="button" class="cs-etape" onclick="cs_etape_dossier('{{ $d->numrecep }}')">Terminer la saisie <i class="ti ti-arrow-right" aria-hidden="true"></i></button>
                            @elseif($d->statut === 'saisi')
                                <button type="button" class="cs-etape" onclick="cs_etape_validation('{{ $d->numregle }}')">Aller le valider <i class="ti ti-arrow-right" aria-hidden="true"></i></button>
                            @endif
                        </td>
                        <td class="rg-num">{{ $f_($d->montpaye) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
