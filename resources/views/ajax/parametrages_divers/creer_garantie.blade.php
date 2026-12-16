@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Création d'une nouvelle garantie</h4>
                    <p class="card-text">Renseignez les informations de la garantie</p>
                </div>
                <div class="card-body">
                    <form id="formCreationGarantie" class="row g-3">
                        <div class="col-md-6">
                            <label for="libgaran_param" class="form-label"><strong>Libellé de la garantie :</strong></label>
                            <input type="text" id="libgaran_param" name="libgaran" class="form-control" placeholder="Ex: Consultation, Hospitalisation..." required>
                        </div>
                        <div class="col-md-3">
                            <label for="codgaran_param" class="form-label"><strong>Code garantie :</strong></label>
                            <div class="input-group">
                                <input type="text" id="codgaran_param" name="codgaran" class="form-control" placeholder="Ex: CONS, HOS..." required>
                                <button type="button" class="btn btn-outline-primary" id="btnGenererCodeGarantieParam">
                                    <i class="ti ti-wand"></i> Générer
                                </button>
                            </div>
                            <small class="form-text text-muted">Généré à partir du libellé</small>
                        </div>
                        <div class="col-md-3">
                            <label for="codtypgar_param" class="form-label"><strong>Type de garantie :</strong></label>
                            <select id="codtypgar_param" name="codtypgar" class="form-select" required>
                                <option value="">Chargement des types...</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="pratique_param" class="form-label"><strong>Pratique :</strong></label>
                            <select id="pratique_param" name="pratique" class="form-select" required>
                                <option value="">Sélectionnez</option>
                                <option value="OUI">OUI</option>
                                <option value="NON">NON</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="agemin_param" class="form-label"><strong>Âge minimum :</strong></label>
                            <input type="number" id="agemin_param" name="agemin" class="form-control" placeholder="0" min="0" max="120" value="0">
                        </div>
                        <div class="col-md-4">
                            <label for="agemax_param" class="form-label"><strong>Âge maximum :</strong></label>
                            <input type="number" id="agemax_param" name="agemax" class="form-control" placeholder="120" min="0" max="120" value="120">
                        </div>

                        <div class="col-12 text-center mt-4">
                            <button type="button" class="btn btn-secondary me-2" onclick="appelle_page('parametrages_divers')">
                                <i class="ti ti-arrow-left me-1"></i> Retour
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="ti ti-check me-1"></i> Créer la garantie
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Charger les types de garanties quand la page se charge
    $(document).ready(function() {
        $.ajax({
            url: '{{ route("recharger_types_garantie") }}',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(html){
                $('#codtypgar_param').html(html);
            },
            error: function(){
                $('#codtypgar_param').html('<option value="">Erreur de chargement</option>');
            }
        });
    });

    function genererCodeGarantieParam(){
        const lib = ($('#libgaran_param').val()||'').trim();
        if(!lib) return;
        let code = '';
        const lower = lib.toLowerCase();
        const map = {
            consultation:'CONS', hospitalisation:'HOS', chirurgie:'CHIR', dentaire:'DENT',
            optique:'OPTIQ', pharmacie:'PHA', examen:'EXAM', biologie:'B',
            imagerie:'RADIO', soin:'SOIN'
        };
        for(const k in map){
            if(lower.includes(k)){
                code = map[k];
                break;
            }
        }
        if(!code){
            const mots = lib.split(' ').filter(m=>m.length>0);
            code = (mots.length===1? mots[0].substring(0,4) : mots.map(m=>m[0]).join('').substring(0,4)).toUpperCase();
        }
        $('#codgaran_param').val(code);
    }
    $(document).on('click', '#btnGenererCodeGarantieParam', genererCodeGarantieParam);

    $('#formCreationGarantie').on('submit', function(e){
        e.preventDefault();
        const Toast = Swal.mixin({ toast:true, position:'center-center', showConfirmButton:true, timer:12000, timerProgressBar:true });
        const data = {
            libgaran: $('#libgaran_param').val().trim(),
            codgaran: $('#codgaran_param').val().trim(),
            codtypgar: $('#codtypgar_param').val(),
            pratique: $('#pratique_param').val(),
            agemin: $('#agemin_param').val()||0,
            agemax: $('#agemax_param').val()||120
        };
        if(!data.libgaran || !data.codgaran || !data.codtypgar || data.pratique===''){
            Toast.fire({icon:'error', title:"<font style='font-size:10pt;color:#073460'>Veuillez remplir tous les champs obligatoires.</font>"});
            return;
        }
        $.ajax({
            url: '{{ route("creer_garantie") }}',
            type: 'POST',
            data: data,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(resp){
                if(resp.success){
                    Toast.fire({icon:'success', title:"<font style='font-size:10pt;color:#073460'>Garantie créée avec succès !</font>"});
                    // Rediriger vers la page des paramétrages divers
                    setTimeout(function() {
                        appelle_page('parametrages_divers');
                    }, 1500);
                }else{
                    Toast.fire({icon:'error', title:"<font style='font-size:10pt;color:#073460'>"+(resp.message||'Erreur lors de la création de la garantie.')+"</font>"});
                }
            },
            error: function(){
                Toast.fire({icon:'error', title:"<font style='font-size:10pt;color:#073460'>Erreur serveur, veuillez réessayer.</font>"});
            }
        });
    });
</script>
@endsection
