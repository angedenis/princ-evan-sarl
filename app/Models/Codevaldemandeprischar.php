<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Codevaldemandeprischar extends Model
{
    protected $table = 'codevaldemandeprischar';

    protected $fillable = [
        'codeValDemande', 'matricule', 'codpresta', 'numdemande'
    ];

    public $timestamps = false;
}