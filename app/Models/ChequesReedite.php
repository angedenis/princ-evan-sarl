<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChequesReedite extends Model
{
    protected $table = 'cheques_reedites';

    protected $fillable = [
        'nouveau_cheque', 'ancien_cheque', 'date_reedition', 'montant_initial', 'montant_reedition', 'motif_reedition', 'codpresta', 'cheque_remis', 'date_remise', 'codbanq', 'cni', 'cheque_archive', 'date_archivage', 'image_cheque'
    ];

    protected $casts = [
        'date_reedition' => 'datetime',
        'montant_initial' => 'integer',
        'montant_reedition' => 'integer',
        'cheque_remis' => 'integer',
        'date_remise' => 'datetime',
        'codbanq' => 'integer',
        'cheque_archive' => 'integer',
        'date_archivage' => 'datetime',
    ];

    public $timestamps = false;
}