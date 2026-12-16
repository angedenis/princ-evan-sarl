<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamilleProduit extends Model
{
    protected $table = 'famille_produit';

    protected $fillable = [
        'fa_code', 'fa_libelle'
    ];

    public $timestamps = false;
}