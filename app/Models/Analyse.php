<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Analyse extends Model
{
    protected $table = 'analyse';

    protected $fillable = [
        'numbonanal', 'montant'
    ];

    protected $casts = [
        'montant' => 'integer',
    ];

    public $timestamps = false;
}