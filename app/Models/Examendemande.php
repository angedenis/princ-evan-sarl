<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Examendemande extends Model
{
    protected $table = 'examendemande';

    protected $fillable = [
        'idexamdemande', 'numdemande', 'numexam', 'denomination', 'cot', 'valeur_b_z_montant_souscrit', 'valeur_b_z_montant_applique'
    ];

    protected $casts = [
        'idexamdemande' => 'integer',
        'cot' => 'integer',
    ];

    public $timestamps = false;
}