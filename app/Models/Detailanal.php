<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detailanal extends Model
{
    protected $table = 'detailanal';

    protected $fillable = [
        'numdetailanal', 'denomination', 'cot', 'numbonanal', 'numexam', 'valeur_b_z_montant_souscrit', 'valeur_b_z_montant_applique'
    ];

    protected $casts = [
        'numdetailanal' => 'integer',
        'cot' => 'decimal:2',
    ];

    public $timestamps = false;
}