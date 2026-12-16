<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SortieBonServiceTemp extends Model
{
    protected $table = 'sortie_bon_service_temp';

    protected $fillable = [
        'codpresta', 'codeservice', 'nbr', 'p_liasse', 'd_liasse', 'login'
    ];

    protected $casts = [
        'codeservice' => 'integer',
        'nbr' => 'integer',
    ];

    public $timestamps = false;
}