<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\All_model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class EtatControllerGPDF extends Controller
{
    protected $all_model;

    public function __construct(All_model $all_model)
    {
        $this->all_model = $all_model;
    }

    public function index()
    {
        $clients = $this->all_model->get_table('client');
        return view('etat_client.rapport.index', compact('clients'));
    }

    public function apiFetch(Request $request)
    {
        $request->validate([
            'client_id' => 'required',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date',
            'type' => 'required|string'
        ]);

        $client_id = $request->client_id;
        $date_debut = $request->date_debut;
        $date_fin = $request->date_fin;
        $type = $request->type;

        switch ($type) {
            case 'beneficiaires_par_filiation_produit':
                return response()->json(
                    $this->getBeneficiairesParFiliationProduit($client_id, $date_debut, $date_fin)
                );

            case 'beneficiaires_ayant_consomme':
                return response()->json(
                    $this->getBeneficiairesAyantConsomme($client_id, $date_debut, $date_fin)
                );

            case 'cumul_factures_par_prestataire':
                return response()->json(
                    $this->getCumulFacturesRecuesParPrestataire($client_id, $date_debut, $date_fin)
                );

            case 'consommations_par_famille_produit':
                return response()->json(
                    $this->getConsommationsParFamilleProduit($client_id, $date_debut, $date_fin)
                );

            case 'consommations_pharmacie':
                return response()->json(
                    $this->getConsommationsPharmacie($client_id, $date_debut, $date_fin)
                );

            case 'pathologies_assures_principaux':
                return response()->json(
                    $this->getPathologiesAssuresPrincipaux($client_id, $date_debut, $date_fin)
                );

            case 'pathologies_beneficiaires':
                return response()->json(
                    $this->getPathologiesBeneficiaires($client_id, $date_debut, $date_fin)
                );

            case 'ventilation_acte_medico':
                return response()->json(
                    $this->getVentilationActeMedico($client_id, $date_debut, $date_fin)
                );

            case 'conso_famille':
                return response()->json(
                    $this->getConsoFamille($client_id, $date_debut, $date_fin)
                );

            case 'etat_factures_mois_mois':
                return response()->json(
                    $this->getEtatFacturesMoisMois($client_id, $date_debut, $date_fin)
                );
        }

        return response()->json(['error' => 'Type inconnu'], 400);
    }

    // -------------------------------------------------------

    private function getBeneficiairesParFiliationProduit($client_id, $date_debut, $date_fin)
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
                WHERE pol.numcli = :client_id
                AND (
                    a.datret IS NULL
                    OR a.carte >= 0
                    OR YEAR(a.datret) >= YEAR(:date_fin)
                )
                GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
                ORDER BY f.libfiliation, p.libprod";

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_fin' => $date_fin,
        ]);
    }

    private function getBeneficiairesAyantConsomme($client_id, $date_debut, $date_fin) 
    {
        $sql = "
            SELECT  
                f.libfiliation,
                p.libprod,
                COUNT(DISTINCT d.matricule) AS nombre_beneficiaires

            FROM police po
            INNER JOIN adherent a ON po.polrempl = a.polrempl
            INNER JOIN filiation f ON a.codefiliation = f.codefiliation
            INNER JOIN produit p ON a.codprod = p.codprod
            INNER JOIN decompt d ON a.matricule = d.matricule

            WHERE po.numcli = :client_id
              AND d.datsoin BETWEEN :date_debut AND :date_fin

            GROUP BY 
                f.libfiliation,
                p.libprod

            ORDER BY 
                p.libprod,
                f.libfiliation
        ";

        return DB::select($sql, [
            'client_id'  => $client_id,
            'date_debut' => $date_debut,
            'date_fin'   => $date_fin
        ]);
    }

    private function getCumulFacturesRecuesParPrestataire($client_id, $date_debut, $date_fin)
    {
        $sql = "
            SELECT 
                pr.nompresta,
                COUNT(DISTINCT r.numrecep) AS nombre_factures,
                SUM(r.montdepot) AS montant_total
            FROM recepsin r
            JOIN presta pr ON pr.codpresta = r.codpresta
            WHERE r.numcli = :client_id
              AND r.periodconso BETWEEN DATE_FORMAT(:date_debut, '%Y-%m')
                                    AND DATE_FORMAT(:date_fin, '%Y-%m')
              AND r.datdep IS NOT NULL
            GROUP BY pr.nompresta
            ORDER BY montant_total DESC
        ";

        return DB::select($sql, [
            'client_id'  => $client_id,
            'date_debut' => $date_debut,
            'date_fin'   => $date_fin
        ]);
    }

    private function getConsommationsPharmacie($client_id, $date_debut, $date_fin)
    {
        $sql = "
            SELECT 
                f.codefiliation,
                f.libfiliation,
                t.codprod,
                t.libprod,
                t.nombre AS nombre_total,
                COALESCE(c.NOMBRE, 0) AS nombre_beneficiaires,
                COALESCE(c.MTREMBOURSE, 0) AS montant_rembourse,
                COALESCE(c.MTEXCLU, 0) AS montant_exclu
            FROM filiation f
            INNER JOIN (
                SELECT 
                    a.codefiliation,
                    a.codprod,
                    p.libprod,
                    COUNT(a.matricule) AS nombre
                FROM police po
                INNER JOIN adherent a ON po.polrempl = a.polrempl
                INNER JOIN produit p ON a.codprod = p.codprod
                WHERE 
                    po.numcli = :client_id_t
                    AND (
                        a.datret IS NULL
                        OR a.datret = '0000-00-00'
                        OR a.datret BETWEEN :date_debut_t AND :date_fin_t
                    )
                GROUP BY 
                    a.codefiliation,
                    a.codprod,
                    p.libprod
            ) t ON f.codefiliation = t.codefiliation
            LEFT JOIN (
                SELECT 
                    a.codefiliation,
                    a.codprod,
                    COUNT(DISTINCT d.matricule) AS NOMBRE,
                    SUM(d.montremb) AS MTREMBOURSE,
                    SUM(d.montexcl) AS MTEXCLU
                FROM police po
                INNER JOIN adherent a ON po.polrempl = a.polrempl
                INNER JOIN decompt d ON a.matricule = d.matricule
                WHERE po.numcli = :client_id_c
                  AND d.datsoin BETWEEN :date_debut_c AND :date_fin_c
                GROUP BY a.codefiliation, a.codprod
            ) c ON t.codefiliation = c.codefiliation AND t.codprod = c.codprod
            ORDER BY t.codprod, f.codefiliation
        ";

        return DB::select($sql, [
            'client_id_t'  => $client_id,
            'date_debut_t' => $date_debut,
            'date_fin_t'   => $date_fin,
            'client_id_c'  => $client_id,
            'date_debut_c' => $date_debut,
            'date_fin_c'   => $date_fin
        ]);
    }

    private function getPathologiesAssuresPrincipaux($client_id, $date_debut, $date_fin)
    {
        $sql = "
            SELECT 
                tp.libtypat,
                COUNT(sp.codeaff) AS nombre
            FROM police po
            JOIN adherent a ON po.polrempl = a.polrempl
            JOIN soin_pharma sp ON a.matricule = sp.matricule
            JOIN pathologie pa ON sp.codeaff = pa.codpat
            JOIN typathologie tp ON pa.typat = tp.typat
            WHERE po.numcli = :client_id
              AND a.numembr = 1
              AND sp.datesoin BETWEEN :date_debut AND :date_fin
            GROUP BY tp.libtypat
            ORDER BY nombre DESC
        ";

        return DB::select($sql, [
            'client_id'  => $client_id,
            'date_debut' => $date_debut,
            'date_fin'   => $date_fin
        ]);
    }

    private function getPathologiesBeneficiaires($client_id, $date_debut, $date_fin)
    {
        $sql = "
            SELECT 
                tp.libtypat,
                COUNT(sp.codeaff) AS nombre
            FROM police po
            JOIN adherent a ON po.polrempl = a.polrempl
            JOIN soin_pharma sp ON a.matricule = sp.matricule
            JOIN pathologie pa ON sp.codeaff = pa.codpat
            JOIN typathologie tp ON pa.typat = tp.typat
            WHERE po.numcli = :client_id
              AND a.numembr != 1
              AND sp.datesoin BETWEEN :date_debut AND :date_fin
            GROUP BY tp.libtypat
            ORDER BY nombre DESC
        ";

        return DB::select($sql, [
            'client_id'  => $client_id,
            'date_debut' => $date_debut,
            'date_fin'   => $date_fin
        ]);
    }

    private function getVentilationActeMedico($client_id, $date_debut, $date_fin)
    {
        // ============================
        // 1️⃣ Liste des produits du client
        // ============================
        $sqlProduits = "
            SELECT DISTINCT
                p.codprod,
                p.libprod
            FROM police po
            INNER JOIN adherent a ON po.polrempl = a.polrempl
            INNER JOIN produit p ON p.codprod = a.codprod
            WHERE po.numcli = :client_id
              AND a.datret IS NULL
              AND a.carte >= 0
        ";

        $produits = DB::select($sqlProduits, [
            'client_id' => $client_id
        ]);

        // ============================
        // 2️⃣ Pour chaque produit → garanties
        // ============================
        $resultat = [];

        $sqlGaranties = "
            SELECT 
                tg.codtypgar,
                tg.libtypgar,
                SUM(d.montremb) AS mt_remb
            FROM police po
            INNER JOIN adherent a ON po.polrempl = a.polrempl
            INNER JOIN decompt d ON a.matricule = d.matricule
            INNER JOIN garantie g ON d.codgaran = g.codgaran
            INNER JOIN typgarantie tg ON g.codtypgar = tg.codtypgar
            WHERE po.numcli = :client_id
              AND a.codprod = :codprod
              AND d.datsoin BETWEEN :date_debut AND :date_fin
            GROUP BY tg.codtypgar, tg.libtypgar
            ORDER BY mt_remb DESC
        ";

        foreach ($produits as $prod) {

            $garanties = DB::select($sqlGaranties, [
                'client_id'  => $client_id,
                'codprod'    => $prod->codprod,
                'date_debut' => $date_debut,
                'date_fin'   => $date_fin
            ]);

            // On n’ajoute le produit que s’il a des données
            if (!empty($garanties)) {
                $resultat[] = [
                    'codprod'   => $prod->codprod,
                    'libprod'   => $prod->libprod,
                    'garanties' => $garanties
                ];
            }
        }

        return $resultat;
    }

    private function getConsoFamille($client_id, $date_debut, $date_fin)
    {

        $sql = "SELECT
                    a.nomassure as nom_assure,
                    a.prenoms as prenom_assure,
                    f.libfiliation,
                    p.libprod,
                    COUNT(DISTINCT r.numrecep) as nombre_consommations,
                    SUM(d.montremb) as montant_total_consomme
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

        return DB::select($sql, [
            'client_id' => $client_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);
    }

    public function getEtatFacturesMoisMois($client_id, $date_debut, $date_fin)
    {
        $sql = "
            SELECT 
                r.periodconso,
                COUNT(DISTINCT r.numrecep) AS nombre_factures,
                SUM(r.montdepot) AS mt_depot,
                SUM(e.mtpreleve) AS la_prime
            FROM recepsin r
            LEFT JOIN encaissement e 
                ON e.numcli = r.numcli
               AND e.codoper = 4
               AND LEFT(e.datexe,7) = r.periodconso
            WHERE r.numcli = :client_id
              AND r.montdepot <> 0
              AND r.datdep IS NOT NULL
              AND r.periodconso BETWEEN DATE_FORMAT(:date_debut, '%Y-%m')
                                    AND DATE_FORMAT(:date_fin, '%Y-%m')
            GROUP BY r.periodconso
            ORDER BY r.periodconso
        ";

        $rows = DB::select($sql, [
            'client_id'  => $client_id,
            'date_debut' => $date_debut,
            'date_fin'   => $date_fin,
        ]);

        $resultats = [];

        foreach ($rows as $row) {
            $resultats[] = [
                'mois'              => $row->periodconso,
                'nombre_factures'   => (int) $row->nombre_factures,
                'montant_total'          => (float) $row->mt_depot,
                'la_prime'          => (float) ($row->la_prime ?? 0),
            ];
        }

        return $resultats;
    }

}
