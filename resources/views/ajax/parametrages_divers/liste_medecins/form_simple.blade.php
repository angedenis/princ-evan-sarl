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
            <i class='menu-icon tf-icons ti ti-stethoscope'></i> Liste simple des médecins par prestataire
        </div>
    </div>
    <div class="col-12">
        <div class="col-md-6">
            <label for="prestataire_simple" class="form-label" style="font-size: 12pt;"><strong>Prestataire * :</strong></label>
            <select id="prestataire_simple" class="select2 form-select form-select-lg">
                <option value="0">Sélectionnez un prestataire *</option>
                @foreach($presta as $value)
                    <option value="{{$value->codpresta}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2" style="margin-top:32px;">
            <button id="btn_valider_presta" class="btn btn-primary">Valider</button>
        </div>
        <div id="bloc-liste-medecins-simple" class="mt-4">
            <!-- La liste des médecins s'affichera ici -->
        </div>
    </div>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('#btn_valider_presta').click(function() {
        var codpresta = $('#prestataire_simple').val();
        if (codpresta == '0') {
            Swal.fire({
                icon: 'warning',
                title: 'Veuillez sélectionner un prestataire',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2500
            });
            return;
        }
        $.ajax({
            url: "{{ url('liste_medecins') }}",
            type: 'GET',
            data: { codpresta: codpresta },
            success: function(html) {
                // On extrait juste le tableau des médecins de la vue retournée
                var newDoc = $(html);
                var table = newDoc.find('.table-responsive').first();
                if(table.length > 0) {
                    $('#bloc-liste-medecins-simple').html(table);
                } else {
                    $('#bloc-liste-medecins-simple').html('<div class="alert alert-info">Aucun médecin trouvé pour ce prestataire.</div>');
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur lors du chargement',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3500
                });
            }
        });
    });
});
</script>
