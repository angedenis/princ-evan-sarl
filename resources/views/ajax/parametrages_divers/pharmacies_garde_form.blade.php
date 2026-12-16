@php($csrf = csrf_token())
<style>
    .modern-breadcrumb-phgarde {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1.1em 1.5em 1.1em 1.2em;
        margin-bottom: 1.2em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        display: flex;
        align-items: center;
        gap: 0.7em;
        font-size: 1.08em;
    }
    .modern-breadcrumb-phgarde a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-phgarde a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-phgarde {
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.2em 1.2em 1.2em 1.2em;
        border-top: 4px solid #0d6efd;
        border-bottom: 2px solid #0d6efd;
        border-left: 2px solid #0d6efd;
        border-right: 2px solid #0d6efd;
        transition: box-shadow 0.18s;
    }
    .modern-card-phgarde:hover {
        box-shadow: 0 12px 36px 0 rgba(44, 62, 80, 0.18);
    }
    .modern-card-phgarde .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 1em;
        margin-bottom: 0.2em;
    }
    .modern-card-phgarde input.form-control {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 1.08em;
        box-shadow: none;
        transition: border-color 0.2s;
    }
    .modern-card-phgarde input.form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 2px #0d6efd33;
    }
    .modern-btn-import {
        width: 100%;
        background: linear-gradient(90deg, #0d6efd 0%, #2563eb 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.08em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.65em 0;
    }
    .modern-btn-import:hover {
        background: linear-gradient(90deg, #2563eb 0%, #0d6efd 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    @media (max-width: 700px) {
        .modern-breadcrumb-phgarde {
            font-size: 0.98em;
            padding: 0.7em 0.7em 0.7em 0.7em;
        }
        .modern-card-phgarde {
            padding: 0.5em 0.2em 0.5em 0.2em;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="modern-breadcrumb-phgarde">
        <a onclick="appelle_page('accueil')">Accueil</a> /
        <a onclick="appelle_page('parametrages_divers')"><strong>Paramètres divers</strong></a> /
        <span style="color:#2f1c9c;"><i class="menu-icon tf-icons ti ti-file-import"></i> Import Pharmacies de garde</span>
    </div>
    <div class="col-12">
        <div class="modern-card-phgarde">
            <div class="card-body">
                <form id="formImportPharmacieGarde" action="{{ url('pharmacies-gardes/import') }}" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="_token" value="{{ $csrf }}">
                    <div class="mb-3">
                        <label class="form-label">PDF (fichier)</label>
                        <input type="file" name="pdf" accept="application/pdf" class="form-control">
                        <div class="form-text">Ou bien fournissez une URL ci-dessous.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL du PDF</label>
                        <input type="url" name="url" class="form-control" placeholder="https://.../pharmacies_garde.pdf">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Mois de garde (recommandé)</label>
                            <input type="month" name="mois_garde" class="form-control" placeholder="YYYY-MM">
                            <div class="form-text">Format: YYYY-MM. Exemple: 2025-09</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date précise (optionnel)</label>
                            <input type="date" name="date_garde" class="form-control">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="modern-btn-import">
                            <i class="menu-icon tf-icons ti ti-upload"></i> Importer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="resultat" class="d-none">
        <div class="alert alert-info">Résultat de l'importation :</div>
        <pre></pre>
    </div>
</div>
<script>
document.getElementById('formImportPharmacieGarde').addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = this;
    const data = new FormData(form);
    // Affichage d'une modale ou d'un loader ici si besoin
    let preview = '';
    const pdfFile = form.querySelector('input[name="pdf"]').files[0];
    const url = form.querySelector('input[name="url"]').value;
    const mois = form.querySelector('input[name="mois_garde"]').value;
    const date = form.querySelector('input[name="date_garde"]').value;
    if(pdfFile) preview += `<b>Fichier PDF :</b> ${pdfFile.name}<br>`;
    if(url) preview += `<b>URL PDF :</b> ${url}<br>`;
    if(mois) preview += `<b>Mois de garde :</b> ${mois}<br>`;
    if(date) preview += `<b>Date précise :</b> ${date}<br>`;
    // Animation de la barre de progression (optionnelle)
    const res = await fetch(form.action, { method:'POST', body: data, credentials: 'same-origin' });
    const out = document.getElementById('resultat');
    const alert = out.querySelector('.alert');
    const pre = out.querySelector('pre');
    out.classList.remove('d-none');
    let responseText = '';
    try {
        responseText = await res.text();
        pre.textContent = responseText;
        alert.classList.remove('alert-info');
        if(res.ok) {
            alert.classList.add('alert-success');
            alert.textContent = 'Importation réussie !';
        } else {
            alert.classList.add('alert-danger');
            alert.textContent = 'Erreur lors de l\'importation.';
        }
    } catch (err) {
        alert.classList.add('alert-danger');
        alert.textContent = 'Erreur lors de la communication avec le serveur.';
        pre.textContent = err.toString();
    }
});
</script>
