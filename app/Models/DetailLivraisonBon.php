<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailLivraisonBon extends Model
{
    protected $table = 'detail_livraison_bon';

    protected $fillable = [
        'id_detail', 'code', 'codtypbon', 'pliasse', 'dliasse', 'qte_type_bon'
    ];

    protected $casts = [
        'id_detail' => 'integer',
        'codtypbon' => 'integer',
        'qte_type_bon' => 'integer',
    ];

    public $timestamps = false;
}