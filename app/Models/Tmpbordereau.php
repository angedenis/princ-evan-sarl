<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tmpbordereau extends Model
{
    protected $table = 'tmpbordereau';

    protected $fillable = [
        'numregle', 'codpresta', 'datesauve', 'montpaye', 'login', 'transfere', 'de', 'vers', 'date_transfert'
    ];

    protected $casts = [
        'datesauve' => 'datetime',
        'montpaye' => 'integer',
        'transfere' => 'integer',
        'date_transfert' => 'datetime',
    ];

    public $timestamps = false;
}