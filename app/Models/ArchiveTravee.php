<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchiveTravee extends Model
{
    protected $table = 'archive_travees';

    protected $fillable = [
        'libelle', 'epi'
    ];

    protected $casts = [
        'epi' => 'integer',
    ];

    public $timestamps = false;
}