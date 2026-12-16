<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonCentrePubliqueG4 extends Model
{
    protected $table = 'bon_centre_publique_g4s';

    protected $fillable = [
        'numbon', 'datebon', 'montant', 'partsog', 'matricule', 'codpresta'
    ];

    protected $casts = [
        'datebon' => 'datetime',
        'montant' => 'integer',
        'partsog' => 'integer',
    ];

    public $timestamps = false;
}