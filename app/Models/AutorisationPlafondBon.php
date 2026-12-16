<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutorisationPlafondBon extends Model
{
    protected $table = 'autorisation_plafond_bon';

    protected $fillable = [
        'numbon', 'matricule', 'date', 'user'
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public $timestamps = false;
}