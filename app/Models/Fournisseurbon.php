<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseurbon extends Model
{
    protected $table = 'fournisseurbon';

    protected $fillable = [
        'numfrs', 'nomfrs', 'fax', 'telfrs', 'adrfrs', 'emails', 'villefrs', 'numcontfrs'
    ];

    protected $casts = [
        'numfrs' => 'integer',
    ];

    public $timestamps = false;
}