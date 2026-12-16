<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bilanfond extends Model
{
    protected $table = 'bilanfond';

    protected $fillable = [
        'codcomp', 'annee', 'dotation', 'facture', 'report'
    ];

    protected $casts = [
        'codcomp' => 'integer',
        'annee' => 'integer',
        'dotation' => 'integer',
        'facture' => 'integer',
        'report' => 'integer',
    ];

    public $timestamps = false;
}