<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PharmacieGarde extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_garde',
        'mois_garde',
        'commune',
        'quartier',
        'pharmacie',
        'medecin',
        'numero',
        'semaine_debut',
        'semaine_fin',
        'raw_entry',
    ];

    protected $casts = [
        'date_garde' => 'date',
        'raw_entry' => 'array',
    ];
}
