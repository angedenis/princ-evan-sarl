<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Famexam extends Model
{
    protected $table = 'famexam';

    protected $fillable = [
        'codfamexam', 'nomfamexam', 'codtypgar'
    ];

    public $timestamps = false;
}