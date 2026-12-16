<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrestaMajZeroBon extends Model
{
    protected $table = 'presta_maj_zero_bon';

    protected $fillable = [
        'codpresta'
    ];

    public $timestamps = false;
}