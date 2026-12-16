<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rayon extends Model
{
    protected $table = 'rayon';

    protected $fillable = [
        'codray', 'nomray', 'numsal'
    ];

    protected $casts = [
        'codray' => 'integer',
    ];

    public $timestamps = false;
}