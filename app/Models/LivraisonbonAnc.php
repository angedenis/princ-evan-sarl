<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LivraisonbonAnc extends Model
{
    protected $table = 'livraisonbon_anc';

    protected $fillable = [
        'code', 'libelle', 'pliasse', 'dliasse', 'qte', 'datelivr', 'numfrs', 'codecmde', 'reste', 'idcmd'
    ];

    protected $casts = [
        'qte' => 'integer',
        'datelivr' => 'datetime',
        'numfrs' => 'integer',
        'reste' => 'integer',
        'idcmd' => 'integer',
    ];

    public $timestamps = false;
}