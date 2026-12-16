<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaboProduit extends Model
{
    protected $table = 'labo_produit';

    protected $fillable = [
        'la_code', 'la_libelle'
    ];

    protected $casts = [
        'la_code' => 'integer',
    ];

    public $timestamps = false;
}