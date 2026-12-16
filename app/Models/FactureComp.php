<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FactureComp extends Model
{
    protected $table = 'facture_comp';

    protected $fillable = [
        'numfact', 'codcomp', 'numcli', 'typfact', 'datefact', 'mois', 'montant', 'observ'
    ];

    protected $casts = [
        'codcomp' => 'integer',
        'numcli' => 'integer',
        'typfact' => 'integer',
        'datefact' => 'datetime',
        'montant' => 'integer',
    ];

    public $timestamps = false;
}