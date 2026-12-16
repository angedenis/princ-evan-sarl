<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pret extends Model
{
    protected $table = 'pret';

    protected $fillable = [
        'codpret', 'matricule', 'montpret', 'motifpret', 'primepaie', 'datpret', 'datop', 'etatremb', 'datrembdeb', 'datrembfin', 'etatanul', 'mtremb', 'codbanq', 'numchek'
    ];

    protected $casts = [
        'montpret' => 'integer',
        'primepaie' => 'integer',
        'datpret' => 'datetime',
        'datop' => 'datetime',
        'etatremb' => 'integer',
        'datrembdeb' => 'datetime',
        'datrembfin' => 'datetime',
        'etatanul' => 'integer',
        'mtremb' => 'integer',
        'codbanq' => 'integer',
    ];

    public $timestamps = false;
}