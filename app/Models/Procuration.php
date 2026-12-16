<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Procuration extends Model
{
    protected $table = 'procuration';

    protected $fillable = [
        'cni', 'nomproc', 'dateproc', 'valide', 'codpresta'
    ];

    protected $casts = [
        'dateproc' => 'datetime',
        'valide' => 'integer',
    ];

    public $timestamps = false;
}