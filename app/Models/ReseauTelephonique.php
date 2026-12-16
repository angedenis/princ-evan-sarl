<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReseauTelephonique extends Model
{
    protected $table = 'reseau_telephonique';

    protected $fillable = [
        'id_reseau_telephonique', 'libelle_reseau'
    ];

    protected $casts = [
        'id_reseau_telephonique' => 'integer',
    ];

    public $timestamps = false;
}