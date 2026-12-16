<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePrestataire extends Model
{
    protected $table = 'service_prestataire';

    protected $fillable = [
        'codeservice', 'libelleservice', 'codpresta'
    ];

    protected $casts = [
        'codeservice' => 'integer',
    ];

    public $timestamps = false;
}