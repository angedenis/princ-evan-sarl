<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demandeprischar extends Model
{
    protected $table = 'demandeprischar';

    protected $fillable = [
        'numdemande', 'typedemande', 'matricule', 'codpresta', 'medecin', 'date', 'heure', 'service', 'renseigclini', 'motifhospit', 'avis', 'nbrejour', 'etatdemande', 'motifrefus', 'daterefus', 'heurerefus', 'natpch', 'tel', 'specialitemed', 'tel_agent', 'user_refus', 'motif_refus_partiel', 'date_appel', 'heure_appel', 'verdict', 'observation', 'auteur_appel', 'traitement_encours', 'login_traitement_en_cours', 'login_marquage', 'obs_marquage', 'montant_brut_analyse_radio', 'part_sogemad_analyse_radio', 'montant_psang_souscrit', 'montant_psang_applique'
    ];

    protected $casts = [
        'date' => 'datetime',
        'nbrejour' => 'integer',
        'daterefus' => 'datetime',
        'natpch' => 'integer',
        'date_appel' => 'datetime',
        'verdict' => 'integer',
        'traitement_encours' => 'integer',
        'montant_psang_souscrit' => 'integer',
        'montant_psang_applique' => 'integer',
    ];

    public $timestamps = false;
}