<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ville extends Model
{
    protected $table = 'ville';

    protected $fillable = [
        'idville', 'nomville'
    ];

    protected $casts = [
        'idville' => 'integer',
    ];

    public $timestamps = false;
}