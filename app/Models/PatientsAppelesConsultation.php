<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientsAppelesConsultation extends Model
{
    protected $table = 'patients_appeles_consultation';

    protected $fillable = [
        'numbon', 'date_appel', 'login'
    ];

    protected $casts = [
        'date_appel' => 'datetime',
    ];

    public $timestamps = false;
}