<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    protected $table = 'reminders';

    protected $fillable = [
        'numbon', 'numrecep', 'numcli', 'codpresta', 'type', 'remind_at', 'expires_at', 'status', 'created_by'
    ];

    protected $casts = [
        'remind_at' => 'datetime',
        'expires_at' => 'datetime'
    ];
}
