<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutorisationsDiverse extends Model
{
    protected $table = 'autorisations_diverses';

    protected $fillable = [
        'matricule', 'type_bon', 'codgaran', 'codpresta', 'nbre_bon_autorise', 'nbre_bon_imprime', 'motif_autorisation', 'date_autorisation', 'user_autorisation'
    ];

    protected $casts = [
        'nbre_bon_autorise' => 'integer',
        'nbre_bon_imprime' => 'integer',
        'date_autorisation' => 'datetime',
    ];

    public $timestamps = false;
}