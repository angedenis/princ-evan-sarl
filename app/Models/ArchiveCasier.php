<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchiveCasier extends Model
{
    protected $table = 'archive_casier';

    protected $fillable = [
        'libelle', 'travee'
    ];

    protected $casts = [
        'travee' => 'integer',
    ];

    public $timestamps = false;
}