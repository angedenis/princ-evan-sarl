<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationsPush extends Model
{
    protected $table = 'notifications_push';

    protected $fillable = [
        'msg', 'debut_affichage', 'fin_affichage'
    ];

    protected $casts = [
        'debut_affichage' => 'datetime',
        'fin_affichage' => 'datetime',
    ];

    public $timestamps = false;
}