<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoinPharma extends Model
{
    protected $table = 'soin_pharma';

    protected $fillable = [
        'numbon', 'codeacte', 'codeaff', 'matricule', 'libaff', 'datesoin', 'idsoin'
    ];

    protected $casts = [
        'datesoin' => 'datetime',
        'idsoin' => 'integer',
    ];

    public $timestamps = false;
}