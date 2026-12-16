@php
    use App\Models\All_model; $all_model = new All_model();
    $numcli = "";
    $numfam = "";
    $matricule = "";
    $effectif = 0;
@endphp

<div class="etat-patho-global-card">
    <div class="etat-patho-global-header">
        <span class="etat-patho-global-title">{{Session::get('titre_document')}}</span>
    </div>
    <div class="etat-patho-global-table-section">
        <table class="etat-patho-global-table">
            <thead>
                <tr>
                    <th>MATRICULE</th>
                    <th>ASSURÉ</th>
                    <th>PATHOLOGIES</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees as $value)
                    @php
                        $numcli1 = $value->numcli;
                        $numfam1 = $value->numfam;
                    @endphp
                    @if($numcli1 != $numcli)
                        <tr class="etat-patho-global-client-row">
                            <td colspan="3">
                                {{$value->nomcli}}
                            </td>
                        </tr>
                    @endif
                    @if($numfam1 != $numfam)
                        @php
                            $adherent_principal = substr($value->matricule, 0, -2).'01';
                        @endphp
                        <tr class="etat-patho-global-famille-row">
                            <td colspan="3">
                                <i>Famille N° {{$value->numfam}}</i> | <i>Adhérent(e) principal(e) : {{$all_model->adherent_principal_simplement($value->numfam)}}</i>
                            </td>
                        </tr>
                    @endif
                    @if($matricule != $value->matricule)
                        @php $effectif++; @endphp
                    @endif
                    <tr>
                        <td>{{$value->matricule}}</td>
                        <td>{{$value->nomassure}}</td>
                        <td>{{$value->codpat}} | {{$value->libelle_pathologie}}</td>
                    </tr>
                    @php
                        $numcli = $value->numcli;
                        $numfam = $value->numfam;
                        $matricule = $value->matricule;
                    @endphp
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="etat-patho-global-effectif">Effectif : {{$effectif}} assuré(s).</div>
</div>
<style>
.etat-patho-global-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 4px 24px rgba(7,52,96,0.10);
    border: 1.5px solid #5bccf6;
    padding: 2.2rem 2rem 2rem 2rem;
    margin: 0 auto 2.5rem auto;
    max-width: 1100px;
    font-family: 'Segoe UI', Arial, sans-serif;
}
.etat-patho-global-header {
    border-bottom: 2px solid #e3eafc;
    padding-bottom: 0.7rem;
    margin-bottom: 1.2rem;
    text-align: center;
}
.etat-patho-global-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #073460;
    text-decoration: underline;
}
.etat-patho-global-table-section {
    margin-bottom: 1.5rem;
}
.etat-patho-global-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1.2rem;
    font-size: 13px;
}
.etat-patho-global-table thead th {
    background: #e3f2fd;
    color: #073460;
    font-weight: 700;
    padding: 7px 4px;
    border: 1px solid #b6d4fe;
    text-align: center;
}
.etat-patho-global-table tbody td {
    border: 1px solid #c7e1fc;
    padding: 6px 4px;
    text-align: center;
}
.etat-patho-global-table tbody tr:nth-child(even) {
    background: #fafdff;
}
.etat-patho-global-table tbody tr:hover {
    background: #e3f2fd;
}
.etat-patho-global-client-row td {
    background: #a19f9c;
    font-size: 1.08rem;
    font-weight: 700;
    color: #fff;
    text-align: center;
    border: 1px solid #b6d4fe;
    padding: 8px 4px;
}
.etat-patho-global-famille-row td {
    background: #f2f2f2;
    font-size: 1.08rem;
    font-weight: 600;
    color: #073460;
    text-align: center;
    border: 1px solid #b6d4fe;
    padding: 7px 4px;
}
.etat-patho-global-effectif {
    color: #073460;
    font-size: 1.1rem;
    font-weight: 600;
    text-align: right;
    margin-top: 1.2rem;
}
@media (max-width: 900px) {
    .etat-patho-global-card { padding: 1.2rem 0.7rem; }
    .etat-patho-global-title { font-size: 1.1rem; }
    .etat-patho-global-table { font-size: 11px; }
    .etat-patho-global-effectif { font-size: 1rem; }
}
</style>

@php
    Session::forget('titre_document');
    Session::forget('donnees');
@endphp
