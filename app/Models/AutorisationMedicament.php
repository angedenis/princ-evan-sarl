<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutorisationMedicament extends Model
{
    protected $table = 'autorisation_medicament';

    protected $fillable = [
        'matricule', 'pr_code'
    ];

    public $timestamps = false;
}