<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retrait extends Model
{
    protected $table = 'retrait';

    protected $fillable = [
        'matricule', 'datret'
    ];

    protected $casts = [
        'datret' => 'datetime',
    ];

    public $timestamps = false;
}