<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tsortie extends Model
{
    protected $table = 'tsortie';

    protected $fillable = [
        'codesortie', 'datesortie', 'matricule', 'observation', 'annee'
    ];

    protected $casts = [
        'datesortie' => 'datetime',
        'annee' => 'integer',
    ];

    public $timestamps = false;
}