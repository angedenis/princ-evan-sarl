<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detailproduit extends Model
{
    protected $table = 'detailproduit';

    protected $fillable = [
        'idenreg', 'plafamille', 'plafmembre', 'codgaran', 'codprod', 'agemin', 'agemax', 'observ', 'plafpch'
    ];

    protected $casts = [
        'idenreg' => 'integer',
        'plafamille' => 'integer',
        'plafmembre' => 'integer',
        'agemin' => 'integer',
        'agemax' => 'integer',
        'plafpch' => 'integer',
    ];

    public $timestamps = false;
}