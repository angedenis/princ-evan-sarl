<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypePriseCharge extends Model
{
    protected $table = 'type_prise_charge';

    protected $fillable = [
        'libelle'
    ];

    public $timestamps = false;
}