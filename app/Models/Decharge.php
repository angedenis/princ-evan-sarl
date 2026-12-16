<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Decharge extends Model
{
    protected $table = 'decharge';

    protected $fillable = [
        'numregle', 'imgdecharge', 'numcheq', 'datesaisie'
    ];

    protected $casts = [
        'datesaisie' => 'datetime',
    ];

    public $timestamps = false;
}