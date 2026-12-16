<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soin extends Model
{
    protected $table = 'soin';
    protected $primaryKey = 'numbon';
    protected $fillable = [
        'numbon', 'codeacte', 'codeaff', 'matricule', 'libaff', 'datesoin', 'idsoin'
    ];

    protected $casts = [
        'datesoin' => 'datetime',
        'idsoin' => 'integer',
    ];

    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($soin) {
            $soin->datesoin = now(); // ou gmdate si tu veux du GMT
        });
    }
}