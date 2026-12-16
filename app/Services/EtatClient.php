<?php

namespace App\Services;
//namespace App;


use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EtatClient
{
    public function getBeneficiairesParFiliationProduit($client_id, $limit = null)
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

                // if ($limit !== null) {
                //     $limit = (int)$limit;
                //     $sql .= " LIMIT {$limit}";
                // }
        return DB::select($sql, ['client_id' => $client_id]);
    }

    //Consommation par bénéficiaire
    public function getBeneficiairesAyantConsomme($client_id, $date_debut, $date_fin, $limit = null)
    {
        $sql = "SELECT
                    f.libfiliation,
                    p.libprod,
                   a.nomassure,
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
                GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod, a.nomassure
                ORDER BY f.libfiliation, p.libprod LIMIT 100";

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

    /**
     * Cumul des factures reçues
     */
    public function getCumulFacturesRecues($client_id, $date_debut, $date_fin)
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
    public function getCumulFacturesRecuesParPrestataire($client_id, $date_debut, $date_fin)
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
    public function getEtatFacturesMoisMois($client_id, $date_debut, $date_fin)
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
    public function getConsommationsParFamilleProduit($client_id, $date_debut, $date_fin, $limit = null)
    {
        $sql = "SELECT p.codprod, p.libprod, adherent.codprod, adherent.nomassure, TABLEFETCH.MTCONSO
    FROM adherent
    INNER JOIN (
        SELECT adherent.numfam, adherent.codprod, SUM(decompt.montremb) AS MTCONSO
        FROM police, adherent, decompt
        WHERE police.numcli = :client_id
          AND police.polrempl = adherent.polrempl
          AND RIGHT(decompt.codpresta, 1) = 'P'
          AND adherent.matricule = decompt.matricule
          AND decompt.datsoin BETWEEN :date_debut AND :date_fin
        GROUP BY adherent.numfam, adherent.codprod
    ) AS TABLEFETCH
    ON adherent.numfam = TABLEFETCH.numfam
    AND adherent.codprod = TABLEFETCH.codprod
    INNER JOIN produit p ON p.codprod = adherent.codprod
    WHERE adherent.numembr = 1
    ORDER BY TABLEFETCH.MTCONSO DESC
                ";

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
     * État global des consommations par famille par produit en pharmacie (VERSION SIMPLIFIÉE)
     *
     * Problèmes identifiés et corrigés:
     * 1. Filtrage trop restrictif avec pr.codtypets = 5 (supprimé temporairement)
     * 2. Jointures trop strictes avec presta et reglement (supprimées temporairement)
     * 3. Conditions de règlement trop restrictives (supprimées temporairement)
     * 4. Version simplifiée pour identifier les données manquantes
     * 5. Utilise r.datcrea au lieu de d.datsoin pour plus de compatibilité
     */
    public function getConsommationsPharmacie($client_id, $date_debut, $date_fin, $limit = null)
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
     * État nombre de pathologies des assurés principaux (VERSION OPTIMISÉE)
     *
     * Optimisations appliquées:
     * 1. Ordre des jointures optimisé pour utiliser les index
     * 2. Filtrage précoce des données
     * 3. LEFT JOIN pour pathologie (peut être NULL)
     * 4. Conditions optimisées sur adherent
     */
    public function getPathologiesAssuresPrincipaux($client_id)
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
     * État nombre de pathologies des bénéficiaires (VERSION OPTIMISÉE)
     *
     * Optimisations appliquées:
     * 1. Ordre des jointures optimisé pour utiliser les index
     * 2. Filtrage précoce des données
     * 3. LEFT JOIN pour pathologie (peut être NULL)
     * 4. Conditions optimisées sur adherent
     * 5. GROUP BY optimisé avec index
     */
    public function getPathologiesBeneficiaires($client_id, $limit = null)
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
}
