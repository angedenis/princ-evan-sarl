<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    protected $table = 'commission';

    protected $fillable = [
        'numcommi', 'primht', 'nbmois', 'primettc', 'combrut', 'taxe', 'comht', 'nap', 'datpaie', 'dateop', 'numencais', 'numcompaie', 'numcomvalid'
    ];

    protected $casts = [
        'primht' => 'integer',
        'nbmois' => 'integer',
        'primettc' => 'integer',
        'combrut' => 'integer',
        'taxe' => 'integer',
        'comht' => 'integer',
        'nap' => 'integer',
        'datpaie' => 'datetime',
        'dateop' => 'datetime',
    ];

    public $timestamps = false;
}