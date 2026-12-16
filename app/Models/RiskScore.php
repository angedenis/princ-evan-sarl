<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskScore extends Model
{
    protected $table = 'risk_scores';
    protected $fillable = ['matricule', 'score', 'drivers', 'status', 'alerts', 'last_computed_at'];

    protected $casts = [
        'drivers' => 'array',
        'alerts' => 'array',
        'last_computed_at' => 'datetime',
    ];
}
