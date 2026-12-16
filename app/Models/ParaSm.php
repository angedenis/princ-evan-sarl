<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParaSm extends Model
{
    protected $table = 'para_sms';

    protected $fillable = [
        'cible', 'heured', 'heuref', 'num1', 'num2'
    ];

    protected $casts = [
        'cible' => 'integer',
    ];

    public $timestamps = false;
}