<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dentaire extends Model
{
    protected $table = 'dentaire';

    protected $fillable = [
        'numdemandedent', 'matricule', 'prestataire', 'dentiste', 'contactpatient', 'montant', 'datedemande', 'heuredemande', 'etatdemande', 'motifrefus', 'daterefus', 'heurerefus', 'login', 'user_refus', 'login_traitement_en_cours', 'login_marquage', 'obs_marquage'
    ];

    protected $casts = [
        'montant' => 'integer',
        'datedemande' => 'datetime',
        'daterefus' => 'datetime',
    ];

    public $timestamps = false;
}