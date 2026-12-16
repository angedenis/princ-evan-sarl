<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sousbranche extends Model
{
    protected $table = 'sousbranche';

    protected $fillable = [
        'idsousbranche', 'libsousbranche', 'codbranche'
    ];

    protected $casts = [
        'idsousbranche' => 'integer',
        'codbranche' => 'integer',
    ];

    public $timestamps = false;
}