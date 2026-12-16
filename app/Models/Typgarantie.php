<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Typgarantie extends Model
{
    protected $table = 'typgarantie';

    protected $fillable = [
        'codtypgar', 'libtypgar'
    ];

    public $timestamps = false;
}