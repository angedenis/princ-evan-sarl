<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    protected $table = 'departement';

    protected $fillable = [
        'id_departement', 'nom_departement'
    ];

    protected $casts = [
        'id_departement' => 'integer',
    ];

    public $timestamps = false;
}