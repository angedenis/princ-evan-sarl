<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intranet extends Model
{
    protected $table = 'intranet';

    protected $fillable = [
        'sender', 'receiver', 'message', 'dateenv', 'heureenv', 'lu', 'datelu', 'heurelu', 'supprime'
    ];

    protected $casts = [
        'dateenv' => 'datetime',
        'lu' => 'integer',
        'datelu' => 'datetime',
        'supprime' => 'integer',
    ];

    public $timestamps = false;
}