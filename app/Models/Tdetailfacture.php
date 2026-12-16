<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tdetailfacture extends Model
{
    protected $table = 'tdetailfactures';

    protected $fillable = [
        'matricule', 'nom', 'surcotise', 'adhesion', 'datefact', 'codprod', 'matprel', 'choisir'
    ];

    protected $casts = [
        'surcotise' => 'integer',
        'adhesion' => 'integer',
        'datefact' => 'datetime',
        'matprel' => 'integer',
    ];

    public $timestamps = false;
}