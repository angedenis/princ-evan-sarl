<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reference extends Model
{
    protected $table = 'reference';

    protected $fillable = [
        'numref', 'libref', 'valref'
    ];

    protected $casts = [
        'numref' => 'integer',
        'valref' => 'integer',
    ];

    public $timestamps = false;
}