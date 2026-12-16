<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeContact extends Model
{
    protected $table = 'type_contact';

    protected $fillable = [
        'id_type_contact', 'libelle_type'
    ];

    protected $casts = [
        'id_type_contact' => 'integer',
    ];

    public $timestamps = false;
}