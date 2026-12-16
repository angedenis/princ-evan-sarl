<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    protected $table = 'operations';

    protected $fillable = [
        'codoper', 'liboper', 'numcpt'
    ];

    protected $casts = [
        'codoper' => 'integer',
        'numcpt' => 'integer',
    ];

    public $timestamps = false;
}