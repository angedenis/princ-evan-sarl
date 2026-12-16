<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Typfacture extends Model
{
    protected $table = 'typfacture';

    protected $fillable = [
        'typfact', 'libfact'
    ];

    protected $casts = [
        'typfact' => 'integer',
    ];

    public $timestamps = false;
}