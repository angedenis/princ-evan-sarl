<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emission extends Model
{
    protected $table = 'emissions';

    protected $fillable = [
        'numassure', 'nomassure', 'numpolice', 'immatricule', 'dateffet', 'datecheance', 'categorie', 'prime_nette', 'accessoire', 'taxe', 'fga', 'brune_cedeao', 'taux', 'datecrea', 'codbranche', 'duplicata', 'codcomp', 'datemission', 'avenant', 'modepaie', 'datencaiss', 'montpaye', 'rc', 'autre_garantie', 'taux_reduction', 'ref'
    ];

    protected $casts = [
        'dateffet' => 'datetime',
        'datecheance' => 'datetime',
        'prime_nette' => 'integer',
        'accessoire' => 'integer',
        'taxe' => 'integer',
        'fga' => 'integer',
        'brune_cedeao' => 'integer',
        'taux' => 'integer',
        'datecrea' => 'datetime',
        'codbranche' => 'integer',
        'duplicata' => 'integer',
        'codcomp' => 'integer',
        'datemission' => 'datetime',
        'modepaie' => 'integer',
        'datencaiss' => 'datetime',
        'montpaye' => 'integer',
        'rc' => 'integer',
        'autre_garantie' => 'integer',
        'taux_reduction' => 'integer',
    ];

    public $timestamps = false;
}