<div class="table-responsive">
    <table class="table table-sm table-striped">
        <thead>
            <tr>
                <th>Médicament</th>
                <th class="text-end">Quantité</th>
                <th class="text-end">Prix unitaire</th>
                <th class="text-end">Montant</th>
                <th class="text-end">Taux</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @forelse($medicaments as $medicament)
                @php
                    $montant = (float) ($medicament->qteserv ?? 0) * (float) ($medicament->prixuni ?? 0);
                    $total += $montant;
                @endphp
                <tr>
                    <td>{{ $medicament->pr_nom ?? $medicament->pr_code }}</td>
                    <td class="text-end">{{ number_format($medicament->qteserv ?? 0, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($medicament->prixuni ?? 0, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($montant, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($medicament->taux ?? 0, 0, ',', '.') }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Aucun médicament trouvé pour ce bon.</td>
                </tr>
            @endforelse
        </tbody>
        @if(!empty($medicaments) && count($medicaments) > 0)
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">Total</th>
                <th class="text-end">{{ number_format($total, 0, ',', '.') }}</th>
                <th></th>
            </tr>
        </tfoot>
        @endif
    </table>
</div>
