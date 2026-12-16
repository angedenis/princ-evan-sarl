<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RattrapBonPharm extends Model
{
    protected $table = 'rattrap_bon_pharm';

    protected $fillable = [
        'codpresta'
    ];

    public $timestamps = false;
}