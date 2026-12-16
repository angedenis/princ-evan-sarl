<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MiroirProduit extends Model
{
    protected $table = 'miroir_produit';

    protected $fillable = [
        'numparam', 'forfait', 'mtforfait', 'tauxcom', 'codcom', 'codprod'
    ];

    protected $casts = [
        'numparam' => 'integer',
        'mtforfait' => 'integer',
        'tauxcom' => 'integer',
    ];

    public $timestamps = false;
}