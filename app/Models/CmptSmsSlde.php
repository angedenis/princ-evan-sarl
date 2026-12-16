<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmptSmsSlde extends Model
{
    protected $table = 'cmpt_sms_slde';

    protected $fillable = [
        'sld'
    ];

    protected $casts = [
        'sld' => 'integer',
    ];

    public $timestamps = false;
}