<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;
class Garantie extends Model
{
    protected $table = 'garantie';

    protected $fillable = [
        'codgaran', 'libgaran', 'agemin', 'agemax', 'sexe', 'codtypgar', 'pratique'
    ];

    protected $casts = [
        'agemin' => 'integer',
        'agemax' => 'integer',
        'sexe' => 'integer',
        'pratique' => 'integer',
    ];


    public function scopeConsultationsActives(Builder $query)
    {

        return $query->where('codtypgar', 'CONS')
                     ->where('pratique', 1)
                     ->orderBy('libgaran', 'asc')
                     ->select('codgaran', 'libgaran');
    }

    public $timestamps = false;
}