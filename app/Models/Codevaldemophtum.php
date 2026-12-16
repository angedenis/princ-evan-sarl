<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Codevaldemophtum extends Model
{
    protected $table = 'codevaldemophta';

    protected $fillable = [
        'codevalidationdem', 'matriculepatient', 'codeprestataire', 'codedemandeophtamo', 'imprime', 'compris'
    ];

    protected $casts = [
        'imprime' => 'integer',
        'compris' => 'integer',
    ];

    public $timestamps = false;
}