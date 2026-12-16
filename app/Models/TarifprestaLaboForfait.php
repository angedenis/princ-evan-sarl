<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifprestaLaboForfait extends Model
{
    protected $table = 'tarifpresta_labo_forfait';

    protected $fillable = [
        'codpresta', 'numexam', 'codcomp', 'mtjour', 'forfait', 'idtarif', 'mtnjnf', 'mtprof', 'codprod'
    ];

    protected $casts = [
        'mtjour' => 'integer',
        'forfait' => 'integer',
        'idtarif' => 'integer',
        'mtnjnf' => 'integer',
        'mtprof' => 'integer',
    ];

    public $timestamps = false;
}