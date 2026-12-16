<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Userconnecte extends Model
{
    protected $table = 'userconnecte';

    protected $fillable = [
        'coduser', 'ipposte', 'dateconnecte'
    ];

    protected $casts = [
        'dateconnecte' => 'datetime',
    ];

    public $timestamps = false;
}