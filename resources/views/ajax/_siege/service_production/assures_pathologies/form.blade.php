@php
    use App\Models\All_model; $all_model = new All_model();
@endphp
<div class="etat-patho-card" style="">
    <div class="etat-patho-header d-flex align-items-center mb-3">
        <span class="etat-patho-breadcrumb">
            <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #0d6efd;">
                Accueil
            </a> /
        </span>
        <span class="etat-patho-title"><i class='menu-icon tf-icons ti ti-plus'></i> {{$bandeau}}</span>
    </div>
    <div class="etat-patho-form-card">
        <div class="row align-items-end">
            <div class="col-md-5 mb-2">
                <label for="societe" class="form-label etat-patho-label">Société</label>
                <select id="societe" class="select2 form-select form-select-lg">
                    <option value="toutes_societes">Toutes les sociétés</option>
                    @foreach($client as $value)
                        <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
                    @endforeach
                </select>
            </div>
            <div id="div_btn_verif" class="col-md-5 mb-2">
                <button onclick="exporter_excel();" type="button" class="btn btn-lg btn-primary etat-patho-btn">Rechercher et afficher <i class="ti ti-download"></i></button>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_recherche_donnees_pathologie" value="{{('recherche_donnees_pathologie')}}">
<style>
.etat-patho-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 4px 24px rgba(7,52,96,0.10);
    border: 1.5px solid #5bccf6;
    padding: 2.2rem 2rem 2rem 2rem;
    margin: 0 auto 2.5rem auto;

    font-family: 'Segoe UI', Arial, sans-serif;
}
.etat-patho-header {
    border-bottom: 2px solid #e3eafc;
    padding-bottom: 0.7rem;

    display: flex;
    align-items: center;
    gap: 1.2rem;
}
.etat-patho-breadcrumb {
    font-size: 1rem;
    color: #5bccf6;
    font-weight: 600;
}
.etat-patho-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #073460;
}
.etat-patho-form-card {
    background: #fafdff;
    border-radius: 12px;
    border: 1px solid #e3eafc;
    padding: 1.5rem 1.2rem 1.2rem 1.2rem;
    margin-bottom: 1.5rem;
}
.etat-patho-label {
    font-weight: 600;
    color: #073460;
    margin-bottom: 0.4em;
}
.etat-patho-btn {
    font-size: 1.1rem;
    font-weight: 600;
    padding: 0.7em 2.2em;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(91,204,246,0.10);
    transition: background 0.2s, color 0.2s;
}
.etat-patho-btn:hover {
    background: #073460;
    color: #fff;
}
@media (max-width: 900px) {
    .etat-patho-card { padding: 1.2rem 0.7rem; }
    .etat-patho-title { font-size: 1.05rem; }
    .etat-patho-form-card { padding: 0.7rem 0.5rem; }
    .etat-patho-btn { font-size: 1rem; padding: 0.5em 1.2em; }
}
</style>
<script>
    function exporter_excel()
    {
        var societe = $('#societe').val();
        const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 15000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        $('#div_btn_verif').hide(80);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_recherche_donnees_pathologie").val(),
            data: { 'societe': societe },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $('#div_btn_verif').show(80);

                if($("#status").val() == 'succes')
                {
                    window.open($("#url_de_base").val() + 'assures_pathologies_chroniques', '_blank');
                }else
                {
                    Toast.fire({
                        icon: 'error',
                        title: 'Aucune donnée à afficher.'
                    });
                }
            },
            statusCode: {
                404: function() {
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }
</script>
