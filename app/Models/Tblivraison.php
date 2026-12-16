<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tblivraison extends Model
{
    protected $table = 'tblivraison';

    protected $fillable = [
        'numliv', 'num_bcfrs', 'dateliv', 'qtiteliv', 'monttva', 'netapayer', 'idenreg', 'montremise', 'montht2', 'montht1', 'replik', 'resteqtite', 'annee'
    ];

    protected $casts = [
        'dateliv' => 'datetime',
        'qtiteliv' => 'integer',
        'monttva' => 'integer',
        'netapayer' => 'integer',
        'idenreg' => 'integer',
        'montremise' => 'integer',
        'montht2' => 'integer',
        'montht1' => 'integer',
        'replik' => 'integer',
        'resteqtite' => 'integer',
        'annee' => 'integer',
    ];

    public $timestamps = false;
}