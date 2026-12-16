<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mouvement extends Model
{
    protected $table = 'mouvements';

    protected $fillable = [
        'codemvt', 'libemvt'
    ];

    protected $casts = [
        'codemvt' => 'integer',
    ];

    public $timestamps = false;
}