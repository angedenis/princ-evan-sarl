<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $table = 'prescriptions';

    protected $fillable = [
        'numbon', 'pr_code', 'qte', 'servi'
    ];

    protected $casts = [
        'qte' => 'integer',
        'servi' => 'integer',
    ];

    public $timestamps = false;
}