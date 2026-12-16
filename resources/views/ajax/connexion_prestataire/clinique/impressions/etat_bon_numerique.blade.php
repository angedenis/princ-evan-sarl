
@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: #f7f9fa;
        color: #222;
        margin: 0;
        padding: 0;
    }
    .bon-container {
        background: #fff;
        max-width: 900px;
        margin: 10px auto 5px auto;
        border-radius: 10px;
        padding: 12px 10px 10px 10px;
    }
    .bon-header {
        display: flex;
        border-bottom: 1px solid #e0e0e0;
        padding-bottom: 6px;
        margin-bottom: 10px;
    }
    .bon-header img {
        width: 90px;
        height: 34px;
        border-radius: 4px;
    }
    .bon-title {
        text-align: center;
        color: #0a3d62;
        font-size: 1.15rem;
        font-weight: 700;
        text-align:center;
        background: #dfe6f3;
        letter-spacing: 0.5px;
        margin: 0 0 10px 0;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }
    th, td {
        padding: 3px 3px;
        font-size: 0.78rem;
    }
    th {
        background: #eaf0fa;
        color: #0a3d62;
        font-weight: bold;
        border: 1px solid #bfc9d1;
    }
    td {
        border: 1px solid #e0e0e0;
    }
    .highlight {
        background: #f1f8e9;
        font-weight: bold;
    }
    .bon-numero {
        color: #e74c3c;
        font-size: 2rem;
        font-weight: bold;
        letter-spacing: 1px;
    }
    .section-title {
        font-size: 0.9rem;
        color: #0a3d62;
        font-weight: 600;
        margin-top: 10px;
        margin-bottom: 4px;
        background: #dfe6f3;
        padding-left: 5px;
        text-align: center;
    }
    .signature-img {
        width: 55px;
        height: 36px;
        border-radius: 4px;
        border: 1px solid #bfc9d1;
        margin-top: 4px;
    }
    .prescription-table th, .prescription-table td {
        font-size: 0.75rem;
        text-align: center;
    }
    .prescription-table td:first-child, .prescription-table th:first-child {
        text-align: center;
    }
    .note {
        font-size: 0.78rem;
        background: #fffbe6;
        border-left: 3px solid #f1c40f;
        padding: 5px 8px;
        margin-top: 10px;
        border-radius: 4px;
    }
    @media (max-width: 700px) {
        .bon-container {
            padding: 4px 1vw;
        }
        .bon-title {
            font-size: 0.95rem;
        }
        th, td {
            font-size: 0.7rem;
            padding: 2px 1px;
        }
    }
</style>


@if(!empty($infos_bon))
    <title>Bon de consultation : {{$infos_bon->numbon}}</title>
    <div class="bon-container">
        <div class="bon-header">
            <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo">
            <div></div>
        </div>
        <div class="bon-title">BON DE CONSULTATION NUMÉRIQUE</div>

        <table>
            <tr>
                <td class="highlight" style="width: 22%">Bon Enrégistré le</td>
                <td style="width: 60%">{{date_fr($datebon)}}</td>
                <td rowspan="4" style="width: 18%; text-align:center; vertical-align:middle; background:#f9f9f9; border:2px solid #e74c3c; border-radius:8px;">
                    <div style="font-size:1.1rem; color:#0a3d62; font-weight:600;">N° DE BON</div>
                    <div class="bon-numero">{{$infos_bon->numbon}}</div>
                </td>
            </tr>
            <tr>
                <td class="highlight">Bon Imprimé le</td>
                <td>{{date_fr(dateheure(3))}}</td>
            </tr>
            <tr>
                <td class="highlight">Bon Imprimé par</td>
                <td>{{$user_connecte ?? ""}}</td>
            </tr>
            <tr>
                <td class="highlight">Exécutant</td>
                <td>{{$infos_bon->nompresta ?? ""}}</td>
            </tr>
        </table>

        <div class="section-title">Informations Patient</div>
        <table>
            <tr>
                <td class="highlight" style="width: 22%">Adhérent</td>
                <td style="width: 58%">{{$assuPrincipal ?? ""}}</td>
                <td rowspan="5" style="width: 20%"></td>
            </tr>
            <tr>
                <td class="highlight">Patient</td>
                <td>{{$infos_assure_bon[0]->nomassure ?? ""}}</td>
            </tr>
            <tr>
                <td class="highlight">Matricule</td>
                <td>{{$infos_bon->matricule ?? ""}}</td>
            </tr>
            <tr>
                <td class="highlight">Né(e) le</td>
                <td>{{date_fr($infos_assure_bon[0]->datenais ?? "0000-00-00")}}</td>
            </tr>
            <tr>
                <td class="highlight">Société</td>
                <td>{{$infos_assure_bon[0]->nomcli ?? ""}}</td>
            </tr>
        </table>

        <div class="section-title">Informations Médicales</div>
        <table>
            <tr>
                <td class="highlight" style="width: 25%">Médecin traitant</td>
                <td style="width: 55%">{{ strtoupper($nomMedecin ?? "") }}</td>
                <td rowspan="4" style="width: 20%; text-align:center; vertical-align:top;">
                    <div style="font-size:0.95rem; color:#888; margin-bottom:6px;">Cachet et Signature (Médecin Traitant)</div>
                    @if($signature != '')
                        <img class="signature-img" src="{{ $signature }}" alt="Signature">
                    @else
                        <div style="height:60px;"></div>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="highlight">Spécialité</td>
                <td>{{ strtoupper($specialiteMedecin ?? "") }}</td>
            </tr>
            <tr>
                <td class="highlight">Nature de l'acte</td>
                <td>{{ strtoupper($natureacte) }}</td>
            </tr>
            <tr>
                <td class="highlight">Code Affection</td>
                <td>
                    @if(count($code_affection) > 0)
                        @php $affection = ""; @endphp
                        @foreach($code_affection as $value)
                            @php $affection = '['.$value->codeaff.'] '.$affection; @endphp
                        @endforeach
                        {{ $affection }}
                    @endif
                </td>
            </tr>
        </table>

        <div class="section-title">Montants</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 30%">Montant Brut</th>
                    <th style="width: 35%">Ticket modérateur</th>
                    <th style="width: 35%">Tiers payeur</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-size:1.15rem; font-weight:600; text-align:center;">{{ $infos_bon->montant }}</td>
                    <td style="font-size:1.15rem; font-weight:600; text-align:center;">{{ ($infos_bon->montant) - ($infos_bon->partsog) }}</td>
                    <td style="font-size:1.15rem; font-weight:600; text-align:center;">{{ $infos_bon->partsog }}</td>
                </tr>
            </tbody>
        </table>

        @if ($prescription_en_ligne == 'oui')
            <div class="section-title">Prescription</div>
            <table class="prescription-table">
                <thead>
                    <tr>
                        <th style="width: 5%">N°</th>
                        <th style="width: 65%; text-align:left;">Médicament</th>
                        <th style="width: 15%">Quantité</th>
                        <th style="width: 15%">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @php $i = 1; @endphp
                    @foreach(@$infos_detailmedics as $value)
                        @php
                            $infos_pharmaprod = $all_model->get_table_where('pharmaprod', 'pr_code', $value->pr_code);
                        @endphp
                        <tr>
                            <td>{{$i}}</td>
                            <td style="text-align:left;">{{ $infos_pharmaprod[0]->pr_nom }}</td>
                            <td>{{ $value->qte }}</td>
                            <td>
                                @if($value->servi == 1)
                                    <span style="color: green;"><i><strong>Déjà servi</strong></i></span>
                                @endif
                            </td>
                        </tr>
                        @php $i++ ; @endphp
                    @endforeach
                </tbody>
            </table>
        @endif
        <div class="note">
            <strong><u>NB</u></strong> : Après la consultation, le numéro de ce bon numérique et les codes d'affection doivent être retranscrits sur l'ordonnance de prescription du médecin.
        </div>
    </div>
@else
    <div class="bon-container" style="text-align:center;">
        <img src="{{config('app.url')}}public/thm/img/logoweb.png" style="width: 130px; height: 50px; border-radius: 5px; margin-bottom: 18px;">
        <div style="font-size:1.2rem; color:#e74c3c; margin: 18px 0;">Ce bon est inexistant.</div>
    </div>
@endif
