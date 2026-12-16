<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presta extends Model
{
    protected $table = 'presta';
    
    protected $primaryKey = 'codpresta';
    
    public $incrementing = false;
    
    protected $keyType = 'string';
    
    protected $fillable = [
        'codpresta',
        'nompresta',
        'libelcheq',
        'adresse',
        'sitgeo',
        'idville',
        'ville',
        'idcommune',
        'commune',
        'tel',
        'fax',
        'email',
        'represent',
        'numniv',
        'codtypets',
        'codecateg',
        'solde',
        'actif',
        'tarifdouble',
        'gestion_par_service',
        'new_gestion',
        'date_new_gestion',
        'tarif_AM',
        'tarif_AP',
        'cprefinance',
        'cel_directeur',
        'cel_gestionnaire',
        'cel_accueil',
        'stockbon',
        'surveillance_examen',
        'sans_bon',
        'qte_bon_a_approvisionner',
        'facture_email'
    ];

    public function sessions()
    {
        return $this->hasMany(SessionUtilisa::class, 'codpresta', 'codpresta');
    }
} 