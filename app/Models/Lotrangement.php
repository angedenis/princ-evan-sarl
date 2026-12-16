<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lotrangement extends Model
{
    protected $table = 'lotrangement';

    protected $fillable = [
        'numcot', 'librang', 'codtyprang', 'datenregitrement', 'numcasier', 'etat', 'quantitemaxi', 'polrempl', 'datadh'
    ];

    protected $casts = [
        'codtyprang' => 'integer',
        'datenregitrement' => 'datetime',
        'numcasier' => 'integer',
        'etat' => 'integer',
        'quantitemaxi' => 'integer',
        'datadh' => 'datetime',
    ];

    public $timestamps = false;
}