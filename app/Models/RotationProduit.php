<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RotationProduit extends Model
{
    protected $table = 'rotation_produit';

    protected $fillable = [
        'ro_code', 'ro_libelle'
    ];

    public $timestamps = false;
}