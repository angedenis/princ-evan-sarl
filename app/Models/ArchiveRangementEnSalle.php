<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchiveRangementEnSalle extends Model
{
    protected $table = 'archive_rangement_en_salle';

    protected $fillable = [
        'salle', 'epi', 'travee', 'casier', 'rayon', 'date_remise_cheque', 'date_enregistrement'
    ];

    protected $casts = [
        'salle' => 'integer',
        'epi' => 'integer',
        'travee' => 'integer',
        'casier' => 'integer',
        'date_remise_cheque' => 'datetime',
        'date_enregistrement' => 'datetime',
    ];

    public $timestamps = false;
}