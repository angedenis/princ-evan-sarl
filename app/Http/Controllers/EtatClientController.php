<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\All_model;
use App\Services\ChartImageService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class EtatClientController extends Controller
{
    protected $all_model;
    protected $chartImageService;

    public function __construct(All_model $all_model, ChartImageService $chartImageService)
    {
        $this->all_model = $all_model;
        $this->chartImageService = $chartImageService;
    }

    /**
     * Consommation par famille, par adhérent et par acte (garantie) sur une période
     * Retourne: numfam, matricule, nom/prénom, libfiliation, libprod, codgaran, libgaran,
     *           nombre_consommations, montant_total_membre, montant_total_famille
     */
    public function consommationsParFamilleAdherentActe(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:client,numcli',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        $clientId = (int) $validated['client_id'];
        $dateDebut = $validated['date_debut'];
        $dateFin = $validated['date_fin'];

        @set_time_limit(120);

        // Totaux famille (actes)
        $sqlTotalActes = "SELECT numfam, SUM(montant) AS montant
                          FROM (
                              SELECT a.numfam, SUM(b.partsog) AS montant
                              FROM bon b
                              INNER JOIN adherent a ON a.matricule = b.matricule
                              INNER JOIN police pol ON a.polrempl = pol.polrempl
                              WHERE pol.numcli = ?
                              AND b.annule <> 1
                              AND DATE(b.datebon) BETWEEN ? AND ?
                              GROUP BY a.numfam

                              UNION ALL

                              SELECT a.numfam, SUM(ba.part_sogemad) AS montant
                              FROM bondanalyse ba
                              INNER JOIN adherent a ON a.matricule = ba.matricule
                              INNER JOIN police pol ON a.polrempl = pol.polrempl
                              WHERE pol.numcli = ?
                              AND DATE(ba.datebon) BETWEEN ? AND ?
                              GROUP BY a.numfam

                              UNION ALL

                              SELECT a.numfam, SUM(pc.montremb) AS montant
                              FROM prischar pc
                              INNER JOIN adherent a ON a.matricule = pc.matricule
                              INNER JOIN police pol ON a.polrempl = pol.polrempl
                              WHERE pol.numcli = ?
                              AND DATE(pc.datepch) BETWEEN ? AND ?
                              GROUP BY a.numfam
                          ) AS totaux
                          GROUP BY numfam";

        // Totaux famille (pharmacie)
        $sqlTotalPharma = "SELECT a.numfam, SUM(ms.partsogemad) AS montant
                           FROM adherent a
                           INNER JOIN police pol ON a.polrempl = pol.polrempl
                           INNER JOIN medicservis ms ON ms.matricule = a.matricule
                           WHERE pol.numcli = ?
                           AND a.datret IS NULL
                           AND a.carte >= 0
                           AND ms.dateservi BETWEEN ? AND ?
                           GROUP BY a.numfam";

        $actes = DB::select($sqlTotalActes, [
            $clientId,      // client_id_bon
            $dateDebut,     // date_debut_bon
            $dateFin,       // date_fin_bon
            $clientId,      // client_id_ba
            $dateDebut,     // date_debut_ba
            $dateFin,       // date_fin_ba
            $clientId,      // client_id_pc
            $dateDebut,     // date_debut_pc
            $dateFin,       // date_fin_pc
        ]);
        $pharma = DB::select($sqlTotalPharma, [
            $clientId,
            $dateDebut,
            $dateFin,
        ]);

        // Fusion des totaux par famille
        $numfamToTotal = [];
        foreach ($actes as $r) { $numfamToTotal[$r->numfam] = ($numfamToTotal[$r->numfam] ?? 0) + (float)($r->montant ?? 0); }
        foreach ($pharma as $r) { $numfamToTotal[$r->numfam] = ($numfamToTotal[$r->numfam] ?? 0) + (float)($r->montant ?? 0); }

        // Adhérents principaux
        $principaux = DB::select(
            "SELECT a.numfam, a.matricule, a.nomassure
             FROM adherent a
             INNER JOIN police pol ON a.polrempl = pol.polrempl
             WHERE pol.numcli = :client_id
             AND a.codefiliation = '1'",
            ['client_id' => $clientId]
        );
        $numfamToPrincipal = [];
        foreach ($principaux as $p) { $numfamToPrincipal[$p->numfam] = $p; }

        // Construire la réponse (une ligne par famille)
        $data = [];
        foreach ($numfamToTotal as $numfam => $montant) {
            if (isset($numfamToPrincipal[$numfam])) {
                $p = $numfamToPrincipal[$numfam];
                $data[] = [
                    'numfam' => $numfam,
                    'matricule' => $p->matricule,
                    'nomassure' => $p->nomassure,

                    'montant_total_famille' => round($montant, 2),
                ];
            }
        }

        // Trier par montant total famille décroissant, puis par numfam
        usort($data, function(array $a, array $b){
            $ma = (float)($a['montant_total_famille'] ?? 0);
            $mb = (float)($b['montant_total_famille'] ?? 0);
            if ($mb <=> $ma) {
                return $mb <=> $ma; // décroissant
            }
            return ($a['numfam'] <=> $b['numfam']);
        });

        return response()->json(['success' => true, 'data' => $data]);
    }

    /**
     * Consommations par famille (actes) - retourne les consommations d'une famille donnée par adhérent
     * Retourne: matricule, nomassure, montant_total
     */
    public function consommationsParFamilleActe(Request $request)
    {
        $validated = $request->validate([
            'numfam' => 'required|exists:adherent,numfam',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        $numfam = (int) $validated['numfam'];
        $dateDebut = $validated['date_debut'];
        $dateFin = $validated['date_fin'];

        @set_time_limit(120);

        // Consommations (actes) par adhérent dans la famille (hors pharmacie)
        $sqlActes = "SELECT t.matricule, t.nomassure, SUM(t.montant) AS montant
                     FROM (
                        -- Actes cliniques
                        SELECT a.matricule, a.nomassure, SUM(b.partsog) AS montant
                        FROM bon b
                        INNER JOIN adherent a ON a.matricule = b.matricule
                        WHERE a.numfam = ?
                        AND a.datret IS NULL
                        AND a.carte >= 0
                        AND b.annule <> 1
                        AND DATE(b.datebon) BETWEEN ? AND ?
                        GROUP BY a.matricule, a.nomassure

                        UNION ALL

                        -- Analyses / examens
                        SELECT a.matricule, a.nomassure, SUM(ba.part_sogemad) AS montant
                        FROM bondanalyse ba
                        INNER JOIN adherent a ON a.matricule = ba.matricule
                        WHERE a.numfam = ?
                        AND a.datret IS NULL
                        AND a.carte >= 0
                        AND DATE(ba.datebon) BETWEEN ? AND ?
                        GROUP BY a.matricule, a.nomassure

                        UNION ALL

                        -- Hospitalisation / prestations diverses
                        SELECT a.matricule, a.nomassure, SUM(pc.montremb) AS montant
                        FROM prischar pc
                        INNER JOIN adherent a ON a.matricule = pc.matricule
                        WHERE a.numfam = ?
                        AND a.datret IS NULL
                        AND a.carte >= 0
                        AND DATE(pc.datepch) BETWEEN ? AND ?
                        GROUP BY a.matricule, a.nomassure
                     ) AS t
                     GROUP BY t.matricule, t.nomassure";

        // Pharmacie par adhérent
        $sqlPharma = "SELECT a.matricule, a.nomassure, SUM(ms.partsogemad) AS montant
                      FROM adherent a
                      INNER JOIN medicservis ms ON ms.matricule = a.matricule
                      WHERE a.numfam = ?
                      AND a.datret IS NULL
                      AND a.carte >= 0
                      AND ms.dateservi BETWEEN ? AND ?
                      GROUP BY a.matricule, a.nomassure";

        $actes = DB::select($sqlActes, [
            $numfam,
            $dateDebut,
            $dateFin,
            $numfam,
            $dateDebut,
            $dateFin,
            $numfam,
            $dateDebut,
            $dateFin,
        ]);

        $pharma = DB::select($sqlPharma, [
            $numfam,
            $dateDebut,
            $dateFin,
        ]);

        // Fusion des totaux par adhérent
        $matriculeToTotal = [];
        $matriculeToName = [];

        foreach ($actes as $r) {
            if (!isset($matriculeToTotal[$r->matricule])) {
                $matriculeToTotal[$r->matricule] = 0;
                $matriculeToName[$r->matricule] = [
                    'nomassure' => $r->nomassure ?? ''

                ];
            }
            $matriculeToTotal[$r->matricule] += (float)($r->montant ?? 0);
        }

        foreach ($pharma as $r) {
            if (!isset($matriculeToTotal[$r->matricule])) {
                $matriculeToTotal[$r->matricule] = 0;
                $matriculeToName[$r->matricule] = [
                    'nomassure' => $r->nomassure ?? ''

                ];
            }
            $matriculeToTotal[$r->matricule] += (float)($r->montant ?? 0);
        }

        // Construire la réponse (une ligne par adhérent)
        $data = [];
        foreach ($matriculeToTotal as $matricule => $montant) {
            $name = $matriculeToName[$matricule];
            $data[] = [
                'matricule' => $matricule,
                'nomassure' => $name['nomassure'],

                'montant_total' => round($montant, 2),
            ];
        }

        // Trier par montant décroissant, puis par matricule
        usort($data, function(array $a, array $b){
            $ma = (float)($a['montant_total'] ?? 0);
            $mb = (float)($b['montant_total'] ?? 0);
            if ($mb != $ma) {
                return $mb <=> $ma; // décroissant
            }
            return ($a['matricule'] <=> $b['matricule']);
        });

        return response()->json(['success' => true, 'data' => $data]);
    }

    /**
     * Consommations quotidiennes (temps réel) par famille et par acte
     * Agrège depuis bon (cliniques), bondanalyse (analyses), medicservis (pharmacie)
     * Filtre: client_id, date_jour (YYYY-MM-DD)
     */
    public function consommationsQuotidiennesParFamilleActe(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:client,numcli',
            'date_jour' => 'nullable|date',
        ]);

        $clientId = (int) $validated['client_id'];
        $dateJour = $validated['date_jour'] ?? date('Y-m-d');

        @set_time_limit(60);

        // bon (cliniques, consultations, etc.)
        $sqlBon = "SELECT a.numfam, a.matricule, a.nomassure, a.prenoms, f.libfiliation, p.libprod,
                           g.codgaran, g.libgaran,
                           COUNT(b.numbon) as nombre_consommations,
                           SUM(b.partsog) as montant_total
                    FROM bon b
                    INNER JOIN adherent a ON a.matricule = b.matricule
                    INNER JOIN police pol ON a.polrempl = pol.polrempl
                    INNER JOIN produit p ON a.codprod = p.codprod
                    INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                    INNER JOIN garantie g ON g.codgaran = b.codgaran
                    WHERE pol.numcli = :client_id
                    AND LEFT(b.datebon,10) = :date_jour
                    AND b.annule != 1
                    GROUP BY a.numfam, a.matricule, a.nomassure, a.prenoms, f.libfiliation, p.libprod, g.codgaran, g.libgaran";

        // bondanalyse (analyses)
        $sqlAnalyse = "SELECT a.numfam, a.matricule, a.nomassure, a.prenoms, f.libfiliation, p.libprod,
                              'FREXAM' AS codgaran, 'Examens' AS libgaran,
                              COUNT(ba.numbonanal) as nombre_consommations,
                              SUM(ba.part_sogemad) as montant_total
                       FROM bondanalyse ba
                       INNER JOIN adherent a ON a.matricule = ba.matricule
                       INNER JOIN police pol ON a.polrempl = pol.polrempl
                       INNER JOIN produit p ON a.codprod = p.codprod
                       INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                       WHERE pol.numcli = :client_id
                       AND LEFT(ba.datebon,10) = :date_jour
                       AND ba.annule != 1
                       GROUP BY a.numfam, a.matricule, a.nomassure, a.prenoms, f.libfiliation, p.libprod";

        // medicservis (pharmacie)
        $sqlPharmacie = "SELECT a.numfam, a.matricule, a.nomassure, a.prenoms, f.libfiliation, p.libprod,
                                'PHARM' AS codgaran, 'Pharmacie' AS libgaran,
                                COUNT(ms.numbon) as nombre_consommations,
                                SUM(ms.partsogemad) as montant_total
                         FROM medicservis ms
                         INNER JOIN adherent a ON a.matricule = ms.matricule
                         INNER JOIN police pol ON a.polrempl = pol.polrempl
                         INNER JOIN produit p ON a.codprod = p.codprod
                         INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                         WHERE pol.numcli = :client_id
                         AND LEFT(ms.dateservi,10) = :date_jour
                         GROUP BY a.numfam, a.matricule, a.nomassure, a.prenoms, f.libfiliation, p.libprod";

        $params = ['client_id' => $clientId, 'date_jour' => $dateJour];
        $rowsBon = DB::select($sqlBon, $params);
        $rowsAnalyse = DB::select($sqlAnalyse, $params);
        $rowsPharma = DB::select($sqlPharmacie, $params);

        // Fusion et agrégation au même grain (famille, matricule, garantie)
        $map = [];
        $adder = function($r) use (&$map){
            $key = implode('|', [
                $r->numfam,
                $r->matricule,
                $r->codgaran,
            ]);
            if(!isset($map[$key])){
                $map[$key] = [
                    'numfam' => $r->numfam,
                    'matricule' => $r->matricule,
                    'nomassure' => $r->nomassure ?? null,
                    'prenoms' => $r->prenoms ?? null,
                    'libfiliation' => $r->libfiliation ?? null,
                    'libprod' => $r->libprod ?? null,
                    'codgaran' => $r->codgaran,
                    'libgaran' => $r->libgaran ?? null,
                    'nombre_consommations' => 0,
                    'montant_total' => 0.0,
                ];
            }
            $map[$key]['nombre_consommations'] += (int)($r->nombre_consommations ?? 0);
            $map[$key]['montant_total'] += (float)($r->montant_total ?? 0);
        };

        foreach ($rowsBon as $r) { $adder($r); }
        foreach ($rowsAnalyse as $r) { $adder($r); }
        foreach ($rowsPharma as $r) { $adder($r); }

        // Convertir en tableau et ajouter total famille pour la ligne de synthèse côté front
        $data = array_values($map);

        return response()->json([
            'success' => true,
            'date_jour' => $dateJour,
            'data' => $data,
        ]);
    }

    /**
     * Affiche le formulaire de sélection du client
     */
    public function index()
    {
        $clients = $this->all_model->get_table('client');
        return view('etat_client.index', compact('clients'));
    }

    /**
     * Génère le rapport d'état client
     */
    public function genererRapport(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:client,numcli',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        $client_id = $request->client_id;
        $date_debut = $request->date_debut;
        $date_fin = $request->date_fin;

        // Récupérer les informations du client
        $client = $this->all_model->get_fullrow('client', 'numcli', $client_id);

        // Éviter les timeouts lors de la génération complète
        @set_time_limit(120);

        // Récupérer toutes les données pour le rapport (périmètre complet)
        $donnees = $this->recupererDonneesRapport($client_id, $date_debut, $date_fin, [ 'preview' => false ]);

        // Générer le PDF
        $pdf = PDF::loadView('etat_client.rapport', compact('client', 'donnees', 'date_debut', 'date_fin'));

        return $pdf->download('etat_client_' . $client->nomcli . '_' . $date_debut . '_' . $date_fin . '.pdf');
    }

    /**
     * Récupère toutes les données nécessaires pour le rapport
     */
    private function recupererDonneesRapport($client_id, $date_debut, $date_fin, array $options = [])
    {
        $isPreview = (bool)($options['preview'] ?? false);
        $limitRows = (int)($options['limit_rows'] ?? 100);
        $previewMonths = (int)($options['preview_months'] ?? 3);

        // Réduire la fenêtre de dates en mode aperçu pour limiter le volume scanné
        $effectiveDateDebut = $date_debut;
        $effectiveDateFin = $date_fin;
        if ($isPreview) {
            $ddb = Carbon::parse($date_debut);
            $ddf = Carbon::parse($date_fin);
            $candidate = $ddf->copy()->subMonths($previewMonths);
            if ($candidate->greaterThan($ddb)) {
                $ddb = $candidate;
            }
            $effectiveDateDebut = $ddb->format('Y-m-d');
            $effectiveDateFin = $ddf->format('Y-m-d');
        }

        return [
            'beneficiaires_par_filiation_produit' => $this->getBeneficiairesParFiliationProduit($client_id, $isPreview ? $limitRows : null),
            'beneficiaires_ayant_consomme' => $this->getBeneficiairesAyantConsomme($client_id, $effectiveDateDebut, $effectiveDateFin, $isPreview ? $limitRows : null),
            'cumul_factures_recues' => $this->getCumulFacturesRecues($client_id, $effectiveDateDebut, $effectiveDateFin),
            // 'etat_factures_mois_mois' => $this->getEtatFacturesMoisMois($client_id, $effectiveDateDebut, $effectiveDateFin),
            'consommations_par_famille_produit' => $this->getConsommationsParFamilleProduit($client_id, $effectiveDateDebut, $effectiveDateFin, $isPreview ? $limitRows : null),
            'consommations_pharmacie' => $this->getConsommationsPharmacie($client_id, $effectiveDateDebut, $effectiveDateFin, $isPreview ? $limitRows : null),
            'montants_par_assure' => $this->getMontantsParAssure($client_id, $effectiveDateDebut, $effectiveDateFin, $isPreview ? $limitRows : null),
            'pathologies_assures_principaux' => $this->getPathologiesAssuresPrincipaux($client_id, $isPreview ? $limitRows : null),
            'pathologies_beneficiaires' => $this->getPathologiesBeneficiaires($client_id, $isPreview ? $limitRows : null)
        ];
    }

    /**
     * Nombre de bénéficiaires par filiation par produit
     */
    public function getBeneficiairesParFiliationProduit($client_id, $limit = null, $offset = null)
    {
        $sql = "SELECT
                    f.libfiliation,
                    p.libprod,
                    COUNT(a.matricule) as nombre_beneficiaires
                FROM adherent a
                INNER JOIN produit p ON a.codprod = p.codprod
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN client c ON pol.numcli = c.numcli
                WHERE c.numcli = :client_id
                AND a.datret IS NULL
                AND a.carte >= 0
                GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
                ORDER BY f.libfiliation, p.libprod";

        if ($limit !== null) {
            $limit = (int) $limit;
            $sql .= " LIMIT {$limit}";
            if ($offset !== null) {
                $offset = (int) $offset;
                $sql .= " OFFSET {$offset}";
            }
        }

        return DB::select($sql, ['client_id' => $client_id]);
    }

    /**
     * Endpoint JSON: bénéficiaires par filiation par produit, par lots
     */
    public function chunkBeneficiairesParFiliationProduit(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:client,numcli',
            'offset' => 'nullable|integer|min:0',
            'limit' => 'nullable|integer|min:1|max:1000',
        ]);

        $clientId = (int) $validated['client_id'];
        $limit = isset($validated['limit']) ? (int) $validated['limit'] : 100;
        $offset = isset($validated['offset']) ? (int) $validated['offset'] : 0;

        // Éviter le timeout sur des extractions volumineuses
        @set_time_limit(300);

        $rows = $this->getBeneficiairesParFiliationProduit($clientId, $limit, $offset);

        return response()->json([
            'data' => $rows,
            'count' => is_countable($rows) ? count($rows) : 0,
            'limit' => $limit,
            'offset' => $offset,
            'has_more' => (is_countable($rows) ? count($rows) : 0) === $limit,
        ]);
    }
    public function getGarantiesParProduit($client_id)
    {
        $sql = "SELECT
                    p.codprod,
                    p.libprod,
                    t.codtypgar,
                    t.libtypgar,
                    SUM(d.montremb) AS montant_total,
                    (SUM(d.montremb) / NULLIF(tp.total_montant, 0)) * 100 AS pourcentage
                FROM adherent a
                INNER JOIN produit p ON a.codprod = p.codprod
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN client c ON pol.numcli = c.numcli
                INNER JOIN decompt d ON d.matricule = a.matricule
                INNER JOIN garantie g ON g.codgaran = d.codgaran
                INNER JOIN typgarantie t ON t.codtypgar = g.codtypgar
                INNER JOIN (
                    SELECT p2.codprod, SUM(d2.montremb) AS total_montant
                    FROM adherent a2
                    INNER JOIN produit p2 ON a2.codprod = p2.codprod
                    INNER JOIN police pol2 ON a2.polrempl = pol2.polrempl
                    INNER JOIN client c2 ON pol2.numcli = c2.numcli
                    INNER JOIN decompt d2 ON d2.matricule = a2.matricule
                    WHERE c2.numcli = :client_id_sub
                    AND a2.datret IS NULL
                    AND a2.carte >= 0
                    GROUP BY p2.codprod
                ) tp ON tp.codprod = p.codprod
                WHERE c.numcli = :client_id
                AND a.datret IS NULL
                AND a.carte >= 0
                GROUP BY p.codprod, p.libprod, t.codtypgar, t.libtypgar, tp.total_montant
                ORDER BY p.libprod, montant_total DESC";

        // if ($limit !== null) {
        //     $limit = (int)$limit;
        //     $sql .= " LIMIT {$limit}";
        // }

        return DB::select($sql, ['client_id' => $client_id, 'client_id_sub' => $client_id]);
    }

    /**
     * Répartition des garanties par produit pour les prestations de type pharmacie (codtypets = 5)
     */
    public function getGarantiesParProduitPharmacie($client_id, $limit = null)
    {
        $sql = "SELECT
                    p.codprod,
                    p.libprod,
                    t.codtypgar,
                    t.libtypgar,
                    SUM(d.montremb) AS montant_total,
                    (SUM(d.montremb) / NULLIF(tp.total_montant, 0)) * 100 AS pourcentage
                FROM adherent a
                INNER JOIN produit p ON a.codprod = p.codprod
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN client c ON pol.numcli = c.numcli
                INNER JOIN decompt d ON d.matricule = a.matricule
                INNER JOIN recepsin r ON d.numrecep = r.numrecep
                INNER JOIN presta pr ON r.codpresta = pr.codpresta
                INNER JOIN garantie g ON g.codgaran = d.codgaran
                INNER JOIN typgarantie t ON t.codtypgar = g.codtypgar
                INNER JOIN (
                    SELECT p2.codprod, SUM(d2.montremb) AS total_montant
                    FROM adherent a2
                    INNER JOIN produit p2 ON a2.codprod = p2.codprod
                    INNER JOIN police pol2 ON a2.polrempl = pol2.polrempl
                    INNER JOIN client c2 ON pol2.numcli = c2.numcli
                    INNER JOIN decompt d2 ON d2.matricule = a2.matricule
                    INNER JOIN recepsin r2 ON d2.numrecep = r2.numrecep
                    INNER JOIN presta pr2 ON r2.codpresta = pr2.codpresta
                    WHERE c2.numcli = :client_id_sub
                    AND pr2.codtypets = 5
                    AND a2.datret IS NULL
                    AND a2.carte >= 0
                    GROUP BY p2.codprod
                ) tp ON tp.codprod = p.codprod
                WHERE c.numcli = :client_id
                AND pr.codtypets = 5
                AND a.datret IS NULL
                AND a.carte >= 0
                GROUP BY p.codprod, p.libprod, t.codtypgar, t.libtypgar, tp.total_montant
                ORDER BY p.libprod, montant_total DESC";

        if ($limit !== null) {
            $limit = (int)$limit;
            // MySQL doesn't allow binding LIMIT easily; keep string concat controlled
            $sql .= " ";
        }

        return DB::select($sql, ['client_id' => $client_id, 'client_id_sub' => $client_id]);
    }

    /**
     * Nombre de bénéficiaires par filiation par produit ayant consommé (optimisé)
     *
     * Optimisations:
     * - Sous-requête DISTINCT sur matricule pour éviter la cardinalité explosive et le COUNT(DISTINCT)
     * - Filtre par client via police.numcli pour éviter la jointure client inutile
     */
    private function getBeneficiairesAyantConsomme($client_id, $date_debut, $date_fin, $limit = null)
    {
        $sql = "SELECT
                    f.libfiliation,
                    p.libprod,
                    COUNT(a.matricule) AS nombre_beneficiaires
                FROM (
                    SELECT DISTINCT d.matricule
                    FROM decompt d
                    INNER JOIN recepsin r ON r.numrecep = d.numrecep
                    WHERE r.datcrea BETWEEN :date_debut AND :date_fin
                ) cons
                INNER JOIN adherent a ON a.matricule = cons.matricule
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN produit p ON a.codprod = p.codprod
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                WHERE pol.numcli = :client_id
                AND a.datret IS NULL
                AND a.carte >= 0
                GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
                ORDER BY f.libfiliation, p.libprod";

        if ($limit !== null) {
            $limit = (int)$limit;
            $sql .= " LIMIT {$limit}";
        }

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * Statistiques détaillées des bénéficiaires par produit et filiation (optimisé)
     *
     * Calcule:
     * - Nombre de bénéficiaires distincts
     * - Montant total remboursé
     * - Montant total exclu
     *
     * Optimisations:
     * - Sous-requête DISTINCT sur matricule pour éviter la cardinalité explosive
     * - Filtre par client via police.numcli
     * - Agrégation sur les montants après déduplication
     */
    public function getStatistiquesBeneficiaires($client_id, $codprod, $codefiliation, $date_debut, $date_fin)
    {
        $sql = "SELECT
                    COUNT(DISTINCT a.matricule) AS nombre_beneficiaires,
                    SUM(d.montremb) AS montant_rembourse,
                    SUM(d.montexcl) AS montant_exclu
                FROM (
                    SELECT DISTINCT d.matricule
                    FROM decompt d
                    INNER JOIN recepsin r ON r.numrecep = d.numrecep
                    WHERE r.datcrea BETWEEN :date_debut AND :date_fin
                ) cons
                INNER JOIN adherent a ON a.matricule = cons.matricule
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN decompt d ON a.matricule = d.matricule
                INNER JOIN recepsin r ON d.numrecep = r.numrecep
                WHERE pol.numcli = :client_id
                AND a.codprod = :codprod
                AND a.codefiliation = :codefiliation
                AND a.datret IS NULL
                AND a.carte >= 0
                AND r.datcrea BETWEEN :date_debut AND :date_fin";

        return DB::select($sql, [
            'client_id' => $client_id,
            'codprod' => $codprod,
            'codefiliation' => $codefiliation,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * Statistiques globales des bénéficiaires par produit et filiation (optimisé)
     *
     * Version générique qui retourne les statistiques pour tous les produits/filiations
     * d'un client sur une période donnée
     */
    public function getStatistiquesGlobalesBeneficiaires($client_id, $date_debut, $date_fin, $limit = null)
    {
        $sql = "SELECT
                    f.libfiliation,
                    p.libprod,
                    COUNT(DISTINCT a.matricule) AS nombre_beneficiaires,
                    SUM(d.montremb) AS montant_rembourse,
                    SUM(d.montexcl) AS montant_exclu
                FROM (
                    SELECT DISTINCT d.matricule
                    FROM decompt d
                    INNER JOIN recepsin r ON r.numrecep = d.numrecep
                    WHERE r.datcrea BETWEEN :date_debut AND :date_fin
                ) cons
                INNER JOIN adherent a ON a.matricule = cons.matricule
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN produit p ON a.codprod = p.codprod
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN decompt d ON a.matricule = d.matricule
                INNER JOIN recepsin r ON d.numrecep = r.numrecep
                WHERE pol.numcli = :client_id
                AND a.datret IS NULL
                AND a.carte >= 0
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
                ORDER BY f.libfiliation, p.libprod";

        if ($limit !== null) {
            $limit = (int)$limit;
            $sql .= " LIMIT {$limit}";
        }

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * Cumul des factures reçues
     */
    private function getCumulFacturesRecues($client_id, $date_debut, $date_fin)
    {
        $sql = "SELECT
                    COUNT(DISTINCT r.numrecep) as nombre_factures,
                    SUM(d.montremb) as montant_total,
                    SUM(d.montremb) / NULLIF(COUNT(DISTINCT r.numrecep), 0) as montant_moyen
                FROM recepsin r
                INNER JOIN decompt d ON r.numrecep = d.numrecep
                INNER JOIN client c ON r.numcli = c.numcli
                WHERE c.numcli = :client_id
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                AND r.valide != 0
                AND r.archive != 1";

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * Cumul des factures reçues par prestataire
     */
    private function getCumulFacturesRecuesParPrestataire($client_id, $date_debut, $date_fin)
    {
        $sql = "SELECT
                    pr.codpresta,
                    pr.nompresta,
                    COUNT(DISTINCT r.numrecep) AS nombre_factures,
                    SUM(d.montremb) AS montant_total
                FROM recepsin r
                INNER JOIN decompt d ON r.numrecep = d.numrecep
                INNER JOIN client c ON r.numcli = c.numcli
                INNER JOIN presta pr ON r.codpresta = pr.codpresta
                WHERE c.numcli = :client_id
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                AND r.valide != 0
                AND r.archive != 1
                GROUP BY pr.codpresta, pr.nompresta
                ORDER BY montant_total DESC";

        // if ($limit !== null) {
        //     $limit = (int)$limit;
        //     $sql .= " LIMIT {$limit}";
        // }

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    // /**
    //  * État des factures reçues mois/mois
    //  */
    private function getEtatFacturesMoisMois($client_id, $date_debut, $date_fin)
    {
        $sql = "SELECT
                    DATE_FORMAT(r.datcrea, '%Y-%m') as mois,
                    COUNT(DISTINCT r.numrecep) as nombre_factures,
                    SUM(d.montremb) as montant_total
                FROM recepsin r
                INNER JOIN decompt d ON r.numrecep = d.numrecep
                INNER JOIN client c ON r.numcli = c.numcli
                WHERE c.numcli = :client_id
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                AND r.valide != 1
                AND r.archive != 1
                GROUP BY DATE_FORMAT(r.datcrea, '%Y-%m')
                ORDER BY mois";

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }


    /**
     * État global des consommations par famille par produit (VERSION OPTIMISÉE)
     *
     * Optimisations appliquées:
     * 1. Ordre des jointures optimisé pour utiliser les index efficacement
     * 2. Filtrage précoce des données pour réduire les jointures
     * 3. Utilisation de EXISTS pour les conditions de règlement
     * 4. GROUP BY optimisé avec index
     * 5. Jointures INNER optimisées avec conditions WHERE
     */
    private function getConsommationsParFamilleProduit($client_id, $date_debut, $date_fin)
    {
        $sql = "SELECT
                    f.libfiliation,
                    p.libprod,
                    COUNT(DISTINCT r.numrecep) as nombre_consommations,
                    COUNT(DISTINCT a.matricule) as nombre_beneficiaires,
                    SUM(d.montremb) as montant_total
                FROM adherent a
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN produit p ON a.codprod = p.codprod
                INNER JOIN decompt d ON a.matricule = d.matricule
                INNER JOIN recepsin r ON d.numrecep = r.numrecep
                WHERE pol.numcli = :client_id
                AND a.datret IS NULL
                AND a.carte >= 0
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                AND r.valide != 1
                AND r.archive != 1
                AND EXISTS (
                    SELECT 1 FROM reglement reg
                    WHERE reg.numregle = r.numregle
                    AND reg.regler != 1
                    AND reg.remise != 1
                )
                GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
                ORDER BY f.codefiliation, f.libfiliation, p.codprod, p.libprod";



        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * État global des consommations par famille par produit (VERSION ULTRA-OPTIMISÉE avec CTE)
     *
     * Optimisations avancées:
     * 1. Utilisation de CTE pour une meilleure lisibilité et performance
     * 2. Filtrage précoce dans les sous-requêtes
     * 3. Index optimisés avec ordre des jointures
     * 4. Agrégation optimisée avec GROUP BY
     * 5. Cache des résultats intermédiaires
     *
     * NOTE: Désactivé pour MySQL < 8.0 (pas de support CTE)
     */
    /*
    private function getConsommationsParFamilleProduitCTE($client_id, $date_debut, $date_fin, $limit = null)
    {
        $sql = "WITH
                -- Adhérents actifs du client
                adherents_actifs AS (
                    SELECT a.matricule, a.codefiliation, a.codprod
                    FROM adherent a
                    INNER JOIN police pol ON a.polrempl = pol.polrempl
                    WHERE pol.numcli = :client_id
                    AND a.datret IS NULL
                    AND a.carte >= 0
                ),
                -- Factures éligibles dans la période
                factures_eligibles AS (
                    SELECT DISTINCT r.numrecep, r.numregle
                    FROM recepsin r
                    WHERE r.valide != 1
                    AND r.archive != 1
                    AND r.datcrea BETWEEN :date_debut AND :date_fin
                ),
                -- Règlements non réglés
                reglements_eligibles AS (
                    SELECT DISTINCT reg.numregle
                    FROM reglement reg
                    INNER JOIN factures_eligibles fe ON reg.numregle = fe.numregle
                    WHERE reg.regler != 1
                    AND reg.remise != 1
                )
                SELECT
                    f.libfiliation,
                    p.libprod,
                    COUNT(DISTINCT fe.numrecep) as nombre_consommations,
                    COUNT(DISTINCT aa.matricule) as nombre_beneficiaires,
                    SUM(d.montremb) as montant_total
                FROM adherents_actifs aa
                INNER JOIN filiation f ON aa.codefiliation = f.codefiliation
                INNER JOIN produit p ON aa.codprod = p.codprod
                INNER JOIN factures_eligibles fe ON 1=1
                INNER JOIN reglements_eligibles re ON fe.numregle = re.numregle
                INNER JOIN decompt d ON fe.numrecep = d.numrecep AND d.matricule = aa.matricule
                GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
                ORDER BY f.codefiliation, f.libfiliation, p.codprod, p.libprod";

        if ($limit !== null) {
            $limit = (int)$limit;
            $sql .= " LIMIT {$limit}";
        }

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }
    */

        /**
     * Test de performance entre les deux versions de getConsommationsParFamilleProduit
     * Permet de comparer les performances des versions optimisées
     * NOTE: Désactivé pour MySQL < 8.0 (pas de support CTE)
     */
    /*
    private function testPerformanceConsommations($client_id, $date_debut, $date_fin)
    {
        $resultats = [];

        // Test version optimisée classique
        $debut = microtime(true);
        $resultats['version_optimisee'] = $this->getConsommationsParFamilleProduit($client_id, $date_debut, $date_fin);
        $temps_optimisee = microtime(true) - $debut;

        // Test version CTE
        $debut = microtime(true);
        $resultats['version_cte'] = $this->getConsommationsParFamilleProduitCTE($client_id, $date_debut, $date_fin);
        $temps_cte = microtime(true) - $debut;

        // Statistiques de performance
        $resultats['performance'] = [
            'version_optimisee_temps' => round($temps_optimisee * 1000, 2), // en millisecondes
            'version_cte_temps' => round($temps_cte * 1000, 2), // en millisecondes
            'gain_performance' => round((($temps_optimisee - $temps_cte) / $temps_optimisee) * 100, 2), // pourcentage
            'nombre_resultats_optimisee' => count($resultats['version_optimisee']),
            'nombre_resultats_cte' => count($resultats['version_cte'])
        ];

        return $resultats;
    }
    */

    /**
     * État global des consommations par famille par produit en pharmacie (VERSION SIMPLIFIÉE)
     *
     * Problèmes identifiés et corrigés:
     * 1. Filtrage trop restrictif avec pr.codtypets = 5 (supprimé temporairement)
     * 2. Jointures trop strictes avec presta et reglement (supprimées temporairement)
     * 3. Conditions de règlement trop restrictives (supprimées temporairement)
     * 4. Version simplifiée pour identifier les données manquantes
     * 5. Utilise r.datcrea au lieu de d.datsoin pour plus de compatibilité
     */
    private function getConsommationsPharmacie($client_id, $date_debut, $date_fin, $limit = null)
    {
        // Version simplifiée pour identifier le problème - supprime les filtres trop restrictifs
        $sql = "SELECT
                    f.libfiliation,
                    p.libprod,
                    COUNT(DISTINCT r.numrecep) AS nombre_consommations,
                    COUNT(DISTINCT a.matricule) AS nombre_beneficiaires,
                    SUM(d.montremb) AS montant_total
                FROM adherent a
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN produit p ON a.codprod = p.codprod
                INNER JOIN decompt d ON a.matricule = d.matricule
                INNER JOIN recepsin r ON d.numrecep = r.numrecep
                WHERE pol.numcli = :client_id
                AND a.datret IS NULL
                AND a.carte >= 0
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
                ORDER BY f.libfiliation, p.libprod";

        if ($limit !== null) {
            $limit = (int)$limit;
            $sql .= " LIMIT {$limit}";
        }

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * Fonction de débogage pour identifier les données pharmacie
     * Cette fonction nous aide à comprendre pourquoi getConsommationsPharmacie ne ramène rien
     */
    private function debugConsommationsPharmacie($client_id, $date_debut, $date_fin)
    {
        $debug = [];

        // 1. Vérifier les adhérents du client
        $sql1 = "SELECT COUNT(*) as total_adherents
                FROM adherent a
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                WHERE pol.numcli = :client_id
                AND a.datret IS NULL
                AND a.carte >= 0";

        $debug['adherents'] = DB::select($sql1, ['client_id' => $client_id]);

        // 2. Vérifier les factures pharmacie
        $sql2 = "SELECT COUNT(*) as total_factures_pharmacie
                FROM recepsin r
                INNER JOIN presta pr ON r.codpresta = pr.codpresta
                WHERE r.valide != 1
                AND r.archive != 1
                AND pr.codtypets = 5
                AND r.datcrea BETWEEN :date_debut AND :date_fin";

        $debug['factures_pharmacie'] = DB::select($sql2, [
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);

        // 3. Vérifier les décomptes
        $sql3 = "SELECT COUNT(*) as total_decomptes
                FROM decompt d
                INNER JOIN recepsin r ON d.numrecep = r.numrecep
                WHERE r.datcrea BETWEEN :date_debut AND :date_fin";

        $debug['decomptes'] = DB::select($sql3, [
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);

        // 4. Vérifier les prestataires pharmacie
        $sql4 = "SELECT COUNT(*) as total_prestataires_pharmacie
                FROM presta
                WHERE codtypets = 5";

        $debug['prestataires_pharmacie'] = DB::select($sql4);

        // 5. Vérifier les règlements
        $sql5 = "SELECT COUNT(*) as total_reglements_non_regles
                FROM reglement
                WHERE regler != 1 AND remise != 1";

        $debug['reglements'] = DB::select($sql5);

        return $debug;
    }

    /**
     * Version alternative ultra-optimisée avec CTE (si supporté par la base)
     *
     * Cette version utilise des Common Table Expressions pour une meilleure lisibilité
     * et des performances optimales sur les bases modernes
     */
    // private function getConsommationsPharmacieCTE($client_id, $date_debut, $date_fin, $limit = null)
    // {
    //     $sql = "WITH
    //             -- Adhérents actifs du client
    //             adherents_actifs AS (
    //                 SELECT a.matricule, a.codefiliation, a.codprod
    //                 FROM adherent a
    //                 INNER JOIN police pol ON a.polrempl = pol.polrempl
    //                 WHERE pol.numcli = :client_id
    //                 AND a.datret IS NULL
    //                 AND a.carte >= 0
    //             ),
    //             -- Factures pharmacie éligibles
    //             factures_pharmacie AS (
    //                 SELECT DISTINCT r.numrecep, r.numregle
    //                 FROM recepsin r
    //                 INNER JOIN presta pr ON r.codpresta = pr.codpresta
    //                 WHERE r.valide != 1
    //                 AND r.archive != 1
    //                 AND pr.codtypets = 5
    //                 AND r.datcrea BETWEEN :date_debut AND :date_fin
    //             ),
    //             -- Règlements non réglés
    //             reglements_eligibles AS (
    //                 SELECT DISTINCT reg.numregle
    //                 FROM reglement reg
    //                 INNER JOIN factures_pharmacie fp ON reg.numregle = fp.numregle
    //                 WHERE reg.regler != 1
    //                 AND reg.remise != 1
    //             )
    //             SELECT
    //                 f.libfiliation,
    //                 p.libprod,
    //                 COUNT(DISTINCT fp.numrecep) AS nombre_consommations,
    //                 COUNT(DISTINCT aa.matricule) AS nombre_beneficiaires,
    //                 SUM(d.montremb) AS montant_total
    //             FROM adherents_actifs aa
    //             INNER JOIN filiation f ON aa.codefiliation = f.codefiliation
    //             INNER JOIN produit p ON aa.codprod = p.codprod
    //             INNER JOIN factures_pharmacie fp ON 1=1
    //             INNER JOIN reglements_eligibles re ON fp.numregle = re.numregle
    //             INNER JOIN decompt d ON fp.numrecep = d.numrecep AND d.matricule = aa.matricule
    //             WHERE d.datsoin BETWEEN :date_debut AND :date_fin
    //             GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
    //             ORDER BY f.libfiliation, p.libprod";

    //     if ($limit !== null) {
    //         $limit = (int)$limit;
    //         $sql .= " LIMIT {$limit}";
    //     }

    //     return DB::select($sql, [
    //         'client_id' => $client_id,
    //         'date_debut' => $date_debut,
    //         'date_fin' => $date_fin
    //     ]);
    // }

    // /**
    //  * État nombre de pathologies des assurés principaux
    //  */
    /**
     * État nombre de pathologies des assurés principaux (VERSION OPTIMISÉE)
     *
     * Optimisations appliquées:
     * 1. Ordre des jointures optimisé pour utiliser les index
     * 2. Filtrage précoce des données
     * 3. LEFT JOIN pour pathologie (peut être NULL)
     * 4. Conditions optimisées sur adherent
     */
    private function getPathologiesAssuresPrincipaux($client_id)
    {
        $sql = "SELECT
                    COALESCE(t.libtypat, 'Non classé') AS libtypat,
                    COUNT(DISTINCT a.matricule) AS nombre_assures,
                    COUNT(pd.codpat) AS nombre_pathologies
                FROM adherent a
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN client c ON pol.numcli = c.numcli
                LEFT JOIN patho_declare pd ON a.matricule = pd.matricule
                LEFT JOIN pathologie p ON pd.codpat = p.codpat
                LEFT JOIN typathologie t ON p.typat = t.typat
                WHERE c.numcli = :client_id
                AND a.codefiliation = 1
                AND a.datret IS NULL
                AND a.carte >= 0
                GROUP BY t.typat, t.libtypat
                ORDER BY libtypat";

        return DB::select($sql, ['client_id' => $client_id]);
    }

    /**
     * État nombre de pathologies des bénéficiaires (VERSION OPTIMISÉE)
     *
     * Optimisations appliquées:
     * 1. Ordre des jointures optimisé pour utiliser les index
     * 2. Filtrage précoce des données
     * 3. LEFT JOIN pour pathologie (peut être NULL)
     * 4. Conditions optimisées sur adherent
     * 5. GROUP BY optimisé avec index
     */
    private function getPathologiesBeneficiaires($client_id, $limit = null)
    {
        $sql = "SELECT
                    f.libfiliation,
                    COALESCE(t.libtypat, 'Non classé') AS libtypat,
                    COUNT(DISTINCT a.matricule) as nombre_beneficiaires,
                    COUNT(pd.codpat) as nombre_pathologies
                FROM adherent a
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN client c ON pol.numcli = c.numcli
                LEFT JOIN patho_declare pd ON a.matricule = pd.matricule
                LEFT JOIN pathologie p ON pd.codpat = p.codpat
                LEFT JOIN typathologie t ON p.typat = t.typat
                WHERE c.numcli = :client_id
                AND a.codefiliation != 1
                AND a.datret IS NULL
                AND a.carte >= 0
                GROUP BY f.codefiliation, f.libfiliation, t.typat, t.libtypat
                ORDER BY f.codefiliation, f.libfiliation, libtypat";

        if ($limit !== null) {
            $limit = (int)$limit;
            $sql .= " LIMIT {$limit}";
        }

        return DB::select($sql, ['client_id' => $client_id]);
    }

    /**
     * Affiche le rapport en mode aperçu
     */
    public function apercu(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:client,numcli',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        $client_id = $request->client_id;
        $date_debut = $request->date_debut;
        $date_fin = $request->date_fin;

        $client = $this->all_model->get_fullrow('client', 'numcli', $client_id);

        // Sécuriser contre les timeouts
        @set_time_limit(300);

        // Récupérer seulement les données des bénéficiaires avec les nouvelles statistiques
        $donnees = [
            'beneficiaires_par_filiation_produit' => $this->getBeneficiairesParFiliationProduit($client_id, 100),
            'beneficiaires_ayant_consomme' => $this->getBeneficiairesAyantConsomme($client_id, $date_debut, $date_fin, 100),
            'cumul_factures_recues' => $this->getCumulFacturesRecues($client_id, $date_debut, $date_fin),
            'cumul_factures_par_prestataire' => $this->getCumulFacturesRecuesParPrestataire($client_id, $date_debut, $date_fin, 50),
            'etat_factures_mois_mois' => $this->getEtatFacturesMoisMois($client_id, $date_debut, $date_fin),
            'consommations_par_famille_produit' => $this->getConsommationsParFamilleProduit($client_id, $date_debut, $date_fin),
            'consommations_pharmacie' => $this->getConsommationsPharmacie($client_id, $date_debut, $date_fin),
            'debug_pharmacie' => $this->debugConsommationsPharmacie($client_id, $date_debut, $date_fin),
            'pathologies_assures_principaux' => $this->getPathologiesAssuresPrincipaux($client_id),
            'pathologies_beneficiaires' => $this->getPathologiesBeneficiaires($client_id, 100),
            'garanties_par_produit' => $this->getGarantiesParProduit($client_id, 100),
            'garanties_par_produit_pharmacie' => $this->getGarantiesParProduitPharmacie($client_id, 100),
            'consommations_par_famille_par_produit' => $this->getConsommationsParFamilleParProduit($client_id, $date_debut, $date_fin, 100),
            'consommations_detaillees_par_famille' => $this->getConsommationsDetailleesParFamille($client_id, $date_debut, $date_fin),
            // Charger uniquement 100 entrées pour l'aperçu afin d'éviter les timeouts
            'montants_par_assure' => $this->getMontantsParAssure($client_id, $date_debut, $date_fin, 100, 0),

            // 'test_performance' => $this->testPerformanceConsommations($client_id, $date_debut, $date_fin), // Désactivé - MySQL < 8.0
            // 'statistiques_globales' => $this->getStatistiquesGlobalesBeneficiaires($client_id, $date_debut, $date_fin, 100)
        ];

        // Pagination (10 éléments par page) pour l'aperçu
        $perPage = 10;

        // Pagination pour bénéficiaires par filiation produit
        $page_bfp = max(1, (int)$request->input('page_bfp', 1));
        $bfp = is_array($donnees['beneficiaires_par_filiation_produit']) ? $donnees['beneficiaires_par_filiation_produit'] : (array)$donnees['beneficiaires_par_filiation_produit'];
        $total_bfp = count($bfp);
        $last_bfp = max(1, (int)ceil($total_bfp / $perPage));
        $page_bfp = min(max(1, $page_bfp), $last_bfp);
        $offset_bfp = ($page_bfp - 1) * $perPage;
        $donnees['beneficiaires_par_filiation_produit'] = array_slice($bfp, $offset_bfp, $perPage);



        $pagination = [
            'bfp' => ['current' => $page_bfp, 'last' => $last_bfp, 'total' => $total_bfp]
        ];
        return view('etat_client.apercu', compact('client', 'donnees', 'date_debut', 'date_fin', 'pagination'));
    }

    /**
     * Version GET de l'aperçu pour rendu identique (utilisée par Puppeteer)
     */
    public function apercuView(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:client,numcli',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        $client_id = $request->client_id;
        $date_debut = $request->date_debut;
        $date_fin = $request->date_fin;

        $client = $this->all_model->get_fullrow('client', 'numcli', $client_id);
        $donnees = $this->recupererDonneesRapport($client_id, $date_debut, $date_fin, [ 'preview' => false ]);

        // Pas de pagination, rendu complet
        $pagination = [ 'bfp' => [ 'current' => 1, 'last' => 1, 'total' => is_countable($donnees['beneficiaires_par_filiation_produit']) ? count($donnees['beneficiaires_par_filiation_produit']) : 0 ] ];

        return view('etat_client.apercu', compact('client', 'donnees', 'date_debut', 'date_fin', 'pagination'));
    }

    /**
     * Génère un PDF identique à l'aperçu via Chromium (Puppeteer)
     */
    public function apercuPdf(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:client,numcli',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        $client_id = $request->client_id;
        $date_debut = $request->date_debut;
        $date_fin = $request->date_fin;

        @set_time_limit(180);

        $targetUrl = route('etat_client.apercu_view', [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin,
        ]);

        $nodeScript = base_path('puppeteer/export-apercu-pdf.js');
        if (!file_exists($nodeScript)) {
            return response()->json(['success' => false, 'message' => 'Script Puppeteer manquant.'], 500);
        }

        // Lancer le script Node pour générer le PDF
        $tempPdf = storage_path('app/apercu_' . $client_id . '_' . md5($targetUrl) . '.pdf');
        $cmd = escapeshellcmd('node') . ' ' . escapeshellarg($nodeScript) . ' ' . escapeshellarg($targetUrl) . ' ' . escapeshellarg($tempPdf);
        $output = [];
        $returnVar = 0;
        @exec($cmd . ' 2>&1', $output, $returnVar);

        if ($returnVar !== 0 || !file_exists($tempPdf)) {
            \Log::error('Erreur Puppeteer PDF', ['cmd' => $cmd, 'output' => $output, 'code' => $returnVar]);
            return response()->json(['success' => false, 'message' => 'Echec génération PDF', 'output' => $output], 500);
        }

        return response()->file($tempPdf, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="etat_client_apercu.pdf"'
        ]);
    }

    /**
     * Retourne en JSON les mêmes jeux de données que l'aperçu, pour alimenter des graphiques dynamiques
     */
    public function datasets(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:client,numcli',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        $client_id = $request->client_id;
        $date_debut = $request->date_debut;
        $date_fin = $request->date_fin;

        @set_time_limit(60);

        $donnees = [
            'beneficiaires_par_filiation_produit' => $this->getBeneficiairesParFiliationProduit($client_id, 200),
            'beneficiaires_ayant_consomme' => $this->getBeneficiairesAyantConsomme($client_id, $date_debut, $date_fin, 200),
            'cumul_factures_recues' => $this->getCumulFacturesRecues($client_id, $date_debut, $date_fin),
            'cumul_factures_par_prestataire' => $this->getCumulFacturesRecuesParPrestataire($client_id, $date_debut, $date_fin),
            'etat_factures_mois_mois' => $this->getEtatFacturesMoisMois($client_id, $date_debut, $date_fin),
            'consommations_par_famille_produit' => $this->getConsommationsParFamilleProduit($client_id, $date_debut, $date_fin),
            'consommations_pharmacie' => $this->getConsommationsPharmacie($client_id, $date_debut, $date_fin),
            'pathologies_assures_principaux' => $this->getPathologiesAssuresPrincipaux($client_id),
            'pathologies_beneficiaires' => $this->getPathologiesBeneficiaires($client_id, 200),
            'garanties_par_produit' => $this->getGarantiesParProduit($client_id),
            'garanties_par_produit_pharmacie' => $this->getGarantiesParProduitPharmacie($client_id, 200),
            'consommations_par_famille_par_produit' => $this->getConsommationsParFamilleParProduit($client_id, $date_debut, $date_fin),
            'consommations_detaillees_par_famille' => $this->getConsommationsDetailleesParFamille($client_id, $date_debut, $date_fin),
            'montants_par_assure' => $this->getMontantsParAssure($client_id, $date_debut, $date_fin, 200, 0),
        ];

        return response()->json(['success' => true, 'donnees' => $donnees]);
    }

    /**
     * Consommations par famille (assuré + bénéficiaires) par produit
     *
     * Cette méthode regroupe les consommations par famille (assuré principal + ses bénéficiaires)
     * et par produit, permettant de voir la consommation globale de chaque famille
     */
    private function getConsommationsParFamilleParProduit($client_id, $date_debut, $date_fin)
    {
        // Version simplifiée qui fonctionne
        $sql = "SELECT
                    a.matricule as matricule_assure,
                    a.nomassure as nom_assure,
                    a.prenoms as prenom_assure,
                    f.libfiliation,
                    p.libprod,
                    COUNT(DISTINCT r.numrecep) as nombre_consommations,
                    COUNT(DISTINCT a_famille.matricule) as nombre_membres_famille,
                    SUM(d.montremb) as montant_total_famille,
                    AVG(d.montremb) as montant_moyen_par_consommation
                FROM adherent a
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN produit p ON a.codprod = p.codprod
                -- Joindre tous les membres de la famille
                INNER JOIN adherent a_famille ON a.polrempl = a_famille.polrempl
                INNER JOIN decompt d ON a_famille.matricule = d.matricule
                INNER JOIN recepsin r ON d.numrecep = r.numrecep
                WHERE pol.numcli = :client_id

                AND a.datret IS NULL
                AND a.carte >= 0
                AND a_famille.datret IS NULL
                AND a_famille.carte >= 0
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                AND r.valide != 1
                AND r.archive != 1
                AND EXISTS (
                    SELECT 1 FROM reglement reg
                    WHERE reg.numregle = r.numregle
                    AND reg.regler != 1
                    AND reg.remise != 1
                )
                GROUP BY
                    a.matricule,
                    a.nomassure,
                    a.prenoms,
                    f.codefiliation,
                    f.libfiliation,
                    p.codprod,
                    p.libprod
                ORDER BY
                    a.nomassure,
                    a.prenoms,
                    f.libfiliation,
                    p.libprod";



        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * Consommations détaillées par famille avec répartition assuré/bénéficiaires
     *
     * Version plus détaillée qui montre la répartition entre l'assuré et ses bénéficiaires
     */
    private function getConsommationsDetailleesParFamille($client_id, $date_debut, $date_fin)
    {
        // Version simplifiée qui fonctionne
        $sql = "SELECT
                    a.matricule as matricule_assure,
                    a.nomassure as nom_assure,
                    a.prenoms as prenom_assure,
                    f.libfiliation,
                    p.libprod,
                    a_famille.matricule as matricule_membre,
                    a_famille.nomassure as nom_membre,
                    a_famille.prenoms as prenom_membre,
                    a_famille.codefiliation as codefiliation_membre,

                    COUNT(DISTINCT r.numrecep) as nombre_consommations_membre,
                    SUM(d.montremb) as montant_total_membre
                FROM adherent a
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN produit p ON a.codprod = p.codprod
                -- Joindre tous les membres de la famille
                INNER JOIN adherent a_famille ON a.polrempl = a_famille.polrempl
                INNER JOIN decompt d ON a_famille.matricule = d.matricule
                INNER JOIN recepsin r ON d.numrecep = r.numrecep
                WHERE pol.numcli = :client_id

                AND a.datret IS NULL
                AND a.carte >= 0
                AND a_famille.datret IS NULL
                AND a_famille.carte >= 0
                AND r.datcrea BETWEEN :date_debut AND :date_fin
                AND r.valide != 1
                AND r.archive != 1
                AND EXISTS (
                    SELECT 1 FROM reglement reg
                    WHERE reg.numregle = r.numregle
                    AND reg.regler != 1
                    AND reg.remise != 1
                )
                GROUP BY
                    a.matricule,
                    a.nomassure,
                    a.prenoms,
                    f.codefiliation,
                    f.libfiliation,
                    p.codprod,
                    p.libprod,
                    a_famille.matricule,
                    a_famille.nomassure,
                    a_famille.prenoms,
                    a_famille.codefiliation
                ORDER BY
                    a.nomassure,
                    a.prenoms,
                    f.libfiliation,
                    p.libprod";

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    /**
     * Montants totaux consommés par assuré individuel
     *
     * Cette méthode calcule le montant total consommé par chaque assuré
     * tous produits et filiations confondus, sur la période spécifiée
     */
    private function getMontantsParAssure($client_id, $date_debut, $date_fin, $limit = null, $offset = null)
    {
        $sql = "SELECT
                    a.matricule as matricule_assure,
                    a.nomassure as nom_assure,
                    a.prenoms as prenom_assure,
                    f.libfiliation,
                    p.libprod,
                    COUNT(DISTINCT r.numrecep) as nombre_consommations,
                    SUM(d.montremb) as montant_total_consomme,
                    AVG(d.montremb) as montant_moyen_par_consommation,
                    MIN(r.datcrea) as premiere_consommation,
                    MAX(r.datcrea) as derniere_consommation
                FROM adherent a
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                INNER JOIN produit p ON a.codprod = p.codprod
                INNER JOIN decompt d ON a.matricule = d.matricule
                INNER JOIN recepsin r ON d.numrecep = r.numrecep
                WHERE pol.numcli = :client_id
                AND a.datret IS NULL
                AND a.carte >= 0
                AND r.datcrea BETWEEN :date_debut AND :date_fin

                GROUP BY
                    a.matricule,
                    a.nomassure,
                    a.prenoms,
                    f.codefiliation,
                    f.libfiliation,
                    p.codprod,
                    p.libprod
                ORDER BY
                    montant_total_consomme DESC,
                    a.nomassure,
                    a.prenoms";

        if ($limit !== null) {
            $limit = (int) $limit;
            $sql .= " LIMIT {$limit}";
            if ($offset !== null) {
                $offset = (int) $offset;
                $sql .= " OFFSET {$offset}";
            }
        }



        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

        /**
     * Génère le rapport d'état client avec graphiques en images SVG
     */
    public function genererRapportAvecImages(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:client,numcli',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        $client_id = $request->client_id;
        $date_debut = $request->date_debut;
        $date_fin = $request->date_fin;

        // Récupérer les informations du client
        $client = $this->all_model->get_fullrow('client', 'numcli', $client_id);

        // Éviter les timeouts lors de la génération complète
        @set_time_limit(300);

        // Récupérer toutes les données pour le rapport
        $donnees = $this->recupererDonneesRapport($client_id, $date_debut, $date_fin, ['preview' => false]);

        try {
            // Générer les graphiques SVG
            $chartImages = $this->genererGraphiquesSVG($donnees);

            // Générer le PDF avec les graphiques SVG intégrés
            $pdf = PDF::loadView('etat_client.rapport_avec_images', compact('client', 'donnees', 'date_debut', 'date_fin', 'chartImages'));

            return $pdf->download('etat_client_' . $client->nomcli . '_' . $date_debut . '_' . $date_fin . '_avec_graphiques.pdf');
        } catch (\Exception $e) {
            // En cas d'erreur, générer le rapport sans graphiques
            \Log::error('Erreur génération graphiques SVG: ' . $e->getMessage());
            $pdf = PDF::loadView('etat_client.rapport', compact('client', 'donnees', 'date_debut', 'date_fin'));
            return $pdf->download('etat_client_' . $client->nomcli . '_' . $date_debut . '_' . $date_fin . '.pdf');
        }
    }

    /**
     * Génère un rapport PDF avec graphiques en images PNG
     */
    public function genererRapportAvecImagesPNG(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:client,numcli',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        $client_id = $request->client_id;
        $date_debut = $request->date_debut;
        $date_fin = $request->date_fin;

        // Récupérer les informations du client
        $client = $this->all_model->get_fullrow('client', 'numcli', $client_id);

        // Éviter les timeouts lors de la génération complète
        @set_time_limit(300);

        // Récupérer toutes les données pour le rapport
        $donnees = $this->recupererDonneesRapport($client_id, $date_debut, $date_fin, ['preview' => false]);

        try {
            // Générer les graphiques PNG
            $chartImages = $this->genererGraphiquesPNG($donnees);

            // Générer le PDF avec les graphiques PNG intégrés
            $pdf = PDF::loadView('etat_client.rapport_avec_images_png', compact('client', 'donnees', 'date_debut', 'date_fin', 'chartImages'));

            return $pdf->download('etat_client_' . $client->nomcli . '_' . $date_debut . '_' . $date_fin . '_avec_graphiques_png.pdf');
        } catch (\Exception $e) {
            // En cas d'erreur, générer le rapport sans graphiques
            \Log::error('Erreur génération graphiques PNG: ' . $e->getMessage());
            $pdf = PDF::loadView('etat_client.rapport', compact('client', 'donnees', 'date_debut', 'date_fin'));
            return $pdf->download('etat_client_' . $client->nomcli . '_' . $date_debut . '_' . $date_fin . '.pdf');
        }
    }

    /**
     * Génère les graphiques PNG pour le rapport
     */
    private function genererGraphiquesPNG($donnees)
    {
        try {
            return $this->chartImageService->generateChartImagesPNG($donnees);
        } catch (\Exception $e) {
            \Log::error('Erreur génération graphiques PNG: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Génère les graphiques SVG pour le rapport
     */
    private function genererGraphiquesSVG($donnees)
    {
        $chartImages = [];

        try {
            // 1. Graphique des bénéficiaires (Pie)
            if (!empty($donnees['beneficiaires_par_filiation_produit'])) {
                $data = $this->chartImageService->prepareDataForSVG(
                    $donnees['beneficiaires_par_filiation_produit'],
                    'libfiliation',
                    'libprod',
                    'nombre_beneficiaires'
                );

                $chartImages['beneficiaires'] = $this->chartImageService->generateSimpleHTMLChart(
                    $data,
                    'pie',
                    'Bénéficiaires par filiation et produit'
                );
            }

            // 2. Graphique des bénéficiaires ayant consommé (Bar)
            if (!empty($donnees['beneficiaires_ayant_consomme'])) {
                $data = $this->chartImageService->prepareDataForSVG(
                    array_slice($donnees['beneficiaires_ayant_consomme'], 0, 20),
                    'libfiliation',
                    'libprod',
                    'nombre_beneficiaires'
                );

                $chartImages['beneficiaires_ayant_consomme'] = $this->chartImageService->generateSimpleHTMLChart(
                    $data,
                    'bar',
                    'Bénéficiaires ayant consommé'
                );
            }

            // 3. Graphique des consommations (Bar)
            if (!empty($donnees['consommations_par_famille_produit'])) {
                $data = $this->chartImageService->prepareDataForSVG(
                    $donnees['consommations_par_famille_produit'],
                    'libfiliation',
                    'libprod',
                    'montant_total'
                );

                $chartImages['consommations'] = $this->chartImageService->generateSimpleHTMLChart(
                    $data,
                    'bar',
                    'Consommations par famille et produit'
                );
            }

        } catch (\Exception $e) {
            \Log::error('Erreur lors de la génération des graphiques SVG: ' . $e->getMessage());
        }

        return $chartImages;
    }

    /**
     * Génère les images des graphiques en utilisant Chart.js
     */
    private function genererImagesGraphiques($donnees)
    {
        $chartImages = [];

        // 1. Graphique des bénéficiaires (Pie)
        if (!empty($donnees['beneficiaires_par_filiation_produit'])) {
            $chartImages['beneficiaires'] = $this->genererImagePieChart(
                $donnees['beneficiaires_par_filiation_produit'],
                'libfiliation',
                'libprod',
                'nombre_beneficiaires',
                'Bénéficiaires par filiation et produit'
            );
        }

        // 2. Graphique des bénéficiaires ayant consommé (Bar)
        if (!empty($donnees['beneficiaires_ayant_consomme'])) {
            $chartImages['beneficiaires_ayant_consomme'] = $this->genererImageBarChart(
                array_slice($donnees['beneficiaires_ayant_consomme'], 0, 20),
                'libfiliation',
                'libprod',
                'nombre_beneficiaires',
                'Bénéficiaires ayant consommé'
            );
        }

        // 3. Graphique des consommations (Bar)
        if (!empty($donnees['consommations_par_famille_produit'])) {
            $chartImages['consommations'] = $this->genererImageBarChart(
                $donnees['consommations_par_famille_produit'],
                'libfiliation',
                'libprod',
                'montant_total',
                'Consommations par famille et produit',
                'FCFA'
            );
        }

        return $chartImages;
    }

    /**
     * Génère une image de graphique en secteurs (Pie Chart)
     */
    private function genererImagePieChart($data, $labelField1, $labelField2, $valueField, $title)
    {
        $labels = [];
        $values = [];
        $colors = [];

        foreach ($data as $index => $item) {
            $label = ($item->$labelField1 ?? '') . ' - ' . ($item->$labelField2 ?? '');
            $labels[] = $label;
            $values[] = (int)($item->$valueField ?? 0);
            $colors[] = 'hsl(' . (($index * 37) % 360) . ', 70%, 60%)';
        }

        return [
            'type' => 'pie',
            'data' => [
                'labels' => $labels,
                'datasets' => [[
                    'data' => $values,
                    'backgroundColor' => $colors
                ]]
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => $title,
                        'font' => ['size' => 16]
                    ],
                    'legend' => [
                        'display' => true,
                        'position' => 'bottom',
                        'labels' => ['font' => ['size' => 12]]
                    ]
                ]
            ]
        ];
    }

    /**
     * Génère une image de graphique en barres (Bar Chart)
     */
    private function genererImageBarChart($data, $labelField1, $labelField2, $valueField, $title, $unit = '')
    {
        $labels = [];
        $values = [];

        foreach ($data as $item) {
            $label = ($item->$labelField1 ?? '') . ' - ' . ($item->$labelField2 ?? '');
            $labels[] = $label;
            $values[] = (float)($item->$valueField ?? 0);
        }

        $options = [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'title' => [
                    'display' => true,
                    'text' => $title,
                    'font' => ['size' => 16]
                ],
                'legend' => [
                    'display' => false
                ]
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'font' => ['size' => 12],
                        'callback' => $unit ? "function(value) { return new Intl.NumberFormat('fr-FR').format(value) + ' $unit'; }" : null
                    ]
                ],
                'x' => [
                    'ticks' => [
                        'font' => ['size' => 10],
                        'maxRotation' => 45
                    ]
                ]
            ]
        ];

        return [
            'type' => 'bar',
            'data' => [
                'labels' => $labels,
                'datasets' => [[
                    'label' => $title,
                    'data' => $values,
                    'backgroundColor' => 'rgba(54, 162, 235, 0.6)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'borderWidth' => 1
                ]]
            ],
            'options' => $options
        ];
    }

    /**
     * Retourne la liste des clients pour le modal de rapport annuel
     */
    public function getClients()
    {
        $clients = $this->all_model->get_table('client');
        return response()->json(['clients' => $clients]);
    }

    /**
     * Recherche de familles pour Select2 AJAX
     * Paramètres :
     * - q: terme de recherche (cherche numfam ou nomassure)
     * - limit: nombre maximum de résultats (par défaut 20)
     */
    public function rechercheFamilles(Request $request)
    {
        $searchTerm = $request->input('q', '');
        $limit = (int) $request->input('limit', 20);

        if (strlen($searchTerm) < 2) {
            return response()->json(['results' => []]);
        }

        // Cherche les familles uniques (numfam, nomassure de l'adhérent principal)
        $familles = DB::table('adherent')
            ->select('numfam', 'nomassure')
            ->where(function($query) use ($searchTerm) {
                $query->where(DB::raw('UPPER(numfam)'), 'LIKE', '%' . strtoupper($searchTerm) . '%')
                      ->orWhere(DB::raw('UPPER(nomassure)'), 'LIKE', '%' . strtoupper($searchTerm) . '%');
            })
            ->where('carte', '>=', 0)  // Famille active
            ->whereNull('datret')  // Non résiliée
            ->distinct('numfam')
            ->orderBy('numfam')
            ->limit($limit)
            ->get();

        // Formate pour Select2
        $results = $familles->map(function($famille) {
            return [
                'id' => $famille->numfam,
                'text' => $famille->numfam . ' - ' . trim($famille->nomassure . ' ')
            ];
        })->values();

        return response()->json(['results' => $results]);
    }

    /**
     * Affiche le rapport annuel (page de visualisation)
     */
    public function rapportAnnuel(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:client,numcli',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        $clients = $this->all_model->get_table('client');

        return view('etat_client.rapport.index', compact('clients'));
    }

}

