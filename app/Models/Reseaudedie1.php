<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reseaudedie1 extends Model
{
    protected $table = 'reseaudedie1';

    protected $fillable = [
        'idenreg', 'codpresta', 'codprod'
    ];

    protected $casts = [
        'idenreg' => 'integer',
    ];

    public $timestamps = false;
}