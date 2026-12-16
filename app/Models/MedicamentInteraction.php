<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicamentInteraction extends Model
{
    use HasFactory;

    protected $table = 'medicament_interactions';

    protected $fillable = [
        'medicament_code_1',
        'medicament_code_2',
        'severity',
        'description',
        'recommandation',
        'actif'
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    /**
     * Relation avec le médicament 1
     */
    public function medicament1()
    {
        return $this->belongsTo(Medicament::class, 'medicament_code_1', 'pr_code');
    }

    /**
     * Relation avec le médicament 2
     */
    public function medicament2()
    {
        return $this->belongsTo(Medicament::class, 'medicament_code_2', 'pr_code');
    }

    /**
     * Vérifier si deux médicaments ont une interaction
     */
    public static function hasInteraction(string $code1, string $code2): ?self
    {
        $code1 = strtoupper(trim($code1));
        $code2 = strtoupper(trim($code2));

        if ($code1 === $code2) {
            return null;
        }

        // Rechercher dans les deux sens (A-B et B-A)
        return self::where('actif', true)
            ->where(function ($query) use ($code1, $code2) {
                $query->where(function ($q) use ($code1, $code2) {
                    $q->where('medicament_code_1', $code1)
                      ->where('medicament_code_2', $code2);
                })->orWhere(function ($q) use ($code1, $code2) {
                    $q->where('medicament_code_1', $code2)
                      ->where('medicament_code_2', $code1);
                });
            })
            ->first();
    }

    /**
     * Vérifier les interactions pour une liste de médicaments
     */
    public static function checkInteractions(array $medicamentCodes): array
    {
        $interactions = [];
        $codes = array_map(fn($code) => strtoupper(trim($code)), $medicamentCodes);
        $codes = array_unique($codes);

        for ($i = 0; $i < count($codes); $i++) {
            for ($j = $i + 1; $j < count($codes); $j++) {
                $interaction = self::hasInteraction($codes[$i], $codes[$j]);
                if ($interaction) {
                    $interactions[] = [
                        'medicament_1' => $codes[$i],
                        'medicament_2' => $codes[$j],
                        'severity' => $interaction->severity,
                        'description' => $interaction->description,
                        'recommandation' => $interaction->recommandation,
                    ];
                }
            }
        }

        return $interactions;
    }
}

