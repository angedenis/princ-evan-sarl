@php
    use App\Models\All_model; $all_model = new All_model();
    if(count($donnees_visualisation) === 0)
    {
        echo "Aucune donnée trouvée."; exit();
    }
@endphp

<title>Consommation en pharmacie</title>
<style>
    .modern-card-etat {
        background: linear-gradient(120deg, #e3f2fd 0%, #f8fafc 100%);
        border-radius: 14px;
        padding: 24px 18px 18px 18px;
        margin-bottom: 32px;
        border: 2px solid #58b8e5;
    }
    .modern-header-etat {
        background: #58b8e5;
        color: #fff;
        border-radius: 10px;
        padding: 12px 0 12px 0;
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 18px;
    }
    .modern-table-etat {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 18px;
    }
    .modern-table-etat th, .modern-table-etat td {
        padding: 8px 10px;
        font-size: 10.5pt;
        text-align: center;
        border-bottom: 1px solid #e3f2fd;
    }
    .modern-table-etat th {
        background: #e3f2fd;
        color: #1a3557;
        font-weight: 700;
        font-size: 11pt;
    }
    .modern-table-etat tr:last-child td {
        border-bottom: none;
    }
    .modern-table-etat tfoot td {
        background: #d0d5db;
        font-weight: 700;
        font-size: 11pt;
        color: #1a3557;
    }
    .modern-table-etat tbody tr:hover {
        background: #f1f8fe;
    }
    .modern-info-etat {
        font-size: 11pt;
        color: #1a3557;
        margin-bottom: 8px;
    }
    .modern-titre-section {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1a3557;
        margin-bottom: 10px;
    }
    .modern-logo-etat {
        width: 130px;
        height: 50px;
        border-radius: 5px;
    }
</style>
<div class="modern-card-etat">
    <div class="row align-items-center mb-3">
        <div class="col-md-2 text-center">
            <img class="modern-logo-etat" src="{{config('app.url')}}public/thm/img/logoweb.png">
        </div>
        <div class="col-md-8">
            <div class="modern-header-etat">
                CONSOMMATION PHARMACIE EN {{date('Y')}}
            </div>
        </div>
        <div class="col-md-2 text-center">
            <span class="modern-info-etat">{{date_fr(date('Y-m-d'))}}</span>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-md-4 modern-info-etat">
            Assuré : <strong>{{$donnees_visualisation[0]->matricule}} - {{$donnees_visualisation[0]->nomassure}}</strong>
        </div>
        <div class="col-md-4 modern-info-etat">
            Plafond mensuel : <strong style="color: #e53935;">{{number_format($donnees_visualisation[0]->plafpharmacie ?? "0", 0, ',', '.')}}</strong>
        </div>
        <div class="col-md-4 modern-info-etat">
            Plafond annuel : <strong style="color: #e53935;">{{number_format($donnees_visualisation[0]->plafannuelpharm ?? "0", 0, ',', '.')}}</strong>
        </div>
    </div>
    <table class="modern-table-etat">
        <thead>
            <tr>
                <th>N° BON</th>
                <th>PRESTATAIRE</th>
                <th>PRODUITS</th>
                <th>MONTANT BRUT</th>
                <th>PART SOGEMAD</th>
                <th>DATE</th>
            </tr>
        </thead>
        <tbody>
            @php
                $i = 0;
                $total_brut = 0;
                $total_remb = 0;
                $produit_servis = "";
            @endphp
            @foreach($donnees_visualisation as $value)
            @php
                $numbon = $value->numbon;
                // LES PRODUITS SERVIS
                $produits = $all_model->produit_servis($numbon);
                foreach ($produits as $value_prod)
                {
                    $produit_servis = $produit_servis.$value_prod->qteserv." ".$value_prod->pr_nom." = ".$value_prod->prixuni*$value_prod->qteserv."<br>";
                }
            @endphp
            <tr>
                <td>{{$value->numbon}}</td>
                <td>{{$value->nompresta}}</td>
                <td>{!! $produit_servis !!}</td>
                <td>{{number_format($value->mtbon ?? "0", 0, ',', '.')}}</td>
                <td>{{number_format($value->partsogemad ?? "0", 0, ',', '.')}}</td>
                <td>{{date_fr($value->Dateservi)}}</td>
            </tr>
            @php
                $i++;
                $total_brut += $value->mtbon;
                $total_remb += $value->partsogemad;
                $produit_servis = "";
            @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">TOTAUX</td>
                <td>{{number_format($total_brut ?? "0", 0, ',', '.')}}</td>
                <td>{{number_format($total_remb ?? "0", 0, ',', '.')}}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    <span style="font-size: 10pt;"><i>Nombre de ligne(s) : {{$i}}.</i></span><br>
</div>
