<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocDemande extends Model
{
    protected $table = 'doc_demande';

    protected $fillable = [
        'iddocdemande', 'libelledoc', 'refdocdemande'
    ];

    protected $casts = [
        'iddocdemande' => 'integer',
    ];

    public $timestamps = false;
}