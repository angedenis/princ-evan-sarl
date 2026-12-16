<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListeSoinsDentaire extends Model
{
    protected $table = 'liste_soins_dentaire';

    protected $fillable = [
        'traitement', 'cotation'
    ];

    public $timestamps = false;
}