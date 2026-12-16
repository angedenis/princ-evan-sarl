<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Memoiretemp1 extends Model
{
    protected $table = 'memoiretemp1';

    protected $fillable = [
        'matricule', 'codesortie', 'datesortie'
    ];

    protected $casts = [
        'datesortie' => 'datetime',
    ];

    public $timestamps = false;
}