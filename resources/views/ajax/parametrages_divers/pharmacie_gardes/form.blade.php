
@php($csrf = csrf_token())
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<div class="container py-4">
    <!-- Modal de chargement avec barre de progression -->
    <div class="modal fade" id="modalChargementImport" tabindex="-1" aria-labelledby="modalChargementImportLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalChargementImportLabel">Importation en cours...</h5>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Importation en cours...</label>
                        <div class="progress" style="height: 30px;">
                            <div id="progressBarImport" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%; font-size: 16px;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                        </div>
                        <span class="small text-muted">Veuillez patienter pendant l'importation des données.</span>
                    </div>
                    <div id="importDataPreview" class="bg-light p-2 rounded border" style="max-height:300px; overflow:auto; font-size:13px;"></div>
                </div>
            </div>
        </div>
    </div>
<div class="container-xxl flex-grow-1 container-p-y">
    <h1 class="mb-4">Import des pharmacies de garde</h1>
    <div class="card mb-3">
        <div class="card-body">
            <form id="formImport" action="{{ url('pharmacies-gardes/import') }}" method="post" enctype="multipart/form-data">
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
                <div class="mt-3">
                    <button class="btn btn-primary" type="submit">Importer</button>
                </div>
            </form>
        </div>
    </div>
    <div id="resultat" class="d-none">
        <div class="alert" role="alert"></div>
        <pre class="bg-dark text-white p-3 rounded small"></pre>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>
<script>
document.getElementById('formImport').addEventListener('submit', async function(e){
    e.preventDefault();
    const form = e.currentTarget;
    const data = new FormData(form);
    // Afficher le modal de chargement
    const modal = new bootstrap.Modal(document.getElementById('modalChargementImport'));
    document.getElementById('importDataPreview').innerHTML = '<em>Préparation des données...</em>';
    modal.show();

    // Prévisualisation des données (nom du fichier ou url, mois/date)
    let preview = '';
    const pdfFile = form.querySelector('input[name="pdf"]').files[0];
    const url = form.querySelector('input[name="url"]').value;
    const mois = form.querySelector('input[name="mois_garde"]').value;
    const date = form.querySelector('input[name="date_garde"]').value;
    if(pdfFile) preview += `<b>Fichier PDF :</b> ${pdfFile.name}<br>`;
    if(url) preview += `<b>URL PDF :</b> ${url}<br>`;
    if(mois) preview += `<b>Mois de garde :</b> ${mois}<br>`;
    if(date) preview += `<b>Date précise :</b> ${date}<br>`;
    document.getElementById('importDataPreview').innerHTML = preview || '<em>Aucune donnée fournie.</em>';

    // Animation de la barre de progression
    const progressBar = document.getElementById('progressBarImport');
    let progress = 0;
    progressBar.style.width = '0%';
    progressBar.textContent = '0%';
    progressBar.setAttribute('aria-valuenow', '0');
    let interval = setInterval(() => {
        if (progress < 90) {
            progress += 2 + Math.random() * 3; // Avance irrégulière
            if (progress > 90) progress = 90;
            progressBar.style.width = progress + '%';
            progressBar.textContent = Math.round(progress) + '%';
            progressBar.setAttribute('aria-valuenow', Math.round(progress));
        }
    }, 120);

    // Envoi des données
    const res = await fetch(form.action, { method:'POST', body: data, credentials: 'same-origin' });
    const out = document.getElementById('resultat');
    const alert = out.querySelector('.alert');
    const pre = out.querySelector('pre');
    out.classList.remove('d-none');
    let responseText = '';
    try {
        // On lit le texte de la réponse une seule fois
        responseText = await res.text();
        // On tente de parser le JSON
        const json = JSON.parse(responseText);
        clearInterval(interval);
        progressBar.style.width = '100%';
        progressBar.textContent = '100%';
        progressBar.setAttribute('aria-valuenow', '100');
        alert.className = 'alert ' + (json.success ? 'alert-success' : 'alert-danger');
        alert.textContent = json.success ? 'Import réussi: ' + json.total + ' entrées.' : (json.message || 'Erreur');
        pre.textContent = JSON.stringify(json, null, 2);
        setTimeout(() => { modal.hide(); }, 700);
    } catch (err) {
        clearInterval(interval);
        progressBar.style.width = '100%';
        progressBar.textContent = '100%';
        progressBar.setAttribute('aria-valuenow', '100');
        alert.className = 'alert alert-danger';
        alert.textContent = 'Erreur inattendue';
        pre.textContent = responseText || String(err);
        setTimeout(() => { modal.hide(); }, 700);
    }
});
</script>
