<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactsSogemad extends Model
{
    protected $table = 'contacts_sogemad';

    protected $fillable = [
        'contact', 'id_departement', 'id_reseau_telephonique', 'type_contact', 'codpresta'
    ];

    protected $casts = [
        'id_departement' => 'integer',
        'id_reseau_telephonique' => 'integer',
        'type_contact' => 'integer',
    ];

    public $timestamps = false;
}