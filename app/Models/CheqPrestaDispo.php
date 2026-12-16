<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheqPrestaDispo extends Model
{
    protected $table = 'cheq_presta_dispo';

    protected $fillable = [
        'codpresta', 'nbre_cheq_dispo'
    ];

    protected $casts = [
        'nbre_cheq_dispo' => 'integer',
    ];

    public $timestamps = false;
}