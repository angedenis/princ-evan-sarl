<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pharmaprod extends Model
{
    protected $table = 'pharmaprod';

    protected $fillable = [
        'pr_code', 'pr_nom', 'pu', 'rembourse_en_comp', 'code_non_conforme', 'sous_autorisation'
    ];

    protected $casts = [
        'pu' => 'integer',
        'rembourse_en_comp' => 'integer',
        'sous_autorisation' => 'integer',
    ];

    public $timestamps = false;
}