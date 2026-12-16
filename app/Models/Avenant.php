<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avenant extends Model
{
    protected $table = 'avenant';

    protected $fillable = [
        'idenreg', 'codprod', 'numavt', 'dateff', 'datech', 'polrempl', 'actif'
    ];

    protected $casts = [
        'idenreg' => 'integer',
        'numavt' => 'integer',
        'dateff' => 'datetime',
        'datech' => 'datetime',
        'actif' => 'integer',
    ];

    public $timestamps = false;
}