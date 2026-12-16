<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovisionnementBonDetail extends Model
{
    protected $table = 'approvisionnement_bon_detail';

    protected $fillable = [
        'id_detail', 'code_appro', 'codtypbon', 'qtetypbon', 'qtesortie', 'qterestant', 'pliasse', 'dliasse'
    ];

    protected $casts = [
        'id_detail' => 'integer',
        'codtypbon' => 'integer',
        'qtetypbon' => 'integer',
        'qtesortie' => 'integer',
        'qterestant' => 'integer',
    ];

    public $timestamps = false;
}