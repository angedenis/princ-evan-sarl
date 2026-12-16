<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Reglement;
use App\Models\Banque;
use PDF;

class SogemadAiService
{
    /**
     * Retourne les médicaments les plus prescrits sur une période donnée (mois courant par défaut)
     */
    public function queryMedicamentsPlusPrescrits(string $start, string $end, int $limit = 20): array
{
    try {
                $sql = "
                        SELECT
                                p.pr_nom AS nom_medicament,
                                SUM(pr.qte) AS total_prescrit
                        FROM prescriptions pr
                        JOIN pharmaprod p ON pr.pr_code = p.pr_code
                        JOIN bon b ON pr.numbon = b.numbon
                        WHERE pr.qte > 0 AND b.datebon BETWEEN ? AND ?
                        GROUP BY p.pr_nom
                        ORDER BY total_prescrit DESC
                        LIMIT ?
                ";

                $rows = DB::select($sql, [$start, $end, $limit]);

        $normalized = array_map(
            fn($r) => (array) $r,
            $rows
        );

        // Limite côté PHP
        $normalized = array_slice($normalized, 0, $limit);

        $human = "Médicaments les plus prescrits du $start au $end.";

        return $this->formatResult(
            $normalized,
            'medicaments_plus_prescrits',
            $human
        );

    } catch (\Throwable $e) {
        return [
            'intent' => 'medicaments_plus_prescrits',
            'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
            'rows' => [],
            'reliable' => false
        ];
    }
}

    /**
     * Médicaments les plus vendus en pharmacie sur une période, avec filtre par quantité minimale.
     */
    public function queryMedicamentsPlusVendus(string $start, string $end, int $limit = 10, int $minQty = 0): array
    {
        try {
            $sql = "
                SELECT
                    pharmaprod.pr_code AS code_medicament,
                    pharmaprod.pr_nom AS nom_medicament,
                    SUM(detailmedics.qteserv) AS qtite,
                    SUM(medicservis.mtbon) AS mttotal,
                    SUM(medicservis.partsogemad) AS sogemad
                FROM pharmaprod
                JOIN detailmedics ON pharmaprod.pr_code = detailmedics.pr_code
                JOIN medicservis ON detailmedics.numbon = medicservis.numbon
                WHERE medicservis.dateservi BETWEEN ? AND ?
                GROUP BY pharmaprod.pr_code, pharmaprod.pr_nom
                HAVING SUM(detailmedics.qteserv) >= ?
                ORDER BY qtite DESC
                LIMIT ?
            ";

            $rows = DB::select($sql, [$start, $end, $minQty, $limit]);

            $normalized = array_map(fn($r) => (array)$r, $rows);
            $normalized = array_slice($normalized, 0, $limit);

            $human = "Médicaments les plus vendus du $start au $end";
            if ($minQty > 0) {
                $human .= " avec une quantité >= $minQty";
            }
            $human .= '.';

            return $this->formatResult(
                $normalized,
                'medicaments_plus_vendus',
                $human
            );
        } catch (\Throwable $e) {
            return [
                'intent' => 'medicaments_plus_vendus',
                'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false
            ];
        }
    }

    /**
     * Médicaments les plus utilisés par assurés sur une période.
     * Agrégation par assure (matricule, nomassure) et client, puis par médicament.
     */
    public function queryMedicamentsPlusUtilises(string $start, string $end, int $limit = 20, ?string $matricule = null, ?string $nomcli = null): array
    {
        try {
            $sql = "
                SELECT
                    adherent.matricule,
                    adherent.nomassure,
                    client.nomcli,
                    pharmaprod.pr_nom,
                    SUM(detailmedics.qteserv) AS QTITE,
                    SUM(medicservis.mtbon) AS MTTOTAL,
                    SUM(medicservis.partsogemad) AS SOGEMAD
                FROM adherent
                JOIN police ON adherent.polrempl = police.polrempl
                JOIN client ON police.numcli = client.numcli
                JOIN medicservis ON medicservis.matricule = adherent.matricule
                JOIN detailmedics ON detailmedics.numbon = medicservis.numbon
                JOIN pharmaprod ON pharmaprod.pr_code = detailmedics.pr_code
                WHERE medicservis.dateservi BETWEEN ? AND ?
            ";

            $params = [$start, $end];

            if ($matricule) {
                $sql .= " AND adherent.matricule = ?";
                $params[] = $matricule;
            }

            if ($nomcli) {
                $sql .= " AND client.nomcli LIKE ?";
                $params[] = "%{$nomcli}%";
            }

            $sql .= "
                GROUP BY adherent.matricule, adherent.nomassure, client.nomcli, pharmaprod.pr_nom
                ORDER BY MTTOTAL DESC
                LIMIT ?
            ";
            $params[] = $limit;

            $rows = DB::select($sql, $params);

            $normalized = array_map(fn($r) => (array)$r, $rows);
            $normalized = array_slice($normalized, 0, $limit);

            $human = "Médicaments les plus utilisés par assurés du $start au $end";
            if ($matricule) {
                $human .= " (matricule: $matricule)";
            }
            if ($nomcli) {
                $human .= " (client: $nomcli)";
            }
            $human .= '.';

            return $this->formatResult(
                $normalized,
                'medicaments_plus_utilises',
                $human
            );
        } catch (\Throwable $e) {
            return [
                'intent' => 'medicaments_plus_utilises',
                'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false
            ];
        }
    }

    /**
     * Liste des prestataires ayant prescrit LERIN par période.
     * Codes LERIN: 2014/002390, 2014/002389, 2014/002658, 2014/002659, 2014/002660
     */
    public function queryPrestatairesLerinParPeriode(string $start, string $end, int $limit = 50): array
    {
        try {
            // Codes LERIN définis
            $codesLerin = ['2014/002390', '2014/002389', '2014/002658', '2014/002659', '2014/002660'];
            $placeholders = implode(',', array_fill(0, count($codesLerin), '?'));

            $sql = "
                SELECT
                    presta.codpresta,
                    presta.nompresta,
                    pharmaprod.pr_nom,
                    SUM(detailmedics.qteserv) AS QTITE
                FROM presta
                JOIN bon ON presta.codpresta = bon.codpresta
                JOIN detailmedics ON bon.numbon = detailmedics.numbon
                JOIN pharmaprod ON pharmaprod.pr_code = detailmedics.pr_code
                JOIN medicservis ON detailmedics.numbon = medicservis.numbon
                WHERE medicservis.annule = false
                  AND medicservis.dateservi BETWEEN ? AND ?
                  AND detailmedics.pr_code IN ($placeholders)
                GROUP BY presta.codpresta, presta.nompresta, pharmaprod.pr_nom
                ORDER BY QTITE DESC
                LIMIT ?
            ";

            $params = array_merge([$start, $end], $codesLerin, [$limit]);
            $rows = DB::select($sql, $params);

            $normalized = array_map(fn($r) => (array)$r, $rows);
            $normalized = array_slice($normalized, 0, $limit);

            $human = "Liste des prestataires ayant prescrit LERIN du $start au $end.";

            return $this->formatResult(
                $normalized,
                'prestataires_lerin',
                $human
            );
        } catch (\Throwable $e) {
            return [
                'intent' => 'prestataires_lerin',
                'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false
            ];
        }
    }

    /**
     * Liste des enfants ayant utilisé LERIN par prestataire par période.
     * Filtre sur codefiliation 3, 4, 5 (enfants) et suspendu=0
     * Codes LERIN: 2014/002390, 2014/002389, 2014/002658, 2014/002659, 2014/002660
     */
    public function queryEnfantsLerinParPrestataire(string $start, string $end, int $limit = 100): array
    {
        try {
            // Codes LERIN définis
            $codesLerin = ['2014/002390', '2014/002389', '2014/002658', '2014/002659', '2014/002660'];
            $placeholders = implode(',', array_fill(0, count($codesLerin), '?'));

            $sql = "
                SELECT
                    TABLERESULTAT.codpresta,
                    TABLERESULTAT.nompresta,
                    adherent.matricule,
                    adherent.nomassure,
                    TABLERESULTAT.pr_nom
                FROM adherent
                INNER JOIN (
                    SELECT
                        presta.codpresta,
                        presta.nompresta,
                        bon.matricule,
                        pharmaprod.pr_nom,
                        SUM(detailmedics.qteserv) AS QTITE
                    FROM presta
                    JOIN bon ON presta.codpresta = bon.codpresta
                    JOIN detailmedics ON bon.numbon = detailmedics.numbon
                    JOIN pharmaprod ON pharmaprod.pr_code = detailmedics.pr_code
                    JOIN medicservis ON detailmedics.numbon = medicservis.numbon
                    WHERE medicservis.annule = false
                      AND medicservis.dateservi BETWEEN ? AND ?
                      AND detailmedics.pr_code IN ($placeholders)
                    GROUP BY presta.codpresta, presta.nompresta, bon.matricule, pharmaprod.pr_nom
                ) AS TABLERESULTAT ON adherent.matricule = TABLERESULTAT.matricule
                WHERE (adherent.codefiliation = 3 OR adherent.codefiliation = 4 OR adherent.codefiliation = 5)
                  AND adherent.suspendu = 0
                LIMIT ?
            ";

            $params = array_merge([$start, $end], $codesLerin, [$limit]);
            $rows = DB::select($sql, $params);

            $normalized = array_map(fn($r) => (array)$r, $rows);
            $normalized = array_slice($normalized, 0, $limit);

            $human = "Liste des enfants ayant utilisé LERIN par prestataire du $start au $end.";

            return $this->formatResult(
                $normalized,
                'enfants_lerin_prestataire',
                $human
            );
        } catch (\Throwable $e) {
            return [
                'intent' => 'enfants_lerin_prestataire',
                'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false
            ];
        }
    }

    /**
     * Liste des bons annulés par prestataires sur une période.
     */
    public function queryBonsAnnulesParPrestataire(string $start, string $end, int $limit = 100): array
    {
        try {
            $sql = "
                SELECT
                    presta.codpresta,
                    presta.nompresta,
                    COUNT(bon.numbon) AS NBREBONANNULE
                FROM presta
                JOIN bon ON presta.codpresta = bon.codpresta
                WHERE bon.annule = 1
                  AND DATE(bon.datebon) BETWEEN ? AND ?
                GROUP BY presta.codpresta, presta.nompresta
                ORDER BY NBREBONANNULE DESC
                LIMIT ?
            ";

            $params = [$start, $end, $limit];
            $rows = DB::select($sql, $params);

            $normalized = array_map(fn($r) => (array)$r, $rows);
            $normalized = array_slice($normalized, 0, $limit);

            $human = "Liste des bons annulés par prestataires du $start au $end.";

            return $this->formatResult(
                $normalized,
                'bons_annules_prestataire',
                $human
            );
        } catch (\Throwable $e) {
            return [
                'intent' => 'bons_annules_prestataire',
                'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false
            ];
        }
    }

    /**
     * État de consommation par famille en pharmacie par période.
     */
    public function queryConsoFamilleParPeriode(string $start, string $end, int $limit = 100): array
    {
        try {
            $sql = "
                SELECT
                    adherent.matricule,
                    adherent.nomassure,
                    CONSOFAMILLE.numfam,
                    CONSOFAMILLE.nomcli,
                    CONSOFAMILLE.MTSOGEMAD,
                    CONSOFAMILLE.NBBON
                FROM adherent
                INNER JOIN (
                    SELECT
                        adherent.numfam,
                        client.nomcli,
                        SUM(medicservis.partsogemad) AS MTSOGEMAD,
                        COUNT(medicservis.numbon) AS NBBON
                    FROM medicservis, adherent, police, client
                    WHERE medicservis.matricule = adherent.matricule
                      AND adherent.polrempl = police.polrempl
                      AND police.numcli = client.numcli
                      AND DATE(medicservis.dateservi) BETWEEN ? AND ?
                    GROUP BY adherent.numfam, client.nomcli
                    ORDER BY MTSOGEMAD DESC
                ) AS CONSOFAMILLE ON adherent.numfam = CONSOFAMILLE.numfam
                WHERE adherent.numembr = 1
                LIMIT ?
            ";

            $params = [$start, $end, $limit];
            $rows = DB::select($sql, $params);

            $normalized = array_map(fn($r) => (array)$r, $rows);
            $normalized = array_slice($normalized, 0, $limit);

            $human = "État de consommation par famille en pharmacie du $start au $end.";

            return $this->formatResult(
                $normalized,
                'conso_famille_periode',
                $human
            );
        } catch (\Throwable $e) {
            return [
                'intent' => 'conso_famille_periode',
                'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false
            ];
        }
    }

    /**
     * État de consommation par famille en consultation par société par période.
     */
    public function queryConsoFamilleConsultation(string $start, string $end, int $limit = 100): array
    {
        try {
            $sql = "
                SELECT
                    adherent.matricule,
                    adherent.nomassure,
                    CONSOFAMILLE.numfam,
                    CONSOFAMILLE.nomcli,
                    CONSOFAMILLE.MTSOGEMAD,
                    CONSOFAMILLE.NBBON
                FROM adherent
                INNER JOIN (
                    SELECT
                        adherent.numfam,
                        client.nomcli,
                        SUM(bon.partsog) AS MTSOGEMAD,
                        COUNT(bon.numbon) AS NBBON
                    FROM bon, adherent, police, client
                    WHERE bon.matricule = adherent.matricule
                      AND adherent.polrempl = police.polrempl
                      AND police.numcli = client.numcli
                      AND bon.annule = false
                      AND DATE(bon.datebon) BETWEEN ? AND ?
                    GROUP BY adherent.numfam, client.nomcli
                    ORDER BY MTSOGEMAD DESC
                ) AS CONSOFAMILLE ON adherent.numfam = CONSOFAMILLE.numfam
                WHERE adherent.numembr = 1
                LIMIT ?
            ";

            $params = [$start, $end, $limit];
            $rows = DB::select($sql, $params);

            $normalized = array_map(fn($r) => (array)$r, $rows);
            $normalized = array_slice($normalized, 0, $limit);

            $human = "État de consommation par famille en consultation du $start au $end.";

            return $this->formatResult(
                $normalized,
                'conso_famille_consultation',
                $human
            );
        } catch (\Throwable $e) {
            return [
                'intent' => 'conso_famille_consultation',
                'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false
            ];
        }
    }

    /**
     * État de consommation en prise en charge (dentaire, optique, maternité, rééducation) par famille par période.
     */
    public function queryConsoPrisesCharge(string $start, string $end, int $limit = 100): array
    {
        try {
            $sql = "
                SELECT
                    adherent.matricule,
                    adherent.nomassure,
                    TABLEPRISCHAR.numfam,
                    TABLEPRISCHAR.datepch,
                    TABLEPRISCHAR.TOTAL
                FROM adherent
                INNER JOIN (
                    SELECT
                        adherent.numfam,
                        prischar.datepch,
                        SUM(prischar.montremb) AS TOTAL
                    FROM prischar, adherent, police
                    WHERE (prischar.numpch LIKE '%OP%'
                           OR prischar.numpch LIKE '%SD%'
                           OR prischar.numpch LIKE '%MA%'
                           OR prischar.numpch LIKE '%RE%')
                      AND prischar.datepch BETWEEN ? AND ?
                      AND prischar.matricule = adherent.matricule
                      AND adherent.polrempl = police.polrempl
                    GROUP BY adherent.numfam, prischar.datepch
                ) AS TABLEPRISCHAR ON adherent.numfam = TABLEPRISCHAR.numfam
                WHERE adherent.numembr = 1
                LIMIT ?
            ";

            $params = [$start, $end, $limit];
            $rows = DB::select($sql, $params);

            $normalized = array_map(fn($r) => (array)$r, $rows);
            $normalized = array_slice($normalized, 0, $limit);

            $human = "État de consommation prises en charge (dentaire, optique, maternité, rééducation) du $start au $end.";

            return $this->formatResult(
                $normalized,
                'conso_prises_charge',
                $human
            );
        } catch (\Throwable $e) {
            return [
                'intent' => 'conso_prises_charge',
                'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false
            ];
        }
    }

    /**
     * Centres éditant les bons les nuits (entre 00:00-06:00 et 20:00-23:59).
     */
    public function queryBonsNuit(string $start, string $end, int $limit = 100): array
    {
        try {
            $sql = "
                SELECT
                    presta.codpresta,
                    presta.nompresta,
                    presta.tel,
                    RIGHT(bon.datebon, 8) AS heure,
                    bon.numbon,
                    bon.matricule,
                    client.nomcli,
                    adherent.nomassure,
                    adherent.tel
                FROM presta, bon, adherent, police, client
                WHERE RIGHT(bon.datebon, 8)
                  AND bon.annule = false
                  AND (LEFT(RIGHT(bon.datebon, 8), 2) <= '06'
                       OR LEFT(RIGHT(bon.datebon, 8), 2) >= '20')
                  AND DATE(bon.datebon) BETWEEN ? AND ?
                  AND presta.codpresta = bon.codpresta
                  AND bon.matricule = adherent.matricule
                  AND adherent.polrempl = police.polrempl
                  AND police.numcli = client.numcli
                ORDER BY bon.datebon DESC
                LIMIT ?
            ";

            $params = [$start, $end, $limit];
            $rows = DB::select($sql, $params);

            $normalized = array_map(fn($r) => (array)$r, $rows);
            $normalized = array_slice($normalized, 0, $limit);

            $human = "Centres éditant les bons les nuits (00:00-06:00 et 20:00-23:59) du $start au $end.";

            return $this->formatResult(
                $normalized,
                'bons_nuit',
                $human
            );
        } catch (\Throwable $e) {
            return [
                'intent' => 'bons_nuit',
                'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false
            ];
        }
    }

    /**
     * Enfants ayant effectué une consultation prénatale par période.
     */
    /**
     * Gros consommateurs en pharmacie par montant minimum SANS pathologie déclarée.
     */
    public function queryGrosConsommateursPharmacieParMontantSansPathologie(string $start, string $end, float $montantMin = 200000, int $limit = 100): array
    {
        try {
            $sql = "
                SELECT
                    adherent.matricule,
                    adherent.nomassure,
                    CONSOFAMILLE.numfam,
                    CONSOFAMILLE.numcli,
                    CONSOFAMILLE.nomcli,
                    CONSOFAMILLE.MTSOGEMAD
                FROM adherent
                INNER JOIN (
                    SELECT
                        adherent.numfam,
                        client.numcli,
                        client.nomcli,
                        SUM(medicservis.partsogemad) AS MTSOGEMAD
                    FROM medicservis, adherent, police, client
                    WHERE medicservis.matricule = adherent.matricule
                      AND adherent.polrempl = police.polrempl
                      AND police.numcli = client.numcli
                      AND medicservis.annule = false
                      AND DATE(medicservis.dateservi) BETWEEN ? AND ?
                      AND adherent.matricule NOT IN (SELECT matricule FROM patho_declare)
                    GROUP BY adherent.numfam, client.numcli, client.nomcli
                ) AS CONSOFAMILLE ON adherent.numfam = CONSOFAMILLE.numfam
                WHERE adherent.numembr = 1
                  AND CONSOFAMILLE.MTSOGEMAD >= ?
                  AND CONSOFAMILLE.numcli <> 1
                  AND CONSOFAMILLE.numcli <> 74
                ORDER BY CONSOFAMILLE.MTSOGEMAD DESC
                LIMIT ?
            ";

            $params = [$start, $end, $montantMin, $limit];
            $rows = DB::select($sql, $params);

            $normalized = array_map(fn($r) => (array)$r, $rows);
            $normalized = array_slice($normalized, 0, $limit);

            // Deuxième requête : médicaments consommés par ces gros consommateurs (sans pathologie)
            // Optimisée : réduction nidification + DISTINCT + LIMIT 50 pour performance
            $medocsSql = "
                SELECT DISTINCT pp.pr_nom, pp.pu, COALESCE(presc.qte, 0) as qte
                FROM pharmaprod pp
                LEFT JOIN prescriptions presc ON pp.pr_code = presc.pr_code
                WHERE pp.pr_code IN (
                    SELECT dm.pr_code FROM detailmedics dm
                    WHERE dm.numbon IN (
                        SELECT DISTINCT ms.numbon FROM medicservis ms
                        INNER JOIN adherent a ON ms.matricule = a.matricule
                        WHERE ms.annule = false AND a.numembr = 1
                        AND a.matricule NOT IN (SELECT matricule FROM patho_declare)
                        AND EXISTS (SELECT 1 FROM police p WHERE p.polrempl = a.polrempl AND p.numcli NOT IN (1, 74))
                        AND DATE(ms.dateservi) BETWEEN ? AND ?
                        AND (SELECT COALESCE(SUM(ms2.partsogemad), 0) FROM medicservis ms2
                            WHERE ms2.matricule = ms.matricule AND ms2.annule = false AND DATE(ms2.dateservi) BETWEEN ? AND ?) >= ?
                    )
                )
                ORDER BY pp.pr_nom LIMIT ?
            ";

            $medocsLimit = 50; // Limiter pour performance sur longues périodes
            $medocsRows = DB::select($medocsSql, [$start, $end, $start, $end, $montantMin, $medocsLimit]);
            $medocsNormalized = array_map(fn($r) => (array)$r, $medocsRows);

            $montantFormate = number_format($montantMin, 0, ',', ' ');
            $human = "Gros consommateurs en pharmacie (≥ {$montantFormate} FCFA) SANS pathologie déclarée du $start au $end.";

            if (!empty($medocsNormalized)) {
                $apercuMedocs = array_slice(array_map(fn($m) => $m['pr_nom'] ?? reset($m), $medocsNormalized), 0, 5);
                $human .= "\n\nTop médicaments consommés : " . implode(', ', $apercuMedocs);
                if (count($medocsNormalized) > 5) {
                    $human .= '…';
                }
            }

            return [
                'intent' => 'gros_consommateurs_pharmacie_par_montant_sans_pathologie',
                'human' => $human,
                'rows' => $normalized,
                'reliable' => true,
                'full_rows' => $normalized,
                'total_rows' => count($normalized),
                'has_more' => false,
                'medicaments' => $medocsNormalized,
                'summary' => [
                    'nb_familles' => count($normalized),
                    'nb_medicaments' => count($medocsNormalized),
                ],
            ];
        } catch (\Exception $e) {
            return [
                'intent' => 'gros_consommateurs_pharmacie_par_montant_sans_pathologie',
                'human' => 'Erreur lors de la récupération des gros consommateurs en pharmacie sans pathologie.',
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Consommation mensuelle par assuré sans pathologie déclarée (par mois).
     */
    public function queryConsommationSansPathologieParMois(string $start, string $end, int $limit = 500): array
    {
        try {
            $sql = "
                SELECT
                    a.matricule,
                    a.nomassure,
                    a.numfam,
                    c.nomcli,
                    DATE_FORMAT(ms.dateservi, '%Y-%m') AS mois,
                    SUM(ms.partsogemad) AS MTSOGEMAD,
                    COUNT(ms.numbon) AS NB_BONS
                FROM medicservis ms
                INNER JOIN adherent a ON ms.matricule = a.matricule
                INNER JOIN police p ON a.polrempl = p.polrempl
                INNER JOIN client c ON p.numcli = c.numcli
                WHERE ms.annule = false
                  AND DATE(ms.dateservi) BETWEEN ? AND ?
                  AND a.matricule NOT IN (SELECT matricule FROM patho_declare)
                GROUP BY a.matricule, a.nomassure, a.numfam, c.nomcli, mois
                ORDER BY MTSOGEMAD DESC
                LIMIT ?
            ";

            $rows = DB::select($sql, [$start, $end, $limit]);
            $normalized = array_map(fn($r) => (array)$r, $rows);

            $human = "Consommation mensuelle par assuré sans pathologie (toutes polices) du $start au $end.";
            if (!empty($normalized)) {
                $apercu = array_slice($normalized, 0, 3);
                $examples = array_map(fn($r) => ($r['matricule'] ?? '') . ' | ' . ($r['mois'] ?? '') . ' | ' . number_format((float)($r['MTSOGEMAD'] ?? 0), 0, ',', ' ') . ' FCFA', $apercu);
                $human .= "\n" . count($normalized) . " lignes affichées (limite $limit).";
                $human .= "\nExemples: " . implode(' ; ', $examples);
            }

            return [
                'intent' => 'consommation_sans_pathologie_mensuelle',
                'human' => $human,
                'rows' => $normalized,
                'reliable' => true,
                'full_rows' => $normalized,
                'total_rows' => count($normalized),
                'has_more' => count($normalized) >= $limit,
            ];
        } catch (\Exception $e) {
            return [
                'intent' => 'consommation_sans_pathologie_mensuelle',
                'human' => 'Erreur lors du calcul de la consommation mensuelle sans pathologie : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Occurrence des pathologies par client et période (assuré principal seulement).
     */
    public function queryOccurrencesPathologiesParClient(string $start, string $end, int $numcli, int $limit = 200): array
    {
        try {
            $sql = "
                SELECT
                    c.nomcli,
                    tp.typat,
                    tp.libtypat,
                    COUNT(*) AS Nbre
                FROM police p
                INNER JOIN client c ON p.numcli = c.numcli
                INNER JOIN adherent a ON p.polrempl = a.polrempl
                INNER JOIN bon b ON a.matricule = b.matricule
                INNER JOIN soin s ON b.numbon = s.numbon
                INNER JOIN pathologie pa ON s.codeaff = pa.codpat
                INNER JOIN typathologie tp ON pa.typat = tp.typat
                WHERE p.numcli = ?
                  AND a.numembr = 1
                  AND b.annule = false
                  AND DATE(s.datesoin) BETWEEN ? AND ?
                GROUP BY c.nomcli, tp.typat, tp.libtypat
                ORDER BY Nbre DESC
                LIMIT ?
            ";

            $rows = DB::select($sql, [$numcli, $start, $end, $limit]);
            $normalized = array_map(fn($r) => (array)$r, $rows);

            $clientName = !empty($normalized) ? ($normalized[0]['nomcli'] ?? '') : '';
            $human = "Occurrences des pathologies pour le client $numcli" . ($clientName ? " ($clientName)" : '') . " (assuré principal) du $start au $end.";
            if (!empty($normalized)) {
                $examples = array_slice($normalized, 0, 3);
                $labels = array_map(fn($r) => ($r['libtypat'] ?? $r['typat'] ?? '-') . ' : ' . ($r['Nbre'] ?? 0), $examples);
                $human .= "\n" . count($normalized) . " lignes (limite $limit). Exemples : " . implode(' ; ', $labels);
            }

            return [
                'intent' => 'occurrences_pathologies_client',
                'human' => $human,
                'rows' => $normalized,
                'reliable' => true,
                'full_rows' => $normalized,
                'total_rows' => count($normalized),
                'has_more' => count($normalized) >= $limit,
                'meta' => [
                    'numcli' => $numcli,
                    'start' => $start,
                    'end' => $end,
                ],
            ];
        } catch (\Exception $e) {
            return [
                'intent' => 'occurrences_pathologies_client',
                'human' => 'Erreur lors du calcul des occurrences de pathologies : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false,
            ];
        }
    }

    /**
     * Occurrence des pathologies par client et période (tous les bénéficiaires : assurés, adhérents et bénéficiaires).
     */
    public function queryOccurrencesPathologiesParClientTousBeneficiaires(string $start, string $end, int $numcli, int $limit = 200): array
    {
        try {
            $sql = "
                SELECT
                    c.nomcli,
                    tp.typat,
                    tp.libtypat,
                    COUNT(tp.libtypat) AS Nbre
                FROM police p
                INNER JOIN client c ON p.numcli = c.numcli
                INNER JOIN adherent a ON p.polrempl = a.polrempl
                INNER JOIN bon b ON a.matricule = b.matricule
                INNER JOIN soin s ON b.numbon = s.numbon
                INNER JOIN pathologie pa ON s.codeaff = pa.codpat
                INNER JOIN typathologie tp ON pa.typat = tp.typat
                WHERE p.numcli = ?
                  AND b.annule = false
                  AND DATE(s.datesoin) BETWEEN ? AND ?
                GROUP BY c.nomcli, tp.typat, tp.libtypat
                ORDER BY Nbre DESC
                LIMIT ?
            ";

            $rows = DB::select($sql, [$numcli, $start, $end, $limit]);
            $normalized = array_map(fn($r) => (array)$r, $rows);

            $clientName = !empty($normalized) ? ($normalized[0]['nomcli'] ?? '') : '';
            $human = "Occurrences des pathologies pour le client $numcli" . ($clientName ? " ($clientName)" : '') . " (tous bénéficiaires) du $start au $end.";
            if (!empty($normalized)) {
                $examples = array_slice($normalized, 0, 3);
                $labels = array_map(fn($r) => ($r['libtypat'] ?? $r['typat'] ?? '-') . ' : ' . ($r['Nbre'] ?? 0), $examples);
                $human .= "\n" . count($normalized) . " lignes (limite $limit). Exemples : " . implode(' ; ', $labels);
            }

            return [
                'intent' => 'occurrences_pathologies_client_tous_beneficiaires',
                'human' => $human,
                'rows' => $normalized,
                'reliable' => true,
                'full_rows' => $normalized,
                'total_rows' => count($normalized),
                'has_more' => count($normalized) >= $limit,
                'meta' => [
                    'numcli' => $numcli,
                    'start' => $start,
                    'end' => $end,
                ],
            ];
        } catch (\Exception $e) {
            return [
                'intent' => 'occurrences_pathologies_client_tous_beneficiaires',
                'human' => 'Erreur lors du calcul des occurrences de pathologies (tous bénéficiaires) : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Nombre de bénéficiaires par filiation et produit ayant consommé.
     */
    public function queryBeneficiairesParFiliationProduit(string $start, string $end, int $numcli, string $codprod, int $codefiliation): array
    {
        try {
            $sql = "
                SELECT
                    COUNT(DISTINCT d.matricule) AS NOMBRE,
                    SUM(d.montremb) AS MTREMBOURSE,
                    SUM(d.montexcl) AS MTEXCLU
                FROM police p
                INNER JOIN adherent a ON p.polrempl = a.polrempl
                INNER JOIN decompt d ON a.matricule = d.matricule
                WHERE p.numcli = ?
                  AND a.codprod = ?
                  AND a.codefiliation = ?
                  AND DATE(d.datsoin) BETWEEN ? AND ?
            ";

            $rows = DB::select($sql, [$numcli, $codprod, $codefiliation, $start, $end]);
            $normalized = array_map(fn($r) => (array)$r, $rows);

            $nombre = !empty($normalized[0]['NOMBRE']) ? (int)$normalized[0]['NOMBRE'] : 0;
            $mtrembourse = !empty($normalized[0]['MTREMBOURSE']) ? (float)$normalized[0]['MTREMBOURSE'] : 0;
            $mtexclu = !empty($normalized[0]['MTEXCLU']) ? (float)$normalized[0]['MTEXCLU'] : 0;

            $human = "Bénéficiaires par filiation (code $codefiliation) et produit ($codprod) du $start au $end pour le client $numcli.\n";
            $human .= "Nombre de bénéficiaires : $nombre • Montant remboursé : " . number_format($mtrembourse, 0, ',', ' ') . " FCFA • Montant exclu : " . number_format($mtexclu, 0, ',', ' ') . " FCFA";

            return [
                'intent' => 'beneficiaires_filiation_produit',
                'human' => $human,
                'rows' => $normalized,
                'reliable' => true,
                'full_rows' => $normalized,
                'total_rows' => 1,
                'meta' => [
                    'numcli' => $numcli,
                    'codprod' => $codprod,
                    'codefiliation' => $codefiliation,
                    'start' => $start,
                    'end' => $end,
                    'nombre' => $nombre,
                    'mtrembourse' => $mtrembourse,
                    'mtexclu' => $mtexclu,
                ],
            ];
        } catch (\Exception $e) {
            return [
                'intent' => 'beneficiaires_filiation_produit',
                'human' => 'Erreur lors du calcul des bénéficiaires par filiation et produit : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Consommation par garantie pour un prestataire spécifique (assuré principal).
     * Basé sur la requête SQL fournie par l'utilisateur.
     */
    public function queryConsommationParGarantiePrestataire(string $start, string $end, int $numcli, string $codpresta, int $limit = 100): array
    {
        try {
            $sql = "
                SELECT
                    adherent.nomassure,
                    TABLEFETCH.numfam,
                    TABLEFETCH.libgaran,
                    TABLEFETCH.MONTCONSO
                FROM adherent
                INNER JOIN (
                    SELECT
                        adherent.numfam,
                        adherent.nomassure,
                        garantie.libgaran,
                        SUM(decompt.montremb) AS MONTCONSO
                    FROM police, adherent, decompt, garantie
                    WHERE police.numcli = ?
                      AND police.polrempl = adherent.polrempl
                      AND adherent.matricule = decompt.matricule
                      AND DATE(decompt.datsoin) BETWEEN ? AND ?
                      AND decompt.codpresta = ?
                      AND decompt.codgaran = garantie.codgaran
                    GROUP BY adherent.numfam, adherent.nomassure, garantie.libgaran
                    ORDER BY MONTCONSO DESC
                    LIMIT ?
                ) AS TABLEFETCH ON adherent.numfam = TABLEFETCH.numfam
                WHERE adherent.numembr = 1
                ORDER BY TABLEFETCH.numfam, TABLEFETCH.MONTCONSO DESC
            ";

            $rows = DB::select($sql, [$numcli, $start, $end, $codpresta, $limit]);
            $normalized = array_map(fn($r) => (array)$r, $rows);

            $human = "Consommation par garantie du prestataire ($codpresta) du $start au $end pour le client $numcli (assuré principal).";
            if (!empty($normalized)) {
                $examples = array_slice($normalized, 0, 3);
                $labels = array_map(fn($r) => ($r['libgaran'] ?? '-') . ' : ' . number_format($r['MONTCONSO'] ?? 0, 0, ',', ' ') . ' FCFA', $examples);
                $human .= "\n" . count($normalized) . " lignes (limite $limit). Exemples : " . implode(' ; ', $labels);
            }

            return [
                'intent' => 'consommation_par_garantie_prestataire',
                'human' => $human,
                'rows' => $normalized,
                'reliable' => true,
                'full_rows' => $normalized,
                'total_rows' => count($normalized),
                'has_more' => count($normalized) >= $limit,
                'meta' => [
                    'numcli' => $numcli,
                    'codpresta' => $codpresta,
                    'start' => $start,
                    'end' => $end,
                ],
            ];
        } catch (\Exception $e) {
            return [
                'intent' => 'consommation_par_garantie_prestataire',
                'human' => 'Erreur lors du calcul de la consommation par garantie et prestataire : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Consommation par actes (types d'actes) pour un prestataire donné
     */
    public function queryConsommationParActesPrestataire(string $start, string $end, string $codpresta, int $limit = 100): array
    {
        try {
            $sql = "
                SELECT
                    LEFT(decompt.numbon, 3) AS type_acte,
                    SUM(decompt.montsoin) AS MONTANTSOIN,
                    SUM(decompt.montremb) AS MONTANTREMB,
                    COUNT(*) AS nb_actes
                FROM decompt
                WHERE DATE(decompt.datsoin) BETWEEN ? AND ?
                  AND decompt.codpresta = ?
                GROUP BY LEFT(decompt.numbon, 3)
                ORDER BY MONTANTSOIN DESC
                LIMIT ?
            ";

            $rows = DB::select($sql, [$start, $end, $codpresta, $limit]);
            $normalized = array_map(fn($r) => (array)$r, $rows);

            $human = "Consommation par types d'actes du prestataire ($codpresta) du $start au $end.";
            if (!empty($normalized)) {
                $examples = array_slice($normalized, 0, 3);
                $labels = array_map(fn($r) => ($r['type_acte'] ?? '-') . ' : ' . number_format($r['MONTANTSOIN'] ?? 0, 0, ',', ' ') . ' FCFA (remb: ' . number_format($r['MONTANTREMB'] ?? 0, 0, ',', ' ') . ')', $examples);
                $human .= "\n" . count($normalized) . " types d'actes (limite $limit). Exemples : " . implode(' ; ', $labels);
            }

            return [
                'intent' => 'consommation_par_actes_prestataire',
                'human' => $human,
                'rows' => $normalized,
                'reliable' => true,
                'full_rows' => $normalized,
                'total_rows' => count($normalized),
                'has_more' => count($normalized) >= $limit,
                'meta' => [
                    'codpresta' => $codpresta,
                    'start' => $start,
                    'end' => $end,
                ],
            ];
        } catch (\Exception $e) {
            return [
                'intent' => 'consommation_par_actes_prestataire',
                'human' => 'Erreur lors du calcul de la consommation par actes et prestataire : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Gros consommateurs en pharmacie par montant minimum.
     */
    public function queryGrosConsommateursPharmacieParMontant(string $start, string $end, float $montantMin = 200000, int $limit = 100): array
    {
        try {
            $sql = "
                SELECT
                    adherent.matricule,
                    adherent.nomassure,
                    CONSOFAMILLE.numfam,
                    CONSOFAMILLE.numcli,
                    CONSOFAMILLE.nomcli,
                    CONSOFAMILLE.MTSOGEMAD
                FROM adherent
                INNER JOIN (
                    SELECT
                        adherent.numfam,
                        client.numcli,
                        client.nomcli,
                        SUM(medicservis.partsogemad) AS MTSOGEMAD
                    FROM medicservis, adherent, police, client
                    WHERE medicservis.matricule = adherent.matricule
                      AND adherent.polrempl = police.polrempl
                      AND police.numcli = client.numcli
                      AND medicservis.annule = false
                      AND DATE(medicservis.dateservi) BETWEEN ? AND ?
                    GROUP BY adherent.numfam, client.numcli, client.nomcli
                ) AS CONSOFAMILLE ON adherent.numfam = CONSOFAMILLE.numfam
                WHERE adherent.numembr = 1
                  AND CONSOFAMILLE.MTSOGEMAD >= ?
                  AND CONSOFAMILLE.numcli <> 1
                  AND CONSOFAMILLE.numcli <> 74
                ORDER BY CONSOFAMILLE.MTSOGEMAD DESC
                LIMIT ?
            ";

            $params = [$start, $end, $montantMin, $limit];
            $rows = DB::select($sql, $params);

            $normalized = array_map(fn($r) => (array)$r, $rows);
            $normalized = array_slice($normalized, 0, $limit);

            // Deuxième requête : lister les médicaments consommés par ces gros consommateurs
            // Optimisée : réduction nidification + DISTINCT + LIMIT 50 pour performance
            $medocsSql = "
                SELECT DISTINCT pp.pr_nom, pp.pu, COALESCE(presc.qte, 0) as qte
                FROM pharmaprod pp
                LEFT JOIN prescriptions presc ON pp.pr_code = presc.pr_code
                WHERE pp.pr_code IN (
                    SELECT dm.pr_code FROM detailmedics dm
                    WHERE dm.numbon IN (
                        SELECT DISTINCT ms.numbon FROM medicservis ms
                        INNER JOIN adherent a ON ms.matricule = a.matricule
                        WHERE ms.annule = false AND a.numembr = 1
                        AND EXISTS (SELECT 1 FROM police p WHERE p.polrempl = a.polrempl AND p.numcli NOT IN (1, 74))
                        AND DATE(ms.dateservi) BETWEEN ? AND ?
                        AND (SELECT COALESCE(SUM(ms2.partsogemad), 0) FROM medicservis ms2
                            WHERE ms2.matricule = ms.matricule AND ms2.annule = false AND DATE(ms2.dateservi) BETWEEN ? AND ?) >= ?
                    )
                )
                ORDER BY pp.pr_nom LIMIT ?
            ";

            $medocsLimit = 500; // Limiter pour performance sur longues périodes
            $medocsRows = DB::select($medocsSql, [$start, $end, $start, $end, $montantMin, $medocsLimit]);
            $medocsNormalized = array_map(fn($r) => (array)$r, $medocsRows);

            $montantFormate = number_format($montantMin, 0, ',', ' ');
            $human = "Gros consommateurs en pharmacie (≥ {$montantFormate} FCFA) du $start au $end.";

            if (!empty($medocsNormalized)) {
                $apercuMedocs = array_slice(array_map(fn($m) => $m['pr_nom'] ?? reset($m), $medocsNormalized), 0, 5);
                $human .= "\n\nTop médicaments consommés : " . implode(', ', $apercuMedocs);
                if (count($medocsNormalized) > 5) {
                    $human .= '…';
                }
            }

            return [
                'intent' => 'gros_consommateurs_pharmacie_par_montant',
                'human' => $human,
                'rows' => $normalized,
                'reliable' => true,
                'full_rows' => $normalized,
                'total_rows' => count($normalized),
                'has_more' => false,
                'medicaments' => $medocsNormalized,
                'summary' => [
                    'nb_familles' => count($normalized),
                    'nb_medicaments' => count($medocsNormalized),
                ],
            ];
        } catch (\Exception $e) {
            return [
                'intent' => 'gros_consommateurs_pharmacie_par_montant',
                'human' => 'Erreur lors de la récupération des gros consommateurs en pharmacie.',
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Nombre de fois qu'un assuré a pris des médicaments en pharmacie sur une période.
     * Compte le nombre de services pharmacie (bons) par matricule.
     */
    public function queryFrequencePrisesMedicaments(string $start, string $end, int $page = 1, int $perPage = 1500): array
    {
        try {
            // Requête pour compter le total de résultats
            $countSql = "
                SELECT COUNT(DISTINCT adherent.matricule) as total
                FROM client, police, adherent, medicservis
                WHERE client.numcli = police.numcli
                  AND police.polrempl = adherent.polrempl
                  AND adherent.matricule = medicservis.matricule
                  AND DATE(medicservis.dateservi) BETWEEN ? AND ?
                  AND medicservis.annule = false
            ";
            $countResult = DB::select($countSql, [$start, $end]);
            $totalRows = $countResult[0]->total ?? 0;

            // Calcul de la pagination
            $offset = ($page - 1) * $perPage;
            $totalPages = ceil($totalRows / $perPage);

            // Requête avec pagination
            $sql = "
                SELECT
                    adherent.matricule,
                    adherent.nomassure,
                    client.nomcli,
                    COUNT(medicservis.matricule) AS NOMBRE
                FROM client, police, adherent, medicservis
                WHERE client.numcli = police.numcli
                  AND police.polrempl = adherent.polrempl
                  AND adherent.matricule = medicservis.matricule
                  AND DATE(medicservis.dateservi) BETWEEN ? AND ?
                  AND medicservis.annule = false
                GROUP BY adherent.matricule, adherent.nomassure, client.nomcli
                ORDER BY NOMBRE DESC
                LIMIT ? OFFSET ?
            ";

            $params = [$start, $end, $perPage, $offset];
            $rows = DB::select($sql, $params);

            $normalized = array_map(fn($r) => (array)$r, $rows);

            $human = "Fréquence de prises de médicaments en pharmacie du $start au $end.\n";
            $human .= "Page $page sur $totalPages | " . count($normalized) . " résultats affichés sur $totalRows total.";

            return [
                'intent' => 'frequence_prises_medicaments',
                'human' => $human,
                'rows' => $normalized,
                'reliable' => true,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total_rows' => $totalRows,
                    'total_pages' => $totalPages,
                    'has_next' => $page < $totalPages,
                    'has_previous' => $page > 1,
                    'offset' => $offset,
                ],
                'has_more' => $page < $totalPages,
            ];
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('queryFrequencePrisesMedicaments error: ' . $e->getMessage());
            return [
                'intent' => 'frequence_prises_medicaments',
                'human' => 'Erreur lors du calcul de la fréquence des prises de médicaments : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function queryEnfantsConsultationPrenatale(string $start, string $end, int $limit = 100): array
    {
        try {
            $sql = "
                SELECT
                    adherent.matricule,
                    adherent.nomassure,
                    presta.codpresta,
                    presta.nompresta
                FROM adherent
                INNER JOIN soin ON soin.matricule = adherent.matricule
                INNER JOIN bon ON bon.numbon = soin.numbon
                INNER JOIN presta ON presta.codpresta = bon.codpresta
                WHERE soin.codeaff = 'S136'
                  AND (adherent.codefiliation = 3
                       OR adherent.codefiliation = 4
                       OR adherent.codefiliation = 5)
                  AND adherent.suspendu = 0
                  AND bon.annule = false
                  AND DATE(soin.datesoin) BETWEEN ? AND ?
                ORDER BY adherent.matricule, presta.codpresta
                LIMIT ?
            ";

            $params = [$start, $end, $limit];
            $rows = DB::select($sql, $params);

            $normalized = array_map(fn($r) => (array)$r, $rows);
            $normalized = array_slice($normalized, 0, $limit);

            $human = "Enfants ayant effectué une consultation prénatale du $start au $end.";

            return $this->formatResult(
                $normalized,
                'enfants_consultation_prenatale',
                $human
            );
        } catch (\Throwable $e) {
            return [
                'intent' => 'enfants_consultation_prenatale',
                'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false
            ];
        }
    }

    /**
     * Handle the incoming user message and return database-driven answer.
     * Enhanced AI-like conversation with natural language understanding.
     *
     * @param string $message Le message de l'utilisateur
     * @param mixed $user L'utilisateur (optionnel)
     * @param bool $attachPdf Si on doit attacher un PDF (par défaut true)
     * @param string|null $systemPrompt Le prompt système pour guider l'IA (optionnel)
     * @param array $history L'historique de conversation pour contexte (optionnel)
     * @return array
     */
    public function handle(string $message, $user = null, bool $attachPdf = true, ?string $systemPrompt = null, array $history = []): array
    {
        $text = mb_strtolower(trim($message));
        $originalMessage = $message;

        // Si un historique de conversation est fourni, on peut l'utiliser pour améliorer la compréhension
        // Pour l'instant, on conserve la logique existante mais on peut étendre avec l'historique
        $contextFromHistory = $this->extractContextFromHistory($history);

        // Detect intent with improved pattern matching
        $intent = $this->detectIntent($text);
        $period = $this->detectPeriod($text);

        // Pre-resolve commonly used columns from models/schema to adapt queries across installations
        $resolved = [];
        $resolved['adherent_matricule'] = $this->resolveColumnFromCandidates('adherent', ['matricule', 'id', 'idmembre']);
        $resolved['adherent_nom'] = $this->resolveColumnFromCandidates('adherent', ['nomassure', 'nom', 'nom_assure']);
        $resolved['bon_date'] = $this->resolveColumnFromCandidates('bon', ['datebon', 'date_bon', 'date']);
        $resolved['bon_numbon'] = $this->resolveColumnFromCandidates('bon', ['numbon', 'numbon', 'numbonpresta']);
        $resolved['bon_codpresta'] = $this->resolveColumnFromCandidates('bon', ['codpresta', 'codpresta', 'codepresta']);
        $resolved['bon_partsog'] = $this->resolveColumnFromCandidates('bon', ['partsog', 'partsogg', 'partsogt']);
        $resolved['session_heure'] = $this->resolveColumnFromCandidates('session_utilisa', ['heure', 'last_activity', 'created_at']);
        $resolved['session_codpresta'] = $this->resolveColumnFromCandidates('session_utilisa', ['codpresta', 'codpresta']);

        // Route to appropriate handler based on detected intent
        $result = null;
        switch ($intent) {
            case 'multi_providers':
                $result = $this->handleMultiProviders($text, $period, $resolved);
                break;
            case 'too_many_consults':
                $result = $this->handleTooManyConsults($text, $period, $resolved, $originalMessage);
                break;
            case 'prestataires_presence':
                $result = $this->handlePrestatairesPresence($text, $resolved, $period);
                break;
            case 'factures_count':
                $result = $this->handleFacturesCount($text, $period, $resolved);
                break;
            case 'cheques_by_bank':
                $result = $this->handleChequesByBank($text, $period, $resolved);
                break;
            case 'consommation_trop':
                $result = $this->handleConsommationTrop($text, $period, $resolved, $originalMessage);
                break;
            case 'prestataires_bon_volume':
                $result = $this->handlePrestatairesBonVolume($text, $period, $resolved);
                break;
            case 'siege_users_sessions':
                $result = $this->handleSiegeUsersSessions($text, $period, $resolved);
                break;
            case 'jours_feries_info':
                $result = $this->handleJoursFeriesInfo($text, $period);
                break;
            case 'contact_email_info':
                $result = $this->handleContactEmailInfo($text, $period);
                break;
            case 'adherent_info':
                $result = $this->handleAdherentInfo($text, $resolved);
                break;
            case 'adherent_consultations':
                $result = $this->handleAdherentConsultations($text, $period, $resolved);
                break;
            case 'adherent_famille':
                $result = $this->handleAdherentFamille($text, $resolved);
                break;
            case 'pharmacie_garde':
                $result = $this->handlePharmacieGarde($text, $period, $resolved);
                break;
            case 'centres_conventionnes':
                $result = $this->handleCentresConventionnes($text, $resolved);
                break;
            case 'bons_annules':
                $result = $this->handleBonsAnnules($text, $period, $resolved);
                break;
            case 'adherents_inactifs':
                $result = $this->handleAdherentsInactifs($text, $period, $resolved);
                break;
            case 'alert_plafond':
                $result = $this->handleAlertPlafond($text, $period, $resolved);
                break;
            case 'repartition_depenses':
                $result = $this->handleRepartitionDepenses($text, $period, $resolved);
                break;
            case 'nouveaux_prestataires':
                $result = $this->handleNouveauxPrestataires($text, $period, $resolved);
                break;
            case 'motifs_retrait_analyse':
                $result = $this->handleMotifsRetraitAnalyse($text, $period, $resolved);
                break;
            case 'signaux_faibles_retrait':
                $result = $this->handleSignauxFaiblesRetrait($text, $period, $resolved);
                break;
            case 'surconsommation_pharma':
                $result = $this->handleSurconsommationPharma($text, $period, $resolved);
                break;
            case 'hospitalisations_risque':
                $result = $this->handleHospitalisationsRisque($text, $period, $resolved);
                break;
            case 'conformite_dentaire':
                $result = $this->handleConformiteDentaire($text, $period, $resolved);
                break;
            case 'anomalies_medicales':
                $result = $this->handleAnomaliesMedicales($text, $period, $resolved);
                break;
            case 'optimisation_reseaux':
                $result = $this->handleOptimisationReseaux($text, $period, $resolved);
                break;
            case 'occurrences_pathologies_client':
                if (empty($period['start']) || empty($period['end'])) {
                    return [
                        'intent' => 'occurrences_pathologies_client',
                        'human' => "Merci de préciser la période (ex: 'du 01/07/2017 au 30/06/2018').",
                        'rows' => [],
                        'reliable' => false,
                        'needs_period' => true,
                    ];
                }
                $numcli = null;
                // Essayer d'abord avec le numéro de client (ex: "client 134")
                if (preg_match('/client\s*(\d+)/i', $text, $m)) {
                    $numcli = (int)$m[1];
                } else {
                    // Sinon chercher par nom de client (ex: "MUSANTCI")
                    // Extraire les mots en majuscules (potentiellement le nom du client)
                    if (preg_match('/\b([A-Z][A-Z\s\-]{2,})\b/u', $originalMessage, $m)) {
                        $nomClient = trim($m[1]);
                        try {
                            $clientResult = DB::select("SELECT numcli FROM client WHERE UPPER(nomcli) LIKE ?", ['%' . strtoupper($nomClient) . '%']);
                            if (!empty($clientResult)) {
                                $numcli = $clientResult[0]->numcli;
                            }
                        } catch (\Exception $e) {
                            // Si erreur lors de la recherche, on ignore
                        }
                    }
                }
                if ($numcli === null) {
                    return [
                        'intent' => 'occurrences_pathologies_client',
                        'human' => "Merci d'indiquer le numéro ou le nom du client (ex: 'client 134' ou 'MUSANTCI').",
                        'rows' => [],
                        'reliable' => false,
                        'needs_client' => true,
                    ];
                }
                $result = $this->queryOccurrencesPathologiesParClient($period['start'], $period['end'], $numcli);
                break;
            case 'occurrences_pathologies_client_tous_beneficiaires':
                if (empty($period['start']) || empty($period['end'])) {
                    return [
                        'intent' => 'occurrences_pathologies_client_tous_beneficiaires',
                        'human' => "Merci de préciser la période (ex: 'du 01/01/2018 au 31/12/2018').",
                        'rows' => [],
                        'reliable' => false,
                        'needs_period' => true,
                    ];
                }
                $numcli = null;
                // Essayer d'abord avec le numéro de client (ex: "client 81")
                if (preg_match('/client\s*(\d+)/i', $text, $m)) {
                    $numcli = (int)$m[1];
                } else {
                    // Sinon chercher par nom de client (ex: "MUSANTCI")
                    if (preg_match('/\b([A-Z][A-Z\s\-]{2,})\b/u', $originalMessage, $m)) {
                        $nomClient = trim($m[1]);
                        try {
                            $clientResult = DB::select("SELECT numcli FROM client WHERE UPPER(nomcli) LIKE ?", ['%' . strtoupper($nomClient) . '%']);
                            if (!empty($clientResult)) {
                                $numcli = $clientResult[0]->numcli;
                            }
                        } catch (\Exception $e) {
                            // Si erreur lors de la recherche, on ignore
                        }
                    }
                }
                if ($numcli === null) {
                    return [
                        'intent' => 'occurrences_pathologies_client_tous_beneficiaires',
                        'human' => "Merci d'indiquer le numéro ou le nom du client (ex: 'client 81' ou 'MUSANTCI').",
                        'rows' => [],
                        'reliable' => false,
                        'needs_client' => true,
                    ];
                }
                $result = $this->queryOccurrencesPathologiesParClientTousBeneficiaires($period['start'], $period['end'], $numcli);
                break;
            case 'consommation_sans_pathologie_mensuelle':
                if (empty($period['start']) || empty($period['end'])) {
                    return [
                        'intent' => 'consommation_sans_pathologie_mensuelle',
                        'human' => "Merci de préciser la période (ex: 'du 01/11/2018 au 31/03/2019').",
                        'rows' => [],
                        'reliable' => false,
                        'needs_period' => true,
                    ];
                }
                $result = $this->queryConsommationSansPathologieParMois($period['start'], $period['end']);
                break;
            case 'beneficiaires_filiation_produit':
                $numcli = null;
                $codprod = null;
                $codefiliation = null;

                // Extraire le numéro de client (ex: "client 134")
                if (preg_match('/client\s*(\d+)/i', $text, $m)) {
                    $numcli = (int)$m[1];
                } else {
                    if (preg_match('/\b([A-Z][A-Z\s\-]{2,})\b/u', $originalMessage, $m)) {
                        $nomClient = trim($m[1]);
                        try {
                            $clientResult = DB::select("SELECT numcli FROM client WHERE UPPER(nomcli) LIKE ?", ['%' . strtoupper($nomClient) . '%']);
                            if (!empty($clientResult)) {
                                $numcli = $clientResult[0]->numcli;
                            }
                        } catch (\Exception $e) {
                            // Ignorer
                        }
                    }
                }

                // Extraire le code produit (ex: "P0B016" ou "produit P0B016")
                if (preg_match('/\b(P\d[A-Z]\d{3})\b/i', $text, $m)) {
                    $codprod = strtoupper($m[1]);
                }

                // Extraire le code de filiation (ex: "filiation 1" ou juste "1")
                if (preg_match('/filiation\s*(\d)/i', $text, $m)) {
                    $codefiliation = (int)$m[1];
                } elseif (preg_match('/\bfiliation\s*(\d)\b/i', $text, $m)) {
                    $codefiliation = (int)$m[1];
                }

                $missing = [];
                if ($numcli === null) $missing[] = 'client';
                if ($codprod === null) $missing[] = 'produit';
                if ($codefiliation === null) $missing[] = 'filiation';
                if (empty($period['start']) || empty($period['end'])) $missing[] = 'période';

                if (!empty($missing)) {
                    return [
                        'intent' => 'beneficiaires_filiation_produit',
                        'human' => "Merci de préciser : " . implode(', ', $missing) . " (ex: 'client 134', 'produit P0B016', 'filiation 1', 'du 01/01/2020 au 31/12/2020').",
                        'rows' => [],
                        'reliable' => false,
                        'needs_params' => true,
                    ];
                }

                $result = $this->queryBeneficiairesParFiliationProduit($period['start'], $period['end'], $numcli, $codprod, $codefiliation);
                break;
            case 'consommation_par_garantie_prestataire':
                $numcli = null;
                $codpresta = null;

                // Extraire le numéro de client
                if (preg_match('/client\s*(\d+)/i', $text, $m)) {
                    $numcli = (int)$m[1];
                } else {
                    if (preg_match('/\b([A-Z][A-Z\s\-]{2,})\b/u', $originalMessage, $m)) {
                        $nomClient = trim($m[1]);
                        try {
                            $clientResult = DB::select("SELECT numcli FROM client WHERE UPPER(nomcli) LIKE ?", ['%' . strtoupper($nomClient) . '%']);
                            if (!empty($clientResult)) {
                                $numcli = $clientResult[0]->numcli;
                            }
                        } catch (\Exception $e) {
                            // Ignorer
                        }
                    }
                }

                // Extraire le code prestataire (ex: "S789C" ou "prestataire S789C")
                if (preg_match('/\b([A-Z]\d{3}[A-Z])\b/i', $text, $m)) {
                    $codpresta = strtoupper($m[1]);
                }

                $missing = [];
                if ($numcli === null) $missing[] = 'client';
                if ($codpresta === null) $missing[] = 'prestataire';
                if (empty($period['start']) || empty($period['end'])) $missing[] = 'période';

                if (!empty($missing)) {
                    return [
                        'intent' => 'consommation_par_garantie_prestataire',
                        'human' => "Merci de préciser : " . implode(', ', $missing) . " (ex: 'client 134', 'prestataire S789C', 'du 01/01/2021 au 17/05/2021').",
                        'rows' => [],
                        'reliable' => false,
                        'needs_params' => true,
                    ];
                }

                $result = $this->queryConsommationParGarantiePrestataire($period['start'], $period['end'], $numcli, $codpresta);
                break;
            case 'consommation_par_actes_prestataire':
                $codpresta = null;

                // Extraire le code prestataire (ex: "S789C" ou "prestataire S789C")
                if (preg_match('/\b([A-Z]\d{3}[A-Z])\b/i', $text, $m)) {
                    $codpresta = strtoupper($m[1]);
                }

                $missing = [];
                if ($codpresta === null) $missing[] = 'code prestataire';
                if (empty($period['start']) || empty($period['end'])) $missing[] = 'période';

                if (!empty($missing)) {
                    return [
                        'intent' => 'consommation_par_actes_prestataire',
                        'human' => "Merci de préciser : " . implode(', ', $missing) . " (ex: 'prestataire S789C', 'du 01/07/2024 au 31/07/2024').",
                        'rows' => [],
                        'reliable' => false,
                        'needs_params' => true,
                    ];
                }

                $result = $this->queryConsommationParActesPrestataire($period['start'], $period['end'], $codpresta);
                break;
            case 'frequence_prises_medicaments':
                // Vérifier si une période explicite a été fournie dans le message
                $hasPeriod = preg_match('/\d{4}-\d{2}-\d{2}|janvier|février|mars|avril|mai|juin|juillet|août|septembre|octobre|novembre|décembre|semaine|mois|hier|aujourd\'hui|dernier/i', $text);
                if (!$hasPeriod) {
                    return [
                        'intent' => 'frequence_prises_medicaments',
                        'human' => 'Pour obtenir la fréquence de prises de médicaments, veuillez préciser la période souhaitée (par exemple : "entre janvier et mai 2019" ou "du 01/01/2019 au 08/05/2019").',
                        'rows' => [],
                        'reliable' => false,
                        'needs_period' => true,
                    ];
                }
                $result = $this->queryFrequencePrisesMedicaments($period['start'], $period['end']);
                break;
            default:
                $result = $this->handleUnknown($text);
                break;
        }

        if ($attachPdf) {
            return $this->attachPdfIfManyRows($result);
        }

        return $result;
    }

    /**
     * Generate a PDF for a given user message on demand and return a pdf_url or error.
     */
    public function generatePdfForMessage(string $message, $user = null): array
    {
        // Run the normal handler but prevent automatic attach so we keep `full_rows` from formatResult
        $result = $this->handle($message, $user, false);

        $full = [];
        if (isset($result['full_rows']) && is_array($result['full_rows'])) {
            $full = $result['full_rows'];
        } elseif (isset($result['rows']) && is_array($result['rows'])) {
            // fallback: use returned rows (may be truncated)
            $full = $result['rows'];
        }

        if (empty($full)) {
            return ['pdf_url' => null, 'error' => 'Aucune donnée disponible pour générer le PDF.'];
        }

        try {
            $page_data = ['rows' => $full, 'title' => isset($result['intent']) ? ucfirst(str_replace('_', ' ', $result['intent'])) : 'Export'];
            $pdf = PDF::loadView('sogemad_ai.full_table_pdf', $page_data)->setPaper('a4', 'portrait');
            $dir = storage_path('app/public/sogemad_ai');
            if (!file_exists($dir)) @mkdir($dir, 0755, true);
            $filename = 'sogemad_ai_' . time() . '_' . rand(1000,9999) . '.pdf';
            $fullpath = $dir . DIRECTORY_SEPARATOR . $filename;
            $pdf->save($fullpath);
            $url = url('storage/sogemad_ai/' . $filename);
            return ['pdf_url' => $url, 'error' => null];
        } catch (\Throwable $e) {
            return ['pdf_url' => null, 'error' => $e->getMessage()];
        }
    }

    /**
     * Extract keywords from text and analyze context intelligently.
     * Returns an array with extracted keywords and their context.
     */
    protected function extractKeywords(string $text): array
    {
        // Mots vides à ignorer (stop words)
        $stopWords = [
            'le', 'la', 'les', 'un', 'une', 'des', 'de', 'du', 'et', 'ou', 'à', 'pour', 'avec', 'sur', 'dans',
            'par', 'est', 'sont', 'a', 'ont', 'être', 'avoir', 'faire', 'il', 'elle', 'ils', 'elles', 'ce', 'cette',
            'ces', 'que', 'qui', 'quoi', 'comment', 'où', 'quand', 'pourquoi', 'combien', 'quel', 'quelle',
            'quels', 'quelles', 'mon', 'ma', 'mes', 'ton', 'ta', 'tes', 'son', 'sa', 'ses', 'notre', 'votre',
            'leur', 'leurs', 'je', 'tu', 'nous', 'vous', 'ils', 'elles', 'me', 'te', 'se', 'nous', 'vous',
            'y', 'en', 'ne', 'pas', 'plus', 'très', 'trop', 'aussi', 'bien', 'mal', 'peu', 'beaucoup',
            'tout', 'tous', 'toute', 'toutes', 'autre', 'autres', 'même', 'mêmes', 'seulement', 'encore',
            'déjà', 'toujours', 'jamais', 'souvent', 'rarement', 'maintenant', 'aujourd\'hui', 'hier', 'demain',
            'ici', 'là', 'là-bas', 'comment', 'pourquoi', 'quand', 'où', 'combien'
        ];

        // Nettoyer et tokeniser le texte
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
        $words = preg_split('/\s+/', mb_strtolower(trim($text)));

        // Filtrer les mots vides et les mots trop courts
        $keywords = [];
        $context = [];

        foreach ($words as $word) {
            $word = trim($word);
            if (mb_strlen($word) >= 2 && !in_array($word, $stopWords)) {
                $keywords[] = $word;
            }
        }

        // Détecter les entités importantes (nombres, dates, etc.)
        if (preg_match_all('/\d+/', $text, $matches)) {
            $context['numbers'] = $matches[0];
        }

        // Détecter les mots-clés contextuels importants
        $importantKeywords = [
            'bénéficiaire', 'beneficiaire', 'assuré', 'assure', 'adherent', 'adhérent',
            'prestataire', 'clinique', 'pharmacie', 'établissement', 'etablissement',
            'consultation', 'examen', 'analyse', 'bon', 'facture', 'chèque', 'cheque',
            'banque', 'consommation', 'montant', 'montants', 'connecté', 'connecte', 'en ligne',
            'utilisateur', 'user', 'siège', 'siege', 'email', 'mail', 'courriel', 'contact',
            'sogemad', 'jours', 'ferié', 'ferie', 'fermeture', 'service'
        ];

        $foundImportant = [];
        foreach ($importantKeywords as $important) {
            if (stripos($text, $important) !== false) {
                $foundImportant[] = $important;
            }
        }

        return [
            'keywords' => $keywords,
            'important' => $foundImportant,
            'context' => $context,
            'original' => $text
        ];
    }

    /**
     * Detect user intent from natural language message using intelligent keyword analysis.
     */
    protected function detectIntent(string $text): string
    {
        // Extraire les mots-clés
        $analysis = $this->extractKeywords($text);
        $keywords = $analysis['keywords'];
        $important = $analysis['important'];
        $keywordsStr = implode(' ', $keywords);
        $importantStr = implode(' ', $important);

        // Score-based intent detection (plus intelligent que les patterns stricts)
        $scores = [];

        // 1. Multiple prestataires - Analyse par mots-clés
        $multiProviderKeywords = ['plusieurs', 'différents', 'multiples', 'clinique', 'pharmacie', 'prestataire', 'établissement', 'bénéficiaire', 'assuré', 'visité', 'consulté'];
        $multiProviderScore = 0;
        foreach ($multiProviderKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $multiProviderScore++;
            }
        }
        if (stripos($text, 'plusieurs') !== false && (stripos($text, 'prestataire') !== false || stripos($text, 'clinique') !== false || stripos($text, 'pharmacie') !== false)) {
            $multiProviderScore += 3;
        }
        if (stripos($text, 'bénéficiaire') !== false && (stripos($text, 'plusieurs') !== false || stripos($text, 'différents') !== false)) {
            $multiProviderScore += 2;
        }
        $scores['multi_providers'] = $multiProviderScore;

        // 2. Too many consultations - Analyse par mots-clés
        $tooManyKeywords = ['trop', 'consultation', 'examen', 'analyse', 'nombre', 'combien', 'fréquence', 'excessive', 'nombreuses', 'plusieurs'];
        $tooManyScore = 0;
        foreach ($tooManyKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $tooManyScore++;
            }
        }
        if ((stripos($text, 'trop') !== false || stripos($text, 'excessive') !== false) && (stripos($text, 'consultation') !== false || stripos($text, 'examen') !== false)) {
            $tooManyScore += 3;
        }
        if (stripos($text, 'combien') !== false && stripos($text, 'consultation') !== false) {
            $tooManyScore += 2;
        }
        $scores['too_many_consults'] = $tooManyScore;

        // 3. Prestataires connectés - Analyse par mots-clés
        $connectedKeywords = ['prestataire', 'connecté', 'connecte', 'en ligne', 'actif', 'actifs', 'actuellement', 'qui', 'est'];
        $connectedScore = 0;
        foreach ($connectedKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $connectedScore++;
            }
        }
        if (stripos($text, 'prestataire') !== false && (stripos($text, 'connecté') !== false || stripos($text, 'en ligne') !== false || stripos($text, 'actif') !== false)) {
            $connectedScore += 3;
        }
        $scores['prestataires_presence'] = $connectedScore;

        // 4. Factures - Analyse par mots-clés
        $facturesKeywords = ['facture', 'bon', 'bons', 'combien', 'nombre', 'compte', 'statistique', 'statistiques'];
        $facturesScore = 0;
        foreach ($facturesKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $facturesScore++;
            }
        }
        if ((stripos($text, 'combien') !== false || stripos($text, 'nombre') !== false) && (stripos($text, 'facture') !== false || stripos($text, 'bon') !== false)) {
            $facturesScore += 3;
        }
        $scores['factures_count'] = $facturesScore;

        // 5. Chèques - Analyse par mots-clés
        $chequesKeywords = ['chèque', 'cheque', 'chèques', 'cheques', 'banque', 'règlement', 'reglement', 'liste'];
        $chequesScore = 0;
        foreach ($chequesKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $chequesScore++;
            }
        }
        if (stripos($text, 'chèque') !== false || stripos($text, 'cheque') !== false) {
            $chequesScore += 3;
        }
        $scores['cheques_by_bank'] = $chequesScore;

        // 6. Consommation excessive - Analyse par mots-clés
        $consommationKeywords = ['consommation', 'consomme', 'trop', 'excessive', 'élevée', 'elevee', 'supérieure', 'superieure', 'bénéficiaire', 'assuré', 'montant'];
        $consommationScore = 0;
        foreach ($consommationKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $consommationScore++;
            }
        }
        if (stripos($text, 'consommation') !== false && (stripos($text, 'trop') !== false || stripos($text, 'excessive') !== false)) {
            $consommationScore += 3;
        }
        if (stripos($text, 'consomme') !== false && stripos($text, 'trop') !== false) {
            $consommationScore += 3;
        }
        $scores['consommation_trop'] = $consommationScore;

        // 7. Prestataires avec volume de bons - Analyse par mots-clés
        $volumeKeywords = ['prestataire', 'clinique', 'pharmacie', 'bon', 'bons', 'plusieurs', 'beaucoup', 'volume', 'tiré', 'tire', 'servi', 'consulté', 'consultes', 'consultés', 'fréquenté', 'frequente', 'frequenté', 'fréquentés'];
        $volumeScore = 0;
        foreach ($volumeKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $volumeScore++;
            }
        }
        if (stripos($text, 'prestataire') !== false && stripos($text, 'bon') !== false && (stripos($text, 'plusieurs') !== false || stripos($text, 'beaucoup') !== false)) {
            $volumeScore += 3;
        }
        if (preg_match('/top\s*\d+/i', $text) && stripos($text, 'presta') !== false) {
            $volumeScore += 4;
        }
        if (stripos($text, 'plus consult') !== false || stripos($text, 'plus fréquent') !== false || stripos($text, 'plus frequente') !== false || stripos($text, 'plus frequent') !== false) {
            $volumeScore += 5;
        }
        if (stripos($text, 'classement') !== false && stripos($text, 'presta') !== false) {
            $volumeScore += 3;
        }
        $scores['prestataires_bon_volume'] = $volumeScore;

        // 8. Utilisateurs du siège - Analyse par mots-clés
        $siegeKeywords = ['utilisateur', 'user', 'siège', 'siege', 'codpresta', '1'];
        $siegeScore = 0;
        foreach ($siegeKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $siegeScore++;
            }
        }
        if ((stripos($text, 'utilisateur') !== false || stripos($text, 'user') !== false) && stripos($text, 'siège') !== false) {
            $siegeScore += 3;
        }
        if (stripos($text, 'codpresta') !== false && stripos($text, '1') !== false) {
            $siegeScore += 3;
        }
        $scores['siege_users_sessions'] = $siegeScore;

        // 9. Jours fériés - Analyse par mots-clés
        $joursFeriesKeywords = ['jour', 'jours', 'ferié', 'ferie', 'fermeture', 'fermé', 'ferme', 'service', 'prise', 'charge'];
        $joursFeriesScore = 0;
        foreach ($joursFeriesKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $joursFeriesScore++;
            }
        }
        if (stripos($text, 'jour') !== false && stripos($text, 'ferié') !== false) {
            $joursFeriesScore += 3;
        }
        $scores['jours_feries_info'] = $joursFeriesScore;

        // 10. Email de contact - Analyse par mots-clés
        $emailKeywords = ['mail', 'email', 'courriel', 'adresse', 'contact', 'sogemad', 'envoyer', 'pièce', 'piece', 'jointe', 'document'];
        $emailScore = 0;
        foreach ($emailKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $emailScore++;
            }
        }
        if ((stripos($text, 'mail') !== false || stripos($text, 'email') !== false) && stripos($text, 'sogemad') !== false) {
            $emailScore += 3;
        }
        if (stripos($text, 'adresse') !== false && (stripos($text, 'mail') !== false || stripos($text, 'email') !== false)) {
            $emailScore += 2;
        }
        $scores['contact_email_info'] = $emailScore;

        // 11. Recherche par matricule - Analyse par mots-clés
        $matriculeKeywords = ['matricule', 'qui', 'est', 'c\'est', 'ce', 'informations', 'info', 'données', 'donnee', 'bénéficiaire', 'beneficiaire', 'assuré', 'assure'];
        $matriculeScore = 0;
        // Détecter un matricule dans le texte (format: S suivi de chiffres ou juste chiffres)
        if (preg_match('/\b(S\d{13,15}|\d{13,15})\b/i', $text, $matches)) {
            $matriculeScore += 5; // Score élevé si on détecte un matricule
        }
        foreach ($matriculeKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $matriculeScore++;
            }
        }
        if ((stripos($text, 'qui') !== false || stripos($text, 'c\'est') !== false || stripos($text, 'informations') !== false) && preg_match('/\b(S\d{13,15}|\d{13,15})\b/i', $text)) {
            $matriculeScore += 3;
        }
        $scores['adherent_info'] = $matriculeScore;

        // 12. Dernières consultations - Analyse par mots-clés
        $consultationsKeywords = ['consultation', 'consultations', 'dernière', 'dernieres', 'derniers', 'dernières', 'récente', 'recente', 'récents', 'recents', 'historique', 'historiques'];
        $consultationsScore = 0;
        foreach ($consultationsKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $consultationsScore++;
            }
        }
        if ((stripos($text, 'dernière') !== false || stripos($text, 'dernieres') !== false || stripos($text, 'récente') !== false) && (stripos($text, 'consultation') !== false || stripos($text, 'bon') !== false)) {
            $consultationsScore += 3;
        }
        if (stripos($text, 'historique') !== false && (stripos($text, 'consultation') !== false || stripos($text, 'bon') !== false)) {
            $consultationsScore += 3;
        }
        $scores['adherent_consultations'] = $consultationsScore;

        // 13. Informations famille - Analyse par mots-clés
        $familleKeywords = ['famille', 'membre', 'membres', 'bénéficiaires', 'beneficiaires', 'ayants', 'droit', 'conjoint', 'enfant', 'enfants'];
        $familleScore = 0;
        foreach ($familleKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $familleScore++;
            }
        }
        if (stripos($text, 'famille') !== false && preg_match('/\b(S\d{13,15}|\d{13,15})\b/i', $text)) {
            $familleScore += 3;
        }
        $scores['adherent_famille'] = $familleScore;

        // 14. Pharmacies de garde - Analyse par mots-clés
        $pharmacieGardeKeywords = ['pharmacie', 'pharmacies', 'garde', 'gardes', 'de garde', 'localité', 'localite', 'ville', 'commune', 'quartier', 'zone'];
        $pharmacieGardeScore = 0;
        foreach ($pharmacieGardeKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $pharmacieGardeScore++;
            }
        }
        if ((stripos($text, 'pharmacie') !== false || stripos($text, 'pharmacies') !== false) && stripos($text, 'garde') !== false) {
            $pharmacieGardeScore += 5; // Score élevé si pharmacie + garde
        }
        if (stripos($text, 'qui') !== false && stripos($text, 'garde') !== false && stripos($text, 'localité') !== false) {
            $pharmacieGardeScore += 3;
        }
        $scores['pharmacie_garde'] = $pharmacieGardeScore;

        // 16. Bons annulés
        $annulesKeywords = ['annul', 'annulé', 'annule', 'annulation', 'bons annulés', 'bon annulé'];
        $annulesScore = 0;
        foreach ($annulesKeywords as $k) if (stripos($text, $k) !== false) $annulesScore++;
        $scores['bons_annules'] = $annulesScore;

        // 17. Adhérents inactifs (sans consommation)
        $inactifsKeywords = ['inactif', 'inactifs', 'sans consultation', 'n\'a pas consomm', 'pas consommé', 'n a pas consommé', 'sans consommation'];
        $inactifsScore = 0;
        foreach ($inactifsKeywords as $k) if (stripos($text, $k) !== false) $inactifsScore++;
        $scores['adherents_inactifs'] = $inactifsScore;

        // 18. Alertes plafond (approche du plafond)
        $plafondKeywords = ['plafond', 'atteint', '90%', 'alerte plafond', 'proche du plafond', 'plafond pharmacie', 'plafond annuel'];
        $plafondScore = 0;
        foreach ($plafondKeywords as $k) if (stripos($text, $k) !== false) $plafondScore++;
        $scores['alert_plafond'] = $plafondScore;

        // 19. Répartition des dépenses par type (analyse vs consultation...)
        $repartitionKeywords = ['répartition', 'repartition', 'dépense', 'depense', 'analyse vs consultation', 'répartition des dépenses', 'part des dépenses'];
        $repartitionScore = 0;
        foreach ($repartitionKeywords as $k) if (stripos($text, $k) !== false) $repartitionScore++;
        $scores['repartition_depenses'] = $repartitionScore;

        // 20. Nouveaux prestataires inscrits
        $nouveauxKeywords = ['nouveau prestataire', 'nouveaux prestataires', 'inscrit', 'ajouté', 'ajoutés', 'inscrits ce mois', 'nouveaux'];
        $nouveauxScore = 0;
        foreach ($nouveauxKeywords as $k) if (stripos($text, $k) !== false) $nouveauxScore++;
        $scores['nouveaux_prestataires'] = $nouveauxScore;

        // 21. Motifs de retrait - Analyse des raisons de départ des adhérents
        $motifsRetraitKeywords = ['motif retrait', 'raison retrait', 'pourquoi retrait', 'retrait adhérent', 'raison de depart', 'raison départ', 'analyse retrait', 'motifs retrait', 'départ adhérent', 'pourquoi les adhérents', 'quittent'];
        $motifsRetraitScore = 0;
        foreach ($motifsRetraitKeywords as $k) if (stripos($text, $k) !== false) $motifsRetraitScore++;
        if ((stripos($text, 'motif') !== false || stripos($text, 'raison') !== false) && stripos($text, 'retrait') !== false) {
            $motifsRetraitScore += 3;
        }
        $scores['motifs_retrait_analyse'] = $motifsRetraitScore;

        // 22. Signaux faibles avant retrait - Détection précoce
        $signauxFaiblesKeywords = ['signal faible', 'signaux faibles', 'avant retrait', 'avant de partir', 'avant le départ', 'prédictif', 'predictif', 'prédiction', 'prediction', 'risque de retrait', 'risque retrait', 'alerte retrait'];
        $signauxFaiblesScore = 0;
        foreach ($signauxFaiblesKeywords as $k) if (stripos($text, $k) !== false) $signauxFaiblesScore++;
        if ((stripos($text, 'signal') !== false || stripos($text, 'alerte') !== false) && (stripos($text, 'retrait') !== false || stripos($text, 'départ') !== false)) {
            $signauxFaiblesScore += 3;
        }
        $scores['signaux_faibles_retrait'] = $signauxFaiblesScore;

        // 23. Surconsommation pharmaceutique - Dépassement plafond
        $surconsommaPharmKeywords = ['pharmacie', 'médicament', 'medicament', 'plafond', 'dépasse', 'depasse', 'dépassement', 'depassement', 'surconsomm', 'surcharge', 'au-delà', 'au dela'];
        $surconsommaPharmScore = 0;
        foreach ($surconsommaPharmKeywords as $k) if (stripos($text, $k) !== false) $surconsommaPharmScore++;
        if ((stripos($text, 'pharmacie') !== false || stripos($text, 'médicament') !== false) && (stripos($text, 'plafond') !== false || stripos($text, 'dépasse') !== false || stripos($text, 'surconsomm') !== false)) {
            $surconsommaPharmScore += 4;
        }
        $scores['surconsommation_pharma'] = $surconsommaPharmScore;

        // 24. Hospitalisations à risque - Pathologies déclarées
        $hospitalisationKeywords = ['hospitalisation', 'hospitalisation', 'risque', 'pathologie', 'pathologies', 'maladie', 'maladies', 'chronique', 'chroniques', 'grave', 'graves', 'diabète', 'diabete', 'hypertension', 'cancer'];
        $hospitalisationScore = 0;
        foreach ($hospitalisationKeywords as $k) if (stripos($text, $k) !== false) $hospitalisationScore++;
        if ((stripos($text, 'hospitalisation') !== false || stripos($text, 'risque') !== false) && (stripos($text, 'pathologie') !== false || stripos($text, 'maladie') !== false)) {
            $hospitalisationScore += 4;
        }
        $scores['hospitalisations_risque'] = $hospitalisationScore;

        // 25. Conformité soins dentaires - Analyse prescriptions
        $conformiteKeywords = ['dentaire', 'dentaires', 'conforme', 'conformité', 'conformite', 'dent', 'dents', 'soin dentaire', 'soins dentaires', 'prescription', 'prescriptions', 'norme'];
        $conformiteScore = 0;
        foreach ($conformiteKeywords as $k) if (stripos($text, $k) !== false) $conformiteScore++;
        if ((stripos($text, 'dentaire') !== false || stripos($text, 'soin') !== false) && (stripos($text, 'conforme') !== false || stripos($text, 'norme') !== false || stripos($text, 'prescription') !== false)) {
            $conformiteScore += 4;
        }
        $scores['conformite_dentaire'] = $conformiteScore;

        // 26. Détection anomalies médicales - Fraude et patterns anormaux
        $anomalieKeywords = ['anomalie', 'anomalies', 'anormal', 'anormale', 'fraude', 'suspect', 'suspecte', 'pattern', 'rejet', 'rejet bon', 'pattern anormal', 'détection', 'detection'];
        $anomalieScore = 0;
        foreach ($anomalieKeywords as $k) if (stripos($text, $k) !== false) $anomalieScore++;
        if ((stripos($text, 'anomalie') !== false || stripos($text, 'fraude') !== false || stripos($text, 'pattern') !== false) && (stripos($text, 'bon') !== false || stripos($text, 'détection') !== false)) {
            $anomalieScore += 4;
        }
        $scores['anomalies_medicales'] = $anomalieScore;

        // 27. Optimisation réseaux prestataires - Analyse utilisation
        $optimResKeywords = ['prestataire', 'prestataires', 'réseau', 'reseau', 'sous-utilisé', 'sous utilise', 'surchargé', 'surchargee', 'optimisation', 'repartition', 'répartition', 'utilisation'];
        $optimResScore = 0;
        foreach ($optimResKeywords as $k) if (stripos($text, $k) !== false) $optimResScore++;
        if ((stripos($text, 'réseau') !== false || stripos($text, 'prestataire') !== false) && (stripos($text, 'optimisation') !== false || stripos($text, 'sous-utilisé') !== false || stripos($text, 'surchargé') !== false)) {
            $optimResScore += 4;
        }
        $scores['optimisation_reseaux'] = $optimResScore;

        // 28. Occurrence pathologies par client/période (assuré principal)
        $pathoOccKeywords = ['pathologie', 'pathologies', 'typologie', 'occur', 'occurrence', 'nombre', 'compte', 'typo', 'client', 'assuré principal', 'chef de famille', 'principal'];
        $pathoOccScore = 0;
        foreach ($pathoOccKeywords as $k) if (stripos($text, $k) !== false) $pathoOccScore++;
        if ((stripos($text, 'pathologie') !== false || stripos($text, 'pathologies') !== false)
            && (stripos($text, 'client') !== false || stripos($text, 'assuré principal') !== false || stripos($text, 'chef de famille') !== false || stripos($text, 'principal') !== false)) {
            $pathoOccScore += 4;
        }
        if (preg_match('/client\s*\d+/', $text)) {
            $pathoOccScore += 2;
        }
        // Bonus si on parle explicitement d'assuré principal
        if (stripos($text, 'assuré principal') !== false || stripos($text, 'chef de famille') !== false || stripos($text, 'principal') !== false) {
            $pathoOccScore += 3;
        }
        $scores['occurrences_pathologies_client'] = $pathoOccScore;

        // 28b. Occurrence pathologies par client (tous bénéficiaires : assurés, adhérents, bénéficiaires)
        $pathoOccTousKeywords = ['pathologie', 'pathologies', 'typologie', 'occur', 'occurrence', 'nombre', 'compte', 'typo', 'client', 'tous', 'beneficiaire', 'bénéficiaire', 'adherent', 'adhérent', 'famille'];
        $pathoOccTousScore = 0;
        foreach ($pathoOccTousKeywords as $k) if (stripos($text, $k) !== false) $pathoOccTousScore++;
        if ((stripos($text, 'pathologie') !== false || stripos($text, 'pathologies') !== false)
            && (stripos($text, 'client') !== false || stripos($text, 'tous') !== false || stripos($text, 'beneficiaire') !== false || stripos($text, 'bénéficiaire') !== false || stripos($text, 'adherent') !== false || stripos($text, 'adhérent') !== false)) {
            $pathoOccTousScore += 4;
        }
        if (preg_match('/client\s*\d+/', $text)) {
            $pathoOccTousScore += 2;
        }
        // Bonus si on parle explicitement de tous les bénéficiaires/adhérents
        if (stripos($text, 'tous') !== false || stripos($text, 'beneficiaire') !== false || stripos($text, 'bénéficiaire') !== false || stripos($text, 'adherent') !== false || stripos($text, 'adhérent') !== false) {
            $pathoOccTousScore += 3;
        }
        // Malus si on parle d'assuré principal (c'est plutôt l'autre requête)
        if (stripos($text, 'assuré principal') !== false || stripos($text, 'chef de famille') !== false) {
            $pathoOccTousScore -= 5;
        }
        $scores['occurrences_pathologies_client_tous_beneficiaires'] = $pathoOccTousScore;

        // 29. Bénéficiaires par filiation et produit ayant consommé
        $benefFiliationKeywords = ['bénéficiaire', 'beneficiaire', 'filiation', 'produit', 'consomm', 'nombre', 'count', 'client'];
        $benefFiliationScore = 0;
        foreach ($benefFiliationKeywords as $k) if (stripos($text, $k) !== false) $benefFiliationScore++;
        if ((stripos($text, 'bénéficiaire') !== false || stripos($text, 'beneficiaire') !== false)
            && (stripos($text, 'filiation') !== false || stripos($text, 'produit') !== false)) {
            $benefFiliationScore += 5;
        }
        if (preg_match('/filiation\s*\d/', $text)) {
            $benefFiliationScore += 2;
        }
        if (preg_match('/\bP\d[A-Z]\d{3}\b/i', $text)) {
            $benefFiliationScore += 2;
        }
        if ((stripos($text, 'filiation') !== false || stripos($text, 'produit') !== false)
            && (stripos($text, 'consomm') !== false || stripos($text, 'nombre') !== false)) {
            $benefFiliationScore += 3;
        }
        $scores['beneficiaires_filiation_produit'] = $benefFiliationScore;

        // 30. Consommation par garantie et prestataire
        $consoGarantieKeywords = ['consommation', 'consomm', 'garantie', 'prestataire', 'montant', 'client'];
        $consoGarantieScore = 0;
        foreach ($consoGarantieKeywords as $k) if (stripos($text, $k) !== false) $consoGarantieScore++;
        if ((stripos($text, 'consomm') !== false || stripos($text, 'montant') !== false)
            && (stripos($text, 'garantie') !== false || stripos($text, 'prestataire') !== false)) {
            $consoGarantieScore += 5;
        }
        if (preg_match('/\b([A-Z]\d{3}[A-Z])\b/i', $text)) {
            $consoGarantieScore += 2;
        }
        if (stripos($text, 'prestataire') !== false && stripos($text, 'garantie') !== false) {
            $consoGarantieScore += 3;
        }
        $scores['consommation_par_garantie_prestataire'] = $consoGarantieScore;

        // 30b. Consommation par actes pour un prestataire
        $consoActesKeywords = ['acte', 'actes', 'types', 'type acte', 'prestataire', 'consommation', 'montant'];
        $consoActesScore = 0;
        foreach ($consoActesKeywords as $k) if (stripos($text, $k) !== false) $consoActesScore++;
        if ((stripos($text, 'acte') !== false || stripos($text, 'type') !== false)
            && (stripos($text, 'prestataire') !== false || stripos($text, 'consomm') !== false)) {
            $consoActesScore += 5;
        }
        if (preg_match('/\b([A-Z]\d{3}[A-Z])\b/i', $text)) {
            $consoActesScore += 2;
        }
        // Éviter que ce score soit plus élevé que consommation_par_garantie_prestataire si "garantie" est mentionné
        if (stripos($text, 'garantie') !== false) {
            $consoActesScore -= 2;
        }
        $scores['consommation_par_actes_prestataire'] = $consoActesScore;

        // 31. Consommation mensuelle sans pathologie par assuré
        $consoSansPathoKeywords = ['consommation', 'consomme', 'mois', 'mensuel', 'mensuelle', 'par mois', 'assuré', 'assure', 'assures', 'pathologie', 'pathologies', 'sans pathologie', 's00215'];
        $consoSansPathoScore = 0;
        foreach ($consoSansPathoKeywords as $k) if (stripos($text, $k) !== false) $consoSansPathoScore++;
        if ((stripos($text, 'consommation') !== false || stripos($text, 'consomme') !== false)
            && (stripos($text, 'mois') !== false || stripos($text, 'mensuel') !== false || stripos($text, 'mensuelle') !== false)
            && (stripos($text, 'pathologie') !== false || stripos($text, 'pathologies') !== false)
            && (stripos($text, 'sans') !== false)) {
            $consoSansPathoScore += 5;
        }
        $scores['consommation_sans_pathologie_mensuelle'] = $consoSansPathoScore;

        // 28. Fréquence prises médicaments - Nombre de fois où un assuré a pris des médicaments
        $frequenceKeywords = ['fréquence', 'frequence', 'nombre', 'fois', 'combien', 'pris', 'prise', 'prises', 'médicament', 'medicament', 'médicaments', 'medicaments', 'pharmacie'];
        $frequenceScore = 0;
        foreach ($frequenceKeywords as $k) if (stripos($text, $k) !== false) $frequenceScore++;
        if ((stripos($text, 'nombre') !== false || stripos($text, 'combien') !== false || stripos($text, 'fréquence') !== false) &&
            (stripos($text, 'fois') !== false) &&
            (stripos($text, 'médicament') !== false || stripos($text, 'pharmacie') !== false || stripos($text, 'pris') !== false)) {
            $frequenceScore += 5;
        }
        $scores['frequence_prises_medicaments'] = $frequenceScore;

        // 15. Centres conventionnés par commune - recherche simple
        $centresConvKeywords = ['centre', 'centres', 'conventionn', 'conventionné', 'conventionnee', 'convention', 'conventionnés'];
        $centresConvScore = 0;
        foreach ($centresConvKeywords as $key) {
            if (stripos($text, $key) !== false) {
                $centresConvScore++;
            }
        }
        // Strong signal when both 'centre' and 'convention' are present
        if ((stripos($text, 'centre') !== false || stripos($text, 'centres') !== false) && (stripos($text, 'convention') !== false || stripos($text, 'conventionn') !== false)) {
            $centresConvScore += 3;
        }
        $scores['centres_conventionnes'] = $centresConvScore;

        // Trouver l'intention avec le score le plus élevé
        $maxScore = max($scores);
        if ($maxScore >= 3) {
            $intent = array_search($maxScore, $scores);
            return $intent;
        }

        // Fallback: patterns regex pour les cas spécifiques non détectés
        if (preg_match('/prestataires?\s+(?:les\s+)?plus\s+(?:consult|fréquent|utilis)/i', $text) || preg_match('/top\s*\d+\s*prestataires?/i', $text)) {
            return 'prestataires_bon_volume';
        }

        // Multiple prestataires patterns
        if (preg_match('/plusieurs (?:cliniques?|pharmacies?|prestataires?|établissements?)/i', $text) ||
            preg_match('/consulté (?:plusieurs|différents|plus de) (?:cliniques?|pharmacies?|prestataires?)/i', $text)) {
            return 'multi_providers';
        }

        // Too many consultations
        if (preg_match('/trop de consultations?/i', $text) || preg_match('/combien de consultations?/i', $text)) {
            return 'too_many_consults';
        }

        // Support direct threshold queries like "assurés >3 consultations" or "assurés 3 consultations"
        if (preg_match('/\b(assur|bénéficiaire|beneficiaire|bénéficiaires|assurés|assures)\b.*[>≥<=]{1,2}\s*(\d+)\s*consult/i', $text)
            || preg_match('/\b(assur|bénéficiaire|beneficiaire|bénéficiaires|assurés|assures)\b.*(\d+)\s*(?:consultations?|consult)/i', $text)) {
            return 'too_many_consults';
        }

        // Prestataires connectés
        if (preg_match('/prestataires? (?:connectés?|en ligne|actifs?)/i', $text)) {
            return 'prestataires_presence';
        }

        // Factures
        if (preg_match('/combien (?:de )?(?:factures?|bons?)/i', $text) || preg_match('/nombre (?:de )?(?:factures?|bons?)/i', $text)) {
            return 'factures_count';
        }

        // Chèques
        if (preg_match('/chèques?|cheques?/i', $text)) {
            return 'cheques_by_bank';
        }

        // Consommation
        if (preg_match('/consommation (?:excessive|trop|élevée)/i', $text) || preg_match('/consomme trop/i', $text)) {
            return 'consommation_trop';
        }

        // Email
        if (preg_match('/mail.*sogemad|email.*sogemad|adresse.*mail|adresse.*email/i', $text)) {
            return 'contact_email_info';
        }

        // Centres conventionnés par commune (ex: "centres conventionnés de yopougon")
        if (preg_match('/centres?\s+(?:conventionn[eé]s?|conventionn|convention)\s+(?:de|d\'|du|dans|à|a)?\s*([a-zA-ZÉÈÊËÀÂÔÙÛÇéèêëàâôùûç\s-]{2,})/i', $text, $m)) {
            return 'centres_conventionnes';
        }
        if (preg_match('/\b(conventionn[eé]s?|convention)\b/i', $text) && preg_match('/\b(commune|ville|de|à|a)\b/i', $text)) {
            return 'centres_conventionnes';
        }

        // Bons annulés
        if (preg_match('/annul/i', $text) && preg_match('/bon|bons|annulation/i', $text)) {
            return 'bons_annules';
        }

        // Adhérents inactifs
        if (preg_match('/(sans consultation|inactif|inactifs|n\'a pas consomm|pas consomm)/i', $text)) {
            return 'adherents_inactifs';
        }

        // Alertes plafond
        if (preg_match('/plafond|proche du plafond|alerte plafond|90%/i', $text)) {
            return 'alert_plafond';
        }

        // Répartition dépenses
        if (preg_match('/répartition|repartition|part des dépenses|analyse vs consultation|répartition des dépenses/i', $text)) {
            return 'repartition_depenses';
        }

        // Nouveaux prestataires
        if (preg_match('/nouvea|inscrit|ajout/i', $text) && preg_match('/presta|prestataire|prestataires/i', $text)) {
            return 'nouveaux_prestataires';
        }

        // Recherche par matricule - détection améliorée
        if (preg_match('/\b(S\d{13,15}|\d{13,15})\b/i', $text)) {
            if (stripos($text, 'famille') !== false || stripos($text, 'membre') !== false) {
                return 'adherent_famille';
            }
            if (stripos($text, 'consultation') !== false || stripos($text, 'dernière') !== false || stripos($text, 'historique') !== false) {
                return 'adherent_consultations';
            }
            if (stripos($text, 'qui') !== false || stripos($text, 'c\'est') !== false || stripos($text, 'information') !== false || stripos($text, 'info') !== false) {
                return 'adherent_info';
            }
            // Par défaut, retourner les infos du bénéficiaire
            return 'adherent_info';
        }

        // Pharmacies de garde - détection améliorée
        if ((stripos($text, 'pharmacie') !== false || stripos($text, 'pharmacies') !== false) && stripos($text, 'garde') !== false) {
            return 'pharmacie_garde';
        }
        if (stripos($text, 'qui') !== false && stripos($text, 'garde') !== false && (stripos($text, 'localité') !== false || stripos($text, 'localite') !== false || stripos($text, 'ville') !== false || stripos($text, 'commune') !== false)) {
            return 'pharmacie_garde';
        }

        return 'unknown';
    }

    /**
     * Handle multiple providers query.
     */
    protected function handleMultiProviders(string $text, array $period, array $resolved): array
    {
        // use 'bon' table and 'adherent' (matricule/nomassure) to find beneficiaries who visited multiple prestataires
        $matriculeCol = $resolved['adherent_matricule'] ?? 'matricule';
        $nomCol = $resolved['adherent_nom'] ?? 'nomassure';
        $codprestaCol = $resolved['bon_codpresta'] ?? 'codpresta';
        $datecol = $resolved['bon_date'] ?? 'datebon';

        // First, check how many bons are in the period
        $totalBons = DB::select(
            "SELECT COUNT(*) AS total FROM bon WHERE DATE(`{$datecol}`) BETWEEN ? AND ?",
            [$period['start'], $period['end']]
        );
        $totalBonsCount = $totalBons[0]->total ?? 0;

        // If there are very few bons, it's impossible to have multiple providers
        if ($totalBonsCount < 2) {
            $debugInfo = [];

            // Suggest a wider period
            $suggestedPeriod = $this->suggestWiderPeriod($period, $datecol);

            $humanMessage = "Je n'ai trouvé que {$totalBonsCount} bon(s) dans la période demandée, ce qui est insuffisant pour identifier des bénéficiaires ayant consulté plusieurs prestataires. ";
            if ($suggestedPeriod) {
                $humanMessage .= "Essayez avec une période plus large, par exemple du " .
                    $this->formatDateNatural(new \DateTime($suggestedPeriod['start'])) .
                    " au " .
                    $this->formatDateNatural(new \DateTime($suggestedPeriod['end'])) . ".";
            } else {
                $humanMessage .= "Essayez avec une période plus large pour obtenir des résultats.";
            }

            return $this->formatResult([], 'multi_providers', $humanMessage, $debugInfo);
        }

        $sql = "SELECT a.`{$matriculeCol}` AS matricule, a.`{$nomCol}` AS nom, COUNT(DISTINCT b.`{$codprestaCol}`) AS nb_prestataires
             FROM bon b
             JOIN adherent a ON a.`{$matriculeCol}` = b.`{$matriculeCol}`
             WHERE DATE(b.`{$datecol}`) BETWEEN ? AND ?
             GROUP BY a.`{$matriculeCol}`, a.`{$nomCol}`
             HAVING COUNT(DISTINCT b.`{$codprestaCol}`) > 1
             ORDER BY nb_prestataires DESC
             LIMIT 100";

        $rows = DB::select($sql, [$period['start'], $period['end']]);
        $debugInfo = [];

        $humanMessage = $this->generateHumanMessage('multi_providers', $period, count($rows), ['total_bons' => $totalBonsCount]);
        return $this->formatResult($rows, 'multi_providers', $humanMessage, $debugInfo);
    }

    /**
     * Handle prestataires with high volume of bons (clinics / pharmacies with many bons).
     */
    protected function handlePrestatairesBonVolume(string $text, array $period, array $resolved): array
    {
        $codprestaCol = $resolved['bon_codpresta'] ?? 'codpresta';
        $datecol = $resolved['bon_date'] ?? 'datebon';
        $partsogCol = $resolved['bon_partsog'] ?? 'partsog';

        // Aggregate number of bons and total montant par prestataire
        $sql = "SELECT b.`{$codprestaCol}` AS codpresta,
                       p.nompresta AS prestataire,
                       COUNT(*) AS nb_bons,
                       SUM(b.`{$partsogCol}`) AS total_montant
                FROM bon b
                LEFT JOIN presta p ON p.codpresta = b.`{$codprestaCol}`
                WHERE DATE(b.`{$datecol}`) BETWEEN ? AND ?
                GROUP BY b.`{$codprestaCol}`, p.nompresta
                HAVING COUNT(*) > 1
                ORDER BY nb_bons DESC, total_montant DESC
                LIMIT 100";

        $rows = DB::select($sql, [$period['start'], $period['end']]);

        $debugInfo = [];

        $humanMessage = $this->generateHumanMessage('prestataires_bon_volume', $period, count($rows));
        return $this->formatResult($rows, 'prestataires_bon_volume', $humanMessage, $debugInfo);
    }

    /**
     * Suggest a wider period that might contain more data.
     */
    protected function suggestWiderPeriod(array $period, string $dateColumn): ?array
    {
        $start = new \DateTime($period['start']);
        $end = new \DateTime($period['end']);
        $diff = $start->diff($end)->days;

        // Try periods: 2x, 3x, 1 month, 3 months, 6 months, 1 year
        $suggestions = [];

        // If period is less than 7 days, try 2x and 3x
        if ($diff < 7) {
            $suggestions[] = ['multiplier' => 2];
            $suggestions[] = ['multiplier' => 3];
        }

        // Always try standard periods
        $suggestions[] = ['days' => 30, 'label' => '1 mois'];
        $suggestions[] = ['days' => 90, 'label' => '3 mois'];
        $suggestions[] = ['days' => 180, 'label' => '6 mois'];

        foreach ($suggestions as $suggestion) {
            try {
                if (isset($suggestion['multiplier'])) {
                    $newDiff = max($diff * $suggestion['multiplier'], 7); // At least 7 days
                    $newStart = (clone $end)->modify("-{$newDiff} days");
                } else {
                    $newStart = (clone $end)->modify("-{$suggestion['days']} days");
                }

                // Check if this period has enough data (at least 10 bons)
                $count = DB::select(
                    "SELECT COUNT(*) AS total FROM bon WHERE DATE(`{$dateColumn}`) BETWEEN ? AND ?",
                    [$newStart->format('Y-m-d'), $end->format('Y-m-d')]
                );

                if (($count[0]->total ?? 0) >= 10) {
                    return [
                        'start' => $newStart->format('Y-m-d'),
                        'end' => $end->format('Y-m-d')
                    ];
                }
            } catch (\Throwable $e) {
                // Continue to next suggestion if this one fails
                continue;
            }
        }

        return null;
    }

    /**
     * Handle too many consultations query.
     */
    protected function handleTooManyConsults(string $text, array $period, array $resolved, string $originalMessage): array
    {
        $min = 5;
        // Extract threshold from various patterns
        if (preg_match('/(?:plus de|supérieur|au-dessus|>)\s*(\d+)/i', $originalMessage, $m)) {
            $min = (int)$m[1];
        } elseif (preg_match('/(\d+)\s*(?:consultations?|fois)/i', $originalMessage, $m)) {
            $min = (int)$m[1];
        }

        // count bon entries per adherent
        $matriculeCol = $resolved['adherent_matricule'] ?? 'matricule';
        $nomCol = $resolved['adherent_nom'] ?? 'nomassure';
        $numbonCol = $resolved['bon_numbon'] ?? 'numbon';
        $datecol = $resolved['bon_date'] ?? 'datebon';

        // Check total bons in period for context
        $totalBons = DB::select(
            "SELECT COUNT(*) AS total FROM bon WHERE DATE(`{$datecol}`) BETWEEN ? AND ?",
            [$period['start'], $period['end']]
        );
        $totalBonsCount = $totalBons[0]->total ?? 0;

        $sql = "SELECT a.`{$matriculeCol}` AS matricule, a.`{$nomCol}` AS nom, COUNT(b.`{$numbonCol}`) AS consultations
             FROM bon b
             JOIN adherent a ON a.`{$matriculeCol}` = b.`{$matriculeCol}`
             WHERE DATE(b.`{$datecol}`) BETWEEN ? AND ?
             GROUP BY a.`{$matriculeCol}`, a.`{$nomCol}`
             HAVING COUNT(b.`{$numbonCol}`) > ?
             ORDER BY consultations DESC
             LIMIT 100";

        $rows = DB::select($sql, [$period['start'], $period['end'], $min]);

        $debugInfo = [];

        $humanMessage = $this->generateHumanMessage('too_many_consults', $period, count($rows), [
            'min' => $min,
            'total_bons' => $totalBonsCount
        ]);
        return $this->formatResult($rows, 'too_many_consults', $humanMessage, $debugInfo);
    }

    /**
     * Handle siège users sessions (users with codpresta = 1).
     */
    protected function handleSiegeUsersSessions(string $text, array $period, array $resolved): array
    {
        // We approximate "connexion / déconnexion" by la première et la dernière activité dans la période.
        $dateStart = $period['start'];
        $dateEnd = $period['end'];

        // session_utilisa schema: login, codpresta, date, heure (d'après les échantillons)
        $sql = "SELECT login,
                       MIN(CONCAT(date, ' ', heure)) AS premiere_connexion,
                       MAX(CONCAT(date, ' ', heure)) AS derniere_activite,
                       COUNT(*) AS nb_actions
                FROM session_utilisa
                WHERE codpresta = 1
                  AND DATE(date) BETWEEN ? AND ?
                GROUP BY login
                ORDER BY derniere_activite DESC";

        try {
            $rows = DB::select($sql, [$dateStart, $dateEnd]);
        } catch (\Throwable $e) {
            return [
                'intent' => 'siege_users_sessions',
                'human' => "Je n'ai pas pu récupérer l'historique des connexions des utilisateurs du siège : " . $e->getMessage(),
                'rows' => [],
                'reliable' => false,
            ];
        }

        $debugInfo = [];

        $humanMessage = $this->generateHumanMessage('siege_users_sessions', $period, count($rows));
        return $this->formatResult($rows, 'siege_users_sessions', $humanMessage, $debugInfo);
    }

    /**
     * Handle prestataires presence query.
     */
    protected function handlePrestatairesPresence(string $text, array $resolved, array $period): array
    {
        // Extract time window from message (default: 60 minutes)
        $minutes = 60;
        if (preg_match('/(\d+)\s*(?:minutes?|mins?|heures?|h)/i', $text, $m)) {
            $value = (int)$m[1];
            if (strpos($text, 'heure') !== false || strpos($text, 'h') !== false) {
                $minutes = $value * 60;
            } else {
                $minutes = $value;
            }
        }

        $heureCol = $resolved['session_heure'] ?? 'heure';
        $codprestaCol = $resolved['session_codpresta'] ?? 'codpresta';

        $rows = DB::select(
            "SELECT COUNT(DISTINCT {$codprestaCol}) AS connected FROM session_utilisa WHERE {$heureCol} >= NOW() - (? * interval '1 minute')",
            [$minutes]
        );
        $total = DB::select('SELECT COUNT(*) AS total FROM presta');
        $summary = ['connected' => $rows[0]->connected ?? 0, 'total' => $total[0]->total ?? 0];
        $debugInfo = [];

        $humanMessage = $this->generateHumanMessage('prestataires_presence', $period, $summary['connected'], ['minutes' => $minutes, 'total' => $summary['total']]);
        return $this->formatResult([$summary], 'prestataires_presence', $humanMessage, $debugInfo);
    }

    /**
     * Handle factures count query.
     */
    protected function handleFacturesCount(string $text, array $period, array $resolved): array
    {
        $datecol = $resolved['bon_date'] ?? 'datebon';
        $rows = DB::select(
            "SELECT DATE(b.`{$datecol}`) AS day, COUNT(*) AS nb_factures
             FROM bon b
             WHERE DATE(b.`{$datecol}`) BETWEEN ? AND ?
             GROUP BY day
             ORDER BY day",
            [$period['start'], $period['end']]
        );
        $debugInfo = [];

        $total = array_sum(array_column($rows, 'nb_factures'));
        $humanMessage = $this->generateHumanMessage('factures_count', $period, $total);
        return $this->formatResult($rows, 'factures_count', $humanMessage, $debugInfo);
    }

    /**
     * Handle cheques by bank query.
     */
    protected function handleChequesByBank(string $text, array $period, array $resolved): array
    {
        $tables = DB::select("SHOW TABLES LIKE 'reglement'");
        if (empty($tables)) {
            return [
                'intent' => 'cheques_by_bank',
                'human' => "Je ne peux pas accéder aux données des chèques car la table 'reglement' n'est pas disponible sur cette installation.",
                'rows' => [],
                'reliable' => false
            ];
        }
            // Allow explicit config override for column names (useful when autodetect picked wrong names)
            $bankNameColumn = null;
            $configuredBank = config('sogemad.bank_name_column');
            if ($configuredBank && Schema::hasTable('banque') && Schema::hasColumn('banque', $configuredBank)) {
                $bankNameColumn = $configuredBank;
            } else {
                // Detect a sensible bank name column in 'banque' table to avoid unknown column errors
                if (Schema::hasTable('banque')) {
                    $cols = Schema::getColumnListing('banque');
                    $candidates = ['nom', 'nombanq', 'libelle', 'raison', 'raison_sociale', 'denomination', 'intitule', 'label', 'libelle_banque', 'bank_name', 'libcourt'];
                    foreach ($candidates as $c) {
                        if (in_array($c, $cols)) {
                            $bankNameColumn = $c;
                            break;
                        }
                    }

                    // Fallback: choose first CHAR/TEXT/VARCHAR column if none of the candidates matched
                    if (!$bankNameColumn) {
                        try {
                            $colsInfo = DB::select('SHOW COLUMNS FROM banque');
                            foreach ($colsInfo as $col) {
                                $type = strtolower($col->Type ?? $col->type ?? '');
                                $name = strtolower($col->Field ?? $col->field ?? '');
                                if (preg_match('/char|text|varchar/', $type)) {
                                    $bankNameColumn = $name;
                                    break;
                                }
                            }
                        } catch (\Throwable $e) {
                            // ignore and leave bankNameColumn null
                        }
                    }
                }
            }

            $bankSelect = $bankNameColumn ? ("b.`".$bankNameColumn."` AS banque") : 'NULL AS banque';
            $bankSelectColumn = $bankNameColumn ? ("b.`".$bankNameColumn."`") : 'NULL';
            $groupBy = $bankNameColumn ? (", b.`".$bankNameColumn."`") : '';

            // Allow explicit config override for amount column
            $amountColumn = null;
            $configuredAmount = config('sogemad.amount_column');
            if ($configuredAmount && Schema::hasTable('reglement') && Schema::hasColumn('reglement', $configuredAmount)) {
                $amountColumn = $configuredAmount;
            } else {
                // Detect an amount column in 'reglement' to safely SUM values
                if (Schema::hasTable('reglement')) {
                    $regCols = Schema::getColumnListing('reglement');
                    $amountCandidates = ['montant', 'montantreg', 'montant_total', 'montantremise', 'montant_remise', 'montant_encaisse', 'montantencaisse', 'montantcheque', 'montant_cheque', 'montant_ttc', 'montantttc', 'valeur', 'mt', 'amount', 'price', 'prix', 'montregle'];
                    foreach ($amountCandidates as $ac) {
                        if (in_array($ac, $regCols)) {
                            $amountColumn = $ac;
                            break;
                        }
                    }

                    // If still not found, inspect column types and choose a numeric column (prefer names containing 'mont' or 'mt')
                    if (!$amountColumn) {
                        try {
                            $colsInfo = DB::select('SHOW COLUMNS FROM reglement');
                            // look for name-based match first
                            foreach ($colsInfo as $col) {
                                $name = strtolower($col->Field ?? $col->field ?? '');
                                if (strpos($name, 'mont') !== false || strpos($name, 'mt') === 0 || strpos($name, 'amount') !== false || strpos($name, 'prix') !== false) {
                                    $amountColumn = $name;
                                    break;
                                }
                            }
                            // otherwise pick first numeric-type column
                            if (!$amountColumn) {
                                foreach ($colsInfo as $col) {
                                    $type = strtolower($col->Type ?? $col->type ?? '');
                                    if (preg_match('/int|decimal|numeric|double|float/', $type)) {
                                        $amountColumn = strtolower($col->Field ?? $col->field ?? '');
                                        break;
                                    }
                                }
                            }
                        } catch (\Throwable $e) {
                            // ignore, keep null
                        }
                    }
                }
            }

            $amountSelect = $amountColumn ? ("SUM(r.`".$amountColumn."`) AS total") : 'NULL AS total';

            // Determine which date column to use: prefer dateremise, then datecheq, then datecrea
            $candidateDateCols = ['dateremise', 'datecheq', 'datecrea'];
            $regCounts = [];
            $dateColumnUsed = null;
            foreach ($candidateDateCols as $dc) {
                if (!Schema::hasColumn('reglement', $dc)) continue;
                try {
                    $c = DB::select("SELECT COUNT(*) AS c FROM reglement WHERE numcheq IS NOT NULL AND DATE(`{$dc}`) BETWEEN ? AND ?", [$period['start'], $period['end']]);
                    $regCounts[$dc] = $c[0]->c ?? 0;
                    if (($c[0]->c ?? 0) > 0 && $dateColumnUsed === null) {
                        $dateColumnUsed = $dc;
                        break;
                    }
                } catch (\Throwable $e) {
                    $regCounts[$dc] = 0;
                }
            }

            $fallbackUsed = false;
            $rows = [];

            if ($dateColumnUsed) {
                // Use the found date column in the period - return individual cheques
                $dateExpr = "DATE(r.`{$dateColumnUsed}`)";
                $amountSelectIndividual = $amountColumn ? ("r.`".$amountColumn."` AS montant") : 'NULL AS montant';
                $sql = "SELECT r.numcheq AS numcheq, r.codbanq AS codbanq, {$bankSelectColumn} AS libellé, {$dateExpr} AS date_remise, {$amountSelectIndividual}
                     FROM reglement r
                     LEFT JOIN banque b ON b.codbanq = r.codbanq
                     WHERE r.numcheq IS NOT NULL AND r.numcheq != '' AND {$dateExpr} BETWEEN ? AND ?
                     ORDER BY {$dateExpr} ASC, {$bankSelectColumn} ASC, r.numcheq ASC";

                $rows = DB::select($sql, [$period['start'], $period['end']]);
            } else {
                // No cheques in the requested period for the usual date columns.
                // Fallback: return last 100 cheques available (using first existing date column for ordering if any)
                $existingDate = null;
                foreach ($candidateDateCols as $dc) { if (Schema::hasColumn('reglement', $dc)) { $existingDate = $dc; break; } }
                $orderExpr = $existingDate ? "DATE(r.`{$existingDate}`)" : 'NULL';
                $fallbackUsed = true;
                $note = 'Aucun chèque trouvé dans la période demandée; affichage des derniers chèques disponibles.';
                $amountSelectIndividual = $amountColumn ? ("r.`".$amountColumn."` AS montant") : 'NULL AS montant';

                $sql = "SELECT r.numcheq AS numcheq, r.codbanq AS codbanq, {$bankSelectColumn} AS libellé, IFNULL({$orderExpr}, '') AS date_remise, {$amountSelectIndividual}
                     FROM reglement r
                     LEFT JOIN banque b ON b.codbanq = r.codbanq
                     WHERE r.numcheq IS NOT NULL AND r.numcheq != ''
                     ORDER BY " . ($existingDate ? "{$orderExpr} DESC" : "NULL") . ", {$bankSelectColumn} ASC, r.numcheq ASC
                     LIMIT 100";

                try {
                    $rows = DB::select($sql);
                } catch (\Throwable $e) {
                    $rows = [];
                }
            }

            // Normalize results (cast to arrays) for JSON friendliness
            $normalized = array_map(function($r){
                if (is_array($r)) return $r;
                $arr = (array)$r;
                if (isset($arr['date_remise']) && $arr['date_remise'] instanceof \DateTime) {
                    $arr['date_remise'] = $arr['date_remise']->format('Y-m-d');
                }
                return $arr;
            }, $rows);

            $debugInfo = [];

        $humanMessage = $this->generateHumanMessage('cheques_by_bank', $period, count($normalized), ['fallback' => $fallbackUsed]);
        $result = $this->formatResult($normalized, 'cheques_by_bank', $humanMessage, $debugInfo);
        $result['reliable'] = $this->isReliable($normalized, ['codbanq', 'date_remise']);
        return $result;
    }

    /**
     * Handle consommation trop query.
     */
    protected function handleConsommationTrop(string $text, array $period, array $resolved, string $originalMessage): array
    {
        $threshold = 100000;
        // Extract threshold from various patterns
        if (preg_match('/(?:plus de|supérieur|au-dessus|>)\s*(\d+)/i', $originalMessage, $m)) {
            $threshold = (int)$m[1];
        } elseif (preg_match('/(\d+)\s*(?:f?cfa|francs?)/i', $originalMessage, $m)) {
            $threshold = (int)$m[1];
        }
        $matriculeCol = $resolved['adherent_matricule'] ?? 'matricule';
        $nomCol = $resolved['adherent_nom'] ?? 'nomassure';
        $partsogCol = $resolved['bon_partsog'] ?? 'partsog';
        $datecol = $resolved['bon_date'] ?? 'datebon';

        $rows = DB::select(
            "SELECT a.`{$matriculeCol}` AS matricule, a.`{$nomCol}` AS nom, SUM(b.`{$partsogCol}`) AS total_montant
             FROM bon b
             JOIN adherent a ON a.`{$matriculeCol}` = b.`{$matriculeCol}`
             WHERE DATE(b.`{$datecol}`) BETWEEN ? AND ?
             GROUP BY a.`{$matriculeCol}`, a.`{$nomCol}`
             HAVING SUM(b.`{$partsogCol}`) > ?
             ORDER BY total_montant DESC
             LIMIT 100",
            [$period['start'], $period['end'], $threshold]
        );

        $debugInfo = [];

        $humanMessage = $this->generateHumanMessage('consommation_trop', $period, count($rows), ['threshold' => $threshold]);
        return $this->formatResult($rows, 'consommation_trop', $humanMessage, $debugInfo);
    }

    /**
     * Handle jours fériés / information de disponibilité.
     */
    protected function handleJoursFeriesInfo(string $text, array $period): array
    {
        $message = [];
        $message[] = "Le service des prises en charge est fermé les jours fériés et les week-ends.";
        $message[] = "Cependant, je peux tout de même répondre à vos questions statistiques et d'analyse, car je travaille sur les données enregistrées dans le système.";
        $message[] = "Vous pouvez par exemple demander :";
        $message[] = "- les prestataires les plus sollicités sur une période";
        $message[] = "- les bénéficiaires qui consomment trop";
        $message[] = "- les chèques émis par banque sur un mois donné";

        return [
            'intent' => 'jours_feries_info',
            'human' => implode("\n", $message),
            'rows' => [],
            'reliable' => true,
            'summary' => [],
        ];
    }

    /**
     * Handle contact email info and attachment guidance.
     */
    protected function handleContactEmailInfo(string $text, array $period): array
    {
        // Emails de contact principaux
        $emailPro = 'angek473@gmail.com';          // SOGEMAD (général / professionnel)
        $emailAssurance = 'sogemad@sogemad.com'; // SOGEMAD Assurance

        $message = [];
        $message[] = "Voici les adresses e-mail de contact de SOGEMAD :";
        $message[] = "- Email professionnel SOGEMAD : {$emailPro}";
        $message[] = "- Email SOGEMAD Assurance : {$emailAssurance}";
        $message[] = "";
        $message[] = "Pour envoyer un document ou une pièce jointe, utilisez votre messagerie (Outlook, Gmail, etc.) en joignant le fichier et en l'envoyant à l'adresse appropriée.";
        $message[] = "Cette interface d'assistance permet aujourd'hui de répondre à vos questions et d'analyser les données, mais pas encore d'envoyer directement des e-mails avec pièces jointes.";

        return [
            'intent' => 'contact_email_info',
            'human' => implode("\n", $message),
            'rows' => [],
            'reliable' => true,
            'summary' => [
                'email_pro' => $emailPro,
                'email_assurance' => $emailAssurance,
            ],
        ];
    }

    /**
     * Handle adherent information query by matricule.
     */
    protected function handleAdherentInfo(string $text, array $resolved): array
    {
        // Extraire le matricule du texte
        if (!preg_match('/\b(S\d{13,15}|\d{13,15})\b/i', $text, $matches)) {
            return [
                'intent' => 'adherent_info',
                'human' => 'Je n\'ai pas pu trouver de matricule dans votre question. Veuillez fournir un matricule valide (ex: 1250005164301).',
                'rows' => [],
                'reliable' => false,
            ];
        }

        $matricule = strtoupper($matches[1]);
        if (!preg_match('/^S/', $matricule)) {
            $matricule = 'S' . $matricule;
        }

        $matriculeCol = $resolved['adherent_matricule'] ?? 'matricule';
        $nomCol = $resolved['adherent_nom'] ?? 'nomassure';

        // Récupérer les informations de l'adhérent
        $adherent = DB::table('adherent')
            ->leftJoin('produit', 'adherent.codprod', '=', 'produit.codprod')
            ->leftJoin('police', 'adherent.polrempl', '=', 'police.polrempl')
            ->leftJoin('client', 'police.numcli', '=', 'client.numcli')
            ->leftJoin('filiation', 'adherent.codefiliation', '=', 'filiation.codefiliation')
            ->select(
                'adherent.matricule',
                'adherent.nomassure',
                'adherent.nom',
                'adherent.prenoms',
                'adherent.datenais',
                'adherent.sexe',
                'adherent.profession',
                'adherent.residence',
                'adherent.tel',
                'adherent.email',
                'adherent.numfam',
                'adherent.numembr',
                'adherent.codefiliation',
                'filiation.libfiliation',
                'adherent.datadh',
                'adherent.dateincorp',
                'adherent.datret',
                'adherent.suspendu',
                'adherent.carte',
                'adherent.certificat',
                'produit.libprod',
                'client.nomcli',
                'police.numpol',
                'police.dateff',
                'police.datech'
            )
            ->where('adherent.' . $matriculeCol, $matricule)
            ->first();

        if (!$adherent) {
            return [
                'intent' => 'adherent_info',
                'human' => "Aucun bénéficiaire trouvé avec le matricule {$matricule}.",
                'rows' => [],
                'reliable' => false,
            ];
        }

        // Calculer l'âge
        $age = null;
        if ($adherent->datenais) {
            $dateNaiss = new \DateTime($adherent->datenais);
            $age = $dateNaiss->diff(new \DateTime())->y;
        }

        // Formater les informations en texte narratif
        $nomComplet = trim(($adherent->nom ?? '') . ' ' . ($adherent->prenoms ?? ''));
        $sexe = $adherent->sexe == 1 ? 'Masculin' : ($adherent->sexe == 2 ? 'Féminin' : 'Non spécifié');
        $statut = $adherent->suspendu ? 'Suspendu' : ($adherent->datret ? 'Retiré' : 'Actif');

        $message = [];
        $message[] = "**Informations du bénéficiaire {$matricule}**\n";

        if ($nomComplet) {
            $message[] = "👤 **Nom complet :** {$nomComplet}";
        }
        if ($adherent->nomassure) {
            $message[] = "📋 **Nom assuré :** {$adherent->nomassure}";
        }

        if ($adherent->datenais) {
            $dateNaissFormatted = date('d/m/Y', strtotime($adherent->datenais));
            $message[] = "🎂 **Date de naissance :** {$dateNaissFormatted}" . ($age ? " ({$age} ans)" : '');
        }

        $message[] = "⚧️ **Sexe :** {$sexe}";

        if ($adherent->profession) {
            $message[] = "💼 **Profession :** {$adherent->profession}";
        }

        if ($adherent->residence) {
            $message[] = "🏠 **Résidence :** {$adherent->residence}";
        }

        if ($adherent->tel) {
            $message[] = "📞 **Téléphone :** {$adherent->tel}";
        }

        if ($adherent->email) {
            $message[] = "📧 **Email :** {$adherent->email}";
        }

        $message[] = "\n**Informations de couverture :**";

        if ($adherent->numfam) {
            $message[] = "👨‍👩‍👧‍👦 **Numéro de famille :** {$adherent->numfam}";
        }

        if ($adherent->numembr) {
            $message[] = "🔢 **Numéro de membre :** {$adherent->numembr}";
        }

        if ($adherent->libfiliation) {
            $message[] = "👤 **Filiation :** {$adherent->libfiliation}";
        }

        if ($adherent->libprod) {
            $message[] = "📦 **Produit souscrit :** {$adherent->libprod}";
        }

        if ($adherent->nomcli) {
            $message[] = "🏢 **Client :** {$adherent->nomcli}";
        }

        if ($adherent->numpol) {
            $message[] = "🛡️ **Numéro de police :** {$adherent->numpol}";
        }

        if ($adherent->dateff) {
            $message[] = "📅 **Date d'effet :** " . date('d/m/Y', strtotime($adherent->dateff));
        }

        if ($adherent->datech) {
            $message[] = "⏰ **Date d'échéance :** " . date('d/m/Y', strtotime($adherent->datech));
        }

        $message[] = "\n**Statut :** {$statut}";

        if ($adherent->datadh) {
            $message[] = "📝 **Date d'adhésion :** " . date('d/m/Y', strtotime($adherent->datadh));
        }

        if ($adherent->dateincorp) {
            $message[] = "📥 **Date d'incorporation :** " . date('d/m/Y', strtotime($adherent->dateincorp));
        }

        if ($adherent->datret) {
            $message[] = "📤 **Date de retrait :** " . date('d/m/Y', strtotime($adherent->datret));
        }

        $humanMessage = implode("\n", $message);

        return [
            'intent' => 'adherent_info',
            'human' => $humanMessage,
            'rows' => [],
            'reliable' => true,
            'summary' => [],
            'debug' => [],
        ];
    }

    /**
     * Handle adherent consultations history query.
     */
    protected function handleAdherentConsultations(string $text, array $period, array $resolved): array
    {
        // Extraire le matricule du texte
        if (!preg_match('/\b(S\d{13,15}|\d{13,15})\b/i', $text, $matches)) {
            return [
                'intent' => 'adherent_consultations',
                'human' => 'Je n\'ai pas pu trouver de matricule dans votre question. Veuillez fournir un matricule valide.',
                'rows' => [],
                'reliable' => false,
            ];
        }

        $matricule = strtoupper($matches[1]);
        if (!preg_match('/^S/', $matricule)) {
            $matricule = 'S' . $matricule;
        }

        $matriculeCol = $resolved['adherent_matricule'] ?? 'matricule';
        $datecol = $resolved['bon_date'] ?? 'datebon';

        // Récupérer les dernières consultations (bons)
        $consultations = DB::table('bon')
            ->leftJoin('presta', 'bon.codpresta', '=', 'presta.codpresta')
            ->leftJoin('adherent', 'bon.' . $matriculeCol, '=', 'adherent.' . $matriculeCol)
            ->select(
                'bon.numbon',
                'bon.datebon',
                'bon.montant',
                'bon.partsog',
                'presta.nompresta',
                'adherent.nomassure'
            )
            ->where('bon.' . $matriculeCol, $matricule)
            ->where('bon.annule', '!=', 1)
            ->whereBetween(DB::raw('DATE(bon.' . $datecol . ')'), [$period['start'], $period['end']])
            ->orderBy('bon.' . $datecol, 'desc')
            ->limit(50)
            ->get();

        if ($consultations->isEmpty()) {
            $humanMessage = "Aucune consultation trouvée pour le matricule {$matricule} sur la période demandée.";
            return $this->formatResult([], 'adherent_consultations', $humanMessage, []);
        }

        $rows = $consultations->map(function ($consultation) {
            return [
                'numero_bon' => $consultation->numbon ?? '-',
                'date' => $consultation->datebon ? date('d/m/Y', strtotime($consultation->datebon)) : '-',
                'prestataire' => $consultation->nompresta ?? '-',
                'montant_total' => $consultation->montant ? number_format($consultation->montant, 0, ',', ' ') . ' FCFA' : '-',
                'part_sogemad' => $consultation->partsog ? number_format($consultation->partsog, 0, ',', ' ') . ' FCFA' : '-',
            ];
        })->toArray();

        $humanMessage = "Voici les consultations du bénéficiaire {$matricule} sur la période demandée ({$this->formatPeriod($period)}) :";

        return $this->formatResult($rows, 'adherent_consultations', $humanMessage, []);
    }

    /**
     * Handle adherent family members query.
     */
    protected function handleAdherentFamille(string $text, array $resolved): array
    {
        // Extraire le matricule du texte
        if (!preg_match('/\b(S\d{13,15}|\d{13,15})\b/i', $text, $matches)) {
            return [
                'intent' => 'adherent_famille',
                'human' => 'Je n\'ai pas pu trouver de matricule dans votre question. Veuillez fournir un matricule valide.',
                'rows' => [],
                'reliable' => false,
            ];
        }

        $matricule = strtoupper($matches[1]);
        if (!preg_match('/^S/', $matricule)) {
            $matricule = 'S' . $matricule;
        }

        $matriculeCol = $resolved['adherent_matricule'] ?? 'matricule';
        $nomCol = $resolved['adherent_nom'] ?? 'nomassure';

        // Récupérer le numfam de l'adhérent
        $adherent = DB::table('adherent')
            ->select('numfam', 'nomassure')
            ->where($matriculeCol, $matricule)
            ->first();

        if (!$adherent || !$adherent->numfam) {
            return [
                'intent' => 'adherent_famille',
                'human' => "Aucun bénéficiaire trouvé avec le matricule {$matricule} ou aucune famille associée.",
                'rows' => [],
                'reliable' => false,
            ];
        }

        // Récupérer tous les membres de la famille
        $famille = DB::table('adherent')
            ->leftJoin('filiation', 'adherent.codefiliation', '=', 'filiation.codefiliation')
            ->leftJoin('produit', 'adherent.codprod', '=', 'produit.codprod')
            ->select(
                'adherent.matricule',
                'adherent.nomassure',
                'adherent.nom',
                'adherent.prenoms',
                'adherent.datenais',
                'adherent.sexe',
                'adherent.numembr',
                'adherent.codefiliation',
                'filiation.libfiliation',
                'adherent.datadh',
                'adherent.datret',
                'adherent.suspendu',
                'produit.libprod'
            )
            ->where('adherent.numfam', $adherent->numfam)
            ->orderBy('adherent.codefiliation', 'asc')
            ->orderBy('adherent.numembr', 'asc')
            ->get();

        if ($famille->isEmpty()) {
            return [
                'intent' => 'adherent_famille',
                'human' => "Aucun membre de famille trouvé pour le matricule {$matricule}.",
                'rows' => [],
                'reliable' => false,
            ];
        }

        $rows = $famille->map(function ($membre) {
            $age = null;
            if ($membre->datenais) {
                $dateNaiss = new \DateTime($membre->datenais);
                $age = $dateNaiss->diff(new \DateTime())->y;
            }

            return [
                'matricule' => $membre->matricule,
                'nom_complet' => trim(($membre->nom ?? '') . ' ' . ($membre->prenoms ?? '')),
                'nom_assure' => $membre->nomassure,
                'date_naissance' => $membre->datenais ? date('d/m/Y', strtotime($membre->datenais)) : '-',
                'age' => $age ?? '-',
                'sexe' => $membre->sexe == 1 ? 'Masculin' : ($membre->sexe == 2 ? 'Féminin' : '-'),
                'numero_membre' => $membre->numembr ?? '-',
                'filiation' => $membre->libfiliation ?? '-',
                'date_adhesion' => $membre->datadh ? date('d/m/Y', strtotime($membre->datadh)) : '-',
                'statut' => $membre->suspendu ? 'Suspendu' : ($membre->datret ? 'Retiré' : 'Actif'),
                'produit' => $membre->libprod ?? '-',
            ];
        })->toArray();

        $humanMessage = "Voici les membres de la famille du bénéficiaire {$matricule} ({$adherent->nomassure}) - Numéro de famille : {$adherent->numfam} :";

        return $this->formatResult($rows, 'adherent_famille', $humanMessage, []);
    }

    /**
     * Handle pharmacie garde query.
     */
    protected function handlePharmacieGarde(string $text, array $period, array $resolved): array
    {
        // Extraction localisation améliorée
        $localisation = null;
        $searchTerms = [];
        $commonWords = ['pharmacie', 'pharmacies', 'garde', 'gardes', 'qui', 'est', 'sont', 'localité', 'localite', 'ville', 'commune', 'quartier', 'zone', 'ma', 'mon', 'mes', 'pour', 'aujourd', 'hui', 'demain', 'de', 'la', 'le', 'les', 'des', 'et', 'ou', 'en', 'du'];
        // 1. Essayer l'expression régulière classique
        if (preg_match('/\b(?:garde|pharmacie|pharmacies)\s+(?:à|dans|de|en)\s+([a-zA-ZÉÈÊËÀÂÔÙÛÇéèêëàâôùûç][a-zA-ZÉÈÊËÀÂÔÙÛÇéèêëàâôùûç\s-]{2,}?)(?:\s|$|\.|,)/i', $text, $matches)) {
            $potential = trim($matches[1]);
            $potential = preg_replace('/\b(?:garde|pharmacie|pharmacies|à|dans|de|en|ma|mon|mes|pour|aujourd|hui|demain)\b/i', '', $potential);
            $potential = trim($potential);
            if (!in_array(strtolower($potential), $commonWords) && strlen($potential) >= 3) {
                $localisation = $potential;
                $searchTerms = array_filter(explode(' ', $potential), function($term) use ($commonWords) {
                    $term = trim($term);
                    return strlen($term) >= 3 && !in_array(strtolower($term), $commonWords);
                });
            }
        }
        // 2. Si rien trouvé, on cherche un mot après "pharmacie(s) de garde" ou à la fin de la requête
        if (!$localisation) {
            if (preg_match('/pharmacie[s]? de garde(?: [a-z]*)* ([a-zA-ZÉÈÊËÀÂÔÙÛÇéèêëàâôùûç\-]{3,})/i', $text, $matches2)) {
                $potential = trim($matches2[1]);
                if (!in_array(strtolower($potential), $commonWords) && strlen($potential) >= 3) {
                    $localisation = $potential;
                    $searchTerms = [$potential];
                }
            } else {
                // 3. Dernier recours : on prend le dernier mot significatif de la requête
                $words = preg_split('/\s+/', $text);
                $words = array_reverse($words);
                foreach ($words as $w) {
                    $w = trim($w);
                    if (strlen($w) >= 3 && !in_array(strtolower($w), $commonWords)) {
                        $localisation = $w;
                        $searchTerms = [$w];
                        break;
                    }
                }
            }
        }
        // Si une localité est détectée, on filtre toujours sur le champ commune
        $filtrerCommune = false;
        if ($localisation) {
            $filtrerCommune = true;
        }

        // Date du jour pour filtrage semaine
        $dateGarde = date('Y-m-d');
        if (preg_match('/(\d{1,2})\/(\d{1,2})\/(\d{4})/', $text, $dateMatches)) {
            $dateGarde = sprintf('%04d-%02d-%02d', $dateMatches[3], $dateMatches[2], $dateMatches[1]);
        } elseif (preg_match('/(\d{4}-\d{2}-\d{2})/', $text, $dateMatches)) {
            $dateGarde = $dateMatches[1];
        } elseif (stripos($text, "aujourd'hui") !== false || stripos($text, 'aujourd hui') !== false) {
            $dateGarde = date('Y-m-d');
        } elseif (stripos($text, 'demain') !== false) {
            $dateGarde = date('Y-m-d', strtotime('+1 day'));
        }
        $moisGarde = substr($dateGarde, 0, 7);

        // Construction de la requête : on filtre toujours par semaine de garde (date du jour)
        $query = DB::table('pharmacie_gardes as pg')
            ->where('pg.mois_garde', $moisGarde);
        if ($filtrerCommune) {
            $locUpper = mb_strtoupper($localisation);
            $query = $query->whereRaw('UPPER(TRIM(COALESCE(pg.commune, ""))) = ?', [$locUpper])
                ->whereNotNull('pg.commune')
                ->where('pg.commune', '!=', '');
        }
        $query = $query->select('pg.*')
            ->orderBy('pg.pharmacie')
            ->orderBy('pg.commune')
            ->limit(100);
        $pharmacies = $query->get();

        // Filtrage par semaine de garde (toujours sur la date du jour ou précisée)
        $pharmaciesFiltrees = $pharmacies->filter(function ($pharmacie) use ($dateGarde) {
            $semaineDebut = $pharmacie->semaine_debut ?? null;
            $semaineFin = $pharmacie->semaine_fin ?? null;
            if (!$semaineDebut || !$semaineFin) return false;
            $dateGardeTs = strtotime($dateGarde);
            $semaineDebutTs = strtotime($semaineDebut);
            $semaineFinTs = strtotime($semaineFin);
            if ($dateGardeTs === false || $semaineDebutTs === false || $semaineFinTs === false) return false;
            return $dateGardeTs >= $semaineDebutTs && $dateGardeTs <= $semaineFinTs;
        });

        if ($pharmaciesFiltrees->isEmpty()) {
            $message = "Aucune pharmacie de garde trouvée pour cette semaine";
            if ($localisation) {
                $message .= " dans la commune : {$localisation}";
            }
            $message .= ".\n\n";
            $message .= "💡 **Astuce :** Vous pouvez préciser une commune ou un quartier pour affiner votre recherche (ex: 'Pharmacies de garde à Cocody' ou 'Pharmacies de garde à Cocody Riviera').";
            return [
                'intent' => 'pharmacie_garde',
                'human' => $message,
                'rows' => [],
                'reliable' => false,
            ];
        }

        // Formatage résultat
        $rows = $pharmaciesFiltrees->map(function ($pharmacie) {
            return [
                'pharmacie' => $pharmacie->pharmacie ?? '-',
                'commune' => $pharmacie->commune ?? '-',
                'quartier' => $pharmacie->quartier ?? '-',
                'medecin' => $pharmacie->medecin ?? '-',
                'numero' => $pharmacie->numero ?? '-',
                'semaine_debut' => $pharmacie->semaine_debut ?? '-',
                'semaine_fin' => $pharmacie->semaine_fin ?? '-',
            ];
        })->values()->toArray();

        $dateStr = "cette semaine";
        $localisationStr = $localisation ? " dans la commune **{$localisation}**" : "";
        $humanMessage = "💊 **Pharmacies de garde {$dateStr}{$localisationStr}**\n\n";
        $humanMessage .= "J'ai trouvé " . count($rows) . " pharmacie(s) de garde :";

        // Suggestion quartier si recherche générique
        $demanderQuartier = false;
        try {
            $searchTermsCount = is_array($searchTerms) ? count(array_filter($searchTerms)) : 0;
            if ($localisation && stripos($text, 'quartier') === false && $searchTermsCount === 1) {
                $demanderQuartier = true;
            }
        } catch (\Throwable $e) {
            $demanderQuartier = false;
        }
        if ($demanderQuartier) {
            $humanMessage .= "\n\nSouhaitez-vous préciser le quartier pour affiner la recherche (ex: 'Cocody Riviera Palmeraie') ?";
        }
        return $this->formatResult($rows, 'pharmacie_garde', $humanMessage, []);
    }

    /**
     * Handle centres conventionnés by commune (ex: "les centres conventionnées de yopougon").
     */
    protected function handleCentresConventionnes(string $text, array $resolved): array
    {
        // Détecter la commune dans le texte
        $commune = null;
        // Détecter le type demandé: pharmacie, clinique, optique, centre
        $entityType = null;
        if (preg_match('/\b(pharmaci|pharmacie|pharmacies)\b/i', $text)) $entityType = 'pharmacie';
        if (preg_match('/\b(cliniqu|clinique|cliniques)\b/i', $text)) $entityType = 'clinique';
        if (preg_match('/\b(optique|opticien|opticiens|centre optique|centreoptique)\b/i', $text)) $entityType = 'optique';
        if (preg_match('/(?:de|d\'|du|dans|à|a)\s+([a-zA-ZÉÈÊËÀÂÔÙÛÇéèêëàâôùûç\s-]{2,})/i', $text, $m)) {
            $commune = trim($m[1]);
            // enlever mots parasites
            $commune = preg_replace('/\b(?:les|la|le|des|de)\b/i', '', $commune);
            $commune = trim($commune);
        }

        // Déterminer la table à interroger : 'preta' si présente sinon 'presta'
        $table = Schema::hasTable('preta') ? 'preta' : 'presta';

        // Si aucune commune extraite, tenter de deviner à partir des tokens et de la table
        if (!$commune) {
            try {
                $tokens = preg_split('/\s+/', preg_replace('/[^\p{L}\p{N}\s-]/u', ' ', $text));
                $candidates = [];
                foreach ($tokens as $t) {
                    $t = trim($t);
                    if (mb_strlen($t) >= 3) $candidates[] = mb_strtolower($t);
                }

                foreach ($candidates as $tok) {
                    $like = "%{$tok}%";
                    $count = DB::table($table)->whereRaw('LOWER(COALESCE(commune, "")) LIKE ?', [$like])->count();
                    if ($count > 0) {
                        $row = DB::table($table)
                            ->select(DB::raw('commune, COUNT(*) AS c'))
                            ->whereRaw('LOWER(COALESCE(commune, "")) LIKE ?', [$like])
                            ->groupBy('commune')
                            ->orderByDesc('c')
                            ->limit(1)
                            ->first();
                        if ($row && !empty($row->commune)) {
                            $commune = $row->commune;
                            break;
                        }
                    }
                }
            } catch (\Throwable $e) {
                // ignore
            }
        }

        if (!$commune) {
            return [
                'intent' => 'centres_conventionnes',
                'human' => 'Précisez la commune (ex: "centres conventionnées de yopougon").',
                'rows' => [],
                'reliable' => false,
            ];
        }

        // Normaliser
        $communeLike = mb_strtolower(trim($commune));

        // Détecter colonne téléphone si présente
        $phoneCol = null;
        if (Schema::hasTable($table)) {
            $cols = Schema::getColumnListing($table);
            $phoneCandidates = ['tel', 'telephone', 'phone', 'gsm', 'portable', 'telpresta', 'tel1', 'contact'];
            foreach ($phoneCandidates as $pc) {
                if (in_array($pc, $cols)) { $phoneCol = $pc; break; }
            }
            if (!$phoneCol) {
                $lower = array_map('strtolower', $cols);
                foreach ($phoneCandidates as $pc) {
                    $idx = array_search(strtolower($pc), $lower);
                    if ($idx !== false) { $phoneCol = $cols[$idx]; break; }
                }
            }
        }

        $select = [
            'codpresta',
            'nompresta',
            'adresse',
            'commune',
            'ville'
        ];
        if ($phoneCol) $select[] = $phoneCol;

        $query = DB::table($table)->select($select)
            ->whereRaw('LOWER(COALESCE(commune, "")) = ?', [$communeLike]);

        // Si un type d'entité est demandé, filtrer intelligemment en vérifiant
        // plusieurs colonnes potentielles (type, nature, categorie, nompresta)
        if ($entityType) {
            $typeKeyword = $entityType; // 'pharmacie'|'clinique'|'optique'
            $query->where(function($q) use ($table, $typeKeyword) {
                $lowerLike = "%{$typeKeyword}%";
                // colonnes candidates communes
                $candidates = ['type', 'nature', 'categorie', 'cat', 'typepresta', 'typesect', 'libelle', 'libellepresta', 'nompresta'];
                foreach ($candidates as $col) {
                    if (Schema::hasColumn($table, $col)) {
                        $q->orWhereRaw('LOWER(COALESCE(' . $col . ', "")) LIKE ?', ["%{$typeKeyword}%"]);
                    }
                }
                // toujours essayer aussi sur nompresta même si colonne inconnue
                $q->orWhereRaw('LOWER(COALESCE(nompresta, "")) LIKE ?', ["%{$typeKeyword}%"]);
            });
        }

        // Si la colonne 'est_conventionnee' existe, filtrer
        if (Schema::hasColumn($table, 'est_conventionnee')) {
            $query->where('est_conventionnee', 1);
        } elseif (Schema::hasColumn($table, 'conventionne')) {
            $query->where('conventionne', 1);
        }

        // Récupérer la liste complète (sans limite) comme demandé
        $rows = $query->orderBy('nompresta')->get();

        if ($rows->isEmpty()) {
            $label = $entityType ? ucfirst($entityType) . 's' : 'centres';
            $localisationStr = $commune ? " dans la localité **{$commune}**" : '';
            $message = "Aucun {$label} conventionné trouvé{$localisationStr}.\n\n";
            $message .= "💡 **Astuce :** Essayez de préciser la commune ou le type (ex: 'pharmacies conventionnées de Yopougon', 'cliniques conventionnées de Cocody').";

            return [
                'intent' => 'centres_conventionnes',
                'human' => $message,
                'rows' => [],
                'reliable' => false,
            ];
        }

        // Préparer les rows normalisées pour usage programme
        $normalized = array_map(function($r) use ($phoneCol){
            $arr = (array)$r;
            if ($phoneCol && isset($arr[$phoneCol])) {
                $arr['telephone'] = $arr[$phoneCol];
                unset($arr[$phoneCol]);
            }
            return $arr;
        }, $rows->toArray());

        // Construire un message narratif (sans tableau) proche de l'exemple fourni
        $label = $entityType ? ucfirst($entityType) . 's' : 'centres';
        $emoji = '🏢';
        if ($entityType === 'pharmacie') $emoji = '💊';
        if ($entityType === 'clinique') $emoji = '🏥';
        if ($entityType === 'optique') $emoji = '👓';

        $localisationStr = $commune ? ucfirst($commune) : '';
        $humanLines = [];
        $humanLines[] = "Voici des {$label} conventionnés à {$localisationStr} (avec quelques contacts utiles si tu as besoin) :";

        // Afficher toute la liste complète demandée
        $count = count($normalized);
        foreach ($normalized as $idx => $r) {
            $num = $idx + 1;
            $name = strtoupper($r['nompresta'] ?? ($r['nom'] ?? 'Nom inconnu'));
            if ($entityType === 'pharmacie' && mb_stripos($name, 'PHARMACIE') === false) {
                $displayName = 'PHARMACIE ' . $name;
            } else {
                $displayName = $name;
            }

            $ville = $r['ville'] ?? '';
            $communeItem = $r['commune'] ?? '';
            $adresse = $r['adresse'] ?? '';
            $tel = $r['telephone'] ?? ($r['tel'] ?? null);

            $locParts = [];
            if ($adresse) $locParts[] = $adresse;
            if ($ville) $locParts[] = $ville;
            if ($communeItem) $locParts[] = 'Commune: ' . $communeItem;
            $locStr = $locParts ? implode(', ', $locParts) : 'localité non renseignée';

            $humanLines[] = "📍 **{$displayName}** — située à {$locStr}.";
            if ($tel) {
                $humanLines[] = "📞 {$tel} — ouverte selon les informations disponibles.";
            }
        }

        $humanLines[] = "\n👉 Appelle avant de te déplacer pour vérifier la disponibilité ou les médicaments.";

        $humanMessage = $emoji . ' **' . ucfirst($label) . ' conventionnés à ' . $localisationStr . '**' . "\n\n" . implode("\n\n", $humanLines);

        // Retourner seulement le message humain pour éviter l'affichage en tableau
        return [
            'intent' => 'centres_conventionnes',
            'human' => $humanMessage,
            'rows' => [],
            'reliable' => true,
        ];
    }

    /**
     * Handle bons annulés summary and samples.
     */
    protected function handleBonsAnnules(string $text, array $period, array $resolved): array
    {
        $datecol = $resolved['bon_date'] ?? 'datebon';
        if (!Schema::hasTable('bon')) {
            return ['intent'=>'bons_annules','human'=>'La table `bon` est introuvable sur cette installation.','rows'=>[], 'reliable'=>false];
        }

        try {
            $counts = DB::select("SELECT COALESCE(motif_annulation, 'NON RENSEIGNÉ') AS motif, COUNT(*) AS c
                FROM bon WHERE annule = 1 AND DATE(`{$datecol}`) BETWEEN ? AND ? GROUP BY motif_annulation ORDER BY c DESC",
                [$period['start'], $period['end']]);

            $samples = DB::select("SELECT numbon, DATE(`{$datecol}`) AS datebon, codpresta, COALESCE(motif_annulation, '') AS motif
                FROM bon WHERE annule = 1 AND DATE(`{$datecol}`) BETWEEN ? AND ? ORDER BY DATE(`{$datecol}`) DESC LIMIT 10",
                [$period['start'], $period['end']]);

            $human = "🛑 Bons annulés du {$period['start']} au {$period['end']}:\n";
            if (empty($counts)) {
                $human .= "Aucun bon annulé durant la période demandée.";
                return ['intent'=>'bons_annules','human'=>$human,'rows'=>[], 'reliable'=>true];
            }

            $human .= "Résumé par motif :\n";
            foreach ($counts as $c) {
                $human .= "- {$c->motif} : {$c->c}\n";
            }

            if (!empty($samples)) {
                $human .= "\nExemples récents :\n";
                foreach ($samples as $s) {
                    $human .= "• Bon {$s->numbon} ({$s->datebon}) — prestataire: {$s->codpresta}" . (!empty($s->motif) ? " — motif: {$s->motif}" : "") . "\n";
                }
            }

            return ['intent'=>'bons_annules','human'=>$human,'rows'=>array_map(function($r){ return (array)$r; }, $samples), 'reliable'=>true];
        } catch (\Throwable $e) {
            return ['intent'=>'bons_annules','human'=>'Erreur lors de la récupération des bons annulés : '.$e->getMessage(),'rows'=>[], 'reliable'=>false];
        }
    }

    /**
     * Handle adherents inactifs (no bon since N months).
     */
    protected function handleAdherentsInactifs(string $text, array $period, array $resolved): array
    {
        $months = 12;
        if (preg_match('/(\d+)\s*(?:mois|months?)/i', $text, $m)) {
            $months = max(1, (int)$m[1]);
        }

        if (!Schema::hasTable('adherent')) {
            return ['intent'=>'adherents_inactifs','human'=>'Table `adherent` manquante.','rows'=>[], 'reliable'=>false];
        }

        $cutoff = (new \DateTime())->modify("-{$months} months")->format('Y-m-d');

        try {
            $sql = "SELECT a.matricule, a.nomassure, MAX(b.datebon) AS last_consult
                    FROM adherent a
                    LEFT JOIN bon b ON a.matricule = b.matricule
                    GROUP BY a.matricule, a.nomassure
                    HAVING (last_consult IS NULL) OR (DATE(last_consult) < ?)";

            $rows = DB::select($sql, [$cutoff]);
            $count = count($rows);

            $human = "⏳ Adhérents sans consommation depuis {$months} mois (depuis {$cutoff}) : {$count} found.\n";
            $sample = array_slice($rows, 0, 20);
            if (!empty($sample)) {
                $human .= "Exemples :\n";
                foreach ($sample as $s) {
                    $last = $s->last_consult ? $s->last_consult : 'Jamais';
                    $human .= "• {$s->matricule} — {$s->nomassure} — dernière consultation: {$last}\n";
                }
            }

            return ['intent'=>'adherents_inactifs','human'=>$human,'rows'=>array_map(function($r){ return (array)$r; }, $rows), 'reliable'=>true];
        } catch (\Throwable $e) {
            return ['intent'=>'adherents_inactifs','human'=>'Erreur lors de la récupération : '.$e->getMessage(),'rows'=>[], 'reliable'=>false];
        }
    }

    /**
     * Handle alerts for adherents approaching their plafond.
     */
    protected function handleAlertPlafond(string $text, array $period, array $resolved): array
    {
        $percent = 90;
        if (preg_match('/(\d{2,3})\s*%?/', $text, $m)) {
            $p = (int)$m[1]; if ($p > 0 && $p <= 100) $percent = $p;
        }

        if (!Schema::hasTable('bon') || !Schema::hasTable('adherent')) {
            return ['intent'=>'alert_plafond','human'=>'Tables `bon` ou `adherent` manquantes.','rows'=>[], 'reliable'=>false];
        }

        $datecol = $resolved['bon_date'] ?? 'datebon';
        try {
            // préférer plafonds dans la table adherent
            $rows = DB::select(
                "SELECT a.matricule, a.nomassure, COALESCE(a.plafpharmacie, a.plafannuelpharm, a.plafond_mensuel_fam, a.plafond_annuel_fam) AS plafond,
                        SUM(b.partsog) AS total_consumption
                 FROM adherent a
                 JOIN bon b ON a.matricule = b.matricule
                 WHERE DATE(b.`{$datecol}`) BETWEEN ? AND ?
                 GROUP BY a.matricule, a.nomassure, plafond
                 HAVING plafond IS NOT NULL AND plafond > 0 AND (SUM(b.partsog) / plafond) * 100 >= ?
                 ORDER BY (SUM(b.partsog)/plafond) DESC
                 LIMIT 200",
                [$period['start'], $period['end'], $percent]
            );

            if (empty($rows)) {
                return ['intent'=>'alert_plafond','human'=>"Aucun bénéficiaire n'a atteint {$percent}% de son plafond sur la période demandée.",'rows'=>[], 'reliable'=>true];
            }

            $human = "⚠️ Bénéficiaires ayant atteint au moins {$percent}% de leur plafond sur la période :\n";
            foreach ($rows as $r) {
                $pct = $r->plafond ? round(($r->total_consumption / $r->plafond) * 100, 1) : 0;
                $human .= "• {$r->matricule} — {$r->nomassure} — consommation: " . number_format($r->total_consumption,0,',',' ') . " / " . number_format($r->plafond,0,',',' ') . " ({$pct}%)\n";
            }

            return ['intent'=>'alert_plafond','human'=>$human,'rows'=>array_map(function($r){ return (array)$r; }, $rows), 'reliable'=>true];
        } catch (\Throwable $e) {
            return ['intent'=>'alert_plafond','human'=>'Erreur lors du calcul des plafonds : '.$e->getMessage(),'rows'=>[], 'reliable'=>false];
        }
    }

    /**
     * Handle repartition des dépenses par type de prestation.
     */
    protected function handleRepartitionDepenses(string $text, array $period, array $resolved): array
    {
        if (!Schema::hasTable('bon') || !Schema::hasTable('presta')) {
            return ['intent'=>'repartition_depenses','human'=>'Tables `bon` ou `presta` manquantes.','rows'=>[], 'reliable'=>false];
        }

        $datecol = $resolved['bon_date'] ?? 'datebon';
        try {
            $tot = DB::select("SELECT SUM(b.partsog) AS total FROM bon b WHERE DATE(b.`{$datecol}`) BETWEEN ? AND ?", [$period['start'], $period['end']]);
            $total = $tot[0]->total ?? 0;

            $rows = DB::select(
                "SELECT COALESCE(p.codtypets, p.codecateg, 'AUTRE') AS type, COUNT(*) AS nb, SUM(b.partsog) AS total_type
                 FROM bon b
                 LEFT JOIN presta p ON p.codpresta = b.codpresta
                 WHERE DATE(b.`{$datecol}`) BETWEEN ? AND ?
                 GROUP BY type
                 ORDER BY total_type DESC",
                 [$period['start'], $period['end']]
            );

            if (empty($rows) || $total == 0) {
                return ['intent'=>'repartition_depenses','human'=>'Aucune dépense trouvée pour la période demandée.','rows'=>[], 'reliable'=>true];
            }

            $human = "📊 Répartition des dépenses sur la période ({$period['start']} → {$period['end']}) — Total: " . number_format($total,0,',',' ') . " FCFA\n";
            foreach ($rows as $r) {
                $pct = $total > 0 ? round(($r->total_type / $total) * 100, 1) : 0;
                $human .= "• {$r->type} : " . number_format($r->total_type,0,',',' ') . " FCFA ({$pct}%) — {$r->nb} acte(s)\n";
            }

            return ['intent'=>'repartition_depenses','human'=>$human,'rows'=>array_map(function($r){ return (array)$r; }, $rows), 'reliable'=>true];
        } catch (\Throwable $e) {
            return ['intent'=>'repartition_depenses','human'=>'Erreur lors du calcul de la répartition : '.$e->getMessage(),'rows'=>[], 'reliable'=>false];
        }
    }

    /**
     * Handle nouveaux prestataires inscrits récemment.
     */
    protected function handleNouveauxPrestataires(string $text, array $period, array $resolved): array
    {
        if (!Schema::hasTable('presta')) {
            return ['intent'=>'nouveaux_prestataires','human'=>'Table `presta` introuvable.','rows'=>[], 'reliable'=>false];
        }

        // déterminer fenêtre (par défaut derniers 30 jours)
        $window = ['start' => date('Y-m-d', strtotime('-29 days')), 'end' => date('Y-m-d')];
        // si l'utilisateur a donné une période, on l'utilise via detectPeriod
        $p = $this->detectPeriod($text);
        if ($p) $window = $p;

        try {
            // choisir une colonne date raisonnable
            $dateCol = null;
            $cols = Schema::getColumnListing('presta');
            foreach (['datecrea', 'date_create', 'created_at'] as $c) { if (in_array($c, $cols)) { $dateCol = $c; break; } }
            if (!$dateCol) {
                return ['intent'=>'nouveaux_prestataires','human'=>'Aucune colonne de date d\'inscription détectée dans `presta` (datecrea / created_at).','rows'=>[], 'reliable'=>false];
            }

            $rows = DB::table('presta')
                ->select('codpresta','nompresta', $dateCol)
                ->whereBetween(DB::raw('DATE(`'.$dateCol.'`)'), [$window['start'], $window['end']])
                ->orderBy($dateCol, 'desc')
                ->get();

            $count = $rows->count();
            if ($count === 0) {
                return ['intent'=>'nouveaux_prestataires','human'=>'Aucun nouveau prestataire trouvé sur la période demandée.','rows'=>[], 'reliable'=>true];
            }

            $human = "🆕 Nouveaux prestataires ({$window['start']} → {$window['end']}) : {$count} trouvé(s).\n";
            foreach ($rows as $r) {
                $date = is_object($r->{$dateCol}) ? $r->{$dateCol} : $r->{$dateCol};
                $human .= "• {$r->nompresta} — ajouté le {$date}\n";
            }

            return ['intent'=>'nouveaux_prestataires','human'=>$human,'rows'=>array_map(function($r){ return (array)$r; }, $rows->toArray()), 'reliable'=>true];
        } catch (\Throwable $e) {
            return ['intent'=>'nouveaux_prestataires','human'=>'Erreur lors de la récupération des prestataires : '.$e->getMessage(),'rows'=>[], 'reliable'=>false];
        }
    }

    /**
     * Handle unknown intent.
     */
    protected function handleUnknown(string $text): array
    {
        $suggestions = [
            "Je peux vous aider avec plusieurs types de requêtes :",
            "",
            "📊 **Analyses et statistiques :**",
            "• Trouver les bénéficiaires ayant consulté plusieurs prestataires",
            "• Identifier les consultations excessives",
            "• Voir les prestataires actuellement connectés",
            "• Compter les factures/bons sur une période",
            "• Lister les chèques par banque",
            "• Détecter les consommations excessives",
            "",
            "👤 **Informations sur les bénéficiaires :**",
            "• Rechercher un bénéficiaire par matricule (ex: 'Qui est le matricule 1250005164301 ?')",
            "• Voir les dernières consultations d'un bénéficiaire (ex: 'Dernières consultations du matricule 1250005164301')",
            "• Obtenir les membres de la famille d'un bénéficiaire (ex: 'Famille du matricule 1250005164301')",
            "",
            "💊 **Pharmacies de garde :**",
            "• Trouver les pharmacies de garde dans une localité (ex: 'Qui est de garde dans ma localité ?' ou 'Pharmacies de garde à Abidjan')",
            "• Rechercher par ville ou commune (ex: 'Pharmacies de garde à Cocody')",
            "",
            "💡 **Exemples de questions :**",
            "• 'Quels bénéficiaires ont consulté plusieurs cliniques cette semaine ?'",
            "• 'Combien de factures ce mois ?'",
            "• 'Qui est le matricule 1250005164301 ?'",
            "• 'Dernières consultations du matricule 1250005164301'",
            "• 'Famille du matricule 1250005164301'",
            "• 'Qui est de garde dans ma localité ?'",
            "• 'Pharmacies de garde à Abidjan'"
        ];

        return [
            'intent' => 'unknown',
            'human' => implode("\n", $suggestions),
            'rows' => [],
            'reliable' => false
        ];
    }

    /**
     * Generate human-friendly response messages based on intent and results.
     */
    protected function generateHumanMessage(string $intent, array $period, int $count, array $context = []): string
    {
        $periodStr = $this->formatPeriod($period);

        switch ($intent) {
            case 'multi_providers':
                $totalBons = $context['total_bons'] ?? null;
                if ($count > 0) {
                    return "J'ai trouvé {$count} bénéficiaire(s) ayant consulté plusieurs prestataires {$periodStr}.";
                } else {
                    $msg = "Aucun bénéficiaire n'a consulté plusieurs prestataires {$periodStr}.";
                    if ($totalBons !== null && $totalBons > 0) {
                        $msg .= " J'ai analysé {$totalBons} bon(s) dans cette période.";
                    }
                    return $msg;
                }

            case 'too_many_consults':
                $min = $context['min'] ?? 5;
                $totalBons = $context['total_bons'] ?? null;
                if ($count > 0) {
                    return "J'ai identifié {$count} bénéficiaire(s) avec plus de {$min} consultations {$periodStr}. Voici la liste détaillée :";
                } else {
                    $msg = "Aucun bénéficiaire n'a dépassé {$min} consultations {$periodStr}. La fréquence des consultations est normale pour cette période.";
                    if ($totalBons !== null && $totalBons > 0) {
                        $msg .= " J'ai analysé {$totalBons} consultation(s) au total.";
                    }
                    return $msg;
                }

            case 'prestataires_presence':
                $connected = $count;
                $total = $context['total'] ?? 0;
                $minutes = $context['minutes'] ?? 60;
                $timeStr = $minutes >= 60 ? ($minutes / 60) . ' heure(s)' : $minutes . ' minute(s)';
                if ($connected > 0) {
                    return "Actuellement, {$connected} prestataire(s) sur {$total} sont connectés (activité dans les dernières {$timeStr}).";
                } else {
                    return "Aucun prestataire n'a été actif dans les dernières {$timeStr}. Cela peut indiquer une période d'inactivité ou un problème de connexion.";
                }

            case 'factures_count':
                if ($count > 0) {
                    return "Voici le nombre de factures/bons par jour {$periodStr}. Total : {$count} facture(s).";
                } else {
                    return "Aucune facture n'a été enregistrée {$periodStr}. Vérifiez la période ou les données disponibles.";
                }

            case 'cheques_by_bank':
                $fallback = $context['fallback'] ?? false;
                if ($count > 0) {
                    if ($fallback) {
                        return "Je n'ai trouvé aucun chèque pour la période demandée. Voici les derniers chèques disponibles dans le système :";
                    } else {
                        return "Voici les chèques trouvés {$periodStr}, organisés par banque :";
                    }
                } else {
                    return "Aucun chèque n'a été trouvé {$periodStr}. Vérifiez la période ou les critères de recherche.";
                }

            case 'consommation_trop':
                $threshold = $context['threshold'] ?? 100000;
                $thresholdFormatted = number_format($threshold, 0, ',', ' ') . ' FCFA';
                if ($count > 0) {
                    return "J'ai identifié {$count} bénéficiaire(s) avec une consommation supérieure à {$thresholdFormatted} {$periodStr}. Voici la liste :";
                } else {
                    return "Aucun bénéficiaire n'a dépassé le seuil de {$thresholdFormatted} {$periodStr}. Les consommations sont dans les normes.";
                }

            case 'prestataires_bon_volume':
                if ($count > 0) {
                    return "Voici les prestataires (cliniques / pharmacies) ayant eu plusieurs bons tirés ou servis {$periodStr}, avec le nombre de bons et les montants associés.";
                } else {
                    return "Aucun prestataire n'a eu plusieurs bons tirés ou servis {$periodStr}.";
                }

            case 'siege_users_sessions':
                if ($count > 0) {
                    return "Voici les utilisateurs du siège (codpresta = 1) ayant eu une activité sur l'application {$periodStr}, avec leurs heures de première connexion et de dernière activité.";
                } else {
                    return "Aucun utilisateur du siège (codpresta = 1) n'a eu d'activité enregistrée {$periodStr}.";
                }

            default:
                return "Voici les résultats pour la période {$periodStr}.";
        }
    }

    /**
     * Format period array into human-readable string.
     */
    protected function formatPeriod(array $period): string
    {
        $start = new \DateTime($period['start']);
        $end = new \DateTime($period['end']);
        $today = new \DateTime();

        // Check if it's a common period
        $startStr = $start->format('d/m/Y');
        $endStr = $end->format('d/m/Y');

        // Try to make it more natural
        if ($startStr === $endStr) {
            return "le " . $this->formatDateNatural($start);
        }

        // Check for common periods
        $diff = $today->diff($start)->days;
        if ($diff <= 7 && $end->format('Y-m-d') === $today->format('Y-m-d')) {
            if ($diff === 0) return "aujourd'hui";
            if ($diff === 1) return "hier";
            if ($diff <= 7) return "ces " . ($diff + 1) . " derniers jours";
        }

        return "du " . $this->formatDateNatural($start) . " au " . $this->formatDateNatural($end);
    }

    /**
     * Format date in natural French.
     */
    protected function formatDateNatural(\DateTime $date): string
    {
        $months = [
            1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril',
            5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août',
            9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'
        ];

        return $date->format('j') . ' ' . $months[(int)$date->format('n')] . ' ' . $date->format('Y');
    }

    /**
     * Gather lightweight diagnostics to help debug empty result sets.
     */
    protected function gatherDiagnostics(string $intent, array $resolved, array $period): array
    {
        $info = ['intent' => $intent, 'tables' => [], 'counts' => [], 'samples' => [], 'errors' => []];

        $tablesToCheck = ['bon', 'adherent', 'session_utilisa', 'reglement', 'banque', 'presta'];
        foreach ($tablesToCheck as $t) {
            try {
                $exists = Schema::hasTable($t);
                $info['tables'][$t] = $exists;
                if ($exists) {
                    $c = DB::select("SELECT COUNT(*) AS c FROM `{$t}`");
                    $info['counts'][$t] = $c[0]->c ?? 0;
                    // sample up to 3 rows
                    $s = DB::select("SELECT * FROM `{$t}` LIMIT 3");
                    $info['samples'][$t] = array_map(function($r){ return is_array($r) ? $r : (array)$r; }, $s);
                }
            } catch (\Throwable $e) {
                $info['errors'][$t] = $e->getMessage();
            }
        }

        // date filtered counts for bon and reglement if date columns resolved
        try {
            if (!empty($resolved['bon_date']) && Schema::hasTable('bon')) {
                $dc = $resolved['bon_date'];
                $c = DB::select("SELECT COUNT(*) AS c FROM `bon` WHERE DATE(`{$dc}`) BETWEEN ? AND ?", [$period['start'], $period['end']]);
                $info['counts']['bon_in_period'] = $c[0]->c ?? 0;
            }
        } catch (\Throwable $e) { $info['errors']['bon_period'] = $e->getMessage(); }

        try {
            if (!empty($resolved['bon_date']) && Schema::hasTable('reglement')) {
                $dc = 'dateremise';
                if (Schema::hasColumn('reglement', $dc)) {
                    $c = DB::select("SELECT COUNT(*) AS c FROM `reglement` WHERE DATE(`{$dc}`) BETWEEN ? AND ?", [$period['start'], $period['end']]);
                    $info['counts']['reglement_in_period'] = $c[0]->c ?? 0;
                }
            }
        } catch (\Throwable $e) { $info['errors']['reglement_period'] = $e->getMessage(); }

        return $info;
    }

    /**
     * Detect a simple date period from text. Returns associative array with start and end (Y-m-d).
     * Enhanced to support more natural language date expressions.
     */
    protected function detectPeriod(string $text): array
    {
        $today = new \DateTime();
        $today->setTime(0, 0, 0);

        // Today
        if (preg_match('/\b(aujourd\'?hui|ce jour)\b/i', $text)) {
            $date = $today->format('Y-m-d');
            return ['start' => $date, 'end' => $date];
        }

        // Yesterday
        if (preg_match('/\b(hier|yesterday)\b/i', $text)) {
            $date = (clone $today)->modify('-1 day')->format('Y-m-d');
            return ['start' => $date, 'end' => $date];
        }

        // This week / cette semaine
        if (preg_match('/\b(?:cette|this)\s+semaine\b/i', $text)) {
            $start = (clone $today)->modify('monday this week')->format('Y-m-d');
            $end = (clone $today)->modify('sunday this week')->format('Y-m-d');
            return ['start' => $start, 'end' => $end];
        }

        // Last week / semaine dernière
        if (preg_match('/\b(?:semaine|week)\s+(?:dernière|derniere|last|passée|passee)\b/i', $text)) {
            $start = (clone $today)->modify('monday last week')->format('Y-m-d');
            $end = (clone $today)->modify('sunday last week')->format('Y-m-d');
            return ['start' => $start, 'end' => $end];
        }

        // This month / ce mois
        if (preg_match('/\b(?:ce|this)\s+mois(?:-ci)?\b/i', $text)) {
            $start = (clone $today)->modify('first day of this month')->format('Y-m-d');
            $end = (clone $today)->modify('last day of this month')->format('Y-m-d');
            return ['start' => $start, 'end' => $end];
        }

        // Last month / mois dernier
        if (preg_match('/\b(?:mois|month)\s+(?:dernier|derniere|last|passe)/i', $text)) {
            $start = (clone $today)->modify('first day of last month')->format('Y-m-d');
            $end = (clone $today)->modify('last day of last month')->format('Y-m-d');
            return ['start' => $start, 'end' => $end];
        }

        // Last N days / derniers N jours
        if (preg_match('/\b(?:derniers?|last|past)\s+(\d+)\s+(?:jours?|days?)\b/i', $text, $m)) {
            $days = (int)$m[1];
            $end = $today->format('Y-m-d');
            $start = (clone $today)->modify("-{$days} days")->format('Y-m-d');
            return ['start' => $start, 'end' => $end];
        }

        // Last N months / derniers N mois
        if (preg_match('/\b(?:derniers?|last|past)\s+(\d+)\s+(?:mois|months?)\b/i', $text, $m)) {
            $months = (int)$m[1];
            $end = $today->format('Y-m-d');
            $start = (clone $today)->modify("-{$months} months")->format('Y-m-d');
            return ['start' => $start, 'end' => $end];
        }

        // Explicit date range: yyyy-mm-dd to yyyy-mm-dd
        // Accept common separators including words and punctuation and unicode arrows/dashes
        if (preg_match('/(\d{4}-\d{2}-\d{2})\s*(?:to|au|et|--|->|–|—|→|<-|<-|\-|jusqu\' ?à|jusqua)\s*(\d{4}-\d{2}-\d{2})/i', $text, $m)) {
            return ['start' => $m[1], 'end' => $m[2]];
        }

        // Date range with French format: dd/mm/yyyy — accept same separators as above
        if (preg_match('/(\d{1,2})\/(\d{1,2})\/(\d{4})\s*(?:to|au|et|--|->|–|—|→|\-|jusqu\' ?à|jusqua)\s*(\d{1,2})\/(\d{1,2})\/(\d{4})/i', $text, $m)) {
            $start = sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
            $end = sprintf('%04d-%02d-%02d', $m[6], $m[5], $m[4]);
            return ['start' => $start, 'end' => $end];
        }

        // Single date: yyyy-mm-dd or dd/mm/yyyy
        if (preg_match('/(\d{4}-\d{2}-\d{2})/', $text, $m)) {
            $date = $m[1];
            return ['start' => $date, 'end' => $date];
        }
        if (preg_match('/(\d{1,2})\/(\d{1,2})\/(\d{4})/', $text, $m)) {
            $date = sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
            return ['start' => $date, 'end' => $date];
        }

        // Default: last 30 days (more conservative than before)
        $end = $today->format('Y-m-d');
        $start = (clone $today)->modify('-29 days')->format('Y-m-d');
        return ['start' => $start, 'end' => $end];
    }

    /**
     * Try to resolve a column name for a table using model fillable first, then schema.
     * Returns the first candidate that exists, or null.
     */
    protected function resolveColumnFromCandidates(string $table, array $candidates): ?string
    {
        // try model fillable if available
        $modelCols = $this->getTableColumnsFromModel($table);
        if (!empty($modelCols)) {
            foreach ($candidates as $c) {
                if (in_array($c, $modelCols)) return $c;
            }
        }

        // fallback to schema columns
        if (Schema::hasTable($table)) {
            $cols = Schema::getColumnListing($table);
            foreach ($candidates as $c) {
                if (in_array($c, $cols)) return $c;
            }
            // try case-insensitive match
            $lower = array_map('strtolower', $cols);
            foreach ($candidates as $c) {
                $idx = array_search(strtolower($c), $lower);
                if ($idx !== false) return $cols[$idx];
            }
        }

        return null;
    }

    /**
     * If a corresponding Eloquent model exists (App\Models\{StudlyTable}), return its fillable columns.
     */
    protected function getTableColumnsFromModel(string $table): array
    {
        $class = '\\App\\Models\\'.Str::studly($table);
        if (class_exists($class)) {
            try {
                $inst = new $class();
                if (method_exists($inst, 'getFillable')) {
                    $f = $inst->getFillable();
                    if (!empty($f)) return $f;
                }
            } catch (\Throwable $e) {
                // ignore
            }
        }

        return [];
    }

    /**
     * Normalize DB rows and wrap result with metadata.
     * $rows: array of arrays or stdClass
     */
    protected function formatResult(array $rows, string $intent, string $human, array $debug = [], ?array $summary = null): array
    {
        // normalize rows to associative arrays
        $normalized = array_map(function($r){
            if (is_array($r)) return $r;
            return (array)$r;
        }, $rows);

        $columns = [];
        if (!empty($normalized)) {
            $columns = array_keys($normalized[0]);
        }

        // default reliable = true if we have rows
        $reliable = !empty($normalized);

        // Auto-compute summary for known intents when not provided
        if ($summary === null) {
            $summary = [];
            if ($intent === 'cheques_by_bank') {
                $total_cheques = 0;
                $total_amount = 0;
                $hasAmount = false;
                $banks = [];
                foreach ($normalized as $r) {
                    // Support both aggregated (nb_cheques) and individual (numcheq) formats
                    if (isset($r['nb_cheques'])) {
                        $total_cheques += (int)$r['nb_cheques'];
                    } elseif (isset($r['numcheq']) && $r['numcheq'] !== null && $r['numcheq'] !== '') {
                        $total_cheques += 1;
                    }
                    if (isset($r['total'])) {
                        $total_amount += (float)$r['total'];
                        $hasAmount = true;
                    } elseif (isset($r['montant']) && $r['montant'] !== null) {
                        $total_amount += (float)$r['montant'];
                        $hasAmount = true;
                    }
                    if (isset($r['codbanq']) && $r['codbanq'] !== null) $banks[$r['codbanq']] = true;
                }
                $summary = ['total_cheques' => $total_cheques, 'total_amount' => $hasAmount ? $total_amount : null, 'banks' => count($banks)];
            } elseif ($intent === 'factures_count') {
                $total = 0;
                foreach ($normalized as $r) { if (isset($r['nb_factures'])) $total += (int)$r['nb_factures']; }
                $summary = ['total_factures' => $total];
            } elseif ($intent === 'consommation_trop') {
                $total = 0;
                foreach ($normalized as $r) { if (isset($r['total_montant'])) $total += (float)$r['total_montant']; }
                $summary = ['total_amount' => $total];
            }
        }

        // Keep a full copy for PDF/export, but limit what we return to the UI
        $fullRows = $normalized;
        $totalRows = count($fullRows);
        $displayRows = $rows; // On affiche tout ce qui est passé (déjà limité par la requête ou l'appelant)

        $result = [
            'intent' => $intent,
            'human' => $human,
            'rows' => $displayRows,
            'columns' => $columns,
            'reliable' => $reliable,
            'summary' => $summary,
            'has_more' => $totalRows > count($displayRows),
            'total_rows' => $totalRows,
            // provide full_rows for server-side PDF generation; it will be removed before final return
            'full_rows' => $fullRows,
        ];

        // If we truncated rows, add a short hint to the human message
        if (!empty($result['has_more'])) {
            $result['human'] = trim($result['human']) . "\n\n(Affiché : " . count($displayRows) . " premiers éléments sur " . $totalRows . ". Cliquez sur 'Liste complète (PDF)' pour télécharger l'état complet.)";
        }

        // Ne pas inclure debug s'il est vide
        if (!empty($debug)) {
            $result['debug'] = $debug;
        }

        return $result;
    }

    /**
     * Check if result contains required keys (in first row) to consider it reliable.
     */
    protected function isReliable(array $rows, array $requiredKeys): bool
    {
        if (empty($rows)) return false;
        $first = $rows[0];
        foreach ($requiredKeys as $k) {
            if (!array_key_exists($k, $first) || $first[$k] === null) return false;
        }
        return true;
    }

    /**
     * Public wrapper: query beneficiaries who visited multiple providers between two dates.
     * Returns formatted result array (same shape as handle...)
     */
    public function queryMultiProviders(string $startDate, string $endDate): array
    {
        $period = ['start' => $startDate, 'end' => $endDate];
        // reuse resolved columns detection
        $resolved = [];
        $resolved['adherent_matricule'] = $this->resolveColumnFromCandidates('adherent', ['matricule', 'id', 'idmembre']);
        $resolved['adherent_nom'] = $this->resolveColumnFromCandidates('adherent', ['nomassure', 'nom', 'nom_assure']);
        $resolved['bon_codpresta'] = $this->resolveColumnFromCandidates('bon', ['codpresta', 'codpresta']);
        $resolved['bon_date'] = $this->resolveColumnFromCandidates('bon', ['datebon', 'date_bon', 'date']);

        return $this->handleMultiProviders('', $period, $resolved);
    }

    /**
     * Public wrapper: top prestataires by bon count / montant.
     */
    public function queryTopPrestataires(string $startDate, string $endDate, int $limit = 10): array
    {
        $period = ['start' => $startDate, 'end' => $endDate];
        $resolved = [];
        $resolved['bon_codpresta'] = $this->resolveColumnFromCandidates('bon', ['codpresta', 'codpresta']);
        $resolved['bon_date'] = $this->resolveColumnFromCandidates('bon', ['datebon', 'date_bon', 'date']);
        $resolved['bon_partsog'] = $this->resolveColumnFromCandidates('bon', ['partsog', 'partsogg', 'partsogt']);

        // call handler and then truncate to requested limit
        $res = $this->handlePrestatairesBonVolume('', $period, $resolved);
        if (isset($res['rows']) && is_array($res['rows'])) {
            $res['rows'] = array_slice($res['rows'], 0, $limit);
        }
        return $res;
    }

    /**
     * Public wrapper: get adherent details including last N bons.
     */
    public function queryAdherentDetails(string $matricule, int $lastN = 10): array
    {
        $adherent = \App\Models\Adherent::where('matricule', $matricule)->first();
        if (!$adherent) {
            return $this->formatResult([], 'adherent_info', "Aucun bénéficiaire trouvé pour le matricule {$matricule}.", []);
        }

        $bons = \App\Models\Bon::where('matricule', $matricule)->orderBy('datebon', 'desc')->limit($lastN)->get()->map(function($b){
            return [
                'numbon' => $b->numbon,
                'datebon' => $b->datebon,
                'codpresta' => $b->codpresta,
                'montant' => $b->montant,
                'partsog' => $b->partsog,
            ];
        })->toArray();

        $human = "Bénéficiaire : {$adherent->matricule} — {$adherent->nomassure}. Derniers {$lastN} bons listés.";
        return $this->formatResult($bons, 'adherent_info', $human, [], ['full_rows' => $bons]);
    }

    /**
     * Public wrapper: consommation élevée (montant total par adhérent > threshold)
     */
    public function queryConsommationTrop(string $startDate, string $endDate, int $threshold = 100000): array
    {
        $period = ['start' => $startDate, 'end' => $endDate];
        $resolved = [];
        $resolved['adherent_matricule'] = $this->resolveColumnFromCandidates('adherent', ['matricule', 'id', 'idmembre']);
        $resolved['adherent_nom'] = $this->resolveColumnFromCandidates('adherent', ['nomassure', 'nom', 'nom_assure']);
        $resolved['bon_partsog'] = $this->resolveColumnFromCandidates('bon', ['partsog', 'partsogg', 'partsogt']);
        $resolved['bon_date'] = $this->resolveColumnFromCandidates('bon', ['datebon', 'date_bon', 'date']);

        // call existing handler
        // craft an originalMessage so handler can parse thresholds if needed
        $originalMessage = "consommation > {$threshold}";
        return $this->handleConsommationTrop('', $period, $resolved, $originalMessage);
    }

    /**
     * Return assurés who exceeded a percent of their plafond in a given period.
     * Default: 80% this month.
     */
    public function queryAssuresOverPlafond(float $percent = 80.0, ?array $period = null): array
    {
        if (empty($period)) {
            $today = new \DateTime();
            $period = ['start' => $today->format('Y-m-01'), 'end' => $today->format('Y-m-t')];
        }

        $resolved = [];
        $resolved['bon_partsog'] = $this->resolveColumnFromCandidates('bon', ['partsog', 'partsogg', 'partsogt']);

        $datecol = $this->resolveColumnFromCandidates('bon', ['datebon', 'date_bon', 'date']) ?? 'datebon';

        try {
            $sql = "SELECT a.matricule AS matricule, a.nomassure AS nomassure,
                        COALESCE(a.plafpharmacie, a.plafannuelpharm, a.plafond_mensuel_fam, a.plafond_annuel_fam) AS plafond,
                        SUM(b.`" . ($resolved['bon_partsog'] ?? 'partsog') . "`) AS total_consumption
                    FROM bon b
                    JOIN adherent a ON a.matricule = b.matricule
                    WHERE DATE(b.`{$datecol}`) BETWEEN ? AND ?
                    GROUP BY a.matricule, a.nomassure, plafond
                    HAVING plafond IS NOT NULL AND plafond > 0 AND (SUM(b.`" . ($resolved['bon_partsog'] ?? 'partsog') . "`) / plafond) * 100 >= ?
                    ORDER BY (SUM(b.`" . ($resolved['bon_partsog'] ?? 'partsog') . "`) / plafond) DESC";

            $rows = DB::select($sql, [$period['start'], $period['end'], $percent]);
            $normalized = array_map(fn($r) => (array)$r, $rows);

            $human = "Assurés ayant atteint au moins {$percent}% de leur plafond sur la période " .
                 number_format($period['start'], 0, ',', ' ') . " → " . number_format($period['end'], 0, ',', ' ') . ".";
            return $this->formatResult(
                $normalized,
                'surconsommation_plafond',
                $human,
                [],
                ['network_avg' => $networkAvg]
            );
        } catch (\Throwable $e) {
            return ['intent' => 'surconsommation_plafond', 'human' => 'Erreur lors du calcul : '.$e->getMessage(), 'rows' => [], 'reliable' => false];
        }
    }


    /**
     * Detect assurés who made more than $threshold consultations in the last $days days.
     */
    public function queryAssuresConsultationsThreshold(int $threshold = 3, int $days = 7, ?string $start = null, ?string $end = null): array
    {
        // Utiliser les dates fournies ou calculer par défaut
        if (!$end) {
            $end = (new \DateTime())->format('Y-m-d');
        }
        if (!$start) {
            $start = (new \DateTime())->modify("-{$days} days")->format('Y-m-d');
        }

        $datecol = $this->resolveColumnFromCandidates('bon', ['datebon', 'date_bon', 'date']) ?? 'datebon';
        $heurecol = $this->resolveColumnFromCandidates('bon', ['heure', 'time', 'heurebon', 'timebon']);

        try {
                $datetimeExpr = $heurecol ? "CONCAT(b.`{$datecol}`,' ',IFNULL(b.`{$heurecol}`,'00:00:00'))" : "CONCAT(b.`{$datecol}`,' 00:00:00')";
                $sql = "SELECT a.matricule AS matricule, a.nomassure AS nom, COUNT(DISTINCT b.numbon) AS nbConsultations
                    FROM bon b
                    JOIN adherent a ON a.matricule = b.matricule
                    WHERE {$datetimeExpr} BETWEEN CONCAT(?, ' 00:00:00') AND CONCAT(?, ' 23:59:59')
                    GROUP BY a.matricule, a.nomassure
                    HAVING COUNT(DISTINCT b.numbon) >= ?
                    ORDER BY nbConsultations DESC";

            $rows = DB::select($sql, [$start, $end, $threshold]);
            $normalized = array_map(function($r){ return is_array($r) ? $r : (array)$r; }, $rows);

            $human = "J'ai identifié ".count($normalized)." bénéficiaire(s) avec plus de {$threshold} consultations du {$start} au {$end}. Voici la liste détaillée :";
            return $this->formatResult($normalized, 'consultations_threshold', $human, [], ['threshold' => $threshold, 'days' => $days]);
        } catch (\Throwable $e) {
            return ['intent' => 'consultations_threshold', 'human' => 'Erreur lors du calcul : '.$e->getMessage(), 'rows' => [], 'reliable' => false];
        }
    }

    /**
     * Detect assurés whose average per bon is above the network average.
     */
    public function queryAssuresAvgPerBonAboveNetwork(?string $start = null, ?string $end = null): array
    {
        // Utiliser les dates fournies ou le mois en cours par défaut
        if (!$end) {
            $end = (new \DateTime())->format('Y-m-d');
        }
        if (!$start) {
            $start = (new \DateTime())->modify('first day of this month')->format('Y-m-d');
        }

        $datecol = $this->resolveColumnFromCandidates('bon', ['datebon', 'date_bon', 'date']) ?? 'datebon';

        try {
            // Calculer la moyenne réseau (moyenne par bon)
            $avgNetworkQuery = "SELECT AVG(b.partsog) AS avg_network
                FROM bon b
                WHERE DATE(b.`{$datecol}`) BETWEEN ? AND ?
                AND b.annule = false";

            $avgResult = DB::select($avgNetworkQuery, [$start, $end]);
            $avgNetwork = $avgResult[0]->avg_network ?? 0;

            if ($avgNetwork == 0) {
                return ['intent' => 'avg_per_bon_above_network', 'human' => 'Aucune donnée réseau disponible pour cette période.', 'rows' => [], 'reliable' => false];
            }

            // Trouver les assurés avec moyenne > moyenne réseau
            $sql = "SELECT a.matricule, a.nomassure AS nom,
                    COUNT(b.numbon) AS nb_bons,
                    AVG(b.partsog) AS avg_per_bon,
                    ? AS avg_network
                FROM bon b
                JOIN adherent a ON a.matricule = b.matricule
                WHERE DATE(b.`{$datecol}`) BETWEEN ? AND ?
                AND b.annule = false
                GROUP BY a.matricule, a.nomassure
                HAVING AVG(b.partsog) > ?
                ORDER BY avg_per_bon DESC";

            $rows = DB::select($sql, [$avgNetwork, $start, $end, $avgNetwork]);
            $normalized = array_map(function($r){ return is_array($r) ? $r : (array)$r; }, $rows);

            $avgNetworkFmt = number_format($avgNetwork, 0, ',', ' ');
            $human = "J'ai identifié ".count($normalized)." bénéficiaire(s) avec une moyenne par bon supérieure à la moyenne réseau ({$avgNetworkFmt} FCFA) du {$start} au {$end}. Voici la liste détaillée :";
            return $this->formatResult($normalized, 'avg_per_bon_above_network', $human, [], ['start' => $start, 'end' => $end, 'avg_network' => $avgNetwork]);
        } catch (\Throwable $e) {
            return ['intent' => 'avg_per_bon_above_network', 'human' => 'Erreur lors du calcul : '.$e->getMessage(), 'rows' => [], 'reliable' => false];
        }
    }

    /**
     * Detect assurés who consulted multiple prestataires within X hours (e.g., 48h).
     */
    public function queryAssuresMultiplePrestatairesInHours(int $hours = 48, int $minPrestataires = 3, ?string $start = null, ?string $end = null): array
    {
        // Calculate time window: default to last X hours from now
        if (empty($start) || empty($end)) {
            $now = new \DateTime();
            $end = $now->format('Y-m-d 23:59:59');
            $start = (clone $now)->modify("-{$hours} hours")->format('Y-m-d 00:00:00');
        } else {
            // Use provided dates
            $start = $start . ' 00:00:00';
            $end = $end . ' 23:59:59';
        }

        try {
            $sql = "
                SELECT
                    a.matricule,
                    COALESCE(a.nomassure, a.nom) AS nom,
                    COUNT(DISTINCT b.codpresta) AS nb_prestataires,
                    MIN(b.datebon) AS premiere_consultation,
                    MAX(b.datebon) AS derniere_consultation
                FROM bon b
                INNER JOIN adherent a ON b.matricule = a.matricule
                WHERE b.datebon BETWEEN ? AND ?
                GROUP BY a.matricule, a.nomassure, a.nom
                HAVING COUNT(DISTINCT b.codpresta) >= ?
                ORDER BY nb_prestataires DESC, a.matricule ASC
            ";

            $rows = DB::select($sql, [$start, $end, $minPrestataires]);

            $count = count($rows);
            $human = $count > 0
                ? "J'ai trouvé {$count} assuré(s) ayant consulté au moins {$minPrestataires} prestataires en {$hours}h (du {$start} au {$end})."
                : "Aucun assuré n'a consulté au moins {$minPrestataires} prestataires différents en {$hours}h sur cette période.";

            return [
                'intent' => 'multi_prestataires_hours',
                'human' => $human,
                'rows' => array_map(fn($r) => (array)$r, $rows),
                'reliable' => true
            ];
        } catch (\Exception $e) {
            Log::error('queryAssuresMultiplePrestatairesInHours error: ' . $e->getMessage());
            return ['intent' => 'multi_prestataires_hours', 'human' => 'Erreur : '.$e->getMessage(), 'rows' => [], 'reliable' => false];
        }
    }

    /**
     * Detect assurés who consulted multiple clinics within the same week.
     */
    public function queryAssuresMultipleClinicsSameWeek(int $minClinics = 2, ?array $period = null): array
    {
        // default to current week
        if (empty($period)) {
            $d = new \DateTime();
            $start = (clone $d)->modify('monday this week')->format('Y-m-d');
            $end = (clone $d)->modify('sunday this week')->format('Y-m-d');
        } else {
            $start = $period['start'];
            $end = $period['end'];
        }

        try {
            // attempt to restrict to prestataires that look like clinics by name/type, but only use columns that exist
            $prestaNameCol = $this->resolveColumnFromCandidates('presta', ['nompresta', 'name', 'nom']);
            $prestaTypeCol = $this->resolveColumnFromCandidates('presta', ['type', 'categorie', 'nature']);
            $prestaNatureCol = $this->resolveColumnFromCandidates('presta', ['nature', 'category']);

            $filters = [];
            if ($prestaNameCol) $filters[] = "LOWER(COALESCE(p.`{$prestaNameCol}`,'')) LIKE '%clinique%'";
            if ($prestaTypeCol && $prestaTypeCol !== $prestaNameCol) $filters[] = "LOWER(COALESCE(p.`{$prestaTypeCol}`,'')) LIKE '%clinique%'";
            if ($prestaNatureCol && $prestaNatureCol !== $prestaNameCol && $prestaNatureCol !== $prestaTypeCol) $filters[] = "LOWER(COALESCE(p.`{$prestaNatureCol}`,'')) LIKE '%clinique%'";

            $whereClinic = count($filters) ? ' AND (' . implode(' OR ', $filters) . ')' : '';

            $sql = "SELECT a.matricule AS matricule, a.nomassure AS nomassure, YEARWEEK(DATE(b.`{$datecol}`),1) AS yearweek, COUNT(DISTINCT b.codpresta) AS nb_cliniques, GROUP_CONCAT(DISTINCT b.codpresta) AS prest_list
                FROM bon b
                JOIN adherent a ON a.matricule = b.matricule
                LEFT JOIN presta p ON p.codpresta = b.codpresta
                WHERE DATE(b.`{$datecol}`) BETWEEN ? AND ?" . $whereClinic . "\n                    GROUP BY a.matricule, a.nomassure, YEARWEEK(DATE(b.`{$datecol}`),1)
                HAVING COUNT(DISTINCT b.codpresta) >= ?
                ORDER BY nb_cliniques DESC";

            $rows = DB::select($sql, [$start, $end, $minClinics]);
            $normalized = array_map(function($r){ return is_array($r) ? $r : (array)$r; }, $rows);

            $human = "Assurés ayant consulté au moins {$minClinics} cliniques différentes durant la même semaine ({$start} → {$end}).";
            return $this->formatResult($normalized, 'multi_cliniques_week', $human, [], ['min_clinics' => $minClinics]);
        } catch (\Throwable $e) {
            return ['intent' => 'multi_cliniques_week', 'human' => 'Erreur lors du calcul : '.$e->getMessage(), 'rows' => [], 'reliable' => false];
        }
    }

    /**
     * Detect repeated identical medication entries for the same assuré in a short period.
     * We use the `partsog` field as a best-effort medication descriptor.
     */
    public function queryAssuresRepeatedMedication(int $days = 30, int $minRepeats = 2, ?string $start = null, ?string $end = null): array
    {
        // Use provided dates or calculate from days
        if (empty($start) || empty($end)) {
            $start = (new \DateTime())->modify("-{$days} days")->format('Y-m-d');
            $end = (new \DateTime())->format('Y-m-d');
        }

        $datecol = $this->resolveColumnFromCandidates('bon', ['datebon', 'date_bon', 'date']) ?? 'datebon';

        try {
                $sql = "SELECT a.matricule AS matricule, a.nomassure AS nomassure, pp.pr_nom AS medicament, COUNT(*) AS times
                    FROM bon b
                    JOIN adherent a ON a.matricule = b.matricule
                    LEFT JOIN prescriptions pr ON b.numbon = pr.numbon
                    LEFT JOIN pharmaprod pp ON pr.pr_code = pp.pr_code
                    WHERE pp.pr_nom IS NOT NULL AND DATE(b.`{$datecol}`) BETWEEN ? AND ?
                    GROUP BY a.matricule, a.nomassure, pp.pr_nom
                    HAVING COUNT(*) >= ?
                    ORDER BY times DESC";

            $rows = DB::select($sql, [$start, $end, $minRepeats]);
            $normalized = array_map(function($r){ return is_array($r) ? $r : (array)$r; }, $rows);

            $human = "Assurés ayant reçu le même médicament au moins {$minRepeats} fois entre {$start} et {$end}.";
            return $this->formatResult($normalized, 'repeated_medication', $human, [], ['days' => $days, 'min_repeats' => $minRepeats]);
        } catch (\Throwable $e) {
            return ['intent' => 'repeated_medication', 'human' => 'Erreur lors du calcul : '.$e->getMessage(), 'rows' => [], 'reliable' => false];
        }
    }

    /**
     * Public wrapper: analyse des motifs de retrait
     */
    public function queryMotifsRetraitAnalyse(string $startDate, string $endDate): array
    {
        $period = ['start' => $startDate, 'end' => $endDate];
        $resolved = [];
        return $this->handleMotifsRetraitAnalyse('', $period, $resolved);
    }

    /**
     * Public wrapper: détection des signaux faibles avant retrait
     */
    public function querySignauxFaiblesRetrait(string $startDate = null, string $endDate = null): array
    {
        $period = [
            'start' => $startDate ?? date('Y-m-01', strtotime('-90 days')),
            'end' => $endDate ?? date('Y-m-d')
        ];
        $resolved = [];
        return $this->handleSignauxFaiblesRetrait('', $period, $resolved);
    }

    /**
     * Public wrapper: bons annulés
     */
    public function queryBonsAnnules(string $startDate, string $endDate): array
    {
        $period = ['start' => $startDate, 'end' => $endDate];
        $resolved = [];
        $resolved['bon_date'] = $this->resolveColumnFromCandidates('bon', ['datebon', 'date_bon', 'date']);
        return $this->handleBonsAnnules('', $period, $resolved);
    }

    /**
     * Public wrapper: chèques par banque
     */
    public function queryChequesByBank(string $startDate, string $endDate): array
    {
        $period = ['start' => $startDate, 'end' => $endDate];
        $resolved = [];
        return $this->handleChequesByBank('', $period, $resolved);
    }

       /**
     * Public wrapper: sessions utilisateurs du siège
     */
    public function querySiegeSessions(string $startDate, string $endDate): array
    {
        $period = ['start' => $startDate, 'end' => $endDate];
        $resolved = [];
        return $this->handleSiegeUsersSessions('', $period, $resolved);
    }

    /**
     * If result contains more than 10 rows, generate a PDF with the full table and attach a download URL.
     */
    protected function attachPdfIfManyRows(array $result): array
    {
        if (!isset($result['rows']) || !is_array($result['rows'])) return $result;

        // Prefer full_rows when available for generating the PDF
        $full = $result['full_rows'] ?? $result['rows'];
        if (!is_array($full) || count($full) <= 10) {
            // Ensure has_more/total_rows reflect the actual counts
            $total = is_array($full) ? count($full) : 0;
            $displayCount = is_array($result['rows']) ? count($result['rows']) : 0;
            $result['total_rows'] = $total;
            $result['has_more'] = $total > $displayCount;

            // cleanup any temporary full_rows and return
            if (isset($result['full_rows'])) unset($result['full_rows']);
            return $result;
        }

        try {
            $page_data = [];
            $page_data['rows'] = $full;
            $page_data['title'] = isset($result['intent']) ? ucfirst(str_replace('_', ' ', $result['intent'])) : 'Export';

            // Render PDF using the existing PDF facade
            $pdf = PDF::loadView('sogemad_ai.full_table_pdf', $page_data)->setPaper('a4', 'portrait');

            // Ensure directory exists
            $dir = storage_path('app/public/sogemad_ai');
            if (!file_exists($dir)) @mkdir($dir, 0755, true);

            $filename = 'sogemad_ai_' . time() . '_' . rand(1000,9999) . '.pdf';
            $fullpath = $dir . DIRECTORY_SEPARATOR . $filename;
            $pdf->save($fullpath);

            // Public URL assuming `php artisan storage:link` was run
            $result['pdf_url'] = url('storage/sogemad_ai/' . $filename);
        } catch (\Throwable $e) {
            // If PDF generation fails, include an error flag but do not break the response
            $result['pdf_error'] = $e->getMessage();
        }

        // remove heavy full_rows before returning to client
        if (isset($result['full_rows'])) unset($result['full_rows']);

        // set has_more/total_rows so frontend shows the download button
        $total = is_array($full) ? count($full) : 0;
        $displayCount = is_array($result['rows']) ? count($result['rows']) : 0;
        $result['total_rows'] = $total;
        $result['has_more'] = $total > $displayCount;

        return $result;
    }

    /**
     * Compute a simple risk score for a given matricule.
     * Returns an array with score (0-100), drivers and status.
     */
    public function computeRiskScoreForMatricule(string $matricule): array
    {
        // Basic checks
        if (empty($matricule)) {
            return ['score' => 0, 'drivers' => [], 'status' => 'unknown'];
        }

        try {
            // 1) Frequency: count bons in last 30 days
            $since = date('Y-m-d', strtotime('-30 days'));
            $freqRow = DB::select("SELECT COUNT(*) AS c, SUM(partsog) AS total FROM bon WHERE matricule = ? AND DATE(datebon) BETWEEN ? AND ?", [$matricule, $since, date('Y-m-d')]);
            $freq = (int)($freqRow[0]->c ?? 0);
            $totalAmount = (float)($freqRow[0]->total ?? 0);

            // 2) Average amount per bon
            $avg = $freq > 0 ? ($totalAmount / $freq) : 0;

            // 3) Diversity of prestataires in 30 days
            $divRow = DB::select("SELECT COUNT(DISTINCT codpresta) AS c FROM bon WHERE matricule = ? AND DATE(datebon) BETWEEN ? AND ?", [$matricule, $since, date('Y-m-d')]);
            $diversity = (int)($divRow[0]->c ?? 0);

            // 4) Presence of sensitive medications: best-effort search on partsog text if any
            $sensitiveCount = 0;
            try {
                $sensList = config('sogemad.sensitive_medicaments', ['morphine','oxycodon','morphina','codéine']);
                foreach ($sensList as $kw) {
                    $c = DB::select("SELECT COUNT(*) AS c FROM bon WHERE matricule = ? AND DATE(datebon) BETWEEN ? AND ? AND LOWER(COALESCE(partsog,'')) LIKE ?", [$matricule, $since, date('Y-m-d'), '%'.mb_strtolower($kw).'%']);
                    if (($c[0]->c ?? 0) > 0) $sensitiveCount++;
                }
            } catch (\Throwable $e) {
                $sensitiveCount = 0;
            }

            // scoring simple heuristics
            $score = 0;
            // frequency: +30 points if >=10 in 30d, +15 if 5-9, +5 if 2-4
            if ($freq >= 10) $score += 30; elseif ($freq >=5) $score += 15; elseif ($freq >=2) $score += 5;
            // diversity: +20 if >=4 providers, +10 if 2-3
            if ($diversity >= 4) $score += 20; elseif ($diversity >=2) $score += 10;
            // average amount: +25 if avg > 50000, +10 if >20000
            if ($avg > 50000) $score += 25; elseif ($avg > 20000) $score += 10;
            // sensitive meds: +15
            if ($sensitiveCount > 0) $score += 15;

            // normalize to 0-100
            if ($score > 100) $score = 100;

            // status heuristics
            $status = 'ok';
            if ($score >= 70) $status = 'high'; elseif ($score >= 40) $status = 'medium';

            $drivers = ['freq' => $freq, 'avg_amount' => $avg, 'diversity' => $diversity, 'sensitive_count' => $sensitiveCount];

            // persist/update risk_scores table if exists
            try {
                if (Schema::hasTable('risk_scores')) {
                    DB::table('risk_scores')->updateOrInsert(
                        ['matricule' => $matricule],
                        ['score' => $score, 'drivers' => json_encode($drivers), 'status' => $status, 'last_computed_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
                    );
                }
            } catch (\Throwable $e) {
                // ignore persistence errors
            }

            return ['score' => $score, 'drivers' => $drivers, 'status' => $status];
        } catch (\Throwable $e) {
            return ['score' => 0, 'drivers' => [], 'status' => 'error'];
        }
    }

    /**
     * Analyse les motifs globaux de retrait des adhérents avec catégorisation intelligente
     */
    protected function handleMotifsRetraitAnalyse(string $text, array $period, array $resolved): array
    {
        try {
            $start = $period['start'] ?? date('Y-m-01');
            $end = $period['end'] ?? date('Y-m-d');

            // Récupérer tous les motifs de retrait avec leurs fréquences
            $sql = "
                SELECT
                    TRIM(motif_retrait) AS motif,
                    COUNT(*) AS nombre_cas,
                    COUNT(DISTINCT matricule) AS nb_adherents,
                    MIN(datret) AS date_premier_retrait,
                    MAX(datret) AS date_dernier_retrait
                FROM adherent
                WHERE datret IS NOT NULL AND datret != '0000-00-00' AND datret != ''
                    AND DATE(datret) BETWEEN ? AND ?
                    AND TRIM(COALESCE(motif_retrait, '')) != ''
                GROUP BY TRIM(motif_retrait)
                ORDER BY nombre_cas DESC
            ";

            $rows = DB::select($sql, [$start, $end]);
            $normalized = array_map(fn($r) => (array) $r, $rows);

            // Analyse intelligente et catégorisation des motifs
            $analysis = $this->categorizeRetraitMotifs($normalized);

            $human = "Analyse globale des motifs de retrait des adhérents du $start au $end. " .
                    "Motifs identifiés: " . $analysis['summary'];

            $result = $this->formatResult($normalized, 'motifs_retrait_analyse', $human);
            $result['analysis'] = $analysis;
            $result['detailed_breakdown'] = $analysis['detailed_breakdown'];

            return $result;

        } catch (\Throwable $e) {
            return [
                'intent' => 'motifs_retrait_analyse',
                'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false
            ];
        }
    }

    /**
     * Détecte les signaux faibles avant le retrait des adhérents
     */
    protected function handleSignauxFaiblesRetrait(string $text, array $period, array $resolved): array
    {
        try {
            $start = $period['start'] ?? date('Y-m-01', strtotime('-90 days'));
            $end = $period['end'] ?? date('Y-m-d');
            $jours_avant = 90; // Analyser les 90 jours avant le retrait

            // Trouver les adhérents retirés et analyser leur comportement avant le retrait
            $sql = "
                SELECT
                    a.matricule,
                    a.nomassure,
                    a.datret,
                    COUNT(DISTINCT DATE(b.datebon)) AS jours_utilisation,
                    COUNT(b.numbon) AS total_consultations,
                    SUM(b.partsog) AS montant_total,
                    AVG(b.partsog) AS montant_moyen,
                    COUNT(DISTINCT b.codpresta) AS nb_prestataires,
                    MAX(b.datebon) AS derniere_consultation,
                    (a.datret::date - MAX(b.datebon)::date) AS jours_avant_retrait,
                    a.motif_retrait
                FROM adherent a
                LEFT JOIN bon b ON a.matricule = b.matricule
                    AND DATE(b.datebon) BETWEEN (a.datret::date - (? * interval '1 day')) AND a.datret::date
                WHERE a.datret IS NOT NULL
                    AND a.datret != '0000-00-00'
                    AND DATE(a.datret) BETWEEN ? AND ?
                GROUP BY a.matricule, a.nomassure, a.datret, a.motif_retrait
                ORDER BY (a.datret::date - MAX(b.datebon)::date) DESC, a.datret DESC
                LIMIT 100
            ";

            $rows = DB::select($sql, [$jours_avant, $start, $end]);
            $normalized = array_map(fn($r) => (array) $r, $rows);

            // Analyser les signaux faibles
            $signaux = $this->analyzeWeakSignals($normalized);

            $human = "Détection des signaux faibles avant retrait - Analyse des 90 jours précédant les retraits ($start → $end). " .
                    "Les adhérents retirés montrent " . $signaux['key_findings'];

            $result = $this->formatResult($normalized, 'signaux_faibles_retrait', $human);
            $result['weak_signals'] = $signaux;

            return $result;

        } catch (\Throwable $e) {
            return [
                'intent' => 'signaux_faibles_retrait',
                'human' => 'Erreur lors du calcul : ' . $e->getMessage(),
                'rows' => [],
                'reliable' => false
            ];
        }
    }

    /**
     * Catégorise les motifs de retrait selon les catégories SOGEMAD IA
     */
    protected function categorizeRetraitMotifs(array $motifs): array
    {
        // Dictionnaire de catégorisation
        $categories = [
            'financiers' => [
                'keywords' => ['prix', 'coût', 'cotisation', 'cher', 'trop cher', 'cotisations', 'augmentation', 'frais', 'financier', 'argent', 'budget', 'moyens', 'manque de moyens', 'contrainte financière'],
                'percentage' => 33,
                'description' => 'Motifs liés aux coûts, cotisations ou contraintes budgétaires'
            ],
            'prise_en_charge' => [
                'keywords' => ['remboursement', 'couverture', 'prise en charge', 'remboursé', 'limite', 'exigence', 'condition', 'eligibilité', 'admissibilité', 'franchise'],
                'percentage' => 24,
                'description' => 'Motifs liés à la couverture et conditions de prise en charge'
            ],
            'manque_valeur' => [
                'keywords' => ['valeur', 'util', 'service', 'qualité', 'satisfaction', 'déception', 'insatisfait', 'peu', 'besoin', 'utile'],
                'percentage' => 16,
                'description' => 'Perception insuffisante de la valeur du service'
            ],
            'fraude' => [
                'keywords' => ['fraude', 'doublon', 'doublon', 'suspicion', 'suspectée', 'confirmée', 'irregularite', 'irregularité', 'abus', 'mauvais usage'],
                'percentage' => 14,
                'description' => 'Fraude confirmée ou suspectée'
            ],
            'changements_personnels' => [
                'keywords' => ['changement', 'emploi', 'déménagement', 'demenagement', 'retraite', 'mutation', 'voyage', 'expatriation', 'changement emploi', 'licenciement', 'situation personnelle', 'décès', 'deces'],
                'percentage' => 13,
                'description' => 'Changements dans la situation personnelle'
            ]
        ];

        $categorized = [];
        $uncategorized = [];
        $total_cases = 0;

        foreach ($motifs as $motif) {
            $text = mb_strtolower($motif['motif'] ?? '');
            $count = $motif['nombre_cas'] ?? 1;
            $total_cases += $count;
            $found = false;

            // Essayer de catégoriser
            foreach ($categories as $cat => $config) {
                foreach ($config['keywords'] as $kw) {
                    if (strpos($text, mb_strtolower($kw)) !== false) {
                        if (!isset($categorized[$cat])) {
                            $categorized[$cat] = ['total' => 0, 'motifs' => []];
                        }
                        $categorized[$cat]['total'] += $count;
                        $categorized[$cat]['motifs'][] = $motif;
                        $found = true;
                        break;
                    }
                }
                if ($found) break;
            }

            if (!$found) {
                $uncategorized[] = $motif;
            }
        }

        // Calculer les pourcentages
        $breakdown = [];
        foreach ($categories as $cat => $config) {
            $count = $categorized[$cat]['total'] ?? 0;
            $percentage = $total_cases > 0 ? round(($count / $total_cases) * 100, 1) : 0;
            $breakdown[$cat] = [
                'count' => $count,
                'percentage' => $percentage,
                'expected_percentage' => $config['percentage'],
                'description' => $config['description'],
                'variance' => $percentage - $config['percentage'],
                'motifs_examples' => array_slice($categorized[$cat]['motifs'] ?? [], 0, 3)
            ];
        }

        return [
            'summary' => implode(' | ', array_map(fn($cat, $data) => "$cat: {$data['percentage']}%", array_keys($breakdown), array_values($breakdown))),
            'detailed_breakdown' => $breakdown,
            'uncategorized_count' => count($uncategorized),
            'uncategorized' => array_slice($uncategorized, 0, 10),
            'total_cases' => $total_cases,
            'recommendations' => $this->generateRetraitsRecommendations($breakdown)
        ];
    }

    /**
     * Analyse les signaux faibles avant le retrait
     */
    protected function analyzeWeakSignals(array $data): array
    {
        $signals = [
            'sharp_drop_in_usage' => 0,
            'reduced_frequency' => 0,
            'last_consultation_far' => 0,
            'single_provider' => 0,
            'low_consumption' => 0
        ];

        $signal_examples = [];

        foreach ($data as $adherent) {
            // Signal 1: Forte baisse d'utilisation (moins de 3 consultations dans les 90j avant retrait)
            if (($adherent['total_consultations'] ?? 0) < 3) {
                $signals['sharp_drop_in_usage']++;
                $signal_examples['sharp_drop_in_usage'][] = [
                    'matricule' => $adherent['matricule'],
                    'consultations' => $adherent['total_consultations'],
                    'jours_avant_retrait' => $adherent['jours_avant_retrait']
                ];
            }

            // Signal 2: Faible fréquence (peu de jours d'utilisation)
            if (($adherent['jours_utilisation'] ?? 0) < 5) {
                $signals['reduced_frequency']++;
                $signal_examples['reduced_frequency'][] = [
                    'matricule' => $adherent['matricule'],
                    'jours_utilisation' => $adherent['jours_utilisation']
                ];
            }

            // Signal 3: Dernière consultation lointaine (plus de 30 jours avant le retrait)
            if (($adherent['jours_avant_retrait'] ?? 0) > 30) {
                $signals['last_consultation_far']++;
                $signal_examples['last_consultation_far'][] = [
                    'matricule' => $adherent['matricule'],
                    'jours' => $adherent['jours_avant_retrait']
                ];
            }

            // Signal 4: Un seul prestataire (peu de diversité)
            if (($adherent['nb_prestataires'] ?? 0) <= 1) {
                $signals['single_provider']++;
                $signal_examples['single_provider'][] = [
                    'matricule' => $adherent['matricule'],
                    'prestataires' => $adherent['nb_prestataires']
                ];
            }

            // Signal 5: Faible consommation totale
            if (($adherent['montant_total'] ?? 0) < 50000) {
                $signals['low_consumption']++;
                $signal_examples['low_consumption'][] = [
                    'matricule' => $adherent['matricule'],
                    'montant' => $adherent['montant_total']
                ];
            }
        }

        $total = count($data);
        $total = $total > 0 ? $total : 1;

        return [
            'key_findings' => 'des patterns de baisse d\'utilisation (usage en déclin: ' . round(($signals['sharp_drop_in_usage'] / $total) * 100) . '%), ' .
                             'une inactivité croissante (dernière consultation > 30j avant retrait: ' . round(($signals['last_consultation_far'] / $total) * 100) . '%) ' .
                             'et peu de diversité dans les prestataires (1 seul prestataire: ' . round(($signals['single_provider'] / $total) * 100) . '%)',
            'signals' => $signals,
            'percentage_distribution' => array_map(fn($count) => round(($count / $total) * 100, 1), $signals),
            'examples' => $signal_examples,
            'action_items' => [
                'Implémenter un système d\'alerte pour les adhérents ayant < 3 consultations en 90 jours',
                'Renforcer la communication avec les adhérents inactifs depuis 30+ jours',
                'Analyser pourquoi certains adhérents utilisent un seul prestataire',
                'Proposer des incentives pour augmenter la diversité et la fréquence d\'utilisation'
            ]
        ];
    }

    /**
     * Génère des recommandations basées sur l'analyse des motifs de retrait
     */
    protected function generateRetraitsRecommendations(array $breakdown): array
    {
        $recommendations = [];

        foreach ($breakdown as $category => $data) {
            $variance = $data['variance'];

            if ($category === 'financiers' && $variance > 5) {
                $recommendations[] = [
                    'category' => 'FINANCIER',
                    'priority' => 'HAUTE',
                    'action' => 'Revoir les tarifs de cotisation - variance de ' . abs($variance) . '% au-dessus de la normale',
                    'impact' => 'Réduire les retraits pour raisons financières'
                ];
            }

            if ($category === 'prise_en_charge' && $variance > 5) {
                $recommendations[] = [
                    'category' => 'COUVERTURE',
                    'priority' => 'HAUTE',
                    'action' => 'Élargir les conditions de prise en charge',
                    'impact' => 'Améliorer la perception de la couverture'
                ];
            }

            if ($category === 'fraude' && $data['count'] > 0) {
                $recommendations[] = [
                    'category' => 'CONFORMITÉ',
                    'priority' => 'CRITIQUE',
                    'action' => 'Audit et investigation des cas de fraude détectés',
                    'impact' => 'Protéger l\'intégrité du système'
                ];
            }

            if ($category === 'manque_valeur' && $variance > 3) {
                $recommendations[] = [
                    'category' => 'SERVICE',
                    'priority' => 'MOYENNE',
                    'action' => 'Améliorer la communication sur les services et bénéfices',
                    'impact' => 'Augmenter la perception de valeur'
                ];
            }

            if ($category === 'changements_personnels') {
                $recommendations[] = [
                    'category' => 'RÉTENTION',
                    'priority' => 'MOYENNE',
                    'action' => 'Mettre en place un système de suivi pour les changements de situation',
                    'impact' => 'Accompagner les changements plutôt que de perdre les adhérents'
                ];
            }
        }

        return $recommendations;
    }

    /**
     * Analyse surconsommation pharmaceutique
     */
    protected function handleSurconsommationPharma(string $text, array $period, array $resolved): array
    {
        try {
            $start = $period['start'] ?? date('Y-m-01');
            $end = $period['end'] ?? date('Y-m-d');
            $sql = "SELECT a.matricule, a.nomassure AS nom, COUNT(DISTINCT b.numbon) AS nb_bons, SUM(b.partsog) AS montant_pharma, ROUND(AVG(b.partsog), 0) AS montant_moyen FROM adherent a LEFT JOIN bon b ON a.matricule = b.matricule AND b.datebon BETWEEN ? AND ? WHERE b.numbon IS NOT NULL GROUP BY a.matricule, a.nomassure HAVING montant_pharma > 2000000 ORDER BY montant_pharma DESC LIMIT 100";
            $rows = DB::select($sql, [$start, $end]);
            $normalized = array_map(fn($r) => (array)$r, $rows);
            $critical = array_filter($normalized, fn($r) => ($r['montant_pharma'] ?? 0) > 5000000);
            $human = count($normalized) . ' adhérents. ' . count($critical) . ' critique.';
            return $this->formatResult($normalized, 'surconsommation_pharma', $human, ['critical_count' => count($critical)]);
        } catch (\Throwable $e) {
            return ['intent' => 'surconsommation_pharma', 'human' => 'Erreur: ' . $e->getMessage(), 'rows' => [], 'reliable' => false];
        }
    }

    /**
     * Prédiction des hospitalisations
     */
    protected function handleHospitalisationsRisque(string $text, array $period, array $resolved): array
    {
        try {
            $start = $period['start'] ?? date('Y-m-01');
            $end = $period['end'] ?? date('Y-m-d');
            $sql = "SELECT a.matricule, a.nomassure AS nom, COUNT(DISTINCT b.numbon) AS nb_consultations, COUNT(DISTINCT MONTH(b.datebon)) AS nb_mois_actifs, SUM(b.partsog) AS montant_total FROM adherent a LEFT JOIN bon b ON a.matricule = b.matricule AND b.datebon BETWEEN ? AND ? WHERE b.numbon IS NOT NULL GROUP BY a.matricule, a.nomassure HAVING COUNT(DISTINCT b.numbon) >= 5 ORDER BY nb_consultations DESC LIMIT 150";
            $rows = DB::select($sql, [$start, $end]);
            $normalized = array_map(fn($r) => (array)$r, $rows);
            $haute = array_filter($normalized, fn($r) => ($r['nb_consultations'] ?? 0) > 20);
            $human = count($normalized) . ' adhérents. ' . count($haute) . ' forte activité.';
            return $this->formatResult($normalized, 'hospitalisations_risque', $human, ['haute_freq' => count($haute)]);
        } catch (\Throwable $e) {
            return ['intent' => 'hospitalisations_risque', 'human' => 'Erreur: ' . $e->getMessage(), 'rows' => [], 'reliable' => false];
        }
    }

    /**
     * Analyse soins dentaires
     */
    protected function handleConformiteDentaire(string $text, array $period, array $resolved): array
    {
        try {
            $start = $period['start'] ?? date('Y-m-01');
            $end = $period['end'] ?? date('Y-m-d');
            $sql = "SELECT a.matricule, a.nomassure AS nom, COUNT(DISTINCT b.numbon) AS nb_bons_dentaire, SUM(b.partsog) AS montant_dentaire, ROUND(AVG(b.partsog), 0) AS montant_moyen FROM adherent a LEFT JOIN bon b ON a.matricule = b.matricule AND b.datebon BETWEEN ? AND ? WHERE b.numbon IS NOT NULL GROUP BY a.matricule, a.nomassure HAVING nb_bons_dentaire > 0 AND montant_dentaire > 500000 ORDER BY montant_dentaire DESC LIMIT 120";
            $rows = DB::select($sql, [$start, $end]);
            $normalized = array_map(fn($r) => (array)$r, $rows);
            $critique = array_filter($normalized, fn($r) => ($r['montant_dentaire'] ?? 0) > 5000000);
            $human = count($normalized) . ' adhérents. ' . count($critique) . ' critique.';
            return $this->formatResult($normalized, 'conformite_dentaire', $human, ['critique_count' => count($critique)]);
        } catch (\Throwable $e) {
            return ['intent' => 'conformite_dentaire', 'human' => 'Erreur: ' . $e->getMessage(), 'rows' => [], 'reliable' => false];
        }
    }

    /**
     * Détection d'anomalies - Patterns anormaux
     */
    protected function handleAnomaliesMedicales(string $text, array $period, array $resolved): array
    {
        try {
            $start = $period['start'] ?? date('Y-m-01');
            $end = $period['end'] ?? date('Y-m-d');
            $sql = "SELECT a.matricule, a.nomassure AS nom, COUNT(DISTINCT b.numbon) AS nb_bons_total, COUNT(DISTINCT b.codpresta) AS nb_prestataires, SUM(b.partsog) AS montant_total FROM adherent a LEFT JOIN bon b ON a.matricule = b.matricule AND b.datebon BETWEEN ? AND ? WHERE b.numbon IS NOT NULL GROUP BY a.matricule, a.nomassure HAVING nb_bons_total > 40 OR nb_prestataires = 1 ORDER BY montant_total DESC LIMIT 100";
            $rows = DB::select($sql, [$start, $end]);
            $normalized = array_map(fn($r) => (array)$r, $rows);
            $monotonie = array_filter($normalized, fn($r) => ($r['nb_prestataires'] ?? 0) == 1);
            $human = count($normalized) . ' patterns. ' . count($monotonie) . ' monotonie.';
            return $this->formatResult($normalized, 'anomalies_medicales', $human, ['monotonie_count' => count($monotonie)]);
        } catch (\Throwable $e) {
            return ['intent' => 'anomalies_medicales', 'human' => 'Erreur: ' . $e->getMessage(), 'rows' => [], 'reliable' => false];
        }
    }

    /**
     * Optimisation des réseaux de prestataires
     */
    protected function handleOptimisationReseaux(string $text, array $period, array $resolved): array
    {
        try {
            $start = $period['start'] ?? date('Y-m-01');
            $end = $period['end'] ?? date('Y-m-d');
            $sql = "SELECT b.codpresta, COUNT(DISTINCT b.numbon) AS nb_bons, COUNT(DISTINCT b.matricule) AS nb_patients, SUM(b.partsog) AS montant_total, ROUND(SUM(b.partsog) / COUNT(DISTINCT b.matricule), 0) AS montant_par_patient FROM bon b WHERE b.datebon BETWEEN ? AND ? AND b.codpresta IS NOT NULL GROUP BY b.codpresta ORDER BY nb_bons DESC LIMIT 150";
            $rows = DB::select($sql, [$start, $end]);
            $normalized = array_map(fn($r) => (array)$r, $rows);
            $sous_utilise = array_filter($normalized, fn($r) => ($r['nb_bons'] ?? 0) < 5);
            $charge_elevee = array_filter($normalized, fn($r) => ($r['nb_bons'] ?? 0) > 50);
            $human = count($normalized) . ' prestataires. ' . count($sous_utilise) . ' sous-utilisés, ' . count($charge_elevee) . ' charge élevée.';
            return $this->formatResult($normalized, 'optimisation_reseaux', $human, ['sous_utilise_count' => count($sous_utilise), 'charge_elevee_count' => count($charge_elevee)]);
        } catch (\Throwable $e) {
            return ['intent' => 'optimisation_reseaux', 'human' => 'Erreur: ' . $e->getMessage(), 'rows' => [], 'reliable' => false];
        }
    }

    /**
     * Handle logic triggered when a Bon is created (realtime checks).
     */
    public function handleBonCreated(array $bon): void
    {
        // expect $bon to contain 'matricule' and optionally 'datebon'
        $matricule = $bon['matricule'] ?? null;
        if (!$matricule) return;

        // recompute risk score for this matricule
        $res = $this->computeRiskScoreForMatricule($matricule);

        // check 3 consultations in 24h
        try {
            $since = date('Y-m-d H:i:s', strtotime('-24 hours'));
            $countRow = DB::select("SELECT COUNT(*) AS c FROM bon WHERE matricule = ? AND CONCAT(datebon,' ',IFNULL(heure,'')) >= ?", [$matricule, $since]);
            $count24 = (int)($countRow[0]->c ?? 0);
        } catch (\Throwable $e) {
            $count24 = 0;
        }

        if ($count24 >= 3) {
            // flag in risk_scores alerts
            try {
                if (Schema::hasTable('risk_scores')) {
                    $alert = ['type' => '3_in_24h', 'count' => $count24, 'at' => date('Y-m-d H:i:s')];
                    $existing = DB::table('risk_scores')->where('matricule', $matricule)->first();
                    if ($existing) {
                        $alerts = $existing->alerts ? json_decode($existing->alerts, true) : [];
                        $alerts[] = $alert;
                        DB::table('risk_scores')->where('matricule', $matricule)->update(['alerts' => json_encode($alerts), 'status' => 'alert', 'updated_at' => date('Y-m-d H:i:s')]);
                    } else {
                        DB::table('risk_scores')->insert(['matricule' => $matricule, 'score' => $res['score'] ?? 0, 'drivers' => json_encode($res['drivers'] ?? []), 'status' => 'alert', 'alerts' => json_encode([$alert]), 'last_computed_at' => date('Y-m-d H:i:s'), 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
                    }
                }
            } catch (\Throwable $e) {
                // ignore persistence errors
            }
        }
    }

    /**
     * Extrait le contexte pertinent de l'historique de conversation
     * pour améliorer la compréhension des requêtes
     *
     * @param array $history Historique de conversation [{role: 'user'|'assistant', content: '...'}]
     * @return array Contexte extrait
     */
    protected function extractContextFromHistory(array $history): array
    {
        $context = [
            'previous_questions' => [],
            'previous_intents' => [],
            'mentioned_matricules' => [],
            'mentioned_dates' => [],
        ];

        foreach ($history as $entry) {
            if (!isset($entry['role']) || !isset($entry['content'])) continue;

            $content = $entry['content'];

            if ($entry['role'] === 'user') {
                $context['previous_questions'][] = $content;

                // Extraire les matricules mentionnés
                if (preg_match_all('/\b\d{6,10}\b/', $content, $matches)) {
                    $context['mentioned_matricules'] = array_merge($context['mentioned_matricules'], $matches[0]);
                }

                // Extraire les dates mentionnées
                if (preg_match_all('/\d{4}-\d{2}-\d{2}/', $content, $matches)) {
                    $context['mentioned_dates'] = array_merge($context['mentioned_dates'], $matches[0]);
                }
            }
        }

        return $context;
    }

    /**
     * Charge les données par batch (500 lignes à la fois) pour éviter les timeouts
     * Utilisé pour les requêtes qui retournent beaucoup de lignes
     *
     * @param string $sql SQL query à exécuter
     * @param array $params Paramètres de la requête
     * @param int $batchSize Nombre de lignes par batch (default 500)
     * @return array Les données chargées + métadonnées de batch
     */
    public function queryWithBatching(string $sql, array $params = [], int $batchSize = 500): array
    {
        try {
            // D'abord, on compte le total de lignes
            $countSql = "SELECT COUNT(*) as total FROM (" . $sql . ") as subquery";
            $countResult = DB::select($countSql, $params);
            $totalRows = $countResult[0]->total ?? 0;

            if ($totalRows === 0) {
                return [
                    'rows' => [],
                    'total_rows' => 0,
                    'batches' => 0,
                    'batch_size' => $batchSize,
                ];
            }

            $allRows = [];
            $batches = ceil($totalRows / $batchSize);
            $currentBatch = 0;

            // Charger par batch
            for ($offset = 0; $offset < $totalRows; $offset += $batchSize) {
                $currentBatch++;

                // Ajouter LIMIT/OFFSET au SQL
                $batchSql = $sql . " LIMIT " . $batchSize . " OFFSET " . $offset;

                $batchRows = DB::select($batchSql, $params);
                $batchRows = array_map(fn($r) => (array)$r, $batchRows);

                $allRows = array_merge($allRows, $batchRows);

                // Signal progressif (optionnel - peut être utilisé par le frontend)
                // Simuler un petit délai pour permettre au frontend de recevoir des mises à jour progressives
                if ($currentBatch < $batches) {
                    usleep(10000); // 10ms entre les batches
                }
            }

            return [
                'rows' => $allRows,
                'total_rows' => $totalRows,
                'batches_loaded' => $currentBatch,
                'total_batches' => $batches,
                'batch_size' => $batchSize,
            ];
        } catch (\Exception $e) {
            return [
                'rows' => [],
                'total_rows' => 0,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Version streaming pour chargement progressif depuis le frontend
     * Retourne une réponse qui peut être utilisée avec Server-Sent Events
     *
     * @param string $sql SQL query
     * @param array $params Paramètres
     * @param int $batchSize Taille des batches
     * @return \Generator Génère les batches progressivement
     */
    public function queryStreamingBatches(string $sql, array $params = [], int $batchSize = 500): \Generator
    {
        try {
            // Compter le total
            $countSql = "SELECT COUNT(*) as total FROM (" . $sql . ") as subquery";
            $countResult = DB::select($countSql, $params);
            $totalRows = $countResult[0]->total ?? 0;

            if ($totalRows === 0) {
                yield json_encode([
                    'type' => 'complete',
                    'total_rows' => 0,
                    'batches' => 0,
                    'rows' => [],
                ]);
                return;
            }

            $batches = ceil($totalRows / $batchSize);
            $allRows = [];
            $currentBatch = 0;

            // Signaler le début
            yield json_encode([
                'type' => 'start',
                'total_rows' => $totalRows,
                'total_batches' => $batches,
                'message' => "Chargement de $totalRows lignes en $batches batch(es)...",
            ]) . "\n";

            // Charger et envoyer chaque batch
            for ($offset = 0; $offset < $totalRows; $offset += $batchSize) {
                $currentBatch++;

                $batchSql = $sql . " LIMIT " . $batchSize . " OFFSET " . $offset;
                $batchRows = DB::select($batchSql, $params);
                $batchRows = array_map(fn($r) => (array)$r, $batchRows);

                $allRows = array_merge($allRows, $batchRows);

                // Envoyer le batch avec progression
                yield json_encode([
                    'type' => 'progress',
                    'batch' => $currentBatch,
                    'total_batches' => $batches,
                    'rows_received' => count($allRows),
                    'total_rows' => $totalRows,
                    'message' => "Batch $currentBatch/$batches reçu (" . count($allRows) . "/" . $totalRows . " lignes)...",
                ]) . "\n";

                usleep(10000);
            }

            // Envoyer les données complètes à la fin
            yield json_encode([
                'type' => 'complete',
                'total_rows' => $totalRows,
                'batches' => $currentBatch,
                'rows' => $allRows,
                'message' => "✓ J'ai enfin trouvé ! Voici les $totalRows résultats.",
            ]) . "\n";

        } catch (\Exception $e) {
            yield json_encode([
                'type' => 'error',
                'message' => $e->getMessage(),
            ]) . "\n";
        }
    }
}
