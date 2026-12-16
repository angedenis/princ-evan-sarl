<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Casier extends Model
{
    protected $table = 'casier';

    protected $fillable = [
        'numcasier', 'nomcasier', 'numsal'
    ];

    protected $casts = [
        'numcasier' => 'integer',
    ];

    public $timestamps = false;
}