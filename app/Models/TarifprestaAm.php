<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifprestaAm extends Model
{
    protected $table = 'tarifpresta_am';

    protected $fillable = [
        'codpresta', 'codgaran', 'codcomp', 'mtjour', 'forfait', 'idtarif', 'mtnjnf', 'mtprof', 'codprod'
    ];

    protected $casts = [
        'mtjour' => 'integer',
        'forfait' => 'integer',
        'idtarif' => 'integer',
        'mtnjnf' => 'integer',
        'mtprof' => 'integer',
    ];

    public $timestamps = false;
    
    public function scopeTarifPresta($query, $codePrestataire, $codeGarantie, $codeProduit = null)
    {
        return $query
            ->where('codpresta', $codePrestataire)
            ->where('codgaran', $codeGarantie)
            ->when($codeProduit, function ($q) use ($codeProduit) {
                $q->where('codprod', $codeProduit);
            });
    }
}