<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FournisseursSm extends Model
{
    protected $table = 'fournisseurs_sms';

    protected $fillable = [
        'nom_fournisseur'
    ];

    public $timestamps = false;
}