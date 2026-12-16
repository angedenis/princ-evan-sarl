<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soustypexaman extends Model
{
    protected $table = 'soustypexamen';

    protected $fillable = [
        'codsoustypexam', 'nomsoustypexam', 'codtypexam'
    ];

    public $timestamps = false;
}