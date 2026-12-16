<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrestaPoliceInterdite extends Model
{
    protected $table = 'presta_police_interdite';

    protected $fillable = [
        'codpresta', 'police'
    ];

    public $timestamps = false;
}