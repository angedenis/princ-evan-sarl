<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * Service pour gérer l'écriture simultanée dans deux bases de données
 */
class DualDatabaseService
{
    /**
     * Connexions de base de données à utiliser
     */
    protected $primaryConnection = 'mysql';
    protected $secondaryConnection = 'mysql2';

    /**
     * Activer/désactiver l'écriture double
     * Peut être configuré via variable d'environnement
     */
    protected $enabled = true;

    public function __construct()
    {
        // Vérifier si l'écriture double est activée
        // Par défaut, activée si la variable n'est pas définie
        $enabled = env('DUAL_DATABASE_ENABLED');
        $this->enabled = $enabled === null ? true : (bool) $enabled;
    }

    /**
     * Insérer une ligne dans les deux bases de données
     *
     * @param string $table
     * @param array $data
     * @return bool
     * @throws Exception
     */
    public function insert(string $table, array $data): bool
    {
        $primaryResult = false;
        $secondaryResult = false;
        $primaryError = null;
        $secondaryError = null;

        try {
            // Insertion dans la base primaire
            $primaryResult = DB::connection($this->primaryConnection)
                ->table($table)
                ->insert($data);

            // Insertion dans la base secondaire si activée
            if ($this->enabled) {
                try {
                    $secondaryResult = DB::connection($this->secondaryConnection)
                        ->table($table)
                        ->insert($data);
                } catch (Exception $e) {
                    $secondaryError = $e->getMessage();
                    Log::warning("Erreur lors de l'insertion dans la base secondaire: " . $secondaryError, [
                        'table' => $table,
                        'data' => $data
                    ]);
                }
            }

            // Si la base primaire a échoué, lever une exception
            if (!$primaryResult) {
                throw new Exception("Échec de l'insertion dans la base de données primaire");
            }

            // Si la base secondaire est activée et a échoué, logger mais ne pas bloquer
            if ($this->enabled && !$secondaryResult && $secondaryError) {
                Log::error("Échec de l'insertion dans la base secondaire mais la base primaire a réussi", [
                    'table' => $table,
                    'error' => $secondaryError
                ]);
            }

            return $primaryResult;

        } catch (Exception $e) {
            Log::error("Erreur lors de l'insertion double: " . $e->getMessage(), [
                'table' => $table,
                'data' => $data,
                'primary_error' => $primaryError,
                'secondary_error' => $secondaryError
            ]);
            throw $e;
        }
    }

    /**
     * Insérer une ligne et retourner l'ID généré
     *
     * @param string $table
     * @param array $data
     * @return int
     * @throws Exception
     */
    public function insertGetId(string $table, array $data): int
    {
        $primaryId = null;
        $secondaryError = null;

        try {
            // Insertion dans la base primaire
            $primaryId = DB::connection($this->primaryConnection)
                ->table($table)
                ->insertGetId($data);

            // Insertion dans la base secondaire si activée
            if ($this->enabled) {
                try {
                    // Pour la base secondaire, on essaie d'insérer avec le même ID si possible
                    // Sinon on laisse la base générer son propre ID
                    $secondaryData = $data;

                    // Si on a récupéré un ID de la base primaire, on peut essayer de l'utiliser
                    // Mais cela dépend de la structure de la table (auto-increment ou non)
                    // Pour l'instant, on insère simplement les données sans forcer l'ID
                    // La base secondaire générera son propre ID si nécessaire
                    DB::connection($this->secondaryConnection)
                        ->table($table)
                        ->insert($secondaryData);
                } catch (Exception $e) {
                    $secondaryError = $e->getMessage();
                    Log::warning("Erreur lors de l'insertion dans la base secondaire: " . $secondaryError, [
                        'table' => $table,
                        'data' => $data,
                        'primary_id' => $primaryId
                    ]);
                }
            }

            return $primaryId;

        } catch (Exception $e) {
            Log::error("Erreur lors de l'insertion double avec ID: " . $e->getMessage(), [
                'table' => $table,
                'data' => $data,
                'secondary_error' => $secondaryError
            ]);
            throw $e;
        }
    }

    /**
     * Mettre à jour une ligne dans les deux bases de données
     *
     * @param string $table
     * @param array $data
     * @param string $idName
     * @param mixed $id
     * @return int Nombre de lignes affectées
     * @throws Exception
     */
    public function update(string $table, array $data, string $idName, $id): int
    {
        $primaryResult = 0;
        $secondaryResult = 0;
        $primaryError = null;
        $secondaryError = null;

        try {
            // Mise à jour dans la base primaire
            $primaryResult = DB::connection($this->primaryConnection)
                ->table($table)
                ->where($idName, $id)
                ->update($data);

            // Mise à jour dans la base secondaire si activée
            if ($this->enabled) {
                try {
                    $secondaryResult = DB::connection($this->secondaryConnection)
                        ->table($table)
                        ->where($idName, $id)
                        ->update($data);
                } catch (Exception $e) {
                    $secondaryError = $e->getMessage();
                    Log::warning("Erreur lors de la mise à jour dans la base secondaire: " . $secondaryError, [
                        'table' => $table,
                        'id_name' => $idName,
                        'id' => $id,
                        'data' => $data
                    ]);
                }
            }

            // Si la base primaire a échoué, lever une exception
            if ($primaryResult === false) {
                throw new Exception("Échec de la mise à jour dans la base de données primaire");
            }

            return $primaryResult;

        } catch (Exception $e) {
            Log::error("Erreur lors de la mise à jour double: " . $e->getMessage(), [
                'table' => $table,
                'id_name' => $idName,
                'id' => $id,
                'data' => $data,
                'primary_error' => $primaryError,
                'secondary_error' => $secondaryError
            ]);
            throw $e;
        }
    }

    /**
     * Supprimer une ligne dans les deux bases de données
     *
     * @param string $table
     * @param string $idName
     * @param mixed $id
     * @return int Nombre de lignes supprimées
     * @throws Exception
     */
    public function delete(string $table, string $idName, $id): int
    {
        $primaryResult = 0;
        $secondaryError = null;

        try {
            // Suppression dans la base primaire
            $primaryResult = DB::connection($this->primaryConnection)
                ->table($table)
                ->where($idName, $id)
                ->delete();

            // Suppression dans la base secondaire si activée
            if ($this->enabled) {
                try {
                    DB::connection($this->secondaryConnection)
                        ->table($table)
                        ->where($idName, $id)
                        ->delete();
                } catch (Exception $e) {
                    $secondaryError = $e->getMessage();
                    Log::warning("Erreur lors de la suppression dans la base secondaire: " . $secondaryError, [
                        'table' => $table,
                        'id_name' => $idName,
                        'id' => $id
                    ]);
                }
            }

            return $primaryResult;

        } catch (Exception $e) {
            Log::error("Erreur lors de la suppression double: " . $e->getMessage(), [
                'table' => $table,
                'id_name' => $idName,
                'id' => $id,
                'secondary_error' => $secondaryError
            ]);
            throw $e;
        }
    }

    /**
     * Insérer plusieurs lignes en batch dans les deux bases de données
     *
     * @param string $table
     * @param array $rows
     * @param int $batchSize
     * @return void
     * @throws Exception
     */
    public function insertBatch(string $table, array $rows, int $batchSize = 100): void
    {
        if (empty($rows)) {
            return;
        }

        $chunks = array_chunk($rows, $batchSize);
        $secondaryError = null;

        try {
            foreach ($chunks as $chunk) {
                // Insertion dans la base primaire
                DB::connection($this->primaryConnection)
                    ->table($table)
                    ->insert($chunk);

                // Insertion dans la base secondaire si activée
                if ($this->enabled) {
                    try {
                        DB::connection($this->secondaryConnection)
                            ->table($table)
                            ->insert($chunk);
                    } catch (Exception $e) {
                        $secondaryError = $e->getMessage();
                        Log::warning("Erreur lors de l'insertion batch dans la base secondaire: " . $secondaryError, [
                            'table' => $table,
                            'chunk_size' => count($chunk)
                        ]);
                    }
                }
            }

            if ($secondaryError) {
                Log::error("Certaines insertions batch ont échoué dans la base secondaire", [
                    'table' => $table,
                    'total_rows' => count($rows),
                    'error' => $secondaryError
                ]);
            }

        } catch (Exception $e) {
            Log::error("Erreur lors de l'insertion batch double: " . $e->getMessage(), [
                'table' => $table,
                'rows_count' => count($rows),
                'secondary_error' => $secondaryError
            ]);
            throw $e;
        }
    }

    /**
     * Activer ou désactiver l'écriture double
     *
     * @param bool $enabled
     * @return self
     */
    public function setEnabled(bool $enabled): self
    {
        $this->enabled = $enabled;
        return $this;
    }

    /**
     * Vérifier si l'écriture double est activée
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->enabled;
    }
}

