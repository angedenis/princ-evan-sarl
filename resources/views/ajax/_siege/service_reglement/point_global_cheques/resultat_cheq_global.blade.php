@php
    # var_dump($montant_global_pharmacie); exit;
@endphp
<style>
    .pgc-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(2, 8, 23, 0.08);
        background: #ffffff;
    }
    .pgc-panel {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(2, 8, 23, 0.06);
        background: #ffffff;
        width: 100%;
        padding: 10px 12px;
    }
    .pgc-title {
        font-size: 12.5pt;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 0.2px;
    }
    .pgc-badge {
        background: #eff6ff;
        color: #1e3a8a;
        border-radius: 999px;
        font-size: 15pt;
        font-weight: 800;
        padding: 6px 14px;
        box-shadow: 0 10px 20px rgba(2, 8, 23, 0.10);
    }
</style>
<div class="col-12">
    <div class="card mb-4 pgc-card">
        <div class="card-body">
            <div class="mb-3"></div>
            <div class="mb-3 row">
                <div class="pgc-panel">
                    <div class="row">
                        <div class="mb-1"></div>
                        <div class="col-md-6">
                            <label for="" class="form-label pgc-title"><strong>MONTANT GLOBAL PHARMACIE :</strong></label>
                            <span class="badge pgc-badge">{{number_format($montant_global_pharmacie[0]->montpaye, 0, ',', '.')}}</span> <strong>F.CFA</strong>
                        </div>
                        <div class="col-md-6">
                            <label for="" class="form-label pgc-title"><strong>MONTANT GLOBAL CLINIQUE :</strong></label>
                            <span class="badge pgc-badge">{{number_format($montant_global_clinique[0]->montpaye, 0, ',', '.')}}</span> <strong>F.CFA</strong>
                        </div>
                        <div class="mb-1"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
