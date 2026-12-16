<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RenouvellementMedicament extends Model
{
    protected $table = 'renouvellement_medicament';

    protected $fillable = [
        'matricule', 'pr_code', 'periode', 'reste_periode', 'date', 'heure'
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public $timestamps = false;
}