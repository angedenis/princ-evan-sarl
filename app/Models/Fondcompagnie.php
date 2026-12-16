<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fondcompagnie extends Model
{
    protected $table = 'fondcompagnie';

    protected $fillable = [
        'codcomp', 'mode', 'datecheq', 'codbanq', 'numcheq', 'montant', 'datecrea', 'mois'
    ];

    protected $casts = [
        'codcomp' => 'integer',
        'mode' => 'integer',
        'datecheq' => 'datetime',
        'codbanq' => 'integer',
        'montant' => 'integer',
        'datecrea' => 'datetime',
    ];

    public $timestamps = false;
}