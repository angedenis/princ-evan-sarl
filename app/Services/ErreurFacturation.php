<?php

namespace App\Services;

use RuntimeException;

/**
 * Erreur métier de la facturation prestataire : le message est destiné à l'utilisateur,
 * le code est le statut HTTP à renvoyer (422 saisie invalide, 404 introuvable, 409 conflit, 423 verrou).
 */
class ErreurFacturation extends RuntimeException
{
    public function __construct(string $message, int $statut = 422)
    {
        parent::__construct($message, $statut);
    }

    public function statut(): int
    {
        return $this->getCode() ?: 422;
    }
}
