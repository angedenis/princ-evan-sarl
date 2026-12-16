<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rangement extends Model
{
    protected $table = 'rangement';

    protected $fillable = [
        'numrang', 'numcheq', 'codpresta', 'nompresta', 'datret', 'nomassure', 'numfam', 'datenregistre', 'numcot'
    ];

    protected $casts = [
        'datret' => 'datetime',
        'numfam' => 'integer',
        'datenregistre' => 'datetime',
    ];

    public $timestamps = false;
}