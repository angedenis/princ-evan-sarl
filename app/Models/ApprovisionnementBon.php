<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovisionnementBon extends Model
{
    protected $table = 'approvisionnement_bon';

    protected $fillable = [
        'code_appro', 'codsite', 'qte_bon', 'date_appro'
    ];

    protected $casts = [
        'codsite' => 'integer',
        'qte_bon' => 'integer',
        'date_appro' => 'datetime',
    ];

    public $timestamps = false;
}