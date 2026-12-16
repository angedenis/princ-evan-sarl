<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Numéro de demande</th>
                <th>Date</th>
                <th>Matricule</th>
                <!--<th>Montant</th>-->
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ops as $op)
                <tr>
                    <td>{{ $op->numdemande }}</td>
                    <td>{{ $op->date_demande ?? '' }}</td>
                    <td>{{ $op->matricule ?? '' }}</td>
                    <!--<td>{{ number_format($op->montant ?? 0, 0, ',', '.') }} F.CFA</td>-->
                    <td>
                        <button class="btn btn-primary btn-sm" onclick="reimprimerOP('{{ $op->numdemande }}')">
                            <i class="ti ti-printer"></i> Réimprimer
                        </button>
                        <div class="text-muted" style="font-size:11px;">Déjà facturé, vous pouvez réimprimer l'état PDF</div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Aucune OP à réimprimer.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<script>
    function reimprimerOP(numdemande) {
        // À adapter selon votre logique de réimpression
        // Exemple : window.open('url_de_reimpression/' + numdemande, '_blank');
        alert('Réimpression de la demande ' + numdemande);
    }
</script>
