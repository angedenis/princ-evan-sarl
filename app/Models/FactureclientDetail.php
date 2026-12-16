<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FactureclientDetail extends Model
{
    protected $table = 'factureclient_detail';

    protected $fillable = [
        'libprod', 'cotisation', 'surcotise', 'adhesion', 'primeprel', 'matricule', 'nomassure', 'matprel', 'numfacture', 'numcli'
    ];

    protected $casts = [
        'cotisation' => 'integer',
        'surcotise' => 'integer',
        'adhesion' => 'integer',
        'primeprel' => 'integer',
    ];

    public $timestamps = false;
}