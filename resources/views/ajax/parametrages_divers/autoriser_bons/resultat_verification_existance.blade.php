
@if(count($donnees) > 0)
<div class="offcanvas-header">
    <span class="badge rounded-pill bg-primary">Résultat trouvé</span>
    <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div style="overflow:auto; height:100%; border-radius:5px">
    @foreach($donnees as $value)
    <span style="width: 100%; margin-bottom: 5px;" class="badge bg-label-primary">
        {{$value->pr_nom}} | <i onclick="supprime_la_ligne('pharmaprod', 'pr_code' , '{{$value->pr_code}}');" class="menu-icon tf-icons ti ti-trash" style="color: red;"></i>
    </span>
    @endforeach
</div>
@else
<div class="offcanvas-header">
    <span></span>
    <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="alert alert-dark" role="alert">
    Aucune correspondance trouvée.
</div>
@endif