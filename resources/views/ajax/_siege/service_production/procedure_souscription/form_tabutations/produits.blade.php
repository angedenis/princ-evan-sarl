@php
    use App\Models\All_model;
    $all_model = new All_model();
@endphp

<style>
    .product-workspace {
        --product-ink: #171a20;
        --product-muted: #727985;
        --product-red: #df1010;
        --product-border: #e7e9ed;
        display: grid;
        gap: 20px;
        color: var(--product-ink);
    }

    .product-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 24px 27px;
        border-radius: 12px;
        background: var(--product-ink);
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .product-header::before {
        position: absolute;
        inset: 0 auto 0 0;
        width: 5px;
        background: var(--product-red);
        content: "";
    }

    .product-step-mark {
        display: inline-flex;
        margin-bottom: 8px;
        color: #ffb6b6;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .product-header h2 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.3rem, 2.2vw, 1.8rem);
        font-weight: 750;
        letter-spacing: -0.035em;
    }

    .product-header p {
        margin: 6px 0 0;
        color: #c3c7ce;
        font-size: 0.84rem;
    }

    .product-back-button,
    .product-action-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 0.6rem 0.9rem;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
        background: #fff;
        color: #353b45;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        box-shadow: none;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .product-back-button {
        position: relative;
        z-index: 1;
        flex: 0 0 auto;
        border-color: #444951;
        background: #242830;
        color: #fff;
    }

    .product-back-button:hover {
        border-color: #666b73;
        background: #30343c;
        color: #fff;
    }

    .product-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
        align-items: start;
        gap: 20px;
    }

    .product-form-panel,
    .product-catalog-panel {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--product-border);
        border-radius: 12px;
        background: #fff;
    }

    .product-form-panel {
        padding: 22px;
    }

    .product-section-heading,
    .product-catalog-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .product-section-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 10px;
        background: #fff1f1;
        color: var(--product-red);
        font-size: 1.2rem;
    }

    .product-section-heading h3,
    .product-catalog-heading h3 {
        margin: 0;
        color: var(--product-ink);
        font-size: 1rem;
        font-weight: 750;
    }

    .product-section-heading p,
    .product-catalog-heading p {
        margin: 4px 0 0;
        color: var(--product-muted);
        font-size: 0.77rem;
    }

    .product-client-panel {
        display: grid;
        gap: 10px;
        margin-bottom: 18px;
        padding: 14px;
        border: 1px solid var(--product-border);
        border-radius: 9px;
        background: #f8f9fb;
    }

    .product-client-label,
    .product-field label {
        display: block;
        margin-bottom: 6px;
        color: #373d46;
        font-size: 0.77rem;
        font-weight: 700;
    }

    .product-client-select,
    .product-client-info {
        min-width: 0;
    }

    .product-client-info {
        color: #555d68;
        font-size: 0.8rem;
    }

    .product-client-info strong {
        color: var(--product-red);
    }

    .product-other-client {
        justify-self: start;
        margin: 0;
        padding-top: 2px;
    }

    .product-other-client .switch {
        margin: 0;
    }

    .product-other-client .switch-label {
        color: #454b55;
        font-size: 0.79rem;
        font-weight: 700;
        cursor: pointer;
    }

    .product-fields-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .product-field {
        min-width: 0;
    }

    .product-field input,
    .product-field select {
        min-height: 43px;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
        color: var(--product-ink);
        font-size: 0.83rem;
        font-weight: 500;
        box-shadow: none;
    }

    .product-field input:focus,
    .product-field select:focus {
        border-color: #ed7373;
        box-shadow: 0 0 0 3px rgba(223, 16, 16, 0.09);
    }

    .product-workspace .select2-container--default .select2-selection--single {
        height: 43px;
        border: 1px solid #dfe2e7;
        border-radius: 8px;
    }

    .product-workspace .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        color: var(--product-ink);
        line-height: 41px;
    }

    .product-workspace .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 41px;
        right: 7px;
    }

    .product-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid var(--product-border);
    }

    .product-form-actions > div {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 8px;
    }

    .product-action-button {
        margin: 0;
        cursor: pointer;
    }

    .product-action-button:hover {
        border-color: #bfc4cc;
        background: #f5f6f8;
        color: var(--product-ink);
    }

    .product-action-primary {
        border-color: var(--product-red);
        background: var(--product-red);
        color: #fff;
    }

    .product-action-primary:hover {
        border-color: #bd0b0b;
        background: #bd0b0b;
        color: #fff;
    }

    .product-action-edit {
        border-color: #e8c77d;
        color: #72500b;
    }

    .product-action-cancel {
        border-color: #e4b7b7;
        color: #a51616;
    }

    .product-catalog-heading {
        margin: 0;
        padding: 20px 20px 16px;
        border-bottom: 1px solid var(--product-border);
    }

    .product-catalog-heading .product-section-icon {
        background: #f1f2f4;
        color: var(--product-ink);
    }

    .product-catalog-table-wrap {
        overflow-x: auto;
        padding: 0 16px 16px;
    }

    .product-catalog-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 8px;
    }

    .product-catalog-table thead th {
        padding: 10px 12px;
        border: 0;
        color: var(--product-muted);
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .product-catalog-table tbody tr {
        background: #f8f9fb;
    }

    .product-catalog-table tbody td {
        padding: 12px;
        border-top: 1px solid #eef0f3;
        border-bottom: 1px solid #eef0f3;
        vertical-align: middle;
    }

    .product-catalog-table tbody td:first-child {
        width: 1%;
        border-left: 1px solid #eef0f3;
        border-radius: 8px 0 0 8px;
    }

    .product-catalog-table tbody td:last-child {
        border-right: 1px solid #eef0f3;
        border-radius: 0 8px 8px 0;
    }

    .product-catalog-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        min-width: 112px;
    }

    .product-icon-button {
        display: inline-grid;
        width: 32px;
        height: 32px;
        place-items: center;
        padding: 0;
        border: 1px solid #dfe2e7;
        border-radius: 7px;
        background: #fff;
        color: #353b45;
        cursor: pointer;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .product-icon-button:hover {
        border-color: #f0aaaa;
        background: #fff1f1;
        color: #a51616;
    }

    .product-icon-danger:hover {
        border-color: #e4b7b7;
        background: #fff1f1;
        color: #a51616;
    }

    .product-summary {
        display: grid;
        gap: 4px;
        min-width: 150px;
        white-space: normal;
    }

    .product-summary-code {
        color: var(--product-muted);
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.05em;
    }

    .product-summary-name {
        color: var(--product-ink);
        font-size: 0.84rem;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .product-summary-meta {
        color: var(--product-muted);
        font-size: 0.72rem;
    }

    .product-summary-amount {
        color: var(--product-red);
        font-size: 0.75rem;
        font-weight: 750;
    }

    .product-catalog-panel .dataTables_wrapper {
        padding: 14px 16px 0;
    }

    .product-catalog-panel .dataTables_filter label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0;
    }

    .product-catalog-panel .dataTables_filter input,
    .product-catalog-panel .dataTables_length select {
        border: 1px solid #dfe2e7;
        border-radius: 7px;
    }

    .product-catalog-panel .dataTables_filter input {
        width: 130px;
        max-width: 100%;
        margin: 0;
        box-sizing: border-box;
    }

    .product-catalog-panel .dataTables_paginate .paginate_button.current,
    .product-catalog-panel .dataTables_paginate .paginate_button.current:hover {
        border-color: var(--product-red) !important;
        background: var(--product-red) !important;
        color: #fff !important;
    }

    @media (max-width: 991px) {
        .product-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        .product-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 20px;
        }

        .product-form-panel {
            padding: 16px;
        }

        .product-fields-grid {
            grid-template-columns: 1fr;
        }

        .product-form-actions,
        .product-form-actions > div {
            width: 100%;
        }

        .product-form-actions > div {
            flex-direction: column;
        }

        .product-action-button {
            width: 100%;
        }
    }
</style>

<div class="product-workspace">
    <header class="product-header">
        <div>
            <span class="product-step-mark">Étape 03 / 05</span>
            <h2>Produits de la police</h2>
            <p>Créez une offre, puis gérez ses paramètres depuis le catalogue.</p>
        </div>
        <button onclick="$('#tab_polices')[0].click();" type="button" class="product-back-button">
            <i class="ti ti-arrow-left" aria-hidden="true"></i> Retour aux polices
        </button>
    </header>

    <div class="product-layout">
        <section class="product-form-panel" aria-labelledby="productFormTitle">
            <div class="product-section-heading">
                <span class="product-section-icon"><i class="ti ti-package" aria-hidden="true"></i></span>
                <div>
                    <h3 id="productFormTitle">Créer un produit</h3>
                    <p>Renseignez les caractéristiques de l’offre.</p>
                </div>
            </div>

            <div class="product-client-panel">
                <div class="div_select_client product-client-select">
                    <label for="client_select" class="product-client-label">Client *</label>
                    <select onchange="les_produits_du_client();" id="client_select" class="select2 form-select form-select-lg">
                        <option value="0">Sélectionnez le client</option>
                        @foreach($clients as $value)
                        <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="div_nouveau_client product-client-info">
                    Client concerné : <strong>{{$nomcli_affiche ?? ''}}</strong>
                </div>
                <div class="div_select_autre_client product-other-client">
                    <label class="switch switch-primary">
                        <input onclick="select_autre_client();" type="checkbox" class="switch-input" id="select_autre_client">
                        <span class="switch-toggle-slider">
                            <span class="switch-on"><i class="ti ti-check"></i></span>
                            <span class="switch-off"><i class="ti ti-x"></i></span>
                        </span>
                        <span class="switch-label">Autre client</span>
                    </label>
                </div>
            </div>

            <div class="product-fields-grid">
                <div class="product-field">
                    <label for="libelle_produit">Libellé du produit *</label>
                    <input autocomplete="off" class="form-control" type="text" id="libelle_produit" placeholder="Ex. Offre familiale">
                </div>
                <div class="product-field">
                    <label for="cotisation">Cotisation *</label>
                    <input autocomplete="off" class="form-control" type="number" id="cotisation" placeholder="Montant de la cotisation">
                </div>
                <div class="product-field">
                    <label for="cout_enfant_supplementaire">Coût enfant supplémentaire *</label>
                    <input autocomplete="off" class="form-control" type="number" id="cout_enfant_supplementaire" placeholder="Coût par enfant">
                </div>
                <div class="product-field">
                    <label for="age_maxi">Âge maximum *</label>
                    <input autocomplete="off" class="form-control" type="number" id="age_maxi" placeholder="Âge maximum">
                </div>
                <div class="product-field">
                    <label for="plafond_famille">Plafond par famille *</label>
                    <input autocomplete="off" class="form-control" type="number" id="plafond_famille" placeholder="Plafond familial">
                </div>
                <div class="product-field">
                    <label for="plafond_individuel">Plafond individuel *</label>
                    <input autocomplete="off" class="form-control" type="number" id="plafond_individuel" placeholder="Plafond individuel">
                </div>
                <div class="product-field">
                    <label for="branche">Branche *</label>
                    <select id="branche" class="select2 form-select form-select-lg">
                        @foreach($branches as $value)
                        <option value="{{$value->codbranche}}">{{$value->libranche}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="product-field">
                    <label for="niveau">Niveau *</label>
                    <select id="niveau" class="select2 form-select form-select-lg">
                        <option value="0">Sélectionnez le niveau</option>
                        @foreach($niveaux as $value)
                        <option value="{{$value->numniv}}">{{$value->nivinterne}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="product-form-actions">
                <div id="boutons">
                    <button id="btn_enregistrer_produit" onclick="enregistrer_produit();" type="button" class="product-action-button product-action-primary">
                        Enregistrer le produit <i class="ti ti-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
                <div id="btn_modifier_produit">
                    <button onclick="modifie_produit();" type="button" class="product-action-button product-action-edit">
                        <i class="ti ti-edit" aria-hidden="true"></i> Modifier le produit
                    </button>
                    <button onclick="annule_modification_produit();" type="button" class="product-action-button product-action-cancel">
                        <i class="ti ti-x" aria-hidden="true"></i> Annuler
                    </button>
                </div>
            </div>
        </section>

        <section class="product-catalog-panel" aria-labelledby="productCatalogTitle">
            <div class="product-catalog-heading">
                <span class="product-section-icon"><i class="ti ti-list-details" aria-hidden="true"></i></span>
                <div>
                    <h3 id="productCatalogTitle">Catalogue produits</h3>
                    <p>Modifier, supprimer ou paramétrer une offre.</p>
                </div>
            </div>
            <div class="div_tableau_porduits" id="div_tableau_porduits">
              <div class="product-catalog-table-wrap">
                <table id="div_tableau_affichage" class="product-catalog-table table" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Actions</th>
                            <th>Produit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produits as $value)
                        @php
                            $verif = $all_model->verifie_si_parametrage_carte($value->codprod);
                            if(count($verif) > 0){$autorisation_suppression = 'non';}else{$autorisation_suppression = 'oui';}
                        @endphp
                        <tr>
                            <td>
                                <div class="product-catalog-actions">
                                    @if($autorisation_suppression == 'oui')
                                    <button onclick="supprime_la_ligne('produit', 'codprod', '{{$value->codprod}}', 'creation_produit');" title="Supprimer le produit" aria-label="Supprimer le produit" type="button" class="product-icon-button product-icon-danger"><i class="tf-icons ti ti-trash"></i></button>
                                    @endif
                                    <button onclick="modifier_produit('{{$value->codprod}}', '{{addslashes($value->libprod)}}', '{{$value->mtprod}}', '{{$value->enfsup}}', '{{$value->plafamille}}', '{{$value->plamembre}}', '{{$value->numniv}}', '{{$value->codbranche}}', '{{$value->agemax}}');" title="Modifier le produit" aria-label="Modifier le produit" type="button" class="product-icon-button"><i class="tf-icons ti ti-edit"></i></button>
                                    <button onclick="parametrage_carte('{{$value->codprod}}', '{{$value->libprod}}', '{{$value->numniv}}');" title="Paramétrer les cartes" aria-label="Paramétrer les cartes" type="button" class="product-icon-button"><i class="tf-icons ti ti-settings"></i></button>
                                    <button onclick="gestion_avenant('{{$value->codprod}}', '{{$value->libprod}}', '{{$value->numniv}}');" title="Gérer l'avenant" aria-label="Gérer l'avenant" type="button" class="product-icon-button"><i class="tf-icons ti ti-file"></i></button>
                                </div>
                            </td>
                            <td>
                                <div class="product-summary">
                                    <span class="product-summary-code">{{$value->codprod}}</span>
                                    <span class="product-summary-name">{{$value->libprod}}</span>
                                    <span class="product-summary-meta">Niveau : {{$value->numniv}}</span>
                                    <span class="product-summary-amount">{{number_format($value->mtprod, 0, ',', '.')}} F.CFA</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
              </div>
            </div>
        </section>
    </div>

    <input type="hidden" id="numcli" value="{{$numcli ?? '0'}}">
    <input type="hidden" id="codprod_modif" value="">
    <input type="hidden" id="action_modifier_produit" value="{{('modifier_produit')}}">
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $('#btn_modifier_produit').hide();

    $(document).ready(function() {
        $('#div_tableau_affichage').DataTable();
    });

    if($('#numcli').val() != '0')
    {
        $(".div_select_client").hide(100);
        $(".div_nouveau_client").show(100);
        $(".div_select_autre_client").show(100);
    }else
    {
        $(".div_nouveau_client").hide(100);
        $(".div_select_client").show(100);
        $(".div_select_autre_client").hide(100);
    }
    
    function select_autre_client()
    {
        if($('#select_autre_client').is(':checked'))
        {
            $(".div_nouveau_client").hide(100);
            $(".div_tableau_porduits").hide(15);
            $(".div_select_client").show(100);
        }else
        {
            $(".div_select_client").hide(100);
            $(".div_tableau_porduits").show(15);
            $(".div_nouveau_client").show(100);
        }
    }
    
    function modifier_produit(codprod_modif, libprod, mtprod, enfsup, plafamille, plamembre, numniv, codbranche, agemax)
    {
        $('#codprod_modif').val(codprod_modif);
        $('#libelle_produit').val(libprod);
        $('#cotisation').val(mtprod);
        $('#cout_enfant_supplementaire').val(enfsup);
        $('#age_maxi').val(agemax);
        $('#plafond_famille').val(plafamille);
        $('#plafond_individuel').val(plamembre);
        $('#branche').val(codbranche);
        $('#niveau').val(numniv);
        $('#btn_modifier_produit').show(150);
        $('#boutons').hide(150);
    }
    
    function annule_modification_produit()
    {
        $('#codprod_modif').val('');
        $('#libelle_produit').val('');
        $('#cotisation').val('');
        $('#cout_enfant_supplementaire').val('');
        $('#age_maxi').val('');
        $('#plafond_famille').val('');
        $('#plafond_individuel').val('');
        $('#branche').val(0);
        $('#niveau').val(0);
        $('#btn_modifier_produit').hide(150);
        $('#boutons').show(150);
    }

    function modifie_produit()
    {
        var libelle_produit = $("#libelle_produit").val();
        var cotisation = $("#cotisation").val();
        var cout_enfant_supplementaire = $("#cout_enfant_supplementaire").val();
        var age_maxi = $("#age_maxi").val();
        var plafond_famille = $("#plafond_famille").val();
        var plafond_individuel = $("#plafond_individuel").val();
        var branche = $("#branche").val();
        var niveau = $("#niveau").val();
        var codprod_modif = $("#codprod_modif").val();

        if (numcli == '0') {
            var client = $("#client_select").val();
        } else {
            if ($('#select_autre_client').is(':checked')) {
                var client = $("#client_select").val();
            } else {
                var client = $("#numcli").val();
            }
        }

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

        if (client.replace(/\s+/g, '') == '0') {
            $("#select_autre_client").focus();
            $('html, body').animate({ scrollTop: $('#select_autre_client').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez le client svp.</font>'
            })
            return;
        }

        if (libelle_produit.replace(/\s+/g, '') == '') {
            $("#libelle_produit").focus();
            $('html, body').animate({ scrollTop: $('#libelle_produit').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez le libellé du produit svp.</font>'
            })
            return;
        }

        if ((cotisation.replace(/\s+/g, '') == '') || (cotisation.replace(/\s+/g, '') <= 0)) {
            $("#cotisation").focus();
            $('html, body').animate({ scrollTop: $('#cotisation').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez la cotisation svp.<br>La cotisation doit être numérique et supérieure à 0.</font>'
            })
            return;
        }

        if ((cout_enfant_supplementaire.replace(/\s+/g, '') == '') || (cout_enfant_supplementaire.replace(/\s+/g, '') <= 0)) {
            $("#cout_enfant_supplementaire").focus();
            $('html, body').animate({ scrollTop: $('#cout_enfant_supplementaire').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez le coût pour un enfant supplémentaire svp.<br>Le coût pour un enfant supplémentaire doit être numérique et supérieur à 0.</font>'
            })
            return;
        }

        if ((age_maxi.replace(/\s+/g, '') == '') || ((age_maxi.length > 3)) || (age_maxi.replace(/\s+/g, '') <= 0)) {
            $("#age_maxi").focus();
            $('html, body').animate({ scrollTop: $('#age_maxi').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez l\'âge maxi svp.<br>L\'âge maxi doit être numérique, supérieur à 0 et ne doit pas dépasser 3 chiffres.</font>'
            })
            return;
        }

        if ((plafond_famille.replace(/\s+/g, '') == '') || (plafond_famille.replace(/\s+/g, '') <= 0)) {
            $("#plafond_famille").focus();
            $('html, body').animate({ scrollTop: $('#plafond_famille').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez le plafond par famille svp.<br>Le plafond doit être numérique et supérieur à 0.</font>'
            })
            return;
        }

        if ((plafond_individuel.replace(/\s+/g, '') == '') || (plafond_individuel.replace(/\s+/g, '') <= 0)) {
            $("#plafond_individuel").focus();
            $('html, body').animate({ scrollTop: $('#plafond_individuel').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Renseignez le plafond individuel svp.<br>Le plafond doit être numérique et supérieur à 0.</font>'
            })
            return;
        }

        if (niveau.replace(/\s+/g, '') == '0') {
            $("#niveau").focus();
            $('html, body').animate({ scrollTop: $('#niveau').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le niveau du produit svp.</font>'
            })
            return;
        }

        $("#boutons").hide(100);
        var url = $("#action_modifier_produit").val();
        $("#div_tableau_porduits").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: url,
            data: {
                'libelle_produit': libelle_produit,
                'cotisation': cotisation,
                'cout_enfant_supplementaire': cout_enfant_supplementaire,
                'age_maxi': age_maxi,
                'plafond_famille': plafond_famille,
                'plafond_individuel': plafond_individuel,
                'branche': branche,
                'niveau': niveau,
                'client': client,
                'codprod_modif': codprod_modif
            },
            type: 'post',
            success: function(response) {
                $('#div_tableau_porduits').html(response);
                $("#boutons").show(100);
                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Le produit a été modifié avec succès.</font>'
                })

                if ($('#select_autre_client').is(':checked'))
                {
                    les_produits_du_client();
                }else
                {
                    $("#tab_produits")[0].click();
                }

                $('#btn_modifier_produit').show(150);
                $('#boutons').hide(150);
            },
            statusCode: {
                404: function() {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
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
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        });
    }
</script>
