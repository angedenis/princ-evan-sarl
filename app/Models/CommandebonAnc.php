<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommandebonAnc extends Model
{
    protected $table = 'commandebon_anc';

    protected $fillable = [
        'idcmd', 'codecmde', 'typbon', 'datecmde', 'qtecmde', 'codtypbon', 'etat', 'numfrs'
    ];

    protected $casts = [
        'idcmd' => 'integer',
        'datecmde' => 'datetime',
        'qtecmde' => 'integer',
        'codtypbon' => 'integer',
        'etat' => 'integer',
        'numfrs' => 'integer',
    ];

    public $timestamps = false;
}