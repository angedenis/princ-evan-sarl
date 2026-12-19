{{-- Bandeau de chiffres de la caisse : solde théorique et totaux du jour --}}
<div class="rg-kpis">
    <div class="rg-kpi cs-solde">
        <small>Solde de caisse (espèces)</small>
        <strong>{{ number_format($solde->solde, 0, ',', '.') }} F CFA</strong>
        <span>
            @if($solde->reference_date)
                Dernière clôture le {{ date('d/m/Y', strtotime($solde->reference_date)) }} : {{ number_format($solde->reference_montant, 0, ',', '.') }} F
            @else
                Aucune clôture de référence
            @endif
        </span>
    </div>
    <div class="rg-kpi cs-kpi-entree">
        <small>Entrées du jour</small>
        <strong>+ {{ number_format($totaux->entrees, 0, ',', '.') }} F</strong>
        <span>dont versé aux fonds maladie (net) : {{ number_format($totaux->fonds, 0, ',', '.') }} F</span>
    </div>
    <div class="rg-kpi cs-kpi-sortie">
        <small>Sorties du jour</small>
        <strong>− {{ number_format($totaux->sorties, 0, ',', '.') }} F</strong>
        <span>hors sorties automatiques des chèques et virements</span>
    </div>
    <div class="rg-kpi">
        <small>Reçu hors espèces</small>
        <strong>{{ number_format($totaux->hors_especes, 0, ',', '.') }} F</strong>
        <span>chèques, virements et mobile money du jour</span>
    </div>
</div>
