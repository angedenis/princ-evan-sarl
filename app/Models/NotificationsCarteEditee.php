<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationsCarteEditee extends Model
{
    protected $table = 'notifications_carte_editee';

    protected $fillable = [
        'lu', 'numfam'
    ];

    protected $casts = [
        'lu' => 'integer',
        'numfam' => 'integer',
    ];

    public $timestamps = false;
}