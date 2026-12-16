<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MvtStkBon extends Model
{
    protected $table = 'mvt_stk_bons';

    protected $fillable = [
        'id_mvt', 'codetypebon', 'codetypemvt', 'qte', 'reserveavant', 'reserveapres', 'date_mvt', 'coduser'
    ];

    protected $casts = [
        'id_mvt' => 'integer',
        'codetypebon' => 'integer',
        'codetypemvt' => 'integer',
        'qte' => 'integer',
        'reserveavant' => 'integer',
        'reserveapres' => 'integer',
        'date_mvt' => 'datetime',
    ];

    public $timestamps = false;
}