<?php
    use App\Models\All_model;
    $all_model = new All_model();
?>

<style>
    .modern-card-result {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 16px 32px rgba(15, 23, 42, 0.12);
        padding: 22px 20px 18px 20px;
        margin-bottom: 28px;
        border: 1px solid #e2e8f0;
    }
    .modern-badge-result {
        background: #eef2ff;
        color: #1d4ed8;
        border: 1px solid #c7d2fe;
        border-radius: 999px;
        font-size: 0.92rem;
        padding: 6px 12px;
        margin: 4px 6px;
        font-weight: 700;
        display: inline-block;
    }
    .modern-photo-result {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        width: 120px;
        height: 120px;
        object-fit: cover;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
        background: #fff;
        margin-bottom: 10px;
    }
    .modern-btn-result {
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.98rem;
        padding: 10px 20px;
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.25);
        margin: 0 8px 8px 0;
        background: linear-gradient(135deg, #2563eb 0%, #0ea5e9 100%);
        color: #fff;
        border: none;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .modern-btn-result:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 24px rgba(37, 99, 235, 0.3);
        color: #fff;
    }
    .modern-divider-result {
        border-top: 1px dashed #cbd5f5;
        margin: 18px 0 12px 0;
    }
</style>

@if(count($resultat) > 0)
<div class="offcanvas-header">
    <span class="badge rounded-pill bg-primary">Résultat trouvé</span>
    <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div style="overflow:auto; height:100%; border-radius:10px" id="div_retour_envoi_code">
    <div id="div_body_offcanvas" class="offcanvas-body my-auto mx-0 flex-grow-0">
        @php $numfam = ""; @endphp
        @foreach($resultat as $value)
        @php $numfam = $value->numfam; @endphp
        <div class="modern-card-result">
            <div class="d-flex align-items-center flex-column">
                <img onclick="selectionne_img_famille('photo_{{$value->matricule}}');" id="div_photo_{{$value->matricule}}" class="modern-photo-result" src="{{photo_assure($value->matricule)}}">
                <input style="display: none;" onchange="upload_image_famille('{{$value->matricule}}'); loadFile(event);" accept="image/png" name="photo_{{$value->matricule}}" id="photo_{{$value->matricule}}" type="file" />
                <div class="mt-2 mb-2">
                    <span class="modern-badge-result">Matricule : {{$value->matricule ?? ''}}</span>
                    <span class="modern-badge-result">Nom : {{$value->nomassure ?? ''}}</span>
                    <span class="modern-badge-result">{{$value->nomcli ?? ''}}</span>
                    @php
                        $objet_date = DateTime::createFromFormat("Y-m-d", $value->datenais ?? '0000-00-00');
                        $annee_naissance = $objet_date->format("Y");
                    @endphp
                    <span class="modern-badge-result">Age : {{date('Y')-$annee_naissance ?? ''}} an(s)</span>
                    <span class="modern-badge-result">Suspension : {{date_fr($value->datesuspend) ?? 'Non suspendu'}}</span>
                    <span class="modern-badge-result">Retrait : {{date_fr($value->datret) ?? 'Non retiré'}}</span>
                    <span class="modern-badge-result" style="background:#fff;color:#e53935; border:2px solid #e53935;">Prime : {{number_format($value->primeprelve, 0, ',', '.') ?? '0'}} F.CFA</span>
                </div>
            </div>
            @if($page == 'rechercher_assure')
            <div class="fw-medium col-md-12 text-center">
                <button onclick="affiche_toutes_informations_famille_assure('{{$value->numfam}}');" type="button" class="modern-btn-result">
                    <i class="ti ti-info-circle"></i> Afficher toutes les informations
                </button>
            </div>
            @endif
            @if($page == 'situation_prelevements')
            <div class="fw-medium col-md-12 text-center">
                <button id="btn_afficher_les_prelements_assure" onclick="afficher_les_prelements_assure('{{$value->numfam}}');" type="button" class="modern-btn-result">
                    <i class="ti ti-list-details"></i> Afficher les prélèvements
                </button>
            </div>
            @endif
        </div>
        <div class="modern-divider-result"></div>
        @endforeach
    </div>
</div>
@if(($page == 'rechercher_assure')&&($numfam != ''))
<div class="fw-medium col-md-12 text-center">
    <button id="btn_affiche_famille" onclick="affiche_toutes_informations_famille_assure('{{$numfam}}');" type="button" class="modern-btn-result">
        <i class="ti ti-info-circle"></i> Afficher toutes les informations
    </button>
</div>
@endif
<input type="hidden" id="resultat_trouve" value="oui">
<input type="hidden" id="numfam_trouvee" value="{{$value->numfam}}">
@if(($page == 'rechercher_assure')&&($numfam != ''))
    <script>
        $(function(){ setTimeout(function(){ $("#btn_affiche_famille")[0].click(); }, 300); });
    </script>
@endif
@if(($page == 'situation_prelevements')&&($numfam != ''))
    <script>
        $(function(){ setTimeout(function(){ $("#btn_afficher_les_prelements_assure")[0].click(); }, 300); });
    </script>
@endif
@else
<div class="offcanvas-header">
    <span></span>
    <button id="btn_ferme_offcanvas" style="color: red;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="alert alert-dark" role="alert">
    Aucune correspondance trouvée.
</div>
<input type="hidden" id="resultat_trouve" value="non">
<input type="hidden" id="numfam_trouvee" value="">
@endif
