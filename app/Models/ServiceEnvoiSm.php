<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceEnvoiSm extends Model
{
    protected $table = 'service_envoi_sms';

    protected $fillable = [
        'nom_service', 'idcompte'
    ];

    protected $casts = [
        'idcompte' => 'integer',
    ];

    public $timestamps = false;

    /**
     * Relation avec le compte SMS (distributeur)
     */
    public function compte()
    {
        return $this->belongsTo(CompteSm::class, 'idcompte', 'id');
    }

    /**
     * Récupérer le distributeur actif pour ce service
     */
    public function getDistributeur()
    {
        return $this->compte;
    }

    /**
     * Changer le distributeur pour ce service
     */
    public function changerDistributeur(int $idCompte)
    {
        $this->idcompte = $idCompte;
        return $this->save();
    }
}
