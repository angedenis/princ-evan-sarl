<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banque extends Model
{
    protected $table = 'banque';

    protected $fillable = [
        'codbanq', 'libcourt', 'libbanq', 'codguich', 'nemetteur', 'raisocial', 'adresse', 'tel', 'fax', 'localisa', 'compte', 'cle', 'email', 'refbanq'
    ];

    protected $casts = [
        'codbanq' => 'integer',
        'tel' => 'integer',
        'fax' => 'integer',
    ];

    public $timestamps = false;
}