<style>
    .modern-card-reseau {
        border: none;
        border-radius: 18px;
        background: linear-gradient(120deg, #f8fbff 80%, #e3f0fa 100%);
        box-shadow: 0 4px 24px 0 rgba(88,184,229,0.13), 0 1.5px 8px 0 rgba(40,40,40,0.08);
        padding: 2.5rem 2.2rem 2.2rem 2.2rem;
        margin-bottom: 2rem;
        transition: box-shadow 0.2s;
    }
    .modern-card-reseau:hover {
        box-shadow: 0 8px 32px 0 rgba(88,184,229,0.18), 0 2px 12px 0 rgba(40,40,40,0.12);
    }
    .modern-label-reseau {
        font-size: 1.08rem;
        font-weight: 600;
        color: #2f1c9c;
        margin-bottom: 0.2rem;
    }
    .modern-section-reseau {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.10);
        padding: 1.2rem 1.2rem 0.7rem 1.2rem;
        margin-bottom: 1.2rem;
        border: 1.5px solid #e3e8f7;
    }
    .modern-btn-row-reseau {
        display: flex;
        gap: 1.2rem;
        justify-content: center;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .modern-btn-reseau {
        min-width: 180px;
        font-size: 1.08rem;
        font-weight: 600;
        border-radius: 8px;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.13);
        padding: 0.7rem 1.2rem;
        transition: background 0.18s, color 0.18s;
    }
    .modern-btn-reseau-success {
        background: #4ed19c;
        color: #fff;
        border: none;
    }
    .modern-btn-reseau-success:hover {
        background: #4ed19c;
        color: #fff;
    }
    .modern-btn-reseau-cancel {
        background: #e55a58;
        color: #fff;
        border: none;
    }
    .modern-btn-reseau-cancel:hover {
        background: #e55a58;
        color: #fff;
    }
    @media (max-width: 900px) {
        .modern-card-reseau { padding: 1.2rem 0.5rem; }
        .modern-section-reseau { padding: 0.7rem 0.5rem; }
        .modern-btn-reseau { min-width: 120px; font-size: 0.98rem; }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-2">
        <div class="col-md-8 mb-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background: none; padding: 0; margin-bottom: 0;">
                    <li class="breadcrumb-item"><a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #2f1c9c;">Accueil</a></li>
                    <li class="breadcrumb-item"><a onclick="appelle_page('parametrages_divers')" style="cursor: pointer; color: #2f1c9c;"><strong>Paramétrages divers</strong></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><i class='menu-icon tf-icons ti ti-share'></i> {{@$bandeau}}</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <button type="button" class="btn btn-primary d-none" id="btnVoirPrestataires" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                <i class='ti ti-list'></i> Voir la liste des prestataires
            </button>
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-reseau">
            <div class="modern-section-reseau">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="type_reseau" class="modern-label-reseau">Type de réseau *</label>
                        <select id="type_reseau" class="select2 form-select form-select-lg">
                            <option value="0">Sélectionnez</option>
                            <option value="dedie">Réseau dédié</option>
                            <option value="non_dedie">Réseau non dédié</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="client" class="modern-label-reseau">Société *</label>
                        <select onchange="recherche_les_produits();" id="client" class="select2 form-select form-select-lg">
                            <option value="0">Sélectionnez</option>
                            @foreach($client_portefeuille as $value)
                            <option value="{{$value->numcli}}">{{$value->numcli}} - {{$value->nomcli}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="produits" class="modern-label-reseau">Produits *</label>
                        <div class="select2-primary">
                            <div class="position-relative">
                                <select id="produits" class="select2 form-select select2-hidden-accessible" multiple=""></select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modern-section-reseau" style="background: #f8fbff;">
                <div class="row align-items-center g-2">
                    <div class="col-md-5 text-center">
                        <label style="font-size: 1.15rem; font-weight: 700; color: #2f1c9c;">Délai de règlement des factures :</label>
                    </div>
                    <div class="col-md-2">
                        <input autocomplete="off" style="font-size: 1.15rem; font-weight: 900; color: #e55a58; text-align: center;" class="form-control" type="text" name="delai_reglement" id="delai_reglement" placeholder="Délai">
                    </div>
                    <div class="col-md-5 text-center">
                        <label style="font-size: 1.15rem; color: #2f1c9c;">(Jours après le dépôt des factures)</label>
                    </div>
                </div>
            </div>
            <div class="modern-section-reseau">
                <div style="overflow:auto; width:100%; height: 400px; border-radius:5px">
                    <div class="card-datatable text-nowrap">
                        <div class="alert alert-info align-items-center" role="alert">
                            <div class="row">
                                <div class="col-md-4">
                                    <span class="alert-icon text-info me-2">
                                        <i class="ti ti-plus ti-xs"></i>
                                    </span>
                                    <strong>Sélectionnez les prestataires concernées svp.</strong>
                                </div>
                            </div>
                        </div>
                        <table id="tableau_presta" class="table table-striped" style="width:100%;">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th><strong><center>Prestataire</center></strong></th>
                                    <th><strong><center>Niveau</center></strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($presta as $value)
                                <tr>
                                    <td>
                                        <label class="switch switch-primary">
                                            <input onclick="ajoute_presta();" type="checkbox" class="switch-input coche_presta" value="{{$value->codpresta}}">
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on">
                                                    <i class="ti ti-check"></i>
                                                </span>
                                                <span class="switch-off">
                                                    <i class="ti ti-x"></i>
                                                </span>
                                            </span>
                                        </label>
                                    </td>
                                    <td width="70%">
                                        {{$value->codpresta}} - {{$value->nompresta}}
                                    </td>
                                    <td>
                                        {{$value->numniv}}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modern-section-reseau" style="background: #f3f3f3;">
                <div class="modern-btn-row-reseau">
                    <button onclick="enregistrer_reseau_dedie();" type="button" class="modern-btn-reseau modern-btn-reseau-success waves-effect waves-light">
                        Enregistrer l'opération <i class="ti ti-check me-1"></i>
                    </button>
                    <button onclick="appelle_page('parametrages_divers');" type="button" class="modern-btn-reseau modern-btn-reseau-cancel waves-effect waves-light">
                        Annuler <i class="ti ti-x me-1"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_recherche_les_produits" value="{{('recherche_les_produits')}}">
<input type="hidden" id="action_enregistrer_reseau_dedie" value="{{('enregistrer_reseau_dedie')}}">
<input type="hidden" id="route_liste_prestataires_reseau" value="{{ route('liste_prestataires_reseau') }}">

<script>

    // Variables globales pour suivre les prestataires déjà dans le réseau
    var prestataires_reseau_actuels = [];
    var mode_update = false;

    $(document).ready(function() {
        $('#tableau_presta').DataTable({
            "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "Tout afficher"] ],
            "pageLength": -1
        });
        // Cacher le bouton par défaut au chargement
        $('#btnVoirPrestataires').addClass('d-none');
        // Evaluer l'état initial
        verifier_affichage_bouton_prestataires();
        // Charger les prestataires du réseau si société/type réseau changés
        $('#type_reseau, #client').on('change', charger_prestataires_reseau);
        // Sur changement de coche prestataire, vérifier si on doit passer en mode update
        $(document).on('change', '.coche_presta', function() {
            verifier_mode_update();
        });
        // Sur changement de produit (select2), recharger les prestataires réseau
        $('#produits').on('change', function() {
            charger_prestataires_reseau();
        });
    });

    function recherche_les_produits()
    {
        var client = $('#client').val();
        $("#produits").html('');
        // Masquer le bouton pendant le chargement
        $('#btnVoirPrestataires').addClass('d-none');
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_recherche_les_produits").val(),
            data: {'client': client},
            type: 'post',
            success: function(response) {
                $("#produits").html(response);
                $("#div_retour").html('');
                verifier_affichage_bouton_prestataires();
                // Réinitialiser le select2 si utilisé
                if ($.fn.select2) {
                    $('#produits').select2();
                }
                // Après chargement des produits, recharger les prestataires du réseau
                charger_prestataires_reseau();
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

    // Fonction pour charger les prestataires du réseau (dédié ou non dédié) et cocher automatiquement
    function charger_prestataires_reseau() {
        var type_reseau = $('#type_reseau').val();
        var client = $('#client').val();
        var produits = $('#produits').val();
        // Sécuriser pour toujours avoir un tableau
        if (!Array.isArray(produits)) {
            if (typeof produits === 'string' && produits !== '') {
                produits = [produits];
            } else {
                produits = [];
            }
        }
        if(type_reseau && type_reseau !== '0' && client && client !== '0' && produits.length > 0) {
            // Appel AJAX pour récupérer les prestataires du réseau
            $.ajax({
                url: $('#route_liste_prestataires_reseau').val(),
                data: {
                    'type_reseau': type_reseau,
                    'client': client,
                    'produits': produits
                },
                type: 'post',
                success: function(response) {
                    // Gérer le cas où la réponse est un objet JSON avec clé 'prestataires'
                    var codes = [];
                    try {
                        var data = (typeof response === 'string') ? JSON.parse(response) : response;
                        if (Array.isArray(data)) {
                            codes = data;
                        } else if (data && Array.isArray(data.prestataires)) {
                            // Si la réponse est du type {success:true, prestataires:[{codpresta:...}]}
                            codes = data.prestataires.map(function(p){ return p.codpresta; });
                        } else if (Array.isArray(data)) {
                            codes = data;
                        }
                    } catch(e) {
                        codes = [];
                    }
                    prestataires_reseau_actuels = codes;
                    console.log('Prestataires réseau reçus:', prestataires_reseau_actuels);
                    // Cocher les cases correspondantes
                    $('.coche_presta.switch-input').each(function() {
                        var code = $(this).val();
                        var doit_cocher = prestataires_reseau_actuels.includes(code);
                        console.log('Code case à cocher:', code, 'Présent dans réseau:', doit_cocher);
                        $(this).prop('checked', doit_cocher).trigger('change');
                    });
                    // Mettre à jour le mode du bouton
                    verifier_mode_update();
                },
                error: function() {
                    prestataires_reseau_actuels = [];
                }
            });
        } else {
            // Si pas tous les champs, décocher tout
            $('.coche_presta').prop('checked', false);
            prestataires_reseau_actuels = [];
            verifier_mode_update();
        }
    }

    // Vérifie si on doit passer en mode "Mettre à jour" (si on décoche un prestataire du réseau)
    function verifier_mode_update() {
        var maj = false;
        $('.coche_presta').each(function() {
            var code = $(this).val();
            if(prestataires_reseau_actuels.includes(code) && !$(this).is(':checked')) {
                maj = true;
            }
        });
        if(maj) {
            mode_update = true;
            $(".modern-btn-reseau-success").html("Mettre à jour <i class='ti ti-refresh me-1'></i>");
        } else {
            mode_update = false;
            $(".modern-btn-reseau-success").html("Enregistrer l'opération <i class='ti ti-check me-1'></i>");
        }
    }

    function verifier_affichage_bouton_prestataires()
    {
        var client = $('#client').val();
        if (client && client !== '0')
        {
            $('#btnVoirPrestataires').removeClass('d-none');
        }
        else
        {
            $('#btnVoirPrestataires').addClass('d-none');
        }
    }

    $('#type_reseau').on('change', verifier_affichage_bouton_prestataires);
    $('#client').on('change', verifier_affichage_bouton_prestataires);
    $('#produits').on('change', verifier_affichage_bouton_prestataires);

    donnees_tableau_presta = [];

    function ajoute_presta()
    {
        var coche_presta = $('.coche_presta');
        var prestataires_selectionnes = "";
        donnees_tableau_presta = [];
        coche_presta.each(function() {
            if ($(this).is(':checked'))
            {
                prestataires_selectionnes = $(this).val();
                donnees_tableau_presta.push(prestataires_selectionnes);
            }
        });
    }

    function enregistrer_reseau_dedie()
    {
        var type_reseau = $('#type_reseau').val();
        var client = $('#client').val();
        var produits = $('#produits').val();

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

        if(type_reseau == '0')
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le type de réseau svp.</font>'
                })
            $("#type_reseau").focus();
            return;
        }

        if(client == '0')
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le client svp.</font>'
                })
            $("#client").focus();
            return;
        }

        if(produits == '')
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez les produits svp.</font>'
                })
            $("#client").focus();
            return;
        }

        // Autoriser la suppression totale même si aucun prestataire n'est coché
        if(donnees_tableau_presta == '' && !(mode_update && prestataires_reseau_actuels.length > 0))
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Cochez les prestataires svp.</font>'
                })
            return;
        }

        // Calculer les ajouts et suppressions si mode update
        var prestataires_a_ajouter = [];
        var prestataires_a_supprimer = [];
        if(mode_update) {
            // Prestataires décochés qui étaient dans le réseau
            $('.coche_presta').each(function() {
                var code = $(this).val();
                if(prestataires_reseau_actuels.includes(code) && !$(this).is(':checked')) {
                    prestataires_a_supprimer.push(code);
                }
                if(!prestataires_reseau_actuels.includes(code) && $(this).is(':checked')) {
                    prestataires_a_ajouter.push(code);
                }
            });
        } else {
            // Mode normal : tout ce qui est coché est à ajouter
            prestataires_a_ajouter = donnees_tableau_presta;
        }

        $("#btn_afficher").hide(80);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_enregistrer_reseau_dedie").val(),
            data: {
                    'prestataires': prestataires_a_ajouter,
                    'prestataires_a_supprimer': prestataires_a_supprimer,
                    'produits': produits,
                    'type_reseau': type_reseau,
                  },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
                })

                appelle_page('reseau_dedie');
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

<script>
    $('#btnVoirPrestataires').on('click', function(){
        var type_reseau = $('#type_reseau').val();
        var client = $('#client').val();
        var produits = $('#produits').val() || [];
        var params = new URLSearchParams();
        if (type_reseau) { params.set('type_reseau', type_reseau); }
        if (client && client !== '0') { params.set('client', client); }
        if (produits.length > 0) { params.set('produits', produits.join(',')); }
        var url = '{{ route('etat.prestataires_reseau') }}' + '?' + params.toString();
        window.open(url, '_blank', 'noopener,noreferrer');
    });
</script>
