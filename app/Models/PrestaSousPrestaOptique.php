<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrestaSousPrestaOptique extends Model
{
    use HasFactory;

    protected $table = 'presta_sous_presta_optique';

    // Disable timestamps since the table doesn't have created_at and updated_at columns
    public $timestamps = false;

    protected $fillable = [
        'codpresta',
        'commune',
        'quartier',
        'plafond'
    ];

    protected $casts = [
        'plafond' => 'integer',
    ];

    /**
     * Relation avec la prestation
     */
    public function presta()
    {
        return $this->belongsTo(Presta::class, 'codpresta', 'codpresta');
    }

    /**
     * Relation avec la commune
     */
    public function commune()
    {
        return $this->belongsTo(Commune::class, 'commune', 'idcommune');
    }

    /**
     * Scope pour filtrer par prestation
     */
    public function scopeByPresta($query, $codpresta)
    {
        return $query->where('codpresta', $codpresta);
    }

    /**
     * Scope pour filtrer par commune
     */
    public function scopeByCommune($query, $commune)
    {
        return $query->where('commune', $commune);
    }
}
