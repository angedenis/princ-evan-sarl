<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sousclient extends Model
{
    protected $table = 'sousclients';

    protected $fillable = [
        'numsouscli', 'nomsouscli', 'numcli'
    ];

    protected $casts = [
        'numcli' => 'integer',
    ];

    public $timestamps = false;
}