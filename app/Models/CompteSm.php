<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompteSm extends Model
{
    protected $table = 'compte_sms';

    protected $fillable = [
        'libelle', 'idsender', 'destinataire', 'base_url', 'login', 'password', 'methode'
    ];

    protected $casts = [
        'methode' => 'integer',
    ];

    public $timestamps = false;

    /**
     * Relation inverse avec les services qui utilisent ce distributeur
     */
    public function services()
    {
        return $this->hasMany(ServiceEnvoiSm::class, 'idcompte', 'id');
    }

    /**
     * Vérifier si ce distributeur est utilisé par au moins un service
     */
    public function estUtilise()
    {
        return $this->services()->count() > 0;
    }

    /**
     * Obtenir les noms des services utilisant ce distributeur
     */
    public function getNomServices()
    {
        return $this->services()->pluck('nom_service')->toArray();
    }
}
