@include('ajax._siege.partials.style_reglement')
<style>
    .reglement-factures .rg-numregle { height: 48px; border-color: #f0c5c7 !important; color: var(--rg-red-dark) !important; font-size: 1rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .reglement-factures .rg-numregle::placeholder { color: #a7acb5; font-size: .82rem; font-weight: 600; letter-spacing: 0; text-transform: none; }
    .reglement-factures .rg-col-8 { grid-column: span 8; }
    .reglement-factures .rg-statuts { display: flex; flex-wrap: wrap; gap: 8px; }
    .reglement-factures .rg-statut { display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; border-radius: 999px; font-size: .74rem; font-weight: 800; }
    .reglement-factures .rg-statut--ok { background: var(--rg-green-soft); color: var(--rg-green); }
    .reglement-factures .rg-statut--attente { background: #fff4e5; color: #9a5b00; }
    .reglement-factures .rg-statut--info { background: #eef0f2; color: #3a4049; }
    .reglement-factures .rg-statut--alerte { background: var(--rg-red-soft); color: var(--rg-red-dark); }
    .reglement-factures .rg-alerte { display: flex; gap: 10px; align-items: flex-start; margin-bottom: 16px; padding: 12px 14px; border: 1px solid #f3d19c; border-radius: 12px; background: #fffaf0; color: #7a4a00; font-size: .8rem; }
    .reglement-factures .rg-alerte i { font-size: 1.3rem; }
    .reglement-factures .rg-alerte--rouge { border-color: #f0c5c7; background: var(--rg-red-soft); color: var(--rg-red-dark); }
    .reglement-factures .rg-actions { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    .reglement-factures .rg-action { display: flex; align-items: center; gap: 12px; padding: 14px; border: 1px solid var(--rg-line); border-radius: 12px; background: #fff; color: var(--rg-ink); text-decoration: none; transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease; }
    .reglement-factures .rg-action:hover { border-color: var(--rg-red); box-shadow: 0 8px 18px rgba(215, 25, 32, .12); transform: translateY(-1px); color: var(--rg-ink); }
    .reglement-factures .rg-action i { display: grid; width: 40px; height: 40px; flex: 0 0 40px; place-items: center; border-radius: 10px; background: var(--rg-red-soft); color: var(--rg-red); font-size: 1.2rem; }
    .reglement-factures .rg-action--principal { border-color: var(--rg-red); background: var(--rg-red); color: #fff; }
    .reglement-factures .rg-action--principal:hover { background: var(--rg-red-dark); color: #fff; }
    .reglement-factures .rg-action--principal i { background: rgba(255, 255, 255, .18); color: #fff; }
    .reglement-factures .rg-action strong { display: block; font-size: .84rem; }
    .reglement-factures .rg-action span { display: block; font-size: .72rem; opacity: .8; }
    .reglement-factures .form-switch .form-check-input { width: 2.6rem; height: 1.35rem; }
    .reglement-factures .rg-filtres { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 12px; }
    .reglement-factures .rg-filtres .form-control { max-width: 280px; min-height: 38px; }
    .reglement-factures tr.rg-exclu td { background: #fffaf0; }
    @media (max-width: 991.98px) { .reglement-factures .rg-actions { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="container-xxl flex-grow-1 container-p-y reglement-factures">
    @include('ajax._siege.partials.entete_factures', [
        'page' => 'edition_quittance',
        'titre' => $bandeau ?? 'Édition de quittance pour règlement',
        'sous_titre' => 'Recherchez un règlement entièrement validé, puis imprimez la quittance à faire signer par le bénéficiaire.',
        'icone' => 'receipt',
    ])

    <div class="rg-card">
        <div class="rg-card-head">
            <div class="rg-icone"><i class="ti ti-search"></i></div>
            <div>
                <h2>Rechercher un règlement</h2>
                <span>Toutes les lignes du règlement doivent être validées. Le champ marqué d'un <strong>*</strong> est obligatoire.</span>
            </div>
        </div>
        <div class="rg-card-body">
            <div class="rg-panel">
                <form onsubmit="event.preventDefault(); recherche_informations_quittance();">
                    <div class="rg-grid">
                        <div class="rg-field rg-col-8">
                            <label for="numregle" class="form-label">Numéro de règlement <span class="required">*</span></label>
                            <input id="numregle" type="text" maxlength="10" autocomplete="off" class="form-control rg-numregle" placeholder="Ex. : COYWAQUL26">
                            <span class="rg-aide">Le numéro figure sur le bordereau de facturation et sur l'écran de validation.</span>
                        </div>
                        <div class="rg-field rg-col-4" style="align-self: start; padding-top: 22px;">
                            <button type="submit" class="rg-btn rg-btn--bloc" id="bouton_recherche_quittance" style="min-height: 48px;"><i class="ti ti-search"></i> Rechercher</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="section-title">QUITTANCE DU RÈGLEMENT</div>
    <div id="div_retour">
        <div class="rg-vide">
            <i class="ti ti-receipt"></i>
            <strong>Aucune recherche lancée</strong>
            <span>Saisissez un numéro de règlement, puis cliquez sur « Rechercher ».</span>
        </div>
    </div>
</div>

<input type="hidden" id="action_recherche_informations_quittance" value="{{ url('recherche_informations_quittance') }}">

<script>
    $('#numregle').focus().on('input', function () {
        var pos = this.selectionStart;
        var v = this.value.replace(/\s+/g, '').toUpperCase();
        if (v !== this.value) { this.value = v; this.setSelectionRange(pos, pos); }
    });

    function recherche_informations_quittance()
    {
        var numregle = $('#numregle').val().trim();
        if (numregle === '') {
            Swal.fire({ icon: 'warning', title: '<font style="font-size: 12pt;">Saisissez le numéro de règlement svp.</font>' })
                .then(function () { $('#numregle').focus(); });
            return;
        }

        $('#bouton_recherche_quittance').prop('disabled', true);
        $('#div_retour').html('<div class="rg-chargement"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $('#action_recherche_informations_quittance').val(),
            data: { 'numregle': numregle },
            type: 'post',
            success: function (response) {
                $('#bouton_recherche_quittance').prop('disabled', false);
                $('#div_retour').html(response);
            },
            error: function (x) {
                $('#bouton_recherche_quittance').prop('disabled', false);
                var message = (x.responseJSON && x.responseJSON.message) || 'Erreur serveur, actualisez la page svp.';
                $('#div_retour').html('<div class="rg-vide"><i class="ti ti-alert-triangle"></i><strong>Quittance indisponible</strong><span></span></div>');
                $('#div_retour .rg-vide span').text(message);
            }
        });
    }
</script>
