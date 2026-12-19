@php $n_ligne = 0; @endphp
@if(count($donnees) > 0)
    <div class="fs-intro">
        <h3>Tarifs de base des produits</h3>
        <p>Cotisation mensuelle par assuré principal. Remplissez seulement les tarifs à changer : le nouveau tarif s'applique aux prochaines factures, pas à celles déjà créées.</p>
    </div>

    <div class="rg-table-zone">
        <table class="rg-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th class="rg-num">Tarif actuel (F CFA)</th>
                    <th class="rg-num">Nouveau tarif (F CFA)</th>
                    <th class="rg-num">Écart</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees as $value)
                    @php $n_ligne++; @endphp
                    <tr>
                        <td><strong>{{ $value->libprod }}</strong><span class="rg-sous">Code {{ $value->codprod }}</span></td>
                        <td class="rg-num">{{ number_format((float) $value->mtprod, 0, ',', '.') }}</td>
                        <td class="rg-num">
                            <input type="text" inputmode="numeric" autocomplete="off" maxlength="9" class="form-control fs-tarif" id="nouveau_montant_{{ $n_ligne }}" data-code="{{ $value->codprod }}" data-actuel="{{ (int) $value->mtprod }}" data-produit="{{ $value->libprod }}" placeholder="Inchangé" aria-label="Nouveau tarif pour {{ $value->libprod }}">
                        </td>
                        <td class="rg-num fs-ecart">—</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="fs-actions">
        <span id="fs_nb_tarifs" aria-live="polite">Aucun tarif modifié</span>
        <button type="button" id="fs_btn_tarifs" class="rg-btn" onclick="modifier_tarif_base();"><i class="ti ti-device-floppy" aria-hidden="true"></i> Enregistrer les tarifs</button>
    </div>

    <input type="hidden" id="action_modifier_tarif_base" value="{{('modifier_tarif_base')}}">

    <script>
        function fs_format(n) { return String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
        function fs_tarifs_modifies()
        {
            return $('.fs-tarif').filter(function () { return +this.value > 0 && +this.value !== +$(this).attr('data-actuel'); });
        }

        $('.fs-tarif').on('input', function () {
            this.value = this.value.replace(/\D/g, '').replace(/^0+/, '');
            var ecart = this.value ? +this.value - +$(this).attr('data-actuel') : 0;
            $(this).closest('tr').toggleClass('rg-choisi', ecart !== 0).find('.fs-ecart').text(ecart ? (ecart > 0 ? '+ ' : '− ') + fs_format(Math.abs(ecart)) : '—');
            var n = fs_tarifs_modifies().length;
            $('#fs_nb_tarifs').text(n ? n + (n > 1 ? ' tarifs modifiés' : ' tarif modifié') : 'Aucun tarif modifié');
        });

        function modifier_tarif_base()
        {
            var modifies = fs_tarifs_modifies(), texte = function (t) { return $('<i>').text(t).html(); };
            if (!modifies.length) {
                Swal.fire({ icon: 'warning', title: '<font style="font-size: 12pt;">Saisissez au moins un nouveau tarif.</font>', confirmButtonColor: '#d71920' });
                return;
            }
            var nouveau_tarif_base = [], resume = '';
            modifies.each(function () {
                nouveau_tarif_base.push($(this).attr('data-code') + '|' + this.value);
                resume += '<div>' + texte($(this).attr('data-produit')) + ' : ' + fs_format($(this).attr('data-actuel')) + ' → <strong>' + fs_format(this.value) + ' F</strong></div>';
            });
            Swal.fire({
                title: 'Enregistrer ces tarifs ?',
                html: '<div style="max-height:240px;overflow:auto;">' + resume + '</div>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d71920',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Enregistrer',
                cancelButtonText: 'Annuler'
            }).then(function (r) {
                if (!r.isConfirmed) { return; }
                $('#fs_btn_tarifs').prop('disabled', true);
                $.ajax({
                    url: $('#action_modifier_tarif_base').val(),
                    data: { 'nouveau_tarif_base': nouveau_tarif_base },
                    type: 'post',
                    success: function () {
                        Swal.fire({ icon: 'success', title: '<font style="font-size: 12pt;">Tarifs enregistrés.</font>', timer: 4000, confirmButtonColor: '#d71920' });
                        affiche_la_tarification_base($('#numcli').val());
                    },
                    error: function () {
                        $('#fs_btn_tarifs').prop('disabled', false);
                        Swal.fire({ icon: 'error', title: '<font style="font-size: 12pt;">Les tarifs n\'ont pas été enregistrés. Réessayez.</font>', confirmButtonColor: '#d71920' });
                    }
                });
            });
        }
    </script>
@else
    <div class="rg-vide"><i class="ti ti-tags"></i><strong>Aucun produit</strong><span>Aucun produit n'est enregistré pour cette société.</span></div>
@endif
