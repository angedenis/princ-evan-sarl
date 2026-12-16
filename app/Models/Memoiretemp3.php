<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Memoiretemp3 extends Model
{
    protected $table = 'memoiretemp3';

    protected $fillable = [
        'mois', 'annee', 'banque', 'montant'
    ];

    protected $casts = [
        'mois' => 'integer',
        'annee' => 'integer',
        'banque' => 'integer',
        'montant' => 'integer',
    ];

    public $timestamps = false;
}