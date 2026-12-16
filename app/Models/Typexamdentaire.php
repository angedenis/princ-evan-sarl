<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Typexamdentaire extends Model
{
    protected $table = 'typexamdentaire';

    protected $fillable = [
        'codtypexamdent', 'libtypexamdent', 'codfamexamdent'
    ];

    public $timestamps = false;
}