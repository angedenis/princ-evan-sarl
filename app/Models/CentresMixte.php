<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CentresMixte extends Model
{
    protected $table = 'centres_mixtes';

    protected $fillable = [
        'codpresta'
    ];

    public $timestamps = false;
}