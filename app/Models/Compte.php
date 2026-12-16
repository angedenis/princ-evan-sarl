<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compte extends Model
{
    protected $table = 'comptes';

    protected $fillable = [
        'numcpt', 'libcpt', 'codemvt'
    ];

    protected $casts = [
        'numcpt' => 'integer',
        'codemvt' => 'integer',
    ];

    public $timestamps = false;
}