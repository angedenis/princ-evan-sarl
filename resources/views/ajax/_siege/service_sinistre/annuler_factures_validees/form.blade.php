@include('ajax._siege.partials.style_reglement')
<style>
    /* Deux recherches côte à côte, séparées par « OU » (même disposition que la validation des factures) */
    .annuler-validation .av-choix { display: grid; grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr); align-items: stretch; gap: 16px; }
    .annuler-validation .rg-panel { display: flex; flex-direction: column; gap: 14px; }
    .annuler-validation .rg-panel + .rg-panel { margin-top: 0; }
    .annuler-validation .av-tete { display: flex; align-items: center; gap: 10px; }
    .annuler-validation .av-tete i {
        display: grid; width: 38px; height: 38px; flex: 0 0 38px; place-items: center;
        border-radius: 10px; background: var(--rg-red-soft); color: var(--rg-red); font-size: 1.15rem;
    }
    .annuler-validation .av-tete h3 { margin: 0; color: var(--rg-ink); font-size: .9rem; font-weight: 800; }
    .annuler-validation .av-tete p { margin: 2px 0 0; color: #5f6672; font-size: .78rem; }
    .annuler-validation form { display: flex; flex: 1; flex-direction: column; gap: 14px; margin: 0; }
    .annuler-validation form .rg-btn { margin-top: auto; }
    .annuler-validation .rg-reference { text-align: center; }
    .annuler-validation .rg-reference.is-invalid { border-color: var(--rg-red) !important; background-image: none; }
    .annuler-validation .av-erreur { margin: 6px 0 0; color: var(--rg-red-dark); font-size: .78rem; font-weight: 700; }
    .annuler-validation .av-erreur[hidden] { display: none; }

    .annuler-validation .av-ou { display: flex; flex-direction: column; align-items: center; gap: 8px; color: #5f6672; font-size: .72rem; font-weight: 800; }
    .annuler-validation .av-ou::before, .annuler-validation .av-ou::after { width: 1px; flex: 1; background: #d6d8dd; content: ""; }

    .annuler-validation .av-note { display: flex; align-items: flex-start; gap: 9px; margin: 16px 0 0; color: #4a505b; font-size: .8rem; line-height: 1.5; }
    .annuler-validation .av-note i { margin-top: 1px; color: var(--rg-red); font-size: 1.1rem; }

    /* Résultat de la dernière annulation */
    .annuler-validation .av-resultat { display: flex; align-items: center; gap: 14px; padding: 16px 20px; border-radius: 14px; background: var(--rg-green-soft); }
    .annuler-validation .av-resultat > i { display: grid; width: 42px; height: 42px; flex: 0 0 42px; place-items: center; border-radius: 50%; background: var(--rg-green); color: #fff; font-size: 1.3rem; }
    .annuler-validation .av-resultat strong { display: block; font-size: .92rem; }
    .annuler-validation .av-resultat span { display: block; margin-top: 2px; color: #3a4049; font-size: .84rem; }
    .annuler-validation .av-resultat--refus { background: var(--rg-red-soft); }
    .annuler-validation .av-resultat--refus > i { background: var(--rg-red); }

    @media (max-width: 991.98px) {
        .annuler-validation .av-choix { grid-template-columns: minmax(0, 1fr); }
        .annuler-validation .av-ou { flex-direction: row; }
        .annuler-validation .av-ou::before, .annuler-validation .av-ou::after { width: auto; height: 1px; }
    }

    /* Boîte de confirmation (affichée hors de la page) */
    .av-swal.swal2-popup { border-radius: 18px; }
    .av-swal .swal2-title { color: #20232a; font-size: 1.2rem; font-weight: 800; }
    .av-swal .swal2-actions { gap: 10px; }
    .av-swal button.av-swal-btn { min-height: 44px; padding: 10px 20px; border: 0; border-radius: 10px; background: #d71920; color: #fff; font-size: .85rem; font-weight: 750; }
    .av-swal button.av-swal-btn:hover { background: #a90f16; }
    .av-swal button.av-swal-btn--clair { background: #f1f2f4; color: #20232a; }
    .av-swal button.av-swal-btn--clair:hover { background: #e2e4e8; }
    .av-swal button.av-swal-btn:focus-visible { outline: 2px solid #20232a; outline-offset: 2px; }
</style>

<div class="container-xxl flex-grow-1 container-p-y reglement-factures annuler-validation">
    @include('ajax._siege.partials.entete_factures', [
        'page' => 'annuler_validation_facture',
        'titre' => 'Annuler un contrôle',
        'sous_titre' => 'Annulez la validation d\'un sinistre, ou de toutes les lignes d\'un règlement, pour pouvoir le corriger.',
        'icone' => 'circle-x',
    ])

    <div class="rg-card">
        <div class="rg-card-head">
            <div class="rg-icone"><i class="ti ti-arrow-back-up" aria-hidden="true"></i></div>
            <div>
                <h2>Validation à annuler</h2>
                <span>Choisissez un seul sinistre ou un règlement complet.</span>
            </div>
        </div>
        <div class="rg-card-body">
            <div class="av-choix">
                <section class="rg-panel" aria-labelledby="av_titre_sinistre">
                    <div class="av-tete">
                        <i class="ti ti-file" aria-hidden="true"></i>
                        <div>
                            <h3 id="av_titre_sinistre">Un sinistre</h3>
                            <p>Seule la validation de ce sinistre est retirée.</p>
                        </div>
                    </div>
                    <form novalidate onsubmit="event.preventDefault(); annuler_validation_facture('numero_sinistre');">
                        <div>
                            <label for="numero_sinistre" class="form-label">Numéro de sinistre <span class="required">*</span></label>
                            <input autocomplete="off" maxlength="10" class="form-control rg-reference" type="text" id="numero_sinistre" placeholder="Saisir le numéro" aria-describedby="erreur_numero_sinistre">
                            <p class="av-erreur" id="erreur_numero_sinistre" role="alert" hidden></p>
                        </div>
                        <button type="submit" class="rg-btn rg-btn--bloc"><i class="ti ti-x" aria-hidden="true"></i> Annuler la validation</button>
                    </form>
                </section>

                <div class="av-ou">OU</div>

                <section class="rg-panel" aria-labelledby="av_titre_reglement">
                    <div class="av-tete">
                        <i class="ti ti-files" aria-hidden="true"></i>
                        <div>
                            <h3 id="av_titre_reglement">Un règlement complet</h3>
                            <p>La validation de tous ses sinistres est retirée.</p>
                        </div>
                    </div>
                    <form novalidate onsubmit="event.preventDefault(); annuler_validation_facture('numregle');">
                        <div>
                            <label for="numregle" class="form-label">Numéro de règlement <span class="required">*</span></label>
                            <input autocomplete="off" maxlength="10" class="form-control rg-reference" type="text" id="numregle" placeholder="Saisir le numéro" aria-describedby="erreur_numregle">
                            <p class="av-erreur" id="erreur_numregle" role="alert" hidden></p>
                        </div>
                        <button type="submit" class="rg-btn rg-btn--bloc"><i class="ti ti-x" aria-hidden="true"></i> Annuler toutes les validations</button>
                    </form>
                </section>
            </div>

            <p class="av-note">
                <i class="ti ti-info-circle" aria-hidden="true"></i>
                <span>Une facture déjà réglée ou archivée ne peut plus être annulée. Après l'annulation, la facture devra être validée de nouveau.</span>
            </p>
        </div>
    </div>

    <div id="div_retour" aria-live="polite"></div>
</div>
<input type="hidden" id="action_annuler_validation_facture" value="{{('annuler_validation_facture')}}">

<script>
    $('#numero_sinistre').focus();

    // L'erreur d'un champ disparaît dès qu'on le corrige
    $('.annuler-validation .rg-reference').on('input', function () { av_erreur(this.id, ''); });

    function av_erreur(champ, message)
    {
        $('#' + champ).toggleClass('is-invalid', message !== '').attr('aria-invalid', message !== '' ? 'true' : 'false');
        $('#erreur_' + champ).text(message).prop('hidden', message === '');
    }

    function av_resultat(reussi, titre, message)
    {
        var $bloc = $('<div class="av-resultat"><i aria-hidden="true"></i><div><strong></strong><span></span></div></div>');
        $bloc.toggleClass('av-resultat--refus', !reussi);
        $bloc.find('i').addClass(reussi ? 'ti ti-check' : 'ti ti-alert-triangle');
        $bloc.find('strong').text(titre);
        $bloc.find('span').text(message);
        $('#div_retour').empty().append($bloc);
    }

    function annuler_validation_facture(option)
    {
        var valeur_option = $.trim($('#' + option).val());
        var reglement = option === 'numregle';

        $('#div_retour').empty();
        av_erreur('numero_sinistre', '');
        av_erreur('numregle', '');

        if (valeur_option === '') {
            av_erreur(option, reglement ? 'Saisissez le numéro de règlement.' : 'Saisissez le numéro de sinistre.');
            $('#' + option).focus();
            return;
        }

        Swal.fire({
            icon: 'warning',
            iconColor: '#d71920',
            title: reglement ? 'Annuler toutes les validations ?' : 'Annuler la validation ?',
            text: reglement
                ? 'Tous les sinistres du règlement n° ' + valeur_option + ' perdront leur validation et devront être validés de nouveau.'
                : 'Le sinistre n° ' + valeur_option + ' perdra sa validation et devra être validé de nouveau.',
            showCancelButton: true,
            confirmButtonText: 'Oui, annuler la validation',
            cancelButtonText: 'Non, revenir',
            reverseButtons: true,
            focusCancel: true,
            buttonsStyling: false,
            customClass: { popup: 'av-swal', confirmButton: 'av-swal-btn', cancelButton: 'av-swal-btn av-swal-btn--clair' }
        }).then(function (result) {
            if (!result.isConfirmed) { return; }

            var $boutons = $('.annuler-validation .rg-btn').prop('disabled', true);
            $('#div_retour').html('<div class="rg-chargement text-center"><div class="spinner-border text-danger" role="status"><span class="visually-hidden">Annulation en cours</span></div></div>');

            $.ajax({
                url: $('#action_annuler_validation_facture').val(),
                data: { 'option': option, 'valeur_option': valeur_option },
                type: 'post',
                success: function (response) {
                    var $reponse = $('<div>').html(response);
                    var statut = $reponse.find('#status').val();
                    var message = $reponse.find('#message').val();

                    if (statut === 'success') {
                        av_resultat(true, 'Validation annulée', message);
                        $('#' + option).val('').focus();
                    } else {
                        av_resultat(false, 'Annulation impossible', message || 'Réponse inattendue du serveur. Actualisez la page, puis réessayez.');
                        $('#' + option).focus().select();
                    }
                },
                error: function () {
                    av_resultat(false, 'Erreur du serveur', 'Vérifiez si la validation a été annulée avant de réessayer, puis actualisez la page.');
                },
                complete: function () { $boutons.prop('disabled', false); }
            });
        });
    }
</script>
