<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Niveau extends Model
{
    protected $table = 'niveau';

    protected $fillable = [
        'numniv', 'libniv', 'nivinterne'
    ];

    protected $casts = [
        'numniv' => 'integer',
    ];

    public $timestamps = false;
}