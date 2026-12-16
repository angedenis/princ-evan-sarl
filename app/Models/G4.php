<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class G4 extends Model
{
    protected $table = 'g4s';

    protected $fillable = [
        'matprel'
    ];

    public $timestamps = false;
}