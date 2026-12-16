<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'profile';

    protected $fillable = [
        'idprofile', 'libprofile'
    ];

    protected $casts = [
        'idprofile' => 'integer',
    ];

    public $timestamps = false;
}