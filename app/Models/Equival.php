<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equival extends Model
{
    protected $table = 'equival';

    protected $fillable = [
        'matricule', 'polrempl', 'numfam', 'ancpolice', 'ancnumfam', 'numembr', 'ancmatricule'
    ];

    protected $casts = [
        'numfam' => 'integer',
        'ancnumfam' => 'integer',
        'numembr' => 'integer',
    ];

    public $timestamps = false;
}