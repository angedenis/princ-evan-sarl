<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tmateriel extends Model
{
    protected $table = 'tmateriel';

    protected $fillable = [
        'idenreng', 'code', 'libelle', 'type', 'seuil', 'enstock', 'pu', 'replik', 'val', 'numfrs'
    ];

    protected $casts = [
        'idenreng' => 'integer',
        'code' => 'integer',
        'seuil' => 'integer',
        'enstock' => 'integer',
        'pu' => 'integer',
        'replik' => 'integer',
        'val' => 'integer',
        'numfrs' => 'integer',
    ];

    public $timestamps = false;
}