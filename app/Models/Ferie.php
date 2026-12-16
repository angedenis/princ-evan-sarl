<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ferie extends Model
{
    protected $table = 'ferie';

    protected $fillable = [
        'jferie'
    ];

    protected $casts = [
        'jferie' => 'datetime',
    ];

    public $timestamps = false;
}