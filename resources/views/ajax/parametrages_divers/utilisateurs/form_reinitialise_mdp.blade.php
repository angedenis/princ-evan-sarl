
<style>
    .modern-breadcrumb-mdp {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1.1em 1.5em 1.1em 1.2em;
        margin-bottom: 1.2em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        display: flex;
        align-items: center;
        gap: 0.7em;
        font-size: 1.08em;
    }
    .modern-breadcrumb-mdp a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-mdp a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-mdp {
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.2em 1.2em 1.2em 1.2em;
        border-top: 4px solid #58b8e5;
        border-bottom: 2px solid #58b8e5;
        border-left: 2px solid #58b8e5;
        border-right: 2px solid #58b8e5;
        transition: box-shadow 0.18s;
    }
    .modern-card-mdp:hover {
        box-shadow: 0 12px 36px 0 rgba(44, 62, 80, 0.18);
    }
    .modern-table-mdp {
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
        background: #f8fafc;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        margin-bottom: 0;
    }
    .modern-table-mdp th {
        background-color: #38bdf8;
        color: #fff;
        font-weight: 700;
        font-size: 1.05em;
        border: none;
        padding: 0.7em 0.5em;
    }
    .modern-table-mdp td {
        background: #fff;
        color: #334155;
        font-size: 1.03em;
        border: none;
        padding: 0.7em 0.5em;
        vertical-align: middle;
    }
    .modern-table-mdp tr {
        border-bottom: 1px solid #e2e8f0;
    }
    .modern-btn-mdp-reset {
        background: #22c55e;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.5em 1.1em;
        margin-bottom: 0.2em;
    }
    .modern-btn-mdp-reset:hover {
        background: #22c55e;
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    @media (max-width: 700px) {
        .modern-breadcrumb-mdp {
            font-size: 0.98em;
            padding: 0.7em 0.7em 0.7em 0.7em;
        }
        .modern-card-mdp {
            padding: 0.5em 0.2em 0.5em 0.2em;
        }
        .modern-table-mdp th, .modern-table-mdp td {
            font-size: 0.98em;
            padding: 0.4em 0.2em;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6 mb-4"   style="width: 100%;">
            <div class="modern-breadcrumb-mdp">
                <a onclick="appelle_page('accueil')">Accueil</a> /
                <a onclick="appelle_page('parametrages_divers')"><strong>Paramétrages divers</strong></a> /
                <span style="color:#2f1c9c;"><i class="menu-icon tf-icons ti ti-plus"></i> {{@$bandeau}}</span>
            </div>
        </div>
        <div style="text-align: left; display: flex; gap: 1em;" class="col-md-6 mb-4">
            <button type="button" onclick="appelle_page('creer_utilisateurs');" class="btn btn-warning" style="border-radius:8px; font-weight:600;">
                <i class="menu-icon tf-icons ti ti-list"></i> Ajouter un utilisateur
            </button>
            <button type="button" onclick="reinitialiser_mdp_global();" class="btn btn-danger" style="border-radius:8px; font-weight:600;">
                <i class="menu-icon tf-icons ti ti-rotate-clockwise"></i> Réinitialiser tous les mots de passe
            </button>
        </div>
    <script>
    function reinitialiser_mdp_global() {
        Swal.fire({
            title: 'Êtes-vous sûr ?',
            html: "<b>Tous les mots de passe utilisateurs seront réinitialisés à <span style='color:red;'>0000</span> !<br>Cette action est irréversible.</b>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Oui, réinitialiser',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                $(".btn_afficher").hide(100);
                $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
                $.ajax({
                    url: 'reinitialiser_mdp_global',
                    type: 'post',
                    data: {},
                    success: function(response) {
                        $("#div_retour").html(response);
                        $(".btn_afficher").show(100);
                        Swal.fire({
                            icon: 'success',
                            title: 'Tous les mots de passe ont été réinitialisés à 0000.'
                        });
                    },
                    error: function() {
                        $("#div_retour").html("");
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur lors de la réinitialisation globale.'
                        });
                    }
                });
            }
        });
    }
    </script>
    </div>
    <div class="col-12">
        <div class="modern-card-mdp">
            <div class="card-body">
                <h5 class="card-title"><strong>Liste des utilisateurs</strong></h5>
                <div class="table-responsive">
                    <table id="table-utilisateurs" class="modern-table-mdp">
                        <thead>
                            <tr>
                                <th>Login</th>
                                <th>Prestataire</th>
                                <th style="width: 1%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(($utilisateurs ?? []) as $value)
                            <tr>
                                <td>{{$value->user_username}}</td>
                                <td>{{ ($presta_map[$value->user_codpresta] ?? $value->user_codpresta) }}</td>
                                <td>
                                    <button type="button" class="modern-btn-mdp-reset" onclick="reinitialiser_mdp_row('{{$value->user_username}}','{{$value->user_codpresta}}')">
                                        Réinitialiser
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_reinitialiser_mdp" value="{{('reinitialiser_mdp')}}">
<input type="hidden" id="login" value="">
<input type="hidden" id="prestataire" value="0">
<script>
    // ...existing code...
</script>

<div id="div_retour" class="col-12"></div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_reinitialiser_mdp" value="{{('reinitialiser_mdp')}}">
<input type="hidden" id="login" value="">
<input type="hidden" id="prestataire" value="0">

<script>
    function reinitialiser_mdp()
    {
        var login = $("#login").val();
        var prestataire = $("#prestataire").val();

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

        if (login.replace(/\s+/g, '') == '') {
            $("#login").focus();
            $('html, body').animate({ scrollTop: $('#login').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Entrez le login svp.</font>'
            })
            return;
        }

        if (prestataire.replace(/\s+/g, '') == '0') {
            $("#prestataire").focus();
            $('html, body').animate({ scrollTop: $('#prestataire').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le prestataire svp.</font>'
            })
            return;
        }

        $(".btn_afficher").hide(100);
        var url = $("#action_reinitialiser_mdp").val();
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: url,
            data: {
                    'prestataire': prestataire,
                    'login': login
                  },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $(".btn_afficher").show(100);
                if ($("#status").val() == 'erreur') {
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })
                    return;
                }

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Le compte a été réinitialisé avec succès.<br>Le login à utiliser est <span style="color: red;">' + login + '</span>. <br>Le mot de passe par défaut à utiliser est <span style="color: red;">0000</span>.<br>Après la première connexion avec ce compte, le logiciel demandera à l\'utilisateur de changer le mot de passe par défaut.</font>'
                })
            },
            statusCode: {
                404: function() {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
                        showConfirmButton: true,
                        timer: 15000,
                    })
                    return;
                }
            },
            error: function(x, xs, xt) {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        });
    }
    function reinitialiser_mdp_row(login, prestataire) {
        $("#login").val(login);
        $("#prestataire").val(prestataire).trigger('change');
        reinitialiser_mdp();
    }

    $(document).ready(function(){
        if ($.fn.DataTable) {
            $('#table-utilisateurs').DataTable({
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                order: [],
                columnDefs: [
                    { targets: 2, orderable: false, searchable: false }
                ],
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-md-end"f>><"table-responsive"t><"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                language: {
                    lengthMenu: 'Afficher _MENU_ entrées',
                    search: 'Rechercher:',
                    zeroRecords: 'Aucun enregistrement correspondant',
                    info: 'Affichage de _START_ à _END_ sur _TOTAL_ entrées',
                    infoEmpty: 'Affichage de 0 à 0 sur 0 entrée',
                    infoFiltered: '(filtré de _MAX_ entrées au total)',
                    paginate: { first: 'Premier', last: 'Dernier', next: 'Suivant', previous: 'Précédent' }
                }
            });
        }
    });
</script>
