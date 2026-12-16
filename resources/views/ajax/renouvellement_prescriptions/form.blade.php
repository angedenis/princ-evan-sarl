
<style>
    .page-center-renouv {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f4f8fb;
        padding: 2em 0;
    }
    .renouv-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(32, 72, 112, 0.13);
        padding: 2.2em 2.5em 1.7em 2.5em;
        max-width: 900px;
        width: 100%;
        margin: 0 auto;
        border: 1.5px solid #5bccf6;
    }
    .renouv-header {
        display: flex;
        align-items: center;
        gap: 1em;
        margin-bottom: 1.5em;
        justify-content: center;
    }
    .renouv-header i {
        font-size: 2em;
        color: #5bccf6;
    }
    .renouv-header-title {
        font-size: 1.5em;
        font-weight: 700;
        color: #073460;
    }
    .renouv-table-wrapper {
        overflow-x: auto;
    }
    #tableau {
        background: #fafdff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(32, 72, 112, 0.07);
        margin-bottom: 0;
    }
    #tableau th, #tableau td {
        text-align: center;
        vertical-align: middle;
    }
    #tableau tbody tr {
        transition: background 0.2s;
    }
    #tableau tbody tr:hover {
        background: #e0f7fa;
    }
    .btn-renouv-action {
        margin-bottom: 5px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1em;
        padding: 0.4em 1.2em;
    }
    @media (max-width: 900px) {
        .renouv-card { padding: 1.2em 0.5em; }
        .renouv-header-title { font-size: 1.1em; }
    }
</style>

<div class="page-center-renouv">
    <div class="renouv-card">
        <div class="renouv-header">
            <i class="ti ti-refresh"></i>
            <span class="renouv-header-title">{{$bandeau}}</span>
        </div>
        <div class="renouv-table-wrapper">
            <table id="tableau" class="table table-striped">
                <thead>
                    <tr>
                        <th></th>
                        <th><strong>ASSURÉ</strong></th>
                        <th><strong>CONTACT</strong></th>
                        <th><strong>CLIENT</strong></th>
                        <th><strong>DATE</strong></th>
                    </tr>
                </thead>
                <tbody style="font-size: 10pt;">
                    @foreach($donnees_renouvellement_prescription as $value)
                        <tr>
                            <td>
                                <button title="Afficher les détails" onclick="offcanvas_universel('details_renouvellement_prescriptions', '{{$value->matricule}}', '{{$value->date}}');" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd" type="button" class="btn btn-warning btn-renouv-action waves-effect">
                                    <i class="tf-icons ti ti-list ti-xs me-1"></i> Prescriptions
                                </button>
                            </td>
                            <td>{{$value->matricule}} - {{$value->nomassure}}</td>
                            <td>{{$value->tel}}</td>
                            <td>{{$value->nomcli}}</td>
                            <td>{{date_fr($value->date)}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
</script>

<script>
    function recherche_les_colonnes()
    {
        var table = $("#table").val();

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

        if (table.replace(/\s+/g, '') == '0')
        {
            return;
        }

        $("#div_rechercher_valeur").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_recherche_les_colonnes").val(),
            data: { 'table': table },
            type: 'post',
            success: function(response) {
                $("#div_retour").html('');
                $("#colonne").html(response);
                $("#div_rechercher_valeur").show(150);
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

    function rechercher_valeur_dans_la_bd()
    {
        var table = $("#table").val();
        var colonne = $("#colonne").val();
        var valeur_a_rechercher = $("#valeur_a_rechercher").val();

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

        if (table.replace(/\s+/g, '') == '0')
        {
            $('#table').focus();
            $('html, body').animate({ scrollTop: $('#table').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner une table svp.</font>'
            })
            return;
        }

        if (valeur_a_rechercher.replace(/\s+/g, '') == '')
        {
            $('#valeur_a_rechercher').focus();
            $('html, body').animate({ scrollTop: $('#valeur_a_rechercher').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la valeur à rechercher.</font>'
            })
            return;
        }

        $("#div_rechercher_valeur").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_rechercher_valeur_dans_la_bd").val(),
            data: { 'table': table, 'colonne': colonne, 'valeur_a_rechercher': valeur_a_rechercher },
            type: 'post',
            success: function(response) {
                $("#div_rechercher_valeur").show(150);
                $("#div_retour").html(response);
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
