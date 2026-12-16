<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PathoSoigne extends Model
{
    use HasFactory;

    protected $table = 'patho_soigne';
    protected $primaryKey = 'idpathosoigne';
    public $incrementing = true;
    public $timestamps = false; // Désactiver les timestamps

    protected $fillable = [
        'pr_code',
        'codpat'
    ];

    /**
     * Relation avec le médicament
     */
    public function medicament()
    {
        return $this->belongsTo(Medicament::class, 'pr_code', 'pr_code');
    }

    /**
     * Relation avec la pathologie
     */
    public function pathologie()
    {
        return $this->belongsTo(Pathologie::class, 'codpat', 'codpat');
    }
}
