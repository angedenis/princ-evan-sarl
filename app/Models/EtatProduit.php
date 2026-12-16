<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EtatProduit extends Model
{
    protected $table = 'etat_produit';

    protected $fillable = [
        'codetat', 'libetat'
    ];

    public $timestamps = false;
}