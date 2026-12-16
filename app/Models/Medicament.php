<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    use HasFactory;

    protected $table = 'pharmaprod';
    protected $primaryKey = 'pr_code';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false; // Désactiver les timestamps

    protected $fillable = [
        'pr_code',
        'pr_nom',
        'rembourse_en_comp',
        'code_non_conforme',
        'sous_autorisation'
    ];

    protected $casts = [
        'rembourse_en_comp' => 'integer',
        'sous_autorisation' => 'integer',
    ];

    /**
     * Relation avec la pathologie (code_non_conforme)
     */
    public function pathologie()
    {
        return $this->belongsTo(Pathologie::class, 'code_non_conforme', 'codpat');
    }

    /**
     * Relation avec les pathologies soignées
     */
    public function pathologiesSoignees()
    {
        return $this->hasMany(PathoSoigne::class, 'pr_code', 'pr_code');
    }

    /**
     * Relation avec les pathologies via patho_soigne
     */
    public function pathologiesViaPathoSoigne()
    {
        return $this->belongsToMany(Pathologie::class, 'patho_soigne', 'pr_code', 'codpat');
    }

        /**
     * Récupérer le dernier code produit
     */
    public static function getLastCode()
    {
        $currentYear = date('Y');

        // Récupérer le dernier code pour l'année courante
        $lastCode = self::where('pr_code', 'LIKE', $currentYear . '/%')
                        ->orderByRaw('CAST(SUBSTRING_INDEX(pr_code, "/", -1) AS UNSIGNED) DESC')
                        ->value('pr_code');

        return $lastCode;
    }

    /**
     * Générer le prochain code produit
     */
    public static function generateNextCode()
    {
        $lastCode = self::getLastCode();
        $currentYear = date('Y');

        if ($lastCode) {
            // Extraire le numéro de la dernière valeur (format YYYY/NNNNNN)
            $parts = explode('/', $lastCode);
            if (count($parts) === 2 && $parts[0] === $currentYear) {
                $lastNumber = (int) $parts[1];
                $nextNumber = $lastNumber + 1;
            } else {
                // Si l'année est différente ou le format incorrect, recommencer à 1
                $nextNumber = 1;
            }
        } else {
            $nextNumber = 1;
        }

        // Formater le numéro avec des zéros à gauche (6 chiffres)
        $formattedNumber = str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        return $currentYear . '/' . $formattedNumber;
    }
}
