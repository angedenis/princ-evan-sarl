<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicamentsInterdit extends Model
{
    protected $table = 'medicaments_interdits';

    protected $fillable = [
        'pr_code', 'matricule', 'date_interdiction', 'motif_interdiction'
    ];

    protected $casts = [
        'date_interdiction' => 'datetime',
    ];

    public $timestamps = false;
}