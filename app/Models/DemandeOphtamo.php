<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeOphtamo extends Model
{
    protected $table = 'demande_ophtamo';

    protected $fillable = [
        'codedemophtamo', 'nomophtamo', 'prestataire', 'odsph', 'odcyl', 'odaxe', 'odadd', 'ogsph', 'ogcyl', 'ogaxe', 'ogadd', 'refmont', 'prixmont', 'typeverre', 'prixverre', 'netapayer', 'matricule', 'contactpatient', 'datedemande', 'heuredemande', 'etatdemande', 'motifrefus', 'daterefus', 'heurerefus', 'nomcentre', 'contactcentre', 'tauxred'
    ];

    protected $casts = [
        'odaxe' => 'integer',
        'prixmont' => 'integer',
        'prixverre' => 'integer',
        'netapayer' => 'integer',
        'datedemande' => 'datetime',
        'daterefus' => 'datetime',
        'tauxred' => 'integer',
    ];

    public $timestamps = false;
}