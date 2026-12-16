<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RejetBonPharma extends Model
{
    protected $table = 'rejet_bon_pharma';

    protected $fillable = [
        'numbon', 'motif', 'codeaff'
    ];

    public $timestamps = false;
}