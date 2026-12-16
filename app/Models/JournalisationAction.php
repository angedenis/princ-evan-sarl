<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalisationAction extends Model
{
    protected $table = 'journalisation_actions';

    protected $fillable = [
        'user_codpresta', 'user_username', 'date', 'heure', 'type_action', 'action', 'details', 'donnees'
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public $timestamps = false;
}