@php
    $f = fn ($n) => number_format((int) $n, 0, ',', '.');
    $p = $q->paiement;
@endphp

<div class="rg-card">
    <div class="rg-card-head">
        <div class="rg-icone"><i class="ti ti-receipt"></i></div>
        <div>
            <h2>Règlement {{ $q->numregle }}</h2>
            <span>{{ $q->codpresta }} · {{ $q->individuel ? 'Remboursement individuel' : $q->beneficiaire }} · Consommations de {{ $periode_libelle ?: '—' }}</span>
        </div>
        <div class="rg-head-fin">
            <span>Montant de la quittance</span>
            <h2>{{ $f($q->total_paye) }} F CFA</h2>
        </div>
    </div>
    <div class="rg-card-body">
        <!-- Statuts -->
        <div class="rg-statuts" style="margin-bottom: 16px;">
            <span class="rg-statut rg-statut--ok"><i class="ti ti-circle-check"></i> Validé{{ $q->validateur ? ' par '.$q->validateur : '' }}{{ $q->date_validation ? ' le '.date('d/m/Y', strtotime($q->date_validation)) : '' }}</span>
            @if($p)
                <span class="rg-statut rg-statut--ok"><i class="ti ti-cash"></i> Payé par {{ mb_strtolower($p->libelle) }} · {{ $p->reference }}{{ $p->date ? ' · '.date('d/m/Y', strtotime($p->date)) : '' }}</span>
            @else
                <span class="rg-statut rg-statut--attente"><i class="ti ti-hourglass"></i> Paiement pas encore enregistré</span>
            @endif
            @if($q->deja_imprimee)
                <span class="rg-statut rg-statut--info"><i class="ti ti-printer"></i> Déjà imprimée : la prochaine impression portera « DUPLICATA »</span>
            @endif
        </div>

        @if($q->ecart !== 0)
            <div class="rg-alerte rg-alerte--rouge">
                <i class="ti ti-alert-triangle"></i>
                <div>
                    <strong>Écart de {{ $f(abs($q->ecart)) }} F CFA entre le montant validé et le détail des bons.</strong><br>
                    La quittance porte le montant validé ({{ $f($q->total_paye) }} F CFA), qui est celui du règlement.
                    Vérifiez la liquidation des sinistres concernés avant de la faire signer :
                    {{ $q->lignes->where('ecart', '!=', 0)->pluck('numrecep')->implode(', ') }}.
                </div>
            </div>
        @endif

        <!-- Indicateurs -->
        <div class="rg-kpis">
            <div class="rg-kpi"><small>Sociétés · bons</small><strong>{{ $q->societes->count() }} · {{ $q->nb_bons }}</strong></div>
            <div class="rg-kpi"><small>Total déposé</small><strong>{{ $f($q->total_depose) }}</strong></div>
            <div class="rg-kpi rg-kpi--rejet"><small>Exclu ({{ $q->nb_exclus }} bon(s))</small><strong>{{ $f($q->total_exclu) }}</strong></div>
            <div class="rg-kpi rg-kpi--net"><small>Net payé (F CFA)</small><strong>{{ $f($q->total_paye) }}</strong></div>
        </div>

        <!-- Bénéficiaire -->
        <div class="rg-panel">
            <p class="rg-panel-titre"><i class="ti ti-user-check"></i> Bénéficiaire de la quittance</p>
            <div class="rg-beneficiaire">
                <div><small>{{ $q->individuel ? 'Assuré principal' : 'Prestataire' }}</small><strong>{{ $q->beneficiaire ?: '—' }}</strong></div>
                <div><small>Pour le compte de</small><strong>{{ \Illuminate\Support\Str::limit($q->societes->implode(', '), 120) }}</strong></div>
                <div><small>{{ $p ? $p->reference_libelle : 'Règlement' }}</small><strong>{{ $p ? $p->reference.($p->precision ? ' · '.$p->precision : '') : 'À enregistrer dans « Règlement des factures »' }}</strong></div>
            </div>
        </div>

        <!-- Impressions -->
        <div class="rg-panel">
            <p class="rg-panel-titre"><i class="ti ti-printer"></i> Impressions</p>
            <div class="rg-actions">
                <a class="rg-action rg-action--principal" target="_blank" href="{{ url('imprime_quittance_reglement/'.$q->numregle) }}" id="lien_imprime_quittance">
                    <i class="ti ti-receipt"></i>
                    <span><strong>{{ $q->deja_imprimee ? 'Réimprimer la quittance (duplicata)' : 'Imprimer la quittance' }}</strong><span>À faire signer par le bénéficiaire</span></span>
                </a>
                <a class="rg-action" target="_blank" href="{{ url('imprime_liste_totale_des_bons/'.$q->numregle) }}">
                    <i class="ti ti-list-details"></i>
                    <span><strong>Liste totale des bons</strong><span>{{ $q->nb_bons }} bon(s)</span></span>
                </a>
                <a class="rg-action" target="_blank" href="{{ url('imprime_liste_des_bons_avec_exclusion/'.$q->numregle) }}">
                    <i class="ti ti-file-alert"></i>
                    <span><strong>Bons avec exclusion</strong><span>{{ $q->nb_exclus }} bon(s) · {{ $f($q->total_exclu) }} F CFA</span></span>
                </a>
            </div>
        </div>
    </div>
</div>

