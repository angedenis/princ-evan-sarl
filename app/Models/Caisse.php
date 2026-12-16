<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caisse extends Model
{
    protected $table = 'caisse';

    protected $fillable = [
        'idcaisse', 'datecaisse', 'mtcaisse', 'action'
    ];

    protected $casts = [
        'idcaisse' => 'integer',
        'datecaisse' => 'datetime',
        'mtcaisse' => 'integer',
        'action' => 'integer',
    ];

    public $timestamps = false;
}