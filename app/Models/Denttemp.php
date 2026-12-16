<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denttemp extends Model
{
    protected $table = 'denttemp';

    protected $fillable = [
        'nomdent', 'traitementdent', 'cotation', 'valeur_d_z', 'montant', 'matricule', 'codpresta', 'login'
    ];

    protected $casts = [
        'cotation' => 'integer',
        'valeur_d_z' => 'integer',
        'montant' => 'integer',
    ];

    public $timestamps = false;
}