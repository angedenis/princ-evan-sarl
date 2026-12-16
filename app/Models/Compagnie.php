<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compagnie extends Model
{
    protected $table = 'compagnie';

    protected $fillable = [
        'codcomp', 'libcomp', 'raisocial', 'adresse', 'tel', 'fax', 'email'
    ];

    protected $casts = [
        'codcomp' => 'integer',
        'tel' => 'integer',
        'fax' => 'integer',
    ];

    public $timestamps = false;
}