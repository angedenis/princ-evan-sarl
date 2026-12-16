<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cotacentre extends Model
{
    protected $table = 'cotacentre';

    protected $fillable = [
        'codpresta', 'numexam', 'cotation', 'idcotation'
    ];

    protected $casts = [
        'cotation' => 'integer',
        'idcotation' => 'integer',
    ];

    public $timestamps = false;
}