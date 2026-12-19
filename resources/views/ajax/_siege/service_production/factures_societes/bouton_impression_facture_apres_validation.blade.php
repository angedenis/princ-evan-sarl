<div class="rg-succes" role="status">
    <i class="ti ti-check" aria-hidden="true"></i>
    <h3>Facture {{ $numfacture }} créée</h3>
    <p>Vous pouvez l'imprimer avec la liste des assurés couverts.</p>
    <div class="rg-succes-actions">
        <a class="rg-btn" href="{{config('app.url')}}impression_facture_client/{{$numfacture}}" target="_blank" rel="noopener"><i class="ti ti-printer" aria-hidden="true"></i> Imprimer la facture</a>
        <a class="rg-btn rg-btn--vert" href="{{config('app.url')}}impression_details_facture_client/{{$numfacture}}" target="_blank" rel="noopener"><i class="ti ti-users" aria-hidden="true"></i> Liste des assurés couverts</a>
    </div>
</div>
