<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategorieProduit extends Model
{
    protected $table = 'categorie_produit';

    protected $fillable = [
        'ca_code', 'ca_libelle'
    ];

    protected $casts = [
        'ca_code' => 'integer',
    ];

    public $timestamps = false;
}