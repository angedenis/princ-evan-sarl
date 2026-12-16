<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeuilsPharmacie extends Model
{
    protected $table = 'seuils_pharmacie';

    protected $fillable = [
        'nbre_bon', 'montant_conso', 'matricule', 'ancien_plafond_mensuel', 'ancien_plafond_annuel', 'nouveau_plafond_mensuel', 'nouveau_plafond_annuel', 'date', 'visualise_par', 'date_visu', 'heure', 'traite', 'date_traite', 'heure_traite', 'login_traite', 'obs', 'sms_envoye', 'contact_sms', 'interdiction_autorisation', 'login_interdiction', 'date_interdiction', 'heure_interdiction'
    ];

    protected $casts = [
        'nbre_bon' => 'integer',
        'montant_conso' => 'integer',
        'ancien_plafond_mensuel' => 'integer',
        'ancien_plafond_annuel' => 'integer',
        'nouveau_plafond_mensuel' => 'integer',
        'nouveau_plafond_annuel' => 'integer',
        'date' => 'datetime',
        'date_visu' => 'datetime',
        'traite' => 'integer',
        'date_traite' => 'datetime',
        'interdiction_autorisation' => 'integer',
        'date_interdiction' => 'datetime',
    ];

    public $timestamps = false;
}