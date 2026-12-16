<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tbcommande extends Model
{
    protected $table = 'tbcommande';

    protected $fillable = [
        'num_bcfrs', 'datecommande', 'numfrs', 'qte_cmd', 'type', 'idenre', 'qtiteliv', 'etat', 'monttva', 'netapayer', 'montremise', 'montht1', 'montht2', 'replik', 'observation', 'annee'
    ];

    protected $casts = [
        'datecommande' => 'datetime',
        'qte_cmd' => 'decimal:2',
        'idenre' => 'integer',
        'qtiteliv' => 'integer',
        'etat' => 'integer',
        'monttva' => 'integer',
        'netapayer' => 'integer',
        'montremise' => 'integer',
        'montht1' => 'integer',
        'montht2' => 'integer',
        'replik' => 'integer',
        'annee' => 'integer',
    ];

    public $timestamps = false;
}