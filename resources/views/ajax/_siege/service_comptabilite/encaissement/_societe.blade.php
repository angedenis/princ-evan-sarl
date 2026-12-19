{{-- Situation d'une société pendant la saisie : fonds maladie de l'année et factures non réglées --}}
@php
    $classe_jauge = $fonds->taux === null ? '' : ($fonds->taux > 100 ? 'depasse' : ($fonds->taux >= 80 ? 'alerte' : ''));
@endphp
<div style="margin-top: 14px;" id="cs_situation_societe" data-taux="{{ $fonds->societe->taux_gestion }}">
    <p class="rg-panel-titre"><i class="ti ti-building-community"></i> Fonds maladie {{ date('Y', strtotime($fonds->du)) }}@if((string) $fonds->societe->mere !== $fonds->societe->numcli) — société mère {{ $fonds->societe->nom_mere }}@endif</p>
    <div class="cs-fonds">
        <div><small>Versé au fonds (net)</small><strong>{{ number_format($fonds->depose, 0, ',', '.') }} F</strong><span class="rg-sous">primes {{ number_format($fonds->primes, 0, ',', '.') }} F − gestion {{ number_format($fonds->frais, 0, ',', '.') }} F</span></div>
        <div><small>Sinistres validés</small><strong>{{ number_format($fonds->consomme, 0, ',', '.') }} F</strong></div>
        <div>
            <small>Solde du fonds</small>
            <strong class="{{ $fonds->solde < 0 ? 'cs-negatif' : 'cs-positif' }}">{{ number_format($fonds->solde, 0, ',', '.') }} F</strong>
            @if($fonds->taux !== null)
                <div class="cs-jauge" title="{{ $fonds->taux }} % consommé"><i class="{{ $classe_jauge }}" style="width: {{ min(100, $fonds->taux) }}%"></i></div>
            @endif
        </div>
        <div>
            <small>Dernier dépôt</small>
            @if($fonds->dernier_depot)
                <strong>{{ number_format($fonds->dernier_depot->net, 0, ',', '.') }} F</strong>
                <span class="rg-sous">le {{ date('d/m/Y', strtotime($fonds->dernier_depot->datenregistre)) }}</span>
            @else
                <strong>—</strong>
            @endif
        </div>
    </div>
    @if($fonds->solde < 0)
        <div class="rg-alerte" style="margin: 12px 0 0;"><i class="ti ti-alert-triangle"></i><div>Le fonds est épuisé : les sinistres validés dépassent les dépôts de {{ number_format(-$fonds->solde, 0, ',', '.') }} F CFA cette année.</div></div>
    @endif

    @if($fonds->societe->taux_gestion <= 0)
        <div class="rg-alerte" style="margin: 12px 0 0;"><i class="ti ti-alert-triangle"></i><div>Aucun taux de gestion n'est renseigné pour cette société : la prime ira en totalité au fonds maladie.</div></div>
    @endif

    {{-- Règlement prime société : une facture en attente, ou une nouvelle facture créée avec l'encaissement --}}
    <p class="rg-panel-titre" style="margin-top: 16px;"><i class="ti ti-file-invoice"></i> Facture à régler</p>
    @if($factures->isEmpty())
        <div class="rg-alerte" style="margin: 8px 0 0;"><i class="ti ti-info-circle"></i><div>Aucune facture en attente : elle sera créée automatiquement à l'enregistrement, avec le montant saisi.</div></div>
    @else
        <div id="cs_liste_factures" style="margin-top: 8px;">
            <div class="rg-table-zone" style="max-height: 280px;">
                <table class="table rg-table">
                    <thead><tr><th></th><th>Facture</th><th>Date</th><th class="rg-num">Montant</th><th class="rg-num">Déjà réglé</th><th class="rg-num">Reste</th></tr></thead>
                    <tbody>
                        @foreach($factures as $i => $f)
                            <tr>
                                <td><input class="form-check-input" type="radio" name="num_facture" id="cs_facture_{{ $i }}" value="{{ $f->numfacture }}" data-reste="{{ $f->reste }}"></td>
                                <td><label for="cs_facture_{{ $i }}" class="rg-code" style="cursor: pointer;">{{ trim($f->numfacture) }}</label>@if($f->pmois)<span class="rg-sous">{{ libelle_mois($f->pmois) }}</span>@endif</td>
                                <td>{{ $f->datefact ? date('d/m/Y', strtotime($f->datefact)) : '—' }}</td>
                                <td class="rg-num">{{ number_format($f->montfacture, 0, ',', '.') }}</td>
                                <td class="rg-num">{{ number_format($f->montant_regle, 0, ',', '.') }}</td>
                                <td class="rg-num rg-montant-rejet"><strong>{{ number_format($f->reste, 0, ',', '.') }}</strong></td>
                            </tr>
                        @endforeach
                        <tr>
                            <td><input class="form-check-input" type="radio" name="num_facture" id="cs_facture_nouvelle" value="{{ \App\Services\Caisse::NOUVELLE_FACTURE }}"></td>
                            <td colspan="5"><label for="cs_facture_nouvelle" style="cursor: pointer;"><strong>Nouvelle facture</strong><span class="rg-sous">Créée à l'enregistrement, avec le montant saisi</span></label></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
