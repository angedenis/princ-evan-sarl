<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tdetail extends Model
{
    protected $table = 'tdetails';

    protected $fillable = [
        'codmat', 'libmat', 'qtite', 'pu', 'datecommande', 'nomfrs', 'total', 'num_bcfrs'
    ];

    protected $casts = [
        'qtite' => 'integer',
        'pu' => 'integer',
        'datecommande' => 'datetime',
        'nomfrs' => 'integer',
        'total' => 'integer',
    ];

    public $timestamps = false;
}