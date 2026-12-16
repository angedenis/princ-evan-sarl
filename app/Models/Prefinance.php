<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prefinance extends Model
{
    protected $table = 'prefinance';

    protected $fillable = [
        'datpaie', 'typevers', 'numcheq', 'montverse', 'datesaisie', 'codpresta', 'codbanq', 'numverse'
    ];

    protected $casts = [
        'datpaie' => 'datetime',
        'typevers' => 'integer',
        'montverse' => 'integer',
        'datesaisie' => 'datetime',
        'codbanq' => 'integer',
    ];

    public $timestamps = false;
}