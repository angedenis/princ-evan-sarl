<style>
    .modern-card-resultat-pch {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: none;
        padding: 1.2em 1.2em 1.2em 1.2em;
        margin-bottom: 1.2em;
        margin-top: 0.5em;
        min-width: 220px;
        max-width: 100%;
        transition: box-shadow 0.18s;
    }
    .modern-card-resultat-pch .modern-badge-pch {
        background: linear-gradient(90deg, #38bdf8 0%, #2563eb 100%);
        color: #fff;
        font-size: 1.08em;
        font-weight: 600;
        border-radius: 20px;
        padding: 0.5em 1.2em;
        margin-bottom: 1.1em;
        display: inline-block;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        letter-spacing: 0.01em;
    }
    .modern-card-resultat-pch .modern-pch-label {
        font-size: 1.08em;
        color: #334155;
        font-weight: 600;
        margin-bottom: 0.5em;
        display: block;
    }
    .modern-card-resultat-pch .modern-pch-value {
        color: #e11d48;
        font-weight: bold;
        font-size: 1.18em;
        letter-spacing: 0.01em;
        background: #fef2f2;
        border-radius: 8px;
        padding: 0.3em 0.8em;
        display: inline-block;
        margin-left: 0.5em;
    }
    .modern-card-resultat-pch input[type="text"] {
        margin-top: 1em;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 1.08em;
        width: 100%;
        box-shadow: none;
        padding: 0.4em 0.7em;
    }
    .modern-card-resultat-pch input[type="text"]:focus {
        border-color: #38bdf8;
        box-shadow: 0 0 0 2px #38bdf833;
    }
    .modern-alert-pch {
        background: #f1f5f9;
        color: #64748b;
        border-radius: 12px;
        padding: 1.1em 1.2em;
        font-size: 1.08em;
        font-weight: 500;
        margin-top: 1em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        border-left: 5px solid #94a3b8;
    }
    @media (max-width: 700px) {
        .modern-card-resultat-pch {
            padding: 0.5em 0.2em 0.5em 0.2em;
        }
        .modern-card-resultat-pch .modern-badge-pch {
            font-size: 0.98em;
            padding: 0.4em 0.7em;
        }
        .modern-card-resultat-pch .modern-pch-label {
            font-size: 0.98em;
        }
        .modern-card-resultat-pch .modern-pch-value {
            font-size: 1em;
            padding: 0.2em 0.5em;
        }
    }
</style>
@if((count($donnees) > 0)&&($donnees[0]->derniere_pch))
<div class="offcanvas-header" style="border-bottom: none;">
    <span class="modern-badge-pch">Résultat trouvé</span>
    <button id="btn_ferme_offcanvas" style="color: #e11d48;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="modern-card-resultat-pch">
    @foreach($donnees as $value)
        <span class="modern-pch-label">Dernière prise en charge :
            <span class="modern-pch-value">{{$donnees_pch}}</span>
        </span>
    @endforeach
    <input type="text" id="donnees_pch" value="{{$donnees_pch ?? ''}}" readonly>
</div>
@else
<div class="offcanvas-header" style="border-bottom: none;">
    <span></span>
    <button id="btn_ferme_offcanvas" style="color: #e11d48;" type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="modern-alert-pch">
    <i class="ti ti-alert-circle" style="color:#64748b; margin-right:0.5em;"></i>
    Aucune prise de lunettes trouvée pour le matricule saisi.
</div>
@endif
