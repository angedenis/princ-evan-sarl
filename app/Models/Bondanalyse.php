<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bondanalyse extends Model
{
    protected $table = 'bondanalyse';

    protected $fillable = [
        'numbonanal', 'matricule', 'datebon', 'libaffection', 'medtraitrant', 'datetraite', 'heuretraite', 'codpresta', 'codcomp', 'login', 'daterattrapage', 'specialitemed', 'prelevement', 'annule', 'date_annule', 'motif_annule', 'user_annule', 'montant_brut', 'part_sogemad', 'ticket_moderateur', 'montant_psang_souscrit', 'montant_psang_applique'
    ];

    protected $casts = [
        'datebon' => 'datetime',
        'datetraite' => 'datetime',
        'codcomp' => 'integer',
        'daterattrapage' => 'datetime',
        'prelevement' => 'integer',
        'annule' => 'integer',
        'date_annule' => 'datetime',
        'montant_psang_souscrit' => 'integer',
        'montant_psang_applique' => 'integer',
    ];

    public $timestamps = false;
}