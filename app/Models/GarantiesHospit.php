<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarantiesHospit extends Model
{
    protected $table = 'garanties_hospit';

    protected $fillable = [
        'libelle'
    ];

    public $timestamps = false;
}