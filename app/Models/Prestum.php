<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestum extends Model
{
    protected $table = 'presta';

    protected $fillable = [
        'codpresta', 'nompresta', 'libelcheq', 'adresse', 'ville', 'commune', 'sitgeo', 'tel', 'fax', 'email', 'represent', 'numniv', 'codtypets', 'codecateg', 'cprefinance', 'solde', 'actif', 'tarifdouble', 'gestion_par_service', 'new_gestion', 'date_new_gestion', 'tarif_AM', 'tarif_AP', 'idcommune', 'idville', 'agent_sogemad', 'stockbon', 'facturation_separee', 'prescription_numerique', 'cel_directeur', 'cel_gestionnaire', 'cel_accueil', 'prestataire_mode_standard', 'surveillance_examen', 'forfait_labo', 'sans_bon', 'date_sans_bon', 'qte_bon_a_approvisionner', 'facture_email'
    ];

    protected $casts = [
        'numniv' => 'integer',
        'codecateg' => 'integer',
        'solde' => 'integer',
        'tarifdouble' => 'integer',
        'gestion_par_service' => 'integer',
        'new_gestion' => 'integer',
        'date_new_gestion' => 'datetime',
        'tarif_AM' => 'integer',
        'tarif_AP' => 'integer',
        'idcommune' => 'integer',
        'idville' => 'integer',
        'agent_sogemad' => 'integer',
        'stockbon' => 'integer',
        'facturation_separee' => 'integer',
        'prescription_numerique' => 'integer',
        'prestataire_mode_standard' => 'integer',
        'surveillance_examen' => 'integer',
        'forfait_labo' => 'integer',
        'sans_bon' => 'integer',
        'date_sans_bon' => 'datetime',
        'qte_bon_a_approvisionner' => 'integer',
        'facture_email' => 'integer',
    ];

    public $timestamps = false;
}