<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commerciaux extends Model
{
    protected $table = 'commerciaux';

    protected $fillable = [
        'codcom', 'nomcom', 'contact', 'datecrea', 'email', 'syndicat', 'fonction'
    ];

    protected $casts = [
        'datecrea' => 'datetime',
        'syndicat' => 'integer',
    ];

    public $timestamps = false;
}