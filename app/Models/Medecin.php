<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
    use HasFactory;

    protected $table = 'medecin';

    // Définir la clé primaire personnalisée
    protected $primaryKey = 'codmed';

    // Désactiver l'incrémentation automatique si nécessaire
    public $incrementing = true;

    // Disable timestamps since the table doesn't have created_at and updated_at columns
    public $timestamps = false;

    protected $fillable = [
        'nomedecin',
        'codpresta',
        'specialitemed',
        'numordre',
        'etat',
        'contact'
    ];



    /**
     * Relation avec la table presta
     */
    public function prestataire()
    {
        return $this->belongsTo(Presta::class, 'codpresta', 'codpresta');
    }

    /**
     * Accesseur pour le nom du prestataire
     */
    public function getLibprestaAttribute()
    {
        return $this->prestataire ? $this->prestataire->nompresta : null;
    }

    /**
     * Scope pour les médecins actifs
     */
    public function scopeActifs($query)
    {
        return $query->where('etat', 'Actif');
    }

    /**
     * Scope pour rechercher par nom
     */
    public function scopeParNom($query, $nom)
    {
        return $query->where('nomedecin', 'like', '%' . $nom . '%');
    }

    /**
     * Scope pour rechercher par spécialité
     */
    public function scopeParSpecialite($query, $specialite)
    {
        return $query->where('specialitemed', 'like', '%' . $specialite . '%');
    }

    /**
     * Accesseur pour le nom complet
     */
    public function getNomCompletAttribute()
    {
        return $this->nomedecin;
    }

    /**
     * Accesseur pour l'état formaté
     */
    public function getEtatFormateAttribute()
    {
        $etats = [
            'Actif' => 'Actif',
            'Inactif' => 'Inactif',
            'En congé' => 'En congé',
            'Retraité' => 'Retraité'
        ];

        return $etats[$this->etat] ?? $this->etat;
    }
}
