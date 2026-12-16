<style>
    .comparaison-solde {
        --comparaison-primary: #3457d5;
        --comparaison-ink: #17223b;
        --comparaison-muted: #68758d;
        color: var(--comparaison-ink);
    }

    .comparaison-solde .comparaison-entete {
        padding: 1.5rem 1.75rem;
        border: 0;
        border-radius: 1rem;
        background: linear-gradient(120deg, #263d88 0%, #4266db 58%, #6384f0 100%);
        color: #fff;
        box-shadow: 0 12px 30px rgba(45, 75, 170, .18);
    }

    .comparaison-solde .comparaison-entete .text-muted {
        color: rgba(255, 255, 255, .78) !important;
    }

    .comparaison-solde .comparaison-carte {
        border: 1px solid #e7ebf3;
        border-radius: .9rem;
        box-shadow: 0 5px 18px rgba(27, 42, 76, .05);
    }

    .comparaison-solde .comparaison-etape {
        display: inline-flex;
        width: 2rem;
        height: 2rem;
        align-items: center;
        justify-content: center;
        margin-right: .55rem;
        border-radius: 50%;
        background: #edf1ff;
        color: var(--comparaison-primary);
        font-weight: 700;
    }

    .comparaison-solde .comparaison-fichier-charge {
        display: flex;
        align-items: center;
        gap: .8rem;
        padding: .9rem 1rem;
        border: 1px solid #dce7df;
        border-radius: .75rem;
        background: #f6fbf7;
    }

    .comparaison-solde .comparaison-fichier-icone {
        display: inline-flex;
        width: 2.5rem;
        height: 2.5rem;
        flex: 0 0 2.5rem;
        align-items: center;
        justify-content: center;
        border-radius: .7rem;
        background: #e2f4e8;
        color: #238448;
        font-size: 1.2rem;
    }

    .comparaison-solde .comparaison-resultats {
        max-height: 560px;
        overflow: auto;
        border: 1px solid #e7ebf3;
        border-radius: .75rem;
    }

    .comparaison-solde .comparaison-resultats thead th {
        position: sticky;
        top: 0;
        z-index: 1;
        background: #f4f6fb;
        color: #46536b;
        font-size: .76rem;
        letter-spacing: .035em;
        text-transform: uppercase;
    }

    .comparaison-solde .comparaison-resultats td,
    .comparaison-solde .comparaison-resultats th {
        white-space: nowrap;
        vertical-align: middle;
    }

    .comparaison-solde .comparaison-resultats .montant-prime {
        display: inline-block;
        min-width: 72px;
        font-variant-numeric: tabular-nums;
        text-align: right;
    }

    .comparaison-solde .comparaison-resultats .montant-secondaire {
        color: var(--comparaison-muted);
        font-size: .82rem;
    }

    .comparaison-solde .comparaison-resultats tbody tr:hover {
        background: #f8faff;
    }

    .comparaison-solde .btn-envoyer-sms-impaye {
        min-width: 142px;
        justify-content: center;
        box-shadow: 0 3px 8px rgba(52, 87, 213, .16);
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .comparaison-solde .btn-envoyer-sms-impaye:not(:disabled):hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(52, 87, 213, .24);
    }

    .comparaison-solde .confirmation-sms-modal[hidden] {
        display: none !important;
    }

    .comparaison-solde .confirmation-sms-modal {
        position: fixed;
        z-index: 1090;
        inset: 0;
        display: grid;
        place-items: center;
        padding: 1rem;
    }

    .comparaison-solde .confirmation-sms-modal-fond {
        position: absolute;
        inset: 0;
        background: rgba(20, 31, 58, .58);
        backdrop-filter: blur(3px);
    }

    .comparaison-solde .confirmation-sms-modal-carte {
        position: relative;
        z-index: 1;
        width: min(100%, 440px);
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, .65);
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 24px 70px rgba(20, 31, 58, .28);
        animation: apparition-confirmation-sms-solde .18s ease-out;
    }

    .comparaison-solde .confirmation-sms-modal-entete {
        padding: 1.4rem 1.5rem 1rem;
        text-align: center;
    }

    .comparaison-solde .confirmation-sms-modal-icone {
        display: inline-grid;
        width: 3.5rem;
        height: 3.5rem;
        margin-bottom: .85rem;
        place-items: center;
        border-radius: 1.1rem;
        background: #edf1ff;
        color: #3457d5;
        font-size: 1.6rem;
    }

    .comparaison-solde .confirmation-sms-modal-entete h5 {
        margin: 0;
        color: #17223b;
        font-weight: 700;
    }

    .comparaison-solde .confirmation-sms-modal-corps {
        padding: 0 1.5rem 1.25rem;
        color: #65728a;
        text-align: center;
        line-height: 1.6;
    }

    .comparaison-solde .confirmation-sms-modal-nombre {
        display: inline-flex;
        min-width: 2rem;
        height: 2rem;
        align-items: center;
        justify-content: center;
        margin: 0 .15rem;
        padding: 0 .55rem;
        border-radius: 2rem;
        background: #edf1ff;
        color: #263d88;
        font-weight: 700;
    }

    .comparaison-solde .confirmation-sms-modal-actions {
        display: flex;
        justify-content: center;
        gap: .65rem;
        padding: 1rem 1.5rem 1.35rem;
        border-top: 1px solid #edf0f5;
        background: #fafbff;
    }

    @keyframes apparition-confirmation-sms-solde {
        from { opacity: 0; transform: translateY(8px) scale(.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .comparaison-solde .comparaison-indicateur {
        height: 100%;
        padding: 1rem 1.1rem;
        border: 1px solid #e7ebf3;
        border-radius: .8rem;
        background: #fff;
    }

    .comparaison-solde .comparaison-indicateur .valeur {
        display: block;
        margin-top: .25rem;
        color: var(--comparaison-ink);
        font-size: 1.45rem;
        font-weight: 700;
    }

    @media (max-width: 767.98px) {
        .comparaison-solde .comparaison-entete {
            padding: 1.2rem;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y comparaison-solde">
    <div class="row mb-3">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white px-2 py-2 rounded shadow-sm mb-1">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                            <i class="ti ti-home"></i> Accueil
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="menu-icon tf-icons ti ti-file"></i> {{ $bandeau }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card comparaison-entete mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="small text-uppercase fw-semibold mb-2">Service comptabilité</div>
                <h4 class="text-white mb-2">Rapprochement des prélèvements</h4>
                <p class="text-muted mb-0">
                    Comparez les quotités prévues et reçues par matricule. Les lignes de base et de confort sont totalisées automatiquement.
                </p>
            </div>
            <div class="d-none d-md-flex align-items-center justify-content-center rounded-circle"
                 style="width:64px;height:64px;background:rgba(255,255,255,.14);font-size:1.8rem;">
                <i class="ti ti-arrows-diff"></i>
            </div>
        </div>
    </div>

    <div class="card comparaison-carte">
        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
                <span class="comparaison-etape">1</span>
                <div>
                    <h5 class="mb-0">Importer les fichiers</h5>
                    <small class="text-muted">Formats acceptés : Excel et CSV (20 Mo maximum par fichier).</small>
                </div>
            </div>
            <div class="row g-3 align-items-start">
                <div class="col-lg-5">
                    <label for="fichier_retours_solde_1" class="form-label fw-semibold">Fichier aller</label>
                    <input type="file" id="fichier_retours_solde_1" class="form-control"
                           accept=".csv,.txt,.xls,.xlsx">
                    <small class="text-muted">Liste des matricules et montant attendu.</small>
                </div>
                <div class="col-lg-5">
                    <label for="fichier_retours_solde_2" class="form-label fw-semibold">Fichier retour</label>
                    <input type="file" id="fichier_retours_solde_2" class="form-control"
                           accept=".csv,.txt,.xls,.xlsx">
                    <small class="text-muted">Montants réellement prélevés par matricule.</small>
                </div>
                <div class="col-lg-2 pt-lg-4">
                    <button type="button" id="charger_fichiers_retours_solde" class="btn btn-primary w-100 py-2">
                        <i class="menu-icon tf-icons ti ti-upload"></i> Charger
                    </button>
                </div>
            </div>
            <div id="erreur_fichiers_retours_solde" class="mt-3" aria-live="assertive"></div>
        </div>
    </div>

    <div id="contenu_fichiers_retours_solde" class="mt-4"></div>
    <div id="comparaison_retours_solde" class="mt-4" aria-live="polite"></div>
    <div id="confirmation_sms_retours_solde" class="confirmation-sms-modal" hidden>
        <div class="confirmation-sms-modal-fond" data-fermer-confirmation-sms-solde></div>
        <section class="confirmation-sms-modal-carte"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="titre_confirmation_sms_solde"
                 aria-describedby="texte_confirmation_sms_solde">
            <div class="confirmation-sms-modal-entete">
                <span class="confirmation-sms-modal-icone"><i class="ti ti-message-2-share"></i></span>
                <h5 id="titre_confirmation_sms_solde">Confirmer l’envoi</h5>
            </div>
            <div class="confirmation-sms-modal-corps">
                <p id="texte_confirmation_sms_solde" class="mb-0">
                    Vous allez envoyer un message personnalisé à
                    <span id="nombre_destinataires_sms_solde" class="confirmation-sms-modal-nombre">0</span>
                    <span id="libelle_destinataires_sms_solde">assuré</span>.
                </p>
                <div class="small mt-2">Chaque assuré recevra le message concernant son prélèvement impayé.</div>
            </div>
            <div class="confirmation-sms-modal-actions">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-fermer-confirmation-sms-solde>
                    Annuler
                </button>
                <button type="button" id="confirmer_envoi_sms_retours_solde" class="btn btn-primary rounded-pill px-4">
                    <i class="ti ti-send me-1"></i>Confirmer l’envoi
                </button>
            </div>
        </section>
    </div>
</div>

<script>
    (function ($) {
        let fichiersRetoursSolde = null;
        let lignesCompareesRetoursSolde = [];
        let pageComparaisonRetoursSolde = 1;
        const lignesParPageRetoursSolde = 100;
        let periodeRetourCourante = '';
        const confirmationSmsSolde = document.getElementById('confirmation_sms_retours_solde');
        let actionSmsSoldeEnAttente = null;
        let declencheurConfirmationSmsSolde = null;
        let envoiSmsGroupeSoldeEnCours = false;

        function echapperHtml(value) {
            return String(value === null || value === undefined ? '' : value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function normaliserMatricule(value) {
            return String(value === null || value === undefined ? '' : value)
                .replace(/[\s\u200B-\u200D\uFEFF]/g, '')
                .toLocaleUpperCase();
        }

        function normaliserEntete(value) {
            return String(value === null || value === undefined ? '' : value)
                .trim()
                .toLocaleUpperCase()
                .replace(/[ÀÁÂÃÄÅĀĂĄ]/g, 'A')
                .replace(/Ç/g, 'C')
                .replace(/[ÈÉÊËĒĖĘ]/g, 'E')
                .replace(/[ÌÍÎÏĪĮ]/g, 'I')
                .replace(/Ñ/g, 'N')
                .replace(/[ÒÓÔÕÖØŌ]/g, 'O')
                .replace(/[ÙÚÛÜŪŮ]/g, 'U')
                .replace(/[ÝŸ]/g, 'Y')
                .replace(/Æ/g, 'AE')
                .replace(/Œ/g, 'OE')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[^A-Z0-9]/g, '');
        }

        function cleEntete(fichier, index) {
            return fichier.column_keys && fichier.column_keys[index]
                ? fichier.column_keys[index]
                : normaliserEntete(fichier.columns[index]);
        }

        function trouverColonneNom(fichier) {
            return fichier.columns.findIndex(function (_, index) {
                return ['NOM', 'NOMASSURE', 'NOMPRENOM', 'NOMCOMPLET'].indexOf(
                    cleEntete(fichier, index)
                ) !== -1;
            });
        }

        function montantEnCentimes(value) {
            if (typeof value === 'number' && Number.isFinite(value)) {
                return Math.round(value * 100);
            }

            let montant = String(value === null || value === undefined ? '' : value)
                .replace(/[\s\u00A0\u202F]/g, '')
                .replace(/[^\d,.-]/g, '');

            if (montant.indexOf(',') !== -1 && montant.indexOf('.') !== -1) {
                if (montant.lastIndexOf(',') > montant.lastIndexOf('.')) {
                    montant = montant.replace(/\./g, '').replace(',', '.');
                } else {
                    montant = montant.replace(/,/g, '');
                }
            } else if (montant.indexOf(',') !== -1) {
                montant = montant.replace(',', '.');
            }

            const nombre = Number(montant);
            return Number.isFinite(nombre) ? Math.round(nombre * 100) : 0;
        }

        function formaterMontant(centimes) {
            return new Intl.NumberFormat('fr-FR', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2
            }).format(centimes / 100);
        }

        function determinerPeriodeRetour(fichierRetour) {
            const nomsMois = [
                'JANVIER', 'FÉVRIER', 'MARS', 'AVRIL', 'MAI', 'JUIN',
                'JUILLET', 'AOÛT', 'SEPTEMBRE', 'OCTOBRE', 'NOVEMBRE', 'DÉCEMBRE'
            ];
            const indexDebut = fichierRetour.column_keys.indexOf('DEBUT');
            if (indexDebut !== -1) {
                for (const ligne of fichierRetour.rows) {
                    const valeur = ligne[indexDebut];
                    let date;
                    if (typeof valeur === 'number' && valeur > 0) {
                        date = new Date(Date.UTC(1899, 11, 30) + valeur * 86400000);
                    } else {
                        const correspondance = String(valeur || '').trim().match(/^(\d{1,2})[/-](\d{1,2})[/-](\d{4})(?:\s.*)?$/);
                        if (!correspondance) continue;
                        date = new Date(Number(correspondance[3]), Number(correspondance[2]) - 1, Number(correspondance[1]));
                    }
                    if (!Number.isNaN(date.getTime())) {
                        const mois = typeof valeur === 'number' ? date.getUTCMonth() : date.getMonth();
                        const annee = typeof valeur === 'number' ? date.getUTCFullYear() : date.getFullYear();
                        return nomsMois[mois] + ' ' + annee;
                    }
                }
            }

            const nomNormalise = normaliserEntete(fichierRetour.name + ' ' + fichiersRetoursSolde.fichier_1.name);
            const moisNoms = {
                JANVIER: 0, JAN: 0, FEVRIER: 1, FEV: 1, MARS: 2, MAR: 2,
                AVRIL: 3, AVR: 3, MAI: 4, JUIN: 5, JUN: 5,
                JUILLET: 6, JUIL: 6, AOUT: 7, AOU: 7, SEPTEMBRE: 8, SEPT: 8, SEP: 8,
                OCTOBRE: 9, OCT: 9, NOVEMBRE: 10, NOV: 10, DECEMBRE: 11, DEC: 11
            };
            const chiffres = nomNormalise.match(/20\d{2}(?:0[1-9]|1[0-2]|[1-9])/);
            if (chiffres) {
                const annee = Number(chiffres[0].slice(0, 4));
                const mois = Number(chiffres[0].slice(4));
                if (mois >= 1 && mois <= 12) return nomsMois[mois - 1] + ' ' + annee;
            }
            for (const [alias, indexMois] of Object.entries(moisNoms)) {
                const match = nomNormalise.match(new RegExp(alias + '(20\\d{2})'));
                if (match) return nomsMois[indexMois] + ' ' + match[1];
            }
            return '';
        }

        function afficherFichiers(fichiers) {
            const fichierAller = fichiers.fichier_1;
            const fichierRetour = fichiers.fichier_2;
            const colonnesAller = ['MATRICULE', 'REFERENCE', 'MONTANT', 'PRIMEDEBASE', 'CONFORT'];
            const colonnesRetour = ['MATRICU', 'REFERENCE', 'NOM', 'MENSUEL', 'DEBUT', 'FIN'];
            const manquantesAller = colonnesAller.filter(function (colonne) {
                return fichierAller.column_keys.indexOf(colonne) === -1;
            });
            const manquantesRetour = colonnesRetour.filter(function (colonne) {
                return fichierRetour.column_keys.indexOf(colonne) === -1;
            });
            const erreursColonnes = [];
            if (manquantesAller.length) {
                erreursColonnes.push('Fichier aller : ' + manquantesAller.join(', '));
            }
            if (manquantesRetour.length) {
                erreursColonnes.push('Fichier retour : ' + manquantesRetour.join(', '));
            }

            $('#contenu_fichiers_retours_solde').html(
                '<div class="card comparaison-carte mt-3"><div class="card-body p-4">' +
                '<div class="d-flex align-items-center mb-3"><span class="comparaison-etape">2</span>' +
                '<div><h5 class="mb-0">Fichiers chargés</h5>' +
                '<small class="text-muted">Le contenu brut reste masqué; seuls les résultats de rapprochement seront affichés.</small></div></div>' +
                '<div class="row g-3">' +
                '<div class="col-lg-6"><div class="comparaison-fichier-charge">' +
                '<span class="comparaison-fichier-icone"><i class="ti ti-file-spreadsheet"></i></span>' +
                '<div class="min-w-0"><div class="fw-semibold text-truncate">Fichier aller</div>' +
                '<div class="small text-muted text-truncate" title="' + echapperHtml(fichierAller.name) + '">' +
                echapperHtml(fichierAller.name) + '</div><div class="small text-success">' +
                fichierAller.rows.length + ' ligne(s) lue(s)</div></div></div></div>' +
                '<div class="col-lg-6"><div class="comparaison-fichier-charge">' +
                '<span class="comparaison-fichier-icone"><i class="ti ti-file-spreadsheet"></i></span>' +
                '<div class="min-w-0"><div class="fw-semibold text-truncate">Fichier retour</div>' +
                '<div class="small text-muted text-truncate" title="' + echapperHtml(fichierRetour.name) + '">' +
                echapperHtml(fichierRetour.name) + '</div><div class="small text-success">' +
                fichierRetour.rows.length + ' ligne(s) lue(s)</div></div></div></div></div>' +
                (erreursColonnes.length
                    ? '<div class="alert alert-danger mt-3 mb-0"><strong>Colonnes attendues manquantes</strong><br>' +
                        erreursColonnes.map(echapperHtml).join('<br>') + '</div>'
                    : '<div class="alert alert-success mt-3 mb-0 py-2"><i class="ti ti-circle-check me-1"></i>' +
                        'Les fichiers ont été traités avec succès.</div>') +
                '<div class="d-flex justify-content-end mt-3">' +
                '<button type="button" id="lancer_comparaison_retours_solde" class="btn btn-success px-4"' +
                (erreursColonnes.length ? ' disabled' : '') + '>' +
                '<i class="menu-icon tf-icons ti ti-arrows-diff"></i> Comparer' +
                '</button></div></div></div>'
            );
        }

        function construireComparaison() {
            const fichierAller = fichiersRetoursSolde.fichier_1;
            const fichierRetour = fichiersRetoursSolde.fichier_2;
            periodeRetourCourante = determinerPeriodeRetour(fichierRetour) || fichierRetour.periode || '';
            const indexMontantAller = fichierAller.column_keys.indexOf('MONTANT');
            const indexPrimeBase = fichierAller.column_keys.indexOf('PRIMEDEBASE');
            const indexConfort = fichierAller.column_keys.indexOf('CONFORT');
            const indexMensuelRetour = fichierRetour.column_keys.indexOf('MENSUEL');
            if (indexMontantAller === -1 || indexPrimeBase === -1 ||
                indexConfort === -1 || indexMensuelRetour === -1) {
                $('#comparaison_retours_solde').html(
                    '<div class="alert alert-danger">Impossible de comparer les quotités : vérifiez les colonnes MONTANT, ' +
                    'PRIME DE BASE et CONFORT du fichier aller, ainsi que MENSUEL du fichier retour.</div>'
                );
                return;
            }

            const occurrencesRetour = new Map();
            const montantsRetour = new Map();
            const nomsRetour = new Map();
            const indexNomAller = trouverColonneNom(fichierAller);
            const indexNomRetour = trouverColonneNom(fichierRetour);

            fichierRetour.rows.forEach(function (ligne) {
                const matricule = normaliserMatricule(ligne[fichierRetour.key_index]);
                if (matricule) {
                    occurrencesRetour.set(matricule, (occurrencesRetour.get(matricule) || 0) + 1);
                    montantsRetour.set(
                        matricule,
                        (montantsRetour.get(matricule) || 0) + montantEnCentimes(ligne[indexMensuelRetour])
                    );
                    const nom = indexNomRetour === -1 ? '' : String(ligne[indexNomRetour] || '').trim();
                    if (nom && !nomsRetour.has(matricule)) {
                        nomsRetour.set(matricule, nom);
                    }
                }
            });

            const lignesParMatricule = new Map();
            fichierAller.rows.forEach(function (ligne, index) {
                const matricule = normaliserMatricule(ligne[fichierAller.key_index]);
                const cle = matricule || '__SANS_MATRICULE__' + index;
                if (!lignesParMatricule.has(cle)) {
                    lignesParMatricule.set(cle, {
                        matricule: matricule,
                        nom: indexNomAller === -1 ? '' : String(ligne[indexNomAller] || '').trim(),
                        montantAller: 0,
                        primeBaseAller: 0,
                        confortAller: 0,
                        numero: fichierAller.row_numbers[index]
                    });
                }
                const ligneAgregee = lignesParMatricule.get(cle);
                ligneAgregee.montantAller += montantEnCentimes(ligne[indexMontantAller]);
                ligneAgregee.primeBaseAller += montantEnCentimes(ligne[indexPrimeBase]);
                ligneAgregee.confortAller += montantEnCentimes(ligne[indexConfort]);
            });

            let payes = 0;
            let payesPartiels = 0;
            let impayes = 0;
            let matriculesManquants = 0;
            lignesCompareesRetoursSolde = Array.from(lignesParMatricule.values()).map(function (ligneAller) {
                const matricule = ligneAller.matricule;
                let statut;
                const occurrences = occurrencesRetour.get(matricule) || 0;
                const montantRetour = montantsRetour.get(matricule) || 0;
                const ecart = montantRetour - ligneAller.montantAller;
                const infosAdherent = fichiersRetoursSolde.infos_adherents
                    ? fichiersRetoursSolde.infos_adherents[matricule] || {}
                    : {};
                let nom = ligneAller.nom;
                nom = nomsRetour.get(matricule) || nom || infosAdherent.nom || '';
                if (!matricule) {
                    statut = 'Matricule manquant';
                    matriculesManquants++;
                } else {
                    if (occurrences > 0 && montantRetour >= ligneAller.montantAller) {
                        statut = 'Payé';
                        payes++;
                        nom = nom || 'Nom non renseigné';
                    } else if (montantRetour > 0) {
                        statut = 'Payé partiellement';
                        payesPartiels++;
                        nom = nom || 'Nom non renseigné';
                    } else {
                        statut = 'Impayé';
                        impayes++;
                        nom = nom || 'Nom non trouvé dans la base adhérent';
                    }
                }
                return {
                    numero: ligneAller.numero,
                    matricule: matricule,
                    nom: nom,
                    polrempl: infosAdherent.polrempl || '',
                    numfam: infosAdherent.numfam || '',
                    telephoneDisponible: Boolean(infosAdherent.telephoneDisponible),
                    statut: statut,
                    occurrencesRetour: occurrences,
                    primeBaseAller: ligneAller.primeBaseAller,
                    confortAller: ligneAller.confortAller,
                    montantAller: ligneAller.montantAller,
                    montantRetour: montantRetour,
                    ecart: ecart
                };
            });
            pageComparaisonRetoursSolde = 1;

            $('#comparaison_retours_solde').html(
                '<div class="card comparaison-carte mt-3"><div class="card-body p-4">' +
                '<div class="d-flex flex-wrap align-items-center justify-content-between gap-3">' +
                '<div class="d-flex align-items-center"><span class="comparaison-etape">3</span>' +
                '<div><h5 class="mb-0">Résultat du rapprochement</h5>' +
                '<small class="text-muted">Base et confort sont distingués dans la même colonne; les informations adhérent proviennent du matricule de prélèvement.</small></div></div>' +
                '<div class="d-flex flex-wrap gap-2">' +
                '<button type="button" class="btn btn-primary rounded-pill px-3 btn-envoyer-sms-groupe-solde" disabled>' +
                '<i class="ti ti-message-2-share me-1"></i>Envoyer les messages (<span class="nombre-sms-selectionnes-solde">0</span>)</button>' +
                '<button type="button" id="telecharger_resultat_retours_solde" class="btn btn-outline-primary">' +
                '<i class="menu-icon tf-icons ti ti-file-spreadsheet"></i> Télécharger Excel mis en forme</button></div></div>' +
                '<div class="alert d-none mt-3 mb-0" role="status" aria-live="polite" data-resultat-sms-groupe-solde></div>' +
                '<div id="erreur_export_retours_solde" class="mt-2" aria-live="assertive"></div>' +
                '<div class="row g-3 my-2">' +
                '<div class="col-6 col-xl-3"><div class="comparaison-indicateur"><small class="text-muted">Matricules traités</small>' +
                '<span class="valeur">' + lignesCompareesRetoursSolde.length + '</span></div></div>' +
                '<div class="col-6 col-xl-3"><div class="comparaison-indicateur"><small class="text-muted">Payés intégralement</small>' +
                '<span class="valeur text-success">' + payes + '</span></div></div>' +
                '<div class="col-6 col-xl-3"><div class="comparaison-indicateur"><small class="text-muted">Partiellement</small>' +
                '<span class="valeur text-warning">' + payesPartiels + '</span></div></div>' +
                '<div class="col-6 col-xl-3"><div class="comparaison-indicateur"><small class="text-muted">Impayés</small>' +
                '<span class="valeur text-danger">' + impayes + '</span></div></div>' +
                '</div>' +
                (matriculesManquants
                    ? '<div class="alert alert-warning py-2">' + matriculesManquants + ' ligne(s) sans matricule.</div>'
                    : '') +
                '<div class="small text-muted border-start border-3 ps-3 my-3">' +
                fichierRetour.rows.length + ' ligne(s) de retour regroupées en ' + montantsRetour.size +
                ' matricule(s). Le montant reçu est comparé au montant attendu pour chaque matricule.</div>' +
                '<div class="row g-2 align-items-center mb-3"><div class="col-md-4">' +
                '<select id="filtre_statut_retours_solde" class="form-select" aria-label="Filtrer par statut">' +
                '<option value="">Tous les statuts</option>' +
                '<option value="Payé">Payé</option>' +
                '<option value="Payé partiellement">Partiellement</option>' +
                '<option value="Impayé">Impayé</option>' +
                '</select></div><div class="col-md-5">' +
                '<input type="search" id="recherche_resultat_retours_solde" class="form-control" ' +
                'placeholder="Rechercher un matricule, un nom ou un statut..."></div>' +
                '<div class="col-md-3 text-md-end small text-muted" id="pagination_info_retours_solde"></div></div>' +
                '<div id="tableau_resultat_retours_solde"></div>' +
                '<div class="d-flex justify-content-between align-items-center mt-3">' +
                '<button type="button" class="btn btn-sm btn-outline-secondary" id="page_precedente_retours_solde">Précédent</button>' +
                '<span class="small text-muted" id="pagination_page_retours_solde"></span>' +
                '<button type="button" class="btn btn-sm btn-outline-secondary" id="page_suivante_retours_solde">Suivant</button>' +
                '</div></div></div>'
            );
            afficherPageComparaison(1);
        }

        function filtrerLignesComparaison() {
            const recherche = String($('#recherche_resultat_retours_solde').val() || '').trim().toLocaleLowerCase();
            const statutSelectionne = $('#filtre_statut_retours_solde').val();
            return lignesCompareesRetoursSolde.filter(function (ligne) {
                const correspondAuStatut = !statutSelectionne || ligne.statut === statutSelectionne;
                const correspondALaRecherche = !recherche || (ligne.matricule + ' ' + ligne.nom + ' ' + ligne.polrempl + ' ' +
                    ligne.numfam + ' ' + ligne.statut + ' ' +
                    formaterMontant(ligne.primeBaseAller) + ' ' + formaterMontant(ligne.confortAller) + ' ' +
                    formaterMontant(ligne.montantAller) + ' ' +
                    formaterMontant(ligne.montantRetour) + ' ' + formaterMontant(ligne.ecart))
                    .toLocaleLowerCase().indexOf(recherche) !== -1;
                return correspondAuStatut && correspondALaRecherche;
            });
        }

        function afficherPageComparaison(page) {
            const lignesFiltrees = filtrerLignesComparaison();
            const nombrePages = Math.max(1, Math.ceil(lignesFiltrees.length / lignesParPageRetoursSolde));
            pageComparaisonRetoursSolde = Math.min(Math.max(page, 1), nombrePages);
            const debut = (pageComparaisonRetoursSolde - 1) * lignesParPageRetoursSolde;
            const pageLignes = lignesFiltrees.slice(debut, debut + lignesParPageRetoursSolde);
            const entetes = '<th class="text-center"><input type="checkbox" class="form-check-input selectionner-tous-sms-solde"' +
                ' aria-label="Sélectionner tous les impayés avec téléphone de cette page"></th>' +
                '<th>Matricule</th><th>Nom</th><th>Police</th><th>N°fam</th>' +
                '<th>Dét. des primes</th>' +
                '<th>Total aller</th><th>Total reçu</th><th>Écart</th><th>Statut</th><th>Action</th>';
            const contenu = pageLignes.map(function (ligne) {
                const classe = ligne.statut === 'Payé' ? 'success' :
                    (ligne.statut === 'Impayé' ? 'danger' : 'warning');
                const selection = ligne.statut === 'Impayé' &&
                    ligne.telephoneDisponible && Boolean(periodeRetourCourante)
                    ? '<input type="checkbox" class="form-check-input selectionner-sms-solde"' +
                        ' value="' + echapperHtml(ligne.matricule) + '"' +
                        ' aria-label="Sélectionner ' + echapperHtml(ligne.nom || ligne.matricule) + '">'
                    : '<span class="text-muted">—</span>';
                const action = ligne.statut === 'Impayé'
                    ? (ligne.telephoneDisponible
                        ? '<button type="button" class="btn btn-sm btn-primary rounded-pill px-3 d-inline-flex align-items-center gap-2 btn-envoyer-sms-impaye"' +
                            ' data-matricule="' + echapperHtml(ligne.matricule) + '"' +
                            ' data-montant="' + ligne.montantAller + '"' +
                            ' data-periode="' + echapperHtml(periodeRetourCourante) + '">' +
                            '<i class="ti ti-message-2"></i><span>Envoyer message</span></button>' +
                            '<div class="small mt-1 sms-impaye-resultat" aria-live="polite"></div>'
                        : '<button type="button" class="btn btn-sm btn-outline-secondary" disabled ' +
                            'title="Aucun téléphone renseigné pour cet adhérent">' +
                            '<i class="ti ti-phone-off me-1"></i>Sans téléphone</button>')
                    : '<span class="text-muted">—</span>';
                return '<tr><td class="text-center">' + selection + '</td><td>' + echapperHtml(ligne.matricule) +
                    '</td><td>' + echapperHtml(ligne.nom) + '</td>' +
                    '<td>' + echapperHtml(ligne.polrempl) + '</td>' +
                    '<td>' + echapperHtml(ligne.numfam) + '</td>' +
                    '<td><div class="d-flex flex-column gap-1">' +
                    '<span><span class="badge bg-label-primary me-1">Base</span>' +
                    formaterMontant(ligne.primeBaseAller) + '</span>' +
                    '<span><span class="badge bg-label-info me-1">Confort</span>' +
                    formaterMontant(ligne.confortAller) + '</span></div></td>' +
                    '<td class="text-end">' + formaterMontant(ligne.montantAller) + '</td>' +
                    '<td class="text-end">' + formaterMontant(ligne.montantRetour) + '</td>' +
                    '<td class="text-end ' + (ligne.ecart < 0 ? 'text-danger fw-bold' : '') + '">' +
                    formaterMontant(ligne.ecart) + '</td>' +
                    '<td><span class="badge bg-label-' + classe + '">' + echapperHtml(ligne.statut) + '</span></td>' +
                    '<td class="text-nowrap">' + action + '</td></tr>';
            }).join('');

            $('#tableau_resultat_retours_solde').html(
                '<div class="table-responsive comparaison-resultats">' +
                '<table class="table table-hover align-middle mb-0">' +
                '<thead><tr>' + entetes + '</tr></thead><tbody>' +
                (contenu || '<tr><td colspan="11" class="text-center py-3">Aucune ligne trouvée.</td></tr>') +
                '</tbody></table></div>'
            );
            $('#pagination_info_retours_solde').text(
                lignesFiltrees.length ? 'Lignes ' + (debut + 1) + ' à ' +
                    Math.min(debut + lignesParPageRetoursSolde, lignesFiltrees.length) +
                    ' sur ' + lignesFiltrees.length : '0 ligne'
            );
            $('#pagination_page_retours_solde').text('Page ' + pageComparaisonRetoursSolde + ' / ' + nombrePages);
            $('#page_precedente_retours_solde').prop('disabled', pageComparaisonRetoursSolde <= 1);
            $('#page_suivante_retours_solde').prop('disabled', pageComparaisonRetoursSolde >= nombrePages);
            actualiserSelectionSmsSolde();
        }

        async function telechargerResultat() {
            const bouton = $(this);
            const libelleInitial = bouton.html();
            const lignes = filtrerLignesComparaison().map(function (ligne) {
                return {
                    matricule: ligne.matricule,
                    nom: ligne.nom,
                    polrempl: ligne.polrempl,
                    numfam: ligne.numfam,
                    primeBaseAller: ligne.primeBaseAller,
                    confortAller: ligne.confortAller,
                    montantAller: ligne.montantAller,
                    montantRetour: ligne.montantRetour,
                    ecart: ligne.ecart,
                    statut: ligne.statut,
                    occurrencesRetour: ligne.occurrencesRetour
                };
            });

            bouton.prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Préparation...'
            );
            $('#erreur_export_retours_solde').empty();
            try {
                const response = await fetch('{{ url('exporter_rapprochement_retours_solde') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    body: JSON.stringify({ rows: lignes })
                });
                const fichier = await response.blob();
                if (!response.ok) {
                    const details = await fichier.text();
                    let message = 'Impossible de générer le fichier Excel.';
                    try {
                        const erreur = JSON.parse(details);
                        if (erreur.message) message = erreur.message;
                    } catch (parseError) {
                        message = details || message;
                    }
                    throw new Error(message);
                }

                const url = URL.createObjectURL(fichier);
                const lien = document.createElement('a');
                lien.href = url;
                lien.download = 'rapprochement_prelevements.xlsx';
                document.body.appendChild(lien);
                lien.click();
                lien.remove();
                window.setTimeout(function () {
                    URL.revokeObjectURL(url);
                }, 1000);
            } catch (erreur) {
                $('#erreur_export_retours_solde').html(
                    '<div class="alert alert-danger mb-0">' + echapperHtml(erreur.message) + '</div>'
                );
            } finally {
                bouton.prop('disabled', false).html(libelleInitial);
            }
        }

        $('#fichier_retours_solde_1, #fichier_retours_solde_2').on('change', function () {
            fichiersRetoursSolde = null;
            lignesCompareesRetoursSolde = [];
            $('#contenu_fichiers_retours_solde, #comparaison_retours_solde').empty();
            $('#erreur_fichiers_retours_solde').empty();
        });

        $('#charger_fichiers_retours_solde').on('click', function () {
            const fichierAller = $('#fichier_retours_solde_1')[0].files[0];
            const fichierRetour = $('#fichier_retours_solde_2')[0].files[0];
            if (!fichierAller || !fichierRetour) {
                $('#erreur_fichiers_retours_solde').html(
                    '<div class="alert alert-warning">Veuillez sélectionner le fichier aller et le fichier retour.</div>'
                );
                return;
            }

            const formData = new FormData();
            formData.append('fichier_1', fichierAller);
            formData.append('fichier_2', fichierRetour);
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            const bouton = $(this);
            bouton.prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Lecture...'
            );
            $('#erreur_fichiers_retours_solde').empty();
            $('#contenu_fichiers_retours_solde, #comparaison_retours_solde').empty();

            $.ajax({
                url: '{{ url('comparer_fichiers_retours_solde') }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                headers: { Accept: 'application/json' },
                success: function (response) {
                    fichiersRetoursSolde = response;
                    afficherFichiers(response);
                },
                error: function (xhr) {
                    const message = xhr.responseJSON && xhr.responseJSON.message
                        ? xhr.responseJSON.message
                        : 'Impossible de lire les fichiers. Vérifiez leur format et réessayez.';
                    $('#erreur_fichiers_retours_solde').html(
                        '<div class="alert alert-danger">' + echapperHtml(message) + '</div>'
                    );
                },
                complete: function () {
                    bouton.prop('disabled', false).html(
                        '<i class="menu-icon tf-icons ti ti-upload"></i> Charger'
                    );
                }
            });
        });

        $('#contenu_fichiers_retours_solde').on('click', '#lancer_comparaison_retours_solde', function () {
            if (fichiersRetoursSolde) {
                construireComparaison();
            }
        });

        $(confirmationSmsSolde).on('click', '[data-fermer-confirmation-sms-solde]', function () {
            fermerConfirmationSmsSolde();
        }).on('click', '#confirmer_envoi_sms_retours_solde', function () {
            const action = actionSmsSoldeEnAttente;
            fermerConfirmationSmsSolde();
            if (action) {
                action();
            }
        });

        $(document).on('keydown', function (event) {
            if (!confirmationSmsSolde.hidden && event.key === 'Escape') {
                fermerConfirmationSmsSolde();
            }
        });

        $('#comparaison_retours_solde')
            .on('input', '#recherche_resultat_retours_solde', function () {
                afficherPageComparaison(1);
            })
            .on('change', '#filtre_statut_retours_solde', function () {
                afficherPageComparaison(1);
            })
            .on('change', '.selectionner-tous-sms-solde', function () {
                $('#tableau_resultat_retours_solde .selectionner-sms-solde:not(:disabled)')
                    .prop('checked', this.checked);
                actualiserSelectionSmsSolde();
            })
            .on('change', '.selectionner-sms-solde', function () {
                actualiserSelectionSmsSolde();
            })
            .on('click', '.btn-envoyer-sms-groupe-solde', function () {
                ouvrirConfirmationSmsGroupeSolde();
            })
            .on('click', '.btn-envoyer-sms-impaye', function () {
                const bouton = $(this);
                if (envoiSmsGroupeSoldeEnCours || bouton.prop('disabled')) {
                    return;
                }
                if (!bouton.attr('data-periode')) {
                    bouton.siblings('.sms-impaye-resultat').addClass('text-danger').text(
                        'La période du fichier retour est introuvable. Rechargez les fichiers avant l’envoi.'
                    );
                    return;
                }

                ouvrirConfirmationSmsSolde(1, function () {
                    envoyerSmsIndividuelRetoursSolde(bouton);
                });
            })
            .on('click', '#page_precedente_retours_solde', function () {
                afficherPageComparaison(pageComparaisonRetoursSolde - 1);
            })
            .on('click', '#page_suivante_retours_solde', function () {
                afficherPageComparaison(pageComparaisonRetoursSolde + 1);
            })
            .on('click', '#telecharger_resultat_retours_solde', telechargerResultat);

        function ouvrirConfirmationSmsSolde(nombre, action) {
            $('#nombre_destinataires_sms_solde').text(nombre);
            $('#libelle_destinataires_sms_solde').text(nombre > 1 ? 'assurés' : 'assuré');
            actionSmsSoldeEnAttente = action;
            declencheurConfirmationSmsSolde = document.activeElement;
            confirmationSmsSolde.hidden = false;
            document.body.classList.add('overflow-hidden');
            document.getElementById('confirmer_envoi_sms_retours_solde').focus();
        }

        function fermerConfirmationSmsSolde() {
            confirmationSmsSolde.hidden = true;
            document.body.classList.remove('overflow-hidden');
            actionSmsSoldeEnAttente = null;
            if (declencheurConfirmationSmsSolde && declencheurConfirmationSmsSolde.isConnected) {
                declencheurConfirmationSmsSolde.focus();
            }
            declencheurConfirmationSmsSolde = null;
        }

        function ouvrirConfirmationSmsGroupeSolde() {
            if (envoiSmsGroupeSoldeEnCours) {
                return;
            }

            const casesSelectionnees = $('#tableau_resultat_retours_solde .selectionner-sms-solde:checked').toArray();
            if (!casesSelectionnees.length) {
                return;
            }

            ouvrirConfirmationSmsSolde(casesSelectionnees.length, function () {
                envoyerSmsGroupeRetoursSolde(casesSelectionnees);
            });
        }

        function actualiserSelectionSmsSolde() {
            const cases = $('#tableau_resultat_retours_solde .selectionner-sms-solde:not(:disabled)');
            const selections = $('#tableau_resultat_retours_solde .selectionner-sms-solde:checked');
            const selectTout = $('#tableau_resultat_retours_solde .selectionner-tous-sms-solde');
            const boutonGroupe = $('#comparaison_retours_solde .btn-envoyer-sms-groupe-solde');

            boutonGroupe.prop('disabled', selections.length === 0 || envoiSmsGroupeSoldeEnCours);
            boutonGroupe.find('.nombre-sms-selectionnes-solde').text(selections.length);
            selectTout.prop('checked', cases.length > 0 && selections.length === cases.length);
            if (selectTout.length) {
                selectTout[0].indeterminate = selections.length > 0 && selections.length < cases.length;
            }
        }

        async function envoyerSmsIndividuelRetoursSolde(bouton) {
            const resultat = bouton.siblings('.sms-impaye-resultat');
            const libelleInitial = bouton.html();
            bouton.prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Envoi...'
            );
            resultat.empty().removeClass('text-success text-danger');
            try {
                const response = await envoyerSmsRetoursSolde({
                    matricule: bouton.attr('data-matricule'),
                    montant: bouton.attr('data-montant'),
                    periode: bouton.attr('data-periode')
                });
                bouton.html('<i class="ti ti-check me-1"></i>Message envoyé')
                    .removeClass('btn-primary').addClass('btn-success');
                resultat.addClass('text-success').text(response.message || 'SMS envoyé.');
                const caseSms = bouton.closest('tr').find('.selectionner-sms-solde');
                caseSms.prop('checked', false).prop('disabled', true);
                actualiserSelectionSmsSolde();
            } catch (erreur) {
                bouton.prop('disabled', false).html(libelleInitial);
                resultat.addClass('text-danger').text(erreur.message || 'Impossible d’envoyer le SMS.');
            }
        }

        async function envoyerSmsGroupeRetoursSolde(casesSelectionnees) {
            if (envoiSmsGroupeSoldeEnCours) {
                return;
            }

            const casesAEnvoyer = casesSelectionnees.filter(function (caseSms) {
                return caseSms.isConnected && caseSms.checked && !caseSms.disabled;
            });
            if (!casesAEnvoyer.length) {
                actualiserSelectionSmsSolde();
                return;
            }

            const boutonGroupe = $('#comparaison_retours_solde .btn-envoyer-sms-groupe-solde');
            const resultatGroupe = $('#comparaison_retours_solde [data-resultat-sms-groupe-solde]');
            const libelleInitial = boutonGroupe.html();
            let envoyes = 0;
            let echecs = 0;
            envoiSmsGroupeSoldeEnCours = true;
            boutonGroupe.prop('disabled', true);
            casesAEnvoyer.forEach(function (caseSms) {
                caseSms.disabled = true;
                $(caseSms).closest('tr').find('.btn-envoyer-sms-impaye').prop('disabled', true);
            });
            resultatGroupe.removeClass('d-none alert-success alert-warning alert-danger')
                .addClass('alert-info').text('Préparation des envois…');

            try {
                for (let index = 0; index < casesAEnvoyer.length; index++) {
                    const caseSms = casesAEnvoyer[index];
                    const ligne = $(caseSms).closest('tr');
                    const boutonIndividuel = ligne.find('.btn-envoyer-sms-impaye');
                    const resultat = ligne.find('.sms-impaye-resultat');
                    boutonGroupe.html(
                        '<span class="spinner-border spinner-border-sm me-1" role="status"></span>Envoi ' +
                        (index + 1) + '/' + casesAEnvoyer.length
                    );
                    resultat.removeClass('text-success text-danger').text('Envoi du message…');

                    try {
                        const response = await envoyerSmsRetoursSolde({
                            matricule: boutonIndividuel.attr('data-matricule'),
                            montant: boutonIndividuel.attr('data-montant'),
                            periode: boutonIndividuel.attr('data-periode')
                        });
                        envoyes++;
                        caseSms.checked = false;
                        caseSms.disabled = true;
                        boutonIndividuel.html('<i class="ti ti-check me-1"></i>Message envoyé')
                            .removeClass('btn-primary btn-outline-primary').addClass('btn-success');
                        resultat.removeClass('text-danger').addClass('text-success')
                            .text(response.message || 'SMS envoyé.');
                    } catch (erreur) {
                        echecs++;
                        caseSms.disabled = false;
                        boutonIndividuel.prop('disabled', false);
                        resultat.removeClass('text-success').addClass('text-danger')
                            .text(erreur.message || 'Impossible d’envoyer le SMS.');
                    }
                }

                resultatGroupe.removeClass('alert-info')
                    .addClass(echecs ? 'alert-warning' : 'alert-success')
                    .text(envoyes + ' message(s) envoyé(s)' +
                        (echecs ? ' ; ' + echecs + ' échec(s). Consultez le détail sur chaque ligne.' : '.'));
            } finally {
                envoiSmsGroupeSoldeEnCours = false;
                boutonGroupe.html(libelleInitial);
                actualiserSelectionSmsSolde();
            }
        }

        async function envoyerSmsRetoursSolde(donnees) {
            const response = await fetch('{{ url('envoyer_sms_impaye_retours_solde') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                body: JSON.stringify(donnees)
            });
            let payload;
            try {
                payload = await response.json();
            } catch (erreur) {
                throw new Error('Réponse serveur invalide lors de l’envoi du SMS.');
            }
            if (!response.ok) {
                throw new Error(payload.message || 'Impossible d’envoyer le SMS.');
            }
            return payload;
        }
    })(jQuery);
</script>
