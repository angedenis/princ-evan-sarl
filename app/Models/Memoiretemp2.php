<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Memoiretemp2 extends Model
{
    protected $table = 'memoiretemp2';

    protected $fillable = [
        'codemat', 'libelle', 'quantite', 'type'
    ];

    protected $casts = [
        'quantite' => 'integer',
    ];

    public $timestamps = false;
}