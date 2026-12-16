<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeAvenant extends Model
{
    protected $table = 'type_avenant';

    protected $fillable = [
        'libelle'
    ];

    public $timestamps = false;
}