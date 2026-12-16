<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecepsinMiroir extends Model
{
    protected $table = 'recepsin_miroir';

    protected $fillable = [
        'numrecep', 'datdep', 'montantsin', 'traite', 'datcrea', 'refact', 'datfact', 'montpaye', 'montrejet', 'valide', 'complement', 'typfact', 'numregle', 'codmed', 'codpresta', 'numcli', 'prefinance', 'periodconso', 'archive', 'datevalide', 'montdepot', 'annee', 'type'
    ];

    protected $casts = [
        'datdep' => 'datetime',
        'montantsin' => 'integer',
        'traite' => 'integer',
        'datcrea' => 'datetime',
        'datfact' => 'datetime',
        'montpaye' => 'integer',
        'montrejet' => 'integer',
        'valide' => 'integer',
        'complement' => 'integer',
        'typfact' => 'integer',
        'codmed' => 'integer',
        'numcli' => 'integer',
        'prefinance' => 'integer',
        'archive' => 'integer',
        'datevalide' => 'datetime',
        'montdepot' => 'integer',
        'annee' => 'integer',
        'type' => 'integer',
    ];

    public $timestamps = false;
}