<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gestionbon extends Model
{
    protected $table = 'gestionbon';

    protected $fillable = [
        'idbon', 'codesortie', 'matricule', 'dateremise', 'codpresta', 'bonutilise', 'bonannuler', 'cotypbon', 'codsit', 'enstock', 'qtitesortie', 'resteqtite', 'nomporteur', 'cible', 'pliasse', 'dliasse', 'codeservice'
    ];

    protected $casts = [
        'idbon' => 'integer',
        'dateremise' => 'datetime',
        'bonutilise' => 'integer',
        'bonannuler' => 'integer',
        'cotypbon' => 'integer',
        'codsit' => 'integer',
        'enstock' => 'integer',
        'qtitesortie' => 'integer',
        'resteqtite' => 'integer',
        'cible' => 'integer',
        'codeservice' => 'integer',
    ];

    public $timestamps = false;
}