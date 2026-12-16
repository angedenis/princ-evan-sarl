<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    use HasFactory;

    protected $table = 'commune';
    protected $primaryKey = 'idcommune';

    protected $fillable = [
        'idcommune',
        'nomcommune'
    ];

    /**
     * Relation avec les agences d'optique
     */
    public function agencesOptique()
    {
        return $this->hasMany(PrestaSousPrestaOptique::class, 'commune', 'idcommune');
    }
}
