<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Typexaman extends Model
{
    protected $table = 'typexamen';

    protected $fillable = [
        'codtypexam', 'nomtypexam', 'codfamexam'
    ];

    public $timestamps = false;
}