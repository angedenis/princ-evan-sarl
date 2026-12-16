<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicservi extends Model
{
    protected $table = 'medicservis';

    protected $fillable = [
        'idligne', 'codpresta', 'matricule', 'numbon', 'mtbon', 'partsogemad', 'taux', 'Dateservi', 'login', 'annule', 'userannule', 'dateannule', 'heurservi', 'codcomp', 'complementaire', 'manuel', 'associe_a_confort', 'complementaire_confort', 'numbon_confort', 'complementaire_cmu'
    ];

    protected $casts = [
        'idligne' => 'integer',
        'mtbon' => 'decimal:2',
        'partsogemad' => 'integer',
        'taux' => 'integer',
        'Dateservi' => 'datetime',
        'annule' => 'integer',
        'dateannule' => 'datetime',
        'codcomp' => 'integer',
        'complementaire' => 'integer',
        'manuel' => 'integer',
        'associe_a_confort' => 'integer',
        'complementaire_confort' => 'integer',
        'complementaire_cmu' => 'integer',
    ];

    public $timestamps = false;
}