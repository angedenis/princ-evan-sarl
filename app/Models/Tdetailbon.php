<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tdetailbon extends Model
{
    protected $table = 'tdetailbon';

    protected $fillable = [
        'numdetbon', 'codesortie', 'numbon', 'dateremise'
    ];

    protected $casts = [
        'numdetbon' => 'integer',
        'dateremise' => 'datetime',
    ];

    public $timestamps = false;
}