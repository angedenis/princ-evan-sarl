<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Info extends Model
{
    protected $table = 'infos';

    protected $fillable = [
        'idinfos', 'titre', 'resume', 'priorite', 'lien', 'date', 'actif', 'cible'
    ];

    protected $casts = [
        'idinfos' => 'integer',
        'priorite' => 'integer',
        'date' => 'datetime',
        'actif' => 'integer',
        'cible' => 'integer',
    ];

    public $timestamps = false;
}