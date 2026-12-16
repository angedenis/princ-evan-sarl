<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecuComptabilite extends Model
{
    protected $table = 'recu_comptabilite';

    protected $fillable = [
        'montant', 'libelle', 'numenreg'
    ];

    protected $casts = [
        'montant' => 'integer',
    ];

    public $timestamps = false;
}