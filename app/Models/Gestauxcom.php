<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gestauxcom extends Model
{
    protected $table = 'gestauxcom';

    protected $fillable = [
        'id_gestaucom', 'numparam', 'forfait', 'mtforfait', 'tauxcom', 'codcom', 'codprod'
    ];

    protected $casts = [
        'id_gestaucom' => 'integer',
        'mtforfait' => 'integer',
        'tauxcom' => 'decimal:2',
    ];

    public $timestamps = false;
}