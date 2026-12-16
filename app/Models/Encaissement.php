<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Encaissement extends Model
{
    protected $table = 'encaissement';

    protected $fillable = [
        'numencais', 'codop', 'typencais', 'sequence', 'codguich', 'ncpte', 'ndest', 'typeprel', 'libel', 'mtpreleve', 'codetraite', 'datenregistre', 'taux', 'datexe', 'comapport', 'comsyndic', 'nmois', 'nannee', 'matricule', 'codbranche', 'codbanq', 'numcli', 'etatanul', 'codoper', 'numenreg', 'numcompaie', 'avenant', 'police', 'montacc', 'taxe', 'categorie', 'fga', 'brune_cedeao', 'num_facture_societe_privee'
    ];

    protected $casts = [
        'typencais' => 'integer',
        'typeprel' => 'integer',
        'mtpreleve' => 'integer',
        'datenregistre' => 'datetime',
        'taux' => 'integer',
        'datexe' => 'datetime',
        'comapport' => 'integer',
        'comsyndic' => 'integer',
        'nmois' => 'integer',
        'nannee' => 'integer',
        'codbranche' => 'integer',
        'codbanq' => 'integer',
        'etatanul' => 'integer',
        'codoper' => 'integer',
        'montacc' => 'integer',
        'taxe' => 'integer',
        'fga' => 'integer',
        'brune_cedeao' => 'integer',
    ];

    public $timestamps = false;
}