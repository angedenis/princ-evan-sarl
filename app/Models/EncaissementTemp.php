<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EncaissementTemp extends Model
{
    protected $table = 'encaissement_temp';

    protected $fillable = [
        'numencais', 'codop', 'typencais', 'sequence', 'codguich', 'ncpte', 'ndest', 'typeprel', 'libel', 'mtpreleve', 'codetraite', 'datenregistre', 'taux', 'datexe', 'comapport', 'comsyndic', 'nmois', 'nannee', 'matricule', 'codbranche', 'codbanq', 'numcli', 'etatanul', 'codoper', 'login'
    ];

    protected $casts = [
        'typencais' => 'integer',
        'typeprel' => 'integer',
        'mtpreleve' => 'integer',
        'datenregistre' => 'datetime',
        'taux' => 'integer',
        'datexe' => 'datetime',
        'nmois' => 'integer',
        'nannee' => 'integer',
        'codbranche' => 'integer',
        'codbanq' => 'integer',
        'numcli' => 'integer',
        'codoper' => 'integer',
    ];

    public $timestamps = false;
}