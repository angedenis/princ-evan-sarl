<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categprestum extends Model
{
    protected $table = 'categpresta';

    protected $fillable = [
        'codecateg', 'libcateg', 'lettrecle'
    ];

    protected $casts = [
        'codecateg' => 'integer',
    ];

    public $timestamps = false;
}