<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MiroirCommerciaux extends Model
{
    protected $table = 'miroir_commerciaux';

    protected $fillable = [
        'id_com', 'codcom', 'nomcom'
    ];

    protected $casts = [
        'id_com' => 'integer',
    ];

    public $timestamps = false;
}