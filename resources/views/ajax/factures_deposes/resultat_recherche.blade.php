@if(isset($aggregated) && $aggregated)
    <div id="zone_resultats_factures">
        <div class="mb-3"></div>

        @if($donnees->total() > 0)
            <div style="border-bottom: 1px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.15);">
                <div style="padding: 18px;">

                    {{-- Barre d'actions + résumé --}}
                    <div class="row align-items-center mb-3 g-2">
                        <div class="col-md-6">
                            <button onclick="imprimeAgrege();" type="button" class="btn btn-info waves-effect waves-light me-2">
                                <i class="ti ti-printer"></i> Imprimer
                            </button>
                            <button onclick="telechargerPdf();" type="button" class="btn btn-primary waves-effect waves-light">
                                <i class="ti ti-file-text"></i> Télécharger PDF
                            </button>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <span class="badge bg-label-info" style="font-size: 0.95rem;">
                                Total général : {{ number_format($totalGeneral, 0, ',', '.') }}
                            </span>
                            <span class="badge bg-label-secondary" style="font-size: 0.95rem;">
                                {{ $nbLignesTotal }} ligne(s)
                            </span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tableau_agrege" class="table table-striped table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Prestataire</th>
                                    <th>Réf. Facture</th>
                                    <th>N° Règlement</th>
                                    <th class="text-end">Montant total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($donnees as $row)
                                    <tr>
                                        <td>{{ $row->nompresta ?? '' }}</td>
                                        <td>{{ $row->refact ?? '' }}</td>
                                        <td>{{ $row->numregle ?? '' }}</td>
                                        <td class="text-end">{{ number_format((float)($row->MTOTAL ?? 0), 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-success" style="font-weight:bold;">
                                    <td colspan="3" class="text-end">Total général (toutes les pages) :</td>
                                    <td class="text-end">{{ number_format($totalGeneral, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Pagination + choix du nombre de lignes par page --}}
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">
                        <div class="text-muted small">
                            Affichage de {{ $donnees->firstItem() ?? 0 }} à {{ $donnees->lastItem() ?? 0 }}
                            sur {{ $donnees->total() }} résultat(s)
                            &nbsp;—&nbsp;
                            <select id="hf_per_page_select" class="form-select form-select-sm d-inline-block" style="width:auto;" onchange="changerPerPage(this.value)">
                                @foreach([10, 20, 50, 100] as $taille)
                                    <option value="{{ $taille }}" {{ $donnees->perPage() == $taille ? 'selected' : '' }}>{{ $taille }} / page</option>
                                @endforeach
                            </select>
                        </div>

                        <ul class="pagination mb-0" id="pagination_factures">
                            <li class="page-item {{ $donnees->currentPage() <= 1 ? 'disabled' : '' }}">
                                <a class="page-link" href="#" data-page="{{ $donnees->currentPage() - 1 }}">Précédent</a>
                            </li>
                            @for ($p = max(1, $donnees->currentPage() - 2); $p <= min($donnees->lastPage(), $donnees->currentPage() + 2); $p++)
                                <li class="page-item {{ $p == $donnees->currentPage() ? 'active' : '' }}">
                                    <a class="page-link" href="#" data-page="{{ $p }}">{{ $p }}</a>
                                </li>
                            @endfor
                            <li class="page-item {{ $donnees->currentPage() >= $donnees->lastPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="#" data-page="{{ $donnees->currentPage() + 1 }}">Suivant</a>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

            {{-- Champs cachés utilisés pour reconstituer les filtres lors du changement de page --}}
            <input type="hidden" id="hf_date_debut" value="{{ $date_debut }}">
            <input type="hidden" id="hf_date_fin" value="{{ $date_fin }}">
            <input type="hidden" id="hf_typresta" value="{{ $typresta }}">
            <input type="hidden" id="hf_utilisateur" value="{{ $nom_user }}">
            <input type="hidden" id="hf_per_page" value="{{ $donnees->perPage() }}">

        @else
            <div class="alert alert-info">Aucun résultat pour la période et le type sélectionnés.</div>
        @endif
    </div>

    <script>
        // À adapter si ces routes nommées existent déjà ailleurs dans l'application
        var URL_RECHERCHE_FACTURES   = "{{ route('factures_deposees.rechercher') }}";
        var URL_PDF_FACTURES         = "{{ route('factures_deposees.pdf') }}";
        var URL_TOUTES_LIGNES_FACTURES = "{{ route('factures_deposees.toutes_lignes') }}";

        $(document).off('click', '#pagination_factures a.page-link')
            .on('click', '#pagination_factures a.page-link', function (e) {
                e.preventDefault();
                var page = parseInt($(this).data('page'), 10);
                if (!page || page < 1) return;
                rechargerResultats(page);
            });

        function changerPerPage(valeur) {
            $('#hf_per_page').val(valeur);
            rechargerResultats(1);
        }

        function rechargerResultats(page) {
            $.ajax({
                url: URL_RECHERCHE_FACTURES,
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    date_debut: $('#hf_date_debut').val(),
                    date_fin: $('#hf_date_fin').val(),
                    typresta: $('#hf_typresta').val(),
                    utilisateur: $('#hf_utilisateur').val(),
                    page: page,
                    per_page: $('#hf_per_page').val()
                },
                beforeSend: function () {
                    $('#zone_resultats_factures').css('opacity', 0.5);
                },
                success: function (html) {
                    $('#zone_resultats_factures').replaceWith(html);
                },
                error: function () {
                    $('#zone_resultats_factures').css('opacity', 1);
                    alert("Erreur lors du chargement de la page demandée.");
                }
            });
        }

        function telechargerPdf() {
            var params = $.param({
                date_debut: $('#hf_date_debut').val(),
                date_fin: $('#hf_date_fin').val(),
                typresta: $('#hf_typresta').val(),
                utilisateur: $('#hf_utilisateur').val()
            });
            window.open(URL_PDF_FACTURES + '?' + params, '_blank');
        }

        function formaterMontant(valeur) {
            var n = Math.round(parseFloat(valeur) || 0);
            return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function formatDateFRLocal(dateStr) {
            if (!dateStr) return '';
            var parts = dateStr.split('-');
            return parts.length === 3 ? (parts[2] + '/' + parts[1] + '/' + parts[0]) : dateStr;
        }

        function imprimeAgrege() {
            var params = $.param({
                date_debut: $('#hf_date_debut').val(),
                date_fin: $('#hf_date_fin').val(),
                typresta: $('#hf_typresta').val(),
                utilisateur: $('#hf_utilisateur').val()
            });

            $.getJSON(URL_TOUTES_LIGNES_FACTURES + '?' + params)
                .done(function (reponse) {
                    ouvrirFenetreImpression(reponse.donnees || [], reponse.totalGeneral || 0, reponse.nbLignes || 0);
                })
                .fail(function () {
                    alert("Erreur lors de la récupération des données à imprimer.");
                });
        }

        function ouvrirFenetreImpression(donnees, totalGeneral, nbLignes) {
            var periode_deb = formatDateFRLocal($('#hf_date_debut').val());
            var periode_fin = formatDateFRLocal($('#hf_date_fin').val());
            var date_jour = (new Date()).toLocaleDateString('fr-FR');

            var lignesHtml = '';
            donnees.forEach(function (row) {
                lignesHtml += '<tr>'
                    + '<td>' + (row.nompresta || '') + '</td>'
                    + '<td>' + (row.refact || '') + '</td>'
                    + '<td>' + (row.numregle || '') + '</td>'
                    + '<td style="text-align:right;">' + formaterMontant(row.MTOTAL) + '</td>'
                    + '</tr>';
            });

            var tableauHtml = '<table id="tableau_impression">'
                + '<thead><tr><th>Prestataire</th><th>Réf. Facture</th><th>N° Règlement</th><th>Montant total</th></tr></thead>'
                + '<tbody>' + lignesHtml + '</tbody>'
                + '<tfoot><tr><td colspan="3" style="text-align:right;">Total général :</td>'
                + '<td style="text-align:right;">' + formaterMontant(totalGeneral) + '</td></tr></tfoot>'
                + '</table>';

            var fenetre = window.open('', '', 'height=900,width=1200');
            fenetre.document.write('<html><head><title>État des factures déposées</title>');
            fenetre.document.write('<style>');
            fenetre.document.write(`
                body { font-family: 'Segoe UI', Arial, sans-serif; background:#f8fafc; color:#222; margin:0; padding:0; font-size:12pt; }
                .print-main { max-width:1000px; margin:30px auto; background:#fff; border-radius:12px; box-shadow:0 4px 24px rgba(0,0,0,0.10); padding:28px 22px; }
                .titre { text-align:center; font-size:26px; font-weight:bold; color:#1976d2; margin-bottom:6px; }
                .infos { text-align:center; font-size:13px; color:#444; margin-bottom:16px; }
                table { width:100%; border-collapse:collapse; }
                th, td { border:1px solid #1976d2; padding:7px 6px; font-size:11pt; }
                th { background:#e3f2fd; color:#1976d2; }
                tfoot td { background:#e3f2fd; color:#1976d2; font-weight:bold; }
            `);
            fenetre.document.write('</style></head><body><div class="print-main">');
            fenetre.document.write('<div class="titre">État des factures déposées par prestataire</div>');
            fenetre.document.write('<div class="infos">Période du ' + periode_deb + ' au ' + periode_fin + ' — Édité le ' + date_jour + ' — ' + nbLignes + ' ligne(s)</div>');
            fenetre.document.write(tableauHtml);
            fenetre.document.write('</div></body></html>');
            fenetre.document.close();
            fenetre.focus();
            fenetre.print();
        }
    </script>

@else
@php
    $all_model = new \App\Models\All_model();
    $numregle = "";
    $numregle1 = "";
    $nbre_reglement = 0;
    $total_montdepot = 0;
    $total_montpaye = 0;
    $total_montrejet = 0;
    $total_montrejet_presta = 0; // Total rejeté par prestataire
    $total_montdepot_presta = 0; // Total dépôt par prestataire
    $total_montpaye_presta = 0; // Total dépôt par prestataire
@endphp

@if(count($donnees) > 0)
    <div class="mb-3"></div>
    <div class="row">
        <div style="border-bottom: 1px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div style="overflow:auto; width:100%; border-radius:5px">
                <div class="card-datatable text-nowrap">
                    <div class="mb-2"></div>
                    <div class="alert alert-info align-items-center" role="alert">
                        <div class="row">
                            <div class="col-md-4">
                                <button onclick="imprime();" type="button" class="btn btn-info waves-effect waves-light me-2" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                    <i class="ti ti-printer"></i>
                                    Imprimer
                                </button>
                                <button onclick="imprimePdf();" type="button" class="btn btn-primary waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.08);">
                                    <i class="ti ti-file-text"></i>
                                    Télécharger PDF
                                </button>
                            </div>
                        </div>
                    </div>
                    <table id="tableau_presta" class="table table-striped" style="width:100%;">
                        <thead>
                            <tr>
                                <th><strong><center>DATE DEPÔT</center></strong></th>
                                <th><strong><center>DATE VALIDATION</center></strong></th>
                                <th><strong><center>SINISTRE</center></strong></th>
                                <th><strong><center>MONTANT DEPOSE</center></strong></th>
                                <th><strong><center>MONTANT PAYE</center></strong></th>
                                <th><strong><center>MONTANT REJET</center></strong></th>

                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($donnees as $key => $value)
                            @php
                                $numregle = $value->numregle;
                                $total_montdepot += $value->montdepot;
                                $total_montpaye += $value->montpaye;
                                $total_montrejet += $value->montrejet;
                                $total_montrejet_presta += $value->montrejet;
                                $total_montdepot_presta += $value->montdepot;
                                $total_montpaye_presta += $value->montpaye;
                                $isNewPresta = ($numregle != $numregle1);
                                $isLastRow = ($key === count($donnees) - 1);
                            @endphp

                            @if($isNewPresta)
                                @if($key > 0)
                                    {{-- Affiche le total dépôt du prestataire précédent --}}
                                    <tr class="table-info" style="background-color:#e3f2fd; color:#1976d2; font-weight:bold;">
                                        <td colspan="3" style="text-align:right; color:#1976d2;">Total des montants du prestataire :</td>
                                        <td style="color:#1976d2">{{ number_format($total_montdepot_presta - $value->montdepot, 0, ',', '.') }}</td>
                                        <td style="color:#1976d2">{{ number_format($total_montpaye_presta - $value->montpaye, 0, ',', '.') }}</td>
                                        <td style="color:#1976d2">{{ number_format($total_montrejet_presta - $value->montrejet, 0, ',', '.') }}</td>
                                        <td></td>
                                    </tr>
                                    @php
                                        $total_montrejet_presta = $value->montrejet;
                                        $total_montdepot_presta = $value->montdepot;
                                        $total_montpaye_presta = $value->montpaye;
                                    @endphp
                                @else
                                    @php
                                        $total_montrejet_presta = $value->montrejet;
                                        $total_montdepot_presta = $value->montdepot;
                                        $total_montpaye_presta = $value->montpaye;
                                    @endphp
                                @endif

                                @php $nbre_reglement++; @endphp
                                <tr>
                                    <td colspan="7">
                                        <span style="font-size: 12pt; width: 100%; text-align: left;" class="badge bg-dark">
                                            <center><span style="font-size: 16pt;">PRESTATAIRE : {{$value->codpresta}} - {{$value->nompresta}} / REGLEMENT : {{$value->numregle}}</span></center>
                                        </span>
                                    </td>
                                </tr>
                            @endif
                            <tr>
                                <td>
                                    <span style="font-size: 12pt;" class="badge bg-label-primary me-1">
                                        <strong>{{ date_fr($value->datdep) }}</strong>
                                    </span>
                                </td>
                                <td>
                                    <span style="font-size: 12pt;" class="badge bg-label-primary me-1">
                                        <strong>
                                            <span class="badge badge-dot bg-success me-1"></span> {{ date_fr($value->datevalide) }}
                                        </strong>
                                    </span>
                                </td>
                                <td>{{ $value->numrecep }}</td>
                                <td>{{ number_format($value->montdepot,0,',','.') }}</td>
                                <td>{{ number_format($value->montpaye,0,',','.') }}</td>
                                <td>{{ number_format($value->montrejet,0,',','.') }}</td>

                            </tr>
                            @php $numregle1 = $value->numregle; @endphp

                            {{-- Si c'est la dernière ligne, afficher le total du dernier prestataire --}}
                            @if($isLastRow)
                                <tr class="table-info" style="background-color:#e3f2fd; color:#1976d2; font-weight:bold;">
                                    <td colspan="3" style="text-align:right;">Total des montants du prestataire :</td>
                                    <td style="color:#1976d2">{{ number_format($total_montdepot_presta, 0, ',', '.') }}</td>
                                    <td style="color:#1976d2">{{ number_format($total_montpaye_presta, 0, ',', '.') }}</td>
                                    <td style="color:#1976d2">{{ number_format($total_montrejet_presta, 0, ',', '.') }}</td>
                                    <td></td>
                                </tr>
                            @endif
                            @endforeach

                            {{-- Ligne de total général --}}
                            <tr class="table-success" style="color:#1976d2; font-weight:bold; font-size: 22px;">
                                <td colspan="3" style="text-align:right;color:#1976d2;"><strong>Total général :</strong></td>
                                <td style="text-align:right;color:#1976d2;"><strong>{{ number_format($total_montdepot,0,',','.') }}</strong></td>
                                <td style="text-align:right;color:#1976d2;"><strong>{{ number_format($total_montpaye,0,',','.') }}</strong></td>
                                <td style="text-align:right;color:#1976d2;"><strong>{{ number_format($total_montrejet,0,',','.') }}</strong></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="mt-2">
                        <span id="nbre_facture" style="font-weight: bold;">Nombre de facture(s) traitée(s) : {{$nbre_reglement}}.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="autorisation_aux_garanties" value="oui">
@else
<br>
<div class="alert alert-warning" role="alert">
    Aucune donnée trouvée.
</div>
@endif


<script>
    $(document).ready(function() {
        try {
            if ($.fn.DataTable) {
                $('#tableau_presta').DataTable({
                    paging: true,
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100],
                    responsive: true,
                    ordering: true,
                    order: [[0, 'desc']],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.10.21/i18n/French.json'
                    }
                });
            }
        } catch (e) {
            console.warn('DataTable init failed:', e);
        }
    });

    function imprime() {
        var tableau = document.getElementById("tableau_presta").outerHTML;
        var nbreFacture = document.getElementById("nbre_facture").textContent;

        var agent = "{{ $nom_user ?? '' }}";
        var periode_deb = "{{ request('date_debut') ?? '' }}";
        var periode_fin = "{{ request('date_fin') ?? '' }}";

        function formatDateFR(dateStr) {
            if (!dateStr) return '';
            var parts = dateStr.split('-');
            if (parts.length === 3) {
                return parts[2] + '/' + parts[1] + '/' + parts[0];
            }
            return dateStr;
        }

        periode_deb = formatDateFR(periode_deb);
        periode_fin = formatDateFR(periode_fin);
        var date_jour = (new Date()).toLocaleDateString('fr-FR');

        var fenetreImpression = window.open('', '', 'height=900,width=1200');
        fenetreImpression.document.write('<html><head><title>Rapport récapitulatif des règlements</title>');
        fenetreImpression.document.write('<meta name="viewport" content="width=device-width, initial-scale=1.0">');
        fenetreImpression.document.write('<style>');
        fenetreImpression.document.write(`
            body {
                font-family: 'Segoe UI', Arial, sans-serif;
                background: #f8fafc;
                color: #222;
                margin: 0;
                padding: 0;
                font-size: 12pt;
            }
            .print-main {
                max-width: 1100px;
                margin: 30px auto;
                background: #fff;
                border-radius: 12px;
                box-shadow: 0 4px 24px rgba(0,0,0,0.10);
                padding: 32px 24px 24px 24px;
            }
            .header-table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 18px;
                background: #e3f2fd;
                border: 2px solid #1976d2;
                border-radius: 10px;
            }
            .header-table td {
                border: none;
                padding: 6px 10px;
                font-size: 1em;
            }
            .logo-cell {
                width: 180px;
                text-align: left;
                vertical-align: top;
            }
            .logo-cell img {
                max-width: 150px;
                max-height: 70px;
                border-radius: 8px;
                background: #fff;
                padding: 4px;
                box-shadow: 0 2px 8px rgba(25,118,210,0.12);
            }
            .titre-cell {
                text-align: center;
                font-size: 65px;
                font-weight: bold;
                color: #1976d2;
                letter-spacing: 1px;
                background: #e3f2fd;
                padding: 8px 0;
            }
            .date-cell {
                text-align: right;
                font-size: 1em;
                color: #222;
                vertical-align: top;
            }
            .info-table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 10px;
                background: #f8fafc;
            }
            .info-table td {
                border: 1px solid #b0bec5;
                padding: 6px 10px;
                font-size: 1em;
            }
            .info-label {
                font-weight: bold;
                color: #1976d2;
                text-align: center;
                background: #e3f2fd;
                width: 120px;
            }
            .info-value {
                font-weight: bold;
                color: #222;
                background: #fff;
            }
            .info-nb {
                color: #d32f2f;
                font-size: 1.2em;
                font-weight: bold;
                text-align: center;
            }
            .tableau-encadre {
                border: 2.5px solid #1976d2;
                border-radius: 10px;
                overflow: hidden;
                background: #fff;
                margin-bottom: 18px;
                box-shadow: 0 2px 12px rgba(25,118,210,0.10);
            }
            table {
                width: 100%;
                border-collapse: collapse;
                background: #fff;
            }
            th, td {
                border: 1px solid #1976d2;
                padding: 8px 6px;
                text-align: center;
                font-size: 1em;
            }
            th {
                background: #e3f2fd;
                color: #1976d2;
                font-weight: bold;
                font-size: 1.05em;
                letter-spacing: 1px;
            }
            tr.presta-header td {
                background: #e3f2fd;
                color: #1976d2;
                font-weight: bold;
                font-size: 1.1em;
                border-top: 2px solid #1976d2;
                border-bottom: 2px solid #1976d2;
                text-align: left;
            }
            tr:nth-child(even) td {
                background: #f5faff;
            }
            tr:nth-child(odd) td {
                background: #fff;
            }
            .total-row td {
                background: #e3f2fd;
                color: #1976d2;
                font-weight: bold;
                font-size: 1.1em;
            }
            @media (max-width: 700px) {
                .print-main {
                    padding: 10px 2px;
                }
                table, th, td {
                    font-size: 0.9em;
                }
                .titre-cell {
                    font-size: 1em;
                }
            }
        `);
        fenetreImpression.document.write('</style></head><body>');
        fenetreImpression.document.write('<div class="print-main">');

        fenetreImpression.document.write(`
            <table class="header-table">
                <tr>
                    <td class="date-cell" style="text-align: right; margin-right: -20px; color: red; font-size: 12px;">
                        <em>Abidjan, Le <span>${date_jour}</span></em>
                    </td>
                </tr>
                <tr>
                    <td class="logo-cell">
                        <img src="{{ asset('thm/img/logoweb.png') }}" alt="SOGEMAD">
                    </td>
                    <td class="titre-cell">
                        <b>SITUATION DES VALIDATIONS DES FACTURES PAR AGENTS</b>
                    </td>
                </tr>
                <tr>
                    <td class="info-label"></td>
                    <td class="info-value"><b style="color:#1976d2;">Période du : </b>${periode_deb} &nbsp; <b style="color:#1976d2;">au</b> &nbsp; ${periode_fin}</td>
                </tr>
            </table>
        `);

        fenetreImpression.document.write(`
            <table class="info-table">
                <tr>
                    <td class="info-label">Nb Facture :</td>
                    <td class="info-nb">${nbreFacture.replace(/\D/g,'')}</td>
                </tr>
            </table>
        `);
        var tableauMod = tableau.replace(
            /<span[^>]*class="badge bg-dark"[^>]*>[\s\S]*?<center><span[^>]*>PRESTATAIRE\s*:\s*([^<]*)\s*-\s*([^<]*)\s*\/\s*REGLEMENT\s*:\s*([^<]*)<\/span><\/center>[\s\S]*?<\/span>/g,
            function(_, codpresta, nompresta) {
                return `<tr class="presta-header"><td colspan="7">PRESTATAIRE : ${nompresta}</td></tr>`;
            }
        );

        fenetreImpression.document.write('<div class="tableau-encadre">');
        fenetreImpression.document.write(tableauMod);
        fenetreImpression.document.write('</div>');

        fenetreImpression.document.write('</div></body></html>');
        fenetreImpression.document.close();
        fenetreImpression.focus();
        fenetreImpression.print();
    }

    function imprimePdf() {
        imprime();
    }
</script>

@endif