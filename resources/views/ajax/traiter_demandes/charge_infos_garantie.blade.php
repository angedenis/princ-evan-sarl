@php
    use App\Models\All_model; $all_model = new All_model();
@endphp
<div style="margin-bottom: 5px;" class="col-md-2">Taux</div>
<div class="col-md-4">
    <span style="width: 100%" class="badge bg-label-primary">{{$infos_garantie[0]->tauxpol ?? 0}}%</span>
</div>
<div style="margin-bottom: 5px;" class="col-md-2">Carence</div>
<div class="col-md-4">
    <span style="width: 100%" class="badge bg-label-primary">{{$infos_garantie[0]->carence ?? 0}} mois</span>
</div>
<div class="col-md-2">Age min.</div>
<div style="margin-bottom: 5px;" class="col-md-4">
    <span style="width: 100%" class="badge bg-label-primary">{{$infos_garantie[0]->agemin ?? 0}}</span>
</div>
<div class="col-md-2">Age max.</div>
<div class="col-md-4">
    <span style="width: 100%" class="badge bg-label-primary">{{$infos_garantie[0]->agemax ?? 0}}</span>
</div>
<div style="margin-bottom: 5px;" class="col-md-12">
    <span style="width: 100%; font-size: 14pt;" class="badge bg-label-primary"> Plafond de garantie : <strong style="color: red;">{{$infos_garantie[0]->plafond ?? 0}} F.CFA</strong></span>
</div>