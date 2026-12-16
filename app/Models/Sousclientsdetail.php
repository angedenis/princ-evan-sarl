<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sousclientsdetail extends Model
{
    protected $table = 'sousclientsdetails';

    protected $fillable = [
        'matricule', 'numsouscli'
    ];

    public $timestamps = false;
}