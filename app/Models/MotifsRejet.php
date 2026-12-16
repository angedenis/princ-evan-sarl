<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotifsRejet extends Model
{
    protected $table = 'motifs_rejet';

    protected $fillable = [
        'code_motif', 'libelle_motif'
    ];

    protected $casts = [
        'code_motif' => 'integer',
    ];

    public $timestamps = false;
}