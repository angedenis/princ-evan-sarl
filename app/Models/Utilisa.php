<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Utilisa extends Model
{
    protected $table = 'utilisa';

    protected $fillable = [
        'coduser', 'motpasse', 'nom', 'datpassconnexion', 'profil', 'acces', 'actif', 'codsite', 'codcom', 'codpresta', 'contact', 'codeservice', 'firstime', 'periode', 'dateactualisation', 'ancienpassword'
    ];

    protected $casts = [
        'datpassconnexion' => 'datetime',
        'profil' => 'integer',
        'acces' => 'integer',
        'actif' => 'integer',
        'codsite' => 'integer',
        'codeservice' => 'integer',
        'firstime' => 'integer',
        'periode' => 'integer',
        'dateactualisation' => 'datetime',
    ];

    public $timestamps = false;
}