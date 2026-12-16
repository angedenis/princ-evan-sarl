<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionUtilisa extends Model
{
    public $timestamps = false;
    
    protected $table = 'session_utilisa';
    
    protected $fillable = [
        'login',
        'codpresta',
        'date',
        'heure'
    ];

    protected $casts = [
        'date' => 'date',
        'heure' => 'datetime'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'login', 'user_username');
    }

    public function prestataire()
    {
        return $this->belongsTo(Presta::class, 'codpresta', 'codpresta');
    }
} 