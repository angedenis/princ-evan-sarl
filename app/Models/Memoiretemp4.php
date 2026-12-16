<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Memoiretemp4 extends Model
{
    protected $table = 'memoiretemp4';

    protected $fillable = [
        'idtemp', 'numbon', 'datebon', 'montant', 'numcli', 'codpresta', 'annee', 'mois', 'type', 'codcomp', 'complementaire', 'matricule'
    ];

    protected $casts = [
        'idtemp' => 'integer',
        'datebon' => 'datetime',
        'montant' => 'integer',
        'numcli' => 'integer',
        'annee' => 'integer',
        'mois' => 'integer',
        'type' => 'integer',
        'codcomp' => 'integer',
        'complementaire' => 'integer',
    ];

    public $timestamps = false;
}