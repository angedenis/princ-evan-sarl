
@if(count($donnees) > 0)
<style>
    .pm-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .pm-wrap {
        overflow: auto;
        width: 100%;
        border-radius: 12px;
    }
    .pm-table thead th {
        background: #f1f5f9;
        color: #0f172a;
        font-weight: 700;
        border-bottom: 1px solid #e2e8f0;
    }
    .pm-table tbody tr:hover {
        background: #f8fafc;
    }
    .pm-soft-badge {
        background: #eff6ff;
        color: #1e3a8a;
        border-radius: 10px;
        font-weight: 700;
        font-size: 12pt;
        width: 100%;
    }
    .pm-alert {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
    }
</style>
<div class="pm-card pm-wrap">
    <div class="row card-header pm-wrap">
        <table id="tableau_details" class="table table-striped pm-table">
            <thead>
                <tr>
                    <th><strong>NOM DU MANDATE</strong></th>
                    <th><strong>PIECE D'IDENTITE</strong></th>
                    <th><strong>PRESTATAIRE</strong></th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees as $value)
                    @if(($value->nomproc)&&($value->nompresta))
                    <tr>
                        <td>{{$value->nomproc}}</td>
                        <td>
                            <span class="badge pm-soft-badge me-1">{{$value->cni}}</span>
                        </td>
                        <td>{{$value->nompresta ?? ''}}</td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tableau_details').DataTable();
    });
</script>
@endif

@if(count($donnees) === 0)
<div class="pm-alert d-flex align-items-center" role="alert">
    <span class="alert-icon text-info me-2">
    <i class="ti ti-info-circle ti-xs"></i>
    </span>
    Aucun mandaté trouvé.
</div>
@endif
