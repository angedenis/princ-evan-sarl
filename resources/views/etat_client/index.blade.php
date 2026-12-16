@extends('layouts.app')

@section('content')
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-1">
                            <i class="ti ti-file-report me-2"></i>
                            Rapport d'État Client
                        </h4>
                        <p class="card-subtitle mb-0">Générer un rapport structuré avec graphiques</p>
                    </div>
                    <div>
                        <button type="button" class="btn btn-primary" onclick="ouvrirParametres()">
                            <i class="ti ti-settings me-1"></i> Nouveau rapport
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-0">
                        <h6 class="alert-heading">
                            <i class="ti ti-info-circle me-2"></i>
                            Ce rapport contiendra :
                        </h6>
                        <ul class="mb-0">
                            <li>Nombre de bénéficiaires par filiation par produit</li>
                            <li>Nombre de bénéficiaires par filiation par produit ayant consommé</li>
                            <li>Cumul des factures reçues</li>
                            <li>État des factures reçues mois/mois</li>
                            <li>État global des consommations par famille par produit</li>
                            <li>État global des consommations par famille par produit en pharmacie</li>
                            <li>État nombre de pathologies des assurés principaux</li>
                            <li>État nombre de pathologies des bénéficiaires</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Formulaire caché pour générer le PDF -->
<form action="{{ route('etat_client.generer') }}" method="POST" id="formEtatClient" style="display:none;">
    @csrf
    <input type="hidden" id="pdf_client_id" name="client_id">
    <input type="hidden" id="pdf_date_debut" name="date_debut">
    <input type="hidden" id="pdf_date_fin" name="date_fin">
    <button type="submit"></button>
    <!-- bouton furtif pour submit via JS -->
    <input type="submit" style="display:none;">
    <!-- compat -->
</form>

<!-- Formulaire caché pour générer le PDF avec graphiques -->
<form action="{{ route('etat_client.generer_avec_images') }}" method="POST" id="formEtatClientAvecImages" style="display:none;">
    @csrf
    <input type="hidden" id="pdf_client_id_images" name="client_id">
    <input type="hidden" id="pdf_date_debut_images" name="date_debut">
    <input type="hidden" id="pdf_date_fin_images" name="date_fin">
    <button type="submit"></button>
    <!-- bouton furtif pour submit via JS -->
    <input type="submit" style="display:none;">
    <!-- compat -->
</form>

<!-- Formulaire caché pour ouvrir l'aperçu dans un nouvel onglet -->
<form action="{{ route('etat_client.apercu') }}" method="POST" id="formApercuNouvelOnglet" target="_blank" style="display:none;">
    @csrf
    <input type="hidden" id="apercu_client_id" name="client_id">
    <input type="hidden" id="apercu_date_debut" name="date_debut">
    <input type="hidden" id="apercu_date_fin" name="date_fin">
    <button type="submit"></button>
    <input type="submit" style="display:none;">
    <!-- compat -->
</form>

<!-- Formulaire caché pour générer le PDF avec images PNG -->
<form action="{{ route('etat_client.generer_avec_images_png') }}" method="POST" id="formEtatClientAvecImagesPNG" style="display:none;">
    @csrf
    <input type="hidden" id="pdf_client_id_images_png" name="client_id">
    <input type="hidden" id="pdf_date_debut_images_png" name="date_debut">
    <input type="hidden" id="pdf_date_fin_images_png" name="date_fin">
    <button type="submit"></button>
    <!-- bouton furtif pour submit via JS -->
    <input type="submit" style="display:none;">
    <!-- compat -->
</form>

<!-- Modal Paramètres (année + client) -->
<div class="modal fade" id="modalParametres" tabindex="-1" aria-labelledby="modalParametresLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 3px solid #e74c3c;">
                <h5 class="modal-title" id="modalParametresLabel">
                    <i class="ti ti-settings me-2"></i>
                    Paramètres du rapport
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="param_client_id" class="form-label"><strong>Client</strong></label>
                    <select class="form-select" id="param_client_id" required>
                        <option value="">Sélectionner un client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->numcli }}">{{ $client->nomcli }} ({{ $client->numcli }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="param_annee" class="form-label"><strong>Année</strong></label>
                    <select class="form-select" id="param_annee" required>
                        @php
                            $anneeCourante = (int)date('Y');
                        @endphp
                        <option value="">Sélectionner l'année</option>
                        @for($y = $anneeCourante; $y >= $anneeCourante - 10; $y--)
                            <option value="{{ $y }}" {{ $y === $anneeCourante ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="lancerApercu()">
                    <i class="ti ti-eye me-1"></i> Voir l'aperçu
                </button>
            </div>
        </div>
    </div>

</div>

<!-- Modal Aperçu -->
<div class="modal fade" id="modalApercu" tabindex="-1" aria-labelledby="modalApercuLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 3px solid #3498db;">
                <h5 class="modal-title" id="modalApercuLabel">
                    <i class="ti ti-eye me-2"></i>
                    Aperçu du Rapport
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="contenuApercu">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2">Chargement de l'aperçu...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-danger" onclick="imprimerApercu()">
                    <i class="ti ti-printer me-1"></i> Imprimer
                </button>
                <button type="button" class="btn btn-primary" onclick="genererPDF()">
                    <i class="ti ti-download me-1"></i>
                    Télécharger PDF
                </button>
                <button type="button" class="btn btn-success" onclick="genererPDFAvecImages()">
                    <i class="ti ti-chart-pie me-1"></i>
                    PDF avec Graphiques
                </button>
                <button type="button" class="btn btn-info" onclick="genererPDFAvecImagesPNG()">
                    <i class="ti ti-image me-1"></i>
                    PDF avec Images PNG
                </button>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
let contexteCourant = { clientId: null, annee: null, dateDebut: null, dateFin: null };

function ouvrirParametres() {
    const m = new bootstrap.Modal(document.getElementById('modalParametres'));
    m.show();
}

function lancerApercu(){
    const clientId = document.getElementById('param_client_id').value;
    const annee = document.getElementById('param_annee').value;
    if (!clientId || !annee) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'warning', title: 'Attention', text: "Veuillez sélectionner le client et l'année." });
        } else {
            alert("Veuillez sélectionner le client et l'année.");
        }
        return;
    }

    const dateDebut = `${annee}-01-01`;
    const dateFin = `${annee}-12-31`;

    // Mémoriser pour PDF et impression
    contexteCourant = { clientId, annee, dateDebut, dateFin };
    document.getElementById('pdf_client_id').value = clientId;
    document.getElementById('pdf_date_debut').value = dateDebut;
    document.getElementById('pdf_date_fin').value = dateFin;
    document.getElementById('pdf_client_id_images').value = clientId;
    document.getElementById('pdf_date_debut_images').value = dateDebut;
    document.getElementById('pdf_date_fin_images').value = dateFin;

    // Fermer le modal paramètres
    bootstrap.Modal.getInstance(document.getElementById('modalParametres')).hide();

    // Ouvrir l'aperçu dans un nouvel onglet via formulaire POST
    document.getElementById('apercu_client_id').value = clientId;
    document.getElementById('apercu_date_debut').value = dateDebut;
    document.getElementById('apercu_date_fin').value = dateFin;
    document.getElementById('formApercuNouvelOnglet').submit();
}

function genererPDF() {
    if (!contexteCourant.clientId || !contexteCourant.dateDebut || !contexteCourant.dateFin) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'warning', title: 'Attention', text: 'Veuillez d\'abord générer un aperçu.' });
        } else {
            alert('Veuillez d\'abord générer un aperçu.');
        }
        return;
    }
    document.getElementById('formEtatClient').submit();
}

function genererPDFAvecImages() {
    if (!contexteCourant.clientId || !contexteCourant.dateDebut || !contexteCourant.dateFin) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'warning', title: 'Attention', text: 'Veuillez d\'abord générer un aperçu.' });
        } else {
            alert('Veuillez d\'abord générer un aperçu.');
        }
        return;
    }

    // Afficher un message de chargement
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Génération en cours...',
            text: 'Création du rapport avec graphiques, veuillez patienter.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    } else {
        alert('Génération en cours... Création du rapport avec graphiques, veuillez patienter.');
    }

    document.getElementById('formEtatClientAvecImages').submit();
}

function imprimerApercu() {
    window.print();
}

// Alias global pour compatibilité avec anciens onclick
window.apercuRapport = lancerApercu;

// Changement de page pour l'aperçu (pagination par section)
window.changeApercuPage = function(section, page) {
    if (!contexteCourant.clientId) return;
    const body = {
        client_id: contexteCourant.clientId,
        date_debut: contexteCourant.dateDebut,
        date_fin: contexteCourant.dateFin
    };
    body['page_' + section] = page;
    ensureCsrfToken(function(token){
        fetch('{{ route('etat_client.apercu') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token || ''
            },
            body: JSON.stringify(body)
        })
        .then(r => r.text())
        .then(html => {
            const container = document.getElementById('contenuApercu');
            container.innerHTML = html;
            initApercuCharts();
        })
        .catch(() => { /* noop */ });
    });
}

function ensureChartJs(cb){
    if (window.Chart) return cb();
    const s = document.createElement('script');
    s.src = 'https://cdn.jsdelivr.net/npm/chart.js';
    s.onload = function() {
        // Charger le plugin datalabels après Chart.js
        const datalabelsScript = document.createElement('script');
        datalabelsScript.src = 'https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js';
        datalabelsScript.onload = cb;
        document.head.appendChild(datalabelsScript);
    };
    document.head.appendChild(s);
}

function initApercuCharts(){
    ensureChartJs(function(){
        try {
            const benefEl = document.getElementById('json-beneficiaires');
            const moisEl = document.getElementById('json-factures-mois');
            const consommationsEl = document.getElementById('json-consommations');
            const consommationsPharmacieEl = document.getElementById('json-consommations-pharmacie');
            const beneficiairesAyantConsommeEl = document.getElementById('json-beneficiaires-ayant-consomme');
            const beneficiairesEl = document.getElementById('json-beneficiaires');
            const pathologiesAssurePrincipalEl = document.getElementById('json-pathologies-assure-principal');
            const pathologiesBeneficiaireEl = document.getElementById('json-pathologies-beneficiaire');
            const garantiesEl = document.getElementById('json-garanties');

            if (benefEl){
                const benef = JSON.parse(benefEl.textContent || '[]');
                const labels1 = benef.map(it => `${it.libfiliation || ''} - ${it.libprod || ''}`);
                const values1 = benef.map(it => Number(it.nombre_beneficiaires || 0));
                const ctx1 = document.getElementById('chartBeneficiaires');
                if (ctx1 && labels1.length){
                    new Chart(ctx1, { type: 'bar', data: { labels: labels1, datasets: [{ label: 'Bénéficiaires', data: values1, backgroundColor: 'rgba(52,152,219,0.8)', borderColor: 'rgba(52,152,219,1)', borderWidth: 1 }] }, options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } } });
                }
            }


            if (moisEl){
                const mois = JSON.parse(moisEl.textContent || '[]');
                const labels2 = mois.map(it => { try { return new Date((it.mois||'')+'-01').toLocaleDateString('fr-FR',{month:'short',year:'numeric'});} catch(e){ return it.mois || ''; } });
                const values2 = mois.map(it => Number(it.montant_total || 0));
                const ctx2 = document.getElementById('chartFacturesMois');
                if (ctx2 && labels2.length){
                    new Chart(ctx2, { type: 'line', data: { labels: labels2, datasets: [{ label: 'Montant total (FCFA)', data: values2, borderColor: 'rgba(231,76,60,1)', backgroundColor: 'rgba(231,76,60,0.1)', tension: 0.1, fill: true }] }, options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } } });
                }
            }


            if (consommationsEl){
                const consommations = JSON.parse(consommationsEl.textContent || '[]');
                const labels3 = consommations.map(it => `${it.libfiliation || ''} - ${it.libprod || ''}`);
                const values3 = consommations.map(it => Number(it.nombre_beneficiaires || 0));
                const ctx3 = document.getElementById('chartConsommations');
                if (ctx3 && labels3.length){
                    new Chart(ctx3, { type: 'bar', data: { labels: labels3, datasets: [{ label: 'Consommations', data: values3, backgroundColor: 'rgba(231,76,60,0.8)', borderColor: 'rgba(231,76,60,1)', borderWidth: 1 }] }, options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } } });
                }
            }

            if (consommationsPharmacieEl){
                const consommationsPharmacie = JSON.parse(consommationsPharmacieEl.textContent || '[]');
                const labels4 = consommationsPharmacie.map(it => `${it.libfiliation || ''}`);
                const values4 = consommationsPharmacie.map(it => Number(it.montant_total || 0));
                const ctx4 = document.getElementById('chartConsommationsPharmacie');
                if (ctx4 && labels4.length){
                    new Chart(ctx4, { type: 'bar', data: { labels: labels4, datasets: [{ label: 'Montant consommé (FCFA)', data: values4, backgroundColor: 'rgba(23,162,184,0.8)', borderColor: 'rgba(23,162,184,1)', borderWidth: 1 }] }, options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } } });
                }
            }



            if (beneficiairesAyantConsommeEl){
                const beneficiairesAyantConsomme = JSON.parse(beneficiairesAyantConsommeEl.textContent || '[]');
                const labels5 = beneficiairesAyantConsomme.map(it => `${it.libfiliation || ''} - ${it.libprod || ''}`);
                const values5 = beneficiairesAyantConsomme.map(it => Number(it.nombre_beneficiaires || 0));
                const ctx5 = document.getElementById('chartBeneficiairesAyantConsomme');
                if (ctx5 && labels5.length){
                    new Chart(ctx5, { type: 'bar', data: { labels: labels5, datasets: [{ label: 'Bénéficiaires ayant consommé', data: values5, backgroundColor: 'rgba(231,76,60,0.5)', borderColor: 'rgba(231,76,60,0.9)', borderWidth: 1 }] }, options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } } });
                }
            }

            // if (beneficiairesEl){
            //     const beneficiaires = JSON.parse(beneficiairesEl.textContent || '[]');
            //     const labels6 = beneficiaires.map(it => `${it.libfiliation || ''} - ${it.libprod || ''}`);
            //     const values6 = beneficiaires.map(it => Number(it.nombre_beneficiaires || 0));
            //     const ctx6 = document.getElementById('chartBeneficiaires');
            //     if (ctx6 && labels6.length){
            //         new Chart(ctx6, { type: 'bar', data: { labels: labels6, datasets: [{ label: 'Bénéficiaires', data: values6, backgroundColor: 'rgba(52,152,219,0.8)', borderColor: 'rgba(52,152,219,1)', borderWidth: 1 }] }, options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } } });
            //     }
            // }

            if (pathologiesAssurePrincipalEl){
                const pathologiesAssurePrincipal = JSON.parse(pathologiesAssurePrincipalEl.textContent || '[]');
                const labels7 = pathologiesAssurePrincipal.map(it => `${it.libpathologie || ''}`);
                const values7 = pathologiesAssurePrincipal.map(it => Number(it.nombre_beneficiaires || 0));
                const ctx7 = document.getElementById('chartPathologiesAssurePrincipal');
                if (ctx7 && labels7.length){
                    new Chart(ctx7, { type: 'bar', data: { labels: labels7, datasets: [{ label: 'Pathologies des assurés principaux', data: values7, backgroundColor: 'rgba(231,76,60,0.8)', borderColor: 'rgba(231,76,60,1)', borderWidth: 1 }] }, options: { responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } } });
                }
            }

            if(garantiesEl){
                const garanties = JSON.parse(garantiesEl.textContent || '[]');

                // Regrouper les garanties par filiation similaire
                const garantiesGrouped = {};
                garanties.forEach(it => {
                    const libprod = it.libprod || '';
                    const libtypgar = it.libtypgar || '';
                    const montant = Number(it.montant_total || 0);

                    // Créer une clé de regroupement basée sur la similarité des noms
                    let key = libprod;

                    // Si le libtypgar contient des mots similaires, les regrouper
                    if (libtypgar.toLowerCase().includes('hospitalisation') || libtypgar.toLowerCase().includes('hosp')) {
                        key += ' - Hospitalisation';
                    } else if (libtypgar.toLowerCase().includes('consultation') || libtypgar.toLowerCase().includes('consult')) {
                        key += ' - Consultation';
                    } else if (libtypgar.toLowerCase().includes('pharmacie') || libtypgar.toLowerCase().includes('medicament')) {
                        key += ' - Pharmacie';
                    } else if (libtypgar.toLowerCase().includes('analyse') || libtypgar.toLowerCase().includes('laboratoire')) {
                        key += ' - Analyses';
                    } else if (libtypgar.toLowerCase().includes('chirurgie') || libtypgar.toLowerCase().includes('operation')) {
                        key += ' - Chirurgie';
                    } else if (libtypgar.toLowerCase().includes('dentaire') || libtypgar.toLowerCase().includes('dent')) {
                        key += ' - Soins dentaires';
                    } else if (libtypgar.toLowerCase().includes('optique') || libtypgar.toLowerCase().includes('lunette')) {
                        key += ' - Optique';
                    } else {
                        key += ` - ${libtypgar}`;
                    }

                    if (garantiesGrouped[key]) {
                        garantiesGrouped[key] += montant;
                    } else {
                        garantiesGrouped[key] = montant;
                    }
                });

                const labels6 = Object.keys(garantiesGrouped);
                const values6 = Object.values(garantiesGrouped);

                const ctx6 = document.getElementById('chartGaranties');
                if (ctx6 && labels6.length){
                    const total = values6.reduce((sum, val) => sum + val, 0);

                    // Créer un conteneur pour les pourcentages au-dessus du graphique
                    const chartContainer = ctx6.parentElement;
                    const percentageContainer = document.createElement('div');
                    percentageContainer.className = 'mb-2 text-center';
                    percentageContainer.style.cssText = 'font-size: 14px; font-weight: bold; color: #2c3e50;';

                    // Calculer et afficher les pourcentages
                    const percentages = values6.map((value, index) => {
                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                        return `${labels6[index]}: ${percentage}%`;
                    });

                    percentageContainer.innerHTML = percentages.join(' | ');
                    chartContainer.insertBefore(percentageContainer, ctx6);

                    new Chart(ctx6, {
                        type: 'pie',
                        data: {
                            labels: labels6,
                            datasets: [{
                                label: 'Garanties',
                                data: values6,
                                backgroundColor: labels6.map((_, i) => `hsl(${(i * 137.5) % 360}, 70%, 60%)`),
                                borderColor: '#ffffff',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'right', align: 'start' },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            const value = context.parsed;
                                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                            return `${context.label}: ${value.toLocaleString()} FCFA (${percentage}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }
        } catch(e){ /* noop */ }
    });
}

function getCsrfFromDom(){
    if (window.CSRF_TOKEN) return window.CSRF_TOKEN;
    const meta = document.querySelector('meta[name="csrf-token"]');
    const token = meta ? meta.getAttribute('content') : null;
    if (token) { window.CSRF_TOKEN = token; return token; }
    const hidden = document.querySelector('input[name="_token"]');
    if (hidden && hidden.value) { window.CSRF_TOKEN = hidden.value; return hidden.value; }
    return null;
}

function ensureCsrfToken(cb){
    const t = getCsrfFromDom();
    if (t) return cb(t);
    fetch('/refresh-csrf', { method: 'GET', cache: 'no-store' })
        .then(r => r.json())
        .then(d => { window.CSRF_TOKEN = d && d.csrf ? d.csrf : ''; cb(window.CSRF_TOKEN); })
        .catch(() => cb(''));
}

// Fonction pour générer le rapport avec images PNG
function genererPDFAvecImagesPNG() {
    if (!contexteCourant.clientId || !contexteCourant.dateDebut || !contexteCourant.dateFin) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'warning', title: 'Attention', text: 'Veuillez d\'abord générer un aperçu.' });
        } else {
            alert('Veuillez d\'abord générer un aperçu.');
        }
        return;
    }

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Génération en cours...',
            text: 'Création du rapport avec images PNG...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    } else {
        alert('Génération du rapport avec images PNG en cours...');
    }

    // Remplir le formulaire caché avec les valeurs du contexte
    document.getElementById('pdf_client_id_images_png').value = contexteCourant.clientId;
    document.getElementById('pdf_date_debut_images_png').value = contexteCourant.dateDebut;
    document.getElementById('pdf_date_fin_images_png').value = contexteCourant.dateFin;

    // Soumettre le formulaire
    document.getElementById('formEtatClientAvecImagesPNG').submit();
}
</script>

<style>
@media print {
    /* Afficher tout le contenu des onglets pendant l'impression */
    .nav-tabs, .modal-header, .modal-footer, .btn, .btn * { display: none !important; }
    .tab-pane { display: block !important; opacity: 1 !important; visibility: visible !important; }
    .modal { position: static !important; inset: auto !important; }
    .modal-dialog { width: auto !important; max-width: none !important; margin: 0 !important; }
    .modal-content { border: none !important; box-shadow: none !important; }
    .modal-backdrop { display: none !important; }
}
</style>
@endpush
