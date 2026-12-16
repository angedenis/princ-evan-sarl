<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TdetailSortie extends Model
{
    protected $table = 'tdetail_sortie';

    protected $fillable = [
        'idenreg', 'codesortie', 'codmat', 'qtitesortie', 'type'
    ];

    protected $casts = [
        'idenreg' => 'integer',
        'qtitesortie' => 'integer',
    ];

    public $timestamps = false;
}