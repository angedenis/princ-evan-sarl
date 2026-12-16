<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeTarification extends Model
{
    protected $table = 'type_tarification';

    protected $fillable = [
        'codetype', 'libtype', 'table_tarif'
    ];

    public $timestamps = false;
}