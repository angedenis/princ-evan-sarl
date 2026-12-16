<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicPathologieDeclare extends Model
{
    protected $table = 'medic_pathologie_declares';

    protected $fillable = [
        'medicament', 'matricule', 'date_declare'
    ];

    protected $casts = [
        'date_declare' => 'datetime',
    ];

    public $timestamps = false;
}