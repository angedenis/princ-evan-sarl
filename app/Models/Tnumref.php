<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tnumref extends Model
{
    protected $table = 'tnumref';

    protected $fillable = [
        'numref', 'cptnref', 'libref', 'plafondcompagnie'
    ];

    protected $casts = [
        'numref' => 'integer',
        'cptnref' => 'integer',
        'plafondcompagnie' => 'integer',
    ];

    public $timestamps = false;
}