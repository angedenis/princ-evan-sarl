@php
    $payables = $reglements->where('nb_non_valides', 0);
    $total_general = (int) $payables->sum('montpaye');
    $nombre = $payables->count();
    $en_attente = $reglements->count() - $nombre;
@endphp

<div class="rg-card" id="bloc_liste_reglements">
    <div class="rg-card-head">
        <div class="rg-icone"><i class="ti ti-building-hospital"></i></div>
        <div>
            <h2>2. Choisir les règlements de {{ $nompresta }}</h2>
            <span>
                {{ $codpresta }}
                · {{ $periode ? 'Consommation '.substr($periode, 5, 2).'/'.substr($periode, 0, 4) : 'Toutes périodes' }}
                · {{ $libelle_compagnie ?: 'Toutes compagnies' }}
            </span>
        </div>
        <div class="rg-head-fin">
            <span>{{ $nombre }} règlement(s) à payer{{ $en_attente ? ' · '.$en_attente.' en attente de validation' : '' }}</span>
            <h2>{{ number_format($total_general, 0, ',', '.') }} F CFA</h2>
        </div>
    </div>
    <div class="rg-card-body">
        @if($reglements->isEmpty())
            <div class="rg-vide">
                <i class="ti ti-circle-check"></i>
                <strong>Aucun règlement en attente de paiement</strong>
                <span>Toutes les factures validées de ce prestataire sont déjà réglées, ou aucune ne correspond aux filtres.</span>
            </div>
        @else
            <div class="rg-table-zone">
                <table class="rg-table" id="tableau_reglement">
                    <thead>
                        <tr>
                            <th style="width: 44px;">
                                <input class="form-check-input" type="checkbox" id="tout_cocher" title="Tout sélectionner" aria-label="Tout sélectionner">
                            </th>
                            <th>N° règlement</th>
                            <th>Sociétés</th>
                            <th>Période(s)</th>
                            <th>Validé le</th>
                            <th class="rg-num">Déposé</th>
                            <th class="rg-num">Rejeté</th>
                            <th class="rg-num">Net à payer</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reglements as $r)
                            @php $bloque = $r->nb_non_valides > 0; @endphp
                            <tr @if($bloque) style="opacity: .6;" title="{{ $r->nb_non_valides }} ligne(s) pas encore validée(s) : à valider avant le paiement" @endif>
                                <td>
                                    @if($bloque)
                                        <input class="form-check-input" type="checkbox" disabled aria-label="Non payable">
                                    @else
                                    <input class="form-check-input coche_reglement" type="checkbox"
                                           id="regle_{{ $r->numregle }}" value="{{ $r->numregle }}"
                                           data-montant="{{ (int) $r->montpaye }}">
                                    @endif
                                </td>
                                <td>
                                    <label for="regle_{{ $r->numregle }}" style="cursor: pointer;">
                                        <span class="rg-code">{{ $r->numregle }}</span>
                                        <span class="rg-sous">
                                            @if($r->nb_portail > 0)
                                                <span class="rg-tag rg-tag--portail"><i class="ti ti-world"></i> Facture portail</span>
                                            @endif
                                            @if($bloque)
                                                <span class="rg-tag" style="background:#fff4e5;color:#9a5b00;"><i class="ti ti-hourglass"></i> {{ $r->nb_non_valides }} ligne(s) à valider</span>
                                            @endif
                                            {{ $r->nb_sinistres }} ligne(s)
                                        </span>
                                    </label>
                                </td>
                                <td style="max-width: 300px;">
                                    <strong>{{ $r->nb_societes }} société(s)</strong>
                                    <span class="rg-sous">{{ \Illuminate\Support\Str::limit($r->societes, 90) }}</span>
                                </td>
                                <td>{{ $r->periodes }}</td>
                                <td>{{ $r->date_validation ? date('d/m/Y', strtotime($r->date_validation)) : '—' }}</td>
                                <td class="rg-num">{{ number_format($r->montdepot, 0, ',', '.') }}</td>
                                <td class="rg-num rg-montant-rejet">{{ $r->montrejet > 0 ? number_format($r->montrejet, 0, ',', '.') : '—' }}</td>
                                <td class="rg-num rg-montant-paye">{{ number_format($r->montpaye, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5">Total payable ({{ $nombre }} règlement(s))</td>
                            <td class="rg-num">{{ number_format($payables->sum('montdepot'), 0, ',', '.') }}</td>
                            <td class="rg-num rg-montant-rejet">{{ number_format($payables->sum('montrejet'), 0, ',', '.') }}</td>
                            <td class="rg-num rg-montant-paye">{{ number_format($total_general, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="rg-barre">
                <div class="rg-barre-info">
                    <small>Sélection</small>
                    <strong id="selection_nombre">0 règlement</strong>
                </div>
                <div class="rg-barre-info">
                    <small>Montant à payer</small>
                    <strong class="rg-total" id="selection_total">0 F CFA</strong>
                </div>
                <button type="button" class="rg-btn" id="bouton_proceder_paiement" onclick="ajoute_reglement_pour_paiement();" disabled>
                    <i class="ti ti-arrow-right"></i> Procéder au paiement
                </button>
            </div>
        @endif
    </div>
</div>

<div id="div_affiche_details_reglement"></div>

<script>
    (function () {
        var format = function (n) { return Number(n).toLocaleString('fr-FR').replace(/ | /g, '.'); };

        window.recalculer_selection_reglements = function () {
            var nombre = 0, total = 0;
            $('.coche_reglement').each(function () {
                var coche = $(this).is(':checked');
                $(this).closest('tr').toggleClass('rg-choisi', coche);
                if (coche) { nombre++; total += parseInt($(this).data('montant'), 10) || 0; }
            });
            $('#selection_nombre').text(nombre + (nombre > 1 ? ' règlements' : ' règlement'));
            $('#selection_total').text(format(total) + ' F CFA');
            $('#bouton_proceder_paiement').prop('disabled', nombre === 0);
            var toutes = $('.coche_reglement').length;
            $('#tout_cocher').prop('checked', toutes > 0 && nombre === toutes).prop('indeterminate', nombre > 0 && nombre < toutes);
            // Le récapitulatif affiché ne correspond plus à la sélection
            $('#div_affiche_details_reglement').html('');
        };

        $('#tout_cocher').on('change', function () {
            $('.coche_reglement').prop('checked', $(this).is(':checked'));
            recalculer_selection_reglements();
        });
        $('.coche_reglement').on('change', recalculer_selection_reglements);
    })();

    function ajoute_reglement_pour_paiement()
    {
        var numeros_reglement = $('.coche_reglement:checked').map(function () { return $(this).val(); }).get();
        if (numeros_reglement.length === 0) { return; }

        $('#bouton_proceder_paiement').prop('disabled', true);
        $('#div_affiche_details_reglement').html('<div class="rg-chargement"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $('#action_ajoute_reglement_pour_paiement').val(),
            data: { 'numeros_reglement': numeros_reglement },
            type: 'post',
            success: function (response) {
                $('#bouton_proceder_paiement').prop('disabled', false);
                $('#div_affiche_details_reglement').html(response);
                $('html, body').animate({ scrollTop: $('#div_affiche_details_reglement').offset().top - 80 }, 250);
            },
            error: function (x) {
                $('#bouton_proceder_paiement').prop('disabled', false);
                $('#div_affiche_details_reglement').html('');
                Swal.fire({
                    icon: 'error',
                    title: '<font style="font-size: 13pt;">' + ((x.responseJSON && x.responseJSON.message) || 'Erreur serveur, actualisez la page svp.') + '</font>',
                    showConfirmButton: true
                });
            }
        });
    }
</script>
