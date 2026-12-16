document.addEventListener("DOMContentLoaded", function() {

    const apiTasks = {
        "beneficiaires_par_filiation_produit": "Bénéficiaires par filiation & produit",
        "cumul_factures_par_prestataire": "Cumul des factures par prestataire",
        "consommations_pharmacie": "Consommations en pharmacie",
        "conso_famille": "Consommation par famille",
        "pathologies_assures_principaux": "Pathologies — assurés principaux",
        "pathologies_beneficiaires": "Pathologies — bénéficiaires",
        "ventilation_acte_medico": "Ventilation des actes medicaux",
        "beneficiaires_ayant_consomme": "Bénéficiaires ayant consommé",
        "etat_factures_mois_mois": "Factures recues",
    };

    start();

    document.getElementById("showModal").addEventListener("click", ouvrirParametres);
    
    document.getElementById('btnVoirRapport')
        .addEventListener('click', () => lancerApercuAPI('view'));

    document.getElementById('btnImprimerRapport')
        .addEventListener('click', () => lancerApercuAPI('print'));


    async function lancerApercuAPI(mode = 'view') {

        const selectClient = document.getElementById('param_client_id');
        const clientId = selectClient.value;
        const clientName = selectClient.options[selectClient.selectedIndex].text;
        const clientLabel = clientName.replace(/\s*\(.*\)\s*$/, '');
        const date_debut = document.getElementById('date_debut').value;
        const date_fin = document.getElementById('date_fin').value;

        if (!clientId || !date_debut || !date_fin) {
            Swal.fire({
                icon: 'warning',
                title: 'Attention',
                text: "Veuillez remplir les champs obligatoires"
            });
            return;
        }

        // 🔥 récupérer UNIQUEMENT les checkbox cochées
        const keys = Array.from(
            document.querySelectorAll('.api-task-checkbox:checked')
        ).map(cb => cb.value);

        if (keys.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Attention',
                text: 'Veuillez sélectionner au moins une donnée.'
            });
            return;
        }

        // const dateDebut = `${annee}-01-01`;
        // const dateFin = `${annee}-12-31`;

        bootstrap.Modal
            .getInstance(document.getElementById('modalParametres'))
            .hide();

        let resultatsApercu = {};

        // --------------------------------------------------
        // 🚀 Loader SweetAlert
        // --------------------------------------------------
        Swal.fire({
            title: 'Traitement en cours…',
            html: `
                <div id="swal-status" style="font-weight:bold;">Initialisation…</div>
                <div id="swal-progress" style="margin-top:8px;">0% / 100%</div>
            `,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
                chargerApercu();
            }
        });

        async function chargerApercu() {
            const total = keys.length;
            let index = 0;

            for (const type of keys) {
                index++;

                const pourcentage = Math.round((index / total) * 99);

                document.getElementById('swal-status').innerText =
                    `Données : ${apiTasks[type]}`;

                document.getElementById('swal-progress').innerText =
                    `${pourcentage}% / 100%`;

                try {
                    const response = await axios.post('/api/rapportPDF', {
                        client_id: clientId,
                        date_debut: date_debut,
                        date_fin: date_fin,
                        type
                    });

                    resultatsApercu[type] = response.data;
                    console.log("✔️ Donnée chargée :", type, response.data);

                } catch (error) {
                    console.error("❌ Erreur API :", type, error);
                }
            }

            // 🔥 ICI seulement on passe à 100 %
            document.getElementById('swal-status').innerText =
                'Création du fichier PDF';

            document.getElementById('swal-progress').innerText =
                '100% / 100%';

            await PDF_rapport(
                "ETATS STATISTIQUES",
                clientLabel,
                date_debut,
                date_fin,
                resultatsApercu,
                mode
            );

            Swal.fire({
                icon: 'success',
                title: 'Fichier PDF prêt !',
                timer: 1500,
                showConfirmButton: false
            });
        }
    }

    function ouvrirParametres() {
        const m = new bootstrap.Modal(document.getElementById('modalParametres'));
        m.show();
    }

    function start() {

        const container = document.getElementById('param_api_tasks');
        if (!container) return;

        Object.entries(apiTasks).forEach(([key, label]) => {
            const col = document.createElement('div');
            col.className = 'col-12 col-md-6';

            col.innerHTML = `
                <div class="form-check">
                    <input class="form-check-input api-task-checkbox"
                           type="checkbox"
                           id="chk_${key}"
                           value="${key}"
                           checked>
                    <label class="form-check-label" for="chk_${key}">
                        ${label}
                    </label>
                </div>
            `;

            container.appendChild(col);
        });
    }
    
});