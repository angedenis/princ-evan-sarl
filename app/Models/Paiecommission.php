<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiecommission extends Model
{
    protected $table = 'paiecommission';

    protected $fillable = [
        'numcompaie', 'dateop', 'libel', 'mtpreleve', 'typencais', 'nchek', 'codbanq', 'datpaie', 'codcom', 'mtcomi', 'codbranche', 'codoper', 'pub'
    ];

    protected $casts = [
        'dateop' => 'datetime',
        'mtpreleve' => 'integer',
        'codbanq' => 'integer',
        'datpaie' => 'datetime',
        'mtcomi' => 'integer',
        'codbranche' => 'integer',
        'codoper' => 'integer',
        'pub' => 'integer',
    ];

    public $timestamps = false;
}