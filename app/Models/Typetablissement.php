<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Typetablissement extends Model
{
    protected $table = 'typetablissement';

    protected $fillable = [
        'codetypets', 'libets'
    ];

    protected $casts = [
        'codetypets' => 'integer',
    ];

    public $timestamps = false;
}