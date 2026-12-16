<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lettrecle extends Model
{
    protected $table = 'lettrecle';

    protected $fillable = [
        'lettre', 'descrip'
    ];

    public $timestamps = false;
}