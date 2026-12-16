<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tempcmde1 extends Model
{
    protected $table = 'tempcmde1';

    protected $fillable = [
        'codecmde', 'numfrs', 'datecomde'
    ];

    protected $casts = [
        'datecomde' => 'datetime',
    ];

    public $timestamps = false;
}