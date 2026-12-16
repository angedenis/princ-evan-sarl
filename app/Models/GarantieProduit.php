<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class GarantieProduit extends Model
{
     protected $table = 'produit';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    protected $keyType = 'string';
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'codprod';
    public $timestamps = false;

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class,  'codprod', 'codprod');
    }
}
