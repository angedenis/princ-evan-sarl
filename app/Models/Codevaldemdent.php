<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Codevaldemdent extends Model
{
    protected $table = 'codevaldemdent';

    protected $fillable = [
        'codevalidationdent', 'matricule', 'codpresta', 'codedemandedent', 'imprime', 'compris'
    ];

    protected $casts = [
        'imprime' => 'integer',
        'compris' => 'integer',
    ];

    public $timestamps = false;
}