<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicamentsAutorisesRembourse extends Model
{
    protected $table = 'medicaments_autorises_rembourse';

    protected $fillable = [
        'pr_code', 'matricule', 'cree_par'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}