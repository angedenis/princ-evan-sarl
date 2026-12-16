<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchiveSallearchiv extends Model
{
    protected $table = 'archive_sallearchiv';

    protected $fillable = [
        'numsal', 'nomsal', 'lieu'
    ];

    protected $casts = [
        'numsal' => 'integer',
    ];

    public $timestamps = false;
}