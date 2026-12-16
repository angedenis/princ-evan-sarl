<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CentreSurveille extends Model
{
    protected $table = 'centre_surveille';

    protected $fillable = [
        'codpresta', 'surveillance_assure', 'surveillance_siege'
    ];

    protected $casts = [
        'surveillance_assure' => 'integer',
        'surveillance_siege' => 'integer',
    ];

    public $timestamps = false;
}