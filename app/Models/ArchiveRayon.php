<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchiveRayon extends Model
{
    protected $table = 'archive_rayon';

    protected $fillable = [
        'libelle', 'casier'
    ];

    protected $casts = [
        'casier' => 'integer',
    ];

    public $timestamps = false;
}