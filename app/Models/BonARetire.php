<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonARetire extends Model
{
    protected $table = 'bon_a_retires';

    protected $fillable = [
        'numbon', 'numregle', 'date', 'login'
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public $timestamps = false;
}