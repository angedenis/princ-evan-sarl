<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProduitsCmu extends Model
{
    protected $table = 'produits_cmu';

    protected $fillable = [
        'designation', 'regime', 'prix_public', 'tpc'
    ];

    protected $casts = [
        'tpc' => 'integer',
    ];

    public $timestamps = false;
}