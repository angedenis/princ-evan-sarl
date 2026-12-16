<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Typencai extends Model
{
    protected $table = 'typencais';

    protected $fillable = [
        'typencais', 'libtypencais'
    ];

    protected $casts = [
        'typencais' => 'integer',
    ];

    public $timestamps = false;
}