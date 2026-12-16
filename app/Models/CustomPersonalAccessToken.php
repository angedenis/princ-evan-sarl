<?php

// app/Models/CustomPersonalAccessToken.php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken;
use App\Services\UserStatusService;

class CustomPersonalAccessToken extends PersonalAccessToken
{
    protected $table = 'personal_access_tokens';

    // Ici tu peux forcer la relation vers la clé 'matricule' du modèle User

    public function tokenable()
    {
        return $this->morphTo('tokenable', 'tokenable_type', 'tokenable_id', 'user_id');
    }

    /**
     * Boot the model and register event listeners
     */
    protected static function boot()
    {
        parent::boot();

        // Après la création d'un token
        static::created(function ($token) {
            UserStatusService::onTokenCreated($token);
        });

        // Après la suppression d'un token
        static::deleted(function ($token) {
            UserStatusService::onTokenDeleted($token);
        });
    }
}

