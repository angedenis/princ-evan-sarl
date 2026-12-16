<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmpruntDoc extends Model
{
    protected $table = 'emprunt_doc';

    protected $fillable = [
        'idemprunt', 'iddocdemande', 'type_doc_emp', 'agentdemandeur', 'delai_emprunt', 'delai_prolongation', 'date_emprunt', 'date_retour_prevu', 'date_retour_reel', 'date_prolongation', 'codeagent'
    ];

    protected $casts = [
        'idemprunt' => 'integer',
        'delai_emprunt' => 'integer',
        'delai_prolongation' => 'integer',
        'date_emprunt' => 'datetime',
        'date_retour_prevu' => 'datetime',
        'date_retour_reel' => 'datetime',
        'date_prolongation' => 'datetime',
    ];

    public $timestamps = false;
}