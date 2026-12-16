<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factureclient extends Model
{
    protected $table = 'factureclient';

    protected $fillable = [
        'numfacture', 'numcli', 'datefact', 'tmontbase', 'tmontmaj', 'tadhesion', 'montfacture', 'assurecouvert', 'periode', 'pmois', 'regle', 'montant_regle'
    ];

    protected $casts = [
        'datefact' => 'datetime',
        'tmontbase' => 'integer',
        'tmontmaj' => 'integer',
        'tadhesion' => 'integer',
        'montfacture' => 'integer',
        'assurecouvert' => 'integer',
        'periode' => 'integer',
        'pmois' => 'integer',
        'regle' => 'integer',
        'montant_regle' => 'integer',
    ];

    public $timestamps = false;
}