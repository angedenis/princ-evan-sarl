<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12 mb-4">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <span class="text-muted fw-light">
                <a onclick="appelle_page('parametrages_divers')" style="cursor: pointer; color: #2f1c9c;">
                    <strong>Paramétrages divers</strong>
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-user-check'></i> Validation des médecins inactifs
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <label for="presta_select" class="form-label">Prestataire *</label>
        <select id="presta_select" class="form-select">
            <option value="">Sélectionnez un prestataire</option>
            @foreach($presta as $value)
                <option value="{{$value->codpresta}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
            @endforeach
        </select>
    </div>
    <div id="bloc-liste-inactifs" class="mt-4"></div>
</div>
<script>
$(document).ready(function() {
    $('#presta_select').change(function() {
        var codpresta = $(this).val();
        if (!codpresta) {
            $('#bloc-liste-inactifs').html('');
            return;
        }
        $.ajax({
            url: "{{ url('liste_medecins_inactifs') }}",
            type: 'GET',
            data: { codpresta: codpresta },
            success: function(html) {
                $('#bloc-liste-inactifs').html(html);
            },
            error: function() {
                $('#bloc-liste-inactifs').html('<div class="alert alert-danger">Erreur lors du chargement.</div>');
            }
        });
    });
});
function validerMedecin(id) {
    $.ajax({
        url: "{{ url('valider_medecin') }}",
        type: 'POST',
        data: { id: id, _token: '{{ csrf_token() }}' },
        success: function() {
            Swal.fire({
                icon: 'success',
                title: 'Médecin activé',
                showConfirmButton: false,
                timer: 1500
            });
            $('#presta_select').trigger('change');
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Erreur lors de la validation',
                showConfirmButton: false,
                timer: 1500
            });
        }
    });
}
</script>
