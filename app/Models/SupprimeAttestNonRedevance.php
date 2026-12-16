<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupprimeAttestNonRedevance extends Model
{
    protected $table = 'supprime_attest_non_redevance';

    protected $fillable = [
        'code', 'login', 'date'
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public $timestamps = false;
}