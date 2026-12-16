<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reseaudedie extends Model
{
    protected $table = 'reseaudedie';

    protected $fillable = [
        'idenreg', 'codpresta', 'codprod'
    ];

    protected $casts = [
        'idenreg' => 'integer',
    ];

    public $timestamps = false;
}