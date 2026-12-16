<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TdetailsLivraison extends Model
{
    protected $table = 'tdetails_livraison';

    protected $fillable = [
        'numliv', 'codmat', 'libmat', 'qtitecmd', 'qtiteliv', 'resteqtite', 'id_detail'
    ];

    protected $casts = [
        'qtitecmd' => 'integer',
        'qtiteliv' => 'integer',
        'resteqtite' => 'integer',
        'id_detail' => 'integer',
    ];

    public $timestamps = false;
}