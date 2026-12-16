<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormeProduit extends Model
{
    protected $table = 'forme_produit';

    protected $fillable = [
        'fo_code', 'fo_libelle'
    ];

    protected $casts = [
        'fo_code' => 'integer',
    ];

    public $timestamps = false;
}