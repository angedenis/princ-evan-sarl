<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branche extends Model
{
    protected $table = 'branche';

    protected $fillable = [
        'codbranche', 'libranche', 'tauxbranche'
    ];

    protected $casts = [
        'codbranche' => 'integer',
        'tauxbranche' => 'integer',
    ];

    public $timestamps = false;
}