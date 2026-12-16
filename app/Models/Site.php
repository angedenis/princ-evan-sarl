<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    protected $table = 'site';

    protected $fillable = [
        'codsite', 'libelle', 'nomagent'
    ];

    protected $casts = [
        'codsite' => 'integer',
    ];

    public $timestamps = false;
}