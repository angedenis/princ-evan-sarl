<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livraisonbon extends Model
{
    protected $table = 'livraisonbon';

    protected $fillable = [
        'code', 'datelivr', 'codecmde'
    ];

    protected $casts = [
        'datelivr' => 'datetime',
    ];

    public $timestamps = false;
}