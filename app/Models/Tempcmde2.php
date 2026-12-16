<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tempcmde2 extends Model
{
    protected $table = 'tempcmde2';

    protected $fillable = [
        'codmat', 'libmat', 'qtite', 'pu'
    ];

    protected $casts = [
        'qtite' => 'integer',
        'pu' => 'integer',
    ];

    public $timestamps = false;
}