<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tbtraitement extends Model
{
    protected $table = 'tbtraitement';

    protected $fillable = [
        'idenreg', 'codbanq', 'cdtrt', 'designation'
    ];

    protected $casts = [
        'idenreg' => 'integer',
        'codbanq' => 'integer',
    ];

    public $timestamps = false;
}