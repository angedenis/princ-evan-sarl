<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detaildentaire extends Model
{
    protected $table = 'detaildentaire';

    protected $fillable = [
        'iddent', 'nomdent', 'traitementdent', 'cotation', 'valeur_d_z', 'matricule', 'numdemandedent'
    ];

    protected $casts = [
        'iddent' => 'integer',
        'cotation' => 'integer',
        'valeur_d_z' => 'integer',
    ];

    public $timestamps = false;
}