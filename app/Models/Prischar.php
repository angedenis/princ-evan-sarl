<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prischar extends Model
{
    protected $table = 'prischar';

    protected $fillable = [
        'numpch', 'natpch', 'typepch', 'ancnumpch', 'datepch', 'codgaran', 'codpresta', 'taux', 'debsej', 'finsej', 'sejour', 'dateprol', 'codetrace', 'examdem', 'codesite', 'categch', 'tickmod', 'montsoin', 'montremb', 'matricule', 'motifhosp', 'plafmembre1', 'etat', 'datetraite', 'heuretraite', 'codcomp', 'login', 'observation', 'contactpatient', 'daterattrapage', 'montant_ami', 'annule', 'date_annule', 'motif_annule', 'user_annule', 'visite', 'user_visite', 'date_visite', 'date_enregistre_visite', 'heure_visite', 'obs_visite', 'agence_optique'
    ];

    protected $casts = [
        'natpch' => 'integer',
        'typepch' => 'integer',
        'datepch' => 'datetime',
        'taux' => 'integer',
        'debsej' => 'datetime',
        'finsej' => 'datetime',
        'sejour' => 'integer',
        'dateprol' => 'datetime',
        'codetrace' => 'integer',
        'examdem' => 'integer',
        'codesite' => 'integer',
        'tickmod' => 'integer',
        'montsoin' => 'integer',
        'montremb' => 'integer',
        'plafmembre1' => 'integer',
        'etat' => 'integer',
        'datetraite' => 'datetime',
        'codcomp' => 'integer',
        'daterattrapage' => 'datetime',
        'montant_ami' => 'integer',
        'annule' => 'integer',
        'date_annule' => 'datetime',
        'date_visite' => 'datetime',
        'date_enregistre_visite' => 'datetime',
        'agence_optique' => 'integer',
    ];

    public $timestamps = false;
}