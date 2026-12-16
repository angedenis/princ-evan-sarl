<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detailversement extends Model
{
    protected $table = 'detailversement';

    protected $fillable = [
        'codpret', 'montverse', 'motifop', 'datremb', 'dateop', 'codremb', 'etatanul'
    ];

    protected $casts = [
        'montverse' => 'integer',
        'datremb' => 'datetime',
        'dateop' => 'datetime',
        'etatanul' => 'integer',
    ];

    public $timestamps = false;
}