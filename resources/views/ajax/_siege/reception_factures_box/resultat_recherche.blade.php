
<style>
    .modern-card-factures {
        background: #f8fafc;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(60, 72, 88, 0.10);
        border: none;
        padding: 1.5rem 1.2rem 1.2rem 1.2rem;
        margin-bottom: 1.2rem;
        margin-top: 0.5rem;
        transition: box-shadow 0.3s;
        position: relative;
    }
    .modern-card-factures .modern-badge-title {
        font-size: 1.01rem;
        color: #fff;
        font-weight: 600;
        background: linear-gradient(90deg, #667eea 0%, #58b8e5 100%);
        border-radius: 12px;
        padding: 0.3rem 1.1rem;
        margin-bottom: 0.7rem;
        display: inline-block;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 6px rgba(102, 126, 234, 0.13);
    }
    .modern-card-factures .modern-numregle {
        font-size: 1.08rem;
        font-weight: 600;
        color: #2d2d44;
        background: #e3e8f7;
        border-radius: 8px;
        padding: 0.2rem 0.8rem;
        margin-bottom: 0.2rem;
        display: block;
        text-align: center;
        letter-spacing: 0.2px;
    }
    .modern-card-factures .modern-montant {
        font-size: 1.08rem;
        font-weight: 700;
        color: #56ab2f;
        background: #eafbe7;
        border-radius: 8px;
        padding: 0.2rem 0.8rem;
        margin-bottom: 0.2rem;
        display: block;
        text-align: center;
        letter-spacing: 0.2px;
    }
    .modern-card-factures .modern-divider {
        font-size: 1.01rem;
        color: #5a5a7a;
        font-weight: 500;
        background: #f4f7fd;
        border-radius: 7px;
        padding: 0.18rem 0.7rem;
        margin: 0.7rem 0 0.7rem 0;
        display: inline-block;
        letter-spacing: 0.2px;
    }
    .modern-card-factures .modern-btn-valider {
        border-radius: 10px;
        font-weight: 600;
        font-size: 1.05rem;
        box-shadow: 0 2px 8px rgba(60, 72, 88, 0.10);
        background: linear-gradient(90deg, #56ab2f 0%, #a8e063 100%);
        color: #fff;
        border: none;
        padding: 0.6rem 2rem;
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        letter-spacing: 0.2px;
        width: 100%;
        margin-top: 0.5rem;
    }
    .modern-card-factures .modern-btn-valider:hover {
        background: linear-gradient(90deg, #a8e063 0%, #56ab2f 100%);
        color: #fff;
        box-shadow: 0 4px 16px rgba(60, 72, 88, 0.13);
    }
    @media (max-width: 900px) {
        .modern-card-factures {
            padding: 1.1rem 0.5rem 1.1rem 0.5rem;
        }
        .modern-card-factures .modern-btn-valider {
            padding: 0.7rem 0;
        }
    }
</style>
@if(count($donnees) > 0)
<div class="offcanvas-header" style="background: #f8fafc; border-radius: 16px 16px 0 0; border-bottom: 1px solid #e3e8f7;">
    <span class="modern-badge-title">FACTURES GÉNÉRÉES SUR LA PÉRIODE</span>
    <button id="btn_ferme_offcanvas" style="color: #e74c3c;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="modern-card-factures corps_ofcanvas">
    <div class="mb-3 row">
        @php $total = 0; @endphp
        @foreach($donnees as $value)
            <div class="col-md-5 mb-2">
                <span class="modern-numregle">{{$value->numregle}}</span>
            </div>
            <div class="col-md-6 mb-2">
                <span class="modern-montant">{{number_format($value->montpaye, 0, ',', '.')}} F.CFA</span>
            </div>
            @php $total = $total + $value->montpaye; @endphp
        @endforeach
    </div>
    <div class="text-center">
        <span class="modern-divider">Montant total généré</span>
    </div>
    <div class="col-md-12 mb-2 text-center">
        <span class="modern-montant" style="font-size: 1.18rem;">{{number_format($total, 0, ',', '.')}} F.CFA</span>
    </div>
    <div class="mt-3">
        <button type="button" onclick="valider_depot_facture_box();" class="modern-btn-valider">
            <i class='menu-icon tf-icons ti ti-check'></i> Valider le dépôt de facture
        </button>
    </div>
</div>
@else
<div class="offcanvas-header" style="background: #f8fafc; border-radius: 16px 16px 0 0; border-bottom: 1px solid #e3e8f7;">
    <span></span>
    <button id="btn_ferme_offcanvas" style="color: #e74c3c;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="alert alert-dark" role="alert">
    Aucune facture trouvée.
</div>
@endif
<input type="hidden" id="total_facture" value="{{$total ?? ''}}">
<input type="hidden" id="periode" value="{{$periode ?? ''}}">
<input type="hidden" id="codpresta" value="{{$prestataire ?? ''}}">
