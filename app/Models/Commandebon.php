<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commandebon extends Model
{
    protected $table = 'commandebon';

    protected $fillable = [
        'codecmde', 'datecmde', 'date_livraison_totale', 'etat', 'numfrs'
    ];

    protected $casts = [
        'datecmde' => 'datetime',
        'date_livraison_totale' => 'datetime',
        'etat' => 'integer',
        'numfrs' => 'integer',
    ];

    public $timestamps = false;
}