<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recepsin extends Model
{
    protected $table = 'recepsin';

    protected $fillable = [
        'numrecep', 'datdep', 'montantsin', 'traite', 'datcrea', 'refact', 'datfact', 'montpaye', 'montrejet', 'valide', 'complement', 'typfact', 'numregle', 'codmed', 'codpresta', 'numcli', 'prefinance', 'periodconso', 'archive', 'datevalide', 'montdepot', 'annee', 'type', 'user_valide', 'date_annule_validation', 'user_annule_validation', 'motif_annule_validation', 'num_fact', 'valide_facture_compagnie'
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
        'date_annule_validation' => 'datetime',
        'valide_facture_compagnie' => 'integer',
    ];

    public $timestamps = false;
}