@php
    use App\Models\All_model;
    $all_model = new All_model();
@endphp
<div class="product-catalog-table-wrap">
    <table id="tableau" class="product-catalog-table table" style="width:100%;">
        <thead>
            <tr>
                <th>Actions</th>
                <th>Produit</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produits as $value)
            @php
                $verif = $all_model->verifie_si_parametrage_carte($value->codprod);
                if(count($verif) > 0){$autorisation_suppression = 'non';}else{$autorisation_suppression = 'oui';}
            @endphp
            <tr>
                <td>
                    <div class="product-catalog-actions">
                        @if($autorisation_suppression == 'oui')
                        <button onclick="supprime_la_ligne('produit', 'codprod', '{{$value->codprod}}', 'creation_produit');" title="Supprimer le produit" aria-label="Supprimer le produit" type="button" class="product-icon-button product-icon-danger"><i class="tf-icons ti ti-trash"></i></button>
                        @endif
                        <button onclick="modifier_produit('{{$value->codprod}}', '{{addslashes($value->libprod)}}', '{{$value->mtprod}}', '{{$value->enfsup}}', '{{$value->plafamille}}', '{{$value->plamembre}}', '{{$value->numniv}}', '{{$value->codbranche}}', '{{$value->agemax}}');" title="Modifier le produit" aria-label="Modifier le produit" type="button" class="product-icon-button"><i class="tf-icons ti ti-edit"></i></button>
                        <button onclick="parametrage_carte('{{$value->codprod}}', '{{$value->libprod}}', '{{$value->numniv}}');" title="Paramétrer les cartes" aria-label="Paramétrer les cartes" type="button" class="product-icon-button"><i class="tf-icons ti ti-settings"></i></button>
                        <button onclick="gestion_avenant('{{$value->codprod}}', '{{$value->libprod}}', '{{$value->numniv}}');" title="Gérer l'avenant" aria-label="Gérer l'avenant" type="button" class="product-icon-button"><i class="tf-icons ti ti-file"></i></button>
                    </div>
                </td>
                <td>
                    <div class="product-summary">
                        <span class="product-summary-code">{{$value->codprod}}</span>
                        <span class="product-summary-name">{{$value->libprod}}</span>
                        <span class="product-summary-meta">Niveau : {{$value->numniv}}</span>
                        <span class="product-summary-amount">{{number_format($value->mtprod, 0, ',', '.')}} F.CFA</span>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<input type="hidden" id="numcli" value="{{$numcli ?? '0'}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
</script>