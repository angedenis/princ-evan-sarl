<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailCommandeBon extends Model
{
    protected $table = 'detail_commande_bon';

    protected $fillable = [
        'id_detail', 'codecmde', 'codtypbon', 'qtetypbon', 'qterestant'
    ];

    protected $casts = [
        'id_detail' => 'integer',
        'codtypbon' => 'integer',
        'qtetypbon' => 'integer',
        'qterestant' => 'integer',
    ];

    public $timestamps = false;
}