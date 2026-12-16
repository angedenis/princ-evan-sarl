@php
    use App\Models\All_model;
    $all_model = new All_model();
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
                                <button onclick="imprime();" type="button" class="btn btn-info waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                                    <i class="ti ti-printer"></i>
                                    Imprimer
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
                                <!--<th><strong><center>VALIDE PAR</center></strong></th>-->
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
                                        {{-- <td colspan="3" style="text-align:right;">Total des montants du prestataire :</td> --}}
                                        <td colspan="3" style="text-align:right; color:#1976d2;">Total des montants du prestataire :</td>
                                        <td style="color:#1976d2">{{ number_format($total_montdepot_presta - $value->montdepot, 0, ',', '.') }}</td>
                                        <td style="color:#1976d2">{{ number_format($total_montpaye_presta - $value->montpaye, 0, ',', '.') }}</td>
                                        <td style="color:#1976d2">{{ number_format($total_montrejet_presta - $value->montrejet, 0, ',', '.') }}</td>
                                        <td></td>
                                    </tr>
                                    {{-- <tr style="background-color:#e3f2fd; color:#1976d2; font-weight:bold;">
                                    <td colspan="3" style="text-align:right;">Total des montants du prestataire :</td>
                                    <td style="color:#1976d2">{{ number_format($total_montdepot_presta, 0, ',', '.') }}</td>
                                    <td style="color:#3ca855">{{ number_format($total_montpaye_presta, 0, ',', '.') }}</td>
                                    <td style="color:#e54040">{{ number_format($total_montrejet_presta, 0, ',', '.') }}</td>
                                    <td></td>
                                </tr> --}}
                                    {{-- Affiche le total payé du prestataire précédent
                                    <tr style="background:; color:; font-weight:bold;">
                                        <td colspan="5" style="text-align:right;">Total montant rejeté du prestataire :</td>
                                        <td>{{ number_format($total_montpaye_presta - $value->montpaye, 0, ',', '.') }}</td>
                                        <td></td>
                                    </tr>
                                    {{-- Affiche le total rejeté du prestataire précédent --}}
                                    {{-- <tr style="background:; color:; font-weight:bold;">
                                        <td colspan="5" style="text-align:right;">Total montant rejeté du prestataire :</td>

                                        <td></td>
                                    </tr> --}}
                                    @php
                                        $total_montrejet_presta = $value->montrejet;
                                        $total_montdepot_presta = $value->montdepot;
                                        $total_montpaye_presta = $value->montpaye;
                                    @endphp
                                @else
                                        {{-- <tr style="background-color:#e3f2fd; color:#1976d2; font-weight:bold;">
                                    <td colspan="3" style="text-align:right;">Total des montants du prestataire :</td>
                                    <td style="color:#1976d2">{{ number_format($total_montdepot_presta, 0, ',', '.') }}</td>
                                    <td style="color:#3ca855">{{ number_format($total_montpaye_presta, 0, ',', '.') }}</td>
                                    <td style="color:#e54040">{{ number_format($total_montrejet_presta, 0, ',', '.') }}</td>
                                    <td></td>
                                </tr> --}}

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
                                <!--<td>{{ $nom_user }}</td>-->
                            </tr>
                            @php $numregle1 = $value->numregle; @endphp

                            {{-- Si c'est la dernière ligne, afficher le total du dernier prestataire --}}
                            @if($isLastRow)

                                <tr class="table-info" style="background-color:#e3f2fd; color:#1976d2; font-weight:bold;">
                                    {{-- <td colspan="3" style="text-align:right;">Total des montants du prestataire :</td> --}}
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
                        <span id="nbre_facture" style="font-weight: bold;">Nombre de facture(s) traitée(s) : {{$nbre_reglement}}.</span>
                    </table>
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
        // $('#tableau_presta').DataTable();
    });

    function imprime() {
        var tableau = document.getElementById("tableau_presta").outerHTML;
        var nbreFacture = document.getElementById("nbre_facture").textContent;

        // Récupération des infos pour l'en-tête (à adapter selon vos variables)
        var agent = "{{ $nom_user ?? '' }}";
        var periode_deb = "{{ request('date_debut') ?? '' }}";
        var periode_fin = "{{ request('date_fin') ?? '' }}";

        // Fonction pour formater une date yyyy-mm-dd en dd/mm/yyyy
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

        // En-tête avec logo, titre, date
        fenetreImpression.document.write(`
            <table class="header-table">
                <tr>
                    </tr>
                    <td class="date-cell" style="text-align: right; margin-right: -20px; color: red; font-size: 12px;">
                        <em>Abidjan, Le <span>${date_jour}</span></em>
                    </td>
                    </tr>
                    <td class="logo-cell">
                        <img src="{{config('app.url')}}public{{config('app.url')}}public/{{config('app.url')}}public/thm/img/logoweb.png" alt="SOGEMAD">
                    </td>
                    <td class="titre-cell">
                        <b>SITUATION DES VALIDATIONS DES FACTURES PAR AGENTS</b>
                    </td>
                    <tr>
                    <td class="info-label"></td>
                    <td class="info-value"><b style="color:#1976d2;">Période du : </b>${periode_deb} &nbsp; <b style="color:#1976d2;">au</b> &nbsp; ${periode_fin}</td>

                </tr>

            </table>
        `);

        // Infos agent, période, nb facture
        fenetreImpression.document.write(`
            <table class="info-table">
                <tr>
                    <td class="info-label">Agent :</td>
                    <td class="info-value" colspan="4">${agent}</td>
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

        // Supprimer la colonne "VALIDÉ PAR" (7e colonne) dans l'en-tête et les lignes du tableau
        tableauMod = tableauMod
            // Supprimer l'en-tête
            .replace(/<th[^>]*>\s*VALIDE PAR\s*<\/th>/i, '')
            // Supprimer la 7e cellule de chaque ligne de données
            .replace(/(<tr[^>]*>(?:\s*<td[^>]*>.*?<\/td>){6})\s*<td[^>]*>.*?<\/td>/g, '$1');

        // Encadrement du tableau
        fenetreImpression.document.write('<div class="tableau-encadre">');
        fenetreImpression.document.write(tableauMod);
        fenetreImpression.document.write('</div>');

        fenetreImpression.document.write('</div></body></html>');
        fenetreImpression.document.close();
        fenetreImpression.focus();
        fenetreImpression.print();
    }
</script>

{{-- <script>
    function imprime() {
        // Récupère le tableau
        var tableau = document.getElementById("tableau_presta").outerHTML;

        // Récupère le texte du nombre de factures
        var nbreFacture = document.getElementById("nbre_facture").outerHTML;

        // Ouvre une nouvelle fenêtre temporaire
        var fenetreImpression = window.open('', '', 'height=900,width=1200');

        // Contenu HTML à imprimer
        fenetreImpression.document.write('<html><head><title>Impression</title>');
        fenetreImpression.document.write('<style>');
        fenetreImpression.document.write('table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; }');
        fenetreImpression.document.write('th, td { border: 1px solid #000; padding: 8px; text-align: center; }');
        fenetreImpression.document.write('th { background-color: #f2f2f2; }');
        fenetreImpression.document.write('span { font-size: 14px; display: block; margin-top: 15px; }');
        fenetreImpression.document.write('</style></head><body>');
        fenetreImpression.document.write('<h2 style="text-align:center;">Récapitulatif des règlements</h2>');
        fenetreImpression.document.write(tableau);
        fenetreImpression.document.write(nbreFacture); // Ajout ici
        fenetreImpression.document.write('</body></html>');

        fenetreImpression.document.close();
        fenetreImpression.focus();
        fenetreImpression.print();
        fenetreImpression.close();
    }
</script>
 --}}
