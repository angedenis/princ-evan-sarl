<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pathologie extends Model
{
    use HasFactory;

    protected $table = 'pathologie';
    protected $primaryKey = 'codpat';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false; // Désactiver les timestamps

    protected $fillable = [
        'codpat',
        'libelle',
        'typat',
        'patholourde'
    ];

    protected $casts = [
        'patholourde' => 'integer',
    ];

    /**
     * Relation avec les médicaments (code_non_conforme)
     */
    public function medicaments()
    {
        return $this->hasMany(Medicament::class, 'code_non_conforme', 'codpat');
    }

    /**
     * Relation avec les médicaments via patho_soigne
     */
    public function medicamentsViaPathoSoigne()
    {
        return $this->belongsToMany(Medicament::class, 'patho_soigne', 'codpat', 'pr_code');
    }
}
