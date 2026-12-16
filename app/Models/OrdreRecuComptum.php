<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdreRecuComptum extends Model
{
    protected $table = 'ordre_recu_compta';

    protected $fillable = [
        'numrecu', 'numenreg', 'datetirage', 'action', 'login'
    ];

    protected $casts = [
        'numrecu' => 'integer',
        'datetirage' => 'datetime',
    ];

    public $timestamps = false;
}