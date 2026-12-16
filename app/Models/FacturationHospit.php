<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacturationHospit extends Model
{
    protected $table = 'facturation_hospit';

    protected $fillable = [
        'numpchr', 'idgarhospit', 'montgaran', 'montaccorde', 'montrefus', 'traiter'
    ];

    protected $casts = [
        'idgarhospit' => 'integer',
        'montgaran' => 'integer',
        'montaccorde' => 'integer',
        'montrefus' => 'integer',
        'traiter' => 'integer',
    ];

    public $timestamps = false;
}