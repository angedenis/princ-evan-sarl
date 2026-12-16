<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NaturePriseCharge extends Model
{
    protected $table = 'nature_prise_charge';

    protected $fillable = [
        'libelle', 'radical', 'natpch'
    ];

    protected $casts = [
        'natpch' => 'integer',
    ];

    protected $primaryKey = 'id';

    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false;
}