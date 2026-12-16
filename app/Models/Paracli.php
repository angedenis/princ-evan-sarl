<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paracli extends Model
{
    protected $table = 'paracli';

    protected $fillable = [
        'idenreg', 'numcli', 'nomcli', 'pub', 'annee'
    ];

    protected $casts = [
        'idenreg' => 'integer',
        'numcli' => 'integer',
        'pub' => 'integer',
        'annee' => 'integer',
    ];

    public $timestamps = false;
}