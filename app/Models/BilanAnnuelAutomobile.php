<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BilanAnnuelAutomobile extends Model
{
    protected $table = 'bilan_annuel_automobile';

    protected $fillable = [
        'codcomp', 'annee', 'mois', 'primes', 'accessoires', 'taxes', 'primes_ttc', 'banq_versement', 'numcheq_versement', 'com', 'com_reverse', 'banq_recu', 'numcheq_recu', 'fga'
    ];

    protected $casts = [
        'codcomp' => 'integer',
        'annee' => 'integer',
        'mois' => 'integer',
        'primes' => 'integer',
        'accessoires' => 'integer',
        'taxes' => 'integer',
        'primes_ttc' => 'integer',
        'banq_versement' => 'integer',
        'com' => 'integer',
        'com_reverse' => 'integer',
        'banq_recu' => 'integer',
        'fga' => 'integer',
    ];

    public $timestamps = false;
}