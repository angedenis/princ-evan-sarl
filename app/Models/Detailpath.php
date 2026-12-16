<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detailpath extends Model
{
    protected $table = 'detailpath';

    protected $fillable = [
        'idetail', 'codpat', 'numbon'
    ];

    protected $casts = [
        'idetail' => 'integer',
    ];

    public $timestamps = false;
}