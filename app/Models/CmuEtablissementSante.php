<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmuEtablissementSante extends Model
{
    protected $table = 'cmu_etablissement_sante';

    protected $fillable = [
        'code', 'raison_sociale', 'region', 'departement', 'ville', 'village', 'code_specialite', 'code_type_activite', 'code_niveau', 'code_secteur_activite', 'adresse_postale', 'adresse_geographique', 'latitude', 'longitude', 'num_telephone_1', 'num_telephone_2', 'fax', 'email', 'date_debut_validite', 'date_fin_validite', 'motif_fin_validite'
    ];

    public $timestamps = false;
}