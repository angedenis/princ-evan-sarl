<style>
    .modern-card-edition {
        border: none;
        border-radius: 18px;
        background: linear-gradient(120deg, #f8fbff 80%, #e3f0fa 100%);
        box-shadow: 0 4px 24px 0 rgba(88,184,229,0.13), 0 1.5px 8px 0 rgba(40,40,40,0.08);
        padding: 2.5rem 2.2rem 2.2rem 2.2rem;
        margin-bottom: 2rem;
        transition: box-shadow 0.2s;
    }
    .modern-card-edition:hover {
        box-shadow: 0 8px 32px 0 rgba(88,184,229,0.18), 0 2px 12px 0 rgba(40,40,40,0.12);
    }
    .modern-label-edition {
        font-size: 1.08rem;
        font-weight: 600;
        color: #2f1c9c;
        margin-bottom: 0.2rem;
    }
    .modern-section-edition {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.10);
        padding: 1.2rem 1.2rem 0.7rem 1.2rem;
        margin-bottom: 1.2rem;
        border: 1.5px solid #e3e8f7;
    }
    .modern-btn-row-edition {
        display: flex;
        gap: 1.2rem;
        justify-content: center;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .modern-btn-edition {
        min-width: 180px;
        font-size: 1.08rem;
        font-weight: 600;
        border-radius: 8px;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.13);
        padding: 0.7rem 1.2rem;
        transition: background 0.18s, color 0.18s;
    }
    .modern-btn-edition-success {
        background: linear-gradient(90deg, #58b8e5 60%, #4ed19c 100%);
        color: #fff;
        border: none;
    }
    .modern-btn-edition-success:hover {
        background: linear-gradient(90deg, #4ed19c 60%, #58b8e5 100%);
        color: #fff;
    }
    .modern-btn-edition-cancel {
        background: linear-gradient(90deg, #e55a58 60%, #f7b267 100%);
        color: #fff;
        border: none;
    }
    .modern-btn-edition-cancel:hover {
        background: linear-gradient(90deg, #f7b267 60%, #e55a58 100%);
        color: #fff;
    }
    @media (max-width: 900px) {
        .modern-card-edition { padding: 1.2rem 0.5rem; }
        .modern-section-edition { padding: 0.7rem 0.5rem; }
        .modern-btn-edition { min-width: 120px; font-size: 0.98rem; }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-2">
        <div class="col-md-8 mb-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background: none; padding: 0; margin-bottom: 0;">
                    <li class="breadcrumb-item"><a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #2f1c9c;">Accueil</a></li>
                    <li class="breadcrumb-item"><a onclick="appelle_page('parametrages_divers')" style="cursor: pointer; color: #2f1c9c;"><strong>Paramétrages divers</strong></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><i class='menu-icon tf-icons ti ti-file'></i> {{@$bandeau}}</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-edition">
            <form id="form_edition_convention" method="POST" action="{{('edition_convention')}}" target="_blank">
                @csrf
                <div class="card-body p-0">
                    <div class="modern-section-edition">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="type_prestataire" class="modern-label-edition">Pharmacie / Clinique *</label>
                                <select onchange="active_champ();" name="type_prestataire" id="type_prestataire" class="selectpicker w-100" data-style="btn-default">
                                    <option value="0">Choisir</option>
                                    <optgroup label="PHARMACIE">
                                        <option value="classique">Classique</option>
                                        <option value="prefinancement">Préfinancement</option>
                                        <option value="caution">Caution</option>
                                    </optgroup>
                                    <optgroup label="CENTRE DE SANTE">
                                        <option value="chu">CHU </option>
                                        <option value="clinique">Clinique </option>
                                        <option value="radiologie">Radiologie </option>
                                        <option value="polyclinique">Polyclinique </option>
                                        <option value="centreOptique">Centre Optique </option>
                                        <option value="centreMedical">Centre Médical </option>
                                        <option value="cabinetDentaire">Cabinet Dentaire </option>
                                        <option value="labo">Laboratoire D'Analyse </option>
                                        <option value="cabinetOphta">Cabinet Ophtamologique </option>
                                        <option value="chr">CHR </option>
                                        <option value="hg">Hôpitaux Généraux </option>
                                        <option value="fsu">Formation Sanitaire Urbaine </option>
                                        <option value="espaceMedical">Espace Médical </option>
                                    </optgroup>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="option" class="modern-label-edition">Option</label>
                                <select name="option" id="option" class="select2 form-select form-select-lg" disabled>
                                    <option value="0">Choisir</option>
                                    <option value="prestige">Prestige</option>
                                    <option value="moyenne">Moyenne </option>
                                    <option value="prestMoy">Prestige/Moyenne </option>
                                    <option value="eco">Economique </option>
                                    <option value="ecoMoyPrest">Economique/Moyenne/Prestige</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="prefinacement" class="modern-label-edition">Préfinancement *</label>
                                <input autocomplete="off" class="form-control" type="text" name="prefinacement" id="prefinacement" placeholder="Préfinancement" disabled>
                            </div>
                            <div class="col-md-3">
                                <label for="seuil" class="modern-label-edition">Seuil *</label>
                                <input autocomplete="off" class="form-control" type="text" name="seuil" id="seuil" placeholder="Seuil" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="modern-section-edition" style="background: #f8fbff;">
                        <div class="row align-items-center g-2">
                            <div class="col-md-5 text-center">
                                <label for="type_prestataire" style="font-size: 1.15rem; font-weight: 700; color: #2f1c9c;">Délai de règlement des factures :</label>
                            </div>
                            <div class="col-md-2">
                                <input autocomplete="off" style="font-size: 1.15rem; font-weight: 900; color: #e55a58; text-align: center;" class="form-control" type="text" name="delai_reglement" id="delai_reglement" placeholder="Délai">
                            </div>
                            <div class="col-md-5 text-center">
                                <label style="font-size: 1.15rem; color: #2f1c9c;">(Jours après le dépôt des factures)</label>
                            </div>
                        </div>
                    </div>
                    <div class="modern-section-edition">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nompresta" class="modern-label-edition">Nom du prestataire *</label>
                                <input autocomplete="off" class="form-control" type="text" name="nompresta" id="nompresta" placeholder="Nom du prestataire">
                            </div>
                            <div class="col-md-6">
                                <label for="representant" class="modern-label-edition">Représentant *</label>
                                <input autocomplete="off" class="form-control" type="text" name="representant" id="representant" placeholder="Représentant">
                            </div>
                        </div>
                    </div>
                    <div class="modern-section-edition">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="ville_commune" class="modern-label-edition">Ville ou commune *</label>
                                <input autocomplete="off" class="form-control" type="text" name="ville_commune" id="ville_commune" placeholder="Ville ou commune">
                            </div>
                            <div class="col-md-4">
                                <label for="adresse" class="modern-label-edition">Adresse</label>
                                <input autocomplete="off" class="form-control" type="text" name="adresse" id="adresse" placeholder="Adresse">
                            </div>
                            <div class="col-md-4">
                                <label for="contacts" class="modern-label-edition">Contact(s) *</label>
                                <input autocomplete="off" class="form-control" type="text" name="contacts" id="contacts" placeholder="Contact(s)">
                            </div>
                        </div>
                    </div>
                    <div class="modern-section-edition" style="background: #f3f3f3;">
                        <div class="modern-btn-row-edition">
                            <button onclick="editer_convention();" type="button" class="modern-btn-edition modern-btn-edition-success waves-effect waves-light">
                                Editer la convention <i class="ti ti-file me-1"></i>
                            </button>
                            <button onclick="appelle_page('parametrages_divers');" type="button" class="modern-btn-edition modern-btn-edition-cancel waves-effect waves-light">
                                Annuler <i class="ti ti-x me-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_ajoute_medecin" value="{{('ajoute_medecin')}}">

<script>
        // ...existing code...
</script>


<script>
    function active_champ()
    {
        var type_prestataire = $("#type_prestataire").val();
        if((type_prestataire == 'classique')||(type_prestataire == 'prefinancement')||(type_prestataire == 'caution'))
        {
            $("#option").prop("disabled", true);
            $("#delai_reglement").val("30");
            if((type_prestataire == 'prefinancement')||(type_prestataire == 'caution'))
            {
                $("#prefinacement").prop("disabled", false);
                $("#seuil").prop("disabled", false);
            }else
            {
                $("#prefinacement").prop("disabled", true);
                $("#seuil").prop("disabled", true);
            }
        }else
        {
            $("#delai_reglement").val("60");
            $("#option").prop("disabled", false);
            $("#prefinacement").prop("disabled", false);
            $("#seuil").prop("disabled", false);

            if(type_prestataire == '0')
            {
                $("#delai_reglement").val("");
            }
        }
    }

    function editer_convention()
    {
        var type_prestataire = $("#type_prestataire").val();
        var prefinacement = $("#prefinacement").val();
        var seuil = $("#seuil").val();
        var option = $("#option").val();
        var delai_reglement = $("#delai_reglement").val();
        var nompresta = $("#nompresta").val();
        var representant = $("#representant").val();
        var ville_commune = $("#ville_commune").val();
        var adresse = $("#adresse").val();
        var contacts = $("#contacts").val();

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

        if(type_prestataire == '0')
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le type de prestataire svp.</font>'
                })
            $("#type_prestataire").focus();
            return;
        }

        if((type_prestataire == 'prefinancement')||(type_prestataire == 'caution'))
        {
            if (prefinacement == '')
            {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez le montant de préfinancement svp.</font>'
                })
                $("#prefinacement").focus();
                return;
            }

            if (seuil == '')
            {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez le seuil svp.</font>'
                })
                $("#seuil").focus();
                return;
            }
        }else
        {
            if(type_prestataire != 'classique')
            {
                if (option == '0')
                {
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Sélectionnez l\'option svp.</font>'
                    })
                    $("#option").focus();
                    return;
                }
            }
        }

        if((delai_reglement == '')||(delai_reglement == '0'))
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez le délai de règlement svp.</font>'
                })
            $("#delai_reglement").focus();
            return;
        }

        if(nompresta == '')
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom du prestataire svp.</font>'
                })
            $("#nompresta").focus();
            return;
        }

        if(representant == '')
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom du représentant svp.</font>'
                })
            $("#representant").focus();
            return;
        }

        if(ville_commune == '')
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez la ville ou la commune svp.</font>'
                })
            $("#ville_commune").focus();
            return;
        }

        if(contacts == '')
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez les contacts svp.</font>'
                })
            $("#contacts").focus();
            return;
        }

        $("#form_edition_convention").submit();
    }
</script>
