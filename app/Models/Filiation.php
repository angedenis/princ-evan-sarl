<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Filiation extends Model
{
    protected $table = 'filiation';

    protected $fillable = [
        'codefiliation', 'libfiliation'
    ];

    protected $casts = [
        'codefiliation' => 'integer',
    ];

    public $timestamps = false;
}