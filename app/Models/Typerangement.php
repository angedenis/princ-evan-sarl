<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Typerangement extends Model
{
    protected $table = 'typerangement';

    protected $fillable = [
        'codtyprang', 'libtyprang', 'quantitemaxi'
    ];

    protected $casts = [
        'codtyprang' => 'integer',
        'quantitemaxi' => 'integer',
    ];

    public $timestamps = false;
}