<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affection extends Model
{
    protected $table = 'affection';

    protected $fillable = [
        'codeaff', 'libaff', 'numordr'
    ];

    protected $casts = [
        'numordr' => 'integer',
    ];

    public $timestamps = false;
}