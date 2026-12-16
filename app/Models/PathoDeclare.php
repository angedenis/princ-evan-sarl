<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PathoDeclare extends Model
{
    protected $table = 'patho_declare';

    protected $fillable = [
        'idpathodeclare', 'matricule', 'codpat'
    ];

    protected $casts = [
        'idpathodeclare' => 'integer',
    ];

    public $timestamps = false;
}