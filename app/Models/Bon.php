<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Bon extends Model
{
    protected $table = 'bon';

    protected $fillable = [
        'numbon', 'datebon', 'montant', 'partsog', 'login', 'matricule', 'codgaran', 'codmed', 'annule', 'dateannule', 'userannule', 'codpresta', 'facture', 'codcomp', 'motif_annulation', 'ticket_moderateur', 'recu_caisse'
    ];

    protected $casts = [
        'datebon' => 'datetime',
        'montant' => 'integer',
        'partsog' => 'integer',
        'annule' => 'integer',
        'dateannule' => 'datetime',
        'facture' => 'integer',
        'codcomp' => 'integer',
        'ticket_moderateur' => 'integer',
    ];

    public static function getLastBonNumber()
    {
        $row = DB::selectOne(
            "SELECT MAX(CAST(SUBSTRING(TRIM(numbon), 3) AS UNSIGNED)) AS maxbon
             FROM bon
             WHERE TRIM(numbon) REGEXP '^BC[0-9]{4}$'"
        );

        return $row ? (int) $row->maxbon : 0;
    }

    public static function generateNextBonNumberSecure()
    {
        return DB::transaction(function () {
            $nextNumber = self::getLastBonNumber() + 1;
            $formattedNumber = formater_numero_bon_bc($nextNumber);

            if ($formattedNumber === null) {
                throw new \OverflowException('La numérotation des bons BC a atteint sa limite.');
            }

            return $formattedNumber;
        });
    }




    public $timestamps = false;
}