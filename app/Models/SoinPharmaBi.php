<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoinPharmaBi extends Model
{
    protected $table = 'soin_pharma_bis';

    protected $fillable = [
        'numbon', 'codeacte', 'codeaff', 'matricule', 'libaff', 'datesoin', 'idsoin'
    ];

    protected $casts = [
        'datesoin' => 'datetime',
        'idsoin' => 'integer',
    ];

    public $timestamps = false;
}