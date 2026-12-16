<div class="amendment-table-scroll">
    <table id="div_tableau_affichage" class="table amendment-table">
        <thead>
            <tr>
                <th>Actions</th>
                <th>Date d’effet</th>
                <th>Date d’échéance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($donnees_avenant as $value)
            <tr>
                <td>
                    <div class="amendment-row-actions">
                        @if($value->actif == 1)
                        <button onclick="modifier_avenant('{{$value->numavt}}', '{{addslashes($value->actif)}}', '{{$value->dateff}}', '{{$value->datech}}', '{{$value->idenreg}}');" title="Modifier l’avenant" aria-label="Modifier l’avenant" type="button" class="amendment-icon-button">
                            <i class="tf-icons ti ti-edit"></i>
                        </button>
                        <button title="Imprimer l’avenant" aria-label="Imprimer l’avenant" type="button" class="amendment-icon-button">
                            <i class="tf-icons ti ti-printer"></i>
                        </button>
                        @else
                        <span class="amendment-status-inactive">Inactif</span>
                        @endif
                    </div>
                </td>
                <td>{{date_fr($value->dateff)}}</td>
                <td>{{date_fr($value->datech)}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<input type="hidden" id="numcli" value="{{$numcli ?? '0'}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#div_tableau_affichage').DataTable();
    });
</script>