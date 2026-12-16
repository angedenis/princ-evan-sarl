<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Memoiretemp5 extends Model
{
    protected $table = 'memoiretemp5';

    protected $fillable = [
        'numpch', 'datebon', 'montant', 'numcli', 'codpresta', 'annee', 'mois', 'codcomp'
    ];

    protected $casts = [
        'datebon' => 'datetime',
        'montant' => 'integer',
        'numcli' => 'integer',
        'annee' => 'integer',
        'mois' => 'integer',
        'codcomp' => 'integer',
    ];

    public $timestamps = false;
}