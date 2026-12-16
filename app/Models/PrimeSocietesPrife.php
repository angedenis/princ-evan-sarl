<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrimeSocietesPrife extends Model
{
    protected $table = 'prime_societes_prives';

    protected $fillable = [
        'numcli', 'montant', 'date_paiement', 'observation', 'date_enregistrement'
    ];

    protected $casts = [
        'numcli' => 'integer',
        'montant' => 'integer',
        'date_paiement' => 'datetime',
        'date_enregistrement' => 'datetime',
    ];

    public $timestamps = false;
}