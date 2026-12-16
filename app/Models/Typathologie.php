<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Typathologie extends Model
{
    protected $table = 'typathologie';

    protected $fillable = [
        'typat', 'libtypat'
    ];

    protected $casts = [
        'typat' => 'integer',
    ];

    public $timestamps = false;
}