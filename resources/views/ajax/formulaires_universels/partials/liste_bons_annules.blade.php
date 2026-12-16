@if(!empty($bons))
    <div class="table-responsive">
        <table id="tableau_bons_annules" class="table table-striped mb-0" style="width:100%;">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Numéro</th>
                    <th>Date annulation</th>
                    <th>Motif</th>
                    <th>Utilisateur</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bons as $bon)
                    <tr>
                        <td><span class="badge bg-label-primary">{{ $bon->type }}</span></td>
                        <td><strong>{{ $bon->numero }}</strong></td>
                        <td>{{ !empty($bon->date_annule) ? date_fr($bon->date_annule) : '' }}</td>
                        <td>{{ $bon->motif ?? '' }}</td>
                        <td>{{ $bon->user_annule ?? '' }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-success" title="Restaurer ce bon" aria-label="Restaurer le bon {{ $bon->numero }}" onclick="restaurer_bon_annule('{{ $bon->numero }}','{{ $bon->table_name }}')">
                                <i class="ti ti-refresh me-1" aria-hidden="true"></i> Restaurer
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        $(document).ready(function() {
            var table = $('#tableau_bons_annules');
            if (table.length && !$.fn.DataTable.isDataTable(table[0])) {
                table.DataTable({
                    order: [[2, 'desc']],
                    pageLength: 10,
                    language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json' }
                });
            }
        });
    </script>
@else
    <div class="annule-empty-state" role="status">
        <i class="ti ti-archive-off" aria-hidden="true"></i>
        <span>Aucun bon annulé à afficher.</span>
    </div>
@endif
