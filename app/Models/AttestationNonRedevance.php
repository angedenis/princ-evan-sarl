<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttestationNonRedevance extends Model
{
    protected $table = 'attestation_non_redevance';

    protected $fillable = [
        'code', 'codpresta', 'annee', 'date_archivage', 'login'
    ];

    protected $casts = [
        'annee' => 'integer',
        'date_archivage' => 'datetime',
    ];

    public $timestamps = false;
}