<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Typebon extends Model
{
    protected $table = 'typebon';

    protected $fillable = [
        'CODTYPBON', 'LIBTYPBON', 'SEUIL', 'SEUILSERVICE', 'nbre_de_chiffre'
    ];

    protected $casts = [
        'CODTYPBON' => 'integer',
        'SEUIL' => 'integer',
        'SEUILSERVICE' => 'integer',
        'nbre_de_chiffre' => 'integer',
    ];

    public $timestamps = false;
}