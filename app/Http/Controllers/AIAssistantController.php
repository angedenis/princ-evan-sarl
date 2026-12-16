<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\All_model;
use App\Models\Adherent;
use App\Models\Bon;
use App\Models\Presta;
use App\Models\Medecin;
use App\Models\SeuilsPharmacie;
use App\Models\Reglement;
use App\Models\Police;
use App\Models\Client;
use App\Models\Produit;
use App\Models\Garantie;
use App\Models\Medicament;
use App\Models\MedicamentsAutorisesRembourse;
use App\Models\Pathologie;
use App\Models\Analyse;
use App\Models\Prescription;
use App\Models\Examan;
use App\Models\Factureclient;
use App\Models\Dentaire;
use App\Models\PharmacieGarde;
use App\Models\User;
use App\Models\Livraisonbon;
use App\Models\RejetBonPharma;
use App\Models\Encaissement;
use App\Models\Convention;
use App\Models\Commission;
use App\Models\Casier;
use App\Models\Branche;
use App\Models\Compte;
use App\Models\Typgarantie;
use App\Models\Typfacture;
use App\Models\Banque;
use App\Models\Mouvement;

class AIAssistantController extends Controller
{
    protected $all_model;
    protected $databaseSchema;

    public function __construct()
    {
        $this->all_model = new All_model();
        $this->initializeDatabaseSchema();
    }

    /**
     * Initialise le schéma de la base de données
     */
    private function initializeDatabaseSchema()
    {
        // Schéma basé sur les modèles Eloquent réels
        $this->databaseSchema = [
            'adherent' => [
                'model' => Adherent::class,
                'columns' => ['matricule', 'numfam', 'numembr', 'nom', 'prenoms', 'nomassure', 'datenais', 'sexe', 'profession', 'residence', 'tel', 'email', 'datret', 'codprod', 'dateincorp', 'patho_chronique', 'accord_patho', 'plafpharmacie', 'plafannuelpharm', 'confort', 'status'],
                'label' => 'Adhérents / Assurés',
                'search_fields' => ['nom', 'prenoms', 'nomassure', 'matricule', 'numfam']
            ],
            'bon' => [
                'model' => Bon::class,
                'columns' => ['numbon', 'datebon', 'matricule', 'montant', 'partsog', 'codgaran', 'codmed', 'codpresta', 'annule', 'dateannule', 'motif_annulation', 'ticket_moderateur'],
                'label' => 'Bons de prise en charge',
                'search_fields' => ['numbon', 'matricule']
            ],
            'presta' => [
                'model' => Presta::class,
                'columns' => ['codpresta', 'nompresta', 'adresse', 'ville', 'commune', 'tel', 'email', 'actif', 'codecateg', 'numniv', 'represent', 'gestion_par_service', 'stockbon'],
                'label' => 'Prestataires',
                'search_fields' => ['nompresta', 'codpresta', 'ville']
            ],
            'medecin' => [
                'model' => Medecin::class,
                'columns' => ['codmed', 'nomedecin', 'codpresta', 'specialitemed', 'numordre', 'etat', 'contact'],
                'label' => 'Médecins',
                'search_fields' => ['nomedecin', 'specialitemed']
            ],
            'seuils_pharmacie' => [
                'model' => SeuilsPharmacie::class,
                'columns' => ['matricule', 'nbre_bon', 'montant_conso', 'ancien_plafond_mensuel', 'ancien_plafond_annuel', 'nouveau_plafond_mensuel', 'nouveau_plafond_annuel', 'traite', 'date_traite', 'sms_envoye'],
                'label' => 'Seuils pharmacie',
                'search_fields' => ['matricule']
            ],
            'reglement' => [
                'model' => Reglement::class,
                'columns' => ['numregle', 'datecrea', 'montregle', 'datecheq', 'numcheq', 'regler', 'dateremise', 'codbanq'],
                'label' => 'Règlements',
                'search_fields' => ['numregle', 'numcheq']
            ],
            'police' => [
                'model' => Police::class,
                'columns' => ['polerempl', 'numpol', 'datadh', 'dateff', 'datech', 'suspendu'],
                'label' => 'Polices d\'assurance',
                'search_fields' => ['numpol', 'polerempl']
            ],
            'client' => [
                'model' => Client::class,
                'columns' => ['numcli', 'nomcli', 'raisocial', 'adresse', 'telcli', 'email', 'mtprime', 'tauxcom', 'tauxgest'],
                'label' => 'Clients / Entreprises',
                'search_fields' => ['nomcli', 'raisocial']
            ],
            'produit' => [
                'model' => Produit::class,
                'columns' => ['codprod', 'libprod', 'numcli'],
                'label' => 'Produits d\'assurance',
                'search_fields' => ['libprod', 'codprod']
            ],
            'garantie' => [
                'model' => Garantie::class,
                'columns' => ['codgaran', 'libgaran', 'agemin', 'agemax', 'sexe', 'codtypgar', 'pratique'],
                'label' => 'Garanties',
                'search_fields' => ['libgaran', 'codgaran']
            ],
            'medicament' => [
                'model' => Medicament::class,
                'columns' => ['pr_code', 'pr_nom', 'rembourse_en_comp', 'code_non_conforme', 'sous_autorisation'],
                'label' => 'Médicaments',
                'search_fields' => ['pr_nom', 'pr_code']
            ],
            'medicaments_autorises_rembourse' => [
                'model' => MedicamentsAutorisesRembourse::class,
                'columns' => ['pr_code', 'matricule', 'cree_par', 'created_at'],
                'label' => 'Médicaments autorisés/remboursés',
                'search_fields' => ['pr_code', 'matricule']
            ],
            'pathologie' => [
                'model' => Pathologie::class,
                'columns' => ['codpat', 'libelle', 'typat', 'patholourde'],
                'label' => 'Pathologies',
                'search_fields' => ['libelle', 'codpat']
            ],
            'analyse' => [
                'model' => Analyse::class,
                'columns' => ['numbonanal', 'montant'],
                'label' => 'Analyses médicales',
                'search_fields' => ['numbonanal']
            ],
            'prescription' => [
                'model' => Prescription::class,
                'columns' => ['numbon', 'pr_code', 'qte', 'servi'],
                'label' => 'Prescriptions',
                'search_fields' => ['numbon', 'pr_code']
            ],
            'examen' => [
                'model' => Examan::class,
                'columns' => ['numexam', 'denomination', 'cot', 'prix_forfait', 'codtypgar', 'codgaran'],
                'label' => 'Examens médicaux',
                'search_fields' => ['denomination', 'numexam']
            ],
            'factureclient' => [
                'model' => Factureclient::class,
                'columns' => ['numfacture', 'numcli', 'datefact', 'montfacture', 'assurecouvert', 'periode', 'regle', 'montant_regle'],
                'label' => 'Factures clients',
                'search_fields' => ['numfacture', 'numcli']
            ],
            'dentaire' => [
                'model' => Dentaire::class,
                'columns' => ['numdemandedent', 'matricule', 'prestataire', 'dentiste', 'montant', 'datedemande', 'etatdemande', 'motifrefus'],
                'label' => 'Soins dentaires',
                'search_fields' => ['numdemandedent', 'matricule', 'dentiste']
            ],
            'pharmacie_garde' => [
                'model' => PharmacieGarde::class,
                'columns' => ['date_garde', 'mois_garde', 'commune', 'quartier', 'pharmacie', 'medecin', 'numero'],
                'label' => 'Pharmacies de garde',
                'search_fields' => ['pharmacie', 'commune', 'quartier']
            ],
            'user' => [
                'model' => User::class,
                'columns' => ['id', 'name', 'email', 'password', 'role_id', 'created_at'],
                'label' => 'Utilisateurs',
                'search_fields' => ['name', 'email']
            ],
            'livraisonbon' => [
                'model' => Livraisonbon::class,
                'columns' => ['code', 'datelivr', 'codecmde'],
                'label' => 'Livraisons de bons',
                'search_fields' => ['code', 'codecmde']
            ],
            'rejet_bon_pharma' => [
                'model' => RejetBonPharma::class,
                'columns' => ['numbon', 'motif', 'codeaff'],
                'label' => 'Rejets de bons pharmacie',
                'search_fields' => ['numbon', 'motif']
            ],
            'encaissement' => [
                'model' => Encaissement::class,
                'columns' => ['numencais', 'codop', 'typencais', 'mtpreleve', 'datexe', 'numcli', 'matricule', 'montacc', 'taxe'],
                'label' => 'Encaissements',
                'search_fields' => ['numencais', 'codop', 'numcli', 'matricule']
            ],
            'convention' => [
                'model' => Convention::class,
                'columns' => ['codpresta', 'codcomp'],
                'label' => 'Conventions prestataires',
                'search_fields' => ['codpresta', 'codcomp']
            ],
            'commission' => [
                'model' => Commission::class,
                'columns' => ['numcommi', 'primht', 'combrut', 'comht', 'datpaie', 'dateop', 'numencais'],
                'label' => 'Commissions',
                'search_fields' => ['numcommi', 'numencais']
            ],
            'casier' => [
                'model' => Casier::class,
                'columns' => ['numcasier', 'nomcasier', 'numsal'],
                'label' => 'Casiers / Caisses',
                'search_fields' => ['nomcasier', 'numsal']
            ],
            'branche' => [
                'model' => Branche::class,
                'columns' => ['codbranche', 'libranche', 'tauxbranche'],
                'label' => 'Branches d\'assurance',
                'search_fields' => ['libranche', 'codbranche']
            ],
            'comptes' => [
                'model' => Compte::class,
                'columns' => ['numcpt', 'libcpt', 'codemvt'],
                'label' => 'Comptes comptables',
                'search_fields' => ['libcpt', 'numcpt']
            ],
            'typgarantie' => [
                'model' => Typgarantie::class,
                'columns' => ['codtypgar', 'libtypgar'],
                'label' => 'Types de garanties',
                'search_fields' => ['libtypgar', 'codtypgar']
            ],
            'typfacture' => [
                'model' => Typfacture::class,
                'columns' => ['typfact', 'libfact'],
                'label' => 'Types de factures',
                'search_fields' => ['libfact', 'typfact']
            ],
            'banque' => [
                'model' => Banque::class,
                'columns' => ['codbanq', 'libcourt', 'libbanq', 'codguich', 'nemetteur', 'raisocial', 'tel', 'email'],
                'label' => 'Banques partenaires',
                'search_fields' => ['libbanq', 'codbanq', 'raisocial']
            ],
            'mouvements' => [
                'model' => Mouvement::class,
                'columns' => ['codemvt', 'libemvt'],
                'label' => 'Mouvements comptables',
                'search_fields' => ['libemvt', 'codemvt']
            ],
        ];
    }

    /**
     * Traite les questions de l'utilisateur et retourne des réponses intelligentes
     */
    public function processQuestion(Request $request)
    {
        $question = trim($request->input('question', ''));

        if (empty($question)) {
            return response()->json([
                'success' => false,
                'message' => '❌ Veuillez poser une question.'
            ]);
        }

        // Analyser la question avec l'IA
        $response = $this->intelligentAnalysis($question);

        return response()->json([
            'success' => true,
            'message' => $response
        ]);
    }

    /**
     * Analyse intelligente améliörée avec meilleure déduction
     */
    private function intelligentAnalysis($question)
    {
        try {
            $questionLower = strtolower($question);

            // 1. Détecter le type de question
            $questionType = $this->detectQuestionType($questionLower);

            // 2. Extraire les entités (numéros, noms, dates)
            $entities = $this->extractEntities($question);

            // 3. Déterminer les tables pertinentes
            $relevantTables = $this->findRelevantTables($questionLower, $entities);

            // 4. Génerer et exécuter les requêtes
            $results = $this->executeIntelligentQueries($questionLower, $questionType, $entities, $relevantTables);

            // 5. Si pas de résultats, faire une recherche intelligente multi-tables
            if (empty(array_filter($results)) || $this->isEmptyResults($results)) {
                $results = $this->intelligentMultiTableSearch($questionLower, $entities);
            }

            // 6. Formater la réponse de manière conversationnelle
            return $this->formatConversationalResponse($question, $questionType, $results, $entities);

        } catch (\Exception $e) {
            return "❌ Désolé, j'ai rencontré une erreur : " . $e->getMessage() . "<br><br>💡 Pouvez-vous reformuler votre question ?";
        }
    }

    /**
     * Vérifie si les résultats sont vides
     */
    private function isEmptyResults($results)
    {
        foreach ($results as $table => $result) {
            if (is_array($result) && isset($result['count']) && $result['count'] > 0) {
                return false;
            }
            if (is_array($result) && isset($result['data']) && count($result['data']) > 0) {
                return false;
            }
        }
        return true;
    }

    /**
     * Recherche intelligente multi-tables quand les résultats directs sont vides
     */
    private function intelligentMultiTableSearch($question, $entities)
    {
        $results = [];

        // Chercher dans TOUTES les tables avec une logique intelligente
        $allTables = array_keys($this->databaseSchema);

        foreach ($allTables as $table) {
            try {
                // Déterminer la meilleure stratégie de recherche pour chaque table
                $tableResults = $this->smartTableSearch($table, $question, $entities);
                if (!empty($tableResults['data']) && count($tableResults['data']) > 0) {
                    $results[$table] = $tableResults;
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        return $results;
    }

    /**
     * Recherche intelligente par table avec multiple stratégies
     */
    private function smartTableSearch($table, $question, $entities)
    {
        if (!isset($this->databaseSchema[$table]['model'])) {
            return ['data' => [], 'count' => 0];
        }

        $modelClass = $this->databaseSchema[$table]['model'];
        $query = $modelClass::query();
        $searchFields = $this->databaseSchema[$table]['search_fields'] ?? [];

        // Stratégie 1: Recherche par numéro
        if (!empty($entities['numbers'])) {
            $numero = $entities['numbers'][0];
            foreach ($searchFields as $field) {
                $query->orWhere($field, 'like', "%{$numero}%");
            }
        }

        // Stratégie 2: Recherche par mots clés textuels
        if (!empty($entities['keywords'])) {
            foreach ($entities['keywords'] as $keyword) {
                foreach ($searchFields as $field) {
                    $query->orWhere($field, 'like', "%{$keyword}%");
                }
            }
        }

        // Stratégie 3: Recherche par mots extraits de la question
        $words = array_filter(explode(' ', $question), function($word) {
            return strlen($word) > 3 && !in_array($word, ['dans', 'pour', 'avec', 'sans', 'quel', 'quelle', 'sont', 'est', 'comment', 'elle', 'qui', 'quoi', 'peut', 'faire']);
        });

        foreach ($words as $word) {
            foreach ($searchFields as $field) {
                $query->orWhere($field, 'like', "%{$word}%");
            }
        }

        // Appliquer les modificateurs (statut, etc.)
        $query = $this->applyModifiers($query, $table, $entities);

        // Appliquer le contexte temporel
        $query = $this->applyTimeContext($query, $table, $entities);

        $results = $query->limit(10)->get();
        return ['data' => $results, 'count' => $results->count()];
    }

    /**
     * Applique les modificateurs (actif/inactif, remboursé, etc.)
     */
    private function applyModifiers($query, $table, $entities)
    {
        foreach ($entities['modifiers'] as $modifier) {
            switch ($modifier) {
                case 'constraint_active':
                    if (in_array('etat', $this->databaseSchema[$table]['columns'])) {
                        $query->where('etat', 'Actif');
                    } elseif (in_array('actif', $this->databaseSchema[$table]['columns'])) {
                        $query->where('actif', 1);
                    } elseif (in_array('datret', $this->databaseSchema[$table]['columns'])) {
                        $query->whereNull('datret');
                    } elseif (in_array('etatdemande', $this->databaseSchema[$table]['columns'])) {
                        $query->where('etatdemande', 'Acceptée');
                    }
                    break;

                case 'constraint_inactive':
                    if (in_array('datret', $this->databaseSchema[$table]['columns'])) {
                        $query->whereNotNull('datret');
                    }
                    break;

                case 'constraint_reimbursed':
                    if (in_array('rembourse_en_comp', $this->databaseSchema[$table]['columns'])) {
                        $query->where('rembourse_en_comp', 1);
                    } elseif (in_array('regle', $this->databaseSchema[$table]['columns'])) {
                        $query->where('regle', 1);
                    }
                    break;

                case 'constraint_refused':
                    if (in_array('etatdemande', $this->databaseSchema[$table]['columns'])) {
                        $query->where('etatdemande', 'Refusée');
                    }
                    break;

                case 'constraint_pending':
                    if (in_array('etatdemande', $this->databaseSchema[$table]['columns'])) {
                        $query->where('etatdemande', 'En attente');
                    }
                    break;
            }
        }

        return $query;
    }

    /**
     * Applique le contexte temporel à la requête
     */
    private function applyTimeContext($query, $table, $entities)
    {
        foreach ($entities['context'] as $context) {
            switch ($context) {
                case 'time_today':
                    if (in_array('datebon', $this->databaseSchema[$table]['columns'])) {
                        $query->whereDate('datebon', today());
                    } elseif (in_array('datecrea', $this->databaseSchema[$table]['columns'])) {
                        $query->whereDate('datecrea', today());
                    } elseif (in_array('date_garde', $this->databaseSchema[$table]['columns'])) {
                        $query->whereDate('date_garde', today());
                    }
                    break;

                case 'time_week':
                    if (in_array('datebon', $this->databaseSchema[$table]['columns'])) {
                        $query->whereBetween('datebon', [now()->startOfWeek(), now()->endOfWeek()]);
                    }
                    break;

                case 'time_month':
                    if (in_array('datebon', $this->databaseSchema[$table]['columns'])) {
                        $query->whereMonth('datebon', now()->month)->whereYear('datebon', now()->year);
                    }
                    break;
            }
        }

        return $query;
    }

    /**
     * Détecte le type de question avec analyse Plus approfondie
     */
    private function detectQuestionType($question)
    {
        $patterns = [
            'count' => ['combien', 'nombre', 'total', 'quantité', 'combien de', 'quel nombre', 'quelle quantité', 'nbre', 'nb de', 'statistique de'],
            'search' => ['cherche', 'trouve', 'recherche', 'qui est', 'informations sur', 'details', 'détails', 'procure', 'donne moi', 'montre moi', 'affiche', 'retrouver'],
            'list' => ['liste', 'affiche', 'montre', 'tous les', 'toutes les', 'énumère', 'catalog', 'inventaire'],
            'compare' => ['compare', 'différence', 'versus', 'vs', 'comparer', 'similaire', 'ensemble'],
            'calculate' => ['somme', 'total', 'montant', 'calcul', 'moyenne', 'pourcentage', 'augmentation', 'bilan', 'facture', 'dépense', 'coût'],
            'status' => ['statut', 'état', 'actif', 'inactif', 'disponible', 'valide', 'approuvé', 'refusé', 'en attente'],
            'temporal' => ['aujourd\'hui', 'hier', 'semaine', 'mois', 'année', 'récent', 'dernier', 'dernier mois', 'ce mois', 'derniers jours'],
            'help' => ['aide', 'comment', 'que fait', 'c\'est quoi', 'qu\'est-ce que', 'explique', 'comment faire', 'utiliser'],
            'diagnostic' => ['diagnostic', 'analyse', 'rapport', 'problème', 'souci', 'erreur', 'bug', 'pourquoi'],
        ];

        foreach ($patterns as $type => $keywords) {
            foreach ($keywords as $keyword) {
                if (stripos($question, $keyword) !== false) {
                    return $type;
                }
            }
        }

        return 'general';
    }

    /**
     * Extrait les entités avec meilleure analyse contextuelle
     */
    private function extractEntities($question)
    {
        $entities = [
            'numbers' => [],
            'names' => [],
            'dates' => [],
            'keywords' => [],
            'medicaments' => [],
            'context' => [],
            'modifiers' => []
        ];

        // Extraire les numéros (matricules, numéros de bon, etc.)
        preg_match_all('/\b\d{3,}\b/', $question, $numbers);
        $entities['numbers'] = $numbers[0];

        // Extraire les dates (format dd/mm/yyyy ou yyyy-mm-dd)
        preg_match_all('/\b\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4}\b/', $question, $dates);
        $entities['dates'] = $dates[0];

        // Extraire les noms de médicaments (généralement en majuscules, 3+ lettres)
        preg_match_all('/\b[A-ZÉÈÊÀÂÔÎÛÙ]{3,}(?:[A-ZÉÈÊÀÂÔÎÛÙ\-]+)?\b/', $question, $medicaments);
        $entities['medicaments'] = array_filter($medicaments[0], function($m) {
            return !in_array(strtoupper($m), ['SOGEMAD', 'FCFA', 'SMS', 'PDF', 'API']); // Exclure les acronymes systèmes
        });

        // Extraire les mots clés importants
        $keywords = ['pharmacie', 'bon', 'assuré', 'adhérent', 'prestataire', 'médecin', 'règlement', 'police', 'client', 'produit', 'médicament', 'pathologie', 'analyse', 'examen', 'prescription', 'facture', 'dentaire', 'garde', 'livraison', 'rejet', 'utilisateur', 'employed', 'plafond'];
        foreach ($keywords as $keyword) {
            if (stripos($question, $keyword) !== false) {
                $entities['keywords'][] = $keyword;
            }
        }

        // Extraire les modificateurs (actif/inactif, remboursé, etc.)
        $modifiers = [
            'actif' => 'constraint_active',
            'inactif' => 'constraint_inactive',
            'remboursé' => 'constraint_reimbursed',
            'rembourse' => 'constraint_reimbursed',
            'autorisé' => 'constraint_authorized',
            'refuse' => 'constraint_refused',
            'refusé' => 'constraint_refused',
            'accepté' => 'constraint_accepted',
            'accepte' => 'constraint_accepted',
            'valide' => 'constraint_valid',
            'validé' => 'constraint_valid',
            'en attente' => 'constraint_pending'
        ];
        foreach ($modifiers as $modifier => $type) {
            if (stripos($question, $modifier) !== false) {
                $entities['modifiers'][] = $type;
            }
        }

        // Contexte temporel
        $timeContexts = [
            'aujourd\'hui' => 'time_today',
            'hier' => 'time_yesterday',
            'semaine' => 'time_week',
            'mois' => 'time_month',
            'année' => 'time_year',
            'hier' => 'time_yesterday',
            'dernier' => 'time_last',
            'récent' => 'time_recent'
        ];
        foreach ($timeContexts as $context => $type) {
            if (stripos($question, $context) !== false) {
                $entities['context'][] = $type;
            }
        }

        return $entities;
    }

    /**
     * Trouve les tables pertinentes basées sur la question
     */
    private function findRelevantTables($question, $entities)
    {
        $tables = [];

        // Mapping de mots-clés vers tables
        $tableMapping = [
            'adherent' => ['assuré', 'adhérent', 'bénéficiaire', 'famille', 'matricule', 'patient'],
            'bon' => ['bon', 'prise en charge', 'pec', 'prestation', 'soin'],
            'presta' => ['prestataire', 'pharmacie', 'clinique', 'hôpital', 'hopital', 'etablissement'],
            'medecin' => ['médecin', 'medecin', 'docteur', 'dr'],
            'seuils_pharmacie' => ['plafond', 'seuil', 'limite', 'dépassement'],
            'reglement' => ['règlement', 'reglement', 'paiement', 'chèque', 'cheque', 'virement'],
            'police' => ['police', 'contrat', 'couverture'],
            'client' => ['client', 'entreprise', 'société', 'societe'],
            'produit' => ['produit', 'formule', 'garantie'],
            'user' => ['utilisateur', 'user', 'agent', 'gestionnaire'],
            'medicament' => ['médicament', 'medicament', 'produit pharmaceutique', 'comprimé', 'gélule', 'sirop', 'remboursé', 'rembourse', 'coveram', 'doliprane', '药'],
            'medicaments_autorises_rembourse' => ['autorisé', 'autorisation', 'autorisation de remboursement'],
            'pathologie' => ['pathologie', 'maladie', 'affection', 'diagnostic', 'diabète', 'hypertension', 'cancer'],
            'analyse' => ['analyse', 'biologie', 'laboratoire', 'bilan sanguin', 'test'],
            'prescription' => ['prescription', 'ordonnance', 'prescrire', 'prescrit'],
            'examen' => ['examen', 'radiologie', 'scanner', 'irm', 'échographie', 'radio'],
            'factureclient' => ['facture', 'facturation', 'recouvrement', 'créance'],
            'dentaire' => ['dentaire', 'dent', 'dentiste', 'soin dentaire', 'demande dentaire'],
            'pharmacie_garde' => ['pharmacie de garde', 'garde', 'pharmacien', 'nuit', 'dimanche'],
            'livraisonbon' => ['livraison', 'livré', 'delivered', 'reception'],
            'rejet_bon_pharma' => ['rejet', 'refusé', 'motif de rejet', 'rejet pharmacie'],
            'encaissement' => ['encaissement', 'prélèvement', 'prelèvement', 'collecte', 'montant collecté'],
            'convention' => ['convention', 'accord', 'contrat prestataire', 'accordé'],
            'commission' => ['commission', 'rémunération', 'remuneration', 'apporteur'],
            'casier' => ['casier', 'caisse', 'comptoir', 'guichet'],
            'branche' => ['branche', 'assurance', 'type assurance', 'domaine'],
            'comptes' => ['compte', 'comptable', 'plan comptable', 'numéro compte'],
            'typgarantie' => ['type garantie', 'type de garantie', 'classification garantie'],
            'typfacture' => ['type facture', 'type de facture', 'nature facture'],
            'banque' => ['banque', 'établissement bancaire', 'partenaire bancaire', 'compte bancaire'],
            'mouvements' => ['mouvement', 'mouvement comptable', 'type mouvement']
        ];

        foreach ($tableMapping as $table => $keywords) {
            foreach ($keywords as $keyword) {
                if (stripos($question, $keyword) !== false) {
                    $tables[] = $table;
                    break;
                }
            }
        }

        // Si aucune table spécifique, utiliser les tables principales
        if (empty($tables)) {
            $tables = ['adherent', 'bon', 'presta'];
        }

        return array_unique($tables);
    }

    /**
     * Exécute des requêtes intelligentes
     */
    private function executeIntelligentQueries($question, $type, $entities, $tables)
    {
        $results = [];

        foreach ($tables as $table) {
            try {
                switch ($type) {
                    case 'count':
                        $results[$table] = $this->executeCountQuery($table, $question, $entities);
                        break;

                    case 'search':
                        $results[$table] = $this->executeSearchQuery($table, $question, $entities);
                        break;

                    case 'list':
                        $results[$table] = $this->executeListQuery($table, $question, $entities);
                        break;

                    case 'calculate':
                        $results[$table] = $this->executeCalculateQuery($table, $question, $entities);
                        break;

                    default:
                        $results[$table] = $this->executeGeneralQuery($table, $question, $entities);
                }
            } catch (\Exception $e) {
                // Continuer avec les autres tables
                continue;
            }
        }

        return $results;
    }

    /**
     * Exécute une requête de comptage avec les modèles Eloquent
     */
    private function executeCountQuery($table, $question, $entities)
    {
        if (!isset($this->databaseSchema[$table]['model'])) {
            return ['count' => 0];
        }

        $modelClass = $this->databaseSchema[$table]['model'];
        $query = $modelClass::query();

        // Appliquer les filtres selon la table
        switch ($table) {
            case 'adherent':
                if (stripos($question, 'actif') !== false) {
                    $query->whereNull('datret');
                } elseif (stripos($question, 'inactif') !== false) {
                    $query->whereNotNull('datret');
                }

                // Filtrer par pathologie chronique
                if (stripos($question, 'pathologie') !== false || stripos($question, 'chronique') !== false) {
                    $query->where('patho_chronique', 1);
                }

                // Filtrer par confort
                if (stripos($question, 'confort') !== false) {
                    $query->where('confort', 1);
                }
                break;

            case 'bon':
                if (stripos($question, 'aujourd\'hui') !== false || stripos($question, 'aujourdhui') !== false) {
                    $query->whereDate('datebon', today());
                } elseif (stripos($question, 'ce mois') !== false || stripos($question, 'mois') !== false) {
                    $query->whereMonth('datebon', now()->month)->whereYear('datebon', now()->year);
                } elseif (stripos($question, 'cette semaine') !== false || stripos($question, 'semaine') !== false) {
                    $query->whereBetween('datebon', [now()->startOfWeek(), now()->endOfWeek()]);
                }

                if (stripos($question, 'annulé') !== false) {
                    $query->where('annule', 1);
                } elseif (stripos($question, 'valide') !== false || stripos($question, 'validé') !== false) {
                    $query->where('annule', 0);
                }
                break;

            case 'presta':
                if (stripos($question, 'actif') !== false) {
                    $query->where('actif', 1);
                }
                if (stripos($question, 'pharmacie') !== false) {
                    $query->where('nompresta', 'like', '%pharmacie%');
                } elseif (stripos($question, 'clinique') !== false) {
                    $query->where('nompresta', 'like', '%clinique%');
                } elseif (stripos($question, 'hôpital') !== false || stripos($question, 'hopital') !== false) {
                    $query->where(function($q) {
                        $q->where('nompresta', 'like', '%hôpital%')
                          ->orWhere('nompresta', 'like', '%hopital%');
                    });
                }
                break;

            case 'medecin':
                if (stripos($question, 'actif') !== false) {
                    $query->where('etat', 'Actif');
                }
                break;
        }

        // Extraire un matricule/numéro si présent
        if (!empty($entities['numbers'])) {
            $numero = $entities['numbers'][0];
            if ($table === 'adherent' && in_array('matricule', $this->databaseSchema[$table]['columns'])) {
                $query->where('matricule', 'like', "%{$numero}%");
            } elseif ($table === 'bon' && in_array('matricule', $this->databaseSchema[$table]['columns'])) {
            }
        }

        $count = $query->count();
        return ['count' => $count, 'query' => $query];
    }

    /**
     * Exécute une requête de recherche avec les modèles Eloquent
     */
    private function executeSearchQuery($table, $question, $entities)
    {
        if (!isset($this->databaseSchema[$table]['model'])) {
            return ['data' => [], 'count' => 0];
        }

        $modelClass = $this->databaseSchema[$table]['model'];
        $query = $modelClass::query();
        $searchFields = $this->databaseSchema[$table]['search_fields'] ?? [];

        // Recherche par numéro
        if (!empty($entities['numbers'])) {
            $numero = $entities['numbers'][0];

            switch ($table) {
                case 'adherent':
                    $query->where(function($q) use ($numero) {
                        $q->where('matricule', 'like', "%{$numero}%")
                          ->orWhere('numfam', 'like', "%{$numero}%");
                    });
                    break;

                case 'bon':
                    $query->where(function($q) use ($numero) {
                        $q->where('numbon', 'like', "%{$numero}%")
                          ->orWhere('matricule', 'like', "%{$numero}%");
                    });
                    break;

                case 'presta':
                    $query->where('codpresta', 'like', "%{$numero}%");
                    break;

                case 'medecin':
                    $query->where('codmed', 'like', "%{$numero}%");
                    break;

                case 'medicament':
                    $query->where('pr_code', 'like', "%{$numero}%");
                    break;

                case 'pathologie':
                    $query->where('codpat', 'like', "%{$numero}%");
                    break;

                case 'analyse':
                    $query->where('numbonanal', 'like', "%{$numero}%");
                    break;

                case 'prescription':
                    $query->where('numbon', 'like', "%{$numero}%");
                    break;

                case 'examen':
                    $query->where('numexam', 'like', "%{$numero}%");
                    break;

                case 'factureclient':
                    $query->where(function($q) use ($numero) {
                        $q->where('numfacture', 'like', "%{$numero}%")
                          ->orWhere('numcli', 'like', "%{$numero}%");
                    });
                    break;

                case 'dentaire':
                    $query->where('numdemandedent', 'like', "%{$numero}%");
                    break;

                case 'pharmacie_garde':
                    $query->where('numero', 'like', "%{$numero}%");
                    break;

                case 'user':
                    $query->where('id', $numero);
                    break;

                case 'livraisonbon':
                    $query->where('code', 'like', "%{$numero}%");
                    break;

                case 'rejet_bon_pharma':
                    $query->where('numbon', 'like', "%{$numero}%");
                    break;

                case 'encaissement':
                    $query->where(function($q) use ($numero) {
                        $q->where('numencais', 'like', "%{$numero}%")
                          ->orWhere('numcli', 'like', "%{$numero}%")
                          ->orWhere('matricule', 'like', "%{$numero}%");
                    });
                    break;

                case 'convention':
                    $query->where('codpresta', 'like', "%{$numero}%");
                    break;

                case 'commission':
                    $query->where('numcommi', 'like', "%{$numero}%");
                    break;

                case 'casier':
                    $query->where(function($q) use ($numero) {
                        $q->where('numcasier', $numero)
                          ->orWhere('numsal', 'like', "%{$numero}%");
                    });
                    break;

                case 'branche':
                    $query->where('codbranche', $numero);
                    break;

                case 'comptes':
                    $query->where('numcpt', $numero);
                    break;

                case 'typgarantie':
                    $query->where('codtypgar', $numero);
                    break;

                case 'typfacture':
                    $query->where('typfact', $numero);
                    break;

                case 'banque':
                    $query->where('codbanq', $numero);
                    break;

                case 'mouvements':
                    $query->where('codemvt', $numero);
                    break;
            }
        }
        // Recherche textuelle
        else {
            // Pour les médicaments, utiliser d'abord les noms de médicaments extraits (en majuscules)
            if ($table === 'medicament' && !empty($entities['medicaments'])) {
                $medicamentName = $entities['medicaments'][0];
                $query->where('pr_nom', 'like', "%{$medicamentName}%");
            }
            // Sinon, extraire les mots de recherche classiques
            else {
                $searchTerms = array_filter(explode(' ', strtolower($question)), function($word) {
                    return strlen($word) > 3 && !in_array($word, ['dans', 'pour', 'avec', 'sans', 'quel', 'quelle', 'sont', 'est', 'comment', 'elle']);
                });

                if (!empty($searchTerms) && !empty($searchFields)) {
                    $searchTerm = $searchTerms[0];

                    $query->where(function($q) use ($searchFields, $searchTerm) {
                        foreach ($searchFields as $field) {
                            $q->orWhere($field, 'like', "%{$searchTerm}%");
                        }
                    });
                }
            }
        }

        $results = $query->limit(5)->get();
        return ['data' => $results, 'count' => $results->count()];

    }
    /**
     * Exécute une requête de liste avec les modèles Eloquent
     */
    private function executeListQuery($table, $question, $entities)
    {
        if (!isset($this->databaseSchema[$table]['model'])) {
            return ['data' => [], 'count' => 0];
        }

        $modelClass = $this->databaseSchema[$table]['model'];
        $query = $modelClass::query();

        // Limiter selon le contexte
        switch ($table) {
            case 'adherent':
                $query->whereNull('datret'); // Seulement les actifs
                break;

            case 'presta':
                $query->where('actif', 1); // Seulement les actifs
                break;

            case 'medecin':
                $query->where('etat', 'Actif'); // Seulement les actifs
                break;
        }

        // Ordre par défaut
        $columns = $this->databaseSchema[$table]['columns'];
        if (count($columns) > 1) {
            $query->orderBy($columns[1]);
        } else {
            $query->orderBy($columns[0]);
        }

        $results = $query->limit(10)->get();
        return ['data' => $results, 'count' => $results->count()];

        }
    /**
     * Exécute une requête de calcul avec les modèles Eloquent
     */
    private function executeCalculateQuery($table, $question, $entities)
    {
        if ($table === 'bon') {
            $query = Bon::query();

            // Calculer les sommes selon la période
            if (stripos($question, 'aujourd\'hui') !== false || stripos($question, 'aujourdhui') !== false) {
                $query->whereDate('datebon', today());
            } elseif (stripos($question, 'mois') !== false) {
                $query->whereMonth('datebon', now()->month)->whereYear('datebon', now()->year);
            } elseif (stripos($question, 'semaine') !== false) {
                $query->whereBetween('datebon', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif (stripos($question, 'année') !== false || stripos($question, 'annee') !== false) {
                $query->whereYear('datebon', now()->year);
            }

            // Exclure les bons annulés par défaut sauf si demandé
            if (stripos($question, 'annulé') === false) {
                $query->where('annule', 0);
            }

            $somme = $query->sum('montant');
            $partSog = $query->sum('partsog');
            $count = $query->count();

            // Calculer part assuré (montant - partsog)
            $partAssu = $somme - $partSog;

            return [
                'somme_totale' => $somme,
                'part_sogemad' => $partSog,
                'part_assure' => $partAssu,
                'nombre_bons' => $count,
                'moyenne' => $count > 0 ? ($somme / $count) : 0
            ];
        }

        if ($table === 'reglement') {
            $query = Reglement::query();

            if (stripos($question, 'aujourd\'hui') !== false) {
                $query->whereDate('datecrea', today());
            } elseif (stripos($question, 'mois') !== false) {
                $query->whereMonth('datecrea', now()->month)->whereYear('datecrea', now()->year);
            }

            $total = $query->sum('montregle');
            $count = $query->count();

            return [
                'total_reglements' => $total,
                'nombre_reglements' => $count,
                'moyenne' => $count > 0 ? ($total / $count) : 0
            ];
        }

        return null;
    }

    /**
     * Exécute une requête générale
     */
    private function executeGeneralQuery($table, $question, $entities)
    {
        // Combiner recherche et liste
        $searchResults = $this->executeSearchQuery($table, $question, $entities);

        if ($searchResults['count'] > 0) {
            return $searchResults;
        }

        return $this->executeListQuery($table, $question, $entities);
    }

    /**
     * Formate une réponse conversationnelle intelligente
     */
    private function formatConversationalResponse($question, $questionType, $results, $entities)
    {
        $html = '<div class="ai-response">';

        // S'il y a des résultats, les afficher
        if (!empty($results) && !$this->isEmptyResults($results)) {
            // Réponse selon le type de question
            switch ($questionType) {
                case 'count':
                    $html .= $this->formatCountResponse($results, $question);
                    break;

                case 'search':
                    $html .= $this->formatSearchResponse($results, $question, $entities);
                    break;

                case 'list':
                    $html .= $this->formatListResponse($results, $question);
                    break;

                case 'calculate':
                    $html .= $this->formatCalculateResponse($results, $question);
                    break;

                default:
                    $html .= $this->formatGeneralResponse($results, $question);
                    break;
            }
        } else {
            // Pas de résultats : donner une réponse intelligente basée sur la question
            $html .= $this->formatSmartEmptyResponse($question, $entities);
        }

        $html .= '</div>';
        return $html;
    }

    /**
     * Formate une réponse intelligente quand il n'y a pas de résultats
     */
    private function formatSmartEmptyResponse($question, $entities)
    {
        $response = '';

        // Analyser la question pour donner une réponse contextuelle
        if (stripos($question, 'comment') !== false || stripos($question, 'que fait') !== false) {
            // Question sur le fonctionnement
            if (stripos($question, 'bon') !== false) {
                $response = "📋 <strong>Explication - Bons de Prise en Charge</strong><br><br>";
                $response .= "Un bon de prise en charge est un document attestant que SOGEMAD prend en charge les frais de santé d'un assuré auprès d'un prestataire.<br><br>";
                $response .= "<strong>Étapes:</strong><br>";
                $response .= "1️⃣ L'assuré se présente chez un prestataire<br>";
                $response .= "2️⃣ Le prestataire génère un bon<br>";
                $response .= "3️⃣ SOGEMAD valide et paie le prestataire<br>";
                $response .= "4️⃣ L'assuré paie sa part de ticket modérateur<br><br>";
                $response .= "💡 Les bons peuvent être validés, annulés ou rejetés selon les conditions.";
            } elseif (stripos($question, 'plafond') !== false) {
                $response = "💰 <strong>Explication - Plafonds pharmacie</strong><br><br>";
                $response .= "Un plafond pharmacie est la limite maximale de remboursement pour les médicaments par mois ou par an.<br><br>";
                $response .= "📊 Exemples:<br>";
                $response .= "• Plafond mensuel: 50,000 FCFA<br>";
                $response .= "• Plafond annuel: 600,000 FCFA<br>";
                $response .= "• Une fois dépassé, SOGEMAD ne rembourse plus les médicaments ce mois<br><br>";
                $response .= "💡 Vous pouvez voir les assurés ayant atteint leur plafond dans le menu dédié.";
            } elseif (stripos($question, 'medicament') !== false || stripos($question, 'remboursé') !== false) {
                $response = "💊 <strong>Explication - Médicaments et remboursement</strong><br><br>";
                $response .= "SOGEMAD rembourse les médicaments selon une liste autorisée.<br><br>";
                $response .= "✅ <strong>Médicaments remboursés:</strong><br>";
                $response .= "Les médicaments marqués comme 'remboursés' sont pris en charge jusqu'au plafond défini.<br><br>";
                $response .= "❌ <strong>Médicaments non remboursés:</strong><br>";
                $response .= "L'assuré doit payer intégralement ces médicaments.<br><br>";
                $response .= "💡 Exemples de médicaments remboursés: COVERAM, DOLIPRANE, etc.";
            } else {
                $response = "❓ <strong>Besoin d'aide?</strong><br><br>";
                $response .= "Je peux vous aider avec:<br>";
                $response .= "🔍 <strong>Recherches:</strong> 'Cherche l'assuré 12345'<br>";
                $response .= "📊 <strong>Statistiques:</strong> 'Combien d'adhérents actifs?'<br>";
                $response .= "💰 <strong>Calculs:</strong> 'Total des bons ce mois'<br>";
                $response .= "📋 <strong>Listes:</strong> 'Liste des prestataires'<br>";
                $response .= "💡 <strong>Questions:</strong> 'Comment fonctionne un bon?'<br><br>";
                $response .= "<small class='text-muted'>Posez votre question en langage naturel!</small>";
            }
        } elseif (stripos($question, 'pourquoi') !== false || stripos($question, 'quel') !== false || stripos($question, 'quelle') !== false) {
            // Questions de curiosité
            if (stripos($question, 'pourquoi refusé') !== false || stripos($question, 'motif') !== false) {
                $response = "❌ <strong>Raisons de refusage d'un bon</strong><br><br>";
                $response .= "Un bon peut être refusé pour plusieurs raisons:<br>";
                $response .= "• Plafond dépassé<br>";
                $response .= "• Assuré inactif<br>";
                $response .= "• Prestataire non agréé<br>";
                $response .= "• Médicament non autorisé<br>";
                $response .= "• Doublé ou erroné<br><br>";
                $response .= "💡 Vous pouvez rechercher un bon spécifique pour connaître le motif du refus.";
            } else {
                $response = "🤔 <strong>Je n'ai pas trouvé de réponse directe</strong><br><br>";
                $response .= "Essayez de préciser votre question avec:<br>";
                $response .= "• Un numéro (matricule, bon, etc.)<br>";
                $response .= "• Une période (aujourd'hui, ce mois, cette semaine)<br>";
                $response .= "• Un type (actif, refusé, remboursé)<br>";
                $response .= "• Un prestataire ou médicament spécifique<br><br>";
                $response .= "<small class='text-muted'>Exemple: 'Cherche l'assuré 12345'</small>";
            }
        } else {
            // Question générale sans résultat
            $response = "🔍 <strong>Aucun résultat trouvé</strong><br><br>";

            // Suggérer des alternatives basées sur la question
            if (!empty($entities['numbers'])) {
                $response .= "J'ai cherché le numéro <strong>{$entities['numbers'][0]}</strong> dans la base, mais je n'ai rien trouvé.<br>";
                $response .= "Il est possible que:<br>";
                $response .= "• Le numéro n'existe pas<br>";
                $response .= "• C'est un ancien numéro<br>";
                $response .= "• L'enregistrement a été supprimé<br><br>";
            }

            if (!empty($entities['keywords'])) {
                $response .= "Vous cherchiez une information sur: <strong>" . implode(", ", $entities['keywords']) . "</strong><br>";
                $response .= "Essayez de préciser votre recherche ou posez une question différente.<br><br>";
            }

            $response .= "💡 <em>Astuce: Vous pouvez demander une 'liste des assurés' ou 'combien de bons ce mois'</em>";
        }

        return $response;
    }

    /**
     * Formate une réponse de comptage
     */
    private function formatCountResponse($results, $question)
    {
        $html = '';

        foreach ($results as $table => $result) {
            if (isset($result['count'])) {
                $count = $result['count'];

                // Utiliser le label du schéma
                $label = $this->databaseSchema[$table]['label'] ?? ucfirst($table);

                $html .= "<div class='mb-3'>";
                $html .= "<h5 class='text-primary'><i class='ti ti-calculator me-2'></i>Résultat du comptage</h5>";
                $html .= "<p class='fs-4'><strong>{$count}</strong> {$label}</p>";

                // Ajouter des informations contextuelles selon la table
                if ($count > 0) {
                    if ($table === 'bon') {
                        $html .= "<p class='text-muted small'>Ces bons correspondent aux critères de votre recherche.</p>";
                    } elseif ($table === 'adherent') {
                        if (stripos($question, 'actif') !== false) {
                            $html .= "<p class='text-muted small'>Adhérents avec un statut actif dans la base.</p>";
                        }
                    } elseif ($table === 'presta') {
                        if (stripos($question, 'pharmacie') !== false) {
                            $html .= "<p class='text-muted small'>Prestataires de type pharmacie.</p>";
                        }
                    }


                }
            }
        }
    }
    private function formatSearchResponse($results, $question, $entities)
    {
        $html = '';

        foreach ($results as $table => $result) {
            if (isset($result['data']) && count($result['data']) > 0) {
                $data = $result['data'];
                $count = $result['count'];

                $tableLabel = $this->databaseSchema[$table]['label'] ?? ucfirst($table);

                $html .= "<div class='mb-3'>";
                $html .= "<h5 class='text-success'><i class='ti ti-search me-2'></i>{$tableLabel} ({$count})</h5>";

                switch ($table) {
                    case 'adherent':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $statut = empty($item->datret) ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-secondary">Inactif</span>';
                            $confort = !empty($item->confort) ? '<span class="badge bg-info ms-1">Confort</span>' : '';
                            $patho = !empty($item->patho_chronique) ? '<span class="badge bg-warning ms-1">Patho</span>' : '';

                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>{$item->nom} {$item->prenoms}</strong> {$statut}{$confort}{$patho}<br>";
                            $html .= "<small class='text-muted'>Matricule: {$item->matricule} | Famille: {$item->numfam}";
                            if (!empty($item->tel)) {
                                $html .= " | Tél: {$item->tel}";
                            }
                            $html .= "</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'bon':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $montant = number_format($item->montant ?? 0, 0, ',', ' ');
                            $statutBon = $item->annule == 1 ? '<span class="badge bg-danger">Annulé</span>' : '<span class="badge bg-success">Valide</span>';

                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>Bon N° {$item->numbon}</strong> {$statutBon}<br>";
                            $html .= "<small class='text-muted'>Date: " . substr($item->datebon, 0, 10) . " | Montant: {$montant} FCFA | Matricule: {$item->matricule}</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'presta':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $actif = $item->actif == 1 ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-secondary">Inactif</span>';

                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>{$item->nompresta}</strong> {$actif}<br>";
                            $html .= "<small class='text-muted'>Code: {$item->codpresta}";
                            if (!empty($item->ville)) {
                                $html .= " | Ville: {$item->ville}";
                            }
                            if (!empty($item->tel)) {
                                $html .= " | Tél: {$item->tel}";
                            }
                            $html .= "</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'medecin':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $etat = $item->etat == 'Actif' ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-secondary">Inactif</span>';

                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>Dr {$item->nomedecin}</strong> {$etat}<br>";
                            $html .= "<small class='text-muted'>";
                            if (!empty($item->specialitemed)) {
                                $html .= "Spécialité: {$item->specialitemed} | ";
                            }
                            $html .= "Code: {$item->codmed}";
                            if (!empty($item->contact)) {
                                $html .= " | Contact: {$item->contact}";
                            }
                            $html .= "</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'medicament':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $rembourse = $item->rembourse_en_comp == 1 ? '<span class="badge bg-success">✓ Remboursé</span>' : '<span class="badge bg-danger">✗ Non remboursé</span>';
                            $autorisation = $item->sous_autorisation == 1 ? '<span class="badge bg-warning ms-1">Sous autorisation</span>' : '';

                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>{$item->pr_nom}</strong> {$rembourse}{$autorisation}<br>";
                            $html .= "<small class='text-muted'>Code produit: {$item->pr_code}";
                            if (!empty($item->code_non_conforme)) {
                                $html .= " | Pathologie: {$item->code_non_conforme}";
                            }
                            $html .= "</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'pathologie':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $lourde = $item->patholourde == 1 ? '<span class="badge bg-danger">Lourde</span>' : '<span class="badge bg-info">Normale</span>';

                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>{$item->libelle}</strong> {$lourde}<br>";
                            $html .= "<small class='text-muted'>Code: {$item->codpat}";
                            if (!empty($item->typat)) {
                                $html .= " | Type: {$item->typat}";
                            }
                            $html .= "</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'analyse':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $montant = number_format($item->montant ?? 0, 0, ',', ' ');

                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>Analyse N° {$item->numbonanal}</strong><br>";
                            $html .= "<small class='text-muted'>Montant: {$montant} FCFA</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'prescription':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $servi = $item->servi == 1 ? '<span class="badge bg-success">Servi</span>' : '<span class="badge bg-warning">En attente</span>';

                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>Prescription - Bon N° {$item->numbon}</strong> {$servi}<br>";
                            $html .= "<small class='text-muted'>Médicament: {$item->pr_code} | Quantité: {$item->qte}</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'examen':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $prix = number_format($item->prix_forfait ?? 0, 0, ',', ' ');

                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>{$item->denomination}</strong><br>";
                            $html .= "<small class='text-muted'>N° {$item->numexam} | Prix forfait: {$prix} FCFA | Cotation: {$item->cot}</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'factureclient':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $montant = number_format($item->montfacture ?? 0, 0, ',', ' ');
                            $regle = $item->regle == 1 ? '<span class="badge bg-success">Réglée</span>' : '<span class="badge bg-danger">Non réglée</span>';

                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>Facture N° {$item->numfacture}</strong> {$regle}<br>";
                            $html .= "<small class='text-muted'>Client: {$item->numcli} | Montant: {$montant} FCFA";
                            if (!empty($item->montant_regle) && $item->montant_regle > 0) {
                                $montant_regle = number_format($item->montant_regle, 0, ',', ' ');
                                $html .= " | Réglé: {$montant_regle} FCFA";
                            }
                            $html .= "</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'dentaire':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $montant = number_format($item->montant ?? 0, 0, ',', ' ');
                            $etat = $item->etatdemande == 'acceptée' ? '<span class="badge bg-success">Acceptée</span>' : ($item->etatdemande == 'refusée' ? '<span class="badge bg-danger">Refusée</span>' : '<span class="badge bg-info">En attente</span>');

                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>Demande Dentaire N° {$item->numdemandedent}</strong> {$etat}<br>";
                            $html .= "<small class='text-muted'>Dentiste: {$item->dentiste} | Montant: {$montant} FCFA | Prestataire: {$item->prestataire}</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'pharmacie_garde':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>{$item->pharmacie}</strong><br>";
                            $html .= "<small class='text-muted'>";
                            $html .= "📅 {$item->date_garde} | ";
                            $html .= "📍 {$item->commune}, {$item->quartier} | ";
                            $html .= "☎️ {$item->numero}";
                            if (!empty($item->medecin)) {
                                $html .= " | Médecin: {$item->medecin}";
                            }
                            $html .= "</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'user':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>{$item->name}</strong><br>";
                            $html .= "<small class='text-muted'>ID: {$item->id} | Email: {$item->email}";
                            if (!empty($item->role_id)) {
                                $html .= " | Rôle: {$item->role_id}";
                            }
                            $html .= "</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'livraisonbon':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>Livraison N° {$item->code}</strong><br>";
                            $html .= "<small class='text-muted'>Date livraison: " . ($item->datelivr ? substr($item->datelivr, 0, 10) : 'N/A') . " | Commande: {$item->codecmde}</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'rejet_bon_pharma':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>Rejet du Bon N° {$item->numbon}</strong><br>";
                            $html .= "<small class='text-muted'>❌ Motif: {$item->motif}";
                            if (!empty($item->codeaff)) {
                                $html .= " | Affection: {$item->codeaff}";
                            }
                            $html .= "</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'encaissement':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $montant = number_format($item->mtpreleve ?? 0, 0, ',', ' ');
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>💰 Encaissement N° {$item->numencais}</strong><br>";
                            $html .= "<small>Montant: {$montant} FCFA | Opération: {$item->codop}<br>";
                            if (!empty($item->datexe)) {
                                $html .= "Date: " . date('d/m/Y', strtotime($item->datexe)) . "</small>";
                            }
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'convention':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>📋 Convention - Prestataire {$item->codpresta}</strong><br>";
                            $html .= "<small class='text-muted'>Code: {$item->codcomp}</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'commission':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $combrut = number_format($item->combrut ?? 0, 0, ',', ' ');
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>💳 Commission N° {$item->numcommi}</strong><br>";
                            $html .= "<small>Commission brute: {$combrut} FCFA<br>";
                            if (!empty($item->datpaie)) {
                                $html .= "Payée le: " . date('d/m/Y', strtotime($item->datpaie)) . "</small>";
                            }
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'casier':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>🏪 Casier/Caisse: {$item->nomcasier}</strong><br>";
                            $html .= "<small class='text-muted'>N° Casier: {$item->numcasier} | Gestionnaire: {$item->numsal}</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'branche':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $taux = number_format($item->tauxbranche ?? 0, 2);
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>🏢 Branche: {$item->libranche}</strong><br>";
                            $html .= "<small class='text-muted'>Code: {$item->codbranche} | Taux: {$taux}%</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'comptes':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>📊 Compte: {$item->libcpt}</strong><br>";
                            $html .= "<small class='text-muted'>N° Compte: {$item->numcpt} | Mvt: {$item->codemvt}</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'typgarantie':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>🛡️ Type Garantie: {$item->libtypgar}</strong><br>";
                            $html .= "<small class='text-muted'>Code: {$item->codtypgar}</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'typfacture':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>📄 Type Facture: {$item->libfact}</strong><br>";
                            $html .= "<small class='text-muted'>Type: {$item->typfact}</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'banque':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>🏦 {$item->libbanq}</strong><br>";
                            $html .= "<small class='text-muted'>Code: {$item->codbanq} | Raison: {$item->raisocial}<br>";
                            if (!empty($item->tel)) {
                                $html .= "Tél: {$item->tel} | ";
                            }
                            if (!empty($item->email)) {
                                $html .= "Email: {$item->email}</small>";
                            }
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    case 'mouvements':
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $html .= "<li class='mb-2'>";
                            $html .= "<strong>↔️ Mouvement: {$item->libemvt}</strong><br>";
                            $html .= "<small class='text-muted'>Code: {$item->codemvt}</small>";
                            $html .= "</li>";
                        }
                        $html .= "</ul>";
                        break;

                    default:
                        $html .= "<ul class='list-unstyled'>";
                        foreach ($data as $item) {
                            $html .= "<li class='mb-2'>• " . json_encode($item) . "</li>";
                        }
                        $html .= "</ul>";
                        break;
                }

                $html .= "</div>";
            }
        }

        return $html;
    }

    /**
     * Formate une réponse de liste
     */
    private function formatListResponse($results, $question)
    {
        return $this->formatSearchResponse($results, $question, []);
    }

    /**
     * Formate une réponse de calcul
     */
    private function formatCalculateResponse($results, $question)
    {
        $html = '';

        foreach ($results as $table => $result) {
            if ($table === 'bon' && is_array($result)) {
                $html .= "<div class='mb-3'>";
                $html .= "<h5 class='text-info'><i class='ti ti-report-money me-2'></i>Statistiques financières - Bons</h5>";

                $html .= "<div class='row'>";
                $html .= "<div class='col-md-6'>";
                $html .= "<p><strong>Nombre de bons:</strong> " . number_format($result['nombre_bons'], 0, ',', ' ') . "</p>";
                $html .= "<p><strong>Somme totale:</strong> " . number_format($result['somme_totale'], 0, ',', ' ') . " FCFA</p>";
                $html .= "</div>";
                $html .= "<div class='col-md-6'>";
                $html .= "<p><strong>Part SOGEMAD:</strong> " . number_format($result['part_sogemad'], 0, ',', ' ') . " FCFA</p>";
                $html .= "<p><strong>Part assurés:</strong> " . number_format($result['part_assure'], 0, ',', ' ') . " FCFA</p>";
                $html .= "</div>";
                $html .= "</div>";

                if ($result['nombre_bons'] > 0) {
                    $html .= "<p class='mt-2'><strong>Montant moyen par bon:</strong> " . number_format($result['moyenne'], 0, ',', ' ') . " FCFA</p>";

                    // Calculer les pourcentages
                    $pctSogemad = ($result['part_sogemad'] / $result['somme_totale']) * 100;
                    $pctAssure = ($result['part_assure'] / $result['somme_totale']) * 100;

                    $html .= "<div class='mt-2'>";
                    $html .= "<small class='text-muted'>";
                    $html .= "Répartition: " . number_format($pctSogemad, 1) . "% SOGEMAD | ";
                    $html .= number_format($pctAssure, 1) . "% Assurés";
                    $html .= "</small>";
                    $html .= "</div>";
                }

                $html .= "</div>";
            }

            if ($table === 'reglement' && is_array($result)) {
                $html .= "<div class='mb-3'>";
                $html .= "<h5 class='text-success'><i class='ti ti-credit-card me-2'></i>Statistiques - Règlements</h5>";

                $html .= "<p><strong>Nombre de règlements:</strong> " . number_format($result['nombre_reglements'], 0, ',', ' ') . "</p>";
                $html .= "<p><strong>Montant total:</strong> " . number_format($result['total_reglements'], 0, ',', ' ') . " FCFA</p>";

                if ($result['nombre_reglements'] > 0) {
                    $html .= "<p><strong>Montant moyen:</strong> " . number_format($result['moyenne'], 0, ',', ' ') . " FCFA</p>";
                }

                $html .= "</div>";
            }
        }

        return $html;
    }

    /**
     * Formate une réponse générale
     */
    private function formatGeneralResponse($results, $question)
    {
        return $this->formatSearchResponse($results, $question, []);
    }

    /**
     * Formate une réponse d'aide
     */
    private function formatHelpResponse()
    {
        return '<div class="ai-response">
            <h5 class="text-primary"><i class="ti ti-sparkles me-2"></i>Assistant IA SOGEMAD - Guide d\'utilisation</h5>

            <div class="mt-3">
                <h6 class="text-success"><i class="ti ti-calculator me-1"></i> Comptage & Statistiques</h6>
                <ul class="small">
                    <li>"Combien d\'adhérents actifs ?"</li>
                    <li>"Nombre de bons ce mois"</li>
                    <li>"Total de pharmacies actives"</li>
                    <li>"Montant total des bons aujourd\'hui"</li>
                </ul>
            </div>

            <div class="mt-2">
                <h6 class="text-info"><i class="ti ti-search me-1"></i> Recherche</h6>
                <ul class="small">
                    <li>"Trouve l\'adhérent 12345"</li>
                    <li>"Cherche la pharmacie Sainte Marie"</li>
                    <li>"Bon numéro 000123P"</li>
                    <li>"Médecin Kouassi"</li>
                </ul>
            </div>

            <div class="mt-2">
                <h6 class="text-warning"><i class="ti ti-list me-1"></i> Listes</h6>
                <ul class="small">
                    <li>"Liste des prestataires actifs"</li>
                    <li>"Montre les derniers bons"</li>
                    <li>"Médecins actifs"</li>
                </ul>
            </div>

            <div class="mt-3 p-2 bg-light rounded">
                <small class="text-muted">
                    <strong>💡 Astuce:</strong> Je peux rechercher dans les adhérents, bons, prestataires, médecins,
                    règlements, polices, clients, produits et garanties. Posez vos questions en langage naturel !
                </small>
            </div>
        </div>';
    }

    /**
     * Informations sur les plafonds pharmacie
     */
    private function getPlafondInfo($question)
    {
        try {
            $plafonds = $this->all_model->compte_plafond_pharm_att();

            if (count($plafonds) > 0) {
                $nombre = $plafonds[0]->nbre;

                // Récupérer quelques détails via seuils_pharmacie et adherent
                $details = DB::table('seuils_pharmacie')
                    ->join('adherent', 'seuils_pharmacie.matricule', '=', 'adherent.matricule')
                    ->select('adherent.nom as nom_fam', 'adherent.prenoms', 'adherent.nomassure', 'seuils_pharmacie.montant_conso', 'seuils_pharmacie.ancien_plafond_mensuel')
                    ->limit(5)
                    ->get();

                $response = "💊 <strong>Plafonds Pharmacie Atteints</strong><br><br>";
                $response .= "📊 <strong>{$nombre} assuré(s)</strong> ont atteint ou dépassé leur plafond pharmacie.<br><br>";

                if (count($details) > 0) {
                    $response .= "🔍 <strong>Derniers cas détectés :</strong><br>";
                    foreach ($details as $detail) {
                        $nom_complet = trim($detail->nom_fam . ' ' . $detail->prenoms . ' ' . $detail->nomassure);
                        $response .= "• <strong>{$nom_complet}</strong> - Plafond: " . number_format($detail->ancien_plafond_mensuel ?? 0, 0, ',', ' ') . " FCFA / Consommé: " . number_format($detail->montant_conso ?? 0, 0, ',', ' ') . " FCFA<br>";
                    }
                } else {
                    $response .= "✅ Aucun détail disponible pour le moment.";
                }

                $response .= "<br>💡 <em>Astuce: Cliquez sur le bouton rouge dans la navbar pour voir tous les détails.</em>";
            } else {
                $response = "✅ <strong>Aucun plafond atteint</strong><br><br>Tous les assurés sont dans les limites de leur plafond pharmacie.";
            }

            return $response;
        } catch (\Exception $e) {
            return "❌ Erreur lors de la récupération des plafonds: " . $e->getMessage();
        }
    }

    /**
     * Statistiques générales
     */
    private function getStatistiques($question)
    {
        try {
            $stats = [];

            // Nombre total d'assurés
            if ($this->contains($question, ['assuré', 'bénéficiaire', 'adhérent'])) {
                $totalAssures = DB::table('adherent')->whereNull('datret')->count();
                $stats[] = "👥 <strong>{$totalAssures}</strong> assurés actifs";
            }

            // Nombre de bons
            if ($this->contains($question, ['bon', 'pec', 'prestation'])) {
                $totalBons = DB::table('bon')->count();
                $bonsAujourdhui = DB::table('bon')
                    ->whereDate('datebon', today())
                    ->count();
                $stats[] = "📋 <strong>{$totalBons}</strong> bons au total";
                $stats[] = "📅 <strong>{$bonsAujourdhui}</strong> bons créés aujourd'hui";
            }

            // Prestataires
            if ($this->contains($question, ['prestataire', 'médecin', 'pharmacie'])) {
                $totalPresta = DB::table('presta')->where('actif', 1)->count();
                $stats[] = "🏥 <strong>{$totalPresta}</strong> prestataires actifs";
            }

            // Si aucune stat spécifique, donner un aperçu général
            if (empty($stats)) {
                $totalAssures = DB::table('adherent')->whereNull('datret')->count();
                $totalBons = DB::table('bon')->count();
                $totalPresta = DB::table('presta')->where('actif', 1)->count();

                $bonsAujourdhui = DB::table('bon')
                    ->whereDate('datebon', today())
                    ->count();

                $bonsMoisCi = DB::table('bon')
                    ->whereMonth('datebon', now()->month)
                    ->whereYear('datebon', now()->year)
                    ->count();

                return "📊 <strong>Statistiques Générales SOGEMAD</strong><br><br>" .
                       "👥 <strong>{$totalAssures}</strong> assurés actifs<br>" .
                       "📋 <strong>{$totalBons}</strong> bons au total<br>" .
                       "📅 <strong>{$bonsAujourdhui}</strong> bons aujourd'hui<br>" .
                       "📆 <strong>{$bonsMoisCi}</strong> bons ce mois-ci<br>" .
                       "🏥 <strong>{$totalPresta}</strong> prestataires actifs<br><br>" .
                       "💡 <em>Posez des questions plus spécifiques pour plus de détails!</em>";
            }

            return "📊 <strong>Statistiques</strong><br><br>" . implode("<br>", $stats);

        } catch (\Exception $e) {
            return "❌ Erreur lors de la récupération des statistiques: " . $e->getMessage();
        }
    }

    /**
     * Informations sur les assurés
     */
    private function getAssureInfo($question)
    {
        try {
            // Rechercher des numéros dans la question
            preg_match('/\d{3,}/', $question, $matches);

            if (!empty($matches)) {
                $numero = $matches[0];

                // Rechercher l'assuré par numéro (matricule)
                $assure = DB::table('adherent')
                    ->where('matricule', 'like', "%{$numero}%")
                    ->orWhere('numfam', 'like', "%{$numero}%")
                    ->first();

                if ($assure) {
                    $nom_complet = trim(($assure->nom ?? '') . ' ' . ($assure->prenoms ?? '') . ' ' . ($assure->nomassure ?? ''));
                    $statut = is_null($assure->datret) ? 'Actif' : 'Inactif (Retiré le ' . date('d/m/Y', strtotime($assure->datret)) . ')';
                    return "👤 <strong>Informations Assuré</strong><br><br>" .
                           "📛 <strong>Nom:</strong> {$nom_complet}<br>" .
                           "🆔 <strong>Matricule:</strong> {$assure->matricule}<br>" .
                           "🆔 <strong>N° Famille:</strong> {$assure->numfam}<br>" .
                           "💊 <strong>Produit:</strong> " . ($assure->libprod ?? 'N/A') . "<br>" .
                           "✅ <strong>Statut:</strong> " . $statut;
                } else {
                    return "🔍 Aucun assuré trouvé avec le numéro <strong>{$numero}</strong>.";
                }
            } else {
                // Statistiques générales sur les assurés
                $totalAssures = DB::table('adherent')->whereNull('datret')->count();
                $assuresInactifs = DB::table('adherent')->whereNotNull('datret')->count();

                return "👥 <strong>Informations Assurés</strong><br><br>" .
                       "✅ <strong>{$totalAssures}</strong> assurés actifs<br>" .
                       "❌ <strong>{$assuresInactifs}</strong> assurés inactifs<br><br>" .
                       "💡 <em>Précisez un numéro de famille ou d'assuré pour plus de détails.</em>";
            }

        } catch (\Exception $e) {
            return "❌ Erreur: " . $e->getMessage();
        }
    }

    /**
     * Informations sur les bons
     */
    private function getBonInfo($question)
    {
        try {
            // Si recherche d'un numéro de bon spécifique
            preg_match('/\d+/', $question, $matches);

            if ($this->contains($question, ['valider', 'validation', 'comment'])) {
                return "✅ <strong>Validation d'une Prise en Charge</strong><br><br>" .
                       "📋 <strong>Étapes:</strong><br>" .
                       "1️⃣ Vérifiez l'identité de l'assuré<br>" .
                       "2️⃣ Contrôlez les plafonds disponibles<br>" .
                       "3️⃣ Validez les informations du prestataire<br>" .
                       "4️⃣ Enregistrez le bon dans le système<br>" .
                       "5️⃣ Générez le document de prise en charge<br><br>" .
                       "💡 <em>Le système enregistre automatiquement toutes les validations.</em>";
            }

            // Statistiques sur les bons
            $totalBons = DB::table('bon')->count();
            $bonsAujourdhui = DB::table('bon')->whereDate('datebon', today())->count();
            $bonsSemaine = DB::table('bon')
                ->whereBetween('datebon', [now()->startOfWeek(), now()->endOfWeek()])
                ->count();

            return "📋 <strong>Statistiques Bons de Prise en Charge</strong><br><br>" .
                   "📊 <strong>{$totalBons}</strong> bons au total<br>" .
                   "📅 <strong>{$bonsAujourdhui}</strong> bons aujourd'hui<br>" .
                   "📆 <strong>{$bonsSemaine}</strong> bons cette semaine<br><br>" .
                   "💡 <em>Utilisez le menu Gestion des Bons pour plus de détails.</em>";

        } catch (\Exception $e) {
            return "❌ Erreur: " . $e->getMessage();
        }
    }

    /**
     * Informations sur les prestataires
     */
    private function getPrestataireInfo($question)
    {
        try {
            $totalPresta = DB::table('presta')->where('actif', 1)->count();

            // Par type
            $types = [];
            if ($this->contains($question, ['pharmacie'])) {
                $count = DB::table('presta')
                    ->where('actif', 1)
                    ->where('nompresta', 'like', '%pharmacie%')
                    ->count();
                $types[] = "💊 <strong>{$count}</strong> pharmacies";
            }

            if ($this->contains($question, ['médecin', 'medecin', 'docteur'])) {
                $count = DB::table('medecin')->count();
                $types[] = "👨‍⚕️ <strong>{$count}</strong> médecins";
            }

            if ($this->contains($question, ['clinique', 'hôpital', 'hopital'])) {
                $count = DB::table('presta')
                    ->where('actif', 1)
                    ->where(function($q) {
                        $q->where('nompresta', 'like', '%clinique%')
                          ->orWhere('nompresta', 'like', '%hôpital%')
                          ->orWhere('nompresta', 'like', '%hopital%');
                    })
                    ->count();
                $types[] = "🏥 <strong>{$count}</strong> cliniques/hôpitaux";
            }

            if (empty($types)) {
                return "🏥 <strong>Prestataires</strong><br><br>" .
                       "✅ <strong>{$totalPresta}</strong> prestataires actifs dans le réseau<br><br>" .
                       "💡 <em>Précisez le type: pharmacie, médecin, clinique...</em>";
            }

            return "🏥 <strong>Réseau de Prestataires</strong><br><br>" . implode("<br>", $types);

        } catch (\Exception $e) {
            return "❌ Erreur: " . $e->getMessage();
        }
    }

    /**
     * Informations sur les règlements
     */
    private function getReglementInfo($question)
    {
        try {
            $totalReglements = DB::table('reglement')->count();

            return "💳 <strong>Gestion des Règlements</strong><br><br>" .
                   "📊 <strong>{$totalReglements}</strong> règlements enregistrés<br><br>" .
                   "📋 <strong>Types de règlement:</strong><br>" .
                   "• Chèques<br>" .
                   "• Virements<br>" .
                   "• Espèces<br><br>" .
                   "💡 <em>Accédez au module Règlements pour plus de détails.</em>";

        } catch (\Exception $e) {
            return "❌ Erreur: " . $e->getMessage();
        }
    }

    /**
     * Message de bienvenue
     */
    private function getWelcomeMessage()
    {
        return "👋 <strong>Bonjour !</strong><br><br>" .
               "Je suis votre assistant IA SOGEMAD. Je peux vous aider avec:<br><br>" .
               "💊 <strong>Plafonds pharmacie</strong> - Statistiques et alertes<br>" .
               "👥 <strong>Assurés</strong> - Recherche et informations<br>" .
               "📋 <strong>Bons</strong> - Gestion et validation<br>" .
               "📊 <strong>Statistiques</strong> - Analyses et rapports<br>" .
               "🏥 <strong>Prestataires</strong> - Réseau et informations<br><br>" .
               "💡 <em>Posez-moi vos questions en langage naturel!</em>";
    }

    /**
     * Recherche intelligente générale
     */
    private function smartSearch($question)
    {
        try {
            // Rechercher dans plusieurs tables
            $results = [];

            // Recherche dans assurés
            $assures = DB::table('adherent')
                ->where(function($query) use ($question) {
                    $query->where('nom', 'like', "%{$question}%")
                          ->orWhere('prenoms', 'like', "%{$question}%")
                          ->orWhere('nomassure', 'like', "%{$question}%")
                          ->orWhere('matricule', 'like', "%{$question}%");
                })
                ->limit(3)
                ->get();

            if (count($assures) > 0) {
                $results[] = "👥 <strong>Assurés trouvés:</strong>";
                foreach ($assures as $assure) {
                    $nom_complet = trim(($assure->nom ?? '') . ' ' . ($assure->prenoms ?? '') . ' ' . ($assure->nomassure ?? ''));
                    $results[] = "• {$nom_complet} (Mat. {$assure->matricule})";
                }
            }

            // Recherche dans prestataires
            $prestataires = DB::table('presta')
                ->where('nompresta', 'like', "%{$question}%")
                ->limit(3)
                ->get();

            if (count($prestataires) > 0) {
                $results[] = "<br>🏥 <strong>Prestataires trouvés:</strong>";
                foreach ($prestataires as $presta) {
                    $results[] = "• {$presta->nompresta}";
                }
            }

            if (empty($results)) {
                return "🔍 <strong>Aucun résultat trouvé</strong><br><br>" .
                       "Essayez de reformuler votre question ou utilisez des mots-clés comme:<br>" .
                       "• Plafond pharmacie<br>" .
                       "• Statistiques<br>" .
                       "• Nombre d'assurés<br>" .
                       "• Validation bon<br>";
            }

            return implode("<br>", $results);

        } catch (\Exception $e) {
            return "❌ Erreur lors de la recherche: " . $e->getMessage();
        }
    }

    /**
     * Vérifie si la question contient un des mots-clés
     */
    private function contains($text, $keywords)
    {
        foreach ($keywords as $keyword) {
            if (strpos($text, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }
}
