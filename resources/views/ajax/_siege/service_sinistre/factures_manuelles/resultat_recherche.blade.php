@php
    $lignes_initiales = 5;
    $nom_presta = optional(collect($presta ?? [])->first())->nompresta;
@endphp

<style>
    .factures-manuelles .fmr-lignes td { padding: 8px 10px; }
    .factures-manuelles .fmr-lignes .fmr-num { width: 46px; color: var(--rg-muted); font-weight: 800; text-align: center; }
    .factures-manuelles .fmr-lignes .form-control, .factures-manuelles .fmr-lignes .select2-container--default .select2-selection--single { min-height: 40px; }
    .factures-manuelles .fmr-lignes .montant { text-align: right; font-variant-numeric: tabular-nums; }
    .factures-manuelles .fmr-lignes tr.fmr-ligne--complete td.fmr-num { color: var(--rg-green); }
    .factures-manuelles .fmr-lignes tr.fmr-ligne--erreur { background: #fff0f0; box-shadow: inset 3px 0 0 var(--rg-red); }
    .factures-manuelles .fmr-lignes thead th { position: static; }
    .factures-manuelles .rg-table-zone.fmr-zone { overflow: visible; max-height: none; }
    .factures-manuelles .fmr-ajout { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-top: 12px; }
    .factures-manuelles .fmr-cases { display: flex; flex-wrap: wrap; gap: 18px; align-items: center; min-height: 44px; }
    .factures-manuelles .fmr-cases label { display: inline-flex; align-items: center; gap: 7px; margin: 0; font-size: .8rem; font-weight: 700; cursor: pointer; }
    .factures-manuelles .sb-icone-btn {
        display: inline-grid; width: 32px; height: 32px; place-items: center; border: 1px solid transparent; border-radius: 8px;
        background: #f1f2f4; color: var(--rg-muted); cursor: pointer;
    }
    .factures-manuelles .sb-icone-btn:hover { background: var(--rg-red); color: #fff; }
    .factures-manuelles .rg-barre .fmr-barre-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-left: auto; }
    .factures-manuelles .rg-barre .fmr-barre-actions .rg-btn { margin-left: 0; }
    .factures-manuelles .rg-barre .rg-btn--clair { background: rgba(255, 255, 255, .1); color: #fff; }
    .factures-manuelles .rg-barre .rg-btn--clair:hover:not(:disabled) { background: #fff; color: var(--rg-ink); }
</style>

<form id="recep_form" method="POST" onsubmit="return false;">
    <div class="rg-card">
        <div class="rg-card-head">
            <div class="rg-icone"><i class="ti ti-file-invoice"></i></div>
            <div>
                <h2>2. Facture du prestataire{{ $nom_presta ? ' · '.$nom_presta : '' }}</h2>
                <span>Renseignez l'entête commune, puis une ligne par sinistre (référence, client, montant déposé).</span>
            </div>
        </div>
        <div class="rg-card-body">
            {{-- Entête --}}
            <div class="rg-panel">
                <p class="rg-panel-titre"><i class="ti ti-file-info"></i> Entête de la facture</p>
                <div class="rg-grid">
                    <div class="rg-field rg-col-2">
                        <label for="datfact" class="form-label">Date de facture <span class="required">*</span></label>
                        <input max="{{ date('Y-m-d') }}" autocomplete="off" class="form-control" type="date" id="datfact">
                    </div>
                    <div class="rg-field rg-col-2">
                        <label for="datdep" class="form-label">Date de dépôt <span class="required">*</span></label>
                        <input max="{{ date('Y-m-d') }}" autocomplete="off" class="form-control" type="date" id="datdep" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="rg-field rg-col-2">
                        <label for="mois" class="form-label">Mois de consommation <span class="required">*</span></label>
                        <select id="mois" class="form-select">
                            <option value="0">Mois</option>
                            @foreach(['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'] as $i => $m)
                                <option value="{{ sprintf('%02d', $i + 1) }}">{{ sprintf('%02d', $i + 1) }} - {{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="rg-field rg-col-2">
                        <label for="annee" class="form-label">Année <span class="required">*</span></label>
                        <select id="annee" class="form-select">
                            <option value="0">Année</option>
                            @for($i = 0; $i <= 4; $i++)
                                <option value="{{ date('Y') - $i }}">{{ date('Y') - $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="rg-field rg-col-4">
                        <label for="typfact" class="form-label">Type de facture <span class="required">*</span></label>
                        <select id="typfact" class="select2 form-select">
                            <option value="0">Sélectionnez le type de facture</option>
                            @foreach($typfact as $value)
                                <option value="{{ $value->typfact }}">{{ $value->libfact }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="rg-field rg-col-6">
                        <label for="codmed" class="form-label">Médecin <span class="required">*</span> <small style="font-weight: 600;">(facultatif pour une facture complémentaire)</small></label>
                        <select id="codmed" class="select2 form-select">
                            <option value="0">Sélectionnez un médecin</option>
                            @foreach($medecins as $value)
                                <option value="{{ $value->codmed }}">{{ $value->nomedecin }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="rg-field rg-col-6">
                        <span class="form-label">Options</span>
                        <div class="fmr-cases">
                            <label><input class="form-check-input" type="checkbox" value="" id="complementaire"> Facture complémentaire</label>
                            <label><input class="form-check-input" type="checkbox" value="" id="prefinance"> Facture préfinancée</label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Lignes --}}
            <div class="rg-panel">
                <p class="rg-panel-titre"><i class="ti ti-list-details"></i> Sinistres de la facture
                    <small style="margin-left: auto; color: var(--rg-muted); font-weight: 650; letter-spacing: 0; text-transform: none;">Entrée dans le montant : ligne suivante</small>
                </p>
                <div class="rg-table-zone fmr-zone">
                    <table id="example_details" class="table rg-table fmr-lignes">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th style="width: 26%;">N° de référence</th>
                                <th>Client</th>
                                <th class="rg-num" style="width: 18%;">Montant déposé</th>
                                <th style="width: 48px;"></th>
                            </tr>
                        </thead>
                        <tbody id="fmr_lignes">
                            @for ($i = 1; $i <= $lignes_initiales; $i++)
                                <tr data-ligne="{{ $i }}">
                                    <td class="fmr-num">{{ $i }}</td>
                                    <td><input autocomplete="off" name="refact_{{ $i }}" id="refact_{{ $i }}" class="form-control sinistres" type="text" placeholder="Référence"></td>
                                    <td>
                                        <select id="numcli_{{ $i }}" name="numcli_{{ $i }}" class="select2 form-select">
                                            <option value="0">Sélectionnez le client</option>
                                            @foreach($clients as $value)
                                                <option value="{{ $value->numcli }}">{{ $value->nomcli }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input autocomplete="off" name="montant_{{ $i }}" id="montant_{{ $i }}" class="form-control montant champ_positif" type="text" inputmode="numeric" placeholder="0"></td>
                                    <td class="text-end"><button type="button" class="sb-icone-btn" title="Retirer la ligne" aria-label="Retirer la ligne" onclick="fmr_retirer_ligne(this);"><i class="ti ti-x"></i></button></td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
                <div class="fmr-ajout">
                    <button id="ajouterlignebtn" onclick="ajouter_une_ligne();" type="button" class="rg-btn rg-btn--clair"><i class="ti ti-plus"></i> Ajouter une ligne</button>
                    <span id="ajoutligneLoader"></span>
                    <input type="hidden" name="montant_total_facture" id="montant_total_facture" class="montant_total_facture" value="0">
                </div>
            </div>

            {{-- Actions --}}
            <div class="rg-barre" id="div_btn_recherche">
                <div class="rg-barre-info"><small>Lignes complètes</small><strong id="fmr_nb_lignes">0</strong></div>
                <div class="rg-barre-info"><small>Montant total</small><strong id="fmr_total" class="rg-total">0 F</strong></div>
                <div class="fmr-barre-actions boutons">
                    <button onclick="appelle_page('saisie_des_factures_manuelles');" type="button" class="rg-btn rg-btn--clair"><i class="ti ti-x"></i> Abandonner</button>
                    <button onclick="fmr_enregistrer();" type="button" class="rg-btn rg-btn--vert"><i class="ti ti-check"></i> Enregistrer la réception</button>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Modèle d'une ligne ajoutée (même liste de clients que les premières lignes) --}}
<template id="fmr_modele_ligne">
    <tr data-ligne="__N__">
        <td class="fmr-num">__N__</td>
        <td><input autocomplete="off" name="refact___N__" id="refact___N__" class="form-control sinistres" type="text" placeholder="Référence"></td>
        <td>
            <select id="numcli___N__" name="numcli___N__" class="select2 form-select">
                <option value="0">Sélectionnez le client</option>
                @foreach($clients as $value)
                    <option value="{{ $value->numcli }}">{{ $value->nomcli }}</option>
                @endforeach
            </select>
        </td>
        <td><input autocomplete="off" name="montant___N__" id="montant___N__" class="form-control montant champ_positif" type="text" inputmode="numeric" placeholder="0"></td>
        <td class="text-end"><button type="button" class="sb-icone-btn" title="Retirer la ligne" aria-label="Retirer la ligne" onclick="fmr_retirer_ligne(this);"><i class="ti ti-x"></i></button></td>
    </tr>
</template>

<input type="hidden" id="nombreligne" value="{{ $lignes_initiales }}">
<script src="{{ config('app.url') }}public/thm/assets/js/forms-selects.js"></script>
<div id="loarder_recherche_facture"></div>

<script>
    // Propre à cette page : remplace la version du JS global de ajouter_une_ligne (ligne ajoutée sans aller-retour serveur).
    function fmr_toast(icone, message, duree) {
        Swal.mixin({ toast: true, position: 'center', showConfirmButton: false, timer: duree || 5000, timerProgressBar: true })
            .fire({ icon: icone, title: '<span style="font-size: 10pt;">' + message + '</span>' });
    }
    function fmr_montant(v) { return (Math.round(Number(v) || 0)).toLocaleString('fr-FR').replace(/\u202f|\u00a0/g, '.') + ' F'; }

    function ajouter_une_ligne()
    {
        var n = $('#nombreligne').val() * 1 + 1;
        var ligne = $($('#fmr_modele_ligne').html().replace(/__N__/g, n));
        $('#fmr_lignes').append(ligne);
        $('#nombreligne').val(n);
        if (typeof initializeFormSelects === 'function') { initializeFormSelects(ligne); } else { ligne.find('select').select2({ width: '100%' }); }
        fmr_renumeroter();
        ligne.find('.sinistres').trigger('focus');
        return ligne;
    }

    function fmr_retirer_ligne(bouton)
    {
        // Le serveur ignore les numéros absents : on peut retirer n'importe quelle ligne
        if ($('#fmr_lignes tr').length <= 1) {
            $(bouton).closest('tr').find('input').val('');
            $(bouton).closest('tr').find('select').val('0').trigger('change');
        } else {
            $(bouton).closest('tr').remove();
        }
        fmr_renumeroter();
        fmr_recalculer();
    }

    function fmr_renumeroter()
    {
        $('#fmr_lignes tr').each(function (i) { $(this).find('.fmr-num').text(i + 1); });
    }

    // État d'une ligne : vide, complète ou incomplète
    function fmr_etat_ligne(tr)
    {
        var ref = $.trim(tr.find('.sinistres').val()), cli = tr.find('select').val(), mt = $.trim(tr.find('.montant').val());
        var remplis = [ref !== '', !!cli && cli != '0', mt !== ''].filter(Boolean).length;
        return remplis === 0 ? 'vide' : (remplis === 3 ? 'complete' : 'incomplete');
    }

    function fmr_recalculer()
    {
        var total = 0, nb = 0;
        $('#fmr_lignes tr').each(function () {
            var tr = $(this), etat = fmr_etat_ligne(tr);
            tr.toggleClass('fmr-ligne--complete', etat === 'complete');
            if (etat !== 'incomplete') { tr.removeClass('fmr-ligne--erreur'); }
            if (etat === 'complete') { nb++; total += tr.find('.montant').val() * 1; }
        });
        $('.montant_total_facture').val(total);
        $('#fmr_total').text(fmr_montant(total));
        $('#fmr_nb_lignes').text(nb);
        return { total: total, nb: nb };
    }

    function fmr_enregistrer()
    {
        var erreur = null, refs = {};
        $('#fmr_lignes tr').removeClass('fmr-ligne--erreur');
        $('#fmr_lignes tr').each(function (i) {
            var tr = $(this), etat = fmr_etat_ligne(tr), ref = $.trim(tr.find('.sinistres').val()).toUpperCase();
            if (etat === 'incomplete') {
                tr.addClass('fmr-ligne--erreur');
                erreur = erreur || { tr: tr, message: 'La ligne ' + (i + 1) + ' est incomplète : référence, client et montant sont requis.' };
            }
            if (etat === 'complete') {
                if (refs[ref]) {
                    tr.addClass('fmr-ligne--erreur');
                    erreur = erreur || { tr: tr, message: 'La référence « ' + $('<div>').text(ref).html() + ' » est saisie deux fois.' };
                }
                refs[ref] = true;
            }
        });
        if (erreur) {
            fmr_toast('error', erreur.message, 7000);
            erreur.tr.find('input, select').filter(function () { return !$(this).val() || $(this).val() == '0'; }).first().trigger('focus');
            return;
        }

        var resume = fmr_recalculer();
        if (resume.nb === 0) {
            fmr_toast('error', 'Saisissez au moins une ligne complète (référence, client et montant).', 6000);
            $('#refact_' + $('#fmr_lignes tr').first().data('ligne')).trigger('focus');
            return;
        }

        Swal.fire({
            title: 'Enregistrer la réception ?',
            html: '<b>' + resume.nb + '</b> sinistre(s) pour un total de <b>' + fmr_montant(resume.total) + '</b>.<br><small>Un bordereau de réception sera ouvert pour impression.</small>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Oui, enregistrer',
            cancelButtonText: 'Vérifier encore',
            confirmButtonColor: '#12805c'
        }).then(function (choix) {
            if (!choix.isConfirmed) { return; }
            window.fmr_dernier_presta = $('#prestataire').val();
            window.fmr_dernier_total = resume;
            traiter_reception_factures_manuelles();
        });
    }

    $(function () {
        if (typeof fmr_etape === 'function') { fmr_etape(2); }
        $('#datfact').trigger('focus');

        $('#recep_form')
            .on('input', '.champ_positif', function () {
                var v = $(this).val().replace(/[^\d.]/g, '');
                if ($(this).val() !== v) { $(this).val(v); }
            })
            .on('input change', '#fmr_lignes input, #fmr_lignes select', fmr_recalculer)
            .on('keydown', '#fmr_lignes .montant', function (e) {
                if (e.key !== 'Enter') { return; }
                e.preventDefault();
                var suivante = $(this).closest('tr').next('tr');
                (suivante.length ? suivante : ajouter_une_ligne()).find('.sinistres').trigger('focus');
            })
            .on('keydown', '#fmr_lignes .sinistres', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); $(this).closest('tr').find('select').select2('open'); }
            });

        // Après le choix du client, on passe au montant
        $('#fmr_lignes').on('select2:select', 'select', function () {
            $(this).closest('tr').find('.montant').trigger('focus');
        });

        fmr_recalculer();
    });
</script>
