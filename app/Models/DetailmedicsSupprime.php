<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailmedicsSupprime extends Model
{
    protected $table = 'detailmedics_supprime';

    protected $fillable = [
        'numbon', 'qteserv', 'prixuni', 'pr_code', 'idmedic'
    ];

    protected $casts = [
        'qteserv' => 'integer',
        'prixuni' => 'integer',
        'idmedic' => 'integer',
    ];

    public $timestamps = false;
}