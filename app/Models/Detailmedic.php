<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detailmedic extends Model
{
    protected $table = 'detailmedics';

    protected $fillable = [
        'numbon', 'qteserv', 'prixuni', 'pr_code', 'taux', 'idmedic'
    ];

    protected $casts = [
        'qteserv' => 'integer',
        'prixuni' => 'integer',
        'idmedic' => 'integer',
    ];

    public $timestamps = false;
}