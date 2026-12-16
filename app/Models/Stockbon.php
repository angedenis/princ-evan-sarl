<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stockbon extends Model
{
    protected $table = 'stockbon';

    protected $fillable = [
        'codstock', 'codtypbon', 'reserve'
    ];

    protected $casts = [
        'codstock' => 'integer',
        'codtypbon' => 'integer',
        'reserve' => 'integer',
    ];

    public $timestamps = false;
}