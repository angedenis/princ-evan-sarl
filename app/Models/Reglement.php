<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reglement extends Model
{
    protected $table = 'reglement';

    protected $fillable = [
        'numregle', 'datecrea', 'montregle', 'datecheq', 'numcheq', 'regler', 'dateremise', 'remise', 'codbanq', 'cni', 'cheque_reedidite', 'rangement', 'numero_rangement'
    ];

    protected $casts = [
        'datecrea' => 'datetime',
        'montregle' => 'integer',
        'datecheq' => 'datetime',
        'regler' => 'integer',
        'dateremise' => 'datetime',
        'remise' => 'integer',
        'codbanq' => 'integer',
        'cheque_reedidite' => 'integer',
        'rangement' => 'integer',
    ];

    public $timestamps = false;
}