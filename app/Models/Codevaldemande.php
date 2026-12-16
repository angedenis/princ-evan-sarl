<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Codevaldemande extends Model
{
    protected $table = 'codevaldemande';

    protected $fillable = [
        'codevalidation', 'matricule', 'codpresta', 'numdemande', 'imprime', 'compris', 'facture', 'numregle'
    ];

    protected $casts = [
        'imprime' => 'integer',
        'compris' => 'integer',
        'facture' => 'integer',
    ];

    public $timestamps = false;
}