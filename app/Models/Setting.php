<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'settings_id', 'type', 'description'
    ];

    protected $casts = [
        'settings_id' => 'integer',
    ];

    public $timestamps = false;
}