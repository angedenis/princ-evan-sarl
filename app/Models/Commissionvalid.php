<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commissionvalid extends Model
{
    protected $table = 'commissionvalid';

    protected $fillable = [
        'numcomvalid', 'datevalid', 'montcom', 'codcom', 'paye', 'numcompaie', 'codbranche', 'codoper', 'pub'
    ];

    protected $casts = [
        'datevalid' => 'datetime',
        'montcom' => 'integer',
        'paye' => 'integer',
        'codbranche' => 'integer',
        'codoper' => 'integer',
        'pub' => 'integer',
    ];

    public $timestamps = false;
}