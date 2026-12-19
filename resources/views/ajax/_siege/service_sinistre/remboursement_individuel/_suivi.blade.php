@php $f_ = fn ($n) => number_format((int) $n, 0, ',', '.'); @endphp

@if($dossiers->isEmpty())
    <div class="rg-vide"><i class="ti ti-folder-off" aria-hidden="true"></i><strong>Aucun dossier</strong><span>Aucun dossier ne correspond à ces filtres. Essayez la période « Toutes les années ».</span></div>
@else
    <div class="rg-table-zone" style="max-height: 640px;">
        <table class="rg-table ri-table">
            <thead>
                <tr>
                    <th scope="col">Assuré</th><th scope="col">Mois</th><th scope="col">Dossier</th><th scope="col">Dépôt</th><th scope="col">Statut</th>
                    <th scope="col" class="rg-num">Payé par l'assuré</th><th scope="col" class="rg-num">Remboursé</th><th scope="col"><span class="visually-hidden">Action</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach($dossiers as $d)
                    <tr class="ri-ligne-cliquable" onclick="ri_ouvrir_dossier('{{ $d->numrecep }}')">
                        <td data-label="Assuré"><span><strong>{{ $d->nom_principal ?: '—' }}</strong><span class="rg-sous">{{ $d->nomcli ?: '—' }}</span></span></td>
                        <td data-label="Mois"><span>{{ libelle_periode($d->periodconso) }}@if($d->complement)<span class="rg-sous">complémentaire</span>@endif</span></td>
                        <td data-label="Dossier"><span><span class="rg-code">{{ $d->numrecep }}</span><span class="rg-sous">Règl. {{ $d->numregle }}</span></span></td>
                        <td data-label="Dépôt">{{ $d->datdep ? date('d/m/Y', strtotime($d->datdep)) : '—' }}</td>
                        <td data-label="Statut"><span class="ri-statut ri-statut--{{ $d->statut }}">{{ $d->libelle_statut }}</span></td>
                        <td class="rg-num" data-label="Payé par l'assuré">{{ $f_($d->montantsin) }}</td>
                        <td class="rg-num rg-montant-paye" data-label="Remboursé">{{ $f_($d->montpaye) }}</td>
                        <td><button type="button" class="ri-ouvrir" aria-label="{{ $d->statut === 'valide' ? 'Ouvrir pour payer' : 'Ouvrir' }} le dossier {{ $d->numrecep }}">Ouvrir <i class="ti ti-chevron-right" aria-hidden="true"></i></button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="ri-ligne" style="margin-top: 14px;">
        <span class="rg-aide" style="margin: 0;">{{ $f_($dossiers->firstItem()) }}–{{ $f_($dossiers->lastItem()) }} sur {{ $f_($dossiers->total()) }} dossier(s)</span>
        @if($dossiers->lastPage() > 1)
            <nav class="ri-pagination" aria-label="Pages du suivi">
                @php
                    $courante = $dossiers->currentPage();
                    $pages = collect([1, $courante - 2, $courante - 1, $courante, $courante + 1, $courante + 2, $dossiers->lastPage()])
                        ->filter(fn ($p) => $p >= 1 && $p <= $dossiers->lastPage())->unique()->sort()->values();
                @endphp
                @foreach($pages as $i => $p)
                    @if($i > 0 && $p - $pages[$i - 1] > 1)<span>…</span>@endif
                    <button type="button" class="{{ $p === $courante ? 'actif' : '' }}" onclick="ri_charger_suivi({{ $p }})" aria-label="Page {{ $p }}" @if($p === $courante) aria-current="page" @endif>{{ $p }}</button>
                @endforeach
            </nav>
        @endif
    </div>
@endif

<script>
    (function () {
        var compteurs = @json($compteurs), total = 0;
        $.each(compteurs, function (code, n) { total += n; $('[data-compteur="' + code + '"]').text(RI.format(n)); });
        $('[data-compteur=""]').text(RI.format(total));
    })();
</script>
