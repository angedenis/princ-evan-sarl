<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchiveEpi extends Model
{
    protected $table = 'archive_epis';

    protected $fillable = [
        'libelle', 'salle'
    ];

    protected $casts = [
        'salle' => 'integer',
    ];

    public $timestamps = false;
}