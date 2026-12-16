<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicamentAlternative extends Model
{
    use HasFactory;

    protected $table = 'medicament_alternatives';

    protected $fillable = [
        'medicament_original',
        'medicament_alternative',
        'type_alternative',
        'score_compatibilite',
        'raison',
        'actif'
    ];

    protected $casts = [
        'score_compatibilite' => 'integer',
        'actif' => 'boolean',
    ];

    /**
     * Relation avec le médicament original
     */
    public function medicamentOriginal()
    {
        return $this->belongsTo(Medicament::class, 'medicament_original', 'pr_code');
    }

    /**
     * Relation avec le médicament alternatif
     */
    public function medicamentAlternatif()
    {
        return $this->belongsTo(Medicament::class, 'medicament_alternative', 'pr_code');
    }

    /**
     * Obtenir les alternatives pour un médicament
     */
    public static function getAlternatives(string $medicamentCode, array $excludeCodes = [], int $limit = 5): array
    {
        $medicamentCode = strtoupper(trim($medicamentCode));
        $excludeCodes = array_map(fn($code) => strtoupper(trim($code)), $excludeCodes);

        $alternatives = self::where('actif', true)
            ->where('medicament_original', $medicamentCode)
            ->whereNotIn('medicament_alternative', $excludeCodes)
            ->orderBy('score_compatibilite', 'desc')
            ->orderBy('type_alternative', 'asc')
            ->limit($limit)
            ->get();

        return $alternatives->map(function ($alt) {
            $medicament = Medicament::where('pr_code', $alt->medicament_alternative)->first();
            return [
                'code' => $alt->medicament_alternative,
                'nom' => $medicament ? $medicament->pr_nom : $alt->medicament_alternative,
                'type' => $alt->type_alternative,
                'score' => $alt->score_compatibilite,
                'raison' => $alt->raison,
            ];
        })->toArray();
    }

    /**
     * Obtenir des alternatives compatibles avec une liste de médicaments existants
     */
    public static function getCompatibleAlternatives(
        string $medicamentCode,
        array $existingMedicaments,
        int $limit = 5
    ): array {
        $alternatives = self::getAlternatives($medicamentCode, $existingMedicaments, $limit * 2);
        $compatibleAlternatives = [];

        foreach ($alternatives as $alt) {
            // Vérifier qu'il n'y a pas d'interaction avec les médicaments existants
            $hasInteraction = false;
            foreach ($existingMedicaments as $existingCode) {
                $interaction = MedicamentInteraction::hasInteraction($alt['code'], $existingCode);
                if ($interaction && $interaction->severity === 'contre_indication') {
                    $hasInteraction = true;
                    break;
                }
            }

            if (!$hasInteraction) {
                $compatibleAlternatives[] = $alt;
                if (count($compatibleAlternatives) >= $limit) {
                    break;
                }
            }
        }

        return $compatibleAlternatives;
    }
}

