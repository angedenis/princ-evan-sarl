<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReceptionFactureBox extends Model
{
    protected $table = 'reception_facture_box';

    protected $fillable = [
        'periode_fact', 'codpresta', 'montant_depot', 'date_depot', 'heure_depot', 'login'
    ];

    protected $casts = [
        'montant_depot' => 'integer',
        'date_depot' => 'datetime',
    ];

    public $timestamps = false;
}