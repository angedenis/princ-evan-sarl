<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Decompt extends Model
{
    protected $table = 'decompt';

    protected $fillable = [
        'numbon', 'datcrea', 'datsoin', 'datfsoin', 'montsoin', 'montexcl', 'motif', 'montbase', 'tauxpol', 'montremb', 'matricule', 'codgaran', 'numrecep', 'idbon', 'codpresta', 'numcli', 'user', 'ancien_motif', 'ancien_montexcl', 'date_restauration', 'medecin_auteur_rejet', 'code_motif'
    ];

    protected $casts = [
        'datcrea' => 'datetime',
        'datsoin' => 'datetime',
        'datfsoin' => 'datetime',
        'montsoin' => 'integer',
        'montexcl' => 'integer',
        'montbase' => 'integer',
        'tauxpol' => 'integer',
        'montremb' => 'integer',
        'numcli' => 'integer',
        'ancien_montexcl' => 'integer',
        'date_restauration' => 'datetime',
        'code_motif' => 'integer',
    ];

    public $timestamps = false;
}