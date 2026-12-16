<form id="formModificationEmprunt" method="POST" onsubmit="return soumettreModificationEmprunt({{ $emprunt->idemprunt }});">
    @csrf
    <div class="mb-3">
        <label for="delai_emprunt" class="form-label">Délai d'emprunt</label>
        <input type="text" class="form-control" id="delai_emprunt" name="delai_emprunt" value="{{ $emprunt->delai_emprunt }}">
    </div>
    <div class="mb-3">
        <label for="date_retour_prevu" class="form-label">Date retour prévu</label>
        <input type="date" class="form-control" id="date_retour_prevu" name="date_retour_prevu" value="{{ $emprunt->date_retour_prevu }}">
    </div>
    <input type="hidden" id="idemprunt_hidden" name="idemprunt" value="{{ $emprunt->idemprunt }}">
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>
<!-- Toast de succès Bootstrap -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="toastSucces" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastSuccesMessage">
                Succès !
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<script>
function soumettreModificationEmprunt() {
    var form = $('#formModificationEmprunt');
    var idemprunt = $('#idemprunt_hidden').val();
    var url = "{{ url('emprunt_document/modifier/__IDEMPRUNT__') }}".replace('__IDEMPRUNT__', idemprunt);
    console.log('ID:', idemprunt, 'URL:', url);
    $.ajax({
        url: url,
        type: 'POST',
        data: form.serialize(),
        success: function(response) {
            $('#modalModificationEmprunt').modal('hide');
            afficherToastSucces('Modification enregistrée avec succès !');
            // Rafraîchir la liste après succès
            if (typeof appelle_page === 'function') {
                appelle_page('afficher_liste_emprunts_documents', '', 'non');
            } else if ($.fn.DataTable && $('#tableau').length) {
                $('#tableau').DataTable().ajax ? $('#tableau').DataTable().ajax.reload(null, false) : location.reload();
            } else {
                location.reload();
            }
            // Pour debug :
            // alert('Réponse : ' + JSON.stringify(response));
        },
        error: function() {
            alert('Erreur lors de la modification.');
        }
    });
    return false;
}
</script>
<script>
function afficherToastSucces(message) {
    $('#toastSuccesMessage').text(message);
    var toast = new bootstrap.Toast(document.getElementById('toastSucces'));
    toast.show();
}
</script>
