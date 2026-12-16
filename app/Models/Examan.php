<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Examan extends Model
{
    protected $table = 'examen';

    protected $fillable = [
        'numexam', 'cot', 'prix_forfait', 'denomination', 'codsoustypexam', 'codtypgar', 'codgaran', 'codfamexam'
    ];

    protected $casts = [
        'cot' => 'integer',
        'prix_forfait' => 'integer',
    ];

    public $timestamps = false;
}